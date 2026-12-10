<?php
require_once 'clases/conexion.php';
require_once 'clases/producto.php';
require_once 'clases/categoria.php';
require_once 'clases/etiqueta.php';

require_once 'includes/funciones.php';


$secciones = ['inicio', 'productos', 'detalle', 'contacto', 'alumna'];

if (isset($_GET['seccion'])) {
    $seccion = $_GET['seccion'];
} else {
    $seccion = 'inicio';
}

$seccion = filtroVistas($seccion, $secciones, '404');

if ($seccion == '404') {
    http_response_code(404);
}

$archivo = 'secciones/' . $seccion . '.php';

include 'includes/header.php';
?>

<main class="d-flex flex-column">
    <?php include $archivo; ?>
</main>

<?php include 'includes/footer.php'; ?>