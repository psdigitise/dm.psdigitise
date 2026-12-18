<?php
// Start the session only on pages with a form so public pages stay cacheable.
require_once __DIR__ . '/security.php';
csrf_token();
$page_title = "UI/UX Design & Brand Identity Services | PS Digitise Digital";
$page_meta = "UI/UX redesign for existing products plus logo, poster, social creative and brand guidelines. First concepts in 5 days. From ₹15,000.";
$canonical_url = "https://dm.psdigitise.com/brand-identity";

$faq_items = [
    ['q' => 'Can you redesign the UI/UX of my existing app or website?', 'a' => 'Yes — this is one of our core services. We audit your current product, identify friction points and deliver a redesigned Figma prototype with improved flows, hierarchy and conversion paths. You keep 100% of the source files.'],
    ['q' => 'What design deliverables do you provide beyond UI/UX?', 'a' => 'We cover the full visual identity layer: logo design, social media creatives, posters, brochures, pitch decks, email templates and ad banners — all consistent with your brand system.'],
    ['q' => 'How long does a UI/UX redesign take?', 'a' => 'First concept screens are delivered within 5 business days. A full product redesign (web or mobile) typically takes 2–4 weeks depending on the number of screens and revision rounds.'],
    ['q' => 'Do I need to provide my existing design files?', 'a' => 'Not necessarily. We can work from your live product directly. If you have existing Figma or Adobe files, sharing them speeds up the audit phase, but it is not a requirement.'],
    ['q' => 'What is included in a logo design project?', 'a' => 'You receive 3 concept directions, primary and secondary logo lockups, colour palette, typography pairing, and all final files in SVG, PNG and PDF formats — ready for print and digital use.'],
];

include 'header.php';
?>

<!-- ============ HERO ============ -->
<section class="section section-hero" aria-label="Brand Identity Hero">
  <div class="wrap">
    <div class="head center" data-r>
      <p class="eyebrow">UI/UX &amp; Brand Design</p>
      <h1 class="h2">Design solutions for your <em class="serif grad">existing product.</em></h1>
      <p class="sub">UI/UX redesign for apps and websites that already exist — plus logo, poster, social creatives and brand collateral. First concepts in 5 days.</p>
      <div class="cta-row hero-cta">
        <a class="cta rim noglow live" href="#consultation">Start Your Design Brief
          <span class="arr"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
        </a>
        <a class="hero-secondary-link" href="#deliverables">See what we deliver ↓</a>
      </div>
    </div>

    <div class="numbers rim" data-r style="margin-top:40px;">
      <div class="num"><b>5d</b><span>First concepts delivered</span><small>not five weeks</small></div>
      <div class="num"><b>100%</b><span>Figma file ownership</span><small>source files handed over</small></div>
      <div class="num"><b>8 yrs</b><span>Designing for growth</span><small>since 2018</small></div>
      <div class="num"><b>0</b><span>Handoff friction</span><small>same team designs &amp; builds</small></div>
    </div>
  </div>
</section>

