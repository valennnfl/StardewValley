<?php
$lista = Categoria::listar();
?>
<h1>Administración de categorías</h1>

<?php if (isset($_GET['error'])) { ?>
    <div class="alert alert-danger">
        No se pudo borrar la categoría porque <strong>tiene productos asociados</strong>. Cambiá o borrá esos productos primero.
    </div>
<?php } ?>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Opciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($lista as $categoria) { ?>
            <tr>
                <td><?= $categoria->getId(); ?></td>
                <td><?= ucfirst($categoria->getNombre()); ?></td>
                <td><?= $categoria->getDescripcion(); ?></td>
                <td>
                    <a href="?seccion=editar_categoria&id=<?= $categoria->getId(); ?>" class="btn btn-warning">Editar</a>
                    <a href="?seccion=borrar_categoria&id=<?= $categoria->getId(); ?>" class="btn btn-danger">Borrar</a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<a href="?seccion=crear_categoria" class="btn btn-primary">Crear categoría</a>