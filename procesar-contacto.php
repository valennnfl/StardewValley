<?php
require_once 'includes/init.php';
include 'includes/header.php';
?>

<?php
$nombre = '';
$email = '';
$mensaje = '';

if (isset($_GET['nombre'])) {
    $nombre = htmlspecialchars($_GET['nombre']);
}
if (isset($_GET['email'])) {
    $email = htmlspecialchars($_GET['email']);
}
if (isset($_GET['mensaje'])) {
    $mensaje = htmlspecialchars($_GET['mensaje']);
}
?>

<main id="gracias" class="container py-5 d-flex flex-column flex-md-row justify-content-around align-items-center">
    <div>
        <?php if ($nombre == '' || $email == '' || $mensaje == '') { ?>
    
            <h1>Faltan datos</h1>
            <p>Para enviar tu consulta tenés que <strong>completar todos los campos</strong> del formulario.</p>
            <a href="index.php?seccion=contacto" class="btn btn-primary">Volver al formulario</a>
    
        <?php } else { ?>
    
            <h1>¡Gracias por escribirnos!</h1>
            <p>Recibimos tu consulta, <strong><?php echo $nombre; ?></strong>. <em>Te responderemos en breve.</em></p>
    
            <h2>Resumen de tu consulta</h2>
            <ul class="list-unstyled">
                <li><strong>Nombre:</strong> <?php echo $nombre; ?></li>
                <li><strong>Correo:</strong> <?php echo $email; ?></li>
                <li><strong>Mensaje:</strong> <?php echo $mensaje; ?></li>
                <li><strong>Fecha de envío:</strong> <?php echo date('d/m/Y H:i'); ?></li>
            </ul>
    
            <a href="index.php" class="btn btn-primary">Volver al inicio</a>
    
        <?php } ?>
    </div>
    <div>
        <img src="img/estrella.gif" alt="Estrella">
    </div>

</main>

<?php include 'includes/footer.php'; ?>