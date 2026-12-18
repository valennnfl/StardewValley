<?php
$datosNav = Autenticacion::getUsuario();
?>

<header>
    <nav id="nav-admin" class="navbar navbar-expand-xxl bg-body-tertiary">
        <div class="container-fluid">
            <h1>Administración</h1>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Mostrar u ocultar el menú">
                <span class="navbar-toggler-icon"></span>
            </button>

          <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php?seccion=inicio">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?seccion=productos">Productos</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?seccion=categorias">Categorías</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?seccion=etiquetas">Etiquetas</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?seccion=usuarios">Usuarios</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?seccion=compras">Compras</a></li>
                <li class="nav-item"><a class="nav-link" href="../index.php">Ver sitio</a></li>
                <li class="nav-item">
                    <span class="nav-link nav-greet-admin">
                        Hola, <?= htmlspecialchars($datosNav['nombre_completo']) ?>
                    </span>
                </li>
                <li class="nav-item"><a class="nav-link" href="../actions/logout_acc.php">Cerrar sesión</a></li>
            </ul>
          </div>
        </div>
    </nav>
</header>