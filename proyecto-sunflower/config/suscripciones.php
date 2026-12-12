<?php
require_once dirname(__DIR__, 2) . '/dsw_config.php';

    include 'conexion_be.php';

   $corrio = $_POST['corrio'];

   $query = "INSERT INTO sunflower_suscripciones(gmail) 
            VALUES('$corrio')";

    $execute = dsw_mysqli_query($conexion, $query);

    if($execute){
        echo '
            <script>
                alert("usuario almacenado exitosamente");
                window.location = "../bienvenida.php";
            </script>
        ';
    }else{
        echo '
            <script>
                alert("Intentalo nuevamente, usuario no almacenado");
                window.location = "../bienvenida.php";
            </script>
        ';        
    }

    dsw_mysqli_close($conexion);
?>