<?php
@session_start();
require('../../class_'.$_SESSION['ie'].'/sources.php');
require ("../../class/data.php");
require ("../../class/functions.php");

$obj_sou= new sources();
$obj_fun= new functions();
@session_start();

if (strpos(@ini_get('disable_functions'), 'set_time_limit') === false) {
    @set_time_limit(3600);
}

require_once "../excel/Classes/PHPExcel.php";
$objPHPExcel = new PHPExcel();

//Informacion del excel
$objPHPExcel->getProperties()
    ->setCreator($obj_sou->dominio)
    ->setLastModifiedBy($obj_sou->dominio)
    ->setTitle("Directorio de Estudiantes")
    ->setSubject("Directorio de Estudiantes")
    ->setDescription("Directorio de Estudiantes")
    ->setKeywords("Directorio de Estudiantes")
    ->setCategory("informes");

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

$estiloTituloColumnas1 = array(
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
        'rgb' => 'F0AFA8')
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

$estiloTituloColumnas2 = array(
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
        'rgb' => 'AEEABD')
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
$estiloTituloColumnas3 = array(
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
        'rgb' => 'DFAEEA')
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
            'style' => PHPExcel_Style_Border::BORDER_NONE ,
      'color' => array(
              'rgb' => '000000'
            )
        )
    )

);

date_default_timezone_set("America/Bogota");

$hor=date('H:i', time());
$fec=date('Y-m-d', time());

$tituloReporte='DIRECTORIO DE ESTUDIANTES EN INCLUSIÓN '.$_SESSION['ano_lec'];

$objPHPExcel->createSheet(0);

$objPHPExcel->setActiveSheetIndex(0);

$objDrawing = new PHPExcel_Worksheet_Drawing();
$objDrawing->setName('test_img');
$objDrawing->setDescription('test_img');
$objDrawing->setPath('../../img/logos_'.$_SESSION['ie'].'/escudo.png');
$objDrawing->setCoordinates('A1');                      
//setOffsetX works properly
$objDrawing->setOffsetX(5); 
$objDrawing->setOffsetY(5);                
//set width, height
//$objDrawing->setWidth($obj_sou->logo_height/$obj_sou->logo_width*100); 
$objDrawing->setHeight(100); 
$objDrawing->setWorksheet($objPHPExcel->getActiveSheet());

$objPHPExcel->getActiveSheet()->setShowGridlines(true);
$objPHPExcel->getActiveSheet()
    ->setCellValue('A1', $obj_sou->nombre_organizacion)
    ->setCellValue('A2', $obj_sou->nombre_organizacion2)
    ->setCellValue('A3', $obj_sou->nombre_organizacion3)
    ->setCellValue('A4', $tituloReporte)
    ->setCellValue('A6', 'Año Escolar')
    ->setCellValue('B6', $_SESSION['ano_lec']);
$fil=7;
$titulosColumnas = array();
$titulosColumnas[] = 'ESTUDIANTE';
$titulosColumnas[] = '';
$titulosColumnas[] = '';
$titulosColumnas[] = '';
$titulosColumnas[] = '';
$titulosColumnas[] = '';
$titulosColumnas[] = '';
$titulosColumnas[] = '';    
$titulosColumnas[] = 'PADRE';
$titulosColumnas[] = '';
$titulosColumnas[] = '';
$titulosColumnas[] = '';
$titulosColumnas[] = '';
$titulosColumnas[] = '';
$titulosColumnas[] = 'MADRE';
$titulosColumnas[] = '';
$titulosColumnas[] = '';
$titulosColumnas[] = '';
$titulosColumnas[] = '';
$titulosColumnas[] = '';
$titulosColumnas[] = 'ACUDIENTE ADICIONAL';
$titulosColumnas[] = '';
$titulosColumnas[] = '';
$titulosColumnas[] = '';
$titulosColumnas[] = '';

$pr="";
$i = 65;
for($j=0; $j < (count($titulosColumnas)); $j++){
  $Col=chr($i);
  $Col=$pr.$Col;
  $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $titulosColumnas[$j]);
  $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
  $i++;
  if($Col=="Z"){
    $pr="A";
    $i=65;
  }
}
$objPHPExcel->getActiveSheet()->mergeCells('A'.$fil.':H'.$fil);
$objPHPExcel->getActiveSheet()->mergeCells('I'.$fil.':N'.$fil);
$objPHPExcel->getActiveSheet()->mergeCells('O'.$fil.':T'.$fil);
$objPHPExcel->getActiveSheet()->mergeCells('U'.$fil.':Z'.$fil);

