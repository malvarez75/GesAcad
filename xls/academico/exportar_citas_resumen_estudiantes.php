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
$sec = $var_cp[1];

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

$tituloReporte = 'RESUMEN DE CITACIONES POR ESTUDIANTE Y POR ASIGNATURA '.$ano.' PERIODO '.$per;
$titulosColumnas = array('Grupo', 'Código', 'Estudiante', 'Asignatura', 'Citas Creadas', 'Atendidas', 'No Atendidas');
$anchoColumnas = array('10', '10', '40', '40', '15', '15', '15');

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

$objPHPExcel->getActiveSheet()
    ->setCellValue('A1', $tituloReporte);

$j=0;
for($i = 65; $i <= (64 + count($titulosColumnas)); $i++){
  $Col=chr($i);
  $objPHPExcel->getActiveSheet()->setCellValue($Col.'6',  $titulosColumnas[$j]);
  $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setWidth($anchoColumnas[$j]);
  $j++;
}

$objPHPExcel->getActiveSheet()->getStyle('A1:G1')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->getStyle('A6:G6')->applyFromArray($estiloTituloColumnas);

switch ($sec) {
  case '1':
    $gra_inf = -4;
    $gra_max = 2;
    break;
  case '2':
    $gra_inf = 3;
    $gra_max = 5;
    break;
  case '3':
    $gra_inf = 6;
    $gra_max = 8;
    break;
  case '4':
    $gra_inf = 9;
    $gra_max = 11;
    break;
}

if($per==1){
  $fec_ini = date('Y-m-d',strtotime($ano.'-01-01'));
}else{
  $fec_ini = $_SESSION['fin_'.($per-1)];
}
$fec_fin = $_SESSION['fin_'.$per];

$sql = "SELECT m03t.niv AS Nivel, m10t.gru AS Grupo, m10t.cod_est AS 'Código de estudiante', CONCAT(m10t.nom_est, ' ', m10t.ape_est) AS 'Nombre y apellidos', COALESCE((SELECT des FROM m05t WHERE cod = v11t.cod_asi), CASE v11t.cod_asi WHEN 100 THEN 'Coordinacion de Convivencia' WHEN 102 THEN 'Coordinacion Academica' WHEN 103 THEN 'Rectoria' WHEN 104 THEN 'Coordinacion de Admisiones' WHEN 105 THEN 'Coordinacion de Pastoral y Desarrollo Humano' ELSE CONCAT('Asignatura ', v11t.cod_asi) END) AS 'Nombre de Asignatura', COUNT(v11t.cod_est) AS 'Número de veces que realizó cita', SUM(CASE WHEN v11t.est = 1 THEN 1 ELSE 0 END) AS 'Número de citas atendidas', SUM(CASE WHEN v11t.est = 0 THEN 1 ELSE 0 END) AS 'Número de citas no atendidas' FROM v11t INNER JOIN m10t ON v11t.cod_est = m10t.cod_est INNER JOIN m03t ON m10t.gru = m03t.gru WHERE m03t.niv BETWEEN '$gra_inf' AND '$gra_max' AND ((v11t.fec_cit>'$fec_ini') AND (v11t.fec_cit<='$fec_fin')) GROUP BY m03t.niv, m10t.gru, m10t.cod_est, m10t.nom_est, m10t.ape_est, v11t.cod_asi ORDER BY m03t.niv, m10t.gru, m10t.cod_est;";


$obj_bd = new data();
$obj_bd->bd_consultar($sql);
if ($obj_bd->numregistros>0)
{
    $j=1;
    $fil=7;
    while ($j<=($obj_bd->numregistros))
    {
        $registro = $obj_bd->bd_extraer();
        
        $campo=array();
        $campo[0]=$registro[1];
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

$objPHPExcel->getActiveSheet()->setTitle("Citas ".$ano);
$objPHPExcel->getActiveSheet()->freezePaneByColumnAndRow(0,7); 

$objPHPExcel->setActiveSheetIndex(0);
$carpeta = '../../downloads/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../downloads/academico/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../downloads/academico/'.$ced.'/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$nombre_archivo=$carpeta."Resumen_Citas_estudiantes_".$ano."_Periodo_".$per."_Grados_".$gra_inf."_".$gra_max.".xlsx";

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