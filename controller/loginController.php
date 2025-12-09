<?php
require_once '../model/usuario.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = Usuario::login($_POST['email'] ?? '', $_POST['password'] ?? '');
    if ($usuario) {
        // Guardamos solo lo que necesitamos en sesión
        $_SESSION['user'] = [
            'id'    => $usuario['id'],
            'email' => $usuario['email'],
            'rol'   => $usuario['rol'],
        ];
        header("Location: ../dashboard.php");
        exit;
    } else {
        header("Location: ../login.php?error=1");
        exit;
    }
}

?>