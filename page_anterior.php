<?php
require("class/class.php"); 
$obj_fun = new functions();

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
						if ($_SESSION['fec_act']<$fec_act_pla){
							
							print "<script type='text/javascript'>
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
										if(es_firefox.substring(0, 7)==='Firefox'){
											alert('LEA CON ATENCIÓN!!\\n\\n La plataforma ha tenido una actualización, por favor actualice su dispositivo recargando la página con la tecla F5.');
										}else{
											alert('LEA CON ATENCIÓN!!\\n\\n La plataforma ha tenido una actualización, para actualizar su dispositivo elimine TODO el historial de navegación y pulse la tecla F5.');
										}					
									</script>";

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
					if($usu!="admin"){
						if($usu!="Coordinador académico"){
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
					}
				}
			}
		}
	}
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
		case "desarrollo":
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
	}

	$obj_pag = new frames();
	print $obj_pag->fpagina($p);
} 
?>