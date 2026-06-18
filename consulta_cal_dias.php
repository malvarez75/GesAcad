<?php
@session_start();
$fec=$_GET["fec"];
$gru=$_GET["gru"];
$id_cal=$_GET["id_cal"];

require ("class/class.php");
$obj_fun= new functions();
$obj_sou= new sources();

$texto="";

$obj_bd = new data();
$obj_bd->bd_consultar("SELECT cod_are, agr_niv from v27t where (gru='$gru') and (fec='$fec') and (tip='0') and (id<>'$id_cal') order by cod_are");
if ($obj_bd->numregistros > 0){
	$i=0;
	$tot_act=0;
	$ult_are="";
	while ($i<$obj_bd->numregistros){
		$registro = $obj_bd->bd_extraer();
		$agr_niv=$registro['agr_niv'];	
		if($agr_niv=='1'){
			if($ult_are!=$registro['cod_are']){
				$tot_act++;
				$ult_are=$registro['cod_are'];
			}
		}else{
			$tot_act++;
			$ult_are=$registro['cod_are'];
		}
		$i++;
	}
	if(($_SESSION['max_act_cal']!=0)||($_SESSION['max_act_cal']!='')){
		$max_act_cal = $_SESSION['max_act_cal'];

		$mat_niv=explode("-",$gru);
		$nivel=$mat_niv[0];
		$valor=0;
		$obj_bd2 = new data();
		$obj_bd2->bd_base_gen();
		$obj_bd2->bd_consultar("SELECT * from m27t where (niv='$nivel')");
		if($obj_bd2->numregistros>0){
			$registro2 = $obj_bd2->bd_extraer();
			$valor=$registro2['val'];
		}
		if($valor>=6){
			if(($_SESSION['max_act_cal_bac']!=0)||($_SESSION['max_act_cal_bac']!='')){
				$max_act_cal = $_SESSION['max_act_cal_bac'];
			}
		}
		
		if($tot_act>=$max_act_cal){
			$texto=$tot_act;
		}
	}
	
}


print $texto;
?>