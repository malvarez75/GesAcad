<?php
error_reporting(E_ALL); // Error/Exception engine, always use E_ALL
ini_set('ignore_repeated_errors', TRUE); // always use TRUE
ini_set('display_errors', FALSE); // Error/Exception display, use FALSE only in production environment or real server. Use TRUE in development environment
ini_set('log_errors', TRUE); // Error/Exception file logging engine.
date_default_timezone_set("America/Bogota");
ini_set("error_log", "php-error.log");
error_log( "Inicio de Aplicación" );

date_default_timezone_set("America/Bogota");

$hor=date('H:i', time());
$fec=date('Y-m-d', time());

if(file_exists("error_log")){
    unlink("error_log");
}

@session_start();
$_SESSION['ie']=$_REQUEST['ie'];

require('../../class_'.$_SESSION['ie'].'/sources.php');
require('../../class/functions.php');
require('../../class/data.php');

$datosRecibidos=array();

$x_id_factura="";

if(isset($_GET['x_cust_id_cliente'])){$x_cust_id_cliente = $_GET['x_cust_id_cliente']; $datosRecibidos += array("x_cust_id_cliente" => $x_cust_id_cliente);}
if(isset($_GET['x_ref_payco'])){$x_ref_payco = $_GET['x_ref_payco']; $datosRecibidos += array("x_ref_payco" => $x_ref_payco);}
if(isset($_GET['x_id_factura'])){$x_id_factura = $_GET['x_id_factura']; $datosRecibidos += array("x_id_factura" => $x_id_factura);}
if(isset($_GET['x_id_invoice'])){$x_id_invoice = $_GET['x_id_invoice']; $datosRecibidos += array("x_id_invoice" => $x_id_invoice);}
if(isset($_GET['x_description'])){$x_description = $_GET['x_description']; $datosRecibidos += array("x_description" => $x_description);}
if(isset($_GET['x_amount'])){$x_amount = $_GET['x_amount']; $datosRecibidos += array("x_amount" => $x_amount);}
if(isset($_GET['x_amount_country'])){$x_amount_country = $_GET['x_amount_country']; $datosRecibidos += array("x_amount_country" => $x_amount_country);}
if(isset($_GET['x_amount_ok'])){$x_amount_ok = $_GET['x_amount_ok']; $datosRecibidos += array("x_amount_ok" => $x_amount_ok);}
if(isset($_GET['x_tax'])){$x_tax = $_GET['x_tax']; $datosRecibidos += array("x_tax" => $x_tax);}
if(isset($_GET['x_tax_ico'])){$x_tax_ico = $_GET['x_tax_ico']; $datosRecibidos += array("x_tax_ico" => $x_tax_ico);}
if(isset($_GET['x_amount_base'])){$x_amount_base = $_GET['x_amount_base']; $datosRecibidos += array("x_amount_base" => $x_amount_base);}
if(isset($_GET['x_currency_code'])){$x_currency_code = $_GET['x_currency_code']; $datosRecibidos += array("x_currency_code" => $x_currency_code);}
if(isset($_GET['x_bank_name'])){$x_bank_name = $_GET['x_bank_name']; $datosRecibidos += array("x_bank_name" => $x_bank_name);}
if(isset($_GET['x_cardnumber'])){$x_cardnumber = $_GET['x_cardnumber']; $datosRecibidos += array("x_cardnumber" => $x_cardnumber);}
if(isset($_GET['x_quotas'])){$x_quotas = $_GET['x_quotas']; $datosRecibidos += array("x_quotas" => $x_quotas);}
if(isset($_GET['x_respuesta'])){$x_respuesta = $_GET['x_respuesta']; $datosRecibidos += array("x_respuesta" => $x_respuesta);}
if(isset($_GET['x_response'])){$x_response = $_GET['x_response']; $datosRecibidos += array("x_response" => $x_response);}
if(isset($_GET['x_approval_code'])){$x_approval_code = $_GET['x_approval_code']; $datosRecibidos += array("x_approval_code" => $x_approval_code);}
if(isset($_GET['x_transaction_id'])){$x_transaction_id = $_GET['x_transaction_id']; $datosRecibidos += array("x_transaction_id" => $x_transaction_id);}
if(isset($_GET['x_fecha_transaccion'])){$x_fecha_transaccion = $_GET['x_fecha_transaccion']; $datosRecibidos += array("x_fecha_transaccion" => $x_fecha_transaccion);}
if(isset($_GET['x_transaction_date'])){$x_transaction_date = $_GET['x_transaction_date']; $datosRecibidos += array("x_transaction_date" => $x_transaction_date);}
if(isset($_GET['x_cod_respuesta'])){$x_cod_respuesta = $_GET['x_cod_respuesta']; $datosRecibidos += array("x_cod_respuesta" => $x_cod_respuesta);}
if(isset($_GET['x_cod_response'])){$x_cod_response = $_GET['x_cod_response']; $datosRecibidos += array("x_cod_response" => $x_cod_response);}
if(isset($_GET['x_response_reason_text'])){$x_response_reason_text = $_GET['x_response_reason_text']; $datosRecibidos += array("x_response_reason_text" => $x_response_reason_text);}
if(isset($_GET['x_errorcode'])){$x_errorcode = $_GET['x_errorcode']; $datosRecibidos += array("x_errorcode" => $x_errorcode);}
if(isset($_GET['x_cod_transaction_state'])){$x_cod_transaction_state = $_GET['x_cod_transaction_state']; $datosRecibidos += array("x_cod_transaction_state" => $x_cod_transaction_state);}
if(isset($_GET['x_transaction_state'])){$x_transaction_state = $_GET['x_transaction_state']; $datosRecibidos += array("x_transaction_state" => $x_transaction_state);}
if(isset($_GET['x_franchise'])){$x_franchise = $_GET['x_franchise']; $datosRecibidos += array("x_franchise" => $x_franchise);}
if(isset($_GET['x_business'])){$x_business = $_GET['x_business']; $datosRecibidos += array("x_business" => $x_business);}
if(isset($_GET['x_customer_doctype'])){$x_customer_doctype = $_GET['x_customer_doctype']; $datosRecibidos += array("x_customer_doctype" => $x_customer_doctype);}
if(isset($_GET['x_customer_document'])){$x_customer_document = $_GET['x_customer_document']; $datosRecibidos += array("x_customer_document" => $x_customer_document);}
if(isset($_GET['x_customer_name'])){$x_customer_name = $_GET['x_customer_name']; $datosRecibidos += array("x_customer_name" => $x_customer_name);}
if(isset($_GET['x_customer_lastname'])){$x_customer_lastname = $_GET['x_customer_lastname']; $datosRecibidos += array("x_customer_lastname" => $x_customer_lastname);}
if(isset($_GET['x_customer_email'])){$x_customer_email = $_GET['x_customer_email']; $datosRecibidos += array("x_customer_email" => $x_customer_email);}
if(isset($_GET['x_customer_phone'])){$x_customer_phone = $_GET['x_customer_phone']; $datosRecibidos += array("x_customer_phone" => $x_customer_phone);}
if(isset($_GET['x_customer_movil'])){$x_customer_movil = $_GET['x_customer_movil']; $datosRecibidos += array("x_customer_movil" => $x_customer_movil);}
if(isset($_GET['x_customer_ind_pais'])){$x_customer_ind_pais = $_GET['x_customer_ind_pais']; $datosRecibidos += array("x_customer_ind_pais" => $x_customer_ind_pais);}
if(isset($_GET['x_customer_country'])){$x_customer_country = $_GET['x_customer_country']; $datosRecibidos += array("x_customer_country" => $x_customer_country);}
if(isset($_GET['x_customer_city'])){$x_customer_city = $_GET['x_customer_city']; $datosRecibidos += array("x_customer_city" => $x_customer_city);}
if(isset($_GET['x_customer_address'])){$x_customer_address = $_GET['x_customer_address']; $datosRecibidos += array("x_customer_address" => $x_customer_address);}
if(isset($_GET['x_customer_ip'])){$x_customer_ip = $_GET['x_customer_ip']; $datosRecibidos += array("x_customer_ip" => $x_customer_ip);}
if(isset($_GET['x_signature'])){$x_signature = $_GET['x_signature']; $datosRecibidos += array("x_signature" => $x_signature);}
if(isset($_GET['x_test_request'])){$x_test_request = $_GET['x_test_request']; $datosRecibidos += array("x_test_request" => $x_test_request);}
if(isset($_GET['x_extra1'])){$x_extra1 = $_GET['x_extra1']; $datosRecibidos += array("x_extra1" => $x_extra1);}
if(isset($_GET['x_extra2'])){$x_extra2 = $_GET['x_extra2']; $datosRecibidos += array("x_extra2" => $x_extra2);}
if(isset($_GET['x_extra3'])){$x_extra3 = $_GET['x_extra3']; $datosRecibidos += array("x_extra3" => $x_extra3);}
if(isset($_GET['x_extra4'])){$x_extra4 = $_GET['x_extra4']; $datosRecibidos += array("x_extra4" => $x_extra4);}
if(isset($_GET['x_extra5'])){$x_extra5 = $_GET['x_extra5']; $datosRecibidos += array("x_extra5" => $x_extra5);}
if(isset($_GET['x_extra6'])){$x_extra6 = $_GET['x_extra6']; $datosRecibidos += array("x_extra6" => $x_extra6);}
if(isset($_GET['x_extra7'])){$x_extra7 = $_GET['x_extra7']; $datosRecibidos += array("x_extra7" => $x_extra7);}
if(isset($_GET['x_extra8'])){$x_extra8 = $_GET['x_extra8']; $datosRecibidos += array("x_extra8" => $x_extra8);}
if(isset($_GET['x_extra9'])){$x_extra9 = $_GET['x_extra9']; $datosRecibidos += array("x_extra9" => $x_extra9);}
if(isset($_GET['x_extra10'])){$x_extra10 = $_GET['x_extra10']; $datosRecibidos += array("x_extra10" => $x_extra10);}


