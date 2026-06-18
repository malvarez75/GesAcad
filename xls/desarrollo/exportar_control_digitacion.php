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
    ->setTitle("Control de Digitación por docentes")
    ->setSubject("Desarrollo Humano ")
    ->setDescription("Documento generado con PHPExcel")
    ->setKeywords("control digitacion")
    ->setCategory("desarrollo humano");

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

$tituloReporte='CONTROL DE DIGITACIÓN POR MAESTROS EN INCLUSIÓN '.$ano;

$obj_bd = new data ();
$obj_bd1 = new data ();
$obj_bd2 = new data ();
$obj_bd3 = new data ();
$obj_bd4 = new data ();
$obj_bd4->bd_base_gen();

$mat_gru=explode("-",$gru);

$val_niv=0;

$obj_bd4->bd_consultar("SELECT * FROM m27t order by val"); //where (val='".$val_niv."')(val>='".$li."') and (val<='".$ls."')
if ($obj_bd4->numregistros > 0){
    $n=0;
    $h=0;
    while($n<$obj_bd4->numregistros){
        $reg_niv = $obj_bd4->bd_extraer();

        $tex_niv="n".$reg_niv['val'];
        if($reg_niv['val']<0){
            $tex_niv="n_".abs($reg_niv['val']);
        }

                
        $consulta="";
        $consulta=("SELECT m05t.cod, m05t.des FROM (m05t INNER JOIN m04t ON m05t.cod_are=m04t.cod) where ".$tex_niv."!='0' order by m04t.cod, m05t.des");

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
                $mat_asi[]=$registro5[0];
                $mat_des_asi[]=substr($obj_fun->quitar_tildes($registro5[1]),0,22);
                $mat_por[]=0;
                $mat_val_des[]=array(0,0,0,0);
                $i1++;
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

                $est=0;
                $num_est=0;

                $titulosColumnas = array();
                $comentario=array();
                $titulosColumnas[] = 'N°';$comentario[]="";
                $titulosColumnas[] = 'CÓDIGO';$comentario[]="";
                $titulosColumnas[] = 'NOMBRE';$comentario[]="";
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
                    $comentario[]=$mat_des_asi[$i2];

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
                        $objPHPExcel->getActiveSheet()->getColumnDimension($Col)->setWidth(5);
                    }
                    if($comentario[$j]!=""){
                        $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->setAuthor("PorEducar");
                        $objCommentRichText = $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->getText()->createTextRun("Asignatura : ");
                        $objCommentRichText->getFont()->setBold(true);
                        $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->getText()->createTextRun("\r\n");
                        $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->getText()->createTextRun($comentario[$j]);
                        //$objPHPExcel->getActiveSheet()->getComment($Col.$fil)->setWidth("600px");
                        //$objPHPExcel->getActiveSheet()->getComment($Col.$fil)->setHeight((20 + $alt_com[$p])."px");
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
                $consulta="SELECT v54t.cod_est, m10t.ape_est, m10t.nom_est FROM (v54t INNER JOIN m10t ON v54t.cod_est=m10t.cod_est) WHERE (m10t.gru='".$gru."') and (v54t.fec_ing<=".$_SESSION['fin_'.$per].") ORDER BY m10t.ape_est, m10t.nom_est";
                $obj_bd->bd_consultar("SELECT v54t.cod_est, m10t.ape_est, m10t.nom_est FROM (v54t INNER JOIN m10t ON v54t.cod_est=m10t.cod_est) WHERE (m10t.gru='".$gru."') and (v54t.fec_ing<='".$_SESSION['fin_'.$per]."') ORDER BY m10t.ape_est, m10t.nom_est", "No");
                if ($obj_bd->numregistros>0){
                    $i_est=0;
                    $fil=7;
                    $num_est=$obj_bd->numregistros;
                    
                    while ($i_est<$obj_bd->numregistros){
                        $registro=$obj_bd->bd_extraer();
                        
                        $cod_est=$registro[0];
                        $ape_est=($registro[1]); 
                        $nom_est=($registro[2]); 

                        $campo = array();
                        $comentario=array();
                        $comentario1=array();
                        $comentario2=array();
                        $comentario3=array();
                        $comentario4=array();
                        $can_notas=array();
                            
                        $campo[]=($i_est+1);$comentario[]="";$comentario1[]="";$comentario2[]="";$comentario3[]="";$comentario4[]="";$can_notas[]=0;
                        $campo[]=$cod_est;$comentario[]="";$comentario1[]="";$comentario2[]="";$comentario3[]="";$comentario4[]="";$can_notas[]=0;
                        $campo[]=$ape_est.' '.$nom_est;$comentario[]="";$comentario1[]="";$comentario2[]="";$comentario3[]="";$comentario4[]="";$can_notas[]=0;

                        for($k=0;$k<count($mat_asi);$k++){
                            $consulta="SELECT ced_pro, fec_cre, hor_cre, val_ind FROM v55t WHERE (per='".$per."') and (cod_asi='{$mat_asi[$k]}') and (cod_est='$cod_est')";
                            $obj_bd1->bd_consultar("SELECT ced_pro, fec_cre, hor_cre, val_ind FROM v55t WHERE (per='".$per."') and (cod_asi='{$mat_asi[$k]}') and (cod_est='$cod_est')","false");
                            if ($obj_bd1->numregistros > 0){
                                $registro2=$obj_bd1->bd_extraer();
                                $ced_pro=($registro2["ced_pro"]);
                                $fec_cre=$registro2["fec_cre"];
                                $hor_cre=$registro2["hor_cre"];
                                $val_ind=$registro2["val_ind"];

                                $ape_pro="";
                                $nom_pro="";

                                $obj_bd1->bd_consultar("SELECT ape_pro, nom_pro FROM m02t WHERE (ced_pro='".$ced_pro."')","false");
                                if ($obj_bd1->numregistros > 0){
                                    $registro3=$obj_bd1->bd_extraer();
                                    $ape_pro = $registro3['ape_pro'];
                                    $nom_pro = $registro3['nom_pro'];
                                }else{
                                    $obj_bd1->bd_consultar("SELECT ape_pro, nom_pro FROM m02t_eli WHERE (ced_pro='".$ced_pro."')","false");
                                    if ($obj_bd1->numregistros > 0){
                                        $registro3=$obj_bd1->bd_extraer();
                                        $ape_pro = $registro3['ape_pro'];
                                        $nom_pro = $registro3['nom_pro'];
                                    }   
                                }
                                $campo[]="X";
                                $comentario[]=$nom_pro." ".$ape_pro;
                                $comentario1[]=$fec_cre;
                                $comentario2[]=$hor_cre;

                                if($val_ind=='1'){
                                    $comentario3[]="Valoraciones Individuales";
                                    $texto_comentario4="";
                                    $c_n=0;

                                    $obj_bd1->bd_consultar("SELECT * FROM v05t WHERE (cod_asi='{$mat_asi[$k]}') and (cod_est='".$cod_est."') and (per='".$per."') order by id","false");
                                    if ($obj_bd1->numregistros > 0){
                                        $i_not=1;
                                        while($i_not<=$obj_bd1->numregistros){
                                            $reg_v05t = $obj_bd1->bd_extraer();
                                            $id_not = $reg_v05t['id'];
                                            $por = $reg_v05t['por'];

                                            $texto_comentario4 .= "Nota ".$i_not." :";
                                            $obj_bd2->bd_consultar("SELECT * FROM v10t_".$per." WHERE (id_not='$id_not') and (cod_est='".$cod_est."') order by id","false");
                                            if ($obj_bd2->numregistros > 0){
                                                $reg_v10t = $obj_bd2->bd_extraer();
                                                $val_not = $reg_v10t['val_not'];
                                                
                                                $texto_comentario4 .= $val_not."(".$por."%)";
                                            }else{
                                                $texto_comentario4 .= "X";
                                            }
                                            if($i_not<$obj_bd1->numregistros){
                                                $texto_comentario4 .= "\r\n";
                                            }

                                            $c_n++;
                                            $i_not++;
                                        }

                                    }

                                    $comentario4[]=$texto_comentario4;
                                    $can_notas[]=$c_n;
                                }else{
                                    $comentario3[]="";
                                    $comentario4[]="";
                                    $can_notas[]=0;
                                }

                            }else{
                                $consulta="SELECT ced_pro FROM v01t WHERE (cod_asi='{$mat_asi[$k]}') and (gru='$gru')";
                                $obj_bd1->bd_consultar($consulta,"false");
                                if ($obj_bd1->numregistros > 0){
                                    $registro2=$obj_bd1->bd_extraer();
                                    $ced_pro=($registro2["ced_pro"]);

                                    $ape_pro="";
                                    $nom_pro="";

                                    $obj_bd1->bd_consultar("SELECT ape_pro, nom_pro FROM m02t WHERE (ced_pro='".$ced_pro."')","false");
                                    if ($obj_bd1->numregistros > 0){
                                        $registro3=$obj_bd1->bd_extraer();
                                        $ape_pro = $registro3['ape_pro'];
                                        $nom_pro = $registro3['nom_pro'];
                                    }else{
                                        $obj_bd1->bd_consultar("SELECT ape_pro, nom_pro FROM m02t_eli WHERE (ced_pro='".$ced_pro."')","false");
                                        if ($obj_bd1->numregistros > 0){
                                            $registro3=$obj_bd1->bd_extraer();
                                            $ape_pro = $registro3['ape_pro'];
                                            $nom_pro = $registro3['nom_pro'];
                                        }   
                                    }
                                    $campo[]="";
                                    $comentario[]=$nom_pro." ".$ape_pro;
                                    $comentario1[]="Sin registrar";
                                    $comentario2[]="";
                                    $comentario3[]="";
                                    $comentario4[]="";
                                    $can_notas[]=0;
                                }else{
                                    $campo[]="";
                                    $comentario[]="";
                                    $comentario1[]="";
                                    $comentario2[]="";
                                    $comentario3[]="";
                                    $comentario4[]="";
                                    $can_notas[]=0;
                                }
                            }
                            
                        }
                        if(count($campo)!=0){
                            $fil++;
                            $pr="";
                            $i = 65;
                            for($p=0; $p<(count($campo)); $p++){
                                $Col=chr($i);
                                $Col=$pr.$Col;
                                $objPHPExcel->getActiveSheet()->setCellValue($Col.$fil, $campo[$p]);
                                if($comentario[$p]!=""){
                                    $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->setAuthor("PorEducar");
                                    $objCommentRichText = $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->getText()->createTextRun("Fecha y Hora de Digitación :[".$comentario1[$p]."][".$comentario2[$p]."]");
                                    $objCommentRichText->getFont()->setBold(true);
                                    $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->getText()->createTextRun("\r\n");
                                    if($comentario3[$p]!=''){
                                        $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->getText()->createTextRun($comentario[$p]."\r\n".$comentario3[$p]."\r\n".$comentario4[$p]);
                                        //$objPHPExcel->getActiveSheet()->getComment($Col.$fil)->getText()->createTextRun("\r\n");
                                        //$objCommentRichText = $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->getText()->createTextRun($comentario3[$p]);
                                        //$objCommentRichText->getFont()->setBold(true);
                                        //$objPHPExcel->getActiveSheet()->getComment($Col.$fil)->getText()->createTextRun("\r\n");
                                        //$objPHPExcel->getActiveSheet()->getComment($Col.$fil)->getText()->createTextRun($comentario4[$p]);
                                        $alt = 60 + $can_notas[$p]*20;
                                        $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->setHeight($alt."px");
                                    }else{
                                        $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->getText()->createTextRun($comentario[$p]);
                                        $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->setHeight("40px");
                                    }
                                    
                                    $objPHPExcel->getActiveSheet()->getComment($Col.$fil)->setWidth("600px");
                                    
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
                    $conditionalStyles = $objPHPExcel->getActiveSheet()->getStyle('D8')->getConditionalStyles();
                    array_push($conditionalStyles, $objConditional2);
                    $objPHPExcel->getActiveSheet()->getStyle('D8')->setConditionalStyles($conditionalStyles);

                    $objPHPExcel->getActiveSheet()->duplicateConditionalStyle(
                                    $objPHPExcel->getActiveSheet()->getStyle('D8')->getConditionalStyles(),
                                    'D8:'.$ult_col.$fil
                                );
                }
salir:
                $h++;
                $g++;
            }
        }
        $n++;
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
$carpeta = '../../downloads/desarrollo/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../downloads/desarrollo/'.$ced.'/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}

$nombre_archivo=$carpeta."control_digitacion_inclusion_".$per."_".$ano.".xlsx";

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