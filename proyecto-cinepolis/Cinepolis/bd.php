<?php
require_once dirname(__DIR__, 2) . '/dsw_config.php'; 
$host= DSW_DB_HOST;
$bd= DSW_DB_NAME;
$usuario= DSW_DB_USER;
$contrasenia= DSW_DB_PASS;

try {
    $conexion=dsw_pdo();
    
} catch ( Exception $ex) {
    echo $ex->getMessage();
}
?>