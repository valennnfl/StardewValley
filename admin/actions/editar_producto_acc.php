<?php
require_once("../../includes/init.php");
Autenticacion::verify(true, '../../');
require_once("../../clases/conexion.php");
require_once("../../clases/producto.php");
require_once("../../clases/etiqueta.php");
require_once("../../clases/imagen.php");

$postData = $_POST;
$datosArchivo = $_FILES['imagen'];

try {
    $producto = Producto::buscarPorId((int) $postData['id_producto']);

    if ($producto == null) {
        die("El producto no existe.");
    }

    if (!empty($datosArchivo['tmp_name'])) {
        Imagen::borrarImagen("../../" . $producto->getImg());
        $nombreImagen = Imagen::subirImagen("../../img/productos", $datosArchivo);
        $img = "img/productos/" . $nombreImagen;
    } else {
        $img = $producto->getImg();
    }

    $producto->edit(
        $postData['nombre'],
        (int) $postData['precio'],
        $img,
        $postData['fecha_ingreso'],
        $postData['descripcion'],
        (int) $postData['id_categoria']
    );

    $etiquetas = [];
    if (isset($postData['etiquetas'])) {
        $etiquetas = $postData['etiquetas'];
    }
    Etiqueta::guardarEnProducto($producto->getId(), $etiquetas);
} catch (Exception $e) {
    die("No se pudo editar el producto.");
}

header("Location: ../index.php?seccion=productos");