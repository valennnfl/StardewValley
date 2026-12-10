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
    <h1>Editar etiqueta</h1>

    <form action="actions/editar_etiqueta_acc.php" method="post">
        <input type="hidden" name="id_etiqueta" value="<?= $etiqueta->getId(); ?>">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="<?= $etiqueta->getNombre(); ?>" required>
        </div>
        <input type="submit" value="Guardar cambios" class="btn btn-warning">
        <a href="?seccion=etiquetas" class="btn btn-danger">Cancelar</a>
    </form>
<?php } ?>