
<?php
$categorias = Categoria::listar();
$etiquetas = Etiqueta::listar();
$catElegida = '';
$etiquetaElegida = 0;
$filtroInvalido = false;

if (isset($_GET['cat'])) {
    $catElegida = $_GET['cat'];

    $categoriaExiste = false;

    foreach ($categorias as $cat) {
        if ($catElegida == $cat->getNombre()) {
            $categoriaExiste = true;
        }
    }

    if ($categoriaExiste) {
        $productos = Producto::listarPorCategoria($catElegida);
    } else {
        $filtroInvalido = true;
        $productos = [];
    }

} elseif (isset($_GET['etiqueta'])) {

    if (is_numeric($_GET['etiqueta']) && (int) $_GET['etiqueta'] > 0) {
        $etiquetaElegida = (int) $_GET['etiqueta'];

        $etiquetaExiste = Etiqueta::buscarPorId($etiquetaElegida);

        if ($etiquetaExiste) {
            $productos = Producto::listarPorEtiqueta($etiquetaElegida);
        } else {
            $filtroInvalido = true;
            $productos = [];
        }

    } else {
        $filtroInvalido = true;
        $productos = [];
    }

} else {
    $productos = Producto::listar();
}

$claseTodos = '';

if ($catElegida == '' && $etiquetaElegida == 0) {
    $claseTodos = 'active';
}
?>


<section class="container py-5">
    <div class="d-flex align-items-center gap-3">
        <img src="img/polyculture.webp" alt="Polyculture">
        <h1>Productos</h1>
    </div>
    <?php if ($filtroInvalido) { ?>

        <div class="alert alert-warning">
            El filtro seleccionado no existe. Volvé a seleccionar una categoría o etiqueta.
        </div>

    <?php } else { ?>

        <p>Mostrando <strong><?php echo count($productos); ?></strong> productos del almacén.</p>

    <?php } ?>

    <div class="mb-4">
        <a href="index.php?seccion=productos" class="btn btn-outline-primary <?php echo $claseTodos; ?>">Todos</a>
    </div>

    <div class="mb-4">
        <p><strong>Categorías</strong></p>
        <?php foreach ($categorias as $cat) { ?>
            <?php
            $clase = '';
            if ($catElegida == $cat->getNombre()) {
                $clase = 'active';
            }
            ?>
            <a href="index.php?seccion=productos&cat=<?php echo $cat->getNombre(); ?>" class="btn btn-outline-primary <?php echo $clase; ?>"><?php echo ucfirst($cat->getNombre()); ?>s</a>
        <?php } ?>
    </div>

    <div class="mb-4">
        <p><strong>Etiquetas</strong></p>
        <?php foreach ($etiquetas as $etiqueta) { ?>
            <?php
            $clase = '';
            if ($etiquetaElegida == $etiqueta->getId()) {
                $clase = 'active';
            }
            ?>
            <a href="index.php?seccion=productos&etiqueta=<?php echo $etiqueta->getId(); ?>" class="btn btn-outline-primary <?php echo $clase; ?>"><?php echo $etiqueta->getNombre(); ?></a>
        <?php } ?>
    </div>

    <?php if (!$filtroInvalido) { ?>
        <div class="row">
            <?php foreach ($productos as $producto) { ?>
                <?php include 'includes/tarjeta-producto.php'; ?>
            <?php } ?>
        </div>
    <?php } ?>
</section>