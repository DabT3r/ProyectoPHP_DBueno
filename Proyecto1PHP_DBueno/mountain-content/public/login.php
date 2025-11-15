<?php
  //Esto lo que hace es incluir una unica vez el contenido del directorio
  include_once __DIR__ . '/../includes/header.php';
    $errores = [];

    if (estaUsuario()) {
        header('Location: index.php');
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") { //Aquí verifico que se haya enviado el formulario y sé que método HTTP se ha usado
        //Aquí asigno el valor del formulario a las variables
        $usuario = $_POST['usuario'] ?? ""; //Lo del final asigna el valor "" en caso de que esté vacío
        $contraseña = $_POST['contrasena'] ?? "";

        //Aquí compruebo que no estén vacíos los campos del formulario
        if (empty($usuario) || empty($contraseña)) {
            $errores[] = "Hay campos vacios";
        }

        if (empty($errores)) {
            if (!empty($_SESSION['users'])) {//Aquí compruebo de que exista el array de usuarios la página register.php
                $users = $_SESSION['users']; //Aquí agrego el contenido de la sesión en el array para tener los usuarios registrado
                $existe = false;

                //Aquí compruebo si el usuario o el correo y la contraseña están en el usuario registrado
                foreach ($users as $u) { 
                    if ($u['Usuario'] == $usuario && $u['Contraseña'] == $contraseña) {
                      $existe = true;
                      break;
                    } else if ($u['E-mail'] == $usuario && $u['Contraseña'] == $contraseña) {
                      $existe = true;
                      break;
                    }
                }

                if ($existe == true) {
                  $mensaje = "Inicio de sesión exitosa ";
                  $tipo_mensaje = "exito";
                  $_SESSION['usuario_actual'] = $u; //Aquí guardo el usuario que ha iniciado sesión (El que está en $u) en la sesión
                } else {
                  $mensaje = "Usuario incorrecto o contraseña incorrecta";
                  $tipo_mensaje = "error";
                }
            } else {
              $mensaje = "No hay usuario registrados actualmente";
              $tipo_mensaje = "primero";
            }
        } 
    }
?>

<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #74ABE2, #5563DE);
        margin: 0;
        padding: 0;
        color: #333;
        min-height: 100vh;
    }
    
    .form-card {
        background-color: #fff;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        animation: aparecer 0.5s ease forwards;
        border: none;
    }
    
    @keyframes aparecer {
        from {
            opacity: 0;
            transform: translateY(-15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .form-control {
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        transition: border-color 0.3s, box-shadow 0.3s;
    }
    
    .form-control:focus {
        border-color: #5563DE;
        outline: none;
        box-shadow: 0 0 5px rgba(85, 99, 222, 0.4);
    }
    
    .btn-primary-custom {
        background-color: #5563DE;
        color: #fff;
        padding: 10px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        transition: background-color 0.3s, transform 0.2s;
    }
    
    .btn-primary-custom:hover {
        background-color: #3947b0;
        transform: translateY(-2px);
        color: #fff;
    }
    
    /* ====== MENSAJES PERSONALIZADOS ====== */
    .mensaje {
        position: relative;
        padding: 15px 20px 15px 50px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-weight: 500;
        font-size: 15px;
        line-height: 1.4;
        animation: aparecer 0.6s ease forwards;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        text-align: left;
        display: flex;
        align-items: center;
        border: none;
        border-left: 6px solid;
    }
    
    .mensaje::before {
        position: absolute;
        left: 15px;
        font-size: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
    }
    
    /* Error */
    .mensaje.error {
        background: linear-gradient(135deg, #ffe0e0, #ffb3b3);
        border-left-color: #ff4d4d !important;
        color: #b30000;
    }
    .mensaje.error::before {
        content: "⚠️";
    }
    
    /* Éxito */
    .mensaje.exito {
        background: linear-gradient(135deg, #e3ffe8, #c1f2c8);
        border-left-color: #28a745 !important;
        color: #155724;
    }
    .mensaje.exito::before {
        content: "✅";
    }
    
    /* Información */
    .mensaje.primero {
        background: linear-gradient(135deg, #d6ebff, #b3daff);
        border-left-color: #3399ff !important;
        color: #0b355c;
    }
    .mensaje.primero::before {
        content: "ℹ️";
    }
    
    .mensaje:hover {
        transform: scale(1.02);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
    }
    
    .extra a {
        color: #5563DE;
        font-weight: bold;
        text-decoration: none;
    }
    
    .extra a:hover {
        text-decoration: underline;
    }
</style>

<div class="container-fluid d-flex justify-content-center align-items-center min-vh-100 py-5">
    <div class="row w-100 justify-content-center">
        <div class="col-12 col-md-8 col-lg-6 col-xl-4">
            <div class="card form-card">
                <div class="card-body p-4 p-md-5">
                    <h2 class="text-center mb-4">Iniciar sesión</h2>
                    <?php
                      if (isset($mensaje)) {
                        echo '<div class="mensaje ' . $tipo_mensaje . '">';
                        echo $mensaje;
                         //Aquí hago un contador de 3 segundo que reefirige la página a otra
                        if ($tipo_mensaje == "exito") {
                          echo ' <span id="contador"> 3</span> segundos...';
                          echo "<script>
                            let contador = 3;
                            const elementoContador = document.getElementById('contador');
                            const intervalo = setInterval(() => {
                            contador--;
                            if (contador > 0) {
                              elementoContador.textContent = contador;
                            } else {
                              clearInterval(intervalo);
                              window.location.href = 'index.php'; 
                            }
                          }, 1000);
                        </script>";
                      }
                        echo '</div>';
                      }
                    ?>
                    <form method="post" action="" class="d-flex flex-column gap-3">
                        <div>
                            <label for="usuario" class="form-label fw-bold">Usuario o correo electrónico:</label>
                            <input type="text" class="form-control" id="usuario" name="usuario" placeholder="Introduce tu usuario o email" required>
                        </div>

                        <div>
                            <label for="password" class="form-label fw-bold">Contraseña:</label>
                            <input type="password" class="form-control" id="password" name="contrasena" placeholder="Introduce tu contraseña" required>
                        </div>

                        <button type="submit" class="btn btn-primary-custom w-100 mt-3">Entrar</button>

                        <p class="text-center extra mt-3">
                            ¿No tienes cuenta? <a href="<?php echo $base_path; ?>register.php">Regístrate aquí</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-1CmE+RU6pR9g1p5J+5p5J5p5p5p5p5p5p5p5p5p5p5p5p5p5p5p5p5p5p5p5p5p5p5" crossorigin="anonymous"></script>

<!--Aquí incluimos una unica vez el contenido del directorio-->
<?php
include_once __DIR__ . '/../includes/footer.php';
?>