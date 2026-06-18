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
    ->setTitle("Barrios Estudiantes")
    ->setSubject("Barrios Estudiantes")
    ->setDescription("Barrios o Sectores donde viven los estudiantes")
    ->setKeywords("barrio sector estudiantes")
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

$titulo="BARRIOS O SECTORES DE RESIDENCIA DE ESTUDIANTES ".$ano;

$serie=$obj_fun->encrypt("listado");
$objPHPExcel->getActiveSheet()
->setCellValue('C1', ($obj_sou->nombre_organizacion))
->setCellValue('C2', ($obj_sou->nombre_organizacion2))
->setCellValue('C3', ($obj_sou->nombre_organizacion3))
->setCellValue('C4', '')
->setCellValue('A5', $titulo);

$titulosColumnas = array('CIUDAD', 'BARRIO / SECTOR', 'CANTIDAD ESTUDIANTES');
$anchoColumnas = array('20', '20', '20');

$j=0;
for($i = 65; $i <= (64 + count($titulosColumnas)); $i++){
  $Col=chr($i);
  $objPHPExcel->getActiveSheet()->setCellValue($Col.'6',  $titulosColumnas[$j]);
  $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setWidth($anchoColumnas[$j]);
  $j++;
}

$objPHPExcel->getActiveSheet()->getStyle('A6:C6')->applyFromArray($estiloTituloColumnas);

$obj_bd = new data();
$obj_bd1 = new data();
$obj_bd1->bd_base_gen();

$sql_gru="SELECT ciu_dir, bar, count(cod_est) FROM m10t WHERE (mat!='') and (can='') GROUP BY ciu_dir, bar order by ciu_dir, bar";
$obj_bd->bd_consultar($sql_gru);
if ($obj_bd->numregistros>0)
{
    $mat_ciu=array();
    $mat_bar=array();
    $mat_n_est=array();
    $i=1;
    while ($i<=($obj_bd->numregistros))
    {
        $registro = $obj_bd->bd_extraer();

        if($registro[0]=='-1'){
            $mat_ciu[]="No Reporta";
            $mat_bar[]=$registro[1];
            $mat_n_est[]=$registro[2];
        }else{
            if($registro[0]==''){
                $mat_ciu[]="No registra";
                $mat_bar[]=$registro[1];
                $mat_n_est[]=$registro[2];
            }else{
                $sql1="SELECT des FROM m24t WHERE (cod='".$registro[0]."')";
                $obj_bd1->bd_consultar($sql1);
                if ($obj_bd1->numregistros>0)
                {
                    $registro1 = $obj_bd1->bd_extraer();
                    $mat_ciu[]=$registro1[0];
                    $mat_bar[]=$registro[1];
                    $mat_n_est[]=$registro[2];
                }else{
                    $mat_ciu[]=$registro[0];
                    $mat_bar[]=$registro[1];
                    $mat_n_est[]=$registro[2];
                }
            }
        }
        
        $i++;
    }

    //array_multisort($mat_ciu,$mat_bar,$mat_n_est);

    $i=1;
    $aux_gru="";
    $dir_cur="";
    $ult_dir_cur="";
    $fil = 7;
    for ($i=0; $i <count($mat_ciu) ; $i++) { 
        $ciu_dir=$mat_ciu[$i];
        $bar=$mat_bar[$i];
        $can_est=$mat_n_est[$i];

        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fil, $ciu_dir);
        $objPHPExcel->getActiveSheet()->setCellValue('B'.$fil, $bar);
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$fil, $can_est); 
        
        $fil++;
                 
    }
}
$objPHPExcel->getActiveSheet()->setTitle("Resumen");

$objPHPExcel->createSheet();
$objPHPExcel->setActiveSheetIndex(1);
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

$titulo="BARRIOS O SECTORES DE RESIDENCIA DE ESTUDIANTES ".$ano;

$serie=$obj_fun->encrypt("listado");
$objPHPExcel->getActiveSheet()
->setCellValue('C1', ($obj_sou->nombre_organizacion))
->setCellValue('C2', ($obj_sou->nombre_organizacion2))
->setCellValue('C3', ($obj_sou->nombre_organizacion3))
->setCellValue('C4', '')
->setCellValue('A5', $titulo);

$titulosColumnas = array('CIUDAD', 'BARRIO / SECTOR', 'CÓDIGO', 'APELLIDOS', 'NOMBRES', 'GRUPO');
$anchoColumnas = array('20', '20', '20', '20', '20', '20');

