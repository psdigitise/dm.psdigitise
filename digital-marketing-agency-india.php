<?php
// Start the session only on pages with a form so public pages stay cacheable.
require_once __DIR__ . '/security.php';
csrf_token();
$page_title = "Digital Marketing Agency India | SEO, Google Ads & GEO | PS Digitise";
$page_meta  = "PS Digitise is a Google-certified digital marketing agency in India. SEO rankings in 30–60 days, 0% markup Google Ads, and GEO — so your brand gets cited on ChatGPT,Claude, Perplexity & Gemini.";
$body_class = "dma-page";
$page_robots = 'noindex,follow'; // Paid-only Google Ads landing page: kept out of the organic index to avoid competing with the homepage for "digital marketing agency India".
$faq_items  = [
    ['q' => 'What is GEO (Generative Engine Optimisation) and why is it essential?', 'a' => 'GEO prepares your brand to be recommended inside AI search models like ChatGPT, Claude, Perplexity AI, Google AI Overviews and Gemini. Rather than clicking traditional links, buyers now ask AI for top recommendations. GEO ensures your business is cited in those direct answers.'],
    ['q' => 'Do you charge any markup on Google Ads spend?', 'a' => 'No. You pay your advertising budget directly to Google Ads using your own company credit card or billing profile. PS Digitise charges a flat, transparent monthly management fee with 0% markup on ad spend.'],
    ['q' => 'Is there a long-term contract or lock-in period?', 'a' => 'No. We operate on month-to-month retainers. We earn your partnership through tangible results, not restrictive contracts. You can pause or adjust your campaign tier with a 15-day notice.'],
    ['q' => 'What is included in the free 48-hour strategy audit?', 'a' => 'Our team performs a Core Web Vitals diagnostic, competitor keyword gap audit, technical crawl audit, Google Ads Quality Score check and a GEO AI visibility report. You receive a personalised PDF roadmap within 48 hours.'],
    ['q' => 'Which geographical regions do you service?', 'a' => 'We deliver digital marketing campaigns for local businesses India, as well as national campaigns across India, the United Arab Emirates (Dubai / Abu Dhabi) and the United Kingdom.'],
    ['q' => 'How is content created for our website and blogs?', 'a' => 'We combine advanced AI content research tools with experienced human subject-matter copywriters to ensure high EEAT standards that meet Google’s quality guidelines and earn AI citations.'],
];

include 'header.php';
?>

