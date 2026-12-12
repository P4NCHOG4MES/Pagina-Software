<?php
require_once __DIR__ . '/../dsw_config.php';
$host= DSW_DB_HOST;
$bd= DSW_DB_NAME;
$usuario= DSW_DB_USER;
$contraseña= DSW_DB_PASS;

try {
    $conexion=dsw_pdo();
    //if($conexion){echo "conectado... a sistema";}
    
} catch ( Exception $ex) {

    echo $ex->getMessage();
}
?>