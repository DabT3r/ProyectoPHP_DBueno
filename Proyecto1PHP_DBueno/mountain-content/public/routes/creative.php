<?php
    //Incluyo una vez el contenido del directorio
    include_once __DIR__ . '/../../includes/header.php';
    $errores = [];
    $rutas = [];
    /*Aquí verifico si se ha creado el array $rutas, en el caso de que esté creada, se usariía ese array, pero en el caso de que no
    esté, se crearía otra completamente nueva*/
    $rutas = $_SESSION['rutas'] ?? [];

    //Verificamos si hay un usuario logeado, y si no lo está, reedirigimos la página al login
    if (!estaUsuario()) {
        header('Location: ../login.php');
        exit();
    }

    //Aquí asigno a las variables el contenido del formulario
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nom = $_POST['nombre'] ?? '';
        $difi = $_POST['dificultad'] ?? '';
        $dist = $_POST['distancia'] ?? '';
        $desn = $_POST['desnivel'] ?? '';
        $dura = $_POST['duracion'] ?? '';
        $prov = $_POST['provincia'] ?? '';
        $epoca = $_POST['epoca'] ?? [];
        $desc = $_POST['descripcion'] ?? '';
        $lvlTec = $_POST['nivelTecnico'] ?? '';
        $lvlFis = $_POST['nivelFisico'] ?? '';
        $foto = $_FILES['imagenes'] ?? [];

        if (empty($nom) || empty($difi) || empty($dist) || empty($desn) || empty($dura) || empty($prov) || empty($epoca) || empty($lvlTec) || empty($lvlFis) || empty($foto)) {
            $errores[] = "Hay huecos sin rellenar";
        }

        if ($dist < 0 || $dura < 0 || $desn < 0) {
            $errores[] = "No pudes poner números negativos";
        } else if ($dist == 0 || $dura == 0) {
            $errores[] = "La duración y/o la distancia no puede ser de 0";
        }

        //Aquí gaurdo los nombres de las imágenes
        $nomFotos = [];
        //Aquí verifico que "$foto" no esté vacía, compruebo el apartado de 'name' de $foto
        if (!empty($foto['name'][0])) {
            //Aquí cuento la cantidad de fotos que hay en el array de "$foto" contando el 'name'
            $imagenesTotales = count($foto['name']);

            //Aquí recorro cada imagen
            for ($a = 0; $a < $imagenesTotales; $a++) {
                //Aquí verifico si el apartado 'error' de $foto de la posición de $a es 0 (UPLOAD_ERR_OK == 0)
                if ($foto['error'][$a] === UPLOAD_ERR_OK) {
                    //Aquí cojo el tipo ('type') de la foto en la posición $a
                    $tipo_archivo = $foto['type'][$a];
                    $tipos_permitidos = ['image/jpg', 'image/jpeg', 'image/png'];
                    //Aquí verifico si el typo del archivo no está en los arrays "$tipo_archivo" y en "$tipos_permitidos"
                    if (!in_array($tipo_archivo, $tipos_permitidos)) {
                        //Si no está agrego un mensaje de error
                        $errores[] = "El archivo " . $foto['name'][$a] . " no es una archivo válido";
                        //Aquí verifico la siguiente imagen del array
                        continue;
                    }
                    //Aquí verifico si el tamaño ('size') de la imagen "$foto" es mayot a 2MB
                    if ($foto['size'][$a] > 2 * 1024 * 1024) {
                        //Aquí agrego un mensaje de error 
                        $errores[] = "El tamaño de la imagen " . $foto['name'][$a] . " supera los 2MB";
                        //Aquí paso a la siguiente foto
                        continue;
                    }
                    //Aquí cojo la extensión de la foto, ya que, con pathinfo, puedo obtener la extensión, entre otras cosas.
                    $extension = pathinfo($foto['name'][$a], PATHINFO_EXTENSION);
                    /*Aquí agrego un id único con "uniqid", lo separo con un "_" y agrego el tiempo de la creación con "time()", además
                    de agregarle la extensión del archivo con "$extension" para crear un nombre seguro*/
                    $nomUnico = uniqid() . '_' . time() . '.' . $extension;
                    //Aquí asigno la ruta donde se van a guardar las fotos con el nombre seguro
                    $ruta = __DIR__ . '/../photos/' . $nomUnico;
                    //Aquí asigno la ruta donde queramos meter las fotos, por si acaso no está creada
                    $rutaPhotos = __DIR__ . '/../photos/';
                    //Si no está ra ruta dentro de "$rutaPhotos"
                    if (!is_dir($rutaPhotos)) {
                        /*La crea con mkdir y le agrego los permisos 755. El 0 es una manera que se le dice a PHP que ese núemero es
                        octal, no decimal, para evitar errores*/
                        mkdir($rutaPhotos, 0755, true);
                    }
                    //Aquí lo que hago es mover la imagen de su ruta temporal 'tmp_name' a la ruta permanente "$ruta"
                    if (move_uploaded_file($foto['tmp_name'][$a], $ruta)) {
                        //Aquí agrego el nombre de la foto el array de nombre
                        $nomFotos[] = $nomUnico;
                    } else {
                        //Aquí pongo un error si sale mal
                        $errores[] = "Error al subir la imagen " . $foto['name'][$a];
                    }
                } else {
                    //Aquí agrego un mensaje de error, en caso de que no se haya podido suber la imagen
                    $errores[] = "No se ha podido subir la imagen " . $foto['name'][$a] . " (Código de error " . $foto['error'][$a] . ")";
                }
            }
        }

        if (empty($errores)) {
            $newRuta = [
                "Nombre" => $nom,
                "Dificultad" => $difi,
                "Distancia" => $dist,
                "Desnivel" => $desn,
                "Duracion" => $dura,
                "Provincia" => $prov,
                "Epoca" => $epoca,
                "Descripcion" => $desc,
                "nivelTecnico" => $lvlTec,
                "nivelFisico" => $lvlFis,
                "Foto" => $nomFotos
            ];

            $rutas[] = $newRuta;
            $_SESSION['rutas'] = $rutas;
            $mensaje = "Ruta creada con éxito";
            $tipo_mensaje = "exito";
        } else {
            $mensaje = implode("<br>", $errores);
            $tipo_mensaje = "error";
        }
    }
