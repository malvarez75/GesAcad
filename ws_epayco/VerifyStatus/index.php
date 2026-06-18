<?php
error_reporting(E_ALL); // Error/Exception engine, always use E_ALL
ini_set('ignore_repeated_errors', TRUE); // always use TRUE
ini_set('display_errors', FALSE); // Error/Exception display, use FALSE only in production environment or real server. Use TRUE in development environment
ini_set('log_errors', TRUE); // Error/Exception file logging engine.
date_default_timezone_set("America/Bogota");
ini_set("error_log", "epayco_error.log");
error_log( "Inicio de Aplicación" );

if(file_exists("error_log")){
    unlink("error_log");
}
@session_start();
$_SESSION['ie']='sal';
require('../../class_'.$_SESSION['ie'].'/sources.php');
require('../../class/functions.php');
require('../../class/data.php');

date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());
$fec_com = date('Y-m-d', strtotime("-2 day ".$fec));
$hor=date('H:i', time());
$fechaAct=new DateTime($fec." ".$hor);

$obj_fun= new functions();

/*$log = $fec.", ".$hor."\n";
file_put_contents('log_.log', $log, FILE_APPEND);*/

$obj_pag = new data ();
$obj_pag1 = new data ();
$obj_pag2 = new data ();
$obj_pag3 = new data ();
$obj_pag4 = new data ();
$obj_pag4->bd_base($obj_pag4->bdatos_car);

