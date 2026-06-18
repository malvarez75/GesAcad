<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once 'phpmailer/Exception.php';
require_once 'phpmailer/PHPMailer.php';
require_once 'phpmailer/SMTP.php';

require_once 'encriptar.php';

class functions extends encriptar{
	var $usuario_valido;
	
	public function verificar_usuario($log, $pwd)
	{
		date_default_timezone_set("America/Bogota");
		$ano_lec=date('Y', time());
		$fec=date('Y/m/d', time());
		$hor=date('H:i', time());
		$this->loggin = $log;
		$this->usuario_valido=-1;
		if($log!=""){
			if($pwd!=""){
				$obj_bd1 = new data ();
				$obj_bd1->bd_base_gen();
				$obj_bd1->bd_consultar("Select * from m07t where (nom_usu='".$log."')");
				if ($obj_bd1->numregistros > 0){
					$registro = $obj_bd1->bd_extraer();
					if ($registro['pas'] == $pwd){
						@session_start();
						$_SESSION['ced']=$registro['ced'];
						$_SESSION['nom_usu']=$this->decrypt($registro['nom_usu']);
						$_SESSION['menu']="";
						$_SESSION['ace_pol']=$registro['ace_pol'];
						$_SESSION['ie']=$registro['ins'];
						$_SESSION['fec_act']=$registro['fec_act'];
						$_SESSION['men_act']="";
						$_SESSION['cat']=$registro['cat'];

						$obj_bd1 = new data ();
						$obj_bd1->bd_consultar("Select * from m01t");
						if ($obj_bd1->numregistros > 0)
						{   
							$registro1 = $obj_bd1->bd_extraer();
							$_SESSION['fec_cie']=$this->decrypt($registro1['fec_cie_pla']);
							$_SESSION['fec_cie_obs_1']=$this->decrypt($registro1['fec_cie_obs_1']);
							$_SESSION['fec_cie_obs_2']=$this->decrypt($registro1['fec_cie_obs_2']);
							$_SESSION['fec_cie_obs_3']=$this->decrypt($registro1['fec_cie_obs_3']);
							$_SESSION['fec_cie_obs_4']=$this->decrypt($registro1['fec_cie_obs_4']);
							$_SESSION['fec_cie_sem']=$this->decrypt($registro1['fec_cie_sem']);
							$_SESSION['fin_1']=$this->decrypt($registro1['fin_1']);
							$_SESSION['fin_2']=$this->decrypt($registro1['fin_2']);
							$_SESSION['fin_3']=$this->decrypt($registro1['fin_3']);
							$_SESSION['fin_4']=$this->decrypt($registro1['fin_4']);
							$_SESSION['fcnpf_1']=$this->decrypt($registro1['fcnpf_1']);
							$_SESSION['fcnpf_2']=$this->decrypt($registro1['fcnpf_2']);
							$_SESSION['fcnpf_3']=$this->decrypt($registro1['fcnpf_3']);
							$_SESSION['fcnpf_4']=$this->decrypt($registro1['fcnpf_4']);							
							$_SESSION['cor_rec']=$this->decrypt($registro1['cor_rec']);
							$_SESSION['not_pad']=$this->decrypt($registro1['not_pad']);
							$_SESSION['dia_ano']=$this->decrypt($registro1['dia_ano']);						
							$_SESSION['fec_cie_rec']=$this->decrypt($registro1['fec_cie_rec']);
							$_SESSION['ano_mat']=$this->decrypt($registro1['ano_mat']);
							$_SESSION['fec_ini_mat']=$this->decrypt($registro1['fec_ini_mat']);
							$_SESSION['fec_ini_mat_ant']=$this->decrypt($registro1['fec_ini_mat_ant']);
							$_SESSION['nom_rec']=utf8_decode($this->decrypt($registro1['nom_rec']));
							$_SESSION['nom_sec']=utf8_decode($this->decrypt($registro1['nom_sec']));
							$_SESSION['doc_rec']=$this->decrypt($registro1['doc_rec']);
							$_SESSION['doc_sec']=$this->decrypt($registro1['doc_sec']);
							$_SESSION['pro']=utf8_decode($this->decrypt($registro1['pro']));							
							$_SESSION['doc_pro']=utf8_decode($this->decrypt($registro1['doc_pro']));						
							$_SESSION['gen_fol_lib_val']=$this->decrypt($registro1['gen_fol_lib_val']);
							$_SESSION['num_hor_lun']=$this->decrypt($registro1['num_hor_lun']);
							$_SESSION['num_hor_mar']=$this->decrypt($registro1['num_hor_mar']);
							$_SESSION['num_hor_mie']=$this->decrypt($registro1['num_hor_mie']);
							$_SESSION['num_hor_jue']=$this->decrypt($registro1['num_hor_jue']);
							$_SESSION['num_hor_vie']=$this->decrypt($registro1['num_hor_vie']);
							$_SESSION['des_baj']=$this->decrypt($registro1['des_baj']);
							$_SESSION['des_bas']=$this->decrypt($registro1['des_bas']);
							$_SESSION['des_alt']=$this->decrypt($registro1['des_alt']);
							$_SESSION['des_sup']=$this->decrypt($registro1['des_sup']);
							$_SESSION['smtp_host']=$this->decrypt($registro1['smtp_host']);
							$_SESSION['smtp_user']=$this->decrypt($registro1['smtp_user']);
							$_SESSION['smtp_pas']=$this->decrypt($registro1['smtp_pas']);
							$_SESSION['rep_dir_cur']=$this->decrypt($registro1['rep_dir_cur']);
							$_SESSION['max_act_cal']=$this->decrypt($registro1['max_act_cal']);
							$_SESSION['dia_ant_cal']=$this->decrypt($registro1['dia_ant_cal']);
							$_SESSION['fec_ini_ano_lec']=$this->decrypt($registro1['fec_ini_ano_lec']);
							$_SESSION['fec_fin_ano_lec']=$this->decrypt($registro1['fec_fin_ano_lec']);
							$_SESSION['men_car']=$this->decrypt($registro1['men_car']);
							$_SESSION['fec_ape_sem']=$this->decrypt($registro1['fec_ape_sem']);
							$_SESSION['not_coo']=$this->decrypt($registro1['not_coo']);
							$_SESSION['pub_res_com']=$this->decrypt($registro1['pub_res_com']);
							$_SESSION['prom_are']=$this->decrypt($registro1['prom_are']);
							$_SESSION['num_are']=$this->decrypt($registro1['num_are']);
							$_SESSION['act_dat']=$this->decrypt($registro1['act_dat']);
							$_SESSION['dat_acu']=$this->decrypt($registro1['dat_acu']);
							$_SESSION['not_tar_ide']=$this->decrypt($registro1['not_tar_ide']);
							$_SESSION['nom_sem']=$this->decrypt($registro1['nom_sem']);
							$_SESSION['gra_min_sem']=$this->decrypt($registro1['gra_min_sem']);
							$_SESSION['gra_max_sem']=$this->decrypt($registro1['gra_max_sem']);
							$_SESSION['mos_hor']=$this->decrypt($registro1['mos_hor']);
							$_SESSION['avi_ven']=$this->decrypt($registro1['avi_ven']);
							$_SESSION['dias_avi_ven']=$this->decrypt($registro1['dias_avi_ven']);
							$_SESSION['per_fac_ven']=$this->decrypt($registro1['per_fac_ven']);
							$_SESSION['link_pse']=$this->decrypt($registro1['link_pse']);
							$_SESSION['link_ban']=$this->decrypt($registro1['link_ban']);
							$_SESSION['dig_jus']=$this->decrypt($registro1['dig_jus']);
							$_SESSION['per_una_fac']=$this->decrypt($registro1['per_una_fac']);
							$_SESSION['avi_eps_mat']=$this->decrypt($registro1['avi_eps_mat']);
							$_SESSION['acc_dat_est']=$this->decrypt($registro1['acc_dat_est']);
							$_SESSION['dir_dian']=$this->decrypt($registro1['dir_dian']);
							$_SESSION['pla_fec']=$this->decrypt($registro1['pla_fec']);
							$_SESSION['mes_pz1']=$this->decrypt($registro1['mes_pz1']);
							$_SESSION['mes_pz2']=$this->decrypt($registro1['mes_pz2']);
							$_SESSION['mes_pz3']=$this->decrypt($registro1['mes_pz3']);
							$_SESSION['mes_pz4']=$this->decrypt($registro1['mes_pz4']);
							$_SESSION['jef_man']=$this->decrypt($registro1['jef_man']);
							$_SESSION['alm']=$this->decrypt($registro1['alm']);
							$_SESSION['sep_niv_fol']=$this->decrypt($registro1['sep_niv_fol']);
							$_SESSION['not_por']=$this->decrypt($registro1['not_por']);
							$_SESSION['ws_pay']=$this->decrypt($registro1['ws_pay']);
							$_SESSION['not_con']=$this->decrypt($registro1['not_con']);
							$_SESSION['jef_com']=$this->decrypt($registro1['jef_com']);
							$_SESSION['cod_ano']=$this->decrypt($registro1['cod_ano']);
							$_SESSION['des_bol']=$this->decrypt($registro1['des_bol']);
							$_SESSION['smtp_pue']=$this->decrypt($registro1['smtp_pue']);
							$_SESSION['smtp_seg']=$this->decrypt($registro1['smtp_seg']);
							$_SESSION['ano_ins']=$this->decrypt($registro1['ano_ins']);
							$_SESSION['pag_ins']=$this->decrypt($registro1['pag_ins']);
							$_SESSION['sep_cup']=$this->decrypt($registro1['sep_cup']);
							$_SESSION['act_dat_sep_cup']=$this->decrypt($registro1['act_dat_sep_cup']);
							$_SESSION['fec_ini_sep_cup']=$this->decrypt($registro1['fec_ini_sep_cup']);
							$_SESSION['fec_fin_sep_cup']=$this->decrypt($registro1['fec_fin_sep_cup']);
							$_SESSION['paz_sal_sep_cup']=$this->decrypt($registro1['paz_sal_sep_cup']);
							$_SESSION['num_dig_ano_cod']=$this->decrypt($registro1['num_dig_ano_cod']);
							$_SESSION['doc_ins']=$this->decrypt($registro1['doc_ins']);
							$_SESSION['rec_asi']=$this->decrypt($registro1['rec_asi']);
							$_SESSION['dat_est_may']=$this->decrypt($registro1['dat_est_may']);
							$_SESSION['obl_adm_mat']=$this->decrypt($registro1['obl_adm_mat']);
							$_SESSION['obl_lug_cit']=$this->decrypt($registro1['obl_lug_cit']);
							$_SESSION['ver_con_per']=$this->decrypt($registro1['ver_con_per']);
							$_SESSION['cie_aca_sol_mor']=$this->decrypt($registro1['cie_aca_sol_mor']);
							$_SESSION['ver_tod_not']=$this->decrypt($registro1['ver_tod_not']);
							$_SESSION['ver_con_deu']=$this->decrypt($registro1['ver_con_deu']);
							$_SESSION['nom_pas_pag']=$this->decrypt($registro1['nom_pas_pag']);
							$_SESSION['not_ent_adm']=$this->decrypt($registro1['not_ent_adm']);
							$_SESSION['not_mat_nue']=$this->decrypt($registro1['not_mat_nue']);
							$_SESSION['inf_par_1']=$this->decrypt($registro1['inf_par_1']);
							$_SESSION['inf_par_2']=$this->decrypt($registro1['inf_par_2']);
							$_SESSION['inf_par_3']=$this->decrypt($registro1['inf_par_3']);
							$_SESSION['inf_par_4']=$this->decrypt($registro1['inf_par_4']);
							$_SESSION['env_inf_par']=$this->decrypt($registro1['env_inf_par']);
							$_SESSION['asi_req_aca']=$this->decrypt($registro1['asi_req_aca']);
							$_SESSION['can_rep_req_aca']=$this->decrypt($registro1['can_rep_req_aca']);
							$_SESSION['mes_paz_sal_sep_cup']=$this->decrypt($registro1['mes_paz_sal_sep_cup']);
							$_SESSION['gra_min_ins']=$this->decrypt($registro1['gra_min_ins']);
							$_SESSION['gra_max_ins']=$this->decrypt($registro1['gra_max_ins']);
							$_SESSION['act_dat_fir']=$this->decrypt($registro1['act_dat_fir']);
							$_SESSION['act_dat_res']=$this->decrypt($registro1['act_dat_res']);
							$_SESSION['fec_env_doc_vir']=$this->decrypt($registro1['fec_env_doc_vir']);
							$_SESSION['num_hor_lun_pre']=$this->decrypt($registro1['num_hor_lun_pre']);
							$_SESSION['num_hor_mar_pre']=$this->decrypt($registro1['num_hor_mar_pre']);
							$_SESSION['num_hor_mie_pre']=$this->decrypt($registro1['num_hor_mie_pre']);
							$_SESSION['num_hor_jue_pre']=$this->decrypt($registro1['num_hor_jue_pre']);
							$_SESSION['num_hor_vie_pre']=$this->decrypt($registro1['num_hor_vie_pre']);
							$_SESSION['num_hor_lun_pri']=$this->decrypt($registro1['num_hor_lun_pri']);
							$_SESSION['num_hor_mar_pri']=$this->decrypt($registro1['num_hor_mar_pri']);
							$_SESSION['num_hor_mie_pri']=$this->decrypt($registro1['num_hor_mie_pri']);
							$_SESSION['num_hor_jue_pri']=$this->decrypt($registro1['num_hor_jue_pri']);
							$_SESSION['num_hor_vie_pri']=$this->decrypt($registro1['num_hor_vie_pri']);
							$_SESSION['fec_lim_dig_inc_1']=$this->decrypt($registro1['fec_lim_dig_inc_1']);
							$_SESSION['fec_lim_dig_inc_2']=$this->decrypt($registro1['fec_lim_dig_inc_2']);
							$_SESSION['fec_lim_dig_inc_3']=$this->decrypt($registro1['fec_lim_dig_inc_3']);
							$_SESSION['fec_lim_dig_inc_4']=$this->decrypt($registro1['fec_lim_dig_inc_4']);
							$_SESSION['ver_dia_inc']=$this->decrypt($registro1['ver_dia_inc']);
							$_SESSION['imap_host']=$this->decrypt($registro1['imap_host']);
							$_SESSION['imap_port']=$this->decrypt($registro1['imap_port']);
							$_SESSION['imap_certificate']=$this->decrypt($registro1['imap_certificate']);
							$_SESSION['imap_inbox_path']=$this->decrypt($registro1['imap_inbox_path']);
							$_SESSION['mos_con']=$this->decrypt($registro1['mos_con']);
							$_SESSION['mos_gru']=$this->decrypt($registro1['mos_gru']);
							$_SESSION['eda_ins']=$this->decrypt($registro1['eda_ins']);
							$_SESSION['fec_ref_eda_ins']=$this->decrypt($registro1['fec_ref_eda_ins']);
							$_SESSION['not_eda_ins']=$this->decrypt($registro1['not_eda_ins']);
							$_SESSION['not_tar_ide_sec']=$this->decrypt($registro1['not_tar_ide_sec']);
							$_SESSION['not_cum_est']=$this->decrypt($registro1['not_cum_est']);
							$_SESSION['max_act_cal_bac']=$this->decrypt($registro1['max_act_cal_bac']);
							$_SESSION['car_rec']=$this->decrypt($registro1['car_rec']);
							$_SESSION['car_sec']=$this->decrypt($registro1['car_sec']);
							$_SESSION['eli_ano_con']=$this->decrypt($registro1['eli_ano_con']);
							$_SESSION['not_aca_mae']=$this->decrypt($registro1['not_aca_mae']);
							$_SESSION['can_cor_hor']=$this->decrypt($registro1['can_cor_hor']);
							$_SESSION['env_cor_lleg_tar']=$this->decrypt($registro1['env_cor_lleg_tar']);
							$_SESSION['can_lleg_tar']=$this->decrypt($registro1['can_lleg_tar']);
							$_SESSION['can_act_sem']=$this->decrypt($registro1['can_act_sem']);
							$_SESSION['num_cic_jor']=$this->decrypt($registro1['num_cic_jor']);
							$_SESSION['sem_pad']=$this->decrypt($registro1['sem_pad']);
							$_SESSION['gen_cue_sem']=$this->decrypt($registro1['gen_cue_sem']);
							$_SESSION['cod_con_car_sem']=$this->decrypt($registro1['cod_con_car_sem']);
							$_SESSION['cob_ind_pad_sem']=$this->decrypt($registro1['cob_ind_pad_sem']);
							$_SESSION['nom_pla']=$this->decrypt($registro1['nom_pla']);
							$_SESSION['lla1_pse']=$this->decrypt($registro1['lla1_pse']);
							$_SESSION['lla2_pse']=$this->decrypt($registro1['lla2_pse']);
							$_SESSION['lla3_pse']=$this->decrypt($registro1['lla3_pse']);
							$_SESSION['lla4_pse']=$this->decrypt($registro1['lla4_pse']);
							$_SESSION['mod_pse']=$this->decrypt($registro1['mod_pse']);
							$_SESSION['num_per']=$this->decrypt($registro1['num_per']);
							$_SESSION['adj_doc_cal']=$this->decrypt($registro1['adj_doc_cal']);
							$_SESSION['mat_res_pag']=$this->decrypt($registro1['mat_res_pag']);
							$_SESSION['mos_cup_pag']=$this->decrypt($registro1['mos_cup_pag']);
							$_SESSION['dias_sol']=$this->decrypt($registro1['dias_sol']);
							$_SESSION['hor_sol']=$this->decrypt($registro1['hor_sol']);
							$_SESSION['tip_dia_sol']=$this->decrypt($registro1['tip_dia_sol']);
							$_SESSION['tru_not']=$this->decrypt($registro1['tru_not']);
							$_SESSION['pre_apr_sol']=$this->decrypt($registro1['pre_apr_sol']);
							$_SESSION['dias_pre_ent_ins']=$this->decrypt($registro1['dias_pre_ent_ins']);
						}

						$obj_bd = new data ();
						switch ($registro['cat']) {
							case '-1':
								$_SESSION['ced_pro']='9999999';
								$_SESSION['nom_pro']='Administrador';
								$_SESSION['ape_pro']='Plataforma';
								$_SESSION['cor_pro']=$registro['ema'];
								$_SESSION['ema']=$registro['ema'];
								$_SESSION['tip']='0';
								$_SESSION['jef_dep']='0';
								$_SESSION['coo']='0';
								$_SESSION['sec']='2';
								$_SESSION['categoria']="Administrador";
								$_SESSION['cargo']="Administrador";
								$_SESSION['men_adm']='0';
								$_SESSION['rec']='0';
								break;
							case '0':
								$obj_bd->bd_consultar("Select * from m02t where (ced_pro='".$registro['ced']."')");
								if ($obj_bd->numregistros > 0){
									$registro = $obj_bd->bd_extraer();
									$_SESSION['ced_pro']=$registro['ced_pro'];
									$_SESSION['nom_pro']=$registro['nom_pro'];
									$_SESSION['ape_pro']=$registro['ape_pro'];
									$_SESSION['cor_pro']=$registro['cor_pro'];
									$_SESSION['ema']=$registro['cor_pro'];
									$_SESSION['tip']=$registro['tip'];
									$_SESSION['jef_dep']=$registro['jef_dep'];
									$_SESSION['sec']=$registro['sec'];
									$_SESSION['categoria']="maestros";
									$_SESSION['con_des_hum_adm']=$registro['con_des_hum_adm'];
									$_SESSION['con_eco_adm']=$registro['con_eco_adm'];
									$_SESSION['org_adm']=$registro['org_adm'];
									$_SESSION['coo_ser_soc']=$registro['coo_ser_soc'];

									switch ($_SESSION['tip']) {
										case '0':
											$_SESSION['cargo']="Maestro";
											break;
										case '1':
											$_SESSION['cargo']="Coordinador de Sección";
											break;
										case '2':
											$_SESSION['cargo']="Desarrollo Humano";
											$obj_bd2 = new data ();
											$obj_bd2->bd_consultar("Select * from m20t where (ced_pro='".$registro['ced']."')");
											if ($obj_bd2->numregistros > 0){
												$registro2 = $obj_bd2->bd_extraer();
												$_SESSION['cargo']=$registro2['car'];
											}
											break;
										case '3':
											$_SESSION['cargo']="Pastoral";
											break;
										case '4':
											$_SESSION['cargo']="Pastoral";
											break;
									}
									$_SESSION['coo']=$registro['coo'];if($_SESSION['coo']=="1"){$_SESSION['cargo']="Coordinador Académico";}
									$_SESSION['rec']=$registro['rec'];if($_SESSION['rec']=="1"){$_SESSION['categoria']="rector";$_SESSION['cargo']="Rector";}
								}
								break;
							case '1':
								$obj_bd->bd_consultar("Select * from m09t where (ced_pro='".$registro['ced']."')");
								if ($obj_bd->numregistros > 0){
									$registro = $obj_bd->bd_extraer();
									$_SESSION['cor_pro']=$registro['cor_pro'];
									$_SESSION['ema']=$registro['cor_pro'];
									$_SESSION['nom_pro']=$registro['nom_pro'];
									$_SESSION['ape_pro']=$registro['ape_pro']; 
									$_SESSION['nom']=$registro['nom_pro']." ".$registro['ape_pro'];
									$_SESSION['usu']=$this->decrypt($registro['nom_usu']);
									$_SESSION['est']="1";
									$_SESSION['tip']="1";
									$_SESSION['con_des_hum_adm']=$registro['con_des_hum_adm'];
									$_SESSION['con_eco_adm']=$registro['con_eco_adm'];
									$_SESSION['org_adm']=$registro['org_adm'];
									$_SESSION['coo_ser_soc']=$registro['coo_ser_soc'];
									
									switch ($registro['tip']) {
										case '0':
											$_SESSION['cargo']="Secretaría Académica";
											break;
										case '1':
											$_SESSION['cargo']="Recepción";
											break;
										case '2':
											$_SESSION['cargo']="Portería";
											break;
										case '3':
											$_SESSION['cargo']="Tesorería";
											break;
										case '4':
											$_SESSION['cargo']="Contabilidad";
											break;
										case '5':
											$_SESSION['cargo']="Enfermería";
											break;
										case '6':
											$_SESSION['cargo']="Personal Administrativo";
											break;
										case '7':
											$_SESSION['cargo']="Servicios Generales";
											break;
										case '8':
											$_SESSION['cargo']="Cartera";
											break;
										case '9':
											$_SESSION['cargo']="Director Administrativo";
											break;
										case '10':
											$_SESSION['cargo']="Jefe de Mantenimiento";
											break;
										case '11':
											$_SESSION['cargo']="Operario de Mantenimiento";
											break;
										case '12':
											$_SESSION['cargo']="Jardinería";
											break;
										case '13':
											$_SESSION['cargo']="Carpintería";
											break;
										case '14':
											$_SESSION['cargo']="Conductor";
											break;
										case '15':
											$_SESSION['cargo']="Audiovisuales";
											break;
										case '16':
											$_SESSION['cargo']="Almacenista";
											break;
										case '17':
											$_SESSION['cargo']="Coordinación de Admisiones";
											break;
										case '18':
											$_SESSION['cargo']="Trabajador Social";
											break;
										case '19':
											$_SESSION['cargo']="Auxiliar Matriculas";
											break;
										case '20':
											$_SESSION['cargo']="Coordinador SGC";
											break;
									}									
								}
								$_SESSION['categoria']="cartera";
								break;
							case '2':
								$obj_bd->bd_consultar("Select * from m09t where (ced_pro='".$registro['ced']."')");
								if ($obj_bd->numregistros > 0){
									$registro = $obj_bd->bd_extraer();
									$_SESSION['ema']=$registro['cor_pro'];
									$_SESSION['ced_pro']=$registro['ced_pro'];
									$_SESSION['nom_pro']=$registro['nom_pro'];
									$_SESSION['ape_pro']=$registro['ape_pro'];
									$_SESSION['cor_pro']=$registro['cor_pro'];
									$_SESSION['tip']=$registro['tip'];
									$_SESSION['con_des_hum_adm']=$registro['con_des_hum_adm'];
									$_SESSION['con_eco_adm']=$registro['con_eco_adm'];
									$_SESSION['org_adm']=$registro['org_adm'];
									
									switch ($registro['tip']) {
										case '0':
											$_SESSION['cargo']="Secretaría Académica";
											break;
										case '1':
											$_SESSION['cargo']="Recepción";
											break;
										case '2':
											$_SESSION['cargo']="Portería";
											break;
										case '3':
											$_SESSION['cargo']="Tesorería";
											break;
										case '4':
											$_SESSION['cargo']="Contabilidad";
											break;
										case '5':
											$_SESSION['cargo']="Enfermería";
											break;
										case '6':
											$_SESSION['cargo']="Personal Administrativo";
											break;
										case '7':
											$_SESSION['cargo']="Servicios Generales";
											break;
										case '8':
											$_SESSION['cargo']="Cartera";
											break;
										case '9':
											$_SESSION['cargo']="Director Administrativo";
											break;
										case '10':
											$_SESSION['cargo']="Jefe de Mantenimiento";
											break;
										case '11':
											$_SESSION['cargo']="Operario de Mantenimiento";
											break;
										case '12':
											$_SESSION['cargo']="Jardinería";
											break;
										case '13':
											$_SESSION['cargo']="Carpintería";
											break;
										case '14':
											$_SESSION['cargo']="Conductor";
											break;
										case '15':
											$_SESSION['cargo']="Audiovisuales";
											break;
										case '16':
											$_SESSION['cargo']="Almacenista";
											break;
										case '17':
											$_SESSION['cargo']="Coordinación de Admisiones";
											break;
										case '18':
											$_SESSION['cargo']="Trabajador Social";
											break;
										case '19':
											$_SESSION['cargo']="Auxiliar Matriculas";
											break;
										case '20':
											$_SESSION['cargo']="Coordinador SGC";
											break;
									}
									$_SESSION['categoria']="empleados";
								}
								break;
							case '3':
								$_SESSION['tip']='3';
								$_SESSION['categoria']="familia";

								if($registro['ced']!=""){
									$obj_bd->bd_consultar ("Select * from m10t where num_doc='".$registro['ced']."'");
									if ($obj_bd->numregistros > 0)
									{
										$registro = $obj_bd->bd_extraer();
										$_SESSION['ema']=$registro['cor_est'];
										$_SESSION['categoria']="estudiante";
									}else{
										$obj_bd->bd_consultar ("Select * from m12t where ced='".$registro['ced']."'");
										if ($obj_bd->numregistros > 0)
										{
											$registro = $obj_bd->bd_extraer();
											$_SESSION['ema']=$registro['cor'];
											$_SESSION['nom']=$registro['nom'];
											if($registro['nom2']!=""){$_SESSION['nom'].=" ".$registro['nom2'];}
											if($registro['ape1']!=""){$_SESSION['ape']=" ".$registro['ape1'];}
											if($registro['ape2']!=""){$_SESSION['ape'].=" ".$registro['ape2'];}
											$_SESSION['tip_doc']=$registro['tip_doc'];
											$_SESSION['cel']=$registro['cel'];
										}else{
											$obj_bd->bd_consultar ("Select * from m13t where ced='".$registro['ced']."'");
											if ($obj_bd->numregistros > 0)
											{
												$registro = $obj_bd->bd_extraer();
												$_SESSION['ema']=$registro['cor'];
												$_SESSION['nom']=$registro['nom'];
												if($registro['nom2']!=""){$_SESSION['nom'].=" ".$registro['nom2'];}
												if($registro['ape1']!=""){$_SESSION['ape']=" ".$registro['ape1'];}
												if($registro['ape2']!=""){$_SESSION['ape'].=" ".$registro['ape2'];}
												$_SESSION['tip_doc']=$registro['tip_doc'];
												$_SESSION['cel']=$registro['cel'];
											}else{
												$obj_bd->bd_consultar ("Select * from m11t where ced='".$registro['ced']."'");
												if ($obj_bd->numregistros > 0)
												{
													$registro = $obj_bd->bd_extraer();
													$_SESSION['ema']=$registro['cor'];
													$_SESSION['nom']=$registro['nom1'];
													if($registro['nom2']!=""){$_SESSION['nom'].=" ".$registro['nom2'];}
													if($registro['ape1']!=""){$_SESSION['ape']=" ".$registro['ape1'];}
													if($registro['ape2']!=""){$_SESSION['ape'].=" ".$registro['ape2'];}
													$_SESSION['tip_doc']=$registro['tip_doc'];
													$_SESSION['cel']=$registro['cel'];
												}else{
													$obj_bd->bd_consultar ("Select * from m11t where ced_con_adi='".$registro['ced']."'");
													if ($obj_bd->numregistros > 0)
													{
														$registro = $obj_bd->bd_extraer();
														$_SESSION['ema']=$registro['cor_con_adi'];
														$_SESSION['nom']=$registro['con_adi'];
														$_SESSION['ape']=$registro['con_adi'];
														$_SESSION['tip_doc']=$registro['tip_doc'];
														$_SESSION['cel']=$registro['tel_con_adi'];
													}else{
														if($ano_lec!=$_SESSION['ano_mat']){
															$obj_bd = new data();
															$obj_bd->bd_base($obj_bd->bdatos_pacad.($_SESSION['ano_mat']));

															$obj_bd->bd_consultar ("Select * from m10t where num_doc='".$registro['ced']."'");
															if ($obj_bd->numregistros > 0)
															{
																$registro = $obj_bd->bd_extraer();
																$_SESSION['ema']=$registro['cor_est'];
																$_SESSION['categoria']="estudiante";
															}else{
																
																$obj_bd->bd_consultar ("Select * from m12t where ced='".$registro['ced']."'");
																if ($obj_bd->numregistros > 0)
																{
																	$registro = $obj_bd->bd_extraer();
																	$_SESSION['ema']=$registro['cor'];
																	$_SESSION['nom']=$registro['nom'];
																	if($registro['nom2']!=""){$_SESSION['nom'].=" ".$registro['nom2'];}
																	if($registro['ape1']!=""){$_SESSION['ape']=" ".$registro['ape1'];}
																	if($registro['ape2']!=""){$_SESSION['ape'].=" ".$registro['ape2'];}
																	$_SESSION['tip_doc']=$registro['tip_doc'];
																	$_SESSION['cel']=$registro['cel'];
																}else{
																	$obj_bd->bd_consultar ("Select * from m13t where ced='".$registro['ced']."'");
																	if ($obj_bd->numregistros > 0)
																	{
																		$registro = $obj_bd->bd_extraer();
																		$_SESSION['ema']=$registro['cor'];
																		$_SESSION['nom']=$registro['nom'];
																		if($registro['nom2']!=""){$_SESSION['nom'].=" ".$registro['nom2'];}
																		if($registro['ape1']!=""){$_SESSION['ape']=" ".$registro['ape1'];}
																		if($registro['ape2']!=""){$_SESSION['ape'].=" ".$registro['ape2'];}
																		$_SESSION['tip_doc']=$registro['tip_doc'];
																		$_SESSION['cel']=$registro['cel'];
																	}else{
																		$obj_bd->bd_consultar ("Select * from m11t where ced='".$registro['ced']."'");
																		if ($obj_bd->numregistros > 0)
																		{
																			$registro = $obj_bd->bd_extraer();
																			$_SESSION['ema']=$registro['cor'];
																			$_SESSION['nom']=$registro['nom1'];
																			if($registro['nom2']!=""){$_SESSION['nom'].=" ".$registro['nom2'];}
																			if($registro['ape1']!=""){$_SESSION['ape']=" ".$registro['ape1'];}
																			if($registro['ape2']!=""){$_SESSION['ape'].=" ".$registro['ape2'];}
																			$_SESSION['tip_doc']=$registro['tip_doc'];
																			$_SESSION['cel']=$registro['cel'];
																		}else{
																			$obj_bd->bd_consultar ("Select * from m11t where ced_con_adi='".$registro['ced']."'");
																			if ($obj_bd->numregistros > 0)
																			{
																				$registro = $obj_bd->bd_extraer();
																				$_SESSION['ema']=$registro['cor_con_adi'];
																				$_SESSION['nom']=$registro['con_adi'];
																				$_SESSION['ape']=$registro['con_adi'];
																				$_SESSION['tip_doc']=$registro['tip_doc'];
																				$_SESSION['cel']=$registro['tel_con_adi'];
																			}
																		}
																	}
																}
															}
														}
													}
												}
											}
										}
									}
									
								}else{
									$_SESSION['ema']=$registro['ema'];
								}
								break;
						}
						$this->usuario_valido=0;
					}else{
						session_unset();
						session_destroy();
						$this->usuario_valido=1;
					}
				}else{
					session_unset();
					session_destroy();
					$this->usuario_valido=2;
				}
			}else{
				session_unset();
				session_destroy();
				$this->usuario_valido=3;
			}
		}else{  
			session_unset();
			session_destroy();
			$this->usuario_valido=4;
		}
	}

