<?php
require ("class/class.php");

@session_start();
$nom_usu = $_SESSION['nom_usu'];

date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());
$hor=date('H:i', time());

$permisos_usuario=$_POST["permisos_usuario"];
$carpeta=$_POST["carpeta"];
$directorio=$_POST["directorio"];

$urlCarpeta = $_SERVER['DOCUMENT_ROOT']."/".$carpeta;

require_once "consulta_div_carpeta.php";

$creado = "no";
$texto_html='';

$ficheros2  = scandir($urlCarpeta."/".$directorio);
foreach ($ficheros2 as $fichero){
	$path = pathinfo($fichero);
	if(($fichero!='.')&&($fichero!='..')){					
		if(is_dir($urlCarpeta."/".$directorio."/".$fichero)){
			
		}else{
			$extension = $path['extension'];
			if($extension=='log'){
				unlink($urlCarpeta."/".$directorio."/".$fichero);
			}
		}
	}
}
$tot_arc = 0;
if(rmdir($urlCarpeta."/".$directorio)){

	$ficheros2=array();
	$ficheros2  = scandir($urlCarpeta);
	
	foreach ($ficheros2 as $fichero){
		$path = pathinfo($fichero);
		if(($fichero!='.')&&($fichero!='..')){					
			if(!is_dir($urlCarpeta."/".$fichero)){
				$extension = $path['extension'];
				if($extension!='log'){
					$tot_arc++;
				}
			}else{
				$tot_arc++;
			}
		}
	}

	$creado="si";
	$usuario = false;
    if($permisos_usuario==1){
        $usuario=true;
    }
	$texto_html.=div_carpeta($carpeta,$usuario);

	$obj_bd = new data();

	$condicion = "nom='$directorio' and ubi='$carpeta'";
	$obj_bd->bd_eliminar_cond('m60t',$condicion,"no");

	$log = "[$fec, $hor, $nom_usu] carpeta =>".$carpeta."/".$directorio."\n\n";
	file_put_contents($urlCarpeta.'/log_eliminar_carpeta.log', $log,FILE_APPEND);
}
$Informacion=array("creado"=>$creado,"html"=>$texto_html,"tot_arc"=>$tot_arc);

echo json_encode($Informacion);
?>