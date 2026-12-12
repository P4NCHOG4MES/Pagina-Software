<?php
require_once dirname(__DIR__, 2) . '/dsw_config.php';
include 'conexion.php';

$username =$_POST['username'];
$password =$_POST['password'];

$query ="SELECT * FROM salonangel_crear_cuenta 
WHERE usuario ='$username'";

$ejecutar = dsw_mysqli_query($conexion, $query);

if ($ejecutar) {

    echo'
    <script>
    alert("Inicio de sesión Realizado Correctamente");
    window.location="../index.php";
    </script>';


}else {
    echo'
   <script>
    alert("Inicio de sesión No Realizado");
    window.location="../login.php";
    </script>';
}

dsw_mysqli_close($conexion);

?>