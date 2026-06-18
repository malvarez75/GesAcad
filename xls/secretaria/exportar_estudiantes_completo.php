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
    ->setTitle("Información de Estudiantes")
    ->setSubject("informe")
    ->setDescription("Documento generado con PHPExcel")
    ->setKeywords("campos")
    ->setCategory("campos");

date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());

$tituloReporte = "INFORMACIÓN ESTUDIANTES - COMPLETA";
$serie="";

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
    ->setCellValue('C3', 'Año')
    ->setCellValue('D3', $ano)
    ->setCellValue('C5', 'Fecha Informe')
    ->setCellValue('D5', $fec);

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
$estiloTituloColumnas2 = array(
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
            'rgb' => '1B9AA5')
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
$estiloTituloColumnas3 = array(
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
            'rgb' => 'C40F45')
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
$estiloTituloColumnas4 = array(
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
            'rgb' => '359D74')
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
$estiloTituloColumnas5 = array(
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
            'rgb' => '89853D')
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
$estiloTituloColumnas6 = array(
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
            'rgb' => 'A402A8')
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
$estiloSerie->applyFromArray(array(
    'font' => array(
        'name'  => 'Arial',
        'color' => array(
                'rgb' => 'FFFFFF'
            )
        )
    )
);
$objPHPExcel->getActiveSheet()->getStyle('A1:K1')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->setSharedStyle($estiloSerie, "A2"); 

$fil=7;

$titulosColumnas = array();

$titulosColumnas[]='GRADO';
$titulosColumnas[]='CODIGO';
$titulosColumnas[]='APELLIDOS';
$titulosColumnas[]='NOMBRES';
$titulosColumnas[]='TIPO DOCUMENTO';
$titulosColumnas[]='NUMERO DOCUMENTO';
$titulosColumnas[]='PAIS EXPEDICION';
$titulosColumnas[]='DEPTO EXPEDICION';
$titulosColumnas[]='CIUDAD EXPEDICION';
$titulosColumnas[]='SEXO';
$titulosColumnas[]='FECHA DE NACIMIENTO';
$titulosColumnas[]='PAIS NACIMIENTO';
$titulosColumnas[]='DEPTO NACIMIENTO';
$titulosColumnas[]='CIUDAD NACIMIENTO';
$titulosColumnas[]='EDAD';
$titulosColumnas[]='ESTRATO';
$titulosColumnas[]='GRUPO ETNICO';
$titulosColumnas[]='DIRECCION';
$titulosColumnas[]='BARRIO';
$titulosColumnas[]='PAIS RESIDENCIA';
$titulosColumnas[]='DEPTO RESIDENCIA';
$titulosColumnas[]='CIUDAD RESIDENCIA';
$titulosColumnas[]='TIPO DE VIVIENDA';
$titulosColumnas[]='POSESION VIVIENDA';
$titulosColumnas[]='TELEFONO FIJO';
$titulosColumnas[]='CELULAR ESTUDIANTE';
$titulosColumnas[]='EMAIL ESTUDIANTE';
$titulosColumnas[]='COLEGIO DE PROCEDENCIA';
$titulosColumnas[]='PAIS PROCEDENCIA';
$titulosColumnas[]='DEPTO PROCEDENCIA';
$titulosColumnas[]='CIUDAD PROCEDENCIA';
$titulosColumnas[]='OBSERVACION';
$titulosColumnas[]='FECHA DE INGRESO';
$titulosColumnas[]='FECHA DE ADMISION';
$titulosColumnas[]='FECHA DE MATRICULA';
$titulosColumnas[]='OBSERVACION DE RETIRO';

$pri_col="A";

$pr="";
$i = 65;
$ult_col="";
for($j=0; $j < (count($titulosColumnas)); $j++){
  $Col=chr($i);
  $Col=$pr.$Col;
  $ult_col=$Col;
  $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $titulosColumnas[$j]);
  $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
  $i++;
  if($i>90){
    if($pr==''){
        $pr="A";    
    }else{
        $ipr=ord($pr);
        $ipr++;
        $pr=chr($ipr);
    }
    
    $i=65;
  }
}
$objPHPExcel->getActiveSheet()->setCellValue($pri_col.($fil-1),  "DATOS DEL ESTUDIANTE");
$objPHPExcel->getActiveSheet()->mergeCells($pri_col.($fil-1).':'.$ult_col.($fil-1));
$objPHPExcel->getActiveSheet()->getStyle($pri_col.($fil-1).':'.$ult_col.$fil)->applyFromArray($estiloTituloColumnas);

