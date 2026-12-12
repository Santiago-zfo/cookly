<?php
/**
 * app/Core/Logger.php
 */
final class Logger
{
    public static function log(string $mensaje, string $tipo = 'ERROR'): void
    {
        $directorio = dirname(__DIR__, 2) . '/logs';
        $archivo = $directorio . '/sistema.log';

        if (!is_dir($directorio)) {
            mkdir($directorio, 0755, true);
        }

        $fecha = date('Y-m-d H:i:s');
        $usuario = $_SESSION['correo_electronico'] ?? 'Invitado/Anónimo';
        $linea = "[$fecha] [$tipo] [$usuario] $mensaje" . PHP_EOL;
        file_put_contents($archivo, $linea, FILE_APPEND | LOCK_EX);
    }
}
