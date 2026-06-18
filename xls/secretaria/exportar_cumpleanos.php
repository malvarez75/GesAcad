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

if (strpos(@ini_get('disable_functions'), 'set_time_limit') === false) {
    @set_time_limit(3600);
}

require_once "../excel/Classes/PHPExcel.php";
$objPHPExcel = new PHPExcel();

//Informacion del excel
$objPHPExcel->getProperties()
    ->setCreator($obj_sou->dominio)
    ->setLastModifiedBy($obj_sou->dominio)
    ->setTitle("Cumpleaños")
    ->setSubject("Cumpleaños")
    ->setDescription("Cumpleaños")
    ->setKeywords("Cumpleaños")
    ->setCategory("informes");

$estiloTituloReporte = array(
'font' => array(
    'name'      => 'Verdana',
    'bold'      => true,
    'italic'    => false,
    'strike'    => false,
    'size' =>12,
    'color'     => array(
        'rgb' => '000000'
    )
),
'alignment' => array(
    'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_RIGHT,
    'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
    'rotation' => 0,
    'wrap' => TRUE
)
);

$estilosubTituloReporte = array(
'font' => array(
    'name'      => 'Verdana',
    'bold'      => true,
    'italic'    => false,
    'strike'    => false,
    'size' =>18,
    'color'     => array(
        'rgb' => '000000'
    )
),
'fill' => array(
  'type'  => PHPExcel_Style_Fill::FILL_SOLID,
  'color' => array(
        'rgb' => '99CCFF')
),
'borders' => array(
    'allborders' => array(
        'style' => PHPExcel_Style_Border::BORDER_THIN ,
        'color' => array(
            'rgb' => '000000'
        )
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
    'name'      => 'Verdana',
    'bold'      => true,
    'italic'    => false,
    'strike'    => false,
    'size' =>10,
    'color'     => array(
        'rgb' => '000000'
    )
),
'fill' => array(
  'type'  => PHPExcel_Style_Fill::FILL_SOLID,
  'color' => array(
        'rgb' => '99CCFF')
),
'borders' => array(
    'allborders' => array(
        'style' => PHPExcel_Style_Border::BORDER_THIN ,
        'color' => array(
            'rgb' => '000000'
        )
    )
),
'alignment' => array(
    'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
    'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
    'rotation' => 0,
    'wrap' => false
)
);

$estiloinformacion = array(
'font' => array(
    'name'      => 'Verdana',
    'bold'      => false,
    'italic'    => false,
    'strike'    => false,
    'size' =>10,
    'color'     => array(
        'rgb' => '000000'
    )
),
'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_NONE ,
      'color' => array(
              'rgb' => '000000'
            )
        )
    )

);

date_default_timezone_set("America/Bogota");
$hor=date('H:i', time());
$fec=date('Y-m-d', time());

$tituloReporte='FECHAS DE CUMPLEAÑOS MAESTROS Y PERSONAL PEDAGÓGICO '.$_SESSION['ano_lec'];

$objPHPExcel->createSheet(0);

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

$objPHPExcel->getActiveSheet()->setShowGridlines(true);
$objPHPExcel->getActiveSheet()
    ->setCellValue('A1', $obj_sou->nombre_organizacion)
    ->setCellValue('A2', $obj_sou->nombre_organizacion2)
    ->setCellValue('A3', $obj_sou->nombre_organizacion3)
    ->setCellValue('A4', $tituloReporte);
$fil=6;
$titulosColumnas = array();
$titulosColumnas[] = 'N°';
$titulosColumnas[] = 'MES';
$titulosColumnas[] = 'DÍA';
$titulosColumnas[] = 'CÉDULA';
$titulosColumnas[] = 'APELLIDOS';
$titulosColumnas[] = 'NOMBRES';
$titulosColumnas[] = 'SECCION';

$pr="";
$i = 65;
for($j=0; $j < (count($titulosColumnas)); $j++){
  $Col=chr($i);
  $Col=$pr.$Col;
  $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $titulosColumnas[$j]);
  $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
  $i++;
  if($Col=="Z"){
    $pr="A";
    $i=65;
  }
}

$fil++;

$objPHPExcel->getActiveSheet()->getStyle('A1:G1')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->mergeCells('A1:G1');
$objPHPExcel->getActiveSheet()->getStyle('A2:G2')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->mergeCells('A2:G2');
$objPHPExcel->getActiveSheet()->getStyle('A3:G3')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->mergeCells('A3:G3');
$objPHPExcel->getActiveSheet()->getStyle('A4:G4')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->mergeCells('A4:G4');
$objPHPExcel->getActiveSheet()->getStyle('A6:G6')->applyFromArray($estiloTituloColumnas);

$obj_bd = new data ();
$obj_bd1 = new data ();

$listado=array();

