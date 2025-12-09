<?php


function activo(string $slug, ?string $current): string {
    return $slug === $current ? ' activo' : '';
}
?>
<div class="logo-sidebar">
    <a href="/Control/dashboard.php">
        <img src="/Control/img/logo.png" alt="Logo">
    </a>
</div>

<nav class="menu">
    <a class="<?= activo('inicio', $current ?? null) ?>"     href="/Control/dashboard.php">Inicio</a>
    <a class="<?= activo('fichajes', $current ?? null) ?>"   href="/Control/fichajes.php">Fichajes</a>
    <a class="<?= activo('empleados', $current ?? null) ?>"  href="/Control/empleados.php">Empleados</a>
    <a class="<?= activo('informes', $current ?? null) ?>"   href="/Control/informes.php">Informes</a>
    <a class="<?= activo('calendario', $current ?? null) ?>" href="/Control/calendario.php">Calendario</a>
    <a class="salir" href="/Control/logout.php">Salir</a>
</nav>
