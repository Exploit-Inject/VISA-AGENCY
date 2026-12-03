<?php
/**
 * Dynamic XML Sitemap Generator for Google Indexing
 * Generates sitemap.xml dynamically from current database entries.
 */

define('SECURE_ACCESS', true);
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

// Set headers to output XML content
header("Content-Type: application/xml; charset=utf-8");

echo '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

// 1. Static Pages
$static_pages = [
    '' => '1.0',
    'visa' => '0.9',
    'flight' => '0.8',
    'hotel' => '0.8',
    'blog' => '0.8',
    'about' => '0.7',
    'contact' => '0.7',
    'faq' => '0.6',
    'privacy' => '0.3',
    'terms' => '0.3'
];

foreach ($static_pages as $path => $priority) {
    echo '  <url>' . PHP_EOL;
    echo '    <loc>' . BASE_URL . $path . '</loc>' . PHP_EOL;
    echo '    <changefreq>weekly</changefreq>' . PHP_EOL;
    echo '    <priority>' . $priority . '</priority>' . PHP_EOL;
    echo '  </url>' . PHP_EOL;
}

// 2. Dynamic VISA Details Pages
try {
    $visa_stmt = $pdo->query("SELECT id FROM visas WHERE status = 'Active'");
    while ($visa = $visa_stmt->fetch()) {
        echo '  <url>' . PHP_EOL;
        echo '    <loc>' . BASE_URL . 'visa-details/' . $visa['id'] . '</loc>' . PHP_EOL;
        echo '    <changefreq>monthly</changefreq>' . PHP_EOL;
        echo '    <priority>0.8</priority>' . PHP_EOL;
        echo '  </url>' . PHP_EOL;
    }
} catch (PDOException $e) {
    error_log("Sitemap visa fetch failed: " . $e->getMessage());
}

// 3. Dynamic Blog Pages
try {
    $blog_stmt = $pdo->query("SELECT slug, updated_at FROM blogs WHERE status = 'Published'");
    while ($blog = $blog_stmt->fetch()) {
        $last_mod = date('Y-m-d', strtotime($blog['updated_at']));
        echo '  <url>' . PHP_EOL;
        echo '    <loc>' . BASE_URL . 'blog/' . clean($blog['slug']) . '</loc>' . PHP_EOL;
        echo '    <lastmod>' . $last_mod . '</lastmod>' . PHP_EOL;
        echo '    <changefreq>weekly</changefreq>' . PHP_EOL;
        echo '    <priority>0.7</priority>' . PHP_EOL;
        echo '  </url>' . PHP_EOL;
    }
} catch (PDOException $e) {
    error_log("Sitemap blog fetch failed: " . $e->getMessage());
}

echo '</urlset>' . PHP_EOL;
?>
