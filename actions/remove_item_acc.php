<?php
require_once __DIR__ . '/../includes/init.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
} else {
    $id = false;
}

if ($id && is_numeric($id)) {
    Carrito::remove_item((int) $id);
    Alerta::add_alerta('info', 'Quitamos el producto del carrito.');
}

header('Location: ../index.php?seccion=carrito');
