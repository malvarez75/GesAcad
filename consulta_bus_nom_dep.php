<?php
$ape = "";
$cod = "";

require ("class/class.php");

$cod = $_POST['cod'];

$obj_fun= new functions();


$Informacion="";
$obj_bd2 = new data();
$obj_bd2->bd_base_gen();
$obj_bd2->bd_consultar("SELECT cod, des FROM m23t where cod='$cod'");
if ($obj_bd2->numregistros > 0){
	$Informacion=array();
	$i=0;
	while($i<$obj_bd2->numregistros){
		$registro = $obj_bd2->bd_extraer();
		array_push($Informacion, $registro);			
		
		$i++;
	}
}
echo json_encode($Informacion);
?>