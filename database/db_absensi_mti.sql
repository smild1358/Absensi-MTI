SET NAMES utf8mb4;
SET @OLD_FOREIGN_KEY_CHECKS = @@FOREIGN_KEY_CHECKS;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS db_absensi_mti
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE db_absensi_mti;

CREATE TABLE IF NOT EXISTS tb_user (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(60) NOT NULL,
    role ENUM('admin', 'wali_kelas', 'piket') NOT NULL DEFAULT 'piket'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tb_kelas (
    id_kelas INT AUTO_INCREMENT PRIMARY KEY,
    nama_kelas VARCHAR(30) NOT NULL,
    tingkat VARCHAR(15) NOT NULL,
    wali_kelas VARCHAR(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tb_siswa (
    nis VARCHAR(15) PRIMARY KEY,
    nama_siswa VARCHAR(50) NOT NULL,
    jenis_kelamin ENUM('L', 'P') NOT NULL,
    id_kelas INT NOT NULL,
    no_hp_wali VARCHAR(15),
    kode_qr VARCHAR(32) NOT NULL UNIQUE,
    status_aktif TINYINT(1) NOT NULL DEFAULT 1,
    CONSTRAINT fk_siswa_kelas FOREIGN KEY (id_kelas) REFERENCES tb_kelas(id_kelas) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tb_jadwal_sesi (
    id_sesi INT AUTO_INCREMENT PRIMARY KEY,
    nama_sesi VARCHAR(40) NOT NULL,
    jam_mulai TIME NOT NULL,
    batas_terlambat TIME NOT NULL,
    jam_selesai TIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tb_absensi (
    id_absensi INT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(15) NOT NULL,
    id_sesi INT NOT NULL,
    id_user INT NOT NULL,
    tanggal DATE NOT NULL,
    waktu_scan TIME NOT NULL,
    status ENUM('Hadir', 'Terlambat', 'Sakit', 'Izin', 'Alpa') NOT NULL,
    keterangan VARCHAR(100) DEFAULT '-',
    UNIQUE KEY uq_absen_harian (nis, id_sesi, tanggal),
    KEY idx_absensi_tanggal (tanggal),
    KEY idx_absensi_status (status),
    CONSTRAINT fk_absen_siswa FOREIGN KEY (nis) REFERENCES tb_siswa(nis) ON DELETE CASCADE,
    CONSTRAINT fk_absen_sesi FOREIGN KEY (id_sesi) REFERENCES tb_jadwal_sesi(id_sesi),
    CONSTRAINT fk_absen_user FOREIGN KEY (id_user) REFERENCES tb_user(id_user)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Password default: password
INSERT IGNORE INTO tb_user (username, password, nama_lengkap, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator MTI', 'admin'),
('piket1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ustadz Piket Harian', 'piket');

INSERT IGNORE INTO tb_kelas (id_kelas, nama_kelas, tingkat, wali_kelas) VALUES
(1, 'X IPA 1', 'Aliyah', 'Dra. Hj. Siti Aminah'),
(2, 'XI IPS 1', 'Aliyah', 'Ahmad Fauzi, S.Pd.I');

INSERT IGNORE INTO tb_jadwal_sesi (id_sesi, nama_sesi, jam_mulai, batas_terlambat, jam_selesai) VALUES
(1, 'Apel & Masuk Pagi', '06:30:00', '07:15:00', '08:00:00'),
(2, 'KBM Siang / Dzuhur', '12:30:00', '13:00:00', '14:00:00');

INSERT IGNORE INTO tb_siswa (nis, nama_siswa, jenis_kelamin, id_kelas, no_hp_wali, kode_qr) VALUES
('20261001', 'Muhammad Zaki Al-Farisi', 'L', 1, '081267001122', 'MTI-QR-20261001-A9F1'),
('20261002', 'Aisyah Humaira Putri', 'P', 1, '081374003344', 'MTI-QR-20261002-B7C4');

CREATE OR REPLACE VIEW v_rekap_kehadiran_harian AS
SELECT
    a.tanggal,
    j.nama_sesi,
    k.nama_kelas,
    s.nis,
    s.nama_siswa,
    a.waktu_scan,
    a.status,
    a.keterangan,
    u.nama_lengkap AS petugas_pencatat
FROM tb_absensi a
JOIN tb_siswa s ON a.nis = s.nis
JOIN tb_kelas k ON s.id_kelas = k.id_kelas
JOIN tb_jadwal_sesi j ON a.id_sesi = j.id_sesi
JOIN tb_user u ON a.id_user = u.id_user;

SET FOREIGN_KEY_CHECKS = @OLD_FOREIGN_KEY_CHECKS;