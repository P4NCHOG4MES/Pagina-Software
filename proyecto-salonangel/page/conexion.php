<?php
require_once dirname(__DIR__, 2) . '/dsw_config.php';
ini_set('display_error',1);
ini_set('display_startup_errors',1);
error_reporting(E_ALL);

$conexion=dsw_mysqli_connect(DSW_DB_HOST, DSW_DB_USER, DSW_DB_PASS, DSW_DB_NAME);

?>