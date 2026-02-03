-- SQL initialization for chungcu_management
-- Run in phpMyAdmin or via mysql CLI: mysql -u root < init.sql

CREATE DATABASE IF NOT EXISTS `chungcu_management` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `chungcu_management`;

-- users: admin + staff
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(100),
  `email` VARCHAR(100),
  `role` ENUM('admin','staff') NOT NULL DEFAULT 'staff',
  `status` TINYINT NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- apartments
DROP TABLE IF EXISTS `apartments`;
CREATE TABLE `apartments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `apartment_code` VARCHAR(20) NOT NULL,
  `floor` INT,
  `area` FLOAT,
  `status` VARCHAR(30),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- residents
DROP TABLE IF EXISTS `residents`;
CREATE TABLE `residents` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(100),
  `phone` VARCHAR(15),
  `email` VARCHAR(100),
  `apartment_id` INT,
  `move_in_date` DATE,
  `status` VARCHAR(30),
  FOREIGN KEY (`apartment_id`) REFERENCES `apartments`(`id`) ON DELETE SET NULL
);

-- fees
DROP TABLE IF EXISTS `fees`;
CREATE TABLE `fees` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `apartment_id` INT,
  `fee_type` VARCHAR(50),
  `amount` DECIMAL(10,2),
  `month` VARCHAR(7),
  `status` VARCHAR(30),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`apartment_id`) REFERENCES `apartments`(`id`) ON DELETE SET NULL
);

-- feedbacks
DROP TABLE IF EXISTS `feedbacks`;
CREATE TABLE `feedbacks` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `resident_name` VARCHAR(100),
  `apartment_id` INT,
  `content` TEXT,
  `status` VARCHAR(30),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`apartment_id`) REFERENCES `apartments`(`id`) ON DELETE SET NULL
);

-- notifications
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200),
  `content` TEXT,
  `created_by` INT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
);

-- Seed: admin user (password: Admin@123)
INSERT INTO `users` (username, password, full_name, email, role, status, created_at)
VALUES
('admin', '$2y$10$w9xcNhQWYdNeZArJzfM9Gew5WB/G4qcuiQ5RY6lbdIsWSoAkq/cBq', 'Admin System','admin@example.com','admin',1,NOW());

-- Optional sample data
INSERT INTO `apartments` (apartment_code, floor, area, status) VALUES
('A101',1,45.5,'Đang ở'),('A102',1,38.0,'Trống'),('B201',2,72.3,'Đang ở');

INSERT INTO `residents` (full_name, phone, email, apartment_id, move_in_date, status) VALUES
('Nguyen Van A','0909123456','a@example.com',1,'2023-01-15','Đang ở');

INSERT INTO `fees` (apartment_id, fee_type, amount, month, status) VALUES
(1,'Tiền nước',150.00,'2025-01','chưa');

INSERT INTO `feedbacks` (resident_name, apartment_id, content, status) VALUES
('Nguyen Van A',1,'Đèn hành lang hỏng','chờ');
