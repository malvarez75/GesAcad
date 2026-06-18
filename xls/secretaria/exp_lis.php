<?php
@session_start();
require('../../class_'.$_SESSION['ie'].'/sources.php');
require ("../../class/data.php");
require ("../../class/functions.php");

$obj_sou= new sources();
$obj_fun= new functions();

$ano=$_SESSION['ano_lec'];
$ced =$_SESSION['ced_pro'];

$titulo=trim($_REQUEST['t']);
$tip_lis=trim($_REQUEST['tl']);
$gru=trim($_REQUEST['g']);
$rango=trim($_REQUEST['r']);
$ncol=trim($_REQUEST['ncol']);
$inc=trim($_REQUEST['inc']);
$lis_mat=trim($_REQUEST['lm']);

$_SESSION['consulta_estudiantes']['opttip_lis']=trim($_REQUEST['tl']);
$_SESSION['consulta_estudiantes']['txtgru']=trim($_REQUEST['g']);
$_SESSION['consulta_estudiantes']['txtran']=trim($_REQUEST['r']);
$_SESSION['consulta_estudiantes']['txttit']=trim($_REQUEST['t']);
$_SESSION['consulta_estudiantes']['txtcol']=trim($_REQUEST['ncol']);
$_SESSION['consulta_estudiantes']['chksep_gru']=trim($_REQUEST['sg']);
$_SESSION['consulta_estudiantes']['chkmat']=trim($_REQUEST['lm']);

if($inc!=""){
    $tab_inc=explode(";",$_REQUEST['tbinc']);
    $inc_cam=explode(";",$_REQUEST['inc']);
    $nom_cam=explode(";",$_REQUEST['nci']);
    $anc_cam=explode(";",$_REQUEST['aci']);
    $ope_cam=explode(";",$_REQUEST['oi']);
    $bus_cam=explode(";",$_REQUEST['ict']);

    $_SESSION['consulta_estudiantes']['agr_cam']['tab_inc']=array();
    $_SESSION['consulta_estudiantes']['agr_cam']['inc_cam']=array();
    $_SESSION['consulta_estudiantes']['agr_cam']['nom_cam']=array();
    $_SESSION['consulta_estudiantes']['agr_cam']['ope_cam']=array();
    $_SESSION['consulta_estudiantes']['agr_cam']['bus_cam']=array();
    $_SESSION['consulta_estudiantes']['agr_cam']['anc_cam']=array();

    for($j=0;$j<count($nom_cam);$j++){
        $_SESSION['consulta_estudiantes']['agr_cam']['tab_inc'][]=$tab_inc[$j];
        $_SESSION['consulta_estudiantes']['agr_cam']['inc_cam'][]=$inc_cam[$j];
        $_SESSION['consulta_estudiantes']['agr_cam']['nom_cam'][]=$nom_cam[$j];
        $_SESSION['consulta_estudiantes']['agr_cam']['ope_cam'][]=$ope_cam[$j];
        $_SESSION['consulta_estudiantes']['agr_cam']['bus_cam'][]=$bus_cam[$j];
        $_SESSION['consulta_estudiantes']['agr_cam']['anc_cam'][]=$anc_cam[$j];
    }

    //array_multisort($tab_inc, $inc_cam, $nom_cam, $anc_cam, $ope_cam, $bus_cam);
}

require_once "../excel/Classes/PHPExcel.php";
$objPHPExcel = new PHPExcel();

//Informacion del excel
$objPHPExcel->getProperties()
    ->setCreator($obj_sou->dominio)
    ->setLastModifiedBy($obj_sou->dominio)
    ->setTitle("Listado")
    ->setSubject("Listado")
    ->setDescription("Documento generado con PHPExcel")
    ->setKeywords("listado")
    ->setCategory("listados");

$estiloInstitucion = array(
'font' => array(
    'name'  => 'Arial',
    'bold'      => true,
    'italic'    => true,
    'strike'    => false,
    'size' =>12,
    'color'     => array(
        'rgb' => 'FFFFFF'
    )
),
);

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

date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());

