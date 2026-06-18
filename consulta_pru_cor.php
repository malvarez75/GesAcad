<?php
@session_start();
require('class_'.$_SESSION['ie'].'/sources.php');
require('class/data.php');
require('class/functions.php');
$obj_sou = new sources();
$obj_fun = new functions();

$ema=$_GET["ema"];

$texto="";

$ins_bas=$obj_fun->getSessionValue('../class/class.php','ie');

$asunto = 'Test de Prueba';
$mensaje = "<img alt='{$obj_sou->title}' src='".$obj_sou->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'  onerror='this.src=&quot;".$obj_sou->web_pag."/img/logos_".$ins_bas."/identidad.png?v=".rand()."&quot;;'/><br><br>";
$mensaje .= "Cordial saludo, <br><br>";
$mensaje .= "Esta es una prueba de envío de correo realizada por la plataforma académica de PorEduCar<br><br>";

$enviado=$obj_fun->enviar_email($ema,$asunto,$mensaje);
if ($enviado)
{
	$texto="Enviado";
}
print $texto;
?>