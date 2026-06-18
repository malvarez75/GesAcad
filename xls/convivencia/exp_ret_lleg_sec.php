<?php
@session_start();
require('../../class_'.$_SESSION['ie'].'/sources.php');
require ("../../class/data.php");
require ("../../class/functions.php");

$obj_sou= new sources();
$obj_fun= new functions();

@session_start();
$ano=$_SESSION['ano_lec'];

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
    'size' =>10,
    'color'     => array(
        'rgb' => '000000'
    )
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

$var_cp=explode(";", $_REQUEST['cp']);
$per=$var_cp[0];
switch ($per) {
    case '1':
        $fec_ini=$_SESSION['fec_ini_ano_lec'];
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

$sec=$var_cp[1];
switch ($sec) {
    case '1':
        $sec2="INFANTIL";
        break;
    case '2':
        $sec2="3° - 5°";
        break;
    case '3':
        $sec2="6° - 8°";
        break;
    case '4':
        $sec2="9° - 11°";
        break;
}
$tituloReporte='ASISTENCIA SECCION '.$sec2;

$obj_bd = new data ();
$obj_bd1 = new data ();
$obj_bd2 = new data ();

switch ($sec){
    case 1:
        $obj_bd->bd_consultar("SELECT niv, v07t_".$per.".gru FROM (v07t_".$per." INNER JOIN m03t ON v07t_".$per.".gru=m03t.gru)  where (niv>='-4') and (niv<='2') GROUP BY v07t_".$per.".gru ORDER BY CAST(niv AS SIGNED), gru");
        break;
    case 2:
        $obj_bd->bd_consultar("SELECT niv, v07t_".$per.".gru FROM (v07t_".$per." INNER JOIN m03t ON v07t_".$per.".gru=m03t.gru)  where (niv>='3') and (niv<='5') GROUP BY v07t_".$per.".gru ORDER BY CAST(niv AS SIGNED), gru");
        break;
    case 3:
        $obj_bd->bd_consultar("SELECT niv, v07t_".$per.".gru FROM (v07t_".$per." INNER JOIN m03t ON v07t_".$per.".gru=m03t.gru)  where (niv>='6') and (niv<='8') GROUP BY v07t_".$per.".gru ORDER BY CAST(niv AS SIGNED), gru");
        break;
    case 4:
        $obj_bd->bd_consultar("SELECT niv, v07t_".$per.".gru FROM (v07t_".$per." INNER JOIN m03t ON v07t_".$per.".gru=m03t.gru)  where (niv>='9') and (niv<='11') GROUP BY v07t_".$per.".gru ORDER BY CAST(niv AS SIGNED), gru");
        break;
}
if ($obj_bd->numregistros > 0){
    $fec_ref=$fec_ini;
    $titulosColumnas = array();
    $titulosColumnas[] = 'N°';
    $titulosColumnas[] = 'CÓDIGO';
    $titulosColumnas[] = 'ESTUDIANTE';

    $titulosColumnas2 = array();
    $titulosColumnas2[] = "";
    $titulosColumnas2[] = "";
    $titulosColumnas2[] = "";

    $mat_fec= array();
    $mat_fec[] = "";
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
    while ($k<$obj_bd->numregistros){
        $registro = $obj_bd->bd_extraer();        
        $gru=$registro["gru"];
        $mat_gru[]=$gru;

        if($k>0){
             $objPHPExcel->createSheet();
        }
        $objPHPExcel->setActiveSheetIndex($k);
        $objPHPExcel->getActiveSheet()->setTitle("Grupo ".$gru);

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
            ->setCellValue('C1', $obj_sou->nombre_organizacion)
            ->setCellValue('C2', $obj_sou->nombre_organizacion2)
            ->setCellValue('C3', $obj_sou->nombre_organizacion3)
            ->setCellValue('C4', $tituloReporte);
        $objPHPExcel->getActiveSheet()->getStyle('A1:C4')->applyFromArray($estiloTituloReporte);

        $objPHPExcel->getActiveSheet()
            ->setCellValue('E1', 'CONVENCIONES')
            ->setCellValue('E2', 'F: Falla   (El estudiante tiene las ausencias registradas en TODAS las horas, ó tiene JUSTIFICACIÓN en la REFLEXIÓN)')
            ->setCellValue('E3', 'R: Retardo (El estudiante tiene las ausencias registradas en la Reflexión o en la 1° hora)')
            ->setCellValue('E4', 'A: Ausente (El estudiante tiene ausencias registradas a partir de la 2° hora, ó tiene una JUSTIFICACIÓN a partir de la 1° hora.)');
        $objPHPExcel->getActiveSheet()->mergeCells("E1:Z1");
        $objPHPExcel->getActiveSheet()->mergeCells("E2:Z2");
        $objPHPExcel->getActiveSheet()->mergeCells("E3:Z3");
        $objPHPExcel->getActiveSheet()->mergeCells("E4:Z4");

        $objPHPExcel->getActiveSheet()->getStyle('E1:Z1')->applyFromArray($estiloTituloConvenciones);
        $objPHPExcel->getActiveSheet()->getStyle('E2:Z4')->applyFromArray($estiloConvenciones);

        $pr="";
        $i = 65;
        $fil=6;
        $fil2=7;
        $ult_col="";
        $ult_mes="";
        for($j=0; $j < (count($titulosColumnas)); $j++){
            $Col=chr($i);
            $Col=$pr.$Col;
            if($j<=2){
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
        $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil2, "Fallas");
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
        $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil2, "Retardos");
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
        $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil2, "Ausencias");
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
        
        $obj_bd1->bd_consultar("SELECT cod_est, ape_est, nom_est FROM m10t WHERE (gru='$gru') and (mat='1') ORDER BY ape_est, nom_est");
        if ($obj_bd1->numregistros>0)
        {
            $j=1;
            $fondo=false;
            while ($j<=($obj_bd1->numregistros))
            {
                $registro1 = $obj_bd1->bd_extraer();
                $cod_est=$registro1[0];
                $ape_est=($registro1[1]); 
                $nom_est=($registro1[2]); 

                $campo=array();
                $campo[0]=$j;
                $comentario[0]="";
                $alt_com[0]=0;
                $campo[1]=$cod_est;
                $comentario[1]="";
                $alt_com[1]=0;
                $campo[2]=$ape_est." ".$nom_est;
                $comentario[2]="";
                $alt_com[2]=0;

                for($n=3;$n<count($mat_fec);$n++){
                    $dia_sem=date("w",strtotime($mat_fec[$n]));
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
                    if($k<=1){
                        $num_hor_dia=($_SESSION['num_hor_'.$hor_dia]-1);
                    }else{
                        $num_hor_dia=$_SESSION['num_hor_'.$hor_dia];
                    }
                    $obj_bd2->bd_consultar("SELECT v07t_".$per.".hor, v07t_".$per.".mot, m05t.des FROM (v07t_".$per." INNER JOIN m05t ON v07t_".$per.".cod_asi=m05t.cod) WHERE (cod_est='$cod_est') and (v07t_".$per.".fec='".$mat_fec[$n]."') order by v07t_".$per.".hor");
                    if ($obj_bd2->numregistros>0)
                    {
                        
                        if($obj_bd2->numregistros>=$num_hor_dia){
                            $campo[$n]="F";
                            $comentario[$n]="Reflexión\r\n";
                            $comentario[$n].="Ausente toda la jornada\r\n";
                            $alt_com[$n]=20*2;
                        }else{
                            $p=1;
                            $falta=false;
                            while ($p<=($obj_bd2->numregistros))
                            {
                                $registro2 = $obj_bd2->bd_extraer();
                                $hor=$registro2['hor'];
                                $mot=$registro2['mot'];
                                $des=$registro2['des'];

                                if($p==1){
                                    if($hor=="0"){
                                        $comentario[$n]="Reflexión";
                                        if($mot==""){
                                            $campo[$n]="R";
                                        }else{
                                            $comentario[$n].=" Justificada";
                                            $campo[$n]="F";
                                            $falta=true;
                                        }
                                    }else{
                                        if($hor=="1"){
                                            $comentario[$n]=$hor."° - ".$des;
                                            if($mot==""){
                                                $campo[$n]="R";
                                            }else{
                                                $comentario[$n].=" Justificada";
                                                $campo[$n]="A";
                                            }
                                        }else{
                                            $campo[$n]="A";
                                            $comentario[$n]=$hor."° - ".$des;
                                        }
                                    }
                                }else{
                                    $comentario[$n].=$hor."° - ".$des;
                                    if($mot!=""){
                                        $comentario[$n].=" Justificada";
                                        if(!$falta){
                                            $campo[$n]="A";
                                        }
                                    }
                                    
                                }
                                $comentario[$n].="\r\n";
                                $alt_com[$n]=20*$p;
                                $p++;
                            }
                        }
                    }else{
                        $campo[$n]="";
                        $comentario[$n]="";
                        $alt_com[$n]=0;
                    }

                }
                $fil++;
                
                $pr="";
                $i = 65;
                for($p=0; $p<(count($campo)); $p++){
                    $Col=chr($i);
                    $Col=$pr.$Col;
                    $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil, $campo[$p]);
                    if($comentario[$p]!=""){
                        $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->setAuthor("PorEducar");
                        $objCommentRichText = $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->getText()->createTextRun("Horas Ausente");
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
                
                $formula="=COUNTIF(D".$fil.":".$Col.$fil.",\"F\")";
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
                $formula="=COUNTIF(D".$fil.":".$Col.$fil.",\"R\")";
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
                $formula="=COUNTIF(D".$fil.":".$Col.$fil.",\"A\")";
                $Col=chr($i);
                $Col=$pr.$Col;
                $Col_tot3=$Col;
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
                if($fondo){
                    $objPHPExcel->getActiveSheet()->getStyle('A'.$fil.':'.$Col.$fil)->applyFromArray($estiloinformacion2);
                }else{
                    $objPHPExcel->getActiveSheet()->getStyle('A'.$fil.':'.$Col.$fil)->applyFromArray($estiloinformacion);
                }
                $fondo=!$fondo;
                $j++;
            }
        }

        $formula1="=SUM(".$Col_tot1."8:".$Col_tot1.$fil.")";
        $formula2="=SUM(".$Col_tot2."8:".$Col_tot2.$fil.")";
        $formula3="=SUM(".$Col_tot3."8:".$Col_tot3.$fil.")";

        $fil++;
        $Col=chr($i);
        $Col=$pr.$Col;
        $objPHPExcel->getActiveSheet()->setCellValue($Col_tot1.$fil, $formula1);
        $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
        $mat_fall[]="='Grupo ".$gru."'!".$Col_tot1.$fil;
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
        $mat_ret[]="='Grupo ".$gru."'!".$Col_tot2.$fil;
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
        $objPHPExcel->getActiveSheet()->setCellValue($Col_tot3.$fil, $formula3);
        $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
        $mat_aus[]="='Grupo ".$gru."'!".$Col_tot3.$fil;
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

        $objPHPExcel->getActiveSheet()->freezePaneByColumnAndRow(3,8); 

        $k++;
    }

    if($k>0){
         $objPHPExcel->createSheet();
    }
    $objPHPExcel->setActiveSheetIndex($k);
    $objPHPExcel->getActiveSheet()->setTitle("Fallas");

    $objPHPExcel->getActiveSheet()->setCellValue("A2", "FALLAS");
    $objPHPExcel->getActiveSheet()->mergeCells("A2:B2");
    $objPHPExcel->getActiveSheet()->setCellValue("A3", "Grupo");
    $objPHPExcel->getActiveSheet()->setCellValue("B3", "# Estudiantes");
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
        new PHPExcel_Chart_DataSeriesValues('String', 'Fallas!$B$3', NULL, 1),   //  2010
    );
    
    $xAxisTickValues = array(
        new PHPExcel_Chart_DataSeriesValues('String', 'Fallas!$A$4:$A$'.$fil, NULL, 4),  //  Q1 to Q4
    );
    
    $dataSeriesValues = array(
        new PHPExcel_Chart_DataSeriesValues('Number', 'Fallas!$B$4:$B$'.$fil, NULL, 4),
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

    $title = new PHPExcel_Chart_Title('Fallas '.$per.'° Período de '.$ano);
    $yAxisLabel = new PHPExcel_Chart_Title('Estudiantes');


    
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
    $objPHPExcel->getActiveSheet()->setTitle("Retardos");

    $objPHPExcel->getActiveSheet()->setCellValue("A2", "RETARDOS");
    $objPHPExcel->getActiveSheet()->mergeCells("A2:B2");
    $objPHPExcel->getActiveSheet()->setCellValue("A3", "Grupo");
    $objPHPExcel->getActiveSheet()->setCellValue("B3", "# Estudiantes");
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
        new PHPExcel_Chart_DataSeriesValues('String', 'Retardos!$B$3', NULL, 1),   //  2010
    );
    
    $xAxisTickValues = array(
        new PHPExcel_Chart_DataSeriesValues('String', 'Retardos!$A$4:$A$'.$fil, NULL, 4),  //  Q1 to Q4
    );
    
    $dataSeriesValues = array(
        new PHPExcel_Chart_DataSeriesValues('Number', 'Retardos!$B$4:$B$'.$fil, NULL, 4),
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

    $title = new PHPExcel_Chart_Title('Retardos '.$per.'° Período de '.$ano);
    $yAxisLabel = new PHPExcel_Chart_Title('Estudiantes');


    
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
    $objPHPExcel->getActiveSheet()->setTitle("Ausencias");

    $objPHPExcel->getActiveSheet()->setCellValue("A2", "AUSENCIAS");
    $objPHPExcel->getActiveSheet()->mergeCells("A2:B2");
    $objPHPExcel->getActiveSheet()->setCellValue("A3", "Grupo");
    $objPHPExcel->getActiveSheet()->setCellValue("B3", "# Estudiantes");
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
        $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil, $mat_aus[$p]);
    }
    $objPHPExcel->getActiveSheet()->getStyle('A4:'.$Col.$fil)->applyFromArray($estiloinformacion);

    $objWorksheet = $objPHPExcel->getActiveSheet();
    
    $dataseriesLabels = array(
        new PHPExcel_Chart_DataSeriesValues('String', 'Ausencias!$B$3', NULL, 1),   //  2010
    );
    
    $xAxisTickValues = array(
        new PHPExcel_Chart_DataSeriesValues('String', 'Ausencias!$A$4:$A$'.$fil, NULL, 4),  //  Q1 to Q4
    );
    
    $dataSeriesValues = array(
        new PHPExcel_Chart_DataSeriesValues('Number', 'Ausencias!$B$4:$B$'.$fil, NULL, 4),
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

    $title = new PHPExcel_Chart_Title('Ausencias '.$per.'° Período de '.$ano);
    $yAxisLabel = new PHPExcel_Chart_Title('Estudiantes');


    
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

    $objPHPExcel->getActiveSheet()->setCellValue("A2", "CONSOLIDADO DE ASISTENCIA");
    $objPHPExcel->getActiveSheet()->mergeCells("A2:D2");
    $objPHPExcel->getActiveSheet()->setCellValue("A3", "Grupo");
    $objPHPExcel->getActiveSheet()->setCellValue("B3", "# Fallas");
    $objPHPExcel->getActiveSheet()->setCellValue("C3", "# Retardos");
    $objPHPExcel->getActiveSheet()->setCellValue("D3", "# Ausencias");
    $objPHPExcel->getActiveSheet()->getStyle("A2:D3")->applyFromArray($estiloTituloColumnas);
    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
    
    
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

        $i++;
        $Col=chr($i);
        $Col=$pr.$Col;
        $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil, $mat_aus[$p]);
    }

    $objPHPExcel->getActiveSheet()->getStyle('A4:'.$Col.$fil)->applyFromArray($estiloinformacion);

    $objWorksheet = $objPHPExcel->getActiveSheet();
    
    $dataseriesLabels = array(
        new PHPExcel_Chart_DataSeriesValues('String', 'Consolidado!$B$3', NULL, 1),
        new PHPExcel_Chart_DataSeriesValues('String', 'Consolidado!$C$3', NULL, 1),
        new PHPExcel_Chart_DataSeriesValues('String', 'Consolidado!$D$3', NULL, 1),
    );
    
    $xAxisTickValues = array(
        new PHPExcel_Chart_DataSeriesValues('String', 'Consolidado!$A$4:$A$'.$fil, NULL, 4),  //  Q1 to Q4
    );
    
    $dataSeriesValues = array(
        new PHPExcel_Chart_DataSeriesValues('Number', 'Consolidado!$B$4:$B$'.$fil, NULL, 4),
        new PHPExcel_Chart_DataSeriesValues('Number', 'Consolidado!$C$4:$C$'.$fil, NULL, 4),
        new PHPExcel_Chart_DataSeriesValues('Number', 'Consolidado!$D$4:$D$'.$fil, NULL, 4),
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

    $title = new PHPExcel_Chart_Title('Faltas de Asistencia '.$per.'° Período de '.$ano);
    $yAxisLabel = new PHPExcel_Chart_Title('Estudiantes');


    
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

}

$objPHPExcel->setActiveSheetIndex(0);
$carpeta = '../../downloads/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
switch ($sec) {
    case '1':
        $sec2="infantil";
        break;
    case '2':
        $sec2="3_5";
        break;
    case '3':
        $sec2="6_8";
        break;
    case '4':
        $sec2="9_11";
        break;
}
$carpeta = '../../downloads/convivencia/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../downloads/convivencia/'.$_SESSION['ced_pro'].'/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$nombre_archivo=$carpeta."asistencia_".$sec2."_".$per."_periodo_".$ano.".xlsx";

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