<?php
/**
 * Server-side SEO checker for the home page "Run the instant SEO check" widget.
 *  1) Google PageSpeed Insights (Lighthouse) called from the server
 *  2) Fallback: fetch the page directly + on-page analysis
 * Returns JSON: { ok: bool, data?: {host, source, seo, issues[], subs[][]}, message? }
 */
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
@set_time_limit(75);

require_once __DIR__ . '/config.php';

set_error_handler(function ($no, $str) { return true; });          // never leak PHP notices into JSON
register_shutdown_function(function () {
    $e = error_get_last();
    if ($e && in_array($e['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        if (!headers_sent()) { header('Content-Type: application/json; charset=utf-8'); }
        @file_put_contents(__DIR__ . '/_private/seo_error.log', '[' . date('c') . '] FATAL ' . $e['message'] . ' @' . basename($e['file']) . ':' . $e['line'] . "\n", FILE_APPEND);
        echo json_encode(['ok' => false, 'message' => 'We could not automatically crawl this domain.', 'reason' => ['fatal: ' . substr($e['message'], 0, 140)]]);
    }
});

if (!function_exists('mb_strlen')) { function mb_strlen($s) { return strlen(utf8_decode((string) $s)); } }

function out(bool $ok, array $extra = [], int $status = 200) {
    http_response_code($status);
    echo json_encode(['ok' => $ok] + $extra);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' && ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    out(false, ['message' => 'Invalid request method.'], 405);
}

/* ---------- per-IP rate limit: 12 checks / 10 min ---------- */
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$rl = sys_get_temp_dir() . '/seo_rl_' . md5($ip);
$hits = is_file($rl) ? array_filter(array_map('intval', (array) @file($rl, FILE_IGNORE_NEW_LINES)), fn($t) => $t > time() - 600) : [];
if (count($hits) >= 12) { out(false, ['message' => 'Too many checks. Please try again in a few minutes.'], 429); }
$hits[] = time();
@file_put_contents($rl, implode("\n", $hits), LOCK_EX);

/* ---------- URL validation ---------- */
function normalize_url(string $v): ?array {
    $v = trim($v);
    if ($v === '' || strlen($v) > 2000 || preg_match('/[\x00-\x20\x7F]/', $v)) { return null; }
    if (!preg_match('#^https?://#i', $v)) { $v = 'https://' . $v; }
    $p = parse_url($v);
    if (!$p || empty($p['host']) || isset($p['user']) || isset($p['pass'])) { return null; }
    $host = strtolower(rtrim($p['host'], '.'));
    $port = $p['port'] ?? null;
    if ($port !== null && !in_array((int)$port, [80, 443], true)) { return null; }
    if (!filter_var($host, FILTER_VALIDATE_IP) && !preg_match('/^(?=.{1,253}$)([a-z0-9\-]+\.)+[a-z]{2,}$/i', $host)) { return null; }
    $scheme = strtolower($p['scheme'] ?? 'https');
    if (!in_array($scheme, ['http', 'https'], true)) { return null; }
    $path = ($p['path'] ?? '/') ?: '/';
    $url = $scheme . '://' . $host . ($port ? ':' . $port : '') . $path . (isset($p['query']) ? '?' . $p['query'] : '');
    return ['url' => $url, 'host' => $host, 'scheme' => $scheme, 'port' => $port ?: ($scheme === 'https' ? 443 : 80)];
}

/** Resolve host to a PUBLIC ip only (SSRF guard). */
function public_ip(string $host): ?string {
    $ips = filter_var($host, FILTER_VALIDATE_IP) ? [$host] : (gethostbynamel($host) ?: []);
    if (!$ips && function_exists('dns_get_record')) {
        foreach ((array) @dns_get_record($host, DNS_A) as $r) { if (!empty($r['ip'])) { $ips[] = $r['ip']; } }
    }
    if (!$ips) { return null; }
    foreach ($ips as $i) {
        if (!filter_var($i, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) { return null; }
    }
    return $ips[0];
}

$input = $_GET['url'] ?? $_POST['url'] ?? '';
$t = normalize_url((string) $input);
if (!$t) { out(false, ['message' => 'Please enter a valid website address, like yourbrand.com'], 422); }
if (!public_ip($t['host'])) { out(false, ['message' => 'That address could not be resolved publicly.'], 422); }
$host = preg_replace('/^www\./', '', $t['host']);

$GLOBALS['seo_reasons'] = [];
function seo_log(string $m): void {
    $GLOBALS['seo_reasons'][] = substr($m, 0, 160);
    error_log('SEO check: ' . $m);
    @file_put_contents(__DIR__ . '/_private/seo_error.log', '[' . date('c') . '] ' . $m . "\n", FILE_APPEND | LOCK_EX);
}
if (!function_exists('curl_init')) { seo_log('PHP curl extension is NOT enabled on this server'); }

/* ---------- 1) Google PageSpeed (Lighthouse) ---------- */
function psi_check(string $url, string $host): ?array {
    if (!function_exists('curl_init')) { return null; }
    $q = 'https://www.googleapis.com/pagespeedonline/v5/runPagespeed?strategy=mobile'
       . '&category=seo&category=performance&category=accessibility&category=best-practices'
       . '&url=' . rawurlencode($url);
    if (defined('PSI_API_KEY') && PSI_API_KEY !== '') { $q .= '&key=' . rawurlencode(PSI_API_KEY); }
    $ch = curl_init($q);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 28, CURLOPT_CONNECTTIMEOUT => 6, CURLOPT_SSL_VERIFYPEER => false, CURLOPT_ENCODING => '']);
    $body = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $cerr = curl_error($ch);
    curl_close($ch);
    if ($body === false || $code !== 200) {
        seo_log("PSI failed http=$code curl='$cerr' url=$url");
        return null;
    }
    $j = json_decode($body, true);
    $lh = $j['lighthouseResult'] ?? null;
    $c = $lh['categories'] ?? null;
    if (!$c || !isset($c['seo']['score'])) { seo_log('PSI returned 200 but no SEO score for ' . $url); return null; }

    $pct = fn($x) => isset($x['score']) && $x['score'] !== null ? (int) round($x['score'] * 100) : null;
    $refs = $c['seo']['auditRefs'] ?? [];
    $failed = [];
    foreach ($refs as $r) {
        $a = $lh['audits'][$r['id']] ?? null;
        if ($a && array_key_exists('score', $a) && $a['score'] !== null && $a['score'] < 1
            && in_array($a['scoreDisplayMode'] ?? '', ['binary', 'numeric'], true)) {
            $failed[] = ['w' => $r['weight'] ?? 0, 't' => str_replace('`', '', (string) $a['title'])];
        }
    }
    usort($failed, fn($a, $b) => $b['w'] <=> $a['w']);
    $issues = array_map(fn($f) => $f['t'], array_slice($failed, 0, 3));
    if (!$issues) { $issues = ['No critical SEO issues detected']; }

    return [
        'host' => $host, 'source' => 'lighthouse', 'seo' => $pct($c['seo']), 'issues' => $issues,
        'subs' => [['Performance', $pct($c['performance'] ?? [])], ['Accessibility', $pct($c['accessibility'] ?? [])], ['Best practices', $pct($c['best-practices'] ?? [])]],
    ];
}

/* ---------- 2) Direct fetch (manual redirects, each hop re-validated) ---------- */
function fetch_page(array $t, ?string &$finalUrl = null): ?string {
    $r = fetch_page_curl($t, $finalUrl, true);
    if ($r === null) { $r = fetch_page_curl($t, $finalUrl, false); }
    if ($r === null) { $r = fetch_page_stream($t, $finalUrl); }
    return $r;
}

/** Last resort when curl is missing/blocked: plain PHP streams. */
function fetch_page_stream(array $t, ?string &$finalUrl): ?string {
    if (!ini_get('allow_url_fopen')) { seo_log('allow_url_fopen is off, no stream fallback'); return null; }
    if (!public_ip($t['host'])) { return null; }
    $ctx = stream_context_create(['http' => [
        'timeout' => 15, 'follow_location' => 1, 'max_redirects' => 3, 'ignore_errors' => true,
        'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/124.0 Safari/537.36\r\nAccept: text/html\r\n",
    ], 'ssl' => ['verify_peer' => false, 'verify_peer_name' => false]]);
    $body = @file_get_contents($t['url'], false, $ctx, 0, 1500000);
    if ($body === false || strlen($body) < 200 || !preg_match('/<html|<head|<title|<body/i', $body)) {
        seo_log('stream fetch failed for ' . $t['url']);
        return null;
    }
    $finalUrl = $t['url'];
    return $body;
}

function fetch_page_curl(array $t, ?string &$finalUrl, bool $pin): ?string {
    if (!function_exists('curl_init')) { return null; }
    $cur = $t;
    for ($hop = 0; $hop < 4; $hop++) {
        $ip = public_ip($cur['host']);
        if (!$ip) { return null; }
        $body = '';
        $location = null;
        $ch = curl_init($cur['url']);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_CONNECTTIMEOUT => 7,
            CURLOPT_ENCODING       => '',
            CURLOPT_USERAGENT      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0 Safari/537.36',
            CURLOPT_HTTPHEADER     => ['Accept: text/html,application/xhtml+xml;q=0.9,*/*;q=0.5', 'Accept-Language: en-US,en;q=0.9'],
            CURLOPT_SSL_VERIFYPEER => false,   // read-only public page fetch; avoids missing CA bundle on shared hosts
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_RESOLVE        => $pin ? [$cur['host'] . ':' . $cur['port'] . ':' . $ip] : [], // pin IP (anti DNS-rebinding)
            CURLOPT_HEADERFUNCTION => function ($ch, $h) use (&$location) {
                if (stripos($h, 'location:') === 0) { $location = trim(substr($h, 9)); }
                return strlen($h);
            },
            CURLOPT_WRITEFUNCTION  => function ($ch, $d) use (&$body) {
                $body .= $d;
                return strlen($body) > 1500000 ? 0 : strlen($d); // cap at ~1.5 MB
            },
        ]);
        curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $cerr = curl_error($ch);
        curl_close($ch);
        if ($code === 0 || $cerr !== '') { seo_log("fetch_page failed http=$code curl='$cerr' url={$cur['url']}"); }

        if ($code >= 300 && $code < 400 && $location) {
            if (!preg_match('#^https?://#i', $location)) {
                $base = $cur['scheme'] . '://' . $cur['host'];
                $location = $base . ($location[0] === '/' ? '' : '/') . $location;
            }
            $next = normalize_url($location);
            if (!$next) { return null; }
            $cur = $next;
            continue;
        }
        if ($code >= 200 && $code < 300 && strlen($body) > 200 && preg_match('/<html|<head|<title|<body/i', $body)) {
            $finalUrl = $cur['url'];
            return $body;
        }
        seo_log("fetch_page unusable http=$code bodylen=" . strlen($body) . " url={$cur['url']}");
        return null;
    }
    return null;
}

