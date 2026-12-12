<?php
require_once __DIR__ . '/../dsw_config.php';


  $conexion = dsw_mysqli_connect(DSW_DB_HOST, DSW_DB_USER, DSW_DB_PASS, DSW_DB_NAME);
  /*/
  if($conexion){
    echo 'Conectado exitosamente a la bases de datos';
  }else{
    echo 'No se ha podido conectar a la base de datos';
  }
 */

?>