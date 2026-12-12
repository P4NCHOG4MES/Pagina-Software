<?php
require_once __DIR__ . '/../dsw_config.php';
include 'conexion.php';

$name = $_POST['name'];
$direccion = $_POST['direccion'];
$detalles = $_POST['detalles'];
$departamento = $_POST['departamento'];
$municipio = $_POST['municipio'];
$telefono = $_POST['telefono'];
$cantidad = $_POST['cantidad'];

$query="INSERT INTO starlilasv_formu_envios (name, direccion, detalles, departamento, municipio, telefono, cantidad)
VALUES ('$name','$direccion','$detalles','$departamento','$municipio','$telefono', '$cantidad')";

$ejecutar = dsw_mysqli_query($conexion, $query);

if ($ejecutar){

    echo'
    <script>
    alert("Formulario enviado correctamente");
    window.location="./index.html";
    </script>';

}else {
    echo'
   <script>
    alert("formulario no enviado");
    window.location="./index.html";
    </script>';


}

dsw_mysqli_close($conexion);

?>