<?php
@session_start();
unset($_SESSION['consulta_estudiantes']);

$Informacion=array("dato"=>"1");
echo json_encode($Informacion);
?>