<?php
require_once("../../includes/init.php");
Autenticacion::verify(true, '../../');

if (isset($_POST['nombre_completo'])) {
    $nombreCompleto = trim($_POST['nombre_completo']);
} else {
    $nombreCompleto = '';
}

if (isset($_POST['email'])) {
    $email = trim($_POST['email']);
} else {
    $email = '';
}

if (isset($_POST['password'])) {
    $password = $_POST['password'];
} else {
    $password = '';
}

try {
    if (isset($_POST['id_usuario'])) {
        $idUsuario = (int) $_POST['id_usuario'];
    } else {
        $idUsuario = 0;
    }

    $usuario = Usuario::buscarPorId($idUsuario);

    if ($usuario == null) {
        Alerta::add_alerta('danger', 'El usuario no existe.');
        header("Location: ../index.php?seccion=usuarios");
        exit;
    }

    if (!Autenticacion::puedeGestionar($usuario)) {
        Alerta::add_alerta('danger', 'No tenés permisos para editar a un superadministrador.');
        header("Location: ../index.php?seccion=usuarios");
        exit;
    }

    // nadie puede cambiarse el rol a sí mismo
    if ($usuario->getId() == Autenticacion::getId()) {
        $rol = $usuario->getRol();
    } else {
        if (isset($_POST['rol'])) {
            $rol = $_POST['rol'];
        } else {
            $rol = '';
        }
    }

    $existente = Usuario::buscarPorEmail($email);

    $error = '';
    if ($nombreCompleto == '' || $email == '') {
        $error = 'Completá el nombre y el correo.';
    } elseif (strlen($nombreCompleto) > 50) {
        $error = 'El nombre completo puede tener hasta 50 caracteres.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'El correo electrónico no es válido.';
    } elseif ($existente != null && $existente->getId() != $usuario->getId()) {
        $error = 'Ya existe otro usuario con ese correo electrónico.';
    } elseif (!in_array($rol, Autenticacion::rolesAsignables())) {
        $error = 'No podés asignar ese rol.';
    } elseif ($password != '' && strlen($password) < 6) {
        $error = 'La nueva contraseña debe tener al menos 6 caracteres.';
    }

    if ($error != '') {
        Alerta::add_alerta('danger', $error);
        header("Location: ../index.php?seccion=editar_usuario&id=" . $usuario->getId());
        exit;
    }

    $usuario->edit($nombreCompleto, $email, $rol);

    if ($password != '') {
        $usuario->cambiarPassword(password_hash($password, PASSWORD_DEFAULT));
    }

    Alerta::add_alerta('success', 'Se guardaron los cambios del usuario.');
} catch (Exception $e) {
    Alerta::add_alerta('danger', 'No se pudo editar el usuario.');
}

header("Location: ../index.php?seccion=usuarios");
