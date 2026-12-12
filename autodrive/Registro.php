<?php
require_once __DIR__ . '/../dsw_config.php';
include 'conexion.php';

$Nombre_Completo = $_POST['Nombre_Completo'];
$Dui = $_POST['Dui'];
$Email = $_POST['Email'];
$Teléfono = $_POST['Teléfono'];
$Marca = $_POST['Marca'];
$Modelo_de_Interés = $_POST['Modelo_de_Interés'];
$Mensaje = $_POST['Mensaje'];

$query ="INSERT INTO autodrive_clientes(Nombre_Completo, Dui, Email, Teléfono, Marca, Modelo_de_Interés, Mensaje) 
VALUES ('$Nombre_Completo', '$Dui', '$Email', '$Teléfono', '$Marca', '$Modelo_de_Interés', '$Mensaje')";


$ejecutar = dsw_mysqli_query($conexion, $query);

if ($ejecutar) {

    echo'
    <script>
    alert("Reserva Realizada Correctamente");
    window.location="./Pagina.php";
    </script>';


}else {
    echo'
   <script>
    alert("Reserva No Realizada");
    window.location="./Pagina.php";
    </script>';
}

dsw_mysqli_close($conexion);

?>

