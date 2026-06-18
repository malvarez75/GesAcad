<?php

$var_cp=explode(";",$_POST['cp']);

$gru=$var_cp[0];
$fec=date("Y-m-d",strtotime($var_cp[1]));

require ("class/class.php");

$obj_fun= new functions();

$obj_bd1 = new data();

$mat_act="";
$obj_bd = new data();
$obj_bd->bd_consultar("SELECT cod_asi, des, ced_mae, fec_cre, id, nom_arc FROM v27t where (gru='$gru') and (fec='$fec') and (tip='0') order by tip, agr_niv, cod_are, fec_cre, hor_cre");
if ($obj_bd->numregistros > 0){		
	$i=0;
	while ($i<$obj_bd->numregistros){
		$registro = $obj_bd->bd_extraer();
		$des_asi="";
		$des_are="";
		$agr_niv="";
		$rut_arc="";
		if($registro[5]!=''){
			$rut_arc = $registro[5];
		}
		
		$obj_bd1->bd_consultar("SELECT m05t.des, m04t.des, agr_niv FROM (m05t INNER JOIN m04t ON m05t.cod_are=m04t.cod) where (m05t.cod='{$registro[0]}')");
		if ($obj_bd1->numregistros > 0){
			$registro1 = $obj_bd1->bd_extraer();	
			$des_asi=$registro1[0];
			$des_are=$registro1[1];
			$agr_niv=$registro1[2];
		}
		$fec3=date("d",strtotime($registro[3]))." de ";
		$fec3.=strtoupper(substr($obj_fun->mes_texto(date("m",strtotime($registro[3]))),0,3))." de ";
		$fec3.=date("Y",strtotime($registro[3]));

		$reg_act=$des_asi.";".$registro[1].";".$registro[2].";".$fec3.";".$registro[4].";".$des_are.";".$agr_niv.";".$rut_arc;
		$mat_act.=$reg_act."~";
		$i++;
	}
}
$mat_avi="";
$obj_bd = new data();
$obj_bd->bd_consultar("SELECT cod_asi, des, ced_mae, fec_cre, id, rec, nom_arc FROM v27t where (gru='$gru') and (fec='$fec') and (tip='1') order by tip, fec_cre, hor_cre");
if ($obj_bd->numregistros > 0){		
	$i=0;
	while ($i<$obj_bd->numregistros){
		$registro = $obj_bd->bd_extraer();
		$rut_arc="";
		if($registro[6]!=''){
			$rut_arc = $registro[6];
		}				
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
				$obj_bd1->bd_consultar("SELECT m05t.des, m04t.des, agr_niv FROM (m05t INNER JOIN m04t ON m05t.cod_are=m04t.cod) where (m05t.cod='{$registro[0]}')");
				if ($obj_bd1->numregistros > 0){
					$registro1 = $obj_bd1->bd_extraer();	
					$des_asi=$registro1[0];
					$des_are=$registro1[1];
					$agr_niv=$registro1[2];
				}
			}
		}
		$fec3=date("d",strtotime($registro[3]))." de ";
		$fec3.=strtoupper(substr($obj_fun->mes_texto(date("m",strtotime($registro[3]))),0,3))." de ";
		$fec3.=date("Y",strtotime($registro[3]));

		$reg_act=$des_asi.";".$registro[1].";".$registro[2].";".$fec3.";".$registro[4].";".$des_are.";".$agr_niv.";".$rut_arc;
		$mat_avi.=$reg_act."~";

		$i++;
	}
}

$Informacion=array("mat_act"=>$mat_act,"mat_avi"=>$mat_avi);
echo json_encode($Informacion);
?>