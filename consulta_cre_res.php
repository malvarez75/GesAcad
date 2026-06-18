<?php
@session_start();
$var_cp=explode(";",$_POST['cp']);
$id_item=$var_cp[0];
$fec_res=$var_cp[1];
$min_dis=$var_cp[2];

$fec=date("Y-m-d",strtotime($var_cp[1]));
$dia_sem=date("w",strtotime($var_cp[1]));


require ("class/class.php");

$obj_fun= new functions();

$cre_act="1";
$mat_hor="";
$min_tra=0;

$obj_bd = new data();
$obj_bd->bd_base_gen();
$obj_bd1 = new data ();

$obj_bd->bd_consultar("SELECT * FROM m44t WHERE (id_item='$id_item') and (dia='$dia_sem') order by hor_ini");
if($obj_bd->numregistros>0){
	$i=0;
	while ($i<$obj_bd->numregistros){
		$registro = $obj_bd->bd_extraer();
		$hor_ini=date("H:i",strtotime($registro['hor_ini']));
		$hor_fin=date("H:i",strtotime($registro['hor_fin']));

		$obj_bd1->bd_consultar("SELECT * FROM v43t WHERE (id_item='$id_item') and (fec_res='$fec_res') and (hor_ini_res>='$hor_ini') and (hor_fin_res<='$hor_fin') order by hor_ini_res, hor_fin_res");
		if($obj_bd1->numregistros==0){
			$reg_hor=$hor_ini.";".$hor_fin.";";
			$mat_hor.=$reg_hor."~";
			$ult_fin_res=$hor_fin;
		}else{
			$ult_fin_res=$hor_ini;
			$j=0;
			while ($j<$obj_bd1->numregistros){
				$registro1 = $obj_bd1->bd_extraer();
				$hor_ini_res=date("H:i",strtotime($registro1['hor_ini_res']));
				$hor_fin_res=date("H:i",strtotime($registro1['hor_fin_res']));

				if($hor_ini_res>$ult_fin_res){
					$reg_hor=$ult_fin_res.";".$hor_ini_res.";";
					$mat_hor.=$reg_hor."~";
				}
				$ult_fin_res=$hor_fin_res;
				$j++;
			}
			if($ult_fin_res<$hor_fin){
				$reg_hor=$ult_fin_res.";".$hor_fin.";";
				$mat_hor.=$reg_hor."~";
				$ult_fin_res=$hor_fin;
			}
		}

		$i++;
	}
}

$Informacion=array("cre_act"=>$cre_act,"mat_hor"=>$mat_hor);
echo json_encode($Informacion);
?>