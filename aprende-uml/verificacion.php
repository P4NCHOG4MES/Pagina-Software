<?php
session_start();

if (!isset($_SESSION['uml_admin'])) {
    header("Location: login.php");
    exit();
}

// Solo se aceptan portadas y PDF
foreach($_FILES as $k=>$a){ if($a['name']!=='' && !preg_match($k==='txtPDF'?'/\.pdf$/i':'/\.(jpe?g|png|webp|gif)$/i',$a['name'])) exit('Tipo de archivo no permitido.'); }
