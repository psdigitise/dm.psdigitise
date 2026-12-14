(function(){
  var $=function(s,c){return (c||document).querySelector(s)};
  var $$=function(s,c){return Array.prototype.slice.call((c||document).querySelectorAll(s))};
  var reduce=window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Reveal on scroll ---------- */
  var rv=$$('[data-r]');
  if('IntersectionObserver' in window && !reduce){
    var io=new IntersectionObserver(function(es){
      es.forEach(function(e){
        if(e.isIntersecting){
          e.target.classList.add('in');
          io.unobserve(e.target);
        }
      });
    },{threshold:.08,rootMargin:'0px 0px -30px 0px'});
    rv.forEach(function(el){io.observe(el)});
  } else rv.forEach(function(el){el.classList.add('in')});
  window.__psdRevealReady = true;

  /* ---------- Count-up numbers ---------- */
  function countUp(el){
    var to=parseFloat(el.dataset.count), dec=+el.dataset.dec||0, suf=el.dataset.suffix||'';
    if(reduce){el.textContent=to.toFixed(dec)+suf;return}
    var t0=null, dur=1600;
    function step(t){ if(!t0)t0=t; var p=Math.min(1,(t-t0)/dur), e=1-Math.pow(1-p,4);
      el.textContent=(to*e).toFixed(dec)+suf; if(p<1)requestAnimationFrame(step) }
    requestAnimationFrame(step);
  }
  if('IntersectionObserver' in window){
    var co=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){countUp(e.target);co.unobserve(e.target)}})},{threshold:.6});
    $$('[data-count]').forEach(function(el){co.observe(el)});
  }

  /* ---------- Cursor spotlight on cards ---------- */
  if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    $$('[data-spot]').forEach(function(c){
      c.addEventListener('pointermove',function(e){
        var r=c.getBoundingClientRect();
        c.style.setProperty('--mx',(e.clientX-r.left)+'px');
        c.style.setProperty('--my',(e.clientY-r.top)+'px');
      });
    });
  }

  /* Iridescent multi-ring ripple burst on rim cards */
  (function initRipples(){
    const reduce  = window.matchMedia('(prefers-reduced-motion: reduce)');
    const TARGETS = '.card.rim, .bento .card, .plan.card, .quote.card, [data-spot]';
    const LIFE    = 1400;
    const TRAIL_GAP = 55;     // ms between pointer-trail rings
    const TRAIL_MAX = 14;     // concurrent trail rings per card
    let lastTrail = 0;

    // Ripples are a hover enhancement. Skip the global listeners and timer on
    // touch devices, reduced-motion users, and pages with no ripple targets.
    if (!document.querySelector(TARGETS)) return;
    if (reduce.matches) return;
    if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

    function ensureLayer(card){
      let layer = card.querySelector(':scope > .spot-ripple');
      if (!layer){
        layer = document.createElement('div');
        layer.className = 'spot-ripple';
        card.appendChild(layer);
      }
      return layer;
    }

    function clearLayer(layer){
      layer.querySelectorAll('i').forEach(n => n.remove());
    }

    function coords(card, clientX, clientY){
      const rect = card.getBoundingClientRect();
      if (!rect.width || !rect.height) return null;
      // clamp so rings still start inside the card
      const px = Math.max(0, Math.min(1, (clientX - rect.left) / rect.width));
      const py = Math.max(0, Math.min(1, (clientY - rect.top)  / rect.height));
      return { x: (px * 100).toFixed(2) + '%', y: (py * 100).toFixed(2) + '%' };
    }

    /* One small ring at a card-relative point */
    function spawn(card, clientX, clientY, idle){
      const p = coords(card, clientX, clientY);
      if (!p) return;
      const layer = ensureLayer(card);
      const ring = document.createElement('i');
      ring.className = 'tr' + (Math.random() < .5 ? ' warm' : '') + (idle ? ' idle' : '');
      ring.style.setProperty('--rx', p.x);
      ring.style.setProperty('--ry', p.y);
      layer.appendChild(ring);
      ring.addEventListener('animationend', () => ring.remove(), { once:true });
      window.setTimeout(() => ring.remove(), 1200);

      const rings = layer.querySelectorAll('i.tr');
      if (rings.length > TRAIL_MAX) rings[0].remove();
    }

    /* Small ring that keeps trailing the pointer while you play inside a card */
    function trail(card, clientX, clientY){
      if (reduce.matches) return;
      const now = performance.now();
      if (now - lastTrail < TRAIL_GAP) return;
      lastTrail = now;
      spawn(card, clientX, clientY, false);
    }

    let hoverCard = null;
    const lastPos = new WeakMap();

    /* Gentle pulse at the resting cursor so the card keeps breathing */
    window.setInterval(function(){
      if (!hoverCard || reduce.matches) return;
      if (!hoverCard.matches(':hover')) { hoverCard = null; return; }
      const p = lastPos.get(hoverCard);
      if (p) spawn(hoverCard, p.x, p.y, true);
    }, 480);

    function burst(card, clientX, clientY){
      if (reduce.matches) return;
      const p = coords(card, clientX, clientY);
      if (!p) return;

      const layer = ensureLayer(card);
      clearLayer(layer); // kill previous burst on rapid clicks

      layer.style.setProperty('--rx', p.x);
      layer.style.setProperty('--ry', p.y);

      // 3 rings + 1 core flash
      for (let k = 0; k < 4; k++) layer.appendChild(document.createElement('i'));

      card.classList.remove('rippling');
      void card.offsetWidth;              // force reflow → restart rim pulse
      card.classList.add('rippling');

      window.setTimeout(() => {
        clearLayer(layer);
        card.classList.remove('rippling');
      }, LIFE);
    }

    // Continuous playful trail while the pointer moves across a card
    document.addEventListener('pointermove', (e) => {
      const card = e.target.closest(TARGETS);
      if (!card) return;
      lastPos.set(card, { x: e.clientX, y: e.clientY });
      trail(card, e.clientX, e.clientY);
    }, { passive: true });

    // Ripple as soon as the pointer enters a card
    document.addEventListener('pointerover', (e) => {
      const card = e.target.closest(TARGETS);
      if (!card || card.contains(e.relatedTarget)) return;
      hoverCard = card;
      lastPos.set(card, { x: e.clientX, y: e.clientY });
      trail(card, e.clientX, e.clientY);
    }, { passive: true });

    document.addEventListener('pointerout', (e) => {
      const card = e.target.closest(TARGETS);
      if (card && !card.contains(e.relatedTarget) && hoverCard === card) hoverCard = null;
    }, { passive: true });

    document.addEventListener('pointerdown', (e) => {
      const card = e.target.closest(TARGETS);
      if (card) burst(card, e.clientX, e.clientY);
    }, { passive: true });

    // Keyboard activation for focused cards
    document.addEventListener('keydown', (e) => {
      if (e.key !== 'Enter' && e.key !== ' ') return;
      const card = e.target.closest(TARGETS);
      if (!card) return;
      const r = card.getBoundingClientRect();
      burst(card, r.left + r.width / 2, r.top + r.height / 2);
    });
  })();

  /* ---------- Theme toggle engine ---------- */
  var root = document.documentElement;
  var themeBtn = $('#themeToggle'), metaTheme = $('meta[name="theme-color"]');
  function applyTheme(t, save) {
    root.setAttribute('data-theme', t);
    if (metaTheme) metaTheme.setAttribute('content', t === 'dark' ? '#040405' : '#f5f3ee');
    if (themeBtn) {
      themeBtn.setAttribute('aria-pressed', String(t === 'light'));
      themeBtn.setAttribute('aria-label', t === 'dark' ? 'Switch to light theme' : 'Switch to dark theme');
    }
    if (save) {
      try { localStorage.setItem('psd-theme-v2', t); } catch {}
    }
  }
  applyTheme(root.getAttribute('data-theme') || 'dark', false);
  if (themeBtn) {
    themeBtn.addEventListener('click', function() {
      root.classList.add('theme-anim');
      var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      applyTheme(next, true);
      setTimeout(function() {
        root.classList.remove('theme-anim');
      }, 500);
    });
  }

  /* ---------- WhatsApp & Lead Configuration ---------- */
  var WA_NUMBER = '919952476974';

  /* ---------- Mid-Page Live SEO & AI Search Analyzer Engine ---------- */
  var checkForm = $('#checkForm'), input = $('#siteUrl'), waBtn = $('#waBtn');
  var frame = $('#analyzerFrame') || $('#demo'), steps = $$('#steps li'), bar = $('#bar'), ringPg = $('#ringPg'), scoreNum = $('#scoreNum');
  var busy = false, timers = [];

  function sleep(ms){ return new Promise(function(r){ setTimeout(r, ms); }); }
  function setState(s){ if(frame) frame.setAttribute('data-state', s); }
  function wa(t){ return 'https://wa.me/' + WA_NUMBER + '?text=' + encodeURIComponent(t); }
  function setWa(t){ if(waBtn) waBtn.href = wa(t); }

  function normalise(v){
    v = (v || '').trim();
    if(!v) return null;
    if(!/^https?:\/\//i.test(v)) v = 'https://' + v;
    try {
      var u = new URL(v);
      return u.hostname.indexOf('.') > 0 ? u : null;
    } catch { return null; }
  }

  function pct(c){ return c && c.score != null ? Math.round(c.score * 100) : null; }

  /* Google Lighthouse via PageSpeed API */
  function psi(url, signal){
    var q = 'https://www.googleapis.com/pagespeedonline/v5/runPagespeed?strategy=mobile&category=seo&category=performance&category=accessibility&category=best-practices&url=' + encodeURIComponent(url);
    return fetch(q, { signal: signal }).then(function(r){
      return r.json().catch(function(){ return {}; }).then(function(j){
        if(!r.ok) throw { status: r.status, msg: (j.error && j.error.message) || '' };
        return j;
      });
    });
  }

  function fromLighthouse(j, host){
    var lh = j && j.lighthouseResult;
    if(!lh || !lh.categories || !lh.categories.seo || lh.categories.seo.score == null) throw { msg: 'no data' };
    var c = lh.categories;
    var issues = (c.seo.auditRefs || []).filter(function(r){
      var a = lh.audits[r.id];
      return a && a.score !== null && a.score < 1 && (a.scoreDisplayMode === 'binary' || a.scoreDisplayMode === 'numeric');
    }).sort(function(a, b){ return (b.weight || 0) - (a.weight || 0); }).slice(0, 3)
      .map(function(r){ return String(lh.audits[r.id].title).replace(/`/g, ''); });
    if(!issues.length) issues = ['No critical SEO issues detected'];
    return {
      host: host,
      source: 'lighthouse',
      seo: pct(c.seo),
      issues: issues,
      subs: [['Performance', pct(c.performance)], ['Accessibility', pct(c.accessibility)], ['Best practices', pct(c['best-practices'])]]
    };
  }

  /* Robust client fallback analyzer */
  var RELAYS = [
    function(u){ return 'https://api.allorigins.win/raw?url=' + encodeURIComponent(u); },
    function(u){ return 'https://corsproxy.io/?url=' + encodeURIComponent(u); },
    function(u){ return 'https://api.codetabs.com/v1/proxy/?quest=' + encodeURIComponent(u); }
  ];

  function fetchHtml(url){
    return Promise.any(RELAYS.map(function(mk){
      var ctl = new AbortController(), to = setTimeout(function(){ ctl.abort(); }, 7000);
      return fetch(mk(url), { signal: ctl.signal }).then(function(r){
        if(!r.ok) throw new Error('relay error ' + r.status);
        return r.text();
      }).then(function(t){
        if(t.length < 300 || !/<html|<head|<title|<body/i.test(t)) throw new Error('not html');
        return t;
      }).finally(function(){ clearTimeout(to); });
    }));
  }

  function analyseHtml(html, u, host){
    var doc = new DOMParser().parseFromString(html, 'text/html');
    var q = function(s){ return doc.querySelector(s); };
    var title = (doc.title || '').trim();
    var desc = ((q('meta[name="description" i]') || {}).content || '').trim();
    var robots = ((q('meta[name="robots" i]') || {}).content || '').toLowerCase();
    var h1s = doc.querySelectorAll('h1').length;
    var imgs = [].slice.call(doc.querySelectorAll('img'));
    var withAlt = imgs.filter(function(i){ return (i.getAttribute('alt') || '').trim(); }).length;
    var hasSchema = !!q('script[type="application/ld+json" i]');
    var hasOg = !!q('meta[property="og:title" i]');

    var tl = title.length;
    var dl = desc.length;
    var titleIssue = !title
      ? 'Title tag is missing'
      : (tl < 15 ? 'Title tag is too short (' + tl + ' chars; aim for 15-65)'
      : (tl > 65 ? 'Title tag is too long (' + tl + ' chars; aim for 15-65)' : 'Title tag length looks good'));
    var descIssue = !desc
      ? 'Meta description is missing'
      : (dl < 70 ? 'Meta description is too short (' + dl + ' chars; aim for 70-170)'
      : (dl > 170 ? 'Meta description is too long (' + dl + ' chars; aim for 70-170)' : 'Meta description length looks good'));

    var checks = [
      { g: 'Technical', w: 15, ok: u.protocol === 'https:', t: 'Site is not served over secure HTTPS' },
      { g: 'Technical', w: 12, ok: !/noindex/.test(robots), t: 'Search crawlers are blocked by a noindex robots directive' },
      { g: 'Technical', w: 10, ok: !!q('meta[name="viewport" i]'), t: 'Mobile viewport meta tag is missing' },
      { g: 'Meta tags', w: 15, ok: !!title && tl >= 15 && tl <= 65, t: titleIssue },
      { g: 'Meta tags', w: 12, ok: !!desc && dl >= 70 && dl <= 170, t: descIssue },
      { g: 'Structure', w: 10, ok: h1s === 1, t: h1s > 1 ? 'Multiple H1 tags found (' + h1s + '); use one primary H1' : 'Primary H1 heading is missing' },
      { g: 'Structure', w: 10, ok: !imgs.length || withAlt / imgs.length >= 0.8, t: 'Some images are missing descriptive alt text (' + withAlt + ' of ' + imgs.length + ' have alt)' },
      { g: 'AI Readiness', w: 16, ok: hasSchema, t: 'No Schema.org structured data (JSON-LD) found' }
    ];

    function grp(g){
      var a = 0, b = 0;
      checks.forEach(function(c){ if(c.g === g){ a += c.w; if(c.ok) b += c.w; } });
      return a ? Math.round(b / a * 100) : 0;
    }
    var tot = 0, got = 0;
    checks.forEach(function(c){ tot += c.w; if(c.ok) got += c.w; });
    var score = Math.round(got / tot * 100);
    var failed = checks.filter(function(c){ return !c.ok; }).map(function(c){ return c.t; }).slice(0, 3);
    if (!failed.length) failed = ['No critical on-page errors detected'];

    return {
      host: host,
      source: 'onpage',
      seo: score,
      issues: failed,
      subs: [
        ['Technical', grp('Technical')],
        ['Meta & Structure', Math.round((grp('Meta tags') + grp('Structure')) / 2)],
        ['AI Readiness', grp('AI Readiness')]
      ]
    };
  }

  function setBar(p){ if(bar) bar.style.width = p + '%'; }
  function startSteps(){
    timers.forEach(clearTimeout); timers = [];
    steps.forEach(function(s){ s.className = ''; });
    if(steps[0]) steps[0].className = 'on'; setBar(12);
    [350, 750, 1150, 1550].forEach(function(t, i){
      timers.push(setTimeout(function(){
        if(steps[i]) steps[i].className = 'done';
        if(steps[i+1]) steps[i+1].className = 'on';
        setBar(28 + i * 18);
      }, t));
    });
  }
  function finishSteps(){
    timers.forEach(clearTimeout); timers = [];
    steps.forEach(function(s){ s.className = 'done'; });
    setBar(100);
  }

  function showAnalyzerError(msg, host){
    var errEl = $('#errMsg');
    if(errEl) errEl.textContent = msg;
    setState('error');
    if(host){
      setWa('Hi PS Digitise, I tested ' + host + ' on your website. Could your team run a full Google Core Web Vitals & technical SEO audit for me?');
    }
  }

  function renderAnalyzer(d){
    var seo = d.seo;
    var tone = 'bad';
    if(seo >= 90) tone = 'good';
    else if(seo >= 55) tone = 'mid';

    if(frame) frame.setAttribute('data-tone', tone);
    if($('#resHost')) $('#resHost').textContent = '· ' + d.host;
    var verdictTitle = 'Action Required';
    var verdictSub = 'Key technical gaps are holding back rankings.';
    if (seo >= 85) {
      verdictTitle = 'Strong Foundation';
      verdictSub = 'Solid base — ready for AI citation & GEO acceleration.';
    } else if (seo >= 55) {
      verdictTitle = 'Room for Growth';
      verdictSub = 'A few high-impact fixes will lift rankings quickly.';
    }

    if($('#verdictH')) $('#verdictH').textContent = verdictTitle;
    if($('#verdictT')) $('#verdictT').textContent = verdictSub;

    ['1','2','3'].forEach(function(n, i){
      if($('#mL' + n) && d.subs[i]) $('#mL' + n).textContent = d.subs[i][0];
      if($('#mV' + n) && d.subs[i]) $('#mV' + n).textContent = d.subs[i][1] == null ? '–' : d.subs[i][1];
    });

    var ul = $('#issues');
    if(ul){
      ul.textContent = '';
      d.issues.forEach(function(t){
        var l = document.createElement('li');
        var s = document.createElement('span');
        s.textContent = t;
        l.append(s);
        ul.append(l);
      });
    }

    if(ringPg && scoreNum){
      ringPg.style.strokeDashoffset = '301.6';
      scoreNum.textContent = '0';
      setState('result');
      setTimeout(function(){
        ringPg.style.strokeDashoffset = String(301.6 * (1 - seo / 100));
        var t0 = null;
        (function step(t){
          if(!t0) t0 = t;
          var p = Math.min(1, (t - t0) / 1200), e = 1 - Math.pow(1 - p, 3);
          scoreNum.textContent = String(Math.round(seo * e));
          if(p < 1) requestAnimationFrame(step);
        })(performance.now());
      }, 300);
    }

    setWa('Hi PS Digitise, I tested ' + d.host + ' on your live diagnostic tool. Overall Score: ' + seo + '/100. Issues flagged: ' + d.issues.join('; ') + '. I would like to claim my free 48-hour audit.');
  }

  /* Server-side check (reliable): Lighthouse via our server, then direct crawl fallback */
  async function serverCheck(u, host){
    var ctl = new AbortController(), to = setTimeout(function(){ ctl.abort(); }, 60000);
    try {
      var r = await fetch('./seo_check.php?url=' + encodeURIComponent(u.href), { signal: ctl.signal, headers: { 'Accept': 'application/json' } });
      var j = await r.json();
      if(j && j.ok && j.data){ j.data.host = host; return { data: j.data }; }
      return { failed: true };       // server answered but could not analyse the site
    } catch {
      return { unreachable: true };  // endpoint missing / network error
    } finally {
      clearTimeout(to);
    }
  }

  async function runAnalyzerCheck(u, host){
    var s = await serverCheck(u, host);
    if(s.data) return s.data;

    // Server could not analyse it -> last resort: public relays (HTML only)
    // Endpoint unreachable -> also try Google PageSpeed straight from the browser
    if(s.unreachable){
      var ctl = new AbortController(), to = setTimeout(function(){ ctl.abort(); }, 35000);
      try { return fromLighthouse(await psi(u.href, ctl.signal), host); } catch {} finally { clearTimeout(to); }
    }
    try {
      var html = await fetchHtml(u.href);
      return analyseHtml(html, u, host);
    } catch {
      return null;
    }
  }

  if(checkForm){
    checkForm.addEventListener('submit', async function(e){
      e.preventDefault();
      if(busy) return;
      var u = normalise(input.value);
      if(!u){
        showAnalyzerError('Please enter a valid website address, like yourbrand.com', null);
        input.focus();
        return;
      }
      var host = u.hostname.replace(/^www\./, '');
      busy = true;
      if(frame) frame.setAttribute('aria-busy', 'true');
      input.readOnly = true;
      if($('#loadHost')) $('#loadHost').textContent = '· ' + host;
      if(steps[0]) steps[0].textContent = 'Connecting to ' + host + '...';
      setState('loading');
      startSteps();

      try {
        var out = await Promise.all([runAnalyzerCheck(u, host), sleep(1600)]);
        finishSteps();
        await sleep(300);
        if(out[0]) renderAnalyzer(out[0]);
        else showAnalyzerError('We could not automatically crawl this domain (it may block external bots or be private). Connect directly with our lead strategist on WhatsApp or via our contact page for a full 48-hour manual audit.', host);
      } catch {
        finishSteps();
        showAnalyzerError('Audit check timed out. Connect directly on WhatsApp or use our contact page for a full manual review.', host);
      } finally {
        busy = false;
        if(frame) frame.removeAttribute('aria-busy');
        input.readOnly = false;
      }
    });
  }

  /* ---------- Analyzer tilt (fine pointers only) ---------- */
  var tilt=$('#tilt'), tiltZone=$('.checker');
  if(!reduce && tiltZone && window.matchMedia('(pointer:fine)').matches){
    tiltZone.addEventListener('pointermove',function(e){
      var r=tiltZone.getBoundingClientRect(), x=(e.clientX-r.left)/r.width-.5, y=(e.clientY-r.top)/r.height-.5;
      if(tilt) tilt.style.transform='perspective(1400px) rotateY('+(x*7)+'deg) rotateX('+(-y*6)+'deg)';
    });
    tiltZone.addEventListener('pointerleave',function(){if(tilt) tilt.style.transform=''});
  }

  /* ---------- Story: pinned chapters driven by scroll ---------- */
  var story=$('#story'), chaps=story?$$('.chap',story):[], stats=story?$$('.stat',story):[], ticks=story?$$('.tick',story):[], curChap=-1;
  function setChapter(i){
    if(i===curChap)return; curChap=i;
    chaps.forEach(function(c,k){c.classList.toggle('is-active',k===i);c.classList.toggle('is-past',k<i)});
    stats.forEach(function(s,k){s.classList.toggle('is-active',k===i)});
    ticks.forEach(function(t,k){t.classList.toggle('on',k<=i)});
  }
  function storyScroll(){
    if(!story||!chaps.length)return;
    var r=story.getBoundingClientRect(), total=story.offsetHeight-window.innerHeight;
    if(total<=0)return;
    var p=Math.min(.9999,Math.max(0,-r.top/total));
    setChapter(Math.floor(p*chaps.length));
  }
  storyScroll();

  /* ---------- Nav state ---------- */
  var navEl=$('#nav');
  function navState(){ if(navEl) navEl.classList.toggle('scrolled',window.scrollY>24); }
  navState();

  var ticking=false;
  window.addEventListener('scroll',function(){
    if(ticking)return;
    ticking=true;
    requestAnimationFrame(function(){navState();storyScroll();ticking=false});
  },{passive:true});
  window.addEventListener('resize',function(){navState();storyScroll()});

  /* ---------- Mobile navigation drawer (FIXED IDs) ---------- */
  var menuBtn=$('#menuBtn'), mobDrawer=$('#mobDrawer'), mobScrim=$('#mobScrim'), mobClose=$('#mobClose');
  if(menuBtn && mobDrawer){
    function toggleMenu(open, restoreFocus){
      var isOpen=open!==undefined?open:!mobDrawer.classList.contains('is-open');
      mobDrawer.classList.toggle('is-open',isOpen);
      menuBtn.setAttribute('aria-expanded',String(isOpen));
      menuBtn.setAttribute('aria-label',isOpen?'Close navigation menu':'Open navigation menu');
      menuBtn.classList.toggle('is-active', isOpen);
      if(mobScrim) mobScrim.classList.toggle('is-open',isOpen);
      document.body.classList.toggle('menu-open',isOpen);
      if(isOpen){
        mobDrawer.setAttribute('aria-hidden','false');
        $$('details',mobDrawer).forEach(function(d){d.open=false;});
        window.setTimeout(function(){
          if(mobDrawer.classList.contains('is-open')) mobDrawer.focus({preventScroll:true});
        },60);
      } else {
        if(restoreFocus!==false) menuBtn.focus({preventScroll:true});
        else if(mobDrawer.contains(document.activeElement)) document.activeElement.blur();
        mobDrawer.setAttribute('aria-hidden','true');
      }
    }
    menuBtn.addEventListener('click',function(e){e.stopPropagation();toggleMenu()});
    if(mobClose) mobClose.addEventListener('click',function(){toggleMenu(false)});
    if(mobScrim) mobScrim.addEventListener('click',function(){toggleMenu(false)});
    $$('a',mobDrawer).forEach(function(a){a.addEventListener('click',function(){toggleMenu(false,false)})});
    document.addEventListener('keydown',function(e){
      if(e.key==='Escape'){toggleMenu(false);return;}
      if(e.key!=='Tab' || !mobDrawer.classList.contains('is-open')) return;
      var focusable=$$('a[href],button,summary,[tabindex]:not([tabindex="-1"])',mobDrawer).filter(function(el){return el.offsetParent!==null;});
      if(!focusable.length) return;
      var first=focusable[0], last=focusable[focusable.length-1];
      if(e.shiftKey && document.activeElement===first){e.preventDefault();last.focus();}
      else if(!e.shiftKey && document.activeElement===last){e.preventDefault();first.focus();}
    });
    document.addEventListener('click',function(e){
      if(!mobDrawer.classList.contains('is-open')) return;
      if(!menuBtn.contains(e.target) && !mobDrawer.contains(e.target)) toggleMenu(false);
    });
    var navMq=window.matchMedia('(min-width:1021px)');
    function closeOnDesktop(){ if(navMq.matches) toggleMenu(false,false); }
    if(navMq.addEventListener) navMq.addEventListener('change',closeOnDesktop);
    else if(navMq.addListener) navMq.addListener(closeOnDesktop);
  }

  /* ---------- Footer accordions on phones ---------- */
  var footGroups=$$('.foot-group');
  if(footGroups.length){
    var footMq=window.matchMedia('(max-width:700px)');
    function syncFootGroups(){
      footGroups.forEach(function(d){d.open=!footMq.matches;});
    }
    syncFootGroups();
    if(footMq.addEventListener) footMq.addEventListener('change',syncFootGroups);
    else if(footMq.addListener) footMq.addListener(syncFootGroups);
    footGroups.forEach(function(d){
      var summary=d.querySelector('summary');
      if(summary) summary.addEventListener('click',function(e){
        if(!footMq.matches) e.preventDefault();
      });
    });
  }

  /* ---------- Hero CTA service + pricing plan pre-selection (?goal= / ?plan= / data-goal) ---------- */
  // CTA buttons carry data-goal instead of ?goal= so internal links point at the
  // canonical /contact URL. The choice is remembered for the next page view.
  document.addEventListener('click', function (e) {
    var a = e.target && e.target.closest ? e.target.closest('a[data-goal]') : null;
    if (!a) return;
    try { sessionStorage.setItem('psd_goal', a.getAttribute('data-goal')); } catch (err) {}
  }, true);

  (function(){
    var goal=$('#f-goal'), budget=$('#f-budget');
    if(!goal && !budget) return;

    function setSelect(select,value){
      if(!select) return;
      for(var i=0;i<select.options.length;i++){
        if(select.options[i].value===value){ select.value=value; return; }
      }
    }

    function setPlan(plan){
      if(plan==='launch'){
        setSelect(goal,'Full growth audit');
        setSelect(budget,'One-time project');
      } else if(plan==='starter'){
        setSelect(goal,'Technical SEO');
        setSelect(budget,'₹15,000 – ₹35,000 / month');
      } else if(plan==='growth'){
        setSelect(goal,'Full growth audit');
        setSelect(budget,'₹35,000 – ₹75,000 / month (Recommended)');
      } else if(plan==='expansion'){
        setSelect(goal,'Full growth audit');
        setSelect(budget,'₹75,000+ / month');
      }
    }

    if(window.URLSearchParams){
      var params=new URLSearchParams(location.search);
      var map={
        growth:'Full growth audit',
        seo:'Technical SEO',
        local:'Local SEO & Google Maps',
        ads:'Google Ads (0% Markup)',
        meta:'Meta Ads',
        geo:'Generative Engine Optimization (GEO)',
        social:'Social Media & Content Systems',
        brand:'Brand Identity',
        web:'Marketing Website',
        content:'Content Creation',
        markup:'Full growth audit'
      };
      var goalKey=params.get('goal');
      if(!goalKey){
        try { goalKey = sessionStorage.getItem('psd_goal'); } catch (err) {}
      }
      if(goalKey && map[goalKey]) setSelect(goal,map[goalKey]);
      try { sessionStorage.removeItem('psd_goal'); } catch (err) {}
      setPlan(params.get('plan'));
    }

    $$('[data-plan]').forEach(function(btn){
      btn.addEventListener('click',function(){
        setPlan(btn.getAttribute('data-plan'));
        var nameField=$('#f-name');
        if(nameField) setTimeout(function(){nameField.focus()},300);
      });
    });
  })();

  /* ---------- Dropdown dismiss on Escape (WCAG 2.1 SC 2.1.1) ---------- */
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      var focused = document.activeElement;
      if (focused && focused.closest('.nav-dropdown')) {
        focused.blur();
      }
    }
  });

  /* ---------- Audit form & Universal Lead Engine ---------- */
  var FORM_ENDPOINT = './process_lead.php';

  window.submitAuditForm = function(form) {
    var btn = form.querySelector('button[type="submit"]');
    var ok = form.querySelector('.ok') || $('#formOk');
    var err = form.querySelector('.form-msg-error');
    var name = (form.querySelector('[name="name"]') || {}).value || '';
    var phone = (form.querySelector('[name="phone"]') || {}).value || '';

    name = name.trim();
    phone = phone.trim();

    if (err) { err.textContent = ''; err.classList.remove('show'); }

    var email = ((form.querySelector('[name="email"]') || {}).value || '').trim();
    var badEmail = !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email) || email.length > 150;
    var badPhone = !/^\+?[0-9\s\-()]{8,25}$/.test(phone) || phone.replace(/\D/g, '').length < 8 || phone.replace(/\D/g, '').length > 15;

    if (!name || !phone || badEmail || badPhone) {
      if (err) {
        err.textContent = !name ? 'Please enter your full name.' : (badEmail ? 'Please enter a valid email address.' : 'Please enter a valid phone number (8-15 digits).');
        err.classList.add('show');
      }
      return;
    }

    var orig = btn.textContent;
    btn.textContent = 'Submitting...';
    btn.disabled = true;

    (window.psdRecaptcha ? window.psdRecaptcha(form) : Promise.resolve())
    .then(function() {
      return fetch(FORM_ENDPOINT, {
        method: 'POST',
        headers: { 'Accept': 'application/json' },
        body: new FormData(form)
      });
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
      if (data.success) {
        if (window.psdTrackLead) window.psdTrackLead(form, form.id || 'auditForm');
        if (err) err.classList.remove('show');
        if (ok) ok.hidden = false;
        btn.style.display = 'none';
        form.reset();
      } else {
        if (err) {
          err.textContent = data.message || 'Error submitting request. Please connect on WhatsApp.';
          err.classList.add('show');
        }
        btn.textContent = orig;
        btn.disabled = false;
      }
    })
    .catch(function() {
      if (err) {
        err.textContent = 'Submission error. Please reach out on WhatsApp at +91 9952 476 974.';
        err.classList.add('show');
      }
      btn.textContent = orig;
      btn.disabled = false;
    });
  };

  /* ---------- Modern Header Scroll Shrink (Desktop Only) ---------- */
  var siteHeader = $('#siteHeader');
  var brandLogo = $('.brand-logo-img');
  if (siteHeader && brandLogo) {
    window.addEventListener('scroll', function() {
      if (window.innerWidth > 768) {
        if (window.scrollY > 40) {
          siteHeader.style.height = '56px';
          siteHeader.style.boxShadow = '0 4px 20px rgba(15, 23, 42, 0.08)';
          brandLogo.style.transform = 'scale(0.92)';
        } else {
          siteHeader.style.height = '64px';
          siteHeader.style.boxShadow = 'none';
          brandLogo.style.transform = 'scale(1)';
        }
      }
    }, { passive: true });
  }

  /* ---------- Interactive Draggable Atmosphere Badges ---------- */
  var floatBadges = $$('.hero-float-badge');
  floatBadges.forEach(function(badge) {
    var isDragging = false;
    var startX = 0, startY = 0;
    var initialLeft = 0, initialTop = 0;

    badge.addEventListener('pointerdown', function(e) {
      if (e.button !== 0 && e.pointerType === 'mouse') return;

      isDragging = true;
      try { badge.setPointerCapture(e.pointerId); } catch {}
      badge.classList.add('is-dragging');
      badge.style.animation = 'none';

      var rect = badge.getBoundingClientRect();
      var parent = badge.offsetParent || document.body;
      var parentRect = parent.getBoundingClientRect();

      startX = e.clientX;
      startY = e.clientY;
      initialLeft = rect.left - parentRect.left;
      initialTop = rect.top - parentRect.top;

      badge.style.left = initialLeft + 'px';
      badge.style.top = initialTop + 'px';
      badge.style.right = 'auto';
      badge.style.bottom = 'auto';
    });

    badge.addEventListener('pointermove', function(e) {
      if (!isDragging) return;
      var dx = e.clientX - startX;
      var dy = e.clientY - startY;
      badge.style.left = (initialLeft + dx) + 'px';
      badge.style.top = (initialTop + dy) + 'px';
    });

    function stopDrag(e) {
      if (!isDragging) return;
      isDragging = false;
      try { badge.releasePointerCapture(e.pointerId); } catch {}
      badge.classList.remove('is-dragging');
    }

    badge.addEventListener('pointerup', stopDrag);
    badge.addEventListener('pointercancel', stopDrag);
  });
})();
// Optional: smooth the --mx/--my spotlight on Why Us cards
document.querySelectorAll('.geo-grid .card').forEach(card => {
  let tx = 0, ty = 0, x = 0, y = 0, raf;
  card.addEventListener('pointermove', e => {
    const r = card.getBoundingClientRect();
    tx = e.clientX - r.left;
    ty = e.clientY - r.top;
    if (!raf) raf = requestAnimationFrame(step);
  });
  card.addEventListener('pointerleave', () => { cancelAnimationFrame(raf); raf = null; });
  function step(){
    x += (tx - x) * 0.18;
    y += (ty - y) * 0.18;
    card.style.setProperty('--mx', x + 'px');
    card.style.setProperty('--my', y + 'px');
    raf = (Math.abs(tx - x) > 0.5 || Math.abs(ty - y) > 0.5)
      ? requestAnimationFrame(step) : null;
  }
});