$j=0;
for($i = 65; $i <= (64 + count($titulosColumnas)); $i++){
  $Col=chr($i);
  $objPHPExcel->getActiveSheet()->setCellValue($Col.'6',  $titulosColumnas[$j]);
  $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setWidth($anchoColumnas[$j]);
  $j++;
}

$objPHPExcel->getActiveSheet()->getStyle('A6:F6')->applyFromArray($estiloTituloColumnas);

$obj_bd = new data();
$obj_bd1 = new data();
$obj_bd1->bd_base_gen();

$sql_gru="SELECT ciu_dir, bar, cod_est, ape_est, nom_est, gru FROM m10t WHERE (mat!='') and (can='') order by ciu_dir, bar, ape_est, nom_est";
$obj_bd->bd_consultar($sql_gru);
if ($obj_bd->numregistros>0)
{
    $mat_ciu=array();
    $mat_bar=array();
    $mat_cod_est=array();
    $mat_ape_est=array();
    $mat_nom_est=array();
    $mat_gru=array();
    $i=1;
    while ($i<=($obj_bd->numregistros))
    {
        $registro = $obj_bd->bd_extraer();

        if($registro[0]=='-1'){
            $mat_ciu[]="No Reporta";
            $mat_bar[]=$registro[1];
            $mat_cod_est[]=$registro[2];
            $mat_ape_est[]=$registro[3];
            $mat_nom_est[]=$registro[4];
            $mat_gru[]=$registro[5];
        }else{
            if($registro[0]==''){
                $mat_ciu[]="No registra";
                $mat_bar[]=$registro[1];
                $mat_cod_est[]=$registro[2];
                $mat_ape_est[]=$registro[3];
                $mat_nom_est[]=$registro[4];
                $mat_gru[]=$registro[5];
            }else{
                $sql1="SELECT des FROM m24t WHERE (cod='".$registro[0]."')";
                $obj_bd1->bd_consultar($sql1);
                if ($obj_bd1->numregistros>0)
                {
                    $registro1 = $obj_bd1->bd_extraer();
                    $mat_ciu[]=$registro1[0];
                    $mat_bar[]=$registro[1];
                    $mat_cod_est[]=$registro[2];
                    $mat_ape_est[]=$registro[3];
                    $mat_nom_est[]=$registro[4];
                    $mat_gru[]=$registro[5];
                }else{
                    $mat_ciu[]=$registro[0];
                    $mat_bar[]=$registro[1];
                    $mat_cod_est[]=$registro[2];
                    $mat_ape_est[]=$registro[3];
                    $mat_nom_est[]=$registro[4];
                    $mat_gru[]=$registro[5];
                }
            }
        }
        
        $i++;
    }

    array_multisort($mat_ciu,$mat_bar,$mat_cod_est,$mat_ape_est,$mat_nom_est,$mat_gru);

    $i=1;
    $aux_gru="";
    $dir_cur="";
    $ult_dir_cur="";
    $fil = 7;
    for ($i=0; $i <count($mat_ciu) ; $i++) { 
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fil, $mat_ciu[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue('B'.$fil, $mat_bar[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$fil, $mat_cod_est[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fil, $mat_ape_est[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fil, $mat_nom_est[$i]); 
        $objPHPExcel->getActiveSheet()->setCellValue('F'.$fil, $mat_gru[$i]);
        $fil++;
                 
    }
}
$objPHPExcel->getActiveSheet()->setTitle("Estudiantes");
$objPHPExcel->setActiveSheetIndex(0);

PHPExcel_Shared_Font::setAutoSizeMethod(PHPExcel_Shared_Font::AUTOSIZE_METHOD_EXACT);
// Iterating all the sheets

foreach ($objPHPExcel->getAllSheets() as $sheet) {
    // Iterating through all the columns
    // The after Z column problem is solved by using numeric columns; thanks to the columnIndexFromString method
    for ($col = 0; $col <= PHPExcel_Cell::columnIndexFromString($sheet->getHighestDataColumn()); $col++) {
        $sheet->getColumnDimensionByColumn($col)->setAutoSize(true);
    }
}
 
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
$nombre_archivo=$carpeta."Barrios_Sectores_".$ano.".xlsx";

$objWriter=PHPExcel_IOFactory::createWriter($objPHPExcel,"Excel2007");
$objWriter->setIncludeCharts(TRUE);
$objWriter->save($nombre_archivo);
$response =  array(
    'op' => 'ok',
    'file' => $nombre_archivo
);    
$obj_bd->bd_desconectar();
$obj_bd1->bd_desconectar();

echo json_encode($response);
?>