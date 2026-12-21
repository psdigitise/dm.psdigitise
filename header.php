<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/security.php';
$page_title = $page_title ?? "Digital Marketing Agency | PS Digitise Digital";
$page_meta = $page_meta ?? "One team for brand, web design, SEO, Google Ads, Meta Ads, content and social. 0% ad markup and GEO-first execution from Trichy, India.";
$page_robots = $page_robots ?? 'index,follow,max-image-preview:large';
$body_class = $body_class ?? '';

// Canonical fallback: never include query strings or the .php extension.
$request_uri  = $_SERVER['REQUEST_URI'] ?? '/';
$request_path = parse_url($request_uri, PHP_URL_PATH) ?: '/';
$request_path = preg_replace('/\.php$/i', '', $request_path) ?: '/';
if ($request_path !== '/') {
    $request_path = rtrim($request_path, '/');
}
$route = trim($request_path, '/');

// Page-aware WhatsApp message so replies start with context (no server-side storage needed).
$wa_map = [
    'home'              => "Hi PS Digitise, I'd like a free 48-hour growth audit for my website.",
    'seo'               => "Hi PS Digitise, I'd like a free SEO audit for my website.",
    'local-seo'         => "Hi PS Digitise, I'd like help with local SEO and Google Maps.",
    'geo'               => "Hi PS Digitise, I'd like to know how to get cited in AI search (GEO).",
    'google-ads'        => "Hi PS Digitise, I'd like help with Google Ads at 0% markup.",
    'meta-ads'          => "Hi PS Digitise, I'd like help with Meta Ads.",
    'brand-identity'    => "Hi PS Digitise, I'd like help with brand identity or UI/UX design.",
    'web-design'        => "Hi PS Digitise, I'd like help with a conversion-focused website.",
    'content-creation'  => "Hi PS Digitise, I'd like help with content and video production.",
    'social-media'      => "Hi PS Digitise, I'd like help with social media and short-form video.",
    '0-percent-markup'  => "Hi PS Digitise, I have a question about your 0% ad markup promise.",
    'case-studies'      => "Hi PS Digitise, I'd like to see relevant work for my industry.",
    'services'          => "Hi PS Digitise, I'd like a free 48-hour growth audit for my website.",
    'about'             => "Hi PS Digitise, I'd like to talk about my growth plan.",
    'contact'           => "Hi PS Digitise, I'd like a free 48-hour growth audit for my website.",
];
$wa_text = $wa_map[$route] ?? "Hi PS Digitise, I'd like a free 48-hour growth audit for my website.";
$wa_href = 'https://wa.me/919952476974?text=' . rawurlencode($wa_text);
if ($route === '' || $route === 'index') {
    $route = 'home';
    $request_path = '/';
}

$site_url = 'https://dm.psdigitise.com';
$entity_id = $site_url . '/#organization';
$canonical_url = $canonical_url ?? $site_url . $request_path;

$breadcrumb_map = [
    'services'          => ['label' => 'Services'],
    'brand-identity'    => ['label' => 'Brand Identity', 'parent' => ['Services', '/services']],
    'web-design'        => ['label' => 'Web Design', 'parent' => ['Services', '/services']],
    'seo'               => ['label' => 'Technical SEO', 'parent' => ['Services', '/services']],
    'local-seo'         => ['label' => 'Local SEO', 'parent' => ['Services', '/services']],
    'geo'               => ['label' => 'GEO', 'parent' => ['Services', '/services']],
    'google-ads'        => ['label' => 'Google Ads', 'parent' => ['Services', '/services']],
    'meta-ads'          => ['label' => 'Meta Ads', 'parent' => ['Services', '/services']],
    'content-creation'  => ['label' => 'Content Creation', 'parent' => ['Services', '/services']],
    'social-media'      => ['label' => 'Social Media', 'parent' => ['Services', '/services']],
    '0-percent-markup'  => ['label' => '0% Ad Markup', 'parent' => ['Services', '/services']],
    'about'             => ['label' => 'About'],
    'case-studies'      => ['label' => 'Case Studies'],
    'contact'           => ['label' => 'Contact'],
    'digital-marketing-agency-india' => ['label' => 'Digital Marketing Agency India'],
];

