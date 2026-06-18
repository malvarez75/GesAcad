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
    ->setTitle("Control de Asistencia")
    ->setSubject("Coordinacion de convivencia")
    ->setDescription("Documento generado con PHPExcel")
    ->setKeywords("asistencia")
    ->setCategory("estudiantes");

date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());

$serie=$obj_fun->encrypt("edades");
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

$estiloTituloConvenciones = array(
'font' => array(
    'name'      => 'Verdana',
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
    'name'      => 'Verdana',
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
    'name'      => 'Verdana',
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
    'name'      => 'Verdana',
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
    'name'      => 'Verdana',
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
    'name'      => 'Verdana',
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
    'name'      => 'Verdana',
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

$var_cp=explode(";", $_REQUEST['cp']);
$per=$var_cp[0];

switch ($per) {
    case '1':
        $fec_ini=$_SESSION['fec_ini_ano_lec'];
        //$fec_ini=date("Y-m-d",strtotime("2022-02-14"));
        $fec_fin=$_SESSION['fin_1'];
        break;
    case '2':
        $fec_ref=$_SESSION['fin_1'];
        $fec_ini=date("Y-m-d", strtotime("$fec_ref +1 days"));
        $fec_fin=$_SESSION['fin_2'];
        break;
    case '3':
        $fec_ref=$_SESSION['fin_2'];
        $fec_ini=date("Y-m-d", strtotime("$fec_ref +1 days"));
        $fec_fin=$_SESSION['fin_3'];
        break;
    case '4':
        $fec_ref=$_SESSION['fin_3'];
        $fec_ini=date("Y-m-d", strtotime("$fec_ref +1 days"));
        $fec_fin=$_SESSION['fin_4'];
        break;
}   


$tituloReporte='CONTROL DE REGISTRO ACADÉMICO EN ANOTADOR DIARIO '.$ano;

$obj_bd = new data ();
$obj_bd1 = new data ();
$obj_bd2 = new data ();

$fec_ref=$fec_ini;
$titulosColumnas = array();
$titulosColumnas[] = 'N°';
$titulosColumnas[] = 'GRUPO';

$titulosColumnas2 = array();
$titulosColumnas2[] = "";
$titulosColumnas2[] = "";

$mat_fec= array();
$mat_fec[] = "";
$mat_fec[] = "";

$fec_ref=$fec_ini;
while($fec_ref<=$fec_fin){
    $dia_sem=date("w",strtotime($fec_ref));
    if($dia_sem!=0){
        if($dia_sem!=6){
            $mat_fec[]=$fec_ref;
            $titulosColumnas[]=$obj_fun->mes_texto(date("m",strtotime($fec_ref)));
            $titulosColumnas2[]=" ".date("d",strtotime($fec_ref))." ";
        }
    }
    $fec_ref=date('Y-m-d',strtotime("$fec_ref +1 days"));
}

$k=0;
$mat_gru=array();
$mat_fall=array();
$mat_ret=array();
$mat_aus=array();
for($k=0; $k <= 3; $k++){

    if($k>0){
         $objPHPExcel->createSheet();
    }
    $objPHPExcel->setActiveSheetIndex($k);
    

    $objDrawing = new PHPExcel_Worksheet_Drawing();
    $objDrawing->setName('test_img');
    $objDrawing->setDescription('test_img');
    $objDrawing->setPath('../../img/logos_'.$_SESSION['ie'].'/escudo.png');
    $objDrawing->setCoordinates('A1');
    $objDrawing->setOffsetX(5);
    $objDrawing->setOffsetY(5);
    $objDrawing->setWidth(70);
    /*if($obj_sou->logo_width!=""){ 
        $objDrawing->setHeight(($obj_sou->logo_height/$obj_sou->logo_width*70));
    }else{*/
        $objDrawing->setHeight(70);
    //} 
    $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());

    $objPHPExcel->getActiveSheet()->setShowGridlines(true);
    $objPHPExcel->getActiveSheet()
        ->setCellValue('B1', $obj_sou->nombre_organizacion)
        ->setCellValue('B2', $obj_sou->nombre_organizacion2)
        ->setCellValue('B3', $obj_sou->nombre_organizacion3)
        ->setCellValue('B4', $tituloReporte);
    $objPHPExcel->getActiveSheet()->mergeCells("B1:M1");
    $objPHPExcel->getActiveSheet()->mergeCells("B2:M2");
    $objPHPExcel->getActiveSheet()->mergeCells("B3:M3");
    $objPHPExcel->getActiveSheet()->mergeCells("B4:M4");

    $objPHPExcel->getActiveSheet()->getStyle('A1:M4')->applyFromArray($estiloTituloReporte);

    $objPHPExcel->getActiveSheet()
        ->setCellValue('O1', 'CONVENCIONES')
        ->setCellValue('O2', 'Completo   (El grupo tiene TODAS las horas registradas)')
        ->setCellValue('O3', 'Incompleto (El grupo tiene algunas horas registradas)');
    $objPHPExcel->getActiveSheet()->mergeCells("O1:X1");
    $objPHPExcel->getActiveSheet()->mergeCells("O2:X2");
    $objPHPExcel->getActiveSheet()->mergeCells("O3:X3");

    $objPHPExcel->getActiveSheet()->getStyle('O1:X1')->applyFromArray($estiloTituloConvenciones);
    $objPHPExcel->getActiveSheet()->getStyle('O2:X2')->applyFromArray($estiloConvencionesCompleto);
    $objPHPExcel->getActiveSheet()->getStyle('O3:X3')->applyFromArray($estiloConvencionesIncompleto);

    $pr="";
    $i = 65;
    $fil=6;
    $fil2=7;
    $ult_col="";
    $ult_mes="";
    for($j=0; $j < (count($titulosColumnas)); $j++){
        $Col=chr($i);
        $Col=$pr.$Col;
        if($j<=1){
            $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $titulosColumnas[$j]);
            $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil2,  $titulosColumnas2[$j]);
            $objPHPExcel->getActiveSheet()->mergeCells($Col.$fil.":".$Col.$fil2);
            $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
        }else{
            if($ult_mes==""){
                $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $titulosColumnas[$j]);
                $ult_mes=$titulosColumnas[$j];
                $ult_ran=$Col;
            }else{
                if($ult_mes!=$titulosColumnas[$j]){
                    $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $titulosColumnas[$j]);
                    $objPHPExcel->getActiveSheet()->mergeCells($ult_ran.$fil.":".$ult_col.$fil);
                    $ult_ran=$Col;
                    $ult_mes=$titulosColumnas[$j];
                }
            }
            $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil2,  $titulosColumnas2[$j]);
            $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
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
    $objPHPExcel->getActiveSheet()->mergeCells($ult_ran.$fil.":".$ult_col.$fil);
    $Col=chr($i);
    $Col=$pr.$Col;
    $Col_tot=$Col;
    $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil, "Total");
    $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil2, "Completos");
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
    $Col=chr($i);
    $Col=$pr.$Col;
    $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil2, "Incompletos");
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

    $objPHPExcel->getActiveSheet()->mergeCells($Col_tot.$fil.":".$ult_col.$fil);

    $fil++;
    $objPHPExcel->getActiveSheet()->getStyle('A6:'.$ult_col.'6')->applyFromArray($estiloTituloColumnas);
    $objPHPExcel->getActiveSheet()->getStyle('A7:'.$ult_col.'7')->applyFromArray($estiloTituloColumnas);
    //$objPHPExcel->getActiveSheet()->setSharedStyle($estiloSerie, "A2");

    /*$objPHPExcel->getActiveSheet()->setSharedStyle($estiloInformacion, "A8:C100"); */      
    
    switch ($k){
        case 0:
            $obj_bd1->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='0') order by niv, gru","No");
            $objPHPExcel->getActiveSheet()->setTitle("Sección Preescolar");
            $sec="Sección Preescolar";
            $hor_sec="_pre";
            break;
        case 1:
            $obj_bd1->bd_consultar("SELECT niv, gru FROM m03t where (niv>='1') and (niv<='5') order by niv, gru","No");
            $objPHPExcel->getActiveSheet()->setTitle("Sección Primaria");
            $sec="Sección Primaria";
            $hor_sec="_pri";
            break;
        case 2:
            $obj_bd1->bd_consultar("SELECT niv, gru FROM m03t where (niv>='6') and (niv<='8') order by niv, gru","No");
            $objPHPExcel->getActiveSheet()->setTitle("Sección 6° a 8°");
            $sec="Sección 6° a 8°";
            $hor_sec="";
            break;
        case 3:
            $obj_bd1->bd_consultar("SELECT niv, gru FROM m03t where (niv>='9') and (niv<='11') order by niv, gru","No");
            $objPHPExcel->getActiveSheet()->setTitle("Sección 9° a 11°");
            $sec="Sección 9° a 11°";
            $hor_sec="";
            break;
    }
    $mat_gru[]=$sec;
    if ($obj_bd1->numregistros>0)
    {
        $j=1;
        $fondo=false;
        while ($j<=($obj_bd1->numregistros))
        {
            $registro1 = $obj_bd1->bd_extraer();
            $grupo=$registro1[1];

            $campo=array();
            $comentario=array();
            $alt_com=array();
            $campo[0]=$j;
            $comentario[0]="";
            $alt_com[0]=0;
            $campo[1]=$grupo;
            $comentario[1]="";
            $alt_com[1]=0;

            for($n=2;$n<count($mat_fec);$n++){
                $dia_sem=date("w",strtotime($mat_fec[$n]));
                $campo[$n]="";
                $comentario[$n]="";
                $alt_com[$n]=0;
                switch ($dia_sem) {
                    case '1':
                        $hor_dia='lun';
                        break;
                    case '2':
                        $hor_dia='mar';
                        break;
                    case '3':
                        $hor_dia='mie';
                        break;
                    case '4':
                        $hor_dia='jue';
                        break;
                    case '5':
                        $hor_dia='vie';
                        break;
                }
                $num_hor_dia=$_SESSION['num_hor_'.$hor_dia.$hor_sec];
                $mat_hor=array();
                $mat_des_hor=array();
                $obj_bd2->bd_consultar("SELECT v33t.hor, m05t.des FROM (v33t INNER JOIN m05t ON v33t.cod_asi=m05t.cod) where (gru='$grupo') and (dia='$dia_sem') order by hor, des","no");
                if($obj_bd2->numregistros > 0){
                    $p=0;
                    $i_hor=-1;
                    $aux_hor="";
                    while ($p<($obj_bd2->numregistros)){
                        $registro2 = $obj_bd2->bd_extraer();
                        $hor=$registro2[0];
                        $des=$registro2[1];
                        if($hor!=$aux_hor){
                            $i_hor++;
                            $mat_hor[$i_hor]=$hor;
                            $mat_des_hor[$i_hor][]=$des;
                            $aux_hor=$hor;
                        }else{
                            $mat_des_hor[$i_hor][]=$des;
                        }
                        $p++;
                    }
                }
                $obj_bd2->bd_consultar("SELECT hor FROM v06t_".$per." WHERE (gru='$grupo') and (fec='".$mat_fec[$n]."') GROUP BY hor order by hor","no");
                if ($obj_bd2->numregistros>0)
                {
                    if($obj_bd2->numregistros>=$num_hor_dia){
                        $campo[$n]="C";
                        $comentario[$n].="Completo\r\n";
                        $alt_com[$n]=20;
                    }else{
                        $i=0;
                        $p=0;
                        $indice=0;
                        $registro2 = $obj_bd2->bd_extraer();
                        $hor=$registro2['hor'];
                        for($h=1;$h<=$num_hor_dia;$h++){
                            if($h!=$hor){
                                $comentario[$n].=$h."° ";
                                if(isset($mat_hor[$indice])){
                                    if($mat_hor[$indice]==$h){
                                        //llenar el nombre de la asignatura
                                        for($j=0;$j<(count($mat_des_hor[$indice])-1);$j++){
                                            $comentario[$n].=$mat_des_hor[$indice][$j]." ";
                                        }
                                        $comentario[$n].=$mat_des_hor[$indice][$j]."\r\n";
                                        $p++;
                                        $indice++;                                    
                                    }else{
                                        $comentario[$n].="\r\n";
                                        $p++;
                                    }
                                }else{
                                    $comentario[$n].="\r\n";
                                    $p++;
                                }
                            }else{
                                if($i<$obj_bd2->numregistros){
                                    $registro2 = $obj_bd2->bd_extraer();
                                    $hor=$registro2['hor'];
                                    $i++;
                                }
                                if($mat_hor[$indice]==$h){
                                    $indice++;
                                }
                            }
                        }
                        $campo[$n]="I";
                        $alt_com[$n]=20*$p;
                    }
                }
            }
            $fil++;
            
            $pr="";
            $i = 65;
            for($p=0; $p<(count($campo)); $p++){
                $Col=chr($i);
                $Col=$pr.$Col;
                $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil, $campo[$p]);
                if($campo[$p]=='C'){
                    $objPHPExcel->getActiveSheet()->getStyle($Col.$fil)->applyFromArray($estiloCompleto);
                }else{
                    if($campo[$p]=='I'){
                        $objPHPExcel->getActiveSheet()->getStyle($Col.$fil)->applyFromArray($estiloIncompleto);
                    }
                }
                if($comentario[$p]!=""){
                    $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->setAuthor("PorEducar");
                    $objCommentRichText = $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->getText()->createTextRun("Horas Sin Registrar ".$grupo);
                    $objCommentRichText->getFont()->setBold(true);
                    $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->getText()->createTextRun("\r\n");
                    $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->getText()->createTextRun($comentario[$p]);
                    $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->setWidth("600px");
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
            }
            
            $formula="=COUNTIF(C".$fil.":".$Col.$fil.",\"C\")";
            $Col=chr($i);
            $Col=$pr.$Col;
            $Col_tot1=$Col;
            $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil, $formula);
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
            $formula="=COUNTIF(C".$fil.":".$Col.$fil.",\"I\")";
            $Col=chr($i);
            $Col=$pr.$Col;
            $Col_tot2=$Col;
            $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil, $formula);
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
            $objPHPExcel->getActiveSheet()->getStyle('A'.$fil.':'.$Col.$fil)->applyFromArray($estiloinformacion);
            $fondo=!$fondo;
            $j++;
        }
    }

    $formula1="=ROUND(SUM(".$Col_tot1."8:".$Col_tot1.$fil.")/(SUM(".$Col_tot1."8:".$Col_tot1.$fil.")+SUM(".$Col_tot2."8:".$Col_tot2.$fil."))*100,1)";
    $formula2="=ROUND(SUM(".$Col_tot2."8:".$Col_tot2.$fil.")/(SUM(".$Col_tot1."8:".$Col_tot1.$fil.")+SUM(".$Col_tot2."8:".$Col_tot2.$fil."))*100,1)";

    $fil++;
    $Col=chr($i);
    $Col=$pr.$Col;
    $objPHPExcel->getActiveSheet()->setCellValue($Col_tot1.$fil, $formula1);
    $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
    $mat_fall[]="='".$sec."'!".$Col_tot1.$fil;
    $i++;
    if(strpos($Col,"Z")!==false){
        if($pr==""){
            $pr="A";
        }else{
            $pr=chr(ord($pr) + 1);
        }
        $i=65;  
    }
    $Col=chr($i);
    $Col=$pr.$Col;
    $objPHPExcel->getActiveSheet()->setCellValue($Col_tot2.$fil, $formula2);
    $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
    $mat_ret[]="='".$sec."'!".$Col_tot2.$fil;
    $i++;
    if(strpos($Col,"Z")!==false){
        if($pr==""){
            $pr="A";
        }else{
            $pr=chr(ord($pr) + 1);
        }
        $i=65;  
    }

    //$objPHPExcel->getActiveSheet()->getStyle('A7:F1000')->getAlignment()->setWrapText(true);

    $objPHPExcel->getActiveSheet()->freezePaneByColumnAndRow(2,8); 
}

