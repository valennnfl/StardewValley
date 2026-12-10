<?php

function filtroVistas($vista, $arrayaVerificar, $error) {
    if (in_array($vista, $arrayaVerificar)) {
        return $vista;
    } else {
        return $error;
    }
}

function formatearPrecio($precio) {
    return number_format($precio, 0, ',', '.') . ' g';
}

function formatearFecha($fecha) {
    return date('d/m/Y', strtotime($fecha));
}