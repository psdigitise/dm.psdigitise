<?php
// Example only: copy to mail_config.php on the server and fill in real values.
// Never commit the real mail_config.php.
return [
    'host'       => 'smtp.example.com',
    'port'       => 587,                         // 587 = STARTTLS, 465 = SSL
    'helo'       => 'your-domain.example',
    'user'       => 'you@example.com',
    'pass'       => '',                          // SMTP password (set on server only)
    'from_name'  => 'PS Digitise Digital',
    'reply_email'=> 'digitalmarketing@psdigitise.com',
    'debug'      => false,                       // keep false in production (true shows SMTP errors to visitors)
    'to'         => ['prasanna@psdigitise.com', 'digitalmarketing@psdigitise.com'],
    // Google reCAPTCHA v3 (free): https://www.google.com/recaptcha/admin
    'recaptcha_site_key'   => '',                // set on server only
    'recaptcha_secret_key' => '',                // set on server only
];
