-- ==============================================================================
-- Migration: 019_create_pages_and_sections_tables.sql
-- Description: Create dynamic pages, reusable content blocks, and page sections
-- ==============================================================================

CREATE TABLE IF NOT EXISTS `pages` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `slug` VARCHAR(80) NOT NULL UNIQUE,
    `title` VARCHAR(150) NOT NULL,
    `subtitle` VARCHAR(255) NULL,
    `template_key` VARCHAR(60) NOT NULL DEFAULT 'standard',
    `seo_title` VARCHAR(255) NULL,
    `seo_description` TEXT NULL,
    `og_image` VARCHAR(255) NULL,
    `is_system` TINYINT(1) NOT NULL DEFAULT 1,
    `is_published` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_pages_slug` (`slug`),
    INDEX `idx_pages_published` (`is_published`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `reusable_blocks` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `block_key` VARCHAR(80) NOT NULL UNIQUE,
    `title` VARCHAR(150) NOT NULL,
    `block_type` VARCHAR(50) NOT NULL DEFAULT 'rich_text',
    `content_markdown` LONGTEXT NULL,
    `config_json` LONGTEXT NULL,
    `media_id` INT UNSIGNED NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_blocks_key` (`block_key`),
    INDEX `idx_blocks_active` (`is_active`),
    CONSTRAINT `fk_reusable_blocks_media` FOREIGN KEY (`media_id`) REFERENCES `media` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `page_sections` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `page_id` INT UNSIGNED NOT NULL,
    `template_type` VARCHAR(60) NOT NULL,
    `title` VARCHAR(180) NULL,
    `subtitle` VARCHAR(255) NULL,
    `body_markdown` LONGTEXT NULL,
    `media_id` INT UNSIGNED NULL,
    `image_url` VARCHAR(255) NULL,
    `reusable_block_id` INT UNSIGNED NULL,
    `layout_variant` VARCHAR(50) NOT NULL DEFAULT 'default',
    `config_json` LONGTEXT NULL,
    `display_order` INT NOT NULL DEFAULT 0,
    `is_enabled` TINYINT(1) NOT NULL DEFAULT 1,
    `visibility` ENUM('public', 'authenticated', 'hidden') NOT NULL DEFAULT 'public',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_page_sections_order` (`page_id`, `display_order`),
    INDEX `idx_page_sections_enabled` (`page_id`, `is_enabled`),
    CONSTRAINT `fk_page_sections_page` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_page_sections_media` FOREIGN KEY (`media_id`) REFERENCES `media` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_page_sections_block` FOREIGN KEY (`reusable_block_id`) REFERENCES `reusable_blocks` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