$titulosColumnas[]='REGISTRA PAPA?';
$titulosColumnas[]='TIPO DOCUMENTO PAPA';
$titulosColumnas[]='NUMERO DOCUMENTO PAPA';
$titulosColumnas[]='PAIS EXPEDICION';
$titulosColumnas[]='DEPTO EXPEDICION';
$titulosColumnas[]='CIUDAD EXPEDICION';
$titulosColumnas[]='PRIMER NOMBRE';
$titulosColumnas[]='SEGUNDO NOMBRE';
$titulosColumnas[]='PRIMER APELLIDO';
$titulosColumnas[]='SEGUNDO APELLIDO';
$titulosColumnas[]='FECHA NACIMIENTO';
$titulosColumnas[]='ES ACUDIENTE';
$titulosColumnas[]='VIVE CON EL ESTUDIANTE';
$titulosColumnas[]='PAIS RESIDENCIA';
$titulosColumnas[]='DEPTO RESIDENCIA';
$titulosColumnas[]='CIUDAD RESIDENCIA';
$titulosColumnas[]='DIRECCIÓN';
$titulosColumnas[]='CELULAR';
$titulosColumnas[]='EMAIL';
$titulosColumnas[]='NIVEL ACADEMICO';
$titulosColumnas[]='PROFESION';
$titulosColumnas[]='EMPRESA';
$titulosColumnas[]='CARGO';
$titulosColumnas[]='TELEFONO EMPRESA';

for($j1=$j; $j1 < (count($titulosColumnas)); $j1++){
  $Col=chr($i);
  $Col=$pr.$Col;
  $ult_col=$Col;
  if($j1==$j){
    $pri_col=$ult_col;
  }
  $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $titulosColumnas[$j1]);
  $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
  $i++;
  if($i>90){
    if($pr==''){
        $pr="A";    
    }else{
        $ipr=ord($pr);
        $ipr++;
        $pr=chr($ipr);
    }
    
    $i=65;
  }
}

$objPHPExcel->getActiveSheet()->setCellValue($pri_col.($fil-1),  "DATOS DEL PADRE");
$objPHPExcel->getActiveSheet()->mergeCells($pri_col.($fil-1).':'.$ult_col.($fil-1));
$objPHPExcel->getActiveSheet()->getStyle($pri_col.($fil-1).':'.$ult_col.$fil)->applyFromArray($estiloTituloColumnas2);

$titulosColumnas[]='REGISTRA MAMA?';
$titulosColumnas[]='TIPO DOCUMENTO MAMA';
$titulosColumnas[]='NUMERO DOCUMENTO MAMA';
$titulosColumnas[]='PAIS EXPEDICION';
$titulosColumnas[]='DEPTO EXPEDICION';
$titulosColumnas[]='CIUDAD EXPEDICION';
$titulosColumnas[]='PRIMER NOMBRE';
$titulosColumnas[]='SEGUNDO NOMBRE';
$titulosColumnas[]='PRIMER APELLIDO';
$titulosColumnas[]='SEGUNDO APELLIDO';
$titulosColumnas[]='FECHA NACIMIENTO';
$titulosColumnas[]='ES ACUDIENTE';
$titulosColumnas[]='VIVE CON EL ESTUDIANTE';
$titulosColumnas[]='PAIS RESIDENCIA';
$titulosColumnas[]='DEPTO RESIDENCIA';
$titulosColumnas[]='CIUDAD RESIDENCIA';
$titulosColumnas[]='DIRECCIÓN';
$titulosColumnas[]='CELULAR';
$titulosColumnas[]='EMAIL';
$titulosColumnas[]='NIVEL ACADEMICO';
$titulosColumnas[]='PROFESION';
$titulosColumnas[]='EMPRESA';
$titulosColumnas[]='CARGO';
$titulosColumnas[]='TELEFONO EMPRESA';

for($j2=$j1; $j2 < (count($titulosColumnas)); $j2++){
  $Col=chr($i);
  $Col=$pr.$Col;
  $ult_col=$Col;
  if($j2==$j1){
    $pri_col=$ult_col;
  }
  $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $titulosColumnas[$j2]);
  $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
  $i++;
  if($i>90){
    if($pr==''){
        $pr="A";    
    }else{
        $ipr=ord($pr);
        $ipr++;
        $pr=chr($ipr);
    }
    
    $i=65;
  }
}

