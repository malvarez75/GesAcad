<?php
@session_start();
require('../../class_'.$_SESSION['ie'].'/sources.php');
require ("../../class/data.php");
require ("../../class/functions.php");

$obj_sou= new sources();
$obj_fun= new functions();
$var_cp=explode(";",$_REQUEST['cp']);

@session_start();
$ano=$_SESSION['ano_lec'];
$ced =$_SESSION['ced_pro'];

require_once "../excel/Classes/PHPExcel.php";
$objPHPExcel = new PHPExcel();

//Informacion del excel
$objPHPExcel->getProperties()
    ->setCreator($obj_sou->dominio)
    ->setLastModifiedBy($obj_sou->dominio)
    ->setTitle("Listado de estudiantes por edad")
    ->setSubject("Edades")
    ->setDescription("Documento generado con PHPExcel")
    ->setKeywords("estudiantes por edad")
    ->setCategory("edades");

date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());

$var_cp=explode(";",$_REQUEST['cp']);
$edad=$var_cp[0];
if($edad!=0){
    $tituloReporte="INFORME DE ESTUDIANTES EDAD ".$edad." AÑOS";
}else{
    $tituloReporte="INFORME DE ESTUDIANTES CON EDAD";    
}
$serie=$obj_fun->encrypt("edades");

$titulosColumnas = array('GRADO', 'CODIGO', 'APELLIDOS', 'NOMBRES', 'TIPO DOC.', 'NUMERO DOC.', 'FECHA NACIMIENTO', 'EDAD','SEXO', 'DIRECCIÓN', 'TELÉFONO','CELULAR','CORREO ELECTRÓNICO');
$anchoColumnas = array('5', '10', '20', '20', '20', '20', '20', '20','20','20','20','20','20');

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
$objPHPExcel->getActiveSheet()
    ->mergeCells('A1:K1');

$objPHPExcel->getActiveSheet()
    ->setCellValue('A1', $tituloReporte)
    ->setCellValue('A2', $serie)
    ->setCellValue('A3', 'Año')
    ->setCellValue('B3', $ano)
    ->setCellValue('A5', 'Fecha Informe')
    ->setCellValue('B5', $fec);

$j=0;
for($i = 65; $i <= (64 + count($titulosColumnas)); $i++){
  $Col=chr($i);
  $objPHPExcel->getActiveSheet()->setCellValue($Col.'6',  $titulosColumnas[$j]);
  $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setWidth($anchoColumnas[$j]);
  $j++;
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

$objPHPExcel->getActiveSheet()->getStyle('A1:M1')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->getStyle('A6:M6')->applyFromArray($estiloTituloColumnas);
$objPHPExcel->getActiveSheet()->setSharedStyle($estiloSerie, "A2");
/*$objPHPExcel->getActiveSheet()->setSharedStyle($estiloInformacion, "A8:C100"); */       

$obj_bd1 = new data ();
$obj_bd1->bd_base_gen();
$obj_bd = new data ();
if($edad!=0){
    $obj_bd->bd_consultar("SELECT cod_est, ape_est, nom_est, gru, niv, fec_nac, num_doc, tip_doc, dir, tel, cel_est, cor_est, MONTH(fec_nac), MONTH(CURDATE()), YEAR(CURDATE())-YEAR(fec_nac) + IF(DATE_FORMAT(CURDATE(),'%m-%d') > DATE_FORMAT(fec_nac,'%m-%d'), 0 , -1 )  AS EDAD_ACTUAL, gen FROM m10t WHERE (mat='1') and ((YEAR(CURDATE())-YEAR(fec_nac) + IF(DATE_FORMAT(CURDATE(),'%m-%d') > DATE_FORMAT(fec_nac,'%m-%d'), 0 , -1 ))=".$edad.") ORDER BY CAST(niv AS SIGNED), gru, ape_est, nom_est");
}else{
    $obj_bd->bd_consultar("SELECT cod_est, ape_est, nom_est, gru, niv, fec_nac, num_doc, tip_doc, dir, tel, cel_est, cor_est, MONTH(fec_nac), MONTH(CURDATE()), YEAR(CURDATE())-YEAR(fec_nac) + IF(DATE_FORMAT(CURDATE(),'%m-%d') > DATE_FORMAT(fec_nac,'%m-%d'), 0 , -1 )  AS EDAD_ACTUAL, gen FROM m10t WHERE (mat='1') ORDER BY CAST(niv AS SIGNED), gru, ape_est, nom_est");    
}
if ($obj_bd->numregistros>0)
{
    $j=1;
    while ($j<=($obj_bd->numregistros))
    {
        $registro = $obj_bd->bd_extraer();
        $cod_est=$registro[0];
        $ape_est=($registro[1]); 
        $nom_est=($registro[2]); 
        $gru=$registro[3];
        $niv=$registro[4];
        $fec_nac=$registro[5];
        $num_doc=$registro[6];
        $tip_doc=$registro[7];
        $dir=$registro[8];
        $tel=$registro[9];
        $cel=$registro[10];
        $cor=$registro[11];
        $edad2=$registro[14];
        $gen=$registro[15];
        
        $obj_bd1->bd_consultar("SELECT des from m25t where cod='$tip_doc'");
        if ($obj_bd1->numregistros>0)
        {
            $registro1 = $obj_bd1->bd_extraer();
            $tip_doc=substr(($registro1[0]),0,3);
        }

        $campo[0]=$gru;
        $campo[1]=$cod_est;
        $campo[2]=$ape_est;
        $campo[3]=$nom_est;
        $campo[4]=$tip_doc; 
        $campo[5]=$num_doc;
        $campo[6]=$fec_nac;
        $campo[7]=$edad2;
        $campo[8]=$gen;
        $campo[9]=$dir;
        $campo[10]=$tel;
        $campo[11]=$cel;
        $campo[12]=$cor;

        $fil=$j+6;
        for($i = 0; $i <= count($campo); $i++){
            $col=chr((65+$i));
            $objPHPExcel->getActiveSheet()->setCellValue($col.$fil, $campo[$i]);
        }
        $j++;
    }
}
$objPHPExcel->getSecurity()->setLockWindows(true);
$objPHPExcel->getSecurity()->setLockStructure(true);
$objPHPExcel->getSecurity()->setWorkbookPassword("lista");
$objPHPExcel->getActiveSheet()->getProtection()->setPassword('lista');
$objPHPExcel->getActiveSheet()->getProtection()->setSheet(true);
$objPHPExcel->getActiveSheet()->getProtection()->setSort(true);
$objPHPExcel->getActiveSheet()->getProtection()->setInsertColumns(true);
$objPHPExcel->getActiveSheet()->getProtection()->setFormatCells(true);        
$objPHPExcel->getActiveSheet()->getStyle('A7:M2000')->getAlignment()->setWrapText(true);

$objPHPExcel->getActiveSheet()->setTitle("Estudiantes ".$ano);
$objPHPExcel->getActiveSheet()->freezePaneByColumnAndRow(0,7); 

$objPHPExcel->setActiveSheetIndex(0);
if($edad!=0){
    $nombre_archivo="Listado_".$edad."_años_".$ano.".xlsx";
}else{
    $nombre_archivo="Listado_Edades_".$ano.".xlsx";    
}
header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
header("Content-Disposition: attachment;filename=$nombre_archivo");
header("Cache-Control: max-age=0");

$objWriter=PHPExcel_IOFactory::createWriter($objPHPExcel,"Excel2007");
$objWriter->save('php://output');        

?>