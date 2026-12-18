<?php
require_once("../../includes/init.php");
Autenticacion::verify(true, '../../');

try {
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $producto = Producto::buscarPorId((int) $_GET['id']);

        if ($producto != null) {
            $producto->delete();
            Imagen::borrarImagen("../../" . $producto->getImg());
        }
    }
} catch (Exception $e) {
    Alerta::add_alerta('danger', 'No se pudo borrar el producto. Es posible que ya figure en alguna compra.');
}

header("Location: ../index.php?seccion=productos");
