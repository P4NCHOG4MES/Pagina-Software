<?php
require_once __DIR__ . '/../dsw_config.php';
// Configuración de la conexión a la base de datos
$servername = DSW_DB_HOST; // Cambia esto a la dirección de tu servidor MySQL si es diferente
$username = DSW_DB_USER; // Cambia esto a tu nombre de usuario de MySQL
$password = DSW_DB_PASS; // Cambia esto a tu contraseña de MySQL
$database = DSW_DB_NAME; // Cambia esto al nombre de tu base de datos

// Crear una conexión
$conn = new DswMysqli($servername, $username, $password, $database);

// Verificar la conexión
if ($conn->connect_error) {
    die("La conexión a la base de datos ha fallado: " . $conn->connect_error);
}

// Procesar los datos del formulario si se ha enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $direccion = $_POST["direccion"];
    $tipo_comida = $_POST["tipo_comida"];
    $cantidad = $_POST["cantidad"];

    // Sentencia SQL preparada para insertar el pedido en la tabla "datos"
    $sql = "INSERT INTO food_divcode_datos (nombre, direccion, tipo_comida, cantidad) VALUES (?, ?, ?, ?)";

    // Preparar la sentencia
    if ($stmt = $conn->prepare($sql)) {
        // Vincular los parámetros con los valores del formulario
        $stmt->bind_param("sssi", $nombre, $direccion, $tipo_comida, $cantidad);

        // Ejecutar la sentencia
        if ($stmt->execute()) {
            echo "El pedido se ha registrado correctamente.";
        } else {
            echo "Error al registrar el pedido: " . $stmt->error;
        }

        // Cerrar la sentencia preparada
        $stmt->close();
    } else {
        echo "Error en la preparación de la sentencia: " . $conn->error;
    }
}

// Cerrar la conexión a la base de datos
$conn->close();
?>
