<?php
require_once dirname(__DIR__, 2) . '/dsw_config.php';
session_start();
include ("../login/conexion.php");

$nombre_completo = isset($_POST["nombre_completo"]) ? $_POST["nombre_completo"] : "";
$correo = isset($_POST["correo"]) ? $_POST["correo"] : "";
$nombre_usuario = isset($_POST["nombre_usuario"]) ? $_POST["nombre_usuario"] : "";
$contrasena = isset($_POST["contrasena"]) ? $_POST["contrasena"] : "";

// Verificar que todos los campos estén llenos
if (empty($nombre_completo) || empty($correo) || empty($nombre_usuario) || empty($contrasena)) {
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
$Verificar_Correo = dsw_mysqli_query($conexion, "SELECT * FROM american_airline_usuarios WHERE correo = '$correo'");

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
$Verificar_Usuario = dsw_mysqli_query($conexion, "SELECT * FROM american_airline_usuarios WHERE nombre_usuario = '$nombre_usuario'");

if (dsw_mysqli_num_rows($Verificar_Usuario) > 0) {
        echo "
        <script>
        alert('Este usuario ya está en uso, intenta con otro distinto');
        window.location = '../login.php';
        </script>
        ";
        exit();
}

$query = "INSERT INTO american_airline_usuarios(nombre_completo, correo, nombre_usuario, contrasena) 
        VALUES('$nombre_completo', '$correo', '$nombre_usuario', '$contrasena')";

$ejecutar = dsw_mysqli_query($conexion, $query);

if ($ejecutar) {
        echo "
        <script>
        alert('Usuario almacenado exitosamente');
        window.location = '../index.html';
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