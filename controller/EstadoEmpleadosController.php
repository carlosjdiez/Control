<?php
declare(strict_types=1);

require_once __DIR__ . '/../model/DashboardModel.php';

final class EstadoEmpleadosController
{
    public static function show(): void
    {
        $title   = 'Estado de empleados';
        // Para que en el menú siga resaltado "Inicio"
        $current = 'inicio';

        $m = new DashboardModel();

        // Listas detalladas, coherentes con activosEnCurso()
        $dentro = $m->empleadosDentro();
        $fuera  = $m->empleadosFuera();

        ob_start();
        require __DIR__ . '/../view/estado-empleados.view.php';
        $content = ob_get_clean();

        require __DIR__ . '/../view/layout.php';
    }
}
