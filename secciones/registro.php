<section id="registro" class="container py-5">
<?php if (Autenticacion::estaLogueado()) { ?>
    <h1>Ya tenés una sesión iniciada</h1>
    <a href="index.php" class="btn btn-primary">Volver al inicio</a>
<?php } else { ?>
    <h1>Crear una cuenta</h1>
    <p>Registrate para poder <strong>comprar</strong> en el almacén y ver tu <em>historial de compras</em>.</p>

    <form action="actions/registro_acc.php" method="post">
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
            <label for="password2" class="form-label">Repetir contraseña</label>
            <input type="password" class="form-control" id="password2" name="password2" minlength="6" required>
        </div>
        <button type="submit" class="btn btn-primary d-block">Crear cuenta</button>
        <p class="mt-3 mb-0">¿Ya tenés cuenta? <a href="index.php?seccion=login">Iniciá sesión</a>.</p>
    </form>
<?php } ?>
</section>
