<?php
@session_start();

$var_cp=explode(";",$_POST['cp']);

$gru=$var_cp[0];

require ("class/class.php");

$obj_fun= new functions();
$cre_act="1";
$reg_asi=";Seleccione un estudiante;";
$mat_asi.=$reg_asi."~";

$obj_bd = new data();
$obj_bd1 = new data();
$sql="SELECT cod_est, CONCAT(ape_est,' ',nom_est) as nombre FROM m10t WHERE (mat='1') and (can='') and (gru='$gru') order by ape_est, nom_est";
$obj_bd->bd_consultar($sql);
if ($obj_bd->numregistros > 0){
	$i=0;
	while ($i<$obj_bd->numregistros){
		$registro = $obj_bd->bd_extraer();

		$obj_bd1->bd_consultar("SELECT cod_est from v34t where (cod_est='{$registro[0]}') limit 1");
		if ($obj_bd1->numregistros == 0){
			$reg_asi=$registro[0].";".$registro[1].";";
			$mat_asi.=$reg_asi."~";
		}
		$i++;
	}
}

$Informacion=array("cre_act"=>$cre_act,"mat_asi"=>$mat_asi);
echo json_encode($Informacion);
?>