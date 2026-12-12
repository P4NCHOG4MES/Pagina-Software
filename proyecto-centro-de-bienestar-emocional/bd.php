<?php
require_once __DIR__ . '/../dsw_config.php';
// Conexión a la base de datos
$host = DSW_DB_HOST;
$usuario = DSW_DB_USER;
$contrasena = DSW_DB_PASS;
$base_de_datos = DSW_DB_NAME;

$conex = dsw_mysqli_connect($host, $usuario, $contrasena, $base_de_datos);

if (!$conex) {
    die("Error al conectar a la base de datos: " . dsw_mysqli_connect_error());
}

// Obtener datos del formulario
$nombre = $_POST['nombre'];
$fecha = $_POST['fecha'];
$hora = $_POST['hora'];
$personas = $_POST['personas'];
$comentarios = $_POST['comentarios'];

// Insertar datos en la tabla de reservaciones
$consulta = "INSERT INTO centro_de_bienestar_emocional_datos (nombre, fecha, hora, personas, comentarios)
             VALUES ('$nombre', '$fecha', '$hora', $personas, '$comentarios')";

if (dsw_mysqli_query($conex, $consulta)) {
    echo "Reservación realizada con éxito.";
} else {
    echo "Error al realizar la reservación: " . dsw_mysqli_error($conex);
}

// Cerrar la conexión
dsw_mysqli_close($conex);
?>
