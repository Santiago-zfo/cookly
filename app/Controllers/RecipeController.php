<?php
/**
 * app/Controllers/RecipeController.php
 */
final class RecipeController extends Controller
{
    private const ERROR_CSRF = 'La sesión ha caducado o el formulario no es válido. Recarga la página e inténtalo de nuevo.';
    private RecipeRepositoryInterface $recipes;

    public function __construct(?RecipeRepositoryInterface $recipes = null)
    {
        parent::__construct();
        $this->recipes = $recipes ?? new Recipe();
    }

    public function index(): void
    {
        Auth::requireLogin();
        $this->render('recipes/index', [
            'mis_recetas' => $this->recipes->listByUser((int) $_SESSION['id_usuario']),
        ], [
            'titulo'  => 'Mis recetas',
            'estilos' => ['public/css/recetas.css'],
        ]);
    }

    public function explorar(): void
    {
        Auth::requireLogin();
        $por_pagina = 6;
        $pagina_actual = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
        if ($pagina_actual < 1) $pagina_actual = 1;
        $total_recetas = $this->recipes->countPublic();
        $total_paginas = ceil($total_recetas / $por_pagina);
        $offset = ($pagina_actual - 1) * $por_pagina;
        $this->render('recipes/explorar', [
            'usuarioId'     => (int) $_SESSION['id_usuario'],
            'todas'         => $this->recipes->listPublic($por_pagina, $offset),
            'pagina_actual' => $pagina_actual,
            'total_paginas' => $total_paginas,
        ], ['titulo' => 'Explorar']);
    }

    public function crear(): void
    {
        Auth::requireLogin();
        $categorias = $this->recipes->categories();
        $error = '';
        $tiempoCantidad = 1;
        $tiempoUnidad = 'minuto';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tiempoCantidad = $_POST['tiempo_cantidad'] ?? 1;
            $tiempoUnidad = $_POST['tiempo_unidad'] ?? 'minuto';
            if (!is_scalar($tiempoCantidad) || is_bool($tiempoCantidad)) $tiempoCantidad = 1;
            if (!is_string($tiempoUnidad)) $tiempoUnidad = 'minuto';

            if (!Security::csrfValid($_POST['_csrf'] ?? null)) {
                $error = self::ERROR_CSRF;
            } else {
                $minutos = Recipe::convertTimeToMinutes($tiempoCantidad, $tiempoUnidad);
                if ($minutos === null) {
                    $error = 'Indica un tiempo de preparación válido: escribe una cantidad mayor que 0 y elige una unidad. El máximo permitido es un año.';
                } else {
                    $ings = [];
                    if (!empty($_POST['ing_nombre'])) {
                        foreach ($_POST['ing_nombre'] as $i => $nombre) {
                            if (trim((string)$nombre) === '') continue;
                            $cantidad = trim((string)($_POST['ing_cantidad'][$i] ?? ''));
                            if ($cantidad === '' || (float) $cantidad <= 0) $cantidad = 1;
                            $ings[] = [
                                'nombre'        => $nombre,
                                'cantidad'      => (float) $cantidad,
                                'unidad_medida' => $_POST['ing_unidad'][$i] ?? ''
                            ];
                        }
                    }
                    $datos = $_POST;
                    $datos['tiempo_preparacion'] = $minutos;
                    $datos['estado'] = 'Pendiente';
                    if ($this->recipes->save($datos, $ings)) {
                        Flash::set('exito', '¡Receta creada con éxito! Está pendiente de aprobación.');
                        $this->redirect($this->pagina('index.php'));
                    } else {
                        $error = 'Error al guardar la receta.';
                    }
                }
            }
        }

