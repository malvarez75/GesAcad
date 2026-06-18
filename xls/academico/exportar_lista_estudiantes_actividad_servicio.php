<?php

@session_start();
require('../../class_'.$_SESSION['ie'].'/sources.php');
require ("../../class/data.php");
require ("../../class/functions.php");

$obj_sou= new sources();
$obj_fun= new functions();
$var_cp=explode(";",$_REQUEST['cp']);

$id=$var_cp[0];
$per=$var_cp[1];

date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());
$ano_act=date('Y', time());

$ced =$_SESSION['ced_pro'];

require_once "../excel/Classes/PHPExcel.php";
$objPHPExcel = new PHPExcel();

//Informacion del excel
$objPHPExcel->getProperties()
    ->setCreator($obj_sou->dominio)
    ->setLastModifiedBy($obj_sou->dominio)
    ->setTitle("LISTADO DE ESTUDIANTES POR ACTIVIDAD DE SERVICIO SOCIAL")
    ->setSubject("LISTADO DE ESTUDIANTES POR ACTIVIDAD DE SERVICIO SOCIAL")
    ->setDescription("LISTADO DE ESTUDIANTES POR ACTIVIDAD DE SERVICIO SOCIAL")
    ->setKeywords("LISTADO DE ESTUDIANTES POR ACTIVIDAD DE SERVICIO SOCIAL")
    ->setCategory("LISTADO DE ESTUDIANTES POR ACTIVIDAD DE SERVICIO SOCIAL");


$estiloTituloReporte = array(
    'font' => array(
        'name'  => 'Arial',
        'bold'      => true,
        'italic'    => false,
        'strike'    => false,
        'size' =>12,
        'color'     => array(
            'rgb' => 'FFFFFF'
        )
    ),
    'fill' => array(
      'type'  => PHPExcel_Style_Fill::FILL_SOLID,
      'color' => array(
            'rgb' => '525252')
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_NONE
        )
    ),
    'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
        'rotation' => 0,
        'wrap' => TRUE
    )
);

$estiloTituloColumnas = array(
    'font' => array(
        'name'  => 'Arial',
        'bold'  => true,
        'color' => array(
            'rgb' => 'FFFFFF'
        )
    ),
    'fill' => array(
      'type'  => PHPExcel_Style_Fill::FILL_SOLID,
      'color' => array(
            'rgb' => '525252')
    ),
    'borders' => array(
        'top' => array(
            'style' => PHPExcel_Style_Border::BORDER_MEDIUM ,
            'color' => array(
                'rgb' => 'FFFFFF'
            )
        ),
        'bottom' => array(
            'style' => PHPExcel_Style_Border::BORDER_MEDIUM ,
            'color' => array(
                'rgb' => 'FFFFFF'
            )
        ),
        'left' => array(
            'style' => PHPExcel_Style_Border::BORDER_MEDIUM ,
            'color' => array(
                'rgb' => 'FFFFFF'
            )
        ),
        'right' => array(
            'style' => PHPExcel_Style_Border::BORDER_MEDIUM ,
            'color' => array(
                'rgb' => 'FFFFFF'
            )
        )
    ),
    'alignment' =>  array(
        'horizontal'=> PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        'vertical'  => PHPExcel_Style_Alignment::VERTICAL_CENTER,
        'wrap'      => TRUE
    )
);

$estiloInformacion = new PHPExcel_Style();
$estiloInformacion->applyFromArray(array(
    'font' => array(
        'name'  => 'Arial',
        'color' => array(
            'rgb' => '000000'
        )
  ),
  'fill' => array(
    'type'  => PHPExcel_Style_Fill::FILL_SOLID,
    'color' => array(
              'argb' => 'FFd9b7f4')
    ),
    'borders' => array(
        'left' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN ,
      'color' => array(
              'rgb' => '3a2a47'
            )
        )
    )
  )
);
$estiloSerie = new PHPExcel_Style();
$estiloSerie->applyFromArray(array('font' => array('name'  => 'Arial','color' => array('rgb' => 'FFFFFF'))));

$k=0;

$tituloReporte = "LISTADO DE ESTUDIANTES POR ACTIVIDAD DE SERVICIO SOCIAL ".$ano_act;
$serie=$obj_fun->encrypt("observacion");
$titulosColumnas = array('GRUPO','CODIGO', 'APELLIDOS', 'NOMBRES');
$anchoColumnas = array('15', '30', '30', '30');

$objPHPExcel->setActiveSheetIndex($k);

