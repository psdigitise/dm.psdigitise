<?php
// Copy to mail_config.php on the server. Never commit/upload real credentials anywhere public.
// .htaccess already blocks direct web access to mail_config.php.
return [
    'host'       => 'bv-b29.yuvanetworks.in',
    'port'       => 587,                         // 587 = STARTTLS, 465 = SSL
    'helo'       => 'srv1160351.hstgr.cloud',
    'user'       => 'digitalmarketing@psdigitise.com',     // sending mailbox
    'pass'       => 'eyirxCxsrb',     // rotate the old one first
    'from_name'  => 'PS Digitise Digital',
    'reply_email'=> 'digitalmarketing@psdigitise.com',
    'debug'      => true,                        // shows real error on screen; set false after testing
    'to'         => ['prasanna@psdigitise.com'], // team recipients
];
