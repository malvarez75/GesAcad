<?php
@session_start();
require('../../class_'.$_SESSION['ie'].'/sources.php');
require ("../../class/data.php");
require ("../../class/functions.php");

$obj_sou= new sources();
$obj_fun= new functions();
@session_start();

$var_cp=explode(";",$_REQUEST['cp']);
$per = $var_cp[0];
$ano=$_SESSION['ano_lec'];

if (strpos(@ini_get('disable_functions'), 'set_time_limit') === false) {
    @set_time_limit(3600);
}

require_once "../excel/Classes/PHPExcel.php";
$objPHPExcel = new PHPExcel();

//Informacion del excel
$objPHPExcel->getProperties()
    ->setCreator($obj_sou->dominio)
    ->setLastModifiedBy($obj_sou->dominio)
    ->setTitle("REGISTRO DE ASIGNATURAS")
    ->setSubject("REGISTRO DE ASIGNATURAS")
    ->setDescription("REGISTRO DE ASIGNATURAS")
    ->setKeywords("REGISTRO DE ASIGNATURAS")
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

$estiloTituloColumnas1 = array(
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
            'rgb' => 'F0AFA8')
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

$estiloTituloColumnas2 = array(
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
            'rgb' => 'AEEABD')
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

$estiloTituloColumnas3 = array(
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
            'rgb' => 'EDEFB7')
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

$estiloinformacion_1 = array(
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
    'fill' => array(
      'type'  => PHPExcel_Style_Fill::FILL_SOLID,
      'color' => array(
            'rgb' => 'DFDFDF')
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

$estiloinformacion_2 = array(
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
        'outline' => array(
            'style' => PHPExcel_Style_Border::BORDER_MEDIUM ,
            'color' => array(
                  'rgb' => '000000'
            )
        )
    )

);

date_default_timezone_set("America/Bogota");

$hor=date('H:i', time());
$fec=date('Y-m-d', time());

$tituloReporte='REGISTRO DE ASIGNATURAS EN INCLUSIÓN '.$_SESSION['ano_lec'];

$objPHPExcel->createSheet(0);

$objPHPExcel->setActiveSheetIndex(0);

$objDrawing = new PHPExcel_Worksheet_Drawing();
$objDrawing->setName('test_img');
$objDrawing->setDescription('test_img');
$objDrawing->setPath('../../img/logos_'.$_SESSION['ie'].'/escudo.png');
$objDrawing->setCoordinates('A1');                      
//setOffsetX works properly
$objDrawing->setOffsetX(5); 
$objDrawing->setOffsetY(5);                
//set width, height
//$objDrawing->setWidth($obj_sou->logo_height/$obj_sou->logo_width*100); 
$objDrawing->setHeight(100); 
$objDrawing->setWorksheet($objPHPExcel->getActiveSheet());

$objPHPExcel->getActiveSheet()->setShowGridlines(true);
$objPHPExcel->getActiveSheet()
    ->setCellValue('A1', $obj_sou->nombre_organizacion)
    ->setCellValue('A2', $obj_sou->nombre_organizacion2)
    ->setCellValue('A3', $obj_sou->nombre_organizacion3)
    ->setCellValue('A4', $tituloReporte)
    ->setCellValue('A6', 'Año Escolar')
    ->setCellValue('B6', $_SESSION['ano_lec'])
    ->setCellValue('C6', 'Período')
    ->setCellValue('D6', $per);
$fil=7;
$titulosColumnas = array();
$titulosColumnas[] = 'ESTUDIANTE';
$titulosColumnas[] = '';
$titulosColumnas[] = '';
$titulosColumnas[] = '';
$titulosColumnas[] = 'CAPACIDADES, GUSTOS';
$titulosColumnas[] = 'TALENTO EXCEPCIONAL';
$titulosColumnas[] = '';
$titulosColumnas[] = 'PIAR';
$titulosColumnas[] = '';
$titulosColumnas[] = '';    
$titulosColumnas[] = '';
$titulosColumnas[] = '';
$titulosColumnas[] = '';
$titulosColumnas[] = '';
$titulosColumnas[] = '';
$titulosColumnas[] = '';

$pr="";
$i = 65;
for($j=0; $j < (count($titulosColumnas)); $j++){
  $Col=chr($i);
  $Col=$pr.$Col;
  $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $titulosColumnas[$j]);
  //$objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
  $i++;
  if($Col=="Z"){
    $pr="A";
    $i=65;
  }
}
$objPHPExcel->getActiveSheet()->mergeCells('A'.$fil.':D'.$fil);
$objPHPExcel->getActiveSheet()->mergeCells('F'.$fil.':G'.$fil);
$objPHPExcel->getActiveSheet()->mergeCells('H'.$fil.':P'.$fil);

