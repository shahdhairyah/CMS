<?php
// ---- Database ---------------------------------------------------------
define('DB_HOST', getenv('DB_HOST') ?: 'sql306.infinityfree.com');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'if0_41037297_adit');
define('DB_USER', getenv('DB_USER') ?: 'if0_41037297');
define('DB_PASS', getenv('DB_PASS') ?: 'QWZJ6jsdiOszKdA');

// ---- Auth -------------------------------------------------------------
define('JWT_SECRET', getenv('JWT_SECRET') ?: 'f1c7ac74164645ce704e86ae1a0466454257f5a9f493f3bb5c1d822e6b818fd1');
define('JWT_ISSUER', 'adit-cms');
define('JWT_EXPIRY', 60 * 60 * 24);             // 24 hours

// ---- Web / CORS -------------------------------------------------------
define('FRONTEND_URL', getenv('FRONTEND_URL') ?: 'https://adit.shahdhairyah.in');
define('CORS_ORIGINS', array_values(array_unique(array_filter(array_map('trim', explode(',', getenv('CORS_ORIGINS') ?: FRONTEND_URL))))));
define('IS_PRODUCTION', getenv('APP_ENV') !== 'development');

// ---- Uploads & paging -------------------------------------------------
define('UPLOAD_PATH', __DIR__ . '/../uploads');
define('MAX_FILE_SIZE', 5 * 1024 * 1024);       // 5 MB
define('DEFAULT_PAGE_SIZE', 20);
define('MAX_PAGE_SIZE', 100);

// ---- Cashfree Payments ------------------------------------------------
define('CASHFREE_APP_ID', getenv('CASHFREE_APP_ID') ?: '');
define('CASHFREE_SECRET_KEY', getenv('CASHFREE_SECRET_KEY') ?: '');
define('CASHFREE_ENV', getenv('CASHFREE_ENV') ?: 'production'); // 'production' or 'sandbox'
define('CASHFREE_API_VERSION', '2023-08-01');

// Backward compatibility if needed
define('RAZORPAY_KEY_ID', '');
define('RAZORPAY_KEY_SECRET', '');

// ---- Email (Resend) ---------------------------------------------------
define('RESEND_API_KEY', getenv('RESEND_API_KEY') ?: "");
define('EMAIL_FROM', getenv('EMAIL_FROM') ?: '');
define('EMAIL_FROM_NAME', 'ADIT CMS');

// ---- Installer guard --------------------------------------------------
define('INSTALL_KEY', getenv('ADIT_INSTALL_KEY') ?: "");
