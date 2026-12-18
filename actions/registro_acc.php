<?php
require_once __DIR__ . '/../includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php?seccion=registro');
    exit;
}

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

if (isset($_POST['password2'])) {
    $password2 = $_POST['password2'];
} else {
    $password2 = '';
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
} elseif ($password != $password2) {
    $error = 'Las contraseñas no coinciden.';
} elseif (Usuario::buscarPorUsername($nombreUsuario) != null) {
    $error = 'Ese nombre de usuario ya está en uso.';
} elseif (Usuario::buscarPorEmail($email) != null) {
    $error = 'Ya existe una cuenta con ese correo electrónico.';
}

if ($error != '') {
    Alerta::add_alerta('danger', $error);
    header('Location: ../index.php?seccion=registro');
    exit;
}

try {
    // Los registros desde el sitio siempre son clientes (rol "usuario")
    Usuario::insert($nombreUsuario, $nombreCompleto, $email, password_hash($password, PASSWORD_DEFAULT), 'usuario');
    Alerta::add_alerta('success', 'Tu cuenta fue creada. Ya podés iniciar sesión.');
    header('Location: ../index.php?seccion=login');
} catch (Exception $e) {
    Alerta::add_alerta('danger', 'No se pudo crear la cuenta. Probá de nuevo más tarde.');
    header('Location: ../index.php?seccion=registro');
}
