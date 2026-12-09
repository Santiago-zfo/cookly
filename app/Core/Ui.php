<?php
/**
 * app/Core/Ui.php
 */
final class Ui
{
    public static function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    public static function icon(string $name): string
    {
        $paths = [
            'home'    => '<path d="m3 10 9-7 9 7v10H3z"/><path d="M9 20v-7h6v7"/>',
            'search'  => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/>',
            'plus'    => '<path d="M12 5v14M5 12h14"/>',
            'shield'  => '<path d="m12 3 8 3v6c0 5-8 9-8 9s-8-4-8-9V6z"/><path d="m8 12 3 3 5-6"/>',
            'book'    => '<path d="M12 5v16M12 5C8 2 3 4 3 4v15s5-2 9 2c4-4 9-2 9-2V4s-5-2-9 1Z"/>',
            'folder'  => '<path d="M4 4h6l2 3h8v12H4z"/>',
            'chevron' => '<path d="m6 9 6 6 6-6"/>',
            'menu'    => '<path d="M4 6h16M4 12h16M4 18h16"/>',
            'user'    => '<circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/>',
            'logout'  => '<path d="M9 3H4v18h5M13 7l5 5-5 5M8 12h12"/>',
            'chart'   => '<path d="M4 3v18h17M8 16v-5M13 16V7M18 16V4"/>',
            'logs'    => '<path d="M6 3h9l4 4v14H6zM14 3v5h5M9 12h7M9 16h7"/>',
            'video'   => '<rect x="3" y="4" width="18" height="16" rx="3"/><path d="m10 8 6 4-6 4z"/>',
        ];
        return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
            . ($paths[$name] ?? $paths['home']) . '</svg>';
    }
}
