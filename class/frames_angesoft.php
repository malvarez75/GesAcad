<?php
class frames extends sources
{
	var $x; 
	var $n_f;
	var $matriculado;
	var $es_firefox;
	var $est_ant; //estudiante es antiguo
	
	public function __construct()
	{
		$this->x = "cen_1.jpg";	
		$this->n_f = 0;
	}
	
	function fpagina($pagina)
	{
		$texto=$this->meta().
			   $this->head_pag().	
			   $this->cuerpo($pagina);	
		return $texto;
	}
	
	function meta()
	{
		$texto="<!DOCTYPE html PUBLIC '-//W3C//DTD XHTML 1.0 Transitional//EN' 'http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd'>
				<html xmlns='http://www.w3.org/1999/xhtml' lang='es'>";
		return $texto;
	}
	function head_pag()
	{
		$obj_css = new registro_css();
		
		$texto="<head>
					<title>".$this->title." - Plataforma Académica</title>
					<meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
					<meta name='description' content='plataforma académica ".$this->title."'/>
					<meta name='viewport' content='width=device-width, initial-scale=1'>
					<link rel='shortcut icon' type='image/x-icon' href='img/logos_".$_SESSION['ie']."/logo.ico' /> 
					<link rel='author' type='text/plain' href='humans.txt'/>
					<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css'>
					<link rel='stylesheet' href='css/flexslider.css'/>
					<link rel='stylesheet' href='css/loading.css?v=".rand()."'>
					<link rel='stylesheet' href='css/mosaico.css?v=".rand()."'>
					<script src='https://ajax.googleapis.com/ajax/libs/jquery/2.0.3/jquery.min.js'></script>
					<script src='https://code.jquery.com/jquery-1.10.2.js'></script>
					<script src='js/jquery.flexslider.js'></script>
					<style>
					#text {display:none;color:red}
					</style>
					
					<script type='text/javascript'>
						$(window).load(function() {
							$('.flexslider').flexslider();
						});
					</script>
					<!--
					<script>
					    document.addEventListener('contextmenu', event => event.preventDefault());
					    document.addEventListener('keydown', function(event) {
					        if (event.key === 'F12' || (event.ctrlKey && event.shiftKey && event.key === 'I')) {
					            event.preventDefault();
					        }
					    });
					</script>-->
					
					<!--[if lt IE 9]>
						<script src='//html5shiv.googlecode.com/svn/trunk/html5.js'></script>
					<![endif]-->
					<script src='js/validaciones.js?v=".rand()."'></script>
					<script src='js/validaciones_convivencia.js?v=".rand()."'></script>
					<script src='js/validaciones_academico.js?v=".rand()."'></script>
					<script src='js/validaciones_listados.js?v=".rand()."'></script>
					<script src='js/validaciones_familia.js?v=".rand()."'></script>
					<script src='js/validaciones_administrador.js?v=".rand()."'></script>
					<script src='js/validaciones_jquery.js?v=".rand()."'></script>";
		if((isset($_SESSION['reg_adm']))&&($_SESSION['reg_adm']=='1')){
			$texto.="<script src='js/validaciones_administracion.js?v=".rand()."'></script>";
		}
		$texto.="	<script src='js/script_down.js?v=".rand()."'></script>
					<script src='js/script_upld.js?v=".rand()."'></script>
					<script src='select_cbo1_cbo2.js?v=".rand()."'></script>
					<script src='consulta_ajax.js?v=".rand()."'></script>";
		if((!isset($_SESSION['nom_usu']))&&(!isset($_SESSION['inscripcion']))){
			$texto.=$obj_css->login_css();
		}else{
			if(($_SESSION['ace_pol']=='1')||(!file_exists("txt/".$_SESSION['ie']."/autorizacion_datos.txt"))||($_SESSION['inscripcion']=="1")){
				$texto.=$obj_css->estilos_css()."
						".$obj_css->formularios_css()."
						".$obj_css->listados_css()."
						".$obj_css->tablas()."
						".$obj_css->calendario();
			}else{
				$texto.=$obj_css->login_css();
			}
		}
		$texto.="</head>";	
		return $texto;
	}

	function buscar_nivel($mat_gru,$nivel){
		$encontrado=0;
		$i=0;
		while(($i<count($mat_gru))and($encontrado==0)){
			if($mat_gru[$i]==$nivel){
				$encontrado=1;
			}
			$i++;
		}
		if($encontrado==1){
			$pos= $i-1;
		}else{
			$pos=-1;
		}
		return $pos;
	}
	
