<?php


declare(strict_types=1);

require_once __DIR__ . '/../model/CalendarModel.php';

final class CalendarController
{
    public static function show(): void
    {
        $title   = 'Calendario (Festivos)';
        $current = 'calendario';

        $m = new CalendarModel();

        $ok = null;
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? 'create';
            $fecha  = trim((string)($_POST['fecha'] ?? ''));

            if ($fecha === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
                $error = "Indica una fecha válida (YYYY-MM-DD).";
            } else {
                if ($action === 'create') {
                    $insertados = $m->crearFestivoParaTodos($fecha);
                    $ok = "Festivo creado para {$insertados} empleado(s) el {$fecha}.";
                } elseif ($action === 'delete') {
                    $ok = $m->eliminarFestivoPorFecha($fecha)
                        ? "Festivo eliminado para la fecha {$fecha}."
                        : "No se pudo eliminar el festivo.";
                }
            }
        }

        $festivos = $m->listarFechasFestivo();

        // Render vista
        ob_start();
        require __DIR__ . '/../view/calendar.view.php';
        $content = ob_get_clean();

        require __DIR__ . '/../view/layout.php';
    }
}
