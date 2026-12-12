<?php
require_once __DIR__ . '/../dsw_config.php';

include 'conexion_be.php';

$nombre_completo = $_POST['nombre_completo'];
$correo = $_POST['correo'];
$usuario = $_POST['usuario'];
$contraseña = $_POST['contraseña'];

//Encriptamiento de contraseña
$contraseña = hash('sha512', $contraseña);

$query = "INSERT INTO stamp_lamp_usuarios(nombre_completo, correo, usuario, contraseña)
          VALUES ('$nombre_completo', '$correo', '$usuario', '$contraseña')";

//Verificar que el correo no se repita en la base de datos
$verificar_correo = dsw_mysqli_query($conexion, "SELECT * FROM stamp_lamp_usuarios WHERE correo='$correo' ");

if (dsw_mysqli_num_rows($verificar_correo) > 0) {
    echo '
        <scrip>
        alert("Este correo ya esta registrado, intenta con otro diferente");
        window.location = "Login.php";
        </scrip>
    ';
    exit();
}

//Verificar que el nombre de usuario no se repita en la base de datos
$verificar_correo = dsw_mysqli_query($conexion, "SELECT * FROM stamp_lamp_usuarios WHERE usuario='$usuario' ");

if (dsw_mysqli_num_rows($verificar_correo) > 0) {
    echo '
        <scrip>
        alert("Este usuario ya esta registrado, intenta con otro diferente");
        window.location = "Login.php";
        </scrip>
    ';
    exit();
}

$ejecutar = dsw_mysqli_query($conexion, $query);


if ($ejecutar) {
    echo '
        <scrip>
            alert("Usuario almacenado exitosamente");
            window.location = "Login.php";
            </scrip>
    ';
} else {
    echo '
    <scrip>
        alert("Inténtalo de nuevo, usuario no almacenado");
        window.location = "Login.php"
        ';
}
dsw_mysqli_close($conexion);
?>