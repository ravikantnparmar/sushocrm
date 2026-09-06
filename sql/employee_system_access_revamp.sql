-- Migration: Employee System Access Revamp
-- Adds branches table, system access fields to users and employees, and enforces 1-to-1 linkage

-- 1. Create branches table
CREATE TABLE IF NOT EXISTS `branches` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `branches` (`code`, `name`, `city`, `state`, `is_active`) VALUES
('HO-AHM', 'Ahmedabad Head Office', 'Ahmedabad', 'Gujarat', 1),
('BR-BLR', 'Bengaluru Branch', 'Bengaluru', 'Karnataka', 1),
('BR-MUM', 'Mumbai Branch', 'Mumbai', 'Maharashtra', 1),
('BR-DEL', 'Delhi Branch', 'New Delhi', 'Delhi', 1);

-- 2. Add System Access columns to users
ALTER TABLE `users`
  ADD COLUMN IF NOT EXISTS `username` varchar(100) DEFAULT NULL AFTER `id`,
  ADD COLUMN IF NOT EXISTS `last_login_ip` varchar(45) DEFAULT NULL AFTER `last_login`,
  ADD COLUMN IF NOT EXISTS `workstation_id` varchar(100) DEFAULT NULL AFTER `avatar`,
  ADD COLUMN IF NOT EXISTS `device_restriction` tinyint(1) NOT NULL DEFAULT 0 AFTER `workstation_id`,
  ADD COLUMN IF NOT EXISTS `allowed_ips` text DEFAULT NULL AFTER `device_restriction`,
  ADD COLUMN IF NOT EXISTS `vpn_access` tinyint(1) NOT NULL DEFAULT 1 AFTER `allowed_ips`,
  ADD COLUMN IF NOT EXISTS `module_access` text DEFAULT NULL AFTER `access_rights`,
  ADD COLUMN IF NOT EXISTS `branch_access` text DEFAULT NULL AFTER `module_access`,
  ADD COLUMN IF NOT EXISTS `primary_branch` varchar(100) DEFAULT NULL AFTER `branch_access`;

-- 3. Add reporting manager and branch columns to employees
ALTER TABLE `employees`
  ADD COLUMN IF NOT EXISTS `reporting_manager_id` int(10) unsigned DEFAULT NULL AFTER `designation`,
  ADD COLUMN IF NOT EXISTS `branch` varchar(100) DEFAULT NULL AFTER `department`;

-- 4. Constraints
-- Enforce unique username
ALTER TABLE `users` ADD UNIQUE KEY IF NOT EXISTS `unique_username` (`username`);

-- Enforce 1 Employee = 1 System User
ALTER TABLE `employees` ADD UNIQUE KEY IF NOT EXISTS `unique_employee_user` (`user_id`);

-- Add foreign key for reporting manager
-- ALTER TABLE `employees` ADD CONSTRAINT `employees_ibfk_rm` FOREIGN KEY (`reporting_manager_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL;