$ped_ran=true;
switch ($gru) {
    case '':
        $con_niv='';
        break;
    case 'P':
        $con_niv=" and ((niv='C') or (niv='P') or (niv='PJ') or (niv='J') or (niv='T') or (niv='1') or (niv='2') or (niv='3') or (niv='4') or (niv='5'))";
        break;
    case 'B':
        $con_niv=" and ((niv='6') or (niv='7') or (niv='8') or (niv='9') or (niv='10') or (niv='11'))";
        break;
    default:
        if($tip_lis==0){
            $con_niv=" and (gru='$gru')";
        }else{
            $con_niv=" and (niv='$gru')";
        }
        $ped_ran=false;
        break;
}
if($ped_ran){
    switch ($rango) {
        case '':
            $con_ran='';
            break;
        default:
            $con_ran=" and (gru like '%".$rango."')";
            break;
    }
}
$obj_bd = new data();
$obj_bd1 = new data();
$obj_bd2 = new data();
//$obj_bd2->bd_base_gen();
$obj_bd3 = new data();
$obj_bd3->bd_base_gen();

$num_pag=-1;
if($inc!=''){
    $fil_tit1=9;
    $fil_tit2=10;
}else{
    $fil_tit1=9;
    $fil_tit2=9;
}

switch ($lis_mat) {
    case '':
        $cad_mat="";
        break;
    case '1':
        $cad_mat="and (mat='1')";
        break;
    case '2':
        $cad_mat="and (mat='')";
        break;
}
switch ($lis_mat) {
    case '':
        $lis_mat="LISTADO GENERAL DE ESTUDIANTES";
        break;
    case '1':
        $lis_mat="ESTUDIANTES MATRICULADOS";
        break;
    case '2':
        $lis_mat="ESTUDIANTES SIN MATRICULAR";
}