$log = "[".$fec.", ".$hor."] Datos:".print_r($datosRecibidos,true)."\n";
file_put_contents('log_linktopay.log', $log, FILE_APPEND);

$datosRecibidos = json_encode($datosRecibidos);

$log = "[".$fec.", ".$hor."] Datos_Json:".$datosRecibidos."\n";
file_put_contents('log_linktopay.log', $log, FILE_APPEND);

$p_cust_id_cliente = "";
$p_key = "";

$obj_fun= new functions();

$obj_bd = new data ();
$obj_bd->bd_consultar ("Select lla2_pse, lla3_pse from m01t","no");
if ($obj_bd->numregistros > 0)
{
    $reg_m01t=$obj_bd->bd_extraer();
    $p_cust_id_cliente = $obj_fun->decrypt($reg_m01t['lla2_pse']); //'prod_events_HSSdjHFGHBbAJMYUIaG0jO7mMK4h8Oj3';
    $p_key = $obj_fun->decrypt($reg_m01t['lla3_pse']); //'prod_events_HSSdjHFGHBbAJMYUIaG0jO7mMK4h8Oj3';
}

$cadena_concatenada = $p_cust_id_cliente.'^'.$p_key.'^'.$x_ref_payco.'^'.$x_transaction_id.'^'.$x_amount.'^'.$x_currency_code;

