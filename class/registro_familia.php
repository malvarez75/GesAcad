<?php

class registro_familia extends sources{

	function registro_familia_formulario(){
		@session_start();

		$cedenc=$_REQUEST['c'];
		$ieenc=$_REQUEST['ie'];

		$perfil="Padres de Familia";
		if(isset($_REQUEST['perfil'])){
			$perfil=$_REQUEST['perfil'];
		}

		$obj_fun= new functions();
		$ced=$obj_fun->decrypt($cedenc);
		$ie=$obj_fun->decrypt($ieenc);
		$pag=$obj_fun->encrypt("registro_familia_formulario_guardar");

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from m26t where (cod='$ie')");
		if ($obj_bd->numregistros > 0){
			$r = $obj_bd->bd_extraer();
			$nom_pla=trim($r['nom']);
		}
		if ($ced!=""){
			$obj_bd->bd_consultar("Select * from m07t where (ced='$ced') and (ins='{$_SESSION['ie']}') and (nom_usu!='') and (pas!='') and (cat='3')");
			if ($obj_bd->numregistros == 0){
				if($r['nom_usu']==""){
					$texto="
					<div id='contenedor_ingreso'>
						<div id='ingreso' style='height: 70%'>
							<div id='encabezado_login'>
								<a href='".$this->dominio."'><img class='fade' alt='{$this->nombre_plantel}' src='img/logos_".$_SESSION['ie']."/identidad.png' width='".($this->logo_width/2)."' height='".($this->logo_height/2)."' /></a>
							</div>
							<h1>Registro de $perfil</h1>
							<div id='formulario'>
								<form name='frmregistro_maestro' method='post' action='page.php?p=$pag' target='_parent'>
									<input type='hidden' id='txtie' name='txtie' value='$ie'>
									<ul>
										<li>
											<input type='text' id='txtins' name='txtins' placeholder='Plantel Educativo' value='{$nom_pla}' class='txtfield' readonly/>
										</li>
										<li>
											<input type='email' id='txtced' name='txtced' placeholder='999999999' value='{$ced}' class='txtfield' readonly/>
										</li>
										<li>
											<input type='text' id='txtnom_usu' name='txtnom_usu' placeholder='Nombre de Usuario' class='txtfield' tabindex='1' required autocomplete='off' onBlur='verificar_nombre_usuario()'/>
										</li>
										<li>
											<input type='password' id='txtpas' name='txtpas' placeholder='Password' class='txtfield' tabindex='2' required autocomplete='off'/>
										</li>
										<li>
											<input type='password' id='txtcon_pas' name='txtcon_pas' placeholder='Confirmar Password' class='txtfield' tabindex='3' required autocomplete='off'/>
										</li>
										<li><br></li>
										<li>
											<div class='center'><input type='button' name='loginbtn' id='loginbtn' class='flatbtn-blu hidemodal' value='Enviar' tabindex='4' onclick='registrar_maestro(this.id)'></div>
										</li>
									</ul>
								</form>
								<p id='text'>Atención! Mayúsculas está activado.</p>
								<script>
								var input = document.getElementById('txtpas');
								var input2 = document.getElementById('txtcon_pas');
								var text = document.getElementById('text');
								input.addEventListener('keyup', function(event) {
									if (event.getModifierState('CapsLock')) {
									    text.style.display = 'block';
									  } else {
									    text.style.display = 'none'
									  }
								});
								input2.addEventListener('keyup', function(event) {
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
				}else{
					$obj_fun= new functions();
					$texto='USTED YA SE ENCUENTRA REGISTRADO!. \\n \\n Bienvenid@, ingrese a la página de la Institución al enlace PLATAFORMA y utilice su nombre de usuario y contraseña!';				
					print "<script>window.close();</script>";
					print "<script>alert('".$texto."')</script>";
					print "<script>window.close();</script>";
					/*$pag='index';
					print "<script>alert('".$texto."')</script>";
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";*/

				}
			}else{
					$obj_fun= new functions();
					$texto='USTED YA SE ENCUENTRA REGISTRADO!!. \\n \\n Ingrese a la Plataforma y utilice su nombre de usuario y contraseña!';
					print "<script>alert('".$texto."')</script>";
					print "<script>window.close();</script>";
					/*$pag='index';
					
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";*/

			}
			return $texto;
		}else{
			$texto='Dispulpe las molestias. \\n \\n Estamos realizando una actualización a la Plataforma. Solicite a la secretaria académica un nuevo acceso para registrarse.';
			print "<script>alert('".$texto."')</script>";
			print "<script>window.close();</script>";
		}
	}

	function registro_familia_formulario_guardar(){	
		$obj_fun= new functions();
		$ie			=trim($_POST['txtie']);
		$ced		=trim($_POST['txtced']);
		$nom_usu	=trim($_POST['txtnom_usu']);
		$pas		=trim($_POST['txtpas']);

		if($ced!=""){
			$obj_bd = new data();
			$obj_bd->bd_base_gen();
			$obj_bd->bd_consultar("Select * from m07t where (ced='$ced') and (ins='{$_SESSION['ie']}') and (cat='3')");
			if ($obj_bd->numregistros == 0)
			{
				$nom_usuenc=$obj_fun->encrypt($nom_usu);
				$pasenc=$obj_fun->encrypt($pas);

				date_default_timezone_set("America/Bogota");
					
				$fec=date('Y/m/d', time());
				$hor=date('H:i', time());

				$obj_bd2 	= new data();
				$obj_bd2->bd_base_gen();

				$campos 	= "ced, nom_usu, pas, fec_reg, hor_reg, ins, cat"; 
				$valores	= "'$ced','$nom_usuenc', '$pasenc', '$fec', '$hor', '$ie','3'"; 
				$obj_bd2->bd_insertar("m07t",$campos,$valores);
					
				$texto='SE HA REGISTRADO CON ÉXITO!. \\n \\n Bienvenid@, ingrese a la página de la Institución al enlace PLATAFORMA y utilice su nombre de usuario y contraseña!';
				print "<script>alert('".$texto."')</script>";
				print "<script>window.close();</script>";
				
				$pag='index';
				print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
			}
		}else{
			$texto='Dispulpe las molestias. \\n \\n Estamos realizando una actualización a la Plataforma. Solicite a la secretaria académica un nuevo acceso para registrarse.';
			print "<script>alert('".$texto."')</script>";
			print "<script>window.close();</script>";
		}
	}

	function familia_academico(){
		$obj_fun= new functions();
		$codenc=$_REQUEST["c"];
		$cod_est = $obj_fun->decrypt($codenc);
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];
		$gru=$obj_fun->decrypt($_REQUEST["g"]);

		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());
		$ano=date('Y', time());
		$per=$this->buscar_periodo();
		@session_start();
		$pub_res_com=$_SESSION['pub_res_com'];
		
		$obj_bd1 = new data();

		$nom="";
		$obj_bd1->bd_consultar("SELECT ape_est, nom_est, gru, niv, mat FROM m10t WHERE (cod_est='$cod_est')");
		if ($obj_bd1->numregistros > 0)
		{
			$r_est = $obj_bd1->bd_extraer();
			$ape_est=($r_est['ape_est']);
			$nom_est=($r_est['nom_est']);
			$nom = $nom_est." ".$ape_est;
			$gru= $r_est['gru'];
			$nivel= $r_est['niv'];
			$mat= $r_est['mat'];
		}
		if($pub_res_com!="1"){
			$fcnpf=date('Y-m-d',strtotime($_SESSION['fcnpf_'.$per]));
			if($fec<$fcnpf){
ver_academico:			
				$obj_bd = new data();
				$obj_bd1 = new data();
				$obj_bd2 = new data();				
				$texto="<div id='encabezado' style='padding: 0px;'>
						  <h2 style='display: inline-block; width:63%;'>VALORACIONES : ".$nom."</h2>";
				if(($mat=='1')&&($_SESSION['mos_gru']=='1')){
					$texto.="
						  <h2 style='display: inline-block; width:10%;'>GRADO: ".$gru."</h2>";
				}else{
					$texto.="
						  <h2 style='display: inline-block; width:10%;'>NIVEL: ".$nivel."º</h2>";
				}
				$texto.=" <h2 style='display: inline-block; width:10%;'>PERIODO: ".$per."°</h2>
						  <h2 style='display: inline-block; width:15%;'>AÑO LECTIVO: ".$_SESSION['ano_lec']."</h2>
						</div>";

				$texto.="<div id='asignaturas_estudiante'>
							<ul><li><br></li></ul>
							<ul class='dat_val_asignatura'>
								<li style='color: #000000;'>
									<div class='col_val_asignatura' style='width: 20%;'>Desempeños:</div>
									<div class='col_val_asignatura dat_val_asignatura_des_baj' style='width: 8%;'>Bajo</div>
							  		<div class='col_val_asignatura dat_val_asignatura_des_bas' style='width: 8%;'>Básico</div>
							  		<div class='col_val_asignatura dat_val_asignatura_des_alt' style='width: 8%;'>Alto</div>
							  		<div class='col_val_asignatura dat_val_asignatura_des_sup' style='width: 8%;'>Superior</div>
						  		</li>
						  	</ul>
						  	<ul>";				
				
				$obj_bd1->bd_consultar("SELECT cod_asi, m05t.des FROM (v01t INNER JOIN m05t ON v01t.cod_asi=m05t.cod) WHERE (gru='{$gru}') and (est='1') GROUP BY cod_asi, m05t.des ORDER BY m05t.des");
				if ($obj_bd1->numregistros > 0)
				{
					$i=1;
					while ($i<=$obj_bd1->numregistros){
						$r1 = $obj_bd1->bd_extraer();
						$cod_asi=$r1[0];
						$nom_asi=$r1[1];

						$mat_fec=array();
						$mat_des=array();
						$mat_val=array();
						//miremos si la asignatura hace parte de una grupo focal en ese periodo

						$per_gru_foc = false;
						$es_gru_foc = false;
						$obj_bd->bd_consultar("SELECT cod_gru_foc FROM m49t WHERE (gru='".$gru."') and (cod_asi='$cod_asi')");
						if ($obj_bd->numregistros > 0)
						{
							$es_gru_foc = true;
							$j=1;
							while($j<=$obj_bd->numregistros)
							{
								$obj_bd2->bd_consultar("SELECT cod_est FROM m52t_".$per." WHERE (cod_est='".$cod_est."') and (cod_asi='$cod_asi')");
								if ($obj_bd2->numregistros > 0)
								{
									$per_gru_foc = true;
								}
								$j++;
							}
						}
						if((!$es_gru_foc)||($per_gru_foc)){

							$obj_bd->bd_consultar("SELECT fec_act, des, id FROM v05t WHERE (gru='".$gru."') and (cod_asi='$cod_asi') and (per='$per') ORDER BY id, fec_act");
							if ($obj_bd->numregistros > 0){
								$j=1;
							 	$can_not=0;
							 	$acu=0;
								while($j<=$obj_bd->numregistros)
								{
									$r=$obj_bd->bd_extraer();

									$obj_bd2->bd_consultar("SELECT fec, val_not FROM v10t_".$per." WHERE (cod_est='".$cod_est."') and (id_not='{$r['id']}')");
									if ($obj_bd2->numregistros > 0)
									{
										$r2=$obj_bd2->bd_extraer();
										$mat_fec[]=$r2[0];
										$mat_des[]=$r[1];
										$mat_val[]=$r2[1];
										$can_not++;
										$acu+=$r2[1];
									}else{
										if($_SESSION['ver_tod_not']=="1"){
											$mat_fec[]="";
											$mat_des[]=$r[1];
											$mat_val[]="";
										}
									}
									$j++;
								}
								if($can_not!=0){
									$acu=$obj_fun->redondear($acu/$can_not,1);
								}
								$texto.="<li>
											<div id='enc_asignatura_".$i."' class='enc_asignatura' onclick='mostrar_ocultar_val_asignatura(&quot;$i&quot;)'>
												<div style='width: 3%; display: inline-block;'><img id='flecha_asignatura_".$i."' src='img/flecha_der.png' width='10' height='10'></div>
												<div style='width: 57%; display: inline-block;'>$nom_asi</div>";
								if($_SESSION['not_por']=="1"){
									if($acu==""){
										$clase_not='';
									}else{
										if($acu<=$_SESSION['des_baj']){
											$clase_not='dat_val_asignatura_des_baj';
										}else{
											if($acu<=$_SESSION['des_bas']){
												$clase_not='dat_val_asignatura_des_bas';
											}else{
												if($acu<=$_SESSION['des_alt']){
													$clase_not='dat_val_asignatura_des_alt';
												}else{
													if($acu<=$_SESSION['des_sup']){
														$clase_not='dat_val_asignatura_des_sup';
													}
												}
											}
										}
									}
									$texto.="	<div style='width: 20%; text-align: right; display: inline-block;'>Promedio parcial</div>
												<div class='$clase_not' style='width: 5%; display: inline-block;'>";if($acu!=0){$texto.=$acu;};$texto.="</div>";
								}
								$texto.="	</div>";
								$texto.="	<div id='cont_val_asignatura_".$i."' class='cont_val_asignatura'>
										 		<div id='val_asignatura_".$i."' class='val_asignatura'>";
								$obj_bd2->bd_consultar("Select m02t.nom_pro, m02t.ape_pro, m02t.cor_pro from (v01t INNER JOIN m02t ON v01t.ced_pro=m02t.ced_pro) where (cod_asi='{$r1[0]}') and (gru='$gru') and (est='1')");
								if ($obj_bd2->numregistros > 0)
								{
									$texto.="		<ul class='enc_val_asignatura'>
														<li style='border: none;'>
															<div class='col_val_asignatura' style='width: 50%;'>Maestro</div>
															<div class='col_val_asignatura' style='width: 45%;'>Correo Electrónico</div>
														</li>
													</ul>
										  			<ul class='dat_val_asignatura'>";
									$j=1;
									while($j<=$obj_bd2->numregistros){
										$registro2 = $obj_bd2->bd_extraer();
										$nom_mae=$registro2['0']." ".$registro2['1'];
										$cor_pro=$registro2['2'];

										$texto.="		<li>
															<div class='col_val_asignatura' style='width: 50%;'>$nom_mae</div>
															<div class='col_val_asignatura' style='width: 45%;'>$cor_pro</div>
														</li>";

										$j++;
									}
									$texto.="			</ul>";
								}
								$texto.="			<ul class='enc_val_asignatura'>
														<li style='border: none;'>
															<div class='col_val_asignatura' style='width: 10%;'>Fecha</div>
															<div class='col_val_asignatura' style='width: 75%;'>Descripción</div>
															<div class='col_val_asignatura' style='width: 9%; text-align: right;'>Valoración</div>
														</li>
													</ul>
										  			<ul class='dat_val_asignatura'>";
								for($k=0;$k<count($mat_fec);$k++){ 	
									if($mat_val[$k]==""){
										$clase_not='';
									}else{
										if($mat_val[$k]<=$_SESSION['des_baj']){
											$clase_not='dat_val_asignatura_des_baj';
										}else{
											if($mat_val[$k]<=$_SESSION['des_bas']){
												$clase_not='dat_val_asignatura_des_bas';
											}else{
												if($mat_val[$k]<=$_SESSION['des_alt']){
													$clase_not='dat_val_asignatura_des_alt';
												}else{
													if($mat_val[$k]<=$_SESSION['des_sup']){
														$clase_not='dat_val_asignatura_des_sup';
													}
												}
											}
										}	
									}
									$texto.="			<li>
															<div class='col_val_asignatura' style='width: 10%;'>{$mat_fec[$k]}</div>
													  		<div class='col_val_asignatura' style='width: 75%;'>{$mat_des[$k]}</div>
													  		<div class='col_val_asignatura ".$clase_not."' style='width: 9%;'>{$mat_val[$k]}</div>
												  		</li>";
								}
								
								$texto.="			</ul>
									  				<ul class='enc_val_asignatura'>
									  					<li style='border: none;'>";
							  	if($_SESSION['not_por']==""){
							  		$texto.="				<div>Recuerde que las notas poseen un porcentaje distinto y que la definitiva podría no corresponder al promedio obtenido al sumar y dividir entre el número de notas</div>";
							  	}else{
							  		$texto.="				<div class='col_val_asignatura' style='width: 85%; text-align: right;'>Promedio PARCIAL</div>
															<div class='col_val_asignatura' style='width: 9%; text-align: right;'>$acu</div>
											";
							  	}
								$texto.="				</li>
													</ul>
												</div>
											</div>
										";
							}else{
								$texto.="<li>
											<div id='enc_asignatura_".$i."' class='enc_asignatura' onclick='mostrar_ocultar_val_asignatura(&quot;$i&quot;)'>
												<div style='width: 3%; display: inline-block;'><img id='flecha_asignatura_".$i."' src='img/flecha_der.png' width='10' height='10'></div>
												<div style='width: 57%; display: inline-block;'>$nom_asi</div>";
								if($_SESSION['not_por']=="1"){
									if($acu==""){
										$clase_not='';
									}else{
										if($acu<=$_SESSION['des_baj']){
											$clase_not='dat_val_asignatura_des_baj';
										}else{
											if($acu<=$_SESSION['des_bas']){
												$clase_not='dat_val_asignatura_des_bas';
											}else{
												if($acu<=$_SESSION['des_alt']){
													$clase_not='dat_val_asignatura_des_alt';
												}else{
													if($acu<=$_SESSION['des_sup']){
														$clase_not='dat_val_asignatura_des_sup';
													}
												}
											}
										}
									}
									$texto.="	<div style='width: 20%; text-align: right; display: inline-block;'>Promedio parcial</div>
												<div class='$clase_not' style='width: 5%; display: inline-block;'>";if($acu!=0){$texto.=$acu;};$texto.="</div>";
								}
								$texto.="	</div>";
								$texto.="	<div id='cont_val_asignatura_".$i."' class='cont_val_asignatura'>
										 		<div id='val_asignatura_".$i."' class='val_asignatura'>";
								$obj_bd2->bd_consultar("Select m02t.nom_pro, m02t.ape_pro, m02t.cor_pro from (v01t INNER JOIN m02t ON v01t.ced_pro=m02t.ced_pro) where (cod_asi='{$r1[0]}') and (gru='$gru') and (est='1')");
								if ($obj_bd2->numregistros > 0)
								{
									$texto.="		<ul class='enc_val_asignatura'>
														<li style='border: none;'>
															<div class='col_val_asignatura' style='width: 50%;'>Maestro</div>
															<div class='col_val_asignatura' style='width: 45%;'>Correo Electrónico</div>
														</li>
													</ul>
										  			<ul class='dat_val_asignatura'>";
									$j=1;
									while($j<=$obj_bd2->numregistros){
										$registro2 = $obj_bd2->bd_extraer();
										$nom_mae=$registro2['0']." ".$registro2['1'];
										$cor_pro=$registro2['2'];

										$texto.="		<li>
															<div class='col_val_asignatura' style='width: 50%;'>$nom_mae</div>
															<div class='col_val_asignatura' style='width: 45%;'>$cor_pro</div>
														</li>";

										$j++;
									}
									$texto.="		</ul>
												</div>
											</div>
										";
								}
							}
						}
						$texto.="	</li>";
						$i++;
					}
				}
				$texto.="	</ul>
						</div>";
			}else{
				if($_SESSION['cie_aca_sol_mor']=="1"){
					$mes_fin=$_SESSION['mes_pz'.$per];

					$mat_car_des=array();
					$mat_car_val=array();
					//determinar el estado de paz y salvo del estudiante
					$obj_bd = new data();
					$obj_bd->bd_base ($obj_bd->bdatos_car);
					$obj_bd1 = new data();
					$obj_bd1->bd_base ($obj_bd1->bdatos_car);

					$sql="Select * from v01t where (cp0='P') and (cp1='$cod_est') and (cp4='$ano')";
					$obj_bd1->bd_consultar($sql);
					if ($obj_bd1->numregistros>0){
						$i1=1;
						while ($i1<=$obj_bd1->numregistros){
							$registro1=$obj_bd1->bd_extraer();
							$ano_car=($registro1['cp4']);
							$mes_car=($registro1['cp5']);
							if($mes_car<=$mes_fin){
								if(($registro1['cp10'])>0){
									$mat_car_des[]="Pensión mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
									$mat_car_val[]=($registro1['cp10']);
								}else{
									if(($registro1['cp16'])>0){
										if(($registro1['cp16'])>(($registro1['cp15'])-($registro1['cp9']))){
											$mat_car_des[]="Pensión mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
											$mat_car_val[]=($registro1['cp16']);
										}
									}
								}
							}
							$i1++;
						}
					}
					
					switch ($per){
						case "1":
							$obj_bd->bd_consultar("Select * from m09t where (cp4='1')");
							break;
						case "2":
							$obj_bd->bd_consultar("Select * from m09t where (cp5='1')");
							break;
						case "3":
							$obj_bd->bd_consultar("Select * from m09t where (cp6='1')");
							break;
						case "4":
							$obj_bd->bd_consultar("Select * from m09t");
							break;
					}
					if ($obj_bd->numregistros>0){
						$i=1;
						while ($i<=$obj_bd->numregistros)
						{
							$registro=$obj_bd->bd_extraer();
							$obj_bd1->bd_consultar("Select * from v01t where (cp0='O') and (cp1='$cod_est') and (cp4='$ano') and (cp22='{$registro['cp0']}')");
							if ($obj_bd1->numregistros>0){
								$i1=1;
								while ($i1<=$obj_bd1->numregistros){
									$registro1=$obj_bd1->bd_extraer();
									$ano_car=($registro1['cp4']);
									$mes_car=($registro1['cp5']);
									if($mes_car<=$mes_fin){
										if(($registro1['cp10'])>0){
											$mat_car_des[]=($registro['cp1'])." mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
											$mat_car_val[]=($registro1['cp10']);
										}else{
											if(($registro1['cp16'])>0){
												$mat_car_des[]=($registro['cp1'])." mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
												$mat_car_val[]=($registro1['cp16']);
											}
										}
									}
									$i1++;
								}
							}
							$i++;
						}
					}		
					if (!empty($mat_car_des)){
						$texto="<article id='galeria-inicio'>
									<div class='flexslider'>
										<ul class='slides'>
											<li>";
						$per_act=$this->buscar_periodo_familia();
						if($_SESSION['des_bol']=="1"){
							if($per_act!=4){					
								$texto.="			<img src='img/cierre_ppff.jpg'/>";
							 }else{
							 	$texto.="			<img src='img/slides/resultado3.png'/>";
							}
						}else{
							$texto.="			<img src='img/cierre_ppff.jpg'/>";
						}
						$texto.="			</li>
										</ul>
									</div>
								</article>";
					}else{
						//$texto.="usted puede ver datos";
						goto ver_academico;
					}
				}else{
					$texto="<article id='galeria-inicio'>
								<div class='flexslider'>
									<ul class='slides'>
										<li>";
					$per_act=$this->buscar_periodo_familia();
					if($_SESSION['des_bol']=="1"){
						if($per_act!=4){					
							$texto.="			<img src='img/cierre_ppff.jpg'/>";
						 }else{
						 	$texto.="			<img src='img/slides/resultado3.png'/>";
						}
					}else{
						$texto.="			<img src='img/cierre_ppff.jpg'/>";
					}
					$texto.="			</li>
									</ul>
								</div>
							</article>";					
				}
			}
		}else{
			$cod=$obj_fun->decrypt($_REQUEST["c"]);
			$nom_est=$obj_fun->decrypt($_REQUEST["n"]);
			$gru=$obj_fun->decrypt($_REQUEST["g"]);
			$mat_gru=explode("-",$gru);
			$nivel=$mat_gru[0];

			$obj_fun= new functions();
			
			$tabla="v20t";

			$obj_bd = new data();
			$obj_bd->bd_consultar("SELECT * FROM ".$tabla." WHERE (cod_est='".$cod."')");
			if ($obj_bd->numregistros > 0)
			{
				$r=$obj_bd->bd_extraer();
				$id=$r['id'];
				$fra=$r['fra'];
				$obj_bd1 = new data ();
				$condicion="id='".$id."'";
				$valores="fec_con = '".$fec."', hor_con = '".$hor."'";
				$obj_bd1->bd_modificar_cond('v20t',$valores,$condicion);

				$nom_com=$r['nom_est']." ".$r['ape_est'];
				$texto .= "
				<div id='encabezado'><h2>COMISI&Oacute;N DESPU&Eacute;S DE RECUPERACIONES ".$_SESSION['ano_lec']."</h2></div>
				<div id='formulario'>
					<ul>			
						<li>
							<label for='txtnom_est'>Estudiante</label>
							<input type='text' id='txtnom_est' value='$nom_com' name='txtnom_est' required disabled='disabled'/>
						</li>
					</ul>					
				<div>
				<table>
				  <thead>
					<tr>
						<th colspan='2'>Resultado</th>
					</tr>
				  </thead>
				  <tbody>
				  	<tr>";
					if($r['pro']=="1"){
						if($r['cup']=="1"){
							if($nivel=="11"){
								$texto .= "<td><img src='img/promovido2.jpg' alt=''></td>";
							}else{
								$texto .= "<td><img src='img/promovido1.png' alt=''></td>";
							}
						}else{
							if($nivel=="11"){
								$texto .= "<td><img src='img/promovido2.jpg' alt=''></td>";
							}else{
								$texto .= "<td><img src='img/reunion2.jpg' alt=''></td>";
							}
						}
						if($r['rec']=="1"){
							$fra=$r['fra']." Fuiste promovido(a).";
						}
					}else{
						$texto .= "<td><img src='img/reunion2.jpg' alt=''></td>";
					}
				$texto .= "<td style='text-align:center; color:#000000; font-bold:true;'>{$fra}</td>
				  	</tr>
				  </tbody>
				</table>";
			}else{
				$tabla="v18t";
				$obj_bd = new data();
				$obj_bd->bd_consultar("SELECT * FROM ".$tabla." WHERE (cod_est='".$cod."')");
				if ($obj_bd->numregistros > 0)
				{
					
					$r=$obj_bd->bd_extraer();
					$id=$r['id'];

					$obj_bd1 = new data ();
					$condicion="id='".$id."'";
					$valores="fec_con = '".$fec."', hor_con = '".$hor."'";
					$obj_bd1->bd_modificar_cond('v18t',$valores,$condicion);

					$nom_com=$r['nom_est']." ".$r['ape_est'];
					$texto .= "
					<div id='encabezado'><h2>COMISI&Oacute;N DE EVALUACI&Oacute;N Y PROMOCI&Oacute;N ".$_SESSION['ano_lec']."</h2></div>
					<div id='formulario'>
						<ul>			
							<li>
								<label for='txtnom_est'>Estudiante</label>
								<input type='text' id='txtnom_est' value='$nom_com' name='txtnom_est' required disabled='disabled'/>
							</li>
						</ul>					
					<div>
					<table>
					  <thead>
						<tr>
							<th colspan='2'>Resultado</th>
						</tr>
					  </thead>
					  <tbody>
					  	<tr>";
					if($r['rec']=="1"){
						$texto .= "<td><img src='img/recuperar2.png' alt=''></td>";
					}else{
						if($r['pro']=="1"){
							if($r['cup']=="1"){
								if($nivel=="11"){
									$texto .= "<td><img src='img/promovido2.jpg' alt=''></td>";
								}else{
									$texto .= "<td><img src='img/promovido1.png' alt=''></td>";
								}
							}else{
								if($nivel=="11"){
									$texto .= "<td><img src='img/promovido2.jpg' alt=''></td>";
								}else{
									$texto .= "<td><img src='img/reunion2.jpg' alt=''></td>";
								}
							}
						}else{
							$texto .= "<td><img src='img/reunion2.jpg' alt=''></td>";
						}
					}
					$texto .= "<td style='text-align:center; color:#000000; font-bold:true;'>{$r['fra']}</td>
					  	</tr>
					  </tbody>
					</table>
					";
				}
			}
		}
		
		return $texto;
	}