<!-- ============ DELIVERABLES ============ -->
<section class="section" id="deliverables" style="padding-top:clamp(24px,3.5vw,48px)" aria-label="What We Deliver">
  <div class="wrap">
    <div class="head" data-r>
      <p class="eyebrow">What we deliver</p>
      <h2 class="h2">UI/UX redesign and brand design <em class="serif grad">under one roof.</em></h2>
      <p class="sub">Whether you need your existing product redesigned or a fresh visual identity, we handle both — with the same team, the same quality bar and zero handoff friction.</p>
    </div>

    <div class="bento">
      <article class="card rim" data-r data-spot>
        <p class="n">01</p>
        <h3 class="card-title">UI/UX Audit</h3>
        <p class="card-desc">We review your existing product screen by screen — identifying usability issues, broken flows, poor hierarchy and conversion blockers — and deliver a prioritised fix report.</p>
      </article>
      <article class="card rim" data-r data-spot style="--d:.08s">
        <p class="n">02</p>
        <h3 class="card-title">UI/UX Redesign</h3>
        <p class="card-desc">Full Figma redesign of your existing web app or mobile app — improved flows, cleaner hierarchy, responsive layouts and a clickable prototype ready for your dev team.</p>
      </article>
      <article class="card rim" data-r data-spot>
        <p class="n">03</p>
        <h3 class="card-title">Logo Design</h3>
        <p class="card-desc">3 concept directions, primary and secondary lockups, colour palette, typography pairing — all final files in SVG, PNG and PDF, ready for print and digital use.</p>
      </article>
      <article class="card rim" data-r data-spot style="--d:.08s">
        <p class="n">04</p>
        <h3 class="card-title">Posters &amp; Print</h3>
        <p class="card-desc">Event posters, product launch creatives, brochures, flyers and banners — designed to your brand and delivered print-ready at the correct resolution and bleed.</p>
      </article>
      <article class="card rim" data-r data-spot>
        <p class="n">05</p>
        <h3 class="card-title">Social Media Creatives</h3>
        <p class="card-desc">Branded post templates, story formats, ad banners and profile assets for Instagram, LinkedIn and Facebook — editable by your team without a designer.</p>
      </article>
      <article class="card rim" data-r data-spot style="--d:.08s; border-color:var(--blue-2);">
        <p class="n" style="color:var(--blue-2);">06</p>
        <h3 class="card-title">Brand Guidelines</h3>
        <p class="card-desc">A concise brand guidelines PDF covering logo usage, colour codes, typography rules and do/don't examples — so every team member and vendor stays on-brand.</p>
      </article>
    </div>
  </div>
</section>

<!-- ============ DESIGN PHILOSOPHY ============ -->
<section class="section" style="padding-top:clamp(24px,3.5vw,48px); background:var(--surface-2);" aria-label="Design Philosophy">
  <div class="wrap">
    <div class="head" data-r>
      <p class="eyebrow">Our design philosophy</p>
      <h2 class="h2">Four principles behind every <em class="serif grad">design we create.</em></h2>
      <p class="sub">We're not an art studio. Every design decision is informed by user psychology, conversion data and your business goals.</p>
    </div>
    <div class="bento">
      <article class="card rim" data-r data-spot>
        <p class="n">01</p>
        <h3 class="card-title">Conversion First</h3>
        <p class="card-desc">Every layout is organised around a primary conversion goal. Every element serves a purpose — nothing is decorative noise.</p>
      </article>
      <article class="card rim" data-r data-spot style="--d:.08s">
        <p class="n">02</p>
        <h3 class="card-title">Mobile First</h3>
        <p class="card-desc">Designed for the smallest screen first. If it works on mobile, it works everywhere — not the other way around.</p>
      </article>
      <article class="card rim" data-r data-spot>
        <p class="n">03</p>
        <h3 class="card-title">Clarity Over Cleverness</h3>
        <p class="card-desc">Users should never have to think. Clear hierarchy, obvious actions, predictable patterns — always. Clever design that confuses is bad design.</p>
      </article>
      <article class="card rim" data-r data-spot style="--d:.08s; border-color:var(--blue-2);">
        <p class="n" style="color:var(--blue-2);">04</p>
        <h3 class="card-title">System Thinking</h3>
        <p class="card-desc">We build component systems, not one-off pages. Scalable design that grows with your product and stays consistent across every touchpoint.</p>
      </article>
    </div>
    <div style="display:flex; flex-wrap:wrap; gap:10px; margin-top:32px;" data-r>
      <?php foreach(['Figma','Adobe Illustrator','Adobe Photoshop','Canva Pro','Lottie Animations','Maze / Hotjar','Framer Motion','Spline 3D'] as $tool): ?>
      <span style="display:inline-flex; align-items:center; padding:8px 18px; border-radius:99px; border:1px solid var(--line-2); background:var(--surface); font-size:13px; font-weight:600; color:var(--text);"><?= $tool ?></span>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ FAQ ============ -->
<section class="section" style="padding-top:clamp(24px,3.5vw,48px);" aria-label="Design FAQ">
  <div class="wrap">
    <div class="head center" data-r>
      <p class="eyebrow">Clear answers</p>
      <h2 class="h2">Design service <em class="serif grad">questions.</em></h2>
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

