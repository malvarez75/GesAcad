<?php
$id_sem=$_GET["id_sem"];
$per=$_GET["per"];

require ("class/class.php");
$obj_fun= new functions();

$obj_bd1 = new data();
$obj_bd1->bd_consultar("SELECT cp1, cp2, m02t.nom_pro, m02t.ape_pro from (v21t INNER JOIN m02t ON v21t.cp4=m02t.ced_pro) where (v21t.id='$id_sem') and (cp3='$per')");
if ($obj_bd1->numregistros > 0)
{
	$registro1 = $obj_bd1->bd_extraer();
	$nom = $registro1['nom_pro']." ".$registro1['ape_pro'];
	$cp2 = $registro1['cp2'];
	$cp1 = $registro1['cp1'];
}else{
	$nom="Verifique el código *".$per;
	$gru="";
}
$texto=$nom.";".$cp2.";".$cp1;
print $texto;
?>