<?php
require_once("../../includes/init.php");
Autenticacion::verify(true, '../../');
require_once("../../clases/conexion.php");
require_once("../../clases/etiqueta.php");

try {
    $etiqueta = Etiqueta::buscarPorId((int) $_POST['id_etiqueta']);

    if ($etiqueta == null) {
        die("La etiqueta no existe.");
    }
    $etiqueta->edit($_POST['nombre']);
} catch (Exception $e) {
    die("No se pudo editar la etiqueta.");
}

header("Location: ../index.php?seccion=etiquetas");