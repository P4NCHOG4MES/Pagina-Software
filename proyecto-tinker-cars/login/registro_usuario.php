<?php
require_once dirname(__DIR__, 2) . '/dsw_config.php';
session_start();
include ("conexion.php");

$nombre_completo = isset($_POST["nombre_completo"]) ? $_POST["nombre_completo"] : "";
$correo = isset($_POST["correo"]) ? $_POST["correo"] : "";
$Usuario= isset($_POST["Usuario"]) ? $_POST["Usuario"] : "";
$consena = isset($_POST["consena"]) ? $_POST["consena"] : "";

// Verificar que todos los campos estén llenos
if (empty($nombre_completo) |empty($correo) || empty($Usuario) || empty($consena)) {
        echo "
        <script>
        alert('Por favor, completa todos los campos.');
        window.location = '../login.php';
        </script>
        ";
        exit();
}

if (!$conexion) {
        die("Error de conexión: " . dsw_mysqli_connect_error());
}

// Verificar que el Correo Electrónico no se repita
$Verificar_Correo = dsw_mysqli_query($conexion, "SELECT * FROM tinker_cars_usuarios WHERE correo = '$correo'");

if (dsw_mysqli_num_rows($Verificar_Correo) > 0) {
        echo "
        <script>
        alert('Este correo ya está en uso, intenta con otro distinto');
        window.location = '../login.php';
        </script>
        ";
        exit();
}

// Verificar que el Nombre de Usuario no se repita
$Verificar_Usuario = dsw_mysqli_query($conexion, "SELECT * FROM tinker_cars_usuarios WHERE Usuario = '$Usuario'");

if (dsw_mysqli_num_rows($Verificar_Usuario) > 0) {
        echo "
        <script>
        alert('Este usuario ya está en uso, intenta con otro distinto');
        window.location = '../login.php';
        </script>
        ";
        exit();
}

$query = "INSERT INTO tinker_cars_usuarios(nombre_completo, correo, Usuario, consena) 
        VALUES('$nombre_completo', '$correo', '$Usuario', '$consena')";

$ejecutar = dsw_mysqli_query($conexion, $query);

if ($ejecutar) {
        echo "
        <script>
        alert('Usuario almacenado exitosamente');
        window.location = '../index.php';
        </script>
        ";
} else {
        echo "
        <script>
        alert('Vuelve a intentarlo');
        window.location = '../login.php';
        </script>
        ";
}

dsw_mysqli_close($conexion);
?>