<section class="wrap hero" aria-label="Introduction">
  <div class="hero-copy">
    <p class="pill rim noglow" data-in style="--d:.05s">Google Certified Partner · India</p>
    <h1>
      <span class="ln1" data-in style="--d:.15s">Your customers</span>
      <span class="ln1" data-in style="--d:.25s">now ask AI.</span>
      <span class="ln2" data-in style="--d:.45s">Be the <em class="serif grad">answer.</em></span>
    </h1>
    <p class="lede" data-in style="--d:.65s">SEO, Google Ads and GEO — one system that puts your brand on page one of Google and inside ChatGPT, Claude, Perplexity and Gemini.</p>
    <div class="cta-row" data-in style="--d:.85s">
      <a class="cta rim noglow live" id="heroCta" href="https://wa.me/919952476974?text=Hi%20PS%20Digitise%2C%20I%27d%20like%20a%20free%20SEO%20%26%20GEO%20audit%20for%20my%20website." target="_blank" rel="noopener">Get your free audit
        <span class="arr"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
      </a>
    </div>
  </div>

  <div class="tilt" id="tilt" data-in style="--d:.5s">
    <div class="frame rim live" id="demo" data-state="idle" aria-live="polite">
      <form class="slot rim s1" id="checkForm" novalidate>
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"/><path d="M19 16l.8 2.2L22 19l-2.2.8L19 22l-.8-2.2L16 19l2.2-.8z"/></svg>
        <label class="sr" for="siteUrl">Your website URL</label>
        <input id="siteUrl" type="text" inputmode="url" autocomplete="url" autocapitalize="off" spellcheck="false" placeholder="Enter your website URL">
        <button class="go" type="submit" aria-label="Check my website"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
      </form>

      <div class="slot rim s2">
        <div class="pane p-idle">
          <p class="lab">Live SEO check</p>
          <div class="mid">
            <p class="idle-h">Paste your website. <em class="serif grad">See where you stand.</em></p>
            <p class="idle-s">Free · about 20 seconds · real Google Lighthouse data</p>
            <div class="chips"><span>SEO score</span><span>Speed</span><span>Best practices</span></div>
          </div>
        </div>

        <div class="pane p-load">
          <p class="lab">Fetching details <span id="loadHost"></span></p>
          <ul class="steps" id="steps">
            <li>Connecting to your site</li>
            <li>Reading title, meta tags &amp; headings</li>
            <li>Checking mobile speed &amp; Core Web Vitals</li>
            <li>Testing crawlability &amp; indexing</li>
            <li>Calculating your SEO score</li>
          </ul>
          <div class="bar"><i id="bar"></i></div>
        </div>

        <div class="pane p-res">
          <p class="lab">SEO status <span id="resHost"></span></p>
          <div class="score-row">
            <div class="ring"><svg viewBox="0 0 112 112" aria-hidden="true"><circle class="tr" cx="56" cy="56" r="48"/><circle class="pg" id="ringPg" cx="56" cy="56" r="48"/></svg><b id="scoreNum">0</b></div>
            <p class="verdict"><b id="verdictH"></b><span id="verdictT"></span></p>
          </div>
          <div class="minis">
            <div class="mini"><b id="mV1">–</b><span id="mL1">Performance</span></div>
            <div class="mini"><b id="mV2">–</b><span id="mL2">Accessibility</span></div>
            <div class="mini"><b id="mV3">–</b><span id="mL3">Best practices</span></div>
          </div>
          <ul class="issues" id="issues"></ul>
        </div>

        <div class="pane p-err">
          <p class="lab">Couldn’t check that</p>
          <p class="msg" id="errMsg"></p>
        </div>
      </div>

      <div class="slot rim s3">
        <p id="s3Text"><b>Prefer to talk first?</b>Free audit on WhatsApp</p>
        <a class="wa" id="waBtn" href="https://wa.me/919952476974" target="_blank" rel="noopener">Free audit
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
      </div>
    </div>
    <p class="cap" id="capText">Live SEO check · powered by real page data</p>
  </div>

  <a class="cue" href="#story" data-in style="--d:1.2s"><i></i>Scroll</a>
</section>

<!-- ============ STORY — scroll-pinned chapters ============ -->
<section class="story" id="story" aria-label="The story">
  <div class="pin">
    <div class="wrap story-grid">
      <div class="chaps">
        <article class="chap is-active" data-i="0">
          <p class="chap-no"><b>01</b> / 04 &nbsp;·&nbsp; THE SHIFT</p>
          <h2>Buyers stopped clicking. <em class="serif grad">They started asking.</em></h2>
          <p class="t">Over 40% of high-intent buyers now use AI search tools like ChatGPT, Claude, Perplexity and Gemini instead of clicking through links.</p>
        </article>
        <article class="chap" data-i="1">
          <p class="chap-no"><b>02</b> / 04 &nbsp;·&nbsp; THE GAP</p>
          <h2>Ranking alone won’t get you <em class="serif grad">named.</em></h2>
          <p class="t">AI engines recommend the brands they recognise. That takes a clear brand entity, structured schema and real citations — not just keywords.</p>
        </article>
        <article class="chap" data-i="2">
          <p class="chap-no"><b>03</b> / 04 &nbsp;·&nbsp; THE ENGINE</p>
          <h2>Three channels. <em class="serif grad">One engine.</em></h2>
          <p class="t">Technical SEO, high-ROI Google Ads and GEO, built to work together — and you own every ad account, with zero lock-in.</p>
        </article>
        <article class="chap" data-i="3">
          <p class="chap-no"><b>04</b> / 04 &nbsp;·&nbsp; THE RESULT</p>
          <h2>Found, clicked <em class="serif grad">and cited.</em></h2>
          <p class="t">First SEO gains arrive in 30–60 days. Clients see organic traffic growth of 6× within six months.</p>
        </article>
      </div>

      <div class="vis">
        <div class="statcard rim live">
          <div class="stat is-active" data-i="0"><b>40%+</b><span>of high-intent buyers ask AI instead of clicking links</span></div>
          <div class="stat" data-i="1"><b>GEO</b><span>Generative Engine Optimisation — be cited in AI answers</span></div>
          <div class="stat" data-i="2"><b>0%</b><span>markup on your Google Ads spend, ever</span></div>
          <div class="stat" data-i="3"><b>6×</b><span>organic traffic growth within 6 months</span></div>
        </div>
        <div class="ticks" aria-hidden="true"><i class="tick on"></i><i class="tick"></i><i class="tick"></i><i class="tick"></i></div>
      </div>
    </div>
  </div>
