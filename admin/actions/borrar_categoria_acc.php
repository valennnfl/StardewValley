<?php
require_once("../../includes/init.php");
Autenticacion::verify(true, '../../');
require_once("../../clases/conexion.php");
require_once("../../clases/categoria.php");

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $categoria = Categoria::buscarPorId((int) $_GET['id']);

    if ($categoria != null) {
        try {
            $categoria->delete();
        } catch (Exception $e) {
            header("Location: ../index.php?seccion=categorias&error=1");
            exit;
        }
    }
}

header("Location: ../index.php?seccion=categorias");