<!-- ============ CONSULTATION FORM ============ -->
<section class="section" id="consultation" style="padding-top:clamp(24px,3.5vw,48px);" aria-label="Design Consultation">
  <div class="wrap audit-grid">
    <div data-r>
      <p class="eyebrow">Start your project</p>
      <h2 class="h2">Ready to redesign your product or refresh your brand?</h2>
      <p class="sub">Tell us what you need. We'll review your existing product or brand and send a design proposal within 48 hours.</p>
      <ul class="checks" style="margin-top:28px;">
        <li>First concept directions in 5 business days</li>
        <li>100% Figma source file transfer on approval</li>
        <li>Structured revision rounds — no surprise change fees</li>
        <li>Direct collaboration with our senior designer</li>
      </ul>
    </div>

    <form class="form rim live" id="designForm" data-r style="--d:.1s" onsubmit="event.preventDefault(); submitAuditForm(this);">
      <?= csrf_field() ?>
      <input type="hidden" name="form_type" value="designConsultation">
      <input type="text" name="website_hp" style="display:none;" tabindex="-1" autocomplete="off">

      <h3>Get a design proposal</h3>
      <p class="s">Share your requirements - our senior designer will respond within 48 hours.</p>

      <div class="form-msg-box form-msg-error"></div>

      <div class="fields">
        <div class="f">
          <label for="f-name">Your name *</label>
          <input id="f-name" name="name" type="text" autocomplete="name" placeholder="Full name" required>
        </div>
        <div class="f">
          <label for="f-email">Work email *</label>
          <input id="f-email" name="email" type="email" autocomplete="email" placeholder="you@company.com" required>
        </div>
        <div class="f">
          <label for="f-phone">Phone number *</label>
          <input id="f-phone" name="phone" type="tel" autocomplete="tel" placeholder="+91 99524 76974" required>
        </div>
        <div class="f">
          <label for="f-company">Company / Product name</label>
          <input id="f-company" name="company" type="text" placeholder="Acme App">
        </div>
        <div class="f full">
          <label for="f-project-type">What do you need? *</label>
          <select id="f-project-type" name="service" required>
            <option value="UI/UX Redesign (Existing Web App)">UI/UX Redesign — Existing Web App</option>
            <option value="UI/UX Redesign (Existing Mobile App)">UI/UX Redesign — Existing Mobile App</option>
            <option value="Logo Design">Logo Design</option>
            <option value="Poster / Print Design">Poster / Print Design</option>
            <option value="Social Media Creatives">Social Media Creatives</option>
            <option value="Full Brand + UI/UX Package">Full Brand + UI/UX Package</option>
          </select>
        </div>
        <div class="f full">
          <label for="f-budget">Approximate budget</label>
          <select id="f-budget" name="budget">
            <option value="Not sure yet">Not sure yet — need a quote</option>
            <option value="Under ₹25,000">Under ₹25,000</option>
            <option value="₹25,000 – ₹75,000">₹25,000 – ₹75,000</option>
            <option value="₹75,000 – ₹1,50,000">₹75,000 – ₹1,50,000</option>
            <option value="₹1,50,000+">₹1,50,000+</option>
          </select>
        </div>
      </div>

      <?= recaptcha_widget() ?>
      <button class="btn chartreuse submit" type="submit">
        Request Design Proposal
        <span class="arr"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
      </button>

      <p class="note">Direct response within 48 hours · NDA protected</p>

      <div class="ok" id="formOk" role="status" hidden style="margin-top:20px;padding:18px;border-radius:12px;background:rgba(61,220,151,0.12);border:1px solid var(--good);color:var(--text);">
        <h4 style="color:var(--good);margin-bottom:6px;font-size:16px;">✓ Proposal Request Received!</h4>
        <p style="font-size:14px;color:var(--muted);line-height:1.5;">Thank you! Our design lead will review your requirements and contact you within 48 hours.</p>
      </div>
    </form>
  </div>
</section>


<!-- Related links (internal linking) -->
<section class="section" aria-label="Related pages" style="padding-top:0;padding-bottom:24px">
  <div class="wrap">
    <p style="font-size:0.95rem;color:var(--muted);border-top:1px solid var(--line);padding-top:20px;">Related: <a href="./web-design">Web Design</a> &middot; <a href="./0-percent-markup">0% Markup pricing</a> &middot; <a href="./case-studies">Client work</a></p>
  </div>
</section>

<?php include 'footer.php'; ?>
