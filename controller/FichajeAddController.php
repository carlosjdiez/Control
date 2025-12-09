<?php
declare(strict_types=1);

require_once __DIR__ . '/../model/FichajesModel.php';

final class FichajeAddController
{
    public static function show(): void
    {
        $title   = 'Nuevo fichaje';
        $current = 'fichajes';

        $m = new FichajesModel();
        $empleados = $m->empleadosActivos();

        $allowedObs = [
            'IT (baja médica)',
            'Vacaciones',
            'Olvido de fichaje'
        ];

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $empleadoId  = (int)($_POST['empleado_id'] ?? 0);
            $entrada     = trim($_POST['entrada'] ?? '');
            $salida      = trim($_POST['salida'] ?? '');
            $observacion = trim($_POST['observacion'] ?? '');

            if ($empleadoId <= 0) {
                $error = "Debes seleccionar un empleado.";
            } elseif (!in_array($observacion, $allowedObs, true)) {
                $error = "Observación no válida.";
            } elseif ($entrada === '' && $observacion === 'Olvido de fichaje') {
                $error = "Entrada obligatoria en olvido de fichaje.";
            }

            if (!$error) {
                if ($m->insertManual($empleadoId, $entrada, $salida, $observacion)) {
                    header('Location: /Control/fichajes.php?add=1');
                    exit;
                }
                $error = "No se pudo guardar el fichaje.";
            }
        }

        ob_start();
        require __DIR__ . '/../view/fichaje-add.view.php';
        $content = ob_get_clean();
        require __DIR__ . '/../view/layout.php';
    }
}
