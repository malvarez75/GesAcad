<?php

class registro_inscripciones extends sources
{
	function aviso_privacidad()
	{
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("solicitud_contra");	
		$texto_archivo = file_get_contents("txt/".$_SESSION['ie']."/aviso_privacidad.txt"); 
		$texto_archivo =  mb_convert_encoding($texto_archivo, 'UTF-8', mb_detect_encoding($texto_archivo, 'UTF-8, ISO-8859-1', true));
		$texto_archivo = str_replace("<nombre_plantel>",$this->nombre_plantel,$texto_archivo);
		$texto_archivo = str_replace("<ruta_politica_tratamiento>",$this->pol_dat,$texto_archivo);
		$texto="
		<div id='contenedor_ingreso'>
			<div id='ingreso'>
				<div id='encabezado_login'>
					<a href='".$this->dominio."'><img class='fade' alt='{$this->nombre_plantel}' src='img/logos_".$_SESSION['ie']."/identidad.png' height='100' /></a>
				</div>
				<h1>Aviso de Privacidad</h1>
				<div id='formulario'>
					<ul>
						<li>
		    				<textarea rows='10' name='txtema' id='txtema' class='txtfield' readonly>".$texto_archivo."</textarea>
					    </li>
						<li><br></li>
						<li>
							<div style='padding: 5px 5px 5px;'>
								<a style='display: block;' href ='inscribir.php";if(isset($_SESSION['ins'])){$texto.="?ins=".$_SESSION['ins'];}$texto.="'>Regresar</a>
			  				</div>
						</li>
					</ul>
					
				</div>
			</div>
		</div>		
		";
		return $texto;	
	}

	function inscripciones_datos()
	{

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("inscripciones_datos_buscar_estudiante");		
		$texto="
		<div id='contenedor_ingreso'>
			<div id='ingreso'>
				<div id='encabezado_login'>
					<a href='".$this->dominio."'><img class='fade' alt='{$this->nombre_plantel}' src='img/logos_".$_SESSION['ie']."/identidad.png' height='100' /></a>
				</div>
				<h1>Inscripción de Estudiantes Nuevos</h1>
				<div id='formulario'>
					<form name='frmlogin' method='post' action='page.php?p=$pag&ie_ins=".$_SESSION['ie']."' target='_parent'>
						<ul>
							<li>
						        <label for='txtced'>Número de Identificación del Aspirante:</label>
			    				<input type='text' name='txtced' id='txtced' class='txtfield' tabindex='1' placeholder='Digite el número de documento del estudiante' required>
						    </li>
							<li><br></li>
							<li>
								<div class='center'><input type='submit' name='loginbtn' id='loginbtn' class='flatbtn-blu hidemodal' value='Continuar' tabindex='2'></div>
							</li>
							<li>
								<div style='padding: 5px 5px 5px;'>
									<a style='display: block;' href ='inscribir.php";if(isset($_SESSION['ie'])){$texto.="?ins=".$_SESSION['ie'];}$texto.="'>Regresar</a>
				  				</div>
							</li>
						</ul>
					</form>
					<p id='text'>Atención! Mayúsculas está activado.</p>
					<script>
					var input = document.getElementById('txtema');
					var text = document.getElementById('text');
					input.addEventListener('keyup', function(event) {
						if (event.getModifierState('CapsLock')) {
						    text.style.display = 'block';
						  } else {
						    text.style.display = 'none'
						  }
					});
					</script>
				</div>
			</div>
		</div>		
		";
		return $texto;	
	}