	function cuerpo($pagina)
	{
		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
		$ano_act=date('Y', time());
		@session_start();
		$per=$this->buscar_periodo();
		$obj_fun= new functions();
		$pagina1=$obj_fun->decrypt($pagina);
		$pos=strpos($pagina1,"secretaria_estudiantes_formulario");
		$pos1=strpos($pagina1,"academico_valoraciones_digitar");
		if((!isset($_SESSION['nom_usu']))&&($pagina1=='index')){
			$pag=$obj_fun->encrypt("validar_usuario");
			
			$texto="
			<BODY>

				<div id='contenedor_ingreso'>
					<div id='ingreso' style='float: right;right: 20px;'>
						<div id='encabezado_login'><a href='".$this->dominio."'>
						<img class='fade' alt='{$this->nombre_plantel}' src='img/logos_".$_SESSION['ie']."/identidad.png?v=".rand()."' height='{$this->logo_height}' />
						</a></div>
						<div id='formulario'>
							<form name='frmlogin' method='post' action='page.php?p=$pag' target='_parent'>
								<ul>
									<li>
								        <label for='txtusu_log'>Usuario:</label>
					    				<input type='text' name='txtusu_log' id='txtusu_log' class='txtfield' tabindex='1' required>
								    </li>
								    <p id='text'>Atención! Mayúsculas está activado.</p>
									<li>
								        <label for='txtpas_log'>Contraseña:</label>
					    				<input type='password' name='txtpas_log' id='txtpas_log' class='txtfield' tabindex='2' required>
								    </li>
									<li><br></li>
									<li style='padding:5px; margin: auto; text-align:center;'>
										<div class='center' style='display:inline-block;'><input type='submit' name='loginbtn' id='loginbtn' class='flatbtn-blu hidemodal' value='Ingresar' tabindex='3'></div>
										<div class='center' style='display:inline-block;'><a style='font-size: 1em;' href ='page.php?p=".$obj_fun->encrypt('registrar_usuario')."'><input type='button' name='Registrobtn' id='Registrobtn' class='flatbtn-blu hidemodal' value='Registrarse' tabindex='3'></a></div>
									</li>
									<li>
										<div style='padding: 5px 5px 5px; font-size: 0.7em;'>
											<a style='display: block;' href ='page.php?p=".$obj_fun->encrypt('recordar_contra')."'>&iquest;Olvid&oacute; su usuario o su contrase&ntilde;a?</a>
						  					<a style='display: block;' href ='page.php?p=".$obj_fun->encrypt('aviso_privacidad')."'>Aviso de privacidad</a>
						  				</div>
									</li>
								</ul>
							</form>
							
							<script>
							var input = document.getElementById('txtusu_log');
							var pasword = document.getElementById('txtpas_log');
							var text = document.getElementById('text');
							input.addEventListener('keyup', function(event) {
								if (event.getModifierState('CapsLock')) {
									text.style.display = 'block';
								}else{
									text.style.display = 'none';
								}
							});
							pasword.addEventListener('keyup', function(event) {
								if(event.getModifierState('CapsLock')){
								    text.style.display = 'block';
								}else{
								    text.style.display = 'none'
								}
							});
							</script>
						</div>
						<div style='text-align: right;'><br>
							Desarrollado por <a rel='author' href='https://www.poreducar.com' target='_blank'>PorEduCar</a> Todos los derechos reservados ©
						</div>
					</div>
				</div>
			</BODY>";
		}else{
			if((!isset($_SESSION['nom_usu']))&&($pagina1=='inscribir')){
				$pag=$obj_fun->encrypt("inscripciones_datos");
				$pag1=$obj_fun->encrypt("inscripciones_pse");
				$texto_inscripcion=file_get_contents("txt/".$_SESSION['ie']."/bienvenida_inscripcion.txt");
				$carpeta="img/";
				$archivo="ingresar.png";
				$texto="
				<BODY>
					<div id='contenedor_ingreso'>
						<div id='ingreso'>
							<div id='encabezado_login'><a href='".$this->dominio."'>
							<img class='fade' alt='{$this->nombre_plantel}' src='img/logos_".$_SESSION['ie']."/identidad.png' height='100' />
							</a></div>
							<div id='formulario'>
								<form name='frmlogin' method='post' action='page.php?p=$pag&ie_ins=".$_SESSION['ie']."' target='_parent'>
									<ul>
										<li>
									        <p style='font-size:2em;'>Bienvenidos!</p>
									    </li>
										<li><br></li>
										<li>
									        <p style='font-size:1.2em; text-align: justify;'>$texto_inscripcion</p>
									    </li>
									    <li><br></li>
									    <li style='padding:5px; margin: auto; text-align:center;'>
											<div class='center' style='display:inline-block;' title='Ingresar datos del estudiante'><a href ='page.php?p=$pag&ie_ins=".$_SESSION['ie']."'>
													<img src='".$carpeta.$archivo."?".filemtime($carpeta.$archivo)."' height='150px'>
													<span style='display: block;'>Ingresar al Formulario de Inscripción</span></a>
											</div>";
											
				$texto.="				</li>
										<li><br></li>
										
										<li>
											<div style='padding: 5px 5px 5px; font-size: 0.7em;'>
							  					<a style='display: block;' href ='page.php?p=".$obj_fun->encrypt('aviso_privacidad_inscribir')."'>Aviso de privacidad</a>
							  				</div>
										</li>
									</ul>
								</form>
							</div>
							<div style='text-align: right;'><br>
								Desarrollado por <a rel='author' href='https://www.poreducar.com' target='_blank'>PorEduCar</a> Todos los derechos reservados ©
							</div>
						</div>
					</div>
				</BODY>";

			}else{
				if(((isset($_SESSION['nom_usu']))&&($_SESSION['nom_usu']!=''))and($pagina1=='index')and($_SESSION['ace_pol']!='1')and(file_exists("txt/".$_SESSION['ie']."/autorizacion_datos.txt"))){
					$pag=$obj_fun->encrypt("guardar_autorizacion");
					$pag2=$obj_fun->encrypt("cerrar_sesion");
					$texto_archivo = file_get_contents("txt/".$_SESSION['ie']."/autorizacion_datos.txt");
					$texto_archivo =  mb_convert_encoding($texto_archivo, 'UTF-8', mb_detect_encoding($texto_archivo, 'UTF-8, ISO-8859-1', true));
					$texto_archivo = str_replace("<nombre_plantel>",$this->nombre_plantel,$texto_archivo);
					$texto_archivo = str_replace("<ruta_politica_tratamiento>",$this->pol_dat,$texto_archivo);
					$texto="
					<BODY>
					<div id='contenedor_ingreso'>
						<div id='ingreso'>
							<div id='encabezado_login'>
								<a href='".$this->dominio."'><img class='fade' alt='{$this->nombre_plantel}' src='img/logos_".$_SESSION['ie']."/identidad.png' height='100' /></a>
							</div>
							<h1>Autorización Tratamiento de Datos Personales </h1>
							<div id='formulario'>
								<form name='frmlogin' method='post' action='page.php?p=$pag' target='_parent'>
									<ul>
										<li><div id='autorizacion-datos' style='width:100%; max-height:250px; overflow:auto; border:1px solid #ccc; padding:10px; font-size:11px; line-height:1.5; background:#f9f9f9;'>
						    					".$texto_archivo."
						    				</div>
									    </li>
										<li><br></li>
										<li><br><p id='txtleido' style='font-size: 1em;color: #000000;'><input type='checkbox' name='chkace_pol' id='chkace_pol' value='1' onChange='verificar_autorizado(this);'><label for='chkace_pol'><span></span></label>
											He leido y acepto la <a href='".$this->pol_dat."' style='font-size: 1em;'>política de privacidad</a> y tratamieto de datos personales</p>
										</li>
										<li>
											<div class='center'><input type='button' name='loginbtn' id='loginbtn' class='flatbtn-blu hidemodal' value='Acepto' tabindex='3' onclick='aceptar_autorizado();'></div>
										</li>

										<li>
											<div style='padding: 5px 5px 5px;'>
												<a style='display: block;' href ='page.php?p=".$pag2."'>Salir sin Aceptar</a>
							  				</div>
										</li>
									</ul>
								</form>
								
							</div>
						</div>
					</div>
					</BODY>		
					";
				}else{
					if(($pos!==false)||($pos1!==false)){
						if(($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0')){
							$texto="<BODY>";
						}else{
							$texto="
								<script type='text/javascript'>
								    window.history.forward();
								    function sinVueltaAtras(){ window.history.forward(); }
								</script>
								<BODY onload='sinVueltaAtras();' onpageshow='if (event.persisted) sinVueltaAtras();' onunload=''>";
						}
					}else{
						$texto="<BODY>";
					}
					if(isset($_SESSION['coo'])){$coo=$_SESSION['coo'];}else{$coo="";}
					$categoria=$_SESSION['categoria'];
					$texto.="<div id='contenedor_carga' class='contenedor_modal' style='visibility:visible;'>
								<div id='carga'></div>
							 </div>";
					if(isset($_SESSION['inactividad'])){
						if($_SESSION['inactividad']=="1"){
							$texto.="
							<div id='contenedor_inactividad' class='contenedor_modal' style='visibility:visible;'>";
						}else{
							$texto.="
							<div id='contenedor_inactividad' class='contenedor_modal' style='visibility:hidden;'>";
						}
					}else{
						$texto.="
							<div id='contenedor_inactividad' class='contenedor_modal' style='visibility:hidden;'>";
					}
					$texto.="	<div id='inactividad' class='Modal_50'>
									<div class='container'>
									  <!-- progress bar -->
									  <div id='loader-icon' style='display:block;'><img src='img/aviso.gif' width='50px' height='50px'/></div>
									  <div class='progress'>
									    <div class='percent'>No se detectó actividad durante más de 10 minutos! Verifique la información si no alcanzó a guardar.</div>
									  </div>
									</div>
								</div>
							 </div>";
					$texto.="<div id='contenedor_cierre_sesion' class='contenedor_modal' style='visibility:hidden;'>
								<div id='cierre_sesion' class='Modal_50'>
									<div class='container'>
									  <!-- progress bar -->
									  <div id='loader-icon' style='display:block;'><img src='img/aviso.gif' width='50px' height='50px'/></div>
									  <div class='progress'>
									    <div class='percent'>No se detectó actividad! Realice alguna acción para evitar perder información.</div>
									  </div>
									  
									</div>
								</div>
							 </div>
							 <div id='contenedor_progreso' class='contenedor_modal' style='display:none;'>
								<div id='progreso' class='Modal_50'>
									<div class='container'>
									  <!-- progress bar -->
									  <div class='progress'>
									    <div class='bar'>&nbsp;</div >
									    <div class='percent'>0%</div >
									  </div>
									  <div id='loader-icon' style='display:none;'><img src='img/loading.gif' width='50px' height='50px'/></div>
									</div>
								</div>
							 </div>";		
					$texto.="<script>
								window.onload = function(){
									var contenedor = document.getElementById('contenedor_carga');
									contenedor.style.visibility='hidden';
									contenedor.style.opacity = '0';
								}
							</script>";
					
					$nom_usu=$_SESSION['nom_usu'];
					if(!isset($_SESSION['nom_usu'])){
						switch ($pagina1) {
							case 'registrar_usuario':
								$texto.=$this->contenido($pagina);
								break;
							case 'formulario_registro':
								$texto.=$this->contenido($pagina);
								break;
							case 'recordar_contra':
								$texto.=$this->contenido($pagina);
								break;
							case 'aviso_privacidad':
								$texto.=$this->contenido($pagina);
								break;
							case 'aviso_privacidad_inscribir':
								$texto.=$this->contenido($pagina);
								break;
							case 'usuario_maestro_formulario':
								$texto.=$this->contenido($pagina);
								break;
							case 'usuario_empleado_formulario':
								$texto.=$this->contenido($pagina);
								break;
							case 'registro_familia_formulario':
								$texto.=$this->contenido($pagina);
								break;
							case 'inscripciones_datos':
								$texto.=$this->contenido($pagina);
								break;
							case 'inscripciones_datos_buscar_estudiante':
								$texto.=$this->contenido($pagina);
								break;
							default:
								$texto.=$this->header_pag($pagina);
								$texto.=$this->contenido($pagina);
								$texto.=$this->footer_pag();
								break;
						}
						
					}else{
						$texto.=$this->header_pag($pagina);
						$texto.=$this->contenido($pagina);
						$texto.=$this->footer_pag();
					}
					$i_cam=0;
					$texto.="
							<div id='contenedor_video_dian' style='visibility:hidden;'>
								<div id='video_dian' style='vertical-align: top;'>
									<div style='display:inline-block;'>
									<video id='reproductor_video1' src='videos/direccion_dian.mp4' width='800' controls></video>
									</div>
									<div style='display:inline-block;'>
									<button type='button' class='bot_for' id='anterior' onclick='ocultar_video_dian()'><i class='fas fa-times-circle'></i> Cerrar</button>
									</div>
								</div>
							</div>";
					$texto.="
							<div id='contenedor_op_dian' class='contenedor_modal' style='visibility:hidden;'>
								<div id='op_dian' class='Modal_70'>
									<form action='' method='post' name='frm'>
										<div id='encabezado'><h2>CREAR DIRECCIÓN FORMATO DIAN</h2></div>
										<div id='formulario'>
											<ul>
												<li>
											        <label for='txtdir_dian'>Direcci&oacute;n en Formato DIAN:</label>
											        <textarea id='txtdir_dian' name='txtdir_dian' style='width:100%' readonly/>No digite Aquí</textarea>
											        <input type='hidden' id='txtdir_nor_dian' name='txtdir_nor_dian' value=''>
											        <input type='hidden' id='txtbit_dir_nor_dian' name='txtbit_dir_nor_dian' value=''>
											    </li>
											</ul>
										</div>
										<div id='encabezado'><h2>Agregar Nomenclaturas <button type='button' class='bot_for' id='btnagregar' name='btnagregar' onclick='incluir_nomenclatura_crear()' title='Haga click para agregar nomenclaturas'><i class='fa fa-plus fa-fw'></i> </button></h2></div>
										<div id='formulario'>
											<ul>
										    	<ul id='nomenclaturas_listado' style='border: 2px solid;'>
												
												</ul>
													
												<li><br></li>
											</ul>
										</div>
										<div id='formulario'>
											<ul>
												<li><input id='txtcon_nom' name='txtcon_nom' type='hidden' value='".$i_cam."'/>
													<button type='button' class='bot_for' id='anterior' onclick='ocultar_direccion_dian()'><i class='fas fa-times-circle'></i> Cancelar</button>
													<button type='button' class='bot_for' id='generar' onclick='guardar_direccion_dian()'><i class='fas fa-save'></i> Guardar</button>
													<button type='button' class='bot_for parpadea' name='parpadeante' id='generar_dian' onclick='mostrar_video_dian()'><i class='fas fa-question'></i> Ayuda</button>
												</li>
											</ul>
										</div>
									</form>	
								</div>
							</div>";
					if($categoria=="familia"){
						$pag=$obj_fun->encrypt("familia_citas_confirmar");
						$ced=$_SESSION['ced'];
						$obj_bd = new data ();
						$obj_bd->bd_consultar("SELECT cod_est FROM m12t WHERE (ced='{$ced}')");
						if ($obj_bd->numregistros == 0)
						{
							$obj_bd->bd_consultar("SELECT cod_est FROM m13t WHERE (ced='{$ced}')");
						}
						if ($obj_bd->numregistros > 0)
						{
							$registro = $obj_bd->bd_extraer();
							$cod_est=$registro['cod_est'];
						
							$obj_bd->bd_consultar("SELECT v11t.fec_cit, v11t.hor_cit, v11t.id as id_v11t, m05t.des, m02t.ape_pro, m02t.nom_pro FROM ((v11t INNER JOIN m05t ON v11t.cod_asi=m05t.cod) INNER JOIN m02t ON v11t.ced_mae=m02t.ced_pro) WHERE (cod_est='$cod_est') and (est='0') and (con_cit='0') and (fec_cit>='$fec')");
							if ($obj_bd->numregistros > 0)
							{
								$texto.="
								<div id='contenedor_citas' style='visibility:visible;'>
									<div id='citas'>
									<div id='encabezado'><h2>CITACIONES PENDIENTES</h2></div> 
									<div id='listado' style='width:95%;'>
										<ul>
											<li>
												<div id='col0' style='width:7%'><h4>Fecha</h4></div>
												<div id='col1' style='width:7%'><h4>Hora</h4></div>
												<div id='col2' style='width:30%'><h4>Asignatura</h4></div>
												<div id='col3' style='width:35%'><h4>Maestro</h4></div>
												
											</li>
										</ul>
									</div>
									<div id='formulario' style='width:95%;'>
										<ul id='detalle1'>";
								$i=1;
								while ($i<=$obj_bd->numregistros){
									$r = $obj_bd->bd_extraer();
									$id=$obj_fun->encrypt($r['id_v11t']);
									$texto.="
										<li style='border: 1px solid;'>
											<input style='width: 7%;' type='text' id='txtins".$i."' name='txtins".$i."' value='".date("d-m-Y",strtotime($r['fec_cit']))."'/>
											<input style='width: 7%;' type='text' id='txtins".$i."' name='txtins".$i."' value='".date("H:i",strtotime($r['hor_cit']))."'/>
											<input style='width: 30%;' type='text' id='txtins".$i."' name='txtins".$i."' value='{$r['des']}'/>
											<input style='width: 30%;' type='text' id='txtins".$i."' name='txtins".$i."' value='".$r['nom_pro']." ".$r['ape_pro']."'/>
											<button type='button' class='bot_for' name = 'confirmar' onclick='abrir_enlace(&quot;$pag&quot;,&quot;&quot;,&quot;&quot;,&quot;$id&quot;)'><i class='fas fa-check'></i> Confirmar Lectura</button>
									    </li>";

									$i++;
								}
								$texto.="
										</ul>
									</div>
									<div id='encabezado'><h2>IMPORTANTE!</h2></div>
									<div id='listado' style='width:95%;'>
										<ul>
											<li>
												<div id='col0' style='width:95%'><h4>Si no puede asistir a la cita por favor, póngase en contacto con el maestro respectivo a través del correo electrónico.</h4>
												</div>
											</li>
										</ul>
									</div>
								</div>";
								$r = $obj_bd->bd_extraer();
							}
						}
						if(isset($_SESSION["men_car"])){
							if($_SESSION["men_car"]=="1"){ 
								if(isset($_REQUEST["c"])){
									if($_SESSION['vio_men_car']!='1'){
										$ano=$_SESSION['ano_lec'];
										$per=$this->buscar_periodo();
										$mat_car_des=array();
										$mat_car_val=array();
										
										$mes=date('m', time());
										$mes_fin=$mes - 1;
										$obj_bd1 = new data();
										$obj_bd1->bd_base($obj_bd1->bdatos_car);
										
										$sql="Select * from v01t where (cp0='P') and (cp1='$cod_est') and (cp4='$ano')";
										$obj_bd1->bd_consultar($sql);
										if ($obj_bd1->numregistros>0){
											$i1=1;
											while ($i1<=$obj_bd1->numregistros){
												$registro1=$obj_bd1->bd_extraer();
												$ano_car=($registro1['cp4']);
												$mes_car=($registro1['cp5']);
												if($mes_car<=$mes_fin){
													if(($registro1['cp10'])!=0){
														$mat_car_des[]="Pensión mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
														$mat_car_val[]=($registro1['cp10']);
													}else{
														if(($registro1['cp16'])!=0){
															if(($registro1['cp16'])>(($registro1['cp15'])-($registro1['cp9']))){
																$mat_car_des[]="Pensión mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car;
																$mat_car_val[]=($registro1['cp16']);
															}
														}
													}
												}else{
													if($mes_car==$mes){
														if($_SESSION["avi_ven"]=="1"){
															if($_SESSION["dias_avi_ven"]!=""){
																if($mat_car_des==""){
																	if(($registro1['cp10'])==($registro1['cp9'])){
																		$fec_ven=($registro1['cp11']);
																		$fec_ven=date("Y-m-d",strtotime($fec_ven));
																		$fec_ven2=date("Y-m-d",strtotime($fec."+".$_SESSION["dias_avi_ven"]." day"));
																		if($fec_ven2>=$fec_ven){
																			$dia_ven=date("d",strtotime(($registro1['cp11'])));
																			if($fec<=$fec_ven){
																				$mat_car_des[]="Apreciada familia recuerde que la pensión del mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car." vence el día ".$dia_ven;
																				$mat_car_val[]="-1";
																			}else{
																				
																				$mat_car_des[]="Apreciada familia recuerde que la pensión del mes de ".$obj_fun->mes_texto($mes_car)." de ".$ano_car." venci&oacute; desde el día ".$dia_ven;
																				$mat_car_val[]="-1";																			
																			}
																		}
																	}
																}
															}
														}
													}
												}
												$i1++;
											}
										}
										
										if(!empty($mat_car_des)){
											$texto.="
											<div id='contenedor_citas' style='visibility:visible;'>
												<div id='citas' style='width: 400px;'>
													<div id='encabezado' style='display: inline-block; width:90%;'><h2>CARTERA PENDIENTE</h2></div><div id='img_cerrar' style='display: inline-block; width: 5%; vertical-align:middle; text-align:center'><img src='img/close.png' width='35px' height='35px' onclick='ocultar_div(&quot;contenedor_citas&quot;)'></div>
													<div id='listado' style='width:95%; vertical-align: middle;'>
														<ul>
															<li>
																<div id='col0' style='width:20%; padding: 10;'><img src='img/requerimientos.png' height='50px;'></div>
																<div id='col1' style='width:65%; vertical-align: top;'>
																	<h4 style='font-size: 1.5em; background:#FFFFFF;'>";
																	if(count($mat_car_des)>1){
																		$texto.="Apreciada familia en este momento tiene cartera pendiente, por favor ingrese a Pagos y Cartera o acérquese a la Institución.";
																	}else{
																		if($mat_car_val[0]=='-1'){
																			$texto.=$mat_car_des[0];
																		}else{
																			$texto.="Apreciada familia en este momento tiene cartera pendiente, por favor ingrese a Pagos y Cartera o acérquese a la Institución.";
																		}
																	}
											$texto.="				</h4>
																</div>
															</li>
														</ul>
													</div>
													<div style='display: inline-block; width: 95%; vertical-align:middle; text-align:center'>
														<br><br>
														<Button type='button' class='bot_for' onclick='ocultar_div(&quot;contenedor_citas&quot;)'><i class='fas fa-handshake'></i> Aceptar</button>
													</div>
												</div>
											</div>";
											$_SESSION['vio_men_car']="1";
										}
									}
								}
							}
						}
					}else{
						if($categoria=="Administrador"){
							$origen="txtcat";
							$destino='txtniv';
							$obj_bd = new data();
							if($obj_fun->decrypt($obj_bd->ssp)=='1'){
								$texto.="
								<div id='contenedor_op_portal' style='visibility:";if((isset($_SESSION['men_adm']))&&($_SESSION['men_adm']=="0")){$texto.="visible";}else{$texto.="hidden";}$texto.=";'>
									<div id='op_portal'>
										<div id='encabezado'><h2>SELECCIONE EL PORTAL CON EL CUAL DESEA INGRESAR</h2></div>
										<div id='formulario'>
											<form action='' method='post' name='frm'>
												<ul>
													<li>
												        <label for='txtcat'>Categoría:</label>
												        <select id='txtcat' name='txtcat' required onChange='cargaPortales(&quot;$origen&quot;,&quot;$destino&quot;)'>
															<option value=''>Seleccione una categoría...</option>
															<option value='Administrador'>Administrador</option>
															<option value='maestros'>Maestros</option>
															<option value='empleados'>Empleados</option>
															<option value='familia'>Familia</option>
												        </select>
												    </li>
												    <li>
												        <label for='txtniv'>Nivel:</label>
												        <select id='txtniv' name='txtniv'>
															<option value=''>Seleccione un nivel</option>									        
														</select>
												    </li>
													<li><br></li>
													<li>
														<button type='button' class='bot_for' id='generar' onclick='seleccionar_portal()'>Ingresar >></button>
													</li>
												</ul>
											</form>
										</div>
									</div>
								</div>";
							}	
						}else{
							if(($_SESSION['cargo']=="Enfermería")||($_SESSION['cargo']=="Desarrollo Humano")){
								$texto.="
								<div id='contenedor_historia_clinica' style='visibility:hidden;'>
									<div id='historia_clinica'>
											
									</div>
								</div>";
							}
							if($_SESSION['not_tar_ide']=='1'){
								if(($categoria=="empleados")&&($_SESSION['tip']=='0')){
									$mat_est_cor="";
									$mat_est_sin="";
									$obj_bd = new data();
									$obj_bd1 = new data();
									$obj_bd2 = new data();

									$obj_bd->bd_consultar("select * from v32t LIMIT 1");
									if ($obj_bd->numregistros>0){
										$obj_bd->bd_consultar("select * from v32t where (fec='".$fec."') LIMIT 1");
										if ($obj_bd->numregistros==0){

											$sql="SELECT cod_est, ape_est, nom_est, gru, niv, fec_nac, num_doc, tip_doc, MONTH(fec_nac), MONTH(CURDATE()), YEAR(CURDATE())-YEAR(fec_nac) + IF(DATE_FORMAT(CURDATE(),'%m-%d') > DATE_FORMAT(fec_nac,'%m-%d'), 0 , -1 )  AS EDAD_ACTUAL FROM m10t WHERE (mat='1') and ((YEAR(CURDATE())-YEAR(fec_nac) + IF(DATE_FORMAT(CURDATE(),'%m-%d') > DATE_FORMAT(fec_nac,'%m-%d'), 0 , -1 ))>=7) AND (m10t.tip_doc='01') ORDER BY CAST(niv AS SIGNED), gru, ape_est, nom_est";
											$obj_bd1->bd_consultar($sql);
											if ($obj_bd1->numregistros>0){
												$i1=1;
												while ($i1<=$obj_bd1->numregistros){
													$registro1=$obj_bd1->bd_extraer();
													$cod_est=$registro1[0];
													$ape_est=$registro1[1];
													$nom_est=$registro1[2];
													$gru=$registro1[3];
													$fec_nac=$registro1[5];

													$cor_pad = "";
													$obj_bd2->bd_consultar("Select m12t.cor from m12t where (m12t.cod_est='$cod_est')");
													if ($obj_bd2->numregistros>0)
													{
														$registro2 = $obj_bd2->bd_extraer();
														$cor_pad = $registro2[0];
													}
													$cor_mad = "";
													$obj_bd2->bd_consultar("Select m13t.cor from m13t where (m13t.cod_est='$cod_est')");
													if ($obj_bd2->numregistros>0)
													{
														$registro2 = $obj_bd2->bd_extraer();
														$cor_mad = $registro2[0];
													}

													$mensaje = "<img class='fade' alt='{$this->title}' src='".$this->web_pag."/img/identidad.png' /><br><br>";
													$mensaje .= "Apreciado padre de familia o acudiente,<br><br>";
													$mensaje .= "La Secretaría Académica requiere con urgencia la copia de la TARJETA DE IDENTIDAD del estudiante <b>".$ape_est." ".$nom_est."</b> del grupo ".$gru.".<br><br>";
													$mensaje .= "Si desea puede comunicarse con la secretaría académica de nuestra Institución.<br><br>";
													$mensaje .= $this->confidencial;

													$asunto = 'Importante! Secretaría Académica';

													$not_pad=false;							
													if($cor_pad!=""){
														$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje);
														if ($enviado){
															$not_pad=true;
														}
													}
													if($cor_mad!=""){
														$enviado=$obj_fun->enviar_email($cor_mad,$asunto,$mensaje);
														if ($enviado){
															$not_pad=true;
														}
													}
													if($not_pad){
														$campos="fec, cod_est, fec_nac, cor_pad, cor_mad";
														$valores="'$fec', '$cod_est', '$fec_nac', '$cor_pad', '$cor_mad'";
														$obj_bd2->bd_insertar('v32t',$campos,$valores);
														$mat_est_cor[]=$cod_est." , ".$ape_est." ".$nom_est.", correo del padre: ".$cor_pad.", correo de la madre: ".$cor_mad;
													}else{
														$mat_est_sin[]=$cod_est." , ".$ape_est." ".$nom_est.", correo del padre: ".$cor_pad.", correo de la madre: ".$cor_mad;
													}
													$i1++;
												}
											}
										
											if(($mat_est_cor!="")||($mat_est_cor!="")){
												$mensaje = "<img class='fade' alt='{$this->title}' src='".$this->web_pag."/img/identidad.png' /><br><br>";
												$mensaje .= "Apreciado(a) Secretario(a), <br><br>";
												if($mat_est_cor!=""){
													$mensaje .= "Se han enviado las notificaciones por tarjeta de identidad a los siguientes correos electrónicos.<br><br>";
													for($i1=0;$i1<count($mat_est_cor);$i1++){
														$mensaje .= $mat_est_cor[$i1]."<br>";
													}
													$mensaje .= "<br><br>";
												}
												if($mat_est_sin!=""){
													$mensaje .= "<b>NO SE HAN PODIDO ENVIAR las notificaciones por tarjeta de identidad a los siguientes correos electrónicos.</b><br><br>";
													for($i1=0;$i1<count($mat_est_sin);$i1++){
														$mensaje .= $mat_est_sin[$i1]."<br>";
													}
													$mensaje .= "<br><br>";
												}
												$mensaje .= $this->confidencial;

												$asunto = 'Notificación tarjeta de identidad';
											
												$enviado=$obj_fun->enviar_email($_SESSION['ema'],$asunto,$mensaje);

												$texto.="
												<div id='contenedor_citas' style='visibility:visible;'>
													<div id='citas' style='width:65%;'>
														<div id='encabezado'><h2 style='display: inline-block; width:80%;'>NOTIFICACIÓN POR TARJETA DE IDENTIDAD</h2><img style='display: inline-block; padding: 5px' src='img/close.png' width='35px' height='35px' onclick='ocultar_div(&quot;contenedor_citas&quot;)'></div>
														<div id='listado' style='width:95%;'>
															<ul>
																<li>
																	<div id='col0' style='width:20%'><img src='img/requerimientos.png' ></div>
																	<div id='col1' style='width:70%; vertical-align: top;'><h4 style='font-size: 2em; background:#FFFFFF;'>Se envió la notificación a los padres de familia. Por favor revise su correo electrónico.</h4></div>
																</li>
															</ul>
														</div>
													</div>
												</div>";
											}
										}
									}
								}
							}
						}
						$enc_cat= array('Datos Estudiante','Datos del Padre','Datos de la Madre','Datos del Responsable de Pagos','Datos del Acudiente','Historia Clínica');
						$tab= array('m10t','m12t','m13t','m11t','m11t_1','m15t');
						$ope_inc= array('contiene','=','<','<=','>','>=','!=');
						$texto.="
							<div id='contenedor_op_listas' style='visibility:hidden;'>
								<div id='op_listas'>
									<form action='' method='post' name='frm'>
										<div id='encabezado'><h2>OPCIONES DE LISTADO</h2></div>
										<div id='formulario'>
											<ul>
												<li>
													<label for='txtgru'>Agrupar por:</label>
											    	<div style='width: 60%; display: inline-block;'>
											    		<input type='radio' onChange='cambiar_grupos_niveles(this.id)' style='width: 10%; display: inline-block;' id='opttip_lis0' name='opttip_lis' value='0' ";$texto .= (isset($_SESSION['consulta_estudiantes']['opttip_lis'])? ($_SESSION['consulta_estudiantes']['opttip_lis']=='0'? ' checked': '') : 'checked'); $texto.="><label style='width: 20%; display: inline-block;' for='optact_eco_pri0'>Grupos</label>
											    		<input type='radio' onChange='cambiar_grupos_niveles(this.id)' style='width: 10%; display: inline-block;' id='opttip_lis1' name='opttip_lis' value='1' ";$texto .= (isset($_SESSION['consulta_estudiantes']['opttip_lis'])? ($_SESSION['consulta_estudiantes']['opttip_lis']=='1'? ' checked': '') : ''); $texto.="><label style='width: 20%; display: inline-block;' for='optact_eco_pri1'>Niveles</label>
											    	</div>
											    </li>
												<li>
											        <label for='txtgru' id='lblgru'>Grupo:</label>
											        <select id='txtgru' name='txtgru' required onChange='mostrar_rango(this.value)'>
														<option value='' ";$texto .= (isset($_SESSION['consulta_estudiantes']['txtgru'])? ($_SESSION['consulta_estudiantes']['txtgru']==''? ' selected': '') : ''); $texto.=">Todos</option>
														<option value='P'";$texto .= (isset($_SESSION['consulta_estudiantes']['txtgru'])? ($_SESSION['consulta_estudiantes']['txtgru']=='P'? ' selected': '') : ''); $texto.=">Primaria</option>
														<option value='B'";$texto .= (isset($_SESSION['consulta_estudiantes']['txtgru'])? ($_SESSION['consulta_estudiantes']['txtgru']=='B'? ' selected': '') : ''); $texto.=">Bachillerato</option>";

						$mat_gru=array();
						$obj_bd = new data ();
						if(!isset($_SESSION['consulta_estudiantes']['opttip_lis'])){
							$obj_bd->bd_consultar("SELECT gru FROM m03t ORDER BY CAST(niv AS SIGNED), gru");
						}else{
							if($_SESSION['consulta_estudiantes']['opttip_lis']==0){
								$obj_bd->bd_consultar("SELECT gru FROM m03t ORDER BY CAST(niv AS SIGNED), gru");
							}else{
								$obj_bd->bd_base_gen();
								$obj_bd->bd_consultar("SELECT niv FROM m27t order by CAST(niv as signed)");
							}
						}
						if ($obj_bd->numregistros > 0)
						{				
							$i=1;
							while ($i<=$obj_bd->numregistros){
								$r = $obj_bd->bd_extraer();
								$gru=$r[0];
								
								$mat_niv=explode("-",$gru);
								$nivel=$mat_niv[1];
								$posi=$this->buscar_nivel($mat_gru,$nivel);
								if($posi==-1){
									$mat_gru[]=$nivel;
								}
								$texto.="				<option value='$gru'";$texto .= (isset($_SESSION['consulta_estudiantes']['txtgru'])? ($_SESSION['consulta_estudiantes']['txtgru']==$gru? ' selected': '') : ''); $texto.=">$gru</option>";
								$i++;
							}
						}
						$texto.="		
											        </select>
											    </li>";
						$texto.="				<li id='li_ran' ";
						if(isset($_SESSION['consulta_estudiantes']['txtgru'])){
							switch ($_SESSION['consulta_estudiantes']['txtgru']) {
								case '':
									$texto.="style='display: block'";
									break;
								case 'P':
									$texto.="style='display: block'";
									break;
								case 'B':
									$texto.="style='display: block'";
									break;
								default:
									$texto.="style='display: none'";
									break;
							}
						}
						$texto.=">";
						$texto.="   				<label for='txtran'>Rango:</label>
											        <select id='txtran' name='txtran'>
														<option value=''";$texto .= (isset($_SESSION['consulta_estudiantes']['txtran'])? ($_SESSION['consulta_estudiantes']['txtgru']==''? ' selected': '') : ''); $texto.=">Todos</option>";
						for($i=0;$i<count($mat_gru);$i++){
							$texto.="					<option value='{$mat_gru[$i]}'";$texto .= (isset($_SESSION['consulta_estudiantes']['txtran'])? ($_SESSION['consulta_estudiantes']['txtran']==$mat_gru[$i]? ' selected': '') : ''); $texto.=">Grupos {$mat_gru[$i]}</option>";
						}
						$texto.="					</select>
											    </li>
												<li>
											        <label for='txttit'>Título:</label>
											        <input type='text' id='txttit' name='txttit' value='";$texto .= (isset($_SESSION['consulta_estudiantes']['txttit'])? $_SESSION['consulta_estudiantes']['txttit'] : ''); $texto.="'/>
											    </li>
												<li>
											        <label for='txtcol'>Columnas:</label>
											        <input type='number' id='txtcol' name='txtcol' min='0' max='10' onKeyDown='return solo_numeros(event)' value='";$texto .= (isset($_SESSION['consulta_estudiantes']['txtcol'])? $_SESSION['consulta_estudiantes']['txtcol'] : ''); $texto.="'/>
											    </li>
											    <li>
											        <label for='chksep_gru'>Separar Grupos:</label>
											        <input type='checkbox' id='chksep_gru' name='chksep_gru' value='1' ";$texto .= (isset($_SESSION['consulta_estudiantes']['chksep_gru'])? ($_SESSION['consulta_estudiantes']['chksep_gru']=='1'? ' checked': '') : ' checked'); $texto.="/><label for='chksep_gru'><span></span></label>
											    </li>
											    <li id='li_estado' style='display:";if(($_SESSION['categoria']=="maestros")&&($_SESSION['acc_dat_est']=='0')&&($_SESSION['coo']!='1')){$texto.="none";}else{$texto.="block";}$texto.="'>
											        <label for='chkmat'>Estado:</label>
											        <select id='chkmat' name='chkmat'>
														<option value='' ";$texto .= (isset($_SESSION['consulta_estudiantes']['chkmat'])? ($_SESSION['consulta_estudiantes']['chkmat']==''? ' selected': '') : ''); $texto.=">Todos</option>
														<option value='1'";$texto .= (isset($_SESSION['consulta_estudiantes']['chkmat'])? ($_SESSION['consulta_estudiantes']['chkmat']=='1'? ' selected': '') : ' selected'); $texto.=">Matriculados</option>
														<option value='2'";$texto .= (isset($_SESSION['consulta_estudiantes']['chkmat'])? ($_SESSION['consulta_estudiantes']['chkmat']=='2'? ' selected': '') : ''); $texto.=">Sin Matricular</option>
													</select>
												 </li>
											</ul>
										</div>
										<div id='divagr_col' style='display:";if(($_SESSION['categoria']=="maestros")&&($_SESSION['acc_dat_est']=='0')&&($_SESSION['coo']!='1')){$texto.="none";}else{$texto.="block";}$texto.="'>
											<div id='encabezado'><h2>Agregar columnas <button type='button' class='bot_for' name = 'agregar' onclick='incluir_campo_crear()'><i class='fa fa-plus fa-fw'></i> </button></h2></div>
											<div id='formulario'>
												<ul>
												    <ul id='campos_listado' style='border: 2px solid;'>";
						$i_cam=0;
						if(isset($_SESSION['consulta_estudiantes']['agr_cam'])){
							for($i=0;$i<count($_SESSION['consulta_estudiantes']['agr_cam']['tab_inc']);$i++){
								$i_cam++;
								$texto.="				<li id='li_campos_listado".$i."' title='li_campos_listado".$i."'>
															<label id='lblinc_cam_".$i."'>Campo ".($i+1).":</label>
															<select id='cboinc_cat_".$i."' name='cboinc_cat_".$i."' style='width:20%;' onChange='cargaTitulos_incluir(this.id)'>
																<option value='-' ";$texto .= (isset($_SESSION['consulta_estudiantes']['agr_cam']['tab_inc'][$i])? ($_SESSION['consulta_estudiantes']['agr_cam']['tab_inc'][$i]=='-'? ' selected': '') : ''); $texto.=">...</option>";
								for($j=0;$j<count($enc_cat);$j++){
									$texto.="					<option value='".$tab[$j]."' ";$texto .= (isset($_SESSION['consulta_estudiantes']['agr_cam']['tab_inc'][$i])? ($_SESSION['consulta_estudiantes']['agr_cam']['tab_inc'][$i]==$tab[$j]? ' selected': '') : ''); $texto.=">".$enc_cat[$j]."</option>";							
								}
								$texto.="					</select>";
								switch($_SESSION['consulta_estudiantes']['agr_cam']['tab_inc'][$i]){
									case 'm10t':
										$nom_cam_inc= array('Grupo', 'Tipo de Documento', 'Núm. Documento', 'Sexo', 'Fecha de Nacimiento', 'Edad', 'Departamento de Nacimiento', 'Ciudad de Nacimiento', 'Dirección', 'Ciudad de Residencia', 'Teléfono', 'Celular', 'Correo', 'Institución de Procedencia', 'Fecha de Ingreso', 'Observación','Nuevo','Fecha de Matrícula','Admitido','Fecha de Admisión','Estrato');
										$cam_inc= array('m10t.gru','m10t.tip_doc-m25t.cod-m25t.des','m10t.num_doc','m10t.gen','m10t.fec_nac','@edad','m10t.dep_nac-m23t.cod-m23t.des','m10t.ciu_nac-m24t.cod-m24t.des','m10t.dir','m10t.ciu_dir-m24t.cod-m24t.des','m10t.tel','m10t.cel_est','m10t.cor_est','m10t.col_ant','m10t.fec_ing','m10t.obs','m10t.nue','m10t.fec_mat','m10t.adm','m10t.est');
										break;
									case 'm12t':
										$nom_cam_inc= array('Cédula','Primer Nombre','Segundo Nombre','Primer Apellido','Segundo Apellido','Celular', 'Correo', 'Nivel Académico','Profesión','Empresa', 'Cargo', 'Teléfono Empresa', 'Es Graduado', 'Año Promoción', 'Es Acudiente');
										$cam_inc= array('m12t.ced','m12t.nom','m12t.nom2','m12t.ape1','m12t.ape2','m12t.cel','m12t.cor','m12t.niv_acad','m12t.pro','m12t.emp','m12t.car','m12t.tel_emp','m12t.es_gra','m12t.ano_gra','m12t.es_acu');
										break;
									case 'm13t':
										$nom_cam_inc= array('Cédula','Primer Nombre','Segundo Nombre','Primer Apellido','Segundo Apellido','Celular', 'Correo', 'Nivel Académico','Profesión','Empresa', 'Cargo', 'Teléfono Empresa', 'Es Graduada', 'Año Promoción', 'Es Acudiente');
										$cam_inc= array('m13t.ced','m13t.nom','m13t.nom2','m13t.ape1','m13t.ape2','m13t.cel','m13t.cor','m13t.niv_acad','m13t.pro','m13t.emp','m13t.car','m13t.tel_emp','m13t.es_gra','m13t.ano_gra','m13t.es_acu');
										break;
									case 'm11t':
										$nom_cam_inc= array('Cédula','Primer Nombre','Segundo Nombre', 'Primer Apellido', 'Segundo Apellido','Dirección','Teléfono', 'Celular', 'Correo');
										$cam_inc= array('m11t.ced','m11t.nom1','m11t.nom2','m11t.ape1','m11t.ape2','m11t.dir','m11t.tel','m11t.cel','m11t.cor');
										break;
									case 'm11t_1':
										$nom_cam_inc= array('Cédula','Nombre','Teléfono', 'Celular', 'Correo');
										$cam_inc= array('m11t.ced_con_adi','m11t.con_adi','m11t.tel_con_adi','m11t.cel_con_adi','m11t.cor_con_adi');
										break;
									case 'm15t':
										$nom_cam_inc= array('Grupo Sanguíneo','EPS');
										$cam_inc= array('m15t.gru_san','m15t.eps');
										break;	
								}
								$texto.="					<select id='cboinc_cam_".$i."' name='cboinc_cam_".$i."' style='width:20%;' onChange='cargaAnchoCampo_incluir(this.id)'>
																<option value='-' ";$texto .= (isset($_SESSION['consulta_estudiantes']['agr_cam']['inc_cam'][$i])? ($_SESSION['consulta_estudiantes']['agr_cam']['inc_cam'][$i]=='-'? ' selected': '') : ''); $texto.=">...</option>";
								for($j=0;$j<count($nom_cam_inc);$j++){
									$texto.="					<option value='".$cam_inc[$j]."' ";$texto .= (isset($_SESSION['consulta_estudiantes']['agr_cam']['inc_cam'][$i])? ($_SESSION['consulta_estudiantes']['agr_cam']['inc_cam'][$i]==$cam_inc[$j]? ' selected': '') : ''); $texto.=">".$nom_cam_inc[$j]."</option>";							
								}
								$texto.="					</select>
															<select id='cboinc_cam_ope".$i."' name='cboinc_cam_ope".$i."' style='width:7%;'>
																<option value='-' ";$texto .= (isset($_SESSION['consulta_estudiantes']['agr_cam']['ope_cam'][$i])? ($_SESSION['consulta_estudiantes']['agr_cam']['ope_cam'][$i]=='-'? ' selected': '') : ''); $texto.=">...</option>";
								for($j=0;$j<count($ope_inc);$j++){
									$texto.="					<option value='".$ope_inc[$j]."' ";$texto .= (isset($_SESSION['consulta_estudiantes']['agr_cam']['ope_cam'][$i])? ($_SESSION['consulta_estudiantes']['agr_cam']['ope_cam'][$i]==$ope_inc[$j]? ' selected': '') : ''); $texto.=">".$ope_inc[$j]."</option>";							
								}
								$texto.="					</select>
															<input type='text' id='txtinc_cam_texto".$i."' name='txtinc_cam_texto".$i."' style='width:20%;' value='";$texto .= (isset($_SESSION['consulta_estudiantes']['agr_cam']['bus_cam'][$i])? $_SESSION['consulta_estudiantes']['agr_cam']['bus_cam'][$i] : ''); $texto.="'/>
															<input type='hidden' id='txtanc_cam".$i."' name='txtanc_cam".$i."' value='";$texto .= (isset($_SESSION['consulta_estudiantes']['agr_cam']['anc_cam'][$i])? $_SESSION['consulta_estudiantes']['agr_cam']['anc_cam'][$i] : ''); $texto.="'/>
														</li>";				
							}
							
						
						}
						$texto.="					</ul>
													<input type='hidden' id='txtcon_inc' name='txtcon_inc' value='".$i_cam."'/>		
													<li><br></li>
												</ul>
											</div>
										</div>
										<div id='formulario'>
											<ul>
												<li>
													<button type='button' class='bot_for' id='anterior' onclick='ocultar_opciones_listados()'><i class='fas fa-times-circle'></i> Cerrar</button>
													<button type='button' class='bot_for' id='generar' onclick='imprimir_listados()'><i class='fa fa-print fa-fw'></i> Imprimir</button>
													<button type='button' class='bot_for' id='generar' onclick='imprimir_listados(&quot;exportar&quot;)'><i class='fa fa-download fa-fw'></i> Descargar</button>
													<button type='button' class='bot_for' id='generar' onclick='limpiar_listados()'><i class='fas fa-hand-sparkles'></i> Limpiar</button>
												</li>
											</ul>
										</div>
									</form>	
								</div>
							</div>";
						$texto.="
							<div id='contenedor_cam_nota' style='visibility:hidden;'>
								<div id='cam_nota'>
									<div id='encabezado'><h2>CAMBIO DE NOTA</h2></div>
									<div id='formulario'>
										<form action='' method='post' name='frm'>
											<input type='hidden' id='txttab' name='txttab' value=''>
											<input type='hidden' id='txtcam' name='txtcam' value=''>
											<input type='hidden' id='txtval' name='txtval' value=''>
											<input type='hidden' id='txtpagina' name='txtpagina' value=''>
											<ul>
												<li>
											        <label for='txtmot'>Motivo:</label>
											        <select id='txtmot' name='txtmot' required onChange='mostrar_otro(this.value)'>
											        	<option value=''>Seleccione un motivo ...</option>
														<option value='Error de Digitaci&oacute;n'>Error de Digitaci&oacute;n</option>
														<option value='Evaluaci&oacute;n/Presentaci&oacute;n extempor&aacute;nea'>Evaluaci&oacute;n/Presentaci&oacute;n extempor&aacute;nea</option>
														<option value='Present&oacute; excusa m&eacute;dica'>Present&oacute; excusa m&eacute;dica</option>
														<option value='Realiz&oacute; recuperaci&oacute;n'>Realiz&oacute; recuperaci&oacute;n</option>
														<option value='Present&oacute; reclamaci&oacute;n'>Present&oacute; reclamaci&oacute;n</option>
														<option value='Decisi&oacute;n de Consejo/Comisi&oacute;n'>Decisi&oacute;n de Consejo/Comisi&oacute;n</option>
														<option value='Present&oacute; excusa'>Present&oacute; excusa</option>
														<option value='Otro'>Otro</option>
											        </select>
											    </li>
											    <li id='li_otro' style='visibility:hidden;'>
											        <label for='txtotro'>Otro:</label>
											        <input type='text' id='txtotro' name='txtotro' placeholder='Digite el motivo'/>
											       </li>
												<li><br></li>
												<li>
													<button type='button' class='bot_for' id='generar' onclick='guardar_cambio_nota()'><i class='fas fa-save'></i> Guardar</button>
												</li>
											</ul>
										</form>
									</div>
								</div>
							</div>";
						
						$pag=$obj_fun->encrypt('secretaria_matriculas_documentos_enviados_grupo_matricula_cambiar_documento');
						$texto.="
							<div id='contenedor_cam_archivo' style='visibility:hidden;'>
								<div id='cam_archivo'>
									<div id='encabezado'><h2>CAMBIO DE ARCHIVO</h2></div>
									<div id='formulario'>
										<form action='page.php?p=".$pag."' method='post' name='frm' enctype='multipart/form-data'>
											<input type='hidden' id='txtcod_est' name='txtcod_est' value=''>
											<input type='hidden' id='txtnom_vir' name='txtnom_vir' value=''>
											<input type='hidden' id='txtins' name='txtins' value=''>
											<input type='hidden' id='txtcod_doc' name='txtcod_doc' value=''>
											<ul>
												<li>
											        <label for='txtnom_arc'>Nombre de Documento:</label>
											        <input type='text' name='txtnom_doc' id='txtnom_doc' value='' readonly>
											    </li>
												<li>
											        <label for='txtnom_arc'>Archivo:</label>
											        <input type='file' name='txtnom_arc' id='txtnom_arc' accept='image/*,.pdf' required>
											    </li>
												<li>
													<button type='button' class='bot_for' id='anterior' onclick='ocultar_cambiar_documento_matricula()'><i class='fas fa-times-circle'></i> Cancelar</button>
													<button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
												</li>
											</ul>
										</form>
									</div>
								</div>
							</div>";
						
						if($pagina1=='administracion_solicitudes_mantenimiento'){
							$obj_bd = new data ();
							$obj_bd->bd_consultar("SELECT cal_sol FROM v40t WHERE ced_sol='".$_SESSION['ced']."' and rea='1' and cal_sol='0'");
							if ($obj_bd->numregistros > 0)
							{		
								$texto.="
									<div id='contenedor_calificar_solicitudes' style='visibility:visible;'>
										<div id='calificar_solicitudes'>
											<div id='encabezado'><h2>SOLICITUDES PENDIENTES POR CALIFICAR</h2></div>
											<div id='formulario'>
												<ul>
													<li>
												        <div style='display:block; text-align: center;'><img src='img/calificar.png' height='50'></div>
												        <div style='display:block; text-align: justify;'><p style='font-size: 1.5em;'>Apreciado colaborador, en este momento tiene solicitudes que ya han sido realizadas y usted aún no las ha calificado. Para poder realizar nuevas solicitudes debe hacer la calificación.</p></div>
												    </li>
													
													<li style='text-align: center; padding: 10px;'>
														<button type='button' class='bot_for' id='anterior' onclick='ocultar_modal(&quot;contenedor_calificar_solicitudes&quot;)'><i class='fas fa-times-circle'></i> Aceptar</button>
														
													</li>
												</ul>
											</div>
										</div>
									</div>";
							}
						}
						if($pagina1=='administracion_solicitudes_insumos'){
							$obj_bd = new data ();
							$obj_bd->bd_consultar("SELECT cal_sol FROM v41t WHERE ced_sol='".$_SESSION['ced']."' and rea='1' and cal_sol='0'");
							if ($obj_bd->numregistros > 0)
							{		
								$texto.="
									<div id='contenedor_calificar_solicitudes' style='visibility:visible;'>
										<div id='calificar_solicitudes'>
											<div id='encabezado'><h2>SOLICITUDES PENDIENTES POR CALIFICAR</h2></div>
											<div id='formulario'>
												<ul>
													<li>
												        <div style='display:block; text-align: center;'><img src='img/calificar.png' height='50'></div>
												        <div style='display:block; text-align: justify;'><p style='font-size: 1.5em;'>Apreciado colaborador, en este momento tiene solicitudes que ya han sido entregadas y usted aún no las ha calificado. Para poder realizar nuevas solicitudes debe hacer la calificación.</p></div>
												    </li>
													
													<li style='text-align: center; padding: 10px;'>
														<button type='button' class='bot_for' id='anterior' onclick='ocultar_modal(&quot;contenedor_calificar_solicitudes&quot;)'><i class='fas fa-times-circle'></i> Aceptar</button>
														
													</li>
												</ul>
											</div>
										</div>
									</div>";
							}
						}
						$pag=$obj_fun->encrypt('academico_anotador_asistencia_guardar_justificacion');
						$pag1=$obj_fun->encrypt('academico_anotador_asistencia_eliminar_justificacion');
						$men1="¿Desea Eliminar la Justificación?";
						$texto.="
							<div id='contenedor_jus_aus' style='visibility:hidden;'>
								<div id='jus_aus'>
									<div id='encabezado'><h2>JUSTIFICAR AUSENCIA</h2></div>
									<div id='formulario'>
										<form action='' method='post' name='frm'>
											<input type='hidden' id='txtcod_est' name='txtcod_est' value=''>
											<ul>
												<li>
													<label for='txtest'>Estudiante:</label>
													<input type='text' id='txtest' name='txtest' value='' readonly/>
												</li>
												<li>
											        <label for='txtmot2'>Motivo:</label>
											        <select id='txtmot2' name='txtmot' required onChange='mostrar_otro2(this.value)'>
											        	<option value=''>Seleccione un motivo ...</option>
											        	<option value='Calamidad dom&eacute;stica'>Calamidad dom&eacute;stica</option>
											        	<option value='Cita m&eacute;dica'>Cita m&eacute;dica</option>
											        	<option value='Correctivo disciplinario'>Correctivo disciplinario</option>
														<option value='Enfermedad'>Enfermedad</option>
														<option value='Encuentro deportivo institucional'>Encuentro deportivo institucional</option>
														<option value='Encuentro deportivo no Institucional'>Encuentro deportivo no Institucional</option>
														<option value='Incapacidad m&eacute;dica'>Incapacidad m&eacute;dica</option>
														<option value='Permiso aprobado'>Permiso aprobado</option>
														<option value='Representaci&oacute;n institucional'>Representaci&oacute;n institucional</option>
														<option value='Viaje familiar'>Viaje familiar</option>
														<option value='Visita a universidades'>Visita a universidades</option>
														<option value='Sin medios para conectarse a Internet'>Sin medios para conectarse a Internet</option>
														<option value='Otro'>Otro</option>
											        </select>
											    </li>
											    <li id='li_otro2' style='display: none;'>
											        <label for='txtotro2'>Otro:</label>
											        <input type='text' id='txtotro2' name='txtotro2' placeholder='Digite el motivo'/>
											       </li>
												<li>
												<li id='li_hasta' style='display: none;'>
											        <label for='txthas'>Hasta:</label>
											        <input type='date' id='txthas' name='txthas'/>
											    </li>
												<li><br></li>
												<li>
													<button type='button' class='bot_for' id='anterior' onclick='ocultar_contenedor_jus_aus()'><i class='fas fa-times-circle'></i> Cancelar</button>
													<button type='button' class='bot_for' id='generar' onclick='guardar_justificacion(&quot;$pag&quot;)'><i class='fas fa-save'></i> Guardar</button>
													<button type='button' class='bot_for' id='generar' onclick='eliminar_justificacion(&quot;$pag1&quot;,&quot;$men1&quot;)'><i class='fas fa-trash-alt'></i> Eliminar</button>
												</li>
											</ul>
										</form>
									</div>
								</div>
							</div>";	
					}
					$pag_ing=$obj_fun->encrypt("secretaria_estudiantes_ingreso");
					$obj_bd = new data ();
					$obj_bd->bd_base_gen();
					$ult_ano = $ano_act;
					$obj_bd->bd_consultar("SELECT ult_ano FROM c06t");
					if ($obj_bd->numregistros > 0)
					{
						$reg_ins = $obj_bd->bd_extraer();
						$ult_ano = $reg_ins['ult_ano'];	
					}
					$texto.="
							<div id='contenedor_ano_ing' style='visibility:hidden;'>
								<div id='ano_ing'>
									<div id='encabezado'><h2>AÑO DE REINGRESO</h2></div>
										<div id='formulario'>
											<form action='page.php?p=".$pag_ing."' method='post' name='frm'>
											<input type='hidden' id='txtid_modal_contenedor_ano_ing' name='txtid_modal_contenedor_ano_ing' value=''>
											<ul>
												<li>
											        <label for='txtano_ing'>AÑO:</label>
											        <select id='txtano_ing' name='txtano_ing'>";
					for($i_ins=$ult_ano;$i_ins>=$ano_act;$i_ins--){
						$texto.="			        	<option value='$i_ins'>$i_ins</option>";
					}
					$texto.="				        </select>
											    </li>
											    <li>
												  <label for='txtest_nue'>Ingresar como Nuevo:</label>
												  <input type='checkbox' id='txtest_nue' name='txtest_nue' value='1'/><label for='txtest_nue' id='lbltxtest_nue' title='Al activar esta casilla el estudiante ingresa como NUEVO'><span></span></label>
												</li>
												<li>
													<button type='button' class='bot_for' id='anterior' onclick='ocultar_ano_ingreso()'><i class='fas fa-times-circle'></i> Cancelar</button>
													<button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
												</li>
											</ul>
											</form>
										</div>
									</div>
								</div>
							</div>";
					
					$texto.="
							<div id='contenedor_act_cal' style='visibility:hidden;'>
								
							</div>";

					$texto.="</body>";
				}
			}
		}
		return $texto;	
	}
	
