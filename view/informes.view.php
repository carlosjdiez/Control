<?php


/** @var array  $empleados */
/** @var array  $f */
/** @var string $pdfUrl */
?>
<h2 class="mb-24">Informes de fichajes</h2>

<form method="get" action="/Control/informes.php" class="card filters mb-12">
    <div class="form-field">
        <label>Empleado</label>
        <select name="emp" class="input" style="min-width:240px">
            <option value="0">Todos</option>
            <?php foreach ($empleados as $e): ?>
                <option value="<?= (int)$e['id'] ?>" <?= $f['emp']===(int)$e['id']?'selected':'' ?>>
                    <?= htmlspecialchars($e['nombre_completo']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-field">
        <label>Desde (fecha)</label>
        <input type="date" name="d1" value="<?= htmlspecialchars($f['d1']) ?>" class="input">
    </div>

    <div class="form-field">
        <label>Hasta (fecha)</label>
        <input type="date" name="d2" value="<?= htmlspecialchars($f['d2']) ?>" class="input">
    </div>

    <div class="form-field">
        <label>Desde (hora)</label>
        <input type="time" name="h1" value="<?= htmlspecialchars($f['h1']) ?>" class="input">
    </div>

    <div class="form-field">
        <label>Hasta (hora)</label>
        <input type="time" name="h2" value="<?= htmlspecialchars($f['h2']) ?>" class="input">
    </div>

    <!-- Checkbox en la misma fila -->
    <div class="form-field" style="margin-top:4px">
        <label>&nbsp;</label>
        <label style="display:flex;align-items:center;gap:8px;">
            <input type="checkbox" id="excluir_anulados" name="excluir_anulados" value="1"
                <?= $f['excluir_anulados'] ? 'checked' : '' ?>>
            <span>Excluir “Anulado / no computable”</span>
        </label>
    </div>

    <div class="form-row">
        <button type="submit" class="btn btn-primary">Aplicar filtros</button>
        <a href="/Control/informes.php" class="btn btn-outline">Limpiar</a>
    </div>
</form>


<div class="card success-row">
    <div>
        <strong>Descargar informe de fichajes</strong><br>
        <span class="muted">Genera un informe con los filtros seleccionados.</span>
    </div>
    <div>
        <a href="<?= htmlspecialchars($pdfUrl) ?>" target="_blank" class="btn btn-success">PDF</a>
    </div>
</div>