$fil++;

$titulosColumnas = array();
$titulosColumnas[] = 'GRADO';
$titulosColumnas[] = 'CODIGO';
$titulosColumnas[] = 'NOMBRE';
$titulosColumnas[] = 'DOCUMENTO';
$titulosColumnas[] = 'DIRECCION';
$titulosColumnas[] = 'TELEFONO';
$titulosColumnas[] = 'CELULAR';
$titulosColumnas[] = 'CORREO';   
$titulosColumnas[] = 'NOMBRE';
$titulosColumnas[] = 'DOCUMENTO';
$titulosColumnas[] = 'DIRECCION';
$titulosColumnas[] = 'TELEFONO';
$titulosColumnas[] = 'CELULAR';
$titulosColumnas[] = 'CORREO';
$titulosColumnas[] = 'NOMBRE';
$titulosColumnas[] = 'DOCUMENTO';
$titulosColumnas[] = 'DIRECCION';
$titulosColumnas[] = 'TELEFONO';
$titulosColumnas[] = 'CELULAR';
$titulosColumnas[] = 'CORREO';
$titulosColumnas[] = 'NOMBRE';
$titulosColumnas[] = 'DOCUMENTO';
$titulosColumnas[] = 'PARENTESCO';
$titulosColumnas[] = 'TELEFONO';
$titulosColumnas[] = 'CORREO';
$pr="";
$i = 65;
for($j=0; $j < (count($titulosColumnas)); $j++){
  $Col=chr($i);
  $Col=$pr.$Col;
  $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $titulosColumnas[$j]);
  $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
  $i++;
  if($Col=="Z"){
    $pr="A";
    $i=65;
  }
}
$fil++;

$objPHPExcel->getActiveSheet()->getStyle('A1:H1')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->mergeCells('A1:H1');
$objPHPExcel->getActiveSheet()->getStyle('A2:H2')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->mergeCells('A2:H2');
$objPHPExcel->getActiveSheet()->getStyle('A3:H3')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->mergeCells('A3:H3');
$objPHPExcel->getActiveSheet()->getStyle('A4:H4')->applyFromArray($estiloTituloReporte);
$objPHPExcel->getActiveSheet()->mergeCells('A4:H4');
$objPHPExcel->getActiveSheet()->getStyle('A6:H8')->applyFromArray($estiloTituloColumnas);
$objPHPExcel->getActiveSheet()->getStyle('I6:N8')->applyFromArray($estiloTituloColumnas1);
$objPHPExcel->getActiveSheet()->getStyle('O6:T8')->applyFromArray($estiloTituloColumnas2);
$objPHPExcel->getActiveSheet()->getStyle('U6:Z8')->applyFromArray($estiloTituloColumnas3);

$obj_bd = new data ();
$obj_bd1 = new data ();
$obj_bd_acad = new data ();

