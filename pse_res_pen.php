<?php

require("class/class.php"); 
$obj_fun = new functions();
if(file_exists("error_log")){
    unlink("error_log");
}
$obj_bd = new data ();
$obj_bd->bd_base_gen();
$obj_bd->bd_consultar("Select * from c01t");
if ($obj_bd->servidor_conectado==0)
{
	print "<!DOCTYPE html>
			<html>
			<head>
				<title>Servidor!</title>
			</head>
			<body>
				<img src='img/problemas_conectividad.jpg' alt='Problemas con el proveedor del servidor!'>
			</body>
			</html>";
}else{
	
	$p = $obj_fun->encrypt('familia_respuesta_pse_pendiente');

	@session_start();
	$_SESSION['menu']="";
	if(isset($_SESSION['tip'])){
		if($_SESSION['tip']=="3"){
			$_SESSION['menu']="familia"; 
		}
	}
			
	$obj_pag = new frames();
	print $obj_pag->fpagina($p);
	
} 
?>