<section id="login" class="container py-5">
<?php if (Autenticacion::estaLogueado()) { ?>
    <?php $datos = Autenticacion::getUsuario(); ?>
    <h1>Ya iniciaste sesión</h1>
    <p>Estás conectado/a como <strong><?= htmlspecialchars($datos['nombre_completo']) ?></strong>.</p>
    <a href="actions/logout_acc.php" class="btn btn-primary">Cerrar sesión</a>
<?php } else { ?>
    <h1>Iniciar sesión</h1>
    <p>Ingresá con tu <strong>usuario</strong> y <strong>contraseña</strong> para comprar en el almacén.</p>

    <form action="actions/login_acc.php" method="post">
        <div class="mb-3">
            <label for="usuario" class="form-label">Usuario o correo electrónico</label>
            <input type="text" class="form-control" id="usuario" name="usuario" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary d-block">Iniciar sesión</button>
        <p class="mt-3 mb-0">¿No tenés cuenta? <a href="index.php?seccion=registro">Registrate acá</a>.</p>
    </form>
<?php } ?>
</section>