$service_map = [
    'brand-identity'    => 'Brand Identity Design',
    'web-design'        => 'Marketing Website Design',
    'seo'               => 'Technical & Commercial SEO',
    'local-seo'         => 'Local SEO & Google Maps',
    'geo'               => 'Generative Engine Optimization',
    'google-ads'        => 'Google Ads Management',
    'meta-ads'          => 'Meta Ads Management',
    'content-creation'  => 'Content Marketing & Creation',
    'social-media'      => 'Social Media Marketing & Video Systems',
];

$og_slugs = [
    'home'              => 'home',
    'about'             => 'about',
    'case-studies'      => 'case-studies',
    'contact'           => 'contact',
    'services'          => 'services',
    'brand-identity'    => 'brand-identity',
    'web-design'        => 'web-design',
    'seo'               => 'seo',
    'local-seo'         => 'local-seo',
    'geo'               => 'geo',
    'google-ads'        => 'google-ads',
    'meta-ads'          => 'meta-ads',
    'content-creation'  => 'content-creation',
    'social-media'      => 'social-media',
    '0-percent-markup'  => '0-percent-markup',
];

$og_image = $og_image ?? $site_url . '/assets/images/og/' . ($og_slugs[$route] ?? 'default') . '.png';
$og_image_alt = $og_image_alt ?? $page_title;

$breadcrumbs = [];
$breadcrumb_schema = null;
$breadcrumb = $breadcrumb_map[$route] ?? null;
if ($breadcrumb !== null) {
    $breadcrumbs[] = ['name' => 'Home', 'item' => $site_url . '/'];
    if (!empty($breadcrumb['parent'])) {
        $breadcrumbs[] = ['name' => $breadcrumb['parent'][0], 'item' => $site_url . $breadcrumb['parent'][1]];
    }
    $breadcrumbs[] = ['name' => $breadcrumb['label']];

    $breadcrumb_items = [];
    foreach ($breadcrumbs as $index => $crumb) {
        $item = [
            '@type'    => 'ListItem',
            'position' => $index + 1,
            'name'     => $crumb['name'],
        ];
        if (!empty($crumb['item'])) {
            $item['item'] = $crumb['item'];
        }
        $breadcrumb_items[] = $item;
    }

    $breadcrumb_schema = [
        '@type'           => 'BreadcrumbList',
        '@id'             => $canonical_url . '#breadcrumb',
        'itemListElement' => $breadcrumb_items,
    ];
}

$service_schema = null;
if (!empty($service_map[$route])) {
    $service_schema = [
        '@type'       => 'Service',
        '@id'         => $canonical_url . '#service',
        'name'        => $service_map[$route],
        'serviceType' => $service_map[$route],
        'description' => $page_meta,
        'url'         => $canonical_url,
        'provider'    => ['@id' => $entity_id],
        'areaServed'  => [
            ['@type' => 'Country', 'name' => 'India'],
            ['@type' => 'Country', 'name' => 'United Arab Emirates'],
            ['@type' => 'Country', 'name' => 'United Kingdom'],
        ],
    ];
}

$faq_schema = null;
if (!empty($faq_items)) {
    $questions = [];
    foreach ($faq_items as $faq) {
        $questions[] = [
            '@type' => 'Question',
            'name'  => $faq['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text'  => $faq['a'],
            ],
        ];
    }
    $faq_schema = [
        '@type'      => 'FAQPage',
        '@id'        => $canonical_url . '#faq',
        'mainEntity' => $questions,
    ];
}

