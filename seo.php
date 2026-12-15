<?php
$page_title = "Technical SEO Services India | PS Digitise Digital";
$page_meta = "Technical SEO, Google Ads management and GEO — ranking your business on Google, ChatGPT, Perplexity and Gemini. Retainers from ₹15,000/month.";
$canonical_url = "https://dm.psdigitise.com/seo";

$faq_items = [
    ['q' => 'How long does SEO take to show results?', 'a' => 'Technical and on-page fixes usually show measurable movement in 60–90 days. Competitive commercial keywords typically take three to six months, depending on your market, starting position and how much content and authority work is needed.'],
    ['q' => 'Do you guarantee first-page rankings?', 'a' => 'No. Nobody can honestly guarantee a Google position. We commit to the work — technical remediation, content, internal linking and monthly reporting — and we show you the leading indicators: indexing, impressions, query coverage and ranking movement.'],
    ['q' => 'What does SEO cost?', 'a' => 'SEO Starter is ₹15,000 per month with a 60-day minimum. SEO plus Google Ads is ₹35,000 per month plus your ad budget. Prices exclude GST, and the ad budget is paid directly to Google.'],
    ['q' => 'What do you need from us to start?', 'a' => 'Search Console and Analytics access, a short call about your customers and competitors, and one person who can approve content. Everything else is handled by our team.'],
];

include 'header.php';
?>

<!-- ============ HERO ============ -->
<section class="section section-hero" aria-label="SEO Hero">
  <div class="wrap">
    <div class="head center" data-r>
      <p class="eyebrow">Google Certified Partner · SEO &amp; AI Search</p>
      <h1 class="h2">Get Found on Google. <em class="serif grad">Get Recommended by AI.</em></h1>
      <p class="sub">Technical SEO, Google Ads management, Generative Engine Optimisation (GEO) — ranking your business on Google, ChatGPT, Perplexity and Gemini.</p>
      <div class="cta-row hero-cta">
        <a class="cta rim noglow live" href="./contact" data-goal="seo">Get Free SEO Audit
          <span class="arr"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
        </a>
        <a class="hero-secondary-link" href="#pricing">View pricing <span aria-hidden="true">→</span></a>
      </div>
    </div>

    <div class="numbers rim" data-r style="margin-top:40px;">
      <div class="num"><b>4.9★</b><span>Google rating</span><small>51 verified reviews</small></div>
      <div class="num"><b data-count="200" data-suffix="+">200+</b><span>Projects Delivered</span><small>India, UAE &amp; UK</small></div>
      <div class="num"><b>₹15,000</b><span>Retainers from</span><small>per month, no lock-in</small></div>
      <div class="num"><b>60–90d</b><span>First ranking improvements</span><small>visible within</small></div>
    </div>

    <div style="display:flex; flex-wrap:wrap; gap:10px; justify-content:center; margin-top:28px;" data-r>
      <?php foreach(['Google Certified','No lock-in','India · UAE · UK','0% Ad Spend Markup'] as $tag): ?>
      <span style="display:inline-flex; align-items:center; padding:6px 16px; border-radius:99px; border:1px solid var(--line-2); background:var(--surface); font-size:12px; font-weight:600; color:var(--muted);"><?= $tag ?></span>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ GEO 2026 BANNER ============ -->
<section class="section" style="padding-top:clamp(24px,3.5vw,48px); background:var(--surface-2);" aria-label="GEO 2026">
  <div class="wrap">
    <div class="card rim live" data-r style="--r:24px; padding:clamp(28px,4vw,44px);">
      <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:24px;">
        <div style="max-width:640px;">
          <p class="eyebrow" style="margin-bottom:12px;">New in 2026</p>
          <h2 style="font-size:clamp(1.5rem,2.5vw,2rem); font-weight:800; color:var(--text); margin-bottom:12px;">We rank you on Google <em class="serif grad">AND inside AI tools.</em></h2>
          <p style="color:var(--muted); font-size:1rem; line-height:1.7;">In 2026, high-value buyers search inside ChatGPT and Perplexity as often as Google. PS Digitise is one of few Indian agencies offering dedicated Generative Engine Optimisation — getting your brand cited inside AI answers, not just ranking on pages.</p>
          <div style="display:flex; flex-wrap:wrap; gap:8px; margin-top:16px;">
            <?php foreach(['Google Search','ChatGPT','Perplexity','Google AI Overviews','Gemini'] as $p): ?>
            <span style="padding:5px 14px; border-radius:99px; border:1px solid var(--line-2); background:var(--surface); font-size:12px; font-weight:600; color:var(--text);"><?= $p ?></span>
            <?php endforeach; ?>
          </div>
        </div>
        <div style="text-align:center; flex-shrink:0;">
          <div style="font-size:3rem; font-weight:900; color:var(--blue-2); line-height:1;">1 of few</div>
          <div style="font-size:0.85rem; color:var(--muted); margin-top:6px;">Indian agencies offering<br>dedicated GEO</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ 6 SERVICES ============ -->
