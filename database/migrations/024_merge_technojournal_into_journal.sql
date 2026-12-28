-- ==============================================================================
-- Migration: 024_merge_technojournal_into_journal.sql
-- Description: Merge TechnoJournal into the unified Journal publication,
--              consolidating categories, articles, downloads, notifications,
--              pages, starter sections, and site settings with zero data loss.
-- ==============================================================================

-- 1. Re-point any articles using a TechnoJournal category whose slug or name
--    collides with an existing Journal category.
UPDATE `articles` a
JOIN `article_categories` tj
    ON tj.id = a.category_id AND tj.publication = 'technojournal'
JOIN `article_categories` j
    ON j.publication = 'journal' AND (j.slug = tj.slug OR j.name = tj.name)
SET a.category_id = j.id;

-- 2. Delete duplicate TechnoJournal categories that already exist in Journal.
DELETE tj
FROM `article_categories` tj
JOIN `article_categories` j
    ON j.publication = 'journal' AND (j.slug = tj.slug OR j.name = tj.name)
WHERE tj.publication = 'technojournal';

-- 3. Move remaining TechnoJournal categories into Journal cleanly.
UPDATE `article_categories`
SET `display_order` = `display_order` + 10,
    `publication` = 'journal'
WHERE `publication` = 'technojournal';

-- 4. Merge all TechnoJournal articles into Journal.
UPDATE `articles`
SET `publication` = 'journal'
WHERE `publication` = 'technojournal';

-- 5. Merge any TechnoJournal downloads into Journal.
UPDATE `downloads`
SET `publication` = 'journal'
WHERE `publication` = 'technojournal';

-- 6. Merge notifications pointing to TechnoJournal into Journal.
UPDATE `notifications`
SET `source_publication` = 'journal',
    `link_url` = REPLACE(REPLACE(`link_url`, '/technojournal/', '/journal/'), '/technojournal', '/journal'),
    `message` = REPLACE(`message`, 'TechnoJournal', 'Journal')
WHERE `source_publication` = 'technojournal'
   OR `link_url` LIKE '%/technojournal%'
   OR `message` LIKE '%TechnoJournal%';

-- 7. Update the unified Journal page record and remove the separate TechnoJournal page.
UPDATE `pages`
SET `subtitle` = 'Personal reflections, software engineering, systems architecture, AI, networking, and technical writing.',
    `seo_description` = 'Editorial and technical writing by Michael Benedict Ordenes (x64emkei) covering reflections, software development, systems, AI, and infrastructure.'
WHERE `slug` = 'journal';

DELETE FROM `pages` WHERE `slug` = 'technojournal';

-- 8. Update Home page hero CTA to point to unified Journal.
UPDATE `page_sections` ps
JOIN `pages` p ON p.id = ps.page_id AND p.slug = 'home'
SET ps.config_json = REPLACE(
    REPLACE(ps.config_json, '"secondary_cta_label":"Read TechnoJournal"', '"secondary_cta_label":"Read Journal"'),
    '"secondary_cta_url":"/technojournal"',
    '"secondary_cta_url":"/journal"'
)
WHERE ps.template_type = 'hero';

-- 9. Remove duplicate Home article_listing section for TechnoJournal when
--    another article_listing section already exists on Home.
DELETE ps_dup
FROM `page_sections` ps_dup
JOIN `pages` p ON p.id = ps_dup.page_id AND p.slug = 'home'
JOIN (
    SELECT ps_keep.page_id, MIN(ps_keep.id) AS keep_id
    FROM `page_sections` ps_keep
    JOIN `pages` p2 ON p2.id = ps_keep.page_id AND p2.slug = 'home'
    WHERE ps_keep.template_type = 'article_listing'
      AND ps_keep.title <> 'Recent TechnoJournal Publications'
      AND ps_keep.config_json NOT LIKE '%"source":"technojournal"%'
    GROUP BY ps_keep.page_id
) keeper ON keeper.page_id = ps_dup.page_id
WHERE ps_dup.template_type = 'article_listing'
  AND (
      ps_dup.title = 'Recent TechnoJournal Publications'
      OR ps_dup.config_json LIKE '%"source":"technojournal"%'
  );

-- 10. Normalize any remaining article_listing sections to Journal.
UPDATE `page_sections`
SET `title` = CASE
        WHEN `title` IN ('Recent Journal Entries', 'Recent TechnoJournal Publications') THEN 'Recent Journal Articles'
        ELSE `title`
    END,
    `subtitle` = CASE
        WHEN `title` IN ('Recent Journal Entries', 'Recent TechnoJournal Publications') THEN 'Reflections, engineering notes, systems guides, and technical writing.'
        ELSE `subtitle`
    END,
    `config_json` = REPLACE(
        REPLACE(
            REPLACE(
                REPLACE(`config_json`, '"source":"technojournal"', '"source":"journal"'),
                '"source":"both"',
                '"source":"journal"'
            ),
            '"cta_url":"/technojournal"',
            '"cta_url":"/journal"'
        ),
        '"cta_label":"Open TechnoJournal"',
        '"cta_label":"Visit Journal"'
    )
WHERE `template_type` = 'article_listing';

-- 11. Update site_settings copy removing separate TechnoJournal references.
UPDATE `site_settings`
SET `setting_value` = 'Personal portfolio and technical journal.'
WHERE `setting_key` = 'site_tagline';

UPDATE `site_settings`
SET `setting_value` = 'x64emkei, Michael Benedict Ordenes, software development, systems, Journal'
WHERE `setting_key` = 'meta_keywords';

UPDATE `site_settings`
SET `setting_value` = 'Personal portfolio and journal of Michael Benedict Ordenes (x64emkei).'
WHERE `setting_key` = 'meta_description';

-- 12. Clean placeholder Administration Dashboard text in public profile biography if still default.
UPDATE `profile`
SET `bio_full` = 'Personal portfolio, software projects, engineering reflections, and technical writing by Michael Benedict Ordenes.'
WHERE `bio_full` LIKE '%Administration Dashboard%';

-- 13. Tighten publication ENUM columns to reflect the unified Journal architecture.
ALTER TABLE `article_categories`
    MODIFY COLUMN `publication` ENUM('journal') NOT NULL DEFAULT 'journal';

ALTER TABLE `articles`
    MODIFY COLUMN `publication` ENUM('journal') NOT NULL DEFAULT 'journal';

ALTER TABLE `downloads`
    MODIFY COLUMN `publication` ENUM('journal') NOT NULL DEFAULT 'journal';

ALTER TABLE `notifications`
    MODIFY COLUMN `source_publication` ENUM('journal', 'manual') NOT NULL DEFAULT 'manual';
