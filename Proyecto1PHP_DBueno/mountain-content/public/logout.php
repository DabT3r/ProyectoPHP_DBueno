<?php
    //Incluyo una vez el contenido del directorio
    include_once __DIR__ . '/../includes/header.php';

    if (estaUsuario()) {
        unset($_SESSION['usuario_actual']);//Deselecciona el usuario que haya iniciado sesión
        header('Location: index.php');
    } else {
        header('Location: index.php');
    }
?>