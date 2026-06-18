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
    ->setTitle("Cancelación de matrículas")
    ->setSubject("Secretaria Academica")
    ->setDescription("Documento generado con PHPExcel")
    ->setKeywords("cancelacion matriculas")
    ->setCategory("secretaria academica");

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

$objConditional2 = new PHPExcel_Style_Conditional();
$objConditional2->setConditionType(PHPExcel_Style_Conditional::CONDITION_CELLIS)
                ->setOperatorType(PHPExcel_Style_Conditional::OPERATOR_LESSTHAN)
                ->addCondition(($_SESSION['des_baj']+0.1));
$objConditional2->getStyle()->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
$objConditional2->getStyle()->getFill()->getEndColor()->setRGB('FFC7CE');
$objConditional2->getStyle()->getFont()->getColor()->setARGB(PHPExcel_Style_Color::COLOR_RED);
$objConditional2->getStyle()->getFont()->setItalic(true);
$objConditional2->getStyle()->getFont()->setBold(true);

$tituloReporte='CANCELACIÓN DE MATRÍCULAS '.$ano;

$objPHPExcel->setActiveSheetIndex(0);
$objPHPExcel->getActiveSheet()->setTitle('Grupos');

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
    ->setCellValue('B5', 'Informe por Grupo');
$objPHPExcel->getActiveSheet()->mergeCells("B1:M1");
$objPHPExcel->getActiveSheet()->mergeCells("B2:M2");
$objPHPExcel->getActiveSheet()->mergeCells("B3:M3");
$objPHPExcel->getActiveSheet()->mergeCells("B4:M4");
$objPHPExcel->getActiveSheet()->mergeCells("B5:M5");

$objPHPExcel->getActiveSheet()->getStyle('A1:M5')->applyFromArray($estiloTituloReporte);

$est=0;
$num_est=0;

$titulosColumnas = array();
$titulosColumnas[] = 'GRUPO';$comentario[]="";
$titulosColumnas[] = 'ENERO';$comentario[]="";
$titulosColumnas[] = 'FEBRERO';$comentario[]="";
$titulosColumnas[] = 'MARZO';$comentario[]="";
$titulosColumnas[] = 'ABRIL';$comentario[]="";
$titulosColumnas[] = 'MAYO';$comentario[]="";
$titulosColumnas[] = 'JUNIO';$comentario[]="";
$titulosColumnas[] = 'JULIO';$comentario[]="";
$titulosColumnas[] = 'AGOSTO';$comentario[]="";
$titulosColumnas[] = 'SEPTIEMBRE';$comentario[]="";
$titulosColumnas[] = 'OCTUBRE';$comentario[]="";
$titulosColumnas[] = 'NOVIEMBRE';$comentario[]="";
$titulosColumnas[] = 'DICIEMBRE';$comentario[]="";
$titulosColumnas[] = 'SUBTOTAL';$comentario[]="";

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
$obj_bd1 = new data ();
$obj_bd2 = new data ();
$obj_bd3 = new data ();
$obj_bd4 = new data ();
$obj_bd4->bd_base_gen();

$totales=array();

$totales[0]=0;
$obj_bd3->bd_consultar("SELECT gru FROM m03t order by CAST(niv AS SIGNED), gru");
if ($obj_bd3->numregistros > 0){
    $g=0;
    while($g<$obj_bd3->numregistros){
        $reg_gru = $obj_bd3->bd_extraer();
        $gru = $reg_gru['gru'];
        
        $tot_gru = 0;

        $mat_meses=array();
        $comentario=array();
        $alt_com=array();

        $campo=array();
        $campo[0]=$gru;$comentario[0]="";
        
        for($j=1;$j<=12;$j++){
            $fec_ini = date("Y-m-d",strtotime($ano."-".$j."-01"));
            $fec_fin = date("Y-m-d",strtotime($ano."-".$j."-".$obj_fun->ultimo_dia($j,$ano)));
            
            $consulta="SELECT m10t.cod_est, m10t.ape_est, m10t.nom_est, fec_can FROM m10t WHERE (m10t.gru='".$gru."') and (can='1') and ((fec_can>='$fec_ini') and (fec_can<='$fec_fin')) ORDER BY m10t.ape_est, m10t.nom_est";
            $campo[$j]=$consulta;
            $obj_bd->bd_consultar("SELECT m10t.cod_est, m10t.ape_est, m10t.nom_est, fec_can FROM m10t WHERE (m10t.gru='".$gru."') and (can='1') and ((fec_can>='$fec_ini') and (fec_can<='$fec_fin')) ORDER BY m10t.ape_est, m10t.nom_est", "No");
            $campo[$j]=$obj_bd->numregistros;
            if ($obj_bd->numregistros>0){
                $campo[$j]=$obj_bd->numregistros;
                $totales[$j]+=$obj_bd->numregistros;
                $tot_gru+=$obj_bd->numregistros;
                $k=0;
                while ($k<$obj_bd->numregistros) {
                    $registro = $obj_bd->bd_extraer();
                    $comentario[$j].=$registro['cod_est']." - ".$registro['ape_est']." ".$registro['nom_est']." (".$registro['fec_can'].")\r\n";
                    $alt_com[$j]++;
                    $k++;
                }
                $alt_com[$j]=$alt_com[$j]*20;
            }else{
                $campo[$j]="";
                $comentario[$j]="";
            }
        }
        $campo[$j]=$tot_gru;
        $totales[$j]+=$tot_gru;

        if(count($campo)!=0){
            $fil++;
            $pr="";
            $i = 65;
            for($p=0; $p<(count($campo)); $p++){
                $Col=chr($i);
                $Col=$pr.$Col;
                $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil, $campo[$p]);
                if($comentario[$p]!=""){
                    $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->setAuthor("PorEducar");
                    $objCommentRichText = $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->getText()->createTextRun("Estudiantes que cancelaron :");
                    $objCommentRichText->getFont()->setBold(true);
                    $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->getText()->createTextRun("\r\n");
                    $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->getText()->createTextRun($comentario[$p]);
                    $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->setWidth("400px");
                    $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->setHeight((20 + $alt_com[$p])."px");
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
            }
            $objPHPExcel->getActiveSheet()->getStyle('A'.$fil.':'.$ult_col.$fil)->applyFromArray($estiloinformacion);
        }
        
        $g++;
    }
}
        
