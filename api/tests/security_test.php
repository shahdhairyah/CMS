<?php
// Run: php api/tests/security_test.php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('JWT_SECRET', str_repeat('t', 48));
define('JWT_ISSUER', 'adit-cms');
define('JWT_EXPIRY', 3600);
require __DIR__ . '/../helpers/JWT.php';
require __DIR__ . '/../helpers/DownloadToken.php';
function check($condition, $name) {
    if (!$condition) { fwrite(STDERR, "FAIL: $name\n"); exit(1); }
    echo "PASS: $name\n";
}
function signedToken(array $claims): string {
    $encode = static function ($value) { return rtrim(strtr(base64_encode(json_encode($value)), '+/', '-_'), '='); };
    $body = $encode(['alg' => 'HS256', 'typ' => 'JWT']) . '.' . $encode($claims);
    return $body . '.' . rtrim(strtr(base64_encode(hash_hmac('sha256', $body, JWT_SECRET, true)), '+/', '-_'), '=');
}
$token = JWT::generate(1, 'test@example.invalid', 'student');
$claims = JWT::validate($token);
check(is_array($claims) && $claims['user_id'] === 1, 'valid JWT');
check(JWT::validate($token . 'x') === false, 'tampered JWT');
$expired = $claims; $expired['exp'] = time() - 1;
check(JWT::validate(signedToken($expired)) === false, 'expired JWT');
$missing = $claims; unset($missing['exp']);
check(JWT::validate(signedToken($missing)) === false, 'missing expiry rejected');
$wrong = $claims; $wrong['iss'] = 'other';
check(JWT::validate(signedToken($wrong)) === false, 'wrong issuer rejected');
$download = DownloadToken::issue('material', 12, 1);
check(DownloadToken::validate($download)['id'] === 12, 'valid download token');
check(DownloadToken::validate('bad-token') === null, 'invalid download token');
