<?php
$items = Carrito::get_carrito();
?>
<section id="carrito" class="container py-5">
    <div class="d-flex align-items-center gap-3">
        <img src="img/full-shipment.webp" alt="Full shipment">
        <h1>Carrito de compras</h1>
    </div>

<?php if (empty($items)) { ?>
    <p>Tu carrito está <strong>vacío</strong>. <em>¡Mirá todo lo que tenemos en el almacén!</em></p>
    <a href="index.php?seccion=productos" class="btn btn-primary">Ir a los productos</a>
<?php } else { ?>
    <form action="actions/actualizar_carrito_acc.php" method="post">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Nombre</th>
                        <th>Cantidad</th>
                        <th>Precio unitario</th>
                        <th>Subtotal</th>
                        <th><span class="visually-hidden">Quitar</span></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $id => $item) { ?>
                        <tr>
                            <td><img src="<?= $item['img'] ?>" alt="<?= htmlspecialchars($item['nombre']) ?>" class="carrito-img"></td>
                            <td><a href="index.php?seccion=detalle&id=<?= $id ?>"><?= htmlspecialchars($item['nombre']) ?></a></td>
                            <td>
                                <label for="q_<?= $id ?>" class="visually-hidden">Cantidad</label>
                                <input type="number" class="form-control" id="q_<?= $id ?>" name="q[<?= $id ?>]" value="<?= $item['cantidad'] ?>" min="1" max="99">
                            </td>
                            <td><?= formatearPrecio($item['precio']) ?></td>
                            <td><?= formatearPrecio($item['precio'] * $item['cantidad']) ?></td>
                            <td><a href="actions/remove_item_acc.php?id=<?= $id ?>" class="btn btn-danger btn-sm">Quitar</a></td>
                        </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Total:</th>
                        <th><?= formatearPrecio(Carrito::precio_total()) ?></th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="d-flex flex-wrap gap-2 justify-content-end">
            <button type="submit" class="btn btn-warning">Actualizar cantidades</button>
            <a href="index.php?seccion=productos" class="btn btn-primary">Seguir comprando</a>
            <a href="actions/vaciar_carrito_acc.php" class="btn btn-danger">Vaciar carrito</a>
            <a href="index.php?seccion=checkout" class="btn btn-detalle">Finalizar compra</a>
        </div>
    </form>
<?php } ?>
</section>
