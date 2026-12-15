<?php
$page_title = "Local SEO & Google Maps Optimization India | PS Digitise";
$page_meta = "Dominate Google Maps 3-pack rankings in Tamil Nadu and across India. Google Business Profile optimization, local citations and review funnels.";
$canonical_url = "https://dm.psdigitise.com/local-seo";

$faq_items = [
    ['q' => 'What is local SEO?', 'a' => 'Local SEO is how your business appears in Google Maps and the local pack for searches near you. It covers your Google Business Profile, citations, reviews, local landing pages and on-site location signals.'],
    ['q' => 'How long does local SEO take?', 'a' => 'Profile and citation fixes can move map-pack visibility within a few weeks. Competitive local keywords usually need two to four months of consistent work.'],
    ['q' => 'Do you manage Google Business Profile posts and reviews?', 'a' => 'Yes. We optimise the profile, publish posts, set up a review request workflow and correct inaccurate listings across major directories.'],
    ['q' => 'Can you handle multiple locations?', 'a' => 'Yes. We build a profile workflow and a location page for each branch, with consistent name, address and phone data across the web.'],
];

include 'header.php';
?>

<!-- ============ HERO ============ -->
<section class="section section-hero" aria-label="Local SEO Hero">
  <div class="wrap">
    <div class="head center" data-r>
      <p class="eyebrow">Local Search · Google Maps</p>
      <h1 class="h2">Dominate local search where <em class="serif grad">intent is highest.</em></h1>
      <p class="sub">Most local commercial inquiries go to the businesses in the top 3 on Google Maps. We optimize your Google Business Profile and local citation graph to win those positions.</p>
      <div class="cta-row hero-cta">
        <a class="cta rim noglow live" href="./contact" data-goal="local">Contact to get seen
          <span class="arr"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
        </a>
        <a class="hero-secondary-link" href="./seo">Technical SEO<span aria-hidden="true">→</span></a>
      </div>
    </div>

    <!-- METRICS STRIP -->
    <div class="numbers rim" data-r style="margin-top:40px;">
      <div class="num"><b data-count="3" data-suffix=" Pack">3-Pack</b><span>Google Maps Dominance</span><small>Top position target</small></div>
      <div class="num"><b data-count="4.9" data-dec="1" data-suffix="★">4.9★</b><span>Reputation Standard</span><small>Verified review funnels</small></div>
      <div class="num"><b data-count="100" data-suffix="%">100%</b><span>NAP Consistency</span><small>Name, Address, Phone sync</small></div>
      <div class="num"><b data-count="30" data-suffix="d">30d</b><span>Local Grid Movement</span><small>Measurable map ranking lift</small></div>
    </div>
  </div>
</section>

<!-- ============ LOCAL PILLARS ============ -->
<section class="section" style="padding-top:clamp(24px,3.5vw,48px)" aria-label="Local Pillars">
  <div class="wrap">
    <div class="head" data-r>
      <p class="eyebrow">Local Execution</p>
      <h2 class="h2">Our Local Search <em class="serif grad">Playbook.</em></h2>
    </div>

    <div class="bento">
      <article class="card rim" data-r data-spot>
        <p class="n">01</p>
        <h3 class="card-title">Google Business Profile (GBP) Optimization</h3>
        <p class="card-desc">
          Complete profile audit, primary/secondary category alignment, service catalog structuring, geotagged photo uploads, and weekly localized Google updates.
        </p>
      </article>

      <article class="card rim" data-r data-spot style="--d:.08s">
        <p class="n">02</p>
        <h3 class="card-title">NAP Consistency &amp; Citation Network</h3>
        <p class="card-desc">
          We audit and synchronize your Name, Address, and Phone number across Justdial, IndiaMART, Sulekha, YellowPages, Apple Maps, and 50+ authoritative Indian directories.
        </p>
      </article>

      <article class="card rim" data-r data-spot>
        <p class="n">03</p>
        <h3 class="card-title">Automated Review Generation Funnels</h3>
        <p class="card-desc">
          Google favors profiles with consistent, authentic review velocity. We deploy automated WhatsApp and SMS follow-ups asking satisfied clients for 5-star ratings.
        </p>
      </article>

      <article class="card rim" data-r data-spot style="--d:.08s">
        <p class="n">04</p>
        <h3 class="card-title">Geo-Targeted Suburb &amp; City Pages</h3>
        <p class="card-desc">
          For businesses serving multiple districts (Trichy, Madurai, Thanjavur, Chennai, Coimbatore), we build localized landing pages with localized schema tags.
        </p>
      </article>
    </div>
  </div>
</section>

<!-- ============ FAQ ============ -->
<section class="section" style="padding-top:clamp(24px,3.5vw,48px);" aria-label="Local SEO FAQ">
  <div class="wrap">
    <div class="head center" data-r>
      <p class="eyebrow">Clear answers</p>
      <h2 class="h2">Local SEO <em class="serif grad">questions.</em></h2>
    </div>
    <div class="faq" data-r>
      <?php foreach ($faq_items as $i => $faq): ?>
      <details name="faq"<?= $i === 0 ? ' open' : '' ?>>
        <summary><?= htmlspecialchars($faq['q']) ?></summary>
        <p><?= htmlspecialchars($faq['a']) ?></p>
      </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ CTA ============ -->
<section class="section" style="padding-top:clamp(24px,3.5vw,48px);" aria-label="CTA">
  <div class="wrap">
    <div class="card rim center-cta" data-r>
      <h2 style="font-size:clamp(1.8rem,3vw,2.5rem); font-weight:800; color:var(--text); margin-bottom:16px;">
        Want to rank #1 on Google Maps in your city?
      </h2>
      <p style="color:var(--muted); font-size:1.1rem; max-width:680px; margin:0 auto 28px; line-height:1.7;">
        Get a free Local SEO Grid audit. We will map your business against competitors across a 15km geographic radius to identify ranking blind spots.
      </p>
      <div style="display:flex; justify-content:center; gap:16px; flex-wrap:wrap;">
        <a href="./contact" data-goal="local" class="btn solid" style="border-radius:99px; padding:16px 32px;">Claim Free Local Audit →</a>
        <a href="./seo" class="btn" style="border-radius:99px; padding:16px 28px;">See Technical SEO</a>
      </div>
    </div>
  </div>
</section>


<!-- Related links (internal linking) -->
<section class="section" aria-label="Related pages" style="padding-top:0;padding-bottom:24px">
  <div class="wrap">
    <p style="font-size:0.95rem;color:var(--muted);border-top:1px solid var(--line);padding-top:20px;">Related: <a href="./seo">Technical SEO</a> &middot; <a href="./google-ads">Google Ads</a> &middot; <a href="./case-studies">Client work</a></p>
  </div>
</section>

<?php include 'footer.php'; ?>
