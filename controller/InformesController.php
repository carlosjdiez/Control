<?php
declare(strict_types=1);

require_once __DIR__ . '/../model/FichajesModel.php';

final class InformesController
{
    public static function index(): void
    {
        $title   = 'Informes';
        $current = 'informes';

        $m = new FichajesModel();

        // Empleados activos para el selector
        $empleados = $m->empleadosActivos();

        // Filtros (solo para repintar UI y preparar la URL de PDF)
        $f = [
            'q'   => trim($_GET['q'] ?? ''),
            'emp' => (int)($_GET['emp'] ?? 0),
            'd1'  => trim($_GET['d1'] ?? ''),
            'd2'  => trim($_GET['d2'] ?? ''),
            'h1'  => trim($_GET['h1'] ?? ''),
            'h2'  => trim($_GET['h2'] ?? ''),
            'excluir_anulados' => (isset($_GET['excluir_anulados']) && $_GET['excluir_anulados'] === '1') ? 1 : 0,
        ];

        // URL al generador PDF con los filtros
        $q = $f;
        $q['format'] = 'pdf';
        $pdfUrl = '/Control/informes_pdf.php?' . http_build_query($q);

        ob_start();
        require __DIR__ . '/../view/informes.view.php';
        $content = ob_get_clean();

        require __DIR__ . '/../view/layout.php';
    }
}
