<h1>Agregar una nueva categoría</h1>

<form action="actions/crear_categoria_acc.php" method="post">
    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" class="form-control" id="nombre" name="nombre" required>
    </div>
    <div class="mb-3">
        <label for="descripcion" class="form-label">Descripción</label>
        <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required></textarea>
    </div>
    <input type="submit" value="Crear" class="btn btn-primary">
    <a href="?seccion=categorias" class="btn btn-danger">Cancelar</a>
</form>