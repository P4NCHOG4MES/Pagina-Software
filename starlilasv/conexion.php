<?php
require_once __DIR__ . '/../dsw_config.php';
// Datos de conexión
$host = DSW_DB_HOST; // Cambia esto si es necesario
$user = DSW_DB_USER;      // Cambia esto si es necesario
$password = DSW_DB_PASS;      // Cambia esto si es necesario
$dbname = DSW_DB_NAME; // Cambia esto si es necesario

// Crear la conexión
$conexion = new DswMysqli($host, $user, $password, $dbname);

// Verificar si la conexión fue exitosa
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}
?>
