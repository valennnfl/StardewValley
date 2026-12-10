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
    <h1>Editar categoría</h1>

    <form action="actions/editar_categoria_acc.php" method="post">
        <input type="hidden" name="id_categoria" value="<?= $categoria->getId(); ?>">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="<?= $categoria->getNombre(); ?>" required>
        </div>
        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required><?= $categoria->getDescripcion(); ?></textarea>
        </div>
        <input type="submit" value="Guardar cambios" class="btn btn-warning">
        <a href="?seccion=categorias" class="btn btn-danger">Cancelar</a>
    </form>
<?php } ?>