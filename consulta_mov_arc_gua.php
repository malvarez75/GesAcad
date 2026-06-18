<?php
header('Content-Type: application/json');

// Validaciones de seguridad básicas
function sanitizePath($path) {
    // Eliminar posibles intentos de directory traversal
    $path = str_replace('../', '', $path);
    $path = str_replace('..\\', '', $path);
    return $path;
}

$var_cp = explode(";", $_POST['cp']);

@session_start();
$nom_usu=$_SESSION['nom_usu'];

date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d H:i:s', time());

// Obtener datos del POST
$carpeta_origen = sanitizePath($var_cp[0] ?? '');
$carpeta_destino = sanitizePath($var_cp[1] ?? '');
$archivo = sanitizePath($var_cp[2] ?? '');

// Validar que todos los datos estén presentes
if (empty($archivo) || empty($carpeta_origen) || empty($carpeta_destino)) {
    echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
    exit;
}

// Construir rutas completas
$ruta_origen = $carpeta_origen . '/' . $archivo;
$ruta_destino = $carpeta_destino . '/' . $archivo;

// Verificar si el archivo de origen existe
if (!file_exists($ruta_origen)) {
    echo json_encode(['success' => false, 'message' => 'El archivo no existe en la ubicación original']);
    exit;
}

// Crear directorio destino si no existe
if (!file_exists($carpeta_destino)) {
    if (!mkdir($carpeta_destino)) {
        echo json_encode(['success' => false, 'message' => 'No se pudo crear el directorio destino']);
        exit;
    }
}

// Mover el archivo
if (rename($ruta_origen, $ruta_destino)) {
    require ("class/class.php");

    $obj_bd = new data();

    $condicion = "nom='$archivo' and ubi='".addslashes($carpeta_origen)."'";
    $valores = "ubi='".addslashes($carpeta_destino)."'";
    $obj_bd->bd_modificar_cond('m60t',$valores,$condicion,"no");

    $log = "[$fec, $nom_usu] archivo:".$archivo." origen:".$ruta_origen.", destino: ".$ruta_destino;
    $log.="\n\n";
    file_put_contents($carpeta_origen.'/log_mover_archivo.log', $log, FILE_APPEND);

    $log = "[$fec, $nom_usu] archivo:".$archivo." origen:".$ruta_origen.", destino: ".$ruta_destino;
    $log.="\n\n";
    file_put_contents($carpeta_destino.'/log_mover_archivo.log', $log, FILE_APPEND);

    echo json_encode(['success' => true, 'message' => 'Archivo movido correctamente']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al mover el archivo']);
}
?>