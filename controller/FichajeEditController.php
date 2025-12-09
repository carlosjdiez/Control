<?php
declare(strict_types=1);

require_once __DIR__ . '/../model/FichajesModel.php';

final class FichajeEditController
{
    public static function edit(): void
    {
        $title   = 'Editar fichaje';
        $current = 'fichajes';

        $m  = new FichajesModel();
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) { http_response_code(400); echo 'ID inválido'; exit; }

        $row = $m->getById($id);
        if (!$row) { http_response_code(404); echo 'Fichaje no encontrado'; exit; }

        $allowedObs = ['Error en fichaje','Anulado / no computable'];
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $entradaLocal = trim((string)($_POST['entrada'] ?? ''));
            $salidaLocal  = trim((string)($_POST['salida'] ?? ''));
            $observacion  = trim((string)($_POST['observacion'] ?? ''));

            if (!in_array($observacion, $allowedObs, true)) {
                $error = 'Observación obligatoria.';
            } else {
                if ($observacion === 'Anulado / no computable') {
                    // Solo observación
                    if ($m->setObservacion($id, $observacion)) {
                        header('Location: /Control/fichajes.php?upd=1');
                        exit;
                    }
                    $error = 'No se pudo guardar.';
                } else {
                    // Convertir datetime-local a "Y-m-d H:i:00"
                    $entrada = ($entradaLocal !== '') ? (str_replace('T',' ',$entradaLocal).':00') : '';
                    $salida  = ($salidaLocal  !== '') ? (str_replace('T',' ',$salidaLocal) .':00') : '';

                    if ($entrada === '') {
                        $error = 'La fecha/hora de entrada es obligatoria.';
                    } else {
                        if ($m->updateTimes($id, $entrada, $salida, $observacion)) {
                            header('Location: /Control/fichajes.php?upd=1');
                            exit;
                        }
                        $error = 'No se pudo guardar.';
                    }
                }
            }

            // Repintar con los valores del POST si hubo error
            $row['entrada']     = $entradaLocal !== '' ? (str_replace('T',' ',$entradaLocal).':00') : null;
            $row['salida']      = $salidaLocal  !== '' ? (str_replace('T',' ',$salidaLocal) .':00') : null;
            $row['observacion'] = $observacion;
        }

        ob_start();
        require __DIR__ . '/../view/fichajes-edit.view.php';
        $content = ob_get_clean();

        require __DIR__ . '/../view/layout.php';
    }
}