$objPHPExcel->getActiveSheet()->setCellValue($pri_col.($fil-1),  "DATOS DE LA MADRE");
$objPHPExcel->getActiveSheet()->mergeCells($pri_col.($fil-1).':'.$ult_col.($fil-1));
$objPHPExcel->getActiveSheet()->getStyle($pri_col.($fil-1).':'.$ult_col.$fil)->applyFromArray($estiloTituloColumnas3);

$titulosColumnas[]='PRIMER NOMBRE';
$titulosColumnas[]='SEGUNDO NOMBRE';
$titulosColumnas[]='PRIMER APELLIDO';
$titulosColumnas[]='SEGUNDO APELLIDO';
$titulosColumnas[]='TIPO DOCUMENTO RESPONSABLE';
$titulosColumnas[]='NUMERO DOCUMENTO RESPONSABLE';
$titulosColumnas[]='DIRECCIÓN';
$titulosColumnas[]='TELEFONO';
$titulosColumnas[]='CELULAR';
$titulosColumnas[]='EMAIL';
$titulosColumnas[]='ACTIVIDAD ECONOMICA PRINCIPAL';

for($j3=$j2; $j3 < (count($titulosColumnas)); $j3++){
  $Col=chr($i);
  $Col=$pr.$Col;
  $ult_col=$Col;
  if($j3==$j2){
    $pri_col=$ult_col;
  }
  $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $titulosColumnas[$j3]);
  $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
  $i++;
  if($i>90){
    if($pr==''){
        $pr="A";    
    }else{
        $ipr=ord($pr);
        $ipr++;
        $pr=chr($ipr);
    }
    
    $i=65;
  }
}

$objPHPExcel->getActiveSheet()->setCellValue($pri_col.($fil-1),  "DATOS DEL RESPONSABLE ECONOMICO");
$objPHPExcel->getActiveSheet()->mergeCells($pri_col.($fil-1).':'.$ult_col.($fil-1));
$objPHPExcel->getActiveSheet()->getStyle($pri_col.($fil-1).':'.$ult_col.$fil)->applyFromArray($estiloTituloColumnas4);

$titulosColumnas[]='DOCUMENTO ACUDIENTE';
$titulosColumnas[]='NOMBRE ACUDIENTE';
$titulosColumnas[]='PARENTESCO';
$titulosColumnas[]='TELEFONO CONTACTO';
$titulosColumnas[]='EMAIL ACUDIENTE';
$titulosColumnas[]='RESTRICCIONES';

for($j4=$j3; $j4 < (count($titulosColumnas)); $j4++){
  $Col=chr($i);
  $Col=$pr.$Col;
  $ult_col=$Col;
  if($j4==$j3){
    $pri_col=$ult_col;
  }
  $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $titulosColumnas[$j4]);
  $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
  $i++;
  if($i>90){
    if($pr==''){
        $pr="A";    
    }else{
        $ipr=ord($pr);
        $ipr++;
        $pr=chr($ipr);
    }
    
    $i=65;
  }
}

$objPHPExcel->getActiveSheet()->setCellValue($pri_col.($fil-1),  "ACUDIENTE ADICIONAL");
$objPHPExcel->getActiveSheet()->mergeCells($pri_col.($fil-1).':'.$ult_col.($fil-1));
$objPHPExcel->getActiveSheet()->getStyle($pri_col.($fil-1).':'.$ult_col.$fil)->applyFromArray($estiloTituloColumnas5);

$obj_bd = new data ();

$obj_bd1 = new data ();
$obj_bd1->bd_base_gen();

$obj_bd2 = new data ();

$titulosColumnas[]='GRUPO SANGUINEO';
$titulosColumnas[]='EPS';
$can_n=1;
$obj_bd1->bd_consultar("SELECT * from m47t order by n","No");
if ($obj_bd1->numregistros>0)
{
    $m=1;
    while ($m<=($obj_bd1->numregistros))
    {
        $registro1 = $obj_bd1->bd_extraer();
        $n = $registro1['n'];
        $des=$registro1['des'];

        $titulosColumnas[]=$des;
        $can_n++;
        $m++;
    }
}

for($j5=$j4; $j5 < (count($titulosColumnas)); $j5++){
  $Col=chr($i);
  $Col=$pr.$Col;
  $ult_col=$Col;
  if($j5==$j4){
    $pri_col=$ult_col;
  }
  $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $titulosColumnas[$j5]);
  $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
  $i++;
  if($i>90){
    if($pr==''){
        $pr="A";    
    }else{
        $ipr=ord($pr);
        $ipr++;
        $pr=chr($ipr);
    }
    
    $i=65;
  }
}

