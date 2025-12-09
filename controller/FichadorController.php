<?php
declare(strict_types=1);

require_once __DIR__ . '/../model/FichadorModel.php';

final class FichadorController
{
    public static function show(): void
    {
        date_default_timezone_set('Europe/Madrid');
        session_start();

        // Lee y limpia el "flash" de color
        $estado = $_SESSION['estado_fichaje'] ?? null;
        unset($_SESSION['estado_fichaje']);

        $color = '#333';
        if ($estado === 'entrada') $color = '#16a34a';
        if ($estado === 'salida')  $color = '#dc2626';

        $m = new FichadorModel();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $pin = trim($_POST['pin'] ?? '');
            if (preg_match('/^\d{4}$/', $pin)) {
                $emp = $m->empleadoActivoPorPin($pin);
                if ($emp) {
                    $abiertoId = $m->fichajeAbiertoId((int)$emp['id']);
                    if ($abiertoId === null) {
                        // ENTRADA
                        $m->abrirFichaje((int)$emp['id'], $emp['nombre_completo'], $emp['dni']);
                        $_SESSION['estado_fichaje'] = 'entrada';
                    } else {
                        // SALIDA (redondeo a 2 dec; sincroniza fecha)
                        $m->cerrarFichaje($abiertoId);
                        $_SESSION['estado_fichaje'] = 'salida';
                    }
                }
            }
            // PRG
            header('Location: /Control/index.php');
            exit;
        }

        // Render
        $title   = 'Fichador';
        $current = '';
        ob_start();
        require __DIR__ . '/../view/index.view.php';
        $content = ob_get_clean();

        // index NO usa layout con sidebar, es pantalla pública
        echo $content;
    }
}
