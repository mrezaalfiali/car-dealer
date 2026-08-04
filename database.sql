-- Database: car_dealer
-- Import file ini ke phpMyAdmin atau MySQL

CREATE DATABASE IF NOT EXISTS `car_dealer`;
USE `car_dealer`;

-- Tabel admins
CREATE TABLE IF NOT EXISTS `admins` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `nama` VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- Tabel customers
CREATE TABLE IF NOT EXISTS `customers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `nama` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- Tabel cars
CREATE TABLE IF NOT EXISTS `cars` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nomor_mesin` VARCHAR(50) NOT NULL,
    `merk` VARCHAR(50) NOT NULL,
    `tipe` VARCHAR(50) NOT NULL,
    `tahun` INT NOT NULL,
    `transmisi` VARCHAR(20) NOT NULL,
    `kapasitas_kursi` INT DEFAULT 4,
    `harga` BIGINT NOT NULL,
    `warna` VARCHAR(30) DEFAULT '',
    `foto` VARCHAR(255) DEFAULT 'default.png',
    `deskripsi` TEXT,
    `status` ENUM('Tersedia','Terjual') DEFAULT 'Tersedia'
) ENGINE=InnoDB;

-- Tabel orders
CREATE TABLE IF NOT EXISTS `orders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `customer_id` INT NOT NULL,
    `car_id` INT NOT NULL,
    `payment_method` VARCHAR(20) NOT NULL,
    `dp` BIGINT DEFAULT 0,
    `interest` DECIMAL(5,2) DEFAULT 0,
    `tenor` INT DEFAULT 0,
    `status` ENUM('Menunggu','Diproses','Selesai','Dibatalkan') DEFAULT 'Menunggu',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`car_id`) REFERENCES `cars`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabel payments
CREATE TABLE IF NOT EXISTS `payments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_id` INT NOT NULL,
    `amount` BIGINT NOT NULL,
    `payment_date` DATE NOT NULL,
    `status` ENUM('Pending','Berhasil','Gagal') DEFAULT 'Pending',
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Insert admin default (password: admin123)
INSERT INTO `admins` (`username`, `password`, `nama`) VALUES
('admin', '$2y$10$8K1p/a0dL1LXMc.0FUn5v.z3gYwJG0kUf2q4q6D8D4y5q6R7S8T9', 'Administrator');

-- Insert mobil sample
INSERT INTO `cars` (`nomor_mesin`, `merk`, `tipe`, `tahun`, `transmisi`, `kapasitas_kursi`, `harga`, `warna`, `foto`, `deskripsi`, `status`) VALUES
('ENG-001', 'Toyota', 'Avanza', 2023, 'Automatic', 7, 280000000, 'Putih', 'avanza.jpg', 'Toyota Avanza terbaru, irit dan nyaman untuk keluarga.', 'Tersedia'),
('ENG-002', 'Honda', 'Jazz', 2023, 'Manual', 5, 350000000, 'Merah', 'jazz.jpg', 'Honda Jazz sporty untuk anak muda.', 'Tersedia'),
('ENG-003', 'Suzuki', 'Ertiga', 2022, 'Automatic', 7, 260000000, 'Hitam', 'ertiga.jpg', 'Suzuki Ertiga MPV handal untuk keluarga.', 'Tersedia');
