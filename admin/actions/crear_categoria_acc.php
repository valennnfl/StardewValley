<?php
require_once("../../includes/init.php");
Autenticacion::verify(true, '../../');
require_once("../../clases/conexion.php");
require_once("../../clases/categoria.php");

try {
    Categoria::insert($_POST['nombre'], $_POST['descripcion']);
} catch (Exception $e) {
    die("No se pudo crear la categoría.");
}

header("Location: ../index.php?seccion=categorias");