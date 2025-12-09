<?php

function fechaEU(?string $dt): string { return $dt ? (new DateTime($dt))->format('d/m/Y') : ''; }
function horaEU(?string $dt): string  { return $dt ? (new DateTime($dt))->format('H:i') : ''; }

function totalHorasFmt(?string $entrada, ?string $salida): string {
    if (!$entrada) return '';
    $d1 = new DateTime($entrada);
    $d2 = $salida ? new DateTime($salida) : new DateTime();
    $diff = $d1->diff($d2);
    $h = $diff->days * 24 + $diff->h;
    return $h . ':' . str_pad((string)$diff->i, 2, '0', STR_PAD_LEFT);
}

function esIncidencia(array $r): bool {
    if (!isset($r['total_horas']) || !is_numeric($r['total_horas'])) return false;
    return (float)$r['total_horas'] > 8;
}
?>

<h2 class="mb-24">Fichajes</h2>

<!-- Acciones -->
<div class="actions-row mb-12">
    <div class="flex-1"></div>
    <a href="/Control/calendario.php" class="btn btn-secondary">Calendario</a>
    <a href="/Control/fichajes-add.php" class="btn btn-primary">Añadir</a>
</div>

<!-- Filtros -->
<form class="card filters mb-12" method="get">
    <div class="form-field">
        <label>Empleado</label>
        <select name="emp" class="input">
            <option value="0">Todos</option>
            <?php foreach ($empleados as $e): ?>
                <option value="<?= (int)$e['id'] ?>" <?= $f['emp']===(int)$e['id']?'selected':'' ?>>
                    <?= htmlspecialchars($e['nombre_completo']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-field"><label>Desde fecha</label><input type="date" name="d1" value="<?=htmlspecialchars($f['d1'])?>" class="input"></div>
    <div class="form-field"><label>Hasta fecha</label><input type="date" name="d2" value="<?=htmlspecialchars($f['d2'])?>" class="input"></div>
    <div class="form-field"><label>Búsqueda</label><input class="input" type="text" name="q" value="<?=htmlspecialchars($f['q'])?>" placeholder="Nombre o DNI"></div>

    <div class="form-row">
        <button type="submit" class="btn btn-primary">Filtrar</button>
        <a href="/Control/fichajes.php" class="btn btn-outline">Limpiar</a>
    </div>
</form>

<!-- Tabla -->
<div class="card">
    <table class="table">
        <thead>
        <tr>
            <th>Nombre completo</th>
            <th>DNI</th>
            <th>Fecha</th>
            <th>Horarios</th>
            <th>Observación</th>
            <th>Total horas</th>
            <th>Acciones</th>
        </tr>
        </thead>
        <tbody>
        <?php if (!$rows): ?>
            <tr><td colspan="7">Sin resultados.</td></tr>
        <?php else: foreach ($rows as $r):
            $entrada = $r['entrada'] ?: null;
            $salida  = $r['salida'] ?: null;
            $obs     = $r['observacion'] ?? '';

            $rowClass = esIncidencia($r) ? 'row-alert' : '';
            ?>
            <tr class="<?= $rowClass ?>">
                <td class="fw-500"><?= htmlspecialchars($r['nombre_completo']) ?></td>
                <td><?= htmlspecialchars($r['dni']) ?></td>
                <td><?= fechaEU($r['fecha'] ?? $entrada) ?></td>
                <td><?= $entrada ? horaEU($entrada) . ' — ' . ($salida ? horaEU($salida) : 'En curso') : '—' ?></td>
                <td><?= htmlspecialchars($obs) ?></td>
                <td class="mono"><?= totalHorasFmt($entrada, $salida) ?></td>
                <td><a class="link" href="/Control/fichajes-edit.php?id=<?=$r['id']?>">Editar</a></td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>
