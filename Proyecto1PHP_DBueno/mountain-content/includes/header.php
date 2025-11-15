<?php
    session_start(); //Inicio una sesión para poder coger datos de otras páginas en esta

    //Incluimos una vez el contenido del directorio
    include_once __DIR__ . '/auth_check.php';
    
    /*Aquí lo que hago es cambio la ruta del header, y me aseguro de que el header detecte bien la ruta.
    base_path es donde pondremos el prefijo de la URL*/
    $base_path = '';
    //Si el prefijo de la URL es "routes/", lo que haces es cambiar ese prefijo a "../"
    if (strpos($_SERVER['PHP_SELF'], 'routes/') !== false) {
        $base_path = '../';
    //Si el prefijo es "public/" no cambiamos el prefijo
    } else if (strpos($_SERVER['PHP_SELF'], 'public/') !== false) {
        $base_path = '';
    } 
?>

<!DOCTYPE html>
<html lang="es" class="h-100">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulario de Registro</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .custom-header {
      background: linear-gradient(135deg, #74ABE2, #5563DE);
      padding: 15px 0;
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    .navbar-brand {
      font-size: 26px;
      font-weight: bold;
      color: #fff !important;
      text-decoration: none;
      letter-spacing: 1px;
    }
    .nav-link {
      color: #fff !important;
      font-size: 16px;
      text-decoration: none;
      padding: 8px 14px !important;
      border-radius: 8px;
      transition: background-color 0.3s;
    }
    .nav-link:hover {
      background-color: rgba(255, 255, 255, 0.2);
    }
    .btn-register {
      background-color: #fff;
      color: #5563DE !important;
      font-weight: bold;
      border-radius: 8px;
      padding: 8px 16px;
    }
    .btn-register:hover {
      background-color: #eef0ff;
    }
    .logout-btn {
      background-color: #ff4d4d;
      padding: 8px 14px;
      border-radius: 8px;
      color: #fff !important;
    }
    .logout-btn:hover {
      background-color: #e63636;
    }
    .user-profile {
      background-color: rgba(255, 255, 255, 0.2);
      font-weight: bold;
    }
    .user-profile:hover {
      background-color: rgba(255, 255, 255, 0.3);
    }
    /* Separación entre botones */
    .navbar-nav .nav-item {
      margin-left: 8px;
      margin-right: 8px;
    }
    .navbar-nav .nav-item:first-child {
      margin-left: 0;
    }
    .navbar-nav .nav-item:last-child {
      margin-right: 0;
    }
  </style>
</head>
<body class="d-flex flex-column h-100">
    <nav class="navbar navbar-expand-lg navbar-dark custom-header">
        <div class="container">
            <a class="navbar-brand" href="<?php echo $base_path; ?>index.php">Mountain</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $base_path; ?>index.php">Inicio</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <?php if (estaUsuario()): ?>
                        <?php $usuario = obtenerUsuario(); ?>
                        <li class="nav-item">
                              <a class="nav-link" href="<?php echo $base_path; ?>routes/creative.php">Crear ruta</a>
                        </li>
                        <li class="nav-item">
                              <a class="nav-link" href="<?php echo $base_path; ?>routes/list.php">Ver rutas</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link user-profile" href="<?php echo $base_path; ?>profile.php">
                                <?php echo htmlspecialchars($usuario['Usuario']); ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link logout-btn" href="<?php echo $base_path; ?>logout.php">Cerrar sesión</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base_path; ?>login.php">Iniciar sesión</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn-register" href="<?php echo $base_path; ?>register.php">Registrarse</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <main class="flex-grow-1" style=background: linear-gradient(135deg, #74ABE2, #5563DE);">