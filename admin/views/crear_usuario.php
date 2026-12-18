<h1>Agregar un nuevo usuario</h1>

<form action="actions/crear_usuario_acc.php" method="post">
    <div class="mb-3">
        <label for="nombre_usuario" class="form-label">Nombre de usuario</label>
        <input type="text" class="form-control" id="nombre_usuario" name="nombre_usuario" minlength="3" maxlength="25" required>
    </div>
    <div class="mb-3">
        <label for="nombre_completo" class="form-label">Nombre completo</label>
        <input type="text" class="form-control" id="nombre_completo" name="nombre_completo" maxlength="50" required>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Correo electrónico</label>
        <input type="email" class="form-control" id="email" name="email" maxlength="100" required>
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Contraseña (mínimo 6 caracteres)</label>
        <input type="password" class="form-control" id="password" name="password" minlength="6" required>
    </div>
    <div class="mb-3">
        <label for="rol" class="form-label">Rol</label>
        <select class="form-select" id="rol" name="rol" required>
            <?php foreach (Autenticacion::rolesAsignables() as $rol) { ?>
                <option value="<?= $rol; ?>"><?= ucfirst($rol); ?></option>
            <?php } ?>
        </select>
    </div>

    <input type="submit" value="Crear" class="btn btn-primary">
    <a href="?seccion=usuarios" class="btn btn-danger">Cancelar</a>
</form>
