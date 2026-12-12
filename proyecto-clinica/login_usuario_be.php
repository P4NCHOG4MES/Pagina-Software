<?php
require_once __DIR__ . '/../dsw_config.php';

    session_start();

    include 'conexion.php';


    $correo = $_POST['correo'];
    $contraseña = $_POST['contraseña'];
    $contraseña = hash('sha512', $contraseña);


    $validar_login = dsw_mysqli_query($conexion, "SELECT * FROM clinica_registro WHERE correo_electrónico='$correo'
    and contraseña='$contraseña'");

    if(dsw_mysqli_num_rows($validar_login) > 0){
        $_SESSION['usuario'] = $correo;
        header("location: ./inicio.php");
        exit();
    }else{
        echo '
            <script>
                alert("Usuario no existe, por favor verifique los datos introducidos");
                window.location = "./sesion.php";
            </script>
        ';
        exit();
    }
?>