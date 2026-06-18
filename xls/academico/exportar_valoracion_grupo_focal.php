<?php

@session_start();
require('../../class_'.$_SESSION['ie'].'/sources.php');
require ("../../class/data.php");
require ("../../class/functions.php");

$obj_sou= new sources();
$obj_fun= new functions();
$var_cp=explode(";",$_REQUEST['cp']);

$gru=$var_cp[0];
$per=$var_cp[1];
$asi=$var_cp[2];  
$cod_gru_foc=$var_cp[3];
$per_act=$obj_sou->buscar_periodo();

date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());
$ano_act=date('Y', time());

$ced =$_SESSION['ced_pro'];

require_once "../excel/Classes/PHPExcel.php";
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

$obj_bd = new data ();
$obj_bd->bd_consultar("SELECT * from m05t where (cod='$asi')");
if ($obj_bd->numregistros>0)
{
  $registro = $obj_bd->bd_extraer();
  $cod_are = $registro['cod_are'];
  $nom_asi = $registro['des'];
}

$obj_bd->bd_consultar("Select * from m48t where (id='$cod_gru_foc')","no");
if ($obj_bd->numregistros > 0)
{
    $r = $obj_bd->bd_extraer();
    $nom_asi=$r['des'];
}
if($r['niv']=="T"){
    $nivel = "Sin Restricción";
}else{
    $obj_bd = new data ();
    $obj_bd->bd_base_gen();
    $obj_bd->bd_consultar("Select * from m27t where val='{$r['niv']}'","no");
    if ($obj_bd->numregistros > 0){
        $registro = $obj_bd->bd_extraer();
        $nivel=($registro["des"]);
    }
}
$obj_bd = new data ();
$tituloReporte = "PLANILLA DE CALIFICACIONES";
$serie=$obj_fun->encrypt("planilla");
$titulosColumnas = array('N°','GRUPO','CODIGO', 'APELLIDOS', 'NOMBRES');

$objPHPExcel->setActiveSheetIndex($k);

$objPHPExcel->getActiveSheet()
    ->setCellValue('A1', $tituloReporte)
    ->setCellValue('A2', $serie)
    ->setCellValue('A3', 'Período')
    ->setCellValue('B3', $per)
    ->setCellValue('A4', 'Nivel')
    ->setCellValue('B4', $nivel)
    ->setCellValue('A5', 'Descripción')
    ->setCellValue('B5', $nom_asi)
    ->setCellValue('C4', $asi)
    ->setCellValue('D3', "Los cambios de notas que ya se hayan importado o subido")
    ->setCellValue('D4', "sólo se pueden hacer directamente en la plataforma.")
    ->setCellValue('D5', "Porque se debe registrar la razón de dicho cambio.");

$objPHPExcel->getActiveSheet()->mergeCells('D3:G3');
$objPHPExcel->getActiveSheet()->mergeCells('D4:G4');
$objPHPExcel->getActiveSheet()->mergeCells('D5:G5');

$j=0;
for($i = 65; $i <= 69; $i++){
  $col=chr($i);
  $objPHPExcel->getActiveSheet()->setCellValue($col.'7',  $titulosColumnas[$j]);
  $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(True);
  $j++;
}
$i-=1;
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
    'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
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
$estiloSerie = new PHPExcel_Style();
$estiloSerie->applyFromArray(array('font' => array('name'  => 'Arial','color' => array('rgb' => 'FFFFFF'))));

$mat_id_not="";
$mat_por="";
$mat_id_not=array();
$mat_por=array();

if($per==1){
    $t_year=$ano_act;
    $t_month=1;
    $t_day=1;
    $fec_ini=PHPExcel_Shared_Date::FormattedPHPToExcel($t_year, $t_month, $t_day);
    $fec_ini1="01-01-".$ano_act;
}else{
    $t_year=date("Y",strtotime($_SESSION["fin_".($per-1)]));
    $t_month=date("m",strtotime($_SESSION["fin_".($per-1)]));
    $t_day=date("d",strtotime($_SESSION["fin_".($per-1)]));
    $fec_ini=PHPExcel_Shared_Date::FormattedPHPToExcel($t_year, $t_month, $t_day);
    $fec_ini1=date("d-m-Y",strtotime($_SESSION["fin_".($per-1)]));
}
$t_year=date("Y",strtotime($_SESSION["fin_".$per]));
$t_month=date("m",strtotime($_SESSION["fin_".$per]));
$t_day=date("d",strtotime($_SESSION["fin_".$per]));
$fec_fin=PHPExcel_Shared_Date::FormattedPHPToExcel($t_year, $t_month, $t_day);
$fec_fin1=date("d-m-Y",strtotime($_SESSION["fin_".$per]));

