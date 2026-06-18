<?
@session_start();
$nom_usu="";

require ("class/class.php");
$obj_fun= new functions();
$usu=$obj_fun->encrypt(trim($_POST['usu']));
$obj_bd = new data();
$obj_bd->bd_base_gen();
$obj_bd->bd_consultar("SELECT nom_usu from m07t where (nom_usu='{$usu}')");
if ($obj_bd->numregistros > 0)
{
	$registro = $obj_bd->bd_extraer();
	$nom_usu = $registro['nom_usu'];	
}
$Informacion=array("nom_usu"=>$nom_usu);
echo json_encode($Informacion);
?>