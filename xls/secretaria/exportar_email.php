<?php
@session_start();
require('../../class_'.$_SESSION['ie'].'/sources.php');
require ("../../class/data.php");
require ("../../class/functions.php");

$obj_sou= new sources();
$obj_fun= new functions();
$var_cp=explode(";",$_REQUEST['cp']);

@session_start();
$ano=$_SESSION['ano_lec'];
$ced =$_SESSION['ced_pro'];

require_once "../excel/Classes/PHPExcel.php";
$objPHPExcel = new PHPExcel();

//Informacion del excel
$objPHPExcel->getProperties()
    ->setCreator($obj_sou->dominio)
    ->setLastModifiedBy($obj_sou->dominio)
    ->setTitle("Correos de Padres y Madres de Estudiantes")
    ->setSubject("Correos")
    ->setDescription("Documento generado con PHPExcel")
    ->setKeywords("correos electronicos")
    ->setCategory("correos");

date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());

$tituloReporte = "CORREOS ELECTRÓNICOS DE PADRES Y MADRES DE ESTUDIANTES";
$serie=$obj_fun->encrypt("correos");
$titulosColumnas = array('GRADO', 'CODIGO', 'APELLIDOS', 'NOMBRES', 'CORREO PADRE', 'REGISTRADO', 'CORREO MADRE', 'REGISTRADA', 'DOCUMENTO DE IDENTIDAD ESTUDIANTE','FECHA DE NACIMIENTO','GÉNERO');
$anchoColumnas = array('5', '15', '45', '45', '45', '20', '45', '20','45','20','20');

$objPHPExcel->setActiveSheetIndex(0);
$objDrawing = new PHPExcel_Worksheet_Drawing();
$objDrawing->setName('test_img');
$objDrawing->setDescription('test_img');
$objDrawing->setPath('../../img/logos_'.$_SESSION['ie'].'/escudo.png');
$objDrawing->setCoordinates('A1');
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
    ->mergeCells('A1:K1');

$objPHPExcel->getActiveSheet()
    ->setCellValue('A1', $tituloReporte)
    ->setCellValue('A2', $serie)
    ->setCellValue('C3', 'Año')
    ->setCellValue('D3', $ano)
    ->setCellValue('C5', 'Fecha Informe')
    ->setCellValue('D5', $fec);

$j=0;
for($i = 65; $i <= (64 + count($titulosColumnas)); $i++){
  $Col=chr($i);
  $objPHPExcel->getActiveSheet()->setCellValue($Col.'6',  $titulosColumnas[$j]);
  $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setWidth($anchoColumnas[$j]);
  $j++;
}

