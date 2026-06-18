<?php
$fec_act = "";

require ("class/class.php");

$obj_fun= new functions();

$obj_bd = new data();
$obj_bd->bd_consultar("SELECT fec_act from v05t where id='{$_POST['opcion']}'");
if ($obj_bd->numregistros > 0)
{
	$registro = $obj_bd->bd_extraer();
	$fec_act = $registro['fec_act'];	
}
$Informacion=array("fec_act"=>$fec_act);
echo json_encode($Informacion);
?>