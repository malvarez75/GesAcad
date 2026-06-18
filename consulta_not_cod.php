<?php
$cod_est=$_GET["cod_est"];
$gru_ant=$_GET["gru_ant"];

require ("class/class.php");
$obj_fun= new functions();
$obj_sou= new sources();

$per_act=$obj_sou->buscar_periodo();

$texto="";
$obj_bd1 = new data();
$sql="SELECT cod_asi from v10t_".$per_act." where (cod_est='$cod_est') and (gru='$gru_ant') GROUP BY cod_asi";
$obj_bd1->bd_consultar("SELECT cod_asi from v10t_".$per_act." where (cod_est='$cod_est') and (gru='$gru_ant') GROUP BY cod_asi");
if ($obj_bd1->numregistros > 0)
{
	$texto.=$per_act.";";
	$i=1;
	while ($i<=$obj_bd1->numregistros){
		$registro1 = $obj_bd1->bd_extraer();		  
		$cod_asi=$registro1["cod_asi"];

		$des_asi="";
		$obj_bd2 = new data();
		$obj_bd2->bd_consultar("SELECT des from m05t where (cod='$cod_asi')");
		if ($obj_bd2->numregistros > 0)
		{
			$registro2 = $obj_bd2->bd_extraer();	  
			$des_asi=$registro2["des"];
		}
		$texto.=$des_asi.";";
		$i++;
	}
}
print $texto;
?>