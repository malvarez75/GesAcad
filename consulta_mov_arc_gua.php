<?php
header('Content-Type: application/json');

// Validaciones de seguridad básicas
function sanitizePath($path) {
    // Eliminar posibles intentos de directory traversal
    $path = str_replace('../', '', $path);
    $path = str_replace('..\\', '', $path);
    return $path;
}

$var_cp = explode(";", $_POST['cp']);

@session_start();
$nom_usu=$_SESSION['nom_usu'];
$ced_usu = $_SESSION['ced'];

date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d H:i:s', time());

// Obtener datos del POST
$carpeta_origen = sanitizePath($var_cp[0] ?? '');
$carpeta_destino = sanitizePath($var_cp[1] ?? '');
$archivo = sanitizePath($var_cp[2] ?? '');

// Validar que todos los datos estén presentes
if (empty($archivo) || empty($carpeta_origen) || empty($carpeta_destino)) {
    echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
    exit;
}

// Construir rutas completas
$ruta_origen = $carpeta_origen . '/' . $archivo;
$ruta_destino = $carpeta_destino . '/' . $archivo;

// Verificar si el archivo de origen existe
if (!file_exists($ruta_origen)) {
    echo json_encode(['success' => false, 'message' => 'El archivo no existe en la ubicación original']);
    exit;
}

// Crear directorio destino si no existe
if (!file_exists($carpeta_destino)) {
    if (!mkdir($carpeta_destino)) {
        echo json_encode(['success' => false, 'message' => 'No se pudo crear el directorio destino']);
        exit;
    }
}

// Mover el archivo
if (rename($ruta_origen, $ruta_destino)) {
    require ("class/class.php");

    $obj_bd = new data();

    $condicion = "nom='$archivo' and ubi='".addslashes($carpeta_origen)."'";
    $valores = "ubi='".addslashes($carpeta_destino)."'";
    $obj_bd->bd_modificar_cond('m60t',$valores,$condicion,"no");

    $log = "[$fec, $nom_usu] archivo:".$archivo." origen:".$ruta_origen.", destino: ".$ruta_destino;
    $log.="\n\n";
    file_put_contents($carpeta_origen.'/log_mover_archivo.log', $log, FILE_APPEND);

    $log = "[$fec, $nom_usu] archivo:".$archivo." origen:".$ruta_origen.", destino: ".$ruta_destino;
    $log.="\n\n";
    file_put_contents($carpeta_destino.'/log_mover_archivo.log', $log, FILE_APPEND);

    $matrizCarpeta = explode("/",$carpeta_origen);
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

            $matrizCarpetaDestino = explode("/",$carpeta_destino);
            if(isset($matrizCarpetaDestino[2])){                                
                $nom_car_des='';
                if(isset($matrizCarpetaDestino[3])){
                    if($matrizCarpetaDestino[3]!=''){
                        $i=4;
                        while(isset($matrizCarpetaDestino[$i])){
                            if($matrizCarpetaDestino[$i]!=''){
                                $nom_car_des .= $matrizCarpetaDestino[$i]."/";
                            }
                            $i++;
                        }
                        if($nom_car_des!=''){
                            $nom_car_des=substr($nom_car_des, 0,strlen($nom_car_des)-1);
                        }             
                    }
                }
            }

            if($nom_car_des!=''){
                $sql = "SELECT * FROM m64t WHERE num_doc='$num_doc' and nom_car='$nom_car_des' and nom_arc=''";
                $obj_bd->bd_consultar($sql,"no");
                if($obj_bd->numregistros>0){
                    $condicion = "num_doc='$num_doc' and nom_car='$nom_car_des' and nom_arc=''";
                    $valores = "nom_arc='$nom_arc', usu='$usu', fec_mov='$fec_mov'";
                    $obj_bd->bd_modificar_cond('m64t',$valores,$condicion);

                    $condicion = "num_doc='$num_doc' and nom_car='$nom_car' and nom_arc='$nom_arc'";
                    $obj_bd->bd_eliminar_cond('m64t',$condicion);
                }else{
                    $sql = "SELECT * FROM m64t WHERE num_doc='$num_doc' and nom_car='$nom_car' and nom_arc='$nom_arc'";
                    $obj_bd->bd_consultar($sql,"no");
                    if($obj_bd->numregistros>0){
                        $condicion = "num_doc='$num_doc' and nom_car='$nom_car' and nom_arc='$nom_arc'";
                        $valores = "nom_car='$nom_car_des', usu='$usu', fec_mov='$fec_mov'";
                        $obj_bd->bd_modificar_cond('m64t',$valores,$condicion);

                        $sql = "SELECT * FROM m64t WHERE num_doc='$num_doc' and nom_car='$nom_car'";
                        $obj_bd->bd_consultar($sql,"no");
                        if($obj_bd->numregistros==0){
                            $campos = "tip, num_doc, nom_car, nom_arc, est, usu, fec_mov";
                            $valores = "'$tip', '$num_doc', '$nom_car', '', '$est', '$usu', '$fec_mov'";
                            $obj_bd->bd_insertar('m64t',$campos,$valores);
                        }
                    }
                }
            }
        }
        seguir:
    }


    echo json_encode(['success' => true, 'message' => 'Archivo movido correctamente']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al mover el archivo']);
}
?>