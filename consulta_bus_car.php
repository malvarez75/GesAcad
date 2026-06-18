<?php
require ("class/class.php");

@session_start();
$nom_usu=$_SESSION['nom_usu'];

date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());
$hor=date('H:i', time());

$carpeta = $_POST['carpeta'];
$archivo  = $_POST['archivo'];

$response = array();
$msg_error = 0;
$ext='-';

$obj_bd = new data();
$obj_bd->bd_base_gen();

$obj_bd1 = new data();

$obj_bd->bd_consultar("select * from c05t where adm='' order by cla, des", "no");
if($obj_bd->numregistros>0){
	$i=0;
	$descarga = "";
	while ($i<$obj_bd->numregistros) {
		$registro = $obj_bd->bd_extraer();
		$cla = $registro['cla'];
		$des = $registro['des'];
		$tip = $registro['tip'];
		$car = $registro['car'];
		$checked = "";

		$obj_bd1->bd_consultar("select * from m60t where (nom='$archivo') and (ubi='".addslashes($carpeta)."') and (car='$car')", "no");
		if($obj_bd1->numregistros>0){
			$registro1 = $obj_bd1->bd_extraer();
			$descarga = $registro1['des'];
			$checked = "checked";
		}

		$response[]=array('cla' => $cla,'des' => $des,'tip' => $tip,'car' => $car,'checked' => $checked,'descarga' => $descarga);

		$i++;
	}	
}
echo json_encode($response);
?>