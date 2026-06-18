<?php

class registro_administrador extends sources
{
	function administrador_colores()
	{

		$obj_fun= new functions();

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from c02t where (ins='{$_SESSION['ie']}')");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
		}
		$pag=$obj_fun->encrypt("administrador_colores_guardar");
		$texto="<form action='page.php?p=$pag' method='post' name='frm'>
					<div id='encabezado'><h2>Paleta de Colores</h2></div>
					<div id='formulario'>
						<ul>
							<li>
								<label for='cp0'>Fondo Principal:</label>
								<input type='color' id='cp0' name='cp0' value='".$obj_fun->decrypt($registro['cp0'])."' title='Color principal' required/>
							</li>
							<li>
								<label for='cp1'>Fondo Secundario:</label>
								<input type='color' id='cp1' name='cp1' value='".$obj_fun->decrypt($registro['cp1'])."' title='Color Secundario' required/>
							</li>
							<li>
								<label for='cp2'>Color Enlaces:</label>
								<input type='color' id='cp2' name='cp2' value='".$obj_fun->decrypt($registro['cp2'])."' title='Color Secundario' required/>
							</li>
							<li>
								<label for='cp3'>Color Sobre Enlaces:</label>
								<input type='color' id='cp3' name='cp3' value='".$obj_fun->decrypt($registro['cp3'])."' title='Color Secundario' required/>
							</li>
						</ul>
					</div>
					<div id='encabezado'><h2>Opciones Menú</h2></div>
					<div id='formulario'>
						<ul>
							<li>
								<label for='cp4'>Fondo Principal:</label>
								<input type='color' id='cp4' name='cp4' value='".$obj_fun->decrypt($registro['cp4'])."' title='Color principal' required/>
							</li>
							<li>
								<label for='cp5'>Fondo Secundario:</label>
								<input type='color' id='cp5' name='cp5' value='".$obj_fun->decrypt($registro['cp5'])."' title='Color Secundario' required/>
							</li>
							<li>
								<label for='cp6'>Color Texto:</label>
								<input type='color' id='cp6' name='cp6' value='".$obj_fun->decrypt($registro['cp6'])."' title='Color Texto' required/>
							</li>
							<li>
								<label for='cp7'>Sobre Texto:</label>
								<input type='color' id='cp7' name='cp7' value='".$obj_fun->decrypt($registro['cp7'])."' title='Color Texto' required/>
							</li>
						</ul>
					</div>
					<div id='encabezado'><h2>Botones</h2></div>
					<div id='formulario'>
						<ul>
							<li>
								<label for='cp8'>Fondo Principal:</label>
								<input type='color' id='cp8' name='cp8' value='".$obj_fun->decrypt($registro['cp8'])."' title='Color principal' required/>
							</li>
							<li>
								<label for='cp9'>Fondo Secundario:</label>
								<input type='color' id='cp9' name='cp9' value='".$obj_fun->decrypt($registro['cp9'])."' title='Color Secundario' required/>
							</li>
							<li>
								<label for='cp10'>Color Texto:</label>
								<input type='color' id='cp10' name='cp10' value='".$obj_fun->decrypt($registro['cp10'])."' title='Color Texto' required/>
							</li>
							<li>
								<label for='cp11'>Sobre Texto:</label>
								<input type='color' id='cp11' name='cp11' value='".$obj_fun->decrypt($registro['cp11'])."' title='Color Texto' required/>
							</li>
						</ul>
					</div>
					<div id='encabezado'><h2>Menú Secundario</h2></div>
					<div id='formulario'>
						<ul>
							<li>
								<label for='cp12'>Fondo Principal:</label>
								<input type='color' id='cp12' name='cp12' value='".$obj_fun->decrypt($registro['cp12'])."' title='Color principal' required/>
							</li>
							<li>
								<label for='cp13'>Fondo Secundario:</label>
								<input type='color' id='cp13' name='cp13' value='".$obj_fun->decrypt($registro['cp13'])."' title='Color Secundario' required/>
							</li>
							<li>
								<label for='cp14'>Color Texto:</label>
								<input type='color' id='cp14' name='cp14' value='".$obj_fun->decrypt($registro['cp14'])."' title='Color Texto' required/>
							</li>
							<li>
								<label for='cp15'>Sobre Texto:</label>
								<input type='color' id='cp15' name='cp15' value='".$obj_fun->decrypt($registro['cp15'])."' title='Color Texto' required/>
							</li>
						</ul>
					</div>
					<div id='encabezado'><h2>Encabezado Formularios</h2></div>
					<div id='formulario'>
						<ul>
							<li>
								<label for='cp16'>Fondo:</label>
								<input type='color' id='cp16' name='cp16' value='".$obj_fun->decrypt($registro['cp16'])."' title='Color principal' required/>
							</li>
							<li>
								<label for='cp17'>Color Texto:</label>
								<input type='color' id='cp17' name='cp17' value='".$obj_fun->decrypt($registro['cp17'])."' title='Color Texto' required/>
							</li>
						</ul>
					</div>
					<div id='encabezado'><h2>Consultas</h2></div>
					<div id='formulario'>
						<ul>
							<li>
								<label for='cp18'>Fondo Títulos Columnas:</label>
								<input type='color' id='cp18' name='cp18' value='".$obj_fun->decrypt($registro['cp18'])."' title='Color principal' required/>
							</li>
							<li>
								<label for='cp19'>Color Texto Títulos:</label>
								<input type='color' id='cp19' name='cp19' value='".$obj_fun->decrypt($registro['cp19'])."' title='Color Texto' required/>
							</li>
							<li>
								<label for='cp20'>Color Fila Resaltada:</label>
								<input type='color' id='cp20' name='cp20' value='".$obj_fun->decrypt($registro['cp20'])."' title='Color Texto' required/>
							</li>
							<li><br></li>
							<li>
								<input type='hidden' id='max' name='max' value='20'>
								<button type='Submit' id='btnenviar' class='bot_for'>Guardar</button>
							</li>
						</ul>
					</div>
				</form>";
		return $texto;				
	}

	function administrador_colores_guardar()
	{
		$obj_fun= new functions();

		$max= $_POST["max"];
		$valores="";
		for($i=0;$i<$max;$i++)
		{
			$valores.="cp".$i."='{$obj_fun->encrypt($_POST["cp".$i])}',";	
		}
		$valores.="cp".$i."='{$obj_fun->encrypt($_POST["cp".$i])}'";

		@session_start();
		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$condicion="ins='{$_SESSION['ie']}'";
		$obj_bd->bd_modificar_cond("c02t",$valores,$condicion);
		
		$texto='PALETA DE COLORES. \\n \\n Se ha guardado con éxito.';
		$pag='administrador_colores';
		print "<script>alert('".$texto."')</script>";
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
	}

	function menu_administrador_parametros(){
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('administrador_parametros');
		$pag1=$obj_fun->encrypt('administrador_parametros1');
		$pag2=$obj_fun->encrypt('administrador_parametros2');
		$pag3=$obj_fun->encrypt('administrador_parametros3');
		$pag4=$obj_fun->encrypt('administrador_parametros4');
		$pag5=$obj_fun->encrypt('administrador_parametros5');

		$texto="<div id='superior_lista'>";
		$texto.="	<div id='superior_lista_boton1'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag&quot;)'><i class='fa fa-home fa-fw'></i> Generales</button></div>";
		$texto.="	<div id='superior_lista_boton2'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag1&quot;)'><i class='fas fa-calendar-alt'></i> Académico</button></div>";
		$texto.="	<div id='superior_lista_boton3'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag2&quot;)'><i class='fa fa-chalkboard-teacher fa-fw'></i> Personal Pedagógico</button></div>";
		$texto.="	<div id='superior_lista_boton4'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag3&quot;)'><i class='fa fa-users fa-fw'></i> PPFF</button></div>";
		$texto.="	<div id='superior_lista_boton5'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag4&quot;)'><i class='fa fa-bullhorn fa-fw'></i> Matrículas</button></div>";
		if((isset($_SESSION['reg_adm']))&&($_SESSION['reg_adm']=='1')){
			$texto.="<div id='superior_lista_boton6'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag5&quot;)'><i class='fas fa-address-book'></i> Personal Administrativo</button></div>";
		}
		$texto.="</div>";

		return $texto;
	}

	function administrador_parametros()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("administrador_parametros_guardar");
		
		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
			
		$obj_bd = new data ();
		$obj_bd->bd_consultar("select * from m01t");
		if ($obj_bd->numregistros > 0)
		{	
			$registro = $obj_bd->bd_extraer();		  
		}
		$texto=$this->menu_administrador_parametros();
		$texto.="
		<form action='page.php?p=$pag' method='post' name='frmcierre'>
			<div id='encabezado'><h2>Par&aacute;metros Generales $ano</h2></div>
			<div id='formulario'>
				
				<ul>
					<li>
					  <label for='txtpro'>Representante Legal:</label>
					  <input type='text' id='txtpro' name='txtpro' value='{$obj_fun->decrypt($registro["pro"])}' title='Nombre del Provincial' required autocomplete='off'/>
					</li>
					<li>
					  <label for='txtdoc_pro'>Documento:</label>
					  <input type='text' id='txtdoc_pro' name='txtdoc_pro' value='{$obj_fun->decrypt($registro["doc_pro"])}' title='Documento de Indentidad del Provincial' required autocomplete='off'/>
					</li>
					<li>
					  <label for='txtnom_rec'>Rector(a):</label>
					  <input type='text' id='txtnom_rec' name='txtnom_rec' value='{$obj_fun->decrypt($registro["nom_rec"])}' title='Nombre del(a) Rector(a)' required autocomplete='off'/>
					</li>
					<li>
					  <label for='txtdoc_rec'>Documento Rector(a):</label>
					  <input type='text' id='txtdoc_rec' name='txtdoc_rec' value='{$obj_fun->decrypt($registro["doc_rec"])}' title='Documento de Indentidad del Provincial' required autocomplete='off'/>
					</li>
					<li>
					  <label for='txtnom_sec'>Secretario(a):</label>
					  <input type='text' id='txtnom_sec' name='txtnom_sec' value='{$obj_fun->decrypt($registro["nom_sec"])}' title='Secretario(a) Académico(a)' required autocomplete='off'/>
					</li>
					<li>
					  <label for='txtdoc_sec'>Documento Secretario(a):</label>
					  <input type='text' id='txtdoc_sec' name='txtdoc_sec' value='{$obj_fun->decrypt($registro["doc_sec"])}' title='Documento de Indentidad del Provincial' required autocomplete='off'/>
					</li>
				</ul>
			</div>
			<div id='encabezado'><h2>Envío de Correos</h2></div>
			<div id='formulario'>
				<ul>							
					<li>
					  <label for='txtcor_rec'>Email Institución:</label>
					  <input type='email' id='txtcor_rec' name='txtcor_rec' value='{$obj_fun->decrypt($registro["cor_rec"])}' title='Correo Institucional para la Plataforma' required autocomplete='off'/>
					</li>
					<li>
					  <label for='txtsmtp_host'>SMTP Host:</label>
					  <input type='text' id='txtsmtp_host' name='txtsmtp_host' value='{$obj_fun->decrypt($registro["smtp_host"])}' title='Recuerde que con Gmail debe activar los accesos desde aplicaciones poco seguras en https://myaccount.google.com/lesssecureapps' autocomplete='off'/>
					</li>
					<li>
					  <label for='txtsmtp_user'>SMTP User:</label>
					  <input type='text' id='txtsmtp_user' name='txtsmtp_user' value='{$obj_fun->decrypt($registro["smtp_user"])}' title='SMTP HOST' autocomplete='off'/>
					</li>
					<li>
					  <label for='txtsmtp_pue'>SMTP Puerto:</label>
					  <input type='text' id='txtsmtp_pue' name='txtsmtp_pue' value='{$obj_fun->decrypt($registro["smtp_pue"])}' title='SMTP PUERTO (587 - 465)' placeholder='587 o 465' autocomplete='off'/>
					</li>
					<li>
					  <label for='txtsmtp_seg'>SMTP Seguridad:</label>
					  <select id='txtsmtp_seg' name='txtsmtp_seg'>
					  	<option value='tls' ";if("tls"==$obj_fun->decrypt($registro["smtp_seg"])){$texto.="selected";}$texto.=">TLS - STARTTLS</option>
					  	<option value='ssl' ";if("ssl"==$obj_fun->decrypt($registro["smtp_seg"])){$texto.="selected";}$texto.=">SSL</option>
					  </select>
					</li>
					<li>
					  <label for='txtsmtp_pas'>SMTP Password:</label>
					  <input type='password' id='txtsmtp_pas' name='txtsmtp_pas' value='{$obj_fun->decrypt($registro["smtp_pas"])}' title='SMTP HOST' autocomplete='off'/>
					  <Button id='btnmospas' type='button' class='bot_for' onclick='mostrar_password(this.id,&quot;txtsmtp_pas&quot;)'><i class='fas fa-eye'></i></button>";
		if($registro["smtp_pas"]!=""){
			$texto.="<Button type='button' class='bot_for' onclick='probar_envio_correo()'>Test</button>";
		}
		$texto.="	</li>							
					<li><br></li>
					<li>
						<Button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
					</li>
				</ul>
			</div>
		</form>		
		";
		return $texto;
	}

	function administrador_parametros_guardar()
	{
		$obj_fun= new functions();
		$pro 		        = $obj_fun->encrypt($_POST["txtpro"]);
		$doc_pro 		    = $obj_fun->encrypt($_POST["txtdoc_pro"]);
		$nom_rec 		    = $obj_fun->encrypt($_POST["txtnom_rec"]);
		$nom_sec 		    = $obj_fun->encrypt($_POST["txtnom_sec"]);
		$doc_rec 		    = $obj_fun->encrypt($_POST["txtdoc_rec"]);
		$doc_sec 		    = $obj_fun->encrypt($_POST["txtdoc_sec"]);
		$cor_rec	        = $obj_fun->encrypt($_POST["txtcor_rec"]);
		$smtp_host	        = $obj_fun->encrypt($_POST["txtsmtp_host"]);
		$smtp_user	        = $obj_fun->encrypt($_POST["txtsmtp_user"]);
		$smtp_pas	        = $obj_fun->encrypt($_POST["txtsmtp_pas"]);
		$smtp_pue	        = $obj_fun->encrypt($_POST["txtsmtp_pue"]);
		$smtp_seg	        = $obj_fun->encrypt($_POST["txtsmtp_seg"]);

		$obj_bd 	= new data();
		$obj_bd->bd_consultar("Select * from m01t");
		if($obj_bd->numregistros>0){
			$obj_bd 	= new data();
			$condicion	= "";
			$valores="pro='$pro', doc_pro='$doc_pro', nom_rec='$nom_rec', nom_sec='$nom_sec', doc_rec='$doc_rec', doc_sec='$doc_sec', cor_rec='$cor_rec', smtp_host='$smtp_host', smtp_user='$smtp_user', smtp_pas='$smtp_pas', smtp_pue='$smtp_pue', smtp_seg='$smtp_seg'";
			$obj_bd->bd_modificar_cond("m01t",$valores,$condicion);
		}else{
			$obj_bd 	= new data();
			$campos="pro, doc_pro, nom_rec, nom_sec, doc_rec, doc_sec, cor_rec, smtp_host, smtp_user, smtp_pas, smtp_pue, smtp_seg";
			$valores="'$pro', '$doc_pro', '$nom_rec', '$nom_sec', '$doc_rec', '$doc_sec', '$cor_rec', '$smtp_host', '$smtp_user', '$smtp_pas', '$smtp_pue', '$smtp_seg'";
			$obj_bd->bd_insertar('m01t',$campos,$valores);
		}		
		$texto='PARÁMETROS. \\n \\n Se ha guardado con éxito \\n \\n Cierre sesión y vuelva a ingresar para aplicar los cambios.';
		$pag='administrador_parametros';
		print "<script>alert('".$texto."')</script>";
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
	}

	function administrador_parametros1()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("administrador_parametros_guardar1");
		
		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
			
		$obj_bd = new data ();
		$obj_bd1 = new data ();
		$obj_bd->bd_consultar("select * from m01t");
		if ($obj_bd->numregistros > 0)
		{	
			$registro = $obj_bd->bd_extraer();		  
		}
		$mat_dia=array('Lunes','Martes','Miércoles','Jueves','Viernes');
		$mat_dia2=array('lun','mar','mie','jue','vie');
		$mat_dia3=array(1,2,3,4,5);
		$texto=$this->menu_administrador_parametros();
		$texto.="<form action='page.php?p=$pag' method='post' name='frmcierre'>
					<div id='encabezado'><h2>Par&aacute;metros Acad&eacute;micos $ano</h2></div>
					<div id='formulario'>
						<ul>
							<li>
							  <label for='txtfec_ini_ano_lec'>Inicio de A&ntildeo Lectivo:</label>
							  <input type='date' id='txtfec_ini_ano_lec' name='txtfec_ini_ano_lec' value='{$obj_fun->decrypt($registro["fec_ini_ano_lec"])}' title='Fecha de inicio del año lectivo' required autocomplete='off'/>
							</li>
							<li>
							  <label for='txtfec_fin_ano_lec'>F&iacute;n de A&ntildeo Lectivo:</label>
							  <input type='date' id='txtfec_fin_ano_lec' name='txtfec_fin_ano_lec' value='{$obj_fun->decrypt($registro["fec_fin_ano_lec"])}' title='Fecha de finalización del año lectivo' required autocomplete='off'/>
							</li>
							<li>
							  <label for='txtnot_por'>Notas Sin Porcentaje:</label>
							  <input type='checkbox' id='txtnot_por' name='txtnot_por' value='1' ";if($obj_fun->decrypt($registro["not_por"])=="1"){$texto.="checked";}$texto.=" /><label for='txtnot_por' id='lbltxtnot_por' title='Al activar esta casilla todas las valoraciones tendrán el mismo porcentaje'><span></span></label>
							</li>
						</ul>
					</div>
					<div id='encabezado'><h2>Períodos</h2></div>
					<div id='formulario'>
						<ul>";
		for($i=1;$i<=4;$i++){
			$texto.="		<li>
							  <label for='txtinf_par_".$i."' style='width: 30%; display: inline-block; text-align: right;'>Informe Parcial ".$i."° Período:</label>
							  <input type='date'  style='width: 20%; display: inline-block;' id='txtinf_par_".$i."' name='txtinf_par_".$i."' value='{$obj_fun->decrypt($registro["inf_par_".$i])}' title='Informe parcial del ".$i."° Período' required autocomplete='off'/>
							  <label for='txtfin_".$i."' style='width: 25%; display: inline-block; text-align: right;'>Finaliza ".$i."° Período:</label>
							  <input type='date'  style='width: 20%; display: inline-block;' id='txtfin_".$i."' name='txtfin_".$i."' value='{$obj_fun->decrypt($registro["fin_".$i])}' title='Finaliza ".$i."° Período' required autocomplete='off'/>

							</li>
							";
		}
		$texto.="		<li>
							  <label for='txtenv_inf_par'>Enviar Informe Parcial a PPFF:</label>
							  <input type='checkbox' id='txtenv_inf_par' name='txtenv_inf_par' value='1' ";if($obj_fun->decrypt($registro["env_inf_par"])=="1"){$texto.="checked";}$texto.=" /><label for='txtenv_inf_par' id='lbltxtenv_inf_par' title='Al activar esta casilla se enviará el Informe Parcial por correo electrónico a los padres de familia de los estudiantes con Requerimiento Académico'><span></span></label>
							</li>	
						</ul>
					</div>
					<div id='encabezado'><h2>Horarios</h2></div>
					<div id='formulario'>
						<ul>
							<li>
								<ul>";
		for($j=0;$j<count($mat_dia);$j++){
			$link_dia=$mat_dia2[$j];
			$nom_dia=$mat_dia[$j];
			$texto.="				<li>
									  <label for='txtnum_hor_".$mat_dia2[$j]."'>Horas ".$mat_dia[$j].":</label>
									  <input type='number' id='txtnum_hor_".$mat_dia2[$j]."' name='txtnum_hor_".$mat_dia2[$j]."' value='".$obj_fun->decrypt($registro["num_hor_".$mat_dia2[$j]])."' title='Número de horas el ".$mat_dia[$j]."' required autocomplete='off'/>
									  <div style='width:5%; display:inline-block; text-align: center;'><a href='#' onclick='mostrar_horas_dia(&quot;$link_dia&quot;)'><img src='img/autoriza.png' width='20' height='20' title='Ver horas del día ".$mat_dia[$j]."'> </a></div>";
			if($j>0){
				$texto.="			  <div style='width:5%; display:inline-block; text-align: center;'><a href='#' onclick='copiar_horas_dia(&quot;$link_dia&quot;,&quot;$nom_dia&quot;)'><img src='img/copiar_reloj.png' width='20' height='20' title='Copiar horas del día lunes'> </a></div>";
			}			
			$texto.="				
									</li>
									<li style='display: none; border:0.1em solid #000000;' id='lihor_".$mat_dia2[$j]."'>
										<ul style='width: 65%;margin: auto;'>
											<li style='display: inline-block; background: #d5cec8; width: 5%;text-align: center; font-size:1.3em;'>
												N°
											</li>
											<li style='display: inline-block; background: #d5cec8; width: 46%;text-align: center; font-size:1.3em;'>
												Primaria
											</li>
											<li style='display: inline-block; background: #d5cec8; width: 46%;text-align: center; font-size:1.3em;'>
												Bachillerato
											</li>
										</ul>
										<ul style='width: 65%;margin: auto;'>
											<li style='display: inline-block; background: #d5cec8; width: 5%;text-align: center; font-size:1.3em;'>
												
											</li>
											<li style='display: inline-block; background: #d5cec8; width: 23%;text-align: center; font-size:1.3em;'>
												Inicia
											</li>
											<li style='display: inline-block; background: #d5cec8; width: 23%;text-align: center; font-size:1.3em;'>
												Finaliza
											</li>
											<li style='display: inline-block; background: #d5cec8; width: 23%;text-align: center; font-size:1.3em;'>
												Inicia
											</li>
											<li style='display: inline-block; background: #d5cec8; width: 23%;text-align: center; font-size:1.3em;'>
												Finaliza
											</li>
										</ul>";
			for($i=1;$i<=$obj_fun->decrypt($registro["num_hor_".$mat_dia2[$j]]);$i++){	
				$hor_ini_pri="00:00";	
				$hor_fin_pri="00:00";	
				$hor_ini_bac="00:00";	
				$hor_fin_bac="00:00";	
				$obj_bd1->bd_consultar("select * from m42t where (dia='".$mat_dia3[$j]."') and (hor='$i')");
				if ($obj_bd1->numregistros > 0)
				{	
					$registro1 = $obj_bd1->bd_extraer();
					$hor_ini_pri=$registro1['hor_ini_pri'];	
					$hor_fin_pri=$registro1['hor_fin_pri'];	
					$hor_ini_bac=$registro1['hor_ini_bac'];	
					$hor_fin_bac=$registro1['hor_fin_bac'];	
				}
				$texto.="				<ul style='width: 65%;margin: auto;'>
											<li style='display: inline-block; background: #d5cec8; width: 5%;text-align: center; font-size:1.3em;'>
												$i
											</li>
											<li style='display: inline-block; background: #d5cec8; width: 23%;text-align: center; font-size:1.3em;'>
												<input type='time' id='txthor_ini_pri_".$mat_dia2[$j].$i."' name='txthor_ini_pri_".$mat_dia2[$j].$i."' placeholder='00:00' value='$hor_ini_pri' style='width: 100%;text-align: center; '/>
											</li>
											<li style='display: inline-block; background: #d5cec8; width: 23%;text-align: center; font-size:1.3em;'>
												<input type='time' id='txthor_fin_pri_".$mat_dia2[$j].$i."' name='txthor_fin_pri_".$mat_dia2[$j].$i."' placeholder='00:00' value='$hor_fin_pri' style='width: 100%;text-align: center; '/>
											</li>
											<li style='display: inline-block; background: #d5cec8; width: 23%;text-align: center; font-size:1.3em;'>
												<input type='time' id='txthor_ini_bac_".$mat_dia2[$j].$i."' name='txthor_ini_bac_".$mat_dia2[$j].$i."' placeholder='00:00' value='$hor_ini_bac' style='width: 100%;text-align: center; '/>
											</li>
											<li style='display: inline-block; background: #d5cec8; width: 23%;text-align: center; font-size:1.3em;'>
												<input type='time' id='txthor_fin_bac_".$mat_dia2[$j].$i."' name='txthor_fin_bac_".$mat_dia2[$j].$i."' placeholder='00:00' value='$hor_fin_bac' style='width: 100%;text-align: center; '/>
											</li>
										</ul>";
			}								
			$texto.="				</li>";
		}
		$texto.="				</ul>
							</li>
						</ul>
					</div>
					<div id='encabezado'><h2>Límite Superior en Desempeños</h2></div>
					<div id='formulario'>
						<ul>
							<li>
							  <label for='txtdes_baj'>Bajo:</label>
							  <input type='number' id='txtdes_baj' name='txtdes_baj' value='{$obj_fun->decrypt($registro["des_baj"])}' title='Ej: 2.9' required autocomplete='off' step='any'/>
							</li>
							<li>
							  <label for='txtdes_bas'>B&aacute;sico:</label>
							  <input type='number' id='txtdes_bas' name='txtdes_bas' value='{$obj_fun->decrypt($registro["des_bas"])}' title='Ej: 3.9' required autocomplete='off' step='any'/>
							</li>
							<li>
							  <label for='txtdes_alt'>Alto:</label>
							  <input type='number' id='txtdes_alt' name='txtdes_alt' value='{$obj_fun->decrypt($registro["des_alt"])}' title='Ej: 4.5' required autocomplete='off' step='any'/>
							</li>
							<li>
							  <label for='txtdes_sup'>Superior:</label>
							  <input type='number' id='txtdes_sup' name='txtdes_sup' value='{$obj_fun->decrypt($registro["des_sup"])}' title='Ej: 5.0' required autocomplete='off' step='any'/>
							</li>
						</ul>
					</div>
					<div id='encabezado'><h2>Promoci&oacute;n</h2></div>
					<div id='formulario'>
						<ul>
							<li>
							  <label for='txtprom_are'>Tipo de aprobación:</label>
							  <select id='txtprom_are' name='txtprom_are' required>
							  		<option value='0' ";if($obj_fun->decrypt($registro["prom_are"])=="0"){$texto.="selected";}$texto.=">Por Áreas</option>
							  		<option value='1' ";if($obj_fun->decrypt($registro["prom_are"])=="1"){$texto.="selected";}$texto.=">Por Asignaturas</option>
							  </select>
							</li>
							<li>
							  <label for='txtrec_asi'>Tipo de recuperación:</label>
							  <select id='txtrec_asi' name='txtrec_asi' required>
							  		<option value='0' ";if($obj_fun->decrypt($registro["rec_asi"])=="0"){$texto.="selected";}$texto.=">Por Áreas</option>
							  		<option value='1' ";if($obj_fun->decrypt($registro["rec_asi"])=="1"){$texto.="selected";}$texto.=">Por Asignaturas</option>
							  </select>
							</li>
							<li>
							  <label for='txtnum_are'>Cantidad que puede recuperar:</label>
							  <input type='number' id='txtnum_are' name='txtnum_are' value='{$obj_fun->decrypt($registro["num_are"])}' title='Especifique la cantidad de áreas o de asignaturas que puede recuperar al finalizar el a&ntilde;o' required autocomplete='off'/>
							</li>
						</ul>
					</div>
					<div id='encabezado'><h2>Requerimiento Académico por Período</h2></div>
					<div id='formulario'>
						<ul>
							<li>
							  <label for='txtasi_req_aca'>Asignar Automáticamente:</label>
							  <input type='checkbox' id='txtasi_req_aca' name='txtasi_req_aca' value='1' ";if($obj_fun->decrypt($registro["asi_req_aca"])=="1"){$texto.="checked";}$texto.="/><label for='txtasi_req_aca'><span title='Al finalizar el período y generar los condensados de asignaturas o de áreas, se asignarán Automáticamente los requerimientos académicos'></span></label>
							</li>
							<li>
							  <label for='txtcan_rep_req_aca'>Cantidad de Reprobaciones:</label>
							  <input type='number' id='txtcan_rep_req_aca' name='txtcan_rep_req_aca' value='{$obj_fun->decrypt($registro["can_rep_req_aca"])}' title='Especifique la cantidad de áreas o de asignaturas que debe reprobar para asignar Requerimiento Académico' required autocomplete='off'/>
							</li>
						</ul>
					</div>
					<div id='encabezado'><h2>Números de Folio</h2></div>
					<div id='formulario'>
						<ul>
							<li>
							  <label for='txtsep_niv_fol'>Separar Primaria de Bachillerato:</label>
							  <input type='checkbox' id='txtsep_niv_fol' name='txtsep_niv_fol' value='1' ";if($obj_fun->decrypt($registro["sep_niv_fol"])=="1"){$texto.="checked";}$texto.="/><label for='txtsep_niv_fol'><span title='Separar la numeración de Primaria y de Bachillerato'></span></label>
							</li>
							<li>
								<Button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
							</li>
						</ul>
					</div>
					</form>
				</div>		
		";
		return $texto;
	}

	function administrador_parametros_guardar1()
	{
		$obj_fun= new functions();
		for($i=1;$i<=4;$i++){
			$fin[$i-1]= $obj_fun->encrypt($_POST["txtfin_".$i]);
			$inf_par[$i-1]= $obj_fun->encrypt($_POST["txtinf_par_".$i]);
		}
		$num_hor_lun	    = $obj_fun->encrypt($_POST["txtnum_hor_lun"]);
		$num_hor_mar	    = $obj_fun->encrypt($_POST["txtnum_hor_mar"]);
		$num_hor_mie	    = $obj_fun->encrypt($_POST["txtnum_hor_mie"]);
		$num_hor_jue	    = $obj_fun->encrypt($_POST["txtnum_hor_jue"]);
		$num_hor_vie	    = $obj_fun->encrypt($_POST["txtnum_hor_vie"]);
		$fec_ini_ano_lec	= $obj_fun->encrypt($_POST["txtfec_ini_ano_lec"]);
		$fec_fin_ano_lec	= $obj_fun->encrypt($_POST["txtfec_fin_ano_lec"]);

		$des_baj	    = $obj_fun->encrypt($_POST["txtdes_baj"]);
		$des_bas	    = $obj_fun->encrypt($_POST["txtdes_bas"]);
		$des_alt	    = $obj_fun->encrypt($_POST["txtdes_alt"]);
		$des_sup	    = $obj_fun->encrypt($_POST["txtdes_sup"]);

		$prom_are	    = $obj_fun->encrypt($_POST["txtprom_are"]);
		$rec_asi	    = $obj_fun->encrypt($_POST["txtrec_asi"]);
		$num_are	    = $obj_fun->encrypt($_POST["txtnum_are"]);
		$sep_niv_fol	= $obj_fun->encrypt($_POST["txtsep_niv_fol"]);
		$not_por	    = $obj_fun->encrypt($_POST["txtnot_por"]);
		$env_inf_par	= $obj_fun->encrypt($_POST["txtenv_inf_par"]);
		$asi_req_aca	= $obj_fun->encrypt($_POST["txtasi_req_aca"]);
		$can_rep_req_aca= $obj_fun->encrypt($_POST["txtcan_rep_req_aca"]);

		$obj_bd 	= new data();
		$condicion	= "";
		$valores	= "";
		for($i=1;$i<=4;$i++){
			$valores.="fin_".$i."='".$fin[$i-1]."', ";
			$valores.="inf_par_".$i."='".$inf_par[$i-1]."', ";
		}
		$valores.="num_hor_lun='$num_hor_lun', num_hor_mar='$num_hor_mar', num_hor_mie='$num_hor_mie', num_hor_jue='$num_hor_jue', num_hor_vie='$num_hor_vie',";
		$valores.="prom_are='$prom_are', num_are='$num_are', rec_asi='$rec_asi',";
		$valores.="des_baj='$des_baj', des_bas='$des_bas', des_alt='$des_alt', des_sup='$des_sup', fec_ini_ano_lec='$fec_ini_ano_lec', fec_fin_ano_lec='$fec_fin_ano_lec',";
		$valores.="sep_niv_fol='$sep_niv_fol', not_por='$not_por', env_inf_par='$env_inf_par', asi_req_aca='$asi_req_aca', can_rep_req_aca='$can_rep_req_aca'";

		$obj_bd->bd_modificar_cond("m01t",$valores,$condicion);

		$mat_dia=array('Lunes','Martes','Miércoles','Jueves','Viernes');
		$mat_dia2=array('lun','mar','mie','jue','vie');
		$mat_dia3=array(1,2,3,4,5);

		for($j=0;$j<count($mat_dia);$j++){
			for($i=1;$i<=$_POST["txtnum_hor_".$mat_dia2[$j]];$i++){	
				$hor_ini_pri=$_POST["txthor_ini_pri_".$mat_dia2[$j].$i];
				$hor_fin_pri=$_POST["txthor_fin_pri_".$mat_dia2[$j].$i];	
				$hor_ini_bac=$_POST["txthor_ini_bac_".$mat_dia2[$j].$i];	
				$hor_fin_bac=$_POST["txthor_fin_bac_".$mat_dia2[$j].$i];

				$obj_bd->bd_consultar("select * from m42t where (dia='".$mat_dia3[$j]."') and (hor='$i')");
				if ($obj_bd->numregistros > 0)
				{	
					$condicion	= "(dia='".$mat_dia3[$j]."') and (hor='$i')";
					$valores = "hor_ini_pri='$hor_ini_pri', hor_fin_pri='$hor_fin_pri', hor_ini_bac='$hor_ini_bac', hor_fin_bac='$hor_fin_bac'";
					$obj_bd->bd_modificar_cond("m42t",$valores,$condicion);
				}else{
					$campos="dia,hor,hor_ini_pri, hor_fin_pri, hor_ini_bac, hor_fin_bac";
					$valores="'".$mat_dia3[$j]."','$i','$hor_ini_pri', '$hor_fin_pri', '$hor_ini_bac', '$hor_fin_bac'";
					$obj_bd->bd_insertar("m42t",$campos,$valores);
				}
			}
		}

		
		$texto='PARÁMETROS. \\n \\n Se ha guardado con éxito \\n \\n Cierre sesión y vuelva a ingresar para aplicar los cambios.';
		$pag='administrador_parametros1';
		print "<script>alert('".$texto."')</script>";
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
	}

	function administrador_parametros2()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("administrador_parametros_guardar2");
		
		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
			
		$obj_bd = new data ();
		$obj_bd->bd_consultar("select * from m01t");
		if ($obj_bd->numregistros > 0)
		{	
			$registro = $obj_bd->bd_extraer();		  
		}
		$texto=$this->menu_administrador_parametros();
		$texto.="
		<form action='page.php?p=$pag' method='post' name='frmcierre'>
			<div id='encabezado'><h2>Par&aacute;metros para Personal Pedagógico $ano</h2></div>
			<div id='formulario'>
				<ul>
					<li>
					  <label for='txtfec_cie_pla'>Fecha de Cierre Planeadores:</label>
					  <input type='date' id='txtfec_cie_pla' name='txtfec_cie_pla' value='{$obj_fun->decrypt($registro["fec_cie_pla"])}' title='Fecha de Cierre' required autocomplete='off'/>
					</li>
					<li>
					  <label for='txtdia_ano'>Días para Cerrar Anotador:</label>
					  <input type='number' id='txtdia_ano' name='txtdia_ano' title='Días para cerrar anotador diario' value='{$obj_fun->decrypt($registro["dia_ano"])}' required/>
					</li>
					<li>
					  <label for='txtrep_dir_cur'>Repetir Director de Curso:</label>
					  <input type='checkbox' id='txtrep_dir_cur' name='txtrep_dir_cur' value='1' ";if($obj_fun->decrypt($registro["rep_dir_cur"])=="1"){$texto.="checked";}$texto.=" title='Permitir repetir Directores de Curso'/><label for='txtrep_dir_cur' id='lbltxtrep_dir_cur' title='Permitir repetir Directores de Curso'><span></span></label>
					</li>
					<li>
					  <label for='chknot_coo'>Notificaci&oacute;n Citas a Coordinadores:</label>
					  <input type='checkbox' id='chknot_coo' name='chknot_coo' title='Notificar al coordinador cuando un maestro envíe una citación' value='1'";if($obj_fun->decrypt($registro["not_coo"])=="1"){$texto.=" checked";}$texto.="/><label for='chknot_coo' id='lblchknot_coo' title='Notificar al coordinador cuando un maestro envíe una citación'><span></span></label>
					</li>
					<li>
					  <label for='chkobl_lug_cit'>Lugar de Citación Obligatorio:</label>
					  <input type='checkbox' id='chkobl_lug_cit' name='chkobl_lug_cit' title='Notificar al coordinador cuando un maestro envíe una citación' value='1'";if($obj_fun->decrypt($registro["obl_lug_cit"])=="1"){$texto.=" checked";}$texto.="/><label for='chkobl_lug_cit' id='lblchkobl_lug_cit' title='Obligar a seleccionar un lugar para atender las citaciones.'><span></span></label>
					</li>
					<li>
					  <label for='chkdig_jus'>Maestros Digitan Justificación de Ausencias:</label>
					  <input type='checkbox' id='chkdig_jus' name='chkdig_jus' title='Al desactivar esta casilla sólo el Director de Curso y el Coordinador(a) de sección pueden digitar justificación' value='1'";if($obj_fun->decrypt($registro["dig_jus"])=="1"){$texto.=" checked";}$texto.="/><label for='chkdig_jus' id='lblchkdig_jus' title='Al desactivar esta casilla sólo el Director de Curso y el Coordinador(a) de sección pueden digitar justificación'><span></span></label>
					</li>
					<li>
					  <label for='chkacc_dat_est'>Acceso a Datos de Estudiantes:</label>
					  <input type='checkbox' id='chkacc_dat_est' name='chkacc_dat_est' title='Al activar esta casilla los maestros podrán ver los datos de los estudiantes' value='1'";if($obj_fun->decrypt($registro["acc_dat_est"])=="1"){$texto.=" checked";}$texto.="/><label for='chkacc_dat_est' id='lblchkacc_dat_est'  title='Al activar esta casilla los maestros podrán ver los datos de los estudiantes'><span></span></label>
					</li>
					<li>
					  <label for='chkpla_fec'>Exigir Planeación por Fecha:</label>
					  <input type='checkbox' id='chkpla_fec' name='chkpla_fec' title='Al activar esta casilla los maestros deberán ingresar la planeación por fechas' value='1'";if($obj_fun->decrypt($registro["pla_fec"])=="1"){$texto.=" checked";}$texto.="/><label for='chkpla_fec' id='lblchkpla_fec' title='Al activar esta casilla los maestros deberán ingresar la planeación por fechas'><span></span></label>
					</li>
					<li><br></li>
				</ul>
			</div>	
			<div id='encabezado'><h2>Fechas límite</h2></div>
			<div id='formulario'>
				<ul>";
		for($i=1;$i<=4;$i++){
			$texto.=" 		
					<li>
					  <label for='txtfec_cie_obs_".$i."'>Digitar Observaciones ".$i."° Período:</label>
					  <input type='date' id='txtfec_cie_obs_".$i."' name='txtfec_cie_obs_".$i."' value='{$obj_fun->decrypt($registro["fec_cie_obs_".$i])}' title='Fecha Límite para Digitar Observaciones ".$i."° período' required autocomplete='off'/>
					</li>";
		}
		$texto.="	
					<li>
					  <label for='txtfec_cie_rec'>Fecha de Cierre Recuperaciones:</label>
					  <input type='date' id='txtfec_cie_rec' name='txtfec_cie_rec' value='{$obj_fun->decrypt($registro["fec_cie_rec"])}' title='Fecha de Cierre de Recuperaciones' required autocomplete='off'/>
					</li>
					<li><br></li>
				</ul>
			</div>
			<div id='encabezado'><h2>CALENDARIO DE ACTIVIDADES</h2></div>
			<div id='formulario'>
				<ul>
					<li>
					  <label for='txtmax_act_cal'>Máximo de Actividades por día:</label>
					  <input type='number' id='txtmax_act_cal' name='txtmax_act_cal' title='Número máximo de tareas o evaluaciones por día' value='{$obj_fun->decrypt($registro["max_act_cal"])}'/>
					</li>
					<li>
					  <label for='txtdia_ant_cal'>Plazo para Registrar:</label>
					  <input type='number' min='1' id='txtdia_ant_cal' name='txtdia_ant_cal' title='Plazo mínimo para que los maestros puedan registrar en el calendario' value='{$obj_fun->decrypt($registro["dia_ant_cal"])}'/>
					</li>
					<li><br></li>
					<li>
						<Button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
					</li>
				</ul>
			</div>		
		</form>";
		return $texto;
	}	

	function administrador_parametros_guardar2()
	{
		$obj_fun= new functions();
		for($i=1;$i<=4;$i++){
			$fec_cie_obs[$i-1]		= $obj_fun->encrypt($_POST["txtfec_cie_obs_".$i]);
		}
		$fec_cie_pla		= $obj_fun->encrypt($_POST["txtfec_cie_pla"]);
		$fec_cie_rec 		= $obj_fun->encrypt($_POST["txtfec_cie_rec"]);
		$dia_ano	        = $obj_fun->encrypt($_POST["txtdia_ano"]);
		$rep_dir_cur        = $obj_fun->encrypt($_POST["txtrep_dir_cur"]);
		$max_act_cal        = $obj_fun->encrypt($_POST["txtmax_act_cal"]);
		$dia_ant_cal        = $obj_fun->encrypt($_POST["txtdia_ant_cal"]);
		$not_coo	 		= $obj_fun->encrypt($_POST["chknot_coo"]);
		$obl_lug_cit	 	= $obj_fun->encrypt($_POST["chkobl_lug_cit"]);
		$dig_jus	 		= $obj_fun->encrypt($_POST["chkdig_jus"]);
		$acc_dat_est	 	= $obj_fun->encrypt($_POST["chkacc_dat_est"]);
		$pla_fec	 		= $obj_fun->encrypt($_POST["chkpla_fec"]);
		
		$obj_bd 	= new data();
		$condicion	= "";
		$valores ="fec_cie_pla='$fec_cie_pla', ";
		$valores.="fec_cie_rec='$fec_cie_rec', ";
		$valores.="rep_dir_cur='$rep_dir_cur', ";
		$valores.="max_act_cal='$max_act_cal', ";
		$valores.="dia_ant_cal='$dia_ant_cal', ";
		$valores.="not_coo='$not_coo', ";
		$valores.="obl_lug_cit='$obl_lug_cit', ";
		$valores.="dig_jus='$dig_jus', ";
		$valores.="acc_dat_est='$acc_dat_est', ";
		$valores.="pla_fec='$pla_fec', ";

		for($i=1;$i<=4;$i++){
			$valores.=" fec_cie_obs_".$i."='".$fec_cie_obs[$i-1]."', ";
		}
		$valores.="dia_ano='$dia_ano'";
		$res=$obj_bd->bd_modificar_cond("m01t",$valores,$condicion);
		
		$texto='PARÁMETROS. \\n \\n Se ha guardado con éxito \\n \\n Cierre sesión y vuelva a ingresar para aplicar los cambios.';
		$pag='administrador_parametros2';
		print "<script>alert('".$texto."')</script>";
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
	}

	function administrador_parametros3()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("administrador_parametros_guardar3");
		
		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
			
		$obj_bd = new data ();
		$obj_bd->bd_consultar("select * from m01t");
		if ($obj_bd->numregistros > 0)
		{	
			$registro = $obj_bd->bd_extraer();		  
		}
		$texto=$this->menu_administrador_parametros();
		$texto.="
		<form action='page.php?p=$pag' method='post' name='frmcierre'>
			<div id='encabezado'><h2>Par&aacute;metros de Padres de Familia $ano</h2></div>
			<div id='formulario'>
				<ul>";
		$texto.="	<li>
						<label for='chkdes_bol'>Descargar Boletines:</label>
					  	<input type='checkbox' id='chkdes_bol' name='chkdes_bol' title='Permitir a Padres de Familia Consultar/Descargar el boletín de calificaciones' value='1'";if($obj_fun->decrypt($registro["des_bol"])=="1"){$texto.=" checked";}$texto.="/><label for='chkdes_bol' id='lblchkdes_bol' title='Permitir a Padres de Familia Consultar/Descargar el boletín de calificaciones'><span></span></label>
					</li>";
		for($i=1;$i<=4;$i++){
			$texto.="<li>
						<label for='txtfec_cie_dig_".$i."'>Apertura Boletines ".$i."° Período:</label>
						<input type='date' id='txtfec_cie_dig_".$i."' name='txtfec_cie_dig_".$i."' value='{$obj_fun->decrypt($registro["fec_cie_dig_".$i])}' title='Fecha de Liberación del Boletín ".$i."° período' required autocomplete='off'/>
					</li>";
		}
		$texto.="</ul>
			</div>
			<div id='encabezado'><h2>Cierre Académico por finalización de período</h2></div>
			<div id='formulario'>
				<ul>";
		$texto.="	<li>
						<label for='chkcie_aca_sol_mor'>Cerrar solo para deudores:</label>
					  	<input type='checkbox' id='chkcie_aca_sol_mor' name='chkcie_aca_sol_mor' value='1'";if($obj_fun->decrypt($registro["cie_aca_sol_mor"])=="1"){$texto.=" checked";}$texto.="/><label for='chkcie_aca_sol_mor' id='lblchkcie_aca_sol_mor' title='Hacer cierre académico sólo para padres de familia deudores.'><span></span></label>
					</li>";
		for($i=1;$i<=4;$i++){
			$texto.="<li>
						<label for='txtfcnpf_".$i."'>Cierre a PPFF ".$i."° Período:</label>
						<input type='date' id='txtfcnpf_".$i."' name='txtfcnpf_".$i."' value='{$obj_fun->decrypt($registro["fcnpf_".$i])}' title='Cierre a Padres de Familia' required autocomplete='off'/>
					</li>";
		}
		$texto.="</ul>
			</div>
			<div id='encabezado'><h2>Notificaciones</h2></div>
			<div id='formulario'>
				<ul>";
		$texto.="	<li>
						<label for='chknot_pad'>Notificaciones Acad&eacute;micas:</label>
						<input type='checkbox' id='chknot_pad' name='chknot_pad' title='Notificar a Padres de Familia dos notas en desempeño Bajo' value='1'";if($obj_fun->decrypt($registro["not_pad"])=="1"){$texto.=" checked";}$texto.="/><label for='chknot_pad' id='lblchknot_pad' title='Notificar a Padres de Familia dos notas en desempeño Bajo'><span></span></label>
					</li>";
		if($obj_fun->decrypt($this->ssq)=="1"){
			$texto.="<li>
						  <label for='chknot_con'>Notificaciones de Convivencia:</label>
						  <input type='checkbox' id='chknot_con' name='chknot_con' title='Notificar a Padres de Familia cuando se realiza una anotación de convivencia' value='1'";if($obj_fun->decrypt($registro["not_con"])=="1"){$texto.=" checked";}$texto.="/><label for='chknot_con' id='lblchknot_con' title='Notificar a Padres de Familia cuando se realiza una anotación de convivencia'><span></span></label>
					</li>";
		}else{
			$texto.="<input type='hidden' id='chknot_con' name='chknot_con' value=''>";
		}
		$texto.="	<li>
						<label for='chkmos_hor'>Mostrar Horario:</label>
						<input type='checkbox' id='chkmos_hor' name='chkmos_hor' title='Mostrar el horario del grupo a Padres de Familia' value='1'";if($obj_fun->decrypt($registro["mos_hor"])=="1"){$texto.=" checked";}$texto.="/><label for='chkmos_hor' id='lblchkmos_hor' title='Mostrar el horario del grupo a Padres de Familia'><span></span></label>
					</li>
					<li>
					  <label for='chknot_tar_ide'>Notificaciones por Tarjeta de Identidad:</label>
					  <input type='checkbox' id='chknot_tar_ide' name='chknot_tar_ide' title='Notificar a Padres de Familia cuando se debe traer la tarjeta de identidad' value='1'";if($obj_fun->decrypt($registro["not_tar_ide"])=="1"){$texto.=" checked";}$texto.="/><label for='chknot_tar_ide' id='lblchknot_tar_ide' title='Notificar a Padres de Familia cuando se debe traer la tarjeta de identidad'><span></span></label>
					</li>
					<li>
					  <label for='chkavi_eps_mat'>Aviso EPS en Matrículas:</label>
					  <input type='checkbox' id='chkavi_eps_mat' name='chkavi_eps_mat' value='1'";if($obj_fun->decrypt($registro["avi_eps_mat"])=="1"){$texto.=" checked";}$texto.="/><label for='chkavi_eps_mat' id='lblchkavi_eps_mat' title='Mostrar aviso de Entrega de EPS en la Matrícula'><span></span></label>
					</li>
					<li>
					  <label for='chkver_con_per'>Mostrar Acumulados en Valoraciones:</label>
					  <input type='checkbox' id='chkver_con_per' name='chkver_con_per' value='1'";if($obj_fun->decrypt($registro["ver_con_per"])=="1"){$texto.=" checked";}$texto.="/><label for='chkver_con_per' id='lblchkver_con_per' title='Mostrar Acumulados por período en Valoraciones'><span></span></label>
					</li>
					<li>
					  <label for='chkver_con_deu'>Mostrar Acumulados a deudores:</label>
					  <input type='checkbox' id='chkver_con_deu' name='chkver_con_deu' value='1'";if($obj_fun->decrypt($registro["ver_con_deu"])=="1"){$texto.=" checked";}$texto.="/><label for='chkver_con_deu' id='lblchkver_con_deu' title='Mostrar Acumulados académicos aunque los padres de familia posean deuda'><span></span></label>
					</li>
					<li>
					  <label for='chkver_tod_not'>Mostrar notas sin evaluar:</label>
					  <input type='checkbox' id='chkver_tod_not' name='chkver_tod_not' value='1'";if($obj_fun->decrypt($registro["ver_tod_not"])=="1"){$texto.=" checked";}$texto.="/><label for='chkver_tod_not' id='lblchkver_tod_not' title='Mostrar Acumulados por período en Valoraciones'><span></span></label>
					</li>";
		$texto.="</ul>
			</div>
			<div id='encabezado'><h2>Ingreso de Datos</h2></div>
			<div id='formulario'>
				<ul>";
		$texto.="	<li>
					  <label for='chkact_dat'>Actualizar Todos los campos:</label>
					  <input type='checkbox' id='chkact_dat' name='chkact_dat' title='Permitir a Padres de Familia actualizar todos los campos de datos' value='1'";if($obj_fun->decrypt($registro["act_dat"])=="1"){$texto.=" checked";}$texto.="/><label for='chkact_dat' id='lblchkact_dat' title='Permitir a Padres de Familia actualizar todos los campos de datos'><span></span></label>
					</li>
					<li>
					  <input type='hidden' id='txtdat_est_may_ant' name='txtdat_est_may_ant' value='{$obj_fun->decrypt($registro["dat_est_may"])}'>
					  <label for='txtdat_est_may'>Almacenar Nombres:</label>
					  <select id='txtdat_est_may' name='txtdat_est_may'>
					  		<option value='0' ";if($obj_fun->decrypt($registro["dat_est_may"])=="0"){$texto.="selected";}$texto.=">Sin modificar</option>
					  		<option value='1' ";if($obj_fun->decrypt($registro["dat_est_may"])=="1"){$texto.="selected";}$texto.=">Primera Mayúscula</option>
					  		<option value='2' ";if($obj_fun->decrypt($registro["dat_est_may"])=="2"){$texto.="selected";}$texto.=">TODO EN MAYÚSCULAS</option>
					  </select>
					</li>
					<li>
					  <label for='chkdat_acu'>Separar Nombre del Acudiente:</label>
					  <input type='checkbox' id='chkdat_acu' name='chkdat_acu' title='Separar el nombre del acudiente en cuatro campos' value='1'";if($obj_fun->decrypt($registro["dat_acu"])=="1"){$texto.=" checked";}$texto.="/><label for='chkdat_acu' id='lblchkdat_acu' title='Separar el nombre del acudiente en cuatro campos'><span></span></label>
					</li>
					<li>
					  <label for='chkdir_dian'>Dirección Tipo DIAN:</label>
					  <input type='checkbox' id='chkdir_dian' name='chkdir_dian' title='Llenar la dirección del responsable de pagos en formato DIAN' value='1'";if($obj_fun->decrypt($registro["dir_dian"])=="1"){$texto.=" checked";}$texto.="/><label for='chkdir_dian' id='lblchkdir_dian' title='Llenar la dirección del responsable de pagos en formato DIAN'><span></span></label>
					</li>
					<li>
					  <label for='chkact_dat_fir'>Actualizar Firmas de Contratos:</label>
					  <input type='checkbox' id='chkact_dat_fir' name='chkact_dat_fir' title='Permitir a Padres de Familia actualizar los nombres en las firmas del paquete de matrícula' value='1'";if($obj_fun->decrypt($registro["act_dat_fir"])=="1"){$texto.=" checked";}$texto.="/><label for='chkact_dat_fir' id='lblchkact_dat_fir' title='Permitir a Padres de Familia actualizar los nombres en las firmas del paquete de matrícula'><span></span></label>
					</li>
					<li>
					  <label for='chkact_dat_res'>Actualizar/Cambiar Responsable de Pagos:</label>
					  <input type='checkbox' id='chkact_dat_res' name='chkact_dat_res' title='Permitir a Padres de Familia actualizar o cambiar al responsable de pagos' value='1'";if($obj_fun->decrypt($registro["act_dat_res"])=="1"){$texto.=" checked";}$texto.="/><label for='chkact_dat_res' id='lblchkact_dat_res' title='Permitir a Padres de Familia actualizar o cambiar al responsable de pagos'><span></span></label>
					</li>
					<li><br></li>
				</ul>
			</div>
			<div id='encabezado'><h2>Gestión Financiera</h2></div>
			<div id='formulario'>
				<ul>
					
					<li>
					  <label for='chkmen_car'>Notificaciones de Cartera Vencida:</label>
					  <input type='checkbox' id='chkmen_car' name='chkmen_car' title='Notificar a Padres de Familia Sobre Cartera Vencida' value='1'";if($obj_fun->decrypt($registro["men_car"])=="1"){$texto.=" checked";}$texto.="/><label for='chkmen_car' id='lblchkmen_car' title='Notificar a Padres de Familia Sobre Cartera Vencida'><span></span></label>
					</li>
					<li>
					  <label for='chkavi_ven'>Aviso de Vencimiento:</label>
					  <input type='checkbox' id='chkavi_ven' name='chkavi_ven' title='Aviso para advertir el vencimiento de la factura actual' value='1'";if($obj_fun->decrypt($registro["avi_ven"])=="1"){$texto.=" checked";}$texto.="/><label for='chkavi_ven' id='lblchkavi_ven' title='Aviso para advertir el vencimiento de la factura actual'><span></span></label>
					</li>
					<li>
					  <label for='txtdias_avi_ven'>Días de Aviso de Vencimiento:</label>
					  <input type='number' id='txtdias_avi_ven' name='txtdias_avi_ven' title='Días antes del vencimiento de la factura para dar aviso' value='".$obj_fun->decrypt($registro["dias_avi_ven"])."'/>
					</li>
					<li>
					  <label for='chkper_fac_ven'>Permitir Descargar Facturas Vencidas:</label>
					  <input type='checkbox' id='chkper_fac_ven' name='chkper_fac_ven' title='Permitir Descargar Facturas Vencidas' value='1'";if($obj_fun->decrypt($registro["per_fac_ven"])=="1"){$texto.=" checked";}$texto.="/><label for='chkper_fac_ven' id='lblchkper_fac_ven' title='Permitir Descargar Facturas Vencidas'><span></span></label>
					</li>
					<li>
					  <label for='chkper_una_fac'>Permitir Descargar Varias Facturas:</label>
					  <input type='checkbox' id='chkper_una_fac' name='chkper_una_fac' title='Permitir Descargar Varias Facturas Vencidas' value='1'";if($obj_fun->decrypt($registro["per_una_fac"])=="1"){$texto.=" checked";}$texto.="/><label for='chkper_una_fac' id='lblchkper_una_fac' title='Permitir Descargar Varias Facturas Vencidas'><span></span></label>
					</li>
					<li>
					  <label for='txtlink_pse'>Link PSE:</label>
					  <input type='text' id='txtlink_pse' name='txtlink_pse' value='{$obj_fun->decrypt($registro["link_pse"])}' title='Enlace para pagos PSE' placeholder='https://www'/>
					</li>
					<li>
					  <label for='txtlink_ban'>Link Pagos Interbancarios:</label>
					  <input type='text' id='txtlink_ban' name='txtlink_ban' value='{$obj_fun->decrypt($registro["link_ban"])}' title='Enlace para pagos Interbancarios' placeholder='https://www'/>
					</li>
					<li>
					  <label for='chkws_pay'>WebService PSE:</label>
					  <input type='checkbox' id='chkws_pay' name='chkws_pay' title='Active esta casilla si cuenta con el servicio de WebService' value='1'";if($obj_fun->decrypt($registro["ws_pay"])=="1"){$texto.=" checked";}$texto.="/><label for='chkws_pay' id='lblchkws_pay' title='Active esta casilla si cuenta con el servicio de WebService'><span></span></label>
					</li>
					<li>				
						<label for='cbonom_pas_pag'>Nombre Pasarela:</label>
						<select name='cbonom_pas_pag' id='cbonom_pas_pag' title='Nombre de la pasarela de pagos' required>
							<option value='0'";if($obj_fun->decrypt($registro["nom_pas_pag"])=='0'){$texto.=" selected";}$texto.=">Ninguna</option>
							<option value='1'";if($obj_fun->decrypt($registro["nom_pas_pag"])=='1'){$texto.=" selected";}$texto.=">Paymentez</option>
							<option value='2'";if($obj_fun->decrypt($registro["nom_pas_pag"])=='2'){$texto.=" selected";}$texto.=">Wompi</option>
							<option value='3'";if($obj_fun->decrypt($registro["nom_pas_pag"])=='3'){$texto.=" selected";}$texto.=">ZonadePagos</option>
						</select>
					</li>
					<li><br></li>
				</ul>
			</div>
			<div id='encabezado'><h2>Meses de Paz y Salvo para Boletines</h2></div>
			<div id='formulario'>
				<ul>";
			for($j=1;$j<=4;$j++){
				$texto.="
					<li>
						<label for='chkmes_pz".$j."'>".$j."° Per&iacute;odo:</label>
						<select name='chkmes_pz".$j."' id='chkmes_pz".$j."' title='Mes en el que debe estar a paz y salvo para ver el boletín' required>
						  	<option value='' selected></option>";
								$i=1;
								while ($i<=12){
									$texto.="<option value='$i'";if($obj_fun->decrypt($registro["mes_pz".$j])==$i){$texto.=" selected";}$texto.=">".$obj_fun->mes_texto($i)."</option>";
								    $i++;
								}
				$texto.="</select>
					</li>";
			}
			$texto.="<li><br></li>
				</ul>
			</div>
			<div id='encabezado'><h2>Actividades con Inscripci&oacute;n</h2></div>
			<div id='formulario'>
				<ul>
					<li>
					  <label for='txtnom_sem'>Nombre o Descripción:</label>
					  <input type='text' id='txtnom_sem' name='txtnom_sem' value='{$obj_fun->decrypt($registro["nom_sem"])}' title='Nombre para las actividades de Inscripción. Ej: Seminarios' required/>
					</li>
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
							
							    $texto.="<option value='$val'";if($obj_fun->decrypt($registro["gra_min_sem"])==$val){$texto.=" selected";}$texto.=">$nombre</option>";
								
							    $i++;
							}
						}
		$texto.="		</select>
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
							
							    $texto.="<option value='$val'";if($obj_fun->decrypt($registro["gra_max_sem"])==$val){$texto.=" selected";}$texto.=">$nombre</option>";
								
							    $i++;
							}
						}
		$texto.="		</select>
					</li>
					<li>
					  <label for='txtfec_ape_sem'>Fecha de Apertura de Actividades:</label>
					  <input type='date' id='txtfec_ape_sem' name='txtfec_ape_sem' value='{$obj_fun->decrypt($registro["fec_ape_sem"])}' title='Fecha de Apertura de Inscripci&oacute;n a Actividades' required autocomplete='off'/>
					</li>
					<li>
					  <label for='txtfec_cie_sem'>Fecha de Cierre Actividades:</label>
					  <input type='date' id='txtfec_cie_sem' name='txtfec_cie_sem' value='{$obj_fun->decrypt($registro["fec_cie_sem"])}' title='Fecha de Cierre de Inscripci&oacute;n a Actividades' required autocomplete='off'/>
					</li>							
				</ul>
			</div>
			<div id='encabezado'><h2>Comisiones de Evaluaci&oacute;n y Promoci&oacute;n</h2></div>
			<div id='formulario'>
				<ul>
					<li>
					  <label for='chkpub_res_com'>Mostrar Resultados de la Comisión:</label>
					  <input type='checkbox' id='chkpub_res_com' name='chkpub_res_com' title='Mostrar Resultados de la Comisión a los Padres de Familia' value='1'";if($obj_fun->decrypt($registro["pub_res_com"])=="1"){$texto.=" checked";}$texto.="/><label for='chkpub_res_com' id='lblchkpub_res_com' title='Mostrar Resultados de la Comisión a los Padres de Familia'><span></span></label>
					</li>
					<li>
						<Button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
					</li>
				</ul>
				
			</div>
		</form>";
		return $texto;
	}	

	function administrador_parametros_guardar3()
	{
		define("LATIN1_UC_CHARS", "ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝ");
		define("LATIN1_LC_CHARS", "àáâãäåæçèéêëìíîïðñòóôõöøùúûüý");
		$obj_fun= new functions();
		for($i=1;$i<=4;$i++){
			$fec_cie_dig[$i-1]	= $obj_fun->encrypt($_POST["txtfec_cie_dig_".$i]);
			$fcnpf[$i-1]	    = $obj_fun->encrypt($_POST["txtfcnpf_".$i]);
			$mes_pz[$i-1]	= $obj_fun->encrypt($_POST["chkmes_pz".$i]);
		}
		$fec_ape_sem = $obj_fun->encrypt($_POST["txtfec_ape_sem"]);
		$fec_cie_sem = $obj_fun->encrypt($_POST["txtfec_cie_sem"]);
		$des_bol	 = $obj_fun->encrypt($_POST["chkdes_bol"]);
		$not_pad	 = $obj_fun->encrypt($_POST["chknot_pad"]);
		$not_con	 = $obj_fun->encrypt($_POST["chknot_con"]);
		$mos_hor	 = $obj_fun->encrypt($_POST["chkmos_hor"]);
		$men_car	 = $obj_fun->encrypt($_POST["chkmen_car"]);
		$avi_ven	 = $obj_fun->encrypt($_POST["chkavi_ven"]);
		$dias_avi_ven= $obj_fun->encrypt($_POST["txtdias_avi_ven"]);
		$per_fac_ven = $obj_fun->encrypt($_POST["chkper_fac_ven"]);
		$per_una_fac = $obj_fun->encrypt($_POST["chkper_una_fac"]);
		$link_pse	 = $obj_fun->encrypt($_POST["txtlink_pse"]);
		$link_ban	 = $obj_fun->encrypt($_POST["txtlink_ban"]);
		$ws_pay	 	 = $obj_fun->encrypt($_POST["chkws_pay"]);
		$nom_pas_pag = $obj_fun->encrypt($_POST["cbonom_pas_pag"]);
		$pub_res_com = $obj_fun->encrypt($_POST["chkpub_res_com"]);
		$act_dat	 = $obj_fun->encrypt($_POST["chkact_dat"]);
		$dat_est_may = $obj_fun->encrypt($_POST["txtdat_est_may"]);
		$dat_est_may_ant = $_POST["txtdat_est_may_ant"];
		$dat_acu	 = $obj_fun->encrypt($_POST["chkdat_acu"]);
		$not_tar_ide = $obj_fun->encrypt($_POST["chknot_tar_ide"]);
		$avi_eps_mat = $obj_fun->encrypt($_POST["chkavi_eps_mat"]);
		$dir_dian 	 = $obj_fun->encrypt($_POST["chkdir_dian"]);
		$nom_sem	    = $obj_fun->encrypt($_POST["txtnom_sem"]);
		$gra_min	    = $obj_fun->encrypt($_POST["cbogra_min"]);
		$gra_max	    = $obj_fun->encrypt($_POST["cbogra_max"]);
		$ver_con_per 	 = $obj_fun->encrypt($_POST["chkver_con_per"]);
		$cie_aca_sol_mor 	 = $obj_fun->encrypt($_POST["chkcie_aca_sol_mor"]);
		$ver_tod_not 	 = $obj_fun->encrypt($_POST["chkver_tod_not"]);
		$ver_con_deu 	 = $obj_fun->encrypt($_POST["chkver_con_deu"]);
		$act_dat_fir 	 = $obj_fun->encrypt($_POST["chkact_dat_fir"]);
		$act_dat_res 	 = $obj_fun->encrypt($_POST["chkact_dat_res"]);

		$obj_bd 	= new data();
		$condicion	= "";
		$valores	="fec_ape_sem='$fec_ape_sem', fec_cie_sem='$fec_cie_sem', nom_sem='$nom_sem', gra_min_sem='$gra_min', gra_max_sem='$gra_max', ";
		for($i=1;$i<=4;$i++){
			$valores.="fec_cie_dig_".$i."='".$fec_cie_dig[$i-1]."', ";
			$valores.="fcnpf_".$i."='".$fcnpf[$i-1]."', ";
			$valores.="mes_pz".$i."='".$mes_pz[$i-1]."', ";
		}
		$valores.="des_bol='$des_bol', not_pad='$not_pad', not_con='$not_con', mos_hor='$mos_hor', men_car='$men_car', avi_ven='$avi_ven', dias_avi_ven='$dias_avi_ven', per_fac_ven='$per_fac_ven', per_una_fac='$per_una_fac', ";
		$valores.="link_pse='$link_pse', link_ban='$link_ban', ws_pay='$ws_pay', nom_pas_pag='$nom_pas_pag', pub_res_com='$pub_res_com', act_dat='$act_dat', dat_est_may='$dat_est_may', dat_acu='$dat_acu', not_tar_ide='$not_tar_ide', avi_eps_mat='$avi_eps_mat', dir_dian='$dir_dian', ";
		$valores.="ver_con_per='$ver_con_per', cie_aca_sol_mor='$cie_aca_sol_mor', ver_tod_not='$ver_tod_not', ver_con_deu='$ver_con_deu', act_dat_fir='$act_dat_fir', act_dat_res='$act_dat_res'";
		$res=$obj_bd->bd_modificar_cond("m01t",$valores,$condicion,"No");

		@session_start();
		if($_POST["txtdat_est_may"]!='0'){
			if($_POST["txtdat_est_may"]!=$dat_est_may_ant){
				$obj_bd1 	= new data();

				$obj_bd->bd_consultar ("Select * from m10t order by id","No");
				if ($obj_bd->numregistros > 0)
				{
					$i=1;
					while ($i<=$obj_bd->numregistros)
					{
						$registro = $obj_bd->bd_extraer();
						$cod_est = $registro['cod_est'];
						switch ($_POST["txtdat_est_may"]) {
							case '1':
								$ape_est = mb_convert_case($registro['ape_est'], MB_CASE_TITLE, "UTF-8");
								$nom_est = mb_convert_case($registro['nom_est'], MB_CASE_TITLE, "UTF-8");
								/*$ape_est = ucwords(strtolower(strtr($registro['ape_est'], LATIN1_UC_CHARS, LATIN1_LC_CHARS)));
								$nom_est = ucwords(strtolower(strtr($registro['nom_est'], LATIN1_UC_CHARS, LATIN1_LC_CHARS)));*/
								break;
							case '2':
								$ape_est = strtoupper(strtr($registro['ape_est'], LATIN1_LC_CHARS, LATIN1_UC_CHARS));
								$nom_est = strtoupper(strtr($registro['nom_est'], LATIN1_LC_CHARS, LATIN1_UC_CHARS));
								break;
							
						}

						$condicion="cod_est='$cod_est'";
						$valores="ape_est='".$ape_est."', nom_est='".$nom_est."'";
						$obj_bd1->bd_modificar_cond('m10t',$valores,$condicion,"No");

						$i+=1;
					}
				}
				$obj_bd->bd_consultar ("Select * from m11t order by id","No");
				if ($obj_bd->numregistros > 0)
				{

					$i=1;
					while ($i<=$obj_bd->numregistros)
					{
						$registro = $obj_bd->bd_extraer();
						$cod_est = $registro['cod_est'];
						switch ($_POST["txtdat_est_may"]) {
							case '1':
								$nom1 = mb_convert_case($registro['nom1'], MB_CASE_TITLE, "UTF-8");
								$nom2 = mb_convert_case($registro['nom2'], MB_CASE_TITLE, "UTF-8");
								$ape1 = mb_convert_case($registro['ape1'], MB_CASE_TITLE, "UTF-8");
								$ape2 = mb_convert_case($registro['ape2'], MB_CASE_TITLE, "UTF-8");
								$con_adi = mb_convert_case($registro['con_adi'], MB_CASE_TITLE, "UTF-8");
								/*$nom2 = ucwords(strtolower(strtr($registro['nom2'], LATIN1_UC_CHARS, LATIN1_LC_CHARS)));
								$ape1 = ucwords(strtolower(strtr($registro['ape1'], LATIN1_UC_CHARS, LATIN1_LC_CHARS)));
								$ape2 = ucwords(strtolower(strtr($registro['ape2'], LATIN1_UC_CHARS, LATIN1_LC_CHARS)));
								$con_adi = ucwords(strtolower(strtr($registro['con_adi'], LATIN1_UC_CHARS, LATIN1_LC_CHARS)));*/
								break;
							case '2':
								$nom1 = strtoupper(strtr($registro['nom1'], LATIN1_LC_CHARS, LATIN1_UC_CHARS));
								$nom2 = strtoupper(strtr($registro['nom2'], LATIN1_LC_CHARS, LATIN1_UC_CHARS));
								$ape1 = strtoupper(strtr($registro['ape1'], LATIN1_LC_CHARS, LATIN1_UC_CHARS));
								$ape2 = strtoupper(strtr($registro['ape2'], LATIN1_LC_CHARS, LATIN1_UC_CHARS));
								$con_adi = strtoupper(strtr($registro['con_adi'], LATIN1_LC_CHARS, LATIN1_UC_CHARS));
								break;
						}

						$condicion="cod_est='$cod_est'";
						$valores="nom1='".$nom1."', nom2='".$nom2."',ape1='".$ape1."', ape2='".$ape2."', con_adi='".$con_adi."'";
						$obj_bd1->bd_modificar_cond('m11t',$valores,$condicion,"No");

						$i+=1;
					}
				}
				$obj_bd->bd_consultar ("Select * from m12t order by id","No");
				if ($obj_bd->numregistros > 0)
				{

					$i=1;
					while ($i<=$obj_bd->numregistros)
					{
						$registro = $obj_bd->bd_extraer();
						$cod_est = $registro['cod_est'];
						switch ($_POST["txtdat_est_may"]) {
							case '1':
								$nom1 = mb_convert_case($registro['nom'], MB_CASE_TITLE, "UTF-8");
								$nom2 = mb_convert_case($registro['nom2'], MB_CASE_TITLE, "UTF-8");
								$ape1 = mb_convert_case($registro['ape1'], MB_CASE_TITLE, "UTF-8");
								$ape2 = mb_convert_case($registro['ape2'], MB_CASE_TITLE, "UTF-8");
								break;
							case '2':
								$nom1 = strtoupper(strtr($registro['nom'], LATIN1_LC_CHARS, LATIN1_UC_CHARS));
								$nom2 = strtoupper(strtr($registro['nom2'], LATIN1_LC_CHARS, LATIN1_UC_CHARS));
								$ape1 = strtoupper(strtr($registro['ape1'], LATIN1_LC_CHARS, LATIN1_UC_CHARS));
								$ape2 = strtoupper(strtr($registro['ape2'], LATIN1_LC_CHARS, LATIN1_UC_CHARS));
								break;
						}

						$condicion="cod_est='$cod_est'";
						$valores="nom='".$nom1."', nom2='".$nom2."',ape1='".$ape1."', ape2='".$ape2."'";
						$obj_bd1->bd_modificar_cond('m12t',$valores,$condicion,"No");

						$i+=1;
					}
				}
				$obj_bd->bd_consultar ("Select * from m13t order by id","No");
				if ($obj_bd->numregistros > 0)
				{

					$i=1;
					while ($i<=$obj_bd->numregistros)
					{
						$registro = $obj_bd->bd_extraer();
						$cod_est = $registro['cod_est'];
						switch ($_POST["txtdat_est_may"]) {
							case '1':
								$nom1 = mb_convert_case($registro['nom'], MB_CASE_TITLE, "UTF-8");
								$nom2 = mb_convert_case($registro['nom2'], MB_CASE_TITLE, "UTF-8");
								$ape1 = mb_convert_case($registro['ape1'], MB_CASE_TITLE, "UTF-8");
								$ape2 = mb_convert_case($registro['ape2'], MB_CASE_TITLE, "UTF-8");
								break;
							case '2':
								$nom1 = strtoupper(strtr($registro['nom'], LATIN1_LC_CHARS, LATIN1_UC_CHARS));
								$nom2 = strtoupper(strtr($registro['nom2'], LATIN1_LC_CHARS, LATIN1_UC_CHARS));
								$ape1 = strtoupper(strtr($registro['ape1'], LATIN1_LC_CHARS, LATIN1_UC_CHARS));
								$ape2 = strtoupper(strtr($registro['ape2'], LATIN1_LC_CHARS, LATIN1_UC_CHARS));
								break;
						}

						$condicion="cod_est='$cod_est'";
						$valores="nom='".$nom1."', nom2='".$nom2."',ape1='".$ape1."', ape2='".$ape2."'";
						$obj_bd1->bd_modificar_cond('m13t',$valores,$condicion,"No");

						$i+=1;
					}
				}
				$obj_bd1->bd_desconectar();
			}
		}
		$obj_bd->bd_desconectar();

		$texto='PARÁMETROS. \\n \\n Se ha guardado con éxito \\n \\n Cierre sesión y vuelva a ingresar para aplicar los cambios.';
		print "<script>alert('".$texto."')</script>";
		$pag='administrador_parametros3';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
	}

	function administrador_parametros4()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("administrador_parametros_guardar4");
		
		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
			
		$obj_bd = new data ();
		$obj_bd->bd_consultar("select * from m01t");
		if ($obj_bd->numregistros > 0)
		{	
			$registro = $obj_bd->bd_extraer();		  
		}
		$texto=$this->menu_administrador_parametros();
		$texto.="
		<form action='page.php?p=$pag' method='post' name='frmcierre'>
			<div id='encabezado'><h2>Par&aacute;metros de Matrículas</h2></div>
			<div id='formulario'>		
				<ul>
					<li>
					  <label for='txtano_mat'>Año en Matriculación:</label>
					  <input type='number' id='txtano_mat' name='txtano_mat' value='{$obj_fun->decrypt($registro["ano_mat"])}' title='Año en proceso de Matrícula' required autocomplete='off'/>
					</li>
					<li>
					  <label for='txtfec_ini_mat'>Inicio de Matrículas Nuevos:</label>
					  <input type='date' id='txtfec_ini_mat' name='txtfec_ini_mat' value='{$obj_fun->decrypt($registro["fec_ini_mat"])}' title='Fecha de inicio Matrículas de estudiantes nuevos' required autocomplete='off'/>
					</li>
					<li>
					  <label for='txtfec_ini_mat_ant'>Inicio de Matrículas Antíguos:</label>
					  <input type='date' id='txtfec_ini_mat_ant' name='txtfec_ini_mat_ant' value='{$obj_fun->decrypt($registro["fec_ini_mat_ant"])}' title='Fecha de inicio Matrículas de estudiantes Antíguos' required autocomplete='off'/>
					</li>
					<li>
					  <label for='chkcod_ano'>Código del Estudiante Basado en el Año:</label>
					  <input type='checkbox' id='chkcod_ano' name='chkcod_ano' value='1'";if($obj_fun->decrypt($registro["cod_ano"])=="1"){$texto.=" checked";}$texto.="/><label for='chkcod_ano' id='lblchkcod_ano' title='El código del estudiante empieza por el año de matrícula'><span></span></label>
					</li>
					<li>
					  <label for='txtnum_dig_ano_cod'>Dígitos para el año en el código:</label>
					  <input type='number' id='txtnum_dig_ano_cod' name='txtnum_dig_ano_cod' value='{$obj_fun->decrypt($registro["num_dig_ano_cod"])}' title='Número de dígitos para el año en el código' required autocomplete='off'/>
					</li>
					<li>
					  <label for='chknot_mat_nue'>Notificar Matrícula de Estudiantes Nuevos:</label>
					  <input type='checkbox' id='chknot_mat_nue' name='chknot_mat_nue' value='1'";if($obj_fun->decrypt($registro["not_mat_nue"])=="1"){$texto.=" checked";}$texto.="/><label for='chknot_mat_nue' id='lblchknot_mat_nue' title='Enviar notificación a desarrollo humano, admisiones y coordinación'><span></span></label>
					</li>
				</ul>
			</div>
			<div id='encabezado'><h2>Inscripciones y Admisiones</h2></div>
			<div id='formulario'>		
				<ul>
					<li>
					  <label for='txtano_ins'>Año en Inscripción:</label>
					  <input type='number' id='txtano_ins' name='txtano_ins' value='{$obj_fun->decrypt($registro["ano_ins"])}' title='Año en proceso de Inscripción' required autocomplete='off'/>
					</li>
					<li>
					  <label for='chkpag_ins'>Pago de la Inscripción:</label>
					  <input type='checkbox' id='chkpag_ins' name='chkpag_ins' value='1'";if($obj_fun->decrypt($registro["pag_ins"])=="1"){$texto.=" checked";}$texto.="/><label for='chkpag_ins' id='lblchkpag_ins' title='¿La inscripción tiene costo?'><span></span></label>
					</li>
					<li>
					  <label for='chkdoc_ins'>Envío de documentos en la Inscripción:</label>
					  <input type='checkbox' id='chkdoc_ins' name='chkdoc_ins' value='1'";if($obj_fun->decrypt($registro["doc_ins"])=="1"){$texto.=" checked";}$texto.="/><label for='chkdoc_ins' id='lblchkdoc_ins' title='Debe enviar documentos en el momento de la inscripción'><span></span></label>
					</li>
					<li>
					  <label for='chkobl_adm_mat'>Requerir Admisión para Matricular:</label>
					  <input type='checkbox' id='chkobl_adm_mat' name='chkobl_adm_mat' value='1'";if($obj_fun->decrypt($registro["obl_adm_mat"])=="1"){$texto.=" checked";}$texto.="/><label for='chkobl_adm_mat' id='lblchkdoc_ins' title='Debe ser Admitido para poder Matricular'><span></span></label>
					</li>
					<li>
					  <label for='chknot_ent_adm'>Notificar Digitación de Conceptos:</label>
					  <input type='checkbox' id='chknot_ent_adm' name='chknot_ent_adm' value='1'";if($obj_fun->decrypt($registro["not_ent_adm"])=="1"){$texto.=" checked";}$texto.="/><label for='chknot_ent_adm' id='lblchknot_ent_adm' title='Enviar notificación a rectoría y admisiones por digitación del concepto pedagógico o de cartera'><span></span></label>
					</li>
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
							
							    $texto.="<option value='$val'";if($obj_fun->decrypt($registro["gra_min_ins"])==$val){$texto.=" selected";}$texto.=">$nombre</option>";
								
							    $i++;
							}
						}
		$texto.="		</select>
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
							
							    $texto.="<option value='$val'";if($obj_fun->decrypt($registro["gra_max_ins"])==$val){$texto.=" selected";}$texto.=">$nombre</option>";
								
							    $i++;
							}
						}
		$texto.="		</select>
					</li>
				</ul>
			</div>
			<div id='encabezado'><h2>Separación de Cupo</h2></div>
			<div id='formulario'>		
				<ul>
					<li>
					  <label for='chksep_cup'>Separar Cupo:</label>
					  <input type='checkbox' id='chksep_cup' name='chksep_cup' onChange='parametros_separar_cupo(this.id)' value='1'";if($obj_fun->decrypt($registro["sep_cup"])=="1"){$texto.=" checked";}$texto.="/><label for='chksep_cup' id='lblchksep_cup' title='El estudiante puede separar cupo'><span></span></label>
					</li>";
		if($obj_fun->decrypt($registro["sep_cup"])=="1"){
			$texto.="<div id='divsep_cup' style='display: block;'>";
		}else{
			$texto.="<div id='divsep_cup' style='display: none;'>";
		}
		$texto.="		<li>
						  <label for='txtfec_ini_sep_cup'>Inicio de Separación de Cupo:</label>
						  <input type='date' id='txtfec_ini_sep_cup' name='txtfec_ini_sep_cup' value='{$obj_fun->decrypt($registro["fec_ini_sep_cup"])}' title='Fecha de inicio para separar cupo' autocomplete='off'/>
						</li>
						<li>
						  <label for='txtfec_fin_sep_cup'>Finalización de Separación de Cupo:</label>
						  <input type='date' id='txtfec_fin_sep_cup' name='txtfec_fin_sep_cup' value='{$obj_fun->decrypt($registro["fec_fin_sep_cup"])}' title='Fecha límite para separar cupo' autocomplete='off'/>
						</li>
						<li>
						  <label for='chkact_dat_sep_cup'>Actualizar Datos al Separar Cupo:</label>
						  <input type='checkbox' id='chkact_dat_sep_cup' name='chkact_dat_sep_cup' value='1'";if($obj_fun->decrypt($registro["act_dat_sep_cup"])=="1"){$texto.=" checked";}$texto.="/><label for='chkact_dat_sep_cup' id='lblchkact_dat_sep_cup' title='El estudiante debe actualizar datos para separar cupo'><span></span></label>
						</li>
						<li>
						  <label for='chkpaz_sal_sep_cup'>Verificar Paz y Salvo en Pensiones para Separar Cupo:</label>
						  <input type='checkbox' id='chkpaz_sal_sep_cup' name='chkpaz_sal_sep_cup' value='1'";if($obj_fun->decrypt($registro["paz_sal_sep_cup"])=="1"){$texto.=" checked";}$texto.="/><label for='chkpaz_sal_sep_cup' id='lblchkpaz_sal_sep_cup' title='El estudiante debe estar a paz y salvo para separar cupo'><span></span></label>
						</li>
						<li>
						  <label for='txtmes_paz_sal_sep_cup'>Mes para estar a  Paz y Salvo:</label>
						  <select name='txtmes_paz_sal_sep_cup' id='txtmes_paz_sal_sep_cup' title='Mes en que el estudiante debe estar a Paz y Salvo'>";
						  for($m=1;$m<=12;$m++){
						  	$texto.="
							<option value='$m'";if($obj_fun->decrypt($registro["mes_paz_sal_sep_cup"])==$m){$texto.=" selected";}$texto.=">".$obj_fun->mes_texto($m)."</option>";
						}
						$texto.="
							</select>
						</li>
					</div>							
					<li><br></li>
					<li>
						<Button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
					</li>
				</ul>
			</div>
		</form>";
		return $texto;
	}	

	function administrador_parametros_guardar4()
	{
		$obj_fun= new functions();
		$ano_mat	        = $obj_fun->encrypt($_POST["txtano_mat"]);
		$fec_ini_mat 		= $obj_fun->encrypt($_POST["txtfec_ini_mat"]);
		$fec_ini_mat_ant 	= $obj_fun->encrypt($_POST["txtfec_ini_mat_ant"]);
		$cod_ano	        = $obj_fun->encrypt($_POST["chkcod_ano"]);
		$ano_ins	        = $obj_fun->encrypt($_POST["txtano_ins"]);
		$pag_ins	        = $obj_fun->encrypt($_POST["chkpag_ins"]);
		$doc_ins	        = $obj_fun->encrypt($_POST["chkdoc_ins"]);
		$obl_adm_mat	    = $obj_fun->encrypt($_POST["chkobl_adm_mat"]);
		$sep_cup	        = $obj_fun->encrypt($_POST["chksep_cup"]);
		if($_POST["txtfec_ini_sep_cup"]==""){$_POST["txtfec_ini_sep_cup"]="0000-00-00";}
		$fec_ini_sep_cup 	= $obj_fun->encrypt($_POST["txtfec_ini_sep_cup"]);
		if($_POST["txtfec_fin_sep_cup"]==""){$_POST["txtfec_fin_sep_cup"]="0000-00-00";}
		$fec_fin_sep_cup 	= $obj_fun->encrypt($_POST["txtfec_fin_sep_cup"]);
		$act_dat_sep_cup	= $obj_fun->encrypt($_POST["chkact_dat_sep_cup"]);
		$paz_sal_sep_cup	= $obj_fun->encrypt($_POST["chkpaz_sal_sep_cup"]);
		$mes_paz_sal_sep_cup= $obj_fun->encrypt($_POST["txtmes_paz_sal_sep_cup"]);
		$num_dig_ano_cod	= $obj_fun->encrypt($_POST["txtnum_dig_ano_cod"]);
		$not_mat_nue	    = $obj_fun->encrypt($_POST["chknot_mat_nue"]);
		$not_ent_adm	    = $obj_fun->encrypt($_POST["chknot_ent_adm"]);
		$gra_min	    = $obj_fun->encrypt($_POST["cbogra_min"]);
		$gra_max	    = $obj_fun->encrypt($_POST["cbogra_max"]);

		if($_POST["txtano_ins"]<$_POST["txtano_mat"]){
			$ano_ins=$obj_fun->encrypt($_POST["txtano_mat"]);
		}

		$fec_com_mat=date("Y-m-d",strtotime(($_POST["txtano_mat"]-1)."-01-01"));

		if($_POST["txtfec_ini_mat"]>=$fec_com_mat){
			if($_POST["txtfec_ini_mat_ant"]>=$fec_com_mat){
				if($_POST["chksep_cup"]=="1"){
					if($_POST["txtfec_ini_sep_cup"]>$_POST["txtfec_fin_sep_cup"]){
						$texto='ADVERTENCIA!!. \\n \\n Verifique la fecha final de separación de cupo.';
						print "<script>alert('".$texto."')</script>";
						$pag='administrador_parametros4';
						print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
						return;
					}else{
						if($_POST["txtfec_ini_sep_cup"]<$fec_com_mat){
							$texto='ADVERTENCIA!!. \\n \\n Verifique la fecha inicial de separación de cupo.';
							print "<script>alert('".$texto."')</script>";
							$pag='administrador_parametros4';
							print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
							return;
						}
						if($_POST["txtfec_fin_sep_cup"]<$fec_com_mat){
							$texto='ADVERTENCIA!!. \\n \\n Verifique la fecha final de separación de cupo.';
							print "<script>alert('".$texto."')</script>";
							$pag='administrador_parametros4';
							print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
							return;
						}
					}
				}
				$obj_bd = new data ();
				$obj_bd->bd_consultar("select * from m01t");
				if ($obj_bd->numregistros > 0)
				{	
					$registro = $obj_bd->bd_extraer();
					$ano_mat_ant=$registro['ano_mat'];
				}
				
				$obj_bd 	= new data();
				$condicion	= "";
				$valores.="fec_ini_mat='$fec_ini_mat', fec_ini_mat_ant='$fec_ini_mat_ant', ";
				$valores.="ano_mat='$ano_mat', cod_ano='$cod_ano', ano_ins='$ano_ins', pag_ins='$pag_ins', doc_ins='$doc_ins', obl_adm_mat='$obl_adm_mat', ";
				$valores.="sep_cup='$sep_cup', act_dat_sep_cup='$act_dat_sep_cup', paz_sal_sep_cup='$paz_sal_sep_cup', mes_paz_sal_sep_cup='$mes_paz_sal_sep_cup', fec_ini_sep_cup='$fec_ini_sep_cup', ";
				$valores.="fec_fin_sep_cup='$fec_fin_sep_cup', num_dig_ano_cod='$num_dig_ano_cod', not_mat_nue='$not_mat_nue', not_ent_adm='$not_ent_adm', gra_min_ins='$gra_min', gra_max_ins='$gra_max'";
				$res=$obj_bd->bd_modificar_cond("m01t",$valores,$condicion);
				
				$texto='PARÁMETROS. \\n \\n Se ha guardado con éxito \\n \\n Cierre sesión y vuelva a ingresar para aplicar los cambios.';
				if($ano_mat_ant!=$ano_mat){
					$pag='administrador_crear_ano';
				}else{
					$pag='administrador_parametros4';
				}		  
				print "<script>alert('".$texto."')</script>";
				print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
			}else{
				$texto='ADVERTENCIA!!. \\n \\n Verifique la fecha de matrícula de estudiantes antigüos.';
				print "<script>alert('".$texto."')</script>";
				$pag='administrador_parametros4';
				print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
			}
		}else{
			$texto='ADVERTENCIA!!. \\n \\n Verifique la fecha de matrícula de estudiantes nuevos.';
			print "<script>alert('".$texto."')</script>";
			$pag='administrador_parametros4';
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
		}
	}

	function administrador_parametros5()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("administrador_parametros_guardar5");
		
		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
			
		$obj_bd = new data ();
		$obj_bd3 = new data ();

		$obj_bd->bd_consultar("select * from m01t");
		if ($obj_bd->numregistros > 0)
		{	
			$registro = $obj_bd->bd_extraer();		  
		}
		$texto=$this->menu_administrador_parametros();
		$texto.="<div id='encabezado'><h2>Personal Administrativo</h2></div>
				<div id='formulario'>
					<form action='page.php?p=$pag' method='post' name='frmcierre'>
						<ul>
							<li>
							  	<label for='txtjef_man'>Jefe de Mantenimiento:</label>
							  	<select id='txtjef_man' name='txtjef_man' required>
									<option value=''>Seleccione una opción</option>";
							
							$obj_bd3->bd_consultar("SELECT ced_pro, ape_pro, nom_pro FROM m09t order by ape_pro, nom_pro");				
							if ($obj_bd3->numregistros > 0){
								$j=0;
								while ($j<$obj_bd3->numregistros){
									$registro3 = $obj_bd3->bd_extraer();		  
									$ced_pro=trim($registro3["ced_pro"]);
									$nom=trim($registro3["ape_pro"]." ".$registro3["nom_pro"]);
									$texto.="<option value='$ced_pro'";if($ced_pro==$obj_fun->decrypt($registro['jef_man'])){$texto.=" selected";}$texto.=">$nom</option>";
									$j++;
								}
							}
							$texto.="
								</select>
							</li>
							<li>
							  	<label for='txtalm'>Almacenista:</label>
							  	<select id='txtalm' name='txtalm' required>
									<option value=''>Seleccione una opción</option>";
							
							$obj_bd3->bd_consultar("SELECT ced_pro, ape_pro, nom_pro FROM m09t order by ape_pro, nom_pro");				
							if ($obj_bd3->numregistros > 0){
								$j=0;
								while ($j<$obj_bd3->numregistros){
									$registro3 = $obj_bd3->bd_extraer();		  
									$ced_pro=trim($registro3["ced_pro"]);
									$nom=trim($registro3["ape_pro"]." ".$registro3["nom_pro"]);
									$texto.="<option value='$ced_pro'";if($ced_pro==$obj_fun->decrypt($registro['alm'])){$texto.=" selected";}$texto.=">$nom</option>";
									$j++;
								}
							}
							$texto.="
								</select>
							</li>
							<li>
							  	<label for='txtjef_com'>Jefe de Compras:</label>
							  	<select id='txtjef_com' name='txtjef_com' required>
									<option value=''>Seleccione una opción</option>";
							
							$obj_bd3->bd_consultar("SELECT ced_pro, ape_pro, nom_pro FROM m09t order by ape_pro, nom_pro");				
							if ($obj_bd3->numregistros > 0){
								$j=0;
								while ($j<$obj_bd3->numregistros){
									$registro3 = $obj_bd3->bd_extraer();		  
									$ced_pro=trim($registro3["ced_pro"]);
									$nom=trim($registro3["ape_pro"]." ".$registro3["nom_pro"]);
									$texto.="<option value='$ced_pro'";if($ced_pro==$obj_fun->decrypt($registro['jef_com'])){$texto.=" selected";}$texto.=">$nom</option>";
									$j++;
								}
							}
							$texto.="
								</select>
							</li>
							<li><br></li>
							<li>
								<Button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
							</li>
						</ul>
					</form>
				</div>		
		";
		return $texto;
	}	

	function administrador_parametros_guardar5()
	{
		$obj_fun= new functions();
		$jef_man	= $obj_fun->encrypt($_POST["txtjef_man"]);
		$alm 		= $obj_fun->encrypt($_POST["txtalm"]);
		$jef_com	= $obj_fun->encrypt($_POST["txtjef_com"]);
		
		$obj_bd 	= new data();
		$condicion	= "";
		$valores.="jef_man='$jef_man', alm='$alm', jef_com='$jef_com'";
		$res=$obj_bd->bd_modificar_cond("m01t",$valores,$condicion);
		
		$texto='PARÁMETROS. \\n \\n Se ha guardado con éxito \\n \\n Cierre sesión y vuelva a ingresar para aplicar los cambios.';
		$pag='administrador_parametros5';	  
		print "<script>alert('".$texto."')</script>";
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
	}

	function administrador_codigos_sgc()
	{
		$ano="";$tip="";$letra="";

		@session_start();
		if(isset($_SESSION['tip'])){$tip=$_SESSION['tip'];}
		if(isset($_SESSION['ano_lec'])){$ano=$_SESSION['ano_lec'];}

		if(isset($_REQUEST['l'])){$letra=$_REQUEST['l'];}
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('administrador_codigos_sgc');
		$pag1=$obj_fun->encrypt('administrador_codigos_sgc_formulario');
		
		$texto="<div id='encabezado_lista'><h2>Códigos SGC</h2></div>";
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select rut, nom_inf, reg_sgc, id from c03t where (ins='{$_SESSION['ie']}') order by pla, rut, nom_inf");
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:25%'><h4>Ruta</h4></div>
						 <div id='col2' style='width:55%'><h4>Nombre del Informe</h4></div>
						 <div id='col3' style='width:10%'><h4>Código</h4></div>";
			$texto.="<div id='col4' style='width:3%'><img src='img/modificar.png' width='20' height='20' title='Señale un registro para modificar'></div>";
			$texto.="</li>";
			
			$pag=$obj_fun->encrypt('administrador_codigos_sgc_editar');
			$pag1=$obj_fun->encrypt('administrador_codigos_sgc_eliminar');
			$men='ELIMINAR';
			
			$i=1;
			$fondo=false;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();
				$id=$registro["id"];		  
				$rut=$registro["rut"];
				$idenc=$obj_fun->encrypt($id);
				$nom_inf=$registro["nom_inf"];
				$reg_sgc=$registro["reg_sgc"];
				
				$texto.="<li>
							 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:25%; text-align:left; font-size: 0.8em;'>$rut</div>
							 <div id='col2' style='width:55%; text-align:left; font-size: 0.8em;'>$nom_inf</div>
							 <div id='col3' style='width:10%; text-align:left; font-size: 0.8em;'>$reg_sgc</div>";
				$texto.="<div id='col4' style='width:3%'><a href='page.php?p=$pag&c=$idenc'><img class='ocultar' src='img/modificar.png' width='20' height='20' title='Modificar registro'></a></div>";
				
				$texto.="	</div>
						 </li>";
				$i+=1;
				$fondo=!$fondo;
			}

		}
		$texto.="</ul>
				</div>		
		";
		return $texto;	
	}

	function administrador_codigos_sgc_formulario_guardar()
	{	
		$id 		=$_POST['txtid'];
		$nue 		=$_POST['txtnue'];
		$reg_sgc 	=strtoupper((trim($_POST['txtreg_sgc'])));

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from c03t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			if($nue!="1"){
				if($reg_sgc==""){
					$obj_bd2 	= new data();
					$condicion 	= "id='$id'";
					$valores	= "reg_sgc='$reg_sgc'";
					$obj_bd2->bd_base_gen();
					$obj_bd2->bd_modificar_cond("c03t",$valores,$condicion);
					$texto='MODIFICACIÓN DE CÓDIGO. \\n \\n El código se ha modificado de forma satisfactoria';
				}else{
					$obj_bd = new data();
					$obj_bd->bd_base_gen();
					$obj_bd->bd_consultar("Select * from c03t where (reg_sgc='$reg_sgc') and (id!='$id')");
					if ($obj_bd->numregistros > 0)
					{
						$texto='CÓDIGO. \\n \\n Este código ya existe';
					}else{
						$obj_bd2 	= new data();
						$condicion 	= "id='$id'";
						$valores	= "reg_sgc='$reg_sgc'";
						$obj_bd2->bd_base_gen();
						$obj_bd2->bd_modificar_cond("c03t",$valores,$condicion);
						$texto='MODIFICACIÓN DE CÓDIGO. \\n \\n El código se ha modificado de forma satisfactoria';
					}
				}					
			}
		}
		
		$obj_fun= new functions();
		print "<script>alert('".$texto."')</script>";
		$pag='administrador_codigos_sgc';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
	}

	function administrador_codigos_sgc_editar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$idenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$id=$obj_fun->decrypt($idenc);
		$pag=$obj_fun->encrypt("administrador_codigos_sgc_formulario_guardar");

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from c03t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$texto="
				<div id='encabezado'><h2>Modificar C&oacute;digo SGC</h2></div>
				<div id='formulario'>
					<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
						<input type='hidden' id='txtnue' name='txtnue' value='0'>
						<input type='hidden' id='txtid' name='txtid' value='$id'>
						<ul><li>
								<label for='txtrut'>Ruta:</label>
								<input type='text' id='txtrut' name='txtrut' placeholder='Academico / Informes' title='C&ódigo del SGC' value='{$r['rut']}' readonly/>
							</li>
							<li>
								<label for='txtnom_inf'>Informe:</label>
								<input type='text' id='txtnom_inf' name='txtnom_inf' placeholder='RC-GC-01' title='C&ódigo del SGC' value='{$r['nom_inf']}' readonly/>
							</li>
							<li>
								<label for='txtreg_sgc'>C&oacute;digo SGC:</label>
								<input type='text' id='txtreg_sgc' name='txtreg_sgc' placeholder='RC-GC-01' title='C&ódigo del SGC' value='{$r['reg_sgc']}'/>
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

	function administrador_fotos()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$obj_fun= new functions();
		$texto="
				<div id='encabezado'><h2>Subir Fotografías $ano</h2></div>
				<div id='formulario'>
					<ul>
							<li>
								<label style='width: 100%;'>El número de archivos que pueda subir en un solo intento dependerá de los privilegios adquiridos en su servicio de hosting. (Procesos que tomen más de 90 segundos pueden ser bloquedos por su servidor)</label>
							</li>
							<li><br></li>
							<li>
								<div class='container'>
								  <!-- multiple file upload form -->
								  <form action='class/administrador/upload_files.php' method='post' enctype='multipart/form-data'>
								    <input type='file' name='files[]' multiple='multiple' id='files' accept='image/jpeg' required>
								    <button type='submit' class='bot_for'><i class='fas fa-save'></i> Subir</button>
								  </form>
								  <div class='status'></div>								  
								</div>
							</li>
							<li><br></li>
							<li>
								
							</li>
						</ul>
					
				</div>
				<script type='text/javascript' src='../js/jquery.js'></script>
				<script type='text/javascript' src='../js/jquery.form.js'></script>";
		return $texto;	
	}

	function administrador_fondos()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$obj_fun= new functions();
		$texto="
				<div id='encabezado'><h2>Subir Imágenes de Fondo para la Plataforma</h2></div>
				<div id='formulario'>
					<ul>
						<li>
								<label style='width: 100%;'>La imagen del fondo que se ve al Ingresar Usuario y Contraseña se debe llamar fondo.jpg</label>
						</li>
						<li>
								<label style='width: 100%;'>Las imágenes del fondo principal se deben llamar slide-n.jpg, siendo n un número entre 0 y 2</label>
						</li>
						<li>
								<label style='width: 100%;'>Las imágenes del fondo académico se deben llamar slidea-n.jpg, siendo n un número entre 0 y 2</label>
						</li>
						<li>
								<label style='width: 100%;'>Las imágenes del fondo de convivencia se deben llamar slidec-n.jpg, siendo n un número entre 0 y 2</label>
						</li>
						<li>
								<label style='width: 100%;'>Las imágenes del fondo de Coordinación o Rectoría se deben llamar slideca-n.jpg, siendo n un número entre 0 y 2</label>
						</li>
						<li>
							<label style='width: 100%;'>El número de archivos que pueda subir en un solo intento dependerá de los privilegios adquiridos en su servicio de hosting. (Procesos que tomen más de 90 segundos pueden ser bloquedos por su servidor)</label>
						</li>
						<li><br></li>
						<li>
							<div class='container'>
							  <!-- multiple file upload form -->
							  <form action='class/administrador/upload_back.php' method='post' enctype='multipart/form-data'>
							    <input type='file' name='files[]' multiple='multiple' id='files' accept='image/jpeg' required>
							    <button type='submit' class='bot_for'><i class='fas fa-save'></i> Subir</button>
							  </form>
							  <div class='status'></div>								  
							</div>
						</li>
						<li><br></li>
						<li>
							
						</li>
					</ul>
					
				</div>
				<script type='text/javascript' src='../js/jquery.js'></script>
				<script type='text/javascript' src='../js/jquery.form.js'></script>	
		";
		return $texto;	
	}
}
?>