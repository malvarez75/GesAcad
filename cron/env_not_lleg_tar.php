<?php
date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());
$hor=date('H:i', time());
$hora=date('H', time());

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

$per_act=$obj_sou->buscar_periodo();

$log = "Periodo : ".$per_act."\n";
file_put_contents('log_env_not_lleg_tar.log', $log, FILE_APPEND);

$obj_bd = new data ();
$obj_bd1 = new data ();
$obj_bd2 = new data ();

$obj_bd->bd_consultar ("Select * from m01t","No");
if ($obj_bd->numregistros > 0)
{
	$registro = $obj_bd->bd_extraer();
	$env_cor_lleg_tar=$obj_fun->decrypt($registro['env_cor_lleg_tar']);
	
	$ult_fec_env="0000-00-00";
	if(file_exists('log_not_lleg_tar.log')){
		$ult_fec_env=file_get_contents('log_not_lleg_tar.log');		
	}

	$log = "Ultima Fecha de Envío : ".$ult_fec_env."\n";
	file_put_contents('log_env_not_lleg_tar.log', $log, FILE_APPEND);

	if($env_cor_lleg_tar=='1'){
		if($fec>$ult_fec_env){
			if($hora>=10){

				$mat_gru_gen=array();
				$mat_cod_est_gen=array();
				$mat_est_gen=array();
				$mat_fec_gen=array();
				$mat_acu_gen_per=array();
				$mat_acu_gen=array();
				$mat_adj_gen=array();

				$obj_bd1->bd_consultar ("SELECT DISTINCT m10t.gru FROM (m10t INNER JOIN v07t_".$per_act." ON m10t.cod_est=v07t_".$per_act.".cod_est) WHERE fec = '$fec' AND hor = 0 AND tar = '1' AND env_cor = '1' ORDER BY CAST(m10t.niv AS SIGNED), gru","No");
				if ($obj_bd1->numregistros > 0)
				{
					$j=0;
	                while ($j<$obj_bd1->numregistros){
	                	$r1 = $obj_bd1->bd_extraer();
						$gru = $r1['gru'];

						$mat_gru=array();
						$mat_cod_est=array();
						$mat_est=array();
						$mat_fec=array();
						$mat_acu_per=array();
						$mat_acu=array();
						$mat_adj=array();

						$obj_bd->bd_consultar("SELECT m10t.cod_est, m10t.ape_est, m10t.nom_est, m10t.gru, v07t_".$per_act.".adj FROM (m10t INNER JOIN v07t_".$per_act." ON m10t.cod_est=v07t_".$per_act.".cod_est) where (v07t_".$per_act.".gru='$gru') and (v07t_".$per_act.".fec='$fec') and (v07t_".$per_act.".hor='0') and (v07t_".$per_act.".tar='1') and (v07t_".$per_act.".env_cor='1') ORDER BY CAST(m10t.niv AS SIGNED), m10t.gru, m10t.ape_est, m10t.nom_est","false");
						if ($obj_bd->numregistros > 0){
							$i=0;
			                while ($i<$obj_bd->numregistros){
			                    $r = $obj_bd->bd_extraer();
			                    $gru = $r['gru'];
			                    $cod_est = $r['cod_est'];
			                    $ape_est = $r['ape_est'];
			                    $nom_est = $r['nom_est'];
								$adj = $r['adj'];

			                    $acu_per=0;
			                    $obj_bd2->bd_consultar("SELECT COUNT(cod_est) FROM v07t_".$per_act." WHERE cod_est='$cod_est' and (hor='0') and (tar='1') GROUP BY cod_est","false");
								if ($obj_bd2->numregistros > 0){
									$r = $obj_bd2->bd_extraer();
									$acu_per = $r[0];
								}

								$acu=0;
								for ($k=1; $k <= $per_act; $k++) { 
				                    $obj_bd2->bd_consultar("SELECT COUNT(cod_est) FROM v07t_".$k." WHERE cod_est='$cod_est' and (hor='0') and (tar='1') GROUP BY cod_est","false");
									if ($obj_bd2->numregistros > 0){
										$r = $obj_bd2->bd_extraer();
										$acu += $r[0];
									}
								}
			                   
			                    $mat_gru[]=$gru;
			                    $mat_cod_est[]=$cod_est;
			                    $mat_est[]=$ape_est." ".$nom_est;
			                    $mat_fec[]=date('d-m-Y',strtotime($fec));
			                    $mat_acu_per[]=$acu_per;
			                    $mat_acu[]=$acu;
			                    $mat_adj[]=$adj;

			                    $mat_gru_gen[]=$gru;
			                    $mat_cod_est_gen[]=$cod_est;
			                    $mat_est_gen[]=$ape_est." ".$nom_est;
			                    $mat_fec_gen[]=date('d-m-Y',strtotime($fec));
			                    $mat_acu_gen_per[]=$acu_per;
			                    $mat_acu_gen[]=$acu;
			                    $mat_adj_gen[]=$adj;

			                    $i++;
			                }
			            }

			            if(!empty($mat_gru)){
			            	$obj_bd->bd_consultar("SELECT m03t.ced_pro, m02t.cor_pro FROM (m03t INNER JOIN m02t ON m03t.ced_pro=m02t.ced_pro) WHERE gru='$gru'","false");
							if ($obj_bd->numregistros > 0){
								$r = $obj_bd->bd_extraer();
								$cor_rec = $r['cor_pro'];

								$log = "Se enviará el correo al director de ".$gru."\n";
								file_put_contents('log_env_not_lleg_tar.log', $log, FILE_APPEND);
								
								$mensaje = "<img alt='{$obj_sou->title}' src='".$obj_sou->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$obj_sou->logo_width}' height='{$obj_sou->logo_height}' /><br><br>";
								$mensaje .= "<p style='margin-top: 20px;'>Cordial saludo,</p>";
								$mensaje .= "<p style='margin-bottom: 20px;'>
										      A continuación encontrará la lista de estudiantes que fueron registrados con <strong>llegada tarde</strong> y que además se envió correo a sus padres o acudientes.
										    </p>";
								$mensaje .= "<table style='width: 100%; border-collapse: collapse; font-size: 13px; background: #fff;'>";
								$mensaje .= "<thead><tr style='background-color: #3f72af; color: #ffffff; text-align: left;'>";
								$mensaje .= "<th style='padding: 10px; border: 1px solid #e0e0e0;'>GRUPO</th>";
								$mensaje .= "<th style='padding: 10px; border: 1px solid #e0e0e0;'>CODIGO</th>";
								$mensaje .= "<th style='padding: 10px; border: 1px solid #e0e0e0;'>ESTUDIANTE</th>";
								$mensaje .= "<th style='padding: 10px; border: 1px solid #e0e0e0;'>FECHA</th>";
								$mensaje .= "<th style='padding: 10px; border: 1px solid #e0e0e0;'>LLEGADAS ACUMULADAS EN EL PERIODO</th>";
								$mensaje .= "<th style='padding: 10px; border: 1px solid #e0e0e0;'>LLEGADAS ACUMULADAS EN TOTAL</th>";
								$mensaje .= "<th style='padding: 10px; border: 1px solid #e0e0e0;'>ADJUNTO EN EL EMAIL</th>";
								$mensaje .= "</tr></thead><tbody>";
								foreach ($mat_est as $key => $estudiante) {
									$mensaje .= "<tr style='background-color: #f9f9f9;'>";
									$mensaje .= "<td style='padding: 8px; border: 1px solid #e0e0e0;'>".$mat_gru[$key]."</td>";
									$mensaje .= "<td style='padding: 8px; border: 1px solid #e0e0e0;'>".$mat_cod_est[$key]."</td>";
									$mensaje .= "<td style='padding: 8px; border: 1px solid #e0e0e0;'>".$estudiante."</td>";
									$mensaje .= "<td style='padding: 8px; border: 1px solid #e0e0e0;'>".$mat_fec[$key]."</td>";
									$mensaje .= "<td style='padding: 8px; border: 1px solid #e0e0e0;'>".$mat_acu_per[$key]."</td>";
									$mensaje .= "<td style='padding: 8px; border: 1px solid #e0e0e0;'>".$mat_acu[$key]."</td>";
									$mensaje .= "<td style='padding: 8px; border: 1px solid #e0e0e0;'>".$mat_adj[$key]."</td>";
									$mensaje .= "</tr>";

									$log = "Grupo : ".$mat_gru[$key].", Estudiante : ".$estudiante.", Fecha : ".$mat_fec[$key].", \n";
									file_put_contents('log_env_not_lleg_tar.log', $log, FILE_APPEND);
								}
								$mensaje .= "</tbody></table>";

								$asunto = 'Registro de Llegadas Tarde '.date('d-m-Y',strtotime($fec));

								$log = "Correo Receptor : ".$cor_rec."\n";
								file_put_contents('log_env_not_lleg_tar.log', $log, FILE_APPEND);
								if($cor_rec!=""){
									$enviado=$obj_fun->enviar_email($cor_rec,$asunto,$mensaje,"",false,false);
								}
							}
						}
			            $j++;
			        }
			    }

				if(!empty($mat_gru_gen)){
					$log = "Se enviará el correo a directivos y rector\n";
					file_put_contents('log_env_not_lleg_tar.log', $log, FILE_APPEND);
					

					$mensaje = "<img alt='{$obj_sou->title}' src='".$obj_sou->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$obj_sou->logo_width}' height='{$obj_sou->logo_height}' /><br><br>";
					$mensaje .= "<p style='margin-top: 20px;'>Cordial saludo,</p>";
					$mensaje .= "<p style='margin-bottom: 20px;'>
							      A continuación encontrará la lista de estudiantes que fueron registrados con <strong>llegada tarde</strong> y que además se envió correo a sus padres o acudientes.
							    </p>";
					$mensaje .= "<table style='width: 100%; border-collapse: collapse; font-size: 13px; background: #fff;'>";
					$mensaje .= "<thead><tr style='background-color: #3f72af; color: #ffffff; text-align: left;'>";
					$mensaje .= "<th style='padding: 10px; border: 1px solid #e0e0e0;'>GRUPO</th>";
					$mensaje .= "<th style='padding: 10px; border: 1px solid #e0e0e0;'>CODIGO</th>";
					$mensaje .= "<th style='padding: 10px; border: 1px solid #e0e0e0;'>ESTUDIANTE</th>";
					$mensaje .= "<th style='padding: 10px; border: 1px solid #e0e0e0;'>FECHA</th>";
					$mensaje .= "<th style='padding: 10px; border: 1px solid #e0e0e0;'>LLEGADAS ACUMULADAS EN EL PERIODO</th>";
					$mensaje .= "<th style='padding: 10px; border: 1px solid #e0e0e0;'>LLEGADAS ACUMULADAS EN TOTAL</th>";
					$mensaje .= "<th style='padding: 10px; border: 1px solid #e0e0e0;'>ADJUNTO EN EL EMAIL</th>";
					$mensaje .= "</tr></thead><tbody>";
					foreach ($mat_est_gen as $key => $estudiante) {
						$mensaje .= "<tr style='background-color: #f9f9f9;'>";
									$mensaje .= "<td style='padding: 8px; border: 1px solid #e0e0e0;'>".$mat_gru_gen[$key]."</td>";
									$mensaje .= "<td style='padding: 8px; border: 1px solid #e0e0e0;'>".$mat_cod_est_gen[$key]."</td>";
									$mensaje .= "<td style='padding: 8px; border: 1px solid #e0e0e0;'>".$estudiante."</td>";
									$mensaje .= "<td style='padding: 8px; border: 1px solid #e0e0e0;'>".$mat_fec_gen[$key]."</td>";
									$mensaje .= "<td style='padding: 8px; border: 1px solid #e0e0e0;'>".$mat_acu_gen_per[$key]."</td>";
									$mensaje .= "<td style='padding: 8px; border: 1px solid #e0e0e0;'>".$mat_acu_gen[$key]."</td>";
									$mensaje .= "<td style='padding: 8px; border: 1px solid #e0e0e0;'>".$mat_adj_gen[$key]."</td>";
									$mensaje .= "</tr>";

						$log = "Grupo : ".$mat_gru_gen[$key].", Estudiante : ".$estudiante.", Fecha : ".$mat_fec_gen[$key].", \n";
						file_put_contents('log_env_not_lleg_tar.log', $log, FILE_APPEND);
					}
					$mensaje .= "</tbody></table><br>";
					$asunto = 'Registro de Llegadas Tarde '.date('d-m-Y',strtotime($fec));

					$cor_rec='';
					$obj_bd->bd_consultar("SELECT cor_pro FROM m02t where (rec='1') or (tip='1')","no");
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
					$obj_bd->bd_consultar("SELECT cor_pro FROM m09t where (tip='1')","no");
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

					$log = "Correo Receptor : ".$cor_rec."\n";
					file_put_contents('log_env_not_lleg_tar.log', $log, FILE_APPEND);
					if($cor_rec!=""){
						$enviado=$obj_fun->enviar_email($cor_rec,$asunto,$mensaje,"",false,false);
					}
				}
				$log = $fec;
				file_put_contents('log_not_lleg_tar.log', $log);
			}
		}
	}
}
$obj_bd->bd_desconectar();

?>