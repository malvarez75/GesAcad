<?php
require ("class/class.php");

@session_start();
$ced_mae =$_SESSION['ced_pro'];
$cor_pro =$_SESSION['cor_pro'];
$ape_pro = $_SESSION['ape_pro'];
$nom_pro = $_SESSION['nom_pro'];
$par_not_pad = $_SESSION['not_pad'];

date_default_timezone_set("America/Bogota");
$hor_cre=date('H:i', time());
$fec_cre=date('Y-m-d', time());
$obj_fun= new functions();

$var_cp=explode(";",$_POST['campo']);


$obj_bd1 = new data ();

$obj_bd1->bd_consultar("SELECT val_not FROM v30t_".$var_cp[1]." WHERE (cod_asi='{$var_cp[2]}') and (cod_est='{$var_cp[3]}')");
if ($obj_bd1->numregistros > 0){
	$condicion="(cod_asi='{$var_cp[2]}') and (cod_est='{$var_cp[3]}')";
	$valores="rec='{$var_cp[5]}'";
	$obj_bd1->bd_modificar_cond('v30t_'.$var_cp[1],$valores,$condicion);
}


?>