<?php
require_once __DIR__ . '/config.php';

class Database {
    private static ?PDO $instance = null;
    private static bool $migrated = false;

    private function __construct() {}

    public static function getInstance(): PDO {
        if (self::$instance === null) {
            $hostHeader = $_SERVER['HTTP_HOST'] ?? '';
            // Automatically switch credentials based on the environment
            if ($hostHeader === 'localhost' || $hostHeader === '127.0.0.1' || php_sapi_name() === 'cli') {
                // Local XAMPP Credentials
                $host   = 'localhost';
                $dbname = 'sushodb';
                $user   = 'root';
                $pass   = '';
            } else {
                // Hostinger Production Credentials
                $host   = 'localhost';
                $dbname = 'u738172090_Sdb';
                $user   = 'u738172090_sdbusr';
                $pass   = 'Hanumaan@102';
            }
            $charset = 'utf8mb4';

            $dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            try {
                self::$instance = new PDO($dsn, $user, $pass, $options);
                self::ensureSchema(self::$instance);
            } catch (PDOException $e) {
                die(json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]));
            }
        }
        return self::$instance;
    }

    private static function ensureSchema(PDO $pdo): void {
        if (self::$migrated) return;
        self::$migrated = true;
        try {
            $stmt = $pdo->query("SHOW COLUMNS FROM `users` LIKE 'username'");
            if ($stmt && !$stmt->fetch()) {
                // Auto-migrate production database with new columns
                $queries = [
                    "CREATE TABLE IF NOT EXISTS `branches` (
                      `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
                      `code` varchar(20) NOT NULL UNIQUE,
                      `name` varchar(100) NOT NULL,
                      `city` varchar(100) DEFAULT NULL,
                      `state` varchar(100) DEFAULT NULL,
                      `is_active` tinyint(1) NOT NULL DEFAULT 1,
                      `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                      PRIMARY KEY (`id`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
                    "INSERT IGNORE INTO `branches` (`code`, `name`, `city`, `state`, `is_active`) VALUES
                    ('HO-AHM', 'Ahmedabad Head Office', 'Ahmedabad', 'Gujarat', 1),
                    ('BR-BLR', 'Bengaluru Branch', 'Bengaluru', 'Karnataka', 1),
                    ('BR-MUM', 'Mumbai Branch', 'Mumbai', 'Maharashtra', 1),
                    ('BR-DEL', 'Delhi Branch', 'New Delhi', 'Delhi', 1)",
                    "ALTER TABLE `users` ADD COLUMN `username` varchar(100) DEFAULT NULL AFTER `id`",
                    "ALTER TABLE `users` ADD COLUMN `last_login_ip` varchar(45) DEFAULT NULL AFTER `last_login`",
                    "ALTER TABLE `users` ADD COLUMN `workstation_id` varchar(100) DEFAULT NULL AFTER `avatar`",
                    "ALTER TABLE `users` ADD COLUMN `device_restriction` tinyint(1) NOT NULL DEFAULT 0 AFTER `workstation_id`",
                    "ALTER TABLE `users` ADD COLUMN `allowed_ips` text DEFAULT NULL AFTER `device_restriction`",
                    "ALTER TABLE `users` ADD COLUMN `vpn_access` tinyint(1) NOT NULL DEFAULT 1 AFTER `allowed_ips`",
                    "ALTER TABLE `users` ADD COLUMN `module_access` text DEFAULT NULL AFTER `access_rights`",
                    "ALTER TABLE `users` ADD COLUMN `branch_access` text DEFAULT NULL AFTER `module_access`",
                    "ALTER TABLE `users` ADD COLUMN `primary_branch` varchar(100) DEFAULT NULL AFTER `branch_access`",
                    "ALTER TABLE `employees` ADD COLUMN `reporting_manager_id` int(10) unsigned DEFAULT NULL AFTER `designation`",
                    "ALTER TABLE `employees` ADD COLUMN `branch` varchar(100) DEFAULT NULL AFTER `department`",
                ];
                foreach ($queries as $q) {
                    try { $pdo->exec($q); } catch (Exception $ex) {}
                }
            }

            // One-time migration cleanup
            try {
                $chk = $pdo->query("SELECT value FROM settings WHERE `key` = 'master_init_synced' LIMIT 1");
                if (!$chk || !$chk->fetch()) {
                    $pdo->exec("DELETE FROM `lead_statuses` WHERE `status_name` IN ('Warm Lead', 'Cold Lead', 'Hot Lead', 'Lost Lead')");
                    $pdo->exec("DELETE FROM `interested_products` WHERE `product_name` IN (
                        'Partition Systems', 'Shower Enclosures', 'Flush Doors', 'Illuminated Walls', 
                        'Glass Surface', 'Decorative Panels', 'Office Partitions', 'Sliding Doors', 
                        'Cladding Panels', 'Handrails & Balustrades'
                    )");
                    $pdo->exec("INSERT INTO `settings` (`key`, `value`) VALUES ('master_init_synced', '1') ON DUPLICATE KEY UPDATE `value` = '1'");
                }
            } catch (Exception $e) {}

            // Ensure oauth_apps table exists for 1-Click OAuth connections
            try {
                $pdo->exec("
                    CREATE TABLE IF NOT EXISTS `oauth_apps` (
                      `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                      `platform` VARCHAR(50) NOT NULL UNIQUE,
                      `app_id` VARCHAR(255) NOT NULL,
                      `app_secret` VARCHAR(255) NOT NULL,
                      `scopes` TEXT NULL,
                      `is_active` TINYINT(1) NOT NULL DEFAULT 1,
                      `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                      `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
                ");
            } catch (Exception $e) {}
        } catch (Exception $e) {}
    }
}

function db(): PDO {
    return Database::getInstance();
}
