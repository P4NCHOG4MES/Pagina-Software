<?php
require_once dirname(__DIR__, 2) . '/dsw_config.php';
$servername = DSW_DB_HOST;
$username = DSW_DB_USER;
$password = DSW_DB_PASS;
$dbname = DSW_DB_NAME;

$conn = new DswMysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$data = json_decode(file_get_contents('php://input'), true);

// Extraer los valores del array asociativo $data
$movieTitle = $data['Película'];
$firstName = $data['ClienteID'];
$selectedSeats = $data['Asientos']; // Cadena separada por comas
$selectedTime = $data['HoraFuncion'];
$cardholder = $data['PagoID'];
$total = $data['PagoTotal'];
$timeData = $data['FechaCompra']; // Fecha y hora exacta en formato tradicional

// Buscar el ID del cliente en la tabla 'clientes'
$sqlCliente = "SELECT ID FROM cinestarlight_clientes WHERE Nombre = '$firstName'";
$resultCliente = $conn->query($sqlCliente);

if ($resultCliente->num_rows > 0) {
    $rowCliente = $resultCliente->fetch_assoc();
    $clienteID = $rowCliente['ID'];
} else {
    die("El cliente no existe en la tabla 'clientes'.");
}

// Buscar el ID del pago en la tabla 'pago'
$sqlPago = "SELECT ID FROM cinestarlight_pago WHERE Titular = '$cardholder'";
$resultPago = $conn->query($sqlPago);

if ($resultPago->num_rows > 0) {
    $rowPago = $resultPago->fetch_assoc();
    $pagoID = $rowPago['ID'];
} else {
    die("El pago no existe en la tabla 'pago'.");
}

// Realizar la inserción en la tabla 'boletos'
$sql = "INSERT INTO cinestarlight_boletos (Película, ClienteID, Asientos, HoraFuncion, PagoID, PagoTotal, FechaCompra) 
        VALUES ('$movieTitle', '$clienteID', '$selectedSeats', '$selectedTime', '$pagoID', '$total', '$timeData')";

if ($conn->query($sql) === TRUE) {
    echo "Datos insertados correctamente.";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