<section class="section" style="padding-top:clamp(24px,3.5vw,48px)" aria-label="SEO Services">
  <div class="wrap">
    <div class="head" data-r>
      <p class="eyebrow">Full-stack digital marketing</p>
      <h2 class="h2">Full-stack digital marketing that <em class="serif grad">compounds over time.</em></h2>
      <p class="sub">Every service works together — SEO builds the foundation, Ads drive immediate traffic, GEO gets you into AI answers, and content connects it all.</p>
    </div>

    <div class="bento">
      <article class="card rim" data-r data-spot>
        <p class="n">01</p>
        <h3 class="card-title">Technical SEO</h3>
        <p class="card-desc">Full site audit, Core Web Vitals, schema markup, crawlability and structured data — built to Google's updated 2026 CWV standard. Technical fixes visible in 30–60 days.</p>
      </article>

      <article class="card rim" data-r data-spot style="--d:.08s">
        <p class="n">02</p>
        <h3 class="card-title">Google Ads Management</h3>
        <p class="card-desc">Search, Display and Performance Max by certified specialists. AI keyword and bid testing. You own the account — pay Google directly. <a href="./google-ads" style="color:var(--blue-2); font-weight:600;">See Google Ads →</a></p>
      </article>

      <article class="card rim" data-r data-spot>
        <p class="n">03</p>
        <h3 class="card-title">GEO — AI Search Ranking</h3>
        <p class="card-desc">Schema markup, entity signals and citation-ready content so your brand appears in ChatGPT, Perplexity and Google AI Overviews. <a href="./geo" style="color:var(--blue-2); font-weight:600;">See GEO →</a></p>
      </article>

      <article class="card rim" data-r data-spot style="--d:.08s">
        <p class="n">04</p>
        <h3 class="card-title">AI Content Strategy</h3>
        <p class="card-desc">Keyword research, topic clustering, blog posts and landing pages — produced at 5× speed using AI tools, reviewed by our strategists before publishing. Ranks + converts.</p>
      </article>

      <article class="card rim" data-r data-spot>
        <p class="n">05</p>
        <h3 class="card-title">Social Media Marketing</h3>
        <p class="card-desc">Content calendar, graphic design, copywriting and community management across Instagram, LinkedIn and Facebook. <a href="./social-media" style="color:var(--blue-2); font-weight:600;">See Social Media →</a></p>
      </article>

      <article class="card rim" data-r data-spot style="--d:.08s; border-color:var(--blue-2);">
        <p class="n" style="color:var(--blue-2);">06</p>
        <h3 class="card-title">Local SEO India</h3>
        <p class="card-desc">Google Business Profile, local citations, review management and geo-targeted content to dominate Trichy, Chennai, Bangalore and your target cities. <a href="./local-seo" style="color:var(--blue-2); font-weight:600;">See Local SEO →</a></p>
      </article>
    </div>
  </div>
</section>

<!-- ============ PRICING ============ -->
<section class="section" id="pricing" style="padding-top:clamp(24px,3.5vw,48px); background:var(--surface-2);" aria-label="SEO Pricing">
  <div class="wrap">
    <div class="head center" data-r>
      <p class="eyebrow">Transparent pricing</p>
      <h2 class="h2">What does digital marketing <em class="serif grad">cost in India?</em></h2>
      <p class="sub">No hidden fees. Google Ads budget is paid separately, directly to Google — not included in the fees below.</p>
    </div>

    <div class="plans">
      <article class="plan card rim" data-r data-spot>
        <h3>SEO Starter</h3>
        <div class="price"><b>₹15,000</b><span>/ month</span></div>
        <p class="d">Ideal for small businesses wanting consistent organic growth. 60-day minimum.</p>
        <ul>
          <li>Technical SEO audit &amp; fixes</li>
          <li>On-page optimisation (5 pages/month)</li>
          <li>Keyword tracking — 30 keywords</li>
          <li>2 blog posts per month</li>
          <li>Google Search Console management</li>
          <li>Monthly performance report</li>
        </ul>
        <a class="btn" href="./contact" data-goal="seo">Get Started →</a>
      </article>

      <article class="plan card rim feat live" data-r data-spot style="--d:.08s">
        <span class="badge">Most popular</span>
        <h3>SEO + Google Ads</h3>
        <div class="price"><b>₹35,000</b><span>/ month + ad budget</span></div>
        <p class="d">Management fee only. Google Ads budget paid directly to Google.</p>
        <ul>
          <li>Everything in SEO Starter</li>
          <li>Google Ads campaign management</li>
          <li>GEO — AI search optimisation</li>
          <li>4 blog posts per month</li>
          <li>Landing page CRO analysis</li>
          <li>Dedicated account manager</li>
          <li>Weekly WhatsApp updates</li>
          <li>Live performance dashboard</li>
        </ul>
        <a class="btn solid" href="./contact" data-goal="seo">Get Started →</a>
        <p style="font-size:12px; color:var(--muted); margin-top:10px; line-height:1.5;">Minimum ad spend recommended: ₹20,000/month (paid directly to Google).</p>
      </article>

      <article class="plan card rim" data-r data-spot style="--d:.16s">
        <h3>Full Growth Engine</h3>
        <div class="price"><b>₹75,000</b><span>/ month + ad budget</span></div>
        <p class="d">End-to-end digital marketing — SEO, Ads, GEO, content and social media.</p>
        <ul>
          <li>Everything in SEO + Google Ads</li>
          <li>Meta Ads management</li>
          <li>Social media marketing (3 platforms)</li>
          <li>AI content strategy &amp; production</li>
          <li>GEO — full AI search citation build</li>
          <li>Monthly strategy review call</li>
          <li>Priority support &amp; response</li>
        </ul>
        <a class="btn" href="./contact" data-goal="seo">Get Started →</a>
      </article>
    </div>
  </div>
