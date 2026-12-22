<?php
$campos = [
    'nombre' => ['etiqueta' => 'Nombre', 'atributos' => 'maxlength="100" required'],
    'descripcion' => ['etiqueta' => 'Descripción (opcional)', 'atributos' => 'maxlength="255"'],
    'precio' => ['etiqueta' => 'Precio', 'atributos' => 'inputmode="decimal" placeholder="0.00" required'],
    'stock' => ['etiqueta' => 'Stock', 'atributos' => 'inputmode="numeric" placeholder="0" required'],
];
?>
<h1><?= $e($titulo) ?></h1>

<form class="formulario" method="post" action="index.php?accion=<?= $e($accion) ?>">
    <?php foreach ($campos as $campo => $opciones): ?>
        <div class="campo">
            <label for="<?= $campo ?>"><?= $e($opciones['etiqueta']) ?></label>
            <input type="text" id="<?= $campo ?>" name="<?= $campo ?>" value="<?= $e($valores[$campo]) ?>" <?= $opciones['atributos'] ?>
                <?php if (isset($errores[$campo])): ?>aria-invalid="true" aria-describedby="error-<?= $campo ?>"<?php endif; ?>>
            <?php if (isset($errores[$campo])): ?>
                <p class="error" id="error-<?= $campo ?>"><?= $e($errores[$campo]) ?></p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <div class="acciones">
        <button class="boton principal" type="submit">Guardar</button>
        <a class="boton" href="index.php">Cancelar</a>
    </div>
</form>
