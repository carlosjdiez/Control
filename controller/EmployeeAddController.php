<?php
declare(strict_types=1);

require_once __DIR__ . '/../model/EmployeeModel.php';

final class EmployeeAddController
{
    public static function create(): void
    {
        $title   = 'Añadir empleado';
        $current = 'empleados';

        $m   = new EmployeeModel();
        $err = '';
        $form = [
            'nombre_completo' => (string)($_POST['nombre_completo'] ?? ''),
            'dni'             => (string)($_POST['dni'] ?? ''),
            'pin'             => (string)($_POST['pin'] ?? ''),
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($form['nombre_completo']);
            $dni    = trim($form['dni']);
            $pin    = trim($form['pin']);

            if ($nombre === '' || $dni === '') {
                $err = 'Nombre y DNI son obligatorios.';
            } elseif (!preg_match('/^\d{4}$/', $pin)) {
                $err = 'El PIN debe tener exactamente 4 dígitos.';
            } else {
                try {
                    $m->create($nombre, $dni, $pin);
                    header('Location: /Control/empleados.php');
                    exit;
                } catch (mysqli_sql_exception $e) {
                    if ($e->getCode() === 1062) {
                        $err = 'El DNI ya existe.';
                    } else {
                        $err = 'Error al guardar: ' . $e->getMessage();
                    }
                }
            }
        }

        ob_start();
        require __DIR__ . '/../view/employees-add.view.php';
        $content = ob_get_clean();

        require __DIR__ . '/../view/layout.php';
    }
}
