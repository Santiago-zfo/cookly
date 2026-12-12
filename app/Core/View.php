<?php
/**
 * app/Core/View.php
 */
final class View
{
    private string $viewsPath;

    public function __construct(?string $viewsPath = null)
    {
        $this->viewsPath = $viewsPath ?? dirname(__DIR__) . '/Views';
    }

    public function render(string $vista, array $datos = [], array $layout = []): void
    {
        $titulo        = $layout['titulo'] ?? 'Cookly';
        $estilosPagina = $layout['estilos'] ?? [];
        $scriptsPagina = $layout['scripts'] ?? [];
        $claseBody     = $layout['cuerpo'] ?? '';

        extract($datos, EXTR_SKIP);

        $archivo = $this->viewsPath . '/' . ltrim($vista, '/') . '.php';
        if (!is_file($archivo)) {
            throw new RuntimeException('Vista no encontrada: ' . $archivo);
        }

        require $this->viewsPath . '/layouts/header.php';
        require $archivo;
        require $this->viewsPath . '/layouts/footer.php';
    }

    public function partial(string $vista, array $datos = []): void
    {
        extract($datos, EXTR_SKIP);
        $archivo = $this->viewsPath . '/' . ltrim($vista, '/') . '.php';
        if (!is_file($archivo)) {
            throw new RuntimeException('Vista no encontrada: ' . $archivo);
        }
        require $archivo;
    }

    public function capture(string $vista, array $datos = []): string
    {
        ob_start();
        $this->partial($vista, $datos);
        return (string) ob_get_clean();
    }
}
