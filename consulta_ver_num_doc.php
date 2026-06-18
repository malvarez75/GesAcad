<?php
require ("class/class.php");
@session_start();
$num_doc=$_GET['nd'];
$ano=$_GET['a'];

$puede=1;
$obj_bd = new data ();
$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
$obj_bd->bd_consultar("Select * from m10t where (num_doc='".$num_doc."')");				
if ($obj_bd->numregistros>0)
{
	$puede=0;
}else{
	$ano++;
	$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
	if($obj_bd->conectado){
		$obj_bd->bd_consultar("Select * from m10t where (num_doc='".$num_doc."')");				
		if ($obj_bd->numregistros>0)
		{
			$puede=0;
		}
	}
}
$texto=$puede.";".$ano;
print $texto;
?>