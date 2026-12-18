<?php
require_once("../../includes/init.php");
Autenticacion::verify(true, '../../');
require_once("../../clases/conexion.php");
require_once("../../clases/etiqueta.php");

try {
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $etiqueta = Etiqueta::buscarPorId((int) $_GET['id']);

        if ($etiqueta != null) {
            $etiqueta->delete();
        }
    }
} catch (Exception $e) {
    die("No se pudo borrar la etiqueta.");
}

header("Location: ../index.php?seccion=etiquetas");