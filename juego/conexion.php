<?php

$servidor = "localhost";
$usuario = "root";
$password = "";
$baseDatos = "juego";

$conexion = mysqli_connect($servidor, $usuario, $password, $baseDatos);

if (!$conexion) {
    die("Error al conectar con la base de datos");
}

?>