<?php
require ('../../class/data.php');
require ('../../class/functions.php');

$obj_fun= new functions();

$obj_bd = new data();
$obj_bd->iphost=$_POST["iphost"];
$obj_bd->usuario=$_POST["user"];
$obj_bd->contrasena=$_POST["pas"];
$obj_bd->bdatos=$_POST["bdatos"];
$condicion="id=".$_POST['id'];
if($_POST["encriptar"]!="1"){
	$valores=$_POST["campo"] . " = '".$obj_fun->encrypt($_POST["valor"])."'";
}else{
	$valores=$_POST["campo"] . " = '".$_POST["valor"]."'";	
}
$obj_bd->bd_modificar_cond($_POST["tabla"],$valores,$condicion);
?>