	function esNumero ($campo){
		$rta = false;
		if (is_numeric($campo)){  
			$rta = true; 
		}
		return ($rta);
	}

	public function cambiar_a_letras($num)
	{
		for($i=1;$i<=12;$i++)
		{
			$D[$i] = (-1);
		}
		$c = strval($num);
		$J = 1;
		While ($c != "")
		{
			$D[$J] = substr($c, -1);
			$c=substr($c,0,strlen($c)-1);
			$J +=1;
		}
		$letras = "";
		Switch ($D[1])
		{
			case 1:
				if($D[2] != 1)
				{
					if($D[2] != -1){
						$letras = "UN " . $letras;
					}else{
						$letras = "UNO " . $letras;
					}
				}
				break;
			case 2:
				if( $D[2] != 1) 
				{
						$letras = "DOS " . $letras;
				}
				break;
			case 3:
				if( $D[2] != 1) {
						$letras = "TRES " . $letras;
				}
				break;
			case 4:
				if( $D[2] != 1) {
						$letras = "CUATRO " . $letras;
				}
				break;
			case 5:
				if( $D[2] != 1) {
						$letras = "CINCO " . $letras;
				}
				break;
			case 6:
				$letras = "SEIS" . $letras;
				break;
			case 7:
				$letras = "SIETE" . $letras;
				break;
			case 8:
				$letras = "OCHO" . $letras;
				break;
			case 9:
				$letras = "NUEVE" . $letras;
				break;
		}
		Switch ($D[2])
		{
			case 1:
				Switch ($D[1])
				{
						case 0:
							$letras = "DIEZ" . $letras;
							break;
						case 1:
							$letras = "ONCE" . $letras;
							break;
						case 2:
							$letras = "DOCE" . $letras;
							break;
						case 3:
							$letras = "TRECE" . $letras;
							break;
						case 4:
							$letras = "CATORCE" . $letras;
							break;
						case 5:
							$letras = "QUINCE" . $letras;
							break;
					default:
						$letras = "DIECI" . $letras;
						
				}
				break;  
			case 2:
				if( $D[1] == 0 ){
						$letras = "VEINTE " . $letras;
					}
				else
				{
					$letras = "VEINTI" . $letras;
				}
				break;
			case 3:
				if( $D[1] == 0 ){
						$letras = "TREINTA " . $letras;
					}
				else
				{
					$letras = "TREINTA Y " . $letras;
				}
				break;
			case 4:
				if( $D[1] == 0 ){
						$letras = "CUARENTA " . $letras;
					}
				else
				{
					$letras = "CUARENTA Y " . $letras;
				}
				break;
			case 5:
				if( $D[1] == 0 ){
						$letras = "CINCUENTA " . $letras;
					}
				else
				{
					$letras = "CINCUENTA Y " . $letras;
				}
				break;
			case 6:
				if( $D[1] == 0 ){
						$letras = "SESENTA " . $letras;
					}
				else
				{
					$letras = "SESENTA Y " . $letras;
				}
				break;
			case 7:
				if( $D[1] == 0 ){
						$letras = "SETENTA " . $letras;
					}
				else
				{
					$letras = "SETENTA Y " . $letras;
				}
				break;
			case 8:
				if( $D[1] == 0 ){
						$letras = "OCHENTA " . $letras;
					}
				else
				{
					$letras = "OCHENTA Y " . $letras;
				}
				break;
			case 9:
				if( $D[1] == 0) {
						$letras = "NOVENTA " . $letras;
					}
				else
				{
					$letras = "NOVENTA Y " . $letras;
				}
		}
		Switch ($D[3])
		{
			case 1:
				if( $D[2] == 0) {
						if( $D[1] == 0) {
								$letras = "CIEN " . $letras;
							}
				else
				{
								$letras = "CIENTO " . $letras;
						}
					}
				else
				{
						$letras = "CIENTO " . $letras;
				}
				break;
			case 2:
				$letras = "DOSCIENTOS " . $letras;
				break;
			case 3:
				$letras = "TRESCIENTOS " . $letras;
				break;
			case 4:
				$letras = "CUATROCIENTOS " . $letras;
				break;
			case 5:
				$letras = "QUINIENTOS " . $letras;
				break;
			case 6:
				$letras = "SEISCIENTOS " . $letras;
				break;
			case 7:
				$letras = "SETECIENTOS " . $letras;
				break;
			case 8:
				$letras = "OCHOCIENTOS " . $letras;
				break;
			case 9:
				$letras = "NOVECIENTOS " . $letras;
		}
		//MILES
		Switch ($D[4])
		{
			case 1:
				if((($D[5] == 0) && ($D[6] == 0))||($D[5] == -1)){
					if( $D[3] == 0 ){
						$letras = "MIL " . $letras;
					}else{
						$letras = "UN MIL " . $letras;
					}
				}
				else
				{
					if($D[5] != 1) { $letras = "UN MIL " . $letras; }
				}
				break;
			case 2:
				if($D[5] != 1) { $letras = "DOS MIL " . $letras;}
				break;
			case 3: 
				if( $D[5] != 1 ){ $letras = "TRES MIL " . $letras;}
				break;
			case 4:
				if( $D[5] != 1) { $letras = "CUATRO MIL " . $letras;}
				break;
			case 5:
				if( $D[5] != 1) { $letras = "CINCO MIL " . $letras;}
				break;
			case 6:
				$letras = "SEIS MIL " . $letras;
				break;
			case 7:
				$letras = "SIETE MIL " . $letras;
				break;
			case 8:
				$letras = "OCHO MIL " . $letras;
				break;
			case 9:
				$letras = "NUEVE MIL " . $letras;
		}
		Switch ($D[5])
		{
			case 1:
				Switch ($D[4])
				{
						case 0:
							$letras = "DIEZ MIL " . $letras;
							break;
						case 1:
							$letras = "ONCE MIL " . $letras;
							break;
						case 2:
							$letras = "DOCE MIL " . $letras;
							break;
						case 3:
							$letras = "TRECE MIL " . $letras;
							break;
						case 4:
							$letras = "CATORCE MIL " . $letras;
							break;
						case 5:
							$letras = "QUINCE MIL " . $letras;
							break;
					default:
							$letras = "DIECI" . $letras;
				}
				break; 
			case 2:
				if( $D[4] == 0 )
				{
						$letras = "VEINTE MIL " . $letras;
				}
				else
				{
						$letras = "VEINTI" . $letras;
				}
				break;
			case 3:
				if( $D[4] == 0 ){
						$letras = "TREINTA MIL " . $letras;
					}
				else
				{
						$letras = "TREINTA Y " . $letras;
				}
				break;
			case 4:
				if( $D[4] == 0 ){
						$letras = "CUARENTA MIL " . $letras;
					}
				else
				{
						$letras = "CUARENTA Y " . $letras;
				}
				break;
			case 5:
				if( $D[4] == 0 ){
						$letras = "CINCUENTA MIL " . $letras;
					}
				else
				{
						$letras = "CINCUENTA Y " . $letras;
				}
				break;
			case 6:
				if( $D[4] == 0 ){
						$letras = "SESENTA MIL " . $letras;
					}
				else
				{
						$letras = "SESENTA Y " . $letras;
				}
				break;
			case 7:
				if( $D[4] == 0 ){
						$letras = "SETENTA MIL " . $letras;
					}
				else
				{
						$letras = "SETENTA Y " . $letras;
				}
				break;
			case 8:
				if( $D[4] == 0 ){
						$letras = "OCHENTA MIL " . $letras;
					}
				else
				{
						$letras = "OCHENTA Y " . $letras;
				}
				break;
			case 9:
				if( $D[4] == 0 ){
						$letras = "NOVENTA MIL " . $letras;
					}
				else
				{
						$letras = "NOVENTA Y " . $letras;
				}
		}
		Switch ($D[6])
		{
			case 1:
				if( $D[5] == 0) {
						if( $D[4] == 0) {
								$letras = "CIEN MIL " . $letras;
							}
													
						else
						{
								$letras = "CIENTO " . $letras;
						}
					}
				else
				{
						$letras = "CIENTO " . $letras;
				}
				break;
			case 2:
				if( $D[5] == 0 ){
						if( $D[4] == 0) {
								$letras = "DOSCIENTOS MIL " . $letras;
							}
				else
				{
								$letras = "DOSCIENTOS " . $letras;
						}
					}
				else
				{
						$letras = "DOSCIENTOS " . $letras;
				}
				break;
			case 3:
				if( $D[5] == 0) {
						if( $D[4] == 0) {
								$letras = "TRESCIENTOS MIL " . $letras;
							}
				else
				{
								$letras = "TRESCIENTOS " . $letras;
						}
					}
				else
				{
						$letras = "TRESCIENTOS " . $letras;
				}
				break;
			case 4:
				if( $D[5] == 0 ){
						if( $D[4] == 0) {
								$letras = "CUATROCIENTOS MIL " . $letras;
							}
				else
				{
								$letras = "CUATROCIENTOS " . $letras;
						}
					}
				else
				{
						$letras = "CUATROCIENTOS " . $letras;
				}
				break;
			case 5:
				if( $D[5] == 0 ){
						if( $D[4] == 0) {
								$letras = "QUINIENTOS MIL " . $letras;
							}
				else
				{
								$letras = "QUINIENTOS " . $letras;
						}
					}
				else
				{
						$letras = "QUINIENTOS " . $letras;
				}
				break;
			case 6:
				if( $D[5] == 0 ){
						if( $D[4] == 0) {
								$letras = "SEISCIENTOS MIL " . $letras;
							}
				else
				{
								$letras = "SEISCIENTOS " . $letras;
						}
					}
				else
				{
						$letras = "SEISCIENTOS " . $letras;
				}
				break;
			case 7:
				if( $D[5] == 0 ){
						if( $D[4] == 0) {
								$letras = "SETECIENTOS MIL " . $letras;
							}
				else
				{
								$letras = "SETECIENTOS " . $letras;
						}
					}
				else
				{
						$letras = "SETECIENTOS " . $letras;
				}
				break;
			case 8:
				if( $D[5] == 0 ){
						if( $D[4] == 0) {
								$letras = "OCHOCIENTOS MIL " . $letras;
							}
				else
				{
								$letras = "OCHOCIENTOS " . $letras;
						}
					}
				else
				{
						$letras = "OCHOCIENTOS " . $letras;
				}
				break;
			case 9:
				if( $D[5] == 0) {
						if( $D[4] == 0) {
								$letras = "NOVECIENTOS MIL " . $letras;
							}
				else
				{
								$letras = "NOVECIENTOS " . $letras;
						}

					}
				else
				{
						$letras = "NOVECIENTOS " . $letras;
				}
		}
		//MILLONES
		Switch ($D[7])
		{
			case 1:
				if((($D[8] == 0) && ($D[9] == 0))||($D[11] = -1)) {
						if( $D[8] = -1) {
								$letras = "UN MILLON " . $letras;
							}
				else
				{
								$letras = "UN MILLONES " . $letras;
						}
					}
				else
				{
						$letras = "UN MILLONES " . $letras;
				}
				break;
			case 2:
				if( $D[8] != 1 ){ $letras = "DOS MILLONES " . $letras;}
				break;
			case 3:
				if( $D[8] != 1 ){ $letras = "TRES MILLONES " . $letras;}
				break;
			case 4:
				if( $D[8] != 1 ){ $letras = "CUATRO MILLONES " . $letras;}
				break;
			case 5:
				if( $D[8] != 1 ){ $letras = "CINCO MILLONES " . $letras;}
				break;
			case 6:
				$letras = "SEIS MILLONES " . $letras;
				break;
			case 7:
				$letras = "SIETE MILLONES " . $letras;
				break;
			case 8:
				$letras = "OCHO MILLONES " . $letras;
				break;
			case 9:
				$letras = "NUEVE MILLONES " . $letras;
		}
		Switch ($D[8])
		{
			case 1:
				Switch ($D[7])
				{
						case 0:
							$letras = "DIEZ MILLONES " . $letras;
				break;
			case 1:
							$letras = "ONCE " . $letras;
				break;
			case 2:
							$letras = "DOCE MILLONES " . $letras;
				break;
			case 3:
							$letras = "TRECE MILLONES " . $letras;
				break;
			case 4:
							$letras = "CATORCE MILLONES " . $letras;
				break;
			case 5:
							$letras = "QUINCE MILLONES " . $letras;
				break;
			default:
						$letras = "DIECI" . $letras;
						
				}
			break; 
			case 2:
				if( $D[7] == 0) {
						$letras = "VEINTE MILLONES " . $letras;
					}
				else
				{
						$letras = "VEINTI" . $letras;
				}
				break;
			case 3:
				if( $D[7] == 0) {
						$letras = "TREINTA MILLONES " . $letras;
					}
				else
				{
						$letras = "TREINTA Y " . $letras;
				}
				break;
			case 4:
				if( $D[7] == 0 ){
						$letras = "CUARENTA MILLONES " . $letras;
					}
				else
				{
						$letras = "CUARENTA Y " . $letras;
				}
				break;
			case 5:
				if( $D[7] == 0) {
						$letras = "CINCUENTA MILLONES " . $letras;
					}
				else
				{
						$letras = "CINCUENTA Y " . $letras;
				}
				break;
			case 6:
				if( $D[7] == 0) {
						$letras = "SESENTA MILLONES " . $letras;
					}
				else
				{
						$letras = "SESENTA Y " . $letras;
				}
				break;
			case 7:
				if( $D[7] == 0) {
						$letras = "SETENTA MILLONES " . $letras;
					}
				else
				{
						$letras = "SETENTA Y " . $letras;
				}
				break;
			case 8:
				if( $D[7] == 0 ){
						$letras = "OCHENTA MILLONES " . $letras;
					}
				else
				{
						$letras = "OCHENTA Y " . $letras;
				}
				break;
			case 9:
				if( $D[7] == 0) {
						$letras = "NOVENTA MILLONES " . $letras;
					}
				else
				{
						$letras = "NOVENTA Y " . $letras;
				}
		}
		Switch ($D[9])
		{
			case 1:
				if( $D[8] == 0) {
						if( $D[7] == 0) {
								$letras = "CIEN MILLONES " . $letras;
							}
				else
				{
								$letras = "CIENTO " . $letras;
						}
					}
				else
				{
						$letras = "CIENTO " . $letras;
				}
				break;
			case 2:
				if( $D[8] == 0) {
						if( $D[7] == 0) {
								$letras = "DOSCIENTOS MILLONES " . $letras;
							}
				else
				{
								$letras = "DOSCIENTOS " . $letras;
						}
					}
				else
				{
						$letras = "DOSCIENTOS " . $letras;
				}
				break;
			case 3:
				if( $D[8] == 0) {
						if( $D[7] == 0 ){
								$letras = "TRESCIENTOS MILLONES " . $letras;
							}
				else
				{
								$letras = "TRESCIENTOS " . $letras;
						}
					}
				else
				{
						$letras = "TRESCIENTOS " . $letras;
				}
				break;
			case 4:
				if( $D[8] == 0) {
						if( $D[7] == 0) {
								$letras = "CUATROCIENTOS MILLONES " . $letras;
							}
				else
				{
								$letras = "CUATROCIENTOS " . $letras;
						}
					}
				else
				{
						$letras = "CUATROCIENTOS " . $letras;
				}
				break;
			case 5:
				if( $D[8] == 0) {
						if( $D[7] == 0 ){
								$letras = "QUINIENTOS MILLONES " . $letras;
							}
				else
				{
								$letras = "QUINIENTOS " . $letras;
						}
					}
				else
				{
						$letras = "QUINIENTOS " . $letras;
				}
				break;
			case 6:
				if( $D[8] == 0) {
						if( $D[7] == 0) {
								$letras = "SEISCIENTOS MILLONES " . $letras;
							}
				else
				{
								$letras = "SEISCIENTOS " . $letras;
						}
					}
				else
				{
						$letras = "SEISCIENTOS " . $letras;
				}
				break;
			case 7:
				if( $D[8] == 0 ){
						if( $D[7] == 0 ){
								$letras = "SETECIENTOS MILLONES " . $letras;
							}
				else
				{
								$letras = "SETECIENTOS " . $letras;
						}
					}
				else
				{
						$letras = "SETECIENTOS " . $letras;
				}
				break;
			case 8:
				if( $D[8] == 0) {
						if( $D[7] == 0 ){
								$letras = "OCHOCIENTOS MILLONES " . $letras;
							}
				else
				{
								$letras = "OCHOCIENTOS " . $letras;
						}
					}
				else
				{
						$letras = "OCHOCIENTOS " . $letras;
				}
				break;
			case 9:
				if( $D[8] == 0) {
						if( $D[7] == 0) {
								$letras = "NOVECIENTOS MILLONES " . $letras;
							}
				else
				{
								$letras = "NOVECIENTOS " . $letras;
						}
					}
				else
				{
						$letras = "NOVECIENTOS " . $letras;
				}
		}
		//MILES DE MILLONES
		Switch ($D[10])
		{
			case 1:

				if((($D[11] == 0) && ($D[12] == 0))||($D[11] == -1))
				{
					if( $D[9] == 0) {
						if( $D[8] == 0) {
							if( $D[7] == 0 ){
								$letras = "MIL MILLONES " . $letras;
							}
							else
							{
									$letras = "MIL " . $letras;
							}
						}else{
								$letras = "MIL " . $letras;
						}
					}
					else
					{
							$letras = "UN MIL " . $letras;
					}
				}
				else
				{
						$letras = "UN MIL " . $letras;
				}
				break;
			case 2:
				if( $D[11] != 1) {
					if(($D[9] == 0) && ($D[8] == 0) && ($D[7] == 0)){
							$letras = "DOS MIL MILLONES " . $letras;
						}
					else
					{
							$letras = "DOS MIL " . $letras;
					}
				}else{
						$letras = "DOS MIL " . $letras;
				}
				break;
			case 3:
				if( $D[11] != 1) {
					if( ($D[9] == 0) && ($D[8] == 0) && ($D[7] == 0)) {
							$letras = "TRES MIL MILLONES " . $letras;
						}
					else
					{
							$letras = "TRES MIL " . $letras;
					}
				}
				else
				{
						$letras = "TRES MIL " . $letras;
				}
				break;
			case 4:
				if( $D[11] != 1) {
					if( ($D[9] == 0) && ($D[8] == 0) && ($D[7] == 0)) {
							$letras = "CUATRO MIL MILLONES " . $letras;
						}
					else
					{
							$letras = "CUATRO MIL " . $letras;
					}
				}
				else
				{
						$letras = "CUATRO MIL " . $letras;
				}
				break;
			case 5:
				if( $D[11] != 1 ){
					if( ($D[9] == 0) && ($D[8] == 0) && ($D[7] == 0)) {
							$letras = "CINCO MIL MILLONES " . $letras;
						}
					else
					{
							$letras = "CINCO MIL " . $letras;
					}
				}
				else
				{
						$letras = "CINCO MIL " . $letras;
				}
				break;
			case 6:
				$letras = "SEIS MIL " . $letras;
				break;
			case 7:
				$letras = "SIETE MIL " . $letras;
				break;
			case 8:
				$letras = "OCHO MIL " . $letras;
				break;
			case 9:
				$letras = "NUEVE MIL " . $letras;
		}
		Switch ($D[11])
		{
			case 1:
				Switch ($D[10])
				{
						case 0:
							$letras = "DIEZ MIL " . $letras;
							break;
						case 1:
							$letras = "ONCE " . $letras;
							break;
						case 2:
							$letras = "DOCE MIL " . $letras;
							break;
						case 3:
							$letras = "TRECE MIL " . $letras;
							break;
						case 4:
							$letras = "CATORCE MIL " . $letras;
							break;
						case 5:
							$letras = "QUINCE MIL " . $letras;
							break;
					default:
						$letras = "DIECI" . $letras;
						
				}
				break;  
			case 2:
				if( $D[10] == 0) {
						$letras = "VEINTE MIL " . $letras;
					}
				else
				{
						$letras = "VEINTI" . $letras;
				}
				break;
			case 3:
				if( $D[10] == 0) {
						$letras = "TREINTA MIL " . $letras;
					}
				else
				{
						$letras = "TREINTA Y " . $letras;
				}
				break;
			case 4:
				if( $D[10] == 0) {
						$letras = "CUARENTA MIL " . $letras;
					}
				else
				{
						$letras = "CUARENTA Y " . $letras;
				}
				break;
			case 5:
				if( $D[10] == 0) {
						$letras = "CINCUENTA MIL " . $letras;
					}
				else
				{
						$letras = "CINCUENTA Y " . $letras;
				}
				break;
			case 6:
				if( $D[10] == 0) {
						$letras = "SESENTA MIL " . $letras;
					}
				else
				{
						$letras = "SESENTA Y " . $letras;
				}
				break;
			case 7:
				if( $D[10] == 0 ){
						$letras = "SETENTA MIL " . $letras;
					}
				else
				{
						$letras = "SETENTA Y " . $letras;
				}
				break;
			case 8:
				if( $D[10] == 0) {
						$letras = "OCHENTA MIL " . $letras;
					}
				else
				{
						$letras = "OCHENTA Y " . $letras;
				}
				break;
			case 9:
				if( $D[10] == 0 ){
						$letras = "NOVENTA MIL " . $letras;
					}
				else
				{
						$letras = "NOVENTA Y " . $letras;
				}
		}
		Switch ($D[12])
		{
			case 1:
				if( $D[11] == 0 ){
						if( $D[10] == 0) {
								$letras = "CIEN MIL " . $letras;
							}
						else
						{
								$letras = "CIENTO " . $letras;
						}
					}
				else
				{
						$letras = "CIENTO " . $letras;
				}
				break;
			case 2:
				if( $D[11] == 0) {
						if( $D[10] == 0) {
								$letras = "DOSCIENTOS MIL " . $letras;
							}
						else
						{
								$letras = "DOSCIENTOS " . $letras;
						}
					}
				else
				{
						$letras = "DOSCIENTOS " . $letras;
				}
				break;
			case 3:
				if( $D[11] == 0) {
						if( $D[10] == 0) {
								$letras = "TRESCIENTOS MIL " . $letras;
							}
						else
						{
								$letras = "TRESCIENTOS " . $letras;
						}
					}
				else
				{
						$letras = "TRESCIENTOS " . $letras;
				}
				break;
			case 4:
				if( $D[11] == 0) {
						if( $D[10] == 0) {
								$letras = "CUATROCIENTOS MIL " . $letras;
							}
						else
						{
								$letras = "CUATROCIENTOS " . $letras;
						}
					}
				else
				{
						$letras = "CUATROCIENTOS " . $letras;
				}
				break;
			case 5:
				if( $D[11] == 0) {
						if( $D[10] == 0) {
								$letras = "QUINIENTOS MIL " . $letras;
							}
						else
						{
								$letras = "QUINIENTOS " . $letras;
						}
					}
				else
				{
						$letras = "QUINIENTOS " . $letras;
				}
				break;
			case 6:
				if( $D[11] == 0) {
						if( $D[10] == 0) {
								$letras = "SEISCIENTOS MIL " . $letras;
							}
						else
						{
								$letras = "SEISCIENTOS " . $letras;
						}
					}
				else
				{
						$letras = "SEISCIENTOS " . $letras;
				}
				break;
			case 7:
				if( $D[11] == 0 ){
						if( $D[10] == 0) {
								$letras = "SETECIENTOS MIL " . $letras;
							}
						else
						{
								$letras = "SETECIENTOS " . $letras;
						}
					}
				else
				{
						$letras = "SETECIENTOS " . $letras;
				}
				break;
			case 8:
				if( $D[11] == 0) {
						if( $D[10] == 0) {
								$letras = "OCHOCIENTOS MIL " . $letras;
							}
						else
						{
								$letras = "OCHOCIENTOS " . $letras;
						}
					}
				else
				{
						$letras = "OCHOCIENTOS " . $letras;
				}
				break;
			case 9:
				if( $D[11] == 0) 
				{
						if( $D[10] == 0) 
						{
								$letras = "NOVECIENTOS MIL " . $letras;
						}
						else
						{
								$letras = "NOVECIENTOS " . $letras;
						}
				}
				else
				{
					$letras = "NOVECIENTOS " . $letras;
				}
		}
		$letras = $letras . " PESOS ";
		$letras = $letras . " M/CTE";
		return $letras;
	}
	
