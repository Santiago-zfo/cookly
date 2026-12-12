<?php
/**
 * app/Controllers/SystemController.php
 */
final class SystemController extends Controller
{
    public function logs(): void
    {
        Auth::requireAdmin();
        $rutaLog = Path::appRoot() . '/logs/sistema.log';
        $logs = [];
        if (file_exists($rutaLog)) {
            $lineas = file($rutaLog, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            $logs = array_reverse($lineas);
        }
        $this->render('pages/logs', ['logs' => $logs], ['titulo' => 'Registro de Logs']);
    }
}
