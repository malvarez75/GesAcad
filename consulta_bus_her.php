<?php
$ape = "";
$cod = "";

require ("class/class.php");

$ape = $_POST['ape'];
$cod = $_POST['cod'];

$obj_fun= new functions();


$Informacion="";
$obj_bd = new data();

date_default_timezone_set("America/Bogota");

$hor=date('H:i', time());
$fec=date('Y-m-d', time());

$obj_bd->bd_consultar("SELECT cod_est, ape_est, nom_est, gru from m10t where ape_est='$ape' and cod_est!='$cod' order by gru");
if ($obj_bd->numregistros > 0)
{
	$Informacion=array();
	$i=0;
	while($i<$obj_bd->numregistros){
		$registro = $obj_bd->bd_extraer();
		array_push($Informacion, $registro);			
		$i++;
	}
}else{
	@session_start();
	$nueva_base=$obj_bd->bdatos_pacad.($_SESSION['ano_lec']-1).$_SESSION['ie'];
	$obj_bd->bd_base_sola($nueva_base);
	$obj_bd->bd_consultar("SELECT cod_est, ape_est, nom_est, gru from m10t where ape_est='$ape' and cod_est!='$cod' order by gru");
	if ($obj_bd->numregistros > 0)
	{
		$Informacion=array();
		$i=0;
		while($i<$obj_bd->numregistros){
			$registro = $obj_bd->bd_extraer();
			array_push($Informacion, $registro);			
			$i++;
		}
	}
}
echo json_encode($Informacion);
?>