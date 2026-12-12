<?php
require_once __DIR__ . '/../dsw_config.php';
include 'conexion.php';

$nombre = $_POST['nombre'];
$direccion = $_POST['direccion']; // Corregido $POST a $_POST
$celular = $_POST['celular'];
$Cafes = $_POST['Cafes'];
$Pasteles = $_POST['Pasteles'];
$Postres = $_POST['Postres'];
$Bebidas = $_POST['Bebidas'];
$mensaje = $_POST['mensaje'];

$query = "INSERT INTO pasteleriacarlitajoya_encargo (nombre, direccion, celular, Cafes, Pasteles, Postres, Bebidas, mensaje)
VALUES ('$nombre', '$direccion', '$celular', '$Cafes', '$Pasteles', '$Postres', '$Bebidas', '$mensaje')";

$ejecutar = dsw_mysqli_query($conexion, $query);

if ($ejecutar) {
    echo '
    <script>
    alert("Gracias, Carlita te lo agradece :)");
    window.location="./index.html";
    </script>';
} else {
    echo '
   <script>
    alert("Carlita dice Perdón:(");
    window.location="./index.html";
    </script>';
}

dsw_mysqli_close($conexion);
?>