$obj_pag2->bd_consultar ("Select * from v44t where ((est='0') or (est='3') or (est='8')) order by id");
if ($obj_pag2->numregistros > 0){
    $public_key = "e59d3f609603cb9ebe8a2989a58508d4";
    $private_key = "9bc15d94881c8f95fabe6587f504e7c3";

    $curl = curl_init();
    curl_setopt_array($curl, array(
      CURLOPT_URL => 'https://apify.epayco.co/login',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json',
        'Authorization: Basic '.base64_encode($public_key.":".$private_key)
        ),
    ));

    $data = curl_exec($curl);
    $codigoRespuesta = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);
    if($codigoRespuesta === 200){
        $response = json_decode($data);

        $token = $response->token;

        $log = "[".$fec.", ".$hor."] Token:".$token."\n";
        file_put_contents('log_verify.log', $log, FILE_APPEND);

        $i1=0;
        while($i1<$obj_pag2->numregistros){
            $registro2=$obj_pag2->bd_extraer();
            $id_pago=$registro2['num_ref'];
            $id_tr=$registro2['str_det'];
            $est_pag=$registro2['est_pag'];
            $fec_tr=$registro2['fec'];
            $hor_tr=$registro2['hor'];
            $referencePayco=$registro2['resultado'];

            $x_cod_response = "";
            $est_pag = "";
            $str_det = "";

            $log = "[".$fec.", ".$hor."] id_pago:".$id_pago.", referencePayco: ".$referencePayco."\n";
            file_put_contents('log_verify.log', $log, FILE_APPEND);

            if($referencePayco==""){
                $curl = curl_init();
                $authorization = "Authorization: Bearer ".$token;

                curl_setopt_array($curl, array(
                  CURLOPT_URL => 'https://apify.epayco.co/transaction',
                  CURLOPT_RETURNTRANSFER => true,
                  CURLOPT_ENCODING => '',
                  CURLOPT_MAXREDIRS => 10,
                  CURLOPT_TIMEOUT => 0,
                  CURLOPT_FOLLOWLOCATION => true,
                  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                  CURLOPT_CUSTOMREQUEST => 'GET',
                  CURLOPT_POSTFIELDS =>'{
                    "filter":{
                        "referenceClient":"'.$id_pago.'" 
                    }
                }',
                  CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    $authorization

                  ),
                ));

                $transaction = curl_exec($curl);
                $codigoRespuesta = curl_getinfo($curl, CURLINFO_HTTP_CODE);
                curl_close($curl);
                if($codigoRespuesta === 200){
                    $transaction = json_decode($transaction, JSON_OBJECT_AS_ARRAY);

                    if(empty($transaction['data']['data'][0])){                      
                        $fechaTr=new DateTime($fec_tr." ".$hor_tr);

                        $totalSegundos = abs($fechaAct->getTimestamp() - $fechaTr->getTimestamp());
                        $totalMinutos=$totalSegundos/60;

                        $log = "[".$fec.", ".$hor."] fechaAct:".$fec." ".$hor.", fechaTr:".$fec_tr." ".$hor_tr." total_minutos :".$totalMinutos."\n";
                        file_put_contents('log_verify.log', $log, FILE_APPEND);

                        if($totalMinutos>=60){
                            $x_cod_response = "10";
                            $est_pag = "Abandonada";
                        }else{
                            $x_cod_response = "";
                            $est_pag = "Iniciada";
                        }

                        $referencePayco = "";
                    }else{
                        $referencePayco = $transaction['data']['data'][0]['referencePayco'];
                    }
                }else{
                    goto continuar;
                }
            }
            $log = "[".$fec.", ".$hor."] referencePayco: ".$referencePayco."\n";
            file_put_contents('log_verify.log', $log, FILE_APPEND);
            if($referencePayco!=""){
                if($transaction['data']['data'][0]['status']=='Abandonada'){
                    $x_cod_response = "10";
                    $est_pag = "Abandonada";
                }else{
                    $curl = curl_init();
                    $authorization = "Authorization: Bearer ".$response->token;

                    curl_setopt_array($curl, array(
                      CURLOPT_URL => 'https://apify.epayco.co/transaction/detail',
                      CURLOPT_RETURNTRANSFER => true,
                      CURLOPT_ENCODING => '',
                      CURLOPT_MAXREDIRS => 10,
                      CURLOPT_TIMEOUT => 0,
                      CURLOPT_FOLLOWLOCATION => true,
                      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                      CURLOPT_CUSTOMREQUEST => 'GET',
                      CURLOPT_POSTFIELDS =>'{
                        "filter":{
                            "referencePayco":"'.$referencePayco.'" 
                        }
                    }',
                      CURLOPT_HTTPHEADER => array(
                        'Content-Type: application/json',
                        $authorization

                      ),
                    ));

                    $transaction1 = curl_exec($curl);
                    $codigoRespuesta = curl_getinfo($curl, CURLINFO_HTTP_CODE);
                    curl_close($curl);
                    $log = "[".$fec.", ".$hor."] codigoRespuesta:".$codigoRespuesta."\n";
                    file_put_contents('log_verify.log', $log, FILE_APPEND);
                    if($codigoRespuesta === 200){
                        $log = "[".$fec.", ".$hor."] transaction1:".$transaction1."\n";
                        file_put_contents('log_verify.log', $log, FILE_APPEND);

                        $str_det = $transaction1;

                        $transaction1 = json_decode($transaction1, JSON_OBJECT_AS_ARRAY);
                        if(!empty($transaction1['data']['allLogs'])){
                            $x_cod_response = $transaction1['data']['allLogs'][0]['x_cod_response'];
                            $est_pag = $transaction1['data']['allLogs'][0]['x_response'];
                            $str_det = json_encode($transaction1['data']['allLogs'][0]);
                        }else{
                            if(isset($transaction1['data']['response'])){
                                if($transaction1['data']['response']=='Aprobada'){
                                    $x_cod_response = "1";
                                    $est_pag = $transaction1['data']['status'];
                                }
                            }
                        }

                        if($x_cod_response==""){                        
                            $x_cod_response = $transaction1['data']['log']['x_cod_response'];
                            $est_pag = $transaction1['data']['log']['x_response'];
                            $str_det = json_encode($transaction1['data']['log']);
                        }
                    }else{
                        goto continuar;
                    }
                }
            }

            $log = "[".$fec.", ".$hor."] x_cod_response:".$x_cod_response."\n";
            file_put_contents('log_verify.log', $log, FILE_APPEND);
            $log = "[".$fec.", ".$hor."] est_pag:".$est_pag."\n";
            file_put_contents('log_verify.log', $log, FILE_APPEND);
            $log = "[".$fec.", ".$hor."] str_det:".$str_det."\n";
            file_put_contents('log_verify.log', $log, FILE_APPEND);

            if($x_cod_response != ""){

                $condicion="num_ref='".$id_pago."'";
                $valores = "est='".$x_cod_response."', resultado='".$referencePayco."', est_pag='".$est_pag."', str_det='".$str_det."'";
                $obj_pag->bd_modificar_cond("v44t",$valores,$condicion);
                
                if($x_cod_response=="1"){
                    $log = "-----------------> Fue aprobado posteriormente\n";
                    file_put_contents('log_.log', $log, FILE_APPEND);

                    $obj_pag3->bd_consultar ("Select cod_est, nom_est, sum(val_pag) from v45t where (num_ref='".$id_pago."') group by cod_est, nom_est");
                    if ($obj_pag3->numregistros > 0)
                    {
                        $k=0;
                        $mat_cp="";
                        while($k<$obj_pag3->numregistros){
                            $registro3=$obj_pag3->bd_extraer();

                            $obj_pag4->bd_consultar ("Select cp0, cp17 from v15t where (cp17='".$id_pago."') and (cp5='".$registro3['cod_est']."')");
                            if ($obj_pag4->numregistros == 0){
                                $mat_cp=$registro2['fec'].";".$registro3['cod_est'].";".$registro3[2].";".$registro3[2].";".$id_pago.";".$registro3['nom_est'].";".$registro2['usu'].";";
                                $obj_pag->bd_consultar ("Select * from v45t where (num_ref='".$id_pago."') and (cod_est='".$registro3['cod_est']."') order by id");
                                if ($obj_pag->numregistros > 0)
                                {
                                    $i=0;
                                    $mat_tip="";
                                    $mat_con="";
                                    $mat_det="";
                                    $mat_val="";
                                    $mat_cue="";
                                    $mat_gru="";
                                    $mat_est_nue="";
                                    $mat_ano="";
                                    while($i<$obj_pag->numregistros){
                                        $registro=$obj_pag->bd_extraer();
                                        $mat_ano.=$registro['ano'].";";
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
                                        if($registro['val_pen']!=0){
                                            $mat_tip.=$registro['tip'].";";
                                            $mat_det.=$registro['det'].";";
                                            $mat_val.=$registro['val_pen'].";";
                                            $mat_cue.=$num_cue.";";
                                            $mat_gru.=$registro['gru'].";";
                                            $mat_est_nue.=$registro['est_nue'].";";
                                            if($registro['cod_otr']==""){
                                                if($registro['tip']=="P"){
                                                    $mat_con.="Pensión;";
                                                }else{
                                                    $mat_con.="Matrícula;";
                                                }
                                            }else{
                                                $mat_con.=$registro['cod_otr'].";";
                                            }
                                        }
                                        if($registro['val_san']!=0){
                                            $mat_tip.=$registro['tip'].";";
                                            $mat_con.="Sanción;";
                                            $mat_det.="Sanción ".$obj_fun->mes_texto($registro['mes']).";";
                                            $mat_val.=$registro['val_san'].";";
                                            $mat_cue.=$num_cue.";";
                                            $mat_gru.=$registro['gru'].";";
                                            $mat_est_nue.=$registro['est_nue'].";";
                                        }

                                        if($registro['val_otr']!=0){
                                            $obj_pag1->bd_consultar ("Select * from v46t where (num_ref='".$id_pago."') and (id_cue='$num_cue') order by id");
                                            if ($obj_pag1->numregistros > 0)
                                            {
                                                $j=0;
                                                while($j<$obj_pag1->numregistros){
                                                    $registro1=$obj_pag1->bd_extraer();
                                                    $mat_tip.=$registro['tip'].";";
                                                    $mat_con.=$registro1['des'].";";
                                                    $mat_det.=$registro1['det'].";";
                                                    $mat_val.=$registro1['val'].";";
                                                    $mat_cue.=$num_cue.";";
                                                    $mat_gru.=$registro['gru'].";";
                                                    $mat_est_nue.=$registro['est_nue'].";";
                                                    $j++;
                                                }
                                            }
                                        }
                                        $i++;
                                    }
                                    recaudo_transferencias_cruzar_formulario_guardar($mat_cp,$mat_tip,$mat_con,$mat_det,$mat_val,$mat_cue,$mat_gru,$mat_est_nue,$mat_ano);
                                }
                            }
                            $k++;
                        }
                    }
                    $condicion="num_ref='".$id_pago."'";
                    $valores = "http_sent='HTTP/1.1 200'";
                    $obj_pag->bd_modificar_cond("v44t",$valores,$condicion);

                    header("HTTP/1.1 200 OK");
                }
                    
            }