	function familia_academico_condensado(){
		$obj_fun= new functions();
		$codenc=$_REQUEST["c"];
		$cod_est = $obj_fun->decrypt($codenc);
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];
		$gru=$obj_fun->decrypt($_REQUEST["g"]);

		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());
		$ano=date('Y', time());
		$per=$this->buscar_periodo();
		@session_start();
		$pub_res_com=$_SESSION['pub_res_com'];
		
		$obj_bd1 = new data();

		$nom="";
		$per_ini = 1;
		$obj_bd1->bd_consultar("SELECT ape_est, nom_est, per_pro_ant, mat, niv FROM m10t WHERE (cod_est='$cod_est')","no");
		if ($obj_bd1->numregistros > 0)
		{
			$r_est = $obj_bd1->bd_extraer();
			$ape_est=($r_est['ape_est']);
			$nom_est=($r_est['nom_est']);
			$nom = $nom_est." ".$ape_est;
			$per_pro_ant=$r_est['per_pro_ant'];
			$per_ini = $per_pro_ant + 1;
			$nivel=($r_est['niv']);
			$mat=($r_est['mat']);
		}
		$g1=explode("-", $gru);

		$cie_asi='';
		$obj_bd1->bd_consultar("SELECT * FROM m08t WHERE (gru='".$gru."') and (per='".$per."')","no");
		if ($obj_bd1->numregistros > 0)
		{
			$r_cie = $obj_bd1->bd_extraer();
			$cie_asi=$r_cie['rea_cie_asi'];
		}

		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();
		$obj_bd1->bd_consultar("SELECT * from m27t WHERE (niv='{$g1[0]}')","no");
		if ($obj_bd1->numregistros > 0)
		{
			$registro1 = $obj_bd1->bd_extraer();
			$val=$registro1['val'];
			$val_niv=$val;
			if($val>=0){
				$niv=$val;
			}else{
				$niv="_".abs($val);
			}
		}
		$fcnpf=date('Y-m-d',strtotime($_SESSION['fcnpf_'.$per]));
		if($fec<$fcnpf){
			if($_SESSION['ver_con_deu']=="1"){
ver_condensado_academico:
				$obj_bd = new data();
				$obj_bd1 = new data();
				$obj_bd2 = new data();				
				$texto="<div id='encabezado' style='padding: 0px;'>
						  <h2 style='display: inline-block; width:63%;'>VALORACIONES ACUMULADAS: ".$nom."</h2>";
				if(($mat=="1")&&($_SESSION['mos_gru']=='1')){
					$texto.="
						  <h2 style='display: inline-block; width:10%;'>GRADO: ".$gru."</h2>";
				}else{
					$texto.="
						  <h2 style='display: inline-block; width:10%;'>NIVEL: ".$nivel."º</h2>";

				}
				$texto.=" <h2 style='display: inline-block; width:10%;'>PERIODO: ".$per."°</h2>
						  <h2 style='display: inline-block; width:15%;'>AÑO LECTIVO: ".$_SESSION['ano_lec']."</h2>
						</div>";

				$texto.="<div id='listado'>
							<ul><li><br></li></ul>
							<ul class='dat_val_asignatura'>
								<li style='color: #000000;'>
									<div class='col_val_asignatura' style='width: 45%;'></div>
									<div class='col_val_asignatura dat_val_asignatura_des_baj' style='width: 10%;'>Bajo</div>
							  		<div class='col_val_asignatura dat_val_asignatura_des_bas' style='width: 10%;'>Básico</div>
							  		<div class='col_val_asignatura dat_val_asignatura_des_alt' style='width: 10%;'>Alto</div>
							  		<div class='col_val_asignatura dat_val_asignatura_des_sup' style='width: 10%;'>Superior</div>
						  		</li>
						  	</ul>
						  	<ul>
						  		<li>
									<div id='col1' style='width:45%'><h4>Asignatura<br>-</h4></div>";
				for($i=$per_ini;$i<$per;$i++){
					$texto.="		<div id='col2' style='width:10%'><h4>$i º <br>Finalizado</h4></div>";
				}
				$texto.="		<div id='col2' style='width:10%'><h4>$i º <br>En curso</h4></div>";
				$texto.="			<div id='col2' style='width:10%'><h4>Acumulado<br>-</h4></div>
								</li>";				
				$fondo=false;
				$obj_bd1->bd_consultar("SELECT * FROM m05t WHERE n".$niv."!=0 ORDER BY des","no");
				if ($obj_bd1->numregistros > 0)
				{
					$j=1;
					while ($j<=$obj_bd1->numregistros){
						$r1 = $obj_bd1->bd_extraer();
						$cod_asi=$r1['cod'];
						$nom_asi=$r1['des'];

						$mat_val_asi=array();
						$imp_not=0;
						for($i=$per_ini;$i<$per;$i++){
							$mat_val_asi[$i]=0;
							$obj_bd2->bd_consultar("Select val_not from v16t_".$i." where (cod_asi='$cod_asi') and (cod_est='$cod_est')","no");
							if($obj_bd2->numregistros>0){
								$registro4 = $obj_bd2->bd_extraer();
								if($registro4["val_not"]!="0"){
									$mat_val_asi[$i]=$registro4["val_not"];
									$imp_not=1;
								}
							}
						}
						$obj_bd2->bd_consultar("Select val_not from v16t_".$i." where (cod_asi='$cod_asi') and (cod_est='$cod_est')","no");
						if(($obj_bd2->numregistros>0)&&($cie_asi=='1')){
							$registro4 = $obj_bd2->bd_extraer();
							if($registro4["val_not"]!="0"){
								$mat_val_asi[$i]=$registro4["val_not"];
								$imp_not=1;
							}
						}else{
							$mat_val_asi[$i]=0;
							$can_not=0;
						 	$acu=0;
						 	$tpor=0;
						 	$obj_bd2->bd_consultar("SELECT fec, val_not, id_not FROM v10t_".$i." WHERE (cod_est='".$cod_est."') and (cod_asi='$cod_asi')","no");
							if ($obj_bd2->numregistros > 0){
								$k=0;
								while($k<$obj_bd2->numregistros){
									$r2=$obj_bd2->bd_extraer();
									if($_SESSION['not_por']==""){
										$obj_bd->bd_consultar("SELECT por FROM v05t WHERE (id='".$r2['id_not']."')","no");
										if ($obj_bd->numregistros > 0){
											$r_v05t=$obj_bd->bd_extraer();
											$por = $r_v05t['por'];
											if($por!=0){
												$acu+= $r2[1]*$por/100;
												$tpor+=$por;
											}
										}
									}else{
										$can_not++;
										$acu+=$r2[1];
									}
									$k++;
								}
							}
							if($_SESSION['not_por']==""){
								if($tpor!=0){$mat_val_asi[$i]=$obj_fun->redondear($acu/($tpor/100),1);}else{$mat_val_asi[$i]=0;} //$acu.", ".$tpor.", ".
							}else{
								if($can_not!=0){
									$mat_val_asi[$i]=$obj_fun->redondear($acu/$can_not,1);
								}
							}
						}
						if($imp_not==1){
							$texto.="<li>
									 	<div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							
											<div style='width: 45%; display: inline-block; text-align:left;'>$nom_asi</div>";
							$tot_not=0;
							$sum_not=0;
							for($i=$per_ini;$i<=$per;$i++){
								if($mat_val_asi[$i]==""){
									$clase_not='';
								}else{
									$tot_not++;
									$sum_not+=$mat_val_asi[$i];
									if($mat_val_asi[$i]<=$_SESSION['des_baj']){
										$clase_not='dat_val_asignatura_des_baj';
									}else{
										if($mat_val_asi[$i]<=$_SESSION['des_bas']){
											$clase_not='dat_val_asignatura_des_bas';
										}else{
											if($mat_val_asi[$i]<=$_SESSION['des_alt']){
												$clase_not='dat_val_asignatura_des_alt';
											}else{
												if($mat_val_asi[$i]<=$_SESSION['des_sup']){
													$clase_not='dat_val_asignatura_des_sup';
												}
											}
										}
									}
								}
								$texto.="	<div class='$clase_not' style='width: 10%; display: inline-block;'>";if($mat_val_asi[$i]!=0){$texto.=$mat_val_asi[$i];};$texto.="</div>";
							}
							if($tot_not==0){
								$clase_not='';
								$pro_ano=0;
							}else{
								$pro_ano=$obj_fun->redondear($sum_not/$tot_not,1);
								if($pro_ano<=$_SESSION['des_baj']){
									$clase_not='dat_val_asignatura_des_baj';
								}else{
									if($pro_ano<=$_SESSION['des_bas']){
										$clase_not='dat_val_asignatura_des_bas';
									}else{
										if($pro_ano<=$_SESSION['des_alt']){
											$clase_not='dat_val_asignatura_des_alt';
										}else{
											if($pro_ano<=$_SESSION['des_sup']){
												$clase_not='dat_val_asignatura_des_sup';
											}
										}
									}
								}
							}
							$texto.="		<div class='$clase_not' style='width: 10%; display: inline-block;'>";if($pro_ano!=0){$texto.=$pro_ano;};$texto.="</div>";
							$texto.="	</div>
									</li>";
							$fondo=!$fondo;
						}
						$j++;
					}
				}
				$texto.="	</ul>
						</div>";
			}else{
				$mes_fin=$_SESSION['mes_pz'.($per-1)];

				$mat_car_des=array();
				$mat_car_val=array();
				//determinar el estado de paz y salvo del estudiante
				$obj_bd = new data();
				$obj_bd->bd_base ($obj_bd->bdatos_car);
				$obj_bd1 = new data();
				$obj_bd1->bd_base ($obj_bd1->bdatos_car);

				$sql="Select * from v01t where (cp0='P') and (cp1='$cod_est') and (cp4='$ano')";
				$obj_bd1->bd_consultar($sql);
				if ($obj_bd1->numregistros>0){
					$i1=1;
					while ($i1<=$obj_bd1->numregistros){
						$registro1=$obj_bd1->bd_extraer();
						$ano_car=($registro1['cp4']);
						$mes_car=($registro1['cp5']);
						if($mes_car<=$mes_fin){
							if(($registro1['cp10'])>0){
								$mat_car_des[]="Pensión mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
								$mat_car_val[]=($registro1['cp10']);
							}else{
								if(($registro1['cp16'])>0){
									if(($registro1['cp16'])>(($registro1['cp15'])-($registro1['cp9']))){
										$mat_car_des[]="Pensión mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
										$mat_car_val[]=($registro1['cp16']);
									}
								}
							}
						}
						$i1++;
					}
				}
				switch ($per){
					case "1":
						$obj_bd->bd_consultar("Select * from m09t where (cp4='1')");
						break;
					case "2":
						$obj_bd->bd_consultar("Select * from m09t where (cp5='1')");
						break;
					case "3":
						$obj_bd->bd_consultar("Select * from m09t where (cp6='1')");
						break;
					case "4":
						$obj_bd->bd_consultar("Select * from m09t");
						break;
				}
				if ($obj_bd->numregistros>0){
					$i=1;
					while ($i<=$obj_bd->numregistros)
					{
						$registro=$obj_bd->bd_extraer();
						$obj_bd1->bd_consultar("Select * from v01t where (cp0='O') and (cp1='$cod_est') and (cp4='$ano') and (cp22='{$registro['cp0']}')");
						if ($obj_bd1->numregistros>0){
							$i1=1;
							while ($i1<=$obj_bd1->numregistros){
								$registro1=$obj_bd1->bd_extraer();
								$ano_car=($registro1['cp4']);
								$mes_car=($registro1['cp5']);
								if($mes_car<=$mes_fin){
									if(($registro1['cp10'])>0){
										$mat_car_des[]=($registro['cp1'])." mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
										$mat_car_val[]=($registro1['cp10']);
									}else{
										if(($registro1['cp16'])>0){
											$mat_car_des[]=($registro['cp1'])." mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
											$mat_car_val[]=($registro1['cp16']);
										}
									}
								}
								$i1++;
							}
						}
						$i++;
					}
				}		
				if (!empty($mat_car_des)){
					$texto.="<div id='encabezado'><h2>Apreciada Familia</h2></div>
						 <p style='color:#000;'><br>Recuerde que para ver el condensado académico debe estar a paz y salvo hasta el mes de ".$obj_fun->mes_texto($mes_fin)."</p>";
				}else{
					//$texto.="usted puede ver datos";
					goto ver_condensado_academico;
				}
			}
		}else{
			if($_SESSION['cie_aca_sol_mor']=="1"){
				$mes_fin=$_SESSION['mes_pz'.$per];

				$mat_car_des=array();
				$mat_car_val=array();
				//determinar el estado de paz y salvo del estudiante
				$obj_bd = new data();
				$obj_bd->bd_base ($obj_bd->bdatos_car);
				$obj_bd1 = new data();
				$obj_bd1->bd_base ($obj_bd1->bdatos_car);

				$sql="Select * from v01t where (cp0='P') and (cp1='$cod_est') and (cp4='$ano')";
				$obj_bd1->bd_consultar($sql);
				if ($obj_bd1->numregistros>0){
					$i1=1;
					while ($i1<=$obj_bd1->numregistros){
						$registro1=$obj_bd1->bd_extraer();
						$ano_car=($registro1['cp4']);
						$mes_car=($registro1['cp5']);
						if($mes_car<=$mes_fin){
							if(($registro1['cp10'])>0){
								$mat_car_des[]="Pensión mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
								$mat_car_val[]=($registro1['cp10']);
							}else{
								if(($registro1['cp16'])>0){
									if(($registro1['cp16'])>(($registro1['cp15'])-($registro1['cp9']))){
										$mat_car_des[]="Pensión mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
										$mat_car_val[]=($registro1['cp16']);
									}
								}
							}
						}
						$i1++;
					}
				}
				
				switch ($per){
					case "1":
						$obj_bd->bd_consultar("Select * from m09t where (cp4='1')");
						break;
					case "2":
						$obj_bd->bd_consultar("Select * from m09t where (cp5='1')");
						break;
					case "3":
						$obj_bd->bd_consultar("Select * from m09t where (cp6='1')");
						break;
					case "4":
						$obj_bd->bd_consultar("Select * from m09t");
						break;
				}
				if ($obj_bd->numregistros>0){
					$i=1;
					while ($i<=$obj_bd->numregistros)
					{
						$registro=$obj_bd->bd_extraer();
						$obj_bd1->bd_consultar("Select * from v01t where (cp0='O') and (cp1='$cod_est') and (cp4='$ano') and (cp22='{$registro['cp0']}')");
						if ($obj_bd1->numregistros>0){
							$i1=1;
							while ($i1<=$obj_bd1->numregistros){
								$registro1=$obj_bd1->bd_extraer();
								$ano_car=($registro1['cp4']);
								$mes_car=($registro1['cp5']);
								if($mes_car<=$mes_fin){
									if(($registro1['cp10'])>0){
										$mat_car_des[]=($registro['cp1'])." mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
										$mat_car_val[]=($registro1['cp10']);
									}else{
										if(($registro1['cp16'])>0){
											$mat_car_des[]=($registro['cp1'])." mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
											$mat_car_val[]=($registro1['cp16']);
										}
									}
								}
								$i1++;
							}
						}
						$i++;
					}
				}		
				if (!empty($mat_car_des)){
					$texto="<article id='galeria-inicio'>
								<div class='flexslider'>
									<ul class='slides'>
										<li>";
					$per_act=$this->buscar_periodo_familia();
					if($_SESSION['des_bol']=="1"){
						if($per_act!=4){					
							$texto.="			<img src='img/cierre_ppff.jpg'/>";
						 }else{
						 	$texto.="			<img src='img/slides/resultado3.png'/>";
						}
					}else{
						$texto.="			<img src='img/cierre_ppff.jpg'/>";
					}
					$texto.="			</li>
									</ul>
								</div>
							</article>";
				}else{
					//$texto.="usted puede ver datos";
					goto ver_condensado_academico;
				}
			}else{
				$texto="<article id='galeria-inicio'>
							<div class='flexslider'>
								<ul class='slides'>
									<li>";
				$per_act=$this->buscar_periodo_familia();
				if($_SESSION['des_bol']=="1"){
					if($per_act!=4){					
						$texto.="			<img src='img/cierre_ppff.jpg'/>";
					 }else{
					 	$texto.="			<img src='img/slides/resultado3.png'/>";
					}
				}else{
					$texto.="			<img src='img/cierre_ppff.jpg'/>";
				}
				$texto.="			</li>
								</ul>
							</div>
						</article>";					
			}
		}					
		return $texto;
	}

	function familia_cartera_anterior(){
		
		$obj_fun= new functions();
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];
		$texto="<div id='encabezado'><h2>CARTERA DE ESTUDIANTE</h2></div>";

		$texto.="<div id='menu_formulario'>
					<ul>
						<li><a href='page.php?p=".$obj_fun->encrypt('familia_cartera_pendiente')."&c=$codenc&n=$nomenc&g=$graenc&a=$cod_asi'>Cartera Pendiente</a></li>
						<li><a href='page.php?p=".$obj_fun->encrypt('familia_cartera_pagos')."&c=$codenc&n=$nomenc&g=$graenc&a=$cod_asi'>Pagos Realizados</a></li>
					</ul>
				</div>";
		return $texto;
	}

	function familia_cartera_pendiente(){
		$obj_fun= new functions();
		@session_start();
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];

		$per=$this->buscar_periodo();

		$cod_est=$obj_fun->decrypt($_REQUEST["c"]);
		$nom_est=$obj_fun->decrypt($_REQUEST["n"]);
		$gra=$obj_fun->decrypt($_REQUEST["g"]);
		$asi=$obj_fun->decrypt($_REQUEST["a"]);	

		$pag3="pdf_".$_SESSION['ie']."/inf_fac_pen.php";
		$pag4="pdf/inf_cer_paz_sal.php";

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$ano=date('Y', time());
		$mes=date('m', time());

		$mat_car_des=array();
		$mat_car_ven=array();
		$mat_car_val=array();
		$mat_car_val_cr=array();
		$mat_car_pag=array();
		$mat_car_id=array();
		$num_pen_pen=0;
		$texto .= "
		<div id='encabezado'><h2>CARTERA PENDIENTE DE PAGO</h2></div>
		<div id='formulario'>
			<ul>
				<li>
					<label for='txtnom_est'>Estudiante</label>
					<input type='text' id='txtnom_est' value='$nom_est' name='txtnom_est' required disabled='disabled'/>
				</li>			
				<li>
					<label for='txtasi2'>Fecha y Hora del Reporte</label>
					<input type='text' id='txtasi2' value='$fec $hor' name='txtasi2' required disabled='disabled'/>
				</li>
			";
		//determinar el estado de paz y salvo del estudiante
		$obj_bd1 = new data();
		$obj_bd1->bd_base($obj_bd1->bdatos_car);
		$obj_bd = new data();
		$obj_bd->bd_base ($obj_bd->bdatos_car);
		$i1=0;
		$sql="Select * from v01t where (cp0!='M') and (cp1='$cod_est') and ((cp10<>'0') or (cp16<>'0')) and (cp32='0') order by cp4, cp5";
		$obj_bd1->bd_consultar($sql);
		if ($obj_bd1->numregistros>0){
			$i1=1;
			while ($i1<=$obj_bd1->numregistros){
				$registro1=$obj_bd1->bd_extraer();
				$ano_car=($registro1['cp4']);
				$mes_car=($registro1['cp5']);
				if($registro1['cp0']=='P'){
					if($ano_car<$ano){
						if(($registro1['cp10'])>0){
							$mat_car_des[]="Pensión mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
							$mat_car_val[]=($registro1['cp10']);
							$mat_car_val_cr[]=($registro1['cp16']);
							$mat_car_ven[]=($registro1['cp11']);
							$mat_car_pag[]=($registro1['cp23']);
							$mat_car_id[]=$registro1['id'];
							$num_pen_pen++;
						}else{
							if(($registro1['cp16'])>0){
								if(($registro1['cp16'])>(($registro1['cp15'])-($registro1['cp9']))){
									$mat_car_des[]="Pensión mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
								}else{
									$mat_car_des[]="Sanción pendiente de pago mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
								}
								$mat_car_val[]=($registro1['cp16']);
								$mat_car_val_cr[]=($registro1['cp16']);
								$mat_car_ven[]=($registro1['cp11']);
								$mat_car_pag[]=($registro1['cp23']);
								$mat_car_id[]=$registro1['id'];
								$num_pen_pen++;
							}
						}
					}else{
						if($mes>=$mes_car){
							if(($registro1['cp10'])>0){
								$mat_car_des[]="Pensión mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
								$mat_car_val[]=($registro1['cp10']);
								$mat_car_val_cr[]=($registro1['cp16']);
								$mat_car_ven[]=($registro1['cp11']);
								$mat_car_pag[]=($registro1['cp23']);
								$mat_car_id[]=$registro1['id'];
								$num_pen_pen++;
							}else{
								if(($registro1['cp16'])>0){
									if(($registro1['cp16'])>(($registro1['cp15'])-($registro1['cp9']))){
										$mat_car_des[]="Pensión mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
									}else{
										$mat_car_des[]="Sanción pendiente de pago mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
									}	
									$mat_car_val[]=($registro1['cp16']);
									$mat_car_val_cr[]=($registro1['cp16']);
									$mat_car_ven[]=($registro1['cp11']);
									$mat_car_pag[]=($registro1['cp23']);
									$mat_car_id[]=$registro1['id'];
									$num_pen_pen++;								
								}
							}
						}
					}
				}else{
					if($ano_car<$ano){
						$obj_bd->bd_consultar("Select * from m09t where (cp0='{$registro1['cp22']}')");
						if ($obj_bd->numregistros>0){
							$i=1;
							while ($i<=$obj_bd->numregistros)
							{
								$registro=$obj_bd->bd_extraer();
								if(($registro1['cp10'])>0){
									$mat_car_des[]=($registro['cp1'])." mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
									$mat_car_val[]=($registro1['cp10']);
									$mat_car_val_cr[]=($registro1['cp16']);
									$mat_car_ven[]=($registro1['cp11']);
									$mat_car_pag[]=($registro1['cp23']);
									$mat_car_id[]=$registro1['id'];
								}else{
									if(($registro1['cp16'])>0){
										$mat_car_des[]=($registro['cp1'])." mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
										$mat_car_val[]=($registro1['cp16']);
										$mat_car_val_cr[]=($registro1['cp16']);
										$mat_car_ven[]=($registro1['cp11']);
										$mat_car_pag[]=($registro1['cp23']);
										$mat_car_id[]=$registro1['id'];
									}
								}
								$i++;
							}
						}
					}else{
						if($mes>=$mes_car){
							$obj_bd->bd_consultar("Select * from m09t where (cp0='{$registro1['cp22']}')");
							if ($obj_bd->numregistros>0){
								$i=1;
								while ($i<=$obj_bd->numregistros)
								{
									$registro=$obj_bd->bd_extraer();
									if(($registro1['cp10'])>0){
										$mat_car_des[]=($registro['cp1'])." mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
										$mat_car_val[]=($registro1['cp10']);
										$mat_car_val_cr[]=($registro1['cp16']);
										$mat_car_ven[]=($registro1['cp11']);
										$mat_car_pag[]=($registro1['cp23']);
										$mat_car_id[]=$registro1['id'];
									}else{
										if(($registro1['cp16'])>0){
											$mat_car_des[]=($registro['cp1'])." mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
											$mat_car_val[]=($registro1['cp16']);
											$mat_car_val_cr[]=($registro1['cp16']);
											$mat_car_ven[]=($registro1['cp11']);
											$mat_car_pag[]=($registro1['cp23']);
											$mat_car_id[]=$registro1['id'];
										}
									}
									$i++;
								}
							}
						}
					}
				}
				$i1++;
			}
		}
		
		if(empty($mat_car_des)){
			$cp=$cod_est.";";
			/*$texto.="
				<li>
					<label for='txtasi2'>Paz y Salvo:</label>
					<button type='button' class='bot_for' id='imprimir' onclick='abrir_ventana(&quot;$pag4&quot;,&quot;$cp&quot;)'><i class='fas fa-print'></i> Generar Paz y Salvo</button>
				</li>";*/
			$sql="Select * from v01t where (cp0='M') and (cp1='$cod_est') and ((cp10<>'0') or (cp16<>'0'))";
			$obj_bd1->bd_consultar($sql);
			if ($obj_bd1->numregistros>0){
				$i1=1;
				while ($i1<=$obj_bd1->numregistros){
					$registro1=$obj_bd1->bd_extraer();
					$ano_car=($registro1['cp4']);
					$mes_car=($registro1['cp5']);
					if($mes>=$mes_car){
						if(($registro1['cp10'])>0){
							$mat_car_des[]="Matrícula año ".$ano_car;
							$mat_car_val[]=($registro1['cp10']);
							$mat_car_val_cr[]=($registro1['cp16']);
							$mat_car_ven[]=($registro1['cp11']);
							$mat_car_pag[]=($registro1['cp23']);
							$mat_car_id[]=$registro1['id'];
							$num_pen_pen++;
						}else{
							if(($registro1['cp16'])>0){
								if(($registro1['cp16'])>(($registro1['cp15'])-($registro1['cp9']))){
									$mat_car_des[]="Matrícula Año ".$ano_car;
									$mat_car_val[]=($registro1['cp16']);
									$mat_car_val_cr[]=($registro1['cp16']);
									$mat_car_ven[]=($registro1['cp11']);
									$mat_car_pag[]=($registro1['cp23']);
									$mat_car_id[]=$registro1['id'];
									$num_pen_pen++;
								}
							}
						}
					}
					$i1++;
				}
			}
		}			
		
		
		
		if (empty($mat_car_des)){
			
			$texto.="
				<li><br></li>
				<li>
					<div id='encabezado' style='text-align: center;'><h2>A LA FECHA SE ENCUENTRA A PAZ Y SALVO</h2></div>
				</li>	
			</ul>
		</div>
			";
		}else{
			$texto.="
			</ul>
		</div>
			
		<div id='tabla'>
			<table class='styled-table'>
			  <thead>
				<tr>
				  	<th>Vencimiento</th>
					<th>Descripción</th>
					<th>Valor</th>
					<th></th>
				</tr>
			  </thead>
			  <tbody>";
			 	for($i=0;$i<count($mat_car_des);$i++){
			 		$p_t=trim(substr($mat_car_des[$i],0,8));			  
					$texto.="<tr>
							<td>{$mat_car_ven[$i]}</td>
					  		<td>{$mat_car_des[$i]}</td>
					  		<td style='text-align: right;'>".number_format($mat_car_val[$i], 0, '.', ',')."</td>
					  		<td style='vertical-align: middle;'>";
					$ano_fac=date("Y",strtotime($mat_car_ven[$i]));
					$mes_fac=date("m",strtotime($mat_car_ven[$i]));
					$cp=$ano_fac.";".$_REQUEST["c"].";".$mes_fac.";".$mat_car_id[$i];
					if($ano==$ano_fac){
						if(($mes==$mes_fac)){//if($_SESSION['nom_usu']=='mauro42'){
							if($p_t=="Pensión"){
								if($num_pen_pen==1){
									if($fec>$mat_car_ven[$i]){
										if($mat_car_val_cr[$i]>$mat_car_val[$i]){
											$texto.="+ Sanción";
										}
									}									
									$texto.="<button type='button' class='bot_for' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'><i class='fas fa-money-check-alt'></i> Cupón de Pago</button>";
								}else{
									//esto es nuevo
									if($fec>$mat_car_ven[$i]){
										if($mat_car_val_cr[$i]>$mat_car_val[$i]){
											$texto.="+ Sanción";
										}
									}
									if($_SESSION['per_fac_ven']=="1"){
										if($i==0){
											$texto.="<button type='button' class='bot_for' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'><i class='fas fa-money-check-alt'></i> Cupón de Pago</button>";
										}else{
											if($_SESSION['per_una_fac']=="1"){
												$texto.="<button type='button' class='bot_for' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'><i class='fas fa-money-check-alt'></i> Cupón de Pago</button>";
											}
										}
									}else{
										if($num_pen_pen<=3){
											if($i<=1){
												$texto.="<button type='button' class='bot_for' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'><i class='fas fa-money-check-alt'></i> Cupón de Pago</button>";
											}
										}
									}
								}					
							}else{
								$texto.="<button type='button' class='bot_for' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'><i class='fas fa-money-check-alt'></i> Cupón de Pago</button>";
							}
						}else{
							if($p_t=="Pensión"){
								if($mat_car_val_cr[$i]>$mat_car_val[$i]){
									$texto.="+ Sanción";
								}
							}
							if($_SESSION['per_fac_ven']=="1"){
								if($i==0){
									$texto.="<button type='button' class='bot_for' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'><i class='fas fa-money-check-alt'></i> Cupón de Pago</button>";
								}else{
									if($_SESSION['per_una_fac']=="1"){
										$texto.="<button type='button' class='bot_for' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'><i class='fas fa-money-check-alt'></i> Cupón de Pago</button>";
									}
								}
							}else{
								if($num_pen_pen<=3){
									if($i<=1){
										$texto.="<button type='button' class='bot_for' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'><i class='fas fa-money-check-alt'></i> Cupón de Pago</button>";
									}
								}
							}
						}
					}else{
						if($mat_car_val_cr[$i]>$mat_car_val[$i]){
							$texto.="+ Sanción";
						}
						if($_SESSION['per_fac_ven']=="1"){
							if($i==0){
								$texto.="<button type='button' class='bot_for' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'><i class='fas fa-money-check-alt'></i> Cupón de Pago</button>";
							}else{
								if($_SESSION['per_una_fac']=="1"){
									$texto.="<button type='button' class='bot_for' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'><i class='fas fa-money-check-alt'></i> Cupón de Pago</button>";
								}
							}
						}else{
							if($num_pen_pen<=3){
								if($i<=1){
									$texto.="<button type='button' class='bot_for' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'><i class='fas fa-money-check-alt'></i> Cupón de Pago</button>";
									
								}
							}
						}
					}
					if($_SESSION['link_pse']!=""){
						$texto.="<button type='button' class='bot_for' id='btnpse' title='Pagos PSE' onclick='abrir_pagina(&quot;".$_SESSION['link_pse']."&quot;)'><img src='img/logo_pse.png' height='30' width='30'></button>";
					}
					if($_SESSION['link_ban']!=""){
						$texto.="<button type='button' class='bot_for' id='btnban' title='Banca Electrónica' onclick='abrir_pagina(&quot;".$_SESSION['link_ban']."&quot;)'><img src='img/logos_".$_SESSION['ie']."/logo_ban.jpg' height='30' width='30'></button>";
					}
					$texto.="</td>
							 </tr>";
			  	}
			$texto.="<tr>
				  	<th colspan='4'>Recuerde que las pensiones vencidas pueden generar sanción por extemporaneidad, dicho valor sólo será calculado en el momento de realizar su pago.</th>
				  	 </tr>";
			$texto.="</tbody>
					</table>
					
				</div>";
		}
		return $texto;
	}

	function familia_cartera_pendiente2(){
		$texto="<img src='img/nueva_plataforma.png' height='100%'>";
		return $texto;
	}

	function familia_cartera_PSE(){
		$obj_fun= new functions();
		@session_start();
		$ced =$_SESSION['ced'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];

		$per=$this->buscar_periodo();

		$cod_est=$obj_fun->decrypt($_REQUEST["c"]);
		$nom_est=$obj_fun->decrypt($_REQUEST["n"]);
		$gra=$obj_fun->decrypt($_REQUEST["g"]);	

		$pag3="pdf_".$_SESSION['ie']."/inf_fac_pen.php";
		$pag4=$obj_fun->encrypt("familia_cartera_PSE_paz_sal");
		$pag5=$obj_fun->encrypt("familia_cartera_PSE_pagos");
		
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$ano=date('Y', time());
		$mes=date('m', time());

		$hor_cre=date('H:i', time());
		$fec_cre=date('Y-m-d', time());
		$ano_cre=date('Y', time())-2000;
		$mes=date('m', time());
		$dia=date('d', time());
		$hora=date('H', time());
		$min=date('i', time());

		//buscar los estudiantes de los cuales el usuario es el padre de familia o el responsable económico
		$mat_cod_est=array();
		$mat_ape_est=array();
		$mat_nom_est=array();
		$mat_tot_est=array();
		$mat_gru_est=array();
		$mat_est_nue=array();
		$mat_est_adm=array();

		$obj_est = new data();
		$obj_est->bd_consultar("Select m10t.ape_est, m10t.nom_est, m11t.cod_est, m10t.gru, m10t.nue, m10t.adm from (m10t inner join m11t on m10t.cod_est=m11t.cod_est) where (m11t.ced='$ced') and (m10t.can='') and ((m10t.nue='') or ((m10t.nue='1') and (m10t.adm='1')))");
		if ($obj_est->numregistros>0){
			$i=1;
			while ($i<=$obj_est->numregistros){
				$reg_est=$obj_est->bd_extraer();
				$cod_est2=trim($reg_est['2']);
				if(array_search($cod_est2, $mat_cod_est)===false){
					$mat_cod_est[]=$cod_est2;
					$mat_ape_est[]=$reg_est['0'];
					$mat_nom_est[]=$reg_est['1'];
					$mat_gru_est[]=$reg_est['3'];
					$mat_est_nue[]=$reg_est['4'];
					$mat_est_adm[]=$reg_est['5'];
				}
				$i++;
			}
		}
		$obj_est->bd_consultar("Select m10t.ape_est, m10t.nom_est, m11t.cod_est, m10t.gru, m10t.nue, m10t.adm from (m10t inner join m11t on m10t.cod_est=m11t.cod_est) where (m11t.ced_con_adi='$ced') and (m10t.can='') and ((m10t.nue='') or ((m10t.nue='1') and (m10t.adm='1')))");
		if ($obj_est->numregistros>0){
			$i=1;
			while ($i<=$obj_est->numregistros){
				$reg_est=$obj_est->bd_extraer();
				$cod_est2=trim($reg_est['2']);
				if(array_search($cod_est2, $mat_cod_est)===false){
					$mat_cod_est[]=$cod_est2;
					$mat_ape_est[]=$reg_est['0'];
					$mat_nom_est[]=$reg_est['1'];
					$mat_gru_est[]=$reg_est['3'];
					$mat_est_nue[]=$reg_est['4'];
					$mat_est_adm[]=$reg_est['5'];
				}
				$i++;
			}
		}
		$obj_est->bd_consultar("Select m10t.ape_est, m10t.nom_est, m12t.cod_est, m10t.gru, m10t.nue, m10t.adm from (m10t inner join m12t on m10t.cod_est=m12t.cod_est) where (m12t.ced='$ced') and (m10t.can='') and ((m10t.nue='') or ((m10t.nue='1') and (m10t.adm='1')))");
		if ($obj_est->numregistros>0){
			$i=1;
			while ($i<=$obj_est->numregistros){
				$reg_est=$obj_est->bd_extraer();
				$cod_est2=trim($reg_est['2']);
				if(array_search($cod_est2, $mat_cod_est)===false){
					$mat_cod_est[]=$cod_est2;
					$mat_ape_est[]=$reg_est['0'];
					$mat_nom_est[]=$reg_est['1'];
					$mat_gru_est[]=$reg_est['3'];
					$mat_est_nue[]=$reg_est['4'];
					$mat_est_adm[]=$reg_est['5'];
				}
				$i++;
			}
		}
		$obj_est->bd_consultar("Select m10t.ape_est, m10t.nom_est, m13t.cod_est, m10t.gru, m10t.nue, m10t.adm from (m10t inner join m13t on m10t.cod_est=m13t.cod_est) where (m13t.ced='$ced') and (m10t.can='') and ((m10t.nue='') or ((m10t.nue='1') and (m10t.adm='1')))");
		if ($obj_est->numregistros>0){
			$i=1;
			while ($i<=$obj_est->numregistros){
				$reg_est=$obj_est->bd_extraer();
				$cod_est2=trim($reg_est['2']);
				if(array_search($cod_est2, $mat_cod_est)===false){
					$mat_cod_est[]=$cod_est2;
					$mat_ape_est[]=$reg_est['0'];
					$mat_nom_est[]=$reg_est['1'];
					$mat_gru_est[]=$reg_est['3'];
					$mat_est_nue[]=$reg_est['4'];
					$mat_est_adm[]=$reg_est['5'];
				}
				$i++;
			}
		}

		$obj_est = new data();
		$obj_est->bd_base($obj_est->bdatos_pacad.($ano+1),$_SESSION['ie']);
		$obj_est->bd_consultar("Select m10t.ape_est, m10t.nom_est, m11t.cod_est, m10t.gru, m10t.nue, m10t.adm from (m10t inner join m11t on m10t.cod_est=m11t.cod_est) where (m11t.ced='$ced') and (m10t.can='') and ((m10t.nue='') or ((m10t.nue='1') and (m10t.adm='1')))");
		if ($obj_est->numregistros>0){
			$i=1;
			while ($i<=$obj_est->numregistros){
				$reg_est=$obj_est->bd_extraer();
				$cod_est2=trim($reg_est['2']);
				if(array_search($cod_est2, $mat_cod_est)===false){
					$mat_cod_est[]=$cod_est2;
					$mat_ape_est[]=$reg_est['0'];
					$mat_nom_est[]=$reg_est['1'];
					$mat_gru_est[]=$reg_est['3'];
					$mat_est_nue[]=$reg_est['4'];
					$mat_est_adm[]=$reg_est['5'];
				}
				$i++;
			}
		}
		$obj_est->bd_consultar("Select m10t.ape_est, m10t.nom_est, m11t.cod_est, m10t.gru, m10t.nue, m10t.adm from (m10t inner join m11t on m10t.cod_est=m11t.cod_est) where (m11t.ced_con_adi='$ced') and (m10t.can='') and ((m10t.nue='') or ((m10t.nue='1') and (m10t.adm='1')))");
		if ($obj_est->numregistros>0){
			$i=1;
			while ($i<=$obj_est->numregistros){
				$reg_est=$obj_est->bd_extraer();
				$cod_est2=trim($reg_est['2']);
				if(array_search($cod_est2, $mat_cod_est)===false){
					$mat_cod_est[]=$cod_est2;
					$mat_ape_est[]=$reg_est['0'];
					$mat_nom_est[]=$reg_est['1'];
					$mat_gru_est[]=$reg_est['3'];
					$mat_est_nue[]=$reg_est['4'];
					$mat_est_adm[]=$reg_est['5'];
				}
				$i++;
			}
		}
		$obj_est->bd_consultar("Select m10t.ape_est, m10t.nom_est, m12t.cod_est, m10t.gru, m10t.nue, m10t.adm from (m10t inner join m12t on m10t.cod_est=m12t.cod_est) where (m12t.ced='$ced') and (m10t.can='') and ((m10t.nue='') or ((m10t.nue='1') and (m10t.adm='1')))");
		if ($obj_est->numregistros>0){
			$i=1;
			while ($i<=$obj_est->numregistros){
				$reg_est=$obj_est->bd_extraer();
				$cod_est2=trim($reg_est['2']);
				if(array_search($cod_est2, $mat_cod_est)===false){
					$mat_cod_est[]=$cod_est2;
					$mat_ape_est[]=$reg_est['0'];
					$mat_nom_est[]=$reg_est['1'];
					$mat_gru_est[]=$reg_est['3'];
					$mat_est_nue[]=$reg_est['4'];
					$mat_est_adm[]=$reg_est['5'];
				}
				$i++;
			}
		}
		$obj_est->bd_consultar("Select m10t.ape_est, m10t.nom_est, m13t.cod_est, m10t.gru, m10t.nue, m10t.adm from (m10t inner join m13t on m10t.cod_est=m13t.cod_est) where (m13t.ced='$ced') and (m10t.can='') and ((m10t.nue='') or ((m10t.nue='1') and (m10t.adm='1')))");
		if ($obj_est->numregistros>0){
			$i=1;
			while ($i<=$obj_est->numregistros){
				$reg_est=$obj_est->bd_extraer();
				$cod_est2=trim($reg_est['2']);
				if(array_search($cod_est2, $mat_cod_est)===false){
					$mat_cod_est[]=$cod_est2;
					$mat_ape_est[]=$reg_est['0'];
					$mat_nom_est[]=$reg_est['1'];
					$mat_gru_est[]=$reg_est['3'];
					$mat_est_nue[]=$reg_est['4'];
					$mat_est_adm[]=$reg_est['5'];
				}
				$i++;
			}
		}
		$can_pen=0;
		$can_ini=0;
		$obj_est = new data();
		for($i=0;$i<count($mat_cod_est);$i++){
			$sql="Select v44t.num_ref, v44t.est_pag, v44t.fec, v44t.hor, v44t.est from (v44t inner join v45t on v44t.num_ref=v45t.num_ref) where (v45t.cod_est='".trim($mat_cod_est[$i])."') and (v44t.est='0')";
			$obj_est->bd_consultar("Select v44t.num_ref, v44t.est_pag, v44t.fec, v44t.hor, v44t.est from (v44t inner join v45t on v44t.num_ref=v45t.num_ref) where (v45t.cod_est='".trim($mat_cod_est[$i])."') and (v44t.est='0')");
			if ($obj_est->numregistros>0){
				$i_pag=0;
				while($i_pag<$obj_est->numregistros){
					$reg_est=$obj_est->bd_extraer();
					$id_pag = $reg_est[0];
					$est_pag = $reg_est[1];
					$est = $reg_est[4];
					switch ($_SESSION['nom_pas_pag']) {
						case '1':
							//paymentez
							break;
						case '2':
						    //wompi
							if($est_pag=='PENDING'){
								$can_pen++;					
							}
							break;				
						case '3':
							//Zona de Pagos
							if($est_pag!='888'){
								if(($est_pag=='999')||($est_pag=='4001')){
									$can_pen++;					
								}
							}
							break;
						case '4':
							//epayco
							if(($est=='3')||($est=='8')){
								$can_pen++;					
							}else{
								if($est=='0'){
									$can_ini++;					
								}
							}
							break;
					}
					$i_pag++;
				}				
			}
		}
		switch ($_SESSION['nom_pas_pag']) {
			case '1':
				//paymentez
				$nom_img = "pse.png";
				$cp=$mat_car_id[0].";".$mat_car_ven[0].";".$mat_car_des[0].";".$mat_car_val[0].";".$_SESSION['link_pse'];
						$pag_ws="ws/SendRequest/index.php?cp=".$cp;
				break;
			case '2':
			    //wompi
				$nom_img = "wompi.png";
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
				//Zona de Pagos
				$nom_img = "zonapagos.png";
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
				$pag_ws="ws_zp/SendRequest/index.php";
				break;
			case '4':
				//epayco
				$nom_img = "epayco.png";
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
				$pag_ws="ws_epayco/SendRequest/index.php?ins=0";
				break;
		}
		if($can_ini>0){
			$texto.="<div><img src='img/".$nom_img."' height='60' id='btnpse' class='enlace_pse'></div><div style='background-color: rgba(219,219,219,0.9);border-radius:10px;color:#000000;text-align: justify; padding: 10px;'>Apreciado cliente, en este momento su última transacción se encuentra <font color='Red'>INICIADA</font> pero aún no ha finalizado; el tiempo de respuesta por parte de la pasarela de pagos puede ser hasta de una hora. Si desea mayor información sobre el estado actual de su operación puede comunicarse a nuestras líneas de atención al cliente ".$this->direccion2." o enviar un correo electrónico a ".$this->ema_car.".</div>";
		}else{
			if($can_pen==0){
				
				$num_pen_pen=0;

				$obj_bd = new data();
				$obj_bd->bd_base($obj_bd->bdatos_car);
				$obj_bd1 = new data();
				$obj_bd1->bd_base($obj_bd1->bdatos_car);

				$dia_lim=0;
				$obj_bd->bd_consultar("Select * from m10t");
				if($obj_bd->numregistros>0){
					$registro = $obj_bd->bd_extraer();
					$dia_lim = $registro['cp0'];
					$fec_lim = date("Y-m-d",strtotime($ano."-".$mes."-".$dia_lim));
				}
				$texto= "
				<form name='frmws' action='".$pag_ws."' method='post'>
					<input type='hidden' name='txtced' id='txtced' value='".$_SESSION['ced']."'>
					<input type='hidden' name='txtema' id='txtema' value='".$_SESSION['ema']."'>
					<input type='hidden' name='txtnom' id='txtnom' value='".$obj_fun->quitar_tildes($_SESSION['nom'])."'>
					<input type='hidden' name='txtape' id='txtape' value='".$obj_fun->quitar_tildes($_SESSION['ape'])."'>
					<input type='hidden' name='txttip_doc' id='txttip_doc' value='".$_SESSION['tip_doc']."'>
					<input type='hidden' name='txtcel' id='txtcel' value='".$_SESSION['cel']."'>
					<div id='encabezado'><h2>CARTERA PENDIENTE DE PAGO</h2></div>
					<div id='formulario'>
						<div>
							<ul style='vertical-align: middle;'>
								<li class='li_pse w-10'>
									<button type='button' class='bot_for' style='padding:5px; font-size: 1.1em;' id='btnver_pagos' onclick='ver_pagos_familia(&quot;$pag5&quot;,&quot;".$_REQUEST["c"]."&quot;,&quot;".$_REQUEST["n"]."&quot;,&quot;".$_REQUEST["g"]."&quot;)'>Ver Historial de Pagos</button>
								</li>
								<li class='li_pse w-30'>
									<label for='txtasi2'>Fecha y Hora</label>
									<input type='text' id='txtasi2' value='$fec $hor' name='txtasi2' required disabled='disabled'/>
								</li>
								<li class='li_pse w-40'>
									<label style='width: 60%; text-align:right;' for='txttot_pag'>Seleccionado para Pagar $</label>
									<input style='width: 38%;' type='text' id='txttot_pag2' value='0' name='txttot_pag2' disabled='disabled'/>
									<input type='hidden' id='txttot_pag' value='0' name='txttot_pag'/>
								</li>
								<li class='li_pse w-15'>
									<button type='button' class='bot_for' style='padding:0px;' id='btnpagar_pse' onclick='pago_pse(this.form, this.id)'><img src='img/logo_pse.png' height='60' id='btnpse' class='enlace_pse'></button>
								</li>
							</ul>
						</div>
					</div>
				";
				for($i=0;$i<count($mat_cod_est);$i++) {
					$mos_pz = 1;
					$cod_enc = $obj_fun->encrypt($mat_cod_est[$i]);
					//determinar el estado de paz y salvo del estudiante
					$texto.= "
					<div id='asignaturas_estudiante'>
						<ul>
							<li>
								<div id='enc_asignatura_".($i+1)."' class='enc_asignatura' style='background:#C8C8C8;' onclick='mostrar_ocultar_val_asignatura(&quot;".($i+1)."&quot;)'>
									<div style='width: 3%; display: inline-block;'>
										<img id='flecha_asignatura_".($i+1)."' src='img/flecha_der.png' width='10' height='10'>
									</div>
									<div style='width: 92%; display: inline-block;'>
										".$mat_nom_est[$i]." ".$mat_ape_est[$i]."
									</div>
								</div>
								<div  class='contenedor_pse_cartera'>
								<input type='hidden' name='txtgru_".$i."' id='txtgru_".$i."' value='".$mat_gru_est[$i]."'>
				  				<input type='hidden' name='txtcod_est_".$i."' id='txtcod_est_".$i."' value='".$mat_cod_est[$i]."'>
				  				<input type='hidden' name='txtnom_est_".$i."' id='txtnom_est_".$i."' value='".$mat_nom_est[$i]." ".$mat_ape_est[$i]."'>
				  				<input type='hidden' name='txtest_nue_".$i."' id='txtest_nue_".$i."' value='".$mat_est_nue[$i]."'>";
					$mat_tot_est[$i]=0;
					$i1=0;
					$sql="Select * from v01t where (cp1='{$mat_cod_est[$i]}') and ((cp10<>'0') or (cp16<>'0')) order by cp11";
					$obj_bd1->bd_consultar($sql);
					$texto.="	<div id='pensiones_pendientes_".$i."' class='pse_cartera'>
									<div id='pen_cont_val_asignatura_act_".($i+1)."' class='cont_val_asignatura'>
										<div id='pen_val_asignatura_".($i+1)."' class='val_asignatura'>
											<ul class='enc_val_asignatura'>
												<li style='border: none;'>
													<div class='col_val_asignatura' style='width: 15%;'>Vence</div>
													<div class='col_val_asignatura' style='width: 45%;'>Pensiones / Matrícula</div>
													<div class='col_val_asignatura' style='width: 20%; text-align: right;'>Valor</div>
													<div class='col_val_asignatura' style='width: 10%; text-align: center;'>Pagar</div>
													<div class='col_val_asignatura' style='width: 5%; text-align: center;'><i class='fas fa-print'></i></div>
												</li>
											</ul>
									  		<ul class='dat_val_asignatura' id='dat_pen_val_asignatura_".$i."'>";
					$j=0;
					$acu=0;
					$ult_mes_pen=0;
					if ($obj_bd1->numregistros>0){
						$i1=1;
						$tiene_otros=false;
						while ($i1<=$obj_bd1->numregistros){
							$registro1=$obj_bd1->bd_extraer();
							$tipo=($registro1['cp0']);
							$ano_car=($registro1['cp4']);
							$mes_car=($registro1['cp5']);
							$mat_cod_otr=$registro1['cp22'];

							$fec_lim = ($registro1['cp11']);

							$abo="";
							$inc_pen="1";
							if($tipo=="P"){
								if($ano_car>$ano){
									goto seguir;
								}else{
									if(($mes<$mes_car)&&($ano_car==$ano)){
										goto seguir;
									}
								}
							
								$mat_car_des="Pensión mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
								$mat_cod_otr="";
							}else{
								if($tipo=="M"){
									if($mat_est_nue[$i]=='1'){
										if($_SESSION['obl_adm_mat']=='1'){
											if($mat_est_adm[$i]!='1'){
												goto seguir;
											}
										}
									}
									$mat_car_des="Matrícula año ".$ano_car;
									$mat_cod_otr="";
								}else{
									$obj_bd->bd_consultar("Select * from m09t where (cp0='{$registro1['cp22']}')");
									if ($obj_bd->numregistros>0){
										$registro=$obj_bd->bd_extraer();
										$mat_car_des=($registro['cp1'])." mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
										$abo = $registro['cp22'];
										$inc_pen = $registro['cp23'];
									}
								}
							}
							if($inc_pen=='1'){
								if($tipo=="O"){
									$tiene_otros=true;
								}
								$mat_car_id=$registro1['id'];
								$mat_car_tip=($registro1['cp0']);
								$mat_car_ano=($registro1['cp4']);
								$mat_car_mes=($registro1['cp5']);
								$mat_car_ven=($registro1['cp11']);
								$mat_car_pag=($registro1['cp23']);

								$mat_car_otr_det=array();

								if($tipo=="P"){
									if($ano_car<$ano){
										if(($registro1['cp16'])>0){
											if(($registro1['cp10'])==0){
												$mat_car_des="Sanción mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
											}else{
												if(($registro1['cp7'])==0){
													$mat_car_pen=($registro1['cp10']);
													$mat_car_otr=0;
													$mat_car_san=($registro1['cp15']-$registro1['cp9']);  //faltaría calcular el número de meses para el Calasanz
												}else{
													$tot_otr=0;
													$obj_bd->bd_consultar("Select * from v21t where (cp0='{$registro1['id']}') and (cp3!='0') order by id","no");
													if ($obj_bd->numregistros>0){
														$j1=0;
														while($j1<$obj_bd->numregistros){
															$registro=$obj_bd->bd_extraer();
															$mat_car_otr_det[0][]=$registro['cp1'];
															$mat_car_otr_det[1][]=$registro['cp2'];
															$mat_car_otr_det[2][]=$registro['cp3'];
															$mat_car_otr_det[3][]=$registro['cp8'];

															$tot_otr+=$registro['cp3'];
															$j1++;									
														}
													}
													$tot_pen=($registro1['cp10']-$tot_otr);
													$mat_car_pen=$tot_pen;
													$mat_car_otr=$tot_otr;
													$mat_car_san=($registro1['cp15']-$registro1['cp9']);  //faltaría calcular el número de meses para el Calasanz
												}
												$mat_car_val=($registro1['cp16']);
												$mat_car_val_cr=($registro1['cp16']);
												$mat_tot_est[$i]+=($registro1['cp16']);
											}
											$num_pen_pen++;
										}
									}else{
										if($mes>=$mes_car){
											if(($registro1['cp10'])>0){
												if($fec<=$fec_lim){
													if(($registro1['cp7'])==0){
														$mat_car_pen=($registro1['cp10']);
														$mat_car_otr=0;
														$mat_car_san=0;
													}else{
														$tot_otr=0;
														$obj_bd->bd_consultar("Select * from v21t where (cp0='{$registro1['id']}') and (cp3!='0') order by id","no");
														if ($obj_bd->numregistros>0){
															$j1=0;
															while($j1<$obj_bd->numregistros){
																$registro=$obj_bd->bd_extraer();
																$mat_car_otr_det[0][]=$registro['cp1'];
																$mat_car_otr_det[1][]=$registro['cp2'];
																$mat_car_otr_det[2][]=$registro['cp3'];
																$mat_car_otr_det[3][]=$registro['cp8'];

																$tot_otr+=$registro['cp3'];
																$j1++;									
															}
														}
														$tot_pen=($registro1['cp10']-$tot_otr);
														$mat_car_pen=$tot_pen;
														$mat_car_otr=$tot_otr;
														$mat_car_san=0;
													}
													$mat_car_val=($registro1['cp10']);
													$mat_tot_est[$i]+=($registro1['cp10']);
												}else{
													if(($registro1['cp7'])==0){
														$mat_car_pen=($registro1['cp10']);
														$mat_car_otr=0;
														$mat_car_san=($registro1['cp15']-$registro1['cp9']);  //faltaría calcular el número de meses para el Calasanz
													}else{
														$tot_otr=0;
														$obj_bd->bd_consultar("Select * from v21t where (cp0='{$registro1['id']}') and (cp3!='0') order by id","no");
														if ($obj_bd->numregistros>0){
															$j1=0;
															while($j1<$obj_bd->numregistros){
																$registro=$obj_bd->bd_extraer();
																$mat_car_otr_det[0][]=$registro['cp1'];
																$mat_car_otr_det[1][]=$registro['cp2'];
																$mat_car_otr_det[2][]=$registro['cp3'];
																$mat_car_otr_det[3][]=$registro['cp8'];

																$tot_otr+=$registro['cp3'];
																$j1++;									
															}
														}
														$tot_pen=($registro1['cp10']-$tot_otr);
														$mat_car_pen=$tot_pen;
														$mat_car_otr=$tot_otr;
														$mat_car_san=($registro1['cp15']-$registro1['cp9']); //faltaría calcular el número de meses para el Calasanz
													}
													$mat_car_val=($registro1['cp16']);  //faltaría calcular el número de meses para el Calasanz
													$mat_tot_est[$i]+=($registro1['cp16']);  //faltaría calcular el número de meses para el Calasanz
												}
												$mat_car_val_cr=($registro1['cp16']);  //faltaría calcular el número de meses para el Calasanz
												$num_pen_pen++;
											}else{
												if(($registro1['cp16'])>0){
													$mat_car_des="Sanción mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
													if(($registro1['cp7'])==0){
														$mat_car_pen=($registro1['cp10']);
														$mat_car_otr=0;
														$mat_car_san=($registro1['cp15']-$registro1['cp9']); 
													}else{
														$tot_otr=0;
														$obj_bd->bd_consultar("Select * from v21t where (cp0='{$registro1['id']}') and (cp3!='0') order by id","no");
														if ($obj_bd->numregistros>0){
															$j1=0;
															while($j1<$obj_bd->numregistros){
																$registro=$obj_bd->bd_extraer();
																$mat_car_otr_det[0][]=$registro['cp1'];
																$mat_car_otr_det[1][]=$registro['cp2'];
																$mat_car_otr_det[2][]=$registro['cp3'];
																$mat_car_otr_det[3][]=$registro['cp8'];

																$tot_otr+=$registro['cp3'];
																$j1++;									
															}
														}
														$tot_pen=($registro1['cp10']-$tot_otr);
														$mat_car_pen=$tot_pen;
														$mat_car_otr=$tot_otr;
														$mat_car_san=($registro1['cp15']-$registro1['cp9']);
													}
													$mat_car_val=($registro1['cp16']);
													$mat_car_val_cr=($registro1['cp16']);
													$mat_tot_est[$i]+=($registro1['cp16']);
													$num_pen_pen++;
												}
											}
										}
									}
								}else{
									if($tipo=="M"){
										//matricula
										if($mat_est_nue[$i]=="1"){
											if(($registro1['cp10'])>0){
												if(($registro1['cp7'])==0){
													$mat_car_pen=($registro1['cp10']);
													$mat_car_otr=0;
													$mat_car_san=0;
												}else{
													$tot_otr=0;
													$obj_bd->bd_consultar("Select * from v24t where (cp0='{$registro1['id']}') and (cp3!='0') order by id");
													if ($obj_bd->numregistros>0){
														$j1=0;
														while($j1<$obj_bd->numregistros){
															$registro=$obj_bd->bd_extraer();
															$mat_car_otr_det[0][]=$registro['cp1'];
															$mat_car_otr_det[1][]=$registro['cp2'];
															$mat_car_otr_det[2][]=$registro['cp3'];
															$mat_car_otr_det[3][]=$registro['cp8'];

															$tot_otr+=$registro['cp3'];
															$j1++;									
														}
													}
													$tot_pen=($registro1['cp10']-$tot_otr);
													$mat_car_pen=$tot_pen;
													$mat_car_otr=$tot_otr;
													$mat_car_san=0;
												}
												$mat_car_val=($registro1['cp10']);
												$mat_car_val_cr=($registro1['cp16']);
												
												$mat_tot_est[$i]+=($registro1['cp10']);
												$num_pen_pen++;
											}
										}else{
											if($fec>$registro1['cp11']){
												if(($registro1['cp16'])>0){
													if(($registro1['cp7'])==0){
														$mat_car_pen=($registro1['cp10']);
														$mat_car_otr=0;
														$mat_car_san=($registro1['cp15']-$registro1['cp9']);
													}else{
														$tot_otr=0;
														$obj_bd->bd_consultar("Select * from v24t where (cp0='{$registro1['id']}') and (cp3!='0') order by id");
														if ($obj_bd->numregistros>0){
															$j1=0;
															while($j1<$obj_bd->numregistros){
																$registro=$obj_bd->bd_extraer();
																$mat_car_otr_det[0][]=$registro['cp1'];
																$mat_car_otr_det[1][]=$registro['cp2'];
																$mat_car_otr_det[2][]=$registro['cp3'];
																$mat_car_otr_det[3][]=$registro['cp8'];

																$tot_otr+=$registro['cp3'];
																$j1++;									
															}
														}
														$tot_pen=($registro1['cp10']-$tot_otr);
														$mat_car_pen=$tot_pen;
														$mat_car_otr=$tot_otr;
														$mat_car_san=($registro1['cp15']-$registro1['cp9']);
													}
													$mat_car_val=($registro1['cp16']);
													$mat_car_val_cr=($registro1['cp16']);
													$mat_tot_est[$i]+=($registro1['cp16']);
													$num_pen_pen++;
												}
											}else{
												if(($registro1['cp10'])>0){
													if(($registro1['cp7'])==0){
														$mat_car_pen=($registro1['cp10']);
														$mat_car_otr=0;
														$mat_car_san=0;
													}else{
														$tot_otr=0;
														$obj_bd->bd_consultar("Select * from v24t where (cp0='{$registro1['id']}') and (cp3!='0') order by id");
														if ($obj_bd->numregistros>0){
															$j1=0;
															while($j1<$obj_bd->numregistros){
																$registro=$obj_bd->bd_extraer();
																$mat_car_otr_det[0][]=$registro['cp1'];
																$mat_car_otr_det[1][]=$registro['cp2'];
																$mat_car_otr_det[2][]=$registro['cp3'];
																$mat_car_otr_det[3][]=$registro['cp8'];

																$tot_otr+=$registro['cp3'];
																$j1++;									
															}
														}
														$tot_pen=($registro1['cp10']-$tot_otr);
														$mat_car_pen=$tot_pen;
														$mat_car_otr=$tot_otr;
														$mat_car_san=0;
													}
													$mat_car_val=($registro1['cp10']);
													$mat_car_val_cr=($registro1['cp16']);
													
													$mat_tot_est[$i]+=($registro1['cp10']);
													$num_pen_pen++;
												}
											}
										}
									}else{
										if($ano_car<$ano){
											if(($registro1['cp16'])>0){
												if(($registro1['cp10'])==0){
													$mat_car_des="Sanción mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
												}else{
													$mat_car_pen=($registro1['cp10']);
													$mat_car_otr=0;
													$mat_car_san=($registro1['cp15']-$registro1['cp9']);
													
													$mat_car_val=($registro1['cp16']);
													$mat_car_val_cr=($registro1['cp16']);
													$mat_tot_est[$i]+=($registro1['cp16']);
												}
												$num_pen_pen++;
											}
										}else{
											if($mes>=$mes_car){
												if(($registro1['cp10'])>0){
													if($fec<=$fec_lim){
														$mat_car_pen=($registro1['cp10']);
														$mat_car_otr=0;
														$mat_car_san=0;											
														$mat_car_val=($registro1['cp10']);
														$mat_tot_est[$i]+=($registro1['cp10']);
													}else{
														$mat_car_pen=($registro1['cp10']);
														$mat_car_otr=0;
														$mat_car_san=($registro1['cp15']-$registro1['cp9']);  //faltaría calcular el número de meses para el Calasanz
														
														$mat_car_val=($registro1['cp16']);  //faltaría calcular el número de meses para el Calasanz
														$mat_tot_est[$i]+=($registro1['cp16']);  //faltaría calcular el número de meses para el Calasanz
													}
													$mat_car_val_cr=($registro1['cp16']);  //faltaría calcular el número de meses para el Calasanz
													$num_pen_pen++;
												}else{
													if(($registro1['cp16'])>0){
														$mat_car_des="Sanción mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
														$mat_car_pen=($registro1['cp10']);
														$mat_car_otr=0;
														$mat_car_san=($registro1['cp15']-$registro1['cp9']); 
													
														$mat_car_val=($registro1['cp16']);
														$mat_car_val_cr=($registro1['cp16']);
														$mat_tot_est[$i]+=($registro1['cp16']);
														$num_pen_pen++;
													}
												}
											}
										}
									}
								}
								$ano_fac=date("Y",strtotime($mat_car_ven));
								$mes_fac=date("m",strtotime($mat_car_ven));
						  		$cp=$ano_fac.";".$obj_fun->encrypt($mat_cod_est[$i]).";".$mat_car_mes.";".$mat_car_id;
						  	
						  		$ult_mes_pen=$mat_car_mes;
						  		$mos_pz=0;
								$texto.="			<li>
										  				<input type='hidden' name='txt_pen_id_".$i."_".$j."' id='txt_pen_id_".$i."_".$j."' value='".$mat_car_id."'>
										  				<input type='hidden' name='txt_pen_tip_".$i."_".$j."' id='txt_pen_tip_".$i."_".$j."' value='".$mat_car_tip."'>
										  				<input type='hidden' name='txt_pen_ano_".$i."_".$j."' id='txt_pen_ano_".$i."_".$j."' value='".$mat_car_ano."'>
										  				<input type='hidden' name='txt_pen_mes_".$i."_".$j."' id='txt_pen_mes_".$i."_".$j."' value='".$mat_car_mes."'>
										  				<input type='hidden' name='txt_pen_val_".$i."_".$j."' id='txt_pen_val_".$i."_".$j."' value='".$mat_car_val."'>
										  				<input type='hidden' name='txt_pen_val_pen_".$i."_".$j."' id='txt_pen_val_pen_".$i."_".$j."' value='".$mat_car_pen."'>
										  				<input type='hidden' name='txt_pen_val_otr_".$i."_".$j."' id='txt_pen_val_otr_".$i."_".$j."' value='".$mat_car_otr."'>
										  				<input type='hidden' name='txt_pen_val_san_".$i."_".$j."' id='txt_pen_val_san_".$i."_".$j."' value='".$mat_car_san."'>
										  				<input type='hidden' name='txt_pen_cod_otr_".$i."_".$j."' id='txt_pen_cod_otr_".$i."_".$j."' value='".$mat_cod_otr."'>
										  				
										  				<input type='hidden' name='txt_pen_ant_".$i."_".$j."' id='txt_pen_ant_".$i."_".$j."' value=''>
										  				<input type='hidden' name='txt_pen_cre_cue_".$i."_".$j."' id='txt_pen_cre_cue_".$i."_".$j."' value=''>
										  				<input type='hidden' name='txt_pen_des_".$i."_".$j."' id='txt_pen_des_".$i."_".$j."' value='".$obj_fun->quitar_tildes($mat_car_des)."'>";
								$k=0;
								for($k=0;$k<count($mat_car_otr_det[0]);$k++){
										$texto.="		<input type='hidden' name='txtcod_otr_det_".$i."_".$j."_".$k."' id='txtcod_otr_det_".$i."_".$j."_".$k."' value='".$mat_car_otr_det[0][$k]."'>
														<input type='hidden' name='txtdes_otr_det_".$i."_".$j."_".$k."' id='txtdes_otr_det_".$i."_".$j."_".$k."' value='".$mat_car_otr_det[1][$k]."'>
														<input type='hidden' name='txtsal_otr_det_".$i."_".$j."_".$k."' id='txtsal_otr_det_".$i."_".$j."_".$k."' value='".$mat_car_otr_det[2][$k]."'>
														<input type='hidden' name='txtval_otr_det_".$i."_".$j."_".$k."' id='txtval_otr_det_".$i."_".$j."_".$k."' value='".$mat_car_otr_det[3][$k]."'>
											";
								}
								$texto.="				<input type='hidden' name='txtcan_det_".$i."_".$j."' id='txtcan_det_".$i."_".$j."' value='$k'>
														<div class='col_val_asignatura' style='width: 15%;'>{$mat_car_ven}</div>
												  		<div class='col_val_asignatura' style='width: 45%;'>{$mat_car_des}</div>";
								if($abo==""){
									$texto.="	  		<div class='col_val_asignatura' id='div_pen_val_".$i."_".$j."' data-saldo='".$mat_car_val."' style='width: 20%; text-align: right;'>".number_format($mat_car_val, 0, '.', ',')."</div>";
								}else{
									$texto.="	  		<div class='col_val_asignatura' style='width: 20%; text-align: right;'>
															<input id='div_pen_val_".$i."_".$j."' style='width: 100%;text-align:right;' data-saldo='".$mat_car_val."' type='text' value='".$mat_car_val."'  onKeyDown='return solo_numeros(event)' onChange='validar_saldo_menor(&quot;".$i."_".$j."&quot;,&quot;_pen_&quot;)'>
														</div>";
								}
								$texto.="		  		<div class='col_val_asignatura' style='width: 10%; text-align: center;'>
												  			<input type='checkbox' name='chk_pen_pag_".$i."_".$j."' id='chk_pen_pag_".$i."_".$j."' value='1' onChange='verificar_cuentas_familia(this.id,&quot;_pen_&quot;)'/><label for='chk_pen_pag_".$i."_".$j."' id='lblchk_pen_pag_".$i."_".$j."' ><span></span></label>
												  		</div>";
								if($mat_car_tip!="M"){
									if(($tipo=='O')||($tiene_otros==false)){		  		
										$texto.="		<div class='col_val_asignatura' style='width: 5%; text-align: center;'><button type='button' class='bot_for' style='padding:5px; font-size: 0.9em;' title='Imprimir Cupón de Pago' id='_pen_imprimir_".$i."_".$j."' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'><i class='fas fa-print'></i></button></div>";
									}
								}else{
									if(($mat_car_tip=="M")&&($j==0)){		  		
										$texto.="		<div class='col_val_asignatura' style='width: 5%; text-align: center;'><button type='button' class='bot_for' style='padding:5px; font-size: 0.9em;' title='Imprimir Cupón de Pago' id='_pen_imprimir_".$i."_".$j."' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'><i class='fas fa-print'></i></button></div>";
									}else{
										$texto.="		<div class='col_val_asignatura' style='width: 5%; text-align: center;' title='Para imprimir esta Cupón de Pago debe estar a paz y salvo. Puede pagar por PSE'></div>";
									}
								}
								$texto.="			</li>";
								$acu+=$mat_car_val;
								$j++;
							}
seguir:
							$i1++;
							
						}
					}	
					$texto.="				</ul>
											<ul class='enc_val_asignatura'>
											  	<li style='border: none;'>
											  		<div class='col_val_asignatura' style='width: 20%;'><button type='button' class='bot_for' id='btnant_pen_".$i."' style='padding: 5px;' onclick='anticipo_crear(this.id,&quot;$i&quot;,&quot;".$mat_gru_est[$i]."&quot;,&quot;".$mat_cod_est[$i]."&quot;,&quot;".$mat_nom_est[$i]." ".$mat_ape_est[$i]."&quot;,&quot;".$pag3."&quot;,&quot;".$cod_enc."&quot;,&quot;".$mat_est_nue[$i]."&quot;,&quot;_pen_&quot;)'><i class='fa fa-plus fa-fw'></i> Anticipo</button></div>
											  		<div class='col_val_asignatura' style='width: 45%; text-align: right;'>Subtotal</div>
													<div class='col_val_asignatura' style='width: 15%; text-align: right;' id='div_pen_sub_".$i."'>".number_format($acu, 0, '.', ',')."</div>";
					$texto.="					</li>
											</ul>
										</div>
									</div>";					
					

					$texto.="		<input type='hidden' name='txt_pen_can_".$i."' id='txt_pen_can_".$i."' value='$j'>
									<input type='hidden' name='txt_pen_ult_mes_".$i."' id='txt_pen_ult_mes_".$i."' value='$ult_mes_pen'>";
					$texto.="	</div>";
					$mat_tot_est[$i]=0;
					$i1=0;
					$sql="Select * from v01t where (cp0='O') and (cp1='{$mat_cod_est[$i]}') and ((cp10<>'0') or (cp16<>'0')) order by cp4, cp5";
					$obj_bd1->bd_consultar($sql);
					$texto.="	<div id='otros_pendientes_".$i."' class='pse_cartera'>";
					$texto.="	<div id='otros_cont_val_asignatura_act_".($i+1)."' class='cont_val_asignatura'>
									<div id='otros_val_asignatura_".($i+1)."' class='val_asignatura'>
										<ul class='enc_val_asignatura'>
											<li style='border: none;'>
												<div class='col_val_asignatura' style='width: 15%;'>Vence</div>
												<div class='col_val_asignatura' style='width: 40%;'>Otros Conceptos</div>
												<div class='col_val_asignatura' style='width: 25%; text-align: right;'>Valor</div>
												<div class='col_val_asignatura' style='width: 10%; text-align: center;'>Pagar</div>
												<div class='col_val_asignatura' style='width: 5%; text-align: center;'><i class='fas fa-print'></i></div>
											</li>
										</ul>
								  		<ul class='dat_val_asignatura' id='dat_otros_val_asignatura_".$i."'>";
					$j=0;
					$acu=0;
					$ult_mes_otros=0;
					if ($obj_bd1->numregistros>0){
						$i1=1;
						while ($i1<=$obj_bd1->numregistros){
							$registro1=$obj_bd1->bd_extraer();
							$tipo=($registro1['cp0']);
							$ano_car=($registro1['cp4']);
							$mes_car=($registro1['cp5']);
							$mat_cod_otr=$registro1['cp22'];

							$fec_lim = ($registro1['cp11']);
							if($ano_car>$ano){
								goto seguir1;
							}else{
								if(($mes<$mes_car)&&($ano_car==$ano)){
									goto seguir1;
								}
							}
							$abo="";
							$inc_pen="";
							$obj_bd->bd_consultar("Select * from m09t where (cp0='{$registro1['cp22']}')");
							if ($obj_bd->numregistros>0){
								$registro=$obj_bd->bd_extraer();
								$mat_car_des=($registro['cp1'])." mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
								$abo = $registro['cp22'];
								$inc_pen = $registro['cp23'];
							}
							if($inc_pen==""){
								$mat_car_id=$registro1['id'];
								$mat_car_tip=($registro1['cp0']);
								$mat_car_ano=($registro1['cp4']);
								$mat_car_mes=($registro1['cp5']);
								$mat_car_ven=($registro1['cp11']);
								$mat_car_pag=($registro1['cp23']);

								$mat_car_otr_det=array();

								if($ano_car<$ano){
									if(($registro1['cp16'])>0){
										if(($registro1['cp10'])==0){
											$mat_car_des="Sanción mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
										}else{
											$mat_car_pen=($registro1['cp10']);
											$mat_car_otr=0;
											$mat_car_san=($registro1['cp15']-$registro1['cp9']);
											
											$mat_car_val=($registro1['cp16']);
											$mat_car_val_cr=($registro1['cp16']);
											$mat_tot_est[$i]+=($registro1['cp16']);
										}
										$num_pen_pen++;
									}
								}else{
									if($mes>=$mes_car){
										if(($registro1['cp10'])>0){
											if($fec<=$fec_lim){
												$mat_car_pen=($registro1['cp10']);
												$mat_car_otr=0;
												$mat_car_san=0;											
												$mat_car_val=($registro1['cp10']);
												$mat_tot_est[$i]+=($registro1['cp10']);
											}else{
												$mat_car_pen=($registro1['cp10']);
												$mat_car_otr=0;
												$mat_car_san=($registro1['cp15']-$registro1['cp9']);  //faltaría calcular el número de meses para el Calasanz
												
												$mat_car_val=($registro1['cp16']);  //faltaría calcular el número de meses para el Calasanz
												$mat_tot_est[$i]+=($registro1['cp16']);  //faltaría calcular el número de meses para el Calasanz
											}
											$mat_car_val_cr=($registro1['cp16']);  //faltaría calcular el número de meses para el Calasanz
											$num_pen_pen++;
										}else{
											if(($registro1['cp16'])>0){
												$mat_car_des="Sanción mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
												$mat_car_pen=($registro1['cp10']);
												$mat_car_otr=0;
												$mat_car_san=($registro1['cp15']-$registro1['cp9']); 
											
												$mat_car_val=($registro1['cp16']);
												$mat_car_val_cr=($registro1['cp16']);
												$mat_tot_est[$i]+=($registro1['cp16']);
												$num_pen_pen++;
											}
										}
									}
								}
								$ano_fac=date("Y",strtotime($mat_car_ven));
								$mes_fac=date("m",strtotime($mat_car_ven));
						  		$cp=$ano_fac.";".$obj_fun->encrypt($mat_cod_est[$i]).";".$mat_car_mes.";".$mat_car_id;
						  	
						  		$ult_mes_otros=$mat_car_mes;
						  		$mos_pz=0;
								$texto.="			<li>
										  				<input type='hidden' name='txt_otros_id_".$i."_".$j."' id='txt_otros_id_".$i."_".$j."' value='".$mat_car_id."'>
										  				<input type='hidden' name='txt_otros_tip_".$i."_".$j."' id='txt_otros_tip_".$i."_".$j."' value='".$mat_car_tip."'>
										  				<input type='hidden' name='txt_otros_ano_".$i."_".$j."' id='txt_otros_ano_".$i."_".$j."' value='".$mat_car_ano."'>
										  				<input type='hidden' name='txt_otros_mes_".$i."_".$j."' id='txt_otros_mes_".$i."_".$j."' value='".$mat_car_mes."'>
										  				<input type='hidden' name='txt_otros_val_".$i."_".$j."' id='txt_otros_val_".$i."_".$j."' value='".$mat_car_val."'>
										  				<input type='hidden' name='txt_otros_val_pen_".$i."_".$j."' id='txt_otros_val_pen_".$i."_".$j."' value='".$mat_car_pen."'>
										  				<input type='hidden' name='txt_otros_val_otr_".$i."_".$j."' id='txt_otros_val_otr_".$i."_".$j."' value='".$mat_car_otr."'>
										  				<input type='hidden' name='txt_otros_val_san_".$i."_".$j."' id='txt_otros_val_san_".$i."_".$j."' value='".$mat_car_san."'>
										  				<input type='hidden' name='txt_otros_cod_otr_".$i."_".$j."' id='txt_otros_cod_otr_".$i."_".$j."' value='".$mat_cod_otr."'>
										  				<input type='hidden' name='txt_otros_ant_".$i."_".$j."' id='txt_otros_ant_".$i."_".$j."' value=''>
										  				<input type='hidden' name='txt_otros_cre_cue_".$i."_".$j."' id='txt_otros_cre_cue_".$i."_".$j."' value=''>
										  				<input type='hidden' name='txt_otros_des_".$i."_".$j."' id='txt_otros_des_".$i."_".$j."' value='".$obj_fun->quitar_tildes($mat_car_des)."'>";
								
								$texto.="				<div class='col_val_asignatura' style='width: 15%;'>{$mat_car_ven}</div>
												  		<div class='col_val_asignatura' style='width: 45%;'>{$mat_car_des}</div>";
								if($abo==""){
									$texto.="	  		<div class='col_val_asignatura' id='div_otros_val_".$i."_".$j."' data-saldo='".$mat_car_val."' style='width: 20%; text-align: right;'>".number_format($mat_car_val, 0, '.', ',')."</div>";
								}else{
									$texto.="	  		<div class='col_val_asignatura' style='width: 20%; text-align: right;'>
															<input id='div_otros_val_".$i."_".$j."' style='width: 100%;text-align:right;' data-saldo='".$mat_car_val."' type='text' value='".$mat_car_val."'  onKeyDown='return solo_numeros(event)' onChange='validar_saldo_menor(&quot;".$i."_".$j."&quot;,&quot;_otros_&quot;)'>
														</div>";
								}
								$texto.="		  		<div class='col_val_asignatura' style='width: 10%; text-align: center;'>
												  			<input type='checkbox' name='chk_otros_pag_".$i."_".$j."' id='chk_otros_pag_".$i."_".$j."' value='1' onChange='verificar_cuentas_familia(this.id,&quot;_otros_&quot;)'/><label for='chk_otros_pag_".$i."_".$j."' id='lblchk_otros_pag_".$i."_".$j."' ><span></span></label>
												  		</div>
												  		<div class='col_val_asignatura' style='width: 5%; text-align: center;'><button type='button' class='bot_for' style='padding:5px; font-size: 0.9em;' title='Imprimir Cupón de Pago' id='_otros_imprimir_".$i."_".$j."' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'><i class='fas fa-print'></i></button></div>";
								$texto.="			</li>";
								$acu+=$mat_car_val;
								$j++;
							}
seguir1:
							$i1++;
							
						}
					}	
					$texto.="				</ul>
											<ul class='enc_val_asignatura'>
											  	<li style='border: none;'>
											  		<div class='col_val_asignatura' style='width: 20%;'><button type='button' class='bot_for' id='btnant_otros_".$i."' style='padding: 5px;' onclick='anticipo_crear(this.id,&quot;$i&quot;,&quot;".$mat_gru_est[$i]."&quot;,&quot;".$mat_cod_est[$i]."&quot;,&quot;".$mat_nom_est[$i]." ".$mat_ape_est[$i]."&quot;,&quot;".$pag3."&quot;,&quot;".$cod_enc."&quot;,&quot;".$mat_est_nue[$i]."&quot;,&quot;_otros_&quot;)'><i class='fa fa-plus fa-fw'></i> Anticipo</button></div>";
					if($mos_pz==0){					
						$texto.="					<div class='col_val_asignatura' style='width: 45%; text-align: right;'>Subtotal</div>
													<div class='col_val_asignatura' style='width: 15%; text-align: right;' id='div_otros_sub_".$i."'>".number_format($acu, 0, '.', ',')."</div>";
					}else{
							$cp1=$mat_cod_est[$i].";";
							$texto.="				<div class='col_val_asignatura' style='width: 30%; text-align: right;'><button type='button' class='bot_for' id='btnant_".$i."' style='padding: 5px;' onclick='abrir_enlace(&quot;$pag4&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp1&quot;)'><i class='fa fa-print fa-fw'></i> Paz y Salvo</button></div>";
					}
					$texto.="					</li>
											</ul>
										</div>
									</div>";						
					
					$texto.="		<input type='hidden' name='txt_otros_can_".$i."' id='txt_otros_can_".$i."' value='$j'>
									<input type='hidden' name='txt_otros_ult_mes_".$i."' id='txt_otros_ult_mes_".$i."' value='$ult_mes_otros'>";
					$texto.="	</div>
								</div>
							</li>
						</ul>
					</div>";

				}

				$texto.="
					<input type='hidden' name='txtcan_hij' id='txtcan_hij' value='$i'>
				</form>";
			}else{
				$texto.="<div><img src='img/logo_pse.png' height='60' id='btnpse' class='enlace_pse'></div><div style='background-color: rgba(219,219,219,0.9);border-radius:10px;color:#000000;text-align: justify; padding: 10px;'>En este momento su Número de Referencia o Cupón de Pago (".$id_pag.") presenta un proceso de pago cuya transacción se encuentra <font color='Red'>PENDIENTE</font> de recibir confirmación por parte de su entidad financiera, por favor espere unos minutos y vuelva a consultar más tarde para verificar si su pago fue confirmado de forma exitosa. Si desea mayor información sobre el estado actual de su operación puede comunicarse a nuestras líneas de atención al cliente ".$this->direccion2." o enviar un correo electrónico a ".$this->ema_car.".</div>";
			}
		}
		return $texto;
	}

	function familia_cartera_PSE_paz_sal()
	{
		$texto="<script>window.location='pdf/inf_cer_paz_sal.php?cp={$_REQUEST['cp']}'</script>";	
		return $texto;
	}

	function familia_cartera_PSE_pagos(){
		$obj_fun= new functions();
		@session_start();
		$ced =$_SESSION['ced'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];

		$per=$this->buscar_periodo();

		$cod_est=$obj_fun->decrypt($_REQUEST["c"]);
		$nom_est=$obj_fun->decrypt($_REQUEST["n"]);
		$gra=$obj_fun->decrypt($_REQUEST["g"]);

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
		$obj_est->bd_consultar("Select m10t.ape_est, m10t.nom_est, m11t.cod_est, m10t.gru, m10t.nue from (m10t inner join m11t on m10t.cod_est=m11t.cod_est) where (m11t.ced='$ced') and (m10t.can='')");
		if ($obj_est->numregistros>0){
			$i=1;
			while ($i<=$obj_est->numregistros){
				$reg_est=$obj_est->bd_extraer();
				$cod_est2=trim($reg_est['2']);
				if(array_search($cod_est2, $mat_cod_est)===false){
					$mat_cod_est[]=$cod_est2;
					$mat_ape_est[]=$reg_est['0'];
					$mat_nom_est[]=$reg_est['1'];
					$mat_gru_est[]=$reg_est['3'];
					$mat_est_nue[]=$reg_est['4'];
				}
				$i++;
			}
		}
		$obj_est->bd_consultar("Select m10t.ape_est, m10t.nom_est, m11t.cod_est, m10t.gru, m10t.nue from (m10t inner join m11t on m10t.cod_est=m11t.cod_est) where (m11t.ced_con_adi='$ced') and (m10t.can='')");
		if ($obj_est->numregistros>0){
			$i=1;
			while ($i<=$obj_est->numregistros){
				$reg_est=$obj_est->bd_extraer();
				$cod_est2=trim($reg_est['2']);
				if(array_search($cod_est2, $mat_cod_est)===false){
					$mat_cod_est[]=$cod_est2;
					$mat_ape_est[]=$reg_est['0'];
					$mat_nom_est[]=$reg_est['1'];
					$mat_gru_est[]=$reg_est['3'];
					$mat_est_nue[]=$reg_est['4'];
				}
				$i++;
			}
		}
		$obj_est->bd_consultar("Select m10t.ape_est, m10t.nom_est, m12t.cod_est, m10t.gru, m10t.nue from (m10t inner join m12t on m10t.cod_est=m12t.cod_est) where (m12t.ced='$ced') and (m10t.can='')");
		if ($obj_est->numregistros>0){
			$i=1;
			while ($i<=$obj_est->numregistros){
				$reg_est=$obj_est->bd_extraer();
				$cod_est2=trim($reg_est['2']);
				if(array_search($cod_est2, $mat_cod_est)===false){
					$mat_cod_est[]=$cod_est2;
					$mat_ape_est[]=$reg_est['0'];
					$mat_nom_est[]=$reg_est['1'];
					$mat_gru_est[]=$reg_est['3'];
					$mat_est_nue[]=$reg_est['4'];
				}
				$i++;
			}
		}
		$obj_est->bd_consultar("Select m10t.ape_est, m10t.nom_est, m13t.cod_est, m10t.gru, m10t.nue from (m10t inner join m13t on m10t.cod_est=m13t.cod_est) where (m13t.ced='$ced') and (m10t.can='')");
		if ($obj_est->numregistros>0){
			$i=1;
			while ($i<=$obj_est->numregistros){
				$reg_est=$obj_est->bd_extraer();
				$cod_est2=trim($reg_est['2']);
				if(array_search($cod_est2, $mat_cod_est)===false){
					$mat_cod_est[]=$cod_est2;
					$mat_ape_est[]=$reg_est['0'];
					$mat_nom_est[]=$reg_est['1'];
					$mat_gru_est[]=$reg_est['3'];
					$mat_est_nue[]=$reg_est['4'];
				}
				$i++;
			}
		}

		$obj_est = new data();
		$obj_est->bd_base($obj_est->bdatos_pacad.($ano+1),$_SESSION['ie']);
		$obj_est->bd_consultar("Select m10t.ape_est, m10t.nom_est, m11t.cod_est, m10t.gru, m10t.nue from (m10t inner join m11t on m10t.cod_est=m11t.cod_est) where (m11t.ced='$ced') and (m10t.can='')");
		if ($obj_est->numregistros>0){
			$i=1;
			while ($i<=$obj_est->numregistros){
				$reg_est=$obj_est->bd_extraer();
				$cod_est2=trim($reg_est['2']);
				if(array_search($cod_est2, $mat_cod_est)===false){
					$mat_cod_est[]=$cod_est2;
					$mat_ape_est[]=$reg_est['0'];
					$mat_nom_est[]=$reg_est['1'];
					$mat_gru_est[]=$reg_est['3'];
					$mat_est_nue[]=$reg_est['4'];
				}
				$i++;
			}
		}
		$obj_est->bd_consultar("Select m10t.ape_est, m10t.nom_est, m11t.cod_est, m10t.gru, m10t.nue from (m10t inner join m11t on m10t.cod_est=m11t.cod_est) where (m11t.ced_con_adi='$ced') and (m10t.can='')");
		if ($obj_est->numregistros>0){
			$i=1;
			while ($i<=$obj_est->numregistros){
				$reg_est=$obj_est->bd_extraer();
				$cod_est2=trim($reg_est['2']);
				if(array_search($cod_est2, $mat_cod_est)===false){
					$mat_cod_est[]=$cod_est2;
					$mat_ape_est[]=$reg_est['0'];
					$mat_nom_est[]=$reg_est['1'];
					$mat_gru_est[]=$reg_est['3'];
					$mat_est_nue[]=$reg_est['4'];
				}
				$i++;
			}
		}
		$obj_est->bd_consultar("Select m10t.ape_est, m10t.nom_est, m12t.cod_est, m10t.gru, m10t.nue from (m10t inner join m12t on m10t.cod_est=m12t.cod_est) where (m12t.ced='$ced') and (m10t.can='')");
		if ($obj_est->numregistros>0){
			$i=1;
			while ($i<=$obj_est->numregistros){
				$reg_est=$obj_est->bd_extraer();
				$cod_est2=trim($reg_est['2']);
				if(array_search($cod_est2, $mat_cod_est)===false){
					$mat_cod_est[]=$cod_est2;
					$mat_ape_est[]=$reg_est['0'];
					$mat_nom_est[]=$reg_est['1'];
					$mat_gru_est[]=$reg_est['3'];
					$mat_est_nue[]=$reg_est['4'];
				}
				$i++;
			}
		}
		$obj_est->bd_consultar("Select m10t.ape_est, m10t.nom_est, m13t.cod_est, m10t.gru, m10t.nue from (m10t inner join m13t on m10t.cod_est=m13t.cod_est) where (m13t.ced='$ced') and (m10t.can='')");
		if ($obj_est->numregistros>0){
			$i=1;
			while ($i<=$obj_est->numregistros){
				$reg_est=$obj_est->bd_extraer();
				$cod_est2=trim($reg_est['2']);
				if(array_search($cod_est2, $mat_cod_est)===false){
					$mat_cod_est[]=$cod_est2;
					$mat_ape_est[]=$reg_est['0'];
					$mat_nom_est[]=$reg_est['1'];
					$mat_gru_est[]=$reg_est['3'];
					$mat_est_nue[]=$reg_est['4'];
				}
				$i++;
			}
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
		$obj_bd2 = new data();
		$obj_bd2->bd_base($obj_bd2->bdatos_car);
		for($i=0;$i<count($mat_cod_est);$i++) {
			//determinar el estado de paz y salvo del estudiante
			$mat_tot_est[$i]=0;
			$i1=0;
			/*$sql="Select * from v09t where ((cp0='{$mat_cod_est[$i]}') and (cp3='-') and (cp6!='')) order by cp2 DESC";
			$texto.=$sql;
			$obj_bd1->bd_consultar($sql);
			if ($obj_bd1->numregistros>0){
				$i1=1;
				while ($i1<=$obj_bd1->numregistros){
					$registro1=$obj_bd1->bd_extraer();
					$mat_car_ven[$i][]=($registro1['cp2']);
					$mat_car_val[$i][]=($registro1['cp8']);
					$mat_tot_est[$i]+=($registro1['cp8']);
					$detalle=($registro1['cp7']);

					$obj_bd->bd_consultar("Select * from v09t where (cp0='{$mat_cod_est[$i]}') and (cp3='+') and (cp4='{$registro1['cp4']}')");
					if ($obj_bd->numregistros>0){
						$registro=$obj_bd->bd_extraer();
						$detalle.=" ".strtolower($registro['cp7']);
					}
					$mat_car_des[$i][]=$detalle;
					$i1++;
				}
			}*/
			$sql="Select * from v05t where (cp5='{$mat_cod_est[$i]}') and (cp2='$ano') order by cp1 DESC, id";
			$obj_bd1->bd_consultar($sql);
			if ($obj_bd1->numregistros>0){
				$i1=1;
				while ($i1<=$obj_bd1->numregistros){
					$registro1=$obj_bd1->bd_extraer();

					$sql="Select * from v07t where (cp0='{$registro1['cp0']}')";
					$obj_bd2->bd_consultar($sql);
					if ($obj_bd2->numregistros>0){
						$j1=1;
						while ($j1<=$obj_bd2->numregistros){
							$registro2=$obj_bd2->bd_extraer();
							if($registro2['cp2']==''){
								$mat_car_des[$i][]=$registro2['cp4'];
							}else{
								$mat_car_des[$i][]=$registro2['cp3']." ".$registro2['cp4'];
							}
							$mat_car_cue[$i][]="RC".($registro1['cp0']);
							$mat_car_val[$i][]=($registro2['cp5']);
							$mat_tot_est[$i]+=($registro2['cp5']);
							$mat_car_ven[$i][]=($registro1['cp1']);
							$j1++;
						}
					}
					$i1++;
				}
			}
			$sql="Select * from v15t where (cp5='{$mat_cod_est[$i]}') and (cp2='$ano') order by cp1 DESC, id";
			$obj_bd1->bd_consultar($sql);
			if ($obj_bd1->numregistros>0){
				$i1=1;
				while ($i1<=$obj_bd1->numregistros){
					$registro1=$obj_bd1->bd_extraer();

					$sql="Select * from v17t where (cp0='{$registro1['cp0']}')";
					$obj_bd2->bd_consultar($sql);
					if ($obj_bd2->numregistros>0){
						$j1=1;
						while ($j1<=$obj_bd2->numregistros){
							$registro2=$obj_bd2->bd_extraer();
							if($registro2['cp2']==''){
								$mat_car_des[$i][]=$registro2['cp4'];
							}else{
								$mat_car_des[$i][]=$registro2['cp3']." ".$registro2['cp4'];
							}
							$mat_car_cue[$i][]="TR".($registro1['cp0']);
							$mat_car_val[$i][]=($registro2['cp5']);
							$mat_tot_est[$i]+=($registro2['cp5']);
							$mat_car_ven[$i][]=($registro1['cp1']);
							$j1++;
						}
					}
					$i1++;
				}
			}
			array_multisort($mat_car_ven, $mat_car_cue, $mat_car_des, $mat_car_val);
		}

		$texto= "
			<div id='encabezado'><h2>PAGOS REALIZADOS DESDE POREDUCAR EN EL AÑO $ano</h2></div>
			<div id='formulario'>
				<div>
					<ul style='vertical-align: middle;'>
						<li style='width: 50%; display: inline-block;vertical-align: middle;'>
							<label for='txtasi2' style='width: 50%;display: inline-block;'>Fecha y Hora del Informe</label>
							<input type='text' style='width: 45%;display: inline-block;' id='txtasi2' value='$fec $hor' name='txtasi2' required disabled='disabled'/>
						</li>
						
					</ul>
				</div>
			</div>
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
										<div class='col_val_asignatura' style='width: 15%;'>Fecha</div>
										<div class='col_val_asignatura' style='width: 15%;'>Nº Documento</div>
										<div class='col_val_asignatura' style='width: 55%;'>Descripción</div>
										<div class='col_val_asignatura' style='width: 10%; text-align: right;'>Valor</div>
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
				  	$cp=$ano_fac.";".$_REQUEST["c"].";".$mes_fac.";".$mat_car_id[$i][$j];
				  	if($mat_car_tip[$i][$j]=="P"){
				  		$ult_mes_pen=$mat_car_mes[$i][$j];
				  	}
				  	$texto.="		<li>
										<div class='col_val_asignatura' style='width: 15%;'>{$mat_car_ven[$i][$j]}</div>
										<div class='col_val_asignatura' style='width: 15%;'>{$mat_car_cue[$i][$j]}</div>
								  		<div class='col_val_asignatura' style='width: 55%;'>{$mat_car_des[$i][$j]}</div>
								  		<div class='col_val_asignatura' id='divval_".$i."_".$j."' style='width: 10%; text-align: right;'>".number_format($mat_car_val[$i][$j], 0, '.', ',')."</div>
							  		</li>";
					$acu+=$mat_car_val[$i][$j];
				}
			}			
			$texto.="			</ul>
								<ul class='enc_val_asignatura'>
								  	<li style='border: none;'>
								  		<div class='col_val_asignatura' style='width: 15%;'></div>
								  		<div class='col_val_asignatura' style='width: 15%;'></div>
								  		<div class='col_val_asignatura' style='width: 55%; text-align: right;'>Subtotal</div>
										<div class='col_val_asignatura' style='width: 10%; text-align: right;' id='divsub_".$i."'>".number_format($acu, 0, '.', ',')."</div>
									</li>
								</ul>
							</div>
						</div>";
		}
		$texto.="	</li>
				</ul>
			</div>
		";
		return $texto;
	}

	function familia_cartera_pagos(){
		$obj_fun= new functions();
		@session_start();
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];

		$per=$this->buscar_periodo();

		$cod_est=$obj_fun->decrypt($_REQUEST["c"]);
		$nom_est=$obj_fun->decrypt($_REQUEST["n"]);
		$gra=$obj_fun->decrypt($_REQUEST["g"]);
		$asi=$obj_fun->decrypt($_REQUEST["a"]);	

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$ano=date('Y', time());

		$mat_car_des=array();
		$mat_car_ven=array();
		$mat_car_val=array();
		$mat_car_cue=array();
		//determinar el estado de paz y salvo del estudiante
		$obj_bd1 = new data();
		$obj_bd1->bd_base($obj_bd1->bdatos_car);
		$obj_bd2 = new data();
		$obj_bd2->bd_base($obj_bd2->bdatos_car);
		
		$sql="Select * from v05t where (cp5='$cod_est') and (cp2='$ano') order by id";
		$obj_bd1->bd_consultar($sql);
		if ($obj_bd1->numregistros>0){
			$i1=1;
			while ($i1<=$obj_bd1->numregistros){
				$registro1=$obj_bd1->bd_extraer();

				$sql="Select * from v07t where (cp0='{$registro1['cp0']}')";
				$obj_bd2->bd_consultar($sql);
				if ($obj_bd2->numregistros>0){
					$j1=1;
					while ($j1<=$obj_bd2->numregistros){
						$registro2=$obj_bd2->bd_extraer();
						if($registro2['cp2']==''){
							$mat_car_des[]=$registro2['cp4'];
						}else{
							$mat_car_des[]=$registro2['cp3']." ".$registro2['cp4'];
						}
						$mat_car_cue[]="RC".($registro1['cp0']);
						$mat_car_val[]=($registro2['cp5']);
						$mat_car_ven[]=($registro1['cp1']);
						$j1++;
					}
				}
				$i1++;
			}
		}
		$sql="Select * from v15t where (cp5='$cod_est') and (cp2='$ano') order by id";
		$obj_bd1->bd_consultar($sql);
		if ($obj_bd1->numregistros>0){
			$i1=1;
			while ($i1<=$obj_bd1->numregistros){
				$registro1=$obj_bd1->bd_extraer();

				$sql="Select * from v17t where (cp0='{$registro1['cp0']}')";
				$obj_bd2->bd_consultar($sql);
				if ($obj_bd2->numregistros>0){
					$j1=1;
					while ($j1<=$obj_bd2->numregistros){
						$registro2=$obj_bd2->bd_extraer();
						if($registro2['cp2']==''){
							$mat_car_des[]=$registro2['cp4'];
						}else{
							$mat_car_des[]=$registro2['cp3']." ".$registro2['cp4'];
						}
						$mat_car_cue[]="TR".($registro1['cp0']);
						$mat_car_val[]=($registro2['cp5']);
						$mat_car_ven[]=($registro1['cp1']);
						$j1++;
					}
				}
				$i1++;
			}
		}
		array_multisort($mat_car_ven, $mat_car_cue, $mat_car_des, $mat_car_val);
		
		$texto .= "
		<div id='encabezado'><h2>PAGOS REALIZADOS AÑO $ano</h2></div>
		<div id='formulario'>
			<ul>
				<li>
					<label for='txtnom_est'>Estudiante</label>
					<input type='text' id='txtnom_est' value='$nom_est' name='txtnom_est' required disabled='disabled'/>
				</li>			
				<li>
					<label for='txtasi2'>Fecha y Hora del Reporte</label>
					<input type='text' id='txtasi2' value='$fec $hor' name='txtasi2' required disabled='disabled'/>
				</li>
			</ul>
		</div>
		";
		if ($mat_car_des!=""){
			$texto.="
		<div id='tabla'>
			<table class='styled-table'>
			  <thead>
				<tr>
				  	<th>Fecha</th>
					<th>Nº Documento</th>
					<th>Descripción</th>
					<th>Valor</th>
				</tr>
			  </thead>
			  <tbody>";
			 	for($i=0;$i<count($mat_car_des);$i++){			  
			$texto.="<tr>
					<td>{$mat_car_ven[$i]}</td>
			  		<td>{$mat_car_cue[$i]}</td>
			  		<td>{$mat_car_des[$i]}</td>
			  		<td style='text-align: right;'>".number_format($mat_car_val[$i], 0, '.', ',')."</td>
			  		</tr>";
			  	}
			$texto.="<tr>
				  	<th colspan='4'>La información aquí contenida es meramente informativa y no constituye un comprobante de pago, para ello por favor acercarse a nuestras oficinas para solicitar los certificados correspondientes.</th>
				  		</tr>";
			$texto.="
				</tbody>
			</table>
		</div>";
		}else{
			$texto.="<div id='encabezado'><h2>A LA FECHA NO SE REGISTRAN PAGOS EN LA PLATAFORMA DE POREDUCAR</h2></div>";
		}
		return $texto;
	}

	function familia_boletines(){
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		@session_start();
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$per=$this->buscar_periodo_familia();
		$per_act=$this->buscar_periodo_familia();
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('familia_boletines_generar');
		$pag1=$obj_fun->encrypt('familia_boletines');
		$texto="
		<div id='encabezado'><h2>CONSULTA DE BOLETINES</h2></div>
		<form name='frmgru_asi' action='page.php?p=$pag' method='post' enctype='multipart/form-data'>
			<input type='hidden' name='txtcodenc' id='txtcodenc' value='$codenc'>
			<input type='hidden' name='txtnomenc' id='txtnomenc' value='$nomenc'>
			<input type='hidden' name='txtgraenc' id='txtgraenc' value='$graenc'>
			<div id='formulario'>
			  <ul>
			  	<li>
				  <label for='cboperiodo'>Período:</label>
				  	<select name='cboperiodo' id='cboperiodo'>";
						for($i=1;$i<=$per_act;$i++){
							$texto.="<option value='".$i."'";if($i==$per){$texto.=" selected";}$texto.=">".$i."° período</option>";	
						}
					$texto.="
					</select>						
				</li><li><br></li>
				<li>
					<button type='submit' class='bot_for' id='citar'><i class='fa fa-print fa-fw'></i>Generar Boletin</button>
				</li>
				<li><br></li>
				";
		$texto.="</ul>
			</div>		
		</form>";		
		return $texto;			   
	}

	function familia_boletines_generar(){
		$obj_fun= new functions();
		$codenc=$_POST['txtcodenc'];
		$nomenc=$_POST['txtnomenc'];
		$graenc=$_POST['txtgraenc'];

		$cod_est=$obj_fun->decrypt($codenc);

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$per=$_POST['cboperiodo'];
		$perenc=$obj_fun->encrypt($per);

		if($this->link_enc_bol!=""){
			$obj_bd2 = new data ();
			$obj_bd2->bd_consultar("Select cod_est from m36t where (cod_est='".$cod_est."')");	
			if ($obj_bd2->numregistros==0){
				print "<script>window.location='".$this->link_enc_bol."'</script>";
				$campos="cod_est, cor_env, fec_not, hor_not";
				$valores="'$cod_est', '{$_SESSION['ema']}', '$fec', '$hor'";
				$obj_bd2->bd_insertar('m36t',$campos,$valores);						
			}else{
				$texto= "<script>window.location='pdf_".$_SESSION['ie']."/inf_bol.php?c=$codenc&p=$perenc&g=$graenc'</script>";
				return $texto;
			}
		}else{
			$texto= "<script>window.location='pdf_".$_SESSION['ie']."/inf_bol.php?c=$codenc&p=$perenc&g=$graenc'</script>";
			return $texto;
		}
	}

	function familia_matriculas(){
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();
		$cod_est=$obj_fun->decrypt($codenc);
		$pag=$obj_fun->encrypt("familia_matriculas_iniciar");

		@session_start();
		$ano_mat=$_SESSION['ano_mat'];
		$ano_com=($ano_mat-1);

		if(($_SESSION['sep_cup']=='1')&&($_SESSION['act_dat_sep_cup']=='1')){
			$obj_bd = new data();
			$obj_bd->bd_base($this->bdatos_pacad.$ano_com);
			$sql="Select * from m10t where (cod_est='$cod_est')";
			$obj_bd->bd_consultar($sql);
			if ($obj_bd->numregistros>0){
				$registro=$obj_bd->bd_extraer();
				$sep_cup=$registro['sep_cup'];
				if($sep_cup==""){
					$obj_bd = new data();
					$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano_mat);
					$sql="Select * from m10t where (cod_est='$cod_est')";
					$obj_bd->bd_consultar($sql);
					if ($obj_bd->numregistros>0){
						$registro=$obj_bd->bd_extraer();
						$n_for=$registro['n_for'];
						$mat=$registro['mat'];
						$est_nue=$registro['nue'];
						if(($mat=="")&&($n_for<="9")){
							if(($est_nue=='1')&&($fec>=$_SESSION['fec_ini_mat'])){
								//debe iniciar con sus datos
								$texto="<article id='galeria-inicio'>
									<div class='flexslider'>
										<ul class='slides'>
											<li>
												<img src='img/slides/matricula1.png'/>
											</li>
										</ul>
									</div>
								</article>";
							}else{
								if(($est_nue=='')&&($fec>=$_SESSION['fec_ini_mat_ant'])){
									//debe iniciar con sus datos
									$texto="<article id='galeria-inicio'>
										<div class='flexslider'>
											<ul class='slides'>
												<li>
													<img src='img/slides/matricula1.png'/>
												</li>
											</ul>
										</div>
									</article>";
								}else{
									$texto= "<div id='encabezado'><h2>Recuerde que primero debe reservar cupo!</h2></div>";
								}
							}
							return $texto;
						}else{
							goto iniciar_matricula;
						}
					}else{
						return;
					}
				}else{
					goto iniciar_matricula;
				}
			}else{
				$obj_bd = new data();
				$obj_bd->bd_base($this->bdatos_pacad.$ano_mat);
				$sql="Select * from m10t where (cod_est='$cod_est')";
				$obj_bd->bd_consultar($sql);
				if ($obj_bd->numregistros>0){
					$registro=$obj_bd->bd_extraer();
					$n_for=$registro['n_for'];
					$mat=$registro['mat'];
					if(($mat=="")&&($n_for<="9")){
						//debe iniciar con sus datos
						$texto="<article id='galeria-inicio'>
							<div class='flexslider'>
								<ul class='slides'>
									<li>
										<img src='img/slides/matricula1.png'/>
									</li>
								</ul>
							</div>
						</article>";
						return;
					}else{
						goto iniciar_matricula;
					}
				}else{
					$texto= "<div id='encabezado'><h2>Recuerde que primero debe reservar cupo!</h2></div>";
					return $texto;
				}
			}
		}else{
			$obj_bd = new data();
			$obj_bd->bd_base($this->bdatos_pacad.$ano_mat);
			$sql="Select * from m10t where (cod_est='$cod_est')";
			$obj_bd->bd_consultar($sql);
			if ($obj_bd->numregistros>0){
				$registro=$obj_bd->bd_extraer();
				$n_for=$registro['n_for'];
				$nue=$registro['nue'];
				$mat=$registro['mat'];
				
				if($nue==1){
					if($fec>=$_SESSION['fec_ini_mat']){
						if(($mat=="")&&($n_for<"9")){
							//debe iniciar con sus datos
							$texto="<article id='galeria-inicio'>
								<div class='flexslider'>
									<ul class='slides'>
										<li>
											<img src='img/slides/matricula1.png'/>
										</li>
									</ul>
								</div>
							</article>";
							return $texto;
						}else{
							goto iniciar_matricula;					
						}
					}else{
						$texto="<article id='galeria-inicio'>
							<div class='flexslider'>
								<ul class='slides'>
									<li>
										<a href='page.php?p=$pag&id=$id&cp=$cp&c=$codenc&n=$nomenc&g=$graenc'><img src='img/slides/matricula8.png'/></a>
									</li>
								</ul>
							</div>
						</article>";
						return $texto;
					}
				}else{
					if($fec>=$_SESSION['fec_ini_mat_ant']){
						if(($mat=="")&&($n_for<9)){
							//debe iniciar con sus datos
							$texto="<article id='galeria-inicio'>
								<div class='flexslider'>
									<ul class='slides'>
										<li>
											<img src='img/slides/matricula1.png'/>
										</li>
									</ul>
								</div>
							</article>";
							return $texto;
						}else{
							goto iniciar_matricula;					
						}
					}else{
						$texto="<article id='galeria-inicio'>
							<div class='flexslider'>
								<ul class='slides'>
									<li>
										<a href='page.php?p=$pag&id=$id&cp=$cp&c=$codenc&n=$nomenc&g=$graenc'><img src='img/slides/matricula8.png'/></a>
									</li>
								</ul>
							</div>
						</article>";
						return $texto;
					}
				}
			}else{
				return;
			}
		}
