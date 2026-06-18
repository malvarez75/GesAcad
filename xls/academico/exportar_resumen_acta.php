<?php

@session_start();
require('../../class_'.$_SESSION['ie'].'/sources.php');
require ("../../class/data.php");
require ("../../class/functions.php");

$obj_sou= new sources();
$obj_fun= new functions();
$var_cp=explode(";",$_REQUEST['cp']);

$per=$var_cp[0];
$gru=$var_cp[1];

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
    ->setTitle("Resumen de Reprobación")
    ->setSubject("Resumen")
    ->setDescription("Resumen de Reprobación")
    ->setKeywords("Resumen de Reprobación")
    ->setCategory("Resumen de Reprobación");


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

$tituloReporte = "ASIGNATURAS REPROBADAS ".$ano_act;
$serie=$obj_fun->encrypt("observacion");
$titulosColumnas = array('N°','CODIGO', 'APELLIDOS', 'NOMBRES','ASIGNATURAS');
$anchoColumnas = array('15', '15', '30', '30', '70');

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

$objPHPExcel->getActiveSheet()
    ->setCellValue('A1', $tituloReporte)
    ->setCellValue('A2', $serie)
    ->setCellValue('A3', 'Período')
    ->setCellValue('B3', $per)
    ->setCellValue('A4', 'Grupo')
    ->setCellValue('B4', $gru);

$j=0;
for($i = 65; $i <= 69; $i++){
  $col=chr($i);
  $objPHPExcel->getActiveSheet()->setCellValue($col.'6',  $titulosColumnas[$j]);
  $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth($anchoColumnas[$j]);
  $j++;
}
$fil=7;
$i-=1;

$objPHPExcel->getActiveSheet()->getStyle('A1:E1')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->mergeCells('A1:E1');
$objPHPExcel->getActiveSheet()->getStyle('A6:E6')->applyFromArray($estiloTituloColumnas);
$objPHPExcel->getActiveSheet()->setSharedStyle($estiloSerie, "A2");
$objPHPExcel->getActiveSheet()->setSharedStyle($estiloSerie, "C4");

$obj_bd = new data();
$obj_bd1 = new data ();
$obj_bd4 = new data ();

$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (gru='$gru') and (mat='1') and (can='') order by ape_est, nom_est");
if ($obj_bd->numregistros > 0)
{
    $k=1;
    while ($k<=($obj_bd->numregistros))
    {
        $registro = $obj_bd->bd_extraer();

        $obj_bd1->bd_consultar("SELECT v16t_".$per.".cod_asi, val_not, m04t.pro, m04t.fun_pro, m04t.gra_min, m04t.gra_max, m05t.des FROM ((v16t_".$per." INNER JOIN m05t ON v16t_".$per.".cod_asi=m05t.cod) INNER JOIN m04t ON m05t.cod_are=m04t.cod) WHERE (cod_est='$registro[0]') and (val_not<='{$_SESSION['des_baj']}') order by m05t.cod");
        if ($obj_bd1->numregistros > 0){

            $campo=array();
            $campo[0]=$k;
            $campo[1]=$registro['cod_est'];
            $campo[2]=$registro['ape_est'];
            $campo[3]=$registro['nom_est'];

            $j=1;
            while($j<=$obj_bd1->numregistros)
            {   
                $registro1=$obj_bd1->bd_extraer();
                $des=$registro1[6];

                $campo[]=$des;

                $j++;
            }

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
        }
        
        $k++;
    }
}
$objPHPExcel->getActiveSheet()->setTitle("Asignaturas");

$objPHPExcel->createSheet();
$k=1;

$tituloReporte = "ÁREAS REPROBADAS";
$serie=$obj_fun->encrypt("observacion");
$titulosColumnas = array('N°','CODIGO', 'APELLIDOS', 'NOMBRES','ÁREAS');
$anchoColumnas = array('15', '15', '30', '30', '70');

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

$objPHPExcel->getActiveSheet()
    ->setCellValue('A1', $tituloReporte)
    ->setCellValue('A2', $serie)
    ->setCellValue('A3', 'Período')
    ->setCellValue('B3', $per)
    ->setCellValue('A4', 'Grupo')
    ->setCellValue('B4', $gru);

$j=0;
for($i = 65; $i <= 69; $i++){
  $col=chr($i);
  $objPHPExcel->getActiveSheet()->setCellValue($col.'6',  $titulosColumnas[$j]);
  $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth($anchoColumnas[$j]);
  $j++;
}
$fil=7;
$i-=1;

$objPHPExcel->getActiveSheet()->getStyle('A1:E1')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->mergeCells('A1:E1');
$objPHPExcel->getActiveSheet()->getStyle('A6:E6')->applyFromArray($estiloTituloColumnas);
$objPHPExcel->getActiveSheet()->setSharedStyle($estiloSerie, "A2");
$objPHPExcel->getActiveSheet()->setSharedStyle($estiloSerie, "C4");

$obj_bd = new data();
$obj_bd1 = new data ();
$obj_bd4 = new data ();

$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (gru='$gru') and (mat='1') and (can='') order by ape_est, nom_est");
if ($obj_bd->numregistros > 0)
{
    $j=1;
    while ($j<=($obj_bd->numregistros))
    {
        $registro = $obj_bd->bd_extraer();        
        $obj_bd1->bd_consultar("SELECT v17t_".$per.".cod_are, val_not, m04t.pro, m04t.fun_pro, m04t.gra_min, m04t.gra_max, m04t.des FROM (v17t_".$per." INNER JOIN m04t ON v17t_".$per.".cod_are=m04t.cod) WHERE (cod_est='$registro[0]') and (val_not<='{$_SESSION['des_baj']}') order by m04t.cod");
        if ($obj_bd1->numregistros > 0){

            $campo=array();
            $campo[0]=$j;
            $campo[1]=$registro['cod_est'];
            $campo[2]=$registro['ape_est'];
            $campo[3]=$registro['nom_est'];

            $j=1;
            while($j<=$obj_bd1->numregistros)
            {   
                $registro1=$obj_bd1->bd_extraer();
                $des=$registro1[6];

                $campo[]=$des;

                $j++;
            }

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
        }
        
        $j++;
    }
}
$objPHPExcel->getActiveSheet()->setTitle("Areas");
$objPHPExcel->setActiveSheetIndex(0);

$carpeta = '../../downloads/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../downloads/resumen/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../downloads/resumen/'.$ced.'/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$nombre_archivo=$carpeta."Resumen_Acta_".$gru."_periodo_".$per."_".$obj_bd->ano_act.".xlsx";

$objWriter=PHPExcel_IOFactory::createWriter($objPHPExcel,"Excel2007");
$objWriter->save($nombre_archivo);
$response =  array(
    'op' => 'ok',
    'file' => $nombre_archivo
); 

echo json_encode($response);
?>