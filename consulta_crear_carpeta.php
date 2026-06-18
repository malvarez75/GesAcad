<?php
@session_start();
$nom_usu = $_SESSION['nom_usu'];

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
    $log = "[$fec, $hor, $nom_usu] carpeta =>".$carpeta."/".$directorio."/".$nueva_carpeta."\n\n";
    file_put_contents($urlCarpeta.'/'.$directorio.'/log_crear_carpeta.log', $log,FILE_APPEND);
}

$Informacion=array("creado"=>$creado,"html"=>$texto_html);

echo json_encode($Informacion);
?>