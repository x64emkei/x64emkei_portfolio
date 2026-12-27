-- ==============================================================================
-- Migration: 023_create_downloads_table.sql
-- Description: Create downloads table for Journal resources & article attachments
-- ==============================================================================

CREATE TABLE IF NOT EXISTS `downloads` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `publication` ENUM('journal', 'technojournal') NOT NULL DEFAULT 'journal',
    `article_id` INT UNSIGNED NULL,
    `title` VARCHAR(180) NOT NULL,
    `slug` VARCHAR(180) NOT NULL UNIQUE,
    `description` TEXT NULL,
    `category` VARCHAR(80) NOT NULL DEFAULT 'Resource',
    `version_label` VARCHAR(40) NULL,
    `source_type` ENUM('upload', 'external') NOT NULL DEFAULT 'upload',
    `filename` VARCHAR(255) NULL,
    `original_name` VARCHAR(255) NULL,
    `mime_type` VARCHAR(120) NULL,
    `file_size` INT UNSIGNED NOT NULL DEFAULT 0,
    `external_url` VARCHAR(500) NULL,
    `download_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
    `is_published` TINYINT(1) NOT NULL DEFAULT 1,
    `display_order` INT NOT NULL DEFAULT 0,
    `created_by` INT UNSIGNED NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_dl_pub_pub` (`publication`, `is_published`, `display_order`),
    INDEX `idx_dl_article` (`article_id`),
    CONSTRAINT `fk_downloads_article` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_downloads_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
