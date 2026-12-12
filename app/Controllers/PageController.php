<?php
/**
 * app/Controllers/PageController.php
 * Páginas públicas informativas y documentación.
 */
final class PageController extends Controller
{
    public function manual(): void
    {
        Auth::requireLogin();
        $this->render('pages/manual', [], [
            'titulo'  => 'Manual de Usuario',
            'estilos' => ['public/css/manual.css'],
        ]);
    }

    public function anexos(): void
    {
        Auth::requireLogin();
        $this->render('pages/anexos', [], ['titulo' => 'Anexos']);
    }

    public function video(): void
    {
        Auth::requireLogin();
        $this->render('pages/video', [], ['titulo' => 'Video de Presentación']);
    }

    public function notFound(): void
    {
        http_response_code(404);
        $this->render('pages/404', [], ['titulo' => '404 - Página no encontrada']);
    }
}
