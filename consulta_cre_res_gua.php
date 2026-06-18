<?php
@session_start();
$ced_mae=$_SESSION['ced_pro'];
$nom_sol=utf8_decode($_SESSION['nom_pro'])." ".utf8_decode($_SESSION['ape_pro']);
$coo=$_SESSION['coo'];
$tip=$_SESSION['tip'];
$sec=$_SESSION['sec'];
$rec=$_SESSION['rec'];

date_default_timezone_set("America/Bogota");
$hor_cre=date('h:i', time());
$fec_cre=date('Y-m-d', time());

$var_cp=explode(";",$_POST['cp']);

$id_item=$var_cp[0];
$fec=date("Y-m-d",strtotime($var_cp[1]));
$dia=date("w",strtotime($var_cp[1]));
$des=$var_cp[2];
$has=$var_cp[3];
$jus=$var_cp[4];

require ("class/class.php");
$obj_fun= new functions();

$cre_act="0";

$obj_bd = new data ();
$campos="ced_sol, nom_sol, id_item, fec_res, dia, hor_ini_res, hor_fin_res, fec_cre, hor_cre, jus";
$valores="'$ced_mae', '$nom_sol', '$id_item', '$fec', '$dia', '$des', '$has', '$fec_cre', '$hor_cre', '$jus'";
$obj_bd->bd_insertar('v43t',$campos,$valores);

$cre_act="2";

$Informacion=array("cre_act"=>$cre_act);
echo json_encode($Informacion);
?>