<?php
$producto = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $producto = Producto::buscarPorId((int) $_GET['id']);
}
?>

<?php if ($producto == null) { ?>
    <h1>Producto no encontrado</h1>
    <a href="?seccion=productos" class="btn btn-primary">Volver</a>
<?php } else { ?>
    <h1>Borrar producto</h1>
    <p>¿Seguro que querés <strong>eliminar</strong> este producto? <em>Esta acción no se puede deshacer.</em></p>

    <ul class="list-unstyled">
        <li><strong>Nombre:</strong> <?= $producto->getNombre(); ?></li>
        <li><strong>Categoría:</strong> <?= ucfirst($producto->getCategoria()); ?></li>
        <li><strong>Precio:</strong> <?= formatearPrecio($producto->getPrecio()); ?></li>
        <li><img src="../<?= $producto->getImg(); ?>" alt="Imagen de <?= $producto->getNombre(); ?>" width="100"></li>
    </ul>

    <div class="d-flex">
      <a href="actions/borrar_producto_acc.php?id=<?= $producto->getId(); ?>" class="btn btn-danger">Eliminar</a>
      <a href="?seccion=productos" class="btn btn-primary">Cancelar</a>
    </div>
<?php } ?>