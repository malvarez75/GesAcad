<?php

@session_start();
$nom_usu = $_SESSION['nom_usu'];
$cedula = $_SESSION['ced_pro'];

require('../../class_'.$_SESSION['ie'].'/sources.php');
require('../../class/functions.php');
require('../../class/data.php');

$obj_sou= new sources();
$obj_fun= new functions();

$per_act = $obj_sou->buscar_periodo();

date_default_timezone_set("America/Bogota");
$hor_mov=date('H:i', time());
$fec_mov=date('Y-m-d', time());
$fec=date('Y-m-d', time());
$fec_env=date('Y-m-d H:i', time());

$msg_error="";
$cod_est = $_REQUEST['codigo'];

$obj_bd1 = new data();
$obj_bd1->bd_consultar ("Select * from v07t_".$per_act." where (cod_est='$cod_est') and (fec='$fec') and (hor='0') and (tar='1') and (env_cor='1')","No");
if ($obj_bd1->numregistros==0){
	$obj_bd1->bd_consultar ("Select ape_est, nom_est, gru from m10t where cod_est='$cod_est'","No");
	if ($obj_bd1->numregistros > 0){
		$registro1= $obj_bd1->bd_extraer();
		$nom_est = $registro1['nom_est'];
		$ape_est = $registro1['ape_est'];
		$gru = $registro1['gru'];

		$obj_bd1->bd_consultar ("Select * from v07t_".$per_act." where (cod_est='$cod_est') and (fec='$fec') and (hor='0')","No");
		if ($obj_bd1->numregistros == 0){
			$campos="fec, hor, ced_pro, cod_est, gru, per, tar, fec_mov, hor_mov";
			$valores="'$fec', '0', '$cedula', '$cod_est', '$gru', '$per_act', '1', '$fec_mov', '$hor_mov'";
			$obj_bd1->bd_insertar('v07t_'.$per_act,$campos,$valores,"no");
		}else{
			$condicion = "(cod_est='$cod_est') and (fec='$fec') and (hor='0')";
			$valores = "tar='1'";
			$obj_bd1->bd_modificar_cond('v07t_'.$per_act,$valores,$condicion,"no");
		}
	}	                   		

	$acu_per=0;
    $obj_bd1->bd_consultar("SELECT COUNT(cod_est) FROM v07t_".$per_act." WHERE cod_est='$cod_est' and (hor='0') and (tar='1') GROUP BY cod_est","false");
	if ($obj_bd1->numregistros > 0){
		$r = $obj_bd1->bd_extraer();
		$acu_per = $r[0];
	}

	$acu=0;
	for ($i=1; $i <=$per_act ; $i++) { 
		$obj_bd1->bd_consultar("SELECT COUNT(cod_est) FROM v07t_".$i." WHERE cod_est='$cod_est' and (hor='0') and (tar='1') GROUP BY cod_est","false");
		if ($obj_bd1->numregistros > 0){
			$r = $obj_bd1->bd_extraer();
			$acu += $r[0];
		}
	}

	$cor_pad="";
	$obj_bd1->bd_consultar ("Select cor from m12t where cod_est='$cod_est' and reg_pad!='N'","No");
	if ($obj_bd1->numregistros > 0)
	{
		$registro1= $obj_bd1->bd_extraer();
		if($registro1['cor']!=""){
			$cor_pad = $registro1['cor'];
		}
	}
	$cor_mad="";
	$obj_bd1->bd_consultar ("Select cor from m13t where cod_est='$cod_est' and reg_pad!='N'","No");
	if ($obj_bd1->numregistros > 0){
		$registro1= $obj_bd1->bd_extraer();
		if($registro1['cor']!=""){
			$cor_mad = $registro1['cor'];
		}
	}

	$mensaje = "<img alt='{$obj_sou->title}' src='".$obj_sou->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='60' /><br><br>";
	$mensaje .= file_get_contents('../../txt/'.$_SESSION['ie'].'/llegada_tarde.txt');

	$mensaje = str_replace("<nombre_estudiante>",$nom_est,$mensaje);
	$mensaje = str_replace("<apellido_estudiante>",$ape_est,$mensaje);

	$archivos = array();
	$archivo="";
	$nombre_archivo="";
	if($acu>1){
		$texto_acumulado = '<br>Muy importante tener en cuenta que hasta la fecha ha acumulado <strong>'.$acu_per.'</strong> llegadas tarde <strong>en este periodo</strong> y <strong>'.$acu.'</strong> llegadas tarde <strong>en total</strong>.<br>';
		
		if(($acu>=5)&&($acu<=7)){
			$texto_acumulado .= '<br>Por esta razón los invitamos a leer en familia el documento <strong>"Razones para llegar puntualmente a clases"</strong>, el cual adjuntamos a este correo.<br>';
			
			$carpeta = "docs/llegadas_tarde/".$_SESSION['ie']."/";
			$archivo = "Razones_para_llegar_puntualmente_a_las_clases.pdf";
			$nombre_archivo = "Razones_para_llegar_puntualmente_a_las_clases";
			$archivos[]=array("../".$carpeta.$archivo,$nombre_archivo);		    
		}else{
			if($acu>7){
				$texto_acumulado .= '<br>Por esta razón les pedimos realizar en familia el taller denominado <strong>"Taller La puntualidad como valor fundamental"</strong>, el cual adjuntamos a este correo, dicho taller deberá ser entregado al Coordinador de Sección, el próximo lunes.<br>';
				$carpeta = "docs/llegadas_tarde/".$_SESSION['ie']."/";
				$archivo = "Taller_La_puntualidad_como_valor_fundamental.pdf";
				$nombre_archivo = "Taller_La_puntualidad_como_valor_fundamental";
				$archivos[]=array("../".$carpeta.$archivo,$nombre_archivo);		    
			}
		}
		$mensaje = str_replace("<llegadas_acumuladas>",$texto_acumulado,$mensaje);
	}else{
		$mensaje = str_replace("<llegadas_acumuladas>","",$mensaje);
	}

	$asunto = 'Notificación de Llegada Tarde';

	if($cor_pad!=""){
		$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje,$archivos);
		if($enviado){
			$obj_bd1->bd_consultar("SELECT * FROM v07t_".$per_act." WHERE (cod_est='$cod_est') and (fec='$fec') and (hor='0') and (tar='1')","false");
			/*$log = "sql1 : ".$obj_bd1->sql_consulta."\n";
			file_put_contents('log_env_lleg_tar.log', $log, FILE_APPEND);*/

			if ($obj_bd1->numregistros > 0){
				$condicion = "(cod_est='$cod_est') and (fec='$fec') and (hor='0') and (tar='1')";
				$valores = "env_cor='1', fec_env_cor='$fec_env', adj='$nombre_archivo'";
				$obj_bd1->bd_modificar_cond("v07t_".$per_act,$valores,$condicion,"false");
			}
		}
	}

	if($cor_mad!=""){
		$enviado=$obj_fun->enviar_email($cor_mad,$asunto,$mensaje,$archivos);
		if($enviado){
			$obj_bd1->bd_consultar("SELECT * FROM v07t_".$per_act." WHERE (cod_est='$cod_est') and (fec='$fec') and (hor='0') and (tar='1')","false");
			/*$log = "sql2 : ".$obj_bd1->sql_consulta."\n";
			file_put_contents('log_env_lleg_tar.log', $log, FILE_APPEND);*/

			if ($obj_bd1->numregistros > 0){
				$condicion = "(cod_est='$cod_est') and (fec='$fec') and (hor='0') and (tar='1')";
				$valores = "env_cor='1', fec_env_cor='$fec_env', adj='$nombre_archivo'";
				$obj_bd1->bd_modificar_cond("v07t_".$per_act,$valores,$condicion,"false");
			}
		}
	}
}else{
	$msg_error = "Ya se ha registrado esta llegada tarde!";
}

$Informacion=array("msg_error"=>$msg_error);
echo json_encode($Informacion);
?>