<?php
@session_start();
require('../../class_'.$_SESSION['ie'].'/sources.php');
require ("../../class/data.php");
require ("../../class/functions.php");

date_default_timezone_set("America/Bogota");

$hor=date('H:i', time());
$fec=date('Y-m-d', time());


$obj_sou= new sources();
$obj_fun= new functions();
@session_start();

$var_cp=explode(";",$_REQUEST['cp']);
$per = $var_cp[0];
$ano=$_SESSION['ano_lec'];

if (strpos(@ini_get('disable_functions'), 'set_time_limit') === false) {
    @set_time_limit(3600);
}

require_once "../excel/Classes/PHPExcel.php";
$objPHPExcel = new PHPExcel();

//Informacion del excel
$objPHPExcel->getProperties()
    ->setCreator($obj_sou->dominio)
    ->setLastModifiedBy($obj_sou->dominio)
    ->setTitle("Inclusión Anexo 2")
    ->setSubject("Inclusión Anexo 2")
    ->setDescription("Inclusión Anexo 2")
    ->setKeywords("Inclusión Anexo 2")
    ->setCategory("informes");

$objEncabezado = new PHPExcel_Worksheet_HeaderFooterDrawing();
$objEncabezado->setName('Logo');
$objEncabezado->setPath('../../img/logos_'.$_SESSION['ie'].'/logo_pereira.png'); // Ruta local de la imagen
$objEncabezado->setHeight(90); // Ajustar altura

$estiloTituloReporte = array(
    'font' => array(
        'name'      => 'Arial',
        'bold'      => true,
        'italic'    => false,
        'strike'    => false,
        'size' =>11,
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
        'name'      => 'Arial',
        'bold'      => true,
        'italic'    => false,
        'strike'    => false,
        'size' =>14,
        'color'     => array(
            'rgb' => '000000'
        )
    ),
    'fill' => array(
      'type'  => PHPExcel_Style_Fill::FILL_SOLID,
      'color' => array(
            'rgb' => 'BFBFBF')
    ),
    'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
        'rotation' => 0,
        'wrap' => TRUE
    )
);

$estilosubTituloBorde = array(    
    'borders' => array(
        'outline' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN ,
            'color' => array(
                'rgb' => '000000'
            )
        )
    )
);

$estiloTituloCelda = array(
    'font' => array(
        'name'      => 'Arial',
        'bold'      => true,
        'italic'    => false,
        'strike'    => false,
        'size' =>10,
        'color'     => array(
            'rgb' => '000000'
        )
    ),
    'alignment' => array(
        'vertical' => PHPExcel_Style_Alignment::VERTICAL_TOP
    )
);
$estiloTituloCeldaCentrado = array(
    'font' => array(
        'name'      => 'Arial',
        'bold'      => true,
        'italic'    => false,
        'strike'    => false,
        'size' =>8,
        'color'     => array(
            'rgb' => '000000'
        )
    ),
    'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER
    )
);

$estiloTituloCeldaAbajo = array(
    'font' => array(
        'name'      => 'Arial',
        'bold'      => false,
        'italic'    => false,
        'strike'    => false,
        'size' =>8,
        'color'     => array(
            'rgb' => '000000'
        )
    ),
    'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
        'vertical' => PHPExcel_Style_Alignment::VERTICAL_BOTTOM
    )
);

$estiloGeneral = array(
    'font' => array(
        'name'      => 'Arial',
        'bold'      => false,
        'italic'    => false,
        'strike'    => false,
        'size' =>8,
        'color'     => array(
            'rgb' => '000000'
        )
    ),
    'alignment' => array(
        'vertical' => PHPExcel_Style_Alignment::VERTICAL_TOP
    )
);

$estiloTituloColumnas = array(
    'font' => array(
        'name'      => 'Arial',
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
            'rgb' => 'BFBFBF')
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
        'wrap' => false
    )
);

$estiloTituloColumnas = array(
    'font' => array(
        'name'      => 'Arial',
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
            'rgb' => 'BFBFBF')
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
        'wrap' => true
    )
);

$estiloCuadroGris = array(
    'font' => array(
        'name'      => 'Arial',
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
            'rgb' => 'E5E5E5')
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
        'vertical' => PHPExcel_Style_Alignment::VERTICAL_TOP,
        'rotation' => 0,
        'wrap' => true
    )
);

