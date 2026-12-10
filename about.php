<?php
$page_title = "About PS Digitise Digital | Performance Marketing Team";
$page_meta = "The marketing division of PS Digitise LLP. One team for brand, SEO, Google Ads, Meta Ads, content and social. Google Certified Partner in Trichy, India.";
$canonical_url = "https://dm.psdigitise.com/about";

include 'header.php';
?>

<section class="section section-hero" aria-label="About Hero">
  <div class="wrap">

    <!-- HERO -->
    <div class="head center" data-r>
      <p class="eyebrow">Est. 2018 · Trichy, Tamil Nadu</p>
      <h1 class="h2">The marketing team that <em class="serif grad">owns the whole result.</em></h1>
      <p class="sub">We are the performance marketing division of PS Digitise LLP — one accountable team for brand, website, SEO, Google Ads, Meta Ads, content and social. No hand-offs. No white-labelling. No markup on your ad spend.</p>
      <div class="cta-row hero-cta">
        <a class="cta rim noglow live" href="./contact" data-goal="growth">Book a free strategy call
          <span class="arr"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
        </a>
        <a class="hero-secondary-link" href="./case-studies">See @trichyads <span aria-hidden="true">→</span></a>
      </div>
    </div>

    <!-- PROOF NUMBERS -->
    <div class="numbers rim" data-r style="margin-top:40px;">
      <div class="num"><b>7+</b><span>Years in business</span><small>since 2018</small></div>
      <div class="num"><b>200+</b><span>Projects delivered</span><small>India · UAE · UK</small></div>
      <div class="num"><b>120K+</b><span>Instagram followers</span><small>@trichyads</small></div>
      <div class="num"><b>4.9★</b><span>Google rating</span><small>51 verified reviews</small></div>
    </div>

    <!-- OUR STORY -->
    <div class="card rim" data-r style="--r:32px; margin-top:48px;">
      <p class="eyebrow" style="margin-bottom:12px;">Our story</p>
      <h2 style="font-size:clamp(1.6rem,2.5vw,2.2rem); font-weight:700; color:var(--text); margin-bottom:24px;">From one person to <em class="serif grad">a full-stack team</em></h2>

      <div class="split-2">
        <div style="font-size:1.05rem; color:var(--muted); line-height:1.8;">
          <p style="margin-bottom:18px;">PS Digitise was founded in <strong style="color:var(--text);">2018 in Trichy, Tamil Nadu</strong> — by one person, with a laptop, a broadband connection and a firm belief that great marketing should be accessible to every business, not just the ones with enterprise budgets.</p>
          <p style="margin-bottom:18px;">The first two years were scrappy. Small websites, local businesses, learning the craft. But the quality of work and the commitment to honest communication built a reputation fast — and the referrals started flowing in.</p>
          <blockquote style="background:var(--surface-2); border-left:4px solid var(--electric); border-radius:0 12px 12px 0; padding:18px 22px; margin:24px 0; font-style:italic; color:var(--text); line-height:1.65; font-size:1rem;">"Most digital agencies either <strong>charge too much</strong> or <strong>deliver too little</strong>. We were determined to be neither."</blockquote>
          <p style="margin-bottom:18px;">By 2021, what began as a solo operation had grown into a specialist team. We became a <strong style="color:var(--text);">Google Certified Partner</strong> and launched SEO and paid ads as formal service lines.</p>
          <p>In 2023, we made our AI-first pivot — rebuilding our entire workflow around AI tools. The result: we now deliver the same quality work in significantly less time, and pass every rupee of that saving directly to our clients.</p>
        </div>

        <!-- TIMELINE -->
        <div style="display:flex; flex-direction:column; gap:0;">
          <?php
          $timeline = [
            ['year'=>'2018','title'=>'Founded — one person, one goal','desc'=>'Started solo in Trichy. First clients were local businesses needing websites and digital tools.'],
            ['year'=>'2020','title'=>'First hires & mobile apps','desc'=>'Brought on first developers. Expanded into mobile app development and content creation.'],
            ['year'=>'2021','title'=>'Google Certified Partner','desc'=>'Achieved Google Ads and Analytics certification. Launched SEO and digital marketing as formal service lines.'],
            ['year'=>'2022','title'=>'First international client','desc'=>'First client outside India — a logistics company in Dubai. UAE operations established.'],
            ['year'=>'2023','title'=>'AI-first transformation','desc'=>'Rebuilt our entire workflow around AI tools. Delivery speed increased, project cost reduced.'],
            ['year'=>'2024','title'=>'PS Digitise Digital launched','desc'=>'Dedicated marketing division launched — one team for brand, SEO, ads, content and social.'],
          ];
          foreach ($timeline as $i => $tl):
          ?>
          <div style="display:grid; grid-template-columns:56px 1fr; gap:16px; position:relative; <?= $i < count($timeline)-1 ? '' : '' ?>">
            <?php if ($i < count($timeline)-1): ?>
            <div style="position:absolute; left:27px; top:44px; bottom:-4px; width:2px; background:linear-gradient(180deg,var(--electric),rgba(99,102,241,.1)); z-index:0;"></div>
            <?php endif; ?>
            <div style="font-size:12px; font-weight:800; color:var(--electric); padding-top:14px; text-align:right; position:relative; z-index:1;"><?= $tl['year'] ?></div>
            <div style="background:var(--surface); border:1px solid var(--line-2); border-radius:12px; padding:14px 18px; margin-bottom:14px; position:relative; z-index:1;">
              <div style="font-size:0.95rem; font-weight:700; color:var(--text); margin-bottom:4px;"><?= htmlspecialchars($tl['title']) ?></div>
              <div style="font-size:0.85rem; color:var(--muted); line-height:1.55;"><?= htmlspecialchars($tl['desc']) ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- WHY WE BUILT THE DIGITAL DIVISION -->
    <div class="card rim" data-r style="--r:32px; margin-top:40px;">
      <p class="eyebrow" style="margin-bottom:12px;">Why we built this</p>
      <h2 style="font-size:clamp(1.6rem,2.5vw,2.2rem); font-weight:700; color:var(--text); margin-bottom:18px;">The problem with four vendors</h2>
      <p style="font-size:1.05rem; color:var(--muted); line-height:1.8; margin-bottom:18px;">Our parent company, <strong style="color:var(--text);">PS Digitise LLP</strong>, has delivered 200+ technology and software projects across India, the UAE and the UK. We kept watching good businesses hire four different marketing vendors — a designer, a developer, an SEO freelancer and a media buyer — and lose money in the gaps between them.</p>
      <p style="font-size:1.05rem; color:var(--muted); line-height:1.8; margin-bottom:32px;">So we built <strong style="color:var(--text);">PS Digitise Digital</strong> as one accountable marketing team. We do not outsource SEO to a freelancer. We do not white-label ads. We do not buy design from a marketplace. Every service we sell, we deliver ourselves — from our office in Trichy.</p>

      <div class="bento">
        <div class="card" style="padding:24px;">
          <div style="font-size:1.6rem; font-weight:800; color:var(--electric); margin-bottom:8px;">0% Markup</div>
          <div style="font-size:0.95rem; color:var(--muted); line-height:1.5;">Direct platform billing. We never take a cut or commission on your ad spend — ever.</div>
        </div>
        <div class="card" style="padding:24px;">
          <div style="font-size:1.6rem; font-weight:800; color:var(--electric); margin-bottom:8px;">100% Ownership</div>
          <div style="font-size:0.95rem; color:var(--muted); line-height:1.5;">You own your ad accounts, analytics, content, website and every asset we create.</div>
        </div>
        <div class="card" style="padding:24px;">
          <div style="font-size:1.6rem; font-weight:800; color:var(--electric); margin-bottom:8px;">GEO-native</div>
          <div style="font-size:0.95rem; color:var(--muted); line-height:1.5;">Built for the shift from Google rankings to AI citations in ChatGPT, Perplexity and Gemini.</div>
        </div>
      </div>
    </div>

    <!-- VALUES -->
    <div class="card rim" data-r style="--r:32px; margin-top:40px;">
      <div style="text-align:center; max-width:580px; margin:0 auto 40px;">
        <p class="eyebrow" style="margin-bottom:12px;">What we stand for</p>
        <h2 style="font-size:clamp(1.6rem,2.5vw,2.2rem); font-weight:700; color:var(--text); margin-bottom:12px;">The values behind <em class="serif grad">every campaign we run</em></h2>
        <p style="color:var(--muted); font-size:1rem; line-height:1.7;">These aren't words on a wall. They're the principles that govern every decision — from how we scope a retainer to how we communicate when a campaign underperforms.</p>
      </div>
      <div class="bento">
        <?php
        $values = [
          ['icon'=>'→','title'=>'Radical transparency','desc'=>'We tell clients the truth — about results, timelines and what is not working — even when it is uncomfortable. No surprises at invoice time.'],
          ['icon'=>'◎','title'=>'You own everything','desc'=>'Ad accounts, analytics, creative assets, website code — handed over on day one. No lock-in, no ongoing dependency on us unless you choose it.'],
          ['icon'=>'⚡','title'=>'Speed is a feature','desc'=>'We treat delivery speed as a core quality. Time saved for our clients is competitive advantage — we protect it obsessively.'],
          ['icon'=>'◈','title'=>'Incentives aligned','desc'=>'We charge a flat fee, not a percentage of your ad spend. Our incentive is to lower your cost per acquisition — not to increase your budget.'],
          ['icon'=>'◉','title'=>'Long-term thinking','desc'=>'We build relationships, not transactions. The best work happens when we understand your business deeply — and that takes time.'],
          ['icon'=>'✦','title'=>'AI-amplified, human-led','desc'=>'AI tools make us faster. Human judgment, creativity and accountability make us better. Every account is led by a senior person — always.'],
        ];
        foreach ($values as $v):
        ?>
        <div class="card" style="padding:28px;">
          <div style="font-size:1.4rem; color:var(--electric); margin-bottom:14px; font-weight:700;"><?= $v['icon'] ?></div>
          <div style="font-size:1rem; font-weight:700; color:var(--text); margin-bottom:8px;"><?= htmlspecialchars($v['title']) ?></div>
          <div style="font-size:0.9rem; color:var(--muted); line-height:1.65;"><?= htmlspecialchars($v['desc']) ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- TEAM -->
    <div class="card rim" data-r style="--r:32px; margin-top:40px;">
      <p class="eyebrow" style="margin-bottom:12px;">The team</p>
      <h2 style="font-size:clamp(1.6rem,2.5vw,2.2rem); font-weight:700; color:var(--text); margin-bottom:8px;">Specialists, <em class="serif grad">not generalists</em></h2>
      <p style="color:var(--muted); font-size:1rem; line-height:1.7; max-width:580px; margin-bottom:36px;">Every person on the team is a specialist. We don't hire people who can do everything; we hire people who are exceptional at one thing.</p>

      <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(200px,1fr)); gap:16px;">
        <?php
        $team = [
          ['initials'=>'AB','name'=>'Arunkumar Balraj','role'=>'Founder & CEO','skills'=>['Strategy','ERPNext','AI'],'grad'=>'var(--electric),var(--blue-2)'],
          ['initials'=>'MN','name'=>'Madanlal Nagaraj','role'=>'Co-Founder & CMO','skills'=>['Strategy','Growth','AI'],'grad'=>'var(--electric),var(--blue-2)'],
          ['initials'=>'VK','name'=>'Vinoth Kumar','role'=>'Head of Operations','skills'=>['SEO','Google Ads','Analytics'],'grad'=>'var(--good),#4ade80'],
          ['initials'=>'SG','name'=>'Sathyanarayanan G.','role'=>'Head of Technology','skills'=>['React','Python','AI'],'grad'=>'#a855f7,#ec4899'],
          ['initials'=>'FS','name'=>'Fenila','role'=>'Head of Design','skills'=>['Figma','UI/UX','Brand'],'grad'=>'#f59e0b,#ef4444'],
        ];
        foreach ($team as $m):
        ?>
        <div class="card" style="padding:24px; text-align:center;">
          <div style="width:60px; height:60px; border-radius:50%; background:linear-gradient(135deg,<?= $m['grad'] ?>); display:flex; align-items:center; justify-content:center; font-size:1.1rem; font-weight:800; color:#fff; margin:0 auto 14px;"><?= $m['initials'] ?></div>
          <div style="font-size:0.95rem; font-weight:700; color:var(--text); margin-bottom:4px;"><?= htmlspecialchars($m['name']) ?></div>
          <div style="font-size:0.85rem; color:var(--muted); margin-bottom:12px;"><?= htmlspecialchars($m['role']) ?></div>
          <div style="display:flex; flex-wrap:wrap; gap:5px; justify-content:center;">
            <?php foreach ($m['skills'] as $s): ?>
            <span style="font-size:0.78rem; font-weight:600; color:var(--electric); background:var(--surface-2); border:1px solid var(--line-2); padding:2px 8px; border-radius:5px;"><?= htmlspecialchars($s) ?></span>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endforeach; ?>

        <!-- <div class="card" style="padding:24px; display:flex; flex-direction:column; justify-content:center; align-items:center; text-align:center; border-style:dashed;">
          <div style="font-size:0.95rem; font-weight:700; color:var(--text); margin-bottom:6px;">+ specialists</div>
          <div style="font-size:0.82rem; color:var(--muted); line-height:1.6; margin-bottom:14px;">SEO writers · Paid media analysts · Video editors · Content strategists</div>
          <a href="mailto:digitalmarketing@psdigitise.com" class="btn" style="font-size:0.85rem; padding:8px 16px;">Join the team →</a>
        </div> -->
      </div>
    </div>

    <!-- CERTIFICATIONS -->
    <div class="card rim" data-r style="--r:32px; margin-top:40px;">
      <div style="text-align:center; max-width:580px; margin:0 auto 36px;">
        <p class="eyebrow" style="margin-bottom:12px;">Certifications & partnerships</p>
        <h2 style="font-size:clamp(1.6rem,2.5vw,2.2rem); font-weight:700; color:var(--text); margin-bottom:12px;">Official credentials that <em class="serif grad">validate the work</em></h2>
        <p style="color:var(--muted); font-size:1rem; line-height:1.7;">Not vanity badges. Each certification required passing technical exams, meeting performance thresholds and maintaining active client results.</p>
      </div>
      <div class="bento">
        <?php
        $certs = [
          ['icon'=>'🏆','name'=>'Google Certified Partner','desc'=>'Google Ads · Analytics 4 · Search Console · Performance Max campaigns'],
          ['icon'=>'🎖️','name'=>'Meta Business Partner','desc'=>'Facebook Ads · Instagram Ads · Meta Pixel · Server-side CAPI tracking'],
          ['icon'=>'⭐','name'=>'4.9★ · 51 Reviews','desc'=>'Verified Google reviews across the PS Digitise group · India, UAE, UK'],
        ];
        foreach ($certs as $c):
        ?>
        <div class="card" style="padding:28px; text-align:center;">
          <div style="font-size:2rem; margin-bottom:14px;"><?= $c['icon'] ?></div>
          <div style="font-size:1rem; font-weight:700; color:var(--text); margin-bottom:8px;"><?= htmlspecialchars($c['name']) ?></div>
          <div style="font-size:0.88rem; color:var(--muted); line-height:1.55;"><?= htmlspecialchars($c['desc']) ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- TRICHYADS LAB -->
    <div class="rim" data-r style="--r:28px; padding:clamp(28px,4vw,44px); margin-top:40px; background:linear-gradient(180deg,var(--surface),var(--surface-2));">
      <div class="trichyads-grid">
        <div>
          <p class="eyebrow" style="margin-bottom:10px;">Proof, not theory</p>
          <h3 style="font-size:clamp(1.5rem,2.4vw,2.1rem); font-weight:700; line-height:1.2; margin-bottom:14px; color:var(--text);">Our live content lab: @trichyads</h3>
          <p style="color:var(--text); font-size:1.05rem; line-height:1.6; margin-bottom:12px;">We build and run <strong>@trichyads</strong> on Instagram (120K+ followers, including 10 reels with over a million views each) and YouTube (5.37K subscribers).</p>
          <p style="color:var(--muted); font-size:0.95rem; line-height:1.6; margin-bottom:20px;">Every content framework we recommend has been tested on our own audience first: hooks, retention, formats and pacing. If it does not work for us, we do not sell it to you.</p>
        </div>
        <div style="background:var(--slot); border:1px solid var(--line-2); border-radius:20px; padding:28px 20px; text-align:center;">
          <div style="font-size:2.2rem; font-weight:800; color:var(--blue-2); line-height:1;">@trichyads</div>
          <div style="font-size:0.88rem; color:var(--muted); margin:8px 0 22px;">Instagram · YouTube · Regional reach</div>
          <div style="max-width:260px; margin:0 auto; display:flex; flex-direction:column; gap:10px;">
            <a href="https://www.instagram.com/trichyads/" target="_blank" rel="noopener" class="trichy-btn ig-btn"><span>Instagram channel →</span></a>
            <a href="https://www.youtube.com/@trichyads" target="_blank" rel="noopener" class="trichy-btn yt-btn"><span>YouTube channel →</span></a>
          </div>
        </div>
      </div>
    </div>

    <!-- PARENT COMPANY LINK -->
    <div class="card rim" data-r style="--r:24px; margin-top:40px; margin-bottom:40px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:24px;">
      <div style="max-width:680px;">
        <p class="eyebrow" style="margin-bottom:8px;">The PS Digitise group</p>
        <h3 style="font-size:1.4rem; font-weight:700; color:var(--text); margin-bottom:8px;">Need custom software or ERPNext?</h3>
        <p style="color:var(--muted); font-size:0.95rem; line-height:1.6;">Our parent team builds custom web apps, mobile apps, AI agents, workflow automation and ERPNext systems. Different team, same standards.</p>
      </div>
      <div>
        <a href="https://psdigitise.com/" target="_blank" rel="noopener" class="btn solid" style="border-radius:99px; padding:14px 28px;">Visit software team ↗</a>
      </div>
    </div>

  </div>
</section>

<?php include 'footer.php'; ?>
