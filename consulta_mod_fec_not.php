<?php
@session_start();
$ced=$_SESSION['ced_pro'];

date_default_timezone_set("America/Bogota");
$ano=date('Y', time());

$var_cp=explode(";",$_POST['cp']);

$id_not=$var_cp[0];
$nue_fec=$var_cp[1];
$per=$var_cp[2];

$cre_act="";
switch ($per) {
	case '1':
		$ini_ano=date("Y-m-d",strtotime($ano."-01-01"));
		if(($nue_fec>=$ini_ano)&&($nue_fec<=$_SESSION['fin_1'])){
			$cre_act="1";
		}else{
			$cre_act="2";
		}
		break;
	case '2':
		if(($nue_fec>$_SESSION['fin_1'])&&($nue_fec<=$_SESSION['fin_2'])){
			$cre_act="1";
		}else{
			$cre_act="2";
		}
		break;
	case '3':
		if(($nue_fec>$_SESSION['fin_2'])&&($nue_fec<=$_SESSION['fin_3'])){
			$cre_act="1";
		}else{
			$cre_act="2";
		}
		break;
	case '4':
		$fin_ano=date("Y-m-d",strtotime($ano."-31-12"));
		if(($nue_fec>$_SESSION['fin_3'])&&($nue_fec<=$fin_ano)){
			$cre_act="1";
		}else{
			$cre_act="2";
		}
		break;
}

if($cre_act=="1"){
	require ("class/class.php");
	$obj_fun= new functions();


	$obj_bd = new data();

	$condicion 	= "id='".$id_not."'";
	$valores	= "fec_act='$nue_fec'";
	$obj_bd->bd_modificar_cond("v05t",$valores,$condicion);

}
$Informacion=array("cre_act"=>$cre_act);
echo json_encode($Informacion);
?>