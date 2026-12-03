-- Database schema for premium VISA Agency & Travel Booking Website

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `admins`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `visas`;
DROP TABLE IF EXISTS `visa_gallery`;
DROP TABLE IF EXISTS `visa_requests`;
DROP TABLE IF EXISTS `flight_requests`;
DROP TABLE IF EXISTS `hotel_requests`;
DROP TABLE IF EXISTS `blog_categories`;
DROP TABLE IF EXISTS `blogs`;
DROP TABLE IF EXISTS `banners`;
DROP TABLE IF EXISTS `contacts`;
DROP TABLE IF EXISTS `settings`;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Admins Table
CREATE TABLE `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `role` VARCHAR(20) NOT NULL DEFAULT 'Admin',
  `permissions` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Users Table (For potential frontend customers)
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(30) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. VISA Country Packages Table
CREATE TABLE `visas` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `country_name` VARCHAR(100) NOT NULL,
  `country_code` VARCHAR(10) NOT NULL,
  `visa_type` VARCHAR(50) NOT NULL, -- e.g., Tourist, Student, Work, Umrah
  `price` DECIMAL(10, 2) NOT NULL,
  `requirements` TEXT NULL, -- Rich-text or detailed requirements
  `processing_time` VARCHAR(50) NULL, -- e.g., 5-7 Working Days
  `documents` TEXT NULL, -- Required documents checklist
  `fees` TEXT NULL, -- Fee breakdown
  `featured_image` VARCHAR(255) NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'Active', -- Active, Inactive
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3.5. VISA Gallery Photos Table
CREATE TABLE `visa_gallery` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `visa_id` INT NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_visa_gallery_visa_id` FOREIGN KEY (`visa_id`) REFERENCES `visas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. VISA Requests Table
CREATE TABLE `visa_requests` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `visa_id` INT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `passport_number` VARCHAR(50) NOT NULL,
  `travel_date` DATE NOT NULL,
  `passport_file` VARCHAR(255) NOT NULL,
  `message` TEXT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'Pending', -- Pending, Processing, Approved, Rejected
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_visa_req_visa_id` FOREIGN KEY (`visa_id`) REFERENCES `visas` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Flight Requests Table
CREATE TABLE `flight_requests` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `departure_from` VARCHAR(100) NOT NULL,
  `arrival_to` VARCHAR(100) NOT NULL,
  `departure_date` DATE NOT NULL,
  `return_date` DATE NULL,
  `passengers` INT NOT NULL DEFAULT 1,
  `cabin_class` VARCHAR(50) NOT NULL, -- Economy, Premium Economy, Business, First
  `full_name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'Pending', -- Pending, Contacted, Confirmed, Cancelled
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Hotel Requests Table
CREATE TABLE `hotel_requests` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `destination` VARCHAR(100) NOT NULL,
  `check_in` DATE NOT NULL,
  `check_out` DATE NOT NULL,
  `guests` INT NOT NULL DEFAULT 1,
  `rooms` INT NOT NULL DEFAULT 1,
  `full_name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'Pending', -- Pending, Contacted, Confirmed, Cancelled
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Blog Categories Table
CREATE TABLE `blog_categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL UNIQUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Blogs Table
CREATE TABLE `blogs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `content` LONGTEXT NOT NULL,
  `category_id` INT NULL,
  `featured_image` VARCHAR(255) NULL,
  `meta_title` VARCHAR(255) NULL,
  `meta_description` TEXT NULL,
  `tags` VARCHAR(255) NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'Published', -- Published, Draft
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_blog_category_id` FOREIGN KEY (`category_id`) REFERENCES `blog_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Banners Table
CREATE TABLE `banners` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `image_path` VARCHAR(255) NOT NULL,
  `title` VARCHAR(255) NULL,
  `subtitle` VARCHAR(255) NULL,
  `link_url` VARCHAR(255) NULL,
  `order_index` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Contacts Table
