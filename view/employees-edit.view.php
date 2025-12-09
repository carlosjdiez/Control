<?php



/** @var string $title */
/** @var string $current */
/** @var array  $empleado */
/** @var string $err */
?>
<h2 class="mb-24">Editar empleado</h2>

<?php if (!empty($err)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
<?php endif; ?>

<form method="post" class="card form-card">
    <div class="form-field">
        <label>Nombre completo</label>
        <input type="text" name="nombre_completo" required
               value="<?= htmlspecialchars($empleado['nombre_completo']) ?>">
    </div>

    <div class="form-field">
        <label>DNI</label>
        <input type="text" name="dni" required
               value="<?= htmlspecialchars($empleado['dni']) ?>">
    </div>

    <div class="form-row gap-8">
        <div class="form-field flex-1">
            <label>PIN (4 dígitos)</label>
            <input id="pin" type="text" name="pin" pattern="\d{4}" maxlength="4" required
                   value="<?= htmlspecialchars($empleado['pin']) ?>">
        </div>
        <button type="button" id="gen" class="btn btn-outline">Generar aleatorio</button>
    </div>

    <label class="check-inline">
        <input type="checkbox" name="activo" <?= $empleado['activo'] ? 'checked' : '' ?>> Activo
    </label>

    <div class="form-row">
        <button type="submit" class="btn btn-primary">Guardar cambios</button>
        <a href="/Control/empleados.php" class="btn btn-outline">Cancelar</a>
    </div>
</form>

<script>
    document.getElementById('gen').addEventListener('click', function(){
        const n = Math.floor(Math.random() * 10000).toString().padStart(4,'0');
        const pin = document.getElementById('pin');
        pin.value = n;
        pin.focus();
    });
</script>
