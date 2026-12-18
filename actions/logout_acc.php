<?php
require_once __DIR__ . '/../includes/init.php';

Autenticacion::log_out();
Alerta::add_alerta('success', 'Cerraste la sesión correctamente.');

header('Location: ../index.php?seccion=login');