if($k>0){
     $objPHPExcel->createSheet();
}
$objPHPExcel->setActiveSheetIndex($k);
$objPHPExcel->getActiveSheet()->setTitle("Completos");

$objPHPExcel->getActiveSheet()->setCellValue("A2", "REGISTROS COMPLETOS");
$objPHPExcel->getActiveSheet()->mergeCells("A2:B2");
$objPHPExcel->getActiveSheet()->setCellValue("A3", "Sección");
$objPHPExcel->getActiveSheet()->setCellValue("B3", "% Registros");
$objPHPExcel->getActiveSheet()->getStyle("A2:B3")->applyFromArray($estiloTituloColumnas);
$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);


$fil=3;
for($p=0; $p<(count($mat_gru)); $p++){
    $fil++;
    $pr="";
    $i = 65;
    
    $Col=chr($i);
    $Col=$pr.$Col;
    $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil, $mat_gru[$p]);

    $i++;
    $Col=chr($i);
    $Col=$pr.$Col;
    $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil, $mat_fall[$p]);
}
$objPHPExcel->getActiveSheet()->getStyle('A4:'.$Col.$fil)->applyFromArray($estiloinformacion);

$objWorksheet = $objPHPExcel->getActiveSheet();

$dataseriesLabels = array(
    new PHPExcel_Chart_DataSeriesValues('String', 'Completos!$B$3', NULL, 1),   //  2010
);

