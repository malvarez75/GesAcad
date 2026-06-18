<?php
@session_start();
require('../../class_'.$_SESSION['ie'].'/sources.php');
require ("../../class/data.php");
require ("../../class/functions.php");

$obj_sou= new sources();
$obj_fun= new functions();

$ano=$_SESSION['ano_lec'];
$ced =$_SESSION['ced_pro'];


date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());

$var_cp=explode(";",$_REQUEST['cp']);
$per = $var_cp[0];

require_once "../excel/Classes/PHPExcel.php";
$objPHPExcel = new PHPExcel();

//Informacion del excel
$objPHPExcel->getProperties()
    ->setCreator($obj_sou->dominio)
    ->setLastModifiedBy($obj_sou->dominio)
    ->setTitle("Listado")
    ->setSubject("Listado")
    ->setDescription("Documento generado con PHPExcel")
    ->setKeywords("listado")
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

$objPHPExcel->getActiveSheet()->mergeCells('A1:G1');

$tituloReporte = 'CONDENSADO DE ANOTACIONES POR GRUPO '.$ano.' PERIODO '.$per;
$objPHPExcel->getActiveSheet()
    ->setCellValue('A1', $tituloReporte);


$titulosColumnas = array('', 'ANOTACIONES INDIVIDUALES', '', '', 'ANOTACIONES GRUPALES', '', '');
$anchoColumnas = array('10', '15', '15', '15', '15', '15', '15');

$j=0;
for($i = 65; $i <= (64 + count($titulosColumnas)); $i++){
  $Col=chr($i);
  $objPHPExcel->getActiveSheet()->setCellValue($Col.'6',  $titulosColumnas[$j]);
  $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setWidth($anchoColumnas[$j]);
  $j++;
}

$objPHPExcel->getActiveSheet()->mergeCells('B6:D6');
$objPHPExcel->getActiveSheet()->mergeCells('E6:G6');


$titulosColumnas = array('Grupo', 'Faltas', 'Felicitaciones', 'Otro', 'Faltas', 'Felicitaciones', 'Otro');
$anchoColumnas = array('10', '15', '15', '15', '15', '15', '15');

$j=0;
for($i = 65; $i <= (64 + count($titulosColumnas)); $i++){
  $Col=chr($i);
  $objPHPExcel->getActiveSheet()->setCellValue($Col.'7',  $titulosColumnas[$j]);
  $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setWidth($anchoColumnas[$j]);
  $j++;
}

$objPHPExcel->getActiveSheet()->getStyle('A1:G1')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->getStyle('A6:G7')->applyFromArray($estiloTituloColumnas);

if($per==1){
  $fec_ini = date('Y-m-d',strtotime($ano.'-01-01'));
}else{
  $fec_ini = $_SESSION['fin_'.($per-1)];
}
$fec_fin = $_SESSION['fin_'.$per];

$sql = "SELECT all_data.gru AS Grupo, m03t.niv AS Nivel, SUM(all_data.faltas_ind) AS 'Faltas individuales', SUM(all_data.felic_ind) AS 'Felicitaciones individuales', SUM(all_data.otros_ind) AS 'Otros individuales', SUM(all_data.faltas_gru) AS 'Faltas grupales', SUM(all_data.felic_gru) AS 'Felicitaciones grupales', SUM(all_data.otros_gru) AS 'Otros grupales' FROM (SELECT gru, COUNT(CASE WHEN cla = 1 THEN 1 END) AS faltas_ind, COUNT(CASE WHEN cla = 2 THEN 1 END) AS felic_ind, COUNT(CASE WHEN cla = 3 THEN 1 END) AS otros_ind, 0 AS faltas_gru, 0 AS felic_gru, 0 AS otros_gru FROM v08t WHERE ((fec>'$fec_ini') AND (fec<='$fec_fin')) GROUP BY gru UNION ALL SELECT gru, 0 AS faltas_ind, 0 AS felic_ind, 0 AS otros_ind, COUNT(CASE WHEN cla = 1 THEN 1 END) AS faltas_gru, COUNT(CASE WHEN cla = 2 THEN 1 END) AS felic_gru, COUNT(CASE WHEN cla = 3 THEN 1 END) AS otros_gru FROM v09t WHERE ((fec>'$fec_ini') AND (fec<='$fec_fin')) GROUP BY gru) AS all_data INNER JOIN m03t ON all_data.gru = m03t.gru GROUP BY all_data.gru, m03t.niv ORDER BY m03t.niv, all_data.gru;";


$obj_bd = new data();
$obj_bd->bd_consultar($sql);
if ($obj_bd->numregistros>0)
{
    $j=1;
    $fil=8;
    while ($j<=($obj_bd->numregistros))
    {
        $registro = $obj_bd->bd_extraer();
        
        $campo=array();
        $campo[0]=$registro[0];
        $campo[1]=$registro[2];
        $campo[2]=$registro[3];
        $campo[3]=$registro[4];
        $campo[4]=$registro[5];
        $campo[5]=$registro[6];
        $campo[6]=$registro[7];

        for($i = 0; $i <= count($campo); $i++){
            $col=chr((65+$i));
            $objPHPExcel->getActiveSheet()->setCellValue($col.$fil, $campo[$i]);
        }
        $fil++;
        $j++;
    }
}

$objPHPExcel->getActiveSheet()->setTitle("Anotaciones ".$ano);
$objPHPExcel->getActiveSheet()->freezePaneByColumnAndRow(0,8); 

$objPHPExcel->setActiveSheetIndex(0);
$carpeta = '../../downloads/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../downloads/convivencia/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../downloads/convivencia/'.$ced.'/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$nombre_archivo=$carpeta."Condensado_Anotaciones_Grupos_".$ano."_Periodo_".$per.".xlsx";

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