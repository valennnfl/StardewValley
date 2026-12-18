<?php
$lista = Compra::listar();
?>
<h1>Compras realizadas</h1>

<?php if (empty($lista)) { ?>
    <p>Todavía no se realizó ninguna <strong>compra</strong>.</p>
<?php } else { ?>
    <div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>N°</th>
                <th>Usuario</th>
                <th>Fecha</th>
                <th>Detalle</th>
                <th>Importe</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lista as $compra) { ?>
                <tr>
                    <td><?= $compra->getId(); ?></td>
                    <td><?= htmlspecialchars($compra->getNombreUsuario()); ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($compra->getFecha())); ?></td>
                    <td><?= htmlspecialchars($compra->getDetalle()); ?></td>
                    <td><?= formatearPrecio($compra->getImporte()); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    </div>
<?php } ?>
