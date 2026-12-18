<?php
$items = Carrito::get_carrito();
$usuario = Autenticacion::getUsuario();
?>
<section id="checkout" class="container py-5">
    <div class="d-flex align-items-center gap-3">
        <img src="img/cowpoke.webp" alt="Cowpoke">
        <h1>Finalizar compra</h1>
    </div>

<?php if (empty($items)) { ?>
    <p>No tenés productos en el carrito. <a href="index.php?seccion=productos">Ir a los productos</a>.</p>
<?php } else { ?>
    <p><strong>Comprador:</strong> <?= htmlspecialchars($usuario['nombre_completo']) ?> (<?= htmlspecialchars($usuario['username']) ?>)</p>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio unitario</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item) { ?>
                    <tr>
                        <td><?= htmlspecialchars($item['nombre']) ?></td>
                        <td><?= $item['cantidad'] ?></td>
                        <td><?= formatearPrecio($item['precio']) ?></td>
                        <td><?= formatearPrecio($item['precio'] * $item['cantidad']) ?></td>
                    </tr>
                <?php } ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end">Total:</th>
                    <th><?= formatearPrecio(Carrito::precio_total()) ?></th>
                </tr>
            </tfoot>
        </table>
    </div>

    <p><em>Esta es una compra simulada: no se te va a cobrar nada.</em></p>

    <form action="actions/checkout_acc.php" method="post" class="d-flex gap-2 justify-content-end">
        <a href="index.php?seccion=carrito" class="btn btn-primary">Volver al carrito</a>
        <button type="submit" class="btn btn-detalle">Pagar</button>
    </form>
<?php } ?>
</section>
