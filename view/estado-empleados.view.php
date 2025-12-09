<?php
/** @var string $title */
/** @var string $current */
/** @var array  $dentro */
/** @var array  $fuera */
?>

<h2 class="mb-30">Estado de Empleados</h2>

<div class="card mb-24">
    <h3 class="card-title color-info">
        Dentro (<?= count($dentro) ?>)
    </h3>

    <?php if (!$dentro): ?>
        <p class="muted">No hay empleados dentro.</p>
    <?php else: ?>
        <?php foreach ($dentro as $e): ?>
            <div><?= htmlspecialchars($e['nombre_completo'] ?? '') ?></div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<div class="card">
    <h3 class="card-title color-danger">
        Fuera (<?= count($fuera) ?>)
    </h3>

    <?php if (!$fuera): ?>
        <p class="muted">No hay empleados fuera.</p>
    <?php else: ?>
        <?php foreach ($fuera as $e): ?>
            <div><?= htmlspecialchars($e['nombre_completo'] ?? '') ?></div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
