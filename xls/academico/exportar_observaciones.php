<?php

@session_start();
require('../../class_'.$_SESSION['ie'].'/sources.php');
require ("../../class/data.php");
require ("../../class/functions.php");

$obj_sou= new sources();
$obj_fun= new functions();
$var_cp=explode(";",$_REQUEST['cp']);

$per=$var_cp[0];
$gru=$var_cp[1];
$asi=$var_cp[2];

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
    ->setTitle("Planilla de Observaciones")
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
  $agr_niv=$registro['agr_niv'];
}

$tituloReporte = "OBSERVACIONES ACADÉMICAS DE FINAL DE PERÍODO";
$serie=$obj_fun->encrypt("observacion");
$titulosColumnas = array('N°','CODIGO', 'APELLIDOS', 'NOMBRES','OBSERVACIÓN');
$anchoColumnas = array('15', '15', '30', '30', '70');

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
    ->setCellValue('C4', $asi)
    ->setCellValue('D3', "Si va a copiar y pegar observaciones, procure utilizar")
    ->setCellValue('D4', "el recurso de pegar sólo valores, de esta manera evita")
    ->setCellValue('D5', "pegar saltos de línea o códigos ocultos.");

$objPHPExcel->getActiveSheet()->mergeCells('D3:G3');
$objPHPExcel->getActiveSheet()->mergeCells('D4:G4');
$objPHPExcel->getActiveSheet()->mergeCells('D5:G5');

$j=0;
for($i = 65; $i <= 69; $i++){
  $col=chr($i);
  $objPHPExcel->getActiveSheet()->setCellValue($col.'7',  $titulosColumnas[$j]);
  $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth($anchoColumnas[$j]);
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


$objPHPExcel->getActiveSheet()->getStyle('A1:E1')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->mergeCells('A1:E1');
$objPHPExcel->getActiveSheet()->mergeCells('A2:E2');
$objPHPExcel->getActiveSheet()->getStyle('A7:E7')->applyFromArray($estiloTituloColumnas);
$objPHPExcel->getActiveSheet()->getStyle('D3:G5')->applyFromArray($estiloNoCambio);
$objPHPExcel->getActiveSheet()->setSharedStyle($estiloSerie, "A2");
$objPHPExcel->getActiveSheet()->setSharedStyle($estiloSerie, "C4");

$obj_bd = new data();
$obj_bd1 = new data ();
$obj_bd4 = new data ();

$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (gru='$gru') and (mat='1') and (can='') order by ape_est, nom_est");
if ($obj_bd->numregistros > 0)
{
    $mej_not=0;
    
    $obj_bd4->bd_consultar("Select val_not from v16t_".$per." where (cod_asi='$asi') and (gru='$gru') group by val_not");
    if($obj_bd4->numregistros>0){
        $i_not=0;
        while($i_not<$obj_bd4->numregistros){
            $registro4 = $obj_bd4->bd_extraer();
            $val_not=$obj_fun->decrypt($registro4[0]);
            if($val_not>$mej_not){
                $mej_not=$val_not;
            }
            $i_not++;
        }
    }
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
        $col=chr((65+$i));
        $objPHPExcel->getActiveSheet()->getStyle($col.$fil)->getProtection()->setLocked( PHPExcel_Style_Protection::PROTECTION_UNPROTECTED );
        $obj_bd1->bd_consultar("SELECT val_not FROM v16t_".$per." WHERE (cod_est='{$obj_fun->encrypt($campo[1])}') and (cod_asi='$asi')");
        if ($obj_bd1->numregistros > 0){
            $registro1 = $obj_bd1->bd_extraer();
            $val_not=$obj_fun->decrypt($registro1['val_not']);

            $objPHPExcel->getActiveSheet()->getComment($col.$fil)->setAuthor("PorEducar");
            $objCommentRichText = $objPHPExcel->getActiveSheet()->getComment($col.$fil)->getText()->createTextRun("Definitiva :".$val_not);
            $objCommentRichText->getFont()->setBold(true);
            if($val_not<=3.5){
                $objPHPExcel->getActiveSheet()->getComment($col.$fil)->getText()->createTextRun("\r\n");
                $objPHPExcel->getActiveSheet()->getComment($col.$fil)->getText()->createTextRun("Debe digitar una Observación");
                
            }
        }

        $id="0";
        $obs="";
        
        $obj_bd4->bd_consultar("Select id, obs from v14t_".$per." where (cod_est='{$obj_fun->encrypt($campo[1])}') and (cod_asi='$asi')");
        if($obj_bd4->numregistros>0){
            $registro4 = $obj_bd4->bd_extraer();
            $id=$registro4['id'];
            $obs=$registro4['obs'];
        }
        if($asi=="99"){
            if($obs==""){
                $obj_bd4->bd_consultar("SELECT det FROM v08t WHERE (cod_est='".$campo[1]."') and (per='".$per."') ORDER BY id");
                if($obj_bd4->numregistros>0){
                    $m=0;
                    while($m<$obj_bd4->numregistros){
                        $registro4 = $obj_bd4->bd_extraer();
                        $obs.= $registro4["det"];
                        if(substr(trim($registro4["det"]),strlen(trim($registro4["det"]))-1,1)!="."){
                            $obs.= ". ";
                        }else{
                            $obs.= " ";
                        }
                        $m++;
                    }
                }
                
                $obj_bd4->bd_consultar("SELECT det FROM v09t WHERE (gru='".$gru."') and (per='".$per."') ORDER BY id");
                if($obj_bd4->numregistros>0){
                    $m=0;
                    while($m<$obj_bd4->numregistros){
                        $registro4 = $obj_bd4->bd_extraer();
                        $obs.= $registro4["det"];
                        if(substr(trim($registro4["det"]),strlen(trim($registro4["det"]))-1,1)!="."){
                            $obs.= ". ";
                        }else{
                            $obs.= " ";
                        }
                        $m++;
                    }
                }
            }
        }
        /*****************************************************/
        if($agr_niv!="1"){
            if($obs==""){
                if($mej_not!=0){
                    if($mej_not==$val_not){
                        $obs=$obj_bd4->fra_mej_not;
                    }
                }
            }
        }
        $obs=trim($obs);
        $objPHPExcel->getActiveSheet()->setCellValue($col.$fil, $obs);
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
$objPHPExcel->getActiveSheet()->setTitle($asignatura.$gru);
$objPHPExcel->getActiveSheet()->freezePaneByColumnAndRow(0,8); 


$objPHPExcel->setActiveSheetIndex(0);
$carpeta = '../../downloads/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../downloads/observaciones/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../downloads/observaciones/'.$ced.'/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$nombre_archivo=$carpeta."Observaciones_".$ced."_".$per."_".$asignatura.$gru."_".$obj_bd->ano_act.".xlsx";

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