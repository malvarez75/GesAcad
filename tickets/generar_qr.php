<?php

require 'vendor/autoload.php';

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;
use Endroid\QrCode\Label\Font\NotoSans;
use Endroid\QrCode\Label\Alignment\LabelAlignmentCenter;
use Endroid\QrCode\Label\Label;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $texto = $_POST['texto'] ?? '';

    if (!empty($texto)) {
        // Crear el código QR
        $qrCode = QrCode::create($texto);

        // Guardar el código QR como imagen PNG
        $writer = new PngWriter();
        $result = $writer->write($qrCode);

        header('Content-Type: '.$result->getMimeType());

        echo $result->getString();

        
        //echo '<img src="codigo_qr.png" alt="Código QR">';
    } else {
        echo '<p>Error: El campo de texto no puede estar vacío.</p>';
    }
} else {
    echo '<p>Error: Método de solicitud no válido.</p>';
}

?>