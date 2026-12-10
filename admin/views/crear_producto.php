<?php
$categorias = Categoria::listar();
$etiquetas = Etiqueta::listar();
?>
<h1>Agregar un nuevo producto</h1>

<form action="actions/crear_producto_acc.php" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" class="form-control" id="nombre" name="nombre" required>
    </div>
    <div class="mb-3">
        <label for="descripcion" class="form-label">Descripción</label>
        <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required></textarea>
    </div>
    <div class="mb-3">
        <label for="precio" class="form-label">Precio</label>
        <input type="number" class="form-control" id="precio" name="precio" min="0" required>
    </div>
    <div class="mb-3">
        <label for="fecha_ingreso" class="form-label">Fecha de ingreso</label>
        <input type="date" class="form-control" id="fecha_ingreso" name="fecha_ingreso" required>
    </div>
    <div class="mb-3">
        <label for="imagen" class="form-label">imagen</label>
        <input class="form-control" type="file" id="imagen" name="imagen" required>
    </div>
    <div class="mb-3">
        <label for="id_categoria" class="form-label">Categoría</label>
        <select class="form-select" id="id_categoria" name="id_categoria" required>
            <option value="">Seleccione una categoría</option>
            <?php foreach ($categorias as $categoria) { ?>
                <option value="<?= $categoria->getId(); ?>"><?= ucfirst($categoria->getNombre()); ?></option>
            <?php } ?>
        </select>
    </div>
    <fieldset class="mb-3">
        <legend class="col-form-label">Etiquetas</legend>
        <?php foreach ($etiquetas as $etiqueta) { ?>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="etiquetas[]" id="etiqueta<?= $etiqueta->getId(); ?>" value="<?= $etiqueta->getId(); ?>">
                <label class="form-check-label" for="etiqueta<?= $etiqueta->getId(); ?>"><?= $etiqueta->getNombre(); ?></label>
            </div>
        <?php } ?>
    </fieldset>

    <input type="submit" value="Crear" class="btn btn-primary">
    <a href="?seccion=productos" class="btn btn-danger">Cancelar</a>
</form>