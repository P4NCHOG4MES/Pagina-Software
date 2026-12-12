<?php
require_once __DIR__ . '/../dsw_config.php';

function conn() {
    return dsw_mysqli_connect(DSW_DB_HOST, DSW_DB_USER, DSW_DB_PASS, DSW_DB_NAME);
}
function campo($k) {
    return (isset($_POST[$k]) && is_string($_POST[$k])) ? trim($_POST[$k]) : '';
}
function esc($c, $v) {
    return ($c instanceof mysqli) ? $c->real_escape_string($v) : addslashes($v);
}

// Entrar directo a registro.php (sin enviar el formulario) lleva al formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: formulario.php');
    exit;
}

$Nombres            = campo('Nombres');
$Apellidos          = campo('Apellidos');
$Correo_electronico = campo('Correo_electronico');
$Telefono           = campo('Telefono');
$Residencia         = campo('Residencia');
$Pedido             = campo('Pedido');

$ok = false;
if ($Nombres === '' || $Apellidos === '' || $Residencia === '' || $Pedido === '') {
    $titulo = 'Faltan datos';
    $texto  = 'Completa todos los campos para registrar tu envío.';
} elseif (!filter_var($Correo_electronico, FILTER_VALIDATE_EMAIL)) {
    $titulo = 'Correo no válido';
    $texto  = 'Escribe un correo electrónico válido.';
} elseif (!preg_match('/^[0-9+\- ]{6,20}$/', $Telefono)) {
    $titulo = 'Teléfono no válido';
    $texto  = 'Escribe solo números en el teléfono.';
} else {
    try {
        $c = conn();
        $sql = "INSERT INTO `zonadigital_registro`(`Nombres`, `Apellidos`, `Correo_electronico`, `Telefono`, `Residencia`, `Pedido`) VALUES ('"
             . esc($c, $Nombres) . "','" . esc($c, $Apellidos) . "','" . esc($c, $Correo_electronico) . "','"
             . esc($c, $Telefono) . "','" . esc($c, $Residencia) . "','" . esc($c, $Pedido) . "')";
        $ok = (bool) dsw_mysqli_query($c, $sql);
    } catch (Throwable $e) {
        error_log('zonadigital registro: ' . $e->getMessage());
        $ok = false;
    }
    $titulo = $ok ? '¡Envío registrado!' : 'No se pudo guardar';
    $texto  = $ok ? 'Gracias ' . htmlspecialchars($Nombres, ENT_QUOTES, 'UTF-8') . ', recibimos los datos de tu pedido.'
                  : 'Hubo un problema al guardar tus datos. Inténtalo de nuevo en unos minutos.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registro de envío | Zona Digital</title>
    <link rel="stylesheet" href="css/formu.css">
</head>
<body>
    <div class="form-register" style="max-width:92%;text-align:center">
        <h2><?= $ok ? '✔ ' : '' ?><?= $titulo ?></h2>
        <p style="height:auto;margin:16px 0"><?= $texto ?></p>
        <?php if (!$ok): ?><p style="height:auto"><a style="color:#9fd0ff" href="javascript:history.back()">Volver al formulario</a></p><?php endif; ?>
        <p style="height:auto;margin-top:12px"><a style="color:#9fd0ff" href="index.html">Ir al inicio</a></p>
    </div>
</body>
</html>
