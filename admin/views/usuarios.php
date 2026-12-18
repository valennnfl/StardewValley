<?php
$lista = Usuario::listar();
?>
<h1>Administración de usuarios</h1>

<div class="table-responsive">
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Usuario</th>
            <th>Nombre completo</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Opciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($lista as $usuario) { ?>
            <tr>
                <td><?= $usuario->getId(); ?></td>
                <td><?= htmlspecialchars($usuario->getNombreUsuario()); ?></td>
                <td><?= htmlspecialchars((string) $usuario->getNombreCompleto()); ?></td>
                <td><?= htmlspecialchars((string) $usuario->getEmail()); ?></td>
                <td><span class="badge bg-secondary"><?= $usuario->getRol(); ?></span></td>
                <td>
                    <?php if (Autenticacion::puedeGestionar($usuario)) { ?>
                        <a href="?seccion=editar_usuario&id=<?= $usuario->getId(); ?>" class="btn btn-warning">Editar</a>
                        <?php if ($usuario->getId() != Autenticacion::getId()) { ?>
                            <a href="?seccion=borrar_usuario&id=<?= $usuario->getId(); ?>" class="btn btn-danger">Borrar</a>
                        <?php } ?>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>
</div>

<a href="?seccion=crear_usuario" class="btn btn-primary">Crear usuario</a>
