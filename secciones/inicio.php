<?php
$destacados = [];
$ids = [10, 3, 1, 13];
foreach ($ids as $idDestacado) {
    $destacados[] = Producto::buscarPorId($idDestacado);
}
?>

<section id="intro" class="container py-5">
    <h1>Bienvenidos al Almacén de <br><span>Stardew Valley</span></h1>
    <p>La tienda del <strong>Pueblo Pelícano</strong> con todo lo que necesitás para tu granja.</p>
</section>

<section id="destacados" class="container pb-5">
  <div class="d-flex gap-2 align-items-center">
    <img src="./img/primavera.png" alt="Primavera">
    <h2>Productos actualizados para <em>esta primavera</em></h2>
  </div>
    <div class="row">
        <?php foreach ($destacados as $producto){
            include 'includes/tarjeta-producto.php';
        } ?>
    </div>
        <a href="index.php?seccion=productos&id=" class="btn btn-primary d-block mx-auto">Ver más</a>
</section>