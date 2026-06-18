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
    ->setTitle("Resultados consolidados de período por asignatura")
    ->setSubject("Coordinacion Academica")
    ->setDescription("Documento generado con PHPExcel")
    ->setKeywords("consolidado asignatura")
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

$tituloReporte='CONDENSADO DE VALORACIONES POR ASIGNATURA '.$ano;

$obj_bd = new data ();
$obj_bd1 = new data ();
$obj_bd2 = new data ();
$obj_bd3 = new data ();
$obj_bd4 = new data ();
$obj_bd4->bd_base_gen();

$mat_gru=explode("-",$gru);

$val_niv=0;

$obj_bd3->bd_consultar("SELECT * FROM m08t WHERE (per='$per')");
if ($obj_bd3->numregistros > 0){
    $rea_cie="1";
    $i=0;
    $ver_excel_asi=1;
    $fil=1;
    while($i<$obj_bd3->numregistros){
        $r=$obj_bd3->bd_extraer();
        if($r['rea_cie_asi']!="1"){
            $ver_excel_asi=0;
            $objPHPExcel->getActiveSheet()->setCellValue("A".$fil,"Debe solicitar el condensado de Asignaturas del grado : ".$r['gru']);
            $fil++;
        }
        $i++;
    }
}
if($ver_excel_asi==1){
    $obj_bd4->bd_consultar("SELECT * FROM m27t order by val"); //where (val='".$val_niv."')(val>='".$li."') and (val<='".$ls."')
    if ($obj_bd4->numregistros > 0){
        $n=0;
        $h=0;
        while($n<$obj_bd4->numregistros){
            $reg_niv = $obj_bd4->bd_extraer();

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

                    $est=0;
                    $num_est=0;
                    $rea_cie="NO";

                    $obj_bd->bd_consultar("SELECT * FROM m08t WHERE (per='$per') and (gru='$gru')", "No");
                    if ($obj_bd->numregistros > 0){
                        $registro3 = $obj_bd->bd_extraer();
                        $rea_cie=$registro3['rea_cie_asi'];
                    }else{
                        if($coo!="1"){
                            $rea_cie="NO";
                        }
                    }
                    $consulta="";
                    if($rea_cie=="1"){
                        $consulta=("SELECT gru, m04t.cod, m04t.des, cod_asi, m05t.des FROM ((v16t_".$per." INNER JOIN m05t ON v16t_".$per.".cod_asi=m05t.cod) INNER JOIN m04t ON m04t.cod=m05t.cod_are) WHERE (gru='$gru') GROUP BY gru, m04t.cod, m04t.des, cod_asi, m05t.des ORDER BY m04t.cod, m05t.cod");
                    }else{
                        if($per=="5"){
                            $consulta=("SELECT gru, m04t.cod, m04t.des, cod_asi, m05t.des FROM ((v10t_".($per-1)." INNER JOIN m05t ON v10t_".($per-1).".cod_asi=m05t.cod) INNER JOIN m04t ON m04t.cod=m05t.cod_are) WHERE (gru='$gru') GROUP BY gru, m04t.cod, m04t.des, cod_asi, m05t.des ORDER BY m04t.cod, m05t.cod");      
                        }else{
                            $consulta=("SELECT gru, m04t.cod, m04t.des, cod_asi, m05t.des FROM ((v10t_".$per." INNER JOIN m05t ON v10t_".$per.".cod_asi=m05t.cod) INNER JOIN m04t ON m04t.cod=m05t.cod_are) WHERE (gru='$gru') GROUP BY gru, m04t.cod, m04t.des, cod_asi, m05t.des ORDER BY m04t.cod, m05t.cod");      
                        }
                    }
                    $mat_asi = array();
                    $mat_des_asi = array();
                    $mat_por = array();
                    $mat_val_des = array();

                    $obj_bd->bd_consultar($consulta, "No");
                    if ($obj_bd->numregistros>0)
                    {           
                        $i1=0;
                        while($i1<$obj_bd->numregistros){
                            $registro5 = $obj_bd->bd_extraer();
                            $mat_asi[]=$registro5['cod_asi'];
                            $mat_des_asi[]=substr($obj_fun->quitar_tildes($registro5[4]),0,22);
                            $mat_por[]=0;
                            $mat_val_des[]=array(0,0,0,0);
                            $i1++;
                        }
                    }

                    $titulosColumnas = array();
                    $titulosColumnas[] = 'N°';
                    $titulosColumnas[] = 'CÓDIGO';
                    $titulosColumnas[] = 'NOMBRE';
                    for($i2=0;$i2<count($mat_asi);$i2++){ 
                        $var_mat=explode(" ",$mat_des_asi[$i2]);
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

                    if($per==5){
                        $abierto=false;
                        $nper=1;
                        while(($abierto==false) and $nper<=4){
                            $obj_bd->bd_consultar("SELECT * FROM m08t WHERE (per='$nper') and (gru='$gru')","false");
                            if ($obj_bd->numregistros > 0){
                                $registro3 = $obj_bd->bd_extraer();
                                if($registro3['rea_cie_asi']==""){
                                    $abierto=true;
                                }else{
                                    $nper++;
                                }
                            }
                        }
                        if(($abierto==true)and($nper<=4)){
                            $t="Por favor, solicite primero el condensado de asignaturas de este grupo para el período ".$nper."°";
                            $fil++;
                            $objPHPExcel->getActiveSheet()->setCellValue('A'.$fil,  $t);
                            goto salir;
                        }
                    }
                    if(($per==$per_act)||($per==5)){
                        $obj_bd->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (gru='$gru') and (mat='1') and (can='') order by ape_est, nom_est", "No");
                    }else{
                        $listado = array();
                        if($rea_cie=="1"){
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

                            $campo = array();
                                
                            $campo[]=($i_est+1);
                            $campo[]=$cod_est;
                            $campo[]=$ape_est.' '.$nom_est;

                            $sp=0;
                            $n_a=0;
                            for($k=0;$k<count($mat_asi);$k++){
                                $tpor=0;
                                if($rea_cie=="1"){
                                    $obj_bd1->bd_consultar("SELECT cod_est, val_not, por_acu FROM (v30t_".$per.") WHERE (cod_asi='{$mat_asi[$k]}') and (cod_est='$cod_est')","false");
                                    if ($obj_bd1->numregistros > 0){
                                        $registro2=$obj_bd1->bd_extraer();
                                        $p=($registro2["val_not"]);
                                        $por=$registro2["por_acu"];
                                        $tpor+=$por;
                                        if($tpor>$mat_por[$k]){
                                            $mat_por[$k]=$tpor;
                                        }
                                        $sp+=$p;
                                        $n_a++;
                                    }else{
                                        $obj_bd1->bd_consultar("SELECT cod_est, val_not, por_acu FROM v19t WHERE (cod_asi='{$mat_asi[$k]}') and (cod_est='$cod_est')","false");
                                        if ($obj_bd1->numregistros > 0){
                                            $registro2=$obj_bd1->bd_extraer();
                                            $val_not=($registro2["val_not"]);
                                            if($val_not>0){
                                                if($val_not<=$_SESSION['des_baj']){
                                                    $mat_val_des[$k][0]++;
                                                }else{
                                                    if($val_not<=$_SESSION['des_bas']){
                                                        $mat_val_des[$k][1]++;
                                                    }else{
                                                        if($val_not<=$_SESSION['des_alt']){
                                                            $mat_val_des[$k][2]++;
                                                        }else{
                                                            if($val_not<=$_SESSION['des_sup']){
                                                                $mat_val_des[$k][3]++;
                                                            }else{
                                                                
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                            $tpor=($registro2["por_acu"]);
                                            if($tpor>$mat_por[$k]){
                                                $mat_por[$k]=$tpor;
                                            }
                                            $p=$val_not;
                                            $sp+=$p;
                                            $n_a++;
                                        }else{
                                            $obj_bd1->bd_consultar("SELECT cod_est, val_not, por_acu FROM v16t_".$per." WHERE (cod_asi='{$mat_asi[$k]}') and (cod_est='$cod_est')","false");
                                            if ($obj_bd1->numregistros > 0){
                                                $registro2=$obj_bd1->bd_extraer();
                                                $val_not=($registro2["val_not"]);
                                                if($val_not>0){
                                                    if($val_not<=$_SESSION['des_baj']){
                                                        $mat_val_des[$k][0]++;
                                                    }else{
                                                        if($val_not<=$_SESSION['des_bas']){
                                                            $mat_val_des[$k][1]++;
                                                        }else{
                                                            if($val_not<=$_SESSION['des_alt']){
                                                                $mat_val_des[$k][2]++;
                                                            }else{
                                                                if($val_not<=$_SESSION['des_sup']){
                                                                    $mat_val_des[$k][3]++;
                                                                }else{
                                                                    
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                                $tpor=($registro2["por_acu"]);
                                                if($tpor>$mat_por[$k]){
                                                    $mat_por[$k]=$tpor;
                                                }
                                                $p=$val_not;
                                                $sp+=$p;
                                                $n_a++;
                                            }else{
                                                $p=0;
                                            }
                                            
                                        }
                                    }
                                }
                                $campo[]=$p;
                            }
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
                                    $ult_col=$Col;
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
                        for($i2=0;$i2<count($mat_asi);$i2++){ 
                            $var_mat=explode(" ",$mat_des_asi[$i2]);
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
                        for($k=0;$k<count($mat_asi);$k++){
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
                        for($k=0;$k<count($mat_asi);$k++){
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
                        for($k=0;$k<count($mat_asi);$k++){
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
                        for($k=0;$k<count($mat_asi);$k++){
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
                        if($rea_cie!="1"){

                            $obj_bd1->bd_consultar("SELECT * FROM m08t WHERE (per='$per') and (gru='$gru')","false");
                            if ($obj_bd1->numregistros > 0){
                                $condicion="(per='$per') and (gru='$gru')";
                                $valores="fec_cie='$fec', hor_cie='$hor', rea_cie_asi='1'";
                                $obj_bd1->bd_modificar_cond('m08t',$valores,$condicion,"false");
                            }
                        }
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

$nombre_archivo=$carpeta."condensado_asignaturas_periodo_".$per."_".$ano.".xlsx";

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