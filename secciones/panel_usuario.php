<?php
$usuario = Usuario::buscarPorId(Autenticacion::getId());
$compras = Compra::listarPorUsuario(Autenticacion::getId());
?>
<section id="panel" class="container py-5">
    <div class="d-flex align-items-center gap-3">
        <img src="img/a-big-help.webp" alt="A big help">
        <h1>Mi panel</h1>
    </div>

<?php if ($usuario != null) { ?>
    <ul class="list-unstyled">
        <li><strong>Usuario:</strong> <?= htmlspecialchars($usuario->getNombreUsuario()) ?></li>
        <li><strong>Nombre:</strong> <?= htmlspecialchars((string) $usuario->getNombreCompleto()) ?></li>
        <li><strong>Correo:</strong> <?= htmlspecialchars((string) $usuario->getEmail()) ?></li>
    </ul>
<?php } ?>

    <h2>Historial de compras</h2>

<?php if (empty($compras)) { ?>
    <p>Todavía no realizaste ninguna <strong>compra</strong>. <a href="index.php?seccion=productos">Ir a los productos</a>.</p>
<?php } else { ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Fecha</th>
                    <th>Detalle</th>
                    <th>Importe</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($compras as $compra) { ?>
                    <tr>
                        <td><?= $compra->getId() ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($compra->getFecha())) ?></td>
                        <td><?= htmlspecialchars($compra->getDetalle()) ?></td>
                        <td><?= formatearPrecio($compra->getImporte()) ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
<?php } ?>
</section>
