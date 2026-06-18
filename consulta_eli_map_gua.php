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

$gru=$var_cp[0];
$dia=$var_cp[1];
$hora=$var_cp[2];
$cod_est=$var_cp[3];
$nivel=$var_cp[4];

require ("class/class.php");
$obj_fun= new functions();

$cre_act="";

$obj_bd = new data();
$condicion="(gru='$gru') and (col='$dia') and (fil='$hora')";
$obj_bd->bd_eliminar_cond('v34t',$condicion);
$cre_act="2";

$Informacion=array("cre_act"=>$cre_act);
echo json_encode($Informacion);
?>