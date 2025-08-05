<?php
include("connection.php");

$con = connection();


$id = null;
$name = $_POST['nombre'];
$lastname = $_POST['apellido'];
$username = $_POST['usuario'];
$password = $_POST['contraseña'];
$email = $_POST['correo'];

$sql = "INSERT INTO persona VALUES ('$id','$name', '$lastname', '$username', '$password','$email')";
$query = mysqli_query($con, $sql);

if($query){
    header("Location: index.php");
}
?>