-- Database: SIG Desa Ujungwatu
-- Membuat database jika belum ada
CREATE DATABASE IF NOT EXISTS sig_desa_ujungwatu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE sig_desa_ujungwatu;

-- Tabel Fasilitas (Titik/Point)
CREATE TABLE IF NOT EXISTS fasilitas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    kategori ENUM('Kantor Pemerintahan', 'Pendidikan', 'Kesehatan', 'Ibadah', 'Perdagangan', 'Lainnya') NOT NULL,
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_kategori (kategori),
    INDEX idx_location (latitude, longitude)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Infrastruktur (Garis/Line)
CREATE TABLE IF NOT EXISTS infrastruktur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    jenis ENUM('Jalan', 'Jembatan', 'Irigasi', 'Listrik', 'Lainnya') NOT NULL,
    warna VARCHAR(7) DEFAULT NULL,
    koordinat JSON NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_jenis (jenis)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Lahan (Polygon)
CREATE TABLE IF NOT EXISTS lahan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    jenis ENUM('Permukiman', 'Persawahan', 'Tambak', 'Kebun', 'Hutan', 'Lainnya') NOT NULL,
    warna VARCHAR(7) DEFAULT NULL,
    koordinat JSON NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_jenis (jenis)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

