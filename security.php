<?php
/**
 * security.php - shared security helpers (session, CSRF, CAPTCHA, error handling).
 * Included by header.php (all pages) and process_lead.php.
 * Direct web access is blocked in .htaccess.
 */
if (defined('PSD_SECURITY_LOADED')) { return; }
define('PSD_SECURITY_LOADED', true);

// Never show errors to visitors; keep logging on.
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');

function psd_session_start(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
          || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/', 'secure' => $https,
        'httponly' => true, 'samesite' => 'Lax',
    ]);
    @session_start();
}

function csrf_token(): string {
    psd_session_start();
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
    return $_SESSION['csrf'];
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}
function csrf_valid(?string $sent): bool {
    psd_session_start();
    return !empty($_SESSION['csrf']) && is_string($sent) && $sent !== '' && hash_equals($_SESSION['csrf'], $sent);
}

/** Google reCAPTCHA v3 keys live in mail_config.php (recaptcha_site_key / recaptcha_secret_key). */
function psd_captcha_cfg(): array {
    static $c = null;
    if ($c === null) {
        $c = ['site' => '', 'secret' => ''];
        $f = __DIR__ . '/mail_config.php';
        if (is_file($f)) {
            $cfg = require $f;
            $c['site']   = (string)($cfg['recaptcha_site_key'] ?? '');
            $c['secret'] = (string)($cfg['recaptcha_secret_key'] ?? '');
        }
    }
    return $c;
}
/** Hidden token field + reCAPTCHA v3 script + window.psdRecaptcha(form) helper (renders nothing until keys are set). */
function recaptcha_widget(): string {
    static $scriptDone = false;
    $k = psd_captcha_cfg()['site'];
    if ($k === '') return '';
    $out = '<input type="hidden" name="g-recaptcha-response" value="">';
    if (!$scriptDone) {
        $scriptDone = true;
        $kj = json_encode($k);
        $out .= '<script src="https://www.google.com/recaptcha/api.js?render=' . rawurlencode($k) . '" async defer></script>'
              . '<script>window.psdRecaptcha=function(form){return new Promise(function(res){'
              . 'if(!window.grecaptcha){res();return;}'
              . 'grecaptcha.ready(function(){grecaptcha.execute(' . $kj . ',{action:"lead"}).then(function(t){'
              . 'var i=form.querySelector("[name=g-recaptcha-response]");if(i)i.value=t;res();'
              . '}).catch(function(){res();});});});};</script>';
    }
    return $out;
}
/** Server-side verification of the reCAPTCHA v3 token (siteverify): success, action and score >= 0.5. */
function recaptcha_verify(?string $token, string $ip = ''): bool {
    $secret = psd_captcha_cfg()['secret'];
    if ($secret === '') {            // keys not set yet: skip (but log) so the site keeps working
        error_log('[security] reCAPTCHA secret key not configured - CAPTCHA check skipped');
        return true;
    }
    if (!is_string($token) || $token === '' || strlen($token) > 4096) return false;
    $post = http_build_query(['secret' => $secret, 'response' => $token, 'remoteip' => $ip]);
    $ch = curl_init('https://www.google.com/recaptcha/api/siteverify');
    curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => $post,
        CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10]);
    $res = curl_exec($ch);
    curl_close($ch);
    $j = is_string($res) ? json_decode($res, true) : null;
    return is_array($j) && !empty($j['success'])
        && (($j['action'] ?? 'lead') === 'lead')
        && ((float)($j['score'] ?? 0)) >= 0.5;
}

// Start the session (and issue the CSRF token) as soon as this file loads, i.e. BEFORE any
// HTML is sent, so the session cookie header can actually be set.
if (PHP_SAPI !== 'cli') { csrf_token(); }
