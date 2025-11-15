<?php
    //Incluimos una vez el contenido del directorio
    include_once __DIR__ . '/../includes/header.php';

    // Verificar si el usuario está logueado si no lo está, reedirige la página al login
    if (!estaUsuario()) {
        header('Location: login.php');
        exit;
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de Usuario - Mountain</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #74ABE2, #5563DE);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .profile-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-top: 2rem;
            margin-bottom: 2rem;
        }
        
        .profile-header {
            background: linear-gradient(135deg, #5563DE, #74ABE2);
            padding: 3rem 2rem;
            text-align: center;
            color: white;
            position: relative;
        }
        
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 5px solid white;
            background: linear-gradient(135deg, #74ABE2, #5563DE);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 3rem;
            color: white;
        }
        
        .profile-body {
            padding: 2.5rem;
        }
        
        .info-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border-left: 4px solid #5563DE;
            transition: transform 0.3s ease;
        }
        
        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .info-label {
            font-weight: 600;
            color: #5563DE;
            margin-bottom: 0.5rem;
        }
        
        .info-value {
            font-size: 1.1rem;
            color: #333;
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin: 2rem 0;
        }
        
        .stat-item {
            text-align: center;
            padding: 1.5rem;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 15px;
            border: 2px solid #e9ecef;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #5563DE;
            display: block;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }
        
        .btn-edit {
            background: linear-gradient(135deg, #5563DE, #74ABE2);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(85, 99, 222, 0.4);
            color: white;
        }
        
        .btn-back {
            background: #6c757d;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-back:hover {
            background: #5a6268;
            color: white;
            transform: translateY(-2px);
        }
        
        .section-title {
            color: #5563DE;
            font-weight: 700;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 3px solid #5563DE;
            display: inline-block;
        }
        
        .badge-premium {
            background: linear-gradient(135deg, #FFD700, #FFA500);
            color: #000;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 20px;
        }
        
        .activity-item {
            padding: 1rem;
            border-left: 3px solid #5563DE;
            background: #f8f9fa;
            margin-bottom: 1rem;
            border-radius: 0 10px 10px 0;
        }
        
        @media (max-width: 768px) {
            .profile-body {
                padding: 1.5rem;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10 col-xl-8">
                <div class="profile-card">
                    <!-- Cuerpo del Perfil -->
                    <div class="profile-body">
                        <!-- Información Personal -->
                        <h3 class="section-title">Información Personal</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-card">
                                    <div class="info-label">
                                        <i class="fas fa-user me-2"></i>Nombre de Usuario
                                    </div>
                                    <!--Con htmlspecialchars transormamos el contenido en html o en texto, así, evitmos que en caso
                                    de que contenga el texto algún caracter especial, no afecte a la programación de la página-->
                                    <!--Cogemos el "Usuario" de la variable que contiene el usuario actual registrado-->
                                    <div class="info-value"><?php echo htmlspecialchars($usuario['Usuario'] ?? ""); ?></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-card">
                                    <div class="info-label">
                                        <i class="fas fa-envelope me-2"></i>Email
                                    </div>
                                    <!--Cogemos el "Email" de la variable que contiene el correo actual del usuario registrado-->
                                    <div class="info-value"><?php echo htmlspecialchars($usuario['E-mail'] ?? 'usuario@ejemplo.com'); ?></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-card">
                                    <div class="info-label">
                                        <i class="fas fa-calendar me-2"></i>Miembro desde
                                    </div>
                                    <div class="info-value"><?php echo date('Y')?></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-card">
                                    <div class="info-label">
                                        <i class="fas fa-shield-alt me-2"></i>Estado de la cuenta
                                    </div>
                                    <div class="info-value">
                                        <span class="badge bg-success">Verificada</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Estadísticas -->
                        <h3 class="section-title mt-5">Mis Estadísticas</h3>
                        <div class="stats-container">
                            <div class="stat-item">
                                <span class="stat-number">15</span>
                                <span class="stat-label">Rutas Completadas</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">127</span>
                                <span class="stat-label">Km Recorridos</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">8,540</span>
                                <span class="stat-label">m de Ascenso</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">12</span>
                                <span class="stat-label">Días Activo</span>
                            </div>
                        </div>
                        
                        <!-- Actividad Reciente -->
                        <h3 class="section-title mt-5">Actividad Reciente</h3>
                        <div class="activity-list">
                            <div class="activity-item">
                                <strong>Ruta completada:</strong> Sierra de Guadarrama
                                <small class="text-muted d-block mt-1">Hace 2 días - 18.5 km</small>
                            </div>
                            <div class="activity-item">
                                <strong>Nuevo logro desbloqueado:</strong> Ascenso a 2000m
                                <small class="text-muted d-block mt-1">Hace 5 días</small>
                            </div>
                            <div class="activity-item">
                                <strong>Ruta completada:</strong> Camino de los Pueblos Blancos
                                <small class="text-muted d-block mt-1">Hace 1 semana - 12.3 km</small>
                            </div>
                        </div>
                        
                        <!-- Botones de Acción -->
                        <div class="row mt-5">
                            <div class="col-12 col-md-6 mb-3 mb-md-0">
                                <a href="" class="btn btn-edit w-100">
                                    <i class="fas fa-edit me-2"></i>Editar Perfil
                                </a>
                            </div>
                            <div class="col-12 col-md-6">
                                <a href="" class="btn btn-back w-100">
                                    <i class="fas fa-arrow-left me-2"></i>Ver mis actividades
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min. js"></script>
    
    <?php 
        include_once __DIR__ . '/../includes/footer.php'; 
    ?>