iniciar_matricula:
		$obj_bd = new data();
		$obj_bd->bd_base($this->bdatos_pacad.($ano_mat-1));
		$obj_bd->bd_consultar("Select * from v20t where (cod_est='$cod_est')");
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
			$pre_tar=$registro['tar_ide'];
		}
		$texto="<article id='galeria-inicio'>
			<div class='flexslider'>
				<ul class='slides'>
					<li>";
		if($_SESSION['avi_eps_mat']=="1"){
			if($pre_tar==""){
				$texto.="	<a href='page.php?p=$pag&id=$id&cp=$cp&c=$codenc&n=$nomenc&g=$graenc'><img src='img/slides/matricula2.png'/></a>";
			}else{
				$texto.="	<a href='page.php?p=$pag&id=$id&cp=$cp&c=$codenc&n=$nomenc&g=$graenc'><img src='img/slides/matricula4.png'/></a>";					
			}
		}else{
			$texto.="	<a href='page.php?p=$pag&id=$id&cp=$cp&c=$codenc&n=$nomenc&g=$graenc'><img src='img/slides/matricula8.png'/></a>";
		}
		$texto.="	</li>
				</ul>
			</div>
		</article>";
		return $texto;
	}

	function familia_datos(){
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];
		$ano_mat="";
		if(isset($_REQUEST['ano_mat'])){
			$ano_mat=$_REQUEST['ano_mat'];
		}
		@session_start();
		if($ano_mat==""){
			$ano_mat=$_SESSION['ano_mat'];
		}
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('familia_estudiantes_formulario');
		$texto="
		<div id='encabezado'><h2>ACTUALIZACIÓN DE DATOS AÑO $ano_mat</h2></div>
		<form name='frmgru_asi' action='page.php?p=$pag&c=$codenc&n=$nomenc&g=$graenc' method='post' enctype='multipart/form-data'>
			<input type='hidden' name='txtcodenc' id='txtcodenc' value='$codenc'>
			<input type='hidden' name='txtnomenc' id='txtnomenc' value='$nomenc'>
			<input type='hidden' name='txtgraenc' id='txtgraenc' value='$graenc'>
			<div id='formulario'>
			  <ul>
			  	<li>
					<label style='width:95%; text-align:justify; font-size:16px'>Apreciados padres de familia o acudientes, la información aquí consignada es fundamental para nuestra institución y para la efectiva comunicación con ustedes. </label>
			    </li>
			    <li><br></li>
			    <li>
					<label style='width:95%; text-align:justify; font-size:16px'>Recuerde mantener las reglas de ortografía mínimas.</label>
			    </li>
			    <li><br></li>
			    <li>
					<label style='width:95%; text-align:justify; font-size:16px'>Si requiere actualizar algún dato que
					a usted no le permite modificar, deberá acercarse a la Secretaría Académica de la Institución.</label>
			    </li>
			  	<li><br></li>
			  	<li>
					<label style='width:95%; text-align:justify; font-size:16px'>Si la plataforma le exige digitar algún dato que usted desconoce o no posee, digite la frase: <B>&quot;No Aplica&quot; o &quot;No Reporta&quot;</B>.</label>
			    </li>
			  	<li><br></li>
			  	<li>
					<label style='width:95%; text-align:justify; font-size:16px'>Muchas gracias por su tiempo.</label>
			    </li>
			  	<li><br></li>
				<li>
					<button type='submit' class='bot_for' id='citar'><i class='fa fa-print fa-fw'></i>Iniciar >></button>
				</li>
				<li><br></li>
				";
		$texto.="</ul>
			</div>		
		</form>";		
		return $texto;	
	}

	function familia_matriculas_iniciar(){
		$obj_fun= new functions();
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];
		@session_start();
		$ano_mat=$_SESSION['ano_mat'];
		

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$ano=date('Y', time());
		$mes=date('m', time());

		if($this->link_enc_ini_mat!=""){
			$cod_est=$obj_fun->decrypt($codenc);
			$obj_bd2 = new data ();
			$obj_bd2->bd_consultar("Select cod_est from m36t where (cod_est='".$cod_est."')");	
			if ($obj_bd2->numregistros==0){
				print "<script>window.location='".$this->link_enc_ini_mat."'</script>";
				$campos="cod_est, cor_env, fec_not, hor_not";
				$valores="'$cod_est', '{$_SESSION['ema']}', '$fec', '$hor'";
				$obj_bd2->bd_insertar('m36t',$campos,$valores);

				return;						
			}
		}		
		
		$pag=$obj_fun->encrypt('familia_matriculas_iniciar_paquete');
		$pag1=$obj_fun->encrypt('familia_matriculas_iniciar_documentos');

		$texto="
		<div id='encabezado'><h2>CIRCULARES DE MATRÍCULA AÑO $ano_mat</h2></div>
		<div id='formulario'>
			<ul>";

		$directorio = 'docs/matriculas';
		$ficheros1  = scandir($directorio);
		foreach ($ficheros1 as $archivo){
			if(!is_dir($archivo)){
				$path = pathinfo($archivo);
				if(strrpos($path['filename'],"test")===false){
					$texto.="
						<li style='font-size:1.5em;'>		
				    		<a href='docs/matriculas/".$archivo."'><i class='fa fa-print fa-fw'></i>".$archivo."</a>
				    	</li>
		   				<li><br></li>";
				}
	   		}
		}
		$texto.="
			</ul>
		</div>";
		$cod=$obj_fun->decrypt($codenc);
		$cod_est=$obj_fun->decrypt($codenc);
		$obj_bd = new data();
		$obj_bd->bd_base($this->bdatos_pacad.$ano_mat);
		$obj_bd->bd_consultar("Select * from m10t where (cod_est=".$cod.")");
		if ($obj_bd->numregistros != 0){
			$registro = $obj_bd->bd_extraer();
			$est_nue=$registro['nue'];
			if(($est_nue=='1')&&($fec<$_SESSION['fec_ini_mat'])){
				goto salir1;
			}
			if(($est_nue=='')&&($fec<$_SESSION['fec_ini_mat_ant'])){
				goto salir1;
			}
			if($registro['mat']==""){

				$mat_car_des=array();
				$mat_car_ven=array();
				$mat_car_val=array();
				$mat_car_val_cr=array();
				$mat_car_pag=array();
				$mat_car_id=array();
				$num_pen_pen=0;
				//determinar el estado de paz y salvo del estudiante
				$obj_bd1 = new data();
				$obj_bd1->bd_base($obj_bd1->bdatos_car);
				$sql="Select * from v01t where (cp0='P') and (cp4<'$ano_mat') and (cp1='$cod_est') and ((cp10<>'0') or (cp16<>'0'))";
				$obj_bd1->bd_consultar($sql);
				if ($obj_bd1->numregistros>0){
					$i1=1;
					while ($i1<=$obj_bd1->numregistros){
						$registro1=$obj_bd1->bd_extraer();
						$ano_car=($registro1['cp4']);
						$mes_car=($registro1['cp5']);
						if($ano_car<$ano){
							$mat_car_des[]="Pensión mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
							$mat_car_val[]=$obj_fun->decrypt($registro1['cp10']);
							$mat_car_val_cr[]=$obj_fun->decrypt($registro1['cp16']);
							$mat_car_ven[]=$obj_fun->decrypt($registro1['cp11']);
							$mat_car_pag[]=$obj_fun->decrypt($registro1['cp23']);
							$mat_car_id[]=$registro1['id'];
							$num_pen_pen++;
						}else{
							if($mes>=$mes_car){
								if(($registro1['cp10'])>0){
									$mat_car_des[]="Pensión mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
									$mat_car_val[]=($registro1['cp10']);
									$mat_car_val_cr[]=($registro1['cp16']);
									$mat_car_ven[]=($registro1['cp11']);
									$mat_car_pag[]=($registro1['cp23']);
									$mat_car_id[]=$registro1['id'];
									$num_pen_pen++;
								}else{
									if(($registro1['cp16'])>0){
										if(($registro1['cp16'])>(($registro1['cp15'])-($registro1['cp9']))){
											$mat_car_des[]="Pensión mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
											$mat_car_val[]=($registro1['cp16']);
											$mat_car_val_cr[]=($registro1['cp16']);
											$mat_car_ven[]=($registro1['cp11']);
											$mat_car_pag[]=($registro1['cp23']);
											$mat_car_id[]=$registro1['id'];
											$num_pen_pen++;
										}
									}
								}
							}
						}
						$i1++;
					}
				}
				$obj_bd1 = new data();
				$obj_bd1->bd_base ($obj_bd1->bdatos_car);
				$obj_bd1->bd_consultar("Select * from v01t where (cp0='O') and (cp1='$cod_est') and (cp4='$ano') and ((cp10<>'0') or (cp16<>'0'))");
				if ($obj_bd1->numregistros>0){
					$i1=1;
					while ($i1<=$obj_bd1->numregistros){
						$registro1=$obj_bd1->bd_extraer();
						$ano_car=($registro1['cp4']);
						$mes_car=($registro1['cp5']);
						if($ano_car<$ano){
							$mat_car_des[]="Pensión mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
							$mat_car_val[]=$obj_fun->decrypt($registro1['cp10']);
							$mat_car_val_cr[]=$obj_fun->decrypt($registro1['cp16']);
							$mat_car_ven[]=$obj_fun->decrypt($registro1['cp11']);
							$mat_car_pag[]=$obj_fun->decrypt($registro1['cp23']);
							$mat_car_id[]=$registro1['id'];
							$num_pen_pen++;
						}else{
							if($mes>=$mes_car){
								$obj_bd = new data();
								$obj_bd->bd_base ($obj_bd->bdatos_car);
								$obj_bd->bd_consultar("Select * from m09t where (cp0='{$registro1['cp22']}')");
								if ($obj_bd->numregistros>0){
									$i=1;
									while ($i<=$obj_bd->numregistros)
									{
										$registro=$obj_bd->bd_extraer();
										if(($registro1['cp10'])>0){
											$mat_car_des[]=($registro['cp1'])." mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
											$mat_car_val[]=($registro1['cp10']);
											$mat_car_val_cr[]=($registro1['cp16']);
											$mat_car_ven[]=($registro1['cp11']);
											$mat_car_pag[]=($registro1['cp23']);
											$mat_car_id[]=$registro1['id'];
										}else{
											if(($registro1['cp16'])>0){
												$mat_car_des[]=($registro['cp1'])." mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
												$mat_car_val[]=($registro1['cp16']);
												$mat_car_val_cr[]=($registro1['cp16']);
												$mat_car_ven[]=($registro1['cp11']);
												$mat_car_pag[]=($registro1['cp23']);
												$mat_car_id[]=$registro1['id'];
											}
										}
										$i++;
									}
								}
							}
						}
						$i1++;
					}
				}				

				$texto.="
		<div id='encabezado'><h2>PAQUETE DE MATRÍCULA AÑO $ano_mat</h2></div>
		<div id='formulario'>
			<ul>";
		if(empty($mat_car_des)){
			$cp=$codenc.";";
			$texto.="
				<li>
   				   	<button type='button' class='bot_for' id='inf_fal_asi' onclick='abrir_enlace(&quot;$pag&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Paquete de Matrícula</button>
   				</li>
   				<li><br></li>";
   			$fec_rec_arc=$_SESSION['fec_env_doc_vir'];
   			if($fec>=$fec_rec_arc){
	   			$obj_bd1 = new data();
				$obj_bd1->bd_base($obj_bd1->bdatos_car);
				$sql="Select * from v01t where (cp0='M') and (cp1='$cod_est') and (cp4='$ano_mat') and ((cp10<>'') or (cp16<>''))";
				$obj_bd1->bd_consultar($sql);
				if ($obj_bd1->numregistros>0){
					if($_SESSION['ws_pay']!="1"){
						$texto.="
			   			<li>
				   			<div style='vertical-align:middle; background:#e1e4d7;border:1px solid #555;box-shadow: 0 0 3px #aaa;'>
								<img src='img/requerimientos.png' alt='!' width='5%' style='vertical-align:top;'/>
								<p style='width: 75%; display:inline-block; color:#000000; text-align:justify; font-size:1.5em;'>
									El pago de su matrícula aún no ha sido registrado completamente en nuestras bases de datos. Recuerde que el cupón de pagos se encuentra en el paquete de matrícula. Puede hacer uso de los medios electrónicos ingresando a la opción CARTERA / PENDIENTE. Si realizó el pago por algún medio de banca electrónica, el pago se registrará entre 24 y 48 horas después.
								</p>
							</div>
			   			</li>";
			   		}else{
			   			$texto.="
			   			<li>
				   			<div style='vertical-align:middle; background:#e1e4d7;border:1px solid #555;box-shadow: 0 0 3px #aaa;'>
								<img src='img/requerimientos.png' alt='!' width='5%' style='vertical-align:top;'/>
								<p style='width: 75%; display:inline-block; color:#000000; text-align:justify; font-size:1.5em;'>
									El pago de su matrícula aún no ha sido registrado completamente en nuestras bases de datos. Recuerde que el cupón de pagos se encuentra en el paquete de matrícula. Puede hacer uso de los medios electrónicos ingresando a la opción CARTERA / PENDIENTE. Si realizó el pago por algún medio de banca electrónica, diferente a PSE, el pago se registrará entre 24 y 48 horas después.
								</p>
							</div>
			   			</li>";
			   		}
				}else{
					$sql="Select * from v01t where (cp0='M') and (cp1='$cod_est') and (cp4='$ano_mat')";
					$obj_bd1->bd_consultar($sql);
					if ($obj_bd1->numregistros>0){
						$variables="c=".$codenc."&n=".$nomenc."&g=".$graenc;
						$texto.="
						<li>
		   				   	<button type='button' class='bot_for' id='inf_fal_asi' onclick='accion_enlace(&quot;$pag1&quot;,&quot;$variables&quot;)'><i class='fa fa-upload fa-fw'></i>Enviar Documentos</button>
		   				</li>";
		   			}else{
		   				if($_SESSION['ws_pay']!="1"){
							$texto.="
				   			<li>
					   			<div style='vertical-align:middle; background:#e1e4d7;border:1px solid #555;box-shadow: 0 0 3px #aaa;'>
									<img src='img/requerimientos.png' alt='!' width='5%' style='vertical-align:top;'/>
									<p style='width: 75%; display:inline-block; color:#000000; text-align:justify; font-size:1.5em;'>
										El pago de su matrícula aún no ha sido registrado completamente en nuestras bases de datos. Recuerde que el cupón de pagos se encuentra en el paquete de matrícula. Puede hacer uso de los medios electrónicos ingresando a la opción CARTERA / PENDIENTE. Si realizó el pago por algún medio de banca electrónica, el pago se registrará entre 24 y 48 horas después.
									</p>
								</div>
				   			</li>";
				   		}else{
				   			$texto.="
				   			<li>
					   			<div style='vertical-align:middle; background:#e1e4d7;border:1px solid #555;box-shadow: 0 0 3px #aaa;'>
									<img src='img/requerimientos.png' alt='!' width='5%' style='vertical-align:top;'/>
									<p style='width: 75%; display:inline-block; color:#000000; text-align:justify; font-size:1.5em;'>
										El pago de su matrícula aún no ha sido registrado completamente en nuestras bases de datos. Recuerde que el cupón de pagos se encuentra en el paquete de matrícula. Puede hacer uso de los medios electrónicos ingresando a la opción CARTERA / PENDIENTE. Si realizó el pago por algún medio de banca electrónica, diferente a PSE, el pago se registrará entre 24 y 48 horas después.
									</p>
								</div>
				   			</li>";
				   		}
		   			}
				}
			}else{
				$fec_rec_arc_let = date('d',strtotime($fec_rec_arc)).' de '.$obj_fun->mes_texto(date('m',strtotime($fec_rec_arc))).' de '.date('Y',strtotime($fec_rec_arc));
				$texto.="<li>
				   			<div style='vertical-align:middle; background:#e1e4d7;border:1px solid #555;box-shadow: 0 0 3px #aaa;'>
								<img src='img/requerimientos.png' alt='!' width='5%' style='vertical-align:top;'/>
								<p style='width: 75%; display:inline-block; color:#000000; text-align:justify; font-size:1.5em;'>
									Apreciada Familia, el botón para subir documentos se activará a partir del día ".$fec_rec_arc_let.", y dependerá de que se haya registrado el pago de la matrícula.
								</p>
							</div>
			   			</li>";
			}
   		}else{
   			$texto.="
   			<li>
	   			<div style='vertical-align:middle; background:#e1e4d7;border:1px solid #555;box-shadow: 0 0 3px #aaa;'>
					<img src='img/requerimientos.png' alt='!' width='5%' style='vertical-align:top;'/>
					<p style='width: 75%; display:inline-block; color:#000000; text-align:justify; font-size:1.5em;'>
						Para descargar el paquete de matrícula debe estar a paz y salvo por todo concepto.
					</p>
				</div>
   			</li>";
   		}
salir1:
   		$texto.="
   			</ul>
   		</div>";
			}
		}		
		return $texto;	
	}

	function familia_matriculas_iniciar_paquete(){
		$texto= "<script>window.location='pdf_".$_SESSION['ie']."/inf_con_mat.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function familia_matriculas_iniciar_documentos(){
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		@session_start();
		$ano=$_SESSION['ano_mat'];
		
		$obj_fun= new functions();
		$cod_est=$obj_fun->decrypt($codenc);
		$gra=$obj_fun->decrypt($graenc);
		$pag=$obj_fun->encrypt("familia_matriculas_iniciar_documentos_guardar");
		$texto.="<form action='page.php?p=$pag&c=$codenc&n=$nomenc&g=$graenc' method='post' name='frmdoc_mat' id='frmdoc_mat' enctype='multipart/form-data'>
					<div id='encabezado'><h2>Documentos para Matrícula A&ntilde;o $ano</h2></div>
					<div id='formulario' style='width:85%; display:inline-block;'>
						<ul>";
		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd1 = new data();
		$obj_bd1->bd_base($obj_bd1->bdatos_pacad.$ano);

		$nuevo ="";

		$obj_bd1->bd_consultar("Select * from m10t where (cod_est='$cod_est')");
		if ($obj_bd1->numregistros > 0)
		{
			$registro1 = $obj_bd1->bd_extraer();
			$nuevo = $registro1['nue'];
			$niv=$registro1['niv'];
			$tip_doc=$registro1['tip_doc'];
			$edad=$obj_fun->tiempo_transcurrido($registro1['fec_nac'],$fec,"NA");

			$reg_pad = "";
			$obj_bd1->bd_consultar("Select * from m12t where (cod_est='$cod_est')");
			if ($obj_bd1->numregistros > 0)
			{
				$registro2 = $obj_bd1->bd_extraer();
				$reg_pad = $registro2['reg_pad'];
			}

			$reg_mad = "";
			$obj_bd1->bd_consultar("Select * from m13t where (cod_est='$cod_est')");
			if ($obj_bd1->numregistros > 0)
			{
				$registro2 = $obj_bd1->bd_extraer();
				$reg_mad = $registro2['reg_pad'];
			}

			$obj_bd->bd_consultar("Select * from m27t where (niv='$niv')");
			if ($obj_bd->numregistros > 0){
				$r_niv = $obj_bd->bd_extraer();
				$val_niv = $r_niv['val'];
			}
		}
		if($nuevo==""){
			$obj_bd->bd_consultar("Select * from m32t where (est='1') and (env_vir='1') and (ins='') and (nue='') and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) order by cod, des");			
		}else{
			if($_SESSION['doc_ins']==""){
				$obj_bd->bd_consultar("Select * from m32t where (est='1') and (env_vir='1') and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) order by ins DESC, cod, des");
			}else{
				$obj_bd->bd_consultar("Select * from m32t where (est='1') and (env_vir='1') and (ins='') and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) order by cod, des");
			}
		}
		if ($obj_bd->numregistros > 0)
		{
			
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
				$ver_pad=$registro["ver_pad"];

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
				if($ver_pad!=0){
					if(($ver_pad=='1')&&($reg_pad=="N")){
						$mostrar=false;
					}
					if(($ver_pad=='2')&&($reg_mad=="N")){
						$mostrar=false;
					}
				}
				if(($sig=='T.I')||($sig=='TI')){
					$mostrar=false;
					if($edad>=7){
						if($nuevo=='1'){
							$mostrar=true;
						}else{
							if($tip_doc=="01"){
								$mostrar=true;
							}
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

					if($registro['ins']=='1'){
						$carpeta = "uploads/estudiantes/".$cod_est."/inscripcion/";						
					}else{
						$carpeta = "uploads/estudiantes/".$cod_est."/matricula/".$ano."/";						
					}
				    if (file_exists($carpeta)) {
					    $ficheros1  = scandir($carpeta);
						foreach ($ficheros1 as $archivo){
							if(!is_dir($archivo)){
								$path = pathinfo($archivo);
								if($path['filename'] ==$nom_vir){

									$enlace_archivo="<input type='file' name='txtnom_arc_".$i."' id='txtnom_arc_".$i."' accept='image/*,.pdf'>
													 <a href='".$carpeta.$archivo."?".filemtime($carpeta.$archivo)."' target='_blank'><i class='fa fa-print fa-fw'></i> ".$path['filename']."</a>";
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
	$texto.="			    <li>
					        <li><br></li>
					        
							<li style='text-align: center;'><input type='hidden' name='txtn_arc' id='txtn_arc' value='$i'>
								<button type='button' id='btnenviar' name='btnenviar' class='bot_for' title='' onclick='validar_enviar_documentos_matricula(this.id)'>Enviar >></button>
							</li>
						</ul>
					</div>
					<div style='width:13%; display:inline-block;vertical-align:top; background:#e1e4d7;border:1px solid #555;box-shadow: 0 0 3px #aaa;'>
						<img src='img/requerimientos.png' alt='!' width='30%' style='vertical-align:top;'/>
						<p style='width: 65%; display:inline-block; color:#000000;text-align:justify;font-size:0.8em;'>
						Verifique que los datos del estudiante sean correctos; que los archivos sean legibles y de fácil observación, evítese posibles molestias al requerirle reenviarlos. Gracias.	
						</p>
					</div>";
		$texto.="	
				</form>";
		return $texto;
	}

	function familia_matriculas_iniciar_documentos_guardar()
	{
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		$obj_fun= new functions();
		$cod_est=$obj_fun->decrypt($codenc);
		$nom_est=$obj_fun->decrypt($nomenc);
		$gra=$obj_fun->decrypt($graenc);
		
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		@session_start();
		$ano=$_SESSION['ano_mat'];
		$ano_lec=$_SESSION['ano_lec'];

		$carpeta = "uploads/";
		if (!file_exists($carpeta)) {
			mkdir($carpeta);
		}
		$carpeta = "uploads/estudiantes/";
		if (!file_exists($carpeta)) {
			mkdir($carpeta);
		    
		}
		$carpeta = "uploads/estudiantes/".$cod_est."/";
		if (!file_exists($carpeta)) {
			mkdir($carpeta);
		}

		$obj_bd = new data();
		$obj_bd->bd_base_gen();

		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();

		$obj_bd2 = new data ();
		$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);

		$obj_bd3 = new data ();
		$obj_bd3->bd_base($obj_bd3->bdatos_pacad.$ano);
		
		$err_arc="";
		$arc_sub=0;
		$nuevo ="";

		$obj_bd2->bd_consultar("Select * from m10t where (cod_est='$cod_est')");
		if ($obj_bd2->numregistros > 0)
		{
			$registro1 = $obj_bd2->bd_extraer();
			$nuevo = $registro1['nue'];
			$niv=$registro1['niv'];
			$tip_doc=$registro1['tip_doc'];
			$edad=$obj_fun->tiempo_transcurrido($registro1['fec_nac'],$fec,"NA");
			$ape_est=$registro1["ape_est"];
			$nom_est=$registro1["nom_est"];

			$reg_pad = "";
			$obj_bd2->bd_consultar("Select * from m12t where (cod_est='$cod_est')");
			if ($obj_bd2->numregistros > 0)
			{
				$registro2 = $obj_bd2->bd_extraer();
				$reg_pad = $registro2['reg_pad'];
			}

			$reg_mad = "";
			$obj_bd2->bd_consultar("Select * from m13t where (cod_est='$cod_est')");
			if ($obj_bd2->numregistros > 0)
			{
				$registro2 = $obj_bd2->bd_extraer();
				$reg_mad = $registro2['reg_pad'];
			}

			$obj_bd->bd_consultar("Select * from m27t where (niv='$niv')");
			if ($obj_bd->numregistros > 0){
				$r_niv = $obj_bd->bd_extraer();
				$val_niv = $r_niv['val'];
			}

		}
		if($nuevo==""){
			$obj_bd->bd_consultar("Select * from m32t where (est='1') and (env_vir='1') and (ins='') and (nue='') and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) order by cod, des");			
		}else{
			if($_SESSION['doc_ins']==""){
				$obj_bd->bd_consultar("Select * from m32t where (est='1') and (env_vir='1') and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) order by cod, des");
			}else{
				$obj_bd->bd_consultar("Select * from m32t where (est='1') and (env_vir='1') and (ins='') and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) order by cod, des");
			}						
		}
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
				$ver_pad=$registro["ver_pad"];

				if($registro['ins']=='1'){
					$carpeta = "uploads/estudiantes/".$cod_est."/inscripcion/";
					if (!file_exists($carpeta)) {
						mkdir($carpeta);
					}						
				}else{
					$carpeta = "uploads/estudiantes/".$cod_est."/matricula/";
					if (!file_exists($carpeta)) {
						mkdir($carpeta);
					}
					$carpeta = "uploads/estudiantes/".$cod_est."/matricula/".$ano."/";
					if (!file_exists($carpeta)) {
						mkdir($carpeta);
					}						
				}

				$mostrar=true;
				if($asi_est=="1"){
					$mostrar=false;
					$obj_bd2->bd_consultar("Select obl from v31t where (cod_doc='$cod') and (cod_est='$cod_est')");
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
				if($ver_pad!=0){
					if(($ver_pad=='1')&&($reg_pad=="N")){
						$mostrar=false;
					}
					if(($ver_pad=='2')&&($reg_mad=="N")){
						$mostrar=false;
					}
				}
				if($sig=='T.I'){
					$mostrar=false;
					if($edad>=7){
						if($tip_doc=='01'){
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
				    		if($registro['ins']==''){
						    	if($id==""){
									$obj_bd2->bd_consultar("Select * from m34t where (cod_est='".$cod_est."') and (cod_doc='$cod')");				
									if ($obj_bd2->numregistros==0)
									{
										$campos="cod_est, cod_doc, cor_env, fec, hor";
										$valores="'$cod_est', '$cod', '{$_SESSION['ema']}', '$fec', '$hor'";
										$obj_bd2->bd_insertar('m34t',$campos,$valores);
									}else{
										$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
										$valores="cor_env='{$_SESSION['ema']}', fec='$fec', hor='$hor'";
										$obj_bd2->bd_modificar_cond('m34t', $valores, $condicion);
									}
								}else{
									$obj_bd2->bd_consultar("Select * from m34t where (cod_est='".$cod_est."') and (cod_doc='$cod')");	
									if ($obj_bd2->numregistros>0)
									{
										$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
										$valores="cor_env='{$_SESSION['ema']}', fec='$fec', hor='$hor'";
										$obj_bd2->bd_modificar_cond('m34t', $valores, $condicion);
									}else{
										$campos="cod_est, cod_doc, cor_env, fec, hor";
										$valores="'$cod_est', '$cod', '{$_SESSION['ema']}', '$fec', '$hor'";
										$obj_bd2->bd_insertar('m34t',$campos,$valores);
									}
									
								}
							}else{
								if($id==""){
									$obj_bd1->bd_consultar("Select * from m33t where (cod_est='".$cod_est."') and (cod_doc='$cod')");				
									if ($obj_bd1->numregistros==0)
									{
										$campos="cod_est, cod_doc, cor_env, fec, hor";
										$valores="'$cod_est', '$cod', '{$_SESSION['ema']}', '$fec', '$hor'";
										$obj_bd1->bd_insertar('m33t',$campos,$valores);
									}else{
										$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
										$valores="cor_env='{$_SESSION['ema']}', fec='$fec', hor='$hor'";
										$obj_bd1->bd_modificar_cond('m33t', $valores, $condicion);
									}
								}else{
									$obj_bd1->bd_consultar("Select * from m33t where (cod_est='".$cod_est."') and (cod_doc='$cod')");	
									if ($obj_bd1->numregistros>0)
									{
										$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
										$valores="cor_env='{$_SESSION['ema']}', fec='$fec', hor='$hor'";
										$obj_bd1->bd_modificar_cond('m33t', $valores, $condicion);
									}else{
										$campos="cod_est, cod_doc, cor_env, fec, hor";
										$valores="'$cod_est', '$cod', '{$_SESSION['ema']}', '$fec', '$hor'";
										$obj_bd1->bd_insertar('m33t',$campos,$valores);
									}
									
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
			if($_SESSION['doc_ins']==""){
				$condicion="(cod_est='".$cod_est."') and (n_for>='9')";
			}else{
				$condicion="(cod_est='".$cod_est."') and (n_for='10')";
			}
			$valores="env_doc='1', fec_env='$fec'";
			$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);

			$cor_pad="";
			$obj_bd2->bd_consultar("Select * from m12t where (cod_est='".$cod_est."')");	
			if ($obj_bd2->numregistros>0){
				$registro2 = $obj_bd2->bd_extraer();		  
				$cor_pad=$registro2["cor"];
			}
			if($cor_pad!=""){
				$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
				$mensaje .= "Apreciado padre de familia o acudiente, <br><br>";
				$mensaje .= "Hemos recibido sus documentos de matrícula para la respectiva revisión. En cuanto sean aprobados, se le notificará que la matrícula ha sido oficializada.<br><br>";
				$mensaje .= $this->confidencial;

				$asunto = 'Documentos Recibidos';
			
				$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje);
			}	
			$cor_pad="";
			$obj_bd2->bd_consultar("Select * from m13t where (cod_est='".$cod_est."')");	
			if ($obj_bd2->numregistros>0)
			{
				$registro2 = $obj_bd2->bd_extraer();		  
				$cor_pad=$registro2["cor"];
			}
			if($cor_pad!=""){
				$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
				$mensaje .= "Apreciado padre de familia o acudiente, <br><br>";
				$mensaje .= "Hemos recibido sus documentos de matrícula para la respectiva revisión. En cuanto sean aprobados, se le notificará que la matrícula ha sido oficializada.<br><br>";
				$mensaje .= $this->confidencial;

				$asunto = 'Documentos Recibidos';
			
				$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje);
			}

			if($nuevo==''){
				
				$obj_bd4 = new data ();
				$ano_ant = $ano - 1;
				$obj_bd4->bd_base($obj_bd4->bdatos_pacad.$ano_ant);
				
				$obj_bd4->bd_consultar("Select ape_est, nom_est, gru, niv from m10t where (cod_est='".$cod_est."')");
					
				if ($obj_bd4->numregistros>0){
					$registro4 = $obj_bd4->bd_extraer();		  
					$gru_ant=$registro4["gru"];
					$niv_ant=$registro4["niv"];

					$obj_bd->bd_consultar("Select * from m27t where (niv='$niv_ant')");
					if ($obj_bd->numregistros > 0){
						$r_niv = $obj_bd->bd_extraer();
						$val_niv_ant = $r_niv['val'];
					}

					if($val_niv_ant<=0){
						$condicion_seccion = "((sec='0') or (sec='1') or (sec='5') or (sec='6'))";
					}else{
						if($val_niv_ant<=2){
							$condicion_seccion = "((sec='1') or (sec='2') or (sec='4') or (sec='5') or (sec='6'))";
						}else{
							if($val_niv_ant<=5){
								$condicion_seccion = "((sec='1') or (sec='2') or (sec='4') or (sec='5') or (sec='7'))";
							}else{
								if($val_niv_ant<=8){
									$condicion_seccion = "((sec='3') or (sec='4') or (sec='5') or (sec='8'))";
								}else{
									$condicion_seccion = "((sec='3') or (sec='4') or (sec='5') or (sec='9'))";
								}
							}
						}	
					}

					$condicion_64t = "((gru='".$gru_ant."') and (tip>'0')) or ((gru='-99') and (niv='$val_niv_ant') and (tip>'0')) or ((gru='-99') and (niv='-99') and ".$condicion_seccion." and (tip>'0'))";
					
				}
			}else{
				if($val_niv<=0){
					$condicion_seccion = "((sec='0') or (sec='1') or (sec='5') or (sec='6'))";
				}else{
					if($val_niv<=2){
						$condicion_seccion = "((sec='1') or (sec='2') or (sec='4') or (sec='5') or (sec='6'))";
					}else{
						if($val_niv<=5){
							$condicion_seccion = "((sec='1') or (sec='2') or (sec='4') or (sec='5') or (sec='7'))";
						}else{
							if($val_niv<=8){
								$condicion_seccion = "((sec='3') or (sec='4') or (sec='5') or (sec='8'))";
							}else{
								$condicion_seccion = "((sec='3') or (sec='4') or (sec='5') or (sec='9'))";
							}
						}
					}	
				}
				$condicion_64t = "((gru='".$gru."') and (tip>'0')) or ((gru='-99') and (niv='$val_niv') and (tip>'0')) or ((gru='-99') and (niv='-99') and ".$condicion_seccion." and (tip>'0'))";
			}
			
			$ced_pro="";
			$cor_pro=array();
			$nom_pro=array();
			if($nuevo=='1'){
				$sql="Select * from v64t where ".$condicion_64t." and (nue='1')";
			}else{
				$sql="Select * from v64t where ".$condicion_64t."";					
			}
			$obj_bd2->bd_consultar($sql,"no");
			$consulta_v64t = $sql;
			if ($obj_bd2->numregistros>0){
				$i_mat=0;
				while($i_mat<$obj_bd2->numregistros){
					$registro2 = $obj_bd2->bd_extraer();		  
					$ced_pro=$registro2["ced_pro"];

					$obj_bd3->bd_consultar("Select * from m02t where (ced_pro='".$ced_pro."')");	
					if ($obj_bd3->numregistros>0)
					{
						$registro3 = $obj_bd3->bd_extraer();
						$cor_pro[]=$registro3["cor_pro"];
						$nom_pro[]=$registro3["nom_pro"];
					}else{
						$obj_bd3->bd_consultar("Select * from m09t where (ced_pro='".$ced_pro."')");	
						if ($obj_bd3->numregistros>0)
						{
							$registro3 = $obj_bd3->bd_extraer();
							$cor_pro[]=$registro3["cor_pro"];
							$nom_pro[]=$registro3["nom_pro"];
						}
					}
					$i_mat++;
				}
			}
			if($this->cor_apo_mat!=''){
				$cor_pro[]=$this->cor_apo_mat;
				$nom_pro[]="colaborador";
			}				
			if(!empty($cor_pro)){
				foreach ($cor_pro as $key => $correo) {
					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
					
					$mensaje .= "Apreciado(a) ".$nom_pro[$key].",<br>";
					$mensaje .= "Hemos recibido los documentos de matrícula del siguiente estudiante:<br><br>";
					$mensaje .= "Código :<b>".$cod_est."</b><br>";
					$mensaje .= "Nombre :<b>".$ape_est." ".$nom_est."</b><br>";
					$mensaje .= "Grupo  :<b>".$gra."</b><br><br>";
					$mensaje .= "Ingrese a la plataforma a la opción MATRÍCULAS y luego haga clic en MATRICULAR<br><br>";
					
					$mensaje .= $this->confidencial;

					$asunto = $gra.' - Documentos Enviados para Matricular';
				
					$enviado=$obj_fun->enviar_email($correo,$asunto,$mensaje);
				}					
			}
			
			if($this->link_enc_mat!=""){
				$obj_bd2->bd_consultar("Select cod_est from m36t where (cod_est='".$cod_est."')");	
				if ($obj_bd2->numregistros==0){
					$campos="cod_est, cor_env, fec_not, hor_not";
					$valores="'$cod_est', '{$_SESSION['ema']}', '$fec', '$hor'";
					$obj_bd2->bd_insertar('m36t',$campos,$valores);
					print "<script>
							  if(navigator.appName.indexOf('Microsoft Internet Explorer')!=-1)
							  {
								  window.location='".$this->link_enc_mat."';
							  }
							  else
							  {
								  if(!window.open('".$this->link_enc_mat."','_blank'))
								  {
								  		alert('Las ventanas emergentes o POPUPS en este navegador están bloqueadas, por favor active las ventanas emergentes y reintente de nuevo.')
								  };
							   }
							</script>";
				}
			}			
			$texto='DOCUMENTOS ENVIADOS. \\n \\n Sus documentos han sido enviados para revisión. \\n \\n Siga pendiente de su correo electrónico.';
			$pag='index';
			print "<script>alert('".$texto."')</script>";
			/*print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";*/
			print "Consulta 64t: ".$consulta_v64t;
		}else{
			if($err_arc!=""){
				$pag=$obj_fun->encrypt('familia_matriculas_iniciar_documentos');
				print "<script>window.location='page.php?p=$pag&c=$codenc&n=$nomenc&g=$graenc'</script>";
			}else{
				$pag='index';
				print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
			}
		}
		return $texto;
	}

	function familia_seminarios(){
    	$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		$per=$this->buscar_periodo();
		
		$obj_fun= new functions();

		$cod=$obj_fun->decrypt($_REQUEST["c"]);
		$nom=$obj_fun->decrypt($_REQUEST["n"]);
		$gra=$obj_fun->decrypt($_REQUEST["g"]);

		$pag=$obj_fun->encrypt('familia_seminarios_guardar');
		$pag2=$obj_fun->encrypt('familia_seminarios_eliminar');

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$fec_act=date('Y-m-d', time());
		$fec_cie_ins_jor_lud=date('Y-m-d', time());

		@session_start();
		$fec_ape_sem = $_SESSION['fec_ape_sem'];
		$fec_cie_sem = $_SESSION['fec_cie_sem'];
		
		$combo="cbogrupos";
		$inscrito = false;
		$texto = "<div id='encabezado'><h2>{$_SESSION['nom_sem']}</h2></div>
					<form name='frmact_per' action='page.php?p=$pag&c=$codenc&n=$nomenc&g=$graenc' method='post' enctype='multipart/form-data'>
					<input type='hidden' name='txthoy' value='$fec'/>
					<input type='hidden' name='txtper' id='txtper' value='$per'/>
					<input type='hidden' name='txtcod' id='txtcod' value='$cod'>
					<div id='formulario'>
						<ul>
							<li>
								<label for='txtper2'>Per&iacute;odo</label>
								<input type='text' id='txtper2' value='$per' name='txtper2' required disabled/>
							</li>
							<li>";
		$mostrar=false;
		
		if($fec_cie_sem>=$fec_act){
			if($fec_ape_sem<=$fec_act){
				$mostrar=true;
				if($fec_ape_sem==$fec_act){
					$hora = date('H',time());
					if($hora<16){
						$mostrar=false;
						$texto.="<div id='encabezado'><h2>Recuerda que podrás hacer tu inscripción a partir de las 4:00 pm</h2></div>";
					}
				}
				/*if($fec_cie_sem==$fec_act){
					$hora = date('H',time());
					if($hora>=16){
						$mostrar=false;
						$texto.="<div id='encabezado'><h2>Recuerda que las inscripciones cerraron a las 4:00 pm</h2></div>";
					}
				}*/
			}else{
				$texto.="<div id='encabezado'><h2>Las inscripciones iniciarán el día ".date("d",strtotime($fec_ape_sem))." de ".$obj_fun->mes_texto(date("m",strtotime($fec_ape_sem)))." de ".date("Y",strtotime($fec_ape_sem))."</h2></div>";
			}
		}else{
			$obj_bd1 = new data();
			$obj_bd1->bd_consultar("Select * from v22t where (cp2='$per')");
			if($obj_bd1->numregistros>0){
				$texto.="<div id='encabezado'><h2>Las inscripciones cerraron el día ".date("d",strtotime($fec_cie_sem))." de ".$obj_fun->mes_texto(date("m",strtotime($fec_cie_sem)))." de ".date("Y",strtotime($fec_cie_sem))."</h2></div>";
			}
		}
		$texto.="</li>";
		if($mostrar){
			if($_SESSION['sem_pad']=='1'){
				if($_SESSION['cob_ind_pad_sem']=='1'){
					$texto.="<li>
								<label for='cbonum_asi'>Número de Asistentes</label>
								<select name='cbonum_asi' id='cbonum_asi' required>
									<option value=''>...</option>
									<option value='1'>1</option>
									<option value='2'>2</option>
								</select>
							</li>";
				}
			}
			for($j=1;$j<=$_SESSION['num_cic_jor'];$j++){
				$texto.="<div style='border: 1px solid #000;'>";
				$texto .= "	<li>
								<label for='cboseminarios'>";if($_SESSION['num_cic_jor']==1){$texto.=$_SESSION['nom_sem'];}else{$texto.="Ciclo ".$j;}$texto.=":</label>";
				$obj_bd = new data();
				$obj_bd->bd_consultar("Select v21t.id, cp0, cp1, cp2, cp3, cp5, m02t.nom_pro, m02t.ape_pro from (v21t INNER JOIN m02t ON v21t.cp4=m02t.ced_pro) where (cp3='$per') and ((cp8='0') or (cp8='$j')) order by cp0");
				if($obj_bd->numregistros>0){
					$texto .= "<select name='cboseminarios".$j."' id='cboseminarios".$j."' required";if($fec_cie_sem<$fec_act){$texto.=" disabled";}$texto.=" onChange='CargarDatosSeminario(&quot;$per&quot;,&quot;$j&quot;)'>
							 	<option value=''>Seleccione una opci&oacute;n...</option>";
					$i=1;
					$mae="";
					$lug="";
					$des="";
					while($i<=$obj_bd->numregistros){
						$registro=$obj_bd->bd_extraer();
						$id_sem=$registro['id'];
						$nom_sem=$registro['cp0'];
						$cup=$registro['cp5'];						

						$obj_bd1 = new data();
						$obj_bd1->bd_consultar("Select * from v22t where (cp0='$id_sem') and (cp1='$cod') and (cp2='$per')");
						if($obj_bd1->numregistros>0){
							$mae=$registro['nom_pro']." ".$registro['ape_pro'];
							$des=$registro['cp1'];
							$lug=$registro['cp2'];
							$texto .= "<option value='$id_sem' selected>$nom_sem (Inscrito)</option>";
							$inscrito = true;
						}else{
							$obj_bd1 = new data ();
							$obj_bd1->bd_consultar("Select cp0, count(cp0) from v22t where (cp2='$per') group by cp0 having (cp0='$id_sem')");
							if($obj_bd1->numregistros==0){
								$texto .= "<option value='$id_sem'>$nom_sem</option>";
							}else{
								$registro1=$obj_bd1->bd_extraer();
								$can_ins=$registro1[1];
								if($can_ins<$cup){
									$texto .= "<option value='$id_sem'>$nom_sem</option>";
								}
							}
						}
						$i++;
					}
				}else{
					$texto .= "<select name='cboseminario".$j."' id='cboseminario".$j."' disabled>
									<option value=''>Aún no se han creado opciones</option>";
				}

				$texto .= "		</select>
							</li>
							<li style='display: ";if($_SESSION['sem_pad']==''){$texto.="block";}else{$texto.="none";}$texto.=";'>
								<label for='txtmae".$j."'>Maestro:</label>
								<input type='text' id='txtmae".$j."' value='$mae' name='txtmae".$j."' readonly/>
							</li>
							<li>
								<label for='txtlug".$j."'>Lugar:</label>
								<input type='text' id='txtlug".$j."' value='$lug' name='txtlug".$j."' readonly/>
							</li>
							<li>
								<label for='txtdes".$j."'>Descripción:</label>
								<textarea cols='50' id='txtdes".$j."' name='txtdes".$j."' style='width:100%' readonly>$des</textarea>
							</li>
						</div>";
			}
		}
		$texto .= "			<li><br></li>
						</ul>
					</div>
				";
		if($inscrito==false){		
			if($mostrar==true){
				$texto.="<button type='submit' class='bot_for' name = 'guardar' id = 'guardar'>Guardar</button>";
			}
		}else{
			$texto.="<div id='encabezado'><h2>Ya estas Inscrito !</h2></div>";
		}
								
		$texto.="</form>";
		return $texto;
      }

	function familia_seminarios_guardar(){
		@session_start();
		$nom_usu=$_SESSION['nom_usu'];

		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		$obj_fun= new functions();
		$per_act=$this->buscar_periodo();

		date_default_timezone_set("America/Bogota");
		$fec_act=date('Y-m-d H:i', time());
		$hor_cre=date('H:i', time());
		$fec_cre=date('Y-m-d', time());
		
		$cod_est=$_POST['txtcod'];
		$id_sem=$_POST['cboseminarios'];

		$cp[0]=$id_sem;
		$cp[1]=$cod_est;
		$cp[2]=$per_act;
		$cp[3]="";
		$cp[4]=$nom_usu;
		$cp[5]=$fec_act;

		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd2 = new data ();

		$guardar=false;
		$obj_bd->bd_consultar("Select * from v21t where (id='".$id_sem."')");
		if($obj_bd->numregistros>0){
			$registro=$obj_bd->bd_extraer();
			$id_sem=$registro['id'];
			$cup=$registro['cp5'];						
			
			$obj_bd1->bd_consultar("Select cp0, count(cp0) from v22t where (cp2='$per_act') group by cp0 having (cp0='$id_sem')");
			if($obj_bd1->numregistros==0){
				$guardar=true;
			}else{
				$registro1=$obj_bd1->bd_extraer();
				$can_ins=$registro1[1];
				if($can_ins<$cup){
					$guardar=true;
				}else{
					//No hay cupo
					$texto="ADVERTENCIA !!\\n\\n Ya no hay cupo en este seminario.\\n\\n Reintente con otro.";
					print "<script>alert('".$texto."')</script>";
				}
			}
			if($guardar==true){
				$obj_bd2->bd_consultar("Select * from v22t where (cp1='".$cp[1]."') and (cp2='".$cp[2]."')");
				if($obj_bd2->numregistros==0)
				{
					$obj_bd3 = new data ();
					$obj_bd3->bd_guardar('v22t',$cp);
				}else{
					$obj_bd3 = new data ();
					$condicion="(cp1='".$cp[1]."') and (cp2='".$cp[2]."')";
					$valores="cp0='".$cp[0]."', usu='".$nom_usu."', fec_hor='".$fec_act."'";
					$obj_bd3->bd_modificar_cond('v22t',$valores,$condicion);
				}
				$texto="SOLICITUD EXITOSA !!\\n\\n Se ha reservado el cupo en el seminario.";
				print "<script>alert('".$texto."')</script>";
			}
		}
		
		//exit;
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('familia_seminarios');
		print "<script>window.location='page.php?p=$pag&c=$codenc&n=$nomenc&g=$graenc'</script>";
	}

	function familia_citas_confirmar(){
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$per=$this->buscar_periodo();

		$obj_fun = new functions();
		$id	=$obj_fun->decrypt($_REQUEST['cp']);
		$obj_bd = new data ();
		$condicion="id='".$id."'";
		$valores="con_cit = '1', fec_con='$fec', hor_con='$hor'";
		$obj_bd->bd_modificar_cond("v11t",$valores,$condicion);

		$texto='CITACIÓN! \\n \\n La cita ha sido confirmada.';
		print "<script>alert('".$texto."')</script>";

		$pag=$obj_fun->encrypt('index');
		print "<script>window.location='page.php?p=$pag'</script>";					
		return;		
	}

	function familia_convivencia(){
		$obj_fun= new functions();
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];
		$gru=$obj_fun->decrypt($_REQUEST["g"]);

		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());
		$per=$this->buscar_periodo();
		@session_start();
		$pub_res_com=$_SESSION['pub_res_com'];
			
		$fcnpf=date('Y-m-d',strtotime($_SESSION['fcnpf_'.$per]));
		if($fec<$fcnpf){
			$cod_est=$obj_fun->decrypt($codenc);
			$texto="<div id='encabezado'><h2>ANOTACIONES DE CONVIVENCIA (PERIODO: ".$per."°) (AÑO LECTIVO: ".$_SESSION['ano_lec'].")</h2></div>";

			$texto.="<div id='asignaturas_estudiante'>
						<ul>";				
							$obj_bd = new data();
							$obj_bd1 = new data();
							$obj_bd2 = new data();
							$obj_bd1->bd_consultar("SELECT ced_mae, nom_pro, ape_pro, cor_pro, m02t.tip, m02t.coo, m02t.rec, m02t.gen  FROM (v08t INNER JOIN m02t ON v08t.ced_mae=m02t.ced_pro) where (cod_est='$cod_est') and (v08t.per='$per') GROUP BY ced_mae ORDER BY nom_pro, ape_pro");
							if ($obj_bd1->numregistros > 0)
							{
								$i=1;
								while ($i<=$obj_bd1->numregistros){
									$r1 = $obj_bd1->bd_extraer();
									$ced_mae=$r1[0];
									$nom_pro=$r1[1];
									$ape_pro=$r1[2];
									$cor_pro=$r1[3];
									$tip=$r1[4];
									$coo=$r1[5];
									$rec=$r1[6];
									$gen=$r1[7];

									if($gen=='M'){$letra='o';}else{$letra='a';}

									$obj_bd->bd_consultar("SELECT fec, det, cla FROM v08t where (cod_est='$cod_est') and (ced_mae='$ced_mae') and (per='$per') ORDER BY fec");
									if ($obj_bd->numregistros > 0)
									{
										if($rec=='1'){
											if($gen=='M'){$letra='';}else{$letra='a';}
											$tipo_maestro='Rector';
										}else{
											if($coo=='1'){
												if($gen=='M'){$tipo_maestro='Coordinador Académico';}else{$tipo_maestro='Coordinadora Académica';}
											}else{
												if($tip=='1'){
													if($gen=='M'){$letra='';}else{$letra='a';}
													$tipo_maestro='Coordinador';
												}else{
													if($gen=='M'){$letra='o';}else{$letra='a';}
													$tipo_maestro='Maestr'.$letra;
												}
											}
										}
										$texto.="<li>
												<div id='enc_asignatura_".$i."' class='enc_asignatura' onclick='mostrar_ocultar_val_asignatura(&quot;$i&quot;)'>
													<div style='width: 3%; display: inline-block;'><img id='flecha_asignatura_".$i."' src='img/flecha_der.png' width='10' height='10'></div><div style='width: 96%; display: inline-block;'>$tipo_maestro : $nom_pro $ape_pro</div>
												</div>";
										$texto.="<div id='cont_val_asignatura_".$i."' class='cont_val_asignatura'>
												 <div id='val_asignatura_".$i."' class='val_asignatura'>
													<ul class='enc_val_asignatura'>
														<li>
															<div class='col_val_asignatura' style='width: 45%;'>Correo Electrónico</div>";
										$obj_bd2->bd_consultar("SELECT des FROM (v01t INNER JOIN m05t ON v01t.cod_asi=m05t.cod) WHERE (ced_pro='$ced_mae') and (gru='$gru')");
										if ($obj_bd2->numregistros > 0)
										{
											$texto.="		<div class='col_val_asignatura' style='width: 50%;'>Maestr".$letra." de:</div>";
										}
										$texto.="		</li>				
													</ul>
										  			<ul class='dat_val_asignatura'>
										  				<li>
										  					<div class='col_val_asignatura' style='width: 45%;'>$cor_pro</div>";
										if ($obj_bd2->numregistros > 0)
										{
											$texto.="		<div class='col_val_asignatura' style='width: 50%;'>";  					
											$k=1;
											while ($k<=$obj_bd2->numregistros){
												$r2 = $obj_bd2->bd_extraer();
												$des_asi=$r2[0];
												$texto.=$des_asi."-";
												$k++;
											}
											$texto.="		</div>";
										}
										$texto.="		</li>
													</ul>
													<ul class='enc_val_asignatura'>
														<li>
															<div class='col_val_asignatura' style='width: 10%;'>Fecha</div>
															<div class='col_val_asignatura' style='width: 5%; text-align: right;'></div>
															<div class='col_val_asignatura' style='width: 80%;'>Observación</div>
															
														</li>
													</ul>
										  			<ul class='dat_val_asignatura'>";
										 	$j=1;
											while($j<=$obj_bd->numregistros)
											{
												$r=$obj_bd->bd_extraer();
												switch ($r[2]) {
												  	case '1':
												  		$imagen="triste.png";
												  		break;
												  	case '2':
												  		$imagen="feliz.png";
												  		break;
												  	case '3':
												  		$imagen="modificar.png";
												  		break;
												  }			  
												$texto.="<li>
															<div class='col_val_asignatura' style='width: 10%;'>{$r[0]}</div>
															<div class='col_val_asignatura' style='width: 5%; text-align: right;'><img src='img/".$imagen."' width='25' height='25'></div>
													  		<div class='col_val_asignatura' style='width: 80%;'>{$r[1]}</div>
													  		
												  		</li>";
												$j++;	
											}
											
											$texto.="</ul>
										  			<ul class='enc_val_asignatura'>
										  				<li>
													  	<div></div>
													  	</li>
													</ul>
												</div>
												</div>";
									}else{
										$texto.="<li>
												<div id='enc_asignatura_".$i."' class='enc_asignatura'>
													<div style='width: 3%; display: inline-block;'></div><div style='width: 96%; display: inline-block;'>$nom_pro $ape_pro</div>
												</div>";
									}
									$texto.="</li>";
									$i++;
								}
							}
			$texto.="	</ul>
					</div>";
		}else{
			$texto="<article id='galeria-inicio'>
						<div class='flexslider'>
							<ul class='slides'>
								<li>";
			$per_act=$this->buscar_periodo_familia();
			if($_SESSION['des_bol']=="1"){
				if($per_act!=4){					
					$texto.="			<img src='img/cierre_ppff.jpg'/>";
				 }else{
				 	$texto.="			<img src='img/slides/resultado3.png'/>";
				}
			}else{
				$texto.="			<img src='img/cierre_ppff.jpg'/>";
			}
			$texto.="			</li>
							</ul>
						</div>
					</article>";
		}
		
		
		return $texto;
	}

	function familia_separar_cupo(){
		@session_start();
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		

		if(isset($_SERVER["HTTP_X_FORWARDED_FOR"])){ 
		    $ip1=$_SERVER['REMOTE_ADDR']; 
		    $ip2=$_SERVER['HTTP_X_FORWARDED_FOR']; 
		}else{ 
		    $ip1=$_SERVER['REMOTE_ADDR'];
		    $ip2="";
		}

		$obj_fun= new functions();
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];
		$cod=$obj_fun->decrypt($_REQUEST["c"]);

		$obj_bd = new data();
		$obj_bd->bd_base($obj_bd->bdatos_pacad.$obj_bd->ano_act);
		$obj_bd->bd_consultar("Select * from m10t where (cod_est='$cod')","No");
		if ($obj_bd->numregistros > 0)
		{
			$registro=$obj_bd->bd_extraer();
			$ape_est = ($registro['ape_est']);
			$nom_est = ($registro['nom_est']);
			$gru = ($registro['gru']);

			$obj_bd->bd_consultar("Select * from v47t where (cod_est='$cod')","No");
			if ($obj_bd->numregistros > 0)
			{
				$condicion="cod_est='".$cod."'";
				$valores="fec='$fec', hor='$hor', usu='".$_SESSION['ced']."', ip1='$ip1', ip2='$ip2'";
				$obj_bd->bd_modificar_cond("v47t",$valores,$condicion,"No");
			}else{
				$campos="cod_est, ape_est, nom_est, gru, fec, hor, usu, ip1, ip2";
				$valores="'$cod', '$ape_est', '$nom_est', '$gru', '$fec', '$hor', '".$_SESSION['ced']."', '$ip1', '$ip2'";
				$obj_bd->bd_insertar("v47t",$campos,$valores,"No");
			}
			$condicion="cod_est='".$cod."'";
			$valores="sep_cup = '1'";
			$obj_bd->bd_modificar_cond("m10t",$valores,$condicion,"No");

		}
		$obj_bd->bd_desconectar();

		$texto='Felicitaciones! \\n \\n Su cupo ha sido reservado con éxito. \\n \\n Recuerde que la aprobación de su cupo dependerá  del cumplimiento de las condiciones Institucionales establecidas para tal fin.';
		print "<script>alert('".$texto."')</script>";

		$pag=$obj_fun->encrypt('familia_estudiante');
		print "<script>window.location='page.php?p=$pag&c=$codenc&g=$graenc&n=$nomenc'</script>";					
		return;		
	}

	function familia_respuesta_pse(){
		switch ($_SESSION['nom_pas_pag']) {
			case '1':
				//paymentez
				$nom_img = "pse.png";
				break;
			case '2':
			    //wompi
				$nom_img = "wompi.png";
				break;				
			case '3':
				//Zona de Pagos
				$nom_img = "zonapagos.png";
				break;
			case '4':
				//epayco
				$nom_img = "epayco.png";
				break;
		}
		$texto="
		<div id='encabezado'><h2>Pagos por Pasarela/PSE</h2></div>";
		$texto.="
		<div id='formulario'>
			<ul>
				<li style='display:inline-block; width: 25%'>
					<img id='imagen' src='img/".$nom_img."' alt='Pago PSE' width='200px'>
				</li>
				<li style='display:inline-block; width:70%;'>
					<p style='font-size: 1.5em;'>Gracias por utilizar la pasarela de pagos.</p>
					<br>
					<p style='font-size: 1.5em;'>Es posible que deba esperar unos minutos para que pueda reintentar a hacer el pago o ver su transacción reflejada en el estado de cartera.</p>
				</li>
				
			</ul>
		</div>";
		return $texto;
	}

	function familia_respuesta_pse_aceptada(){
		switch ($_SESSION['nom_pas_pag']) {
			case '1':
				//paymentez
				$nom_img = "pse.png";
				break;
			case '2':
			    //wompi
				$nom_img = "wompi.png";
				break;				
			case '3':
				//Zona de Pagos
				$nom_img = "zonapagos.png";
				break;
			case '4':
				//epayco
				$nom_img = "epayco.png";
				break;
		}
		$texto="
		<div id='encabezado'><h2>Pagos por Pasarela/PSE</h2></div>";
		$texto.="
		<div id='formulario'>
			<ul>
				<li style='display:inline-block; width: 25%'>
					<img id='imagen' src='img/".$nom_img."' alt='Pago PSE' width='200px'>
				</li>
				<li style='display:inline-block; width:70%;'>
					<p style='font-size: 1.5em;'>Gracias por utilizar la pasarela de pagos. La transacción ha sido <font color='Red'>ACEPTADA</font>.</p>
					<br>
					<p style='font-size: 1.5em;'>Es posible que deba esperar unos minutos para que el reporte sea recibido desde su banco y ver su transacción reflejada en el estado de cartera.</p>
				</li>
				
			</ul>
		</div>";
		return $texto;
	}

	function familia_respuesta_pse_cancelada(){
		switch ($_SESSION['nom_pas_pag']) {
			case '1':
				//paymentez
				$nom_img = "pse.png";
				break;
			case '2':
			    //wompi
				$nom_img = "wompi.png";
				break;				
			case '3':
				//Zona de Pagos
				$nom_img = "zonapagos.png";
				break;
			case '4':
				//epayco
				$nom_img = "epayco.png";
				break;
		}
		$texto="
		<div id='encabezado'><h2>Pagos por Pasarela/PSE</h2></div>";
		$texto.="
		<div id='formulario'>
			<ul>
				<li style='display:inline-block; width: 25%'>
					<img id='imagen' src='img/".$nom_img."' alt='Pago PSE' width='200px'>
				</li>
				<li style='display:inline-block; width:70%;'>
					<p style='font-size: 1.5em;'>La transacción ha sido <font color='Red'>CANCELADA</font> o <font color='Red'>RECHAZADA</font>.</p>
					<br>
					<p style='font-size: 1.5em;'>Es posible que deba esperar unos minutos para que el reporte sea recibido desde su banco y pueda reintentar a hacer el pago.</p>
				</li>
				
			</ul>
		</div>";
		return $texto;
	}

	function familia_respuesta_pse_pendiente(){
		switch ($_SESSION['nom_pas_pag']) {
			case '1':
				//paymentez
				$nom_img = "pse.png";
				break;
			case '2':
			    //wompi
				$nom_img = "wompi.png";
				break;				
			case '3':
				//Zona de Pagos
				$nom_img = "zonapagos.png";
				break;
			case '4':
				//epayco
				$nom_img = "epayco.png";
				break;
		}
		$texto="
		<div id='encabezado'><h2>Pagos por Pasarela/PSE</h2></div>";
		$texto.="
		<div id='formulario'>
			<ul>
				<li style='display:inline-block; width: 25%'>
					<img id='imagen' src='img/".$nom_img."' alt='Pago PSE' width='200px'>
				</li>
				<li style='display:inline-block; width:70%;'>
					<p style='font-size: 1.5em;'>La transacción ha quedado <font color='Red'>PENDIENTE</font>.</p>
					<br>
					<p style='font-size: 1.5em;'>Es posible que deba esperar unos minutos para que el reporte sea recibido desde su banco y pueda reintentar a hacer el pago o ver su transacción reflejada en el estado de cartera.</p>
				</li>
				
			</ul>
		</div>";
		return $texto;
	}
}
?>