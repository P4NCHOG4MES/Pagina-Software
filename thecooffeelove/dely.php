<?php
require_once __DIR__ . '/../dsw_config.php';
include 'conexión.php';

$nombre = $_POST['nombre'];
$email = $_POST['email'];
$Direccion = $_POST['Direccion'];
$telefono = $_POST['telefono'];
$producto = $_POST['producto'];
$pedido = $_POST['pedido'];
$Formapago = $_POST['Formapago'];

$query = "INSERT INTO thecooffeelove_pedido(Cliente, Correo, Direccion, Teléfono, Producto, Pedido, Forma_pago)
VALUES ('$nombre', '$email', '$Direccion', '$telefono', '$producto', '$pedido', '$Formapago')";

$ejecutar = dsw_mysqli_query($conexion, $query);

if ($ejecutar) {
    echo '
    <script>
    alert("Pedido Realizado Correctamente");
    window.location="./thecoffeelove.php";
    </script>';
} else {
    echo '
    <script>
    alert("Pedido No Realizado");
    window.location="./Delivery.php";
    </script>';
}

dsw_mysqli_close($conexion);
?>