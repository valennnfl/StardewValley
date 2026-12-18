<?php
require_once("../../includes/init.php");
Autenticacion::verify(true, '../../');

if (isset($_POST['nombre_usuario'])) {
    $nombreUsuario = trim($_POST['nombre_usuario']);
} else {
    $nombreUsuario = '';
}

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

if (isset($_POST['rol'])) {
    $rol = $_POST['rol'];
} else {
    $rol = 'usuario';
}

$error = '';
if ($nombreUsuario == '' || $nombreCompleto == '' || $email == '' || $password == '') {
    $error = 'Completá todos los campos.';
} elseif (strlen($nombreUsuario) < 3 || strlen($nombreUsuario) > 25) {
    $error = 'El nombre de usuario debe tener entre 3 y 25 caracteres.';
} elseif (strlen($nombreCompleto) > 50) {
    $error = 'El nombre completo puede tener hasta 50 caracteres.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'El correo electrónico no es válido.';
} elseif (strlen($password) < 6) {
    $error = 'La contraseña debe tener al menos 6 caracteres.';
} elseif (!in_array($rol, Autenticacion::rolesAsignables())) {
    $error = 'No podés asignar ese rol.';
} elseif (Usuario::buscarPorUsername($nombreUsuario) != null) {
    $error = 'Ese nombre de usuario ya está en uso.';
} elseif (Usuario::buscarPorEmail($email) != null) {
    $error = 'Ya existe un usuario con ese correo electrónico.';
}

if ($error != '') {
    Alerta::add_alerta('danger', $error);
    header("Location: ../index.php?seccion=crear_usuario");
    exit;
}

try {
    Usuario::insert($nombreUsuario, $nombreCompleto, $email, password_hash($password, PASSWORD_DEFAULT), $rol);
    Alerta::add_alerta('success', 'Se creó el usuario correctamente.');
} catch (Exception $e) {
    Alerta::add_alerta('danger', 'No se pudo crear el usuario.');
}

header("Location: ../index.php?seccion=usuarios");
