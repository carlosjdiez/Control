<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_admin();

require_once __DIR__ . '/controller/EstadoEmpleadosController.php';
EstadoEmpleadosController::show();
