<?php
// Start the session only on pages with a form so public pages stay cacheable.
require_once __DIR__ . '/security.php';
csrf_token();
$page_title = "Social Media Marketing Agency India | PS Digitise Digital";
$page_meta = "We grew @trichyads to 120K Instagram followers before selling social media. Short-form video, content and community management for growing brands.";
$canonical_url = "https://dm.psdigitise.com/social-media";

$faq_items = [
    ['q' => 'Why does it matter that you run your own channel?', 'a' => 'Most agencies sell social media strategies they have never tested on a real audience. We built @trichyads to 120K Instagram followers, including 10 reels with over a million views each, and 5.37K YouTube subscribers ourselves — 1,203 posts and 262 videos. Every hook format, content structure and distribution tactic we recommend has been proven on our own audience before we apply it to yours.'],
    ['q' => 'Which platforms do you manage?', 'a' => 'Instagram, YouTube, LinkedIn and Facebook. We focus on the platforms that match your audience and business goals — we do not spread effort thin across every platform just to fill a report.'],
    ['q' => 'What is included in social media management?', 'a' => 'Content calendar, graphic design, copywriting, short-form video scripting and editing, caption writing, hashtag strategy, community management (comments and DMs) and monthly performance reporting.'],
    ['q' => 'Do you produce the videos or do we need to send footage?', 'a' => 'Both options work. We can script and produce content using your existing footage, or guide you on what to shoot with a simple brief. For clients who want fully produced content, we handle scripting, editing, captions, sound and thumbnail design.'],
    ['q' => 'How long before we see results?', 'a' => 'Engagement and reach improvements are typically visible within 30–60 days of consistent posting. Follower growth and lead generation from social take 90–120 days to compound meaningfully. We set realistic expectations from day one.'],
];

include 'header.php';
?>

<!-- ============ HERO ============ -->
<section class="section section-hero" aria-label="Social Media Hero">
  <div class="wrap">
    <div class="head center" data-r>
      <p class="eyebrow">Social Media · Short-Form Video · Community</p>
      <h1 class="h2">Turn attention into growth. <em class="serif grad">Turn followers into customers.</em></h1>
      <p class="sub">@trichyads — 120K Instagram followers, 10 reels with over a million views each, 5.37K YouTube subscribers, 1,203 posts, 262 videos. Built by our team. Every strategy we sell has been tested on our own audience first.</p>
      <div class="cta-row hero-cta">
        <a class="cta rim noglow live" href="#consultation">Build my social presence
          <span class="arr"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
        </a>
        <a class="hero-secondary-link" href="https://www.instagram.com/trichyads/" target="_blank" rel="noopener">See @trichyads ↗</a>
      </div>
    </div>

    <div class="numbers rim" data-r style="margin-top:40px;">
      <div class="num"><b>120K</b><span>Instagram followers</span><small>@trichyads</small></div>
      <div class="num"><b>5.37K</b><span>YouTube subscribers</span><small>262 videos published</small></div>
      <div class="num"><b>1,203</b><span>Posts published</span><small>our own channel</small></div>
      <div class="num"><b>10</b><span>Reels past 1M views</span><small>on @trichyads</small></div>
    </div>
  </div>
</section>

