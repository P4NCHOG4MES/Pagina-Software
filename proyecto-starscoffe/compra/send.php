<?php
require_once dirname(__DIR__, 2) . '/dsw_config.php'; 
    include("conexion.php");

    if(isset($_POST['send'])){

        if(
            strlen($_POST['name']) >= 1 &&
            strlen($_POST['reserva']) >=  1 &&
            strlen($_POST['email']) >= 1 

        ){
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $reserva = trim($_POST['reserva']);

            $fecha = date("d/m/y");
            

            $consulta = "INSERT INTO starscoffe_datos(nombre, email, reserva,fecha)
                         VALUES('$name', '$reserva','$email','$fecha')";

            $resultado = dsw_mysqli_query($conex,$consulta);
            if($resultado){
                ?>
                  <h3 class="success">Tu registro se a completado</h3>
                <?php
            }
        }
    }

?>