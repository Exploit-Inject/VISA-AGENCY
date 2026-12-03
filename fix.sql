-- SQL incremental updates for adding Visa Services Ads and Flight Deals Ads sections

CREATE TABLE IF NOT EXISTS `visa_ads` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `media_path` VARCHAR(255) NULL,
  `media_type` VARCHAR(10) NOT NULL DEFAULT 'image',
  `title` VARCHAR(255) NULL,
  `description` TEXT NULL,
  `layout` VARCHAR(20) NOT NULL DEFAULT 'text_right',
  `button_text` VARCHAR(100) NULL,
  `button_url` VARCHAR(255) NULL,
  `order_index` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `flight_ads` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `media_path` VARCHAR(255) NULL,
  `media_type` VARCHAR(10) NOT NULL DEFAULT 'image',
  `title` VARCHAR(255) NULL,
  `description` TEXT NULL,
  `layout` VARCHAR(20) NOT NULL DEFAULT 'text_right',
  `button_text` VARCHAR(100) NULL,
  `button_url` VARCHAR(255) NULL,
  `order_index` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Seed Data for visa_ads
INSERT INTO `visa_ads` (`id`, `media_path`, `media_type`, `title`, `description`, `layout`, `button_text`, `button_url`, `order_index`) VALUES
(1, 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=1200&q=80', 'image', 'Global Visa Consultation', 'Our expert immigration agents guide you through every step of the visa application process. We ensure high success rates for Schengen, UK, US, and Canadian visa profiles by systematically mapping required financial logs and itineraries.', 'text_right', 'Talk with Visa Expert', 'contact', 0)
ON DUPLICATE KEY UPDATE `id`=`id`;

-- Insert Seed Data for flight_ads
INSERT INTO `flight_ads` (`id`, `media_path`, `media_type`, `title`, `description`, `layout`, `button_text`, `button_url`, `order_index`) VALUES
(1, 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1200&q=80', 'image', 'Fly Comfortably Worldwide', 'We map direct flight routes with premier airlines at exclusive negotiated group tariffs. Book Business Class and Economy tickets with flexible date options and immediate transit clearance.', 'text_left', 'Inquire for Flight Route', 'flight', 0)
ON DUPLICATE KEY UPDATE `id`=`id`;
