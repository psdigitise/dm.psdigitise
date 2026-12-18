<?php
// Start the session only on pages with a form so public pages stay cacheable.
require_once __DIR__ . '/security.php';
csrf_token();
$page_title = "Contact PS Digitise Digital | Free Growth Audit";
$page_meta = "Tell us your goal and get a free growth audit within 48 hours. SEO, Google Ads, social media or a full growth plan — no pressure, no jargon.";
$canonical_url = "https://dm.psdigitise.com/contact";

include 'header.php';
?>

<section class="section section-hero" style="padding-bottom:48px;" aria-label="Contact Section">
  <div class="wrap audit-grid">
    <div data-r>
      <p class="eyebrow">Direct Connection</p>
      <h1 class="h2">Talk to a senior <em class="serif grad">growth strategist.</em></h1>
      <p class="sub">Whether you have questions about existing ad spend, want an organic search audit, or need a roadmap for Generative Engine Optimization (GEO), we're ready to help.</p>

      <div style="margin-top:36px; display:flex; flex-direction:column; gap:20px;">
        <div>
          <div style="font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:0.12em; color:var(--faint);">Direct Phone &amp; WhatsApp</div>
          <a href="tel:+919952476974" style="font-size:1.25rem; font-weight:800; color:var(--blue-2); text-decoration:none;">+91 99524 76974</a>
        </div>

        <div>
          <div style="font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:0.12em; color:var(--faint);">Email Address</div>
          <a href="mailto:digitalmarketing@psdigitise.com" style="font-size:1.1rem; font-weight:600; color:var(--text); text-decoration:none;">digitalmarketing@psdigitise.com</a>
        </div>

        <div>
          <div style="font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:0.12em; color:var(--faint);">Operational Headquarters</div>
          <p style="font-size:0.95rem; color:var(--muted); line-height:1.5; margin-top:4px;">
            PS Digitise LLP · Tiruchirappalli, Tamil Nadu, India<br>
            Operations in the UAE · Serving clients across India, UAE &amp; UK
          </p>
        </div>

        <div style="margin-top:10px;">
          <a class="wa" href="<?= htmlspecialchars($wa_href) ?>" target="_blank" rel="noopener" style="display:inline-flex; align-items:center; gap:8px; padding:12px 24px; border-radius:99px; background:#25D366; color:#040405; font-weight:700; text-decoration:none;">
            Chat on WhatsApp Growth Desk ↗
          </a>
        </div>
      </div>
    </div>

    <!-- Contact Form with Rim -->
    <form class="form rim live" id="auditForm" data-r style="--d:.1s" novalidate>
      <?= csrf_field() ?>
      <input type="hidden" name="form_type" value="contactPageInquiry">
      <input type="text" name="website_hp" style="display:none" tabindex="-1" autocomplete="off" aria-hidden="true">
      <h2>Direct Inquiry</h2>
      <p class="s">Fill out your details below — our senior growth director will review your domain.</p>
      <div class="form-msg-box form-msg-error" role="alert"></div>
      <div class="fields">
        <div class="f"><label for="f-name">Full name *</label><input id="f-name" name="name" type="text" autocomplete="name" placeholder="Your name" maxlength="100" required><small class="field-err" data-for="name" role="alert"></small></div>
        <div class="f"><label for="f-email">Email address *</label><input id="f-email" name="email" type="email" autocomplete="email" placeholder="you@company.com" maxlength="150" required><small class="field-err" data-for="email" role="alert"></small></div>
        <div class="f"><label for="f-phone">Phone number *</label><input id="f-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="+91 98765 43210" maxlength="25" required><small class="field-err" data-for="phone" role="alert"></small></div>
        <div class="f"><label for="f-site">Website URL <span style="font-weight:500;color:var(--faint);">(optional)</span></label><input id="f-site" name="website_url" type="text" inputmode="url" autocomplete="url" placeholder="https://yourwebsite.com (if you have one)" maxlength="255"><small class="field-err" data-for="website_url" role="alert"></small></div>
        <div class="f full"><label for="f-goal">Where should we start? *</label>
          <select id="f-goal" name="service" required>
            <option value="Full growth audit">Full growth audit (recommended)</option>
            <option value="Brand Identity">Brand identity</option>
            <option value="Marketing Website">Website / web design</option>
            <option value="Technical SEO">Technical SEO</option>
            <option value="Local SEO &amp; Google Maps">Local SEO &amp; Google Maps</option>
            <option value="Generative Engine Optimization (GEO)">AI search (GEO)</option>
            <option value="Google Ads (0% Markup)">Google Ads (0% markup)</option>
            <option value="Meta Ads">Meta Ads</option>
            <option value="Content Creation">Content creation</option>
            <option value="Social Media &amp; Content Systems">Social media</option>
            <option value="Not sure yet">Not sure yet</option>
          </select><small class="field-err" data-for="service" role="alert"></small></div>
        <div class="f full"><label for="f-budget">Monthly marketing budget</label>
          <select id="f-budget" name="budget">
            <option value="" selected>Select a range</option>
            <option>₹15,000 – ₹35,000 / month</option>
            <option>₹35,000 – ₹75,000 / month</option>
            <option>₹75,000+ / month</option>
            <option>One-time project</option>
            <option>Not sure yet</option>
          </select></div>
        <div class="f full"><label for="f-message">Message <span style="font-weight:500;color:var(--faint);">(optional)</span></label><textarea id="f-message" name="message" rows="4" maxlength="2000" placeholder="Tell us a little about your business and goals"></textarea><small class="field-err" data-for="message" role="alert"></small></div>
      </div>
      <?= recaptcha_widget() ?>
      <button class="btn chartreuse submit" type="submit">Submit Growth Inquiry
        <span class="arr"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
      </button>
      <p class="note">Direct response within 48 hours</p>
      <div class="ok" id="formOk" role="status" hidden>
        <h4><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> Inquiry Received!</h4>
        <p id="formOkMsg">Thank you! Your inquiry has been routed to our senior team. We will connect with you via WhatsApp and email.</p>
        <div class="ok-actions">
          <a class="ok-wa" id="okWaBtn" href="<?= htmlspecialchars($wa_href) ?>" target="_blank" rel="noopener">
            <span>Open WhatsApp Chat Directly</span>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </a>
        </div>
      </div>
    </form>
  </div>
