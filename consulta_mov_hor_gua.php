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
$obj_bd1 = new data();

$obj_bd->bd_consultar("SELECT cod_are, ced_mae from v33t where (gru='$gru_hac') and (dia='$dia_hac') and (hor='$hora_hac') LIMIT 1");
if ($obj_bd->numregistros == 0){
	$mat_gru=explode("-",$gru_hac);
	$nivel=$mat_gru[0];
	$val_niv=0;

	$obj_bd2 = new data();
	$obj_bd2->bd_base_gen();
	$obj_bd2->bd_consultar("SELECT val from m27t where (niv='$nivel')");
	if ($obj_bd2->numregistros > 0){
		$registro2 = $obj_bd2->bd_extraer();
		$val_niv=$registro2['val'];
	}
	if($val_niv<=5){
		$obj_bd->bd_consultar("SELECT cod_are, ced_mae from v33t where (ced_mae='$ced_mae') and (val_niv<='5') and (dia='$dia_hac') and (hor='$hora_hac') LIMIT 1");
	}else{
		$obj_bd->bd_consultar("SELECT cod_are, ced_mae from v33t where (ced_mae='$ced_mae') and ((val_niv>'5') and (val_niv<='11')) and (dia='$dia_hac') and (hor='$hora_hac') LIMIT 1");
	}
	
	if ($obj_bd->numregistros == 0){
		$condicion="(gru='$gru_des') and (dia='$dia_des') and (hor='$hora_des') and (ced_mae='$ced_mae')";
		$valores="dia = '$dia_hac', hor = '$hora_hac'";
		$obj_bd->bd_modificar_cond('v33t',$valores,$condicion);
		$cre_act="2";
	}else{
		$cre_act="3";
	}
}

$Informacion=array("cre_act"=>$cre_act);
echo json_encode($Informacion);
?>