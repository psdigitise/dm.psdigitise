<?php
$page_title = "Marketing Website Design & Redesign | PS Digitise Digital";
$page_meta = "Marketing website design, redesign and landing pages built to rank, load fast and convert. Starter sites from ₹50,000, delivered in 3–4 weeks.";
$canonical_url = "https://dm.psdigitise.com/web-design";

$faq_items = [
    ['q' => 'How much does a website cost?', 'a' => 'A Starter marketing website is ₹50,000, delivered in 3–4 weeks. Larger multi-page sites, CMS builds and redesigns are quoted after a short scoping call, because the price depends on page count, integrations and how much content needs migrating.'],
    ['q' => 'How long does a website take?', 'a' => 'Starter sites take 3–4 weeks once content and approvals are in place. Redesigns and larger builds usually take 4–8 weeks. The biggest delay is almost always waiting for content and sign-off, so we agree a content deadline upfront.'],
    ['q' => 'Will a redesign keep our Google rankings?', 'a' => 'That is the main technical risk in any redesign. We map every existing URL to its new destination, keep redirects in place, preserve titles and structured data, and monitor Search Console for 30 days after launch.'],
    ['q' => 'Do we own the website and code?', 'a' => 'Yes. You own the domain, the hosting account, the code and every design file. We do not hold your site hostage or charge a release fee.'],
    ['q' => 'Can you write the content?', 'a' => 'Yes. Copy structure and drafting can be added to any package. We can also work with your existing copy and tighten it for search and conversion.'],
];

include 'header.php';
?>

<!-- ============ HERO ============ -->
<section class="section section-hero" aria-label="Web Design Hero">
  <div class="wrap">
    <div class="head center" data-r>
      <p class="eyebrow">Marketing Websites · Redesign · CRO</p>
      <h1 class="h2">Websites built to convert, <em class="serif grad">not just exist.</em></h1>
      <p class="sub">New marketing websites, redesigns and landing pages for businesses that need the site to pull its weight — fast, mobile-first, SEO-ready and tracked before launch.</p>
      <div class="cta-row hero-cta">
        <a class="cta rim noglow live" href="./contact" data-goal="web">Get a free website audit
          <span class="arr"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
        </a>
        <a class="hero-secondary-link" href="#pricing">View pricing <span aria-hidden="true">→</span></a>
      </div>
    </div>

    <div class="numbers rim" data-r style="margin-top:40px;">
      <div class="num"><b>3–4 wk</b><span>Starter delivery</span><small>design to launch</small></div>
      <div class="num"><b>₹50,000</b><span>Starter price</span><small>fixed, in writing</small></div>
      <div class="num"><b>100%</b><span>Code &amp; asset ownership</span><small>no release fee</small></div>
      <div class="num"><b>48h</b><span>Audit response</span><small>not a week</small></div>
    </div>

    <div style="display:flex; flex-wrap:wrap; gap:10px; justify-content:center; margin-top:28px;" data-r>
      <?php foreach(['Mobile-first','Core Web Vitals','SEO-ready','GA4 + tracking','Fixed quote','India · UAE · UK'] as $tag): ?>
      <span style="display:inline-flex; align-items:center; padding:6px 16px; border-radius:99px; border:1px solid var(--line-2); background:var(--surface); font-size:12px; font-weight:600; color:var(--muted);"><?= $tag ?></span>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ QUICK ANSWER ============ -->
<section class="section" style="padding-top:clamp(24px,3.5vw,48px); background:var(--surface-2);" aria-label="Quick Answer">
  <div class="wrap">
    <div class="card rim" data-r style="--r:24px; padding:clamp(24px,4vw,40px);">
      <p class="eyebrow" style="margin-bottom:14px;">Quick answer</p>
      <p style="color:var(--text); font-size:1.05rem; line-height:1.75;">PS Digitise Digital designs and rebuilds marketing websites — new builds, redesigns, landing pages, e-commerce storefronts and CMS sites — for businesses that need the website to generate enquiries, not just look good. Starter websites are ₹50,000 and delivered in 3–4 weeks. Every build ships mobile-first, SEO-ready and tracked with GA4 before launch, and you own the code, hosting and design files.</p>
    </div>
  </div>
</section>

