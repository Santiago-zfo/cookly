<?php
/**
 * app/Core/Security.php
 */
final class Security
{
    public static function startSession(): void
    {
        if (session_status() !== PHP_SESSION_NONE) {
            return;
        }
        $cookieSesion = session_get_cookie_params();
        session_set_cookie_params([
            'lifetime' => $cookieSesion['lifetime'],
            'path'     => $cookieSesion['path'],
            'domain'   => $cookieSesion['domain'],
            'secure'   => $cookieSesion['secure'],
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function csrfField(): string
    {
        return '<input type="hidden" name="_csrf" value="'
            . htmlspecialchars(self::csrfToken(), ENT_QUOTES, 'UTF-8') . '">';
    }

    public static function csrfValid($token): bool
    {
        return is_string($token)
            && $token !== ''
            && !empty($_SESSION['csrf_token'])
            && is_string($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }

    public static function csrfRotate(): void
    {
        unset($_SESSION['csrf_token']);
    }
}
