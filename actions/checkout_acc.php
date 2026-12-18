<?php
require_once __DIR__ . '/../includes/init.php';

// solo compran usuarios logueados
Autenticacion::verify(false, '../');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php?seccion=carrito');
    exit;
}

$items = Carrito::get_carrito();
$userID = Autenticacion::getId();

try {
    Checkout::registrar_compra($userID, $items);
    Carrito::clear_items();

    Alerta::add_alerta('success', '¡Gracias por tu compra! Ya está registrada en tu historial.');
    header('Location: ../index.php?seccion=panel_usuario');
} catch (PDOException $e) {
    Alerta::add_alerta('danger', 'No se pudo finalizar la compra. Probá de nuevo más tarde.');
    header('Location: ../index.php?seccion=carrito');
} catch (Exception $e) {
    Alerta::add_alerta('warning', $e->getMessage());
    header('Location: ../index.php?seccion=carrito');
}
