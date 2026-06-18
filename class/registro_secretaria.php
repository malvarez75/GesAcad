<?php

class registro_secretaria extends sources
{
	
	function secretaria_estudiantes($portal){
		@session_start();
		$ced_pro=$_SESSION['ced_pro'];
		$ano=$_SESSION['ano_lec'];
		$nom=$_SESSION['nom_usu'];
		$ano_mat=$_SESSION['ano_mat'];
		$ano_ins=$_SESSION['ano_ins'];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$ano_act=date('Y', time());

		$buscar=$_REQUEST['b'];
		$cam_buscar=$_REQUEST['cb'];
		$o_c=$_REQUEST['co'];
		$signo=$_REQUEST['s'];

		$matricular=false;

		$obj_bd = new data();
		$obj_bd->bd_consultar("select * from v64t where (ced_pro='".$ced_pro."')");
		if($obj_bd->numregistros>0){
			$matricular = true;
		}

		$obj_fun= new functions();
		$pag_act=$obj_fun->encrypt($portal."_estudiantes");
		$pag_cre=$obj_fun->encrypt($portal."_estudiantes_formulario");
		$pag_mod=$obj_fun->encrypt($portal."_estudiantes_formulario");
		$pag_ret=$obj_fun->encrypt($portal."_estudiantes_retirar");
		$pag_eli=$obj_fun->encrypt($portal."_estudiantes_eliminar");
		if(($_SESSION['categoria']=="empleados") and (($_SESSION['tip']=='0')||($_SESSION['tip']=='17'))){
			$pag_cer=$obj_fun->encrypt($portal."_estudiantes_certificado");
			$pag_cer_mat=$obj_fun->encrypt($portal."_estudiantes_certificado_matricula");
		}else{
			$pag_cer="";
			$pag_cer_mat="";
		}
		$pag_ing=$obj_fun->encrypt($portal."_estudiantes_ingreso");
		$pag_mat=$obj_fun->encrypt($portal."_estudiantes_matriculas_paquete");
		$pag_ema_pru=$obj_fun->encrypt($portal."_estudiantes_email_prueba");
		
		if($cam_buscar==""){
			$cam_buscar=$cam_enc[0];
			$tabla	="select m10t.cod_est, ape_est, nom_est, gru, m10t.id, can, mat from m10t ";
		}else{
			$m_cam_buscar=explode(".",$cam_buscar);
			switch ($m_cam_buscar[0]){
				case "m10t":
					$tabla	="select m10t.cod_est, ape_est, nom_est, gru, m10t.id, can, mat from m10t ";
					break;
				case "m11t":
					$tabla	="select m10t.cod_est, ape_est, nom_est, gru, m10t.id, can, mat from (m10t INNER JOIN m11t ON m10t.cod_est=m11t.cod_est)";
					break;
				case "m12t":
					$tabla	="select m10t.cod_est, ape_est, nom_est, gru, m10t.id, can, mat from (m10t INNER JOIN m12t ON m10t.cod_est=m12t.cod_est)";
					break;
				case "m13t":
					$tabla	="select m10t.cod_est, ape_est, nom_est, gru, m10t.id, can, mat from (m10t INNER JOIN m13t ON m10t.cod_est=m13t.cod_est)";
					break;
				case "m15t":
					$tabla	="select m10t.cod_est, ape_est, nom_est, gru, m10t.id, can, mat from (m10t INNER JOIN m15t ON m10t.cod_est=m15t.cod_est)";
					break;
			}
		}
		if($buscar==""){$buscar=".";}
		if($signo==""){$signo=1;}
		if($o_c==""){$o_c=$co[1];}
		$nue_signo=$signo*-1;
		
		if(($_SESSION['cargo']=="Secretaría Académica")||($_SESSION['tip']=='17')||($_SESSION['tip']=='1')||($_SESSION['org_adm']=='1')||($_SESSION['cargo']=="Auxiliar Matriculas")||($matricular)){
			$tabla.="";
		}else{
			$tabla.=" Where (can='') and (mat='1')";
		}
		$pag1=$obj_fun->encrypt("secretaria_estudiantes_paz_sal");
		$pag2=$obj_fun->encrypt("secretaria_estudiantes_mat_pen");
		$pag3=$obj_fun->encrypt("secretaria_estudiantes_val_anu");
		$pag4=$obj_fun->encrypt("secretaria_estudiantes_pag_mat");
		$pag5=$obj_fun->encrypt("secretaria_estudiantes_pag_pen");
		$pag_car=$obj_fun->encrypt("secretaria_estudiantes_carpeta");
		if(($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0')){
			$co     =array('cod_est','ape_est','nom_est','gru'); //criterio de ordenacion
			$ti     =array('Código','Apellidos','Nombres','Grupo','Ver/Modificar','Certificado de Notas','Certificado de Matrícula','Paz y Salvo Todo Concepto','Certificado Pago Matrícula y Valor Pensión','Certificación Tributaria','Pagó Matrícula','Pagó Pensiones','Carpeta Virtual','Enviar Cita de Prueba','Reingreso','Imprimir Paquete Matrícula','Retirar','Eliminar');//titulos de columnas
			$an     =array(10,25,25,7,2,2,2,2,2,2,2,2,2,2,2,2,2,2); //ancho de columnas
			$td     =array('T','T','T','T','','','','','','','','','','','','','',''); //tipo de datos		
			$bot    =array('','','','','modificar.png','impresion.png','autoriza.png','ingresar.png','informe1.png','informe2.png','informe3.png','informe4.png','carpeta.png','email_pru.png','volver.png','prog.png','retirar.png','eliminar.png'); //botones
			$lnk_bot=array('','','','',$pag_mod,$pag_cer,$pag_cer_mat,$pag1,$pag2,$pag3,$pag4,$pag5,$pag_car,$pag_ema_pru,$pag_ing,$pag_mat,$pag_ret,$pag_eli); //link botones
			$modal=array('','','','','','contenedor_len_cer','contenedor_len_cer2','','','','','','','','contenedor_ano_ing','','',''); // formulario Modal
		}else{
			if($_SESSION['cargo']=="Coordinación de Admisiones"){
				$co     =array('cod_est','ape_est','nom_est','gru'); //criterio de ordenacion
				$ti     =array('Código','Apellidos','Nombres','Grupo','Ver/Modificar','Reingreso','Eliminar');//titulos de columnas
				$an     =array(10,33,33,7,2,2); //ancho de columnas
				$td     =array('T','T','T','T','',''); //tipo de datos
				$bot    =array('','','','','modificar.png','volver.png','eliminar.png'); //botones
				$lnk_bot=array('','','','',$pag_mod,$pag_ing,$pag_eli); //link botones
				$modal=array('','','','','','contenedor_ano_ing'); // formulario Modal
			}else{
				if($_SESSION['cargo']=="Auxiliar Matriculas"){
					$co     =array('cod_est','ape_est','nom_est','gru'); //criterio de ordenacion
					$ti     =array('Código','Apellidos','Nombres','Grupo');//titulos de columnas
					$an     =array(10,33,33,7); //ancho de columnas
					$td     =array('T','T','T','T'); //tipo de datos
					$bot    =array('','','',''); //botones
					$lnk_bot=array('','','',''); //link botones
					$modal=array('','','',''); // formulario Modal
				}else{
					$co     =array('cod_est','ape_est','nom_est','gru'); //criterio de ordenacion
					$ti     =array('Código','Apellidos','Nombres','Grupo','Ver/Modificar');//titulos de columnas
					$an     =array(10,33,33,7,2); //ancho de columnas
					$td     =array('T','T','T','T',''); //tipo de datos
					$bot    =array('','','','','modificar.png'); //botones
					$lnk_bot=array('','','','',$pag_mod); //link botones
					$modal=array('','','','',''); // formulario Modal					
				}
			}
			if(($_SESSION['cargo']=="Auxiliar Matriculas")||($matricular)){
				$ti[]="Imprimir Paquete Matrícula";
				$an[]=2;
				$td[]="";
				$bot[]="prog.png";
				$lnk_bot[]=$pag_mat;
				$modal[]="";
			}
		}
		$enc_cat= array('Datos Estudiante','Datos del Padre','Datos de la Madre','Datos del Responsable de Pagos','Historia Clínica');
		$enc_tit[0]= array('Código','Apellidos','Nombres','Grupo'); //encabezados para la búsqueda
		$cam_enc[0]= array('m10t.cod_est','m10t.ape_est','m10t.nom_est','m10t.gru');  //campos para la búsqueda
		$tl=$_SESSION['cargo']." Estudiantes ".$ano; //titulo de la lista

		$listado=new listados();
		$texto.=$listado->crear($pag_act,$tl,$tabla,$ti,$an,$td,$bot,$lnk_bot,$co,$o_c,$signo,$nue_signo,$cam_buscar,$buscar,$pag_cre,"1",$enc_cat,$enc_tit,$cam_enc,$ano,$modal);
		$pag=$obj_fun->encrypt('secretaria_estudiantes_certificado');
		$pag1=$obj_fun->encrypt('secretaria_estudiantes_certificado_matricula');
		$texto.="
			<div id='contenedor_len_cer' class='contenedor_modal' style='visibility:hidden;'>
				<div id='len_cer' class='Modal_50'>
					<div id='encabezado'><h2>CERTIFICADO DE NOTAS</h2></div>
					<div id='formulario'>
						<form action='page.php?p=".$pag."' method='post' name='frmlen_cer' enctype='multipart/form-data'>
							<input type='hidden' id='txtid_modal_contenedor_len_cer' name='txtid_modal_contenedor_len_cer' value=''>
							<ul>
								<li>
							        <label for='chkinc_esc'>Incluir Escudo:</label>
							        <input type='checkbox' id='chkinc_esc' name='chkinc_esc' value='1' /><label for='chkinc_esc'><span></span></label>
							    </li>
								<li>
							        <label for='txtlen'>Idioma:</label>
							        <select id='txtlen' name='txtlen'>
							        	<option value='0'>Español</option>
										<option value='1'>Ingl&eacute;s</option>
							        </select>
							    </li>
							    <li>
							        <label for='txttam_pap'>Tamaño:</label>
							        <select id='txttam_pap' name='txttam_pap'>
							        	<option value='Letter'>Carta</option>
										<option value='Legal'>Oficio</option>
							        </select>
							    </li>
								<li><br></li>
								<li>
									<button type='button' class='bot_for' id='anterior' onclick='ocultar_modal(&quot;contenedor_len_cer&quot;)'><i class='fas fa-times-circle'></i> Cancelar</button>
									<button type='submit' class='bot_for' id='generar'><i class='fas fa-print'></i> Generar</button>
								</li>
							</ul>
						</form>
					</div>
				</div>
			</div>";
		$texto.="
			<div id='contenedor_len_cer2' class='contenedor_modal' style='visibility:hidden;'>
				<div id='len_cer2' class='Modal_50'>
					<div id='encabezado'><h2>CERTIFICADO DE MATRÍCULA</h2></div>
					<div id='formulario'>
						<form action='page.php?p=".$pag1."' method='post' name='frmlen_cer2' enctype='multipart/form-data'>
							<input type='hidden' id='txtid_modal_contenedor_len_cer2' name='txtid_modal_contenedor_len_cer2' value=''>
							<ul>
								<li>
							        <label for='chkinc_esc_mat'>Incluir Escudo:</label>
							        <input type='checkbox' id='chkinc_esc_mat' name='chkinc_esc_mat' value='1' /><label for='chkinc_esc_mat'><span></span></label>
							    </li>
								<li>
							        <label for='txtlen_mat'>Idioma:</label>
							        <select id='txtlen_mat' name='txtlen_mat'>
							        	<option value='0'>Español</option>
										<option value='1'>Ingl&eacute;s</option>
							        </select>
							    </li>
							    <li>
							        <label for='txttam_pap_mat'>Tamaño:</label>
							        <select id='txttam_pap_mat' name='txttam_pap_mat'>
							        	<option value='Letter'>Carta</option>
										<option value='Legal'>Oficio</option>
							        </select>
							    </li>
								<li><br></li>
								<li>
									<button type='button' class='bot_for' id='anterior' onclick='ocultar_modal(&quot;contenedor_len_cer2&quot;)'><i class='fas fa-times-circle'></i> Cancelar</button>
									<button type='submit' class='bot_for' id='generar'><i class='fas fa-print'></i> Generar</button>
								</li>
							</ul>
						</form>
					</div>
				</div>
			</div>";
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
				<div id='contenedor_ano_ing' class='contenedor_modal' style='visibility:hidden;'>
					<div id='ano_ing' class='Modal_50'>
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
										<button type='button' class='bot_for' id='anterior' onclick='ocultar_modal(&quot;contenedor_ano_ing&quot;)'><i class='fas fa-times-circle'></i> Cancelar</button>
										<button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
									</li>
								</ul>
								</form>
							</div>
						</div>
					</div>
				</div>";
		return $texto;
	}

	function secretaria_estudiantes_carpeta(){
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("secretaria_estudiantes");

		$texto="
			<div id='encabezado'><h2>Carpeta Virtual del Estudiante</h2></div>";

		$id=$_REQUEST['id'];
		$obj_bd = new data();
		$obj_bd1 = new data();
		
		$obj_bd1->bd_base_gen();

		$obj_bd->bd_consultar("Select * from m10t where (id=".$id.")");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$cod_est=$registro["cod_est"];
			$gru=$registro["gru"];
			$ape1=$registro["ape_est"];
			$nom1=$registro["nom_est"];
			$nue=$registro["nue"];
			$fec_ing=$registro["fec_ing"];
			$tip_doc=$registro["tip_doc"];
			$obj_bd1->bd_consultar("SELECT * FROM m25t where (cod='$tip_doc')","no");
			if ($obj_bd1->numregistros > 0){
				$reg_tip_doc = $obj_bd1->bd_extraer();
				$tip_doc = $reg_tip_doc['des'];
			}
			$fec_nac=$registro["fec_nac"];
			$texto.="
				
				<div id='formulario'>
					<ul>
						<li style='display: inline-block; width: 32%'>
							<label>Código:</label>
							<input type='text' readonly value='$cod_est'>
						</li>
						<li style='display: inline-block; width: 42%'>
							<label>Nombre:</label>
							<input type='text' readonly value='".$ape1." ".$nom1."'>
						</li>
						<li style='display: inline-block; width: 22%'>
							<label>Grupo:</label>
							<input type='text' readonly value='$gru'>
						</li>
					</ul>
					<ul>
						<li style='display: inline-block; width: 32%'>
							<label>Tipo de Documento:</label>
							<input type='text' readonly value='$tip_doc'>
						</li>
						<li style='display: inline-block; width: 42%'>
							<label>Edad:</label>
							<input type='text' readonly value='".$obj_fun->tiempo_transcurrido($fec_nac,$fec)."'>
						</li>
						<li style='display: inline-block; width: 22%'>
							<label>Fecha de ingreso:</label>
							<input type='text' readonly value='$fec_ing'>
						</li>
					</ul>
				</div>";

			$texto.="
				<div style='vertical-align: top;'>
					<div class='contenedor_carpetas' style='display:inline-block;'>";

			$directorio = str_replace(
			    ['á', 'é', 'í', 'ó', 'ú', 'ñ','Á', 'É', 'Í', 'Ó', 'Ú', 'Ñ', ' '],
			    ['a', 'e', 'i', 'o', 'u', 'n','A', 'E', 'I', 'O', 'U', 'N', '_'],
			    $cod_est
			);

			$carpeta = "uploads/".$_SESSION['ie'];
			if(!file_exists($carpeta)){
				mkdir($carpeta);
			}

			$carpeta = "uploads/".$_SESSION['ie']."/estudiantes";
			if(!file_exists($carpeta)){
				mkdir($carpeta);
			}

			$carpeta1 = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est;
			if(!file_exists($carpeta1)){
				mkdir($carpeta1);
			}

			$nombre_carpeta = str_replace("/","_",$carpeta."/".$directorio);
			//$nombre_carpeta = "root";
			$texto.="	<div style='border-bottom: 1px solid;'>
							<i class='fas fa-folder-open' style='color: #E6A528;font-size: 15px;'></i>  ".$ape1." ".$nom1."
							<a href='#' 
								class='CarpetaAgregar' 
								style='float: right; background: none;'
								data-permisos_usuario='0' 
								data-carpeta='".$carpeta."'
								data-directorio='".$directorio."'
								data-tipo='proceso'  
								title='Agregar una Carpeta'>

								<i class='fas fa-folder-plus' style='color: #38C918;font-size: 15px;float: right;margin: 0 5px;'></i>
							</a>
						</div>
						<div id='".$nombre_carpeta."' class='contenedor_carpetas_carpeta'>";
			
			require "consulta_div_carpeta.php";

			$texto.=div_carpeta($carpeta."/".$directorio);
			$texto.="	</div>
					</div>";
			$texto.="<div class='contenedor_carpetas_archivo' id='vistaArchivoCarpetas' style='display:inline-block;margin: 0 5px;'>";
				
			$texto.="</div>
				</div>";
			$texto.="
				<div id='contenedor_car_archivo' class='contenedor_modal' style='visibility:hidden;'>
					<div id='car_archivo' class='Modal_50'>
						<div id='encabezado'><h2>CARGAR ARCHIVO</h2></div>
						<div id='formulario'>
							<form action='' method='post' name='frmcargarArchivoCarpetaEstudiante' enctype='multipart/form-data'>
								<input type='hidden' id='txtdata_est' name='txtdata_est' value=''>
								<ul>
									<li>
								        <label for='txtnom_doc_car'>Nombre de Documento:</label>
								        <input type='text' name='txtnom_doc_car' id='txtnom_doc_car' value='' placeholder='Opcional'>
								    </li>
									<li>
								        <label for='txtnom_arc_car'>Archivo:</label>
								        <input type='file' name='txtnom_arc_car' id='txtnom_arc_car' accept='image/*,.pdf' required>
								    </li>
									<li>
										<button type='button' class='bot_for' id='anterior' onclick='ocultar_modal(&quot;contenedor_car_archivo&quot;)'><i class='fas fa-times-circle'></i> Cancelar</button>
										<button type='button' class='bot_for'onclick='SubirArchivoCarpeta()'><i class='fas fa-save'></i> Enviar</button>
									</li>
								</ul>
							</form>
						</div>
					</div>
				</div>";
		}

		return $texto;
	}


	function secretaria_estudiantes_email_prueba($portal){
		@session_start();
		$id=$_REQUEST['id'];
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("registro_familia_formulario");

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m10t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$codenc=$obj_fun->encrypt($r['cod_est']);

			$cor_pad = "";
			$obj_bd1 = new data();
			$obj_bd1->bd_consultar("Select * from m12t where (cod_est='{$r['cod_est']}') and (reg_pad!='N')");
			if ($obj_bd1->numregistros > 0)
			{
				$r1 = $obj_bd1->bd_extraer();
				$cor_pad=$r1['cor'];
			}
			$cor_mad = "";
			$obj_bd1 = new data();
			$obj_bd1->bd_consultar("Select * from m13t where (cod_est='{$r['cod_est']}') and (reg_pad!='N')");
			if ($obj_bd1->numregistros > 0)
			{
				$r1 = $obj_bd1->bd_extraer();
				$cor_mad=$r1['cor'];
			}

			$cor_padenc=$obj_fun->encrypt($cor_pad);
			$cor_madenc=$obj_fun->encrypt($cor_mad);
		
			if($cor_pad!=""){
				
				$mensaje = "<img class='fade' alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png' /><br><br>";
				$mensaje .= "Apreciado padre de familia o acudiente, <br><br>";
				$mensaje .= "Este es un correo de prueba para verificar el funcionamiento de las citaciones desde la plataforma académica.<br><br>";
				$mensaje .= "Por favor no responda a este correo.<br><br>";
				
			
				$asunto = 'Prueba de Citacion';
			
				$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje);
				if ($enviado){
					$texto='CITACIÓN DE PRUEBA. \\n \\n Se ha enviado un email a '.$cor_pad;
					print "<script>alert('".$texto."')</script>";
				}									
			}
			if($cor_mad!=""){				
				$mensaje = "<img class='fade' alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png' /><br><br>";
				$mensaje .= "Apreciado padre de familia o acudiente, <br><br>";
				$mensaje .= "Este es un correo de prueba para verificar el funcionamiento de las citaciones desde la plataforma académica.<br><br>";
				$mensaje .= "Por favor no responda a este correo.<br><br>";
				
			
				$asunto = 'Prueba de Citacion';
			
				$enviado=$obj_fun->enviar_email($cor_mad,$asunto,$mensaje);
				if ($enviado){
					$texto='CITACIÓN DE PRUEBA. \\n \\n Se ha enviado un email a '.$cor_mad;
					print "<script>alert('".$texto."')</script>";
				}
			}

			$mensaje = "<img class='fade' alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png' /><br><br>";
			$mensaje .= "Apreciado padre de familia o acudiente, <br><br>";
			$mensaje .= "Este es un correo de prueba para verificar el funcionamiento de las citaciones desde la plataforma académica.<br><br>";
			$mensaje .= "Por favor no responda a este correo.<br><br>";
			
		
			$asunto = 'Prueba de Citacion';
		
			$cor_pro=$_SESSION['cor_pro'];
			$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje);
			if ($enviado){
				$texto='CITACIÓN DE PRUEBA. \\n \\n Se ha enviado un email a '.$cor_pro;
				print "<script>alert('".$texto."')</script>";
			}
		}
		$pag=$obj_fun->encrypt($portal.'_estudiantes');
		print "<script>window.location='page.php?p=".$pag."'</script>";
	}

	function secretaria_estudiantes_matriculas_paquete($portal)
	{
		$id=$_REQUEST['id'];
		$obj_fun= new functions();
		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m10t where (id='$id')");
		{
			$registro = $obj_bd->bd_extraer();
			$cod_est=$registro['cod_est'];
			$codenc=$obj_fun->encrypt($cod_est);

			$cp=$codenc.";";
			//$texto.=$cod_est;
			$texto= "<script>window.location='pdf_".$_SESSION['ie']."/inf_con_mat.php?cp={$cp}'</script>";
		}
		return $texto;
	}

	function secretaria_estudiantes_ingreso($portal){
		$obj_fun= new functions();

		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
		$ano_act=date('Y', time());
		
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$id=$_POST['txtid_modal_contenedor_ano_ing'];
		$nue_ano=$_POST['txtano_ing'];
		$est_nue=$_POST['txtest_nue'];
		
		$base_actual=$this->bdatos_pacad.$ano.$_SESSION['ie'];
		$base_nueva=$this->bdatos_pacad.$nue_ano.$_SESSION['ie'];

		/*print "Base lectivo: ".$base_lectivo;
		print "Base nueva: ".$base_nueva;
		print "Nuevo: *".$est_nue."*";*/

		$obj_bd = new data();
		$obj_bd->bd_base_sola($base_actual);
		$obj_bd->bd_consultar("Select * from m10t where (id='$id')");
		{
			$i=0;
			while($i<$obj_bd->numregistros){
				$registro = $obj_bd->bd_extraer();
				$cod_est=$registro['cod_est'];

				$gru=$registro['gru'];
				$mat_gru=explode("-",$gru);
				$nivel=$mat_gru[0];
				$grado=$mat_gru[1];

				$obj_bd3 = new data();
				$obj_bd3->bd_base_sola($base_nueva);
				$obj_bd3->bd_consultar("Select * from m10t where (cod_est='$cod_est')");
				if($obj_bd3->numregistros==0)
				{
					$obj_bd1 = new data();
					$obj_bd1->bd_base_sola($base_actual);
					$obj_bd1->bd_consultar("Select * from v20t where (cod_est='$cod_est')");
					if($obj_bd1->numregistros>0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						if($registro1['cup']=="1"){
							$nniv=$nivel;
							if($registro1['pro']=="1"){
								$obj_bd4 = new data();
								$obj_bd4->bd_base_gen();
								$obj_bd4->bd_consultar("SELECT * from m27t WHERE (niv='{$nivel}')");
								if ($obj_bd4->numregistros > 0)
								{
									$registro1 = $obj_bd4->bd_extraer();
									$val=$registro1['val'];
									$val++;
									$obj_bd4 = new data();
									$obj_bd4->bd_base_gen();
									$obj_bd4->bd_consultar("SELECT * from m27t WHERE (val='{$val}')");
									if ($obj_bd4->numregistros > 0)
									{
										$registro1 = $obj_bd4->bd_extraer();
										$nniv=$registro1['niv'];
									}
								}
							}
							$ngru=$nniv."-".$grado;
							for($j=10;$j<=18;$j++){
								$obj_bd2 = new data();
								$obj_bd2->bd_base_sola($base_nueva);
								$obj_bd2->bd_campos("m".$j."t");
								$campos="";
								for($k=0;$k<(count($obj_bd2->campos)-1);$k++){
									$campos.=$obj_bd2->campos[$k].",";
								}
								$campos.=$obj_bd2->campos[$k];
								$obj_bd2->bd_consultar("insert into ".$base_nueva.".m".$j."t (".$campos.") select ".$campos." from ".$base_actual.".m".$j."t where (".$base_actual.".m".$j."t.cod_est='$cod_est')");
							}

							$obj_bd2 = new data();
							$obj_bd2->bd_base_sola($base_nueva);
							$obj_bd2->bd_consultar("update m10t set gru='$ngru', niv='$nniv', n_for='', nue='$est_nue', adm='', mat='', fec_mat='0000-00-00', usu_mat='', can='', fec_can='0000-00-00', env_doc='', fec_env='0000-00-00', fol_mat='0', fol_lib_val='0', fec_ing='$fec' where (cod_est='$cod_est')");
							$texto='INGRESO DE ESTUDIANTE. \\n \\n El estudiante se ha ingresado al año '.$nue_ano;
							print "<script>alert('".$texto."')</script>";
						}else{
							$texto='ADVERTENCIA!!. \\n \\n El estudiante no se puede reingresar porque ha perdido el cupo en el año '.$ano.'\\n \\n Para reingresar, desde Coordinación Académica se le debe activar el cupo en la comisión después de recuperaciones';
							print "<script>alert('".$texto."')</script>";
						}
					}else{
						for($j=10;$j<=18;$j++){
							$obj_bd2 = new data();
							$obj_bd2->bd_base_sola($base_nueva);
							$obj_bd2->bd_campos("m".$j."t");
							$campos="";
							for($k=0;$k<(count($obj_bd2->campos)-1);$k++){
								$campos.=$obj_bd2->campos[$k].",";
							}
							$campos.=$obj_bd2->campos[$k];
							$sql="insert into ".$base_nueva.".m".$j."t (".$campos.") select ".$campos." from ".$base_actual.".m".$j."t where (".$base_actual.".m".$j."t.cod_est='$cod_est')";
							$obj_bd2->bd_consultar($sql);
						}
						$obj_bd2 = new data();
						$obj_bd2->bd_base_sola($base_nueva);
						$obj_bd2->bd_consultar("update m10t set n_for='', nue='$est_nue', adm='', mat='', fec_mat='0000-00-00', usu_mat='', can='', fec_can='0000-00-00', env_doc='', fec_env='0000-00-00', fol_mat='0', fol_lib_val='0', fec_ing='$fec' where (cod_est='$cod_est')");
						$texto='INGRESO DE ESTUDIANTE. \\n \\n El estudiante se ha ingresado al año '.$nue_ano;
						print "<script>alert('".$texto."')</script>";

					}
				}else{
					$obj_bd2 = new data();
					$obj_bd2->bd_base_sola($base_nueva);
					$obj_bd2->bd_consultar("update m10t set n_for='', can='', fec_can='0000-00-00', fec_ing='$fec' where (cod_est='$cod_est')");
					$texto='INGRESO DE ESTUDIANTE. \\n \\n El estudiante ya existe en el año '.($nue_ano).', se ha registrado el reingreso.';
					print "<script>alert('".$texto."')</script>";
				}
				$i++;
			}
		}
		$pag=$obj_fun->encrypt($portal.'_estudiantes');
		print "<script>window.location='page.php?p=".$pag."'</script>";
	}

	function menu_secretaria_estudiantes_formulario($portal){
		$obj_fun= new functions();

		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		@session_start();
		$opcion=$_REQUEST['op'];
		$id=$_REQUEST['id'];

		$obj_fun= new functions();
		$mat_title= array('Datos Generales','Datos del Padre','Datos de la Madre','Datos del Responsable de Pagos','Personas con quien vive','Historia Clínica','Hermanos','Firma de Contrato','Documentos de Admisión','Requerimientos');		
		$mat_icon=array('user','male','female','user-secret','users','user-md','handshake','pencil-alt','layer-group','exclamation-triangle');
		$maximo=count($mat_title);
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){$ano=$_SESSION['ano_mat'];}
		if(isset($_SESSION['separar_cupo'])){if($_SESSION['separar_cupo']=='1'){$ano=$_SESSION['ano_lec'];}}
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){
			$maximo--;
			if($id!=""){
				$obj_bd = new data();
				$obj_bd->bd_base($this->bdatos_pacad.$ano);
				$obj_bd->bd_consultar("Select * from m10t where (id=".$id.")");
				if ($obj_bd->numregistros > 0){
					$registro = $obj_bd->bd_extraer();
					$n_for=$registro['n_for'];
					if($n_for==""){
						$maximo="1";
					}else{
						if($n_for==count($mat_title)){$n_for-=1;}
						$maximo=$n_for;
					}
				}
			}else{
				if($codenc!=""){
					$obj_bd = new data();
					$obj_bd->bd_base($this->bdatos_pacad.$ano);
					$obj_bd->bd_consultar("Select * from m10t where (cod_est=".$obj_fun->decrypt($codenc).")");
					if ($obj_bd->numregistros > 0){
						$registro = $obj_bd->bd_extraer();
						$n_for=$registro['n_for'];
						if($n_for==""){
							$maximo="1";
						}else{
							if($n_for==count($mat_title)){$n_for-=1;}
							$maximo=$n_for;
						}
					}
				}else{
					$maximo="1";
				}
			}
		}
		
		$cp=$_REQUEST['cp'];
		$texto="
		<div id='superior_lista'><ul>";
		for($i=1;$i<=($maximo-1);$i++){
			$n_op=$i;
			$pag=$obj_fun->encrypt($portal.'_estudiantes_formulario'.$n_op);
			$texto.="
			<a href='page.php?p=$pag&cp=$cp&op=$n_op&id=$id&c=$codenc&n=$nomenc&g=$graenc' style='text-decoration:none;' title='".$mat_title[$i-1]."'>
				<li class='boton_redondo ";if($opcion==$i){$texto.=" activo";}
				$texto.="'><i class='fa fa-".$mat_icon[$i-1]." fa-fw'></i>
				</li>
			</a><li class='linea'></li>";
		}
		$n_op=$i;
		$pag=$obj_fun->encrypt($portal.'_estudiantes_formulario'.$n_op);
		$texto.="
		<a href='page.php?p=$pag&cp=$cp&op=$n_op&id=$id&c=$codenc&n=$nomenc&g=$graenc' style='text-decoration:none;' title='".$mat_title[$i-1]."'>
			<li class='boton_redondo ";if($opcion==$i){$texto.=" activo";}
			$texto.="'><i class='fa fa-".$mat_icon[$i-1]." fa-fw'></i>
			</li>
		</a>";

		$texto.="		
			</ul>
		</div>";
		return $texto;
	}

	function secretaria_estudiantes_formulario($portal){
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		@session_start();
		$obj_fun= new functions();
		$id=$_REQUEST['id'];
		if(($_SESSION['categoria']!='familia')&&(isset($_REQUEST['cp']))){
			$id=$_REQUEST['cp'];
		}
		$cod_est="";
		if($id!=""){
			$obj_bd = new data();
			if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){$obj_bd->bd_base($this->bdatos_pacad.$_SESSION['ano_mat']);}
			if(isset($_SESSION['separar_cupo'])){if($_SESSION['separar_cupo']=='1'){$obj_bd->bd_base($this->bdatos_pacad.$_SESSION['ano_lec']);}}
			$obj_bd->bd_consultar("Select * from m10t where (id=".$id.")");
			if ($obj_bd->numregistros > 0){
				$registro = $obj_bd->bd_extraer();
				$n_for=$registro['n_for'];
				$cod_est=$registro['cod_est'];
				$pag=$obj_fun->encrypt($portal."_estudiantes_formulario".$n_for);
				if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){
					if(isset($_SESSION['separar_cupo'])){
						if($_SESSION['separar_cupo']=='1'){
							if($registro['sep_cup']==''){
								$pag=$obj_fun->encrypt($portal."_estudiantes_formulario1");
								$n_for="1";
								$condicion="(id=".$id.")";
								$valores="n_for='1'";
								$obj_bd->bd_modificar_cond('m10t', $valores, $condicion);
							}
						}else{
							if(($n_for=="")||($n_for=="9")){
								$pag=$obj_fun->encrypt($portal."_estudiantes_formulario1");
								$n_for="1";
							}
						}
					}else{
						if(($n_for=="")||($n_for=="9")){
							$pag=$obj_fun->encrypt($portal."_estudiantes_formulario1");
							$n_for="1";
						}
					}
				}else{
					$pag=$obj_fun->encrypt($portal."_estudiantes_formulario1");
					$n_for="1";
				}
				$opcion=$n_for;
			}
		}else{
			if(isset($_REQUEST['c'])){
				$codenc=$_REQUEST['c'];
			}
			if($codenc!=""){
				$obj_bd = new data();
				if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){$obj_bd->bd_base($this->bdatos_pacad.$_SESSION['ano_mat']);}
				if(isset($_SESSION['separar_cupo'])){if($_SESSION['separar_cupo']=='1'){$obj_bd->bd_base($this->bdatos_pacad.$_SESSION['ano_lec']);}}
				$obj_bd->bd_consultar("Select * from m10t where (cod_est=".$obj_fun->decrypt($codenc).")");
				if ($obj_bd->numregistros > 0){
					$registro = $obj_bd->bd_extraer();
					$id=$registro['id'];
					$n_for=$registro['n_for'];
					$cod_est=$registro['cod_est'];
					$pag=$obj_fun->encrypt($portal."_estudiantes_formulario".$n_for);
					if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){
						if(isset($_SESSION['separar_cupo'])){
							if($_SESSION['separar_cupo']=='1'){
								if($registro['sep_cup']==''){
									$pag=$obj_fun->encrypt($portal."_estudiantes_formulario1");
									$n_for="1";
									$condicion="(cod_est=".$obj_fun->decrypt($codenc).")";
									$valores="n_for='1'";
									$obj_bd->bd_modificar_cond('m10t', $valores, $condicion);
								}
							}
						}else{
							if(($n_for=="")||($n_for=="9")){
								$pag=$obj_fun->encrypt($portal."_estudiantes_formulario1");
								$n_for="1";
							}
						}
					}else{
						$pag=$obj_fun->encrypt($portal."_estudiantes_formulario1");
						$n_for="1";
					}
					$opcion=$n_for;
				}else{
					$pag=$obj_fun->encrypt($portal."_estudiantes_formulario1");
				}
			}else{
				$n_for="1";
				$pag=$obj_fun->encrypt($portal."_estudiantes_formulario1");
			}
		}
		print "<script>window.location='page.php?p=$pag&cp=$cod_est&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
	}

	function secretaria_estudiantes_formulario1($portal){
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];
		
		@session_start();
		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
		
		$obj_fun= new functions();
		$texto.=$this->menu_secretaria_estudiantes_formulario($portal);

		$id=$_REQUEST['id'];
				
		$ano=$_SESSION['ano_lec'];
		if($_SESSION['categoria']=='familia'){$ano=$_SESSION['ano_mat'];}
		if($_SESSION['inscripcion']=='1'){$ano=$_SESSION['ano_ins'];}
		if(isset($_SESSION['separar_cupo'])){if($_SESSION['separar_cupo']=='1'){$ano=$_SESSION['ano_lec'];}}
		if($id!=""){
			$obj_bd = new data();
			$obj_bd->bd_base($this->bdatos_pacad.$ano);
			$obj_bd->bd_consultar("Select * from m10t where (id=".$id.")");
			if ($obj_bd->numregistros != 0){
				$registro = $obj_bd->bd_extraer();
				$codigo=$registro['cod_est'];
			}
		}else{
			/*$log = $fec.", ".$hor."\n";
			file_put_contents('log_.log', $log, FILE_APPEND);
			$log = "_SESSION['ano_ins']=".$_SESSION['ano_ins'].", ano = ".$ano."\n";
            file_put_contents('log_.log', $log, FILE_APPEND);*/

            //primero miramos si el número de documento está vacío
            $codigo="";
            if($num_doc!=""){
            	//Se mira si el año de inscripción es igual al año actual, entonces buscamos en este y en el anterior
            	if($_SESSION['ano_ins']==$_SESSION['ano_lec']){
            		$ano=$_SESSION['ano_ins'];
					$obj_bd = new data ();
					$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
					$obj_bd->bd_consultar("Select cod_est from m10t where (num_doc='".$num_doc."')");				
					if ($obj_bd->numregistros>0){
						$registro = $obj_bd->bd_extraer();
						$codigo=$registro['cod_est'];
					}else{
						//se busca en el año anterior
						$ano--;
						$obj_bd = new data ();
						$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
						$obj_bd->bd_consultar("Select cod_est from m10t where (num_doc='".$num_doc."')");				
						if ($obj_bd->numregistros>0){
							$registro = $obj_bd->bd_extraer();
							$codigo=$registro['cod_est'];
						}
					}
            	}elseif($_SESSION['ano_ins']>$_SESSION['ano_lec']){
            		//se busca el código en el año de inscripción, luego en este y luego en el anterior
            		$ano=$_SESSION['ano_ins'];
					$obj_bd = new data ();
					$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
					$obj_bd->bd_consultar("Select cod_est from m10t where (num_doc='".$num_doc."')");				
					if ($obj_bd->numregistros>0){
						$registro = $obj_bd->bd_extraer();
						$codigo=$registro['cod_est'];
					}else{
						//se busca en el año actual
						$ano--;
						$obj_bd = new data ();
						$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
						$obj_bd->bd_consultar("Select cod_est from m10t where (num_doc='".$num_doc."')");				
						if ($obj_bd->numregistros>0){
							$registro = $obj_bd->bd_extraer();
							$codigo=$registro['cod_est'];
						}else{
							//se busca en el año anterior
							$ano--;
							$obj_bd = new data ();
							$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
							$obj_bd->bd_consultar("Select cod_est from m10t where (num_doc='".$num_doc."')");				
							if ($obj_bd->numregistros>0){
								$registro = $obj_bd->bd_extraer();
								$codigo=$registro['cod_est'];
							}
						}
					}
            	}
            }
            //si el código sigue vacío, entonces ahora si buscamos cual es el que sigue
            if($codigo==""){
            	/*$log = "_SESSION['cod_ano']=".$_SESSION['cod_ano']."\n";
            	file_put_contents('log_.log', $log, FILE_APPEND);*/
            	//si el código es por año, solo se debe buscar ese año y ya
            	if($_SESSION['cod_ano']=="1"){
            		//si el código es por año, solo se debe buscar ese año y ya
            		if($_SESSION['inscripcion']=='1'){
            			$ano=$_SESSION['ano_ins'];
            		}else{
            			$ano=$_SESSION['ano_lec'];
            		}
					$obj_bd = new data ();
					$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
					$obj_bd->bd_consultar("Select cod_est from m10t order by cod_est DESC limit 1");				
					if ($obj_bd->numregistros==0){
						if(($_SESSION['num_dig_ano_cod']=="")||($_SESSION['num_dig_ano_cod']=="4")){
							$codigo = $ano."001";
						}else{
							$n_ano=substr($ano, strlen($ano)-$_SESSION['num_dig_ano_cod']);
							$codigo = $n_ano."001";
						}
					}else{
						$registro = $obj_bd->bd_extraer();
						$codigo=$registro['cod_est']+1;
					}
					$obj_bd->bd_consultar("Select cod_est from m10t_eli order by cod_est DESC LIMIT 1");
					if ($obj_bd->numregistros> 0){
						$registro = $obj_bd->bd_extraer();
						$codigo_eli=$registro['cod_est']+1;
						if($codigo_eli>$codigo){
							$codigo=$codigo_eli;								
						}						
					}
            	}else{
            		//en este caso el código es un consecutivo
            		//Se mira si el año de inscripción es igual al año actual, entonces buscamos en este y en el anterior
            		$ano=$_SESSION['ano_ins'];
					$obj_bd = new data ();
					$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
					$obj_bd->bd_consultar("Select cod_est from m10t order by cod_est DESC limit 1");				
					if ($obj_bd->numregistros==0){
						$codigo = "1";
					}else{
						$registro = $obj_bd->bd_extraer();
						$codigo=$registro['cod_est']+1;
					}
					$obj_bd->bd_consultar("Select cod_est from m10t_eli order by cod_est DESC LIMIT 1");
					if ($obj_bd->numregistros> 0){
						$registro = $obj_bd->bd_extraer();
						$codigo_eli=$registro['cod_est']+1;
						if($codigo_eli>$codigo){
							$codigo=$codigo_eli;								
						}						
					}
					$ano--;
					$obj_bd = new data ();
					$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
					$obj_bd->bd_consultar("Select cod_est from m10t order by cod_est DESC limit 1");				
					if ($obj_bd->numregistros>0){
						$registro = $obj_bd->bd_extraer();
						$codigo_ant=$registro['cod_est']+1;
						if($codigo_ant>$codigo){
							$codigo=$codigo_ant;								
						}
					}
					$obj_bd->bd_consultar("Select cod_est from m10t_eli order by cod_est DESC LIMIT 1");
					if ($obj_bd->numregistros> 0){
						$registro = $obj_bd->bd_extraer();
						$codigo_ant_eli=$registro['cod_est']+1;
						if($codigo_ant_eli>$codigo){
							$codigo=$codigo_ant_eli;								
						}						
					}
            		if($_SESSION['ano_ins']>$_SESSION['ano_lec']){
	            		//se busca el código en el año de inscripción, luego en este y luego en el anterior
            			$ano--;
						$obj_bd = new data ();
						$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
						$obj_bd->bd_consultar("Select cod_est from m10t order by cod_est DESC limit 1");				
						if ($obj_bd->numregistros>0){
							$registro = $obj_bd->bd_extraer();
							$codigo_ant=$registro['cod_est']+1;
							if($codigo_ant>$codigo){
								$codigo=$codigo_ant;								
							}
						}
						$obj_bd->bd_consultar("Select cod_est from m10t_eli order by cod_est DESC LIMIT 1");
						if ($obj_bd->numregistros> 0){
							$registro = $obj_bd->bd_extraer();
							$codigo_ant_eli=$registro['cod_est']+1;
							if($codigo_ant_eli>$codigo){
								$codigo=$codigo_ant_eli;								
							}						
						}
	            	}
            	}
            }
		}
		
		$ano=$_SESSION['ano_lec'];
		if($_SESSION['categoria']=='familia'){$ano=$_SESSION['ano_mat'];}
		if($_SESSION['inscripcion']=='1'){$ano=$_SESSION['ano_ins'];}
		if(isset($_SESSION['separar_cupo'])){if($_SESSION['separar_cupo']=='1'){$ano=$_SESSION['ano_lec'];}}

		$tip=$_SESSION['tip'];

		$categoria=$_SESSION['categoria'];
		$solo_lectura=" readonly";
		if((($_SESSION['categoria']=="empleados") and (($_SESSION['tip']=='0')||($_SESSION['tip']=='17')))||($_SESSION['coo']=='1')||($_SESSION['inscripcion']=='1')){
			$solo_lectura="";
		}

		$requerido="";
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){
			$requerido=" required";
		}

		$obj_bd2 = new data ();
		$obj_bd2->bd_base_gen();
											

		$pag=$obj_fun->encrypt($portal."_estudiantes_formulario_guardar1");
		$texto.="<div id='encabezado'><h2>Datos Generales del Estudiante Año Lectivo $ano</h2></div>
				<div id='formulario' style='width: 75%; display:inline-block;'>
					<form action='page.php?p=$pag&id=$id&c=$codenc&n=$nomenc&g=$graenc&ie_ins=".$_SESSION['ie']."' method='post' name='frm'>
						<ul>";
		if ($_SESSION['inscripcion']!='1'){
			$texto.="		<li>
								<label for='txtcod_est'>C&oacute;digo:</label>
								<input type='number' id='txtcod_est' name='txtcod_est' placeholder='00000' autofocus value='{$codigo}' required ";if($id!=""){$texto.=" readonly";}else{$texto.=$solo_lectura;}$texto.="/>
							</li>";
		}else{
			$texto.="		<input type='hidden' id='txtcod_est' name='txtcod_est' value='$codigo'>";
		}
		$texto.="			<li>
						        <label for='txtape_est'>Apellidos:</label>
						        <input type='text' id='txtape_est' name='txtape_est' autofocus value='{$registro['ape_est']}' ";if($id==""){if((($_SESSION['categoria']=="empleados") and (($_SESSION['tip']=='0')||($_SESSION['tip']=='17')))||($_SESSION['coo']=='1')){$texto.="onBlur='buscar_hermanos(this.value,&quot;$codigo&quot;)'";}}$texto.=" required".$solo_lectura."/>
						    </li>";
		$texto.="			<li>
						        <label for='txtnom_est'>Nombres:</label>
						        <input type='text' id='txtnom_est' name='txtnom_est' value='{$registro['nom_est']}' required".$solo_lectura."/>
						    </li>";
		if(($_SESSION['inscripcion']=='1')){
			$texto.="		<li>
								<label for='txtgru'>Grado:</label>";
							$obj_bd3 = new data ();
							$obj_bd3->bd_base_gen();
							$obj_bd3->bd_consultar("SELECT niv, des, val FROM m27t where val>='".$_SESSION['gra_min_ins']."' and val<='".$_SESSION['gra_max_ins']."' order by val");		
							if ($obj_bd3->numregistros > 0){		
								$texto.="<select name='txtgru' id='txtgru' required ";if($_SESSION["eda_ins"]=="1"){$texto.="onBlur='calcular_edad_ins()'";}$texto.=">
										  <option value=''>Seleccione un grado...</option>";
								$i=1;
								while ($i<=$obj_bd3->numregistros){
									$registro3 = $obj_bd3->bd_extraer();		  
									$niv=$registro3["niv"];
									$des=$registro3["des"];
									$val=$registro3["val"];
									$texto.="<option value='$val'";if($niv==$registro['niv']){$texto.=" selected";}$texto.=">$des</option>";
									$i=$i+1;
								}
							}
							else{
								$texto.= "<select disabled='disabled' name='txtgru' id='txtgru'>";		
								$texto.= "<option value='0'>No hay grados...</option>";
							}
							$texto.="</select>";
							
							$texto.="
							</li>";
		}else{
			if($_SESSION['categoria']=='familia'){
				$texto.="	<li>
								<label for='txtgru2'>Grado:</label>";
							$mat_gru=explode("-",$registro['gru']);
							$texto.="<input type='text' id='txtniv' name='txtniv' value='{$mat_gru[0]}' readonly>";
							$texto.="<input type='hidden' id='txtgru' name='txtgru' value='{$registro['gru']}'>
							</li>";

			}else{

				$texto.="	<li>
								<label for='txtgru'>Grupo: </label>";
							$obj_bd3 = new data ();
							$obj_bd3->bd_base($this->bdatos_pacad.$ano);
							if($solo_lectura==" readonly"){
								$texto.="<input type='text' name='txtgru' id='txtgru' value='{$registro['gru']}' readonly>";
							}else{
								$obj_bd3->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");				
								if ($obj_bd3->numregistros > 0){		
									$texto.="<select name='txtgru' id='txtgru' required ";if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')){$texto.="onChange='Verificar_notas_codigo(&quot;{$codigo}&quot;,&quot;{$registro['gru']}&quot;,this.id)'";}$texto.=">
											  <option value=''>Seleccione un grupo...</option>";
									$i=1;
									while ($i<=$obj_bd3->numregistros){
										$registro3 = $obj_bd3->bd_extraer();		  
										$gru=$registro3["gru"];
										$texto.="<option value='$gru'";if($gru==$registro['gru']){$texto.=" selected";}$texto.=">$gru</option>";
										$i=$i+1;
									}
								}
								else{
									$texto.= "<select disabled='disabled' name='txtgru' id='txtgru'>";		
									$texto.= "<option value='0'>No hay grupos...</option>";
								}
								$texto.="</select>";
							}
							$texto.="
							</li>";
			}
		}
		$man_fec_exp="";
		$texto.="			<li>
							    <label for='txttip_doc'>Tipo de Documento:</label>";
							    if($solo_lectura==" readonly"){
							    	$des="";
							    	$obj_bd2->bd_consultar("SELECT cod, des FROM m25t where cod='{$registro['tip_doc']}' order by cod");				
									if ($obj_bd2->numregistros > 0){		
										$registro2 = $obj_bd2->bd_extraer();		  
										$cod=$registro2["cod"];
										$des=$registro2["des"];
										$man_fec_exp=$registro2["fec_exp"];
									}
							    	$texto.="<input type='text' name='txttip_doc' id='txttip_doc' value='$des' readonly>";
							    }else{
							    	$mat_cod="";
							    	$mat_des="";
							    	$mat_fec_exp="";
								    $obj_bd2->bd_consultar("SELECT cod, des, fec_exp FROM m25t order by cod","No");				
									if ($obj_bd2->numregistros > 0){		
										$i=1;
										while ($i<=$obj_bd2->numregistros){
											$registro2 = $obj_bd2->bd_extraer();		  
											$mat_cod.=$registro2["cod"].";";
											$mat_des.=$registro2["des"].";";
											$mat_fec_exp.=$registro2["fec_exp"].";";
											$i=$i+1;
										}
									}
								    $texto.="<select name='txttip_doc' id='txttip_doc' required onChange='validar_tipo_documento(this.id,&quot;$mat_cod&quot;,&quot;$mat_fec_exp&quot;)'>
										<option value=''>...</option>";
									$obj_bd2->bd_consultar("SELECT cod, des, fec_exp FROM m25t order by cod","No");				
									if ($obj_bd2->numregistros > 0){		
										$i=1;
										while ($i<=$obj_bd2->numregistros){
											$registro2 = $obj_bd2->bd_extraer();		  
											$cod=$registro2["cod"];
											$des=$registro2["des"];
											$texto.="<option value='$cod'";if($cod==$registro['tip_doc']){$texto.=" selected";$man_fec_exp=$registro2["fec_exp"];}$texto.=">$des</option>";
											$i=$i+1;
										}
									}
									$obj_bd2->bd_desconectar();
									$texto.="</select>";
							}
							$texto.="
					        </li>";
		if($man_fec_exp=='1'){
			$texto.="		<li id='lifec_exp_doc' style='display: block;'>";
		}else{
			$texto.="		<li id='lifec_exp_doc' style='display: none;'>";
		}
		$texto.="				<label for='txtfec_exp_doc'>Fecha de Expiración:</label>
						        <input type='date' id='txtfec_exp_doc' name='txtfec_exp_doc' value='{$registro['fec_exp_doc']}' ";if($man_fec_exp=='1'){$texto.="required";}$texto.="/>
						    </li>

							<li>
						        <label for='txtnum_doc'>Número de Documento:</label>";
						        if(isset($_SESSION['num_doc_est'])){
						        	$texto.="<input type='text' id='txtnum_doc' name='txtnum_doc' value='{$_SESSION['num_doc_est']}' readonly/>";
						        }else{
						        	if($id!=""){
						        		$texto.="<input type='text' id='txtnum_doc' name='txtnum_doc' onKeyDown='return solo_digitos(event)' value='{$registro['num_doc']}' required".$solo_lectura."/>";
						        	}else{
						        		$texto.="<input type='text' id='txtnum_doc' name='txtnum_doc' onKeyDown='return solo_digitos(event)' onBlur='verificar_numero_identificacion(this.id,&quot;$ano&quot;)' value='{$registro['num_doc']}' required".$solo_lectura."/>";
						        	}
						        }
							if($registro['num_doc']!=""){
								$obj_bd2->bd_consultar("SELECT ced, nom_usu FROM m07t where (ins='".$_SESSION['ie']."') and (ced='{$registro['num_doc']}') and (cat='3')");				
								if ($obj_bd2->numregistros > 0){
									$reg_m07t = $obj_bd2->bd_extraer();
									$texto.="	<img src='img/chulito.png' width='20' height='20' title='Registrado, nombre de usuario: ".$obj_fun->decrypt($reg_m07t['nom_usu'])."'>";
								}
							}				        
							$texto.="    
						       </li>
						    <li>
						    	<label for='txtcol_doc'>Expedida en:</label>";
						    	
						    	if($solo_lectura==" readonly"){
						    		switch ($registro['col_doc']) {
						    			case '-1':
						    				$texto.="<input type='hidden' name='txtcol_doc' id='txtcol_doc' value='-1'>";
						    				$texto.="<input type='text' name='txtcol_doc2' id='txtcol_doc2' value='(NO/APLICA)' readonly>";
						    				break;
						    			case '1':
						    				$texto.="<input type='hidden' name='txtcol_doc' id='txtcol_doc' value='1'>";
						    				$texto.="<input type='text' name='txtcol_doc2' id='txtcol_doc2' value='Colombia' readonly>";
						    				break;
						    			case '2':
						    				$texto.="<input type='hidden' name='txtcol_doc' id='txtcol_doc' value='2'>";
						    				$texto.="<input type='text' name='txtcol_doc2' id='txtcol_doc2' value='Otro' readonly>";
						    				break;
						    		}
						    	}else{
						    		$origen="txtcol_doc";
							    	$destino1='txtdep_doc';
							    	$destino2='txtciu_doc';
									$texto.="
									 		<select name='txtcol_doc' id='txtcol_doc' onChange='cargaDepartamentos(&quot;$origen&quot;,&quot;$destino1&quot;,&quot;$destino2&quot;,&quot;$requerido&quot;)' required>
											  <option value=''>...</option>
											  <option value='-1'";if($registro['col_doc']=='-1'){$texto.=" selected";}$texto.=">(NO/APLICA)</option>
											  <option value='1'";if($registro['col_doc']=='1'){$texto.=" selected";}$texto.=">Colombia</option>
											  <option value='2'";if($registro['col_doc']=='2'){$texto.=" selected";}$texto.=">Otro</option>
											</select>";
								}
							$texto.="
					        </li>
							<li>
						    	<label for='txtdep_doc'></label>";
					    		if($solo_lectura==" readonly"){
					    			if($registro['col_doc']=='-1'){
					    				$texto.="<input type='hidden' name='txtdep_doc' id='txtdep_doc' value='-1'>";
					    				$texto.="<input type='text' name='txtdep_doc2' id='txtdep_doc2' value='(NO/APLICA)' readonly>";
					    			}else{
					    				if($registro['col_doc']=='2'){
					    					$texto.="<input type='hidden' name='txtdep_doc' id='txtdep_doc' value='2'>";
						    				$texto.="<input type='text' name='txtdep_doc2' id='txtdep_doc2' value='{$registro['otr_doc']}' readonly>";
						    			}else{
						    				$obj_bd2->bd_consultar("SELECT cod, des FROM m23t where cod='{$registro['dep_doc']}' order by des");
											if ($obj_bd2->numregistros > 0){
												$registro2 = $obj_bd2->bd_extraer();
												$cod=$registro2["cod"];
												$des=$registro2["des"];
												$texto.="<input type='hidden' name='txtdep_doc' id='txtdep_doc' value='{$cod}'>";
												$texto.="<input type='text' name='txtdep_doc2' id='txtdep_doc2' value='{$des}' readonly>";
											}
						    			}
					    			}
					    		}else{
									$origen="txtdep_doc";
								    $destino='txtciu_doc';
								    $ref=1;
									$texto.="<select name='txtdep_doc' id='txtdep_doc' onChange='cargaCiudades(&quot;$origen&quot;,&quot;$destino&quot;,&quot;$ref&quot;)' required>";
									if($registro['col_doc']=='2'){
										$texto.="<option value='{$registro['otr_doc']}'>{$registro['otr_doc']}</option>";
									}else{
										if($registro['col_doc']=='-1'){
											$texto.="<option value='-1' selected>(NO/APLICA)$requerido</option>";
										}else{
											$texto.="<option value=''>...</option>";
											$obj_bd2->bd_consultar("SELECT cod, des FROM m23t order by des");
											if ($obj_bd2->numregistros > 0){
												$i=1;
												while ($i<=$obj_bd2->numregistros){
													$registro2 = $obj_bd2->bd_extraer();
													$cod=$registro2["cod"];
													$des=$registro2["des"];
													$texto.="<option value='$cod'";if($cod==$registro['dep_doc']){$texto.=" selected";}$texto.=">$des</option>";
													$i=$i+1;
												}
											}
										}
									}	
									$texto.="</select>";
								}
							
							$texto.="
					        </li>
					        <li>
						    	<label for='txtciu_doc'></label>";
						    	if($solo_lectura==" readonly"){
						    		if($registro['col_doc']=='-1'){
						    			$texto.="<input type='hidden' name='txtciu_doc' id='txtciu_doc' value='-1'>";
					    				$texto.="<input type='text' name='txtciu_doc2' id='txtciu_doc2' value='(NO/APLICA)' readonly>";
					    			}else{
					    				if($registro['col_doc']=='2'){
					    					$texto.="<input type='hidden' name='txtciu_doc' id='txtciu_doc' value='-1'>";
					    					$texto.="<input type='text' name='txtciu_doc2' id='txtciu_doc2' value='(NO/APLICA)' readonly>";
					    				}else{
					    					$obj_bd2->bd_consultar("SELECT cod, des FROM m24t where (cod='{$registro['ciu_doc']}') order by des");
											if ($obj_bd2->numregistros > 0){
												$registro2 = $obj_bd2->bd_extraer();
												$cod=$registro2["cod"];
												$des=$registro2["des"];
												$texto.="<input type='hidden' name='txtciu_doc' id='txtciu_doc' value='$cod'>";
					    						$texto.="<input type='text' name='txtciu_doc2' id='txtciu_doc2' value='$des' readonly>";
											}
					    				}
					    			}
						    	}else{
									$texto.="<select name='txtciu_doc' id='txtciu_doc' ";if($registro['col_doc']!='2'){$texto.="required";}$texto.=$solo_lectura.">";
									if($registro['col_doc']=='-1'){
										$texto.="<option value='-1' selected>(NO/APLICA)</option>";
									}else{
										$texto.="<option value=''>...</option>";
										$obj_bd2->bd_consultar("SELECT cod, des FROM m24t where (cod_dep='{$registro['dep_doc']}') order by des");
										if ($obj_bd2->numregistros > 0){
											$i=1;
											while ($i<=$obj_bd2->numregistros){
												$registro2 = $obj_bd2->bd_extraer();
												$cod=$registro2["cod"];
												$des=$registro2["des"];
												$texto.="<option value='$cod'";if($cod==$registro['ciu_doc']){$texto.=" selected";}$texto.=">$des</option>";
												$i=$i+1;
											}
										}
									}
									$texto.="</select>";
								}
							$texto.="
					       	</li>
							<li>
						        <label for='txtgen'>Sexo:</label>";
						        if($solo_lectura==" readonly"){
						        	switch ($registro['gen']) {
						        		case 'F':
											$texto.="<input type='hidden' name='txtgen' id='txtgen' value='F'>";
				    						$texto.="<input type='text' name='txtgen2' id='txtgen2' value='Femenino' readonly>";
						        			break;
						        		case 'M':
											$texto.="<input type='hidden' name='txtgen' id='txtgen' value='M'>";
				    						$texto.="<input type='text' name='txtgen2' id='txtgen2' value='Masculino' readonly>";
						        			break;
						        	}
						        }else{
						        	$texto.="
							        <select name='txtgen' id='txtgen' ".$requerido." ";if($_SESSION['act_dat']==''){$texto.=" readonly";}$texto.=">
										<option value=''>...</option>
										<option value='F'";if("F"==$registro['gen']){$texto.=" selected";}$texto.=">Femenino</option>
										<option value='M'";if("M"==$registro['gen']){$texto.=" selected";}$texto.=">Masculino</option>
									</select>";
								}
							$texto.="			        
						    </li>
							<li>
						        <label for='txtfec_nac'>Fecha de Nacimiento:</label>";
		if ($_SESSION['inscripcion']=="1") {
			$texto.="			<input type='date' id='txtfec_nac' name='txtfec_nac' value='{$registro['fec_nac']}' ".$requerido." ".$solo_lectura;if($_SESSION["eda_ins"]=="1"){$texto.=" onBlur='calcular_edad_ins()'";}$texto.="/>";
		}else{
			$texto.="			<input type='date' id='txtfec_nac' name='txtfec_nac' value='{$registro['fec_nac']}' ".$requerido." ".$solo_lectura."/>";			
		}
		$texto.="		    </li>
							<li>
						    	<label for='txtcol_nac'>Lugar de Nacimiento:</label>";
						    	
						    	if($solo_lectura==" readonly"){
						    		switch ($registro['col_nac']) {
						    			case '-1':
						    				$texto.="<input type='hidden' name='txtcol_nac' id='txtcol_nac' value='-1'>";
						    				$texto.="<input type='text' name='txtcol_nac2' id='txtcol_nac2' value='(NO/APLICA)' readonly>";
						    				break;
						    			case '1':
						    				$texto.="<input type='hidden' name='txtcol_nac' id='txtcol_nac' value='1'>";
						    				$texto.="<input type='text' name='txtcol_nac2' id='txtcol_nac2' value='Colombia' readonly>";
						    				break;
						    			case '2':
						    				$texto.="<input type='hidden' name='txtcol_nac' id='txtcol_nac' value='2'>";
						    				$texto.="<input type='text' name='txtcol_nac2' id='txtcol_nac2' value='Otro' readonly>";
						    				break;
						    		}
						    	}else{
						    		$origen="txtcol_nac";
							    	$destino1='txtdep_nac';
							    	$destino2='txtciu_nac';
									$texto.="
									 		<select name='txtcol_nac' id='txtcol_nac' onChange='cargaDepartamentos(&quot;$origen&quot;,&quot;$destino1&quot;,&quot;$destino2&quot;,&quot;$requerido&quot;)' required>
											  <option value=''>...</option>
											  <option value='-1'";if($registro['col_nac']=='-1'){$texto.=" selected";}$texto.=">(NO/APLICA)</option>
											  <option value='1'";if($registro['col_nac']=='1'){$texto.=" selected";}$texto.=">Colombia</option>
											  <option value='2'";if($registro['col_nac']=='2'){$texto.=" selected";}$texto.=">Otro</option>
											</select>";
								}
							$texto.="
					        </li>
							<li>
						    	<label for='txtdep_nac'></label>";
					    		if($solo_lectura==" readonly"){
					    			if($registro['col_nac']=='-1'){
					    				$texto.="<input type='hidden' name='txtdep_nac' id='txtdep_nac' value='-1'>";
					    				$texto.="<input type='text' name='txtdep_nac2' id='txtdep_nac2' value='(NO/APLICA)' readonly>";
					    			}else{
					    				if($registro['col_nac']=='2'){
					    					$texto.="<input type='hidden' name='txtdep_nac' id='txtdep_nac' value='{$registro['otr_nac']}'>";
						    				$texto.="<input type='text' name='txtdep_nac2' id='txtdep_nac2' value='{$registro['otr_nac']}' readonly>";
						    			}else{
						    				$obj_bd2->bd_consultar("SELECT cod, des FROM m23t where cod='{$registro['dep_nac']}' order by des");
											if ($obj_bd2->numregistros > 0){
												$registro2 = $obj_bd2->bd_extraer();
												$cod=$registro2["cod"];
												$des=$registro2["des"];
												$texto.="<input type='hidden' name='txtdep_nac' id='txtdep_nac' value='{$cod}'>";
												$texto.="<input type='text' name='txtdep_nac2' id='txtdep_nac2' value='{$des}' readonly>";
											}
						    			}
					    			}
					    		}else{
									$origen="txtdep_nac";
								    $destino='txtciu_nac';
									$texto.="<select name='txtdep_nac' id='txtdep_nac' onChange='cargaCiudades(&quot;$origen&quot;,&quot;$destino&quot;,&quot;$requerido&quot;)' required>";
									if($registro['col_nac']=='2'){
										$texto.="<option value='{$registro['otr_nac']}'>{$registro['otr_nac']}</option>";
									}else{
										if($registro['col_nac']=='-1'){
											$texto.="<option value='-1' selected>(NO/APLICA)</option>";
										}else{
											$texto.="<option value=''>...</option>";
											$obj_bd2->bd_consultar("SELECT cod, des FROM m23t order by des");
											if ($obj_bd2->numregistros > 0){
												$i=1;
												while ($i<=$obj_bd2->numregistros){
													$registro2 = $obj_bd2->bd_extraer();
													$cod=$registro2["cod"];
													$des=$registro2["des"];
													$texto.="<option value='$cod'";if($cod==$registro['dep_nac']){$texto.=" selected";}$texto.=">$des</option>";
													$i=$i+1;
												}
											}
										}
									}	
									$texto.="</select>";
								}
							
							$texto.="
					        </li>
					        <li>
						    	<label for='txtciu_nac'></label>";
						    	if($solo_lectura==" readonly"){
						    		if($registro['col_nac']=='-1'){
						    			$texto.="<input type='hidden' name='txtciu_nac' id='txtciu_nac' value='-1'>";
					    				$texto.="<input type='text' name='txtciu_nac2' id='txtciu_nac2' value='(NO/APLICA)' readonly>";
					    			}else{
					    				if($registro['col_nac']=='2'){
					    					$texto.="<input type='hidden' name='txtciu_nac' id='txtciu_nac' value='' readonly>";
					    					$texto.="<input type='text' name='txtciu_nac2' id='txtciu_nac2' value='(NO/APLICA)' readonly>";
					    				}else{
					    					$obj_bd2->bd_consultar("SELECT cod, des FROM m24t where (cod='{$registro['ciu_nac']}') order by des");
											if ($obj_bd2->numregistros > 0){
												$registro2 = $obj_bd2->bd_extraer();
												$cod=$registro2["cod"];
												$des=$registro2["des"];
												$texto.="<input type='hidden' name='txtciu_nac' id='txtciu_nac' value='$cod'>";
					    						$texto.="<input type='text' name='txtciu_nac2' id='txtciu_nac2' value='$des' readonly>";
											}
					    				}
					    			}
						    	}else{
									$texto.="<select name='txtciu_nac' id='txtciu_nac' ";if($registro['col_nac']!='2'){$texto.="required";}$texto.=$solo_lectura.">";
									if($registro['col_nac']=='-1'){
										$texto.="<option value='-1' selected>(NO/APLICA)</option>";
									}else{
										$texto.="<option value=''>...</option>";
										$obj_bd2 = new data ();
										$obj_bd2->bd_base_gen();
										$obj_bd2->bd_consultar("SELECT cod, des FROM m24t where (cod_dep='{$registro['dep_nac']}') order by des");
										if ($obj_bd2->numregistros > 0){
											$i=1;
											while ($i<=$obj_bd2->numregistros){
												$registro2 = $obj_bd2->bd_extraer();
												$cod=$registro2["cod"];
												$des=$registro2["des"];
												$texto.="<option value='$cod'";if($cod==$registro['ciu_nac']){$texto.=" selected";}$texto.=">$des</option>";
												$i=$i+1;
											}
										}
									}
									$texto.="</select>";
								}
							$texto.="
					    </li>";
		if ($_SESSION['inscripcion']!="1") {
			if($id!=""){
				$texto.="<li>
					        <label for='txtedad'>Edad:</label>
					        <input type='text' id='txtedad' name='txtedad' value='{$obj_fun->tiempo_transcurrido($registro['fec_nac'],$fec)}' readonly/>
						</li>";
			}
		}
		$texto.="		<li>
						        <label for='txtgru_etn'>Grupo Étnico:</label>
						        <select name='txtgru_etn' id='txtgru_etn'".$requerido.">
						        	<option value=''";if($registro['gru_etn']==''){$texto.=" selected";}$texto.=">Seleccione una opción ...</option>
						        	<option value='0'";if($registro['gru_etn']=='0'){$texto.=" selected";}$texto.=">Ninguno</option>
						        	<option value='1'";if($registro['gru_etn']=='1'){$texto.=" selected";}$texto.=">Indígenas</option>
						        	<option value='2'";if($registro['gru_etn']=='2'){$texto.=" selected";}$texto.=">Rom (gitano)</option>
						        	<option value='3'";if($registro['gru_etn']=='3'){$texto.=" selected";}$texto.=">Negro, mulato, afrocolombiano o afrodescendiente</option>
						        	<option value='4'";if($registro['gru_etn']=='4'){$texto.=" selected";}$texto.=">Raizal del Archipiélago de San Andrés, Providencia y Santa Catalina</option>
						        	<option value='5'";if($registro['gru_etn']=='5'){$texto.=" selected";}$texto.=">Palenquero de San Basilio</option>
						        </select>
						</li>
						<li>
					        <label for='txtcel_est'>Celular Estudiante:</label>
					        <input type='text' id='txtcel_est' name='txtcel_est' placeholder='Si no tiene teléfono celular digite: No Aplica o No Reporta'  title='Celular del estudiante' value='{$registro['cel_est']}'".$requerido."/>
					    </li>
						<li>
					        <label for='txtcor_est'>Email Estudiante:</label>
					        <input type='email' id='txtcor_est' name='txtcor_est' placeholder='Si no tiene Email deje este campo vacío'  title='Correo Electrónico del estudiante' value='{$registro['cor_est']}'/>
					    </li>
					    <li>
					        <label for='txtcol_ant'>Colegio de Procedencia:</label>
					        <input type='text' id='txtcol_ant' name='txtcol_ant' value='{$registro['col_ant']}'".$requerido." ";if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" readonly";}}$texto.="/>
					    </li>
						<li>
					        <label for='txtgra_ant'>Grado de Procedencia:</label>";
				if($solo_lectura==" readonly"){
					   			$texto.="<input type='text' name='txtgra_ant' id='txtgra_ant' value='{$registro['gra_ant']}' readonly>";
				}else{
					$texto.="
					        <select name='txtgra_ant' id='txtgra_ant' onChange='Agregar_opcion_select(this.id)'".$requerido." ";if($_SESSION['act_dat']==''){$texto.=" readonly";}$texto.=">
								  <option value=''>...</option>
								  <option value='Caminadores'";if('Caminadores'==$registro['gra_ant']){$texto.=" selected";}$texto.=">Caminadores</option>
								  <option value='Párvulos'";if('Párvulos'==$registro['gra_ant']){$texto.=" selected";}$texto.=">Párvulos</option>
								  <option value='Pre-Jardín'";if('Pre-Jardín'==$registro['gra_ant']){$texto.=" selected";}$texto.=">Pre-Jardín</option>
								  <option value='Jardín'";if('Jardín'==$registro['gra_ant']){$texto.=" selected";}$texto.=">Jardín</option>
								  <option value='Transición'";if('Transición'==$registro['gra_ant']){$texto.=" selected";}$texto.=">Transición</option>";
						for($i=1;$i<=11;$i++){
							$texto.="<option value='$i'";if($i==$registro['gra_ant']){$texto.=" selected";}$texto.=">$i °</option>";
						}
						$texto.="
							</select>";
				}
				$texto.="	    
						</li>
						
						<li>
					    	<label for='txtcol_col_ant'>Ciudad de Procedencia:</label>";
					    	$origen="txtcol_col_ant";
					    	$destino1='txtdep_col_ant';
					    	$destino2='txtciu_col_ant';

					 $texto.="
					 		<select name='txtcol_col_ant' id='txtcol_col_ant' onChange='cargaDepartamentos(&quot;$origen&quot;,&quot;$destino1&quot;,&quot;$destino2&quot;,&quot;$requerido&quot;)'".$requerido." ";if($_SESSION['act_dat']==''){$texto.=" readonly";}$texto.=">
							  <option value=''>...</option>
							  <option value='-1'";if($registro['col_col_ant']=='-1'){$texto.=" selected";}$texto.=">(NO/APLICA)</option>
							  <option value='1'";if($registro['col_col_ant']=='1'){$texto.=" selected";}$texto.=">Colombia</option>
							  <option value='2'";if($registro['col_col_ant']=='2'){$texto.=" selected";}$texto.=">Otro</option>
							</select>
				       	</li>
						<li>
					    	<label for='txtdep_col_ant'></label>";
			    	$origen="txtdep_col_ant";
			    	$destino='txtciu_col_ant';
					$texto.="<select name='txtdep_col_ant' id='txtdep_col_ant' onChange='cargaCiudades(&quot;$origen&quot;,&quot;$destino&quot;,&quot;$requerido&quot;)'".$requerido." ";if($_SESSION['act_dat']==''){$texto.=" readonly";}$texto.=">
								  ";
					if($registro['col_col_ant']=='2'){
						$texto.="<option value='{$registro['otr_col_ant']}'>{$registro['otr_col_ant']}</option>";
					}else{
						
						if($registro['col_col_ant']=='-1'){
							$texto.="<option value='-1' selected>(NO/APLICA)</option>";
						}else{
							$texto.="<option value=''>...</option>";
							$obj_bd2 = new data ();
							$obj_bd2->bd_base_gen();
							$obj_bd2->bd_consultar("SELECT cod, des FROM m23t order by des");
							if ($obj_bd2->numregistros > 0){
								$i=1;
								while ($i<=$obj_bd2->numregistros){
									$registro2 = $obj_bd2->bd_extraer();
									$cod=$registro2["cod"];
									$des=$registro2["des"];
									$texto.="<option value='$cod'";if($cod==$registro['dep_col_ant']){$texto.=" selected";}$texto.=">$des</option>";
									$i=$i+1;
								}
							}
						}
					}
					$texto.="</select>
				       </li>
				       <li>
					    	<label for='txtciu_col_ant'></label>
					    	<select name='txtciu_col_ant' id='txtciu_col_ant'  ";if($registro['col_col_ant']!='2'){$texto.=$requerido;}$texto.=" ";if($_SESSION['act_dat']==''){$texto.=" readonly";}$texto.=">
								  ";
					if($registro['col_col_ant']=='-1'){
						$texto.="<option value='-1' selected>(NO/APLICA)</option>";
					}else{
						$texto.="<option value=''>...</option>";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base_gen();
						$obj_bd2->bd_consultar("SELECT cod, des FROM m24t where (cod_dep='{$registro['dep_col_ant']}') order by des");
						if ($obj_bd2->numregistros > 0){
							$i=1;
							while ($i<=$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();
								$cod=$registro2["cod"];
								$des=$registro2["des"];
								$texto.="<option value='$cod'";if($cod==$registro['ciu_col_ant']){$texto.=" selected";}$texto.=">$des</option>";
								$i=$i+1;
							}
						}
					}
					$texto.="</select>
				       	</li>
						<li id='lipos_her' style='display: none;'>
					    	<label for='txtpos_her'>¿Hermano en la Institución?:</label>
					    	<select id='txtpos_her' name='txtpos_her' onChange='buscar_datos_hermano(this.id,&quot;$requerido&quot;)'>

					    	</select>
						</li>
						<li>
						        <label for='txtest'>Estrato:</label>
						        <select name='txtest' id='txtest'".$requerido.">";
						        for($e=1;$e<=6;$e++){
									$texto.="<option value='$e'";if($e==$registro['est']){$texto.=" selected";}$texto.=">$e</option>";
								}
		$texto.="				</select>
						</li>
						       
						<li>
					        <label for='txtdir'>Dirección:</label>
					        <input type='text' id='txtdir' name='txtdir' value='{$registro['dir']}'".$requerido."/>
				        </li>
				        <li>
					        <label for='txtbar'>Barrio/Sector:</label>
					        <input type='text' id='txtbar' name='txtbar' value='{$registro['bar']}'".$requerido."/>
				        </li>
						<li>
						    	<label for='txtcol_dir'>Ubicaci&oacute;n</label>";
						    	$origen="txtcol_dir";
						    	$destino1='txtdep_dir';
						    	$destino2='txtciu_dir';

						 $texto.="
						 		<select name='txtcol_dir' id='txtcol_dir' onChange='cargaDepartamentos(&quot;$origen&quot;,&quot;$destino1&quot;,&quot;$destino2&quot;,&quot;$requerido&quot;)'".$requerido.">
								  <option value=''>...</option>
								  <option value='-1'";if($registro['col_dir']=='-1'){$texto.=" selected";}$texto.=">(NO/APLICA)</option>
								  <option value='1'";if($registro['col_dir']=='1'){$texto.=" selected";}$texto.=">Colombia</option>
								  <option value='2'";if($registro['col_dir']=='2'){$texto.=" selected";}$texto.=">Otro</option>
								</select>
					       </li>
							<li>
							    <label for='txtdep_dir'></label>";
				    	$origen="txtdep_dir";
				    	$destino='txtciu_dir';
						$texto.="<select name='txtdep_dir' id='txtdep_dir' onChange='cargaCiudades(&quot;$origen&quot;,&quot;$destino&quot;,&quot;$requerido&quot;)'".$requerido.">
									  ";
						if($registro['col_dir']=='2'){
							$texto.="<option value='{$registro['otr_dir']}'>{$registro['otr_dir']}</option>";
						}else{
							
							if($registro['col_dir']=='-1'){
								$texto.="<option value='-1' selected>(NO/APLICA)</option>";
							}else{
								$texto.="<option value=''>...</option>";
								$obj_bd2 = new data ();
								$obj_bd2->bd_base_gen();
								$obj_bd2->bd_consultar("SELECT cod, des FROM m23t order by des");
								if ($obj_bd2->numregistros > 0){
									$i=1;
									while ($i<=$obj_bd2->numregistros){
										$registro2 = $obj_bd2->bd_extraer();
										$cod=$registro2["cod"];
										$des=$registro2["des"];
										$texto.="<option value='$cod'";if($cod==$registro['dep_dir']){$texto.=" selected";}$texto.=">$des</option>";
										$i=$i+1;
									}
								}
							}
						}
						$texto.="</select>
					       </li>
					       <li>
						    	<label for='txtciu_dir'></label>
						    	<select name='txtciu_dir' id='txtciu_dir' ";if($registro['col_dir']!='2'){$texto.=$requerido;}$texto.=">
									  ";
						if($registro['col_dir']=='-1'){
							$texto.="<option value='-1' selected>(NO/APLICA)</option>";
						}else{
							$texto.="<option value=''>...</option>";
							$obj_bd2 = new data ();
							$obj_bd2->bd_base_gen();
							$obj_bd2->bd_consultar("SELECT cod, des FROM m24t where (cod_dep='{$registro['dep_dir']}') order by des");
							if ($obj_bd2->numregistros > 0){
								$i=1;
								while ($i<=$obj_bd2->numregistros){
									$registro2 = $obj_bd2->bd_extraer();
									$cod=$registro2["cod"];
									$des=$registro2["des"];
									$texto.="<option value='$cod'";if($cod==$registro['ciu_dir']){$texto.=" selected";}$texto.=">$des</option>";
									$i=$i+1;
								}
							}
						}
						$texto.="</select>
					        </li>
					        <li>
						        <label for='txttip_viv'>Tipo de Vivienda:</label>
						        <select name='txttip_viv' id='txttip_viv'".$requerido.">
						        	<option value=''";if($registro['tip_viv']==''){$texto.=" selected";}$texto.=">Seleccione una opción ...</option>
						        	<option value='0'";if($registro['tip_viv']=='0'){$texto.=" selected";}$texto.=">Apartamento</option>
						        	<option value='1'";if($registro['tip_viv']=='1'){$texto.=" selected";}$texto.=">Casa</option>
						        </select>
							</li>
							<li>
						        <label for='txttip_viv2'></label>
						        <select name='txttip_viv2' id='txttip_viv2'".$requerido.">
						        	<option value=''";if($registro['tip_viv2']==''){$texto.=" selected";}$texto.=">Seleccione una opción ...</option>
						        	<option value='0'";if($registro['tip_viv2']=='0'){$texto.=" selected";}$texto.=">Arrendado(a)</option>
						        	<option value='1'";if($registro['tip_viv2']=='1'){$texto.=" selected";}$texto.=">Propio(a)</option>
						        </select>
							</li>
							<li>
						        <label for='txttel'>Teléfono Fijo:</label>
						        <input type='text' id='txttel' name='txttel' placeholder='Si no tiene teléfono fijo digite: No Aplica o No Reporta' value='{$registro['tel']}'".$requerido."/>
						    </li>";

						if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')){
							$texto.="
							<li>
						        <label for='txtobs'>Observación:</label>
						        <input type='text' id='txtobs' name='txtobs' value='{$registro['obs']}'".$solo_lectura."/>
						    </li>";
						}
						if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')||($_SESSION['org_adm']=='1')){
							if ($registro['fec_ing'] != ""){
						    $texto.="
						    <li>
						        <label for='txtfec_ing'>Fecha de Ingreso:</label>
						        <input type='date' id='txtfec_ing' name='txtfec_ing' value='{$registro['fec_ing']}' readonly/>
						       </li>";
							}
							if ($registro['fec_adm'] != ""){
						    $texto.="
						    <li>
						        <label for='fec_adm'>Fecha de Admisión / Inadmisión:</label>
						        <input type='date' id='fec_adm' name='fec_adm' value='{$registro['fec_adm']}' readonly/>
						    </li>";
							}
							if ($registro['fec_mat'] != ""){
						   	$texto.="
						    <li>
						        <label for='txtfec_mat'>Fecha de Matrícula:</label>
						        <input type='date' id='txtfec_mat' name='txtfec_mat' value='{$registro['fec_mat']}' readonly/>
						    </li>
						    ";
							}
						}
						if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')){
							$texto.="
							<li>
						        <label for='txtfol_mat'>Folio de Matrícula:</label>
						        <input type='number' id='txtfol_mat' name='txtfol_mat' value='{$registro['fol_mat']}' readonly/>
						    </li>
						    <li>
						        <label for='txtobs_ret'>Observación de Retiro:</label>
						        <input type='text' id='txtobs_ret' name='txtobs_ret' value='{$registro['obs_ret']}'".$solo_lectura."/>
						    </li>
						    <li>
						    	<label for='txtper_pro_ant'>Período Promoción Anticipada:</label>
						    	<select name='txtper_pro_ant' id='txtper_pro_ant'>
								  <option value='0'";if($registro['per_pro_ant']=='0'){$texto.=" selected";}$texto.=">Ninguno</option>
								  <option value='1'";if($registro['per_pro_ant']=='1'){$texto.=" selected";}$texto.=">1º</option>
								  <option value='2'";if($registro['per_pro_ant']=='2'){$texto.=" selected";}$texto.=">2º</option>
								  <option value='3'";if($registro['per_pro_ant']=='3'){$texto.=" selected";}$texto.=">3º</option>
								</select>
					       	</li>
							<li>
						        <label for='txtres_pro_ant'>Resolución Promoción Anticipada:</label>
						        <input type='text' id='txtres_pro_ant' name='txtres_pro_ant' value='{$registro['res_pro_ant']}'".$solo_lectura."/>
						    </li>";
						}
						if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')||($_SESSION['org_adm']=='1')){
							$texto.="
						    <li>
						        <label for='txtnue'>Estudiante Nuevo en el año lectivo:</label>
						        <input type='checkbox' id='txtnue' name='txtnue' value='1'";if($registro['nue']=="1"){$texto.=" checked";}$texto.=" /><label for='txtnue' id='lbltxtnue' title='¿El Estudiante es nuevo?'><span></span></label>
					        </li>";
						}
						$texto.="
							<li><br></li>
							<li>
								<button type='submit' id='btnenviar' class='bot_for' title=''>Siguiente >></button>
							</li>
						</ul>
					</form>
				</div>";
		$carpeta="img/fotos_".$_SESSION['ie']."/";
		$archivo=$codigo.".JPG";
		if(!file_exists($carpeta.$archivo)){
			$archivo=$codigo.".jpg";
			if(!file_exists($carpeta.$archivo)){
				$carpeta="img/";
				$archivo="sin_foto.jpg";
			}
		}
		$texto.="<div id='foto_formulario'>
					<div id='foto' style='position:relative'> 
						<img src='".$carpeta.$archivo."?".filemtime($carpeta.$archivo)."' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
					";
		if($registro['mat']==''){
			if($registro['can']==''){
				if($registro['nue']=='1'){
					$texto.="	<div style='position:absolute; top:120; left:0;'>
										<img src='".'img/sin_matricular.png'."?".filemtime('img/sin_matricular.png')."' width='100%' />
								</div>
							</div>";
				}else{
					$texto.="	<div style='position:absolute; top:120; left:0;'>
											<img src='".'img/sin_matricular.png'."?".filemtime('img/sin_matricular.png')."' title='".$carpeta.'sin_matricular.png'."?".filemtime($carpeta.'sin_matricular.png')."' width='100%' />
									</div>
								</div>";
				}
			}
		}else{
			if($registro['can']=='1'){
				$fecha_can="Canceló el ".date("d",strtotime($registro['fec_can']))." de ".$obj_fun->mes_texto(date("m",strtotime($registro['fec_can'])))." de ".date("Y",strtotime($registro['fec_can']));
				$texto.="	<div style='position:absolute; top:120; left:0;'>
								<img src='img/cancelado.png' width='100%' />
							</div>
						</div>
						<div id='fecha_cancelacion' style='position:relative; bgcolor: #FF8A8A; color:#000000;'>
							$fecha_can
						</div>
						";
			}
		}
		$texto.="</div>";
		return $texto;		
	}

	function secretaria_estudiantes_formulario_guardar1($portal)
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		if($_SESSION['categoria']=='familia'){$ano=$_SESSION['ano_mat'];}
		if($_SESSION['inscripcion']=='1'){$ano=$_SESSION['ano_ins'];}
		if(isset($_SESSION['separar_cupo'])){if($_SESSION['separar_cupo']=='1'){$ano=$_SESSION['ano_lec'];}}	

		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		
		$obj_fun= new functions();
		$id=$_REQUEST['id'];

		$cod_est=trim($_POST['txtcod_est']);
		$ape_est=trim($_POST['txtape_est']);
		$nom_est=trim($_POST['txtnom_est']);

		switch ($_SESSION['dat_est_may']) {
			case '1':
				$ape_est = mb_convert_case($ape_est, MB_CASE_TITLE, "UTF-8");
				$nom_est = mb_convert_case($nom_est, MB_CASE_TITLE, "UTF-8");
				break;
			case '2':
				$ape_est = strtoupper(strtr($ape_est, LATIN1_LC_CHARS, LATIN1_UC_CHARS));
				$nom_est = strtoupper(strtr($nom_est, LATIN1_LC_CHARS, LATIN1_UC_CHARS));
				break;
		}
		if($_SESSION['inscripcion']=='1'){
			$obj_bd = new data ();
			$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
			$obj_bd->bd_consultar("Select * from m03t where (niv='".$_POST['txtgru']."') order by gru");				
			if ($obj_bd->numregistros>0)
			{
				$regi_gru=$obj_bd->bd_extraer();
				$gru=$regi_gru['gru'];
			}
		}else{
			$gru=trim($_POST['txtgru']);			
		}
		$mat_gru=explode("-",$gru);
		$niv=$mat_gru[0];
		$tip_doc=trim($_POST['txttip_doc']);
		$fec_exp_doc=trim($_POST['txtfec_exp_doc']);
		$num_doc=trim($_POST['txtnum_doc']);
		$num_doc = str_replace(".", "", $num_doc);
		$num_doc = str_replace(",", "", $num_doc);
		$num_doc = str_replace("-", "", $num_doc);
		$col_doc=trim($_POST['txtcol_doc']);
		$dep_doc=trim($_POST['txtdep_doc']);
		$ciu_doc=trim($_POST['txtciu_doc']);
		if($col_doc=='-1'){
			$dep_doc="-1";
			$ciu_doc="-1";
			$otr_doc="";
		}else{
			if($col_doc=='2'){
				$otr_doc=trim($_POST['txtdep_doc']);
				$dep_doc="-1";
				$ciu_doc="-1";
			}
		}
		$gen=trim($_POST['txtgen']);
		$fec_nac=trim($_POST['txtfec_nac']);
		$col_nac=trim($_POST['txtcol_nac']);
		$dep_nac=trim($_POST['txtdep_nac']);
		$ciu_nac=trim($_POST['txtciu_nac']);
		if($col_nac=='-1'){
			$otr_nac="";
			$dep_nac="-1";
			$ciu_nac="-1";
		}else{
			if($col_nac=='2'){
				$otr_nac=trim($_POST['txtdep_nac']);
				$dep_nac="-1";
				$ciu_nac="-1";
			}
		}
		$est=trim($_POST['txtest']);
		$gru_etn=trim($_POST['txtgru_etn']);
		$dir=trim($_POST['txtdir']);
		$bar=trim($_POST['txtbar']);
		$col_dir=trim($_POST['txtcol_dir']);
		$dep_dir=trim($_POST['txtdep_dir']);
		$ciu_dir=trim($_POST['txtciu_dir']);
		if($col_dir=='-1'){
			$otr_dir="";
			$dep_dir="-1";
			$ciu_dir="-1";
		}else{
			if($col_dir=='2'){
				$otr_dir=trim($_POST['txtdep_dir']);
				$dep_dir="-1";
				$ciu_dir="-1";
			}
		}
		$tip_viv=trim($_POST['txttip_viv']);
		$tip_viv2=trim($_POST['txttip_viv2']);
		$tel=trim($_POST['txttel']);
		$cel_est=trim($_POST['txtcel_est']);
		$cor_est=trim($_POST['txtcor_est']);
		$gra_ant=trim($_POST['txtgra_ant']);
		$col_ant=trim($_POST['txtcol_ant']);
		$col_col_ant=trim($_POST['txtcol_col_ant']);
		$dep_col_ant=trim($_POST['txtdep_col_ant']);
		$dep_col_ant=trim($_POST['txtdep_col_ant']);
		$ciu_col_ant=trim($_POST['txtciu_col_ant']);
		if($col_col_ant=='-1'){
			$otr_col_ant="";
			$dep_col_ant="-1";
			$ciu_col_ant="-1";
		}else{
			if($col_col_ant=='2'){
				$otr_col_ant=trim($_POST['txtdep_col_ant']);
				$dep_col_ant="-1";
				$ciu_col_ant="-1";
			}
		}
		
		$obs=trim($_POST['txtobs']);
		$fol_mat=trim($_POST['txtfol_mat']);
		$obs_ret=trim($_POST['txtobs_ret']);
		$per_pro_ant=trim($_POST['txtper_pro_ant']);
		$res_pro_ant=trim($_POST['txtres_pro_ant']);
		if(($_SESSION['inscripcion']=='1')){
			$nue = '1';
		}else{
			$nue = $_POST['txtnue'];
		}

		//print "categoria : ".$_SESSION['categoria'].", tipo : ".$_SESSION['tip']." coo : ".$_SESSION['coo'].", inscripcion : ".$_SESSION['inscripcion'];

		if((($_SESSION['categoria']=="empleados")and(($_SESSION['tip']=='0')||($_SESSION['tip']=='17')))||($_SESSION['coo']=='1')||($_SESSION['inscripcion']=='1')){
			if($id==""){
				buscar_ultimo_codigo:				
				//primero miramos que el número de documento no venga vacío
	            $codigo="";
	            if($num_doc!=""){
	            	//Se mira si el año de inscripción es igual al año actual, entonces buscamos en este y en el anterior
	            	if($_SESSION['ano_ins']==$_SESSION['ano_lec']){
	            		$ano=$_SESSION['ano_ins'];
						$obj_bd = new data ();
						$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
						$obj_bd->bd_consultar("Select cod_est from m10t where (num_doc='".$num_doc."')");				
						if ($obj_bd->numregistros>0){
							$registro = $obj_bd->bd_extraer();
							$codigo=$registro['cod_est'];
						}else{
							//se busca en el año anterior
							$ano--;
							$obj_bd = new data ();
							$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
							$obj_bd->bd_consultar("Select cod_est from m10t where (num_doc='".$num_doc."')");				
							if ($obj_bd->numregistros>0){
								$registro = $obj_bd->bd_extraer();
								$codigo=$registro['cod_est'];
							}
						}
	            	}elseif($_SESSION['ano_ins']>$_SESSION['ano_lec']){
	            		//se busca el código en el año de inscripción, luego en este y luego en el anterior
	            		$ano=$_SESSION['ano_ins'];
						$obj_bd = new data ();
						$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
						$obj_bd->bd_consultar("Select cod_est from m10t where (num_doc='".$num_doc."')");				
						if ($obj_bd->numregistros>0){
							$registro = $obj_bd->bd_extraer();
							$codigo=$registro['cod_est'];
						}else{
							//se busca en el año actual
							$ano--;
							$obj_bd = new data ();
							$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
							$obj_bd->bd_consultar("Select cod_est from m10t where (num_doc='".$num_doc."')");				
							if ($obj_bd->numregistros>0){
								$registro = $obj_bd->bd_extraer();
								$codigo=$registro['cod_est'];
							}else{
								//se busca en el año anterior
								$ano--;
								$obj_bd = new data ();
								$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
								$obj_bd->bd_consultar("Select cod_est from m10t where (num_doc='".$num_doc."')");				
								if ($obj_bd->numregistros>0){
									$registro = $obj_bd->bd_extraer();
									$codigo=$registro['cod_est'];
								}
							}
						}
	            	}
	            }
	            //si el código sigue vacío, entonces ahora si buscamos cual es el que sigue
	            if($codigo==""){
	            	$log = "_SESSION['cod_ano']=".$_SESSION['cod_ano']."\n";
	            	file_put_contents('log_.log', $log, FILE_APPEND);
	            	//si el código es por año, solo se debe buscar ese año y ya
	            	if($_SESSION['cod_ano']=="1"){
	            		//si el código es por año, solo se debe buscar ese año y ya
	            		if($_SESSION['inscripcion']=='1'){
	            			$ano=$_SESSION['ano_ins'];
	            		}else{
	            			$ano=$_SESSION['ano_lec'];
	            		}
						$obj_bd = new data ();
						$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
						$obj_bd->bd_consultar("Select cod_est from m10t order by cod_est DESC limit 1");				
						if ($obj_bd->numregistros==0){
							if(($_SESSION['num_dig_ano_cod']=="")||($_SESSION['num_dig_ano_cod']=="4")){
								$codigo = $ano."001";
							}else{
								$n_ano=substr($ano, strlen($ano)-$_SESSION['num_dig_ano_cod']);
								$codigo = $n_ano."001";
							}
						}else{
							$registro = $obj_bd->bd_extraer();
							$codigo=$registro['cod_est']+1;
						}
						$obj_bd->bd_consultar("Select cod_est from m10t_eli order by cod_est DESC LIMIT 1");
						if ($obj_bd->numregistros> 0){
							$registro = $obj_bd->bd_extraer();
							$codigo_eli=$registro['cod_est']+1;
							if($codigo_eli>$codigo){
								$codigo=$codigo_eli;								
							}						
						}
	            	}else{
	            		//en este caso el código es un consecutivo
	            		//Se mira si el año de inscripción es igual al año actual, entonces buscamos en este y en el anterior
	            		$ano=$_SESSION['ano_ins'];
						$obj_bd = new data ();
						$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
						$obj_bd->bd_consultar("Select cod_est from m10t order by cod_est DESC limit 1");				
						if ($obj_bd->numregistros==0){
							$codigo = "1";
						}else{
							$registro = $obj_bd->bd_extraer();
							$codigo=$registro['cod_est']+1;
						}
						$obj_bd->bd_consultar("Select cod_est from m10t_eli order by cod_est DESC LIMIT 1");
						if ($obj_bd->numregistros> 0){
							$registro = $obj_bd->bd_extraer();
							$codigo_eli=$registro['cod_est']+1;
							if($codigo_eli>$codigo){
								$codigo=$codigo_eli;								
							}						
						}
						$ano--;
						$obj_bd = new data ();
						$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
						$obj_bd->bd_consultar("Select cod_est from m10t order by cod_est DESC limit 1");				
						if ($obj_bd->numregistros>0){
							$registro = $obj_bd->bd_extraer();
							$codigo_ant=$registro['cod_est']+1;
							if($codigo_ant>$codigo){
								$codigo=$codigo_ant;								
							}
						}
						$obj_bd->bd_consultar("Select cod_est from m10t_eli order by cod_est DESC LIMIT 1");
						if ($obj_bd->numregistros> 0){
							$registro = $obj_bd->bd_extraer();
							$codigo_ant_eli=$registro['cod_est']+1;
							if($codigo_ant_eli>$codigo){
								$codigo=$codigo_ant_eli;								
							}						
						}
	            		if($_SESSION['ano_ins']>$_SESSION['ano_lec']){
		            		//se busca el código en el año de inscripción, luego en este y luego en el anterior
	            			$ano--;
							$obj_bd = new data ();
							$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
							$obj_bd->bd_consultar("Select cod_est from m10t order by cod_est DESC limit 1");				
							if ($obj_bd->numregistros>0){
								$registro = $obj_bd->bd_extraer();
								$codigo_ant=$registro['cod_est']+1;
								if($codigo_ant>$codigo){
									$codigo=$codigo_ant;								
								}
							}
							$obj_bd->bd_consultar("Select cod_est from m10t_eli order by cod_est DESC LIMIT 1");
							if ($obj_bd->numregistros> 0){
								$registro = $obj_bd->bd_extraer();
								$codigo_ant_eli=$registro['cod_est']+1;
								if($codigo_ant_eli>$codigo){
									$codigo=$codigo_ant_eli;								
								}						
							}
		            	}
	            	}
	            }

				$cod_est=$codigo;

				$ano=$_SESSION['ano_lec'];
				if($_SESSION['categoria']=='familia'){$ano=$_SESSION['ano_mat'];}
				if($_SESSION['inscripcion']=='1'){$ano=$_SESSION['ano_ins'];}
				if(isset($_SESSION['separar_cupo'])){if($_SESSION['separar_cupo']=='1'){$ano=$_SESSION['ano_lec'];}}

				$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
				$obj_bd->bd_consultar("Select * from m10t where (cod_est='".$cod_est."')");				
				if ($obj_bd->numregistros==0){
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);
					if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$_SESSION['ano_mat']);}
					$campos="cod_est, ape_est, nom_est, gru, niv, tip_doc, fec_exp_doc, num_doc, col_doc, dep_doc, ciu_doc, otr_doc, gen, col_nac, dep_nac, ciu_nac, otr_nac, fec_nac, est, dir, bar, col_dir, dep_dir, ciu_dir, otr_dir, tel, cel_est, cor_est, gra_ant, col_ant, col_col_ant, dep_col_ant, ciu_col_ant, otr_col_ant, fec_ing, nue, obs, fol_mat, obs_ret, gru_etn, tip_viv, tip_viv2, per_pro_ant, res_pro_ant";
					$valores="'$cod_est', '$ape_est', '$nom_est', '$gru', '$niv', '$tip_doc', '$fec_exp_doc', '$num_doc', '$col_doc', '$dep_doc', '$ciu_doc', '$otr_doc', '$gen', '$col_nac', '$dep_nac', '$ciu_nac', '$otr_nac', '$fec_nac', '$est', '$dir', '$bar', '$col_dir', '$dep_dir', '$ciu_dir', '$otr_dir', '$tel', '$cel_est', '$cor_est', '$gra_ant', '$col_ant', '$col_col_ant', '$dep_col_ant', '$ciu_col_ant', '$otr_col_ant', '$fec','$nue', '$obs', '$fol_mat', '$obs_ret', '$gru_etn', '$tip_viv', '$tip_viv2','$per_pro_ant','$res_pro_ant'";
					$obj_bd2->bd_insertar('m10t',$campos,$valores);

					$obj_bd2 = new data ();
					$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);
					$obj_bd2->bd_consultar("Select * from m10t where (cod_est='".$cod_est."')");				
					if ($obj_bd2->numregistros>0)
					{
						$registro=$obj_bd2->bd_extraer();
						$id=$registro['id'];
					}
					if($_POST['txtpos_her']!=''){
						for($j=11;$j<=14;$j++){
							$obj_bd2 = new data();
							$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);
							$obj_bd2->bd_campos("m".$j."t");
							$obj_bd2->bd_consultar("Select * from m".$j."t where (cod_est='".$_POST['txtpos_her']."')");				
							if ($obj_bd2->numregistros>0)
							{
								$registro=$obj_bd2->bd_extraer();
								$campos="";
								$valores="";
								for($k=0;$k<(count($obj_bd2->campos)-1);$k++){
									if($obj_bd2->campos[$k]!='id'){
										$campos.=$obj_bd2->campos[$k].",";
										if($obj_bd2->campos[$k]!='cod_est'){
											$valores.="'".$registro[$obj_bd2->campos[$k]]."',";	
										}else{
											$valores.="'".$cod_est."',";
										}
									}
								}
								$campos.=$obj_bd2->campos[$k];
								if($obj_bd2->campos[$k]!='cod_est'){
									$valores.="'".$registro[$obj_bd2->campos[$k]]."'";	
								}else{
									$valores.="'".$cod_est."'";
								}
								$obj_bd2->bd_insertar("m".$j."t",$campos,$valores);
							}else{
								$obj_bd2->bd_base($obj_bd2->bdatos_pacad.($ano-1));
								$log = "[".$fec.", ".$hor."] bdatos : ".$obj_bd2->bdatos." \n";
								file_put_contents('log_.log', $log, FILE_APPEND);
								$obj_bd2->bd_campos("m".$j."t");
								$obj_bd2->bd_consultar("Select * from m".$j."t where (cod_est='".$_POST['txtpos_her']."')");				
								if ($obj_bd2->numregistros>0)
								{
									$registro=$obj_bd2->bd_extraer();
									$campos="";
									$valores="";
									for($k=0;$k<(count($obj_bd2->campos)-1);$k++){
										if($obj_bd2->campos[$k]!='id'){
											$campos.=$obj_bd2->campos[$k].",";
											if($obj_bd2->campos[$k]!='cod_est'){
												$valores.="'".$registro[$obj_bd2->campos[$k]]."',";	
											}else{
												$valores.="'".$cod_est."',";
											}
										}
									}
									$campos.=$obj_bd2->campos[$k];
									if($obj_bd2->campos[$k]!='cod_est'){
										$valores.="'".$registro[$obj_bd2->campos[$k]]."'";	
									}else{
										$valores.="'".$cod_est."'";
									}
									$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);
									$obj_bd2->bd_insertar("m".$j."t",$campos,$valores);
								}
							}							
						}
						$j=17;
						$obj_bd2 = new data();
						$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);
						$obj_bd2->bd_campos("m".$j."t");
						$obj_bd2->bd_consultar("Select * from m".$j."t where (cod_est='".$cod_est."') and (cod_her='".$_POST['txtpos_her']."')");				
						if ($obj_bd2->numregistros==0)
						{
							$campos="cod_est, cod_her";
							$valores="'$cod_est', '".$_POST['txtpos_her']."'";
							$obj_bd2->bd_insertar("m".$j."t",$campos,$valores);

						}

						$obj_bd2->bd_consultar("Select * from m".$j."t where (cod_her='".$cod_est."') and (cod_est='".$_POST['txtpos_her']."')");				
						if ($obj_bd2->numregistros==0)
						{
							$campos="cod_her, cod_est";
							$valores="'$cod_est', '".$_POST['txtpos_her']."'";
							$obj_bd2->bd_insertar("m".$j."t",$campos,$valores);

						}

						$j=18;
						$obj_bd2 = new data();
						$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);
						$obj_bd2->bd_campos("m".$j."t");
						$obj_bd2->bd_consultar("Select * from m".$j."t where (cod_est='".$_POST['txtpos_her']."')");				
						if ($obj_bd2->numregistros>0)
						{
							$registro=$obj_bd2->bd_extraer();
							$campos="";
							$valores="";
							for($k=0;$k<(count($obj_bd2->campos)-1);$k++){
								if($obj_bd2->campos[$k]!='id'){
									$campos.=$obj_bd2->campos[$k].",";
									if($obj_bd2->campos[$k]!='cod_est'){
										$valores.="'".$registro[$obj_bd2->campos[$k]]."',";	
									}else{
										$valores.="'".$cod_est."',";
									}
								}
							}
							$campos.=$obj_bd2->campos[$k];
							if($obj_bd2->campos[$k]!='cod_est'){
								$valores.="'".$registro[$obj_bd2->campos[$k]]."'";	
							}else{
								$valores.="'".$cod_est."'";
							}
							$obj_bd2->bd_insertar("m".$j."t",$campos,$valores);
						}else{
							$obj_bd2->bd_base($obj_bd2->bdatos_pacad.($ano-1));
							$obj_bd2->bd_campos("m".$j."t");
							$obj_bd2->bd_consultar("Select * from m".$j."t where (cod_est='".$_POST['txtpos_her']."')");				
							if ($obj_bd2->numregistros>0)
							{
								$registro=$obj_bd2->bd_extraer();
								$campos="";
								$valores="";
								for($k=0;$k<(count($obj_bd2->campos)-1);$k++){
									if($obj_bd2->campos[$k]!='id'){
										$campos.=$obj_bd2->campos[$k].",";
										if($obj_bd2->campos[$k]!='cod_est'){
											$valores.="'".$registro[$obj_bd2->campos[$k]]."',";	
										}else{
											$valores.="'".$cod_est."',";
										}
									}
								}
								$campos.=$obj_bd2->campos[$k];
								if($obj_bd2->campos[$k]!='cod_est'){
									$valores.="'".$registro[$obj_bd2->campos[$k]]."'";	
								}else{
									$valores.="'".$cod_est."'";
								}
								$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);
								$obj_bd2->bd_insertar("m".$j."t",$campos,$valores);
							}
						}

					}


					if($_SESSION['inscripcion']=='1'){
						$pag=$obj_fun->encrypt('inscripciones_estudiantes_formulario2');
						$condicion="(cod_est='".$cod_est."') and (n_for<=1)";
						$valores="n_for='2'";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base($obj_bd->bdatos_pacad.$ano);
						$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);
					}else{
						$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario2');							
					}
					$opcion="2";
					print "<script>window.location='page.php?p=$pag&cp=$cod_est&op=$opcion&id=$id'</script>";
				}else{
					goto buscar_ultimo_codigo;
				}
			}else{
				$obj_bd = new data ();
				$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
				$obj_bd->bd_consultar("Select * from m10t where (cod_est='".$cod_est."')");				
				if ($obj_bd->numregistros>0)
				{
					$registro=$obj_bd->bd_extraer();
					$num_doc_ant=$registro['num_doc'];
					$gru_ant=$registro['gru'];
					
					if($num_doc!=""){
						if($num_doc_ant!=""){
							if($num_doc_ant!=$num_doc){
								$condicion="(ced='".$num_doc_ant."') and (ins='{$_SESSION['ie']}') and (cat='3')";
								$valores="ced='$num_doc'";
								$obj_bd2 = new data ();
								$obj_bd2->bd_base_gen();
								$obj_bd2->bd_modificar_cond('m07t', $valores, $condicion);
							}
						}
					}

					$obj_bd2 = new data ();
					$obj_bd2->bd_base($obj_bd->bdatos_pacad.$ano);
					
					$condicion="(cod_est='".$cod_est."')";
					$valores="ape_est='$ape_est', nom_est='$nom_est', gru='$gru', niv='$niv', tip_doc='$tip_doc', fec_exp_doc='$fec_exp_doc', num_doc='$num_doc', col_doc='$col_doc', dep_doc='$dep_doc', ciu_doc='$ciu_doc', otr_doc='$otr_doc', gen='$gen', col_nac='$col_nac', dep_nac='$dep_nac', ciu_nac='$ciu_nac', otr_nac='$otr_nac', fec_nac='$fec_nac', est='$est', dir='$dir', bar='$bar', col_dir='$col_dir', dep_dir='$dep_dir', ciu_dir='$ciu_dir', otr_dir='$otr_dir', tel='$tel', cel_est='$cel_est', cor_est='$cor_est', gra_ant='$gra_ant', col_ant='$col_ant', col_col_ant='$col_col_ant', dep_col_ant='$dep_col_ant', ciu_col_ant='$ciu_col_ant', otr_col_ant='$otr_col_ant', nue='$nue', obs='$obs', fol_mat='$fol_mat', obs_ret='$obs_ret', gru_etn='$gru_etn', tip_viv='$tip_viv', tip_viv2='$tip_viv2', per_pro_ant='$per_pro_ant', res_pro_ant='$res_pro_ant'";
					
					$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);

					if($gru_ant!=$gru){
						//hubo cambio de grupo y se cambian desde x>=per_act
						//tablas a actualizar m52t_x v08t v11t v16t_x v17t_x v19t v25t v29t_x v30t_x v48t v51t_x
						$per_act=$this->buscar_periodo();
						
						$condicion="(cod_est='".$cod_est."')";
						$valores="gru='$gru'";						
						$obj_bd2->bd_modificar_cond('v08t', $valores, $condicion);
						$obj_bd2->bd_modificar_cond('v19t', $valores, $condicion);
						$obj_bd2->bd_modificar_cond('v25t', $valores, $condicion);

						for ($i=$per_act;$i<=5;$i++){ 
							$obj_bd2->bd_modificar_cond('m52t_'.$i, $valores, $condicion);
							$obj_bd2->bd_modificar_cond('v16t_'.$i, $valores, $condicion);
							$obj_bd2->bd_modificar_cond('v17t_'.$i, $valores, $condicion);
							$obj_bd2->bd_modificar_cond('v29t_'.$i, $valores, $condicion);
							$obj_bd2->bd_modificar_cond('v30t_'.$i, $valores, $condicion);
							$obj_bd2->bd_modificar_cond('v51t_'.$i, $valores, $condicion);
						}
					}
				}else{
					$obj_bd2 = new data ();
					if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){$obj_bd2->bd_base($this->bdatos_pacad.$_SESSION['ano_mat']);}
					$campos="cod_est, ape_est, nom_est, gru, niv, tip_doc, fec_exp_doc, num_doc, col_doc, dep_doc, ciu_doc, otr_doc, gen, col_nac, dep_nac, ciu_nac, otr_nac, fec_nac, est, dir, bar, col_dir, dep_dir, ciu_dir, otr_dir, tel, cel_est, cor_est, gra_ant, col_ant, col_col_ant, dep_col_ant, ciu_col_ant, otr_col_ant, fec_ing, nue, obs, fol_mat, obs_ret, gru_etn, tip_viv, tip_viv2, per_pro_ant, res_pro_ant";
					$valores="'$cod_est', '$ape_est', '$nom_est', '$gru', '$niv', '$tip_doc', '$fec_exp_doc', '$num_doc', '$col_doc', '$dep_doc', '$ciu_doc', '$otr_doc', '$gen', '$col_nac', '$dep_nac', '$ciu_nac', '$otr_nac', '$fec_nac', '$est', '$dir', '$bar', '$col_dir', '$dep_dir', '$ciu_dir', '$otr_dir', '$tel', '$cel_est', '$cor_est', '$gra_ant', '$col_ant', '$col_col_ant', '$dep_col_ant', '$ciu_col_ant', '$otr_col_ant', '$fec','$nue', '$obs', '$fol_mat', '$obs_ret', '$gru_etn', '$tip_viv', '$tip_viv2', '$per_pro_ant', '$res_pro_ant'";
					$obj_bd2->bd_insertar('m10t',$campos,$valores);
				}
				if($_SESSION['inscripcion']=='1'){
					$pag=$obj_fun->encrypt('inscripciones_estudiantes_formulario2');
				}else{
					$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario2');
				}
				$opcion="2";
				print "<script>window.location='page.php?p=$pag&cp=$cod_est&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
			}
		}else{

			if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){
				$condicion="(cod_est='".$cod_est."')";
				$valores="gen='$gen', col_nac='$col_nac', dep_nac='$dep_nac', ciu_nac='$ciu_nac', otr_nac='$otr_nac', fec_nac='$fec_nac', est='$est', dir='$dir', bar='$bar', col_dir='$col_dir', dep_dir='$dep_dir', ciu_dir='$ciu_dir', otr_dir='$otr_dir', tel='$tel', cel_est='$cel_est', cor_est='$cor_est', gra_ant='$gra_ant', col_ant='$col_ant', col_col_ant='$col_col_ant', dep_col_ant='$dep_col_ant', ciu_col_ant='$ciu_col_ant', otr_col_ant='$otr_col_ant', gru_etn='$gru_etn', tip_viv='$tip_viv', tip_viv2='$tip_viv2'";
				$obj_bd2 = new data ();
				$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);
				$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);
				
				$condicion="(cod_est='".$cod_est."') and (n_for<=1)";
				$valores="n_for='2'";
				$obj_bd2 = new data ();
				$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);
				$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);
			}

			$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario2');
			$opcion="2";
			print "<script>window.location='page.php?p=$pag&cp=$cod_est&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
		}

	}

	function secretaria_estudiantes_formulario2($portal)
	{
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		$obj_fun= new functions();
		$texto.=$this->menu_secretaria_estudiantes_formulario($portal);

		@session_start();
		$ano=$_SESSION['ano_lec'];
		if($_SESSION['categoria']=='familia'){$ano=$_SESSION['ano_mat'];}
		if($_SESSION['inscripcion']=='1'){$ano=$_SESSION['ano_ins'];}
		if(isset($_SESSION['separar_cupo'])){if($_SESSION['separar_cupo']=='1'){$ano=$_SESSION['ano_lec'];}}	
		$requerido="";
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){
			$requerido="required";
		}
		$solo_lectura=" readonly";
		if((($_SESSION['categoria']=="empleados") and (($_SESSION['tip']=='0')||($_SESSION['tip']=='17')))||($_SESSION['coo']=='1')||($_SESSION['inscripcion']=='1')){
			$solo_lectura="";
		}
		$id=$_REQUEST['id'];
		$cp=$_REQUEST['cp'];
		$var_cp=explode(";",$cp);
		$niv_acad="";
		if($id!=""){
			$obj_bd = new data();
			$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
			$obj_bd->bd_consultar("Select * from m12t where (cod_est='".$var_cp[0]."')");
			if ($obj_bd->numregistros != 0){
				$registro = $obj_bd->bd_extraer();
				$niv_acad=$registro['niv_acad'];
			}
		}
		$obj_bd2 = new data ();
		$obj_bd2->bd_base_gen();
		
		$pag=$obj_fun->encrypt($portal."_estudiantes_formulario_guardar2");
		$pag1=$obj_fun->encrypt($portal."_estudiantes_formulario1");
		$opcion="1";
		$texto.="
		<form action='page.php?p=$pag&cp=$cp&id=$id&c=$codenc&n=$nomenc&g=$graenc' method='post' name='frmppff' style='box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);'>
			<div id='encabezado'><h2>Datos del Padre Año Lectivo $ano </h2></div>
			<div id='formulario' style='width:75%; display:inline-block;'>
				<ul>
					<li>
				        <label for='txtreg_pad'>Registrar Datos del Padre?:</label>";
			        if(($solo_lectura!="")&&($_SESSION['act_dat']=='')){
			    		$texto.="
			    		<select name='txtreg_pad' id='txtreg_pad' onChange='registrar_ppff(this.id)'>
							  <option value='".$registro['reg_pad']."' selected";if($registro['reg_pad']==""){$texto.=">Sí";}else{$texto.=">No";}$texto.="</option>	
						</select>";
			    	}else{
				        $texto.="
				        <select name='txtreg_pad' id='txtreg_pad' onChange='registrar_ppff(this.id)' autofocus>
							  <option value='' ";if($registro['reg_pad']==""){$texto.=" Selected";}$texto.=">Sí</option>
							  <option value='N' ";if($registro['reg_pad']=="N"){$texto.=" Selected";}$texto.=">No</option>	
						</select>";
					}	
		$texto.="	</li>
				</ul>
			</div>
			<div id='formulario' style='width:20%; display:inline-block;'>
			</div>";
		if($registro['reg_pad']==""){	
			$texto.="
			<div id='reg_ppff' style='display: block;'>";
		}else{
			$requerido="";
			$texto.="
			<div id='reg_ppff' style='display: none;'>";
		}
		$ver_ce="none";
		$ver_pai_cc="none";
		$ver_dep_cc="none";
		$ver_cc_otr="none";
		if($registro['tip_doc']=="CC"){
			if($registro['pai_exp']!="169"){
				$ver_pai_cc="block";
				$ver_cc_otr="block";
			}else{
				$ver_pai_cc="block";
				$ver_dep_cc="block";
			}
		}else{
			if($registro['tip_doc']==""){
				$ver_pai_cc="block";
				$ver_dep_cc="block";
			}else{
				$ver_ce="block";
			}
		}
		$texto.="
			<div id='formulario' style='width:75%; display:inline-block;'>
				<ul>
					<li>
				        <label for='txttip_doc'>Tipo de Documento:</label>
				        <select name='txttip_doc' id='txttip_doc' onChange='tipo_documento_ppfff(this.id,&quot;$requerido&quot;)'>
							  <option value='CC' ";if(($registro['tip_doc']=="CC")||($registro['tip_doc']=="")){$texto.=" Selected";}$texto.=">Cédula de Ciudadanía</option>
							  <option value='CE' ";if($registro['tip_doc']=="CE"){$texto.=" Selected";}$texto.=">Cédula de Extranjería</option>
							  <option value='PA' ";if($registro['tip_doc']=="PA"){$texto.=" Selected";}$texto.=">Pasaporte</option>
							  <option value='OT' ";if($registro['tip_doc']=="OT"){$texto.=" Selected";}$texto.=">Otro</option>	
						</select>
					</li>
					<li id='lifec_ven_doc' style='display: ".$ver_ce.";'>
				        <label for='txtfec_ven_doc'>Fecha de Vencimiento:</label>
				        <input type='date' id='txtfec_ven_doc' name='txtfec_ven_doc' value='{$registro['fec_ven_doc']}' ";if(($registro['tip_doc']=="CE")||($registro['tip_doc']=="PA")||($registro['tip_doc']=="OT")){$texto.=$requerido;}$texto.=" />
				    </li>
				    <li id='lipai_exp' style='display: ".$ver_ce.";'>
				    	<label for='txtpai_exp'>País de Origen</label>";
							$texto.="<select name='txtpai_exp' id='txtpai_exp' ";if(($registro['tip_doc']=="CE")||($registro['tip_doc']=="PA")||($registro['tip_doc']=="OT")){$texto.=$requerido;}$texto.=">";
							$texto.="	<option value='' selected>Seleccione un País...</option>";
							$obj_bd2 = new data ();
							$obj_bd2->bd_base_gen();
							$obj_bd2->bd_consultar("SELECT cod, des FROM m35t order by des");
							if ($obj_bd2->numregistros > 0){
								$i=1;
								while ($i<=$obj_bd2->numregistros){
									$registro2 = $obj_bd2->bd_extraer();
									$cod=$registro2["cod"];
									$des=$registro2["des"];
									$texto.="<option value='$cod'";if($cod==$registro['pai_exp']){$texto.=" selected";}$texto.=">$des</option>";
									$i=$i+1;
								}
							}
							
							$texto.="</select>";
						
						$texto.="
				    </li>
				    <li id='lipai_exp2' style='display: ".$ver_pai_cc.";'>
				    	<label for='txtpai_exp2'>Lugar de Expedición</label>";
						$texto.="<select name='txtpai_exp2' id='txtpai_exp2' onChange='seleccionar_pais_expedicion(this.id,&quot;$requerido&quot;)' ";if(($registro['tip_doc']=="CC")||($registro['tip_doc']=="")){if($ver_pai_cc=='block'){$texto.=$requerido;}}$texto.=">";
						$texto.="	<option value='' selected>Seleccione un País...</option>";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base_gen();
						$obj_bd2->bd_consultar("SELECT cod, des FROM m35t order by des");
						if ($obj_bd2->numregistros > 0){
							$i=1;
							while ($i<=$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();
								$cod=$registro2["cod"];
								$des=$registro2["des"];
								$texto.="<option value='$cod'";if($cod==$registro['pai_exp']){$texto.=" selected";}$texto.=">$des</option>";
								$i=$i+1;
							}
						}
						$texto.="</select>
				    </li>
				    <li id='lidep_exp' style='display: ".$ver_dep_cc.";'>
				    	<label for='txtdep_exp'></label>";
			    			$origen="txtdep_exp";
						    $destino='txtciu_exp';
						    $ref=1;
							$texto.="<select name='txtdep_exp' id='txtdep_exp' onChange='cargaCiudades(&quot;$origen&quot;,&quot;$destino&quot;,&quot;$requerido&quot;)' ";if(($registro['tip_doc']=="")||(($registro['tip_doc']=="CC")&&($registro['pai_exp']=='169'))){if($ver_dep_cc=='block'){$texto.=$requerido;}}$texto.=">";
							$texto.="	<option value=''>Seleccione un departamento...</option>";
							$obj_bd2->bd_consultar("SELECT cod, des FROM m23t order by des");
							if ($obj_bd2->numregistros > 0){
								$i=1;
								while ($i<=$obj_bd2->numregistros){
									$registro2 = $obj_bd2->bd_extraer();
									$cod=$registro2["cod"];
									$des=$registro2["des"];
									$texto.="<option value='$cod'";if($cod==$registro['dep_exp']){$texto.=" selected";}$texto.=">$des</option>";
									$i=$i+1;
								}
							}
							$texto.="</select>";
						
					$texto.="
			        </li>
			        <li id='liciu_exp' style='display: ".$ver_dep_cc.";'>
				    	<label for='txtciu_exp'></label>";
				    		$texto.="<select name='txtciu_exp' id='txtciu_exp' ";if(($registro['tip_doc']=="")||(($registro['tip_doc']=="CC")&&($registro['pai_exp']=='169'))){if($ver_dep_cc=='block'){$texto.=$requerido;}}$texto.=">";
							$texto.="	<option value=''>Seleccione una cuidad...</option>";
							$obj_bd2->bd_consultar("SELECT cod, des FROM m24t where (cod_dep='{$registro['dep_exp']}') order by des");
							if ($obj_bd2->numregistros > 0){
								$i=1;
								while ($i<=$obj_bd2->numregistros){
									$registro2 = $obj_bd2->bd_extraer();
									$cod=$registro2["cod"];
									$des=$registro2["des"];
									$texto.="<option value='$cod'";if($cod==$registro['ciu_exp']){$texto.=" selected";}$texto.=">$des</option>";
									$i=$i+1;
								}
							}
							$texto.="</select>";
						
					$texto.="
			       	</li>
			       	<li id='liotr_ciu_exp' style='display: ".$ver_cc_otr.";'>
				        <label for='txtotr_ciu_exp'>Ciudad de Expedición:</label>
				        <input type='text' id='txtotr_ciu_exp' name='txtotr_ciu_exp' value='{$registro['otr_ciu_exp']}' ";if(($registro['pai_exp']!="169")&&($registro['pai_exp']!="")){if($ver_cc_otr=='block'){$texto.=$requerido;}}$texto.=" />
			        </li>		
					<li>
				        <label for='txtced'>Número de Documento:</label>
				        <input type='text' id='txtced' name='txtced' onKeyDown='return solo_digitos(event)' value='{$registro['ced']}' ".$requerido." ";if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" readonly";}}$texto.="/>";
		if($registro['ced']!=""){
			$obj_bd2->bd_consultar("SELECT ced, nom_usu FROM m07t where (ins='".$_SESSION['ie']."') and (ced='{$registro['ced']}') and (cat='3')");				
			if ($obj_bd2->numregistros > 0){
				$reg_m07t = $obj_bd2->bd_extraer();
				$texto.="	<img src='img/chulito.png' width='20' height='20' title='Registrado, nombre de usuario: ".$obj_fun->decrypt($reg_m07t['nom_usu'])."'>";
			}
		}				        
		$texto.="   </li>";
		if((($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1'))&&($registro['ape1']=="")){
			$texto.="<li><br><br></li>
					<li>
				        <label style='width: 90%;text-align: center;'>Por favor separe el nombre y los apellidos.</label>
				    </li>";
		}		        
		$texto.="	<li>
				        <label for='txtnom'>Primer Nombre:</label>
				        <input type='text' id='txtnom' name='txtnom' value='{$registro['nom']}' ".$requerido." ";if($registro['ape1']!=""){if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" readonly";}}}$texto.="/>
			        </li>
					<li>
				        <label for='txtnom2'>Segundo Nombre:</label>
				        <input type='text' id='txtnom2' name='txtnom2' value='{$registro['nom2']}' ";if($registro['ape1']!=""){if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" readonly";}}}$texto.="/>
			        </li>						
			        <li>
				        <label for='txtape1'>Primer Apellido:</label>
				        <input type='text' id='txtape1' name='txtape1' value='{$registro['ape1']}' ".$requerido." ";if($registro['ape1']!=""){if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" readonly";}}}$texto.="/>
			        </li>						
			        <li>
				        <label for='txtape2'>Segundo Apellido:</label>
				        <input type='text' id='txtape2' name='txtape2' value='{$registro['ape2']}' ";if($registro['ape1']!=""){if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" readonly";}}}$texto.="/>
			        </li>				        
			        <li>
				        <label for='txtfec_nac'>Fecha de Nacimiento:</label>
				        <input type='date' id='txtfec_nac' name='txtfec_nac' value='{$registro['fec_nac']}' ".$requerido."/>
				    </li>
				    <li>
				        <label for='txtes_acu'>¿Es el Acudiente?:</label>
				        <input type='checkbox' id='txtes_acu' name='txtes_acu' title='¿Es el acudiente del estudiante?' value='S'";if($registro['es_acu']=="S"){$texto.=" checked";}$texto.=" /><label for='txtes_acu' id='lbltxtes_acu' title='¿Es el acudiente del estudiante?'><span></span></label>
			        </li>
					<li>
				        <label for='txtviv'>¿Vive con el Estudiante?:</label>
				        <input type='checkbox' id='txtviv' name='txtviv' title='¿Vive con el Estudiante?' onChange='vive_estudiante(this.id,&quot;$requerido&quot;)' value='S'";if($registro['viv']=="S"){$texto.=" checked";$ver_dir="none";}else{$ver_dir="block";}$texto.=" /><label for='txtviv' id='lbltxtviv' title='¿Vive con el Estudiante?'><span></span></label>
			        </li>
			        <li id='lipai_dir' style='display: ".$ver_dir.";'>
				    	<label for='txtpai_dir'>Lugar de Residencia</label>";
						$texto.="<select name='txtpai_dir' id='txtpai_dir' onChange='seleccionar_pais_residencia(this.id,&quot;$requerido&quot;)' ";if($registro['viv']!="S"){$texto.=$requerido;}$texto.=">";
						$texto.="	<option value='' selected>...</option>";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base_gen();
						$obj_bd2->bd_consultar("SELECT cod, des FROM m35t order by des");
						if ($obj_bd2->numregistros > 0){
							$i=1;
							while ($i<=$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();
								$cod=$registro2["cod"];
								$des=$registro2["des"];
								$texto.="<option value='$cod'";if($cod==$registro['pai_dir']){$texto.=" selected";}$texto.=">$des</option>";
								$i=$i+1;
							}
						}
						$texto.="</select>
				    </li>";
				    if(($registro['pai_dir']!='169')&&($registro['pai_dir']!='')){
				    	$texto.="<li id='lidep_dir' style='display: none;'>";
				    }else{
				    	$texto.="<li id='lidep_dir' style='display: ".$ver_dir.";'>";
				    }				    
				    $texto.="
				    	<label for='txtdep_dir'></label>";
						$origen="txtdep_dir";
					    $destino='txtciu_dir';
					    $ref=1;
						$texto.="<select name='txtdep_dir' id='txtdep_dir' onChange='cargaCiudades(&quot;$origen&quot;,&quot;$destino&quot;,&quot;$requerido&quot;)' ";if(($registro['viv']!="S")&&($registro['pai_dir']=='169')){$texto.=$requerido;}$texto.=">";
						$texto.="	<option value=''>...</option>";
						$obj_bd2->bd_consultar("SELECT cod, des FROM m23t order by des");
						if ($obj_bd2->numregistros > 0){
							$i=1;
							while ($i<=$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();
								$cod=$registro2["cod"];
								$des=$registro2["des"];
								$texto.="<option value='$cod'";if($cod==$registro['dep_dir']){$texto.=" selected";}$texto.=">$des</option>";
								$i=$i+1;
							}
						}
						$texto.="</select>
			        </li>";
				    if(($registro['pai_dir']!='169')&&($registro['pai_dir']!='')){
				    	$texto.="<li id='liciu_dir' style='display: none;'>";
				    }else{
				    	$texto.="<li id='liciu_dir' style='display: ".$ver_dir.";'>";
				    }				    
				    $texto.="
				    	<label for='txtciu_dir'></label>";
				    	$texto.="<select name='txtciu_dir' id='txtciu_dir' ";if(($registro['viv']!="S")&&($registro['pai_dir']=='169')){$texto.=$requerido;}$texto.=">";
						$texto.="	<option value=''>...</option>";
						$obj_bd2->bd_consultar("SELECT cod, des FROM m24t where (cod_dep='{$registro['dep_dir']}') order by des");
						if ($obj_bd2->numregistros > 0){
							$i=1;
							while ($i<=$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();
								$cod=$registro2["cod"];
								$des=$registro2["des"];
								$texto.="<option value='$cod'";if($cod==$registro['ciu_dir']){$texto.=" selected";}$texto.=">$des</option>";
								$i=$i+1;
							}
						}
						$texto.="</select>
			       	</li>";
				    if(($registro['pai_dir']!='169')&&($registro['pai_dir']!='')){
				    	$texto.="<li id='lidir' style='display: none;'>";
				    }else{
				    	$texto.="<li id='lidir' style='display: ".$ver_dir.";'>";
				    }				    
				    $texto.="
				    	<label for='txtdir'>Dirección:</label>
				        <input type='text' id='txtdir' name='txtdir' value='{$registro['dir']}' ";if(($registro['viv']!="S")&&($registro['pai_dir']=='169')){$texto.=$requerido;}$texto.=" />
			        </li>
			        <li>
				        <label for='txtcel'>Celular:</label>
				        <input type='text' id='txtcel' name='txtcel' value='{$registro['cel']}' ".$requerido." placeholder='Número de Celular que admita llamadas' />
				    </li>
					<li>
				        <label for='txtcor'>Correo Electrónico:</label>
				        <input type='email' id='txtcor' name='txtcor' value='{$registro['cor']}' ".$requerido." onBlur='validar_email_ppff(this.id,&quot;".$requerido."&quot;)'/>
				    </li>
				    <li>
				        <label for='txtes_gra'>¿Es graduado del ".$this->nombre_plantel."?:</label>
				        <select id='txtes_gra' name='txtes_gra' onChange='es_graduado(this.id)' title='¿finalizó y se graduó de esta institución?' ".$requerido.">
				        	<option value=''>...</option>
				        	<option value='S'";if($registro['es_gra']=="S"){$texto.=" selected";}$texto.=">Sí</option>
				        	<option value='N'";if($registro['es_gra']=="N"){$texto.=" selected";}$texto.=">No</option>
				        </select>
					</li>
					<li id='divlblano_gra' style='display: ";if($registro['es_gra']=="S"){$texto.="block;";}{$texto.="none;";}$texto.="'>
					    <label for='txtano_gra'>Año de Promoción:</label>
					    <input type='text' id='txtano_gra' name='txtano_gra' onKeyDown='return solo_digitos(event)' maxlength='4' value='{$registro['ano_gra']}' ";if($registro['es_gra']=="S"){$texto.=" ".$requerido;}$texto.="/>
					</li>
				</ul>
			</div>
			<div style='width:20%; display:inline-block;vertical-align:top; background:#e1e4d7;border:1px solid #555;box-shadow: 0 0 3px #aaa;'>
				<img src='img/requerimientos.png' alt='!' width='20%' style='vertical-align:top;'/>
				<p style='width: 75%; display:inline-block; color:#000000; text-align:justify; font-size:0.8em;'>
					En caso de tener más de un hijo, actualice inmediatamente el correo en todos ellos.
				</p>
			</div>
			<div id='encabezado'><h2>Datos Académicos y Laborales</h2></div>
			<div id='formulario' style='width: 75%; display:inline-block;'>
				<ul>
					<li>
				        <label for='txtniv_acad'>Nivel Académico:</label>
				        <select name='txtniv_acad' id='txtniv_acad' onChange='Agregar_opcion_select(this.id)'".$requerido.">
							  <option value='' Selected>...</option>
							  <option value='PRIMARIA' ";if($niv_acad=="PRIMARIA"){$texto.=" Selected";}$texto.=">PRIMARIA</option>
							  <option value='BACHILLERATO' ";if($niv_acad=="BACHILLERATO"){$texto.=" Selected";}$texto.=">BACHILLERATO</option>
							  <option value='TECNICO' ";if($niv_acad=="TECNICO"){$texto.=" Selected";}$texto.=">TECNICO</option>
							  <option value='TECNÓLOGO' ";if($niv_acad=="TECNÓLOGO"){$texto.=" Selected";}$texto.=">TECNÓLOGO</option>
							  <option value='PREGRADO' ";if($niv_acad=="PREGRADO"){$texto.=" Selected";}$texto.=">PREGRADO</option>
							  <option value='POSTGRADO' ";if($niv_acad=="POSTGRADO"){$texto.=" Selected";}$texto.=">POSTGRADO</option>
							  <option value='DOCTORADO' ";if($niv_acad=="DOCTORADO"){$texto.=" Selected";}$texto.=">DOCTORADO</option>";
					$texto.="
						</select>
					</li>
					<li>
				        <label for='txtpro'>Profesión:</label>
				        <select name='txtpro' id='txtpro' onChange='Agregar_opcion_select(this.id)'".$requerido." >
							  <option value=''>...</option>
							  <option value='-'>Agregar ...</option>";
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);
					$obj_bd2->bd_consultar("SELECT pro FROM m12t WHERE pro<>'' group by pro order by pro");				
					if ($obj_bd2->numregistros > 0){		
						$i=1;
						while ($i<=$obj_bd2->numregistros){
							$registro2 = $obj_bd2->bd_extraer();		  
							$pro=$registro2["pro"];
							$texto.="<option value='$pro'";if($pro==$registro['pro']){$texto.=" selected";}$texto.=">$pro</option>";
							$i=$i+1;
						}
					}
					$texto.="</select>
			        </li>
					<li>
				        <label for='txtemp'>Empresa:</label>
				        <input type='text' id='txtemp' name='txtemp' value='{$registro['emp']}'".$requerido."/>
				       </li>
					<li>
				        <label for='txtcar'>Cargo:</label>
				        <select name='txtcar' id='txtcar' onChange='Agregar_opcion_select(this.id)'".$requerido.">
							  <option value=''>...</option>
							  <option value='-'>Agregar ...</option>";
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$obj_bd2->bd_consultar("SELECT car FROM m12t WHERE car<>'' group by car order by car");				
					if ($obj_bd2->numregistros > 0){		
						$i=1;
						while ($i<=$obj_bd2->numregistros){
							$registro2 = $obj_bd2->bd_extraer();		  
							$car=$registro2["car"];
							$texto.="<option value='$car'";if($car==$registro['car']){$texto.=" selected";}$texto.=">$car</option>";
							$i=$i+1;
						}
					}
					$texto.="</select>
				       </li>
					<li>
				        <label for='txttel_emp'>Teléfono Empresa:</label>
				        <input type='text' id='txttel_emp' name='txttel_emp' placeholder='Si no tiene teléfono digite: No Aplica o No Reporta' value='{$registro['tel_emp']}'".$requerido."/>
			        </li>
					<li><br></li>
				</ul>
			</div>
			<div id='formulario' style='width: 20%; display:inline-block;'>
			</div>
		</div>";
		$texto.="
			<div id='formulario'>
				<ul>
					<li>
						<button type='button' class='bot_for' id='anterior' onclick='ejecutar(&quot;page.php?p=$pag1&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc&quot;)'><< Anterior</button>
						<button type='submit' id='btnenviar' class='bot_for' onclick='' title=''>Siguiente >></button>
					</li>
				</ul>
			</div>
		</form>";
		return $texto;		
	}		

	function secretaria_estudiantes_formulario_guardar2($portal)
	{
		@session_start();
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		$obj_fun= new functions();
		$id=$_REQUEST['id'];
		$cp=$_REQUEST['cp'];
		$var_cp=explode(";",$cp);

		$cod_est=trim($var_cp[0]);
		$reg_pad=trim($_POST['txtreg_pad']);
		if($reg_pad=="N"){
			@session_start();
			$ano=$_SESSION['ano_lec'];
			if($_SESSION['categoria']=='familia'){$ano=$_SESSION['ano_mat'];}
			if($_SESSION['inscripcion']=='1'){$ano=$_SESSION['ano_ins'];}
			if(isset($_SESSION['separar_cupo'])){if($_SESSION['separar_cupo']=='1'){$ano=$_SESSION['ano_lec'];}}	
			if((($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1'))||((($_SESSION['categoria']=="empleados") and (($_SESSION['tip']=='0')||($_SESSION['tip']=='17')))||($_SESSION['coo']=='1'))){
				$obj_bd = new data ();
				$obj_bd->bd_base($this->bdatos_pacad.$ano);
				$obj_bd->bd_consultar("Select * from m12t where (cod_est='".$cod_est."')");				
				if ($obj_bd->numregistros>0)
				{					
					$condicion="(cod_est='".$cod_est."')";
					$valores="reg_pad='N'";
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$obj_bd2->bd_modificar_cond('m12t', $valores, $condicion);
				}else{
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$campos="cod_est, reg_pad";
					$valores="'$cod_est', 'N'";
					$obj_bd2->bd_insertar('m12t',$campos,$valores);
				}
				if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){
					$condicion="(cod_est='".$cod_est."') and (n_for<=2)";
					$valores="n_for='3'";
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);
				}
			}
			if(($_SESSION['inscripcion']=='1')){
				$pag=$obj_fun->encrypt('inscripciones_estudiantes_formulario3');				
			}else{
				$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario3');								
			}
			$opcion="3";
			print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
		}else{
			$tip_doc=trim($_POST['txttip_doc']);
			$fec_ven_doc="0000-00-00";
			$pai_exp="169";
			$dep_exp="";
			$ciu_exp="";
			$otr_ciu_exp="";
			if($tip_doc!="CC"){
				$fec_ven_doc=trim($_POST['txtfec_ven_doc']);
				$pai_exp=trim($_POST['txtpai_exp']);
			}else{
				$pai_exp=trim($_POST['txtpai_exp2']);
				if($pai_exp=="169"){
					$dep_exp=trim($_POST['txtdep_exp']);
					$ciu_exp=trim($_POST['txtciu_exp']);
				}else{
					$otr_ciu_exp=trim($_POST['txtotr_ciu_exp']);
				}
			}
			$ced=trim($_POST['txtced']);
			$ced = str_replace(".", "", $ced);
			$ced = str_replace(",", "", $ced);
			$ced = str_replace("-", "", $ced);
			$nom=trim($_POST['txtnom']);
			$nom2=trim($_POST['txtnom2']);
			$ape1=trim($_POST['txtape1']);
			$ape2=trim($_POST['txtape2']);

			switch ($_SESSION['dat_est_may']) {
				case '1':
					$nom = mb_convert_case($nom, MB_CASE_TITLE, "UTF-8");
					$nom2 = mb_convert_case($nom2, MB_CASE_TITLE, "UTF-8");
					$ape1 = mb_convert_case($ape1, MB_CASE_TITLE, "UTF-8");
					$ape2 = mb_convert_case($ape2, MB_CASE_TITLE, "UTF-8");
					break;
				case '2':
					$nom = strtoupper(strtr($nom, LATIN1_LC_CHARS, LATIN1_UC_CHARS));
					$nom2 = strtoupper(strtr($nom2, LATIN1_LC_CHARS, LATIN1_UC_CHARS));
					$ape1 = strtoupper(strtr($ape1, LATIN1_LC_CHARS, LATIN1_UC_CHARS));
					$ape2 = strtoupper(strtr($ape2, LATIN1_LC_CHARS, LATIN1_UC_CHARS));
					break;
			}

			$fec_nac=trim($_POST['txtfec_nac']);
			$es_acu=trim($_POST['txtes_acu']);
			$viv=trim($_POST['txtviv']);
			$pai_dir="";
			$ciu_dir="";
			$dir="";
			if($viv!="S"){
				$pai_dir=trim($_POST['txtpai_dir']);
				$dep_dir=trim($_POST['txtdep_dir']);
				$ciu_dir=trim($_POST['txtciu_dir']);
				$dir=trim($_POST['txtdir']);
			}
			$cel=trim($_POST['txtcel']);
			$cor=trim($_POST['txtcor']);
			$niv_acad=trim($_POST['txtniv_acad']);
			$pro=trim($_POST['txtpro']);
			$emp=trim($_POST['txtemp']);
			$car=trim($_POST['txtcar']);
			$tel_emp=trim($_POST['txttel_emp']);
			$es_gra=trim($_POST['txtes_gra']);
			$ano_gra=trim($_POST['txtano_gra']);
			if($es_gra!='S'){
				$ano_gra=0;
			}

			@session_start();
			$ano=$_SESSION['ano_lec'];
			if($_SESSION['categoria']=='familia'){$ano=$_SESSION['ano_mat'];}
			if($_SESSION['inscripcion']=='1'){$ano=$_SESSION['ano_ins'];}
			if(isset($_SESSION['separar_cupo'])){if($_SESSION['separar_cupo']=='1'){$ano=$_SESSION['ano_lec'];}}
			if((($_SESSION['categoria']=="empleados") and (($_SESSION['tip']=='0')||($_SESSION['tip']=='17')))||($_SESSION['coo']=='1')||($_SESSION['inscripcion']=='1')){
				if($id==""){
					$obj_bd = new data ();
					$obj_bd->bd_base($this->bdatos_pacad.$ano);
					$obj_bd->bd_consultar("Select * from m12t where (cod_est='".$cod_est."')");				
					if ($obj_bd->numregistros==0)
					{
						$obj_bd2 = new data ();
						$obj_bd2->bd_base($this->bdatos_pacad.$ano);
						$campos="cod_est, niv_acad, nom, nom2, ape1, ape2, ced, viv, pro, car, cel, cor, emp, tel_emp, tip_doc, fec_ven_doc, pai_exp, dep_exp, ciu_exp, otr_ciu_exp, fec_nac, es_acu, reg_pad, dir, pai_dir, dep_dir, ciu_dir, es_gra, ano_gra";
						$valores="'$cod_est', '$niv_acad', '$nom', '$nom2', '$ape1', '$ape2', '$ced', '$viv', '$pro', '$car', '$cel', '$cor', '$emp', '$tel_emp', '$tip_doc', '$fec_ven_doc', '$pai_exp', '$dep_exp', '$ciu_exp', '$otr_ciu_exp', '$fec_nac', '$es_acu', '$reg_pad', '$dir', '$pai_dir', '$dep_dir', '$ciu_dir', '$es_gra', '$ano_gra'";
						$obj_bd2->bd_insertar('m12t',$campos,$valores);

						if(($_SESSION['inscripcion']=='1')){
							$pag=$obj_fun->encrypt('inscripciones_estudiantes_formulario3');
							$condicion="(cod_est='".$cod_est."') and (n_for<=2)";
							$valores="n_for='3'";
							$obj_bd2 = new data ();
							$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);
							$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);				
						}else{
							$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario3');								
						}
						$opcion="3";
						print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
					}else{
						$texto='ADVERTENCIA!!. \\n \\n El código '.$cod_est.' ya ha sido asignado a otro estudiante';
						print "<script>alert('".$texto."')</script>";
						print "<script>window.history.back();</script>";
					}
				}else{
					$obj_bd = new data ();
					$obj_bd->bd_base($this->bdatos_pacad.$ano);
					$obj_bd->bd_consultar("Select * from m12t where (cod_est='".$cod_est."')");				
					if ($obj_bd->numregistros>0)
					{
						$registro=$obj_bd->bd_extraer();
						$ced_ant=$registro['ced'];
						$cor_ant=$registro['cor'];

						if($ced!=""){
							if($ced_ant!=""){
								if($ced_ant!=$ced){
									$condicion="(ced='".$ced_ant."') and (ins='{$_SESSION['ie']}') and (cat='3')";
									$valores="ced='$ced'";
									$obj_bd2 = new data ();
									$obj_bd2->bd_base_gen();
									$obj_bd2->bd_modificar_cond('m07t', $valores, $condicion);
								}
							}
						}

						$condicion="(cod_est='".$cod_est."')";
						$valores="niv_acad='$niv_acad', nom='$nom', nom2='$nom2', ape1='$ape1', ape2='$ape2', ced='$ced', viv='$viv', pro='$pro', car='$car', cel='$cel', cor='$cor', emp='$emp', tel_emp='$tel_emp',";
						$valores.="tip_doc='$tip_doc', fec_ven_doc='$fec_ven_doc', pai_exp='$pai_exp', dep_exp='$dep_exp', ciu_exp='$ciu_exp', otr_ciu_exp='$otr_ciu_exp', fec_nac='$fec_nac', es_acu='$es_acu', reg_pad='$reg_pad', dir='$dir', pai_dir='$pai_dir', dep_dir='$dep_dir', ciu_dir='$ciu_dir', es_gra='$es_gra', ano_gra='$ano_gra'";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base($this->bdatos_pacad.$ano);
						$obj_bd2->bd_modificar_cond('m12t', $valores, $condicion);
					}else{
						$obj_bd2 = new data ();
						$obj_bd2->bd_base($this->bdatos_pacad.$ano);
						$campos="cod_est, niv_acad, nom, nom2, ape1, ape2, ced, viv, pro, car, cel, cor, emp, tel_emp, tip_doc, fec_ven_doc, pai_exp, dep_exp, ciu_exp, otr_ciu_exp, fec_nac, es_acu, reg_pad, dir, pai_dir, dep_dir, ciu_dir, es_gra, ano_gra";
						$valores="'$cod_est', '$niv_acad', '$nom', '$nom2', '$ape1', '$ape2', '$ced', '$viv', '$pro', '$car', '$cel', '$cor', '$emp', '$tel_emp', '$tip_doc', '$fec_ven_doc', '$pai_exp', '$dep_exp', '$ciu_exp', '$otr_ciu_exp', '$fec_nac', '$es_acu', '$reg_pad', '$dir', '$pai_dir', '$dep_dir', '$ciu_dir', '$es_gra', '$ano_gra'";
						$obj_bd2->bd_insertar('m12t',$campos,$valores);

					}
					if(($_SESSION['inscripcion']=='1')){
						$pag=$obj_fun->encrypt('inscripciones_estudiantes_formulario3');
						$condicion="(cod_est='".$cod_est."') and (n_for<=2)";
						$valores="n_for='3'";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);
						$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);					
					}else{
						$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario3');								
					}
					$opcion="3";
					print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
				}
			}else{
				if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){
					$obj_bd = new data ();
					$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
					$obj_bd->bd_consultar("Select * from m12t where (cod_est='".$cod_est."')");				
					if ($obj_bd->numregistros>0)
					{
						$registro=$obj_bd->bd_extraer();
						$ced_ant=$registro['ced'];
						$cor_ant=$registro['cor'];

						if($ced!=""){
							if($ced_ant!=""){
								if($ced_ant!=$ced){
									$condicion="(ced='".$ced_ant."') and (ins='{$_SESSION['ie']}') and (cat='3')";
									$valores="ced='$ced'";
									$obj_bd2 = new data ();
									$obj_bd2->bd_base_gen();
									$obj_bd2->bd_modificar_cond('m07t', $valores, $condicion);
								}
							}
						}

						$condicion="(cod_est='".$cod_est."')";
						$valores="niv_acad='$niv_acad', nom='$nom', nom2='$nom2', ape1='$ape1', ape2='$ape2', ced='$ced', viv='$viv', pro='$pro', car='$car', cel='$cel', cor='$cor', emp='$emp', tel_emp='$tel_emp',";
						$valores.="tip_doc='$tip_doc', fec_ven_doc='$fec_ven_doc', pai_exp='$pai_exp', dep_exp='$dep_exp', ciu_exp='$ciu_exp', otr_ciu_exp='$otr_ciu_exp', fec_nac='$fec_nac', es_acu='$es_acu', reg_pad='$reg_pad', dir='$dir', pai_dir='$pai_dir', dep_dir='$dep_dir', ciu_dir='$ciu_dir', es_gra='$es_gra', ano_gra='$ano_gra'";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);
						$obj_bd2->bd_modificar_cond('m12t', $valores, $condicion);
					}else{
						$obj_bd2 = new data ();
						$obj_bd2->bd_base($this->bdatos_pacad.$ano);
						$campos="cod_est, niv_acad, nom, nom2, ape1, ape2, ced, viv, pro, car, cel, cor, emp, tel_emp, tip_doc, fec_ven_doc, pai_exp, dep_exp, ciu_exp, otr_ciu_exp, fec_nac, es_acu, reg_pad, dir, pai_dir, dep_dir, ciu_dir, es_gra, ano_gra";
						$valores="'$cod_est', '$niv_acad', '$nom', '$nom2', '$ape1', '$ape2', '$ced', '$viv', '$pro', '$car', '$cel', '$cor', '$emp', '$tel_emp', '$tip_doc', '$fec_ven_doc', '$pai_exp', '$dep_exp', '$ciu_exp', '$otr_ciu_exp', '$fec_nac', '$es_acu', '$reg_pad', '$dir', '$pai_dir', '$dep_dir', '$ciu_dir', '$es_gra', '$ano_gra'";
						$obj_bd2->bd_insertar('m12t',$campos,$valores);

					}
				
					$condicion="(cod_est='".$cod_est."') and (n_for<=2)";
					$valores="n_for='3'";
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);
					$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);
				}

				$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario3');
				$opcion="3";
				print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
			}
		}
	}

	function secretaria_estudiantes_formulario3($portal)
	{
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		$obj_fun= new functions();
		$texto.=$this->menu_secretaria_estudiantes_formulario($portal);

		@session_start();
		$ano=$_SESSION['ano_lec'];
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){$ano=$_SESSION['ano_mat'];}
		if(isset($_SESSION['separar_cupo'])){if($_SESSION['separar_cupo']=='1'){$ano=$_SESSION['ano_lec'];}}
		$requerido="";
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){
			$requerido="required";
		}
		$solo_lectura=" readonly";
		if((($_SESSION['categoria']=="empleados") and (($_SESSION['tip']=='0')||($_SESSION['tip']=='17')))||($_SESSION['coo']=='1')||($_SESSION['inscripcion']=='1')){
			$solo_lectura="";
		}
		$id=$_REQUEST['id'];
		$cp=$_REQUEST['cp'];
		$var_cp=explode(";",$cp);
		$niv_acad="";
		if($id!=""){
			$obj_bd = new data();
			$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
			$obj_bd->bd_consultar("Select * from m13t where (cod_est='".$var_cp[0]."')");
			if ($obj_bd->numregistros != 0){
				$registro = $obj_bd->bd_extraer();
				$niv_acad=$registro['niv_acad'];
			}
		}
		$obj_bd2 = new data ();
		$obj_bd2->bd_base_gen();
		
		$pag=$obj_fun->encrypt($portal."_estudiantes_formulario_guardar3");
		$pag1=$obj_fun->encrypt($portal."_estudiantes_formulario2");
		$opcion="1";
		$texto.="
		<form action='page.php?p=$pag&cp=$cp&id=$id&c=$codenc&n=$nomenc&g=$graenc' method='post' name='frmppff' style='box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);'>
			<div id='encabezado'><h2>Datos de la Madre Año Lectivo $ano</h2></div>
			<div id='formulario' style='width:75%; display:inline-block;'>
				<ul>
					<li>
				        <label for='txtreg_pad'>Registrar Datos de la Madre?:</label>";
			        if(($solo_lectura!="")&&($_SESSION['act_dat']=='')){
			    		$texto.="
			    		<select name='txtreg_pad' id='txtreg_pad' onChange='registrar_ppff(this.id)'>
							  <option value='".$registro['reg_pad']."' selected";if($registro['reg_pad']==""){$texto.=">Sí";}else{$texto.=">No";}$texto.="</option>	
						</select>";
			    	}else{
				        $texto.="
				        <select name='txtreg_pad' id='txtreg_pad' onChange='registrar_ppff(this.id)' autofocus>
							  <option value='' ";if($registro['reg_pad']==""){$texto.=" Selected";}$texto.=">Sí</option>
							  <option value='N' ";if($registro['reg_pad']=="N"){$texto.=" Selected";}$texto.=">No</option>	
						</select>";
					}	
		$texto.="	</li>
				</ul>
			</div>
			<div id='formulario' style='width:20%; display:inline-block;'>
			</div>";
		if($registro['reg_pad']==""){	
			$texto.="
			<div id='reg_ppff' style='display: block;'>";
		}else{
			$requerido="";
			$texto.="
			<div id='reg_ppff' style='display: none;'>";
		}
		$ver_ce="none";
		$ver_pai_cc="none";
		$ver_dep_cc="none";
		$ver_cc_otr="none";
		if($registro['tip_doc']=="CC"){
			if($registro['pai_exp']!="169"){
				$ver_pai_cc="block";
				$ver_cc_otr="block";
			}else{
				$ver_pai_cc="block";
				$ver_dep_cc="block";
			}
		}else{
			if($registro['tip_doc']==""){
				$ver_pai_cc="block";
				$ver_dep_cc="block";
			}else{
				$ver_ce="block";
			}
		}
		$texto.="
			<div id='formulario' style='width:75%; display:inline-block;'>
				<ul>
					<li>
				        <label for='txttip_doc'>Tipo de Documento:</label>
				        <select name='txttip_doc' id='txttip_doc' onChange='tipo_documento_ppfff(this.id,&quot;$requerido&quot;)'>
							  <option value='CC' ";if(($registro['tip_doc']=="CC")||($registro['tip_doc']=="")){$texto.=" Selected";}$texto.=">Cédula de Ciudadanía</option>
							  <option value='CE' ";if($registro['tip_doc']=="CE"){$texto.=" Selected";}$texto.=">Cédula de Extranjería</option>
							  <option value='PA' ";if($registro['tip_doc']=="PA"){$texto.=" Selected";}$texto.=">Pasaporte</option>
							  <option value='OT' ";if($registro['tip_doc']=="OT"){$texto.=" Selected";}$texto.=">Otro</option>	
						</select>
					</li>
					<li id='lifec_ven_doc' style='display: ".$ver_ce.";'>
				        <label for='txtfec_ven_doc'>Fecha de Vencimiento:</label>
				        <input type='date' id='txtfec_ven_doc' name='txtfec_ven_doc' value='{$registro['fec_ven_doc']}' ";if(($registro['tip_doc']=="CE")||($registro['tip_doc']=="PA")||($registro['tip_doc']=="OT")){$texto.=$requerido;}$texto.=" />
				    </li>
				    <li id='lipai_exp' style='display: ".$ver_ce.";'>
				    	<label for='txtpai_exp'>País de Origen</label>";
							$texto.="<select name='txtpai_exp' id='txtpai_exp' ";if(($registro['tip_doc']=="CE")||($registro['tip_doc']=="PA")||($registro['tip_doc']=="OT")){$texto.=$requerido;}$texto.=">";
							$texto.="	<option value='' selected>Seleccione un País...</option>";
							$obj_bd2 = new data ();
							$obj_bd2->bd_base_gen();
							$obj_bd2->bd_consultar("SELECT cod, des FROM m35t order by des");
							if ($obj_bd2->numregistros > 0){
								$i=1;
								while ($i<=$obj_bd2->numregistros){
									$registro2 = $obj_bd2->bd_extraer();
									$cod=$registro2["cod"];
									$des=$registro2["des"];
									$texto.="<option value='$cod'";if($cod==$registro['pai_exp']){$texto.=" selected";}$texto.=">$des</option>";
									$i=$i+1;
								}
							}
							
							$texto.="</select>";
						
						$texto.="
				    </li>
				    <li id='lipai_exp2' style='display: ".$ver_pai_cc.";'>
				    	<label for='txtpai_exp2'>Lugar de Expedición</label>";
						$texto.="<select name='txtpai_exp2' id='txtpai_exp2' onChange='seleccionar_pais_expedicion(this.id,&quot;$requerido&quot;)' ";if(($registro['tip_doc']=="CC")||($registro['tip_doc']=="")){if($ver_pai_cc=='block'){$texto.=$requerido;}}$texto.=">";
						$texto.="	<option value='' selected>Seleccione un País...</option>";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base_gen();
						$obj_bd2->bd_consultar("SELECT cod, des FROM m35t order by des");
						if ($obj_bd2->numregistros > 0){
							$i=1;
							while ($i<=$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();
								$cod=$registro2["cod"];
								$des=$registro2["des"];
								$texto.="<option value='$cod'";if($cod==$registro['pai_exp']){$texto.=" selected";}$texto.=">$des</option>";
								$i=$i+1;
							}
						}
						$texto.="</select>
				    </li>
				    <li id='lidep_exp' style='display: ".$ver_dep_cc.";'>
				    	<label for='txtdep_exp'></label>";
			    			$origen="txtdep_exp";
						    $destino='txtciu_exp';
						    $ref=1;
							$texto.="<select name='txtdep_exp' id='txtdep_exp' onChange='cargaCiudades(&quot;$origen&quot;,&quot;$destino&quot;,&quot;$requerido&quot;)' ";if(($registro['tip_doc']=="")||(($registro['tip_doc']=="CC")&&($registro['pai_exp']=='169'))){if($ver_dep_cc=='block'){$texto.=$requerido;}}$texto.=">";
							$texto.="	<option value=''>Seleccione un departamento...</option>";
							$obj_bd2->bd_consultar("SELECT cod, des FROM m23t order by des");
							if ($obj_bd2->numregistros > 0){
								$i=1;
								while ($i<=$obj_bd2->numregistros){
									$registro2 = $obj_bd2->bd_extraer();
									$cod=$registro2["cod"];
									$des=$registro2["des"];
									$texto.="<option value='$cod'";if($cod==$registro['dep_exp']){$texto.=" selected";}$texto.=">$des</option>";
									$i=$i+1;
								}
							}
							$texto.="</select>";
						
					$texto.="
			        </li>
			        <li id='liciu_exp' style='display: ".$ver_dep_cc.";'>
				    	<label for='txtciu_exp'></label>";
				    		$texto.="<select name='txtciu_exp' id='txtciu_exp' ";if(($registro['tip_doc']=="")||(($registro['tip_doc']=="CC")&&($registro['pai_exp']=='169'))){if($ver_dep_cc=='block'){$texto.=$requerido;}}$texto.=">";
							$texto.="	<option value=''>Seleccione una cuidad...</option>";
							$obj_bd2->bd_consultar("SELECT cod, des FROM m24t where (cod_dep='{$registro['dep_exp']}') order by des");
							if ($obj_bd2->numregistros > 0){
								$i=1;
								while ($i<=$obj_bd2->numregistros){
									$registro2 = $obj_bd2->bd_extraer();
									$cod=$registro2["cod"];
									$des=$registro2["des"];
									$texto.="<option value='$cod'";if($cod==$registro['ciu_exp']){$texto.=" selected";}$texto.=">$des</option>";
									$i=$i+1;
								}
							}
							$texto.="</select>";
						
					$texto.="
			       	</li>
			       	<li id='liotr_ciu_exp' style='display: ".$ver_cc_otr.";'>
				        <label for='txtotr_ciu_exp'>Ciudad de Expedición:</label>
				        <input type='text' id='txtotr_ciu_exp' name='txtotr_ciu_exp' value='{$registro['otr_ciu_exp']}' ";if(($registro['pai_exp']!="169")&&($registro['pai_exp']!="")){if($ver_cc_otr=='block'){$texto.=$requerido;}}$texto.=" />
			        </li>		
					<li>
				        <label for='txtced'>Número de Documento:</label>
				        <input type='text' id='txtced' name='txtced' onKeyDown='return solo_digitos(event)' value='{$registro['ced']}' ".$requerido." ";if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" readonly";}}$texto.="/>";
		if($registro['ced']!=""){
			$obj_bd2->bd_consultar("SELECT ced, nom_usu FROM m07t where (ins='".$_SESSION['ie']."') and (ced='{$registro['ced']}') and (cat='3')");				
			if ($obj_bd2->numregistros > 0){
				$reg_m07t = $obj_bd2->bd_extraer();
				$texto.="	<img src='img/chulito.png' width='20' height='20' title='Registrado, nombre de usuario: ".$obj_fun->decrypt($reg_m07t['nom_usu'])."'>";
			}
		}				        
		$texto.="   </li>";
		if((($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1'))&&($registro['ape1']=="")){
			$texto.="<li><br><br></li>
					<li>
				        <label style='width: 90%;text-align: center;'>Por favor separe el nombre y los apellidos.</label>
				    </li>";
		}		        
		$texto.="	<li>
				        <label for='txtnom'>Primer Nombre:</label>
				        <input type='text' id='txtnom' name='txtnom' value='{$registro['nom']}' ".$requerido." ";if($registro['ape1']!=""){if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" readonly";}}}$texto.="/>
			        </li>
					<li>
				        <label for='txtnom2'>Segundo Nombre:</label>
				        <input type='text' id='txtnom2' name='txtnom2' value='{$registro['nom2']}' ";if($registro['ape1']!=""){if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" readonly";}}}$texto.="/>
			        </li>						
			        <li>
				        <label for='txtape1'>Primer Apellido:</label>
				        <input type='text' id='txtape1' name='txtape1' value='{$registro['ape1']}' ".$requerido." ";if($registro['ape1']!=""){if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" readonly";}}}$texto.="/>
			        </li>						
			        <li>
				        <label for='txtape2'>Segundo Apellido:</label>
				        <input type='text' id='txtape2' name='txtape2' value='{$registro['ape2']}' ";if($registro['ape1']!=""){if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" readonly";}}}$texto.="/>
			        </li>				        
			        <li>
				        <label for='txtfec_nac'>Fecha de Nacimiento:</label>
				        <input type='date' id='txtfec_nac' name='txtfec_nac' value='{$registro['fec_nac']}' ".$requerido."/>
				    </li>
				    <li>
				        <label for='txtes_acu'>¿Es la Acudiente?:</label>
				        <input type='checkbox' id='txtes_acu' name='txtes_acu' title='¿Es el acudiente del estudiante?' value='S'";if($registro['es_acu']=="S"){$texto.=" checked";}$texto.=" /><label for='txtes_acu' id='lbltxtes_acu' title='¿Es el acudiente del estudiante?'><span></span></label>
			        </li>
					<li>
				        <label for='txtviv'>¿Vive con el Estudiante?:</label>
				        <input type='checkbox' id='txtviv' name='txtviv' title='¿Vive con el Estudiante?' onChange='vive_estudiante(this.id,&quot;$requerido&quot;)' value='S'";if($registro['viv']=="S"){$texto.=" checked";$ver_dir="none";}else{$ver_dir="block";}$texto.=" /><label for='txtviv' id='lbltxtviv' title='¿Vive con el Estudiante?'><span></span></label>
			        </li>
			        <li id='lipai_dir' style='display: ".$ver_dir.";'>
				    	<label for='txtpai_dir'>Lugar de Residencia</label>";
						$texto.="<select name='txtpai_dir' id='txtpai_dir' onChange='seleccionar_pais_residencia(this.id,&quot;$requerido&quot;)' ";if($registro['viv']!="S"){$texto.=$requerido;}$texto.=">";
						$texto.="	<option value='' selected>...</option>";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base_gen();
						$obj_bd2->bd_consultar("SELECT cod, des FROM m35t order by des");
						if ($obj_bd2->numregistros > 0){
							$i=1;
							while ($i<=$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();
								$cod=$registro2["cod"];
								$des=$registro2["des"];
								$texto.="<option value='$cod'";if($cod==$registro['pai_dir']){$texto.=" selected";}$texto.=">$des</option>";
								$i=$i+1;
							}
						}
						$texto.="</select>
				    </li>";
				    if(($registro['pai_dir']!='169')&&($registro['pai_dir']!='')){
				    	$texto.="<li id='lidep_dir' style='display: none;'>";
				    }else{
				    	$texto.="<li id='lidep_dir' style='display: ".$ver_dir.";'>";
				    }				    
				    $texto.="
				    	<label for='txtdep_dir'></label>";
						$origen="txtdep_dir";
					    $destino='txtciu_dir';
					    $ref=1;
						$texto.="<select name='txtdep_dir' id='txtdep_dir' onChange='cargaCiudades(&quot;$origen&quot;,&quot;$destino&quot;,&quot;$requerido&quot;)' ";if(($registro['viv']!="S")&&($registro['pai_dir']=='169')){$texto.=$requerido;}$texto.=">";
						$texto.="	<option value=''>...</option>";
						$obj_bd2->bd_consultar("SELECT cod, des FROM m23t order by des");
						if ($obj_bd2->numregistros > 0){
							$i=1;
							while ($i<=$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();
								$cod=$registro2["cod"];
								$des=$registro2["des"];
								$texto.="<option value='$cod'";if($cod==$registro['dep_dir']){$texto.=" selected";}$texto.=">$des</option>";
								$i=$i+1;
							}
						}
						$texto.="</select>
			        </li>";
				    if(($registro['pai_dir']!='169')&&($registro['pai_dir']!='')){
				    	$texto.="<li id='liciu_dir' style='display: none;'>";
				    }else{
				    	$texto.="<li id='liciu_dir' style='display: ".$ver_dir.";'>";
				    }				    
				    $texto.="
				    	<label for='txtciu_dir'></label>";
				    	$texto.="<select name='txtciu_dir' id='txtciu_dir' ";if(($registro['viv']!="S")&&($registro['pai_dir']=='169')){$texto.=$requerido;}$texto.=">";
						$texto.="	<option value=''>...</option>";
						$obj_bd2->bd_consultar("SELECT cod, des FROM m24t where (cod_dep='{$registro['dep_dir']}') order by des");
						if ($obj_bd2->numregistros > 0){
							$i=1;
							while ($i<=$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();
								$cod=$registro2["cod"];
								$des=$registro2["des"];
								$texto.="<option value='$cod'";if($cod==$registro['ciu_dir']){$texto.=" selected";}$texto.=">$des</option>";
								$i=$i+1;
							}
						}
						$texto.="</select>
			       	</li>";
				    if(($registro['pai_dir']!='169')&&($registro['pai_dir']!='')){
				    	$texto.="<li id='lidir' style='display: none;'>";
				    }else{
				    	$texto.="<li id='lidir' style='display: ".$ver_dir.";'>";
				    }				    
				    $texto.="
				    	<label for='txtdir'>Dirección:</label>
				        <input type='text' id='txtdir' name='txtdir' value='{$registro['dir']}' ";if(($registro['viv']!="S")&&($registro['pai_dir']=='169')){$texto.=$requerido;}$texto.=" />
			        </li>
			        <li>
				        <label for='txtcel'>Celular:</label>
				        <input type='text' id='txtcel' name='txtcel' value='{$registro['cel']}' ".$requerido." placeholder='Número de Celular que admita llamadas' />
				    </li>
					<li>
				        <label for='txtcor'>Correo Electrónico:</label>
				        <input type='email' id='txtcor' name='txtcor' value='{$registro['cor']}' ".$requerido." onBlur='validar_email_ppff(this.id,&quot;".$requerido."&quot;)'/>
				    </li>
				    <li>
				        <label for='txtes_gra'>¿Es graduada del ".$this->nombre_plantel."?:</label>
				        <select id='txtes_gra' name='txtes_gra' onChange='es_graduado(this.id)' title='¿finalizó y se graduó de esta institución?' ".$requerido.">
				        	<option value=''>...</option>
				        	<option value='S'";if($registro['es_gra']=="S"){$texto.=" selected";}$texto.=">Sí</option>
				        	<option value='N'";if($registro['es_gra']=="N"){$texto.=" selected";}$texto.=">No</option>
				        </select>
					</li>
					<li id='divlblano_gra' style='display: ";if($registro['es_gra']=="S"){$texto.="block;";}{$texto.="none;";}$texto.="'>
					    <label for='txtano_gra'>Año de Promoción:</label>
					    <input type='text' id='txtano_gra' name='txtano_gra' onKeyDown='return solo_digitos(event)' maxlength='4' value='{$registro['ano_gra']}' ";if($registro['es_gra']=="S"){$texto.=" ".$requerido;}$texto.="/>
					</li>
				</ul>
			</div>
			<div style='width:20%; display:inline-block;vertical-align:top; background:#e1e4d7;border:1px solid #555;box-shadow: 0 0 3px #aaa;'>
				<img src='img/requerimientos.png' alt='!' width='20%' style='vertical-align:top;'/>
				<p style='width: 75%; display:inline-block; color:#000000; text-align:justify; font-size:0.8em;'>
					En caso de tener más de un hijo, actualice inmediatamente el correo en todos ellos.
				</p>
			</div>
			<div id='encabezado'><h2>Datos Académicos y Laborales</h2></div>
			<div id='formulario' style='width: 75%; display:inline-block;'>
				<ul>
					<li>
				        <label for='txtniv_acad'>Nivel Académico:</label>
				        <select name='txtniv_acad' id='txtniv_acad' onChange='Agregar_opcion_select(this.id)'".$requerido.">
							  <option value='' Selected>...</option>
							  <option value='PRIMARIA' ";if($niv_acad=="PRIMARIA"){$texto.=" Selected";}$texto.=">PRIMARIA</option>
							  <option value='BACHILLERATO' ";if($niv_acad=="BACHILLERATO"){$texto.=" Selected";}$texto.=">BACHILLERATO</option>
							  <option value='TECNICO' ";if($niv_acad=="TECNICO"){$texto.=" Selected";}$texto.=">TECNICO</option>
							  <option value='TECNÓLOGO' ";if($niv_acad=="TECNÓLOGO"){$texto.=" Selected";}$texto.=">TECNÓLOGO</option>
							  <option value='PREGRADO' ";if($niv_acad=="PREGRADO"){$texto.=" Selected";}$texto.=">PREGRADO</option>
							  <option value='POSTGRADO' ";if($niv_acad=="POSTGRADO"){$texto.=" Selected";}$texto.=">POSTGRADO</option>
							  <option value='DOCTORADO' ";if($niv_acad=="DOCTORADO"){$texto.=" Selected";}$texto.=">DOCTORADO</option>";
					$texto.="
						</select>
					</li>
					<li>
				        <label for='txtpro'>Profesión:</label>
				        <select name='txtpro' id='txtpro' onChange='Agregar_opcion_select(this.id)'".$requerido." >
							  <option value=''>...</option>
							  <option value='-'>Agregar ...</option>";
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);
					$obj_bd2->bd_consultar("SELECT pro FROM m13t WHERE pro<>'' group by pro order by pro");				
					if ($obj_bd2->numregistros > 0){		
						$i=1;
						while ($i<=$obj_bd2->numregistros){
							$registro2 = $obj_bd2->bd_extraer();		  
							$pro=$registro2["pro"];
							$texto.="<option value='$pro'";if($pro==$registro['pro']){$texto.=" selected";}$texto.=">$pro</option>";
							$i=$i+1;
						}
					}
					$texto.="</select>
			        </li>
					<li>
				        <label for='txtemp'>Empresa:</label>
				        <input type='text' id='txtemp' name='txtemp' value='{$registro['emp']}'".$requerido."/>
				       </li>
					<li>
				        <label for='txtcar'>Cargo:</label>
				        <select name='txtcar' id='txtcar' onChange='Agregar_opcion_select(this.id)'".$requerido.">
							  <option value=''>...</option>
							  <option value='-'>Agregar ...</option>";
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$obj_bd2->bd_consultar("SELECT car FROM m13t WHERE car<>'' group by car order by car");				
					if ($obj_bd2->numregistros > 0){		
						$i=1;
						while ($i<=$obj_bd2->numregistros){
							$registro2 = $obj_bd2->bd_extraer();		  
							$car=$registro2["car"];
							$texto.="<option value='$car'";if($car==$registro['car']){$texto.=" selected";}$texto.=">$car</option>";
							$i=$i+1;
						}
					}
					$texto.="</select>
				       </li>
					<li>
				        <label for='txttel_emp'>Teléfono Empresa:</label>
				        <input type='text' id='txttel_emp' name='txttel_emp' placeholder='Si no tiene teléfono digite: No Aplica o No Reporta' value='{$registro['tel_emp']}'".$requerido."/>
			        </li>
					<li><br></li>
				</ul>
			</div>
			<div id='formulario' style='width: 20%; display:inline-block;'>
			</div>
		</div>";
		$texto.="
			<div id='formulario'>
				<ul>
					<li>
						<button type='button' class='bot_for' id='anterior' onclick='ejecutar(&quot;page.php?p=$pag1&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc&quot;)'><< Anterior</button>
						<button type='submit' id='btnenviar' class='bot_for' onclick='' title=''>Siguiente >></button>
					</li>
				</ul>
			</div>
		</form>";
		return $texto;		
	}

	function secretaria_estudiantes_formulario_guardar3($portal)
	{
		
		@session_start();
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		$obj_fun= new functions();
		$id=$_REQUEST['id'];
		$cp=$_REQUEST['cp'];
		$var_cp=explode(";",$cp);

		$cod_est=trim($var_cp[0]);
		$reg_pad=trim($_POST['txtreg_pad']);
		if($reg_pad=="N"){
			@session_start();
			$ano=$_SESSION['ano_lec'];
			if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){$ano=$_SESSION['ano_mat'];}
			if(isset($_SESSION['separar_cupo'])){if($_SESSION['separar_cupo']=='1'){$ano=$_SESSION['ano_lec'];}}
			if((($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1'))||((($_SESSION['categoria']=="empleados") and (($_SESSION['tip']=='0')||($_SESSION['tip']=='17')))||($_SESSION['coo']=='1'))){				
				$obj_bd = new data ();
				$obj_bd->bd_base($this->bdatos_pacad.$ano);
				$obj_bd->bd_consultar("Select * from m13t where (cod_est='".$cod_est."')");				
				if ($obj_bd->numregistros>0)
				{					
					$condicion="(cod_est='".$cod_est."')";
					$valores="reg_pad='N'";
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$obj_bd2->bd_modificar_cond('m13t', $valores, $condicion);
				}else{
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$campos="cod_est, reg_pad";
					$valores="'$cod_est', 'N'";
					$obj_bd2->bd_insertar('m13t',$campos,$valores);
				}
				if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){
					$condicion="(cod_est='".$cod_est."') and (n_for<=3)";
					$valores="n_for='4'";
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);
				}
			}
			if(($_SESSION['inscripcion']=='1')){
				$pag=$obj_fun->encrypt('inscripciones_estudiantes_formulario4');				
			}else{
				$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario4');								
			}
			$opcion="4";
			print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
		}else{
			$tip_doc=trim($_POST['txttip_doc']);
			$fec_ven_doc="0000-00-00";
			$pai_exp="169";
			$dep_exp="";
			$ciu_exp="";
			$otr_ciu_exp="";
			if($tip_doc!="CC"){
				$fec_ven_doc=trim($_POST['txtfec_ven_doc']);
				$pai_exp=trim($_POST['txtpai_exp']);
			}else{
				$pai_exp=trim($_POST['txtpai_exp2']);
				if($pai_exp=="169"){
					$dep_exp=trim($_POST['txtdep_exp']);
					$ciu_exp=trim($_POST['txtciu_exp']);
				}else{
					$otr_ciu_exp=trim($_POST['txtotr_ciu_exp']);
				}
			}
			$ced=trim($_POST['txtced']);
			$ced = str_replace(".", "", $ced);
			$ced = str_replace(",", "", $ced);
			$ced = str_replace("-", "", $ced);
			$nom=trim($_POST['txtnom']);
			$nom2=trim($_POST['txtnom2']);
			$ape1=trim($_POST['txtape1']);
			$ape2=trim($_POST['txtape2']);
			switch ($_SESSION['dat_est_may']) {
				case '1':
					$nom = mb_convert_case($nom, MB_CASE_TITLE, "UTF-8");
					$nom2 = mb_convert_case($nom2, MB_CASE_TITLE, "UTF-8");
					$ape1 = mb_convert_case($ape1, MB_CASE_TITLE, "UTF-8");
					$ape2 = mb_convert_case($ape2, MB_CASE_TITLE, "UTF-8");
					break;
				case '2':
					$nom = strtoupper(strtr($nom, LATIN1_LC_CHARS, LATIN1_UC_CHARS));
					$nom2 = strtoupper(strtr($nom2, LATIN1_LC_CHARS, LATIN1_UC_CHARS));
					$ape1 = strtoupper(strtr($ape1, LATIN1_LC_CHARS, LATIN1_UC_CHARS));
					$ape2 = strtoupper(strtr($ape2, LATIN1_LC_CHARS, LATIN1_UC_CHARS));
					break;
			}
			$fec_nac=trim($_POST['txtfec_nac']);
			$es_acu=trim($_POST['txtes_acu']);
			$viv=trim($_POST['txtviv']);
			$pai_dir="";
			$ciu_dir="";
			$dir="";
			if($viv!="S"){
				$pai_dir=trim($_POST['txtpai_dir']);
				$dep_dir=trim($_POST['txtdep_dir']);
				$ciu_dir=trim($_POST['txtciu_dir']);
				$dir=trim($_POST['txtdir']);
			}
			$cel=trim($_POST['txtcel']);
			$cor=trim($_POST['txtcor']);
			$niv_acad=trim($_POST['txtniv_acad']);
			$pro=trim($_POST['txtpro']);
			$emp=trim($_POST['txtemp']);
			$car=trim($_POST['txtcar']);
			$tel_emp=trim($_POST['txttel_emp']);
			$es_gra=trim($_POST['txtes_gra']);
			$ano_gra=trim($_POST['txtano_gra']);
			if($es_gra!='S'){
				$ano_gra=0;
			}

			@session_start();
			$ano=$_SESSION['ano_lec'];
			if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){$ano=$_SESSION['ano_mat'];}
			if(isset($_SESSION['separar_cupo'])){if($_SESSION['separar_cupo']=='1'){$ano=$_SESSION['ano_lec'];}}
			if((($_SESSION['categoria']=="empleados") and (($_SESSION['tip']=='0')||($_SESSION['tip']=='17')))||($_SESSION['coo']=='1')||($_SESSION['inscripcion']=='1')){
				if($id==""){
					$obj_bd = new data ();
					$obj_bd->bd_base($this->bdatos_pacad.$ano);
					$obj_bd->bd_consultar("Select * from m13t where (cod_est='".$cod_est."')");				
					if ($obj_bd->numregistros==0)
					{
						$obj_bd2 = new data ();
						$obj_bd2->bd_base($this->bdatos_pacad.$ano);
						$campos="cod_est, niv_acad, nom, nom2, ape1, ape2, ced, viv, pro, car, cel, cor, emp, tel_emp, tip_doc, fec_ven_doc, pai_exp, dep_exp, ciu_exp, otr_ciu_exp, fec_nac, es_acu, reg_pad, dir, pai_dir, dep_dir, ciu_dir, es_gra, ano_gra";
						$valores="'$cod_est', '$niv_acad', '$nom', '$nom2', '$ape1', '$ape2', '$ced', '$viv', '$pro', '$car', '$cel', '$cor', '$emp', '$tel_emp', '$tip_doc', '$fec_ven_doc', '$pai_exp', '$dep_exp', '$ciu_exp', '$otr_ciu_exp', '$fec_nac', '$es_acu', '$reg_pad', '$dir', '$pai_dir', '$dep_dir', '$ciu_dir','$es_gra','$ano_gra'";
						$obj_bd2->bd_insertar('m13t',$campos,$valores);

						if(($_SESSION['inscripcion']=='1')){
							$pag=$obj_fun->encrypt('inscripciones_estudiantes_formulario4');
							$condicion="(cod_est='".$cod_est."') and (n_for<=3)";
							$valores="n_for='4'";
							$obj_bd2 = new data ();
							$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);
							$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);				
						}else{
							$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario4');								
						}
						$opcion="4";
						print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
					}else{
						$texto='ADVERTENCIA!!. \\n \\n El código '.$cod_est.' ya ha sido asignado a otro estudiante';
						print "<script>alert('".$texto."')</script>";
						print "<script>window.history.back();</script>";
					}
				}else{
					$obj_bd = new data ();
					$obj_bd->bd_base($this->bdatos_pacad.$ano);
					$obj_bd->bd_consultar("Select * from m13t where (cod_est='".$cod_est."')");				
					if ($obj_bd->numregistros>0)
					{
						$registro=$obj_bd->bd_extraer();
						$ced_ant=$registro['ced'];
						$cor_ant=$registro['cor'];

						if($ced!=""){
							if($ced_ant!=""){
								if($ced_ant!=$ced){
									$condicion="(ced='".$ced_ant."') and (ins='{$_SESSION['ie']}') and (cat='3')";
									$valores="ced='$ced'";
									$obj_bd2 = new data ();
									$obj_bd2->bd_base_gen();
									$obj_bd2->bd_modificar_cond('m07t', $valores, $condicion);
								}
							}
						}

						$condicion="(cod_est='".$cod_est."')";
						$valores="niv_acad='$niv_acad', nom='$nom', nom2='$nom2', ape1='$ape1', ape2='$ape2', ced='$ced', viv='$viv', pro='$pro', car='$car', cel='$cel', cor='$cor', emp='$emp', tel_emp='$tel_emp',";
						$valores.="tip_doc='$tip_doc', fec_ven_doc='$fec_ven_doc', pai_exp='$pai_exp', dep_exp='$dep_exp', ciu_exp='$ciu_exp', otr_ciu_exp='$otr_ciu_exp', fec_nac='$fec_nac', es_acu='$es_acu', reg_pad='$reg_pad', dir='$dir', pai_dir='$pai_dir', dep_dir='$dep_dir', ciu_dir='$ciu_dir', es_gra='$es_gra', ano_gra='$ano_gra'";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base($this->bdatos_pacad.$ano);
						$obj_bd2->bd_modificar_cond('m13t', $valores, $condicion);
					}else{
						$obj_bd2 = new data ();
						$obj_bd2->bd_base($this->bdatos_pacad.$ano);
						$campos="cod_est, niv_acad, nom, nom2, ape1, ape2, ced, viv, pro, car, cel, cor, emp, tel_emp, tip_doc, fec_ven_doc, pai_exp, dep_exp, ciu_exp, otr_ciu_exp, fec_nac, es_acu, reg_pad, dir, pai_dir, dep_dir, ciu_dir, es_gra, ano_gra";
						$valores="'$cod_est', '$niv_acad', '$nom', '$nom2', '$ape1', '$ape2', '$ced', '$viv', '$pro', '$car', '$cel', '$cor', '$emp', '$tel_emp', '$tip_doc', '$fec_ven_doc', '$pai_exp', '$dep_exp', '$ciu_exp', '$otr_ciu_exp', '$fec_nac', '$es_acu', '$reg_pad', '$dir', '$pai_dir', '$dep_dir', '$ciu_dir','$es_gra','$ano_gra'";
						$obj_bd2->bd_insertar('m13t',$campos,$valores);

					}
					if(($_SESSION['inscripcion']=='1')){
						$pag=$obj_fun->encrypt('inscripciones_estudiantes_formulario4');
						$condicion="(cod_est='".$cod_est."') and (n_for<=3)";
						$valores="n_for='4'";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);
						$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);					
					}else{
						$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario4');								
					}
					$opcion="4";
					print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
				}
			}else{
				if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){
					$obj_bd = new data ();
					$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
					$obj_bd->bd_consultar("Select * from m13t where (cod_est='".$cod_est."')");				
					if ($obj_bd->numregistros>0)
					{
						$registro=$obj_bd->bd_extraer();
						$ced_ant=$registro['ced'];
						$cor_ant=$registro['cor'];

						if($ced!=""){
							if($ced_ant!=""){
								if($ced_ant!=$ced){
									$condicion="(ced='".$ced_ant."') and (ins='{$_SESSION['ie']}') and (cat='3')";
									$valores="ced='$ced'";
									$obj_bd2 = new data ();
									$obj_bd2->bd_base_gen();
									$obj_bd2->bd_modificar_cond('m07t', $valores, $condicion);
								}
							}
						}

						$condicion="(cod_est='".$cod_est."')";
						$valores="niv_acad='$niv_acad', nom='$nom', nom2='$nom2', ape1='$ape1', ape2='$ape2', ced='$ced', viv='$viv', pro='$pro', car='$car', cel='$cel', cor='$cor', emp='$emp', tel_emp='$tel_emp',";
						$valores.="tip_doc='$tip_doc', fec_ven_doc='$fec_ven_doc', pai_exp='$pai_exp', dep_exp='$dep_exp', ciu_exp='$ciu_exp', otr_ciu_exp='$otr_ciu_exp', fec_nac='$fec_nac', es_acu='$es_acu', reg_pad='$reg_pad', dir='$dir', pai_dir='$pai_dir', dep_dir='$dep_dir', ciu_dir='$ciu_dir', es_gra='$es_gra', ano_gra='$ano_gra'";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);
						$obj_bd2->bd_modificar_cond('m13t', $valores, $condicion);
					}else{
						$obj_bd2 = new data ();
						$obj_bd2->bd_base($this->bdatos_pacad.$ano);
						$campos="cod_est, niv_acad, nom, nom2, ape1, ape2, ced, viv, pro, car, cel, cor, emp, tel_emp, tip_doc, fec_ven_doc, pai_exp, dep_exp, ciu_exp, otr_ciu_exp, fec_nac, es_acu, reg_pad, dir, pai_dir, dep_dir, ciu_dir, es_gra, ano_gra";
						$valores="'$cod_est', '$niv_acad', '$nom', '$nom2', '$ape1', '$ape2', '$ced', '$viv', '$pro', '$car', '$cel', '$cor', '$emp', '$tel_emp', '$tip_doc', '$fec_ven_doc', '$pai_exp', '$dep_exp', '$ciu_exp', '$otr_ciu_exp', '$fec_nac', '$es_acu', '$reg_pad', '$dir', '$pai_dir', '$dep_dir', '$ciu_dir','$es_gra','$ano_gra'";
						$obj_bd2->bd_insertar('m13t',$campos,$valores);

					}
				
					$condicion="(cod_est='".$cod_est."') and (n_for<=3)";
					$valores="n_for='4'";
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);
					$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);
				}

				$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario4');
				$opcion="4";
				print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
			}
		}
	}

	function secretaria_estudiantes_formulario4($portal)
	{
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		@session_start();
		$ano=$_SESSION['ano_lec'];
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){$ano=$_SESSION['ano_mat'];}
		if(isset($_SESSION['separar_cupo'])){if($_SESSION['separar_cupo']=='1'){$ano=$_SESSION['ano_lec'];}}
		$requerido="";
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){
			$requerido=" required";
		}
		$solo_lectura=" readonly";
		if((($_SESSION['categoria']=="empleados") and (($_SESSION['tip']=='0')||($_SESSION['tip']=='17')))||($_SESSION['coo']=='1')||($_SESSION['inscripcion']=='1')||($_SESSION['act_dat_res']=='1')){
			$solo_lectura="";
		}
		$obj_fun= new functions();
		$texto.=$this->menu_secretaria_estudiantes_formulario($portal);

		$id=$_REQUEST['id'];
		$cp=$_REQUEST['cp'];
		$var_cp=explode(";",$cp);
		$ced_pad="";
		$ced_mad="";
		if($id!=""){
			$obj_bd = new data();
			$obj_bd->bd_base($this->bdatos_pacad.$ano);
			$obj_bd->bd_consultar("Select ced from m12t where (cod_est='".$var_cp[0]."')");
			if ($obj_bd->numregistros != 0){
				$registro = $obj_bd->bd_extraer();
				$ced_pad=$registro['ced'];
			}
			$obj_bd->bd_consultar("Select ced from m13t where (cod_est='".$var_cp[0]."')");
			if ($obj_bd->numregistros != 0){
				$registro = $obj_bd->bd_extraer();
				$ced_mad=$registro['ced'];
			}
			$obj_bd->bd_consultar("Select * from m11t where (cod_est='".$var_cp[0]."')");
			if ($obj_bd->numregistros != 0){
				$registro = $obj_bd->bd_extraer();
			}
		}
		$obj_bd2 = new data ();
		$obj_bd2->bd_base_gen();

		$pag=$obj_fun->encrypt($portal."_estudiantes_formulario_guardar4");
		$pag1=$obj_fun->encrypt($portal."_estudiantes_formulario3");
		$opcion="3";
		$texto.="
				<form action='page.php?p=$pag&cp=$cp&id=$id&c=$codenc&n=$nomenc&g=$graenc' method='post' name='frm' enctype='multipart/form-data'>
					<div id='encabezado'><h2>Responsable de Pagos Año Lectivo $ano</h2></div>
					<div id='formulario' style='width:75%; display:inline-block;'>
						<ul>
							<li>
						        <label for='txtpar'>Parentesco:</label>
						        <input style='width:5%; font-size:12px;' type='radio' id='txtpar' name='txtpar' onClick='CargarDatosPadre(this.value,&quot;{$var_cp[0]}&quot;,&quot;$requerido&quot;)' value='P'";if($obj_bd->numregistros != 0){if($registro['ced']==$ced_pad){$texto.=" checked";}else{if($registro['par']=="P"){$texto.=" checked";}}}else{$texto.=" checked";}$texto.=" ";if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" disabled";}}$texto.="/>Padre
						        <input style='width:5%; font-size:12px;' type='radio' id='txtpar' name='txtpar' onClick='CargarDatosPadre(this.value,&quot;{$var_cp[0]}&quot;,&quot;$requerido&quot;)' value='M'";if($obj_bd->numregistros != 0){if($registro['ced']==$ced_mad){$texto.=" checked";}else{if($registro['par']=="M"){$texto.=" checked";}}}else{$texto.=" checked";}$texto.=" ";if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" disabled";}}$texto.="/>Madre
						        <input style='width:5%; font-size:12px;' type='radio' id='txtpar' name='txtpar' onClick='CargarDatosPadre(this.value,&quot;{$var_cp[0]}&quot;,&quot;$requerido&quot;)' value='O'";if($obj_bd->numregistros != 0){if(($registro['ced']!=$ced_pad)&&($registro['ced']!=$ced_mad)){$texto.=" checked";}}else{$texto.=" checked";}$texto.=" ";if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" disabled";}}$texto.="/>Otro
						    </li>";
		if($_SESSION['dat_acu']!="1"){
			$texto.="		
						    <li>
						        <label for='txtnom1'>Nombre Completo:</label>
						        <input type='text' id='txtnom1' name='txtnom1' value='{$registro['nom1']}' ".$requerido." ";if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" readonly";}}$texto.="/>
						        <input type='hidden' id='txtnom2' name='txtnom2' value=''/>
						        <input type='hidden' id='txtape1' name='txtape1' value=''/>
						        <input type='hidden' id='txtape2' name='txtape2' value=''/>
						    </li>";
		}else{
			$texto.="		<li>
								<label for='txtnom1'>Primer Nombre:</label>
						        <input type='text' id='txtnom1' name='txtnom1' autofocus value='{$registro['nom1']}'";if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" readonly";}}$texto.=" ".$requerido."/>
						    </li>
						    <li>
						        <label for='txtnom2'>Segundo Nombre:</label>
						        <input type='text' id='txtnom2' name='txtnom2' value='{$registro['nom2']}'";if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" readonly";}}$texto.=" />
						    </li>
						    <li>
						        <label for='txtape1'>Primer Apellido:</label>
						        <input type='text' id='txtape1' name='txtape1' value='{$registro['ape1']}'";if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" readonly";}}$texto.=" ".$requerido."/>
						    </li>
						    <li>
						        <label for='txtape2'>Segundo Apellido:</label>
						        <input type='text' id='txtape2' name='txtape2' value='{$registro['ape2']}'";if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" readonly";}}$texto.=" />
						    </li>";
		}
		$texto.="			<li>
					        <label for='txttip_doc'>Tipo de Documento:</label>
						        <select name='txttip_doc' id='txttip_doc'>
									  <option value='CC' ";if(($registro['tip_doc']=="CC")||($registro['tip_doc']=="")){$texto.=" Selected";}$texto.=">Cédula de Ciudadanía</option>
									  <option value='CE' ";if($registro['tip_doc']=="CE"){$texto.=" Selected";}$texto.=">Cédula de Extranjería</option>
									  <option value='PA' ";if($registro['tip_doc']=="PA"){$texto.=" Selected";}$texto.=">Pasaporte</option>
									  <option value='OT' ";if($registro['tip_doc']=="OT"){$texto.=" Selected";}$texto.=">Otro</option>	
								</select>
							</li>
							<li>
						        <label for='txtced'>Número de Documento:</label>
						        <input type='hidden' id='txtced_ant' name='txtced_ant' value='{$registro['ced']}'>
						        <input type='text' id='txtced' name='txtced' onKeyDown='return solo_digitos(event)' value='{$registro['ced']}'";if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" readonly";}}$texto.=" ".$requerido."/>";
		if($registro['ced']!=""){
				$obj_bd2->bd_consultar("SELECT ced, nom_usu FROM m07t where (ins='".$_SESSION['ie']."') and (ced='{$registro['ced']}') and (cat='3')");				
				if ($obj_bd2->numregistros > 0){
					$reg_m07t = $obj_bd2->bd_extraer();
					$texto.="	<img src='img/chulito.png' width='20' height='20' title='Registrado, nombre de usuario: ".$obj_fun->decrypt($reg_m07t['nom_usu'])."'>";
				}
		}				        
		$texto.="
						       </li>";
		if($_SESSION['dir_dian']=="1"){
			$texto.="		<li>
						        <label for='txtdir'>Dirección Formato DIAN:</label>
								<input type='text' id='txtdir' name='txtdir' title='{$registro['dir']}' value='";if($registro['dir_nor']!=''){$texto.=$registro['dir'];}else{$texto.=$registro['dir_nor'];}$texto.="'".$requerido." onClick='mostrar_direccion_dian3(this.id,&quot;".$registro['dir_nor']."&quot;)' onKeyDown='mostrar_direccion_dian2(event,this.id,&quot;".$registro['dir_nor']."&quot;)'/>			
								<button type='button' class='bot_for' id='btncrear' onclick='mostrar_direccion_dian(this.id,&quot;".$registro['dir_nor']."&quot;)'>Formato DIAN</button>
							</li>
							<li>
								<label for='txtdir'>Dirección Normal:</label>
								<input type='text' id='txtdir_nor' name='txtdir_nor' value='";if($registro['dir_nor']!=''){$texto.=$registro['dir_nor'];}else{$texto.=$registro['dir'];}$texto.="' readonly/>";
		}else{
			$texto.="		<li>
						        <label for='txtdir'>Dirección:</label>
								<input type='text' id='txtdir' name='txtdir' title='{$registro['dir']}' value='{$registro['dir']}'".$requerido."/>
								<input type='hidden' id='txtdir_nor' name='txtdir_nor' value='{$registro['dir_nor']}'/>";
		}
		$texto.="		    	
								<input type='hidden' id='txtbit_dir_nor' name='txtbit_dir_nor' value='{$registro['bit_dir_nor']}'/>
							</li>
							<li id='lipai_dir' style='display: ".$ver_dir.";'>
						    	<label for='txtpai_dir'>Lugar de Residencia</label>";
								$texto.="<select name='txtpai_dir' id='txtpai_dir' onChange='seleccionar_pais_residencia(this.id,&quot;$requerido&quot;)' ".$requerido.">";
								$texto.="	<option value='' selected>...</option>";
								
								$obj_bd2->bd_consultar("SELECT cod, des FROM m35t order by des");
								if ($obj_bd2->numregistros > 0){
									$i=1;
									while ($i<=$obj_bd2->numregistros){
										$registro2 = $obj_bd2->bd_extraer();
										$cod=$registro2["cod"];
										$des=$registro2["des"];
										$texto.="<option value='$cod'";if($cod==$registro['pai_dir']){$texto.=" selected";}$texto.=">$des</option>";
										$i=$i+1;
									}
								}
								$texto.="</select>
						    </li>";
						    if(($registro['pai_dir']!='169')&&($registro['pai_dir']!='')){
						    	$texto.="<li id='lidep_dir' style='display: none;'>";
						    }else{
						    	$texto.="<li id='lidep_dir' style='display: ".$ver_dir.";'>";
						    }				    
						    $texto.="
						    	<label for='txtdep_dir'></label>";
								$origen="txtdep_dir";
							    $destino='txtciu_dir';
							    $ref=1;
								$texto.="<select name='txtdep_dir' id='txtdep_dir' onChange='cargaCiudades(&quot;$origen&quot;,&quot;$destino&quot;,&quot;$requerido&quot;)' ";if($registro['pai_dir']=='169'){$texto.=$requerido;}$texto.=">";
								$texto.="	<option value=''>...</option>";
								$obj_bd2->bd_consultar("SELECT cod, des FROM m23t order by des");
								if ($obj_bd2->numregistros > 0){
									$i=1;
									while ($i<=$obj_bd2->numregistros){
										$registro2 = $obj_bd2->bd_extraer();
										$cod=$registro2["cod"];
										$des=$registro2["des"];
										$texto.="<option value='$cod'";if($cod==$registro['dep_dir']){$texto.=" selected";}$texto.=">$des</option>";
										$i=$i+1;
									}
								}
								$texto.="</select>
					        </li>";
						    if(($registro['pai_dir']!='169')&&($registro['pai_dir']!='')){
						    	$texto.="<li id='liciu_dir' style='display: none;'>";
						    }else{
						    	$texto.="<li id='liciu_dir' style='display: ".$ver_dir.";'>";
						    }				    
						    $texto.="
						    	<label for='txtciu_dir'></label>";
						    	$texto.="<select name='txtciu_dir' id='txtciu_dir' ";if($registro['pai_dir']=='169'){$texto.=$requerido;}$texto.=">";
								$texto.="	<option value=''>...</option>";
								$obj_bd2->bd_consultar("SELECT cod, des FROM m24t where (cod_dep='{$registro['dep_dir']}') order by des");
								if ($obj_bd2->numregistros > 0){
									$i=1;
									while ($i<=$obj_bd2->numregistros){
										$registro2 = $obj_bd2->bd_extraer();
										$cod=$registro2["cod"];
										$des=$registro2["des"];
										$texto.="<option value='$cod'";if($cod==$registro['ciu_dir']){$texto.=" selected";}$texto.=">$des</option>";
										$i=$i+1;
									}
								}
								$texto.="</select>
					       	</li>
							<li>
						        <label for='txttel'>Teléfono:</label>
						        <input type='text' id='txttel' name='txttel' placeholder='Si no tiene teléfono fijo digite: No Aplica o No Reporta' value='{$registro['tel']}'".$requerido."/>
						       </li>
							<li>
						        <label for='txtcel'>Celular:</label>
						        <input type='text' id='txtcel' name='txtcel' value='{$registro['cel']}'".$requerido." placeholder='Número de Celular que admita llamadas'/>
						       </li>
						    <li>
						        <label for='txtcor'>Email:</label>
						        <input type='email' id='txtcor' name='txtcor' value='{$registro['cor']}'".$requerido."/>
						    </li>
						    <li>
						    	<label style='width: 30%; display: inline-block;'>Actividad Económica Principal:</label>
						    	<div style='width: 60%; display: inline-block;'>
						    		<input type='radio' style='width: 10%; display: inline-block;' id='optact_eco_pri0' name='optact_eco_pri' ".$requerido." value='0' ";if($registro['act_eco_pri']=="0"){$texto.=" checked";}$texto.="><label style='width: 20%; display: inline-block;' for='optact_eco_pri0'>Empleado</label>
						    		<input type='radio' style='width: 10%; display: inline-block;' id='optact_eco_pri1' name='optact_eco_pri' ".$requerido." value='1' ";if($registro['act_eco_pri']=="1"){$texto.=" checked";}$texto.="><label style='width: 20%; display: inline-block;' for='optact_eco_pri1'>Independiente</label>
						    		<input type='radio' style='width: 10%; display: inline-block;' id='optact_eco_pri2' name='optact_eco_pri' ".$requerido." value='2' ";if($registro['act_eco_pri']=="2"){$texto.=" checked";}$texto.="><label style='width: 20%; display: inline-block;' for='optact_eco_pri2'>Pensionado</label>
						    	</div>
						    </li>
							<li><br></li>
						</ul>
					</div>
					<div style='width:20%; display:inline-block;vertical-align:top; background:#e1e4d7;border:1px solid #555;box-shadow: 0 0 3px #aaa;'>
						<img src='img/requerimientos.png' alt='!' width='30%' style='vertical-align:top;'/>
						<p style='width: 65%; display:inline-block; color:#000000;text-align:justify;font-size:0.8em;'>
						La informaci&oacute;n aqu&iacute; consignada ser&aacute; usada por las Entidades de Recaudo y por la DIAN mediante la Factura Electr&oacute;nica.	
						</p>
					</div>
					<div id='encabezado'><h2>Acudiente Adicional</h2></div>
					<div id='formulario' style='width: 75%; display:inline-block;'>
						<ul>
							<li>
						        <label for='txtced_con_adi'>Número de Documento:</label>
						        <input type='number' id='txtced_con_adi' name='txtced_con_adi' value='{$registro['ced_con_adi']}'";if($registro['cor_con_adi']!=""){$texto.=" required";}$texto.="/>";
		if($registro['ced_con_adi']!=""){
				$obj_bd2->bd_consultar("SELECT ced, nom_usu FROM m07t where (ins='".$_SESSION['ie']."') and (ced='{$registro['ced_con_adi']}') and (cat='3')");				
				if ($obj_bd2->numregistros > 0){
					$reg_m07t = $obj_bd2->bd_extraer();
					$texto.="	<img src='img/chulito.png' width='20' height='20' title='Registrado, nombre de usuario: ".$obj_fun->decrypt($reg_m07t['nom_usu'])."'>";
				}
		}				        
		$texto.="
						    </li>
						    <li>
						        <label for='txtcon_adi'>Nombre:</label>
						        <input type='text' id='txtcon_adi' name='txtcon_adi' value='{$registro['con_adi']}' onBlur='validar_parentesco_con_adi(this.id,&quot;$requerido&quot;)'/>
						    </li>
						    <li>
							    <label for='txtpar_con_adi'>Parentesco:</label>
								    <select name='txtpar_con_adi' id='txtpar_con_adi' onChange='validar_otro_parentesco_con_adi(this.id,&quot;$requerido&quot;)'";if($registro['con_adi']!=""){$texto.=" ".$requerido;}$texto.=">
										<option value=''>...</option>";
									$obj_bd2->bd_consultar("SELECT des FROM m51t order by id");				
									if ($obj_bd2->numregistros > 0){		
										$i=1;
										while ($i<=$obj_bd2->numregistros){
											$registro2 = $obj_bd2->bd_extraer();		  
											$des=$registro2["des"];
											$texto.="<option value='$des'";if($des==$registro['par_con_adi']){$texto.=" selected";}$texto.=">$des</option>";
											$i=$i+1;
										}
									}
							$texto.="</select>
					        </li>";
		if($registro['par_con_adi']=='Otro'){
			$texto.="		<li id='liotr_par_con_adi' style='display: block;'>";
		}else{
			$texto.="		<li id='liotr_par_con_adi' style='display: none;'>";
		}
		$texto.="				<label for='txtotr_par_con_adi' style='text-align: right;'>Cual?</label>
						        <input type='text' id='txtotr_par_con_adi' name='txtotr_par_con_adi' value='{$registro['otr_par_con_adi']}' ";if($registro['par_con_adi']=='Otro'){$texto.=" ".$requerido;}$texto.="/>
						    </li>
							<li>
						        <label for='txttel_con_adi'>Teléfono Contacto:</label>
						        <input type='text' id='txttel_con_adi' name='txttel_con_adi' value='{$registro['tel_con_adi']}' ";if($registro['con_adi']!=""){$texto.=" ".$requerido;}$texto.="/>
						    </li>
						    <li>
						        <label for='txtcor_con_adi'>Email:</label>
						        <input type='email' id='txtcor_con_adi' name='txtcor_con_adi' value='{$registro['cor_con_adi']}' onChange='email_acudiente(this.id)'/>
						    </li>
						    <li>
						        <label for='txtres_rec' style='width:100%;'>Restricciones para recoger al estudiante:</label>
						        <textarea id='txtres_rec' name='txtres_rec' style='width:100%;' placeholder='Escriba nombres o detalles de la restricción para entregar al estudiante'>{$registro['res_rec']}</textarea>
						    </li>
						    <li><br></li>
						</ul>
					</div>
					<div id='formulario' style='width: 20%; display:inline-block;'>
					</div>
				</div>
				<div id='formulario'>
					<ul>
						<li>
							<button type='button' class='bot_for' id='anterior' onclick='ejecutar(&quot;page.php?p=$pag1&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc&quot;)'><< Anterior</button>
							<button type='submit' id='btnenviar' class='bot_for' onclick='' title=''>Siguiente >></button>
						</li>
					</ul>
				</div>";
		$texto.="	
			</form>";
		
		return $texto;		
	}

	function secretaria_estudiantes_formulario_guardar4($portal)
	{
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		$obj_fun= new functions();
		$id=$_REQUEST['id'];
		$cp=$_REQUEST['cp'];
		$var_cp=explode(";",$cp);

		$cod_est=trim($var_cp[0]);
		$par=trim($_POST['txtpar']);
		$nom1=trim($_POST['txtnom1']);
		$nom2=trim($_POST['txtnom2']);
		$ape1=trim($_POST['txtape1']);
		$ape2=trim($_POST['txtape2']);
		$tip_doc=$_POST['txttip_doc'];
		$ced_ant=trim($_POST['txtced_ant']);
		$ced=trim($_POST['txtced']);
		$ced = str_replace(".", "", $ced);
		$ced = str_replace(",", "", $ced);
		$ced = str_replace("-", "", $ced);
		$dir=trim($_POST['txtdir']);
		$dir_nor=trim($_POST['txtdir_nor']);
		$bit_dir_nor=trim($_POST['txtbit_dir_nor']);
		$pai_dir=trim($_POST['txtpai_dir']);
		$dep_dir=trim($_POST['txtdep_dir']);
		$ciu_dir=trim($_POST['txtciu_dir']);
		$tel=trim($_POST['txttel']);
		$cel=trim($_POST['txtcel']);
		$cor=trim($_POST['txtcor']);
		$act_eco_pri=trim($_POST['optact_eco_pri']);
		$con_adi=trim($_POST['txtcon_adi']);
		$par_con_adi=trim($_POST['txtpar_con_adi']);
		$otr_par_con_adi=trim($_POST['txtotr_par_con_adi']);
		if($con_adi==""){
			$par_con_adi="";
			$otr_par_con_adi="";
		}else{
			if($par_con_adi!="Otro"){
				$otr_par_con_adi="";	
			}
		}
		$cor_con_adi=trim($_POST['txtcor_con_adi']);
		$tel_con_adi=trim($_POST['txttel_con_adi']);
		$ced_con_adi=trim($_POST['txtced_con_adi']);
		$res_rec=trim($_POST['txtres_rec']);

		switch ($_SESSION['dat_est_may']) {
			case '1':
				$nom1 = mb_convert_case($nom1, MB_CASE_TITLE, "UTF-8");
				$nom2 = mb_convert_case($nom2, MB_CASE_TITLE, "UTF-8");
				$ape1 = mb_convert_case($ape1, MB_CASE_TITLE, "UTF-8");
				$ape2 = mb_convert_case($ape2, MB_CASE_TITLE, "UTF-8");
				$con_adi = mb_convert_case($con_adi, MB_CASE_TITLE, "UTF-8");
				break;
			case '2':
				$nom1 = strtoupper(strtr($nom1, LATIN1_LC_CHARS, LATIN1_UC_CHARS));
				$nom2 = strtoupper(strtr($nom2, LATIN1_LC_CHARS, LATIN1_UC_CHARS));
				$ape1 = strtoupper(strtr($ape1, LATIN1_LC_CHARS, LATIN1_UC_CHARS));
				$ape2 = strtoupper(strtr($ape2, LATIN1_LC_CHARS, LATIN1_UC_CHARS));
				$con_adi = strtoupper(strtr($con_adi, LATIN1_LC_CHARS, LATIN1_UC_CHARS));
				break;
		}
		@session_start();
		$ano=$_SESSION['ano_lec'];
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){$ano=$_SESSION['ano_mat'];}
		if(isset($_SESSION['separar_cupo'])){if($_SESSION['separar_cupo']=='1'){$ano=$_SESSION['ano_lec'];}}
		if((($_SESSION['categoria']=="empleados") and (($_SESSION['tip']=='0')||($_SESSION['tip']=='17')))||($_SESSION['coo']=='1')||($_SESSION['inscripcion']=='1')){
			if($id==""){
				$obj_bd = new data ();
				$obj_bd->bd_base($this->bdatos_pacad.$ano);
				$obj_bd->bd_consultar("Select * from m11t where (cod_est='".$cod_est."')");				
				if ($obj_bd->numregistros==0)
				{
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$campos="cod_est, par, nom1, nom2, ape1, ape2, tip_doc, ced, dir, dir_nor, bit_dir_nor, pai_dir, dep_dir, ciu_dir, tel, cel, cor, act_eco_pri, con_adi, par_con_adi, otr_par_con_adi, tel_con_adi, cor_con_adi, ced_con_adi, res_rec";
					$valores="'$cod_est', '$par', '$nom1', '$nom2', '$ape1', '$ape2', '$tip_doc', '$ced', '$dir', '$dir_nor', '$bit_dir_nor', '$pai_dir', '$dep_dir', '$ciu_dir', '$tel', '$cel', '$cor', '$act_eco_pri', '$con_adi', '$par_con_adi', '$otr_par_con_adi', '$tel_con_adi', '$cor_con_adi', '$ced_con_adi', '$res_rec'";
					$obj_bd2->bd_insertar('m11t',$campos,$valores);

					if (($_SESSION['inscripcion']=='1')) {
						$pag=$obj_fun->encrypt('inscripciones_estudiantes_formulario5');
						$condicion="(cod_est='".$cod_est."') and (n_for<=4)";
						$valores="n_for='5'";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base($this->bdatos_pacad.$ano);
						$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);
					} else {
						$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario5');
					}
					$this->enviarEstudianteCartera($cod_est,$ano);
					$opcion="5";
					print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
				}else{
					$texto='ADVERTENCIA!!. \\n \\n Este código ya ha sido asignado a otro estudiante';
					print "<script>alert('".$texto."')</script>";
					print "<script>window.history.back();</script>";
				}
			}else{
				$obj_bd = new data ();
				$obj_bd->bd_base($this->bdatos_pacad.$ano);
				$obj_bd->bd_consultar("Select * from m11t where (cod_est='".$cod_est."')");
				if ($obj_bd->numregistros>0)
				{
					$r = $obj_bd->bd_extraer();
					$ced_con_adi_ant=$r['ced_con_adi'];

					$condicion="(cod_est='".$cod_est."')";
					$valores="cod_est='$cod_est', par='$par', nom1='$nom1', nom2='$nom2', ape1='$ape1', ape2='$ape2', tip_doc='$tip_doc', ced='$ced', dir='$dir', dir_nor='$dir_nor', bit_dir_nor='$bit_dir_nor', pai_dir='$pai_dir', dep_dir='$dep_dir', ciu_dir='$ciu_dir', tel='$tel', ";
					$valores.="cel='$cel', cor='$cor', act_eco_pri='$act_eco_pri', con_adi='$con_adi', par_con_adi='$par_con_adi', otr_par_con_adi='$otr_par_con_adi', tel_con_adi='$tel_con_adi', cor_con_adi='$cor_con_adi', ced_con_adi='$ced_con_adi', res_rec='$res_rec'";
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$obj_bd2->bd_modificar_cond('m11t', $valores, $condicion);

					if($ced_ant!=$ced){
						$condicion="(cod_est='".$cod_est."')";
						$valores="pas_rea='2'";
						$obj_bd2->bd_modificar_cond('m59t', $valores, $condicion);
					}

				}else{
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$campos="cod_est, par, nom1, nom2, ape1, ape2, tip_doc, ced, dir, dir_nor, bit_dir_nor, pai_dir, dep_dir, ciu_dir, tel, cel, cor, act_eco_pri, con_adi, par_con_adi, otr_par_con_adi, tel_con_adi, cor_con_adi, ced_con_adi, res_rec";
					$valores="'$cod_est', '$par', '$nom1', '$nom2', '$ape1', '$ape2', '$tip_doc', '$ced', '$dir', '$dir_nor', '$bit_dir_nor', '$pai_dir', '$dep_dir', '$ciu_dir', '$tel', '$cel', '$cor', '$act_eco_pri', '$con_adi', '$par_con_adi', '$otr_par_con_adi', '$tel_con_adi', '$cor_con_adi', '$ced_con_adi', '$res_rec'";
					$obj_bd2->bd_insertar('m11t',$campos,$valores);

				}

				if (($_SESSION['inscripcion']=='1')) {
					$pag=$obj_fun->encrypt('inscripciones_estudiantes_formulario5');
					$condicion="(cod_est='".$cod_est."') and (n_for<=4)";
					$valores="n_for='5'";
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);
				} else {
					$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario5');
				}

				$this->enviarEstudianteCartera($cod_est,$ano);
				
				$opcion="5";
				print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
			}
		}else{
			if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){
				$obj_bd = new data ();
				$obj_bd->bd_base($this->bdatos_pacad.$ano);
				$obj_bd->bd_consultar("Select * from m11t where (cod_est='".$cod_est."')");				
				if ($obj_bd->numregistros>0)
				{
					$r = $obj_bd->bd_extraer();
					$ced_con_adi_ant=$r['ced_con_adi'];

					$condicion="(cod_est='".$cod_est."')";
					$valores="par='$par', nom1='$nom1', nom2='$nom2', ape1='$ape1', ape2='$ape2', tip_doc='$tip_doc', ced='$ced', dir='$dir', dir_nor='$dir_nor', bit_dir_nor='$bit_dir_nor', tel='$tel', pai_dir='$pai_dir', dep_dir='$dep_dir', ciu_dir='$ciu_dir',";
					$valores.="cel='$cel', cor='$cor', act_eco_pri='$act_eco_pri', con_adi='$con_adi', par_con_adi='$par_con_adi', otr_par_con_adi='$otr_par_con_adi', tel_con_adi='$tel_con_adi', cor_con_adi='$cor_con_adi', ced_con_adi='$ced_con_adi', res_rec='$res_rec'";
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);
					$obj_bd2->bd_modificar_cond('m11t', $valores, $condicion);

				}else{
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);
					$campos="cod_est, par, nom1, nom2, ape1, ape2, tip_doc, ced, dir, dir_nor, bit_dir_nor, pai_dir, dep_dir, ciu_dir, tel, cel, cor, act_eco_pri, con_adi, par_con_adi, otr_par_con_adi, tel_con_adi, cor_con_adi, ced_con_adi, res_rec";
					$valores="'$cod_est', '$par', '$nom1', '$nom2', '$ape1', '$ape2', '$tip_doc', '$ced', '$dir', '$dir_nor', '$bit_dir_nor','$pai_dir','$dep_dir','$ciu_dir', '$tel', '$cel', '$cor', '$act_eco_pri', '$con_adi', '$par_con_adi', '$otr_par_con_adi', '$tel_con_adi', '$cor_con_adi', '$ced_con_adi', '$res_rec'";
					$obj_bd2->bd_insertar('m11t',$campos,$valores);

				}
				$this->enviarEstudianteCartera($cod_est,$ano);

				$condicion="(cod_est='".$cod_est."') and (n_for<=4)";
				$valores="n_for='5'";
				$obj_bd2 = new data ();
				$obj_bd2->bd_base($this->bdatos_pacad.$ano);
				$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);
			}			
			$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario5');
			$opcion="5";
			print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
		}
	}

	function enviarEstudianteCartera($cod_est,$ano){
		$obj_fun= new functions();

		$msg_error="";


		$obj_bd = new data();
		$obj_bd1 = new data();

		$obj_gen = new data();
		$obj_gen->bd_base_gen();

		$obj_bd_car = new data();
		$obj_bd_car->bd_base($obj_bd_car->bdatos_car);

		$mat_tip = array();
		$obj_gen->bd_consultar("Select * from m25t order by cod","no");
		if ($obj_gen->numregistros > 0){
			$i=0;
			while ($i<$obj_gen->numregistros) {
				$reg_m25t = $obj_gen->bd_extraer();
				$mat_tip[$reg_m25t['cod']]=$reg_m25t['sig'];
				$i++;
			}
		}

		$mat_cod_pos = array();
		$obj_gen->bd_consultar("Select * from m53t order by cod_ciu","no");
		if ($obj_gen->numregistros > 0){
			$i=0;
			while ($i<$obj_gen->numregistros) {
				$reg_m53t = $obj_gen->bd_extraer();
				$mat_cod_pos[$reg_m53t['cod_ciu']]=$reg_m53t['cod_pos'];
				$i++;
			}
		}

		$obj_bd->bd_consultar("Select * from m10t where cod_est='$cod_est'","no");
		if ($obj_bd->numregistros > 0){
			$aut_token = $obj_fun->GetauthToken();
			$i=0;
			while ($i<$obj_bd->numregistros) {
				$reg_m10t = $obj_bd->bd_extraer();

				$documento = array();

				$mat_ape = explode(" ", $reg_m10t['ape_est']);
				$ape = array("","");
				$n_ape=0;
				foreach ($mat_ape as $key => $parte_apellido) {
					if(strlen($parte_apellido)>3){
						$ape[$n_ape].=$parte_apellido." ";
						$n_ape=1;
					}else{
						switch (strtoupper($parte_apellido)) {
							case 'DE':
							case 'DEL':
							case 'EL':
							case 'LA':
							case 'LOS':
							case 'LAS':
								$ape[$n_ape].=$parte_apellido." ";
								break;
							default:
								$ape[$n_ape].=$parte_apellido." ";
								$n_ape=1;
						}
					}
				}
				$mat_nom = explode(" ", $reg_m10t['nom_est']);
				$nom = array("","");
				$n_nom=0;
				foreach ($mat_nom as $key => $parte_nombre) {
					if(strlen($parte_nombre)>3){
						$nom[$n_nom].=$parte_nombre." ";
						$n_nom=1;
					}else{
						switch (strtoupper($parte_nombre)) {
							case 'DE':
							case 'DEL':
							case 'EL':
							case 'LA':
							case 'LOS':
							case 'LAS':
								$nom[$n_nom].=$parte_nombre." ";
								break;
							default:
								$nom[$n_nom]=$parte_nombre." ";
								$n_nom=1;
						}
					}
				}

				$documento['estudiante'] = [
		        	"codigo" => $reg_m10t['cod_est'],
		        	"primerApellido" => $ape[0],
				    "segundoApellido" => $ape[1],
				    "primerNombre" => $nom[0],
				    "segundoNombre" => $nom[1],
				    "grado" => $reg_m10t['gru'],
				    "anoLectivo" => $_SESSION['ano_lec'],
				    "tipoDocumento" => $reg_m10t['tip_doc']!="" ? $mat_tip[$reg_m10t['tip_doc']] : "RC",
				    "numeroDocumento" => $reg_m10t['num_doc'],
				    "nuevo" => $reg_m10t['nue'],
				    "matriculado" => $reg_m10t['mat']
		        ];

		        $obj_bd1->bd_consultar("Select * from m12t where (cod_est='".$reg_m10t['cod_est']."') and (ced!='')","no");
				if ($obj_bd1->numregistros > 0){
					$reg_m12t = $obj_bd1->bd_extraer();


					$documento['padre'] = [
						"tipoDocumento" => $reg_m12t['tip_doc'],
					    "numeroDocumento" => $reg_m12t['ced'],
					    "nombre" => $reg_m12t['nom'].($reg_m12t['nom2']!='' ? ' '.$reg_m12t['nom2']:'').($reg_m12t['ape1']!='' ? ' '.$reg_m12t['ape1']:'').($reg_m12t['ape2']!='' ? ' '.$reg_m12t['ape2']:''),
					    "telefono" => $reg_m12t['cel'],
					    "direccion" => $reg_m12t['dir'],
					    "email" => $reg_m12t['cor']
					  ];
				}

				$obj_bd1->bd_consultar("Select * from m13t where (cod_est='".$reg_m10t['cod_est']."') and (ced!='')","no");
				if ($obj_bd1->numregistros > 0){
					$reg_m12t = $obj_bd1->bd_extraer();


					$documento['madre'] = [
						"tipoDocumento" => $reg_m12t['tip_doc'],
					    "numeroDocumento" => $reg_m12t['ced'],
					    "nombre" => $reg_m12t['nom'].($reg_m12t['nom2']!='' ? ' '.$reg_m12t['nom2']:'').($reg_m12t['ape1']!='' ? ' '.$reg_m12t['ape1']:'').($reg_m12t['ape2']!='' ? ' '.$reg_m12t['ape2']:''),
					    "telefono" => $reg_m12t['cel'],
					    "direccion" => $reg_m12t['dir'],
					    "email" => $reg_m12t['cor']
					  ];
				}
				$obj_bd1->bd_consultar("Select * from m11t where (cod_est='".$reg_m10t['cod_est']."') and (ced!='')","no");
				if ($obj_bd1->numregistros > 0){
					$reg_m12t = $obj_bd1->bd_extraer();


					$documento['responsableEconomico'] = [
						"tipoDocumento" => $reg_m12t['tip_doc'],
					    "numeroDocumento" => $reg_m12t['ced'],
					    "primerApellido" => $reg_m12t['ape1'],
						"segundoApellido" => $reg_m12t['ape2'],
						"primerNombre" => $reg_m12t['nom1'],
						"segundoNombre" => $reg_m12t['nom2'],
						"direccion" => $reg_m12t['dir'],
						"pais" => $reg_m12t['pai_dir'],
						"departamento" => $reg_m12t['dep_dir'],
						"ciudad" => $reg_m12t['ciu_dir'],
						"telefono" => $reg_m12t['tel'],                 
						"celular" => $reg_m12t['cel'],
						"email" => $reg_m12t['cor'],
						"codigoPostal" => $reg_m12t['ciu_dir']!="" ? (isset($mat_cod_pos[$reg_m12t['ciu_dir']]) ? $mat_cod_pos[$reg_m12t['ciu_dir']] : "0") : "0",
						"responsabilidadFiscal" => "R-99-PN",
						"tributos" => "ZZ"
					];
				}
				if(isset($_SESSION['ced_pro'])){
					$documento['usuario'] = $_SESSION['ced_pro']; 
				}

				$metodo = 'POST';
				$obj_bd_car->bd_consultar("select cp0 from m02t where (cp0='".$reg_m10t['cod_est']."') and (cp6='".$ano."')","no");
				if ($obj_bd_car->numregistros > 0){
					$metodo = 'PUT';
				}

				
				if($aut_token!=''){
					
		            $documentoCodificado = json_encode($documento);

		            $log = "documento: ".$documentoCodificado."\n";
		            file_put_contents('log_sincronizar_estudiantes.log',$log,FILE_APPEND);

					$url = $this->web_pag_apicar."/estudiantes";

		            $ch = curl_init($url);
		            curl_setopt_array($ch, array(
		                CURLOPT_CUSTOMREQUEST => $metodo,
		                CURLOPT_HTTPHEADER => array(
		                    'Content-Type: application/json',
		                    'authToken: '.$aut_token, 
		                ),
		                # indicar que regrese los datos, no que los imprima directamente
		                CURLOPT_POSTFIELDS => $documentoCodificado,
		                CURLOPT_RETURNTRANSFER => true,
		            ));
		            $resultado = curl_exec($ch);
		            $codigoRespuesta = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		            if($codigoRespuesta!=200){
		            	$log = "Error: ".$resultado."\n\n";
		            	file_put_contents('log_sincronizar_estudiantes.log',$log,FILE_APPEND);
		            }
		        }

				$i++;
			}
		}

	}

	function secretaria_estudiantes_formulario5($portal)
	{
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		@session_start();
		$ano=$_SESSION['ano_lec'];
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){$ano=$_SESSION['ano_mat'];}
		if(isset($_SESSION['separar_cupo'])){if($_SESSION['separar_cupo']=='1'){$ano=$_SESSION['ano_lec'];}}
		$requerido="";
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){
			$requerido=" required";
		}
		$obj_fun= new functions();
		$texto.=$this->menu_secretaria_estudiantes_formulario($portal);

		$id=$_REQUEST['id'];
		$cp=$_REQUEST['cp'];
		$var_cp=explode(";",$cp);
		if($id!=""){
			$obj_bd = new data();
			$obj_bd->bd_base($this->bdatos_pacad.$ano);
			$obj_bd->bd_consultar("Select * from m14t where (cod_est='".$var_cp[0]."')");
			if ($obj_bd->numregistros != 0){
				$registro = $obj_bd->bd_extraer();
			}
		}

		$pag=$obj_fun->encrypt($portal."_estudiantes_formulario_guardar5");
		$pag1=$obj_fun->encrypt($portal."_estudiantes_formulario4");
		$opcion="4";
		$texto.="<div id='encabezado'><h2>Personas que VIVEN con el estudiante Año Lectivo $ano</h2></div>";
		$texto.="<div id='formulario'>
					<form action='page.php?p=$pag&cp=$cp&id=$id&c=$codenc&n=$nomenc&g=$graenc' method='post' name='frm'>
						<ul>
							<li>
								<label style='width:95%; text-align:center;'>En los siguientes números NO debe contar al estudiante</label>
						    </li>
						    <li><br></li>    
							<li>
						        <label for='txtper' style='width:50%;'>Número total de personas que viven con el estudiante:</label>
						        <input style='width:15%;' type='number' id='txtper' name='txtper' min='1' value='{$registro['per']}' ".$requerido."/>
						       </li>
							<li>
						        <label for='txther' style='width:50%;'>Número de Hermanos que viven con el estudiante:</label>
						        <input style='width:15%;' type='number' id='txther' name='txther' min='0' value='{$registro['her']}' ".$requerido."/>
						       </li>
							<li>
						        <label for='txtotr' style='width:50%;'>Número de personas de otro parentesco que viven con el estudiante:</label>
						        <input style='width:15%;' type='number' id='txtotr' name='txtotr' min='0' value='{$registro['otr']}' ".$requerido."/>
						       </li>

							<li><br></li>
							<li>
								<button type='button' class='bot_for' id='anterior' onclick='ejecutar(&quot;page.php?p=$pag1&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc&quot;)'><< Anterior</button>
								<button type='submit' id='btnenviar' class='bot_for' title=''>Siguiente >></button>
							</li>
						</ul>
					</form>
				</div>";
		return $texto;		
	}
	function secretaria_estudiantes_formulario_guardar5($portal)
	{
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		$obj_fun= new functions();
		$id=$_REQUEST['id'];
		$cp=$_REQUEST['cp'];
		$var_cp=explode(";",$cp);

		$cod_est=trim($var_cp[0]);
		$per=trim($_POST['txtper']);
		$her=trim($_POST['txther']);
		$otr=trim($_POST['txtotr']);

		@session_start();
		$ano=$_SESSION['ano_lec'];
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){$ano=$_SESSION['ano_mat'];}
		if(isset($_SESSION['separar_cupo'])){if($_SESSION['separar_cupo']=='1'){$ano=$_SESSION['ano_lec'];}}
		if((($_SESSION['categoria']=="empleados") and (($_SESSION['tip']=='0')||($_SESSION['tip']=='17')))||($_SESSION['coo']=='1')||($_SESSION['inscripcion']=='1')){
			if($id==""){
				$obj_bd = new data ();
				$obj_bd->bd_base($this->bdatos_pacad.$ano);
				$obj_bd->bd_consultar("Select * from m14t where (cod_est='".$cod_est."')");				
				if ($obj_bd->numregistros==0)
				{
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$campos="cod_est, per, her, otr";
					$valores="'$cod_est', '$per', '$her', '$otr'";
					$obj_bd2->bd_insertar('m14t',$campos,$valores);

					if (($_SESSION['inscripcion']=='1')) {
						$pag=$obj_fun->encrypt('inscripciones_estudiantes_formulario6');
						$condicion="(cod_est='".$cod_est."') and (n_for<=5)";
						$valores="n_for='6'";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base($this->bdatos_pacad.$ano);
						$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);
					} else {
						$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario6');
					}
					
					$opcion="6";
					print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
				}else{
					$texto='ADVERTENCIA!!. \\n \\n Este código ya ha sido asignado a otro estudiante';
					print "<script>alert('".$texto."')</script>";
					print "<script>window.history.back();</script>";
				}
			}else{
				$obj_bd = new data ();
				$obj_bd->bd_base($this->bdatos_pacad.$ano);
				$obj_bd->bd_consultar("Select * from m14t where (cod_est='".$cod_est."')");				
				if ($obj_bd->numregistros>0)
				{
					$condicion="(cod_est='".$cod_est."')";
					$valores="per='$per', her='$her', otr='$otr'";
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$obj_bd2->bd_modificar_cond('m14t', $valores, $condicion);
				}else{
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$campos="cod_est, per, her, otr";
					$valores="'$cod_est', '$per', '$her', '$otr'";
					$obj_bd2->bd_insertar('m14t',$campos,$valores);
				}
				if (($_SESSION['inscripcion']=='1')) {
					$pag=$obj_fun->encrypt('inscripciones_estudiantes_formulario6');
					$condicion="(cod_est='".$cod_est."') and (n_for<=5)";
					$valores="n_for='6'";
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);
				} else {
					$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario6');
				}
				
				$opcion="6";
				print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
			}
		}else{
			if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){
				$obj_bd = new data ();
				$obj_bd->bd_base($this->bdatos_pacad.$ano);
				$obj_bd->bd_consultar("Select * from m14t where (cod_est='".$cod_est."')");				
				if ($obj_bd->numregistros>0)
				{
					$condicion="(cod_est='".$cod_est."')";
					$valores="per='$per', her='$her', otr='$otr'";
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$obj_bd2->bd_modificar_cond('m14t', $valores, $condicion);
				}else{
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$campos="cod_est, per, her, otr";
					$valores="'$cod_est', '$per', '$her', '$otr'";
					$obj_bd2->bd_insertar('m14t',$campos,$valores);
				}
			
				$condicion="(cod_est='".$cod_est."') and (n_for<=5)";
				$valores="n_for='6'";
				$obj_bd2 = new data ();
				$obj_bd2->bd_base($this->bdatos_pacad.$ano);
				$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);
			}			
			$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario6');
			$opcion="6";
			print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
		}
	}

	function secretaria_estudiantes_formulario6($portal)
	{
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		@session_start();
		$ano=$_SESSION['ano_lec'];
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){$ano=$_SESSION['ano_mat'];}
		if(isset($_SESSION['separar_cupo'])){if($_SESSION['separar_cupo']=='1'){$ano=$_SESSION['ano_lec'];}}
		$requerido="";
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){
			$requerido=" required";
		}
		$obj_fun= new functions();
		$texto.=$this->menu_secretaria_estudiantes_formulario($portal);

		$id=$_REQUEST['id'];
		$cp=$_REQUEST['cp'];
		$var_cp=explode(";",$cp);
		if($id!=""){
			$obj_bd = new data();
			$obj_bd->bd_base($this->bdatos_pacad.$ano);
			$obj_bd->bd_consultar("Select * from m15t where (cod_est='".$var_cp[0]."')");
			if ($obj_bd->numregistros != 0){
				$registro = $obj_bd->bd_extraer();
			}
		}
		$obj_bd1 = new data ();
		$obj_bd1->bd_base_gen();

		$obj_bd2 = new data ();
		$obj_bd2->bd_base($this->bdatos_pacad.$ano);

		$mat_cod_gru_sis="";
		$mat_des_gru_sis="";
		$mat_cat_sis="";
		$obj_bd1->bd_consultar("SELECT cod, des, max_cat FROM c62t order by cod");				
		if ($obj_bd1->numregistros > 0){		
			$i=1;
			while ($i<=$obj_bd1->numregistros){
				$registro2 = $obj_bd1->bd_extraer();		  
				$mat_cod_gru_sis.=$registro2["cod"].";";
				$mat_des_gru_sis.=$registro2["des"].";";
				$mat_cat_sis.=$registro2["max_cat"].";";
				$i=$i+1;
			}
		}


		$pag=$obj_fun->encrypt($portal."_estudiantes_formulario_guardar6");
		$pag1=$obj_fun->encrypt($portal."_estudiantes_formulario5");
		$opcion="5";
		$texto.="<div id='encabezado'><h2>Historia Clínica Año Lectivo $ano</h2></div>";
		$texto.="<div id='formulario'>
					<form action='page.php?p=$pag&cp=$cp&id=$id&c=$codenc&n=$nomenc&g=$graenc' method='post' name='frm'>
						<ul>
							<li>
						        <label for='txtgru_san' style='width:50%;'>Grupo Sanguíneo:</label>
						        <select name='txtgru_san' id='txtgru_san' ".$requerido.">
									  <option value='' selected>...</option>";
							
		$obj_bd1->bd_consultar("SELECT gru_san FROM m50t order by gru_san");				
		if ($obj_bd1->numregistros > 0){		
			$i=1;
			while ($i<=$obj_bd1->numregistros){
				$registro2 = $obj_bd1->bd_extraer();		  
				$gru_san=$registro2["gru_san"];
				$texto.="				<option value='$gru_san'";if($gru_san==$registro['gru_san']){$texto.=" selected";}$texto.=">$gru_san</option>";
				$i=$i+1;
			}
		}
		$texto.="				</select>
							</li>
							<li>
						        <label for='txteps' style='width:50%;'>EPS:</label>
						        <select name='txteps' id='txteps' onChange='Agregar_opcion_select(this.id,false)' ".$requerido.">
									  <option value='' selected>...</option>
									  <option value='-'>Agregar ...</option>";
		$obj_bd2->bd_consultar("SELECT eps FROM m15t group by eps having eps!='' order by eps");				
		if ($obj_bd2->numregistros > 0){		
			$i=1;
			while ($i<=$obj_bd2->numregistros){
				$registro2 = $obj_bd2->bd_extraer();		  
				$eps=$registro2["eps"];
				$texto.="				<option value='$eps'";if($eps==$registro['eps']){$texto.=" selected";}$texto.=">$eps</option>";
				$i=$i+1;
			}
		}
		$texto.="				</select>
	      					</li>
	      					<li>
						        <label for='txtsis' style='width:50%;'>¿Cuenta con SISBEN?:</label>
						        <select name='txtsis' id='txtsis' onChange='mostrar_sisben(this.id,&quot;$requerido&quot;)' ".$requerido.">
									  <option value='' selected>...</option>
									  <option value='S' ";if($registro['sis']=="S"){$texto.=" selected";}$texto.=">Sí</option>
									  <option value='N' ";if($registro['sis']=="N"){$texto.=" selected";}$texto.=">No</option>
								</select>
							</li>
						<div id='divsis' style='display: ";if($registro['sis']=="S"){$texto.='block';}else{$texto.='none';}$texto.=";'>
							<li>
						        <label for='txtgru_sis' style='width:50%;'>Grupo SISBEN:</label>";
		if($registro['sis']=="S"){
			$texto.="		    <select name='txtgru_sis' id='txtgru_sis' ".$requerido." onChange='cambiar_grupo_sisben(this.id,&quot;$mat_cod_gru_sis&quot;,&quot;$mat_cat_sis&quot;)'>";
		}else{
			$texto.="		    <select name='txtgru_sis' id='txtgru_sis' onChange='cambiar_grupo_sisben(this.id,&quot;$mat_cod_gru_sis&quot;,&quot;$mat_cat_sis&quot;)'>";			
		}
		$texto.="					<option value='' selected>...</option>";
		$max_cat=0;
		$obj_bd1->bd_consultar("SELECT cod, des, max_cat FROM c62t order by cod");				
		if ($obj_bd1->numregistros > 0){		
			$i=1;
			while ($i<=$obj_bd1->numregistros){
				$registro2 = $obj_bd1->bd_extraer();		  
				$cod=$registro2["cod"];
				$des=$registro2["des"];
				
				$texto.="			<option value='$cod'";if($cod==$registro['gru_sis']){$texto.=" selected";$max_cat=$registro2["max_cat"];}$texto.=">".$cod."-".$des."</option>";
				$i=$i+1;
			}
		}
		$texto.="				</select>";
		
	    $texto.="			</li>
	      					<li>
						        <label for='txtcat_sis' style='width:50%;'>Categoría SISBEN:</label>";
		if($registro['sis']=="S"){
			$texto.="		    <select name='txtcat_sis' id='txtcat_sis' ".$requerido.">";
		}else{
			$texto.="		    <select name='txtcat_sis' id='txtcat_sis'>";			
		}
		$texto.="					<option value='' selected>...</option>";
		for ($i=1; $i < $max_cat; $i++) { 
			$texto.="				<option value='$i'";if($i==$registro['cat_sis']){$texto.=" selected";}$texto.=">".$registro['gru_sis']."-".$i."</option>";
		}
		$texto.="				</select>";
		
		$texto.="			</li>
						</div>";
		
		$obj_bd1->bd_consultar("SELECT * FROM m47t order by n");				
		if ($obj_bd1->numregistros > 0){		
			$i=1;
			while ($i<=$obj_bd1->numregistros){
				$registro1 = $obj_bd1->bd_extraer();		  
				$n=$registro1["n"];
				$des=$registro1["des"];
				$texto.="	<li style='border:1px solid;'>
	        					<label for='txtn".$n."' style='width:50%;'>$des:</label>
	        					<textarea  style='width: 45%;' id='txtn".$n."' name='txtn".$n."' ".$requerido.">".$registro['n'.$n]."</textarea>
	       					</li>";
				$i=$i+1;
			}
		}
		$texto.="			<li><br></li><input type='hidden' id='txtcan' name='txtcan' value='".($i-1)."'>
							<li>
								<button type='button' class='bot_for' id='anterior' onclick='ejecutar(&quot;page.php?p=$pag1&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc&quot;)'><< Anterior</button>
								<button type='submit' id='btnenviar' class='bot_for' title=''>Siguiente >></button>
							</li>
						</ul>
					</form>
				</div>";
		return $texto;		
	}

	function secretaria_estudiantes_formulario_guardar6($portal)
	{
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		$obj_fun= new functions();
		$id=$_REQUEST['id'];
		$cp=$_REQUEST['cp'];
		$var_cp=explode(";",$cp);

		$cod_est=trim($var_cp[0]);
		$gru_san=trim($_POST['txtgru_san']);
		$eps=trim($_POST['txteps']);
		$sis=trim($_POST['txtsis']);
		$gru_sis="";
		$cat_sis="0";
		if($sis=='S'){
			$gru_sis=trim($_POST['txtgru_sis']);
			$cat_sis=trim($_POST['txtcat_sis']);
		}
		
		@session_start();
		$ano=$_SESSION['ano_lec'];
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){$ano=$_SESSION['ano_mat'];}
		if(isset($_SESSION['separar_cupo'])){if($_SESSION['separar_cupo']=='1'){$ano=$_SESSION['ano_lec'];}}
		if((($_SESSION['categoria']=="empleados") and (($_SESSION['tip']=='0')||($_SESSION['tip']=='17')))||($_SESSION['coo']=='1')||($_SESSION['inscripcion']=='1')){
			if($id==""){
				$obj_bd = new data ();
				$obj_bd->bd_base($this->bdatos_pacad.$ano);
				$obj_bd->bd_consultar("Select * from m15t where (cod_est='".$cod_est."')");				
				if ($obj_bd->numregistros==0)
				{
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$campos="cod_est, gru_san, eps, sis, gru_sis, cat_sis";
					$valores="'$cod_est', '$gru_san', '$eps', '$sis', '$gru_sis', '$cat_sis'";
					for($i=1;$i<=$_POST['txtcan'];$i++){
						$campos.=", n".$i;
						$valores.=", '".trim($_POST['txtn'.$i])."'";
					}
					$obj_bd2->bd_insertar('m15t',$campos,$valores);

					if (($_SESSION['inscripcion']=='1')) {
						$pag=$obj_fun->encrypt('inscripciones_estudiantes_formulario7');
						$condicion="(cod_est='".$cod_est."') and (n_for<=6)";
						$valores="n_for='7'";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base($this->bdatos_pacad.$ano);
						$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);
					} else {
						$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario7');
					}
					
					
					$opcion="7";
					print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
				}else{
					$texto='ADVERTENCIA!!. \\n \\n Este código ya ha sido asignado a otro estudiante';
					print "<script>alert('".$texto."')</script>";
					print "<script>window.history.back();</script>";
				}
			}else{
				$obj_bd = new data ();
				$obj_bd->bd_base($this->bdatos_pacad.$ano);
				$obj_bd->bd_consultar("Select * from m15t where (cod_est='".$cod_est."')");				
				if ($obj_bd->numregistros>0)
				{
					$condicion="(cod_est='".$cod_est."')";
					$valores="gru_san='$gru_san', eps='$eps', sis='$sis', gru_sis='$gru_sis', cat_sis='$cat_sis'";
					for($i=1;$i<=$_POST['txtcan'];$i++){
						$valores.=", n".$i."='".trim($_POST['txtn'.$i])."'";
					}
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$obj_bd2->bd_modificar_cond('m15t', $valores, $condicion);
				}else{
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$campos="cod_est, gru_san, eps, sis, gru_sis, cat_sis";
					$valores="'$cod_est', '$gru_san', '$eps', '$sis', '$gru_sis', '$cat_sis'";
					for($i=1;$i<=$_POST['txtcan'];$i++){
						$campos.=", n".$i;
						$valores.=", '".trim($_POST['txtn'.$i])."'";
					}
					$obj_bd2->bd_insertar('m15t',$campos,$valores);
				}
				if (($_SESSION['inscripcion']=='1')) {
					$pag=$obj_fun->encrypt('inscripciones_estudiantes_formulario7');
					$condicion="(cod_est='".$cod_est."') and (n_for<=6)";
					$valores="n_for='7'";
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);
				} else {
					$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario7');
				}
				
				$opcion="7";
				print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
			}
		}else{
			if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){
				$obj_bd = new data ();
				$obj_bd->bd_base($this->bdatos_pacad.$ano);
				$obj_bd->bd_consultar("Select * from m15t where (cod_est='".$cod_est."')");				
				if ($obj_bd->numregistros>0)
				{
					$condicion="(cod_est='".$cod_est."')";
					$valores="gru_san='$gru_san', eps='$eps', sis='$sis', gru_sis='$gru_sis', cat_sis='$cat_sis'";
					for($i=1;$i<=$_POST['txtcan'];$i++){
						$valores.=", n".$i."='".trim($_POST['txtn'.$i])."'";
					}
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$obj_bd2->bd_modificar_cond('m15t', $valores, $condicion);
				}else{
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$campos="cod_est, gru_san, eps, sis, gru_sis, cat_sis";
					$valores="'$cod_est', '$gru_san', '$eps', '$sis', '$gru_sis', '$cat_sis'";
					for($i=1;$i<=$_POST['txtcan'];$i++){
						$campos.=", n".$i;
						$valores.=", '".trim($_POST['txtn'.$i])."'";
					}
					$obj_bd2->bd_insertar('m15t',$campos,$valores);
				}
			
				$condicion="(cod_est='".$cod_est."') and (n_for<=6)";
				$valores="n_for='7'";
				$obj_bd2 = new data ();
				$obj_bd2->bd_base($this->bdatos_pacad.$ano);
				$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);
			}
			$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario7');
			$opcion="7";
			print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
		}
	}

	function secretaria_estudiantes_formulario7($portal)
	{
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		@session_start();
		$obj_fun= new functions();
		$texto.=$this->menu_secretaria_estudiantes_formulario($portal);
		$ano=$_SESSION['ano_lec'];
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){$ano=$_SESSION['ano_mat'];}
		if(isset($_SESSION['separar_cupo'])){if($_SESSION['separar_cupo']=='1'){$ano=$_SESSION['ano_lec'];}}
		$id=$_REQUEST['id'];
		$cp=$_REQUEST['cp'];
		$var_cp=explode(";",$cp);
		if($id!=""){
			$obj_bd = new data();
			$obj_bd->bd_base($this->bdatos_pacad.$ano);
			$obj_bd->bd_consultar("Select * from m16t where (cod_est='".$var_cp[0]."')");
			if ($obj_bd->numregistros != 0){
				$registro = $obj_bd->bd_extraer();
			}
		}

		$pag=$obj_fun->encrypt($portal."_estudiantes_formulario_guardar7");
		$pag1=$obj_fun->encrypt($portal."_estudiantes_formulario6");
		$opcion="6";
		$texto.="<div id='encabezado'><h2>Hermanos Menores de 15 años que NO estudian en este colegio Año Lectivo $ano</h2></div>";
		$texto.="<form action='page.php?p=$pag&cp=$cp&id=$id&c=$codenc&n=$nomenc&g=$graenc' method='post' name='frm'>
					<div id='formulario'>
						<ul>
							<li>
						        <input style='width: 95%;' type='text' id='txther_men1' name='txther_men1' value='{$registro['her_men1']}'/>
						       </li>
							<li>
						        <input style='width: 95%;' type='text' id='txther_men2' name='txther_men2' value='{$registro['her_men2']}'/>
						       </li>
							<li><br></li>
						</ul>
					</div>";
		if(($_SESSION['categoria']!='familia')&&($_SESSION['inscripcion']!='1')){			
			$texto.="<div id='encabezado'><h2>Hermanos que estudian en este colegio</h2></div>
		            <div id='formulario'>
						<ul id='detalle1'>";	
					    	$i=0;
						    $obj_bd2 = new data ();
						    $obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);
							$obj_bd2->bd_consultar("SELECT * FROM m17t where (cod_est='".$var_cp[0]."')");				
							if ($obj_bd2->numregistros > 0){
								while ($i<$obj_bd2->numregistros){
									$registro2 = $obj_bd2->bd_extraer();		  
									$cod_her=$registro2["cod_her"];
									$obj_bd3 = new data ();
									$obj_bd3->bd_base($obj_bd3->bdatos_pacad.$ano);
									$obj_bd3->bd_consultar("SELECT * FROM m10t where (cod_est='".$cod_her."')");				
									if ($obj_bd3->numregistros > 0){
										$registro3 = $obj_bd3->bd_extraer();
										$nom_her=$registro3['ape_est']." ".$registro3['nom_est'];
										$gru_her=$registro3['gru'];
										$texto.="
										<li>
										<input style='width: 10%;' type='text' id='txtcod_her".$i."' name='txtcod_her".$i."' value='{$cod_her}' onBlur='CargarNombreHermano(this.id,&quot;{$i}&quot;)'/>
								        <input style='width: 50%;' type='text' id='txtnom_her".$i."' name='txtnom_her".$i."' value='{$nom_her}' readonly/>
								        <input style='width: 10%;' type='text' id='txtgru_her".$i."' name='txtgru_her".$i."' value='{$gru_her}' readonly/>
								       </li>";
								   	}else{
								   		$obj_bd3->bd_base($obj_bd3->bdatos_pacad.($ano-1));
										$obj_bd3->bd_consultar("SELECT * FROM m10t where (cod_est='".$cod_her."')");				
										if ($obj_bd3->numregistros > 0){
											$registro3 = $obj_bd3->bd_extraer();
											$nom_her=$registro3['ape_est']." ".$registro3['nom_est'];
											$gru_her=$registro3['gru'];
											$texto.="
											<li>
											<input style='width: 10%;' type='text' id='txtcod_her".$i."' name='txtcod_her".$i."' value='{$cod_her}' onBlur='CargarNombreHermano(this.id,&quot;{$i}&quot;)'/>
									        <input style='width: 50%;' type='text' id='txtnom_her".$i."' name='txtnom_her".$i."' value='{$nom_her}' readonly/>
									        <input style='width: 10%;' type='text' id='txtgru_her".$i."' name='txtgru_her".$i."' value='{$gru_her}' readonly/>
									       </li>";
									   	}
								   	}
									$i++;
								}
							}
							$texto.="<input name='txtcon' id='txtcon' type='hidden' value='".$i."'/>";
				$texto.="</ul>
					<br>
					<button type='button' class='bot_for' name = 'agregar' onclick='hermano_crear()'><i class='fa fa-plus fa-fw'></i> Hermano</button>
					
					</div>";
		}
		$texto.="<button type='button' class='bot_for' id='anterior' onclick='ejecutar(&quot;page.php?p=$pag1&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc&quot;)'><< Anterior</button>";
		if(($_SESSION['inscripcion']=='1')){
			$texto.="<button type='submit' id='btnenviar' class='bot_for' title=''>Finalizar >></button>";
		} else {
			$texto.="<button type='submit' id='btnenviar' class='bot_for' title=''>Siguiente >></button>";
		}
		$texto.="
		</form>";
		return $texto;		
	}

	function secretaria_estudiantes_formulario_guardar7($portal)
	{
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		$obj_fun= new functions();
		$id=$_REQUEST['id'];
		$cp=$_REQUEST['cp'];
		$var_cp=explode(";",$cp);

		$cod_est=trim($var_cp[0]);
		$her_men1=trim($_POST['txther_men1']);
		$her_men2=trim($_POST['txther_men2']);

		@session_start();
		$ano=$_SESSION['ano_lec'];
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){$ano=$_SESSION['ano_mat'];}
		if(isset($_SESSION['separar_cupo'])){if($_SESSION['separar_cupo']=='1'){$ano=$_SESSION['ano_lec'];}}
		if((($_SESSION['categoria']=="empleados") and (($_SESSION['tip']=='0')||($_SESSION['tip']=='17')))||($_SESSION['coo']=='1')||($_SESSION['inscripcion']=='1')){
			if($id==""){
				$obj_bd = new data ();
				$obj_bd->bd_base($this->bdatos_pacad.$ano);
				$obj_bd->bd_consultar("Select * from m16t where (cod_est='".$cod_est."')");
				if ($obj_bd->numregistros==0){
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$campos="cod_est, her_men1, her_men2";
					$valores="'$cod_est', '$her_men1', '$her_men2'";
					$obj_bd2->bd_insertar('m16t',$campos,$valores);
				}

				$condicion="(cod_est='".$cod_est."')";
				$obj_bd2 = new data ();
				$obj_bd2->bd_base($this->bdatos_pacad.$ano);
				$obj_bd2->bd_eliminar_cond('m17t', $condicion);

				$can=$_POST["txtcon"];
				for($i=0;$i<$can;$i++){
					$cod_her=trim($_POST['txtcod_her'.$i]);
					if($cod_her!=""){
						$obj_bd2 = new data ();
						$obj_bd2->bd_base($this->bdatos_pacad.$ano);
						$campos="cod_est, cod_her";
						$valores="'$cod_est', '$cod_her'";
						$obj_bd2->bd_insertar('m17t',$campos,$valores);

						$obj_bd = new data ();
						$obj_bd->bd_base($this->bdatos_pacad.$ano);
						$obj_bd->bd_consultar("Select * from m17t where (cod_est='$cod_her') and (cod_her='$cod_est')");
						if ($obj_bd->numregistros==0){
							$obj_bd2 = new data ();
							$obj_bd2->bd_base($this->bdatos_pacad.$ano);
							$campos="cod_est, cod_her";
							$valores="'$cod_her', '$cod_est'";
							$obj_bd2->bd_insertar('m17t',$campos,$valores);
						}

					}
				}
				if (($_SESSION['inscripcion']=='1')) {
					$pag=$obj_fun->encrypt('inscripciones_estudiantes_formulario8');
					$condicion="(cod_est='".$cod_est."') and (n_for<=7)";
					$valores="n_for='8', ins='1'";
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);
					$obj_bd2->bd_consultar("Select num_doc, ape_est, nom_est, gru, nue from m10t where (cod_est='".$cod_est."')");
					$num_doc="";
					if ($obj_bd2->numregistros>0){
						$reg_est=$obj_bd2->bd_extraer();
						$num_doc = $reg_est['num_doc'];
						$mat_ape = explode(" ", $reg_est['ape_est']);
						$ape = array();
						$n_ape=0;
						foreach ($mat_ape as $key => $parte_apellido) {
							if($parte_apellido>3){
								$ape[$n_ape].=$parte_apellido." ";
								$n_ape++;
							}else{
								switch (strtoupper($parte_apellido)) {
									case 'DE':
									case 'DEL':
									case 'EL':
									case 'LA':
									case 'LOS':
									case 'LAS':
										$ape[$n_ape].=$parte_apellido." ";
										break;
									default:
										$ape[$n_ape].=$parte_apellido." ";
										$n_ape++;
								}
							}
						}
						$mat_nom = explode(" ", $reg_est['nom_est']);
						$nom = array();
						$n_nom=0;
						foreach ($mat_nom as $key => $parte_nombre) {
							if($parte_nombre>3){
								$nom[$n_nom].=$parte_nombre." ";
								$n_nom++;
							}else{
								switch (strtoupper($parte_nombre)) {
									case 'DE':
									case 'DEL':
									case 'EL':
									case 'LA':
									case 'LOS':
									case 'LAS':
										$nom[$n_nom].=$parte_nombre." ";
										break;
									default:
										$nom[$n_nom]=$parte_nombre." ";
										$n_nom++;
								}
							}
						}
						$gru = $reg_est['gru'];
						$nue = $reg_est['nue'];
					}
					$cor_rec='';
					$obj_bd = new data ();
					$obj_bd->bd_consultar("SELECT cor_pro FROM m02t where (org_adm='1')");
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
					$obj_bd->bd_consultar("SELECT cor_pro FROM m09t where (org_adm='1') or (tip='0')");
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

					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'' /><br><br>";
					$mensaje .= "Cordial saludo,<br><br>";
					$mensaje .= "Se ha completado el formulario de Inscripción para el siguiente estudiante:<br><br>";
					$mensaje .= "Código: <B>$cod_est</B><br><br>";
					$mensaje .= "Nombre: <B>".$reg_est['ape_est']." ".$reg_est['nom_est']."</B><br><br>";
					$mensaje .= "Grupo:  <B>$gru</B><br><br>";
					$asunto = 'Formulario de Inscripcion Digitado para grado '.$gru;
					if($cor_rec!=''){
						
						$enviado=$obj_fun->enviar_email($cor_rec,$asunto,$mensaje);
					}

					$obj_bd = new data ();
					$obj_bd->bd_base($this->bdatos_car);
					$obj_bd->bd_consultar("Select * from m02t where (cp0='".$cod_est."') and (cp6='$ano')");
					if ($obj_bd->numregistros==0){
						$campos="cp0, cp1, cp2, cp3, cp4, cp5, cp6, cp8";
						$valores="'$cod_est', '{$ape[0]}', '{$ape[1]}', '{$nom[0]}', '{$nom[1]}', '$gru', '$ano', '$nue'";
						$obj_bd->bd_insertar('m02t',$campos,$valores);
					}
					if(file_exists('doc_ins/admision.pdf')){
						$pag=$obj_fun->encrypt("inscripciones_pse");
						$pag='page.php?p='.$pag.'&nd='.$num_doc;
						$texto="
						<div id='contenedor_archivo_admision' class='contenedor_modal' style='visibility:visible;'>
							<div id='_archivo_admision' class='Modal_50'>
								<div id='encabezado'><h2>DESCARGAR ARCHIVO</h2></div>
								<div id='formulario'>
									<ul>
										<li>
											<div style='display: inline-block;width: 10%;'><img src='img/print.png' width='100px'></div>
											<div style='display: inline-block;width: 85%;text-align: right;'><p style='font-size: 1.5em;'>Para finalizar el proceso de admisión, por favor descargue el archivo, imprímalo y acérquese al colegio con él diligenciado.</p>									        
											</div>
									    </li>
										<li><br></li>
										<li>
											<button type='button' class='bot_for' id='generar' onclick='descargar_archivo_admision(&quot;$pag&quot;)'><i class='fas fa-save'></i> Descargar</button>
										</li>
									</ul>
								</div>
							</div>
						</div>";
						return $texto;
					}else{
					
						$texto='ACTUALIZACIÓN DATOS PARA ADMISIÓN!!. \\n \\n Se han guardado los datos del estudiante. \\n \\n'.file_get_contents('txt/'.$_SESSION['ie'].'/termina_datos_inscripcion.txt');
						if($_SESSION['pag_ins']=="1"){
							print "<script>alert('".$texto."')</script>";
							$pag=$obj_fun->encrypt("inscripciones_pse");
							print "<script>window.location='page.php?p=$pag&nd=".$num_doc."'</script>";
						}else{
							$obj_bd1 = new data();
							$obj_bd1->bd_base_gen();
							
							$obj_bd1->bd_consultar("Select * from m32t where (env_vir='1') and (ins='1') order by cod, des","no");
							if ($obj_bd1->numregistros > 0){
								$pag=$obj_fun->encrypt("inscripciones_documentos");
								print "<script>window.location='page.php?p=$pag&nd=".$num_doc."'</script>";
							}else{
								print "<script>alert('".$texto."')</script>";
								$pag_ins = "<script>window.location='inscribir.php";
								if(isset($_SESSION['ins'])){$pag_ins.="?ins=".$_SESSION['ins'];}
								$pag_ins.="'</script>";
								print $pag_ins;
							}
						}
					}
				} else {
					$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario8');
					$opcion="8";
					print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
				}
				
			}else{
				$obj_bd = new data ();
				$obj_bd->bd_base($this->bdatos_pacad.$ano);
				$obj_bd->bd_consultar("Select * from m16t where (cod_est='".$cod_est."')");				
				if ($obj_bd->numregistros>0){
					$condicion="(cod_est='".$cod_est."')";
					$valores="her_men1='$her_men1', her_men2='$her_men2'";
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$obj_bd2->bd_modificar_cond('m16t', $valores, $condicion);
				}else{
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$campos="cod_est, her_men1, her_men2";
					$valores="'$cod_est', '$her_men1', '$her_men2'";
					$obj_bd2->bd_insertar('m16t',$campos,$valores);
				}

				$condicion="(cod_est='".$cod_est."')";
				$obj_bd2 = new data ();
				$obj_bd2->bd_base($this->bdatos_pacad.$ano);
				$obj_bd2->bd_eliminar_cond('m17t', $condicion);

				$can=$_POST["txtcon"];
				for($i=0;$i<$can;$i++){
					$cod_her=trim($_POST['txtcod_her'.$i]);
					if($cod_her!=""){
						$obj_bd2 = new data ();
						$obj_bd2->bd_base($this->bdatos_pacad.$ano);
						$campos="cod_est, cod_her";
						$valores="'$cod_est', '$cod_her'";
						$obj_bd2->bd_insertar('m17t',$campos,$valores);

						$obj_bd = new data ();
						$obj_bd->bd_base($this->bdatos_pacad.$ano);
						$obj_bd->bd_consultar("Select * from m17t where (cod_est='$cod_her') and (cod_her='$cod_est')");
						if ($obj_bd->numregistros==0){
							$obj_bd2 = new data ();
							$obj_bd2->bd_base($this->bdatos_pacad.$ano);
							$campos="cod_est, cod_her";
							$valores="'$cod_her', '$cod_est'";
							$obj_bd2->bd_insertar('m17t',$campos,$valores);
						}
					}
				}
				if ($_SESSION['inscripcion']=='1') {
					$pag=$obj_fun->encrypt('inscripciones_estudiantes_formulario8');
					$condicion="(cod_est='".$cod_est."') and (n_for<=7)";
					$valores="n_for='8', ins='1'";
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);
					$obj_bd2->bd_consultar("Select num_doc, ape_est, nom_est, gru, nue from m10t where (cod_est='".$cod_est."')");
					$num_doc="";
					if ($obj_bd2->numregistros>0){
						$reg_est=$obj_bd2->bd_extraer();
						$num_doc = $reg_est['num_doc'];
						$mat_ape = explode(" ", $reg_est['ape_est']);
						$ape = array();
						$n_ape=0;
						foreach ($mat_ape as $key => $parte_apellido) {
							if($parte_apellido>3){
								$ape[$n_ape].=$parte_apellido." ";
								$n_ape++;
							}else{
								switch (strtoupper($parte_apellido)) {
									case 'DE':
									case 'DEL':
									case 'EL':
									case 'LA':
									case 'LOS':
									case 'LAS':
										$ape[$n_ape].=$parte_apellido." ";
										break;
									default:
										$ape[$n_ape].=$parte_apellido." ";
										$n_ape++;
								}
							}
						}
						$mat_nom = explode(" ", $reg_est['nom_est']);
						$nom = array();
						$n_nom=0;
						foreach ($mat_nom as $key => $parte_nombre) {
							if($parte_nombre>3){
								$nom[$n_nom].=$parte_nombre." ";
								$n_nom++;
							}else{
								switch (strtoupper($parte_nombre)) {
									case 'DE':
									case 'DEL':
									case 'EL':
									case 'LA':
									case 'LOS':
									case 'LAS':
										$nom[$n_nom].=$parte_nombre." ";
										break;
									default:
										$nom[$n_nom]=$parte_nombre." ";
										$n_nom++;
								}
							}
						}
						$gru = $reg_est['gru'];
						$nue = $reg_est['nue'];
					}
					$cor_rec='';
					$obj_bd = new data ();
					$obj_bd->bd_consultar("SELECT cor_pro FROM m02t where (org_adm='1')");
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
					$obj_bd->bd_consultar("SELECT cor_pro FROM m09t where (org_adm='1') or (tip='0')");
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

					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px' /><br><br>";
					$mensaje .= "Cordial saludo,<br><br>";
					$mensaje .= "Se ha completado el formulario de Inscripción para el siguiente estudiante:<br><br>";
					$mensaje .= "Código: <B>$cod_est</B><br><br>";
					$mensaje .= "Nombre: <B>".$reg_est['ape_est']." ".$reg_est['nom_est']."</B><br><br>";
					$mensaje .= "Grupo:  <B>$gru</B><br><br>";
					$asunto = 'Formulario de Inscripcion Digitado para grado '.$gru;
					if($cor_rec!=''){
						
						$enviado=$obj_fun->enviar_email($cor_rec,$asunto,$mensaje);
					}
					$obj_bd = new data ();
					$obj_bd->bd_base($this->bdatos_car);
					$obj_bd->bd_consultar("Select * from m02t where (cp0='".$cod_est."') and (cp6='$ano')");
					if ($obj_bd->numregistros==0){
						$campos="cp0, cp1, cp2, cp3, cp4, cp5, cp6, cp8";
						$valores="'$cod_est', '{$ape[0]}', '{$ape[1]}', '{$nom[0]}', '{$nom[1]}', '$gru', '$ano', '$nue'";
						$obj_bd->bd_insertar('m02t',$campos,$valores);
					}
					if(file_exists('doc_ins/admision.pdf')){
						$pag=$obj_fun->encrypt("inscripciones_pse");
						$pag='page.php?p='.$pag.'&nd='.$num_doc;
						$texto="
						<div id='contenedor_archivo_admision' class='contenedor_modal' style='visibility:visible;'>
							<div id='_archivo_admision' class='Modal_50'>
								<div id='encabezado'><h2>DESCARGAR ARCHIVO</h2></div>
								<div id='formulario'>
									<ul>
										<li>
											<div style='display: inline-block;width: 10%;'><img src='img/print.png' width='100px'></div>
											<div style='display: inline-block;width: 85%;text-align: right;'><p style='font-size: 1.5em;'>Para finalizar el proceso de admisión, por favor descargue el archivo, imprímalo y acérquese al colegio con él diligenciado.</p>									        
											</div>
									    </li>
										<li><br></li>
										<li>
											<button type='button' class='bot_for' id='generar' onclick='descargar_archivo_admision(&quot;$pag&quot;)'><i class='fas fa-save'></i> Descargar</button>
										</li>
									</ul>
								</div>
							</div>
						</div>";
						return $texto;
					}else{
						$texto='ACTUALIZACIÓN DATOS PARA ADMISIÓN!!. \\n \\n Se han guardado los datos del estudiante. \\n \\n'.file_get_contents('txt/'.$_SESSION['ie'].'/termina_datos_inscripcion.txt');
						if($_SESSION['pag_ins']=="1"){
							print "<script>alert('".$texto."')</script>";
							$pag=$obj_fun->encrypt("inscripciones_pse");
							print "<script>window.location='page.php?p=$pag&nd=".$num_doc."'</script>";
						}else{
							if($_SESSION['doc_ins']=="1"){
								$obj_bd1 = new data();
								$obj_bd1->bd_base_gen();
								
								$obj_bd1->bd_consultar("Select * from m32t where (env_vir='1') and (ins='1') order by cod, des","no");
								if ($obj_bd1->numregistros > 0){
									print "<script>alert('".$texto."')</script>";
									$pag=$obj_fun->encrypt("inscripciones_documentos");
									print "<script>window.location='page.php?p=$pag&nd=".$num_doc."'</script>";
								}else{
									print "<script>alert('".$texto."')</script>";
									$pag_ins = "<script>window.location='inscribir.php";
									if(isset($_SESSION['ins'])){$pag_ins.="?ins=".$_SESSION['ins'];}
									$pag_ins.="'</script>";
									print $pag_ins;
								}
							}else{
								print "<script>alert('".$texto."')</script>";
								$pag_ins = "<script>window.location='inscribir.php";
								if(isset($_SESSION['ins'])){$pag_ins.="?ins=".$_SESSION['ins'];}
								$pag_ins.="'</script>";
								print $pag_ins;
							}						
						}
					}
				} else {
					$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario8');
				}
				
				$opcion="8";
				print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
			}
		}else{
			if($_SESSION['categoria']=='familia'){
				$obj_bd = new data ();
				$obj_bd->bd_base($this->bdatos_pacad.$ano);
				$obj_bd->bd_consultar("Select * from m16t where (cod_est='".$cod_est."')");				
				if ($obj_bd->numregistros>0){
					$condicion="(cod_est='".$cod_est."')";
					$valores="her_men1='$her_men1', her_men2='$her_men2'";
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$obj_bd2->bd_modificar_cond('m16t', $valores, $condicion);
				}else{
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$campos="cod_est, her_men1, her_men2";
					$valores="'$cod_est', '$her_men1', '$her_men2'";
					$obj_bd2->bd_insertar('m16t',$campos,$valores);
				}
				$condicion="(cod_est='".$cod_est."') and (n_for<=7)";
				$valores="n_for='8'";
				$obj_bd2 = new data ();
				$obj_bd2->bd_base($this->bdatos_pacad.$ano);
				$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);
			}
			if(isset($_SESSION['separar_cupo'])){
				if($_SESSION['separar_cupo']=='1'){
					$texto='ACTUALIZACIÓN DE DATOS!. \\n \\n Los datos se han actualizado correctamente.';
					print "<script>alert('".$texto."')</script>";
					$pag=$obj_fun->encrypt('familia_separar_cupo');
					print "<script>window.location='page.php?p=$pag&c=$codenc&n=$nomenc&g=$graenc'</script>";
				}
			}else{
				$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario8');
				$opcion="8";
				print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
			}
		}
	}

	function secretaria_estudiantes_formulario8($portal)
	{
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		@session_start();
		$obj_fun= new functions();
		$texto.=$this->menu_secretaria_estudiantes_formulario($portal);

		$ano=$_SESSION['ano_lec'];
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){$ano=$_SESSION['ano_mat'];}
		$requerido="";
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){
			$requerido=" required";
		}
		$solo_lectura=" readonly";
		if((($_SESSION['categoria']=="empleados") and (($_SESSION['tip']=='0')||($_SESSION['tip']=='17')))||($_SESSION['coo']=='1')||($_SESSION['act_dat_fir']=='1')){
			$solo_lectura="";
		}
		$id=$_REQUEST['id'];
		$cp=$_REQUEST['cp'];
		$var_cp=explode(";",$cp);
		$reg_pad="";
		$reg_mad="";
		$nom_pad="";
		$ced_pad="";
		$nom_mad="";
		$ced_mad="";
		if($id!=""){
			$obj_bd1 = new data();
			$obj_bd1->bd_base($this->bdatos_pacad.$ano);

			$obj_bd1->bd_consultar("Select reg_pad, ced, nom, nom2, ape1, ape2 from m12t where (cod_est='".$var_cp[0]."')");
			if ($obj_bd1->numregistros != 0){
				$registro1 = $obj_bd1->bd_extraer();
				$reg_pad=$registro1['reg_pad'];
				if($reg_pad!="N"){
					$nom_pad = $registro1['nom'];	
					if($registro1['nom2']!=""){$nom_pad .= " ".$registro1['nom2'];}	
					if($registro1['ape1']!=""){$nom_pad .= " ".$registro1['ape1'];}	
					if($registro1['ape2']!=""){$nom_pad .= " ".$registro1['ape2'];}	
					$ced_pad = $registro1['ced'];
					$fir_pad = "1";	
				}
			}
			$obj_bd1->bd_consultar("Select reg_pad, ced, nom, nom2, ape1, ape2 from m13t where (cod_est='".$var_cp[0]."')");
			if ($obj_bd1->numregistros != 0){
				$registro1 = $obj_bd1->bd_extraer();
				$reg_mad=$registro1['reg_pad'];
				if($reg_mad!="N"){
					$nom_mad = $registro1['nom'];	
					if($registro1['nom2']!=""){$nom_mad .= " ".$registro1['nom2'];}
					if($registro1['ape1']!=""){$nom_mad .= " ".$registro1['ape1'];}
					if($registro1['ape2']!=""){$nom_mad .= " ".$registro1['ape2'];}
					$ced_mad = $registro1['ced'];
					$fir_mad = "1";		
				}
			}

			$obj_bd = new data();
			$obj_bd->bd_base($this->bdatos_pacad.$ano);
			$obj_bd->bd_consultar("Select * from m18t where (cod_est='".$var_cp[0]."')");
			if ($obj_bd->numregistros != 0){
				$registro = $obj_bd->bd_extraer();
			}else{
				$obj_bd2 = new data ();
				$obj_bd2->bd_base($this->bdatos_pacad.$ano);
				$campos="cod_est, ced_pad, nom_pad, ced_mad, nom_mad, fir_pad, fir_mad";
				$valores="'".$var_cp[0]."', '$ced_pad', '$nom_pad', '$ced_mad', '$nom_mad', '$fir_pad', '$fir_mad'";
				$obj_bd2->bd_insertar('m18t',$campos,$valores);
				$obj_bd->bd_consultar("Select * from m18t where (cod_est='".$var_cp[0]."')");
				if ($obj_bd->numregistros != 0){
					$registro = $obj_bd->bd_extraer();
				}
			}
		}
	
		$pag=$obj_fun->encrypt($portal."_estudiantes_formulario_guardar8");
		$pag1=$obj_fun->encrypt($portal."_estudiantes_formulario7");
		$opcion="7";
		$texto.="<div id='encabezado'><h2>Firmas en Documentos Año Lectivo $ano</h2></div>";
		$texto.="<div id='formulario'>
					<form action='page.php?p=$pag&cp=$cp&id=$id&c=$codenc&n=$nomenc&g=$graenc' method='post' name='frm9'>
						<ul>
							<label for='txtra' >Las cédulas y nombres que aquí se colocan, serán las usadas en los diferentes documentos de matrícula.</label>
							<label for='txtra'>SI TIENE DIFICULTADES POR FAVOR ELIMINE EL HISTORIAL DEL NAVEGADOR Y RECARGUE LA PÁGINA</label>
							";
		if($reg_pad!="N"){					
			$texto.="		<li>
								<label>En la primera Firma, ¿Firma el Padre?</label>";
			if($solo_lectura!=""){
				if($_SESSION['act_dat']==''){
					$texto.="   <i class='fas fa-check'></i><input type='hidden' name='txtfir_pad' id='txtfir_pad' value='1'>";
				}else{
					$texto.="	<input type='checkbox' id='txtfir_pad' name='txtfir_pad' title='Active esta casilla si la persona que firma en este campo es el Papá' onChange='CargarDatosfirma(this.id,&quot;{$var_cp[0]}&quot;)' value='1'";if($registro['fir_pad']=="1"){$texto.=" checked";}$texto.="/><label for='txtfir_pad' id='lbltxtfir_pad' title='Active esta casilla si la persona que firma en este campo es el Papá'><span></span></label>";
				}
			}else{
				$texto.="		<input type='checkbox' id='txtfir_pad' name='txtfir_pad' title='Active esta casilla si la persona que firma en este campo es el Papá' onChange='CargarDatosfirma(this.id,&quot;{$var_cp[0]}&quot;)' value='1'";if($registro['fir_pad']=="1"){$texto.=" checked";}$texto.="/><label for='txtfir_pad' id='lbltxtfir_pad' title='Active esta casilla si la persona que firma en este campo es el Papá'><span></span></label>";
			}
			$texto.="		</li>
							<li>
						        <label for='txtced_pad'>Cédula:</label>
						        <input type='text' id='txtced_pad' name='txtced_pad' ";if($this->obl_fir_con==""){$texto.="placeholder='Si necesita dejar este campo vacío digite un punto'";}$texto.=" value='{$registro['ced_pad']}' ".$requerido." ";if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" readonly";}}$texto.="/>
						       </li>
							<li>
						        <label for='txtnom_pad'>Nombre:</label>
						        <input type='text' id='txtnom_pad' name='txtnom_pad' ";if($this->obl_fir_con==""){$texto.="placeholder='Si necesita dejar este campo vacío digite un punto'";}$texto.=" value='{$registro['nom_pad']}' ".$requerido." ";if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" readonly";}}$texto.="/>
						    </li>";
		}
		if($reg_mad!="N"){
			$texto.="		<li>
								<label>En la segunda Firma, ¿Firma la Madre ?</label>";
			if($solo_lectura!=""){
				if($_SESSION['act_dat']==''){
					$texto.="   <i class='fas fa-check'></i><input type='hidden' name='txtfir_mad' id='txtfir_mad' value='1'>";
				}else{
					$texto.="	<input type='checkbox' id='txtfir_mad' name='txtfir_mad' title='Active esta casilla si la persona que firma en este campo es la mamá' onChange='CargarDatosfirma(this.id,&quot;{$var_cp[0]}&quot;)' value='1'";if($registro['fir_mad']=="1"){$texto.=" checked";}$texto.="/><label for='txtfir_mad' id='lbltxtfir_mad' title='Active esta casilla si la persona que firma en este campo es la mamá'><span></span></label>";
				}
			}else{
				$texto.="		<input type='checkbox' id='txtfir_mad' name='txtfir_mad' title='Active esta casilla si la persona que firma en este campo es la mamá' onChange='CargarDatosfirma(this.id,&quot;{$var_cp[0]}&quot;)' value='1'";if($registro['fir_mad']=="1"){$texto.=" checked";}$texto.="/><label for='txtfir_mad' id='lbltxtfir_mad' title='Active esta casilla si la persona que firma en este campo es la mamá'><span></span></label>";
			}
			$texto.="		</li>
							<li>
						        <label for='txtced_mad'>Cédula:</label>
						        <input type='text' id='txtced_mad' name='txtced_mad' ";if($this->obl_fir_con==""){$texto.="placeholder='Si necesita dejar este campo vacío digite un punto'";}$texto.=" value='{$registro['ced_mad']}' ".$requerido." ";if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" readonly";}}$texto.="/>
						       </li>
							<li>
						        <label for='txtnom_mad'>Nombre:</label>
						        <input type='text' id='txtnom_mad' name='txtnom_mad' ";if($this->obl_fir_con==""){$texto.="placeholder='Si necesita dejar este campo vacío digite un punto'";}$texto.=" value='{$registro['nom_mad']}' ".$requerido." ";if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" readonly";}}$texto.="/>
						    </li>";
		}
		$texto.="			<li><br></li>
							<li>
								<button type='button' class='bot_for' id='anterior' onclick='ejecutar(&quot;page.php?p=$pag1&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc&quot;)'><< Anterior</button>
								";
		if($_SESSION['inscripcion']=='1'){
			$texto.="			<button type='submit' id='btnenviar' class='bot_for' onclick='verificar_firmas()' title=''>Finalizar >></button>";
		}else{
			$texto.="			<button type='submit' id='btnenviar' class='bot_for' onclick='verificar_firmas()' title=''>Siguiente >></button>";
		}
		$texto.="			
							</li>
						</ul>
					</form>
				</div>";
		return $texto;		
	}
	function secretaria_estudiantes_formulario_guardar8($portal)
	{
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		$obj_fun= new functions();
		$id=$_REQUEST['id'];
		$cp=$_REQUEST['cp'];
		$var_cp=explode(";",$cp);

		$cod_est=trim($var_cp[0]);
		$ced_pad=trim($_POST['txtced_pad']);
		$nom_pad=trim($_POST['txtnom_pad']);
		$ced_mad=trim($_POST['txtced_mad']);
		$nom_mad=trim($_POST['txtnom_mad']);
		$fir_pad=trim($_POST['txtfir_pad']);
		$fir_mad=trim($_POST['txtfir_mad']);

		@session_start();
		$ano=$_SESSION['ano_lec'];
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){$ano=$_SESSION['ano_mat'];}

		if((($_SESSION['categoria']=="empleados") and (($_SESSION['tip']=='0')||($_SESSION['tip']=='17')))||($_SESSION['coo']=='1')){
			if($id==""){
				$obj_bd = new data ();
				$obj_bd->bd_base($this->bdatos_pacad.$ano);
				$obj_bd->bd_consultar("Select * from m18t where (cod_est='".$cod_est."')");				
				if ($obj_bd->numregistros==0)
				{
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$campos="cod_est, ced_pad, nom_pad, ced_mad, nom_mad, fir_pad, fir_mad";
					$valores="'$cod_est', '$ced_pad', '$nom_pad', '$ced_mad', '$nom_mad', '$fir_pad', '$fir_mad'";
					$obj_bd2->bd_insertar('m18t',$campos,$valores);

					$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario9');
					$opcion="9";
					print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
				}else{
					$texto='ADVERTENCIA!!. \\n \\n Este código ya ha sido asignado a otro estudiante';
					print "<script>alert('".$texto."')</script>";
					print "<script>window.history.back();</script>";
				}
			}else{
				$obj_bd = new data ();
				$obj_bd->bd_base($this->bdatos_pacad.$ano);
				$obj_bd->bd_consultar("Select * from m18t where (cod_est='".$cod_est."')");				
				if ($obj_bd->numregistros>0)
				{
					$condicion="(cod_est='".$cod_est."')";
					$valores="cod_est='$cod_est', ced_pad='$ced_pad', nom_pad='$nom_pad', ced_mad='$ced_mad', nom_mad='$nom_mad', fir_pad='$fir_pad', fir_mad='$fir_mad'";
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$obj_bd2->bd_modificar_cond('m18t', $valores, $condicion);
				}else{
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$campos="cod_est, ced_pad, nom_pad, ced_mad, nom_mad, fir_pad, fir_mad";
					$valores="'$cod_est', '$ced_pad', '$nom_pad', '$ced_mad', '$nom_mad', '$fir_pad', '$fir_mad'";
					$obj_bd2->bd_insertar('m18t',$campos,$valores);
				}
				$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario9');
				$opcion="9";
				print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
			}
		}else{
			if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){
				$obj_bd = new data ();
				$obj_bd->bd_base($this->bdatos_pacad.$ano);
				$obj_bd->bd_consultar("Select * from m18t where (cod_est='".$cod_est."')");				
				if ($obj_bd->numregistros>0)
				{
					$condicion="(cod_est='".$cod_est."')";
					$valores="cod_est='$cod_est', ced_pad='$ced_pad', nom_pad='$nom_pad', ced_mad='$ced_mad', nom_mad='$nom_mad', fir_pad='$fir_pad', fir_mad='$fir_mad'";
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$obj_bd2->bd_modificar_cond('m18t', $valores, $condicion);
				}else{
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$campos="cod_est, ced_pad, nom_pad, ced_mad, nom_mad, fir_pad, fir_mad";
					$valores="'$cod_est', '$ced_pad', '$nom_pad', '$ced_mad', '$nom_mad', '$fir_pad', '$fir_mad'";
					$obj_bd2->bd_insertar('m18t',$campos,$valores);
				}

				$condicion="(cod_est='".$cod_est."') and (n_for<=8)";
				$valores="n_for='9'";
				$obj_bd2 = new data ();
				$obj_bd2->bd_base($this->bdatos_pacad.$ano);
				$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);
			}
			if($_SESSION['inscripcion']=='1'){
				if($_SESSION['pag_ins']=="1"){
					$obj_bd = new data ();
					$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
					$obj_bd->bd_consultar("Select * from m10t where (cod_est='".$cod_est."')");				
					if ($obj_bd->numregistros>0)
					{
						$registro = $obj_bd->bd_extraer();

						$pag=$obj_fun->encrypt("inscripciones_pse");
						print "<script>window.location='page.php?p=$pag&nd=".$registro['num_doc']."'</script>";
					}
				}else{
					if($_SESSION['doc_ins']=="1"){
						$obj_bd1 = new data();
						$obj_bd1->bd_base_gen();
						$obj_bd1->bd_consultar("Select * from m32t where (env_vir='1') and (ins='1') order by cod, des","no");
						if ($obj_bd1->numregistros > 0){
							//colocar el enlace para el envío de documentos de admisión
							$obj_bd = new data ();
							$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
							$obj_bd->bd_consultar("Select * from m10t where (cod_est='".$cod_est."')");				
							if ($obj_bd->numregistros>0)
							{
								$registro = $obj_bd->bd_extraer();
								$pag=$obj_fun->encrypt("inscripciones_documentos");
								print "<script>window.location='page.php?p=$pag&nd=".$registro['num_doc']."'</script>";
							}
						}else{
							$texto='ACTUALIZACIÓN DE DATOS!. \\n \\n Los datos se han actualizado correctamente.';
							print "<script>alert('".$texto."')</script>";
							$opcion="";
							print "<script>window.location='inscribir.php'</script>";
						}

					}else{
						$texto='ACTUALIZACIÓN DE DATOS!. \\n \\n Los datos se han actualizado correctamente.';
						print "<script>alert('".$texto."')</script>";
						$opcion="";
						print "<script>window.location='inscribir.php'</script>";
					}
				}
			}else{
				if($_SESSION['doc_ins']==""){
					$texto='ACTUALIZACIÓN DE DATOS!. \\n \\n Los datos se han actualizado correctamente.';
					print "<script>alert('".$texto."')</script>";
					$pag=$obj_fun->encrypt('familia_estudiante');
					$opcion="";
					print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
				}else{
					$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario9');
					$opcion="9";
					print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
				}
			}
		}
	}

	function secretaria_estudiantes_formulario9($portal)
	{
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		@session_start();
		$ano=$_SESSION['ano_lec'];
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){$ano=$_SESSION['ano_mat'];}
		
		$obj_fun= new functions();
		$texto.=$this->menu_secretaria_estudiantes_formulario($portal);

		$id=$_REQUEST['id'];
		$cp=$_REQUEST['cp'];
		$var_cp=explode(";",$cp);

		$requerido="";
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){
			if($id!=""){
				$obj_bd = new data();
				$obj_bd->bd_base($this->bdatos_pacad.$ano);
				$obj_bd->bd_consultar("Select * from m10t where (id=".$id.")");
				if ($obj_bd->numregistros != 0){
					$registro = $obj_bd->bd_extraer();
					$nuevo=$registro['nue'];
					if($nuevo=="1"){
						$requerido=" required";
					}
				}
			}
		}
		
		$pag=$obj_fun->encrypt($portal."_estudiantes_formulario_guardar9");
		$pag1=$obj_fun->encrypt($portal."_estudiantes_formulario8");
		$opcion="8";
		$texto.="
			<form action='page.php?p=$pag&cp=$cp&id=$id&c=$codenc&n=$nomenc&g=$graenc' method='post' name='frm' enctype='multipart/form-data'>";
		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from m32t where (env_vir='1') and (ins='1') order by cod, des");
		if ($obj_bd->numregistros > 0)
		{
			$texto.="
				<div id='encabezado'><h2>Documentos para la Admisión (SÓLO ESTUDIANTES NUEVOS)</h2></div>
				<div id='formulario' style='width:75%; display:inline-block;'>
					<ul>";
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

				$requerido1 = $requerido;

				if($req_adj==""){
					$requerido1 = "";
				}

				$texto.="	<li>
						        <label for='txtbol_col_ant'>$des:</label>";
				
				$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$var_cp[0]."/inscripcion/";
			    $ficheros1  = scandir($carpeta);
			    $enlace_archivo="<input type='file' name='txtnom_arc_".$i."' id='txtnom_arc_".$i."' accept='image/*,.pdf' ".$requerido1." title='".$requerido1."'>";
				foreach ($ficheros1 as $archivo){
					if(!is_dir($archivo)){
						$path = pathinfo($archivo);
						if($path['filename'] ==$nom_vir){
							$enlace_archivo="<input type='file' name='txtnom_arc_".$i."' id='txtnom_arc_".$i."' accept='image/*,.pdf' title='".$requerido1."'>
											 <a href='".$carpeta.$archivo."?".filemtime($carpeta.$archivo)."' target='_blank'><i class='fa fa-print fa-fw'></i> ".$path['filename']."</a>";
							
						}
			   		}
				}
				$texto.=$enlace_archivo."
						    </li>";
				$i++;
			}
		
			$texto.="	<li>
				        <li><br></li>
						<li>
							<button type='button' class='bot_for' id='anterior' onclick='ejecutar(&quot;page.php?p=$pag1&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc&quot;)'><< Anterior</button>
								";
			if($_SESSION['categoria']=='familia'){
				$texto.="			<button type='submit' id='btnenviar' class='bot_for' title=''>Finalizar >></button>";
			}else{
				$texto.="			<button type='submit' id='btnenviar' class='bot_for' title=''>Siguiente >></button>";
			}
			$texto.="
						</li>
					</ul>
				</div>
				<div style='width:20%; display:inline-block;vertical-align:top; background:#e1e4d7;border:1px solid #555;box-shadow: 0 0 3px #aaa;'>
					<img src='img/requerimientos.png' alt='!' width='30%' style='vertical-align:top;'/>
					<p style='width: 65%; display:inline-block; color:#000000;text-align:justify;font-size:0.8em;'>
					Verifique que los datos del estudiante sean correctos; que los archivos sean legibles y de fácil observación, evítese posibles molestias al requerirle reenviarlos. Gracias.	
					</p>
				</div>";
		}else{
			$texto.="
				<ul>
					<li>
						<button type='button' class='bot_for' id='anterior' onclick='ejecutar(&quot;page.php?p=$pag1&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc&quot;)'><< Anterior</button>
						";
			if($_SESSION['categoria']=='familia'){
				$texto.="			<button type='submit' id='btnenviar' class='bot_for' title=''>Finalizar >></button>";
			}else{
				$texto.="			<button type='submit' id='btnenviar' class='bot_for' title=''>Siguiente >></button>";
			}
			$texto.="							
					</li>
				</ul>";
		}
		$texto.="
			</form>";
		return $texto;		
	}

	function secretaria_estudiantes_formulario_guardar9($portal)
	{
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		$obj_fun= new functions();
		$id=$_REQUEST['id'];
		$cp=$_REQUEST['cp'];
		$var_cp=explode(";",$cp);

		$cod_est=trim($var_cp[0]);
		
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		@session_start();
		$ano=$_SESSION['ano_lec'];
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){$ano=$_SESSION['ano_mat'];}

		if((($_SESSION['categoria']=="empleados") and (($_SESSION['tip']=='0')||($_SESSION['tip']=='17')))||($_SESSION['coo']=='1')){
			$carpeta = "uploads/";
			if (!file_exists($carpeta)) {
				mkdir($carpeta);
			}
			$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/";
			if (!file_exists($carpeta)) {
				mkdir($carpeta);
			    
			}
			$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est;
			if (!file_exists($carpeta)) {
				mkdir($carpeta);
			}
			$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/inscripcion/";
			if (!file_exists($carpeta)) {
				mkdir($carpeta);
			}
			$obj_bd = new data();
			$obj_bd->bd_base_gen();
			$obj_bd2 = new data ();
			$obj_bd2->bd_base_gen();
			
			$err_arc="";
			$num_arc=0;
			$num_arc_pad=0;
			$num_obl=0;
			$obj_bd->bd_consultar("Select * from m32t where (env_vir='1') and (ins='1') order by cod, des");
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
					$req_adj=$registro["req_adj"]; if($req_adj=="1"){$num_obl++;}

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
					    	$num_arc++;
					    	if($id==""){
								$obj_bd2->bd_consultar("Select * from m33t where (cod_est='".$cod_est."') and (cod_doc='$cod')");				
								if ($obj_bd2->numregistros==0)
								{
									$campos="cod_est, cod_doc, cor_env, fec, hor";
									$valores="'$cod_est', '$cod', '{$_SESSION['ema']}', '$fec', '$hor'";
									$obj_bd2->bd_insertar('m33t',$campos,$valores);

									
								}else{
									$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
									$valores="cor_env='{$_SESSION['ema']}', fec='$fec', hor='$hor'";
									$obj_bd2->bd_modificar_cond('m33t', $valores, $condicion);
								}
							}else{
								$obj_bd2->bd_consultar("Select * from m33t where (cod_est='".$cod_est."') and (cod_doc='$cod')");	
								if ($obj_bd2->numregistros>0)
								{
									$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
									$valores="cor_env='{$_SESSION['ema']}', fec='$fec', hor='$hor'";
									$obj_bd2->bd_modificar_cond('m33t', $valores, $condicion);
								}else{
									$campos="cod_est, cod_doc, cor_env, fec, hor";
									$valores="'$cod_est', '$cod', '{$_SESSION['ema']}', '$fec', '$hor'";
									$obj_bd2->bd_insertar('m33t',$campos,$valores);
									
								}
							}
					    }else{
					    	$err_arc="1";
					    	$texto='ADVERTENCIA!!. \\n \\n no fue posible subir el archivo '.$des;
							print "<script>alert('".$texto."')</script>";
					    }
					}else{
						$obj_bd2->bd_consultar("Select * from m33t where (cod_est='".$cod_est."') and (cod_doc='$cod')");	
						if ($obj_bd2->numregistros>0)
						{
							$num_arc_pad++;
						}
					}
					$i++;
				}
			}
			if($err_arc==""){
				if($num_arc!=0){
					if(($num_arc + $num_arc_pad)==$num_obl){
						$condicion="(cod_est='".$cod_est."')";
						$valores="env_doc_adm='1', fec_env_adm='$fec'";
						
						$obj_bd2 = new data ();
						$obj_bd2->bd_base($this->bdatos_pacad.$ano);
						$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);
					}
				}
			}
			$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario10');
			$opcion="10";
			print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";			
		}else{
			if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){
				$carpeta = "uploads/";
				if (!file_exists($carpeta)) {
					mkdir($carpeta);
				}
				$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/";
				if (!file_exists($carpeta)) {
					mkdir($carpeta);
				    
				}
				$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est;
				if (!file_exists($carpeta)) {
					mkdir($carpeta);
				}
				$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/inscripcion/";
				if (!file_exists($carpeta)) {
					mkdir($carpeta);
				}
				$obj_bd = new data();
				$obj_bd->bd_base_gen();
				$obj_bd2 = new data ();
				$obj_bd2->bd_base_gen();
				
				$err_arc="";
				$num_arc=0;
				$obj_bd->bd_consultar("Select * from m32t where (env_vir='1') and (ins='1') order by cod, des");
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
						    	if($id==""){
									$obj_bd2->bd_consultar("Select * from m33t where (cod_est='".$cod_est."') and (cod_doc='$cod')");				
									if ($obj_bd2->numregistros==0)
									{
										
										$campos="cod_est, cod_doc, cor_env, fec, hor";
										$valores="'$cod_est', '$cod', '{$_SESSION['ema']}', '$fec', '$hor'";
										$obj_bd2->bd_insertar('m33t',$campos,$valores);
									}else{
										$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
										$valores="cor_env='{$_SESSION['ema']}', fec='$fec', hor='$hor'";
										$obj_bd2->bd_modificar_cond('m33t', $valores, $condicion);
									}
								}else{
									$obj_bd2->bd_consultar("Select * from m33t where (cod_est='".$cod_est."') and (cod_doc='$cod')");	
									if ($obj_bd2->numregistros>0)
									{
										$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
										$valores="cor_env='{$_SESSION['ema']}', fec='$fec', hor='$hor'";
										$obj_bd2->bd_modificar_cond('m33t', $valores, $condicion);
									}else{
										$campos="cod_est, cod_doc, cor_env, fec, hor";
										$valores="'$cod_est', '$cod', '{$_SESSION['ema']}', '$fec', '$hor'";
										$obj_bd2->bd_insertar('m33t',$campos,$valores);
									}
									
								}
								$num_arc++;
						    }else{
						    	$err_arc="1";
						    	$texto='ADVERTENCIA!!. \\n \\n no fue posible subir el archivo '.$des;
								print "<script>alert('".$texto."')</script>";
						    }
						}
						$i++;
					}
				}
				if($err_arc==""){
					if($num_arc!=0){
						$condicion="(cod_est='".$cod_est."') and (n_for<=9)";
						$valores="n_for='10', env_doc_adm='1', fec_env_adm='$fec'";
					}else{
						$condicion="(cod_est='".$cod_est."') and (n_for<=9)";
						$valores="n_for='10'";
					}
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$obj_bd2->bd_modificar_cond('m10t', $valores, $condicion);

					$texto='ACTUALIZACIÓN DE DATOS!. \\n \\n Los datos se han actualizado correctamente.';
					print "<script>alert('".$texto."')</script>";
					$texto="<article id='galeria-inicio'>
								<div class='flexslider'>
									<ul class='slides'>
										<li>
											<img src='img/slides/matricula6.png'/>
										</li>
									</ul>
								</div>
							</article>";
				}else{
					$pag=$obj_fun->encrypt('secretaria_estudiantes_formulario9');
					$opcion="9";
					print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
				}
				return $texto;
			}
		}
	}

	function secretaria_estudiantes_formulario10($portal)
	{
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		@session_start();
		$obj_fun= new functions();
		$texto.=$this->menu_secretaria_estudiantes_formulario($portal);
		$ano=$_SESSION['ano_lec'];
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){$ano=$_SESSION['ano_mat'];}

		$id=$_REQUEST['id'];
		$cp=$_REQUEST['cp'];
		$var_cp=explode(";",$cp);
		if($id!=""){
			$obj_bd = new data();
			$obj_bd->bd_base($this->bdatos_pacad.$ano);
			$obj_bd->bd_consultar("Select * from m22t where (cod_est='".$var_cp[0]."')");
			if ($obj_bd->numregistros != 0){
				$registro = $obj_bd->bd_extraer();
			}
		}

		$pag=$obj_fun->encrypt($portal."_estudiantes_formulario_guardar10");
		$pag1=$obj_fun->encrypt($portal."_estudiantes_formulario9");
		$opcion="10";
		$texto.="<div id='encabezado'><h2>Requerimientos Año Lectivo $ano</h2></div>";
		$texto.="<div id='formulario'>
					<form action='page.php?p=$pag&cp=$cp&id=$id&c=$codenc&n=$nomenc&g=$graenc' method='post' name='frm'>
						<ul>
							<li>
						        <label for='txtra'>Académico:</label>
						        <input type='checkbox' id='txtra' name='txtra' value='1' ";if($registro['ra']=="1"){$texto.="checked";}$texto.="/><label for='txtra' id='lbltxtra'><span></span></label>
						       </li>
							<li>
						        <label for='txtrc'>Convivencia:</label>
						        <input type='checkbox' id='txtrc' name='txtrc' value='1' ";if($registro['rc']=="1"){$texto.="checked";}$texto.="/><label for='txtrc' id='lbltxtrc'><span></span></label>
						       </li>
							<li>
						        <label for='txtre'>Especial:</label>
						        <input type='checkbox' id='txtre' name='txtre' value='1' ";if($registro['re']=="1"){$texto.="checked";}$texto.="/><label for='txtre' id='lbltxtre'><span></span></label>
						       </li>
							<li>
						        <label for='txtrf'>Familiar:</label>
						        <input type='checkbox' id='txtrf' name='txtrf' value='1' ";if($registro['rf']=="1"){$texto.="checked";}$texto.="/><label for='txtrf' id='lbltxtrf'><span></span></label>
						       </li>
							<li><br></li>
							<li>
								<button type='button' class='bot_for' id='anterior' onclick='ejecutar(&quot;page.php?p=$pag1&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc&quot;)'><< Anterior</button>
								<button type='submit' id='btnenviar' class='bot_for' title=''>Finalizar</button>
							</li>
						</ul>
					</form>
				</div>";
		return $texto;		
	}

	function secretaria_estudiantes_formulario_guardar10($portal)
	{
		$codenc=$_REQUEST["c"];
		$nomenc=$_REQUEST["n"];
		$graenc=$_REQUEST["g"];

		$obj_fun= new functions();
		$id=$_REQUEST['id'];
		$cp=$_REQUEST['cp'];
		$var_cp=explode(";",$cp);

		$cod_est=trim($var_cp[0]);
		$ra=$_POST['txtra'];
		$rc=$_POST['txtrc'];
		$re=$_POST['txtre'];
		$rf=$_POST['txtrf'];

		@session_start();
		$ano=$_SESSION['ano_lec'];
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){$ano=$_SESSION['ano_mat'];}

		if((($_SESSION['categoria']=="empleados") and (($_SESSION['tip']=='0')||($_SESSION['tip']=='17')))||($_SESSION['coo']=='1')){
			if($id==""){
				$obj_bd = new data ();
				$obj_bd->bd_base($this->bdatos_pacad.$ano);
				$obj_bd->bd_consultar("Select * from m22t where (cod_est='".$cod_est."')");				
				if ($obj_bd->numregistros==0)
				{
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$campos="cod_est, ra, rc, re, rf";
					$valores="'$cod_est', '$ra', '$rc', '$re', '$rf'";
					$obj_bd2->bd_insertar('m22t',$campos,$valores);

					$texto='ACTUALIZACIÓN DE DATOS!. \\n \\n Los datos se han actualizado correctamente.';
					print "<script>alert('".$texto."')</script>";
					$pag=$obj_fun->encrypt('secretaria_estudiantes');
					$opcion="";
					print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
				}else{
					$texto='ADVERTENCIA!!. \\n \\n Este código ya ha sido asignado a otro estudiante';
					print "<script>alert('".$texto."')</script>";
					print "<script>window.history.back();</script>";
				}
			}else{
				$obj_bd = new data ();
				$obj_bd->bd_base($this->bdatos_pacad.$ano);
				$obj_bd->bd_consultar("Select * from m22t where (cod_est='".$cod_est."')");				
				if ($obj_bd->numregistros>0)
				{
					$condicion="(cod_est='".$cod_est."')";
					$valores="cod_est='$cod_est', ra='$ra', rc='$rc', re='$re', rf='$rf'";
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$obj_bd2->bd_modificar_cond('m22t', $valores, $condicion);
				}else{
					$obj_bd2 = new data ();
					$obj_bd2->bd_base($this->bdatos_pacad.$ano);
					$campos="cod_est, ra, rc, re, rf";
					$valores="'$cod_est', '$ra', '$rc', '$re', '$rf'";
					$obj_bd2->bd_insertar('m22t',$campos,$valores);
				}
				$texto='ACTUALIZACIÓN DE DATOS!. \\n \\n Los datos se han actualizado correctamente.';
				print "<script>alert('".$texto."')</script>";
				$pag=$obj_fun->encrypt('secretaria_estudiantes');
				$opcion="";
				print "<script>window.location='page.php?p=$pag&cp=$cp&op=$opcion&id=$id&c=$codenc&n=$nomenc&g=$graenc'</script>";
			}
		}
	}

	function secretaria_estudiantes_eliminar($portal){
		$id=$_REQUEST['id'];
		$obj_fun= new functions();

		@session_start();
		$nom=$_SESSION['nom_usu'];
		
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_bd = new data ();
		$obj_bd->bd_consultar("Select * from m10t where (id='".$id."')");				
		if ($obj_bd->numregistros>0)
		{
			$registro=$obj_bd->bd_extraer();
			$cod_est=$registro['cod_est'];

			for($j=10;$j<=18;$j++){
				$obj_bd2 = new data();
				$obj_bd2->bd_campos("m".$j."t");
				$campos="";
				for($k=0;$k<(count($obj_bd2->campos)-1);$k++){
					$campos.=$obj_bd2->campos[$k].",";
				}
				$campos.=$obj_bd2->campos[$k];
				$obj_bd2->bd_consultar("insert into m".$j."t_eli (".$campos.") select ".$campos." from m".$j."t where (m".$j."t.cod_est='$cod_est')");

				$condicion="(cod_est='".$cod_est."')";
				$valores="usu_eli='$nom', fec_eli='$fec', hor_eli='$hor'";
				$obj_bd2 = new data ();
				$obj_bd2->bd_modificar_cond('m'.$j.'t_eli', $valores, $condicion);

				$obj_bd2 = new data();
				$condicion="(cod_est='".$cod_est."')";
				$obj_bd2->bd_eliminar('m'.$j.'t',$condicion);
			}
			for($j=22;$j<=22;$j++){
				$obj_bd2 = new data();
				$obj_bd2->bd_campos("m".$j."t");
				$campos="";
				for($k=0;$k<(count($obj_bd2->campos)-1);$k++){
					$campos.=$obj_bd2->campos[$k].",";
				}
				$campos.=$obj_bd2->campos[$k];
				$obj_bd2->bd_consultar("insert into m".$j."t_eli (".$campos.") select ".$campos." from m".$j."t where (m".$j."t.cod_est='$cod_est')");

				$condicion="(cod_est='".$cod_est."')";
				$valores="usu_eli='$nom', fec_eli='$fec', hor_eli='$hor'";
				$obj_bd2 = new data ();
				$obj_bd2->bd_modificar_cond('m'.$j.'t_eli', $valores, $condicion);

				$obj_bd2 = new data();
				$condicion="(cod_est='".$cod_est."')";
				$obj_bd2->bd_eliminar('m'.$j.'t',$condicion);
			}
		}

		$texto='ESTUDIANTE. \\n \\n El estudiante se ha eliminado de forma satisfactoria';
		print "<script>alert('".$texto."')</script>";
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('secretaria_estudiantes');
		print "<script>window.location='page.php?p=".$pag."'</script>";	
	}

	function secretaria_estudiantes_certificado($portal)
	{
		$texto='CONSECUTIVO. \\n \\n ¿Desea digitar el número del documento?';
		if($_POST['txtlen']=='0'){
			$pag='inf_cer_not';
		}else{
			$pag='inf_cer_not_ing';
		}
		print "<script>if(confirm('".$texto."')){
							num_con=prompt('Digite el número del documento');
							window.location='pdf/".$pag.".php?id={$_POST['txtid_modal_contenedor_len_cer']}&con=0&inc_esc={$_POST['chkinc_esc']}&tam_pap={$_POST['txttam_pap']}&nc=' + num_con;
						}else{
							window.location='pdf/".$pag.".php?id={$_POST['txtid_modal_contenedor_len_cer']}&con=1&inc_esc={$_POST['chkinc_esc']}&tam_pap={$_POST['txttam_pap']}';
						}
			   </script>";
		/*$texto= "<script>window.location='pdf/inf_cer_not.php?cp={$_REQUEST['cp']}&id={$_REQUEST['id']}'</script>";
		return $texto;*/
	}
	function secretaria_estudiantes_certificado_matricula($portal)
	{
		$texto='HERMANOS. \\n \\n ¿Desea incluir a los hermanos?';
		if($_POST['txtlen_mat']=='0'){
			$pag='inf_cer_mat';
		}else{
			$pag='inf_cer_mat_ing';
		}
		print "<script>if(confirm('".$texto."')){							
							window.location='pdf/".$pag.".php?id={$_POST['txtid_modal_contenedor_len_cer2']}&inc_esc={$_POST['chkinc_esc_mat']}&tam_pap={$_POST['txttam_pap_mat']}&h=1';
						}else{
							window.location='pdf/".$pag.".php?id={$_POST['txtid_modal_contenedor_len_cer2']}&inc_esc={$_POST['chkinc_esc_mat']}&tam_pap={$_POST['txttam_pap_mat']}&h=0';
						}
			   </script>";
		/*$texto= "<script>window.location='pdf/inf_cer_not.php?cp={$_REQUEST['cp']}&id={$_REQUEST['id']}'</script>";
		return $texto;*/
	}
	function secretaria_estudiantes_certificado_matricula_anterior($portal)
	{
		$texto='HERMANOS. \\n \\n ¿Desea incluir a los hermanos?';
		print "<script>if(confirm('".$texto."')){
							window.location='pdf/inf_cer_mat.php?cp={$_REQUEST['cp']}&id={$_REQUEST['id']}&h=1';
						}else{
							
							window.location='pdf/inf_cer_mat.php?cp={$_REQUEST['cp']}&id={$_REQUEST['id']}&h=0';
						}
			   </script>";
	}

	function secretaria_estudiantes_retirar($portal)
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("secretaria_estudiantes_retirar_guardar");

		$id=$_REQUEST['id'];
		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m10t where (id=".$id.")");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$cod_mot="";
			$otro="";
			$obj_bd1 = new data();
			//$obj_bd1->bd_base($this->bdatos_pacad.$var_cp[0]);
			$obj_bd1->bd_consultar("Select * from v23t where (cod_est=".$r['cod_est'].")");
			if ($obj_bd1->numregistros > 0)
			{
				$r1 = $obj_bd1->bd_extraer();
				$fec = $r1['fec'];
				$cod_mot=$r1['cod_mot'];
				$otro=$r1['otro'];
				$texto="
				<div id='encabezado'><h2>Estudiante RETIRADO $ano</h2></div>";
			}else{
				$texto="
				<div id='encabezado'><h2>Retirar Estudiante $ano</h2></div>";
			}
			
			$texto.="
					<div id='formulario'>
					<form action='page.php?p=$pag&cp=$cp' method='post' name='frmregistro_cliente'>
						<input type='hidden' id='txtnue' name='txtnue' value='0'>
						<ul>
							<li>
								<label for='txtcod'>Código:</label>
								<input type='text' id='txtcod' name='txtcod' placeholder='Código' value='{$r['cod_est']}' readonly/>
							</li>
							<li>
								<label for='txtape'>Apellidos:</label>
								<input type='text' id='txtape' name='txtape' placeholder='Apellidos' value='{$r['ape_est']}' readonly/>
							</li>
							<li>
								<label for='txtnom'>Nombres:</label>
								<input type='text' id='txtnom' name='txtnom' placeholder='Nombres' value='{$r['nom_est']}' readonly/>
							</li>
							<li>
								<label for='txtgra'>Grado:</label>
								<input type='text' id='txtgra' name='txtgra' placeholder='Grado' value='{$r['gru']}' readonly/>
							</li>";
				
				$texto.="	<li>
								<label for='txtfec'>Fecha retiro:</label>
								<input type='date' id='txtfec' name='txtfec' placeholder='Fecha de Retiro' value='$fec' required/>
							</li>							
							<li>
								<label for='cbomot'>Motivo:</label>
									<select name='cbomot' id='cbomot' onChange='OtroMotivo(this.value)' required>
										<option value=''>Seleccione un motivo</option>";
								$obj_bd2 = new data();
								$obj_bd2->bd_base_gen();
								$obj_bd2->bd_consultar("Select * from m19t order by des");
								if ($obj_bd2->numregistros > 0)
								{
									$i=1;
									while ($i<=$obj_bd2->numregistros){
										$r2 = $obj_bd2->bd_extraer();
										$texto.="<option value='{$r2['cod']}'";if($cod_mot==$r2['cod']){$texto.=" selected";}$texto.=">{$r2['des']}</option>";
										$i++;
									}
								}
					$texto.="		</select>
							</li>
							<li>
								<label id='lblotro' name='lblotro' for='txtotro' ";if($otro==""){$texto.="style='visibility: hidden;'";}$texto.=">Otro ¿Cuál?:</label>
								<input type='text' id='txtotro' name='txtotro' ";if($otro==""){$texto.="style='visibility: hidden;'";}$texto.=" placeholder='Digite el motivo de retiro' value='{$otro}'/>
							</li>
							<li><br></li>
							<li>
								<button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
							</li>
						</ul>
					</form>
				</div>		
			";
		}
		return $texto;	
	}

	function secretaria_estudiantes_retirar_guardar($portal)
	{	
		$obj_fun= new functions();
		
		@session_start();
		$usu=$_SESSION['ced_pro'];

		date_default_timezone_set("America/Bogota");
		$fec_mov=date('Y-m-d', time());
		$hor_mov=date('H:i:s', time());

		if($_SERVER["HTTP_X_FORWARDED_FOR"]){ 
			$ip1=$_SERVER['REMOTE_ADDR']; 
			$ip2=$_SERVER['HTTP_X_FORWARDED_FOR']; 
		}else{ 
			$ip1=$_SERVER['REMOTE_ADDR'];
			$ip2="";
		}

		$cod 		=trim($_POST['txtcod']);
		$fec		=trim($_POST['txtfec']);
		$cod_mot	=trim($_POST['cbomot']);
		$otro		=trim($_POST['txtotro']);

		$obj_bd1 = new data();
		/*$texto='PRUEBA. \\n \\n año lectivo '.$_SESSION['ano_lec'];
		print "<script>alert('".$texto."')</script>";*/
		$obj_bd1->bd_consultar("Select * from v23t where (cod_est=".$cod.")");
		if ($obj_bd1->numregistros == 0)
		{
			$obj_bd 	= new data();
			$campos 	= "cod_est, fec, cod_mot, otro, usu, fec_mov, hor_mov, ip1, ip2"; 
			$valores	= "'$cod', '$fec', '$cod_mot','$otro','$usu', '$fec_mov', '$hor_mov', '$ip1', '$ip2'"; 
			$obj_bd->bd_insertar("v23t",$campos,$valores);
		}else{
			$obj_bd 	= new data();
			$condicion 	= "cod_est='$cod'";
			$valores	= "cod_mot='$cod_mot', fec='$fec', otro='$otro'";
			$obj_bd->bd_modificar_cond("v23t",$valores,$condicion);
		}

		$obj_bd 	= new data();
		$condicion 	= "cod_est='$cod'"; 
		$valores	= "can='1', fec_can='$fec'";
		$obj_bd->bd_modificar_cond("m10t",$valores,$condicion);

		$cor_rec='';
		$obj_bd->bd_consultar("SELECT cor_pro FROM m02t where (org_adm='1')");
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
		$obj_bd->bd_consultar("SELECT cor_pro FROM m09t where (org_adm='1') or (tip='3')");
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

		$obj_bd->bd_consultar("Select ape_est, nom_est, gru from m10t where (cod_est='".$cod."')");	
		if ($obj_bd->numregistros>0){
			$registro = $obj_bd->bd_extraer();		  
			$ape_est=$registro["ape_est"];
			$nom_est=$registro["nom_est"];
			$gru=$registro["gru"];
		}

		$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'' /><br><br>";
		$mensaje .= "Estudiante Retirado: <br><br>";
		$mensaje .= "Código: <B>$cod</B><br><br>";
		$mensaje .= "Nombre: <B>$nom_est $ape_est</B><br><br>";
		$mensaje .= "Grupo:  <B>$gru</B><br><br>";
		
		$asunto = 'Estudiante Retirado '.$gru;
		if($cor_rec!=''){
			$enviado=$obj_fun->enviar_email($cor_rec,$asunto,$mensaje);
			if(!enviado){
				alert("Se ha presentado un error al enviar el correo");
			}
		}

		$texto='RETIRO DE ESTUDIANTE. \\n \\n El estudiante ha sido retirado';
		
		print "<script>alert('".$texto."')</script>";
		$pag='secretaria_estudiantes';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
	}

	function secretaria_estudiantes_paz_sal()
	{
		$texto="<script>window.location='pdf_".$_SESSION['ie']."/inf_cer_paz_sal.php?cp={$_REQUEST['cp']}&id={$_REQUEST['id']}'</script>";	
		return $texto;
	}
	function secretaria_estudiantes_mat_pen()
	{
		$texto="<script>window.location='pdf_".$_SESSION['ie']."/inf_cer_mat_pen.php?cp={$_REQUEST['cp']}&id={$_REQUEST['id']}'</script>";	
		return $texto;
	}
	function secretaria_estudiantes_val_anu()
	{
		$texto="<script>window.location='pdf_".$_SESSION['ie']."/inf_cer_val_anu.php?cp={$_REQUEST['cp']}&id={$_REQUEST['id']}'</script>";	
		return $texto;
	}
	function secretaria_estudiantes_pag_mat()
	{
		$texto="<script>window.location='pdf_".$_SESSION['ie']."/inf_cer_pag_mat.php?cp={$_REQUEST['cp']}&id={$_REQUEST['id']}'</script>";	
		return $texto;
	}
	function secretaria_estudiantes_pag_pen()
	{
		$texto="<script>window.location='pdf_".$_SESSION['ie']."/inf_cer_pag_pen.php?cp={$_REQUEST['cp']}&id={$_REQUEST['id']}'</script>";	
		return $texto;
	}

	function secretaria_matriculas($portal){
		@session_start();
		$ced_pro=$_SESSION['ced_pro'];
		$obj_fun = new functions();
		$pag1=$obj_fun->encrypt($portal.'_matriculas_impresiones');
		$pag2=$obj_fun->encrypt($portal.'_matriculas_listado');
		$pag3=$obj_fun->encrypt($portal.'_matriculas_matricular');
		$pag4=$obj_fun->encrypt($portal.'_matriculas_documentos');
		$pag5=$obj_fun->encrypt($portal.'_matriculas_documentos_asignar');
		$pag6=$obj_fun->encrypt($portal.'_matriculas_verificar_folios');
		$pag7=$obj_fun->encrypt($portal.'_matriculas_documentos_listados');
		$pag8=$obj_fun->encrypt($portal.'_matriculas_documentos_listados_nuevos');
		$pag9=$obj_fun->encrypt($portal.'_matriculas_pagos_sin_matricular');
		$pag10=$obj_fun->encrypt($portal.'_matriculas_documentos_enviados');
		$pag11=$obj_fun->encrypt($portal.'_matriculas_listado_inscritos');
		$pag12=$obj_fun->encrypt($portal.'_matriculas_listado_cupo');
		$pag13=$obj_fun->encrypt($portal.'_matriculas_listado_personal');

		$pag14="pdf/inf_emp_asi_mat.php";

		$men6="¿Desea asignar números de folio?";
		$men6="¿Desea asignar números de folio?";
		if(($_SESSION['cargo']=="Secretaría Académica")){
			$texto="<div id='encabezado'><h2>DOCUMENTOS PARA MATRÍCULAS</h2></div>";
			$texto.="<div id='formulario'>
							<ul>
								<li>
									<button type='button' class='bot_for' id='btn' onclick='abrir_enlace(&quot;$pag4&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-save fa-fw'></i>Crear Documentos</button>
									<button type='button' class='bot_for' id='btn' onclick='abrir_enlace(&quot;$pag5&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-save fa-fw'></i>Asignar Documentos</button>
									<button type='button' class='bot_for' id='btnfrases_finales_despues_todos' onclick='abrir_enlace(&quot;$pag7&quot;)'><i class='fa fa-print fa-fw'></i>Listado General para Matrículas Antíguos</button>
									<button type='button' class='bot_for' id='btnfrases_finales_despues_todos' onclick='abrir_enlace(&quot;$pag8&quot;)'><i class='fa fa-print fa-fw'></i>Listado General para Matrículas Nuevos</button>
								</li>
		   						<li>
		   							<button type='button' class='bot_for' id='btn' onclick='abrir_enlace(&quot;$pag1&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Impresiones</button>
		   							<button type='button' class='bot_for' id='btnempleados_asignados' onclick='abrir_ventana(&quot;$pag14&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Personal Asignado a Matrículas ".$_SESSION['ano_lec']."</button>
		   						</li>
								</li>
		   						<li><br></li>
		   					</ul>
				    </div>";
		}
		$texto.="<div id='encabezado'><h2>MATRÍCULAS</h2></div>";
		$texto.="<div id='formulario'>
						<ul>
							<li>";
		if((($_SESSION['cargo']=="Secretaría Académica"))||($_SESSION['cargo']=="Enfermería")||($_SESSION['cargo']=="Coordinador de Sección")){
			$texto.="		
								<button type='button' class='bot_for' id='btn' onclick='abrir_enlace(&quot;$pag10&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Documentos Enviados</button>
							";
	   	}else{
			$obj_bd = new data();
			$obj_bd->bd_consultar("select * from v64t where (ced_pro='".$ced_pro."')");
			if($obj_bd->numregistros>0){
				$texto.="	<button type='button' class='bot_for' id='btn' onclick='abrir_enlace(&quot;$pag10&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Documentos Enviados</button>";
			}
		}
	   	if((($_SESSION['cargo']=="Secretaría Académica"))||($_SESSION['cargo']=="Coordinación de Admisiones")||($_SESSION['cargo']=="Recepción")||($_SESSION['cargo']=="Rector")){
			$texto.="		
								<button type='button' class='bot_for' id='btn' onclick='abrir_enlace(&quot;$pag2&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Listado Matriculados</button>
							";
		}
		if(($_SESSION['cargo']=="Secretaría Académica")){
			$texto.="		
								<button type='button' class='bot_for' id='btn' onclick='abrir_enlace(&quot;$pag3&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-indent fa-fw'></i>Matricular</button>
								<button type='button' class='bot_for' id='btnasi_fol' onclick='abrir_enlace(&quot;$pag6&quot;,&quot;$men6&quot;,&quot;&quot;,&quot;&quot;)'><i class='fa fa-indent fa-fw'></i>Verificar Números de Folio</button>
							";
		}else{
			$obj_bd = new data();
			$obj_bd->bd_consultar("select * from v64t where (ced_pro='".$ced_pro."')");
			if($obj_bd->numregistros>0){
				$texto.="	<button type='button' class='bot_for' id='btn' onclick='abrir_enlace(&quot;$pag3&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-indent fa-fw'></i>Matricular</button>";
			}
		}
		if(($_SESSION['cargo']=="Secretaría Académica")||($_SESSION['cargo']=="Coordinación de Admisiones")){
			$texto.="		
								<button type='button' class='bot_for' id='btnfrases_finales_despues_todos' onclick='abrir_enlace(&quot;$pag9&quot;)'><i class='fa fa-print fa-fw'></i>Pagos sin Matricular</button>";
		}
		$texto.="</li>";						
		if(($_SESSION['cargo']=="Secretaría Académica")||($_SESSION['cargo']=="Rector")){
			$texto.="		<li>
								<button type='button' class='bot_for' id='btn' onclick='abrir_enlace(&quot;$pag12&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Cupos Reservados</button>
								<button type='button' class='bot_for' id='btn' onclick='abrir_enlace(&quot;$pag13&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Listado x Personal</button>
							</li>
	   						<li><br></li>";
	   	}
		$texto.="		</ul>
			    </div>";
		if((($_SESSION['cargo']=="Secretaría Académica"))||($_SESSION['cargo']=="Rector")||($_SESSION['con_des_hum_adm']=='1')||($_SESSION['con_eco_adm']=='1')||($_SESSION['org_adm']=='1')){
			$texto.="<div id='encabezado'><h2>ADMISIONES</h2></div>";
			$texto.="<div id='formulario'>
						<ul>";
		
			$texto.="		<li>
								<button type='button' class='bot_for' id='btn' onclick='abrir_enlace(&quot;$pag11&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Listado Inscritos</button>
							</li>
							<li><br></li>";	    
			$texto.="	</ul>
			    </div>";
		}
		return $texto;
	}

function secretaria_matriculas_documentos()
	{
		@session_start();
		$tip=$_SESSION['tip'];
		$ano=$_SESSION['ano_lec'];

		$letra=$_REQUEST['l'];
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('secretaria_matriculas_documentos');
		$pag1=$obj_fun->encrypt('secretaria_matriculas_documentos_formulario');
		$texto="<div id='superior_lista'>";
		$texto.="<div id='superior_lista_boton1'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag1&quot;)'><i class='fa fa-plus fa-fw'></i> Crear</button></div>";
		
		$texto.="</div>
				 <div id='encabezado_lista'><h2>Documentos para Matrícula Creados</h2></div>";
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select cod, des, sig, obl, ins, env_vir, con_enf from m32t order by cod, des");
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:10%'><h4>Código</h4></div>
						 <div id='col2' style='width:40%'><h4>Descripción</h4></div>
						 <div id='col3' style='width:5%'><h4>Sigla</h4></div>
						 <div id='col4' style='width:8%'><h4>Admisión</h4></div>
						 <div id='col5' style='width:8%'><h4>Secretaría</h4></div>
						 <div id='col6' style='width:8%'><h4>Virtual</h4></div>
						 <div id='col7' style='width:8%'><h4>Enfermería</h4></div>
						 <div id='col8' style='width:3%'><img src='img/modificar.png' width='20' height='20' title='Señale un registro para modificar'></div>
						 <div id='col9' style='width:3%'><img src='img/eliminar.png' width='20' height='20' title='Señale un registro para Eliminar'></div>
					</li>";
			
			$pag=$obj_fun->encrypt('secretaria_matriculas_documentos_editar');
			$pag1=$obj_fun->encrypt('secretaria_matriculas_documentos_eliminar');
			$men='ELIMINAR';
			
			$i=1;
			$fondo=false;
			$fila=0;
	        $tot_ti=2;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$cod=$registro["cod"];
				$codenc=$obj_fun->encrypt($cod);
				$des=($registro["des"]);
				$sig=($registro["sig"]);
				$obl=$registro["obl"];
				$ins=$registro["ins"];
				$env_vir=$registro["env_vir"];
				$con_enf=$registro["con_enf"];
				switch ($obl) {
					case '':
						$obl="";
						break;
					case '1':
						$obl="X";
						break;
				}
				switch ($ins) {
					case '':
						$ins="";
						break;
					case '1':
						$ins="X";
						break;
				}
				switch ($env_vir) {
					case '':
						$env_vir="";
						break;
					case '1':
						$env_vir="X";
						break;
				}
				switch ($con_enf) {
					case '':
						$con_enf="";
						break;
					case '1':
						$con_enf="X";
						break;
				}
				
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							<div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
								<div id='col1' style='width:10%'>$cod</div>
									<div id='col2' style='width:40%; text-align:left'>$des</div>
									<div id='col3' style='width:5%;'>$sig</div>
									<div id='col4' style='width:8%;'>$ins</div>
									<div id='col5' style='width:8%;'>$obl</div>
									<div id='col6' style='width:8%;'>$env_vir</div>
									<div id='col7' style='width:8%;'>$con_enf</div>
									<div id='col8' style='width:3%'><a href='page.php?p=$pag&c=$codenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/modificar.png' width='20' height='20' title='Modificar registro'></a></div>
									<div id='col9' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag1&quot;,&quot;$codenc&quot;)'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/eliminar.png' width='20' height='20' title='Eliminar registro'></a></div>
							 </div>
						 </li>";
				$i+=1;
				$fila++;
				$fondo=!$fondo;
			}

		}
		$texto.="</ul>
				</div>		
		";
		return $texto;	
	}

	function secretaria_matriculas_documentos_formulario()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$con=0;

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from m32t order by id DESC LIMIT 1");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$con = intval($r['cod']);
		}
		$con++;
		if($con<10){
			$con="0".strval($con);
		}

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("secretaria_matriculas_documentos_formulario_guardar");
		$texto="
				<div id='encabezado'><h2>Crear Documentos para Matrícula</h2></div>
				<div id='formulario'>
					<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
						<input type='hidden' id='txtnue' name='txtnue' value='1'>
						<ul>
							<li>
								<label for='txtcod'>Código:</label>
								<input type='text' id='txtcod' name='txtcod' value='$con' readonly/>
							</li>
							<li>
								<label for='txtdes'>Descripción:</label>
								<input type='text' id='txtdes' name='txtdes' title='Escriba la descripción del documento' required/>
							</li>
							<li>
								<label for='txtsig'>Sigla:</label>
								<input type='text' id='txtsig' name='txtsig' title='Escriba la sigla del documento de 3 caracteres' maxlength='3' required/>
							</li>
							<li>
								<label for='txtobl'>Entrega en Secretaría:</label>
								<input type='checkbox' id='txtobl' name='txtobl' value='1' title='Active la casilla si el documento sólo se puede entregar en secretaría académica'/><label for='txtobl' id='lbltxtobl' title='Active la casilla si el documento sólo se puede entregar en secretaría académica'><span></span></label>
							</li>
							<li>
								<label for='txtins'>Sólo para Admisión:</label>
								<input type='checkbox' id='txtins' name='txtins' value='1' title='Active la casilla si el documento solo se requiere para la admisión del estudiante'/><label for='txtins' id='lbltxtins' title='Active la casilla si el documento solo se requiere para la admisión del estudiante'><span></span></label>
							</li>
							<li>
								<label for='txtsol_nue'>Sólo Estudiantes Nuevos:</label>
								<input type='checkbox' id='txtsol_nue' name='txtsol_nue' value='1' title='Active la casilla si el documento solo se requiere para estudiantes nuevos'/><label for='txtsol_nue' id='lbltxtsol_nue' title='Active la casilla si el documento solo se requiere para estudiantes nuevos'><span></span></label>
							</li>
							<li>
								<label for='txtrep'>Sólo Estudiantes Repitentes:</label>
								<input type='checkbox' id='txtrep' name='txtrep' value='1' title='Active la casilla si el documento solo se requiere para estudiantes repitentes'/><label for='txtrep' id='lbltxtrep' title='Active la casilla si el documento solo se requiere para estudiantes repitentes'><span></span></label>
							</li>
							<li>
								<label for='txtenv_vir'>Envío por Plataforma:</label>
								<input type='checkbox' id='txtenv_vir' name='txtenv_vir' value='1' onChange='verificar_envio_plataforma(this.id);' title='Active la casilla si el documento se puede adjuntar através de la plataforma'/><label for='txtenv_vir' id='lbltxtenv_vir' title='Active la casilla si el documento se puede adjuntar através de la plataforma'><span></span></label>
							</li>
							<div id='envio_plataforma' style='display: none;'>
								<li>
									<label for='txtnom_vir'>Nombre Virtual:</label>
									<input type='text' id='txtnom_vir' name='txtnom_vir' title='Escriba un nombre sin espacios para identificar este documento' maxlength='30'/>
								</li>
								<li>
									<label for='txtreq_adj'>El archivo es Obligatorio:</label>
									<input type='checkbox' id='txtreq_adj' name='txtreq_adj' value='1' title='Active la casilla si el documento es obligatorio'/><label for='txtreq_adj' id='lbltxtreq_adj' title='Active la casilla si el documento es obligatorio'><span></span></label>
								</li>
								<li>
									<label for='txtasi_est'>Asignación por Estudiante:</label>
									<input type='checkbox' id='txtasi_est' name='txtasi_est' value='1' title='Active la casilla si el documento se solicitará a algunos estudiantes'/><label for='txtasi_est' id='lbltxtasi_est' title='Active la casilla si el documento se solicitará a algunos estudiantes'><span></span></label>
								</li>
								<li>
									<label style='width:30%;display:inline-block;'>Consultado por:</label>
									<div style='width:65%;display:inline-block;text-align: left;'>
										<input type='checkbox' id='txtcon_enf' name='txtcon_enf' value='1'/>
										<label style='width:5%;display:inline-block;' for='txtcon_enf' id='lbltxtcon_enf' title='Active la casilla si el documento será consultado desde enfermería'><span></span></label><label style='width:15%;display:inline-block;' for='txtcon_enf'>Enfermería</label>
										<input type='checkbox' id='txtcon_des_hum' name='txtcon_des_hum' value='1'/>
										<label style='width:5%;display:inline-block;' for='txtcon_des_hum' id='lbltxtcon_des_hum' title='Active la casilla si el documento será consultado desde desarrollo humano'><span></span></label><label style='width:15%;display:inline-block;' for='txtcon_des_hum'>Desarrollo Humano</label>
										<input type='checkbox' id='txtcon_car' name='txtcon_car' value='1'/>
										<label style='width:5%;display:inline-block;' for='txtcon_car' id='lbltxtcon_car' title='Active la casilla si el documento será consultado desde cartera'><span></span></label><label style='width:15%;display:inline-block;' for='txtcon_car'>Cartera</label>
										<input type='checkbox' id='txtcon_coo' name='txtcon_coo' value='1'/>
										<label style='width:5%;display:inline-block;' for='txtcon_coo' id='lbltxtcon_coo' title='Active la casilla si el documento será consultado desde coordinaciones de convivencia'><span></span></label><label style='width:15%;display:inline-block;' for='txtcon_coo'>Convivencia</label>
									</div>
								</li>
								<li>
						    		<label style='width: 30%; display: inline-block;'>Por Actividad del Responsable:</label>
							    	<div style='width: 60%; display: inline-block;'>
							    		<input type='radio' style='width: 7%; display: inline-block;' id='optact_eco_pri0' name='optact_eco_pri' value='0' checked><label style='width: 17%; display: inline-block;' for='optact_eco_pri0'>Todos</label>
							    		<input type='radio' style='width: 7%; display: inline-block;' id='optact_eco_pri1' name='optact_eco_pri' value='1' ><label style='width: 17%; display: inline-block;' for='optact_eco_pri1'>Empleados</label>
							    		<input type='radio' style='width: 7%; display: inline-block;' id='optact_eco_pri2' name='optact_eco_pri' value='2' ><label style='width: 17%; display: inline-block;' for='optact_eco_pri2'>Independientes</label>
							    		<input type='radio' style='width: 7%; display: inline-block;' id='optact_eco_pri3' name='optact_eco_pri' value='3' ><label style='width: 17%; display: inline-block;' for='optact_eco_pri3'>Pensionados</label>
							    	</div>
							    </li>
							    <li>
						    		<label style='width: 30%; display: inline-block;'>Padres de Familia:</label>
							    	<div style='width: 60%; display: inline-block;'>
							    		<input type='radio' style='width: 7%; display: inline-block;' id='optver_pad0' name='optver_pad' value='0' checked><label style='width: 17%; display: inline-block;' for='optact_eco_pri0'>Ambos</label>
							    		<input type='radio' style='width: 7%; display: inline-block;' id='optver_pad1' name='optver_pad' value='1' ><label style='width: 17%; display: inline-block;' for='optver_pad1'>Sólo papá</label>
							    		<input type='radio' style='width: 7%; display: inline-block;' id='optver_pad2' name='optver_pad' value='2' ><label style='width: 17%; display: inline-block;' for='optver_pad2'>Sólo mamá</label>
							    	</div>
							    </li>
								<li>
									<label for='txtins_dil'>Instrucciones para Diligenciar:</label>
									<textarea id='txtins_dil' name='txtins_dil' title='Instrucciones que pueden servir para los padres de familia'/></textarea>

								</li>
							</div>
							<li>
								<label for='cbogra_min'>Nivel Mínimo:</label>
								<select name='cbogra_min' id='cbogra_min' title='Mínimo para envío del documento' required>";
								$obj_bd1 = new data();
								$obj_bd1->bd_base_gen();
								$obj_bd1->bd_consultar("Select * from m27t order by id");
								if ($obj_bd1->numregistros > 0){
									$texto.="<option value='' selected></option>";
									$i=1;
									while ($i<=$obj_bd1->numregistros){
										$registro1 = $obj_bd1->bd_extraer();
										$niv=$registro1["niv"];		  
										$des=$registro1["des"];
										$val=$registro1["val"];
										$nombre = $niv." ".$des;
									
									    $texto.="<option value='$val'>$nombre</option>";
										
									    $i++;
									}
								}
		$texto.="				</select>
							</li>
							<li>				
								<label for='cbogra_max'>Nivel Máximo:</label>
								<select name='cbogra_max' id='cbogra_max' title='Máximo para envío del documento' required>";
								
								$obj_bd1->bd_consultar("Select * from m27t order by id");
								if ($obj_bd1->numregistros > 0){
									$texto.="<option value='' selected></option>";
									$i=1;
									while ($i<=$obj_bd1->numregistros){
										$registro1 = $obj_bd1->bd_extraer();
										$niv=$registro1["niv"];		  
										$des=$registro1["des"];
										$val=$registro1["val"];
										$nombre = $niv." ".$des;
									
									    $texto.="<option value='$val'>$nombre</option>";
										
									    $i++;
									}
								}
		$texto.="				</select>
							</li>
							<li>
								<label for='txtest'>Activo:</label>
								<input type='checkbox' id='txtest' name='txtest' value='1' title='Active la casilla para activar el documento'/><label for='txtest' id='lbltxtest' title='Active la casilla para activar el documento'><span></span></label>
							</li>
							<li><br></li>
							<li>
								<button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
							</li>
						</ul>
					</form>
				</div>";
		return $texto;	
	}

	function secretaria_matriculas_documentos_formulario_guardar()
	{	
		$nue 		=trim($_POST['txtnue']);
		$cod 		=trim($_POST['txtcod']);
		$des 		=trim($_POST['txtdes']);
		$sig 		=trim($_POST['txtsig']);
		$obl 		=trim($_POST['txtobl']);
		$ins 		=trim($_POST['txtins']);
		$sol_nue 	=trim($_POST['txtsol_nue']);
		$rep 		=trim($_POST['txtrep']);
		$env_vir 	=trim($_POST['txtenv_vir']);
		$gra_min 	=trim($_POST['cbogra_min']);
		$gra_max 	=trim($_POST['cbogra_max']);
		$est 		=trim($_POST['txtest']);
		$nom_vir 	="";
		$req_adj 	="";
		$asi_est 	="";
		$ins_dil 	="";
		$con_enf 	="";
		if($env_vir=="1"){
			$nom_vir 	=trim($_POST['txtnom_vir']);
			$req_adj 	=trim($_POST['txtreq_adj']);
			$asi_est 	=trim($_POST['txtasi_est']);
			$con_enf 	=trim($_POST['txtcon_enf']);
			$con_des_hum=trim($_POST['txtcon_des_hum']);
			$con_car 	=trim($_POST['txtcon_car']);
			$con_coo 	=trim($_POST['txtcon_coo']);
			$act_eco_pri=trim($_POST['optact_eco_pri']);
			$ver_pad 	=trim($_POST['optver_pad']);
			$ins_dil 	=trim($_POST['txtins_dil']);
			$text = str_replace('"', "'", $ins_dil);
			$text = str_replace(';', ",", $text);  
			$ins_dil=mberegi_replace("[\n|\r|\n\r|\t|\0|\x0B]", " ",$text);
			$ins_dil=addslashes(trim($ins_dil));
		}

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from m32t where (cod='$cod')");
		if ($obj_bd->numregistros > 0)
		{
			if($nue=="1"){
				$obj_bd->bd_consultar("Select * from m32t where (des='$des')");
				if ($obj_bd->numregistros > 0)
				{
					$texto='Documento. \\n \\n Este documento ya existe';
				}
			}else{
				$condicion 	= "cod='$cod'";
				$valores	= "des='$des', sig='$sig', obl='$obl', ins='$ins', nue='$sol_nue', rep='$rep', env_vir='$env_vir', nom_vir='$nom_vir', req_adj='$req_adj', asi_est='$asi_est'";
				$valores	.=", ins_dil='$ins_dil', con_enf='$con_enf', con_des_hum='$con_des_hum', con_car='$con_car', con_coo='$con_coo', act_eco_pri='$act_eco_pri', ver_pad='$ver_pad', gra_min='$gra_min', gra_max='$gra_max', est='$est'";
				$obj_bd1 = new data();
				$obj_bd1->bd_base_gen();
				$obj_bd1->bd_modificar_cond("m32t",$valores,$condicion);
				$texto='MODIFICACIÓN DE DOCUMENTO. \\n \\n El documento se ha modificado de forma satisfactoria';					
			}
		}
		else
		{
			$obj_bd->bd_consultar("Select * from m32t where (des='$des')");
			if ($obj_bd->numregistros > 0)
			{
				$texto='Documento. \\n \\n Este documento ya existe';
			}else{
				@session_start();
				$usu=$_SESSION['ced_pro'];
			
				date_default_timezone_set("America/Bogota");
				
				$fec=date('Y/m/d', time());
				$hor=date('H:i', time());

				$campos 	= "cod, des, sig, obl, ins, nue, rep, env_vir, nom_vir, req_adj, asi_est, usu, fec, hor, ins_dil, con_enf, con_des_hum, con_car, con_coo, act_eco_pri, ver_pad, gra_min, gra_max, est"; 
				$valores	= "'$cod', '$des', '$sig', '$obl', '$ins', '$sol_nue', '$rep', '$env_vir', '$nom_vir', '$req_adj', '$asi_est', '$usu', '$fec', '$hor','$ins_dil','$con_enf','$con_des_hum','$con_car','$con_coo','$act_eco_pri','$ver_pad', '$gra_min', '$gra_max', '$est'";
				$obj_bd1 = new data();
				$obj_bd1->bd_base_gen(); 
				$obj_bd1->bd_insertar("m32t",$campos,$valores);

				$texto='CREACIÓN DE DOCUMENTO. \\n \\n El documento se ha agregado de forma satisfactoria';
			}
			
		}
		
		$obj_fun= new functions();
		print "<script>alert('".$texto."')</script>";
		$pag='secretaria_matriculas_documentos';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
	}

	function secretaria_matriculas_documentos_editar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$codenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$cod=$obj_fun->decrypt($codenc);
		$pag=$obj_fun->encrypt("secretaria_matriculas_documentos_formulario_guardar");

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from m32t where (cod='$cod')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$nom_vir=$r['nom_vir'];
			$texto="
				<div id='encabezado'><h2>Modificar Documentos para Matrícula</h2></div>
				<div id='formulario'>
					<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
						<input type='hidden' id='txtnue' name='txtnue' value='0'>
						<ul>
							<li>
								<label for='txtcod'>Código:</label>
								<input type='text' id='txtcod' name='txtcod' value='{$r['cod']}' readonly/>
							</li>
							<li>
								<label for='txtdes'>Descripción:</label>
								<input type='text' id='txtdes' name='txtdes' title='Escriba la descripción del documento' value='{$r['des']}' required/>
							</li>
							<li>
								<label for='txtsig'>Sigla:</label>
								<input type='text' id='txtsig' name='txtsig' title='Escriba la sigla del documento de 3 caracteres' value='{$r['sig']}' maxlength='3' required/>
							</li>
							<li>
								<label for='txtobl'>Entrega en Secretaría:</label>
								<input type='checkbox' id='txtobl' name='txtobl' value='1' title='Active la casilla si el documento sólo se puede entregar en secretaría académica'";if($r['obl']=='1'){$texto.=" checked";}$texto.="/><label for='txtobl' id='lbltxtobl' title='Active la casilla si el documento sólo se puede entregar en secretaría académica'><span></span></label>
							</li>
							<li>
								<label for='txtins'>Sólo para Admisión:</label>
								<input type='checkbox' id='txtins' name='txtins' value='1' title='Active la casilla si el documento solo se requiere para la admisión del estudiante'";if($r['ins']=='1'){$texto.=" checked";}$texto.="/><label for='txtins' id='lbltxtins' title='Active la casilla si el documento solo se requiere para la admisión del estudiante'><span></span></label>
							</li>
							<li>
								<label for='txtsol_nue'>Sólo Estudiantes Nuevos:</label>
								<input type='checkbox' id='txtsol_nue' name='txtsol_nue' value='1' title='Active la casilla si el documento solo se requiere para estudiantes nuevos'";if($r['nue']=='1'){$texto.=" checked";}$texto.="/><label for='txtsol_nue' id='lbltxtsol_nue' title='Active la casilla si el documento solo se requiere para estudiantes nuevos'><span></span></label>
							</li>
							<li>
								<label for='txtrep'>Sólo Estudiantes Repitentes:</label>
								<input type='checkbox' id='txtrep' name='txtrep' value='1' title='Active la casilla si el documento solo se requiere para estudiantes repitentes'";if($r['rep']=='1'){$texto.=" checked";}$texto.="/><label for='txtrep' id='lbltxtrep' title='Active la casilla si el documento solo se requiere para estudiantes repitentes'><span></span></label>
							</li>
							<li>
								<label for='txtenv_vir'>Envío por Plataforma:</label>
								<input type='checkbox' id='txtenv_vir' name='txtenv_vir' value='1' onChange='verificar_envio_plataforma(this.id,&quot;$nom_vir&quot;);' title='Active la casilla si el documento se puede adjuntar através de la plataforma'";if($r['env_vir']=='1'){$texto.=" checked";}$texto.="/><label for='txtenv_vir' id='lbltxtenv_vir' title='Active la casilla si el documento se puede adjuntar através de la plataforma'><span></span></label>
							</li>";
							if($r['env_vir']=='1'){
								$texto.="<div id='envio_plataforma' style='display: block;'>";
							}else{
								$texto.="<div id='envio_plataforma' style='display: none;'>";
							}
							$texto.="
								<li>
									<label for='txtnom_vir'>Nombre Virtual:</label>
									<input type='text' id='txtnom_vir' name='txtnom_vir' title='Escriba un nombre sin espacios para identificar este documento' maxlength='30' value='{$r['nom_vir']}'/>
								</li>
								<li>
									<label for='txtreq_adj'>El archivo es Obligatorio:</label>
									<input type='checkbox' id='txtreq_adj' name='txtreq_adj' value='1' title='Active la casilla si el documento es obligatorio'";if($r['req_adj']=='1'){$texto.=" checked";}$texto.="/><label for='txtreq_adj' id='lbltxtreq_adj' title='Active la casilla si el documento es obligatorio'><span></span></label>
								</li>
								<li>
									<label for='txtasi_est'>Asignación por Estudiante:</label>
									<input type='checkbox' id='txtasi_est' name='txtasi_est' value='1' title='Active la casilla si el documento se solicitará a algunos estudiantes'";if($r['asi_est']=='1'){$texto.=" checked";}$texto.="/><label for='txtasi_est' id='lbltxtasi_est' title='Active la casilla si el documento se solicitará a algunos estudiantes'><span></span></label>
								</li>
								<li>
									<label style='width:30%;display:inline-block;'>Consultado por:</label>
									<div style='width:65%;display:inline-block;text-align: left;'>
										<input type='checkbox' id='txtcon_enf' name='txtcon_enf' value='1'";if($r['con_enf']=='1'){$texto.=" checked";}$texto.="/>
										<label style='width:5%;display:inline-block;' for='txtcon_enf' id='lbltxtcon_enf' title='Active la casilla si el documento será consultado desde enfermería'><span></span></label><label style='width:15%;display:inline-block;' for='txtcon_enf'>Enfermería</label>
										<input type='checkbox' id='txtcon_des_hum' name='txtcon_des_hum' value='1'";if($r['con_des_hum']=='1'){$texto.=" checked";}$texto.="/>
										<label style='width:5%;display:inline-block;' for='txtcon_des_hum' id='lbltxtcon_des_hum' title='Active la casilla si el documento será consultado desde desarrollo humano'><span></span></label><label style='width:15%;display:inline-block;' for='txtcon_des_hum'>Desarrollo Humano</label>
										<input type='checkbox' id='txtcon_car' name='txtcon_car' value='1'";if($r['con_car']=='1'){$texto.=" checked";}$texto.="/>
										<label style='width:5%;display:inline-block;' for='txtcon_car' id='lbltxtcon_car' title='Active la casilla si el documento será consultado desde cartera'><span></span></label><label style='width:15%;display:inline-block;' for='txtcon_car'>Cartera</label>.
										<input type='checkbox' id='txtcon_coo' name='txtcon_coo' value='1'";if($r['con_coo']=='1'){$texto.=" checked";}$texto.="/>
										<label style='width:5%;display:inline-block;' for='txtcon_coo' id='lbltxtcon_coo' title='Active la casilla si el documento será consultado desde coordinaciones de convivencia'><span></span></label><label style='width:15%;display:inline-block;' for='txtcon_coo'>Convivencia</label>
									</div>
								</li>
								<li>
									<label style='width: 30%; display: inline-block;'>Por Actividad del Responsable:</label>
							    	<div style='width: 60%; display: inline-block;'>
							    		<input type='radio' style='width: 7%; display: inline-block;' id='optact_eco_pri0' name='optact_eco_pri' value='0' ";if($r['act_eco_pri']=="0"){$texto.=" checked";}$texto.="><label style='width: 17%; display: inline-block;' for='optact_eco_pri0'>Todos</label>
							    		<input type='radio' style='width: 7%; display: inline-block;' id='optact_eco_pri1' name='optact_eco_pri' value='1' ";if($r['act_eco_pri']=="1"){$texto.=" checked";}$texto.="><label style='width: 17%; display: inline-block;' for='optact_eco_pri1'>Empleados</label>
							    		<input type='radio' style='width: 7%; display: inline-block;' id='optact_eco_pri2' name='optact_eco_pri' value='2' ";if($r['act_eco_pri']=="2"){$texto.=" checked";}$texto.="><label style='width: 17%; display: inline-block;' for='optact_eco_pri2'>Independientes</label>
							    		<input type='radio' style='width: 7%; display: inline-block;' id='optact_eco_pri3' name='optact_eco_pri' value='3' ";if($r['act_eco_pri']=="3"){$texto.=" checked";}$texto.="><label style='width: 17%; display: inline-block;' for='optact_eco_pri3'>Pensionados</label>
							    	</div>
							    </li>
							    <li>
						    		<label style='width: 30%; display: inline-block;'>Padres de Familia:</label>
							    	<div style='width: 60%; display: inline-block;'>
							    		<input type='radio' style='width: 7%; display: inline-block;' id='optver_pad0' name='optver_pad' value='0' ";if($r['ver_pad']=="0"){$texto.=" checked";}$texto.="><label style='width: 17%; display: inline-block;' for='optact_eco_pri0'>Ambos</label>
							    		<input type='radio' style='width: 7%; display: inline-block;' id='optver_pad1' name='optver_pad' value='1' ";if($r['ver_pad']=="1"){$texto.=" checked";}$texto.="><label style='width: 17%; display: inline-block;' for='optver_pad1'>Sólo papá</label>
							    		<input type='radio' style='width: 7%; display: inline-block;' id='optver_pad2' name='optver_pad' value='2' ";if($r['ver_pad']=="2"){$texto.=" checked";}$texto.="><label style='width: 17%; display: inline-block;' for='optver_pad2'>Sólo mamá</label>
							    	</div>
							    </li>
								<li>
									<label for='txtins_dil'>Instrucciones para Diligenciar:</label>
									<textarea id='txtins_dil' name='txtins_dil' title='Instrucciones que pueden servir para los padres de familia'/>".stripslashes($r['ins_dil'])."</textarea>
									
								</li>
							</div>
							<li>
								<label for='cbogra_min'>Nivel Mínimo:</label>
								<select name='cbogra_min' id='cbogra_min' title='Mínimo para realizar inscripción' required>";
								$obj_bd1 = new data();
								$obj_bd1->bd_base_gen();
								$obj_bd1->bd_consultar("Select * from m27t order by id");
								if ($obj_bd1->numregistros > 0){
									$texto.="<option value='' selected></option>";
									$i=1;
									while ($i<=$obj_bd1->numregistros){
										$registro1 = $obj_bd1->bd_extraer();
										$niv=$registro1["niv"];		  
										$des=$registro1["des"];
										$val=$registro1["val"];
										$nombre = $niv." ".$des;
									
									    $texto.="<option value='$val'";if($r["gra_min"]==$val){$texto.=" selected";}$texto.=">$nombre</option>";
										
									    $i++;
									}
								}
		$texto.="				</select>
							</li>
							<li>				
								<label for='cbogra_max'>Nivel Máximo:</label>
								<select name='cbogra_max' id='cbogra_max' title='Máximo para realizar inscripción' required>";
								
								$obj_bd1->bd_consultar("Select * from m27t order by id");
								if ($obj_bd1->numregistros > 0){
									$texto.="<option value='' selected></option>";
									$i=1;
									while ($i<=$obj_bd1->numregistros){
										$registro1 = $obj_bd1->bd_extraer();
										$niv=$registro1["niv"];		  
										$des=$registro1["des"];
										$val=$registro1["val"];
										$nombre = $niv." ".$des;
									
									    $texto.="<option value='$val'";if($r["gra_max"]==$val){$texto.=" selected";}$texto.=">$nombre</option>";
										
									    $i++;
									}
								}
		$texto.="				</select>
							</li>
							<li>
								<label for='txtest'>Activo:</label>
								<input type='checkbox' id='txtest' name='txtest' value='1' title='Active la casilla para activar el documento'";if($r['est']=='1'){$texto.=" checked";}$texto.="/><label for='txtest' id='lbltxtest' title='Active la casilla para activar el documento'><span></span></label>
							</li>
							<li><br></li>
							<li>
								<button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
							</li>
						</ul>
					</form>
				</div>		
			";
		}
		return $texto;	
	}

	function secretaria_matriculas_documentos_eliminar()
	{
		$codenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$cod=$obj_fun->decrypt($codenc);

		$eliminar=true;
		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from m33t where (cod_doc='$cod')");
		if ($obj_bd->numregistros == 0)
		{
			$obj_bd1 = new data();
			$ano = $_SESSION["ano_mat"];
			while($obj_bd1->bd_base($obj_bd1->bdatos_pacad.$ano)){
				$obj_bd1->bd_consultar("Select * from m34t where (cod_doc='$cod')");
				if ($obj_bd->numregistros > 0){
					$eliminar=false;
				}
				$ano-=1;
			}
		}
		if($eliminar){
			$condicion 	= "cod='$cod'";
			$obj_bd->bd_eliminar("m32t",$condicion);

			$texto='ELIMINACIÓN DE DOCUMENTO. \\n \\n El documento se ha eliminado de forma satisfactoria';
			print "<script>alert('".$texto."')</script>";
		}else{
			$texto='NO SE PUEDE ELIMINAR!!. \\n \\n Se ha detectado que los padres de familia ya han enviado este tipo de documento.';
			print "<script>alert('".$texto."')</script>";
		}
		$pag='secretaria_matriculas_documentos';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
		
	}

	function secretaria_matriculas_documentos_asignar(){
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$cedula=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('secretaria_matriculas_documentos_asignar');
		$pag1=$obj_fun->encrypt('secretaria_matriculas_documentos_asignar_ingresar');
		
		$texto="<div id='encabezado'><h2>Asignar Documentos de Matrícula $ano</h2></div>
		<form name='frmgru_asi' action='' method='post' enctype='multipart/form-data'>
			<div id='formulario'>
			  <ul>
				<li>
					<label for='cbogrupos'>Grupo:</label>";
				$obj_bd = new data ();
				$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");
				if ($obj_bd->numregistros > 0){
					$texto.="<select name='cbogrupos' id='cbogrupos'>
							  <option value='0'>Seleccione un grupo...</option>";
					$i=1;
					while ($i<=$obj_bd->numregistros){
						$registro = $obj_bd->bd_extraer();
						$gru=$registro["gru"];
						$texto.="<option value='$gru'>$gru</option>";
						$i=$i+1;
					}
				}
				else{
					$texto.= "<select disabled='disabled' name='cbogrupos' id='cbogrupos'>";		
					$texto.= "<option value='0'>No hay grupos...</option>";
				}
				$texto.="</select>
				</li>
				<li><br></li>
				</ul>
			</div>
			<div id='formulario' style='text-align:left;'>
				<button type='button' class='bot_for' id='btndescargar' onclick='validar_gru(&quot;$pag1&quot;)'><i class='fa fa-save fa-fw'></i>Ingresar</button>
				
			</div>
		</form>";		
		return $texto;
	}

	function secretaria_matriculas_documentos_asignar_ingresar(){
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];

		if($_REQUEST["cp"]){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$gru=$var_cp[0];
		}else{
			$gru=$_REQUEST['g'];
		}

		$cp=$gru.";";
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('secretaria_matriculas_documentos_asignar_guardar');
		$pag2=$obj_fun->encrypt('secretaria_matriculas_documentos_asignar');

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$mat_cod_doc='';
		$mat_des_doc='';
		$mat_sig_doc='';

		$mat_cod_doc=array();
		$mat_des_doc=array();
		$mat_sig_doc=array();
		
		$obj_bd = new data ();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from m32t where ((env_vir='') or ((env_vir='1') and (asi_est='1'))) and (ins='') order by cod");
		if ($obj_bd->numregistros > 0)
		{		
			$j=1;
			while($j<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();
				$mat_cod_doc[]=$registro['cod'];
				$mat_des_doc[]=$registro['des'];
				$mat_sig_doc[]=$registro['sig'];
				$j++;
			}
		}

		$texto="
		<div id='encabezado'><h2>Asignar Documentos a Matrícula $ano</h2></div>
		<div id='formulario'>
			<ul>
				<li>
					<label for='txtgru2'>Grupo</label>
					<input type='text' id='txtgru2' value='$gru' name='txtgru2' required disabled='disabled'/>
				</li>
			</ul>
		</div>";
		$obj_fun= new functions();
		$tabla="v31t";

		$obj_bd = new data();
		$obj_bd2 = new data ();

		$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est, gen from m10t where (gru='$gru') and (can='') order by ape_est, nom_est");
		if ($obj_bd->numregistros > 0)
		{
			$mat_not="";
			$mat_por="";
			$texto.="
			<table class='styled-table'>
			  <thead>
				<tr>
				  	<th>N°</th>
					<th>Código</th>
					<th>Nombre</th>";
			for($j=0;$j<count($mat_cod_doc);$j++){
				$cp=$mat_cod_doc[$j].";".$gru.";";
				$texto.="<th title='{$mat_des_doc[$j]}'>{$mat_sig_doc[$j]} <input type='checkbox' value='1' id='chk".$mat_cod_doc[$j]."' name='chk".$mat_cod_doc[$j]."' title='Asignar a TODOS' style='width:1%' onChange='grabar_documento_columna(this,&quot;$tabla&quot;,&quot;$cp&quot;)'";
				$obj_bd2->bd_consultar("SELECT * FROM ".$tabla." WHERE (cod_doc='{$mat_cod_doc[$j]}') AND (cod_est='*') LIMIT 1");
				if ($obj_bd2->numregistros > 0){
					$texto.=" checked";
				}
				$texto.="><label for='chk".$mat_cod_doc[$j]."' id='lblchk".$mat_cod_doc[$j]."' title='Asignar a TODOS'><span></span></label></th>";
			}
			$texto.="
				</tr>
			  </thead>
			  <tbody>";
		 	$i=1;
			while($i<=$obj_bd->numregistros)
			{
				$acu=0;
				$cad_not="";
				$cad_por="";
				$cad_id="";
				$registro=$obj_bd->bd_extraer();

				$texto.="
				<tr>
					<td>{$i}</td>
		  			<td>{$registro[0]}</td>
		  			<td>{$registro[1]} {$registro[2]}</td>";

	  				for($j=0;$j<count($mat_cod_doc);$j++){
	  					$obl=0;
						$obj_bd2->bd_consultar("SELECT * FROM ".$tabla." WHERE (cod_doc='{$mat_cod_doc[$j]}') AND (cod_est='{$registro[0]}') LIMIT 1");
						if ($obj_bd2->numregistros > 0){
							$registro2=$obj_bd2->bd_extraer();
							$obl=$registro2["obl"];
						}
						$cp=$registro[0].";".$mat_cod_doc[$j].";".$gru.";";
						$texto.="<td><input style='width:5%;' type='checkbox' name='chk".$mat_cod_doc[$j]."_".$registro[0]."' id='chk".$mat_cod_doc[$j]."_".$registro[0]."' value='1' onChange='grabar_documento(&quot;$pag&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;)'";if($obl=="1"){$texto.=" checked";}$texto.="><label for='chk".$mat_cod_doc[$j]."_".$registro[0]."' title='".$mat_des_doc[$j]."' id='lblchk".$mat_cod_doc[$j]."_".$registro[0]."'><span></span></label></td>";
					}
				
		$texto.="</tr>";
				$i++;	
			}
			
		$texto.="</tbody>
			</table>
			
			";
		}
		$texto.="</div>";

		
		return $texto;
	}

	function secretaria_matriculas_documentos_asignar_guardar(){
		@session_start();
		$ced_mae =$_SESSION['ced_pro'];

		date_default_timezone_set("America/Bogota");
		$hor_cre=date('H:i', time());
		$fec_cre=date('Y-m-d', time());
		$obj_fun= new functions();

		$var_cp=explode(";",$_POST['campo']);

		/*$texto='DOCUMENTO. \\n \\n codigo documento '.$var_cp[1].' Estudiante '.$var_cp[1];
		print "<script>alert('".$texto."')</script>";*/

		$obj_bd = new data ();
		$obj_bd->bd_base_gen();

		$obj_bd1 = new data ();
		$obj_bd1->bd_consultar("SELECT id FROM {$_POST["tabla"]} WHERE (cod_est='{$var_cp[0]}') and (cod_doc='{$var_cp[1]}')");
		if ($obj_bd1->numregistros > 0){
			$registro1=$obj_bd1->bd_extraer();			
			
			if($_POST["valor"]!='1'){
				$condicion="id='".$registro1['id']."'";
				$obj_bd1->bd_eliminar_cond($_POST["tabla"],$condicion);
			}
		}
		if($_POST["valor"]=='1'){
			$env_vir="";
			$obj_bd->bd_consultar("SELECT * FROM m32t WHERE (cod='{$var_cp[1]}')");
			if ($obj_bd->numregistros > 0){
				$registro=$obj_bd->bd_extraer();
				$env_vir=$registro['env_vir'];
			}
			$campos="cod_doc, gru, cod_est, obl, obl_ant, rec, ced_mae, fec_rec, hor_rec, env_vir";
			$valores="'".$var_cp[1]."','".$var_cp[2]."','".$var_cp[0]."','".$_POST["valor"]."','".$_POST["valor"]."','0','','0000-00-00','00:00','$env_vir'";						
			$obj_bd1->bd_insertar($_POST["tabla"],$campos,$valores);
		}
		
	}

	function secretaria_matriculas_documentos_enviados_descargar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$gruenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$gru=$obj_fun->decrypt($gruenc);
		
		$pag=$obj_fun->encrypt("secretaria_matriculas_documentos_enviados");
		$pag4="descargar_archivos.php";$pag4_fol="class/secretaria/";$pag4_var="cbodocumento;txtgru;";$pag4_nom="Documentos;";
		$texto="
			<div id='encabezado'><h2>Descargar Documentos $ano</h2></div>
			<div id='formulario' style='width: 75%; display:inline-block;'>
				<form action='page.php?p=$pag' method='post' name='frm_citar' id='frm_citar'>
					<input type='hidden' id='txtgru' name='txtgru' value='$gru'>
					<ul>
						<li>
							<label for='txtgru'>Grupo:</label>
							<input type='text' id='txtgru' name='txtgru' title='Grupo' value='{$gru}' readonly/>
						</li>
						<li>
							<label for='cbodocumento'>Documento:</label>
							<select name='cbodocumento' id='cbodocumento' title='Seleccione un documento' required>
								  <option value='0'>...</option>";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base_gen();
						if(($_SESSION['cargo']=="Secretaría Académica")){
							$obj_bd2->bd_consultar("SELECT cod, des FROM m32t where env_vir='1' order by des");
						}else{
							if(($_SESSION['categoria']=="empleados")&&($_SESSION['tip']=="5")){
								$obj_bd2->bd_consultar("SELECT cod, des FROM m32t where (env_vir='1') and (con_enf='1') order by des");
							}else{
								if($_SESSION['cargo']=="Coordinador de Sección"){
									$obj_bd2->bd_consultar("SELECT cod, des FROM m32t where (env_vir='1') and (con_coo='1') order by des");
								}
							}
						}				
						if ($obj_bd2->numregistros > 0){		
							$i=1;
							while ($i<=$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();
								$cod=$registro2["cod"];		  
								$des=$registro2["des"];
								$texto.="<option value='$cod'>$des</option>";
								$i=$i+1;
							}
						}
						$texto.="</select>
						</li>						
						<li><br></li>
						<li>
							<button type='button' class='bot_for' id='btnenviar' name='btnenviar' onclick='abrir_enlace(&quot;$pag&quot;)'><i class='fas fa-sign-out-alt'></i>  Salir</button>
							<button type='button' class='bot_for' id='btndescargar' name='btndescargar' onclick='descargar(&quot;$pag4&quot;,&quot;$pag4_fol&quot;,&quot;$pag4_var&quot;,&quot;$pag4_nom&quot;)'><i class='fa fa-download fa-fw'></i> Descargar</button>
						</li> 
					</ul>
				</form>
			</div>		
		";
		return $texto;	
	}

	function secretaria_matriculas_impresiones(){
		$obj_fun = new functions();
		$pag=$obj_fun->encrypt('secretaria_matriculas_impresiones_codigo');
		$texto="<div id='encabezado'><h2>MATRÍCULAS</h2></div>
				<div id='matricula'>
					<form action='page.php?p=$pag' method='post' name='frm'>
						<ul>
							<li><br></li>
							<li>
								<label for='txtcod'>Código:</label>
							    <input type='text' id='txtcod' name='txtcod' onKeyDown='return solo_digitos(event)' title='Solo números' required autofocus autocomplete='off'/>
							</li>
	   						<li><br></li>
	   						<li>
								<button type='submit' id='btnenviar' class='bot_for' title=''>Aceptar</button>
							</li>
			    		</ul>
			    	</form>
		    	</div>";
		return $texto;
	}

	function secretaria_matriculas_impresiones_codigo(){
		$obj_fun = new functions();
		@session_start();
		$ano_mat =$_SESSION['ano_mat'];

		if($_REQUEST['cp']){
			$var_cp=explode(";",$_REQUEST['cp']);
			$codenc=$var_cp[0];
			$cod_est=$obj_fun->decrypt($var_cp[0]);
		}else{
			$cod_est=$_POST['txtcod'];
			$codenc=$obj_fun->encrypt($cod_est);
			$cp=$codenc.";";
		}
		
		$obj_bd = new data();
		$obj_bd->bd_base($this->bdatos_pacad.$ano_mat);
		$obj_bd->bd_consultar("Select * from m10t where (cod_est='".$cod_est."')");
		if ($obj_bd->numregistros != 0){
			$registro = $obj_bd->bd_extraer();
			$ape_est=$registro['ape_est'];
			$nom_est=$registro['nom_est'];
		}

		$pag1=$obj_fun->encrypt('secretaria_matriculas_impresiones_codigo_contrato');
		$pag2=$obj_fun->encrypt('secretaria_matriculas_impresiones_codigo_pagare');
		$pag3=$obj_fun->encrypt('secretaria_matriculas_impresiones_codigo_hoja');
		$pag4=$obj_fun->encrypt('secretaria_matriculas_impresiones_codigo_historia');
		$pag5=$obj_fun->encrypt('secretaria_matriculas_impresiones_codigo_datos');
		$pag6=$obj_fun->encrypt('secretaria_matriculas_impresiones_codigo_recibo');
		$pag7=$obj_fun->encrypt('secretaria_matriculas_impresiones_codigo_compromisos');
		$pag8=$obj_fun->encrypt('secretaria_matriculas_impresiones_codigo_imagenes');
		$pag9=$obj_fun->encrypt('secretaria_matriculas_impresiones_codigo_datacredito');
		$texto="<div id='encabezado'><h2>$nom_est $ape_est</h2></div>
				<div id='formulario'>
					<ul>
						<li>
							<button type='button' class='bot_for' style='font-size:40px;' id='btn' onclick='abrir_enlace(&quot;$pag1&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Contrato</button>
						</li>
   						<li><br></li>
   						<li>
							<button type='button' class='bot_for' style='font-size:40px;' id='btn' onclick='abrir_enlace(&quot;$pag2&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Pagaré</button>
						</li>
   						<li><br></li>
   						<li>
							<button type='button' class='bot_for' style='font-size:40px;' id='btn' onclick='abrir_enlace(&quot;$pag3&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Hoja de Matrícula</button>
						</li>
   						<li><br></li>
   						<li>
							<button type='button' class='bot_for' style='font-size:40px;' id='btn' onclick='abrir_enlace(&quot;$pag4&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Historia Clínica</button>
						</li>
   						<li><br></li>
   						<li>
							<button type='button' class='bot_for' style='font-size:40px;' id='btn' onclick='abrir_enlace(&quot;$pag5&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Protección de Datos</button>
						</li>
   						<li><br></li>
   						<li>
							<button type='button' class='bot_for' style='font-size:40px;' id='btn' onclick='abrir_enlace(&quot;$pag8&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Derechos de imagen</button>
						</li>
   						<li><br></li>
   						<li>
							<button type='button' class='bot_for' style='font-size:40px;' id='btn' onclick='abrir_enlace(&quot;$pag9&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Centrales de Riesgo</button>
						</li>
   						<li><br></li>
   						<li>
							<button type='button' class='bot_for' style='font-size:40px;' id='btn' onclick='abrir_enlace(&quot;$pag6&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Recibo de Pago</button>
						</li>
   						<li><br></li>
		    		</ul>
		    	</div>";
		
		return $texto;
	}

	function secretaria_matriculas_impresiones_codigo_contrato(){
		$obj_fun= new functions();
		$id=$_REQUEST['id'];
		$pag='secretaria_matriculas_impresiones';
		$texto="<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
		print "<script>
				  if(navigator.appName.indexOf('Microsoft Internet Explorer') !=-1)
				  {
					  window.location='pdf_".$_SESSION['ie']."/inf_con_mat.php?cp={$_REQUEST['cp']}&p=contrato';
				  }
				  else
				  {
					  if(!window.open('pdf_".$_SESSION['ie']."/inf_con_mat.php?cp={$_REQUEST['cp']}&p=contrato','','width='+screen.width+', height='+screen.width+',toolbar=no'))
					  {
					  		alert('Las ventanas emergentes o POPUPS en este navegador están bloqueadas, por favor active las ventanas emergentes y reimprima el recibo.')
					  };
				   }
				</script>";		
		return $texto;
	}

	function secretaria_matriculas_impresiones_codigo_pagare()
	{
		$obj_fun= new functions();
		$id=$_REQUEST['id'];
		$pag='secretaria_matriculas_impresiones';
		$texto="<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
		print "<script>
				  if(navigator.appName.indexOf('Microsoft Internet Explorer') !=-1)
				  {
					  window.location='pdf_".$_SESSION['ie']."/inf_con_mat.php?cp={$_REQUEST['cp']}&p=pagare';
				  }
				  else
				  {
					  if(!window.open('pdf_".$_SESSION['ie']."/inf_con_mat.php?cp={$_REQUEST['cp']}&p=pagare','','width='+screen.width+', height='+screen.width+',toolbar=no'))
					  {
					  		alert('Las ventanas emergentes o POPUPS en este navegador están bloqueadas, por favor active las ventanas emergentes y reimprima el recibo.')
					  };
				   }
				</script>";		
		return $texto;
	}

	function secretaria_matriculas_impresiones_codigo_hoja()
	{
		$obj_fun= new functions();
		$id=$_REQUEST['id'];
		$pag='secretaria_matriculas_impresiones';
		$texto="<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
		print "<script>
				  if(navigator.appName.indexOf('Microsoft Internet Explorer') !=-1)
				  {
					  window.location='pdf_".$_SESSION['ie']."/inf_con_mat.php?cp={$_REQUEST['cp']}&p=hoja';
				  }
				  else
				  {
					  if(!window.open('pdf_".$_SESSION['ie']."/inf_con_mat.php?cp={$_REQUEST['cp']}&p=hoja','','width='+screen.width+', height='+screen.width+',toolbar=no'))
					  {
					  		alert('Las ventanas emergentes o POPUPS en este navegador están bloqueadas, por favor active las ventanas emergentes y reimprima el recibo.')
					  };
				   }
				</script>";		
		return $texto;
	}

	function secretaria_matriculas_impresiones_codigo_historia()
	{
		$obj_fun= new functions();
		$id=$_REQUEST['id'];
		$pag='secretaria_matriculas_impresiones';
		$texto="<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
		print "<script>
				  if(navigator.appName.indexOf('Microsoft Internet Explorer') !=-1)
				  {
					  window.location='pdf_".$_SESSION['ie']."/inf_con_mat.php?cp={$_REQUEST['cp']}&p=historia';
				  }
				  else
				  {
					  if(!window.open('pdf_".$_SESSION['ie']."/inf_con_mat.php?cp={$_REQUEST['cp']}&p=historia','','width='+screen.width+', height='+screen.width+',toolbar=no'))
					  {
					  		alert('Las ventanas emergentes o POPUPS en este navegador están bloqueadas, por favor active las ventanas emergentes y reimprima el recibo.')
					  };
				   }
				</script>";		
		return $texto;
	}

	function secretaria_matriculas_impresiones_codigo_datos()
	{
		$obj_fun= new functions();
		$id=$_REQUEST['id'];
		$pag='secretaria_matriculas_impresiones';
		$texto="<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
		print "<script>
				  if(navigator.appName.indexOf('Microsoft Internet Explorer') !=-1)
				  {
					  window.location='pdf_".$_SESSION['ie']."/inf_con_mat.php?cp={$_REQUEST['cp']}&p=proteccion';
				  }
				  else
				  {
					  if(!window.open('pdf_".$_SESSION['ie']."/inf_con_mat.php?cp={$_REQUEST['cp']}&p=proteccion','','width='+screen.width+', height='+screen.width+',toolbar=no'))
					  {
					  		alert('Las ventanas emergentes o POPUPS en este navegador están bloqueadas, por favor active las ventanas emergentes y reimprima el recibo.')
					  };
				   }
				</script>";		
		return $texto;
	}

	function secretaria_matriculas_impresiones_codigo_recibo()
	{
		$obj_fun= new functions();
		$id=$_REQUEST['id'];
		$pag='secretaria_matriculas_impresiones';
		$texto="<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
		print "<script>
				  if(navigator.appName.indexOf('Microsoft Internet Explorer') !=-1)
				  {
					  window.location='pdf_".$_SESSION['ie']."/inf_con_mat.php?cp={$_REQUEST['cp']}&p=factura';
				  }
				  else
				  {
					  if(!window.open('pdf_".$_SESSION['ie']."/inf_con_mat.php?cp={$_REQUEST['cp']}&p=factura','','width='+screen.width+', height='+screen.width+',toolbar=no'))
					  {
					  		alert('Las ventanas emergentes o POPUPS en este navegador están bloqueadas, por favor active las ventanas emergentes y reimprima el recibo.')
					  };
				   }
				</script>";		
		return $texto;
	}

	function secretaria_matriculas_impresiones_codigo_imagenes(){
		$obj_fun= new functions();
		$id=$_REQUEST['id'];
		$pag='secretaria_matriculas_impresiones';
		$texto="<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
		print "<script>
				  if(navigator.appName.indexOf('Microsoft Internet Explorer') !=-1)
				  {
					  window.location='pdf_".$_SESSION['ie']."/inf_con_mat.php?cp={$_REQUEST['cp']}&p=imagenes';
				  }
				  else
				  {
					  if(!window.open('pdf_".$_SESSION['ie']."/inf_con_mat.php?cp={$_REQUEST['cp']}&p=imagenes','','width='+screen.width+', height='+screen.width+',toolbar=no'))
					  {
					  		alert('Las ventanas emergentes o POPUPS en este navegador están bloqueadas, por favor active las ventanas emergentes y reimprima el recibo.')
					  };
				   }
				</script>";		
		return $texto;
	}

	function secretaria_matriculas_impresiones_codigo_datacredito(){
		$obj_fun= new functions();
		$id=$_REQUEST['id'];
		$pag='secretaria_matriculas_impresiones';
		$texto="<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
		print "<script>
				  if(navigator.appName.indexOf('Microsoft Internet Explorer') !=-1)
				  {
					  window.location='pdf_".$_SESSION['ie']."/inf_con_mat.php?cp={$_REQUEST['cp']}&p=datacredito';
				  }
				  else
				  {
					  if(!window.open('pdf_".$_SESSION['ie']."/inf_con_mat.php?cp={$_REQUEST['cp']}&p=datacredito','','width='+screen.width+', height='+screen.width+',toolbar=no'))
					  {
					  		alert('Las ventanas emergentes o POPUPS en este navegador están bloqueadas, por favor active las ventanas emergentes y reimprima el recibo.')
					  };
				   }
				</script>";		
		return $texto;
	}

	function secretaria_matriculas_documentos_enviados()
	{
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_lec'];
		$pag3="pdf/inf_mat.php";
		$letra=$_REQUEST['l'];
		$obj_fun= new functions();
		$texto.="<div id='encabezado_lista'><h2 style='display:inline-block;'>Estudiantes que enviaron documentos para el año $ano_mat</h2><div id='superior_lista_boton2' style='display:inline-block;'><button type='button' class='bot_for' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Imprimir</button></div></div>";

		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd1 = new data();
		
		$sec="";
		$obj_bd->bd_consultar("Select * from v64t where (ced_pro='$usu')");
		if ($obj_bd->numregistros > 0){
			$registro = $obj_bd->bd_extraer();
			$sec = $registro['sec'];
			$niv = $registro['niv'];
			$gru = $registro['gru'];

			if($gru!='-99'){
				$condicion = "where (gru='".$gru."')";
			}else{
				if($niv!='-99'){
					$condicion = "where (niv='".$niv."')";
				}else{
					switch ($sec) {
						case '0':
							$condicion = "where (niv<=0)";
							break;
						case '1':
							$condicion = "where (niv<=5)";
							break;
						case '2':
							$condicion = "where (niv>=1) and (niv<=5)";
							break;
						case '3':
							$condicion = "where (niv>=6)";
							break;
						case '4':
							$condicion = "where (niv>=1)";
							break;
						case '5':
							$condicion = "";
							break;
						case '6':
							$condicion = "where (niv<=2)";
							break;
						case '7':
							$condicion = "where (niv>=3) and (niv<=5)";
							break;
						case '8':
							$condicion = "where (niv>=6) and (niv<=8)";
							break;
						case '9':
							$condicion = "where (niv>=9) and (niv<=11)";
							break;	
					}
				}
			}
		}
		
		$obj_bd->bd_consultar("Select gru, niv from m03t ".$condicion." order by CAST(niv AS SIGNED), gru");
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:3%'><h4>N°</h4></div>
						 <div id='col2' style='width:7%'><h4>Grupo</h4></div>
						 <div id='col3' style='width:10%'><h4>Para Admisión</h4></div>
						 <div id='col4' style='width:10%'><h4>Para Matrícula</h4></div>
						 <div id='col5' style='width:10%'><h4>Matrículados</h4></div>
						 <div id='col6' style='width:3%'><img src='img/modificar.png' width='20' height='20' title='Señale un registro para Ver Grupo'></div>";
			$texto.="    <div id='col7' style='width:3%'><img src='img/descargar.png' width='20' height='20' title='Señale un registro para Descargar Archivos'></div>";
			
			$texto.="</li>";
			
			$pag1=$obj_fun->encrypt('secretaria_matriculas_documentos_enviados_grupo');
			$pag2=$obj_fun->encrypt('secretaria_matriculas_documentos_enviados_descargar');

			$men='';
			
			date_default_timezone_set("America/Bogota");
			$hor=date('H:i', time());
			$fec=date('Y-m-d', time());
			//$hor_mod_not=date("h:i",strtotime('+30 minute',strtotime($hor)));

			$i=1;
			$tot=0;
			$tot_ret=0;
			$tot_mat=0;
			$fondo=false;
			$fila=0;
	        $tot_ti=2;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$gru=$registro["gru"];
				$gruenc=$obj_fun->encrypt($gru);

				$env_doc=0;
				$env_doc_adm=0;
				$mat=0;
				
				$obj_bd1->bd_consultar("Select gru, count(cod_est), niv from m10t where (env_doc='1') group by gru, niv HAVING (gru='$gru')");
				if ($obj_bd1->numregistros > 0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$env_doc=$registro1[1];
				}

				$obj_bd1->bd_consultar("Select gru, count(cod_est), niv from m10t where (env_doc_adm='1') group by gru, niv HAVING (gru='$gru')");
				if ($obj_bd1->numregistros > 0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$env_doc_adm=$registro1[1];
				}

				$obj_bd1->bd_consultar("Select gru, count(cod_est), niv from m10t where (mat='1') group by gru, niv HAVING (gru='$gru')");
				if ($obj_bd1->numregistros > 0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$mat=$registro1[1];
				}

				if(($env_doc + $env_doc_adm)!=0){
					$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
								 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
								 <div id='col1' style='width:3%'>".($fila+1)."</div>
								 <div id='col2' style='width:7%'>{$gru}</div>
								 <div id='col3' style='width:10%'>{$env_doc_adm}</div>
								 <div id='col4' style='width:10%'>{$env_doc}</div>
								 <div id='col5' style='width:10%'>{$mat}</div>
								 <div id='col6' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag1&quot;,&quot;$gruenc&quot;)'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/modificar.png' width='20' height='20' title='Ver Grupo'></a></div>";
					$texto.="	 <div id='col7' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag2&quot;,&quot;$gruenc&quot;)'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/descargar.png' width='20' height='20' title='Descargar Archivos'></a></div>";
					$texto.="	</div>
							 </li>";
					$tot+=$env_doc_adm;
					$tot_ret+=$env_doc;
					$tot_mat+=$mat;
					$fila++;
					$fondo=!$fondo;
				}
				$i+=1;
				
			}
			$texto.="<li>
						 <div id='col1' style='width:3%'></div>
						 <div id='col2' style='width:7%'><h4>TOTAL</h4></div>
						 <div id='col3' style='width:10%'><h4>$tot</h4></div>
						 <div id='col4' style='width:10%'><h4>$tot_ret</h4></div>
						 <div id='col5' style='width:10%'><h4>$tot_mat</h4></div>
						 <div id='col6' style='width:3%'></div>
						 <div id='col6' style='width:3%'></div>
						 ";
			$texto.="</li>";
		}
		$texto.="</ul>
				</div>		
		";
		return $texto;	
	}

	function secretaria_matriculas_documentos_enviados_grupo()
	{
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_lec'];
		
		$gruenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$gru=$obj_fun->decrypt($gruenc);

		$obj_fun= new functions();
		$texto="<div id='encabezado_lista'><h2>Estudiantes que enviaron documentos para el año $ano_mat Grupo $gru</h2></div>";

		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd2 = new data();
		$obj_bd3 = new data();

		$obj_bd->bd_base($this->bdatos_pacad.$ano_mat);
		$obj_bd1->bd_base($this->bdatos_pacad.$ano_mat);
		$obj_bd2->bd_base($this->bdatos_pacad.$ano_mat);
		$obj_bd3->bd_base_gen();

		$obj_bd->bd_consultar("Select * from m10t where (gru='$gru') order by gru, ape_est, nom_est");
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:3%'><h4>N°</h4></div>
						 <div id='col2' style='width:8%'><h4>Matriculado</h4></div>
						 <div id='col3' style='width:8%'><h4>Código</h4></div>
						 <div id='col4' style='width:18%'><h4>Apellidos</h4></div>
						 <div id='col5' style='width:15%'><h4>Nombre</h4></div>
						 <div id='col6' style='width:7%'><h4>Admisión</h4></div>
						 <div id='col7' style='width:7%'><h4>Matrícula</h4></div>
						 <div id='col8' style='width:10%'><h4>Revisión Documentos</h4></div>
						 <div id='col8' style='width:10%'><h4>Avance en Plataforma</h4></div>
						 <div id='col9' style='width:3%'><img src='img/autoriza.png' width='20' height='20' title='Señale un registro para ver los documentos de Admisión'></div>
						 <div id='col10' style='width:3%'><img src='img/prog.png' width='20' height='20' title='Señale un registro para ver los documentos de Matrícula'></div>";
			$texto.="</li>";

			$pag1=$obj_fun->encrypt('secretaria_matriculas_documentos_enviados_grupo_admision');
			$pag2=$obj_fun->encrypt('secretaria_matriculas_documentos_enviados_grupo_matricula');
			
			$men='';
			
			date_default_timezone_set("America/Bogota");
			$hor=date('H:i', time());
			$fec=date('Y-m-d', time());
			//$hor_mod_not=date("h:i",strtotime('+30 minute',strtotime($hor)));

			$i=1;
			$l=1;
			$fondo=false;
			$fila=0;
	        $tot_ti=2;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$cod_est=$registro["cod_est"];
				$codenc=$obj_fun->encrypt($cod_est);
				$gru=$registro["gru"];
				$ape1=$registro["ape_est"];
				$nom1=$registro["nom_est"];

				$env_doc_adm="";
				if($registro["env_doc_adm"]=="1"){
					$env_doc_adm="X";
				}
				$env_doc="";
				if($registro["env_doc"]=="1"){
					$env_doc="X";
				}
				$estado_plataforma = "Sin iniciar";
				$clase_autorizado="id='icono_listado".$fila."_4' style='visibility : hidden;' class='ocultar' title='Pendiente por revisar'";
				$estado="Sin enviar";
				$obj_bd1->bd_consultar("Select * from m34t where (cod_est='$cod_est')");
				if ($obj_bd1->numregistros > 0){
					$estado="Aprobados";
					$k=1;
					while ($k<=$obj_bd1->numregistros)
					{
						$registro1 = $obj_bd1->bd_extraer();
						$fec_env=$registro1["fec"];
						$hor_env=$registro1["hor"];
						$rec=$registro1["rec"];
						$fec_rec=$registro1["fec_rec"];
						$hor_rec=$registro1["hor_rec"];

						if($env_doc_adm==""){
							$fec_com = date("Y-m-d",strtotime($ano_mat."-01-01"));
							$obj_bd3->bd_consultar ("select * from m33t where (cod_est='$cod_est') and (fec>='".$fec_com."') ORDER BY fec DESC LIMIT 1");
							if ($obj_bd3->numregistros > 0)
							{
								$registro3 = $obj_bd3->bd_extraer();		  
								$fec_env_adm=$registro3['fec'];

								$condicion ="cod_est='{$cod_est}'";
								$valores   ="env_doc_adm='1', fec_env_adm='$fec_env_adm'"; 
								$obj_bd2->bd_modificar_cond('m10t',$valores,$condicion,"No");
							}
						}

						if($env_doc==""){
							$condicion ="cod_est='{$cod_est}'";
							$valores   ="env_doc='1', fec_env='$fec_env'"; 
							$obj_bd2->bd_modificar_cond('m10t',$valores,$condicion);
							$env_doc="X";
						}

						if($rec!="1"){
							$estado="Rechazados";
							if($fec_rec<$fec_env){
								$estado="Pendientes";
								$clase_autorizado="style='opacity:1; filter:alpha(opacity=100);' class='parpadea' name='parpadeante' title='Pendiente por revisar'";
								break;
							}else{
								if($fec_rec==$fec_env){
									if($hor_rec<$hor_env){
										$estado="Pendientes";
										$clase_autorizado="style='opacity:1; filter:alpha(opacity=100);' class='parpadea' name='parpadeante' title='Pendiente por revisar'";
										break;
									}
								}
							}
							
						}						
						$k++;
					}
				}
				$obj_bd2->bd_consultar("Select * from m59t where (cod_est='$cod_est')");
				if ($obj_bd2->numregistros > 0){
					$registro2 = $obj_bd2->bd_extraer();

					if($registro2['fir_con']=='1'){
						$estado_plataforma = "Firmó documentos";
					}else{
						if($registro2['tom_fot']=='1'){
							$estado_plataforma = "Se tomó la foto";
						}else{
							if($registro2['ver_cod']=='1'){
								$estado_plataforma = "Verificó el código";
							}else{
								if($registro2['pas_rea']=='3'){
									$estado_plataforma = "Subió Documentos";
								}else{
									if($registro2['pas_rea']=='2'){
										$estado_plataforma = "Realizó Autorizaciones";
									}else{
										if($registro2['pas_rea']=='1'){
											$estado_plataforma = "Actualizó Datos";
										}else{
											$estado_plataforma = "Sin iniciar";
										}
									}
								}
							}
						}
					}
				}else{
					$estado_plataforma = "Sin iniciar";
				}
				if(($env_doc_adm=='')&&($env_doc=='')){
					$estado = "Sin enviar";
				}

				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' title=''>
							<div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:3%'>{$l}</div>
							 <div id='col2' style='width:8%'>";if($registro['mat']=='1'){$texto.="<img src='img/chulito.png' height='10px'>";}else{$texto.="<img src='img/mal.png' height='10px'>";}$texto.="</div>
							 <div id='col3' style='width:8%'>{$cod_est}</div>
							 <div id='col4' style='width:18%'>{$ape1}</div>
							 <div id='col5' style='width:15%'>{$nom1}</div>
							 <div id='col6' style='width:7%'>{$env_doc_adm}</div>
							 <div id='col7' style='width:7%'>{$env_doc}</div>
							 <div id='col8' style='width:10%'>".$estado." <img ".$clase_autorizado." src='img/requerimientos.png' width='20' height='20'></div>
							 <div id='col9' style='width:10%'>".$estado_plataforma."</div>
							 <div id='col10' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;&quot;,&quot;$pag1&quot;,&quot;$codenc&quot;)'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/autoriza.png' width='20' height='20' title='Ver documentos de admisión'></a></div>
							 <div id='col11' style='width:3%'>";if($registro["env_doc"]=="1"){$texto.="<a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag2&quot;,&quot;$codenc&quot;)'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/prog.png' width='20' height='20' title='Ver documentos de matrícula'></a>";}$texto.="</div>";
				
				$texto.="	</div>
						 </li>";
				$l++;
				$fila++;
				$fondo=!$fondo;
				
				$i+=1;
				
			}

		}
		$texto.="</ul>
				</div>		
		";
		return $texto;
	}

	function secretaria_matriculas_documentos_enviados_grupo_admision()
	{
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_lec'];

		$codenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$cod_est=$obj_fun->decrypt($codenc);

		$obj_bd = new data();
		if($nue==1){
			$obj_bd->bd_base($this->bdatos_pacad.$ano_mat);
		}
		$pag=$obj_fun->encrypt('secretaria_matriculas_documentos_enviados_grupo_admision_guardar');
		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();

		$obj_bd2 = new data();
		$obj_bd2->bd_base_gen();

		$obj_bd->bd_consultar("Select * from m10t where (cod_est='$cod_est')");
		if ($obj_bd->numregistros > 0){
			$j=0;
			
			$registro = $obj_bd->bd_extraer();
			$gru=$registro["gru"];
			$ape1=$registro["ape_est"];
			$nom1=$registro["nom_est"];
			$niv=$registro['niv'];
			$gra_ant=$registro['gra_ant'];
			switch ($gra_ant) {
				case 'Caminadores':
					$niv_ant = "C";
					break;
				case 'Párvulos':
					$niv_ant = "P";
					break;
				case 'Pre-Jardín':
					$niv_ant = "PJ";
					break;
				case 'Jardín':
					$niv_ant = "J";
					break;
				case 'Transición':
					$niv_ant = "T";
					break;	
				default:
					$niv_ant = $gra_ant;
					break;
			}

			$obj_bd1->bd_consultar("Select * from m27t where (niv='$niv')");
			if ($obj_bd1->numregistros > 0){
				$r_niv = $obj_bd1->bd_extraer();
				$val_niv = $r_niv['val'];
			}

			if(($_SESSION['cargo']=='Secretaría Académica')||($_SESSION['org_adm']=='1')||($_SESSION['coo']=='1')){
				$obj_bd1->bd_consultar("SELECT * FROM m32t where (env_vir='1') and (ins='1') and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) and (est='1') order by cod, des");
			}elseif(($_SESSION['con_des_hum_adm']=='1')){
				if($_SESSION['cargo']!='Coordinador de Sección'){
					$obj_bd1->bd_consultar("SELECT * FROM m32t where (env_vir='1') and (ins='1') and (con_des_hum='1') and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) and (est='1') and (est='1') order by cod, des");
				}else{
					$obj_bd1->bd_consultar("SELECT * FROM m32t where (env_vir='1') and (ins='1') and ((con_des_hum='1') or (con_coo='1')) and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) and (est='1') order by cod, des");
				}
			}elseif(($_SESSION['con_eco_adm']=='1')){
				if($_SESSION['cargo']!='Coordinador de Sección'){
					$obj_bd1->bd_consultar("SELECT * FROM m32t where (env_vir='1') and (ins='1') and (con_car='1') and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) and (est='1') order by cod, des");
				}else{
					$obj_bd1->bd_consultar("SELECT * FROM m32t where (env_vir='1') and (ins='1') and ((con_car='1') or (con_coo='1')) and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) and (est='1') order by cod, des");
				}
			}
			if ($obj_bd1->numregistros > 0){	
				$con_des_hum="";
				$usu_con_des_hum="";
				$fec_con_des_hum="";
				$hor_con_des_hum="";
				$con_car="";
				$usu_con_car="";
				$fec_con_car="";
				$hor_con_car="";

				$obj_bd2->bd_consultar("SELECT * FROM m46t where (cod_est='$cod_est')");
				if ($obj_bd2->numregistros > 0){
					$registro2 = $obj_bd2->bd_extraer();
					$con_des_hum=$registro2["con_des_hum"];
					$usu_con_des_hum=$registro2["usu_con_des_hum"];
					$fec_con_des_hum=$registro2["fec_con_des_hum"];
					$hor_con_des_hum=$registro2["hor_con_des_hum"];
					$con_car=$registro2["con_car"];
					$usu_con_car=$registro2["usu_con_car"];
					$fec_con_car=$registro2["fec_con_car"];
					$hor_con_car=$registro2["hor_con_car"];
				}
				$texto.="
				<form action='page.php?p=$pag' method='post' name='frmdoc_mat'>
					<div id='encabezado'><h2>DOCUMENTOS VIRTUALES PARA ADMISIÓN</h2></div>
					<div id='formulario'>
						<input type='hidden' id='txtcod' name='txtcod' value='$cod_est'>
						<ul>
							<li>
								<label>Código:</label>
								<input type='text' readonly value='$cod_est'>
							</li>
							<li>
								<label>Nombre:</label>
								<input type='text' readonly value='".$ape1." ".$nom1."'>
							</li>
							<li>
								<label>Grupo:</label>
								<input type='text' readonly value='$gru'>
							</li>
						</ul>
					</div>";
				if(($_SESSION['con_des_hum_adm']=='1')||($_SESSION['org_adm']=='1')){
					$texto.="
					<div id='encabezado'><h2>CONCEPTO DE ADMISIÓN</h2></div>
					<div id='formulario'>
						<ul>
							<li>
								<textarea style='width:100%;' id='txtcon_des_hum' name='txtcon_des_hum' placeholder='Concepto emitido por el profesional encargado' title='$usu_con_des_hum $fec_con_des_hum $hor_con_des_hum'>$con_des_hum</textarea>
							</li>
						</ul>
					</div>";
				}
				if(($_SESSION['con_eco_adm']=='1')||($_SESSION['org_adm']=='1')){
					$texto.="
					<div id='encabezado'><h2>CONCEPTO DE ADMISIÓN</h2></div>
					<div id='formulario'>
						<ul>
							<li>
								<textarea style='width:100%;' id='txtcon_car' name='txtcon_car' placeholder='Concepto emitido por el profesional encargado' title='$usu_con_car $fec_con_car $hor_con_car'>$con_car</textarea>
							</li>
						</ul>
					</div>";
				}
				$texto.="
					<div id='encabezado'><h2> </h2></div>
					<div id='formulario' style='width:75%; display:inline-block;'>
						<ul>
							<li><br></li>
						";
				while ($j<$obj_bd1->numregistros){
					$registro1 = $obj_bd1->bd_extraer();
					$cod=$registro1["cod"];
					$des=$registro1["des"];
					$sig=$registro1["sig"];
					$obl=$registro1["obl"];
					$ins=$registro1["ins"];
					$rep=$registro1["rep"];
					$env_vir=$registro1["env_vir"];
					$nom_vir=$registro1["nom_vir"];
					$req_adj=$registro1["req_adj"];
					$con_enf=$registro1["con_enf"];

					if(($rep=='1')&&($niv!=$niv_ant)){
						goto continua;
					}
					$mot_no_rec="";
					$rec="";
					$obj_bd2->bd_consultar("SELECT * FROM m33t where (cod_est='$cod_est') and (cod_doc='$cod')");
					if ($obj_bd2->numregistros > 0){
						$registro2 = $obj_bd2->bd_extraer();
						$rec=$registro2["rec"];
						$mot_no_rec=$registro2["mot_no_rec"];
					}

					$texto.="<li>";
						
					$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/inscripcion/";
				    $ficheros1  = scandir($carpeta);
				    $enlace_archivo="";
					foreach ($ficheros1 as $archivo){
						if(!is_dir($archivo)){
							$path = pathinfo($archivo);
							if($path['filename'] ==$nom_vir){
								$enlace_archivo="
										<div style='width: 5%; display: inline-block;'>
											<button type='button' id='btncambiar_".$j."' name='btncambiar_".$j."' class='bot_for' title='Haga click para CAMBIAR el documento ".$archivo."' onclick='cambiar_documento_matricula(&quot;".$cod_est."&quot;,&quot;".$nom_vir."&quot;,&quot;".$cod."&quot;,&quot;".$archivo."&quot;,&quot;1&quot;);'><i class='fas fa-file-import'></i></button>
										</div> ";
								$enlace_archivo.="<div style='width: 20%; display: inline-block;'><a href='".$carpeta.$archivo."?".filemtime($carpeta.$archivo)."' target='_blank' style='font-size:1.5em;'><i class='fa fa-print fa-fw'></i> ".$path['filename']."</a></div>";
								if((($_SESSION['cargo']=="Secretaría Académica"))||($_SESSION['cargo']=="Enfermería")||($_SESSION['con_des_hum_adm']=='1')||($_SESSION['con_eco_adm']=='1')){
									$enlace_archivo.="
												<div style='width: 10%; display: inline-block;'>
													<input style='width: 10%;' type='checkbox' name='chknom_arc_".$j."' id='chknom_arc_".$j."' value='1' onChange='verificar_motivo_rechazo(&quot;$j&quot;)'";if($rec=="1"){$enlace_archivo.=" checked";}$enlace_archivo.="><label for='chknom_arc_".$j."' id='lblchknom_arc_".$j."' title='Active la casilla si ACEPTA este documento'><span></span></label>
												</div>";

									if($rec!="1"){
										$enlace_archivo.="
												<div id='divmot_rec_".$j."' style='width: 50%; display: inline-block;'>
													 <select name='txtmot_rec_".$j."' id='txtmot_rec_".$j."' required>";
									}else{
										$enlace_archivo.="
												<div id='divmot_rec_".$j."' style='width: 50%; display: none;'>
													 <select name='txtmot_rec_".$j."' id='txtmot_rec_".$j."'>";
									}
									$enlace_archivo.="  
												<option value='' Selected>Seleccione una opción ...</opcion>";
									$obj_fir = new data();
									$obj_fir->bd_base_gen();
									$obj_fir->bd_consultar('Select * from c60t order by des');
									if($obj_fir->numregistros>0){
										$i_fir=0;
										while($i_fir<$obj_fir->numregistros){
											$reg_fir = $obj_fir->bd_extraer();
											$des_fir = $reg_fir['des'];
											$enlace_archivo.="
												<option value='$des_fir'";if($mot_no_rec==$des_fir){$enlace_archivo.=" selected";}$enlace_archivo.=">$des_fir</option>";
											$i_fir++;
										}
									}
									$enlace_archivo.="
											</select>
												</div>
													 ";
								}											 
							}

				   		}
					}
					if($enlace_archivo==""){
						
						
						$enlace_archivo.="
							
							<div style='width: 5%; display: inline-block;'>
								<button type='button' id='btncambiar_".$j."' name='btncambiar_".$j."' class='bot_for' title='Haga click para SUBIR el documento ".$nom_vir."' onclick='cambiar_documento_matricula(&quot;".$cod_est."&quot;,&quot;".$nom_vir."&quot;,&quot;".$cod."&quot;,&quot;".$nom_vir."&quot;,&quot;1&quot;);'><i class='fas fa-file-import'></i></button>
							</div>";
						
						$enlace_archivo.="
						<div id='divmostrar_archivo_".$j."' style='width: 75%; display: inline-block;'> 
							<div style='width: 27%; display: inline-block;'>
								Faltó enviar $nom_vir
							</div>";
						if($_SESSION['tip']==0){
							$enlace_archivo.="
							<div style='width: 7%; display: inline-block;'>
								
							</div>";
						}
						
						$enlace_archivo.="
							<div id='divmot_rec_".$j."' style='width: 65%; display: none;'>
								<select name='txtmot_rec_".$j."' id='txtmot_rec_".$j."' style='width: 100%;'>";
						
						$enlace_archivo.="  
												<option value='' Selected>Seleccione una opción ...</opcion>";
									$obj_fir = new data();
									$obj_fir->bd_base_gen();
									$obj_fir->bd_consultar('Select * from c60t order by des');
									if($obj_fir->numregistros>0){
										$i_fir=0;
										while($i_fir<$obj_fir->numregistros){
											$reg_fir = $obj_fir->bd_extraer();
											$des_fir = $reg_fir['des'];
											$enlace_archivo.="
												<option value='$des_fir'";if($mot_no_rec==$des_fir){$enlace_archivo.=" selected";}$enlace_archivo.=">$des_fir</option>";
											$i_fir++;
										}
									}
									$enlace_archivo.="
											</select>
							</div>
						</div>";
						
					}
					$texto.=$enlace_archivo."
							</li><br>";
			continua:
					$j++;
				}
			}
			$texto.="	<input type='hidden' id='txtcan_doc' name='txtcan_doc' value='$j'>";			
			$texto.="		
						<li><br></li><input type='hidden' id='txtcan_doc_vir' name='txtcan_doc_vir' value='$j'>
						<li style='display:inline-block;'>";
			if(($_SESSION['cargo']=='Secretaría Académica')||($_SESSION['con_des_hum_adm']=='1')||($_SESSION['con_eco_adm']=='1')){
				$texto.="	<button type='submit' class='bot_for' id='enviar'><i class='far fa-paper-plane'></i>Notificar</button>";
			}
			$texto.="	</li>
					</ul>
				</div>
				<div style='width:20%; display:inline-block;vertical-align:top; background:#e1e4d7;border:1px solid #555;box-shadow: 0 0 3px #aaa;'>
					<img src='img/requerimientos.png' alt='!' width='30%' style='vertical-align:top;'/>
					<p style='width: 65%; display:inline-block; color:#000000;text-align:justify;font-size:0.8em;'>
					Si va a revisar un documento que ya debería tener correciones, tenga en cuenta que su navegador guarda una copia en su equipo, por esta razón debe abrirlo y luego recargar con F5.	
					</p>
				</div>
			</form>";
			return $texto;	
		}
	}

	function secretaria_matriculas_documentos_enviados_grupo_admision_guardar(){
		date_default_timezone_set("America/Bogota");			
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());
		$obj_fun= new functions();
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_mat'];
		
		$cod_est 	=trim($_POST['txtcod']);
		$can_doc    =$_POST['txtcan_doc'];
		$can_doc_vir=$_POST['txtcan_doc_vir'];
		$con_des_hum="";
		$usu_con_des_hum="";
		$fec_con_des_hum="0000-00-00";
		$hor_con_des_hum="00:00";
		if(isset($_POST['txtcon_des_hum'])){$con_des_hum=$_POST['txtcon_des_hum'];$usu_con_des_hum=$_SESSION['nom_pro']." ".$_SESSION['ape_pro'];$fec_con_des_hum=$fec;$hor_con_des_hum=$hor;}
		$con_car="";
		$usu_con_car="";
		$fec_con_car="0000-00-00";
		$hor_con_car="00:00";
		if(isset($_POST['txtcon_car'])){$con_car=$_POST['txtcon_car'];$usu_con_car=$_SESSION['nom_pro']." ".$_SESSION['ape_pro'];$fec_con_car=$fec;$hor_con_car=$hor;}
		
		$obj_bd = new data();

		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();

		$obj_bd2 = new data();
		$obj_bd2->bd_base_gen();

		$obj_bd->bd_consultar("Select * from m10t where (cod_est='$cod_est')");
		if ($obj_bd->numregistros > 0){
			$j=0;
			
			$registro = $obj_bd->bd_extraer();
			$ape_est=$registro["ape_est"];
			$nom_est=$registro["nom_est"];
			$gru=$registro["gru"];
			$niv=$registro['niv'];

			$obj_bd1->bd_consultar("Select * from m27t where (niv='$niv')");
			if ($obj_bd1->numregistros > 0){
				$r_niv = $obj_bd1->bd_extraer();
				$val_niv = $r_niv['val'];
			}

			if(($con_des_hum!="")||($con_car!="")){
				$obj_bd1->bd_consultar("SELECT * FROM m46t where (cod_est='$cod_est')");
				if ($obj_bd1->numregistros > 0){
					$condicion="(cod_est='".$cod_est."')";
					$valores="";
					if($con_des_hum!=""){
						$valores.="con_des_hum='$con_des_hum', usu_con_des_hum='$usu_con_des_hum', fec_con_des_hum='$fec_con_des_hum', hor_con_des_hum='$hor_con_des_hum'";
					}
					if($con_car!=""){
						$valores.="con_car='$con_car', usu_con_car='$usu_con_car', fec_con_car='$fec_con_car', hor_con_car='$hor_con_car'";
					}
					$obj_bd1->bd_modificar_cond('m46t', $valores, $condicion);
				}else{
					$campos="";
					$valores="";
					if($con_des_hum!=""){
						$campos.="cod_est, con_des_hum, usu_con_des_hum, fec_con_des_hum, hor_con_des_hum";
						$valores.="'$cod_est', '$con_des_hum','$usu_con_des_hum','$fec_con_des_hum','$hor_con_des_hum'";
					}
					if($con_car!=""){
						$campos.="con_car, usu_con_car, fec_con_car, hor_con_car";
						$valores.="'$cod_est', '$con_car','$usu_con_car','$fec_con_car','$hor_con_car'";
					}
					$obj_bd1->bd_insertar('m46t', $campos, $valores);
				}
			}
			$doc_env=0;
			$doc_rechazados="";
			if(($_SESSION['cargo']=='Secretaría Académica')||($_SESSION['org_adm']=='1')||($_SESSION['coo']=='1')){
					$obj_bd1->bd_consultar("SELECT * FROM m32t where (env_vir='1') and (ins='1') and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) order by cod, des");
				}elseif(($_SESSION['con_des_hum_adm']=='1')){
					$obj_bd1->bd_consultar("SELECT * FROM m32t where (env_vir='1') and (ins='1') and (con_des_hum='1') and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) order by cod, des");
				}elseif(($_SESSION['con_eco_adm']=='1')){
					$obj_bd1->bd_consultar("SELECT * FROM m32t where (env_vir='1') and (ins='1') and (con_car='1') and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) order by cod, des");
				}
			if ($obj_bd1->numregistros > 0){
				$i=0;
				while ($i<$obj_bd1->numregistros){
					$registro1 = $obj_bd1->bd_extraer();
					$cod=$registro1["cod"];
					$des=$registro1["des"];

					$nom_arc=$_POST["chknom_arc_".$i];
					$mot_rec=$_POST["txtmot_rec_".$i];

					if($nom_arc=="1"){
						$obj_bd2->bd_consultar("SELECT * FROM m33t where (cod_est='$cod_est') and (cod_doc='$cod')");
						if ($obj_bd2->numregistros > 0){
							$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
							$valores="rec='1', ced_mae='$usu', fec_rec='$fec', hor_rec='$hor'";
							$obj_bd2->bd_modificar_cond('m33t', $valores, $condicion);

							$doc_env++;
						}
					}else{
						$obj_bd2->bd_consultar("SELECT * FROM m33t where (cod_est='$cod_est') and (cod_doc='$cod')");
						if ($obj_bd2->numregistros > 0){
							$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
							$valores="rec='', mot_no_rec='$mot_rec', ced_mae='$usu', fec_rec='$fec', hor_rec='$hor'";
							$obj_bd2->bd_modificar_cond('m33t', $valores, $condicion);

							$doc_env++;
						}
						$doc_rechazados.=$des." porque ".$mot_rec.", ";
					}
					$i++;
				}
				if($doc_rechazados!=""){
					$doc_rechazados=substr($doc_rechazados, 0,strlen($doc_rechazados)-2);
				}
			}
			
			if($doc_rechazados!=""){
				$cor_pad="";
				$obj_bd->bd_consultar("Select * from m12t where (cod_est='".$cod_est."') and (reg_pad='')");	
				if ($obj_bd->numregistros>0){
					$registro = $obj_bd->bd_extraer();		  
					$cor_pad=$registro["cor"];
				}
				if($cor_pad!=""){
					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'' /><br><br>";
					$mensaje .= "Apreciados padres de familia o acudientes del estudiante $nom_est $ape_est, <br><br>";
					$mensaje .= "Hemos realizado la revisión de sus documentos de admisión, y se han RECHAZADO los siguientes:<br><br>";
					$mensaje .= $doc_rechazados."<br><br>";
					$mensaje .= "Revise por favor la legibilidad de los documentos, el tamaño de la letra y que los datos del estudiante sean correctos.<br><br>";
					

					$asunto = 'Documentos de Admisión Rechazados';
				
					$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje);
				}	
				$cor_mad="";
				$obj_bd->bd_consultar("Select * from m13t where (cod_est='".$cod_est."') and (reg_pad='')");	
				if ($obj_bd->numregistros>0){
					$registro = $obj_bd->bd_extraer();		  
					$cor_mad=$registro["cor"];
				}
				if($cor_mad!=""){
					if($cor_mad!=$cor_pad){
						$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'' /><br><br>";
						$mensaje .= "Apreciados padres de familia o acudientes del estudiante $nom_est $ape_est, <br><br>";
						$mensaje .= "Hemos realizado la revisión de sus documentos de admisión, y se han RECHAZADO los siguientes:<br><br>";
						$mensaje .= $doc_rechazados."<br><br>";
						$mensaje .= "Revise por favor la legibilidad de los documentos, el tamaño de la letra y que los datos del estudiante sean correctos.<br><br>";
						

						$asunto = 'Documentos de Admisión Rechazados';
					
						$enviado=$obj_fun->enviar_email($cor_mad,$asunto,$mensaje);
					}
				}
				$texto="ALERTA!!. \\n \\n se ha enviado el reporte de rechazos a los padres de familia.";
				print "<script>alert('".$texto."')</script>";	
			}
		}		
		
		$pag='secretaria_matriculas_documentos_enviados_grupo';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."&c=".$obj_fun->encrypt($gru)."'</script>";
	}

	function secretaria_matriculas_documentos_enviados_grupo_matricula()
	{
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_lec'];

		$codenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$cod_est=$obj_fun->decrypt($codenc);

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_bd = new data ();
	    $obj_bd->bd_base_gen();
	    $reg_sgc="";
		$obj_bd->bd_consultar("SELECT * from c03t where (ins='{$_SESSION['ie']}') and (nom_inf='DOCUMENTOS VIRTUALES PARA MATRICULAR') AND (pla='0')");
		if ($obj_bd->numregistros>0)
		{
			$registro=$obj_bd->bd_extraer();
			$reg_sgc=$registro['reg_sgc'];
		}
		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();
		$obj_bd2 = new data();

		$obj_bd_ano_ant = new data();
		$obj_bd_ano_ant->bd_base($obj_bd_ano_ant->bdatos_pacad.($ano_mat-1));

		$pag=$obj_fun->encrypt('secretaria_matriculas_documentos_enviados_grupo_matricula_guardar');
		$pag2=$obj_fun->encrypt('secretaria_matriculas_documentos_enviados_grupo_matricula_eliminar_documento');

		

		$obj_bd->bd_consultar("Select * from m10t where (cod_est='$cod_est')");
		if ($obj_bd->numregistros > 0){
			$registro = $obj_bd->bd_extraer();
			$gru=$registro["gru"];
			$ape1=$registro["ape_est"];
			$nom1=$registro["nom_est"];
			$nuevo=$registro["nue"];
			$niv=$registro['niv'];
			$tip_doc=$registro['tip_doc'];
			$edad=$obj_fun->tiempo_transcurrido($registro['fec_nac'],$fec,"NA");

			$gra_ant=$registro['gra_ant'];
			switch ($gra_ant) {
				case 'Caminadores':
					$niv_ant = "C";
					break;
				case 'Párvulos':
					$niv_ant = "P";
					break;
				case 'Pre-Jardín':
					$niv_ant = "PJ";
					break;
				case 'Jardín':
					$niv_ant = "J";
					break;
				case 'Transición':
					$niv_ant = "T";
					break;	
				default:
					$niv_ant = $gra_ant;
					break;
			}

			$ced_res_pag = "";
			$nombre_cedula_responsable = "";
			$obj_bd->bd_consultar("Select * from m11t where (cod_est='$cod_est')");
			if ($obj_bd->numregistros > 0)
			{
				$registro2 = $obj_bd->bd_extraer();
				$ced_res_pag = $registro2['ced'];

				$nombre_cedula_responsable = ($registro2['nom1']);
				$nombre_cedula_responsable .= $registro2['nom2']!='' ? ' '.($registro2['nom2']) : '';
				$nombre_cedula_responsable .= ' '.($registro2['ape1']);
				$nombre_cedula_responsable .= $registro2['ape2']!='' ? ' '.($registro2['ape2']) : '';
			}

			$reg_pad = "";
			$obj_bd->bd_consultar("Select * from m12t where (cod_est='$cod_est')");
			if ($obj_bd->numregistros > 0)
			{
				$registro2 = $obj_bd->bd_extraer();
				$reg_pad = $registro2['reg_pad'];
			}

			$reg_mad = "";
			$obj_bd->bd_consultar("Select * from m13t where (cod_est='$cod_est')");
			if ($obj_bd->numregistros > 0)
			{
				$registro2 = $obj_bd->bd_extraer();
				$reg_mad = $registro2['reg_pad'];
			}

			$obj_bd1->bd_consultar("Select * from m27t where (niv='$niv')");
			if ($obj_bd1->numregistros > 0){
				$r_niv = $obj_bd1->bd_extraer();
				$val_niv = $r_niv['val'];
			}

			$j=0;
			if($nuevo==""){
				$obj_bd1->bd_consultar("SELECT * FROM m32t where (est='1') and (env_vir='1') and (ins='') and (nue='') and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) order by cod, des");
			}else{
				$obj_bd1->bd_consultar("SELECT * FROM m32t where (est='1') and (env_vir='1') and (ins='') and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) order by cod, des");
			}
			if ($obj_bd1->numregistros > 0){
				$texto.="
			<form action='page.php?p=$pag' method='post' name='frmdoc_mat' id='frmdoc_mat'>
				<div id='encabezado'><h2>CONSULTA DE DOCUMENTOS VIRTUALES ENVIADOS PARA MATRICULAR ".$reg_sgc."</h2></div>
				<div id='formulario'>
					<input type='hidden' id='chknue' name='chknue' value='$nue'>
					<input type='hidden' id='cbogrupos' name='cbogrupos' value='$gru'>
					<input type='hidden' id='txtcod' name='txtcod' value='$cod_est'>
					<ul>
						<li>
							<label>Código:</label>
							<input type='text' readonly value='$cod_est'>
						</li>
						<li>
							<label>Nombre:</label>
							<input type='text' readonly value='".$ape1." ".$nom1."'>
						</li>
						<li>
							<label>Grupo:</label>
							<input type='text' readonly value='$gru'>
						</li>
					</ul>
				</div>
				<div id='encabezado'><h2> </h2></div>
				<div id='formulario' style='width:80%; display:inline-block;'>
					<ul>
					";
				while ($j<$obj_bd1->numregistros){
					$registro1 = $obj_bd1->bd_extraer();
					$cod=$registro1["cod"];
					$des=$registro1["des"];
					$sig=$registro1["sig"];
					$obl=$registro1["obl"];
					$ins=$registro1["ins"];
					$env_vir=$registro1["env_vir"];
					$nom_vir=$registro1["nom_vir"];
					$req_adj=$registro1["req_adj"];
					$asi_est=$registro1["asi_est"];
					$ins_dil=$registro1["ins_dil"];
					$con_enf=$registro1["con_enf"];
					$con_coo=$registro1["con_coo"];
					$act_eco_pri=$registro1["act_eco_pri"];
					$ver_pad=$registro1["ver_pad"];

					if((($_SESSION['tip']==5)&&($con_enf!="1"))||(($_SESSION['cargo']=="Coordinador de Sección")&&($con_coo!="1"))){
						goto continua2;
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
						$obj_bd->bd_consultar("Select act_eco_pri from m11t where (cod_est='$cod_est')","no");
						if ($obj_bd->numregistros > 0)
						{
							$registro2 = $obj_bd->bd_extraer();
							$ema = $registro2['cor'];
							if($registro2['act_eco_pri']==($act_eco_pri-1)){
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
					if($sig=='SEG'){
						$mostrar=true;
						$obj_bd->bd_consultar("Select adq_seg from m59t where (cod_est='$cod_est')","no");
						if ($obj_bd->numregistros > 0)
						{
							$registro2 = $obj_bd->bd_extraer();
							if($registro2['adq_seg']=='1'){
								$mostrar=false;
							}
						}
					}
					if($sig=='CRP'){
						$mostrar=true;
						$obj_bd_ano_ant->bd_consultar("Select cod_est from m10t where (cod_est='$cod_est') and (mat='1')","no");
						if ($obj_bd_ano_ant->numregistros > 0){
							$obj_bd_ano_ant->bd_consultar("Select ced, nom1, nom2, ape1, ape2 from m11t where (cod_est='$cod_est')","no");
							if ($obj_bd_ano_ant->numregistros > 0){
								$registro2 = $obj_bd_ano_ant->bd_extraer();
								if($registro2['ced']==$ced_res_pag){
									$mostrar=false;
								}
							}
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
						$texto.="	<li style='padding: 0.5em;'>";
						$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/matricula/".$ano_mat."/";
					    $ficheros1  = scandir($carpeta);
					    $enlace_archivo="";
						foreach ($ficheros1 as $archivo){
							if(!is_dir($archivo)){
								$path = pathinfo($archivo);
								if($path['filename']==$nom_vir){
									$obj_bd2->bd_consultar("Select * from m34t where (cod_est='$cod_est') and (cod_doc='$cod')");
									if ($obj_bd2->numregistros > 0){
										$registro2 = $obj_bd2->bd_extraer();
										$mot_no_rec=$registro2["mot_no_rec"];
									}
									$enlace_archivo="
										<div style='width: 10%; display: inline-block;'>";
									if($ins_dil!=""){
										$enlace_archivo.="<button type='button' id='btnayuda_".$j."' name='btnayuda_".$j."' class='bot_for' title='Haga click para ver una pequeña ayuda' onclick='alert(&quot;".$ins_dil."&quot;);'>Ayuda?</button>";
									}
									$enlace_archivo.=" 
										</div>";
									if($_SESSION['cargo']=="Secretaría Académica"){
										$enlace_archivo.="
										<div style='width: 5%; display: inline-block;'>
											<button type='button' id='btneliminar_".$j."' name='btneliminar_".$j."' class='bot_for' title='Haga click para ELIMINAR el documento ".$archivo."' onclick='eliminar_documento_matricula(&quot;".$codenc."&quot;,&quot;".$ano_mat."&quot;,&quot;".$cod."&quot;,&quot;".$archivo."&quot;,&quot;".$pag2."&quot;);'><i class='fas fa-trash-alt'></i></button>
										</div>
										<div style='width: 5%; display: inline-block;'>
											<button type='button' id='btncambiar_".$j."' name='btncambiar_".$j."' class='bot_for' title='Haga click para CAMBIAR el documento ".$archivo."' onclick='cambiar_documento_matricula(&quot;".$cod_est."&quot;,&quot;".$nom_vir."&quot;,&quot;".$cod."&quot;,&quot;".$archivo."&quot;,&quot;0&quot;);'><i class='fas fa-file-import'></i></button>
										</div>";
									}
									$enlace_archivo.="
									<div id='divmostrar_archivo_".$j."' style='width: 75%; display: inline-block;'> 
										<div style='width: 27%; display: inline-block;'>
											<a href='".$carpeta.$archivo."?".filemtime($carpeta.$archivo)."' target='_blank' style='font-size:1.5em;'>
												<i class='fa fa-print fa-fw'></i> ".$path['filename'];if($sig=='CRP'){if($nombre_cedula_responsable!=""){$enlace_archivo.=" ".$nombre_cedula_responsable;}}
									$enlace_archivo.="</a>
										</div>
										<div style='width: 7%; display: inline-block;'>
											<input style='width: 5%;' type='checkbox' name='chknom_arc_".$j."' id='chknom_arc_".$j."' value='1' onChange='verificar_motivo_rechazo(&quot;$j&quot;)' title='Active la casilla si ACEPTA este documento'";if($registro2['rec']=="1"){$enlace_archivo.=" checked";}$enlace_archivo.="><label for='chknom_arc_".$j."' id='lblchknom_arc_".$j."' title='Active la casilla si ACEPTA este documento'><span></span></label>
										</div>";
									
									if($registro2['rec']!='1'){
										$enlace_archivo.="
										<div id='divmot_rec_".$j."' style='width: 65%; display: inline-block;'>
											<select name='txtmot_rec_".$j."' id='txtmot_rec_".$j."' required style='width: 100%;'>";
									}else{
										$enlace_archivo.="
										<div id='divmot_rec_".$j."' style='width: 65%; display: none;'>
											<select name='txtmot_rec_".$j."' id='txtmot_rec_".$j."' style='width: 100%;'>";
									}
									$enlace_archivo.="  
												<option value='' Selected>Seleccione una opción ...</opcion>";
									$obj_fir = new data();
									$obj_fir->bd_base_gen();
									$obj_fir->bd_consultar('Select * from c60t order by des');
									if($obj_fir->numregistros>0){
										$i_fir=0;
										while($i_fir<$obj_fir->numregistros){
											$reg_fir = $obj_fir->bd_extraer();
											$des_fir = $reg_fir['des'];
											$enlace_archivo.="
												<option value='$des_fir'";if($mot_no_rec==$des_fir){$enlace_archivo.=" selected";}$enlace_archivo.=">$des_fir</option>";
											$i_fir++;
										}
									}
									$enlace_archivo.="
											</select>
										</div>
									</div>";
									
								}
					   		}
						}
						if($enlace_archivo==""){
							$mostrar=true;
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
								$texto.="<div style='width: 10%; display: inline-block;'";
								if($ins_dil!=""){
									$enlace_archivo.="<button type='button' id='btnayuda_".$j."' name='btnayuda_".$j."' class='bot_for' title='Haga click para ver una pequeña ayuda' onclick='alert(&quot;".$ins_dil."&quot;);'>Ayuda?</button>";
								}
								$enlace_archivo.=" 
									</div>";
								if($_SESSION['tip']==0){
									$enlace_archivo.="
									<div style='width: 5%; display: inline-block;'>
										
									</div>
									<div style='width: 5%; display: inline-block;'>
										<button type='button' id='btncambiar_".$j."' name='btncambiar_".$j."' class='bot_for' title='Haga click para SUBIR el documento ".$nom_vir."' onclick='cambiar_documento_matricula(&quot;".$cod_est."&quot;,&quot;".$nom_vir."&quot;,&quot;".$cod."&quot;,&quot;".$nom_vir."&quot;,&quot;0&quot;);'><i class='fas fa-file-import'></i></button>
									</div>";
								}
								$enlace_archivo.="
								<div id='divmostrar_archivo_".$j."' style='width: 75%; display: inline-block;'> 
									<div style='width: 27%; display: inline-block;'>
										Faltó enviar $nom_vir
									</div>";
								if($_SESSION['tip']==0){
									$enlace_archivo.="
									<div style='width: 7%; display: inline-block;'>
										
									</div>";
								}
								
								$enlace_archivo.="
									<div id='divmot_rec_".$j."' style='width: 65%; display: none;'>
										<select name='txtmot_rec_".$j."' id='txtmot_rec_".$j."' style='width: 100%;'>";
								
								$enlace_archivo.="  
												<option value='' Selected>Seleccione una opción ...</opcion>";
									$obj_fir = new data();
									$obj_fir->bd_base_gen();
									$obj_fir->bd_consultar('Select * from c60t order by des');
									if($obj_fir->numregistros>0){
										$i_fir=0;
										while($i_fir<$obj_fir->numregistros){
											$reg_fir = $obj_fir->bd_extraer();
											$des_fir = $reg_fir['des'];
											$enlace_archivo.="
												<option value='$des_fir'";if($mot_no_rec==$des_fir){$enlace_archivo.=" selected";}$enlace_archivo.=">$des_fir</option>";
											$i_fir++;
										}
									}
									$enlace_archivo.="
											</select>
									</div>
								</div>";
							}
						}
						$texto.=$enlace_archivo."
								    </li>";
					}
					continua2:
					$j++;
				}
			}
			
			$texto.="	<input type='hidden' id='txtcan_doc' name='txtcan_doc' value='$j'>";			
			$texto.="		
						<li><br></li><input type='hidden' id='txtcan_doc_vir' name='txtcan_doc_vir' value='$j'>";
			if($_SESSION['tip']==0){
				$texto.="
						<li style='display:inline-block;'>
							<button type='submit' class='bot_for' id='enviar'><i class='far fa-paper-plane'></i>Notificar</button>
						</li>";
			}else{

				$obj_bd = new data();
				$obj_bd->bd_consultar("select * from v64t where (ced_pro='".$usu."')");
				if($obj_bd->numregistros>0){
					$texto.="	<li style='display:inline-block;'>
							<button type='submit' class='bot_for' id='enviar'><i class='far fa-paper-plane'></i>Notificar</button>
						</li>";
				}
				
			}
			$texto.="
					</ul>
				</div>
				<div style='width:18%; display:inline-block;vertical-align:top; background:#e1e4d7;border:1px solid #555;box-shadow: 0 0 3px #aaa;'>
					<img src='img/requerimientos.png' alt='!' width='30%' style='vertical-align:top;'/>
					<p style='width: 65%; display:inline-block; color:#000000;text-align:justify;font-size:0.8em;'>
					Si va a revisar un documento que ya debería tener correciones, tenga en cuenta que su navegador guarda una copia en su equipo, por esta razón debe abrirlo y luego recargar con F5.	
					</p>
				</div>
			</form>";
			return $texto;	
		}
	}

	function secretaria_matriculas_documentos_enviados_grupo_matricula_cambiar_documento(){

		/*$texto= "Comienza la prueba";
		return $texto;*/

		date_default_timezone_set("America/Bogota");			
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());
		$obj_fun= new functions();
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano=$_SESSION['ano_lec'];
		$cod_est = $_POST['txtcod_est'];
		$cod = $_POST['txtcod_doc'];

		$nombre_archivo = basename($_FILES['txtnom_arc']['name']);
		if ($nombre_archivo!=""){
			if($_POST['txtins']=="1"){
				$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/inscripcion/";
			}else{
				$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/matricula/".$ano."/";				
			}
			if (!file_exists($carpeta)) {
				mkdir($carpeta);
			}

			$mat_nom_arc=explode(".",$nombre_archivo);
			$ext_archivo=$mat_nom_arc[count($mat_nom_arc)-1]; 
			$tipo_archivo = $_FILES['txtnom_arc']['type']; 
			$tamano_archivo = $_FILES['txtnom_arc']['size'];
			$tmp_archivo=$_FILES['txtnom_arc']['tmp_name'];
			$destino=$carpeta.$_POST['txtnom_vir'].".".strtolower($ext_archivo);
			
			$ficheros1  = scandir($carpeta);
			foreach ($ficheros1 as $archivo){
				if(!is_dir($archivo)){
					$path = pathinfo($archivo);
					if($path['filename'] ==$_POST['txtnom_vir']){
						unlink($carpeta.$archivo);
					}
		   		}
			}

		    if(move_uploaded_file($tmp_archivo, $destino)){

				$obj_bd1 = new data();
				$obj_bd1->bd_base_gen();

				$obj_bd2 = new data ();
				$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano);
		    	$arc_sub++;
	    		if($_POST['txtins']=="0"){
			    	if($id==""){
						$obj_bd2->bd_consultar("Select * from m34t where (cod_est='".$cod_est."') and (cod_doc='$cod')");				
						if ($obj_bd2->numregistros==0)
						{
							$campos="cod_est, cod_doc, cor_env, fec, hor, rec, ced_mae, fec_rec, hor_rec";
							$valores="'$cod_est', '$cod', '{$_SESSION['ema']}', '$fec', '$hor', '1', '{$_SESSION['ced']}', '$fec', '$hor'";
							$obj_bd2->bd_insertar('m34t',$campos,$valores);
						}else{
							$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
							$valores="cor_env='{$_SESSION['ema']}', ced_mae='{$_SESSION['ced']}', fec='$fec', hor='$hor', rec='1', fec_rec='$fec', hor_rec='$hor'";
							$obj_bd2->bd_modificar_cond('m34t', $valores, $condicion);
						}
					}else{
						$obj_bd2->bd_consultar("Select * from m34t where (cod_est='".$cod_est."') and (cod_doc='$cod')");	
						if ($obj_bd2->numregistros>0)
						{
							$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
							$valores="cor_env='{$_SESSION['ema']}', ced_mae='{$_SESSION['ced']}', fec='$fec', hor='$hor', rec='1', fec_rec='$fec', hor_rec='$hor'";
							$obj_bd2->bd_modificar_cond('m34t', $valores, $condicion);
						}else{
							$campos="cod_est, cod_doc, cor_env, fec, hor, rec, ced_mae, fec_rec, hor_rec";
							$valores="'$cod_est', '$cod', '{$_SESSION['ema']}', '$fec', '$hor', '1', '{$_SESSION['ced']}', '$fec', '$hor'";
							$obj_bd2->bd_insertar('m34t',$campos,$valores);
						}
					}
				}else{
					if($id==""){
						$obj_bd1->bd_consultar("Select * from m33t where (cod_est='".$cod_est."') and (cod_doc='$cod')");				
						if ($obj_bd1->numregistros==0)
						{
							$campos="cod_est, cod_doc, cor_env, fec, hor, rec, ced_mae, fec_rec, hor_rec";
							$valores="'$cod_est', '$cod', '{$_SESSION['ema']}', '$fec', '$hor', '1', '{$_SESSION['ced']}', '$fec', '$hor'";
							$obj_bd1->bd_insertar('m33t',$campos,$valores);
						}else{
							$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
							$valores="cor_env='{$_SESSION['ema']}', ced_mae='{$_SESSION['ced']}', fec='$fec', hor='$hor', rec='1', fec_rec='$fec', hor_rec='$hor'";
							$obj_bd1->bd_modificar_cond('m33t', $valores, $condicion);
						}
					}else{
						$obj_bd1->bd_consultar("Select * from m33t where (cod_est='".$cod_est."') and (cod_doc='$cod')");	
						if ($obj_bd1->numregistros>0)
						{
							$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
							$valores="cor_env='{$_SESSION['ema']}', ced_mae='{$_SESSION['ced']}', fec='$fec', hor='$hor', rec='1', fec_rec='$fec', hor_rec='$hor'";
							$obj_bd1->bd_modificar_cond('m33t', $valores, $condicion);
						}else{
							$campos="cod_est, cod_doc, cor_env, fec, hor, rec, ced_mae, fec_rec, hor_rec";
							$valores="'$cod_est', '$cod', '{$_SESSION['ema']}', '$fec', '$hor', '1', '{$_SESSION['ced']}', '$fec', '$hor'";
							$obj_bd1->bd_insertar('m33t',$campos,$valores);
						}
					}
				}
				$texto='DOCUMENTO CAMBIADO!!. \\n \\n El documento ha sido cambiado';
				print "<script>alert('".$texto."')</script>";
		    }else{
		    	$err_arc="1";
		    	$texto='ADVERTENCIA!!. \\n \\n no fue posible subir el archivo ';
				print "<script>alert('".$texto."')</script>";
		    }
		}
		if($_POST['txtins']=="0"){
			$pag='secretaria_matriculas_documentos_enviados_grupo_matricula';
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."&c=".$obj_fun->encrypt($cod_est)."'</script>";
		}else{
			$pag='secretaria_matriculas_documentos_enviados_grupo_admision';
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."&c=".$obj_fun->encrypt($cod_est)."'</script>";
		}
	}

	function secretaria_matriculas_documentos_enviados_grupo_matricula_guardar(){
		date_default_timezone_set("America/Bogota");			
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());
		$obj_fun= new functions();
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_mat'];
		
		$cod_est 	=trim($_POST['txtcod']);
		$can_doc    =$_POST['txtcan_doc'];
		$can_doc_vir=$_POST['txtcan_doc_vir'];
		
		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();
		$obj_bd2 = new data();

		$obj_bd_ano_ant = new data();
		$obj_bd_ano_ant->bd_base($obj_bd_ano_ant->bdatos_pacad.($ano_mat-1));

		$obj_bd->bd_consultar("Select * from m10t where (cod_est='$cod_est')");
		if ($obj_bd->numregistros > 0){
			$registro = $obj_bd->bd_extraer();
			$gru=$registro["gru"];
			$ape_est=$registro["ape_est"];
			$nom_est=$registro["nom_est"];
			$nuevo=$registro["nue"];
			$niv=$registro['niv'];
			$tip_doc=$registro['tip_doc'];
			$edad=$obj_fun->tiempo_transcurrido($registro['fec_nac'],$fec,"NA");

			$ced_res_pag = "";
			$obj_bd->bd_consultar("Select * from m11t where (cod_est='$cod_est')");
			if ($obj_bd->numregistros > 0)
			{
				$registro2 = $obj_bd->bd_extraer();
				$ced_res_pag = $registro2['ced'];
			}

			$reg_pad = "";
			$cor_pad="";
			$obj_bd->bd_consultar("Select * from m12t where (cod_est='$cod_est')");
			if ($obj_bd->numregistros > 0)
			{
				$registro2 = $obj_bd->bd_extraer();
				$reg_pad = $registro2['reg_pad'];
				$cor_pad=$registro2["cor"];
			}

			$reg_mad = "";
			$cor_mad="";
			$obj_bd->bd_consultar("Select * from m13t where (cod_est='$cod_est')");
			if ($obj_bd->numregistros > 0)
			{
				$registro2 = $obj_bd->bd_extraer();
				$reg_mad = $registro2['reg_pad'];
				$cor_mad=$registro2["cor"];
			}

			$obj_bd1->bd_consultar("Select * from m27t where (niv='$niv')");
			if ($obj_bd1->numregistros > 0){
				$r_niv = $obj_bd1->bd_extraer();
				$val_niv = $r_niv['val'];
			}

			$j=0;
			if($nuevo==""){
				$obj_bd1->bd_consultar("SELECT * FROM m32t where (est='1') and (env_vir='1') and (ins='') and (nue='') and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) order by cod, des");
			}else{
				$obj_bd1->bd_consultar("SELECT * FROM m32t where (est='1') and (env_vir='1') and (ins='') and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) order by cod, des");
			}
			$doc_env=0;
			$doc_rechazados="";
			if ($obj_bd1->numregistros > 0){
				while ($j<$obj_bd1->numregistros){
					$registro1 = $obj_bd1->bd_extraer();
					$cod=$registro1["cod"];
					$des=$registro1["des"];
					$sig=$registro1["sig"];
					$obl=$registro1["obl"];
					$ins=$registro1["ins"];
					$env_vir=$registro1["env_vir"];
					$nom_vir=$registro1["nom_vir"];
					$req_adj=$registro1["req_adj"];
					$asi_est=$registro1["asi_est"];
					$ins_dil=$registro1["ins_dil"];
					$con_enf=$registro1["con_enf"];
					$act_eco_pri=$registro1["act_eco_pri"];
					$ver_pad=$registro1["ver_pad"];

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
						$obj_bd->bd_consultar("Select act_eco_pri from m11t where (cod_est='$cod_est')","no");
						if ($obj_bd->numregistros > 0)
						{
							$registro2 = $obj_bd->bd_extraer();
							$ema = $registro2['cor'];
							if($registro2['act_eco_pri']==($act_eco_pri-1)){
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
					if($sig=='SEG'){
						$mostrar=true;
						$obj_bd->bd_consultar("Select adq_seg from m59t where (cod_est='$cod_est')","no");
						if ($obj_bd->numregistros > 0)
						{
							$registro2 = $obj_bd->bd_extraer();
							if($registro2['adq_seg']=='1'){
								$mostrar=false;
							}
						}
					}
					if($sig=='CRP'){
						$mostrar=true;
						$obj_bd_ano_ant->bd_consultar("Select cod_est from m10t where (cod_est='$cod_est') and (mat='1')","no");
						if ($obj_bd_ano_ant->numregistros > 0){
							$obj_bd_ano_ant->bd_consultar("Select ced from m11t where (cod_est='$cod_est')","no");
							if ($obj_bd_ano_ant->numregistros > 0){
								$registro2 = $obj_bd_ano_ant->bd_extraer();
								if($registro2['ced']==$ced_res_pag){
									$mostrar=false;
								}
							}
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
						$nom_arc=$_POST["chknom_arc_".$j];
						$mot_rec=$_POST["txtmot_rec_".$j];
						if($nom_arc=="1"){
							$obj_bd2->bd_consultar("SELECT * FROM m34t where (cod_est='$cod_est') and (cod_doc='$cod')");
							if ($obj_bd2->numregistros > 0){
								$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
								$valores="rec='1', ced_mae='$usu', fec_rec='$fec', hor_rec='$hor'";
								$obj_bd2->bd_modificar_cond('m34t', $valores, $condicion);

								$doc_env++;
							}
						}else{
							$obj_bd2->bd_consultar("SELECT * FROM m34t where (cod_est='$cod_est') and (cod_doc='$cod')");
							if ($obj_bd2->numregistros > 0){
								$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
								$valores="rec='', mot_no_rec='$mot_rec', ced_mae='$usu', fec_rec='$fec', hor_rec='$hor'";
								$obj_bd2->bd_modificar_cond('m34t', $valores, $condicion);

								$doc_env++;
							}
							$doc_rechazados.=$des." porque ".$mot_rec.", ";
						}
					}
					$j++;
				}
				if($doc_rechazados!=""){
					$doc_rechazados=substr($doc_rechazados, 0,strlen($doc_rechazados)-2);
				}
			}
			if($doc_rechazados!=""){
				$condicion="(cod_est='".$cod_est."')";
				$valores="pas_rea='2'";
				$obj_bd2->bd_modificar_cond('m59t', $valores, $condicion);

				$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'' /><br><br>";
				$mensaje .= "Apreciados padres de familia o acudientes del estudiante $nom_est $ape_est, <br><br>";
				$mensaje .= "Hemos realizado la revisión de sus documentos de matrícula, y se han RECHAZADO los siguientes:<br><br>";
				$mensaje .= $doc_rechazados."<br><br>";
				$mensaje .= "Revise por favor la legibilidad de los documentos, el tamaño de la letra y que los datos del estudiante sean correctos.<br><br>";
				

				$asunto = 'Documentos de Matrícula Rechazados';
				if(($reg_pad!="N")&&($cor_pad!="")){
					$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje);
				}	
				if(($reg_mad!="N")&&($cor_mad!="")&&($cor_mad!=$cor_pad)){
					$enviado=$obj_fun->enviar_email($cor_mad,$asunto,$mensaje);
				}

				$texto="ALERTA!!. \\n \\n se ha enviado el reporte de rechazos a los padres de familia.";
				print "<script>alert('".$texto."')</script>";	
			}else{
				if(file_exists('txt/'.$_SESSION['ie'].'/documentos_enviados_completo.txt')){
					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'' /><br><br>";
					$mensaje .= file_get_contents('txt/'.$_SESSION['ie'].'/documentos_enviados_completo.txt');
					

					$mensaje = str_replace("<nombre_estudiante>",$nom_est,$mensaje);
					$mensaje = str_replace("<apellido_estudiante>",$ape_est,$mensaje);

					$asunto = 'Documentos de Matrícula Revisados';
					if(($reg_pad!="N")&&($cor_pad!="")){
						$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje);
					}	
					if(($reg_mad!="N")&&($cor_mad!="")){
						$enviado=$obj_fun->enviar_email($cor_mad,$asunto,$mensaje);
					}	
					$texto="DOCUMENTOS COMPLETOS!!. \\n \\n se ha enviado correo de aceptación de documentos a los padres de familia.";
					print "<script>alert('".$texto."')</script>";
				}
			}
		}	
		
		$pag='secretaria_matriculas_documentos_enviados_grupo';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."&c=".$obj_fun->encrypt($gru)."'</script>";		
	}

	function secretaria_matriculas_documentos_enviados_grupo_matricula_eliminar_documento(){
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$obj_fun= new functions();
		$codenc=$_REQUEST['c'];
		$cod_est = $obj_fun->decrypt($codenc);
		$ano_mat=$_REQUEST['a'];
		$archivo=$_REQUEST['na'];
		$cod_doc=$_REQUEST['cd'];

		$obj_bd2 = new data();
		$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano_mat);

		$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/matricula/".$ano_mat."/";
		if(file_exists($carpeta.$archivo)){
			if(unlink($carpeta.$archivo)){
				$texto="ALERTA!!. \\n \\n (cod_est=".$cod_est."') and (cod_doc='".$cod_doc."')";
				print "<script>alert('".$texto."')</script>";

				$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod_doc')";
				$valores="rec='', mot_no_rec='', usu_eli='$usu', fec_eli='$fec', hor_eli='$hor'";
				$obj_bd2->bd_modificar_cond('m34t', $valores, $condicion);

				$texto="ALERTA!!. \\n \\n El documento se ha eliminado.";
				print "<script>alert('".$texto."')</script>";
			}
		}
		$pag='secretaria_matriculas_documentos_enviados_grupo_matricula';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."&c=".$codenc."'</script>";
	}

	function secretaria_matriculas_listado()
	{

		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_lec'];
		$pag3="pdf/inf_mat.php";
		$letra=$_REQUEST['l'];
		$obj_fun= new functions();
		$texto.="<div id='encabezado_lista'><h2 style='display:inline-block;'>Estudiantes Matriculados para el año $ano_mat</h2><div id='superior_lista_boton2' style='display:inline-block;'><button type='button' class='bot_for' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Imprimir</button></div></div>";

		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd->bd_base($this->bdatos_pacad.$ano_mat);
		$obj_bd->bd_consultar("Select gru, count(cod_est), niv from m10t where (mat='1') group by gru, niv order by CAST(niv AS SIGNED), gru");
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:3%'><h4>N°</h4></div>
						 <div id='col2' style='width:7%'><h4>Grupo</h4></div>
						 <div id='col3' style='width:10%'><h4>Matriculados</h4></div>
						 <div id='col4' style='width:10%'><h4>Retirados</h4></div>
						 <div id='col5' style='width:10%'><h4>Activos</h4></div>
						 <div id='col6' style='width:3%'><img src='img/modificar.png' width='20' height='20' title='Señale un registro para Ver Grupo'></div>";
			$texto.="</li>";
			
			$pag1=$obj_fun->encrypt('secretaria_matriculas_listado_grupo');
			
			$men='Ver/Modificar';
			
			date_default_timezone_set("America/Bogota");
			$hor=date('H:i', time());
			$fec=date('Y-m-d', time());
			//$hor_mod_not=date("h:i",strtotime('+30 minute',strtotime($hor)));

			$i=1;
			$tot=0;
			$fondo=false;
			$fila=0;
	        $tot_ti=1;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$gru=$registro["gru"];
				$gruenc=$obj_fun->encrypt($gru);
				$can=$registro[1];

				$ret=0;
				$obj_bd1 = new data();
				$obj_bd1->bd_base($this->bdatos_pacad.$ano_mat);
				$obj_bd1->bd_consultar("Select gru, count(cod_est), niv from m10t where (mat='1') and (can='1') group by gru, niv HAVING (gru='$gru')");
				if ($obj_bd1->numregistros > 0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$ret=$registro1[1];
				}
				$act=$can-$ret;
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:3%'>{$i}</div>
							 <div id='col2' style='width:7%'>{$gru}</div>
							 <div id='col3' style='width:10%'>{$can}</div>
							 <div id='col4' style='width:10%'>{$ret}</div>
							 <div id='col5' style='width:10%'>{$act}</div>
							 <div id='col6' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag1&quot;,&quot;$gruenc&quot;)'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/modificar.png' width='20' height='20' title='Ver Grupo'></a></div>";
				
				$texto.="	</div>
						 </li>";
				$tot+=$can;
				$tot_ret+=$ret;
				$tot_act+=$act;
				$i+=1;
				$fila++;
				$fondo=!$fondo;
			}
			$texto.="<li>
						 <div id='col1' style='width:3%'><h4></h4></div>
						 <div id='col2' style='width:7%'><h4>TOTAL</h4></div>
						 <div id='col3' style='width:10%'><h4>$tot</h4></div>
						 <div id='col4' style='width:10%'><h4>$tot_ret</h4></div>
						 <div id='col5' style='width:10%'><h4>$tot_act</h4></div>
						 <div id='col6' style='width:3%'><h4></h4></div>
						 ";
			$texto.="</li>";
		}
		$texto.="</ul>
				</div>		
		";
		return $texto;	
	}

	function secretaria_matriculas_listado_grupo()
	{
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_lec'];
		
		$gruenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$gru=$obj_fun->decrypt($gruenc);

		$obj_fun= new functions();
		$texto.="<div id='encabezado_lista'><h2>Estudiantes Matriculados para el año $ano_mat</h2></div>";

		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd1 = new data();

		$obj_bd->bd_base($this->bdatos_pacad.$ano_mat);
		$obj_bd1->bd_base($this->bdatos_pacad.$ano_mat);

		$obj_bd->bd_consultar("Select * from m10t where (mat='1') and (gru='$gru') and (can='') order by gru, ape_est, nom_est");
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:3%'><h4>N°</h4></div>
						 <div id='col2' style='width:7%'><h4>Grupo</h4></div>
						 <div id='col3' style='width:10%'><h4>Código</h4></div>
						 <div id='col4' style='width:32%'><h4>Apellidos</h4></div>
						 <div id='col5' style='width:30%'><h4>Nombre</h4></div>
						 <div id='col6' style='width:5%'><h4>Folio</h4></div>";
			if($_SESSION['tip']=='0'){			 
				$texto.="<div id='col7' style='width:3%'><img src='img/autoriza.png' width='20' height='20' title='Señale un registro para ver los documentos de matrícula'></div>
						 <div id='col8' style='width:3%'><img src='img/email.png' width='20' height='20' title='Señale un registro para Solicitar Documentos'></div>
						 <div id='col9' style='width:3%'><img src='img/eliminar.png' width='20' height='20' title='Señale un registro para Eliminar'></div>";
			}
			$texto.="</li>";

			$pag1=$obj_fun->encrypt('secretaria_matriculas_listado_grupo_documentos');
			$pag2=$obj_fun->encrypt('secretaria_matriculas_listado_grupo_eliminar');
			$pag3=$obj_fun->encrypt('secretaria_matriculas_listado_grupo_solicitar');

			$men='ELIMINAR';
			
			date_default_timezone_set("America/Bogota");
			$hor=date('H:i', time());
			$fec=date('Y-m-d', time());
			//$hor_mod_not=date("h:i",strtotime('+30 minute',strtotime($hor)));

			$i=1;
			$fondo=false;
			$fila=0;
	        $tot_ti=3;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$cod_est=$registro["cod_est"];
				$codenc=$obj_fun->encrypt($cod_est);
				$gru=$registro["gru"];
				$ape1=$registro["ape_est"];
				$nom1=$registro["nom_est"];
				$fol_mat=$registro["fol_mat"];
				$usu_mat=$registro["usu_mat"];
				
				$nombre_profesor="";
				$obj_bd1->bd_consultar("Select * from m02t where (ced_pro='$usu_mat') LIMIT 1");
				if ($obj_bd1->numregistros == 0){
					$obj_bd1->bd_consultar("Select * from m02t_eli where (ced_pro='$usu_mat') LIMIT 1");
					if ($obj_bd1->numregistros == 0){
						$obj_bd1->bd_consultar("Select * from m09t where (ced_pro='$usu_mat') LIMIT 1");
						if ($obj_bd1->numregistros == 0){
							$obj_bd1->bd_consultar("Select * from m09t_eli where (ced_pro='$usu_mat') LIMIT 1");
							if ($obj_bd1->numregistros == 0){
								$obj_bd1->bd_base($this->bdatos_pacad.($ano_mat-1));
								$obj_bd1->bd_consultar("Select * from m02t where (ced_pro='$usu_mat') LIMIT 1");
								if ($obj_bd1->numregistros == 0){
									$obj_bd1->bd_consultar("Select * from m02t_eli where (ced_pro='$usu_mat') LIMIT 1");
									if ($obj_bd1->numregistros == 0){
										$obj_bd1->bd_consultar("Select * from m09t where (ced_pro='$usu_mat') LIMIT 1");
										if ($obj_bd1->numregistros == 0){
											$obj_bd1->bd_consultar("Select * from m09t_eli where (ced_pro='$usu_mat') LIMIT 1");
										}
									}
								}
								$obj_bd1->bd_base($this->bdatos_pacad.$ano_mat);
							}
						}
					}
				}
				if ($obj_bd1->numregistros > 0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$nombre_profesor=$registro1['nom_pro']." ".$registro1['ape_pro'];
				}
				$obj_bd1->bd_base($this->bdatos_pacad.$ano_mat);

				$texto.="<li ";if($nombre_profesor!=""){$texto.="title='Matriculó ".$nombre_profesor."'";}$texto.="onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' title=''>
							<div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:3%'>{$i}</div>
							 <div id='col2' style='width:7%'>{$gru}</div>
							 <div id='col3' style='width:10%'>{$cod_est}</div>
							 <div id='col4' style='width:32%'>{$ape1}</div>
							 <div id='col5' style='width:30%'>{$nom1}</div>
							 <div id='col6' style='width:5%'>{$fol_mat}</div>";
				if($_SESSION['tip']=='0'){			 
					$texto.="<div id='col7' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;&quot;,&quot;$pag1&quot;,&quot;$codenc&quot;)'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/autoriza.png' width='20' height='20' title='Ver documentos de matrícula'></a></div>
							 <div id='col8' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;&quot;,&quot;$pag3&quot;,&quot;$codenc&quot;)'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/email.png' width='20' height='20' title='Solicitar documentos'></a></div>
							 <div id='col9' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag2&quot;,&quot;$codenc&quot;)'><img id='icono_listado".$fila."_2' style='visibility : hidden;' class='ocultar' src='img/eliminar.png' width='20' height='20' title='Eliminar registro'></a></div>";
				}
				$texto.="	</div>
						 </li>";
				$i+=1;
				$fila++;
				$fondo=!$fondo;
			}

		}
		$texto.="</ul>
				</div>		
		";
		return $texto;	
	}

	function secretaria_matriculas_listado_grupo_eliminar()
	{
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_lec'];

		$codenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$cod_est=$obj_fun->decrypt($codenc);

		$obj_bd = new data();
		$obj_bd->bd_base($this->bdatos_pacad.$ano_mat);
		$obj_bd->bd_consultar("Select * from m10t where (cod_est='$cod_est')");
		if ($obj_bd->numregistros > 0)
		{
			$condicion 	= "cod_est='$cod_est'";
			$valores	= "mat='', usu_mat=''";
			$obj_bd->bd_modificar_cond("m10t",$valores,$condicion);

			$condicion 	= "cod_est='$cod_est'";
			$valores	= "obl='1', rec='0', ced_mae='', fec_rec='0000-00-00', hor_rec='00:00:00'";
			$obj_bd->bd_modificar_cond("v31t",$valores,$condicion);

			$condicion 	= "cod_est='$cod_est'";
			$valores	= "pas_rea='3', cod_ver='', ace_paq='', ver_cod='', tom_fot='', fir_con=''";
			$obj_bd->bd_modificar_cond("m59t",$valores,$condicion);

			$texto='ELIMINACIÓN DE MATRÍCULA. \\n \\n La matrícula ha sido eliminada';
			$pag='secretaria_matriculas_listado';
			print "<script>alert('".$texto."')</script>";
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
		}
	}

	function secretaria_matriculas_listado_grupo_documentos_original()
	{
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_lec'];

		$codenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$cod_est=$obj_fun->decrypt($codenc);

		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd2 = new data();

		if($nue==1){
			$obj_bd->bd_base($this->bdatos_pacad.$ano_mat);
		}
		
		$obj_bd1->bd_base_gen();

		$obj_bd->bd_consultar("Select * from m10t where (cod_est='$cod_est')");
		if ($obj_bd->numregistros > 0){
			$j=0;
			$obj_bd1->bd_consultar("SELECT * FROM m32t where (env_vir='1') and (ins='') order by cod, des");
			if ($obj_bd1->numregistros > 0){
				$registro = $obj_bd->bd_extraer();
				$gru=$registro["gru"];
				$ape1=$registro["ape_est"];
				$nom1=$registro["nom_est"];
				$texto.="
				<div id='encabezado'><h2>DOCUMENTOS VIRTUALES PARA MATRÍCULAR</h2></div>
				<div id='formulario'>
					<input type='hidden' id='chknue' name='chknue' value='$nue'>
					<input type='hidden' id='cbogrupos' name='cbogrupos' value='$gru'>
					<input type='hidden' id='txtcod' name='txtcod' value='$cod_est'>
					<ul>
						<li>
							<label>Código:</label>
							<input type='text' readonly value='$cod_est'>
						</li>
						<li>
							<label>Nombre:</label>
							<input type='text' readonly value='".$ape1." ".$nom1."'>
						</li>
						<li>
							<label>Grupo:</label>
							<input type='text' readonly value='$gru'>
						</li>
					</ul>
				</div>
				<div id='encabezado'><h2> </h2></div>
				<div id='formulario'>
					<ul>
					";
				while ($j<$obj_bd1->numregistros){
					$registro1 = $obj_bd1->bd_extraer();
					$cod=$registro1["cod"];
					$des=$registro1["des"];
					$sig=$registro1["sig"];
					$obl=$registro1["obl"];
					$ins=$registro1["ins"];
					$env_vir=$registro1["env_vir"];
					$nom_vir=$registro1["nom_vir"];
					$req_adj=$registro1["req_adj"];
					$asi_est=$registro1["asi_est"];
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
					if($mostrar==true){
						$texto.="	<li>";
						
						$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/matricula/".$ano_mat."/";
					    $ficheros1  = scandir($carpeta);
					    $enlace_archivo="";
						foreach ($ficheros1 as $archivo){
							if(!is_dir($archivo)){
								$path = pathinfo($archivo);
								if($path['filename'] ==$nom_vir){
									$obj_bd2->bd_consultar("Select * from m34t where (cod_est='$cod_est') and (cod_doc='$cod')");
									if ($obj_bd2->numregistros > 0){
										$registro2 = $obj_bd2->bd_extraer();
									}
									$enlace_archivo="<div style='width: 20%; display: inline-block;'><a href='".$carpeta.$archivo."?".filemtime($carpeta.$archivo)."' target='_blank' style='font-size:1.5em;'><i class='fa fa-print fa-fw'></i> ".$path['filename']."</a></div>
													 <div style='width: 5%; display: inline-block;'>";if($registro2['rec']=='1'){$enlace_archivo.="<img src='img/chulito.png' height='10px'>";}else{$enlace_archivo.="<img src='img/mal.png' height='10px'>";}$enlace_archivo.="</div>";
									if($registro2['rec']!='1'){
										$enlace_archivo.="<div style='width: 70%; display: inline-block; font-size:1.1em;'>{$registro2['mot_no_rec']}</div>";
									}
								}
					   		}
						}
						$texto.=$enlace_archivo."
								    </li>";
					}
					$j++;
				}
			}
			$texto.="<li><br></li>";
			$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/responsable/";
			$ficheros1  = scandir($carpeta);
		    $enlace_archivo="";
			foreach ($ficheros1 as $archivo){
				if(!is_dir($archivo)){
					$path = pathinfo($archivo);
					if($path['filename']=='firma_responsable'){
						$texto.="	<li style='display:inline-block;'>
										<a class='bot_for' href='".$carpeta.$archivo."?".filemtime($carpeta.$archivo)."' target='_blank'><i class='fa fa-search fa-fw'></i>Ver Firma</a>
									</li>";
					}
				}
			}
			$texto.="</ul>
	    		</div>";
			return $texto;	
		}
	}

	function secretaria_matriculas_listado_grupo_documentos()
	{
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_lec'];

		$codenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$cod_est=$obj_fun->decrypt($codenc);

		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd2 = new data();

		$obj_bd1->bd_base_gen();
		$obj_bd2->bd_base_gen();

		$obj_bd->bd_consultar("Select * from m10t where (cod_est='$cod_est')","no");
		if ($obj_bd->numregistros > 0){
			
			$registro = $obj_bd->bd_extraer();
			$gru=$registro["gru"];
			$ape1=$registro["ape_est"];
			$nom1=$registro["nom_est"];
			$nue=$registro["nue"];
			$fec_ing=$registro["fec_ing"];
			$tip_doc=$registro["tip_doc"];
			$obj_bd1->bd_consultar("SELECT * FROM m25t where (cod='$tip_doc')","no");
			if ($obj_bd1->numregistros > 0){
				$reg_tip_doc = $obj_bd1->bd_extraer();
				$tip_doc = $reg_tip_doc['des'];
			}
			$fec_nac=$registro["fec_nac"];
			$texto.="
				<div id='encabezado'><h2>DOCUMENTOS VIRTUALES PARA MATRICULA</h2></div>
				<div id='formulario'>
					<input type='hidden' id='chknue' name='chknue' value='$nue'>
					<input type='hidden' id='cbogrupos' name='cbogrupos' value='$gru'>
					<input type='hidden' id='txtcod' name='txtcod' value='$cod_est'>
					<ul>
						<li style='display: inline-block; width: 32%'>
							<label>Código:</label>
							<input type='text' readonly value='$cod_est'>
						</li>
						<li style='display: inline-block; width: 42%'>
							<label>Nombre:</label>
							<input type='text' readonly value='".$ape1." ".$nom1."'>
						</li>
						<li style='display: inline-block; width: 22%'>
							<label>Grupo:</label>
							<input type='text' readonly value='$gru'>
						</li>
					</ul>
					<ul>
						<li style='display: inline-block; width: 32%'>
							<label>Tipo de Documento:</label>
							<input type='text' readonly value='$tip_doc'>
						</li>
						<li style='display: inline-block; width: 42%'>
							<label>Edad:</label>
							<input type='text' readonly value='".$obj_fun->tiempo_transcurrido($fec_nac,$fec)."'>
						</li>
						<li style='display: inline-block; width: 22%'>
							<label>Fecha de ingreso:</label>
							<input type='text' readonly value='$fec_ing'>
						</li>
					</ul>
				</div>";
			

			
			$obj_bd1->bd_consultar("SELECT * FROM m32t where (env_vir='1') and (ins='1') order by cod, des","no");
			if ($obj_bd1->numregistros > 0){
				$texto.="
				<div id='encabezado'><h2>Documentos de Admisión</h2></div>
				<div id='formulario'>
					<ul>";
				$j=0;
				while ($j<$obj_bd1->numregistros){
					$registro1 = $obj_bd1->bd_extraer();
					$cod=$registro1["cod"];
					$des=$registro1["des"];
					$sig=$registro1["sig"];
					$obl=$registro1["obl"];
					$ins=$registro1["ins"];
					$env_vir=$registro1["env_vir"];
					$nom_vir=$registro1["nom_vir"];
					$req_adj=$registro1["req_adj"];
					$texto.="	<li>";
					
					$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/inscripcion/";
				    $ficheros1  = scandir($carpeta);
				    $enlace_archivo="";
					foreach ($ficheros1 as $archivo){
						if(!is_dir($archivo)){
							$path = pathinfo($archivo);
							if($path['filename'] ==$nom_vir){
								$obj_bd2->bd_consultar("Select * from m33t where (cod_est='$cod_est') and (cod_doc='$cod')");
								if ($obj_bd2->numregistros > 0){
									$registro2 = $obj_bd2->bd_extraer();
								}
								$enlace_archivo="<div style='width: 20%; display: inline-block;'>
													<a href='".$carpeta.$archivo."?".filemtime($carpeta.$archivo)."' target='_blank' style='font-size:1.5em;'><i class='fa fa-print fa-fw'></i> ".$path['filename']."</a>
												 </div>
												 <div style='width: 5%; display: inline-block;'>";
												 if($registro2['rec']=='1'){
												 	$enlace_archivo.="<img src='img/chulito.png' height='10px'>";
												 }else{
												 	$enlace_archivo.="<img src='img/mal.png' height='10px'>";
												 }
												 $enlace_archivo.="
												 </div>";
								if($registro2['rec']!='1'){
									$enlace_archivo.="<div style='width: 70%; display: inline-block; font-size:1.1em;'>{$registro2['mot_no_rec']}</div>";
								}
								if(@is_array(getimagesize($carpeta.$archivo))){
								    $enlace_archivo.="<div id='portapdf' style='resize: vertical; overflow-y: scroll;'>
														<img src=".$carpeta.$archivo."?".filemtime($carpeta.$archivo)." width='100%'>
													  </div>";
								} else {
								    $enlace_archivo.="<div id='portapdf'>
														<object data=".$carpeta.$archivo."?".filemtime($carpeta.$archivo)." type='application/pdf' width='100%' height='100%'></object>
													</div>";
								}
							}
				   		}
					}
					$texto.=$enlace_archivo."
							    </li>";
					
					$j++;
				}
				$texto.="</ul>
    			</div>";
			}
			
			$obj_bd1->bd_consultar("SELECT * FROM m32t where (env_vir='1') and (ins='') order by cod, des");
			if ($obj_bd1->numregistros > 0){
				$texto.="
					<div id='encabezado'><h2>Documentos de Matrícula $ano_mat</h2></div>
					<div id='formulario'>
						<ul>";
				$j=0;
				while ($j<$obj_bd1->numregistros){
					$registro1 = $obj_bd1->bd_extraer();

					$cod=$registro1["cod"];
					$des=$registro1["des"];
					$sig=$registro1["sig"];
					$obl=$registro1["obl"];
					$ins=$registro1["ins"];
					$env_vir=$registro1["env_vir"];
					$nom_vir=$registro1["nom_vir"];
					$req_adj=$registro1["req_adj"];
					$asi_est=$registro1["asi_est"];
					$mostrar=true;
					if($asi_est=="1"){
						$mostrar=false;
						$sql="Select obl from v31t where (cod_doc='$cod') and (cod_est='$cod_est')";
						$obj_bd->bd_consultar("Select obl from v31t where (cod_doc='$cod') and (cod_est='$cod_est')");
						if ($obj_bd->numregistros > 0)
						{
							$registro2 = $obj_bd->bd_extraer();
							if($registro2['obl']==1){
								$mostrar=true;
							}
						}
					}
					if($mostrar==true){
						$texto.="	<li>";
						
						$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/matricula/".$ano_mat."/";
					    $ficheros1  = scandir($carpeta);
					    $enlace_archivo="";
						foreach ($ficheros1 as $archivo){
							if(!is_dir($archivo)){
								$path = pathinfo($archivo);
								if($path['filename'] ==$nom_vir){
									$obj_bd2->bd_consultar("Select * from m34t where (cod_est='$cod_est') and (cod_doc='$cod')");
									if ($obj_bd2->numregistros > 0){
										$registro2 = $obj_bd2->bd_extraer();
									}
									$enlace_archivo="<div style='width: 20%; display: inline-block;'>
														<a href='".$carpeta.$archivo."?".filemtime($carpeta.$archivo)."' target='_blank' style='font-size:1.5em;'><i class='fa fa-print fa-fw'></i> ".$path['filename']."</a>
													 </div>
													 <div style='width: 5%; display: inline-block;'>";
													 /*if($registro2['rec']=='1'){
													 	$enlace_archivo.="<img src='img/chulito.png' height='10px'>";
													 }else{
													 	$enlace_archivo.="<img src='img/mal.png' height='10px'>";
													 }*/
													 $enlace_archivo.="
													 </div>";
									if($registro2['rec']!='1'){
										$enlace_archivo.="<div style='width: 70%; display: inline-block; font-size:1.1em;'>{$registro2['mot_no_rec']}</div>";
									}
									if(@is_array(getimagesize($carpeta.$archivo))){
									    $enlace_archivo.="<div id='portapdf' style='resize: vertical; overflow-y: scroll;'>
															<img src=".$carpeta.$archivo."?".filemtime($carpeta.$archivo)." width='100%'>
														  </div>";
									} else {
									    $enlace_archivo.="<div id='portapdf'>
															<object data=".$carpeta.$archivo."?".filemtime($carpeta.$archivo)." type='application/pdf' width='100%' height='100%'></object>
														</div>";
									}
								}
					   		}
						}
						$texto.=$enlace_archivo."
								    </li>";
					}
					$j++;
				}
				$texto.="<li><br></li>";
				$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/responsable/";
				$ficheros1  = scandir($carpeta);
			    $enlace_archivo="";
				foreach ($ficheros1 as $archivo){
					if(!is_dir($archivo)){
						$path = pathinfo($archivo);
						if($path['filename']=='firma_responsable'){
							$texto.="	<li style='display:inline-block;'>
											<a class='bot_for' href='".$carpeta.$archivo."?".filemtime($carpeta.$archivo)."' target='_blank'><i class='fa fa-search fa-fw'></i>Ver Firma</a>
										</li>";
						}
					}
				}
				$texto.="</ul>
		    		</div>";
			}
			return $texto;	
		}
	}

	function secretaria_matriculas_listado_grupo_solicitar(){
		$obj_fun= new functions();
		@session_start();
		$usu 		=$_SESSION['ced_pro'];
		$ano_mat	=$_SESSION['ano_mat'];

		$codenc=$_REQUEST['c'];
		$cod_est=$obj_fun->decrypt($codenc);

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		
		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();
		$obj_bd2 = new data();
		
		$obj_bd->bd_consultar("Select * from m10t where (cod_est='$cod_est')");
		if ($obj_bd->numregistros > 0){
			$registro=$obj_bd->bd_extraer();
			$nom_est = $registro['nom_est'];
			$ape_est = $registro['ape_est'];

			$mat=$registro['mat'];
			$niv=$registro['niv'];
			$nuevo = $registro['nue'];
			$tip_doc=$registro['tip_doc'];
			$edad=$obj_fun->tiempo_transcurrido($registro['fec_nac'],$fec,"NA");

			$reg_pad = "";
			$obj_bd->bd_consultar("Select * from m12t where (cod_est='$cod_est')");
			if ($obj_bd->numregistros > 0)
			{
				$registro2 = $obj_bd->bd_extraer();
				$reg_pad = $registro2['reg_pad'];
			}

			$reg_mad = "";
			$obj_bd->bd_consultar("Select * from m13t where (cod_est='$cod_est')");
			if ($obj_bd->numregistros > 0)
			{
				$registro2 = $obj_bd->bd_extraer();
				$reg_mad = $registro2['reg_pad'];
			}

			$obj_bd1->bd_consultar("Select * from m27t where (niv='$niv')");
			if ($obj_bd1->numregistros > 0){
				$r_niv = $obj_bd1->bd_extraer();
				$val_niv = $r_niv['val'];
			}			
			/**** AQUÍ VAN LOS DOCUMENTOS *****/
			$texto="";
			$pag=$obj_fun->encrypt('secretaria_matriculas_listado_grupo_solicitar_enviar');

			$per_mat=1;
			$j=0;
			$obj_bd1->bd_consultar("SELECT * FROM m32t where ((gra_min<='$val_niv') and (gra_max>='$val_niv')) order by cod, des");
			if ($obj_bd1->numregistros > 0){
				$texto="
				<form action='page.php?p=$pag' method='post' name='frmdoc_mat' enctype='multipart/form-data'>";		
				$texto.="<div id='encabezado'><h2>DOCUMENTOS PARA NOTIFICACIÓN $cod_est - $nom_est $ape_est</h2></div>
						<div id='formulario' style='width:80%; display:inline-block;'>
							<input type='hidden' id='txtfec_act' name='txtfec_act' value='$fec'>
							<input type='hidden' id='txtcod' name='txtcod' value='$cod_est'>
							<ul>";
				while ($j<$obj_bd1->numregistros){
					$registro1 = $obj_bd1->bd_extraer();
					$cod=$registro1["cod"];
					$des=$registro1["des"];
					$sig=$registro1["sig"];
					$obl=$registro1["obl"];
					$ins=$registro1["ins"];
					$env_vir=$registro1["env_vir"];
					$nom_vir=$registro1["nom_vir"];
					$req_adj=$registro1["req_adj"];
					$asi_est=$registro1["asi_est"];
					$ins_dil=$registro1["ins_dil"];
					$act_eco_pri=$registro1["act_eco_pri"];
					$ver_pad=$registro1["ver_pad"];

					$requerido="required";
					if($req_adj==""){
						$requerido = "";
					}

					$mostrar=true;
					if($asi_est=="1"){
						$mostrar=false;
						$obj_bd->bd_consultar("Select obl from v31t where (cod_doc='$cod') and (cod_est='$cod_est')");
						if ($obj_bd->numregistros > 0)
						{
							$registro2 = $obj_bd->bd_extraer();
							if($registro2['obl']==1){
								$mostrar=true;
							}
						}
					}
					if($act_eco_pri!=0){
						$mostrar=false;
						$obj_bd->bd_consultar("Select act_eco_pri from m11t where (cod_est='$cod_est')","no");
						if ($obj_bd->numregistros > 0)
						{
							$registro2 = $obj_bd->bd_extraer();
							$ema = $registro2['cor'];
							if($registro2['act_eco_pri']==($act_eco_pri-1)){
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
						$texto.="	<li style='padding: 0.5em;'>";
						if($registro1['ins']=='1'){
							$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/inscripcion/";						
						}else{
							$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/matricula/".$ano_mat."/";						
						}
						
					    $ficheros1  = scandir($carpeta);
					    $enlace_archivo="";
						foreach ($ficheros1 as $archivo){
							if(!is_dir($archivo)){
								$path = pathinfo($archivo);
								if($path['filename'] ==$nom_vir){
									$enlace_archivo="
										<div style='width: 10%; display: inline-block;'>";
									if($ins_dil!=""){
										$enlace_archivo.="<button type='button' id='btnayuda_".$j."' name='btnayuda_".$j."' class='bot_for' title='Haga click para ver una pequeña ayuda' onclick='alert(&quot;".$ins_dil."&quot;);'>Ayuda?</button>";
									}
									$enlace_archivo.=" 
										</div>";
									$enlace_archivo.="
										<div style='width: 30%; display: inline-block;'>
											<a href='".$carpeta.$archivo."?".filemtime($carpeta.$archivo)."' target='_blank' style='font-size:1.5em;'>
												<i class='fa fa-print fa-fw'></i> ".$path['filename']."
											</a>
										</div>
										<div style='width: 5%; display: inline-block;'>
											<input style='width: 5%;' type='checkbox' name='chknom_arc_".$j."' id='chknom_arc_".$j."' value='1' onChange='verificar_solicitar_documento(&quot;$j&quot;)'><label for='chknom_arc_".$j."' id='lblchknom_arc_".$j."' title='Active la casilla si desea SOLICITAR el envío del documento'><span></span></label>
										</div>
										<input type='text' style='display: none;' name='txtobs_".$j."' id='txtobs_".$j."' value='' placeholder='Observación' title='Observación'>";
								}
					   		}
						}
						if($enlace_archivo==""){
							$texto.="<div style='width: 10%; display: inline-block;'>";
									if($ins_dil!=""){
										$texto.="<button type='button' id='btnayuda_".$j."' name='btnayuda_".$j."' class='bot_for' title='Haga click para ver una pequeña ayuda' onclick='alert(&quot;".$ins_dil."&quot;);'>Ayuda?</button>";
									}
							$texto.="
									</div>
									<div style='width: 30%; display: inline-block; font-size: 1.2em; padding:5px;'>$des</div>
									<div style='width: 5%; display: inline-block;'>
										<input style='width: 5%;' type='checkbox' name='chknom_arc_".$j."' id='chknom_arc_".$j."' value='1' onChange='verificar_solicitar_documento(&quot;$j&quot;)'><label for='chknom_arc_".$j."' id='lblchknom_arc_".$j."' title='Active la casilla si desea SOLICITAR el envío del documento'><span></span></label>
									</div>
									<input type='text' style='display: none;' name='txtobs_".$j."' id='txtobs_".$j."' value='' placeholder='Observación' title='Observación'>";
						}
						$texto.=$enlace_archivo."
								    </li>";
					}
					$j++;
				}
			}
			if($j!=0){
				$texto.="	<li><br></li>
							<input type='hidden' id='txtcan_doc_vir' name='txtcan_doc_vir' value='$j'>";
			}
			if($texto!=""){
				if($per_mat==1){
	   				$texto.="
	   						<li>
	   							<label for='txtfec_ent'>Fecha límite de entrega:</label>
	   							<input type='date' id='txtfec_ent' name='txtfec_ent' required>
	   						</li>
	   						<li style='display:inline-block;'>
								<button type='button' class='bot_for' id='btnenviar' name='btnenviar' onclick='enviar_solicitar_documentos(this.id)' style='width: 300px;'><i class='far fa-paper-plane'></i> Enviar Correo</button>
							</li>";
				}
				$texto.="</ul>
					</div>
					<div style='width:18%; display:inline-block;vertical-align:top; background:#e1e4d7;border:1px solid #555;box-shadow: 0 0 3px #aaa;'>
						<img src='img/requerimientos.png' alt='!' width='30%' style='vertical-align:top;'/>
						<p style='width: 65%; display:inline-block; color:#000000;text-align:justify;font-size:0.8em;'>
						Si va a revisar un documento que ya debería tener correciones, tenga en cuenta que su navegador guarda una copia en su equipo, por esta razón debe abrirlo y luego recargar con F5.	
						</p>
					</div>
			    </form>
		    	";
				return $texto;
			}		
		}else{
			$texto="ADVERTENCIA!!. \\n \\n El estudiante no se encontró";
			print "<script>alert('".$texto."')</script>";
			$pag1='secretaria_matriculas_listado_grupo';
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag1)."'</script>";
		}
		
	}

	function secretaria_matriculas_listado_grupo_solicitar_enviar(){
		$obj_fun= new functions();
		@session_start();
		$usu 		=$_SESSION['ced_pro'];
		$ano_mat	=$_SESSION['ano_mat'];

		$cod_est=$_POST['txtcod'];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		
		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();
		$obj_bd2 = new data();

		$cod_doc="";
		$des_doc="";
		$obs_doc="";

		$obj_bd->bd_consultar("Select * from m10t where (cod_est='$cod_est')");
		if ($obj_bd->numregistros > 0){
			$registro=$obj_bd->bd_extraer();
			$nom_est = $registro['nom_est'];
			$ape_est = $registro['ape_est'];
			$gruenc =$obj_fun->encrypt($registro['gru']);

			$mat=$registro['mat'];
			$niv=$registro['niv'];
			$nuevo = $registro['nue'];
			$tip_doc=$registro['tip_doc'];
			$edad=$obj_fun->tiempo_transcurrido($registro['fec_nac'],$fec,"NA");

			$reg_pad = "";
			$cor_pad = "";
			$obj_bd->bd_consultar("Select * from m12t where (cod_est='$cod_est')");
			if ($obj_bd->numregistros > 0)
			{
				$registro2 = $obj_bd->bd_extraer();
				$reg_pad = $registro2['reg_pad'];
				if($reg_pad!='N'){
					$cor_pad = $registro2['cor'];
				}
			}

			$reg_mad = "";
			$cor_mad = "";
			$obj_bd->bd_consultar("Select * from m13t where (cod_est='$cod_est')");
			if ($obj_bd->numregistros > 0)
			{
				$registro2 = $obj_bd->bd_extraer();
				$reg_mad = $registro2['reg_pad'];
				if($reg_mad!='N'){
					$cor_mad = $registro2['cor'];
				}
			}

			$obj_bd1->bd_consultar("Select * from m27t where (niv='$niv')");
			if ($obj_bd1->numregistros > 0){
				$r_niv = $obj_bd1->bd_extraer();
				$val_niv = $r_niv['val'];
			}			
			/**** AQUÍ VAN LOS DOCUMENTOS *****/
			$texto="";
			$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'' /><br><br>";
			$mensaje .= "Estimados padres de familia y/o acudientes del estudiante $nom_est $ape_est, <br><br>";
			$mensaje .= "Desde la secretaria académica se está realizando una revisión y actualización de la documentación que se tiene en las carpetas de los estudiantes, encontrándose que a la fecha no se cuenta con la siguiente documentación:<br><br>";
			$per_mat=1;
			$j=0;
			$obj_bd1->bd_consultar("SELECT * FROM m32t where ((gra_min<='$val_niv') and (gra_max>='$val_niv')) order by cod, des");
			if ($obj_bd1->numregistros > 0){
				while ($j<$obj_bd1->numregistros){
					$registro1 = $obj_bd1->bd_extraer();
					$cod=$registro1["cod"];
					$des=$registro1["des"];
					$sig=$registro1["sig"];
					$obl=$registro1["obl"];
					$ins=$registro1["ins"];
					$env_vir=$registro1["env_vir"];
					$nom_vir=$registro1["nom_vir"];
					$req_adj=$registro1["req_adj"];
					$asi_est=$registro1["asi_est"];
					$ins_dil=$registro1["ins_dil"];
					$act_eco_pri=$registro1["act_eco_pri"];
					$ver_pad=$registro1["ver_pad"];

					$requerido="required";
					if($req_adj==""){
						$requerido = "";
					}

					$mostrar=true;
					if($asi_est=="1"){
						$mostrar=false;
						$obj_bd->bd_consultar("Select obl from v31t where (cod_doc='$cod') and (cod_est='$cod_est')");
						if ($obj_bd->numregistros > 0)
						{
							$registro2 = $obj_bd->bd_extraer();
							if($registro2['obl']==1){
								$mostrar=true;
							}
						}
					}
					if($act_eco_pri!=0){
						$mostrar=false;
						$obj_bd->bd_consultar("Select act_eco_pri from m11t where (cod_est='$cod_est')","no");
						if ($obj_bd->numregistros > 0)
						{
							$registro2 = $obj_bd->bd_extraer();
							$ema = $registro2['cor'];
							if($registro2['act_eco_pri']==($act_eco_pri-1)){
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
						$chknom_arc = $_POST['chknom_arc_'.$j];
						if($chknom_arc=='1'){
							$cod_doc.=$cod.";";
							$des_doc.=$des.";";
							$txtobs = $_POST['txtobs_'.$j];
							$txtobs = str_replace(";",",",$txtobs);
							$obs_doc.=$txtobs.";";

							if($txtobs!=""){
								$mensaje .= $des.". Observación:".$txtobs."<br>";
							}else{
								$mensaje .= $des."<br>";
							}
						}
					}

					$j++;
				}
			}
			$fec_ent = $_POST['txtfec_ent'];

			$campos="cod_est, cod_doc, des_doc, obs_doc, fec_ent, usu, fec_cre, hor_cre";
			$valores="'$cod_est', '$cod_doc', '$des_doc', '$obs_doc', '$fec_ent', '$usu', '$fec', '$hor'";
			$obj_bd2->bd_insertar('v53t',$campos,$valores);

			
			$mensaje .= "<br><br>";			
			$mensaje .= "Con el fin de dar cumplimiento a los requisitos de la Secretaría de Educación, le solicitamos hacer entrega de dicha documentación en la secretaria académica.<br><br>";
			$mensaje .= "Fecha límite de entrega:".$fec_ent."<br><br>Agradecemos su colaboración.<br><br>";
			

			$asunto = 'Solicitud de Documentos';

			if($cor_pad!=""){
				$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje);
			}				
			if($cor_mad!=""){
				$enviado=$obj_fun->enviar_email($cor_mad,$asunto,$mensaje);
			}				
			$enviado=$obj_fun->enviar_email($_SESSION['ema'],$asunto,$mensaje);
		}
		
		$texto="CORREO ENVIADO!!. \\n \\n El Correo se ha enviado con éxito";
		print "<script>alert('".$texto."')</script>";
		$pag='secretaria_matriculas_listado_grupo';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."&c=".$gruenc."'</script>";
	}

	function secretaria_matriculas_matricular($portal){
		@session_start();
		$usu=$_SESSION['ced_pro'];

		$cp='';
		if($_REQUEST['cp']){
			$cp=$_REQUEST['cp'];
		}
		$obj_fun = new functions();
		$pag=$obj_fun->encrypt($portal.'_matriculas_matricular_documentos');
		$texto="<div id='encabezado'><h2>MATRÍCULAR</h2></div>
				<div id='formulario'>
					<form action='page.php?p=$pag' method='post' name='frm'>
						<ul>";
		if($_SESSION['ano_lec']!=$_SESSION['ano_mat']){
			$texto.="		<li id='rec_gru'>
								<p style='width:100%; height:25px; border:0.1em solid #000000; background-color: #FFFF71; font-size: 1.5em;text-align: center;'> Apreciado colaborador, ya han iniciado las matrículas para el año ".$_SESSION['ano_mat'].", por favor cambie de año lectivo.</p>
							</li>
							<li><br></li>";
		}else{
			$obj_bd = new data();
			$ano_ant = $_SESSION['ano_lec']-1;
			$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano_ant);
			$obj_bd->bd_consultar("Select cod_est from m10t LIMIT 1");
			if($obj_bd->numregistros>0){
				$texto.="	<li id='rec_gru'>
								<p style='width:100%; height:25px; border:0.1em solid #000000; background-color: #FFFF71; font-size: 1.5em;text-align: center;'> Para Matricular un estudiante Antiguo seleccione el grupo en el cual se encontraba en el año ".($_SESSION['ano_lec']-1)."</p>
							</li>";
			}
			$texto.="		<li><br></li>
							<li>
							    <label for='cbogrupos'>Grupo:</label>";
								$obj_bd = new data ();
								$sec="";
								if($_SESSION['cargo']!="Secretaría Académica"){
									$obj_bd->bd_consultar("Select * from v64t where (ced_pro='$usu')");
									if ($obj_bd->numregistros > 0){
										$registro = $obj_bd->bd_extraer();
										$sec = $registro['sec'];
										$niv = $registro['niv'];
										$gru = $registro['gru'];

										if($gru!='-99'){
											$condicion = "where (gru='".$gru."')";
										}else{
											if($niv!='-99'){
												$condicion = "where (niv='".$niv."')";
											}else{
												switch ($sec) {
													case '0':
														$condicion = "where (niv<=0)";
														break;
													case '1':
														$condicion = "where (niv<=5)";
														break;
													case '2':
														$condicion = "where (niv>=1) and (niv<=5)";
														break;
													case '3':
														$condicion = "where (niv>=6)";
														break;
													case '4':
														$condicion = "where (niv>=1)";
														break;
													case '5':
														$condicion = "";
														break;
													case '6':
														$condicion = "where (niv<=2)";
														break;
													case '7':
														$condicion = "where (niv>=3) and (niv<=5)";
														break;
													case '8':
														$condicion = "where (niv>=6) and (niv<=8)";
														break;
													case '9':
														$condicion = "where (niv>=9) and (niv<=11)";
														break;	
												}
											}
										}
									}else{
										return;
									}
								}
								$obj_bd->bd_consultar("Select gru, niv from m03t ".$condicion." order by CAST(niv AS SIGNED), gru");
								if ($obj_bd->numregistros > 0){
									$texto.="<select name='cbogrupos' id='cbogrupos' required>";
									if ($obj_bd->numregistros >1){			
										$texto.="<option value=''>Seleccione un grupo...</option>";
									}
									$i=1;
									while ($i<=$obj_bd->numregistros){
										$registro = $obj_bd->bd_extraer();		  
										$gru=$registro["gru"];
										$texto.="<option value='$gru'";if($gru==$cp){$texto.=" selected";}$texto.=">$gru</option>";
										$i=$i+1;
									}
								}
								else{
									$texto.= "<select disabled='disabled' name='cbogrupos' id='cbogrupos'>";		
									$texto.= "<option value='0'>No hay grupos...</option>";
								}
								$texto.="</select>
							</li>
	   						<li><br></li>
							<li>
								<label for='txtcod'>Código:</label>
							    <input type='text' id='txtcod' name='txtcod' title='Código del estudiante' required autofocus autocomplete='off'/>
							</li>
	   						<li><br></li>
	   						<li>
								<button type='submit' id='btnenviar' class='bot_for' title=''>Aceptar</button>
							</li>";
		}
		$texto.="  		</ul>
			    	</form>
		    	</div>";
		
		return $texto;
	}

	function secretaria_matriculas_matricular_documentos($portal){
		$obj_fun= new functions();
		@session_start();
		$usu 		=$_SESSION['ced_pro'];

		$ano_mat	=$_SESSION['ano_mat'];
		$nue 		=trim($_POST['chknue']);
		$gru 		=trim($_POST['cbogrupos']);
		$cod_est 	=trim($_POST['txtcod']);
		$codenc = $obj_fun->encrypt($cod_est);

		$mat_gru=explode("-",$gru);
		$nivel=$mat_gru[0];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_bd = new data();
		if($nue==1){
			$obj_bd->bd_base($this->bdatos_pacad.$ano_mat);
		}
		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();

		$obj_bd2 = new data();

		$obj_bd_ano_ant = new data();
		$obj_bd_ano_ant->bd_base($obj_bd_ano_ant->bdatos_pacad.($ano_mat-1));
		
		$obj_bd->bd_consultar("Select * from m10t where (cod_est='$cod_est')");
		if ($obj_bd->numregistros > 0){
			$registro=$obj_bd->bd_extraer();
			$nue=$registro['nue'];

			if($nue==''){
				$ano_ant = $ano_mat-1;
				$obj_bd->bd_base($this->bdatos_pacad.$ano_ant);
				$obj_bd->bd_consultar("Select cod_est from m10t LIMIT 1");
				if ($obj_bd->numregistros > 0){
					$obj_bd->bd_consultar("Select * from m10t where (cod_est='$cod_est') and (gru='$gru')");
					if ($obj_bd->numregistros == 0){
						goto secretaria_matriculas_matricular_documentos_grupo_errado;
					}
				}else{
					$obj_bd->bd_base($this->bdatos_pacad.$ano_mat);
					$obj_bd->bd_consultar("Select * from m10t where (cod_est='$cod_est') and (gru='$gru')");
					if ($obj_bd->numregistros == 0){
						goto secretaria_matriculas_matricular_documentos_grupo_errado;
					}
				}
			}else{
				$obj_bd->bd_base($this->bdatos_pacad.$ano_mat);
				$obj_bd->bd_consultar("Select * from m10t where (cod_est='$cod_est') and (gru='$gru')");
				if ($obj_bd->numregistros == 0){
					goto secretaria_matriculas_matricular_documentos_grupo_errado;
				}
			}

			$obj_bd = new data();
			$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano_mat);
			$obj_bd->bd_consultar("Select * from m10t where (cod_est='$cod_est')");
			if ($obj_bd->numregistros > 0){
				$registro=$obj_bd->bd_extraer();
				$adm=$registro['adm'];

				if(($registro['nue']=='1')&&($_SESSION['obl_adm_mat']==1)&&($adm!='1')){
					$texto="ADVERTENCIA!!. \\n \\n El estudiante aún No ha sido Admitido";
					print "<script>alert('".$texto."')</script>";
					$pag1=$portal.'_matriculas_matricular';
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag1)."'</script>";
				}else{
					$mat=$registro['mat'];
					if($mat=='1'){
						$texto="ADVERTENCIA!!. \\n \\n El estudiante ya se encontraba matriculado";
						print "<script>alert('".$texto."')</script>";
						$pag1=$portal.'_matriculas_matricular';
						print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag1)."'</script>";
					}else{
						$obj_bd3 = new data();
						$obj_bd3->bd_base($obj_bd3->bdatos_car);
						$sql="Select * from v01t where (cp0='M') and (cp1='".$cod_est."') and (cp4='".$ano_mat."')";
						$obj_bd3->bd_consultar($sql);
						if ($obj_bd3->numregistros==0){
							$texto="ADVERTENCIA!!. \\n \\n Aún no se ha generado la cartera de matrícula de este estudiante.\\n \\n Favor acercarse a Tesorería.";
							print "<script>alert('".$texto."')</script>";
							$pag1=$portal.'_matriculas_matricular';
							print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag1)."'</script>";
						}else{
							$reg_v01t = $obj_bd3->bd_extraer();
							if(($reg_v01t['cp10']!='0')||($reg_v01t['cp16']!='0')){
								$texto="ADVERTENCIA!!. \\n \\n Aún no se registra el pago total de la matrícula de este estudiante.\\n \\n Favor acercarse a Tesorería.";
								print "<script>alert('".$texto."')</script>";
								$pag1=$portal.'_matriculas_matricular';
								print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag1)."'</script>";
							}else{
								$obj_bd->bd_consultar("Select * from m59t where (cod_est='$cod_est') and (fir_con='1')");
								if ($obj_bd->numregistros == 0){
									$texto="ADVERTENCIA!!. \\n \\n El responsable de pagos aún no ha firmado los documentos";
									print "<script>alert('".$texto."')</script>";
									$pag1=$portal.'_matriculas_matricular';
									print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag1)."'</script>";

								}else{
									/**** AQUÍ VAN LOS DOCUMENTOS *****/
									$ape1=$registro["ape_est"];
									$nom1=$registro["nom_est"];
									$niv=$registro['niv'];
									$nuevo = $registro['nue'];
									$tip_doc=$registro['tip_doc'];
									$edad=$obj_fun->tiempo_transcurrido($registro['fec_nac'],$fec,"NA");
									$gra_ant=$registro['gra_ant'];
									switch ($gra_ant) {
										case 'Caminadores':
											$niv_ant = "C";
											break;
										case 'Párvulos':
											$niv_ant = "P";
											break;
										case 'Pre-Jardín':
											$niv_ant = "PJ";
											break;
										case 'Jardín':
											$niv_ant = "J";
											break;
										case 'Transición':
											$niv_ant = "T";
											break;	
										default:
											$niv_ant = $gra_ant;
											break;
									}

									$ced_res_pag = "";
									$nombre_cedula_responsable = "";
									$obj_bd->bd_consultar("Select * from m11t where (cod_est='$cod_est')");
									if ($obj_bd->numregistros > 0)
									{
										$registro2 = $obj_bd->bd_extraer();
										$ced_res_pag = $registro2['ced'];
										$nombre_cedula_responsable = ($registro2['nom1']);
										$nombre_cedula_responsable .= $registro2['nom2']!='' ? ' '.($registro2['nom2']) : '';
										$nombre_cedula_responsable .= ' '.($registro2['ape1']);
										$nombre_cedula_responsable .= $registro2['ape2']!='' ? ' '.($registro2['ape2']) : '';
									}

									$reg_pad = "";
									$obj_bd->bd_consultar("Select * from m12t where (cod_est='$cod_est')");
									if ($obj_bd->numregistros > 0)
									{
										$registro2 = $obj_bd->bd_extraer();
										$reg_pad = $registro2['reg_pad'];
									}

									$reg_mad = "";
									$obj_bd->bd_consultar("Select * from m13t where (cod_est='$cod_est')");
									if ($obj_bd->numregistros > 0)
									{
										$registro2 = $obj_bd->bd_extraer();
										$reg_mad = $registro2['reg_pad'];
									}

									$obj_bd1->bd_consultar("Select * from m27t where (niv='$niv')");
									if ($obj_bd1->numregistros > 0){
										$r_niv = $obj_bd1->bd_extraer();
										$val_niv = $r_niv['val'];
									}
									$texto="";
									$pag=$obj_fun->encrypt($portal.'_matriculas_matricular_guardar');
									$pag2=$obj_fun->encrypt($portal.'_matriculas_matricular_eliminar_documento');

									$per_mat=1;
									$i=0;
									$imp_enc=0;
									$obj_bd->bd_consultar("SELECT *  FROM v31t where (cod_est='$cod_est') and (obl='1') and (env_vir='') order by cod_doc");
									if ($obj_bd->numregistros > 0){	
										while ($i<$obj_bd->numregistros){
											$registro = $obj_bd->bd_extraer();
											$cod_doc=$registro["cod_doc"];
											
											$obj_bd1->bd_consultar("SELECT * FROM m32t where (cod='$cod_doc')");
											if ($obj_bd1->numregistros > 0){
												if($imp_enc==0){
													$texto="
													<form action='page.php?p=$pag' method='post' name='frmdoc_mat' enctype='multipart/form-data'>
														<div id='encabezado'><h2>DOCUMENTOS PRESENCIALES PARA MATRÍCULA $cod_est $ape1 $nom1</h2></div>
														<div id='formulario'>
															<input type='hidden' id='chknue' name='chknue' value='$nue'>
															<input type='hidden' id='cbogrupos' name='cbogrupos' value='$gru'>
															<input type='hidden' id='txtcod' name='txtcod' value='$cod_est'>
															<ul>";
													$imp_enc=1;
												}
												$registro1 = $obj_bd1->bd_extraer();
												$des=$registro1["des"];
												$obl=$registro1["obl"];
												if($obl=='1'){
													if($_SESSION['categoria']=='empleados'){
														if($_SESSION['tip']=='0'){
															$texto.="		
															<li>
																<label for='txtdes".$i."'>$des:</label>
															    <input type='checkbox' id='txtdes".$i."' name='txtdes".$i."' title='Active esta casilla si recibe el documento' value='1'/><label for='txtdes".$i."' id='lbltxtdes".$i."' title='Active esta casilla si recibe el documento'><span></span></label>
															</li>";
														}else{
															$per_mat=0;
															$texto.="		
																	<li>
																		<label for='txtdes".$i."'>$des:</label>
																	    <input type='text' id='txtdes".$i."' name='txtdes".$i."' title='Descripción del documento' value='ENTREGAR EN SECRETARÍA ACADÉMICA' readonly/>
																	</li>";
														}
													}else{
														$per_mat=0;
														$texto.="		
																<li>
																	<label for='txtdes".$i."'>$des:</label>
																    <input type='text' id='txtdes".$i."' name='txtdes".$i."' title='Descripción del documento' value='ENTREGAR EN SECRETARÍA ACADÉMICA' readonly/>
																</li>";
													}
												}else{
													$texto.="		
															<li>
																<label for='txtdes".$i."'>$des:</label>
															    <input type='checkbox' id='txtdes".$i."' name='txtdes".$i."' title='Active esta casilla si recibe el documento' value='1'/><label for='txtdes".$i."' id='lbltxtdes".$i."' title='Active esta casilla si recibe el documento'><span></span></label>
															</li>";
													
												}
											}
											$i++;
										}
									}
									$obj_bd2->bd_consultar("SELECT * FROM v20t where ((cod_est='$cod_est') and ((ra='1') or (rc='1') or (re='1') or (rf='1'))) LIMIT 1");
									if ($obj_bd2->numregistros == 0){
										$obj_bd2->bd_consultar("SELECT * FROM v18t where ((cod_est='$cod_est') and ((ra='1') or (rc='1') or (re='1') or (rf='1'))) LIMIT 1");
									}
									if ($obj_bd2->numregistros > 0){
										if ($imp_enc == 0){
											$texto="
											<form action='page.php?p=$pag' method='post' name='frmdoc_mat' enctype='multipart/form-data'>
												<div id='encabezado'><h2>DOCUMENTOS PRESENCIALES PARA MATRÍCULA $cod_est  $ape1 $nom1</h2></div>
												<div id='formulario'>
													<input type='hidden' id='chknue' name='chknue' value='$nue'>
													<input type='hidden' id='cbogrupos' name='cbogrupos' value='$gru'>
													<input type='hidden' id='txtcod' name='txtcod' value='$cod_est'>
													<ul>";
											$imp_enc=1;
										}
										$registro2 = $obj_bd2->bd_extraer();
										$ra=$registro2["ra"];				
										if($ra=='1'){
											$texto.="	<li>
															<label for='txtdes".$i."'>Requerimiento Académico:</label>
														    <input type='checkbox' id='txtdes".$i."' name='txtdes".$i."' title='Active esta casilla si recibe el documento' value='1'/><label for='txtdes".$i."' id='lbltxtdes".$i."' title='Active esta casilla si recibe el documento'><span></span></label>
														</li>";
											$i++;
										}
										$rc=$registro2["rc"];				
										if($rc=='1'){
											$texto.="	<li>
															<label for='txtdes".$i."'>Requerimiento de Convivencia:</label>
														    <input type='checkbox' id='txtdes".$i."' name='txtdes".$i."' title='Active esta casilla si recibe el documento' value='1'/><label for='txtdes".$i."' id='lbltxtdes".$i."' title='Active esta casilla si recibe el documento'><span></span></label>
														</li>";
											$i++;
										}
										$re=$registro2["re"];				
										if($re=='1'){
											$texto.="	<li>
															<label for='txtdes".$i."'>Requerimiento Especial:</label>
														    <input type='checkbox' id='txtdes".$i."' name='txtdes".$i."' title='Active esta casilla si recibe el documento' value='1'/><label for='txtdes".$i."' id='lbltxtdes".$i."' title='Active esta casilla si recibe el documento'><span></span></label>
														</li>";
											$i++;
										}
										$rf=$registro2["rf"];				
										if($rf=='1'){
											$texto.="	<li>
															<label for='txtdes".$i."'>Requerimiento Familiar:</label>
														    <input type='checkbox' id='txtdes".$i."' name='txtdes".$i."' title='Active esta casilla si recibe el documento' value='1'/><label for='txtdes".$i."' id='lbltxtdes".$i."' title='Active esta casilla si recibe el documento'><span></span></label>
														</li>";
											$i++;
										}
									}
									$j=0;
									if($nuevo==""){
										//Antiguos 
										$obj_bd1->bd_consultar("SELECT * FROM m32t where (est='1') and (env_vir='1') and (ins='') and (nue='') and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) order by cod, des");			
									}else{
										//nuevos
										if($_SESSION['doc_ins']==""){
											//Si no se envían documentos en la inscripción
											$obj_bd1->bd_consultar("SELECT * FROM m32t where (est='1') and (env_vir='1') and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) order by ins DESC, cod, des");
										}else{
											//si se envían documentos en la inscripción
											$obj_bd1->bd_consultar("SELECT * FROM m32t where (est='1') and (env_vir='1') and (ins='') and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) order by cod, des");
										}
									}
									
									if ($obj_bd1->numregistros > 0){
										if($imp_enc==1){
											$texto.="</ul>
												</div>";
										}else{
											$texto="
												<form action='page.php?p=$pag' method='post' name='frmdoc_mat' enctype='multipart/form-data'>";
										}		
										$texto.="<div id='encabezado'><h2>DOCUMENTOS VIRTUALES PARA MATRÍCULA: $cod_est  $ape1 $nom1</h2></div>
												<div id='formulario' style='width:80%; display:inline-block;'>
													<input type='hidden' id='chknue' name='chknue' value='$nue'>
													<input type='hidden' id='cbogrupos' name='cbogrupos' value='$gru'>
													<input type='hidden' id='txtcod' name='txtcod' value='$cod_est'>
													<ul>";
										while ($j<$obj_bd1->numregistros){
											$registro1 = $obj_bd1->bd_extraer();
											$cod=$registro1["cod"];
											$des=$registro1["des"];
											$sig=$registro1["sig"];
											$obl=$registro1["obl"];
											$ins=$registro1["ins"];
											$nue=$registro1["nue"];
											$rep=$registro1["rep"];
											$env_vir=$registro1["env_vir"];
											$nom_vir=$registro1["nom_vir"];
											$req_adj=$registro1["req_adj"];
											$asi_est=$registro1["asi_est"];
											$ins_dil=$registro1["ins_dil"];
											$act_eco_pri=$registro1["act_eco_pri"];
											$ver_pad=$registro1["ver_pad"];

											$requerido="required";
											if($req_adj==""){
												$requerido = "";
											}
											$mostrar=true;
											if(($nue=="1")&&($nuevo!="1")){
												$mostrar=false;
											}
											if($mostrar){
												if(($rep=='1')&&($niv!=$niv_ant)){
													$mostrar=false;
												}
												if($mostrar){
													if($asi_est=="1"){
														$obj_bd->bd_consultar("Select obl from v31t where (cod_doc='$cod') and (cod_est='$cod_est')");
														if ($obj_bd->numregistros > 0)
														{
															$registro2 = $obj_bd->bd_extraer();
															if($registro2['obl']==0){
																$mostrar=false;
															}
														}else{
															$mostrar=false;
														}
													}
													if($mostrar){
														if($sig=='SEG'){
															$mostrar=true;
															$obj_bd->bd_consultar("Select adq_seg from m59t where (cod_est='$cod_est')","no");
															if ($obj_bd->numregistros > 0)
															{
																$registro2 = $obj_bd->bd_extraer();
																if($registro2['adq_seg']=='1'){
																	$mostrar=false;
																}
															}
														}
														if($sig=='CRP'){
															$mostrar=true;
															$obj_bd_ano_ant->bd_consultar("Select cod_est from m10t where (cod_est='$cod_est') and (mat='1')","no");
															if ($obj_bd_ano_ant->numregistros > 0){
																$obj_bd_ano_ant->bd_consultar("Select ced from m11t where (cod_est='$cod_est')","no");
																if ($obj_bd_ano_ant->numregistros > 0){
																	$registro2 = $obj_bd_ano_ant->bd_extraer();
																	if($registro2['ced']==$ced_res_pag){
																		$mostrar=false;
																	}
																}
															}
														}
														if($mostrar){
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
															if($mostrar){
																if($act_eco_pri!=0){
																	$mostrar=false;
																	$obj_bd->bd_consultar("Select act_eco_pri from m11t where (cod_est='$cod_est')","no");
																	if ($obj_bd->numregistros > 0)
																	{
																		$registro2 = $obj_bd->bd_extraer();
																		
																		if($registro2['act_eco_pri']==($act_eco_pri-1)){
																			$mostrar=true;
																		}
																	}
																}
																if($mostrar){
																	if($ver_pad!=0){
																		if(($ver_pad=='1')&&($reg_pad=="N")){
																			$mostrar=false;
																		}
																		if(($ver_pad=='2')&&($reg_mad=="N")){
																			$mostrar=false;
																		}
																	}
																}
															}
														}
													}
												}
											}
											if($mostrar==true){
												$texto.="	<li style='padding: 0.5em;'>";
												if($registro1['ins']=='1'){
													$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/inscripcion/";						
												}else{
													$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/matricula/".$ano_mat."/";						
												}
												
											    $ficheros1  = scandir($carpeta);
											    $enlace_archivo="";
												foreach ($ficheros1 as $archivo){
													if(!is_dir($archivo)){
														$path = pathinfo($archivo);
														if($path['filename'] ==$nom_vir){
															$enlace_archivo="
																<div style='width: 10%; display: inline-block;'>";
															if($ins_dil!=""){
																$enlace_archivo.="<button type='button' id='btnayuda_".$j."' name='btnayuda_".$j."' class='bot_for' title='Haga click para ver una pequeña ayuda' onclick='alert(&quot;".$ins_dil."&quot;);'>Ayuda?</button>";
															}
															$enlace_archivo.=" 
																	</div>";
															if($_SESSION['cargo']=='Secretaría Académica'){
																$enlace_archivo.=" 
																	<div style='width: 5%; display: inline-block;'>
																		<button type='button' id='btneliminar_".$j."' name='btneliminar_".$j."' class='bot_for' title='Haga click para ELIMINAR el documento ".$archivo."' onclick='eliminar_documento_matricula(&quot;".$codenc."&quot;,&quot;".$ano_mat."&quot;,&quot;".$cod."&quot;,&quot;".$archivo."&quot;,&quot;".$pag2."&quot;);'><i class='fas fa-trash-alt'></i></button>
																	</div>";
															}
															$enlace_archivo.="
																<div style='width: 20%; display: inline-block;'>
																	<a href='".$carpeta.$archivo."?".filemtime($carpeta.$archivo)."' target='_blank' style='font-size:1.5em;'>
																		<i class='fa fa-print fa-fw'></i> ".$path['filename'];if($sig=='CRP'){if($nombre_cedula_responsable!=""){$enlace_archivo.=" ".$nombre_cedula_responsable;}}
															$enlace_archivo.="</a>
																</div>
																<div style='width: 5%; display: inline-block;'>
																	<input style='width: 5%;' type='checkbox' name='chknom_arc_".$j."' id='chknom_arc_".$j."' value='1' onChange='verificar_motivo_rechazo(&quot;$j&quot;)' title='Active la casilla si ACEPTA este documento'";if($registro2['rec']=="1"){$enlace_archivo.=" checked";}$enlace_archivo.="><label for='chknom_arc_".$j."' id='lblchknom_arc_".$j."' title='Active la casilla si ACEPTA este documento'><span></span></label>
																</div>";
															if($registro2['rec']!='1'){
																$enlace_archivo.="
																<div id='divmot_rec_".$j."' style='width: 50%; display: inline-block;'>
																	<select name='txtmot_rec_".$j."' id='txtmot_rec_".$j."' required style='width: 100%;'>";
															}else{
																$enlace_archivo.="
																<div id='divmot_rec_".$j."' style='width: 50%; display: none;'>
																	<select name='txtmot_rec_".$j."' id='txtmot_rec_".$j."' style='width: 100%;'>";
															}
															$enlace_archivo.="  
																		<option value='' Selected>Seleccione una opción ...</opcion>";
															$obj_fir = new data();
															$obj_fir->bd_base_gen();
															$obj_fir->bd_consultar('Select * from c60t order by des');
															if($obj_fir->numregistros>0){
																$i_fir=0;
																while($i_fir<$obj_fir->numregistros){
																	$reg_fir = $obj_fir->bd_extraer();
																	$des_fir = $reg_fir['des'];
																	$enlace_archivo.="
																		<option value='$des_fir'";if($mot_no_rec==$des_fir){$enlace_archivo.=" selected";}$enlace_archivo.=">$des_fir</option>";
																	$i_fir++;
																}
															}
															$enlace_archivo.="
																	</select>
																</div>	
															 ";
														}
											   		}
												}
												if($enlace_archivo==""){
													$texto.="<div style='width: 10%; display: inline-block;'>";
															if($ins_dil!=""){
																$texto.="<button type='button' id='btnayuda_".$j."' name='btnayuda_".$j."' class='bot_for' title='Haga click para ver una pequeña ayuda' onclick='alert(&quot;".$ins_dil."&quot;);'>Ayuda?</button>";
															}
													$texto.="
															</div>
															<div style='width: 20%; display: inline-block; font-size: 1.2em; padding:5px;'>$des</div>
															<div style='width: 60%; display: inline-block;'><input type='file' name='txtnom_arc_".$j."' id='txtnom_arc_".$j."' accept='image/*,.pdf' ".$requerido.">
															<input type='hidden' name='chknom_arc_".$j."' id='chknom_arc_".$j."' value='1'>
															<input type='hidden' name='txtmot_rec_".$j."' id='txtmot_rec_".$j."' value='-1'></div>";
												}
												$texto.=$enlace_archivo."
														    </li>";
											}
											$j++;
										}
									}
									if(($i!=0)||($j!=0)){
										$texto.="	<input type='hidden' id='txtcan_doc' name='txtcan_doc' value='$i'>";
										$texto.="	<li><br></li><input type='hidden' id='txtcan_doc_vir' name='txtcan_doc_vir' value='$j'>";
									}
									if($texto!=""){
										if($per_mat==1){
							   				$texto.="<li style='display:inline-block;'>
														<button type='button' class='bot_for' id='btnenviar' name='btnenviar' onclick='verificar_documentos_matricula(this.id)'><i class='fa fa-save fa-fw'></i>Matricular</button>
													</li>";
										}
										$texto.="</ul>
											</div>
											<div style='width:18%; display:inline-block;vertical-align:top; background:#e1e4d7;border:1px solid #555;box-shadow: 0 0 3px #aaa;'>
												<img src='img/requerimientos.png' alt='!' width='30%' style='vertical-align:top;'/>
												<p style='width: 65%; display:inline-block; color:#000000;text-align:justify;font-size:0.8em;'>
												Si va a revisar un documento que ya debería tener correciones, tenga en cuenta que su navegador guarda una copia en su equipo, por esta razón debe abrirlo y luego recargar con F5.	
												</p>
											</div>
									    </form>
								    	";
										return $texto;
									}else{
										$pag=$portal.'_matriculas_matricular_guardar';
										$cp=$nue.";".$gru.";".$cod_est;
										print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."&cp=".$cp."'</script>";
									}
								}
							}
						}
					}
				}
			}else{
				$texto="ADVERTENCIA!!. \\n \\n El estudiante no tiene cupo para el año ".$ano_mat;
				print "<script>alert('".$texto."')</script>";
				$pag1=$portal.'_matriculas_matricular';
				print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag1)."'</script>";
			}
		}else{
			$texto="ADVERTENCIA!!. \\n \\n Este código no existe.";
			print "<script>alert('".$texto."')</script>";
			$pag1=$portal.'_matriculas_matricular';
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag1)."'</script>";
			goto secretaria_matriculas_matricular_documentos_salir;
		}
		secretaria_matriculas_matricular_documentos_grupo_errado:
		$texto="ADVERTENCIA!!. \\n \\n Este código no corresponde a este grupo.";
		print "<script>alert('".$texto."')</script>";
		$pag1=$portal.'_matriculas_matricular';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag1)."'</script>";			
		secretaria_matriculas_matricular_documentos_salir:
	}

	function secretaria_matriculas_matricular_eliminar_documento($portal){
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$obj_fun= new functions();
		$codenc=$_REQUEST['c'];
		$cod_est = $obj_fun->decrypt($codenc);
		$ano_mat=$_REQUEST['a'];
		$archivo=$_REQUEST['na'];
		$cod_doc=$_REQUEST['cd'];

		$obj_bd2 = new data();
		$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano_mat);

		$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/matricula/".$ano_mat."/";
		if(file_exists($carpeta.$archivo)){
			if(unlink($carpeta.$archivo)){
				$texto="ALERTA!!. \\n \\n (cod_est=".$cod_est."') and (cod_doc='".$cod_doc."')";
				print "<script>alert('".$texto."')</script>";

				$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod_doc')";
				$valores="rec='', mot_no_rec='', usu_eli='$usu', fec_eli='$fec', hor_eli='$hor'";
				$obj_bd2->bd_modificar_cond('m34t', $valores, $condicion);

				$texto="ALERTA!!. \\n \\n El documento se ha eliminado.";
				print "<script>alert('".$texto."')</script>";
			}
		}else{
			$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/inscripcion/";
			if(file_exists($carpeta.$archivo)){
				if(unlink($carpeta.$archivo)){
					$texto="ALERTA!!. \\n \\n (cod_est=".$cod_est."') and (cod_doc='".$cod_doc."')";
					print "<script>alert('".$texto."')</script>";

					$obj_bd1 = new data();
					$obj_bd1->bd_base_gen();
					
					$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod_doc')";
					$valores="rec='', mot_no_rec='', usu_eli='$usu', fec_eli='$fec', hor_eli='$hor'";
					$obj_bd1->bd_modificar_cond('m33t', $valores, $condicion);

					$texto="ALERTA!!. \\n \\n El documento se ha eliminado.";
					print "<script>alert('".$texto."')</script>";
				}
			}
		}
		$pag=$portal.'_matriculas_matricular';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
	}


	function secretaria_matriculas_matricular_guardar($portal)
	{	
		date_default_timezone_set("America/Bogota");			
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());
		$obj_fun= new functions();
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$usu_mat=$usu;
		$ano_mat=$_SESSION['ano_mat'];
		if(isset($_REQUEST['cp'])){
			$var_cp=explode(";", $_REQUEST['cp']);
			$nue 		=$var_cp[0];
			$gru 		=$var_cp[1];
			$cod_est 	=$var_cp[2];
			$can_doc=0;
		}else{
			$nue 		=trim($_POST['chknue']);
			$gru 		=trim($_POST['cbogrupos']);
			$cod_est 	=trim($_POST['txtcod']);
			$can_doc    =$_POST['txtcan_doc'];
			$can_doc_vir=$_POST['txtcan_doc_vir'];
		}
		$mat_gru=explode("-",$gru);
		$nivel=$mat_gru[0];
		$ult_fol=0;
		$sig_fol=0;

		$obj_bd = new data();
		$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano_mat);

		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();

		$obj_bd3 = new data();
		$obj_bd3->bd_base_gen();

		$obj_bd2 = new data();
		$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano_mat);

		$obj_bd_ano_ant = new data();
		$obj_bd_ano_ant->bd_base($obj_bd_ano_ant->bdatos_pacad.($ano_mat-1));

		$sig_fol="0";
		$obj_bd->bd_consultar("Select * from m10t where (cod_est='".$cod_est."')");	
		if ($obj_bd->numregistros>0){
			$registro = $obj_bd->bd_extraer();
			$sig_fol=$registro["fol_mat"];
			$fec_mat=$registro["fec_mat"];
			if($registro["usu_mat"]!=''){$usu_mat=$registro["usu_mat"];}
			$niv=$registro['niv'];
			$nuevo = $registro['nue'];
			$tip_doc=$registro['tip_doc'];
			$edad=$obj_fun->tiempo_transcurrido($registro['fec_nac'],$fec,"NA");
			$gra_ant=$registro['gra_ant'];
			switch ($gra_ant) {
				case 'Caminadores':
					$niv_ant = "C";
					break;
				case 'Párvulos':
					$niv_ant = "P";
					break;
				case 'Pre-Jardín':
					$niv_ant = "PJ";
					break;
				case 'Jardín':
					$niv_ant = "J";
					break;
				case 'Transición':
					$niv_ant = "T";
					break;	
				default:
					$niv_ant = $gra_ant;
					break;
			}

			$ced_res_pag = "";
			$obj_bd->bd_consultar("Select * from m11t where (cod_est='$cod_est')");
			if ($obj_bd->numregistros > 0)
			{
				$registro2 = $obj_bd->bd_extraer();
				$ced_res_pag = $registro2['ced'];
			}

			$reg_pad = "";
			$obj_bd->bd_consultar("Select * from m12t where (cod_est='$cod_est')");
			if ($obj_bd->numregistros > 0)
			{
				$registro2 = $obj_bd->bd_extraer();
				$reg_pad = $registro2['reg_pad'];
			}

			$reg_mad = "";
			$obj_bd->bd_consultar("Select * from m13t where (cod_est='$cod_est')");
			if ($obj_bd->numregistros > 0)
			{
				$registro2 = $obj_bd->bd_extraer();
				$reg_mad = $registro2['reg_pad'];
			}

			$obj_bd1->bd_consultar("Select * from m27t where (niv='$niv')");
			if ($obj_bd1->numregistros > 0){
				$r_niv = $obj_bd1->bd_extraer();
				$val_niv = $r_niv['val'];
			}
		}
		
		$doc_env=0;
		$doc_rechazados="";
		$err_arc=0;
		$arc_sub=0;
		if($nuevo==""){
			$obj_bd1->bd_consultar("SELECT * FROM m32t where (est='1') and (env_vir='1') and (ins='') and (nue='') and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) order by cod, des");			
		}else{
			if($_SESSION['doc_ins']==""){
				$obj_bd1->bd_consultar("SELECT * FROM m32t where (est='1') and (env_vir='1') and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) order by ins DESC, cod, des");
			}else{
				$obj_bd1->bd_consultar("SELECT * FROM m32t where (est='1') and (env_vir='1') and (ins='') and ((gra_min<='$val_niv') and (gra_max>='$val_niv')) order by cod, des");
			}
		}
		if ($obj_bd1->numregistros > 0){
			$i=0;
			while ($i<$obj_bd1->numregistros){
				$registro1 = $obj_bd1->bd_extraer();
				$cod=$registro1["cod"];
				$des=$registro1["des"];
				$sig=$registro1["sig"];
				$obl=$registro1["obl"];
				$ins=$registro1["ins"];
				$nue=$registro1["nue"];
				$rep=$registro1["rep"];
				$env_vir=$registro1["env_vir"];
				$nom_vir=$registro1["nom_vir"];
				$req_adj=$registro1["req_adj"];
				$asi_est=$registro1["asi_est"];
				$act_eco_pri=$registro1["act_eco_pri"];
				$ver_pad=$registro1["ver_pad"];

				$mostrar=true;
				if(($nue=="1")&&($nuevo!="1")){
					$mostrar=false;
				}
				if($mostrar){
					if(($rep=='1')&&($niv!=$niv_ant)){
						$mostrar=false;
					}
					if($mostrar){
						if($asi_est=="1"){
							$obj_bd2->bd_consultar("Select obl from v31t where (cod_doc='$cod') and (cod_est='$cod_est')");
							if ($obj_bd2->numregistros > 0)
							{
								$registro2 = $obj_bd2->bd_extraer();
								if($registro2['obl']==0){
									$mostrar=false;
								}
							}else{
								$mostrar=false;
							}
						}
						if($mostrar){
							if($sig=='SEG'){
								$mostrar=true;
								$obj_bd2->bd_consultar("Select adq_seg from m59t where (cod_est='$cod_est')","no");
								if ($obj_bd2->numregistros > 0)
								{
									$registro2 = $obj_bd2->bd_extraer();
									if($registro2['adq_seg']=='1'){
										$mostrar=false;
									}
								}
							}
							if($sig=='CRP'){
								$mostrar=true;
								$obj_bd_ano_ant->bd_consultar("Select cod_est from m10t where (cod_est='$cod_est') and (mat='1')","no");
								if ($obj_bd_ano_ant->numregistros > 0){
									$obj_bd_ano_ant->bd_consultar("Select ced from m11t where (cod_est='$cod_est')","no");
									if ($obj_bd_ano_ant->numregistros > 0){
										$registro2 = $obj_bd_ano_ant->bd_extraer();
										if($registro2['ced']==$ced_res_pag){
											$mostrar=false;
										}
									}
								}
							}
							if($mostrar){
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
								if($mostrar){
									if($act_eco_pri!=0){
										$mostrar=false;
										$obj_bd2->bd_consultar("Select act_eco_pri from m11t where (cod_est='$cod_est')","no");
										if ($obj_bd2->numregistros > 0)
										{
											$registro2 = $obj_bd2->bd_extraer();
											$ema = $registro2['cor'];
											if($registro2['act_eco_pri']==($act_eco_pri-1)){
												$mostrar=true;
											}
										}
									}
									if($mostrar){
										if($ver_pad!=0){
											if(($ver_pad=='1')&&($reg_pad=="N")){
												$mostrar=false;
											}
											if(($ver_pad=='2')&&($reg_mad=="N")){
												$mostrar=false;
											}
										}
									}
								}
							}
						}
						
					}
				}
				if($mostrar==true){
					$mot_rec=$_POST["txtmot_rec_".$i];
					if($mot_rec=="-1"){
						$carpeta = "uploads/";
						if (!file_exists($carpeta)) {
							if(!mkdir($carpeta)){
								$texto="ALERTA!!. \\n \\n Error al crear la carpeta ".$carpeta;
						    	print "<script>alert('".$texto."')</script>";
							}
						}
						$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/";
						if (!file_exists($carpeta)) {
							if(!mkdir($carpeta)){
								$texto="ALERTA!!. \\n \\n Error al crear la carpeta ".$carpeta;
						    	print "<script>alert('".$texto."')</script>";
							}
						}
						$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/";
						if (!file_exists($carpeta)) {
							if(!mkdir($carpeta)){
								$texto="ALERTA!!. \\n \\n Error al crear la carpeta ".$carpeta;
						    	print "<script>alert('".$texto."')</script>";
							}
						}
						if($ins=='1'){
							$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/inscripcion/";
							if (!file_exists($carpeta)) {
								if(!mkdir($carpeta)){
									$texto="ALERTA!!. \\n \\n Error al crear la carpeta ".$carpeta;
							    	print "<script>alert('".$texto."')</script>";
								}
							}						
						}else{
							$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/matricula/";
							if (!file_exists($carpeta)) {
								if (!file_exists($carpeta)) {
									if(!mkdir($carpeta)){
										$texto="ALERTA!!. \\n \\n Error al crear la carpeta ".$carpeta;
								    	print "<script>alert('".$texto."')</script>";
									}
								}
							}
							$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/matricula/".$ano_mat."/";
							if (!file_exists($carpeta)) {
								if (!file_exists($carpeta)) {
									if(!mkdir($carpeta)){
										$texto="ALERTA!!. \\n \\n Error al crear la carpeta ".$carpeta;
								    	print "<script>alert('".$texto."')</script>";
									}
								}
							}					
						}
						
						$nombre_archivo = basename($_FILES['txtnom_arc_'.$i]['name']);
						$texto="SUBIENDO!!. \\n \\n EL ARCHIVO ".$nom_vir;
						print "<script>alert('".$texto."')</script>";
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
						    	if($registro1['ins']==''){
							    	$obj_bd2->bd_consultar("Select * from m34t where (cod_est='".$cod_est."') and (cod_doc='$cod')");				
									if ($obj_bd2->numregistros==0)
									{
										$campos="cod_est, cod_doc, cor_env, fec, hor, rec, ced_mae, fec_rec, hor_rec";
										$valores="'$cod_est', '$cod', '{$_SESSION['ema']}', '$fec', '$hor', '1', '$usu', '$fec', '$hor'";
										$obj_bd2->bd_insertar('m34t',$campos,$valores);
									}else{
										$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
										$valores="cor_env='{$_SESSION['ema']}', fec='$fec', hor='$hor', rec='1', ced_mae='$usu', fec_rec='$fec', hor_rec='$hor'";
										$obj_bd2->bd_modificar_cond('m34t', $valores, $condicion);
									}
								}else{
									$obj_bd3->bd_consultar("Select * from m33t where (cod_est='".$cod_est."') and (cod_doc='$cod')");				
									if ($obj_bd3->numregistros==0)
									{
										$campos="cod_est, cod_doc, cor_env, fec, hor, rec, ced_mae, fec_rec, hor_rec";
										$valores="'$cod_est', '$cod', '{$_SESSION['ema']}', '$fec', '$hor', '1', '$usu', '$fec', '$hor'";
										$obj_bd3->bd_insertar('m33t',$campos,$valores);
									}else{
										$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
										$valores="cor_env='{$_SESSION['ema']}', fec='$fec', hor='$hor', rec='1', ced_mae='$usu', fec_rec='$fec', hor_rec='$hor'";
										$obj_bd3->bd_modificar_cond('m33t', $valores, $condicion);
									}
								}
								$chk_arc="1";
						    }else{
						    	$texto="ALERTA!!. \\n \\n No se puede subir el archivo ".$nom_vir;
						    	print "<script>alert('".$texto."')</script>";
						    	$err_arc="1";
						    }
						}
					}else{
						$chk_arc=$_POST["chknom_arc_".$i];  //esto es un checkbox
					}
					if($registro1['ins']==''){
						if($chk_arc=="1"){
							$obj_bd->bd_consultar("SELECT * FROM m34t where (cod_est='$cod_est') and (cod_doc='$cod')");
							if ($obj_bd->numregistros > 0){
								$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
								$valores="rec='1', ced_mae='$usu', fec_rec='$fec', hor_rec='$hor'";
								$obj_bd->bd_modificar_cond('m34t', $valores, $condicion);

								$doc_env++;
							}
						}else{
							$obj_bd->bd_consultar("SELECT * FROM m34t where (cod_est='$cod_est') and (cod_doc='$cod')");
							if ($obj_bd->numregistros > 0){
								$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
								$valores="rec='', mot_no_rec='$mot_rec', ced_mae='$usu', fec_rec='$fec', hor_rec='$hor'";
								$obj_bd->bd_modificar_cond('m34t', $valores, $condicion);

								$doc_env++;
							}
							$doc_rechazados.=$des." porque ".$mot_rec.", ";
						}
					}else{
						if($chk_arc=="1"){
							$obj_bd3->bd_consultar("SELECT * FROM m33t where (cod_est='$cod_est') and (cod_doc='$cod')");
							if ($obj_bd3->numregistros > 0){
								$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
								$valores="rec='1', ced_mae='$usu', fec_rec='$fec', hor_rec='$hor'";
								$obj_bd3->bd_modificar_cond('m33t', $valores, $condicion);

								$doc_env++;
							}
						}else{
							$obj_bd3->bd_consultar("SELECT * FROM m33t where (cod_est='$cod_est') and (cod_doc='$cod')");
							if ($obj_bd3->numregistros > 0){
								$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
								$valores="rec='', mot_no_rec='$mot_rec', ced_mae='$usu', fec_rec='$fec', hor_rec='$hor'";
								$obj_bd3->bd_modificar_cond('m33t', $valores, $condicion);

								$doc_env++;
							}
							$doc_rechazados.=$des." porque ".$mot_rec.", ";
						}
					}
				}
				$i++;
			}
			if($doc_rechazados!=""){
				$doc_rechazados=substr($doc_rechazados, 0,strlen($doc_rechazados)-2);
			}
		}
		$obj_fun1= new functions();
		if($err_arc==0){
			$obj_bd->bd_consultar("Select ape_est, nom_est from m10t where (cod_est='".$cod_est."')");	
			if ($obj_bd->numregistros>0){
				$registro = $obj_bd->bd_extraer();		  
				$ape_est=$registro["ape_est"];
				$nom_est=$registro["nom_est"];
			}
			if($doc_rechazados==""){
				if($sig_fol=="0"){
					$fec_mat=$fec;			
					if(($fec<$_SESSION['fec_ini_mat_ant'])||($_SESSION['ano_lec']==$_SESSION['ano_mat'])){
						if(($nivel<=5)||($nivel=='T')||($nivel=='J')||($nivel=='PJ')||($nivel=='P')||($nivel=='C')){
							$obj_bd->bd_consultar("Select gru, niv, fol_mat from m10t where (niv='C') or (niv='P') or (niv='PJ') or (niv='J') or (niv='T') or (niv='1') or (niv='2') or (niv='3') or (niv='4') or (niv='5') order by fol_mat DESC");
							if ($obj_bd->numregistros > 0)
							{
								$registro=$obj_bd->bd_extraer();
								$ult_fol=$registro['fol_mat'];
							}
						}else{
							$obj_bd->bd_consultar("Select gru, niv, fol_mat from m10t where (niv='6') or (niv='7') or (niv='8') or (niv='9') or (niv='10') or (niv='11') order by fol_mat DESC");
							if ($obj_bd->numregistros > 0)
							{
								$registro=$obj_bd->bd_extraer();
								$ult_fol=$registro['fol_mat'];
							}
						}
						$sig_fol=$ult_fol+1;
					}
				}
				if($arc_sub>0){
					if($nuevo==""){
						$condicion 	= "cod_est='$cod_est'";
						$valores	= "mat='1', fec_mat='$fec_mat', usu_mat='$usu_mat', fol_mat='$sig_fol', env_doc='1', fec_env='$fec'";
						$obj_bd->bd_modificar_cond("m10t",$valores,$condicion);
					}else{
						$condicion 	= "cod_est='$cod_est'";
						if($_SESSION['doc_ins']==""){
							$valores	= "mat='1', fec_mat='$fec_mat', usu_mat='$usu_mat', fol_mat='$sig_fol', env_doc='1', fec_env='$fec', env_doc_adm='1', fec_env_adm='$fec'";
						}else{
							$valores	= "mat='1', fec_mat='$fec_mat', usu_mat='$usu_mat', fol_mat='$sig_fol', env_doc='1', fec_env='$fec'";
						}
						$obj_bd->bd_modificar_cond("m10t",$valores,$condicion);
					}
				}else{
					$condicion 	= "cod_est='$cod_est'";
					$valores	= "mat='1', fec_mat='$fec_mat', usu_mat='$usu_mat', fol_mat='$sig_fol'";
					$obj_bd->bd_modificar_cond("m10t",$valores,$condicion);
				}

				$condicion="(cod_est='".$cod_est."')";
				$valores="pas_rea='4'";
				$obj_bd->bd_modificar_cond('m59t', $valores, $condicion);

				for($i=0;$i<$can_doc;$i++){
					$condicion 	= "cod_est='$cod_est'";
					$valores	= "obl='0', rec='1', ced_mae='$usu', fec_rec='$fec', hor_rec='$hor'";
					$obj_bd->bd_modificar_cond("v31t",$valores,$condicion);
				}

				$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'' /><br><br>";
				$mensaje .= "Apreciados padres de familia o acudientes, <br><br>";
				$mensaje .= "La MATRÍCULA de $nom_est $ape_est ha sido ACEPTADA en nuestra Institución para el año Lectivo $ano_mat, le damos la cordial Bienvenida. Los invitamos a estar atentos a nuestro cronograma de ingreso publicado mediante circulares o en nuestro sitio Web.<br><br>";
				$mensaje .= "Adjunto a este correo encuentra los documentos del paquete de matrícula firmados electrónicamente.<br><br>";
				$asunto = 'Matrícula Aceptada';

				$adjuntos = array();
				$carpeta = 'uploads/'.$_SESSION['ie'].'/estudiantes/'.$cod_est.'/matricula/'.$ano_mat.'/';
				if (file_exists($carpeta)) {
			    	$ficheros1  = scandir($carpeta);
					foreach ($ficheros1 as $adjunto){
						if(!is_dir($adjunto)){
							$path = pathinfo($adjunto);
							$adjuntos[]=array("../".$carpeta.$adjunto,$path['filename']);
				   		}
					}
				}

				$cor_pad="";
				$reg_pad ="";
				
				$obj_bd->bd_consultar("Select * from m12t where (cod_est='".$cod_est."')");	
				if ($obj_bd->numregistros>0){
					$registro = $obj_bd->bd_extraer();		  
					$cor_pad=$registro["cor"];
					$reg_pad=$registro["reg_pad"];
				}
				$cor_mad="";
				$reg_mad = "";
				$obj_bd->bd_consultar("Select * from m13t where (cod_est='".$cod_est."')");	
				if ($obj_bd->numregistros>0){
					$registro = $obj_bd->bd_extraer();		  
					$cor_mad=$registro["cor"];
					$reg_mad=$registro["reg_pad"];
				}
				$log="reg_pad : *".$reg_pad."*, cor_pad :".$cor_pad.", asunto : ".$asunto;
				file_put_contents("log_matricular.log", $log, FILE_APPEND);

				if(($reg_pad!="N")&&($cor_pad!="")){
					$enviado=$obj_fun1->enviar_email($cor_pad,$asunto,$mensaje,$adjuntos);
				}

				$log="reg_mad : *".$reg_mad."*, cor_mad :".$cor_mad.", asunto : ".$asunto;
				file_put_contents("log_matricular.log", $log, FILE_APPEND);

				if(($reg_mad!="N")&&($cor_mad!="")&&($cor_mad!=$cor_pad)){
					$enviado=$obj_fun1->enviar_email($cor_mad,$asunto,$mensaje,$adjuntos);
				}

				if(($_SESSION['not_mat_nue']=='1')&&($nuevo==1)){
					// Se enviará correo a Rectoría, Coordinación Académica, Coordinación de Sección, Desarrollo Humano, Coordinación de Admisiones
					$cor_rec='';
					if($val_niv<=5){
						$obj_bd->bd_consultar("SELECT cor_pro FROM m02t where (rec='1') or (org_adm='1') or (coo='1') or (tip=2) or ((tip=1) and ((sec='0') or (sec='2')))");
					}else{
						$obj_bd->bd_consultar("SELECT cor_pro FROM m02t where (rec='1') or (org_adm='1') or (coo='1') or (tip=2) or ((tip=1) and ((sec='1') or (sec='2')))");						
					}
					
					if ($obj_bd->numregistros > 0){
						$i=0;
						while ($i<$obj_bd->numregistros){
							$registro = $obj_bd->bd_extraer();
							if($cor_rec!=''){
								$cor_rec .= ',';	
							}
							$cor_rec .= $registro['cor_pro'];

							$i++;
						}
					}
					$obj_bd->bd_consultar("SELECT cor_pro FROM m09t where (org_adm='1') or (tip='1')");
					if ($obj_bd->numregistros > 0){
						$i=0;
						while ($i<$obj_bd->numregistros){
							$registro = $obj_bd->bd_extraer();
							if($cor_rec!=''){
								$cor_rec .= ',';	
							}
							$cor_rec .= $registro['cor_pro'];

							$i++;
						}
					}
					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'' /><br><br>";
					$mensaje .= "<B>Código:</B> $cod_est<br><br>";
					$mensaje .= "<B>Nombre:</B> $nom_est $ape_est<br><br>";
					$mensaje .= "<B>Grado:</B> $gru<br><br>";
					
					$asunto = 'Estudiante Nuevo Matriculado '.$gru;
					$enviado=$obj_fun->enviar_email($cor_rec,$asunto,$mensaje);
				}	

				$texto="MATRÍCULA. \\n \\n Se ha matriculado al estudiante.";if($sig_fol!=0){$texto.="\\n \\n FOLIO = ".$sig_fol;}
				
			}else{
				$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'' /><br><br>";
				$mensaje .= "Apreciados padres de familia o acudientes del estudiante $nom_est $ape_est, <br><br>";
				$mensaje .= "Hemos realizado la revisión de sus documentos de matrícula, y se han RECHAZADO los siguientes:<br><br>";
				$mensaje .= $doc_rechazados."<br><br>";
				$mensaje .= "Se le sugiere verificar la legibilidad de los documentos y que los datos del estudiante sean correctos.<br><br>";
				

				$asunto = 'Documentos de Matrícula Rechazados';

				$cor_pad="";
				$reg_pad ="";
				$reg_mad = "";
				$obj_bd->bd_consultar("Select * from m12t where (cod_est='".$cod_est."')");	
				if ($obj_bd->numregistros>0){
					$registro = $obj_bd->bd_extraer();		  
					$cor_pad=$registro["cor"];
					$reg_pad=$registro["reg_pad"];
				}
				$cor_mad="";
				$obj_bd->bd_consultar("Select * from m13t where (cod_est='".$cod_est."')");	
				if ($obj_bd->numregistros>0){
					$registro = $obj_bd->bd_extraer();		  
					$cor_mad=$registro["cor"];
					$reg_mad=$registro["reg_pad"];
				}				
				if(($reg_pad!="N")&&($cor_pad!="")){
					$enviado=$obj_fun1->enviar_email($cor_pad,$asunto,$mensaje);
				}	
				if(($reg_mad!="N")&&($cor_mad!="")&&($cor_mad!=$cor_pad)){
					$enviado=$obj_fun1->enviar_email($cor_mad,$asunto,$mensaje);
				}

				$condicion="(cod_est='".$cod_est."')";
				$valores="pas_rea='2'";
				$obj_bd2->bd_modificar_cond('m59t', $valores, $condicion);

				$texto="ALERTA!!. \\n \\n No se ha matriculado al estudiante y se ha enviado el reporte de rechazos a los correos de los padres o acudientes.";	
			}
		}else{
			$texto="ALERTA!!. \\n \\n No se ha matriculado al estudiante debido a errores al subir algún archivo.";
		}
		print "<script>alert('".$texto."')</script>";
		$pag=$portal.'_matriculas_matricular';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."&cp=".$gru."'</script>";	
	}

	function secretaria_matriculas_verificar_folios(){
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_leo'];

		$obj_fun= new functions();

		$ult_fol=0;
		$obj_bd = new data ();
		//$obj_bd->bd_base($this->bdatos_pacad.$ano_mat);
		$obj_bd1 = new data ();
		//$obj_bd->bd_base($this->bdatos_pacad.$ano_mat);
		$obj_bd2 = new data ();
		//$obj_bd2->bd_base($this->bdatos_pacad.$ano_mat);

		$obj_bd2->bd_consultar ("Select gru, niv, fol_mat from m10t where ((niv='C') or (niv='P') or (niv='PJ') or (niv='J') or (niv='T') or (niv='1') or (niv='2') or (niv='3') or (niv='4') or (niv='5')) and (fol_mat<>'0') order by fol_mat DESC");
		if ($obj_bd2->numregistros > 0)
		{
			$registro2 = $obj_bd2->bd_extraer();
			$ult_fol=$registro2['fol_mat'];
			$texto .= "Ultimo Folio Primaria:".$ult_fol."\\n\\n";
		}
		$sig_fol=$ult_fol+1;

		$obj_bd->bd_consultar ("SELECT * FROM `m10t` WHERE (mat='1') and (fol_mat='0') and ((niv='C') or (niv='P') or (niv='PJ') or (niv='J') or (niv='T') or (niv='1') or (niv='2') or (niv='3') or (niv='4') or (niv='5')) ORDER BY fec_mat");
		if ($obj_bd->numregistros > 0)
		{

			$texto .= "Registros Primaria:".$obj_bd->numregistros."\\n\\n";
			$i=1;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();
				$id=$registro["id"];
				
				
				$condicion="id='{$id}'";
				$valores="fol_mat='$sig_fol'";
				$obj_bd1->bd_modificar_cond('m10t',$valores,$condicion);
				
				$sig_fol++;

				$i+=1;
			}
		}

		$ult_fol=0;
		
		$obj_bd2->bd_consultar ("Select gru, niv, fol_mat from m10t where ((niv='6') or (niv='7') or (niv='8') or (niv='9') or (niv='10') or (niv='11')) and (fol_mat<>'0') order by fol_mat DESC");
		if ($obj_bd2->numregistros > 0)
		{
			$registro2 = $obj_bd2->bd_extraer();
			$ult_fol=$registro2['fol_mat'];

			$texto .= "Ultimo Folio Bachillerato:".$ult_fol."\\n\\n";
		}
		$sig_fol=$ult_fol+1;

		
		$obj_bd->bd_consultar ("SELECT * FROM `m10t` WHERE (mat='1') and (fol_mat='0') and ((niv='6') or (niv='7') or (niv='8') or (niv='9') or (niv='10') or (niv='11')) ORDER BY fec_mat");
		if ($obj_bd->numregistros > 0)
		{
			$texto .= "Registros Bachillerato:".$obj_bd->numregistros."\\n\\n";
			$i=1;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();
				$id=$registro["id"];
				
				
				$condicion="id='{$id}'";
				$valores="fol_mat='$sig_fol'";
				$obj_bd1->bd_modificar_cond('m10t',$valores,$condicion);
				
				$sig_fol++;

				$i+=1;
			}
		}
		print "<script>alert('".$texto."')</script>";
		$pag = 'secretaria_matriculas';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."&cp=".$gru."'</script>";
		return $texto;
	}

	function secretaria_matriculas_documentos_listados()
	{
		print "<script>alert('Este informe puede demorar unos minutos.')</script>";
		$texto= "<script>window.location='pdf/inf_fra_des_mat.php'</script>";
		return $texto;
	}
	
	function secretaria_matriculas_documentos_listados_nuevos()
	{
		print "<script>alert('Este informe puede demorar unos minutos.')</script>";
		$texto= "<script>window.location='pdf/inf_fra_des_mat_nue.php'</script>";
		return $texto;
	}
	function secretaria_matriculas_pagos_sin_matricular()
	{
		print "<script>alert('Este informe muestra los estudiantes que ya han pagado la matrícula pero que aún no se han matriculado')</script>";
		$texto= "<script>window.location='pdf/inf_pag_no_mat.php'</script>";
		return $texto;
	}
	function secretaria_informes(){
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$cedula=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$per_act=$this->buscar_periodo();
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('secretaria_informes');
		$pag1="exportar_email.php";$pag1_fol="xls/secretaria/";$pag1_var="";$pag1_nom="";
		$pag2=$obj_fun->encrypt('secretaria_informes_maestros_protocolizacion');
		$pag3=$obj_fun->encrypt('secretaria_informes_estudiantes_lista_eps');
		$pag4=$obj_fun->encrypt('secretaria_informes_estudiantes_directorio');
		$pag5=$obj_fun->encrypt('secretaria_informes_estudiantes_nuevos');
		$pag6=$obj_fun->encrypt('secretaria_informes_maestros_carga');
		$pag7=$obj_fun->encrypt('secretaria_informes_estudiantes_libro');
		$pag8=$obj_fun->encrypt('secretaria_informes_estudiantes_familias');
		$pag9="exportar_familias.php";$pag9_fol="xls/secretaria/";$pag9_var="";$pag9_nom="";
		$pag10=$obj_fun->encrypt('secretaria_informes_estudiantes_dane');
		$pag11=$obj_fun->encrypt('secretaria_informes_maestros_dane');
		$pag12=$obj_fun->encrypt('secretaria_informes_estudiantes_7');
		$pag13=$obj_fun->encrypt('secretaria_informes_estudiantes_cancelados');
		$pag14="exportar_seguros.php";$pag14_fol="xls/secretaria/";$pag14_var="";$pag14_nom="";
		$pag15=$obj_fun->encrypt('secretaria_informes_maestros_cumpleanos');
		$pag16=$obj_fun->encrypt('secretaria_informes_personal_cumpleanos');
		$pag17=$obj_fun->encrypt('secretaria_informes_estudiantes_libro_matriculas');
		$pag18=$obj_fun->encrypt('secretaria_informes_estudiantes_libro_egresados');
		$pag19=$obj_fun->encrypt('secretaria_informes_estudiantes_libro_diplomas_9');
		$pag20=$obj_fun->encrypt('secretaria_informes_estudiantes_libro_diplomas_11');
		$pag21=$obj_fun->encrypt('secretaria_informes_maestros_directorio');
		$pag22=$obj_fun->encrypt('secretaria_informes_empleados_directorio');
		$pag23=$obj_fun->encrypt('secretaria_informes_maestros_secciones');
		$pag24=$obj_fun->encrypt('secretaria_informes_estudiantes_edad');
		$pag25="xls/secretaria/exportar_edades.php";
		$pag26="exportar_maestros.php";$pag26_fol="xls/secretaria/";$pag26_var="";$pag26_nom="";
		$pag27="exportar_personal.php";$pag27_fol="xls/secretaria/";$pag27_var="";$pag27_nom="";
		$pag28="exportar_maestros_estudios.php";$pag28_fol="xls/secretaria/";$pag28_var="";$pag28_nom="";
		$pag29="exportar_personal_estudios.php";$pag29_fol="xls/secretaria/";$pag29_var="";$pag29_nom="";
		$pag30="exportar_hermanos.php";$pag30_fol="xls/secretaria/";$pag30_var="";$pag30_nom="";
		$pag31="exportar_maestros_antiguedad.php";$pag31_fol="xls/secretaria/";$pag31_var="";$pag31_nom="";
		$pag32="exp_bar_est.php";$pag32_fol="xls/secretaria/";$pag32_var="";$pag32_nom="";
		$pag33="exportar_estudiantes_completo.php";$pag33_fol="xls/secretaria/";$pag33_var="";$pag33_nom="";
		$pag34="exportar_directorio_inclusion.php";$pag34_fol="xls/desarrollo/";$pag34_var="";$pag34_nom="";
		$pag35="exp_her_no_col.php";$pag35_fol="xls/secretaria/";$pag35_var="";$pag35_nom="";
		$pag36="exportar_cancelaciones.php";$pag36_fol="xls/secretaria/";$pag36_var="";$pag36_nom="";
		$pag37="exportar_matriculas.php";$pag37_fol="xls/secretaria/";$pag37_var="";$pag37_nom="";
		$pag38="exportar_cumpleanos.php";$pag38_fol="xls/secretaria/";$pag38_var="";$pag38_nom="";
		$pag39=$obj_fun->encrypt('secretaria_informes_maestros_evi');
		$pag40="exportar_cumpleanos_estudiantes.php";$pag40_fol="xls/secretaria/";$pag40_var="";$pag40_nom="";

		$texto="<div id='encabezado'><h2>Informes Secretar&iacute;a $ano</h2></div>
		<form name='frmgru_asi' action='' method='post' enctype='multipart/form-data'>
			<div id='formulario'>
			  <ul>
				<li>
					<label for='cbogrupos'>Grupo:</label>";
				$obj_bd = new data ();
				$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");
				if ($obj_bd->numregistros > 0){
					$texto.="<select name='cbogrupos' id='cbogrupos'>
							  <option value='0'>Seleccione un grupo...</option>";
					$i=1;
					while ($i<=$obj_bd->numregistros){
						$registro = $obj_bd->bd_extraer();
						$gru=$registro["gru"];
						$texto.="<option value='$gru'>$gru</option>";
						$i=$i+1;
					}
				}
				else{
					$texto.= "<select disabled='disabled' name='cbogrupos' id='cbogrupos'>";		
					$texto.= "<option value='0'>No hay grupos...</option>";
				}
				$texto.="</select>
				</li>
				<li><br></li>
				</ul>
			</div>
			<div id='encabezado'><h2>Estudiantes</h2></div>";
		if($_SESSION['cargo']=='Secretaría Académica'){
			$texto.="	 
			<div id='formulario' style='text-align:left;'>
				<button type='button' class='bot_for' id='btndescargar' onclick='descargar(&quot;$pag33&quot;,&quot;$pag33_fol&quot;,&quot;$pag33_var&quot;,&quot;$pag33_nom&quot;)'><i class='fa fa-download fa-fw'></i>BD Completa</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='descargar(&quot;$pag1&quot;,&quot;$pag1_fol&quot;,&quot;$pag1_var&quot;,&quot;$pag1_nom&quot;)'><i class='fa fa-download fa-fw'></i>Descargar Emails</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='abrir_enlace(&quot;$pag3&quot;)'><i class='fa fa-print fa-fw'></i>Listado (EPS)</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='validar_gru(&quot;$pag4&quot;)'><i class='fa fa-print fa-fw'></i>Directorio</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='abrir_enlace(&quot;$pag5&quot;)'><i class='fa fa-print fa-fw'></i>Nuevos</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='validar_gru(&quot;$pag7&quot;)'><i class='fa fa-print fa-fw'></i>Valoraciones Finales</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='abrir_enlace(&quot;$pag8&quot;)'><i class='fa fa-print fa-fw'></i>Familias</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='descargar(&quot;$pag9&quot;,&quot;$pag9_fol&quot;,&quot;$pag9_var&quot;,&quot;$pag9_nom&quot;)'><i class='fa fa-download fa-fw'></i>Familias</button>
			</div>
			<div id='formulario' style='text-align:left;'>
				<button type='button' class='bot_for' id='btndescargar' onclick='descargar(&quot;$pag30&quot;,&quot;$pag30_fol&quot;,&quot;$pag30_var&quot;,&quot;$pag30_nom&quot;)'><i class='fa fa-download fa-fw'></i>Hermanos</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='abrir_enlace(&quot;$pag12&quot;)'><i class='fa fa-print fa-fw'></i>7 a&ntilde;os</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='abrir_enlace_edad(&quot;$pag24&quot;)'><i class='fa fa-print fa-fw'></i>Por Edad</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='abrir_pagina_edad(&quot;$pag25&quot;)'><i class='fa fa-download fa-fw'></i>Por Edad</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='descargar(&quot;$pag14&quot;,&quot;$pag14_fol&quot;,&quot;$pag14_var&quot;,&quot;$pag14_nom&quot;)'><i class='fa fa-download fa-fw'></i>Para Seguros</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='abrir_enlace(&quot;$pag17&quot;)'><i class='fa fa-print fa-fw'></i>Libro Matrículas</button>
				<button type='button' class='bot_for' id='btndescargar_cancelaciones' onclick='descargar(&quot;$pag37&quot;,&quot;$pag37_fol&quot;,&quot;$pag37_var&quot;,&quot;$pag37_nom&quot;)'><i class='fa fa-download fa-fw'></i>Matriculas</button>				
			</div>
			<div id='formulario' style='text-align:left;'>
				<button type='button' class='bot_for' id='btndescargar' onclick='abrir_enlace(&quot;$pag10&quot;)'><i class='fa fa-print fa-fw'></i>DANE</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='abrir_enlace(&quot;$pag19&quot;)'><i class='fa fa-print fa-fw'></i>Libro Diplomas 9°</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='abrir_enlace(&quot;$pag20&quot;)'><i class='fa fa-print fa-fw'></i>Libro Diplomas 11°</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='abrir_enlace(&quot;$pag18&quot;)'><i class='fa fa-print fa-fw'></i>Libro Egresados</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='descargar(&quot;$pag34&quot;,&quot;$pag34_fol&quot;,&quot;$pag34_var&quot;,&quot;$pag34_nom&quot;)'><i class='fa fa-download fa-fw'></i>Inclusion</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='descargar(&quot;$pag35&quot;,&quot;$pag35_fol&quot;,&quot;$pag35_var&quot;,&quot;$pag35_nom&quot;)'><i class='fa fa-download fa-fw'></i>Hermanos Fuera del Colegio</button>
				<button type='button' class='bot_for' id='inf_not' onclick='descargar(&quot;$pag32&quot;,&quot;$pag32_fol&quot;,&quot;$pag32_var&quot;,&quot;$pag32_nom&quot;)'><i class='fa fa-download fa-fw'></i>Barrios / Estudiantes</button>				
			</div>";
		}
		$texto.="
			<div id='formulario' style='text-align:left;'>
				<button type='button' class='bot_for' id='btndescargar' onclick='abrir_enlace(&quot;$pag13&quot;)'><i class='fa fa-print fa-fw'></i>Cancelaciones</button>
				<button type='button' class='bot_for' id='btndescargar_cancelaciones' onclick='descargar(&quot;$pag36&quot;,&quot;$pag36_fol&quot;,&quot;$pag36_var&quot;,&quot;$pag36_nom&quot;)'><i class='fa fa-download fa-fw'></i>Cancelaciones</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='descargar(&quot;$pag40&quot;,&quot;$pag40_fol&quot;,&quot;$pag40_var&quot;,&quot;$pag40_nom&quot;)'><i class='fa fa-download fa-fw'></i>Cumpleaños</button>				
			</div>";
		if($_SESSION['cargo']=='Secretaría Académica'){
			$texto.="	
			<div id='encabezado'><h2>Maestros</h2></div>
			<div id='formulario' style='text-align:left;'>
				<button type='button' class='bot_for' id='protocolo' onclick='abrir_enlace(&quot;$pag2&quot;)'><i class='fa fa-print fa-fw'></i>Protocolización</button>
				<button type='button' class='bot_for' id='protocolo' onclick='abrir_enlace(&quot;$pag6&quot;)'><i class='fa fa-print fa-fw'></i>Carga Académica</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='abrir_enlace(&quot;$pag21&quot;)'><i class='fa fa-print fa-fw'></i>Directorio</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='descargar(&quot;$pag26&quot;,&quot;$pag26_fol&quot;,&quot;$pag26_var&quot;,&quot;$pag26_nom&quot;)'><i class='fa fa-download fa-fw'></i>Directorio</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='abrir_enlace(&quot;$pag15&quot;)'><i class='fa fa-print fa-fw'></i>Cumplea&ntilde;os</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='descargar(&quot;$pag38&quot;,&quot;$pag38_fol&quot;,&quot;$pag38_var&quot;,&quot;$pag38_nom&quot;)'><i class='fa fa-download fa-fw'></i>Cumpleaños</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='abrir_enlace(&quot;$pag11&quot;)'><i class='fa fa-print fa-fw'></i>DANE</button>
				<button type='button' class='bot_for' id='protocolo' onclick='abrir_enlace(&quot;$pag23&quot;)'><i class='fa fa-print fa-fw'></i>Listado</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='descargar(&quot;$pag28&quot;,&quot;$pag28_fol&quot;,&quot;$pag28_var&quot;,&quot;$pag28_nom&quot;)'><i class='fa fa-download fa-fw'></i>Estudios</button>
			</div>
			<div id='formulario' style='text-align:left;'>
				<button type='button' class='bot_for' id='btndescargar' onclick='descargar(&quot;$pag31&quot;,&quot;$pag31_fol&quot;,&quot;$pag31_var&quot;,&quot;$pag31_nom&quot;)'><i class='fa fa-download fa-fw'></i>Antig&uuml;edad</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='abrir_enlace(&quot;$pag39&quot;)'><i class='fa fa-print fa-fw'></i>EVI</button>
			</div>	
			<div id='encabezado'><h2>Personal</h2></div>
			<div id='formulario' style='text-align:left;'>
				<button type='button' class='bot_for' id='btndescargar' onclick='abrir_enlace(&quot;$pag22&quot;)'><i class='fa fa-print fa-fw'></i>Directorio</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='descargar(&quot;$pag27&quot;,&quot;$pag27_fol&quot;,&quot;$pag27_var&quot;,&quot;$pag27_nom&quot;)'><i class='fa fa-download fa-fw'></i>Directorio</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='abrir_enlace(&quot;$pag16&quot;)'><i class='fa fa-print fa-fw'></i>Cumplea&ntilde;os</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='descargar(&quot;$pag38&quot;,&quot;$pag38_fol&quot;,&quot;$pag38_var&quot;,&quot;$pag38_nom&quot;)'><i class='fa fa-download fa-fw'></i>Cumpleaños</button>
				
				<button type='button' class='bot_for' id='btndescargar' onclick='descargar(&quot;$pag29&quot;,&quot;$pag29_fol&quot;,&quot;$pag29_var&quot;,&quot;$pag29_nom&quot;)'><i class='fa fa-download fa-fw'></i>Estudios</button>
			</div>";
		}
		$texto.="
		</form>";		
		return $texto;
	}

	function secretaria_informes_estudiantes_lista_eps()
	{
		$texto= "<script>window.location='pdf/inf_lis_eps.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function secretaria_informes_estudiantes_directorio()
	{
		$texto= "<script>window.location='pdf/inf_dir_est.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function secretaria_informes_estudiantes_nuevos()
	{
		$texto= "<script>window.location='pdf/inf_lis_nue.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function secretaria_informes_estudiantes_libro()
	{
		$texto= "<script>window.location='pdf/inf_lib_val.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function secretaria_informes_estudiantes_familias()
	{
		$texto= "<script>window.location='pdf/inf_fam.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function secretaria_informes_estudiantes_dane()
	{
		$texto= "<script>window.location='pdf/inf_dane.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function secretaria_informes_estudiantes_7()
	{
		$texto= "<script>window.location='pdf/inf_lis_7.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function secretaria_informes_estudiantes_cancelados()
	{
		$texto= "<script>window.location='pdf/inf_lis_can.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function secretaria_informes_estudiantes_edad()
	{
		$texto= "<script>window.location='pdf/inf_lis_edad.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}
	function secretaria_informes_maestros_protocolizacion()
	{
		print "<script>alert('Este informe puede demorar unos minutos.')</script>";
		$texto= "<script>window.location='pdf/inf_pro.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function secretaria_informes_maestros_carga()
	{
		print "<script>alert('Este informe puede demorar unos minutos.')</script>";
		$texto= "<script>window.location='pdf/inf_car_aca.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}
	
	function secretaria_informes_maestros_dane()
	{
		print "<script>alert('Este informe puede demorar unos minutos.')</script>";
		$texto= "<script>window.location='pdf/inf_dane_mae.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}
	function secretaria_informes_maestros_cumpleanos()
	{
		print "<script>alert('Este informe puede demorar unos minutos.')</script>";
		$texto= "<script>window.location='pdf/inf_fec_cum_mae.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}
	
	function secretaria_informes_maestros_evi()
	{
		print "<script>alert('Este informe puede demorar unos minutos.')</script>";
		$texto= "<script>window.location='pdf/inf_evi_mae.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}
	function secretaria_informes_personal_cumpleanos()
	{
		print "<script>alert('Este informe puede demorar unos minutos.')</script>";
		$texto= "<script>window.location='pdf/inf_fec_cum_per.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}
	
	function secretaria_informes_estudiantes_libro_matriculas()
	{
		print "<script>alert('Este informe puede demorar unos minutos.')</script>";
		$texto= "<script>window.location='pdf/inf_lib_mat.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function secretaria_informes_estudiantes_libro_egresados()
	{
		$texto= "<script>window.location='pdf/inf_lib_egr.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}
	function secretaria_informes_estudiantes_libro_diplomas_9()
	{
		$texto= "<script>window.location='pdf/inf_lib_dip_9.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}
	function secretaria_informes_estudiantes_libro_diplomas_11()
	{
		$texto= "<script>window.location='pdf/inf_lib_dip_11.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}
	function secretaria_informes_maestros_directorio()
	{
		$texto= "<script>window.location='pdf/inf_mae_dir.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}
	function secretaria_informes_empleados_directorio()
	{
		$texto= "<script>window.location='pdf/inf_emp_dir.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}
	function secretaria_informes_maestros_secciones()
	{
		print "<script>nom_inf=prompt('Digite el título para el listado');
					   window.location='pdf/inf_mae_sec.php?cp={$_REQUEST['cp']}&ni=' + nom_inf;
			   </script>";
		
	}
	function secretaria_egresados($portal)
	{
		$ced=$_POST['txtbus'];
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$usu=$_SESSION['usu'];
		$tip=$_SESSION['tip'];
		$coo=$_SESSION['coo'];
		
		$letra=$_REQUEST['l'];
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt($portal.'_egresados');
		$pag1=$obj_fun->encrypt($portal.'_egresados_formulario');
		
		if($portal!='convivencia'){
			if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')){
				$texto="<div id='superior_lista'>";
				$texto.="<div id='superior_lista_boton1'>
<button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag1&quot;,&quot;&quot;,&quot;&quot;,&quot;$ano&quot;)'><i class='fa fa-plus fa-fw'></i> Crear</button></div>";
				$texto.="<div id='superior_lista_boton2'>
<button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag2&quot;)'><i class='fas fa-trash-alt'></i> Papelera</button></div>";
				$texto.="</div>";
			}
		}	
		$texto.="<div id='buscar'>
						<form name='frmbuscar' id='frmbuscar' method='post' action='page.php?p=$pag'>
							<Button type='Submit' class='bot_for'><i class='fa fa-search fa-fw'></i> Buscar Cédula</button>
							<input type='text' id='txtbus' name='txtbus' placeholder='99999999' required autocomplete='on'/>
						</form>
				</div>
				";
		$texto.="<div id='menu_buscar'>
				<ul>";
			
		for($i=65;$i<=90;$i++)
		{
			$l=chr($i);
			$texto.="<a href ='page.php?p=$pag&l=$l'><li>$l</li></a>";
		}
		$texto.="<a href ='page.php?p=$pag&l=%' title='TODOS'><li>*</li></a>";		
		$texto.="</ul>
				</div>";
		if($ced==""){	
			if (($letra=='')||($letra=='%'))
			{	
				$texto.="<div id='encabezado_lista'><h2>Egresados</h2></div>";
			}
			else
			{
				$texto.="<div id='encabezado_lista'><h2>Egresados Filtrados por $letra</h2></div>";
			}
		}else{
			$texto.="<div id='encabezado_lista'><h2>Egresados Filtrados por $ced</h2></div>";
		}
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		if($ced==""){
			$obj_bd->bd_consultar("Select * from m31t where (ape_est like '".$letra."%') and (ano='$ano') order by ano, ape_est");
		}else{
			$obj_bd->bd_consultar("Select * from m31t where (num_doc like '".$ced."%') order by ano, num_doc");
		}
		
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:15%'><h4>Año de promoción</h4></div>
						 <div id='col2' style='width:25%'><h4>Cédula</h4></div>
						 <div id='col3' style='width:51%'><h4>Nombre</h4></div>";
			if($portal!="convivencia"){
				$texto.="	 <div id='col4' style='width:3%'><img src='img/modificar.png' width='20' height='20' title='Señale un registro para modificar'></div>";
			}
			$texto.="</li>";
			
			$pag=$obj_fun->encrypt($portal.'_egresados_editar');

			$men='ELIMINAR';
			
			date_default_timezone_set("America/Bogota");
			$hor=date('H:i', time());
			$fec=date('Y-m-d', time());
			//$hor_mod_not=date("h:i",strtotime('+30 minute',strtotime($hor)));

			$i=1;
			$fondo=false;
			$fila=0;
	        $tot_ti=1;
			$obj_bd1 = new data();
			$obj_bd1->bd_base_gen();

			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();
				$ano_pro=$registro["ano"];
				$ced=$registro["num_doc"];
				$cedenc=$obj_fun->encrypt($ced);
				$ape1=$registro["ape_est"];
				$nom1=$registro["nom_est"];

				$nombre = $ape1." ".$nom1;
				
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.="";$texto.=">
							 <div id='col1' style='width:15%'>$ano_pro</div>
							 <div id='col2' style='width:25%'>{$ced}</div>
							 <div id='col3' style='width:51%; text-align:left'>$nombre</div>";
				if($portal!="convivencia"){
					$texto.="<div id='col4' style='width:3%'><a href='page.php?p=$pag&c=$cedenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/modificar.png' width='20' height='20' title='Modificar registro'></a></div>";
				}
				$texto.="	</div>
						 </li>";
				$i+=1;
				$fila++;
				$fondo=!$fondo;
			}

		}
		$texto.="</ul>
				</div>		
		";
		return $texto;	
	}

	function secretaria_egresados_formulario($portal)
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt($portal."_egresados_formulario_guardar");
		$texto="
				<div id='encabezado'><h2>Crear Egresado</h2></div>
				<div id='formulario'>
					<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
						<input type='hidden' id='txtnue' name='txtnue' value='1'>
						<ul>
							<li>
								<label for='txtano'>Año de Promoción:</label>
								<input type='number' id='txtano' name='txtano' placeholder='9999' required/>
							</li>
							<li>
								<label for='txtnum_act'>Número de Acta:</label>
								<input type='number' id='txtnum_act' name='txtnum_act' placeholder='9999' required/>
							</li>
							<li>
								<label for='txtpro'>Promoción:</label>
								<input type='text' id='txtpro' name='txtpro' placeholder='BIGÉSIMA TERCERA' required/>
							</li>
							<li>
								<label for='txtcod_est'>Código:</label>
								<input type='text' id='txtcod_est' name='txtcod_est' placeholder='Código del Egresado' required autocomplete='off'/>
							</li>
							<li>
								<label for='txtnum_doc'>Documento:</label>
								<input type='number' id='txtnum_doc' name='txtnum_doc' placeholder='999999999' required autocomplete='off'/>
							</li>
							<li>
								<label for='txtape_est'>Apellidos:</label>
								<input type='text' id='txtape_est' name='txtape_est' placeholder='Apellidos' required/>
							</li>
							<li>
								<label for='txtnom_est'>Nombres:</label>
								<input type='text' id='txtnom_est' name='txtnom_est' placeholder='Nombres' required/>
							</li>
							<li>
								<label for='txtdir'>Dirección:</label>
								<input type='text' id='txtdir' name='txtdir' placeholder='CRA 99 CALLE 99' required/>
							</li>
							<li>
								<label for='txtciu'>Ciudad:</label>
								<input type='text' id='txtciu' name='txtciu' placeholder='Ciudad' required/>
							</li>
							<li>
								<label for='txttel'>Teléfonos:</label>
								<input type='text' id='txttel' name='txttel' placeholder='99999999' required/>
							</li>
							<li>
								<label for='txtpos_car'>Carrera:</label>
								<select name='txtpos_car' id='txtpos_car' onChange='Agregar_opcion_select(this.id)'".$requerido.">
								  <option value=''>...</option>
								  <option value='-'>Agregar ...</option>";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base_gen();
						$obj_bd2->bd_consultar("SELECT pos_car FROM m31t group by pos_car order by pos_car");				
						if ($obj_bd2->numregistros > 0){		
							$i=1;
							while ($i<=$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();
								$pos_car=$registro2["pos_car"];
								$texto.="<option value='$pos_car'>$pos_car</option>";
								$i=$i+1;
							}
						}
						$texto.="</select>
							</li>
							<li>
								<label for='txtpos_ins'>Institución:</label>
								<select name='txtpos_ins' id='txtpos_ins' onChange='Agregar_opcion_select(this.id)'>
								  <option value=''>...</option>
								  <option value='-'>Agregar ...</option>";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base_gen();
						$obj_bd2->bd_consultar("SELECT pos_ins FROM m31t group by pos_ins order by pos_ins");				
						if ($obj_bd2->numregistros > 0){		
							$i=1;
							while ($i<=$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();
								$pos_ins=$registro2["pos_ins"];
								$texto.="<option value='$pos_ins'>$pos_ins</option>";
								$i=$i+1;
							}
						}
						$texto.="</select>
							</li>
							<li>
								<label for='txtfec_gra'>Fecha de Graduación:</label>
								<input type='date' id='txtfec_gra' name='txtfec_gra'/>
							</li>
							<li>
								<label for='txtcor'>Correo Electrónico:</label>
								<input type='email' id='txtcor' name='txtcor'/>
							</li>
							<li><br></li>
							";
		if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')){
			$texto.="		<li>	
								<button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
							</li>";
		}
		$texto.="			
						</ul>
					</form>
				</div>";
		return $texto;	
	}

	function secretaria_egresados_formulario_guardar($portal)
	{	
		$nue 		=trim($_POST['txtnue']);
		$ano		=trim($_POST['txtano']);
		$num_act	=trim($_POST['txtnum_act']);
		$pro		=trim($_POST['txtpro']);
		$cod_est	=trim($_POST['txtcod_est']);
		$num_doc	=trim($_POST['txtnum_doc']);
		$ape_est	=trim($_POST['txtape_est']);
		$nom_est	=trim($_POST['txtnom_est']);
		$dir		=trim($_POST['txtdir']);
		$ciu		=trim($_POST['txtciu']);
		$tel		=trim($_POST['txttel']);
		$pos_car	=trim($_POST['txtpos_car']);
		$pos_ins	=trim($_POST['txtpos_ins']);
		$fec_gra	=trim($_POST['txtfec_gra']);
		$cor		=trim($_POST['txtcor']);
		

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from m31t where (num_doc='$num_doc')");
		if ($obj_bd->numregistros > 0) 
		{
			if($nue=="1"){
				$texto='CÉDULA. \\n \\n Esta cédula ya se encuentra registrada en otro Egresado';
			}else{
				$obj_bd->bd_consultar("Select * from m31t where (cor='$cor')");
				if ($obj_bd->numregistros > 0)
				{
					$r = $obj_bd->bd_extraer();
					if($r["num_doc"]!=$num_doc){
						$texto='CORREO ELECTRÓNICO. \\n \\n Este Email ya se encuentra registrado en otro Egresado';
					}else{

						$obj_bd->bd_consultar("Select * from m31t where (ano='$ano') and ((num_act!='0') or (pro!=''))");
						if ($obj_bd->numregistros == 0){
							$condicion 	= "ano='$ano'"; 
							$valores	= "num_act='$num_act',pro='$pro',fec_gra='$fec_gra'"; 
							$obj_bd->bd_modificar_cond("m31t",$valores,$condicion);
						} 

						$condicion 	= "num_doc='$num_doc'"; 
						$valores	= "ano='$ano',num_act='$num_act',pro='$pro',cod_est='$cod_est',num_doc='$num_doc',ape_est='$ape_est',nom_est='$nom_est',dir='$dir',ciu='$ciu',tel='$tel',pos_car='$pos_car',pos_ins='$pos_ins',fec_gra='$fec_gra',cor='$cor'"; 
						$obj_bd->bd_modificar_cond("m31t",$valores,$condicion);

						$texto='MODIFICACIÓN DE EGRESADO. \\n \\n El egresado se ha modificado de forma satisfactoria';
					}
				}else{
					$condicion 	= "num_doc='$num_doc'"; 
					$valores	= "ano='$ano',num_act='$num_act',pro='$pro',cod_est='$cod_est',num_doc='$num_doc',ape_est='$ape_est',nom_est='$nom_est',dir='$dir',ciu='$ciu',tel='$tel',pos_car='$pos_car',pos_ins='$pos_ins',fec_gra='$fec_gra',cor='$cor'"; 
					$obj_bd->bd_modificar_cond("m31t",$valores,$condicion);
					$texto='MODIFICACIÓN DE EGRESADO. \\n \\n El egresado se ha modificado de forma satisfactoria';					
				}
			}
		}
		else
		{	
			$obj_bd->bd_consultar("Select * from m31t where (cor='$cor')");
			$texto="<h1>Correo Electrónico</h1>";
			if ($obj_bd->numregistros > 0)
			{
				$texto='CORREO ELECTRÓNICO. \\n \\n Este Email ya se encuentra registrado en otro Egresado';
			}
			else
			{	
			
				@session_start();
				$usu=$_SESSION['ced_pro'];
			
				date_default_timezone_set("America/Bogota");
				
				$fec=date('Y/m/d', time());
				$hor=date('H:i', time());
	
				$campos 	= "ano, num_act, pro, cod_est, num_doc, ape_est, nom_est, dir, ciu, tel, pos_car, pos_ins, fec_gra, cor"; 
				$valores	= "'$ano', '$num_act', '$pro', '$cod_est', '$num_doc', '$ape_est', '$nom_est', '$dir', '$ciu', '$tel', '$pos_car', '$pos_ins', '$fec_gra', '$cor'"; 
				$obj_bd->bd_insertar("m31t",$campos,$valores);
	
				$texto='CREACIÓN DE EGRESADO. \\n \\n El egresado se ha agregado de forma satisfactoria';
			}
		}
		$cp=$ano.";";
		$obj_fun= new functions();
		print "<script>alert('".$texto."')</script>";
		$pag=$portal.'_egresados';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."&cp=$cp'</script>";		
	}

	function secretaria_egresados_editar($portal)
	{
		$obj_fun= new functions();

		$var_cp=explode(";",$_REQUEST['c']);
		$cedenc=$var_cp[0];
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$ced=$obj_fun->decrypt($cedenc);
		$pag=$obj_fun->encrypt($portal."_egresados_formulario_guardar");

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from m31t where (num_doc='$ced')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$texto="
				<div id='encabezado'><h2>Modificar Egresado</h2></div>
				<div id='formulario' style='width: 75%; display:inline-block;'>
					<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
						<input type='hidden' id='txtnue' name='txtnue' value='0'>
						<input type='hidden' id='txtano' name='txtano' value='$ano'>
						<ul>
							<li>
								<label for='txtano'>Año de Promoción:</label>
								<input type='number' id='txtano' name='txtano' placeholder='9999' value='{$r['ano']}' required/>
							</li>
							<li>
								<label for='txtnum_act'>Número de Acta:</label>
								<input type='number' id='txtnum_act' name='txtnum_act' placeholder='9999' value='{$r['num_act']}' required/>
							</li>
							<li>
								<label for='txtnum_doc'>Documento:</label>
								<input type='number' id='txtnum_doc' name='txtnum_doc' placeholder='999999999'  value='{$r['num_doc']}' required autocomplete='off'/>
							</li>
							<li>
								<label for='txtpro'>Promoción:</label>
								<input type='text' id='txtpro' name='txtpro' placeholder='BIGÉSIMA TERCERA' value='{$r['pro']}' required/>
							</li>
							<li>
								<label for='txtcod_est'>Código:</label>
								<input type='text' id='txtcod_est' name='txtcod_est' placeholder='Código del Egresado'  value='{$r['cod_est']}' required autocomplete='off'/>
							</li>
							<li>
								<label for='txtape_est'>Apellidos:</label>
								<input type='text' id='txtape_est' name='txtape_est' placeholder='Apellidos' value='{$r['ape_est']}' required/>
							</li>
							<li>
								<label for='txtnom_est'>Nombres:</label>
								<input type='text' id='txtnom_est' name='txtnom_est' placeholder='Nombres' value='{$r['nom_est']}' required/>
							</li>
							<li>
								<label for='txtdir'>Dirección:</label>
								<input type='text' id='txtdir' name='txtdir' placeholder='CRA 99 CALLE 99' value='{$r['dir']}' required/>
							</li>
							<li>
								<label for='txtciu'>Ciudad:</label>
								<input type='text' id='txtciu' name='txtciu' placeholder='Ciudad' value='{$r['ciu']}' required/>
							</li>
							<li>
								<label for='txttel'>Teléfonos:</label>
								<input type='text' id='txttel' name='txttel' placeholder='99999999' value='{$r['tel']}' required/>
							</li>
							<li>
								<label for='txtpos_car'>Carrera:</label>
								<select name='txtpos_car' id='txtpos_car' onChange='Agregar_opcion_select(this.id)'>
								  <option value=''>...</option>
								  <option value='-'>Agregar ...</option>";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base_gen();
						$obj_bd2->bd_consultar("SELECT pos_car FROM m31t group by pos_car order by pos_car");				
						if ($obj_bd2->numregistros > 0){		
							$i=1;
							while ($i<=$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();		  
								$pos_car=$registro2["pos_car"];
								$texto.="<option value='$pos_car'";if($pos_car==$r['pos_car']){$texto.=" selected";}$texto.=">$pos_car</option>";
								$i=$i+1;
							}
						}
						$texto.="</select>
							</li>
							<li>
								<label for='txtpos_ins'>Institución:</label>
								<select name='txtpos_ins' id='txtpos_ins' onChange='Agregar_opcion_select(this.id)'>
								  <option value=''>...</option>
								  <option value='-'>Agregar ...</option>";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base_gen();
						$obj_bd2->bd_consultar("SELECT pos_ins FROM m31t group by pos_ins order by pos_ins");				
						if ($obj_bd2->numregistros > 0){		
							$i=1;
							while ($i<=$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();		  
								$pos_ins=$registro2["pos_ins"];
								$texto.="<option value='$pos_ins'";if($pos_ins==$r['pos_ins']){$texto.=" selected";}$texto.=">$pos_ins</option>";
								$i=$i+1;
							}
						}
						$texto.="</select>
							</li>
							<li>
								<label for='txtfec_gra'>Fecha de Graduación:</label>
								<input type='date' id='txtfec_gra' name='txtfec_gra' value='{$r['fec_gra']}'/>
							</li>
							<li>
								<label for='txtcor'>Correo Electrónico:</label>
								<input type='email' id='txtcor' name='txtcor' value='{$r['cor']}'/>
							</li>
							<li><br></li>
							";
			if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')){
				$texto.="		<li>	
									<button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
								</li>";
			}
			$texto.="			
						</ul>
					</form>
				</div>";
			$carpeta="img/fotos_".$_SESSION['ie']."/";
			$archivo=$r['cod_est'].".JPG";
			if(!file_exists($carpeta.$archivo)){
				$archivo=$r['cod_est'].".jpg";
				if(!file_exists($carpeta.$archivo)){
					$carpeta="img/";
					$archivo="sin_foto.jpg";
				}
			}
			$texto.="<div id='foto_formulario'>
						<div id='foto' style='position:relative'> 
							<img src='".$carpeta.$archivo."?".filemtime($carpeta.$archivo)."' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
						";
			$texto.="</div>";

		}
		return $texto;	
	}

	
	function secretaria_matriculas_listado_inscritos($portal)
	{
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_lec'];
		$pag3="pdf/inf_ins.php";
		$letra=$_REQUEST['l'];
		$obj_fun= new functions();
		$texto="<div id='encabezado_lista'><h2 style='display:inline-block;'>Estudiantes Inscritos para el año $ano_mat</h2><div id='superior_lista_boton2' style='display:inline-block;'><button type='button' class='bot_for' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Imprimir</button></div></div>";

		$texto.="<div id='listado'>
					<ul>";
		$env_doc=0;
		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();
		$obj_bd1->bd_consultar("Select * from m32t where (env_vir='1') and (ins='1') order by cod, des");
		if ($obj_bd1->numregistros > 0){
			$env_doc=1;
		}
		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd1->bd_base($obj_bd1->bdatos_pacad.$ano_mat);

		$obj_bd->bd_consultar("Select gru, niv from m03t order by CAST(niv AS SIGNED), gru");
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:3%'><h4>N°</h4></div>
						 <div id='col2' style='width:7%'><h4>Grupo</h4></div>
						 <div id='col3' style='width:20%'><h4>Sin Finalizar Inscripción</h4></div>
						 <div id='col4' style='width:10%'><h4>Inscritos</h4></div>
						 <div id='col5' style='width:10%'><h4>Admitidos</h4></div>
						 <div id='col6' style='width:10%'><h4>Matrículados</h4></div>
						 <div id='col7' style='width:10%'><h4>NO Admitidos</h4></div>
						 <div id='col8' style='width:10%'><h4>Canceló Proceso</h4></div>
						 <div id='col9' style='width:3%'><img src='img/modificar.png' width='20' height='20' title='Señale un registro para Ver Grupo'></div>";
			if(($_SESSION['cargo']=='Secretaría Académica')||($_SESSION['cargo']=='Rector')||($_SESSION['org_adm']=='1')){
				$texto.="<div id='col10' style='width:3%'><img src='img/listados.png' width='20' height='20' title='Señale un registro para Ver Informe'></div>";
			}
			$texto.="</li>";
			$pag1=$obj_fun->encrypt($portal.'_matriculas_listado_inscritos_grupo');
			$pag2="pdf/inf_ins_con.php";

			$men='';
			
			date_default_timezone_set("America/Bogota");
			$hor=date('H:i', time());
			$fec=date('Y-m-d', time());
			//$hor_mod_not=date("h:i",strtotime('+30 minute',strtotime($hor)));

			$i=1;
			$tot_ins=0;
			$tot_adm=0;
			$tot_no_adm=0;
			$tot_mat=0;
			$tot_can_proc=0;
			$fondo=false;
			$fila=0;
	        $tot_ti=2;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$gru=$registro["gru"];
				$gruenc=$obj_fun->encrypt($gru);

				$ini_ins=0;
				$ins=0;
				$adm=0;
				$no_adm=0;
				$mat=0;
				$can_proc=0;

				$sql="Select gru, count(cod_est), niv from m10t where (nue='1') and (mat='') and (can='') and ((ins='')";
				if($_SESSION['pag_ins']=='1'){
					$sql.=" or (pag_ins='')";
				}
				if($env_doc==1){
					$sql.=" or (env_doc_adm='')";
				}
				$sql.=") group by gru, niv HAVING (gru='$gru')";
				$obj_bd1->bd_consultar($sql);
				if ($obj_bd1->numregistros > 0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$ini_ins=$registro1[1];
				}
				$sql="Select gru, count(cod_est), niv from m10t where (nue='1') and (mat='') and (can='') and (ins='1')";
				if($_SESSION['pag_ins']=='1'){
					$sql.=" and (pag_ins='1')";
				}
				if(($_SESSION['doc_ins']=='1')&&($env_doc==1)){
					$sql.=" and (env_doc_adm='1')";
				}
				$sql.=" group by gru, niv HAVING (gru='$gru')";
				$obj_bd1->bd_consultar($sql);
				if ($obj_bd1->numregistros > 0){
					$registro1 = $obj_bd1->bd_extraer();
					$ins=$registro1[1];
				}

				$obj_bd1->bd_consultar("Select gru, count(cod_est), niv from m10t where (nue='1') and (adm='1') group by gru, niv HAVING (gru='$gru')");
				if ($obj_bd1->numregistros > 0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$adm=$registro1[1];
				}
				$obj_bd1->bd_consultar("Select gru, count(cod_est), niv from m10t where (nue='1') and (mat='1') and (can='') and (adm='1') group by gru, niv HAVING (gru='$gru')");
				if ($obj_bd1->numregistros > 0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$mat=$registro1[1];
				}
				$obj_bd1->bd_consultar("Select gru, count(cod_est), niv from m10t where (nue='1') and (adm='2') group by gru, niv HAVING (gru='$gru')");
				if ($obj_bd1->numregistros > 0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$no_adm=$registro1[1];
				}
				$obj_bd1->bd_consultar("Select gru, count(cod_est), niv from m10t where (nue='1') and (adm='3') group by gru, niv HAVING (gru='$gru')");
				if ($obj_bd1->numregistros > 0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$can_proc=$registro1[1];
				}
				
				if(($ini_ins!=0)||($ins!=0)||($adm!=0)||($mat!=0)||($can_proc!=0)){
					$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
								<div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
									<div id='col1' style='width:3%'>".($fila+1)."</div>
									<div id='col2' style='width:7%'>{$gru}</div>
									<div id='col3' style='width:20%'>{$ini_ins}</div>
									<div id='col4' style='width:10%'>{$ins}</div>
									<div id='col5' style='width:10%'>{$adm}</div>
									<div id='col6' style='width:10%'>{$mat}</div>
									<div id='col7' style='width:10%'>{$no_adm}</div>
									<div id='col8' style='width:10%'>{$can_proc}</div>
									<div id='col9' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag1&quot;,&quot;$gruenc&quot;)'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/modificar.png' width='20' height='20' title='Ver Grupo'></a></div>";
					if(($_SESSION['cargo']=='Secretaría Académica')||($_SESSION['cargo']=='Rector')||($_SESSION['org_adm']=='1')){
									$cp=$gru;
						$texto.="	<div id='col10' style='width:3%'><a href='#' onclick='abrir_ventana(&quot;$pag2&quot;,&quot;$cp&quot;)'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/listados.png' width='20' height='20' title='Informe de Conceptos'></a></div>";
					}
					$texto.="	</div>
							 </li>";
					$tot_adm+=$adm;
					$tot_no_adm+=$no_adm;
					$tot_ini_ins+=$ini_ins;
					$tot_ins+=$ins;
					$tot_mat+=$mat;
					$tot_can_proc+=$can_proc;
					$fila++;
					$fondo=!$fondo;
				}
				$i+=1;
				
			}
			$texto.="<li>
						 <div id='col1' style='width:3%'></div>
						 <div id='col2' style='width:7%'><h4>TOTAL</h4></div>
						 <div id='col3' style='width:20%'><h4>$tot_ini_ins</h4></div>
						 <div id='col4' style='width:10%'><h4>$tot_ins</h4></div>
						 <div id='col5' style='width:10%'><h4>$tot_adm</h4></div>
						 <div id='col6' style='width:10%'><h4>$tot_mat</h4></div>
						 <div id='col7' style='width:10%'><h4>$tot_no_adm</h4></div>
						 <div id='col8' style='width:10%'><h4>$tot_can_proc</h4></div>
						 <div id='col9' style='width:3%'></div>
						 <div id='col9' style='width:3%'></div>";						 
			$texto.="</li>";
		}
		$texto.="</ul>
				</div>		
		";
		return $texto;	
	}

	function secretaria_matriculas_listado_inscritos_grupo($portal)
	{
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_lec'];
		
		$gruenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$gru=$obj_fun->decrypt($gruenc);

		$obj_fun= new functions();
		$texto.="<div id='encabezado_lista'><h2>Estudiantes Inscritos para el año $ano_mat Grupo $gru</h2></div>";

		$texto.="<div id='listado'>
					<ul>";
		$env_doc=0;
		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();
		$obj_bd1->bd_consultar("Select * from m32t where (env_vir='1') and (ins='1') order by cod, des");
		if ($obj_bd1->numregistros > 0){
			$env_doc=1;
		}
		$obj_bd = new data();
		$obj_bd1 = new data();

		$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano_mat);
		$obj_bd1->bd_base($obj_bd1->bdatos_pacad.$ano_mat);

		$obj_bd->bd_consultar("Select * from m10t where (nue='1') and (gru='$gru') and (can='') order by gru, ape_est, nom_est");
		if ($obj_bd->numregistros > 0)
		{
			$texto.="
					<li>
						 <div id='col1' style='width:3%;'><h4>N°</h4></div>
						 <div id='col2' style='width:8%;'><h4>Código</h4></div>
						 <div id='col3' style='width:16%;'><h4>Apellidos</h4></div>
						 <div id='col4' style='width:16%;'><h4>Nombre</h4></div>
						 <div id='col5' style='width:7%;'><h4>Datos Aspirante</h4></div>";
			if($_SESSION['pag_ins']=='1'){
				$texto.="<div id='col6' style='width:8%;'><h4>Pago Inscripción</h4></div>";
			}
			if(($_SESSION['doc_ins']=='1')&&($env_doc==1)){
				$texto.="<div id='col7' style='width:10%;'><h4>Envío de Documentos</h4></div>";
			}
			$texto.="	 <div id='col8' style='width:7%;'><h4>Admitido</h4></div>";
			$texto.="	 <div id='col9' style='width:7%;'><h4>Matriculó</h4></div>";

			if(($_SESSION['cargo']=='Secretaría Académica')||($_SESSION['cargo']=='Rector')||($_SESSION['org_adm']=='1')){			 
				$texto.="<div id='col10' style='width:3%; height: 50px;'><img src='img/prog.png' width='20' height='20' title='Señale un registro para ver los datos'></div>";
			}
			if($_SESSION['cargo']=='Rector'){
				$texto.="<div id='col11' style='width:3%; height: 50px;'><img src='img/autoriza.png' width='20' height='20' title='Señale un registro para autorizar la Admisión'></div>";
			}else{
				if(($_SESSION['cargo']=='Secretaría Académica')||($_SESSION['cargo']=='Rector')||($_SESSION['org_adm']=='1')||($_SESSION['con_des_hum_adm']=='1')||($_SESSION['con_eco_adm']=='1')){			 
					$texto.="<div id='col11' style='width:3%; height: 50px;'><img src='img/autoriza.png' width='20' height='20' title='Señale un registro para ver Documentos de Admisión'></div>";
				}
			}
			if(($_SESSION['cargo']=='Secretaría Académica')||($_SESSION['org_adm']=='1')){			 
				$texto.="<div id='col12' style='width:3%; height: 50px;'><img src='img/email.png' width='20' height='20' title='Señale un registro para Enviar Cita a Acudientes'></div>";
			}
			if(($_SESSION['cargo']=='Secretaría Académica')||($_SESSION['org_adm']=='1')||($_SESSION['cargo']=='Rector')){			 
				$texto.="<div id='col13' style='width:3%; height: 50px;'><img src='img/salida.png' width='20' height='20' title='Señale un registro para Enviar Cancelar el proceso de admisión'></div>";
			}
			$texto.="<div id='col14' style='width:3%; height: 50px;'><img src='img/users.png' width='20' height='20' title='Señale un registro para Enviar Citación'></div>";

			$texto.="</li>";

			$pag1=$obj_fun->encrypt('secretaria_estudiantes_formulario');
			$pag2=$obj_fun->encrypt('secretaria_matriculas_listado_inscritos_grupo_admision');
			$pag3=$obj_fun->encrypt('secretaria_matriculas_listado_inscritos_grupo_documentos');
			$pag4=$obj_fun->encrypt('secretaria_matriculas_listado_inscritos_grupo_email');
			$pag5=$obj_fun->encrypt('secretaria_matriculas_listado_inscritos_grupo_cancelar');
			$pag6=$obj_fun->encrypt('secretaria_matriculas_listado_inscritos_grupo_citar');

			$men='ELIMINAR';
			$men5='CANCELAR ADMISIÓN';
			
			date_default_timezone_set("America/Bogota");
			$hor=date('H:i', time());
			$fec=date('Y-m-d', time());
			//$hor_mod_not=date("h:i",strtotime('+30 minute',strtotime($hor)));

			$i=1;
			$fondo=false;
			$fila=0;
	        $tot_ti=5;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();
				$id=$registro["id"];		  
				$cod_est=$registro["cod_est"];
				$codenc=$obj_fun->encrypt($cod_est);
				$gru=$registro["gru"];
				$ape1=$registro["ape_est"];
				$nom1=$registro["nom_est"];
				$fol_mat=$registro["fol_mat"];
				$usu_mat=$registro["usu_mat"];
				if($registro['adm']=='3'){
					$usu_mat=$registro["usu_can_adm"];
				}
				$nombre_profesor="";
				$obj_bd1->bd_consultar("Select * from m02t where (ced_pro='$usu_mat') LIMIT 1");
				if ($obj_bd1->numregistros == 0){
					$obj_bd1->bd_consultar("Select * from m02t_eli where (ced_pro='$usu_mat') LIMIT 1");
					if ($obj_bd1->numregistros == 0){
						$obj_bd1->bd_consultar("Select * from m09t where (ced_pro='$usu_mat') LIMIT 1");
						if ($obj_bd1->numregistros == 0){
							$obj_bd1->bd_consultar("Select * from m09t_eli where (ced_pro='$usu_mat') LIMIT 1");
							if ($obj_bd1->numregistros == 0){
								$obj_bd1->bd_base($this->bdatos_pacad.($ano_mat-1));
								$obj_bd1->bd_consultar("Select * from m02t where (ced_pro='$usu_mat') LIMIT 1");
								if ($obj_bd1->numregistros == 0){
									$obj_bd1->bd_consultar("Select * from m02t_eli where (ced_pro='$usu_mat') LIMIT 1");
									if ($obj_bd1->numregistros == 0){
										$obj_bd1->bd_consultar("Select * from m09t where (ced_pro='$usu_mat') LIMIT 1");
										if ($obj_bd1->numregistros == 0){
											$obj_bd1->bd_consultar("Select * from m09t_eli where (ced_pro='$usu_mat') LIMIT 1");
										}
									}
								}
								$obj_bd1->bd_base($this->bdatos_pacad.$ano_mat);
							}
						}
					}
				}	
				if ($obj_bd1->numregistros > 0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					if($registro['adm']=='3'){
						$nombre_profesor="Canceló el proceso de admisión ->".$registro1['nom_pro']." ".$registro1['ape_pro'];
					}else{
						$nombre_profesor="Matriculó ->".$registro1['nom_pro']." ".$registro1['ape_pro'];
					}
				}
				$texto.="<li ";if($nombre_profesor!=""){$texto.="title='".$nombre_profesor."'";}$texto.="onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' title=''>
							<div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:3%'>{$i}</div>
							 <div id='col2' style='width:8%'>{$cod_est}</div>
							 <div id='col3' style='width:16%'>{$ape1}</div>
							 <div id='col4' style='width:16%'>{$nom1}</div>";
				$clase_autorizado="style='opacity:1; filter:alpha(opacity=100);' class='parpadea' name='parpadeante'";
				$texto.="	<div id='col5' style='width:7%'>";if($registro['ins']=='1'){$texto.="<img src='img/chulito.png' height='10px'>";}else{$texto.="<img ".$clase_autorizado." src='img/requerimientos.png' width='20' height='20'>";}$texto.="</div>";
				if($_SESSION['pag_ins']=='1'){
					$texto.="<div id='col6' style='width:8%'>";if($registro['pag_ins']=='1'){$texto.="<img src='img/chulito.png' height='10px'>";}else{$texto.="<img ".$clase_autorizado." src='img/requerimientos.png' width='20' height='20'>";}$texto.="</div>";
				}
				if(($_SESSION['doc_ins']=='1')&&($env_doc==1)){
					$texto.="<div id='col7' style='width:10%'>";if($registro['env_doc_adm']=='1'){$texto.="<img src='img/chulito.png' height='10px'>";}else{$texto.="<img ".$clase_autorizado." src='img/requerimientos.png' width='20' height='20'>";}$texto.="</div>";
				}
				$texto.="	<div id='col8' style='width:7%'>";if($registro['adm']=='1'){$texto.="<img src='img/chulito.png' height='10px'>";}else{if($registro['adm']=='2'){$texto.="<img src='img/mal.png' height='10px'>";}else{if($registro['adm']=='3'){$texto.="<img src='img/salida.png' height='20px'>";}else{$texto.="<img ".$clase_autorizado." src='img/requerimientos.png' width='20' height='20'>";}}}$texto.="</div>";
				$texto.="	<div id='col9' style='width:7%'>";if(($registro['adm']=='2')||($registro['adm']=='3')){$texto.="<img src='img/mal.png' height='10px'>";}else{if($registro['mat']=='1'){$texto.="<img src='img/chulito.png' height='10px'>";}else{$texto.="<img ".$clase_autorizado." src='img/requerimientos.png' width='20' height='20'>";}}$texto.="</div>";
				if(($_SESSION['cargo']=='Secretaría Académica')||($_SESSION['cargo']=='Rector')||($_SESSION['org_adm']=='1')){			 
					$texto.="<div id='col10' style='width:3%'><a href='#' onclick='abrir_enlace(&quot;$pag1&quot;,&quot;&quot;,&quot;&quot;,&quot;$id&quot;)'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/prog.png' width='20' height='20' title='Ver datos del aspirante'></a></div>";
				}
				if($_SESSION['cargo']=='Rector'){
					$texto.="<div id='col11' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;&quot;,&quot;$pag2&quot;,&quot;$codenc&quot;)'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/autoriza.png' width='20' height='20' title='Admisión del aspirante'></a></div>";
				}else{
					if(($_SESSION['cargo']=='Secretaría Académica')||($_SESSION['cargo']=='Rector')||($_SESSION['org_adm']=='1')||($_SESSION['con_des_hum_adm']=='1')||($_SESSION['con_eco_adm']=='1')){
						$texto.="<div id='col11' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;&quot;,&quot;$pag3&quot;,&quot;$codenc&quot;)'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/autoriza.png' width='20' height='20' title='Documentos del aspirante'></a></div>";
					}
				}
				if(($_SESSION['cargo']=='Secretaría Académica')||($_SESSION['org_adm']=='1')){
					$texto.="<div id='col12' style='width:3%'><a href='#' onclick='enviar_correo_acudientes_admision(&quot;$pag4&quot;,&quot;$codenc&quot;)'><img id='icono_listado".$fila."_2' style='visibility : hidden;' class='ocultar' src='img/email.png' width='20' height='20' title='Enviar Email a acudientes'></a></div>";
				}
				if((($_SESSION['cargo']=='Secretaría Académica')||($_SESSION['org_adm']=='1')||($_SESSION['cargo']=='Rector'))){
					$texto.="<div id='col13' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men5&quot;,&quot;$pag5&quot;,&quot;$codenc&quot;)'><img id='icono_listado".$fila."_3' style='visibility : hidden;' class='ocultar' src='img/salida.png' width='20' height='20' title='Cancelar el proceso de admisión'></a></div>";
				}else{
					$texto.="<div id='col13' style='width:3%'></div>";
				}
				$texto.="	 <div id='col14' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;&quot;,&quot;$pag6&quot;,&quot;$codenc&quot;)'><img id='icono_listado".$fila."_4' style='visibility : hidden;' class='ocultar' src='img/users.png' width='20' height='20' title='Enviar Citación'></a></div>";
				$texto.="	</div>
						 </li>";
				$i+=1;
				$fila++;
				$fondo=!$fondo;
			}

		}
		$texto.="</ul>
				</div>		
		";
		return $texto;	
	}

	function secretaria_matriculas_listado_inscritos_grupo_admision()
	{
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_lec'];

		$codenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$cod_est=$obj_fun->decrypt($codenc);

		$obj_bd = new data();
		if($nue==1){
			$obj_bd->bd_base($this->bdatos_pacad.$ano_mat);
		}
		
		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();

		$obj_bd2 = new data();
		$obj_bd2->bd_base_gen();

		$obj_bd->bd_consultar("Select * from m10t where (cod_est='$cod_est')");
		if ($obj_bd->numregistros > 0){
			$registro = $obj_bd->bd_extraer();
			$gru=$registro["gru"];
			$ape1=$registro["ape_est"];
			$nom1=$registro["nom_est"];

			$con_des_hum="";
			$usu_con_des_hum="";
			$fec_con_des_hum="";
			$hor_con_des_hum="";
			$con_car="";
			$usu_con_car="";
			$fec_con_car="";
			$hor_con_car="";

			$obj_bd2->bd_consultar("SELECT * FROM m46t where (cod_est='$cod_est')");
			if ($obj_bd2->numregistros > 0){
				$registro2 = $obj_bd2->bd_extraer();
				$con_des_hum=$registro2["con_des_hum"];
				$usu_con_des_hum=$registro2["usu_con_des_hum"];
				$fec_con_des_hum=$registro2["fec_con_des_hum"];
				$hor_con_des_hum=$registro2["hor_con_des_hum"];
				$con_car=$registro2["con_car"];
				$usu_con_car=$registro2["usu_con_car"];
				$fec_con_car=$registro2["fec_con_car"];
				$hor_con_car=$registro2["hor_con_car"];
				$des_mat=$registro2["des_mat"];
				$aco_aca=$registro2["aco_aca"];
				$aco_dis=$registro2["aco_dis"];
				$aco_psi=$registro2["aco_psi"];
			}
			$pag=$obj_fun->encrypt('secretaria_matriculas_listado_inscritos_grupo_admision_guardar');
			$cp=$codenc.";1";
			$texto.="
			<form action='page.php?p=$pag&cp=$cp' method='post' name='frmdoc_mat'>
				<input type='hidden' id='txttip_adm' name='txttip_adm' value = '1'>
				<div id='encabezado'><h2>ADMISIÓN DE ASPIRANTES</h2></div>
				<div id='formulario'>
					<input type='hidden' id='txtcod' name='txtcod' value='$cod_est'>
					<ul>
						<li>
							<label>Código:</label>
							<input type='text' readonly value='$cod_est'>
						</li>
						<li>
							<label>Nombre:</label>
							<input type='text' readonly value='".$ape1." ".$nom1."'>
						</li>
						<li>
							<label>Grupo:</label>
							<input type='text' readonly value='$gru'>
						</li>
					</ul>
				</div>";
			
				$texto.="
				<div id='encabezado'><h2>CONCEPTO PEDAGÓGICO</h2></div>
				<div id='formulario'>
					<ul>
						<li>
							<textarea style='width:100%;' id='txtcon_des_hum' name='txtcon_des_hum' placeholder='Concepto emitido por el profesional encargado' title='$usu_con_des_hum $fec_con_des_hum $hor_con_des_hum'>$con_des_hum</textarea>
						</li>
						<li>
							<label>Acompañamiento Sugerido:</label>
							<div style='width: 20%; display:inline-block;'>
								<label style='width: 50%;' >Académico</label>
								<input style='width: 50%;' type='checkbox' name='chkaco_aca' id='chkaco_aca' value='1' ";if($aco_aca=="1"){$texto.="checked";}$texto.=" ><label for='chkaco_aca' id='lblchkaco_aca' title='Solicitar Acompañamiento Académico'><span></span></label>
							</div>
							<div style='width: 20%; display:inline-block;'>
								<label style='width: 50%;' >Disciplinario</label>
								<input style='width: 50%;' type='checkbox' name='chkaco_dis' id='chkaco_dis' value='1' ";if($aco_dis=="1"){$texto.="checked";}$texto.=" ><label for='chkaco_dis' id='lblchkaco_dis' title='Solicitar Acompañamiento Disciplinario'><span></span></label>
							</div>
							<div style='width: 20%; display:inline-block;'>
								<label style='width: 50%;' >Psicológico</label>
								<input style='width: 50%;' type='checkbox' name='chkaco_psi' id='chkaco_psi' value='1' ";if($aco_psi=="1"){$texto.="checked";}$texto.=" ><label for='chkaco_psi' id='lblchkaco_psi' title='Solicitar Acompañamiento Psicológico'><span></span></label>
							</div>
						</li>
					</ul>
				</div>";
				$texto.="
				<div id='encabezado'><h2>CONCEPTO ECONÓMICO</h2></div>
				<div id='formulario'>
					<ul>
						<li>
							<textarea style='width:100%;' id='txtcon_car' name='txtcon_car' placeholder='Concepto emitido por el profesional encargado' title='$usu_con_car $fec_con_car $hor_con_car'>$con_car</textarea>
						</li>";
				if(($_SESSION['cargo']=='Rector')){
					$texto.="
						<li>
							<label for='cbodes_mat'>Descuento en Matrícula:</label>";
				$texto.="	<select name='cbodes_mat' id='cbodes_mat'>
									<option value='0'>...</option>";
								$obj_bd2 = new data();
								$obj_bd2->bd_base_sola($obj_bd2->bdatos_car.$_SESSION['ie']);
								$obj_bd2->bd_consultar("SELECT cp0, cp1 FROM m05t order by cp1");				
								if ($obj_bd2->numregistros > 0){		
									$i=1;
									while ($i<=$obj_bd2->numregistros){
										$registro2 = $obj_bd2->bd_extraer();		  
										$cod=$registro2["cp0"];
										$des=$registro2["cp1"];
										$texto.="<option value='$cod'";if($des_mat==$cod){$texto.=" selected";}$texto.=">$des</option>";
										$i=$i+1;
									}
								}
				$texto.="	</select>
						</li>";
				}
				$texto.="
					</ul>
				</div>";
			if(($_SESSION['cargo']=='Rector')){
				$obj_bd1->bd_consultar("SELECT * FROM m32t where (env_vir='1') and (ins='1') order by cod, des");
			}
			if ($obj_bd1->numregistros > 0){
				$j=0;
				$texto.="
					<div id='encabezado'><h2>DOCUMENTOS DE ADMISIÓN</h2></div>
					<div id='formulario' style='width:75%; display:inline-block;'>
						<ul>
							<li><br></li>
						";
				while ($j<$obj_bd1->numregistros){
					$registro1 = $obj_bd1->bd_extraer();
					$cod=$registro1["cod"];
					$des=$registro1["des"];
					$sig=$registro1["sig"];
					$obl=$registro1["obl"];
					$ins=$registro1["ins"];
					$env_vir=$registro1["env_vir"];
					$nom_vir=$registro1["nom_vir"];
					$req_adj=$registro1["req_adj"];
					$con_enf=$registro1["con_enf"];

					/*if(($_SESSION['tip']==5)&&($con_enf!="1")){
						goto continua;
					}*/
					$mot_no_rec="";
					$rec="";
					$obj_bd2->bd_consultar("SELECT * FROM m33t where (cod_est='$cod_est') and (cod_doc='$cod')");
					if ($obj_bd2->numregistros > 0){
						$registro2 = $obj_bd2->bd_extraer();
						$rec=$registro2["rec"];
						$mot_no_rec=$registro2["mot_no_rec"];
					}

					$texto.="<li>";
						
					$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/inscripcion/";
				    $ficheros1  = scandir($carpeta);
				    $enlace_archivo="";
					foreach ($ficheros1 as $archivo){
						if(!is_dir($archivo)){
							$path = pathinfo($archivo);
							if($path['filename'] ==$nom_vir){ 
								$enlace_archivo="<div style='width: 20%; display: inline-block;'><a href='".$carpeta.$archivo."?".filemtime($carpeta.$archivo)."' target='_blank' style='font-size:1.5em;'><i class='fa fa-print fa-fw'></i> ".$path['filename']."</a></div>";
								
								$enlace_archivo.="
											<div style='width: 10%; display: inline-block;'>
												<input style='width: 10%;' type='checkbox' name='chknom_arc_".$j."' id='chknom_arc_".$j."' value='1' onChange='verificar_motivo_rechazo(&quot;$j&quot;)'";if($rec=="1"){$enlace_archivo.=" checked";}$enlace_archivo.="><label for='chknom_arc_".$j."' id='lblchknom_arc_".$j."' title='Active la casilla si ACEPTA este documento'><span></span></label>
											</div>";

								if($rec!="1"){
									$enlace_archivo.="
											<div id='divmot_rec_".$j."' style='width: 50%; display: inline-block;'>
												 <input type='text' style='width: 100%;' name='txtmot_rec_".$j."' id='txtmot_rec_".$j."' readonly value='$mot_no_rec'>
											</div>";
								}
							}
				   		}
					}
					$texto.=$enlace_archivo."
							</li><br>";
			continua:
					$j++;
				}
			}
			$texto.="	<input type='hidden' id='txtcan_doc' name='txtcan_doc' value='$j'>";			
			$texto.="		
						<li><br></li><input type='hidden' id='txtcan_doc_vir' name='txtcan_doc_vir' value='$j'>
						<li style='display:inline-block;'>";
			
			$mensaje1="¿El Aspirante fue ADMITIDO ?";
			$mensaje2="¿El Aspirante fue RECHAZADO ?";
			$mensaje3="¿El Aspirante CANCELÓ EL PROCESO ?";
			
			$combo_descuento = "cbodes_mat";
			$texto.="	<button type='submit' class='bot_for' id='admitido'><i class='far fa-paper-plane'></i> Admitido</button>";
			$texto.="	</li>
						<li style='display:inline-block;'>";
			$cp1=$codenc.";2";
			$texto.="	<button type='button' class='bot_for' id='no_admitido' onclick='noadmitido(&quot;$mensaje2&quot;,this.id)'>NO Admitido</button>";
			$texto.="	</li>
						<li style='display:inline-block;'>";
			$cp1=$codenc.";3";
			$texto.="	<button type='button' class='bot_for' id='cancelado' onclick='canceloAdmision(&quot;$mensaje3&quot;,this.id)'>Canceló el Proceso</button>";
			$texto.="	</li>
					</ul>
				</div>
				<div style='width:20%; display:inline-block;vertical-align:top; background:#e1e4d7;border:1px solid #555;box-shadow: 0 0 3px #aaa;'>
					<img src='img/requerimientos.png' alt='!' width='30%' style='vertical-align:top;'/>
					<p style='width: 65%; display:inline-block; color:#000000;text-align:justify;font-size:0.8em;'>
					Si va a revisar un documento que ya debería tener correciones, tenga en cuenta que su navegador guarda una copia en su equipo, por esta razón debe abrirlo y luego recargar con F5.	
					</p>
				</div>
			</form>";
			return $texto;	
		}
	}

	function secretaria_matriculas_listado_inscritos_grupo_admision_guardar(){
		date_default_timezone_set("America/Bogota");			
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());
		$obj_fun= new functions();
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_ins'];
		
		$var_cp = explode(";",$_REQUEST['cp']);
		$cod_est = $obj_fun->decrypt($var_cp[0]);
		$var_cp[1] = $_POST['txttip_adm'];
		
		$obj_bd = new data();
		$des_mat=$_POST['cbodes_mat'];
		$aco_aca=$_POST['chkaco_aca'];
		$aco_dis=$_POST['chkaco_dis'];
		$aco_psi=$_POST['chkaco_psi'];
		$con_des_hum=$_POST['txtcon_des_hum'];
		$con_car=$_POST['txtcon_car'];
		
		$obj_bd = new data();
		
		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();

		$env_not_rec = 0;
		$des_mat_ant = 0;
		$con_des_hum_ant = "";
		$con_car_ant = "";

		$obj_bd1->bd_consultar("SELECT * FROM m46t where (cod_est='$cod_est')");
		if ($obj_bd1->numregistros > 0){
			$registro1 = $obj_bd1->bd_extraer();
			$des_mat_ant =$registro1['des_mat'];
			$con_des_hum_ant =$registro1['con_des_hum'];
			$con_car_ant =$registro1['con_car'];
		}
		

		$condicion="(cod_est='".$cod_est."')";
		if($var_cp[1]!='3'){
			$valores="adm='{$var_cp[1]}', fec_adm='$fec'";				
		}else{
			$valores="adm='{$var_cp[1]}', fec_adm='$fec', usu_can_adm='$usu'";
		}
		$obj_bd->bd_modificar_cond('m10t', $valores, $condicion);

		$obj_bd1->bd_consultar("SELECT * FROM m46t where (cod_est='$cod_est')");
		if ($obj_bd1->numregistros > 0){
			$condicion="(cod_est='".$cod_est."')";
			$valores="aco_aca='".$aco_aca."', aco_dis='".$aco_dis."', aco_psi='".$aco_psi."', con_des_hum='".$con_des_hum."', con_car='".$con_car."'";
			if(($des_mat!="0")&&($des_mat!="")){
				if($des_mat!=$des_mat_ant){
					if($valores!=""){
						$valores.=", ";
					}
					$valores.="des_mat='$des_mat'";

					$obj_bd3 = new data();
					$obj_bd3->bd_base_sola($obj_bd3->bdatos_car.$_SESSION['ie']);
					$obj_bd3->bd_consultar("SELECT * FROM m05t where (cp0='$des_mat')");
					$por_des = 0;
					if ($obj_bd3->numregistros > 0){
						$registro3 = $obj_bd3->bd_extraer();
						$por_des = $registro3['cp2'];
					}
					$obj_bd3->bd_consultar("SELECT * FROM v02t where (cp0='$cod_est')");
					if ($obj_bd3->numregistros > 0){
						$condicion2 = "cp0='$cod_est'";
						$valores2 = "cp1='$des_mat', cp2='$por_des'";
						$obj_bd3->bd_modificar_cond('v02t', $valores2, $condicion2);
					}else{
						$campos2 = "cp0, cp1, cp2";
						$valores2 = "'$cod_est', '$des_mat', '$por_des'";
						$obj_bd3->bd_insertar('v02t', $campos2, $valores2);
					}
				}
			}
			$obj_bd1->bd_modificar_cond('m46t', $valores, $condicion);
		}else{
			$campos="cod_est, aco_aca, aco_dis,  aco_psi, con_des_hum, con_car";
			$valores="'".$cod_est."', '".$aco_aca."', '".$aco_dis."', '".$aco_psi."','".$con_des_hum."','".$con_car."'";
			if(($des_mat!="0")&&($des_mat!="")){
				if($des_mat!=$des_mat_ant){
					if($valores!=""){
						$campos.=", ";
						$valores.=", ";
					}
					$campos.="des_mat";
					$valores.="'$des_mat'";

					$obj_bd3 = new data();
					$obj_bd3->bd_base_sola($obj_bd3->bdatos_car.$_SESSION['ie']);
					$obj_bd3->bd_consultar("SELECT * FROM m05t where (cp0='$des_mat')");
					$por_des = 0;
					if ($obj_bd3->numregistros > 0){
						$registro3 = $obj_bd3->bd_extraer();
						$por_des = $registro3['cp2'];
					}
					$obj_bd3->bd_consultar("SELECT * FROM v02t where (cp0='$cod_est')");
					if ($obj_bd3->numregistros > 0){
						$condicion2 = "cp0='$cod_est'";
						$valores2 = "cp1='$des_mat', cp2='$por_des'";
						$obj_bd3->bd_modificar_cond('v02t', $valores2, $condicion2);
					}else{
						$campos2 = "cp0, cp1, cp2";
						$valores2 = "'$cod_est', '$des_mat', '$por_des'";
						$obj_bd3->bd_insertar('v02t', $campos2, $valores2);
					}
				}
			}
			$obj_bd1->bd_insertar('m46t', $campos, $valores);
		}

		$obj_bd->bd_consultar("Select ape_est, nom_est, gru from m10t where (cod_est='".$cod_est."')");	
		if ($obj_bd->numregistros>0){
			$registro = $obj_bd->bd_extraer();		  
			$ape_est=$registro["ape_est"];
			$nom_est=$registro["nom_est"];
			$gru=$registro["gru"];
		}
		if($var_cp[1]=="1"){
			

			$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'' /><br><br>";
			$mensaje .= file_get_contents('txt/'.$_SESSION['ie'].'/admitido.txt');
			if(($aco_aca!='')||($aco_dis!='')||($aco_psi!='')){
				$mensaje.="<br>SE SUGIERE ACOMPAÑAMIENTO : ";
				if($aco_aca!=''){
					$mensaje.="ACADÉMICO";
				}
				if($aco_dis!=''){
					$mensaje.=" - DISCIPLINARIO";
				}
				if($aco_psi!=''){
					$mensaje.=" - PSICOLÓGICO";
				}
				$mensaje.="<br><br>";
			}
			

			$mensaje = str_replace("<nombre_estudiante>",$nom_est,$mensaje);
			$mensaje = str_replace("<apellido_estudiante>",$ape_est,$mensaje);

			$archivos = array();
			$carpeta = "docs/".$_SESSION['ie']."/admision/";
		    if (file_exists($carpeta)) {
			    $ficheros1  = scandir($carpeta);
				foreach ($ficheros1 as $archivo){
					if(!is_dir($archivo)){
						$path = pathinfo($archivo);
						$archivos[]=array("../".$carpeta.$archivo,$path['filename']);
			   		}
				}
			}

			$asunto = 'Resultado de Admisión';
			$cor_pad="";
			$obj_bd->bd_consultar("Select * from m12t where (cod_est='".$cod_est."')");	
			if ($obj_bd->numregistros>0){
				$registro = $obj_bd->bd_extraer();		  
				$cor_pad=$registro["cor"];
			}
			$enviado_correos=false;
			if($cor_pad!=""){
				$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje,$archivos);
				if($enviado){
					$enviado_correos=true;
				}
			}	
			$cor_pad="";
			$obj_bd->bd_consultar("Select * from m13t where (cod_est='".$cod_est."')");	
			if ($obj_bd->numregistros>0){
				$registro = $obj_bd->bd_extraer();		  
				$cor_pad=$registro["cor"];
			}
			if($cor_pad!=""){			
				$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje,$archivos);
				if($enviado){
					$enviado_correos=true;
				}
			}
			if($enviado_correos){
				$texto="CORREO ENVIADO. \\n \\n se ha enviado el aviso de admisión a los padres de familia.";
				print "<script>alert('".$texto."')</script>";
			}
			// Se enviará correo a Tesorería, Secretaría Académica y Coordinación de Admisiones

			$cor_rec='';
			$obj_bd->bd_consultar("SELECT cor_pro FROM m02t where (org_adm='1')");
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
			$obj_bd->bd_consultar("SELECT cor_pro FROM m09t where (org_adm='1') or (tip='0') or (tip='1') or (tip='3')");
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

			$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'' /><br><br>";
			$mensaje .= "Estudiante Admitido: <br><br>";
			$mensaje .= "Código: <B>$cod_est</B><br><br>";
			$mensaje .= "Nombre: <B>$nom_est $ape_est</B><br><br>";
			$mensaje .= "Grupo:  <B>$gru</B><br><br>";
			if(($aco_aca!='')||($aco_dis!='')||($aco_psi!='')){
				$mensaje.="<br>SE SUGIERE ACOMPAÑAMIENTO : ";
				if($aco_aca!=''){
					$mensaje.="ACADÉMICO";
				}
				if($aco_dis!=''){
					$mensaje.=" - DISCIPLINARIO";
				}
				if($aco_dis!=''){
					$mensaje.=" - PSICOLÓGICO";
				}
				$mensaje.="<br><br>";
			}
			
			$asunto = 'Estudiante Admitido '.$gru;
			if($cor_rec!=''){
				$enviado=$obj_fun->enviar_email($cor_rec,$asunto,$mensaje);
			}
		}else{
			if($var_cp[1]=="2"){
				$carpeta = "txt/".$_SESSION['ie']."/no_admitido.txt";
			    if (file_exists($carpeta)) {
			    	$enviado_correos=false;
			    	$cor_pad="";
					$obj_bd->bd_consultar("Select * from m12t where (cod_est='".$cod_est."')");	
					if ($obj_bd->numregistros>0){
						$registro = $obj_bd->bd_extraer();		  
						$cor_pad=$registro["cor"];
					}

					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'' /><br><br>";
					$mensaje .= file_get_contents('txt/'.$_SESSION['ie'].'/no_admitido.txt');
					

					$mensaje = str_replace("<nombre_estudiante>",$nom_est,$mensaje);
					$mensaje = str_replace("<apellido_estudiante>",$ape_est,$mensaje);

					$asunto = 'Resultado de Admisión';
					if($cor_pad!=""){
						$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje);
						if($enviado){
							$enviado_correos=true;
						}
					}	
					$cor_pad="";
					$obj_bd->bd_consultar("Select * from m13t where (cod_est='".$cod_est."')");	
					if ($obj_bd->numregistros>0){
						$registro = $obj_bd->bd_extraer();		  
						$cor_pad=$registro["cor"];
					}
					if($cor_pad!=""){			
						$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje);
						if($enviado){
							$enviado_correos=true;
						}
					}
					if($enviado_correos){
						$texto="CORREO ENVIADO. \\n \\n se ha enviado el aviso de NO admisión a los padres de familia.";
						print "<script>alert('".$texto."')</script>";
					}

					$cor_rec='';
					$obj_bd->bd_consultar("SELECT cor_pro FROM m02t where (org_adm='1')");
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
					$obj_bd->bd_consultar("SELECT cor_pro FROM m09t where (org_adm='1')");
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

					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'' /><br><br>";
					$mensaje .= "Estudiante NO Admitido: <br><br>";
					$mensaje .= "Código: <B>$cod_est</B><br><br>";
					$mensaje .= "Nombre: <B>$nom_est $ape_est</B><br><br>";
					$mensaje .= "Grupo:  <B>$gru</B><br><br>";
					
					$asunto = 'Estudiante NO Admitido '.$gru;
					if($cor_rec!=''){
						$enviado=$obj_fun->enviar_email($cor_rec,$asunto,$mensaje);
					}
			    }
			}else{
				if($var_cp[1]=="3"){
					$texto="CANCELACIÓN DE ADMISIÓN. \\n \\n se ha CANCELADO el proceso de admisión.";
					print "<script>alert('".$texto."')</script>";
				}
			}
		}		
		
		$pag='secretaria_matriculas_listado_inscritos_grupo';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."&c=".$obj_fun->encrypt($gru)."'</script>";
	}

	function secretaria_matriculas_listado_inscritos_grupo_cancelar(){
		date_default_timezone_set("America/Bogota");			
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());
		$obj_fun= new functions();
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_ins'];
		
		$cod_est = $obj_fun->decrypt($_REQUEST['c']);

		$obj_bd = new data();
		$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano_mat);

		$condicion="(cod_est='".$cod_est."')";
		$valores="adm='3', fec_adm='$fec', usu_can_adm='$usu'";
		$obj_bd->bd_modificar_cond('m10t', $valores, $condicion);

		$obj_bd->bd_consultar("Select gru from m10t where (cod_est='".$cod_est."')");	
		if ($obj_bd->numregistros>0){
			$registro = $obj_bd->bd_extraer();		  
			$gru=$registro["gru"];
		}

		$texto="CANCELACIÓN DE ADMISIÓN. \\n \\n se ha CANCELADO el proceso de admisión.";
		print "<script>alert('".$texto."')</script>";
		
		$pag='secretaria_matriculas_listado_inscritos_grupo';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."&c=".$obj_fun->encrypt($gru)."'</script>";
	}

	function secretaria_matriculas_listado_inscritos_grupo_documentos()
	{
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_lec'];

		$codenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$cod_est=$obj_fun->decrypt($codenc);

		$obj_bd = new data();
		if($nue==1){
			$obj_bd->bd_base($this->bdatos_pacad.$ano_mat);
		}
		$pag=$obj_fun->encrypt('secretaria_matriculas_listado_inscritos_grupo_documentos_guardar');
		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();

		$obj_bd2 = new data();
		$obj_bd2->bd_base_gen();

		$obj_bd->bd_consultar("Select * from m10t where (cod_est='$cod_est')");
		if ($obj_bd->numregistros > 0){
			$registro = $obj_bd->bd_extraer();
			$gru=$registro["gru"];
			$ape1=$registro["ape_est"];
			$nom1=$registro["nom_est"];

			$con_des_hum="";
			$usu_con_des_hum="";
			$fec_con_des_hum="";
			$hor_con_des_hum="";
			$con_car="";
			$usu_con_car="";
			$fec_con_car="";
			$hor_con_car="";

			$obj_bd2->bd_consultar("SELECT * FROM m46t where (cod_est='$cod_est')");
			if ($obj_bd2->numregistros > 0){
				$registro2 = $obj_bd2->bd_extraer();
				$con_des_hum=$registro2["con_des_hum"];
				$usu_con_des_hum=$registro2["usu_con_des_hum"];
				$fec_con_des_hum=$registro2["fec_con_des_hum"];
				$hor_con_des_hum=$registro2["hor_con_des_hum"];
				$con_car=$registro2["con_car"];
				$usu_con_car=$registro2["usu_con_car"];
				$fec_con_car=$registro2["fec_con_car"];
				$hor_con_car=$registro2["hor_con_car"];
				$des_mat=$registro2["des_mat"];
			}
			
			$texto.="
			<form action='page.php?p=$pag' method='post' name='frmdoc_mat'>
				<div id='encabezado'><h2>PROCESO DE ADMISIÓN</h2></div>
				<div id='formulario'>
					<input type='hidden' id='txtcod' name='txtcod' value='$cod_est'>
					<input type='hidden' id='txtape_est' name='txtape_est' value='$ape1'>
					<input type='hidden' id='txtnom_est' name='txtnom_est' value='$nom1'>
					<input type='hidden' id='txtgru' name='txtgru' value='$gru'>
					<ul>
						<li>
							<label>Código:</label>
							<input type='text' readonly value='$cod_est'>
						</li>
						<li>
							<label>Nombre:</label>
							<input type='text' readonly value='".$ape1." ".$nom1."'>
						</li>
						<li>
							<label>Grupo:</label>
							<input type='text' readonly value='$gru'>
						</li>
					</ul>
				</div>";
			if(($_SESSION['con_des_hum_adm']=='1')||($_SESSION['org_adm']=='1')){
				$texto.="
				<div id='encabezado'><h2>CONCEPTO PEDAGÓGICO</h2></div>
				<div id='formulario'>
					<ul>
						<li>
							<textarea style='width:100%;' id='txtcon_des_hum' name='txtcon_des_hum' placeholder='Concepto emitido por el profesional encargado' title='$usu_con_des_hum $fec_con_des_hum $hor_con_des_hum'>$con_des_hum</textarea>
						</li>
					</ul>
				</div>";
			}
			if(($_SESSION['con_eco_adm']=='1')||($_SESSION['org_adm']=='1')){
				$texto.="
				<div id='encabezado'><h2>CONCEPTO ECONÓMICO</h2></div>
				<div id='formulario'>
					<ul>
						<li>
							<textarea style='width:100%;' id='txtcon_car' name='txtcon_car' placeholder='Concepto emitido por el profesional encargado' title='$usu_con_car $fec_con_car $hor_con_car'>$con_car</textarea>
						</li>";
				if(($_SESSION['org_adm']=='1')){
					$texto.="
						<li>
							<label for='cbodes_mat'>Descuento en Matrícula:</label>";
					$texto.="<select name='cbodes_mat' id='cbodes_mat'>
									<option value='0' selected>...</option>";
								$obj_bd2 = new data();
								$obj_bd2->bd_base_sola($obj_bd2->bdatos_car.$_SESSION['ie']);
								$obj_bd2->bd_consultar("SELECT cp0, cp1 FROM m05t order by cp1");				
								if ($obj_bd2->numregistros > 0){		
									$i=1;
									while ($i<=$obj_bd2->numregistros){
										$registro2 = $obj_bd2->bd_extraer();		  
										$cod=$registro2["cp0"];
										$des=$registro2["cp1"];
										$texto.="<option value='$cod' ";if($des_mat==$cod){$texto.="selected";}$texto.=">$des</option>";
										$i=$i+1;
									}
								}
					$texto.="</select>
						</li>";
				}else{
					$texto.="<input type='hidden' id='cbodes_mat' name='cbodes_mat' value='$des_mat'>";
				}
				$texto.="
					</ul>
				</div>";
			}	
			if(($_SESSION['cargo']=='Secretaría Académica')||($_SESSION['org_adm']=='1')){
				$obj_bd1->bd_consultar("SELECT * FROM m32t where (env_vir='1') and (ins='1') order by cod, des");
			}else{
				if($_SESSION['con_des_hum_adm']=='1'){
					$obj_bd1->bd_consultar("SELECT * FROM m32t where (env_vir='1') and (ins='1') and (con_des_hum='1') order by cod, des");
				}else{
					if($_SESSION['con_eco_adm']=='1'){
						$obj_bd1->bd_consultar("SELECT * FROM m32t where (env_vir='1') and (ins='1') and (con_car='1') order by cod, des");
					}
				}
			}
			if ($obj_bd1->numregistros > 0){
				
				$j=0;
				$texto.="
					<div id='encabezado'><h2> </h2></div>
					<div id='formulario' style='width:75%; display:inline-block;'>
						<ul>
							<li><br></li>
						";
				while ($j<$obj_bd1->numregistros){
					$registro1 = $obj_bd1->bd_extraer();
					$cod=$registro1["cod"];
					$des=$registro1["des"];
					$sig=$registro1["sig"];
					$obl=$registro1["obl"];
					$ins=$registro1["ins"];
					$env_vir=$registro1["env_vir"];
					$nom_vir=$registro1["nom_vir"];
					$req_adj=$registro1["req_adj"];
					$con_enf=$registro1["con_enf"];

					/*if(($_SESSION['tip']==5)&&($con_enf!="1")){
						goto continua;
					}*/
					$mot_no_rec="";
					$rec="";
					$obj_bd2->bd_consultar("SELECT * FROM m33t where (cod_est='$cod_est') and (cod_doc='$cod')");
					if ($obj_bd2->numregistros > 0){
						$registro2 = $obj_bd2->bd_extraer();
						$rec=$registro2["rec"];
						$mot_no_rec=$registro2["mot_no_rec"];
					}

					$texto.="<li>";
						
					$carpeta = "uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/inscripcion/";
				    $ficheros1  = scandir($carpeta);
				    $enlace_archivo="";
					foreach ($ficheros1 as $archivo){
						if(!is_dir($archivo)){
							$path = pathinfo($archivo);
							if($path['filename'] ==$nom_vir){ 
								$enlace_archivo="<div style='width: 20%; display: inline-block;'><a href='".$carpeta.$archivo."?".filemtime($carpeta.$archivo)."' target='_blank' style='font-size:1.5em;'><i class='fa fa-print fa-fw'></i> ".$path['filename']."</a></div>";
								if((($_SESSION['cargo']=="Secretaría Académica"))||($_SESSION['cargo']=="Enfermería")||($_SESSION['con_des_hum_adm']=='1')||($_SESSION['con_eco_adm']=='1')){
									$enlace_archivo.="
												<div style='width: 10%; display: inline-block;'>
													<input style='width: 10%;' type='checkbox' name='chknom_arc_".$j."' id='chknom_arc_".$j."' value='1' onChange='verificar_motivo_rechazo(&quot;$j&quot;)'";if($rec=="1"){$enlace_archivo.=" checked";}$enlace_archivo.="><label for='chknom_arc_".$j."' id='lblchknom_arc_".$j."' title='Active la casilla si ACEPTA este documento'><span></span></label>
												</div>";

									if($rec!="1"){
										$enlace_archivo.="
												<div id='divmot_rec_".$j."' style='width: 50%; display: inline-block;'>
													 <select name='txtmot_rec_".$j."' id='txtmot_rec_".$j."' required>";
									}else{
										$enlace_archivo.="
												<div id='divmot_rec_".$j."' style='width: 50%; display: none;'>
													 <select name='txtmot_rec_".$j."' id='txtmot_rec_".$j."'>";
									}
									$enlace_archivo.="  
														<option value='' Selected>Seleccione una opción ...</opcion>";
									$obj_fir = new data();
									$obj_fir->bd_base_gen();
									$obj_fir->bd_consultar('Select * from c60t order by des');
									if($obj_fir->numregistros>0){
										$i_fir=0;
										while($i_fir<$obj_fir->numregistros){
											$reg_fir = $obj_fir->bd_extraer();
											$des_fir = $reg_fir['des'];
											$enlace_archivo.="
														<option value='$des_fir'";if($mot_no_rec==$des_fir){$enlace_archivo.=" selected";}$enlace_archivo.=">$des_fir</option>";
											$i_fir++;
										}
									}
									$enlace_archivo.="
													</select>
												</div>
													 ";
								}											 
							}
				   		}
					}
					$texto.=$enlace_archivo."
							</li><br>";
			continua:
					$j++;
				}
			}
			$texto.="	<input type='hidden' id='txtcan_doc' name='txtcan_doc' value='$j'>";			
			$texto.="		
						<li><br></li><input type='hidden' id='txtcan_doc_vir' name='txtcan_doc_vir' value='$j'>
						<li style='display:inline-block;'>";
			if(($_SESSION['cargo']=='Secretaría Académica')||($_SESSION['con_des_hum_adm']=='1')||($_SESSION['con_eco_adm']=='1')||($_SESSION['org_adm']=='1')){
				$texto.="	<button type='submit' class='bot_for' id='enviar'><i class='far fa-paper-plane'></i> Notificar / Guardar</button>";
			}
			$texto.="	</li>
					</ul>
				</div>
				<div style='width:20%; display:inline-block;vertical-align:top; background:#e1e4d7;border:1px solid #555;box-shadow: 0 0 3px #aaa;'>
					<img src='img/requerimientos.png' alt='!' width='30%' style='vertical-align:top;'/>
					<p style='width: 65%; display:inline-block; color:#000000;text-align:justify;font-size:0.8em;'>
					Si va a revisar un documento que ya debería tener correciones, tenga en cuenta que su navegador guarda una copia en su equipo, por esta razón debe abrirlo y luego recargar con F5.	
					</p>
				</div>
			</form>";
			return $texto;	
		}
	}

	function secretaria_matriculas_listado_inscritos_grupo_documentos_guardar(){
		date_default_timezone_set("America/Bogota");			
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());
		$obj_fun= new functions();
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_lec'];
		
		$cod_est 	=trim($_POST['txtcod']);
		$ape_est 	=trim($_POST['txtape_est']);
		$nom_est 	=trim($_POST['txtnom_est']);
		$gru 	=trim($_POST['txtgru']);
		$can_doc    =$_POST['txtcan_doc'];
		$can_doc_vir=$_POST['txtcan_doc_vir'];
		$con_des_hum="";
		$usu_con_des_hum="";
		$fec_con_des_hum="0000-00-00";
		$hor_con_des_hum="00:00";
		if(isset($_POST['txtcon_des_hum'])){
			$con_des_hum=$_POST['txtcon_des_hum'];
			$usu_con_des_hum=$_SESSION['nom_pro']." ".$_SESSION['ape_pro'];
			$fec_con_des_hum=$fec;
			$hor_con_des_hum=$hor;
		}
		$con_car="";
		$usu_con_car="";
		$fec_con_car="0000-00-00";
		$hor_con_car="00:00";
		if(isset($_POST['txtcon_car'])){
			$con_car=$_POST['txtcon_car'];
			$usu_con_car=$_SESSION['nom_pro']." ".$_SESSION['ape_pro'];
			$fec_con_car=$fec;
			$hor_con_car=$hor;
		}
		$des_mat=$_POST['cbodes_mat'];
		
		$obj_bd = new data();
		$obj_bd->bd_base_gen();

		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();

		$obj_bd2 = new data();

		$env_not_rec = 0;

		if(($con_des_hum!="")||($con_car!="")||($des_mat!="0")){
			$obj_bd1->bd_consultar("SELECT * FROM m46t where (cod_est='$cod_est')");
			if ($obj_bd1->numregistros > 0){
				$registro1 = $obj_bd1->bd_extraer();
				$con_des_hum_ant =$registro1['con_des_hum'];
				$con_car_ant =$registro1['con_car'];
				$des_mat_ant =$registro1['des_mat'];

				$condicion="(cod_est='".$cod_est."')";
				$valores="";
				if(($con_des_hum!='')&&($con_des_hum!=$con_des_hum_ant)){
					$valores.="con_des_hum='$con_des_hum', usu_con_des_hum='$usu_con_des_hum', fec_con_des_hum='$fec_con_des_hum', hor_con_des_hum='$hor_con_des_hum'";
				}
				if(($con_car!='')&&($con_car!=$con_car_ant)){
					if($valores!=""){
						$valores.=", ";
					}
					$valores.="con_car='$con_car', usu_con_car='$usu_con_car', fec_con_car='$fec_con_car', hor_con_car='$hor_con_car'";
				}
				if(($des_mat!="0")&&($des_mat!="")){
					if($des_mat!=$des_mat_ant){
						if($valores!=""){
							$valores.=", ";
						}
						$valores.="des_mat='$des_mat'";

						$obj_bd3 = new data();
						$obj_bd3->bd_base_sola($obj_bd3->bdatos_car.$_SESSION['ie']);
						$obj_bd3->bd_consultar("SELECT * FROM m05t where (cp0='$des_mat')");
						$por_des = 0;
						if ($obj_bd3->numregistros > 0){
							$registro3 = $obj_bd3->bd_extraer();
							$por_des = $registro3['cp2'];
						}
						$obj_bd3->bd_consultar("SELECT * FROM v02t where (cp0='$cod_est')");
						if ($obj_bd3->numregistros > 0){
							$condicion2 = "cp0='$cod_est'";
							$valores2 = "cp1='$des_mat', cp2='$por_des'";
							$obj_bd3->bd_modificar_cond('v02t', $valores2, $condicion2);
						}else{
							$campos2 = "cp0, cp1, cp2";
							$valores2 = "'$cod_est', '$des_mat', '$por_des'";
							$obj_bd3->bd_insertar('v02t', $campos2, $valores2);
						}
					}
				}

				$obj_bd1->bd_modificar_cond('m46t', $valores, $condicion);

				if((($con_des_hum!="")&&($con_des_hum_ant==""))||(($con_car!="")&&($con_car_ant==""))){
					$env_not_rec=1;
				}
			}else{
				$campos="cod_est";
				$valores="'$cod_est'";
				if($con_des_hum!=""){
					$campos.=", con_des_hum, usu_con_des_hum, fec_con_des_hum, hor_con_des_hum";
					$valores.=", '$con_des_hum','$usu_con_des_hum','$fec_con_des_hum','$hor_con_des_hum'";
				}
				if($con_car!=""){
					$campos.=", con_car, usu_con_car, fec_con_car, hor_con_car";
					$valores.=", '$con_car','$usu_con_car','$fec_con_car','$hor_con_car'";
				}
				if($des_mat!="0"){
					$campos.=", des_mat";
					$valores.=", '$des_mat'";
				}
				$obj_bd1->bd_insertar('m46t', $campos, $valores);
				if(($des_mat!="0")&&($des_mat!="")){
					if($des_mat!=$des_mat_ant){
						$obj_bd3 = new data();
						$obj_bd3->bd_base_sola($obj_bd3->bdatos_car.$_SESSION['ie']);
						$obj_bd3->bd_consultar("SELECT * FROM m05t where (cp0='$des_mat')");
						$por_des = 0;
						if ($obj_bd3->numregistros > 0){
							$registro3 = $obj_bd3->bd_extraer();
							$por_des = $registro3['cp2'];
						}
						$obj_bd3->bd_consultar("SELECT * FROM v02t where (cp0='$cod_est')");
						if ($obj_bd3->numregistros > 0){
							$condicion = "cp0='$cod_est'";
							$valores = "cp1='$des_mat', cp2='$por_des'";
							$obj_bd3->bd_modificar_cond('v02t', $valores, $condicion);
						}else{
							$campos = "cp0, cp1, cp2";
							$valores = "'$cod_est', '$des_mat', '$por_des'";
							$obj_bd3->bd_insertar('v02t', $campos, $valores);
						}
					}
				}

				if(($con_des_hum!="")||($con_car!="")){
					$env_not_rec=1;
				}
			}
			if(($_SESSION['not_ent_adm']=='1')&&($env_not_rec==1)){
				// Se enviará correo a Rectoría y Coordinación de Admisiones
				$cor_rec='';
				$obj_bd2->bd_consultar("SELECT cor_pro FROM m02t where (rec='1') or (org_adm='1')");
				if ($obj_bd2->numregistros > 0){
					$i=0;
					while ($i<$obj_bd2->numregistros){
						$registro2 = $obj_bd2->bd_extraer();
						if($cor_rec!=''){
							$cor_rec .= ',';	
						}
						$cor_rec .= $registro2['cor_pro'];

						$i++;
					}
				}
				$obj_bd2->bd_consultar("SELECT cor_pro FROM m09t where (org_adm='1')");
				if ($obj_bd2->numregistros > 0){
					$i=0;
					while ($i<$obj_bd2->numregistros){
						$registro2 = $obj_bd2->bd_extraer();
						if($cor_rec!=''){
							$cor_rec .= ',';	
						}
						$cor_rec .= $registro2['cor_pro'];

						$i++;
					}
				}

				$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'' /><br><br>";
				$mensaje .= "Estudiante $nom_est $ape_est para grado $gru. <br><br>";
				if($con_des_hum!=""){
					$mensaje .= "<B>Concepto Pedagógico:</B> $con_des_hum<br><br>";
					$mensaje .= "<B>Registró Concepto Pedagógico:</B> $usu_con_des_hum<br><br>";
				}
				if($con_car!=""){
					$mensaje .= "<B>Concepto de Cartera:</B> $con_car<br><br>";
					$mensaje .= "<B>Registró Concepto de Cartera:</B> $usu_con_car<br><br>";
				}
				
				$asunto = 'Entrevista de Admision '.$gru;
				$enviado=$obj_fun->enviar_email($cor_rec,$asunto,$mensaje);
			}
		}
		$doc_env=0;
		$doc_rechazados="";
		if(($_SESSION['cargo']=='Secretaría Académica')||($_SESSION['org_adm']=='1')){
			$obj_bd1->bd_consultar("SELECT * FROM m32t where (env_vir='1') and (ins='1') order by cod, des");
		}elseif(($_SESSION['con_des_hum_adm']=='1')){
			$obj_bd1->bd_consultar("SELECT * FROM m32t where (env_vir='1') and (ins='1') and (con_des_hum='1') order by cod, des");
		}elseif(($_SESSION['con_eco_adm']=='1')){
			$obj_bd1->bd_consultar("SELECT * FROM m32t where (env_vir='1') and (ins='1') and (con_car='1') order by cod, des");
		}
		if ($obj_bd1->numregistros > 0){
			$i=0;
			while ($i<$obj_bd1->numregistros){
				$registro1 = $obj_bd1->bd_extraer();
				$cod=$registro1["cod"];
				$des=$registro1["des"];

				$nom_arc=$_POST["chknom_arc_".$i];
				$mot_rec=$_POST["txtmot_rec_".$i];

				if(isset($_POST["chknom_arc_".$i])){
					if($nom_arc=="1"){
						$obj_bd->bd_consultar("SELECT * FROM m33t where (cod_est='$cod_est') and (cod_doc='$cod')");
						if ($obj_bd->numregistros > 0){
							$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
							$valores="rec='1', ced_mae='$usu', fec_rec='$fec', hor_rec='$hor'";
							$obj_bd->bd_modificar_cond('m33t', $valores, $condicion);

							$doc_env++;
						}
					}else{
						$obj_bd->bd_consultar("SELECT * FROM m33t where (cod_est='$cod_est') and (cod_doc='$cod')");
						if ($obj_bd->numregistros > 0){
							$condicion="(cod_est='".$cod_est."') and (cod_doc='$cod')";
							$valores="rec='', mot_no_rec='$mot_rec', ced_mae='$usu', fec_rec='$fec', hor_rec='$hor'";
							$obj_bd->bd_modificar_cond('m33t', $valores, $condicion);

							$doc_env++;
						}
						$doc_rechazados.=$des." porque ".$mot_rec.", ";
					}
				}
				$i++;
			}
			if($doc_rechazados!=""){
				$doc_rechazados=substr($doc_rechazados, 0,strlen($doc_rechazados)-2);
			}
		}

		$obj_bd = new data();
		$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano_mat);
		if($doc_rechazados!=""){
			$cor_pad="";
			$obj_bd->bd_consultar("Select * from m12t where (cod_est='".$cod_est."')");	
			if ($obj_bd->numregistros>0){
				$registro = $obj_bd->bd_extraer();		  
				$cor_pad=$registro["cor"];
			}
			if($cor_pad!=""){
				$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'' /><br><br>";
				$mensaje .= "Apreciados padres de familia o acudientes del estudiante $nom_est $ape_est, <br><br>";
				$mensaje .= "Hemos realizado la revisión de sus documentos de admisión, y se han RECHAZADO los siguientes:<br><br>";
				$mensaje .= $doc_rechazados."<br><br>";
				$mensaje .= "Revise por favor la legibilidad de los documentos, el tamaño de la letra y que los datos del estudiante sean correctos.<br><br>";
				

				$asunto = 'Documentos de Admisión Rechazados';
			
				$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje);
			}	
			$cor_pad="";
			$obj_bd->bd_consultar("Select * from m13t where (cod_est='".$cod_est."')");	
			if ($obj_bd->numregistros>0){
				$registro = $obj_bd->bd_extraer();		  
				$cor_pad=$registro["cor"];
			}
			if($cor_pad!=""){
				$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'' /><br><br>";
				$mensaje .= "Apreciados padres de familia o acudientes del estudiante $nom_est $ape_est, <br><br>";
				$mensaje .= "Hemos realizado la revisión de sus documentos de admisión, y se han RECHAZADO los siguientes:<br><br>";
				$mensaje .= $doc_rechazados."<br><br>";
				$mensaje .= "Revise por favor la legibilidad de los documentos, el tamaño de la letra y que los datos del estudiante sean correctos.<br><br>";
				

				$asunto = 'Documentos de Admisión Rechazados';
			
				$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje);
			}
			$texto=$doc_rechazados."ALERTA!!. \\n \\n se ha enviado el reporte de rechazos a los padres de familia.";
			print "<script>alert('".$texto."')</script>";	
		}		
		
		$pag='secretaria_matriculas_listado_inscritos_grupo';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."&c=".$obj_fun->encrypt($gru)."'</script>";
	}

	function secretaria_matriculas_listado_inscritos_grupo_email(){
		date_default_timezone_set("America/Bogota");			
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());
		$obj_fun= new functions();
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_lec'];
		
		$cod_est=$obj_fun->decrypt($_REQUEST['c']);
		$asunto=$_REQUEST['a'];
		$fec_cit=$_REQUEST['f'];
		$hor_cit=$_REQUEST['h'];
		$tex_adi_cit=htmlspecialchars($_REQUEST['t']);

		$obj_bd = new data();
		$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano_mat);

		$obj_bd->bd_consultar("Select ape_est, nom_est, gru from m10t where (cod_est='".$cod_est."')");	
		if ($obj_bd->numregistros>0){
			$registro = $obj_bd->bd_extraer();		  
			$ape_est=utf8_decode($registro["ape_est"]);
			$nom_est=utf8_decode($registro["nom_est"]);
			$gru=$registro["gru"];
		}
		
		$cor_pad="";
		$obj_bd->bd_consultar("Select * from m12t where (cod_est='".$cod_est."') and (reg_pad!='N')");	
		if ($obj_bd->numregistros>0){
			$registro = $obj_bd->bd_extraer();		  
			$cor_pad=$registro["cor"];
		}

		$pag=$obj_fun->encrypt("secretaria_matriculas_listado_inscritos_grupo_email_confirmar");

		$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'' /><br><br>";
		$mensaje .= "Apreciados padres de familia o acudientes de ".$nom_est." ".$ape_est.",<br><br>";
		$mensaje .= "Se solicita su presencia en nuestra institución en la siguiente fecha y hora:<br><br>";
		$mensaje .= "<b>Fecha:</b>".$fec_cit."<br><br>";
		$mensaje .= "<b>Hora:</b>".$hor_cit."<br><br>";
		if($tex_adi_cit!=''){$mensaje .= $tex_adi_cit."<br><br>";}
		//$mensaje .= "<a href ='".$this->web_pag."/page.php?p=".$pag."&id=".$cod_est."'>Pulse Aqu&iacute; para CONFIRMAR su asistencia a la cita.</a><br><br>";

		
		
		if($cor_pad!=""){
			$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje);
		}	
		$cor_pad="";
		$obj_bd->bd_consultar("Select * from m13t where (cod_est='".$cod_est."') and (reg_pad!='N')");	
		if ($obj_bd->numregistros>0){
			$registro = $obj_bd->bd_extraer();		  
			$cor_pad=$registro["cor"];
		}
		if($cor_pad!=""){			
			$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje);
		}
		$texto="CORREO ENVIADO. \\n \\n se ha enviado a los padres de familia.";
		print "<script>alert('".$texto."')</script>";	
				
		$pag='secretaria_matriculas_listado_inscritos_grupo';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."&c=".$obj_fun->encrypt($gru)."'</script>";
	}

	function secretaria_matriculas_listado_inscritos_grupo_citar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$per=$this->buscar_periodo();
		$tip=$_SESSION['tip'];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$ano_act=date('Y', time());

		$obj_fun= new functions();

		
		$obj_bd = new data();
		$obj_bd->bd_base_sola($obj_bd->bdatos_pacad.$ano_act.$_SESSION['ie']);

		$obj_bd1 = new data ();

		$gru="";
		$asi="104";
		$cod="";
		$asunto="";
		$cit_gru="";

		if(isset($_REQUEST['c'])){
			$codenc=$_REQUEST['c'];
			$cod=$obj_fun->decrypt($codenc);
			if(isset($_REQUEST['cp'])){
				$var_cp=explode(";",$_REQUEST['cp']);
				$gru=$var_cp[0];
				$per=$var_cp[1];
				$asi=$var_cp[2];
			}
			$edi_reg=0;
		}elseif(isset($_REQUEST['id'])){
			$idenc=$_REQUEST['id'];
			$id=$obj_fun->decrypt($idenc);
			$obj_bd1->bd_consultar("Select cod_est, cod_asi, gru, fec_cit, hor_cit, asunto, cit_gru, lug, tip from v11t where (id='$id')");
			if ($obj_bd1->numregistros > 0)
			{
				$r = $obj_bd1->bd_extraer();
				$fec=date("Y-m-d",strtotime($r['fec_cit']));
				$hor=date("H:i",strtotime($r['hor_cit']));
				$gru=$r['gru'];
				$asi=$r['cod_asi'];
				$cod=$r['cod_est'];
				$asunto=$r['asunto'];
				$cit_gru=$r['cit_gru'];
				$tip=$r['cit_gru'];
			}
			$edi_reg=1;
		}
		
		if($asi=="100"){
			$nom_asi="Coordinación de Convivencia";
		}else{
			if($asi=="102"){
		 		$nom_asi="Coordinación Académica";
		 	}else{
		 		if($asi=="103"){
			 		$nom_asi="Rectoría";
			 	}else{
			 		if($asi=="104"){
				 		$nom_asi="Admisiones";
				 	}else{
						
						$obj_bd1->bd_consultar("Select * from m05t where (cod='$asi')");
						if ($obj_bd1->numregistros > 0)
						{		
							$registro1 = $obj_bd1->bd_extraer();
							$nom_asi=$registro1['des'];
						}
					}
				}
			}
		}
		$cor_pad="";
		$cor_mad="";
		
		$obj_bd1->bd_consultar("Select m10t.cod_est, ape_est, nom_est, gru from (m10t) where (m10t.cod_est='$cod')");
		if ($obj_bd1->numregistros>0)
		{
			$registro1 = $obj_bd1->bd_extraer();
			$ape_est=$registro1['ape_est'];
			$nom_est=$registro1['nom_est'];
			$gru=$registro1['gru'];
		}

		$cp=$gru.";".$per.";".$asi.";";
		
		$requerido="";
		$tex_opcional="(Opcional)";
		if($_SESSION['obl_lug_cit']=="1"){
			$requerido = "required";
			$tex_opcional="";
		}
		$pag=$obj_fun->encrypt("secretaria_matriculas_listado_inscritos_grupo_citar_guardar");
		$texto="
			<div id='encabezado'><h2>Citación a Padres de Familia / Estudiante Admisiones $ano</h2></div>
			<div id='formulario' style='width: 75%; display:inline-block;'>
				<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
					<input type='hidden' id='txtnue' name='txtnue' value='$edi_reg'>
					<input type='hidden' id='txtedi' name='txtedi' value='1'>
					<input type='hidden' name='txtcp' id='txtcp' value='{$cp}'>
					<ul>
						<li>
							<label for='txtcod'>Código:</label>
							<input type='text' id='txtcod' name='txtcod' placeholder='00000' value='{$cod}' readonly/>
						</li>
						<li>
							<label for='txtnom'>Nombre:</label>
							<input type='text' id='txtnom' name='txtnom' title='Nombre del Estudiante' maxlength='255' value='".$ape_est." ".$nom_est."' readonly/>
						</li>
						<li>
							<label for='txtasi'>Citado por:</label>
							<input type='text' id='txtasi' name='txtasi' title='Asignatura' maxlength='255' value='".$asi." ".$nom_asi."' readonly/>
						</li>";
		if(($_SESSION['cargo']=='Coordinación de Admisiones')||($_SESSION['cargo']=='Secretaría Académica')){
			$texto.="
						<li>
							<label for='txttip_per'>Atiende:</label>
							<select id='txttip_per' name='txttip_per' onChange='cargarEmpleadosTipo(this.id)' required>
								<option value='pedagogico' selected>Pedagógico</option>
								<option value='administrativo'>Administrativo</option>
							</select>
						</li>
						<li>
							<label></label>
							<select id='txtced_pro' name='txtced_pro' required>";
		$obj_bd->bd_consultar("SELECT ced_pro, ape_pro, nom_pro from m02t order by nom_pro, ape_pro");				
		if ($obj_bd->numregistros > 0){		
			$i=1;
			while ($i<=$obj_bd->numregistros){
				$registro2 = $obj_bd->bd_extraer();		  
				$ced_pro=$registro2["ced_pro"];
				$ape_pro=$registro2["ape_pro"];
				$nom_pro=$registro2["nom_pro"];
				$texto.="		<option value='$ced_pro'>$nom_pro $ape_pro</option>";
				$i=$i+1;
			}
		}
		$texto.="			
							</select>
						</li>";
		}else{
			$texto.= "	<input type='hidden' id='txttip_per' name='txttip_per' value=''>
						<input type='hidden' id='txtced_pro' name='txtced_pro' value='".$_SESSION['ced_pro']."'>";
		}
		$texto.="		<li>
							<label for='txtfec'>Fecha:</label>
							<input type='date' id='txtfec' name='txtfec' title='Fecha de la cita' maxlength='255' value='{$fec}' required/>
						</li>						
						<li>
							<label for='txthor'>Hora:</label>
							<input type='time' id='txthor' name='txthor' title='Hora de la cita' maxlength='255' value='{$hor}' required/>
						</li>
						<li>
							<label for='txtasunto' style='vertical-align:top;'>Asunto (Opcional):</label>
							<textarea id='txtasunto' name='txtasunto' Title='Asunto de la cita' placeholder='Escriba aquí el motivo de la cita (una frase corta).'>$asunto</textarea>
						</li>
						<li>
							<label for='txtlug'>Lugar de Encuentro".$tex_opcional.":</label>
						    <select name='txtlug' id='txtlug' onChange='Agregar_opcion_select(this.id,false)' ".$requerido.">
								<option value='' selected>...</option>
								<option value='-'>Agregar ...</option>";
		$obj_bd->bd_consultar("SELECT lug FROM v11t group by lug having lug!='' order by lug");				
		if ($obj_bd->numregistros > 0){		
			$i=1;
			while ($i<=$obj_bd->numregistros){
				$registro2 = $obj_bd->bd_extraer();		  
				$lug=$registro2["lug"];
				$texto.="		<option value='$lug'";if($lug==$r['lug']){$texto.=" selected";}$texto.=">$lug</option>";
				$i=$i+1;
			}
		}
		$texto.="			</select>
	      				</li>
						<li>
							<label for='chkenv_ema'>Enviar Email:</label>
							<input type='checkbox' id='chkenv_ema' name='chkenv_ema' title='Active para enviar Email al padre de familia' value='1' checked/><label for='chkenv_ema' id='lblchkenv_ema' title='Active para enviar Email al padre de familia'><span></span></label>
						</li>
						<li>
							<label for='chkcit_gru'>Cita Grupal:</label>
							<input type='checkbox' id='chkcit_gru' name='chkcit_gru' title='Active si la cita es con varias personas' value='1' ";if($cit_gru=='1'){$texto.="checked";}$texto.="/><label for='chkcit_gru' id='lblchkcit_gru' title='Active si la cita es con varias personas'><span></span></label>
						</li>
						<li>
				    	<label style='width: 30%; display: inline-block;'>Citar a :</label>
					    	<div style='width: 60%; display: inline-block;'>
					    		<input type='radio' style='width: 10%; display: inline-block;' id='opttip0' name='opttip' value='0' ";if(($r['tip']=="0")||($r['tip']=="")){$texto.=" checked";}$texto.="><label style='width: 20%; display: inline-block;' for='optact_eco_pri0'>Padres de Familia</label>
					    		<input type='radio' style='width: 10%; display: inline-block;' id='opttip1' name='opttip' value='1' ";if($r['tip']=="1"){$texto.=" checked";}$texto.="><label style='width: 20%; display: inline-block;' for='optact_eco_pri1'>Estudiante</label>
					    	</div>
					    </li>
						<li><br></li>
						<li>
							<button type='submit' class='bot_for'><i class='fas fa-save'></i>  Enviar</button>
						</li>
					</ul>
				</form>
			</div>		
		";
		$texto.="
			<div id='foto_formulario'>
				<div id='foto' style='position:relative'>
					<img src='../img/fotos_".$_SESSION['ie']."/".$cod.".JPG' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
				</div>
			</div>";		
		return $texto;	
	}

	function secretaria_matriculas_listado_inscritos_grupo_citar_guardar()
	{	
		@session_start();
		
		
		$cor_rec =$_SESSION['cor_rec'];
		$tip=$_SESSION['tip'];

		$obj_fun= new functions();

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$ano_act=date('Y', time());		
		
		$obj_bd1 = new data ();
		
		$tip_per 	=$_POST['txttip_per'];
		$ced 		=$_POST['txtced_pro'];

		if($tip_per==''){
			$cor_pro =$_SESSION['cor_pro'];
			$ape_pro = $_SESSION['ape_pro'];
			$nom_pro = $_SESSION['nom_pro'];
		}else{
			if($tip_per=='pedagogico'){
				$obj_bd1->bd_consultar("SELECT cor_pro, ape_pro, nom_pro from m02t where (ced_pro='$ced')");
			}else{
				$obj_bd1->bd_consultar("SELECT cor_pro, ape_pro, nom_pro from m09t where (ced_pro='$ced')");
			}	
			if ($obj_bd1->numregistros>0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$cor_pro = $registro1['cor_pro'];
				$ape_pro = $registro1['ape_pro'];
				$nom_pro = $registro1['nom_pro'];
			}
		}
		
		$nue 		=trim($_POST['txtnue']);
		$edi 		=trim($_POST['txtedi']);
		$cp			=trim($_POST['txtcp']);
		$var_cp     =explode(";",$cp);
		$asi        =$var_cp[2];		
		$fec_cit	=date("Y-m-d",strtotime($_POST['txtfec']));
		$hor_cit	=date("H:i",strtotime($_POST['txthor']));
		$cod		=trim($_POST['txtcod']);
		$nom_est	=($_POST['txtnom']);
		
		$asu_cit	=trim($_POST['txtasunto']);
		$cit_gru	=$_POST['chkcit_gru'];
		$lug		=trim($_POST['txtlug']);
		$tip		=trim($_POST['opttip']);

		$obj_bd1->bd_consultar("SELECT * from m03t where (gru='{$var_cp[0]}')");
		if ($obj_bd1->numregistros>0)
		{
			$registro1 = $obj_bd1->bd_extraer();
			$niv = $registro1['niv'];
		}
		$cor_coo="";
		if($asi=="100"){
			$nom_asi="Coordinación de Convivencia";
		}else{
			if($asi=="102"){
		 		$nom_asi="Coordinación Académica";
		 	}else{
		 		if($asi=="103"){
			 		$nom_asi="Rectoría";
			 	}else{
			 		if($asi=="104"){
				 		$nom_asi="Admisiones";
				 		$cor_coo=$_SESSION['cor_pro'];
				 	}else{
						$obj_bd1->bd_consultar("Select * from m05t where (cod='$asi')");
						if ($obj_bd1->numregistros > 0)
						{		
							$registro1 = $obj_bd1->bd_extraer();
							$nom_asi=$registro1['des'];
						}
					}
				}
			}
		}
		$cor_pad="";
		$cor_mad="";
		$env_ema="";
		if($tip!="1"){
			$env_ema	=$_POST['chkenv_ema'];
			$obj_bd1->bd_consultar("Select cor from m12t where (cod_est='$cod')");
			if ($obj_bd1->numregistros>0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$cor_pad = $registro1[0];
			}
			$obj_bd1->bd_consultar("Select m13t.cor from m13t where (m13t.cod_est='$cod')");
			if ($obj_bd1->numregistros>0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$cor_mad = $registro1[0];
			}
		}
		
		$obj_bd = new data();
		$obj_bd->bd_base_sola($obj_bd->bdatos_pacad.$ano_act.$_SESSION['ie']);
		$obj_bd->bd_consultar("Select * from v11t where (ced_mae='$ced') and (est='0') order by fec_cit, hor_cit");
		if ($obj_bd->numregistros > 0)
		{
			$encontrado=false;
			if($cit_gru!='1'){
				$i=1;
				while (($i<=$obj_bd->numregistros)&&($encontrado==false))
				{
					$registro = $obj_bd->bd_extraer();
					$fec_cit_pro=date("Y-m-d",strtotime($registro['fec_cit']));
					$hor_cit_pro=date("H:i",strtotime($registro['hor_cit']));
					if($fec_cit==$fec_cit_pro){
						if($hor_cit==$hor_cit_pro){
							$texto='ADVERTENCIA!. \\n \\n Ya posee una cita para la fecha y hora indicados.';
							$encontrado=true;
						}
					}
					$i++;
				}
			}
			if($encontrado==false){
				if($nue==0){
					$campos="ced_mae, cod_asi, gru, cod_est, nom_est, fec_cit, hor_cit, est, fec_cre, hor_cre, asunto, cit_gru, lug, tip, ano, adm";
					$valores="'$ced', '{$var_cp[2]}', '{$var_cp[0]}', '{$cod}', '{$nom_est}', '{$fec_cit}', '{$hor_cit}', '0', '$fec', '$hor', '$asu_cit', '$cit_gru', '$lug', '$tip', '".$_SESSION['ano_lec']."', '1'";
					$obj_bd->bd_insertar("v11t",$campos,$valores);

					if($env_ema=="1"){
						$obj_bd->bd_consultar("Select * from v11t where (ced_mae='$ced') and (est='0') and (cod_est='$cod') and (cod_asi='{$var_cp[2]}') order by fec_cit, hor_cit");
						if ($obj_bd->numregistros > 0)
						{
							$registro = $obj_bd->bd_extraer();

							$id=$obj_fun->encrypt($registro['id']);

							$pag=$obj_fun->encrypt("academico_citas_confirmar");
							

							$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'' /><br><br>";
			
							$mensaje .= "Apreciado padre de familia o acudiente del aspirante <b>".$nom_est."</b> del grupo ".$var_cp[0]."<br><br>";
							$mensaje .= "Reciba usted un cordial saludo, a través de nuestra plataforma académica se ha enviado la siguiente citación:<br><br>";
							$mensaje .= "Cita con:".$nom_pro." ".$ape_pro."<br>";
							$mensaje .= "Correo     :".$cor_pro.".<br>";
							if($asi>='100'){
								$mensaje .= "Dependencia :".$nom_asi.".<br>";
							}else{
								$mensaje .= "Asignatura :".$nom_asi.".<br>";
							}
							$mensaje .= "Fecha      :".$fec_cit.".<br>";
							$mensaje .= "Hora       :".$hor_cit.".<br><br>";
							if($asu_cit!=""){
								$mensaje .= "Motivo       :".$asu_cit.".<br><br>";
							}
							if($lug!=""){
								$mensaje .= "Lugar de Encuentro :".$lug.".<br><br>";
							}
							$mensaje .= "<a href ='".$this->web_pag."/page.php?p=".$pag."&id=".$id."'>Pulse Aqu&iacute; para CONFIRMAR su asistencia a la cita.</a><br><br>";
							

							$asunto = 'Citación';
						}
						$not_pad=false;
						if($cor_pad!=""){
							$intento="";
reintentar_cita_pad:
							$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje);
							if ($enviado){
								$not_pad=true;
							}else{
								if($intento==""){
									$intento=1;
									goto reintentar_cita_pad;
								}
							}							
						}
						if($cor_mad!=""){
							$intento="";
reintentar_cita_mad:
							$enviado=$obj_fun->enviar_email($cor_mad,$asunto,$mensaje);
							if ($enviado){
								$not_pad=true;
							}else{
								if($intento==""){
									$intento=1;
									goto reintentar_cita_mad;
								}
							}							
						}						
						
						$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'' /><br><br>";
					
						$mensaje .= "Se ha creado la siguiente citación de admisiones:<br><br>";
						$mensaje .= "Aspirante :<b>".$ape_est." ".$nom_est."</b><br>";
						$mensaje .= "Grupo      :<b>".$var_cp[0]."</b><br><br>";
						$mensaje .= "Cita con :".$nom_pro." ".$ape_pro."<br>";
						if($asi>='100'){
							$mensaje .= "Dependencia :".$nom_asi.".<br>";
						}else{
							$mensaje .= "Asignatura :".$nom_asi.".<br>";
						}
						$mensaje .= "Fecha      :".$fec_cit.".<br>";
						$mensaje .= "Hora       :".$hor_cit.".<br><br>";					
						if($asu_cit!=""){
							$mensaje .= "Motivo       :".$asu_cit.".<br><br>";
						}
						if($lug!=""){
							$mensaje .= "Lugar de Encuentro :".$lug.".<br><br>";
						}
						if($not_pad){
							$mensaje .= "La notificación ha sido enviada a los padres de familia o acudientes.<br><br>";
						}else{
							$mensaje .= "Se presentó algún error al enviar el correo a los padres de familia, se debe enviar la citación con el estudiante.<br><br>";
							$mensaje1 = "Se presentó algún problema externo a la plataforma, al tratar de enviar el correo a los padres de familia, se debe enviar la citación con el estudiante.";										
							print "<script>alert('".$mensaje1."')</script>";						
						}
						

						$asunto = $var_cp[0].' Citación a Padres de Familia o Acudientes';
					
						$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje);
						if ($enviado){
							$texto='CITACIÓN!. \\n \\n La citación se ha generado con éxito.\\n \\n'.$fec_cit.' '.$hor_cit;
						}
						if($cor_coo!=""){
							$enviado=$obj_fun->enviar_email($cor_coo,$asunto,$mensaje);
						}
					}else{
						$texto='CITACIÓN!. \\n \\n La citación se ha generado con éxito.\\n \\n'.$fec_cit.' '.$hor_cit;
					}
				}else{
					$obj_bd1->bd_consultar("Select * from v11t where (ced_mae='$ced') and (cod_asi='{$var_cp[2]}') and (cod_est='$cod') and (est='0')");
					if ($obj_bd1->numregistros > 0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						
						$condicion="id='".$registro1['id']."'";
						$valores="fec_cit = '$fec_cit', hor_cit = '$hor_cit', asunto = '$asu_cit', cit_gru = '$cit_gru', lug = '$lug', tip = '$tip'";
						$obj_bd->bd_modificar_cond("v11t",$valores,$condicion);

						if($env_ema=="1"){
							$not_pad=false;
							
							$obj_bd->bd_consultar("Select * from v11t where (ced_mae='$ced') and (est='0') and (cod_est='$cod') and (cod_asi='{$var_cp[2]}') order by fec_cit, hor_cit");
							if ($obj_bd->numregistros > 0)
							{
								$registro = $obj_bd->bd_extraer();

								$id=$obj_fun->encrypt($registro['id']);
								
								$pag=$obj_fun->encrypt("academico_citas_confirmar");

								$intento="";

								$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'' /><br><br>";
			
								$mensaje .= "Apreciado padre de familia o acudiente del aspirante <b>".$nom_est."</b> del grupo ".$var_cp[0]."<br><br>";
								$mensaje .= "Presentamos excusas por las posibles molestias generadas, pero se ha modificado una citación y estos son los nuevos datos:<br><br>";
								$mensaje .= "Cita con :".$nom_pro." ".$ape_pro."<br>";
								$mensaje .= "Correo     :".$cor_pro.".<br>";
								if($asi>='100'){
									$mensaje .= "Dependencia :".$nom_asi.".<br>";
								}else{
									$mensaje .= "Asignatura :".$nom_asi.".<br>";
								}
								$mensaje .= "Fecha      :".$fec_cit.".<br>";
								$mensaje .= "Hora       :".$hor_cit.".<br><br>";
								if($asu_cit!=""){
									$mensaje .= "Motivo       :".$asu_cit.".<br><br>";
								}
								if($lug!=""){
									$mensaje .= "Lugar de Encuentro :".$lug.".<br><br>";
								}
								$mensaje .= "<a href ='".$this->web_pag."/page.php?p=".$pag."&id=".$id."'>Pulse Aqu&iacute; para CONFIRMAR su asistencia a la cita.</a><br><br>";
								

								$asunto = 'Modificación Cita';

								
								
							}
							if($cor_pad!=""){
								$intento="";
	reintentar_cita_pad2:
								$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje);
								if ($enviado){
									$not_pad=true;
								}else{
									if($intento==""){
										$intento=1;
										goto reintentar_cita_pad2;
									}
								}
							}
							if($cor_mad!=""){
								$intento="";
	reintentar_cita_mad2:
								$enviado=$obj_fun->enviar_email($cor_mad,$asunto,$mensaje);
								if ($enviado){
									$not_pad=true;
								}else{
									if($intento==""){
										$intento=1;
										goto reintentar_cita_mad2;
									}
								}
							}
							
							$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'' /><br><br>";
					
							$mensaje .= "Se ha modificado una citación de admisiones y estos son los nuevos datos:<br><br>";
							$mensaje .= "Aspirante :<b>".$ape_est." ".$nom_est."</b><br>";
							$mensaje .= "Grupo      :<b>".$var_cp[0]."</b><br><br>";
							$mensaje .= "Cita con :".$nom_pro." ".$ape_pro."<br>";
							if($asi>='100'){
								$mensaje .= "Dependencia :".$nom_asi.".<br>";
							}else{
								$mensaje .= "Asignatura :".$nom_asi.".<br>";
							}
							$mensaje .= "Fecha      :".$fec_cit.".<br>";
							$mensaje .= "Hora       :".$hor_cit.".<br><br>";					
							if($asu_cit!=""){
								$mensaje .= "Motivo       :".$asu_cit.".<br><br>";
							}
							if($lug!=""){
								$mensaje .= "Lugar de Encuentro :".$lug.".<br><br>";
							}
							if($not_pad){
								$mensaje .= "La notificación ha sido enviada a los padres de familia o acudientes.<br><br>";
								print "<script>alert('".$mensaje."')</script>";
							}else{
								$mensaje .= "Se presentó algún error al enviar el correo a los padres de familia, se debe enviar la citación con el estudiante.<br><br>";
								$mensaje1 = "Se presentó algún problema externo a la plataforma, al tratar de enviar el correo a los padres de familia, se debe enviar la citación con el estudiante.";										
								print "<script>alert('".$mensaje1."')</script>";						
							}
							

							$asunto = $var_cp[0].' Citación a Padres de Familia o Acudientes';
						
							$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje);
							if ($enviado){						
								$texto='CITACIÓN!. \\n \\n La citación se ha modificado con éxito.';
							}
							if($cor_coo!=""){
								$enviado=$obj_fun->enviar_email($cor_coo,$asunto,$mensaje);
							}
						}else{
							$texto='CITACIÓN!. \\n \\n La citación se ha generado con éxito.\\n \\n'.$fec_cit.' '.$hor_cit;
						}
					}	
				}
			}			
		}else{
			
			$campos="ced_mae, cod_asi, gru, cod_est, nom_est, fec_cit, hor_cit, est, fec_cre, hor_cre, asunto, cit_gru, lug, tip, ano, adm";
			$valores="'$ced', '{$var_cp[2]}', '{$var_cp[0]}', '{$cod}', '{$nom_est}', '{$fec_cit}', '{$hor_cit}', '0', '$fec', '$hor', '$asu_cit', '$cit_gru', '$lug', '$tip', '".$_SESSION['ano_lec']."', '1'";
			$obj_bd->bd_insertar("v11t",$campos,$valores);

			if($env_ema=="1"){
				$not_pad=false;
				
					
				$obj_bd->bd_consultar("Select * from v11t where (ced_mae='$ced') and (est='0') and (cod_est='$cod') and (cod_asi='{$var_cp[2]}') order by fec_cit, hor_cit");
				if ($obj_bd->numregistros > 0)
				{
					$registro = $obj_bd->bd_extraer();

					$id=$obj_fun->encrypt($registro['id']);
					
					$pag=$obj_fun->encrypt("academico_citas_confirmar");
			

					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'' /><br><br>";
			
					$mensaje .= "Apreciado padre de familia o acudiente del aspirante <b>".$nom_est."</b> del grupo ".$var_cp[0]."<br><br>";
					$mensaje .= "Reciba usted un cordial saludo, a través de nuestra plataforma académica se ha enviado la siguiente citación:<br><br>";
					$mensaje .= "Cita con :".$nom_pro." ".$ape_pro."<br>";
					$mensaje .= "Correo     :".$cor_pro.".<br>";
					if($asi>='100'){
						$mensaje .= "Dependencia :".$nom_asi.".<br>";
					}else{
						$mensaje .= "Asignatura :".$nom_asi.".<br>";
					}
					$mensaje .= "Fecha      :".$fec_cit.".<br>";
					$mensaje .= "Hora       :".$hor_cit.".<br><br>";
					if($asu_cit!=""){
						$mensaje .= "Motivo       :".$asu_cit.".<br><br>";
					}
					if($lug!=""){
						$mensaje .= "Lugar de Encuentro :".$lug.".<br><br>";
					}
					$mensaje .= "<a href ='".$this->web_pag."/page.php?p=".$pag."&id=".$id."'>Pulse Aqu&iacute; para CONFIRMAR su asistencia a la cita.</a><br><br>";
					

					$asunto = 'Citación';
				}
				if($cor_pad!=""){		
					$intento="";
	reintentar_cita_pad3:
					$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje);
					if ($enviado){
						$not_pad=true;
					}else{
						if($intento==""){
							$intento=1;
							goto reintentar_cita_pad3;
						}
					}
				}
				if($cor_mad!=""){		
					$intento="";
	reintentar_cita_mad3:
					$enviado=$obj_fun->enviar_email($cor_mad,$asunto,$mensaje);
					if ($enviado){
						$not_pad=true;
					}else{
						if($intento==""){
							$intento=1;
							goto reintentar_cita_mad3;
						}
					}
				}
				
				$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  height='100px'' /><br><br>";
					
				$mensaje .= "Se ha creado la siguiente citación de admisiones:<br><br>";
				$mensaje .= "Aspirante  :<b>".$ape_est." ".$nom_est."</b><br>";
				$mensaje .= "Grupo      :<b>".$var_cp[0]."</b><br><br>";
				$mensaje .= "Cita con :".$nom_pro." ".$ape_pro."<br>";
				if($asi>='100'){
					$mensaje .= "Dependencia :".$nom_asi.".<br>";
				}else{
					$mensaje .= "Asignatura :".$nom_asi.".<br>";
				}
				$mensaje .= "Fecha      :".$fec_cit.".<br>";
				$mensaje .= "Hora       :".$hor_cit.".<br><br>";					
				if($asu_cit!=""){
					$mensaje .= "Motivo       :".$asu_cit.".<br><br>";
				}
				if($lug!=""){
					$mensaje .= "Lugar de Encuentro :".$lug.".<br><br>";
				}
				if($not_pad){
					$mensaje .= "La notificación ha sido enviada a los padres de familia o acudientes.<br><br>";
				}else{
					$mensaje .= "Se presentó algún problema externo a la plataforma, al tratar de enviar el correo a los padres de familia, se debe enviar la citación con el estudiante.<br><br>";						
					$mensaje1 = "Se presentó algún problema externo a la plataforma, al tratar de enviar el correo a los padres de familia, se debe enviar la citación con el estudiante.";										
					print "<script>alert('".$mensaje1."')</script>";
				}
				

				$asunto = $var_cp[0].' Citación a Padres de Familia o Acudientes';
			
				$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje);
				if ($enviado){
					$texto='CITACIÓN!. \\n \\n La citación se ha generado con éxito.\\n \\n'.$fec_cit.' '.$hor_cit;
				}
				if($cor_coo!=""){
					$enviado=$obj_fun->enviar_email($cor_coo,$asunto,$mensaje);
				}
			}else{
				$texto='CITACIÓN!. \\n \\n La citación se ha generado con éxito.\\n \\n'.$fec_cit.' '.$hor_cit;
			}
		}
		$gruenc = $obj_fun->encrypt($var_cp[0]);
		if($edi=="0"){
			print "<script>alert('".$texto."')</script>";
			$pag='secretaria_matriculas_listado_inscritos_grupo';
			print "<script>window.location.href='page.php?p=".$obj_fun->encrypt($pag)."&c=".$gruenc."'</script>";			
		}else{
			print "<script>alert('".$texto."')</script>";
			$pag='secretaria_matriculas_listado_inscritos_grupo';
			print "<script>window.location.href='page.php?p=".$obj_fun->encrypt($pag)."&c=".$gruenc."'</script>";	
		}
		//return $texto;
	}

	function secretaria_matriculas_listado_cupo($portal)
	{
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_lec=$_SESSION['ano_lec'];
		$ano_cup=$ano_lec + 1;
		$pag3="pdf/inf_cup.php";
		$letra=$_REQUEST['l'];
		$obj_fun= new functions();
		$texto.="<div id='encabezado_lista'><h2 style='display:inline-block;'>Estudiantes que reservaron CUPO para el año $ano_cup</h2><div id='superior_lista_boton2' style='display:inline-block;'><button type='button' class='bot_for' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Imprimir</button></div></div>";

		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd1 = new data();
		
		$obj_bd->bd_consultar("Select gru, niv from m03t order by CAST(niv AS SIGNED), gru");
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:3%'><h4>N°</h4></div>
						 <div id='col2' style='width:7%'><h4>Grupo</h4></div>
						 <div id='col3' style='width:20%'><h4>Total Grupo</h4></div>
						 <div id='col4' style='width:10%'><h4>Reservaron</h4></div>
						 <div id='col5' style='width:3%'><img src='img/modificar.png' width='20' height='20' title='Señale un registro para Ver Grupo'></div>";
			
			$texto.="</li>";
			
			$pag1=$obj_fun->encrypt($portal.'_matriculas_listado_cupo_grupo');

			$men='';
			
			date_default_timezone_set("America/Bogota");
			$hor=date('H:i', time());
			$fec=date('Y-m-d', time());
			//$hor_mod_not=date("h:i",strtotime('+30 minute',strtotime($hor)));

			$i=1;
			$tot_tot_gru=0;
			$tot_sep_cup=0;
			$fondo=false;
			$fila=0;
	        $tot_ti=2;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$gru=$registro["gru"];
				$gruenc=$obj_fun->encrypt($gru);

				$tot_gru=0;
				$sep_cup=0;
				
				$obj_bd1->bd_consultar("Select gru, count(cod_est), niv from m10t where (mat='1') and (can='') group by gru, niv HAVING (gru='$gru')");
				if ($obj_bd1->numregistros > 0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$tot_gru=$registro1[1];
				}

				$obj_bd1->bd_consultar("Select gru, count(cod_est), niv from m10t where (mat='1') and (can='') and (sep_cup='1') group by gru, niv HAVING (gru='$gru')");
				if ($obj_bd1->numregistros > 0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$sep_cup=$registro1[1];
				}
				if(($tot_gru!=0)||($sep_cup!=0)){
					$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
								 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
								 <div id='col1' style='width:3%'>".($fila+1)."</div>
								 <div id='col2' style='width:7%'>{$gru}</div>
								 <div id='col3' style='width:20%'>{$tot_gru}</div>
								 <div id='col4' style='width:10%'>{$sep_cup}</div>
								 <div id='col5' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag1&quot;,&quot;$gruenc&quot;)'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/modificar.png' width='20' height='20' title='Ver Grupo'></a></div>";
					/*$texto.="	 <div id='col7' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag2&quot;,&quot;$gruenc&quot;)'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/descargar.png' width='20' height='20' title='Descargar Archivos'></a></div>";*/
					$texto.="	</div>
							 </li>";
					$tot_tot_gru+=$tot_gru;
					$tot_sep_cup+=$sep_cup;
					$fila++;
					$fondo=!$fondo;
				}
				$i+=1;
				
			}
			$texto.="<li>
						 <div id='col1' style='width:3%'></div>
						 <div id='col2' style='width:7%'><h4>TOTAL</h4></div>
						 <div id='col3' style='width:20%'><h4>$tot_tot_gru</h4></div>
						 <div id='col4' style='width:10%'><h4>$tot_sep_cup</h4></div>
						 <div id='col5' style='width:3%'></div>";
						 /*<div id='col6' style='width:3%'></div>*/
						 
			$texto.="</li>";
		}
		$texto.="</ul>
				</div>		
		";
		return $texto;	
	}

	function secretaria_matriculas_listado_cupo_grupo($portal)
	{
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_lec=$_SESSION['ano_lec'];
		$ano_cup=$ano_lec + 1;
		$gruenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$gru=$obj_fun->decrypt($gruenc);

		$obj_fun= new functions();
		$texto.="<div id='encabezado_lista'><h2>Estudiantes que reservaron CUPO para el año $ano_cup Grupo $gru</h2></div>";

		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd1 = new data();
		
		$pag1=$obj_fun->encrypt('secretaria_matriculas_listado_cupo_grupo_autorizar');

		$obj_bd->bd_consultar("Select * from m10t where (gru='$gru') and (mat='1') and (can='') order by gru, ape_est, nom_est");
		if ($obj_bd->numregistros > 0)
		{
			$texto.="
					<li>
						 <div id='col1' style='width:3%;'><h4>N°</h4></div>
						 <div id='col2' style='width:10%;'><h4>Código</h4></div>
						 <div id='col3' style='width:24%;'><h4>Apellidos</h4></div>
						 <div id='col4' style='width:24%;'><h4>Nombre</h4></div>
						 <div id='col5' style='width:15%;'><h4>Fecha de Reserva</h4></div>
						 <div id='col6' style='width:15%;'><h4>Hora de Reserva</h4></div>";
			if(($_SESSION['cargo']=='Secretaría Académica')||($_SESSION['cargo']=='Rector')){			 
				$texto.="<div id='col7' style='width:3%;'><img src='img/autoriza.png' width='20' height='20' title='Señale un registro para autorizar separar cupo con cartera pendiente'></div>";
			}			 
			$texto.="
					</li>";
			
			date_default_timezone_set("America/Bogota");
			$hor=date('H:i', time());
			$fec=date('Y-m-d', time());
			//$hor_mod_not=date("h:i",strtotime('+30 minute',strtotime($hor)));

			$i=1;
			$fondo=false;
			$fila=0;
	        $tot_ti=1;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();
				$id=$registro["id"];		  
				$cod_est=$registro["cod_est"];
				$codenc=$obj_fun->encrypt($cod_est);
				$gru=$registro["gru"];
				$ape1=$registro["ape_est"];
				$nom1=$registro["nom_est"];
				$aut_sep_cup=$registro["aut_sep_cup"];
				
				$nombre_profesor="";
				$fec_res="No ha reservado";
				$hor_res="";
				if($aut_sep_cup=='1'){
					$hor_res="Autorizado";
				}
				$obj_bd1->bd_consultar("Select * from v47t where (cod_est='$cod_est') LIMIT 1");
				if ($obj_bd1->numregistros > 0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$fec_res=$registro1['fec'];
					$hor_res=$registro1['hor'];
				}

				$texto.="<li ";if($nombre_profesor!=""){$texto.="title='Matriculó ".$nombre_profesor."'";}$texto.="onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' title=''>
							<div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:3%'>{$i}</div>
							 <div id='col3' style='width:10%'>{$cod_est}</div>
							 <div id='col4' style='width:24%'>{$ape1}</div>
							 <div id='col5' style='width:24%'>{$nom1}</div>";
				$texto.="	<div id='col6' style='width:15%'>{$fec_res}</div>";
				$texto.="	<div id='col7' style='width:15%'>{$hor_res}</div>";
				if(($_SESSION['cargo']=='Secretaría Académica')||($_SESSION['cargo']=='Rector')){
						$texto.="<div id='col7' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;Autorizar&quot;,&quot;$pag1&quot;,&quot;$codenc&quot;)'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/autoriza.png' width='20' height='20' title='Autorizar a separar cupo con cartera pendiente'></a></div>";
					}
				$texto.="	</div>
						 </li>";
				$i+=1;
				$fila++;
				$fondo=!$fondo;
			}

		}
		$texto.="</ul>
				</div>		
		";
		return $texto;	
	}

	function secretaria_matriculas_listado_cupo_grupo_autorizar(){
		date_default_timezone_set("America/Bogota");			
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());
		$obj_fun= new functions();
		@session_start();
		$usu=$_SESSION['ced_pro'];
		
		$cod_est = $obj_fun->decrypt($_REQUEST['c']);

		$obj_bd = new data();
		
		$condicion="(cod_est='".$cod_est."')";
		$valores="aut_sep_cup='1', usu_aut_sep_cup='$usu', fec_aut_sep_cup='$fec', hor_aut_sep_cup='$hor'";
		$obj_bd->bd_modificar_cond('m10t', $valores, $condicion);

		$obj_bd->bd_consultar("Select gru from m10t where (cod_est='".$cod_est."')");	
		if ($obj_bd->numregistros>0){
			$registro = $obj_bd->bd_extraer();		  
			$gru=$registro["gru"];
		}

		$texto="AUTORIZACIÓN PARA SEPARAR CUPO. \\n \\n se ha AUTORIZADO al estudiante para separar cupo con cartera pendiente.";
		print "<script>alert('".$texto."')</script>";
		
		$pag='secretaria_matriculas_listado_cupo_grupo';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."&c=".$obj_fun->encrypt($gru)."'</script>";
	}

	function secretaria_matriculas_listado_personal($portal)
	{
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_lec=$_SESSION['ano_lec'];
		$ano_cup=$ano_lec + 1;
		$pag3="pdf/inf_cup.php";
		$letra=$_REQUEST['l'];
		$obj_fun= new functions();
		$texto.="<div id='encabezado_lista'><h2 style='display:inline-block;'>Personal que Matriculó para el año $ano_lec</h2><div id='superior_lista_boton2' style='display:inline-block;'></div></div>";

		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd1 = new data();
		
		$mat_per=array();
		$mat_ced_per=array();
		$mat_can_est=array();

		$obj_bd->bd_consultar("SELECT usu_mat, count(cod_est) FROM m10t where mat='1' GROUP BY usu_mat order by usu_mat");
		if ($obj_bd->numregistros > 0)
		{
			$i=1;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();
				$usu_mat=$registro["usu_mat"];
				$mat_ced_per[]=$usu_mat;

				$nombre_profesor="";
				$obj_bd1->bd_consultar("Select * from m02t where (ced_pro='$usu_mat') LIMIT 1");
				if ($obj_bd1->numregistros == 0){
					$obj_bd1->bd_consultar("Select * from m02t_eli where (ced_pro='$usu_mat') LIMIT 1");
					if ($obj_bd1->numregistros == 0){
						$obj_bd1->bd_consultar("Select * from m09t where (ced_pro='$usu_mat') LIMIT 1");
						if ($obj_bd1->numregistros == 0){
							$obj_bd1->bd_consultar("Select * from m09t_eli where (ced_pro='$usu_mat') LIMIT 1");
							if ($obj_bd1->numregistros == 0){
								$obj_bd1->bd_base($this->bdatos_pacad.($ano_lec-1));
								$obj_bd1->bd_consultar("Select * from m02t where (ced_pro='$usu_mat') LIMIT 1");
								if ($obj_bd1->numregistros == 0){
									$obj_bd1->bd_consultar("Select * from m02t_eli where (ced_pro='$usu_mat') LIMIT 1");
									if ($obj_bd1->numregistros == 0){
										$obj_bd1->bd_consultar("Select * from m09t where (ced_pro='$usu_mat') LIMIT 1");
										if ($obj_bd1->numregistros == 0){
											$obj_bd1->bd_consultar("Select * from m09t_eli where (ced_pro='$usu_mat') LIMIT 1");
										}
									}
								}
								$obj_bd1->bd_base($this->bdatos_pacad.$ano_lec);
							}
						}
					}
				}	
				if ($obj_bd1->numregistros > 0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$nombre_profesor=$registro1['nom_pro']." ".$registro1['ape_pro'];
				}

				$mat_per[]=$nombre_profesor;
				$mat_can_est[]=$registro[1];
				$i++;
			}
			array_multisort($mat_per,SORT_ASC,SORT_STRING,$mat_ced_per,$mat_can_est);

		}
		
		if(count($mat_per)>0){
			$texto.="<li>
						 <div id='col1' style='width:3%'><h4>N°</h4></div>
						 <div id='col2' style='width:20%'><h4>Cédula</h4></div>
						 <div id='col3' style='width:30%'><h4>Nombre</h4></div>
						 <div id='col4' style='width:20%'><h4>Total Estudiantes</h4></div>
						 <div id='col5' style='width:3%'><img src='img/modificar.png' width='20' height='20' title='Señale un registro para Ver por Grupos'></div>";
			
			$texto.="</li>";
			
			$pag1=$obj_fun->encrypt($portal.'_matriculas_listado_personal_grupo');

			$men='';
			
			date_default_timezone_set("America/Bogota");
			$hor=date('H:i', time());
			$fec=date('Y-m-d', time());
			//$hor_mod_not=date("h:i",strtotime('+30 minute',strtotime($hor)));

			$tot_tot_gru=0;
			$fondo=false;
			$fila=0;
	        $tot_ti=2;
	        for ($i=0; $i < count($mat_per); $i++) { 
	        	$usu_mat=$mat_ced_per[$i];
				$usu_matenc=$obj_fun->encrypt($usu_mat);
				$nom_per=$mat_per[$i];
				$can_est=$mat_can_est[$i];

				$tot_gru=0;
				
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:3%'>".($fila+1)."</div>
							 <div id='col2' style='width:20%'>{$usu_mat}</div>
							 <div id='col3' style='width:30%'>{$nom_per}</div>
							 <div id='col4' style='width:20%'>{$can_est}</div>
							 <div id='col5' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag1&quot;,&quot;$usu_matenc&quot;)'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/modificar.png' width='20' height='20' title='Ver por grupos'></a></div>";
				/*$texto.="	 <div id='col7' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag2&quot;,&quot;$gruenc&quot;)'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/descargar.png' width='20' height='20' title='Descargar Archivos'></a></div>";*/
				$texto.="	</div>
						 </li>";
				$tot_tot_gru+=$can_est;
				$fila++;
				$fondo=!$fondo;
				
			}
			$texto.="<li>
						 <div id='col1' style='width:3%'></div>
						 <div id='col2' style='width:30%'><h4>TOTAL</h4></div>
						 <div id='col3' style='width:20%'><h4>$tot_tot_gru</h4></div>
						 <div id='col5' style='width:3%'></div>";
						 /*<div id='col6' style='width:3%'></div>*/
						 
			$texto.="</li>";
		}
		$texto.="</ul>
				</div>		
		";
		return $texto;	
	}

	function secretaria_matriculas_listado_personal_grupo($portal)
	{
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_lec=$_SESSION['ano_lec'];
		$usu_matenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$usu_mat=$obj_fun->decrypt($usu_matenc);

		$obj_fun= new functions();
		$obj_bd = new data();
		$obj_bd1 = new data();

		$nombre_profesor="";
		$obj_bd1->bd_consultar("Select * from m02t where (ced_pro='$usu_mat') LIMIT 1");
		if ($obj_bd1->numregistros == 0){
			$obj_bd1->bd_consultar("Select * from m02t_eli where (ced_pro='$usu_mat') LIMIT 1");
			if ($obj_bd1->numregistros == 0){
				$obj_bd1->bd_consultar("Select * from m09t where (ced_pro='$usu_mat') LIMIT 1");
				if ($obj_bd1->numregistros == 0){
					$obj_bd1->bd_consultar("Select * from m09t_eli where (ced_pro='$usu_mat') LIMIT 1");
					if ($obj_bd1->numregistros == 0){
						$obj_bd1->bd_base($this->bdatos_pacad.($ano_lec-1));
						$obj_bd1->bd_consultar("Select * from m02t where (ced_pro='$usu_mat') LIMIT 1");
						if ($obj_bd1->numregistros == 0){
							$obj_bd1->bd_consultar("Select * from m02t_eli where (ced_pro='$usu_mat') LIMIT 1");
							if ($obj_bd1->numregistros == 0){
								$obj_bd1->bd_consultar("Select * from m09t where (ced_pro='$usu_mat') LIMIT 1");
								if ($obj_bd1->numregistros == 0){
									$obj_bd1->bd_consultar("Select * from m09t_eli where (ced_pro='$usu_mat') LIMIT 1");
								}
							}
						}
						$obj_bd1->bd_base($this->bdatos_pacad.$ano_lec);
					}
				}
			}
		}

		if ($obj_bd1->numregistros > 0)
		{
			$registro1 = $obj_bd1->bd_extraer();
			$nombre_profesor=$registro1['nom_pro']." ".$registro1['ape_pro'];
		}	

		$texto.="<div id='encabezado_lista'><h2>Grupos Matriculados para el año $ano_lec por $nombre_profesor</h2></div>";

		$texto.="<div id='listado'>
					<ul>";
		
		$obj_bd->bd_consultar("SELECT gru, count(gru) FROM m10t WHERE usu_mat='$usu_mat' and mat='1' GROUP BY gru order by CAST(niv as SIGNED), gru");
		if ($obj_bd->numregistros > 0)
		{
			$texto.="
					<li>
						 <div id='col1' style='width:3%;'><h4>N°</h4></div>
						 <div id='col2' style='width:20%;'><h4>Grupo</h4></div>
						 <div id='col3' style='width:20%;'><h4>Estudiantes Matriculados</h4></div>
						 <div id='col4' style='width:3%'><img src='img/modificar.png' width='20' height='20' title='Señale un registro para Ver Estudiantes'></div>
					</li>";
			$pag1=$obj_fun->encrypt($portal.'_matriculas_listado_personal_grupo_estudiantes');

			date_default_timezone_set("America/Bogota");
			$hor=date('H:i', time());
			$fec=date('Y-m-d', time());
			//$hor_mod_not=date("h:i",strtotime('+30 minute',strtotime($hor)));

			$i=1;
			$fondo=false;
			$tot_tot_gru=0;
			$fila=0;
	        $tot_ti=2;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();
				$gru=$registro["gru"];
				$gruenc=$obj_fun->encrypt($gru);
				$can_est=$registro[1];
				$cp=$usu_matenc.";".$gruenc;
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' title=''>
							<div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:3%'>{$i}</div>
							 <div id='col2' style='width:20%'>{$gru}</div>
							 <div id='col3' style='width:20%'>{$can_est}</div>
							 <div id='col4' style='width:3%'><a href='#' onclick='abrir_enlace(&quot;$pag1&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/modificar.png' width='20' height='20' title='Ver Estudiantes'></a></div>";
				$texto.="	</div>
						 </li>";
				$tot_tot_gru+=$can_est;
				$i+=1;
				$fila++;
				$fondo=!$fondo;
			}
			$texto.="<li>
						 <div id='col1' style='width:3%'></div>
						 <div id='col2' style='width:20%'><h4>TOTAL</h4></div>
						 <div id='col3' style='width:20%'><h4>$tot_tot_gru</h4></div>
						 <div id='col5' style='width:3%'></div>";
						 /*<div id='col6' style='width:3%'></div>*/
						 
			$texto.="</li>";
		}
		$texto.="</ul>
				</div>		
		";
		return $texto;	
	}

	function secretaria_matriculas_listado_personal_grupo_estudiantes($portal)
	{
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_lec=$_SESSION['ano_lec'];

		$var_cp=explode(";",$_REQUEST['cp']);
		$usu_matenc=$var_cp[0];
		$gruenc=$var_cp[1];
		$obj_fun= new functions();
		$usu_mat=$obj_fun->decrypt($usu_matenc);
		$gru=$obj_fun->decrypt($gruenc);

		$obj_fun= new functions();

		$obj_bd = new data();
		$obj_bd1 = new data();
		$nombre_profesor="";
		$obj_bd1->bd_consultar("Select * from m02t where (ced_pro='$usu_mat') LIMIT 1");
		if ($obj_bd1->numregistros == 0){
			$obj_bd1->bd_consultar("Select * from m02t_eli where (ced_pro='$usu_mat') LIMIT 1");
			if ($obj_bd1->numregistros == 0){
				$obj_bd1->bd_consultar("Select * from m09t where (ced_pro='$usu_mat') LIMIT 1");
				if ($obj_bd1->numregistros == 0){
					$obj_bd1->bd_consultar("Select * from m09t_eli where (ced_pro='$usu_mat') LIMIT 1");
					if ($obj_bd1->numregistros == 0){
						$obj_bd1->bd_base($this->bdatos_pacad.($ano_lec-1));
						$obj_bd1->bd_consultar("Select * from m02t where (ced_pro='$usu_mat') LIMIT 1");
						if ($obj_bd1->numregistros == 0){
							$obj_bd1->bd_consultar("Select * from m02t_eli where (ced_pro='$usu_mat') LIMIT 1");
							if ($obj_bd1->numregistros == 0){
								$obj_bd1->bd_consultar("Select * from m09t where (ced_pro='$usu_mat') LIMIT 1");
								if ($obj_bd1->numregistros == 0){
									$obj_bd1->bd_consultar("Select * from m09t_eli where (ced_pro='$usu_mat') LIMIT 1");
								}
							}
						}
						$obj_bd1->bd_base($this->bdatos_pacad.$ano_lec);
					}
				}
			}
		}

		if ($obj_bd1->numregistros > 0)
		{
			$registro1 = $obj_bd1->bd_extraer();
			$nombre_profesor=$registro1['nom_pro']." ".$registro1['ape_pro'];
		}

		$texto.="<div id='encabezado_lista'><h2>Estudiantes Matriculados en $gru para el año $ano_lec por $nombre_profesor</h2></div>";

		$texto.="<div id='listado'>
					<ul>";		
		$obj_bd->bd_consultar("Select * from m10t where (usu_mat='$usu_mat') and (mat='1') and (gru='$gru') order by ape_est, nom_est");
		if ($obj_bd->numregistros > 0)
		{
			$texto.="
					<li>
						 <div id='col1' style='width:3%;'><h4>N°</h4></div>
						 <div id='col2' style='width:10%;'><h4>Código</h4></div>
						 <div id='col3' style='width:24%;'><h4>Apellidos</h4></div>
						 <div id='col4' style='width:24%;'><h4>Nombre</h4></div>
						 <div id='col5' style='width:17%;'><h4>Fecha de Matrícula</h4></div>
					</li>";
			
			date_default_timezone_set("America/Bogota");
			$hor=date('H:i', time());
			$fec=date('Y-m-d', time());
			//$hor_mod_not=date("h:i",strtotime('+30 minute',strtotime($hor)));

			$i=1;
			$fondo=false;
			$fila=0;
	        $tot_ti=2;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();
				$id=$registro["id"];		  
				$cod_est=$registro["cod_est"];
				$gru=$registro["gru"];
				$ape1=$registro["ape_est"];
				$nom1=$registro["nom_est"];
				$fec_mat=$registro["fec_mat"];
				
				
				$texto.="<li  onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' title=''>
							<div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:3%'>{$i}</div>
							 <div id='col3' style='width:10%'>{$cod_est}</div>
							 <div id='col4' style='width:24%'>{$ape1}</div>
							 <div id='col5' style='width:24%'>{$nom1}</div>";
				$texto.="	 <div id='col6' style='width:17%'>{$fec_mat}</div>";
				$texto.="	</div>
						 </li>";
				$i+=1;
				$fila++;
				$fondo=!$fondo;
			}

		}
		$texto.="</ul>
				</div>		
		";
		return $texto;	
	}

	function secretaria_estudiantes_papelera($portal)
	{
		$ced=$_POST['txtbus'];
		@session_start();
		$tip=$_SESSION['tip'];
		$ano=$_SESSION['ano_lec'];

		$letra=$_REQUEST['l'];
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt($portal.'_estudiantes_papelera');

		$texto="<div id='superior_lista'></div>";
		
		$texto.="<div id='menu_buscar'>
				<ul>";
			
		for($i=65;$i<=90;$i++)
		{
			$l=chr($i);
			$texto.="<a href ='page.php?p=$pag&l=$l'><li>$l</li></a>";
		}
		$texto.="<a href ='page.php?p=$pag&l=%' title='TODOS'><li>*</li></a>";		
		$texto.="</ul>
				</div>";
		if($ced==""){	
			if (($letra=='')||($letra=='%'))
			{	
				$texto.="<div id='encabezado_lista'><h2>Estudiantes Eliminados $ano</h2></div>";
			}
			else
			{
				$texto.="<div id='encabezado_lista'><h2>Estudiantes Eliminados Filtrados por $letra $ano</h2></div>";
			}
		}else{
			$texto.="<div id='encabezado_lista'><h2>Estudiantes Eliminados Filtrados por $ced $ano</h2></div>";
		}
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		if($ced==""){
			$obj_bd->bd_consultar("Select * from m10t_eli where (ape_est like '".$letra."%') order by ape_est");
		}else{
			$obj_bd->bd_consultar("Select * from m10t_eli where (ced_est like '".$ced."%') order by cod_est");
		}
		
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:27%'><h4>Código</h4></div>
						 <div id='col2' style='width:60%'><h4>Nombre</h4></div>
						 <div id='col3' style='width:3%'><img src='img/vista.png' width='20' height='20' title='Señale un registro para consultar'></div>
						 <div id='col4' style='width:3%'><img src='img/restaurar.png' width='20' height='20' title='Señale un registro para Restaurar'></div>";
			
			$texto.="</li>";
			
			$pag=$obj_fun->encrypt($portal.'_estudiantes_papelera_consultar');
			$pag1=$obj_fun->encrypt($portal.'_estudiantes_papelera_restaurar');
			$men='RESTAURAR';
			
			$i=1;
			$fondo=false;
			$fila=0;
			$tot_ti=2;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$cod=$registro["cod_est"];
				$codenc=$obj_fun->encrypt($cod);
				$ape1=$registro["ape_est"];
				$nom1=$registro["nom_est"];
				
				$nombre = $ape1." ".$nom1;
				
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:27%'>$cod</div>
							 <div id='col2' style='width:60%; text-align:left'>$nombre</div>
							 <div id='col3' style='width:3%'><a href='page.php?p=$pag&c=$codenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/vista.png' width='20' height='20' title='Consultar registro'></a></div>
							 <div id='col4' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag1&quot;,&quot;$codenc&quot;)'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/restaurar.png' width='20' height='20' title='Restaurar registro'></a></div>";
				
				$texto.="	</div>
						 </li>";
				$i+=1;
				$fila++;
				$fondo=!$fondo;
			}

		}
		$texto.="</ul>
				</div>		
		";
		return $texto;	
	}
	function secretaria_estudiantes_papelera_consultar($portal)
	{
		$obj_fun= new functions();
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$pag=$obj_fun->encrypt($portal."_estudiantes_papelera");

		$cod=$obj_fun->decrypt($_REQUEST["c"]);
		
		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
		
		$obj_bd = new data();
		$obj_bd->bd_base($this->bdatos_pacad.$ano);
		$obj_bd->bd_consultar("Select * from m10t_eli where (cod_est=".$cod.")");
		if ($obj_bd->numregistros != 0){
			$registro = $obj_bd->bd_extraer();
			$codigo=$registro['cod_est'];
		}
		
		$tip=$_SESSION['tip'];

		$categoria=$_SESSION['categoria'];
		$solo_lectura=" readonly";
		if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')){
			$solo_lectura="";
		}

		$requerido="";
		if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){
			$requerido=" required";
		}

		$obj_bd2 = new data ();
		$obj_bd2->bd_base_gen();
											

		$pag=$obj_fun->encrypt($portal."_estudiantes_papelera");
		$texto.="<div id='encabezado'><h2>Datos Generales del Estudiante ELIMINADO Año Lectivo $ano</h2></div>
				<div id='formulario' style='width: 75%; display:inline-block;'>
					<form action='page.php?p=$pag' method='post' name='frm'>
						<ul>
							<li>
								<label for='txtcod_est'>C&oacute;digo:</label>
								<input type='number' id='txtcod_est' name='txtcod_est' placeholder='00000' value='{$codigo}' required ";if($id!=""){$texto.=" readonly";}else{$texto.=$solo_lectura;}$texto.="/>
							</li>
							<li>
						        <label for='txtape_est'>Apellidos:</label>
						        <input type='text' id='txtape_est' name='txtape_est' value='{$registro['ape_est']}' required".$solo_lectura."/>
						       </li>
							<li>
						        <label for='txtnom_est'>Nombres:</label>
						        <input type='text' id='txtnom_est' name='txtnom_est' value='{$registro['nom_est']}' required".$solo_lectura."/>
						       </li>
							<li>
								<label for='txtgru'>Grupo:</label>";
							$obj_bd3 = new data ();
							if(($_SESSION['categoria']=='familia')||($_SESSION['inscripcion']=='1')){$obj_bd3->bd_base($this->bdatos_pacad.$_SESSION['ano_mat']);}
							if($solo_lectura==" readonly"){
								$texto.="<input type='text' name='txtgru' id='txtgru' value='{$registro['gru']}' readonly>";
							}else{
								
								$obj_bd3->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");				
								if ($obj_bd3->numregistros > 0){		
									$texto.="<select name='txtgru' id='txtgru' required ";if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')){$texto.="onChange='Verificar_notas_codigo(&quot;{$obj_fun->encrypt($codigo)}&quot;,&quot;{$registro['gru']}&quot;,this.id)'";}$texto.=">
											  <option value=''>Seleccione un grupo...</option>";
									$i=1;
									while ($i<=$obj_bd3->numregistros){
										$registro3 = $obj_bd3->bd_extraer();		  
										$gru=$registro3["gru"];
										$texto.="<option value='$gru'";if($gru==$registro['gru']){$texto.=" selected";}$texto.=">$gru</option>";
										$i=$i+1;
									}
								}
								else{
									$texto.= "<select disabled='disabled' name='txtgru' id='txtgru'>";		
									$texto.= "<option value='0'>No hay grupos...</option>";
								}
								$texto.="</select>";
							}
							$texto.="
							</li>
							<li>
							    <label for='txttip_doc'>Tipo de Documento:</label>";
							    if($solo_lectura==" readonly"){
							    	$des="";
							    	$obj_bd2->bd_consultar("SELECT cod, des FROM m25t where cod='{$registro['tip_doc']}' order by cod");				
									if ($obj_bd2->numregistros > 0){		
										$registro2 = $obj_bd2->bd_extraer();		  
										$cod=$registro2["cod"];
										$des=$registro2["des"];
									}
							    	$texto.="<input type='text' name='txttip_doc' id='txttip_doc' value='$des' readonly>";
							    }else{
								    $texto.="
								    <select name='txttip_doc' id='txttip_doc' required>
										<option value=''>...</option>";
									$obj_bd2->bd_consultar("SELECT cod, des FROM m25t order by cod");				
									if ($obj_bd2->numregistros > 0){		
										$i=1;
										while ($i<=$obj_bd2->numregistros){
											$registro2 = $obj_bd2->bd_extraer();		  
											$cod=$registro2["cod"];
											$des=$registro2["des"];
											$texto.="<option value='$cod'";if($cod==$registro['tip_doc']){$texto.=" selected";}$texto.=">$des</option>";
											$i=$i+1;
										}
									}
									$texto.="</select>";
							}
							$texto.="
					        </li>
							<li>
						        <label for='txtnum_doc'>Número de Documento:</label>
						        <input type='text' id='txtnum_doc' name='txtnum_doc' onKeyDown='return solo_digitos(event)' value='{$registro['num_doc']}' required".$solo_lectura."/>
						       </li>
						    <li>
						    	<label for='txtcol_doc'>Expedida en:</label>";
						    	
						    	if($solo_lectura==" readonly"){
						    		switch ($registro['col_doc']) {
						    			case '-1':
						    				$texto.="<input type='hidden' name='txtcol_doc' id='txtcol_doc' value='-1'>";
						    				$texto.="<input type='text' name='txtcol_doc2' id='txtcol_doc2' value='(NO/APLICA)' readonly>";
						    				break;
						    			case '1':
						    				$texto.="<input type='hidden' name='txtcol_doc' id='txtcol_doc' value='1'>";
						    				$texto.="<input type='text' name='txtcol_doc2' id='txtcol_doc2' value='Colombia' readonly>";
						    				break;
						    			case '2':
						    				$texto.="<input type='hidden' name='txtcol_doc' id='txtcol_doc' value='2'>";
						    				$texto.="<input type='text' name='txtcol_doc2' id='txtcol_doc2' value='Otro' readonly>";
						    				break;
						    		}
						    	}else{
						    		$origen="txtcol_doc";
							    	$destino1='txtdep_doc';
							    	$destino2='txtciu_doc';
									$texto.="
									 		<select name='txtcol_doc' id='txtcol_doc' onChange='cargaDepartamentos(&quot;$origen&quot;,&quot;$destino1&quot;,&quot;$destino2&quot;,&quot;$requerido&quot;)' required>
											  <option value=''>...</option>
											  <option value='-1'";if($registro['col_doc']=='-1'){$texto.=" selected";}$texto.=">(NO/APLICA)</option>
											  <option value='1'";if($registro['col_doc']=='1'){$texto.=" selected";}$texto.=">Colombia</option>
											  <option value='2'";if($registro['col_doc']=='2'){$texto.=" selected";}$texto.=">Otro</option>
											</select>";
								}
							$texto.="
					        </li>
							<li>
						    	<label for='txtdep_doc'></label>";
					    		if($solo_lectura==" readonly"){
					    			if($registro['col_doc']=='-1'){
					    				$texto.="<input type='hidden' name='txtdep_doc' id='txtdep_doc' value='-1'>";
					    				$texto.="<input type='text' name='txtdep_doc2' id='txtdep_doc2' value='(NO/APLICA)' readonly>";
					    			}else{
					    				if($registro['col_doc']=='2'){
					    					$texto.="<input type='hidden' name='txtdep_doc' id='txtdep_doc' value='2'>";
						    				$texto.="<input type='text' name='txtdep_doc2' id='txtdep_doc2' value='{$registro['otr_doc']}' readonly>";
						    			}else{
						    				$obj_bd2->bd_consultar("SELECT cod, des FROM m23t where cod='{$registro['dep_doc']}' order by des");
											if ($obj_bd2->numregistros > 0){
												$registro2 = $obj_bd2->bd_extraer();
												$cod=$registro2["cod"];
												$des=$registro2["des"];
												$texto.="<input type='hidden' name='txtdep_doc' id='txtdep_doc' value='{$cod}'>";
												$texto.="<input type='text' name='txtdep_doc2' id='txtdep_doc2' value='{$des}' readonly>";
											}
						    			}
					    			}
					    		}else{
									$origen="txtdep_doc";
								    $destino='txtciu_doc';
								    $ref=1;
									$texto.="<select name='txtdep_doc' id='txtdep_doc' onChange='cargaCiudades(&quot;$origen&quot;,&quot;$destino&quot;,&quot;$ref&quot;)' required>";
									if($registro['col_doc']=='2'){
										$texto.="<option value='{$registro['otr_doc']}'>{$registro['otr_doc']}</option>";
									}else{
										if($registro['col_doc']=='-1'){
											$texto.="<option value='-1' selected>(NO/APLICA)$requerido</option>";
										}else{
											$texto.="<option value=''>...</option>";
											$obj_bd2->bd_consultar("SELECT cod, des FROM m23t order by des");
											if ($obj_bd2->numregistros > 0){
												$i=1;
												while ($i<=$obj_bd2->numregistros){
													$registro2 = $obj_bd2->bd_extraer();
													$cod=$registro2["cod"];
													$des=$registro2["des"];
													$texto.="<option value='$cod'";if($cod==$registro['dep_doc']){$texto.=" selected";}$texto.=">$des</option>";
													$i=$i+1;
												}
											}
										}
									}	
									$texto.="</select>";
								}
							
							$texto.="
					        </li>
					        <li>
						    	<label for='txtciu_doc'></label>";
						    	if($solo_lectura==" readonly"){
						    		if($registro['col_doc']=='-1'){
						    			$texto.="<input type='hidden' name='txtciu_doc' id='txtciu_doc' value='-1'>";
					    				$texto.="<input type='text' name='txtciu_doc2' id='txtciu_doc2' value='(NO/APLICA)' readonly>";
					    			}else{
					    				if($registro['col_doc']=='2'){
					    					$texto.="<input type='hidden' name='txtciu_doc' id='txtciu_doc' value='-1'>";
					    					$texto.="<input type='text' name='txtciu_doc2' id='txtciu_doc2' value='(NO/APLICA)' readonly>";
					    				}else{
					    					$obj_bd2->bd_consultar("SELECT cod, des FROM m24t where (cod='{$registro['ciu_doc']}') order by des");
											if ($obj_bd2->numregistros > 0){
												$registro2 = $obj_bd2->bd_extraer();
												$cod=$registro2["cod"];
												$des=$registro2["des"];
												$texto.="<input type='hidden' name='txtciu_doc' id='txtciu_doc' value='$cod'>";
					    						$texto.="<input type='text' name='txtciu_doc2' id='txtciu_doc2' value='$des' readonly>";
											}
					    				}
					    			}
						    	}else{
									$texto.="<select name='txtciu_doc' id='txtciu_doc' ";if($registro['col_doc']!='2'){$texto.="required";}$texto.=$solo_lectura.">";
									if($registro['col_doc']=='-1'){
										$texto.="<option value='-1' selected>(NO/APLICA)</option>";
									}else{
										$texto.="<option value=''>...</option>";
										$obj_bd2->bd_consultar("SELECT cod, des FROM m24t where (cod_dep='{$registro['dep_doc']}') order by des");
										if ($obj_bd2->numregistros > 0){
											$i=1;
											while ($i<=$obj_bd2->numregistros){
												$registro2 = $obj_bd2->bd_extraer();
												$cod=$registro2["cod"];
												$des=$registro2["des"];
												$texto.="<option value='$cod'";if($cod==$registro['ciu_doc']){$texto.=" selected";}$texto.=">$des</option>";
												$i=$i+1;
											}
										}
									}
									$texto.="</select>";
								}
							$texto.="
					       	</li>
							<li>
						        <label for='txtgen'>Sexo:</label>";
						        if($solo_lectura==" readonly"){
						        	switch ($registro['gen']) {
						        		case 'F':
											$texto.="<input type='hidden' name='txtgen' id='txtgen' value='F'>";
				    						$texto.="<input type='text' name='txtgen2' id='txtgen2' value='Femenino' readonly>";
						        			break;
						        		case 'M':
											$texto.="<input type='hidden' name='txtgen' id='txtgen' value='M'>";
				    						$texto.="<input type='text' name='txtgen2' id='txtgen2' value='Masculino' readonly>";
						        			break;
						        	}
						        }else{
						        	$texto.="
							        <select name='txtgen' id='txtgen' ".$requerido." ";if($_SESSION['act_dat']==''){$texto.=" readonly";}$texto.=">
										<option value='F'";if("F"==$registro['gen']){$texto.=" selected";}$texto.=">Femenino</option>
										<option value='M'";if("M"==$registro['gen']){$texto.=" selected";}$texto.=">Masculino</option>
									</select>";
								}
							$texto.="			        
						    </li>
							<li>
						        <label for='txtfec_nac'>Fecha de Nacimiento:</label>
						        <input type='date' id='txtfec_nac' name='txtfec_nac' value='{$registro['fec_nac']}' ".$requerido." ".$solo_lectura."/>
						       </li>
							<li>
						    	<label for='txtcol_nac'>Lugar de Nacimiento:</label>";
						    	
						    	if($solo_lectura==" readonly"){
						    		switch ($registro['col_nac']) {
						    			case '-1':
						    				$texto.="<input type='hidden' name='txtcol_nac' id='txtcol_nac' value='-1'>";
						    				$texto.="<input type='text' name='txtcol_nac2' id='txtcol_nac2' value='(NO/APLICA)' readonly>";
						    				break;
						    			case '1':
						    				$texto.="<input type='hidden' name='txtcol_nac' id='txtcol_nac' value='1'>";
						    				$texto.="<input type='text' name='txtcol_nac2' id='txtcol_nac2' value='Colombia' readonly>";
						    				break;
						    			case '2':
						    				$texto.="<input type='hidden' name='txtcol_nac' id='txtcol_nac' value='2'>";
						    				$texto.="<input type='text' name='txtcol_nac2' id='txtcol_nac2' value='Otro' readonly>";
						    				break;
						    		}
						    	}else{
						    		$origen="txtcol_nac";
							    	$destino1='txtdep_nac';
							    	$destino2='txtciu_nac';
									$texto.="
									 		<select name='txtcol_nac' id='txtcol_nac' onChange='cargaDepartamentos(&quot;$origen&quot;,&quot;$destino1&quot;,&quot;$destino2&quot;,&quot;$requerido&quot;)' required>
											  <option value=''>...</option>
											  <option value='-1'";if($registro['col_nac']=='-1'){$texto.=" selected";}$texto.=">(NO/APLICA)</option>
											  <option value='1'";if($registro['col_nac']=='1'){$texto.=" selected";}$texto.=">Colombia</option>
											  <option value='2'";if($registro['col_nac']=='2'){$texto.=" selected";}$texto.=">Otro</option>
											</select>";
								}
							$texto.="
					        </li>
							<li>
						    	<label for='txtdep_nac'></label>";
					    		if($solo_lectura==" readonly"){
					    			if($registro['col_nac']=='-1'){
					    				$texto.="<input type='hidden' name='txtdep_nac' id='txtdep_nac' value='-1'>";
					    				$texto.="<input type='text' name='txtdep_nac2' id='txtdep_nac2' value='(NO/APLICA)' readonly>";
					    			}else{
					    				if($registro['col_nac']=='2'){
					    					$texto.="<input type='hidden' name='txtdep_nac' id='txtdep_nac' value='{$registro['otr_nac']}'>";
						    				$texto.="<input type='text' name='txtdep_nac2' id='txtdep_nac2' value='{$registro['otr_nac']}' readonly>";
						    			}else{
						    				$obj_bd2->bd_consultar("SELECT cod, des FROM m23t where cod='{$registro['dep_nac']}' order by des");
											if ($obj_bd2->numregistros > 0){
												$registro2 = $obj_bd2->bd_extraer();
												$cod=$registro2["cod"];
												$des=$registro2["des"];
												$texto.="<input type='hidden' name='txtdep_nac' id='txtdep_nac' value='{$cod}'>";
												$texto.="<input type='text' name='txtdep_nac2' id='txtdep_nac2' value='{$des}' readonly>";
											}
						    			}
					    			}
					    		}else{
									$origen="txtdep_nac";
								    $destino='txtciu_nac';
									$texto.="<select name='txtdep_nac' id='txtdep_nac' onChange='cargaCiudades(&quot;$origen&quot;,&quot;$destino&quot;,&quot;$requerido&quot;)' required>";
									if($registro['col_nac']=='2'){
										$texto.="<option value='{$registro['otr_nac']}'>{$registro['otr_nac']}</option>";
									}else{
										if($registro['col_nac']=='-1'){
											$texto.="<option value='-1' selected>(NO/APLICA)</option>";
										}else{
											$texto.="<option value=''>...</option>";
											$obj_bd2->bd_consultar("SELECT cod, des FROM m23t order by des");
											if ($obj_bd2->numregistros > 0){
												$i=1;
												while ($i<=$obj_bd2->numregistros){
													$registro2 = $obj_bd2->bd_extraer();
													$cod=$registro2["cod"];
													$des=$registro2["des"];
													$texto.="<option value='$cod'";if($cod==$registro['dep_nac']){$texto.=" selected";}$texto.=">$des</option>";
													$i=$i+1;
												}
											}
										}
									}	
									$texto.="</select>";
								}
							
							$texto.="
					        </li>
					        <li>
						    	<label for='txtciu_nac'></label>";
						    	if($solo_lectura==" readonly"){
						    		if($registro['col_nac']=='-1'){
						    			$texto.="<input type='hidden' name='txtciu_nac' id='txtciu_nac' value='-1'>";
					    				$texto.="<input type='text' name='txtciu_nac2' id='txtciu_nac2' value='(NO/APLICA)' readonly>";
					    			}else{
					    				if($registro['col_nac']=='2'){
					    					$texto.="<input type='text' name='txtciu_nac' id='txtciu_nac' value='' readonly>";
					    					$texto.="<input type='text' name='txtciu_nac2' id='txtciu_nac2' value='(NO/APLICA)' readonly>";
					    				}else{
					    					$obj_bd2->bd_consultar("SELECT cod, des FROM m24t where (cod='{$registro['ciu_nac']}') order by des");
											if ($obj_bd2->numregistros > 0){
												$registro2 = $obj_bd2->bd_extraer();
												$cod=$registro2["cod"];
												$des=$registro2["des"];
												$texto.="<input type='hidden' name='txtciu_nac' id='txtciu_nac' value='$cod'>";
					    						$texto.="<input type='text' name='txtciu_nac2' id='txtciu_nac2' value='$des' readonly>";
											}
					    				}
					    			}
						    	}else{
									$texto.="<select name='txtciu_nac' id='txtciu_nac' ";if($registro['col_nac']!='2'){$texto.="required";}$texto.=$solo_lectura.">";
									if($registro['col_nac']=='-1'){
										$texto.="<option value='-1' selected>(NO/APLICA)</option>";
									}else{
										$texto.="<option value=''>...</option>";
										$obj_bd2 = new data ();
										$obj_bd2->bd_base_gen();
										$obj_bd2->bd_consultar("SELECT cod, des FROM m24t where (cod_dep='{$registro['dep_nac']}') order by des");
										if ($obj_bd2->numregistros > 0){
											$i=1;
											while ($i<=$obj_bd2->numregistros){
												$registro2 = $obj_bd2->bd_extraer();
												$cod=$registro2["cod"];
												$des=$registro2["des"];
												$texto.="<option value='$cod'";if($cod==$registro['ciu_nac']){$texto.=" selected";}$texto.=">$des</option>";
												$i=$i+1;
											}
										}
									}
									$texto.="</select>";
								}
							$texto.="
					    </li>
						<li>
						        <label for='txtedad'>Edad:</label>
						        <input type='text' id='txtedad' name='txtedad' value='{$obj_fun->tiempo_transcurrido($registro['fec_nac'],$fec)}' readonly/>
						       </li>
						<li>
						        <label for='txtest'>Estrato:</label>
						        <select name='txtest' id='txtest'".$requerido.">";
						        for($e=1;$e<=6;$e++){
									$texto.="<option value='$e'";if($e==$registro['est']){$texto.=" selected";}$texto.=">$e</option>";
								}
		$texto.="				</select>
						       </li>
						<li>
						        <label for='txtgru_etn'>Grupo Étnico:</label>
						        <select name='txtgru_etn' id='txtgru_etn'".$requerido.">
						        	<option value=''";if($registro['gru_etn']==''){$texto.=" selected";}$texto.=">Seleccione una opción ...</option>
						        	<option value='0'";if($registro['gru_etn']=='0'){$texto.=" selected";}$texto.=">Ninguno</option>
						        	<option value='1'";if($registro['gru_etn']=='1'){$texto.=" selected";}$texto.=">Indígenas</option>
						        	<option value='2'";if($registro['gru_etn']=='2'){$texto.=" selected";}$texto.=">Rom (gitano)</option>
						        	<option value='3'";if($registro['gru_etn']=='3'){$texto.=" selected";}$texto.=">Negro, mulato, afrocolombiano o afrodescendiente</option>
						        	<option value='4'";if($registro['gru_etn']=='4'){$texto.=" selected";}$texto.=">Raizal del Archipiélago de San Andrés, Providencia y Santa Catalina</option>
						        	<option value='5'";if($registro['gru_etn']=='5'){$texto.=" selected";}$texto.=">Palenquero de San Basilio</option>
						        </select>
						</li>       
						<li>
						        <label for='txtdir'>Dirección:</label>
						        <input type='text' id='txtdir' name='txtdir' value='{$registro['dir']}'".$requerido."/>
						       </li>
						<li>
						    	<label for='txtcol_dir'>Ubicaci&oacute;n</label>";
						    	$origen="txtcol_dir";
						    	$destino1='txtdep_dir';
						    	$destino2='txtciu_dir';

						 $texto.="
						 		<select name='txtcol_dir' id='txtcol_dir' onChange='cargaDepartamentos(&quot;$origen&quot;,&quot;$destino1&quot;,&quot;$destino2&quot;,&quot;$requerido&quot;)'".$requerido.">
								  <option value=''>...</option>
								  <option value='-1'";if($registro['col_dir']=='-1'){$texto.=" selected";}$texto.=">(NO/APLICA)</option>
								  <option value='1'";if($registro['col_dir']=='1'){$texto.=" selected";}$texto.=">Colombia</option>
								  <option value='2'";if($registro['col_dir']=='2'){$texto.=" selected";}$texto.=">Otro</option>
								</select>
					       </li>
							<li>
							    <label for='txtdep_dir'></label>";
				    	$origen="txtdep_dir";
				    	$destino='txtciu_dir';
						$texto.="<select name='txtdep_dir' id='txtdep_dir' onChange='cargaCiudades(&quot;$origen&quot;,&quot;$destino&quot;,&quot;$requerido&quot;)'".$requerido.">
									  ";
						if($registro['col_dir']=='2'){
							$texto.="<option value='{$registro['otr_dir']}'>{$registro['otr_dir']}</option>";
						}else{
							
							if($registro['col_dir']=='-1'){
								$texto.="<option value='-1' selected>(NO/APLICA)</option>";
							}else{
								$texto.="<option value=''>...</option>";
								$obj_bd2 = new data ();
								$obj_bd2->bd_base_gen();
								$obj_bd2->bd_consultar("SELECT cod, des FROM m23t order by des");
								if ($obj_bd2->numregistros > 0){
									$i=1;
									while ($i<=$obj_bd2->numregistros){
										$registro2 = $obj_bd2->bd_extraer();
										$cod=$registro2["cod"];
										$des=$registro2["des"];
										$texto.="<option value='$cod'";if($cod==$registro['dep_dir']){$texto.=" selected";}$texto.=">$des</option>";
										$i=$i+1;
									}
								}
							}
						}
						$texto.="</select>
					       </li>
					       <li>
						    	<label for='txtciu_dir'></label>
						    	<select name='txtciu_dir' id='txtciu_dir' ";if($registro['col_dir']!='2'){$texto.=$requerido;}$texto.=">
									  ";
						if($registro['col_dir']=='-1'){
							$texto.="<option value='-1' selected>(NO/APLICA)</option>";
						}else{
							$texto.="<option value=''>...</option>";
							$obj_bd2 = new data ();
							$obj_bd2->bd_base_gen();
							$obj_bd2->bd_consultar("SELECT cod, des FROM m24t where (cod_dep='{$registro['dep_dir']}') order by des");
							if ($obj_bd2->numregistros > 0){
								$i=1;
								while ($i<=$obj_bd2->numregistros){
									$registro2 = $obj_bd2->bd_extraer();
									$cod=$registro2["cod"];
									$des=$registro2["des"];
									$texto.="<option value='$cod'";if($cod==$registro['ciu_dir']){$texto.=" selected";}$texto.=">$des</option>";
									$i=$i+1;
								}
							}
						}
						$texto.="</select>
					        </li>
							<li>
						        <label for='txttel'>Teléfono Fijo:</label>
						        <input type='text' id='txttel' name='txttel' value='{$registro['tel']}'".$requerido."/>
						    </li>
							<li>
						        <label for='txtcel_est'>Celular Estudiante:</label>
						        <input type='text' id='txtcel_est' name='txtcel_est' title='Celular del estudiante' value='{$registro['cel_est']}'".$requerido."/>
						    </li>
							<li>
						        <label for='txtcor_est'>Email Estudiante:</label>
						        <input type='email' id='txtcor_est' name='txtcor_est' title='Correo Electrónico del estudiante' value='{$registro['cor_est']}'/>
						    </li>
						    <li>
						        <label for='txtcol_ant'>Colegio de Procedencia:</label>
						        <input type='text' id='txtcol_ant' name='txtcol_ant' value='{$registro['col_ant']}'".$requerido." ";if($solo_lectura!=""){if($_SESSION['act_dat']==''){$texto.=" readonly";}}$texto.="/>
						    </li>
							<li>
						        <label for='txtgra_ant'>Grado de Procedencia:</label>";
					if($solo_lectura==" readonly"){
						   			$texto.="<input type='text' name='txtgra_ant' id='txtgra_ant' value='{$registro['gra_ant']}' readonly>";
					}else{
						$texto.="
						        <select name='txtgra_ant' id='txtgra_ant' onChange='Agregar_opcion_select(this.id)'".$requerido." ";if($_SESSION['act_dat']==''){$texto.=" readonly";}$texto.=">
									  <option value=''>...</option>
									  <option value='Párvulos'";if('Párvulos'==$registro['gra_ant']){$texto.=" selected";}$texto.=">Párvulos</option>
									  <option value='Pre-Jardín'";if('Pre-Jardín'==$registro['gra_ant']){$texto.=" selected";}$texto.=">Pre-Jardín</option>
									  <option value='Jardín'";if('Jardín'==$registro['gra_ant']){$texto.=" selected";}$texto.=">Jardín</option>
									  <option value='Transición'";if('Transición'==$registro['gra_ant']){$texto.=" selected";}$texto.=">Transición</option>";
							for($i=1;$i<=10;$i++){
								$texto.="<option value='$i'";if($i==$registro['gra_ant']){$texto.=" selected";}$texto.=">$i °</option>";
							}
							$texto.="
								</select>";
					}
					$texto.="	    </li>
							
							<li>
						    	<label for='txtcol_col_ant'>Ciudad de Procedencia:</label>";
						    	$origen="txtcol_col_ant";
						    	$destino1='txtdep_col_ant';
						    	$destino2='txtciu_col_ant';

						 $texto.="
						 		<select name='txtcol_col_ant' id='txtcol_col_ant' onChange='cargaDepartamentos(&quot;$origen&quot;,&quot;$destino1&quot;,&quot;$destino2&quot;,&quot;$requerido&quot;)'".$requerido." ";if($_SESSION['act_dat']==''){$texto.=" readonly";}$texto.=">
								  <option value=''>...</option>
								  <option value='-1'";if($registro['col_col_ant']=='-1'){$texto.=" selected";}$texto.=">(NO/APLICA)</option>
								  <option value='1'";if($registro['col_col_ant']=='1'){$texto.=" selected";}$texto.=">Colombia</option>
								  <option value='2'";if($registro['col_col_ant']=='2'){$texto.=" selected";}$texto.=">Otro</option>
								</select>
					       	</li>
							<li>
						    	<label for='txtdep_col_ant'></label>";
				    	$origen="txtdep_col_ant";
				    	$destino='txtciu_col_ant';
						$texto.="<select name='txtdep_col_ant' id='txtdep_col_ant' onChange='cargaCiudades(&quot;$origen&quot;,&quot;$destino&quot;,&quot;$requerido&quot;)'".$requerido." ";if($_SESSION['act_dat']==''){$texto.=" readonly";}$texto.=">
									  ";
						if($registro['col_col_ant']=='2'){
							$texto.="<option value='{$registro['otr_col_ant']}'>{$registro['otr_col_ant']}</option>";
						}else{
							
							if($registro['col_col_ant']=='-1'){
								$texto.="<option value='-1' selected>(NO/APLICA)</option>";
							}else{
								$texto.="<option value=''>...</option>";
								$obj_bd2 = new data ();
								$obj_bd2->bd_base_gen();
								$obj_bd2->bd_consultar("SELECT cod, des FROM m23t order by des");
								if ($obj_bd2->numregistros > 0){
									$i=1;
									while ($i<=$obj_bd2->numregistros){
										$registro2 = $obj_bd2->bd_extraer();
										$cod=$registro2["cod"];
										$des=$registro2["des"];
										$texto.="<option value='$cod'";if($cod==$registro['dep_col_ant']){$texto.=" selected";}$texto.=">$des</option>";
										$i=$i+1;
									}
								}
							}
						}
						$texto.="</select>
					       </li>
					       <li>
						    	<label for='txtciu_col_ant'></label>
						    	<select name='txtciu_col_ant' id='txtciu_col_ant'  ";if($registro['col_col_ant']!='2'){$texto.=$requerido;}$texto.=" ";if($_SESSION['act_dat']==''){$texto.=" readonly";}$texto.=">
									  ";
						if($registro['col_col_ant']=='-1'){
							$texto.="<option value='-1' selected>(NO/APLICA)</option>";
						}else{
							$texto.="<option value=''>...</option>";
							$obj_bd2 = new data ();
							$obj_bd2->bd_base_gen();
							$obj_bd2->bd_consultar("SELECT cod, des FROM m24t where (cod_dep='{$registro['dep_col_ant']}') order by des");
							if ($obj_bd2->numregistros > 0){
								$i=1;
								while ($i<=$obj_bd2->numregistros){
									$registro2 = $obj_bd2->bd_extraer();
									$cod=$registro2["cod"];
									$des=$registro2["des"];
									$texto.="<option value='$cod'";if($cod==$registro['ciu_col_ant']){$texto.=" selected";}$texto.=">$des</option>";
									$i=$i+1;
								}
							}
						}
						$texto.="</select>
					       </li>
							";
						    
						     if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')){
						     	$texto.="
									<li>
								        <label for='txtobs'>Observación:</label>
								        <input type='text' id='txtobs' name='txtobs' value='{$registro['obs']}'".$solo_lectura."/>
								    </li>";
							    if ($registro['fec_ing'] != ""){
								    $texto.="
								    <li>
								        <label for='txtfec_ing'>Fecha de Ingreso:</label>
								        <input type='date' id='txtfec_ing' name='txtfec_ing' value='{$registro['fec_ing']}' readonly/>
								       </li>";
							   }
							   if ($registro['fec_mat'] != ""){
								   $texto.="
								    <li>
								        <label for='txtfec_mat'>Fecha de Matrícula:</label>
								        <input type='date' id='txtfec_mat' name='txtfec_mat' value='{$registro['fec_mat']}' readonly/>
								       </li>
								    <li>
								        <label for='txtfol_mat'>Folio de Matrícula:</label>
								        <input type='number' id='txtfol_mat' name='txtfol_mat' value='{$registro['fol_mat']}' readonly/>
								    </li>
								    <li>
								        <label for='txtobs_ret'>Observación de Retiro:</label>
								        <input type='text' id='txtobs_ret' name='txtobs_ret' value='{$registro['obs_ret']}'".$solo_lectura."/>
								    </li>";
							   }
							}
						   $texto.="
							<li><br></li>
							<li>
								<button type='submit' id='btnenviar' class='bot_for' title=''><< regresar </button>
							</li>
						</ul>
					</form>
				</div>";
		$texto.="<div id='foto_formulario'>
					<div id='foto' style='position:relative'>
						<img src='img/fotos_".$_SESSION['ie']."/".$codigo.".JPG' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
					";
		$texto.="	<div style='position:absolute; top:120; left:0;'>
							<img src='img/retirado.png' width='100%' />
					</div>
				</div>";
		$texto.="</div>";
		return $texto;		
	}
	function secretaria_estudiantes_papelera_restaurar($portal)
	{
		$obj_fun= new functions();
		$cod_est=$obj_fun->decrypt($_REQUEST["c"]);
		@session_start();
		$ano=$_SESSION['ano_lec'];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_bd = new data ();
		$obj_bd->bd_consultar("Select * from m10t_eli where (cod_est='".$cod_est."')");				
		if ($obj_bd->numregistros>0)
		{
			$registro=$obj_bd->bd_extraer();

			for($j=10;$j<=18;$j++){
				$obj_bd2 = new data();
				$obj_bd2->bd_campos("m".$j."t");
				$campos="";
				for($k=0;$k<(count($obj_bd2->campos)-1);$k++){
					$campos.=$obj_bd2->campos[$k].",";
				}
				$campos.=$obj_bd2->campos[$k];
				$obj_bd2->bd_consultar("insert into m".$j."t (".$campos.") select ".$campos." from m".$j."t_eli where (m".$j."t_eli.cod_est='$cod_est')");

				$obj_bd2 = new data();
				$condicion="(cod_est='".$cod_est."')";
				$obj_bd2->bd_eliminar('m'.$j.'t_eli',$condicion);
			}
			for($j=22;$j<=22;$j++){
				$obj_bd2 = new data();
				$obj_bd2->bd_campos("m".$j."t");
				$campos="";
				for($k=0;$k<(count($obj_bd2->campos)-1);$k++){
					$campos.=$obj_bd2->campos[$k].",";
				}
				$campos.=$obj_bd2->campos[$k];
				$obj_bd2->bd_consultar("insert into m".$j."t (".$campos.") select ".$campos." from m".$j."t_eli where (m".$j."t_eli.cod_est='$cod_est')");

				$obj_bd2 = new data();
				$condicion="(cod_est='".$cod_est."')";
				$obj_bd2->bd_eliminar('m'.$j.'t_eli',$condicion);
			}
		}

		$texto='RESTAURAR ESTUDIANTE. \\n \\n El estudiante se ha recuperado de forma satisfactoria';
		print "<script>alert('".$texto."')</script>";
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('secretaria_estudiantes_papelera');
		print "<script>window.location='page.php?p=".$pag."'</script>";	
	}
	
}
?>