	function mes_texto($mes)
	{
		$mes=intval($mes);
		switch($mes)
		{
			case 1:
				$m_tex="enero";
				break;
			case 2:
				$m_tex="febrero";
				break;
			case 3:
				$m_tex="marzo";
				break;
			case 4:
				$m_tex="abril";
				break;
			case 5:
				$m_tex="mayo";
				break;
			case 6:
				$m_tex="junio";
				break;
			case 7:
				$m_tex="julio";
				break;
			case 8:
				$m_tex="agosto";
				break;
			case 9:
				$m_tex="septiembre";
				break;
			case 10:
				$m_tex="octubre";
				break;
			case 11:
				$m_tex="noviembre";
				break;
			case 12:
				$m_tex="diciembre";
				break;
		}
		return $m_tex;	
	}

	function mes_texto_ingles($mes)
	{
		$mes=intval($mes);
		switch($mes)
		{
			case 1:
				$m_tex="January";
				break;
			case 2:
				$m_tex="February";
				break;
			case 3:
				$m_tex="March";
				break;
			case 4:
				$m_tex="April";
				break;
			case 5:
				$m_tex="May";
				break;
			case 6:
				$m_tex="June";
				break;
			case 7:
				$m_tex="July";
				break;
			case 8:
				$m_tex="August";
				break;
			case 9:
				$m_tex="September";
				break;
			case 10:
				$m_tex="October";
				break;
			case 11:
				$m_tex="November";
				break;
			case 12:
				$m_tex="December";
				break;
		}
		return $m_tex;	
	}

