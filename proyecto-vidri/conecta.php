<?php
require_once __DIR__ . '/../dsw_config.php';
// Datos de conexión a la base de datos
$host = DSW_DB_HOST; // Cambia esto si tu base de datos está en un servidor diferente
$usuario = DSW_DB_USER; // Cambia esto al nombre de usuario de tu base de datos
$contrasena = ""; // Cambia esto a la contraseña de tu base de datos
$base_de_datos = DSW_DB_NAME;

// Conectar a la base de datos
$conex = dsw_mysqli_connect($host, $usuario, $contrasena, $base_de_datos);

// Verificar la conexión
if (!$conex) {
    die("Error en la conexión a la base de datos: " . dsw_mysqli_connect_error());
}

// Recuperar datos del formulario
$nombre = $_POST['nombre'];
$direccion = $_POST['direccion'];
$producto = $_POST['producto'];
$cantidad = $_POST['cantidad'];

// Consulta SQL para insertar el pedido en la tabla "registro"
$query = "INSERT INTO vidri_registro (Nombre, Direccion, Producto, Cantidad) 
          VALUES ('$nombre', '$direccion', '$producto', '$cantidad')";

if (dsw_mysqli_query($conex, $query)) {
    echo "Pedido registrado con éxito.";
} else {
    echo "Error al registrar el pedido: " . dsw_mysqli_error($conex);
}

// Cerrar la conexión a la base de datos
dsw_mysqli_close($conex);
?>
