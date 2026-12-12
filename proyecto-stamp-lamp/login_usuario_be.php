<?php
require_once __DIR__ . '/../dsw_config.php';

session_start();

include 'conexion_be.php';

$correo = $_POST['correo'];
$cantraseña = $_POST['contraseña'];
$contraseña = hash('sha512', $contraseña);

$validar_login = dsw_mysqli_query($conexion, "SELECT * FROM stamp_lamp_usuarios WHERE correo='$correo' 
and contraseña='$contraseña'");


if (dsw_mysqli_num_rows($validar_login) > 0) {
    header("location: bienvenida.php");
} else {
    echo '
    <script>
        alert("Usuario no existe, por favor verifique los datos introducidos");
        window.location = "Login.php";
    </script>
    ';
}
?>