<?php
/**
 * app/Controllers/ReportController.php
 */
final class ReportController extends Controller
{
    private Recipe $recipes;

    public function __construct()
    {
        parent::__construct();
        $this->recipes = new Recipe();
    }

    public function index(): void
    {
        Auth::requireLogin();
        $this->render('reports/index', [
            'stats'    => $this->recipes->generalStats(),
            'es_admin' => Auth::isAdmin(),
        ], [
            'titulo'  => 'Reportes y Estadísticas',
            'estilos' => ['public/css/reportes.css'],
        ]);
    }

    public function excel(): void
    {
        Auth::requireAdmin();
        $stats = $this->recipes->generalStats();
        header("Content-Type: application/vnd.ms-excel; charset=utf-8");
        header("Content-Disposition: attachment; filename=Reporte_Cookly_" . date('Y-m-d') . ".xls");
        header("Pragma: no-cache");
        header("Expires: 0");
        $this->view->partial('reports/excel', ['stats' => $stats]);
    }
}
