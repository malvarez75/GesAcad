<?php
require ("class/class.php");

@session_start();
$nom_usu=$_SESSION['nom_usu'];

date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());
$hor=date('H:i', time());

$response = array();
$msg_error = 0;

$data = json_decode(file_get_contents("php://input"), true);

$carpeta = $data["carpeta"];
$nombre_carpeta = $data["nombre_carpeta"];
$archivo = $data["archivo"];
$descargar = $data["descargar"];
$denegados = $data["permisos_denegados"];

$obj_bd = new data();

$condicion = "nom='$archivo' and ubi='$carpeta'";
$obj_bd->bd_eliminar_cond('m60t',$condicion,"no");

$carpeta = addslashes($data["carpeta"]);

foreach ($denegados as $key => $denegado) {
	$tipo = $denegado['tipo'];
	$cargo = $denegado['cargo'];

	$campos = "nom, ubi, car, des, usu, fec_cre, hor_cre";
	$valores = "'$archivo', '$carpeta', '$cargo', '$descargar', '$nom_usu', '$fec', '$hor'";
	
	$obj_bd->bd_insertar('m60t',$campos,$valores,"no");

	$msg_error = 1;
}

$response['msg_error'] = $msg_error;

echo json_encode($response);
?>