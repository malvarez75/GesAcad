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
$nueva_carpeta=$_POST["nueva_carpeta"];

$nueva_carpeta = str_replace(
    ['á', 'é', 'í', 'ó', 'ú', 'ñ','Á', 'É', 'Í', 'Ó', 'Ú', 'Ñ', ' '],
    ['a', 'e', 'i', 'o', 'u', 'n','A', 'E', 'I', 'O', 'U', 'N', '_'],
    $nueva_carpeta
);

$urlCarpeta = $_SERVER['DOCUMENT_ROOT']."/".$carpeta;

require_once "consulta_div_carpeta.php";

$creado = "no";
$texto_html='';

if(mkdir($urlCarpeta."/".$directorio."/".$nueva_carpeta)){
	$creado="si";
    $usuario = false;
    if($permisos_usuario==1){
        $usuario=true;
    }
	$texto_html.=div_carpeta($carpeta."/".$directorio,$usuario);
    $log = "[$fec, $hor, $nom_usu] carpeta =>".$carpeta.", directorio =>".$directorio.", nueva_carpeta =>".$nueva_carpeta."\n\n";
    file_put_contents($urlCarpeta.'/'.$directorio.'/log_crear_carpeta.log', $log,FILE_APPEND);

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
                $nom_car .= $directorio."/".$nueva_carpeta;            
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

            $obj_bd = new data();

            $nom_arc='';
            $est='1';
            $usu=$ced_usu;
            $fec_mov=date("Y-m-d H:i:s",time());

            $sql = "SELECT * FROM m64t WHERE num_doc='$num_doc' and nom_car='$nom_car' and est='0'";
            $obj_bd->bd_consultar($sql,"no");
            if($obj_bd->numregistros>0){
                $condicion = "num_doc='$num_doc' and nom_car='$nom_car' and est='0'";
                $valores = "est='1', usu='$usu', fec_mov='$fec_mov'";
                $obj_bd->bd_modificar_cond('m64t',$valores,$condicion);
            }else{
                $campos = "tip, num_doc, nom_car, nom_arc, est, usu, fec_mov";
                $valores = "'$tip', '$num_doc', '$nom_car', '$nom_arc', '$est', '$usu', '$fec_mov'";
                $obj_bd->bd_insertar('m64t',$campos,$valores);
            }
        }
        seguir:
    }
}

$Informacion=array("creado"=>$creado,"html"=>$texto_html);

echo json_encode($Informacion);
?>