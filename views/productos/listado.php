<div class="barra">
    <h1>Productos</h1>
    <a class="boton principal" href="index.php?accion=nuevo">Nuevo producto</a>
</div>

<?php if ($mensaje !== null): ?>
    <p class="mensaje" role="status"><?= $e($mensaje) ?></p>
<?php endif; ?>

<?php if ($productos === []): ?>
    <p class="vacio">No hay productos registrados</p>
<?php else: ?>
    <div class="tabla">
        <table>
            <thead>
                <tr>
                    <th scope="col">Nombre</th>
                    <th scope="col">Descripción</th>
                    <th scope="col" class="numero">Precio</th>
                    <th scope="col" class="numero">Stock</th>
                    <th scope="col">Fecha de registro</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $producto): ?>
                    <tr>
                        <td><?= $e($producto->getNombre()) ?></td>
                        <td><?= $e($producto->getDescripcion() ?? '—') ?></td>
                        <td class="numero">$<?= $e(number_format((float) $producto->getPrecio(), 2)) ?></td>
                        <td class="numero"><?= $e($producto->getStock()) ?></td>
                        <td><?= $e($producto->getFechaRegistro() === null ? '—' : date('d/m/Y H:i', strtotime($producto->getFechaRegistro()))) ?></td>
                        <td class="enlaces">
                            <a href="index.php?accion=editar&amp;id=<?= $e($producto->getId()) ?>" aria-label="Editar <?= $e($producto->getNombre()) ?>">Editar</a>
                            <a class="eliminar" href="index.php?accion=eliminar&amp;id=<?= $e($producto->getId()) ?>" aria-label="Eliminar <?= $e($producto->getNombre()) ?>">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
