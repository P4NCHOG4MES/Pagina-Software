<?php
require_once dirname(__DIR__, 2) . '/dsw_config.php';
include 'cn.php';
//Resivir los datos y almacenarlos en variables
$nombre = $_POST["nombre"];
$apellidos = $_POST["apellidos"];
$Reservacion = $_POST["Reservacion"];
$usuario = $_POST["usuario"];
$clave = $_POST["clave"];
$telefono = $_POST["telefono"];
//Consulta para insertar
$insertar = "INSERT INTO donbeto1_usuarios(nombre, apellidos, Reservacion, usuario, clave, telefono) VALUES ('$nombre', '$apellidos', '$Reservacion', '$usuario', '$clave', '$telefono')";

$verificar_usuario = dsw_mysqli_query($conexion, "SELECT * FROM  donbeto1_usuarios where usuario = '$usuario'");
if (dsw_mysqli_num_rows($verificar_usuario) > 0){
echo '<script>
        alert("El usuario ya esta registrado");
        window.history.go(-1);
        </script>';
exit;
}

//Ejucutar consulta
$resultado = dsw_mysqli_query($conexion, $insertar);
if (!$resultado){
    echo 'Error al registrarse';
}   else {
    echo '<script>
    alert("Usted ha sido registrado exitosamente");
    window.history.go(-2);
    </script>';
}
//Cerrar conexion
dsw_mysqli_close($conexion);