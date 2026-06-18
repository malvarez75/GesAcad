<?php
@session_start();

/*$fec_act = $_POST['fec_act'];
$fecha_actualizacion = $_POST['fecha_actualizacion'];

if ($fec_act==$fecha_actualizacion){
	$_SESSION['ver_act']="1";
}else{
	$_SESSION['ver_act']="-1";	
}

$ver_act=$_SESSION['ver_act'];*/

$ver_act=0;

$Informacion=array("ver_act"=>$ver_act);
echo json_encode($Informacion);
?>