-- =========================================================================
-- ITC Attendance System - Database Schema
-- Database: itc_attendance_db
-- =========================================================================

CREATE DATABASE IF NOT EXISTS `itc_attendance_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `itc_attendance_db`;

-- -------------------------------------------------------------------------
-- Table structure for `users`
-- -------------------------------------------------------------------------
DROP TABLE IF EXISTS `attendance_logs`;
DROP TABLE IF EXISTS `registrations`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'member') NOT NULL DEFAULT 'member',
  `class` VARCHAR(50) DEFAULT NULL,
  `division` VARCHAR(50) DEFAULT NULL,
  `status` ENUM('Aktif', 'Nonaktif') NOT NULL DEFAULT 'Aktif',
  `phone` VARCHAR(20) DEFAULT NULL,
  `photo` LONGTEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------------
-- Table structure for `sessions`
-- -------------------------------------------------------------------------
CREATE TABLE `sessions` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `date` DATE NOT NULL,
  `status` ENUM('active', 'completed', 'inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------------
-- Table structure for `attendance_logs`
-- -------------------------------------------------------------------------
CREATE TABLE `attendance_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `session_id` INT DEFAULT NULL,
  `student_name` VARCHAR(100) NOT NULL,
  `attended_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `status` ENUM('Hadir', 'Terlambat', 'Tidak Hadir') NOT NULL DEFAULT 'Hadir',
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`session_id`) REFERENCES `sessions`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------------
-- Table structure for `registrations`
-- -------------------------------------------------------------------------
CREATE TABLE `registrations` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `class_name` VARCHAR(50) NOT NULL,
  `division` VARCHAR(50) NOT NULL,
  `reason_join` TEXT NOT NULL,
  `division_reason` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------------
-- Initial Seed Data: Default Administrator Account Only
-- -------------------------------------------------------------------------
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `class`, `division`, `status`, `phone`) VALUES
(1, 'Administrator', 'admin@itc.com', 'admin123', 'admin', 'XII RPL 1', 'Web Development', 'Aktif', '0812-0000-0001');
