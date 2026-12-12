<?php
require_once dirname(__DIR__, 2) . '/dsw_config.php';

    include 'conexion_be.php';

    $nombre_completo = $_POST['nombre_completo'];
    $correo = $_POST['correo'];
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];

    //encriptacion de contraseña
    $queri = "INSERT INTO sunflower_usuarios(nombre_completo, correo, usuario, contrasena) 
                VALUES('$nombre_completo','$correo','$usuario','$contrasena')";

    //verificar que el correo no se repita
    $verificar_correo = dsw_mysqli_query($conexion, "SELECT * FROM sunflower_usuarios WHERE correo='$correo' ");

    if(dsw_mysqli_num_rows($verificar_correo) > 0){
        echo '
            <script>
                alert("Este correo ya esta registrado, intenta con otro distinto");
                window.location = "../index.php";
            </script>
        ';
        exit(); 

    }

    //verificar que el nombre de usuario no se repita
    $verificar_usuario = dsw_mysqli_query($conexion, "SELECT * FROM sunflower_usuarios WHERE usuario='$usuario' ");

    if(dsw_mysqli_num_rows($verificar_usuario) > 0){
        echo '
            <script>
                alert("Este usuario ya esta registrado, intenta con otro distinto");
                window.location = "../index.php";
            </script>
        ';
        exit(); 

    }

    $ejecutar = dsw_mysqli_query($conexion, $queri);

    if($ejecutar){
        echo '
            <script>
                alert("usuario almacenado exitosamente");
                window.location = "../index.php";
            </script>
        ';
    }else{
        echo '
            <script>
                alert("Intentalo nuevamente, usuario no almacenado");
                window.location = "../index.php";
            </script>
        ';        
    }

    dsw_mysqli_close($conexion);
?>