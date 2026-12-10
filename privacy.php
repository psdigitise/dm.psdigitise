<?php
$page_title    = "Privacy Policy | PS Digitise Digital";
$page_meta     = "How PS Digitise collects, uses and protects your personal information when you visit our website or contact us.";
$canonical_url = "https://dm.psdigitise.com/privacy";
$body_class    = "privacy-page";

include 'header.php';
?>

<style>

/* sticky TOC needs clip (not hidden) on this page only */
html:has(body.privacy-page), body.privacy-page{ overflow-x:clip !important; overflow-y:visible !important; }

.pp-hero{
  position:relative; overflow:hidden; isolation:isolate; text-align:center;
  padding:150px max(1.5rem,6vw) 70px;
  border-bottom:1px solid var(--line);
}
.pp-hero::before{
  content:""; position:absolute; inset:0; z-index:-2;
  background:
    radial-gradient(ellipse 55% 70% at 50% -10%, var(--glow-1), transparent 70%),
    radial-gradient(ellipse 35% 50% at 85% 90%, var(--glow-2), transparent 70%);
}
.pp-hero::after{
  content:""; position:absolute; inset:0; z-index:-1;
  background-image:
    linear-gradient(var(--line) 1px, transparent 1px),
    linear-gradient(90deg, var(--line) 1px, transparent 1px);
  background-size:56px 56px;
  -webkit-mask-image:radial-gradient(ellipse 70% 80% at 50% 30%, #000 30%, transparent 75%);
          mask-image:radial-gradient(ellipse 70% 80% at 50% 30%, #000 30%, transparent 75%);
}
.pp-hero h1{
  font-size:clamp(2.4rem,6vw,4.2rem); font-weight:700; letter-spacing:-.03em; line-height:1.08;
  background:var(--g-text); -webkit-background-clip:text; background-clip:text; -webkit-text-fill-color:transparent;
}
.pp-hero-line{
  width:72px; height:3px; margin:24px auto 0; border-radius:3px;
  background:linear-gradient(90deg,var(--blue),var(--amber));
  box-shadow:0 0 24px var(--glow-1);
}

.pp-body{ padding:60px max(1.5rem,6vw) 100px; }
.pp-layout{
  display:grid; grid-template-columns:260px minmax(0,1fr); gap:48px;
  max-width:1180px; margin:0 auto; align-items:start;
}

/* TOC */
.pp-toc{
  position:-webkit-sticky; position:sticky; top:110px; align-self:start;
  max-height:calc(100vh - 140px); overflow-y:auto; padding:22px 18px;
  border:1px solid var(--line-2); border-radius:18px; background:var(--surface);
}
.pp-toc-t{
  font-family:var(--font-mono); font-size:.68rem; letter-spacing:.14em; text-transform:uppercase;
  color:var(--electric); margin:0 0 12px 10px;
}
.pp-toc a{
  display:block; padding:9px 12px; font-size:.83rem; color:var(--muted); text-decoration:none;
  border-radius:10px; border-left:2px solid transparent; transition:all .2s;
}
.pp-toc a:hover, .pp-toc a.on{
  color:var(--text); background:var(--glow-1); border-left-color:var(--electric);
}

/* Content */
.pp-wrap{ font-size:.95rem; line-height:1.85; color:var(--muted); }
.pp-lead{
  padding:32px 34px; margin-bottom:24px; font-size:1.02rem; color:var(--text);
  border:1px solid var(--line-2); border-radius:22px;
  background:linear-gradient(135deg,var(--glow-1),var(--glow-2) 70%,transparent);
}
.pp-card{
  position:relative; padding:32px 34px; margin-bottom:20px; scroll-margin-top:110px;
  border:1px solid var(--line-2); border-radius:22px; background:var(--surface);
  transition:border-color .3s, transform .3s, box-shadow .3s;
}
.pp-card:hover{ border-color:var(--electric); box-shadow:var(--shadow-md); transform:translateY(-2px); }
.pp-head{ display:flex; align-items:center; gap:16px; margin-bottom:14px; }
.pp-num{
  flex:0 0 auto; width:42px; height:42px; display:grid; place-items:center;
  font-family:var(--font-mono); font-size:.85rem; font-weight:500; color:#fff;
  border-radius:12px; background:linear-gradient(135deg,var(--blue),var(--amber));
}
.pp-card h2{ font-size:1.2rem; font-weight:600; color:var(--text); line-height:1.35; letter-spacing:-.01em; }
.pp-card p{ margin-bottom:12px; }
.pp-card p:last-child{ margin-bottom:0; }
.pp-card a{ color:var(--electric); }
.pp-card strong{ color:var(--text); font-weight:600; }
.pp-card h3{
  margin:24px 0 8px; font-size:.98rem; font-weight:600; color:var(--text);
  display:flex; align-items:center; gap:10px;
}
.pp-card h3::before{
  content:""; width:7px; height:7px; border-radius:50%;
  background:var(--electric); box-shadow:0 0 12px var(--electric);
}
.pp-card ul{ list-style:none; margin:10px 0 0; padding:0; }
.pp-card ul li{
  position:relative; padding:12px 16px 12px 44px; margin-bottom:10px;
  border:1px solid var(--line); border-radius:14px; background:var(--surface-2);
}
.pp-card ul li::before{
  content:""; position:absolute; left:16px; top:19px; width:14px; height:14px; border-radius:50%;
  background:rgba(61,220,151,.15) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 14 14' fill='none' stroke='%233ddc97' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M3.5 7.2l2.3 2.3 4.7-4.8'/%3E%3C/svg%3E") center/10px no-repeat;
}
.pp-card ol{
  list-style:none; counter-reset:ck; margin:14px 0 0; padding:0;
  display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:14px;
}
.pp-card ol li{
  counter-increment:ck; padding:20px; border:1px solid var(--line-2); border-radius:16px;
  background:var(--surface-2); transition:border-color .25s, background .25s;
}
.pp-card ol li:hover{ border-color:var(--electric); background:var(--glow-1); }
.pp-card ol li::before{
  content:counter(ck); display:inline-grid; place-items:center; width:26px; height:26px; margin-bottom:10px;
  font-family:var(--font-mono); font-size:.75rem; color:var(--electric);
  border:1px solid var(--electric); border-radius:8px;
}
.pp-card ol li strong{ display:block; margin-bottom:4px; font-size:.95rem; }

.pp-note{
  display:flex; gap:14px; align-items:flex-start; margin-top:24px; padding:18px 20px;
  border:1px solid rgba(61,220,151,.4); border-radius:16px;
  background:linear-gradient(135deg,rgba(61,220,151,.12),rgba(61,220,151,.03));
}
.pp-note-i{
  flex:0 0 auto; width:34px; height:34px; display:grid; place-items:center;
  border-radius:10px; background:rgba(61,220,151,.2); color:var(--good);
}
.pp-note p{ margin:0 !important; color:var(--text); }

@media (max-width:960px){
  .pp-layout{ grid-template-columns:1fr; }
  .pp-toc{ display:none; }
}
@media (max-width:640px){
  .pp-hero{ padding:120px 1.2rem 50px; }
  .pp-body{ padding:36px 1rem 70px; }
  .pp-card, .pp-lead{ padding:24px 20px; border-radius:18px; }
  .pp-card h2{ font-size:1.05rem; }
}
</style>

<section class="pp-hero">
  <h1>Privacy Policy</h1>
  <div class="pp-hero-line"></div>
</section>

<section class="pp-body">
  <div class="pp-layout">

    <aside class="pp-toc" aria-label="Contents">
      <div class="pp-toc-t">Contents</div>
      <a href="#data-collection">Data Collection</a>
      <a href="#cookie-usage">Cookie Usage</a>
      <a href="#cookie-types">Types of Cookies</a>
      <a href="#utilization">Utilization of Information</a>
      <a href="#securing">Securing Your Information</a>
      <a href="#sharing">Sharing Your Data</a>
      <a href="#third-party">Third-Party Links</a>
      <a href="#amendments">Policy Amendments</a>
      <a href="#acceptance">Acceptance of Policy</a>
    </aside>

    <div class="pp-wrap">

      <div class="pp-note" style="margin:0 0 20px;">
        <span class="pp-note-i">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="8" cy="8" r="6.5" />
            <path d="M8 7.2V11M8 5v.01" />
          </svg>
        </span>
        <p><strong>The short version:</strong> we collect what you type into our forms and what our analytics tools record, we use it to reply to you and improve the site, we never sell it, and you can ask us to correct or delete it by emailing <a href="mailto:digitalmarketing@psdigitise.com">digitalmarketing@psdigitise.com</a>. The full policy below is the legal version.</p>
      </div>

      <div class="pp-lead">
        At PS Digitise, our commitment is to safeguard and uphold the privacy of our clients and visitors. This statement offers a comprehensive insight into the utilization and processing of your personal data by PS Digitise. By visiting and using this website, you acknowledge acceptance of our policy, terms &amp; conditions, and practices outlined in this Privacy Policy page. Our Privacy Policy delineates how we use the personal information gathered during your website visit. We regularly update this policy page and encourage you to check it periodically for any revisions.
      </div>

      <article class="pp-card" id="data-collection">
        <div class="pp-head"><span class="pp-num">01</span>
          <h2>Data Collection on Our Website:</h2>
        </div>
        <p>During your website visit, we may gather and process the following information about you:</p>

        <h3>Purpose of Your Visit:</h3>
        <ul>
          <li>Collection of information related to the reason for your website visit, including the pages viewed and resources accessed. This includes traffic data, communication data, and location data.</li>
        </ul>

        <h3>Voluntarily Shared Information:</h3>
        <ul>
          <li>Your voluntarily provided data is integral to our personalized service, ensuring secure handling in accordance with our privacy policies.</li>
        </ul>

        <h3>Data Provided in Communication:</h3>
        <ul>
          <li>When you contact us or submit a form, the information you share (such as name, email, phone number, company, website and message) is crucial for transparent communication, treated with the utmost confidentiality and in alignment with our privacy standards.</li>
        </ul>

        <div class="pp-note">
          <span class="pp-note-i">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="8" cy="8" r="6.5" />
              <path d="M8 7.2V11M8 5v.01" />
            </svg>
          </span>
          <p><strong>Please Note:</strong> We do not retain any payment details, including financial, credit card, or bank account information, during payment processing.</p>
        </div>
      </article>

      <article class="pp-card" id="cookie-usage">
        <div class="pp-head"><span class="pp-num">02</span>
          <h2>Cookie Usage:</h2>
        </div>
        <p>Cookies play a role in providing information about a visitor's operating system. We employ cookies to collect system data, aiding us in optimizing our website. Utilizing the cookie feature, we may also gather general internet usage information. It's important to note that the information stored is solely statistical and does not personally identify you. If you prefer not to have your data saved, you can adjust your browser settings to decline cookies.</p>
        <p>We use trusted third-party tools such as Google Analytics, Google Tag Manager, Google Ads, Meta Pixel and Microsoft Clarity to understand site usage and measure our marketing, and Google reCAPTCHA to protect our forms from spam.</p>
      </article>

      <article class="pp-card" id="cookie-types">
        <div class="pp-head"><span class="pp-num">03</span>
          <h2>Types of Cookies and Their Functions:</h2>
        </div>
        <ol>
          <li>
            <strong>Technical Cookies:</strong>
            Manage functions like logging in, form filling, and privacy setting modifications crucial for optimal website performance. Blocking these cookies may affect certain site features.
          </li>
          <li>
            <strong>Customization Cookies:</strong>
            Enhance website personalization and functionality, impacting your customized experience. Disabling these cookies may affect the proper functioning of some services on our pages.
          </li>
          <li>
            <strong>Performance Cookies:</strong>
            Enable measurement and improvement of site performance by tracking visits and traffic sources. Disabling these cookies prevents us from tracking your site visits and may impact overall website performance.
          </li>
        </ol>
      </article>

      <article class="pp-card" id="utilization">
        <div class="pp-head"><span class="pp-num">04</span>
          <h2>Utilization of Collected Information:</h2>
        </div>
        <p>The data collected from you is solely used to deliver our services, and it may also serve the following purposes:</p>
        <ul>
          <li>Providing requested information promptly about our products or services.</li>
          <li>Offering information on other products of potential interest, with your explicit consent.</li>
          <li>Notifying you of changes to our website, services, or products.</li>
          <li>Sending information and details about our products or services, particularly if you have previously availed any of them.</li>
          <li>With your explicit consent, allowing selected third parties to use your information for informing you about products and services of potential interest.</li>
          <li>You have the flexibility to withdraw your consent at any time.</li>
        </ul>
      </article>

      <article class="pp-card" id="securing">
        <div class="pp-head"><span class="pp-num">05</span>
          <h2>Securing Your Personal Information:</h2>
        </div>
        <p>By furnishing your personal information, you consent to its accessibility. We employ all necessary measures to securely store your data. However, it's important to note that transmitting information online isn't entirely foolproof and can be susceptible to interception. As such, we cannot assure the absolute security of electronically transmitted data, and its submission remains entirely at your own risk.</p>
      </article>

      <article class="pp-card" id="sharing">
        <div class="pp-head"><span class="pp-num">06</span>
          <h2>Sharing Your Data:</h2>
        </div>
        <p>We refrain from selling, trading, or renting personal or identity information of our end-users to third parties. However, we may share generalized, aggregated information unrelated to personal identification with trusted affiliates, business partners, and advertisers for marketing purposes.</p>
      </article>

      <article class="pp-card" id="third-party">
        <div class="pp-head"><span class="pp-num">07</span>
          <h2>Third-Party Links:</h2>
        </div>
        <p>We occasionally share links to third-party websites on our site. However, this doesn't imply endorsement of their privacy policies. Users are urged to independently assess the privacy standards of these external sites, exercising caution and understanding their privacy policies when navigating from our platform.</p>
      </article>

      <article class="pp-card" id="amendments">
        <div class="pp-head"><span class="pp-num">08</span>
          <h2>Privacy Policy Amendments:</h2>
        </div>
        <p>We reserve the right to update this privacy policy at any time, with changes reflected in the updated date on the page. Users are encouraged to check the page regularly to stay informed about how we protect collected personal information. It is your responsibility to review the privacy policy periodically for updates and modifications.</p>
        <p>Last updated: <?= date('F Y', filemtime(__FILE__)) ?></p>
      </article>

      <article class="pp-card" id="acceptance">
        <div class="pp-head"><span class="pp-num">09</span>
          <h2>Acceptance of Policy:</h2>
        </div>
        <p>Using our website implies your acceptance of this privacy policy. If you disagree, please refrain from using the PS Digitise site. Continued use after changes to the privacy policy indicates acceptance of updates.</p>
        <p>Questions? Email <a href="mailto:digitalmarketing@psdigitise.com">digitalmarketing@psdigitise.com</a> or call <a href="tel:+919952476974">+91 99524 76974</a>.</p>
      </article>

    </div>
  </div>
</section>

<script>
  (function () {
    var links = document.querySelectorAll('.pp-toc a');
    var map = {};
    links.forEach(function (a) { map[a.getAttribute('href').slice(1)] = a; });
    if (!('IntersectionObserver' in window)) return;
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) {
          links.forEach(function (l) { l.classList.remove('on'); });
          if (map[e.target.id]) map[e.target.id].classList.add('on');
        }
      });
    }, { rootMargin: '-30% 0px -60% 0px' });
    document.querySelectorAll('.pp-card').forEach(function (c) { io.observe(c); });
  })();
</script>

<?php include 'footer.php'; ?>