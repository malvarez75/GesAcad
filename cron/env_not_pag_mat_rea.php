<?php
date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());
$hor=date('H:i', time());
$hora=date('H', time());

@session_start();
$ano=$_SESSION['ano_lec'];

$log = $fec.", ".$hor."\n";
file_put_contents('log_env_not_lleg_tar.log', $log, FILE_APPEND);

@session_start();
$texto_class=file_get_contents("../class/class.php");
$pos_ie=strpos($texto_class, "_SESSION['ie']=");
$ie = substr($texto_class,($pos_ie+16),3);

$_SESSION['ie']=$ie;
require('../class_'.$_SESSION['ie'].'/sources.php');
require('../class/functions.php');
require('../class/data.php');

$obj_fun= new functions();
$obj_sou= new sources();


$obj_bd = new data();
$obj_bd1 = new data();

$obj_bd_car = new data();
$obj_bd_car->bd_base($obj_bd_car->bdatos_car);
	

$obj_bd->bd_consultar("SELECT m10t.gru, cod_est, ape_est, nom_est, fec_mat, nue FROM (m10t INNER JOIN m03t ON m10t.gru=m03t.gru) WHERE (mat='') and (can='') and (m10t.nue='1') ORDER BY CAST(m03t.niv AS SIGNED), m10t.gru, ape_est, nom_est","NO");
if ($obj_bd->numregistros>0)
{
	//$this->titulo="ESTUDIANTES NUEVOS QUE PAGARON Y NO HAN MATRICULADO";
	$log = "Nuevos : \n";
	file_put_contents('log_env_not_pag_mat.log', $log, FILE_APPEND);
	$i=1;
	$l=1;
	while ($i<=($obj_bd->numregistros))
	{
		$registro = $obj_bd->bd_extraer();
		$gru=$registro[0];
		$cod_est=$registro[1];
		$ape_est=utf8_decode($registro[2]);	
		$nom_est=utf8_decode($registro[3]);	

		
		
		$obj_bd_car->bd_consultar("SELECT id, cp0, cp9, cp10 FROM v01t WHERE (cp0='M') and (cp1='$cod_est') and (cp4='$ano') and (cp10='') and (cp23!='0') LIMIT 1","NO");
		if ($obj_bd_car->numregistros>0){
			

			$reg_car = $obj_bd_car->bd_extraer();
			$val_pag = $reg_car['cp9'];

			$obj_bd1->bd_consultar("SELECT * FROM m59t WHERE (cod_est='$cod_est')","NO");
			if ($obj_bd1->numregistros>0){
				$registro2 = $obj_bd1->bd_extraer();

				if($registro2['pas_rea']=='4'){
					if($registro2['fir_con']=='1'){

						$log = $l.". Estudiante : ".$cod_est." - ".$ape_est." ".$nom_est."\n";
						file_put_contents('log_env_not_pag_mat.log', $log, FILE_APPEND);

						$cel_papa='';
						$cor_papa='';
						$obj_bd1->bd_consultar("SELECT cel, cor FROM m12t WHERE (cod_est='$cod_est') and (reg_pad!='N')","NO");
						if ($obj_bd1->numregistros>0)
						{
							$registro1 = $obj_bd1->bd_extraer();
							$cel_papa = $registro1['cel'];
							$cor_papa = $registro1['cor'];
						}
						$cel_mama='';
						$cor_mama='';
						$obj_bd1->bd_consultar("SELECT cel, cor FROM m13t WHERE (cod_est='$cod_est') and (reg_pad!='N')","NO");
						if ($obj_bd1->numregistros>0)
						{
							$registro1 = $obj_bd1->bd_extraer();
							$cel_mama = $registro1['cel'];
							$cor_mapa = $registro1['cor'];
						}
						if(($cor_papa!='')||($cor_mama!='')){
							$mensaje = "<img alt='{$obj_sou->title}' src='".$obj_sou->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$obj_sou->logo_width}' height='{$obj_sou->logo_height}' /><br><br>";
							$mensaje .= "<p style='margin-top: 20px;'>Apreciado padre de familia o acudiente,</p>";
							$mensaje .= "<p style='margin-bottom: 20px;'>
									      Hemos verificado que usted ha realizado todos los pasos requeridos para matricular.
									    </p>";
							$mensaje .= "<p style='margin-bottom: 20px;'>
									      Aún está pendiente la revisión por parte del personal encargado de matrículas, siga pendiente de su correo o ingresa a la plataforma a matrículas para verificar si su hijo(a) ya se encuentra matriculado.
									    </p>";

							$asunto = 'Verificacion Proceso Matriculas';
							
							if($cor_papa!=''){					
								//$enviado=$obj_fun->enviar_email($cor_papa,$asunto,$mensaje,"",false,false);
							}
							if($cor_mama!=''){
								if($cor_papa!=$cor_mama){
													
									//$enviado=$obj_fun->enviar_email($cor_mama,$asunto,$mensaje,"",false,false);
								}
							}
						}
						$l+=1;
					}
				}
			}
			
		}
		$i+=1;
	}
}

