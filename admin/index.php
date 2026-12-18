<?php
require_once("../includes/init.php");

// Todo el panel es solo para admin / superadmin (se verifica antes de imprimir HTML)
Autenticacion::verify(true, '../');

$secciones = ['inicio', 'productos', 'crear_producto', 'editar_producto', 'borrar_producto',
              'categorias', 'crear_categoria', 'editar_categoria', 'borrar_categoria',
              'etiquetas', 'crear_etiqueta', 'editar_etiqueta', 'borrar_etiqueta',
              'usuarios', 'crear_usuario', 'editar_usuario', 'borrar_usuario', 'compras'];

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
        <?= Alerta::get_alertas(); ?>
        <?php require_once("views/" . $vista . ".php"); ?>
    </main>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            var mensajes = document.querySelectorAll('.mensaje-automatico');

            mensajes.forEach(function(mensaje) {

                setTimeout(function() {
                    var alerta = bootstrap.Alert.getOrCreateInstance(mensaje);
                    alerta.close();
                }, 2000);

            });

        });
    </script>
</body>
</html>