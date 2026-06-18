<?php
$tip = "";

require ("class/class.php");

$tip = $_POST['tip'];

$obj_fun= new functions();

$Informacion="";
$obj_bd = new data();
if($tip=='pedagogico'){
	$sql="SELECT ced_pro, ape_pro, nom_pro from m02t order by nom_pro, ape_pro";

}else{
	$sql="SELECT ced_pro, ape_pro, nom_pro from m09t order by nom_pro, ape_pro";
}
$obj_bd->bd_consultar($sql);

if ($obj_bd->numregistros > 0)
{
	$Informacion=array();
	$i=0;
	while($i<$obj_bd->numregistros){
		$registro = $obj_bd->bd_extraer();
		array_push($Informacion, $registro);			
		
		$i++;
	}
}
echo json_encode($Informacion);
?>