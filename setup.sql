-- Buat database dan tabel contoh untuk modul 9
CREATE DATABASE IF NOT EXISTS akademik;
USE akademik;

CREATE TABLE IF NOT EXISTS mahasiswa (
  nim CHAR(9) NOT NULL PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  kelamin ENUM('L','P') DEFAULT 'L',
  prodi ENUM('IF','SI','RPLA','TK','SIA') DEFAULT 'IF'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample data
INSERT INTO mahasiswa (nim, nama, kelamin, prodi) VALUES
('210100001','Andi Saputra','L','IF'),
('210100002','Siti Aminah','P','SI'),
('210100003','Budi Santoso','L','TK');
