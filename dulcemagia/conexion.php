<?php
require_once __DIR__ . '/../dsw_config.php';
#SE CREA EL OBJETO DE CONEXION CON LOS PARAMETROS: SERVIDOR, USUARIO DE BD, CONTRASEÑA, NOMBRE DE LA BD
$mysqli=new DswMysqli (DSW_DB_HOST, DSW_DB_USER, DSW_DB_PASS, DSW_DB_NAME);

if($mysqli->connect_error) {
    die ("Error en la conexión". $mysqli->connect_error);
}

#printf("Se ha conectado correctamente a la BD", $mysqli->server_info);

?>