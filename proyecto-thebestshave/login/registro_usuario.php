<?php
require_once dirname(__DIR__, 2) . '/dsw_config.php';
session_start();
include ("conexion.php");

$nombre_completo = isset($_POST["nombre_completo"]) ? $_POST["nombre_completo"] : "";
$Numero_de_telefono = isset($_POST["Numero_de_telefono"]) ? $_POST["Numero_de_telefono"] : "";
$Fecha_de_cita =isset($_POST["Fecha_de_cita"]) ? $_POST["Fecha_de_cita"] : "";
$Mensaje = isset($_POST["Mensaje"]) ? $_POST["Mensaje"] : "";



if (!$conexion) {
        die("Error de conexión: " . dsw_mysqli_connect_error());
}

$query = "INSERT INTO thebestshave_barberia (nombre_completo, Numero_de_telefono, Fecha_de_cita, Mensaje) 
        VALUES('$nombre_completo', '$Numero_de_telefono', '$Fecha_de_cita', '$Mensaje')";

$ejecutar = dsw_mysqli_query($conexion, $query);

if ($ejecutar) {
        echo "
        <script>
        alert('Usuario almacenado exitosamente');
        window.location = '../index.php';
        </script>
        ";
} else {
        echo "
        <script>
        alert('Vuelve a intentarlo');
        window.location = '../login.php';
        </script>
        ";
}

dsw_mysqli_close($conexion);
?>