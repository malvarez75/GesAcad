<?php

require ("class/class.php");

@session_start();
$ced_mae =$_SESSION['ced_pro'];

date_default_timezone_set("America/Bogota");
$hor_cre=date('h:i', time());
$fec_cre=date('Y-m-d', time());
$obj_fun= new functions();

$var_cp=explode(";",$_POST['campo']);

$codigos="";
$obj_bd = new data ();
$obj_bd1 = new data ();

$obj_bd1 = new data ();
$obj_bd1->bd_consultar("SELECT cod_est FROM m10t WHERE (gru='".$var_cp[1]."') and (can='') order by ape_est, nom_est");
if ($obj_bd1->numregistros > 0){

	if($_POST["valor"]=='1'){
		$campos="cod_doc, gru, cod_est, obl, obl_ant, rec, ced_mae, fec_rec, hor_rec";
		$valores="'".$var_cp[0]."','".$var_cp[1]."','*','".$_POST["valor"]."','0','0','','0000-00-00','00:00'";
		$obj_bd->bd_insertar($_POST["tabla"],$campos,$valores);
	}else{
		$condicion="(cod_doc='{$var_cp[0]}') and (cod_est='*')";
		$obj_bd->bd_eliminar_cond($_POST["tabla"],$condicion);
	}
	$i=0;
	while($i<$obj_bd1->numregistros){
		$registro1=$obj_bd1->bd_extraer();

		$obj_bd->bd_consultar("SELECT id, cod_est, obl_ant FROM {$_POST["tabla"]} WHERE (cod_doc='{$var_cp[0]}') and (cod_est='{$registro1['cod_est']}')");
		if ($obj_bd->numregistros == 0){
			if($_POST["valor"]=='1'){
				$campos="cod_doc, gru, cod_est, obl, obl_ant, rec, ced_mae, fec_rec, hor_rec";
				$valores="'".$var_cp[0]."','".$var_cp[1]."','".$registro1['cod_est']."','".$_POST["valor"]."','0','0','','0000-00-00','00:00'";
				$obj_bd->bd_insertar($_POST["tabla"],$campos,$valores);
				$codigos.=$registro1['cod_est'].";";
			}
		}else{
			if($_POST["valor"]!='1'){
				$registro=$obj_bd->bd_extraer();
				if($registro['obl_ant']=='0'){
					$condicion="id='".$registro['id']."'";
					$obj_bd->bd_eliminar_cond($_POST["tabla"],$condicion);
					$codigos.=$registro1['cod_est'].";";
				}
			}
		}
		$i++;
	}
}

$Informacion=array("codigos"=>$codigos);
echo json_encode($Informacion);
?>