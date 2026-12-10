<?php
$lista = Producto::listar();
?>
<h1>Administración de productos</h1>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Categoría</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Ingreso</th>
            <th>Imagen</th>
            <th>Etiquetas</th>
            <th>Opciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($lista as $producto) { ?>
            <tr>
                <td><?= $producto->getId(); ?></td>
                <td><?= ucfirst($producto->getCategoria()); ?></td>
                <td><?= $producto->getNombre(); ?></td>
                <td><?= formatearPrecio($producto->getPrecio()); ?></td>
                <td><?= formatearFecha($producto->getFechaIngreso()); ?></td>
                <td><img src="../<?= $producto->getImg(); ?>" alt="Imagen de <?= $producto->getNombre(); ?>" width="60"></td>
                <td>
                    <?php foreach (Etiqueta::listarPorProducto($producto->getId()) as $etiqueta) { ?>
                        <span class="badge bg-secondary"><?= $etiqueta->getNombre(); ?></span>
                    <?php } ?>
                </td>
                <td>
                    <a href="?seccion=editar_producto&id=<?= $producto->getId(); ?>" class="btn btn-warning">Editar</a>
                    <a href="?seccion=borrar_producto&id=<?= $producto->getId(); ?>" class="btn btn-danger">Borrar</a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<a href="?seccion=crear_producto" class="btn btn-primary">Crear producto</a>