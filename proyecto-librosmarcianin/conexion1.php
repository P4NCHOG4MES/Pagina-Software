<?php
require_once __DIR__ . '/../dsw_config.php';
$conexion = dsw_mysqli_connect(DSW_DB_HOST, DSW_DB_USER, DSW_DB_PASS, DSW_DB_NAME );

if (!$conexion){
    die("Error de conexión: " . dsw_mysqli_connect_error());
}
?>