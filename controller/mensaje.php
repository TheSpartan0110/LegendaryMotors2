<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Validación y sanitización de entradas
$nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING);
$telefono = filter_input(INPUT_POST, 'cel', FILTER_SANITIZE_STRING);
$correo = filter_input(INPUT_POST, 'correo', FILTER_SANITIZE_EMAIL);
$mensaje = filter_input(INPUT_POST, 'mensaje', FILTER_SANITIZE_STRING);

$body = "Nombre: " . $nombre . "<br>Telefono: " . $telefono . "<br>Correo : " . $correo . "<br>Mensaje : " . $mensaje;

require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';

$mail = new PHPMailer(true);

try {
    $mail->SMTPOptions = [
        'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
            'allow_self_signed' => false
        ]
    ];
    $mail->SMTPDebug = 0;
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'cristianc0110@outlook.com'; // Coloca aquí tu correo
    $mail->Password = 'c01102001'; // Coloca aquí tu contraseña
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('cristianc0110@outlook.com', 'Cristian'); // Cambia aquí tu correo y nombre
    $mail->addAddress('equipodecristian@yopmail.com'); // Coloca aquí el correo del destinatario

    $mail->isHTML(true);
    $mail->Subject = 'Asunto del correo';
    $mail->Body = $body;

    $mail->send();
    echo '<script>
    alert("El mensaje se envió correctamente");
    window.history.go(-1);
    </script>';
} catch (Exception $e) {
    echo "Error en el envío: {$mail->ErrorInfo}";
}