function calcularAlturaParaCeldasFusionadas($texto, $anchoTotal, $altoLinea = 15) {
    // Aproximación: caracteres por línea basado en ancho total
    // Asumiendo que cada carácter ocupa aproximadamente 7 píxeles
    // y el ancho en Excel está en puntos (1 punto = 1.33 píxeles)
    $anchoPixeles = $anchoTotal * 1.33;
    $caracteresPorLinea = floor($anchoPixeles / 1.33);
    
    if ($caracteresPorLinea < 10) $caracteresPorLinea = 80;
    
    $longitud = mb_strlen($texto);
    $lineas = ceil($longitud / $caracteresPorLinea);

    $lineasExistentes = substr_count($texto, "\n") + 1;
    
    // Asegurar mínimo 1 línea
    $lineas = max($lineasExistentes, $lineas);
    
    return $lineas * $altoLinea;
}


$obj_bd = new data ();
$obj_bd1 = new data ();
$obj_bd2 = new data ();
$obj_bd_gen = new data ();
$obj_bd_gen->bd_base_gen();

$sql="select * from v54t WHERE tip='PIAR' AND req='AR' order by cod_est";
$obj_bd->bd_consultar($sql,"No");
if($obj_bd->numregistros>0){
    $i=0;
    $n=0;
    while($i<$obj_bd->numregistros) 
    {
        $r_v54t = $obj_bd->bd_extraer();

        $eliminado = 0;

        $sql="select * from m10t WHERE cod_est='".$r_v54t['cod_est']."'";
        $obj_bd1->bd_consultar($sql,"No");
        if($obj_bd1->numregistros==0){
            $sql="select * from m10t_eli WHERE cod_est='".$r_v54t['cod_est']."'";
            $obj_bd1->bd_consultar($sql,"No");
            if($obj_bd1->numregistros>0){
                $eliminado=1;
                $r_m10t = $obj_bd1->bd_extraer();
            }else{
                goto continuar;
            }
        }else{
            $r_m10t = $obj_bd1->bd_extraer();
        }
        $nivel = "";

        $sql="select * from m03t WHERE gru='".$r_m10t['gru']."'";
        $obj_bd1->bd_consultar($sql,"No");
        if($obj_bd1->numregistros>0){
            $r_m03t = $obj_bd1->bd_extraer();
            $nivel = $r_m03t['niv'];
        }
        
        $edad = $obj_fun->tiempo_transcurrido($r_m10t['fec_nac'],$fec,$mostrar='A');
        $sql="select * from m25t WHERE cod='".$r_m10t['tip_doc']."'";
        $obj_bd_gen->bd_consultar($sql,"No");
        if($obj_bd_gen->numregistros>0){
            $r_m24t = $obj_bd_gen->bd_extraer();
            $tip_doc = $r_m24t['sig'];
        }

        $mat_v55t =array();

        $sql="select cod_asi from v55t WHERE cod_est='".$r_v54t['cod_est']."' AND req_aju='1' GROUP BY cod_asi ORDER BY cod_asi";
        $obj_bd1->bd_consultar($sql,"No");
        if($obj_bd1->numregistros>0){
            $i_55t=0;
            while ($i_55t<$obj_bd1->numregistros) {
                $r_v55t = $obj_bd1->bd_extraer();

                $des="";
                $sql="select * from m05t WHERE cod='".$r_v55t['cod_asi']."'";
                $obj_bd2->bd_consultar($sql,"No");
                if($obj_bd2->numregistros>0){
                    $r_m05t = $obj_bd2->bd_extraer();
                    $des = $r_m05t['des'];
                }
                $r_v55t['des_asi']=$des;

                $mat_v55t[]=$r_v55t;

                $i_55t++;
            }
        }

        $objPHPExcel->createSheet($n);

        $objPHPExcel->setActiveSheetIndex($n);

        $objPHPExcel->getActiveSheet()->setTitle(substr(($r_m10t['nom_est'].' '.$r_m10t['ape_est']),0,30));

        $sheet = $objPHPExcel->getActiveSheet();

        $sheet->getPageSetup()
            ->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT)
            ->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_LETTER);

        $sheet->getDefaultStyle()->getFont()->setName('Arial');
        $sheet->getDefaultStyle()->getFont()->setSize(10);

        $sheet->getPageMargins()->setTop(1.3);
        $sheet->getPageMargins()->setBottom(1);
        $sheet->getPageMargins()->setLeft(0.5);
        $sheet->getPageMargins()->setRight(0.5);

        // 2. Insertar la imagen en el encabezado (ej. centrado - &C)
        $objPHPExcel->getActiveSheet()->getHeaderFooter()
            ->addImage($objEncabezado, PHPExcel_Worksheet_HeaderFooter::IMAGE_HEADER_CENTER);

        $objPHPExcel->getActiveSheet()
            ->getHeaderFooter()
            ->setOddHeader('&C&G');

        $objPHPExcel->getActiveSheet()->setShowGridlines(false);

        $ult_col = "I";
        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
        foreach (range('B', $ult_col) as $col) {
            $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth(11);
        }

        $sheet->getHeaderFooter()->setOddFooter(
            '&CV14.16/02/2018.' . "\n" .
            'Ministerio de Educación Nacional – Educación Preescolar, Básica y Media – Decreto 1421 de 2017'
        );

        $fila = 1;
        $subtituloReporte='Plan Individual de Ajustes Razonables – PIAR –';
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $subtituloReporte);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estilosubTituloReporte);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':'.$ult_col.$fila);
        $fila++;

        $subtituloReporte='Anexo 2';
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $subtituloReporte);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estilosubTituloReporte);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':'.$ult_col.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='Fecha de elaboración:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':C'.$fila)->applyFromArray($estiloTituloCelda);        
        $textoCelda='Institución educativa:';
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('D'.$fila.':F'.$fila)->applyFromArray($estiloTituloCelda);
        $textoCelda='Sede:';
        $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('G'.$fila.':H'.$fila)->applyFromArray($estiloTituloCelda);
        $textoCelda='Jornada:';
        $objPHPExcel->getActiveSheet()->setCellValue('I'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('I'.$fila.':I'.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':H'.$fila);
        $fila++;
        $textoCelda = $obj_sou->nombre_plantel;
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila-1).':F'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('G'.($fila-1).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('I'.($fila-1).':I'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='Docentes, facilitadores o maestros en formación (ENS) que elaboran y cargo:';
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':I'.$fila)->applyFromArray($estiloTituloCelda);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':I'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':I'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $fila++;
        $textoCelda='DATOS DEL ESTUDIANTE';
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':I'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':I'.$fila)->applyFromArray($estilosubTituloReporte);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':I'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='Nombre del estudiante:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':E'.$fila)->applyFromArray($estiloTituloCelda);
        $textoCelda='Documento de identificación:';  
        $objPHPExcel->getActiveSheet()->setCellValue('F'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('F'.$fila.':I'.$fila)->applyFromArray($estiloTituloCelda);
        $fila++;
        $textoCelda=$r_m10t['nom_est'].' '.$r_m10t['ape_est'];
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda=$tip_doc.' '.$r_m10t['num_doc'];
        $objPHPExcel->getActiveSheet()->setCellValue('F'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':E'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('F'.$fila.':I'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':E'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('F'.($fila-1).':I'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='Edad:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':E'.$fila)->applyFromArray($estiloTituloCelda);
        $textoCelda='Ciclo lectivo Especial Integrado:';  
        $objPHPExcel->getActiveSheet()->setCellValue('F'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('F'.$fila.':I'.$fila)->applyFromArray($estiloTituloCelda);
        $fila++;
        $textoCelda= $edad;
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':E'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('F'.$fila.':I'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':E'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('F'.($fila-1).':I'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $fila++;
        $textoCelda='1.  Características del Estudiante:'; //14
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->applyFromArray($estiloTituloCelda);
        $fila++;
        $fila++;
        $textoCelda='Descripción general del estudiante con énfasis en gustos e intereses o aspectos que le desagradan, expectativas del estudiante y la familia.';
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $anchoTotal = 0;
        for ($col = 'A'; $col <= $ult_col; $col++) {
            $ancho = $objPHPExcel->getActiveSheet()->getColumnDimension($col)->getWidth();
            $anchoTotal += ($ancho > 0) ? $ancho : 12; // Valor por defecto si no está definido
        }
        $altura = calcularAlturaParaCeldasFusionadas($textoCelda, $anchoTotal, 15);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight($altura);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':I'.$fila)->applyFromArray($estilosubTituloBorde);
        $pri_fil = $fila;

        foreach ($mat_v55t as $key => $reg_v55t) {

            $sql="select DISTINCT cap_gus from v55t WHERE cod_est='".$r_v54t['cod_est']."' and cod_asi='".$reg_v55t['cod_asi']."' ORDER BY id";
            $obj_bd1->bd_consultar($sql,"No");
            if($obj_bd1->numregistros>0){
                $textoCelda = $reg_v55t['des_asi'].': ';
                $i_55t=0;
                while ($i_55t<$obj_bd1->numregistros) {
                    $r_v55t = $obj_bd1->bd_extraer();

                    $textoCelda.=" ".$r_v55t['cap_gus'];

                    $i_55t++;
                }

                $fila++;
                
                $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':'.$ult_col.$fila);
                $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
                $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
                
                $altura = calcularAlturaParaCeldasFusionadas($textoCelda, $anchoTotal, 15);
                $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight($altura);     
            }
        }
        $objPHPExcel->getActiveSheet()->getStyle('A'.($pri_fil).':I'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='Descripción en términos de lo que hace, puede hacer o requiere apoyo el estudiante para favorecer su proceso educativo. Indique las habilidades, competencias, cualidades, aprendizajes con las que cuenta el estudiante para el grado en el que fue matriculado.';
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $anchoTotal = 0;
        for ($col = 'A'; $col <= $ult_col; $col++) {
            $ancho = $objPHPExcel->getActiveSheet()->getColumnDimension($col)->getWidth();
            $anchoTotal += ($ancho > 0) ? $ancho : 12; // Valor por defecto si no está definido
        }
        $altura = calcularAlturaParaCeldasFusionadas($textoCelda, $anchoTotal, 15);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight($altura);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':I'.$fila)->applyFromArray($estilosubTituloBorde);            
        $fila++;
        $textoCelda=$r_v54t['val_int'];
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $anchoTotal = 0;
        for ($col = 'A'; $col <= $ult_col; $col++) {
            $ancho = $objPHPExcel->getActiveSheet()->getColumnDimension($col)->getWidth();
            $anchoTotal += ($ancho > 0) ? $ancho : 12; // Valor por defecto si no está definido
        }
        $altura = calcularAlturaParaCeldasFusionadas($textoCelda, $anchoTotal, 15);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight($altura);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':I'.$fila)->applyFromArray($estilosubTituloBorde);

        $fila++;
        $fila++;
        $textoCelda='2.  Ajustes Razonables:'; //14
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->applyFromArray($estiloTituloCelda);
        $fila++;
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('B'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':E'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('F'.$fila.':G'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('H'.$fila.':I'.$fila);

        $textoCelda='ÁREAS/APRENDIZAJES';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':A'.$fila)->applyFromArray($estiloTituloCeldaCentrado);        
        $textoCelda='OBJETIVOS/PROPÓSITOS '."\n\n".'(Estos son para todo el grado, de acuerdo con los EBC y DBA)';
        $objPHPExcel->getActiveSheet()->setCellValue('B'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('B'.$fila.':C'.$fila)->applyFromArray($estiloTituloCeldaCentrado);        
        $textoCelda='BARRERAS QUE SE EVIDENCIAN EN EL CONTEXTO SOBRE LAS QUE SE DEBEN TRABAJAR ';
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('D'.$fila.':E'.$fila)->applyFromArray($estiloTituloCeldaCentrado);
        $textoCelda='AJUSTES RAZONABLES'."\n\n".'(Apoyos/estrategias)';
        $objPHPExcel->getActiveSheet()->setCellValue('F'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('F'.$fila.':G'.$fila)->applyFromArray($estiloTituloCeldaCentrado);
        $textoCelda='EVALUACIÓN DE LOS AJUSTES'."\n\n".'(Dejar espacio para observaciones. Realizar seguimiento 3 veces en el año como mínimo- de acuerdo con la periodicidad establecida en el Sistema Institucional de Evaluación de los Estudiantes SIEE)';
        $objPHPExcel->getActiveSheet()->setCellValue('H'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('H'.$fila.':I'.$fila)->applyFromArray($estiloTituloCeldaCentrado);
        $altura = calcularAlturaParaCeldasFusionadas($textoCelda, 22, 15);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $objPHPExcel->getActiveSheet()->getStyle('B'.$fila)->getAlignment()->setWrapText(true);
        $objPHPExcel->getActiveSheet()->getStyle('D'.$fila)->getAlignment()->setWrapText(true);
        $objPHPExcel->getActiveSheet()->getStyle('F'.$fila)->getAlignment()->setWrapText(true);
        $objPHPExcel->getActiveSheet()->getStyle('H'.$fila)->getAlignment()->setWrapText(true);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setTextRotation(90);

        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight($altura);

        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':A'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('B'.($fila).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila).':E'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('F'.($fila).':G'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('H'.($fila).':I'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;            
        foreach ($mat_v55t as $key => $reg_v55t) {
            $textoCelda=$reg_v55t['des_asi'];  
            $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
            $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':A'.$fila)->applyFromArray($estiloTituloCeldaCentrado);
            $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setTextRotation(90);
            $pri_fil=$fila;
            for($n_per=1;$n_per<=$per;$n_per++){
                $sql="select * from v55t WHERE cod_est='".$r_v54t['cod_est']."' and cod_asi='".$reg_v55t['cod_asi']."' and per='$n_per' and req_aju='1'";
                $obj_bd1->bd_consultar($sql,"No");
                if($obj_bd1->numregistros>0){
                    $r_v55t = $obj_bd1->bd_extraer();

                    $objPHPExcel->getActiveSheet()->mergeCells('B'.$fila.':C'.$fila);
                    $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':E'.$fila);
                    $objPHPExcel->getActiveSheet()->mergeCells('F'.$fila.':G'.$fila);
                    $objPHPExcel->getActiveSheet()->mergeCells('H'.$fila.':I'.$fila);
                    

                    $textoCelda='PERIODO '.$n_per.':';

                    $sql="select * from v56t_".$n_per." WHERE (id_piar='".$r_v55t['id']."') and (tip!=2) ORDER BY tip, cod";
                    $obj_bd1->bd_consultar($sql,"No");
                    if($obj_bd1->numregistros>0){
                        $i_56t=0;
                        while ($i_56t<$obj_bd1->numregistros) {
                            $r_v56t = $obj_bd1->bd_extraer();

                            switch ($r_v56t['tip']) {
                                case '0':
                                    $sql="select * from m55t WHERE cod='".$r_v56t['cod']."'";
                                    break;
                                case '1':
                                    $sql="select * from m56t WHERE cod='".$r_v56t['cod']."'";
                                    break;                       
                            }
                            $obj_bd2->bd_consultar($sql,"No");
                            if($obj_bd2->numregistros>0){
                                $r_m55t = $obj_bd2->bd_extraer();
                                $textoCelda.="\n\n".'* '.trim($r_m55t['ind_des']);
                            }

                            $i_56t++;
                        }
                    }else{                
                        $sql="select * from m55t WHERE cod_asi='".$reg_v55t['cod_asi']."' and p".$n_per."='1' AND niv='".$nivel."'";
                        $obj_bd1->bd_consultar($sql,"No");
                        if($obj_bd1->numregistros>0){
                            $i_55t=0;
                            while ($i_55t<$obj_bd1->numregistros) {
                                $r_m55t = $obj_bd1->bd_extraer();
                                $textoCelda.="\n\n".'* '.trim($r_m55t['ind_des']);
                                
                                $i_55t++;
                            }
                        }

                        $sql="select * from m56t WHERE cod_asi='".$reg_v55t['cod_asi']."' and p".$n_per."='1' AND niv='".$nivel."'";
                        $obj_bd1->bd_consultar($sql,"No");
                        if($obj_bd1->numregistros>0){
                            $i_55t=0;
                            while ($i_55t<$obj_bd1->numregistros) {
                                $r_m55t = $obj_bd1->bd_extraer();
                                $textoCelda.="\n\n".'* '.trim($r_m55t['ind_des']);
                                
                                $i_55t++;
                            }
                        }

                    }

                    $objPHPExcel->getActiveSheet()->setCellValue('B'.$fila, $textoCelda);
                    $altura1 = calcularAlturaParaCeldasFusionadas($textoCelda, 22, 10);
                    $textoCelda=trim($r_v55t['bar']);  
                    $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
                    $altura2 = calcularAlturaParaCeldasFusionadas($textoCelda, 22, 10);
                    $textoCelda=trim($r_v55t['aju_raz']);  
                    $objPHPExcel->getActiveSheet()->setCellValue('F'.$fila, $textoCelda);
                    $altura3 = calcularAlturaParaCeldasFusionadas($textoCelda, 22, 10);
                    $textoCelda='PERIODO '.$n_per.':';
                    if($r_v55t['eva_aju']!=''){
                        $textoCelda.="\n\n".trim($r_v55t['eva_aju']);
                    }
                    $altura4 = calcularAlturaParaCeldasFusionadas($textoCelda, 22, 10);
                    $objPHPExcel->getActiveSheet()->setCellValue('H'.$fila, $textoCelda);
                    
                    $objPHPExcel->getActiveSheet()->getStyle('B'.$fila)->getAlignment()->setWrapText(true);
                    $objPHPExcel->getActiveSheet()->getStyle('D'.$fila)->getAlignment()->setWrapText(true);
                    $objPHPExcel->getActiveSheet()->getStyle('F'.$fila)->getAlignment()->setWrapText(true);
                    $objPHPExcel->getActiveSheet()->getStyle('H'.$fila)->getAlignment()->setWrapText(true);

                    $altura=max($altura1,$altura2,$altura3,$altura4);
                    $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight($altura);

                    $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':I'.$fila)->applyFromArray($estiloGeneral);
                    $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':A'.$fila)->applyFromArray($estilosubTituloBorde);
                    $objPHPExcel->getActiveSheet()->getStyle('B'.($fila).':C'.$fila)->applyFromArray($estilosubTituloBorde);
                    $objPHPExcel->getActiveSheet()->getStyle('D'.($fila).':E'.$fila)->applyFromArray($estilosubTituloBorde);
                    $objPHPExcel->getActiveSheet()->getStyle('F'.($fila).':G'.$fila)->applyFromArray($estilosubTituloBorde);
                    $objPHPExcel->getActiveSheet()->getStyle('H'.($fila).':I'.$fila)->applyFromArray($estilosubTituloBorde);
                    $fila++;
                }
            }
            $objPHPExcel->getActiveSheet()->mergeCells('A'.$pri_fil.':A'.($fila-1));
        }

        $fila++;
        $textoCelda='Nota: Para educación inicial y Preescolar, los propósitos se orientarán de acuerdo con las bases curriculares para la educación inicial y los DBA de transición, que no son por áreas ni asignaturas.';
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $anchoTotal = 0;
        for ($col = 'A'; $col <= $ult_col; $col++) {
            $ancho = $objPHPExcel->getActiveSheet()->getColumnDimension($col)->getWidth();
            $anchoTotal += ($ancho > 0) ? $ancho : 12; // Valor por defecto si no está definido
        }
        $altura = calcularAlturaParaCeldasFusionadas($textoCelda, $anchoTotal, 15);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight($altura);
        $fila++;
        $fila++;
        $textoCelda='Las instituciones educativas podrán ajustar de acuerdo con los avances en educación inclusiva y con el SIEE.';
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $anchoTotal = 0;
        for ($col = 'A'; $col <= $ult_col; $col++) {
            $ancho = $objPHPExcel->getActiveSheet()->getColumnDimension($col)->getWidth();
            $anchoTotal += ($ancho > 0) ? $ancho : 12; // Valor por defecto si no está definido
        }
        $altura = calcularAlturaParaCeldasFusionadas($textoCelda, $anchoTotal, 15);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight($altura);
        // === INSERTAR AQUÍ EL SALTO DE PÁGINA ===
        // Insertar salto después de la última fila procesada en esta hoja
        $objPHPExcel->getActiveSheet()->setBreak('A'.($fila + 1), PHPExcel_Worksheet::BREAK_ROW);
        $fila++;
        $fila++;
        $textoCelda='7). RECOMENDACIONES PARA EL PLAN DE MEJORAMIENTO INSTITUCIONAL PARA LA ELIMINACIÓN DE BARRERAS Y LA CREACIÓN DE PROCESOS PARA LA PARTICIPACIÓN, EL APRENDIZAJE Y EL PROGRESO DE LOS ESTUDIANTES:';
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $anchoTotal = 0;
        for ($col = 'A'; $col <= $ult_col; $col++) {
            $ancho = $objPHPExcel->getActiveSheet()->getColumnDimension($col)->getWidth();
            $anchoTotal += ($ancho > 0) ? $ancho : 12; // Valor por defecto si no está definido
        }
        $altura = calcularAlturaParaCeldasFusionadas($textoCelda, $anchoTotal, 15);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight($altura);
        $fila++;
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':I'.$fila);

        $textoCelda='ACTORES';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':C'.$fila)->applyFromArray($estiloTituloCeldaCentrado);        
        $textoCelda='ACCIONES';
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('D'.$fila.':F'.$fila)->applyFromArray($estiloTituloCeldaCentrado);        
        $textoCelda='ESTRATEGIAS A IMPLEMENTAR';
        $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('G'.$fila.':I'.$fila)->applyFromArray($estiloTituloCeldaCentrado);

        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila).':F'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('G'.($fila).':I'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':I'.$fila);

        $textoCelda='FAMILIA, CUIDADORES O CON QUIENES VIVE';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':C'.$fila)->applyFromArray($estiloTituloCeldaCentrado); 
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(50);

        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila).':F'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('G'.($fila).':I'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':I'.$fila);

        $textoCelda='DOCENTES';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':C'.$fila)->applyFromArray($estiloTituloCeldaCentrado); 
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(50);
        
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila).':F'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('G'.($fila).':I'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':I'.$fila);

        $textoCelda='DIRECTIVOS';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':C'.$fila)->applyFromArray($estiloTituloCeldaCentrado); 
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(50);
        
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila).':F'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('G'.($fila).':I'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':I'.$fila);

        $textoCelda='ADMINISTRATIVOS';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':C'.$fila)->applyFromArray($estiloTituloCeldaCentrado); 
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(50);
        
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila).':F'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('G'.($fila).':I'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':I'.$fila);

        $textoCelda='PARES (Sus compañeros)';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':C'.$fila)->applyFromArray($estiloTituloCeldaCentrado); 
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(50);
        
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila).':F'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('G'.($fila).':I'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $fila++;
        $fila++;
        $textoCelda='Firma y cargo de quienes realizan el proceso de valoración: Docentes, coordinadores, docente de apoyo u otro profesional etc.';
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $anchoTotal = 0;
        for ($col = 'A'; $col <= $ult_col; $col++) {
            $ancho = $objPHPExcel->getActiveSheet()->getColumnDimension($col)->getWidth();
            $anchoTotal += ($ancho > 0) ? $ancho : 12; // Valor por defecto si no está definido
        }
        $altura = calcularAlturaParaCeldasFusionadas($textoCelda, $anchoTotal, 15);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight($altura);
        $fila++;        
        $fila++;
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':I'.$fila);

        $textoCelda='Nombre y firma';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':C'.$fila)->applyFromArray($estiloTituloCeldaAbajo);        
        $textoCelda='Nombre y firma';
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('D'.$fila.':F'.$fila)->applyFromArray($estiloTituloCeldaAbajo);        
        $textoCelda='Nombre y firma';
        $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('G'.$fila.':I'.$fila)->applyFromArray($estiloTituloCeldaAbajo);

        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(50);

        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila).':F'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('G'.($fila).':I'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':I'.$fila);

        $textoCelda='Area';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda='Area';
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $textoCelda='Area';
        $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila, $textoCelda);

        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':I'.$fila)->applyFromArray($estiloGeneral);

        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila).':F'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('G'.($fila).':I'.$fila)->applyFromArray($estilosubTituloBorde);
        
        // === INSERTAR AQUÍ EL SALTO DE PÁGINA ===
        // Insertar salto después de la última fila procesada en esta hoja
        $objPHPExcel->getActiveSheet()->setBreak('A'.($fila + 1), PHPExcel_Worksheet::BREAK_ROW);
        $fila++;
        $fila++;
        $subtituloReporte='ACTA DE ACUERDO';
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $subtituloReporte);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estilosubTituloReporte);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':'.$ult_col.$fila);
        $fila++;
        $subtituloReporte='Plan Individual de Ajustes Razonables – PIAR –';
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $subtituloReporte);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estilosubTituloReporte);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':'.$ult_col.$fila);
        $fila++;

        $subtituloReporte='Anexo 3';
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $subtituloReporte);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estilosubTituloReporte);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-2).':'.$ult_col.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='Fecha:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':D'.$fila)->applyFromArray($estiloTituloCelda);        
        $textoCelda='Institución educativa y Sede:';
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('E'.$fila.':I'.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':I'.$fila);
        $fila++;
        $textoCelda = $obj_sou->nombre_plantel;
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':I'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila-1).':I'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='Nombre del estudiante:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':D'.$fila)->applyFromArray($estiloTituloCelda);
        $textoCelda='Documento de identificación:';  
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('E'.$fila.':G'.$fila)->applyFromArray($estiloTituloCelda);
        $textoCelda='Edad:';  
        $objPHPExcel->getActiveSheet()->setCellValue('H'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('H'.$fila.':H'.$fila)->applyFromArray($estiloTituloCelda);
        $textoCelda= $edad;
        $objPHPExcel->getActiveSheet()->setCellValue('I'.$fila, $textoCelda);

        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':G'.$fila);
        
        $fila++;
        $textoCelda=$r_m10t['nom_est'].' '.$r_m10t['ape_est'];
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda=$tip_doc.' '.$r_m10t['num_doc'];
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $textoCelda='Grado:';  
        $objPHPExcel->getActiveSheet()->setCellValue('H'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('H'.$fila.':H'.$fila)->applyFromArray($estiloTituloCelda);

        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':G'.$fila);

        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila-1).':G'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('H'.($fila-1).':I'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='Nombres equipo directivos y de docentes o facilitadores o docentes en Formación (ENS)';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':G'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('H'.$fila.':I'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('E'.$fila.':G'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('H'.$fila.':I'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);

        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.($fila-1).':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':G'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('H'.$fila.':I'.$fila);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(30);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.$fila.':G'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('H'.$fila.':I'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $fila++;
        $fila++;
        $textoCelda='Según el Decreto 1421 de 2017 la educación inclusiva es un proceso permanente que reconoce, valora y responde a la diversidad de características, intereses, posibilidades y expectativas de los estudiantes para promover su desarrollo, aprendizaje y participación, en un ambiente de aprendizaje común, sin discriminación o exclusión.';
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $anchoTotal = 0;
        for ($col = 'A'; $col <= $ult_col; $col++) {
            $ancho = $objPHPExcel->getActiveSheet()->getColumnDimension($col)->getWidth();
            $anchoTotal += ($ancho > 0) ? $ancho : 12; // Valor por defecto si no está definido
        }
        $altura = calcularAlturaParaCeldasFusionadas($textoCelda, $anchoTotal, 15);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight($altura);
        $fila++;        
        $fila++;
        $textoCelda='La inclusión solo es posible cuando se unen los esfuerzos de la institución educativa, el estudiante y la familia. De ahí la importancia de formalizar con las firmas, la presente Acta Acuerdo.';
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $anchoTotal = 0;
        for ($col = 'A'; $col <= $ult_col; $col++) {
            $ancho = $objPHPExcel->getActiveSheet()->getColumnDimension($col)->getWidth();
            $anchoTotal += ($ancho > 0) ? $ancho : 12; // Valor por defecto si no está definido
        }
        $altura = calcularAlturaParaCeldasFusionadas($textoCelda, $anchoTotal, 15);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight($altura);
        $fila++;        
        $fila++;
        $textoCelda='El Establecimiento Educativo ha realizado la valoración y definido los ajustes razonables que facilitarán al estudiante su proceso educativo.';
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $anchoTotal = 0;
        for ($col = 'A'; $col <= $ult_col; $col++) {
            $ancho = $objPHPExcel->getActiveSheet()->getColumnDimension($col)->getWidth();
            $anchoTotal += ($ancho > 0) ? $ancho : 12; // Valor por defecto si no está definido
        }
        $altura = calcularAlturaParaCeldasFusionadas($textoCelda, $anchoTotal, 15);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight($altura);
        $fila++;        
        $fila++;
        $textoCelda='La Familia se compromete a cumplir y firmar los compromisos señalados en el PIAR y en las actas de acuerdo, para fortalecer los procesos escolares del estudiante y en particular a:';
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $anchoTotal = 0;
        for ($col = 'A'; $col <= $ult_col; $col++) {
            $ancho = $objPHPExcel->getActiveSheet()->getColumnDimension($col)->getWidth();
            $anchoTotal += ($ancho > 0) ? $ancho : 12; // Valor por defecto si no está definido
        }
        $altura = calcularAlturaParaCeldasFusionadas($textoCelda, $anchoTotal, 15);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight($altura);
        $fila++;        
        $fila++;
        $textoCelda='Incluya aquí los compromisos específicos para implementar en el aula que requieran ampliación o detalle adicional al incluido en el PIAR.';
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(240);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':I'.$fila)->applyFromArray($estiloCuadroGris);
        $fila++;        
        $fila++;
        $textoCelda='En casa apoyará con las siguientes actividades:';
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $anchoTotal = 0;
        for ($col = 'A'; $col <= $ult_col; $col++) {
            $ancho = $objPHPExcel->getActiveSheet()->getColumnDimension($col)->getWidth();
            $anchoTotal += ($ancho > 0) ? $ancho : 12; // Valor por defecto si no está definido
        }
        $altura = calcularAlturaParaCeldasFusionadas($textoCelda, $anchoTotal, 15);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight($altura);
        $fila++;        
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':I'.$fila);

        $textoCelda='Nombre de la Actividad';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':C'.$fila)->applyFromArray($estiloTituloCeldaCentrado);        
        $textoCelda='Descripción de la estrategia';
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('D'.$fila.':F'.$fila)->applyFromArray($estiloTituloCeldaCentrado);        
        $textoCelda='Frecuencia D Diaria, S Semanal, P Permanente D __ S__ P__';
        $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('G'.$fila.':I'.$fila)->applyFromArray($estiloTituloCeldaCentrado);

        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $objPHPExcel->getActiveSheet()->getStyle('D'.$fila)->getAlignment()->setWrapText(true);
        $objPHPExcel->getActiveSheet()->getStyle('G'.$fila)->getAlignment()->setWrapText(true);

        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(30);

        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila).':F'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('G'.($fila).':I'.$fila)->applyFromArray($estilosubTituloBorde);
        
        for ($n_c=0; $n_c < 7; $n_c++) { 
            $fila++;
            $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
            $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':F'.$fila);
            $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':I'.$fila);
            $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(40);
            $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':C'.$fila)->applyFromArray($estilosubTituloBorde);
            $objPHPExcel->getActiveSheet()->getStyle('D'.($fila).':F'.$fila)->applyFromArray($estilosubTituloBorde);
            $objPHPExcel->getActiveSheet()->getStyle('G'.($fila).':I'.$fila)->applyFromArray($estilosubTituloBorde);
        }
        $fila++;
        $fila++;
        $textoCelda='Firma de los Actores comprometidos:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':I'.$fila);
        $fila++;
        $fila++;
        $textoCelda='Estudiante:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda='Acudiente/familia:';  
        $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':I'.$fila);
        $fila++;
        $fila++;
        $textoCelda='Docentes:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda='Docentes:';  
        $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':I'.$fila);
        $fila++;
        $fila++;
        $textoCelda='Directivo docente:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        
        $n++;

        continuar:

        $i++;
    }
    $objPHPExcel->setActiveSheetIndex(0);

}

$objPHPExcel->setActiveSheetIndex(0);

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
$nombre_archivo=$carpeta."Anexo_2_y_3_Inclusion_".$_SESSION['ano_lec']."_periodo_".$per.".xlsx";

if(file_exists($nombre_archivo)){
    unlink($nombre_archivo);
}

$objWriter=PHPExcel_IOFactory::createWriter($objPHPExcel,"Excel2007");
$objWriter->save($nombre_archivo);
$response =  array(
    'op' => 'ok',
    'file' => $nombre_archivo
);    

echo json_encode($response);

?>