$fil++;

$titulosColumnas = array();
$anchoColumnas = array();
$titulosColumnas[] = 'GRADO';$anchoColumnas[]=10;
$titulosColumnas[] = 'CODIGO';$anchoColumnas[]=10;
$titulosColumnas[] = 'NOMBRE';$anchoColumnas[]=25;
$titulosColumnas[] = 'ASIGNATURA';$anchoColumnas[]=15;
$titulosColumnas[] = 'E INTERESES';$anchoColumnas[]=45;
$titulosColumnas[] = 'IDENTIFICACIÓN';$anchoColumnas[]=45;
$titulosColumnas[] = 'ESTRATEGIA';$anchoColumnas[]=45;
$titulosColumnas[] = 'IDENTIFICACION';$anchoColumnas[]=45;
$titulosColumnas[] = 'VALORACION INTERNA';$anchoColumnas[]=45;
$titulosColumnas[] = 'DIAGNOSTICO';$anchoColumnas[]=45;
$titulosColumnas[] = 'CARACTERIZACIÓN';$anchoColumnas[]=45;
$titulosColumnas[] = 'REQUIERE PIAR';$anchoColumnas[]=15;
$titulosColumnas[] = 'JUSTIFICACION';$anchoColumnas[]=45;
$titulosColumnas[] = 'BARRERAS';$anchoColumnas[]=45;
$titulosColumnas[] = 'AJUSTES RAZONABLES';$anchoColumnas[]=45;
$titulosColumnas[] = 'EVALUACION DE LOS AJUSTES';$anchoColumnas[]=45;

$pr="";
$i = 65;
for($j=0; $j < (count($titulosColumnas)); $j++){
  $Col=chr($i);
  $Col=$pr.$Col;
  $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $titulosColumnas[$j]);
  //$objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
  $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setWidth($anchoColumnas[$j]);
  $i++;
  if($Col=="Z"){
    $pr="A";
    $i=65;
  }
}
$fil++;

$objPHPExcel->getActiveSheet()->getStyle('A1:H1')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->mergeCells('A1:H1');
$objPHPExcel->getActiveSheet()->getStyle('A2:H2')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->mergeCells('A2:H2');
$objPHPExcel->getActiveSheet()->getStyle('A3:H3')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->mergeCells('A3:H3');
$objPHPExcel->getActiveSheet()->getStyle('A4:H4')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->mergeCells('A4:H4');
$objPHPExcel->getActiveSheet()->getStyle('A6:D8')->applyFromArray($estiloTituloColumnas);
$objPHPExcel->getActiveSheet()->getStyle('E6:E8')->applyFromArray($estiloTituloColumnas3);
$objPHPExcel->getActiveSheet()->getStyle('F6:G8')->applyFromArray($estiloTituloColumnas1);
$objPHPExcel->getActiveSheet()->getStyle('H6:P8')->applyFromArray($estiloTituloColumnas2);
$obj_bd = new data ();
$obj_bd_acad = new data ();

