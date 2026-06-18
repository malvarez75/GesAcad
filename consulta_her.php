<?php
$cod_est=$_GET["cod_her"];

require ("class/class.php");
$obj_fun= new functions();

$obj_bd1 = new data();
$obj_bd1->bd_consultar("SELECT nom_est, ape_est, gru from m10t where cod_est='$cod_est'");
if ($obj_bd1->numregistros > 0)
{
	$registro1 = $obj_bd1->bd_extraer();
	$nom = $registro1['ape_est']." ".$registro1['nom_est'];	
	$gru = $registro1['gru'];	
}else{
	$nom="Verifique el código";
	$gru="";
}
$texto=$nom.";".$gru;
print $texto;
?>