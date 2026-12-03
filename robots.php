<?php
/**
 * Dynamic robots.txt Generator for AeroVisa & Travels
 * Resolves standard relative Sitemap URL issue by mapping dynamically to BASE_URL.
 */

define('SECURE_ACCESS', true);
require_once __DIR__ . '/config/config.php';

// Set response header to plain text
header("Content-Type: text/plain; charset=utf-8");

echo "# Robots.txt configuration for AeroVisa & Travels" . PHP_EOL;
echo "# Optimized dynamically for Google and Bing Search Crawlers" . PHP_EOL . PHP_EOL;

echo "User-agent: *" . PHP_EOL;

echo "# Disallow indexing of secure admin files and libraries" . PHP_EOL;
echo "Disallow: /admin/" . PHP_EOL;
echo "Disallow: /ajax/" . PHP_EOL;
echo "Disallow: /config/" . PHP_EOL;
echo "Disallow: /includes/" . PHP_EOL;
echo "Disallow: /uploads/passports/" . PHP_EOL . PHP_EOL;

echo "# Allow indexing of dynamic assets" . PHP_EOL;
echo "Allow: /assets/" . PHP_EOL;
echo "Allow: /uploads/banners/" . PHP_EOL;
echo "Allow: /uploads/blogs/" . PHP_EOL;
echo "Allow: /uploads/visas/" . PHP_EOL . PHP_EOL;

echo "# Link to Dynamic XML Sitemap (using absolute BASE_URL)" . PHP_EOL;
echo "Sitemap: " . BASE_URL . "sitemap.xml" . PHP_EOL;
?>
