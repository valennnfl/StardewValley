<?php
require_once("../../includes/init.php");
Autenticacion::verify(true, '../../');
require_once("../../clases/conexion.php");
require_once("../../clases/categoria.php");

try {
    $categoria = Categoria::buscarPorId((int) $_POST['id_categoria']);

    if ($categoria == null) {
        die("La categoría no existe.");
    }
    $categoria->edit($_POST['nombre'], $_POST['descripcion']);
} catch (Exception $e) {
    die("No se pudo editar la categoría.");
}

header("Location: ../index.php?seccion=categorias");