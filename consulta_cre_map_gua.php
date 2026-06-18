<?php
@session_start();
$ced=$_SESSION['ced_pro'];
$coo=$_SESSION['coo'];
$tip=$_SESSION['tip'];
$sec=$_SESSION['sec'];
$rec=$_SESSION['rec'];

date_default_timezone_set("America/Bogota");
$hor_cre=date('h:i', time());
$fec_cre=date('Y-m-d', time());

$var_cp=explode(";",$_POST['cp']);

$gru=$var_cp[0];
$col=$var_cp[1];
$fil=$var_cp[2];
$cod_est=$var_cp[3];
$nivel=$var_cp[4];

require ("class/class.php");
$obj_fun= new functions();

$cre_act="";
$num_reg="";

if(($col!=0)&&($fil!=0)){
	$obj_bd = new data();
	$obj_bd1 = new data();

	$mat_gru=explode("-",$gru);
	$nivel=$mat_gru[0];
	$val_niv=0;

	$obj_bd2 = new data();
	$obj_bd2->bd_base_gen();
	$obj_bd2->bd_consultar("SELECT val from m27t where (niv='$nivel')");
	if ($obj_bd2->numregistros > 0){
		$registro2 = $obj_bd2->bd_extraer();
		$val_niv=$registro2['val'];
	}
	$obj_bd->bd_consultar("SELECT cod_est from v34t where (gru='$gru') and (cod_est='$cod_est')");
	if ($obj_bd->numregistros == 0){		
		$campos 	= "gru, val_niv, col, fil, cod_est, ced_mae"; 
		$valores	= "'$gru', '$val_niv', '$col', '$fil', '$cod_est', '$ced'"; 
		$obj_bd1->bd_insertar("v34t",$campos,$valores);
		$cre_act="2";
	}else{
		$cre_act="3";
	}
}

$Informacion=array("cre_act"=>$cre_act);
echo json_encode($Informacion);
?>