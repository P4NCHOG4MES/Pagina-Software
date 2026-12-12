<?php
require_once __DIR__ . '/../dsw_config.php'; 
ini_set('display_error', 1);
ini_set('display-startup-errors',1);
error_reporting(E_ALL);

$conexion=dsw_mysqli_connect(DSW_DB_HOST, DSW_DB_USER, DSW_DB_PASS, DSW_DB_NAME);

?>