<!-- ============ TRICHYADS PROOF ============ -->
<section class="section" style="padding-top:clamp(24px,3.5vw,48px);" aria-label="Trichyads proof">
  <div class="wrap">
    <div class="rim" data-r style="--r:28px; padding:clamp(28px,4vw,48px); background:linear-gradient(180deg,var(--surface),var(--surface-2));">
      <div class="trichyads-grid">
        <div>
          <p class="eyebrow" style="margin-bottom:10px;">Why this matters to you</p>
          <h2 style="font-size:clamp(1.5rem,2.4vw,2.1rem); font-weight:700; line-height:1.2; margin-bottom:16px; color:var(--text);">
            Most agencies post. <br>We built the <em class="serif grad">audience.</em>
          </h2>
          <p style="color:var(--muted); font-size:1rem; line-height:1.7; margin-bottom:14px;">
            @trichyads is our live content lab — an active Instagram and YouTube channel we built from zero. We know what hooks stop the scroll, what editing pace holds attention past 3 seconds, and what content structures actually convert viewers into followers and followers into leads.
          </p>
          <p style="color:var(--muted); font-size:1rem; line-height:1.7; margin-bottom:24px;">
            We don't guess at your content strategy. We apply what we've already proven at scale on our own audience.
          </p>
          <div style="display:flex; gap:12px; flex-wrap:wrap;">
            <a href="https://www.instagram.com/trichyads/" target="_blank" rel="noopener" class="trichy-btn ig-btn">Instagram @trichyads ↗</a>
            <a href="https://www.youtube.com/@trichyads" target="_blank" rel="noopener" class="trichy-btn yt-btn">YouTube @trichyads ↗</a>
          </div>
        </div>
        <div style="display:grid; gap:16px;">
          <div style="background:var(--slot); border:1px solid var(--line-2); border-radius:20px; padding:28px; text-align:center;">
            <div style="font-size:3rem; font-weight:900; color:var(--blue-2); line-height:1;">120K</div>
            <div style="font-size:0.88rem; color:var(--muted); font-weight:700; margin-top:6px;">Instagram Followers</div>
          </div>
          <div class="grid-2">
            <div style="background:var(--slot); border:1px solid var(--line-2); border-radius:20px; padding:20px; text-align:center;">
              <div style="font-size:1.8rem; font-weight:900; color:var(--text); line-height:1;">5.37K</div>
              <div style="font-size:0.8rem; color:var(--muted); font-weight:700; margin-top:6px;">YouTube Subs</div>
            </div>
            <div style="background:var(--slot); border:1px solid var(--line-2); border-radius:20px; padding:20px; text-align:center;">
              <div style="font-size:1.8rem; font-weight:900; color:var(--text); line-height:1;">10</div>
              <div style="font-size:0.8rem; color:var(--muted); font-weight:700; margin-top:6px;">Million-View Reels</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ WHAT WE DELIVER ============ -->
<section class="section" style="padding-top:clamp(24px,3.5vw,48px);" aria-label="Social Deliverables">
  <div class="wrap">
    <div class="head" data-r>
      <p class="eyebrow">What we deliver</p>
      <h2 class="h2">A complete social media system — <em class="serif grad">not just posts.</em></h2>
      <p class="sub">Content without strategy is noise. We build the full system: strategy, content, distribution and conversion — so your social presence actually drives business.</p>
    </div>

    <div class="bento">
      <article class="card rim" data-r data-spot>
        <p class="n">01</p>
        <h3 class="card-title">Content Strategy &amp; Calendar</h3>
        <p class="card-desc">Monthly content calendar built around your business goals, audience behaviour and platform algorithms — not random posting. Every piece has a purpose.</p>
      </article>

      <article class="card rim" data-r data-spot style="--d:.08s">
        <p class="n">02</p>
        <h3 class="card-title">Short-Form Video</h3>
        <p class="card-desc">Script, hook, edit, captions, sound and pacing — optimised for Instagram Reels and YouTube Shorts. We know what holds attention past 3 seconds because we've tested it on 120K people.</p>
      </article>

      <article class="card rim" data-r data-spot>
        <p class="n">03</p>
        <h3 class="card-title">Graphic Design &amp; Copywriting</h3>
        <p class="card-desc">On-brand static posts, carousels and story templates — designed and written by our team. Consistent visual identity across every platform, every week.</p>
      </article>

      <article class="card rim" data-r data-spot style="--d:.08s">
        <p class="n">04</p>
        <h3 class="card-title">Community Management</h3>
        <p class="card-desc">Daily comment replies and DM management across all platforms. Audience trust is built in the comments section, not just the feed.</p>
      </article>

      <article class="card rim" data-r data-spot>
        <p class="n">05</p>
        <h3 class="card-title">LinkedIn Ghostwriting</h3>
        <p class="card-desc">Turn your founders into respected industry voices. We interview your team and craft authoritative B2B posts, frameworks and carousels that build professional credibility.</p>
      </article>

      <article class="card rim" data-r data-spot style="--d:.08s; border-color:var(--blue-2);">
        <p class="n" style="color:var(--blue-2);">06</p>
        <h3 class="card-title">Follower-to-Lead Conversion</h3>
        <p class="card-desc">Bio lead magnets, comment-to-DM automations and WhatsApp triggers that convert engaged viewers into qualified sales inquiries. Followers that don't convert are just vanity.</p>
      </article>
    </div>
  </div>
