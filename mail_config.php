<?php
// Copy to mail_config.php on the server. Never commit/upload real credentials anywhere public.
// .htaccess already blocks direct web access to mail_config.php.
return [
    'host'       => 'bv-b29.yuvanetworks.in',
    'port'       => 587,                         // 587 = STARTTLS, 465 = SSL
    'helo'       => 'srv1160351.hstgr.cloud',     // sending mailbox
    'user'       => 'digitalmarketing@psdigitise.com',
    'pass'       => 'eyirxCxsrb',     // rotate the old one first
    'from_name'  => 'PS Digitise Digital',
    'reply_email'=> 'digitalmarketing@psdigitise.com',
    'debug'      => false,                       // keep false in production (true shows SMTP errors to visitors)
    'to'         => ['prasanna@psdigitise.com', 'digitalmarketing@psdigitise.com'], // team recipients
    // Google reCAPTCHA v3 (free): https://www.google.com/recaptcha/admin
    'recaptcha_site_key'   => '6LfCJTAuAAAAAPaRTvK08bGm7VKf1s_bt2Qc0KAP',   // PUT YOUR SITE KEY HERE
    'recaptcha_secret_key' => '6LfCJTAuAAAAAGgx-CVLpg-7uDiQX7-QgpR88YBi',   // PUT YOUR SECRET KEY HERE
];
