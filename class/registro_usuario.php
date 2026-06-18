<?php

class registro_usuario extends sources
{
	function usuario_maestro_formulario()
	{
		$cedenc=$_REQUEST['c'];
		$ieenc=$_REQUEST['ie'];
		$obj_fun= new functions();
		$ced=$obj_fun->decrypt($cedenc);
		$ie=$obj_fun->decrypt($ieenc);
		@session_start();
		$_SESSION['ie']=$ie;
		$pag=$obj_fun->encrypt("usuario_maestro_formulario_guardar");

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from m26t where (cod='$ie')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$nom_pla=trim($r['nom']);
		}

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m02t where (ced_pro='$ced')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();

			$obj_bd = new data();
			$obj_bd->bd_base_gen();
			$obj_bd->bd_consultar("Select * from m07t where (ced='$ced') and (ins='$ie') and (nom_usu!='') and (pas!='') and (cat!='3')");
			if ($obj_bd->numregistros == 0)
			{
				$texto="
				<div id='contenedor_ingreso'>
					<div id='ingreso' style='height: 85%'>
						<div id='encabezado_login'>
							<a href='".$this->dominio."'><img class='fade' alt='{$this->nombre_plantel}' src='img/logos_".$_SESSION['ie']."/identidad.png' width='".($this->logo_width/2)."' height='".($this->logo_height/2)."' /></a>
						</div>
						<h1>Registro de Maestros</h1>
						<div id='formulario'>
							<form name='frmregistro_maestro' method='post' action='page.php?p=$pag' target='_parent'>
								<input type='hidden' id='txtie' name='txtie' value='$ie'>
								<ul>
									<li>
										<input type='text' id='txtins' name='txtins' placeholder='Plantel Educativo' value='{$nom_pla}' class='txtfield' readonly/>
									</li>
								    <li>
										<input type='text' id='txtced' name='txtced' placeholder='Cédula' value='{$r['ced_pro']}' class='txtfield' readonly/>
									</li>
									<li>
										<input type='text' id='txtape' name='txtape' placeholder='Apellidos' value='{$r['ape_pro']}' class='txtfield' readonly/>
									</li>
									<li>
										<input type='text' id='txtnom' name='txtnom' placeholder='Nombres' value='{$r['nom_pro']}' class='txtfield' readonly/>
									</li>
									<li>
										<input type='text' id='txtnom_usu' name='txtnom_usu' placeholder='Nombre de Usuario' class='txtfield' tabindex='0' required autocomplete='off' onBlur='verificar_nombre_usuario()'/>
									</li>
									<li>
										<input type='password' id='txtpas' name='txtpas' placeholder='Password' class='txtfield' tabindex='1' required autocomplete='off'/>
									</li>
									<li>
										<input type='password' id='txtcon_pas' name='txtcon_pas' placeholder='Confirmar Password' class='txtfield' tabindex='2' required autocomplete='off'/>
									</li>
									<li><br></li>
									<li>
										<div class='center'><input type='button' name='loginbtn' id='loginbtn' class='flatbtn-blu hidemodal' value='Enviar' tabindex='3' onclick='registrar_maestro(this.id)'></div>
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
				</div>";
			}else{
				$obj_fun= new functions();
				$texto='USTED YA SE ENCUENTRA REGISTRADO. \\n \\n '.$r['nom_pro'].' Bienvenid@, ingrese su nombre de usuario y contraseña!';
				$pag='index';
				print "<script>alert('".$texto."')</script>";
				print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";

			}
		}
		
		session_unset();
		session_destroy();
		return $texto;	
	}

	function usuario_maestro_formulario_guardar()
	{	
		$obj_fun= new functions();
		$ie			=trim($_POST['txtie']);
		@session_start();
		$_SESSION['ie']=$ie;
		$ced		=trim($_POST['txtced']);
		$nom_usu	=trim($_POST['txtnom_usu']);
		$pas		=trim($_POST['txtpas']);

		$nom_usuenc=$obj_fun->encrypt($nom_usu);
		$pasenc=$obj_fun->encrypt($pas);

		date_default_timezone_set("America/Bogota");
			
		$fec=date('Y/m/d', time());
		$hor=date('H:i', time());

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from m07t where (ced='$ced') and (ins='$ie') and (cat!='3')");
		if ($obj_bd->numregistros == 0)
		{
			

			$campos 	= "ced, nom_usu, pas, fec_reg, hor_reg, ins, cat"; 
			$valores	= "'$ced', '$nom_usuenc', '$pasenc', '$fec', '$hor', '$ie','0'"; 
			$obj_bd->bd_insertar("m07t",$campos,$valores);

			$obj_fun= new functions();
			$texto='MAESTRO REGISTRADO. \\n \\n Bienvenid@, su registro se ha realizado con éxito! \\n \\n Ingrese su nombre de usuario y contraseña.';
			$pag='index';
			print "<script>alert('".$texto."')</script>";
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	
		}else{
			$r = $obj_bd->bd_extraer();
			if(($r['nom_usu']!='') and ($r['pas']!='')){
				$texto='USTED YA SE ENCUENTRA REGISTRADO. \\n \\n Ingrese su nombre de usuario y contraseña.';
				$pag='index';
				print "<script>alert('".$texto."')</script>";
				print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
			}else{
				$condicion 	= "(ced='$ced') and (ins='".$ie."') and (cat!='3')"; 
				$valores	= "nom_usu='$nom_usuenc', pas='$pasenc', fec_reg='$fec', hor_reg='$hor'"; 
				$obj_bd->bd_modificar_cond("m07t",$valores,$condicion);

				$texto='MAESTRO REGISTRADO. \\n \\n Bienvenid@, su registro se ha realizado con éxito! \\n \\n Ingrese su nombre de usuario y contraseña.';
				$pag='index';
				print "<script>alert('".$texto."')</script>";
				print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
			}
		}
		session_unset();
		session_destroy();				
		
	}
	
	function usuario_empleado_formulario()
	{
		$cedenc=$_REQUEST['c'];
		$ieenc=$_REQUEST['ie'];
		$obj_fun= new functions();
		$ced=$obj_fun->decrypt($cedenc);
		$ie=$obj_fun->decrypt($ieenc);
		@session_start();
		$_SESSION['ie']=$ie;
		$pag=$obj_fun->encrypt("usuario_empleado_formulario_guardar");

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from m26t where (cod='$ie')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$nom_pla=trim($r['nom']);
		}
		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m09t where (ced_pro='$ced')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$tip=$r['tip'];

			$obj_bd = new data();
			$obj_bd->bd_base_gen();
			if(($tip=="3")||($tip=="4")||($tip=="8")){
				$obj_bd->bd_consultar("Select * from m01t where (cp3='".$obj_fun->encrypt($ced)."') and (cp8='".$ieenc."')");
			}else{
				$obj_bd->bd_consultar("Select * from m07t where (ced='$ced') and (ins='".$_SESSION['ie']."') and (nom_usu!='') and (pas!='') and (cat!='3')");
			}
			if ($obj_bd->numregistros == 0)
			{
				$texto="
				<div id='contenedor_ingreso'>
					<div id='ingreso' style='height: 85%'>
						<div id='encabezado_login'>
							<a href='".$this->dominio."'><img class='fade' alt='{$this->nombre_plantel}' src='img/logos_".$_SESSION['ie']."/identidad.png' width='".($this->logo_width/2)."' height='".($this->logo_height/2)."' /></a>
						</div>
						<h1>Registro de Empleados</h1>
						<div id='formulario'>
							<form name='frmregistro_maestro' method='post' action='page.php?p=$pag' target='_parent'>
								<input type='hidden' id='txtie' name='txtie' value='$ie'>
								<input type='hidden' id='txttip' name='txttip' value='$tip'>
								<ul>
									<li>
										<input type='text' id='txtins' name='txtins' placeholder='Plantel Educativo' value='{$nom_pla}' class='txtfield' readonly/>
									</li>
								    <li>
										<input type='text' id='txtced' name='txtced' placeholder='Cédula' value='{$r['ced_pro']}' class='txtfield' readonly/>
									</li>
									<li>
										<input type='text' id='txtape' name='txtape' placeholder='Apellidos' value='{$r['ape_pro']}' class='txtfield' readonly/>
									</li>
									<li>
										<input type='text' id='txtnom' name='txtnom' placeholder='Nombres' value='{$r['nom_pro']}' class='txtfield' readonly/>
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
				$texto='USTED YA SE ENCUENTRA REGISTRADO. \\n \\n '.$r['nom_pro'].' Bienvenid@, ingrese su nombre de usuario y contraseña!';
				$pag='index';
				print "<script>alert('".$texto."')</script>";
				print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";

			}
		}
		session_unset();
		session_destroy();
		return $texto;	
	}

	function usuario_empleado_formulario_guardar()
	{
		$obj_fun= new functions();	
		$ie			=trim($_POST['txtie']);
		$tip		=($_POST['txttip']);
		@session_start();
		$_SESSION['ie']=$ie;
		$ced		=trim($_POST['txtced']);
		$nom_usu	=trim($_POST['txtnom_usu']);
		$pas		=trim($_POST['txtpas']);

		$nom_usuenc=$obj_fun->encrypt($nom_usu);
		$pasenc=$obj_fun->encrypt($pas);

		date_default_timezone_set("America/Bogota");
				
		$fec=date('Y/m/d', time());
		$hor=date('H:i', time());

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		if(($tip=="3")||($tip=="4")||($tip=="8")){
			$obj_bd->bd_consultar("Select * from m01t where (cp3='".$obj_fun->encrypt($ced)."') and (cp8='".$obj_fun->encrypt($ie)."')");
		}else{
			$obj_bd->bd_consultar("Select * from m07t where (ced='$ced') and (ins='".$ie."') and (cat!='3')");
		}
		if ($obj_bd->numregistros == 0)
		{
			$obj_bd1 = new data();
			$obj_bd1->bd_consultar("Select * from m09t where (ced_pro='$ced')");
			if ($obj_bd1->numregistros > 0)
			{
				$r1 = $obj_bd1->bd_extraer();
				switch ($tip) {
					case '3':
						$cat='1';
						$cp7='0';
						break;
					case '4':
						$cat='1';
						$cp7='1';
						break;
					case '8':
						$cat='1';
						$cp7='1';
						break;

					default:
						$cat='2';
						break;
				}

				if($cat=='1'){
					$nom=$r1['nom_pro']." ".$r1['ape_pro'];

					$campos 	= "cp0, cp1, cp2, cp3, cp4, cp5, cp6, cp7, cp8"; 
					$valores	= "'{$obj_fun->encrypt($nom)}', '$nom_usuenc', '$pasenc', '{$obj_fun->encrypt($ced)}', '{$obj_fun->encrypt($fec)}', '{$obj_fun->encrypt($hor)}', '{$obj_fun->encrypt('1')}','{$obj_fun->encrypt($cp7)}', '{$obj_fun->encrypt($ie)}'"; 
					$obj_bd->bd_insertar("m01t",$campos,$valores);
				}else{
					$campos 	= "ced, nom_usu, pas, fec_reg, hor_reg, ins, cat"; 
					$valores	= "'$ced', '$nom_usuenc', '$pasenc', '$fec', '$hor', '$ie','$cat'"; 
					$obj_bd->bd_insertar("m07t",$campos,$valores);
				}

				
				$texto='EMPLEADO REGISTRADO. \\n \\n '.$r['nom_pro'].' Bienvenid@, su registro se ha realizado con éxito! \\n \\n Ingrese su nombre de usuario y contraseña.';
				$pag='index';
				print "<script>alert('".$texto."')</script>";
				print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
			}
		}else{
			$r = $obj_bd->bd_extraer();
			if(($r['nom_usu']!='') and ($r['pas']!='')){
				$texto='USTED YA SE ENCUENTRA REGISTRADO. \\n \\n Ingrese su nombre de usuario y contraseña.';
				$pag='index';
				print "<script>alert('".$texto."')</script>";
				print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
			}else{
				$condicion 	= "(ced='$ced') and (ins='".$ie."') and (cat!='3')"; 
				$valores	= "nom_usu='$nom_usuenc', pas='$pasenc', fec_reg='$fec', hor_reg='$hor'"; 
				$obj_bd->bd_modificar_cond("m07t",$valores,$condicion);

				$texto='EMPLEADO REGISTRADO. \\n \\n '.$r['nom_pro'].' Bienvenid@, su registro se ha realizado con éxito! \\n \\n Ingrese su nombre de usuario y contraseña.';
				$pag='index';
				print "<script>alert('".$texto."')</script>";
				print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
			}	

		}
		session_unset();
		session_destroy();	
	}

	
	function validar_usuario()
	{
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$user = $_POST["txtusu_log"];
		$pas = $_POST["txtpas_log"];

		$obj_fun = new functions();
		$userenc=$obj_fun->encrypt($user);
		$pasenc=$obj_fun->encrypt($pas);

		
		$res=$obj_fun->verificar_usuario($userenc,$pasenc);
		/*$texto="<p>$res</p>";
		return $texto;*/
		@session_start();
		if($obj_fun->usuario_valido==0)
		{
			$obj_bd1 = new data ();
			$obj_bd1->bd_base_gen();		
			$condicion 	= "(nom_usu='$userenc')"; 
			$valores	= "fec_ult_ing='$fec', hor_ult_ing='$hor'"; 
			$obj_bd1->bd_modificar_cond("m07t",$valores,$condicion);
			
			$pag='index';
			if($_SESSION['categoria']!="cartera"){
				print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
			}else{
				print "<script>window.location='".$this->web_pag_car."/page.php?p=".$obj_fun->encrypt($pag)."&ds=".$dat_ses."'</script>";
			}
		}else{
			if($obj_fun->usuario_valido==1)
			{
				$texto='ACCESO NEGADO. \\n \\n Contraseña Incorrecta.';
				print "<script>alert('".$texto."')</script>";
			}
			else
			{
				if($obj_fun->usuario_valido==2)
				{
					$texto='ACCESO NEGADO. \\n \\n Verifique el nombre de usuario.';
					print "<script>alert('".$texto."')</script>";
				}
				else
				{
					if($obj_fun->usuario_valido==3)
					{
						$texto='ACCESO NEGADO. \\n \\n Digite el password.';
						print "<script>alert('".$texto."')</script>";
					}
					else
					{
						if($obj_fun->usuario_valido==4)
						{
							$texto='ACCESO NEGADO. \\n \\n Digite el nombre del usuario.';
							print "<script>alert('".$texto."')</script>";
						}
						else
						{
							$texto='ACCESO NEGADO. \\n \\n El usuario aún no ha sido activado. Disculpe las molestias.';
							print "<script>alert('".$texto."')</script>";
						}	
					}
				}
			}
			
			$pag='index';
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
		}
	}
	
	function recordar_contra()
	{
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("solicitud_contra");		
		$texto="
		<div id='contenedor_ingreso'>
			<div id='ingreso'>
				<div id='encabezado_login'>
					<a href='".$this->dominio."'><img class='fade' alt='{$this->nombre_plantel}' src='img/logos_".$_SESSION['ie']."/identidad.png' width='{$this->logo_width}' height='{$this->logo_height}' /></a>
				</div>
				<h1>Recordar Contrase&ntilde;a</h1>
				<div id='formulario'>
					<form name='frmlogin' method='post' action='page.php?p=$pag' target='_parent'>
						<ul>
							<li>
						        <label for='txtced'>Número de Identificación:</label>
			    				<input type='text' name='txtced' id='txtced' class='txtfield' tabindex='1' placeholder='Digite el documento del padre o la madre' required>
						    </li>
							<li><br></li>
							<li>
								<div class='center'><input type='submit' name='loginbtn' id='loginbtn' class='flatbtn-blu hidemodal' value='Solicitar Datos' tabindex='2'></div>
							</li>
							<li>
								<div style='padding: 5px 5px 5px;'>
									<a style='display: block;' href ='page.php?p=".$obj_fun->encrypt('index')."'>Regresar</a>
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

	function solicitud_contra(){
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("enviar_contra");
		$ced = trim($_POST["txtced"]);

		$ced = str_replace(".", "", $ced);
		$ced = str_replace(",", "", $ced);
		$ced = str_replace("-", "", $ced);

		date_default_timezone_set("America/Bogota");
		$ano_lec=date('Y', time());

		if ($ced!=""){
			$obj_bd = new data();
			$obj_bd1 = new data();
			$obj_bd1->bd_base_gen();
			$obj_bd1->bd_consultar("Select * from m07t where (ced='$ced')");
			if ($obj_bd1->numregistros == 0)
			{
				$texto='VERIFIQUE EL NÚMERO DEL DOCUMENTO!. \\n \\n No se encuentra registrado.';
				$pag='recordar_contra';
				print "<script>alert('".$texto."')</script>";
				print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
			}else{
				$registro1=$obj_bd1->bd_extraer();

				@session_start();
				$_SESSION['ie']=$registro1['ins'];
				$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano_lec,$_SESSION['ie']);

				switch ($registro1['cat']) {
					case '-1':
						$obj_bd->bd_consultar("Select * from m01t");
						if ($obj_bd->numregistros > 0)
						{   
							$registro = $obj_bd->bd_extraer();
							$ema = $obj_fun->decrypt($registro['cor_rec']);
						}
						break;
					case '0':
						$obj_bd->bd_consultar("Select * from m02t where (ced_pro='".$ced."')");
						if ($obj_bd->numregistros > 0){
							$registro = $obj_bd->bd_extraer();
							$ema = $registro['cor_pro'];
						}
						break;
					case '1':
						$obj_bd->bd_consultar("Select * from m09t where (ced_pro='".$ced."')");
						if ($obj_bd->numregistros > 0){
							$registro = $obj_bd->bd_extraer();
							$ema = $registro['cor_pro'];
						}
						break;
					case '2':
						$obj_bd->bd_consultar("Select * from m09t where (ced_pro='".$ced."')");
						if ($obj_bd->numregistros > 0){
							$registro = $obj_bd->bd_extraer();
							$ema = $registro['cor_pro'];
						}
						break;
					case '3':
						$obj_bd->bd_consultar ("Select * from m10t where num_doc='".$ced."'");
						if ($obj_bd->numregistros > 0)
						{
							$registro = $obj_bd->bd_extraer();
							$ema=$registro['cor_est'];
						}else{
							$obj_bd->bd_consultar ("Select * from m12t where ced='".$ced."' and reg_pad!='N'");
							if ($obj_bd->numregistros > 0)
							{
								$registro = $obj_bd->bd_extraer();
								$ema=$registro['cor'];
							}else{
								$obj_bd->bd_consultar ("Select * from m13t where ced='".$ced."' and reg_pad!='N'");
								if ($obj_bd->numregistros > 0)
								{
									$registro = $obj_bd->bd_extraer();
									$ema=$registro['cor'];
								}else{
									$obj_bd->bd_consultar ("Select * from m11t where (ced='".$ced."') and (cor!='')");
									if ($obj_bd->numregistros > 0)
									{
										$registro = $obj_bd->bd_extraer();
										$ema=$registro['cor'];
									}else{
										$obj_bd->bd_consultar ("Select * from m11t where (ced_con_adi='".$ced."') and (cor_con_adi!='')");
										if ($obj_bd->numregistros > 0)
										{
											$registro = $obj_bd->bd_extraer();
											$ema=$registro['cor_con_adi'];
										}else{							
											$obj_bd = new data();
											$obj_bd->bd_base($obj_bd->bdatos_pacad.($ano_lec+1));

											$obj_bd->bd_consultar ("Select * from m10t where num_doc='".$ced."'");
											if ($obj_bd->numregistros > 0){
												$registro = $obj_bd->bd_extraer();
												$ema=$registro['cor_est'];
											}else{
												$obj_bd->bd_consultar ("Select * from m12t where ced='".$ced."' and reg_pad!='N'");
												if ($obj_bd->numregistros > 0){
													$registro = $obj_bd->bd_extraer();
													$ema=$registro['cor'];
												}else{
													$obj_bd->bd_consultar ("Select * from m13t where ced='".$ced."' and reg_pad!='N'");
													if ($obj_bd->numregistros > 0){
														$registro = $obj_bd->bd_extraer();
														$ema=$registro['cor'];
													}else{
														$obj_bd->bd_consultar ("Select * from m11t where (ced='".$ced."') and (cor!='')");
														if ($obj_bd->numregistros > 0)
														{
															$registro = $obj_bd->bd_extraer();
															$ema=$registro['cor'];
														}else{
															$obj_bd->bd_consultar ("Select * from m11t where (ced_con_adi='".$ced."') and (cor_con_adi!='')");
															if ($obj_bd->numregistros > 0){
																$registro = $obj_bd->bd_extraer();
																$ema=$registro['cor_con_adi'];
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
						break;
				}

				$cedenc=$obj_fun->encrypt($ced);
				$emaenc=$obj_fun->encrypt($ema);

				$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
				$mensaje .= "Apreciado usuario, <br><br>";
				$mensaje .= "Hemos recibido una solicitud para recordar la contraseña de acceso al portal académico.<br><br>";
				$mensaje .= "Por favor para confirmar esta solicitud, haga click en el siguiente enlace para recibir los datos.<br><br>";
				$mensaje .= "<a href ='".$this->web_pag."/page.php?p=".$pag."&ced=".$cedenc."&ema=".$emaenc."'>Pulse Aqu&iacute; para finalizar el proceso</a><br><br>";
				$mensaje .= $this->confidencial;
				
				$asunto = 'Recuperación de Contraseña';
				
				$enviado=$obj_fun->enviar_email($ema,$asunto,$mensaje);
				if ($enviado)
				{
					$texto="RECUPERACIÓN DE CONTRASEÑA. \\n \\n Se ha enviado una solicitud de recuperación de datos a ".$ema." \\n \\n Revise también en la bandeja de CORREO NO DESEADO o de SPAM.";					
					print "<script>alert('".$texto."')</script>";
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";					
					return;
				}
				$_SESSION['ie']="";
				session_unset();
				session_destroy();
			}
		}
	}

	function enviar_contra()
	{
		$obj_fun= new functions();
		$ced=$obj_fun->decrypt($_REQUEST['ced']);
		$ema=$obj_fun->decrypt($_REQUEST['ema']);

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from m07t where (ced='$ced')");
		if ($obj_bd->numregistros > 0)
		{
			$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
			$mensaje .= "Apreciado usuario, <br><br>";
			$mensaje .= "Los datos de acceso al portal académico son: <br><br>";
			$i=0;
			while($i<$obj_bd->numregistros){
				$registro=$obj_bd->bd_extraer();
				@session_start();
				
				$_SESSION['ie']=$registro['ins'];
				$usu=$obj_fun->decrypt($registro['nom_usu']);
				$pas=$obj_fun->decrypt($registro['pas']);			
					
				
				$mensaje .= "Nombre de usuario    : " . $usu . "<br>";
				$mensaje .= "Contrase&ntilde;a    : " . $pas . "<br><br>";

				$i++;
			}
			
			$mensaje .= "Proteja sus contraseñas, recuerde que cualquier movimiento o registro que se realice con su usuario es de su total responsabilidad.<br><br>";
			$mensaje .= $this->confidencial;
			$asunto = 'Datos de Acceso';
		
			$enviado=$obj_fun->enviar_email($ema,$asunto,$mensaje);
			if ($enviado) 
			{
				$texto="RECUPERACIÓN DE CONTRASEÑA. \\n \\n Se han enviado los datos de acceso a ".$ema." \\n \\n Revise también en la bandeja de CORREO NO DESEADO o de SPAM.";
			}
			$_SESSION['ie']="";
			session_unset();
			session_destroy();		
		}

		print "<script>alert('".$texto."')</script>";
		print "<script>window.close();</script>";					
		return;
	}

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
					<a href='".$this->dominio."'><img class='fade' alt='{$this->nombre_plantel}' src='img/logos_".$_SESSION['ie']."/identidad.png' width='".($this->logo_width/2)."' height='".($this->logo_height/2)."' /></a>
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
								<a style='display: block;' href ='page.php?p=".$obj_fun->encrypt('index')."'>Regresar</a>
			  				</div>
						</li>
					</ul>
					
				</div>
			</div>
		</div>		
		";
		return $texto;	
	}

	function formulario_cambiar_contra()
	{
		@session_start();
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("solicitud_cambiar_contra");		
		$texto="
				<div id='encabezado'><h2>Cambiar Usuario / Contrase&ntilde;a</h2></div>
				<div id='formulario'>
					<form action='page.php?p=$pag' method='post' name='frmcambiar' class='contact_form'>
						<ul>
							<li><div>
								<input type='text' id='txtnom_usu' name='txtnom_usu' placeholder='Nombre de Usuario' title='Nombre de Usuario Actual' autocomplete='off' value='{$_SESSION['nom_usu']}' onBlur='verificar_nombre_usuario()' required/>
								<input type='hidden' id='txtnom_usu_ori' name='txtnom_usu_ori' value='{$_SESSION['nom_usu']}'>
								</div>	
							</li>
							<li><div>
								<input type='password' id='txtcon' name='txtcon' placeholder='Contraseña Actual' title='Contraseña Actual' autocomplete='off' required/>
								</div>
							</li>
							<li>
								<input type='password' name='txtnue_con' id='txtnue_con' placeholder='Nueva contraseña' title='Nueva contraseña' autocomplete='off' required/>
							</li>
							<li>
								<input type='password' name='txtcon_con' id='txtcon_con' placeholder='Confirme la contraseña' title='Confirme la contraseña' autocomplete='off' required/>
							</li>
							<li><br></li>
							<li>
								<button type='button' class='bot_for' name ='btnenviar' onclick='cambiar_contra()'>Enviar</button>
							</li>
						</ul>
					</form>
				</div>		
		";
		return $texto;	
	}

	function solicitud_cambiar_contra(){
		@session_start();	
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("cambiar_contra");

		$nom_usu	= $obj_fun->encrypt($_POST["txtnom_usu"]);
		$nom_usu_ori= $obj_fun->encrypt($_POST["txtnom_usu_ori"]);
		$con		= $obj_fun->encrypt($_POST["txtcon"]);
		$nue_con	= $obj_fun->encrypt($_POST["txtnue_con"]);

		if($nue_con==""){
			$nue_con=$con;
		}

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from m07t where (ced='{$_SESSION['ced']}') and (ins='{$_SESSION['ie']}') and (cat='{$_SESSION['cat']}')");	
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$pas=$registro['pas'];
			$cat=$registro['cat'];
			if ($con == $pas)
			{
				$ema=$_SESSION['ema'];
				$emaenc=$obj_fun->encrypt($ema);

				$ced=$_SESSION['ced'];
				$cedenc=$obj_fun->encrypt($ced);

				$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
				$mensaje .= "Apreciado usuario, <br><br>";
				$mensaje .= "Hemos recibido una solicitud para cambiar sus datos de acceso.<br><br>";
				$mensaje .= "Por favor para confirmar esta solicitud, haga click en el siguiente enlace.<br><br>";
				$mensaje .= "<a href ='".$this->web_pag."/page.php?p=".$pag."&nc=".$nue_con."&ced=".$cedenc."&nu=".$nom_usu."&ins=".$_SESSION['ie']."&cat=".$cat."'>Pulse Aqu&iacute; para finalizar el proceso</a><br><br>";
				$mensaje .= $this->confidencial;
			
				$asunto = 'Cambiar Contraseña';
			
				$enviado=$obj_fun->enviar_email($ema,$asunto,$mensaje);
				if ($enviado){
					print "<script>alert('Se ha enviado una solicitud de cambio de datos de acceso a su correo electrónico. \\n \\n Revise también en la bandeja de CORREO NO DESEADO o de SPAM')</script>";
					$pag='cerrar_sesion';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";						
				}
			}else{
					$texto='ADVERTENCIA!. \\n \\n La contraseña actual no es correcta.';
					$pag='formulario_cambiar_contra';
					print "<script>alert('".$texto."')</script>";
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";									
			}
		}
	}	

	function cambiar_contra()
	{
		
		$obj_fun= new functions();
		$con		= $_REQUEST["nc"];
		$nom_usu	= $_REQUEST["nu"];
		$ins		= $_REQUEST["ins"];
		$cat		= $_REQUEST["cat"];
		$ced		= $obj_fun->decrypt($_REQUEST["ced"]);
		
		$obj_bd2 	= new data();
		$obj_bd2->bd_base_gen();
		$condicion 	= "(ced ='{$ced}') and (ins='$ins') and (cat='$cat')";
		$valores 	= "pas = '$con', nom_usu='$nom_usu'";
		$obj_bd2->bd_modificar_cond("m07t",$valores,$condicion);

		print "<script>alert('Los datos de acceso se han modificado')</script>";
		print "<script>window.close();</script>";
	}

	function guardar_autorizacion(){
		date_default_timezone_set("America/Bogota");
		$fec=date('Y/m/d', time());
		$hor=date('H:i', time());
		if($_SERVER["HTTP_X_FORWARDED_FOR"]){ 
			$ip1=$_SERVER['REMOTE_ADDR']; 
			$ip2=$_SERVER['HTTP_X_FORWARDED_FOR']; 
		}else{ 
			$ip1=$_SERVER['REMOTE_ADDR'];
			$ip2="";
		}

		@session_start();
		$nom_usu=$_SESSION['nom_usu'];
		$ins_edu=$_SESSION['ie'];

		$obj_fun= new functions();

		$obj_bd2 	= new data();
		$obj_bd2->bd_base_gen();
		$condicion 	= "(nom_usu='".$obj_fun->encrypt($nom_usu)."') and (ins='$ins_edu')";
		$valores 	= "ace_pol = '1', fec_ace_pol='$fec', hor_ace_pol='$hor', ip1_ace_pol='$ip1', ip2_ace_pol='$ip2'";
		$obj_bd2->bd_modificar_cond("m07t",$valores,$condicion);

		$_SESSION['ace_pol']='1';

		print "<script>window.location='page.php?p=".$obj_fun->encrypt('index')."'</script>";
	}

	function registrar_usuario()
	{
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("formulario_registro");		
		$texto="
		<div id='contenedor_ingreso'>
			<div id='ingreso'>
				<div id='encabezado_login'>
					<a href='".$this->dominio."'><img class='fade' alt='{$this->nombre_plantel}' src='img/logos_".$_SESSION['ie']."/identidad.png' width='{$this->logo_width}' height='{$this->logo_height}' /></a>
				</div>
				<h1>Registro de Usuario</h1>
				<div id='formulario'>
					<form name='frmlogin' method='post' action='page.php?p=$pag' target='_parent'>
						<ul>
							<li>
						        <label for='txtced'>Número de Identificación:</label>
			    				<input type='text' name='txtced' id='txtced' class='txtfield' tabindex='1' placeholder='Digite el número de documento' required>
						    </li>
							<li><br></li>
							<li>
								<div class='center'><input type='submit' name='loginbtn' id='loginbtn' class='flatbtn-blu hidemodal' value='Continuar' tabindex='2'></div>
							</li>
							<li>
								<div style='padding: 5px 5px 5px;'>
									<a style='display: block;' href ='page.php?p=".$obj_fun->encrypt('index')."'>Regresar</a>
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

	function formulario_registro(){
		$obj_fun= new functions();
		$ced = trim($_POST["txtced"]);

		$ced = str_replace(".", "", $ced);
		$ced = str_replace(",", "", $ced);
		$ced = str_replace("-", "", $ced);

		date_default_timezone_set("America/Bogota");
		$ano_lec=date('Y', time());

		$log="Cedula digitada : ".$ced."\n\n";
		file_put_contents("Log_registro.log",$log,FILE_APPEND);

		if ($ced!=""){
			$obj_bd = new data();

			$obj_bd1 = new data();
			$obj_bd1->bd_base_gen();
			$obj_bd2 = new data();
			$obj_bd2->bd_base_gen();

			$obj_bd1->bd_consultar("Select * from m26t order by id");
			if ($obj_bd1->numregistros > 0){
				$i=0;
				$encontrado=0;
				while(($i<$obj_bd1->numregistros)&&($encontrado==false)){
					$registro1=$obj_bd1->bd_extraer();
					$ins=$registro1['cod'];

					$obj_bd = new data();
					$obj_bd->bd_base($obj_bd->bdatos_pacad.($ano_lec),$ins);

					$log="Bdatos : ".$obj_bd->bdatos."\n\n";
					file_put_contents("Log_registro.log",$log,FILE_APPEND);

					$obj_bd->bd_consultar("Select * from m02t where (ced_pro='".$ced."')");
					if ($obj_bd->numregistros > 0){
						$encontrado=1;
						$obj_bd2->bd_consultar("Select * from m07t where (ced='$ced') and (ins='$ins') and (cat='0') and (nom_usu!='') and (pas!='')");
						if($obj_bd2->numregistros == 0){
							$encontrado=2;
							$pag=$obj_fun->encrypt("usuario_maestro_formulario");
							$cedenc=$obj_fun->encrypt($ced);
							$ieenc=$obj_fun->encrypt($ins);
							print "<script>window.location='page.php?p=".$pag."&c=".$cedenc."&ie=".$ieenc."'</script>";
							break;
						}
					}
					$obj_bd->bd_consultar("Select * from m09t where (ced_pro='".$ced."')");
					if ($obj_bd->numregistros > 0){
						$encontrado=1;
						$registro=$obj_bd1->bd_extraer();
						$tip=$registro['tip'];
						if(($tip=="3")||($tip=="4")||($tip=="8")){
							$cat="1";
						}else{
							$cat="2";
						}
						$obj_bd2->bd_consultar("Select * from m07t where (ced='$ced') and (ins='$ins') and (cat='$cat') and (nom_usu!='') and (pas!='')");
						if($obj_bd2->numregistros == 0){
							$encontrado=2;
							$pag=$obj_fun->encrypt("usuario_empleado_formulario");
							$cedenc=$obj_fun->encrypt($ced);
							$ieenc=$obj_fun->encrypt($ins);
							print "<script>window.location='page.php?p=".$pag."&c=".$cedenc."&ie=".$ieenc."'</script>";
							break;
						}
					}
					$obj_bd->bd_consultar("Select * from m10t where (num_doc='".$ced."')");
					if ($obj_bd->numregistros > 0){
						$encontrado=1;
						$obj_bd2->bd_consultar("Select * from m07t where (ced='$ced') and (ins='$ins') and (cat='3') and (nom_usu!='') and (pas!='')");
						if($obj_bd2->numregistros == 0){
							$encontrado=2;
							$pag=$obj_fun->encrypt("registro_familia_formulario");
							$cedenc=$obj_fun->encrypt($ced);
							$ieenc=$obj_fun->encrypt($ins);
							print "<script>window.location='page.php?p=".$pag."&c=".$cedenc."&ie=".$ieenc."&perfil=Estudiante'</script>";
							break;
						}
					}
					$obj_bd->bd_consultar("Select * from m12t where (ced='".$ced."')");
					if ($obj_bd->numregistros > 0){
						$encontrado=1;
						$obj_bd2->bd_consultar("Select * from m07t where (ced='$ced') and (ins='$ins') and (cat='3') and (nom_usu!='') and (pas!='')");
						if($obj_bd2->numregistros == 0){
							$encontrado=2;
							$pag=$obj_fun->encrypt("registro_familia_formulario");
							$cedenc=$obj_fun->encrypt($ced);
							$ieenc=$obj_fun->encrypt($ins);
							print "<script>window.location='page.php?p=".$pag."&c=".$cedenc."&ie=".$ieenc."'</script>";
							break;
						}
					}
					$obj_bd->bd_consultar("Select * from m13t where (ced='".$ced."')");
					if ($obj_bd->numregistros > 0){
						$encontrado=1;
						$obj_bd2->bd_consultar("Select * from m07t where (ced='$ced') and (ins='$ins') and (cat='3') and (nom_usu!='') and (pas!='')");
						if($obj_bd2->numregistros == 0){
							$encontrado=2;
							$pag=$obj_fun->encrypt("registro_familia_formulario");
							$cedenc=$obj_fun->encrypt($ced);
							$ieenc=$obj_fun->encrypt($ins);
							print "<script>window.location='page.php?p=".$pag."&c=".$cedenc."&ie=".$ieenc."'</script>";
							break;
						}
					}
					$obj_bd->bd_consultar("Select * from m11t where (ced='".$ced."')");
					if ($obj_bd->numregistros > 0){
						$encontrado=1;
						$obj_bd2->bd_consultar("Select * from m07t where (ced='$ced') and (ins='$ins') and (cat='3') and (nom_usu!='') and (pas!='')");
						if($obj_bd2->numregistros == 0){
							$encontrado=2;
							$pag=$obj_fun->encrypt("registro_familia_formulario");
							$cedenc=$obj_fun->encrypt($ced);
							$ieenc=$obj_fun->encrypt($ins);
							print "<script>window.location='page.php?p=".$pag."&c=".$cedenc."&ie=".$ieenc."&perfil=Acudiente'</script>";
							break;
						}
					}
					$obj_bd->bd_consultar("Select * from m11t where (ced_con_adi='".$ced."')");
					if ($obj_bd->numregistros > 0){
						$encontrado=1;
						$obj_bd2->bd_consultar("Select * from m07t where (ced='$ced') and (ins='$ins') and (cat='3') and (nom_usu!='') and (pas!='')");
						if($obj_bd2->numregistros == 0){
							$encontrado=2;
							$pag=$obj_fun->encrypt("registro_familia_formulario");
							$cedenc=$obj_fun->encrypt($ced);
							$ieenc=$obj_fun->encrypt($ins);
							print "<script>window.location='page.php?p=".$pag."&c=".$cedenc."&ie=".$ieenc."&perfil=Acudiente'</script>";
							break;
						}
					}

					$obj_bd = new data();
					$obj_bd->bd_base($obj_bd->bdatos_pacad.($ano_lec+1),$ins);

					$obj_bd->bd_consultar("Select * from m02t where (ced_pro='".$ced."')");
					if ($obj_bd->numregistros > 0){
						$encontrado=1;
						$obj_bd2->bd_consultar("Select * from m07t where (ced='$ced') and (ins='$ins') and (cat='0') and (nom_usu!='') and (pas!='')");
						if($obj_bd2->numregistros == 0){
							$encontrado=2;
							$pag=$obj_fun->encrypt("usuario_maestro_formulario");
							$cedenc=$obj_fun->encrypt($ced);
							$ieenc=$obj_fun->encrypt($ins);
							print "<script>window.location='page.php?p=".$pag."&c=".$cedenc."&ie=".$ieenc."'</script>";
							break;
						}
					}
					$obj_bd->bd_consultar("Select * from m09t where (ced_pro='".$ced."')");
					if ($obj_bd->numregistros > 0){
						$encontrado=1;
						$registro=$obj_bd1->bd_extraer();
						$tip=$registro['tip'];
						if(($tip=="3")||($tip=="4")||($tip=="8")){
							$cat="1";
						}else{
							$cat="2";
						}
						$obj_bd2->bd_consultar("Select * from m07t where (ced='$ced') and (ins='$ins') and (cat='$cat') and (nom_usu!='') and (pas!='')");
						if($obj_bd2->numregistros == 0){
							$encontrado=2;
							$pag=$obj_fun->encrypt("usuario_empleado_formulario");
							$cedenc=$obj_fun->encrypt($ced);
							$ieenc=$obj_fun->encrypt($ins);
							print "<script>window.location='page.php?p=".$pag."&c=".$cedenc."&ie=".$ieenc."'</script>";
							break;
						}
					}
					$obj_bd->bd_consultar("Select * from m10t where (num_doc='".$ced."')");
					if ($obj_bd->numregistros > 0){
						$encontrado=1;
						$obj_bd2->bd_consultar("Select * from m07t where (ced='$ced') and (ins='$ins') and (cat='3') and (nom_usu!='') and (pas!='')");
						if($obj_bd2->numregistros == 0){
							$encontrado=2;
							$pag=$obj_fun->encrypt("registro_familia_formulario");
							$cedenc=$obj_fun->encrypt($ced);
							$ieenc=$obj_fun->encrypt($ins);
							print "<script>window.location='page.php?p=".$pag."&c=".$cedenc."&ie=".$ieenc."&perfil=Estudiante'</script>";
							break;
						}
					}
					$obj_bd->bd_consultar("Select * from m12t where (ced='".$ced."')");
					if ($obj_bd->numregistros > 0){
						$encontrado=1;
						$obj_bd2->bd_consultar("Select * from m07t where (ced='$ced') and (ins='$ins') and (cat='3') and (nom_usu!='') and (pas!='')");
						if($obj_bd2->numregistros == 0){
							$encontrado=2;
							$pag=$obj_fun->encrypt("registro_familia_formulario");
							$cedenc=$obj_fun->encrypt($ced);
							$ieenc=$obj_fun->encrypt($ins);
							print "<script>window.location='page.php?p=".$pag."&c=".$cedenc."&ie=".$ieenc."'</script>";
							break;
						}
					}
					$obj_bd->bd_consultar("Select * from m13t where (ced='".$ced."')");
					if ($obj_bd->numregistros > 0){
						$encontrado=1;
						$obj_bd2->bd_consultar("Select * from m07t where (ced='$ced') and (ins='$ins') and (cat='3') and (nom_usu!='') and (pas!='')");
						if($obj_bd2->numregistros == 0){
							$encontrado=2;
							$pag=$obj_fun->encrypt("registro_familia_formulario");
							$cedenc=$obj_fun->encrypt($ced);
							$ieenc=$obj_fun->encrypt($ins);
							print "<script>window.location='page.php?p=".$pag."&c=".$cedenc."&ie=".$ieenc."'</script>";
							break;
						}
					}
					$obj_bd->bd_consultar("Select * from m11t where (ced='".$ced."')");
					if ($obj_bd->numregistros > 0){
						$encontrado=1;
						$obj_bd2->bd_consultar("Select * from m07t where (ced='$ced') and (ins='$ins') and (cat='3') and (nom_usu!='') and (pas!='')");
						if($obj_bd2->numregistros == 0){
							$encontrado=2;
							$pag=$obj_fun->encrypt("registro_familia_formulario");
							$cedenc=$obj_fun->encrypt($ced);
							$ieenc=$obj_fun->encrypt($ins);
							print "<script>window.location='page.php?p=".$pag."&c=".$cedenc."&ie=".$ieenc."&perfil=Acudiente'</script>";
							break;
						}
					}
					$obj_bd->bd_consultar("Select * from m11t where (ced_con_adi='".$ced."')");
					if ($obj_bd->numregistros > 0){
						$encontrado=1;
						$obj_bd2->bd_consultar("Select * from m07t where (ced='$ced') and (ins='$ins') and (cat='3') and (nom_usu!='') and (pas!='')");
						if($obj_bd2->numregistros == 0){
							$encontrado=2;
							$pag=$obj_fun->encrypt("registro_familia_formulario");
							$cedenc=$obj_fun->encrypt($ced);
							$ieenc=$obj_fun->encrypt($ins);
							print "<script>window.location='page.php?p=".$pag."&c=".$cedenc."&ie=".$ieenc."&perfil=Acudiente'</script>";
							break;
						}
					}

					$log="Institución : ".$ins."\n\n";
					file_put_contents("Log_registro.log",$log,FILE_APPEND);

					$i++;
				}
			}
			switch ($encontrado) {
				case '0':
					$texto='VERIFIQUE EL NÚMERO DEL DOCUMENTO!. \\n \\n No se encuentra en nuestras bases de datos, confirme en Secretaría Académica.';
					$pag='registrar_usuario';
					print "<script>alert('".$texto."')</script>";
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
					break;
				case '1':
					$obj_fun= new functions();
					$texto='USTED YA SE ENCUENTRA REGISTRADO!!. \\n \\n Ingrese a la Plataforma y utilice su nombre de usuario y contraseña!';
					print "<script>alert('".$texto."')</script>";
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
					break;
			}
		}
	}
}


?>