</section>

<!-- ============ FAQ ============ -->
<section class="section" style="padding-top:clamp(24px,3.5vw,48px);" aria-label="Social Media FAQ">
  <div class="wrap">
    <div class="head center" data-r>
      <p class="eyebrow">Clear answers</p>
      <h2 class="h2">Social media <em class="serif grad">questions.</em></h2>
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
<section class="section" id="consultation" style="padding-top:clamp(24px,3.5vw,48px);" aria-label="Social Media CTA">
  <div class="wrap audit-grid">
    <div data-r>
      <p class="eyebrow">Start your social presence</p>
      <h2 class="h2">Ready to build a social media presence that actually works?</h2>
      <p class="sub">Tell us about your brand and audience. We'll review your current social presence and send a content strategy proposal within 48 hours.</p>
      <ul class="checks" style="margin-top:28px;">
        <li>Strategy built on what we've proven at 120K scale</li>
        <li>Content calendar delivered before month starts</li>
        <li>No lock-in — month-to-month retainer</li>
        <li>Direct WhatsApp access to your content manager</li>
      </ul>
    </div>

    <form class="form rim live" id="socialForm" data-r style="--d:.1s" onsubmit="event.preventDefault(); submitAuditForm(this);">
      <?= csrf_field() ?>
      <input type="hidden" name="form_type" value="socialMediaConsultation">
      <input type="text" name="website_hp" style="display:none;" tabindex="-1" autocomplete="off">

      <h3>Get a social media proposal</h3>
      <p class="s">Share your details - we'll respond within 48 hours.</p>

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
          <label for="f-company">Brand / Company name</label>
          <input id="f-company" name="company" type="text" placeholder="Acme Brand">
        </div>
        <div class="f full">
          <label for="f-platforms">Which platforms? *</label>
          <select id="f-platforms" name="service" required>
            <option value="Instagram">Instagram</option>
            <option value="Instagram + YouTube">Instagram + YouTube</option>
            <option value="Instagram + LinkedIn">Instagram + LinkedIn</option>
            <option value="LinkedIn only">LinkedIn only</option>
            <option value="All platforms">All platforms (Instagram, YouTube, LinkedIn, Facebook)</option>
          </select>
        </div>
        <div class="f full">
          <label for="f-goal">Primary goal *</label>
          <select id="f-goal" name="goal" required>
            <option value="Grow followers and brand awareness">Grow followers and brand awareness</option>
            <option value="Generate leads from social">Generate leads from social</option>
            <option value="Short-form video content">Short-form video content (Reels / Shorts)</option>
            <option value="LinkedIn personal brand">LinkedIn personal brand for founder</option>
            <option value="Full social media management">Full social media management</option>
          </select>
        </div>
      </div>

      <?= recaptcha_widget() ?>
      <button class="btn chartreuse submit" type="submit">
        Request Social Media Proposal
        <span class="arr"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
      </button>

      <p class="note">Response within 48 hours · No obligation</p>

      <div class="ok" id="formOk" role="status" hidden style="margin-top:20px;padding:18px;border-radius:12px;background:rgba(61,220,151,0.12);border:1px solid var(--good);color:var(--text);">
        <h4 style="color:var(--good);margin-bottom:6px;font-size:16px;">✓ Proposal Request Received!</h4>
        <p style="font-size:14px;color:var(--muted);line-height:1.5;">Thank you! Our social media team will review your brand and contact you within 48 hours.</p>
      </div>
    </form>
  </div>
</section>


<!-- Related links (internal linking) -->
<section class="section" aria-label="Related pages" style="padding-top:0;padding-bottom:24px">
  <div class="wrap">
    <p style="font-size:0.95rem;color:var(--muted);border-top:1px solid var(--line);padding-top:20px;">Related: <a href="./content-creation">Content Creation</a> &middot; <a href="./google-ads">Google Ads</a> &middot; <a href="./case-studies">Client work</a></p>
  </div>
</section>

<?php include 'footer.php'; ?>
