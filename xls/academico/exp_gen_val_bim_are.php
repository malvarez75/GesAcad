<?php
@session_start();
require('../../class_'.$_SESSION['ie'].'/sources.php');
require ("../../class/data.php");
require ("../../class/functions.php");

$obj_sou= new sources();
$obj_fun= new functions();

@session_start();
$ano=$_SESSION['ano_lec'];
$ced=$_SESSION['ced_pro'];

$var_cp=explode(";",$_REQUEST['cp']);

$per=$var_cp[0];
$gru=$var_cp[1];
$per_act=$obj_sou->buscar_periodo();

require_once "../excel/Classes/PHPExcel.php";
$objPHPExcel = new PHPExcel();

//Informacion del excel
$objPHPExcel->getProperties()
    ->setCreator($obj_sou->dominio)
    ->setLastModifiedBy($obj_sou->dominio)
    ->setTitle("Resultados consolidados de período por área")
    ->setSubject("Coordinacion Academica")
    ->setDescription("Documento generado con PHPExcel")
    ->setKeywords("consolidado área")
    ->setCategory("coordinacion");

date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());
$hor=date('h:i', time());

$estiloTituloReporte = array(
'font' => array(
    'name'      => 'Calibri',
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
    'name'      => 'Calibri',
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
    'name'      => 'Calibri',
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

$estiloTituloColumnas2 = array(
'font' => array(
    'name'      => 'Calibri',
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
    'rotation' => 90,
    'wrap' => false
)
);

$estiloTituloConvenciones = array(
'font' => array(
    'name'      => 'Calibri',
    'bold'      => true,
    'italic'    => false,
    'strike'    => false,
    'size' =>8,
    'color'     => array(
        'rgb' => 'FFFFFF'
    )
),
'fill' => array(
  'type'  => PHPExcel_Style_Fill::FILL_SOLID,
  'color' => array(
        'rgb' => '000000')
),
'borders' => array(
    'allborders' => array(
        'style' => PHPExcel_Style_Border::BORDER_DOUBLE ,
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

$estiloConvenciones = array(
'font' => array(
    'name'      => 'Calibri',
    'bold'      => false,
    'italic'    => false,
    'strike'    => false,
    'size' =>8,
    'color'     => array(
        'rgb' => '000000'
    )
),
'fill' => array(
  'type'  => PHPExcel_Style_Fill::FILL_SOLID,
  'color' => array(
        'rgb' => 'CEE7FF')
),
'borders' => array(
    'outline' => array(
        'style' => PHPExcel_Style_Border::BORDER_DOUBLE ,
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
    'name'      => 'Calibri',
    'bold'      => false,
    'italic'    => false,
    'strike'    => false,
    'size' =>10
),
'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN ,
      'color' => array(
              'rgb' => '000000'
            )
        )
    )
);

$estiloinformacion2 = array(
'font' => array(
    'name'      => 'Calibri',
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
        'rgb' => 'BFFFBF')
),
'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN ,
      'color' => array(
              'rgb' => '000000'
            )
        )
    )
);

$estiloConvencionesCompleto = array(
'font' => array(
    'name'      => 'Calibri',
    'bold'      => false,
    'italic'    => false,
    'strike'    => false,
    'size' =>8,
    'color'     => array(
        'rgb' => '000000'
    )
),
'fill' => array(
  'type'  => PHPExcel_Style_Fill::FILL_SOLID,
  'color' => array(
        'rgb' => '8DB4E2')
),
'borders' => array(
    'outline' => array(
        'style' => PHPExcel_Style_Border::BORDER_DOUBLE ,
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

$estiloConvencionesIncompleto = array(
'font' => array(
    'name'      => 'Calibri',
    'bold'      => false,
    'italic'    => false,
    'strike'    => false,
    'size' =>8,
    'color'     => array(
        'rgb' => '000000'
    )
),
'fill' => array(
  'type'  => PHPExcel_Style_Fill::FILL_SOLID,
  'color' => array(
        'rgb' => 'FFFF00')
),
'borders' => array(
    'outline' => array(
        'style' => PHPExcel_Style_Border::BORDER_DOUBLE ,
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

$estiloCompleto = array(
'font' => array(
    'name'      => 'Calibri',
    'bold'      => false,
    'italic'    => false,
    'strike'    => false,
    'size' =>10,
    'color'     => array(
        'rgb' => '8DB4E2'
    )
),
'fill' => array(
  'type'  => PHPExcel_Style_Fill::FILL_SOLID,
  'color' => array(
        'rgb' => '8DB4E2')
),
'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN ,
      'color' => array(
              'rgb' => '000000'
            )
        )
    )
);
$estiloIncompleto = array(
'font' => array(
    'name'      => 'Calibri',
    'bold'      => false,
    'italic'    => false,
    'strike'    => false,
    'size' =>10,
    'color'     => array(
        'rgb' => 'FFFF00'
    )
),
'fill' => array(
  'type'  => PHPExcel_Style_Fill::FILL_SOLID,
  'color' => array(
        'rgb' => 'FFFF00')
),
'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN ,
      'color' => array(
              'rgb' => '000000'
            )
        )
    )
);

$objConditional2 = new PHPExcel_Style_Conditional();
$objConditional2->setConditionType(PHPExcel_Style_Conditional::CONDITION_CELLIS)
                ->setOperatorType(PHPExcel_Style_Conditional::OPERATOR_LESSTHAN)
                ->addCondition(($_SESSION['des_baj']+0.1));
$objConditional2->getStyle()->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
$objConditional2->getStyle()->getFill()->getEndColor()->setRGB('FFC7CE');
$objConditional2->getStyle()->getFont()->getColor()->setARGB(PHPExcel_Style_Color::COLOR_RED);
$objConditional2->getStyle()->getFont()->setItalic(true);
$objConditional2->getStyle()->getFont()->setBold(true);

$tituloReporte='CONDENSADO DE VALORACIONES POR ÁREA '.$ano;

$obj_bd = new data ();
$obj_bd1 = new data ();
$obj_bd2 = new data ();
$obj_bd3 = new data ();
$obj_bd4 = new data ();
$obj_bd4->bd_base_gen();
$obj_bd5 = new data ();

$mat_gru=explode("-",$gru);

$val_niv=0;

$obj_bd3->bd_consultar("SELECT * FROM m08t WHERE (per='$per')");
if ($obj_bd3->numregistros > 0){
    $rea_cie="1";
    $i=0;
    $ver_excel_are=1;
    $fil=1;
    while($i<$obj_bd3->numregistros){
        $r=$obj_bd3->bd_extraer();
        if($r['rea_cie_asi']!="1"){
            $ver_excel_are=0;
            $objPHPExcel->getActiveSheet()->setCellValue("A".$fil,"Debe solicitar el condensado de asignaturas del grado : ".$r['gru']);
            $fil++;
        }
        if($r['rea_cie_are']!="1"){
            $ver_excel_are=0;
            $objPHPExcel->getActiveSheet()->setCellValue("A".$fil,"Debe solicitar el condensado de áreas del grado : ".$r['gru']);
            $fil++;
        }
        $i++;
    }
}
if($ver_excel_are==1){
    $obj_bd4->bd_consultar("SELECT * FROM m27t order by val"); //where (val>='".$li."') and (val<='".$ls."')
    if ($obj_bd4->numregistros > 0){
        $n=0;
        $h=0;
        while($n<$obj_bd4->numregistros){
            $reg_niv = $obj_bd4->bd_extraer();
            $val=$reg_niv['val'];
            if($val<0){
                $niv="_".abs($val);
            }else{
                if($val>=0){
                    $niv=$val;
                }
            }

            $obj_bd3->bd_consultar("SELECT gru FROM m03t where (niv='".$reg_niv['val']."') order by CAST(niv AS SIGNED), gru");
            if ($obj_bd3->numregistros > 0){
                $g=0;
                while($g<$obj_bd3->numregistros){
                    $reg_gru = $obj_bd3->bd_extraer();
                    $gru = $reg_gru['gru'];
                    if($h>0){
                         $objPHPExcel->createSheet();
                    }
                    $objPHPExcel->setActiveSheetIndex($h);
                    $objPHPExcel->getActiveSheet()->setTitle($gru);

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

                    $t='GRADO: ';
                    $t.=$gru;
                    $t.=' Período: ';
                    if($per==5){
                        $t.=" Final del Año";
                    }else{
                        $t.=$per;
                    }

                    $objPHPExcel->getActiveSheet()->setShowGridlines(true);
                    $objPHPExcel->getActiveSheet()
                        ->setCellValue('B1', $obj_sou->nombre_organizacion)
                        ->setCellValue('B2', $obj_sou->nombre_organizacion2)
                        ->setCellValue('B3', $obj_sou->nombre_organizacion3)
                        ->setCellValue('B4', $tituloReporte)
                        ->setCellValue('B5', $t);
                    $objPHPExcel->getActiveSheet()->mergeCells("B1:M1");
                    $objPHPExcel->getActiveSheet()->mergeCells("B2:M2");
                    $objPHPExcel->getActiveSheet()->mergeCells("B3:M3");
                    $objPHPExcel->getActiveSheet()->mergeCells("B4:M4");
                    $objPHPExcel->getActiveSheet()->mergeCells("B5:M5");

                    $objPHPExcel->getActiveSheet()->getStyle('A1:M5')->applyFromArray($estiloTituloReporte);

                    $rea_cie_are="";
                    $rea_cie_asi="";

                    $obj_bd->bd_consultar("SELECT * FROM m08t WHERE (per='$per') and (gru='$gru')","No");
                    if ($obj_bd->numregistros > 0){
                        $registro3 = $obj_bd->bd_extraer();
                        $rea_cie_are=$registro3['rea_cie_are'];
                        $rea_cie_asi=$registro3['rea_cie_asi'];
                    }else{
                        if($coo!="1"){
                            $rea_cie_are="NO";
                            $rea_cie_asi="NO";
                        }
                    }
                    if($rea_cie_are=="1"){
                        $consulta="SELECT gru, m04t.cod, m04t.des, m04t.cal_pro FROM (v17t_".$per." INNER JOIN m04t ON v17t_".$per.".cod_are=m04t.cod) WHERE (gru='$gru') GROUP BY gru, m04t.cod, m04t.des, m04t.cal_pro ORDER BY m04t.cod";
                        $obj_bd->bd_consultar("SELECT gru, m04t.cod, m04t.des, m04t.cal_pro FROM (v17t_".$per." INNER JOIN m04t ON v17t_".$per.".cod_are=m04t.cod) WHERE (gru='$gru') GROUP BY gru, m04t.cod, m04t.des, m04t.cal_pro ORDER BY m04t.cod","No");
                    }else{
                        $condicion = "gru='$gru'";
                        $obj_bd->bd_eliminar_cond('v29t_'.$per,$condicion,"No");

                        if($rea_cie_asi=="1"){
                            $consulta="SELECT gru, m04t.cod, m04t.des, m04t.cal_pro, cod_asi, m05t.des, m05t.n".$niv."  FROM ((v16t_".$per." INNER JOIN m05t ON v16t_".$per.".cod_asi=m05t.cod) INNER JOIN m04t ON m04t.cod=m05t.cod_are) WHERE (gru='$gru') GROUP BY gru, m04t.cod, m04t.des, cod_asi, m05t.des, m05t.n".$niv." ORDER BY m04t.cod, m05t.cod";
                            $obj_bd->bd_consultar("SELECT gru, m04t.cod, m04t.des, m04t.cal_pro, cod_asi, m05t.des, m05t.n".$niv."  FROM ((v16t_".$per." INNER JOIN m05t ON v16t_".$per.".cod_asi=m05t.cod) INNER JOIN m04t ON m04t.cod=m05t.cod_are) WHERE (gru='$gru') GROUP BY gru, m04t.cod, m04t.des, m04t.cal_pro, cod_asi, m05t.des, m05t.n".$niv." ORDER BY m04t.cod, m05t.cod","No");
                        }else{
                            $consulta="SELECT gru, m04t.cod, m04t.des, m04t.cal_pro, cod_asi, m05t.des, m05t.n".$niv." FROM ((v10t_".$per." INNER JOIN m05t ON v10t_".$per.".cod_asi=m05t.cod) INNER JOIN m04t ON m04t.cod=m05t.cod_are) WHERE (gru='$gru') GROUP BY gru, m04t.cod, m04t.des, m04t.cal_pro, cod_asi, m05t.des, m05t.n".$niv." ORDER BY m04t.cod, m05t.cod";
                            $obj_bd->bd_consultar("SELECT gru, m04t.cod, m04t.des, m04t.cal_pro, cod_asi, m05t.des, m05t.n".$niv." FROM ((v10t_".$per." INNER JOIN m05t ON v10t_".$per.".cod_asi=m05t.cod) INNER JOIN m04t ON m04t.cod=m05t.cod_are) WHERE (gru='$gru') GROUP BY gru, m04t.cod, m04t.des, m04t.cal_pro, cod_asi, m05t.des, m05t.n".$niv." ORDER BY m04t.cod, m05t.cod","No");
                        }       
                    }
                    $mat_are = array();
                    $mat_des_are = array();
                    $mat_por = array();
                    $mat_val_des = array();
                    $mat_are_cal_pro = array();
                    $mat_ih = array();
                    if ($obj_bd->numregistros>0)
                    {           
                        $i1=0;  //indice de los registros
                        $j1=-1;  //indice del área
                        $k1=0;  //indice de la asignatura
                        $aux_are="";
                        while($i1<$obj_bd->numregistros){
                            $registro5 = $obj_bd->bd_extraer();
                            if($aux_are!=$registro5[1]){
                                $aux_are=$registro5[1];
                                $j1++;
                                $mat_are[$j1]=$registro5[1];
                                $mat_des_are[$j1]=substr(($registro5[2]),0,22);
                                $mat_val_des[$j1]=array(0,0,0,0);
                                $mat_por[$j1]=0;
                                $mat_are_cal_pro[$j1]=$registro5[3];
                                $k1=0;
                            }
                            if(($rea_cie_are!="1") and ($per!="5")){
                                $mat_asi[$j1][$k1]=$registro5[4];
                                $mat_des_asi[$j1][$k1]=substr(($registro5[5]),0,22);
                                $mat_ih[$j1][$k1]=$registro5[6];
                                $k1++;
                            }
                            $i1++;
                        }
                        $j1++;
                        $mat_val_des[$j1]=array(0,0,0,0);
                    }

                    $titulosColumnas = array();
                    $titulosColumnas[] = 'N°';
                    $titulosColumnas[] = 'CÓDIGO';
                    $titulosColumnas[] = 'NOMBRE';
                    for($i2=0;$i2<count($mat_are);$i2++){ 
                        $var_mat=explode(" ",$mat_des_are[$i2]);
                        $des_mat="";
                        $n_des=0;
                        $i_des=0;
                        while($i_des<count($var_mat)){
                            if($n_des<2){
                                if(strlen($var_mat[$i_des])>2){
                                    $des_mat.=substr($var_mat[$i_des],0,3)."_";
                                    $n_des++;
                                }
                            }
                            $i_des++;
                        }
                        if(strlen($des_mat)>0){
                            $des_mat=substr($des_mat,0,strlen($des_mat)-1);
                        }

                        $titulosColumnas[] = $des_mat;
                    }
                    $titulosColumnas[] = "Prom";
                    $titulosColumnas[] = "Puesto";
                    $pr="";
                    $i = 65;
                    $fil=7;
                    $ult_col="";
                    $ult_mes="";
                    for($j=0; $j < (count($titulosColumnas)); $j++){
                        $Col=chr($i);
                        $Col=$pr.$Col;
                        if($j<=2){
                            $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $titulosColumnas[$j]);
                            $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
                        }else{
                            $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $titulosColumnas[$j]);
                            $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
                        }
                        $i++;
                        if(strpos($Col,"Z")!==false){
                            if($pr==""){
                                $pr="A";
                            }else{
                                $pr=chr(ord($pr) + 1);
                            }
                            $i=65;  
                        }
                        $ult_col=$Col;
                    }
                    $objPHPExcel->getActiveSheet()->getStyle('A7:C7')->applyFromArray($estiloTituloColumnas);
                    $objPHPExcel->getActiveSheet()->getStyle('D7:'.$ult_col.'7')->applyFromArray($estiloTituloColumnas2);

                    if($rea_cie_asi=="1"){
                        if($per==5){
                            $abierto=false;
                            $nper=1;
                            while(($abierto==false) and $nper<=4){
                                $obj_bd->bd_consultar("SELECT * FROM m08t WHERE (per='$nper') and (gru='$gru')","false");
                                if ($obj_bd->numregistros > 0){
                                    $registro3 = $obj_bd->bd_extraer();
                                    if($registro3['rea_cie_are']==""){
                                        $abierto=true;
                                    }else{
                                        $nper++;
                                    }
                                }
                            }
                            if(($abierto==true)and($nper<=4)){
                                $t="Por favor, solicite primero el condensado de áreas de este grupo para el período ".$nper."°";
                                $fil++;
                                $objPHPExcel->getActiveSheet()->setCellValue('A'.$fil,  $t);
                                goto salir;
                            }
                        }
                        if($rea_cie_are!="1"){
                            if(($per==$per_act)||($per==5)){
                                $obj_bd->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (gru='$gru') and (mat='1') and (can='') order by ape_est, nom_est","No");
                            }else{
                                if($rea_cie_asi=="1"){
                                    $consulta="Select cod_est from v16t_".$per." where (gru='$gru')  group by cod_est";
                                }else{
                                    $consulta="Select cod_est from v10t_".$per." where (gru='$gru')  group by cod_est";
                                }
                                $obj_bd->bd_consultar($consulta,"No");
                                if ($obj_bd->numregistros > 0)
                                {
                                    $i=1;
                                    $listado=array();
                                    while ($i<=$obj_bd->numregistros){
                                        $registro = $obj_bd->bd_extraer();
                                        $cod_est=($registro['cod_est']);
                                        $obj_bd1->bd_consultar("Select cod_est, ape_est, nom_est from m10t where cod_est='$cod_est' LIMIT 1","No");
                                        if ($obj_bd1->numregistros > 0)
                                        {
                                            $registro1 = $obj_bd1->bd_extraer();
                                            $listado[]=$registro1;
                                        }
                                        $i++;
                                    }
                                    /*SE DEBE BUSCAR SI HAY NOTAS EN v30t para agregar la nota de los estudiantes faltantes*/
                                    $consulta="Select cod_est from v30t_".$per." where (gru='$gru') and (val_not!='') group by cod_est";
                                    $obj_bd->bd_consultar($consulta,"No");
                                    if ($obj_bd->numregistros > 0)
                                    {
                                        $i=1;
                                        while ($i<=$obj_bd->numregistros){
                                            $registro = $obj_bd->bd_extraer();
                                            $cod_est=($registro['cod_est']);

                                            $encontrado=0;
                                            $fil=0;
                                            while(($encontrado==0)&&($fil<count($listado))){
                                                if($listado[$fil][0]==$cod_est){
                                                    $encontrado=1;
                                                }
                                                $fil++;
                                            }
                                            if($encontrado==0){
                                                $obj_bd1->bd_consultar("Select cod_est, ape_est, nom_est from m10t where cod_est='$cod_est' LIMIT 1","No");
                                                if ($obj_bd1->numregistros > 0)
                                                {
                                                    $registro1 = $obj_bd1->bd_extraer();
                                                    $listado[]=$registro1;
                                                }   
                                            }
                                            $i++;
                                        }
                                    }
                                    $obj_bd->numregistros=count($listado);
                                    if(count($listado)>0)
                                    {
                                        foreach ($listado as $key => $fila) 
                                        {
                                          $vector1[$key]  = $obj_fun->quitar_tildes($fila[1]); // columna de primera ordenacion
                                          $vector2[$key]  = $obj_fun->quitar_tildes($fila[2]); // columna de segunda ordenación
                                        }
                                        array_multisort($vector1, SORT_ASC,$vector2, SORT_ASC, $listado);
                                    }
                                }
                            }
                            if ($obj_bd->numregistros>0)
                            {
                                
                                $i_est=0; //recorre todos los estudiantes
                                $fondo=false;
                                $est=1;
                                $num_est=$obj_bd->numregistros;
                                while ($i_est<($obj_bd->numregistros))
                                {
                                    if(($per==$per_act)||($per==5)){
                                        $registro=$obj_bd->bd_extraer();
                                    }else{
                                        $registro=$listado[$i_est];
                                    }
                                    $cod_est=$registro[0];
                                    $ape_est=($registro[1]); 
                                    $nom_est=($registro[2]); 

                                    $cp=array();

                                    $cp[]=$gru;
                                    $cp[]=$cod_est;
                                    $cp[]=$registro[1].' '.$registro[2];
                                    
                                    $sp=0;
                                    $sp_pue=0;
                                    $n_a=0;         
                                    for($j=0;$j<count($mat_are);$j++){
                                        $cod_are=$mat_are[$j];
                                        
                                        $pro_pon=0;
                                        $pro_pon_pue=0;
                                        $tot_hor=0;
                                        $def_are=0;
                                        $def_are_pue=0;
                                        
                                        if($per==5){
                                            $acu=0;
                                            $tot_not=0;
                                            for($i1=1;$i1<=4;$i1++){
                                                $obj_bd1->bd_consultar("SELECT cod_est, val_not, por_acu FROM v17t_".$i1." WHERE (cod_are='$cod_are') and (cod_est='{$cod_est}') and (val_not<>'')","No");
                                                if ($obj_bd1->numregistros > 0){
                                                    $registro2=$obj_bd1->bd_extraer();
                                                    $val_not=($registro2["val_not"]);
                                                    $acu+=$val_not;
                                                    $tot_not++;
                                                }
                                            }
                                            if($tot_not!=0){
                                                $def_are=$obj_fun->redondear($acu/$tot_not,1);
                                                $def_are_pue=$obj_fun->redondear($acu/$tot_not,5);
                                                if($def_are<=$_SESSION['des_baj']){
                                                    $mat_val_des[$j][0]++;
                                                }else{
                                                    if($def_are<=$_SESSION['des_bas']){
                                                        $mat_val_des[$j][1]++;
                                                    }else{
                                                        if($def_are<=$_SESSION['des_alt']){
                                                            $mat_val_des[$j][2]++;
                                                        }else{
                                                            if($def_are<=$_SESSION['des_sup']){
                                                                $mat_val_des[$j][3]++;
                                                            }
                                                        }
                                                    }
                                                }
                                                
                                                $obj_bd1->bd_consultar("SELECT * FROM v17t_5 WHERE (cod_are='{$mat_are[$j]}') and (cod_est='{$cod_est}')","No");
                                                if ($obj_bd1->numregistros == 0){
                                                    
                                                    $campos = "ced_mae, cod_are, gru, cod_est, val_not, por_acu, fec_cre, hor_cre, pro_pue";
                                                    $valores = "'$ced_mae','{$mat_are[$j]}','$gru','{$cod_est}','{$def_are}','{$mat_por[$j]}','$fec','$hor','$def_are_pue'";
                                                    $obj_bd1->bd_insertar('v17t_5',$campos,$valores,"No");
                                                }else{
                                                    
                                                    $condicion = "(cod_are='{$mat_are[$j]}') and (cod_est='{$cod_est}')";
                                                    $valores = "val_not='{$def_are}', por_acu='{$mat_por[$j]}', pro_pue='$def_are_pue'";
                                                    $obj_bd1->bd_modificar_cond('v17t_5',$valores,$condicion,"No");
                                                }
                                            }else{
                                                $def_are=0;
                                                $def_are_pue=0;
                                            }
                                        }else{
                                            for($k=0;$k<count($mat_asi[$j]);$k++){
                                                $cod_asi=$mat_asi[$j][$k];
                                                $ih=$mat_ih[$j][$k];

                                                $tpor=0;
                                                $obj_bd1->bd_consultar("SELECT cod_est, val_not, por_acu FROM (v30t_".$per.") WHERE (cod_asi='{$cod_asi}') and (cod_est='{$cod_est}') and (val_not<>'')","false");
                                                if ($obj_bd1->numregistros > 0){
                                                    $registro2=$obj_bd1->bd_extraer();
                                                    $val_not=($registro2["val_not"]);
                                                    $por=$registro2["por_acu"];
                                                    $tpor+=$por;
                                                    if($tpor>$mat_por[$j]){
                                                        $mat_por[$j]=$tpor;
                                                    }
                                                    $p=$val_not;
                                                    $pro_pon += $obj_fun->redondear($p * $ih,1);
                                                    $pro_pon_pue += $obj_fun->redondear($p * $ih,5);
                                                    $tot_hor+=$mat_ih[$j][$k];
                                                }else{
                                                    $obj_bd1->bd_consultar("SELECT cod_est, val_not, por_acu FROM v16t_".$per." WHERE (cod_asi='{$cod_asi}') and (cod_est='{$cod_est}') and (val_not<>'')","No");
                                                    if ($obj_bd1->numregistros > 0){
                                                        $registro2=$obj_bd1->bd_extraer();
                                                        $val_not=($registro2["val_not"]);
                                                        if($val_not!=""){
                                                            $tpor=($registro2["por_acu"]);
                                                            if($tpor>$mat_por[$j]){
                                                                $mat_por[$j]=$tpor;
                                                            }
                                                            $p=$val_not;
                                                            $pro_pon += $obj_fun->redondear($p * $ih,1);
                                                            $pro_pon_pue += $obj_fun->redondear($p * $ih,5);
                                                            $tot_hor+=$mat_ih[$j][$k];
                                                        }
                                                    }else{
                                                        $p=0;
                                                    }
                                                }
                                            }
                                            if($tot_hor>0){
                                                $def_are=$obj_fun->redondear($pro_pon/$tot_hor,1);
                                                $def_are_pue=$obj_fun->redondear($pro_pon_pue/$tot_hor,5);
                                                $obj_bd1->bd_consultar("SELECT * FROM v17t_".$per." WHERE (cod_are='{$mat_are[$j]}') and (cod_est='{$cod_est}')","No");
                                                if ($obj_bd1->numregistros == 0){
                                                    $campos = "ced_mae, cod_are, gru, cod_est, val_not, por_acu, fec_cre, hor_cre, pro_pue";
                                                    $valores = "'$ced_mae','{$mat_are[$j]}','$gru','{$cod_est}','{$def_are}','{$mat_por[$j]}','$fec','$hor','$def_are_pue'";
                                                    $obj_bd1->bd_insertar('v17t_'.$per,$campos,$valores,"No");
                                                }else{
                                                    $condicion = "(cod_are='{$mat_are[$j]}') and (cod_est='{$cod_est}')";
                                                    $valores = "val_not='{$def_are}', por_acu='{$mat_por[$j]}', pro_pue='$def_are_pue'";
                                                    $obj_bd1->bd_modificar_cond('v17t_'.$per,$valores,$condicion,"No");
                                                }
                                            }else{
                                                $def_are=0;
                                                $def_are_pue=0;
                                            }
                                        }
                                        if($mat_are_cal_pro[$j]=='1'){
                                            $sp+=$def_are;
                                            $sp_pue+=$def_are_pue;
                                            $n_a++;
                                        }
                                    }
                                    $pro=0;
                                    $pro_pue=0;
                                    if($n_a>0){
                                        $pro=$obj_fun->redondear($sp/$n_a,1);
                                        $pro_pue=$obj_fun->redondear($sp_pue/$n_a,5);
                                    }
                                    $cp[]=$pro;
                                    $cp[]=$pro_pue;
                                    $i_est++;
                                    $est++;

                                    if($rea_cie_are!="1"){
                                        $campos = "gru, cod_est, nom_est, pro, pro_pue";
                                        $valores = "'{$cp[0]}','{$cp[1]}','{$cp[2]}','{$cp[3]}','{$cp[4]}'";
                                        $obj_bd1->bd_insertar('v29t_'.$per,$campos,$valores,"No");
                                    }
                                }
                            }
                            $est++;
                            if($rea_cie_are!="1"){
                                $obj_bd1->bd_consultar("SELECT * FROM m08t WHERE (per='$per') and (gru='$gru')","No");
                                if ($obj_bd1->numregistros > 0){
                                    $condicion="(per='$per') and (gru='$gru')";
                                    $valores="fec_cie='$fec', hor_cie='$hor', rea_cie_are='1'";
                                    $obj_bd1->bd_modificar_cond('m08t',$valores,$condicion,"No");
                                    $rea_cie_are="1";
                                }
                                
                                $obj_bd1->bd_consultar("SELECT * FROM v29t_".$per." WHERE (gru='$gru') ORDER BY pro_pue DESC","No");
                                if ($obj_bd1->numregistros > 0){
                                    $i=1;
                                    $ult_pro=0;
                                    $num=0;
                                    while($i<=$obj_bd1->numregistros){
                                        $registro3=$obj_bd1->bd_extraer();
                                        $pro_pue=$registro3['pro_pue'];
                                        $cod_est=$registro3['cod_est'];

                                        if($pro_pue!=$ult_pro){
                                            $ult_pro=$pro_pue;
                                            $num++;
                                        }

                                        $condicion="(cod_est='$cod_est') and (gru='$gru')";
                                        $valores="num='$num'";
                                        $obj_bd2->bd_modificar_cond("v29t_".$per,$valores,$condicion,"No");

                                        $i++;
                                    }
                                }
                            }
                        }
                        if($rea_cie_are=="1"){
                            if(($per==$per_act)||($per==5)){
                                $obj_bd->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (gru='$gru') and (mat='1') and (can='') order by ape_est, nom_est", "No");
                            }else{
                                $listado = array();
                                if($rea_cie_asi=="1"){
                                    $consulta="Select cod_est from v16t_".$per." where (gru='$gru')  group by cod_est";
                                }else{
                                    $consulta="Select cod_est from v10t_".$per." where (gru='$gru')  group by cod_est";
                                }
                                $obj_bd->bd_consultar($consulta,"No");
                                if ($obj_bd->numregistros > 0)
                                {
                                    $i=1;
                                    while ($i<=$obj_bd->numregistros){
                                        $registro = $obj_bd->bd_extraer();
                                        $cod_est=($registro['cod_est']);
                                        $obj_bd1->bd_consultar("Select cod_est, ape_est, nom_est from m10t where cod_est='$cod_est' LIMIT 1", "No");
                                        if ($obj_bd1->numregistros > 0)
                                        {
                                            $registro1 = $obj_bd1->bd_extraer();
                                            $listado[]=$registro1;
                                        }   
                                        $i++;
                                    }
                                    
                                    /*SE DEBE BUSCAR SI HAY NOTAS EN v30t para agregar la nota de los estudiantes faltantes*/
                                    $consulta="Select cod_est from v30t_".$per." where (gru='$gru') and (val_not!='') group by cod_est";
                                    $obj_bd->bd_consultar($consulta,"No");
                                    if ($obj_bd->numregistros > 0)
                                    {
                                        $i=1;
                                        while ($i<=$obj_bd->numregistros){
                                            $registro = $obj_bd->bd_extraer();
                                            $cod_est=($registro['cod_est']);

                                            $encontrado=0;
                                            $fil=0;
                                            while(($encontrado==0)&&($fil<count($listado))){
                                                if($listado[$fil][0]==$cod_est){
                                                    $encontrado=1;
                                                }
                                                $fil++;
                                            }
                                            if($encontrado==0){
                                                $obj_bd1->bd_consultar("Select cod_est, ape_est, nom_est from m10t where cod_est='$cod_est' LIMIT 1","No");
                                                if ($obj_bd1->numregistros > 0)
                                                {
                                                    $registro1 = $obj_bd1->bd_extraer();
                                                    $listado[]=$registro1;
                                                }   
                                            }
                                            $i++;
                                        }
                                    }

                                    $obj_bd->numregistros=count($listado);
                                    if(count($listado)>0)
                                    {
                                        foreach ($listado as $key => $fila) 
                                        {
                                          $vector1[$key]  = $obj_fun->quitar_tildes($fila[1]); // columna de primera ordenacion
                                          $vector2[$key]  = $obj_fun->quitar_tildes($fila[2]); // columna de segunda ordenación
                                        }
                                        array_multisort($vector1, SORT_ASC,$vector2, SORT_ASC, $listado);
                                    }
                                }
                            }
                            if ($obj_bd->numregistros>0){
                                $i_est=0;
                                $fil=7;
                                $num_est=$obj_bd->numregistros;
                                
                                while ($i_est<$obj_bd->numregistros){
                                    
                                    if(($per==$per_act)||($per==5)){
                                        $registro=$obj_bd->bd_extraer();
                                    }else{
                                        $registro=$listado[$i_est];
                                    }
                                    $cod_est=$registro[0];
                                    $ape_est=($registro[1]); 
                                    $nom_est=($registro[2]);

                                    $cp=array();

                                    $cp[]=$gru;
                                    $cp[]=$cod_est;
                                    $cp[]=$registro[1].' '.$registro[2];

                                    $campo = array();
                                        
                                    $campo[]=($i_est+1);
                                    $campo[]=$cod_est;
                                    $campo[]=$ape_est.' '.$nom_est;

                                    $sp=0;
                                    $n_a=0;         
                                    for($j=0;$j<count($mat_are);$j++){
                                        $cod_are=$mat_are[$j];
                                        
                                        $pro_pon=0;
                                        $tot_hor=0;
                                        $def_are=0;
                                        if($rea_cie_are=="1"){
                                            $obj_bd1->bd_consultar("SELECT cod_est, val_not, por_acu FROM v19t WHERE (cod_are='$cod_are') and (cod_est='{$cod_est}') and (val_not<>'0')","No");
                                            if ($obj_bd1->numregistros > 0){
                                                if($_SESSION['rec_asi']=='1'){
                                                    $ss1=0;
                                                    $nh=0;
                                                    $obj_bd2->bd_consultar("SELECT cod, m05t.n".$niv." FROM m05t WHERE (cod_are='$cod_are') and (m05t.n".$niv."!='0')","No");
                                                    if ($obj_bd2->numregistros > 0){
                                                        $k2=0;
                                                        while ($k2<($obj_bd2->numregistros)){
                                                            $registro3=$obj_bd2->bd_extraer();
                                                            $cod_asi = $registro3[cod];
                                                            $nh+=$registro3[1];
                                                            $obj_bd5->bd_consultar("SELECT cod_est, val_not, por_acu FROM v19t WHERE (cod_asi='$cod_asi') and (cod_est='{$cod_est}') and (val_not<>'0')","No");
                                                            if ($obj_bd5->numregistros > 0){
                                                                $registro2=$obj_bd5->bd_extraer();
                                                                $val_not=($registro2["val_not"]);
                                                            }else{
                                                                $obj_bd5->bd_consultar("SELECT cod_est, val_not, por_acu FROM v16t_".$per." WHERE (cod_asi='$cod_asi') and (cod_est='{$cod_est}') and (val_not<>'0')","No");
                                                                if ($obj_bd5->numregistros > 0){
                                                                    $registro2=$obj_bd5->bd_extraer();
                                                                    $val_not=($registro2["val_not"]);
                                                                }
                                                            }
                                                            $ss1+=($val_not*$registro3[1]);
                                                            $k2++;
                                                        }
                                                    }
                                                    if($nh!=0){
                                                        $val_not=$obj_fun->redondear($ss1/$nh,1);
                                                        $def_are=$val_not;
                                                        if($def_are<=$_SESSION['des_baj']){
                                                            $mat_val_des[$j][0]++;
                                                        }else{
                                                            if($def_are<=$_SESSION['des_bas']){
                                                                $mat_val_des[$j][1]++;
                                                            }else{
                                                                if($def_are<=$_SESSION['des_alt']){
                                                                    $mat_val_des[$j][2]++;
                                                                }else{
                                                                    if($def_are<=$_SESSION['des_sup']){
                                                                        $mat_val_des[$j][3]++;
                                                                    }
                                                                }
                                                            }
                                                        }
                                                    }else{
                                                        $def_are=0;
                                                    }
                                                }else{
                                                    $registro2=$obj_bd1->bd_extraer();
                                                    $val_not=($registro2["val_not"]);
                                                    $tpor=($registro2["por_acu"]);
                                                    if($tpor>$mat_por[$j]){
                                                        $mat_por[$j]=$tpor;
                                                    }
                                                    $def_are=$val_not;
                                                    if($def_are<=$_SESSION['des_baj']){
                                                        $mat_val_des[$j][0]++;
                                                    }else{
                                                        if($def_are<=$_SESSION['des_bas']){
                                                            $mat_val_des[$j][1]++;
                                                        }else{
                                                            if($def_are<=$_SESSION['des_alt']){
                                                                $mat_val_des[$j][2]++;
                                                            }else{
                                                                if($def_are<=$_SESSION['des_sup']){
                                                                    $mat_val_des[$j][3]++;
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            }else{
                                                $obj_bd1->bd_consultar("SELECT cod_est, val_not, por_acu FROM v17t_".$per." WHERE (cod_are='$cod_are') and (cod_est='{$cod_est}') and (val_not<>'0')","No");
                                                if ($obj_bd1->numregistros > 0){
                                                    $registro2=$obj_bd1->bd_extraer();
                                                    $val_not=($registro2["val_not"]);
                                                    $tpor=($registro2["por_acu"]);
                                                    if($tpor>$mat_por[$j]){
                                                        $mat_por[$j]=$tpor;
                                                    }
                                                    $def_are=$val_not;
                                                    if($def_are<=$_SESSION['des_baj']){
                                                        $mat_val_des[$j][0]++;
                                                    }else{
                                                        if($def_are<=$_SESSION['des_bas']){
                                                            $mat_val_des[$j][1]++;
                                                        }else{
                                                            if($def_are<=$_SESSION['des_alt']){
                                                                $mat_val_des[$j][2]++;
                                                            }else{
                                                                if($def_are<=$_SESSION['des_sup']){
                                                                    $mat_val_des[$j][3]++;
                                                                }
                                                            }
                                                        }
                                                    }
                                                    
                                                }else{
                                                    $def_are=0;
                                                }
                                            }
                                        }
                                        if($mat_are_cal_pro[$j]=='1'){
                                            $sp+=$def_are;
                                            $n_a++;
                                        }
                                        $campo[]=$def_are;
                                    }
                                    $pro=0;
                                    $pue=0;
                                    $obj_bd1->bd_consultar("SELECT * FROM v29t_".$per." WHERE (cod_est='$cod_est')","No");
                                    if ($obj_bd1->numregistros > 0){
                                        $registro3=$obj_bd1->bd_extraer();
                                        $pro=$registro3['pro'];
                                        $pue=$registro3['num'];
                                    }
                                    if($pro<=$_SESSION['des_baj']){
                                        $mat_val_des[$j][0]++;
                                    }else{
                                        if($pro<=$_SESSION['des_bas']){
                                            $mat_val_des[$j][1]++;
                                        }else{
                                            if($pro<=$_SESSION['des_alt']){
                                                $mat_val_des[$j][2]++;
                                            }else{
                                                if($pro<=$_SESSION['des_sup']){
                                                    $mat_val_des[$j][3]++;
                                                }
                                            }
                                        }
                                    }
                                    $cp[]=$pro;
                                    $campo[]=$pro;
                                    $campo[]=$pue;                                
                                    if(count($campo)!=0){
                                        $fil++;
                                        $pr="";
                                        $i = 65;
                                        for($p=0; $p<(count($campo)); $p++){
                                            $Col=chr($i);
                                            $Col=$pr.$Col;
                                            $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil, $campo[$p]);
                                            if($campo[$p]=='C'){
                                                $objPHPExcel->getActiveSheet()->getStyle($Col.$fil)->applyFromArray($estiloCompleto);
                                            }else{
                                                if($campo[$p]=='I'){
                                                    $objPHPExcel->getActiveSheet()->getStyle($Col.$fil)->applyFromArray($estiloIncompleto);
                                                }
                                            }
                                            
                                            $i++;
                                            if(strpos($Col,"Z")!==false){
                                                if($pr==""){
                                                    $pr="A";
                                                }else{
                                                    $pr=chr(ord($pr) + 1);
                                                }
                                                $i=65;  
                                            }
                                            if($p<(count($campo)-1)){$ult_col=$Col;}
                                        }
                                        $objPHPExcel->getActiveSheet()->getStyle('A'.$fil.':'.$ult_col.$fil)->applyFromArray($estiloinformacion);
                                    }
                                    $i_est++;
                                    $est++;
                                }
                                $conditionalStyles = $objPHPExcel->getActiveSheet()->getStyle('D7')->getConditionalStyles();
                                array_push($conditionalStyles, $objConditional2);
                                $objPHPExcel->getActiveSheet()->getStyle('D7')->setConditionalStyles($conditionalStyles);

                                $objPHPExcel->getActiveSheet()->duplicateConditionalStyle(
                                                $objPHPExcel->getActiveSheet()->getStyle('D7')->getConditionalStyles(),
                                                'D7:'.$ult_col.$fil
                                            );

                                $titulosColumnas = array();
                                $titulosColumnas[] = 'NÚMERO DE ESTUDIANTES POR DESEMPEÑO';
                                $titulosColumnas[] = '';
                                $titulosColumnas[] = '';
                                for($i2=0;$i2<count($mat_are);$i2++){ 
                                    $var_mat=explode(" ",$mat_des_are[$i2]);
                                    $des_mat="";
                                    $n_des=0;
                                    $i_des=0;
                                    while($i_des<count($var_mat)){
                                        if($n_des<2){
                                            if(strlen($var_mat[$i_des])>2){
                                                $des_mat.=substr($var_mat[$i_des],0,3)."_";
                                                $n_des++;
                                            }
                                        }
                                        $i_des++;
                                    }
                                    if(strlen($des_mat)>0){
                                        $des_mat=substr($des_mat,0,strlen($des_mat)-1);
                                    }

                                    $titulosColumnas[] = $des_mat;
                                }
                                $pr="";
                                $i = 65;
                                $fil++;
                                $fil++;
                                $ult_col="";
                                $ult_mes="";
                                for($j=0; $j < (count($titulosColumnas)); $j++){
                                    $Col=chr($i);
                                    $Col=$pr.$Col;
                                    if($j<=2){
                                        $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $titulosColumnas[$j]);
                                        $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
                                    }else{
                                        $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil,  $titulosColumnas[$j]);
                                        $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setAutoSize(true);
                                    }
                                    $i++;
                                    if(strpos($Col,"Z")!==false){
                                        if($pr==""){
                                            $pr="A";
                                        }else{
                                            $pr=chr(ord($pr) + 1);
                                        }
                                        $i=65;  
                                    }
                                    $ult_col=$Col;
                                }
                                $objPHPExcel->getActiveSheet()->mergeCells('A'.$fil.':C'.$fil);
                                $objPHPExcel->getActiveSheet()->getStyle('A'.$fil.':C'.$fil)->applyFromArray($estiloTituloColumnas);
                                $objPHPExcel->getActiveSheet()->getStyle('D'.$fil.':'.$ult_col.$fil)->applyFromArray($estiloTituloColumnas2);


                                $campo = array();
                                $campo[0]="DESEMPEÑO BAJO";
                                $campo[]="";
                                $campo[]="";
                                for($k=0;$k<count($mat_are);$k++){
                                    $campo[]=$mat_val_des[$k][0];
                                }
                                if(count($campo)!=0){
                                    $fil++;
                                    $pr="";
                                    $i = 65;
                                    for($p=0; $p<(count($campo)); $p++){
                                        $Col=chr($i);
                                        $Col=$pr.$Col;
                                        $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil, $campo[$p]);
                                                                    
                                        $i++;
                                        if(strpos($Col,"Z")!==false){
                                            if($pr==""){
                                                $pr="A";
                                            }else{
                                                $pr=chr(ord($pr) + 1);
                                            }
                                            $i=65;  
                                        }
                                        $ult_col=$Col;
                                    }
                                    $objPHPExcel->getActiveSheet()->mergeCells('A'.$fil.':C'.$fil);
                                    $objPHPExcel->getActiveSheet()->getStyle('A'.$fil.':'.$ult_col.$fil)->applyFromArray($estiloinformacion);
                                }

                                $campo = array();
                                $campo[0]="DESEMPEÑO BÁSICO";
                                $campo[]="";
                                $campo[]="";
                                for($k=0;$k<count($mat_are);$k++){
                                    $campo[]=$mat_val_des[$k][1];
                                }
                                if(count($campo)!=0){
                                    $fil++;
                                    $pr="";
                                    $i = 65;
                                    for($p=0; $p<(count($campo)); $p++){
                                        $Col=chr($i);
                                        $Col=$pr.$Col;
                                        $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil, $campo[$p]);
                                                                    
                                        $i++;
                                        if(strpos($Col,"Z")!==false){
                                            if($pr==""){
                                                $pr="A";
                                            }else{
                                                $pr=chr(ord($pr) + 1);
                                            }
                                            $i=65;  
                                        }
                                        $ult_col=$Col;
                                    }
                                    $objPHPExcel->getActiveSheet()->mergeCells('A'.$fil.':C'.$fil);
                                    $objPHPExcel->getActiveSheet()->getStyle('A'.$fil.':'.$ult_col.$fil)->applyFromArray($estiloinformacion);
                                }

                                $campo = array();
                                $campo[0]="DESEMPEÑO ALTO";
                                $campo[]="";
                                $campo[]="";
                                for($k=0;$k<count($mat_are);$k++){
                                    $campo[]=$mat_val_des[$k][2];
                                }
                                if(count($campo)!=0){
                                    $fil++;
                                    $pr="";
                                    $i = 65;
                                    for($p=0; $p<(count($campo)); $p++){
                                        $Col=chr($i);
                                        $Col=$pr.$Col;
                                        $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil, $campo[$p]);
                                                                    
                                        $i++;
                                        if(strpos($Col,"Z")!==false){
                                            if($pr==""){
                                                $pr="A";
                                            }else{
                                                $pr=chr(ord($pr) + 1);
                                            }
                                            $i=65;  
                                        }
                                        $ult_col=$Col;
                                    }
                                    $objPHPExcel->getActiveSheet()->mergeCells('A'.$fil.':C'.$fil);
                                    $objPHPExcel->getActiveSheet()->getStyle('A'.$fil.':'.$ult_col.$fil)->applyFromArray($estiloinformacion);
                                }

                                $campo = array();
                                $campo[0]="DESEMPEÑO SUPERIOR";
                                $campo[]="";
                                $campo[]="";
                                for($k=0;$k<count($mat_are);$k++){
                                    $campo[]=$mat_val_des[$k][3];
                                }
                                if(count($campo)!=0){
                                    $fil++;
                                    $pr="";
                                    $i = 65;
                                    for($p=0; $p<(count($campo)); $p++){
                                        $Col=chr($i);
                                        $Col=$pr.$Col;
                                        $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil, $campo[$p]);
                                                                    
                                        $i++;
                                        if(strpos($Col,"Z")!==false){
                                            if($pr==""){
                                                $pr="A";
                                            }else{
                                                $pr=chr(ord($pr) + 1);
                                            }
                                            $i=65;  
                                        }
                                        $ult_col=$Col;
                                    }
                                    $objPHPExcel->getActiveSheet()->mergeCells('A'.$fil.':C'.$fil);
                                    $objPHPExcel->getActiveSheet()->getStyle('A'.$fil.':'.$ult_col.$fil)->applyFromArray($estiloinformacion);
                                }
                            }
                        }
                    }else{
                        $t="Por favor, solicite primero el condensado de asignaturas de este grupo para el período ".$per."°";
                        $fil++;
                        $objPHPExcel->getActiveSheet()->setCellValue('A'.$fil,  $t);
                        goto salir;
                    }
    salir:
                    $h++;
                    $g++;
                }
            }
            $n++;
        }
    }
}
$obj_bd->bd_desconectar();
$obj_bd1->bd_desconectar();
$obj_bd2->bd_desconectar();

$objPHPExcel->setActiveSheetIndex(0);
$carpeta = '../../downloads/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../downloads/coordinacion/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../downloads/coordinacion/'.$ced.'/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}

$nombre_archivo=$carpeta."condensado_areas_periodo_".$per."_".$ano.".xlsx";

/*header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
header("Content-Disposition: attachment;filename=$nombre_archivo");
header("Cache-Control: max-age=0");*/

$objWriter=PHPExcel_IOFactory::createWriter($objPHPExcel,"Excel2007");
$objWriter->setIncludeCharts(TRUE);
$objWriter->save($nombre_archivo);
$response =  array(
    'op' => 'ok',
    'file' => $nombre_archivo
);    

echo json_encode($response);        

?>