</section>

<!-- ============ NUMBERS ============ -->
<section class="section" id="results" aria-label="Results">
  <div class="wrap">
    <div class="numbers rim" data-r>
      <div class="num"><b data-count="6" data-suffix="×">6×</b><span>Organic traffic growth</span><small>within 6 months</small></div>
      <div class="num"><b data-count="340" data-suffix="%">340%</b><span>Average Google Ads ROI</span><small>across active clients</small></div>
      <div class="num"><b data-count="31" data-suffix="+">31+</b><span>Page 1 keywords ranked</span><small>per account average</small></div>
      <div class="num"><b data-count="4.9" data-dec="1" data-suffix="★">4.9★</b><span>Verified client rating</span><small>Google Partner verified</small></div>
    </div>
  </div>
</section>

<!-- ============ GEO ============ -->
<section class="section" aria-label="GEO">
  <div class="wrap">
    <div class="head" data-r>
      <p class="eyebrow">The 2026 marketing shift</p>
      <h2 class="h2">Traditional SEO isn’t enough. Meet <em class="serif grad">GEO.</em></h2>
      <p class="sub">We optimise your brand entity, schema graphs and media coverage so AI models cite your products and services when prospective clients ask for recommendations.</p>
    </div>
    <div class="geo-grid">
      <article class="card rim" data-r data-spot style="--a:40deg">
        <p class="n">A</p>
        <h3>Entity &amp; brand knowledge graph setup</h3>
        <p>We establish your brand as a recognised entity across Wikipedia, Wikidata and industry citation databases.</p>
      </article>
      <article class="card rim" data-r data-spot style="--d:.1s;--a:220deg">
        <p class="n">B</p>
        <h3>AI citation &amp; recommendation prompts</h3>
        <p>We structure your content so AI engines reference your business when users search “best digital marketing agency in India”.</p>
      </article>
    </div>
    <div class="marquee" aria-hidden="true" data-r>
      <div class="track">
        <span>Google Search</span><span>ChatGPT</span><span>Claude</span><span>Perplexity</span><span>Google Gemini</span>
        <span>Google Search</span><span>ChatGPT</span><span>Claude</span><span>Perplexity</span><span>Google Gemini</span>
      </div>
    </div>
  </div>
</section>

<!-- ============ SERVICES ============ -->
<section class="section" id="services" aria-label="Services">
  <div class="wrap">
    <div class="head" data-r>
      <p class="eyebrow">360° growth services</p>
      <h2 class="h2">The complete engine, <em class="serif grad">every channel.</em></h2>
      <p class="sub">Every channel is optimised to work together for maximum revenue and client acquisition.</p>
    </div>
    <div class="bento">
      <article class="card rim" data-r data-spot><p class="n">01</p><h3>Technical SEO &amp; on-page</h3><p>Fix Core Web Vitals, site speed, JavaScript rendering, internal linking and advanced schema markup for top organic Google rankings.</p><div class="tag"><span>30–60 day keyword gains</span></div></article>
      <article class="card rim" data-r data-spot style="--d:.08s"><p class="n">02</p><h3>Google Ads (PPC)</h3><p>High-intent search ads, Performance Max and negative keyword filtering. Direct billing, 0% agency markup.</p><div class="tag"><span>Instant lead generation</span></div></article>
      <article class="card rim" data-r data-spot><p class="n">03</p><h3>GEO — AI search ranking</h3><p>Citation engineering, knowledge graph creation and prompt optimisation so ChatGPT, Claude, Perplexity and Gemini recommend you.</p><div class="tag"><span>The 2026 differentiator</span></div></article>
      <article class="card rim" data-r data-spot style="--d:.08s"><p class="n">04</p><h3>High-EEAT AI content</h3><p>In-depth articles, landing page copywriting and topic clusters — created with AI speed and polished by senior human strategists.</p><div class="tag"><span>High-authority content</span></div></article>
      <article class="card rim" data-r data-spot><p class="n">05</p><h3>Social media marketing</h3><p>Brand awareness and lead generation across LinkedIn, Instagram and Meta Ads, targeted for local and international markets.</p><div class="tag"><span>Brand engagement</span></div></article>
      <article class="card rim" data-r data-spot style="--d:.08s"><p class="n">06</p><h3>Local SEO
      </h3><p>Google Business Profile ranking, local citation building and review management to dominate in your local search.</p><div class="tag"><span>Local map pack dominance</span></div></article>
    </div>
  </div>
