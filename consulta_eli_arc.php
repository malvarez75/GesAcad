<?php
require ("class/class.php");

@session_start();
$nom_usu=$_SESSION['nom_usu'];
$ced_usu = $_SESSION['ced'];

date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());
$hor=date('H:i', time());

$carpeta=$_POST["carpeta"];
$archivo=$_POST["archivo"];

$urlCarpeta = $_SERVER['DOCUMENT_ROOT']."/".$carpeta;

$response = array();
$msg_error = 0;
$ext='-';

$location = $urlCarpeta.'/'.$archivo;


if(file_exists($location)){
	unlink($location);
	$msg_error = 1;
 	require_once "consulta_div_carpeta.php";

	$texto_html=div_carpeta($carpeta);

	$response['html'] = $texto_html;
	
	$ficheros2=array();
	$ficheros2  = scandir($urlCarpeta);
	$tot_arc = 0;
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
	$response['tot_arc'] = $tot_arc;

	$obj_bd = new data();

	$condicion = "nom='$archivo' and ubi='$carpeta'";
	$obj_bd->bd_eliminar_cond('m60t',$condicion,"no");

	$log = "[$fec, $hor, $nom_usu] archivo: ".$location."\n\n";
	file_put_contents($urlCarpeta.'/log_eliminar_archivo.log', $log, FILE_APPEND);

	$matrizCarpeta = explode("/",$carpeta);
	if(isset($matrizCarpeta[2])){
        if($matrizCarpeta[2]=='procesos'){
            goto seguir;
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
                if($nom_car!=''){
                    $nom_car=substr($nom_car, 0,strlen($nom_car)-1);
                }        
            }
        }

        if(($num_doc!='')&&($nom_car!='')){
	    	$nom_arc=$archivo;
	        $est='1';
	        $usu=$ced_usu;
	        $fec_mov=date("Y-m-d H:i:s",time());

	        $sql = "SELECT * FROM m64t WHERE num_doc='$num_doc' and nom_car='$nom_car' and nom_arc='$nom_arc'";
			$obj_bd->bd_consultar($sql,"no");
	    	if($obj_bd->numregistros>0){

	    		$condicion = "num_doc='$num_doc' and nom_car='$nom_car' and nom_arc='$nom_arc'";
	    		$valores = "est='0', usu='$usu', fec_mov='$fec_mov'";
	    		$obj_bd->bd_modificar_cond('m64t',$valores,$condicion);
	    	}
		}
		seguir:
	}


}else{
 	$msg_error = 'el archivo no existe';
}
 
$response['msg_error'] = $msg_error;
echo json_encode($response);
?>