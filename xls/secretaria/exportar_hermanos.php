<?php

function buscar_matriz($matriz,$elemento){
    $encontrado=false;
    $p=0;
    while(($p<count($matriz)) and ($encontrado==false)){
        if($matriz[$p]==$elemento){
            $encontrado=true;
        }else{
            $p++;
        }
    }
    if($encontrado==false){
        $p=-1;
    }
    return $p;
}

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
    ->setTitle("Listado de Familias ".$ano)
    ->setSubject("Familias")
    ->setDescription("Documento generado con PHPExcel")
    ->setKeywords("familias")
    ->setCategory("familias");

date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());

$tituloReporte = "LISTADO DE HERMANOS ";
$serie=$obj_fun->encrypt("hermanos");
$titulosColumnas = array('N°', 'FAMILIA', 'CODIGO', 'NOMBRE', 'GRUPO');
$anchoColumnas = array('5', '50', '10', '50', '10');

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
    ->mergeCells('A1:F1');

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

$objPHPExcel->getActiveSheet()->getStyle('A1:E1')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->getStyle('A6:E6')->applyFromArray($estiloTituloColumnas);
$objPHPExcel->getActiveSheet()->setSharedStyle($estiloSerie, "A2");
/*$objPHPExcel->getActiveSheet()->setSharedStyle($estiloInformacion, "A8:C100"); */       


$mat_fam=array();
    
$obj_bd = new data ();
$obj_bd->bd_consultar("SELECT cod_est from m10t where (mat='1') and (can='') order by ape_est");
if ($obj_bd->numregistros>0)
{
    $i=1;
    while ($i<=($obj_bd->numregistros))
    {
        $registro = $obj_bd->bd_extraer();
        $cod_est=$registro['cod_est'];

        if(empty($mat_fam)){
            $mat_fam[]=$cod_est;
        }else{
            $pos=buscar_matriz($mat_fam,$cod_est);
            if($pos==-1){
                $obj_bd1 = new data ();
                $obj_bd1->bd_consultar("SELECT * from m17t where cod_est='$cod_est'");
                if ($obj_bd1->numregistros>0)
                {
                    $j=1;
                    $esta=false;
                    while (($j<=($obj_bd1->numregistros)) and ($esta==false))
                    {
                        $registro1 = $obj_bd1->bd_extraer();
                        $cod_her=$registro1['cod_her'];

                        $pos=buscar_matriz($mat_fam,$cod_her);
                        if($pos==-1){
                            $j++;
                        }else{
                            $esta=true;
                        }
                    }
                    if($esta==false){
                        $mat_fam[]=$cod_est;
                    }
                }else{
                    $mat_fam[]=$cod_est;
                }
            }
        }
        $i++;
    }
}

$j=1;
$f=1;
for($k=0;$k<count($mat_fam);$k++){
    $cod_est=$mat_fam[$k];
    $imp_her=false;
    $obj_bd1 = new data ();
    $obj_bd1->bd_consultar("SELECT * from m17t where cod_est='$cod_est'");
    if ($obj_bd1->numregistros>0)
    {
        $obj_bd = new data ();
        $obj_bd->bd_consultar("SELECT * from m10t where (cod_est='$cod_est')");
        if ($obj_bd->numregistros>0)
        {
            $registro = $obj_bd->bd_extraer();
            $cod = $registro['cod_est'];
            $nom_est = $registro['nom_est'];
            $ape_est = trim($registro['ape_est']);
            $gru = $registro['gru'];
        
            $l=1;
            while ($l<=($obj_bd1->numregistros))
            {
                $registro1 = $obj_bd1->bd_extraer();
                $cod_her=$registro1['cod_her'];
                
                $obj_bd2 = new data ();
                $obj_bd2->bd_consultar("SELECT * from m10t where (cod_est='$cod_her') and (mat='1') and (can='')");
                if ($obj_bd2->numregistros>0)
                {
                    if($imp_her===false){
                        $campo[0]=$f;
                        $campo[1]=$ape_est;
                        $campo[2]=$cod;
                        $campo[3]=$nom_est;
                        $campo[4]=$gru;

                        $fil=$j+6;
                        for($i = 0; $i <= count($campo); $i++){
                            $col=chr((65+$i));
                            $objPHPExcel->getActiveSheet()->setCellValue($col.$fil, $campo[$i]);
                        }
                        $j++;
                        $f++;
                        $imp_her=true;
                    }
                    $registro2 = $obj_bd2->bd_extraer();
                    $cod = $registro2['cod_est'];
                    $nom_est2 = $registro2['nom_est'];
                    $ape_est2 = trim($registro2['ape_est']);
                    $gru = $registro2['gru'];

                    $campo[0]='';
                    $campo[1]='';
                    $campo[2]=$cod;
                    if($ape_est==$ape_est2){
                        $campo[3]=$nom_est2;
                    }else{
                        $campo[3]=$nom_est2.' '.$ape_est2;
                    }
                    $campo[4]=$gru;

                    $fil=$j+6;
                    for($i = 0; $i <= count($campo); $i++){
                        $col=chr((65+$i));
                        $objPHPExcel->getActiveSheet()->setCellValue($col.$fil, $campo[$i]);
                    }
                    $j++;
                }
                $l++;
            }
        }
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
$objPHPExcel->getActiveSheet()->getStyle('A7:E1000')->getAlignment()->setWrapText(true);

$objPHPExcel->getActiveSheet()->setTitle("Familias ".$ano);
$objPHPExcel->getActiveSheet()->freezePaneByColumnAndRow(0,7); 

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
$nombre_archivo=$carpeta."Hermanos_".$ano.".xlsx";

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