<?php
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

require '../../php/ws/save.php';
require '../../php/ws/save2.php';

/*$obj_bd->bd_consultar("Select * from v44t where num_ref='$num_ref'");
if($obj_bd->numregistros==0){
    $campos="num_ref, fec, hor, ced, val_tot, est, ip1, ip2, usu";
    $valores="'$num_ref', '$fec_cre', '$hor_cre', '{$_POST['txtced']}', '{$_POST['txttot_pag']}', '-1', '$ip1', '$ip2', '".$nom_usu."'";
    $obj_bd->bd_insertar('v44t',$campos,$valores);
}else{
    $condicion = "num_ref='$num_ref'";
    $valores="fec='$fec_cre', hor='$hor_cre', ced='{$_POST['txtced']}', val_tot='{$_POST['txttot_pag']}', est='-1', ip1='$ip1', ip2='$ip2', usu='".$nom_usu."'";
    $obj_bd->bd_modificar_cond('v44t',$valores,$condicion);

    $condicion="num_ref='$num_ref'";
    $obj_bd->bd_eliminar_cond('v45t',$condicion);
    $obj_bd->bd_eliminar_cond('v46t',$condicion);

    $log = "Num_ref=".$num_ref.", ---------> Se encontro\n";
    file_put_contents('log_.log', $log, FILE_APPEND);
}
$detalle="";
for($i=0;$i<$_POST['txtcan_hij'];$i++){
    for($j=0;$j<$_POST['txtcan_'.$i];$j++){
        if(isset($_POST['chkpag_'.$i."_".$j])){
            if($_POST['chkpag_'.$i."_".$j]=="1"){
                if($detalle==""){
                    $detalle.= $obj_fun->quitar_tildes($_POST['txtdes_'.$i."_".$j]);
                }else{
                    $detalle.= ", ".$obj_fun->quitar_tildes($_POST['txtdes_'.$i."_".$j]);                    
                }
                $campos="num_ref, id_cue, tip, ano, mes, val_pag, val_pen, val_otr, val_san, ant, cre_cue, det, gru, cod_est, nom_est, cod_otr, est_nue";
                $valores="'$num_ref', '".$_POST['txtid_'.$i."_".$j]."', '".$_POST['txttip_'.$i."_".$j]."', '".$_POST['txtano_'.$i."_".$j]."', '".$_POST['txtmes_'.$i."_".$j]."'";
                $valores.=", '".$_POST['txtval_'.$i."_".$j]."', '".$_POST['txtval_pen_'.$i."_".$j]."', '".$_POST['txtval_otr_'.$i."_".$j]."', '".$_POST['txtval_san_'.$i."_".$j]."'";
                $valores.=", '".$_POST['txtant_'.$i."_".$j]."', '".$_POST['txtcre_cue_'.$i."_".$j]."', '".$_POST['txtdes_'.$i."_".$j]."', '".$_POST['txtgru_'.$i."_".$j]."'";
                $valores.=", '".$_POST['txtcod_est_'.$i."_".$j]."', '".$_POST['txtnom_est_'.$i."_".$j]."', '".$_POST['txtcod_otr_'.$i."_".$j]."', '".$_POST['txtest_nue_'.$i."_".$j]."'";
                $obj_bd->bd_insertar('v45t',$campos,$valores);

                $obj_bd->bd_consultar("select id from v45t where (num_ref='$num_ref') and (tip='".$_POST['txttip_'.$i."_".$j]."') and (mes='".$_POST['txtmes_'.$i."_".$j]."')");
                if($obj_bd->numregistros>0){
                    $registro = $obj_bd->bd_extraer();
                    $id_v45t=$registro['id'];
                    if($_POST['txtcan_det_'.$i."_".$j]!="0"){
                        for($k=0;$k<$_POST['txtcan_det_'.$i."_".$j];$k++){
                            $campos="num_ref, id_cue, id_v45t, cod, des, det, val, sal_ant";
                            $valores="'$num_ref'
                                     , '".$_POST['txtid_'.$i."_".$j]."'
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
$detalle=substr($detalle,0,70);*/

$obj_css = new registro_css();

