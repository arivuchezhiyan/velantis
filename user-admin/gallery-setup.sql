-- Gallery Table for Velantis Dermatology
-- Run this SQL in your phpMyAdmin or MySQL client

CREATE TABLE IF NOT EXISTS `gallery` (
  `gallery_id` INT AUTO_INCREMENT PRIMARY KEY,
  `image_title` VARCHAR(255) NOT NULL,
  `image_path` VARCHAR(500) NOT NULL,
  `category` VARCHAR(100) DEFAULT 'general',
  `sort_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
