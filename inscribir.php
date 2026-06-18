<?php
@session_start();
$_SESSION['ie']="";
@session_unset();
@session_destroy();

@session_start();
if(isset($_REQUEST['ins'])){
	$_SESSION['ie']=trim($_REQUEST['ins']);
	$_SESSION['ins']=trim($_REQUEST['ins']);
}

require("class/class.php");
$obj_fun = new functions();

$obj_bd = new data ();
$obj_bd->bd_base_gen();
$obj_bd->bd_consultar("Select * from c01t");
if ($obj_bd->servidor_conectado==0){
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
	if (!isset($_REQUEST['ins'])){
		$obj_bd->bd_consultar("Select * from m26t");
		if ($obj_bd->numregistros>1){
			print "<!DOCTYPE html>
					<html>
					<head>
						<title>Servidor!</title>
					</head>
					<body>
						<img src='img/verifique_url.jpg' alt='revise la url digitada!' style='max-width:100%; height:auto;'>
					</body>
					</html>";
			goto salir;
		}
	}
	@session_start();
	if(isset($_REQUEST['ie'])){
		$_SESSION['ie']=$obj_fun->decrypt($_REQUEST['ie']);
		$_SESSION['enlace']=$obj_fun->decrypt($_REQUEST['ie']);
	}

	$p=$obj_fun->encrypt("inscribir");
	$pag=$obj_fun->decrypt($p);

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
salir:
?>