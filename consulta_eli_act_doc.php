<?php
$id_cal=$_POST['id'];
require ("class/class.php");
$obj_fun= new functions();

$eli_act="";

$obj_bd1 = new data();
$obj_bd1->bd_consultar("SELECT * from v37t where (id='$id_cal')");
if ($obj_bd1->numregistros > 0){		
	$registro1 = $obj_bd1->bd_extraer();
	$gen=$registro1['gen'];
	if($gen==1){
		$fec=$registro1['fec'];
		$des=$registro1['des'];
		$ced_mae=$registro1['ced_cre'];

		$obj_bd = new data ();
		$condicion="(fec='$fec') and (des='$des') and (ced_cre='$ced_mae') and (tip='1') and (gen='1')";
		$obj_bd->bd_eliminar_cond('v37t',$condicion);
		$eli_act=$id_cal;
	}else{
		$obj_bd = new data ();
		$condicion="(id='$id_cal')";
		$obj_bd->bd_eliminar_cond('v37t',$condicion);
		$eli_act=$id_cal;		
	}
}
$Informacion=array("eli_act"=>$eli_act);
echo json_encode($Informacion);
?>