$entity_schema = [
    '@type'       => 'ProfessionalService',
    '@id'         => $entity_id,
    'name'        => 'PS Digitise Digital',
    'url'         => $site_url . '/',
    'logo'        => $site_url . '/assets/images/psdlogo.png',
    'image'       => $og_image,
    'description' => 'Google-certified performance marketing agency for brand identity, conversion-focused web design, SEO, local SEO, Google Ads, Meta Ads, content, social media and Generative Engine Optimization (GEO).',
    'telephone'   => '+919952476974',
    'email'       => 'digitalmarketing@psdigitise.com',
    'address'     => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => '132, Maniyan Chetti Street, First Floor, Palakarai Bazaar',
        'addressLocality' => 'Trichy',
        'addressRegion'   => 'Tamil Nadu',
        'postalCode'      => '620001',
        'addressCountry'  => 'IN',
    ],
    'geo' => [
        '@type'     => 'GeoCoordinates',
        'latitude'  => '10.8143',
        'longitude' => '78.6946',
    ],
    'openingHoursSpecification' => [
        '@type'     => 'OpeningHoursSpecification',
        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
        'opens'     => '09:00',
        'closes'    => '19:00',
    ],
    'priceRange' => '₹₹',
    'sameAs'     => [
        'https://www.instagram.com/trichyads/',
        'https://www.youtube.com/@trichyads',
        'https://psdigitise.com',
    ],
    'knowsAbout' => [
        'Brand Identity Design',
        'Marketing Website Design',
        'Technical SEO',
        'Local SEO',
        'Generative Engine Optimization',
        'Google Ads Management',
        'Meta Ads Management',
        'Content Marketing',
        'Social Media Management',
    ],
    'areaServed' => [
        ['@type' => 'Country', 'name' => 'India'],
        ['@type' => 'Country', 'name' => 'United Arab Emirates'],
        ['@type' => 'Country', 'name' => 'United Kingdom'],
    ],
    'parentOrganization' => [
        '@type' => 'Organization',
        '@id'   => 'https://psdigitise.com/#org',
        'name'  => 'PS Digitise LLP',
        'url'   => 'https://psdigitise.com',
    ],
];

$website_schema = [
    '@type'      => 'WebSite',
    '@id'        => $site_url . '/#website',
    'url'        => $site_url . '/',
    'name'       => 'PS Digitise Digital',
    'publisher'  => ['@id' => $entity_id],
    'inLanguage' => 'en-IN',
];

$webpage_schema = [
    '@type'       => 'WebPage',
    '@id'         => $canonical_url . '#webpage',
    'url'         => $canonical_url,
    'name'        => $page_title,
    'description' => $page_meta,
    'isPartOf'    => ['@id' => $site_url . '/#website'],
    'about'       => ['@id' => $entity_id],
    'inLanguage'  => 'en-IN',
];

