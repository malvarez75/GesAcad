<?php
date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());
$ano=date('Y', time());
$hor=date('H:i', time());
$hora=date('H', time());

$log = $fec.", ".$hor."\n";
file_put_contents('log_env.log', $log, FILE_APPEND);

@session_start();
$_SESSION['ie']='sal';
require('../class_'.$_SESSION['ie'].'/sources.php');
require('../class/functions.php');
require('../class/data.php');

$obj_fun= new functions();
$obj_sou= new sources();

$obj_bd = new data ();
$obj_bd1 = new data ();
$obj_car = new data ();
$obj_car->bd_base($obj_car->bdatos_car);
$obj_car1 = new data ();
$obj_car1->bd_base($obj_car1->bdatos_car);

$sql="SELECT id, cp0 FROM m02t where cp6='2023' and cp23!='' and cp29='' order by cp5, cp0;";
$obj_car->bd_consultar ($sql,"No");
if ($obj_car->numregistros > 0){
	$i=0;
	while (($i<$obj_car->numregistros)&&($i<100)){
		$registro = $obj_car->bd_extraer();
		$id = $registro['id'];
		$cod_est = $registro['cp0'];

		$log = "[".$fec.", ".$hor."] cod_est: ".$cod_est."\n";
		file_put_contents('log_not_tar_cre.log', $log, FILE_APPEND);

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
		if ($obj_bd1->numregistros > 0)
		{
			$registro1= $obj_bd1->bd_extraer();
			if($registro1['cor']!=""){
				$cor_mad = $registro1['cor'];
			}
		}

		$mensaje = "<img alt='{$obj_sou->title}' src='".$obj_sou->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$obj_sou->logo_width}' height='{$obj_sou->logo_height}' /><br><br>";
		$mensaje .= file_get_contents('../txt/'.$_SESSION['ie'].'/notificacion_tarjeta_credito.txt');
		$mensaje .= $obj_sou->confidencial;

		$archivos = array();

		$asunto = 'Importante! Pensión mes de Abril';

		if($cor_pad!=""){
			$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje,$archivos,false,false);
			if($enviado){
				$log = "[".$fec.", ".$hor."] cor_pad : ".$cor_pad."\n";
				file_put_contents('log_not_tar_cre.log', $log, FILE_APPEND);

				$condicion = "(id='$id')";
				$valores = "cp29='1'";
				$obj_car1->bd_modificar_cond("m02t",$valores,$condicion,"false");
			}
		}

		if($cor_mad!=""){
			$enviado=$obj_fun->enviar_email($cor_mad,$asunto,$mensaje,$archivos,false,false);
			if($enviado){
				$log = "[".$fec.", ".$hor."] cor_mad : ".$cor_mad."\n";
				file_put_contents('log_not_tar_cre.log', $log, FILE_APPEND);

				$condicion = "(id='$id')";
				$valores = "cp29='1'";
				$obj_car1->bd_modificar_cond("m02t",$valores,$condicion,"false");
			}
		}
		$i++;
	}
}
$obj_bd1->bd_desconectar();
$obj_car->bd_desconectar();
$obj_car1->bd_desconectar();

