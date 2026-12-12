<?php
require_once dirname(__DIR__, 2) . '/dsw_config.php';

session_start();

include ("../login/conexion.php");

$correo = isset($_POST["correo"]) ? $_POST["correo"] : "";
$contrasena = isset($_POST["contrasena"]) ? $_POST["contrasena"] : "";

// Verificar que todos los campos estén llenos
if (empty($correo) || empty($contrasena)) {
    echo "
    <script>
    alert('Por favor, completa todos los campos.');
    window.location = '../login.php';
    </script>
    ";
    exit();
}

$validar_login = dsw_mysqli_query($conexion, "SELECT * FROM american_airline_usuarios WHERE correo = '$correo' and contrasena = '$contrasena'");

if(dsw_mysqli_num_rows($validar_login) > 0) {
    $_SESSION["nombre_usuario"] = $correo;
    header("location: ../index.php");
    exit();

} else {
    echo "
    <script>
    alert('Por favor verifique los datos introducidos');
    window.location = '../login.php';
    </script>
    ";
    exit();
}
?>
