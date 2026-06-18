<?php
@session_start();
require('../../class_'.$_SESSION['ie'].'/sources.php');
require ("../../class/data.php");
require ("../../class/functions.php");

$obj_sou= new sources();
$obj_fun= new functions();

$ano=$_SESSION['ano_lec'];

require_once "../excel/Classes/PHPExcel.php";
$objPHPExcel = new PHPExcel();

//Informacion del excel
$objPHPExcel->getProperties()
    ->setCreator($obj_sou->dominio)
    ->setLastModifiedBy($obj_sou->dominio)
    ->setTitle("Hermanos menores que no están en el colegio")
    ->setSubject("Hermanos menores que no están en el colegio")
    ->setDescription("Hermanos menores que no están en el colegio")
    ->setKeywords("Hermanos menores que no están en el colegio")
    ->setCategory("listados");

$estiloInstitucion = array(
'font' => array(
    'name'  => 'Arial',
    'bold'      => true,
    'italic'    => true,
    'strike'    => false,
    'size' =>12,
    'color'     => array(
        'rgb' => 'FFFFFF'
    )
),
);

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
$estiloSerie->applyFromArray(array(
    'font' => array(
        'name'  => 'Arial',
        'color' => array(
                'rgb' => 'FFFFFF'
            )
        )
    )
);

date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());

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

$titulo="HERMANOS MENORES DE 15 AÑOS QUE NO ESTUDIAN EN LA INSTITUCIÓN - ".$ano;

$serie=$obj_fun->encrypt("listado");
$objPHPExcel->getActiveSheet()
->setCellValue('C1', ($obj_sou->nombre_organizacion))
->setCellValue('C2', ($obj_sou->nombre_organizacion2))
->setCellValue('C3', ($obj_sou->nombre_organizacion3))
->setCellValue('C4', '')
->setCellValue('A5', $titulo);

$titulosColumnas = array('CÓDIGO', 'APELLIDOS', 'NOMBRES', 'GRUPO', 'NOMBRE DEL HERMANO', 'NOMBRE DEL HERMANO');
$anchoColumnas = array('20', '20', '20', '20', '20','20');

$j=0;
for($i = 65; $i <= (64 + count($titulosColumnas)); $i++){
  $Col=chr($i);
  $objPHPExcel->getActiveSheet()->setCellValue($Col.'6',  $titulosColumnas[$j]);
  $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setWidth($anchoColumnas[$j]);
  $j++;
}
$fil=7;
$objPHPExcel->getActiveSheet()->getStyle('A6:F6')->applyFromArray($estiloTituloColumnas);

$obj_bd = new data();
$sql_gru="SELECT m10t.gru, m10t.cod_est, m10t.ape_est, m10t.nom_est, m16t.her_men1, m16t.her_men2 FROM (m10t INNER JOIN m16t ON m10t.cod_est=m16t.cod_est) WHERE (mat!='') and (can='') order by CAST(m10t.niv as SIGNED),  m10t.gru, m10t.ape_est, m10t.nom_est";
$obj_bd->bd_consultar($sql_gru);
if ($obj_bd->numregistros>0)
{
    $i=1;
    while ($i<=($obj_bd->numregistros))
    {
        $registro = $obj_bd->bd_extraer();

        if(($registro[4]!='')||($registro[5]!='')){
            $objPHPExcel->getActiveSheet()->setCellValue('A'.$fil, $registro[0]);
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$fil, $registro[1]);
            $objPHPExcel->getActiveSheet()->setCellValue('C'.$fil, $registro[2]);
            $objPHPExcel->getActiveSheet()->setCellValue('D'.$fil, $registro[3]);
            $objPHPExcel->getActiveSheet()->setCellValue('E'.$fil, $registro[4]);
            $objPHPExcel->getActiveSheet()->setCellValue('F'.$fil, $registro[5]);
            $fil++;
        }
        
        $i++;
    }    
}
$objPHPExcel->getActiveSheet()->setTitle("Hermanos");
$objPHPExcel->setActiveSheetIndex(0);
 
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
$nombre_archivo=$carpeta."Hermanos_No_Institucion_".$ano.".xlsx";

$objWriter=PHPExcel_IOFactory::createWriter($objPHPExcel,"Excel2007");
$objWriter->setIncludeCharts(TRUE);
$objWriter->save($nombre_archivo);
$response =  array(
    'op' => 'ok',
    'file' => $nombre_archivo
);    
$obj_bd->bd_desconectar();

echo json_encode($response);
?>