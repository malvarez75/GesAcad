<?php
session_start();
ini_set('zlib.output_compression', 'Off');

require "class/class.php";

/* 1️⃣ Validar sesión */
if (!isset($_SESSION['nom_usu'])) {
    http_response_code(403);
    exit('Acceso denegado');
}

/* 2️⃣ Validar parámetros */
if (empty($_GET['id']) || empty($_GET['na']) || !is_numeric($_GET['id'])) {
    http_response_code(400);
    exit('Parámetros inválidos');
}

$id = intval($_GET['id']);
$nom_arc = basename($_GET['na']); // evita ../

/* 3️⃣ Consultar datos */
$obj_bd1 = new data();
$obj_bd1->bd_consultar("SELECT cod_asi, fec, gru FROM v27t WHERE id='$id'");

if ($obj_bd1->numregistros == 0) {
    http_response_code(404);
    exit('Registro no encontrado');
}

$registro1 = $obj_bd1->bd_extraer();
$asi = $registro1['cod_asi'];
$fec = $registro1['fec'];
$gru = $registro1['gru'];

/* 4️⃣ Construir ruta */
$ruta = __DIR__ . '/uploads/' . $_SESSION['ie'] . '/calendario/'.$gru.'/' . $fec . '/' . $asi . '/' . $nom_arc;

if (!file_exists($ruta) || !is_file($ruta)) {
    http_response_code(404);
    exit('Archivo no encontrado');
}

/* 5️⃣ Limpiar buffers */
while (ob_get_level()) {
    ob_end_clean();
}

/* 6️⃣ Headers de descarga forzada */
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $nom_arc . '"');
header('Content-Transfer-Encoding: binary');
header('Content-Length: ' . filesize($ruta));
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: public');
header('Expires: 0');

/* 7️⃣ Enviar archivo */
readfile($ruta);
exit;

?>