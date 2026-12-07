<?php
$aditLocal = is_file(__DIR__ . '/local.php') ? require __DIR__ . '/local.php' : [];
if (!is_array($aditLocal)) { $aditLocal = []; }
function adit_setting(string $name, string $default = ''): string {
    global $aditLocal;
    $value = getenv($name);
    return $value !== false ? $value : (string) ($aditLocal[$name] ?? $default);
}
// ---- Database ---------------------------------------------------------
define('DB_HOST', adit_setting('DB_HOST', '127.0.0.1'));
define('DB_PORT', adit_setting('DB_PORT', '3306'));
define('DB_NAME', adit_setting('DB_NAME', 'adit_cms'));
define('DB_USER', adit_setting('DB_USER', 'root'));
define('DB_PASS', adit_setting('DB_PASS'));

// ---- Auth -------------------------------------------------------------
define('JWT_SECRET', adit_setting('JWT_SECRET'));
define('JWT_ISSUER', 'adit-cms');
define('JWT_EXPIRY', 60 * 60 * 24);             // 24 hours

// ---- Web / CORS -------------------------------------------------------
define('FRONTEND_URL', adit_setting('FRONTEND_URL', 'https://adit.shahdhairyah.in'));
define('CORS_ORIGINS', array_values(array_filter(array_map('trim', explode(',', adit_setting('CORS_ORIGINS', FRONTEND_URL))))));
define('IS_PRODUCTION', adit_setting('APP_ENV', 'production') === 'production');

// ---- Uploads & paging -------------------------------------------------
define('UPLOAD_PATH', __DIR__ . '/../uploads');
define('MAX_FILE_SIZE', 5 * 1024 * 1024);       // 5 MB
define('DEFAULT_PAGE_SIZE', 20);
define('MAX_PAGE_SIZE', 100);

// ---- Cashfree Payments ------------------------------------------------
define('CASHFREE_APP_ID', adit_setting('CASHFREE_APP_ID'));
define('CASHFREE_SECRET_KEY', adit_setting('CASHFREE_SECRET_KEY'));
define('CASHFREE_ENV', adit_setting('CASHFREE_ENV', 'sandbox')); // 'production' or 'sandbox'
define('CASHFREE_API_VERSION', '2023-08-01');

// Backward compatibility if needed
define('RAZORPAY_KEY_ID', '');
define('RAZORPAY_KEY_SECRET', '');

// ---- Email (Resend) ---------------------------------------------------
define('RESEND_API_KEY', adit_setting('RESEND_API_KEY'));
define('EMAIL_FROM', 'password@adit.shahdhairyah.in');
define('EMAIL_FROM_NAME', 'ADIT CMS');

// ---- Installer guard --------------------------------------------------
define('INSTALL_KEY', adit_setting('ADIT_INSTALL_KEY'));
