<?php
require_once dirname(__DIR__, 1) . '/dsw_config.php';
$Nombre = $_POST["nombre"];
$Correo = $_POST["correo"];
$Telefono = $_POST["telefono"];
$Mensaje = $_POST["mensaje"];

$body = "Nombre: " . $nombre . "<br>Correo: " . $correo . "<br>Telefono: " . $telefono .  "<br>Mensaje: " . $mensaje;

use PHPMAILER\PHPMAILER\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

$mail = new PHPMailer(true);
try {
    //Server settings
    $mail->SMTPDebug = 0;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = DSW_SMTP_USER;                     //SMTP username
    $mail->Password   = DSW_SMTP_PASS;                               //SMTP password
    $mail->SMTPSecure = 'tls';            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS

    //Recipients
    $mail->setFrom('patriciacampo817@gmail.com', 'Pathy');
    $mail->addAddress('stevenhoklin15@gmail.com');     //Add a recipient

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Opinion sobre el restaurante';
    $mail->Body    = 'Todo esta exelente sigan asi Don Beto!';

    $mail->send();
    echo '<script>
        alert("El mensaje se envío correctamente");
        window.history.go(-1);
        <script>';
    
} catch (Exception $e) {
    echo 'Hubo un error al enviar el mensaje: ', $mail->ErrorInfo;
}