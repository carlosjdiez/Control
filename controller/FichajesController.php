<?php
declare(strict_types=1);

require_once __DIR__ . '/../model/FichajesModel.php';

final class FichajesController
{
    public static function index(): void
    {
        $title   = 'Fichajes';
        $current = 'fichajes';

        $m = new FichajesModel();
        $empleados = $m->empleadosActivos();

        // Leer filtros de la petición
        $q   = trim($_GET['q']  ?? '');
        $emp = (int)($_GET['emp'] ?? 0);
        $d1  = trim($_GET['d1'] ?? '');
        $d2  = trim($_GET['d2'] ?? '');
        $h1  = trim($_GET['h1'] ?? '');
        $h2  = trim($_GET['h2'] ?? '');

        // Si no se ha pasado ningun filtro, por defecto mostrar solo hoy
        if ($q === '' && $emp === 0 && $d1 === '' && $d2 === '' && $h1 === '' && $h2 === '') {
            $hoy = (new DateTime())->format('Y-m-d');
            $d1 = $hoy;
            $d2 = $hoy;
        }

        // Filtros mínimos
        $f = [
            'q'   => $q,
            'emp' => $emp,
            'd1'  => $d1,
            'd2'  => $d2,
            'h1'  => $h1,
            'h2'  => $h2,
        ];

        $rows = $m->filtrar($f);

        ob_start();
        require __DIR__ . '/../view/fichajes.view.php';
        $content = ob_get_clean();

        require __DIR__ . '/../view/layout.php';
    }
}