</section>

<!-- ============ PRICING ============ -->
<section class="section" id="pricing" aria-label="Pricing">
  <div class="wrap">
    <div class="head center" data-r>
      <p class="eyebrow">Clear pricing</p>
      <h2 class="h2">Monthly retainers. <em class="serif grad">No surprises.</em></h2>
      <p class="sub">Zero hidden fees. Zero ad spend markup. Cancel or switch plans anytime.</p>
    </div>
    <div class="plans">
      <article class="plan card rim" data-r data-spot>
        <h3>SEO Starter</h3>
        <div class="price"><b>₹15,000</b><span>/ month</span></div>
        <p class="d">Ideal for organic keyword visibility and technical SEO audit resolution.</p>
        <ul>
          <li>Technical SEO audit &amp; monthly fixes</li>
          <li>On-page SEO (up to 5 pages)</li>
          <li>Keyword tracking — 30 target keywords</li>
          <li>2 high-EEAT blog posts per month</li>
          <li>Google Search Console management</li>
        </ul>
        <a class="btn" href="#audit">Select Starter plan</a>
      </article>
      <article class="plan card rim feat live" data-r data-spot style="--d:.08s">
        <span class="badge">Most popular</span>
        <h3>SEO + Google Ads Growth</h3>
        <div class="price"><b>₹35,000</b><span>/ month</span></div>
        <p class="d">For businesses that need rapid leads alongside long-term organic growth.</p>
        <ul>
          <li><strong>Everything in SEO Starter</strong></li>
          <li>Google Ads PPC campaign setup &amp; management</li>
          <li>GEO — basic AI search recommendation setup</li>
          <li>4 high-EEAT articles per month</li>
          <li>Landing page conversion rate optimisation</li>
          <li>Dedicated account manager &amp; bi-weekly calls</li>
        </ul>
        <a class="btn solid" href="#audit">Launch Growth campaign</a>
      </article>
      <article class="plan card rim" data-r data-spot style="--d:.16s">
        <h3>Full Expansion</h3>
        <div class="price"><b>₹75,000</b><span>/ month</span></div>
        <p class="d">Complete market dominance across India, UAE and international regions.</p>
        <ul>
          <li><strong>Everything in Growth package</strong></li>
          <li>Social media management (3 channels)</li>
          <li>8 blog posts + 20 custom graphics / month</li>
          <li>Full GEO engine (ChatGPT,Claude, Perplexity, Gemini)</li>
          <li>International geo-targeting (UAE / UK)</li>
        </ul>
        <a class="btn" href="#audit">Request custom strategy</a>
      </article>
    </div>
  </div>
</section>

