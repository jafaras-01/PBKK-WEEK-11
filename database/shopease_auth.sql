CREATE DATABASE IF NOT EXISTS shopease_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shopease_db;

CREATE TABLE IF NOT EXISTS users (
    id_user INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    telepon VARCHAR(30) NULL,
    alamat TEXT NULL,
    role ENUM('customer', 'operator', 'admin') NOT NULL DEFAULT 'customer',
    created_at DATETIME NULL,
    updated_at DATETIME NULL
) ENGINE=InnoDB;

-- Demo accounts (password: "Password123!")
INSERT INTO users (nama, email, password_hash, telepon, alamat, role, created_at, updated_at) VALUES
('Rina Customer', 'customer@shopease.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567801', 'Jl. Keputih No. 12, Surabaya', 'customer', NOW(), NOW()),
('Budi Operator', 'operator@shopease.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567802', 'Gudang Logistik ShopEase, Surabaya', 'operator', NOW(), NOW()),
('Admin ShopEase', 'admin@shopease.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567803', 'Kantor Pusat ShopEase, Surabaya', 'admin', NOW(), NOW());