	function dia_texto($fecha)
	{
		$f = strtotime($fecha);	
		$d=date('d', $f);
		$m=date('m', $f);
		$y=date('Y', $f);

		$d_w=date('w', mktime (0, 0, 0, $m, $d, $y));
		
		switch($d_w)
		{
			case 0:
				$this->d_tex="domingo";
				break;
			case 1:
				$this->d_tex="lunes";
				break;
			case 2:
				$this->d_tex="martes";
				break;
			case 3:
				$this->d_tex="miércoles";
				break;
			case 4:
				$this->d_tex="jueves";
				break;
			case 5:
				$this->d_tex="viernes";
				break;
			case 6:
				$this->d_tex="sábado";
				break;
		}

	}

	function quitar_tildes($cadena){
		$no_permitidas= array ("á","é","í","ó","ú","Á","É","Í","Ó","Ú","ñ","Ñ","À","Ã","Ì","Ò","Ù","Ã™","Ã ","Ã¨","Ã¬","Ã²","Ã¹","ç","Ç","Ã¢","ê","Ã®","Ã´","Ã»","Ã‚","ÃŠ","ÃŽ","Ã”","Ã›","ü","Ã¶","Ã–","Ã¯","Ã¤","«","Ò","Ã","Ã„","Ã‹");
		$permitidas= array ("a","e","i","o","u","A","E","I","O","U","n","N","A","E","I","O","U","a","e","i","o","u","c","C","a","e","i","o","u","A","E","I","O","U","u","o","O","i","a","e","U","I","A","E");
		$texto = str_replace($no_permitidas, $permitidas ,$cadena);
		return $texto;
	}

