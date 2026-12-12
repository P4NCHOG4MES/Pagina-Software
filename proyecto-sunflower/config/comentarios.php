<?php
require_once dirname(__DIR__, 2) . '/dsw_config.php';

    include 'conexion_be.php';

   $nombrecito = $_POST['nombrecito'];
   $gmailcito = $_POST['gmailcito'];
   $telefono = $_POST['telefono'];
   $mensaje = $_POST['mensaje'];

   $run = "INSERT INTO sunflower_comentario(nombre, email_c, telefono, mensaje) 
            VALUES('$nombrecito','$gmailcito','$telefono','$mensaje')";

    $executer = dsw_mysqli_query($conexion, $run);

    if($executer){
        echo '
            <script>
                alert("comentario almacenado exitosamente");
                window.location = "../bienvenida.php";
            </script>
        ';
    }else{
        echo '
            <script>
                alert("Intentalo nuevamente, comentario no almacenado");
                window.location = "../bienvenida.php";
            </script>
        ';        
    }

    dsw_mysqli_close($conexion);
?>