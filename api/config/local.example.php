<?php
// Copy to local.php on the server only; never commit actual credentials.
return [
    'DB_HOST' => '127.0.0.1',
    'DB_PORT' => '3306',
    'DB_NAME' => 'adit_cms',
    'DB_USER' => 'adit_cms',
    'DB_PASS' => '',
    'JWT_SECRET' => '', // Generate with: php -r 'echo bin2hex(random_bytes(32));'
    'FRONTEND_URL' => 'https://your-domain.example',
    'CORS_ORIGINS' => 'https://your-domain.example',
    'CASHFREE_APP_ID' => '',
    'CASHFREE_SECRET_KEY' => '',
    'CASHFREE_ENV' => 'sandbox',
    'RESEND_API_KEY' => '',
    'ADIT_INSTALL_KEY' => '',
    'APP_ENV' => 'production',
];
