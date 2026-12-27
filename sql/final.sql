CREATE TABLE IF NOT EXISTS dosen (
  nidn  VARCHAR(20)  NOT NULL PRIMARY KEY,
  nama  VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO dosen (nidn, nama, email) VALUES
('0801010001', 'Dosen Contoh Satu', 'dosen1@example.com'),
('0801010002', 'Dosen Contoh Dua', 'dosen2@example.com');