-- ==============================================================================
-- Migration: 022_create_tech_stack_table.sql
-- Description: Create dynamic Website Technology Stack & Credits table
-- ==============================================================================

CREATE TABLE IF NOT EXISTS `tech_stack_items` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `category` ENUM('Backend', 'Frontend', 'Database', 'Infrastructure', 'Development Tools', 'Other') NOT NULL DEFAULT 'Backend',
    `description` VARCHAR(255) NULL,
    `official_url` VARCHAR(255) NULL,
    `icon_key` VARCHAR(60) NULL,
    `media_id` INT UNSIGNED NULL,
    `icon_url` VARCHAR(255) NULL,
    `is_highlighted` TINYINT(1) NOT NULL DEFAULT 0,
    `is_enabled` TINYINT(1) NOT NULL DEFAULT 1,
    `display_order` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_tech_enabled_order` (`is_enabled`, `display_order`),
    INDEX `idx_tech_category` (`category`),
    CONSTRAINT `fk_tech_stack_media` FOREIGN KEY (`media_id`) REFERENCES `media` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
