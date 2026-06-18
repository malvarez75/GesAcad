<?php
@session_start();
require('../../class_'.$_SESSION['ie'].'/sources.php');
require ("../../class/data.php");
require ("../../class/functions.php");

$obj_sou= new sources();
$obj_fun= new functions();

$var_cp=explode(";",$_REQUEST['cp']);
$per = $var_cp[0];
$ano=$_SESSION['ano_lec'];
$ced =$_SESSION['ced_pro'];

$response =  array(
        'op' => $per,
        'file' => ""
    ); 
$obj_bd = new data ();
$obj_bd5 = new data ();
$obj_bd5->bd_consultar("SELECT v01t.gru, cod_asi from (v01t INNER JOIN m03t ON v01t.gru=m03t.gru) where (v01t.ced_pro='$ced') and (est='1') order by CAST(m03t.niv AS SIGNED), v01t.gru");
if ($obj_bd5->numregistros>0)
{
    require_once "../excel/Classes/PHPExcel.php";
    $objPHPExcel = new PHPExcel();

    //Informacion del excel
    $objPHPExcel->getProperties()
        ->setCreator($obj_sou->dominio)
        ->setLastModifiedBy($obj_sou->dominio)
        ->setTitle("Planeadores Diarios")
        ->setSubject("Planeadores")
        ->setDescription("Documento generado con PHPExcel")
        ->setKeywords("planeador  asignatura  grupo")
        ->setCategory("planeadores");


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
        $obj_bd->bd_consultar("Select * from m03t where (gru='$gru')");
        if ($obj_bd->numregistros > 0)
        {
            $registro = $obj_bd->bd_extraer();
            $val_niv = $registro['niv'];
        }

        if($per==1){
            $fec_ini_bim=$_SESSION['fec_ini_ano_lec'];
        }else{
            $per_ant=$per-1;
            $fec_ini_bim=date("Y-m-d",strtotime($_SESSION['fin_'.$per_ant]." +1 days"));
        }
        $fec_fin_bim=$_SESSION['fin_'.$per];

        $tituloReporte = "PLANEADOR DIARIO DE CLASES";
        $serie=$obj_fun->encrypt("planeador");
        $titulosColumnas = array('FECHA', 'INDICADOR DE DESEMPEÑO', 'ACTIVIDAD', 'ADAPTACIONES CURRICULARES', 'RECURSOS', 'ENCUENTRO DE SABERES');
        $anchoColumnas = array('15', '80', '80', '80', '80', '80');

        if($k>0){
             $objPHPExcel->createSheet();
        }
        $objPHPExcel->setActiveSheetIndex($k);

        $nom_asi=$obj_fun->quitar_tildes($nom_asi);
        $tit_asi=explode(" ",$nom_asi);
        $asignatura="";
        for($h=0;$h<count($tit_asi);$h++){
            if(strlen($tit_asi[$h])>4){
                $tit_asi[$h]=substr($tit_asi[$h], 0,4);
            }
            $asignatura.=$tit_asi[$h]."_";
        }
        $asignatura=substr($asignatura,0,26).$gru;
        $objPHPExcel->getActiveSheet()->setTitle($asignatura);

        $objPHPExcel->getActiveSheet()
            ->mergeCells('A1:C1');

        $objPHPExcel->getActiveSheet()
            ->setCellValue('A1', $tituloReporte)
            ->setCellValue('A2', $serie)
            ->setCellValue('B2', $val_niv)
            ->setCellValue('C2', $asi)
            ->setCellValue('A3', 'Período')
            ->setCellValue('B3', $per)
            ->setCellValue('A4', 'Grupo')
            ->setCellValue('B4', $gru)
            ->setCellValue('A5', 'Asignatura')
            ->setCellValue('B5', $nom_asi)
            ->setCellValue('C3', "MUY IMPORTANTE !!!")
            ->setCellValue('C4', "El indicador de Desempeño SOLO se debe seleccionar")
            ->setCellValue('C5', "de la lista desplegable.");

        $j=0;
        for($i = 65; $i <= 70; $i++){
          $Col=chr($i);
          $objPHPExcel->getActiveSheet()->setCellValue($Col.'7',  $titulosColumnas[$j]);
          $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setWidth($anchoColumnas[$j]);
          $j++;
        }

        

        $ult_fil_ind_des=1;
        $obj_bd->bd_consultar("SELECT cod, ind_des FROM v38t WHERE (p".$per."='1') and (cod_asi='$asi') and (niv='$val_niv') and (inc='') ORDER BY cod");
        if ($obj_bd->numregistros>0)
        {
            $i=0;
            while ($i<$obj_bd->numregistros)
            {
                $registro = $obj_bd->bd_extraer();
                $campo[0]=$registro['ind_des'];
                
                $objPHPExcel->getActiveSheet()->setCellValue("H".($i+1), $campo[0]);

                $i++;
            }
            $ult_fil_ind_des=$i;
        }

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
        $estiloNoCambio = array(
        'font' => array(
            'italic'    => true,
        ),
        'fill' => array(
          'type'  => PHPExcel_Style_Fill::FILL_SOLID,
          'color' => array(
                'rgb' => 'FFBBBB')
        ),
        'borders' => array(
            'allborders' => array(
                'style' => PHPExcel_Style_Border::BORDER_THIN
            )
        ),
        'alignment' => array(
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
            'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
            'rotation' => 0,
            'wrap' => TRUE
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
        $estiloSerie = array(
            'font' => array(
                'name'  => 'Arial',
                'color' => array(
                    'rgb' => 'FFFFFF'
                    )
                )
            );

        $objPHPExcel->getActiveSheet()->getStyle('A1:F1')->applyFromArray($estiloTituloReporte);
        $objPHPExcel->getActiveSheet()->getStyle('A7:F7')->applyFromArray($estiloTituloColumnas);
        $objPHPExcel->getActiveSheet()->getStyle('C3:C5')->applyFromArray($estiloNoCambio);
        $objPHPExcel->getActiveSheet()->getStyle('A2:C2')->applyFromArray($estiloSerie);
        $objPHPExcel->getActiveSheet()->getStyle('H1:H'.$ult_fil_ind_des)->applyFromArray($estiloSerie);
       
        $j=1;
        
        $obj_bd->bd_consultar("SELECT v02t.fec, v38t.ind_des, v02t.act, v02t.ada_cur, v02t.rec, v02t.enc_sab from (v02t INNER JOIN v38t ON v02t.tem=v38t.cod) where (gru='$gru') and (per='$per') and (v02t.cod_asi='$asi') order by fec");
        if ($obj_bd->numregistros>0)
        {
            while ($j<=($obj_bd->numregistros))
            {
                $registro = $obj_bd->bd_extraer();
                $fec_ini_bim=date("Y-m-d",strtotime($registro['fec']));
                $t_year=date("Y",strtotime($registro['fec']));
                $t_month=date("m",strtotime($registro['fec']));
                $t_day=date("d",strtotime($registro['fec']));
                $campo[0]=PHPExcel_Shared_Date::FormattedPHPToExcel($t_year, $t_month, $t_day);
                $campo[1]=$registro['ind_des'];
                $campo[2]=$registro['act'];
                $campo[3]=$registro['ada_cur'];
                $campo[4]=$registro['rec'];
                $campo[5]=$registro['enc_sab'];

                $fil=$j+7;
                for($i = 0; $i <= count($campo); $i++){
                    $col=chr((65+$i));
                    $objPHPExcel->getActiveSheet()->setCellValue($col.$fil, $campo[$i]);
                }
                $objPHPExcel->getActiveSheet()->getStyle('A'.$fil)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_DATE_XLSX14);

                $objValidation = $objPHPExcel->getActiveSheet()->getCell('B'.$fil)->getDataValidation();
                $objValidation->setType( PHPExcel_Cell_DataValidation::TYPE_LIST );
                $objValidation->setErrorStyle( PHPExcel_Cell_DataValidation::STYLE_INFORMATION );
                $objValidation->setAllowBlank(false);
                $objValidation->setShowInputMessage(true);
                $objValidation->setShowErrorMessage(true);
                $objValidation->setShowDropDown(true);
                $objValidation->setErrorTitle('Error');
                $objValidation->setError('El dato digitado no está en la lista');
                $objValidation->setPromptTitle('Seleccione un Indicador ...');
                $objValidation->setPrompt('Seleccione un indicador de la lista.');
                $objValidation->setFormula1('=\''.$asignatura.'\'!$H$1:$H$'.$ult_fil_ind_des);

                $j++;
            }
        }
        if($fec_ini_bim<$fec_fin_bim){
            $fec_com=$fec_ini_bim;
            if($j!=1){
                $fec_com=date('Y-m-d',strtotime($fec_com." +1 days"));
            }   
            while($fec_com<=$fec_fin_bim){
                $dia_sem_com=date("w",strtotime($fec_com));
                $obj_bd->bd_consultar("Select * from v33t where (dia='$dia_sem_com') and (cod_asi='$asi') and (gru='$gru') limit 1");
                if($obj_bd->numregistros>0){
                    $t_year=date("Y",strtotime($fec_com));
                    $t_month=date("m",strtotime($fec_com));
                    $t_day=date("d",strtotime($fec_com));
                    $campo[0]=PHPExcel_Shared_Date::FormattedPHPToExcel($t_year, $t_month, $t_day);
                    $campo[1]="";
                    $campo[2]="";
                    $campo[3]="";
                    $campo[4]="";
                    $campo[5]="";

                    $fil=$j+7;
                    for($i = 0; $i <= count($campo); $i++){
                        $col=chr((65+$i));
                        $objPHPExcel->getActiveSheet()->setCellValue($col.$fil, $campo[$i]);
                    }
                    $objPHPExcel->getActiveSheet()->getStyle('A'.$fil)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_DATE_XLSX14);

                    $objValidation = $objPHPExcel->getActiveSheet()->getCell('B'.$fil)->getDataValidation();
                    $objValidation->setType( PHPExcel_Cell_DataValidation::TYPE_LIST );
                    $objValidation->setErrorStyle( PHPExcel_Cell_DataValidation::STYLE_INFORMATION );
                    $objValidation->setAllowBlank(false);
                    $objValidation->setShowInputMessage(true);
                    $objValidation->setShowErrorMessage(true);
                    $objValidation->setShowDropDown(true);
                    $objValidation->setErrorTitle('Error');
                    $objValidation->setError('El dato digitado no está en la lista');
                    $objValidation->setPromptTitle('Seleccione un Indicador ...');
                    $objValidation->setPrompt('Selecciones un indicador de la lista.');
                    $objValidation->setFormula1('=\''.$asignatura.'\'!$H$1:$H$'.$ult_fil_ind_des);
                    
                    $j++;
                }
                $fec_com=date('Y-m-d',strtotime($fec_com." +1 days"));
            }
        }
        $objPHPExcel->getSecurity()->setLockWindows(true);
        $objPHPExcel->getSecurity()->setLockStructure(true);
        $objPHPExcel->getSecurity()->setWorkbookPassword("planeador");
        $objPHPExcel->getActiveSheet()->getProtection()->setPassword('planeador');
        $objPHPExcel->getActiveSheet()->getProtection()->setSheet(true);
        $objPHPExcel->getActiveSheet()->getProtection()->setSort(true);
        $objPHPExcel->getActiveSheet()->getProtection()->setInsertColumns(true);
        $objPHPExcel->getActiveSheet()->getProtection()->setFormatCells(true);        
        $objPHPExcel->getActiveSheet()->getStyle('A8:F100')->getProtection()->setLocked( PHPExcel_Style_Protection::PROTECTION_UNPROTECTED );
        $objPHPExcel->getActiveSheet()->getStyle('A8:F100')->getAlignment()->setWrapText(true);

        
        $objPHPExcel->getActiveSheet()->freezePaneByColumnAndRow(0,8); 

        $k++;
    }
    $objPHPExcel->setActiveSheetIndex(0);
    $carpeta = '../../downloads/';
    if (!file_exists($carpeta)) {
      mkdir($carpeta);
    }
    $carpeta = '../../downloads/planeadores/';
    if (!file_exists($carpeta)) {
      mkdir($carpeta);
    }
    $carpeta = '../../downloads/planeadores/'.$ced.'/';
    if (!file_exists($carpeta)) {
      mkdir($carpeta);
    }
    $nombre_archivo=$carpeta."planeador_".$ced."_".$per."_".$obj_bd5->ano_act.".xlsx";

    /*header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
    header("Content-Disposition: attachment;filename=$nombre_archivo");
    header("Cache-Control: max-age=0");*/

    $objWriter=PHPExcel_IOFactory::createWriter($objPHPExcel,"Excel2007");
    $objWriter->save($nombre_archivo);
    $response =  array(
        'op' => 'ok',
        'file' => $nombre_archivo
    );    
}

echo json_encode($response);        

?>