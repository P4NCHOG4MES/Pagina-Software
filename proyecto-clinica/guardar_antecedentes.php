<?php
require_once __DIR__ . '/../dsw_config.php';
include 'conexion.php';

$nombre = $_POST['nombre'];
$edad =$_POST['edad'];
$telefono =$_POST['telefono'];
$enfermedades = $_POST['enfermedades'];
$medicamentos =$_POST['medicamentos'];

$query = "INSERT INTO clinica_expedientes (Nombre, Edad, Teléfono, Enfermedades, Medicamentos)
VALUES ('$nombre', '$edad', '$telefono', '$enfermedades', '$medicamentos')";

$ejecutar = dsw_mysqli_query($conexion, $query);

if ($ejecutar) {

    echo'
    <script>
    alert("Antecedentes médicos guardados correctamente.");
    window.location="./citas.php";
    </script>';


}else {
    echo'
   <script>
    alert("Los antecedentes no se guardados, intentalo de nuevo.");
    window.location="./antecedentes.php";
    </script>';
}

dsw_mysqli_close($conexion);

?>