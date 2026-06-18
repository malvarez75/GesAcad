<?php
/*error_reporting(E_ALL); // Error/Exception engine, always use E_ALL
ini_set('ignore_repeated_errors', TRUE); // always use TRUE
ini_set('display_errors', FALSE); // Error/Exception display, use FALSE only in production environment or real server. Use TRUE in development environment
ini_set('log_errors', TRUE); // Error/Exception file logging engine.
date_default_timezone_set("America/Bogota");
ini_set("error_log", "php-error.log");
error_log( "Inicio de Aplicación" );*/

if (isset($_GET['desarrollador']) && $_GET['desarrollador'] == '1') {
    setcookie('acceso_dev', '1', time() + 3600 * 24); // guarda por 1 día
}

//$host_actual = $_SERVER['HTTP_HOST'] ?? '';

$host_actual = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';

$mat_host = explode(".",$host_actual);

if(substr($mat_host[0],-3)==="stg"){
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
	$activado=0;
	$p=$_REQUEST['p'];
	$pag=$obj_fun->decrypt($p);

	@session_start();
	if(isset($_SESSION['nom_usu'])){
		$usu=$_SESSION['nom_usu'];
		if($usu!=""){
			if($_SESSION['men_act']==""){
				if ($obj_bd->numregistros > 0)
				{
					$activado=1;
					$r = $obj_bd->bd_extraer();
					$act_pla= $obj_fun->decrypt($r['cp2']);
					$fec_act_pla= $obj_fun->decrypt($r['cp3']);
					if($act_pla=="1"){
						if($_SESSION['fec_act']<$fec_act_pla){
							if($_SESSION['fec_act']!="0000-00-00"){
								print "
									<!DOCTYPE html>
									<html>
									<head>
										<title>Actualización</title>
										<link rel='shortcut icon' type='image/x-icon' href='img/logos_".$_SESSION['ie']."/logo.ico' />
										<link rel='stylesheet' href='css/loading.css'>
									</head>
									<body>
										<div id='contenedor_img_actualizacion' class='contenedor_modal' style='visibility:visible;'>
										<div id='img_actualizacion' class='Modal_70'>
											<img id='imgact_moz' name='imgact_moz' src='img/slides/act_moz.png' height='100%' style='display: none;'>
											<img id='imgact_cro' name='imgact_cro' src='img/slides/act_cro.png' height='100%' style='display: none;'>
											<img id='imgact_otr' name='imgact_otr' src='img/slides/act_otr.png' height='100%' style='display: none;'>
											<img id='imgact_vert' name='imgact_vert' src='img/slides/act_vert.png' height='100%' style='display: none;'>
										</div>
										</div>
										<script type='text/javascript'>
											var getBrowserInfo = function() {
											    var ua= navigator.userAgent, tem, 
											    M= ua.match(/(opera|chrome|safari|firefox|msie|trident(?=\/))\/?\s*(\d+)/i) || [];
											    if(/trident/i.test(M[1])){
											        tem=  /\brv[ :]+(\d+)/g.exec(ua) || [];
											        return 'IE '+(tem[1] || '');
											    }
											    if(M[1]=== 'Chrome'){
											        tem= ua.match(/\b(OPR|Edge)\/(\d+)/);
											        if(tem!= null) return tem.slice(1).join(' ').replace('OPR', 'Opera');
											    }
											    M= M[2]? [M[1], M[2]]: [navigator.appName, navigator.appVersion, '-?'];
											    if((tem= ua.match(/version\/(\d+)/i))!= null) M.splice(1, 1, tem[1]);
											    return M.join(' ');
											};
											var es_firefox = getBrowserInfo();
											if(screen.width>600){
												if(es_firefox.substring(0, 7)==='Firefox'){
													document.getElementById('imgact_moz').style = 'display: block;';
												}else{
													if(es_firefox.substring(0, 6)==='Chrome'){
														document.getElementById('imgact_cro').style = 'display: block;';
													}else{
														document.getElementById('imgact_otr').style = 'display: block;';
													}
												}
											}else{
												document.getElementById('imgact_vert').style = 'display: block;';
											}				
										</script>
									</body>
									</html>
									";
								$pag = "ninguna";
							}
							$condicion 	= "(nom_usu='".$obj_fun->encrypt($_SESSION['nom_usu'])."') and (ins='{$_SESSION['ie']}')";
							$valores 	= "fec_act='$fec_act_pla'";
							$obj_bd->bd_modificar_cond("m07t",$valores,$condicion);

							$_SESSION['men_act'] = "*";
						}
					}
				}
			}
			if($pag!="usuario"){
				if($pag!="cerrar_sesion"){
					if(($_SESSION['nom_pro']!='Administrador')){
						if($usu!="Administrador"){
							if ($obj_bd->numregistros > 0)
							{
								if($activado==0){
									$r = $obj_bd->bd_extraer();
								}
								if($_SESSION['categoria']=="familia"){ 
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
						if(($pag!="mantenimiento")&&($pag!="coordinacion_datos_actualizar_guardar")&&($_SESSION['ace_pol']=='1')){
							if(($_SESSION['categoria']!="familia")&&($_SESSION['categoria']!="estudiante")){
								switch ($_SESSION['categoria']) {
									case "maestros":
										$tabla="m20t";
										break;
									case "rector":
										$tabla="m20t";
										break;
									case "empleados":
										$tabla="m28t";				
										break;
								}
								$obj_bd = new data ();
								$obj_bd->bd_consultar("Select * from ".$tabla." where (ced_pro='{$_SESSION['ced_pro']}')");
								if ($obj_bd->numregistros > 0){
									$r = $obj_bd->bd_extraer();
									if($r['act_dat']==''){
										
										$pag="coordinacion_actualizar_datos";
										$p=$obj_fun->encrypt($pag);
									}
								}else{
									
									$pag="coordinacion_actualizar_datos";
									$p=$obj_fun->encrypt($pag);
								}
							}
						}
					}
				}
			}
		}
	}
	/*else{
		if(strpos($pag,'inscri')===false){
			print "<script>window.location='index.php'</script>";
		}
	}*/
	if($pag!="ninguna"){
		switch ($pag)
		{
			case "index":
				@session_start();
				$_SESSION['menu']="";
				if(isset($_SESSION['tip'])){
					if($_SESSION['tip']=="3"){
						$_SESSION['menu']="familia"; 
					}
				}
				break;
			case "mantenimiento":
				@session_start();
				$_SESSION['menu']="";
				break;	
			case "usuario":
				@session_start();
				$_SESSION['menu']="usuario";
				break;	
			case "academico":
				@session_start();
				$_SESSION['menu']=$pag;
				break;
			case "convivencia":
				@session_start();
				$_SESSION['menu']=$pag;
				break;
			case "desarrollo_estudiantes":
				@session_start();
				$_SESSION['menu']=$pag;
				break;
			case "desarrollo_empleados":
				@session_start();
				$_SESSION['menu']=$pag;
				break;
			case "estudiante":
				@session_start();
				$_SESSION['menu']=$pag;
				break;
			case "coordinacion":
				@session_start();
				$_SESSION['menu']=$pag;
				break;
			case "familia_estudiante":
				@session_start();
				$_SESSION['menu']=$pag;
				$_SESSION['vio_men_car']="0";
				break;
			case "videos":
				@session_start();
				$_SESSION['menu']=$pag;
				break;
			case "coordinacion_actualizar_datos":
				@session_start();
				$_SESSION['menu']="usuario";
				break;
			case "administrador_sgc":
				@session_start();
				$_SESSION['menu']=$pag;
				break;
			case "servicio_social":
				@session_start();
				$_SESSION['menu']=$pag;
				break;			
		}
		$obj_pag = new frames();
		print $obj_pag->fpagina($p);
	}
} 
?>