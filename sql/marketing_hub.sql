-- ============================================================
--  Marketing Intelligence Hub — Database Migration
--  Run once. Safe to re-run (uses IF NOT EXISTS).
-- ============================================================

-- 1. Supported Platforms
CREATE TABLE IF NOT EXISTS `marketing_platforms` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `slug`        VARCHAR(40)  NOT NULL UNIQUE,
  `name`        VARCHAR(80)  NOT NULL,
  `icon_class`  VARCHAR(60)  NOT NULL DEFAULT 'bi-megaphone',
  `color`       VARCHAR(10)  NOT NULL DEFAULT '#4361ee',
  `is_active`   TINYINT(1)   NOT NULL DEFAULT 1,
  `sort_order`  INT          NOT NULL DEFAULT 0,
  `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed platforms
INSERT IGNORE INTO `marketing_platforms` (`slug`,`name`,`icon_class`,`color`,`sort_order`) VALUES
  ('meta',       'Meta Ads (Facebook/Instagram)', 'bi-facebook',  '#1877F2', 1),
  ('google',     'Google Ads',                   'bi-google',    '#EA4335', 2),
  ('linkedin',   'LinkedIn Ads',                 'bi-linkedin',  '#0A66C2', 3),
  ('ga4',        'Google Analytics 4',           'bi-graph-up',  '#F9AB00', 4),
  ('whatsapp',   'WhatsApp Business',            'bi-whatsapp',  '#25D366', 5),
  ('email',      'Email Marketing',              'bi-envelope-fill','#6366F1',6),
  ('sms',        'SMS / Bulk SMS',               'bi-chat-dots-fill','#06B6D4',7),
  ('other',      'Other / Manual',               'bi-megaphone', '#8B5CF6', 8);

-- 2. Campaigns
CREATE TABLE IF NOT EXISTS `marketing_campaigns` (
  `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `campaign_code`   VARCHAR(30)   NOT NULL UNIQUE,
  `platform_id`     INT UNSIGNED  NOT NULL,
  `name`            VARCHAR(200)  NOT NULL,
  `objective`       VARCHAR(80)   NULL,
  `status`          ENUM('draft','active','paused','completed','archived') NOT NULL DEFAULT 'draft',
  `start_date`      DATE          NULL,
  `end_date`        DATE          NULL,
  `budget_total`    DECIMAL(15,2) NOT NULL DEFAULT 0,
  `budget_daily`    DECIMAL(15,2) NOT NULL DEFAULT 0,
  `target_audience` TEXT          NULL,
  `target_locations`VARCHAR(500)  NULL,
  `platform_campaign_id` VARCHAR(100) NULL COMMENT 'External platform campaign ID for API sync',
  `notes`           TEXT          NULL,
  `created_by`      INT UNSIGNED  NULL,
  `last_synced_at`  DATETIME      NULL,
  `created_at`      TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`      TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at`      TIMESTAMP     NULL DEFAULT NULL,
  INDEX `idx_platform` (`platform_id`),
  INDEX `idx_status`   (`status`),
  INDEX `idx_dates`    (`start_date`,`end_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Ad Sets (groups within a campaign)
CREATE TABLE IF NOT EXISTS `marketing_adsets` (
  `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `campaign_id`     INT UNSIGNED  NOT NULL,
  `name`            VARCHAR(200)  NOT NULL,
  `status`          ENUM('active','paused','archived') NOT NULL DEFAULT 'active',
  `budget`          DECIMAL(15,2) NOT NULL DEFAULT 0,
  `bid_strategy`    VARCHAR(80)   NULL,
  `targeting`       TEXT          NULL COMMENT 'JSON audience targeting config',
  `platform_adset_id` VARCHAR(100) NULL,
  `created_at`      TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_campaign` (`campaign_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Ads (creative level)
CREATE TABLE IF NOT EXISTS `marketing_ads` (
  `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `adset_id`        INT UNSIGNED  NOT NULL,
  `name`            VARCHAR(200)  NOT NULL,
  `creative_type`   ENUM('image','video','carousel','text','story','reels') DEFAULT 'image',
  `headline`        VARCHAR(255)  NULL,
  `description`     TEXT          NULL,
  `destination_url` VARCHAR(500)  NULL,
  `status`          ENUM('active','paused','archived') NOT NULL DEFAULT 'active',
  `platform_ad_id`  VARCHAR(100)  NULL,
  `created_at`      TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_adset`  (`adset_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Daily Performance Metrics
CREATE TABLE IF NOT EXISTS `marketing_metrics` (
  `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `campaign_id`   INT UNSIGNED  NOT NULL,
  `adset_id`      INT UNSIGNED  NULL,
  `metric_date`   DATE          NOT NULL,
  `impressions`   BIGINT        NOT NULL DEFAULT 0,
  `clicks`        INT           NOT NULL DEFAULT 0,
  `spend`         DECIMAL(15,2) NOT NULL DEFAULT 0,
  `conversions`   INT           NOT NULL DEFAULT 0,
  `conversion_value` DECIMAL(15,2) NOT NULL DEFAULT 0,
  `reach`         BIGINT        NOT NULL DEFAULT 0,
  `frequency`     DECIMAL(6,2)  NOT NULL DEFAULT 0,
  `video_views`   INT           NOT NULL DEFAULT 0,
  `link_clicks`   INT           NOT NULL DEFAULT 0,
  `leads`         INT           NOT NULL DEFAULT 0,
  `created_at`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_campaign_date` (`campaign_id`,`adset_id`,`metric_date`),
  INDEX `idx_date` (`metric_date`),
  INDEX `idx_campaign_id` (`campaign_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Platform API Settings (credentials per platform, stored as JSON)
CREATE TABLE IF NOT EXISTS `marketing_platform_settings` (
  `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `platform_id`   INT UNSIGNED  NOT NULL UNIQUE,
  `credentials`   TEXT          NULL COMMENT 'JSON-encoded encrypted credentials',
  `account_id`    VARCHAR(100)  NULL,
  `is_connected`  TINYINT(1)    NOT NULL DEFAULT 0,
  `last_sync_at`  DATETIME      NULL,
  `sync_status`   ENUM('idle','syncing','success','error') NOT NULL DEFAULT 'idle',
  `sync_message`  VARCHAR(500)  NULL,
  `updated_at`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. Lead/Customer Attribution
CREATE TABLE IF NOT EXISTS `marketing_attribution` (
  `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `campaign_id`   INT UNSIGNED  NOT NULL,
  `entity_type`   ENUM('lead','customer','prospect') NOT NULL DEFAULT 'lead',
  `entity_id`     INT UNSIGNED  NOT NULL,
  `attribution_model` ENUM('first_click','last_click','linear') NOT NULL DEFAULT 'last_click',
  `attributed_at` DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `revenue`       DECIMAL(15,2) NOT NULL DEFAULT 0,
  `source`        VARCHAR(100)  NULL,
  `medium`        VARCHAR(100)  NULL,
  `utm_campaign`  VARCHAR(200)  NULL,
  INDEX `idx_campaign` (`campaign_id`),
  INDEX `idx_entity`   (`entity_type`,`entity_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 8. Audience Segments
CREATE TABLE IF NOT EXISTS `marketing_audiences` (
  `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name`          VARCHAR(200)  NOT NULL,
  `description`   TEXT          NULL,
  `type`          ENUM('custom','lookalike','saved','retargeting') NOT NULL DEFAULT 'saved',
  `size_estimate` INT           NULL,
  `criteria`      TEXT          NULL COMMENT 'JSON criteria definition',
  `platform_audience_id` VARCHAR(100) NULL,
  `platform_id`   INT UNSIGNED  NULL,
  `status`        ENUM('active','archived') NOT NULL DEFAULT 'active',
  `created_by`    INT UNSIGNED  NULL,
  `created_at`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