	function inscripciones_datos_buscar_estudiante()
	{
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("inscripciones_datos_buscar_estudiante");
        @session_start();
		$obj_bd1 = new data ();
		//print "<script>alert('1 Año: ".$obj_bd1->ano_act.", Base: ".$obj_bd1->bdatos."')</script>";
		$obj_bd1->bd_consultar("Select * from m01t");
		if ($obj_bd1->numregistros > 0)
		{   
			$registro1 = $obj_bd1->bd_extraer();
			$_SESSION['ano_ins']=$obj_fun->decrypt($registro1['ano_ins']);
			$_SESSION['ano_mat']=$obj_fun->decrypt($registro1['ano_ins']);
			
			$_SESSION['cod_ano']=$obj_fun->decrypt($registro1['cod_ano']);
			$_SESSION['num_dig_ano_cod']=$obj_fun->decrypt($registro1['num_dig_ano_cod']);
			$_SESSION['dat_acu']=$obj_fun->decrypt($registro1['dat_acu']);
			$_SESSION['dir_dian']=$obj_fun->decrypt($registro1['dir_dian']);
			$_SESSION['pag_ins']=$obj_fun->decrypt($registro1['pag_ins']);
			$_SESSION['doc_ins']=$obj_fun->decrypt($registro1['doc_ins']);
			$_SESSION['ws_pay']=$obj_fun->decrypt($registro1['ws_pay']);
			$_SESSION['link_pse']=$obj_fun->decrypt($registro1['link_pse']);
			$_SESSION['dat_est_may']=$obj_fun->decrypt($registro1['dat_est_may']);
			$_SESSION['nom_pas_pag']=$obj_fun->decrypt($registro1['nom_pas_pag']);
			$_SESSION['gra_min_ins']=$obj_fun->decrypt($registro1['gra_min_ins']);
			$_SESSION['gra_max_ins']=$obj_fun->decrypt($registro1['gra_max_ins']);
			$_SESSION['eda_ins']=$obj_fun->decrypt($registro1['eda_ins']);
			$_SESSION['fec_ref_eda_ins']=$obj_fun->decrypt($registro1['fec_ref_eda_ins']);
			$_SESSION['not_eda_ins']=$obj_fun->decrypt($registro1['not_eda_ins']);
			$_SESSION['lla1_pse']=$obj_fun->decrypt($registro1['lla1_pse']);
			$_SESSION['lla2_pse']=$obj_fun->decrypt($registro1['lla2_pse']);
			$_SESSION['lla3_pse']=$obj_fun->decrypt($registro1['lla3_pse']);
		}

		$obj_bd = new data();
		$obj_bd->bd_base($obj_bd->bdatos_pacad.$_SESSION['ano_ins']);
		//print "<script>alert('2 Año: ".$obj_bd->ano_act.", Base: ".$obj_bd->bdatos."')</script>";
		$obj_bd->bd_consultar("Select * from m10t where (num_doc='".$_POST['txtced']."')");
		if($obj_bd->numregistros>0){
			$registro=$obj_bd->bd_extraer();
			if($registro['mat']=="1"){
				$texto='ADVERTENCIA!!. \\n \\n Este estudiante no requiere de Inscripción, ya se encuentra matriculado.\\n \\n Ingrese a la plataforma académica utilizando un nombre de usuario y una contraseña.';
				print "<script>alert('".$texto."')</script>";
				$pag=$obj_fun->encrypt("index");
				print "<script>window.location='page.php?p=$pag'</script>";
			}else{
				if($registro['adm']=="1"){
					$texto='Importante!!. \\n \\n Este estudiante ya ha sido ADMITIDO.\\n \\n Ingrese a la plataforma académica utilizando un nombre de usuario y una contraseña.\\n \\n Si aún no cuenta con un usuario y una contraseña REGÍSTRESE.';
					print "<script>alert('".$texto."')</script>";
					$pag=$obj_fun->encrypt("index");
					print "<script>window.location='page.php?p=$pag'</script>";
				}else{
					if($registro['ins']=="1"){
						if($_SESSION['pag_ins']=="1"){
							if($registro['pag_ins']=="1"){
								if($_SESSION['doc_ins']=="1"){
									if($registro['env_doc_adm']=="1"){
										$texto='Importante!!. \\n \\n Este estudiante ya ha realizado todos los pasos en la Inscripción pero aún no ha sido admitido.\\n \\n Siga el proceso de admisión a través del sitio web Institucional.';
										print "<script>alert('".$texto."')</script>";
										$pag_ins = "<script>window.location='inscribir.php";
										if(isset($_SESSION['ins'])){$pag_ins.="?ins=".$_SESSION['ins'];}
										$pag_ins.="'</script>";
										print $pag_ins;
									}else{
										$obj_bd1 = new data();
										$obj_bd1->bd_base_gen();
										$obj_bd1->bd_consultar("Select * from m27t where (niv='{$registro['niv']}')","no");
										if ($obj_bd1->numregistros > 0){
											$r_niv = $obj_bd1->bd_extraer();
											$val_niv = $r_niv['val'];

											$obj_bd1->bd_consultar("Select * from m32t where (env_vir='1') and (ins='1') and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) order by cod, des","no");
											if ($obj_bd1->numregistros > 0){
												//colocar el enlace para el envío de documentos de admisión
												$_SESSION['inscripcion']="1";
												$pag=$obj_fun->encrypt("inscripciones_documentos");
												print "<script>window.location='page.php?p=$pag&nd=".$_POST['txtced']."'</script>";
											}else{
												$texto='Importante!! \\n \\n Este estudiante ya ha realizado todos los pasos en la Inscripción pero aún no ha sido admitido.\\n \\n Siga el proceso de admisión a través del sitio web Institucional.';
												print "<script>alert('".$texto."')</script>";
												$pag_ins = "<script>window.location='inscribir.php";
												if(isset($_SESSION['ins'])){$pag_ins.="?ins=".$_SESSION['ins'];}
												$pag_ins.="'</script>";
												print $pag_ins;
											}
										}
									}
								}else{
									$texto='Importante!!. \\n \\n Este estudiante ya ha realizado todos los pasos en la Inscripción pero aún no ha sido admitido.\\n \\n Siga el proceso de admisión a través del sitio web Institucional.';
									print "<script>alert('".$texto."')</script>";
									$pag_ins = "<script>window.location='inscribir.php";
									if(isset($_SESSION['ins'])){$pag_ins.="?ins=".$_SESSION['ins'];}
									$pag_ins.="'</script>";
									print $pag_ins;
								}
							}else{
								//colocar el enlace para el pago de la inscripción
								$_SESSION['inscripcion']="1";
								$pag=$obj_fun->encrypt("inscripciones_pse");
								print "<script>window.location='page.php?p=$pag&nd=".$_POST['txtced']."'</script>";													
							}
						}else{
							if($_SESSION['doc_ins']=="1"){
								if($registro['env_doc_adm']=="1"){
									$texto='Importante!!. \\n \\n Este estudiante ya ha realizado todos los pasos en la Inscripción pero aún no ha sido admitido.\\n \\n Siga el proceso de admisión a través del sitio web Institucional.';
									print "<script>alert('".$texto."')</script>";
									$pag_ins = "<script>window.location='inscribir.php";
									if(isset($_SESSION['ins'])){$pag_ins.="?ins=".$_SESSION['ins'];}
									$pag_ins.="'</script>";
									print $pag_ins;
								}else{
									$obj_bd1 = new data();
									$obj_bd1->bd_base_gen();
									$obj_bd1->bd_consultar("Select * from m32t where (env_vir='1') and (ins='1') order by cod, des","no");
									if ($obj_bd1->numregistros > 0){
										//colocar el enlace para el envío de documentos de admisión
										$_SESSION['inscripcion']="1";
										$pag=$obj_fun->encrypt("inscripciones_documentos");
										print "<script>window.location='page.php?p=$pag&nd=".$_POST['txtced']."'</script>";
									}else{
										$texto='Importante!!. \\n \\n Este estudiante ya ha realizado todos los pasos en la Inscripción pero aún no ha sido admitido.\\n \\n Siga el proceso de admisión a través del sitio web Institucional.';
										print "<script>alert('".$texto."')</script>";
										$pag_ins = "<script>window.location='inscribir.php";
										if(isset($_SESSION['ins'])){$pag_ins.="?ins=".$_SESSION['ins'];}
										$pag_ins.="'</script>";
										print $pag_ins;
									}
								}
							}else{
								$texto='Importante!!. \\n \\n Este estudiante ya ha realizado todos los pasos en la Inscripción pero aún no ha sido admitido.\\n \\n Siga el proceso de admisión a través del sitio web Institucional y esté pendiente de los correos que ha registrado.';
								print "<script>alert('".$texto."')</script>";
								$pag_ins = "<script>window.location='inscribir.php";
								if(isset($_SESSION['ins'])){$pag_ins.="?ins=".$_SESSION['ins'];}
								$pag_ins.="'</script>";
								print $pag_ins;
							}
						}
					}else{
						$texto='Bienvenido a inscripción para el año '.$_SESSION['ano_ins'].'!!. \\n \\n Ingrese los datos que se solicitan y para avanzar haga click en SIGUIENTE >>.';
						print "<script>alert('".$texto."')</script>";
						$_SESSION['ano_lec']=$obj_fun->decrypt($registro1['ano_ins']);
						$_SESSION['inscripcion']="1";
						$_SESSION['num_doc_est']=$_POST['txtced'];
						$pag=$obj_fun->encrypt("inscripciones_estudiantes_formulario");
						$codenc=$obj_fun->encrypt($registro['cod_est']);
						print "<script>window.location='page.php?p=$pag&c=$codenc'</script>";
					}
				}
			}
		}else{
			$obj_bd = new data();
			$nue_ano=$_SESSION['ano_ins']-1;
			$obj_bd->bd_base($obj_bd->bdatos_pacad.($nue_ano));
			//print "<script>alert('3 Año: ".$obj_bd->ano_act.", Base: ".$obj_bd->bdatos."')</script>";
			$obj_bd->bd_consultar("Select * from m10t where (num_doc='".$_POST['txtced']."')");
			if($obj_bd->numregistros>0){
				$registro=$obj_bd->bd_extraer();
				if($registro['mat']=="1"){
					$texto='ADVERTENCIA!!. \\n \\n Este estudiante no requiere de Inscripción, se encontró matriculado en el año '.$nue_ano.'.\\n \\n Ingrese a la plataforma académica utilizando un nombre de usuario y una contraseña.';
					print "<script>alert('".$texto."')</script>";
					$pag=$obj_fun->encrypt("index");
					print "<script>window.location='page.php?p=$pag'</script>";
				}else{
					$texto='Bienvenido!!. \\n \\n Ingrese los datos que se solicitan y para avanzar haga click en SIGUIENTE >>.';
					print "<script>alert('".$texto."')</script>";
					$_SESSION['ano_lec']=$obj_fun->decrypt($registro1['ano_ins']);
					$_SESSION['inscripcion']="1";
					$_SESSION['num_doc_est']=$_POST['txtced'];
					$pag=$obj_fun->encrypt("inscripciones_estudiantes_formulario");
					print "<script>window.location='page.php?p=$pag'</script>";
				}
			}else{
				//print "<script>alert('4 Año: ".$obj_bd->ano_act.", Base: ".$obj_bd->bdatos."')</script>";
				$texto='Bienvenido a inscripción para el año '.$_SESSION['ano_ins'].'. \\n \\n Ingrese los datos que se solicitan y para avanzar haga click en SIGUIENTE >>.';
				print "<script>alert('".$texto."')</script>";
				$_SESSION['ano_lec']=$obj_fun->decrypt($registro1['ano_ins']);
				$_SESSION['inscripcion']="1";
				$_SESSION['num_doc_est']=$_POST['txtced'];
				$pag=$obj_fun->encrypt("inscripciones_estudiantes_formulario");
				print "<script>window.location='page.php?p=$pag'</script>";
			}
		}
		
	}