CREATE TABLE `contacts` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `subject` VARCHAR(150) NOT NULL,
  `message` TEXT NOT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'New', -- New, Read, Replied
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Settings Table
CREATE TABLE `settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `setting_value` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ==========================================
-- SEED DATA (DEFAULT VALUES)
-- ==========================================

-- Admin User: Username: admin, Password: adminPassword123 (hashed below)
-- Hashed using password_hash('adminPassword123', PASSWORD_BCRYPT)
INSERT INTO `admins` (`id`, `username`, `password`, `email`, `role`, `permissions`) VALUES
(1, 'admin', '$2y$10$UuO4b5tB0aUpl.R4.V1Pze5M.LzC10d.Q6K15WJ7L3B5dYn415K2q', 'admin@travelagency.com', 'SuperAdmin', 'all');

-- Settings Seed Data
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('site_name', 'AeroVisa & Travels'),
('site_description', 'Premium VISA processing, flight reservations, and luxury hotel booking. Fast, reliable, and secure travel solutions.'),
('google_analytics', 'UA-XXXXX-Y'),
('social_facebook', 'https://facebook.com/aerovisa'),
('social_twitter', 'https://twitter.com/aerovisa'),
('social_instagram', 'https://instagram.com/aerovisa'),
('social_linkedin', 'https://linkedin.com/company/aerovisa'),
('footer_text', '© 2026 AeroVisa & Travels. All rights reserved. Your trusted gateway to global destinations.'),
('footer_about_text', 'My Air Ticket is a premier international tourism agency specializing in expedited visa processing, personalized flight mapping, and curated luxury hotel reservations.'),
('contact_address', '121 Elite Boulevard, Suite 500, Gulshan, Dhaka, Bangladesh'),
('contact_phone', '+880 1712 345678'),
('contact_email', 'info@aerovisa-travels.com'),
('whatsapp_number', '8801712345678'),
('logo_url', ''),
('favicon_url', ''),
('hotline_phone', ''),
('custom_phone_label', 'For US Visa'),
('custom_phone_number', '');

-- Banners Seed Data (Dummy paths, will default beautifully in frontend if empty)
INSERT INTO `banners` (`id`, `image_path`, `title`, `subtitle`, `link_url`, `order_index`) VALUES
(1, 'assets/images/banner1.jpg', 'Fly Seamlessly Worldwide', 'Hassle-Free VISA Processing & Premium Travel Booking', 'visa.php', 0),
(2, 'assets/images/banner2.jpg', 'Luxury Hotels at Best Rates', 'Curated accommodation matching premium tastes globally', 'hotel.php', 1),
(3, 'assets/images/banner3.jpg', 'Exclusive Flight Deals Available', 'Find the cheapest Business and Economy class routes instantly', 'flight.php', 2);

-- Blog Categories Seed Data
INSERT INTO `blog_categories` (`id`, `name`, `slug`) VALUES
(1, 'Travel Guides', 'travel-guides'),
(2, 'VISA Tips', 'visa-tips'),
(3, 'Hotel Reviews', 'hotel-reviews'),
(4, 'Company News', 'company-news');

-- VISA Packages Seed Data
INSERT INTO `visas` (`id`, `country_name`, `country_code`, `visa_type`, `price`, `requirements`, `processing_time`, `documents`, `fees`, `featured_image`, `status`) VALUES
(1, 'United Kingdom', 'GB', 'Tourist', 220.00, 'UK Tourist visa requires demonstrating strong ties to your home country, financial sufficiency, and a clear itinerary. Valid for 6 months standard.', '15 Working Days', 'Completed UK Visa Form, Passport valid for 6 months, 6 Months Bank Statement, Employment Verification Letter, Hotel Reservation & Flight Itinerary', 'Standard Processing Fee: £115, Agency Service Fee: $75', 'assets/images/countries/uk.jpg', 'Active'),
(2, 'Canada', 'CA', 'Tourist', 250.00, 'Temporary Resident Visa for Canada requires proof of ties to home country, financial assets, and travel history.', '20 Working Days', 'Completed Application Form, Valid Passport, Digital Photo, Proof of Financial Funds, Letter of Explanation, Travel History Docs', 'Canada Embassy Fee: $100 CAD, Biometrics Fee: $85 CAD, Service Fee: $80 USD', 'assets/images/countries/canada.jpg', 'Active'),
(3, 'Schengen (France)', 'FR', 'Tourist', 180.00, 'Schengen VISA for France allows free movement across 27 European countries for up to 90 days.', '10-12 Working Days', 'Schengen Form, Passport with at least two blank pages, Travel Health Insurance (min €30,000 cover), Detailed Travel Schedule, Proof of Income', 'Schengen Visa Fee: €80, Agency Handling Fee: $90', 'assets/images/countries/france.jpg', 'Active'),
(4, 'Saudi Arabia', 'SA', 'Umrah', 350.00, 'Umrah VISA facilitates holy pilgrimage. Valid for 90 days from arrival.', '5 Working Days', 'Valid Passport, Passport size photo with white background, Meningitis Vaccination Certificate, Confirmed Return Ticket', 'Umrah Package Visa Fee: $250, Service Fee: $100', 'assets/images/countries/saudi.jpg', 'Active'),
(5, 'Thailand', 'TH', 'Tourist', 60.00, 'Thailand tourist visa is ideal for leisure trips. Valid for single entry up to 60 days.', '3-5 Working Days', 'Completed Application Form, Passport, 2 Recent Photos, 3 Months Bank Statement (min $700 equivalent), Flight ticket in and out of Thailand', 'Embassy Fee: $40, Agency Fee: $20', 'assets/images/countries/thailand.jpg', 'Active'),
(6, 'United States', 'US', 'Tourist (B1/B2)', 290.00, 'US B1/B2 Visa for tourism and business. Requires DS-160 submission and in-person embassy interview.', '15-30 Days (Interview wait times vary)', 'DS-160 Confirmation Page, Interview Appointment Letter, Valid Passport, Proof of Income, Property documents, Travel plans', 'MRV Fee: $185, Consultation & Support Fee: $105', 'assets/images/countries/usa.jpg', 'Active'),
(7, 'Australia', 'AU', 'Tourist', 210.00, 'Australia Visitor Visa (Subclass 600) allows travel for tourism or business visitor purposes up to 3, 6, or 12 months.', '15-20 Working Days', 'Completed Online Application, Current Valid Passport, Recent Passport Photo, Bank statement (6 months), Payslips / Employment Letter, Detailed itinerary.', 'Visa Fee: $190 AUD, Service Fee: $80 USD', 'assets/images/countries/australia.jpg', 'Active'),
(8, 'Turkey', 'TR', 'Tourist', 90.00, 'Turkey eVisa or sticker visa depending on nationality. Enables tourism and short business visits up to 30 or 90 days.', '5-7 Working Days', 'Passport valid for 6 months, Completed application form, Bank statement (last 3 months), Travel insurance, Return ticket, Hotel booking.', 'Visa Fee: $60 USD, Agency Service Fee: $30 USD', 'assets/images/countries/turkey.jpg', 'Active'),
(9, 'Malaysia', 'MY', 'Tourist', 50.00, 'Malaysia eVisa is valid for single entry tourism stays up to 30 days. Perfect for a quick Southeast Asian getaway.', '3 Working Days', 'Valid Passport, Digital Photo (white background), Confirmed return flight ticket, Hotel booking reservation, Bank statement (min $1000 equivalent).', 'eVisa Processing Fee: $20, Service Fee: $30', 'assets/images/countries/malaysia.jpg', 'Active');

-- Blogs Seed Data
INSERT INTO `blogs` (`id`, `title`, `slug`, `content`, `category_id`, `featured_image`, `meta_title`, `meta_description`, `tags`, `status`) VALUES
(1, 'Ultimate UK VISA Guide: Avoid Common Rejections', 'ultimate-uk-visa-guide', '<p>Securing a UK Tourist VISA can be daunting due to strict regulations. The key to a successful UK VISA lies in transparency. Over 40% of rejections stem from insufficient proof of financial funds or vague employment declarations.</p><h4>1. Financial Statements</h4><p>Ensure your bank statement shows a steady accumulation of funds. Sudden, large deposits without matching explanations will trigger red flags.</p><h4>2. Strong Home Ties</h4><p>You must demonstrate that you have reasons to return, such as real estate assets, family dependencies, or a stable career in your home country.</p>', 2, 'assets/images/blogs/uk-visa-blog.jpg', 'How to Get a UK Tourist VISA Successfully', 'Learn the best tips and secrets to secure a UK tourist VISA. Learn what documents are critical and how to present your bank statement.', 'uk-visa,travel-tips,visa-guide', 'Published'),
(2, 'Top 10 Boutique Hotels in Paris for 2026', 'top-10-boutique-hotels-paris', '<p>Paris is a city of dreams, but where you stay can make or break your European holiday. In this guide, we review the absolute best boutique hotels that combine standard Parisian charm with premium glassmorphism architecture and dynamic, personalized services.</p><p>From the heart of Le Marais to quiet corners in Montmartre, discover Paris like never before.</p>', 3, 'assets/images/blogs/paris-hotels.jpg', '10 Best Boutique Hotels in Paris (2026)', 'Discover the finest, handpicked boutique hotels in Paris for your next vacation, featuring luxury amenities and great locations.', 'paris,hotel-review,france', 'Published'),
(3, 'Essential Travel Checklist Before Your First International Flight', 'essential-travel-checklist-international-flight', '<p>Packing for your first trip overseas? Don\'t forget the essentials. In this blog post, we break down critical travel rules, baggage weight guidelines, and how to keep digital copies of your passport and visas secure on your mobile phone.</p><p>We also outline top gadgets every frequent flyer needs.</p>', 1, 'assets/images/blogs/checklist-blog.jpg', 'Pre-Flight International Travel Checklist', 'A complete checklist for first-time international travelers, covering packing tips, document security, and airport procedures.', 'travel-checklist,flying,tips', 'Published'),
(4, 'Exploring Tokyo: A First-Timer\'s Guide to Japan', 'exploring-tokyo-japan-guide', '<p>Tokyo is a seamless fusion of futuristic neon-lit skyscrapers and ancient Shinto shrines. For first-time travelers, navigating this massive metropolis can feel overwhelming yet incredibly thrilling.</p><h4>1. Navigating Public Transit</h4><p>Get a Suica or Pasmo card immediately. The subway system is vast, clean, and perfectly on time.</p><h4>2. Must-Visit Neighborhoods</h4><p>Experience Shibuya Crossing, shop in luxury Ginza, explore historic Asakusa, and dive into anime culture in Akihabara.</p>', 1, 'assets/images/blogs/tokyo-blog.jpg', 'Tokyo First-Time Travel Guide', 'Everything you need to know about visiting Tokyo for the first time, including public transit and top locations.', 'tokyo,japan,travel-guide', 'Published'),
(5, 'How to Prepare Your Financial Statement for Schengen Visa', 'schengen-visa-bank-statement-tips', '<p>Embassy officers scrutinize bank statements to ensure you have sufficient funds and a genuine intention to return home. Avoid these common financial declaration mistakes.</p><h4>1. Avoid Large Sudden Deposits</h4><p>Any large deposits must be backed by official documents (like property sale or salary bonuses). Unexplained funds trigger immediate rejection.</p><h4>2. Maintain Minimum Balance</h4><p>Ensure your account balance meets or exceeds the embassy’s daily spending requirement for the duration of your stay plus flight and hotel bookings.</p>', 2, 'assets/images/blogs/schengen-financial.jpg', 'Bank Statement Prep for Schengen Visa', 'Step-by-step tips on preparing your bank statements for Schengen visa applications to avoid rejection.', 'schengen,visa-tips,finance', 'Published'),
(6, 'Top Luxury Resorts in Maldives for Couples', 'top-luxury-maldives-resorts', '<p>Maldives is synonymous with ultimate luxury and romance. From overwater villas with private slides to underwater dining experiences, we review the top 3 resorts for couples in 2026.</p><p>Discover the finest dining, private butler service, and beautiful marine reefs.</p>', 3, 'assets/images/blogs/maldives-resorts.jpg', 'Best Maldives Luxury Resorts 2026', 'A curated list of top honeymoon and romantic luxury resorts in the Maldives with private overwater villas.', 'maldives,resorts,luxury-stay', 'Published'),
(7, 'AeroVisa Expands Services to Canada & Australia', 'aerovisa-expands-services-canada-australia', '<p>We are excited to announce the expansion of our visa documentation mapping and flight scheduling services for Canada and Australia. Clients can now submit online inquiries and expect response within 2 hours.</p><p>Our dedicated visa agents are ready to support your application files.</p>', 4, 'assets/images/blogs/expansion-news.jpg', 'AeroVisa Service Expansion Announcement', 'Official news on AeroVisa expanding visa support services to Australia and Canada starting June 2026.', 'news,expansion,canada,australia', 'Published'),
(8, 'Top 5 Hidden Gems to Visit in Italy this Summer', 'top-5-hidden-gems-italy', '<p>Italy is home to famous landmarks, but beyond Rome, Florence, and Venice lies a hidden paradise of quiet coastal villages, medieval hill towns, and pristine lakes.</p><p>Skip the massive crowds this summer and explore the authentic beauty of places like Matera, Umbria, and Elba Island.</p>', 1, 'assets/images/blogs/italy-gems.jpg', '5 Off-the-Beaten-Path Places in Italy', 'Explore Italy’s best hidden gems, away from massive crowds, including medieval towns and quiet beaches.', 'italy,travel-tips,hidden-gems', 'Published'),
(9, 'Understanding Visa Free Entry & eVisa Policies for 2026', 'visa-free-and-evisa-policies-2026', '<p>Global travel requirements are evolving fast. In 2026, many major destinations are transitioning to digital eVisa and electronic authorization programs.</p><h4>1. European ETIAS System</h4><p>Understand the new electronic travel permission required for visa-free travelers entering Schengen countries.</p><h4>2. Sticker vs eVisa Systems</h4><p>Learn when you need an in-person embassy sticker and when a digital eVisa is sufficient.</p>', 2, 'assets/images/blogs/visa-policies-2026.jpg', 'eVisa and Travel Policy Changes 2026', 'A comprehensive breakdown of new digital visa policies, ETIAS travel authorization, and eVisa rules for 2026.', 'evisa,etias,travel-policy', 'Published');

-- ==========================================================================
-- LIVE DATABASE INCREMENTAL UPDATES & MIGRATIONS
-- ==========================================================================
-- If your website is already live and you do not want to reset your existing database tables,
-- you can copy and execute the following queries to update your settings, visas, and blogs safely:

-- 1. Add Hotline, Custom Visa Phone, and Footer About Us settings to settings table
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES 
('hotline_phone', ''),
('custom_phone_label', ''),
('custom_phone_number', ''),
('footer_about_text', 'My Air Ticket is a premier international tourism agency specializing in expedited visa processing, personalized flight mapping, and curated luxury hotel reservations.')
ON DUPLICATE KEY UPDATE `setting_key`=`setting_key`;

-- 2. Add 3 new VISA packages to visas table (to reach 9 pieces total)
INSERT INTO `visas` (`id`, `country_name`, `country_code`, `visa_type`, `price`, `requirements`, `processing_time`, `documents`, `fees`, `featured_image`, `status`) VALUES
(7, 'Australia', 'AU', 'Tourist', 210.00, 'Australia Visitor Visa (Subclass 600) allows travel for tourism or business visitor purposes up to 3, 6, or 12 months.', '15-20 Working Days', 'Completed Online Application, Current Valid Passport, Recent Passport Photo, Bank statement (6 months), Payslips / Employment Letter, Detailed itinerary.', 'Visa Fee: $190 AUD, Service Fee: $80 USD', 'assets/images/countries/australia.jpg', 'Active'),
(8, 'Turkey', 'TR', 'Tourist', 90.00, 'Turkey eVisa or sticker visa depending on nationality. Enables tourism and short business visits up to 30 or 90 days.', '5-7 Working Days', 'Passport valid for 6 months, Completed application form, Bank statement (last 3 months), Travel insurance, Return ticket, Hotel booking.', 'Visa Fee: $60 USD, Agency Service Fee: $30 USD', 'assets/images/countries/turkey.jpg', 'Active'),
(9, 'Malaysia', 'MY', 'Tourist', 50.00, 'Malaysia eVisa is valid for single entry tourism stays up to 30 days. Perfect for a quick Southeast Asian getaway.', '3 Working Days', 'Valid Passport, Digital Photo (white background), Confirmed return flight ticket, Hotel booking reservation, Bank statement (min $1000 equivalent).', 'eVisa Processing Fee: $20, Service Fee: $30', 'assets/images/countries/malaysia.jpg', 'Active')
ON DUPLICATE KEY UPDATE `country_name`=VALUES(`country_name`), `visa_type`=VALUES(`visa_type`), `price`=VALUES(`price`), `requirements`=VALUES(`requirements`), `processing_time`=VALUES(`processing_time`), `documents`=VALUES(`documents`), `fees`=VALUES(`fees`), `featured_image`=VALUES(`featured_image`), `status`=VALUES(`status`);

-- 3. Add 6 new articles to blogs table (to reach 9 pieces total)
INSERT INTO `blogs` (`id`, `title`, `slug`, `content`, `category_id`, `featured_image`, `meta_title`, `meta_description`, `tags`, `status`) VALUES
(4, 'Exploring Tokyo: A First-Timer\'s Guide to Japan', 'exploring-tokyo-japan-guide', '<p>Tokyo is a seamless fusion of futuristic neon-lit skyscrapers and ancient Shinto shrines. For first-time travelers, navigating this massive metropolis can feel overwhelming yet incredibly thrilling.</p><h4>1. Navigating Public Transit</h4><p>Get a Suica or Pasmo card immediately. The subway system is vast, clean, and perfectly on time.</p><h4>2. Must-Visit Neighborhoods</h4><p>Experience Shibuya Crossing, shop in luxury Ginza, explore historic Asakusa, and dive into anime culture in Akihabara.</p>', 1, 'assets/images/blogs/tokyo-blog.jpg', 'Tokyo First-Time Travel Guide', 'Everything you need to know about visiting Tokyo for the first time, including public transit and top locations.', 'tokyo,japan,travel-guide', 'Published'),
(5, 'How to Prepare Your Financial Statement for Schengen Visa', 'schengen-visa-bank-statement-tips', '<p>Embassy officers scrutinize bank statements to ensure you have sufficient funds and a genuine intention to return home. Avoid these common financial declaration mistakes.</p><h4>1. Avoid Large Sudden Deposits</h4><p>Any large deposits must be backed by official documents (like property sale or salary bonuses). Unexplained funds trigger immediate rejection.</p><h4>2. Maintain Minimum Balance</h4><p>Ensure your account balance meets or exceeds the embassy’s daily spending requirement for the duration of your stay plus flight and hotel bookings.</p>', 2, 'assets/images/blogs/schengen-financial.jpg', 'Bank Statement Prep for Schengen Visa', 'Step-by-step tips on preparing your bank statements for Schengen visa applications to avoid rejection.', 'schengen,visa-tips,finance', 'Published'),
(6, 'Top Luxury Resorts in Maldives for Couples', 'top-luxury-maldives-resorts', '<p>Maldives is synonymous with ultimate luxury and romance. From overwater villas with private slides to underwater dining experiences, we review the top 3 resorts for couples in 2026.</p><p>Discover the finest dining, private butler service, and beautiful marine reefs.</p>', 3, 'assets/images/blogs/maldives-resorts.jpg', 'Best Maldives Luxury Resorts 2026', 'A curated list of top honeymoon and romantic luxury resorts in the Maldives with private overwater villas.', 'maldives,resorts,luxury-stay', 'Published'),
(7, 'AeroVisa Expands Services to Canada & Australia', 'aerovisa-expands-services-canada-australia', '<p>We are excited to announce the expansion of our visa documentation mapping and flight scheduling services for Canada and Australia. Clients can now submit online inquiries and expect response within 2 hours.</p><p>Our dedicated visa agents are ready to support your application files.</p>', 4, 'assets/images/blogs/expansion-news.jpg', 'AeroVisa Service Expansion Announcement', 'Official news on AeroVisa expanding visa support services to Australia and Canada starting June 2026.', 'news,expansion,canada,australia', 'Published'),
(8, 'Top 5 Hidden Gems to Visit in Italy this Summer', 'top-5-hidden-gems-italy', '<p>Italy is home to famous landmarks, but beyond Rome, Florence, and Venice lies a hidden paradise of quiet coastal villages, medieval hill towns, and pristine lakes.</p><p>Skip the massive crowds this summer and explore the authentic beauty of places like Matera, Umbria, and Elba Island.</p>', 1, 'assets/images/blogs/italy-gems.jpg', '5 Off-the-Beaten-Path Places in Italy', 'Explore Italy’s best hidden gems, away from massive crowds, including medieval towns and quiet beaches.', 'italy,travel-tips,hidden-gems', 'Published'),
(9, 'Understanding Visa Free Entry & eVisa Policies for 2026', 'visa-free-and-evisa-policies-2026', '<p>Global travel requirements are evolving fast. In 2026, many major destinations are transitioning to digital eVisa and electronic authorization programs.</p><h4>1. European ETIAS System</h4><p>Understand the new electronic travel permission required for visa-free travelers entering Schengen countries.</p><h4>2. Sticker vs eVisa Systems</h4><p>Learn when you need an in-person embassy sticker and when a digital eVisa is sufficient.</p>', 2, 'assets/images/blogs/visa-policies-2026.jpg', 'eVisa and Travel Policy Changes 2026', 'A comprehensive breakdown of new digital visa policies, ETIAS travel authorization, and eVisa rules for 2026.', 'evisa,etias,travel-policy', 'Published')
ON DUPLICATE KEY UPDATE `title`=VALUES(`title`), `slug`=VALUES(`slug`), `content`=VALUES(`content`), `category_id`=VALUES(`category_id`), `featured_image`=VALUES(`featured_image`), `meta_title`=VALUES(`meta_title`), `meta_description`=VALUES(`meta_description`), `tags`=VALUES(`tags`), `status`=VALUES(`status`);


-- Insert 9 more VISA packages to visas table (IDs 10 to 18)
INSERT INTO `visas` (`id`, `country_name`, `country_code`, `visa_type`, `price`, `requirements`, `processing_time`, `documents`, `fees`, `featured_image`, `status`) VALUES
(10, 'Singapore', 'SG', 'Tourist', 110.00, 'Singapore tourist visa enables stay up to 30 days. Perfect for shopping and leisure.', '4 Working Days', 'Valid Passport, 2 Recent Photos, Visa Application Form, Confirmed Hotel & Flight bookings, Bank Statement (last 3 months).', 'Embassy Fee: $30, Agency Fee: $80', 'assets/images/countries/singapore.jpg', 'Active'),
(11, 'United Arab Emirates', 'AE', 'Tourist', 150.00, 'UAE tourist visa is valid for 30 or 60 days stay. Easy digital processing.', '3 Working Days', 'Passport color copy (valid 6 months), Passport size photograph (white background), Confirmed return ticket.', 'Visa Processing Fee: $100, Agency Fee: $50', 'assets/images/countries/uae.jpg', 'Active'),
(12, 'Japan', 'JP', 'Tourist', 80.00, 'Japan tourist visa for sightseeing, visiting friends/relatives. Single or double entry.', '7 Working Days', 'Valid Passport, Visa Application Form, 1 Photo, Travel Itinerary, Bank Certificate, Tax return documents.', 'Visa Fee: $30, Service Fee: $50', 'assets/images/countries/japan.jpg', 'Active'),
(13, 'Indonesia', 'ID', 'Tourist', 75.00, 'Indonesia Visa on Arrival or tourist visa for visiting Bali and other beautiful spots.', '5 Working Days', 'Valid Passport, 2 Photos, Return ticket, Proof of accommodation, Bank statement showing sufficient funds.', 'Visa Fee: $35, Processing Fee: $40', 'assets/images/countries/indonesia.jpg', 'Active'),
(14, 'Maldives', 'MV', 'Tourist', 120.00, 'Maldives offers visa on arrival, but pre-arranged extensions and packages can be configured.', '2 Working Days', 'Passport valid for 6 months, Confirmed voucher/accommodation, Return flight ticket, IMUGA traveler declaration.', 'Processing Fee: $50, Service Fee: $70', 'assets/images/countries/maldives.jpg', 'Active'),
(15, 'Switzerland', 'CH', 'Tourist', 195.00, 'Schengen VISA for Switzerland allows visiting the Swiss Alps and Europe. Requires biometric registration.', '12 Working Days', 'Schengen Visa Form, Passport, 2 Passport Photos, Travel Insurance (€30,000 min), Employment Letter, Detailed Swiss Travel Plan.', 'Schengen Visa Fee: €80, Agency Fee: $100', 'assets/images/countries/switzerland.jpg', 'Active'),
(16, 'Italy', 'IT', 'Tourist', 190.00, 'Schengen VISA for Italy. Explore Rome, Venice, and Florence.', '15 Working Days', 'Completed Visa Application Form, Valid Passport, Travel Insurance, Return Flights, Hotel bookings, Bank Statement (6 months).', 'Visa Fee: €80, Processing Fee: $95', 'assets/images/countries/italy.jpg', 'Active'),
(17, 'Egypt', 'EG', 'Tourist', 95.00, 'Egypt tourist visa to witness the Pyramids and Cruise the Nile.', '6 Working Days', 'Valid Passport, 2 passport size photos, Completed form, Bank statement (last 3 months), Confirmed flight details.', 'Embassy Fee: $25, Service Fee: $70', 'assets/images/countries/egypt.jpg', 'Active'),
(18, 'Sri Lanka', 'LK', 'Tourist', 65.00, 'Sri Lanka ETA (Electronic Travel Authorization) for short tourist visits up to 30 days.', '2 Working Days', 'Valid Passport, Digital Photo, Return flight itinerary, Proof of funds.', 'ETA Fee: $35, Service Fee: $30', 'assets/images/countries/srilanka.jpg', 'Active')
ON DUPLICATE KEY UPDATE 
  `country_name`=VALUES(`country_name`), 
  `country_code`=VALUES(`country_code`), 
  `visa_type`=VALUES(`visa_type`), 
  `price`=VALUES(`price`), 
  `requirements`=VALUES(`requirements`), 
  `processing_time`=VALUES(`processing_time`), 
  `documents`=VALUES(`documents`), 
  `fees`=VALUES(`fees`), 
  `featured_image`=VALUES(`featured_image`), 
  `status`=VALUES(`status`);

-- Create hotels table
CREATE TABLE IF NOT EXISTS `hotels` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `hotel_name` VARCHAR(255) NOT NULL,
  `location` VARCHAR(255) NOT NULL,
  `rating` DECIMAL(3, 1) NOT NULL DEFAULT 5.0,
  `price` DECIMAL(10, 2) NOT NULL,
  `featured_image` VARCHAR(255) NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed 18 hotels
INSERT INTO `hotels` (`id`, `hotel_name`, `location`, `rating`, `price`, `featured_image`, `status`) VALUES
(1, 'The Ritz-Carlton Premium', 'Singapore Central, Singapore', 4.9, 299.00, 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=600&q=80', 'Active'),
(2, 'Amangiri Wilderness Oasis', 'Canyon Point, Utah, USA', 4.8, 450.00, 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=600&q=80', 'Active'),
(3, 'Le Bristol Palace Hotel', 'Rue du Faubourg Saint-Honoré, Paris', 5.0, 380.00, 'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=600&q=80', 'Active'),
(4, 'Marina Bay Sands Luxury', 'Bayfront Avenue, Singapore', 4.9, 350.00, 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=600&q=80', 'Active'),
(5, 'Burj Al Arab Jumeirah', 'Jumeirah Beach Road, Dubai, UAE', 4.9, 899.00, 'https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=600&q=80', 'Active'),
(6, 'The Plaza Fifth Avenue', 'Fifth Avenue, New York, USA', 4.8, 420.00, 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?auto=format&fit=crop&w=600&q=80', 'Active'),
(7, 'One&Only Reethi Rah', 'North Malé Atoll, Maldives', 5.0, 750.00, 'https://images.unsplash.com/photo-1439066615861-d1af74d74000?auto=format&fit=crop&w=600&q=80', 'Active'),
(8, 'Shangri-La Bosphorus', 'Besiktas, Istanbul, Turkey', 4.7, 260.00, 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=600&q=80', 'Active'),
(9, 'Mandarin Oriental Luxury', 'Kuala Lumpur City Centre, Malaysia', 4.8, 199.00, 'https://images.unsplash.com/photo-1560200353-ce0a76b1d438?auto=format&fit=crop&w=600&q=80', 'Active'),
(10, 'The Savoy Historic Luxury', 'Strand, London, United Kingdom', 4.9, 450.00, 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=600&q=80', 'Active'),
(11, 'Atlantis The Royal Resort', 'Palm Jumeirah, Dubai, UAE', 5.0, 650.00, 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=600&q=80', 'Active'),
(12, 'Aman Kyoto Forest Sanctuary', 'Kita-ku, Kyoto, Japan', 4.9, 800.00, 'https://images.unsplash.com/photo-1564507592333-c60657eea523?auto=format&fit=crop&w=600&q=80', 'Active'),
(13, 'Four Seasons Sayan Resort', 'Ubud, Bali, Indonesia', 4.8, 520.00, 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?auto=format&fit=crop&w=600&q=80', 'Active'),
(14, 'Soneva Jani Water Retreat', 'Noonu Atoll, Maldives', 5.0, 1200.00, 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=600&q=80', 'Active'),
(15, 'Badrutt\'s Palace Classic', 'St. Moritz, Switzerland', 4.9, 690.00, 'https://images.unsplash.com/photo-1517840901100-8179e982acb7?auto=format&fit=crop&w=600&q=80', 'Active'),
(16, 'Belmond Hotel Caruso Palace', 'Ravello, Amalfi Coast, Italy', 4.9, 740.00, 'https://images.unsplash.com/photo-1498503182468-3b51cbb6cb24?auto=format&fit=crop&w=600&q=80', 'Active'),
(17, 'Marriott Mena House Pyramids', 'Giza, Cairo, Egypt', 4.8, 220.00, 'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?auto=format&fit=crop&w=600&q=80', 'Active'),
(18, 'The Kingsbury City Hotel', 'Colombo Centre, Sri Lanka', 4.7, 130.00, 'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?auto=format&fit=crop&w=600&q=80', 'Active'),
(19, 'Marina Bay Sands SkyPark', 'Bayfront Avenue, Singapore', 4.9, 410.00, 'https://images.unsplash.com/photo-1517840901100-8179e982acb7?auto=format&fit=crop&w=600&q=80', 'Active'),
(20, 'Burj Al Arab Royal Suite', 'Jumeirah Beach Road, Dubai, UAE', 5.0, 1499.00, 'https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=600&q=80', 'Active'),
(21, 'Chateau de Versailles Hotel', 'Versailles, Paris, France', 4.9, 950.00, 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=600&q=80', 'Active'),
(22, 'The Plaza Royal Suite', 'Fifth Avenue, New York, USA', 4.8, 1250.00, 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?auto=format&fit=crop&w=600&q=80', 'Active'),
(23, 'Soneva Fushi Villa', 'Baa Atoll, Maldives', 5.0, 1600.00, 'https://images.unsplash.com/photo-1439066615861-d1af74d74000?auto=format&fit=crop&w=600&q=80', 'Active'),
(24, 'Villa d\'Este Palace', 'Lake Como, Italy', 4.9, 980.00, 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=600&q=80', 'Active'),
(25, 'The Oberoi Amarvilas Taj View', 'Taj East Gate Road, Agra, India', 4.9, 380.00, 'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?auto=format&fit=crop&w=600&q=80', 'Active'),
(26, 'Sofitel Legend Old Cataract', 'Aswan, Egypt', 4.8, 310.00, 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=600&q=80', 'Active'),
(27, 'Amanjiwo Resort', 'Borobudur, Central Java, Indonesia', 4.9, 620.00, 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?auto=format&fit=crop&w=600&q=80', 'Active')
ON DUPLICATE KEY UPDATE 
  `hotel_name`=VALUES(`hotel_name`), 
  `location`=VALUES(`location`), 
  `rating`=VALUES(`rating`), 
  `price`=VALUES(`price`), 
  `featured_image`=VALUES(`featured_image`), 
  `status`=VALUES(`status`);

-- Create flights table
CREATE TABLE IF NOT EXISTS `flights` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `airline_name` VARCHAR(100) NOT NULL,
  `cabin_class` VARCHAR(50) NOT NULL DEFAULT 'Economy',
  `departure_code` VARCHAR(10) NOT NULL,
  `departure_airport` VARCHAR(150) NOT NULL,
  `destination_code` VARCHAR(10) NOT NULL,
  `destination_airport` VARCHAR(150) NOT NULL,
  `stops` VARCHAR(50) NOT NULL DEFAULT 'Non-stop',
  `price` DECIMAL(10, 2) NOT NULL,
  `baggage_info` VARCHAR(255) NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed 18 flights
INSERT INTO `flights` (`id`, `airline_name`, `cabin_class`, `departure_code`, `departure_airport`, `destination_code`, `destination_airport`, `stops`, `price`, `baggage_info`, `status`) VALUES
(1, 'Emirates', 'Economy class', 'DAC', 'Dhaka, BD', 'DXB', 'Dubai, UAE', 'Non-stop', 499.00, '1 Baggage Allowed', 'Active'),
(2, 'Qatar Airways', 'Economy class', 'DAC', 'Dhaka, BD', 'LHR', 'London, UK', '1 Stop', 850.00, '2 Baggage Allowed', 'Active'),
(3, 'Singapore Air', 'Business class', 'DAC', 'Dhaka, BD', 'SIN', 'Singapore', 'Non-stop', 1290.00, 'Premium Lounge Access', 'Active'),
(4, 'Saudia', 'Economy class', 'DAC', 'Dhaka, BD', 'JED', 'Jeddah, KSA', 'Non-stop', 550.00, '1 Baggage Allowed', 'Active'),
(5, 'Turkish Airlines', 'Economy class', 'DAC', 'Dhaka, BD', 'IST', 'Istanbul, TR', '1 Stop', 720.00, '2 Baggage Allowed', 'Active'),
(6, 'Malaysia Air', 'Economy class', 'DAC', 'Dhaka, BD', 'KUL', 'Kuala Lumpur', 'Non-stop', 350.00, '1 Baggage Allowed', 'Active'),
(7, 'Air Canada', 'Economy class', 'DAC', 'Dhaka, BD', 'YYZ', 'Toronto, CA', '1 Stop', 1450.00, '2 Baggage Allowed', 'Active'),
(8, 'Qantas', 'Business class', 'DAC', 'Dhaka, BD', 'SYD', 'Sydney, AU', '1 Stop', 2100.00, 'Premium Lounge Access', 'Active'),
(9, 'US-Bangla Air', 'Economy class', 'DAC', 'Dhaka, BD', 'CCU', 'Kolkata, IN', 'Non-stop', 150.00, '1 Baggage Allowed', 'Active'),
(10, 'Biman Bangladesh', 'Economy class', 'DAC', 'Dhaka, BD', 'KUL', 'Kuala Lumpur, MY', 'Non-stop', 320.00, '30kg Luggage', 'Active'),
(11, 'Etihad Airways', 'Economy class', 'DAC', 'Dhaka, BD', 'JFK', 'New York, US', '1 Stop', 1100.00, '2 Pieces Bag', 'Active'),
(12, 'Japan Airlines', 'Economy class', 'DAC', 'Dhaka, BD', 'NRT', 'Tokyo, JP', '1 Stop', 780.00, 'JAL Premium Services', 'Active'),
(13, 'Gulf Air', 'Economy class', 'DAC', 'Dhaka, BD', 'FCO', 'Rome, IT', '1 Stop', 720.00, '1 Stop Over allowed', 'Active'),
(14, 'Oman Air', 'Economy class', 'DAC', 'Dhaka, BD', 'MCT', 'Muscat, OM', 'Non-stop', 390.00, '30kg Checked Luggage', 'Active'),
(15, 'SriLankan Air', 'Economy class', 'DAC', 'Dhaka, BD', 'MLE', 'Malé, MV', '1 Stop', 420.00, 'Free Transit Hotel', 'Active'),
(16, 'Singapore Airlines', 'Premium Economy', 'DAC', 'Dhaka, BD', 'SYD', 'Sydney, AU', '1 Stop', 1450.00, 'Award Winning Cabin', 'Active'),
(17, 'Thai Airways', 'Economy class', 'DAC', 'Dhaka, BD', 'BKK', 'Bangkok, TH', 'Non-stop', 290.00, '35kg Baggage Allowance', 'Active'),
(18, 'FlyDubai', 'Economy class', 'DAC', 'Dhaka, BD', 'DXB', 'Dubai, AE', 'Non-stop', 430.00, 'Hot meals included', 'Active')
ON DUPLICATE KEY UPDATE 
  `airline_name`=VALUES(`airline_name`), 
  `cabin_class`=VALUES(`cabin_class`), 
  `departure_code`=VALUES(`departure_code`), 
  `departure_airport`=VALUES(`departure_airport`), 
  `destination_code`=VALUES(`destination_code`), 
  `destination_airport`=VALUES(`destination_airport`), 
  `stops`=VALUES(`stops`), 
  `price`=VALUES(`price`), 
  `baggage_info`=VALUES(`baggage_info`), 
  `status`=VALUES(`status`);

-- Insert Germany visa package (ID 19)
INSERT INTO `visas` (`id`, `country_name`, `country_code`, `visa_type`, `price`, `requirements`, `processing_time`, `documents`, `fees`, `featured_image`, `status`) VALUES
(19, 'Germany', 'DE', 'Tourist', 185.00, 'Schengen VISA for Germany enables stays up to 90 days in the Schengen zone. Experience German castles and festivals.', '10 Working Days', 'Valid Passport, 2 Recent Photos, Schengen Application Form, Confirmed Travel Insurance (€30,000 min), Bank Statement (last 3 months), Employment Letter.', 'Schengen Fee: €80, Agency Fee: $90', 'assets/images/countries/germany.jpg', 'Active')
ON DUPLICATE KEY UPDATE 
  `country_name`=VALUES(`country_name`), 
  `country_code`=VALUES(`country_code`), 
  `visa_type`=VALUES(`visa_type`), 
  `price`=VALUES(`price`), 
  `requirements`=VALUES(`requirements`), 
  `processing_time`=VALUES(`processing_time`), 
  `documents`=VALUES(`documents`), 
  `fees`=VALUES(`fees`), 
  `featured_image`=VALUES(`featured_image`), 
  `status`=VALUES(`status`);


-- Clean up old unused table
DROP TABLE IF EXISTS `excellence_highlights`;

-- Drop company_ads table if it exists
DROP TABLE IF EXISTS `company_ads`;

-- Create company_ads table to store dynamic advertisement modules (media is optional)
CREATE TABLE `company_ads` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `media_path` VARCHAR(255) NULL,
  `media_type` VARCHAR(10) NOT NULL DEFAULT 'image', -- 'image' or 'video'
  `title` VARCHAR(255) NULL,
  `description` TEXT NULL,
  `layout` VARCHAR(20) NOT NULL DEFAULT 'text_right', -- 'text_left', 'text_right', 'full_width'
  `button_text` VARCHAR(100) NULL,
  `button_url` VARCHAR(255) NULL,
  `order_index` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Default Ads Data (using premium Unsplash images)
INSERT INTO `company_ads` (`id`, `media_path`, `media_type`, `title`, `description`, `layout`, `button_text`, `button_url`, `order_index`) VALUES
(1, 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=1200&q=80', 'image', 'Exclusive Travel Campaigns', 'Discover our handpicked seasonal campaigns and luxury tours tailored for corporate clients and families. We negotiate directly with premium airlines and hospitality partners to offer you unmatched comfort.', 'text_left', 'Explore Packages', 'visa', 0),
(2, 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1200&q=80', 'image', 'Fly Private Class', 'Upgrade your travel experiences with our premium business and first class flight ticketing. Get access to executive lounges, expedited boarding, and priority checked baggage on all routes.', 'text_right', 'Book Now', 'flight', 1)
ON DUPLICATE KEY UPDATE `title`=VALUES(`title`), `description`=VALUES(`description`), `layout`=VALUES(`layout`);


-- Drop about_ads table if it exists
DROP TABLE IF EXISTS `about_ads`;

-- Create about_ads table for ads/promotions before Top Destinations (media is optional)
CREATE TABLE `about_ads` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `media_path` VARCHAR(255) NULL,
  `media_type` VARCHAR(10) NOT NULL DEFAULT 'image', -- 'image' or 'video'
  `title` VARCHAR(255) NULL,
  `description` TEXT NULL,
  `layout` VARCHAR(20) NOT NULL DEFAULT 'text_right', -- 'text_left', 'text_right', 'full_width'
  `button_text` VARCHAR(100) NULL,
  `button_url` VARCHAR(255) NULL,
  `order_index` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Default About Ads Data (using premium Unsplash images)
INSERT INTO `about_ads` (`media_path`, `media_type`, `title`, `description`, `layout`, `button_text`, `button_url`, `order_index`) VALUES
('https://images.unsplash.com/photo-1517840901100-8179e982acb7?auto=format&fit=crop&w=1200&q=80', 'image', 'Your Trusted Gateway to the World', 'My Air Ticket is a premier international tourism agency specializing in expedited visa processing, personalized flight mapping, and curated luxury hotel reservations worldwide. We aim to make global travel seamless, secure, and stress-free.', 'text_right', 'Learn More About Us', 'about', 0);

-- Fix broken external Unsplash image URLs for hotels
UPDATE `hotels` SET `featured_image` = 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=600&q=80' WHERE `id` = 10;
UPDATE `hotels` SET `featured_image` = 'https://images.unsplash.com/photo-1564507592333-c60657eea523?auto=format&fit=crop&w=600&q=80' WHERE `id` = 12;
UPDATE `hotels` SET `featured_image` = 'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?auto=format&fit=crop&w=600&q=80' WHERE `id` = 17;
UPDATE `hotels` SET `featured_image` = 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=600&q=80' WHERE `id` = 24;
UPDATE `hotels` SET `featured_image` = 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=600&q=80' WHERE `id` = 26;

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
