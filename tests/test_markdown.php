<?php
declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap/autoload.php';

use App\Services\MarkdownRenderer;

$input = <<<'MARKDOWN'
# Title

A **bold** word, *italic* word, [link](https://example.com), and [bad](javascript:alert(1)).

- One
- Two

> Quote

```php
echo '<script>';
```

![Test diagram](storage/uploads/test.png "Sample caption")
MARKDOWN;

$html = MarkdownRenderer::render($input);
$readingTime = MarkdownRenderer::readingTimeMinutes(str_repeat('word ', 450));

$checks = [
    'heading' => str_contains($html, '<h1 id="title">Title</h1>'),
    'bold' => str_contains($html, '<strong>bold</strong>'),
    'italic' => str_contains($html, '<em>italic</em>'),
    'safe_link' => str_contains($html, '<a href="https://example.com"'),
    'block_js_link' => !str_contains($html, 'javascript:'),
    'code_block' => str_contains($html, '<pre><code class="language-php">'),
    'escape_script' => !str_contains($html, '<script>') && str_contains($html, '&lt;script&gt;'),
    'figure' => str_contains($html, '<figure class="prose-figure">') && str_contains($html, '<figcaption>Sample caption</figcaption>'),
    'reading_time' => $readingTime === 3,
];

$failed = array_keys(array_filter($checks, static fn(bool $ok): bool => !$ok));
if (!empty($failed)) {
    fwrite(STDERR, 'MARKDOWN_TEST=FAIL (' . implode(', ', $failed) . ")\n" . $html . "\n");
    exit(1);
}

echo "MARKDOWN_TEST=PASS\n";
