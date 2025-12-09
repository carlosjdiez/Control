<h2 class="mb-24">Nuevo fichaje</h2>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post" class="card form-card">

    <div class="form-field">
        <label>Empleado</label>
        <select name="empleado_id" class="input" required>
            <option value="">Selecciona uno</option>
            <?php foreach($empleados as $e): ?>
                <option value="<?= (int)$e['id'] ?>">
                    <?= htmlspecialchars($e['nombre_completo']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-field">
        <label>Entrada</label>
        <input id="entrada" type="datetime-local" name="entrada" class="input">
    </div>

    <div class="form-field">
        <label>Salida</label>
        <input id="salida" type="datetime-local" name="salida" class="input">
    </div>

    <div class="form-field">
        <label>Observación</label>
        <select id="observacion" name="observacion" class="input" required>
            <?php foreach($allowedObs as $o): ?>
                <option><?= htmlspecialchars($o) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-row">
        <button class="btn btn-primary">Guardar</button>
        <a href="/Control/fichajes.php" class="btn btn-outline">Cancelar</a>
    </div>
</form>

<script>
    (function () {
        // Estas etiquetas deben coincidir EXACTO con tus opciones
        const SOLO_FECHA = ['IT (baja médica)', 'Vacaciones'];

        const selObs = document.getElementById('observacion');
        const ent    = document.getElementById('entrada');
        const sal    = document.getElementById('salida');

        function onlyDateValue(v){
            if (!v) return '';
            const t = v.indexOf('T');
            return t > 0 ? v.slice(0, t) : v;
        }

        function toggleDateTime() {
            const solo = SOLO_FECHA.includes(selObs.value);

            if (solo) {
                // Entrada: solo fecha
                if (ent.type !== 'date') {
                    ent.type  = 'date';
                    ent.value = onlyDateValue(ent.value);
                }
                // Salida: deshabilitada y vacía
                sal.disabled = true;
                sal.type  = 'date';
                sal.value = '';
            } else {
                // Entrada y salida: datetime-local
                if (ent.type !== 'datetime-local') {
                    ent.type = 'datetime-local';
                }
                sal.type = 'datetime-local';
                sal.disabled = false;
            }
        }

        selObs.addEventListener('change', toggleDateTime);
        toggleDateTime(); // aplica al cargar
    })();
</script>
