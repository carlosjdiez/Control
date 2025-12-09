<?php
declare(strict_types=1);
;
require_once __DIR__ . '/../model/DashboardModel.php';

final class DashboardController
{
    public static function show(): void
    {
        $title   = 'Dashboard';
        $current = 'inicio';

        $m       = new DashboardModel();
        $activos = $m->totalActivos();
        $dentro  = $m->activosEnCurso();
        $fuera   = max($activos - $dentro, 0);
        $incidencias = $m->incidencias();

        ob_start();
        require __DIR__ . '/../view/dashboard.view.php';
        $content = ob_get_clean();

        require __DIR__ . '/../view/layout.php';
    }
}
