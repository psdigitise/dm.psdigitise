    </main>

    <?php $wa_href = $wa_href ?? 'https://wa.me/919952476974?text=' . rawurlencode("Hi PS Digitise, I'd like a free 48-hour growth audit for my website."); ?>
    <!-- Master Footer -->
    <footer>
        <div class="wrap">
            <div class="foot">
                <div>
                    <a class="brand" href="./" aria-label="PS Digitise Digital home">
                        <img class="brand-logo-img"
                             src="./assets/images/psdlogo.webp"
                             alt=""
                             width="118" height="26"
                             loading="eager" decoding="async">
                        <span><small>DIGITAL</small></span>
                    </a>
                    <p>One team for brand, website, SEO, Google Ads, Meta Ads, content and social — plus GEO so your brand is cited inside AI search.</p>
                    <a class="foot-audit" href="./contact">
                        <span>Claim your free 48-hour audit</span>
                        <span class="foot-audit-arr" aria-hidden="true">→</span>
                    </a>
                    <div class="foot-addr">
                        132, Maniyan Chetti Street, First Floor,<br>
                        Palakarai Bazaar, Trichy - 620001, Tamil Nadu, India
                    </div>
                    <a class="google-partner" href="https://www.google.com/partners/" target="_blank" rel="noopener" aria-label="Google Partner">
                        <svg viewBox="0 0 48 48" aria-hidden="true">
                            <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                            <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                            <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                            <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                        </svg>
                        <span><b>Google</b> Partner</span>
                    </a>
                    <div class="foot-socials">
                        <a href="<?= htmlspecialchars($wa_href) ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
                            <svg viewBox="0 0 24 24"><path d="M21 11.5a8.4 8.4 0 0 1-12.3 7.4L3 21l2.1-5.7A8.5 8.5 0 1 1 21 11.5Z"/></svg>
                        </a>
                        <a href="mailto:digitalmarketing@psdigitise.com" aria-label="Email">
                            <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/></svg>
                        </a>
                        <a href="tel:+919952476974" aria-label="Call">
                            <svg viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8 10a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2Z"/></svg>
                        </a>
                    </div>
                </div>

                <details class="foot-group" open>
                    <summary><span class="foot-group-title">Search &amp; Paid</span></summary>
                    <a href="./seo">Technical &amp; Commercial SEO</a>
                    <a href="./local-seo">Local SEO &amp; Google Maps</a>
                    <a href="./geo">Generative AI Search (GEO)</a>
                    <a href="./google-ads">Google Ads (0% Markup)</a>
                    <a href="./meta-ads">Meta Ads</a>
                </details>

                <details class="foot-group" open>
                    <summary><span class="foot-group-title">Brand &amp; Content</span></summary>
                    <a href="./brand-identity">Brand Identity</a>
                    <a href="./web-design">Conversion-Focused Web Design</a>
                    <a href="./content-creation">Content Creation</a>
                    <a href="./social-media">Social Media &amp; Video</a>
                    <a href="./0-percent-markup">The 0% Markup Promise</a>
                </details>

                <details class="foot-group" open>
                    <summary><span class="foot-group-title">Company &amp; Contact</span></summary>
                    <a href="./about">About the Division</a>
                    <a href="./contact">Direct Contact Desk</a>
                    <a href="./case-studies">@trichyads Lab</a>
                    <a href="mailto:digitalmarketing@psdigitise.com">digitalmarketing@psdigitise.com</a>
                    <a href="tel:+919952476974">+91 99524 76974</a>
                </details>
            </div>

            <div class="copy">
                <div>© <?= date('Y') ?> PS Digitise LLP · India, UAE &amp; UK</div>
                <div class="copy-links">
                    <a href="./privacy">Privacy policy</a>
                    <a href="./contact">Free audit</a>
                    <a href="https://psdigitise.com" target="_blank" rel="noopener">Enterprise ERP ↗</a>
                    <a href="<?= htmlspecialchars($wa_href) ?>" target="_blank" rel="noopener" class="copy-wa">WhatsApp growth desk ↗</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Button -->
    <a href="<?= htmlspecialchars($wa_href) ?>" target="_blank" rel="noopener" class="whatsapp-float" aria-label="Chat on WhatsApp">
        <svg viewBox="0 0 24 24" fill="#ffffff" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
    </a>

    <!-- Mobile fixed bottom bar -->
    <div class="mob-bottom-bar" role="navigation" aria-label="Quick contact">
        <a href="tel:+919952476974" class="mob-bottom-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8 10a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2Z"/></svg>
            <span>Call</span>
        </a>
        <a href="<?= htmlspecialchars($wa_href) ?>" target="_blank" rel="noopener" class="mob-bottom-btn mob-bottom-wa">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            <span>WhatsApp</span>
        </a>
        <a href="./contact" class="mob-bottom-btn mob-bottom-cta">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            <span>Free Audit</span>
        </a>
    </div>

    <!-- Lead & contact tracking: fires only after the server confirms a lead -->
    <script>
    (function () {
        window.psdTrackLead = function (form, formId) {
            try {
                var d = form ? new FormData(form) : new FormData();
                var budget = String(d.get('budget') || '').trim();
                var service = String(d.get('service') || d.get('goal') || '').trim();
                var lower = budget.match(/[\d,]+/);
                var value = lower ? parseInt(lower[0].replace(/,/g, ''), 10) : 0;
                if (!/month|monthly/i.test(budget) && !value) value = 0;
                var tier = value >= 75000 ? 'high' : (value >= 35000 ? 'mid' : (value > 0 ? 'entry' : 'unknown'));
                window.dataLayer = window.dataLayer || [];
                window.dataLayer.push({
                    event: 'generate_lead',
                    form_id: formId || (form && form.id) || 'unknown',
                    form_type: String(d.get('form_type') || ''),
                    service: service,
                    budget: budget,
                    lead_tier: tier,
                    value: value,
                    currency: 'INR',
                    page_path: window.location.pathname,
                    goal_param: new URLSearchParams(window.location.search).get('goal') || ''
                });
            } catch (e) {}
        };

        document.addEventListener('click', function (e) {
            var a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
            if (!a) return;
            var href = a.getAttribute('href') || '';
            var ev = /wa\.me|api\.whatsapp\.com/i.test(href) ? 'whatsapp_click'
                   : (/^tel:/i.test(href) ? 'phone_click' : '');
            if (!ev) return;
            window.dataLayer = window.dataLayer || [];
            window.dataLayer.push({
                event: ev,
                link_url: href,
                page_path: window.location.pathname,
                link_text: (a.textContent || '').trim().slice(0, 60)
            });
        }, true);
    })();
    </script>

    <!-- Master Theme Engine & Interactive Animations -->
    <script src="./assets/js/theme.min.js?v=<?= filemtime(__DIR__ . '/assets/js/theme.min.js') ?>" defer></script>

    <!-- Contact form: validation + submit (only runs on pages that have #auditForm) -->
    <script>
    (function () {
        var form = document.getElementById('auditForm');
        if (!form) return;

        var ENDPOINT = './process_lead.php';
        var WA = '919952476974';
        var btn = form.querySelector('button[type="submit"]');
        var okBox = document.getElementById('formOk');
        var okWa = document.getElementById('okWaBtn');
        var topErr = form.querySelector('.form-msg-error');

        var RE_EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
        var RE_NAME  = /^[\p{L}\p{M}][\p{L}\p{M}\s.'\-]*$/u;
        var RE_PHONE = /^\+?[0-9\s\-()]{8,25}$/;

        function field(name) { return form.elements[name]; }

        function setErr(name, msg) {
            var el = field(name);
            var out = form.querySelector('.field-err[data-for="' + name + '"]');
            if (out) out.textContent = msg || '';
            if (el) {
                el.classList.toggle('invalid', !!msg);
                if (msg) el.setAttribute('aria-invalid', 'true'); else el.removeAttribute('aria-invalid');
            }
        }

        function normalizeUrl(v) {
            v = v.trim();
            if (v && !/^https?:\/\//i.test(v)) v = 'https://' + v;
            return v;
        }

        var rules = {
            name: function (v) {
                if (!v) return 'Please enter your full name.';
                if (v.length < 2) return 'Name must be at least 2 characters.';
                if (v.length > 100) return 'Name is too long.';
                if (!RE_NAME.test(v)) return "Name can contain only letters, spaces and . ' -";
                return '';
            },
            email: function (v) {
                if (!v) return 'Please enter your email address.';
                if (v.length > 150 || !RE_EMAIL.test(v)) return 'Please enter a valid email address.';
                return '';
            },
            phone: function (v) {
                var digits = v.replace(/\D/g, '');
                if (!v) return 'Please enter your phone number.';
                if (!RE_PHONE.test(v) || digits.length < 8 || digits.length > 15) return 'Please enter a valid phone number (8–15 digits).';
                return '';
            },
            website_url: function (v) {
                if (!v) return '';
                try {
                    var u = new URL(normalizeUrl(v));
                    if (!/^https?:$/.test(u.protocol) || !/^[a-z0-9.\-]+\.[a-z]{2,}$/i.test(u.hostname)) throw 0;
                } catch (e) { return 'Please enter a valid website URL (e.g. https://example.com).'; }
                return '';
            },
            service: function (v) { return v ? '' : 'Please choose where we should start.'; },
            message: function (v) { return v.length > 2000 ? 'Message is too long (max 2000 characters).' : ''; }
        };

        function validateField(name) {
            var el = field(name);
            if (!el || !rules[name]) return true;
            var v = String(el.value || '').trim();
            var msg = rules[name](v);
            setErr(name, msg);
            return !msg;
        }

        // Live validation: on blur, then on input once a field has been flagged
        Object.keys(rules).forEach(function (n) {
            var el = field(n);
            if (!el) return;
            el.addEventListener('blur', function () { validateField(n); });
            el.addEventListener('input', function () { if (el.classList.contains('invalid')) validateField(n); });
        });

        // Phone: block characters that can never be valid
        var ph = field('phone');
        if (ph) ph.addEventListener('input', function () { ph.value = ph.value.replace(/[^0-9+\s\-()]/g, ''); });

        function showTop(msg) {
            if (!topErr) return;
            topErr.textContent = msg || '';
            topErr.classList.toggle('show', !!msg);
        }

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            showTop('');

            var firstBad = null;
            Object.keys(rules).forEach(function (n) {
                if (!validateField(n) && !firstBad) firstBad = field(n);
            });
            if (firstBad) { firstBad.focus(); return; }

            // Auto-fix URL (add https://) before sending
            var site = field('website_url');
            if (site) site.value = normalizeUrl(site.value);

            var label = btn.innerHTML;
            btn.disabled = true;
            btn.style.opacity = '.65';
            btn.textContent = 'Submitting...';

            (window.psdRecaptcha ? window.psdRecaptcha(form) : Promise.resolve())
                .then(function () { return fetch(ENDPOINT, { method: 'POST', headers: { 'Accept': 'application/json' }, body: new FormData(form) }); })
                .then(function (r) { return r.json().catch(function () { return {}; }); })
                .then(function (data) {
                    if (data && data.success) {
                        if (window.psdTrackLead) window.psdTrackLead(form, 'auditForm');
                        var d = new FormData(form);
                        var siteVal = String(d.get('website_url') || '').trim();
                        var wa = 'Hi PS Digitise, I just sent an enquiry from your website.\nName: ' + d.get('name') +
                                 '\nPhone: ' + d.get('phone') +
                                 (siteVal ? '\nWebsite: ' + siteVal : '') +
                                 '\nService: ' + d.get('service');
                        if (okWa) okWa.href = 'https://wa.me/' + WA + '?text=' + encodeURIComponent(wa);
                        form.reset();
                        Object.keys(rules).forEach(function (n) { setErr(n, ''); });
                        if (okBox) { okBox.hidden = false; okBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' }); }
                        btn.style.display = 'none';
                        return;
                    }
                    // Server-side field errors
                    var errs = (data && data.errors) || {};
                    var focused = false;
                    Object.keys(errs).forEach(function (n) {
                        setErr(n, errs[n]);
                        if (!focused && field(n)) { field(n).focus(); focused = true; }
                    });
                    if (!Object.keys(errs).length) showTop((data && data.message) || 'Something went wrong. Please try again or reach us on WhatsApp.');
                    btn.disabled = false; btn.style.opacity = ''; btn.innerHTML = label;
                })
                .catch(function () {
                    showTop('Network error. Please try again or reach us on WhatsApp at +91 99524 76974.');
                    btn.disabled = false; btn.style.opacity = ''; btn.innerHTML = label;
                });
        });
    })();
    </script>
</body>
</html>
