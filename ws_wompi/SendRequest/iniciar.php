<?php
@session_start();
require('../../class_'.$_SESSION['ie'].'/sources.php');
require('../../class/functions.php');
require('../../class/data.php');

$num_ref = $_POST['nr'];

$obj_bd = new data ();

$condicion = "num_ref='$num_ref'";
$valores="est='0', est_pag='STARTED'";
$obj_bd->bd_modificar_cond('v44t',$valores,$condicion);

$procesado = true;

$Informacion=array("OK"=> $procesado);
echo json_encode($Informacion);

?>