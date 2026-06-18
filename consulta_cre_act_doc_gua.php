<?php
@session_start();
$ced_mae=$_SESSION['ced_pro'];
$coo=$_SESSION['coo'];
$tip=$_SESSION['tip'];
$sec=$_SESSION['sec'];
$rec=$_SESSION['rec'];

date_default_timezone_set("America/Bogota");
$hor_cre=date('h:i', time());
$fec_cre=date('Y-m-d', time());

$var_cp=explode(";",$_POST['cp']);

$fec=date("Y-m-d",strtotime($var_cp[0]));
$cod_asi=$var_cp[1];
$des_avi=$var_cp[2];
$act_gen=$var_cp[3];

require ("class/class.php");
$obj_fun= new functions();

$cre_act="0";

if($des_avi!=""){
	if($act_gen!="1"){
		$obj_bd = new data ();
		$campos="ced_cre, ced_mae, ori, fec, des, tip, fec_cre, hor_cre";
		$valores="'$ced_mae', '$ced_mae', '$ori', '$fec', '$des_avi', '1', '$fec_cre', '$hor_cre'";
		$obj_bd->bd_insertar('v37t',$campos,$valores);
	}else{
		$obj_bd = new data ();
		if($tip=="1"){
			if($sec<2){
				$obj_bd->bd_consultar("SELECT ced_pro FROM m02t where (sec='$sec') order by ced_pro");
			}else{
				$obj_bd->bd_consultar("SELECT ced_pro FROM m02t order by ced_pro");
			}
		}else{
			if(($coo=="1")||($rec=="1")){
				$obj_bd->bd_consultar("SELECT ced_pro FROM m02t order by ced_pro");
			}
		} 
		if ($obj_bd->numregistros > 0){		
			$i=1;
			$obj_bd1 = new data ();
			while ($i<=$obj_bd->numregistros){
				$registro = $obj_bd->bd_extraer();		  
				$ced_pro=$registro["ced_pro"];

				$campos="ced_cre, ced_mae, ori, fec, des, tip, fec_cre, hor_cre, gen, rec";
				$valores="'$ced_mae', '$ced_pro', '$cod_asi', '$fec', '$des_avi', '1', '$fec_cre', '$hor_cre', '1', '$rec'";
				$obj_bd1->bd_insertar('v37t',$campos,$valores);

				$i=$i+1;
			}
		}
	}
}

$Informacion=array("cre_act"=>$cre_act);
echo json_encode($Informacion);
?>