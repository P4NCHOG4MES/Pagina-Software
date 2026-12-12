<?php
require_once dirname(__DIR__, 2) . '/dsw_config.php';

session_start();

include ("conexion.php");

$correo = isset($_POST["correo"]) ? $_POST["correo"] : "";
$consena = isset($_POST["consena"]) ? $_POST["consena"] : "";

// Verificar que todos los campos estén llenos
if (empty($correo) || empty($consena)) {
    echo "
    <script>
    alert('Por favor, completa todos los campos.');
    window.location = '../index.php';
    </script>
    ";
    exit();
}

$validar_login = dsw_mysqli_query($conexion, "SELECT * FROM thebestshave_usuarios WHERE correo = '$correo' and consena = '$consena'");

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
