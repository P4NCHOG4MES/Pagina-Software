<?php require 'ui.php';
$d=array_map(fn($k)=>trim($_POST[$k]??''),['nombre_completo','correo','nombre_usuario','contrasena']);
if(in_array('',$d,true)){header('Location: login.php?error=2');exit;}
if(q('SELECT COUNT(*) FROM cinepolis_usuarios WHERE correo=? OR nombre_usuario=?',[$d[1],$d[2]])->fetchColumn()){header('Location: login.php?error=3');exit;}
q('INSERT INTO cinepolis_usuarios (nombre_completo,correo,nombre_usuario,contrasena) VALUES (?,?,?,?)',$d);
$_SESSION['cine_user']=$d[2];header('Location: index.php');
