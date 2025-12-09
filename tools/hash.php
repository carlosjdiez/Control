<?php

require_once __DIR__ . '/../auth.php';
require_admin();

$pass = 'admin123';

// Genera el hash seguro (bcrypt)
$hash = password_hash($pass, PASSWORD_DEFAULT);

// Muestra el resultado
echo "<p>Contraseña original: <b>$pass</b></p>";
echo "<p>Hash generado:</p>";
echo "<textarea cols='80' rows='3'>$hash</textarea>";
