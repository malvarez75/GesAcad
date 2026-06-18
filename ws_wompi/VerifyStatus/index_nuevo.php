<?php
date_default_timezone_set("America/Bogota");

$hor=date('H:i:s', time());
$fec=date('Y-m-d', time());
$fec_com = date('Y-m-d', strtotime("-2 day ".$fec));


if(file_exists("error_log")){
    unlink("error_log");
}
@session_start();

$_SESSION['ie']=$_REQUEST['ie'];

require('../../class_'.$_SESSION['ie'].'/sources.php');
require('../../class/functions.php');
require('../../class/data.php');

$obj_fun= new functions();

/*$log = $fec.", ".$hor."\n";
file_put_contents('log_.log', $log, FILE_APPEND);*/

$obj_pag = new data ();
$obj_pag1 = new data ();
$obj_pag2 = new data ();
$obj_pag3 = new data ();
$obj_pag4 = new data ();
$obj_pag4->bd_base($obj_pag4->bdatos_car);

$obj_pag5 = new data ();
$obj_pag5->bd_base_gen();
$obj_pag5->bd_consultar ("Select * from m26t where (cod!='pec')");
if ($obj_pag5->numregistros > 0)
{
    $i5=0;
    while($i5<$obj_pag5->numregistros){
        $registro5=$obj_pag5->bd_extraer();

        $obj_pag->bd_consultar ("Select ws_pay, nom_pas_pag from m01t where (ws_pay!='')");
        if ($obj_pag->numregistros > 0){
            $reg_m01t=$obj_pag->bd_extraer();
            $nom_pas_pag = $obj_fun->decrypt($reg_m01t['nom_pas_pag']);
            if($nom_pas_pag=='2'){
                $obj_pag2->bd_consultar ("Select * from v44t where (est='0')");
                if ($obj_pag2->numregistros > 0){
                    $i1=0;
                    while($i1<$obj_pag2->numregistros){
                        $registro2=$obj_pag2->bd_extraer();
                        $id_pago=$registro2['num_ref'];
                        $id_tr=$registro2['str_det'];
                        $est_pag=$registro2['est_pag'];
                        $fec_tr=$registro2['fec'];
                        
                        $url = "https://production.wompi.co/v1/transactions/".$id_tr; //"https://sandbox.wompi.co/v1/transactions/".$id_tr;

                        $ch = curl_init($url);
                        curl_setopt($ch, CURLOPT_URL, $url);
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

                        $headers = array("Accept: application/json");
                        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
                        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                        $datosRecibidos = curl_exec($ch);
                        $codigoRespuesta = curl_getinfo($ch, CURLINFO_HTTP_CODE); 
                        curl_close($ch);

                        if($codigoRespuesta === 200){
                            $datos = json_decode($datosRecibidos);
                            if(isset($datos->data->status)){$data_transaction_status=$datos->data->status;}

                            $log = "Num_ref=".$id_pago.", Datos_Json:".$datosRecibidos."\n";
                            file_put_contents('log_.log', $log, FILE_APPEND);
                            
                            if($data_transaction_status=="APPROVED"){
                                $log = "-----------------> Fue aprobado posteriormente\n";
                                file_put_contents('log_.log', $log, FILE_APPEND);

                                $documento = array();

                                $documento['pago'] = [
                                    "idPago" => $id_pago,
                                    "fechaPago" => $fec,
                                    "horaPago" => $hor,
                                    "valorPago" => $registro2['val_tot']
                                ];

                                if($registro2['usu']!=""){
                                    $documento['usuario'] = $registro2['usu']; 
                                }
                                $est_ins = "";
                                $ano_est_ins = 0;
                                $obj_pag3->bd_consultar ("Select cod_est, nom_est, sum(val_pag) from v45t where (num_ref='".$id_pago."') group by cod_est, nom_est");
                                if ($obj_pag3->numregistros > 0){
                                    $k=0;
                                    while($k<$obj_pag3->numregistros){
                                        $registro3=$obj_pag3->bd_extraer();

                                        $obj_pag4->bd_consultar ("Select cp0, cp17 from v15t where (cp17='".$id_pago."') and (cp5='".$registro3['cod_est']."')");
                                        if ($obj_pag4->numregistros == 0){
                                            $obj_pag->bd_consultar ("Select * from v45t where (num_ref='".$id_pago."') and (cod_est='".$registro3['cod_est']."') order by id");
                                            if ($obj_pag->numregistros > 0)
                                            {
                                                $documento['cuentas'] = array();

                                                $i=0;
                                                while($i<$obj_pag->numregistros){
                                                    $registro=$obj_pag->bd_extraer();
                                                    
                                                    //crear el anticipo
                                                    $num_cue=$registro['id_cue'];
                                                    if($registro['cre_cue']=="1"){
                                                        $num_cue=generar_cartera_estudiante($registro['ano'], $registro['mes'], $registro['cod_est'],$registro2['usu']);
                                                        $condicion="id='".$registro['id']."'";
                                                        $valores = "id_cue='".$num_cue."'";
                                                        $obj_pag1->bd_modificar_cond("v45t",$valores,$condicion);

                                                        $condicion="id_v45t='".$registro['id']."'";
                                                        $valores = "id_cue='".$num_cue."'";
                                                        $obj_pag1->bd_modificar_cond("v46t",$valores,$condicion);
                                                    }
                                                    
                                                    $documento['cuentas'][$i]=[
                                                        "numeroCuenta" =>  $num_cue,
                                                        "valorRecargo" => $registro['val_san'],
                                                        "valorOtros" => $registro['val_otr'],
                                                        "valorTotal" => $registro['val_pag']
                                                    ];
                                                    if($num_cue=="0"){
                                                        $documento['cuentas'][$i]['codigoEstudiante'] = $registro['cod_est'];
                                                        $documento['cuentas'][$i]['anoCuenta'] = $registro['ano'];

                                                        $documento['cuentas'][$i]['itemsOtros']=array();
                                                        $documento['cuentas'][$i]['itemsOtros'][0]['codigoConcepto']=$registro['cod_otr'];
                                                        $documento['cuentas'][$i]['itemsOtros'][0]['descripcion']=$registro['det'];
                                                        $documento['cuentas'][$i]['itemsOtros'][0]['valorPagado']=$registro['val_pag'];

                                                        $sql = "Select * from m09t where (cp0='{$registro['cod_otr']}') and (cp18='1')";

                                                        $obj_pag4->bd_consultar ($sql);
                                                        if ($obj_pag4->numregistros > 0){
                                                            $est_ins = $registro['cod_est'];
                                                            $ano_est_ins = $registro['ano'];
                                                        }
                                                    }else{
                                                        if($registro['val_otr']!=0){
                                                            $obj_pag1->bd_consultar ("Select * from v46t where (num_ref='".$id_pago."') and (id_cue='$num_cue') order by id");
                                                            if ($obj_pag1->numregistros > 0)
                                                            {
                                                                $documento['cuentas'][$i]['itemsOtros']=array();
                                                                $j=0;
                                                                while($j<$obj_pag1->numregistros){
                                                                    $registro1=$obj_pag1->bd_extraer();
                                                                    $documento['cuentas'][$i]['itemsOtros'][$j]['codigoConcepto']=$registro1['cod'];
                                                                    $documento['cuentas'][$i]['itemsOtros'][$j]['descripcion']=$registro1['det'];
                                                                    $documento['cuentas'][$i]['itemsOtros'][$j]['valorPagado']=$registro1['val'];

                                                                    $j++;
                                                                }
                                                            }
                                                        }
                                                    }
                                                    $i++;
                                                }

                                            }
                                        }
                                        $k++;
                                    }
                                }
                                
                                if(EnviarPago(json_encode($documento))){
                                    $condicion="num_ref='".$id_pago."'";
                                    $valores = "est='1', resultado='".$datosRecibidos."', est_pag='".$data_transaction_status."', str_det='".$data_transaction_id."', http_sent='HTTP/1.1 200'";
                                    $obj_pag->bd_modificar_cond("v44t",$valores,$condicion);

                                    if($est_ins!=""){
                                        $obj_bd_acad = new data();
                                        $obj_bd_acad->bd_base($obj_bd_acad->bdatos_pacad.$ano_est_ins);

                                        $condicion  = "(cod_est='".$est_ins."')";
                                        $valores    = "pag_ins = '1'";
                                        $obj_bd_acad->bd_modificar_cond("m10t",$valores,$condicion,"No");
                                        $obj_bd_acad->bd_desconectar();
                                    }
                                    header("HTTP/1.1 200 OK");
                                }else{
                                    header("HTTP/1.1 203 Error Saving Pay");
                                }
                            }else{
                                if($data_transaction_status!="PENDING"){
                                    $condicion="num_ref='".$id_pago."'";
                                    $valores = "est='2', resultado='".$datosRecibidos."', est_pag='".$data_transaction_status."', str_det='".$id_tr."', http_sent='HTTP/1.1 200'";
                                    $obj_pag->bd_modificar_cond("v44t",$valores,$condicion);
                                }else{
                                    $condicion="num_ref='".$id_pago."'";
                                    $valores = "est='0', resultado='".$datosRecibidos."', est_pag='".$data_transaction_status."', str_det='".$id_tr."', http_sent='HTTP/1.1 200'";
                                    $obj_pag->bd_modificar_cond("v44t",$valores,$condicion);
                                }
                                header("HTTP/1.1 200");
                            }
                                
                        }else{
                            $log = $fec.", ".$hor.", Error_Verificacion_Pago:".$id_pago.", Código de respuesta: $codigoRespuesta\n";
                            file_put_contents('log_.log', $log, FILE_APPEND);
                            if($est_pag=='STARTED'){
                                if($fec_tr<=$fec_com){
                                    $condicion="num_ref='".$id_pago."'";
                                    $valores = "est='-1'";
                                    $obj_pag->bd_modificar_cond("v44t",$valores,$condicion);

                                    $log = $fec.", ".$hor.", Num_Ref:".$id_pago.", Fec_tr:".$fec_tr." Fue Expirada\n";
                                    file_put_contents('log_.log', $log, FILE_APPEND);
                                }
                            }
                        }
                        $i1++;
                    }
                }
            }
        }
        $i5++;
    }
}

