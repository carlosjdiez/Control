<h2 class="mb-30">Resumen general</h2>

<div class="cards">


    <a href="/Control/estado-empleados.php" class="card card-center">

    <div class="card-title-center">¿Quién está dentro/fuera?</div>

    <div class="card-number" style="color:#00a6a6;"><?= (int)$dentro ?></div>
    <div class="card-label">DENTRO</div>

    <div class="separator"></div>

    <div class="card-number" style="color:#d43f00;"><?= (int)$fuera ?></div>
    <div class="card-label">FUERA</div>

<a href="/Control/fichajes.php?incidencias=1" class="card card-center">

    <div class="card-number" style="color:#d43f00;"><?= (int)$incidencias ?></div>
    <div class="card-label">INCIDENCIAS DE FICHAJE</div>

</a>
</div>
