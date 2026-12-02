CREATE DATABASE IF NOT EXISTS latihan_oop
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS artikel (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(200) NOT NULL,
  kategori VARCHAR(100) NOT NULL,
  status ENUM('Draft','Publikasi') NOT NULL DEFAULT 'Draft',
  tag VARCHAR(255) DEFAULT '',
  isi TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO artikel (judul, kategori, status, tag, isi)
SELECT 'Belajar PHP OOP', 'Pemrograman', 'Publikasi', 'PHP,OOP', 'Artikel contoh untuk menguji aplikasi modular.'
WHERE NOT EXISTS (SELECT 1 FROM artikel);
