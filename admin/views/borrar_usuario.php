<?php
$usuario = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $usuario = Usuario::buscarPorId((int) $_GET['id']);
}
?>

<?php if ($usuario == null) { ?>
    <h1>Usuario no encontrado</h1>
    <a href="?seccion=usuarios" class="btn btn-primary">Volver</a>
<?php } elseif (!Autenticacion::puedeGestionar($usuario) || $usuario->getId() == Autenticacion::getId()) { ?>
    <h1>No se puede borrar</h1>
    <p>No podés borrar tu propio usuario ni el de un <strong>superadministrador</strong>.</p>
    <a href="?seccion=usuarios" class="btn btn-primary">Volver</a>
<?php } else { ?>
    <h1>Borrar usuario</h1>
    <p>¿Seguro que querés <strong>eliminar</strong> este usuario? <em>Solo se puede si no realizó compras.</em></p>

    <ul class="list-unstyled">
        <li><strong>Usuario:</strong> <?= htmlspecialchars($usuario->getNombreUsuario()); ?></li>
        <li><strong>Nombre:</strong> <?= htmlspecialchars((string) $usuario->getNombreCompleto()); ?></li>
        <li><strong>Rol:</strong> <?= $usuario->getRol(); ?></li>
    </ul>

    <div class="d-flex">
      <a href="actions/borrar_usuario_acc.php?id=<?= $usuario->getId(); ?>" class="btn btn-danger">Eliminar</a>
      <a href="?seccion=usuarios" class="btn btn-primary">Cancelar</a>
    </div>
<?php } ?>
