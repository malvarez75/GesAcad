<?php
@session_start();
$nom_usu = $_SESSION['nom_usu'];
$ced_usu = $_SESSION['ced'];

require('class_'.$_SESSION['ie'].'/sources.php');
require ("class/data.php");
require ("class/functions.php");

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

	$log = "[$fec, $hor, $nom_usu] carpeta =>".$carpeta.", directorio =>".$directorio."\n\n";
	file_put_contents($urlCarpeta.'/log_eliminar_carpeta.log', $log,FILE_APPEND);

	$matrizCarpeta = explode("/",$carpeta);
	$matrizCarpeta = explode("/",$carpeta);
    if(isset($matrizCarpeta[2])){
        if($matrizCarpeta[2]=='procesos'){
            goto seguir;
        }else{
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
		                $num_doc=$directorio;
		            }
		        }
		    }else{
		        if($directorio!=''){
		            $num_doc = $directorio;
		            $nom_car = $directorio;
		        }
		    }
		    if($num_doc!=''){
		    	$obj_bd = new data();

		    	$sql = "SELECT * FROM m64t WHERE num_doc='$num_doc' and nom_car='$nom_car'";
				
				$obj_bd->bd_consultar($sql,"no");
		    	if($obj_bd->numregistros>0){

		    		$fec_mov=date("Y-m-d H:i:s",time());

		    		$condicion = "num_doc='$num_doc' and nom_car='$nom_car'";
		    		$valores = "est='0', usu='$ced_usu', fec_mov='$fec_mov'";
		    		$obj_bd->bd_modificar_cond('m64t',$valores,$condicion);
		    	}
		    }
		}
		seguir:
	}
}
$Informacion=array("creado"=>$creado,"html"=>$texto_html,"tot_arc"=>$tot_arc);

echo json_encode($Informacion);
?>