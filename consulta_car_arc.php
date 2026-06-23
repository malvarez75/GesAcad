<?php
@session_start();
$nom_usu=$_SESSION['nom_usu'];
$ced_usu = $_SESSION['ced'];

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
	for($j=0;$j<$total;$j++){
		$nombre_archivo = $_FILES['file']['name'][$j];
		$tmp = $_FILES['file']['tmp_name'][$j];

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

		   		$log = "[$fec, $nom_usu] codigo_documento =>".$codigo_documento.", titulo_documento =>".$titulo_documento.", version_documento =>".$version_documento."\n\n";
    			file_put_contents($urlCarpeta.'/log_cargar_archivo.log', $log,FILE_APPEND);

		   		$obj_bd = new data();
		   		if(isset($_POST["titulo_documento"])){
		   			if($titulo_documento!='undefined'){
				   		$campos = "nom_arc, nom_car, cod, tit, ver, fec_apr, fec_rev, usu, fec_cre";
						$valores = "'$nombre_archivo', '".$carpeta."/".$directorio."', '$codigo_documento', '$titulo_documento', '$version_documento', '$fecha_aprobacion_documento', '$fecha_revision_documento', '$nom_usu', '$fec'";
						$obj_bd->bd_insertar('m62t',$campos,$valores,"no");
					}
				}

				$log = "[$fec, $nom_usu] carpeta =>".$carpeta.", directorio =>".$directorio.", nombre_archivo =>".$nombre_archivo."\n\n";
    			file_put_contents($urlCarpeta.'/log_cargar_archivo.log', $log,FILE_APPEND);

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

				$matrizCarpeta = explode("/",$carpeta);
				if(isset($matrizCarpeta[2])){
			        if($matrizCarpeta[2]=='procesos'){
			            goto seguir;
			        }else{
					    switch ($matrizCarpeta[2]) {
					        case 'administrativo':
					            $tip='A';            
					            break;
					        case 'estudiantes':
					            $tip='E';            
					            break;
					        case 'pedagogico':
					            $tip='P';            
					            break;
					    }
					}
				    $num_doc='';
				    $nom_car='';
				    if(isset($matrizCarpeta[3])){
				        if($matrizCarpeta[3]!=''){
				            $num_doc=$matrizCarpeta[3];
				            $i=4;
				            while(isset($matrizCarpeta[$i])){
				                if($matrizCarpeta[$i]!=''){
				                    $nom_car .= $matrizCarpeta[$i]."/";
				                }
				                $i++;
				            }
				            $nom_car .= $directorio;            
				        }else{
				            if($directorio!=''){
				                $num_doc.=$directorio;
				            }
				        }
				    }else{
				        if($directorio!=''){
				            $num_doc = $directorio;
				            $nom_car = $nueva_carpeta;
				        }
				    }
				    if($num_doc!=''){
				    	$nom_arc=$nombre_archivo;
				        $est='1';
				        $usu=$ced_usu;
				        $fec_mov=date("Y-m-d H:i:s",time());

				        $sql = "SELECT * FROM m64t WHERE num_doc='$num_doc' and nom_car='$nom_car' and nom_arc=''";
						$obj_bd->bd_consultar($sql,"no");
				    	if($obj_bd->numregistros>0){
				    		$condicion = "num_doc='$num_doc' and nom_car='$nom_car'";
				    		$valores = "nom_arc='$nom_arc', usu='$usu', fec_mov='$fec_mov'";
				    		$obj_bd->bd_modificar_cond('m64t',$valores,$condicion);
				    	}else{
				    		$sql = "SELECT * FROM m64t WHERE num_doc='$num_doc' and nom_car='$nom_car' and nom_arc='$nom_arc' and est='0'";
							$obj_bd->bd_consultar($sql,"no");
					    	if($obj_bd->numregistros==0){
						        $campos = "tip, num_doc, nom_car, nom_arc, est, usu, fec_mov";
						        $valores = "'$tip', '$num_doc', '$nom_car', '$nom_arc', '$est', '$usu', '$fec_mov'";
						        $obj_bd->bd_insertar('m64t',$campos,$valores);
						    }else{
						    	$condicion = "num_doc='$num_doc' and nom_car='$nom_car' and nom_arc='$nom_arc' and est='0'";
					    		$valores = "est='1', usu='$usu', fec_mov='$fec_mov'";
					    		$obj_bd->bd_modificar_cond('m64t',$valores,$condicion);
						    }
					    }
					}
					seguir:
				}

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