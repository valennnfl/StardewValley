<?php
require_once("../../includes/init.php");
Autenticacion::verify(true, '../../');
require_once("../../clases/conexion.php");
require_once("../../clases/etiqueta.php");

try {
    Etiqueta::insert($_POST['nombre']);
} catch (Exception $e) {
    die("No se pudo crear la etiqueta.");
}

header("Location: ../index.php?seccion=etiquetas");