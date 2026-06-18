<?php

$obj_bd = new data ();
$obj_bd->bd_base($obj_bd->bdatos_pacad.date('Y', time()));

switch ($_SESSION['nom_pas_pag']) {
	case '1':
		// Paymentez
		break;	
	case '2':
		// Wompi
		$est = '-1';
		break;
	case '3':
		// ZonadePagos
		break;
	case '4':
		// epayco
		$est = '0';
		break;
}

if(!isset($script_send)){
	$script_send="";
}

$obj_bd->bd_consultar("Select * from v44t where num_ref='$num_ref'");
if($obj_bd->numregistros==0){
    $campos="num_ref, fec, hor, ced, nom, val_tot, est, est_pag, ip1, ip2, usu, script_send";
    $valores="'$num_ref', '$fec_cre', '$hor_cre', '{$_POST['txtced']}','".$_POST['txtnom']." ".$_POST['txtape']."', '{$_POST['txttot_pag']}', $est,'Iniciada', '$ip1', '$ip2', '".$nom_usu."', '".$script_send."'";
    
    $obj_bd->bd_insertar('v44t',$campos,$valores);

}else{
    $condicion = "num_ref='$num_ref'";
    $valores="fec='$fec_cre', hor='$hor_cre', ced='{$_POST['txtced']}', nom='".$_POST['txtnom']." ".$_POST['txtape']."', val_tot='{$_POST['txttot_pag']}', est='$est', ip1='$ip1', ip2='$ip2', usu='".$nom_usu."', script_send='".$script_send."'";
    $obj_bd->bd_modificar_cond('v44t',$valores,$condicion);
}

?>