	function redondear_anterior ($numero, $decimales = 1){ 
	   $factor = pow(10, $decimales); 
	   if($_SESSION['tru_not']==''){
			return (round($numero*$factor)/$factor); 
		}else{
			return floor($numero * $factor) / $factor;
		}
	}

	function redondear ($numero, $decimales = 1){ 
	   $factor = pow(10, $decimales); 
	   if($_SESSION['tru_not']==''){
			return (round($numero*$factor)/$factor); 
		}else{
			$factor = bcpow('10', (string)$decimales, 0);
		    // Multiplica con precisión
		    $tmp = bcmul((string)$numero, $factor, $decimales + 2);
		    // Truncar (sin redondear)
		    if (bccomp($tmp, '0', $decimales + 2) >= 0) {
		        $tmp = bcdiv($tmp, '1', 0); // floor positivo
		    } else {
		        $tmp = bcadd($tmp, '0', 0); // ceil negativo
		    }
		    // Volver a dividir
		    return bcdiv($tmp, $factor, $decimales);
		}
	}

	function ultimo_dia($mes,$ano)
	{
		switch($mes)
		{
			case "1":
				return 31;	
				break;
			case "3":
				return 31;	
				break;
			case "5":
				return 31;	
				break;
			case "7":
				return 31;	
				break;
			case "8":
				return 31;	
				break;
			case "2":
				if($this->es_biciesto($ano))
				{
					return 29;
				}
				else
				{
					return 28;	
				}
				break;
			case "4":
				return 30;
				break;	
			case "6":
				return 30;
				break;	
			case "9":
				return 30;
				break;
			case '01':
				return 31;	
				break;
			case '03':
				return 31;	
				break;
			case '05':
				return 31;	
				break;
			case '07':
				return 31;	
				break;
			case '08':
				return 31;	
				break;
			case '10':
				return 31;	
				break;
			case '12':
				return 31;	
				break;
			case '02':
				if($this->es_biciesto($ano))
				{
					return 29;
				}
				else
				{
					return 28;	
				}
				break;
			case '04':
				return 30;
				break;	
			case '06':
				return 30;
				break;	
			case '09':
				return 30;
				break;	
			case '11':
				return 30;
				break;	
					
		}
	}
	function es_biciesto($ano)
	{
		if(($ano % 4)==0)
		{
			if(($ano % 100)==0)
			{
				if(($ano % 400)==0)
				{
					return true;
				}
				else
				{
					return false;	
				}
			}
			else
			{
				return true;
			}
		}
		else
		{
			return false;	
		}
	}