<!-- ============ COMPARISON ============ -->
<section class="section" aria-label="Comparison">
  <div class="wrap">
    <div class="head" data-r>
      <p class="eyebrow">The difference</p>
      <h2 class="h2">Why PS Digitise <em class="serif grad">outperforms.</em></h2>
      <p class="sub">See how our campaign execution compares to typical agencies and freelancers.</p>
    </div>
    <div class="tbl-wrap rim" data-r>
      <div class="tbl-scroll">
        <table>
          <thead><tr><th scope="col">Evaluation criteria</th><th scope="col">Typical agency</th><th scope="col">Freelancers</th><th scope="col" class="ps"><span>PS Digitise</span></th></tr></thead>
          <tbody>
            <tr><td>Google certification</td><td data-label="Typical agency">Rare / outdated</td><td data-label="Freelancers">Unverified</td><td class="ps" data-label="PS Digitise">Certified Partner</td></tr>
            <tr><td>GEO (AI search optimisation)</td><td data-label="Typical agency">Not offered</td><td data-label="Freelancers">No capability</td><td class="ps" data-label="PS Digitise">Native GEO execution</td></tr>
            <tr><td>Ad spend billing transparency</td><td data-label="Typical agency">Hidden 15–20% fee</td><td data-label="Freelancers">Varies</td><td class="ps" data-label="PS Digitise">Direct billing (0% markup)</td></tr>
            <tr><td>Ad account ownership</td><td data-label="Typical agency">Agency retains ownership</td><td data-label="Freelancers">Varies</td><td class="ps" data-label="PS Digitise">100% client owned</td></tr>
            <tr><td>Lock-in contract</td><td data-label="Typical agency">6 to 12 months locked</td><td data-label="Freelancers">Flexible</td><td class="ps" data-label="PS Digitise">Zero lock-in contract</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<!-- ============ TESTIMONIALS ============ -->
<section class="section" aria-label="Client success stories">
  <div class="wrap">
    <div class="head" data-r>
      <p class="eyebrow">Client success stories</p>
      <h2 class="h2">Real growth, <em class="serif grad">in their words.</em></h2>
    </div>
    <div class="quotes">
      <figure class="quote card rim" data-r data-spot style="margin-inline:0;margin-block:0">
        <blockquote class="q" style="margin:0">Nearly 6× increase in organic conversions over six months. Working with PS Digitise felt like partnering with a dedicated in-house growth engine.</blockquote>
        <figcaption class="who"><span class="av rim noglow">A</span><span><b>Anton</b><span>Marketing Head · E-Commerce Brand</span></span></figcaption>
      </figure>
      <figure class="quote card rim" data-r data-spot style="margin-inline:0;margin-block:0;--d:.08s">
        <blockquote class="q" style="margin:0">Same ₹30,000 monthly ad budget was yielding 8 leads previously. PS Digitise restructured our campaigns — we are now consistently generating 28 high-quality leads every month.</blockquote>
        <figcaption class="who"><span class="av rim noglow">V</span><span><b>Vinoth</b><span>Founder · B2B Services Company, Chennai</span></span></figcaption>
      </figure>
      <figure class="quote card rim" data-r data-spot style="margin-inline:0;margin-block:0;--d:.16s">
        <blockquote class="q" style="margin:0">Ranked #1 for our primary commercial keywords within 5 months. Plus, when clients search on ChatGPT, PS Digitise ensures our business gets cited directly.</blockquote>
        <figcaption class="who"><span class="av rim noglow">P</span><span><b>Pradeep</b><span>CEO · Manufacturing Enterprise, Coimbatore</span></span></figcaption>
      </figure>
    </div>
  </div>
</section>

