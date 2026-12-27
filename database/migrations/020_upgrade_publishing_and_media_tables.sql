-- ==============================================================================
-- Migration: 020_upgrade_publishing_and_media_tables.sql
-- Description: Separate Journal & TechnoJournal collections, add scheduling,
--              visibility, media categorization, and project SEO metadata
-- ==============================================================================

ALTER TABLE `article_categories`
    ADD COLUMN `publication` ENUM('journal', 'technojournal') NOT NULL DEFAULT 'journal' AFTER `id`;

ALTER TABLE `article_categories`
    DROP INDEX IF EXISTS `name`,
    DROP INDEX IF EXISTS `slug`;

ALTER TABLE `article_categories`
    ADD UNIQUE KEY `uq_cat_pub_slug` (`publication`, `slug`),
    ADD UNIQUE KEY `uq_cat_pub_name` (`publication`, `name`),
    ADD INDEX `idx_cat_publication` (`publication`);

ALTER TABLE `articles`
    ADD COLUMN `publication` ENUM('journal', 'technojournal') NOT NULL DEFAULT 'journal' AFTER `author_id`,
    ADD COLUMN `visibility` ENUM('public', 'private') NOT NULL DEFAULT 'public' AFTER `status`,
    ADD COLUMN `featured_media_id` INT UNSIGNED NULL AFTER `featured_image`,
    ADD COLUMN `featured_image_caption` VARCHAR(255) NULL AFTER `featured_media_id`,
    ADD COLUMN `reading_time_minutes` INT UNSIGNED NOT NULL DEFAULT 1 AFTER `featured_image_caption`,
    ADD COLUMN `notify_on_publish` TINYINT(1) NOT NULL DEFAULT 1 AFTER `is_featured`,
    MODIFY COLUMN `status` ENUM('draft', 'scheduled', 'published', 'archived') NOT NULL DEFAULT 'draft',
    ADD INDEX `idx_article_pub_status` (`publication`, `status`, `visibility`, `published_at`),
    ADD CONSTRAINT `fk_article_featured_media` FOREIGN KEY (`featured_media_id`) REFERENCES `media` (`id`) ON DELETE SET NULL;

ALTER TABLE `media`
    ADD COLUMN `category` ENUM('profile', 'project', 'article', 'general') NOT NULL DEFAULT 'general' AFTER `caption`,
    ADD INDEX `idx_media_category` (`category`);

ALTER TABLE `projects`
    ADD COLUMN `media_id` INT UNSIGNED NULL AFTER `featured_image`,
    ADD COLUMN `seo_title` VARCHAR(255) NULL AFTER `demo_url`,
    ADD COLUMN `seo_description` TEXT NULL AFTER `seo_title`,
    ADD COLUMN `external_url` VARCHAR(255) NULL AFTER `seo_description`,
    ADD CONSTRAINT `fk_projects_media` FOREIGN KEY (`media_id`) REFERENCES `media` (`id`) ON DELETE SET NULL;
