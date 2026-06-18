<?php
require ("class/class.php");

$obj_bd = new data ();
$Informacion=array("notas"=>0);

$sql="SELECT * FROM v10t_".$_POST["cboperiodo"]." WHERE (cod_asi='".$_POST["cod_asi"]."') and (cod_est='".$_POST["cod_est"]."')";

$obj_bd->bd_consultar($sql);
if ($obj_bd->numregistros ==0){
	$Informacion=array("notas"=>0);
}else{
	$Informacion=array("notas"=>1);
}
echo json_encode($Informacion);
?>