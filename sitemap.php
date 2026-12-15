<?php
/**
 * Dynamic XML sitemap.
 *
 * /sitemap.xml is rewritten to this file in .htaccess so lastmod reflects the
 * real file modification date instead of one hard-coded deployment date.
 */

header('Content-Type: application/xml; charset=utf-8');

$siteUrl = 'https://dm.psdigitise.com';

$pages = [
    ['path' => '/',                   'file' => 'index.php',              'priority' => '1.0', 'freq' => 'weekly'],
    ['path' => '/services',           'file' => 'services.php',           'priority' => '0.9', 'freq' => 'monthly'],
    ['path' => '/brand-identity',     'file' => 'brand-identity.php',     'priority' => '0.9', 'freq' => 'monthly'],
    ['path' => '/web-design',         'file' => 'web-design.php',         'priority' => '0.9', 'freq' => 'monthly'],
    ['path' => '/seo',                'file' => 'seo.php',                'priority' => '0.9', 'freq' => 'monthly'],
    ['path' => '/local-seo',          'file' => 'local-seo.php',          'priority' => '0.8', 'freq' => 'monthly'],
    ['path' => '/geo',                'file' => 'geo.php',                'priority' => '0.9', 'freq' => 'monthly'],
    ['path' => '/google-ads',         'file' => 'google-ads.php',         'priority' => '0.9', 'freq' => 'monthly'],
    ['path' => '/meta-ads',           'file' => 'meta-ads.php',           'priority' => '0.9', 'freq' => 'monthly'],
    ['path' => '/content-creation',   'file' => 'content-creation.php',   'priority' => '0.8', 'freq' => 'monthly'],
    ['path' => '/social-media',       'file' => 'social-media.php',       'priority' => '0.8', 'freq' => 'monthly'],
    ['path' => '/0-percent-markup',   'file' => '0-percent-markup.php',   'priority' => '1.0', 'freq' => 'monthly'],
    ['path' => '/case-studies',       'file' => 'case-studies.php',       'priority' => '0.8', 'freq' => 'monthly'],
    ['path' => '/about',              'file' => 'about.php',              'priority' => '0.8', 'freq' => 'monthly'],
    ['path' => '/contact',            'file' => 'contact.php',            'priority' => '0.8', 'freq' => 'monthly'],
    ['path' => '/digital-marketing-agency-india', 'file' => 'digital-marketing-agency-india.php', 'priority' => '0.8', 'freq' => 'monthly'],
    ['path' => '/privacy',            'file' => 'privacy.php',            'priority' => '0.3', 'freq' => 'yearly'],
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($pages as $page): ?>
<?php
    $file = __DIR__ . '/' . $page['file'];
    $lastmod = is_file($file) ? date('Y-m-d', filemtime($file)) : date('Y-m-d');
?>
  <url>
    <loc><?= htmlspecialchars($siteUrl . $page['path'], ENT_XML1 | ENT_QUOTES, 'UTF-8') ?></loc>
    <lastmod><?= $lastmod ?></lastmod>
    <changefreq><?= $page['freq'] ?></changefreq>
    <priority><?= $page['priority'] ?></priority>
  </url>
<?php endforeach; ?>
</urlset>
