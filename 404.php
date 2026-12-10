<?php
http_response_code(404);
$page_title = 'Page Not Found | PS Digitise Digital';
$page_meta  = 'The page you are looking for has moved or no longer exists.';
$page_robots = 'noindex,follow';
$canonical_url = '';
$body_class = 'error-page';
include __DIR__ . '/header.php';
?>
<section class="section section-hero" aria-label="404 error">
    <div class="wrap">
        <div class="head center" data-r>
            <p class="eyebrow">404 — Page not found</p>
            <h1 class="h2">This page doesn't <em class="serif grad">exist anymore.</em></h1>
            <p class="sub">It may have moved, been renamed, or never existed. Start from the homepage or pick a service below.</p>
            <div class="cta-row hero-cta">
                <a class="cta rim noglow" href="./">Back to home
                    <span class="arr"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
                </a>
                <a class="hero-secondary-link" href="./services">Browse services <span aria-hidden="true">→</span></a>
            </div>
        </div>

        <div class="bento" style="margin-top:48px;" data-r>
            <a href="./seo" class="card rim" data-spot style="text-decoration:none;">
                <p class="n">→</p>
                <h3 class="card-title">Technical SEO</h3>
                <p class="card-desc">Rank for commercial intent keywords.</p>
            </a>
            <a href="./google-ads" class="card rim" data-spot style="text-decoration:none;">
                <p class="n">→</p>
                <h3 class="card-title">Google Ads</h3>
                <p class="card-desc">0% markup. Direct platform billing.</p>
            </a>
            <a href="./brand-identity" class="card rim" data-spot style="text-decoration:none;">
                <p class="n">→</p>
                <h3 class="card-title">Brand Identity</h3>
                <p class="card-desc">Look like the number one option.</p>
            </a>
            <a href="./contact" class="card rim" data-spot style="text-decoration:none;">
                <p class="n">→</p>
                <h3 class="card-title">Contact us</h3>
                <p class="card-desc">Reach our team directly.</p>
            </a>
        </div>
    </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
