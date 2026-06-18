<?php
@session_start();
require('../../class_'.$_SESSION['ie'].'/sources.php');
require ("../../class/data.php");
require ("../../class/functions.php");

$obj_sou= new sources();
$obj_fun= new functions();

@session_start();
$ano=$_SESSION['ano_lec'];
$ced=$_SESSION['ced_pro'];

require_once "../excel/Classes/PHPExcel.php";
$objPHPExcel = new PHPExcel();

//Informacion del excel
$objPHPExcel->getProperties()
    ->setCreator($obj_sou->dominio)
    ->setLastModifiedBy($obj_sou->dominio)
    ->setTitle("Asignaturas")
    ->setSubject("Coordinacion academica")
    ->setDescription("Documento generado con PHPExcel")
    ->setKeywords("listado Asignaturas")
    ->setCategory("coordinacion");

date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());
$hor=date('h:i', time());

$estiloTituloReporte = array(
    'font' => array(
        'name'      => 'Calibri',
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
        'name'      => 'Calibri',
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
        'name'      => 'Calibri',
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

$estiloTituloColumnas2 = array(
    'font' => array(
        'name'      => 'Calibri',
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
        'rotation' => 90,
        'wrap' => false
    )
);

$estiloTituloConvenciones = array(
    'font' => array(
        'name'      => 'Calibri',
        'bold'      => true,
        'italic'    => false,
        'strike'    => false,
        'size' =>8,
        'color'     => array(
            'rgb' => 'FFFFFF'
        )
    ),
    'fill' => array(
      'type'  => PHPExcel_Style_Fill::FILL_SOLID,
      'color' => array(
            'rgb' => '000000')
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_DOUBLE ,
            'color' => array(
                'rgb' => '000000'
            )
        )
    ),
    'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
        'rotation' => 0,
        'wrap' => false
    )
);

$estiloConvenciones = array(
    'font' => array(
        'name'      => 'Calibri',
        'bold'      => false,
        'italic'    => false,
        'strike'    => false,
        'size' =>8,
        'color'     => array(
            'rgb' => '000000'
        )
    ),
    'fill' => array(
      'type'  => PHPExcel_Style_Fill::FILL_SOLID,
      'color' => array(
            'rgb' => 'CEE7FF')
    ),
    'borders' => array(
        'outline' => array(
            'style' => PHPExcel_Style_Border::BORDER_DOUBLE ,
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
        'name'      => 'Calibri',
        'bold'      => false,
        'italic'    => false,
        'strike'    => false,
        'size' =>10
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN ,
      'color' => array(
              'rgb' => '000000'
            )
        )
    )
);

$estiloinformacion2 = array(
    'font' => array(
        'name'      => 'Calibri',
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
            'rgb' => 'BFFFBF')
    ),
    'borders' => array(
            'allborders' => array(
                'style' => PHPExcel_Style_Border::BORDER_THIN ,
          'color' => array(
                  'rgb' => '000000'
                )
            )
        )
);

