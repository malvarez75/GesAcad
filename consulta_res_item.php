<?php
@session_start();
$var_cp=explode(";",$_POST['cp']);
$id_item=$var_cp[0];
$fec_res=$var_cp[1];

$fec=date("Y-m-d",strtotime($var_cp[1]));
$dia_sem=date("w",strtotime($var_cp[1]));


require ("class/class.php");

$obj_fun= new functions();

$cre_act="1";
$mat_hor="";
$mat_sol="";

$obj_bd = new data();
$obj_bd1 = new data ();

$log = "fec=".$fec.", id_item = ".$id_item."\n";
file_put_contents('log_.log', $log, FILE_APPEND);

$obj_bd1->bd_consultar("SELECT * FROM v43t WHERE (id_item='$id_item') and (fec_res='$fec_res') order by hor_ini_res, hor_fin_res");
if($obj_bd1->numregistros>0){
	$j=0;
	while ($j<$obj_bd1->numregistros){
		$registro1 = $obj_bd1->bd_extraer();
		$id=$registro1['id'];
		$ced_sol=$registro1['ced_sol'];
		$nom_sol="";
		$obj_bd->bd_consultar("SELECT * FROM m02t WHERE (ced_pro='$ced_sol')");
		if($obj_bd->numregistros>0){
			$registro = $obj_bd->bd_extraer();
			$ape_pro=($registro['ape_pro']);
			$nom_pro=($registro['nom_pro']);
			$nom_sol = $nom_pro." ".$ape_pro;
		}else{
			$obj_bd->bd_consultar("SELECT * FROM m09t WHERE (ced_pro='$ced_sol')");
			if($obj_bd->numregistros>0){
				$registro = $obj_bd->bd_extraer();
				$ape_pro=($registro['ape_pro']);
				$nom_pro=($registro['nom_pro']);
				$nom_sol = $nom_pro." ".$ape_pro;
			}
		}
		$hor_ini_res=date("H:i",strtotime($registro1['hor_ini_res']));
		$hor_fin_res=date("H:i",strtotime($registro1['hor_fin_res']));

		$reg_hor=$hor_ini_res.";".$hor_fin_res.";".$ced_sol.";".$nom_sol.";".$id.";";
		$mat_hor.=$reg_hor."~";
		
		$j++;
	}
}
$log = "cre_act=".$cre_act.", mat_hor = ".$mat_hor."\n";
file_put_contents('log_.log', $log, FILE_APPEND);
$Informacion=array("cre_act"=>$cre_act,"mat_hor"=>$mat_hor);
echo json_encode($Informacion);
?>