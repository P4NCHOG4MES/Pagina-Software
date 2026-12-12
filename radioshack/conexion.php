<?php
require_once __DIR__ . '/../dsw_config.php';
$servername = DSW_DB_HOST;
$username = DSW_DB_USER; // Ajusta según tu configuración
$password = DSW_DB_PASS; // Ajusta según tu configuración
$dbname = DSW_DB_NAME; // Asegúrate de tener esta base de datos creada

// Crear conexión
$conn = new DswMysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Obtener datos del formulario
$name = $_POST['name'];
$email = $_POST['email'];
$address = $_POST['address'];
$product = $_POST['product'];
$card_number = $_POST['card_number'];
$expiry_date = $_POST['expiry_date'];
$cvv = $_POST['cvv'];

// Preparar la consulta SQL
$sql = "INSERT INTO radioshack_payments (name, email, address, product, card_number, expiry_date, cvv) VALUES ('$name', '$email', '$address', '$product', '$card_number', '$expiry_date', '$cvv')";

if ($conn->query($sql) === TRUE) {
    echo "Pago registrado exitosamente";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
