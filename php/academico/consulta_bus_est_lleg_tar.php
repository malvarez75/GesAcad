<?php
@session_start();
require('../../class_'.$_SESSION['ie'].'/sources.php');
require('../../class/functions.php');
require('../../class/data.php');

$nom_usu = $_SESSION['nom_usu'];

date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());
$hor=date('H:i', time());

if(isset($_POST["codigo"])){
    $codigo=$_POST["codigo"];

    $obj_bd = new data();
    $obj_bd->bd_consultar("select ape_est, nom_est, gru from m10t where cod_est='".$codigo."'", "no");
    $ape_est = "";
    $nom_est = "";
    $gru = "";
    $carpeta="img/";
    $archivo="sin_foto.jpg";
    if($obj_bd->numregistros>0){
        $registro = $obj_bd->bd_extraer();
        $ape_est = $registro['ape_est'];
        $nom_est = $registro['nom_est'];
        $gru = $registro['gru'];

        $carpeta="img/fotos_".$_SESSION['ie']."/";
        $archivo=$codigo.".JPG";
        if(!file_exists("../../".$carpeta.$archivo)){
            $archivo=$codigo.".jpg";
            if(!file_exists("../../".$carpeta.$archivo)){
                $carpeta="img/";
                $archivo="sin_foto.jpg";
            }
        }
    }
    $fmt = filemtime("../../".$carpeta.$archivo);
    $Informacion=array("ape_est"=>$ape_est,"nom_est"=>$nom_est,"gru"=>$gru,"carpeta"=>$carpeta,"archivo"=>$archivo,"fmt"=>$fmt);
}

if(isset($_POST["apellidos"])){
    $Informacion=array();

    $apellidos=$_POST["apellidos"];

    $obj_bd = new data();
    $obj_bd->bd_consultar("select cod_est, ape_est, nom_est, gru from m10t where ape_est like '".$apellidos."%'", "no");
    if($obj_bd->numregistros>0){
        $i=0;
        while ($i<$obj_bd->numregistros) {
            $registro = $obj_bd->bd_extraer();

            $Informacion[$i]['cod_est'] = $registro['cod_est'];
            $Informacion[$i]['ape_est'] = $registro['ape_est'];
            $Informacion[$i]['nom_est'] = $registro['nom_est'];
            $Informacion[$i]['gru'] = $registro['gru'];

            $i++;
        }
    }
}

echo json_encode($Informacion);
?>