$obj_bd->bd_consultar("SELECT m10t.gru, cod_est, ape_est, nom_est, fec_mat, nue FROM (m10t INNER JOIN m03t ON m10t.gru=m03t.gru) WHERE (mat='') and (can='') and (m10t.nue='') ORDER BY CAST(m03t.niv AS SIGNED), m10t.gru, ape_est, nom_est","NO");
if ($obj_bd->numregistros>0)
{
	//$this->titulo="ESTUDIANTES ANTIGUOS QUE PAGARON Y NO HAN MATRICULADO";
	$log = "Antiguos : \n";
	file_put_contents('log_env_not_pag_mat.log', $log, FILE_APPEND);
	$i=1;
	$l=1;
	while ($i<=($obj_bd->numregistros))
	{
		$registro = $obj_bd->bd_extraer();
		$gru=$registro[0];
		$cod_est=$registro[1];
		$ape_est=utf8_decode($registro[2]);	
		$nom_est=utf8_decode($registro[3]);

		
		
		$obj_bd_car->bd_consultar("SELECT id, cp0, cp9, cp10 FROM v01t WHERE (cp0='M') and (cp1='$cod_est') and (cp4='$ano') and (cp10='') and (cp23!='0') LIMIT 1","NO");
		if ($obj_bd_car->numregistros>0){
			$reg_car = $obj_bd_car->bd_extraer();
			$val_pag = $reg_car['cp9'];

			
			
			$obj_bd1->bd_consultar("SELECT * FROM m59t WHERE (cod_est='$cod_est')","NO");
			if ($obj_bd1->numregistros>0){
				$registro2 = $obj_bd1->bd_extraer();

				if($registro2['pas_rea']=='4'){
					if($registro2['fir_con']=='1'){

						$log = $l.". Estudiante : ".$cod_est." - ".$ape_est." ".$nom_est."\n";
						file_put_contents('log_env_not_pag_mat.log', $log, FILE_APPEND);

						$cel_papa='';
						$cor_papa='';
						$obj_bd1->bd_consultar("SELECT cel, cor FROM m12t WHERE (cod_est='$cod_est') and (reg_pad!='N')","NO");
						if ($obj_bd1->numregistros>0)
						{
							$registro1 = $obj_bd1->bd_extraer();
							$cel_papa = $registro1['cel'];
							$cor_papa = $registro1['cor'];
						}
						$cel_mama='';
						$cor_mama='';
						$obj_bd1->bd_consultar("SELECT cel, cor FROM m13t WHERE (cod_est='$cod_est') and (reg_pad!='N')","NO");
						if ($obj_bd1->numregistros>0)
						{
							$registro1 = $obj_bd1->bd_extraer();
							$cel_mama = $registro1['cel'];
							$cor_mapa = $registro1['cor'];
						}
						if(($cor_papa!='')||($cor_mama!='')){
							$mensaje = "<img alt='{$obj_sou->title}' src='".$obj_sou->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$obj_sou->logo_width}' height='{$obj_sou->logo_height}' /><br><br>";
							$mensaje .= "<p style='margin-top: 20px;'>Apreciado padre de familia o acudiente,</p>";
							$mensaje .= "<p style='margin-bottom: 20px;'>
									      Hemos verificado que usted ha realizado todos los pasos requeridos para matricular.
									    </p>";
							$mensaje .= "<p style='margin-bottom: 20px;'>
									      Aún está pendiente la revisión por parte del personal encargado de matrículas, siga pendiente de su correo o ingresa a la plataforma a matrículas para verificar si su hijo(a) ya se encuentra matriculado.
									    </p>";

							$asunto = 'Verificacion Proceso Matriculas';
							
							if($cor_papa!=''){					
								//$enviado=$obj_fun->enviar_email($cor_papa,$asunto,$mensaje,"",false,false);
							}
							if($cor_mama!=''){
								if($cor_papa!=$cor_mama){
													
									//$enviado=$obj_fun->enviar_email($cor_mama,$asunto,$mensaje,"",false,false);
								}
							}
						}
						$l+=1;
					}
				}
			}

			
		}
		$i+=1;
	}
}


$obj_bd->bd_desconectar();

?>