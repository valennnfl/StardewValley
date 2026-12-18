<?php
if ($producto != null) {
    $etiquetasProducto = Etiqueta::listarPorProducto($producto->getId());
?>
<article class="col-12 col-md-6 col-lg-4 col-xl-3 mb-4">
    <div class="card h-100 producto flex-row flex-md-column">
            <img src="<?= $producto->getImg() ?>" class="card-img-top p-3" alt="<?= $producto->getNombre() ?>">
        <div class="card-body d-flex flex-column">
            <h2 class="h5 card-title"><?= $producto->getNombre() ?></h2>
            <p class="card-text"><?= $producto->getDescripcion() ?></p>

            <div class="mb-2">
                <?php foreach ($etiquetasProducto as $etiqueta) { ?>
                    <span class="badge bg-secondary"><?= $etiqueta->getNombre() ?></span>
                <?php } ?>
            </div>

            <p class="card-text"><strong>Precio:</strong> <em><?= formatearPrecio($producto->getPrecio()) ?></em></p>
            <a href="index.php?seccion=detalle&id=<?= $producto->getId() ?>" class="btn btn-primary btn-detalle mt-auto">Ver detalle</a>
        </div>
    </div>
</article>
<?php } ?>