<?php
// ---- Database ---------------------------------------------------------
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'adit_cms');
define('DB_USER', getenv('DB_USER') ?: '');
define('DB_PASS', getenv('DB_PASS') ?: '');

// ---- Auth -------------------------------------------------------------
define('JWT_SECRET', getenv('JWT_SECRET') ?: '');
define('JWT_ISSUER', 'adit-cms');
define('JWT_EXPIRY', 60 * 60 * 24);             // 24 hours

// ---- Web / CORS -------------------------------------------------------
define('FRONTEND_URL', getenv('FRONTEND_URL') ?: 'https://adit.shahdhairyah.in');
define('CORS_ORIGINS', array_merge([FRONTEND_URL], getenv('ADIT_ENV') === 'development' ? ['http://localhost:3000', 'http://localhost:5173'] : []));
define('IS_PRODUCTION', getenv('ADIT_ENV') !== 'development');

// ---- Uploads & paging -------------------------------------------------
define('UPLOAD_PATH', __DIR__ . '/../uploads');
define('MAX_FILE_SIZE', 5 * 1024 * 1024);       // 5 MB
define('DEFAULT_PAGE_SIZE', 20);
define('MAX_PAGE_SIZE', 100);

// ---- Cashfree Payments ------------------------------------------------
define('CASHFREE_APP_ID', getenv('CASHFREE_APP_ID') ?: '');
define('CASHFREE_SECRET_KEY', getenv('CASHFREE_SECRET_KEY') ?: '');
define('CASHFREE_ENV', getenv('CASHFREE_ENV') ?: 'sandbox'); // 'production' or 'sandbox'
define('CASHFREE_API_VERSION', '2023-08-01');

// Backward compatibility if needed
define('RAZORPAY_KEY_ID', '');
define('RAZORPAY_KEY_SECRET', '');

// ---- Email (Resend) ---------------------------------------------------
define('RESEND_API_KEY', getenv('RESEND_API_KEY') ?: '');
define('EMAIL_FROM', 'password@adit.shahdhairyah.in');
define('EMAIL_FROM_NAME', 'ADIT CMS');

// ---- Installer guard --------------------------------------------------
define('INSTALL_KEY', getenv('ADIT_INSTALL_KEY') ?: '');
