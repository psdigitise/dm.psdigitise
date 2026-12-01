<?php
/**
 * process_lead.php - PS Digitise Digital lead handler
 * Receives every site form (contact, brand-identity, social-media, etc.),
 * validates it, emails the team, and sends an auto-reply to the visitor.
 * Place in the site root next to PHPMailer-master/ and config.php.
 */
ob_start();
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');
$LEAD_DEBUG = false; // replaced by mail_config.php 'debug' once the config is loaded

// Always answer with JSON, even on a fatal error (so the form can show the real reason in debug mode)
register_shutdown_function(function () {
    global $LEAD_DEBUG;
    $e = error_get_last();
    if ($e && in_array($e['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json; charset=utf-8');
        error_log('[process_lead] FATAL: ' . $e['message'] . ' @ ' . $e['file'] . ':' . $e['line']);
        echo json_encode(['success' => false, 'message' => $LEAD_DEBUG
            ? 'DEBUG: ' . $e['message'] . ' (' . basename($e['file']) . ':' . $e['line'] . ')'
            : 'We could not send your enquiry right now. Please WhatsApp us on +91 99524 76974.']);
    }
});

// Fallbacks if the server has no mbstring extension
if (!function_exists('mb_substr')) { function mb_substr($s, $a, $l = null) { return $l === null ? substr($s, $a) : substr($s, $a, $l); } }
if (!function_exists('mb_strlen')) { function mb_strlen($s) { return strlen($s); } }

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/security.php';
require __DIR__ . '/PHPMailer-master/src/Exception.php';
require __DIR__ . '/PHPMailer-master/src/PHPMailer.php';
require __DIR__ . '/PHPMailer-master/src/SMTP.php';
if (!is_file(__DIR__ . '/mail_config.php')) { echo json_encode(['success' => false, 'message' => 'DEBUG: mail_config.php is missing on the server.']); exit; }
$cfg = require __DIR__ . '/mail_config.php';
$LEAD_DEBUG = !empty($cfg['debug']);

function out(bool $ok, string $msg, array $extra = []): void {
    if (ob_get_length()) ob_clean();
    echo json_encode(array_merge(['success' => $ok, 'message' => $msg], $extra));
    exit;
}
function clean(string $v, int $max = 255): string {
    $v = trim(str_replace(["\r", "\n", "\0"], ' ', $v));   // blocks header injection
    return mb_substr($v, 0, $max);
}
function h(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { http_response_code(405); out(false, 'Method not allowed.'); }

// CSRF: token issued with the form must match the session token.
if (!csrf_valid($_POST['csrf_token'] ?? null)) { http_response_code(403); out(false, 'Your session expired. Please refresh the page and try again.'); }

// Honeypot: bots fill the hidden field. Pretend success so they stop retrying.
if (!empty($_POST['website_hp'])) { out(true, 'Thank you! Your enquiry has been submitted.'); }

// Simple rate limit: 5 submissions / 10 min per IP (session-free, file based)
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rl = sys_get_temp_dir() . '/lead_rl_' . md5($ip);
$hits = array_filter(is_file($rl) ? (array)json_decode((string)file_get_contents($rl), true) : [], function ($t) { return $t > time() - 600; });
if (count($hits) >= 5) { http_response_code(429); out(false, 'Too many requests. Please try again later or WhatsApp us.'); }
$hits[] = time(); @file_put_contents($rl, json_encode(array_values($hits)));

// CAPTCHA: verify the reCAPTCHA v3 token on the server.
if (!recaptcha_verify($_POST['g-recaptcha-response'] ?? null, $_SERVER['REMOTE_ADDR'] ?? '')) {
    http_response_code(400); out(false, 'Please complete the security check and try again.');
}

// ---- Collect & validate ----
$name    = clean($_POST['name'] ?? ($_POST['fullName'] ?? ''), 100);
$email   = clean($_POST['email'] ?? '', 150);
$phone   = clean($_POST['phone'] ?? '', 25);
$company = clean($_POST['company'] ?? '', 150);
$website = clean($_POST['website_url'] ?? '', 255);
$service = clean($_POST['service'] ?? 'General enquiry', 150);
$budget  = clean($_POST['budget'] ?? '', 100);
$goal    = clean($_POST['goal'] ?? '', 150);
$message = trim(mb_substr((string)($_POST['message'] ?? ''), 0, 2000));
$formType = clean($_POST['form_type'] ?? 'contact', 60);

$errors = [];
if ($name === '' || mb_strlen($name) < 2)                          $errors['name']  = 'Please enter your full name.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL))                    $errors['email'] = 'Please enter a valid email address.';
$digits = preg_replace('/\D/', '', $phone);
if (!preg_match('/^\+?[0-9\s\-()]{8,25}$/', $phone) || strlen($digits) < 8 || strlen($digits) > 15)
                                                                   $errors['phone'] = 'Please enter a valid phone number.';
if ($website !== '') {
    $w = preg_match('#^https?://#i', $website) ? $website : 'https://' . $website;
    $host = parse_url($w, PHP_URL_HOST);
    if (!filter_var($w, FILTER_VALIDATE_URL) || !$host || !preg_match('/^[a-z0-9.\-]+\.[a-z]{2,}$/i', $host))
        $errors['website_url'] = 'Please enter a valid website URL (e.g. https://example.com).';
} elseif ($formType === 'contactPageInquiry') {
    $errors['website_url'] = 'Please enter your website URL.';
}
if ($service === '' || mb_strlen($service) > 150)                  $errors['service'] = 'Please choose where we should start.';
if ($errors) out(false, 'Please correct the highlighted fields.', ['errors' => $errors]);

$first = explode(' ', $name)[0];

// Optional extra rows (only shown when filled)
$rows = [
    'Name' => $name, 'Email' => $email, 'Phone' => $phone, 'Company' => $company,
    'Website' => $website, 'Service' => $service, 'Budget' => $budget, 'Goal' => $goal,
    'Message' => $message, 'Form' => $formType, 'IP' => $ip,
    'Page' => clean($_SERVER['HTTP_REFERER'] ?? '', 255),
];
$tr = '';
foreach ($rows as $label => $val) {
    if ($val === '') continue;
    $tr .= '<tr><td width="32%" style="padding:10px;border:1px solid #e5e5e5;background:#fafafa"><strong>' . h($label) .
           '</strong></td><td style="padding:10px;border:1px solid #e5e5e5">' . nl2br(h($val)) . '</td></tr>';
}

$teamBody = '<div style="font-family:Arial,sans-serif;max-width:600px;margin:auto;border:1px solid #ddd">
<div style="background:#16181B;color:#fff;padding:20px;font-size:20px;font-weight:bold">PS Digitise Digital - New Enquiry</div>
<div style="padding:20px"><p style="color:#555;margin-top:0">A new enquiry was submitted on the website.</p>
<table width="100%" cellspacing="0" style="border-collapse:collapse;font-size:14px">' . $tr . '</table></div>
<div style="background:#f5f5f5;padding:12px;text-align:center;font-size:12px;color:#777">&copy; ' . date('Y') . ' PS Digitise LLP</div></div>';

$userBody = '<div style="font-family:Arial,sans-serif;max-width:600px;margin:auto;border:1px solid #ddd">
<div style="background:#16181B;color:#fff;padding:24px;text-align:center;font-size:22px;font-weight:bold">PS Digitise</div>
<div style="padding:28px;color:#444;line-height:1.7;font-size:15px">
<h2 style="margin-top:0;color:#16181B">Thank you, ' . h($first) . '!</h2>
<p>We have received your enquiry about <strong>' . h($service) . '</strong>.</p>
<p>Our growth team will review your details and reply within 48 hours.</p>
<p>Need help sooner? WhatsApp us on <a href="https://wa.me/919952476974">+91 99524 76974</a> or email
<a href="mailto:' . h($cfg['reply_email']) . '">' . h($cfg['reply_email']) . '</a>.</p></div>
<div style="background:#f5f5f5;padding:14px;text-align:center;font-size:12px;color:#777">PS Digitise LLP &middot; Tiruchirappalli, Tamil Nadu, India<br>&copy; ' . date('Y') . '</div></div>';

function newMailer(array $cfg): PHPMailer {
    $m = new PHPMailer(true);
    $m->isSMTP();
    $m->Host       = $cfg['host'];
    $m->Helo       = $cfg['helo'];
    $m->SMTPAuth   = true;
    $m->Username   = $cfg['user'];
    $m->Password   = $cfg['pass'];
    $m->SMTPSecure = $cfg['port'] === 465 ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
    $m->Port       = $cfg['port'];
    $m->CharSet    = 'UTF-8';
    $m->Timeout    = 15;
    // From MUST be the authenticated mailbox/domain, otherwise SPF/DMARC fails and mail is rejected.
    $m->setFrom($cfg['user'], $cfg['from_name']);
    $m->isHTML(true);
    return $m;
}


// ---- Lead storage (MySQL). Never blocks the form: any DB problem is logged and mail still goes out. ----
function lead_log(string $msg): void {
    error_log('[process_lead] ' . $msg);
    @file_put_contents(__DIR__ . '/db_error.log', date('c') . ' ' . $msg . "\n", FILE_APPEND);   // .log files are blocked from web access
}
function lead_db(): ?PDO {
    static $pdo = false;
    if ($pdo !== false) return $pdo;
    $pdo = null;
    $f = __DIR__ . '/db_config.php';
    if (!is_file($f)) { lead_log('DB skipped: db_config.php not found'); return null; }
    $c = require $f;
    if (empty($c['pass']) || empty($c['name'])) { lead_log('DB skipped: password empty in db_config.php'); return null; }
    try {
        $pdo = new PDO('mysql:host=' . ($c['host'] ?? '72.61.229.172') . ';dbname=' . $c['name'] . ';charset=utf8mb4',
            $c['user'], $c['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false]);
    } catch (Throwable $e) { lead_log('DB connect failed: ' . $e->getMessage()); $pdo = null; }
    return $pdo;
}
function lead_save(array $d): int {
    $pdo = lead_db();
    if (!$pdo) return 0;
    try {
        $sql = 'INSERT INTO leads (name,email,phone,company,website_url,service,budget,goal,message,form_type,page_url,ip_address,user_agent)
                VALUES (:name,:email,:phone,:company,:website_url,:service,:budget,:goal,:message,:form_type,:page_url,:ip_address,:user_agent)';
        try { $st = $pdo->prepare($sql); }
        catch (Throwable $e) { // table missing: create it once, then retry
            $pdo->exec(file_get_contents(__DIR__ . '/leads_schema.sql'));
            $st = $pdo->prepare($sql);
        }
        $st->execute($d);
        return (int)$pdo->lastInsertId();
    } catch (Throwable $e) { lead_log('DB save failed: ' . $e->getMessage()); return 0; }
}
function lead_mark_mailed(int $id): void {
    if ($id < 1 || !($pdo = lead_db())) return;
    try { $pdo->prepare('UPDATE leads SET mail_sent=1 WHERE id=?')->execute([$id]); }
    catch (Throwable $e) { lead_log('DB update failed: ' . $e->getMessage()); }
}

$leadId = lead_save([
    'name' => $name, 'email' => $email, 'phone' => $phone, 'company' => $company ?: null,
    'website_url' => $website ?: null, 'service' => $service, 'budget' => $budget ?: null,
    'goal' => $goal ?: null, 'message' => $message ?: null, 'form_type' => $formType,
    'page_url' => clean($_SERVER['HTTP_REFERER'] ?? '', 255) ?: null, 'ip_address' => clean($ip, 45),
    'user_agent' => clean($_SERVER['HTTP_USER_AGENT'] ?? '', 255) ?: null,
]);

// ---- 1) Notify the team (this is the one that must succeed) ----
try {
    $m = newMailer($cfg);
    foreach ($cfg['to'] as $to) $m->addAddress($to);
    $m->addReplyTo($email, $name);
    $m->Subject = 'New Enquiry - ' . $service . ' - ' . $name;
    $m->Body    = $teamBody;
    $m->AltBody = strip_tags(str_replace(['</tr>', '</td>'], ["\n", ': '], $tr));
    $m->send();
    lead_mark_mailed($leadId);
} catch (Exception $e) {
    error_log('[process_lead] team mail failed: ' . $e->getMessage());
    // Set 'debug' => true in mail_config.php to see the real SMTP error on screen (turn OFF in production).
    if (!empty($cfg['debug'])) out(false, 'DEBUG: ' . $e->getMessage());
    out(false, 'We could not send your enquiry right now. Please WhatsApp us on +91 99524 76974.');
}

// ---- 2) Auto-reply to the visitor (failure here must not fail the form) ----
try {
    $m = newMailer($cfg);
    $m->addAddress($email, $name);
    $m->addReplyTo($cfg['reply_email'], $cfg['from_name']);
    $m->Subject = 'Thank you for contacting PS Digitise';
    $m->Body    = $userBody;
    $m->AltBody = "Hi $first, thank you for contacting PS Digitise. We will reply within 48 hours.";
    $m->send();
} catch (Exception $e) {
    error_log('[process_lead] auto-reply failed: ' . $e->getMessage());
}

out(true, 'Thank you! Your enquiry has been submitted.');