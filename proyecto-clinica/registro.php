<?php
require_once __DIR__ . '/../dsw_config.php';
include 'conexion.php';

$nombrecompleto = $_POST['nombrecompleto'];
$correo = $_POST['correoelectronico'];
$usuario = $_POST['usuario'];
$contraseña = $_POST['contraseña'];
$contraseña = hash('sha512', $contraseña); 

$query ="INSERT INTO clinica_registro(nombre_completo, correo_electrónico, usuario, contraseña)
VALUES ('$nombrecompleto', '$correo', '$usuario', '$contraseña')";

//verificar que el correo no se repita en la base de datos
$verificar_correo = dsw_mysqli_query($conexion, "SELECT * FROM clinica_registro WHERE correo_electrónico='$correo' ");

if(dsw_mysqli_num_rows($verificar_correo) > 0){
    echo '
        <script>
            alert("Este correo ya está registrado, intenta con otro diferente");
            window.location = "./sesion.php";
        </script>';
    exit();
}

//verificar que el usuario no se repita en la base de datos
$verificar_usuario = dsw_mysqli_query($conexion, "SELECT * FROM clinica_registro WHERE usuario='$usuario' ");

if(dsw_mysqli_num_rows($verificar_usuario) > 0){
    echo '
        <script>
            alert("Este usuario ya está registrado, intenta con otro diferente");
            window.location = "./sesion.php";
        </script>';
    exit();
}


$ejecutar = dsw_mysqli_query($conexion, $query); 

if ($ejecutar) {

    echo'
    <script>
    alert("Usuario almacenado exitosamente");
    window.location="./inicio.php";
    </script>';


}else {
    echo'
   <script>
    alert("Intentalo de nuevo, usuario no almacenado");
    window.location="sesion.php";
    </script>';
}

dsw_mysqli_close($conexion);

?>