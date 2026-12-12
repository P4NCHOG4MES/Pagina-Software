<?php


if(!empty($_POST["btningresar"])) {

  if (!empty($_POST["usuario"]) and !empty($_POST["password"])) {
    $usuario=$_POST["usuario"];
    $password=$_POST["password"];
    
  
    header("location: ../bienvenida.php");
    

  } else {

    echo "Campos vacios";

  }

}

?>