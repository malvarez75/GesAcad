<?php
@session_start();
$ced_mae=$_SESSION['ced_pro'];
$coo=$_SESSION['coo'];
$tip=$_SESSION['tip'];
$sec=$_SESSION['sec'];
$rec=$_SESSION['rec'];

date_default_timezone_set("America/Bogota");
$hor_cre=date('h:i', time());
$fec_cre=date('Y-m-d', time());

$var_cp=explode(";",$_POST['cp']);

$desde=$var_cp[0];
$hacia=$var_cp[1];

$var_desde=explode("_",$desde);
$var_hacia=explode("_",$hacia);

$gru_des=$var_desde[0];
$dia_des=$var_desde[1];
$hora_des=$var_desde[2];

$gru_hac=$var_hacia[0];
$dia_hac=$var_hacia[1];
$hora_hac=$var_hacia[2];

require ("class/class.php");
$obj_fun= new functions();

$cre_act="";

$obj_bd = new data();
if(($dia_hac!=0)&&($hora_hac!=0)){
	$obj_bd->bd_consultar("SELECT cod_est from v34t where (gru='$gru') and (col='$dia_hac') and (fil='$hora_hac') LIMIT 1");
	if ($obj_bd->numregistros == 0){
		$condicion="(gru='$gru_des') and (col='$dia_des') and (fil='$hora_des')";
		$valores="col = '$dia_hac', fil = '$hora_hac'";
		$obj_bd->bd_modificar_cond('v34t',$valores,$condicion);
		$cre_act="2";
	}else{
		$cre_act="3";
	}
}

$Informacion=array("cre_act"=>$cre_act);
echo json_encode($Informacion);
?>