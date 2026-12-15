<?php
$page_title = "0% Ad Spend Markup on Google & Meta Ads | PS Digitise";
$page_meta = "Pay Google and Meta directly. Flat management fee. Zero commission on ad spend. See how 0% markup works and calculate what a 15% agency fee costs you.";
$canonical_url = "https://dm.psdigitise.com/0-percent-markup";

$faq_items = [
    ['q' => 'What does 0% ad spend markup mean?', 'a' => 'It means we do not add a percentage fee on top of your media spend. You pay Google and Meta directly from your own ad account and billing profile. We charge a flat management fee for strategy and execution.'],
    ['q' => 'How is this different from a typical agency?', 'a' => 'Many agencies charge 15–20% of media spend on top of their retainer, or take a commission from the platform. That creates an incentive to increase spend. Our fee does not change when your media budget changes, so our incentive is to lower your cost per acquisition.'],
    ['q' => 'Do I own my ad accounts?', 'a' => 'Yes. The Google Ads and Meta ad accounts are created in your name, with your billing profile. We work as a partner or manager. If the engagement ends, you keep the accounts, campaign history, audiences and conversion data.'],
    ['q' => 'Is there a minimum ad spend?', 'a' => 'There is no artificial minimum, but the management fee has to make sense for the account. We will tell you honestly if your budget is too small to support a retainer and suggest a lighter starting scope.'],
    ['q' => 'Does 0% markup mean the management fee is free?', 'a' => 'No. The management fee pays for strategy, campaign build, creative direction, tracking, optimisation and reporting. The promise is specifically about media markup: we do not take a percentage of your ad spend.'],
    ['q' => 'Can you run Google Ads and Meta Ads together?', 'a' => 'Yes. Google captures active search demand; Meta creates and retargets demand. The two are bundled in the SEO + Google Ads plan (₹35,000/mo) and Full Growth Engine (₹75,000/mo), or scoped separately.'],
];

include 'header.php';
?>

<section class="section section-hero" aria-label="0% Markup Hero">
  <div class="wrap">
    <div class="head center" data-r>
      <p class="eyebrow">The trust promise</p>
      <h1 class="h2">0% ad spend markup. <em class="serif grad">On every plan.</em></h1>
      <p class="sub">You pay Google and Meta directly. We charge a flat management fee. We never earn a commission on your media spend.</p>
      <div class="cta-row hero-cta">
        <a class="cta rim noglow live" href="./contact" data-goal="growth">Claim my free 0% audit
          <span class="arr"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
        </a>
        <a class="hero-secondary-link" href="./#pricing">See pricing <span aria-hidden="true">→</span></a>
      </div>
    </div>

    <div class="numbers rim" data-r style="margin-top:40px;">
      <div class="num"><b>0%</b><span>Media markup</span><small>on Google and Meta</small></div>
      <div class="num"><b>Direct</b><span>Platform billing</span><small>your card, your account</small></div>
      <div class="num"><b>100%</b><span>Account ownership</span><small>you keep the history</small></div>
      <div class="num"><b>Flat</b><span>Management fee</span><small>not a spend percentage</small></div>
    </div>
  </div>
</section>

