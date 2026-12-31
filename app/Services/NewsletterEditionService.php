<?php
declare(strict_types=1);

namespace App\Services;

/**
 * NewsletterEditionService
 *
 * Generates standalone, standard-font digital & print-ready (PDF) newsletter
 * editions for Journal articles with editorial masthead, copyright metadata,
 * SHA-256 anti-plagiarism provenance fingerprint, watermark, and attribution guard.
 */
class NewsletterEditionService
{
    /**
     * Build structured provenance, copyright, and masthead metadata for an article.
     */
    public static function buildMetadata(array $article, array $settings = [], array $profile = []): array
    {
        $brand = trim((string)($settings['site_brand'] ?? 'x64emkei')) ?: 'x64emkei';
        $author = trim((string)($profile['full_name'] ?? 'Michael Benedict Ordenes')) ?: 'Michael Benedict Ordenes';
        $slug = (string)($article['slug'] ?? '');
        $title = (string)($article['title'] ?? 'Untitled Article');
        $excerpt = trim((string)($article['excerpt'] ?? ''));
        $category = trim((string)($article['category_name'] ?? 'Journal')) ?: 'Journal';
        $rawContent = (string)($article['content'] ?? '');
        $publishedRaw = (string)($article['published_at'] ?? $article['created_at'] ?? date('c'));
        $publishedTs = strtotime($publishedRaw) ?: time();
        $publishedIso = date('c', $publishedTs);
        $publishedDisplay = date('F j, Y', $publishedTs);
        $year = date('Y', $publishedTs);
        $readingMinutes = max(1, (int)($article['reading_time_minutes'] ?? 1));
        $issueNumber = sprintf('NO. %04d', max(1, (int)($article['id'] ?? 1)));

        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = (string)($_SERVER['HTTP_HOST'] ?? 'x64emkei.dev');
        $canonicalPath = url('journal/' . $slug);
        $canonicalUrl = preg_match('#^https?://#i', $canonicalPath)
            ? $canonicalPath
            : ($scheme . '://' . $host . $canonicalPath);

        $normalizedText = preg_replace('/\s+/u', ' ', trim(strip_tags($rawContent))) ?: '';
        $sha256 = hash('sha256', implode('|', [$brand, $slug, $author, $publishedIso, $normalizedText]));
        $shortId = 'X64-' . strtoupper(substr($sha256, 0, 4) . '-' . substr($sha256, 4, 4) . '-' . substr($sha256, 8, 4));
        $copyrightNotice = "© {$year} {$author} ({$brand}). All rights reserved. Original publication — unauthorized copying, plagiarism, scraping, or unattributed redistribution is strictly prohibited.";

        return [
            'brand' => $brand,
            'publication' => $brand . ' | JOURNAL',
            'author' => $author,
            'slug' => $slug,
            'title' => $title,
            'excerpt' => $excerpt,
            'category' => $category,
            'issue_number' => $issueNumber,
            'published_iso' => $publishedIso,
            'published_display' => $publishedDisplay,
            'generated_display' => date('F j, Y \a\t H:i T'),
            'year' => $year,
            'reading_minutes' => $readingMinutes,
            'canonical_url' => $canonicalUrl,
            'sha256' => $sha256,
            'verification_id' => $shortId,
            'copyright_notice' => $copyrightNotice,
        ];
    }

    /**
     * Build JSON API payload for ?format=json consumers.
     */
    public static function buildJsonPayload(array $article, string $articleHtml, array $settings = [], array $profile = []): array
    {
        $meta = self::buildMetadata($article, $settings, $profile);
        $slug = $meta['slug'];

        return [
            'status' => 'success',
            'format' => 'newsletter',
            'masthead' => [
                'publication' => $meta['publication'],
                'brand' => $meta['brand'],
                'issue_number' => $meta['issue_number'],
                'category' => $meta['category'],
                'published_date' => $meta['published_display'],
                'author' => $meta['author'],
            ],
            'article' => [
                'id' => (int)($article['id'] ?? 0),
                'slug' => $slug,
                'title' => $meta['title'],
                'excerpt' => $meta['excerpt'],
                'reading_time_minutes' => $meta['reading_minutes'],
                'published_at' => $meta['published_iso'],
                'content_html' => $articleHtml,
            ],
            'provenance' => [
                'canonical_url' => $meta['canonical_url'],
                'verification_id' => $meta['verification_id'],
                'sha256_fingerprint' => $meta['sha256'],
                'copyright_notice' => $meta['copyright_notice'],
                'license' => 'All Rights Reserved — Anti-Plagiarism & Attribution Required',
            ],
            'endpoints' => [
                'view_url' => url('api/journal/' . $slug . '/newsletter'),
                'download_url' => url('api/journal/' . $slug . '/newsletter?download=1'),
                'print_url' => url('api/journal/' . $slug . '/newsletter?print=1'),
            ],
        ];
    }

