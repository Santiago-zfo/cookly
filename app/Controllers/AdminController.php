<?php
/**
 * app/Controllers/AdminController.php
 * Panel de administración y edición administrativa de recetas.
 */
final class AdminController extends Controller
{
    private AdminRecipeServiceInterface $admin;

    public function __construct(?AdminRecipeServiceInterface $admin = null)
    {
        parent::__construct();
        $this->admin = $admin ?? new AdminRecipeService();
    }

    public function index(): void
    {
        Auth::requireAdmin();

        if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'POST'], true)) {
            http_response_code(405);
            header('Allow: GET, POST');
            exit('Método no permitido.');
        }

        $filtros = AdminRecipeService::filters($_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET);
        $error = '';
        $confirmacion = null;
        $flash = AdminRecipeService::takeFlash();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                AdminRecipeService::checkToken($_POST['_csrf'] ?? null);
                $id = AdminRecipeService::id($_POST['id_receta'] ?? 0);
                $accion = AdminRecipeService::str($_POST['accion'] ?? '');
                if ($accion === 'estado') {
                    $this->admin->changeState($id, AdminRecipeService::str($_POST['nuevo_estado'] ?? ''), AdminRecipeService::str($_POST['version'] ?? ''));
                    AdminRecipeService::flash('El estado de la receta se actualizó correctamente.');
                    $this->redirect(AdminRecipeService::url($filtros), 303);
                } elseif ($accion === 'solicitar_eliminacion') {
                    $confirmacion = $this->admin->prepareDelete($id);
                } elseif ($accion === 'eliminar') {
                    $this->admin->delete($id, AdminRecipeService::str($_POST['confirmacion'] ?? ''));
                    AdminRecipeService::flash('La receta se eliminó correctamente.');
                    $this->redirect(AdminRecipeService::url($filtros), 303);
                } else {
                    throw new InvalidArgumentException('La acción no es válida.');
                }
            } catch (DomainException $e) {
                http_response_code(403);
                $error = $e->getMessage();
            } catch (InvalidArgumentException $e) {
                http_response_code(400);
                $error = $e->getMessage();
            } catch (Throwable $e) {
                http_response_code(500);
                error_log('[Cookly Admin] ' . $e->getMessage());
                $error = 'No se pudo completar la operación. El cambio no se ha confirmado; vuelve a intentarlo o consulta al responsable.';
            }
        }

        $stats = $this->admin->statistics();
        $catalogos = $this->admin->catalogs();
        $listado = $this->admin->listing($filtros);
        $filtros = $listado['filtros'];

        $this->render('admin/index', [
            'filtros'      => $filtros,
            'error'        => $error,
            'confirmacion' => $confirmacion,
            'flash'        => $flash,
            'stats'        => $stats,
            'catalogos'    => $catalogos,
            'listado'      => $listado,
        ], [
            'titulo'  => 'Administrar recetas',
            'estilos' => ['public/css/admin.css'],
            'scripts' => ['public/JS/admin.js'],
            'cuerpo'  => 'cookly-admin-body',
        ]);
    }

    public function editarReceta(): void
    {
        Auth::requireAdmin();

        if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'POST'], true)) {
            http_response_code(405);
            header('Allow: GET, POST');
            exit('Método no permitido.');
        }

        $id = AdminRecipeService::id($_GET['id'] ?? 0);
        $receta = $this->admin->recipe($id);
        if (!$receta) {
            http_response_code(404);
            $this->render('admin/no_disponible', [], [
                'titulo'  => 'Receta no encontrada',
                'estilos' => ['public/css/admin.css'],
                'cuerpo'  => 'cookly-admin-body',
            ]);
            return;
        }

        $ingredientes = $this->admin->ingredients($id);
        $form = $receta;
        $formIngs = $ingredientes;
        $version = AdminRecipeService::signature($receta, $ingredientes);
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            foreach (['titulo', 'descripcion', 'instrucciones', 'dificultad', 'estado', 'imagen_url', 'id_categoria', 'tiempo_preparacion', 'porciones'] as $k) {
                $form[$k] = AdminRecipeService::str($_POST[$k] ?? '');
            }
            $version = AdminRecipeService::str($_POST['version'] ?? '');
            if (is_array($_POST['ing_nombre'] ?? null) && count($_POST['ing_nombre']) <= 100) {
                $formIngs = [];
                foreach ($_POST['ing_nombre'] as $k => $name) {
                    $formIngs[] = [
                        'nombre'        => AdminRecipeService::str($name),
                        'cantidad'      => AdminRecipeService::str($_POST['ing_cantidad'][$k] ?? ''),
                        'unidad_medida' => AdminRecipeService::str($_POST['ing_unidad'][$k] ?? 'gramos')
                    ];
                }
            }
            try {
                AdminRecipeService::checkToken($_POST['_csrf'] ?? null);
                $data = $this->admin->validateRecipe($_POST);
                $this->admin->saveRecipe($id, $data, $version, $_FILES);
                AdminRecipeService::flash('La receta se actualizó correctamente. Se conservó su autor y se aplicó el estado seleccionado.');
                $this->redirect($this->pagina('admin.php'), 303);
            } catch (DomainException $e) {
                http_response_code(403);
                $error = $e->getMessage();
            } catch (InvalidArgumentException $e) {
                http_response_code(400);
                $error = $e->getMessage();
            } catch (Throwable $e) {
                http_response_code(500);
                error_log('[Cookly Admin Edit] ' . $e->getMessage());
                $error = 'No se pudo guardar la receta. Revisa los datos o vuelve a intentarlo. Los cambios no se han confirmado.';
            }
        }

        $this->render('admin/editar', [
            'id'          => $id,
            'receta'      => $receta,
            'form'        => $form,
            'formIngs'    => $formIngs,
            'version'     => $version,
            'error'       => $error,
            'catalogos'   => $this->admin->catalogs(),
        ], [
            'titulo'  => 'Editar receta como administrador',
            'estilos' => ['public/css/admin.css'],
            'cuerpo'  => 'cookly-admin-body',
        ]);
    }
}