$sql="SELECT ced_pro, fec_nac, ape_pro, nom_pro, sec, day(fec_nac) as dia, month(fec_nac) as mes, year(fec_nac) as ano from m02t order by mes, day(fec_nac), ape_pro, nom_pro";
$obj_bd->bd_consultar($sql,"No");
if($obj_bd->numregistros>0){
    $m=0;
    $n=1;
    while($m<$obj_bd->numregistros) 
    {
        $registro = $obj_bd->bd_extraer();
        
        $ced_pro=$registro[0];
        $mes_nac=$obj_fun->mes_texto(date("m",strtotime($registro[1])));              
        $fec_nac=date("d",strtotime($registro[1]));
        $ape_pro=$registro[2]; 
        $nom_pro=$registro[3]; 
        $sec=$registro[4];
        switch ($sec) {
            case '0':
                $seccion="Preescolar a 5°";
                break;
            case '1':
                $seccion="6° a 11°";
                break;
            case '2':
                $seccion="Preescolar a 11°";
                break;
        }
        $campo = array();
        $campo[0]=$n;
        $campo[1]=$mes_nac;
        $campo[2]=$fec_nac;
        $campo[3]=$ced_pro;
        $campo[4]=$ape_pro;
        $campo[5]=$nom_pro;
        $campo[6]=$seccion;
        $campo[7]=$registro[6];

        $listado[]=$campo;
        
        $pr="";
        $i = 65;
        for($k = 0; $k < count($campo)-1; $k++){
            $Col=chr($i);
            $Col=$pr.$Col;
            $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $campo[$k]);
            $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
            $i++;
            if($Col=="Z"){
                $pr="A";
                $i=65;
            }
        }
        $fil++;
        $n++;

        $objPHPExcel->getActiveSheet()->setTitle('PEDAGÓGICO');

        $m++;
    }
}

$tituloReporte='FECHAS DE CUMPLEAÑOS PERSONAL ADMINISTRATIVO Y DE SERVICIOS '.$_SESSION['ano_lec'];

$objPHPExcel->createSheet(1);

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

$objPHPExcel->getActiveSheet()->setShowGridlines(true);
$objPHPExcel->getActiveSheet()
    ->setCellValue('A1', $obj_sou->nombre_organizacion)
    ->setCellValue('A2', $obj_sou->nombre_organizacion2)
    ->setCellValue('A3', $obj_sou->nombre_organizacion3)
    ->setCellValue('A4', $tituloReporte);
$fil=6;
$titulosColumnas = array();
$titulosColumnas[] = 'N°';
$titulosColumnas[] = 'MES';
$titulosColumnas[] = 'DÍA';
$titulosColumnas[] = 'CÉDULA';
$titulosColumnas[] = 'APELLIDOS';
$titulosColumnas[] = 'NOMBRES';
$titulosColumnas[] = 'CARGO';

$pr="";
$i = 65;
for($j=0; $j < (count($titulosColumnas)); $j++){
  $Col=chr($i);
  $Col=$pr.$Col;
  $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $titulosColumnas[$j]);
  $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
  $i++;
  if($Col=="Z"){
    $pr="A";
    $i=65;
  }
}

$fil++;

$objPHPExcel->getActiveSheet()->getStyle('A1:G1')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->mergeCells('A1:G1');
$objPHPExcel->getActiveSheet()->getStyle('A2:G2')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->mergeCells('A2:G2');
$objPHPExcel->getActiveSheet()->getStyle('A3:G3')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->mergeCells('A3:G3');
$objPHPExcel->getActiveSheet()->getStyle('A4:G4')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->mergeCells('A4:G4');
$objPHPExcel->getActiveSheet()->getStyle('A6:G6')->applyFromArray($estiloTituloColumnas);

$obj_bd = new data ();
$obj_bd1 = new data ();

$sql="SELECT ced_pro, fec_nac, ape_pro, nom_pro, day(fec_nac) as dia, month(fec_nac) as mes, year(fec_nac) as ano from m09t order by mes, day(fec_nac), ape_pro, nom_pro";
$obj_bd->bd_consultar($sql,"No");
if($obj_bd->numregistros>0){
    $m=0;
    $n=1;
    while($m<$obj_bd->numregistros) 
    {
        $registro = $obj_bd->bd_extraer();
        $ced_pro=$registro[0];
        $mes_nac=$obj_fun->mes_texto(date("m",strtotime($registro[1])));              
        $fec_nac=date("d",strtotime($registro[1]));
        $ape_pro=$registro[2]; 
        $nom_pro=$registro[3]; 
        $cargo="";
        $obj_bd1->bd_consultar("SELECT car from m28t where ced_pro='$ced_pro'");
        if ($obj_bd1->numregistros>0){
            $registro1 = $obj_bd1->bd_extraer();    
            $cargo=utf8_decode($registro1[0]);
        }

        $campo = array();
        $campo[0]=$n;
        $campo[1]=$mes_nac;
        $campo[2]=$fec_nac;
        $campo[3]=$ced_pro;
        $campo[4]=$ape_pro;
        $campo[5]=$nom_pro;
        $campo[6]=$cargo;
        $campo[7]=$registro[5];

        $listado[]=$campo;
        
        $pr="";
        $i = 65;
        for($k = 0; $k < count($campo)-1; $k++){
            $Col=chr($i);
            $Col=$pr.$Col;
            $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $campo[$k]);
            $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
            $i++;
            if($Col=="Z"){
                $pr="A";
                $i=65;
            }
        }
        $fil++;
        $n++;

        $objPHPExcel->getActiveSheet()->setTitle('ADMINISTRATIVOS');

        $m++;
    }
}


