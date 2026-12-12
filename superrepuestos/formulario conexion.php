<?php
require_once __DIR__ . '/../dsw_config.php';
include 'conexion.php';

$nombre = $_POST['nombre'];
$telefono = $POST['telefono'];
$email = $POST['email'];
$repuesto_necesario = $POST['repuesto_necesario'];
$Año_del_vehiculo = $POST['Año_del_vehiculo'];
$marca = $POST['marca'];

$query="INSERT INTO superrepuestos_formulario (nombre, telefono, email, repuesto_necesario, Año_del_vehiculo, marca)
VALUES ('$nombre','$telefono','$email','$repuesto_necesario','$Año_del_vehiculo','$marca')";

$ejecutar = dsw_mysqli_query($conexion, $query);

if ($ejecutar){

    echo'
    <script>
    alert("Formulario enviado correctamente");
    window.location="./index.php";
    </script>';

}else {
    echo'
   <script>
    alert("formulario no enviado");
    window.location="./index.php";
    </script>';


}

dsw_mysqli_close($conexion);

?>