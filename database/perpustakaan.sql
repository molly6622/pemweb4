-- Jalankan query ini di HeidiSQL
-- 1. Klik database 'perpustakaan' di panel kiri
-- 2. Klik tab Query
-- 3. Paste query ini lalu tekan F9

CREATE DATABASE IF NOT EXISTS perpustakaan;
USE perpustakaan;

CREATE TABLE IF NOT EXISTS buku (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    judul      VARCHAR(100) NOT NULL,
    pengarang  VARCHAR(100) NOT NULL,
    tahun      YEAR         NOT NULL
);

-- Data contoh
INSERT INTO buku (judul, pengarang, tahun) VALUES
('Harry Potter',         'J.K. Rowling',      2001),
('Laskar Pelangi',       'Andrea Hirata',     2005),
('Bumi Manusia',         'Pramoedya Ananta',  1980),
('The Alchemist',        'Paulo Coelho',      1988),
('Atomic Habits',        'James Clear',       2018);