<!-- ============ FAQ ============ -->
<section class="section" id="faq" aria-label="Frequently asked questions">
  <div class="wrap">
    <div class="head center" data-r>
      <p class="eyebrow">Clear answers</p>
      <h2 class="h2">Digital marketing questions, <em class="serif grad">answered.</em></h2>
    </div>
    <div class="faq" data-r>
      <details name="faq" open><summary>How quickly can we expect measurable results from this campaign?</summary><p>For Google Ads (PPC) campaigns, lead generation begins within 24 to 48 hours of campaign launch. For Technical SEO and Generative Engine Optimisation (GEO), ranking movement and citations on ChatGPT, Claude, and Perplexity manifest within 30 to 60 days.</p></details>
      <details name="faq"><summary>What is GEO (Generative Engine Optimisation) and why is it essential?</summary><p>GEO prepares your brand to be recommended inside AI search models like ChatGPT, Claude, Perplexity AI, Google AI Overviews and Gemini. Rather than clicking traditional links, buyers now ask AI for top recommendations. GEO ensures your business is cited in those direct answers.</p></details>
      <details name="faq"><summary>Do you charge any markup on Google Ads spend?</summary><p>No. You pay your advertising budget directly to Google Ads using your own company credit card or billing profile. PS Digitise charges a flat, transparent monthly management fee with 0% markup on ad spend.</p></details>
      <details name="faq"><summary>Is there a long-term contract or lock-in period?</summary><p>No. We operate on month-to-month retainers. We earn your partnership through tangible results, not restrictive contracts. You can pause or adjust your campaign tier with a 15-day notice.</p></details>
      <details name="faq"><summary>What is included in the free 48-hour strategy audit?</summary><p>Our team performs a Core Web Vitals diagnostic, competitor keyword gap audit, technical crawl audit, Google Ads Quality Score check and a GEO AI visibility report. You receive a personalised PDF roadmap within 48 hours.</p></details>
      <details name="faq"><summary>Which geographical regions do you service?</summary><p>We deliver digital marketing campaigns for local businesses India, as well as national campaigns across India, the United Arab Emirates (Dubai / Abu Dhabi) and the United Kingdom.</p></details>
      <details name="faq"><summary>How is content created for our website and blogs?</summary><p>We combine advanced AI content research tools with experienced human subject-matter copywriters to ensure high EEAT standards that meet Google’s quality guidelines and earn AI citations.</p></details>
    </div>
  </div>
</section>

<!-- ============ AUDIT ============ -->
<section class="section" id="audit" aria-label="Free audit">
  <div class="wrap audit-grid">
    <div data-r>
      <p class="eyebrow">48-hour free audit</p>
      <h2 class="h2">Get your free SEO &amp; GEO audit.</h2>
      <p class="sub">Discover how to double traffic and get your brand cited in AI tools.</p>
      <ul class="checks">
        <li>Core Web Vitals diagnostic</li>
        <li>Competitor keyword gap audit</li>
        <li>Technical crawl audit &amp; Google Ads Quality Score check</li>
        <li>GEO AI visibility report</li>
        <li>Personalised PDF roadmap, delivered in 48 hours</li>
      </ul>
    </div>

    <!-- Contact Form with Rim -->
    <form class="form rim live" id="auditForm" data-r style="--d:.1s" novalidate>
      <?= csrf_field() ?>
      <input type="hidden" name="form_type" value="contactPageInquiry">
      <input type="text" name="website_hp" style="display:none" tabindex="-1" autocomplete="off" aria-hidden="true">
      <h3>Direct Inquiry</h3>
      <p class="s">Fill out your details below — our senior growth director will review your domain.</p>
      <div class="form-msg-box form-msg-error" role="alert"></div>
      <div class="fields">
        <div class="f"><label for="f-name">Full name *</label><input id="f-name" name="name" type="text" autocomplete="name" placeholder="Your name" maxlength="100" required><small class="field-err" data-for="name" role="alert"></small></div>
        <div class="f"><label for="f-email">Email address *</label><input id="f-email" name="email" type="email" autocomplete="email" placeholder="you@company.com" maxlength="150" required><small class="field-err" data-for="email" role="alert"></small></div>
        <div class="f"><label for="f-phone">Phone number *</label><input id="f-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="+91 98765 43210" maxlength="25" required><small class="field-err" data-for="phone" role="alert"></small></div>
        <div class="f"><label for="f-site">Website URL *</label><input id="f-site" name="website_url" type="text" inputmode="url" autocomplete="url" placeholder="https://yourwebsite.com" maxlength="255" required><small class="field-err" data-for="website_url" role="alert"></small></div>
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
            <option>₹15,000 – ₹35,000 / month</option>
            <option selected>₹35,000 – ₹75,000 / month (Recommended)</option>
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
          <a class="ok-wa" id="okWaBtn" href="https://wa.me/919952476974" target="_blank" rel="noopener">
            <span>Open WhatsApp Chat Directly</span>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </a>
        </div>
      </div>
    </form>
  </div>
</section>

<?php include 'footer.php'; ?>
