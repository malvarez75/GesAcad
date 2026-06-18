<?php
@session_start();
require('../../class_'.$_SESSION['ie'].'/sources.php');
require ("../../class/data.php");
require ("../../class/functions.php");

$obj_sou= new sources();
$obj_fun= new functions();

$var_cp=explode(";",$_REQUEST['cp']);
$ano=$_SESSION['ano_lec'];
$ced =$_SESSION['ced_pro'];

$response =  array(
        'op' => $per,
        'file' => ""
    ); 

$obj_bd = new data ();
$obj_bd1 = new data ();
$obj_bd1->bd_base_gen();

$obj_bd5 = new data ();
$obj_bd5->bd_consultar("SELECT m03t.niv, cod_asi from (v01t INNER JOIN m03t ON v01t.gru=m03t.gru) where (v01t.ced_pro='$ced') and (est='1') group by m03t.niv, cod_asi order by m03t.niv");
if ($obj_bd5->numregistros>0)
{
    require_once "../excel/Classes/PHPExcel.php";
    $objPHPExcel = new PHPExcel();

    //Informacion del excel
    $objPHPExcel->getProperties()
        ->setCreator($obj_sou->dominio)
        ->setLastModifiedBy($obj_sou->dominio)
        ->setTitle("Indicadores de Desempeño")
        ->setSubject("Indicadores")
        ->setDescription("Documento generado con PHPExcel")
        ->setKeywords("indicadores de desempeño  asignatura  grupo")
        ->setCategory("indicadores");

    $k=0;
    while($k<$obj_bd5->numregistros){
        $registro5 = $obj_bd5->bd_extraer();
        $asi = $registro5['cod_asi'];
        $niv = $registro5['niv'];

        $obj_bd1->bd_consultar("Select * from m27t where (val='$niv')");
        if ($obj_bd1->numregistros > 0)
        {
            $registro1 = $obj_bd1->bd_extraer();
            $nom_niv = $registro1['des'];
            $let_niv = $registro1['niv'];
        }

        $obj_bd->bd_consultar("SELECT * from m05t where (cod='$asi')");
        if ($obj_bd->numregistros>0){
          $registro = $obj_bd->bd_extraer();
          $cod_are = $registro['cod_are'];
          $nom_asi = $registro['des'];
        }

        $tituloReporte = "INDICADORES DE DESEMPEÑO ".$ano;
        $serie=$obj_fun->encrypt("indicadores");
        $titulosColumnas = array('INDICADOR DE DESEMPEÑO', 'Periodo 1', 'Periodo 2', 'Periodo 3', 'Periodo 4', 'Sin Valoraciones', 'Solo Inclusión');
        $anchoColumnas = array('100', '15', '15', '15', '15', '15', '15');

        if($k>0){
             $objPHPExcel->createSheet();
        }
        $objPHPExcel->setActiveSheetIndex($k);

        $objPHPExcel->getActiveSheet()
            ->mergeCells('A1:C1');

        $objPHPExcel->getActiveSheet()
            ->setCellValue('A1', $tituloReporte)
            ->setCellValue('A2', $serie)
            ->setCellValue('C2', $ano)
            ->setCellValue('A3', 'Nivel')
            ->setCellValue('B3', $nom_niv)
            ->setCellValue('C3', $niv)
            ->setCellValue('A4', 'Asignatura')
            ->setCellValue('B4', $nom_asi)
            ->setCellValue('C4', $asi)
            ->setCellValue('A6', "Digite un 1 o una X en los períodos en que desea tener disponible el Indicador de Desempeño.");

        $objPHPExcel->getActiveSheet()->mergeCells('A6:G6');

        $j=0;
        for($i = 65; $i <= 71; $i++){
          $Col=chr($i);
          $objPHPExcel->getActiveSheet()->setCellValue($Col.'7',  $titulosColumnas[$j]);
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
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_RIGHT,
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
        

        $objPHPExcel->getActiveSheet()->getStyle('A1:G1')->applyFromArray($estiloTituloReporte);
        $objPHPExcel->getActiveSheet()->getStyle('A7:G7')->applyFromArray($estiloTituloColumnas);
        $objPHPExcel->getActiveSheet()->getStyle('A6:G6')->applyFromArray($estiloNoCambio);
        $objPHPExcel->getActiveSheet()->getStyle('A2:A2')->applyFromArray($estiloSerie);
        $objPHPExcel->getActiveSheet()->getStyle('C2:C4')->applyFromArray($estiloSerie);
        $objPHPExcel->getActiveSheet()->getStyle('H8:H100')->applyFromArray($estiloSerie);
       
        $j=0;
        $ult_cod=0;
        $obj_bd->bd_consultar("SELECT * from v38t where (niv='$niv') and (cod_asi='$asi') order by id");
        if ($obj_bd->numregistros>0)
        {
            while ($j<($obj_bd->numregistros))
            {
                $registro = $obj_bd->bd_extraer();
                
                $campo[0]=$registro['ind_des'];
                $campo[1]=$registro['p1'];
                $campo[2]=$registro['p2'];
                $campo[3]=$registro['p3'];
                $campo[4]=$registro['p4'];
                $campo[5]=$registro['sin_val'];
                $campo[6]=$registro['inc'];
                $campo[7]=$registro['cod'];
                

                $mat_cod=explode("_", $registro['cod']);
                $ult_cod=$mat_cod[2];

                $fil=$j+8;
                for($i = 0; $i <= count($campo); $i++){
                    $col=chr((65+$i));
                    $objPHPExcel->getActiveSheet()->setCellValue($col.$fil, $campo[$i]);
                }

                $j++;
                $ult_cod++;
            }
        }
        while ($j<100){
            $campo[0]="";
            $campo[1]="";
            $campo[2]="";
            $campo[3]="";
            $campo[4]="";
            $campo[5]="";
            $campo[6]="";
            $campo[7]=$niv."_".$asi."_".$ult_cod;

            $fil=$j+8;
            for($i = 0; $i <= count($campo); $i++){
                $col=chr((65+$i));
                $objPHPExcel->getActiveSheet()->setCellValue($col.$fil, $campo[$i]);
            }
            $j++;
            $ult_cod++;
        }
        
        $objPHPExcel->getSecurity()->setLockWindows(true);
        $objPHPExcel->getSecurity()->setLockStructure(true);
        $objPHPExcel->getSecurity()->setWorkbookPassword("indicadores");
        $objPHPExcel->getActiveSheet()->getProtection()->setPassword('indicadores');
        $objPHPExcel->getActiveSheet()->getProtection()->setSheet(true);
        $objPHPExcel->getActiveSheet()->getProtection()->setSort(true);
        $objPHPExcel->getActiveSheet()->getProtection()->setInsertColumns(true);
        $objPHPExcel->getActiveSheet()->getProtection()->setFormatCells(true);        
        $objPHPExcel->getActiveSheet()->getStyle('A8:G100')->getProtection()->setLocked( PHPExcel_Style_Protection::PROTECTION_UNPROTECTED );
        $objPHPExcel->getActiveSheet()->getStyle('A8:G100')->getAlignment()->setWrapText(true);

        $nom_asi=$obj_fun->quitar_tildes($nom_asi);
        $tit_asi=explode(" ",$nom_asi);
        $asignatura="";
        for($h=0;$h<count($tit_asi);$h++){
            if(strlen($tit_asi[$h])>4){
                $tit_asi[$h]=substr($tit_asi[$h], 0,4);
            }
            $asignatura.=$tit_asi[$h]."_";
        }
        $asignatura=substr($asignatura,0,26);
        $objPHPExcel->getActiveSheet()->setTitle($asignatura.$let_niv);
        $objPHPExcel->getActiveSheet()->freezePaneByColumnAndRow(0,8); 

        $k++;
    }
    $objPHPExcel->setActiveSheetIndex(0);
    $carpeta = '../../downloads/';
    if (!file_exists($carpeta)) {
      mkdir($carpeta);
    }
    $carpeta = '../../downloads/indicadores/';
    if (!file_exists($carpeta)) {
      mkdir($carpeta);
    }
    $carpeta = '../../downloads/indicadores/'.$ced.'/';
    if (!file_exists($carpeta)) {
      mkdir($carpeta);
    }
    $nombre_archivo=$carpeta."indicadores_".$ced."_".$obj_bd5->ano_act.".xlsx";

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