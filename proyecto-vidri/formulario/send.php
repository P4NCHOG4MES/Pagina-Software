<?php
require_once dirname(__DIR__, 2) . '/dsw_config.php'; 
    include("conexion.php");

    if(isset($_POST['send'])){

        if(
            strlen($_POST['nombre']) >= 1 &&
            strlen($_POST['apellido']) >= 1 &&
            strlen($_POST['nombreproducto']) >=  1 &&
            strlen($_POST['numerotarjeta']) >=  1 &&
            strlen($_POST['caduca']) >=  1 &&
            strlen($_POST['cvv']) >=  1 &&
            strlen($_POST['codigopostal']) >=  1 &&
            strlen($_POST['Direccion']) >= 1 
        ) {
            $nombre = trim($_POST['nombre']);
            $apellido = trim($_POST['apellido']);
            $nombreproducto = trim($_POST['nombreproducto']);
            $numerotarjeta = trim($_POST['numerotarjeta']);
            $caduca = trim($_POST['caduca']);
            $cvv = trim($_POST['cvv']);
            $codigopostal = trim($_POST['codigopostal']);
            $Direccion = trim($_POST['Direccion']);
            

            $consulta = "INSERT INTO vidri_usuario(Nombre, Apellido, Nombre_Del_Producto, Numero_de_tarjeta, Caduca,CVV, Codigo_postal,Direccion)
                         VALUES('$nombre', '$apellido','$nombreproducto','$numerotarjeta','$caduca','$cvv','$codigopostal','$Direccion')";

            $resultado = dsw_mysqli_query($conex,$consulta);
            if($resultado){
                ?>
                  <h3 class="success">Tu registro se ha completado</h3>
                <?php
            }
        }
    }

?>