<?php

$var_cp=explode(";",$_POST['cp']);

$ced_mae=$var_cp[0];
$fec=date("Y-m-d",strtotime($var_cp[1]));

require ("class/class.php");

$obj_fun= new functions();

$obj_bd = new data();
$obj_bd1 = new data();

$mat_act="";
$obj_bd->bd_consultar("SELECT cod_asi, gru, tem, act FROM v02t where (ced_mae='$ced_mae') and (fec='$fec') order by cod_asi, gru");
if ($obj_bd->numregistros > 0){		
	$i=0;
	while ($i<$obj_bd->numregistros){
		$registro = $obj_bd->bd_extraer();
		$des_asi="";
		$obj_bd1->bd_consultar("SELECT m05t.des FROM m05t where (m05t.cod='{$registro[0]}')");
		if ($obj_bd1->numregistros > 0){
			$registro1 = $obj_bd1->bd_extraer();	
			$des_asi=$registro1[0];
		}
		$cod_ind=$registro['tem'];
		
		$tem="";
		$obj_bd1->bd_consultar("SELECT cod, ind_des FROM v38t WHERE (cod='$cod_ind') limit 1");
		if ($obj_bd1->numregistros > 0)
		{		
			$registro1 = $obj_bd1->bd_extraer();
			$tem=($registro1["ind_des"]);
		}

		$fec3=date("d",strtotime($registro[3]))." de ";
		$fec3.=strtoupper(substr($obj_fun->mes_texto(date("m",strtotime($registro[3]))),0,3))." de ";
		$fec3.=date("Y",strtotime($registro[3]));

		$reg_act=$des_asi.";".$registro[1].";".$tem.";".$registro[3].";";
		$mat_act.=$reg_act."~";
		$i++;
	}
}
$mat_avi="";
$obj_bd = new data();
$obj_bd->bd_consultar("SELECT ori, des, ced_cre, fec_cre, id, rec FROM v37t where (ced_mae='$ced_mae') and (fec='$fec') and (tip='1') order by tip, fec_cre, hor_cre");
if ($obj_bd->numregistros > 0){		
	$i=0;
	while ($i<$obj_bd->numregistros){
		$registro = $obj_bd->bd_extraer();
		if($registro[5]=='1'){
			$des_asi='General';
			$des_are="Enviado por Rectoría";
			$agr_niv="";
		}else{
			if($registro[0]=='0'){
				$des_asi='General';
				$des_are="General";
				$agr_niv="";
			}else{
				$des_asi="";
				$des_are="";
				$agr_niv="";
			}
		}
		$fec3=date("d",strtotime($registro[3]))." de ";
		$fec3.=strtoupper(substr($obj_fun->mes_texto(date("m",strtotime($registro[3]))),0,3))." de ";
		$fec3.=date("Y",strtotime($registro[3]));

		$reg_act=$des_asi.";".$registro[1].";".$registro[2].";".$fec3.";".$registro[4].";".$des_are.";".$agr_niv.";";
		$mat_avi.=$reg_act."~";

		$i++;
	}
}

$Informacion=array("mat_act"=>$mat_act,"mat_avi"=>$mat_avi);
echo json_encode($Informacion);
?>