$obj_bd1 = new data ();
$obj_bd1->bd_consultar("SELECT id, des, fec_act, por FROM v05t WHERE (gru='$gru') and (per='$per') and (cod_asi='$asi') order by id");
if ($obj_bd1->numregistros > 0){
    $j=1;
    while ($j<=$obj_bd1->numregistros){
        $col=chr($i+$j);

        $objValidation = $objPHPExcel->getActiveSheet()->getCell($col.'7')->getDataValidation();
        $objValidation->setType( PHPExcel_Cell_DataValidation::TYPE_DATE );
        $objValidation->setErrorStyle( PHPExcel_Cell_DataValidation::STYLE_STOP );
        $objValidation->setAllowBlank(true);
        $objValidation->setShowInputMessage(false);
        $objValidation->setShowErrorMessage(true);
        $objValidation->setErrorTitle('Error de Digitación');
        $objValidation->setError('Sólo se permiten fechas entre '.$fec_ini1.' y '.$fec_fin1);
        $objValidation->setPromptTitle('Datos Permitidos');
        $objValidation->setPrompt('Sólo se permiten fechas entre '.$fec_ini1.' y '.$fec_fin1);
        $objValidation->setFormula1($fec_ini);
        $objValidation->setFormula2($fec_fin);

        $registro1 = $obj_bd1->bd_extraer();
        $id_not=$registro1["id"];
        $mat_id_not[]=$id_not;
        $mat_por[]=$registro1["por"];
        $des=$registro1["des"];
        $fec_act=$registro1["fec_act"];
        if($fec_act=="0000-00-00"){
            $fecha="";
            $com_fec="Pendiente:";
            $objPHPExcel->getActiveSheet()->getStyle($col.'7')->getProtection()->setLocked( PHPExcel_Style_Protection::PROTECTION_UNPROTECTED );
        }else{
            $t_year=date("Y",strtotime($registro1["fec_act"]));
            $t_month=date("m",strtotime($registro1["fec_act"]));
            $t_day=date("d",strtotime($registro1["fec_act"]));
            $fecha=PHPExcel_Shared_Date::FormattedPHPToExcel($t_year, $t_month, $t_day);                    
            $com_fec=$fec_act.":";
        }

        $objPHPExcel->getActiveSheet()->setCellValue($col.'6',  $id_not);
        $objPHPExcel->getActiveSheet()->setSharedStyle($estiloSerie, $col.'6');

        $objPHPExcel->getActiveSheet()->setCellValue($col.'7',  $fecha);
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth(12);
        $objPHPExcel->getActiveSheet()->getStyle($col.'7')->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_DATE_XLSX14);
        
        $objPHPExcel->getActiveSheet()->getComment($col.'7')->setAuthor("PorEduCar");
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
    $objPHPExcel->getActiveSheet()->getComment($col.'7')->setAuthor("PorEduCar");
    if($_SESSION['not_por']==""){
        $objCommentRichText = $objPHPExcel->getActiveSheet()->getComment($col.'7')->getText()->createTextRun("Acumulado");
        $objCommentRichText->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getComment($col.'7')->getText()->createTextRun("\r\n");
        $objPHPExcel->getActiveSheet()->getComment($col.'7')->getText()->createTextRun("Sumatoria de Valoración * Porcentaje");
    }else{
        $objCommentRichText = $objPHPExcel->getActiveSheet()->getComment($col.'7')->getText()->createTextRun("Definitiva");
        $objCommentRichText->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getComment($col.'7')->getText()->createTextRun("\r\n");
        $objPHPExcel->getActiveSheet()->getComment($col.'7')->getText()->createTextRun("Sumatoria de Valoración dividido entre el número de notas");        
    }
    $can_col=$j-1;
}

$objPHPExcel->getActiveSheet()->getStyle('A1:'.$col.'1')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->mergeCells('A1:'.$col.'1');
$objPHPExcel->getActiveSheet()->mergeCells('A2:'.$col.'2');
$objPHPExcel->getActiveSheet()->getStyle('A7:'.$col.'7')->applyFromArray($estiloTituloColumnas);
$objPHPExcel->getActiveSheet()->getStyle('D3:G5')->applyFromArray($estiloNoCambio);
$objPHPExcel->getActiveSheet()->setSharedStyle($estiloSerie, "A2");
$objPHPExcel->getActiveSheet()->setSharedStyle($estiloSerie, "C4");

