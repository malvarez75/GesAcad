<?php
@session_start();
$ced_mae=$_SESSION['ced_pro'];
$coo=$_SESSION['coo'];
$tip=$_SESSION['tip'];
$sec=$_SESSION['sec'];

date_default_timezone_set("America/Bogota");
$hor_cre=date('h:i', time());
$fec_cre=date('Y-m-d', time());

$var_cp=explode(";",$_POST['cp']);

$cod_asi=$var_cp[0];
$gru=$var_cp[1];
$fec=date("Y-m-d",strtotime($var_cp[2]));

require ("class/class.php");
$obj_fun= new functions();

$cre_act=$var_cp;

$obj_bd = new data();
$obj_bd->bd_consultar("SELECT * from m05t where (cod='$cod_asi')");
if($obj_bd->numregistros>0){
	$registro = $obj_bd->bd_extraer();
	if($registro['agr_niv']=='1'){
		$obj_bd1 = new data();
		$obj_bd1->bd_consultar("SELECT * from v27t where (gru='$gru') and (fec='$fec') and (cod_are='{$registro['cod_are']}')");
		if($obj_bd1->numregistros>0){
			$cre_act="1";
		}
	}
}
$Informacion=array("cre_act"=>$cre_act);
echo json_encode($Informacion);
?>