<?php


/** @var string $color */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Fichador</title>
    <link rel="stylesheet" href="/Control/style.css?v=<?= time() ?>">
    <script>
        function actualizarHora() {
            const ahora = new Date().toLocaleString("es-ES", { timeZone: "Europe/Madrid" });
            const el = document.getElementById("hora");
            if (el) el.textContent = ahora;
        }
        setInterval(actualizarHora, 1000);
        window.onload = actualizarHora;
    </script>
</head>

<body class="fichador-page">

<main class="contenedor">
    <div class="logo">
        <img src="/Control/img/logo.png" alt="Logo de la empresa">
    </div>

    <div id="hora" class="hora" style="color: <?= htmlspecialchars($color ?? '#333') ?>;"></div>

    <form method="post" class="form-pin" autocomplete="off">
        <input type="password"
               name="pin"
               maxlength="4"
               pattern="\d{4}"
               placeholder="Introduce tu PIN"
               required
               autocomplete="one-time-code">
        <button type="submit">Acceder</button>
    </form>

    <div class="admin">
        <a href="/Control/login.php">Acceso administrador</a>
    </div>
</main>

</body>
</html>