function onpage_check(string $html, string $finalUrl, string $host): ?array {
    if (class_exists('DOMDocument')) {
        libxml_use_internal_errors(true);
        $doc = new DOMDocument();
        $doc->loadHTML('<?xml encoding="utf-8" ?>' . $html);
        libxml_clear_errors();
        $xp = new DOMXPath($doc);
        $title = trim($xp->evaluate('string(//title)'));
        $metaContent = function (string $name) use ($xp): string {
            $n = $xp->query('//meta[translate(@name,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="' . $name . '"]/@content');
            return $n && $n->length ? trim($n->item(0)->nodeValue) : '';
        };
        $desc   = $metaContent('description');
        $robots = strtolower($metaContent('robots'));
        $h1s    = $xp->query('//h1')->length;
        $imgCount = 0; $withAlt = 0;
        foreach ($xp->query('//img') as $im) { $imgCount++; if (trim($im->getAttribute('alt')) !== '') { $withAlt++; } }
        $hasViewport = $metaContent('viewport') !== '';
        $hasSchema   = $xp->query('//script[@type="application/ld+json"]')->length > 0;
    } else {
        seo_log('DOM extension missing, using regex parser');
        $meta = function (string $name) use ($html): string {
            if (preg_match('/<meta[^>]+name=["\']' . $name . '["\'][^>]*>/i', $html, $m) && preg_match('/content=["\']([^"\']*)["\']/i', $m[0], $c)) { return trim(html_entity_decode($c[1])); }
            return '';
        };
        $title  = preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $m) ? trim(html_entity_decode(strip_tags($m[1]))) : '';
        $desc   = $meta('description');
        $robots = strtolower($meta('robots'));
        $h1s    = preg_match_all('/<h1[\s>]/i', $html);
        $imgCount = preg_match_all('/<img\b[^>]*>/i', $html, $im); $withAlt = 0;
        foreach ($im[0] as $tag) { if (preg_match('/\balt=["\']\s*[^"\'\s][^"\']*["\']/i', $tag)) { $withAlt++; } }
        $hasViewport = $meta('viewport') !== '';
        $hasSchema   = (bool) preg_match('/application\/ld\+json/i', $html);
    }

    $tl = mb_strlen($title); $dl = mb_strlen($desc);
    if ($tl === 0) {
        $titleIssue = 'Title tag is missing';
    } elseif ($tl < 15) {
        $titleIssue = 'Title tag is too short (' . $tl . ' chars; aim for 15-65)';
    } elseif ($tl > 65) {
        $titleIssue = 'Title tag is too long (' . $tl . ' chars; aim for 15-65)';
    } else {
        $titleIssue = 'Title tag length looks good';
    }
    if ($dl === 0) {
        $descIssue = 'Meta description is missing';
    } elseif ($dl < 70) {
        $descIssue = 'Meta description is too short (' . $dl . ' chars; aim for 70-170)';
    } elseif ($dl > 170) {
        $descIssue = 'Meta description is too long (' . $dl . ' chars; aim for 70-170)';
    } else {
        $descIssue = 'Meta description length looks good';
    }
    $checks = [
        ['g' => 'Technical',    'w' => 15, 'ok' => (strpos($finalUrl, 'https://') === 0), 't' => 'Site is not served over secure HTTPS'],
        ['g' => 'Technical',    'w' => 12, 'ok' => (strpos($robots, 'noindex') === false),       't' => 'Search crawlers are blocked by a noindex robots directive'],
        ['g' => 'Technical',    'w' => 10, 'ok' => $hasViewport,                            't' => 'Mobile viewport meta tag is missing'],
        ['g' => 'Meta tags',    'w' => 15, 'ok' => $tl >= 15 && $tl <= 65,                  't' => $titleIssue],
        ['g' => 'Meta tags',    'w' => 12, 'ok' => $dl >= 70 && $dl <= 170,                 't' => $descIssue],
        ['g' => 'Structure',    'w' => 10, 'ok' => $h1s === 1,                              't' => $h1s > 1 ? 'Multiple H1 tags found (' . $h1s . '); use one primary H1' : 'Primary H1 heading is missing'],
        ['g' => 'Structure',    'w' => 10, 'ok' => $imgCount === 0 || $withAlt / $imgCount >= 0.8, 't' => 'Some images are missing descriptive alt text (' . $withAlt . ' of ' . $imgCount . ' have alt)'],
        ['g' => 'AI Readiness', 'w' => 16, 'ok' => $hasSchema,                              't' => 'No Schema.org structured data (JSON-LD) found'],
    ];
    $grp = function (string $g) use ($checks): int {
        $a = $b = 0;
        foreach ($checks as $c) { if ($c['g'] === $g) { $a += $c['w']; if ($c['ok']) { $b += $c['w']; } } }
        return $a ? (int) round($b / $a * 100) : 0;
    };
    $tot = $got = 0;
    foreach ($checks as $c) { $tot += $c['w']; if ($c['ok']) { $got += $c['w']; } }
    $issues = array_slice(array_values(array_map(fn($c) => $c['t'], array_filter($checks, fn($c) => !$c['ok']))), 0, 3);
    if (!$issues) { $issues = ['No critical on-page errors detected']; }

    return [
        'host' => $host, 'source' => 'onpage', 'seo' => (int) round($got / $tot * 100), 'issues' => $issues,
        'subs' => [['Technical', $grp('Technical')], ['Meta & Structure', (int) round(($grp('Meta tags') + $grp('Structure')) / 2)], ['AI Readiness', $grp('AI Readiness')]],
    ];
}

/* ---------- run ---------- */
$data = psi_check($t['url'], $host);
if (!$data) {
    $final = $t['url'];
    $html = fetch_page($t, $final);
    if ($html !== null) { $data = onpage_check($html, $final, $host); }
}

if ($data) { out(true, ['data' => $data]); }
// 'reason' is only for debugging on the server; the widget ignores it
out(false, ['message' => 'We could not automatically crawl this domain.', 'reason' => $GLOBALS['seo_reasons']], 200);