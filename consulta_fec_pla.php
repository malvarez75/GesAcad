<?php
require ("class/class.php");
$obj_fun= new functions();

$fec_ini_bim=$_GET["fib"];
$fec_fin_bim=$_GET["ffb"];
$inc=$_GET["inc"];
$asi=$_GET["asi"];
$gru=$_GET["gru"];

date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());
$men="";
$obj_bd2 = new data();
$obj_bd2->bd_consultar("Select * from v33t where (cod_asi='$asi') and (gru='$gru') limit 1");
if($obj_bd2->numregistros>0){
	$men="Ya ha planeado hasta el final del bimestre";
	if($fec_ini_bim<$fec_fin_bim){
		$fec_com=$fec_ini_bim;
		$seguir=TRUE;
		if($inc==0){
			$fec_com=date('Y-m-d',strtotime($fec_com." +1 days"));
		}	
		while(($fec_com<=$fec_fin_bim)&&($seguir==TRUE)){
			$dia_sem_com=date("w",strtotime($fec_com));
			$obj_bd2->bd_consultar("Select * from v33t where (dia='$dia_sem_com') and (cod_asi='$asi') and (gru='$gru') limit 1");
			if($obj_bd2->numregistros>0){
				$fec=date('Y-m-d',strtotime($fec_com));
				$men="";
				$seguir=FALSE;
			}else{
				$fec_com=date('Y-m-d',strtotime($fec_com." +1 days"));	
			}
		}
	}
}
$texto=$fec.";".$men.";";
print $texto;
?>