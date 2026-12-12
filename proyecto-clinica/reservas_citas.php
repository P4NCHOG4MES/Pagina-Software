<?php
require_once __DIR__ . '/../dsw_config.php';
include 'conexion.php';

$nombrepaciente = $_POST['nombrepaciente'];
$usuario = $_POST['usuario'];
$fechacita =$_POST['fechacita'];
$horacita =$_POST['horacita'];
$tipoconsulta = $_POST['tipoconsulta'];
$motivoconsulta =$_POST['motivoconsulta'];
$contactopaciente = $_POST['contactopaciente'];

$query ="INSERT INTO clinica_citas(nombre, Usuario_c, fecha, hora, tipo, motivo, datos)
VALUES ('$nombrepaciente','$usuario', '$fechacita', '$horacita', '$tipoconsulta', '$motivoconsulta', '$contactopaciente')";

$ejecutar = dsw_mysqli_query($conexion, $query);

if ($ejecutar) {

    echo'
    <script>
    alert("Reserva Realizada Correctamente");
    window.location="./inicio.php";
    </script>';


}else {
    echo'
   <script>
    alert("Reserva No Realizada");
    window.location="citas.php";
    </script>';
}

dsw_mysqli_close($conexion);

?>