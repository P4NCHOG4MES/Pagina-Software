<?php require 'ui.php';
if(isset($_GET['invitado'])){$_SESSION['cine_user']='Invitado';header('Location: index.php');exit;}
arriba('Entrar'); $m=['1'=>'Usuario o contraseña incorrectos.','2'=>'Completa todos los campos.','3'=>'Ese usuario o correo ya existe.'][$_GET['error']??'']??''; ?>
<div class="caja angosta"><h1>Iniciar sesión</h1><p role="alert"><?= e($m) ?></p><form action="login_usuario.php" method="post"><input name="nombre_usuario" placeholder="Usuario" required><input type="password" name="contrasena" placeholder="Contraseña" required><button class="btn">Entrar</button></form><p><a href="login.php?invitado=1">Entrar como invitado</a> | <a href="inicioadmin.php">Modo administrador</a></p>
<details><summary>Crear cuenta</summary><form action="registro_usuario.php" method="post"><input name="nombre_completo" placeholder="Nombre completo" required><input type="email" name="correo" placeholder="Correo" required><input name="nombre_usuario" placeholder="Usuario" required><input type="password" name="contrasena" placeholder="Contraseña" required><button class="btn">Registrarme</button></form></details></div>
<?php abajo();
