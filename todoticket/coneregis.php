<?php
require_once __DIR__ . '/../dsw_config.php';
include 'conexion.php';

$user = $_POST['user'];
$Dui = $_POST['Dui'];
$pw = $_POST['pw'];
$email = $_POST['email'];
$rememberme = $_POST['rememberme'];

$query = "INSERT INTO todoticket_registrousuario(user, Dui, pw, email,rememberme)
VALUES ('$user', '$Dui', '$pw', '$email', '$rememberme')";

$ejecutar = dsw_mysqli_query($conexion, $query);

if ($ejecutar) {

    echo '
    <script>
    alert("Su cuenta se ha creado correctamente");
    window.location="./info.php";
    </script>';
}else {
    echo'
    <script>
    alert("Su cuenta no se creó correctamente, por favor intente otra vez");
    window.location="./Registrer.php";
    </script>';
}

dsw_mysqli_close($conexion);
?>


