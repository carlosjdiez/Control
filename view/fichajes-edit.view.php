<?php



/** @var array $row */
/** @var string $error */
/** helpers */
function toLocalDT(?string $dt): string {
    if (!$dt) return '';
    return (new DateTime($dt))->format('Y-m-d\TH:i');
}
$entradaVal = toLocalDT($row['entrada'] ?? null);
$salidaVal  = toLocalDT($row['salida']  ?? null);
$actualObs  = (string)($row['observacion'] ?? '');
?>
<h2 class="mb-24">Editar fichaje</h2>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="mb-12">
    <strong>Empleado:</strong> <?= htmlspecialchars($row['nombre_completo']) ?> —
    <strong>DNI:</strong> <?= htmlspecialchars($row['dni']) ?>
</div>

<form method="post" id="form-edit" class="card form-card">
    <div class="grid-2">
        <div class="form-field">
            <label>Entrada</label>
            <input id="entrada" type="datetime-local" name="entrada" value="<?= htmlspecialchars($entradaVal) ?>" class="input">
        </div>
        <div class="form-field">
            <label>Salida</label>
            <input id="salida" type="datetime-local" name="salida" value="<?= htmlspecialchars($salidaVal) ?>" class="input">
        </div>
    </div>

    <div class="form-field">
        <label>Observación (obligatoria)</label>
        <select id="observacion" name="observacion" required class="input">
            <?php foreach (['Error en fichaje','Anulado / no computable'] as $opt): ?>
                <option value="<?= htmlspecialchars($opt) ?>" <?= $actualObs===$opt?'selected':'' ?>>
                    <?= htmlspecialchars($opt) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <div class="muted">Con <em>Anulado / no computable</em> no se permite modificar fecha/hora.</div>
    </div>

    <div class="form-row">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="/Control/fichajes.php" class="btn btn-outline">Cancelar</a>
    </div>
</form>

<script>
    (function () {
        const sel = document.getElementById('observacion');
        const inEntrada = document.getElementById('entrada');
        const inSalida  = document.getElementById('salida');

        function toggleLock() {
            const bloquear = sel.value === 'Anulado / no computable';
            inEntrada.disabled = bloquear;
            inSalida.disabled  = bloquear;
            inEntrada.style.opacity = bloquear ? '0.7' : '1';
            inSalida.style.opacity  = bloquear ? '0.7' : '1';
        }
        sel.addEventListener('change', toggleLock);
        toggleLock();
    })();
</script>
