<section id="contacto" class="container py-5">
    <div class="d-flex align-items-center gap-3">
        <img src="img/joja.webp" alt="Joja Co. Member Of The Year">
        <h1>Contacto</h1>
    </div>
    <p>¿Tenés una <strong>consulta</strong> para nosotros? <em>Escribinos</em>.</p>

    <form action="procesar-contacto.php" method="get">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Correo electrónico</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-3">
            <label for="mensaje" class="form-label">Mensaje</label>
            <textarea class="form-control" id="mensaje" name="mensaje" rows="4" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary d-block">Enviar</button>
    </form>
</section>