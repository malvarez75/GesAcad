<?php
@session_start();
$coo = $_SESSION['coo'];
$var_cp=explode(";",$_POST['cp']);

$gru=$var_cp[0];
$fec=date("Y-m-d",strtotime($var_cp[1]));

require ("class/class.php");

$obj_fun= new functions();
$valor=1;
$cre_act="1";

$mat_niv=explode("-",$gru);
$nivel=$mat_niv[0];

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
			if($tot_act>=$_SESSION['max_act_cal']){
				$cre_act="0";
			}
		}
	}

}

$obj_bd = new data();
if($coo==''){
	$sql="SELECT v01t.cod_asi, m05t.des FROM v01t INNER JOIN m05t ON v01t.cod_asi=m05t.cod WHERE (ced_pro='{$_SESSION['ced_pro']}') and (est='1') and (gru='$gru') order by m05t.des";
}else{
	if($valor<0){
		$niv="_".abs($valor);
	}else{
		$niv=$valor;
	}
	$sql="SELECT m05t.cod, m05t.des FROM m05t WHERE (m05t.n".$niv."!='0') order by m05t.des";	
}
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