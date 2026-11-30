-- HOMEPRO® US Platform Complete MySQL 8.0 / MariaDB Schema (14 Normalized Tables, 3NF UTF8MB4)
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `homepro_us_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `homepro_us_db`;

DROP TABLE IF EXISTS `audit_logs`;
DROP TABLE IF EXISTS `customer_attendance_checks`;
DROP TABLE IF EXISTS `vip_pins`;
DROP TABLE IF EXISTS `smtp_settings`;
DROP TABLE IF EXISTS `email_logs`;
DROP TABLE IF EXISTS `chat_messages`;
DROP TABLE IF EXISTS `attendance_logs`;
DROP TABLE IF EXISTS `villa_inquiries`;
DROP TABLE IF EXISTS `villa_listings`;
DROP TABLE IF EXISTS `insurance_policies`;
DROP TABLE IF EXISTS `insurance_plans`;
DROP TABLE IF EXISTS `service_orders`;
DROP TABLE IF EXISTS `service_catalog`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(140) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','employee','customer') NOT NULL DEFAULT 'customer',
  `customer_tier` ENUM('standard','vip') NOT NULL DEFAULT 'standard',
  `vip_pin` VARCHAR(20) NULL,
  `access_code_25` VARCHAR(45) NULL,
  `phone` VARCHAR(40) NULL,
  `department` VARCHAR(120) NULL,
  `status` ENUM('Active','Suspended') NOT NULL DEFAULT 'Active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `service_catalog` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sku` VARCHAR(24) NOT NULL,
  `slug` VARCHAR(160) NOT NULL,
  `title` VARCHAR(190) NOT NULL,
  `category` VARCHAR(90) NOT NULL,
  `price_usd` DECIMAL(10,2) NOT NULL,
  `duration_label` VARCHAR(60) NOT NULL,
  `warranty_label` VARCHAR(80) NOT NULL,
  `bonus_insurance` VARCHAR(140) NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `summary` TEXT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_srv_sku` (`sku`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `service_orders` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_code` VARCHAR(32) NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `assigned_employee_id` INT UNSIGNED NULL,
  `items_json` LONGTEXT NOT NULL,
  `subtotal_usd` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `vip_discount_usd` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `total_usd` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `bonus_insurance_granted` VARCHAR(180) NULL,
  `address` VARCHAR(255) NOT NULL,
  `scheduled_date` VARCHAR(40) NOT NULL,
  `status` ENUM('New','Assigned','In Progress','Completed','Cancelled') NOT NULL DEFAULT 'New',
  `notes` TEXT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_order_code` (`order_code`),
  KEY `idx_order_user` (`user_id`),
  KEY `idx_order_emp` (`assigned_employee_id`),
  CONSTRAINT `fk_order_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_order_emp` FOREIGN KEY (`assigned_employee_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `insurance_plans` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `plan_code` VARCHAR(32) NOT NULL,
  `name` VARCHAR(160) NOT NULL,
  `pillar` ENUM('health','property','warranty') NOT NULL,
  `monthly_usd` DECIMAL(10,2) NOT NULL,
  `coverage_cap` VARCHAR(80) NOT NULL,
  `deductible` VARCHAR(60) NOT NULL,
  `free_bonus` VARCHAR(160) NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `features_json` TEXT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_plan_code` (`plan_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `insurance_policies` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `policy_number` VARCHAR(36) NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `plan_id` INT UNSIGNED NULL,
  `plan_code` VARCHAR(32) NOT NULL,
  `plan_name` VARCHAR(160) NOT NULL,
  `pillar` VARCHAR(30) NOT NULL,
  `monthly_usd` DECIMAL(10,2) NOT NULL,
  `beneficiary_name` VARCHAR(140) NOT NULL,
  `property_or_dob` VARCHAR(190) NOT NULL,
  `bonus_perk` VARCHAR(180) NULL,
  `status` ENUM('Active','Pending Review','Cancelled') NOT NULL DEFAULT 'Active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_policy_num` (`policy_number`),
  CONSTRAINT `fk_pol_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pol_plan` FOREIGN KEY (`plan_id`) REFERENCES `insurance_plans` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `villa_listings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(160) NOT NULL,
  `title` VARCHAR(180) NOT NULL,
  `city_state` VARCHAR(120) NOT NULL,
  `price_usd` DECIMAL(14,2) NOT NULL,
  `beds` INT NOT NULL,
  `baths` DECIMAL(4,1) NOT NULL,
  `sqft` INT NOT NULL,
  `sponsorship_grant_usd` DECIMAL(12,2) NOT NULL,
  `apr_rate` DECIMAL(4,2) NOT NULL,
  `ext_image` VARCHAR(255) NOT NULL,
  `rooms_json` LONGTEXT NOT NULL,
  `included_perks_json` TEXT NOT NULL,
  `summary` TEXT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_villa_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `villa_inquiries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `inquiry_code` VARCHAR(32) NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `villa_id` INT UNSIGNED NULL,
  `villa_slug` VARCHAR(160) NOT NULL,
  `villa_title` VARCHAR(180) NOT NULL,
  `inquiry_type` ENUM('Private Tour','Purchase Offer','VIP Financing Application') NOT NULL DEFAULT 'Private Tour',
  `financing_plan` VARCHAR(120) NOT NULL,
  `preferred_date` VARCHAR(40) NOT NULL,
  `notes` TEXT NULL,
  `status` ENUM('Submitted','Scheduled','Approved','Closed') NOT NULL DEFAULT 'Submitted',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_vinq_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_vinq_villa` FOREIGN KEY (`villa_id`) REFERENCES `villa_listings` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `attendance_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `employee_id` INT UNSIGNED NOT NULL,
  `employee_name` VARCHAR(140) NOT NULL,
  `shift_type` ENUM('Check-In Sáng','Check-Out Chiều','Xác nhận Hiện trường') NOT NULL DEFAULT 'Check-In Sáng',
  `photo_path` VARCHAR(255) NOT NULL,
  `location_note` VARCHAR(180) NOT NULL,
  `checked_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `admin_verified` ENUM('Pending','Approved','Flagged') NOT NULL DEFAULT 'Pending',
  `admin_note` VARCHAR(255) NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_att_emp` FOREIGN KEY (`employee_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `customer_attendance_checks` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` INT UNSIGNED NOT NULL,
  `customer_id` INT UNSIGNED NOT NULL,
  `employee_id` INT UNSIGNED NOT NULL,
  `attendance_id` INT UNSIGNED NULL,
  `check_date` DATE NOT NULL,
  `arrival_status` ENUM('Confirmed On-Time','Confirmed Late','No-Show Rejected') NOT NULL DEFAULT 'Confirmed On-Time',
  `re_marked_credit` DECIMAL(3,1) NOT NULL DEFAULT 1.0,
  `customer_photo_path` VARCHAR(255) NULL,
  `customer_note` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_chk_cust` (`customer_id`),
  KEY `idx_chk_emp` (`employee_id`),
  CONSTRAINT `fk_chk_order` FOREIGN KEY (`order_id`) REFERENCES `service_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_chk_cust` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_chk_emp` FOREIGN KEY (`employee_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_chk_att` FOREIGN KEY (`attendance_id`) REFERENCES `attendance_logs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `chat_messages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `channel_type` ENUM('team_broadcast','direct') NOT NULL DEFAULT 'direct',
  `room_employee_id` INT UNSIGNED NULL,
  `sender_id` INT UNSIGNED NOT NULL,
  `sender_role` ENUM('admin','employee') NOT NULL,
  `sender_name` VARCHAR(140) NOT NULL,
  `message_type` ENUM('chat','reminder','job_dispatch') NOT NULL DEFAULT 'chat',
  `priority` ENUM('Normal','Urgent') NOT NULL DEFAULT 'Normal',
  `message_text` TEXT NOT NULL,
  `attached_job_code` VARCHAR(40) NULL,
  `attached_job_title` VARCHAR(180) NULL,
  `attached_job_address` VARCHAR(220) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_chat_room` (`channel_type`, `room_employee_id`, `id`),
  CONSTRAINT `fk_chat_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `email_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `admin_id` INT UNSIGNED NOT NULL,
  `to_gmail` VARCHAR(190) NOT NULL,
  `subject` VARCHAR(220) NOT NULL,
  `body_html` LONGTEXT NOT NULL,
  `delivery_mode` ENUM('smtp_sent','queued_gmail_link') NOT NULL DEFAULT 'queued_gmail_link',
  `status_note` VARCHAR(255) NULL,
  `sent_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_email_admin` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `smtp_settings` (
  `id` TINYINT UNSIGNED NOT NULL PRIMARY KEY,
  `smtp_email` VARCHAR(190) NOT NULL DEFAULT '',
  `smtp_app_password` VARCHAR(190) NOT NULL DEFAULT '',
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `vip_pins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pin_code` VARCHAR(20) NOT NULL,
  `issued_to_email` VARCHAR(190) NOT NULL,
  `issued_by_admin_id` INT UNSIGNED NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_vip_pin` (`pin_code`),
  CONSTRAINT `fk_pin_admin` FOREIGN KEY (`issued_by_admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `audit_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `actor_id` INT UNSIGNED NOT NULL,
  `actor_role` VARCHAR(20) NOT NULL,
  `action_code` VARCHAR(60) NOT NULL,
  `target_ref` VARCHAR(100) NOT NULL,
  `details` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_audit_actor` (`actor_id`),
  CONSTRAINT `fk_audit_actor` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `smtp_settings` (`id`, `smtp_email`, `smtp_app_password`) VALUES (1, '', '');

SET FOREIGN_KEY_CHECKS = 1;