<!-- ============ WHAT WE BUILD ============ -->
<section class="section" style="padding-top:clamp(24px,3.5vw,48px)" aria-label="What We Build">
  <div class="wrap">
    <div class="head" data-r>
      <p class="eyebrow">What we build</p>
      <h2 class="h2">Marketing sites that <em class="serif grad">earn their place.</em></h2>
      <p class="sub">Six ways we rebuild the front door of your business — each scoped around one job: turn the right visitor into an enquiry.</p>
    </div>

    <div class="bento">
      <article class="card rim" data-r data-spot>
        <p class="n">01</p>
        <h3 class="card-title">New Marketing Websites</h3>
        <p class="card-desc">A single-offer or multi-page site built around one clear conversion goal — enquiry, call, WhatsApp or purchase. Structure, copy and design agreed before build.</p>
      </article>

      <article class="card rim" data-r data-spot style="--d:.08s">
        <p class="n">02</p>
        <h3 class="card-title">Website Redesigns</h3>
        <p class="card-desc">Keep what ranks, rebuild what does not. New information architecture, faster pages and a clearer path from landing to enquiry — without losing existing search visibility.</p>
      </article>

      <article class="card rim" data-r data-spot>
        <p class="n">03</p>
        <h3 class="card-title">Landing Pages &amp; CRO</h3>
        <p class="card-desc">Campaign-specific pages that match the ad, repeat one offer and ask for one action. Conversion events are wired before traffic is sent.</p>
      </article>

      <article class="card rim" data-r data-spot style="--d:.08s">
        <p class="n">04</p>
        <h3 class="card-title">E-Commerce Storefronts</h3>
        <p class="card-desc">Shopify or custom storefronts with clean product structure, fast checkout, payment integration and e-commerce tracking in GA4.</p>
      </article>

      <article class="card rim" data-r data-spot>
        <p class="n">05</p>
        <h3 class="card-title">CMS &amp; WordPress Builds</h3>
        <p class="card-desc">Edit your own pages without a developer. Structured templates and sensible fields so the site stays consistent as the team grows.</p>
      </article>

      <article class="card rim" data-r data-spot style="--d:.08s">
        <p class="n">06</p>
        <h3 class="card-title">Speed, Migration &amp; Tracking</h3>
        <p class="card-desc">Core Web Vitals fixes, a safe move from an old host and GA4 plus conversion tracking verified before launch. No blind spots after go-live.</p>
      </article>
    </div>
  </div>
</section>

<!-- ============ COMPARISON ============ -->
<section class="section" style="padding-top:clamp(24px,3.5vw,48px)" aria-label="Comparison">
  <div class="wrap">
    <div class="head" data-r>
      <p class="eyebrow">The honest comparison</p>
      <h2 class="h2">Template builder vs freelancer vs <em class="serif grad">a marketing team.</em></h2>
      <p class="sub">Most cheap websites are not cheap — they cost you the leads they fail to capture. Here is where the three options actually differ.</p>
    </div>

    <div class="proof-grid">
      <div class="card rim" data-r style="--r:24px; padding:32px; border-color:var(--bad);">
        <div style="font-size:1.2rem; font-weight:800; color:var(--bad); margin-bottom:12px;">Template builder</div>
        <ul class="checks" style="margin-top:14px; font-size:0.95rem;">
          <li style="color:var(--muted);">Fast to start, generic to look at</li>
          <li style="color:var(--muted);">Limited control over page speed</li>
          <li style="color:var(--muted);">Weak technical SEO options</li>
          <li style="color:var(--muted);">Monthly platform lock-in</li>
          <li style="color:var(--muted);">Conversion tracking often bolted on</li>
        </ul>
      </div>

      <div class="card rim" data-r style="--r:24px; padding:32px; --d:.08s;">
        <div style="font-size:1.2rem; font-weight:800; color:var(--muted); margin-bottom:12px;">Freelancer</div>
        <ul class="checks" style="margin-top:14px; font-size:0.95rem;">
          <li style="color:var(--muted);">Good value when scope is clear</li>
          <li style="color:var(--muted);">Single point of failure</li>
          <li style="color:var(--muted);">SEO and tracking often out of scope</li>
          <li style="color:var(--muted);">Handover quality varies</li>
          <li style="color:var(--muted);">Redesigns can lose rankings</li>
        </ul>
      </div>

      <div class="card rim live" data-r style="--r:24px; padding:32px; border-color:var(--good); --d:.16s;">
        <div style="font-size:1.2rem; font-weight:800; color:var(--good); margin-bottom:12px;">PS Digitise Digital</div>
        <ul class="checks" style="margin-top:14px; font-size:0.95rem;">
          <li style="color:var(--text); font-weight:600;">Built around one conversion goal</li>
          <li style="color:var(--text); font-weight:600;">SEO structure from the first wireframe</li>
          <li style="color:var(--text); font-weight:600;">Core Web Vitals treated as a requirement</li>
          <li style="color:var(--text); font-weight:600;">GA4 and events verified before launch</li>
          <li style="color:var(--text); font-weight:600;">Fixed quote, full ownership, no lock-in</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- ============ PROCESS ============ -->