$estiloConvencionesCompleto = array(
    'font' => array(
        'name'      => 'Calibri',
        'bold'      => false,
        'italic'    => false,
        'strike'    => false,
        'size' =>8,
        'color'     => array(
            'rgb' => '000000'
        )
    ),
    'fill' => array(
      'type'  => PHPExcel_Style_Fill::FILL_SOLID,
      'color' => array(
            'rgb' => '8DB4E2')
    ),
    'borders' => array(
        'outline' => array(
            'style' => PHPExcel_Style_Border::BORDER_DOUBLE ,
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

$estiloConvencionesIncompleto = array(
    'font' => array(
        'name'      => 'Calibri',
        'bold'      => false,
        'italic'    => false,
        'strike'    => false,
        'size' =>8,
        'color'     => array(
            'rgb' => '000000'
        )
    ),
    'fill' => array(
      'type'  => PHPExcel_Style_Fill::FILL_SOLID,
      'color' => array(
            'rgb' => 'FFFF00')
    ),
    'borders' => array(
        'outline' => array(
            'style' => PHPExcel_Style_Border::BORDER_DOUBLE ,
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

$estiloCompleto = array(
    'font' => array(
        'name'      => 'Calibri',
        'bold'      => false,
        'italic'    => false,
        'strike'    => false,
        'size' =>10,
        'color'     => array(
            'rgb' => '8DB4E2'
        )
    ),
    'fill' => array(
      'type'  => PHPExcel_Style_Fill::FILL_SOLID,
      'color' => array(
            'rgb' => '8DB4E2')
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN ,
      'color' => array(
              'rgb' => '000000'
            )
        )
    )
);
$estiloIncompleto = array(
    'font' => array(
        'name'      => 'Calibri',
        'bold'      => false,
        'italic'    => false,
        'strike'    => false,
        'size' =>10,
        'color'     => array(
            'rgb' => 'FFFF00'
        )
    ),
    'fill' => array(
      'type'  => PHPExcel_Style_Fill::FILL_SOLID,
      'color' => array(
            'rgb' => 'FFFF00')
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN ,
      'color' => array(
              'rgb' => '000000'
            )
        )
    )
);

$tituloReporte='LISTADO DE ASIGNATURAS '.$ano;

$objPHPExcel->setActiveSheetIndex(0);
$objPHPExcel->getActiveSheet()->setTitle('Asignaturas');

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
    ->setCellValue('B1', $obj_sou->nombre_organizacion)
    ->setCellValue('B2', $obj_sou->nombre_organizacion2)
    ->setCellValue('B3', $obj_sou->nombre_organizacion3)
    ->setCellValue('B4', $tituloReporte)
    ->setCellValue('B5', '');
$objPHPExcel->getActiveSheet()->mergeCells("B1:M1");
$objPHPExcel->getActiveSheet()->mergeCells("B2:M2");
$objPHPExcel->getActiveSheet()->mergeCells("B3:M3");
$objPHPExcel->getActiveSheet()->mergeCells("B4:M4");
$objPHPExcel->getActiveSheet()->mergeCells("B5:M5");

$objPHPExcel->getActiveSheet()->getStyle('A1:M5')->applyFromArray($estiloTituloReporte);

$est=0;
$num_est=0;

$titulosColumnas = array();
$titulosColumnas[] = 'AREA';$comentario[]="";
$titulosColumnas[] = 'ASIGNATURA';$comentario[]="";

$pr="";
$i = 65;
$fil=7;
$ult_col="";
$pen_ult_col="";
$sig_ult_col="";
$sig_ult_col_lim="";
$ult_mes="";
for($j=0; $j < (count($titulosColumnas)); $j++){
    $Col=chr($i);
    $Col=$pr.$Col;
    //if($j<=2){
        $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $titulosColumnas[$j]);
        $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
    /*}else{
        $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $titulosColumnas[$j]);
        $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setWidth(5);
    }*/
    if($comentario[$j]!=""){
        $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->setAuthor("PorEducar");
        $objCommentRichText = $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->getText()->createTextRun("Asignatura : ");
        $objCommentRichText->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->getText()->createTextRun("\r\n");
        $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->getText()->createTextRun($comentario[$j]);
        //$objPHPExcel->getActiveSheet()->getComment($Col.$fil)->setWidth("600px");
        //$objPHPExcel->getActiveSheet()->getComment($Col.$fil)->setHeight((20 + $alt_com[$p])."px");
    }

    $i++;
    if(strpos($Col,"Z")!==false){
        if($pr==""){
            $pr="A";
        }else{
            $pr=chr(ord($pr) + 1);
        }
        $i=65;  
    }
    $ult_col=$Col;
    if($j==(count($titulosColumnas)-2)){
        $pen_ult_col=$Col;
    }
}
$Col=chr($i);
$Col=$pr.$Col;
$sig_ult_col=$Col;
$i++;
if(strpos($Col,"Z")!==false){
    if($pr==""){
        $pr="A";
    }else{
        $pr=chr(ord($pr) + 1);
    }
    $i=65;  
}
for($j=0; $j <= 12; $j++){
    $Col=chr($i);
    $Col=$pr.$Col;

    $i++;
    if(strpos($Col,"Z")!==false){
        if($pr==""){
            $pr="A";
        }else{
            $pr=chr(ord($pr) + 1);
        }
        $i=65;  
    }
    $sig_ult_col_lim=$Col;
}

$objPHPExcel->getActiveSheet()->getStyle('A7:'.$ult_col.'7')->applyFromArray($estiloTituloColumnas);

$obj_bd = new data ();


$totales=array();

$totales[0]=0;
$obj_bd->bd_consultar("Select m05t.cod, m05t.des, m04t.cod, m04t.des from m05t inner join m04t on m05t.cod_are=m04t.cod order by m04t.des, m05t.des");
if ($obj_bd->numregistros > 0){
    $g=0;
    while($g<$obj_bd->numregistros){
        $reg_gru = $obj_bd->bd_extraer();
        $area = $reg_gru[3];
        $asignatura = $reg_gru[1];
        
        $campo=array();
        $campo[0]=$area;
        $campo[1]=$asignatura;
        
        $fil++;
        $pr="";
        $i = 65;
        for($p=0; $p<(count($campo)); $p++){
            $Col=chr($i);
            $Col=$pr.$Col;
            $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil, $campo[$p]);
            
            $i++;
            if(strpos($Col,"Z")!==false){
                if($pr==""){
                    $pr="A";
                }else{
                    $pr=chr(ord($pr) + 1);
                }
                $i=65;  
            }
            $ult_col=$Col;
        }
        
        $g++;
    }
}

$obj_bd->bd_desconectar();

$objPHPExcel->setActiveSheetIndex(0);
$carpeta = '../../downloads/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../downloads/coordinacion/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../downloads/coordinacion/'.$ced.'/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}

$nombre_archivo=$carpeta."listado_asignaturas_".$ano.".xlsx";

/*header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
header("Content-Disposition: attachment;filename=$nombre_archivo");
header("Cache-Control: max-age=0");*/

$objWriter=PHPExcel_IOFactory::createWriter($objPHPExcel,"Excel2007");
$objWriter->setIncludeCharts(TRUE);
$objWriter->save($nombre_archivo);
$response =  array(
    'op' => 'ok',
    'file' => $nombre_archivo
);    

echo json_encode($response);        

?>