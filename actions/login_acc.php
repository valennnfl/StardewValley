<?php
require_once __DIR__ . '/../includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php?seccion=login');
    exit;
}

if (isset($_POST['usuario'])) {
    $usuario = trim($_POST['usuario']);
} else {
    $usuario = '';
}

if (isset($_POST['password'])) {
    $password = $_POST['password'];
} else {
    $password = '';
}

if ($usuario == '' || $password == '') {
    Alerta::add_alerta('warning', 'Completá el usuario y la contraseña.');
    header('Location: ../index.php?seccion=login');
    exit;
}

$rol = Autenticacion::log_in($usuario, $password);

if ($rol === null) {
    header('Location: ../index.php?seccion=login');
    exit;
}

$datos = Autenticacion::getUsuario();
Alerta::add_alerta('success', '¡Bienvenido/a, ' . $datos['nombre_completo'] . '!');

if ($rol == 'usuario') {
    header('Location: ../index.php');
} else {
    header('Location: ../admin/index.php');
}
