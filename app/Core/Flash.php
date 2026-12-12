<?php
/**
 * app/Core/Flash.php
 */
final class Flash
{
    public static function set(string $tipo, string $mensaje): void
    {
        $_SESSION['flash'] = ['tipo' => $tipo, 'mensaje' => $mensaje];
    }

    public static function render(): void
    {
        if (!isset($_SESSION['flash'])) {
            return;
        }
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);

        $clase = $flash['tipo'] === 'exito' ? 'exito' : 'error';
        echo "<div class='estado {$clase}' style='margin-bottom: 1.5rem; animation: slideUp 0.3s;'>"
            . htmlspecialchars($flash['mensaje'], ENT_QUOTES, 'UTF-8') . "</div>";
    }
}
