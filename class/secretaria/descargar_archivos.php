<?php
@session_start();
require('../../class_'.$_SESSION['ie'].'/sources.php');
require ("../../class/data.php");
require ("../../class/functions.php");

$obj_sou= new sources();
$obj_fun= new functions();

$var_cp=explode(";",$_REQUEST['cp']);
$cod_doc = $var_cp[0];
$gru = $var_cp[1];

$ano_mat=$_SESSION['ano_lec'];
$ced =$_SESSION['ced_pro'];

$response =  array(
        'op' => $cod_doc,
        'file' => ""
    );

$carpeta = '../../uploads/estudiantes/';
if (file_exists($carpeta)) {
    $carpeta2 = '../../downloads/';
    if (!file_exists($carpeta2)) {
      mkdir($carpeta2);
    }
    $carpeta2 = '../../downloads/archivos/';
    if (!file_exists($carpeta2)) {
      mkdir($carpeta2);
    }
    $obj_bd = new data ();
    $obj_bd->bd_base_gen();
    $obj_bd->bd_consultar("SELECT * FROM m32t where (cod='$cod_doc')");                
    if ($obj_bd->numregistros > 0){        
        $registro = $obj_bd->bd_extraer();
        $ins = $registro['ins'];
        $nom_vir = $registro['nom_vir'];

        // Creamos un instancia de la clase ZipArchive
        $zip = new ZipArchive();
        // Creamos y abrimos un archivo zip temporal
        $nombre_archivo=$carpeta2.$nom_vir.".zip";
        if (file_exists($nombre_archivo)) {
            unlink($nombre_archivo);
        }
        $zip->open($nombre_archivo,ZipArchive::CREATE);

        $obj_bd2 = new data ();
        $obj_bd2->bd_consultar("SELECT gru FROM m03t order by CAST(niv AS SIGNED), gru");             
        if ($obj_bd2->numregistros > 0){
            $j=1;
            while ($j<=$obj_bd2->numregistros){
                $registro2 = $obj_bd2->bd_extraer();
                $gru=$registro2["gru"];

                $obj_bd1 = new data ();
                $obj_bd1->bd_consultar("SELECT cod_est FROM m10t where gru='$gru' order by cod_est");             
                if ($obj_bd1->numregistros > 0){
                    // Añadimos un directorio
                    $dir = $nom_vir."_".$gru;
                    $zip->addEmptyDir($dir);        

                    $i=1;
                    while ($i<=$obj_bd1->numregistros){
                        $registro1 = $obj_bd1->bd_extraer();
                        $cod_est=$registro1["cod_est"];

                        if($ins=='1'){
                            $carpeta = "../../uploads/estudiantes/".$cod_est."/inscripcion/";
                        }else{
                            $carpeta = "../../uploads/estudiantes/".$cod_est."/matricula/".$ano_mat."/";
                        }
                        if (file_exists($carpeta)) {
                            $ficheros1  = scandir($carpeta);
                            foreach ($ficheros1 as $archivo){
                                if(!is_dir($archivo)){
                                    $path = pathinfo($archivo);
                                    if($path['filename']==$nom_vir){
                                        //Añadimos un archivo dentro del directorio que hemos creado
                                        $zip->addFile($carpeta.$path['basename'],$dir."/".$path['filename']."_".$cod_est.".".$path['extension']);
                                    }
                                }
                            }
                        }
                        $i=$i+1;
                    }
                }
                $j++;
            }
        }
        // Una vez añadido los archivos deseados cerramos el zip.
        $zip->close();

        $response =  array(
            'op' => 'ok',
            'file' => $nombre_archivo
        );    
    }
}
echo json_encode($response);        
?>