$xAxisTickValues = array(
    new PHPExcel_Chart_DataSeriesValues('String', 'Completos!$A$4:$A$'.$fil, NULL, 4),  //  Q1 to Q4
);

$dataSeriesValues = array(
    new PHPExcel_Chart_DataSeriesValues('Number', 'Completos!$B$4:$B$'.$fil, NULL, 4),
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

$title = new PHPExcel_Chart_Title('Registros Completos '.$per.'° Período de '.$ano);
$yAxisLabel = new PHPExcel_Chart_Title('Registros');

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

$chart->setTopLeftPosition('D2');
$chart->setBottomRightPosition('N20');

$objWorksheet->addChart($chart);

$k++;
if($k>0){
     $objPHPExcel->createSheet();
}
$objPHPExcel->setActiveSheetIndex($k);
$objPHPExcel->getActiveSheet()->setTitle("Incompletos");

$objPHPExcel->getActiveSheet()->setCellValue("A2", "IMCOMPLETOS");
$objPHPExcel->getActiveSheet()->mergeCells("A2:B2");
$objPHPExcel->getActiveSheet()->setCellValue("A3", "Sección");
$objPHPExcel->getActiveSheet()->setCellValue("B3", "% Registros");
$objPHPExcel->getActiveSheet()->getStyle("A2:B3")->applyFromArray($estiloTituloColumnas);
$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);


