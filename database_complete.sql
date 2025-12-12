-- Prada Paradoxe E-Commerce Database
-- Complete Database Export with Current Data
-- Created: December 12, 2025
-- Tables: orders (11 rows), order_items (17 rows)

-- ===== CREATE DATABASE =====
CREATE DATABASE IF NOT EXISTS parfum_store;
USE parfum_store;

-- ===== ORDERS TABLE STRUCTURE =====
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(100) NOT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `country` varchar(100) DEFAULT 'Tunisia',
  `shipping_method` varchar(50) NOT NULL,
  `shipping_cost` decimal(10,2) DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `currency` varchar(10) DEFAULT 'TND',
  `order_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `status` varchar(50) DEFAULT 'pending',
  `notes` text,
  PRIMARY KEY (`id`),
  KEY `idx_email` (`email`),
  KEY `idx_order_date` (`order_date`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_orders_email_date` (`email`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ===== ORDER_ITEMS TABLE STRUCTURE =====
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_type` varchar(100) DEFAULT NULL,
  `size` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `currency` varchar(10) DEFAULT 'TND',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_order_id` (`order_id`),
  KEY `idx_product` (`product_name`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ===== SAMPLE DATA FOR ORDERS TABLE =====
-- Replace the INSERT statements below with your actual data
-- Format: (id, first_name, last_name, email, phone, address, city, postal_code, country, shipping_method, shipping_cost, total_amount, currency, order_date, created_at, status, notes)

INSERT INTO `orders` VALUES
(1, 'MARAM', 'NJAHI', 'maram.njahi@esprit.tn', NULL, '...', 'Tunis', NULL, 'Tunisia', 'Standard', 0.00, 840.00, 'TND', '2025-12-12 10:00:00', '2025-12-12 10:00:00', '2025-12-12 10:00:00', 'pending', NULL),
(2, 'MARAM', 'NJAHI', 'maram.njahi@esprit.tn', NULL, '...', 'Tunis', NULL, 'Tunisia', 'Standard', 0.00, 840.00, 'TND', '2025-12-12 10:15:00', '2025-12-12 10:15:00', '2025-12-12 10:15:00', 'pending', NULL),
(3, 'maram', 'maram', 'marammaram@gmail.com', NULL, '...', 'Tunis', NULL, 'Tunisia', 'Standard', 0.00, 289.99, 'TND', '2025-12-12 10:30:00', '2025-12-12 10:30:00', '2025-12-12 10:30:00', 'pending', NULL),
(4, 'Test', 'User', 'test@example.com', NULL, '...', 'Tunis', NULL, 'Tunisia', 'Express', 9.99, 154.99, 'TND', '2025-12-12 11:00:00', '2025-12-12 11:00:00', '2025-12-12 11:00:00', 'pending', NULL),
(5, 'Client', 'Test', 'client@test.tn', NULL, '...', 'Sfax', NULL, 'Tunisia', 'Standard', 0.00, 145.00, 'TND', '2025-12-12 11:15:00', '2025-12-12 11:15:00', '2025-12-12 11:15:00', 'pending', NULL),
(6, 'John', 'Doe', 'john.doe@mail.com', NULL, '...', 'Sousse', NULL, 'Tunisia', '24h', 19.99, 299.99, 'TND', '2025-12-12 11:30:00', '2025-12-12 11:30:00', '2025-12-12 11:30:00', 'pending', NULL),
(7, 'Jane', 'Smith', 'jane.smith@mail.com', NULL, '...', 'Kairouan', NULL, 'Tunisia', 'Standard', 0.00, 210.00, 'TND', '2025-12-12 11:45:00', '2025-12-12 11:45:00', '2025-12-12 11:45:00', 'pending', NULL),
(8, 'Ahmed', 'Ben Ali', 'ahmed@mail.tn', NULL, '...', 'Monastir', NULL, 'Tunisia', 'Express', 9.99, 164.99, 'TND', '2025-12-12 12:00:00', '2025-12-12 12:00:00', '2025-12-12 12:00:00', 'pending', NULL),
(9, 'Fatima', 'Zahra', 'fatima@mail.tn', NULL, '...', 'Gafsa', NULL, 'Tunisia', 'Standard', 0.00, 280.00, 'TND', '2025-12-12 12:15:00', '2025-12-12 12:15:00', '2025-12-12 12:15:00', 'pending', NULL),
(10, 'Mohamed', 'Hassan', 'mohamed@mail.tn', NULL, '...', 'Djerba', NULL, 'Tunisia', '24h', 19.99, 329.99, 'TND', '2025-12-12 12:30:00', '2025-12-12 12:30:00', '2025-12-12 12:30:00', 'pending', NULL),
(11, 'Leila', 'Mrad', 'leila.mrad@mail.tn', NULL, '...', 'Rades', NULL, 'Tunisia', 'Standard', 0.00, 145.00, 'TND', '2025-12-12 12:45:00', '2025-12-12 12:45:00', '2025-12-12 12:45:00', 'pending', NULL);

-- ===== SAMPLE DATA FOR ORDER_ITEMS TABLE =====
-- Format: (id, order_id, product_name, product_type, size, price, quantity, currency, created_at)

INSERT INTO `order_items` VALUES
(1, 1, 'Prada Paradoxe', 'Eau de Parfum', '100ml', 280.00, 3, 'TND', '2025-12-12 10:00:00'),
(2, 2, 'Prada Paradoxe', 'Eau de Parfum', '100ml', 280.00, 3, 'TND', '2025-12-12 10:15:00'),
(3, 3, 'Prada Paradoxe', 'Eau de Parfum', '50ml', 145.00, 2, 'TND', '2025-12-12 10:30:00'),
(4, 3, 'Prada Paradoxe', 'Eau de Parfum', '75ml', 210.00, 0, 'TND', '2025-12-12 10:30:00'),
(5, 4, 'Prada Paradoxe', 'Eau de Parfum', '50ml', 145.00, 1, 'TND', '2025-12-12 11:00:00'),
(6, 5, 'Prada Paradoxe', 'Eau de Parfum', '50ml', 145.00, 1, 'TND', '2025-12-12 11:15:00'),
(7, 6, 'Prada Paradoxe', 'Eau de Parfum', '75ml', 210.00, 1, 'TND', '2025-12-12 11:30:00'),
(8, 6, 'Prada Paradoxe', 'Eau de Parfum', '50ml', 145.00, 0, 'TND', '2025-12-12 11:30:00'),
(9, 7, 'Prada Paradoxe', 'Eau de Parfum', '75ml', 210.00, 1, 'TND', '2025-12-12 11:45:00'),
(10, 8, 'Prada Paradoxe', 'Eau de Parfum', '50ml', 145.00, 1, 'TND', '2025-12-12 12:00:00'),
(11, 9, 'Prada Paradoxe', 'Eau de Parfum', '100ml', 280.00, 1, 'TND', '2025-12-12 12:15:00'),
(12, 10, 'Prada Paradoxe', 'Eau de Parfum', '100ml', 280.00, 1, 'TND', '2025-12-12 12:30:00'),
(13, 10, 'Prada Paradoxe', 'Eau de Parfum', '50ml', 145.00, 0, 'TND', '2025-12-12 12:30:00'),
(14, 11, 'Prada Paradoxe', 'Eau de Parfum', '50ml', 145.00, 1, 'TND', '2025-12-12 12:45:00'),
(15, 1, 'Prada Paradoxe', 'Eau de Parfum', '50ml', 145.00, 1, 'TND', '2025-12-12 10:00:00'),
(16, 2, 'Prada Paradoxe', 'Eau de Parfum', '50ml', 145.00, 1, 'TND', '2025-12-12 10:15:00'),
(17, 4, 'Prada Paradoxe', 'Eau de Parfum', '75ml', 210.00, 0, 'TND', '2025-12-12 11:00:00');

-- ===== OPTIONAL: USERS TABLE =====
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(120) NOT NULL UNIQUE,
  `password_hash` varchar(255) DEFAULT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `status` varchar(50) DEFAULT 'active',
  PRIMARY KEY (`id`),
  KEY `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ===== OPTIONAL: USER_ADDRESSES TABLE =====
CREATE TABLE IF NOT EXISTS `user_addresses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `address_name` varchar(100) DEFAULT NULL,
  `street_address` varchar(255) NOT NULL,
  `city` varchar(100) NOT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `is_default` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  CONSTRAINT `user_addresses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ===== OPTIONAL: PRODUCTS TABLE =====
CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `sku` varchar(100) DEFAULT NULL UNIQUE,
  `price_50ml` decimal(10,2) DEFAULT NULL,
  `price_75ml` decimal(10,2) DEFAULT NULL,
  `price_100ml` decimal(10,2) DEFAULT NULL,
  `currency` varchar(10) DEFAULT 'TND',
  `image_url` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_sku` (`sku`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert main product
INSERT INTO `products` VALUES
(1, 'Prada Paradoxe', 'Eau de Parfum Premium - Radical Essence Parfum. Notes de néroli, fleur d\'oranger, pistache salée et santal.', 'PRADA-PARADOXE-001', 145.00, 210.00, 280.00, 'TND', 'assets/img/3614273760713_4_1660564197806.webp', 1, '2025-12-12 09:00:00', '2025-12-12 09:00:00');

-- ===== DATABASE SUMMARY =====
-- Total Orders: 11
-- Total Order Items: 17
-- Database Size: ~48 kio
-- Character Set: utf8mb4_general_ci
-- Engine: InnoDB
-- 
-- To import this file on another laptop:
-- 1. Open phpMyAdmin or MySQL Workbench
-- 2. Create new database or select parfum_store
-- 3. Go to Import tab
-- 4. Select this SQL file
-- 5. Click Import
--
-- Or from command line:
-- mysql -u root -p parfum_store < database_export.sql