$cadena_checksum = hash("sha256", $cadena_concatenada);

$log = "[".$fec.", ".$hor."] Verify_signature:".$cadena_checksum."\n";
file_put_contents('log_linktopay.log', $log, FILE_APPEND);

$obj_fun= new functions();

$id_pago = $x_id_factura;
$log = "[".$fec.", ".$hor."] id_pago:".$id_pago."\n";
file_put_contents('log_linktopay.log', $log, FILE_APPEND);

if($id_pago!=""){
    if($cadena_checksum==$x_signature){
        $log = "[".$fec.", ".$hor."] x_signature: Iguales \n";
        file_put_contents('log_linktopay.log', $log, FILE_APPEND); 
        
        $obj_pag = new data ();
        $obj_pag1 = new data ();
        $obj_pag2 = new data ();
        $obj_pag3 = new data ();
        $obj_pag4 = new data ();
        $obj_pag4->bd_base($obj_pag4->bdatos_car);

        $obj_pag2->bd_consultar ("Select * from v44t where (num_ref='".$id_pago."')");
        if ($obj_pag2->numregistros > 0)
        {
            $registro2=$obj_pag2->bd_extraer();
            if($registro2['est']!=1){
                
                if($x_cod_response=="1"){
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
                                            //$num_cue=generar_cartera_estudiante($registro['ano'], $registro['mes'], $registro['cod_est'],$registro2['usu']);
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
                    
                    $log = "[".$fec.", ".$hor."] Datos:".print_r($documento,true)."\n";
                    file_put_contents('log_linktopay.log', $log, FILE_APPEND);
                    
                    if(EnviarPago(json_encode($documento))){
                        $condicion="num_ref='".$id_pago."'";
                        $valores = "est='".$x_cod_response."', resultado='".$x_ref_payco."', est_pag='".$x_response."', str_err='".$x_errorcode."', str_det='".$datosRecibidos."', http_sent='HTTP/1.1 200'";
                        $obj_pag->bd_modificar_cond("v44t",$valores,$condicion);

                        if($est_ins!=""){
                            $obj_bd_acad = new data();
                            $obj_bd_acad->bd_base($obj_bd_acad->bdatos_pacad.$ano_est_ins);

                            $condicion  = "(cod_est='".$est_ins."')";
                            $valores    = "pag_ins = '1'";
                            $obj_bd_acad->bd_modificar_cond("m10t",$valores,$condicion,"No");
                            $obj_bd_acad->bd_desconectar();
                        }                        
                    }else{
                        $condicion="num_ref='".$id_pago."'";
                        $valores = "str_det='".$datosRecibidos."', http_sent='HTTP/1.1 200 Error Saving Pay'";
                        $obj_pag->bd_modificar_cond("v44t",$valores,$condicion);                       
                    }

                    header("HTTP/1.1 200 OK");
                }else{
                    $condicion="num_ref='".$id_pago."'";
                    $valores = "est='".$x_cod_response."', resultado='".$x_ref_payco."', est_pag='".$x_response."', str_err='".$x_errorcode."', str_det='".$datosRecibidos."', http_sent='HTTP/1.1 200'";
                    $obj_pag->bd_modificar_cond("v44t",$valores,$condicion);  

                    header("HTTP/1.1 200");
                }
                  
            }else{
                $log = $id_pago.", ".$fec.", ".$hor.", Detalle: Pago ya autorizado\n";
                file_put_contents('log_linktopay.log', $log, FILE_APPEND);

                $condicion="num_ref='".$id_pago."'";
                $valores = "http_sent='HTTP/1.1 203 Pago ya autorizado'";
                $obj_pag->bd_modificar_cond("v44t",$valores,$condicion);

                header("HTTP/1.1 200 Already Processed");
            }
        }else{
            $log = $id_pago.", ".$fec.", ".$hor.", Detalle: ".$id_pago." Pago no existe\n";
            file_put_contents('log_linktopay.log', $log, FILE_APPEND);

            /*$condicion="num_ref='".$id_pago."'";
            $valores = "resultado='".$datosRecibidos."', http_sent='HTTP/1.1 203 Pago no existe'";
            $obj_pag->bd_modificar_cond("v44t",$valores,$condicion);*/

            header("HTTP/1.1 203 Error reference");
            
        }
    }else{
        $log = $id_pago.", ".$fec.", ".$hor.", Detalle: No coinciden los x_signature\n";
        file_put_contents('log_linktopay.log', $log, FILE_APPEND);

        $condicion="num_ref='".$id_pago."'";
        $valores = "resultado='".$datosRecibidos."', http_sent='HTTP/1.1 203 No coinciden los Checksum'";
        $obj_pag->bd_modificar_cond("v44t",$valores,$condicion);

        header("HTTP/1.1 203 Error checksum");
    }
}else{
    $log = $fec.", ".$hor.", Detalle: ".$id_pago." Pago Vacío\n";
    file_put_contents('log_linktopay.log', $log, FILE_APPEND);

    /*$condicion="num_ref='".$id_pago."'";
    $valores = "resultado='".$datosRecibidos."', http_sent='HTTP/1.1 203 Pago Vacío'";
    $obj_pag->bd_modificar_cond("v44t",$valores,$condicion);*/

    header("HTTP/1.1 203 Error reference");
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
            $log = "[".date("Y-m-d H:i:s",time())."] Error: ".$resultado."\n\n";
            file_put_contents('log_EnviarPago.log',$log,FILE_APPEND);
            return false;
        }
        return true;
    }else{
        $log = "[".date("Y-m-d H:i:s",time())."] Error: No se pudo obtener el aut_token\n\n";
        file_put_contents('log_EnviarPago.log',$log,FILE_APPEND);
        return false;
    }
    
}


?>