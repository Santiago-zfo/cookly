<?php
/**
 * app/Core/Auth.php
 */
final class Auth
{
    public static function check(): bool
    {
        return isset($_SESSION['id_usuario']);
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: ' . Path::page('Login.php'));
            exit;
        }
    }

    public static function isAdmin(): bool
    {
        return isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin';
    }

    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            header('Location: ' . Path::page('index.php'));
            exit;
        }
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }
        return [
            'id_usuario' => (int) $_SESSION['id_usuario'],
            'nombre'     => $_SESSION['nombre'] ?? '',
            'correo'     => $_SESSION['correo_electronico'] ?? '',
            'rol'        => $_SESSION['rol'] ?? 'usuario'
        ];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }
}