$sql="select m10t.gru, m10t.ape_est, m10t.nom_est, m10t.cod_est, v54t.tip, v54t.ide, v54t.val_int, v54t.dia, v54t.car from (v54t INNER JOIN m10t ON v54t.cod_est=m10t.cod_est) order by CAST(m10t.niv AS SIGNED), m10t.gru, m10t.ape_est, m10t.nom_est";
$obj_bd->bd_consultar($sql,"No");
if($obj_bd->numregistros>0){
    $m=0;
    $n=1;
    while($m<$obj_bd->numregistros) 
    {
        $r = $obj_bd->bd_extraer();
        $gru=($r[0]);
        $ape=($r[1]);
        $nom=($r[2]);
        $cod_est = $r[3];
        $tip = $r[4];
        $ide = addslashes($r[5]);
        $val_int = $r[6];
        $dia = $r[7];
        $car = $r[8];

        $campo = array();
        $campo[0]=$gru;
        $campo[1]=$cod_est;
        $campo[2]=$ape." ".$nom;
        $campo[3]="";
        $campo[4]="";
        if($tip!='PIAR'){
            $campo[5]=$ide;
            $campo[6]="";
        }else{
            $campo[5]="";
            $campo[6]="";
            $campo[7]=$ide;
            $campo[8]=$val_int;
            $campo[9]=$dia;
            $campo[10]=$car;
        }
        $pr="";
        $i = 65;
        for($k = 0; $k < count($campo); $k++){
            $Col=chr($i);
            $Col=$pr.$Col;
            $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $campo[$k]);
            $objPHPExcel->getActiveSheet()->getStyle($Col.$fil)->getAlignment()->setWrapText(true);
            $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setWidth($anchoColumnas[$k]);
            $i++;
            if($Col=="Z"){
                $pr="A";
                $i=65;
            }
        }
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fil.':O'.$fil)->applyFromArray($estiloinformacion_1);
        $pri_fil = $fil;
        $fil++;
        
        $obj_bd_acad->bd_consultar("SELECT m05t.des, tip, est, req_aju, jus, bar, aju_raz, eva_aju, cap_gus FROM (v55t INNER JOIN m05t ON v55t.cod_asi=m05t.cod) WHERE (cod_est='$cod_est') and (per='$per') order by m05t.des","No");
        if ($obj_bd_acad->numregistros > 0){
            $i1=0;
            while($i1<$obj_bd_acad->numregistros){
                $r1 = $obj_bd_acad->bd_extraer();
                
                $campo = array();
                for ($i=0; $i < 15; $i++) { 
                    $campo[$i]="";
                }
                $campo[3]= $r1[0];
                $campo[4]= $r1[8];
                if($r1['tip']!='PIAR'){
                    $campo[6]= $r1['est'];
                }else{
                    if($r1['req_aju']==''){
                        $campo[11]="No";
                        $campo[12]= $r1[4];
                    }else{
                        $campo[11]="Sí";
                        $campo[12]="";
                        $campo[13]= $r1['bar'];
                        $campo[14]= $r1['aju_raz'];
                        $campo[15]= $r1['eva_aju'];
                    }
                }
                $pr="";
                $i = 65;
                for($k = 0; $k < count($campo); $k++){
                    $Col=chr($i);
                    $Col=$pr.$Col;
                    $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $campo[$k]);
                    $objPHPExcel->getActiveSheet()->getStyle($Col.$fil)->getAlignment()->setWrapText(true);
                    $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setWidth($anchoColumnas[$k]);
                    $i++;
                    if($Col=="Z"){
                        $pr="A";
                        $i=65;
                    }
                }
                $fil++;

                $i1++;
            }
        }
        $ult_fil=$fil-1;

        $objPHPExcel->getActiveSheet()->getStyle('A'.$pri_fil.':P'.$ult_fil)->applyFromArray($estiloinformacion_2);        

        $objPHPExcel->getActiveSheet()->setTitle(substr($_SESSION['ano_lec'],0,30));

        $m++;
    }
}
$objPHPExcel->getActiveSheet()->getSheetView()->setZoomScale(50);

$obj_bd->bd_desconectar();
$obj_bd_acad->bd_desconectar();

$objPHPExcel->setActiveSheetIndex(0);

$carpeta = '../../downloads/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../downloads/desarrollo/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../downloads/desarrollo/inclusion/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$nombre_archivo=$carpeta."Registro_Asignaturas_Inclusion_".$_SESSION['ano_lec']."_periodo_".$per.".xlsx";

if(file_exists($nombre_archivo)){
    unlink($nombre_archivo);
}

$objWriter=PHPExcel_IOFactory::createWriter($objPHPExcel,"Excel2007");
$objWriter->save($nombre_archivo);
$response =  array(
    'op' => 'ok',
    'file' => $nombre_archivo
);    

echo json_encode($response);

?>