$fil=3;
for($p=0; $p<(count($mat_gru)); $p++){
    $fil++;
    $pr="";
    $i = 65;
    
    $Col=chr($i);
    $Col=$pr.$Col;
    $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil, $mat_gru[$p]);
    
    $i++;
    $Col=chr($i);
    $Col=$pr.$Col;
    $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil, $mat_ret[$p]);
}
$objPHPExcel->getActiveSheet()->getStyle('A4:'.$Col.$fil)->applyFromArray($estiloinformacion);

$objWorksheet = $objPHPExcel->getActiveSheet();

$dataseriesLabels = array(
    new PHPExcel_Chart_DataSeriesValues('String', 'Incompletos!$B$3', NULL, 1),   //  2010
);

$xAxisTickValues = array(
    new PHPExcel_Chart_DataSeriesValues('String', 'Incompletos!$A$4:$A$'.$fil, NULL, 4),  //  Q1 to Q4
);

$dataSeriesValues = array(
    new PHPExcel_Chart_DataSeriesValues('Number', 'Incompletos!$B$4:$B$'.$fil, NULL, 4),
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

$title = new PHPExcel_Chart_Title('Registros Incompletos '.$per.'° Período de '.$ano);
$yAxisLabel = new PHPExcel_Chart_Title('Registros');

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

$chart->setTopLeftPosition('D2');
$chart->setBottomRightPosition('N20');

$objWorksheet->addChart($chart);

$k++;
if($k>0){
     $objPHPExcel->createSheet();
}
$objPHPExcel->setActiveSheetIndex($k);
$objPHPExcel->getActiveSheet()->setTitle("Consolidado");

$objPHPExcel->getActiveSheet()->setCellValue("A2", "CONSOLIDADO DE REGISTROS");
$objPHPExcel->getActiveSheet()->mergeCells("A2:C2");
$objPHPExcel->getActiveSheet()->setCellValue("A3", "Sección");
$objPHPExcel->getActiveSheet()->setCellValue("B3", "% Completos");
$objPHPExcel->getActiveSheet()->setCellValue("C3", "% Incompletos");

$objPHPExcel->getActiveSheet()->getStyle("A2:C3")->applyFromArray($estiloTituloColumnas);
$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);

