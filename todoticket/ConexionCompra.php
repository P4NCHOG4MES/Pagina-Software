<?php
require_once __DIR__ . '/../dsw_config.php';
include 'conexion.php';

$ticketQuantity = $_POST['ticketQuantity'];
$ticketType = $_POST['ticketType'];
$totalPrice = $_POST['totalPrice'];
$paymentMethod = $_POST['paymentMethod'];
$email = $_POST['email'];

// Verificar si el email existe en la tabla 'iniciarseccion'
$email_check_query = "SELECT email FROM todoticket_registrousuario WHERE email = '$email'";
$email_check_result = dsw_mysqli_query($conexion, $email_check_query);

if (dsw_mysqli_num_rows($email_check_result) > 0) {
    // Insertar en 'compradeboletos' solo si el email existe en 'iniciarseccion'
    $query = "INSERT INTO todoticket_compradeboletos(ticketQuantity, ticketType, totalPrice, paymentMethod, email)
    VALUES ('$ticketQuantity', '$ticketType', '$totalPrice', '$paymentMethod', '$email')";

    $ejecutar = dsw_mysqli_query($conexion, $query);

    if ($ejecutar) {
        echo '<script>alert("Su compra se ha realizado correctamente"); window.location="./pag_principal.php"; </script>';
    } else {
        echo '<script>alert("Su compra no se realizó correctamente"); window.location="./info.php"; </script>';
    }
} else {
    echo '<script>alert("El correo electrónico no está registrado."); window.location="./Registrer.php"; </script>';
}

dsw_mysqli_close($conexion);
?>