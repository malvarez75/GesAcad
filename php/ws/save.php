<?php

date_default_timezone_set("America/Bogota");
$hor_cre=date('H:i', time());
$fec_cre=date('Y-m-d', time());
$ano=date('Y', time())-2000;
$mes=date('m', time());
$dia=date('d', time());
$hora=date('H', time());
$min=date('i', time());

$num_ref=$ano.$mes.$dia.$hora.$min.$_POST['txtced'];

$obj_bd = new data ();
$obj_bd->bd_base($obj_bd->bdatos_pacad.date('Y', time()));

$obj_bd->bd_consultar("Select * from v44t where num_ref='$num_ref'");
if($obj_bd->numregistros>0){
    $condicion="num_ref='$num_ref'";
    $obj_bd->bd_eliminar_cond('v45t',$condicion);
    $obj_bd->bd_eliminar_cond('v46t',$condicion);

    $log = "Num_ref=".$num_ref.", ---------> Se encontro\n";
    file_put_contents('log_.log', $log, FILE_APPEND);
}

$detalle="";
$detalle_epayco="";
$last_i=-1;
for($i=0;$i<$_POST['txtcan_hij'];$i++){
    if(isset($_POST['txt_pen_can_'.$i])){ 
	    for($j=0;$j<$_POST['txt_pen_can_'.$i];$j++){
	        if(isset($_POST['chk_pen_pag_'.$i."_".$j])){
	            if($_POST['chk_pen_pag_'.$i."_".$j]=="1"){
	                if($last_i!=$i){
	                    $detalle_epayco .= " - ".$_POST['txtnom_est_'.$i]." - ";
	                    $last_i = $i;
	                }
	                if($detalle==""){
	                    $detalle.= $obj_fun->quitar_tildes($_POST['txt_pen_des_'.$i."_".$j]);
	                    $detalle_epayco .= $obj_fun->quitar_tildes($_POST['txt_pen_des_'.$i."_".$j]);
	                }else{
	                    $detalle.= ", ".$obj_fun->quitar_tildes($_POST['txt_pen_des_'.$i."_".$j]); 
	                    $detalle_epayco .= ", ".$obj_fun->quitar_tildes($_POST['txt_pen_des_'.$i."_".$j]);                   
	                }
	                $campos="num_ref, id_cue, tip, ano, mes, val_pag, val_pen, val_otr, val_san, ant, cre_cue, det, gru, cod_est, nom_est, cod_otr, est_nue";
	                $valores="'$num_ref', '".$_POST['txt_pen_id_'.$i."_".$j]."', '".$_POST['txt_pen_tip_'.$i."_".$j]."', '".$_POST['txt_pen_ano_'.$i."_".$j]."', '".$_POST['txt_pen_mes_'.$i."_".$j]."'";
	                $valores.=", '".$_POST['txt_pen_val_'.$i."_".$j]."', '".$_POST['txt_pen_val_pen_'.$i."_".$j]."', '".$_POST['txt_pen_val_otr_'.$i."_".$j]."', '".$_POST['txt_pen_val_san_'.$i."_".$j]."'";
	                $valores.=", '".$_POST['txt_pen_ant_'.$i."_".$j]."', '".$_POST['txt_pen_cre_cue_'.$i."_".$j]."', '".$_POST['txt_pen_des_'.$i."_".$j]."', '".$_POST['txtgru_'.$i]."'";
	                $valores.=", '".$_POST['txtcod_est_'.$i]."', '".$_POST['txtnom_est_'.$i]."', '".$_POST["txt_pen_cod_otr_".$i."_".$j]."', '".$_POST['txtest_nue_'.$i]."'";
	                $obj_bd->bd_insertar('v45t',$campos,$valores);

	                $obj_bd->bd_consultar("select id from v45t where (num_ref='$num_ref') and (tip='".$_POST['txt_pen_tip_'.$i."_".$j]."') and (mes='".$_POST['txt_pen_mes_'.$i."_".$j]."')");
	                if($obj_bd->numregistros>0){
	                    $registro = $obj_bd->bd_extraer();
	                    $id_v45t=$registro['id'];
	                    if($_POST['txtcan_det_'.$i."_".$j]!="0"){
	                        for($k=0;$k<$_POST['txtcan_det_'.$i."_".$j];$k++){
	                            $campos="num_ref, id_cue, id_v45t, cod, des, det, val, sal_ant";
	                            $valores="'$num_ref'
	                                     , '".$_POST['txt_pen_id_'.$i."_".$j]."'
	                                     , '$id_v45t'
	                                     , '".$_POST["txtcod_otr_det_".$i."_".$j."_".$k]."'
	                                     , 'Otros'
	                                     , '".$_POST["txtdes_otr_det_".$i."_".$j."_".$k]."'
	                                     , '".$_POST["txtsal_otr_det_".$i."_".$j."_".$k]."'
	                                     , '".$_POST["txtval_otr_det_".$i."_".$j."_".$k]."'";
	                            $obj_bd->bd_insertar('v46t',$campos,$valores);
	                        }
	                    }
	                }
	            }
	        }
	    }
	}
	if(isset($_POST['txt_otros_can_'.$i])){ 
	    for($j=0;$j<$_POST['txt_otros_can_'.$i];$j++){
	        if(isset($_POST['chk_otros_pag_'.$i."_".$j])){
	            if($_POST['chk_otros_pag_'.$i."_".$j]=="1"){
	                if($last_i!=$i){
	                    $detalle_epayco .= " - ".$_POST['txtnom_est_'.$i]." - ";
	                    $last_i = $i;
	                }
	                if($detalle==""){
	                    $detalle.= $obj_fun->quitar_tildes($_POST['txt_otros_des_'.$i."_".$j]);
	                    $detalle_epayco .= $obj_fun->quitar_tildes($_POST['txt_otros_des_'.$i."_".$j]);
	                }else{
	                    $detalle.= ", ".$obj_fun->quitar_tildes($_POST['txt_otros_des_'.$i."_".$j]); 
	                    $detalle_epayco .= ", ".$obj_fun->quitar_tildes($_POST['txt_otros_des_'.$i."_".$j]);                   
	                }
	                $campos="num_ref, id_cue, tip, ano, mes, val_pag, val_pen, val_otr, val_san, ant, cre_cue, det, gru, cod_est, nom_est, cod_otr, est_nue";
	                $valores="'$num_ref', '".$_POST['txt_otros_id_'.$i."_".$j]."', '".$_POST['txt_otros_tip_'.$i."_".$j]."', '".$_POST['txt_otros_ano_'.$i."_".$j]."', '".$_POST['txt_otros_mes_'.$i."_".$j]."'";
	                $valores.=", '".$_POST['txt_otros_val_'.$i."_".$j]."', '".$_POST['txt_otros_val_pen_'.$i."_".$j]."', '".$_POST['txt_otros_val_otr_'.$i."_".$j]."', '".$_POST['txt_otros_val_san_'.$i."_".$j]."'";
	                $valores.=", '".$_POST['txt_otros_ant_'.$i."_".$j]."', '".$_POST['txt_otros_cre_cue_'.$i."_".$j]."', '".$_POST['txt_otros_des_'.$i."_".$j]."', '".$_POST['txtgru_'.$i]."'";
	                $valores.=", '".$_POST['txtcod_est_'.$i]."', '".$_POST['txtnom_est_'.$i]."', '".$_POST["txt_otros_cod_otr_".$i."_".$j]."', '".$_POST['txtest_nue_'.$i]."'";
	                $obj_bd->bd_insertar('v45t',$campos,$valores);
	            }
	        }
	    }
	}
}


?>