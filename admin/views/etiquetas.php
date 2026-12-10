<?php
$lista = Etiqueta::listar();
?>
<h1>Administración de etiquetas</h1>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Opciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($lista as $etiqueta) { ?>
            <tr>
                <td><?= $etiqueta->getId(); ?></td>
                <td><?= $etiqueta->getNombre(); ?></td>
                <td>
                    <a href="?seccion=editar_etiqueta&id=<?= $etiqueta->getId(); ?>" class="btn btn-warning">Editar</a>
                    <a href="?seccion=borrar_etiqueta&id=<?= $etiqueta->getId(); ?>" class="btn btn-danger">Borrar</a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<a href="?seccion=crear_etiqueta" class="btn btn-primary">Crear etiqueta</a>