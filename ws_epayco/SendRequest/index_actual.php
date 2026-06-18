<?php
error_reporting(E_ALL); // Error/Exception engine, always use E_ALL
ini_set('ignore_repeated_errors', TRUE); // always use TRUE
ini_set('display_errors', FALSE); // Error/Exception display, use FALSE only in production environment or real server. Use TRUE in development environment
ini_set('log_errors', TRUE); // Error/Exception file logging engine.
date_default_timezone_set("America/Bogota");
ini_set("error_log", "php-error.log");
error_log( "Inicio de Aplicación" );

if(file_exists("error_log")){
    unlink("error_log");
}

@session_start();
require('../../class_'.$_SESSION['ie'].'/sources.php');
require('../../class/functions.php');
require('../../class/data.php');
require('../../class/registro_css.php');

$obj_fun= new functions();

date_default_timezone_set("America/Bogota");
$hor_cre=date('H:i', time());
$fec_cre=date('Y-m-d', time());
$ano=date('Y', time())-2000;
$mes=date('m', time());
$dia=date('d', time());
$hora=date('H', time());
$min=date('i', time());

if(isset($_SERVER["HTTP_X_FORWARDED_FOR"])){ 
    $ip1=$_SERVER['REMOTE_ADDR']; 
    $ip2=$_SERVER['HTTP_X_FORWARDED_FOR']; 
}else{ 
    $ip1=$_SERVER['REMOTE_ADDR'];
    $ip2="";
}

$num_ref=$ano.$mes.$dia.$hora.$min.$_POST['txtced'];

$obj_bd = new data ();
$obj_bd->bd_base($obj_bd->bdatos_pacad.date('Y', time()));

$nom_usu = "";
if(isset($_SESSION['nom_usu'])){
    $nom_usu = $_SESSION['nom_usu'];
}

$obj_bd->bd_consultar("Select * from v44t where num_ref='$num_ref'");
if($obj_bd->numregistros==0){
    $campos="num_ref, fec, hor, ced, val_tot, est, est_pag, ip1, ip2, usu";
    $valores="'$num_ref', '$fec_cre', '$hor_cre', '{$_POST['txtced']}', '{$_POST['txttot_pag']}', '0','Iniciada', '$ip1', '$ip2', '".$nom_usu."'";
    
    $obj_bd->bd_insertar('v44t',$campos,$valores);

}else{
    $condicion = "num_ref='$num_ref'";
    $valores="fec='$fec_cre', hor='$hor_cre', ced='{$_POST['txtced']}', val_tot='{$_POST['txttot_pag']}', est='0', ip1='$ip1', ip2='$ip2', usu='".$nom_usu."'";
    $obj_bd->bd_modificar_cond('v44t',$valores,$condicion);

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
$detalle=substr($detalle,0,70);

$obj_css = new registro_css();

$llave_publica = "e59d3f609603cb9ebe8a2989a58508d4"; // Salesiano "b459d654998c6fea2f9c6b9e1cacb960";

$valor_pagar = $_POST['txttot_pag'];

$pag_res = $obj_bd->web_pag.'pse_res.php';
$pag_ace = $obj_bd->web_pag.'pse_res_ace.php';
$pag_rej = $obj_bd->web_pag.'pse_res_rej.php';
$pag_pen = $obj_bd->web_pag.'pse_res_pen.php';

if(isset($_REQUEST['ins'])){
    if($_REQUEST['ins']==1){
        $pag_res = $obj_bd->web_pag.'inscribir.php';
        $pag_ace = $obj_bd->web_pag.'inscribir.php';
        $pag_rej = $obj_bd->web_pag.'inscribir.php';
        $pag_pen = $obj_bd->web_pag.'inscribir.php';
    }
}


$pag_con = $obj_bd->web_pag.'ws_epayco/linktopay/';

?>

<!DOCTYPE html PUBLIC '-//W3C//DTD XHTML 1.0 Transitional//EN' 'http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd'>
<html xmlns='http://www.w3.org/1999/xhtml' lang='es'>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <link rel='stylesheet' href='https://use.fontawesome.com/releases/v5.13.0/css/all.css'>
    <link rel='stylesheet' href='https://use.fontawesome.com/releases/v5.13.0/css/v4-shims.css'>
    <script src='https://ajax.googleapis.com/ajax/libs/jquery/2.0.3/jquery.min.js'></script>
    <script src='https://code.jquery.com/jquery-1.10.2.js'></script>
    <link rel='stylesheet' href='../../css/loading.css?v=".rand()."'>
    <title>Pasarela de Pagos</title>
    <?php echo $obj_css->login_css();?>
</head>
<body>
    <div id='contenedor_ingreso'>
        <div id='ingreso'>
            <div style='text-align: center;'>
                <img class='fade' alt='ePayco' src='../../img/epayco.png' height='100px' />
                <div style='background-color: rgba(219,219,219,0.9);border-radius:10px;color:#000000;text-align: center; padding: 10px;font-size:1.5em;'>Bienvenido(a) a la pasarela de Pagos. En un momento podrás continuar con la transacción ....</div>
                <div style='padding: 10px;text-align: center;'><img src='../../img/loading.gif' width='50px' height='50px'/></div>
            </div>
            <div id='formulario'>
                <form>
                    <script
                        src="https://checkout.epayco.co/checkout.js"
                        class="epayco-button"
                        data-epayco-key="<?php echo $llave_publica ?>"
                        data-epayco-amount="<?php echo $valor_pagar?>"
                        data-epayco-name="Pago servicios educativos"
                        data-epayco-description="<?php echo $detalle_epayco?>"
                        data-epayco-currency="cop"
                        data-epayco-country="CO"
                        data-epayco-test="true"
                        data-epayco-external="true"
                        data-epayco-invoice="<?php echo $num_ref?>"
                        data-epayco-response="<?php echo $pag_res ?>"
                        data-epayco-acepted="<?php echo $pag_ace ?>"
                        data-epayco-rejected="<?php echo $pag_rej ?>"
                        data-epayco-pending="<?php echo $pag_pen ?>"
                        data-epayco-confirmation="<?php echo $pag_con ?>"
                        data-epayco-autoclick="true"
                        data-epayco-methodconfirmation="get"
                        data-epayco-email-billing="<?php echo $_POST['txtema'] ?>"
                        data-epayco-name-billing="<?php echo $_POST['txtnom'].' '.$_POST['txtape'] ?>"
                        data-epayco-type-doc-billing="<?php echo $_SESSION['tip_doc'] ?>"
                        data-epayco-number-doc-billing='<?php echo $_POST['txtced'] ?>'
                        data-epayco-mobilephone-billing='<?php echo $_POST['txtcel'] ?>'
                        >
                    </script>
                </form>
            </div>
            <div style='text-align: center; padding-top: 100px;'><br>
                Desarrollado por <a rel='author' href='https://www.angesoft.com.co' target='_blank'>AngeSoft</a> Todos los derechos reservados ©
            </div>
        </div>
    </div>
</body>
</html>