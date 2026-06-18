<?php
error_reporting(E_ALL); // Error/Exception engine, always use E_ALL
ini_set('ignore_repeated_errors', TRUE); // always use TRUE
ini_set('display_errors', FALSE); // Error/Exception display, use FALSE only in production environment or real server. Use TRUE in development environment
ini_set('log_errors', TRUE); // Error/Exception file logging engine.
date_default_timezone_set("America/Bogota");
ini_set("error_log", "php-error_qr.log");
error_log( "Inicio de Aplicación" );

require __DIR__ . '/vendor/autoload.php';
require 'config.php';

use PHPMailer\PHPMailer\PHPMailer;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

// Datos del empleado
$email = 'newwarems@gmail.com';
$nombre = 'Invitado PortalAcadémico';

// Generar token único
$token = base64_encode($email . '|' . time());
$url = APP_DOMAIN . "/verificar.php?token=" . urlencode($token);

// Generar QR como base64
$qr = Builder::create()
    ->writer(new PngWriter())
    ->data($url)
    ->size(250)
    ->margin(10)
    ->build();

$qrBase64 = base64_encode($qr->getString());

// Preparar mensaje
$body = "
<!DOCTYPE html>
<html lang='es'>
<head>
<meta charset='UTF-8'>
<title>QR para el evento</title>
</head>
<body>
    <p>Hola <strong>$nombre</strong>,</p>
    <p>Este es tu código QR para el evento. Escanéalo al llegar:</p>
    <p>$url</p>
    <p><small>Este código es único y válido solo para personal autorizado.</small></p>
</body>
</html>";

// Enviar con PHPMailer
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = SMTP_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USER;
    $mail->Password = SMTP_PASS;
    $mail->SMTPSecure = 'ssl';
    $mail->Port = SMTP_PORT;


    $mail->setFrom(SMTP_USER, SMTP_FROM_NAME);
    $mail->addAddress($email, $nombre);

    $mail->isHTML(true);
    $mail->CharSet = 'UTF-8';
    $mail->Encoding = 'base64';

    $mail->Subject = 'Tu QR de acceso al evento';
    $mail->AddStringEmbeddedImage($qr->getString(), 'qr_cid', 'qr.png', 'base64', 'image/png');
    $mail->Body = $body;

    $mail->send();
    echo "✅ Correo enviado correctamente.";
} catch (Exception $e) {
    echo "❌ Error al enviar: " . $mail->ErrorInfo;
}
?>