<?php
/**
 * SMTP diagnostic. Open:  /mailtest.php?key=psd-test-2026
 * Shows the full SMTP conversation. DELETE THIS FILE after testing.
 */
if (($_GET['key'] ?? '') !== 'psd-test-2026') { http_response_code(404); exit; }

require_once __DIR__ . '/PHPMailer-master/src/Exception.php';
require_once __DIR__ . '/PHPMailer-master/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer-master/src/SMTP.php';
use PHPMailer\PHPMailer\PHPMailer;

header('Content-Type: text/html; charset=utf-8');
echo '<pre style="font:13px/1.5 monospace;white-space:pre-wrap">';
echo 'PHP ' . PHP_VERSION . ' | openssl: ' . (extension_loaded('openssl') ? 'yes' : 'NO') . ' | mbstring: ' . (extension_loaded('mbstring') ? 'yes' : 'NO') . "\n\n";

$host = 'bv-b29.yuvanetworks.in';
foreach ([587, 465] as $port) {
    $s = @fsockopen($host, $port, $en, $es, 8);
    echo "Port $port reachable: " . ($s ? 'YES' : "NO ($es)") . "\n";
    if ($s) fclose($s);
}

function attempt(string $label, bool $relax, string $secure, int $port): void {
    echo "\n===== $label =====\n";
    $m = new PHPMailer(true);
    try {
        $m->isSMTP();
        $m->Host = 'bv-b29.yuvanetworks.in';
        $m->SMTPAuth = true;
        $m->Username = 'digitalmarketing@psdigitise.com';
        $m->Password = '7bTOMvVZ1k';
        $m->SMTPSecure = $secure;
        $m->Port = $port;
        $m->Timeout = 15;
        $m->SMTPDebug = 2;
        $m->Debugoutput = function ($str) { echo htmlspecialchars($str); };
        if ($relax) {
            $m->SMTPOptions = ['ssl' => ['verify_peer' => false, 'verify_peer_name' => false, 'allow_self_signed' => true]];
        }
        $m->setFrom('digitalmarketing@psdigitise.com', 'TII Website');
        $m->addAddress('digitalmarketing@psdigitise.com');
        $m->Subject = 'SMTP test - ' . $label;
        $m->Body = 'Test mail from mailtest.php (' . $label . ')';
        $m->send();
        echo "\n>>> RESULT: SENT OK\n";
    } catch (Throwable $e) {
        echo "\n>>> RESULT: FAILED - " . htmlspecialchars($m->ErrorInfo ?: $e->getMessage()) . "\n";
    }
}

attempt('587 STARTTLS strict', false, 'tls', 587);
attempt('587 STARTTLS relaxed', true, 'tls', 587);
attempt('465 SSL relaxed', true, 'ssl', 465);
echo '</pre>';
