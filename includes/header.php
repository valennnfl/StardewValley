<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Almacén de Stardew Valley</title>

    <!--bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>

    <!--fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400..700&display=swap" rel="stylesheet">

    <!--main css-->
    <link rel="stylesheet" href="css/style.css">

    <!--ico-->
    <link rel="icon" type="image/x-icon" href="img/logo-sv.ico">
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-xxl navbar-light bg-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php">
                    <img src="img/logo-sv.webp" alt="Logo del Almacén de Stardew Valley" class="d-inline-block align-text-top">
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Mostrar u ocultar el menú">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavDropdown">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link" href="index.php?seccion=inicio">Inicio</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?seccion=productos">Productos</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?seccion=contacto">Contacto</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?seccion=alumna">Alumna</a></li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?seccion=carrito">Carrito<?php if (Carrito::cantidad_total() > 0) { ?> <span class="badge bg-secondary"><?= Carrito::cantidad_total() ?></span><?php } ?></a>
                        </li>
                        <?php if (Autenticacion::estaLogueado()) { ?>
                            <?php $datosNav = Autenticacion::getUsuario(); ?>
                            <li class="nav-item"><a class="nav-link" href="index.php?seccion=panel_usuario">Mi panel</a></li>
                            <?php if (Autenticacion::esAdmin()) { ?>
                                <li class="nav-item"><a class="nav-link" href="admin/index.php">Administración</a></li>
                            <?php } ?>
                            <?php
                            if (isset($datosNav['nombre_completo'])) {
                                $nombreMostrar = $datosNav['nombre_completo'];
                            } else {
                                $nombreMostrar = '';
                            }
                            if ($nombreMostrar == '') {
                                $nombreMostrar = $datosNav['username'];
                            }
                            ?>
                            <li class="nav-item"><span class="nav-link nav-greet">Hola, <?= htmlspecialchars($nombreMostrar) ?></span></li>
                            <li class="nav-item"><a class="nav-link" href="actions/logout_acc.php">Cerrar Sesión</a></li>
                        <?php } else { ?>
                            <li class="nav-item"><a class="nav-link" href="index.php?seccion=registro">Registrarse</a></li>
                            <li class="nav-item"><a class="nav-link" href="index.php?seccion=login">Iniciar Sesión</a></li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>