	function inscripciones_pse(){
		$obj_fun= new functions();
		@session_start();
		$num_doc=$_REQUEST["nd"];
		
		$pag3="pdf_".$_SESSION['ie']."/inf_fac_pen.php";
		$pag4=$obj_fun->encrypt("familia_cartera_PSE_paz_sal");
		$pag5=$obj_fun->encrypt("familia_cartera_PSE_pagos");
		
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$ano=date('Y', time());
		$mes=date('m', time());

		//buscar los estudiantes de los cuales el usuario es el padre de familia o el responsable económico
		$mat_cod_est=array();
		$mat_ape_est=array();
		$mat_nom_est=array();
		$mat_tot_est=array();
		$mat_gru_est=array();
		$mat_est_nue=array();

		$obj_est = new data();
		$obj_est->bd_base($obj_est->bdatos_pacad.$_SESSION['ano_ins']);
		$obj_est->bd_consultar("Select m10t.ape_est, m10t.nom_est, m10t.cod_est, m10t.gru, m10t.nue from m10t where (m10t.num_doc='$num_doc')");
		if ($obj_est->numregistros>0){
			$reg_est=$obj_est->bd_extraer();
			$cod_est2=trim($reg_est['2']);
			if(array_search($cod_est2, $mat_cod_est)===false){
				$mat_cod_est[]=$cod_est2;
				$mat_ape_est[]=$reg_est['0'];
				$mat_nom_est[]=$reg_est['1'];
				$mat_gru_est[]=$reg_est['3'];
				$mat_est_nue[]=$reg_est['4'];
			}
		}
		$obj_est->bd_consultar("Select * from m11t where (cod_est='$cod_est2')");
		if ($obj_est->numregistros>0){
			$reg_est=$obj_est->bd_extraer();
			$_SESSION['ced']=$reg_est['ced'];
			$_SESSION['ema']=$reg_est['cor'];
			$_SESSION['nom']=trim($reg_est['nom1']." ".$reg_est['nom2']);
			$_SESSION['ape']=trim($reg_est['ape1']." ".$reg_est['ape2']);
			$_SESSION['tip_doc']=$reg_est['tip_doc'];
			$_SESSION['cel']=$reg_est['cel'];
		}

		$mat_car_id=array();
		$mat_car_tip=array();
		$mat_car_des=array();
		$mat_car_ven=array();
		$mat_car_val=array();
		$mat_car_val_cr=array();
		$mat_car_pag=array();
		$mat_car_pen=array();
		$mat_car_otr=array();
		$mat_car_san=array();
		$mat_cod_otr=array();
		$mat_car_san=array();
		$mat_car_ano=array();
		$mat_car_mes=array();
		$mat_car_otr_det=array();
		

		$num_pen_pen=0;

		$obj_bd = new data();
		$obj_bd->bd_base($obj_bd->bdatos_car);
		$obj_bd1 = new data();
		$obj_bd1->bd_base($obj_bd1->bdatos_car);

		for($i=0;$i<count($mat_cod_est);$i++) {
			//determinar el estado de paz y salvo del estudiante
			$mat_tot_est[$i]=0;

			$gru=$mat_gru_est[$i];
			$mat_gru=explode("-",$gru);
			
			$obj_bd2 = new data();
			$obj_bd2->bd_base_gen();
			$obj_bd2->bd_consultar("Select * from m27t where (niv=".$mat_gru[0].")");
			if ($obj_bd2->numregistros != 0)
			{
				$registro2 = $obj_bd2->bd_extraer();
				$val_niv=$registro2['val'];
			}

			$i1=0;
			if($_SESSION['ano_ins']!=$ano){
				$tex_cp19 = " and ((cp18='1') and (cp19='1'))";
			}else{
				$tex_cp19 = " and ((cp18='1') and (cp19=''))";
			}
			$sql_m09t="Select cp0, cp1, cp3 from m09t where ((cp15='') or ((cp15='1') and (cp16<='$val_niv') and (cp17>='$val_niv')))".$tex_cp19." order by cp1";
			$obj_bd1->bd_consultar($sql_m09t);
			if ($obj_bd1->numregistros>0){
				$i1=1;
				while ($i1<=$obj_bd1->numregistros){
					$registro1=$obj_bd1->bd_extraer();
					$tipo="O";
					$ano_car=$_SESSION['ano_ins'];
					$mes_car=1;
					
					$mat_cod_otr[$i][]=$registro1['cp0'];
					$mat_car_des[$i][]=($registro1['cp1']);
					
					$mat_car_id[$i][]="";
					$mat_car_tip[$i][]=$tipo;
					$mat_car_ano[$i][]=$ano_car;
					$mat_car_mes[$i][]=$mes_car;
					$mat_car_ven[$i][]=$fec;
					$mat_car_pag[$i][]=0;

					$mat_car_pen[$i][]=($registro1['cp3']);
					$mat_car_otr[$i][]=0;
					$mat_car_san[$i][]=0;
					
					$mat_car_val[$i][]=($registro1['cp3']);
					$mat_tot_est[$i]+=($registro1['cp3']);
					
					$mat_car_val_cr[$i][]=($registro1['cp3']);
					$num_pen_pen++;

					$i1++;
				}
			}
			$cp=$cod_est.";";
		}

		switch ($_SESSION['nom_pas_pag']) {
				case '1':
					// Paymentez
					$cp=$mat_car_id[0].";".$mat_car_ven[0].";".$mat_car_des[0].";".$mat_car_val[0].";".$_SESSION['link_pse'];
					$pag_ws="ws/SendRequest/index.php?cp=".$cp;
					break;
				case '2':
					// Wompi
					if(isset($_SESSION['tip_doc'])){
						if($_SESSION['tip_doc']!=""){
							switch ($_SESSION['tip_doc']) {
								case 'PA':
									$_SESSION['tip_doc']="PP";
									break;
								case 'OT':
									$_SESSION['tip_doc']="OTHER";
									break;
							}
						}
					}
					$pag_ws="ws_wompi/SendRequest/index.php";
					break;				
				case '3':
					if(isset($_SESSION['tip_doc'])){
						if($_SESSION['tip_doc']!=""){
							switch ($_SESSION['tip_doc']) {
								case 'CC':
									$_SESSION['tip_doc']="1";
									break;
								case 'CE':
									$_SESSION['tip_doc']="2";
									break;
								case 'PA':
									$_SESSION['tip_doc']="6";
									break;
								case 'OT':
									$_SESSION['tip_doc']="11";
									break;
								default:
									$_SESSION['tip_doc']="0";
									break;
							}
						}
					}
					// ZonadePagos
					$pag_ws="ws_zp/SendRequest/index.php";
					break;
				case '4':
					// epayco
					if(isset($_SESSION['tip_doc'])){
						if($_SESSION['tip_doc']!=""){
							switch ($_SESSION['tip_doc']) {
								case 'CC':
									$_SESSION['tip_doc']="CC";
									break;
								case 'CE':
									$_SESSION['tip_doc']="CE";
									break;
								case 'PA':
									$_SESSION['tip_doc']="PPN";
									break;
								case 'OT':
									$_SESSION['tip_doc']="DNI";
									break;
								default:
									$_SESSION['tip_doc']="CC";
									break;
							}
						}
					}
					$pag_ws="ws_epayco/SendRequest/index.php?ins=1";
					break;
			}
		$texto= "
		<form name='frmws' action='".$pag_ws."' method='post'>
			<input type='hidden' name='txtced' id='txtced' value='".$_SESSION['ced']."'>
			<input type='hidden' name='txtema' id='txtema' value='".$_SESSION['ema']."'>
			<input type='hidden' name='txtnom' id='txtnom' value='".$obj_fun->quitar_tildes($_SESSION['nom'])."'>
			<input type='hidden' name='txtape' id='txtape' value='".$obj_fun->quitar_tildes($_SESSION['ape'])."'>
			<input type='hidden' name='txttip_doc' id='txttip_doc' value='".$_SESSION['tip_doc']."'>
			<input type='hidden' name='txtcel' id='txtcel' value='".$_SESSION['cel']."'>
			<div id='encabezado'><h2>PAGO DE INSCRIPCIÓN ".$_SESSION['ano_ins']."</h2></div>";
		if($_SESSION['ws_pay']=="1"){
			$texto.= "
			<div id='formulario'>
				<div>
					<ul style='vertical-align: middle;'>
						<li style='width: 40%;' class='li_pse'>
							<label for='txtasi2'>Fecha y Hora</label>
							<input type='text' id='txtasi2' value='$fec $hor' name='txtasi2' required disabled='disabled'/>
						</li>
						<li style='width: 45%;' class='li_pse'>
							<label style='width: 60%; text-align:right;' for='txttot_pag'>Seleccionado para Pagar $</label>
							<input style='width: 38%;' type='text' id='txttot_pag2' value='0' name='txttot_pag2' disabled='disabled'/>
							<input type='hidden' id='txttot_pag' value='0' name='txttot_pag'/>
						</li>
						<li style='width: 12%;' class='li_pse'>
							<button type='button' class='bot_for' style='padding:0px;' id='imprimir' onclick='pago_pse(this.form, this.id)'><img src='img/logo_pse.png' height='60' id='btnpse' class='enlace_pse'></button>
						</li>
					</ul>
				</div>
			</div>";
		}
		$texto.= "
			<div id='asignaturas_estudiante'>
				<ul>
					<li>";
		for($i=0;$i<count($mat_tot_est);$i++) {
			$texto.="
						<div id='enc_asignatura_".($i+1)."' class='enc_asignatura' onclick='mostrar_ocultar_val_asignatura(&quot;".($i+1)."&quot;)'>
							<div style='width: 3%; display: inline-block;'>
								<img id='flecha_asignatura_".($i+1)."' src='img/flecha_der.png' width='10' height='10'>
							</div>
							<div style='width: 92%; display: inline-block;'>
								".$mat_nom_est[$i]." ".$mat_ape_est[$i]."
							</div>
						</div>
						<div id='cont_val_asignatura_act_".($i+1)."' class='cont_val_asignatura'>
							<div id='val_asignatura_".($i+1)."' class='val_asignatura'>
								<ul class='enc_val_asignatura'>
									<li style='border: none;'>
										<div class='col_val_asignatura' style='width: 10%;'>Vence</div>
										<div class='col_val_asignatura' style='width: 55%;'>Descripción</div>
										<div class='col_val_asignatura' style='width: 10%; text-align: right;'>Valor</div>";
			if($_SESSION['ws_pay']=="1"){
				$texto.="				<div class='col_val_asignatura' style='width: 10%; text-align: center;'>Pagar</div>";
			}
			$texto.="					<div class='col_val_asignatura' style='width: 10%; text-align: center;'>Imprimir</div>
									</li>
								</ul>
						  		<ul class='dat_val_asignatura' id='dat_val_asignatura_".$i."'>";
			$acu=0;
			$j=0;
			$ult_mes_pen = 0;
			if($mat_tot_est[$i]!=0){
				for($j=0;$j<count($mat_car_des[$i]);$j++){
				  	$ano_fac=date("Y",strtotime($mat_car_ven[$i][$j]));
					$mes_fac=date("m",strtotime($mat_car_ven[$i])[$j]);
				  	$cp=$_SESSION['ano_ins'].";".$obj_fun->encrypt($mat_cod_est[$i]).";".$mat_car_mes[$i][$j].";".$mat_car_id[$i][$j];
				  	if($mat_car_tip[$i][$j]=="P"){
				  		$ult_mes_pen=$mat_car_mes[$i][$j];
				  	}
				  	$texto.="		<li>
						  				<input type='hidden' name='txtgru_".$i."' id='txtgru_".$i."' value='".$mat_gru_est[$i]."'>
						  				<input type='hidden' name='txtcod_est_".$i."' id='txtcod_est_".$i."' value='".$mat_cod_est[$i]."'>
						  				<input type='hidden' name='txtnom_est_".$i."' id='txtnom_est_".$i."' value='".$mat_nom_est[$i]." ".$mat_ape_est[$i]."'>
						  				<input type='hidden' name='txtest_nue_".$i."' id='txtest_nue_".$i."' value='".$mat_est_nue[$i]."'>
						  				<input type='hidden' name='txt_otros_id_".$i."_".$j."' id='txt_otros_id_".$i."_".$j."' value='".$mat_car_id[$i][$j]."'>
						  				<input type='hidden' name='txt_otros_tip_".$i."_".$j."' id='txt_otros_tip_".$i."_".$j."' value='".$mat_car_tip[$i][$j]."'>
						  				<input type='hidden' name='txt_otros_ano_".$i."_".$j."' id='txt_otros_ano_".$i."_".$j."' value='".$mat_car_ano[$i][$j]."'>
						  				<input type='hidden' name='txt_otros_mes_".$i."_".$j."' id='txt_otros_mes_".$i."_".$j."' value='".$mat_car_mes[$i][$j]."'>
						  				<input type='hidden' name='txt_otros_val_".$i."_".$j."' id='txt_otros_val_".$i."_".$j."' value='".$mat_car_val[$i][$j]."'>
						  				<input type='hidden' name='txt_otros_val_pen_".$i."_".$j."' id='txt_otros_val_pen_".$i."_".$j."' value='".$mat_car_pen[$i][$j]."'>
						  				<input type='hidden' name='txt_otros_val_otr_".$i."_".$j."' id='txt_otros_val_otr_".$i."_".$j."' value='".$mat_car_otr[$i][$j]."'>
						  				<input type='hidden' name='txt_otros_val_san_".$i."_".$j."' id='txt_otros_val_san_".$i."_".$j."' value='".$mat_car_san[$i][$j]."'>
						  				<input type='hidden' name='txt_otros_cod_otr_".$i."_".$j."' id='txt_otros_cod_otr_".$i."_".$j."' value='".$mat_cod_otr[$i][$j]."'>
						  				<input type='hidden' name='txt_otros_ant_".$i."_".$j."' id='txt_otros_ant_".$i."_".$j."' value=''>
						  				<input type='hidden' name='txt_otros_cre_cue_".$i."_".$j."' id='txt_otros_cre_cue_".$i."_".$j."' value=''>
						  				<input type='hidden' name='txt_otros_des_".$i."_".$j."' id='txt_otros_des_".$i."_".$j."' value='".$obj_fun->quitar_tildes($mat_car_des[$i][$j])."'>";
					$k=0;
					for($k=0;$k<count($mat_car_otr_det[$mat_car_id[$i][$j]][0]);$k++){
						$texto.="		<input type='hidden' title='txtcod_otr_det_".$i."_".$j."_".$k."' name='txtcod_otr_det_".$i."_".$j."_".$k."' id='txtcod_otr_det_".$i."_".$j."_".$k."' value='".$mat_car_otr_det[$mat_car_id[$i][$j]][0][$k]."'>
										<input type='hidden' title='txtdes_otr_det_".$i."_".$j."_".$k."' name='txtdes_otr_det_".$i."_".$j."_".$k."' id='txtdes_otr_det_".$i."_".$j."_".$k."' value='".$mat_car_otr_det[$mat_car_id[$i][$j]][1][$k]."'>
										<input type='hidden' title='txtsal_otr_det_".$i."_".$j."_".$k."' name='txtsal_otr_det_".$i."_".$j."_".$k."' id='txtsal_otr_det_".$i."_".$j."_".$k."' value='".$mat_car_otr_det[$mat_car_id[$i][$j]][2][$k]."'>
										<input type='hidden' title='txtval_otr_det_".$i."_".$j."_".$k."' name='txtval_otr_det_".$i."_".$j."_".$k."' id='txtval_otr_det_".$i."_".$j."_".$k."' value='".$mat_car_otr_det[$mat_car_id[$i][$j]][3][$k]."'>
						";
					}
					$texto.="			<input type='hidden' name='txtcan_det_".$i."_".$j."' id='txtcan_det_".$i."_".$j."' value='$k'>
										<div class='col_val_asignatura' style='width: 10%;'>{$mat_car_ven[$i][$j]}</div>
								  		<div class='col_val_asignatura' style='width: 55%;'>{$mat_car_des[$i][$j]}</div>
								  		<div class='col_val_asignatura' id='div_otros_val_".$i."_".$j."' style='width: 10%; text-align: right;'>".number_format($mat_car_val[$i][$j], 0, '.', ',')."</div>";
					if($_SESSION['ws_pay']=="1"){
						$texto.="		<div class='col_val_asignatura' style='width: 10%; text-align: center;'>
								  			<input type='checkbox' name='chk_otros_pag_".$i."_".$j."' id='chk_otros_pag_".$i."_".$j."' value='1' onChange='verificar_cuentas_familia(this.id,&quot;_otros_&quot;)'/><label for='chk_otros_pag_".$i."_".$j."' id='lblchk_otros_pag_".$i."_".$j."' ><span></span></label>
								  		</div>";
					}
					//$texto.="	  		<div class='col_val_asignatura' style='width: 10%; text-align: center;'><button type='button' class='bot_for' style='padding:5px; font-size: 0.9em;' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'>Cupón de Pago</button></div>";

					$texto.="  		</li>";
					$acu+=$mat_car_val[$i][$j];
				}
			}			
			$texto.="			</ul>
								<ul class='enc_val_asignatura'>
								  	<li style='border: none;'>
								  		<div class='col_val_asignatura' style='width: 20%;'></div>
								  		<div class='col_val_asignatura' style='width: 45%; text-align: right;'>Subtotal</div>
										<div class='col_val_asignatura' style='width: 10%; text-align: right;' id='div_otros_sub_".$i."'>".number_format($acu, 0, '.', ',')."</div>";
			if($acu==0){
				$cp1=$mat_cod_est[$i].";";
				$texto.="				<div class='col_val_asignatura' style='width: 20%; text-align: right;'></div>";
			}
			$texto.="				</li>
								</ul>
							</div>
						</div>";					
				
			$texto.="	<input type='hidden' name='txt_otros_can_".$i."' id='txt_otros_can_".$i."' value='$j'>
						<input type='hidden' name='txt_otros_ult_mes_".$i."' id='txt_otros_ult_mes_".$i."' value='$ult_mes_pen'>";
		}
		$texto.="	</li><input type='hidden' name='txtcan_hij' id='txtcan_hij' value='$i'>
				</ul>
			</div>
		</form>";
		return $texto;
	}

