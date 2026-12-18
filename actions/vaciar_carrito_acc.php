<?php
require_once __DIR__ . '/../includes/init.php';

Carrito::clear_items();
Alerta::add_alerta('info', 'Vaciaste tu carrito.');

header('Location: ../index.php?seccion=carrito');
