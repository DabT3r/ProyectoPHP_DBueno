<?php
  //Esto lo que hace es incluir una unica vez el contenido del directorio
  include_once __DIR__ . '/../includes/header.php';
  $errores = [];
  $users = [];

  $users = $_SESSION['users'] ?? []; /*Aquí lo que hago es verificar si existe el $users, es decir, que si no existe el array de usuarios
  se crea, pero, en el caso de que exista (agregas un segundo usuario) se agregará ese ususario dentro de ese array*/

  if ($_SERVER["REQUEST_METHOD"] == "POST") { /*Aquí verifico de que el formulario se ha enviado y sé que método HTTP ha 
  usado para hacceder a la página (PSOT)*/

    //Aquí asigno el valor de las variables con el valor del formulario
    $nom = $_POST['nom'] ?? ''; //Con el "?? ''" indico que si en caso de que esté vacio el valor de la variable sea ''
    $email = $_POST['email'] ?? '';
    $contra = $_POST['contra'] ?? '';
    $confirm_contra = $_POST['confirm_contra'] ?? '';
    $nivel = $_POST['nivel'] ?? '';
    $especialidad = $_POST['especialidad'] ?? '';
    $provincia = $_POST['provincia'] ?? '';

    //Aquí verifico que ningún campo este vacio
    if (empty($nom) || empty($email) || empty($contra) || empty($confirm_contra) || empty($nivel) || empty($especialidad) || empty($provincia)) {
      $errores[] = "Hay campos vacios"; //Aquí guardo en una lista el error si es que se cumple la condición
    }

    //Aquí compruebo de que en el array de usuarios, no se use el mismo nombre de usuario
    foreach ($users as $u) {
      if ($u['Usuario'] == $nom) {
        $errores[] = "El usuario ya ha sido usado, eliga otro";
        break;
      }
    }

    //Aquí se valida el email usando un filtro
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $errores[] = "El formato de email no es correcto";
    }

    //Aquí compruebo de que en el array de usuarios, no se use el mismo correo electrónico  
    foreach ($users as $u) {
      if ($u['E-mail'] == $email) {
        $errores[] = "El correo ya ha sido registrado";
        break;
      }
    }

    //Aquí verifico de que las 2 contraseñas sean iguales y que su longitud sea como mínimo 8 carácteres
    if ($contra !== $confirm_contra) {
      $errores[] = "Las contraseñas no coinciden";
    } else {
      if (strlen($contra) < 8) {
        $errores[] = "La contraseña debe tener como mínimo 8 carácteres";
      }
    }

    //Aquí si la lista de errores está vacia, se crea un array que contendrá todos los valores del formulario
    if (empty($errores)) {
      $newUser = [
        "Usuario" => $nom,
        "E-mail" => $email,
        "Contraseña" => $contra,
        "Nivel" => $nivel,
        "Especialidad" => $especialidad,
        "Provincia" => $provincia
      ];
      $users[] = $newUser;
      $_SESSION['users'] = $users;//Aquí gaurdo en la sesión el array de usuarios para cogerlos en otra página
      $mensaje = "Registro completado con éxito, bienvenido/a <strong>";
      $tipo_mensaje = "exito";

    } else {
      $mensaje = implode("<br>", $errores); /*Aquí hago un salto de línea y con el implode, 
      cambio lo que tiene en el array, en una cadena de texto*/
      $tipo_mensaje = "error";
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
    
    .form-control, .form-select {
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        transition: border-color 0.3s, box-shadow 0.3s;
    }
    
    .form-control:focus, .form-select:focus {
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
                    <h2 class="text-center mb-4">Formulario de Registro</h2>
                    
                    <!--Aquí compruebo de que está la variable mensaje (con el isset) y mostramos en el html un mensaje que confirma el éxito o
                    el fracaso del registro del usuario-->
                    <?php
                        if (isset($mensaje)) {
                          echo '<div class="mensaje ' . $tipo_mensaje . '">';
                          echo $mensaje;
                          //Aquí hago un contador de 3 segundo que reefirige la página a otra
                          if ($tipo_mensaje === "exito") {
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
                              window.location.href = 'login.php';
                            }
                          }, 1000);
                          </script>";
                        }
                          echo '</div>';
                        }
                    ?>

                    <form method="post" action="" class="d-flex flex-column gap-3">
                        <div>
                            <label for="nom" class="form-label fw-bold">Nombre de usuario:</label>
                            <input type="text" class="form-control" id="nom" name="nom" required>
                        </div>

                        <div>
                            <label for="email" class="form-label fw-bold">Correo electrónico:</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>

                        <div>
                            <label for="contra" class="form-label fw-bold">Contraseña:</label>
                            <input type="password" class="form-control" id="contra" name="contra" required>
                        </div>

                        <div>
                            <label for="confirm_contra" class="form-label fw-bold">Confirmar contraseña:</label>
                            <input type="password" class="form-control" id="confirm_contra" name="confirm_contra" required>
                        </div>

                        <div>
                            <label for="nivel" class="form-label fw-bold">Nivel de experiencia:</label>
                            <select class="form-select" id="nivel" name="nivel" required>
                                <option value="">Selecciona...</option>
                                <option value="principiante">Principiante</option>
                                <option value="intermedio">Intermedio</option>
                                <option value="avanzado">Avanzado</option>
                            </select>
                        </div>

                        <div>
                            <label for="especialidad" class="form-label fw-bold">Especialidad:</label>
                            <input type="text" class="form-control" id="especialidad" name="especialidad" placeholder="Ej: Desarrollo web, diseño, etc." required>
                        </div>

                        <div>
                            <label for="provincia" class="form-label fw-bold">Provincia:</label>
                            <select class="form-select" id="provincia" name="provincia" required>
                                <option value="">Selecciona tu provincia...</option>
                                <option value="madrid">Madrid</option>
                                <option value="barcelona">Barcelona</option>
                                <option value="valencia">Valencia</option>
                                <option value="sevilla">Sevilla</option>
                                <option value="otras">Otras</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary-custom w-100 mt-3">Registrarse</button>

                        <p class="text-center extra mt-3">
                            ¿Ya tienes cuenta? <a href="<?php echo $base_path; ?>login.php">Inicia sesión aquí</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-1CmE+RU6pR9g1p5J+5p5J5p5p5p5p5p5p5p5p5p5p5p5p5p5p5p5p5p5p5p5p5p5p5" crossorigin="anonymous"></script>

<!--Esto lo que hace es incluir una unica vez el contenido del directorio-->
<?php
include_once __DIR__ . '/../includes/footer.php';
?>