$llave_publica = $_SESSION['lla1_pse']; //"pub_prod_SxzN8A6tTKrwvvsZOl2TpPx3kKbkewri"; //"pub_test_1RY5vhwcFEnBMKdCEWV01YlvHWP6wNKK";

$valor_pagar = $_POST['txttot_pag']*100;

$SecretoIntegridad = $_SESSION['lla3_pse']; //'prod_integrity_H4VVq3GI483byYX9EuxTbbLHZTOxyPa4';// 'test_integrity_tYPtMABIkm1O28HmgFkOIVLvWhpCzmKU';

$cadena_concatenada = $num_ref.$valor_pagar.'COP'.$SecretoIntegridad;

$FIRMA_DE_INTEGRIDAD = hash("sha256", $cadena_concatenada);

$pag_res = $obj_bd->web_pag;
if(isset($_SESSION['inscripcion'])){
    if($_SESSION['inscripcion']==1){
        $pag_res .= '/inscribir.php?ins='.$_SESSION['ins'];
    }
}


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
            <div id='encabezado_login'>
                <img class='fade' alt='Wompi' src='../../img/wompi.png' height='100px' />
            </div>
            <div id='formulario'>
                <form action='https://checkout.wompi.co/p/' method='GET'>
                    <!-- OBLIGATORIOS -->
                  <input type='hidden' name='public-key' value='<?php echo $llave_publica ?>' />
                  <input type='hidden' name='currency' value='COP' />
                  <input type='hidden' name='amount-in-cents' value='<?php echo $valor_pagar?>' />
                  <input type='hidden' name='reference' id='reference' value='<?php echo $num_ref?>' />
                  <input type='hidden' name='redirect-url' value='<?php echo $pag_res ?>' />
                  <input type='hidden' name='customer-data:email' value='<?php echo $_POST['txtema'] ?>'/>
                  <input type='hidden' name='customer-data:full-name' value='<?php echo $_POST['txtnom'].' '.$_POST['txtape'] ?>' />
                  <input type='hidden' name='customer-data:phone-number' value='<?php echo $_POST['txtcel'] ?>' />
                  <input type='hidden' name='customer-data:legal-id' value='<?php echo $_POST['txtced'] ?>' />
                  <input type='hidden' name='signature:integrity' value='<?php echo $FIRMA_DE_INTEGRIDAD ?>'/>
                  <input type='hidden' name='customer-data:legal-id-type' value='<?php echo $_SESSION['tip_doc'] ?>' />
                  <!-- OPCIONALES 
                  <input type='hidden' name='tax-in-cents:vat' value='IVA_EN_CENTAVOS' />
                  <input type='hidden' name='tax-in-cents:consumption' value='IMPOCONSUMO_EN_CENTAVOS' />
                  
                  <input type='hidden' name='shipping-address:address-line-1' value='DIRECCION_DE_ENVIO' />
                  <input type='hidden' name='shipping-address:country' value='PAIS_DE_ENVIO' />
                  <input type='hidden' name='shipping-address:phone-number' value='NUMERO_DE_TELEFONO_DE_QUIEN_RECIBE' />
                  <input type='hidden' name='shipping-address:city' value='CIUDAD_DE_ENVIO' />
                  <input type='hidden' name='shipping-address:region' value='REGION_DE_ENVIO' /> -->
                  <div style='text-align:center;padding: 50px;'><button type='button' class='bot_for' style='padding: 5px;'><i class="far fa-credit-card"></i> Pagar con Wompi</button></div>
                </form>
            </div>
            <div style='text-align: center;'><br>
                Desarrollado por <a rel='author' href='https://www.angesoft.com.co' target='_blank'>Angesoft</a> Todos los derechos reservados ©
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function () {
            $('.bot_for').click(function(){
                url='iniciar.php';
                datos = 'nr=' + $('#reference').val();
                $.ajax({
                  type:"POST",
                  url: url,
                  data: datos,
                  dataType:"json",
                  success: function(respuesta){
                    if(respuesta){
                        $("form").submit(); 
                        //alert("listo");      
                    }
                  }
                });
            });
        });
    </script>
</body>
</html>