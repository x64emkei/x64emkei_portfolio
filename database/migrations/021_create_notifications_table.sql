-- ==============================================================================
-- Migration: 021_create_notifications_table.sql
-- Description: Create lightweight publication & manual announcement notifications
-- ==============================================================================

CREATE TABLE IF NOT EXISTS `notifications` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `type` ENUM('publication', 'announcement') NOT NULL DEFAULT 'announcement',
    `source_publication` ENUM('journal', 'technojournal', 'manual') NOT NULL DEFAULT 'manual',
    `article_id` INT UNSIGNED NULL,
    `label` VARCHAR(80) NOT NULL DEFAULT 'NEW PUBLICATION',
    `title` VARCHAR(255) NOT NULL,
    `message` TEXT NOT NULL,
    `link_url` VARCHAR(255) NULL,
    `link_label` VARCHAR(80) NOT NULL DEFAULT 'Read article',
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `published_at` DATETIME NULL,
    `expires_at` DATETIME NULL,
    `created_by` INT UNSIGNED NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_notifications_active` (`is_active`, `published_at`, `expires_at`),
    INDEX `idx_notifications_article` (`article_id`),
    CONSTRAINT `fk_notifications_article` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_notifications_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
