<?php
require_once("../clases/conexion.php");
require_once("../clases/producto.php");
require_once("../clases/categoria.php");
require_once("../clases/etiqueta.php");
require_once("../includes/funciones.php");

$secciones = ['inicio', 'productos', 'crear_producto', 'editar_producto', 'borrar_producto',
              'categorias', 'crear_categoria', 'editar_categoria', 'borrar_categoria',
              'etiquetas', 'crear_etiqueta', 'editar_etiqueta', 'borrar_etiqueta'];

if (isset($_GET['seccion'])) {
    $seccion = $_GET['seccion'];
} else {
    $seccion = 'inicio';
}

$vista = filtroVistas($seccion, $secciones, '404');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de administración - Almacén de Stardew Valley</title>

    <!--bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>

    <!--fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400..700&display=swap" rel="stylesheet">

    <!--main css-->
    <link rel="stylesheet" href="../css/style.css">

    <!--ico-->
    <link rel="icon" type="image/x-icon" href="../img/logo-sv.ico">
</head>
<body>
    <?php require_once("includes/header.php"); ?>

    <main id="main-admin" class="d-flex flex-column">
        <?php require_once("views/" . $vista . ".php"); ?>
    </main>

    <?php require_once("includes/footer.php"); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>