<section class="section" style="padding-top:clamp(24px,3.5vw,48px); background:var(--surface-2);" aria-label="Process">
  <div class="wrap">
    <div class="head" data-r>
      <p class="eyebrow">How it works</p>
      <h2 class="h2">Five steps, <em class="serif grad">no mystery.</em></h2>
      <p class="sub">You always know what is happening, what we need from you and what happens next.</p>
    </div>

    <div class="grid-2">
      <div class="card rim" data-r style="--r:24px; padding:32px;">
        <div style="font-size:1.6rem; font-weight:900; color:var(--blue-2); margin-bottom:12px;">01</div>
        <h3 style="font-size:1.15rem; font-weight:700; color:var(--text); margin-bottom:8px;">Audit &amp; goal</h3>
        <p style="color:var(--muted); font-size:0.95rem; line-height:1.7;">We review your current site or competitors, agree the one action the site must produce, and list what to keep, cut and build.</p>
      </div>

      <div class="card rim" data-r style="--r:24px; padding:32px; --d:.06s">
        <div style="font-size:1.6rem; font-weight:900; color:var(--blue-2); margin-bottom:12px;">02</div>
        <h3 style="font-size:1.15rem; font-weight:700; color:var(--text); margin-bottom:8px;">Structure &amp; copy</h3>
        <p style="color:var(--muted); font-size:0.95rem; line-height:1.7;">Sitemap, page hierarchy and message hierarchy. You approve the outline before any design begins, so there are no surprises later.</p>
      </div>

      <div class="card rim" data-r style="--r:24px; padding:32px;">
        <div style="font-size:1.6rem; font-weight:900; color:var(--blue-2); margin-bottom:12px;">03</div>
        <h3 style="font-size:1.15rem; font-weight:700; color:var(--text); margin-bottom:8px;">Design</h3>
        <p style="color:var(--muted); font-size:0.95rem; line-height:1.7;">Mobile-first Figma concepts for the key templates, with two revision rounds included. You see the real design before build starts.</p>
      </div>

      <div class="card rim" data-r style="--r:24px; padding:32px; --d:.06s">
        <div style="font-size:1.6rem; font-weight:900; color:var(--blue-2); margin-bottom:12px;">04</div>
        <h3 style="font-size:1.15rem; font-weight:700; color:var(--text); margin-bottom:8px;">Build &amp; track</h3>
        <p style="color:var(--muted); font-size:0.95rem; line-height:1.7;">Responsive build, CMS setup, on-page SEO, speed work and tracking. A staging link goes live in week one so you can watch it come together.</p>
      </div>

      <div class="card rim" data-r style="--r:24px; padding:32px;">
        <div style="font-size:1.6rem; font-weight:900; color:var(--blue-2); margin-bottom:12px;">05</div>
        <h3 style="font-size:1.15rem; font-weight:700; color:var(--text); margin-bottom:8px;">Launch &amp; hand over</h3>
        <p style="color:var(--muted); font-size:0.95rem; line-height:1.7;">DNS, redirects, Search Console, GA4 events and a 30-day check-in. Then every asset, account and file is handed to you.</p>
      </div>

      <div class="card rim live" data-r style="--r:24px; padding:32px; --d:.06s; border-color:var(--good);">
        <div style="font-size:1.6rem; font-weight:900; color:var(--good); margin-bottom:12px;">06</div>
        <h3 style="font-size:1.15rem; font-weight:700; color:var(--text); margin-bottom:8px;">Optional: keep improving</h3>
        <p style="color:var(--muted); font-size:0.95rem; line-height:1.7;">If you want ongoing CRO, speed checks, landing pages and content, we can stay on a light monthly retainer. Optional, never forced.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============ PRICING ============ -->
