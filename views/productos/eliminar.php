<h1><?= $e($titulo) ?></h1>

<form class="formulario" method="post" action="index.php?accion=eliminar&amp;id=<?= $e($producto->getId()) ?>">
    <p>¿Quieres eliminar <strong><?= $e($producto->getNombre()) ?></strong>? Esta acción no se puede deshacer.</p>
    <div class="acciones">
        <button class="boton peligro" type="submit">Sí, eliminar</button>
        <a class="boton" href="index.php">Cancelar</a>
    </div>
</form>
