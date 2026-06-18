<?php
$id_cal=$_POST['id'];
require ("class/class.php");
$obj_fun= new functions();

$eli_act="";

$obj_bd1 = new data();
$obj_bd1->bd_consultar("SELECT * from v27t where (id='$id_cal')");
if ($obj_bd1->numregistros > 0){		
	$registro1 = $obj_bd1->bd_extraer();
	$gen=$registro1['gen'];
	$nom_arc=$registro1['nom_arc'];
	$fec=$registro1['fec'];
	$cod_asi=$registro1['cod_asi'];
	$gru=$registro1['gru'];
	if($nom_arc!=''){
		$obj_bd1 = new data();
		$obj_bd1->bd_consultar("SELECT * from v27t where (fec='$fec') and (cod_asi='$cod_asi') and (gru='$gru')");
		if ($obj_bd1->numregistros == 1){
			$ruta = __DIR__ . '/uploads/'.$_SESSION['ie'].'/calendario/'.$gru.'/'.$fec.'/'.$cod_asi.'/';
			$archivo = $ruta.$nom_arc;
			if(file_exists($archivo)){
				unlink($archivo);
			}
		}
	}
	if($gen==1){
		$des=$registro1['des'];
		$ced_mae=$registro1['ced_mae'];

		$obj_bd = new data ();
		$condicion="(fec='$fec') and (des='$des') and (ced_mae='$ced_mae') and (tip='1') and (gen='1')";
		$obj_bd->bd_eliminar_cond('v27t',$condicion);
		$eli_act=$id_cal;
	}else{
		$obj_bd = new data ();
		$condicion="(id='$id_cal')";
		$obj_bd->bd_eliminar_cond('v27t',$condicion);
		$eli_act=$id_cal;		
	}
}
$Informacion=array("eli_act"=>$eli_act);
echo json_encode($Informacion);
?>