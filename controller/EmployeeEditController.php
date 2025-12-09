<?php
declare(strict_types=1);

require_once __DIR__ . '/../model/EmployeeModel.php';

final class EmployeeEditController
{
    public static function edit(): void
    {
        $title   = 'Editar empleado';
        $current = 'empleados';

        $m  = new EmployeeModel();
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) { header('Location: /Control/empleados.php'); exit; }

        $empleado = $m->getById($id);
        if (!$empleado) { header('Location: /Control/empleados.php'); exit; }

        $err = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre_completo'] ?? '');
            $dni    = trim($_POST['dni'] ?? '');
            $pin    = trim($_POST['pin'] ?? '');
            $activo = isset($_POST['activo']);

            if ($nombre === '' || $dni === '') {
                $err = 'Nombre y DNI son obligatorios.';
            } elseif (!preg_match('/^\d{4}$/', $pin)) {
                $err = 'El PIN debe tener exactamente 4 dígitos.';
            } else {
                $m->update($id, $nombre, $dni, $pin, $activo);
                header('Location: /Control/empleados.php');
                exit;
            }

            // Repintar con lo que el usuario envió si hay error
            $empleado = [
                'id' => $id,
                'nombre_completo' => $nombre,
                'dni' => $dni,
                'pin' => $pin,
                'activo' => $activo ? 1 : 0,
            ];
        }

        ob_start();
        require __DIR__ . '/../view/employees-edit.view.php';
        $content = ob_get_clean();

        require __DIR__ . '/../view/layout.php';
    }
}
