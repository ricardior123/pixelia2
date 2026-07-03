<?php

include("conexion.php");

$nombre = $_POST["nombre"];
$edad = $_POST["edad"];
$genero = $_POST["genero"];
$correo = $_POST["correo"];
$password = password_hash($_POST["password"], PASSWORD_DEFAULT);

// Verificar si el correo ya existe
$consulta = "SELECT * FROM usuarios WHERE correo='$correo'";
$resultado = mysqli_query($conexion, $consulta);

if(mysqli_num_rows($resultado) > 0){
    die("Este correo ya está registrado.");
}

// Guardar usuario
$sql = "INSERT INTO usuarios(nombre, edad, genero, correo, password)
VALUES('$nombre','$edad','$genero','$correo','$password')";

if(mysqli_query($conexion, $sql)){
    echo "Usuario registrado correctamente.<br><br>";
    echo "<a href='index.php'>Ir al inicio</a>";
}else{
    echo "Error al registrar.";
}

?>