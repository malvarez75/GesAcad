<?php
$ape = "";
$cod = "";

require ("class/class.php");

$cod = $_POST['cod'];

$obj_fun= new functions();


$Informacion="";
$obj_bd = new data();
$obj_bd->bd_consultar("SELECT est, bar, dir, col_dir, dep_dir, ciu_dir, otr_dir, tip_viv, tip_viv2, tel from m10t where cod_est='$cod'");
if ($obj_bd->numregistros > 0)
{
	$Informacion=array();
	$i=0;
	while($i<$obj_bd->numregistros){
		$registro = $obj_bd->bd_extraer();
		array_push($Informacion, $registro);			
		
		$i++;
	}
}else{
	@session_start();
	$nueva_base=$obj_bd->bdatos_pacad.($_SESSION['ano_lec']-1).$_SESSION['ie'];
	$obj_bd->bd_base_sola($nueva_base);
	$obj_bd->bd_consultar("SELECT est, bar, dir, col_dir, dep_dir, ciu_dir, otr_dir, tip_viv, tip_viv2, tel from m10t where cod_est='$cod'");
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
}
echo json_encode($Informacion);
?>