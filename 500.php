<?php
http_response_code(500);
$page_title = 'Server Error | PS Digitise Digital';
$page_meta  = 'Something went wrong on our end. We are looking into it.';
$page_robots = 'noindex,follow';
$canonical_url = '';
$body_class = 'error-page';
include __DIR__ . '/header.php';
?>
<section class="section section-hero" aria-label="500 error">
    <div class="wrap">
        <div class="head center" data-r>
            <p class="eyebrow">500 — Server error</p>
            <h1 class="h2">Something went wrong <em class="serif grad">on our end.</em></h1>
            <p class="sub">Our team has been notified. In the meantime, head back to the homepage or reach us directly on WhatsApp.</p>
            <div class="cta-row hero-cta">
                <a class="cta rim noglow" href="./">Back to home
                    <span class="arr"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
                </a>
                <a class="hero-secondary-link" href="https://wa.me/919952476974" target="_blank" rel="noopener">WhatsApp us <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
