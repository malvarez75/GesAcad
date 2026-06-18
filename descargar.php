<?php
// Validar parámetros
if (!isset($_GET['carpeta'], $_GET['archivo'])) {
    http_response_code(400);
    exit('Faltan parámetros');
}

$carpeta = $_GET['carpeta'];
$archivo = $_GET['archivo'];

// Validar que no haya intentos de path traversal
if (strpos($carpeta, '..') !== false || strpos($archivo, '..') !== false) {
    http_response_code(403);
    exit('Acceso denegado');
}

// Construir ruta segura
$ruta = __DIR__ . '/' . $carpeta . '/' . $archivo;

if (!file_exists($ruta)) {
    http_response_code(404);
    exit('Archivo no encontrado');
}

// Forzar descarga
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($archivo) . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($ruta));
readfile($ruta);
exit;
?>