        $this->render('recipes/crear', [
            'categorias'     => $categorias,
            'error'          => $error,
            'tiempoCantidad' => $tiempoCantidad,
            'tiempoUnidad'   => $tiempoUnidad,
            'tiempoMinutos'  => Recipe::convertTimeToMinutes($tiempoCantidad, $tiempoUnidad) ?? 1,
        ], [
            'titulo'  => 'Nueva receta',
            'estilos' => ['public/css/recetas.css'],
        ]);
    }

    public function detalle(): void
    {
        Auth::requireLogin();
        $id = (int) ($_GET['id'] ?? 0);
        $r = $this->recipes->find($id);
        if (!$r) {
            $this->redirect($this->pagina('recetas.php'));
        }
        $esMia = ((int)$r['id_usuario'] === (int)$_SESSION['id_usuario']);
        if ($r['estado'] !== 'Aceptado' && !$esMia && !Auth::isAdmin()) {
            $this->redirect($this->pagina('recetas.php'));
        }
        $this->render('recipes/detalle', [
            'r'      => $r,
            'ings'   => $this->recipes->ingredients($id),
            'esMia'  => $esMia,
            'id'     => $id,
        ], [
            'titulo'  => $r['titulo'],
            'estilos' => ['public/css/recetas.css'],
        ]);
    }

    public function editar(): void
    {
        Auth::requireLogin();
        $id = (int) ($_GET['id'] ?? 0);
        $receta = $this->recipes->find($id);
        if (!$receta || (int)$receta['id_usuario'] !== (int)$_SESSION['id_usuario']) {
            $this->redirect($this->pagina('index.php'));
        }

        $categorias = $this->recipes->categories();
        $ings_db = $this->recipes->ingredients($id);
        $error = '';
        $tiempoInicial = Recipe::splitTimeFromMinutes((int)$receta['tiempo_preparacion']);
        $tiempoCantidad = $tiempoInicial['cantidad'];
        $tiempoUnidad = $tiempoInicial['unidad'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tiempoCantidad = $_POST['tiempo_cantidad'] ?? 1;
            $tiempoUnidad = $_POST['tiempo_unidad'] ?? 'minuto';
            if (!is_scalar($tiempoCantidad) || is_bool($tiempoCantidad)) $tiempoCantidad = 1;
            if (!is_string($tiempoUnidad)) $tiempoUnidad = 'minuto';

            if (!Security::csrfValid($_POST['_csrf'] ?? null)) {
                $error = self::ERROR_CSRF;
            } else {
                $minutos = Recipe::convertTimeToMinutes($tiempoCantidad, $tiempoUnidad);
                if ($minutos === null) {
                    $error = 'Indica un tiempo de preparación válido: escribe una cantidad mayor que 0 y elige una unidad. El máximo permitido es un año.';
                } else {
                    $ings = [];
                    if (!empty($_POST['ing_nombre'])) {
                        foreach ($_POST['ing_nombre'] as $i => $nombre) {
                            if (trim((string)$nombre) === '') continue;
                            $cantidad = trim((string)($_POST['ing_cantidad'][$i] ?? ''));
                            if ($cantidad === '' || (float) $cantidad <= 0) $cantidad = 1;
                            $ings[] = [
                                'nombre'        => $nombre,
                                'cantidad'      => (float) $cantidad,
                                'unidad_medida' => $_POST['ing_unidad'][$i] ?? ''
                            ];
                        }
                    }
                    $datos = $_POST;
                    $datos['tiempo_preparacion'] = $minutos;
                    if ($this->recipes->save($datos, $ings, $id)) {
                        Flash::set('exito', '¡Receta actualizada! Ha vuelto a estado Pendiente para revisión.');
                        $this->redirect($this->pagina('index.php'));
                    } else {
                        $error = 'Error al actualizar la receta.';
                    }
                }
            }
        }

        $this->render('recipes/editar', [
            'receta'         => $receta,
            'categorias'     => $categorias,
            'ings_db'        => $ings_db,
            'error'          => $error,
            'tiempoCantidad' => $tiempoCantidad,
            'tiempoUnidad'   => $tiempoUnidad,
            'tiempoMinutos'  => Recipe::convertTimeToMinutes($tiempoCantidad, $tiempoUnidad) ?? 1,
        ], [
            'titulo'  => 'Editar receta',
            'estilos' => ['public/css/recetas.css'],
        ]);
    }

    public function eliminar(): void
    {
        Auth::requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect($this->pagina('index.php'));
        }
        if (!Security::csrfValid($_POST['_csrf'] ?? null)) {
            Flash::set('error', 'No se pudo verificar la solicitud. La receta no se ha eliminado.');
            $this->redirect($this->pagina('index.php'));
        }
        $id = (int) ($_POST['id'] ?? 0);
        $r = $this->recipes->find($id);
        if ($r && (int)$r['id_usuario'] === (int)$_SESSION['id_usuario']) {
            $this->recipes->delete($id);
            Flash::set('exito', 'Receta eliminada correctamente.');
        }
        $this->redirect($this->pagina('index.php'));
    }

    public function buscarAjax(): void
    {
        Auth::requireLogin();
        header('Content-Type: application/json');
        $q = trim($_GET['q'] ?? '');
        if ($q === '') {
            echo json_encode(['html' => '']);
            return;
        }
        $resultados = $this->recipes->searchAjax($q);
        if (empty($resultados)) {
            echo json_encode(['html' => '<div class="empty-state" style="grid-column: 1/-1;"><p>😕 No se encontraron recetas para "' . htmlspecialchars($q) . '".</p></div>']);
            return;
        }
        $html = '';
        foreach ($resultados as $r) {
            $html .= $this->view->capture('recipes/_tarjeta_ajax', ['r' => $r]);
        }
        echo json_encode(['html' => $html]);
    }
}
