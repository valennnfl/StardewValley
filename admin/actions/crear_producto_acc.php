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
    $nombreImagen = Imagen::subirImagen("../../img/productos", $datosArchivo);

    $idProducto = Producto::insert(
        $postData['nombre'],
        (int) $postData['precio'],
        "img/productos/" . $nombreImagen,
        $postData['fecha_ingreso'],
        $postData['descripcion'],
        (int) $postData['id_categoria']
    );

    if (isset($postData['etiquetas'])) {
        Etiqueta::guardarEnProducto($idProducto, $postData['etiquetas']);
    }
} catch (Exception $e) {
    die("No se pudo crear el producto.");
}

header("Location: ../index.php?seccion=productos");