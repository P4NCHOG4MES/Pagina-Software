<?php
require_once __DIR__ . '/../dsw_config.php';
include 'Conexion.php';

$DUI = $_POST['DUI'];
$Nombre_Cliente = $_POST['Nombre_Cliente'];
$Apellidos = $_POST['Apellidos'];
$phone = $_POST['phone'];
$Dirección = $_POST['Dirección'];
$Nombre_Producto = $_POST['Nombre_Producto'];
$Cantidad_Pedida = $_POST['Cantidad_Pedida'];
$Total_Pagar = $_POST['Total_Pagar'];

$query = "INSERT INTO cafe_elchunche_pedidos(DUI, Nombre_Cliente, Apellidos, Teléfono, Dirección, Nombre_Producto, Cantidad_Pedida, Total_Pagar)
VALUES ('$DUI', '$Nombre_Cliente', '$Apellidos', '$phone', '$Dirección', '$Nombre_Producto', '$Cantidad_Pedida', '$Total_Pagar')";

$ejecutar = dsw_mysqli_query($conexion, $query);

if ($ejecutar) {
    echo '
    <script>
    alert("Reserva Realizada Correctamente");
    window.location="./index.php";
    </script>';
} else {
    echo '
    <script>
    alert("Reserva No Realizada");
    window.location="./pedidos.php";
    </script>';
}

$conexion->close();
?>