$obj_bd = new data();
if($per>=$per_act){
    $consulta="SELECT m10t.cod_est, m10t.ape_est, m10t.nom_est, m10t.gru FROM (m10t INNER JOIN m52t_".$per." ON m10t.cod_est=m52t_".$per.".cod_est) WHERE (m52t_".$per.".cod_gru_foc='".$cod_gru_foc."') and (m10t.can='') and (m10t.mat='1') order by m10t.ape_est, m10t.nom_est";
}else{
    $consulta="SELECT m10t.cod_est, m10t.ape_est, m10t.nom_est, m10t.gru FROM (m10t INNER JOIN m52t_".$per." ON m10t.cod_est=m52t_".$per.".cod_est) WHERE (m52t_".$per.".cod_gru_foc='".$cod_gru_foc."') and (m10t.mat='1') order by m10t.ape_est, m10t.nom_est";           
}
$obj_bd1 = new data ();
$obj_bd->bd_consultar($consulta,"no");
if ($obj_bd->numregistros > 0)
{
    $j=1;
    while ($j<=($obj_bd->numregistros))
    {
        $registro = $obj_bd->bd_extraer();
        $campo[0]=$j;
        $campo[1]=$registro['gru'];
        $campo[2]=$registro['cod_est'];
        $campo[3]=$registro['ape_est'];
        $campo[4]=$registro['nom_est'];

        $fil=$j+7;
        for($i = 0; $i <= 4; $i++){
            $col=chr((65+$i));
            $objPHPExcel->getActiveSheet()->setCellValue($col.$fil, $campo[$i]);
        }
        if($_SESSION['tru_not']==''){
            $formula="=ROUND(";
        }else{
            $formula="=TRUNC(";
        }
        $ult_col="";
        for($m=0;$m<count($mat_id_not);$m++){
            $col=chr((70+$m));

            $objValidation = $objPHPExcel->getActiveSheet()->getCell($col.$fil)->getDataValidation();
            $objValidation->setType( PHPExcel_Cell_DataValidation::TYPE_DECIMAL );
            $objValidation->setErrorStyle( PHPExcel_Cell_DataValidation::STYLE_STOP );
            $objValidation->setAllowBlank(true);
            $objValidation->setShowInputMessage(false);
            $objValidation->setShowErrorMessage(true);
            $objValidation->setErrorTitle('Error de Digitación');
            $objValidation->setError('Sólo se permiten números entre 1 y '.$_SESSION['des_sup'].'. También Verifique el símbolo decimal');
            $objValidation->setPromptTitle('Datos Permitidos');
            $objValidation->setPrompt('Sólo se permiten números entre 1 y '.$_SESSION['des_sup']);
            $objValidation->setFormula1(1);
            $objValidation->setFormula2($_SESSION['des_sup']);

            $id_nota=$mat_id_not[$m];
            if($registro['gru']!=$var_cp[0]){
                $obj_bd1->bd_consultar("SELECT id FROM v05t WHERE (id_not_rel='{$mat_id_not[$m]}') and (gru='{$registro['gru']}')","no");
                if ($obj_bd1->numregistros > 0){
                    $r1 = $obj_bd1->bd_extraer();
                    $id_nota=$r1['id'].";";
                }
            }

            $obj_bd1->bd_consultar("SELECT val_not FROM v10t_".$per." WHERE (cod_est='{$campo[2]}') and (id_not='$id_nota')","no");
            if ($obj_bd1->numregistros > 0){
                $registro1 = $obj_bd1->bd_extraer();
                $objPHPExcel->getActiveSheet()->setCellValue($col.$fil, $registro1['val_not']);
            }else{
                $objPHPExcel->getActiveSheet()->getStyle($col.$fil)->getProtection()->setLocked( PHPExcel_Style_Protection::PROTECTION_UNPROTECTED );
            }
            if($_SESSION['not_por']==""){
                $formula.="(".$col.$fil."*".$mat_por[$m]."/100)+";
            }else{
                $ult_col=$col;
            }
        }
        if($_SESSION['not_por']==""){
            $formula=substr($formula,0,strlen($formula)-1);
        }else{
            if($_SESSION['tru_not']==''){
                $formula="=ROUND(AVERAGE(".chr(70).$fil.":".$ult_col.$fil.")";
            }else{
                $formula="=TRUNC(AVERAGE(".chr(70).$fil.":".$ult_col.$fil.")";
            }
        }
        $formula.=",1)";
        $colu=chr((70+$m));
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
        
//$objPHPExcel->getActiveSheet()->getStyle('A8:'.$col.'100')->getProtection()->setLocked( PHPExcel_Style_Protection::PROTECTION_UNPROTECTED );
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
$objPHPExcel->getActiveSheet()->setTitle($asignatura);
$objPHPExcel->getActiveSheet()->freezePaneByColumnAndRow(0,8); 


$objPHPExcel->setActiveSheetIndex(0);
$carpeta = '../../downloads/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../downloads/valoraciones/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../downloads/valoraciones/'.$ced.'/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$nombre_archivo=$carpeta."valoracion_".$ced."_".$per."_".$asignatura."_".$obj_bd->ano_act.".xlsx";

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