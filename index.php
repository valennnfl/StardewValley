<?php
require_once 'includes/init.php';

$secciones = ['inicio', 'productos', 'detalle', 'contacto', 'alumna',
              'login', 'registro', 'carrito', 'checkout', 'panel_usuario'];

$restringidas = ['checkout', 'panel_usuario'];

if (isset($_GET['seccion'])) {
    $seccion = $_GET['seccion'];
} else {
    $seccion = 'inicio';
}

$seccion = filtroVistas($seccion, $secciones, '404');

if ($seccion == '404') {
    http_response_code(404);
}

if (in_array($seccion, $restringidas)) {
    Autenticacion::verify(false);
}

$archivo = 'secciones/' . $seccion . '.php';

include 'includes/header.php';
?>

<main class="d-flex flex-column">
    <?php $alertas = Alerta::get_alertas(); ?>
    <?php if ($alertas != null) { ?>
        <div class="container pb-0"><?= $alertas ?></div>
    <?php } ?>

    <?php include $archivo; ?>
</main>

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

<?php include 'includes/footer.php'; ?>
