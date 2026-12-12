<?php
require_once __DIR__ . '/../dsw_config.php';

session_start();

include ("conexion_be.php");

$correo = isset($_POST["correo"]) ? $_POST["correo"] : "";
$contrasena = isset($_POST["contrasena"]) ? $_POST["contrasena"] : "";

// Verificar que todos los campos estén llenos
if (empty($correo) || empty($contrasena)) {
    echo "
    <script>
    alert('Por favor, completa todos los campos.');
    window.location = 'index.php';
    </script>
    ";
    exit();
}

$validar_login = dsw_mysqli_query($conexion, "SELECT * FROM librosmarcianin_usuarios WHERE correo = '$correo' and contrasena = '$contrasena'");

if(dsw_mysqli_num_rows($validar_login) > 0) {
    $_SESSION["correo"] = $correo;
    header("location: inicios.php");
    exit();

} else {
    echo "
    <script>
    alert('Por favor verifique los datos introducidos');
    window.location = index.php;
    </script>
    ";
    exit();
}
?>
