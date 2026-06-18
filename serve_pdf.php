<?php
// serve-pdf.php
@session_start();

$archivo = $_GET['file'];
$rutaSegura = $_SERVER['DOCUMENT_ROOT'].'/'.$_GET['directory'].'/'; // Ruta protegida
$archivoReal = $rutaSegura . basename($archivo); // Previene path traversal

// Validar permisos (ejemplo: usuario logueado)
if (!isset($_SESSION['nom_usu']) || !file_exists($archivoReal)) {
    die("Acceso denegado o archivo no existe ".$archivoReal);
}

// Forzar tipo MIME correcto y deshabilitar caché
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . basename($archivoReal) . '"');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

ob_clean();
flush();
readfile($archivoReal);
exit;
?>