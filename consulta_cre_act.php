<?php
@session_start();

$var_cp=explode(";",$_POST['cp']);

$gru=$var_cp[0];
$fec=date("Y-m-d",strtotime($var_cp[1]));

require ("class/class.php");

$obj_fun= new functions();
$valor=1;
$cre_act="1";

$mat_niv=explode("-",$gru);
$nivel=$mat_niv[0];

$mat_asi="";

if(($_SESSION['max_act_cal']!=0)||($_SESSION['max_act_cal']!='')){
	$obj_bd2 = new data();
	$obj_bd2->bd_base_gen();
	$obj_bd2->bd_consultar("SELECT * from m27t where (niv='$nivel')");
	if($obj_bd2->numregistros>0){
		$registro2 = $obj_bd2->bd_extraer();
		$valor=$registro2['val'];
		if($valor>0){
			$obj_bd = new data();
			$obj_bd->bd_consultar("SELECT cod_are, agr_niv from v27t where (gru='$gru') and (fec='$fec') and (tip='0') order by cod_are");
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
				$max_act_cal = $_SESSION['max_act_cal'];
				if($valor>=6){
					if(($_SESSION['max_act_cal_bac']!=0)||($_SESSION['max_act_cal_bac']!='')){
						$max_act_cal = $_SESSION['max_act_cal_bac'];
					}
				}
				if($tot_act>=$max_act_cal){
					$cre_act="0";
				}
				
			}
		}

	}
}

$obj_bd = new data();
if($_SESSION['rec']=='1'){
	$reg_asi="0;Rectoría;";
	$mat_asi.=$reg_asi."~";
}else{
	if(($_SESSION['coo']=='1')||($_SESSION['tip']=='1')){
		$reg_asi="0;Coordinación;";
		$mat_asi.=$reg_asi."~";
	}
}
$sql="SELECT v01t.cod_asi, m05t.des FROM v01t INNER JOIN m05t ON v01t.cod_asi=m05t.cod WHERE (ced_pro='{$_SESSION['ced_pro']}') and (est='1') and (gru='$gru') order by m05t.des";
$obj_bd->bd_consultar($sql);
if ($obj_bd->numregistros > 0){		
	$i=0;
	while ($i<$obj_bd->numregistros){
		$registro = $obj_bd->bd_extraer();
		$reg_asi=$registro[0].";".$registro[1].";";
		$mat_asi.=$reg_asi."~";
		$i++;
	}
}

$Informacion=array("cre_act"=>$cre_act,"mat_asi"=>$mat_asi);
echo json_encode($Informacion);
?>