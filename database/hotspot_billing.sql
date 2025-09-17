-- hotspot_billing.sql
-- Database schema for Hotspot Billing System

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Create Users Table
CREATE TABLE `users` (
    `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` varchar(255) NOT NULL,
    `email` varchar(255) NOT NULL UNIQUE,
    `phone` varchar(20) DEFAULT NULL,
    `role` enum('admin','user') NOT NULL DEFAULT 'user',
    `is_active` tinyint(1) NOT NULL DEFAULT '1',
    `email_verified_at` timestamp NULL DEFAULT NULL,
    `password` varchar(255) NOT NULL,
    `remember_token` varchar(100) DEFAULT NULL,
    `last_login_at` datetime DEFAULT NULL,
    `deleted_at` timestamp NULL DEFAULT NULL,
    `created_at` timestamp NULL DEFAULT NULL,
    `updated_at` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `users_role_index` (`role`),
    KEY `users_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create Packages Table
CREATE TABLE `packages` (
    `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` varchar(255) NOT NULL UNIQUE,
    `description` text DEFAULT NULL,
    `price_kes` decimal(10,2) NOT NULL,
    `duration_minutes` int(10) UNSIGNED NOT NULL,
    `data_limit_mb` int(10) UNSIGNED DEFAULT NULL,
    `is_featured` tinyint(1) NOT NULL DEFAULT '0',
    `is_active` tinyint(1) NOT NULL DEFAULT '1',
    `created_at` timestamp NULL DEFAULT NULL,
    `updated_at` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `packages_is_active_index` (`is_active`),
    KEY `packages_price_kes_index` (`price_kes`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create Payments Table
CREATE TABLE `payments` (
    `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    `package_id` bigint(20) UNSIGNED NOT NULL,
    `status` varchar(255) NOT NULL DEFAULT 'pending',
    `amount` decimal(10,2) NOT NULL,
    `transaction_id` varchar(255) DEFAULT NULL,
    `device_mac` varchar(255) DEFAULT NULL,
    `phone_number` varchar(255) DEFAULT NULL,
    `mpesa_receipt` varchar(255) DEFAULT NULL,
    `checkout_request_id` varchar(255) DEFAULT NULL,
    `created_at` timestamp NULL DEFAULT NULL,
    `updated_at` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `payments_package_id_foreign` (`package_id`),
    CONSTRAINT `payments_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create Cache Table (for Laravel's cache system)
CREATE TABLE `cache` (
    `key` varchar(255) NOT NULL,
    `value` mediumtext NOT NULL,
    `expiration` int(11) NOT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create Jobs Table (for Laravel's queue system)
CREATE TABLE `jobs` (
    `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    `queue` varchar(255) NOT NULL,
    `payload` longtext NOT NULL,
    `attempts` tinyint(3) UNSIGNED NOT NULL,
    `reserved_at` int(10) UNSIGNED DEFAULT NULL,
    `available_at` int(10) UNSIGNED NOT NULL,
    `created_at` int(10) UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user
INSERT INTO `users` (`name`, `email`, `role`, `password`, `created_at`, `updated_at`) VALUES
('Admin', 'admin@example.com', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW());

-- Insert sample packages
INSERT INTO `packages` (`name`, `description`, `price_kes`, `duration_minutes`, `data_limit_mb`, `is_featured`, `created_at`, `updated_at`) VALUES
('Basic 1 Hour', '1 hour internet access', 50.00, 60, 500, 0, NOW(), NOW()),
('Standard 3 Hours', '3 hours internet access', 100.00, 180, 1500, 1, NOW(), NOW()),
('Premium 24 Hours', '24 hours internet access', 200.00, 1440, 5000, 1, NOW(), NOW());

COMMIT;