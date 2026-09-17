-- ============================================================
-- Unified AI Marketing & Revenue Platform Schema
-- Module 1: Social Hub (Organic Content & Community Management)
-- Module 2: Campaign Hub (Enterprise Advertising & Attribution)
-- ============================================================

-- 1. Connected Organic Social Accounts
CREATE TABLE IF NOT EXISTS `social_accounts` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `platform` ENUM('facebook','instagram','linkedin','twitter','google_business','threads','pinterest','youtube') NOT NULL,
  `account_id` VARCHAR(100) NOT NULL COMMENT 'Platform page or profile ID',
  `account_name` VARCHAR(150) NOT NULL,
  `handle` VARCHAR(100) NULL,
  `avatar_url` VARCHAR(500) NULL,
  `followers_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_connected` TINYINT(1) NOT NULL DEFAULT 1,
  `token_expires_at` DATETIME NULL,
  `last_synced_at` DATETIME NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_platform` (`platform`),
  INDEX `idx_status` (`is_connected`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed default connected accounts for demonstration
INSERT IGNORE INTO `social_accounts` (`id`, `platform`, `account_id`, `account_name`, `handle`, `avatar_url`, `followers_count`, `is_connected`) VALUES
(1, 'facebook', 'fb_sushobha_official', 'Sushobha Interiors & Spaces', '@sushobhainteriors', 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?w=100&h=100&fit=crop', 28450, 1),
(2, 'instagram', 'ig_sushobha_design', 'Sushobha Luxury Designs', '@sushobha.designs', 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=100&h=100&fit=crop', 54200, 1),
(3, 'linkedin', 'li_sushobha_group', 'Sushobha Enterprise Contracting', 'sushobha-spaces', 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=100&h=100&fit=crop', 12800, 1),
(4, 'twitter', 'x_sushobha', 'Sushobha Architecture & Build', '@SushobhaSpaces', 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=100&h=100&fit=crop', 8900, 1),
(5, 'google_business', 'gbp_sushobha_hq', 'Sushobha Interiors — Bangalore Flagship', 'g.page/sushobha-blr', 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=100&h=100&fit=crop', 1540, 1);

-- 2. Social Posts (Master Post Record)
CREATE TABLE IF NOT EXISTS `social_posts` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `master_content` TEXT NOT NULL,
  `media_type` ENUM('none','image','video','carousel','document') NOT NULL DEFAULT 'none',
  `media_urls` JSON NULL,
  `link_url` VARCHAR(500) NULL,
  `campaign_tag` VARCHAR(100) NULL,
  `category` VARCHAR(80) NULL DEFAULT 'General',
  `status` ENUM('draft','pending_review','approved','scheduled','published','failed') NOT NULL DEFAULT 'draft',
  `scheduled_at` DATETIME NULL,
  `published_at` DATETIME NULL,
  `created_by` INT UNSIGNED NULL,
  `reviewer_id` INT UNSIGNED NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_status` (`status`),
  INDEX `idx_scheduled` (`scheduled_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Platform-Specific Post Customizations (AI Optimized Versions)
CREATE TABLE IF NOT EXISTS `social_post_versions` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `post_id` INT UNSIGNED NOT NULL,
  `account_id` INT UNSIGNED NOT NULL,
  `platform` ENUM('facebook','instagram','linkedin','twitter','google_business','threads','pinterest','youtube') NOT NULL,
  `caption` TEXT NOT NULL,
  `hashtags` TEXT NULL,
  `media_urls` JSON NULL,
  `platform_post_id` VARCHAR(100) NULL,
  `publishing_status` ENUM('pending','published','failed') NOT NULL DEFAULT 'pending',
  `error_message` VARCHAR(500) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_post` (`post_id`),
  INDEX `idx_account` (`account_id`),
  FOREIGN KEY (`post_id`) REFERENCES `social_posts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Central Media & Brand Asset Library
CREATE TABLE IF NOT EXISTS `social_media_library` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `file_name` VARCHAR(255) NOT NULL,
  `file_url` VARCHAR(500) NOT NULL,
  `file_type` ENUM('image','video','carousel','document','logo') NOT NULL DEFAULT 'image',
  `category` VARCHAR(80) NOT NULL DEFAULT 'Portfolio',
  `tags` VARCHAR(255) NULL,
  `file_size_kb` INT UNSIGNED NOT NULL DEFAULT 0,
  `dimensions` VARCHAR(50) NULL,
  `uploaded_by` INT UNSIGNED NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_category` (`category`),
  INDEX `idx_type` (`file_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed sample high-res brand media items
INSERT IGNORE INTO `social_media_library` (`id`, `file_name`, `file_url`, `file_type`, `category`, `tags`, `dimensions`, `file_size_kb`) VALUES
(1, 'Luxury Living Room Villa Project.jpg', 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=1200&fit=crop', 'image', 'Portfolio', 'living-room, villa, luxury', '1920x1080', 1420),
(2, 'Minimalist Modern Kitchen Showcase.jpg', 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=1200&fit=crop', 'image', 'Portfolio', 'kitchen, modern, modular', '1920x1080', 1280),
(3, 'Commercial Executive Office Fitout.jpg', 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=1200&fit=crop', 'image', 'Commercial', 'office, commercial, corporate', '1920x1080', 1890),
(4, 'Penthouse Master Bedroom Suite.jpg', 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?w=1200&fit=crop', 'image', 'Portfolio', 'bedroom, penthouse, luxury', '1920x1080', 1650),
(5, 'Sushobha Brand Identity Dark.png', 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?w=600&fit=crop', 'logo', 'Branding', 'logo, dark, watermark', '800x800', 320);

-- 5. Social Unified Inbox (Comments, Direct Messages, Reviews, Mentions)
CREATE TABLE IF NOT EXISTS `social_inbox_items` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `account_id` INT UNSIGNED NOT NULL,
  `platform` ENUM('facebook','instagram','linkedin','twitter','google_business') NOT NULL,
  `item_type` ENUM('comment','message','mention','review') NOT NULL DEFAULT 'comment',
  `sender_name` VARCHAR(150) NOT NULL,
  `sender_handle` VARCHAR(100) NULL,
  `sender_avatar` VARCHAR(500) NULL,
  `message_text` TEXT NOT NULL,
  `post_reference` VARCHAR(255) NULL,
  `sentiment` ENUM('positive','neutral','negative','inquiry') NOT NULL DEFAULT 'inquiry',
  `status` ENUM('open','assigned','resolved') NOT NULL DEFAULT 'open',
  `assigned_to` INT UNSIGNED NULL,
  `converted_opportunity_id` INT UNSIGNED NULL COMMENT 'Linked CRM Opportunity ID',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_status` (`status`),
  INDEX `idx_platform` (`platform`),
  INDEX `idx_type` (`item_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed realistic incoming social interactions
INSERT IGNORE INTO `social_inbox_items` (`id`, `account_id`, `platform`, `item_type`, `sender_name`, `sender_handle`, `sender_avatar`, `message_text`, `post_reference`, `sentiment`, `status`) VALUES
(1, 2, 'instagram', 'message', 'Dr. Arvind Mehra', '@dr_arvindm', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=80&fit=crop', 'Hello, we recently bought a 4BHK duplex in Whitefield and loved your contemporary woodwork. Can someone visit the site this Saturday for measurements?', 'DM Inquiry', 'positive', 'open'),
(2, 1, 'facebook', 'comment', 'Meenakshi Sundaram', 'meenakshi.s', 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=80&fit=crop', 'What is the estimated budget for the Italian marble dining suite shown in photo #3? Does it include custom lighting?', 'Luxury Living Room Villa Project', 'inquiry', 'open'),
(3, 3, 'linkedin', 'message', 'Rajesh Kulkarni (Apex Developers)', 'rajesh-kulkarni-apex', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=80&fit=crop', 'We have an upcoming 18-floor commercial tower in Indiranagar. Would your contracting division be interested in quoting for the lobby and 3 amenity floors?', 'B2B Procurement Request', 'positive', 'open'),
(4, 5, 'google_business', 'review', 'Sunita Rao', 'Sunita R.', 'https://images.unsplash.com/photo-1517841905240-472988babdf9?w=80&fit=crop', 'Outstanding craftsmanship! The Sushobha team delivered our Koramangala apartment interiors two weeks ahead of schedule with zero defect handover. Highly recommended.', 'Google 5-Star Review', 'positive', 'resolved'),
(5, 4, 'twitter', 'mention', 'Vikramaditya Verma', '@vikram_v', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=80&fit=crop', 'Loving the acoustic panel design installed by @SushobhaSpaces in our home theatre! Sound isolation is phenomenal.', 'Public Tweet Mention', 'positive', 'resolved');

-- 6. Social Analytics Daily Snapshot
CREATE TABLE IF NOT EXISTS `social_analytics_daily` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `account_id` INT UNSIGNED NOT NULL,
  `metric_date` DATE NOT NULL,
  `followers_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `reach` INT UNSIGNED NOT NULL DEFAULT 0,
  `impressions` INT UNSIGNED NOT NULL DEFAULT 0,
  `engagement_rate` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  `clicks` INT UNSIGNED NOT NULL DEFAULT 0,
  `shares` INT UNSIGNED NOT NULL DEFAULT 0,
  `comments` INT UNSIGNED NOT NULL DEFAULT 0,
  `likes` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_acc_date` (`account_id`,`metric_date`),
  INDEX `idx_date` (`metric_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed analytics history for past 7 days
INSERT IGNORE INTO `social_analytics_daily` (`account_id`, `metric_date`, `followers_count`, `reach`, `impressions`, `engagement_rate`, `clicks`, `shares`, `comments`, `likes`) VALUES
(2, CURDATE(), 54200, 18500, 26400, 4.85, 940, 142, 88, 1280),
(2, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 54080, 16900, 24100, 4.60, 810, 118, 64, 1140),
(2, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 53920, 19400, 28500, 5.12, 1120, 185, 112, 1450),
(1, CURDATE(), 28450, 12200, 17800, 3.40, 490, 68, 42, 620),
(3, CURDATE(), 12800, 8900, 14200, 6.20, 680, 94, 38, 540),
(4, CURDATE(), 8900, 5400, 8900, 2.90, 210, 32, 19, 280);

-- 7. Webhook Ingestion Log for Closed-Loop Lead Sync
CREATE TABLE IF NOT EXISTS `mkt_webhooks_log` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `platform` VARCHAR(50) NOT NULL,
  `event_type` VARCHAR(100) NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `status` ENUM('received','processed','failed') NOT NULL DEFAULT 'received',
  `lead_id` INT UNSIGNED NULL,
  `error_message` VARCHAR(500) NULL,
  `ip_address` VARCHAR(50) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_platform` (`platform`),
  INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed initial sample posts
INSERT IGNORE INTO `social_posts` (`id`, `title`, `master_content`, `media_type`, `media_urls`, `campaign_tag`, `status`, `scheduled_at`, `published_at`) VALUES
(1, 'Villa Living Room Masterpiece', 'Discover the harmony of Italian fluted marble and warm walnut cabinetry in our latest bespoke villa project in Bangalore. Designed for entertaining and peaceful retreats.', 'image', '[\"https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=1200&fit=crop\"]', 'Luxury Living 2026', 'published', DATE_SUB(NOW(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY)),
(2, 'Minimalist Modular Kitchen Showcase', 'Clean lines, concealed handles, and smart pantry organization. Swipe through to see how German hardware elevates daily culinary rituals into pure joy.', 'image', '[\"https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=1200&fit=crop\"]', 'Modern Spaces', 'scheduled', DATE_ADD(NOW(), INTERVAL 1 DAY), NULL),
(3, 'Commercial Headquarters Transformation', 'Turnkey fit-out completed for 45,000 sq ft tech headquarters. Acoustic biophilic booths, collaborative pods, and executive boardrooms.', 'image', '[\"https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=1200&fit=crop\"]', 'B2B Enterprise', 'pending_review', DATE_ADD(NOW(), INTERVAL 3 DAY), NULL);
