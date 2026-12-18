<?php
require_once __DIR__ . '/../includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php?seccion=productos');
    exit;
}

if (isset($_POST['id'])) {
    $id = $_POST['id'];
} else {
    $id = false;
}

if (isset($_POST['cantidad'])) {
    $cantidad = $_POST['cantidad'];
} else {
    $cantidad = 1;
}

// agregar el producto al carrito
if ($id && is_numeric($id) && is_numeric($cantidad)) {
    if (Carrito::add_item((int) $id, (int) $cantidad)) {
        Alerta::add_alerta('success', 'Agregamos el producto a tu carrito.');
    } else {
        Alerta::add_alerta('warning', 'El producto que querés agregar no existe.');
    }
    header('Location: ../index.php?seccion=carrito');
    exit;
}

header('Location: ../index.php?seccion=productos');