continuar:
            $i1++;
        }
    }
}

function recaudo_transferencias_cruzar_formulario_guardar($mat_cp,$mat_tip,$mat_con,$mat_det,$mat_val,$mat_cue,$mat_gru, $mat_est_nue, $mat_ano){
    $obj_fun= new functions();
    $var_cp=explode(';',$mat_cp);
    $tip=explode(';',$mat_tip);
    $con=explode(';',$mat_con);
    $des=explode(';',$mat_det);
    $val=explode(';',$mat_val);
    $cue=explode(';',$mat_cue);
    $gru=explode(';',$mat_gru);
    $est_nue=explode(';',$mat_est_nue);
    $ano_ins=explode(';',$mat_ano);
    $val_for=$var_cp[2];
    $pag=0;
    $cam=0;

    date_default_timezone_set("America/Bogota");

    $hor=date('H:i', time());
    $fec=date('Y-m-d', time());
    $fec_rec=date('Y-m-d', strtotime($var_cp[0]));
    $ano_rec=date('Y', strtotime($fec_rec));
    $mes_rec=date('m', strtotime($fec_rec));
    
    $nom=$var_cp[6];
    if(isset($_SERVER["HTTP_X_FORWARDED_FOR"])){ 
        $ip1=$_SERVER['REMOTE_ADDR']; 
        $ip2=$_SERVER['HTTP_X_FORWARDED_FOR']; 
    }else{ 
        $ip1=$_SERVER['REMOTE_ADDR'];
        $ip2="";
    }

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

    $cod_for = "";
    $des_for = "";
    $cod_ent = "";

    $sql="Select * from m17t where (cp14='1')";
    $obj_bd->bd_consultar($sql);
    if ($obj_bd->numregistros > 0)
    {
        $r = $obj_bd->bd_extraer();
        $cod_for = $r['cp0'];
        $des_for = $r['cp1'];
        $cod_ent = $r['cp2'];
    }

    //grabar el recibo sin número de recibo
    $cp[0]="";
    $cp[1]=($fec_rec);
    $cp[2]=($ano_rec);
    $cp[3]=($hor);
    $cp[4]=($var_cp[2]);
    $cp[5]=($var_cp[1]);    
    $cp[6]=($var_cp[5]); 
    $cp[7]=($gru[0]);
    $cp[8]="";
    $cp[9]="";
    $cp[10]="";
    $cp[11]=($nom);
    $cp[12]=($ip1);
    $cp[13]=($ip2);
    $cp[14]=($fec);
    $cp[15]=($hor);
    $cp[16]="";
    $cp[17]=$var_cp[4];
    $cp[18]=$cod_ent;
    $cp[19]="";
    $cp[20]=$cod_for;
    $cp[21]="";
    $cp[22]=$ano_ins[0];

    $obj_bd->bd_guardar("v15t",$cp);

    //buscar el ultimo recibo elaborado por el usuario y que esté vacío para sumarle al consecutivo inicial el Id
    $consecutivo=0;
    $id=0;
    $sql="Select * from m13t";
    
    $obj_bd1->bd_consultar($sql);
    if ($obj_bd1->numregistros!=0){
        $r1 = $obj_bd1->bd_extraer();
        $consecutivo=($r1['cp1']);          

        $sql="Select * from v15t where (cp11='{$nom}') and (cp0='0')";
        
        $obj_bd2->bd_consultar($sql);
        if ($obj_bd2->numregistros!=0){
            $r2 = $obj_bd2->bd_extraer();
            $id=$r2['id'];
            $consecutivo=$consecutivo+$r2['id'];

            
            $condicion  = "id='{$r2['id']}'";
            $valores    = "cp0 = '{$consecutivo}'";
            $obj_bd->bd_modificar_cond("v15t",$valores,$condicion);
        }
    }

    //debe comenzar a buscar las cuentas que son afectadas por el abono
    $max=count($tip);
    for($i=0;$i<$max;$i++)
    {
        $mat_niv=explode("-",$gru[$i]);
        $niv=$mat_niv[0];
        if($val[$i]!=""){
            if($val[$i]!="0"){
                $cue_puc="";
                $cod_con="";
                $des_con="";
                $registrar=1;
                $cc1="";
                $cc2="";
                $cod_for_ele="";
                if($cue[$i]!="0"){
                    $sql="Select * from v01t where (id='".$cue[$i]."')";
                    
                    $obj_bd3->bd_consultar($sql);
                    if ($obj_bd3->numregistros > 0)
                    {
                        $r3 = $obj_bd3->bd_extraer();
                        $fec_lim=date("Y-m-d",strtotime(($r3['cp11'])));
                        $m_fec=intval(date('m', strtotime(($r3['cp11']))));
                        $a_fec=intval(date('Y', strtotime(($r3['cp11']))));
                        $nue_sal=0;
                        if($fec_rec<=$fec_lim){
                            if(($r3['cp10'])==($val[$i])){
                                $nue_sal_sr=0;
                                $nue_sal_cr=0;
                            }else{
                                $nue_sal_sr=($r3['cp10'])-($val[$i]);
                                $nue_sal_cr=($r3['cp16'])-($val[$i]);
                            }
                            $nue_sal=$nue_sal_sr;
                        }else{
                            if(($r3['cp16'])==($val[$i])){
                                $nue_sal_sr=0;
                                $nue_sal_cr=0;
                            }else{
                                if(($r3['cp0'])=="M"){
                                    if($est_nue[$i]=="1"){
                                        if(($r3['cp10'])==($val[$i])){
                                            $nue_sal_sr=0;
                                            $nue_sal_cr=0;
                                        }else{
                                            $nue_sal_sr=($r3['cp10'])-($val[$i]);
                                            $nue_sal_cr=($r3['cp16'])-($val[$i]);
                                        }
                                        $nue_sal=$nue_sal_sr;
                                    }else{
                                        $nue_sal_sr=($r3['cp10'])-($val[$i]);
                                        $nue_sal_cr=($r3['cp16'])-($val[$i]);
                                        if($nue_sal_sr<0){
                                            $nue_sal_sr=0;
                                        }
                                        if($nue_sal_cr<0){
                                            $nue_sal_cr=0;
                                        }
                                        $nue_sal=$nue_sal_cr;
                                    }
                                }else{
                                    if($con[$i]!="Sanción"){
                                        $nue_sal_sr=($r3['cp10'])-($val[$i]);
                                    }
                                    $nue_sal_cr=($r3['cp16'])-($val[$i]);
                                    if($nue_sal_sr<0){
                                        $nue_sal_sr=0;
                                    }
                                    if($nue_sal_cr<0){
                                        $nue_sal_cr=0;
                                    }
                                    $nue_sal=$nue_sal_cr;
                                }
                            }                               
                        }
                        $val_pag=($r3['cp23'])+$val[$i];

                        $condicion  = "id='".$cue[$i]."'";
                        $valores    = "cp10 = '{$nue_sal_sr}', cp16='{$nue_sal_cr}', cp23='{$val_pag}', cp38='$fec_rec'";
                        $obj_bd->bd_modificar_cond("v01t",$valores,$condicion);

                        $cp1[0]=($consecutivo);
                        $cp1[1]=($cue[$i]);
                        $cp1[2]=($val[$i]);
                        $cp1[3]=($nue_sal);

                        $obj_bd->bd_guardar("v16t",$cp1);

                        if($con[$i]!="Sanción"){
                            $cp2[0]=$cp[5];
                            $cp2[1]=$cp[6];
                            $cp2[2]=$cp[1];
                            $cp2[3]=("-");
                            $cp2[4]=$cp1[1];
                            $cp2[5]=("");
                            $cp2[6]=($consecutivo);
                            $cp2[7]=("Pago o Abono a cuenta");
                            $cp2[8]=$cp1[2];
                            $cp2[9]=$cp1[3];
                            $cp2[10]=$cp[1];
                            $cp2[11]=($ano_rec);
                            
                            $obj_bd6->bd_guardar("v09t",$cp2);
                        }
                    }
                    
                    if($tip[$i]=="M"){

                        $obj_bd4->bd_consultar("Select * from m23t where (cp0='{$niv}')");
                        if ($obj_bd4->numregistros!=0){
                            $r4 = $obj_bd4->bd_extraer();
                            $cc1=$r4['cp4'];
                            $cc2=$r4['cp5'];
                            $cod_for_ele=$r4['cp6'];
                            $pag_ant='';
                            $mes_ant='';
                            $ano_ant='';
                            $mes=date('m', strtotime($fec_rec));
                            switch ($con[$i]){
                                case "Matrícula":
                                    if($fec_rec<=$fec_lim){
                                        $cue_puc=$r4["cp1"];
                                        $pag_ant=('1');
                                        $mes_ant=($m_fec);
                                        $ano_ant=($a_fec);
                                    }else{
                                        $cue_puc=$r4["cp2"];
                                    }
                                    break;
                                case "Sanción":
                                    $cue_puc=$r4["cp3"];
                                    break;
                                case "Otros":
                                    $obj_bd5->bd_consultar("Select * from v24t where (cp0='".($cue[$i])."') and (cp2='".($des[$i])."')");
                                    if ($obj_bd5->numregistros!=0){
                                        $r5 = $obj_bd5->bd_extraer();

                                        $cp3[0]=($consecutivo);
                                        $cp3[1]=($tip[$i]);
                                        $cp3[2]=$r5['cp1'];
                                        $cp3[3]=$r5['cp2'];
                                        $cp3[4]=(($r5['cp2'])." ".$obj_fun->mes_texto(($r3['cp5']))." de ".($r3['cp4']));
                                        $cp3[5]=($val[$i]);
                                        if($fec_rec<=$fec_lim){
                                            $cp3[6]=$r5['cp5'];
                                            $pag_ant=('1');
                                            $mes_ant=($m_fec);
                                            $ano_ant=($a_fec);
                                        }else{
                                            $cp3[6]=$r5['cp4'];
                                        }
                                        $cp3[7]=$r5['cp6'];
                                        $cp3[8]=$r5['cp7'];
                                        $cp3[9]=$pag_ant;
                                        $cp3[10]=$mes_ant;
                                        $cp3[11]=($cue[$i]);
                                        $cp3[12]=$ano_ant;
                                        $cp3[13]=$r5['cp9'];
                                        $cp3[14]=('F');

                                        $obj_bd6->bd_guardar("v17t",$cp3);

                                        $nvo=($r5['cp3'])-$val[$i];

                                        $condicion  = "(cp0='".($cue[$i])."') and (cp2='".($des[$i])."')";
                                        $valores    = "cp3 = '{$nvo}'";
                                        $obj_bd6->bd_modificar_cond("v24t",$valores,$condicion);
                                    }
                                    $registrar=0;
                                    break;
                            }
                        }
                    }
                    if($tip[$i]=="P"){
                        $obj_bd4->bd_consultar("Select * from m24t where (cp0='{$niv}')");
                        if ($obj_bd4->numregistros!=0){
                            $r4 = $obj_bd4->bd_extraer();
                            $cc1=$r4['cp8'];
                            $cc2=$r4['cp9'];
                            $cod_for_ele="";
                            $mes=date('m', strtotime($fec_rec));
                            $ano=date('Y', strtotime($fec_rec));
                            $ano_fec=date('Y', strtotime($fec_lim));
                            
                            switch ($con[$i]){
                                case "Pensión":
                                    
                                    $pag_ant='';
                                    $mes_ant='';
                                    $ano_ant='';
                                    
                                    if($ano<$ano_fec){
                                        $cue_puc=$r4["cp3"];
                                        $pag_ant=('1');
                                        $mes_ant=($m_fec);
                                        $ano_ant=($a_fec);
                                    }else{
                                        if($ano>$ano_fec){
                                            $cue_puc=$r4["cp4"];
                                        }else{
                                            $can_mes=($m_fec-$mes);
                                            if($can_mes<=0){
                                                $cue_puc=$r4["cp1"];
                                            }else{
                                                $cue_puc=$r4["cp3"];
                                                $pag_ant=('1');
                                                $mes_ant=($m_fec);
                                                $ano_ant=($a_fec);
                                            }
                                        }
                                    }
                                    break;
                                case "Sanción":
                                    if($ano>$ano_fec){
                                        $cue_puc=$r4["cp6"];
                                    }else{
                                        $cue_puc=$r4["cp5"];
                                    }
                                    break;
                                case "Otros":
                                    $obj_bd->bd_consultar("Select * from v21t where (cp0='".($cue[$i])."') and (cp2='".($des[$i])."')");
                                    if ($obj_bd->numregistros!=0){
                                        $r5 = $obj_bd->bd_extraer();

                                        $cp3[0]=($consecutivo);
                                        $cp3[1]=($tip[$i]);
                                        $cp3[2]=$r5['cp1'];
                                        $cp3[3]=$r5['cp2'];
                                        $cp3[4]=(($r5['cp2'])." ".$obj_fun->mes_texto(($r3['cp5']))." de ".($r3['cp4']));
                                        $cp3[5]=($val[$i]);
                                        $pag_ant='';
                                        $mes_ant='';
                                        $ano_ant='';
                                        $mes=date('m', strtotime($fec_rec));
                                        if($ano<$ano_fec){
                                            $cp3[6]=$r5['cp9'];
                                            $pag_ant=('1');
                                            $mes_ant=($m_fec);
                                            $ano_ant=($a_fec);
                                        }else{
                                            if($ano>$ano_fec){
                                                $cp3[6]=$r5['cp5'];
                                            }else{
                                                
                                                $can_mes=($m_fec-$mes);
                                                if($can_mes<=0){
                                                    $cp3[6]=$r5['cp5'];
                                                }else{
                                                    $cp3[6]=$r5['cp9'];
                                                    $pag_ant=('1');
                                                    $mes_ant=($m_fec);
                                                    $ano_ant=($a_fec);
                                                }
                                            }
                                        }
                                        $cp3[7]=$r5['cp6'];
                                        $cp3[8]=$r5['cp7'];
                                        $cp3[9]=$pag_ant;
                                        $cp3[10]=$mes_ant;
                                        $cp3[11]=($cue[$i]);
                                        $cp3[12]=$ano_ant;

                                        $obj_bd6->bd_guardar("v17t",$cp3);

                                        $nvo=($r5['cp3'])-$val[$i];

                                        $condicion  = "(cp0='".($cue[$i])."') and (cp2='".($des[$i])."')";
                                        $valores    = "cp3 = '{$nvo}'";
                                        $obj_bd6->bd_modificar_cond("v21t",$valores,$condicion,"No");
                                        if($r5['cp12']=='1'){
                                            $obj_bd1 = new data();
                                            $obj_bd1->bd_base($obj_bd1->bdatos_pacad.$r3['cp4']);
                                            $obj_bd1->bd_consultar("select id from v48t where cod_est='{$var_cp[1]}' and est='Aprobado'","no");
                                            if($obj_bd1->numregistros>0){
                                                $r_ins = $obj_bd1->bd_extraer();
                                                $id_ins = $r_ins['id'];

                                                $obj_bd1->bd_consultar("select pag".$r3['cp5']." from v49t where id_ins='$id_ins'","no");
                                                if($obj_bd1->numregistros>0){
                                                    $r_con = $obj_bd1->bd_extraer();
                                                    $val_pag = $r_con['pag'.$r3['cp5']];
                                                }

                                                $nue_pag = $val_pag + $val[$i];

                                                $condicion = "(id_ins='$id_ins')";
                                                $valores = "pag".$r3['cp5']."='$nue_pag'";
                                                $obj_bd1->bd_modificar_cond('v49t',$valores,$condicion,"no");
                                            }
                                            $obj_bd1->bd_desconectar();
                                        }
                                    }
                                    $registrar=0;
                                    break;
                            }
                        }
                    }
                    $cod_con="";
                    $des_con=($con[$i]);
                    if($tip[$i]=="O"){
                        $sql="Select * from m09t where (cp0='{$con[$i]}')";
                        $obj_bd4->bd_consultar($sql);
                        if ($obj_bd4->numregistros > 0)
                        {
                            $r4 = $obj_bd4->bd_extraer();
                            $cod_con=($con[$i]);
                            $des_con=$r4['cp1'];

                            $cod_for_ele=$r4['cp14'];

                            if($r4['cp18']=="1"){
                                $obj_bd7 = new data();
                                $obj_bd7->bd_base($obj_bd7->bdatos_pacad.$ano_ins[$i]);
                                $condicion  = "(cod_est='".$var_cp[1]."')";
                                $valores    = "pag_ins = '1'";
                                $obj_bd7->bd_modificar_cond("m10t",$valores,$condicion,"No");
                                $obj_bd7->bd_desconectar();
                            }
                            
                            $pag_ant='';
                            $mes_ant='';
                            $ano_ant='';

                            if($a_fec<$ano_rec){
                                $cue_puc=$r4['cp7'];
                            }else{
                                if($r4['cp24']==""){
                                    $cc1=$r4['cp8'];
                                    $cc2=$r4['cp9'];
                                
                                    if(($a_fec==$ano_rec)&&($m_fec<=$mes_rec)){
                                        $cue_puc=$r4['cp2'];
                                    }else{
                                        $pag_ant=('1');
                                        $ano_ant=($a_fec);

                                        if(($r4['cp11']=="")||($r4['cp11']=="0")){
                                            $cue_puc=$r4['cp2'];
                                        }else{
                                            $cue_puc=$r4['cp11'];
                                        }
                                        if(($r4['cp10']=="1")&&($r4['cp12']!=0)){  //no maneja anticipo
                                            $mes_ant=$r4['cp12'];
                                        }else{
                                            $mes_ant=$m_fec;
                                        }
                                    }
                                }else{
                                    //se van a tomar las cuentas de la pensión
                                    $obj_bd4->bd_consultar("Select * from m25t where (cp0='{$r4['cp25']}') AND (cp1='{$niv}')","No");
                                    if ($obj_bd4->numregistros!=0){
                                        $r5 = $obj_bd4->bd_extraer();
                                        $cc1=$r5['cp3'];
                                        $cc2=$r5['cp4'];

                                        $cod_for_ele="";
                                        
                                        if(($a_fec==$ano_rec)&&($m_fec<=$mes_rec)){
                                            $cue_puc=$r5['cp2'];
                                        }else{
                                            $pag_ant=('1');
                                            $ano_ant=($a_fec);

                                            if(($r4['cp11']=="")||($r4['cp11']=="0")){
                                                $cue_puc=$r5['cp2'];
                                            }else{
                                                $cue_puc=$r5['cp6'];
                                            }
                                            if(($r4['cp10']=="1")&&($r4['cp12']!=0)){  //no maneja anticipo
                                                $mes_ant=$r4['cp12'];
                                            }else{
                                                $mes_ant=$m_fec;
                                            }
                                        }
                                    }
                                }
                            }
                            if($r4['cp21']=="1"){
                                $obj_bd1 = new data();
                                $obj_bd1->bd_base($obj_bd1->bdatos_pacad.$r3['cp4']);
                                $obj_bd1->bd_consultar("select id from v48t where cod_est='{$var_cp[1]}' and est='Aprobado'","no");
                                if($obj_bd1->numregistros>0){
                                    $r_ins = $obj_bd1->bd_extraer();
                                    $id_ins = $r_ins['id'];

                                    $obj_bd1->bd_consultar("select pag".$r3['cp5']." from v49t where id_ins='$id_ins'","no");
                                    if($obj_bd1->numregistros>0){
                                        $r_con = $obj_bd1->bd_extraer();
                                        $val_pag = $r_con['pag'.$r3['cp5']];
                                    }

                                    $nue_pag = $val_pag + $val[$i];

                                    $condicion = "(id_ins='$id_ins')";
                                    $valores = "pag".$r3['cp5']."='$nue_pag'";
                                    $obj_bd1->bd_modificar_cond('v49t',$valores,$condicion,"no");
                                }
                                $obj_bd1->bd_desconectar();
                            }
                        }
                    }
                }else{
                    if($tip[$i]=="O"){
                        $pag_ant='';
                        $mes_ant='';
                        $ano_ant='';

                        $sql="Select * from m09t where (cp0='{$con[$i]}')";
                        $obj_bd4->bd_consultar($sql);
                        if ($obj_bd4->numregistros > 0)
                        {
                            $r4 = $obj_bd4->bd_extraer();
                            $cod_con=($con[$i]);
                            $des_con=$r4['cp1'];

                            $cc1=$r4['cp8'];
                            $cc2=$r4['cp9'];
                            if($r4['cp13']=="1"){$cod_for_ele=$r4['cp14'];}

                            if($r4['cp18']=="1"){
                                $obj_bd7 = new data();
                                $obj_bd7->bd_base($obj_bd7->bdatos_pacad.$ano_ins[$i]);
                                $condicion  = "(cod_est='".$var_cp[1]."')";
                                $valores    = "pag_ins = '1'";
                                $obj_bd7->bd_modificar_cond("m10t",$valores,$condicion,"No");
                                $obj_bd7->bd_desconectar();
                            }
                            
                            $pag_ant='';
                            $mes_ant='';
                            $ano_ant='';
                            $mes=date('m', strtotime($fec_rec));
                            $ano=date('Y', strtotime($fec_rec));

                            if($r4['cp10']!="1"){  //no maneja anticipo
                                $cue_puc=$r4['cp2'];
                            }else{
                                if($ano_ins[$i]==$ano){
                                    $cue_puc=$r4['cp2'];
                                }else{
                                    if($ano_ins[$i]<$ano_rec){
                                        $cue_puc=$r4['cp7'];
                                    }else{
                                        $cue_puc=$r4['cp11'];
                                        $pag_ant=('1');
                                        $mes_ant=$r4['cp12'];
                                        $ano_ant=($ano);
                                    }
                                }
                            }
                        }
                    }
                }
                if($registrar==1){
                    $cp3[0]=($consecutivo);
                    $cp3[1]=($tip[$i]);
                    $cp3[2]=$cod_con;
                    $cp3[3]=$des_con;
                    $cp3[4]=($des[$i]);
                    $cp3[5]=($val[$i]);
                    $cp3[6]=$cue_puc;
                    $cp3[7]=$cc1;
                    $cp3[8]=$cc2;
                    $cp3[9]=$pag_ant;
                    $cp3[10]=$mes_ant;
                    $cp3[11]=($cue[$i]);
                    $cp3[12]=$ano_ant;
                    $cp3[13]=$cod_for_ele;
                    $cp3[14]=('F');

                    $obj_bd->bd_guardar("v17t",$cp3);
                }
            }
        }
    }

    if(($val_for)!=""){
        if(($val_for)!="0"){
            $cp4[0]=($consecutivo);
            $cp4[1]=($cod_for);
            $cp4[2]=$des_for;
            $cp4[3]=($val_for);
            $cp4[4]=($pag);
            $cp4[5]=($cam);

            $sql="Select * from m07t where (cp0='$cod_ent')";
            $obj_bd5->bd_consultar($sql);
            if ($obj_bd5->numregistros > 0)
            {
                $r5 = $obj_bd5->bd_extraer();
            }
            $cp4[6]=$r5['cp3'];
            $cp4[7]=$r5['cp4'];

            $obj_bd->bd_guardar("v18t",$cp4);
        }
    }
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
                    $cp[38]="0000-00-00";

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