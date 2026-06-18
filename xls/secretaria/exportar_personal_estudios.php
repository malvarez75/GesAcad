<?php
@session_start();
require('../../class_'.$_SESSION['ie'].'/sources.php');
require ("../../class/data.php");
require ("../../class/functions.php");

$obj_sou= new sources();
$obj_fun= new functions();

@session_start();
$ano=$_SESSION['ano_lec'];
$ced =$_SESSION['ced_pro'];

require_once "../excel/Classes/PHPExcel.php";
$objPHPExcel = new PHPExcel();

//Informacion del excel
$objPHPExcel->getProperties()
    ->setCreator($obj_sou->dominio)
    ->setLastModifiedBy($obj_sou->dominio)
    ->setTitle("Listado de Maestros")
    ->setSubject("Maestros")
    ->setDescription("Documento generado con PHPExcel")
    ->setKeywords("directorio")
    ->setCategory("maestros");

date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());

$tituloReporte="ESTUDIOS DE PERSONAL (NO MAESTROS) ".$ano;
$serie=$obj_fun->encrypt("edades");

$titulosColumnas = array('APELLIDOS', 'NOMBRES', 'DOCUMENTO', 'TIPO', 'ESTUDIO REALIZADO','INSTITUCIÓN');
$anchoColumnas = array('20', '20', '20', '20', '20', '20');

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
    ->mergeCells('A1:F1');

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

$objPHPExcel->getActiveSheet()->getStyle('A1:F1')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->getStyle('A6:F6')->applyFromArray($estiloTituloColumnas);
$objPHPExcel->getActiveSheet()->setSharedStyle($estiloSerie, "A2");
/*$objPHPExcel->getActiveSheet()->setSharedStyle($estiloInformacion, "A8:C100"); */       

$obj_bd = new data ();
$obj_bd1 = new data ();

$obj_bd->bd_consultar("SELECT ced_pro, ape_pro, nom_pro FROM m09t ORDER BY ape_pro, nom_pro");
if ($obj_bd->numregistros>0)
{
    $j=1;
    $fil=$j+6;
    while ($j<=($obj_bd->numregistros))
    {
        $registro = $obj_bd->bd_extraer();
        $ced_pro=$registro[0];
        $ape_pro=($registro[1]); 
        $nom_pro=($registro[2]); 
                    
        $tip="";
        $est="";
        $ins="";
        $obj_bd1->bd_consultar("SELECT tip, est, ins FROM m29t where (ced_pro='$ced_pro')");
        if ($obj_bd1->numregistros>0)
        {
            $k=1;
            while ($k<=$obj_bd1->numregistros)
            {
                $registro1 = $obj_bd1->bd_extraer();
                $tip=$registro1[0];
                $est=$registro1[1];
                $ins=$registro1[2];

                $campo[0]=$ape_pro;
                $campo[1]=$nom_pro;
                $campo[2]=$ced_pro;
                $campo[3]=$tip;
                $campo[4]=$est; 
                $campo[5]=$ins;

                
                for($i = 0; $i <= count($campo); $i++){
                    $col=chr((65+$i));
                    $objPHPExcel->getActiveSheet()->setCellValue($col.$fil, $campo[$i]);
                }

                $fil++;

                $k++;
            }
        }else{
            $campo[0]=$ape_pro;
            $campo[1]=$nom_pro;
            $campo[2]=$ced_pro;
            $campo[3]=$tip;
            $campo[4]=$est; 
            $campo[5]=$ins;

            for($i = 0; $i <= count($campo); $i++){
                $col=chr((65+$i));
                $objPHPExcel->getActiveSheet()->setCellValue($col.$fil, $campo[$i]);
            }
            $fil++;
        }   
        $j++;
    }
}
$objPHPExcel->getSecurity()->setLockWindows(true);
$objPHPExcel->getSecurity()->setLockStructure(true);
$objPHPExcel->getSecurity()->setWorkbookPassword("lista");
$objPHPExcel->getActiveSheet()->getProtection()->setPassword('lista');
$objPHPExcel->getActiveSheet()->getProtection()->setSheet(true);
$objPHPExcel->getActiveSheet()->getProtection()->setSort(true);
$objPHPExcel->getActiveSheet()->getProtection()->setInsertColumns(true);
$objPHPExcel->getActiveSheet()->getProtection()->setFormatCells(true);        
$objPHPExcel->getActiveSheet()->getStyle('A7:F1000')->getAlignment()->setWrapText(true);

$objPHPExcel->getActiveSheet()->setTitle("Maestros ".$ano);
$objPHPExcel->getActiveSheet()->freezePaneByColumnAndRow(0,7); 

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
$nombre_archivo=$carpeta."Estudios_Personal_".$ano.".xlsx";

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