	function tiempo_transcurrido($fechaIni,$fechaFin,$mostrar='AMD') 
	{
		$fechaInicial = date('Y-m-d',strtotime($fechaIni));
		$annoInicial = date("Y",strtotime($fechaInicial));
		$mesInicial = date("m",strtotime($fechaInicial));
		$diaInicial = date("d",strtotime($fechaInicial));
		

		$fechaFinal = date('Y-m-d',strtotime($fechaFin));
		$annoFinal = date("Y",strtotime($fechaFinal));
		$mesFinal = date("m",strtotime($fechaFinal));
		$diaFinal = date("d",strtotime($fechaFinal));
		
		$anos = $annoFinal - $annoInicial; 
		$meses = $mesFinal - $mesInicial; 
		$dias = $diaFinal - $diaInicial;  
		if($dias<0){
			$meses--;
			$dias=$this->ultimo_dia($mesFinal,$annoFinal)+$dias;
		}
		if($meses<0){
			$anos--;
			$meses=12+$meses;
		}
		if($dias>=$this->ultimo_dia($mesFinal,$annoFinal)){
			$meses++;
			$dias=0;
		}
		if($meses>11){
			$anos++;
			$meses=0;
		}
		if($mostrar!="NA"){
			if($anos==0){
				$anos="";
			}else{
				if($anos==1){
					if($meses==0){
						if($dias==0){
							$anos="12 meses";
						}else{
							$anos.=" año".", ";
						}
					}else{
						$anos.=" año".", ";
					}
				}else{
					$anos.=" años".", ";
				}
			}
		}
		if($meses==0){
			$meses="";
		}else{
			if($meses==1){
				$meses.=" mes".", ";
			}else{
				$meses.=" meses".", ";
			}
		}
		if($dias==0){
			$dias="";
		}else{
			if($dias==1){
				$dias.=" dia";
			}else{
				$dias.=" dias";
			}
		}
		//return $annoInicial.";".$annoFinal;
		switch ($mostrar) {
			case 'AMD':
				return $anos.$meses.$dias;
				break;
			case 'A':
				return substr($anos,0,strlen($anos)-2);
				break;
			case 'NA':
				return $anos;
				break;
			case 'AM':
				$tt=$anos.$meses;
				return substr($tt,0,strlen($tt)-2);
				break;
			
		}
	}

