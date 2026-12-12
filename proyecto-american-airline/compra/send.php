<?php
require_once dirname(__DIR__, 2) . '/dsw_config.php'; 
    include("conexion.php");

    if(isset($_POST['send'])){

        if(
            strlen($_POST['name']) >= 1 &&
            strlen($_POST['password']) >= 1 &&
            strlen($_POST['email']) >=  1 &&
            strlen($_POST['clase']) >=  1 &&
            strlen($_POST['personas']) >=  1 &&
            strlen($_POST['precio']) >=  1 &&
            strlen($_POST['phone']) >= 1
        ) {
            $name = trim($_POST['name']);
            $password = trim($_POST['password']);
            $email = trim($_POST['email']);
            $clase = trim($_POST['clase']);
            $precio = trim($_POST['precio']);
            $phone = trim($_POST['phone']);
            $personas = trim($_POST['personas']);

           
            $fecha = date("d/m/y");
            $why = date("d/m/y");
            

            $consulta = "INSERT INTO american_airline_datos(nombre, destino, email, telefono, fecha,why, clase,precio,personas)
                         VALUES('$name', '$password','$email','$phone','$fecha','$why','$clase','$precio','$personas')";

            $resultado = dsw_mysqli_query($conex,$consulta);
            if($resultado){
                ?>
                  <h3 class="success">Tu registro se a completado</h3>
                <?php
            }
        }
    }

?>