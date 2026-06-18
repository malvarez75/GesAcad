<?php
@session_start();

$var_cp=explode(";",$_POST['cp']);

$fec=date("Y-m-d",strtotime($var_cp[0]));

require ("class/class.php");

$obj_fun= new functions();
$valor=1;
$cre_act="1";

$obj_bd = new data();
if($_SESSION['rec']=='1'){
	$reg_asi="0;Rectoría;";
	$mat_asi.=$reg_asi."~";
}else{
	if(($_SESSION['coo']=='1')||($_SESSION['tip']=='1')){
		$reg_asi="0;Coordinación;";
		$mat_asi.=$reg_asi."~";
	}
}
$reg_asi="1;Personal;";
$mat_asi.=$reg_asi."~";

$Informacion=array("cre_act"=>$cre_act,"mat_asi"=>$mat_asi);
echo json_encode($Informacion);
?>