$titulosColumnas = array();
$titulosColumnas[] = 'TOTAL';
for($j=1;$j<=13;$j++){
    $titulosColumnas[] = $totales[$j];
}

$pr="";
$i = 65;
$fil++;
$ult_col="";
$ult_mes="";
for($j=0; $j < (count($titulosColumnas)); $j++){
    $Col=chr($i);
    $Col=$pr.$Col;
        $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $titulosColumnas[$j]);
        $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);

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
$objPHPExcel->getActiveSheet()->getStyle('A'.$fil.':'.$ult_col.$fil)->applyFromArray($estiloTituloColumnas);


$objWorksheet = $objPHPExcel->getActiveSheet();
    
$dataseriesLabels = array(
    new PHPExcel_Chart_DataSeriesValues('String', 'Grupos!$A$7', NULL, 1),   //  2010
);

$xAxisTickValues = array(
    new PHPExcel_Chart_DataSeriesValues('String', 'Grupos!$B$7:$'.$pen_ult_col.'$7', NULL, 4),  //  Q1 to Q4
);

$dataSeriesValues = array(
    new PHPExcel_Chart_DataSeriesValues('Number', 'Grupos!$B$'.$fil.':$'.$pen_ult_col.'$'.$fil, NULL, 4),
);

$series = new PHPExcel_Chart_DataSeries(
    PHPExcel_Chart_DataSeries::TYPE_BARCHART,       // plotType
    PHPExcel_Chart_DataSeries::GROUPING_STANDARD,   // plotGrouping
    range(0, count($dataSeriesValues)-1),           // plotOrder
    $dataseriesLabels,                              // plotLabel
    $xAxisTickValues,                               // plotCategory
    $dataSeriesValues                               // plotValues
);

$series->setPlotDirection(PHPExcel_Chart_DataSeries::DIRECTION_COL);

$plotarea = new PHPExcel_Chart_PlotArea(NULL, array($series));

$legend = new PHPExcel_Chart_Legend(PHPExcel_Chart_Legend::POSITION_RIGHT, NULL, false);

$title = new PHPExcel_Chart_Title('Cancelación de Matrícula x Mes '.$ano);
$yAxisLabel = new PHPExcel_Chart_Title('# Estudiantes');

$chart = new PHPExcel_Chart(
    'chart1',       // name
    $title,         // title
    $legend,        // legend
    $plotarea,      // plotArea
    true,           // plotVisibleOnly
    0,              // displayBlanksAs
    NULL,           // xAxisLabel
    $yAxisLabel     // yAxisLabel
);

$chart->setTopLeftPosition($sig_ult_col.'7');
$chart->setBottomRightPosition($sig_ult_col_lim.$fil);

$objWorksheet->addChart($chart);


$dataseriesLabels = array(
    new PHPExcel_Chart_DataSeriesValues('String', 'Grupos!$A$7', NULL, 1),   //  2010
);

$xAxisTickValues = array(
    new PHPExcel_Chart_DataSeriesValues('String', 'Grupos!$A$8:$A$'.($fil-1), NULL, 4),  //  Q1 to Q4
);

$dataSeriesValues = array(
    new PHPExcel_Chart_DataSeriesValues('Number', 'Grupos!$'.$ult_col.'$8:$'.$ult_col.'$'.($fil-1), NULL, 4),
);

$series = new PHPExcel_Chart_DataSeries(
    PHPExcel_Chart_DataSeries::TYPE_BARCHART,       // plotType
    PHPExcel_Chart_DataSeries::GROUPING_STANDARD,   // plotGrouping
    range(0, count($dataSeriesValues)-1),           // plotOrder
    $dataseriesLabels,                              // plotLabel
    $xAxisTickValues,                               // plotCategory
    $dataSeriesValues                               // plotValues
);

$series->setPlotDirection(PHPExcel_Chart_DataSeries::DIRECTION_COL);

$plotarea = new PHPExcel_Chart_PlotArea(NULL, array($series));

$legend = new PHPExcel_Chart_Legend(PHPExcel_Chart_Legend::POSITION_RIGHT, NULL, false);

$title = new PHPExcel_Chart_Title('Cancelación de Matrícula x Grupo '.$ano);
$yAxisLabel = new PHPExcel_Chart_Title('# Estudiantes');

$chart = new PHPExcel_Chart(
    'chart1',       // name
    $title,         // title
    $legend,        // legend
    $plotarea,      // plotArea
    true,           // plotVisibleOnly
    0,              // displayBlanksAs
    NULL,           // xAxisLabel
    $yAxisLabel     // yAxisLabel
);

$chart->setTopLeftPosition($sig_ult_col.($fil+1));
$chart->setBottomRightPosition($sig_ult_col_lim.($fil+23));

$objWorksheet->addChart($chart);

$obj_bd->bd_desconectar();
$obj_bd1->bd_desconectar();
$obj_bd2->bd_desconectar();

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

$nombre_archivo=$carpeta."cancelaciones_matriculas_".$ano.".xlsx";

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