<?php
$producto = null;
$etiquetas = [];

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $producto = Producto::buscarPorId((int) $_GET['id']);

    if ($producto != null) {
        $etiquetas = Etiqueta::listarPorProducto($producto->getId());
    }
}
?>

<section class="container py-5 align-items-center">
<?php if ($producto === null){ ?>
    <h1>Producto no encontrado</h1>
    <p>El producto que buscás <strong>no existe</strong>. <a href="index.php?seccion=productos">Volver al catálogo</a>.</p>
<?php }else{ ?>
    <div class="row">
        <div class="col-md-5 text-center">
            <img src="<?= $producto->getImg() ?>" alt="<?= $producto->getNombre() ?>" class="img-fluid">
        </div>
        <div class="col-md-7">
            <h1><?= $producto->getNombre() ?></h1>
            <p><?= $producto->getDescripcion() ?></p>
            <ul class="list-unstyled">
                <li><strong>Precio:</strong> <?= formatearPrecio($producto->getPrecio()) ?></li>
                <li><strong>Categoría:</strong> <?= ucfirst($producto->getCategoria()) ?></li>
                <li><strong>Ingreso al almacén:</strong> <?= formatearFecha($producto->getFechaIngreso()) ?></li>

                <li><strong>Categoría:</strong> <?php echo ucfirst($producto->getCategoria()); ?></li>
                <li><strong>Etiquetas:</strong>
                    <?php foreach ($etiquetas as $etiqueta) { ?>
                        <span class="badge bg-secondary"><?php echo $etiqueta->getNombre(); ?></span>
                    <?php } ?>
                </li>
                
            </ul>
            <a href="javascript:history.back()" class="btn btn-outline-secondary">Volver</a>
        </div>
    </div>
<?php } ?>
</section>