$estiloTituloReporte = array(
'font' => array(
    'name'      => 'Verdana',
    'bold'      => true,
    'italic'    => false,
    'strike'    => false,
    'size' =>16,
    'color'     => array(
        'rgb' => 'FFFFFF'
    )
),
'fill' => array(
  'type'  => PHPExcel_Style_Fill::FILL_SOLID,
  'color' => array(
        'rgb' => '4F6228')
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
    'type'       => PHPExcel_Style_Fill::FILL_GRADIENT_LINEAR,
    'rotation'   => 90,
    'startcolor' => array(
        'rgb' => '4F6228'
    ),
    'endcolor' => array(
        'rgb' => 'AEC879'
    )
),
'borders' => array(
    'top' => array(
        'style' => PHPExcel_Style_Border::BORDER_MEDIUM ,
        'color' => array(
            'rgb' => '143860'
        )
    ),
    'bottom' => array(
        'style' => PHPExcel_Style_Border::BORDER_MEDIUM ,
        'color' => array(
            'rgb' => '143860'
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

$objPHPExcel->getActiveSheet()->getStyle('A1:K1')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->getStyle('A6:K6')->applyFromArray($estiloTituloColumnas);
$objPHPExcel->getActiveSheet()->setSharedStyle($estiloSerie, "A2");
/*$objPHPExcel->getActiveSheet()->setSharedStyle($estiloInformacion, "A8:C100"); */       

$obj_bd1 = new data ();
$obj_bd1->bd_base_gen();
$obj_bd = new data ();
$obj_bd->bd_consultar("SELECT m10t.gru, m10t.cod_est, ape_est, nom_est, m12t.cor, m13t.cor, m10t.num_doc, m10t.fec_nac, m10t.gen, m12t.ced, m13t.ced FROM ((m10t INNER JOIN m12t ON m10t.cod_est=m12t.cod_est) INNER JOIN m13t ON m10t.cod_est=m13t.cod_est) WHERE (m10t.mat='1') and (m10t.can='') ORDER BY CAST(m10t.niv AS SIGNED), m10t.gru, m10t.ape_est, m10t.nom_est");
if ($obj_bd->numregistros>0)
{
    $j=1;
    while ($j<=($obj_bd->numregistros))
    {
        $registro = $obj_bd->bd_extraer();
        $campo[0]=$registro[0];
        $campo[1]=$registro[1];
        $campo[2]=$registro[2];
        $campo[3]=$registro[3];
        $campo[4]=$registro[4]; //correo papá
        $campo[5]="No";
        $obj_bd1->bd_consultar("SELECT ced FROM (m07t) WHERE (ced='{$registro[9]}')");
        if ($obj_bd1->numregistros>0)
        {
            $campo[5]="Sí";
        }
        $campo[6]=$registro[5]; //correo mamá
        $campo[7]="No";
        $obj_bd1->bd_consultar("SELECT ced FROM (m07t) WHERE (ced='{$registro[10]}')");
        if ($obj_bd1->numregistros>0)
        {
            $campo[7]="Sí";
        }
        $campo[8]=$registro[6]; 
        $campo[9]=$registro[7];
        $campo[10]=$registro[8];
        $fil=$j+6;
        for($i = 0; $i <= count($campo); $i++){
            $col=chr((65+$i));
            $objPHPExcel->getActiveSheet()->setCellValue($col.$fil, $campo[$i]);
        }
        $j++;
    }
}
/*$objPHPExcel->getSecurity()->setLockWindows(true);
$objPHPExcel->getSecurity()->setLockStructure(true);
$objPHPExcel->getSecurity()->setWorkbookPassword("lista");
$objPHPExcel->getActiveSheet()->getProtection()->setPassword('lista');
$objPHPExcel->getActiveSheet()->getProtection()->setSheet(true);
$objPHPExcel->getActiveSheet()->getProtection()->setSort(true);
$objPHPExcel->getActiveSheet()->getProtection()->setInsertColumns(true);
$objPHPExcel->getActiveSheet()->getProtection()->setFormatCells(true);*/        
$objPHPExcel->getActiveSheet()->getStyle('A7:H1000')->getAlignment()->setWrapText(true);

$objPHPExcel->getActiveSheet()->setTitle("Matriculados ".$ano);
//$objPHPExcel->getActiveSheet()->freezePaneByColumnAndRow(0,8); 

/***************************************************No matriculados*********************************************************/

$objPHPExcel->createSheet();
$objPHPExcel->setActiveSheetIndex(1);

$objPHPExcel->getActiveSheet()
    ->mergeCells('A1:K1');
$tituloReporte = "CORREOS ELECTRÓNICOS DE PADRES Y MADRES DE ESTUDIANTES NO MATRICULADOS";
$objPHPExcel->getActiveSheet()
    ->setCellValue('A1', $tituloReporte)
    ->setCellValue('A2', $serie)
    ->setCellValue('A3', 'Año')
    ->setCellValue('B3', $ano)
    ->setCellValue('A5', 'Fecha Informe')
    ->setCellValue('B5', $fec);

$j=0;
for($i = 65; $i <= (64 + count($titulosColumnas)); $i++){
  $Col=chr($i);
  $objPHPExcel->getActiveSheet()->setCellValue($Col.'6',  $titulosColumnas[$j]);
  $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setWidth($anchoColumnas[$j]);
  $j++;
}

$estiloTituloReporte = array(
'font' => array(
    'name'      => 'Verdana',
    'bold'      => true,
    'italic'    => false,
    'strike'    => false,
    'size' =>16,
    'color'     => array(
        'rgb' => 'FFFFFF'
    )
),
'fill' => array(
  'type'  => PHPExcel_Style_Fill::FILL_SOLID,
  'color' => array(
        'rgb' => '4F6228')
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
    'type'       => PHPExcel_Style_Fill::FILL_GRADIENT_LINEAR,
    'rotation'   => 90,
    'startcolor' => array(
        'rgb' => '4F6228'
    ),
    'endcolor' => array(
        'rgb' => 'AEC879'
    )
),
'borders' => array(
    'top' => array(
        'style' => PHPExcel_Style_Border::BORDER_MEDIUM ,
        'color' => array(
            'rgb' => '143860'
        )
    ),
    'bottom' => array(
        'style' => PHPExcel_Style_Border::BORDER_MEDIUM ,
        'color' => array(
            'rgb' => '143860'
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

$objPHPExcel->getActiveSheet()->getStyle('A1:K1')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->getStyle('A6:K6')->applyFromArray($estiloTituloColumnas);
$objPHPExcel->getActiveSheet()->setSharedStyle($estiloSerie, "A2");
/*$objPHPExcel->getActiveSheet()->setSharedStyle($estiloInformacion, "A8:C100"); */       

$obj_bd1 = new data ();
$obj_bd1->bd_base_gen();
$obj_bd = new data ();
$obj_bd->bd_consultar("SELECT m10t.gru, m10t.cod_est, ape_est, nom_est, m12t.cor, m13t.cor, m10t.num_doc, m10t.fec_nac, m10t.gen FROM ((m10t INNER JOIN m12t ON m10t.cod_est=m12t.cod_est) INNER JOIN m13t ON m10t.cod_est=m13t.cod_est) WHERE (m10t.mat='') ORDER BY CAST(m10t.niv AS SIGNED), m10t.gru, m10t.ape_est, m10t.nom_est");
if ($obj_bd->numregistros>0)
{
    $j=1;
    while ($j<=($obj_bd->numregistros))
    {
        $registro = $obj_bd->bd_extraer();
        $campo[0]=$registro[0];
        $campo[1]=$registro[1];
        $campo[2]=$registro[2];
        $campo[3]=$registro[3];
        $campo[4]=$registro[4]; //correo papá
        $campo[5]="No";
        $obj_bd1->bd_consultar("SELECT ema FROM (m07t) WHERE (ema='{$registro[4]}')");
        if ($obj_bd1->numregistros>0)
        {
            $campo[5]="Sí";
        }
        $campo[6]=$registro[5]; //correo mamá
        $campo[7]="No";
        $obj_bd1->bd_consultar("SELECT ema FROM (m07t) WHERE (ema='{$registro[5]}')");
        if ($obj_bd1->numregistros>0)
        {
            $campo[7]="Sí";
        }
        $campo[8]=$registro[6]; 
        $campo[9]=$registro[7];
        $campo[10]=$registro[8];
        $fil=$j+6;
        for($i = 0; $i <= count($campo); $i++){
            $col=chr((65+$i));
            $objPHPExcel->getActiveSheet()->setCellValue($col.$fil, $campo[$i]);
        }
        $j++;
    }
}
/*$objPHPExcel->getSecurity()->setLockWindows(true);
$objPHPExcel->getSecurity()->setLockStructure(true);
$objPHPExcel->getSecurity()->setWorkbookPassword("lista");
$objPHPExcel->getActiveSheet()->getProtection()->setPassword('lista');
$objPHPExcel->getActiveSheet()->getProtection()->setSheet(true);
$objPHPExcel->getActiveSheet()->getProtection()->setSort(true);
$objPHPExcel->getActiveSheet()->getProtection()->setInsertColumns(true);
$objPHPExcel->getActiveSheet()->getProtection()->setFormatCells(true);*/        
$objPHPExcel->getActiveSheet()->getStyle('A7:H1000')->getAlignment()->setWrapText(true);

$objPHPExcel->getActiveSheet()->setTitle("NO Matriculados ".$ano);
//$objPHPExcel->getActiveSheet()->freezePaneByColumnAndRow(0,8); 

$objPHPExcel->setActiveSheetIndex(0);
$carpeta = '../../downloads/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../downloads/secretaria/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../downloads/secretaria/'.$ced.'/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$nombre_archivo=$carpeta."Correos_".$ano.".xlsx";

/*header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
header("Content-Disposition: attachment;filename=$nombre_archivo");
header("Cache-Control: max-age=0");*/

$objWriter=PHPExcel_IOFactory::createWriter($objPHPExcel,"Excel2007");
$objWriter->save($nombre_archivo);
$response =  array(
    'op' => 'ok',
    'file' => $nombre_archivo
);    

echo json_encode($response);         

?>