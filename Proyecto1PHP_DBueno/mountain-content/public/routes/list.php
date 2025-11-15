<?php
    //Incluimos una única vez el contenido del directorio
    include_once __DIR__ . '/../../includes/header.php';
    //Aquí si no hay un usuario logeado, reedirigimos la página a 'login.php'
    if (!estaUsuario()) {
        header('Location: ../login.php');
        exit();
    }
    //Aquí cojemos la sesión de 'rutas' (el array donde se guardan las rutas) y si no hay nada, creará un array vacio 
    $rutas = $_SESSION['rutas'] ?? [];
?>
<style>
    body {
        background: linear-gradient(135deg, #74ABE2, #5563DE);
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .routes-container {
        margin-top: 2rem;
        margin-bottom: 3rem;
    }
    
    .route-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
        transition: all 0.3s ease;
        border: none;
        overflow: hidden;
    }
    
    .route-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
    }
    
    .route-header {
        background: linear-gradient(135deg, #5563DE, #74ABE2);
        color: white;
        padding: 1.5rem;
    }
    
    .route-body {
        padding: 1.5rem;
    }
    
    .route-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
        gap: 1rem;
        margin: 1.5rem 0;
    }
    
    .stat-item {
        text-align: center;
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 10px;
        border-left: 4px solid #5563DE;
    }
    
    .stat-value {
        font-size: 1.5rem;
        font-weight: bold;
        color: #5563DE;
        display: block;
    }
    
    .stat-label {
        font-size: 0.85rem;
        color: #666;
    }
    
    .badge-difficulty {
        font-size: 0.8rem;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
    }
    
    .badge-facil {
        background: #28a745;
        color: white;
    }
    
    .badge-moderada {
        background: #ffc107;
        color: #000;
    }
    
    .badge-dificil {
        background: #fd7e14;
        color: white;
    }
    
    .badge-muy-dificil {
        background: #dc3545;
        color: white;
    }
    
    .epoca-tag {
        display: inline-block;
        background: #e9ecef;
        padding: 0.3rem 0.8rem;
        border-radius: 15px;
        font-size: 0.8rem;
        margin: 0.2rem;
        color: #495057;
    }
    
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }
    
    .empty-state i {
        font-size: 4rem;
        color: #74ABE2;
        margin-bottom: 1.5rem;
    }
    
    .level-indicator {
        display: flex;
        align-items: center;
        margin: 0.5rem 0;
    }
    
    .level-dots {
        display: flex;
        margin-left: 1rem;
    }
    
    .level-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        margin: 0 2px;
        background: #dee2e6;
    }
    
    .level-dot.active {
        background: #5563DE;
    }
    
    .btn-ver-ruta {
        background: linear-gradient(135deg, #5563DE, #74ABE2);
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-ver-ruta:hover {
        background: linear-gradient(135deg, #3947b0, #5563DE);
        transform: translateY(-2px);
        color: white;
    }
    
    .section-title {
        color: white;
        font-weight: 700;
        margin-bottom: 2rem;
        text-align: center;
    }
    
    /* Estilos para las imágenes */
    .route-image {
        transition: transform 0.3s ease;
    }
    
    .route-image:hover {
        transform: scale(1.05);
    }
    
    .carousel-control-prev,
    .carousel-control-next {
        width: 40px;
        height: 40px;
        background: rgba(0, 0, 0, 0.5);
        border-radius: 50%;
        top: 50%;
        transform: translateY(-50%);
        margin: 0 10px;
    }
    
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        width: 20px;
        height: 20px;
    }
    
    .carousel-indicators {
        bottom: -30px;
    }
    
    .carousel-indicators button {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin: 0 3px;
    }
</style>

<div class="container routes-container">
    <div class="row">
        <div class="col-12">
            <h1 class="section-title">Mis Rutas Creadas</h1>
            
            <!--Si el array de rutas está vacio-->
            <?php if (empty($rutas)): ?>
                <div class="empty-state">
                    <i class="fas fa-route"></i>
                    <h3>No has creado ninguna ruta aún</h3>
                    <p class="text-muted mb-4">¡Comienza a crear tu primera ruta de montaña!</p>
                    <!--Botón que reedirige a la página creative.php, en $base_path se guarda el prefijo de la URL de la página-->
                    <a href="<?php echo $base_path; ?>../creative.php" class="btn btn-ver-ruta">
                        <i class="fas fa-plus me-2"></i>Crear Mi Primera Ruta
                    </a>
                </div>
            
            <!--Si no está vacía-->
            <?php else: ?>
                <div class="row">
                    <!--Recorremos cada ruta del array "$rutas" y en cada iteración movemos cada una a una variable llamada "$ruta"-->
                    <?php foreach ($rutas as $i => $ruta): ?>
                        <div class="col-12 col-lg-6 col-xl-4 mb-4">
                            <div class="route-card">
                                <div class="route-header position-relative">
                                    <!--Si el apartado de 'Foto' de la ruta guardada en "$ruta" no está vacio-->
                                    <?php if (!empty($ruta['Foto'])): ?>
                                        <div class="route-images mb-3">
                                            <!--Creamos un carrusel único para cada ruta usando el índice "$i"-->
                                            <div id="carouselRuta<?php echo $i; ?>" class="carousel slide" data-bs-ride="carousel">
                                                <div class="carousel-inner">
                                                    <!--Recorremos cada foto de la ruta actual-->
                                                    <?php foreach ($ruta['Foto'] as $fotoI => $foto): ?>
                                                        <!--La primera imagen (índice 0) será la activa, las demás no-->
                                                        <div class="carousel-item <?php echo $fotoI === 0 ? 'active' : ''; ?>">
                                                            <!--Mostramos la imagen desde la carpeta 'photos/' usando el nombre guardado en "$foto"-->
                                                            <img src="<?php echo $base_path; ?>photos/<?php echo htmlspecialchars($foto); ?>" 
                                                                 class="d-block w-100 route-image" 
                                                                 alt="Imagen de ruta <?php echo $i + 1; ?>"
                                                                 style="height: 200px; object-fit: cover; border-radius: 10px;">
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                                
                                                <!--Si hay más de una foto, mostramos los controles del carrusel-->
                                                <?php if (count($ruta['Foto']) > 1): ?>
                                                    <!--Botón anterior - usa el mismo índice "$i" para apuntar al carrusel correcto-->
                                                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselRuta<?php echo $i; ?>" data-bs-slide="prev">
                                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                        <span class="visually-hidden">Anterior</span>
                                                    </button>
                                                    <!--Botón siguiente - usa el mismo índice "$i" para apuntar al carrusel correcto-->
                                                    <button class="carousel-control-next" type="button" data-bs-target="#carouselRuta<?php echo $i; ?>" data-bs-slide="next">
                                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                        <span class="visually-hidden">Siguiente</span>
                                                    </button>
                                                    
                                                    <!-- Indicadores (puntos debajo del carrusel) -->
                                                    <div class="carousel-indicators position-relative mt-2">
                                                        <!--Recorremos cada foto para crear los indicadores-->
                                                        <?php foreach ($ruta['Foto'] as $fotoI => $foto): ?>
                                                            <!--Cada indicador apunta a su slide correspondiente usando "$fotoI"-->
                                                            <button type="button" 
                                                                    data-bs-target="#carouselRuta<?php echo $i; ?>" 
                                                                    data-bs-slide-to="<?php echo $fotoI; ?>" 
                                                                    class="<?php echo $fotoI === 0 ? 'active' : ''; ?>" 
                                                                    style="background-color: <?php echo $fotoI === 0 ? '#5563DE' : '#6c757d'; ?>;"
                                                                    aria-current="<?php echo $fotoI === 0 ? 'true' : 'false'; ?>" 
                                                                    aria-label="Slide <?php echo $fotoI + 1; ?>"></button>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <!-- Imagen por defecto si no hay fotos -->
                                        <div class="route-images mb-3">
                                            <div class="bg-light d-flex align-items-center justify-content-center" 
                                                 style="height: 200px; border-radius: 10px;">
                                                <div class="text-center text-muted">
                                                    <i class="fas fa-mountain" style="font-size: 3rem;"></i>
                                                    <p class="mt-2 mb-0">Sin imágenes</p>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <!--Información de la ruta: nombre y dificultad-->
                                    <div class="d-flex justify-content-between align-items-start">
                                        <h5 class="mb-2"><?php echo htmlspecialchars($ruta['Nombre']); ?></h5>
                                        <!--Mostramos la dificultad con una clase CSS dinámica según el valor-->
                                        <span class="badge badge-difficulty badge-<?php echo $ruta['Dificultad']; ?>">
                                            <?php echo ucfirst($ruta['Dificultad']); ?>
                                        </span>
                                    </div>
                                    <!--Provincia de la ruta-->
                                    <p class="mb-0">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        <?php echo htmlspecialchars($ruta['Provincia']); ?>
                                    </p>
                                </div>
                                
                                <div class="route-body">
                                    <!-- Estadísticas de la ruta: distancia, desnivel y duración -->
                                    <div class="route-stats">
                                        <div class="stat-item">
                                            <span class="stat-value"><?php echo $ruta['Distancia']; ?></span>
                                            <span class="stat-label">km</span>
                                        </div>
                                        <div class="stat-item">
                                            <span class="stat-value"><?php echo $ruta['Desnivel']; ?></span>
                                            <span class="stat-label">m+</span>
                                        </div>
                                        <div class="stat-item">
                                            <span class="stat-value"><?php echo $ruta['Duracion']; ?></span>
                                            <span class="stat-label">horas</span>
                                        </div>
                                    </div>
                                    
                                    <!-- Épocas recomendadas para hacer la ruta -->
                                    <div class="mb-3">
                                        <strong class="d-block mb-2">Época recomendada:</strong>
                                        <!--Recorremos cada época recomendada de la ruta-->
                                        <?php foreach ($ruta['Epoca'] as $epoca): ?>
                                            <span class="epoca-tag"><?php echo ucfirst($epoca); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                    
                                    <!-- Niveles de dificultad técnica y física -->
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <strong>Técnico:</strong>
                                            <div class="level-indicator">
                                                <div class="level-dots">
                                                    <!--Creamos 5 puntos, activamos los que corresponden al nivel técnico-->
                                                    <?php for ($j = 1; $j <= 5; $j++): ?>
                                                        <div class="level-dot <?php echo $j <= $ruta['nivelTecnico'] ? 'active' : ''; ?>"></div>
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <strong>Físico:</strong>
                                            <div class="level-indicator">
                                                <div class="level-dots">
                                                    <!--Creamos 5 puntos, activamos los que corresponden al nivel físico-->
                                                    <?php for ($j = 1; $j <= 5; $j++): ?>
                                                        <div class="level-dot <?php echo $j <= $ruta['nivelFisico'] ? 'active' : ''; ?>"></div>
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Descripción de la ruta (si existe) -->
                                    <?php if (!empty($ruta['Descripcion'])): ?>
                                        <div class="mb-3">
                                            <strong>Descripción:</strong>
                                            <p class="mb-0 text-muted small"><?php echo htmlspecialchars($ruta['Descripcion']); ?></p>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <!-- Botones de acción -->
                                    <div class="d-flex gap-2">
                                        <a href="#" class="btn btn-ver-ruta flex-fill">
                                            <i class="fas fa-eye me-1"></i>Ver Detalles
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
</script>

<?php
    //Incluimos una única vez el contenido del directorio
    include_once __DIR__ . '/../../includes/footer.php';
?>