	function header_pag($pagina)
	{
		@session_start();
		$obj_fun= new functions();
		$texto="<header>
					<h1>
						<a href='".$this->web_pag."'>
							<img class='fade' alt='{$this->nombre_plantel}' src='img/logos_".$_SESSION['ie']."/identidad.png' height='200px' />
						</a>
					</h1>";
			$texto.=$this->nav_hor($pagina);	
		$texto.="</header>";
		
		return $texto;	
	}
	
	function login()
	{
		@session_start();
		$ano_lec=$_SESSION['ano_lec'];
		$nom=$_SESSION['nom_pro'];
		$nom_usu=$_SESSION['nom_usu'];
		$tip=$_SESSION['tip'];
		$categoria=$_SESSION['categoria'];

		$obj_fun= new functions();
		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$ult_ano = $ano_lec;
		$obj_bd->bd_consultar("SELECT * FROM c06t");
		if ($obj_bd->numregistros > 0)
		{
			$reg_ins = $obj_bd->bd_extraer();
			$pri_ano = $reg_ins['pri_ano'];	
			$ult_ano = $reg_ins['ult_ano'];	
		}

		$pag=$obj_fun->encrypt("validar_usuario");
		
		if($nom_usu!=""){
			$texto="<div id='login'>
					<div id='img_menu'> 
						<a href='#' onclick='mostrar_menu()'><img alt='Menú' src='img/menu.png' width='30' height='30'/></a>
					</div>";
			if(($categoria!="familia")&&($categoria!="estudiante")){
				$ape=$_SESSION['ape_pro'];
				
				$ano_max = $_SESSION['ano_mat']+1;
				$texto.="<p><a href ='page.php?p=".$obj_fun->encrypt('usuario')."'><i class='fa fa-user fa-fw'></i> $nom $ape</a></p>
						<p>Año Lectivo <input type='number' name='txtano_lec' id='txtano_lec' min='$pri_ano' max='$ult_ano' value='$ano_lec' onChange='cambiar_ano(this.value)'></p>";
			}else{
				$texto.="<p><a href ='page.php?p=".$obj_fun->encrypt('usuario')."'><i class='fa fa-user fa-fw'></i> $nom_usu</a></p><br>
						<p></p>";
			}
			$texto.="</div>";
		}
		return $texto;
	}
	
	function nav_hor($pagina)
	{
		@session_start();
		$nom=$_SESSION['nom_pro'];
		if(isset($_SESSION['coo'])){$coo=$_SESSION['coo'];}else{$coo="";}

		$obj_fun= new functions();
		$texto="<nav>";
		$texto.=$this->login();					
		$texto.="</nav>";
		
		return $texto;	
	}

	function buscar_estudiante_matriz($matriz,$cod_est){
		$encontrado=0;
		$i=0;
		$pos="-1";
		while(($i<count($matriz))and($encontrado==0)){
			if($matriz[$i]==$cod_est){
				$encontrado=1;
			}
			$i++;
		}
		if($encontrado==1){
			$pos=$i-1;	
		}
		return $pos;
	}
	
