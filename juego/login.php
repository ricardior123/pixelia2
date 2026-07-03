<?php

session_start();
include("conexion.php");

$correo = $_POST["correo"];
$password = $_POST["password"];

$sql = "SELECT * FROM usuarios WHERE correo='$correo'";

$resultado = mysqli_query($conexion, $sql);

if(mysqli_num_rows($resultado)==1){

    $usuario = mysqli_fetch_assoc($resultado);

    if(password_verify($password, $usuario["password"])){

        $_SESSION["id"] = $usuario["id"];
        $_SESSION["nombre"] = $usuario["nombre"];

        header("Location: inicio.php");
        exit();

    }else{

        echo "Contraseña incorrecta.";

    }

}else{

    echo "Correo no encontrado.";

}

?>