<?php
require ("class/class.php");

$obj_fun= new functions();

@session_start();
$usu =$_SESSION['ced_pro'];

date_default_timezone_set("America/Bogota");
$hor=date('H:i', time());
$fec=date('Y-m-d', time());
$obj_fun= new functions();

$cod_est=$_POST['cod_est'];
$gru=$_POST['gru'];
$cod_act=$_POST['cod_act'];

$res="";
$agr_niv="";
$cod_are="";

$obj_bd1 = new data ();
$obj_bd1->bd_base_gen();
$obj_bd1->bd_consultar("SELECT * FROM m65t WHERE (cod_act='$cod_act') and (cod_est='$cod_est') and (cod_ins='{$_SESSION['ie']}')","No");
if ($obj_bd1->numregistros > 0){
	$condicion="(cod_act='$cod_act') and (cod_est='$cod_est') and (cod_ins='{$_SESSION['ie']}')";
	$obj_bd1->bd_eliminar_cond("m65t".$per,$condicion,"No");
}else{	
	$obj_bd1->bd_consultar("SELECT * FROM m65t WHERE (cod_est='$cod_est') and (cod_ins='{$_SESSION['ie']}')","No");
	if ($obj_bd1->numregistros == 0){		
		$campos = "cod_act, cod_est, usu, fec_cre, hor_cre, cod_ins";
		$valores = "'$cod_act', '$cod_est', '$usu', '$fec', '$hor', '{$_SESSION['ie']}'";
		$obj_bd1->bd_insertar("m65t",$campos,$valores,"No");		
	}else{
		$registro = $obj_bd1->bd_extraer();
		$cod_act = $registro['cod_act'];
		$obj_bd1->bd_consultar("SELECT * FROM m63t WHERE (cod='$cod_act') and (cod_ins='{$_SESSION['ie']}')","No");
		if ($obj_bd1->numregistros > 0){
			$registro1 = $obj_bd1->bd_extraer();
			$res=$registro1['des'];
		}
	}
}
$obj_bd1->bd_desconectar();

$Informacion=array("res"=>$res);
echo json_encode($Informacion);
?>