	function minutos_transcurridos($fecha_i,$fecha_f)
	{
		$dias	= (strtotime($fecha_i)-strtotime($fecha_f))/60;
		$dias 	= abs($dias); $dias = floor($dias);		
		return $dias;
	}
	
	function enviar_email_5_5($cor_des, $asunto, $mensaje, $array_archivos = array()){
		$n_i=0;
		reintentar_envio:
		$obj_sou= new sources();
		$abrir=0;
		if(!isset($_SESSION['nom_usu'])){
			$abrir=1;
		}else{
			if($_SESSION['nom_usu']!=""){
				$abrir=1;
			}
		}
		if($abrir==1){
			$obj_bd1 = new data ();
			$obj_bd1->bd_consultar("Select * from m01t");
			if ($obj_bd1->numregistros > 0)
			{   
				$registro1 = $obj_bd1->bd_extraer();						
				$_SESSION['cor_rec']=$this->decrypt($registro1['cor_rec']);
				$_SESSION['smtp_host']=$this->decrypt($registro1['smtp_host']);
				$_SESSION['smtp_user']=$this->decrypt($registro1['smtp_user']);
				$_SESSION['smtp_pas']=$this->decrypt($registro1['smtp_pas']);
				$_SESSION['smtp_pue']=$this->decrypt($registro1['smtp_pue']);
				$_SESSION['smtp_seg']=$this->decrypt($registro1['smtp_seg']);
			}
		}
		$cor_ori=strtoupper($_SESSION['cor_rec']);
		if((strpos($cor_ori,'HOTMAIL')=== false) and ((strpos($cor_ori,'OUTLOOK')=== false))){
			$version="_5_5";
		}else{
			$version="4";
		}
		/*$texto='ADVERTENCIA!. \\n \\n Se enviará con la version '.$version;
		print "<script>alert('".$texto."')</script>";*/
		switch ($version) {
			case '4':
				$header = 'From: '.utf8_decode($obj_sou->nombre_plantel).'<'.$_SESSION['cor_rec']."> \r\n";
				$header .= "X-Mailer: PHP/" . phpversion() . " \r\n";
				$header .= "Mime-Version: 1.0 \r\n";
				$header .= "Content-Type: text/html";
				$respuesta=mail($cor_des, utf8_decode($asunto), utf8_decode($mensaje), $header);
				if(!$respuesta) 
				{
					$texto='ADVERTENCIA!. \\n \\n Error al enviar el E-Mail.';
					print "<script>alert('".$texto."')</script>";
				}
				break;			
			case '_5_5':
				$mail = new PHPMailer\PHPMailer\PHPMailer();

				$mail->isSMTP();
				/*
				Enable SMTP debugging
				0 = off (for production use)
				1 = client messages
				2 = client and server messages
				*/
				$mail->SMTPDebug = 0;
				$mail->Host = $_SESSION['smtp_host']; //'mail.poreducar.com'; 'smtp.gmail.com';
				$mail->Port = $_SESSION['smtp_pue'];  //587 o 465
				$mail->SMTPSecure = $_SESSION['smtp_seg'];  // tls o ssl
				$mail->SMTPAuth = true;
				$mail->Username = $_SESSION['smtp_user']; //'info@poreducar.com';
				$mail->Password = $_SESSION['smtp_pas']; //'Lucia2013*';
				$mail->setFrom($_SESSION['cor_rec'], $obj_sou->nombre_plantel); //'info@poreducar.com' $this->nombre_plantel
				$mail->addAddress($cor_des);
				$mail->Subject = $asunto;
				if(!empty($array_archivos)){
					foreach($array_archivos as $archivo){
						$mail->AddAttachment($archivo[0],$archivo[1]);
					}
				}
				$mail->Body = $mensaje;
				$mail->CharSet = 'UTF-8'; // Con esto ya funcionan los acentos
				$mail->IsHTML(true);
				$mail->SMTPOptions = array(
				    'ssl' => array(
				        'verify_peer' => false,
				        'verify_peer_name' => false,
				        'allow_self_signed' => true
				    )
				);

				$respuesta=$mail->send();
				if (!$respuesta)
				{
					if($n_i<=5){
						$n_i++;
						goto reintentar_envio;
					}
					//.'\\n \\n Host='.$_SESSION['smtp_host'].'\\n \\n Port='.$_SESSION['smtp_pue'].'\\n \\n SMTPSecure='.$_SESSION['smtp_seg'].'\\n Username ='.$_SESSION['smtp_user'].'\\n Password ='.$_SESSION['smtp_pas'].'\\n setFrom='.$_SESSION['cor_rec']
					$texto='ADVERTENCIA!. \\n \\n Error al enviar el E-Mail: '.$mail->ErrorInfo;
					print "<script>alert('".$texto."')</script>";
				}
				break;			
		}
		return $respuesta;
	}