$sql_gru="Select gru, cod_est, ape_est, nom_est, nue, fec_nac from m10t where (can='') ".$cad_mat." ".$con_niv." ".$con_ran." order by CAST(niv AS SIGNED), gru, ape_est, nom_est";
$obj_bd->bd_consultar("Select gru, cod_est, ape_est, nom_est, nue, fec_nac from m10t where (can='') ".$cad_mat." ".$con_niv." ".$con_ran." order by CAST(niv AS SIGNED), gru, ape_est, nom_est");
if ($obj_bd->numregistros>0)
{
    $i=1;
    $aux_gru="";
    $dir_cur="";
    $ult_dir_cur="";
    while ($i<=($obj_bd->numregistros))
    {
        $registro = $obj_bd->bd_extraer();
        $gru=$registro[0];
        $cod_est=$registro[1];
        $ape_est=($registro[2]); 
        $nom_est=($registro[3]);

        if($aux_gru!=$gru){            
            if(($_REQUEST['sg']=='1')||($aux_gru=="")){
                $num_pag++;
                if($num_pag>0){
                    $objPHPExcel->createSheet($num_pag);
                }
                $objPHPExcel->setActiveSheetIndex($num_pag);
                if($_REQUEST['sg']=='1'){
                    $objPHPExcel->getActiveSheet()->setTitle("(".$gru.")");
                    $objPHPExcel->getActiveSheet()->freezePaneByColumnAndRow(0,($fil_tit2+1));
                }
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

                $serie=$obj_fun->encrypt("listado");
                $objPHPExcel->getActiveSheet()
                ->setCellValue('C1', ($obj_sou->nombre_organizacion))
                ->setCellValue('C2', ($obj_sou->nombre_organizacion2))
                ->setCellValue('C3', ($obj_sou->nombre_organizacion3))
                ->setCellValue('C4', ($lis_mat))
                ->setCellValue('A5', ($titulo))
                ->setCellValue('A7', 'Año')
                ->setCellValue('B7', $ano);
                
                //$objPHPExcel->getActiveSheet()->setCellValue("H1", $sql_gru);
                $ult_car=65;
                
                if($_REQUEST['sg']=='1'){
                    $objPHPExcel->getActiveSheet()
                    ->setCellValue('C7', 'GRUPO')
                    ->setCellValue('D7', $gru);
                    
                    $Col=chr($ult_car);
                    $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil_tit2, 'N°');
                    if($inc!=''){
                        $objPHPExcel->getActiveSheet()->getStyle($Col.$fil_tit1.':'.$Col.$fil_tit2)->applyFromArray($estiloTituloColumnas);
                        //$objPHPExcel->getActiveSheet()->mergeCells($Col.$fil_tit1.':'.$Col.$fil_tit2);
                    }
                }else{
                    $Col=chr($ult_car);
                    $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil_tit2, 'N°');
                    if($inc!=''){
                        $objPHPExcel->getActiveSheet()->getStyle($Col.$fil_tit1.':'.$Col.$fil_tit2)->applyFromArray($estiloTituloColumnas);
                        //$objPHPExcel->getActiveSheet()->mergeCells($Col.$fil_tit1.':'.$Col.$fil_tit2);
                    }
                    $ult_car++;
                    $Col=chr($ult_car);
                    $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil_tit2, 'GRUPO');
                    if($inc!=''){
                        $objPHPExcel->getActiveSheet()->getStyle($Col.$fil_tit1.':'.$Col.$fil_tit2)->applyFromArray($estiloTituloColumnas);
                        //$objPHPExcel->getActiveSheet()->mergeCells($Col.$fil_tit1.':'.$Col.$fil_tit2);
                    }
                }
                $ult_car++;
                $Col=chr($ult_car);
                $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil_tit2, 'CÓDIGO');
                if($inc!=''){
                    $objPHPExcel->getActiveSheet()->getStyle($Col.$fil_tit1.':'.$Col.$fil_tit2)->applyFromArray($estiloTituloColumnas);
                    //$objPHPExcel->getActiveSheet()->mergeCells($Col.$fil_tit1.':'.$Col.$fil_tit2);
                }
                $ult_car++;
                $Col=chr($ult_car);
                $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil_tit2, 'APELLIDOS');
                if($inc!=''){
                    $objPHPExcel->getActiveSheet()->getStyle($Col.$fil_tit1.':'.$Col.$fil_tit2)->applyFromArray($estiloTituloColumnas);
                    //$objPHPExcel->getActiveSheet()->mergeCells($Col.$fil_tit1.':'.$Col.$fil_tit2);
                }
                $ult_car++;
                $Col=chr($ult_car);
                $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil_tit2, 'NOMBRES');
                if($inc!=''){
                    $objPHPExcel->getActiveSheet()->getStyle($Col.$fil_tit1.':'.$Col.$fil_tit2)->applyFromArray($estiloTituloColumnas);
                    //$objPHPExcel->getActiveSheet()->mergeCells($Col.$fil_tit1.':'.$Col.$fil_tit2);
                }
                $j=0;
                if($inc!=''){
                    $ult_tit = $tab_inc[0];
                    $anc_agr = $anc_cam[0];
                    $j=1;
                    $pri_col = $ult_car + 1;
                    $ult_col = $pri_col;
                    while($j<count($tab_inc)){
                        if($tab_inc[$j]==$ult_tit){
                            $ult_col++;
                        }else{
                            switch ($ult_tit) {
                                case 'm10t':
                                    $tit_bus='Estudiante';
                                    break;
                                case 'm11t':
                                    $tit_bus='Responsable de Pagos';
                                    break;
                                case 'm11t_1':
                                    $tit_bus='Acudiente';
                                    break;
                                case 'm12t':
                                    $tit_bus='Padre';
                                    break;
                                case 'm13t':
                                    $tit_bus='Madre';
                                    break;
                                case 'm15t':
                                    $tit_bus='His. Clínica';
                                    break;
                            }
                            $Col=chr($pri_col);
                            $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil_tit1,($tit_bus));
                            if($pri_col!=$ult_col){
                                $objPHPExcel->getActiveSheet()->mergeCells(chr($pri_col).$fil_tit1.':'.chr($ult_col).$fil_tit1);
                                $objPHPExcel->getActiveSheet()->getStyle(chr($pri_col).$fil_tit1.':'.chr($ult_col).$fil_tit1)->applyFromArray($estiloTituloColumnas);
                                
                            }else{
                                 $objPHPExcel->getActiveSheet()->getStyle($Col.$fil_tit1)->applyFromArray($estiloTituloColumnas);
                            }
                            $pri_col = $ult_col + 1;
                            $ult_col = $pri_col;
                            $ult_tit=$tab_inc[$j];
                            $anc_agr=$anc_cam[$j];
                        }
                        $j++;
                    }
                    switch ($ult_tit) {
                        case 'm10t':
                            $tit_bus='Estudiante';
                            break;
                        case 'm11t':
                            $tit_bus='Responsable de Pagos';
                            break;
                        case 'm11t_1':
                            $tit_bus='Acudiente';
                            break;
                        case 'm12t':
                            $tit_bus='Padre';
                            break;
                        case 'm13t':
                            $tit_bus='Madre';
                            break;
                        case 'm15t':
                            $tit_bus='His. Clínica';
                            break;          
                    }
                    $Col=chr($pri_col);
                    $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil_tit1,($tit_bus));
                    if($pri_col!=$ult_col){
                        $objPHPExcel->getActiveSheet()->mergeCells(chr($pri_col).$fil_tit1.':'.chr($ult_col).$fil_tit1);
                        $objPHPExcel->getActiveSheet()->getStyle(chr($pri_col).$fil_tit1.':'.chr($ult_col).$fil_tit1)->applyFromArray($estiloTituloColumnas);
                    }else{
                         $objPHPExcel->getActiveSheet()->getStyle($Col.$fil_tit1)->applyFromArray($estiloTituloColumnas);
                    }
                    
                    for($j=0;$j<count($nom_cam);$j++){
                        $Col=chr(($j+1)+$ult_car);
                        $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil_tit2,($nom_cam[$j]));
                        $objPHPExcel->getActiveSheet()->getStyle($Col.$fil_tit2)->applyFromArray($estiloTituloColumnas);
                    }
                }else{
                    $objPHPExcel->getActiveSheet()->getStyle('A'.$fil_tit1.':'.$Col.$fil_tit2)->applyFromArray($estiloTituloColumnas);
                }
                $Col=chr($j+$ult_car);
                $objPHPExcel->getActiveSheet()->mergeCells('A5:'.$Col.'5');
                $objPHPExcel->getActiveSheet()->getStyle('A5')->applyFromArray($estiloTituloReporte);
                $objPHPExcel->getActiveSheet()->setSharedStyle($estiloSerie, "A6");

                $l=1;
            }
            $aux_gru=$gru;
            
        }
        
        if($inc==''){
            $ult_car=65;
            $fila = ($fil_tit2 + $l);
            $Col=chr($ult_car);
            $objPHPExcel->getActiveSheet()->setCellValue($Col.$fila, $l);
            
            if($_REQUEST['sg']!='1'){
                $ult_car++;
                $Col=chr($ult_car);
                $objPHPExcel->getActiveSheet()->setCellValue($Col.$fila, $gru);
            }
            $ult_car++;
            $Col=chr($ult_car);
            $objPHPExcel->getActiveSheet()->setCellValue($Col.$fila, $cod_est);
            $ult_car++;
            $Col=chr($ult_car);
            $objPHPExcel->getActiveSheet()->setCellValue($Col.$fila, $ape_est);
            $ult_car++;
            $Col=chr($ult_car);
            $objPHPExcel->getActiveSheet()->setCellValue($Col.$fila, $nom_est);
            $l+=1;
        }else{
            $imp_linea=1;
            $mat_col=array();
            for($j=0;$j<count($inc_cam);$j++){
                $mat_tabla=explode("-",$inc_cam[$j]);

                if($mat_tabla[0]=='@edad'){
                    $fec_nac=$registro[5];
                    $edad = $obj_fun->tiempo_transcurrido($fec_nac, $fec, "AM");
                    $mat_col[]=$edad;
                }else{

                    $tabla=explode(".",$mat_tabla[0]);
                    $operador=$ope_cam[$j];
                    if($operador=="-"){
                        $sql="SELECT ".$mat_tabla[0]." FROM ".$tabla[0]." where (cod_est='$cod_est') LIMIT 1";
                    }else{
                        if($mat_tabla[1]==''){
                            $dato_buscar=$bus_cam[$j];
                            if($operador!="contiene"){
                                $sql="SELECT ".$mat_tabla[0]." FROM ".$tabla[0]." where (cod_est='$cod_est') and (".$mat_tabla[0].$operador."'".$dato_buscar."') LIMIT 1";
                            }else{
                                $sql="SELECT ".$mat_tabla[0]." FROM ".$tabla[0]." where (cod_est='$cod_est') and (".$mat_tabla[0]." like '%".$dato_buscar."%') LIMIT 1";
                            }
                        }else{
                            $sql="SELECT ".$mat_tabla[0]." FROM ".$tabla[0]." where (cod_est='$cod_est') LIMIT 1";
                        }
                    }
                    $obj_bd2->bd_consultar($sql);
                    if ($obj_bd2->numregistros==0){
                        if($operador!="-"){
                            $imp_linea=0;
                        }
                        $des_cam="";
                    }else{
                        $registro2 = $obj_bd2->bd_extraer();
                        $des_cam=$mat_tabla[0];
                        if($mat_tabla[1]!=''){
                            $tabla2=explode(".",$mat_tabla[1]);
                            $cam1=$registro2[0];
                            if($operador=="-"){
                                $sql="SELECT ".$mat_tabla[2]." FROM ".$tabla2[0]." where (".$mat_tabla[1]."='$cam1')";
                            }else{
                                $dato_buscar=$bus_cam[$j];
                                if($operador!="contiene"){
                                    $sql="SELECT ".$mat_tabla[2]." FROM ".$tabla2[0]." where (".$mat_tabla[1]."='$cam1') and (".$mat_tabla[2].$operador."'".$dato_buscar."') LIMIT 1";
                                }else{
                                    $sql="SELECT ".$mat_tabla[2]." FROM ".$tabla2[0]." where (".$mat_tabla[1]."='$cam1') and (".$mat_tabla[2]." like '%".$dato_buscar."%') LIMIT 1";
                                }
                            }
                           
                            $obj_bd3->bd_consultar($sql);
                            if ($obj_bd3->numregistros==0){
                                if($operador!="-"){
                                    $imp_linea=0;
                                }
                                $des_cam="";
                            }else{
                                $registro3 = $obj_bd3->bd_extraer();
                                $des_cam=($registro3[0]);
                            }
                        }else{
                            $des_cam=($registro2[0]);
                        }                    
                    }
                    $mat_col[]=$des_cam;
                }
            }
            if($imp_linea==1){
                $ult_car=65;
                $fila = ($fil_tit2 + $l);
                $Col=chr($ult_car);
                $objPHPExcel->getActiveSheet()->setCellValue($Col.$fila, $l);
                
                if($_REQUEST['sg']!='1'){
                    $ult_car++;
                    $Col=chr($ult_car);
                    $objPHPExcel->getActiveSheet()->setCellValue($Col.$fila, $gru);
                }
                $ult_car++;
                $Col=chr($ult_car);
                $objPHPExcel->getActiveSheet()->setCellValue($Col.$fila, $cod_est);
                $ult_car++;
                $Col=chr($ult_car);
                $objPHPExcel->getActiveSheet()->setCellValue($Col.$fila, $ape_est);
                $ult_car++;
                $Col=chr($ult_car);
                $objPHPExcel->getActiveSheet()->setCellValue($Col.$fila, $nom_est);
                
                for($j=0;$j<count($mat_col);$j++){
                    $ult_car++;
                    $Col=chr($ult_car);
                    $objPHPExcel->getActiveSheet()->setCellValue($Col.$fila, $mat_col[$j]);
                }
                $l+=1;
            }
        }
        $i+=1;          
    }
}

PHPExcel_Shared_Font::setAutoSizeMethod(PHPExcel_Shared_Font::AUTOSIZE_METHOD_EXACT);
// Iterating all the sheets
/** @var PHPExcel_Worksheet $sheet */
foreach ($objPHPExcel->getAllSheets() as $sheet) {
    // Iterating through all the columns
    // The after Z column problem is solved by using numeric columns; thanks to the columnIndexFromString method
    for ($col = 0; $col <= PHPExcel_Cell::columnIndexFromString($sheet->getHighestDataColumn()); $col++) {
        $sheet->getColumnDimensionByColumn($col)->setAutoSize(true);
    }
}
 
$objPHPExcel->setActiveSheetIndex(0);
if($titulo==""){
    $nombre_archivo="Listado_".$ano.".xlsx";
}else{
    $nombre_archivo=$titulo.".xlsx";
}
header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
header("Content-Disposition: attachment;filename=$nombre_archivo");
header("Cache-Control: max-age=0");

$objWriter=PHPExcel_IOFactory::createWriter($objPHPExcel,"Excel2007");
$objWriter->save('php://output');        

?>