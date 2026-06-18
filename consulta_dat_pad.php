<?php
@session_start();
$ano=$_SESSION['ano_lec'];
if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){$ano=$_SESSION['ano_mat'];}

$valor=$_GET["valor"];
$cod_est=$_GET["cod_est"];

$dir="";
$tel="";
$nom="";
$nom2="";
$ape1="";
$ape2="";
$ced="";
$cel="";
$pai_dir="";
$dep_dir="";
$ciu_dir="";
$des_ciu="";
$cor="";

require ("class/class.php");
$obj_fun= new functions();

$obj_bd1 = new data();
$obj_bd1->bd_base($obj_bd1->bdatos_pacad.$ano);
$obj_bd2 = new data();
$obj_bd2->bd_base_gen();
switch ($valor){
	case "P":	
		$obj_bd1->bd_consultar("SELECT nom, nom2, ape1, ape2, ced, cel, viv, cor, dir, pai_dir, dep_dir, ciu_dir, tip_doc from m12t where cod_est='$cod_est'");
		break;
	case "M":	
		$obj_bd1->bd_consultar("SELECT nom, nom2, ape1, ape2, ced, cel, viv, cor, dir, pai_dir, dep_dir, ciu_dir, tip_doc from m13t where cod_est='$cod_est'");
		break;
}
if ($obj_bd1->numregistros > 0)
{
	$registro1 = $obj_bd1->bd_extraer();
	$viv = $registro1['viv'];
	$nom = $registro1['nom'];
	if($_SESSION['dat_acu']!="1"){	
		if($registro1['nom2']!=""){$nom .= " ".$registro1['nom2'];}	
		if($registro1['ape1']!=""){$nom .= " ".$registro1['ape1'];}	
		if($registro1['ape2']!=""){$nom .= " ".$registro1['ape2'];}	
	}else{
		$nom2 = $registro1['nom2'];
		$ape1 = $registro1['ape1'];
		$ape2 = $registro1['ape2'];
	}
	$ced = $registro1['ced'];	
	$cel = $registro1['cel'];
	$cor = $registro1['cor'];
	$dir = $registro1['dir'];
	$pai_dir=$registro1['pai_dir'];
	$dep_dir=$registro1['dep_dir'];
	$ciu_dir=$registro1['ciu_dir'];
	$tip_doc=$registro1['tip_doc'];
}
if($_SESSION['dir_dian']==''){
	if(($viv=="S") and ($valor!="O")){
		$obj_bd = new data();
		$obj_bd->bd_consultar("SELECT cod_est, dir, tel, col_dir, dep_dir, ciu_dir from m10t where cod_est='$cod_est'");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$cod_est = $registro['cod_est'];	
			$dir = $registro['dir'];	
			$tel = $registro['tel'];
			$col_dir=$registro['col_dir'];
			switch ($col_dir) {
				case '1':
					$pai_dir="169";
					$dep_dir=$registro['dep_dir'];
					$ciu_dir=$registro['ciu_dir'];
					break;
				default:
					$pai_dir="";
					$dep_dir="";
					$ciu_dir="";
					break;
			}
		}
	}
	if($ciu_dir!=""){
		$obj_bd2->bd_consultar("SELECT des from m24t where cod='$ciu_dir'");
		if ($obj_bd2->numregistros > 0)
		{
			$registro2 = $obj_bd2->bd_extraer();
			$des_ciu = $registro2['des'];
		}
	}
}else{
	$dir='';	
}
if($_SESSION['dat_acu']!="1"){
	$texto="0;".$dir.";".$tel.";".$nom.";".$ced.";".$cel.";".$cor.";".$pai_dir.";".$dep_dir.";".$ciu_dir.";".$des_ciu.";".$tip_doc;
}else{
	$texto="1;".$dir.";".$tel.";".$nom.";".$ced.";".$cel.";".$cor.";".$nom2.";".$ape1.";".$ape2.";".$pai_dir.";".$dep_dir.";".$ciu_dir.";".$des_ciu.";".$tip_doc;
}
print $texto;
?>