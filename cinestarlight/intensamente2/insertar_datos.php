<?php
require_once dirname(__DIR__, 2) . '/dsw_config.php';
$servername = DSW_DB_HOST;
$username = DSW_DB_USER;
$password = DSW_DB_PASS;
$dbname = DSW_DB_NAME;

$conn = new DswMysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$nombre = $_POST['Nombre'];
$apellido = $_POST['Apellido'];
$email = $_POST['Email'];
$telefono = $_POST['Teléfono'];
$dui = $_POST['DUI'];

$sql = "INSERT INTO cinestarlight_clientes (Nombre, Apellido, Email, Teléfono, DUI) VALUES ('$nombre', '$apellido', '$email', '$telefono', '$dui')";

if ($conn->query($sql) === TRUE) {
    echo "Datos insertados correctamente";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

print_r($_POST);

$conn->close();
?>