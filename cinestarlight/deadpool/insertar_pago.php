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

$cardholder = $_POST['cardholder'];
$cardnumber = $_POST['cardnumber'];
$cvv = $_POST['cvv'];
$expirydate = $_POST['expirydate'];

$sql = "INSERT INTO cinestarlight_pago (Titular, `N°Tarjeta`, Cvv, Expiración) VALUES ('$cardholder', '$cardnumber', '$cvv', '$expirydate')";

if ($conn->query($sql) === TRUE) {
    echo "Datos insertados correctamente";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
