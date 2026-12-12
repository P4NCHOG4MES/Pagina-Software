<?php
require_once dirname(__DIR__, 2) . '/dsw_config.php';
include 'conexion.php';

$fullname = $_POST['fullname'];
$email =$_POST['email'];
$phone = $_POST['phone'];
$username=$_POST['username'];
$password = $_POST['password'];
$password2 = $_POST['password2'];

$query ="INSERT INTO salonangel_crear_cuenta(Nombre_Completo, Correo_Electronico, Telefono, Usuario, Contrasena, Repetir_Contrasena)
VALUES ('$fullname', '$email', '$phone', '$username', '$password', '$password2')";

$ejecutar = dsw_mysqli_query($conexion, $query);

if ($ejecutar) {

    echo'
    <script>
    alert("Creación de Cuenta Realizada Correctamente");
    window.location="../index.php";
    </script>';

}else {
    echo'
   <script>
    alert("Creación de Cuenta No Realizada");
    window.location="../registro.php";
    </script>';
}

dsw_mysqli_close($conexion);

?>