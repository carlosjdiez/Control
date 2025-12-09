<?php



/** @var string $title */
/** @var string $current */
/** @var array  $festivos */
/** @var ?string $ok */
/** @var ?string $error */

function fechaEU(string $ymd): string {
    try { return (new DateTime($ymd))->format('d/m/Y'); } catch(Throwable) { return $ymd; }
}
?>
<h2 class="mb-24">Calendario de festivos</h2>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if (!empty($ok)): ?>
    <div class="alert alert-success"><?= htmlspecialchars($ok) ?></div>
<?php endif; ?>

<!-- Crear festivo -->
<div class="card card-tight">
    <form method="post" class="form-row">
        <input type="hidden" name="action" value="create">
        <div class="form-field">
            <label>Fecha del festivo</label>
            <input type="date" name="fecha" required>
        </div>
        <button type="submit" class="btn btn-primary">Crear festivo</button>
        <a href="/Control/fichajes.php" class="btn btn-outline">Volver</a>
    </form>
    <p class="muted">
        Se insertará un registro por empleado activo con <strong>fecha</strong>,
        <em>observación</em> = <strong>Festivo</strong>, sin horas y con <strong>estado = cerrado</strong>.
    </p>
</div>

<!-- Listado de festivos -->
<h3 class="mb-12">Festivos creados</h3>
<div class="card card-tight">
    <table class="table">
        <thead>
        <tr>
            <th>Fecha</th>
            <th style="width:160px">Acciones</th>
        </tr>
        </thead>
        <tbody>
        <?php if (!$festivos): ?>
            <tr><td colspan="2">Aún no hay festivos.</td></tr>
        <?php else: foreach ($festivos as $f): ?>
            <tr>
                <td><?= htmlspecialchars(fechaEU($f['fecha'])) ?></td>
                <td>
                    <form method="post" class="inline"
                          onsubmit="return confirm('¿Eliminar el festivo del día <?= htmlspecialchars(fechaEU($f['fecha'])) ?> para todos los empleados?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="fecha" value="<?= htmlspecialchars($f['fecha']) ?>">
                        <button type="submit" class="btn btn-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>
