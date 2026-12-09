<?php
/**
 * app/Core/Controller.php
 */
abstract class Controller
{
    protected View $view;

    public function __construct()
    {
        $this->view = new View();
    }

    protected function render(string $vista, array $datos = [], array $layout = []): void
    {
        $this->view->render($vista, $datos, $layout);
    }

    protected function redirect(string $url, int $codigo = 302): void
    {
        header('Location: ' . $url, true, $codigo);
        exit;
    }

    protected function pagina(string $archivo): string
    {
        return Path::page($archivo);
    }
}