	function inscripciones_documentos(){
		$num_doc=$_REQUEST["nd"];

		@session_start();
		unset($_SESSION['ano_lec']);
		$ano=$_SESSION['ano_ins'];
		
		$obj_fun= new functions();
		
		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd1 = new data();
		$obj_bd1->bd_base($obj_bd1->bdatos_pacad.$ano);		
		
		$obj_bd1->bd_consultar("Select cod_est, gru, niv from m10t where (num_doc='$num_doc')");
		if ($obj_bd1->numregistros > 0)
		{
			$registro1 = $obj_bd1->bd_extraer();
			$cod_est=$registro1['cod_est'];
			$niv=$registro1['niv'];
		}	
		$pag=$obj_fun->encrypt("inscripciones_documentos_guardar");
		$texto.="<form action='page.php?p=$pag&nd=$num_doc' method='post' name='frmdoc_mat' id='frmdoc_mat' enctype='multipart/form-data'>
						<div id='encabezado'><h2>Documentos para Admisi&oacute;n $ano</h2></div>
						<div id='formulario' style='width:75%; display:inline-block;'>
							<ul>";
		$obj_bd->bd_consultar("Select * from m27t where (niv='$niv')","no");
		if ($obj_bd->numregistros > 0){
			$r_niv = $obj_bd->bd_extraer();
			$val_niv = $r_niv['val'];

			$obj_bd->bd_consultar("Select * from m32t where (env_vir='1') and (ins='1') and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) order by cod, des","no");
			if ($obj_bd->numregistros > 0){
				$i=1;
				$n_arc=0;
				while ($i<=$obj_bd->numregistros)
				{
					$registro = $obj_bd->bd_extraer();		  
					$cod=$registro["cod"];
					$des=$registro["des"];
					$sig=$registro["sig"];
					$obl=$registro["obl"];
					$ins=$registro["ins"];
					$env_vir=$registro["env_vir"];
					$nom_vir=$registro["nom_vir"];
					$req_adj=$registro["req_adj"];
					$asi_est=$registro["asi_est"];
					$ins_dil=$registro["ins_dil"];
					$act_eco_pri=$registro["act_eco_pri"];

					$requerido="required";
					if($req_adj==""){
						$requerido = "";
					}
					$mostrar=true;
					if($asi_est=="1"){
						$mostrar=false;
						$obj_bd1->bd_consultar("Select obl from v31t where (cod_doc='$cod') and (cod_est='$cod_est')");
						if ($obj_bd1->numregistros > 0)
						{
							$registro1 = $obj_bd1->bd_extraer();
							if($registro1['obl']==1){
								$mostrar=true;
							}
						}
					}
					if($act_eco_pri!=0){
						$mostrar=false;
						$obj_bd1->bd_consultar("Select act_eco_pri from m11t where (cod_est='$cod_est')");
						if ($obj_bd1->numregistros > 0)
						{
							$registro1 = $obj_bd1->bd_extraer();
							if($registro1['act_eco_pri']==($act_eco_pri-1)){
								$mostrar=true;
							}
						}
					}
					if($mostrar==true){
						$texto.="<li style='padding: 0.5em;'>
									<label for='txtnom_arc_".$i."'>
										<div style='width: 30%; display: inline-block;'>";
						if($ins_dil!=""){
							$texto.="<button type='button' id='btnayuda_".$i."' name='btnayuda_".$i."' class='bot_for' title='Haga click para ver una pequeña ayuda' onclick='alert(&quot;".$ins_dil."&quot;);'>Ayuda?</button>";
						}
						$texto.="		</div>
										<div style='width: 65%; display: inline-block;'>
										$des:
										</div>
									</label>";
						
						$enlace_archivo="<input type='file' name='txtnom_arc_".$i."' id='txtnom_arc_".$i."' accept='image/*,.pdf' ".$requerido.">";

						$carpeta = "uploads/estudiantes/".$cod_est."/inscripcion/";
					    if (file_exists($carpeta)) {
						    $ficheros1  = scandir($carpeta);
							foreach ($ficheros1 as $archivo){
								if(!is_dir($archivo)){
									$path = pathinfo($archivo);
									if($path['filename'] ==$nom_vir){

										$enlace_archivo="<input type='file' name='txtnom_arc_".$i."' id='txtnom_arc_".$i."' accept='image/*,.pdf'>
														 <a href='".$carpeta.$archivo."' target='_blank'><i class='fa fa-print fa-fw'></i> ".$path['filename']."</a>";
									}
						   		}
							}
						}
						$texto.=$enlace_archivo."
								    </li>";
						$n_arc++;
					}
					$i++;
				}
			}
		}
	$texto.="			    <li>
					        <li><br></li>
					        
							<li style='text-align: center;'><input type='hidden' name='txtn_arc' id='txtn_arc' value='$i'>
								<button type='button' id='btnenviar' name='btnenviar' class='bot_for' title='' onclick='validar_enviar_documentos_matricula(this.id)'>Enviar >></button>
							</li>
						</ul>
					</div>
					<div style='width:20%; display:inline-block;vertical-align:top; background:#e1e4d7;border:1px solid #555;box-shadow: 0 0 3px #aaa;'>
						<img src='img/requerimientos.png' alt='!' width='30%' style='vertical-align:top;'/>
						<p style='width: 65%; display:inline-block; color:#000000;text-align:justify;font-size:0.8em;'>
						Verifique que los datos del estudiante sean correctos; que los archivos sean legibles y de fácil observación, evítese posibles molestias al requerirle reenviarlos. Gracias.	
						</p>
					</div>";
		$texto.="	
				</form>";
		return $texto;
	}