$objDrawing = new PHPExcel_Worksheet_Drawing();
$objDrawing->setName('test_img');
$objDrawing->setDescription('test_img');
$objDrawing->setPath('../../img/logos_'.$_SESSION['ie'].'/escudo.png');
$objDrawing->setCoordinates('F1');
$objDrawing->setOffsetX(5);
$objDrawing->setOffsetY(5);
$objDrawing->setWidth(70);
if($obj_sou->logo_width!=""){ 
    $objDrawing->setHeight(($obj_sou->logo_height/$obj_sou->logo_width*70));
}else{
    $objDrawing->setHeight(70);
} 
$objDrawing->setWorksheet($objPHPExcel->getActiveSheet());

$des_gru="";

$obj_bd = new data();
$obj_bd->bd_base_gen();

$obj_bd1 = new data ();

$obj_bd->bd_consultar("SELECT * from m63t where (cod='$id') and (cod_ins='{$_SESSION['ie']}')");
if ($obj_bd->numregistros>0)
{
    $registro = $obj_bd->bd_extraer();
    $des_gru=$registro['des'];
}

$objPHPExcel->getActiveSheet()
    ->setCellValue('A1', $tituloReporte)
    ->setCellValue('A2', $serie)
    ->setCellValue('A3', 'Descripción')
    ->setCellValue('B3', $des_gru);

$j=0;
for($i = 65; $i <= 69; $i++){
    $col=chr($i);
    if(isset($titulosColumnas[$j])){
        $objPHPExcel->getActiveSheet()->setCellValue($col.'6',  $titulosColumnas[$j]);
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth($anchoColumnas[$j]);
    }
    $j++;
}
$fil=7;
$i-=1;

$objPHPExcel->getActiveSheet()->getStyle('A1:D1')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->mergeCells('A1:D1');
$objPHPExcel->getActiveSheet()->getStyle('A6:D6')->applyFromArray($estiloTituloColumnas);
$objPHPExcel->getActiveSheet()->setSharedStyle($estiloSerie, "A2");
$objPHPExcel->getActiveSheet()->setSharedStyle($estiloSerie, "C4");


$obj_bd->bd_consultar("SELECT cod_est from m65t where (cod_act='$id') and (cod_ins='{$_SESSION['ie']}')");
if ($obj_bd->numregistros>0)
{
    $mat_est = array();
    
    $i_est = 0;
    while ($i_est<$obj_bd->numregistros) {
        $registro = $obj_bd->bd_extraer();

        $cod_est = $registro[0];

        $obj_bd1->bd_consultar("SELECT m10t.gru, m10t.ape_est, m10t.nom_est from m10t where (cod_est='$cod_est')");
        if ($obj_bd1->numregistros>0){
            $registro1 = $obj_bd1->bd_extraer();
            $gru=$registro1[0];                 
            
            $ape_est=$registro1[1];    
            $nom_est=$registro1[2];    

            $mat_est[]=array("grupo" => $gru, "codigo" => $cod_est, "apellidos" => $ape_est, "nombres" => $nom_est);
        }
        
        $i_est++;
    }

    usort($mat_est, function($a, $b) {
        return [$a['apellidos'], $a['nombres']]
             <=> [$b['apellidos'], $b['nombres']];
    });

    foreach ($mat_est as $key => $estudiante) {
        
        $campo=array();
        $campo[0]=$estudiante['grupo'];
        $campo[1]=$estudiante['codigo'];
        $campo[2]=$estudiante['apellidos'];
        $campo[3]=$estudiante['nombres'];

        $pr="";
        $i = 65;
        for($j=0; $j < (count($campo)); $j++){
          $Col=chr($i);
          $Col=$pr.$Col;
          $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $campo[$j]);
          $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
          $i++;
          if($Col=="Z"){
            $pr="A";
            $i=65;
          }
        }
        $fil++;
        
        $k++;
    }
}
$objPHPExcel->getActiveSheet()->setTitle("Grupo");

$carpeta = '../../downloads/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../downloads/valoraciones/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../downloads/valoraciones/'.$ced.'/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$nombre_archivo=$carpeta.$obj_fun->quitar_tildes($des_gru)."_periodo_".$per."_".$obj_bd->ano_act.".xlsx";

$objWriter=PHPExcel_IOFactory::createWriter($objPHPExcel,"Excel2007");
$objWriter->save($nombre_archivo);
$response =  array(
    'op' => 'ok',
    'file' => $nombre_archivo
); 

echo json_encode($response);
?>