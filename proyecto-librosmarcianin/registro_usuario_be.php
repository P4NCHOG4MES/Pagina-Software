<?php
require_once __DIR__ . '/../dsw_config.php';

    include 'conexion_be.php';

    $nombre_completo = $_POST['nombre_completo'];
    $correo = $_POST['correo'];
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];

    $query = "INSERT INTO librosmarcianin_usuarios(nombre_completo, correo, usuario, contrasena) 
              VALUES('$nombre_completo', '$correo', '$usuario', '$contrasena')";

    //Verificar que el correo no se repita en la base de datos
    $verificar_correo = dsw_mysqli_query($conexion, "SELECT * FROM librosmarcianin_usuarios WHERE correo='$correo' "); 
    
    if(dsw_mysqli_num_rows($verificar_correo) > 0){
        echo '
            <script>
              alert("Este correo ya está registrado, intenta con otro diferente");
              window.location = "index.php";
            </script>
        ';
        exit(); 
    }

 //Verificar que el nombre de usuario no se repita en la base de datos
 $verificar_usuario = dsw_mysqli_query($conexion, "SELECT * FROM librosmarcianin_usuarios WHERE usuario='$usuario' "); 
    
 if(dsw_mysqli_num_rows($verificar_usuario) > 0){
     echo '
         <script>
           alert("Este usuario ya está registrado, intenta con otro diferente");
           window.location = "index.php";
         </script>
     ';
     exit();
 }

    $ejecutar = dsw_mysqli_query($conexion, $query);

    if($ejecutar){
        echo '
            <script>
                alert("Usuario almacenado exitosamente");
                window.location = "inicios.php";
            </script>
        ';
    }else{
        echo '
            <script>
                alert("Inténtalo de nuevo, usuario no almacenado");
                window.location = "index.php";
            </script>
        ';
    }

    dsw_mysqli_close($conexion);
?> 