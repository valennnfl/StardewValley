<?php
$usuario = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $usuario = Usuario::buscarPorId((int) $_GET['id']);
}
?>

<?php if ($usuario == null) { ?>
    <h1>Usuario no encontrado</h1>
    <a href="?seccion=usuarios" class="btn btn-primary">Volver</a>
<?php } elseif (!Autenticacion::puedeGestionar($usuario)) { ?>
    <h1>Sin permisos</h1>
    <p>No tenés permisos para editar a un <strong>superadministrador</strong>.</p>
    <a href="?seccion=usuarios" class="btn btn-primary">Volver</a>
<?php } else { ?>
    <h1>Editar usuario</h1>

    <form action="actions/editar_usuario_acc.php" method="post">
        <input type="hidden" name="id_usuario" value="<?= $usuario->getId(); ?>">

        <div class="mb-3">
            <label for="nombre_usuario" class="form-label">Nombre de usuario</label>
            <input type="text" class="form-control" id="nombre_usuario" value="<?= htmlspecialchars($usuario->getNombreUsuario()); ?>" disabled>
        </div>
        <div class="mb-3">
            <label for="nombre_completo" class="form-label">Nombre completo</label>
            <input type="text" class="form-control" id="nombre_completo" name="nombre_completo" maxlength="50" value="<?= htmlspecialchars((string) $usuario->getNombreCompleto()); ?>" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Correo electrónico</label>
            <input type="email" class="form-control" id="email" name="email" maxlength="100" value="<?= htmlspecialchars((string) $usuario->getEmail()); ?>" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Nueva contraseña (dejala vacía para no cambiarla)</label>
            <input type="password" class="form-control" id="password" name="password" minlength="6">
        </div>
        <div class="mb-3">
            <label for="rol" class="form-label">Rol</label>
            <?php
            $esUnoMismo = false;
            $deshabilitado = '';
            if ($usuario->getId() == Autenticacion::getId()) {
                $esUnoMismo = true;
                $deshabilitado = 'disabled';
            }
            ?>
            <select class="form-select" id="rol" name="rol" <?= $deshabilitado; ?> required>
                <?php foreach (Autenticacion::rolesAsignables() as $rol) { ?>
                    <?php
                    $seleccionado = '';
                    if ($rol == $usuario->getRol()) {
                        $seleccionado = 'selected';
                    }
                    ?>
                    <option value="<?= $rol; ?>" <?= $seleccionado; ?>><?= ucfirst($rol); ?></option>
                <?php } ?>
            </select>
            <?php if ($esUnoMismo) { ?>
                <div class="form-text">No podés cambiar tu propio rol.</div>
            <?php } ?>
        </div>

        <input type="submit" value="Guardar cambios" class="btn btn-warning">
        <a href="?seccion=usuarios" class="btn btn-danger">Cancelar</a>
    </form>
<?php } ?>