	function inscripciones_documentos_guardar()
	{
		$num_doc=$_REQUEST["nd"];
		
		$obj_fun= new functions();
				
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		@session_start();
		$ano=$_SESSION['ano_ins'];
				
		$obj_bd2 = new data ();
		$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);
		$obj_bd2->bd_consultar("Select cod_est, nom_est, ape_est from m10t where (num_doc='$num_doc')","no");
		if ($obj_bd2->numregistros > 0)
		{
			$registro2 = $obj_bd2->bd_extraer();
			$cod_est=$registro2['cod_est'];
			$nom_est=utf8_decode($registro2['nom_est']);
			$ape_est=utf8_decode($registro2['ape_est']);
		}

		$carpeta = "uploads/";
		if (!file_exists($carpeta)) {
			mkdir($carpeta);
		}
		$carpeta = "uploads/estudiantes/";
		if (!file_exists($carpeta)) {
			mkdir($carpeta);
		    
		}
		$carpeta = "uploads/estudiantes/".$cod_est;
		if (!file_exists($carpeta)) {
			mkdir($carpeta);
		}
		$carpeta = "uploads/estudiantes/".$cod_est."/inscripcion/";
		if (!file_exists($carpeta)) {
			mkdir($carpeta);
		}

		$err_arc="";
		$arc_sub=0;
		$obj_bd = new data();
		$obj_bd->bd_base_gen();

		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();

