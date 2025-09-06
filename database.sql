-- Create database and tables for JNEC Event Management demo
CREATE DATABASE IF NOT EXISTS `jnec_events` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `jnec_events`;

-- Registrations table
CREATE TABLE IF NOT EXISTS `registrations` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `fullname` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `phone` VARCHAR(20) NULL,
  `event` VARCHAR(80) NOT NULL,
  `year` VARCHAR(20) NULL,
  `branch` VARCHAR(80) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uniq_email_event` (`email`, `event`)
) ENGINE=InnoDB;

-- Contacts table
CREATE TABLE IF NOT EXISTS `contacts` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
