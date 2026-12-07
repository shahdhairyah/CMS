<?php
define('JWT_SECRET', str_repeat('test-only-secret-', 3));
define('JWT_ISSUER', 'adit-cms');
define('JWT_EXPIRY', 3600);
require __DIR__ . '/../api/helpers/JWT.php';
function check($condition, $message) {
    if (!$condition) { fwrite(STDERR, $message . PHP_EOL); exit(1); }
}
function signed(array $claims, string $alg = 'HS256'): string {
    $enc = static function ($value) { return rtrim(strtr(base64_encode($value), '+/', '-_'), '='); };
    $h = $enc(json_encode(['alg' => $alg, 'typ' => 'JWT']));
    $p = $enc(json_encode($claims));
    return "$h.$p." . $enc(hash_hmac('sha256', "$h.$p", JWT_SECRET, true));
}
$token = JWT::generate(1, 'test@example.com', 'student');
check(JWT::validate($token)['user_id'] === 1, 'Valid token rejected');
check(JWT::validate($token . 'x') === false, 'Tampered token accepted');
$claims = JWT::validate($token);
foreach (['exp', 'iss', 'iat', 'user_id', 'role'] as $key) {
    $bad = $claims; unset($bad[$key]);
    check(JWT::validate(signed($bad)) === false, "Missing claim accepted: $key");
}
$bad = $claims; $bad['exp'] = time() - 1;
check(JWT::validate(signed($bad)) === false, 'Expired token accepted');
$bad = $claims; $bad['iss'] = 'other';
check(JWT::validate(signed($bad)) === false, 'Wrong issuer accepted');
check(JWT::validate(signed($claims, 'none')) === false, 'Wrong algorithm accepted');
echo "JWT regression checks passed\n";
