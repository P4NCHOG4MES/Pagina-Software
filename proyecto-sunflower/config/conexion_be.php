<?php
require_once dirname(__DIR__, 2) . '/dsw_config.php';


    $conexion = dsw_mysqli_connect(DSW_DB_HOST, DSW_DB_USER, DSW_DB_PASS, DSW_DB_NAME);

   /*
    if($conexion){
        echo 'conectado exitosamente a la Base de Datos';
    }else{
        echo 'no se pudo conectar a la base de dato';
    }
    */

?>