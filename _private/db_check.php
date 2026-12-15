<?php
// TEMPORARY diagnostic. Open: https://dm.psdigitise.com/db_check?key=psd-check-2026   then DELETE this file.
header('Content-Type: text/plain; charset=utf-8');
if (($_GET['key'] ?? '') !== 'psd-check-2026') { http_response_code(404); exit('Not found'); }
ini_set('display_errors', '1'); error_reporting(E_ALL);

echo "PHP " . PHP_VERSION . "\n";
echo "pdo_mysql loaded: " . (extension_loaded('pdo_mysql') ? 'YES' : 'NO  <-- enable pdo_mysql in hosting PHP extensions') . "\n";
$f = __DIR__ . '/db_config.php';
echo "db_config.php exists: " . (is_file($f) ? 'YES' : 'NO') . "\n";
if (!is_file($f)) exit;
$c = require $f;
echo "host={$c['host']} db={$c['name']} user={$c['user']} password set: " . (!empty($c['pass']) ? 'YES' : 'NO  <-- this is why nothing is saved') . "\n";
if (empty($c['pass'])) exit;

try {
    $pdo = new PDO("mysql:host={$c['host']};dbname={$c['name']};charset=utf8mb4", $c['user'], $c['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    echo "CONNECT: OK\n";
} catch (Throwable $e) { exit("CONNECT: FAILED -> " . $e->getMessage() . "\n(Try host 127.0.0.1 or the server hostname in db_config.php)\n"); }

try { $pdo->query('SELECT 1 FROM leads LIMIT 1'); echo "TABLE leads: exists\n"; }
catch (Throwable $e) {
    echo "TABLE leads: missing -> trying to create...\n";
    try { $pdo->exec(file_get_contents(__DIR__ . '/leads_schema.sql')); echo "CREATE: OK\n"; }
    catch (Throwable $e2) { exit("CREATE: FAILED -> " . $e2->getMessage() . "\n(Run leads_schema.sql manually in phpMyAdmin)\n"); }
}
try {
    $pdo->prepare("INSERT INTO leads (name,email,phone,service,form_type) VALUES ('DB TEST','test@example.com','0000000000','test','db_check')")->execute();
    $id = $pdo->lastInsertId();
    $pdo->prepare('DELETE FROM leads WHERE id=?')->execute([$id]);
    echo "INSERT/DELETE test: OK (id $id)\nEverything works. Delete db_check.php now.\n";
} catch (Throwable $e) { echo "INSERT: FAILED -> " . $e->getMessage() . "\n"; }
