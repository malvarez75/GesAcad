<?php
@session_start();
$_SESSION['inactividad']=$_POST['data'];
$Informacion=array("inactividad"=>$_SESSION['inactividad']);
echo json_encode($Informacion);
?>