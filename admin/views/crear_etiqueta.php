<h1>Agregar una nueva etiqueta</h1>

<form action="actions/crear_etiqueta_acc.php" method="post">
    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" class="form-control" id="nombre" name="nombre" required>
    </div>
    <input type="submit" value="Crear" class="btn btn-primary">
    <a href="?seccion=etiquetas" class="btn btn-danger">Cancelar</a>
</form>