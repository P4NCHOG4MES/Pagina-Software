<?php
require_once dirname(__DIR__, 2) . '/dsw_config.php';
$conexion =
dsw_mysqli_connect(DSW_DB_HOST, DSW_DB_USER, DSW_DB_PASS, DSW_DB_NAME);
//if (!conexcion){
//  echo 'Error al conectar a la base de datos';
//}
//else {
//    echo 'Conectado a la base de datos';
//}