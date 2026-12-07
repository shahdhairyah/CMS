<?php
// Optional host-local configuration for shared hosting; never commit this file.
// Environment variables take precedence over local settings.
$localConfig = is_file(__DIR__ . '/local.php') ? require __DIR__ . '/local.php' : [];
if (!is_array($localConfig)) { $localConfig = []; }
function cms_config(string $key, string $default = ''): string {
    global $localConfig;
    $value = getenv($key);
    return $value !== false ? $value : (string) ($localConfig[$key] ?? $default);
}
// ---- Database ---------------------------------------------------------
define('DB_HOST', cms_config('DB_HOST', '127.0.0.1'));
define('DB_PORT', cms_config('DB_PORT', '3306'));
define('DB_NAME', cms_config('DB_NAME'));
define('DB_USER', cms_config('DB_USER'));
define('DB_PASS', cms_config('DB_PASS'));

// ---- Auth -------------------------------------------------------------
define('JWT_SECRET', cms_config('JWT_SECRET'));
define('JWT_ISSUER', 'adit-cms');
define('JWT_EXPIRY', 60 * 60 * 24);             // 24 hours

// ---- Web / CORS -------------------------------------------------------
define('FRONTEND_URL', cms_config('FRONTEND_URL', 'https://adit.shahdhairyah.in'));
define('CORS_ORIGINS', array_values(array_filter(array_map('trim', explode(',', cms_config('CORS_ORIGINS', FRONTEND_URL))))));
define('IS_PRODUCTION', cms_config('APP_ENV', 'production') !== 'development');

// ---- Uploads & paging -------------------------------------------------
define('UPLOAD_PATH', __DIR__ . '/../uploads');
define('MAX_FILE_SIZE', 5 * 1024 * 1024);       // 5 MB
define('DEFAULT_PAGE_SIZE', 20);
define('MAX_PAGE_SIZE', 100);

// ---- Cashfree Payments ------------------------------------------------
define('CASHFREE_APP_ID', cms_config('CASHFREE_APP_ID'));
define('CASHFREE_SECRET_KEY', cms_config('CASHFREE_SECRET_KEY'));
define('CASHFREE_ENV', cms_config('CASHFREE_ENV', 'production')); // 'production' or 'sandbox'
define('CASHFREE_API_VERSION', '2023-08-01');

// Backward compatibility if needed
define('RAZORPAY_KEY_ID', '');
define('RAZORPAY_KEY_SECRET', '');

// ---- Email (Resend) ---------------------------------------------------
define('RESEND_API_KEY', cms_config('RESEND_API_KEY'));
define('EMAIL_FROM', 'password@adit.shahdhairyah.in');
define('EMAIL_FROM_NAME', 'ADIT CMS');

// ---- Installer guard --------------------------------------------------
define('INSTALL_KEY', cms_config('ADIT_INSTALL_KEY'));
