<?php
@session_start();
$nom_usu=$_SESSION['nom_usu'];

date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d H:i:s', time());

require('class_'.$_SESSION['ie'].'/sources.php');
require ("class/data.php");
require ("class/functions.php");

$permisos_usuario=$_POST["permisos_usuario"];
$carpeta=$_POST["carpeta"];
$directorio=$_POST["directorio"];
$nombre_documento=$_POST["nombre_documento"];
$codigo_documento=$_POST["codigo_documento"];
$titulo_documento=$_POST["titulo_documento"];
$version_documento=$_POST["version_documento"];
$fecha_aprobacion_documento=$_POST["fecha_aprobacion_documento"];
$fecha_revision_documento=$_POST["fecha_revision_documento"];

$nombre_documento = str_replace(
    ['á', 'é', 'í', 'ó', 'ú', 'ñ','Á', 'É', 'Í', 'Ó', 'Ú', 'Ñ', ' '],
    ['a', 'e', 'i', 'o', 'u', 'n','A', 'E', 'I', 'O', 'U', 'N', '_'],
    $nombre_documento
);

$urlCarpeta = $_SERVER['DOCUMENT_ROOT']."/".$carpeta."/".$directorio;	

$response = array();
$msg_error = 0;
$ext='-';

$obj_fun= new functions();

if(isset($_FILES['file'])){
	$total = count($_FILES['file']['name']);
	for($i=0;$i<$total;$i++){
		$nombre_archivo = $_FILES['file']['name'][$i];
		$tmp = $_FILES['file']['tmp_name'][$i];

	 	$nombre_archivo = str_replace(
		    ['á', 'é', 'í', 'ó', 'ú', 'ñ','Á', 'É', 'Í', 'Ó', 'Ú', 'Ñ', ' '],
		    ['a', 'e', 'i', 'o', 'u', 'n','A', 'E', 'I', 'O', 'U', 'N', '_'],
		    $nombre_archivo
		);

	 	/* Extension */
	 	$extension = pathinfo($nombre_archivo,PATHINFO_EXTENSION);
		$extension = strtolower($extension);

		if($total==1){
			$nombre_archivo = trim($nombre_documento)=="" ? $nombre_archivo : trim($nombre_documento).'.'.$extension;
		}

	 	$location = $carpeta."/".$directorio.'/'.$nombre_archivo;

	 	if(file_exists($location)){
	 		unlink($location);
	 	}
	 	if(!file_exists($location)){
		   	/* Upload file */
		   	if(move_uploaded_file($tmp,$location)){

		   		$obj_bd = new data();

		   		$campos = "nom_arc, nom_car, cod, tit, ver, fec_apr, fec_rev, usu, fec_cre";
				$valores = "'$nombre_archivo', '".$carpeta."/".$directorio."', '$codigo_documento', '$titulo_documento', '$version_documento', '$fecha_aprobacion_documento', '$fecha_revision_documento', '$nom_usu', '$fec'";
				
				$obj_bd->bd_insertar('m62t',$campos,$valores,"no");

				$msg_error = 1; 
				$response['path'] = $location;
				$response['name'] = $nombre_archivo;

				require_once "consulta_div_carpeta.php";

				$usuario = false;
			    if($permisos_usuario==1){
			        $usuario=true;
			    }
				$texto_html=div_carpeta($carpeta."/".$directorio,$usuario);

				$response['html'] = $texto_html;
				$response['id_carpeta'] = $carpeta."/".$directorio;
				$response['directorio'] = $directorio;

				$log = "[$fec, $nom_usu] cargar archivo: ".$location;
				if(trim($nombre_documento)!=""){
					$log .= ", origen: ".$nombre_archivo;
				}
				$log.="\n\n";
				file_put_contents($urlCarpeta.'/log_cargar_archivo.log', $log, FILE_APPEND);

		   	}else{
		   		$msg_error = 'No se pudo cargar el archivo';
		   	}
		}else{
			$msg_error = 'el archivo ya existe';
		}
	}

 }

$response['msg_error'] = $msg_error;
$response['nombre_documento'] = $nombre_documento;
echo json_encode($response);
?>