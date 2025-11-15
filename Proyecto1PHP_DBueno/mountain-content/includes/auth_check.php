<?php
    //Esta función busca si esta el usuario dentro de la sesión y si la sesión no está vacia
    function estaUsuario() {
        return isset($_SESSION['usuario_actual']) && !empty($_SESSION['usuario_actual']);
    }

    //Esta función devuelve el usuario en el caso de la que la función "estaUsuario()" es true y si no lo 
    function obtenerUsuario() {
        if (estaUsuario()) {
            return $_SESSION['usuario_actual'];
        }
        return null;
    }
?>