$sql="select m10t.gru, m10t.ape_est, m10t.nom_est, m10t.cod_est from (v54t INNER JOIN m10t ON v54t.cod_est=m10t.cod_est) order by CAST(m10t.niv AS SIGNED), m10t.gru, m10t.ape_est, m10t.nom_est";
$obj_bd->bd_consultar($sql,"No");
if($obj_bd->numregistros>0){
    $m=0;
    $n=1;
    while($m<$obj_bd->numregistros) 
    {
        $r = $obj_bd->bd_extraer();
        $gru=($r[0]);
        $ape=($r[1]);
        $nom=($r[2]);
        $cod_est = $r[3];
        
        $obj_bd_acad->bd_consultar("SELECT * FROM m10t WHERE (cod_est='$cod_est')","No");
        if ($obj_bd_acad->numregistros > 0){
            $r1 = $obj_bd_acad->bd_extraer();
            $num_doc_est=$r1['num_doc'];
            $dir_est = $r1['dir'];
            $tel_est = $r1['tel'];
            $cel_est = $r1['cel_est'];
            $cor_est = $r1['cor_est'];
            $mat = $r1['mat'];

            if($mat=='1'){

                $campo = array();
                $campo[0]=$gru;
                $campo[1]=$cod_est;
                $campo[2]=$ape." ".$nom;
                $campo[3]=$num_doc_est;
                $campo[4]=$dir_est;
                $campo[5]=$tel_est;
                $campo[6]=$cel_est;
                $campo[7]=$cor_est;
                for($i=0;$i<=5;$i++){
                    $campo[8+$i]="";
                }
                $obj_bd_acad->bd_consultar("SELECT * FROM m12t WHERE (cod_est='$cod_est')","No");
                if ($obj_bd_acad->numregistros > 0){
                    $registro = $obj_bd_acad->bd_extraer();
                    if($registro['reg_pad']!='N'){
                        $num_doc_pad=$registro['ced'];
                        if($registro['viv']!='S'){
                            $dir_pad = $registro['dir'];
                        }else{
                            $dir_pad = $dir_est;
                            $tel_pad = $tel_est;
                        }
                        
                        $cel_pad = $registro['cel'];
                        $cor_pad = $registro['cor'];

                        $ape=($registro['ape1']);
                        if($registro['ape2']!=''){$ape.=' '.($registro['ape2']);}
                        $nom=' '.($registro['nom']);
                        if($registro['nom2']!=''){$nom.=' '.($registro['nom2']);}

                        $campo[8]=$ape." ".$nom;
                        $campo[9]=$num_doc_pad;
                        $campo[10]=$dir_pad;
                        $campo[11]=$tel_pad;
                        $campo[12]=$cel_pad;
                        $campo[13]=$cor_pad;
                    }
                }
                for($i=0;$i<=5;$i++){
                    $campo[14+$i]="";
                }
                $obj_bd_acad->bd_consultar("SELECT * FROM m13t WHERE (cod_est='$cod_est')","No");
                if ($obj_bd_acad->numregistros > 0){
                    $registro = $obj_bd_acad->bd_extraer();
                    if($registro['reg_pad']!='N'){
                        $num_doc_pad=$registro['ced'];
                        if($registro['viv']!='S'){
                            $dir_pad = $registro['dir'];
                        }else{
                            $dir_pad = $dir_est;
                            $tel_pad = $tel_est;
                        }
                        
                        $cel_pad = $registro['cel'];
                        $cor_pad = $registro['cor'];

                        $ape=($registro['ape1']);
                        if($registro['ape2']!=''){$ape.=' '.($registro['ape2']);}
                        $nom=' '.($registro['nom']);
                        if($registro['nom2']!=''){$nom.=' '.($registro['nom2']);}

                        $campo[14]=$ape." ".$nom;
                        $campo[15]=$num_doc_pad;
                        $campo[16]=$dir_pad;
                        $campo[17]=$tel_pad;
                        $campo[18]=$cel_pad;
                        $campo[19]=$cor_pad;
                    }
                }
                for($i=0;$i<=7;$i++){
                    $campo[20+$i]="";
                }
                $obj_bd_acad->bd_consultar("SELECT * FROM m11t WHERE (cod_est='$cod_est')","No");
                if ($obj_bd_acad->numregistros > 0){
                    $registro = $obj_bd_acad->bd_extraer();
                    $ape_nom=$registro['con_adi'];
                    $num_doc_pad=$registro['ced_con_adi'];
                    $tel_pad = $registro['tel_con_adi'];                
                    $par_pad = $registro['par_con_adi'];
                    if($registro['par_con_adi']=='Otro'){
                        $par_pad = $registro['otr_par_con_adi'];
                    }
                    $cor_pad = $registro['cor_con_adi'];

                    $campo[20]=$ape_nom;
                    $campo[21]=$num_doc_pad;
                    $campo[22]=$par_pad;
                    $campo[23]=$tel_pad;
                    $campo[24]=$cor_pad;
                }
                $pr="";
                $i = 65;
                for($k = 0; $k < count($campo); $k++){
                    $Col=chr($i);
                    $Col=$pr.$Col;
                    $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $campo[$k]);
                    $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
                    $i++;
                    if($Col=="Z"){
                        $pr="A";
                        $i=65;
                    }
                }
                $fil++;
            }
            
        }
        $objPHPExcel->getActiveSheet()->setTitle(substr($_SESSION['ano_lec'],0,30));

        $m++;
    }
}


$obj_bd->bd_desconectar();
$obj_bd1->bd_desconectar();
$obj_bd_acad->bd_desconectar();

$objPHPExcel->setActiveSheetIndex(0);
$nombre_archivo=$archivo;

$carpeta = '../../downloads/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../downloads/desarrollo/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../downloads/desarrollo/inclusion/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$nombre_archivo=$carpeta."Estudiantes_Inclusion_".$_SESSION['ano_lec'].".xlsx";

if(file_exists($carpeta.$archivo)){
    unlink($carpeta.$archivo);
}

$objWriter=PHPExcel_IOFactory::createWriter($objPHPExcel,"Excel2007");
$objWriter->save($nombre_archivo);
$response =  array(
    'op' => 'ok',
    'file' => $nombre_archivo
);    

echo json_encode($response);

?>