<?php

@session_start();
require('../class_'.$_SESSION['ie'].'/sources.php');
require ("data.php");
require ("functions.php");

$obj_sou= new sources();
$obj_fun= new functions();
$var_cp=explode(";",$_REQUEST['cp']);

$per=$var_cp[0];

@session_start();
$ced =$_SESSION['ced_pro'];

$obj_bd5 = new data ();
$obj_bd5->bd_consultar("SELECT v01t.gru, cod_asi from (v01t INNER JOIN m03t ON v01t.gru=m03t.gru) where (v01t.ced_pro='$ced') and (est='1') order by m03t.niv, v01t.gru");
if ($obj_bd5->numregistros>0)
{
    require_once "excel/Classes/PHPExcel.php";
    $objPHPExcel = new PHPExcel();

    //Informacion del excel
    $objPHPExcel->getProperties()
        ->setCreator($obj_sou->dominio)
        ->setLastModifiedBy($obj_sou->dominio)
        ->setTitle("Planilla de Calificaciones")
        ->setSubject("Planillas")
        ->setDescription("Documento Exportado por la Plataforma Académica")
        ->setKeywords("planilla  asignatura  grupo")
        ->setCategory("planillas");


    $k=0;
    while($k<$obj_bd5->numregistros){
        $registro5 = $obj_bd5->bd_extraer();
        $asi = $registro5['cod_asi'];
        $gru = $registro5['gru'];

        $obj_bd = new data ();
        $obj_bd->bd_consultar("SELECT * from m05t where (cod='$asi')");
        if ($obj_bd->numregistros>0)
        {
          $registro = $obj_bd->bd_extraer();
          $cod_are = $registro['cod_are'];
          $nom_asi = $registro['des'];
        }

        $tituloReporte = "PLANILLA DE CALIFICACIONES";
        $serie=$obj_fun->encrypt("planilla");
        $titulosColumnas = array('N°','CODIGO', 'APELLIDOS', 'NOMBRES');

        if($k>0){
             $objPHPExcel->createSheet();
        }
        $objPHPExcel->setActiveSheetIndex($k);

        

        $objPHPExcel->getActiveSheet()
            ->setCellValue('A1', $tituloReporte)
            ->setCellValue('A2', $serie)
            ->setCellValue('A3', 'Período')
            ->setCellValue('B3', $per)
            ->setCellValue('A4', 'Grupo')
            ->setCellValue('B4', $gru)
            ->setCellValue('A5', 'Asignatura')
            ->setCellValue('B5', $nom_asi)
            ->setCellValue('C4', $asi);

        $j=0;
        for($i = 65; $i <= 68; $i++){
          $col=chr($i);
          $objPHPExcel->getActiveSheet()->setCellValue($col.'7',  $titulosColumnas[$j]);
          $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(True);
          $j++;
        }
        $i-=1;
        $estiloTituloReporte = array(
        'font' => array(
            'name'      => 'Verdana',
            'bold'      => true,
            'italic'    => false,
            'strike'    => false,
            'size' =>16,
            'color'     => array(
                'rgb' => 'FFFFFF'
            )
        ),
        'fill' => array(
          'type'  => PHPExcel_Style_Fill::FILL_SOLID,
          'color' => array(
                'rgb' => '4F6228')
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
            'type'       => PHPExcel_Style_Fill::FILL_GRADIENT_LINEAR,
            'rotation'   => 90,
            'startcolor' => array(
                'rgb' => '4F6228'
            ),
            'endcolor' => array(
                'rgb' => 'AEC879'
            )
        ),
        'borders' => array(
            'top' => array(
                'style' => PHPExcel_Style_Border::BORDER_MEDIUM ,
                'color' => array(
                    'rgb' => '143860'
                )
            ),
            'bottom' => array(
                'style' => PHPExcel_Style_Border::BORDER_MEDIUM ,
                'color' => array(
                    'rgb' => '143860'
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
        $estiloSerie->applyFromArray(array('font' => array('name'  => 'Arial','color' => array('rgb' => 'FFFFFF'))));

        $mat_id_not="";
        $mat_por="";

        $obj_bd1 = new data ();
        $obj_bd1->bd_consultar("SELECT id, des, fec_act, por FROM v05t WHERE (gru='$gru') and (per='$per') and (cod_asi='$asi') order by id");
        if ($obj_bd1->numregistros > 0){
            $j=1;
            while ($j<=$obj_bd1->numregistros){
                $registro1 = $obj_bd1->bd_extraer();
                $id_not=$registro1["id"];
                $mat_id_not[]=$id_not;
                $mat_por[]=$registro1["por"];
                $des=$registro1["des"];
                $fec_act=$registro1["fec_act"];
                if($fec_act=="0000-00-00"){
                    $fecha="";
                    $com_fec="Pendiente:";
                }else{
                    $t_year=date("Y",strtotime($registro1["fec_act"]));
                    $t_month=date("m",strtotime($registro1["fec_act"]));
                    $t_day=date("d",strtotime($registro1["fec_act"]));
                    $fecha=PHPExcel_Shared_Date::FormattedPHPToExcel($t_year, $t_month, $t_day);                    
                    $com_fec=$fec_act.":";
                }

                $col=chr($i+$j);

                $objPHPExcel->getActiveSheet()->setCellValue($col.'6',  $id_not);
                $objPHPExcel->getActiveSheet()->setSharedStyle($estiloSerie, $col.'6');

                $objPHPExcel->getActiveSheet()->setCellValue($col.'7',  $fecha);
                $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth(12);
                $objPHPExcel->getActiveSheet()->getStyle($col.'7')->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_DATE_XLSX14);

                $objPHPExcel->getActiveSheet()->getComment($col.'7')->setAuthor("Calasanz");
                $objCommentRichText = $objPHPExcel->getActiveSheet()->getComment($col.'7')->getText()->createTextRun($com_fec);
                $objCommentRichText->getFont()->setBold(true);
                $objPHPExcel->getActiveSheet()->getComment($col.'7')->getText()->createTextRun("\r\n");
                $objPHPExcel->getActiveSheet()->getComment($col.'7')->getText()->createTextRun($des);
                
                $j++;
            }
            $col=chr($i+$j);
            $objPHPExcel->getActiveSheet()->setSharedStyle($estiloSerie, $col.'6');

            $objPHPExcel->getActiveSheet()->setCellValue($col.'7',  "Def");
            $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth(12);
            $objPHPExcel->getActiveSheet()->getComment($col.'7')->setAuthor("Calasanz");
            $objCommentRichText = $objPHPExcel->getActiveSheet()->getComment($col.'7')->getText()->createTextRun("Acumulado");
            $objCommentRichText->getFont()->setBold(true);
            $objPHPExcel->getActiveSheet()->getComment($col.'7')->getText()->createTextRun("\r\n");
            $objPHPExcel->getActiveSheet()->getComment($col.'7')->getText()->createTextRun("Sumatoria de Valoración * Porcentaje");
            $can_col=$j-1;
        }

        $objPHPExcel->getActiveSheet()->getStyle('A1:'.$col.'1')->applyFromArray($estiloTituloReporte);
        $objPHPExcel->getActiveSheet()->mergeCells('A1:'.$col.'1');
        $objPHPExcel->getActiveSheet()->mergeCells('A2:'.$col.'2');
        $objPHPExcel->getActiveSheet()->getStyle('A7:'.$col.'7')->applyFromArray($estiloTituloColumnas);
        $objPHPExcel->getActiveSheet()->setSharedStyle($estiloSerie, "A2");
        $objPHPExcel->getActiveSheet()->setSharedStyle($estiloSerie, "C4");

        $obj_bd = new data();
        $obj_bd->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (gru='$gru') and (mat='1') and (can='') order by ape_est, nom_est");
        if ($obj_bd->numregistros > 0)
        {
            $j=1;
            while ($j<=($obj_bd->numregistros))
            {
                $registro = $obj_bd->bd_extraer();
                $campo[0]=$j;
                $campo[1]=$registro['cod_est'];
                $campo[2]=$registro['ape_est'];
                $campo[3]=$registro['nom_est'];

                $fil=$j+7;
                for($i = 0; $i <= 3; $i++){
                    $col=chr((65+$i));
                    $objPHPExcel->getActiveSheet()->setCellValue($col.$fil, $campo[$i]);
                }
                if($_SESSION['tru_not']==''){
                    $formula="=ROUND(";
                }else{
                    $formula="=TRUNC(";
                }
                for($m=0;$m<count($mat_id_not);$m++){
                    $col=chr((69+$m));
                    $obj_bd1 = new data ();
                    $obj_bd1->bd_consultar("SELECT val_not FROM v10t_".$per." WHERE (cod_est='{$campo[1]}') and (id_not='{$mat_id_not[$m]}')");
                    if ($obj_bd1->numregistros > 0){
                        $registro1 = $obj_bd1->bd_extraer();
                        $objPHPExcel->getActiveSheet()->setCellValue($col.$fil, $obj_fun->decrypt($registro1['val_not']));
                        $formula.="(".$col.$fil."*".$mat_por[$m]."/100)+";
                    }else{
                        $formula.="(".$col.$fil."*".$mat_por[$m]."/100)+";
                    }
                }
                $formula=substr($formula,0,strlen($formula)-1);
                $formula.=",1)";
                $colu=chr((69+$m));
                $objPHPExcel->getActiveSheet()->setCellValue($colu.$fil, $formula);
                $j++;
            }
        }
        $objPHPExcel->getSecurity()->setLockWindows(true);
        $objPHPExcel->getSecurity()->setLockStructure(true);
        $objPHPExcel->getSecurity()->setWorkbookPassword("planilla");
        $objPHPExcel->getActiveSheet()->getProtection()->setPassword('planilla');
        $objPHPExcel->getActiveSheet()->getProtection()->setSheet(true);
        $objPHPExcel->getActiveSheet()->getProtection()->setSort(true);
        $objPHPExcel->getActiveSheet()->getProtection()->setInsertColumns(true);
        $objPHPExcel->getActiveSheet()->getProtection()->setFormatCells(true);
        $objPHPExcel->getActiveSheet()->getStyle('A7:'.$col.'7')->getProtection()->setLocked( PHPExcel_Style_Protection::PROTECTION_UNPROTECTED );        
        $objPHPExcel->getActiveSheet()->getStyle('A8:'.$col.'100')->getProtection()->setLocked( PHPExcel_Style_Protection::PROTECTION_UNPROTECTED );
        $objPHPExcel->getActiveSheet()->getStyle('A8:'.$col.'100')->getAlignment()->setWrapText(true);

        $nom_asi=$obj_fun->quitar_tildes($nom_asi);
        $tit_asi=explode(" ",$nom_asi);
        $asignatura="";
        for($h=0;$h<count($tit_asi);$h++){
            if(strlen($tit_asi[$h])>4){
                $tit_asi[$h]=substr($tit_asi[$h], 0,4);
            }
            $asignatura.=$tit_asi[$h]."_";
        }
        $objPHPExcel->getActiveSheet()->setTitle($asignatura.$gru);
        $objPHPExcel->getActiveSheet()->freezePaneByColumnAndRow(0,8); 

        $k++;
    }
    $objPHPExcel->setActiveSheetIndex(0);
    $nombre_archivo="valoracion_".$ced."_".$per."_".$obj_bd5->ano_act.".xlsx";

    header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
    header("Content-Disposition: attachment;filename=$nombre_archivo");
    header("Cache-Control: max-age=0");

    $objWriter=PHPExcel_IOFactory::createWriter($objPHPExcel,"Excel2007");
    $objWriter->save('php://output'); 

}
?>