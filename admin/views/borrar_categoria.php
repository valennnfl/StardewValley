<?php
$categoria = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $categoria = Categoria::buscarPorId((int) $_GET['id']);
}
?>

<?php if ($categoria == null) { ?>
    <h1>Categoría no encontrada</h1>
    <a href="?seccion=categorias" class="btn btn-primary">Volver</a>
<?php } else { ?>
    <h1>Borrar categoría</h1>
    <p>¿Seguro que querés <strong>eliminar</strong> esta categoría? <em>Solo se puede si no tiene productos.</em></p>

    <ul class="list-unstyled">
        <li><strong>Nombre:</strong> <?= ucfirst($categoria->getNombre()); ?></li>
        <li><strong>Descripción:</strong> <?= $categoria->getDescripcion(); ?></li>
    </ul>

    <div class="d-flex">
      <a href="actions/borrar_categoria_acc.php?id=<?= $categoria->getId(); ?>" class="btn btn-danger">Eliminar</a>
      <a href="?seccion=categorias" class="btn btn-primary">Cancelar</a>
    </div>
<?php } ?>