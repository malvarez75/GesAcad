<?php
$nom_dir = "";
$nom_dir_nom = "";
$nom_dian = "";

require ("class/class.php");

$obj_fun= new functions();

$obj_bd = new data();
$obj_bd->bd_base_gen();
$obj_bd->bd_consultar("SELECT * from m37t where des = '{$_POST['opcion']}' limit 1");
if ($obj_bd->numregistros > 0)
{
	$registro = $obj_bd->bd_extraer();
	$nom_dir .= $registro['des'];
	$nom_dian .= $registro['cod'];
	$nom_dir_nom .= $registro['nom'];
}
$Informacion=array("nom_dir"=>$nom_dir,"nom_dian"=>$nom_dian,"nom_dir_nom"=>$nom_dir_nom);
echo json_encode($Informacion);
?>