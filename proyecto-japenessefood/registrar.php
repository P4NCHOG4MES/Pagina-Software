<?php
require_once __DIR__ . '/../dsw_config.php';

include("con_db.php");



if (isset($_POST['enviar'])){
    if (strlen($_POST['orden1']) >= 1 && strlen($_POST['direccion']) >= 1) {
        $orden1 = trim($_POST['orden1']);
        $direccion = trim($_POST['direccion']);
        $consulta = "INSERT INTO japenessefood_pedidos(orden1, direccion) VALUES ('$orden1','$direccion')";
        $resultado = dsw_mysqli_query($conexion,$consulta);
        if ($resultado) {
            ?>
            <h3 class="ok">Tu orden ha sido enviada correctamente</h3>
            <?php
        }else{
            ?>
            <h3 class="bad">a ocurrido un error</h3>
            <?php
        }
    }
}

?>