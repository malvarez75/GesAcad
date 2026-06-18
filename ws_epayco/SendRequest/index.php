<?php
error_reporting(E_ALL); // Error/Exception engine, always use E_ALL
ini_set('ignore_repeated_errors', TRUE); // always use TRUE
ini_set('display_errors', FALSE); // Error/Exception display, use FALSE only in production environment or real server. Use TRUE in development environment
ini_set('log_errors', TRUE); // Error/Exception file logging engine.
date_default_timezone_set("America/Bogota");
ini_set("error_log", "php-error.log");
error_log( "Inicio de Aplicación" );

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
    
</head>
<body>
    <div id='contenedor_ingreso'>
        <div id='ingreso'>

        <?php
        if(file_exists("error_log")){
            unlink("error_log");
        }

        @session_start();
        if(isset($_SESSION['ie'])){
            if($_SESSION['ie']!=""){        
                require('../../class_'.$_SESSION['ie'].'/sources.php');
                require('../../class/functions.php');
                require('../../class/data.php');
                require('../../class/registro_css.php');
                $obj_css = new registro_css();
                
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
                

                $pag_res = $obj_bd->web_pag.'/pse_res.php';
                $pag_ace = $obj_bd->web_pag.'/pse_res_ace.php';
                $pag_rej = $obj_bd->web_pag.'/pse_res_rej.php';
                $pag_pen = $obj_bd->web_pag.'/pse_res_pen.php';

                $llave_publica = $_SESSION['lla1_pse'];

                $valor_pagar = $_POST['txttot_pag'];

                if(isset($_REQUEST['ins'])){
                    if($_REQUEST['ins']==1){
                        $pag_res = $obj_bd->web_pag.'/inscribir.php?ins='.$_SESSION['ie'];
                        $pag_ace = $obj_bd->web_pag.'/inscribir.php?ins='.$_SESSION['ie'];
                        $pag_rej = $obj_bd->web_pag.'/inscribir.php?ins='.$_SESSION['ie'];
                        $pag_pen = $obj_bd->web_pag.'/inscribir.php?ins='.$_SESSION['ie'];
                    }
                }


                $pag_con = $obj_bd->web_pag.'/ws_epayco/linktopay/index.php?ie='.$_SESSION['ie'];

                $script_send = '<script
                                    src="https://checkout.epayco.co/checkout.js"
                                    class="epayco-button"
                                    data-epayco-key="'.$llave_publica.'"
                                    data-epayco-amount="'.$valor_pagar.'"
                                    data-epayco-name="Pago servicios educativos"
                                    data-epayco-description="'.$detalle_epayco.'"
                                    data-epayco-currency="cop"
                                    data-epayco-country="CO"
                                    data-epayco-test="true"
                                    data-epayco-external="true"
                                    data-epayco-invoice="'.$num_ref.'"
                                    data-epayco-response="'.$pag_res.'"
                                    data-epayco-acepted="'.$pag_ace.'"
                                    data-epayco-rejected="'.$pag_rej.'"
                                    data-epayco-pending="'.$pag_pen.'"
                                    data-epayco-confirmation="'.$pag_con.'"
                                    data-epayco-autoclick="true"
                                    data-epayco-methodconfirmation="get"
                                    data-epayco-email-billing="'.$_POST['txtema'].'"
                                    data-epayco-name-billing="'.$_POST['txtnom'].' '.$_POST['txtape'].'"
                                    data-epayco-type-doc-billing="'.$_SESSION['tip_doc'].'"
                                    data-epayco-number-doc-billing="'.$_POST['txtced'].'"
                                    data-epayco-mobilephone-billing="'.$_POST['txtcel'].'"
                                    >
                                </script>';

                require '../../php/ws/save2.php';
        ?>

                <div style='text-align: center;'>
                    <img class='fade' alt='ePayco' src='../../img/epayco.png' height='100px' />
                    <div style='background-color: rgba(219,219,219,0.9);border-radius:10px;color:#000000;text-align: center; padding: 10px;font-size:1.5em;'>Bienvenido(a) a la pasarela de Pagos. En un momento podrás continuar con la transacción ....</div>
                    <div style='padding: 10px;text-align: center;'><img src='../../img/loading.gif' width='50px' height='50px'/></div>
                </div>
                <div id='formulario'>
                    <form>
                        <?php
                        echo $script_send;
                        ?>
                    </form>
                </div>
                <div style='text-align: center; padding-top: 100px;'><br>
                    Desarrollado por <a rel='author' href='https://www.angesoft.com.co' target='_blank'>AngeSoft</a> Todos los derechos reservados ©
                </div>
        <?php
            }else{?>
                <div style='text-align: center;'>
                    <img class='fade' alt='ePayco' src='../../img/tiempo.png' height='100px' />
                    <div style='background-color: rgba(219,219,219,0.9);border-radius:10px;color:#000000;text-align: center; padding: 10px;font-size:1.5em;'>Ha excedido el tiempo de espera y la sesión se ha cerrado, por favor vuelva a ingresar a la plataforma</div>
                    <div style='padding: 10px;text-align: center;'><img src='../../img/closed.png' width='50px' height='50px'/></div>
                </div>
        <?php 
            }
        }else{ ?>
            <div style='text-align: center;'>
                <img class='fade' alt='ePayco' src='../../img/tiempo.png' height='100px' />
                <div style='background-color: rgba(219,219,219,0.9);border-radius:10px;color:#000000;text-align: center; padding: 10px;font-size:1.5em;'>Ha excedido el tiempo de espera y la sesión se ha cerrado, por favor vuelva a ingresar a la plataforma</div>
                <div style='padding: 10px;text-align: center;'><img src='../../img/closed.png' width='50px' height='50px'/></div>
            </div>
        <?php
        }
        ?>
        </div>
    </div>
</body>
</html>