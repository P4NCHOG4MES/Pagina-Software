<?php
require_once dirname(__DIR__, 2) . '/dsw_config.php';
include 'conexion.php';

$nombre = $_POST['nombre'];
$telefono = $_POST['telefono'];
$fecha = $_POST['fecha'];
$hora = $_POST['hora'];
$ampm = $_POST['ampm'];
$servicio = $_POST['servicio'];
$usuario = $_POST['usuario'];
$mensaje = $_POST['mensaje'];

$query = "INSERT INTO salonangel_reserva_citas(Nombre, Telefono, Fecha, Hora, AM_PM, Servicio, Usuario_r, Mensaje)
VALUES ('$nombre', '$telefono', '$fecha', '$hora', '$ampm', '$servicio', '$usuario', '$mensaje')";

$ejecutar = dsw_mysqli_query($conexion, $query);

if ($ejecutar) {
    echo '
    <script>
    alert("Reserva Realizada Correctamente");
    window.location="../index.php";
    </script>';
} else {
    echo '
    <script>
    alert("Reserva No Realizada");
    window.location="citas.php";
    </script>';
}

dsw_mysqli_close($conexion);
?>