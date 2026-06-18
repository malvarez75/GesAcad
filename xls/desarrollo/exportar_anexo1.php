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
    ->setTitle("Inclusión Anexo 1")
    ->setSubject("Inclusión Anexo 1")
    ->setDescription("Inclusión Anexo 1")
    ->setKeywords("Inclusión Anexo 1")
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

$obj_bd = new data ();
$obj_bd1 = new data ();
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
        $lug_nac = "";
        if($r_m10t['col_nac']=='2'){
            $lug_nac = $r_m10t['otr_nac'];
        }else{
            $sql="select * from m24t WHERE cod='".$r_m10t['ciu_nac']."'";
            $obj_bd_gen->bd_consultar($sql,"No");
            if($obj_bd_gen->numregistros>0){
                $r_m24t = $obj_bd_gen->bd_extraer();
                $lug_nac = $r_m24t['des'];
            }
        }
        $edad = $obj_fun->tiempo_transcurrido($r_m10t['fec_nac'],$fec,$mostrar='A');
        switch ($r_m10t['tip_doc']) {
            case '01':
                $tip_doc = "Tipo: TI. __ CC __ RC _X_";
                $tip_doc2 = 'Otro: ¿cuál?';
                break;
            case '02':
                $tip_doc = "Tipo: TI. _X_ CC __ RC __";
                $tip_doc2 = 'Otro: ¿cuál?';
                break;
            case '03':
                $tip_doc = "Tipo: TI. __ CC _X_ RC __";
                $tip_doc2 = 'Otro: ¿cuál?';
                break;
            case '04':
                $tip_doc = "Tipo: TI. __ CC __ RC __";
                $tip_doc2 = 'Otro: ¿cuál? Cédula de Extranjería';
                break;
            case '05':
                $tip_doc = "Tipo: TI. __ CC __ RC __";
                $tip_doc2 = 'Otro: ¿cuál? Pasaporte';
                break;
            case '06':
                $tip_doc = "Tipo: TI. __ CC __ RC __";
                $tip_doc2 = 'Otro: ¿cuál? Permiso Especial de Permanencia';
                break;
            case '07':
                $tip_doc = "Tipo: TI. __ CC __ RC __";
                $tip_doc2 = 'Otro: ¿cuál? Visa';
                break;
            case '08':
                $tip_doc = "Tipo: TI. __ CC __ RC __";
                $tip_doc2 = 'Otro: ¿cuál? Tarjeta de Extrangería';
                break;
            case '09':
                $tip_doc = "Tipo: TI. __ CC __ RC __";
                $tip_doc2 = 'Otro: ¿cuál? NIT';
                break;
            case '10':
                $tip_doc = "Tipo: TI. __ CC __ RC __";
                $tip_doc2 = 'Otro: ¿cuál? Permiso protección temporal';
                break;
            case '06':
                $tip_doc = "Tipo: TI. __ CC __ RC __";
                $tip_doc2 = 'Otro: ¿cuál? NUIP';
                break;
            default:
                $tip_doc = "Tipo: TI. __ CC __ RC __";
                $tip_doc2 = 'Otro: ¿cuál?';
                break;
        }
        $dep_dir="";
        if($r_m10t['dep_dir']!='-1'){
            $sql="select * from m23t WHERE cod='".$r_m10t['dep_dir']."'";
            $obj_bd_gen->bd_consultar($sql,"No");
            if($obj_bd_gen->numregistros>0){
                $r_m24t = $obj_bd_gen->bd_extraer();
                $dep_dir = $r_m24t['des'];
            }
        }
        $ciu_dir="";
        if($r_m10t['ciu_dir']!='-1'){
            $sql="select * from m24t WHERE cod='".$r_m10t['ciu_dir']."'";
            $obj_bd_gen->bd_consultar($sql,"No");
            if($obj_bd_gen->numregistros>0){
                $r_m24t = $obj_bd_gen->bd_extraer();
                $ciu_dir = $r_m24t['des'];
            }
        }
        switch ($r_m10t['gru_etn']) {
            case '0':
                $gru_etn = "No";
                $gru_etn2 = "";
                break;
            case '1':
                $gru_etn = "Sí";
                $gru_etn2 = "Indígenas";
                break;
            case '2':
                $gru_etn = "Sí";
                $gru_etn2 = "Rom (gitano)";
                break;
            case '3':
                $gru_etn = "Sí";
                $gru_etn2 = "Negro, mulato, afrocolombiano o afrodescendiente";
                break;
            case '4':
                $gru_etn = "Sí";
                $gru_etn2 = "Raizal del Archipiélago de San Andrés, Providencia y Santa Catalina";
                break;
            case '5':
                $gru_etn = "Sí";
                $gru_etn2 = "Palenquero de San Basilio";
                break;
            default:
                $gru_etn = "";
                $gru_etn2 = "";
                break;
        }

        if($eliminado==0){
            $tabla='m12t';
        }else{
            $tabla='m12t_eli';
        }
        $reg_m12t=array();
        $sql="select * from ".$tabla." WHERE cod_est='".$r_v54t['cod_est']."'";
        $obj_bd1->bd_consultar($sql,"No");
        if($obj_bd1->numregistros>0){
            $r_m12t = $obj_bd1->bd_extraer();
        }
        switch ($r_m12t['viv']) {
            case 'S':
                $viv_pad='Sí';
                break;
            default:
                $viv_pad='No';
                break;
        }

        if($eliminado==0){
            $tabla='m13t';
        }else{
            $tabla='m13t_eli';
        }
        $reg_m13t=array();
        $sql="select * from ".$tabla." WHERE cod_est='".$r_v54t['cod_est']."'";
        $obj_bd1->bd_consultar($sql,"No");
        if($obj_bd1->numregistros>0){
            $r_m13t = $obj_bd1->bd_extraer();
        }
        switch ($r_m13t['viv']) {
            case 'S':
                $viv_mad='Sí';
                break;
            default:
                $viv_mad='No';
                break;
        }

        if($eliminado==0){
            $tabla='m15t';
        }else{
            $tabla='m15t_eli';
        }
        $reg_m15t=array();
        $sql="select * from ".$tabla." WHERE cod_est='".$r_v54t['cod_est']."'";
        $obj_bd1->bd_consultar($sql,"No");
        if($obj_bd1->numregistros>0){
            $r_m15t = $obj_bd1->bd_extraer();
        }
        if($r_m15t['eps']!=''){
            $eps = "Si _X_ No ___";
        }else{
            $eps = "Si __ No _X_";
        }
        if($r_m15t['sis']=='S'){
            $reg_con = "";
            $reg_sub = "X";
        }else{
            $reg_con = "X";
            $reg_sub = "";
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
        $sheet->getPageMargins()->setLeft(0.75);
        $sheet->getPageMargins()->setRight(0.75);

        // 2. Insertar la imagen en el encabezado (ej. centrado - &C)
        $objPHPExcel->getActiveSheet()->getHeaderFooter()
            ->addImage($objEncabezado, PHPExcel_Worksheet_HeaderFooter::IMAGE_HEADER_LEFT);

        $objPHPExcel->getActiveSheet()
            ->getHeaderFooter()
            ->setOddHeader('&L&G&C&BPLAN INDIVIDUAL DE AJUSTES RAZONABLES - PIAR');

        $objPHPExcel->getActiveSheet()->setShowGridlines(false);

        foreach (range('A', 'H') as $col) {
            $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth(11);
        }

        $fila = 1;

        $ult_col = "H";

        $subtituloReporte='INFORMACIÓN GENERAL DEL ESTUDIANTE';
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $subtituloReporte);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estilosubTituloReporte);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':'.$ult_col.$fila);
        $fila++;

        $subtituloReporte='(Anexo 1 - PIAR)';
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $subtituloReporte);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estilosubTituloReporte);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':'.$ult_col.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;

        $textoCelda='Fecha y Lugar de Diligenciamiento:';
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':D'.$fila);
        $fila++;
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila-1).':'.$ult_col.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;

        $textoCelda='Nombre de la persona que diligencia:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda='Rol que desempeña en la SE o la IE:'; 
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $fila++;
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila-1).':'.$ult_col.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $fila++;
        $textoCelda='1): Información general del estudiante'; //14
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->applyFromArray($estiloTituloCelda);
        $fila++;
        $fila++;
        $textoCelda='Nombres: '.$r_m10t['nom_est'];  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda='Apellidos: '.$r_m10t['ape_est'];
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila).':'.$ult_col.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='Lugar de nacimiento:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda='Edad:'; 
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $textoCelda='Fecha de nacimiento:'; 
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $fila++;
        $textoCelda= $lug_nac;  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda= $edad;  
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $textoCelda= date('d-m-Y',strtotime($r_m10t['fec_nac']));  
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila-1).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila-1).':'.$ult_col.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda=$tip_doc;  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda='No de identificación:';
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':'.$ult_col.$fila);
        $fila++;
        $textoCelda=$tip_doc2;  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda=$r_m10t['num_doc'];  
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila-1).':'.$ult_col.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='Departamento donde';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda='Municipio:'; 
        $objPHPExcel->getActiveSheet()->setCellValue('F'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':B'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('C'.$fila.':E'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('F'.$fila.':'.$ult_col.$fila);
        $fila++;
        $textoCelda='vive:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda=$dep_dir;  
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$fila, $textoCelda);
        $textoCelda=$ciu_dir;  
        $objPHPExcel->getActiveSheet()->setCellValue('F'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':B'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('C'.($fila-1).':E'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('F'.($fila-1).':'.$ult_col.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='Dirección de Vivienda';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda=$r_m10t['dir'];  
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('C'.$fila)->getAlignment()->setWrapText(true);
        $textoCelda='Barrio/vereda:'; 
        $objPHPExcel->getActiveSheet()->setCellValue('F'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':B'.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->getStyle('F'.$fila.':G'.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('F'.$fila.':'.$ult_col.$fila);
        $fila++;
        $textoCelda=$r_m10t['bar'];  
        $objPHPExcel->getActiveSheet()->setCellValue('F'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.($fila-1).':B'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('C'.($fila-1).':E'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('F'.($fila).':H'.$fila);        
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':B'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('C'.($fila-1).':E'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('F'.($fila-1).':'.$ult_col.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='Correo electrónico:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda=$r_m10t['cor_est'];  
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':B'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='¿Está en centro de protección? NO _ SI _ ';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda='Grado al que aspira ingresar:'; 
        $objPHPExcel->getActiveSheet()->setCellValue('F'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':E'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('F'.$fila.':'.$ult_col.$fila);
        $fila++;
        $textoCelda='¿dónde?';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':B'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('C'.($fila-1).':E'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('F'.($fila-1).':'.$ult_col.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='¿Se reconoce o pertenece a un grupo étnico?: '.$gru_etn;  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda=''; //Dato
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $fila++;
        $textoCelda='¿Cuál?';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->applyFromArray($estiloTituloCelda);
        $textoCelda=$gru_etn2;  
        $objPHPExcel->getActiveSheet()->setCellValue('B'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('B'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':'.$ult_col.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='¿Se reconoce como víctima del conflicto armado? :';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda='Si__  No __'; //Dato
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $fila++;
        $textoCelda='(Cuenta con el respectivo registro?';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda='Si__  No __'; //Dato
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':'.$ult_col.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        /********************************************************** HOGAR *****************************************************************************************/
        $fila++;
        $textoCelda='2): Entorno Hogar'; //14
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->applyFromArray($estiloTituloCelda);
        $fila++;
        $fila++;
        $textoCelda='Nombre de la madre:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':B'.$fila)->applyFromArray($estiloTituloCelda);
        $nom_mad = $r_m13t['nom'];
        $nom_mad .= $r_m13t['nom2']!='' ? ' '.$r_m13t['nom2']:'';
        $nom_mad .= ' '.$r_m13t['ape1'];
        $nom_mad .= $r_m13t['ape2']!='' ? ' '.$r_m13t['ape2']:'';
        $textoCelda=$nom_mad;  
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$fila, $textoCelda); 
        $textoCelda='Nombre del padre:';
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('E'.$fila.':F'.$fila)->applyFromArray($estiloTituloCelda);
        $nom_mad = $r_m12t['nom'];
        $nom_mad .= $r_m12t['nom2']!='' ? ' '.$r_m12t['nom2']:'';
        $nom_mad .= ' '.$r_m12t['ape1'];
        $nom_mad .= $r_m12t['ape2']!='' ? ' '.$r_m12t['ape2']:'';
        $textoCelda=$nom_mad;  
        $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila, $textoCelda); 
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':B'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('C'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':B'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('C'.($fila).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila).':F'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('G'.($fila).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='Vive con el estudiante:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':B'.$fila)->applyFromArray($estiloTituloCelda);
        $textoCelda=$viv_mad;  
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$fila, $textoCelda);
        $textoCelda='Vive con el estudiante:';
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $textoCelda=$viv_pad;  
        $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('E'.$fila.':F'.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':B'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('C'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':B'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('C'.($fila).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila).':F'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('G'.($fila).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='Ocupación de la madre:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':B'.$fila)->applyFromArray($estiloTituloCelda);
        $textoCelda=$r_m13t['pro'];  
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$fila, $textoCelda);
        $textoCelda='Ocupación del padre:';
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('E'.$fila.':F'.$fila)->applyFromArray($estiloTituloCelda);
        $textoCelda=$r_m12t['pro'];  
        $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':B'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('C'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':B'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('C'.($fila).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila).':F'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('G'.($fila).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='Contacto:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':B'.$fila)->applyFromArray($estiloTituloCelda);
        $textoCelda=$r_m13t['cel'];  
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$fila, $textoCelda);
        $textoCelda='Contacto:';
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('E'.$fila.':F'.$fila)->applyFromArray($estiloTituloCelda);
        $textoCelda=$r_m12t['cel'];  
        $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':B'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('C'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':B'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('C'.($fila).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila).':F'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('G'.($fila).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='Nivel educativo alcanzado:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':B'.$fila)->applyFromArray($estiloTituloCelda);
        $textoCelda=$r_m13t['niv_acad'];  
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$fila, $textoCelda);
        $textoCelda='Nivel educativo alcanzado:';
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('E'.$fila)->getAlignment()->setWrapText(true);
        $objPHPExcel->getActiveSheet()->getStyle('E'.$fila.':F'.$fila)->applyFromArray($estiloTituloCelda);
        $textoCelda=$r_m12t['niv_acad'];  
        $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':B'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('C'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(30);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':B'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('C'.($fila).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila).':F'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('G'.($fila).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='Nombre Cuidador:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda='Parentesco con el estudiante:';
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('C'.$fila)->getAlignment()->setWrapText(true);
        $textoCelda='Nivel educativo cuidador:';
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('E'.$fila)->getAlignment()->setWrapText(true);
        $textoCelda='Teléfono:';  
        $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);

        //$objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(30);
        $fila++;
        $textoCelda='Correo electrónico:';  
        $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('G'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.($fila-1).':B'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('C'.($fila-1).':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.($fila-1).':F'.$fila);
        $fila++;
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-2).':B'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('C'.($fila-2).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila-2).':F'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('G'.($fila-2).':H'.($fila-1))->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('G'.($fila-1).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='No. Hermanos:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda='Lugar que ocupa:';
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $textoCelda='¿Quiénes   apoyan  la crianza del estudiante?';  
        $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('G'.$fila)->getAlignment()->setWrapText(true);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':B'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('C'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':F'.$fila);

        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':B'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('C'.($fila).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila).':F'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='Personas con quien vive:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.($fila-1).':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.($fila-1).':B'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('C'.($fila-1).':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.($fila).':H'.$fila);
        //$objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(30);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':B'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('C'.($fila-1).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila-1).':F'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('G'.($fila-2).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='¿Está bajo protección?';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda='Si __ No ___';  
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':B'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('C'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':B'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('C'.($fila).':F'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('G'.($fila).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='¿La familia recibe algún subsidio de alguna entidad o institución?';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda='Si __ No ___';  
        $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila, $textoCelda);
        $textoCelda='¿Cuál?';  
        $objPHPExcel->getActiveSheet()->setCellValue('H'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':F'.$fila);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $fila++;
        $fila++;
        $sheet->setBreak('A'.$fila, PHPExcel_Worksheet::BREAK_ROW);
        $textoCelda='DIMENSION CONTEXTO Y VIDA FAMILIAR';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda='DESCRIPCION';  
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloColumnas);
        $fila++;
        $textoCelda='Aquí se recogen datos generales del estudiante, su familia y cuidadores y todo aquello relevante al entorno inmediato en el que vive. Debe documentarse con quién vive, en qué condiciones (materiales y afectivas), cómo son las relaciones actuales del estudiante con sus familiares, quién se encarga de su cuidado, entre otros. También debe recogerse información sobre situaciones traumáticas o difíciles que haya enfrentado la familia y que puedan tener un efecto en la vida del estudiante y en su desarrollo (p. ej.: desplazamiento forzoso, violencia intrafamiliar, muerte de algún ser querido, separación de los padres, etc.).';
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(170);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        /************************************************************  SALUD  *****************************************************************************************************/
        $fila++;
        $textoCelda='3): Entorno Salud'; 
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->applyFromArray($estiloTituloCelda);
        $fila++;
        $textoCelda='Afiliación al sistema de salud';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda='EPS';  
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $textoCelda='Contributivo';  
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $textoCelda='Subsidiado';  
        $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $fila++;
        $textoCelda=$eps; 
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->applyFromArray($estiloTituloCelda);
        $textoCelda=$r_m15t['eps']; 
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $textoCelda=$reg_con; 
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $textoCelda=$reg_sub; 
        $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila-1).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila-1).':F'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('G'.($fila-1).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='Lugar donde le atienden en caso de emergencia:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':D'.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='¿El niño está siendo atendido por el sector salud?';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $textoCelda='Si';  
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$fila, $textoCelda);
        $textoCelda='No';  
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $textoCelda='Frecuencia:';  
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.($fila-1).':B'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(30);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':B'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('C'.($fila-1).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila-1).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila-1).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='Tiene diagnóstico médico:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $textoCelda='Si';  
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$fila, $textoCelda);
        $textoCelda='No';  
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $textoCelda='Cuál:';  
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.($fila-1).':B'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':B'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('C'.($fila-1).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila-1).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila-1).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='¿El niño está asistiendo a terapias?';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $textoCelda='Si';  
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$fila, $textoCelda);
        $textoCelda='No';  
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $textoCelda='¿Cuál?';  
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $textoCelda='Frecuencia:';  
        $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $fila++;
        $textoCelda='¿Cuál?';  
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $textoCelda='Frecuencia:';  
        $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $fila++;
        $textoCelda='¿Cuál?';  
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $textoCelda='Frecuencia:';  
        $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.($fila-2).':B'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-2).':B'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('C'.($fila-2).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila-2).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila-2).':F'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('G'.($fila-2).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='¿Actualmente recibe tratamiento médico por alguna enfermedad en particular?';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $textoCelda='¿Cuál?';  
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':H'.$fila);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.($fila-1).':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(30);
        $fila++;
        $textoCelda='Si __ No ___';
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-2).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila-2).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='¿Tratamiento Farmacológico?';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda='Si __ No ___';
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':H'.$fila);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':H'.$fila);
        $fila++;
        $textoCelda='Frecuencia y horario:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':H'.$fila);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-3).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='¿Cuenta con productos de apoyo para favorecer su movilidad, comunicación e independencia?';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $textoCelda='Si __ No ___';
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $textoCelda='¿Cuáles?';  
        $objPHPExcel->getActiveSheet()->setCellValue('F'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':E'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('F'.$fila.':H'.$fila);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.($fila-1).':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':E'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('F'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(30);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila-1).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $fila++;
        $textoCelda='DIMENSION SALUD Y BIENESTAR FISICO';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda='DESCRIPCION';  
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloColumnas);
        $fila++;
        $textoCelda='Aquí es fundamental recoger el diagnóstico que el estudiante tenga, si hay un informe que lo respalde, qué se trabaja y cómo se apoya al estudiante en servicios terapéuticos externos (neuropsicología, terapia ocupacional, fonoaudiología, psicología, psiquiatría). También es importante conocer si el estudiante tiene tratamiento farmacológico, sus posibles efectos secundarios, cómo se maneja en casa y qué cuidados deben tenerse en el medio escolar a este respecto.';
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(130);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;

        /************************************************************  SALUD  *****************************************************************************************************/
        $fila++;
        $textoCelda='4): Bienestar Emocional'; //14
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->applyFromArray($estiloTituloCelda);
        $fila++;
        $fila++;
        $textoCelda='¿Acata normas dentro del contexto educativo?';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $textoCelda='Si __ No ___';
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(30);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.$fila.':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='¿Acata normas dentro del contexto familiar?';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $textoCelda='Si __ No ___';
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(30);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.$fila.':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='Estado de ánimo:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $textoCelda='Bajo___ Fluctuante___ Estable___ ';
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':H'.$fila);
        //$objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(30);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.$fila.':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='Como es la relación con sus pares:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $textoCelda='Buena___ Regular___ Mala___ ';
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':H'.$fila);
        //$objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(30);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.$fila.':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $fila++;
        $textoCelda='DIMENSION BIENESTAR EMOCIONAL';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda='DESCRIPCION';  
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloColumnas);
        $fila++;
        $textoCelda='Aquí se recoge información sobre la autoestima del estudiante, la percepción que tiene sobre su propia vida, la ausencia (o presencia) de sentimientos negativos con respecto a quién es, lo que ha logrado y lo que no. También se compila información sobre sus estrategias de afrontamiento cuando debe asumir situaciones difíciles (cómo maneja la pérdida, el fracaso, el conflicto, qué relación tiene con la autoridad y cómo agencia el cumplimiento de la norma, entre otros).';
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(130);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='DIMENSION CONDUCTA ADAPTATIVA Y DESARROLLO PERSONAL'; 
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true); 
        $textoCelda='DESCRIPCION';  
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloColumnas);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(30);
        $fila++;
        $textoCelda='En esta dimensión se recopila información sobre las habilidades sociales y prácticas que son indispensables para una vida autónoma e independiente.
        A modo general, deben recogerse aquí todos los apoyos que el estudiante emplee para cualificar su visión, audición o movilidad en la vida diaria (audífonos, anteojos, silla de ruedas, bastón, caminador, etc.).
        En cuanto a las habilidades sociales, es vital conocer si el estudiante sabe cuáles son las normas y las reglas escolares, reconoce escenarios en los que se cumplen y cuándo se rompen y tiene adecuadas habilidades para relacionarse con pares y adultos.
        Otro aspecto relevante en cuanto a las habilidades prácticas, es determinar si el estudiante puede ocuparse, según como sea esperado para su edad y entorno cultural, de su cuidado personal (aseo, alimentación y vestido).';
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(265);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        /************************************************************  ENTORNO EDUCATIVO  *****************************************************************************************************/
        $fila++;
        $fila++;
        $textoCelda='5): Entorno Educativo: Información de la Trayectoria Educativa'; //14
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->applyFromArray($estiloTituloCelda);
        $fila++;
        $fila++;
        $textoCelda='¿Ha estado vinculado en otra institución educativa, fundación o modalidad de educación inicial?';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $textoCelda='No ___  ¿Por qué?';
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':H'.$fila);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':H'.$fila);
        $fila++;
        $textoCelda='Si ___  ¿Cuáles?';
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.($fila-2).':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-2).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila-2).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='Ultimo grado cursado:';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda='¿Aprobó? SI_ NO___';  
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $textoCelda='Observaciones:';  
        $objPHPExcel->getActiveSheet()->setCellValue('F'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':E'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('F'.$fila.':H'.$fila);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':E'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('F'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila-1).':E'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('F'.($fila-1).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='¿Se recibe informe pedagógico cualitativo que describa el proceso de desarrollo y aprendizaje del estudiante  y/o PIAR?';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $textoCelda='¿De qué institución o modalidad proviene el informe?';
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':H'.$fila);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.($fila-1).':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(40);
        $fila++;
        $textoCelda='NO __ SI __';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-2).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila-2).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='¿Está asistiendo en la actualidad  a programas complementarios?';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $textoCelda='¿Cuáles?';
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':H'.$fila);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.($fila-1).':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':H'.$fila);
        //$objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(20);
        $fila++;
        $textoCelda='NO __ SI __';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-2).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila-2).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='¿Asiste a actividades extracurriculares?';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $textoCelda='¿Cuáles?';
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':H'.$fila);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.($fila-1).':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':H'.$fila);
        //$objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(20);
        $fila++;
        $textoCelda='NO __ SI __';  
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-2).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila-2).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='DIMENSION PARTICIPACION E INCLUSION SOCIAL'; 
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true); 
        $textoCelda='DESCRIPCION';  
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloColumnas);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        //$objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(30);
        $fila++;
        $textoCelda='En esta dimensión es esencial reconocer las redes y los grupos en los que el estudiante participa, cómo se desenvuelve en estos, con qué apoyos comunitarios y de familia extensa cuenta, y si se siente parte activa (o no) de la vida en sociedad.';
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(70);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $fila++;
        $textoCelda='DIMENSION HABILIDADES INTELECTUALES'; 
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true); 
        $textoCelda='DESCRIPCION';  
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloColumnas);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        //$objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(30);
        $fila++;
        $textoCelda='Percepción de los maestros de aula, con respecto al rendimiento del estudiante en su asignatura, en términos de las siguientes capacidades:';
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(40);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='ATENCIÓN: si el estudiante puede centrar de forma específica el foco atencional en aquellos elementos del ambiente relevantes para las actividades que debe desarrollar; si consigue reorientar la atención cuando se distrae; si se mantiene concentrado en actividades de ciclo largo (clases o talleres); si puede atender a varias fuentes de estímulos (el discurso del profesor, sus apuntes en el tablero, etc.), sin perder el hilo de la tarea que está desarrollando; si sigue instrucciones sin necesidad de mayor repetición.';
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);

        $textoCelda='ATENCIÓN:'; 
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('E'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.($fila-1).':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(120);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila-1).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='MEMORIA: si el estudiante recuerda los conocimientos aprendidos sin mayor dificultad; si evidencia un vocabulario enriquecido y una red de conceptos amplia; si vincula sus experiencias personales con lo que aborda en el aula.';
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);

        $textoCelda='MEMORIA:'; 
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('E'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.($fila-1).':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(55);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila-1).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='PROCESOS DE RAZONAMIENTO: si el estudiante es hábil para plantear hipótesis o explicaciones frente a diversos fenómenos; si en estas hipótesis integra sus conocimientos previos; si sigue un procedimiento acorde con lo esperado para resolver problemas; si es capaz de transferir o usar un conocimiento que le es familiar o que ya domina, para explicar fenómenos poco conocidos; si en los debates o discusiones de clase presenta argumentos claros y concisos sobre lo que piensa y reconoce argumentos en contra o a favor de los suyos; si es capaz de organizar, jerarquizar y relacionar apropiadamente los conceptos que ha aprendido sobre un tema particular.';
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);

        $textoCelda='PROCESOS DE RAZONAMIENTO:'; 
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('E'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.($fila-1).':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(170);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila-1).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='COMPETENCIAS DE LECTURA Y ESCRITURA: si el estudiante lee con fluidez, respetando los signos de puntuación y con una entonación adecuada; si puede identificar los argumentos e ideas principales en lo que lee y realiza inferencias de los textos, usando sus conocimientos previos para ello; si su escritura es correcta y no hay omisión o adición de letras, sílabas o palabras; si sus escritos presentan ideas claras y tienen un hilo conductor que pueda rastrearse sin mayor dificultad.';
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);

        $textoCelda='COMPETENCIAS DE LECTURA Y ESCRITURA:'; 
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('E'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.($fila-1).':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(130);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila-1).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='FUNCIONES EJECUTIVAS: si organiza su tiempo para poder cumplir con las tareas escolares; si planifica lo que piensa desarrollar y busca los medios para lograrlo; si es flexible frente a los cambios e imprevistos; si considera diversas rutas para resolver una tarea dada y elige la más adecuada; si se tiene estrategias de monitoreo y seguimiento de sus acciones, y reconoce cuándo debe modificar lo que ha planeado o cuándo comete errores y cómo corregirlos; si puede anticipar qué hará frente a determinada situación y lo implementa llegado el momento. ';
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);

        $textoCelda='FUNCIONES EJECUTIVAS:'; 
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('E'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.($fila-1).':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(150);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila-1).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='LENGUAJE Y COMUNICACIÓN: qué vía de comunicación emplea el estudiante (español, lengua de señas); si le es fácil acomodarse a intercambios comunicativos con otros y puede seguir sin dificultad el hilo de las conversaciones; si establece contacto ocular y se interesa por lo que propone el interlocutor; si interpreta adecuadamente dobles sentidos que son familiares en su entorno cultural (chistes, frases hechas, dichos populares, etc.); si tiene un sentido del humor apropiado para su edad; si utiliza frases muy elaboradas (o, al contrario, poco estructuradas) para comunicarse.';
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);

        $textoCelda='LENGUAJE Y COMUNICACIÓN:'; 
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('E'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.($fila-1).':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(150);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila-1).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='DOMINIO DE CONTENIDOS ESPECÍFICOS: si el estudiante se ha apropiado de los conocimientos de la asignatura, con respecto a lo que debería saber, y puede dar cuenta de ellos en distintos contextos y aplicarlos en las actividades que se le proponen.';
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila)->getAlignment()->setWrapText(true);

        $textoCelda='DOMINIO DE CONTENIDOS ESPECÍFICOS:'; 
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->getStyle('E'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.($fila-1).':D'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$fila.':'.$ult_col.$fila);
        $objPHPExcel->getActiveSheet()->getRowDimension($fila)->setRowHeight(55);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':D'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('E'.($fila-1).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $fila++;
        $textoCelda='Nombre y firma:'; 
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda='Nombre y firma:'; 
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $textoCelda='Nombre y firma:'; 
        $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $fila++;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila-1).':F'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('G'.($fila-1).':H'.$fila)->applyFromArray($estilosubTituloBorde);
        $fila++;
        $textoCelda='Docente, facilitador, maestro en'; 
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);
        $textoCelda='Cargo:'; 
        $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila, $textoCelda);
        $textoCelda='Cargo:'; 
        $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila, $textoCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':C'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':'.$ult_col.$fila)->applyFromArray($estiloTituloCelda);
        $fila++;
        $textoCelda='formación (ENS):'; 
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila, $textoCelda);$objPHPExcel->getActiveSheet()->getStyle('A'.$fila.':A'.$fila)->applyFromArray($estiloTituloCelda);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$fila.':B'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('D'.$fila.':F'.$fila);
        $objPHPExcel->getActiveSheet()->mergeCells('G'.$fila.':H'.$fila);
        $objPHPExcel->getActiveSheet()->getStyle('A'.($fila-1).':C'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('D'.($fila-1).':F'.$fila)->applyFromArray($estilosubTituloBorde);
        $objPHPExcel->getActiveSheet()->getStyle('G'.($fila-1).':H'.$fila)->applyFromArray($estilosubTituloBorde);

        $n++;

        continuar:

        $i++;
    }
    $objPHPExcel->setActiveSheetIndex(0);

}
/*
$obj_bd = new data ();
$obj_bd_acad = new data ();

$sql="select m10t.gru, m10t.ape_est, m10t.nom_est, m10t.cod_est, v54t.tip, v54t.ide, v54t.val_int, v54t.dia, v54t.car from (v54t INNER JOIN m10t ON v54t.cod_est=m10t.cod_est) order by CAST(m10t.niv AS SIGNED), m10t.gru, m10t.ape_est, m10t.nom_est";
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
        $tip = $r[4];
        $ide = addslashes($r[5]);
        $val_int = $r[6];
        $dia = $r[7];
        $car = $r[8];

        $campo = array();
        $campo[0]=$gru;
        $campo[1]=$cod_est;
        $campo[2]=$ape." ".$nom;
        $campo[3]="";
        $campo[4]="";
        if($tip!='PIAR'){
            $campo[5]=$ide;
            $campo[6]="";
        }else{
            $campo[5]="";
            $campo[6]="";
            $campo[7]=$ide;
            $campo[8]=$val_int;
            $campo[9]=$dia;
            $campo[10]=$car;
        }
        $pr="";
        $i = 65;
        for($k = 0; $k < count($campo); $k++){
            $Col=chr($i);
            $Col=$pr.$Col;
            $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $campo[$k]);
            $objPHPExcel->getActiveSheet()->getStyle($Col.$fil)->getAlignment()->setWrapText(true);
            $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setWidth($anchoColumnas[$k]);
            $i++;
            if($Col=="Z"){
                $pr="A";
                $i=65;
            }
        }
        $objPHPExcel->getActiveSheet()->getStyle('A'.$fil.':O'.$fil)->applyFromArray($estiloinformacion_1);
        $pri_fil = $fil;
        $fil++;
        
        $obj_bd_acad->bd_consultar("SELECT m05t.des, tip, est, req_aju, jus, bar, aju_raz, eva_aju, cap_gus FROM (v55t INNER JOIN m05t ON v55t.cod_asi=m05t.cod) WHERE (cod_est='$cod_est') and (per='$per') order by m05t.des","No");
        if ($obj_bd_acad->numregistros > 0){
            $i1=0;
            while($i1<$obj_bd_acad->numregistros){
                $r1 = $obj_bd_acad->bd_extraer();
                
                $campo = array();
                for ($i=0; $i < 15; $i++) { 
                    $campo[$i]="";
                }
                $campo[3]= $r1[0];
                $campo[4]= $r1[8];
                if($r1['tip']!='PIAR'){
                    $campo[6]= $r1['est'];
                }else{
                    if($r1['req_aju']==''){
                        $campo[11]="No";
                        $campo[12]= $r1[4];
                    }else{
                        $campo[11]="Sí";
                        $campo[12]="";
                        $campo[13]= $r1['bar'];
                        $campo[14]= $r1['aju_raz'];
                        $campo[15]= $r1['eva_aju'];
                    }
                }
                $pr="";
                $i = 65;
                for($k = 0; $k < count($campo); $k++){
                    $Col=chr($i);
                    $Col=$pr.$Col;
                    $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $campo[$k]);
                    $objPHPExcel->getActiveSheet()->getStyle($Col.$fil)->getAlignment()->setWrapText(true);
                    $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setWidth($anchoColumnas[$k]);
                    $i++;
                    if($Col=="Z"){
                        $pr="A";
                        $i=65;
                    }
                }
                $fil++;

                $i1++;
            }
        }
        $ult_fil=$fil-1;

        $objPHPExcel->getActiveSheet()->getStyle('A'.$pri_fil.':P'.$ult_fil)->applyFromArray($estiloinformacion_2);        

        $objPHPExcel->getActiveSheet()->setTitle(substr($_SESSION['ano_lec'],0,30));

        $m++;
    }
}
$objPHPExcel->getActiveSheet()->getSheetView()->setZoomScale(50);

$obj_bd->bd_desconectar();
$obj_bd_acad->bd_desconectar();*/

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
$nombre_archivo=$carpeta."Anexo_1_Inclusion_".$_SESSION['ano_lec']."_periodo_".$per.".xlsx";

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