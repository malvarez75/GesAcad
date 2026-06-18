<?php
require ("class/class.php");

$obj_fun= new functions();

@session_start();
$usu =$_SESSION['ced_pro'];

date_default_timezone_set("America/Bogota");
$hor=date('H:i', time());
$fec=date('Y-m-d', time());
$obj_fun= new functions();

$id_ele=$_POST['id_ele'];

$obj_bd1 = new data ();
if($id_ele=='opttip_lis0'){
	$obj_bd1->bd_consultar("SELECT gru FROM m03t order by CAST(niv as signed), gru","No");
}else{
	$obj_bd1->bd_base_gen();
	$obj_bd1->bd_consultar("SELECT niv FROM m27t order by CAST(niv as signed)","No");
}

$Informacion=array();
if ($obj_bd1->numregistros > 0){
	$j=0;
	while ($j<$obj_bd1->numregistros){
		$registro2 = $obj_bd1->bd_extraer();
		$Informacion[]['gru']=$registro2[0];
		$j++;
	}
}

$obj_bd1->bd_desconectar();

echo json_encode($Informacion);
?>