$schema_graph = [
    '@context' => 'https://schema.org',
    '@graph'   => array_values(array_filter([
        $entity_schema,
        $website_schema,
        $webpage_schema,
        $breadcrumb_schema,
        $service_schema,
        $faq_schema,
    ])),
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= htmlspecialchars($page_title) ?></title>
    <meta name="description" content="<?= htmlspecialchars($page_meta) ?>">
    <meta name="robots" content="<?= htmlspecialchars($page_robots) ?>">
    <meta name="google-site-verification" content="zi3tcwfKqvN1lAe44-6TZs6U1m0zWWb4VUAYOwCK1oc" />
    <?php if ($canonical_url !== ''): ?>
    <link rel="canonical" href="<?= htmlspecialchars($canonical_url) ?>">
    <?php endif; ?>
    <meta name="theme-color" content="#040405">
    <link rel="icon" type="image/png" href="./assets/images/Psd-Favicon.png">
    <link rel="alternate" type="text/plain" href="/llms.txt" title="LLMs manifest">
    <link rel="dns-prefetch" href="//wa.me">

    <script>
        (function() {
            document.documentElement.classList.add('js');
            // If theme.js fails to load, do not leave reveal sections hidden.
            window.setTimeout(function() {
                if (window.__psdRevealReady) return;
                var els = document.querySelectorAll('[data-r]');
                for (var i = 0; i < els.length; i++) els[i].classList.add('in');
            }, 800);
        })();
    </script>
    <noscript>
        <style>
            [data-r] {
                opacity: 1 !important;
                transform: none !important
            }
        </style>
    </noscript>

    <!-- Open Graph & Social Sharing -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="PS Digitise Digital">
    <meta property="og:title" content="<?= htmlspecialchars($page_title) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($page_meta) ?>">
    <meta property="og:url" content="<?= htmlspecialchars($canonical_url !== '' ? $canonical_url : $site_url . $request_path) ?>">
    <meta property="og:image" content="<?= htmlspecialchars($og_image) ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="<?= htmlspecialchars($og_image_alt) ?>">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($page_title) ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($page_meta) ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($og_image) ?>">
    <meta name="twitter:image:alt" content="<?= htmlspecialchars($og_image_alt) ?>">

    <!-- Structured Data (Schema.org JSON-LD) -->
    <script type="application/ld+json">
        <?= json_encode($schema_graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP) ?>
    </script>

    <!-- Fonts (Instrument Serif + Manrope + DM Mono) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style"
        href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Manrope:wght@300;400;500;600;700;800&family=DM+Mono:wght@400;500;700&display=swap">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Manrope:wght@300;400;500;600;700;800&family=DM+Mono:wght@400;500;700&display=swap"
        media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Manrope:wght@300;400;500;600;700;800&family=DM+Mono:wght@400;500;700&display=swap"></noscript>

    <link rel="stylesheet" href="./assets/css/app.min.css?v=<?= filemtime(__DIR__ . '/assets/css/app.min.css') ?>">

    <!-- Tracking IDs are hardcoded below on purpose, so they show up in view-source. -->



    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        // Load GTM + Clarity after first interaction, or 4s after window load.
        (function() {
            var done = false;
            function load() {
                if (done) return;
                done = true;
                var g = document.createElement('script');
                g.async = true;
                g.src = 'https://www.googletagmanager.com/gtm.js?id=GTM-KFVG5Z4C';
                document.head.appendChild(g);
                (function(c, l, a, r, i, t, y) {
                    c[a] = c[a] || function() { (c[a].q = c[a].q || []).push(arguments); };
                    t = l.createElement(r); t.async = 1;
                    t.src = "https://www.clarity.ms/tag/" + i;
                    y = l.getElementsByTagName(r)[0];
                    y.parentNode.insertBefore(t, y);
                })(window, document, "clarity", "script", "zgi8yqdcct");
            }
            ['pointerdown', 'keydown', 'scroll', 'touchstart'].forEach(function(e) {
                window.addEventListener(e, load, { once: true, passive: true });
            });
            window.addEventListener('load', function() { setTimeout(load, 4000); });
        })();
    </script>
</head>

<body class="<?= htmlspecialchars($body_class) ?>">
    <div class="aura" aria-hidden="true"></div>

    <header class="nav" id="nav">
        <a class="brand" href="./" aria-label="PS Digitise Digital home">
            <img class="brand-logo-img" src="./assets/images/psdlogo.webp" alt="" width="118" height="26" loading="eager"
                decoding="async">
            <span><small>DIGITAL</small></span>
        </a>

        <nav class="links" aria-label="Primary navigation">
            <div class="nav-dropdown">
                <a href="./services" class="nav-trigger">Services
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </a>
                <div class="nav-dropdown-menu nav-mega">
                    <div class="nav-mega-grid">
                        <div class="nav-mega-col">
                            <p class="nav-mega-label">Brand &amp; website</p>
                            <a href="./brand-identity" class="nav-drop-link">
                                <span class="nav-drop-icon amber"><svg viewBox="0 0 24 24" stroke="currentColor">
                                        <path d="m12 19 7-7 3 3-7 7-3-3z" />
                                        <path d="m18 13-1.5-7.5L2 2l3.5 14.5L13 18l5-5z" />
                                        <circle cx="11" cy="11" r="2" />
                                    </svg></span>
                                <span class="nav-drop-text"><span class="nav-drop-title">Brand Identity</span><span
                                        class="nav-drop-desc">Look like the #1 option</span></span>
                            </a>
                            <a href="./web-design" class="nav-drop-link">
                                <span class="nav-drop-icon blue"><svg viewBox="0 0 24 24" stroke="currentColor">
                                        <rect width="20" height="15" x="2" y="3" rx="3" />
                                        <path d="m8 9-2 2 2 2M16 9l2 2-2 2M13 8l-2 6" />
                                        <line x1="2" x2="22" y1="18" y2="18" />
                                    </svg></span>
                                <span class="nav-drop-text"><span class="nav-drop-title">Web Design</span><span
                                        class="nav-drop-desc">Sites built to convert</span></span>
                            </a>
                        </div>
                        <div class="nav-mega-col">
                            <p class="nav-mega-label">Search &amp; AI</p>
                            <a href="./seo" class="nav-drop-link">
                                <span class="nav-drop-icon blue"><svg viewBox="0 0 24 24" stroke="currentColor">
                                        <path d="M3 3v18h18" />
                                        <path d="m19 9-5 5-4-4-3 3" />
                                        <circle cx="17" cy="7" r="2" />
                                    </svg></span>
                                <span class="nav-drop-text"><span class="nav-drop-title">Technical SEO</span><span
                                        class="nav-drop-desc">Rank for commercial intent</span></span>
                            </a>
                            <a href="./local-seo" class="nav-drop-link">
                                <span class="nav-drop-icon emerald"><svg viewBox="0 0 24 24" stroke="currentColor">
                                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                        <circle cx="12" cy="10" r="3" />
                                    </svg></span>
                                <span class="nav-drop-text"><span class="nav-drop-title">Local SEO &amp;
                                        Maps</span><span class="nav-drop-desc">Win the local pack</span></span>
                            </a>
                            <a href="./geo" class="nav-drop-link">
                                <span class="nav-drop-icon purple"><svg viewBox="0 0 24 24" stroke="currentColor">
                                        <path
                                            d="m12 3-1.9 5.8a2 2 0 0 1-1.3 1.3L3 12l5.8 1.9a2 2 0 0 1 1.3 1.3L12 21l1.9-5.8a2 2 0 0 1 1.3-1.3L21 12l-5.8-1.9a2 2 0 0 1-1.3-1.3L12 3z" />
                                    </svg></span>
                                <span class="nav-drop-text"><span class="nav-drop-title">AI Search (GEO)</span><span
                                        class="nav-drop-desc">Get cited by AI answers</span></span>
                            </a>
                        </div>
                        <div class="nav-mega-col">
                            <p class="nav-mega-label">Demand &amp; content</p>
                            <a href="./google-ads" class="nav-drop-link">
                                <span class="nav-drop-icon blue"><svg viewBox="0 0 24 24" stroke="currentColor">
                                        <circle cx="12" cy="12" r="10" />
                                        <circle cx="12" cy="12" r="6" />
                                        <circle cx="12" cy="12" r="2" />
                                    </svg></span>
                                <span class="nav-drop-text"><span class="nav-drop-title">Google Ads</span><span
                                        class="nav-drop-desc">0% markup. Direct billing.</span></span>
                            </a>
                            <a href="./meta-ads" class="nav-drop-link">
                                <span class="nav-drop-icon purple"><svg viewBox="0 0 24 24" stroke="currentColor">
                                        <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                                    </svg></span>
                                <span class="nav-drop-text"><span class="nav-drop-title">Meta Ads</span><span
                                        class="nav-drop-desc">Facebook &amp; Instagram</span></span>
                            </a>
                            <a href="./content-creation" class="nav-drop-link">
                                <span class="nav-drop-icon amber"><svg viewBox="0 0 24 24" stroke="currentColor">
                                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                                    </svg></span>
                                <span class="nav-drop-text"><span class="nav-drop-title">Content Creation</span><span
                                        class="nav-drop-desc">Blogs, video, copy &amp; design</span></span>
                            </a>
                            <a href="./social-media" class="nav-drop-link">
                                <span class="nav-drop-icon amber"><svg viewBox="0 0 24 24" stroke="currentColor">
                                        <polygon points="23 7 16 12 23 17 23 7" />
                                        <rect width="14" height="14" x="1" y="5" rx="2" />
                                    </svg></span>
                                <span class="nav-drop-text"><span class="nav-drop-title">Social Media &amp;
                                        Video</span><span class="nav-drop-desc">Short-form and paid social</span></span>
                            </a>
                        </div>
                    </div>
                    <a href="./services" class="nav-mega-foot">
                        <span>See how the work connects</span>
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>

            <div class="nav-dropdown">
                <a href="./about" class="nav-trigger">Why Us
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </a>
                <div class="nav-dropdown-menu nav-mega nav-mega-sm">
                    <div class="nav-mega-grid nav-mega-grid-1">
                        <div class="nav-mega-col">
                            <p class="nav-mega-label">Why teams choose us</p>
                            <a href="./0-percent-markup" class="nav-drop-link">
                                <span class="nav-drop-icon emerald"><svg viewBox="0 0 24 24" stroke="currentColor">
                                        <path d="M19 5 5 19" />
                                        <circle cx="6.5" cy="6.5" r="2.5" />
                                        <circle cx="17.5" cy="17.5" r="2.5" />
                                    </svg></span>
                                <span class="nav-drop-text"><span class="nav-drop-title">0% Markup Promise</span><span
                                        class="nav-drop-desc">Direct billing. No media commission.</span></span>
                            </a>
                            <a href="./services#approach" class="nav-drop-link">
                                <span class="nav-drop-icon blue"><svg viewBox="0 0 24 24" stroke="currentColor">
                                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                                    </svg></span>
                                <span class="nav-drop-text"><span class="nav-drop-title">Our Approach</span><span
                                        class="nav-drop-desc">How the work fits together</span></span>
                            </a>
                            <a href="./case-studies" class="nav-drop-link">
                                <span class="nav-drop-icon purple"><svg viewBox="0 0 24 24" stroke="currentColor">
                                        <polygon points="23 7 16 12 23 17 23 7" />
                                        <rect width="14" height="14" x="1" y="5" rx="2" />
                                    </svg></span>
                                <span class="nav-drop-text"><span class="nav-drop-title">@TrichyAds</span><span
                                        class="nav-drop-desc">Our live content lab</span></span>
                            </a>
                        </div>
                    </div>
                    <a href="./about" class="nav-mega-foot">
                        <span>Meet the team</span>
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>


            <a href="./about">About</a>
            <a href="./contact">Contact</a>
            <a href="https://psdigitise.com/" target="_blank" rel="noopener"> <span class="psd-label">PSD ERP</span>
                <span class="psd-arrow">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M7 17L17 7M9 7h8v8" />
                    </svg>
                </span></a>
        </nav>

        <div class="nav-actions">
            <a class="nav-cta" href="./contact">Free audit</a>
            <button id="menuBtn" class="menu-btn" type="button" aria-label="Open navigation menu" aria-expanded="false"
                aria-controls="mobDrawer">
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
            </button>
        </div>
    </header>

    <nav id="mobDrawer" class="mob-drawer" aria-label="Mobile navigation" aria-hidden="true" tabindex="-1">
        <div class="mob-drawer-head">
            <span class="mob-drawer-kicker">Menu</span>
            <button id="mobClose" class="mob-drawer-close" type="button" aria-label="Close navigation menu">
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
            </button>
        </div>

        <details class="mob-drawer-group">
            <summary>
                <span>Marketing Services</span>
                <span class="mob-drawer-count">9</span>
            </summary>
            <div class="mob-drawer-sub">
                <a href="./brand-identity">Brand Identity</a>
                <a href="./web-design">Web Design</a>
                <a href="./seo">Technical SEO</a>
                <a href="./local-seo">Local SEO &amp; Maps</a>
                <a href="./geo">AI Search (GEO)</a>
                <a href="./google-ads">Google Ads (0% Markup)</a>
                <a href="./meta-ads">Meta Ads</a>
                <a href="./content-creation">Content Creation</a>
                <a href="./social-media">Social Media &amp; Video</a>
            </div>
        </details>

        <details class="mob-drawer-group">
            <summary>
                <span>Why PS Digitise</span>
                <span class="mob-drawer-count">3</span>
            </summary>
            <div class="mob-drawer-sub">
                <a href="./0-percent-markup">0% Markup Promise</a>
                <a href="./services#approach">Our Approach</a>
                <a href="./case-studies">@trichyads</a>
            </div>
        </details>

        <div class="mob-drawer-quick">

            <a href="./about">About</a>
            <a href="./contact">Contact</a>
        </div>

        <div class="mob-drawer-contact">
            <a href="tel:+919952476974">Call us</a>
            <a href="<?= htmlspecialchars($wa_href) ?>" target="_blank" rel="noopener">WhatsApp</a>
        </div>

        <a href="./contact" class="mob-cta">
            <span>Claim free audit</span>
            <span class="arr" aria-hidden="true">→</span>
        </a>
    </nav>
    <div class="mob-scrim" id="mobScrim" aria-hidden="true"></div>

    <main id="main">
        <?php if ($breadcrumb !== null): ?>
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <div class="wrap">
                    <ol>
                        <?php foreach ($breadcrumbs as $crumb): ?>
                            <li>
                                <?php if (!empty($crumb['item'])): ?>
                                    <a href="<?= htmlspecialchars($crumb['item']) ?>"><?= htmlspecialchars($crumb['name']) ?></a>
                                <?php else: ?>
                                    <span aria-current="page"><?= htmlspecialchars($crumb['name']) ?></span>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </div>
            </nav>
        <?php endif; ?>