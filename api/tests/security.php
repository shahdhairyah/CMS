<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('JWT_SECRET', str_repeat('t', 64));
define('JWT_ISSUER', 'adit-cms');
define('JWT_EXPIRY', 3600);
require __DIR__ . '/../helpers/JWT.php';
require __DIR__ . '/../helpers/DownloadToken.php';
function check($condition, string $label): void { if (!$condition) { fwrite(STDERR, "FAIL: $label\n"); exit(1); } echo "PASS: $label\n"; }
$token = JWT::generate(1, 'demo@example.test', 'student');
check(JWT::validate($token)['user_id'] === 1, 'valid JWT');
check(JWT::validate($token . 'x') === false, 'tampered JWT rejected');
check(JWT::validate('a.b.c') === false, 'malformed JWT rejected');
$download = DownloadToken::issue('material', 10, 1);
check(DownloadToken::validate($download)['id'] === 10, 'valid download token');
check(DownloadToken::validate(DownloadToken::issue('material', 10, 1, -1)) === null, 'expired download rejected');
check(DownloadToken::validate($download . '!') === null, 'malformed download rejected');
