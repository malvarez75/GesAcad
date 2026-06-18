<?php
/*error_reporting(E_ALL); // Error/Exception engine, always use E_ALL
ini_set('ignore_repeated_errors', TRUE); // always use TRUE
ini_set('display_errors', FALSE); // Error/Exception display, use FALSE only in production environment or real server. Use TRUE in development environment
ini_set('log_errors', TRUE); // Error/Exception file logging engine.
date_default_timezone_set("America/Bogota");
ini_set("error_log", "php-error.log");
error_log( "Inicio de Aplicación" );*/

// Permitir acceso si ?desarrollador=1
if (isset($_GET['desarrollador']) && $_GET['desarrollador'] == '1') {
    setcookie('acceso_dev', '1', time() + 3600 * 24); // guarda por 1 día
}

//$host_actual = $_SERVER['HTTP_HOST'] ?? '';

$host_actual = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';

$mat_host = explode(".",$host_actual);

if(substr($mat_host[0],-3)==="srg"){
	foreach ($mat_host as $key => $parte_host) {
		if($key==0){
			$host_prod = substr($parte_host,0,-3);
		}else{
			$host_prod .=".".$parte_host;
		}
	}

	//if (($_COOKIE['acceso_dev'] ?? '0') !== '1') {
	if ((isset($_COOKIE['acceso_dev']) ? $_COOKIE['acceso_dev'] : '0') !== '1') {
	    header("Location: https://$host_prod");
	    exit;
	}
}
define("LATIN1_UC_CHARS", "ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝ");
define("LATIN1_LC_CHARS", "àáâãäåæçèéêëìíîïðñòóôõöøùúûüý");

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
	@session_start();
	if(isset($_SESSION['inscribir'])){
		@session_unset();
		@session_destroy();
	}
	if(isset($_REQUEST['ie'])){
		$_SESSION['ie']=$obj_fun->decrypt($_REQUEST['ie']);
		$_SESSION['enlace']=$obj_fun->decrypt($_REQUEST['ie']);
	}

	$p=$obj_fun->encrypt("index");
	$pag=$obj_fun->decrypt($p);

	if(isset($_SESSION['nom_usu'])){
		$usu=$_SESSION['nom_usu'];
		if($usu!=""){
			if($pag!="usuario"){
				if($pag!="cerrar_sesion"){
					if($usu!="admin"){
						if($usu!="2019030"){
							if ($obj_bd->numregistros > 0)
							{
								$r = $obj_bd->bd_extraer();
								if($_SESSION['tip']=="3"){
									if($obj_fun->decrypt($r['cp1'])==1){
										$pag="mantenimiento";
										$p=$obj_fun->encrypt($pag);
									}
								}else{
									if($obj_fun->decrypt($r['cp0'])==1){
										$pag="mantenimiento";
										$p=$obj_fun->encrypt($pag);
									}
								}
							}
						}
					}
				}
			}
		}
	}

	switch ($pag)
	{
		case "index":
			$_SESSION['menu']="";
			if(isset($_SESSION['tip'])){
				if($_SESSION['tip']=="3"){
					$_SESSION['menu']="familia";
				}
			}
			break;
		case "mantenimiento":
			$_SESSION['menu']="";
			break;		
		case "usuario":
			$_SESSION['menu']=$pag;
			break;	
		case "academico":
			$_SESSION['menu']=$pag;
			break;
		case "convivencia":
			$_SESSION['menu']=$pag;
			break;
		case "estudiante":
			$_SESSION['menu']=$pag;
			break;
		case "coordinacion":
			$_SESSION['menu']=$pag;
			break;
		case "familia_asignaturas":
			$_SESSION['menu']=$pag;
			break;		
	}
	$obj_pag = new frames();
	print $obj_pag->fpagina($p);
}
?>