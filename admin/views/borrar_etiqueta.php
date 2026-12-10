<?php
$etiqueta = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $etiqueta = Etiqueta::buscarPorId((int) $_GET['id']);
}
?>

<?php if ($etiqueta == null) { ?>
    <h1>Etiqueta no encontrada</h1>
    <a href="?seccion=etiquetas" class="btn btn-primary">Volver</a>
<?php } else { ?>
    <h1>Borrar etiqueta</h1>
    <p>¿Seguro que querés <strong>eliminar</strong> esta etiqueta? <em>Se va a quitar de todos los productos que la tengan.</em></p>

    <ul class="list-unstyled">
        <li><strong>Nombre:</strong> <?= $etiqueta->getNombre(); ?></li>
    </ul>

    <div class="d-flex">
      <a href="actions/borrar_etiqueta_acc.php?id=<?= $etiqueta->getId(); ?>" class="btn btn-danger">Eliminar</a>
      <a href="?seccion=etiquetas" class="btn btn-primary">Cancelar</a>
    </div>
<?php } ?>