<section class="section" id="pricing" style="padding-top:clamp(24px,3.5vw,48px);" aria-label="Pricing">
  <div class="wrap">
    <div class="head center" data-r>
      <p class="eyebrow">Transparent pricing</p>
      <h2 class="h2">Start simple. <em class="serif grad">Scale when it earns it.</em></h2>
      <p class="sub">Starter is fixed at ₹50,000. Larger builds are quoted after a short scoping call — no invented packages and no surprise invoices.</p>
    </div>

    <div class="plans">
      <article class="plan card rim feat live" data-r data-spot>
        <span class="badge">Most popular</span>
        <h3>Starter Website</h3>
        <div class="price"><b>₹50,000</b><span>/ one-time</span></div>
        <p class="d">A focused marketing site for a business that needs to start generating enquiries online.</p>
        <ul>
          <li>Up to 5 responsive pages</li>
          <li>Mobile-first design in Figma</li>
          <li>Contact &amp; WhatsApp enquiry form</li>
          <li>On-page SEO and metadata</li>
          <li>GA4 plus conversion tracking</li>
          <li>Delivered in 3–4 weeks</li>
          <li>30 days post-launch support</li>
        </ul>
        <a class="btn solid" href="./contact" data-goal="web">Start with Starter →</a>
      </article>

      <article class="plan card rim" data-r data-spot style="--d:.08s">
        <h3>Growth Website</h3>
        <div class="price"><b>Quoted</b><span>/ after scope</span></div>
        <p class="d">A multi-page site with a CMS, service pages and room to grow without a rebuild.</p>
        <ul>
          <li>6–15 pages with custom templates</li>
          <li>CMS or WordPress build</li>
          <li>Service and location page structure</li>
          <li>Core Web Vitals pass</li>
          <li>Full GA4 and conversion setup</li>
          <li>Copy structure support</li>
        </ul>
        <a class="btn" href="./contact" data-goal="web">Request a scope →</a>
      </article>

      <article class="plan card rim" data-r data-spot style="--d:.16s">
        <h3>Redesign &amp; Migration</h3>
        <div class="price"><b>Quoted</b><span>/ after scope</span></div>
        <p class="d">A rebuild of an existing site, done without handing your rankings to the competition.</p>
        <ul>
          <li>Full SEO-safe redirect map</li>
          <li>Content and media migration</li>
          <li>Redesign of key templates</li>
          <li>Speed and Core Web Vitals fixes</li>
          <li>Analytics and tracking continuity</li>
          <li>30-day post-launch monitoring</li>
        </ul>
        <a class="btn" href="./contact" data-goal="web">Plan my redesign →</a>
      </article>
    </div>
    <p style="text-align:center; color:var(--muted); font-size:0.9rem; margin-top:22px;">Prices exclude GST. Hosting, domain and paid plugins are billed at actual cost unless included in the written scope.</p>
  </div>
</section>

<!-- ============ FAQ ============ -->
<section class="section" style="padding-top:clamp(24px,3.5vw,48px); background:var(--surface-2);" aria-label="Web Design FAQ">
  <div class="wrap">
    <div class="head center" data-r>
      <p class="eyebrow">Clear answers</p>
      <h2 class="h2">Website <em class="serif grad">questions.</em></h2>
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
      <h2 style="font-size:clamp(1.8rem,3vw,2.5rem); font-weight:800; color:var(--text); margin-bottom:16px;">Is your website pulling its weight?</h2>
      <p style="color:var(--muted); font-size:1.1rem; max-width:680px; margin:0 auto 28px; line-height:1.7;">Get a free website audit covering speed, mobile experience, SEO structure, tracking and the biggest conversion gaps — sent within 48 hours.</p>
      <div style="display:flex; justify-content:center; gap:16px; flex-wrap:wrap;">
        <a href="./contact" data-goal="web" class="btn solid" style="border-radius:99px; padding:16px 32px;">Get my website audit →</a>
        <a href="#pricing" class="btn" style="border-radius:99px; padding:16px 28px;">View pricing</a>
      </div>
    </div>
  </div>
</section>


<!-- Related links (internal linking) -->
<section class="section" aria-label="Related pages" style="padding-top:0;padding-bottom:24px">
  <div class="wrap">
    <p style="font-size:0.95rem;color:var(--muted);border-top:1px solid var(--line);padding-top:20px;">Related: <a href="./seo">Technical SEO</a> &middot; <a href="./brand-identity">Brand Identity</a> &middot; <a href="./case-studies">Client work</a></p>
  </div>
</section>

<?php include 'footer.php'; ?>
