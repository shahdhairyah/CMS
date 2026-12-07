<?php
/**
 * ADIT CMS - JWT Helper
 * 
 * Simple JWT implementation for authentication
 */

class JWT {

    public static function generate($userId, $email, $role) {
        if (!defined('JWT_SECRET') || strlen(JWT_SECRET) < 32) {
            throw new RuntimeException('Authentication is not configured');
        }
        $header = self::base64UrlEncode(json_encode([
            'typ' => 'JWT',
            'alg' => 'HS256'
        ]));

        $payload = self::base64UrlEncode(json_encode([
            'iss' => JWT_ISSUER,
            'iat' => time(),
            'exp' => time() + JWT_EXPIRY,
            'user_id' => $userId,
            'email' => $email,
            'role' => $role
        ]));

        $signature = self::base64UrlEncode(
            hash_hmac('sha256', "{$header}.{$payload}", JWT_SECRET, true)
        );

        return "{$header}.{$payload}.{$signature}";
    }

    public static function validate($token) {
        if (!defined('JWT_SECRET') || strlen(JWT_SECRET) < 32 || !is_string($token)) {
            return false;
        }
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return false;
        }

        [$header, $payload, $signature] = $parts;

        // Verify signature
        $expectedSignature = self::base64UrlEncode(
            hash_hmac('sha256', "{$header}.{$payload}", JWT_SECRET, true)
        );

        if (!hash_equals($expectedSignature, $signature)) {
            return false;
        }

        $payloadData = json_decode(self::base64UrlDecode($payload), true);

        $headerData = json_decode(self::base64UrlDecode($header), true);
        if (!is_array($headerData) || ($headerData['alg'] ?? null) !== 'HS256' ||
            !is_array($payloadData) || ($payloadData['iss'] ?? null) !== JWT_ISSUER ||
            !isset($payloadData['iat'], $payloadData['exp'], $payloadData['user_id'], $payloadData['email'], $payloadData['role']) ||
            !is_int($payloadData['iat']) || !is_int($payloadData['exp']) ||
            $payloadData['iat'] > time() + 60 || $payloadData['exp'] <= time() ||
            $payloadData['exp'] <= $payloadData['iat'] ||
            !filter_var($payloadData['user_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ||
            !is_string($payloadData['email']) ||
            !in_array($payloadData['role'], ['admin', 'hod', 'faculty', 'student', 'librarian'], true)) {
            return false;
        }

        return $payloadData;
    }

    public static function getPayload($token) {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }
        return json_decode(self::base64UrlDecode($parts[1]), true);
    }

    public static function getUserIdFromToken($token) {
        $payload = self::getPayload($token);
        return $payload ? $payload['user_id'] ?? null : null;
    }

    public static function getRoleFromToken($token) {
        $payload = self::getPayload($token);
        return $payload ? $payload['role'] ?? null : null;
    }

    private static function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function base64UrlDecode($data) {
        return base64_decode(strtr($data, '-_', '+/'), true);
    }
}
