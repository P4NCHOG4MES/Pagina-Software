<?php
require_once __DIR__ . '/../dsw_config.php';
include 'conexion.php';

$nombresapellidos =$_POST['nombresapellidos'];
$tucorreo =$_POST['tucorreo'];
$numdecacasacoloniaycalle =$_POST['numdecacasacoloniaycalle'];
$departamento =$_POST['departamento'];
$estado =$_POST['estado'];
$numdecelular =$_POST['numdecelular'];
$nombredelapersona =$_POST['nombredelapersona'];
$numerodetarjeta =$_POST['numerodetarjeta'];
$mes =$_POST['mes'];
$año =$_POST['año'];
$cvv =$_POST['cvv'];


$query ="INSERT INTO adoc_pagos(Nombre, gmail, direccion, departamento, estado, celular, Año_de_expiracion, cvv, Mes_de_expiracion, Número_de_tarjeta, Nombre_de_persona)
VALUES ('$nombresapellidos', '$tucorreo', '$numdecacasacoloniaycalle', '$departamento','$estado','$numdecelular','$año','$cvv','$mes','$numerodetarjeta','$nombredelapersona')";

$ejecutar = dsw_mysqli_query($conexion, $query);

if ($ejecutar) {

    echo'
    <script>
    alert("Pago realizado exitosamente");
    window.location="./inicio.php";
    </script>';


}else {
    echo'
   <script>
    alert("El pago no se realizo");
    window.location="index.php";
    </script>';
}

dsw_mysqli_close($conexion);

?>