</section>

<!-- ============ TIMELINE ============ -->
<section class="section" style="padding-top:clamp(24px,3.5vw,48px);" aria-label="SEO Roadmap">
  <div class="wrap">
    <div class="head center" data-r>
      <p class="eyebrow">Execution Timeline</p>
      <h2 class="h2">What to Expect in the <em class="serif grad">First 90 Days.</em></h2>
      <p class="sub">Clear milestones, weekly transparency, and measurable ranking movement.</p>
    </div>

    <div class="proof-grid">
      <div class="card rim" data-r style="--r:24px; padding:32px;">
        <div style="font-size:2rem; font-weight:900; color:var(--blue-2); margin-bottom:12px;">Month 01</div>
        <h3 style="font-size:1.25rem; font-weight:700; color:var(--text); margin-bottom:8px;">Foundational Remediation</h3>
        <p style="color:var(--muted); font-size:0.95rem; line-height:1.6;">Complete technical audit, 404 &amp; redirect chain cleanup, Core Web Vitals speed optimisation, Google Search Console indexing verification, and high-intent keyword mapping.</p>
      </div>

      <div class="card rim" data-r style="--r:24px; padding:32px; --d:.08s">
        <div style="font-size:2rem; font-weight:900; color:var(--good); margin-bottom:12px;">Month 02</div>
        <h3 style="font-size:1.25rem; font-weight:700; color:var(--text); margin-bottom:8px;">Topical Authority Velocity</h3>
        <p style="color:var(--muted); font-size:0.95rem; line-height:1.6;">Publishing high-EEAT commercial topic clusters, internal linking architecture, structured data injection, and initial backlink outreach. First page-two keywords break into top 10.</p>
      </div>

      <div class="card rim" data-r style="--r:24px; padding:32px; --d:.16s">
        <div style="font-size:2rem; font-weight:900; color:var(--amber); margin-bottom:12px;">Month 03+</div>
        <h3 style="font-size:1.25rem; font-weight:700; color:var(--text); margin-bottom:8px;">Compounding Inbound Leads</h3>
        <p style="color:var(--muted); font-size:0.95rem; line-height:1.6;">Commercial terms keep climbing as authority compounds. Search traffic starts converting into inbound inquiries, and AI search engines begin citing your domain. Timelines depend on competition and your starting position.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============ FAQ ============ -->
<section class="section" style="padding-top:clamp(24px,3.5vw,48px);" aria-label="SEO FAQ">
  <div class="wrap">
    <div class="head center" data-r>
      <p class="eyebrow">Clear answers</p>
      <h2 class="h2">SEO <em class="serif grad">questions.</em></h2>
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
      <h2 style="font-size:clamp(1.8rem,3vw,2.5rem); font-weight:800; color:var(--text); margin-bottom:16px;">Get your free SEO &amp; GEO audit today.</h2>
      <p style="color:var(--muted); font-size:1.1rem; max-width:680px; margin:0 auto 28px; line-height:1.7;">We'll analyse your website's technical SEO gaps, Google Ads budget waste, and AI search citation readiness — delivered in 48 hours.</p>
      <div style="display:flex; justify-content:center; gap:16px; flex-wrap:wrap;">
        <a href="./contact" data-goal="seo" class="btn solid" style="border-radius:99px; padding:16px 32px;">Claim Free SEO Audit →</a>
        <a href="./#pricing" class="btn" style="border-radius:99px; padding:16px 28px;">View Retainer Pricing</a>
      </div>
    </div>
  </div>
</section>


<!-- Related links (internal linking) -->
<section class="section" aria-label="Related pages" style="padding-top:0;padding-bottom:24px">
  <div class="wrap">
    <p style="font-size:0.95rem;color:var(--muted);border-top:1px solid var(--line);padding-top:20px;">Related: <a href="./local-seo">Local SEO</a> &middot; <a href="./geo">AI Search (GEO)</a> &middot; <a href="./0-percent-markup">0% Markup pricing</a></p>
  </div>
</section>

<?php include 'footer.php'; ?>
