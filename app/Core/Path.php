<?php
/**
 * app/Core/Path.php
 */
final class Path
{
    public const PAGES_DIR = '/public/pages/';

    public static function appRoot(): string
    {
        return dirname(__DIR__, 2);
    }

    public static function baseUrl(): string
    {
        $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $pos = strrpos($script, self::PAGES_DIR);
        if ($pos !== false) {
            return rtrim(substr($script, 0, $pos), '/\\');
        }
        return rtrim(str_replace('\\', '/', dirname($script)), '/\\');
    }

    public static function url(string $path = ''): string
    {
        $base = self::baseUrl();
        $path = ltrim(str_replace('\\', '/', $path), '/');
        return $path === '' ? $base : $base . '/' . $path;
    }

    public static function page(string $page = ''): string
    {
        return self::url('public/pages/' . ltrim($page, '/'));
    }

    public static function asset(string $path): string
    {
        return self::url('public/' . ltrim($path, '/'));
    }

    public static function media($url): string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return '';
        }
        if (preg_match('~^(?:[a-z][a-z0-9+.-]*:|//|/|#)~i', $url)) {
            return $url;
        }
        return self::url($url);
    }

    public static function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}