/*$obj_bd->bd_consultar ("Select * from m01t","No");
if ($obj_bd->numregistros > 0)
{
	$registro = $obj_bd->bd_extraer();
	$env_inf_par=$obj_fun->decrypt($registro['env_inf_par']);
	$fec_inf=$obj_fun->decrypt($registro['inf_par_'.$per_act]);
	
	$log = "env_inf_par : ".$env_inf_par."\n";
	file_put_contents('log_env.log', $log, FILE_APPEND);
	$log = "fec_inf : ".$fec_inf."\n";
	file_put_contents('log_env.log', $log, FILE_APPEND);

	if($env_inf_par=='1'){
		if($fec==$fec_inf){
			if($hora>=7){
				$obj_bd->bd_consultar("SELECT * FROM v52t_".$per_act." WHERE (gen_inf='1') and (env_cor='') LIMIT 100","false");
				if ($obj_bd->numregistros > 0){
					$i=0;
					$continuar=true;
	                while (($i<$obj_bd->numregistros)&&($continuar)){
	                    $r = $obj_bd->bd_extraer();
	                    $cod_est = $r['cod_est'];
	                    $log = "cod_est : ".$cod_est."\n";
						file_put_contents('log_env.log', $log, FILE_APPEND);
	                    $cp= $cod_est.";".$per_act;

	                    $log = "cp : ".$cp."\n";
						file_put_contents('log_env.log', $log, FILE_APPEND);
	                    
	                    $carpeta = '../downloads/estudiantes/'.$cod_est.'/';
	                    $nombre_archivo=$cod_est."_Informe_Parcial_".$per_act."_periodo_".$ano.".pdf";
	                    $archivo=$carpeta.$nombre_archivo;

						$log = "archivo : ".$archivo."\n";
						file_put_contents('log_env.log', $log, FILE_APPEND);

	                   	if(file_exists($archivo)){
							$log = "-------> : Existe\n";
							file_put_contents('log_env.log', $log, FILE_APPEND);

							$obj_bd1->bd_consultar ("Select ape_est, nom_est from m10t where cod_est='$cod_est'","No");
							if ($obj_bd1->numregistros > 0)
							{
								$registro1= $obj_bd1->bd_extraer();
								$nom_est = $registro1['nom_est'];
								$ape_est = $registro1['ape_est'];
							}	                   		
	                   	
		                   	$cor_pad="";
		                    $obj_bd1->bd_consultar ("Select cor from m12t where cod_est='$cod_est' and reg_pad!='N'","No");
							if ($obj_bd1->numregistros > 0)
							{
								$registro1= $obj_bd1->bd_extraer();
								if($registro1['cor']!=""){
									$cor_pad = $registro1['cor'];

									$log = "cor_pad : ".$cor_pad."\n";
									file_put_contents('log_env.log', $log, FILE_APPEND);
								}
							}
							$cor_mad="";
		                    $obj_bd1->bd_consultar ("Select cor from m13t where cod_est='$cod_est' and reg_pad!='N'","No");
							if ($obj_bd1->numregistros > 0)
							{
								$registro1= $obj_bd1->bd_extraer();
								if($registro1['cor']!=""){
									$cor_mad = $registro1['cor'];

									$log = "cor_mad : ".$cor_mad."\n";
									file_put_contents('log_env.log', $log, FILE_APPEND);
								}
							}
							$pag=$obj_fun->encrypt("academico_recibido_informe_parcial_confirmar");
							$id=$obj_fun->encrypt($r['id']);

							$mensaje = "<img alt='{$obj_sou->title}' src='".$obj_sou->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$obj_sou->logo_width}' height='{$obj_sou->logo_height}' /><br><br>";
							$mensaje .= file_get_contents('../txt/informe_parcial.txt');
							$mensaje .= "<a href ='".$obj_sou->web_pag."/page.php?p=".$pag."&id=".$id."&per=".$per_act."'>Pulse Aqu&iacute; para CONFIRMAR el RECIBIDO del informe.</a><br><br>";
							$mensaje .= $obj_sou->confidencial;

							$mensaje = str_replace("<nombre_estudiante>",$nom_est,$mensaje);
							$mensaje = str_replace("<apellido_estudiante>",$ape_est,$mensaje);

							$archivos = array();
							$archivos[]=array($archivo,$nombre_archivo);

							$asunto = 'Informe Parcial Periodo '.$per_act.' de '.$ano;

							if($cor_pad!=""){
								$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje,$archivos,false,false);
								if($enviado){
									$obj_bd1->bd_consultar("SELECT * FROM v52t_".$per_act." WHERE (cod_est='$cod_est')","false");
									if ($obj_bd1->numregistros > 0){
										$condicion = "(cod_est='$cod_est')";
										$valores = "env_cor='1', cor_pad='$cor_pad', fec_env='$fec', hor_env='$hor'";
										$obj_bd1->bd_modificar_cond("v52t_".$per_act,$valores,$condicion,"false");
									}
								}else{
									$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje,$archivos,false,false);
									if($enviado){
										$obj_bd1->bd_consultar("SELECT * FROM v52t_".$per_act." WHERE (cod_est='$cod_est')","false");
										if ($obj_bd1->numregistros > 0){
											$condicion = "(cod_est='$cod_est')";
											$valores = "env_cor='1', cor_pad='$cor_pad', fec_env='$fec', hor_env='$hor'";
											$obj_bd1->bd_modificar_cond("v52t_".$per_act,$valores,$condicion,"false");
										}
									}
								}
							}

							if($cor_mad!=""){
								$enviado=$obj_fun->enviar_email($cor_mad,$asunto,$mensaje,$archivos,false,false);
								if($enviado){
									$obj_bd1->bd_consultar("SELECT * FROM v52t_".$per_act." WHERE (cod_est='$cod_est')","false");
									if ($obj_bd1->numregistros > 0){
										$condicion = "(cod_est='$cod_est')";
										$valores = "env_cor='1', cor_mad='$cor_mad', fec_env='$fec', hor_env='$hor'";
										$obj_bd1->bd_modificar_cond("v52t_".$per_act,$valores,$condicion,"false");
									}
								}else{
									$enviado=$obj_fun->enviar_email($cor_mad,$asunto,$mensaje,$archivos,false,false);
									if($enviado){
										$obj_bd1->bd_consultar("SELECT * FROM v52t_".$per_act." WHERE (cod_est='$cod_est')","false");
										if ($obj_bd1->numregistros > 0){
											$condicion = "(cod_est='$cod_est')";
											$valores = "env_cor='1', cor_mad='$cor_mad', fec_env='$fec', hor_env='$hor'";
											$obj_bd1->bd_modificar_cond("v52t_".$per_act,$valores,$condicion,"false");
										}
									}
								}
							}
						}else{
	                   		$log = "-------> : No Existe\n";
							file_put_contents('log_env.log', $log, FILE_APPEND);
	                   	}

	                    $i++;
	                }
				}
			}
		}
	}
}*/

?>