<?php



/** @var string $title */
/** @var string $current */
/** @var string $err */
/** @var array  $form */
?>
<h2 class="mb-24">Añadir empleado</h2>

<?php if (!empty($err)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
<?php endif; ?>

<form method="post" class="card form-card">
    <div class="form-field">
        <label>Nombre completo</label>
        <input type="text" name="nombre_completo" required
               value="<?= htmlspecialchars($form['nombre_completo'] ?? '') ?>">
    </div>

    <div class="form-field">
        <label>DNI</label>
        <input type="text" name="dni" required
               value="<?= htmlspecialchars($form['dni'] ?? '') ?>">
    </div>

    <div class="form-row gap-8">
        <div class="form-field flex-1">
            <label>PIN (4 dígitos)</label>
            <input id="pin" type="text" name="pin" pattern="\d{4}" maxlength="4" required
                   value="<?= htmlspecialchars($form['pin'] ?? '') ?>">
        </div>
        <button type="button" id="gen" class="btn btn-outline">Generar aleatorio</button>
    </div>

    <div class="form-row">
        <button type="submit" class="btn btn-primary">Guardar</button>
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