function EnviarPago($documentoCodificado){
    $obj_fun= new functions();
    $obj_sou= new sources();

    $metodo = 'POST';
    $aut_token = $obj_fun->GetauthToken();
    if($aut_token!=''){
        $url = $obj_sou->web_pag_apicar."/pago";
        $ch = curl_init($url);
        curl_setopt_array($ch, array(
            CURLOPT_CUSTOMREQUEST => $metodo,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'authToken: '.$aut_token, 
            ),
            # indicar que regrese los datos, no que los imprima directamente
            CURLOPT_POSTFIELDS => $documentoCodificado,
            CURLOPT_RETURNTRANSFER => true,
        ));
        $resultado = curl_exec($ch);
        $codigoRespuesta = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if($codigoRespuesta!=200){
            $log = "Error: ".$resultado."\n\n";
            file_put_contents('log_EnviarPago.log',$log,FILE_APPEND);
            return false;
        }
        return true;
    }
    return false;
}



function generar_cartera_estudiante($ano_ant, $mes_ant, $cod_est, $nom){
    date_default_timezone_set("America/Bogota");

    $hor=date('H:i', time());
    $fec=date('Y-m-d', time());
    $ano=date('Y', time());

    $ip1;
    $ip2;
    
    if(isset($_SERVER["HTTP_X_FORWARDED_FOR"])){ 
        $ip1=$_SERVER['REMOTE_ADDR']; 
        $ip2=$_SERVER['HTTP_X_FORWARDED_FOR']; 
    }else{ 
        $ip1=$_SERVER['REMOTE_ADDR'];
        $ip2="";
    }

    $obj_fun= new functions();

    $obj_bd = new data ();
    $obj_bd->bd_base($obj_bd->bdatos_car);
    $obj_bd1 = new data ();
    $obj_bd1->bd_base($obj_bd1->bdatos_car);
    $obj_bd2 = new data ();
    $obj_bd2->bd_base($obj_bd2->bdatos_car);
    $obj_bd3 = new data ();
    $obj_bd3->bd_base($obj_bd3->bdatos_car);
    $obj_bd4 = new data ();
    $obj_bd4->bd_base($obj_bd4->bdatos_car);
    $obj_bd5 = new data();
    $obj_bd5->bd_base($obj_bd5->bdatos_car);
    $obj_bd6 = new data();
    $obj_bd6->bd_base($obj_bd6->bdatos_car);

    $obj_bd->bd_consultar("select * from m10t");
    if ($obj_bd->numregistros > 0){
        $r = $obj_bd->bd_extraer();
        $dia_lim=($r['cp0']);
    }
    if (strpos(@ini_get('disable_functions'), 'set_time_limit') === false) {
        @set_time_limit(3600);
    }
    $p_m=$mes_ant;
    $u_m=$mes_ant;

    $id_cue="";

    $obj_bd->bd_consultar("Select * from m02t where (cp0=".$cod_est.") order by id DESC");
    if ($obj_bd->numregistros!=0){
        $r = $obj_bd->bd_extraer();

        $g = ($r['cp5']);
        $g1=explode("-", $g);
        
        $nivel=($g1[0]);
        $valor=0;

        $obj_bd2->bd_consultar("select * from m11t where cp0='$nivel'");
        if ($obj_bd2->numregistros > 0){
            $r2 = $obj_bd2->bd_extraer();

            $mat_cod_otr=array();
            $mat_des_otr=array();
            $mat_val_otr=array();
            $mat_puc_otr_db=array();
            $mat_puc_otr_cc1=array();
            $mat_puc_otr_cc2=array();
            $mat_puc_otr_cr=array();
            $mat_puc_otr_db_ant=array();

            $val_otr=0;
            $obj_bd3->bd_consultar("select * from m20t");
            if ($obj_bd3->numregistros > 0){
                $iotr=0;
                while($iotr<$obj_bd3->numregistros){
                    $r_otr = $obj_bd3->bd_extraer();

                    $obj_bd4->bd_consultar("select * from m25t where cp0='{$r_otr['cp0']}' and cp1='$nivel'");
                    if ($obj_bd4->numregistros > 0){
                        $r_otr4 = $obj_bd4->bd_extraer();

                        $obj_bd2->bd_consultar("select * from m21t where cp0='$nivel' and cp1='{$r_otr['cp0']}'");
                        if ($obj_bd2->numregistros > 0){
                            $r_otr1 = $obj_bd2->bd_extraer();

                            $obj_bd2->bd_consultar("select * from m22t where cp1='{$r_otr1['cp1']}' and cp2='{$r['cp0']}'");
                            if ($obj_bd2->numregistros > 0){
                                $r_otr2 = $obj_bd2->bd_extraer();
                                $val_otr+=($r_otr2['cp3']);
                                $mat_cod_otr[]=$r_otr2['cp1'];
                                $mat_des_otr[]=$r_otr['cp1'];
                                $mat_val_otr[]=$r_otr2['cp3'];
                                $mat_puc_otr_db[]=$r_otr4['cp2'];
                                $mat_puc_otr_cc1[]=$r_otr4['cp3'];
                                $mat_puc_otr_cc2[]=$r_otr4['cp4'];
                                $mat_puc_otr_cr[]=$r_otr4['cp5'];
                                $mat_puc_otr_db_ant[]=$r_otr4['cp6'];
                            }else{
                                $val_otr+=($r_otr1['cp2']);
                                $mat_cod_otr[]=$r_otr1['cp1'];
                                $mat_des_otr[]=$r_otr['cp1'];
                                $mat_val_otr[]=$r_otr1['cp2'];
                                $mat_puc_otr_db[]=$r_otr4['cp2'];
                                $mat_puc_otr_cc1[]=$r_otr4['cp3'];
                                $mat_puc_otr_cc2[]=$r_otr4['cp4'];
                                $mat_puc_otr_cr[]=$r_otr4['cp5'];
                                $mat_puc_otr_db_ant[]=$r_otr4['cp6'];
                            }
                        }else{
                            $obj_bd2->bd_consultar("select * from m22t where cp1='{$r_otr['cp0']}' and cp2='{$r['cp0']}'");
                            if ($obj_bd2->numregistros > 0){
                                $r_otr2 = $obj_bd2->bd_extraer();
                                $val_otr+=($r_otr2['cp3']);
                                $mat_cod_otr[]=$r_otr2['cp1'];
                                $mat_des_otr[]=$r_otr['cp1'];
                                $mat_val_otr[]=$r_otr2['cp3'];
                                $mat_puc_otr_db[]=$r_otr4['cp2'];
                                $mat_puc_otr_cc1[]=$r_otr4['cp3'];
                                $mat_puc_otr_cc2[]=$r_otr4['cp4'];
                                $mat_puc_otr_cr[]=$r_otr4['cp5'];
                                $mat_puc_otr_db_ant[]=$r_otr4['cp6'];
                            }
                        }
                    }
                    $iotr++;
                }
            }
            
            $tot_nov_s_r=0;
            $tot_nov_c_r=0;

            $mat_cod_nov=array();
            $mat_des_nov=array();
            $mat_val_nov=array();
            $mat_aut_nov=array();

            $obj_bd3->bd_consultar("select * from m12t where (cp3='1')");
            if($obj_bd3->numregistros > 0){
                $inov=0;
                while($inov<$obj_bd3->numregistros){
                    $r3 = $obj_bd3->bd_extraer();
                    $mat_cod_nov[]=$r3['cp0'];
                    $mat_des_nov[]=$r3['cp1'];
                    if(($r3['cp2'])<=1){
                        $v=(($r2['cp1'])*($r3['cp2']));
                        $tot_nov_s_r+=$obj_fun->redondear($v,0);
                        $mat_val_nov[]=($obj_fun->redondear($v,0));

                        $v=(($r2['cp2'])*($r3['cp2']));
                        $tot_nov_c_r=$obj_fun->redondear($v,0);
                    }else{
                        $tot_nov_s_r+=($r3['cp2']);
                        $mat_val_nov[]=$r3['cp2'];
                        $tot_nov_c_r+=($r3['cp2']);
                    }
                    $mat_aut_nov[]=("1");
                    $inov++;
                }
            }
            $cue_nov="";
            $obj_bd3->bd_consultar("select * from v04t where (cp0='{$r['cp0']}')");
            if($obj_bd3->numregistros > 0){
                $r3 = $obj_bd3->bd_extraer();
                $mat_cod_nov[]=$r3['cp1'];
                $obj_bd4->bd_consultar("select * from m12t where (cp0='{$r3['cp1']}')");
                if($obj_bd4->numregistros > 0){
                    $r4 = $obj_bd4->bd_extraer();
                    $mat_des_nov[]=$r4['cp1'];
                    $cue_nov=$r4['cp5'];
                }else{
                    $mat_des_nov[]="Descuento";
                }
                if(($r3['cp2'])<=1){
                    $v=(($r2['cp1'])*($r3['cp2']));
                    $tot_nov_s_r+=$obj_fun->redondear($v,0);
                    $mat_val_nov[]=($obj_fun->redondear($v,0));

                    $v=(($r2['cp2'])*($r3['cp2']));
                    $tot_nov_c_r+=$obj_fun->redondear($v,0);
                }else{
                    $tot_nov_s_r+=($r3['cp2']);
                    $mat_val_nov[]=$r3['cp2'];
                    $tot_nov_c_r+=($r3['cp2']);
                }
                $mat_aut_nov[]="";
            }
            $n_s_r=($tot_nov_s_r);
            $n_c_r=($tot_nov_c_r);

            $sal_ant=0;         
            for($i=$p_m;$i<=$u_m;$i++){
                $crear=1;
                        
                $obj_bd4->bd_consultar("select * from v01t where (cp0='P') and (cp1='".$r['cp0']."') and (cp4='".($ano_ant)."') and (cp5='".($i)."') and (cp32='0')");
                if ($obj_bd4->numregistros > 0){
                    $r4 = $obj_bd4->bd_extraer();
                    $cp9=(($r2['cp1'])+$val_otr-($n_s_r));                          
                    $cp12=(($r2['cp2'])+$val_otr);
                    if($r4['cp27']!="0"){
                        $crear=0;
                    }else{                          
                        if($r4['cp23']=="0"){
                            if(($r4['cp9']==$cp9)&&($r4['cp12']==$cp12)){
                                $crear=0;
                            }else{
                                $crear=2;
                            }
                        }else{
                            $crear=0;
                            //aquí iría el caso de que tenga solamente un abono !!
                            if(($r4['cp23'])>=($r4['cp9'])){
                                $crear=0;
                            }else{
                                //aquí iría el caso de que tenga solamente un abono !!
                                if(($r4['cp9']==$cp9)&&($r4['cp12']==$cp12)){
                                    $crear=0;
                                }else{
                                    $crear=2;
                                }
                            }
                        }
                    }
                }
                if($crear==1){
                    $fec_lim=date('Y-m-d', strtotime($ano_ant."-".$i."-".$dia_lim));
                    for($m=0;$m<=23;$m++){
                        $cp[$m]="";
                    }
                    $cp[0]=("P");
                    $cp[1]=$r['cp0'];
                    $cp[2]=($r['cp5']);
                    $cp[3]=($nivel);
                    $cp[4]=($ano_ant);
                    $cp[5]=($i);
                    if($r['cp26']==''){
                        $cp[6]=$r2['cp1'];
                        $cp[7]=($val_otr);
                        $cp[8]=$n_s_r;
                    }else{
                        $cp[6]=(($r2['cp1'])-($n_s_r));
                        $cp[7]=($val_otr);
                        $cp[8]="";
                    }
                    $cp[9]=(($cp[6])+($cp[7])-($cp[8]));
                    $cp[10]=(($cp[9]));
                    $cp[11]=($fec_lim);
                    if($r['cp26']==''){
                        $cp[12]=(($r2['cp2'])+$val_otr);
                        $cp[13]=($val_otr);
                        $cp[14]=$n_c_r;
                    }else{
                        $cp[12]=(($r2['cp2'])+$val_otr-($n_s_r));
                        $cp[13]=($val_otr);
                        $cp[14]="";
                    }
                    $cp[15]=(($cp[12])-($cp[14]));
                    $cp[16]=(($cp[15])+$sal_ant);
                    $cp[17]=($fec);
                    $cp[18]=($hor);
                    $cp[19]=($nom);
                    $cp[20]=($ip1);
                    $cp[21]=($ip2);
                    $cp[22]="";
                    $cp[23]="";
                    $cp[24]="0";
                    $cp[25]="0";
                    $cp[26]="";
                    $cp[27]="0";
                    $cp[28]="0000-00-00";
                    $cp[29]="00:00";
                    $cp[30]="";
                    $cp[31]="";
                    $cp[32]="0";
                    $cp[33]="0000-00-00";
                    $cp[34]="00:00";
                    $cp[35]="";
                    $cp[36]="";
                    $cp[37]=$cue_nov;

                    $obj_bd4->bd_guardar("v01t",$cp);
                    
                    $obj_bd5->bd_consultar("select * from v01t where (cp19='{$nom}') order by id DESC");
                    if($obj_bd5->numregistros > 0){
                        $r5 = $obj_bd5->bd_extraer();
                        $id_cue = $r5['id'];
                    
                        $cp1[0]=$r['cp0'];
                        $cp1[1]=(trim(($r["cp1"])." ".($r["cp2"])." ".($r["cp3"])." ".($r["cp4"])));
                        $cp1[2]=($fec);
                        $cp1[3]=("+");
                        $cp1[4]=($r5['id']);
                        $cp1[5]=$cp[0];
                        $cp1[6]=("");
                        $cp1[7]=("Pensión mes de ".$obj_fun->mes_texto($i)." de ".$ano_ant);
                        $cp1[8]=$cp[9];
                        $cp1[9]=$cp[9];
                        $cp1[10]=$cp[11];
                        $cp1[11]=($ano_ant);

                        $obj_bd4->bd_guardar("v09t",$cp1);

                        for($inov=0;$inov<count($mat_cod_nov);$inov++){
                            if($mat_val_nov[$inov]!=""){
                                $cp2[0]=($r5['id']);
                                $cp2[1]=$mat_cod_nov[$inov];
                                $cp2[2]=$mat_des_nov[$inov];
                                $cp2[3]=$mat_val_nov[$inov];
                                $cp2[4]=$mat_aut_nov[$inov];
                                $obj_bd4->bd_guardar("v26t",$cp2);
                            }
                        }

                        for($iotr=0;$iotr<count($mat_cod_otr);$iotr++){
                            if($mat_val_otr[$iotr]!="0"){
                                $cp2[0]=($r5['id']);
                                $cp2[1]=$mat_cod_otr[$iotr];
                                $cp2[2]=$mat_des_otr[$iotr];
                                $cp2[3]=$mat_val_otr[$iotr];
                                $cp2[4]=$mat_puc_otr_cr[$iotr];
                                $cp2[5]=$mat_puc_otr_db[$iotr];
                                $cp2[6]=$mat_puc_otr_cc1[$iotr];
                                $cp2[7]=$mat_puc_otr_cc2[$iotr];
                                $cp2[8]=$mat_val_otr[$iotr];
                                $cp2[9]=$mat_puc_otr_db_ant[$iotr];

                                $obj_bd4->bd_guardar("v21t",$cp2);
                            }
                        }
                    }
                }                 
            }
        }
    }
    return $id_cue;
}
?>