</section>

<section class="section" aria-label="What happens after you submit">
  <div class="wrap">
    <div class="head center" data-r>
      <p class="eyebrow">What happens next</p>
      <h2 class="h2">Three steps, <em class="serif grad">no pressure.</em></h2>
      <p class="sub">You will not get a generic proposal. Before we reply, we look at what is already working, what is leaking traffic or spend, and which channel deserves the next rupee.</p>
    </div>

    <div class="bento">
      <article class="card rim" data-r data-spot>
        <p class="n">01</p>
        <h3 class="card-title">We look before we talk</h3>
        <p class="card-desc">Within 48 hours we review your domain, ads account or content, so the first conversation is about your numbers rather than a template.</p>
      </article>
      <article class="card rim" data-r data-spot>
        <p class="n">02</p>
        <h3 class="card-title">A senior strategist, not a sales rep</h3>
        <p class="card-desc">One 30-minute call with the person who would run the work. You get findings and trade-offs, not a slide deck.</p>
      </article>
      <article class="card rim" data-r data-spot>
        <p class="n">03</p>
        <h3 class="card-title">A roadmap you can keep</h3>
        <p class="card-desc">Priority fixes, realistic timelines and honest expectations. It is yours whether you work with us or not.</p>
      </article>
    </div>

    <p class="sub" style="max-width:680px;margin:28px auto 0;text-align:center;">No lock-in, no junior account manager, no discovery-call theatre. If we are not the right fit, we will say so and point you to someone who is.</p>
  </div>
</section>

<?php include 'footer.php'; ?>
