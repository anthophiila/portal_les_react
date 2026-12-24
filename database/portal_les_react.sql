CREATE DATABASE IF NOT EXISTS portal_les_react;
USE portal_les_react;

DROP TABLE IF EXISTS pengajuan, users, kelas;

CREATE TABLE kelas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kelas VARCHAR(50) NOT NULL,
    level ENUM('Basic','Intermediate','Advanced') NOT NULL,
    tanggal DATE NOT NULL,
    waktu_sesi VARCHAR(50) NOT NULL,
    kuota_maksimal INT NOT NULL DEFAULT 10
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','siswa') NOT NULL DEFAULT 'siswa',
    kelas_id INT NULL,
    FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE RESTRICT
);

CREATE TABLE pengajuan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    siswa_id INT NOT NULL,
    kelas_lama_id INT NOT NULL,
    kelas_pengganti_id INT NOT NULL,
    alasan TEXT NOT NULL,
    file_bukti VARCHAR(255) NULL,
    status ENUM('Pending','Accepted','Rejected') NOT NULL DEFAULT 'Pending',
    alasan_penolakan TEXT NULL,
    dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (siswa_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (kelas_lama_id) REFERENCES kelas(id) ON DELETE RESTRICT,
    FOREIGN KEY (kelas_pengganti_id) REFERENCES kelas(id) ON DELETE RESTRICT
);

-- Data contoh
INSERT INTO kelas (id, nama_kelas, level, tanggal, waktu_sesi, kuota_maksimal) VALUES
(1, 'Basic A', 'Basic', '2027-01-04', 'Sesi 1 (10.00-12.30)', 10),
(2, 'Basic B', 'Basic', '2027-01-05', 'Sesi 2 (13.00-15.30)', 10),
(3, 'Intermediate A', 'Intermediate', '2027-01-06', 'Sesi 3 (15.45-18.15)', 10),
(4, 'Intermediate B', 'Intermediate', '2027-01-08', 'Sesi 1 (09.00-11.30)', 10);

-- Password semua akun: password123
INSERT INTO users (nama, username, password, role, kelas_id) VALUES
('Administrator', 'admin', '$2y$10$hxPxoK1iNl1m3XdVLcyz6O7P1MXGKBfp81Lq9ZrbZysrGIBKhoxVy', 'admin', NULL),
('Budi', 'budi', '$2y$10$hxPxoK1iNl1m3XdVLcyz6O7P1MXGKBfp81Lq9ZrbZysrGIBKhoxVy', 'siswa', 1),
('Sari', 'sari', '$2y$10$hxPxoK1iNl1m3XdVLcyz6O7P1MXGKBfp81Lq9ZrbZysrGIBKhoxVy', 'siswa', 3);