<section class="section" style="padding-top:clamp(24px,3.5vw,48px);" aria-label="How it works">
  <div class="wrap">
    <div class="head" data-r>
      <p class="eyebrow">Plain language</p>
      <h2 class="h2">The incentive is the <em class="serif grad">whole point.</em></h2>
      <p class="sub">A commission model rewards the agency when you spend more. A flat fee rewards us when your acquisition cost goes down.</p>
    </div>

        <div class="tbl-wrap tbl-stack rim" data-r>
      <div class="tbl-scroll">
        <table>
          <thead>
            <tr><th scope="col">Model</th><th scope="col">How the agency earns</th><th scope="col">Incentive</th><th scope="col" class="ps"><span>PS Digitise</span></th></tr>
          </thead>
          <tbody>
            <tr>
              <td data-label="Model">Traditional agency</td>
              <td data-label="How the agency earns">15&ndash;20% of media spend, often on top of a retainer</td>
              <td data-label="Incentive">Increase spend, even when ROI is weak</td>
              <td class="ps" data-label="PS Digitise">Not our model</td>
            </tr>
            <tr>
              <td data-label="Model">Freelancer</td>
              <td data-label="How the agency earns">Varies; sometimes opaque</td>
              <td data-label="Incentive">Depends on the individual</td>
              <td class="ps" data-label="PS Digitise">Flat fee, written scope</td>
            </tr>
            <tr>
              <td data-label="Model">PS Digitise</td>
              <td data-label="How the agency earns">Flat management fee</td>
              <td data-label="Incentive">Lower cost per qualified lead</td>
              <td class="ps" data-label="PS Digitise">0% media markup</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<!-- <section class="section" style="padding-top:clamp(24px,3.5vw,48px); background:var(--surface-2);" aria-label="Savings calculator">
  <div class="wrap">
    <div class="head center" data-r>
      <p class="eyebrow">Run the numbers</p>
      <h2 class="h2">What a 15% markup <em class="serif grad">actually costs.</em></h2>
      <p class="sub">This is illustrative, not a quote. Change the monthly ad spend and the markup you are comparing against.</p>
    </div>

    <div class="card rim" data-r style="--r:28px; padding:clamp(24px,4vw,40px); max-width:760px; margin:0 auto;">
      <div class="form" style="border:0; padding:0; background:transparent;">
        <div class="fields">
          <div class="f">
            <label for="calc-spend">Monthly ad spend (₹)</label>
            <input id="calc-spend" type="number" min="0" step="1000" value="200000" inputmode="numeric">
          </div>
          <div class="f">
            <label for="calc-markup">Agency markup (%)</label>
            <input id="calc-markup" type="number" min="0" max="50" step="0.5" value="15" inputmode="decimal">
          </div>
        </div>
        <div class="calc-results" style="display:grid; grid-template-columns:repeat(3,1fr); gap:12px; margin-top:20px;">
          <div style="padding:18px; border:1px solid var(--line-2); border-radius:16px; text-align:center;">
            <div style="font-size:0.78rem; color:var(--muted); margin-bottom:6px;">Markup / month</div>
            <div id="calc-month" style="font-size:clamp(1.3rem,2.5vw,1.8rem); font-weight:800; color:var(--text);">₹30,000</div>
          </div>
          <div style="padding:18px; border:1px solid var(--line-2); border-radius:16px; text-align:center;">
            <div style="font-size:0.78rem; color:var(--muted); margin-bottom:6px;">Markup / year</div>
            <div id="calc-year" style="font-size:clamp(1.3rem,2.5vw,1.8rem); font-weight:800; color:var(--text);">₹3,60,000</div>
          </div>
          <div style="padding:18px; border:1px solid var(--line-2); border-radius:16px; text-align:center; background:rgba(16,185,129,.08);">
            <div style="font-size:0.78rem; color:var(--muted); margin-bottom:6px;">With 0%</div>
            <div id="calc-zero" style="font-size:clamp(1.3rem,2.5vw,1.8rem); font-weight:800; color:var(--good);">₹0</div>
          </div>
        </div>
        <p class="note" style="margin-top:14px;">Illustrative only. Your actual fee depends on scope, channels and reporting requirements.</p>
      </div>
    </div>
  </div>
</section> -->

<section class="section" style="padding-top:clamp(24px,3.5vw,48px);" aria-label="Billing FAQ">
  <div class="wrap">
    <div class="head center" data-r>
      <p class="eyebrow">Clear answers</p>
      <h2 class="h2">Billing <em class="serif grad">questions.</em></h2>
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

<section class="section" style="padding-top:clamp(24px,3.5vw,48px);" aria-label="CTA">
  <div class="wrap">
    <div class="card rim center-cta" data-r>
      <h2 style="font-size:clamp(1.8rem,3vw,2.5rem); font-weight:800; color:var(--text); margin-bottom:16px;">Keep your media budget in your media budget.</h2>
      <p style="color:var(--muted); font-size:1.1rem; max-width:680px; margin:0 auto 28px; line-height:1.7;">Get a free audit with the 0% promise included. We will show you the account structure, the tracking gaps and the fee in writing.</p>
      <div style="display:flex; justify-content:center; gap:16px; flex-wrap:wrap;">
        <a href="./contact" data-goal="growth" class="btn solid" style="border-radius:99px; padding:16px 32px;">Claim Free Audit →</a>
        <a href="./google-ads" class="btn" style="border-radius:99px; padding:16px 28px;">See Google Ads</a>
      </div>
    </div>
  </div>
</section>

<script>
(function(){
  var spend = document.getElementById('calc-spend');
  var markup = document.getElementById('calc-markup');
  var month = document.getElementById('calc-month');
  var year = document.getElementById('calc-year');
  var zero = document.getElementById('calc-zero');
  if (!spend || !markup || !month || !year || !zero) return;
  function inr(n){
    if (!isFinite(n)) n = 0;
    return '₹' + Math.round(n).toLocaleString('en-IN');
  }
  function update(){
    var s = parseFloat(spend.value) || 0;
    var m = parseFloat(markup.value) || 0;
    var monthly = s * m / 100;
    month.textContent = inr(monthly);
    year.textContent = inr(monthly * 12);
    zero.textContent = '₹0';
  }
  spend.addEventListener('input', update);
  markup.addEventListener('input', update);
  update();
})();
</script>


<!-- Related links (internal linking) -->
<section class="section" aria-label="Related pages" style="padding-top:0;padding-bottom:24px">
  <div class="wrap">
    <p style="font-size:0.95rem;color:var(--muted);border-top:1px solid var(--line);padding-top:20px;">Related: <a href="./google-ads">Google Ads</a> &middot; <a href="./meta-ads">Meta Ads</a> &middot; <a href="./services">Services</a></p>
  </div>
</section>

<?php include 'footer.php'; ?>
