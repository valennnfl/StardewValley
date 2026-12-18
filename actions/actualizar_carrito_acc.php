<?php
require_once __DIR__ . '/../includes/init.php';

if (isset($_POST['q']) && is_array($_POST['q'])) {
    Carrito::actualizar_cantidades($_POST['q']);
    Alerta::add_alerta('success', 'Actualizamos las cantidades de tu carrito.');
}

header('Location: ../index.php?seccion=carrito');
