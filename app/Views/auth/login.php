<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - SIKA</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h1>Login SIKA</h1>

    <?php if ($error): ?>
        <p style="color:#c62828; font-weight:bold; text-align:center;"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="post" action="index.php?action=login">
        <?= Auth::field() ?>
        <p>Username<br><input name="username" required></p>
        <p>Password<br><input type="password" name="password" required></p>
        <button type="submit">Masuk</button>
    </form>
</body>
</html>