    /**
     * Render a standalone, self-contained HTML newsletter edition designed with
     * standard system/print fonts, editorial masthead, print-to-PDF layout,
     * and anti-plagiarism / copyright provenance protection.
     */
    public static function renderHtml(
        array $article,
        string $articleHtml,
        array $settings = [],
        array $profile = [],
        bool $autoPrint = false
    ): string {
        $m = self::buildMetadata($article, $settings, $profile);
        $slug = $m['slug'];
        $downloadHref = url('api/journal/' . $slug . '/newsletter?download=1');
        $featImg = trim((string)($article['featured_image'] ?? ''));
        $featCaption = trim((string)($article['featured_image_caption'] ?? ''));

        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = (string)($_SERVER['HTTP_HOST'] ?? 'x64emkei.dev');
        $resolvedImg = '';
        if ($featImg !== '') {
            if (preg_match('#^https?://#i', $featImg)) {
                $resolvedImg = $featImg;
            } else {
                $assetPath = asset($featImg);
                $resolvedImg = preg_match('#^https?://#i', $assetPath)
                    ? $assetPath
                    : ($scheme . '://' . $host . $assetPath);
            }
        }

        $tags = is_array($article['tags'] ?? null) ? $article['tags'] : [];

        $jsonLd = json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $m['title'],
            'description' => $m['excerpt'],
            'author' => ['@type' => 'Person', 'name' => $m['author']],
            'publisher' => ['@type' => 'Organization', 'name' => $m['brand']],
            'datePublished' => $m['published_iso'],
            'url' => $m['canonical_url'],
            'identifier' => $m['verification_id'],
            'copyrightYear' => (int)$m['year'],
            'copyrightHolder' => ['@type' => 'Person', 'name' => $m['author']],
            'license' => 'All Rights Reserved',
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        $tagsHtml = '';
        if (!empty($tags)) {
            $tagSpans = [];
            foreach ($tags as $t) {
                $tagSpans[] = '<span class="nl-tag">#' . $esc((string)($t['name'] ?? '')) . '</span>';
            }
            $tagsHtml = '<div class="nl-tags">' . implode('', $tagSpans) . '</div>';
        }

        $coverHtml = '';
        if ($resolvedImg !== '') {
            $capHtml = $featCaption !== '' ? '<figcaption>' . $esc($featCaption) . '</figcaption>' : '';
            $coverHtml = '<figure class="nl-cover"><img src="' . $esc($resolvedImg) . '" alt="' . $esc($m['title']) . '">' . $capHtml . '</figure>';
        }

        $excerptHtml = $m['excerpt'] !== ''
            ? '<p class="nl-lead">' . $esc($m['excerpt']) . '</p>'
            : '';

        $attributionText = "\n\n---\nSource: {$m['title']} — {$m['publication']}\nAuthor: {$m['author']}\nOriginal URL: {$m['canonical_url']}\nVerification ID: {$m['verification_id']}\n{$m['copyright_notice']}";
        $attributionJs = json_encode($attributionText, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $autoPrintJs = $autoPrint ? "window.addEventListener('load',function(){setTimeout(function(){window.print();},260);});" : '';

        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$esc($m['brand'])} | {$esc($m['title'])} — Newsletter Edition</title>
    <meta name="author" content="{$esc($m['author'])}">
    <meta name="copyright" content="{$esc($m['copyright_notice'])}">
    <meta name="dc.identifier" content="{$esc($m['verification_id'])}">
    <meta name="content-fingerprint" content="sha256:{$esc($m['sha256'])}">
    <meta name="robots" content="noindex, noarchive">
    <link rel="canonical" href="{$esc($m['canonical_url'])}">
    <script type="application/ld+json">{$jsonLd}</script>
    <style>
        /* Standard Print & Digital Typography — Zero External Font Dependencies */
        @page {
            size: A4;
            margin: 18mm 16mm 20mm 16mm;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            background: #eef0f4;
            color: #14171f;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            font-size: 16px;
            line-height: 1.72;
            -webkit-font-smoothing: antialiased;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        /* Screen Action Toolbar (Hidden in Print / PDF) */
        .nl-toolbar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: #14171f;
            color: #f4f6fa;
            border-bottom: 3px solid #b50f29;
            padding: 10px 16px;
        }

        .nl-toolbar-inner {
            max-width: 780px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            font-family: Consolas, "Courier New", Courier, monospace;
            font-size: 12px;
        }

        .nl-toolbar-id {
            color: #cbd2df;
            letter-spacing: 0.04em;
        }

        .nl-toolbar-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .nl-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 12px;
            border-radius: 3px;
            border: 1px solid #464e62;
            background: #222733;
            color: #ffffff;
            font-family: Consolas, "Courier New", Courier, monospace;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .nl-btn:hover {
            background: #2f3647;
        }

        .nl-btn-primary {
            background: #b50f29;
            border-color: #b50f29;
        }

        .nl-btn-primary:hover {
            background: #940b21;
        }

        /* Newsletter Sheet Container */
        .nl-sheet {
            position: relative;
            max-width: 780px;
            margin: 28px auto 48px;
            background: #ffffff;
            border: 1px solid #d2d7e2;
            box-shadow: 0 12px 34px rgba(15, 23, 42, 0.08);
            padding: 44px 48px 40px;
            overflow: hidden;
        }

        /* Subtle Anti-Plagiarism Ownership Watermark */
        .nl-watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-32deg);
            font-family: Consolas, "Courier New", Courier, monospace;
            font-size: 26px;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: rgba(20, 23, 31, 0.042);
            white-space: nowrap;
            pointer-events: none;
            user-select: none;
            z-index: 0;
        }

        .nl-content-layer {
            position: relative;
            z-index: 1;
        }

        /* Editorial Masthead */
        .nl-masthead {
            border-top: 4px solid #14171f;
            border-bottom: 2px solid #b50f29;
            padding: 16px 0 14px;
            margin-bottom: 28px;
        }

        .nl-masthead-top {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px 16px;
            margin-bottom: 10px;
        }

        .nl-pub-name {
            font-family: Georgia, "Times New Roman", Times, serif;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: #14171f;
            margin: 0;
            line-height: 1.1;
        }

        .nl-pub-name span {
            color: #b50f29;
        }

        .nl-edition-badge {
            font-family: Consolas, "Courier New", Courier, monospace;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #b50f29;
            border: 1px solid #b50f29;
            padding: 3px 8px;
        }

        .nl-masthead-meta {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 6px 16px;
            padding-top: 10px;
            border-top: 1px solid #d6dbe5;
            font-family: Consolas, "Courier New", Courier, monospace;
            font-size: 11.5px;
            color: #4b5568;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        /* Article Header */
        .nl-article-header {
            margin-bottom: 24px;
        }

        .nl-kicker {
            font-family: Consolas, "Courier New", Courier, monospace;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #b50f29;
            margin: 0 0 8px;
        }

        .nl-title {
            font-family: Georgia, "Times New Roman", Times, serif;
            font-size: 32px;
            font-weight: 700;
            line-height: 1.18;
            color: #111318;
            margin: 0 0 12px;
        }

        .nl-lead {
            font-family: Georgia, "Times New Roman", Times, serif;
            font-size: 18px;
            line-height: 1.55;
            color: #3a4252;
            margin: 0 0 14px;
        }

        .nl-byline {
            font-family: Consolas, "Courier New", Courier, monospace;
            font-size: 12px;
            color: #4b5568;
            padding-bottom: 14px;
            border-bottom: 1px solid #d6dbe5;
        }

        .nl-byline strong {
            color: #14171f;
        }

        /* Cover Image */
        .nl-cover {
            margin: 0 0 24px;
            border: 1px solid #d6dbe5;
            background: #f8f9fb;
        }

        .nl-cover img {
            display: block;
            width: 100%;
            height: auto;
            max-height: 400px;
            object-fit: cover;
        }

        .nl-cover figcaption {
            padding: 8px 12px;
            font-size: 12.5px;
            color: #4b5568;
            border-top: 1px solid #d6dbe5;
        }

        /* Article Body */
        .nl-prose {
            color: #1f2430;
            font-size: 16px;
            line-height: 1.78;
        }

        .nl-prose h2,
        .nl-prose h3,
        .nl-prose h4 {
            font-family: Georgia, "Times New Roman", Times, serif;
            color: #111318;
            margin: 1.5em 0 0.55em;
            line-height: 1.25;
            page-break-after: avoid;
            break-after: avoid;
        }

        .nl-prose h2 { font-size: 22px; border-bottom: 1px solid #e2e6ee; padding-bottom: 4px; }
        .nl-prose h3 { font-size: 18.5px; }

        .nl-prose p {
            margin: 0 0 1.05em;
            orphans: 3;
            widows: 3;
        }

        .nl-prose a {
            color: #9f0d24;
            text-decoration: underline;
        }

        .nl-prose blockquote {
            margin: 1.4em 0;
            padding: 12px 18px;
            border-left: 3px solid #b50f29;
            background: #f6f7fa;
            font-family: Georgia, "Times New Roman", Times, serif;
            font-style: italic;
            color: #262c38;
        }

        .nl-prose pre,
        .nl-prose .prose-code-block {
            margin: 1.2em 0;
            background: #f4f6fa;
            border: 1px solid #cfd6e3;
            border-radius: 3px;
            overflow-x: auto;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .nl-prose pre {
            padding: 12px 14px;
            font-family: Consolas, "Courier New", Courier, monospace;
            font-size: 13px;
            line-height: 1.5;
            color: #14171f;
        }

        .nl-prose code {
            font-family: Consolas, "Courier New", Courier, monospace;
            font-size: 0.9em;
            background: #eef1f6;
            padding: 1px 4px;
            border-radius: 2px;
        }

        .nl-prose pre code {
            background: transparent;
            padding: 0;
        }

        .nl-prose img {
            max-width: 100%;
            height: auto;
        }

        .nl-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 24px;
            padding-top: 14px;
            border-top: 1px solid #e2e6ee;
        }

        .nl-tag {
            font-family: Consolas, "Courier New", Courier, monospace;
            font-size: 11.5px;
            color: #3a4252;
            border: 1px solid #cfd6e3;
            padding: 2px 8px;
            border-radius: 2px;
        }

        /* Anti-Plagiarism & Copyright Provenance Colophon */
        .nl-colophon {
            margin-top: 32px;
            padding: 16px 18px;
            background: #f6f7fa;
            border: 1px solid #cfd6e3;
            border-left: 4px solid #b50f29;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .nl-colophon-title {
            font-family: Consolas, "Courier New", Courier, monospace;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #b50f29;
            margin: 0 0 8px;
        }

        .nl-colophon p {
            margin: 0 0 8px;
            font-size: 12.5px;
            line-height: 1.55;
            color: #2c3342;
        }

        .nl-provenance-grid {
            margin: 10px 0 0;
            padding-top: 10px;
            border-top: 1px solid #d6dbe5;
            font-family: Consolas, "Courier New", Courier, monospace;
            font-size: 11px;
            color: #4b5568;
            line-height: 1.65;
            word-break: break-all;
        }

        .nl-provenance-grid strong {
            color: #14171f;
        }

        .nl-print-footer {
            display: none;
        }

        @media (max-width: 680px) {
            .nl-sheet {
                margin: 0;
                border: 0;
                box-shadow: none;
                padding: 24px 18px 32px;
            }
            .nl-title {
                font-size: 25px;
            }
            .nl-pub-name {
                font-size: 22px;
            }
        }

        @media print {
            html, body {
                background: #ffffff !important;
                font-family: Georgia, "Times New Roman", Times, serif;
                font-size: 11pt;
                line-height: 1.58;
            }
            .nl-toolbar {
                display: none !important;
            }
            .nl-sheet {
                max-width: 100%;
                margin: 0;
                padding: 0;
                border: 0;
                box-shadow: none;
            }
            .nl-prose {
                font-family: Georgia, "Times New Roman", Times, serif;
                font-size: 11pt;
                line-height: 1.6;
            }
            .nl-prose a[href^="http"]::after {
                content: " (" attr(href) ")";
                font-family: Consolas, "Courier New", Courier, monospace;
                font-size: 8.5pt;
                color: #4b5568;
            }
            .nl-print-footer {
                display: flex;
                justify-content: space-between;
                margin-top: 18px;
                padding-top: 8px;
                border-top: 1px solid #14171f;
                font-family: Consolas, "Courier New", Courier, monospace;
                font-size: 8.5pt;
                color: #4b5568;
            }
        }
    </style>
</head>
<body>
    <div class="nl-toolbar" role="region" aria-label="Newsletter edition actions">
        <div class="nl-toolbar-inner">
            <span class="nl-toolbar-id">{$esc($m['publication'])} &bull; {$esc($m['issue_number'])} &bull; ID: {$esc($m['verification_id'])}</span>
            <div class="nl-toolbar-actions">
                <button type="button" class="nl-btn nl-btn-primary" onclick="window.print()">Print / Save PDF</button>
                <a href="{$esc($downloadHref)}" class="nl-btn">Save Offline &darr;</a>
                <a href="{$esc($m['canonical_url'])}" class="nl-btn">Read Online &nearr;</a>
            </div>
        </div>
    </div>

    <div class="nl-watermark" aria-hidden="true">{$esc($m['brand'])} &bull; ORIGINAL EDITION &bull; {$esc($m['author'])}</div>

    <main class="nl-sheet">
        <div class="nl-content-layer">
            <header class="nl-masthead">
                <div class="nl-masthead-top">
                    <div class="nl-pub-name">{$esc($m['brand'])} <span>|</span> JOURNAL</div>
                    <span class="nl-edition-badge">Newsletter &amp; Print Edition</span>
                </div>
                <div class="nl-masthead-meta">
                    <span>{$esc($m['issue_number'])} &bull; {$esc($m['category'])}</span>
                    <span>Published {$esc($m['published_display'])} &bull; {$m['reading_minutes']} min read</span>
                </div>
            </header>

            <article id="newsletterArticle">
                <header class="nl-article-header">
                    <p class="nl-kicker">{$esc($m['category'])}</p>
                    <h1 class="nl-title">{$esc($m['title'])}</h1>
                    {$excerptHtml}
                    <div class="nl-byline">
                        By <strong>{$esc($m['author'])}</strong> &bull; Original Source: {$esc($m['canonical_url'])}
                    </div>
                </header>

                {$coverHtml}

                <div class="nl-prose" id="newsletterProse">
                    {$articleHtml}
                </div>

                {$tagsHtml}
            </article>

            <aside class="nl-colophon" aria-label="Copyright and anti-plagiarism provenance">
                <h2 class="nl-colophon-title">Copyright, Authorship &amp; Anti-Plagiarism Notice</h2>
                <p>{$esc($m['copyright_notice'])}</p>
                <p>Short quotations for academic review or commentary must credit <strong>{$esc($m['author'])}</strong> and link directly to the canonical publication URL below. Automated scraping, derivative copywriting, or redistribution without prior written permission is prohibited.</p>
                <div class="nl-provenance-grid">
                    <div><strong>Canonical URL:</strong> {$esc($m['canonical_url'])}</div>
                    <div><strong>Verification ID:</strong> {$esc($m['verification_id'])} &bull; <strong>Edition Generated:</strong> {$esc($m['generated_display'])}</div>
                    <div><strong>SHA-256 Content Fingerprint:</strong> {$esc($m['sha256'])}</div>
                </div>
            </aside>

            <footer class="nl-print-footer">
                <span>&copy; {$esc($m['year'])} {$esc($m['author'])} ({$esc($m['brand'])}) &mdash; Original Edition</span>
                <span>ID: {$esc($m['verification_id'])}</span>
            </footer>
        </div>
    </main>

    <script>
        (function () {
            var attribution = {$attributionJs};
            var prose = document.getElementById('newsletterProse');
            if (prose) {
                prose.addEventListener('contextmenu', function (e) { e.preventDefault(); });
                prose.addEventListener('copy', function (e) {
                    var sel = window.getSelection ? window.getSelection().toString() : '';
                    if (!sel || !e.clipboardData) return;
                    e.preventDefault();
                    e.clipboardData.setData('text/plain', sel + attribution);
                });
            }
            {$autoPrintJs}
        })();
    </script>
</body>
</html>
HTML;
    }
}
