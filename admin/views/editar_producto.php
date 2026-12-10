<?php
$producto = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $producto = Producto::buscarPorId((int) $_GET['id']);
}
?>

<?php if ($producto == null) { ?>
    <h1>Producto no encontrado</h1>
    <a href="?seccion=productos" class="btn btn-primary">Volver</a>
<?php } else { ?>
    <?php
    $categorias = Categoria::listar();
    $etiquetas = Etiqueta::listar();

    $idsMarcadas = [];
    foreach (Etiqueta::listarPorProducto($producto->getId()) as $etiquetaProducto) {
        $idsMarcadas[] = $etiquetaProducto->getId();
    }
    ?>
    <h1>Editar producto</h1>

    <form action="actions/editar_producto_acc.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id_producto" value="<?= $producto->getId(); ?>">

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="<?= $producto->getNombre(); ?>" required>
        </div>
        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required><?= $producto->getDescripcion(); ?></textarea>
        </div>
        <div class="mb-3">
            <label for="precio" class="form-label">Precio</label>
            <input type="number" class="form-control" id="precio" name="precio" min="0" value="<?= $producto->getPrecio(); ?>" required>
        </div>
        <div class="mb-3">
            <label for="fecha_ingreso" class="form-label">Fecha de ingreso</label>
            <input type="date" class="form-control" id="fecha_ingreso" name="fecha_ingreso" value="<?= $producto->getFechaIngreso(); ?>" required>
        </div>
        <div class="mb-3">
            <p class="form-label">Imagen actual</p>
            <img src="../<?= $producto->getImg(); ?>" alt="Imagen actual de <?= $producto->getNombre(); ?>" width="100">
        </div>
        <div class="mb-3">
            <label for="imagen" class="form-label">Cambiar imagen (opcional)</label>
            <input class="form-control" type="file" id="imagen" name="imagen">
        </div>
        <div class="mb-3">
            <label for="id_categoria" class="form-label">Categoría</label>
            <select class="form-select" id="id_categoria" name="id_categoria" required>
                <?php foreach ($categorias as $categoria) { ?>
                    <?php
                    $seleccionada = '';
                    if ($categoria->getId() == $producto->getIdCategoria()) {
                        $seleccionada = 'selected';
                    }
                    ?>
                    <option value="<?= $categoria->getId(); ?>" <?= $seleccionada; ?>><?= ucfirst($categoria->getNombre()); ?></option>
                <?php } ?>
            </select>
        </div>
        <fieldset class="mb-3">
            <legend class="col-form-label">Etiquetas</legend>
            <?php foreach ($etiquetas as $etiqueta) { ?>
                <?php
                $tildada = '';
                if (in_array($etiqueta->getId(), $idsMarcadas)) {
                    $tildada = 'checked';
                }
                ?>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="etiquetas[]" id="etiqueta<?= $etiqueta->getId(); ?>" value="<?= $etiqueta->getId(); ?>" <?= $tildada; ?>>
                    <label class="form-check-label" for="etiqueta<?= $etiqueta->getId(); ?>"><?= $etiqueta->getNombre(); ?></label>
                </div>
            <?php } ?>
        </fieldset>

        <input type="submit" value="Guardar cambios" class="btn btn-warning">
        <a href="?seccion=productos" class="btn btn-danger">Cancelar</a>
    </form>
<?php } ?>