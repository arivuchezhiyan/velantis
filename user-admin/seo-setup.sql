-- SEO Metadata Table for Velantis Dermatology
-- Run this SQL in your phpMyAdmin or MySQL client

CREATE TABLE IF NOT EXISTS `seo_metadata` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `page_uri` VARCHAR(255) NOT NULL UNIQUE,
  `title` VARCHAR(255) DEFAULT NULL,
  `description` TEXT DEFAULT NULL,
  `keywords` TEXT DEFAULT NULL,
  `robots` VARCHAR(100) DEFAULT 'index, follow',
  `canonical_url` VARCHAR(255) DEFAULT NULL,
  `og_title` VARCHAR(255) DEFAULT NULL,
  `og_description` TEXT DEFAULT NULL,
  `og_image` VARCHAR(500) DEFAULT NULL,
  `twitter_title` VARCHAR(255) DEFAULT NULL,
  `twitter_description` TEXT DEFAULT NULL,
  `twitter_image` VARCHAR(500) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Populate default pages
INSERT INTO `seo_metadata` (`page_uri`, `title`, `description`, `keywords`, `robots`, `canonical_url`, `og_title`, `og_description`, `og_image`, `twitter_title`, `twitter_description`, `twitter_image`)
VALUES
('index.php', 'Best Dermatology Clinic in Chennai | Velantis Dermatology', 'Velantis Dermatology provides advanced skin, hair, and cosmetic treatments in Chennai with experienced dermatologists.', 'Dermatology Clinic Chennai, Skin Specialist Chennai, Acne Treatment Chennai', 'index, follow', 'https://www.velantisdermatology.com/', 'Best Dermatology Clinic in Chennai', 'Advanced skin and cosmetic treatments in Chennai.', 'https://www.velantisdermatology.com/assets/images/og-image.jpg', 'Best Dermatology Clinic in Chennai', 'Advanced skin and hair treatments in Chennai.', 'https://www.velantisdermatology.com/assets/images/twitter-image.jpg'),
('acne-treatment.php', 'Acne & Acne Scar Treatment in Chennai | Velantis Dermatology', 'Expert dermatologist-led Acne and Acne Scar Treatment in Chennai at Velantis Dermatology. Effective solutions for active pimples, blackheads, hormonal breakouts, and acne scars.', 'Acne Treatment Chennai, Acne Scar Treatment Chennai, Pimple Treatment Chennai', 'index, follow', 'https://www.velantisdermatology.com/acne-treatment', 'Acne & Acne Scar Treatment in Chennai', 'Effective solutions for active pimples, blackheads, hormonal breakouts, and acne scars.', 'https://www.velantisdermatology.com/assets/images/og-image.jpg', 'Acne & Acne Scar Treatment in Chennai', 'Effective solutions for active pimples and acne scars.', 'https://www.velantisdermatology.com/assets/images/twitter-image.jpg'),
('about-us.php', 'About Us | Velantis Dermatology – Best Dermatologist-Led Skin Clinic in Chennai', 'Learn about Velantis Dermatology – a doctor-led, science-driven skin clinic in Chennai. Meet our expert team and discover our ethical, evidence-based approach to dermatology care.', 'About Velantis, Dr Janani Sree C M, Dermatology Clinic Chennai', 'index, follow', 'https://www.velantisdermatology.com/about-us', 'About Us | Velantis Dermatology', 'Learn about Velantis Dermatology – a doctor-led, science-driven skin clinic in Chennai.', 'https://www.velantisdermatology.com/assets/images/og-image.jpg', 'About Us | Velantis Dermatology', 'Learn about Velantis Dermatology – a doctor-led, science-driven skin clinic.', 'https://www.velantisdermatology.com/assets/images/twitter-image.jpg')
ON DUPLICATE KEY UPDATE `page_uri` = VALUES(`page_uri`);
