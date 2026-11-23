<?php
/**
 * app/Controllers/RecipeController.php
 * Mis recetas, exploración, alta/edición/baja y búsqueda AJAX.
 */
final class RecipeController extends Controller
{
    /** Mensaje común cuando el token CSRF no coincide. */
    private const ERROR_CSRF = 'La sesión ha caducado o el formulario no es válido. Recarga la página e inténtalo de nuevo.';

    /** index.php — recetas del usuario autenticado. */
    public function index(): void
    {
        requerirLogin();

        $this->render('recipes/index', [
            'mis_recetas' => listar_mis_recetas($_SESSION['id_usuario']),
        ], [
            'titulo'  => 'Mis recetas',
            'estilos' => ['public/css/recetas.css'],
        ]);
    }

    /** recetas.php — exploración paginada. */
    public function explorar(): void
    {
        requerirLogin();

        $por_pagina = 6;
        $pagina_actual = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
        if ($pagina_actual < 1) $pagina_actual = 1;

        $total_recetas = contar_todas_las_recetas();
        $total_paginas = ceil($total_recetas / $por_pagina);
        $offset = ($pagina_actual - 1) * $por_pagina;

        $this->render('recipes/explorar', [
            'usuarioId'     => (int) $_SESSION['id_usuario'],
            'todas'         => listar_todas_las_recetas($por_pagina, $offset),
            'pagina_actual' => $pagina_actual,
            'total_paginas' => $total_paginas,
        ], ['titulo' => 'Explorar']);
    }