if(!empty($listado)){
    $vector1=array();
    $vector2=array();
    $vector3=array();
    $vector4=array();
    foreach ($listado as $key => $fila) 
    {
      $vector1[$key]  = $fila[7]; // ordenar por mes
      $vector2[$key]  = $fila[2]; // ordenar por día
      $vector3[$key]  = $fila[4]; // ordenar por apellido
      $vector4[$key]  = $fila[5]; // ordenar por nombre
    }
    array_multisort($vector1, SORT_ASC,$vector2, SORT_ASC,$vector3, SORT_ASC,$vector4, SORT_ASC, $listado);

    $obj_bd->numregistros=count($listado);

    $tituloReporte='FECHAS DE CUMPLEAÑOS TODO EL PERSONAL '.$_SESSION['ano_lec'];

    $objPHPExcel->createSheet(2);

    $objPHPExcel->setActiveSheetIndex(2);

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

    $objPHPExcel->getActiveSheet()->setShowGridlines(true);
    $objPHPExcel->getActiveSheet()
        ->setCellValue('A1', $obj_sou->nombre_organizacion)
        ->setCellValue('A2', $obj_sou->nombre_organizacion2)
        ->setCellValue('A3', $obj_sou->nombre_organizacion3)
        ->setCellValue('A4', $tituloReporte);
    $fil=6;
    $titulosColumnas = array();
    $titulosColumnas[] = 'N°';
    $titulosColumnas[] = 'MES';
    $titulosColumnas[] = 'DÍA';
    $titulosColumnas[] = 'CÉDULA';
    $titulosColumnas[] = 'APELLIDOS';
    $titulosColumnas[] = 'NOMBRES';
    $titulosColumnas[] = 'CARGO / SECCION';

    $pr="";
    $i = 65;
    for($j=0; $j < (count($titulosColumnas)); $j++){
      $Col=chr($i);
      $Col=$pr.$Col;
      $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $titulosColumnas[$j]);
      $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
      $i++;
      if($Col=="Z"){
        $pr="A";
        $i=65;
      }
    }

    $fil++;

    $objPHPExcel->getActiveSheet()->getStyle('A1:G1')->applyFromArray($estiloTituloReporte);
    $objPHPExcel->getActiveSheet()->mergeCells('A1:G1');
    $objPHPExcel->getActiveSheet()->getStyle('A2:G2')->applyFromArray($estiloTituloReporte);
    $objPHPExcel->getActiveSheet()->mergeCells('A2:G2');
    $objPHPExcel->getActiveSheet()->getStyle('A3:G3')->applyFromArray($estiloTituloReporte);
    $objPHPExcel->getActiveSheet()->mergeCells('A3:G3');
    $objPHPExcel->getActiveSheet()->getStyle('A4:G4')->applyFromArray($estiloTituloReporte);
    $objPHPExcel->getActiveSheet()->mergeCells('A4:G4');
    $objPHPExcel->getActiveSheet()->getStyle('A6:G6')->applyFromArray($estiloTituloColumnas);

    if($obj_bd->numregistros>0){
        $m=0;
        $n=1;
        while($m<$obj_bd->numregistros) 
        {
            $registro=$listado[$m];
            
            $campo = array();
            $campo[0]=$n;
            for ($c=1; $c <=6; $c++) { 
                $campo[$c]=$registro[$c];
            }

            $pr="";
            $i = 65;
            for($k = 0; $k < count($campo); $k++){
                $Col=chr($i);
                $Col=$pr.$Col;
                $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $campo[$k]);
                $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
                $i++;
                if($Col=="Z"){
                    $pr="A";
                    $i=65;
                }
            }
            $fil++;
            $n++;

            $objPHPExcel->getActiveSheet()->setTitle('TODOS');

            $m++;
        }
    }

}


$obj_bd->bd_desconectar();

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
$nombre_archivo=$carpeta."Cumpleanos_".$ano.".xlsx";

if(file_exists($carpeta.$nombre_archivo)){
    unlink($carpeta.$nombre_archivo);
}

$objWriter=PHPExcel_IOFactory::createWriter($objPHPExcel,"Excel2007");
$objWriter->save($nombre_archivo);
$response =  array(
    'op' => 'ok',
    'file' => $nombre_archivo
);    

echo json_encode($response);

?>