$fil=3;
for($p=0; $p<(count($mat_gru)); $p++){
    $fil++;
    $pr="";
    $i = 65;
    
    $Col=chr($i);
    $Col=$pr.$Col;
    $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil, $mat_gru[$p]);
    
    $i++;
    $Col=chr($i);
    $Col=$pr.$Col;
    $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil, $mat_fall[$p]);

    $i++;
    $Col=chr($i);
    $Col=$pr.$Col;
    $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil, $mat_ret[$p]);

}

$objPHPExcel->getActiveSheet()->getStyle('A4:'.$Col.$fil)->applyFromArray($estiloinformacion);

$objWorksheet = $objPHPExcel->getActiveSheet();

$dataseriesLabels = array(
    new PHPExcel_Chart_DataSeriesValues('String', 'Consolidado!$B$3', NULL, 1),
    new PHPExcel_Chart_DataSeriesValues('String', 'Consolidado!$C$3', NULL, 1),
);

$xAxisTickValues = array(
    new PHPExcel_Chart_DataSeriesValues('String', 'Consolidado!$A$4:$A$'.$fil, NULL, 4),  //  Q1 to Q4
);

$dataSeriesValues = array(
    new PHPExcel_Chart_DataSeriesValues('Number', 'Consolidado!$B$4:$B$'.$fil, NULL, 4),
    new PHPExcel_Chart_DataSeriesValues('Number', 'Consolidado!$C$4:$C$'.$fil, NULL, 4),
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

$title = new PHPExcel_Chart_Title('Registros '.$per.'° Período de '.$ano);
$yAxisLabel = new PHPExcel_Chart_Title('Registros');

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

$chart->setTopLeftPosition('F2');
$chart->setBottomRightPosition('P20');

$objWorksheet->addChart($chart);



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
$nombre_archivo=$carpeta."Anotador_".$per."_periodo_".$ano.".xlsx";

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
$obj_bd->bd_desconectar();
$obj_bd1->bd_desconectar();
$obj_bd2->bd_desconectar();

echo json_encode($response);        

?>