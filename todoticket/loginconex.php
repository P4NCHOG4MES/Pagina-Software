<?php
require_once __DIR__ . '/../dsw_config.php';
include 'conexion.php';

$pw = $_POST['pw'];
$email = $_POST['email'];

// Verificar si el valor de pw existe en registrousuario
$query_check_pw = "SELECT pw FROM todoticket_registrousuario WHERE pw = '$pw'";
$result_check_pw = dsw_mysqli_query($conexion, $query_check_pw);

if (dsw_mysqli_num_rows($result_check_pw) > 0) {
    // Insertar en iniciarseccion si el valor de pw existe en registrousuario
    $query = "INSERT INTO todoticket_iniciarseccion(pw, email) VALUES ('$pw', '$email')";
    $ejecutar = dsw_mysqli_query($conexion, $query);

    if ($ejecutar) {
        echo '
        <script>
        alert("Ha iniciado sesión correctamente");
        window.location="./info.php";
        </script>';
    } else {
        echo '
        <script>
        alert("Su email o la contraseña son incorrectos. Por favor, inténtelo de nuevo.");
        window.location="./login.php";
        </script>';
    }
} else {
    echo '
    <script>
    alert("No se encuentra registrado.");
    window.location="./Registrer.php";
    </script>';
} 

dsw_mysqli_close($conexion);
?>