    /** receta_crear.php */
    public function crear(): void
    {
        requerirLogin();

        $categorias = listar_categorias();
        $error = '';
        $tiempoCantidad = 1;
        $tiempoUnidad = 'minuto';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tiempoCantidad = $_POST['tiempo_cantidad'] ?? 1;
            $tiempoUnidad = $_POST['tiempo_unidad'] ?? 'minuto';

            if (!is_scalar($tiempoCantidad) || is_bool($tiempoCantidad)) {
                $tiempoCantidad = 1;
            }
            if (!is_string($tiempoUnidad)) {
                $tiempoUnidad = 'minuto';
            }

            if (!csrf_valid($_POST['_csrf'] ?? null)) {
                $error = self::ERROR_CSRF;
            } else {
                $minutos = convertir_tiempo_preparacion($tiempoCantidad, $tiempoUnidad);

                if ($minutos === null) {
                    $error = 'Indica un tiempo de preparación válido: escribe una cantidad mayor que 0 y elige una unidad. El máximo permitido es un año.';
                } else {
                    $ings = [];
                    if (!empty($_POST['ing_nombre'])) {
                        foreach ($_POST['ing_nombre'] as $i => $nombre) {
                            if (trim($nombre) === '') continue;

                            $cantidad = trim($_POST['ing_cantidad'][$i]);
                            if ($cantidad === '' || (float) $cantidad <= 0) {
                                $cantidad = 1;
                            }

                            $ings[] = [
                                'nombre'        => $nombre,
                                'cantidad'      => (float) $cantidad,
                                'unidad_medida' => $_POST['ing_unidad'][$i]
                            ];
                        }
                    }

                    $datos = $_POST;
                    $datos['tiempo_preparacion'] = $minutos;
                    $datos['estado'] = 'Pendiente';

                    if (guardar_receta($datos, $ings)) {
                        set_flash_message('exito', '¡Receta creada con éxito! Está pendiente de aprobación.');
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
            'tiempoMinutos'  => convertir_tiempo_preparacion($tiempoCantidad, $tiempoUnidad) ?? 1,
        ], [
            'titulo'  => 'Nueva receta',
            'estilos' => ['public/css/recetas.css'],
        ]);
    }

    /** receta_detalle.php */
    public function detalle(): void
    {
        requerirLogin();

        $id = (int) ($_GET['id'] ?? 0);
        $r = obtener_receta($id);
        if (!$r) {
            $this->redirect($this->pagina('recetas.php'));
        }

        // Si la receta NO está aceptada, solo el dueño o el admin pueden verla.
        $esMia = ($r['id_usuario'] == $_SESSION['id_usuario']);
        if ($r['estado'] !== 'Aceptado' && !$esMia && !esAdmin()) {
            $this->redirect($this->pagina('recetas.php'));
        }

        $this->render('recipes/detalle', [
            'r'      => $r,
            'ings'   => obtener_ingredientes_receta($id),
            'esMia'  => $esMia,
            'id'     => $id,
        ], [
            'titulo'  => $r['titulo'],
            'estilos' => ['public/css/recetas.css'],
        ]);
    }

    /** receta_editar.php */
    public function editar(): void
    {
        requerirLogin();

        $id = (int) ($_GET['id'] ?? 0);
        $receta = obtener_receta($id);
        if (!$receta || $receta['id_usuario'] != $_SESSION['id_usuario']) {
            $this->redirect($this->pagina('index.php'));
        }

        $categorias = listar_categorias();
        $ings_db = obtener_ingredientes_receta($id);
        $error = '';

        $tiempoInicial = desglosar_tiempo_preparacion($receta['tiempo_preparacion']);
        $tiempoCantidad = $tiempoInicial['cantidad'];
        $tiempoUnidad = $tiempoInicial['unidad'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tiempoCantidad = $_POST['tiempo_cantidad'] ?? 1;
            $tiempoUnidad = $_POST['tiempo_unidad'] ?? 'minuto';

            if (!is_scalar($tiempoCantidad) || is_bool($tiempoCantidad)) {
                $tiempoCantidad = 1;
            }
            if (!is_string($tiempoUnidad)) {
                $tiempoUnidad = 'minuto';
            }

            if (!csrf_valid($_POST['_csrf'] ?? null)) {
                $error = self::ERROR_CSRF;
            } else {
                $minutos = convertir_tiempo_preparacion($tiempoCantidad, $tiempoUnidad);

                if ($minutos === null) {
                    $error = 'Indica un tiempo de preparación válido: escribe una cantidad mayor que 0 y elige una unidad. El máximo permitido es un año.';
                } else {
                    $ings = [];
                    if (!empty($_POST['ing_nombre'])) {
                        foreach ($_POST['ing_nombre'] as $i => $nombre) {
                            if (trim($nombre) === '') continue;

                            $cantidad = trim($_POST['ing_cantidad'][$i]);
                            if ($cantidad === '' || (float) $cantidad <= 0) {
                                $cantidad = 1;
                            }

                            $ings[] = [
                                'nombre'        => $nombre,
                                'cantidad'      => (float) $cantidad,
                                'unidad_medida' => $_POST['ing_unidad'][$i]
                            ];
                        }
                    }

                    $datos = $_POST;
                    $datos['tiempo_preparacion'] = $minutos;

                    if (guardar_receta($datos, $ings, $id)) {
                        set_flash_message('exito', '¡Receta actualizada! Ha vuelto a estado Pendiente para revisión.');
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
            'tiempoMinutos'  => convertir_tiempo_preparacion($tiempoCantidad, $tiempoUnidad) ?? 1,
        ], [
            'titulo'  => 'Editar receta',
            'estilos' => ['public/css/recetas.css'],
        ]);
    }

    /** receta_eliminar.php — solo POST autenticado y con token CSRF. */
    public function eliminar(): void
    {
        requerirLogin();

        // Un enlace GET (o un formulario de otro sitio) nunca debe borrar.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect($this->pagina('index.php'));
        }

        if (!csrf_valid($_POST['_csrf'] ?? null)) {
            set_flash_message('error', 'No se pudo verificar la solicitud. La receta no se ha eliminado.');
            $this->redirect($this->pagina('index.php'));
        }

        $id = (int) ($_POST['id'] ?? 0);
        $r = obtener_receta($id);

        if ($r && $r['id_usuario'] == $_SESSION['id_usuario']) {
            eliminar_receta($id);
            set_flash_message('exito', 'Receta eliminada correctamente.');
        }

        $this->redirect($this->pagina('index.php'));
    }

    /** ajax_buscar.php — respuesta JSON para el buscador. */
    public function buscarAjax(): void
    {
        requerirLogin();

        header('Content-Type: application/json');

        $q = trim($_GET['q'] ?? '');
        if ($q === '') {
            echo json_encode(['html' => '']);
            return;
        }

        $resultados = buscar_recetas_ajax($q);
        if (empty($resultados)) {
            echo json_encode(['html' => '<div class="empty-state" style="grid-column: 1/-1;"><p>🔍 No se encontraron recetas para "' . htmlspecialchars($q) . '".</p></div>']);
            return;
        }

        $html = '';
        foreach ($resultados as $r) {
            $html .= $this->view->capture('recipes/_tarjeta_ajax', ['r' => $r]);
        }

        echo json_encode(['html' => $html]);
    }
}
