<?php
require_once __DIR__ . '/../dsw_config.php';
include 'conexión.php';

$nombre =$_POST['nombre'];
$email =$_POST['email'];
$telefono =$_POST['telefono'];

$query = "INSERT INTO thecooffeelove_registro(Nombre, Correo, Teléfono)
VALUES ('$nombre', '$email', '$telefono')";


$ejecutar = dsw_mysqli_query($conexion, $query);

if ($ejecutar) {

    echo'
    <script>
    alert("Registro Realizado Correctamente");
    window.location="./Sobrenosotros.php";
    </script>';


}else {
    echo'
   <script>
    alert("Registro No Realizado");
    window.location="./Registrate.php";
    </script>';
}

dsw_mysqli_close($conexion);

?>