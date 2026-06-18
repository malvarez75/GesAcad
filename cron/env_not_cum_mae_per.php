<?php
date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());
//$fec=date('Y-m-d', strtotime("2025-03-9"));
$ano_act=date('Y', strtotime($fec));
$mes_act=date('m', strtotime($fec));
$dia_act=date('d', strtotime($fec));
$dia_sem=date('w', strtotime($fec));

$fec_cum =date('Y-m-d', strtotime($fec." + 1 days"));
$ano_cum=date('Y', strtotime($fec_cum));
$mes_cum=date('m', strtotime($fec_cum));
$dia_cum=date('d', strtotime($fec_cum));

$hor=date('H:i', time());
$hora=date('H', time());

$log = $fec.", ".$hor."\n";
file_put_contents('log_env.log', $log, FILE_APPEND);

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

$obj_bd = new data ();
$obj_bd1 = new data ();

$obj_bd->bd_consultar ("Select * from m01t","No");
if ($obj_bd->numregistros > 0)
{
	$registro = $obj_bd->bd_extraer();
	$not_cum_est=$obj_fun->decrypt($registro['not_cum_est']);
	
	$ult_fec_env="0000-00-00";
	if(file_exists('log_not_cum_mae.log')){
		$ult_fec_env=file_get_contents('log_not_cum_mae.log');		
	}	

	$log = "fecha_actual : ".$fec.", dia_actual : ".$dia_sem.", fecha_cumpleaños : ".$fec_cum."\n";
	file_put_contents('log_env_not_cum_mae.log', $log, FILE_APPEND);

	$log = "Ultima Fecha de Envío : ".$ult_fec_env."\n";
	file_put_contents('log_env_not_cum_mae.log', $log, FILE_APPEND);

	if($not_cum_est=='1'){
		if($fec>$ult_fec_env){
			if($hora>=18){

				$mat_est=array();
				$mat_fec=array();

				if(($dia_sem>=1)&&($dia_sem<=4)){ //Se enviará de domingo a jueves en horas de la noche
                	$obj_bd->bd_consultar("SELECT ape_pro, nom_pro, fec_nac FROM m02t WHERE (fec_nac like '%-".$mes_cum."-".$dia_cum."') order by ape_pro, ape_pro","false");
					if ($obj_bd->numregistros > 0){
						$i=0;
						$continuar=true;
		                while (($i<$obj_bd->numregistros)&&($continuar)){
		                    $r = $obj_bd->bd_extraer();
		                    $ape_pro = ($r['ape_pro']);
		                    $nom_pro = ($r['nom_pro']);
		                    $fec_nac = $r['fec_nac'];
		                   
		                    $mat_est[]=$ape_pro." ".$nom_pro;
		                    $mat_fec[]=date('d-m-Y',strtotime($fec_nac));

		                    $i++;
		                }
		            } 
		            $obj_bd->bd_consultar("SELECT ape_pro, nom_pro, fec_nac FROM m09t WHERE (fec_nac like '%-".$mes_cum."-".$dia_cum."') order by ape_pro, ape_pro","false");
					if ($obj_bd->numregistros > 0){
						$i=0;
						$continuar=true;
		                while (($i<$obj_bd->numregistros)&&($continuar)){
		                    $r = $obj_bd->bd_extraer();
		                    $ape_pro = ($r['ape_pro']);
		                    $nom_pro = ($r['nom_pro']);
		                    $fec_nac = $r['fec_nac'];
		                   
		                    $mat_est[]=$ape_pro." ".$nom_pro;
		                    $mat_fec[]=date('d-m-Y',strtotime($fec_nac));

		                    $i++;
		                }
		            }                 	
                }else{
                	if($dia_sem==0){ //se enviarían los del fin de semana
                		$fec_ini = date("Y-m-d",strtotime($fec." -1 days"));

                		while($fec_ini<=$fec_cum){

                			$log = "Dia : ".$fec_ini."\n";
							file_put_contents('log_env_not_cum_mae.log', $log, FILE_APPEND);

							$mes_ini=date('m', strtotime($fec_ini));
							$dia_ini=date('d', strtotime($fec_ini));

							$obj_bd->bd_consultar("SELECT ape_pro, nom_pro, fec_nac FROM m02t WHERE (fec_nac like '%-".$mes_ini."-".$dia_ini."') order by ape_pro, nom_pro","false");
							if ($obj_bd->numregistros > 0){
								$i=0;
								$continuar=true;
				                while (($i<$obj_bd->numregistros)&&($continuar)){
				                    $r = $obj_bd->bd_extraer();
				                    $ape_pro = ($r['ape_pro']);
				                    $nom_pro = ($r['nom_pro']);
				                    $fec_nac = $r['fec_nac'];

				                    $mat_est[]=$ape_pro." ".$nom_pro;
				                    $mat_fec[]=date('d-m-Y',strtotime($fec_nac));

				                    $i++;
				                }
				            }   
				            $obj_bd->bd_consultar("SELECT ape_pro, nom_pro, fec_nac FROM m09t WHERE (fec_nac like '%-".$mes_ini."-".$dia_ini."') order by ape_pro, nom_pro","false");
							if ($obj_bd->numregistros > 0){
								$i=0;
								$continuar=true;
				                while (($i<$obj_bd->numregistros)&&($continuar)){
				                    $r = $obj_bd->bd_extraer();
				                    $ape_pro = ($r['ape_pro']);
				                    $nom_pro = ($r['nom_pro']);
				                    $fec_nac = $r['fec_nac'];

				                    $mat_est[]=$ape_pro." ".$nom_pro;
				                    $mat_fec[]=date('d-m-Y',strtotime($fec_nac));

				                    $i++;
				                }
				            }   

                			$fec_ini = date("Y-m-d",strtotime($fec_ini." +1 days"));
                		}
                	}
                }

				if(!empty($mat_est)){
					$log = "Se enviará el correo\n";
					file_put_contents('log_env_not_cum_mae.log', $log, FILE_APPEND);
					
					
					$mensaje = "<img alt='{$obj_sou->title}' src='".$obj_sou->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$obj_sou->logo_width}' height='{$obj_sou->logo_height}' /><br><br>";
					$mensaje .= "Cordial saludo,<br><br>";
					$mensaje .= "A continuación encontrará los empleados que han cumplido años.<br><br>";
					$mensaje .= "<table border='1'>";
					$mensaje .= "<thead><tr>";
					$mensaje .= "<td>EMPLEADO</td>";
					$mensaje .= "<td>FECHA DE NACIMIENTO</td>";
					$mensaje .= "<td>EDAD</td>";
					$mensaje .= "</tr></thead><tbody>";
					foreach ($mat_est as $key => $estudiante) {
						$mensaje .= "<tr>";
						$mensaje .= "<td>".$estudiante."</td>";
						$mensaje .= "<td>".$mat_fec[$key]."</td>";
						$mensaje .= "<td>".$obj_fun->tiempo_transcurrido($mat_fec[$key],$fec,'NA')."</td>";
						$mensaje .= "</tr>";

						$log = "EMPLEADO : ".$estudiante.", Fecha : ".$mat_fec[$key].", \n";
						file_put_contents('log_env_not_cum_mae.log', $log, FILE_APPEND);
					}
					$mensaje .= "</tbody></table><br>";
					$mensaje .= $obj_sou->confidencial;

					$asunto = 'Cumpleaños Empleados '.date('d-m-Y',strtotime($fec_cum));

					$cor_rec='';
					$obj_bd->bd_consultar("SELECT cor_pro FROM m02t where (rec='1')","no");
					if ($obj_bd->numregistros > 0){
						$i=0;
						while ($i<$obj_bd->numregistros){
							$registro2 = $obj_bd->bd_extraer();
							if($cor_rec!=''){
								$cor_rec .= ',';	
							}
							$cor_rec .= $registro2['cor_pro'];

							$i++;
						}
					}
					$cor_rec.=", dbernal@calasanz-pereira.edu.co";    
					$cor_rec.=", jmartinez@calasanz-pereira.edu.co";
					$cor_rec.=", alesouri@calasanz-pereira.edu.co";
					$cor_rec.=", mcardenas@calasanz-pereira.edu.co";

					/*$cor_rec.=", malvarezlenis@gmail.com";
					$cor_rec.=", newwarems@gmail.com";*/

					$log = "Correo Rector : ".$cor_rec."\n";
					file_put_contents('log_env_not_cum_mae.log', $log, FILE_APPEND);
					if($cor_rec!=""){
						$enviado=$obj_fun->enviar_email($cor_rec,$asunto,$mensaje,"",false,false);
					}
				}
				$log = $fec;
				file_put_contents('log_not_cum_mae.log', $log);
			}
		}
	}
}
$obj_bd->bd_desconectar();
//$obj_bd1->bd_desconectar();
?>