$objPHPExcel->getActiveSheet()->setCellValue($pri_col.($fil-1),  "HISTORIA CLINICA");
$objPHPExcel->getActiveSheet()->mergeCells($pri_col.($fil-1).':'.$ult_col.($fil-1));
$objPHPExcel->getActiveSheet()->getStyle($pri_col.($fil-1).':'.$ult_col.$fil)->applyFromArray($estiloTituloColumnas6);
      
$fil++;

$obj_bd->bd_consultar("SELECT * from m10t WHERE (m10t.mat='1') and (m10t.can='') ORDER BY CAST(m10t.niv AS SIGNED), m10t.gru, m10t.ape_est, m10t.nom_est","No");
if ($obj_bd->numregistros>0)
{
    $j=1;
    while ($j<=($obj_bd->numregistros))
    {
        $registro = $obj_bd->bd_extraer();
        $cod_est = $registro['cod_est'];
        $campo=array();
        
        $campo[]=$registro['gru'];
        $campo[]=$registro['cod_est'];
        $campo[]=$registro['ape_est'];
        $campo[]=$registro['nom_est'];
        $obj_bd1->bd_consultar("SELECT des FROM m25t WHERE (cod='{$registro['tip_doc']}')","No");
        if ($obj_bd1->numregistros>0){
            $registro1 = $obj_bd1->bd_extraer();
            $campo[]=$registro1['des'];
        }else{
            $campo[]=$registro['tip_doc'];
        }
        $campo[]=$registro['num_doc'];
        switch ($registro['col_doc']) {
            case '-1':
                $campo[]='No Aplica';
                $campo[]='No Aplica';
                $campo[]='No Aplica';
                break;
            case '1':
                $campo[]='Colombia';
                if($registro['dep_doc']!=''){
                    $obj_bd1->bd_consultar("SELECT des FROM m23t WHERE (cod='{$registro['dep_doc']}')","No");
                    if ($obj_bd1->numregistros>0){
                        $registro1 = $obj_bd1->bd_extraer();
                        $campo[]=$registro1['des'];
                    }else{
                        $campo[]='';
                    }
                }else{
                    $campo[]='';
                }
                if($registro['ciu_doc']!=''){
                    $obj_bd1->bd_consultar("SELECT des FROM m24t WHERE (cod='{$registro['ciu_doc']}')","No");
                    if ($obj_bd1->numregistros>0){
                        $registro1 = $obj_bd1->bd_extraer();
                        $campo[]=$registro1['des'];
                    }else{
                        $campo[]='';
                    }
                }else{
                    $campo[]='';
                }
                break;
            case '2':
                $campo[]='Otro';
                $campo[]='';
                $campo[]=$registro['otr_doc'];
                break;            
            default:
                $campo[]='';
                $campo[]='';
                $campo[]='';
                break;
        }
        $campo[]=$registro['gen'];
        $campo[]=$registro['fec_nac'];
        switch ($registro['col_nac']) {
            case '-1':
                $campo[]='No Aplica';
                $campo[]='No Aplica';
                $campo[]='No Aplica';
                break;
            case '1':
                $campo[]='Colombia';
                if($registro['dep_nac']!=''){
                    $obj_bd1->bd_consultar("SELECT des FROM m23t WHERE (cod='{$registro['dep_nac']}')","No");
                    if ($obj_bd1->numregistros>0){
                        $registro1 = $obj_bd1->bd_extraer();
                        $campo[]=$registro1['des'];
                    }else{
                        $campo[]='';
                    }
                }else{
                    $campo[]='';
                }
                if($registro['ciu_nac']!=''){
                    $obj_bd1->bd_consultar("SELECT des FROM m24t WHERE (cod='{$registro['ciu_nac']}')","No");
                    if ($obj_bd1->numregistros>0){
                        $registro1 = $obj_bd1->bd_extraer();
                        $campo[]=$registro1['des'];
                    }else{
                        $campo[]='';
                    }
                }else{
                    $campo[]='';
                }
                break;
            case '2':
                $campo[]='Otro';
                $campo[]='';
                $campo[]=$registro['otr_nac'];
                break;            
            default:
                $campo[]='';
                $campo[]='';
                $campo[]='';
                break;
        }
        $campo[]=$obj_fun->tiempo_transcurrido($registro['fec_nac'],$fec);
        $campo[]=$registro['est'];
        switch ($registro['gru_etn']) {
            case '0':
                $campo[]='Ninguno';
                break;
            case '1':
                $campo[]='Indígenas';
                break;
            case '2':
                $campo[]='Rom (gitano)';
                break;
            case '3':
                $campo[]='Negro, mulato, afrocolombiano o afrodescendiente';
                break;
            case '4':
                $campo[]='Raizal del Archipiélago de San Andrés, Providencia y Santa Catalina';
                break;
            case '5':
                $campo[]='Palenquero de San Basilio';
                break;
            default:
                $campo[]='';
                break;
        }
        $campo[]=$registro['dir'];
        $campo[]=$registro['bar'];
        switch ($registro['col_dir']) {
            case '-1':
                $campo[]='No Aplica';
                $campo[]='No Aplica';
                $campo[]='No Aplica';
                break;
            case '1':
                $campo[]='Colombia';
                if($registro['dep_dir']!=''){
                    $obj_bd1->bd_consultar("SELECT des FROM m23t WHERE (cod='{$registro['dep_dir']}')","No");
                    if ($obj_bd1->numregistros>0){
                        $registro1 = $obj_bd1->bd_extraer();
                        $campo[]=$registro1['des'];
                    }else{
                        $campo[]='';
                    }
                }else{
                    $campo[]='';
                }
                if($registro['ciu_dir']!=''){
                    $obj_bd1->bd_consultar("SELECT des FROM m24t WHERE (cod='{$registro['ciu_dir']}')","No");
                    if ($obj_bd1->numregistros>0){
                        $registro1 = $obj_bd1->bd_extraer();
                        $campo[]=$registro1['des'];
                    }else{
                        $campo[]='';
                    }
                }else{
                    $campo[]='';
                }
                break;
            case '2':
                $campo[]='Otro';
                $campo[]='';
                $campo[]=$registro['otr_dir'];
                break;            
            default:
                $campo[]='';
                $campo[]='';
                $campo[]='';
                break;
        }
        switch ($registro['tip_viv']) {
            case '0':
                $campo[]='Apartamento';
                break;
            case '1':
                $campo[]='Casa';
                break;
            default:
                $campo[]='';
                break;
        }
        switch ($registro['tip_viv2']) {
            case '0':
                $campo[]='Arrendado(a)';
                break;
            case '1':
                $campo[]='Propio(a)';
                break;
            default:
                $campo[]='';
                break;
        }
        $campo[]=$registro['tel'];
        $campo[]=$registro['cel_est'];
        $campo[]=$registro['cor_est'];
        $campo[]=$registro['col_ant'];
        switch ($registro['col_col_ant']) {
            case '-1':
                $campo[]='No Aplica';
                $campo[]='No Aplica';
                $campo[]='No Aplica';
                break;
            case '1':
                $campo[]='Colombia';
                if($registro['dep_col_ant']!=''){
                    $obj_bd1->bd_consultar("SELECT des FROM m23t WHERE (cod='{$registro['dep_col_ant']}')","No");
                    if ($obj_bd1->numregistros>0){
                        $registro1 = $obj_bd1->bd_extraer();
                        $campo[]=$registro1['des'];
                    }else{
                        $campo[]='';
                    }
                }else{
                    $campo[]='';
                }
                if($registro['ciu_col_ant']!=''){
                    $obj_bd1->bd_consultar("SELECT des FROM m24t WHERE (cod='{$registro['ciu_col_ant']}')","No");
                    if ($obj_bd1->numregistros>0){
                        $registro1 = $obj_bd1->bd_extraer();
                        $campo[]=$registro1['des'];
                    }else{
                        $campo[]='';
                    }
                }else{
                    $campo[]='';
                }
                break;
            case '2':
                $campo[]='Otro';
                $campo[]='';
                $campo[]=$registro['otr_col_ant'];
                break;            
            default:
                $campo[]='';
                $campo[]='';
                $campo[]='';
                break;
        }
        $campo[]=$registro['obs'];
        if($registro['fec_ing']!='0000-00-00'){$campo[]=$registro['fec_ing'];}else{$campo[]='';}
        if($registro['fec_adm']!='0000-00-00'){$campo[]=$registro['fec_adm'];}else{$campo[]='';}
        if($registro['fec_mat']!='0000-00-00'){$campo[]=$registro['fec_mat'];}else{$campo[]='';}
        $campo[]=$registro['obs_ret'];

        $obj_bd2->bd_consultar("SELECT * from m12t WHERE (cod_est='$cod_est')","No");
        if ($obj_bd2->numregistros>0)
        {
            $registro2 = $obj_bd2->bd_extraer();
            if($registro2['reg_pad']==''){
                $campo[]='Si';
                switch ($registro2['tip_doc']) {
                    case 'CC':
                        $campo[]='Cédula de Ciudadanía';
                        break;
                    case 'CE':
                        $campo[]='Cédula de Extrangería';
                        break;
                    case 'PA':
                        $campo[]='Pasaporte';
                        break;
                    case 'OT':
                        $campo[]='Otro';
                        break;
                    default:
                        $campo[]='';
                        break;
                }
                $campo[]=$registro2['ced'];
                if($registro2['pai_exp']!=''){
                    $obj_bd1->bd_consultar("SELECT des FROM m35t WHERE (cod='{$registro2['pai_exp']}')","No");
                    if ($obj_bd1->numregistros>0){
                        $registro1 = $obj_bd1->bd_extraer();
                        $campo[]=$registro1['des'];
                    }else{
                        $campo[]='';
                    }
                }else{
                    $campo[]='';
                }
                if($registro2['dep_exp']!=''){
                    $obj_bd1->bd_consultar("SELECT des FROM m23t WHERE (cod='{$registro2['dep_exp']}')","No");
                    if ($obj_bd1->numregistros>0){
                        $registro1 = $obj_bd1->bd_extraer();
                        $campo[]=$registro1['des'];
                    }else{
                        $campo[]='';
                    }
                }else{
                    $campo[]='';
                }
                if($registro2['ciu_exp']!=''){
                    $obj_bd1->bd_consultar("SELECT des FROM m24t WHERE (cod='{$registro2['ciu_exp']}')","No");
                    if ($obj_bd1->numregistros>0){
                        $registro1 = $obj_bd1->bd_extraer();
                        $campo[]=$registro1['des'];
                    }else{
                        $campo[]='';
                    }
                }else{
                    $campo[]='';
                }
                $campo[]=$registro2['nom'];
                $campo[]=$registro2['nom2'];
                $campo[]=$registro2['ape1'];
                $campo[]=$registro2['ape2'];
                $campo[]=$registro2['fec_nac'];
                if($registro2['es_acu']=='S'){
                    $campo[]='Si';
                }else{
                    $campo[]='No';
                }
                if($registro2['viv']=='S'){
                    $campo[]='Si';
                    $campo[]='';
                    $campo[]='';
                    $campo[]='';
                    $campo[]='';
                }else{
                    $campo[]='No';
                    if($registro2['pai_dir']!=''){
                        $obj_bd1->bd_consultar("SELECT des FROM m35t WHERE (cod='{$registro2['pai_dir']}')","No");
                        if ($obj_bd1->numregistros>0){
                            $registro1 = $obj_bd1->bd_extraer();
                            $campo[]=$registro1['des'];
                        }else{
                            $campo[]='';
                        }
                    }else{
                        $campo[]='';
                    }
                    if($registro2['pai_dir']=='169'){
                        if($registro2['dep_dir']!=''){
                            $obj_bd1->bd_consultar("SELECT des FROM m23t WHERE (cod='{$registro2['dep_dir']}')","No");
                            if ($obj_bd1->numregistros>0){
                                $registro1 = $obj_bd1->bd_extraer();
                                $campo[]=$registro1['des'];
                            }else{
                                $campo[]='';
                            }
                        }else{
                            $campo[]='';
                        }
                        if($registro2['ciu_dir']!=''){
                            $obj_bd1->bd_consultar("SELECT des FROM m24t WHERE (cod='{$registro2['ciu_dir']}')","No");
                            if ($obj_bd1->numregistros>0){
                                $registro1 = $obj_bd1->bd_extraer();
                                $campo[]=$registro1['des'];
                            }else{
                                $campo[]='';
                            }
                        }else{
                            $campo[]='';
                        }
                    }else{
                        $campo[]='';
                        $campo[]='';
                    }
                    $campo[]=$registro2['dir'];
                }
                $campo[]=$registro2['cel'];
                $campo[]=$registro2['cor'];
                $campo[]=$registro2['niv_acad'];
                $campo[]=$registro2['pro'];
                $campo[]=$registro2['emp'];
                $campo[]=$registro2['car'];
                $campo[]=$registro2['tel_emp'];
            }else{
                $campo[]='No';
                for($ix=0;$ix<=22;$ix++){
                    $campo[]='';
                }
            }
        }else{
            $campo[]='No';
            for($ix=0;$ix<=22;$ix++){
                $campo[]='';
            }            
        }

        $obj_bd2->bd_consultar("SELECT * from m13t WHERE (cod_est='$cod_est')","No");
        if ($obj_bd2->numregistros>0)
        {
            $registro2 = $obj_bd2->bd_extraer();
            if($registro2['reg_pad']==''){
                $campo[]='Si';
                switch ($registro2['tip_doc']) {
                    case 'CC':
                        $campo[]='Cédula de Ciudadanía';
                        break;
                    case 'CE':
                        $campo[]='Cédula de Extrangería';
                        break;
                    case 'PA':
                        $campo[]='Pasaporte';
                        break;
                    case 'OT':
                        $campo[]='Otro';
                        break;
                    default:
                        $campo[]='';
                        break;
                }
                $campo[]=$registro2['ced'];
                if($registro2['pai_exp']!=''){
                    $obj_bd1->bd_consultar("SELECT des FROM m35t WHERE (cod='{$registro2['pai_exp']}')","No");
                    if ($obj_bd1->numregistros>0){
                        $registro1 = $obj_bd1->bd_extraer();
                        $campo[]=$registro1['des'];
                    }else{
                        $campo[]='';
                    }
                }else{
                    $campo[]='';
                }
                if($registro2['dep_exp']!=''){
                    $obj_bd1->bd_consultar("SELECT des FROM m23t WHERE (cod='{$registro2['dep_exp']}')","No");
                    if ($obj_bd1->numregistros>0){
                        $registro1 = $obj_bd1->bd_extraer();
                        $campo[]=$registro1['des'];
                    }else{
                        $campo[]='';
                    }
                }else{
                    $campo[]='';
                }
                if($registro2['ciu_exp']!=''){
                    $obj_bd1->bd_consultar("SELECT des FROM m24t WHERE (cod='{$registro2['ciu_exp']}')","No");
                    if ($obj_bd1->numregistros>0){
                        $registro1 = $obj_bd1->bd_extraer();
                        $campo[]=$registro1['des'];
                    }else{
                        $campo[]='';
                    }
                }else{
                    $campo[]='';
                }
                $campo[]=$registro2['nom'];
                $campo[]=$registro2['nom2'];
                $campo[]=$registro2['ape1'];
                $campo[]=$registro2['ape2'];
                $campo[]=$registro2['fec_nac'];
                if($registro2['es_acu']=='S'){
                    $campo[]='Si';
                }else{
                    $campo[]='No';
                }
                if($registro2['viv']=='S'){
                    $campo[]='Si';
                    $campo[]='';
                    $campo[]='';
                    $campo[]='';
                    $campo[]='';
                }else{
                    $campo[]='No';
                    if($registro2['pai_dir']!=''){
                        $obj_bd1->bd_consultar("SELECT des FROM m35t WHERE (cod='{$registro2['pai_dir']}')","No");
                        if ($obj_bd1->numregistros>0){
                            $registro1 = $obj_bd1->bd_extraer();
                            $campo[]=$registro1['des'];
                        }else{
                            $campo[]='';
                        }
                    }else{
                        $campo[]='';
                    }
                    if($registro2['pai_dir']=='169'){
                        if($registro2['dep_dir']!=''){
                            $obj_bd1->bd_consultar("SELECT des FROM m23t WHERE (cod='{$registro2['dep_dir']}')","No");
                            if ($obj_bd1->numregistros>0){
                                $registro1 = $obj_bd1->bd_extraer();
                                $campo[]=$registro1['des'];
                            }else{
                                $campo[]='';
                            }
                        }else{
                            $campo[]='';
                        }
                        if($registro2['ciu_dir']!=''){
                            $obj_bd1->bd_consultar("SELECT des FROM m24t WHERE (cod='{$registro2['ciu_dir']}')","No");
                            if ($obj_bd1->numregistros>0){
                                $registro1 = $obj_bd1->bd_extraer();
                                $campo[]=$registro1['des'];
                            }else{
                                $campo[]='';
                            }
                        }else{
                            $campo[]='';
                        }
                    }else{
                        $campo[]='';
                        $campo[]='';
                    }
                    $campo[]=$registro2['dir'];
                }
                $campo[]=$registro2['cel'];
                $campo[]=$registro2['cor'];
                $campo[]=$registro2['niv_acad'];
                $campo[]=$registro2['pro'];
                $campo[]=$registro2['emp'];
                $campo[]=$registro2['car'];
                $campo[]=$registro2['tel_emp'];
            }else{
                $campo[]='No';
                for($ix=0;$ix<=22;$ix++){
                    $campo[]='';
                }
            }
        }else{
            $campo[]='No';
            for($ix=0;$ix<=22;$ix++){
                $campo[]='';
            }            
        }

        $obj_bd2->bd_consultar("SELECT * from m11t WHERE (cod_est='$cod_est')","No");
        if ($obj_bd2->numregistros>0)
        {
            $registro2 = $obj_bd2->bd_extraer();
            
            $campo[]=$registro2['nom1'];
            $campo[]=$registro2['nom2'];
            $campo[]=$registro2['ape1'];
            $campo[]=$registro2['ape2'];
            switch ($registro2['tip_doc']) {
                case 'CC':
                    $campo[]='Cédula de Ciudadanía';
                    break;
                case 'CE':
                    $campo[]='Cédula de Extrangería';
                    break;
                case 'PA':
                    $campo[]='Pasaporte';
                    break;
                case 'OT':
                    $campo[]='Otro';
                    break;
                default:
                    $campo[]='';
                    break;
            }
            $campo[]=$registro2['ced'];
            $campo[]=$registro2['dir'];
            $campo[]=$registro2['tel'];
            $campo[]=$registro2['cel'];
            $campo[]=$registro2['cor'];
            switch ($registro2['act_eco_pri']) {
                case '0':
                    $campo[]='Empleado';
                    break;
                case '1':
                    $campo[]='Independiente';
                    break;
                case '2':
                    $campo[]='Pensionado';
                    break;
                default:
                    $campo[]='';
                    break;
            }
                       
        }else{
            for($ix=0;$ix<=10;$ix++){
                $campo[]='';
            }            
        }

        if ($obj_bd2->numregistros>0)
        {
            $campo[]=$registro2['ced_con_adi'];
            $campo[]=$registro2['con_adi'];
            $campo[]=$registro2['par_con_adi'];
            $campo[]=$registro2['tel_con_adi'];
            $campo[]=$registro2['cor_con_adi'];
            $campo[]=$registro2['res_rec'];
                       
        }else{
            for($ix=0;$ix<=5;$ix++){
                $campo[]='';
            }            
        }

        $obj_bd2->bd_consultar("SELECT * from m15t WHERE (cod_est='$cod_est')","No");
        if ($obj_bd2->numregistros>0)
        {
            $registro2 = $obj_bd2->bd_extraer();
            
            $campo[]=$registro2['gru_san'];
            $campo[]=$registro2['eps'];
            
            $obj_bd1->bd_consultar("SELECT * from m47t order by n","No");
            if ($obj_bd1->numregistros>0)
            {
                $m=1;
                while ($m<=($obj_bd1->numregistros))
                {
                    $registro1 = $obj_bd1->bd_extraer();
                    $n = $registro1['n'];
                    
                    $campo[]=$registro2['n'.$n];

                    $m++;
                }
            }    
        }else{
            for($ix=0;$ix<=$can_n;$ix++){
                $campo[]='';
            }            
        }
        

        $pr="";
        $i = 65;
        for($k = 0; $k < count($campo); $k++){
            $Col=chr($i);
            $Col=$pr.$Col;
            $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $campo[$k]);
            $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
            $i++;
            if($i>90){
                if($pr==''){
                    $pr="A";    
                }else{
                    $ipr=ord($pr);
                    $ipr++;
                    $pr=chr($ipr);
                }
                $i=65;
            }
        }

        $fil++;

        $j++;
    }
}
     
/*$objPHPExcel->getActiveSheet()->getStyle('A7:H1000')->getAlignment()->setWrapText(true);*/

$objPHPExcel->getActiveSheet()->setTitle("Matriculados ".$ano);
//$objPHPExcel->getActiveSheet()->freezePaneByColumnAndRow(0,8); 

/***************************************************No matriculados*********************************************************/

$objPHPExcel->createSheet();
$objPHPExcel->setActiveSheetIndex(1);






$objPHPExcel->getActiveSheet()->setTitle("NO Matriculados ".$ano);
//$objPHPExcel->getActiveSheet()->freezePaneByColumnAndRow(0,8); 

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
$nombre_archivo=$carpeta."BD_Estudiantes_".$ano.".xlsx";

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