<?php
class Imagen
{
    public static function subirImagen(string $carpeta, array $datosArchivo): string
    {
        $partes = explode(".", $datosArchivo['name']);
        $extension = strtolower(end($partes));

        $permitidas = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($extension, $permitidas)) {
            throw new Exception("Formato de imagen no permitido");
        }

        $nombreNuevo = time() . "." . $extension;

        $subido = move_uploaded_file($datosArchivo['tmp_name'], $carpeta . "/" . $nombreNuevo);
        if (!$subido) {
            throw new Exception("No se pudo subir la imagen");
        }
        return $nombreNuevo;
    }

    public static function borrarImagen(string $ruta): void
    {
        if (file_exists($ruta)) {
            unlink($ruta);
        }
    }
}