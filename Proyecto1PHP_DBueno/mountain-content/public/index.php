<?php
    include_once __DIR__ . '/../includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section py-5">
    <div class="container">
        <div class="row align-items-center min-vh-75">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold text-white mb-4">
                    Descubre la Montaña<br>
                    <span class="text-warning">Como Nunca Antes</span>
                </h1>
                <p class="lead text-white mb-4">
                    Únete a nuestra comunidad de amantes de la naturaleza. Encuentra rutas increíbles, 
                    comparte tus experiencias y conecta con otros aventureros.
                </p>
                <?php if (estaUsuario()):?>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="<?php echo $base_path; ?>routes/creative.php" class="btn btn-warning btn-lg px-4 py-2 fw-bold">
                            Crear ruta
                        </a>
                        <a href="<?php echo $base_path; ?>routes/list.php" class="btn btn-outline-light btn-lg px-4 py-2">
                            Ver listas
                        </a>
                    </div>
                <?php else: ?>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="<?php echo $base_path; ?>register.php" class="btn btn-warning btn-lg px-4 py-2 fw-bold">
                            ¡Regístrate aquí!
                        </a>
                        <a href="<?php echo $base_path; ?>login.php" class="btn btn-outline-light btn-lg px-4 py-2">
                            ¡Inicia sesión aquí!
                        </a>
                    </div>
                <?php endif;?>
            </div>
            <div class="col-lg-6 text-center">
                <div class="hero-image-placeholder bg-light bg-opacity-10 rounded-3 p-3">
                    <img src="<?php echo $base_path; ?>../assets/images/montanas_8_orig.jpg" alt="Montañas" class="img-fluid rounded-3">
                </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2 class="fw-bold text-dark mb-3">¿Qué hacer ahora?</h2>
                <p class="text-muted lead">¡Planifica tu viaje y/o explora rutas nuevas!</p>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-12 col-md-5 col-lg-4 mb-4">
                <a href="<?php echo $base_path; ?>routes/creative.php" class="btn btn-primary btn-lg w-100 py-3 d-flex align-items-center justify-content-center">
                    <i class="fas fa-plus-circle me-3 fs-4"></i>
                    <span class="fw-bold">Crear Nueva Ruta</span>
                </a>
            </div>
            <div class="col-12 col-md-5 col-lg-4 mb-4">
                <a href="<?php echo $base_path; ?>routes/list.php" class="btn btn-outline-primary btn-lg w-100 py-3 d-flex align-items-center justify-content-center">
                    <i class="fas fa-route me-3 fs-4"></i>
                    <span class="fw-bold">Ver Rutas</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-gradient" style="background: linear-gradient(135deg, #74ABE2, #5563DE);">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h2 class="fw-bold text-dark mb-3">¿Listo para la Aventura?</h2>
                <p class="text-dark mb-4">Regístrate ahora y comienza a explorar el mundo de la montaña</p>
                <a href="<?php echo $base_path; ?>register.php" class="btn btn-light btn-lg px-5 py-3 fw-bold">
                    Crear Cuenta Gratis
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-3">
                <h3 class="fw-bold text-primary display-4">500+</h3>
                <p class="text-muted">Rutas Disponibles</p>
            </div>
            <div class="col-md-3">
                <h3 class="fw-bold text-success display-4">2K+</h3>
                <p class="text-muted">Aventureros Activos</p>
            </div>
            <div class="col-md-3">
                <h3 class="fw-bold text-warning display-4">50+</h3>
                <p class="text-muted">Provincias Cubiertas</p>
            </div>
            <div class="col-md-3">
                <h3 class="fw-bold text-info display-4">4.8★</h3>
                <p class="text-muted">Valoración Media</p>
            </div>
        </div>
    </div>
</section>

<style>
    .hero-section {
        background: linear-gradient(135deg, #74ABE2, #5563DE);
        min-height: 80vh;
        display: flex;
        align-items: center;
    }
    
    .min-vh-75 {
        min-height: 75vh;
    }
    
    .hero-image-placeholder {
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.2);
    }
</style>

</main>

<?php
    include_once __DIR__ . '/../includes/footer.php';
?>