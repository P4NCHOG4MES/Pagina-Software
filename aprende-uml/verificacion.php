<?php
ob_start();
session_start();

if (!isset($_SESSION['uml_admin'])) {
    header("Location: login.php");
    exit();
}

// Solo se aceptan portadas y PDF
if($_SERVER['REQUEST_METHOD']==='POST' && !$_POST && !$_FILES && !empty($_SERVER['CONTENT_LENGTH'])) exit('El archivo es demasiado grande para el servidor.');
foreach($_FILES as $k=>$a){ if($a['error']!==UPLOAD_ERR_OK && $a['error']!==UPLOAD_ERR_NO_FILE) exit('No se pudo subir el archivo. Puede que sea demasiado grande para el servidor.'); if($a['name']!=='' && !preg_match($k==='txtPDF'?'/\.pdf$/i':'/\.(jpe?g|png|webp|gif)$/i',$a['name'])) exit('Tipo de archivo no permitido.'); }
