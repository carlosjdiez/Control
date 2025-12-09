<?php


// Espera: $title, $current, $content ?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title><?= htmlspecialchars($title ?? 'Panel Administrador') ?></title>
    <link rel="stylesheet" href="/Control/style.css?v=<?= time() ?>">

</head>
<body class="app">

<div class="dashboard">
    <aside class="sidebar">
        <?php include __DIR__ . '/sidebar.php'; ?>
    </aside>

    <div class="contenido">
        <header class="banner"><h1>Panel administrador</h1></header>
        <main class="panel-contenido">
            <?= $content ?? '' ?>
        </main>
    </div>
</div>
</body>
</html>
