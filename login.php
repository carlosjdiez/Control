<?php
date_default_timezone_set('Europe/Madrid');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso Administrador</title>
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
</head>

<body class="fichador-page">

<main class="contenedor">

    <div class="logo">
        <img src="img/logo.png" alt="Logo de la empresa">
    </div>

    <h2 class="titulo">Acceso administrador</h2>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert-danger" style="
            background:#fef2f2;
            border:1px solid #fecaca;
            color:#b91c1c;
            padding:10px 12px;
            border-radius:8px;
            margin-bottom:20px;
            width:100%;
            text-align:center;
        ">
            Credenciales incorrectas. Intenta de nuevo.
        </div>
    <?php endif; ?>

    <form action="controller/loginController.php" method="post" class="form-admin">
        <input type="email" name="email" placeholder="Correo electrónico" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">Iniciar sesión</button>
    </form>

    <div class="admin">
        <a href="index.php">Regresar</a>
    </div>

</main>

</body>
</html>