	function contenido($pagina)
	{
		@session_start();
		$nom=$_SESSION['nom_usu'];
		$ced_pro=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		if(isset($_SESSION['coo'])){$coo=$_SESSION['coo'];}else{$coo="";}
		$menu=$_SESSION['menu'];
		$ano_mat=$_SESSION['ano_mat'];
		$categoria=$_SESSION['categoria'];

		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
		$ano_act=date('Y', time());
		
		$obj_fun= new functions();
		$pagina=$obj_fun->decrypt($pagina);
		$texto="<section id='contenido'>";
		if($nom!=""){
			if($menu=='usuario'){
				$texto.="<aside id='aside_menu'>
							<h2>USUARIO</h2>
							<ul>
								<li><a href='page.php?p=".$obj_fun->encrypt('cerrar_sesion')."'><i class='fas fa-power-off'></i>  Cerrar Sesión</a></li>
								<li><a href='page.php?p=".$obj_fun->encrypt('formulario_cambiar_contra')."'><i class='fas fa-key'></i>  Cambiar Contrase&ntildea</a></li>";
				if(($_SESSION['categoria']!="familia")&&($_SESSION['nom_usu']!="admin")){
					$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_actualizar_datos')."'><i class='fas fa-comment-dots'></i>  Actualizar Datos</a></li>";
				}
				$texto.="		<li><a href='page.php?p=".$obj_fun->encrypt('index')."'><i class='fa fa-home fa-fw'></i></a></li>
							</ul>
						</aside>";
			}else{
				switch ($categoria)
				{
					case "rector":
						switch ($menu) {
							case "academico":
								$texto.="<aside id='aside_menu'>
											<h2>ACADÉMICO</h2>
											<ul>
												<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_estudiantes')."'>Estudiantes</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('academico_horario')."'>Horario</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('academico_planeador')."'>Planeador</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('academico_anotador')."'>Anotador Diario</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('academico_anotador_vs_horario')."'>Horario Vs Anotador</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_mosaicos')."'>Mosaico Estudiantes</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_mosaicos_maestros')."'>Mosaico Pedagógico</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_mosaicos_personal')."'>Mosaico Administrativos</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('academico_valoraciones')."'>Valoraciones</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('academico_calendario_docente')."'>Calendario Docente</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('academico_calendario')."'>Calendario Grupos</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('academico_citas')."'>Citas</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('index')."'><i class='fa fa-home fa-fw'></i></a></li>
											</ul>
										</aside>";
								break;
							case "convivencia":
								$texto.="<aside id='aside_menu'>
											<h2>CONVIVENCIA</h2>
											<ul>
												<li><a href='page.php?p=".$obj_fun->encrypt('convivencia_registrar')."'>Ver / Registrar</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('convivencia_informes')."'>Informes</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('index')."'><i class='fa fa-home fa-fw'></i></a></li>
											</ul>
										</aside>";
								break;
							case "cartera":
								$texto.="<aside id='aside_menu'>
											<h2>CARTERA</h2>
											<ul>
												<li><a href='page.php?p=".$obj_fun->encrypt('desarrollo_remisiones_estudiantes')."'>Remisiones</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('desarrollo_informes_estudiantes')."'>Informes</a></li>";
								$texto.="   	<li><a href='page.php?p=".$obj_fun->encrypt('index')."'><i class='fa fa-home fa-fw'></i></a></li>
											</ul>
										</aside>";
								break;

							case "coordinacion":
								$texto.="<aside id='aside_menu'>
											<h2>RECTOR&Iacute;A</h2>
											<ul>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_maestros')."'>Personal Pedagógico</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_personal')."'>Personal Administrativo</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_boletines')."'>Boletines / Notas</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_informes')."'>Informes</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_seminarios')."'>{$_SESSION['nom_sem']}</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('index')."'><i class='fa fa-home fa-fw'></i></a></li>
											</ul>
										</aside>";
								break;
							case "videos":
								/*<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=maestros_video3.mp4'>3. Fin del período</a></li>*/
								$texto.="<aside id='aside_menu'>
											<h2>TUTORIALES</h2>
									</aside>";
								break;
							default:
								if($pagina!="mantenimiento"){
									$pos4=strpos($pagina,"administracion_solicitudes_reservas_items_disponibilidad_editar");
									if(($pos4===false)){
										$texto.="
										<aside id='aside_menu'>
												<h2>MENÚ</h2>
												<ul>
													<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion')."'>Rectoría</a></li>
													<li><a href='page.php?p=".$obj_fun->encrypt('academico')."'>Académico</a></li>
													<li><a href='page.php?p=".$obj_fun->encrypt('academico_anotador_llegadas_tarde')."'>Registro Llegadas Tarde</a></li>
													<li><a href='page.php?p=".$obj_fun->encrypt('convivencia')."'>Convivencia</a></li>
													<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_matriculas')."'>Matrículas y Admisiones</a></li>
													<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc_procesos')."'>Sistema de Gestión</a></li>";
										if((isset($_SESSION['reg_adm']))&&($_SESSION['reg_adm']=='1')){
											$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('administracion_solicitudes')."'>Centro de Servicios</a></li>";
										}
										$texto.="	
													<li title='Instructivos de Uso de la plataforma'><a href='page.php?p=".$obj_fun->encrypt('videos')."'><i class='fa fa-video fa-fw'></i> Tutoriales</a></li>								
												</ul>
											</aside>";
									}
								}
								break;
						}
						break;
					case "maestros":
						switch ($menu) {
							case "academico":
								$pos1=strpos($pagina,"valoraciones_frases_antes");
								$pos2=strpos($pagina,"valoraciones_frases_despues");
								if(($pos1===false) and ($pos2===false)){
									$texto.="<aside id='aside_menu'>
												<h2>ACADÉMICO</h2>
												<ul>
													<li><a href='page.php?p=".$obj_fun->encrypt('academico_carga')."'>Carga Académica</a></li>
													<li><a href='page.php?p=".$obj_fun->encrypt('academico_horario')."'>Horario</a></li>
													<li><a href='page.php?p=".$obj_fun->encrypt('academico_estandares')."'>Estándares</a></li>
													<li><a href='page.php?p=".$obj_fun->encrypt('academico_dba')."'>DBA</a></li>
													<li><a href='page.php?p=".$obj_fun->encrypt('academico_indicadores')."'>Indicadores</a></li>
													<li><a href='page.php?p=".$obj_fun->encrypt('academico_planeador')."'>Planeador</a></li>
													<li><a href='page.php?p=".$obj_fun->encrypt('academico_calendario_docente')."'>Calendario Docente</a></li>
													<li><a href='page.php?p=".$obj_fun->encrypt('academico_anotador')."'>Anotador Diario</a></li>
													<li><a href='page.php?p=".$obj_fun->encrypt('academico_anotador_vs_horario')."'>Horario Vs Anotador</a></li>
													<li><a href='page.php?p=".$obj_fun->encrypt('academico_mapa_grupo')."'>Mapa de Grupo</a></li>
													<li><a href='page.php?p=".$obj_fun->encrypt('academico_valoraciones')."'>Valoraciones</a></li>
													<li><a href='page.php?p=".$obj_fun->encrypt('academico_calendario')."'>Calendario Grupos</a></li>
													<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_grupos_focales')."'>Grupos Focales</a></li>
													<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_mosaicos')."'>Mosaicos</a></li>
													<li><a href='page.php?p=".$obj_fun->encrypt('academico_citas')."'>Citas</a></li>
													<li><a href='page.php?p=".$obj_fun->encrypt('academico_seminarios')."'>{$_SESSION['nom_sem']}</a></li>
													<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_estudiantes')."'>Estudiantes</a></li>";
									$obj_bd = new data();
									$obj_bd->bd_consultar("select * from v64t where (ced_pro='".$ced_pro."')");
									if($obj_bd->numregistros>0){			
										$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('academico_matriculas')."'>Matrículas</a></li>";
									}
									$texto.="		<li><a href='page.php?p=".$obj_fun->encrypt('index')."'><i class='fa fa-home fa-fw'></i></a></li>
												</ul>
											</aside>
												";
								}
								break;
							case "convivencia":
								$texto.="<aside id='aside_menu'>
											<h2>CONVIVENCIA</h2>
											<ul>
												<li><a href='page.php?p=".$obj_fun->encrypt('convivencia_registrar')."'>Ver / Registrar</a></li>";
								if($tip=='1'){	
									$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('convivencia_maestros')."'>Personal Pedagógico</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('convivencia_informes')."'>Informes</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_mosaicos')."'>Mosaicos</a></li>";
								}
								$texto.="   	<li><a href='page.php?p=".$obj_fun->encrypt('index')."'><i class='fa fa-home fa-fw'></i></a></li>
											</ul>
										</aside>";
								break;
							case "desarrollo_estudiantes":
								$texto.="<aside id='aside_menu'>
											<h2>".strtoupper($this->nom_aco_int)." ESTUDIANTES</h2>
											<ul>
												<li><a href='page.php?p=".$obj_fun->encrypt('desarrollo_remisiones_estudiantes')."'>Remisión / Atención</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('desarrollo_inclusion')."'>Inclusión</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('desarrollo_informes_estudiantes')."'>Informes</a></li>";
								$texto.="   	<li><a href='page.php?p=".$obj_fun->encrypt('index')."'><i class='fa fa-home fa-fw'></i></a></li>
											</ul>
										</aside>";
								break;
							case "desarrollo_empleados":
								$texto.="<aside id='aside_menu'>
											<h2>".strtoupper($this->nom_aco_int)." EMPLEADOS</h2>
											<ul>
												<li><a href='page.php?p=".$obj_fun->encrypt('desarrollo_remisiones_empleados')."'>Atención</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('desarrollo_informes_empleados')."'>Informes</a></li>";
								$texto.="   	<li><a href='page.php?p=".$obj_fun->encrypt('index')."'><i class='fa fa-home fa-fw'></i></a></li>
											</ul>
										</aside>";
								break;
							case "coordinacion":
								$texto.="<aside id='aside_menu'>
											<h2>COORDINACI&Oacute;N</h2>
											<ul>
												<li><a href='page.php?p=".$obj_fun->encrypt('administrador_parametros2')."'>Parámetros</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_maestros')."'>Personal Pedagógico</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_grupos')."'>Grupos</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_areas')."'>Áreas</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_proyectos')."'>Proyectos</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_asignaturas')."'>Asignaturas</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_prefijos')."'>Prefijo/Indicadores</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_boletines')."'>Boletines / Notas</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_mosaicos')."'>Mosaicos</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_cierre')."'>Cierre Períodos</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_seminarios')."'>{$_SESSION['nom_sem']}</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_informes')."'>Informes</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_crear_ano')."'>Cierre Año</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('index')."'><i class='fa fa-home fa-fw'></i></a></li>
											</ul>
										</aside>";
								break;
							case "servicio_social":
								$texto.="<aside id='aside_menu'>
											<h2>SERVICIO SOCIAL</h2>
											<ul>";
								if(((isset($_SESSION['coo_ser_soc']))&&($_SESSION['coo_ser_soc']=='1'))||($_SESSION['coo']=='1')){
									$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('servicio_categorias')."'>Categorías</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('servicio_actividades')."'>Actividades</a></li>";												
								}
								$texto.="		<li><a href='page.php?p=".$obj_fun->encrypt('servicio_registro')."'>Registro</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('index')."'><i class='fa fa-home fa-fw'></i></a></li>
											</ul>
										</aside>";
								break;
							case "videos":
								/*<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=maestros_video3.mp4'>3. Fin del período</a></li>*/
								$texto.="<aside id='aside_menu'>
											<h2>TUTORIALES</h2>";
											
								if($coo=='1'){
									$texto.="
											<h2>Coordinación</h2>
											<ul>
												<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=coordinador_video1.mp4'>1. Implementación</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=coordinador_video2.mp4' title='Crear Personal de Acompañamiento Integral'>2. Personal de AI</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=valoracion_individual_estudiante.mp4'>3. Consulta Valoración Estudiante</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=ingreso_notas_pendientes.mp4'>4. Ingreso de Notas Pendientes</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=color_areas_informe_anotador.mp4'>5. Actualizacion 2020</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=coordinador_prefijos_indicadores.mp4'>6. Prefijos de Indicadores</a></li>
											</ul>
											";
								}
								if($tip==1){
									$texto.="
											<h2>COORDINACIÓN DE SECCIÓN</h2>
											<ul>
												<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=informe_justificacion_ausencias.mp4'>1. Informe de Justificación de Ausencias</a></li>
											</ul>
											";
								}	
								if($tip>1){
									$texto.="
											<h2>".strtoupper($this->nom_aco_int)." ESTUDIANTES</h2>
											<ul>
												<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=acompanamiento_video1.mp4'>1. Video 1</a></li>
											</ul>
											
											";
								}										
								$texto.="<h2>Personal Pedagógico</h2>
										<ul>
											<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=maestros_video1.mp4'>1. Planeación</a></li>
											<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=maestros_video2.mp4'>2. Trabajo diario</a></li>
											<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=justificacion_ausencias.mp4'>3. Justificación de Ausencias</a></li>
											<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=menu_valoraciones.mp4'>4. Menú de Valoraciones</a></li>
											<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=valoraciones_excel.mp4'>5.Valoraciones en Excel</a></li>
											<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=act2020.mp4'>6. Actualizacion 2020</a></li>
											<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=maestros_matriculas_virtuales.mp4'>7. Matrículas Virtuales</a></li>
											<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=maestros_indicadores.mp4'>8. Indicadores de Desempeño</a></li>
										</ul>";
								if((isset($_SESSION['reg_adm']))&&($_SESSION['reg_adm']=='1')){
									$texto.="
										<h2>Centro de Servicios</h2>
											<ul>
												<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=realizar_solicitudes.mp4'>1. Realizar Solicitudes</a></li>
											</ul>";
								}
								$texto.="	<ul>
												<li><a href='page.php?p=".$obj_fun->encrypt('index')."'><i class='fa fa-home fa-fw'></i></a></li>
											</ul>";
								$texto.="</aside>";
								break;
							default:
								if($pagina!="mantenimiento"){
									$pos4=strpos($pagina,"administracion_solicitudes_reservas_items_disponibilidad_editar");
									if(($pos4===false)){
										$texto.="<aside id='aside_menu'>
													<h2>MENÚ</h2>
													<ul>";
										if($coo=='1'){
												$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion')."'>Coordinaci&oacute;n</a></li>";
										}
										$texto.="
														<li><a href='page.php?p=".$obj_fun->encrypt('academico')."'>Académico</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('convivencia')."'>Convivencia</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('desarrollo_estudiantes')."'>".$this->nom_aco_int." Estudiantes</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_matriculas')."'>Matrículas y Admisiones</a></li>";
										$texto.="		<li><a href='page.php?p=".$obj_fun->encrypt('desarrollo_empleados')."'>".$this->nom_aco_int." Empleados</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc_procesos')."'>Sistema de Gestión</a></li>";
										if((isset($_SESSION['reg_adm']))&&($_SESSION['reg_adm']=='1')){
											$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('administracion_solicitudes')."'>Centro de Servicios</a></li>";
										}
										if(((isset($_SESSION['coo_ser_soc']))&&($_SESSION['coo_ser_soc']=='1'))||($_SESSION['coo']=='1')){
											$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('servicio_social')."'>Servicio Social</a></li>";
										}else{
											$obj_bd = new data();
											$obj_bd->bd_consultar("select * from v67t where (ced_pro='".$ced_pro."')");
											if($obj_bd->numregistros>0){
												$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('servicio_social')."'>Servicio Social</a></li>";
											}
										}
										$texto.="
														<li title='Instructivos de Uso de la plataforma'><a href='page.php?p=".$obj_fun->encrypt('videos')."'><i class='fa fa-video fa-fw'></i> Tutoriales</a></li>								
													</ul>
												</aside>";
									}
								}
								break;
						}
						break;
					case "empleados":						
						switch ($tip) {
							case '0':  //Secretaria academica
								if($pagina!="mantenimiento"){
									switch ($menu) {
										case "videos":
											$texto.="<aside id='aside_menu'>
														<h2>TUTORIALES</h2>
														<ul>
															<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=secretaria_video1.mp4'>1. Implementación</a></li>
															<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=coordinador_video2.mp4' title='Crear Personal de Acompañamiento Integral'>2. Personal de AI</a></li>
															<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=secretaria_matriculas_virtuales.mp4'>3. Crear Matrículas Virtuales</a></li>
															<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=maestros_matriculas_virtuales.mp4'>4. Asentar Matrículas Virtuales</a></li>
															<li><a href='page.php?p=".$obj_fun->encrypt('index')."'><i class='fa fa-home fa-fw'></i></a></li>
														</ul>
													</aside>";
											break;
										default:
											$pos1=strpos($pagina,"valoraciones_frases_antes");
											$pos2=strpos($pagina,"valoraciones_frases_despues");
											$pos3=strpos($pagina,"secretaria_matriculas_impresiones");
											$pos4=strpos($pagina,"administracion_solicitudes_reservas_items_disponibilidad_editar");
											if(($pos1===false) and ($pos2===false) and ($pos3===false) and ($pos4===false)){
												$texto.="<aside id='aside_menu'>
															<h2>SECRETARÍA</h2>
															<ul>
																<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_estudiantes')."'>Estudiantes</a></li>
																<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_maestros')."'>Personal Pedagógico</a></li>
																<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_personal')."'>Personal Administrativo</a></li>
																<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_egresados')."'>Egresados</a></li>
																<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_boletines')."'>Boletines / Notas</a></li>
																<li><a href='page.php?p=".$obj_fun->encrypt('academico_valoraciones')."'>Valoraciones</a></li>
																<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_mosaicos')."'>Mosaicos</a></li>
																<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_matriculas')."'>Matrículas y Admisiones</a></li>
																<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_informes')."'>Informes</a></li>
																<li><a href='page.php?p=".$obj_fun->encrypt('porteria_citas')."'>Citas</a></li>
																<li><a href='page.php?p=".$obj_fun->encrypt('academico_anotador_llegadas_tarde')."'>Registro Llegadas Tarde</a></li>";
												if((isset($_SESSION['reg_adm']))&&($_SESSION['reg_adm']=='1')){
													$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('administracion_solicitudes')."'>Centro de Servicios</a></li>";
												}
												$texto.="		<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc_procesos')."'>Sistema de Gestión</a></li>
																<li title='Instructivos de Uso de la plataforma'><a href='page.php?p=".$obj_fun->encrypt('videos')."'><i class='fa fa-video fa-fw'></i> Tutoriales</a></li>
															</ul>
														</aside>";
											}
											break;
									}
								}
								break;
							case '1':  //recepcionista
								if($pagina!="mantenimiento"){
									$pos4=strpos($pagina,"administracion_solicitudes_reservas_items_disponibilidad_editar");
									if(($pos4===false)){
										$texto.="<aside id='aside_menu'>
													<h2>RECEPCIÓN</h2>
													<ul>
														<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_estudiantes')."'>Estudiantes</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_maestros')."'>Personal Pedagógico</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_personal')."'>Personal Administrativo</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_mosaicos')."'>Mosaicos Estudiantes</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('porteria_citas')."'>Citas</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('academico_anotador_llegadas_tarde')."'>Registro Llegadas Tarde</a></li>";
										$obj_bd = new data();
										$obj_bd->bd_consultar("select * from v64t where (ced_pro='".$ced_pro."')");
										if($obj_bd->numregistros>0){
											$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_matriculas')."'>Matrículas y Admisiones</a></li>";
										}
										if((isset($_SESSION['reg_adm']))&&($_SESSION['reg_adm']=='1')){
											$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('administracion_solicitudes')."'>Centro de Servicios</a></li>";
										}
										$texto.="		<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc_procesos')."'>Sistema de Gestión</a></li>
													</ul>
												</aside>";
									}
								}
								break;
							case '2':  //porteria
								if($pagina!="mantenimiento"){
									$pos4=strpos($pagina,"administracion_solicitudes_reservas_items_disponibilidad_editar");
									if(($pos4===false)){
										$texto.="<aside id='aside_menu'>
													<h2>PORTERÍA</h2>
													<ul>
														<li><a href='page.php?p=".$obj_fun->encrypt('porteria_citas')."'>Citas</a></li>";
										if((isset($_SESSION['reg_adm']))&&($_SESSION['reg_adm']=='1')){
											$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('administracion_solicitudes')."'>Centro de Servicios</a></li>";
										}
										$texto.="		<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc_procesos')."'>Sistema de Gestión</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc_procesos')."'>Ingresos y Salidas de Personal</a></li>
													</ul>
												</aside>";
									}
								}
								break;
							case '5':  //enfermeria
								switch ($menu) {
									case "videos":
											$texto.="<aside id='aside_menu'>
														<h2>TUTORIALES</h2>
														<ul>
															<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=Enfermeria.mp4'>1. El rol de la enfermería</a></li>
															<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=acompanamiento_video1.mp4'>2. Registro y Atención</a></li>
															<li><a href='page.php?p=".$obj_fun->encrypt('index')."'><i class='fa fa-home fa-fw'></i></a></li>
														</ul>
													</aside>";
											break;
									case "desarrollo_estudiantes":
										$texto.="<aside id='aside_menu'>
													<h2>".strtoupper($this->nom_aco_int)." ESTUDIANTES</h2>
													<ul>
														<li><a href='page.php?p=".$obj_fun->encrypt('desarrollo_remisiones_estudiantes')."'>Remisión / Atención</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('desarrollo_informes_estudiantes')."'>Informes</a></li>";
										$texto.="   	<li><a href='page.php?p=".$obj_fun->encrypt('index')."'><i class='fa fa-home fa-fw'></i></a></li>
													</ul>
												</aside>";
										break;
									case "desarrollo_empleados":
										$texto.="<aside id='aside_menu'>
													<h2>".strtoupper($this->nom_aco_int)." EMPLEADOS</h2>
													<ul>
														<li><a href='page.php?p=".$obj_fun->encrypt('desarrollo_remisiones_empleados')."'>Atención</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('desarrollo_informes_empleados')."'>Informes</a></li>";
										$texto.="   	<li><a href='page.php?p=".$obj_fun->encrypt('index')."'><i class='fa fa-home fa-fw'></i></a></li>
													</ul>
												</aside>";
										break;
									default:
										if($pagina!="mantenimiento"){
											$pos4=strpos($pagina,"administracion_solicitudes_reservas_items_disponibilidad_editar");
											if(($pos4===false)){
												$texto.="<aside id='aside_menu'>
															<h2>ENFERMERÍA</h2>
															<ul>
																<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_estudiantes')."'>Estudiantes</a></li>
																<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_mosaicos')."'>Mosaicos</a></li>
																<li><a href='page.php?p=".$obj_fun->encrypt('desarrollo_estudiantes')."'>".$this->nom_aco_int." Estudiantes</a></li>
																<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_matriculas')."'>Matrículas y Admisiones</a></li>";
												$texto.="		<li><a href='page.php?p=".$obj_fun->encrypt('desarrollo_empleados')."'>".$this->nom_aco_int." Empleados</a></li>";
												if((isset($_SESSION['reg_adm']))&&($_SESSION['reg_adm']=='1')){
													$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('administracion_solicitudes')."'>Centro de Servicios</a></li>";
												}
												$texto.="		<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc_procesos')."'>Sistema de Gestión</a></li>
																<li title='Instructivos de Uso de la plataforma'><a href='page.php?p=".$obj_fun->encrypt('videos')."'><i class='fa fa-video fa-fw'></i> Tutoriales</a></li>															
															</ul>
														</aside>";
											}
										}
										break;
								}
								break;
							case '6':  //Personal Administrativo
								if($pagina!="mantenimiento"){
									$texto.="<aside id='aside_menu'>
												<h2>CONSULTAS</h2>
												<ul>
													<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_estudiantes')."'>Estudiantes</a></li>
													<li><a href='page.php?p=".$obj_fun->encrypt('porteria_citas')."'>Citas</a></li>";
									if(($_SESSION['con_des_hum_adm']=="1")||($_SESSION['con_eco_adm']=='1')||($_SESSION['org_adm']=='1')){
										$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_matriculas')."'>Matrículas y Admisiones</a></li>";
									}else{
										$obj_bd = new data();
										$obj_bd->bd_consultar("select * from v64t where (ced_pro='".$ced_pro."')");
										if($obj_bd->numregistros>0){
											$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_matriculas')."'>Matrículas y Admisiones</a></li>";
										}
									}
									if((isset($_SESSION['reg_adm']))&&($_SESSION['reg_adm']=='1')){
										$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('administracion_solicitudes')."'>Centro de Servicios</a></li>";
									}
									$texto.="		<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc_procesos')."'>Sistema de Gestión</a></li>
												</ul>
											</aside>";
								}
								break;
							case '7':  //Servicios Generales
								if($pagina!="mantenimiento"){
									$texto.="<aside id='aside_menu'>
												<h2>SERVICIOS</h2>
												<ul>";
									if(($_SESSION['con_des_hum_adm']=="1")||($_SESSION['con_eco_adm']=='1')||($_SESSION['org_adm']=='1')){
										$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_matriculas')."'>Matrículas y Admisiones</a></li>";
									}
									if((isset($_SESSION['reg_adm']))&&($_SESSION['reg_adm']=='1')){
										$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('administracion_solicitudes')."'>Centro de Servicios</a></li>";
									}
									$texto.="		<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc_procesos')."'>Sistema de Gestión</a></li>
												</ul>
											</aside>";
								}
								break;
							case '9':  //Administracion Economo
								if($pagina!="mantenimiento"){
									$pos4=strpos($pagina,"administracion_solicitudes_reservas_items_disponibilidad_editar");
									if(($pos4===false)){
										$texto.="<aside id='aside_menu'>
													<h2>ADMINISTRACIÓN</h2>
													<ul>
														<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_estudiantes')."'>Estudiantes</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_mosaicos')."'>Mosaico Estudiantes</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_mosaicos_maestros')."'>Mosaico Pedagógico</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_mosaicos_personal')."'>Mosaico Administrativos</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_maestros')."'>Personal Pedagógico</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_personal')."'>Personal Administrativo</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_matriculas')."'>Matrículas y Admisiones</a></li>";
										if((isset($_SESSION['reg_adm']))&&($_SESSION['reg_adm']=='1')){
											$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('administracion_solicitudes')."'>Centro de Servicios</a></li>";
										}
										$texto.="		<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc_procesos')."'>Sistema de Gestión</a></li>
													</ul>
												</aside>";
									}
								}
								break;
							case '10':  //Jefe de Mantenimiento
								if($pagina!="mantenimiento"){
									$pos4=strpos($pagina,"administracion_solicitudes_reservas_items_disponibilidad_editar");
									if(($pos4===false)){
										$texto.="<aside id='aside_menu'>
													<h2>MANTENIMIENTO</h2>
													<ul>";
										if(($_SESSION['con_des_hum_adm']=="1")||($_SESSION['con_eco_adm']=='1')||($_SESSION['org_adm']=='1')){
											$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_matriculas')."'>Matrículas y Admisiones</a></li>";
										}
										if((isset($_SESSION['reg_adm']))&&($_SESSION['reg_adm']=='1')){
											$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('administracion_solicitudes')."'>Centro de Servicios</a></li>";
										}
										$texto.="		<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc_procesos')."'>Sistema de Gestión</a></li>
													</ul>
												</aside>";
									}
								}
								break;
							case '11':  //Operario de Mantenimiento
								if($pagina!="mantenimiento"){
									$pos4=strpos($pagina,"administracion_solicitudes_reservas_items_disponibilidad_editar");
									if(($pos4===false)){
										$texto.="<aside id='aside_menu'>
													<h2>MANTENIMIENTO</h2>
													<ul>";
										if(($_SESSION['con_des_hum_adm']=="1")||($_SESSION['con_eco_adm']=='1')||($_SESSION['org_adm']=='1')){
											$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_matriculas')."'>Matrículas y Admisiones</a></li>";
										}
										if((isset($_SESSION['reg_adm']))&&($_SESSION['reg_adm']=='1')){
											$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('administracion_solicitudes')."'>Centro de Servicios</a></li>";
										}
										$texto.="		<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc_procesos')."'>Sistema de Gestión</a></li>
													</ul>
												</aside>";
									}
								}
								break;
							case '12':  //Jardinería
								if($pagina!="mantenimiento"){
									$pos4=strpos($pagina,"administracion_solicitudes_reservas_items_disponibilidad_editar");
									if(($pos4===false)){
										$texto.="<aside id='aside_menu'>
													<h2>JARDINERÍA</h2>
													<ul>";
										if(($_SESSION['con_des_hum_adm']=="1")||($_SESSION['con_eco_adm']=='1')||($_SESSION['org_adm']=='1')){
											$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_matriculas')."'>Matrículas y Admisiones</a></li>";
										}
										if((isset($_SESSION['reg_adm']))&&($_SESSION['reg_adm']=='1')){
											$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('administracion_solicitudes')."'>Centro de Servicios</a></li>";
										}
										$texto.="		<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc_procesos')."'>Sistema de Gestión</a></li>
													</ul>
												</aside>";
									}
								}
								break;
							case '13':  //Carpintería
								if($pagina!="mantenimiento"){
									$pos4=strpos($pagina,"administracion_solicitudes_reservas_items_disponibilidad_editar");
									if(($pos4===false)){
										$texto.="<aside id='aside_menu'>
													<h2>CARPINTERÍA</h2>
													<ul>";
										if(($_SESSION['con_des_hum_adm']=="1")||($_SESSION['con_eco_adm']=='1')||($_SESSION['org_adm']=='1')){
											$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_matriculas')."'>Matrículas y Admisiones</a></li>";
										}
										if((isset($_SESSION['reg_adm']))&&($_SESSION['reg_adm']=='1')){
											$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('administracion_solicitudes')."'>Centro de Servicios</a></li>";
										}
										$texto.="		<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc_procesos')."'>Sistema de Gestión</a></li>
													</ul>
												</aside>";
									}
								}
								break;
							case '14':  //Conductor
								if($pagina!="mantenimiento"){
									$pos4=strpos($pagina,"administracion_solicitudes_reservas_items_disponibilidad_editar");
									if(($pos4===false)){
										$texto.="<aside id='aside_menu'>
													<h2>CONDUCTOR</h2>
													<ul>";
										if(($_SESSION['con_des_hum_adm']=="1")||($_SESSION['con_eco_adm']=='1')||($_SESSION['org_adm']=='1')){
											$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_matriculas')."'>Matrículas y Admisiones</a></li>";
										}
										if((isset($_SESSION['reg_adm']))&&($_SESSION['reg_adm']=='1')){
											$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('administracion_solicitudes')."'>Centro de Servicios</a></li>";
										}
										$texto.="		<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc_procesos')."'>Sistema de Gestión</a></li>
													</ul>
												</aside>";
									}
								}
								break;
							case '15':  //Audiovisuales
								if($pagina!="mantenimiento"){
									$pos4=strpos($pagina,"administracion_solicitudes_reservas_items_disponibilidad_editar");
									if(($pos4===false)){
										$texto.="<aside id='aside_menu'>
													<h2>AUDIOVISUALES</h2>
													<ul>
														<li><a href='page.php?p=".$obj_fun->encrypt('administrador_fotos')."'>Fotografías</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('administrador_fondos')."'>Fondos</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_mosaicos')."'>Mosaico Estudiantes</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_mosaicos_maestros')."'>Mosaico Pedagógico</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_mosaicos_personal')."'>Mosaico Administrativos</a></li>";
										if(($_SESSION['con_des_hum_adm']=="1")||($_SESSION['con_eco_adm']=='1')||($_SESSION['org_adm']=='1')){
											$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_matriculas')."'>Matrículas y Admisiones</a></li>";
										}else{
											$obj_bd = new data();
											$obj_bd->bd_consultar("select * from v64t where (ced_pro='".$ced_pro."')");
											if($obj_bd->numregistros>0){
												$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_matriculas')."'>Matrículas y Admisiones</a></li>";
											}
										}
										if((isset($_SESSION['reg_adm']))&&($_SESSION['reg_adm']=='1')){
											$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('administracion_solicitudes')."'>Centro de Servicios</a></li>";
										}
										$texto.="		<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc_procesos')."'>Sistema de Gestión</a></li>
													</ul>
												</aside>";
									}
								}
								break;
							case '16':  //Almacenista
								if($pagina!="mantenimiento"){
									$pos4=strpos($pagina,"administracion_solicitudes_reservas_items_disponibilidad_editar");
									if(($pos4===false)){
										$texto.="<aside id='aside_menu'>
													<h2>ALMACENISTA</h2>
													<ul>";
										if(($_SESSION['con_des_hum_adm']=="1")||($_SESSION['con_eco_adm']=='1')||($_SESSION['org_adm']=='1')){
											$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_matriculas')."'>Matrículas y Admisiones</a></li>";
										}else{
											$obj_bd = new data();
											$obj_bd->bd_consultar("select * from v64t where (ced_pro='".$ced_pro."')");
											if($obj_bd->numregistros>0){
												$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_matriculas')."'>Matrículas y Admisiones</a></li>";
											}
										}
										if((isset($_SESSION['reg_adm']))&&($_SESSION['reg_adm']=='1')){
											$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('administracion_solicitudes')."'>Centro de Servicios</a></li>";
										}
										$texto.="		<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc_procesos')."'>Sistema de Gestión</a></li>
													</ul>
												</aside>";
									}
								}
								break;
							case '17':  //Coordinador Admisiones
								if($pagina!="mantenimiento"){
									$pos4=strpos($pagina,"administracion_solicitudes_reservas_items_disponibilidad_editar");
									if(($pos4===false)){
										$texto.="<aside id='aside_menu'>
													<h2>ADMISIONES</h2>
													<ul>
														<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_estudiantes')."'>Estudiantes</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_maestros')."'>Personal Pedagógico</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_personal')."'>Personal Administrativo</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_mosaicos')."'>Mosaico Estudiantes</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_matriculas')."'>Matrículas y Admisiones</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_informes')."'>Informes</a></li>
														<li><a href='page.php?p=".$obj_fun->encrypt('academico_citas')."'>Citas</a></li>";

										if((isset($_SESSION['reg_adm']))&&($_SESSION['reg_adm']=='1')){
											$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('administracion_solicitudes')."'>Centro de Servicios</a></li>";
										}
										$texto.="		<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc_procesos')."'>Sistema de Gestión</a></li>
													</ul>
												</aside>";
									}
								}
								break;
							case '18':  //Trabajador(a) Social
								if($pagina!="mantenimiento"){
									$pos4=strpos($pagina,"administracion_solicitudes_reservas_items_disponibilidad_editar");
									if(($pos4===false)){
										$texto.="<aside id='aside_menu'>
													<h2>TRABAJO SOCIAL</h2>
													<ul>";
														//<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_estudiantes')."'>Estudiantes</a></li>
														

										if((isset($_SESSION['reg_adm']))&&($_SESSION['reg_adm']=='1')){
											$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('administracion_solicitudes')."'>Centro de Servicios</a></li>";
										}
										$texto.="		<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc_procesos')."'>Sistema de Gestión</a></li>
													</ul>
												</aside>";
									}
								}
								break;
							case '19':  //Auxiliar Matrículas
								if($pagina!="mantenimiento"){
									$texto.="<aside id='aside_menu'>
												<h2>CONSULTAS</h2>
												<ul>
													<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_estudiantes')."'>Estudiantes</a></li>
													<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_matriculas')."'>Matrículas y Admisiones</a></li>
													<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc_procesos')."'>Sistema de Gestión</a></li>
												</ul>
											</aside>";
								}
								break;
							case '20':  //Coordinador SGC
								if($pagina!="mantenimiento"){
									switch ($menu) {
										case "administrador_sgc":
											$texto.="<aside id='aside_menu'>
														<h2>SISTEMA DE GESTIÓN</h2>
														<ul>
															<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc_codigos')."'>Códigos SGC</a></li>
															<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc_procesos')."'>Documentos</a></li>												
															<li><a href='page.php?p=".$obj_fun->encrypt('index')."'><i class='fa fa-home fa-fw'></i></a></li>
														</ul>
													</aside>";
											break;
										default:
											$pos4=strpos($pagina,"administracion_solicitudes_reservas_items_disponibilidad_editar");
											if(($pos4===false)){
												$texto.="<aside id='aside_menu'>
															<h2>COORDINADOR SISTEMA DE GESTIÓN</h2>
															<ul>
																<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc')."'>Sistema de Gestión</a></li>
																<li><a href='page.php?p=".$obj_fun->encrypt('secretaria_matriculas')."'>Matrículas y Admisiones</a></li>";
												if((isset($_SESSION['reg_adm']))&&($_SESSION['reg_adm']=='1')){
													$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('administracion_solicitudes')."'>Centro de Servicios</a></li>";
												}
												$texto.="	</ul>
														</aside>";
											}
									}
								}
								break;
						}
						break;
					case "Administrador":
						switch ($menu) {
							case "administrador_sgc":
								$texto.="<aside id='aside_menu'>
											<h2>SISTEMA DE GESTIÓN</h2>
											<ul>
												<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc_codigos')."'>Códigos SGC</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc_procesos')."'>Documentos</a></li>												
												<li><a href='page.php?p=".$obj_fun->encrypt('index')."'><i class='fa fa-home fa-fw'></i></a></li>
											</ul>
										</aside>";
								break;
							case "videos":
								$texto.="<aside id='aside_menu'>
											<h2>TUTORIALES</h2>
											<ul>
												<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=administrador_video1.mp4'>1. Implementación</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=coordinador_video2.mp4' title='Crear Personal de Acompañamiento Integral'>2. Personal de AI</a></li>
												
												<li><a href='page.php?p=".$obj_fun->encrypt('index')."'><i class='fa fa-home fa-fw'></i></a></li>
											</ul>
										</aside>";
								break;
							default:
								$texto.="<aside id='aside_menu'>
											<h2>ADMINISTRADOR</h2>
											<ul>
												<li><a href='page.php?p=".$obj_fun->encrypt('administrador_colores')."'>Colores</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('administrador_parametros')."'>Parámetros</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('administrador_fotos')."'>Fotografías</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_mosaicos')."'>Mosaico Estudiantes</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_mosaicos_maestros')."'>Mosaico Pedagógico</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_mosaicos_personal')."'>Mosaico Administrativos</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_maestros')."'>Personal Pedagógico</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('coordinacion_personal')."'>Personal Administrativo</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('administrador_fondos')."'>Fondos</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('administrador_sgc')."'>Sistema de Gestión</a></li>
												
												<li title='Instructivos de Uso de la plataforma'><a href='page.php?p=".$obj_fun->encrypt('videos')."'><i class='fa fa-video fa-fw'></i> Tutoriales</a></li>
											</ul>
										</aside>";
								break;
						}
						break;
					case "estudiante":
						if($_SESSION['ced']!=""){
							$obj_bd = new data();
							$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru from m10t where (can='') and (num_doc='{$_SESSION['ced']}')");
							if ($obj_bd->numregistros > 0)
							{
								$r = $obj_bd->bd_extraer();
								$mat_est[]=$r['cod_est'];
								$cod=$r['cod_est'];														
								$codenc=$obj_fun->encrypt($r['cod_est']);
								$nom_est=$r['nom_est'];
								$nomenc=$obj_fun->encrypt($r['nom_est']);
								$graenc=$obj_fun->encrypt($r[2]);
								$gra=$r[2];
								$mat_gra=explode("-",$gra);
								$nivel=$mat_gra[0];
								$obj_bd1 = new data();
								$obj_bd1->bd_base_gen();
								$obj_bd1->bd_consultar("Select * from m27t where niv='".$nivel."' order by id");
								if ($obj_bd1->numregistros > 0){
									$registro1 = $obj_bd1->bd_extraer();
									$val=$registro1["val"];
								}
								$texto.="
								<aside id='aside_menu'>
									<h2>$nom_est $cod</h2>
									<ul>
										<li><a href='page.php?p=".$obj_fun->encrypt('familia_academico')."&c=$codenc&n=$nomenc&g=$graenc'>Académico</a></li>";
								if($_SESSION['mos_hor']=='1'){
									$texto.="
										<li><a href='page.php?p=".$obj_fun->encrypt('familia_horario')."&c=$codenc&n=$nomenc&g=$graenc'>Horario</a></li>";
								}
								$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_calendario')."&c=$codenc&n=$nomenc&g=$graenc'>Calendario</a></li>";
								if($_SESSION['des_bol']=='1'){
									$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_boletines')."&c=$codenc&n=$nomenc&g=$graenc'>Boletines</a></li>";
								}
								if(($val>=$_SESSION['gra_min_sem'])&&($val<=$_SESSION['gra_max_sem'])){
									$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_seminarios')."&c=$codenc&n=$nomenc&g=$graenc'>{$_SESSION['nom_sem']}</a></li>";
								}
											
								$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('index')."'><i class='fa fa-home fa-fw'></i></a></li>
									</ul>
								</aside>";	
							}
						}
						break;
					
					case "familia":
						switch ($menu) {
							case 'familia_estudiante':
								
								$codenc=$_REQUEST["c"];
								$graenc=$_REQUEST["g"];
								$nomenc=$_REQUEST["n"];

								$nom_est=$obj_fun->decrypt($nomenc);
								$cod=$obj_fun->decrypt($codenc);
								$gra=$obj_fun->decrypt($graenc);
								$mat_gra=explode("-",$gra);
								$nivel=$mat_gra[0];
								$obj_bd1 = new data();
								$obj_bd1->bd_base_gen();
								$obj_bd1->bd_consultar("Select * from m27t where niv='".$nivel."' order by id");
								if ($obj_bd1->numregistros > 0){
									$registro1 = $obj_bd1->bd_extraer();
									$val=$registro1["val"];
								}
								$texto.="<aside id='aside_menu'>
											<h2>$nom_est $cod</h2>
											<ul>
												<li><a href='page.php?p=".$obj_fun->encrypt('familia_academico')."&c=$codenc&n=$nomenc&g=$graenc'>Académico Período</a></li>";
								if($_SESSION['ver_con_per']=='1'){
									$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('familia_academico_condensado')."&c=$codenc&n=$nomenc&g=$graenc'>Académico Acumulado</a></li>";
								}
								if($_SESSION['mos_con']=='1'){
									$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('familia_convivencia')."&c=$codenc&n=$nomenc&g=$graenc'>Convivencia</a></li>";
								}
								if($_SESSION['mos_hor']=='1'){
									$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('familia_horario')."&c=$codenc&n=$nomenc&g=$graenc'>Horario</a></li>";
								}
								$texto.="		<li><a href='page.php?p=".$obj_fun->encrypt('familia_calendario')."&c=$codenc&n=$nomenc&g=$graenc'>Calendario</a></li>";
								//if($_SESSION['nom_usu']=='Felipe'){
									$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('familia_cartera')."&c=$codenc&n=$nomenc&g=$graenc'>Pagos y Cartera</a></li>";
								//}
								if($_SESSION['des_bol']=='1'){
									$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('familia_boletines')."&c=$codenc&n=$nomenc&g=$graenc'>Boletines</a></li>";
								}
								$obj_bd = new data();
								$obj_bd->bd_base($this->bdatos_pacad.$_SESSION['ano_mat']);
								$obj_bd->bd_consultar("Select cod_est, mat, can from m10t where (cod_est='$cod')");
								if ($obj_bd->numregistros > 0){
									$registro=$obj_bd->bd_extraer();
									if($ano_mat==$obj_bd->ano_act){
										if(($registro['mat']=='') and ($registro['can']=='')){
											$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_datos')."&c=$codenc&n=$nomenc&g=$graenc'>Datos</a></li>";
											
											
										}
									}else{
										if(($registro['mat']=='1') and ($registro['can']=='')){
											if($_SESSION['fec_ini_mat_ant']<=$fec){
												$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_datos')."&c=$codenc&n=$nomenc&g=$graenc'>Datos</a></li>";
												
											}
										}else{
											if($_SESSION['fec_ini_mat']<=$fec){
												if(($registro['mat']=='') and ($registro['can']=='')){
													$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_datos')."&c=$codenc&n=$nomenc&g=$graenc'>Datos</a></li>";
													
												}else{
													$obj_bd->bd_base($this->bdatos_pacad.($ano_mat));
													$obj_bd->bd_consultar("Select cod_est, mat, can from m10t where (cod_est='$cod')");
													if ($obj_bd->numregistros > 0){
														if($_SESSION['fec_ini_mat']<=$fec){
															$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_datos')."&c=$codenc&n=$nomenc&g=$graenc'>Datos</a></li>";
															
														}
													}
												}
											}
										}
									}
									//$texto.="<li>".$_SESSION['fec_ini_mat'].", ".$fec."</li>";
								}else{
									$obj_bd->bd_base($this->bdatos_pacad.($ano_mat));
									$obj_bd->bd_consultar("Select cod_est, mat, can from m10t where (cod_est='$cod')");
									if ($obj_bd->numregistros > 0){
										if($_SESSION['fec_ini_mat']<=$fec){
											$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_datos')."&c=$codenc&n=$nomenc&g=$graenc'>Datos</a></li>";
											
										}
									}
									//$texto.="<li>".$_SESSION['fec_ini_mat'].", ".$fec."</li>";
								}
								$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_matriculas')."&c=$codenc&n=$nomenc&g=$graenc'>Matrículas</a></li>";
								
								if(($val>=$_SESSION['gra_min_sem'])&&($val<=$_SESSION['gra_max_sem'])){
									$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_seminarios')."&c=$codenc&n=$nomenc&g=$graenc'>{$_SESSION['nom_sem']}</a></li>";
								}
											
								$texto.="	<li><a href='page.php?p=".$obj_fun->encrypt('index')."'><i class='fa fa-home fa-fw'></i></a></li>
										</ul>
									</aside>
										";
								break;
							case "videos":
								$texto.="<aside id='aside_menu'>
											<h2>TUTORIALES</h2>
											<ul>
												
												<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=padres_de_familia_video_2.mp4'>2. El día a día</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=matriculas_virtuales.mp4'>3. Matrículas Virtuales</a></li>
												<li><a href='page.php?p=".$obj_fun->encrypt('index')."'><i class='fa fa-home fa-fw'></i></a></li>
											</ul>
										</aside>";//<li><a href='page.php?p=".$obj_fun->encrypt('videos_reproducir')."&nv=padres_de_familia_video_1.mp4'>1. Matrículas</a></li>

								break;
							default:
								if($pagina!="mantenimiento"){
									$mat_est=array();
									$obj_bd = new data();
									$this->est_ant = false;
									$texto.="<aside id='aside_estudiantes'>
												<h2>ESTUDIANTES</h2>
												<ul>";
												if($_SESSION['ced']!=""){
													$obj_bd->bd_base($obj_bd->bdatos_pacad.$obj_bd->ano_act);
													if($_SESSION['obl_adm_mat']=='1'){
														$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m12t.cor, m10t.mat, m10t.can from (m10t inner join m12t on m10t.cod_est=m12t.cod_est) where (can='') and (((m10t.nue='1') and (m10t.adm='1')) or (m10t.nue='')) and (m12t.ced='{$_SESSION['ced']}')");
													}else{
														$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m12t.cor, m10t.mat, m10t.can from (m10t inner join m12t on m10t.cod_est=m12t.cod_est) where (can='') and (m12t.ced='{$_SESSION['ced']}')");
													}
													if ($obj_bd->numregistros > 0)
													{
														$i=1;
														while ($i<=$obj_bd->numregistros){
															$r = $obj_bd->bd_extraer();

															if($this->buscar_estudiante_matriz($mat_est,$r['cod_est'])=="-1"){
																if(($r['mat']=='1')&&($r['can']=='')){$this->est_ant=true;}
																$mat_est[]=$r['cod_est'];														
																$codenc=$obj_fun->encrypt($r['cod_est']);
																$nom_est=$r['nom_est'];
																$nomenc=$obj_fun->encrypt($r['nom_est']);
																$gra=$obj_fun->encrypt($r[2]);

																$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_estudiante')."&c=$codenc&g=$gra&n=$nomenc'>$nom_est</a></li>";
															}
															$i++;
														}
													}
													if($_SESSION['obl_adm_mat']=='1'){
														$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m13t.cor, m10t.mat, m10t.can from (m10t inner join m13t on m10t.cod_est=m13t.cod_est) where (can='') and (((m10t.nue='1') and (m10t.adm='1')) or (m10t.nue='')) and (m13t.ced='{$_SESSION['ced']}')");
													}else{
														$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m13t.cor, m10t.mat, m10t.can from (m10t inner join m13t on m10t.cod_est=m13t.cod_est) where (can='') and (m13t.ced='{$_SESSION['ced']}')");
													}
													if ($obj_bd->numregistros > 0)
													{
														$i=1;
														while ($i<=$obj_bd->numregistros){
															$r = $obj_bd->bd_extraer();
															if($this->buscar_estudiante_matriz($mat_est,$r['cod_est'])=="-1"){
																if(($r['mat']=='1')&&($r['can']=='')){$this->est_ant=true;}
																$mat_est[]=$r['cod_est'];		
																$codenc=$obj_fun->encrypt($r['cod_est']);
																$nom_est=$r['nom_est'];
																$nomenc=$obj_fun->encrypt($r['nom_est']);
																$gra=$obj_fun->encrypt($r[2]);

																$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_estudiante')."&c=$codenc&g=$gra&n=$nomenc'>$nom_est</a></li>";
															}
															$i++;
														}
													}
													if($_SESSION['obl_adm_mat']=='1'){
														$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m11t.cor, m10t.mat, m10t.can from (m10t inner join m11t on m10t.cod_est=m11t.cod_est) where (can='') and (((m10t.nue='1') and (m10t.adm='1')) or (m10t.nue='')) and (m11t.ced='{$_SESSION['ced']}')");
													}else{
														$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m11t.cor, m10t.mat, m10t.can from (m10t inner join m11t on m10t.cod_est=m11t.cod_est) where (can='') and (m11t.ced='{$_SESSION['ced']}')");
													}
													
													if ($obj_bd->numregistros > 0)
													{
														$i=1;
														while ($i<=$obj_bd->numregistros){
															$r = $obj_bd->bd_extraer();
															if($this->buscar_estudiante_matriz($mat_est,$r['cod_est'])=="-1"){
																if(($r['mat']=='1')&&($r['can']=='')){$this->est_ant=true;}
																$mat_est[]=$r['cod_est'];		
																$codenc=$obj_fun->encrypt($r['cod_est']);
																$nom_est=$r['nom_est'];
																$nomenc=$obj_fun->encrypt($r['nom_est']);
																$gra=$obj_fun->encrypt($r[2]);

																$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_estudiante')."&c=$codenc&g=$gra&n=$nomenc'>$nom_est</a></li>";
															}
															$i++;
														}
													}
													if($_SESSION['obl_adm_mat']=='1'){
														$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m11t.cor, m10t.mat, m10t.can from (m10t inner join m11t on m10t.cod_est=m11t.cod_est) where (can='') and (((m10t.nue='1') and (m10t.adm='1')) or (m10t.nue='')) and (m11t.ced_con_adi='{$_SESSION['ced']}')");
													}else{
														$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m11t.cor, m10t.mat, m10t.can from (m10t inner join m11t on m10t.cod_est=m11t.cod_est) where (can='') and (m11t.ced_con_adi='{$_SESSION['ced']}')");
													}
													
													if ($obj_bd->numregistros > 0)
													{
														$i=1;
														while ($i<=$obj_bd->numregistros){
															$r = $obj_bd->bd_extraer();
															if($this->buscar_estudiante_matriz($mat_est,$r['cod_est'])=="-1"){
																if(($r['mat']=='1')&&($r['can']=='')){$this->est_ant=true;}
																$mat_est[]=$r['cod_est'];		
																$codenc=$obj_fun->encrypt($r['cod_est']);
																$nom_est=$r['nom_est'];
																$nomenc=$obj_fun->encrypt($r['nom_est']);
																$gra=$obj_fun->encrypt($r[2]);

																$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_estudiante')."&c=$codenc&g=$gra&n=$nomenc'>$nom_est</a></li>";
															}
															$i++;
														}
													}
													if($ano_act!=$ano_mat){
														$obj_bd = new data();
														$obj_bd->bd_base($obj_bd->bdatos_pacad.($ano_mat));
														if($_SESSION['obl_adm_mat']=='1'){
															$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m12t.cor from (m10t inner join m12t on m10t.cod_est=m12t.cod_est) where (can='') and (((m10t.nue='1') and (m10t.adm='1')) or (m10t.nue='')) and (m12t.ced='{$_SESSION['ced']}')");
														}else{
															$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m12t.cor from (m10t inner join m12t on m10t.cod_est=m12t.cod_est) where (can='') and (m12t.ced='{$_SESSION['ced']}')");
														}
														
														if ($obj_bd->numregistros > 0)
														{
															$i=1;
															while ($i<=$obj_bd->numregistros){
																$r = $obj_bd->bd_extraer();
																//$texto.="<li>{$r[0]}</li>";
																if($this->buscar_estudiante_matriz($mat_est,$r[0])=="-1"){
																	
																	$mat_est[]=$r['cod_est'];															
																	$codenc=$obj_fun->encrypt($r['cod_est']);
																	$nom_est=$r['nom_est'];
																	$nomenc=$obj_fun->encrypt($r['nom_est']);
																	$gra=$obj_fun->encrypt($r[2]);

																	$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_estudiante')."&c=$codenc&g=$gra&n=$nomenc'>$nom_est</a></li>";
																}
																$i++;
															}
														}
														if($_SESSION['obl_adm_mat']=='1'){
															$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m13t.cor from (m10t inner join m13t on m10t.cod_est=m13t.cod_est) where (can='') and (((m10t.nue='1') and (m10t.adm='1')) or (m10t.nue='')) and (m13t.ced='{$_SESSION['ced']}')");
														}else{
															$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m13t.cor from (m10t inner join m13t on m10t.cod_est=m13t.cod_est) where (can='') and (m13t.ced='{$_SESSION['ced']}')");
														}
														
														if ($obj_bd->numregistros > 0)
														{
															$i=1;
															while ($i<=$obj_bd->numregistros){
																$r = $obj_bd->bd_extraer();
																if($this->buscar_estudiante_matriz($mat_est,$r['cod_est'])=="-1"){
																	$mat_est[]=$r['cod_est'];															
																	$codenc=$obj_fun->encrypt($r['cod_est']);
																	$nom_est=$r['nom_est'];
																	$nomenc=$obj_fun->encrypt($r['nom_est']);
																	$gra=$obj_fun->encrypt($r[2]);

																	$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_estudiante')."&c=$codenc&g=$gra&n=$nomenc'>$nom_est</a></li>";
																}
																$i++;
															}
														}
														if($_SESSION['obl_adm_mat']=='1'){
															$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m11t.cor, m10t.mat, m10t.can from (m10t inner join m11t on m10t.cod_est=m11t.cod_est) where (can='') and (((m10t.nue='1') and (m10t.adm='1')) or (m10t.nue='')) and (m11t.ced='{$_SESSION['ced']}')");
														}else{
															$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m11t.cor, m10t.mat, m10t.can from (m10t inner join m11t on m10t.cod_est=m11t.cod_est) where (can='') and (m11t.ced='{$_SESSION['ced']}')");
														}
														
														if ($obj_bd->numregistros > 0)
														{
															$i=1;
															while ($i<=$obj_bd->numregistros){
																$r = $obj_bd->bd_extraer();
																if($this->buscar_estudiante_matriz($mat_est,$r['cod_est'])=="-1"){
																	if(($r['mat']=='1')&&($r['can']=='')){$this->est_ant=true;}
																	$mat_est[]=$r['cod_est'];		
																	$codenc=$obj_fun->encrypt($r['cod_est']);
																	$nom_est=$r['nom_est'];
																	$nomenc=$obj_fun->encrypt($r['nom_est']);
																	$gra=$obj_fun->encrypt($r[2]);

																	$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_estudiante')."&c=$codenc&g=$gra&n=$nomenc'>$nom_est</a></li>";
																}
																$i++;
															}
														}
														if($_SESSION['obl_adm_mat']=='1'){
															$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m11t.cor from (m10t inner join m11t on m10t.cod_est=m11t.cod_est) where (can='') and (((m10t.nue='1') and (m10t.adm='1')) or (m10t.nue='')) and (m11t.ced_con_adi='{$_SESSION['ced']}')");
														}else{
															$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m11t.cor from (m10t inner join m11t on m10t.cod_est=m11t.cod_est) where (can='') and (m11t.ced_con_adi='{$_SESSION['ced']}')");
														}
														
														if ($obj_bd->numregistros > 0)
														{
															$i=1;
															while ($i<=$obj_bd->numregistros){
																$r = $obj_bd->bd_extraer();
																if($this->buscar_estudiante_matriz($mat_est,$r['cod_est'])=="-1"){
																	$mat_est[]=$r['cod_est'];		
																	$codenc=$obj_fun->encrypt($r['cod_est']);
																	$nom_est=$r['nom_est'];
																	$nomenc=$obj_fun->encrypt($r['nom_est']);
																	$gra=$obj_fun->encrypt($r[2]);

																	$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_estudiante')."&c=$codenc&g=$gra&n=$nomenc'>$nom_est</a></li>";
																}
																$i++;
															}
														}
													}
												}else{
													$obj_bd = new data();
													$obj_bd->bd_base($obj_bd->bdatos_pacad.$obj_bd->ano_act);
													if($_SESSION['obl_adm_mat']=='1'){
														$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m12t.cor, m10t.mat, m10t.can from (m10t inner join m12t on m10t.cod_est=m12t.cod_est) where (can='') and (((m10t.nue='1') and (m10t.adm='1')) or (m10t.nue='')) and (m12t.cor='{$_SESSION['ema']}')");
													}else{
														$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m12t.cor, m10t.mat, m10t.can from (m10t inner join m12t on m10t.cod_est=m12t.cod_est) where (can='') and (m12t.cor='{$_SESSION['ema']}')");
													}
													
													if ($obj_bd->numregistros > 0)
													{
														$i=1;
														while ($i<=$obj_bd->numregistros){
															$r = $obj_bd->bd_extraer();

															if($this->buscar_estudiante_matriz($mat_est,$r['cod_est'])=="-1"){
																if(($r['mat']=='1')&&($r['can']=='')){$this->est_ant=true;}
																$mat_est[]=$r['cod_est'];														
																$codenc=$obj_fun->encrypt($r['cod_est']);
																$nom_est=$r['nom_est'];
																$nomenc=$obj_fun->encrypt($r['nom_est']);
																$gra=$obj_fun->encrypt($r[2]);

																$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_estudiante')."&c=$codenc&g=$gra&n=$nomenc'>$nom_est</a></li>";
															}
															$i++;
														}
													}
													if($_SESSION['obl_adm_mat']=='1'){
														$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m13t.cor, m10t.mat, m10t.can from (m10t inner join m13t on m10t.cod_est=m13t.cod_est) where (can='') and (((m10t.nue='1') and (m10t.adm='1')) or (m10t.nue='')) and (m13t.cor='{$_SESSION['ema']}')");
													}else{
														$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m13t.cor, m10t.mat, m10t.can from (m10t inner join m13t on m10t.cod_est=m13t.cod_est) where (can='') and (m13t.cor='{$_SESSION['ema']}')");
													}
													
													if ($obj_bd->numregistros > 0)
													{
														$i=1;
														while ($i<=$obj_bd->numregistros){
															$r = $obj_bd->bd_extraer();
															if($this->buscar_estudiante_matriz($mat_est,$r['cod_est'])=="-1"){
																if(($r['mat']=='1')&&($r['can']=='')){$this->est_ant=true;}
																$mat_est[]=$r['cod_est'];		
																$codenc=$obj_fun->encrypt($r['cod_est']);
																$nom_est=$r['nom_est'];
																$nomenc=$obj_fun->encrypt($r['nom_est']);
																$gra=$obj_fun->encrypt($r[2]);

																$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_estudiante')."&c=$codenc&g=$gra&n=$nomenc'>$nom_est</a></li>";
															}
															$i++;
														}
													}
													if($_SESSION['obl_adm_mat']=='1'){
														$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m11t.cor, m10t.mat, m10t.can from (m10t inner join m11t on m10t.cod_est=m11t.cod_est) where (can='') and (((m10t.nue='1') and (m10t.adm='1')) or (m10t.nue='')) and (m11t.cor='{$_SESSION['ema']}')");
													}else{
														$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m11t.cor, m10t.mat, m10t.can from (m10t inner join m11t on m10t.cod_est=m11t.cod_est) where (can='') and (m11t.ced='{$_SESSION['ced']}')");
													}
													
													if ($obj_bd->numregistros > 0)
													{
														$i=1;
														while ($i<=$obj_bd->numregistros){
															$r = $obj_bd->bd_extraer();
															if($this->buscar_estudiante_matriz($mat_est,$r['cod_est'])=="-1"){
																if(($r['mat']=='1')&&($r['can']=='')){$this->est_ant=true;}
																$mat_est[]=$r['cod_est'];		
																$codenc=$obj_fun->encrypt($r['cod_est']);
																$nom_est=$r['nom_est'];
																$nomenc=$obj_fun->encrypt($r['nom_est']);
																$gra=$obj_fun->encrypt($r[2]);

																$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_estudiante')."&c=$codenc&g=$gra&n=$nomenc'>$nom_est</a></li>";
															}
															$i++;
														}
													}
													if($_SESSION['obl_adm_mat']=='1'){
														$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m11t.cor from (m10t inner join m11t on m10t.cod_est=m11t.cod_est) where (can='') and (((m10t.nue='1') and (m10t.adm='1')) or (m10t.nue='')) and (m11t.cor_con_adi='{$_SESSION['ema']}')");
													}else{
														$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m11t.cor from (m10t inner join m11t on m10t.cod_est=m11t.cod_est) where (can='') and (m11t.ced_con_adi='{$_SESSION['ced']}')");
													}
													
													if ($obj_bd->numregistros > 0)
													{
														$i=1;
														while ($i<=$obj_bd->numregistros){
															$r = $obj_bd->bd_extraer();
															if($this->buscar_estudiante_matriz($mat_est,$r['cod_est'])=="-1"){
																$mat_est[]=$r['cod_est'];		
																$codenc=$obj_fun->encrypt($r['cod_est']);
																$nom_est=$r['nom_est'];
																$nomenc=$obj_fun->encrypt($r['nom_est']);
																$gra=$obj_fun->encrypt($r[2]);

																$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_estudiante')."&c=$codenc&g=$gra&n=$nomenc'>$nom_est</a></li>";
															}
															$i++;
														}
													}
													if($ano_act!=$ano_mat){
														$obj_bd = new data();
														$obj_bd->bd_base($obj_bd->bdatos_pacad.($ano_mat));
														if($_SESSION['obl_adm_mat']=='1'){
															$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m12t.cor from (m10t inner join m12t on m10t.cod_est=m12t.cod_est) where (can='') and (((m10t.nue='1') and (m10t.adm='1')) or (m10t.nue='')) and (m12t.cor='{$_SESSION['ema']}')");
														}else{
															$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m12t.cor from (m10t inner join m12t on m10t.cod_est=m12t.cod_est) where (can='') and (m12t.cor='{$_SESSION['ema']}')");
														}
														
														if ($obj_bd->numregistros > 0)
														{
															$i=1;
															while ($i<=$obj_bd->numregistros){
																$r = $obj_bd->bd_extraer();
																//$texto.="<li>{$r[0]}</li>";
																if($this->buscar_estudiante_matriz($mat_est,$r[0])=="-1"){
																	
																	$mat_est[]=$r['cod_est'];															
																	$codenc=$obj_fun->encrypt($r['cod_est']);
																	$nom_est=$r['nom_est'];
																	$nomenc=$obj_fun->encrypt($r['nom_est']);
																	$gra=$obj_fun->encrypt($r[2]);

																	$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_estudiante')."&c=$codenc&g=$gra&n=$nomenc'>$nom_est</a></li>";
																}
																$i++;
															}
														}
														if($_SESSION['obl_adm_mat']=='1'){
															$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m13t.cor from (m10t inner join m13t on m10t.cod_est=m13t.cod_est) where (can='') and (((m10t.nue='1') and (m10t.adm='1')) or (m10t.nue='')) and (m13t.cor='{$_SESSION['ema']}')");
														}else{
															$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m13t.cor from (m10t inner join m13t on m10t.cod_est=m13t.cod_est) where (can='') and (m13t.cor='{$_SESSION['ema']}')");
														}
														
														if ($obj_bd->numregistros > 0)
														{
															$i=1;
															while ($i<=$obj_bd->numregistros){
																$r = $obj_bd->bd_extraer();
																if($this->buscar_estudiante_matriz($mat_est,$r['cod_est'])=="-1"){
																	$mat_est[]=$r['cod_est'];															
																	$codenc=$obj_fun->encrypt($r['cod_est']);
																	$nom_est=$r['nom_est'];
																	$nomenc=$obj_fun->encrypt($r['nom_est']);
																	$gra=$obj_fun->encrypt($r[2]);

																	$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_estudiante')."&c=$codenc&g=$gra&n=$nomenc'>$nom_est</a></li>";
																}
																$i++;
															}
														}
														if($_SESSION['obl_adm_mat']=='1'){
															$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m11t.cor, m10t.mat, m10t.can from (m10t inner join m11t on m10t.cod_est=m11t.cod_est) where (can='') and (((m10t.nue='1') and (m10t.adm='1')) or (m10t.nue='')) and (m11t.cor='{$_SESSION['ema']}')");
														}else{
															$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m11t.cor, m10t.mat, m10t.can from (m10t inner join m11t on m10t.cod_est=m11t.cod_est) where (can='') and (m11t.ced='{$_SESSION['ced']}')");
														}
														
														if ($obj_bd->numregistros > 0)
														{
															$i=1;
															while ($i<=$obj_bd->numregistros){
																$r = $obj_bd->bd_extraer();
																if($this->buscar_estudiante_matriz($mat_est,$r['cod_est'])=="-1"){
																	if(($r['mat']=='1')&&($r['can']=='')){$this->est_ant=true;}
																	$mat_est[]=$r['cod_est'];		
																	$codenc=$obj_fun->encrypt($r['cod_est']);
																	$nom_est=$r['nom_est'];
																	$nomenc=$obj_fun->encrypt($r['nom_est']);
																	$gra=$obj_fun->encrypt($r[2]);

																	$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_estudiante')."&c=$codenc&g=$gra&n=$nomenc'>$nom_est</a></li>";
																}
																$i++;
															}
														}
														if($_SESSION['obl_adm_mat']=='1'){
															$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m11t.cor from (m10t inner join m11t on m10t.cod_est=m11t.cod_est) where (can='') and (((m10t.nue='1') and (m10t.adm='1')) or (m10t.nue='')) and (m11t.cor_con_adi='{$_SESSION['ema']}')");
														}else{
															$obj_bd->bd_consultar("Select m10t.cod_est, m10t.nom_est, m10t.gru, m11t.cor from (m10t inner join m11t on m10t.cod_est=m11t.cod_est) where (can='') and (m11t.ced_con_adi='{$_SESSION['ced']}')");
														}
														
														if ($obj_bd->numregistros > 0)
														{
															$i=1;
															while ($i<=$obj_bd->numregistros){
																$r = $obj_bd->bd_extraer();
																if($this->buscar_estudiante_matriz($mat_est,$r['cod_est'])=="-1"){
																	$mat_est[]=$r['cod_est'];		
																	$codenc=$obj_fun->encrypt($r['cod_est']);
																	$nom_est=$r['nom_est'];
																	$nomenc=$obj_fun->encrypt($r['nom_est']);
																	$gra=$obj_fun->encrypt($r[2]);

																	$texto.="<li><a href='page.php?p=".$obj_fun->encrypt('familia_estudiante')."&c=$codenc&g=$gra&n=$nomenc'>$nom_est</a></li>";
																}
																$i++;
															}
														}
													}
													/*$texto.="<li>Cédula del Padre de Familia está vacía</li>";*/
												}

									$texto.="		<li title='Instructivos de Uso de la plataforma'><a href='page.php?p=".$obj_fun->encrypt('videos')."'><i class='fa fa-video fa-fw'></i> Tutoriales</a></li>
												</ul>
											</aside>";
								}
						}
						break;
				}
			}
		}
		$pos1=strpos($pagina,"valoraciones_frases_antes");
		$pos2=strpos($pagina,"valoraciones_frases_despues");
		$pos3=strpos($pagina,"secretaria_matriculas_impresiones");
		$pos4=strpos($pagina,"administracion_solicitudes_reservas_items_disponibilidad_editar");
		if(($pos1!==false)||($pos2!==false)||($pos3!==false)||($pos4!==false)){
			$texto.="	<section id='principal' style='width: 95%;'>";
		}else{
			$texto.="	<section id='principal'>";			
		}
		switch ($pagina)
		{
			case 'index':
				$texto.=$this->index();
				break;
			case 'mantenimiento':
				$texto.=$this->mantenimiento();
				break;
			case 'usuario':
				$texto.=$this->index();
				break;
			case 'academico':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$texto.=$this->academico();
				}
				break;
			case 'convivencia':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$texto.=$this->convivencia();
				}
				break;
			case 'desarrollo_estudiantes':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$texto.=$this->desarrollo_estudiantes();
				}
				break;
			case 'desarrollo_empleados':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$texto.=$this->desarrollo_empleados();
				}
				break;
			case 'cartera':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$texto.=$this->cartera();
				}
				break;
			case 'coordinacion':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$texto.=$this->coordinacion();
				}
				break;
			case 'familia':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$texto.=$this->convivencia();
				}
				break;
			case 'familia_estudiante':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$texto.=$this->academico();
				}
				break;	
			case 'usuario_maestro_formulario':
				$obj_for = new registro_usuario();
				$texto.=$obj_for->usuario_maestro_formulario();
				break;
			case 'usuario_maestro_formulario_guardar':
				$obj_for = new registro_usuario();
				$texto.=$obj_for->usuario_maestro_formulario_guardar();
				break;
			case 'usuario_empleado_formulario':
				$obj_for = new registro_usuario();
				$texto.=$obj_for->usuario_empleado_formulario();
				break;
			case 'usuario_empleado_formulario_guardar':
				$obj_for = new registro_usuario();
				$texto.=$obj_for->usuario_empleado_formulario_guardar();
				break;							
			case 'validar_usuario':
			    $obj_for = new registro_usuario();
				$texto.=$obj_for->validar_usuario();
				break;
			case 'registrar_usuario':
			    $obj_for = new registro_usuario();
				$texto.=$obj_for->registrar_usuario();
				break;
			case 'formulario_registro':
			    $obj_for = new registro_usuario();
				$texto.=$obj_for->formulario_registro();
				break;
			case 'recordar_contra':
			    $obj_for = new registro_usuario();
				$texto.=$obj_for->recordar_contra();
				break;
			case 'solicitud_contra':
			    $obj_for = new registro_usuario();
				$texto.=$obj_for->solicitud_contra();
				break;
			case 'enviar_contra':
			    $obj_for = new registro_usuario();
				$texto.=$obj_for->enviar_contra();
				break;
			case 'aviso_privacidad':
			    $obj_for = new registro_usuario();
				$texto.=$obj_for->aviso_privacidad();
				break;
			case 'aviso_privacidad_inscribir':
			    $obj_for = new registro_inscripciones();
				$texto.=$obj_for->aviso_privacidad();
				break;
			case 'guardar_autorizacion':
				$obj_for = new registro_usuario();
				$texto.=$obj_for->guardar_autorizacion();
				break;
			case 'inscripciones_datos':
			    $obj_for = new registro_inscripciones();
				$texto.=$obj_for->inscripciones_datos();
				break;
			
			case 'inscripciones_datos_buscar_estudiante':
				$obj_for = new registro_inscripciones();
				$texto.=$obj_for->inscripciones_datos_buscar_estudiante();
				break;	
			case 'formulario_cambiar_contra':
				if($nom=="")	
				{
					$texto.=$this->index();
				}
				else
				{
					$obj_for = new registro_usuario();
					$texto.=$obj_for->formulario_cambiar_contra();
				}
				break;
			case 'solicitud_cambiar_contra':
				if($nom=="")	
				{
					$texto.=$this->index();
				}
				else
				{
					$obj_for = new registro_usuario();
					$texto.=$obj_for->solicitud_cambiar_contra();
				}
				break;
			case 'cambiar_contra':
				$obj_for = new registro_usuario();
				$texto.=$obj_for->cambiar_contra();
				break;
			case 'formulario_restablecer_contra':
				if($nom=="")	
				{
					$texto.=$this->index();
				}
				else
				{
					$obj_for = new registro_usuario();
					$texto.=$obj_for->formulario_restablecer_contra();
				}
				break;
			case 'restablecer_contra':
				if($nom=="")	
				{
					$texto.=$this->index();
				}
				else
				{
					$obj_for = new registro_usuario();
					$texto.=$obj_for->restablecer_contra();
				}
				break;
			case 'autorizacion_tratamiento_datos':
				if($nom=="")	
				{
					$texto.=$this->index();
				}
				else
				{
					$obj_for = new registro_usuario();
					$texto.=$obj_for->autorizacion_tratamiento_datos();
				}
				break;						
			case 'cerrar_sesion':
				if(isset($_SESSION['enlace'])){
					$enlace=$_SESSION['enlace'];
					@session_unset();
					@session_destroy();
					@session_start();
					$_SESSION['enlace']=$enlace;
					$_SESSION['ie']=$enlace;
				}else{
					@session_unset();
					@session_destroy();
				}
				
				$pag='index';
				print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				break;
								
			case 'convivencia_registrar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_convivencia();
					$texto.=$obj_for->convivencia_registrar();
				}
				break;
			case 'ingresar_observacion':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_convivencia();
					$texto.=$obj_for->ingresar_observacion();
				}
				break;
			case 'ingresar_observacion_estudiante':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_convivencia();
					$texto.=$obj_for->ingresar_observacion_estudiante();
				}
				break;
			case 'guardar_observacion':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_convivencia();
					$texto.=$obj_for->guardar_observacion();
				}
				break;
			case 'administrador_fotos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administrador();
					$texto.=$obj_for->administrador_fotos();
				}
				break;

			case 'administrador_fondos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administrador();
					$texto.=$obj_for->administrador_fondos();
				}
				break;
			case 'coordinacion_actualizar_datos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_actualizar_datos();
				}
				break;	
			case 'coordinacion_datos_actualizar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_datos_actualizar_guardar();
				}
				break;			
			case 'convivencia_maestros':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_maestros('convivencia');
				}
				break;
			case 'convivencia_maestros_observaciones':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_maestros_observaciones('convivencia');
				}
				break;		
			case 'convivencia_maestros_observaciones_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_maestros_observaciones_guardar('convivencia');
				}
				break;	
			case 'convivencia_informes':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_convivencia();
					$texto.=$obj_for->convivencia_informes();
				}
				break;
			
			case 'condensado_valoraciones':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_convivencia();
					$texto.=$obj_for->condensado_valoraciones();
				}
				break;
			case 'condensado_felicitaciones':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_convivencia();
					$texto.=$obj_for->condensado_felicitaciones();
				}
				break;				
			case 'condensado_generales':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_convivencia();
					$texto.=$obj_for->condensado_generales();
				}
				break;				
			case 'observaciones_generales':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_convivencia();
					$texto.=$obj_for->observaciones_generales();
				}
				break;
			case 'guardar_observacion_general':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_convivencia();
					$texto.=$obj_for->guardar_observacion_general();
				}
				break;			
			case 'condensado_valoraciones_seccion':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_convivencia();
					$texto.=$obj_for->condensado_valoraciones_seccion();
				}
				break;
			case 'condensado_felicitaciones_seccion':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_convivencia();
					$texto.=$obj_for->condensado_felicitaciones_seccion();
				}
				break;
			case 'justificacion_ausencias_prolongadas':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_convivencia();
					$texto.=$obj_for->justificacion_ausencias_prolongadas();
				}
				break;				
			case 'condensado_generales_seccion':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_convivencia();
					$texto.=$obj_for->condensado_generales_seccion();
				}
				break;				
			case 'fallas_retardos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_convivencia();
					$texto.=$obj_for->fallas_retardos();
				}
				break;
			case 'observaciones_dia':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_convivencia();
					$texto.=$obj_for->observaciones_dia();
				}
				break;
			case 'observaciones_dia_generar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_convivencia();
					$texto.=$obj_for->observaciones_dia_generar();
				}
				break;
			case 'justificacion_faltas':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_convivencia();
					$texto.=$obj_for->justificacion_faltas();
				}
				break;	
			case 'convivencia_individual':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_convivencia();
					$texto.=$obj_for->convivencia_individual();
				}
				break;
			case 'convivencia_individual_generar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_convivencia();
					$texto.=$obj_for->convivencia_individual_generar();
				}
				break;								
			case 'comparativo_valoraciones_seccion':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_convivencia();
					$texto.=$obj_for->comparativo_valoraciones_seccion();
				}
				break;
			case 'indicadores':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new frames_indicadores();
					$texto.=$obj_for->indicadores();
				}
				break;
			case 'digitar_indicadores':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new frames_indicadores();
					$texto.=$obj_for->digitar_indicadores();
				}
				break;
			case 'guardar_indicadores':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new frames_indicadores();
					$texto.=$obj_for->guardar_indicadores();
				}
				break;
			case 'academico_carga':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_carga();
				}
				break;				
			case 'academico_carga_formulario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_carga_formulario();
				}
				break;
			case 'academico_carga_formulario_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_carga_formulario_guardar();
				}
				break;
			case 'academico_carga_eliminar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_carga_eliminar();
				}
				break;
			case 'academico_carga_area':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_carga_area();
				}
				break;
			case 'academico_carga_area_cambiar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_carga_area_cambiar();
				}
				break;
			case 'academico_horario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_horario('academico');
				}
				break;	
			case 'academico_mapa_grupo':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_mapa_grupo('academico');
				}
				break;
			case 'academico_mapa_grupo_formulario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_mapa_grupo_formulario('academico');
				}
				break;	
			case 'academico_mapa_grupo_formulario_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_mapa_grupo_formulario_guardar('academico');
				}
				break;
			case 'academico_indicadores':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_indicadores();
				}
				break;
			case 'academico_indicadores_digitar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_indicadores_digitar();
				}
				break;
			case 'academico_indicadores_digitar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_indicadores_digitar_guardar();
				}
				break;
			case 'academico_estandares':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_estandares();
				}
				break;
			case 'academico_estandares_digitar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_estandares_digitar();
				}
				break;
			case 'academico_estandares_digitar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_estandares_digitar_guardar();
				}
				break;
			case 'academico_dba':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_dba();
				}
				break;
			case 'academico_dba_digitar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_dba_digitar();
				}
				break;
			case 'academico_dba_digitar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_dba_digitar_guardar();
				}
				break;				
			case 'academico_planeador':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_planeador();
				}
				break;
			case 'academico_planeador_digitar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_planeador_digitar();
				}
				break;
			
			case 'academico_planeador_digitar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_planeador_digitar_guardar();
				}
				break;
			case 'academico_planeador_digitar_descargar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_planeador_digitar_descargar();
				}
				break;			
			case 'academico_planeador_notas':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_planeador_notas();
				}
				break;
			case 'academico_planeador_notas_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_planeador_notas_guardar();
				}
				break;				
			case 'academico_planeador_area':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_planeador_area();
				}
				break;				
			case 'academico_planeador_area_imprimir':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_planeador_area_imprimir();
				}
				break;
			case 'academico_planeador_notas_no_100':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_planeador_notas_no_100();
				}
				break;
			case 'academico_planeador_indicadores':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_planeador_indicadores();
				}
				break;
			case 'academico_planeador_indicadores_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_planeador_indicadores_guardar();
				}
				break;
			case 'academico_valoraciones':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones('academico');
				}
				break;
			case 'academico_valoraciones_digitar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_digitar('academico');
				}
				break;
			case 'academico_valoraciones_digitar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_digitar_guardar('academico');
				}
				break;
			case 'academico_valoraciones_digitar_guardar_cambio_nota':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_digitar_guardar_cambio_nota('academico');
				}
				break;				
			case 'academico_valoraciones_digitar_borrar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_digitar_borrar('academico');
				}
				break;
			case 'academico_valoraciones_digitar_faltantes':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_digitar_faltantes('academico');
				}
				break;
			case 'academico_valoraciones_digitar_faltantes_guardar':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_digitar_faltantes_guardar('academico');
				}
				break;
			case 'academico_valoraciones_individual':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_individual('academico');
				}
				break;
			case 'academico_valoraciones_individual_valoraciones':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_individual_valoraciones('academico');
				}
				break;
			case 'academico_valoraciones_individual_finales':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_individual_finales('academico');
				}
				break;
			case 'academico_valoraciones_individual_finales_guardar':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_individual_finales_guardar('academico');
				}
				break;
			case 'academico_valoraciones_individual_finales_borrar':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_individual_finales_borrar('academico');
				}
				break;
			case 'academico_valoraciones_individual_certificado_parcial_generar':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_individual_certificado_parcial_generar('academico');
				}
				break;
			case 'academico_valoraciones_digitar_recuperaciones':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_digitar_recuperaciones('academico');
				}
				break;
			case 'academico_valoraciones_digitar_recuperaciones_guardar':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_digitar_recuperaciones_guardar('academico');
				}
				break;
			case 'academico_valoraciones_digitar_recuperaciones_borrar':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_digitar_recuperaciones_borrar('academico');
				}
				break;
			case 'academico_valoraciones_condensado_recuperaciones':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_condensado_recuperaciones('academico');
				}
				break;
			case 'academico_valoraciones_condensado_acumulado':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_condensado_acumulado('academico');
				}
				break;
			case 'academico_valoraciones_condensado_acumulado_areas':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_condensado_acumulado_areas('academico');
				}
				break;
			case 'academico_valoraciones_condensado_acumulado_parcial':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_condensado_acumulado_parcial('academico');
				}
				break;
			case 'academico_valoraciones_resumen_desempenos':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_resumen_desempenos('academico');
				}
				break;
			case 'academico_valoraciones_resumen_comision':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_resumen_comision('academico');
				}
				break;
			case 'academico_valoraciones_resumen_no_aprobados':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_resumen_no_aprobados('academico');
				}
				break;
			case 'academico_valoraciones_condensado_asignaturas_recuperaciones':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_condensado_asignaturas_recuperaciones('academico');
				}
				break;
			case 'academico_valoraciones_condensado_areas_recuperaciones':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_condensado_areas_recuperaciones('academico');
				}
				break;

			case 'academico_valoraciones_frases_antes':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_frases_antes('academico');
				}
				break;
			case 'academico_valoraciones_frases_antes_guardar':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_frases_antes_guardar('academico');
				}
				break;
			case 'academico_valoraciones_frases_despues':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_frases_despues('academico');
				}
				break;
			case 'academico_valoraciones_frases_despues_guardar':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_frases_despues_guardar('academico');
				}
				break;
			case 'academico_valoraciones_parcial':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_parcial('academico');
				}
				break;
			case 'academico_valoraciones_condensado':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_condensado('academico');
				}
				break;
			case 'academico_valoraciones_condensado_areas':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_condensado_areas('academico');
				}
				break;
			case 'academico_valoraciones_faltantes_asignatura':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_faltantes_asignatura('academico');
				}
				break;
			case 'academico_valoraciones_faltantes_area':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_faltantes_area('academico');
				}
				break;				
			case 'academico_valoraciones_observaciones':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_observaciones('academico');
				}
				break;					
			case 'academico_valoraciones_observaciones_guardar':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_observaciones_guardar('academico');
				}
				break;
			case 'academico_valoraciones_resumen_areas':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_valoraciones_resumen_areas('academico');
				}
				break;
			case 'academico_calendario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_calendario('academico');
				}
				break;
			case 'academico_calendario_docente':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_calendario_docente('academico');
				}
				break;				
			case 'academico_citas':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_citas();
				}
				break;
			case 'academico_citas_crear':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_citas_crear();
				}
				break;
			case 'academico_citas_crear_citar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_citas_crear_citar();
				}
				break;																																									
			case 'academico_citas_crear_citar_formulario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_citas_crear_citar_formulario();
				}
				break;
			case 'academico_citas_editar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_citas_editar();
				}
				break;
			case 'academico_citas_editar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_citas_editar_guardar();
				}
				break;
			case 'academico_citas_registrar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_citas_registrar();
				}
				break;
			case 'academico_citas_confirmar':
				$obj_for = new registro_academico();
				$texto.=$obj_for->academico_citas_confirmar();
				break;
			case 'academico_recibido_informe_parcial_confirmar':
				$obj_for = new registro_academico();
				$texto.=$obj_for->academico_recibido_informe_parcial_confirmar();
				break;
			case 'academico_citas_registrar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_citas_registrar_guardar();
				}
				break;
			case 'academico_citas_informes':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_citas_informes();
				}
				break;
			case 'academico_citas_imprimir':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_citas_imprimir();
				}
				break;
			case 'academico_citas_formato':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_citas_formato();
				}
				break;	
			case 'academico_citas_estadistico_periodo':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_citas_estadistico_periodo();
				}
				break;
			case 'academico_citas_estadistico':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_citas_estadistico();
				}
				break;		
			case 'academico_citas_clasificacion_estudiante':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_citas_clasificacion_estudiante();
				}
				break;
			case 'academico_citas_resumen_estudiante':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_citas_resumen_estudiante();
				}
				break;												
			case 'academico_anotador':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_anotador();
				}
				break;
			case 'academico_anotador_ingresar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_anotador_ingresar();
				}
				break;
			case 'academico_anotador_ingresar2':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_anotador_ingresar2();
				}
				break;
			case 'academico_anotador_asistencia_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_anotador_asistencia_guardar();
				}
				break;
			case 'academico_anotador_asistencia_guardar_justificacion':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_anotador_asistencia_guardar_justificacion();
				}
				break;
				
			case 'academico_anotador_asistencia_eliminar_justificacion':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_anotador_asistencia_eliminar_justificacion();
				}
				break;
			case 'academico_anotador_ingresar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_anotador_ingresar_guardar();
				}
				break;
			case 'academico_anotador_ingresar_eliminar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_anotador_ingresar_eliminar();
				}
				break;
			case 'academico_anotador_imprimir':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_anotador_imprimir();
				}
				break;
			case 'academico_anotador_imprimir_grupo':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_anotador_imprimir_grupo();
				}
				break;
			case 'academico_anotador_llegadas_tarde':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_anotador_llegadas_tarde();
				}
				break;
			case 'academico_anotador_vs_horario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_anotador_vs_horario('academico');
				}
				break;
			case 'academico_matriculas':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_bd = new data();
					$obj_bd->bd_consultar("select * from v64t where (ced_pro='".$ced_pro."')");
					if($obj_bd->numregistros>0){
						$obj_for = new registro_academico();
						$texto.=$obj_for->academico_matriculas();
					}else{
						$pag='academico';
						print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
					}
				}
				break;
			case 'academico_matriculas_matricular':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_bd = new data();
					$obj_bd->bd_consultar("select * from v64t where (ced_pro='".$ced_pro."')");
					if($obj_bd->numregistros>0){
						$obj_for = new registro_secretaria();
						$texto.=$obj_for->secretaria_matriculas_matricular('academico');
					}else{
						$pag='academico';
						print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
					}
				}
				break;
			case 'academico_matriculas_matricular_documentos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_bd = new data();
					$obj_bd->bd_consultar("select * from v64t where (ced_pro='".$ced_pro."')");
					if($obj_bd->numregistros>0){
						$obj_for = new registro_secretaria();
						$texto.=$obj_for->secretaria_matriculas_matricular_documentos('academico');
					}else{
						$pag='academico';
						print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
					}
				}
				break;
			case 'academico_matriculas_matricular_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_bd = new data();
					$obj_bd->bd_consultar("select * from v64t where (ced_pro='".$ced_pro."')");
					if($obj_bd->numregistros>0){
						$obj_for = new registro_secretaria();
						$texto.=$obj_for->secretaria_matriculas_matricular_guardar('academico');
					}else{
						$pag='academico';
						print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
					}
				}
				break;
			case 'academico_matriculas_matricular_eliminar_documento':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_bd = new data();
					$obj_bd->bd_consultar("select * from v64t where (ced_pro='".$ced_pro."')");
					if($obj_bd->numregistros>0){
						$obj_for = new registro_secretaria();
						$texto.=$obj_for->secretaria_matriculas_matricular_eliminar_documento('academico');
					}else{
						$pag='academico';
						print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
					}
				}
				break;
			case 'academico_matriculas_listado':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_bd = new data();
					$obj_bd->bd_consultar("select * from v64t where (ced_pro='".$ced_pro."')");
					if($obj_bd->numregistros>0){
						$obj_for = new registro_academico();
						$texto.=$obj_for->academico_matriculas_listado();
					}else{
						$pag='academico';
						print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
					}
				}
				break;									
			case 'academico_matriculas_listado_eliminar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_bd = new data();
					$obj_bd->bd_consultar("select * from v64t where (ced_pro='".$ced_pro."')");
					if($obj_bd->numregistros>0){
						$obj_for = new registro_academico();
						$texto.=$obj_for->academico_matriculas_listado_eliminar();
					}else{
						$pag='academico';
						print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
					}
				}
				break;	
			case 'academico_matriculas_documentos_enviados':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_bd = new data();
					$obj_bd->bd_consultar("select * from v64t where (ced_pro='".$ced_pro."')");
					if($obj_bd->numregistros>0){
						$obj_for = new registro_secretaria();
						$texto.=$obj_for->secretaria_matriculas_documentos_enviados();
					}else{
						$pag='academico';
						print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
					}
				}
				break;
			case 'academico_matriculas_documentos_enviados_ver':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_bd = new data();
					$obj_bd->bd_consultar("select * from v64t where (ced_pro='".$ced_pro."')");
					if($obj_bd->numregistros>0){
						$obj_for = new registro_academico();
						$texto.=$obj_for->academico_matriculas_documentos_enviados_ver();
					}else{
						$pag='academico';
						print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
					}
				}
				break;
			case 'academico_informes':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_informes();
				}
				break;				
			case 'ver_anotador_asignatura':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->ver_anotador_asignatura();
				}
				break;
			case 'ver_planeador_anotador':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->ver_planeador_anotador();
				}
				break;
			case 'ver_cumplimiento_maestro':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->ver_cumplimiento_maestro();
				}
				break;
			case 'ver_cumplimiento_area':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->ver_cumplimiento_area();
				}
				break;
			case 'ver_cumplimiento_colegio':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->ver_cumplimiento_colegio();
				}
				break;		
			case 'ver_ausencias':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->ver_ausencias();
				}
				break;
			case 'academico_seminarios':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_seminarios();
				}
				break;				
			case 'academico_seminarios_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_seminarios_guardar();
				}
				break;
			case 'academico_seminarios_ver':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_seminarios_ver();
				}
				break;
			case 'desarrollo_remisiones_estudiantes':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_remisiones_estudiantes();
				}
				break;
			case 'desarrollo_remisiones_estudiantes_crear':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_remisiones_estudiantes_crear();
				}
				break;
			case 'desarrollo_remisiones_estudiantes_crear_citar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_remisiones_estudiantes_crear_citar();
				}
				break;																																									
			case 'desarrollo_remisiones_estudiantes_crear_citar_formulario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_remisiones_estudiantes_crear_citar_formulario();
				}
				break;
			case 'desarrollo_remisiones_estudiantes_editar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_remisiones_estudiantes_editar();
				}
				break;
			case 'desarrollo_remisiones_estudiantes_editar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_remisiones_estudiantes_editar_guardar();
				}
				break;
			case 'desarrollo_remisiones_estudiantes_eliminar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_remisiones_estudiantes_eliminar();
				}
				break;
			case 'desarrollo_remisiones_estudiantes_registrar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_remisiones_estudiantes_registrar();
				}
				break;
			case 'desarrollo_remisiones_estudiantes_confirmar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_remisiones_estudiantes_confirmar();
				}
				break;
			case 'desarrollo_remisiones_estudiantes_registrar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_remisiones_estudiantes_registrar_guardar();
				}
				break;
			case 'desarrollo_inclusion':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_inclusion();
				}
				break;	
			case 'desarrollo_inclusion_crear':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_inclusion_crear();
				}
				break;
			case 'desarrollo_inclusion_crear_citar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_inclusion_crear_citar();
				}
				break;
			case 'desarrollo_inclusion_crear_citar_formulario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_inclusion_crear_citar_formulario();
				}
				break;
			case 'desarrollo_inclusion_editar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_inclusion_editar_guardar();
				}
				break;
			case 'desarrollo_inclusion_editar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_inclusion_editar();
				}
				break;
			case 'desarrollo_inclusion_eliminar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_inclusion_eliminar();
				}
				break;
			case 'desarrollo_inclusion_registrar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_inclusion_registrar();
				}
				break;
			case 'desarrollo_inclusion_registrar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_inclusion_registrar_guardar();
				}
				break;

			case 'desarrollo_inclusion_papelera':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_inclusion_papelera();
				}
				break;
			case 'desarrollo_inclusion_papelera_restaurar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_inclusion_papelera_restaurar();
				}
				break;			
			case 'desarrollo_informes_estudiantes':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_informes_estudiantes();
				}
				break;
			case 'desarrollo_informes_estudiantes_remisiones':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_informes_estudiantes_remisiones();
				}
				break;
			case 'desarrollo_informes_estudiantes_atencion_fecha':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_informes_estudiantes_atencion_fecha();
				}
				break;
			case 'desarrollo_informes_estudiantes_atenciones':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_informes_estudiantes_atenciones();
				}
				break;
			case 'desarrollo_informes_estudiantes_compromisos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_informes_estudiantes_compromisos();
				}
				break;
			case 'desarrollo_informes_estudiantes_estadisticos_grupos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_informes_estudiantes_estadisticos_grupos();
				}
				break;					
			case 'desarrollo_informes_estudiantes_estadisticos_solicitantes':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_informes_estudiantes_estadisticos_solicitantes();
				}
				break;	
			case 'desarrollo_informes_estudiantes_estadisticos_clasificacion':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_informes_estudiantes_estadisticos_clasificacion();
				}
				break;	
			case 'desarrollo_informes_estudiantes_estadisticos_remision':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_informes_estudiantes_estadisticos_remision();
				}
				break;	
			case 'desarrollo_informes_estudiantes_estadisticos_estudiantes':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_informes_estudiantes_estadisticos_estudiantes();
				}
				break;
			case 'desarrollo_informes_estudiantes_inclusion_registro':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_informes_estudiantes_inclusion_registro();
				}
				break;
			case 'desarrollo_informes_estudiantes_inclusion_registro_asignaturas':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_informes_estudiantes_inclusion_registro_asignaturas();
				}
				break;
			case 'desarrollo_remisiones_empleados':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_remisiones_empleados();
				}
				break;
			case 'desarrollo_remisiones_empleados_crear':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_remisiones_empleados_crear();
				}
				break;																																									
			case 'desarrollo_remisiones_empleados_crear_formulario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_remisiones_empleados_crear_formulario();
				}
				break;
			case 'desarrollo_remisiones_empleados_editar_formulario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_remisiones_empleados_editar_formulario();
				}
				break;
			case 'desarrollo_remisiones_empleados_editar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_remisiones_empleados_editar_guardar();
				}
				break;
			case 'desarrollo_remisiones_empleados_eliminar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_remisiones_empleados_eliminar();
				}
				break;		
			case 'desarrollo_informes_empleados':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_desarrollo();
					$texto.=$obj_for->desarrollo_informes_empleados();
				}
				break;	
			case 'familia_seminarios':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					$texto.=$obj_for->familia_seminarios();
				}
				break;				
			case 'familia_seminarios_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					$texto.=$obj_for->familia_seminarios_guardar();
				}
				break;				
			case 'familia_seminarios_eliminar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					$texto.=$obj_for->familia_seminarios_eliminar();
				}
				break;
			case 'familia_citas_confirmar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					$texto.=$obj_for->familia_citas_confirmar();
				}
				break;
			case 'administrador_colores':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administrador();
					$texto.=$obj_for->administrador_colores();
				}
				break;					
			case 'administrador_colores_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administrador();
					$texto.=$obj_for->administrador_colores_guardar();
				}
				break;
			case 'administrador_parametros':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administrador();
					$texto.=$obj_for->administrador_parametros();
				}
				break;
			case 'administrador_parametros1':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administrador();
					$texto.=$obj_for->administrador_parametros1();
				}
				break;
			case 'administrador_parametros2':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administrador();
					$texto.=$obj_for->administrador_parametros2();
				}
				break;				
			case 'administrador_parametros3':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administrador();
					$texto.=$obj_for->administrador_parametros3();
				}
				break;
			case 'administrador_parametros4':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administrador();
					$texto.=$obj_for->administrador_parametros4();
				}
				break;
			case 'administrador_parametros5':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administrador();
					$texto.=$obj_for->administrador_parametros5();
				}
				break;
			case 'administrador_parametros_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administrador();
					$texto.=$obj_for->administrador_parametros_guardar();
				}
				break;
			case 'administrador_parametros_guardar1':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administrador();
					$texto.=$obj_for->administrador_parametros_guardar1();
				}
				break;
			case 'administrador_parametros_guardar2':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administrador();
					$texto.=$obj_for->administrador_parametros_guardar2();
				}
				break;
			case 'administrador_parametros_guardar3':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administrador();
					$texto.=$obj_for->administrador_parametros_guardar3();
				}
				break;
			case 'administrador_parametros_guardar4':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administrador();
					$texto.=$obj_for->administrador_parametros_guardar4();
				}
				break;
			case 'administrador_parametros_guardar5':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administrador();
					$texto.=$obj_for->administrador_parametros_guardar5();
				}
				break;
			case 'coordinacion_maestros':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_maestros('coordinacion');
				}
				break;												
			case 'coordinacion_maestros_formulario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_maestros_formulario('coordinacion');
				}
				break;		
			case 'coordinacion_maestros_formulario_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_maestros_formulario_guardar('coordinacion');
				}
				break;
			case 'coordinacion_maestros_editar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_maestros_editar('coordinacion');
				}
				break;
			case 'coordinacion_maestros_autorizar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_maestros_autorizar('coordinacion');
				}
				break;
			case 'coordinacion_maestros_autorizar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_maestros_autorizar_guardar('coordinacion');
				}
				break;
			case 'coordinacion_maestros_eliminar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_maestros_eliminar('coordinacion');
				}
				break;								
			case 'coordinacion_maestros_contrato':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_maestros_contrato('coordinacion');
				}
				break;	
			case 'coordinacion_maestros_contrato_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_maestros_contrato_guardar('coordinacion');
				}
				break;
			case 'coordinacion_maestros_asignar_matriculas':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_maestros_asignar_matriculas('coordinacion');
				}
				break;	
			case 'coordinacion_maestros_asignar_matriculas_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_maestros_asignar_matriculas_guardar('coordinacion');
				}
				break;	
			case 'coordinacion_maestros_asignar_matriculas_desvincular':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_maestros_asignar_matriculas_desvincular('coordinacion');
				}
				break;	
			case 'coordinacion_maestros_papelera':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_maestros_papelera('coordinacion');
				}
				break;
			case 'coordinacion_maestros_papelera_consultar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_maestros_papelera_consultar('coordinacion');
				}
				break;
			case 'coordinacion_maestros_papelera_restaurar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_maestros_papelera_restaurar('coordinacion');
				}
				break;
			case 'coordinacion_maestros_observaciones':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_maestros_observaciones('coordinacion');
				}
				break;
			case 'coordinacion_maestros_observaciones_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_maestros_observaciones_guardar('coordinacion');
				}
				break;
			case 'coordinacion_personal':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_personal('coordinacion');
				}
				break;												
			case 'coordinacion_personal_formulario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_personal_formulario('coordinacion');
				}
				break;		
			case 'coordinacion_personal_formulario_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_personal_formulario_guardar('coordinacion');
				}
				break;
			case 'coordinacion_personal_editar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_personal_editar('coordinacion');
				}
				break;
			case 'coordinacion_personal_contrato':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_personal_contrato('coordinacion');
				}
				break;	
			case 'coordinacion_personal_contrato_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_personal_contrato_guardar('coordinacion');
				}
				break;
			case 'coordinacion_personal_observaciones':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_personal_observaciones('coordinacion');
				}
				break;
			case 'coordinacion_personal_observaciones_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_personal_observaciones_guardar('coordinacion');
				}
				break;		
			case 'coordinacion_personal_eliminar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_personal_eliminar('coordinacion');
				}
				break;
			case 'coordinacion_personal_asignar_matriculas':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_personal_asignar_matriculas('coordinacion');
				}
				break;
			case 'coordinacion_personal_asignar_matriculas_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_personal_asignar_matriculas_guardar('coordinacion');
				}
				break;
			case 'coordinacion_personal_asignar_matriculas_desvincular':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_personal_asignar_matriculas_desvincular('coordinacion');
				}
				break;									
			case 'coordinacion_personal_papelera':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_personal_papelera('coordinacion');
				}
				break;
			case 'coordinacion_personal_papelera_consultar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_personal_papelera_consultar('coordinacion');
				}
				break;
			case 'coordinacion_personal_papelera_restaurar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_personal_papelera_restaurar('coordinacion');
				}
				break;
			case 'coordinacion_personal_email':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_personal_email('coordinacion');
				}
				break;
			case 'coordinacion_personal_email_todos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_personal_email_todos('coordinacion');
				}
				break;
			case 'coordinacion_crear_ano':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_crear_ano();
				}
				break;
			case 'coordinacion_crear_ano_generar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_crear_ano_generar();
				}
				break;				
			case 'coordinacion_grupos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_grupos();
				}
				break;												
			case 'coordinacion_grupos_formulario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_grupos_formulario();
				}
				break;		
			case 'coordinacion_grupos_formulario_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_grupos_formulario_guardar();
				}
				break;
			case 'coordinacion_grupos_editar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_grupos_editar();
				}
				break;
			case 'coordinacion_grupos_eliminar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_grupos_eliminar();
				}
				break;
			case 'coordinacion_areas':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_areas();
				}
				break;												
			case 'coordinacion_areas_formulario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_areas_formulario();
				}
				break;		
			case 'coordinacion_areas_formulario_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_areas_formulario_guardar();
				}
				break;
			case 'coordinacion_areas_editar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_areas_editar();
				}
				break;
			case 'coordinacion_areas_eliminar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_areas_eliminar();
				}
				break;
			case 'coordinacion_grupos_focales':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_grupos_focales();
				}
				break;												
			case 'coordinacion_grupos_focales_formulario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_grupos_focales_formulario();
				}
				break;		
			case 'coordinacion_grupos_focales_formulario_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_grupos_focales_formulario_guardar();
				}
				break;
			case 'coordinacion_grupos_focales_editar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_grupos_focales_editar();
				}
				break;
			case 'coordinacion_grupos_focales_estudiantes':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_grupos_focales_estudiantes();
				}
				break;
			case 'coordinacion_grupos_focales_estudiantes_trasladar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_grupos_focales_estudiantes_trasladar();
				}
				break;
			case 'coordinacion_grupos_focales_planeador':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_grupos_focales_planeador();
				}
				break;
			case 'coordinacion_grupos_focales_planeador_digitar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_grupos_focales_planeador_digitar();
				}
				break;
			case 'coordinacion_grupos_focales_planeador_digitar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_grupos_focales_planeador_digitar_guardar();
				}
				break;
			case 'coordinacion_grupos_focales_planeador_notas':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_grupos_focales_planeador_notas();
				}
				break;
			case 'coordinacion_grupos_focales_planeador_notas_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_grupos_focales_planeador_notas_guardar();
				}
				break;
			case 'coordinacion_grupos_focales_valoraciones':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_grupos_focales_valoraciones();
				}
				break;
			case 'coordinacion_grupos_focales_valoraciones_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_grupos_focales_valoraciones_guardar();
				}
				break;
			case 'coordinacion_grupos_focales_valoraciones_borrar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_grupos_focales_valoraciones_borrar();
				}
				break;
			case 'coordinacion_grupos_focales_valoraciones_guardar_cambio_nota':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_grupos_focales_valoraciones_guardar_cambio_nota();
				}
				break;
			case 'coordinacion_grupos_focales_valoraciones_trasladar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_grupos_focales_valoraciones_trasladar();
				}
				break;	
			case 'coordinacion_grupos_focales_eliminar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_grupos_focales_eliminar();
				}
				break;
			case 'coordinacion_asignaturas':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_asignaturas();
				}
				break;												
			case 'coordinacion_asignaturas_formulario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_asignaturas_formulario();
				}
				break;		
			case 'coordinacion_asignaturas_formulario_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_asignaturas_formulario_guardar();
				}
				break;
			case 'coordinacion_asignaturas_editar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_asignaturas_editar();
				}
				break;
			case 'coordinacion_asignaturas_eliminar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_asignaturas_eliminar();
				}
				break;
			case 'coordinacion_asignaturas_papelera':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_asignaturas_papelera();
				}
				break;
			case 'coordinacion_asignaturas_papelera_consultar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_asignaturas_papelera_consultar();
				}
				break;
			case 'coordinacion_asignaturas_papelera_restaurar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_asignaturas_papelera_restaurar();
				}
				break;
			case 'coordinacion_asignaturas_intensidad':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_asignaturas_intensidad();
				}
				break;																			
			case 'coordinacion_asignaturas_intensidad_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_asignaturas_intensidad_guardar();
				}
				break;
			case 'coordinacion_prefijos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_prefijos();
				}
				break;
			case 'coordinacion_prefijos_formulario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_prefijos_formulario();
				}
				break;		
			case 'coordinacion_prefijos_formulario_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_prefijos_formulario_guardar();
				}
				break;
			case 'coordinacion_prefijos_editar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_prefijos_editar();
				}
				break;
			case 'coordinacion_prefijos_eliminar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_prefijos_eliminar();
				}
				break;
			case 'coordinacion_proyectos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_proyectos();
				}
				break;												
			case 'coordinacion_proyectos_formulario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_proyectos_formulario();
				}
				break;		
			case 'coordinacion_proyectos_formulario_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_proyectos_formulario_guardar();
				}
				break;
			case 'coordinacion_proyectos_editar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_proyectos_editar();
				}
				break;
			case 'coordinacion_proyectos_eliminar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_proyectos_eliminar();
				}
				break;
			case 'coordinacion_boletines':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_boletines('coordinacion');
				}
				break;
			case 'coordinacion_boletines_estudiante':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_boletines_estudiante('coordinacion');
				}
				break;
			case 'coordinacion_boletines_estudiante_generar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_boletines_estudiante_generar('coordinacion');
				}
				break;
			case 'coordinacion_boletines_grupo':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_boletines_grupo('coordinacion');
				}
				break;
			case 'coordinacion_boletines_estudiante_valoraciones':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_boletines_estudiante_valoraciones('coordinacion');
				}
				break;
			case 'coordinacion_cierre':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_cierre();
				}
				break;
			case 'coordinacion_cierre_periodo':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_cierre_periodo();
				}
				break;
			case 'coordinacion_abrir_periodo':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_abrir_periodo();
				}
				break;
			case 'coordinacion_cierre_reversar_asignaturas':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_cierre_reversar_asignaturas();
				}
				break;
			case 'coordinacion_cierre_reversar_areas':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_cierre_reversar_areas();
				}
				break;
			case 'coordinacion_seminarios':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_seminarios();
				}
				break;
			case 'coordinacion_seminarios_consultar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_seminarios_consultar();
				}
				break;
			case 'coordinacion_seminarios_consultar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_seminarios_consultar_guardar();
				}
				break;								
			case 'coordinacion_seminarios_informe':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_seminarios_informe();
				}
				break;
			case 'coordinacion_seminarios_distribuir':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_seminarios_distribuir();
				}
				break;
			case 'coordinacion_informes':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_informes();
				}
				break;
			case 'coordinacion_informes_cambio':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_informes_cambio();
				}
				break;
			case 'coordinacion_informes_estudiantes_recuperaciones':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_informes_estudiantes_recuperaciones();
				}
				break;
			case 'coordinacion_informes_caracterizacion_familias':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_informes_caracterizacion_familias();
				}
				break;
			case 'coordinacion_informes_resumen_asignaturas':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_informes_resumen_asignaturas();
				}
				break;
			case 'coordinacion_informes_resumen_areas':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_informes_resumen_areas();
				}
				break;				
			case 'coordinacion_informes_resumen_asignaturas_general':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_informes_resumen_asignaturas_general();
				}
				break;
			case 'coordinacion_informes_resumen_areas_general':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_informes_resumen_areas_general();
				}
				break;
			case 'coordinacion_informes_indicadores_asignatura':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_informes_indicadores_asignatura();
				}
				break;
			case 'coordinacion_informes_indicadores_grupo':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_informes_indicadores_grupo();
				}
				break;	
			case 'coordinacion_informes_indicadores_general':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_informes_indicadores_general();
				}
				break;
			case 'coordinacion_informes_indicadores_cerrados':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_informes_indicadores_cerrados();
				}
				break;								
			case 'coordinacion_informes_proyectos':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_informes_proyectos();
				}
				break;
			case 'coordinacion_informes_resumen_valoraciones':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_informes_resumen_valoraciones();
				}
				break;
			case 'coordinacion_informes_resumen_valoraciones_grupos':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_informes_resumen_valoraciones_grupos();
				}
				break;
			case 'coordinacion_informes_valoraciones_faltantes':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_informes_valoraciones_faltantes();
				}
				break;
			case 'coordinacion_mosaicos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_mosaicos('coordinacion');
				}
				break;
			case 'coordinacion_mosaicos_rotar_fotos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_mosaicos_rotar_fotos('coordinacion');
				}
				break;
			case 'coordinacion_mosaicos_maestros':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_mosaicos_maestros('coordinacion');
				}
				break;
			case 'coordinacion_mosaicos_rotar_fotos_maestros':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_mosaicos_rotar_fotos_maestros('coordinacion');
				}
				break;
			case 'coordinacion_mosaicos_personal':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_mosaicos_personal('coordinacion');
				}
				break;
			case 'coordinacion_mosaicos_rotar_fotos_personal':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_mosaicos_rotar_fotos_personal('coordinacion');
				}
				break;
			case 'administrador_sgc':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$texto.=$this->administrador_sgc();
				}
				break;
			case 'administrador_sgc_codigos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administrador();
					$texto.=$obj_for->administrador_sgc_codigos();
				}
				break;												
	
			case 'administrador_sgc_codigos_formulario_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administrador();
					$texto.=$obj_for->administrador_sgc_codigos_formulario_guardar();
				}
				break;
			case 'administrador_sgc_codigos_editar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administrador();
					$texto.=$obj_for->administrador_sgc_codigos_editar();
				}
				break;
			case 'administrador_sgc_procesos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administrador();
					$texto.=$obj_for->administrador_sgc_procesos();
				}
				break;		
			case 'registro_familia_formulario':
				$obj_for = new registro_familia();
				$texto.=$obj_for->registro_familia_formulario();
				
				break;
			case 'registro_familia_formulario_guardar':
				$obj_for = new registro_familia();
				$texto.=$obj_for->registro_familia_formulario_guardar();
				
				break;
			
			case "familia_academico":
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					$texto.=$obj_for->familia_academico();
				}
				break;
			case "familia_academico_condensado":
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					$texto.=$obj_for->familia_academico_condensado();
				}
				break;
			case "familia_convivencia":
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					$texto.=$obj_for->familia_convivencia();
				}
				break;
			case 'familia_horario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_horario('familia');
				}
				break;	
			case 'familia_calendario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_academico();
					$texto.=$obj_for->academico_calendario('familia');
				}
				break;	
			case "familia_cartera":
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					if($_SESSION['ws_pay']==""){
						$texto.=$obj_for->familia_cartera_anterior();
					}else{
						$texto.=$obj_for->familia_cartera_PSE();
					}
				}
				break;
			case "familia_cartera_PSE_pagos":
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					$texto.=$obj_for->familia_cartera_PSE_pagos();
				}
				break;	
			case "familia_cartera_PSE_paz_sal":
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					$texto.=$obj_for->familia_cartera_PSE_paz_sal();
				}
				break;	
			case "familia_cartera_pendiente":
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					$texto.=$obj_for->familia_cartera_pendiente();
				}
				break;
			case "familia_cartera_pagos":
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					$texto.=$obj_for->familia_cartera_pagos();
				}
				break;
			case "familia_respuesta_pse":
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					$texto.=$obj_for->familia_respuesta_pse();
				}
				break;
			case "familia_respuesta_pse_aceptada":
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					$texto.=$obj_for->familia_respuesta_pse_aceptada();
				}
				break;
			case "familia_respuesta_pse_cancelada":
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					$texto.=$obj_for->familia_respuesta_pse_cancelada();
				}
				break;
			case "familia_respuesta_pse_pendiente":
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					$texto.=$obj_for->familia_respuesta_pse_pendiente();
				}
				break;			
			case "familia_boletines":
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					$texto.=$obj_for->familia_boletines();
				}
				break;								
			case 'familia_boletines_generar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					$texto.=$obj_for->familia_boletines_generar();
				}
				break;
			case "familia_matriculas":
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					$texto.=$obj_for->familia_matriculas();
				}
				break;
			case "familia_matriculas_iniciar":
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					$texto.=$obj_for->familia_matriculas_iniciar();
				}
				break;	
			case "familia_matriculas_iniciar_paquete":
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					$texto.=$obj_for->familia_matriculas_iniciar_paquete();
				}
				break;
			case "familia_matriculas_iniciar_documentos":
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					$texto.=$obj_for->familia_matriculas_iniciar_documentos();
				}
				break;
			case "familia_matriculas_iniciar_documentos_guardar":
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					//$texto.="Hola";
					$texto.=$obj_for->familia_matriculas_iniciar_documentos_guardar();
				}
				break;
			case "familia_separar_cupo":
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					//$texto.="Hola";
					$texto.=$obj_for->familia_separar_cupo();
				}
				break;
			
			case 'familia_datos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_familia();
					$texto.=$obj_for->familia_datos('');
				}
				break;
			case 'familia_estudiantes_formulario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario('familia');
				}
				break;
			case 'familia_estudiantes_formulario1':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario1('familia');
				}
				break;
			case 'familia_estudiantes_formulario_guardar1':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario_guardar1('familia');
				}
				break;
			case 'familia_estudiantes_formulario2':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario2('familia');
				}
				break;
			case 'familia_estudiantes_formulario_guardar2':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario_guardar2('familia');
				}
				break;
			case 'familia_estudiantes_formulario3':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario3('familia');
				}
				break;
			case 'familia_estudiantes_formulario_guardar3':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario_guardar3('familia');
				}
				break;
			case 'familia_estudiantes_formulario4':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario4('familia');
				}
				break;
			case 'familia_estudiantes_formulario_guardar4':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario_guardar4('familia');
				}
				break;
			case 'familia_estudiantes_formulario5':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario5('familia');
				}
				break;
			case 'familia_estudiantes_formulario_guardar5':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario_guardar5('familia');
				}
				break;
			case 'familia_estudiantes_formulario6':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario6('familia');
				}
				break;
			case 'familia_estudiantes_formulario_guardar6':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario_guardar6('familia');
				}
				break;
			case 'familia_estudiantes_formulario7':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario7('familia');
				}
				break;
			case 'familia_estudiantes_formulario_guardar7':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario_guardar7('familia');
				}
				break;
			case 'familia_estudiantes_formulario8':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario8('familia');
				}
				break;
			case 'familia_estudiantes_formulario_guardar8':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario_guardar8('familia');
				}
				break;	
			case 'familia_estudiantes_formulario9':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario9('familia');
				}
				break;
			case 'familia_estudiantes_formulario_guardar9':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario_guardar9('familia');
				}
				break;
			case 'secretaria_estudiantes':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes('secretaria');
				}
				break;
			case 'secretaria_estudiantes_formulario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario('secretaria');
				}
				break;
			case 'secretaria_estudiantes_formulario1':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario1('secretaria');
				}
				break;
			case 'secretaria_estudiantes_formulario_guardar1':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario_guardar1('secretaria');
				}
				break;
			case 'secretaria_estudiantes_formulario2':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario2('secretaria');
				}
				break;
			case 'secretaria_estudiantes_formulario_guardar2':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario_guardar2('secretaria');
				}
				break;
			case 'secretaria_estudiantes_formulario3':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario3('secretaria');
				}
				break;
			case 'secretaria_estudiantes_formulario_guardar3':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario_guardar3('secretaria');
				}
				break;
			case 'secretaria_estudiantes_formulario4':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario4('secretaria');
				}
				break;
			case 'secretaria_estudiantes_formulario_guardar4':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario_guardar4('secretaria');
				}
				break;
			case 'secretaria_estudiantes_formulario5':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario5('secretaria');
				}
				break;
			case 'secretaria_estudiantes_formulario_guardar5':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario_guardar5('secretaria');
				}
				break;
			case 'secretaria_estudiantes_formulario6':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario6('secretaria');
				}
				break;
			case 'secretaria_estudiantes_formulario_guardar6':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario_guardar6('secretaria');
				}
				break;
			case 'secretaria_estudiantes_formulario7':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario7('secretaria');
				}
				break;
			case 'secretaria_estudiantes_formulario_guardar7':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario_guardar7('secretaria');
				}
				break;
			case 'secretaria_estudiantes_formulario8':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario8('secretaria');
				}
				break;
			case 'secretaria_estudiantes_formulario_guardar8':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario_guardar8('secretaria');
				}
				break;			
			case 'secretaria_estudiantes_formulario9':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario9('secretaria');
				}
				break;
			case 'secretaria_estudiantes_formulario_guardar9':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario_guardar9('secretaria');
				}
				break;
			case 'secretaria_estudiantes_formulario10':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario10('secretaria');
				}
				break;
			case 'secretaria_estudiantes_formulario_guardar10':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_formulario_guardar10('secretaria');
				}
				break;	
			case 'secretaria_estudiantes_eliminar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_eliminar('secretaria');
				}
				break;
			case 'secretaria_estudiantes_certificado':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_certificado('secretaria');
				}
				break;
			case 'secretaria_estudiantes_certificado_matricula':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_certificado_matricula('secretaria');
				}
				break;					
			case 'secretaria_estudiantes_email':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_email('secretaria');
				}
				break;
			case 'secretaria_estudiantes_email_todos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_email_todos('secretaria');
				}
				break;
			case 'secretaria_estudiantes_email_prueba':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_email_prueba('secretaria');
				}
				break;					
			case 'secretaria_estudiantes_ingreso':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_ingreso('secretaria');
				}
				break;
			case 'secretaria_estudiantes_papelera':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_papelera('secretaria');
				}
				break;
			case 'secretaria_estudiantes_papelera_consultar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_papelera_consultar('secretaria');
				}
				break;
			case 'secretaria_estudiantes_papelera_restaurar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_papelera_restaurar('secretaria');
				}
				break;
								
			case 'secretaria_boletines':				
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_boletines('secretaria');
				}
				break;
			case 'secretaria_boletines_estudiante':				
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_boletines_estudiante('secretaria');
				}
				break;
			case 'secretaria_boletines_estudiante_generar':				
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_boletines_estudiante_generar('secretaria');
				}
				break;
			case 'secretaria_boletines_grupo':				
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_boletines_grupo('secretaria');
				}
				break;
			case 'secretaria_boletines_estudiante_valoraciones':				
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_coordinacion();
					$texto.=$obj_for->coordinacion_boletines_estudiante_valoraciones('secretaria');
				}
				break;
			case 'secretaria_estudiantes_matriculas_paquete':				
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_matriculas_paquete('secretaria');
				}
				break;
			case 'secretaria_estudiantes_paz_sal':				
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_paz_sal();
				}
				break;
			case 'secretaria_estudiantes_mat_pen':				
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_mat_pen();
				}
				break;
			case 'secretaria_estudiantes_val_anu':				
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_val_anu();
				}
				break;
			case 'secretaria_estudiantes_pag_mat':				
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_pag_mat();
				}
				break;
			case 'secretaria_estudiantes_pag_pen':				
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_pag_pen();
				}
				break;
			case 'secretaria_estudiantes_carpeta':				
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_carpeta();
				}
				break;
			case 'secretaria_matriculas':				
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas('secretaria');
				}
				break;	
			case 'secretaria_matriculas_impresiones':				
				/*if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{*/
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_impresiones();
				/*}*/
				break;		
			case 'secretaria_matriculas_impresiones_codigo':				
				/*if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{*/
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_impresiones_codigo();
				/*}*/
				break;
			case 'secretaria_matriculas_impresiones_codigo_contrato':				
				/*if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{*/
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_impresiones_codigo_contrato();
				/*}*/
				break;
			case 'secretaria_matriculas_impresiones_codigo_pagare':				
				/*if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{*/
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_impresiones_codigo_pagare();
				/*}*/
				break;			
			case 'secretaria_matriculas_impresiones_codigo_hoja':				
				/*if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{*/
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_impresiones_codigo_hoja();
				/*}*/
				break;		
			case 'secretaria_matriculas_impresiones_codigo_historia':				
				/*if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{*/
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_impresiones_codigo_historia();
				/*}*/
				break;			
			case 'secretaria_matriculas_impresiones_codigo_datos':				
				/*if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{*/
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_impresiones_codigo_datos();
				/*}*/
				break;
			case 'secretaria_matriculas_impresiones_codigo_recibo':				
				/*if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{*/
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_impresiones_codigo_recibo();
				/*}*/
				break;
			case 'secretaria_matriculas_impresiones_codigo_imagenes':				
				/*if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{*/
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_impresiones_codigo_imagenes();
				/*}*/
				break;
			case 'secretaria_matriculas_impresiones_codigo_datacredito':				
				/*if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{*/
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_impresiones_codigo_datacredito();
				/*}*/
				break;
			case 'secretaria_matriculas_listado':				
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_listado('secretaria');
				}
				break;	
			case 'secretaria_matriculas_listado_grupo':				
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_listado_grupo();
				}
				break;
			case 'secretaria_matriculas_listado_grupo_eliminar':				
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_listado_grupo_eliminar();
				}
				break;
			case 'secretaria_matriculas_listado_grupo_documentos':				
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_listado_grupo_documentos();
				}
				break;
			case 'secretaria_matriculas_listado_grupo_solicitar':				
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_listado_grupo_solicitar();
				}
				break;
			case 'secretaria_matriculas_listado_grupo_solicitar_enviar':				
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_listado_grupo_solicitar_enviar();
				}
				break;
			case 'secretaria_matriculas_matricular':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_matricular('secretaria');
				}
				break;
			case 'secretaria_matriculas_matricular_documentos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_matricular_documentos('secretaria');
				}
				break;
			case 'secretaria_matriculas_matricular_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_matricular_guardar('secretaria');
				}
				break;
			case 'secretaria_matriculas_matricular_eliminar_documento':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_matricular_eliminar_documento('secretaria');
				}
				break;
			case 'secretaria_matriculas_verificar_folios':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_verificar_folios();
				}
				break;
			case 'secretaria_informes':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_informes();
				}
				break;						
			case 'secretaria_informes_maestros_protocolizacion':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_informes_maestros_protocolizacion();
				}
				break;	
			case 'secretaria_informes_maestros_carga':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_informes_maestros_carga();
				}
				break;
			case 'secretaria_informes_estudiantes_lista_eps':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_informes_estudiantes_lista_eps();
				}
				break;	
			case 'secretaria_informes_estudiantes_directorio':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_informes_estudiantes_directorio();
				}
				break;
			case 'secretaria_informes_estudiantes_nuevos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_informes_estudiantes_nuevos();
				}
				break;
			case 'secretaria_informes_estudiantes_libro':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_informes_estudiantes_libro();
				}
				break;
			case 'secretaria_informes_estudiantes_familias':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_informes_estudiantes_familias();
				}
				break;
			case 'secretaria_informes_estudiantes_dane':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_informes_estudiantes_dane();
				}
				break;
			case 'secretaria_informes_estudiantes_7':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_informes_estudiantes_7();
				}
				break;				
			case 'secretaria_informes_estudiantes_cancelados':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_informes_estudiantes_cancelados();
				}
				break;		
			case 'secretaria_informes_estudiantes_edad':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_informes_estudiantes_edad();
				}
				break;		
			case 'secretaria_informes_maestros_dane':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_informes_maestros_dane();
				}
				break;
			case 'secretaria_informes_maestros_cumpleanos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_informes_maestros_cumpleanos();
				}
				break;
			case 'secretaria_informes_maestros_evi':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_informes_maestros_evi();
				}
				break;
			case 'secretaria_informes_personal_cumpleanos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_informes_personal_cumpleanos();
				}
				break;
			case 'secretaria_informes_estudiantes_libro_matriculas':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_informes_estudiantes_libro_matriculas();
				}
				break;
			case 'secretaria_informes_estudiantes_libro_matriculas_grupo':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_informes_estudiantes_libro_matriculas_grupo();
				}
				break;
			case 'secretaria_informes_estudiantes_libro_egresados':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_informes_estudiantes_libro_egresados();
				}
				break;
			case 'secretaria_informes_estudiantes_libro_diplomas_9':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_informes_estudiantes_libro_diplomas_9();
				}
				break;
			case 'secretaria_informes_estudiantes_libro_diplomas_11':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_informes_estudiantes_libro_diplomas_11();
				}
				break;			
			case 'secretaria_informes_maestros_directorio':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_informes_maestros_directorio();
				}
				break;
			case 'secretaria_informes_empleados_directorio':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_informes_empleados_directorio();
				}
				break;
			case 'secretaria_informes_maestros_secciones':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_informes_maestros_secciones();
				}
				break;						
			case 'secretaria_estudiantes_retirar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_retirar('secretaria');
				}
				break;	
			case 'secretaria_estudiantes_retirar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_estudiantes_retirar_guardar('secretaria');
				}
				break;
			case 'secretaria_egresados':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_egresados('secretaria');
				}
				break;
			case 'secretaria_egresados_formulario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_egresados_formulario('secretaria');
				}
				break;
			case 'secretaria_egresados_editar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_egresados_editar('secretaria');
				}
				break;
			case 'secretaria_egresados_formulario_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_egresados_formulario_guardar('secretaria');
				}
				break;
			case 'secretaria_matriculas_documentos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_documentos();
				}
				break;												
			case 'secretaria_matriculas_documentos_formulario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_documentos_formulario();
				}
				break;		
			case 'secretaria_matriculas_documentos_formulario_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_documentos_formulario_guardar();
				}
				break;
			case 'secretaria_matriculas_documentos_editar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_documentos_editar();
				}
				break;
			case 'secretaria_matriculas_documentos_eliminar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_documentos_eliminar();
				}
				break;
			case 'secretaria_matriculas_documentos_asignar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_documentos_asignar();
				}
				break;
			case 'secretaria_matriculas_documentos_asignar_ingresar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_documentos_asignar_ingresar();
				}
				break;
			case 'secretaria_matriculas_documentos_asignar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_documentos_asignar_guardar();
				}
				break;
			case 'secretaria_matriculas_documentos_listados':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_documentos_listados();
				}
				break;
			case 'secretaria_matriculas_documentos_listados_nuevos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_documentos_listados_nuevos();
				}
				break;
			case 'secretaria_matriculas_pagos_sin_matricular':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_pagos_sin_matricular();
				}
				break;
			case 'secretaria_matriculas_documentos_enviados':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_documentos_enviados();
				}
				break;
			case 'secretaria_matriculas_documentos_enviados_grupo':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_documentos_enviados_grupo();
				}
				break;
			case 'secretaria_matriculas_documentos_enviados_grupo_admision':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_documentos_enviados_grupo_admision();
				}
				break;
			case 'secretaria_matriculas_documentos_enviados_grupo_admision_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_documentos_enviados_grupo_admision_guardar();
				}
				break;	
			case 'secretaria_matriculas_documentos_enviados_grupo_matricula':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_documentos_enviados_grupo_matricula();
				}
				break;
			case 'secretaria_matriculas_documentos_enviados_grupo_matricula_cambiar_documento':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_documentos_enviados_grupo_matricula_cambiar_documento();
				}
				break;	
			case 'secretaria_matriculas_documentos_enviados_grupo_matricula_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_documentos_enviados_grupo_matricula_guardar();
				}
				break;
			case 'secretaria_matriculas_documentos_enviados_grupo_matricula_eliminar_documento':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_documentos_enviados_grupo_matricula_eliminar_documento();
				}
				break;
			case 'secretaria_matriculas_documentos_enviados_descargar':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_documentos_enviados_descargar();
				}
				break;
			case 'secretaria_matriculas_listado_inscritos':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_listado_inscritos('secretaria');
				}
				break;	
			case 'secretaria_matriculas_listado_inscritos_grupo':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_listado_inscritos_grupo('secretaria');
				}
				break;
			case 'secretaria_matriculas_listado_inscritos_grupo_admision':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_listado_inscritos_grupo_admision();
				}
				break;
			case 'secretaria_matriculas_listado_inscritos_grupo_admision_guardar':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_listado_inscritos_grupo_admision_guardar();
				}
				break;
			case 'secretaria_matriculas_listado_inscritos_grupo_cancelar':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_listado_inscritos_grupo_cancelar();
				}
				break;
			case 'secretaria_matriculas_listado_inscritos_grupo_documentos':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_listado_inscritos_grupo_documentos();
				}
				break;
			case 'secretaria_matriculas_listado_inscritos_grupo_documentos_guardar':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_listado_inscritos_grupo_documentos_guardar();
				}
				break;
			case 'secretaria_matriculas_listado_inscritos_grupo_email':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_listado_inscritos_grupo_email();
				}
				break;
			case 'secretaria_matriculas_listado_inscritos_grupo_email_confirmar':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_listado_inscritos_grupo_email_confirmar();
				}
				break;
			case 'secretaria_matriculas_listado_inscritos_grupo_citar':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_listado_inscritos_grupo_citar();
				}
				break;
			case 'secretaria_matriculas_listado_inscritos_grupo_citar_guardar':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_listado_inscritos_grupo_citar_guardar();
				}
				break;
			case 'secretaria_matriculas_listado_cupo':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_listado_cupo('secretaria');
				}
				break;	
			case 'secretaria_matriculas_listado_cupo_grupo':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_listado_cupo_grupo('secretaria');
				}
				break;
			case 'secretaria_matriculas_listado_cupo_grupo_autorizar':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_listado_cupo_grupo_autorizar('secretaria');
				}
				break;
			case 'secretaria_matriculas_listado_personal':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_listado_personal('secretaria');
				}
				break;	
			case 'secretaria_matriculas_listado_personal_grupo':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_listado_personal_grupo('secretaria');
				}
				break;
			case 'secretaria_matriculas_listado_personal_grupo_estudiantes':
				if($nom==""){
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}else{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas_listado_personal_grupo_estudiantes('secretaria');
				}
				break;			
			case 'porteria_citas':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_porteria();
					$texto.=$obj_for->porteria_citas();
				}
				break;
			case 'porteria_citas_grupo':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_porteria();
					$texto.=$obj_for->porteria_citas_grupo();
				}
				break;
			case 'porteria_citas_grupo_buscar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_porteria();
					$texto.=$obj_for->porteria_citas_grupo_buscar();
				}
				break;				
			case 'porteria_citas_reportar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_porteria();
					$texto.=$obj_for->porteria_citas_reportar();
				}
				break;	
			case 'porteria_citas_estudiante':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_porteria();
					$texto.=$obj_for->porteria_citas_estudiante();
				}
				break;
			case 'porteria_citas_estudiante_buscar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_porteria();
					$texto.=$obj_for->porteria_citas_estudiante_buscar();
				}
				break;
			case 'porteria_citas_listado':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_porteria();
					$texto.=$obj_for->porteria_citas_listado();
				}
				break;
			
			case 'videos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$texto.=$this->videos();
				}
				break;
			case 'videos_reproducir':
				/*if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{*/
					$texto.=$this->videos_reproducir();
				/*}*/
				break;

			case 'administracion_solicitudes':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes();
				}
				break;
			case 'administracion_solicitudes_mantenimiento':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_mantenimiento();
				}
				break;	
			case 'administracion_solicitudes_mantenimiento_crear':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_mantenimiento_crear();
				}
				break;
			case 'administracion_solicitudes_mantenimiento_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_mantenimiento_guardar();
				}
				break;
			case 'administracion_solicitudes_mantenimiento_editar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_mantenimiento_editar();
				}
				break;
			case 'administracion_solicitudes_mantenimiento_eliminar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_mantenimiento_eliminar();
				}
				break;
			case 'administracion_solicitudes_mantenimiento_calificar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_mantenimiento_calificar();
				}
				break;
			case 'administracion_solicitudes_mantenimiento_calificar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_mantenimiento_calificar_guardar();
				}
				break;
			case 'administracion_solicitudes_mantenimiento_aprobar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_mantenimiento_aprobar();
				}
				break;
			case 'administracion_solicitudes_mantenimiento_aprobar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_mantenimiento_aprobar_guardar();
				}
				break;
			case 'administracion_solicitudes_mantenimiento_revisar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_mantenimiento_revisar();
				}
				break;
			case 'administracion_solicitudes_mantenimiento_revisar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_mantenimiento_revisar_guardar();
				}
				break;
			case 'administracion_solicitudes_mantenimiento_realizar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_mantenimiento_realizar();
				}
				break;
			case 'administracion_solicitudes_mantenimiento_realizar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_mantenimiento_realizar_guardar();
				}
				break;
			case 'administracion_solicitudes_mantenimiento_consultar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_mantenimiento_consultar();
				}
				break;
			case 'administracion_solicitudes_mantenimiento_consultar_reimprimir':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_mantenimiento_consultar_reimprimir();
				}
				break;
			case 'administracion_solicitudes_mantenimiento_consultar_reimprimir_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_mantenimiento_consultar_reimprimir_guardar();
				}
				break;
			case 'administracion_solicitudes_mantenimiento_consultar_email':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_mantenimiento_consultar_email();
				}
				break;
			case 'administracion_solicitudes_mantenimiento_listados':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_mantenimiento_listados();
				}
				break;
			case 'administracion_solicitudes_mantenimiento_listados_buscar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_mantenimiento_listados_buscar();
				}
				break;
			case 'administracion_solicitudes_mantenimiento_listados_estadistico':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_mantenimiento_listados_estadistico();
				}
				break;
			case 'administracion_solicitudes_insumos':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_insumos();
				}
				break;	
			case 'administracion_solicitudes_insumos_crear':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_insumos_crear();
				}
				break;
			case 'administracion_solicitudes_insumos_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_insumos_guardar();
				}
				break;
			case 'administracion_solicitudes_insumos_editar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_insumos_editar();
				}
				break;
			case 'administracion_solicitudes_insumos_eliminar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_insumos_eliminar();
				}
				break;
			case 'administracion_solicitudes_insumos_calificar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_insumos_calificar();
				}
				break;
			case 'administracion_solicitudes_insumos_calificar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_insumos_calificar_guardar();
				}
				break;
			case 'administracion_solicitudes_insumos_aprobar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_insumos_aprobar();
				}
				break;

			case 'administracion_solicitudes_insumos_aprobar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_insumos_aprobar_guardar();
				}
				break;
			case 'administracion_solicitudes_insumos_revisar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_insumos_revisar();
				}
				break;
			case 'administracion_solicitudes_insumos_revisar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_insumos_revisar_guardar();
				}
				break;
			case 'administracion_solicitudes_insumos_realizar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_insumos_realizar();
				}
				break;
			case 'administracion_solicitudes_insumos_realizar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_insumos_realizar_guardar();
				}
				break;
			case 'administracion_solicitudes_insumos_consultar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_insumos_consultar();
				}
				break;
			case 'administracion_solicitudes_insumos_consultar_reimprimir':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_insumos_consultar_reimprimir();
				}
				break;
			case 'administracion_solicitudes_insumos_consultar_reimprimir_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_insumos_consultar_reimprimir_guardar();
				}
				break;
			case 'administracion_solicitudes_insumos_consultar_email':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_insumos_consultar_email();
				}
				break;

			case 'administracion_solicitudes_insumos_listados':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_insumos_listados();
				}
				break;
			case 'administracion_solicitudes_insumos_listados_buscar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_insumos_listados_buscar();
				}
				break;
			case 'administracion_solicitudes_insumos_listados_estadistico':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_insumos_listados_estadistico();
				}
				break;
			case 'administracion_solicitudes_reservas':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_reservas();
				}
				break;
			case 'administracion_solicitudes_reservas_items_crear':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_reservas_items_crear();
				}
				break;
			case 'administracion_solicitudes_reservas_items_crear_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_reservas_items_crear_guardar();
				}
				break;
			case 'administracion_solicitudes_reservas_items_editar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_reservas_items_editar();
				}
				break;
			case 'administracion_solicitudes_reservas_items_eliminar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_reservas_items_eliminar();
				}
				break;
			case 'administracion_solicitudes_reservas_items_disponibilidad_editar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_reservas_items_disponibilidad_editar();
				}
				break;
			case 'administracion_solicitudes_reservas_items_disponibilidad_editar_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_reservas_items_disponibilidad_editar_guardar();
				}
				break;
			case 'administracion_solicitudes_reservas_listados':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_reservas_listados();
				}
				break;
			case 'administracion_solicitudes_reservas_listados_buscar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_reservas_listados_buscar();
				}
				break;
			case 'administracion_solicitudes_reservas_listados_estadistico':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_administracion();
					$texto.=$obj_for->administracion_solicitudes_reservas_listados_estadistico();
				}
				break;
			case 'rectoria_matriculas':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_secretaria();
					$texto.=$obj_for->secretaria_matriculas('rectoria');
				}
				break;
			case 'inscripciones_estudiantes_formulario':
				$obj_for = new registro_secretaria();
				$texto.=$obj_for->secretaria_estudiantes_formulario('inscripciones');
				break;
			case 'inscripciones_estudiantes_formulario1':
				$obj_for = new registro_secretaria();
				$texto.=$obj_for->secretaria_estudiantes_formulario1('inscripciones');
				break;
			case 'inscripciones_estudiantes_formulario_guardar1':
				$obj_for = new registro_secretaria();
				$texto.=$obj_for->secretaria_estudiantes_formulario_guardar1('inscripciones');
				break;
			case 'inscripciones_estudiantes_formulario2':
				$obj_for = new registro_secretaria();
				$texto.=$obj_for->secretaria_estudiantes_formulario2('inscripciones');
				break;
			case 'inscripciones_estudiantes_formulario_guardar2':
				$obj_for = new registro_secretaria();
				$texto.=$obj_for->secretaria_estudiantes_formulario_guardar2('inscripciones');
				break;
			case 'inscripciones_estudiantes_formulario3':
				$obj_for = new registro_secretaria();
				$texto.=$obj_for->secretaria_estudiantes_formulario3('inscripciones');
				break;
			case 'inscripciones_estudiantes_formulario_guardar3':
				$obj_for = new registro_secretaria();
				$texto.=$obj_for->secretaria_estudiantes_formulario_guardar3('inscripciones');
				break;
			case 'inscripciones_estudiantes_formulario4':
				$obj_for = new registro_secretaria();
				$texto.=$obj_for->secretaria_estudiantes_formulario4('inscripciones');
				break;
			case 'inscripciones_estudiantes_formulario_guardar4':
				$obj_for = new registro_secretaria();
				$texto.=$obj_for->secretaria_estudiantes_formulario_guardar4('inscripciones');
				break;
			case 'inscripciones_estudiantes_formulario5':
				$obj_for = new registro_secretaria();
				$texto.=$obj_for->secretaria_estudiantes_formulario5('inscripciones');
				break;
			case 'inscripciones_estudiantes_formulario_guardar5':
				$obj_for = new registro_secretaria();
				$texto.=$obj_for->secretaria_estudiantes_formulario_guardar5('inscripciones');
				break;
			case 'inscripciones_estudiantes_formulario6':
				$obj_for = new registro_secretaria();
				$texto.=$obj_for->secretaria_estudiantes_formulario6('inscripciones');
				break;
			case 'inscripciones_estudiantes_formulario_guardar6':
				$obj_for = new registro_secretaria();
				$texto.=$obj_for->secretaria_estudiantes_formulario_guardar6('inscripciones');
				break;
			case 'inscripciones_estudiantes_formulario7':
				$obj_for = new registro_secretaria();
				$texto.=$obj_for->secretaria_estudiantes_formulario7('inscripciones');
				break;
			case 'inscripciones_estudiantes_formulario_guardar7':
				$obj_for = new registro_secretaria();
				$texto.=$obj_for->secretaria_estudiantes_formulario_guardar7('inscripciones');
				break;
			case 'inscripciones_pse':
				$obj_for = new registro_inscripciones();
				$texto.=$obj_for->inscripciones_pse();
				break;
			case 'inscripciones_documentos':
				$obj_for = new registro_inscripciones();
				$texto.=$obj_for->inscripciones_documentos();
				break;
			case 'inscripciones_documentos_guardar':
				$obj_for = new registro_inscripciones();
				$texto.=$obj_for->inscripciones_documentos_guardar();
				break;
			case 'servicio_social':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$texto.=$this->servicio_social();
				}
				break;
			case 'servicio_categorias':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_servicio();
					$texto.=$obj_for->servicio_categorias();
				}
				break;
			case 'servicio_categorias_formulario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_servicio();
					$texto.=$obj_for->servicio_categorias_formulario();
				}
				break;
			case 'servicio_categorias_formulario_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_servicio();
					$texto.=$obj_for->servicio_categorias_formulario_guardar();
				}
				break;
			case 'servicio_categorias_eliminar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_servicio();
					$texto.=$obj_for->servicio_categorias_eliminar();
				}
				break;
			case 'servicio_actividades':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_servicio();
					$texto.=$obj_for->servicio_actividades();
				}
				break;
			case 'servicio_actividades_formulario':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_servicio();
					$texto.=$obj_for->servicio_actividades_formulario();
				}
				break;
			case 'servicio_actividades_formulario_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_servicio();
					$texto.=$obj_for->servicio_actividades_formulario_guardar();
				}
				break;
			case 'servicio_actividades_orientadores':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_servicio();
					$texto.=$obj_for->servicio_actividades_orientadores();
				}
				break;
			case 'servicio_actividades_orientadores_guardar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_servicio();
					$texto.=$obj_for->servicio_actividades_orientadores_guardar();
				}
				break;
			case 'servicio_actividades_estudiantes':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_servicio();
					$texto.=$obj_for->servicio_actividades_estudiantes();
				}
				break;
			case 'servicio_registro':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_servicio();
					$texto.=$obj_for->servicio_registro();
				}
				break;
			case 'servicio_registro_horas':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_servicio();
					$texto.=$obj_for->servicio_registro_horas();
				}
				break;
			case 'servicio_actividades_eliminar':
				if($nom=="")
				{
					$pag='index';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
				else
				{
					$obj_for = new registro_servicio();
					$texto.=$obj_for->servicio_actividades_eliminar();
				}
				break;
		}
		$texto.="	</section>";
		$texto.="	</section>";
		return $texto;	
	}
	
	function index()
	{
		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());

		@session_start();
		$nom_usu=$_SESSION['nom_usu'];
		$tip=$_SESSION['tip'];
		$categoria=$_SESSION['categoria'];
		$tip=$_SESSION['tip'];
		$pub_res_com=$_SESSION['pub_res_com'];
		

		$texto=$_SESSION['categoria']."<article id='galeria-inicio'>
					<div class='flexslider'>
						<ul class='slides'>";
		$texto1="			<li>
								<img src='img/slides_".$_SESSION['ie']."/slide-0.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slide-0.jpg")."'/>
							</li>
							<li>
								<img src='img/slides_".$_SESSION['ie']."/slide-1.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slide-1.jpg")."'/>
							</li>
							<li>
								<img src='img/slides_".$_SESSION['ie']."/slide-2.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slide-2.jpg")."'/>
							</li>";				
		if($categoria=="familia"){
			if($pub_res_com=="1"){
				$texto1="
						<li>
							<img src='img/slides/resultado_1.png'/>
						</li>";
			}else{
				$obj_fun = new functions();
				if($_SESSION['ano_lec']!=$_SESSION['ano_mat']){
					$fec_ini_mat_ant=$_SESSION['fec_ini_mat_ant'];
					if($fec>=$fec_ini_mat_ant){
						$texto1="<li>
									<img src='img/slides/matricula5.png'/>
								 </li>";
					}else{
						if(($this->est_ant)&&($_SESSION['sep_cup']=="1")){
							$fec_ini_sep_cup=$_SESSION['fec_ini_sep_cup'];
							$fec_fin_sep_cup=$_SESSION['fec_fin_sep_cup'];
							if(($fec>=$fec_ini_sep_cup)&&($fec<=$fec_fin_sep_cup)){
								$texto1="
								<li>
									<img src='img/slides/separar_cupo.png'/>
								 </li>";
							}
						}
					}			 
				}else{
					if(($this->est_ant)&&($_SESSION['sep_cup']=="1")){
						$fec_ini_sep_cup=$_SESSION['fec_ini_sep_cup'];
						$fec_fin_sep_cup=$_SESSION['fec_fin_sep_cup'];
						if(($fec>=$fec_ini_sep_cup)&&($fec<=$fec_fin_sep_cup)){
							$texto1="<li>
								<img src='img/slides/separar_cupo.png'/>
							 </li>";
						}
					}else{
						/*$texto1="<li>
									<a href='https://www.youtube.com/watch?v=AAiVE0f1H0Y'>
										<img src='img/slides/aviso_pse.png?".filemtime("img/slides/aviso_pse.png")."'/>
									</a>
								 </li>";*/
					}
				}
			}
		}else{
			if($categoria=="estudiante"){
				$texto1="		<li>
									<img src='img/slides/slide-est.jpg?".filemtime("img/slides/slide-est.jpg")."'/>
								</li>
								<li>
									<img src='img/slides_".$_SESSION['ie']."/slide-0.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slide-0.jpg")."'/>
								</li>
								<li>
									<img src='img/slides_".$_SESSION['ie']."/slide-1.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slide-1.jpg")."'/>
								</li>
								<li>
									<img src='img/slides_".$_SESSION['ie']."/slide-2.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slide-2.jpg")."'/>
								</li>";
			}
		}
		
		$texto2="		</ul>
					</div>
				</article>";
		return $texto.$texto1.$texto2;	
	}
	
	function mantenimiento(){ 
		$texto="<article id='galeria-inicio'>
					<div class='flexslider'>
						<ul class='slides'>
							<li>
								<img src='img/mantenimiento.png?v=".rand()."'/>
							</li>
						</ul>
					</div>
				</article>";
		return $texto;	
	}

	function academico()
	{

		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
		@session_start();
		$nom_usu=$_SESSION['nom_usu'];
		$categoria=$_SESSION['categoria'];
		$tip=$_SESSION['tip'];
		$pub_res_com=$_SESSION['pub_res_com'];

		$texto="<article id='galeria-inicio'>
					<div class='flexslider'>
						<ul class='slides'>";
		$texto1="		
				<li>
					<img src='img/slides_".$_SESSION['ie']."/slidea-0.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slidea-0.jpg")."'/>
				</li>
				<li>
					<img src='img/slides_".$_SESSION['ie']."/slidea-1.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slidea-1.jpg")."'/>
				</li>
				<li>
					<img src='img/slides_".$_SESSION['ie']."/slidea-2.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slidea-2.jpg")."'/>
				</li>";
		if($categoria=="familia"){
			$obj_fun = new functions();
			$codenc=$_REQUEST["c"];
			$cod=$obj_fun->decrypt($codenc);

			$obj_bd = new data();
			$obj_bd->bd_base($obj_bd->bdatos_pacad.$_SESSION['ano_mat']);
			$obj_bd->bd_consultar("Select cod_est, mat, can, sep_cup, aut_sep_cup from m10t where (cod_est='$cod')");
			if ($obj_bd->numregistros > 0)
			{
				$registro=$obj_bd->bd_extraer();
				if($_SESSION['ano_mat']==$obj_bd->ano_act){
					if(($registro['mat']=='') and ($registro['can']=='')){
						$texto1="
							<li>
								<img src='img/slides/matricula6.png'/>
							</li>";
					}else{
						if(($registro['mat']=='1') and ($registro['can']=='')){
							if($pub_res_com=="1"){
								$texto1="
										<li>
											<img src='img/slides/resultado_2.png'/>
										</li>";
							}else{
								if($_SESSION['sep_cup']=="1"){
									if($registro['sep_cup']==''){
										$fec_ini_sep_cup=$_SESSION['fec_ini_sep_cup'];
										$fec_fin_sep_cup=$_SESSION['fec_fin_sep_cup'];
										if(($fec>=$fec_ini_sep_cup)&&($fec<=$fec_fin_sep_cup)){
											$separar=true;
											if($_SESSION['paz_sal_sep_cup']=="1"){
												$ano=$_SESSION['ano_lec'];
												$per=$this->buscar_periodo();
												
												$mes=$_SESSION['mes_paz_sal_sep_cup'];
												$mes_fin=$_SESSION['mes_paz_sal_sep_cup'];
												$obj_bd1 = new data();
												$obj_bd1->bd_base($obj_bd1->bdatos_car);

												$sql="Select * from m10t ";
												$obj_bd1->bd_consultar($sql);
												if ($obj_bd1->numregistros>0){
													$registro1=$obj_bd1->bd_extraer();
													$fec_lim = date("Y-m-d",strtotime($ano."-".$mes."-".$registro1['cp0']));
												}
												if($fec<=$fec_lim){
													$mes_fin=$mes - 1;
												}
												
												$sql="Select * from v01t where (cp0='P') and (cp1='$cod') and (cp4='$ano') and (cp5='$mes_fin') and (cp10!='0')";
												$obj_bd1->bd_consultar($sql);
												if ($obj_bd1->numregistros>0){
													if($registro['aut_sep_cup']=='1'){
														$separar=true;
													}else{
														$separar=false;
													}
												}else{
													$separar=true;
												}
											}
											if($separar==true){
												$_SESSION['separar_cupo']="1";
												if($_SESSION['act_dat_sep_cup']==""){
													$pag=$obj_fun->encrypt("familia_separar_cupo");
													$texto1="
													<li>
														<a href='page.php?p=$pag&c=".$_REQUEST["c"]."&n=".$_REQUEST["n"]."&g=".$_REQUEST["g"]."'><img src='img/slides/reservar.png'/></a>
													</li>";
												}else{
													$pag=$obj_fun->encrypt("familia_datos");
													$texto1="
													<li>
														<a href='page.php?p=$pag&c=".$_REQUEST["c"]."&n=".$_REQUEST["n"]."&g=".$_REQUEST["g"]."&ano_mat=".$_SESSION['ano_lec']."'><img src='img/slides/reservar_act.png'/></a>
													</li>";
												}
											}else{
												$texto1="
												<li>
													<img src='img/slides/reservar_paz.png'/>
												</li>";
											}
										}
									}else{
										$texto1="
											<li>
												<img src='img/slides/reservado.png'/>
											</li>".$texto1;
									}
								}
							}
						}
					}
				}else{
					if(($registro['mat']=='1') and ($registro['can']=='')){
						if($pub_res_com=="1"){
							$texto1="
									<li>
										<img src='img/slides/resultado_2.png'/>
									</li>";
						}else{
							if($_SESSION['fec_ini_mat_ant']<=$fec){
								/*$texto1="
									<li>
										<img src='img/slides/matricula6.png'/>
									</li>";*/
							}else{
								if($_SESSION['sep_cup']=="1"){
									if($registro['sep_cup']==''){
										$fec_ini_sep_cup=$_SESSION['fec_ini_sep_cup'];
										$fec_fin_sep_cup=$_SESSION['fec_fin_sep_cup'];
										if(($fec>=$fec_ini_sep_cup)&&($fec<=$fec_fin_sep_cup)){
											$separar=true;
											if($_SESSION['paz_sal_sep_cup']=="1"){
												$ano=$_SESSION['ano_lec'];
												$per=$this->buscar_periodo();
												
												$mes=date('m', time());
												$mes_fin=$mes;
												$obj_bd1 = new data();
												$obj_bd1->bd_base($obj_bd1->bdatos_car);

												$sql="Select * from m10t ";
												$obj_bd1->bd_consultar($sql);
												if ($obj_bd1->numregistros>0){
													$registro1=$obj_bd1->bd_extraer();
													$fec_lim = date("Y-m-d",strtotime($ano."-".$mes."-".$registro1['cp0']));
												}
												if($fec<=$fec_lim){
													$mes_fin=$mes - 1;
												}
												
												$sql="Select * from v01t where (cp0='P') and (cp1='$cod') and (cp4='$ano') and (cp5='$mes_fin') and (cp10!='0')";
												$obj_bd1->bd_consultar($sql);
												if ($obj_bd1->numregistros>0){
													if($registro['aut_sep_cup']=='1'){
														$separar=true;
													}else{
														$separar=false;
													}
												}else{
													$separar=true;
												}
											}
											if($separar==true){
												$_SESSION['separar_cupo']="1";
												if($_SESSION['act_dat_sep_cup']==""){
													$pag=$obj_fun->encrypt("familia_separar_cupo");
													$texto1="
													<li>
														<a href='page.php?p=$pag&c=".$_REQUEST["c"]."&n=".$_REQUEST["n"]."&g=".$_REQUEST["g"]."'><img src='img/slides/reservar.png'/></a>
													</li>";
												}else{
													$pag=$obj_fun->encrypt("familia_datos");
													$texto1="
													<li>
														<a href='page.php?p=$pag&c=".$_REQUEST["c"]."&n=".$_REQUEST["n"]."&g=".$_REQUEST["g"]."&ano_mat=".$_SESSION['ano_lec']."'><img src='img/slides/reservar_act.png'/></a>
													</li>";
												}
											}else{
												$texto1="
												<li>
													<img src='img/slides/reservar_paz.png'/>
												</li>";
											}
										}
									}else{
										$texto1="
											<li>
												<img src='img/slides/reservado.png'/>
											</li>".$texto1;
									}
								}
							}
						}
					}else{
						$obj_bd->bd_base($this->bdatos_pacad.($_SESSION['ano_mat']));
						$obj_bd->bd_consultar("Select cod_est, mat, can from m10t where (cod_est='$cod')");
						if ($obj_bd->numregistros > 0){
							$registro=$obj_bd->bd_extraer();
							if($_SESSION['fec_ini_mat']<=$fec){
								$texto1="
								<li>
									<img src='img/slides/matricula6.png'/>
								</li>";
							}
						}
					}
				}
			}else{
				$obj_bd->bd_base($this->bdatos_pacad.($_SESSION['ano_mat']));
				$obj_bd->bd_consultar("Select cod_est, mat, can from m10t where (cod_est='$cod')");
				if ($obj_bd->numregistros > 0){
					$registro=$obj_bd->bd_extraer();
					if($_SESSION['fec_ini_mat']<=$fec){
						if(($registro['mat']=='') and ($registro['can']=='')){
							$texto1="
							<li>
								<img src='img/slides/matricula6.png'/>
							</li>";
						}
					}
				}
			}
			
		}
		$texto2="		</ul>
					</div>
				</article>";
		return $texto.$texto1.$texto2;	
	}
	
	function convivencia()
	{
		@session_start();
		$nom_usu=$_SESSION['nom_usu'];
		$tip=$_SESSION['tip'];
		$pub_res_com=$_SESSION['pub_res_com'];
		$texto="<article id='galeria-inicio'>
					<div class='flexslider'>
						<ul class='slides'>";
		if($tip=="3"){
			$obj_fun = new functions();
			if($pub_res_com=="1"){
				$texto.="<li>
							<img src='img/slides/resultado_1.png'/>
						 </li>";
			}else{
				$texto.="
						<li>
							<img src='img/slides_".$_SESSION['ie']."/slidec-0.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slidec-0.jpg")."'/>
						</li>
						<li>
							<img src='img/slides_".$_SESSION['ie']."/slidec-1.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slidec-1.jpg")."'/>
						</li>
						<li>
							<img src='img/slides_".$_SESSION['ie']."/slidec-2.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slidec-2.jpg")."'/>
						</li>";
			}
					
		}else{
			$texto.="		<li>
								<img src='img/slides_".$_SESSION['ie']."/slidec-0.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slidec-0.jpg")."'/>
							</li>
							<li>
								<img src='img/slides_".$_SESSION['ie']."/slidec-1.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slidec-1.jpg")."'/>
							</li>
							<li>
								<img src='img/slides_".$_SESSION['ie']."/slidec-2.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slidec-2.jpg")."'/>
							</li>";
		}
		$texto.="		</ul>
					</div>
				</article>";
		return $texto;	
	}

	function desarrollo_estudiantes()
	{
		$texto="<article id='galeria-inicio'>
					<div class='flexslider'>
						<ul class='slides'>
							<li>
								<img src='img/slides_".$_SESSION['ie']."/slidedes-0.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slidedes-0.jpg")."'/>
							</li>
							<li>
								<img src='img/slides_".$_SESSION['ie']."/slidedes-1.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slidedes-1.jpg")."'/>
							</li>
							<li>
								<img src='img/slides_".$_SESSION['ie']."/slidedes-2.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slidedes-2.jpg")."'/>
							</li>
						</ul>
					</div>
				</article>";
		return $texto;	
	}

	function desarrollo_empleados()
	{
		$texto="<article id='galeria-inicio'>
					<div class='flexslider'>
						<ul class='slides'>
							<li>
								<img src='img/slides_".$_SESSION['ie']."/slidedem-0.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slidedem-0.jpg")."'/>
							</li>
							<li>
								<img src='img/slides_".$_SESSION['ie']."/slidedem-1.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slidedem-1.jpg")."'/>
							</li>
							<li>
								<img src='img/slides_".$_SESSION['ie']."/slidedem-2.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slidedem-2.jpg")."'/>
							</li>
						</ul>
					</div>
				</article>";
		return $texto;	
	}

	function coordinacion()
	{
		$texto="<article id='galeria-inicio'>
					<div class='flexslider'>
						<ul class='slides'>
							<li>
								<img src='img/slides_".$_SESSION['ie']."/slideca-0.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slideca-0.jpg")."'/>
							</li>
							<li>
								<img src='img/slides_".$_SESSION['ie']."/slideca-1.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slideca-1.jpg")."'/>
							</li>
							<li>
								<img src='img/slides_".$_SESSION['ie']."/slideca-2.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slideca-2.jpg")."'/>
							</li>
							
							
						</ul>
					</div>
				</article>";
		return $texto;	
	}

	function servicio_social()
	{
		$texto="<article id='galeria-inicio'>
					<div class='flexslider'>
						<ul class='slides'>
							<li>
								<img src='img/slides_".$_SESSION['ie']."/slidea-0.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slidea-0.jpg")."'/>
							</li>
							<li>
								<img src='img/slides_".$_SESSION['ie']."/slidea-1.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slidea-1.jpg")."'/>
							</li>
							<li>
								<img src='img/slides_".$_SESSION['ie']."/slidea-2.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slidea-2.jpg")."'/>
							</li>
							
							
						</ul>
					</div>
				</article>";
		return $texto;	
	}

	function administrador_sgc()
	{
		$texto="<article id='galeria-inicio'>
					<div class='flexslider'>
						<ul class='slides'>
							<li>
								<img src='img/slides_".$_SESSION['ie']."/slidedes-0.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slidedes-0.jpg")."'/>
							</li>
							<li>
								<img src='img/slides_".$_SESSION['ie']."/slidedes-1.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slidedes-1.jpg")."'/>
							</li>
							<li>
								<img src='img/slides_".$_SESSION['ie']."/slidedes-2.jpg?".filemtime("img/slides_".$_SESSION['ie']."/slidedes-2.jpg")."'/>
							</li>
						</ul>
					</div>
				</article>";
		return $texto;	
	}
	
	function videos()
	{
		$texto="<article id='galeria-inicio'>
					<div class='flexslider'>
						<ul class='slides'>
							<li>
								<img src='img/slides/slidev-0.jpg'/>
							</li>
						</ul>
					</div>
				</article>";
		return $texto;	
	}
	
	function videos_reproducir(){
		$rut_vid='videos/'.$_REQUEST['nv'];
		$texto="<video id='reproductor_video' src='$rut_vid' width='800' controls autoplay='true' preload></video>";
		return $texto;
	}

	function footer_pag()
	{
		
		$texto="<footer>
					Desarrollado por <a rel='author' href='https://www.angesoft.com.co' target='_blank'>PorEduCar</a> Todos los derechos reservados ©
				</footer>";
		return $texto;
	}
}
?>