?>

<style>
    .btn-primary-custom {
        background: linear-gradient(135deg, #5563DE, #74ABE2);
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        margin-bottom: 3rem;
    }

    .btn-primary-custom:hover {
        background: linear-gradient(135deg, #3947b0, #5563DE);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(85, 99, 222, 0.4);
        color: white;
    }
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
</style>

    <div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <form method="post" action="" enctype="multipart/form-data">
                <?php
                    if (isset($mensaje)) {
                        echo '<div class="mensaje ' . $tipo_mensaje . '">';
                        echo $mensaje;
                        echo '</div>';
                    }
                ?>
                <!-- Nombre de la ruta -->
                <div class="mb-4">
                    <label for="nombreRuta" class="form-label fw-bold">Nombre de la ruta</label>
                    <input type="text" class="form-control form-control-lg" id="nombreRuta" name="nombre" placeholder="Ingresa el nombre de la ruta" required>
                </div>

                <!-- Dificultad -->
                <div class="mb-4">
                    <label for="dificultad" class="form-label fw-bold">Dificultad</label>
                    <select class="form-select form-select-lg" id="dificultad" name="dificultad" required>
                        <option value="" selected disabled>Selecciona la dificultad</option>
                        <option value="facil">Fácil</option>
                        <option value="moderada">Moderada</option>
                        <option value="dificil">Difícil</option>
                        <option value="muy-dificil">Muy difícil</option>
                    </select>
                </div>

                <!-- Distancia y Desnivel -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="distancia" class="form-label fw-bold">Distancia en km</label>
                        <input type="number" class="form-control form-control-lg" id="distancia" name="distancia" placeholder="0.0" step="0.1" min="0" required>
                    </div>
                    <div class="col-md-6">
                        <label for="desnivel" class="form-label fw-bold">Desnivel positivo</label>
                        <input type="number" class="form-control form-control-lg" id="desnivel" name="desnivel" placeholder="0" min="0" required>
                    </div>
                </div>

                <!-- Duración y Provincia -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="duracion" class="form-label fw-bold">Duración estimada (horas)</label>
                        <input type="number" class="form-control form-control-lg" id="duracion" name="duracion" placeholder="0.0" step="0.5" min="0" required>
                    </div>
                    <div class="col-md-6">
                        <label for="provincia" class="form-label fw-bold">Provincia</label>
                        <select class="form-select form-select-lg" id="provincia" name="provincia" required>
                            <option value="" selected disabled>Selecciona una provincia</option>
                            <option value="alava">Álava</option>
                            <option value="albacete">Albacete</option>
                            <option value="alicante">Alicante</option>
                            <option value="almeria">Almería</option>
                            <option value="asturias">Asturias</option>
                            <option value="avila">Ávila</option>
                            <option value="badajoz">Badajoz</option>
                            <option value="baleares">Baleares</option>
                            <option value="barcelona">Barcelona</option>
                            <option value="burgos">Burgos</option>
                            <option value="caceres">Cáceres</option>
                            <option value="cadiz">Cádiz</option>
                            <option value="cantabria">Cantabria</option>
                            <option value="castellon">Castellón</option>
                            <option value="ceuta">Ceuta</option>
                            <option value="ciudadreal">Ciudad Real</option>
                            <option value="cordoba">Córdoba</option>
                            <option value="cuenca">Cuenca</option>
                            <option value="girona">Girona</option>
                            <option value="granada">Granada</option>
                            <option value="guadalajara">Guadalajara</option>
                            <option value="guipuzcoa">Guipúzcoa</option>
                            <option value="huelva">Huelva</option>
                            <option value="huesca">Huesca</option>
                            <option value="jaen">Jaén</option>
                            <option value="larioja">La Rioja</option>
                            <option value="laspalmas">Las Palmas</option>
                            <option value="leon">León</option>
                            <option value="lleida">Lleida</option>
                            <option value="lugo">Lugo</option>
                            <option value="madrid">Madrid</option>
                            <option value="malaga">Málaga</option>
                            <option value="melilla">Melilla</option>
                            <option value="murcia">Murcia</option>
                            <option value="navarra">Navarra</option>
                            <option value="ourense">Ourense</option>
                            <option value="palencia">Palencia</option>
                            <option value="pontevedra">Pontevedra</option>
                            <option value="salamanca">Salamanca</option>
                            <option value="segovia">Segovia</option>
                            <option value="sevilla">Sevilla</option>
                            <option value="soria">Soria</option>
                            <option value="tarragona">Tarragona</option>
                            <option value="tenerife">Tenerife</option>
                            <option value="teruel">Teruel</option>
                            <option value="toledo">Toledo</option>
                            <option value="valencia">Valencia</option>
                            <option value="valladolid">Valladolid</option>
                            <option value="vizcaya">Vizcaya</option>
                            <option value="zamora">Zamora</option>
                            <option value="zaragoza">Zaragoza</option>
                        </select>
                    </div>
                </div>

                <!-- Época recomendada -->
                <div class="mb-4">
                    <label class="form-label fw-bold">Época recomendada</label>
                    <div class="row">
                        <div class="col-6 col-md-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="primavera" name="epoca[]" value="primavera">
                                <label class="form-check-label" for="primavera">Primavera</label>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="verano" name="epoca[]" value="verano">
                                <label class="form-check-label" for="verano">Verano</label>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="otono" name="epoca[]" value="otoño">
                                <label class="form-check-label" for="otono">Otoño</label>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="invierno" name="epoca[]" value="invierno">
                                <label class="form-check-label" for="invierno">Invierno</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Descripción -->
                <div class="mb-4">
                    <label for="descripcion" class="form-label fw-bold">Descripción</label>
                    <textarea class="form-control form-control-lg" id="descripcion" name="descripcion" rows="5" placeholder="Describe la ruta, puntos de interés, características del terreno..."></textarea>
                </div>

                <!-- Imágenes -->
                <div class="mb-4">
                    <label for="imagenes" class="form-label fw-bold">Imágenes de la ruta</label>
                    <input type="file" class="form-control form-control-lg" id="imagenes" name="imagenes[]" multiple accept="image/*">
                    <div class="form-text">Puedes seleccionar múltiples imágenes. Formatos aceptados: JPG, JPEG y PNG</div>
                </div>

                <!-- Niveles -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nivel técnico (1-5)</label>
                        <div class="d-flex justify-content-between">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="nivelTecnico" id="tecnico1" value="1">
                                <label class="form-check-label" for="tecnico1">1</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="nivelTecnico" id="tecnico2" value="2">
                                <label class="form-check-label" for="tecnico2">2</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="nivelTecnico" id="tecnico3" value="3">
                                <label class="form-check-label" for="tecnico3">3</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="nivelTecnico" id="tecnico4" value="4">
                                <label class="form-check-label" for="tecnico4">4</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="nivelTecnico" id="tecnico5" value="5">
                                <label class="form-check-label" for="tecnico5">5</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nivel físico (1-5)</label>
                        <div class="d-flex justify-content-between">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="nivelFisico" id="fisico1" value="1">
                                <label class="form-check-label" for="fisico1">1</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="nivelFisico" id="fisico2" value="2">
                                <label class="form-check-label" for="fisico2">2</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="nivelFisico" id="fisico3" value="3">
                                <label class="form-check-label" for="fisico3">3</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="nivelFisico" id="fisico4" value="4">
                                <label class="form-check-label" for="fisico4">4</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="nivelFisico" id="fisico5" value="5">
                                <label class="form-check-label" for="fisico5">5</label>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary-custom w-100 mt-3">Subir ruta</button>
            </form>
        </div>
    </div>
</div>
<?php
    include_once __DIR__ . '/../../includes/footer.php';
?>