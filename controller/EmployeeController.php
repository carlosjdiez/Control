<?php
declare(strict_types=1);

require_once __DIR__ . '/../model/EmployeeModel.php';

final class EmployeeController
{
    public static function index(): void
    {
        $title   = 'Empleados';
        $current = 'empleados';

        $m = new EmployeeModel();

        // Toggle activo/inactivo
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_id'], $_POST['activo'])) {
            $id = (int)$_POST['toggle_id'];
            $activo = $_POST['activo'] === '1';
            $m->setActivo($id, $activo);
            header('Location: /Control/empleados.php');
            exit;
        }

        // Búsqueda
        $q = trim((string)($_GET['q'] ?? ''));
        $rows = $m->list($q);

        // Render
        ob_start();
        require __DIR__ . '/../view/employees.view.php';
        $content = ob_get_clean();

        require __DIR__ . '/../view/layout.php';
    }
}
