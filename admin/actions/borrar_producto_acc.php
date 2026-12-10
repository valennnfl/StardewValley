<?php
require_once("../../clases/conexion.php");
require_once("../../clases/producto.php");
require_once("../../clases/imagen.php");

try {
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $producto = Producto::buscarPorId((int) $_GET['id']);

        if ($producto != null) {
            $producto->delete();
            Imagen::borrarImagen("../../" . $producto->getImg());
        }
    }
} catch (Exception $e) {
    die("No se pudo borrar el producto.");
}

header("Location: ../index.php?seccion=productos");