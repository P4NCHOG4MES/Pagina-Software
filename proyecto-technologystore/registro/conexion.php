<?php
require_once dirname(__DIR__, 2) . '/dsw_config.php';

include("db.php");

if (isset($_POST['register'])){
    if (strlen($_POST['nombres']) >= 1&& strlen($_POST['apellidos']) >= 1&& 
    strlen($_POST['email']) >=1&& strlen($_POST['contraseña']) >= 1 ) {
        $nombres = trim($_POST['nombres']);
        $apellidos = trim($_POST['apellidos']);
        $email= trim($_POST['email']);
        $contraseña = trim($_POST['contraseña']);
        $fechareg = date("d/m/y");
        $consulta = "INSERT INTO technologystore_registrarse(nombres, apellidos, correo, contraseña, fecha_reg) 
        VALUES ('$nombres','$apellidos','$email','$contraseña','$fechareg')";
        $resultado = dsw_mysqli_query($conex,$consulta);
        if ($resultado) {
            ?>
            <br>
            <h3 class="ok">!Te has registrado correctamente¡</h3>
            <?php
        } else {
            ?>
            <br>
            <h3 class="bad">!Ups, ha ocurrido un error¡</h3>
            <?php
        }
    } else{
        ?>
        <br>
        <h3 class="bad">!Por favor complete los campos¡</h3>
        <?php
    }
}