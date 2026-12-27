<?php

class AuthController
{
    public function __construct(private PDO $pdo) {}

    public function login(): void
    {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_SESSION['lock_until'] ?? 0) <= time()) {
            $stmt = $this->pdo->prepare('SELECT username, password_hash, role, nim FROM users WHERE username = ?');
            $stmt->execute([trim($_POST['username'] ?? '')]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
                session_regenerate_id(true);
                unset($_SESSION['failed'], $_SESSION['lock_until'], $user['password_hash']);
                $_SESSION['user'] = $user;
                header('Location: index.php?action=dashboard');
                exit;
            }

            $error = 'Username atau password salah.';
            $_SESSION['failed'] = ($_SESSION['failed'] ?? 0) + 1;

            if ($_SESSION['failed'] >= 5) {
                $_SESSION['lock_until'] = time() + 60;
                $_SESSION['failed'] = 0;
            }
        }

        $sisa = ($_SESSION['lock_until'] ?? 0) - time();
        if ($sisa > 0) {
            $error = "Terlalu banyak percobaan. Coba lagi dalam $sisa detik.";
        }

        require __DIR__ . '/../Views/auth/login.php';

        if ($sisa > 0) {
            echo "<script>
            let sisa = $sisa;
            const pesan = [...document.querySelectorAll('body *')].find(
                el => el.children.length === 0 && el.textContent.includes('Terlalu banyak'));
            const timer = setInterval(() => {
                sisa--;
                pesan.textContent = sisa > 0
                    ? 'Terlalu banyak percobaan. Coba lagi dalam ' + sisa + ' detik.'
                    : 'Silakan coba login lagi.';
                if (sisa <= 0) clearInterval(timer);
            }, 1000);
            </script>";
        }
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo 'Method tidak diizinkan.';
            return;
        }
        $_SESSION = [];
        session_regenerate_id(true);
        header('Location: index.php?action=login');
        exit;
    }
}