		$obj_bd->bd_consultar("Select * from m32t where (env_vir='1') and (ins='1') order by cod, des","no");
		if ($obj_bd->numregistros > 0)
		{
			$i=1;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$cod=$registro["cod"];
				$des=$registro["des"];
				$sig=$registro["sig"];
				$obl=$registro["obl"];
				$ins=$registro["ins"];
				$env_vir=$registro["env_vir"];
				$nom_vir=$registro["nom_vir"];
				$req_adj=$registro["req_adj"];
				$asi_est=$registro["asi_est"];
				$act_eco_pri=$registro["act_eco_pri"];

				$mostrar=true;
				if($asi_est=="1"){
					$mostrar=false;
					$obj_bd2->bd_consultar("Select obl from v31t where (cod_doc='$cod') and (cod_est='$cod_est')","no");
					if ($obj_bd2->numregistros > 0)
					{
						$registro2 = $obj_bd2->bd_extraer();
						if($registro2['obl']==1){
							$mostrar=true;
						}
					}
				}
				if($act_eco_pri!=0){
					$mostrar=false;
					$obj_bd2->bd_consultar("Select act_eco_pri from m11t where (cod_est='$cod_est')","no");
					if ($obj_bd2->numregistros > 0)
					{
						$registro1 = $obj_bd2->bd_extraer();
						$ema = $registro1['cor'];
						if($registro1['act_eco_pri']==($act_eco_pri-1)){
							$mostrar=true;
						}
					}
				}
				if($mostrar==true){
					$nombre_archivo = basename($_FILES['txtnom_arc_'.$i]['name']);
					if ($nombre_archivo!=""){		
						$mat_nom_arc=explode(".",$nombre_archivo);
						$ext_archivo=$mat_nom_arc[count($mat_nom_arc)-1]; 
						$tipo_archivo = $_FILES['txtnom_arc_'.$i]['type']; 
						$tamano_archivo = $_FILES['txtnom_arc_'.$i]['size'];
						$tmp_archivo=$_FILES['txtnom_arc_'.$i]['tmp_name'];
						$destino=$carpeta.$nom_vir.".".strtolower($ext_archivo);
						
						$ficheros1  = scandir($carpeta);
						foreach ($ficheros1 as $archivo){
							if(!is_dir($archivo)){
								$path = pathinfo($archivo);
								if($path['filename'] ==$nom_vir){
									unlink($carpeta.$archivo);
								}
					   		}
						}

					    if(move_uploaded_file($tmp_archivo, $destino)){
					    	$arc_sub++;
					    	if($id==""){
								$obj_bd1->bd_consultar("Select * from m33t where (cod_est='".$cod_est."') and (cod_doc='$cod')","no");				
								if ($obj_bd1->numregistros==0)
								{
									$campos="cod_est, cod_doc, cor_env, fec, hor";
									$valores="'$cod_est', '$cod', '{$cor_pad}', '$fec', '$hor'";
									$obj_bd1->bd_insertar('m33t',$campos,$valores,"no");
								}else{
									$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
									$valores="cor_env='{$cor_pad}', fec='$fec', hor='$hor'";
									$obj_bd1->bd_modificar_cond('m33t', $valores, $condicion,"no");
								}
							}else{
								$obj_bd1->bd_consultar("Select * from m33t where (cod_est='".$cod_est."') and (cod_doc='$cod')","no");	
								if ($obj_bd1->numregistros>0)
								{
									$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
									$valores="cor_env='{$cor_pad}', fec='$fec', hor='$hor'";
									$obj_bd1->bd_modificar_cond('m33t', $valores, $condicion,"no");
								}else{
									$campos="cod_est, cod_doc, cor_env, fec, hor";
									$valores="'$cod_est', '$cod', '{$cor_pad}', '$fec', '$hor'";
									$obj_bd1->bd_insertar('m33t',$campos,$valores,"no");
								}
							}
					    }else{
					    	$err_arc="1";
					    	$texto='ADVERTENCIA!!. \\n \\n no fue posible subir el archivo '.$des;
							print "<script>alert('".$texto."')</script>";
					    }
					}
				}
				$i++;
			}
		}
		if(($err_arc=="")&&($arc_sub>0)){
			$condicion="(cod_est='".$cod_est."')";
			$valores="env_doc_adm='1', fec_env_adm='$fec'";
			$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion,"no");

			$cor_pad="";
			$obj_bd2->bd_consultar("Select * from m12t where (cod_est='".$cod_est."')","no");	
			if ($obj_bd2->numregistros>0){
				$registro2 = $obj_bd2->bd_extraer();		  
				$cor_pad=$registro2["cor"];
			}
			if($cor_pad!=""){
				$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
				$mensaje .= "Apreciado padre de familia o acudiente, <br><br>";
				$mensaje .= "Hemos recibido los documentos de ".$nom_est." ".$ape_est." para la respectiva revisión. En cuanto sean aprobados, se le notificarán los resultados de la admisión.<br><br>";
				$mensaje .= $this->confidencial;

				$asunto = 'Documentos Recibidos para Admisión';
				$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje);
			}	
			$cor_pad="";
			$obj_bd2->bd_consultar("Select * from m13t where (cod_est='".$cod_est."')","no");	
			if ($obj_bd2->numregistros>0)
			{
				$registro2 = $obj_bd2->bd_extraer();		  
				$cor_pad=$registro2["cor"];
			}
			if($cor_pad!=""){
				$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
				$mensaje .= "Apreciado padre de familia o acudiente, <br><br>";
				$mensaje .= "Hemos recibido los documentos de ".$nom_est." ".$ape_est." para la respectiva revisión. En cuanto sean aprobados, se le notificarán los resultados de la admisión.<br><br>";
				$mensaje .= $this->confidencial;

				$asunto = 'Documentos Recibidos para Admisión';
				$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje);
			}
			
			$texto='DOCUMENTOS ENVIADOS. \\n \\n Sus documentos han sido enviados para revisión. \\n \\n Siga pendiente de su correo electrónico.';
			print "<script>alert('".$texto."')</script>";
			$pag='index';
			print "<script>window.location='inscribir.php'</script>";
		}else{
			if($err_arc!=""){
				$pag=$obj_fun->encrypt("inscripciones_documentos");
				print "<script>window.location='page.php?p=$pag&nd=".$num_doc."'</script>";
			}else{
				print "<script>window.location='inscribir.php'</script>";
			}
		}
		$obj_bd->bd_desconectar();
		$obj_bd1->bd_desconectar();
		$obj_bd2->bd_desconectar();
		return $texto;
	}

	
}
?>