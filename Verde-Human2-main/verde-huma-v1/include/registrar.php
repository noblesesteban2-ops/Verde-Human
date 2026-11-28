<?php
include ('conexion.php');

if (isset($_POST['send'])) {

if {
 strlen($_POST['documento']) >= 1 
 strlen($_POST['nombre']) >= 1 &&
 strlen($_POST['apellido']) >= 1 &&
 strlen($_POST['correo']) >= 1 &&
 strlen($_POST['contrasena']) >= 1 &&
} {
 
$nombre = trim($_POST['nombre']);
$apellido = trim($_POST['apellido']);
$correo = trim($_POST['correo']);
$documento = trim($_POST['documento']);
$contrasena = trim($_POST['contrasena']);
$consulta = "INSERT INTO usuarios(nombre, apellido, correo, documento, contrasena) VALUES ('$nombre','$apellido','$correo','$documento','$contrasena')";
$resultado = mysqli_query($conexion, $consulta);
if ($resultado) {
    ?>
    <h3 class="ok">¡Te has registrado correctamente!</h3>
    <?php
} else {
    ?>
    <h3 class="bad">¡Ups ha ocurrido un error!</h3>
    <?php
}
}
?>