<?php
require_once("../../includes/init.php");
Autenticacion::verify(true, '../../');

try {
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $usuario = Usuario::buscarPorId((int) $_GET['id']);

        if ($usuario != null) {
            if ($usuario->getId() == Autenticacion::getId()) {
                Alerta::add_alerta('danger', 'No podés borrar tu propio usuario.');
            } elseif (!Autenticacion::puedeGestionar($usuario)) {
                Alerta::add_alerta('danger', 'No tenés permisos para borrar a un superadministrador.');
            } else {
                $usuario->delete();
                Alerta::add_alerta('success', 'Se borró el usuario.');
            }
        }
    }
} catch (Exception $e) {
    Alerta::add_alerta('danger', 'No se pudo borrar el usuario. Es posible que tenga compras registradas.');
}

header("Location: ../index.php?seccion=usuarios");
