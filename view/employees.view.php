<?php


/** @var string $title */
/** @var string $current */
/** @var string $q */
/** @var array  $rows */
?>
<h2 class="mb-24">Empleados</h2>

<div class="actions-row mb-12">
    <a href="/Control/empleados-add.php" class="btn btn-primary">Añadir nuevo empleado</a>

    <form method="get" action="/Control/empleados.php" class="form-row">
        <input type="text" name="q" value="<?= htmlspecialchars($q ?? '') ?>" placeholder="Buscar por nombre o DNI" class="input">
        <button type="submit" class="btn btn-outline">Buscar</button>
        <?php if (!empty($q)): ?>
            <a href="/Control/empleados.php" class="btn btn-outline">Limpiar</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <table class="table">
        <thead>
        <tr>
            <th>Nombre completo</th>
            <th>PIN</th>
            <th>DNI</th>
            <th>Activo</th>
            <th style="width:110px">Acción</th>
        </tr>
        </thead>
        <tbody>
        <?php if (!$rows): ?>
            <tr><td colspan="5">No hay empleados.</td></tr>
        <?php else: foreach ($rows as $r): ?>
            <tr>
                <td class="fw-500"><?= htmlspecialchars($r['nombre_completo']) ?></td>
                <td class="mono"><?= htmlspecialchars($r['pin']) ?></td>
                <td><?= htmlspecialchars($r['dni']) ?></td>
                <td>
                    <form method="post" class="inline">
                        <input type="hidden" name="toggle_id" value="<?= (int)$r['id'] ?>">
                        <input type="hidden" name="activo" value="<?= $r['activo'] ? 0 : 1 ?>">
                        <button type="submit"
                                class="btn <?= $r['activo'] ? 'btn-chip-success' : 'btn-chip-muted' ?>">
                            <?= $r['activo'] ? 'Activo' : 'No activo' ?>
                        </button>
                    </form>
                </td>
                <td>
                    <a href="/Control/empleados-edit.php?id=<?= (int)$r['id'] ?>" class="link">Editar</a>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>