	function enviar_email($cor_des, $asunto, $par_mensaje, $array_archivos = array(), $mostrar_error=true, $cor_reply='', $calendario='', $id_cit='0'){
		$n_i=0;
		$obj_sou= new sources();
		$abrir=0;
		if(!isset($_SESSION['nom_usu'])){
			$abrir=1;
		}else{
			if($_SESSION['nom_usu']!=""){
				$abrir=1;
			}
		}
		if($abrir==1){
			$obj_bd1 = new data ();
			$obj_bd1->bd_consultar("Select * from m01t");
			if ($obj_bd1->numregistros > 0)
			{   
				$registro1 = $obj_bd1->bd_extraer();						
				$_SESSION['cor_rec']=$this->decrypt($registro1['cor_rec']);
				$_SESSION['smtp_user']=$this->decrypt($registro1['smtp_user']);
				$_SESSION['smtp_pas']=$this->decrypt($registro1['smtp_pas']);
				$_SESSION['smtp_host']=$this->decrypt($registro1['smtp_host']);
				$_SESSION['smtp_pue']=$this->decrypt($registro1['smtp_pue']);
				$_SESSION['smtp_seg']=$this->decrypt($registro1['smtp_seg']);
				$_SESSION['imap_host']=$this->decrypt($registro1['imap_host']);
				$_SESSION['imap_port']=$this->decrypt($registro1['imap_port']);
				$_SESSION['imap_certificate']=$this->decrypt($registro1['imap_certificate']);
				$_SESSION['imap_inbox_path']=$this->decrypt($registro1['imap_inbox_path']);
			}else{
				$obj_bd1->bd_base($obj_bd1->bdatos_pacad.($obj_bd1->ano_act - 1));
				$obj_bd1->bd_consultar("Select * from m01t");
				if ($obj_bd1->numregistros > 0)
				{   
					$registro1 = $obj_bd1->bd_extraer();						
					$_SESSION['cor_rec']=$this->decrypt($registro1['cor_rec']);
					$_SESSION['smtp_user']=$this->decrypt($registro1['smtp_user']);
					$_SESSION['smtp_pas']=$this->decrypt($registro1['smtp_pas']);
					$_SESSION['smtp_host']=$this->decrypt($registro1['smtp_host']);
					$_SESSION['smtp_pue']=$this->decrypt($registro1['smtp_pue']);
					$_SESSION['smtp_seg']=$this->decrypt($registro1['smtp_seg']);
					$_SESSION['imap_host']=$this->decrypt($registro1['imap_host']);
					$_SESSION['imap_port']=$this->decrypt($registro1['imap_port']);
					$_SESSION['imap_certificate']=$this->decrypt($registro1['imap_certificate']);
					$_SESSION['imap_inbox_path']=$this->decrypt($registro1['imap_inbox_path']);
				}
			}
		}


		//vamos a guardar los datos del correo

		$ins = isset($_SESSION['ie']) ? $_SESSION['ie'] : "";

		date_default_timezone_set("America/Bogota");
		$fec_hor=date('Y/m/d H:i', time());

	    $rem = $_SESSION['cor_rec'];
		if($cor_reply==''){
	    	if(isset($_SESSION['cor_pro'])){
	    		if($_SESSION['cor_pro']!=''){
		    		$rem = $_SESSION['cor_pro'];
		    	}
	    	}
	    }else{
	    	$cor_reply=trim($cor_reply);
	    	if (filter_var($cor_reply, FILTER_VALIDATE_EMAIL)) {
	    		$rem = $cor_reply;
	    	}
	    }

	    $mensaje = "
            <div style='border: 1px solid #e0e0e0; padding: 0 20px; background: #f4f6f8; font-family: Arial, sans-serif; color:#333; font-size:14px; line-height:1.5;'>
                
                <div style='padding: 20px; background: #ffffff;'>
                    <div style='width: 100%; text-align: justify;'>
                        ".$par_mensaje."
                    </div>
                </div>
                <div style='padding: 10px; width: 100%; vertical-align: top; background: #DDE4E4;'>
                    <div style='width: 100%; text-align: justify; font-size: 10px; font-italic: true;'>
                        ".utf8_decode($obj_sou->confidencial)."
                    </div>
                </div>
            </div>
        ";

        $mensaje = preg_replace('/\s+/', ' ', $mensaje);       // reemplaza saltos, tabs, etc.
		$mensaje = preg_replace('/>\s+</', '><', $mensaje);     // limpia espacios entre etiquetas
		$mensaje = trim(addslashes($mensaje));

        $adj="";
        if(!empty($array_archivos)){
	        $adj = json_encode($array_archivos);
	    }

		$obj_bd = new data ();
		$obj_bd->bd_base_gen();

	    $mat_cor_des=explode(',',$cor_des);
		$n_cor = 0;
	    foreach($mat_cor_des as $correo_des){
	    	$correo_des=trim($correo_des);
	    	if (filter_var($correo_des, FILTER_VALIDATE_EMAIL)) {
		    	$campos = "ins, fec_hor, rem, des, asu, men, adj, cre_cal, id_cit";
				$valores = "'$ins', '$fec_hor', '$rem', '$correo_des', '$asunto', '$mensaje', '$adj', '$calendario', '$id_cit'";
				$n_ins = $obj_bd->bd_insertar('m60t',$campos,$valores,"No");

				if($n_ins==0){
					if($mostrar_error){
					    $texto='ADVERTENCIA!. \\n \\n Error al enviar el E-Mail.';
						print "<script>alert('".$texto."')</script>";

						return false;
					}
				}
			}
	    }
		return true;
	}

	function save_mail($mail, $imap_host, $imap_port, $smtp_seg, $imap_certificate, $imap_inbox_path)
	{
	    //You can change 'Sent Mail' to any other folder or tag
	    //$path = "{mail.angesoft.com.co:993/imap/ssl/novalidate-cert}INBOX.Sent";
	    $path = "{".$imap_host.":".$imap_port."/imap/".$smtp_seg.$imap_certificate."}". $imap_inbox_path;
	    //Tell your server to open an IMAP connection using the same username and password as you used for SMTP
	    $imapStream = imap_open($path, $mail->Username, $mail->Password);
	    $result = imap_append($imapStream, $path, $mail->getSentMIMEMessage());
	    imap_close($imapStream);
	    return $result;
	}

	function GetauthToken(){
		$auth_token = "";
		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();
		$obj_bd1->bd_consultar("Select * from m26t where (cod='{$_SESSION['ie']}')");
		if ($obj_bd1->numregistros > 0)
		{
			$registro1 = $obj_bd1->bd_extraer();

			$llav_pub = $registro1['lla_pub'];

			$date = new DateTime();
	        $unix_timestamp = $date->getTimestamp();

	        $server_application_code = $_SESSION['ie'];
	        $server_app_key = $llav_pub; //llave publica
	        
	        $uniq_token_string = $server_app_key.$unix_timestamp;
	        $uniq_token_hash = hash('sha256', $uniq_token_string);
	        $auth_token = base64_encode($server_application_code.";".$unix_timestamp.";".$uniq_token_hash);
	    }
        return $auth_token;
	}

	function getSessionValue($file, $ins) {
	    if (!file_exists($file)) {
	        return null; // el archivo no existe
	    }

	    $contenido = file_get_contents($file);

	    // Expresión regular dinámica para buscar $_SESSION['key'] = ...;
	    //$pattern = "/\\$_SESSION\\['" . preg_quote($ins, '/') . "'\\]\\s*=\\s*([^;]+);/";
	    $pattern = '/\$_SESSION\[\'ie\'\]\s*=\s*["\']([^"\']+)["\']\s*;/';

	    if (preg_match($pattern, $contenido, $coincidencias)) {
	        $valor = trim($coincidencias[1]);        // valor crudo
	        $valor = str_replace(["'", '"'], '', $valor);
	        return $valor;
	    }

	    return null; // no encontrado
	}
}
?>