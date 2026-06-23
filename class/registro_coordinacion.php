<?php

class registro_coordinacion extends sources
{
	function coordinacion_maestros($portal)
	{
		$ced="";$ano="";$usu="";$tip="";$coo="";$letra="";
		if(isset($_POST['txtbus'])){$ced=$_POST['txtbus'];}
		@session_start();
		if(isset($_SESSION['ano_lec'])){$ano=$_SESSION['ano_lec'];}
		if(isset($_SESSION['usu'])){$usu=$_SESSION['usu'];}
		if(isset($_SESSION['tip'])){$tip=$_SESSION['tip'];}
		if(isset($_SESSION['coo'])){$coo=$_SESSION['coo'];}
		if(isset($_REQUEST['l'])){$letra=$_REQUEST['l'];}
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt($portal.'_maestros');
		$pag1=$obj_fun->encrypt($portal.'_maestros_formulario');
		$pag2=$obj_fun->encrypt($portal.'_maestros_papelera');
		$pag3=$obj_fun->encrypt('coordinacion_maestros_mosaicos');
		$pag4=$obj_fun->encrypt('coordinacion_mosaicos_maestros');
		if($portal!='convivencia'){
			$texto="
			<div id='superior_lista'>";
			if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')||($_SESSION['categoria']=="Administrador")){
				$texto.="<div id='superior_lista_boton1'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag1&quot;)'><i class='fa fa-plus fa-fw'></i> Crear</button></div>";
			}
			if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')){
				$texto.="<div id='superior_lista_boton2'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag2&quot;)'><i class='fas fa-trash-alt'></i> Papelera</button></div>";
			}
			$texto.="<div id='superior_lista_boton3'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag3&quot;)'><i class='far fa-id-badge'></i> Mosaico</button></div>";
			$texto.="<div id='superior_lista_boton4'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag3&quot;)'><i class='fas fa-folder-tree'></i> Carpetas</button></div>";
			$texto.="
			</div>";			
		}	
		$texto.="<div id='buscar'>
						<form name='frmbuscar' id='frmbuscar' method='post' action='page.php?p=$pag'>
							<button type='submit' class='bot_for'><i class='fa fa-search fa-fw'></i> Buscar Cédula</button>
							<input type='text' id='txtbus' name='txtbus' placeholder='ced' required autocomplete='on'/>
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
				$texto.="<div id='encabezado_lista'><h2>Personal Pedagógico $ano</h2></div>";
			}
			else
			{
				$texto.="<div id='encabezado_lista'><h2>Personal Pedagógico Filtrados por $letra</h2></div>";
			}
		}else{
			$texto.="<div id='encabezado_lista'><h2>Personal Pedagógico Filtrados por $ced</h2></div>";
		}
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		if($ced==""){
			$obj_bd->bd_consultar("Select * from m02t where (ape_pro like '".$letra."%') order by ape_pro");
		}else{
			$obj_bd->bd_consultar("Select * from m02t where (ced_pro like '".$ced."%') order by ced_pro");
		}
		
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:3%'></div>
						 <div id='col2' style='width:3%'></div>
						 <div id='col3' style='width:24%'><h4>Cédula</h4></div>
						 <div id='col4' style='width:48%'><h4>Nombre</h4></div>";
			if($portal!="convivencia"){
				$texto.="	 <div id='col5' style='width:3%'><img src='img/modificar.png' width='20' height='20' title='Señale un registro para modificar'></div>
							 <div id='col6' style='width:3%'><img src='img/prog.png' width='20' height='20' title='Señale un registro para Contrato'></div>";
			}
			if(($coo=="1")||($portal=="convivencia")||($_SESSION['rec']=='1')){
				$texto.="<div id='col7' style='width:3%'><img src='img/listados.png' width='20' height='20' title='Señale un registro para Observaciones'></div>";
				if($coo=="1"){
					$texto.="<div id='col8' style='width:3%'><img src='img/autoriza.png' width='20' height='20' title='Señale un registro para Autorizar a Modificar Notas'></div>";
				}
			}
			if($portal!="convivencia"){
				if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')||($_SESSION['categoria']=='Administrador')){
					$texto.="<div id='col9' style='width:3%'><img src='img/jefe.png' width='20' height='20' title='Señale un registro para Matriculas'></div>";
					$texto.="<div id='col10' style='width:3%'><img src='img/eliminar.png' width='20' height='20' title='Señale un registro para Eliminar'></div>";
				}
			}
			$texto.="<div id='col11' style='width:3%'><img src='img/carpeta.png' width='20' height='20' title='Señale un registro para ingresar a la Carpeta Virtual'></div>";
			$texto.="</li>";
			
			$pag=$obj_fun->encrypt($portal.'_maestros_editar');
			$pag2=$obj_fun->encrypt($portal.'_maestros_eliminar');
			$pag3=$obj_fun->encrypt($portal.'_maestros_autorizar');
			$pag4=$obj_fun->encrypt($portal.'_maestros_contrato');
			$pag5=$obj_fun->encrypt($portal.'_maestros_observaciones');
			$pag6=$obj_fun->encrypt($portal.'_maestros_asignar_matriculas');
			$pag7=$obj_fun->encrypt($portal.'_maestros_carpeta');

			$men='ELIMINAR';
			
			date_default_timezone_set("America/Bogota");
			$hor=date('H:i', time());
			$fec=date('Y-m-d', time());
			//$hor_mod_not=date("h:i",strtotime('+30 minute',strtotime($hor)));

			$i=1;
			$fondo=false;

			$obj_bd1 = new data();
			$obj_bd1->bd_base_gen();

			$obj_bd2 = new data();

			$fila=0;
	        $tot_ti=8;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();
				
				$ced=$registro["ced_pro"];
				$cedenc=$obj_fun->encrypt($ced);
				$ape1=$registro["ape_pro"];
				$nom1=$registro["nom_pro"];
				$fec_mod_not=$obj_fun->decrypt($registro["fec_mod_not"]);
				$hor_mod_not=$obj_fun->decrypt($registro["hor_mod_not"]);
				$cor_pro=$registro["cor_pro"];

				$clase_autorizado="id='icono_listado".$fila."_3' style='visibility : hidden;' class='ocultar' title='Autorizar a Modificar Notas'";
				if($fec==$fec_mod_not){
					if($hor<=$hor_mod_not){
						$clase_autorizado="style='opacity:1; filter:alpha(opacity=100);' class='parpadea' name='parpadeante' title='Autorizado hasta la hora ".$hor_mod_not."'";
					}
				}
				$nombre = $ape1." ".$nom1;
				
				$tie_usu="";
				$obj_bd1->bd_consultar("Select nom_usu from m07t where (ced = '".$ced."') and (ins='{$_SESSION['ie']}') and (cat!='3')");
				if ($obj_bd1->numregistros > 0){
					$registro1 = $obj_bd1->bd_extraer();
					$tie_usu=$registro1['nom_usu'];
				}
				$act_dat="";
				$obj_bd2->bd_consultar("Select * from m20t where (ced_pro='".$ced."')");
				if ($obj_bd2->numregistros > 0){
					$registro2 = $obj_bd2->bd_extraer();
					$act_dat=$registro2["act_dat"];
				}
				$texto.="
						<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.="";if($tie_usu==""){$texto.=" style='background:#FFFF97;'";}$texto.=">
							 <div id='col1' style='width:3%'>";if($tie_usu!=""){$texto.="<img src='img/chulito.png' width='20' height='20' title='Registrado'>";}$texto.="</div>
							 <div id='col2' style='width:3%'>";if($act_dat!=""){$texto.="<img src='img/estrella.png' width='20' height='20' title='Actualizó datos'>";}$texto.="</div>
							 <div id='col3' style='width:24%'>{$ced}</div>
							 <div id='col4' style='width:48%; text-align:left'>$nombre</div>";
				if($portal!="convivencia"){
					$texto.="<div id='col5' style='width:3%'><a href='page.php?p=$pag&c=$cedenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/modificar.png' width='20' height='20' title='Modificar registro'></a></div>
							 <div id='col6' style='width:3%'><a href='page.php?p=$pag4&c=$cedenc'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/prog.png' width='20' height='20' title='Datos de Contrato'></a></div>";
				}
				if(($coo=="1")||($portal=="convivencia")||($_SESSION['rec']=='1')){
					$texto.="<div id='col7' style='width:3%'><a href='page.php?p=$pag5&c=$cedenc'><img id='icono_listado".$fila."_2' style='visibility : hidden;' class='ocultar' src='img/listados.png' width='20' height='20' title='Observaciones'></a></div>";
					if($coo=="1"){
						$texto.="<div id='col8' style='width:3%'><a href='page.php?p=$pag3&c=$cedenc'><img ".$clase_autorizado." src='img/autoriza.png' width='20' height='20' ></a></div>";
					}
				}
				if($portal!="convivencia"){
					if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')||($_SESSION['rec']=='1')||($_SESSION['categoria']=='Administrador')){
						$texto.="<div id='col9' style='width:3%'><a href='page.php?p=$pag6&c=$cedenc'><img id='icono_listado".$fila."_4' style='visibility : hidden;' class='ocultar' src='img/jefe.png' width='20' height='20' title='Asignar Matrículas'></a></div>";
					}
					if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')||($_SESSION['categoria']=='Administrador')){
						$texto.="<div id='col10' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag2&quot;,&quot;$cedenc&quot;)'><img id='icono_listado".$fila."_5' style='visibility : hidden;' class='ocultar' src='img/eliminar.png' width='20' height='20' title='Eliminar registro'></a></div>";
					}
				}
				$texto.="		<div id='col11' style='width:3%'><a href='page.php?p=$pag7&c=$cedenc'><img id='icono_listado".$fila."_6' style='visibility : hidden;' class='ocultar' src='img/carpeta.png' width='20' height='20' title='Carpeta Virtual'></a></div>";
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

	function coordinacion_maestros_formulario($portal)
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt($portal."_maestros_formulario_guardar");
		$texto="<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
					<div id='encabezado'><h2>Crear Maestro $ano</h2></div>
					<div id='formulario'>
						<input type='hidden' id='txtnue' name='txtnue' value='1'>
						<ul>
							<li>
							    <label for='cbotip_doc'>Tipo de Documento:</label>";
							    
							    $texto.="
							    <select name='cbotip_doc' id='cbotip_doc' required>
									<option value=''>...</option>";
								$obj_bd2 = new data();
								$obj_bd2->bd_base_gen();
								$obj_bd2->bd_consultar("SELECT cod, des FROM m25t order by cod");				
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
							<li>
								<label for='txtced'>Número de Documento:</label>
								<input type='text' id='txtced' name='txtced' placeholder='Número de Documento' required autocomplete='off'/>
							</li>
							<li>
								<label for='txtfec_exp'>Fecha de Expedición:</label>
								<input type='date' id='txtfec_exp' name='txtfec_exp' required/>
							</li>
							<li>
								<label for='txtlug_exp'>Lugar de Expedición:</label>
								<input type='text' id='txtlug_exp' name='txtlug_exp' placeholder='Ciudad' required autocomplete='off'/>
							</li>
							<li>
								<label for='txtape'>Apellidos:</label>
								<input type='text' id='txtape' name='txtape' placeholder='Apellidos' required/>
							</li>
							<li>
								<label for='txtnom'>Nombres:</label>
								<input type='text' id='txtnom' name='txtnom' placeholder='Nombres' required/>
							</li>
							<li>
								<label for='txtfec_nac'>Fecha de Nacimiento:</label>
								<input type='date' id='txtfec_nac' name='txtfec_nac' required/>
							</li>
							<li>
								<label for='cbogen'>Sexo:</label>
								<select name='cbogen' id='cbogen' required/>
									<option value='' selected>Seleccione ...</option>
									<option value='M'>Masculino</option>
									<option value='F'>Femenino</option>
								</select>
							</li>
							<li>
								<label for='txtema'>Email:</label>
								<input type='email' id='txtema' name='txtema' placeholder='usuario@".$this->title."' required autocomplete='off'/>
							</li>
							<li>
								<label for='cbotip'>Portal Permitido:</label>
								<select name='cbotip' id='cbotip' required/>
									<option value='0' selected>Maestro</option>
									<option value='1'>Coordinador de Sección</option>
									<option value='2'>Desarrollo Humano</option>
									<option value='3'>Pastoral</option>
									<option value='4'>Desarrollo Humano y Pastoral</option>
								</select>
							</li>";
		if($ano<=2017){
			$texto.="		<li>
								<label for='cbosec'>Sección:</label>
								<select name='cbosec' id='cbosec' required/>
									<option value='0' selected>J-2°</option>
									<option value='1'>3°-5°</option>
									<option value='2'>6°-8°</option>
									<option value='3'>9°-11°</option>									
								</select>
							</li>";
		}else{
			$texto.="		<li>
								<label for='cbosec'>Sección:</label>
								<select name='cbosec' id='cbosec' required/>
									<option value='0' selected>J-5°</option>
									<option value='1'>6°-11°</option>
									<option value='2'>J°-11°</option>									
								</select>
							</li>";
		}							
		$texto.="			<li>
								<label for='chkcoo_are'>Coordinador de Área:</label>
								<input type='checkbox' id='chkcoo_are' name='chkcoo_are' value='1'><label for='chkcoo_are' id='lblchkcoo_are'><span></span></label>
							</li>
							<li>
								<label for='chkrec'>Rector(a) / Director(a):</label>
								<input type='checkbox' id='chkrec' name='chkrec' value='1'><label for='chkrec' id='lblchkrec'><span></span></label>
							</li>					
							<li>
								<label for='chkcoo_aca'>Coordinador Académico:</label>
								<input type='checkbox' id='chkcoo_aca' name='chkcoo_aca' value='1'><label for='chkcoo_aca' id='lblchkcoo_aca'><span></span></label>
							</li>
							<li>
								<label for='chkpro'>Incluir en Protocolización:</label>
								<input type='checkbox' id='chkpro' name='chkpro' value='1'><label for='chkpro' id='lblchkpro'><span></span></label>
							</li>
						</ul>
					</div>
					<div id='encabezado'><h2>Admisión de Estudiantes</h2></div>
					<div id='formulario'>
						<ul>
							<li>
								<label for='chkorg_adm'>Coordinador de Admisiones:</label>
								<input type='checkbox' id='chkorg_adm' name='chkorg_adm' value='1'><label for='chkorg_adm' id='lblchkorg_adm'><span></span></label>
							</li>
							<li>
								<label for='chkcon_des_hum_adm'>Emite Concepto Pedagógico:</label>
								<input type='checkbox' id='chkcon_des_hum_adm' name='chkcon_des_hum_adm' value='1'><label for='chkcon_des_hum_adm' id='lblchkcon_des_hum_adm'><span></span></label>
							</li>
							<li>
								<label for='chkcon_eco_adm'>Emite Concepto Económico:</label>
								<input type='checkbox' id='chkcon_eco_adm' name='chkcon_eco_adm' value='1'><label for='chkcon_eco_adm' id='lblchkcon_eco_adm'><span></span></label>
							</li>
						</ul>
					</div>
					<div id='encabezado'><h2>Servicio Social</h2></div>
					<div id='formulario'>
						<ul>
							<li>
								<label for='chkorg_adm'>Coordinador de Servicio Social:</label>
								<input type='checkbox' id='chkorg_adm' name='chkorg_adm' value='1'><label for='chkorg_adm' id='lblchkorg_adm'><span></span></label>
							</li>

							<li><br></li>
							";
		if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')||($_SESSION['categoria']=='Administrador')){
			$texto.="		<li>	
								<button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
							</li>";
		}
		$texto.="			
						</ul>
					</div>

				</form>		
		";
		return $texto;	
	}

	function coordinacion_maestros_formulario_guardar($portal)
	{	
		$nue 		=trim($_POST['txtnue']);
		$ced		=trim($_POST['txtced']);
		$fec_exp	=trim($_POST['txtfec_exp']);
		$lug_exp	=trim($_POST['txtlug_exp']);
		$fec_nac	=trim($_POST['txtfec_nac']);
		$gen		=trim($_POST['cbogen']);
		$ape		=trim($_POST['txtape']);
		$nom		=trim($_POST['txtnom']);
		$ema		=trim($_POST['txtema']);
		$tip		=trim($_POST['cbotip']);
		$sec		=trim($_POST['cbosec']);
		$jef_dep	=trim($_POST['chkcoo_are']);
		$coo		=trim($_POST['chkcoo_aca']);
		$rec		=trim($_POST['chkrec']);
		$pro		=trim($_POST['chkpro']);
		$tip_doc	=trim($_POST['cbotip_doc']);
		$con_des_hum_adm=trim($_POST['chkcon_des_hum_adm']);
		$con_eco_adm=trim($_POST['chkcon_eco_adm']);
		$org_adm=trim($_POST['chkorg_adm']);
		$coo_ser_soc=trim($_POST['chkcoo_ser_soc']);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m02t where (ced_pro='$ced')");
		if ($obj_bd->numregistros > 0) 
		{
			$registro=$obj_bd->bd_extraer();
			$cor_ant=$registro['cor'];

			if($nue=="1"){
				$texto='CÉDULA. \\n \\n Esta cédula ya se encuentra registrada en otro Maestro';
			}else{
				$obj_bd1 = new data();
				$obj_bd1->bd_consultar("Select * from m02t where (cor_pro='$ema')");
				if ($obj_bd1->numregistros > 0)
				{
					$r1 = $obj_bd1->bd_extraer();
					if($r1["ced_pro"]!=$ced){
						$texto='CORREO ELECTRÓNICO. \\n \\n Este Email ya se encuentra registrado en otro Maestro';
					}else{
						$obj_bd2 	= new data();
						$condicion 	= "ced_pro='$ced'"; 
						$valores	= "lug_exp='$lug_exp', fec_exp='$fec_exp', fec_nac='$fec_nac', gen='$gen', nom_pro='$nom', ape_pro='$ape',cor_pro='$ema', tip='$tip', sec='$sec', jef_dep='$jef_dep', coo='$coo', rec='$rec', pro='$pro', tip_doc='$tip_doc', con_des_hum_adm='$con_des_hum_adm', con_eco_adm='$con_eco_adm', org_adm='$org_adm', coo_ser_soc='$coo_ser_soc'"; 
						$obj_bd2->bd_modificar_cond("m02t",$valores,$condicion);

						$texto='MODIFICACIÓN DE MAESTRO. \\n \\n El maestro se ha modificado de forma satisfactoria';
					}
				}else{
					
					$obj_bd2 	= new data();
					$condicion 	= "ced_pro='$ced'"; 
					$valores	= "lug_exp='$lug_exp', fec_exp='$fec_exp', fec_nac='$fec_nac', gen='$gen', nom_pro='$nom', ape_pro='$ape',cor_pro='$ema', tip='$tip', sec='$sec', jef_dep='$jef_dep', coo='$coo', rec='$rec', pro='$pro', tip_doc='$tip_doc', con_des_hum_adm='$con_des_hum_adm', con_eco_adm='$con_eco_adm', org_adm='$org_adm', coo_ser_soc='$coo_ser_soc'"; 
					$obj_bd2->bd_modificar_cond("m02t",$valores,$condicion);
						$texto='MODIFICACIÓN DE MAESTRO. \\n \\n El maestro se ha modificado de forma satisfactoria';					
				}
			}
		}
		else
		{	
			$obj_bd = new data();
			$obj_bd->bd_consultar("Select * from m02t where (cor_pro='$ema')");
			$texto="<h1>Correo Electrónico</h1>";
			if ($obj_bd->numregistros > 0)
			{
				$texto='CORREO ELECTRÓNICO. \\n \\n Este Email ya se encuentra registrado en otro Maestro';
			}
			else
			{	
			
				@session_start();
				$usu=$_SESSION['ced_pro'];
			
				date_default_timezone_set("America/Bogota");
				
				$fec=date('Y/m/d', time());
				$hor=date('H:i', time());
	
			
				$obj_bd 	= new data();
				$campos 	= "ced_pro, lug_exp, fec_exp, fec_nac, gen, nom_pro, ape_pro, cor_pro, tip, sec, jef_dep, coo, usu, fec, hor, rec, pro, tip_doc, con_des_hum_adm, con_eco_adm, org_adm, coo_ser_soc"; 
				$valores	= "'$ced', '$lug_exp', '$fec_exp', '$fec_nac', '$gen', '$nom', '$ape','$ema', '$tip','$sec','$jef_dep', '$coo', '$usu', '$fec', '$hor','$rec','$pro','$tip_doc', '$con_des_hum_adm', '$con_eco_adm', '$org_adm', '$coo_ser_soc'"; 
				$obj_bd->bd_insertar("m02t",$campos,$valores);

				$texto='CREACIÓN DE MAESTRO. \\n \\n El maestro se ha agregado de forma satisfactoria';
			}
		}
		$cp=$ano.";";
		$obj_fun= new functions();
		print "<script>alert('".$texto."')</script>";
		$pag=$portal.'_maestros';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."&cp=$cp'</script>";		
	}

	function coordinacion_maestros_editar($portal)
	{
		$obj_fun= new functions();

		$var_cp=explode(";",$_REQUEST['c']);
		$cedenc=$var_cp[0];
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$ced=$obj_fun->decrypt($cedenc);
		$pag=$obj_fun->encrypt($portal."_maestros_formulario_guardar");

		$obj_bd = new data();

		$obj_bd->bd_consultar("Select * from m02t where (ced_pro='$ced')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$texto="
				<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
					<div id='encabezado'><h2>Modificar Maestro $ano</h2></div>
					<div id='formulario' style='width: 75%; display:inline-block;'>
						<input type='hidden' id='txtnue' name='txtnue' value='0'>
						<input type='hidden' id='txtano' name='txtano' value='$ano'>
						<ul>
							<li>
							    <label for='cbotip_doc'>Tipo de Documento:</label>";
							    
							    $texto.="
							    <select name='cbotip_doc' id='cbotip_doc' required>
									<option value=''>...</option>";
								$obj_bd2 = new data();
								$obj_bd2->bd_base_gen();
								$obj_bd2->bd_consultar("SELECT cod, des FROM m25t order by cod");				
								if ($obj_bd2->numregistros > 0){		
									$i=1;
									while ($i<=$obj_bd2->numregistros){
										$registro2 = $obj_bd2->bd_extraer();		  
										$cod=$registro2["cod"];
										$des=$registro2["des"];
										$texto.="<option value='$cod'";if($cod==$r['tip_doc']){$texto.=" selected";}$texto.=">$des</option>";
										$i=$i+1;
									}
								}
								$texto.="</select>
					        </li>
							<li>
								<label for='txtced'>Número de Documento:</label>
								<input type='text' id='txtced' name='txtced' placeholder='Número de Documento' value='{$r['ced_pro']}' readonly/>
							</li>
							<li>
								<label for='txtfec_exp'>Fecha de Expedición:</label>
								<input type='date' id='txtfec_exp' name='txtfec_exp' value='{$r['fec_exp']}' required/>
							</li>
							<li>
								<label for='txtlug_exp'>Lugar de Expedición:</label>
								<input type='text' id='txtlug_exp' name='txtlug_exp' placeholder='Ciudad' value='{$r['lug_exp']}' required/>
							</li>
							<li>
								<label for='txtape'>Apellidos:</label>
								<input type='text' id='txtape' name='txtape' placeholder='Apellidos' value='{$r['ape_pro']}' required/>
							</li>
							<li>
								<label for='txtnom'>Nombres:</label>
								<input type='text' id='txtnom' name='txtnom' placeholder='Nombres' value='{$r['nom_pro']}' required/>
							</li>
							<li>
								<label for='txtfec_nac'>Fecha de Nacimiento:</label>
								<input type='date' id='txtfec_nac' name='txtfec_nac' value='{$r['fec_nac']}' required/>
							</li>
							<li>
								<label for='cbogen'>Sexo:</label>
								<select name='cbogen' id='cbogen' required/>
									<option value='' selected>Seleccione ...</option>
									<option value='M'";if($r['gen']=='M'){$texto.=" selected";}$texto.=">Masculino</option>
									<option value='F'";if($r['gen']=='F'){$texto.=" selected";}$texto.=">Femenino</option>
								</select>
							</li>
							<li>
								<label for='txtema'>Email:</label>
								<input type='email' id='txtema' name='txtema' placeholder='usuario@".$this->dominio."' value='{$r['cor_pro']}' required autocomplete='off'/>
							</li>
							<li>
								<label for='cbotip'>Portal Permitido:</label>
								<select name='cbotip' id='cbotip' required/>
									<option value='0'";if($r['tip']=='0'){$texto.=" selected";}$texto.=">Maestro</option>
									<option value='1'";if($r['tip']=='1'){$texto.=" selected";}$texto.=">Coordinador de Sección</option>
									<option value='2'";if($r['tip']=='2'){$texto.=" selected";}$texto.=">Desarrollo Humano</option>
									<option value='3'";if($r['tip']=='3'){$texto.=" selected";}$texto.=">Pastoral</option>
									<option value='4'";if($r['tip']=='4'){$texto.=" selected";}$texto.=">Desarrollo Humano y Pastoral</option>
								</select>
							</li>";
			if($ano<=2017){
				$texto.="	<li>
								<label for='cbosec'>Sección:</label>
								<select name='cbosec' id='cbosec' required/>
									<option value='0'";if($r['sec']=='0'){$texto.=" selected";}$texto.=">J-2°</option>
									<option value='1'";if($r['sec']=='1'){$texto.=" selected";}$texto.=">3°-5°</option>
									<option value='2'";if($r['sec']=='2'){$texto.=" selected";}$texto.=">6°-8°</option>
									<option value='3'";if($r['sec']=='3'){$texto.=" selected";}$texto.=">9°-11°</option>									
								</select>
							</li>";
			}else{
				$texto.="	<li>
								<label for='cbosec'>Sección:</label>
								<select name='cbosec' id='cbosec' required/>
									<option value='0'";if($r['sec']=='0'){$texto.=" selected";}$texto.=">J-5°</option>
									<option value='1'";if($r['sec']=='1'){$texto.=" selected";}$texto.=">6°-11°</option>
									<option value='2'";if($r['sec']=='2'){$texto.=" selected";}$texto.=">J°-11°</option>									
								</select>
							</li>";
			}
			$texto.="		<li>
								<label for='chkcoo_are'>Coordinador de Área:</label>
								<input type='checkbox' id='chkcoo_are' name='chkcoo_are' value='1'";if($r['jef_dep']=='1'){$texto.=" checked";}$texto.="><label for='chkcoo_are' id='lblchkcoo_are'><span></span></label>
							</li>					
							<li>
								<label for='chkcoo_aca'>Coordinador Académico:</label>
								<input type='checkbox' id='chkcoo_aca' name='chkcoo_aca' value='1'";if($r['coo']=='1'){$texto.=" checked";}$texto.="><label for='chkcoo_aca' id='lblchkcoo_aca'><span></span></label>
							</li>
							<li>
								<label for='chkrec'>Rector(a) / Director(a):</label>
								<input type='checkbox' id='chkrec' name='chkrec' value='1'";if($r['rec']=='1'){$texto.=" checked";}$texto.="><label for='chkrec' id='lblchkrec'><span></span></label>
							</li>
							<li>
								<label for='chkpro'>Incluir en Protocolización:</label>
								<input type='checkbox' id='chkpro' name='chkpro' value='1'";if($r['pro']=='1'){$texto.=" checked";}$texto.="><label for='chkpro' id='lblchkpro'><span></span></label>
							</li>
						</ul>
					</div>
					<div id='foto_formulario'>
						<div id='foto' style='position:relative'>";
		$archivo="img/fotos_".$_SESSION['ie']."/".$r['ced_pro'].".JPG";
		if(!file_exists($archivo)){
			$archivo="img/fotos_".$_SESSION['ie']."/".$r['ced_pro'].".jpg";
			if(!file_exists($archivo)){
				$archivo="img/sin_foto.jpg";
			}
		}
		$texto.="		<img src='".$archivo."' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
						</div>
					</div>
					<div id='encabezado'><h2>Admisión de Estudiantes</h2></div>
					<div id='formulario'>
						<ul>
							<li>
								<label for='chkorg_adm'>Coordinador de Admisiones:</label>
								<input type='checkbox' id='chkorg_adm' name='chkorg_adm' value='1'";if($r['org_adm']=='1'){$texto.=" checked";}$texto.="><label for='chkorg_adm' id='lblchkorg_adm'><span></span></label>
							</li>
							<li>
								<label for='chkcon_des_hum_adm'>Emite Concepto Pedagógico:</label>
								<input type='checkbox' id='chkcon_des_hum_adm' name='chkcon_des_hum_adm' value='1'";if($r['con_des_hum_adm']=='1'){$texto.=" checked";}$texto.="><label for='chkcon_des_hum_adm' id='lblchkcon_des_hum_adm'><span></span></label>
							</li>
							<li>
								<label for='chkcon_eco_adm'>Emite Concepto Económico:</label>
								<input type='checkbox' id='chkcon_eco_adm' name='chkcon_eco_adm' value='1'";if($r['con_eco_adm']=='1'){$texto.=" checked";}$texto.="><label for='chkcon_eco_adm' id='lblchkcon_eco_adm'><span></span></label>
							</li>
						</ul>
					</div>
					<div id='encabezado'><h2>Servicio Social</h2></div>
					<div id='formulario'>
						<ul>
							<li>
								<label for='chkcoo_ser_soc'>Coordinador de Servicio Social:</label>
								<input type='checkbox' id='chkcoo_ser_soc' name='chkcoo_ser_soc' value='1'";if($r['coo_ser_soc']=='1'){$texto.=" checked";}$texto.="><label for='chkcoo_ser_soc' id='lblchkcoo_ser_soc'><span></span></label>
							</li>	
							<li><br></li>
							";
		if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')||($_SESSION['rec']=='1')||($_SESSION['categoria']=='Administrador')){
			$texto.="		<li>
								<button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
							</li>";
		}
		$texto.="		</ul>
					</div>
					
				</form>";
		}
		return $texto;	
	}

	function coordinacion_maestros_autorizar($portal)
	{
		$obj_fun= new functions();
		$var_cp=explode(";",$_REQUEST['c']);
		$cedenc=$var_cp[0];
		@session_start();
		$ano=$_SESSION['ano_lec'];
		
		$ced=$obj_fun->decrypt($cedenc);
		$pag=$obj_fun->encrypt($portal."_maestros_autorizar_guardar");
		$per_act=$this->buscar_periodo();

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m02t where (ced_pro='$ced')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$texto="
				<div id='encabezado'><h2>Autorizar Maestro $ano</h2></div>
				<div id='formulario'>
					<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
						<ul>
							<li>
								<label for='txtced'>Cédula:</label>
								<input type='text' id='txtced' name='txtced' placeholder='Cédula' value='{$r['ced_pro']}' readonly/>
							</li>
							<li>
								<label for='txtape'>Apellidos:</label>
								<input type='text' id='txtape' name='txtape' placeholder='Apellidos' value='{$r['ape_pro']}' readonly/>
							</li>
							<li>
								<label for='txtnom'>Nombres:</label>
								<input type='text' id='txtnom' name='txtnom' placeholder='Nombres' value='{$r['nom_pro']}' readonly/>
							</li>
							<li>
							  <label for='cboperiodo'>Período:</label>
							  <select name='cboperiodo' id='cboperiodo'>";
									for($i=1;$i<=$per_act;$i++){
										$texto.="<option value='".$i."'";if($i==$per_act){$texto.=" selected";}$texto.=">".$i."° período</option>";	
									}
								$texto.="
								</select>						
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

	function coordinacion_maestros_autorizar_guardar($portal)
	{	
		$ced	=trim($_POST['txtced']);
		$per	=trim($_POST['cboperiodo']);
		$obj_fun= new functions();
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$hor_mod_not=date("H:i",strtotime('+30 minute',strtotime($hor)));

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m02t where (ced_pro='$ced')");
		if ($obj_bd->numregistros > 0)
		{
			$obj_bd2 	= new data();
			$condicion 	= "ced_pro='$ced'"; 
			$valores	= "per_aut='{$obj_fun->encrypt($per)}',fec_mod_not='{$obj_fun->encrypt($fec)}', hor_mod_not='{$obj_fun->encrypt($hor_mod_not)}'"; 
			$obj_bd2->bd_modificar_cond("m02t",$valores,$condicion);
				$texto='AUTORIZACÍÓN DE MAESTRO. \\n \\n El maestro ha sido autorizado de forma satisfactoria';					
		}
		$obj_fun= new functions();
		print "<script>alert('".$texto."')</script>";
		$pag=$portal.'_maestros';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
	}

	function coordinacion_maestros_eliminar($portal)
	{
		$obj_fun= new functions();
		$var_cp=explode(";",$_REQUEST['c']);
		$cedenc=$var_cp[0];
		@session_start();

		$ced=$obj_fun->decrypt($cedenc);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m03t where (ced_pro='$ced')");
		if ($obj_bd->numregistros == 0){
			$obj_bd->bd_consultar("Select * from m04t where (ced_pro='$ced')");
			if ($obj_bd->numregistros == 0){
				$obj_bd->bd_consultar("Select * from m04t where (ced_pro2=$ced)");
				if ($obj_bd->numregistros == 0){
					$obj_bd->bd_consultar("Select * from m02t where (ced_pro='$ced')");
					if ($obj_bd->numregistros > 0){
						$r = $obj_bd->bd_extraer();
						$ced		=trim($r['ced_pro']);
						$lug_exp	=trim($r['lug_exp']);
						$ape		=trim($r['ape_pro']);
						$nom		=trim($r['nom_pro']);
						$fec_nac	=trim($r['fec_nac']);
						$gen		=trim($r['gen']);
						$cor		=trim($r['cor_pro']);
						$nom_usu	=trim($r['nom_usu']);
						$pas		=trim($r['pas']);
						$tip		=trim($r['tip']);
						$jef_dep	=trim($r['jef_dep']);
						$coo		=trim($r['coo']);
						$fec_reg	=trim($r['fec_reg']);
						$hor_reg	=trim($r['hor_reg']);
						$sec		=trim($r['sec']);
						$rec		=trim($r['rec']);
						$pro		=trim($r['pro']);
						$tip_doc	=trim($r['tip_doc']);

						$usu=$_SESSION['ced_pro'];
					
						date_default_timezone_set("America/Bogota");
						
						$fec=date('Y/m/d', time());
						$hor=date('H:i', time());

						$obj_bd 	= new data();
						$campos 	= "ced_pro, lug_exp, nom_pro, ape_pro, fec_nac, gen, cor_pro, nom_usu, pas, tip, jef_dep, coo, usu, fec, hor, fec_reg, hor_reg, sec, rec, pro, tip_doc";
						$valores	= "'$ced', '$lug_exp', '$nom', '$ape', '$fec_nac', '$gen', '$cor', '$nom_usu', '$pas', '$tip', '$jef_dep', '$coo', '$usu', '$fec', '$hor', '$fec_reg', '$hor_reg', '$sec', '$rec', '$pro', '$tip_doc'";
						$obj_bd->bd_insertar("m02t_eli",$campos,$valores);

						$obj_bd 	= new data();
						$condicion 	= "ced_pro='$ced'";
						$obj_bd->bd_eliminar("m02t",$condicion);

						$obj_fun= new functions();
						$texto='ELIMINACIÓN DE MAESTRO. \\n \\n El maestro se ha eliminado de forma satisfactoria';
						$pag=$portal.'_maestros';
						
						print "<script>alert('".$texto."')</script>";
						print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
					}
				}else{
					$r = $obj_bd->bd_extraer();
					$texto='ADVERTENCIA!!!. \\n \\n El maestro NO se ha eliminado porque es el SEGUNDO COORDINADOR DEL ÁREA : '.$r['des'].'\\n \\n Realice primero el cambio de maestro';
					$pag=$portal.'_maestros';
					
					print "<script>alert('".$texto."')</script>";
					print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
				}
			}else{
				$r = $obj_bd->bd_extraer();
				$texto='ADVERTENCIA!!!. \\n \\n El maestro NO se ha eliminado porque es COORDINADOR DEL ÁREA : '.$r['des'].'\\n \\n Realice primero el cambio de maestro';
				$pag=$portal.'_maestros';
				
				print "<script>alert('".$texto."')</script>";
				print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
			}
		}else{
			$r = $obj_bd->bd_extraer();

			$texto='ADVERTENCIA!!!. \\n \\n El maestro NO se ha eliminado porque es DIRECTOR DE CURSO del grupo '.$r['gru'].'\\n \\n Realice primero el cambio de maestro';
			$pag=$portal.'_maestros';
			
			print "<script>alert('".$texto."')</script>";
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
		}
	}

	function coordinacion_maestros_contrato($portal)
	{
		$obj_fun= new functions();
		$var_cp=explode(";",$_REQUEST['c']);
		$cedenc=$var_cp[0];
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ini_con=date("Y-m-d",strtotime($ano."/01/01"));
		$fin_con=date("Y-m-d",strtotime($ano."/12/31"));

		$ced=$obj_fun->decrypt($cedenc);
		$pag=$obj_fun->encrypt($portal."_maestros_contrato_guardar");

		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd3 = new data ();

		$obj_bd->bd_consultar("Select * from m02t where (ced_pro='$ced')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			
			$obj_bd1->bd_consultar("Select * from m20t where (ced_pro='$ced')");
			if ($obj_bd1->numregistros > 0)
			{
				$r1 = $obj_bd1->bd_extraer();
				$fec_ing=$r1['fec_ing'];
				$ini_con=$r1['ini_con'];
				$fin_con=$r1['fin_con'];
				$dec_esc=$r1['dec_esc'];
				$niv_max_esc=$r1['niv_max_esc'];
				$for_con=$r1['for_con'];
				$tip_per=$r1['tip_per'];
			}
			$texto="<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
					<div id='encabezado'><h2>Contrato Maestro $ano</h2></div>
					<div id='formulario' style='width: 75%; display:inline-block;'>
						<ul>
							<li>
								<label for='txtced'>Cédula:</label>
								<input type='text' id='txtced' name='txtced' placeholder='Cédula' value='{$r['ced_pro']}' readonly/>
							</li>
							<li>
								<label for='txtape'>Apellidos:</label>
								<input type='text' id='txtape' name='txtape' placeholder='Apellidos' value='{$r['ape_pro']}' readonly/>
							</li>
							<li>
								<label for='txtnom'>Nombres:</label>
								<input type='text' id='txtnom' name='txtnom' placeholder='Nombres' value='{$r['nom_pro']}' readonly/>
							</li>
							<li>
								<label for='cboniv'>Nivel:</label>
								<input type='text' id='cboniv' name='cboniv' value='{$r1['niv']}' required/>
							</li>
							<li>
								<label for='txtfec_ing'>Fecha de Ingreso:</label>
								<input type='date' id='txtfec_ing' name='txtfec_ing' value='{$fec_ing}' required/>
							</li>
							<li>
								<label for='txtini_con'>Fecha de Inicio de Contrato:</label>
								<input type='date' id='txtini_con' name='txtini_con' value='{$ini_con}' required/>
							</li>
							<li>
								<label for='txtfin_con'>Fecha de Finalización de Contrato:</label>
								<input type='date' id='txtfin_con' name='txtfin_con' value='{$fin_con}' required/>
							</li>
							<li>
								<label for='txtesc'>Escalafón:</label>
								<input type='text' id='txtesc' name='txtesc' value='{$r1['esc']}'/>
							</li>
							<li>
								<label for='txtdec_esc'>Decreto:</label>
								<select id='txtdec_esc' name='txtdec_esc' required>
									  <option value='0'";if($dec_esc=="0"){$texto.=" selected";}$texto.=">No Aplica</option>
									  <option value='1'";if($dec_esc=="1"){$texto.=" selected";}$texto.=">Decreto Ley 2277 de 1979</option>
									  <option value='2'";if($dec_esc=="2"){$texto.=" selected";}$texto.=">Decreto 1278 de 2002</option>
									  <option value='3'";if($dec_esc=="3"){$texto.=" selected";}$texto.=">Decreto 804 de 1995</option>
								</select>
							</li>
							<li>
								<label for='txtniv_max_esc'>Nivel Máximo de Escolaridad:</label>
								<select id='txtniv_max_esc' name='txtniv_max_esc' required>
									<option value='Sin titulación o acreditación educativa'";if($niv_max_esc=="Sin titulación o acreditación educativa"){$texto.=" selected";}$texto.=">Sin titulación o acreditación educativa</option>
									<option value='Bachillerato Académico'";if($niv_max_esc=="Bachillerato Académico"){$texto.=" selected";}$texto.=">Bachillerato Académico</option>
									<option value='Bachillerato Pedagógico'";if($niv_max_esc=="Bachillerato Pedagógico"){$texto.=" selected";}$texto.=">Bachillerato Pedagógico</option>
									<option value='Bachillerato Técnico'";if($niv_max_esc=="Bachillerato Técnico"){$texto.=" selected";}$texto.=">Bachillerato Técnico</option>
									<option value='Normalista superior'";if($niv_max_esc=="Normalista superior"){$texto.=" selected";}$texto.=">Normalista superior</option>
									<option value='Etnoeducador'";if($niv_max_esc=="Etnoeducador"){$texto.=" selected";}$texto.=">Etnoeducador</option>
									<option value='Perito experto o técnico en educación'";if($niv_max_esc=="Perito experto o técnico en educación"){$texto.=" selected";}$texto.=">Perito experto o técnico en educación</option>
									<option value='Tecnólogo en educación'";if($niv_max_esc=="Tecnólogo en educación"){$texto.=" selected";}$texto.=">Tecnólogo en educación</option>
									<option value='Licenciado'";if($niv_max_esc=="Licenciado"){$texto.=" selected";}$texto.=">Licenciado</option>
									<option value='Profesional diferente a licenciado'";if($niv_max_esc=="Profesional diferente a licenciado"){$texto.=" selected";}$texto.=">Profesional diferente a licenciado</option>
									<option value='Posgrado en educación o programa pedagógico'";if($niv_max_esc=="Posgrado en educación o programa pedagógico"){$texto.=" selected";}$texto.=">Posgrado en educación o programa pedagógico</option>
									<option value='Posgrado en programa no pedagógico'";if($niv_max_esc=="Posgrado en programa no pedagógico"){$texto.=" selected";}$texto.=">Posgrado en programa no pedagógico</option>
									
								</select>
							</li>
							<li>
								<label for='txtesp'>Especialidad:</label>
								<input type='text' id='txtesp' name='txtesp' value='{$r1['esp']}' required/>
							</li>
							<li>
								<label for='txtcar'>Cargo:</label>
								<select id='txtcar' name='txtcar' onChange='Agregar_opcion_select(this.id)' required>
									  <option value=''>Seleccione una opción</option>
									  <option value='-'>Agregar ...</option>";
							
							$obj_bd3->bd_consultar("SELECT car FROM m20t group by car order by car");				
							if ($obj_bd3->numregistros > 0){	
								$j=0;
								while ($j<$obj_bd3->numregistros){
									$registro3 = $obj_bd3->bd_extraer();		  
									$car=trim($registro3["car"]);
									$texto.="<option value='$car'";if($car==$r1['car']){$texto.=" selected";}$texto.=">$car</option>";
									$j++;
								}
							}
							$texto.="</select>
							</li>
							<li>
								<label for='txtfor_con'>Forma de Contrato:</label>
								<select id='txtfor_con' name='txtfor_con' required>
									  <option value='Medio Tiempo'";if($for_con=="Medio Tiempo"){$texto.=" selected";}$texto.=">Medio Tiempo</option>
									  <option value='Tiempo Completo'";if($for_con=="Tiempo Completo"){$texto.=" selected";}$texto.=">Tiempo Completo</option>
									  <option value='Tiempo Parcial'";if($for_con=="Tiempo Parcial"){$texto.=" selected";}$texto.=">Tiempo Parcial</option>
								</select>
							</li>
							<li>
								<label for='txttip_per'>Tipo de Personal:</label>
								<select id='txttip_per' name='txttip_per' required>
									  <option value='0'";if($tip_per=="0"){$texto.=" selected";}$texto.=">Docentes de aula</option>
									  <option value='1'";if($tip_per=="1"){$texto.=" selected";}$texto.=">Directivo docente (rector(a) y coordinadores acad&eacute;micos, disciplinarios, etc.)</option>
									  <option value='2'";if($tip_per=="2"){$texto.=" selected";}$texto.=">Personal de apoyo en aula (No docente)</option>
									  <option value='3'";if($tip_per=="3"){$texto.=" selected";}$texto.=">Docentes l&iacute;deres de apoyo (apoyo para la formaci&oacute;n integral de los estudiantes)</option>
									  <option value='4'";if($tip_per=="4"){$texto.=" selected";}$texto.=">Docentes con labores administrativas (Sin asignaci&oacute;n o carga acad&eacute;mica)</option>
								</select>
							</li>
							<li>
								<label for='txtdir'>Dirección:</label>
								<input type='text' id='txtdir' name='txtdir' value='{$r1['dir']}' required/>
							</li>
							<li>
								<label for='txttel'>Teléfono:</label>
								<input type='text' id='txttel' name='txttel' value='{$r1['tel']}' required/>
							</li>
							<li>
								<label for='txtcel'>Celular:</label>
								<input type='text' id='txtcel' name='txtcel' value='{$r1['cel']}' required/>
							</li>
							<li><br></li>
							<div id='encabezado'><h2>Contacto en caso de emergencia</h2></div>
							<li>
								<label for='txtcon_adi'>Nombre:</label>
								<input type='text' id='txtcon_adi' name='txtcon_adi' value='{$r1['nom_con_eme']}' onBlur='validar_parentesco_con_adi(this.id,&quot;1&quot;)'/>
							</li>
							<li>
								<label for='txttel_con_adi'>Teléfono:</label>
								<input type='text' id='txttel_con_adi' name='txttel_con_adi' value='{$r1['tel_con_eme']}' ";if($r1['nom_con_eme']!=""){$texto.=" required";}$texto.="/>
							</li>
							<li>
							    <label for='txtpar_con_adi'>Parentesco:</label>
								    <select name='txtpar_con_adi' id='txtpar_con_adi' onChange='validar_otro_parentesco_con_adi(this.id,&quot;$requerido&quot;)'";if($r1['nom_con_eme']!=""){$texto.=" required";}$texto.=">
										<option value=''>...</option>";
									$obj_bd2 = new data();
									$obj_bd2->bd_base_gen();
									$obj_bd2->bd_consultar("SELECT des FROM c61t order by id");				
									if ($obj_bd2->numregistros > 0){		
										$i=1;
										while ($i<=$obj_bd2->numregistros){
											$registro2 = $obj_bd2->bd_extraer();		  
											$des=$registro2["des"];
											$texto.="<option value='$des'";if($des==$r1['par_con_eme']){$texto.=" selected";}$texto.=">$des</option>";
											$i=$i+1;
										}
									}
							$texto.="</select>
					        </li>";
		if($r1['par_con_eme']=='Otro'){
			$texto.="		<li id='liotr_par_con_adi' style='display: block;'>";
		}else{
			$texto.="		<li id='liotr_par_con_adi' style='display: none;'>";
		}
		$texto.="				<label for='txtotr_par_con_adi' style='text-align: right;'>Cual?</label>
						        <input type='text' id='txtotr_par_con_adi' name='txtotr_par_con_adi' value='{$r1['otr_par_con_eme']}' ";if($r1['par_con_eme']=='Otro'){$texto.=" ".$requerido;}$texto.="/>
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
					</div>
					<div id='foto_formulario'>
						<div id='foto' style='position:relative'>";
		$archivo="img/fotos_".$_SESSION['ie']."/".$r['ced_pro'].".JPG";
		if(!file_exists($archivo)){
			$archivo="img/fotos_".$_SESSION['ie']."/".$r['ced_pro'].".jpg";
			if(!file_exists($archivo)){
				$archivo="img/sin_foto.jpg";
			}
		}
		$texto.="			<img src='".$archivo."' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
						</div>
					</div>
					<div id='encabezado'><h2>Estudios Realizados</h2></div>
					<div id='listado' style='width:95%;'>
						<ul>
							<li>
								<div id='col0' style='width:15%'><h4>Tipo</h4></div>
								<div id='col1' style='width:45%'><h4>Estudio</h4></div>
								<div id='col2' style='width:35%'><h4>Institución</h4></div>
							</li>
						</ul>
					</div>
					<div id='formulario' style='width:95%;'>
						<ul id='detalle1'>";
					$i=0;
				    $obj_bd2 = new data ();
					$obj_bd2->bd_consultar("SELECT * FROM m21t where (ced_pro='$ced') order by tip, id");				
					if ($obj_bd2->numregistros > 0){
						
						while ($i<$obj_bd2->numregistros){
							$registro2 = $obj_bd2->bd_extraer();		  
							$tip=trim($registro2["tip"]);
							$est=$registro2["est"];
							$dur=$registro2["dur"];
							$fec=$registro2["fec"];
							$ins=$registro2["ins"];

							$texto.="
							<li>
								<select style='width: 15%;' id='txttip".$i."' name='txttip".$i."' onChange='Agregar_opcion_select(this.id)' required>
									  <option value=''>Seleccione una opción</option>
									  <option value='-'>Agregar ...</option>";
							$obj_bd3 = new data ();
							$obj_bd3->bd_consultar("SELECT tip FROM m21t group by tip order by tip");				
							if ($obj_bd3->numregistros > 0){	
								$j=0;
								while ($j<$obj_bd3->numregistros){
									$registro3 = $obj_bd3->bd_extraer();		  
									$tipo=trim($registro3["tip"]);
									$texto.="<option value='$tipo'";if($tipo==$tip){$texto.=" selected";}$texto.=">$tipo</option>";
									$j++;
								}
							}
							$texto.="</select>
						        <input style='width: 45%;' type='text' id='txtest".$i."' name='txtest".$i."' value='{$est}'/>
						        <input style='width: 35%;' type='text' id='txtins".$i."' name='txtins".$i."' value='{$ins}'/>
						     </li>";
						   	
							$i++;
						}
						
					}
					$texto.="<input id='txtcon' name='txtcon' type='hidden' value='$i'/>";
					$obj_bd3 = new data ();
					$obj_bd3->bd_consultar("SELECT tip FROM m21t group by tip order by tip");				
					if ($obj_bd3->numregistros > 0){
						$mat_tip="";		
						$j=1;
						while ($j<=$obj_bd3->numregistros){
							$registro3 = $obj_bd3->bd_extraer();		  
							$tipo=trim($registro3["tip"]);
							$mat_tip.=$tipo.";";
							$j++;
						}
					}
					$texto.="
						</ul>
						<br>";
		if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')){
			$texto.="		
						<button type='button' class='bot_for' name = 'agregar' onclick='estudio_crear(&quot;$mat_tip&quot;)'><i class='fa fa-plus fa-fw'></i> Estudio</button>";
		}
		$texto.="	</div>
				</form>	
			";
		}
		return $texto;	
	}

	function coordinacion_maestros_contrato_guardar($portal)
	{	
		$ced	=trim($_POST['txtced']);
		$niv	=trim($_POST['cboniv']);
		$fec_ing=trim($_POST['txtfec_ing']);
		$ini_con=trim($_POST['txtini_con']);
		$fin_con=trim($_POST['txtfin_con']);
		$esc	=trim($_POST['txtesc']);
		$esp	=trim($_POST['txtesp']);
		$dir	=trim($_POST['txtdir']);
		$tel	=trim($_POST['txttel']);
		$cel	=trim($_POST['txtcel']);
		$car	=trim($_POST['txtcar']);
		$for_con=trim($_POST['txtfor_con']);
		$dec_esc=trim($_POST['txtdec_esc']);
		$niv_max_esc=trim($_POST['txtniv_max_esc']);
		$tip_per=trim($_POST['txttip_per']);
		$nom_con_eme=trim($_POST['txtcon_adi']);
		$tel_con_eme=trim($_POST['txttel_con_adi']);
		$par_con_eme=trim($_POST['txtpar_con_adi']);
		$otr_par_con_eme=trim($_POST['txtotr_par_con_adi']);
		if($nom_con_eme==""){
			$par_con_eme="";
			$otr_par_con_eme="";
		}else{
			if($par_con_eme!="Otro"){
				$otr_par_con_eme="";	
			}
		}

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m20t where (ced_pro='$ced')");
		if ($obj_bd->numregistros > 0)
		{
			$obj_bd2 	= new data();
			$condicion 	= "ced_pro='$ced'"; 
			$valores	= "niv='$niv', ini_con='$ini_con',fin_con='$fin_con', esc='$esc', esp='$esp', dir='$dir', tel='$tel', cel='$cel', car='$car', for_con='$for_con', fec_ing='$fec_ing', dec_esc='$dec_esc', niv_max_esc='$niv_max_esc', tip_per='$tip_per', nom_con_eme='$nom_con_eme', tel_con_eme='$tel_con_eme', par_con_eme='$par_con_eme', otr_par_con_eme='$otr_par_con_eme'"; 
			$obj_bd2->bd_modificar_cond("m20t",$valores,$condicion);

			$condicion="(ced_pro='".$ced."')";
			$obj_bd2 = new data ();
			$obj_bd2->bd_eliminar_cond('m21t', $condicion);

			$can=$_POST["txtcon"];
			for($i=0;$i<$can;$i++){
				$tip=trim($_POST['txttip'.$i]);
				if($tip!=""){
					$est=trim($_POST['txtest'.$i]);
					$ins=trim($_POST['txtins'.$i]);

					$obj_bd2 = new data ();
					$campos="ced_pro, tip, est, ins";
					$valores="'$ced', '$tip', '$est', '$ins'";
					$obj_bd2->bd_insertar('m21t',$campos,$valores);
				}
			}

			$texto='MODIFICACIÓN DE CONTRATO. \\n \\n Los datos del maestro se han modificado de forma satisfactoria';
		}else{	
			$obj_bd 	= new data();
			$campos 	= "ced_pro, niv, ini_con, fin_con, esc, esp, dir, tel, cel, car, for_con, fec_ing, dec_esc, niv_max_esc, tip_per, nom_con_eme, tel_con_eme, par_con_eme"; 
			$valores	= "'$ced', '$niv', '$ini_con', '$fin_con', '$esc', '$esp', '$dir', '$tel', '$cel', '$car', '$for_con', '$fec_ing', '$dec_esc', '$niv_max_esc', '$tip_per','$nom_con_eme','$tel_con_eme','$par_con_eme'"; 
			$obj_bd->bd_insertar("m20t",$campos,$valores);

			$can=$_POST["txtcon"];
			for($i=0;$i<$can;$i++){
				$tip=trim($_POST['txttip'.$i]);
				if($tip!=""){
					$est=trim($_POST['txtest'.$i]);
					$ins=trim($_POST['txtins'.$i]);

					$obj_bd2 = new data ();
					$campos="ced_pro, tip, est, ins";
					$valores="'$ced', '$tip', '$est', '$ins'";
					$obj_bd2->bd_insertar('m21t',$campos,$valores);
				}
			}

			$texto='CONTRATO DE MAESTRO. \\n \\n Datos del contrato del maestro se han agregado de forma satisfactoria';
		}
		
		$obj_fun= new functions();
		print "<script>alert('".$texto."')</script>";
		$pag=$portal.'_maestros';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
	}

	function coordinacion_maestros_asignar_matriculas($portal)
	{
		$obj_fun= new functions();
		$var_cp=explode(";",$_REQUEST['c']);
		$cedenc=$var_cp[0];
		
		@session_start();

		$ced=$obj_fun->decrypt($cedenc);
		$pag=$obj_fun->encrypt($portal."_maestros_asignar_matriculas_guardar");
		$pag1=$obj_fun->encrypt($portal."_maestros_asignar_matriculas_desvincular");

		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd3 = new data ();
		$obj_bd4 = new data ();
		$obj_bd4->bd_base_gen();

		$obj_bd->bd_consultar("Select * from m02t where (ced_pro='$ced')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			
			$obj_bd1->bd_consultar("Select * from v64t where (ced_pro='$ced')");
			if ($obj_bd1->numregistros > 0)
			{
				$r1 = $obj_bd1->bd_extraer();
				$sec=$r1['sec'];
				$gra=$r1['gra'];
				$nue=$r1['nue'];
			}
			$texto="<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
					<div id='encabezado'><h2>Asignar Maestro a Matrículas $ano</h2></div>
					<div id='formulario' style='width: 75%; display:inline-block;'>
						<ul>
							<li>
								<label for='txtced'>Cédula:</label>
								<input type='text' id='txtced' name='txtced' placeholder='Cédula' value='{$r['ced_pro']}' readonly/>
							</li>
							<li>
								<label for='txtape'>Apellidos:</label>
								<input type='text' id='txtape' name='txtape' placeholder='Apellidos' value='{$r['ape_pro']}' readonly/>
							</li>
							<li>
								<label for='txtnom'>Nombres:</label>
								<input type='text' id='txtnom' name='txtnom' placeholder='Nombres' value='{$r['nom_pro']}' readonly/>
							</li>
							<li>
								<label for='cbosec'>Sección a Matricular:</label>
								<select name='cbosec' id='cbosec' onChange='cambiarNivelesAsignarMaestros(this.id)' required/>
									<option value='' selected>Seleccione una sección ...</option>
									<option value='0' ";if($r1['sec']=='0'){$texto.="selected";}$texto.=">Preescolar</option>
									<option value='1' ";if($r1['sec']=='1'){$texto.="selected";}$texto.=">Preescolar-5°</option>
									<option value='2' ";if($r1['sec']=='2'){$texto.="selected";}$texto.=">1°-5°</option>
									<option value='3' ";if($r1['sec']=='3'){$texto.="selected";}$texto.=">6°-11°</option>
									<option value='4' ";if($r1['sec']=='4'){$texto.="selected";}$texto.=">1°-11°</option>
									<option value='5' ";if($r1['sec']=='5'){$texto.="selected";}$texto.=">Preescolar-11°</option>
									<option value='6' ";if($r1['sec']=='6'){$texto.="selected";}$texto.=">Preescolar-2°</option>
									<option value='7' ";if($r1['sec']=='7'){$texto.="selected";}$texto.=">3°-5°</option>										
									<option value='8' ";if($r1['sec']=='8'){$texto.="selected";}$texto.=">6°-8°</option>
									<option value='9' ";if($r1['sec']=='9'){$texto.="selected";}$texto.=">9-11°</option>
								</select>
							</li>
							<li>
								<label for='cboniv'>Nivel a Matricular:</label>
								<select name='cboniv' id='cboniv' onChange='cambiarGruposAsignarMaestros(this.id)' required/>";
			switch ($r1['sec']) {
				case '0':
					$sql_niv = "Select * from m27t where val<=0 order by val";
					break;
				case '1':
					$sql_niv = "Select * from m27t where val<=5 order by val";
					break;
				case '2':
					$sql_niv = "Select * from m27t where (val>=1) and (val<=5) order by val";
					break;
				case '3':
					$sql_niv = "Select * from m27t where (val>=6) and (val<=11) order by val";
					break;
				case '4':
					$sql_niv = "Select * from m27t where (val>=1) and (val<=11) order by val";
					break;
				case '5':
					$sql_niv = "Select * from m27t where val<=11 order by val";
					break;
				case '6':
					$sql_niv = "Select * from m27t where val<=2 order by val";
					break;
				case '7':
					$sql_niv = "Select * from m27t where (val>=3) and (val<=5) order by val";
					break;
				case '8':
					$sql_niv = "Select * from m27t where (val>=6) and (val<=8) order by val";
					break;
				case '9':
					$sql_niv = "Select * from m27t where (val>=9) and (val<=11) order by val";
					break;
				
			}
			if(isset($r1['sec'])&&($r1['sec']!="")){
				$obj_bd4->bd_consultar($sql_niv,"no");
				if($obj_bd4->numregistros>0){
					$i_niv=0;
					$texto.="		<option value='' selected>Seleccione un nivel ...</option>
									<option value='-99' ";if($r1['niv']=='-99'){$texto.="selected";}$texto.=">Todos</option>";
					while ($i_niv<$obj_bd4->numregistros) {
						$reg_niv = $obj_bd4->bd_extraer();

						$texto.="	<option value='".$reg_niv['val']."' ";if($r1['niv']==$reg_niv['val']){$texto.="selected";}$texto.=">".$reg_niv['des']."</option>";

						$i_niv++;
					}

				}
			}else{
				$texto.="			<option value='' selected>Seleccione una sección ...</option>";
			}					
			$texto.="			</select>
							</li>
							<li>
								<label for='cbogru'>Grupo a Matricular:</label>
								<select name='cbogru' id='cbogru' required/>";
			if(isset($r1['niv'])&&($r1['niv']!="")){
				if($r1['niv']=="-99"){
					$texto.="			<option value='-99' selected>Todos</option>";
				}else{
					switch ($r1['niv']) {
						case '-99':
							switch ($r1['sec']) {
								case '0':
									$sql_gru = "Select * from m03t where niv<=0 order by CAST(niv AS SIGNED), gru";
									break;
								case '1':
									$sql_gru = "Select * from m03t where niv<=5 order by CAST(niv AS SIGNED), gru";
									break;
								case '2':
									$sql_gru = "Select * from m03t where (niv>=1) and (niv<=5) order by CAST(niv AS SIGNED), gru";
									break;
								case '3':
									$sql_gru = "Select * from m03t where (niv>=6) and (niv<=11) order by CAST(niv AS SIGNED), gru";
									break;
								case '4':
									$sql_gru = "Select * from m03t where (niv>=1) and (niv<=11) order by CAST(niv AS SIGNED), gru";
									break;
								case '5':
									$sql_gru = "Select * from m03t where niv<=11 order by CAST(niv AS SIGNED), gru";
									break;
								case '6':
									$sql_gru = "Select * from m03t where niv<=2 order by CAST(niv AS SIGNED), gru";
									break;
								case '7':
									$sql_gru = "Select * from m03t where (niv>=3) and (niv<=5) order by CAST(niv AS SIGNED), gru";
									break;
								case '8':
									$sql_gru = "Select * from m03t where (niv>=6) and (niv<=8) order by CAST(niv AS SIGNED), gru";
									break;
								case '9':
									$sql_gru = "Select * from m03t where (niv>=9) and (niv<=11) order by CAST(niv AS SIGNED), gru";
									break;
							}
							break;
						default:
							$sql_gru = "Select * from m03t where niv='".$r1['niv']."' order by CAST(niv AS SIGNED), gru";
							break;
						
					}
					
					$obj_bd->bd_consultar($sql_gru,"no");
					if($obj_bd->numregistros>0){
						$i_gru=0;
						$texto.="		<option value='' selected>Seleccione un grupo ...</option>
										<option value='-99' ";if($r1['gru']=='-99'){$texto.="selected";}$texto.=">Todos</option>";
						while ($i_gru<$obj_bd->numregistros) {
							$reg_gru = $obj_bd->bd_extraer();

							$texto.="	<option value='".$reg_gru['gru']."' ";if($r1['gru']==$reg_gru['gru']){$texto.="selected";}$texto.=">".$reg_gru['gru']."</option>";

							$i_gru++;
						}

					}
				}
			}else{
				$texto.="			<option value='' selected>Seleccione una sección ...</option>";
			}					
			$texto.="			</select>
							</li>
							<li>
								<label for='chknue'>Matricular Nuevos:</label>
								<input type='checkbox' id='chknue' name='chknue' value='1'";if($r1['nue']=='1'){$texto.=" checked";}$texto.="><label for='chknue' id='lblchknue'><span></span></label>
							</li>
							<li>
								<label for='cbotip'>Tipo:</label>
								<select name='cbotip' id='cbotip' required/>
									<option value='0' ";if($r1['tip']=='0'){$texto.="selected";}$texto.=">Solo Presencial</option>
									<option value='1' ";if($r1['tip']=='1'){$texto.="selected";}$texto.=">Solo Virtual</option>
									<option value='2' ";if($r1['tip']=='2'){$texto.="selected";}$texto.=">Ambos</option>
								</select>
							</li>
							<li><br></li>";
		if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')||($_SESSION['rec']=='1')||($_SESSION['categoria']=='Administrador')){
			$texto.="		<li>	
								<button type='submit' class='bot_for'><i class='fas fa-save'></i> Asignar Maestro</button>";
			if(!empty($r1)){
				$texto.="		<button type='button' class='bot_for' style='float: right;' onclick='desvincular_matrículas(&quot;$pag1&quot;)'><i class='fas fa-close'></i> Desvincular de Matrículas</button>";
			}
			$texto.="		</li>";
		}
		$texto.="		
						</ul>
					</div>
				</form>	
			";
		}
		return $texto;	
	}

	function coordinacion_maestros_asignar_matriculas_guardar($portal)
	{	
		date_default_timezone_set("America/Bogota");
		
		$fec=date('Y/m/d H:i', time());

		@session_start();
		$nom_usu = $_SESSION['nom_usu'];

		$ced	=trim($_POST['txtced']);
		$sec	=trim($_POST['cbosec']);
		$niv	=trim($_POST['cboniv']);
		$gru	=trim($_POST['cbogru']);
		$nue	=trim($_POST['chknue']);
		$tip	=trim($_POST['cbotip']);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from v64t where (ced_pro='$ced')","no");
		if ($obj_bd->numregistros > 0)
		{
			$obj_bd2 	= new data();
			$condicion 	= "ced_pro='$ced'"; 
			$valores	= "sec='$sec', niv='$niv', gru='$gru', nue='$nue', tip='$tip', fec_cre='$fec', usu_cre='$nom_usu'"; 
			$obj_bd2->bd_modificar_cond("v64t",$valores,$condicion);

			$texto='ASIGNACIÓN A MATRÍCULAS. \\n \\n El maestro ha sido asignado satisfactoriamente.';
		}else{	
			$obj_bd2 	= new data();
			$campos 	= "ced_pro, sec, niv, gru, nue, tip, fec_cre, usu_cre"; 
			$valores	= "'$ced', '$sec', '$niv', '$gru', '$nue', '$tip', '$fec', '$nom_usu'"; 
			$obj_bd2->bd_insertar("v64t",$campos,$valores,"no");			

			$texto='ASIGNACIÓN A MATRÍCULAS. \\n \\n El maestro ha sido asignado satisfactoriamente.';
		}

		$obj_fun= new functions();
		print "<script>alert('".$texto."')</script>";
		$pag=$portal.'_maestros';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
	}

	function coordinacion_maestros_asignar_matriculas_desvincular($portal)
	{	
		date_default_timezone_set("America/Bogota");
		
		$fec=date('Y/m/d H:i', time());

		@session_start();
		$nom_usu = $_SESSION['nom_usu'];

		$ced	=trim($_REQUEST['ced']);
		$sec	=trim($_POST['cbosec']);
		$nue	=trim($_POST['chknue']);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from v64t where (ced_pro='$ced')");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();

			$campos 	= "ced_pro, sec, niv, gru, nue, tip, fec_cre, usu_cre"; 
			$valores	= "'$ced', '{$registro['sec']}', '{$registro['niv']}', '{$registro['gru']}', '{$registro['nue']}', '{$registro['tip']}', '$fec', '$nom_usu'"; 
			$obj_bd->bd_insertar("v64t_eli",$campos,$valores,"no");

			$condicion 	= "ced_pro='$ced'"; 
			$obj_bd->bd_eliminar_cond("v64t",$condicion,"no");

			$texto='DESVINCULACIÓN DE MATRÍCULAS. \\n \\n El maestro ha sido desvinculado satisfactoriamente.';
		}
		
		$obj_fun= new functions();
		print "<script>alert('".$texto."')</script>";
		$pag=$portal.'_maestros';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
	}

	function coordinacion_maestros_carpeta(){
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("coordinacion_maestros");

		

		$ced=$obj_fun->decrypt($_REQUEST['c']);
		$obj_bd = new data();
		$obj_bd1 = new data();
		
		$obj_bd1->bd_base_gen();

		$texto="
			<div id='encabezado'><h2>Carpeta Virtual del Personal Pedagógico</h2></div>";

		$obj_bd->bd_consultar("Select * from m02t where (ced_pro=".$ced.")");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$ape1=$registro["ape_pro"];
			$nom1=$registro["nom_pro"];
			$cor_pro=$registro["cor_pro"];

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
						<li style='display: inline-block; width: 22%'>
							<label>Cédula:</label>
							<input type='text' readonly value='$ced'>
						</li>
						<li style='display: inline-block; width: 42%'>
							<label>Nombre:</label>
							<input type='text' readonly value='".$ape1." ".$nom1."'>
						</li>
						<li style='display: inline-block; width: 32%'>
							<label>Correo:</label>
							<input type='text' readonly value='$cor_pro'>
						</li>
					</ul>
				</div>";

			$texto.="
				<div style='vertical-align: top;'>
					<div class='contenedor_carpetas' style='display:inline-block;'>";

			$directorio = str_replace(
			    ['á', 'é', 'í', 'ó', 'ú', 'ñ','Á', 'É', 'Í', 'Ó', 'Ú', 'Ñ', ' '],
			    ['a', 'e', 'i', 'o', 'u', 'n','A', 'E', 'I', 'O', 'U', 'N', '_'],
			    $ced
			);		
			$carpeta = "uploads/".$_SESSION['ie'];
			if(!file_exists($carpeta)){
				mkdir($carpeta);
			}

			$carpeta = "uploads/".$_SESSION['ie']."/pedagogico";
			if(!file_exists($carpeta)){
				mkdir($carpeta);
			}

			$carpeta1 = "uploads/".$_SESSION['ie']."/pedagogico/".$ced;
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
								title='Agregar una Carpeta a ".$carpeta."'>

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
								        <input type='file' name='txtnom_arc_car[]' id='txtnom_arc_car' accept='image/*,.pdf' multiple required>
								    </li>
									<li>
										<button type='button' class='bot_for' id='anterior' onclick='ocultar_modal(&quot;contenedor_car_archivo&quot;)'><i class='fas fa-times-circle'></i> Cancelar</button>
										<button type='button' class='bot_for'onclick='SubirArchivoCarpeta()'><i class='fas fa-save'></i> Enviar</button>
									</li>
									<li>
										<div id='contenedor_progreso' class='progreso-contenedor'>
											<div id='barra_progreso' class='progreso-barra'>
												<span id='texto_progreso'>0%</span>
											</div>
										</div>
									</li>
								</ul>
							</form>
						</div>
					</div>
				</div>";
		}

		return $texto;
	}

	function coordinacion_maestros_papelera($portal)
	{
		$ced=$_POST['txtbus'];
		@session_start();
		$tip=$_SESSION['tip'];
		$ano=$_SESSION['ano_lec'];

		if(isset($_REQUEST['l'])){$letra=$_REQUEST['l'];}
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt($portal.'_maestros_papelera');

		$texto="<div id='superior_lista'>";
		$texto.="	
					<div id='buscar'>
						<form name='frmbuscar' id='frmbuscar' method='post' action='page.php?p=$pag'>
							<Button type='Submit' class='bot_for'>Buscar Cédula</button>
							<input type='text' id='txtbus' name='txtbus' placeholder='ced' required autocomplete='on'/>
						</form>
					</div>
				</div>";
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
				$texto.="<div id='encabezado_lista'><h2>Personal Pedagógico Eliminado $ano</h2></div>";
			}
			else
			{
				$texto.="<div id='encabezado_lista'><h2>Personal Pedagógico Eliminado Filtrado por $letra $ano</h2></div>";
			}
		}else{
			$texto.="<div id='encabezado_lista'><h2>Personal Pedagógico Eliminado Filtrado por $ced $ano</h2></div>";
		}
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		if($ced==""){
			$obj_bd->bd_consultar("Select * from m02t_eli where (ape_pro like '".$letra."%') order by ape_pro");
		}else{
			$obj_bd->bd_consultar("Select * from m02t_eli where (ced_pro like '".$ced."%') order by ced_pro");
		}
		
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:27%'><h4>Cédula</h4></div>
						 <div id='col2' style='width:60%'><h4>Nombre</h4></div>";
			$texto.="	 <div id='col3' style='width:3%'><img src='img/vista.png' width='20' height='20' title='Señale un registro para consultar'></div>
						 <div id='col4' style='width:3%'><img src='img/restaurar.png' width='20' height='20' title='Señale un registro para Restaurar'></div>";
			
			$texto.="</li>";
			
			$pag=$obj_fun->encrypt($portal.'_maestros_papelera_consultar');
			$pag1=$obj_fun->encrypt($portal.'_maestros_papelera_restaurar');
			$men='RESTAURAR';
			
			$i=1;
			$fondo=false;
			$fila=0;
			$tot_ti=2;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$ced=$registro["ced_pro"];
				$cedenc=$obj_fun->encrypt($ced);
				$ape1=$registro["ape_pro"];
				$nom1=$registro["nom_pro"];
				
				$nombre = $ape1." ".$nom1;
				
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:27%'>$ced</div>
							 <div id='col2' style='width:60%; text-align:left'>$nombre</div>";
				$texto.="	 <div id='col3' style='width:3%'><a href='page.php?p=$pag&c=$cedenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/vista.png' width='20' height='20' title='Consultar registro'></a></div>
							 <div id='col4' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag1&quot;,&quot;$cedenc&quot;)'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/restaurar.png' width='20' height='20' title='Restaurar registro'></a></div>";
				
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
	function coordinacion_maestros_papelera_consultar($portal)
	{
		$cedenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$ced=$obj_fun->decrypt($cedenc);
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$pag=$obj_fun->encrypt($portal."_maestros_papelera");

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m02t_eli where (ced_pro='$ced')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$texto="
				<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
					<div id='encabezado'><h2>Consultar Maestro Eliminado $ano</h2></div>
					<div id='formulario' style='width: 75%; display:inline-block;'>
						<input type='hidden' id='txtnue' name='txtnue' value='0'>
						<ul>
							<li>
								<label for='txtced'>Cédula:</label>
								<input type='text' id='txtced' name='txtced' placeholder='Cédula' value='{$r['ced_pro']}' readonly/>
							</li>
							<li>
								<label for='txtlug_exp'>Lugar de Expedición:</label>
								<input type='text' id='txtlug_exp' name='txtlug_exp' placeholder='Ciudad' value='{$r['lug_exp']}' readonly/>
							</li>
							<li>
								<label for='txtape'>Apellidos:</label>
								<input type='text' id='txtape' name='txtape' placeholder='Apellidos' value='{$r['ape_pro']}' readonly/>
							</li>
							<li>
								<label for='txtnom'>Nombres:</label>
								<input type='text' id='txtnom' name='txtnom' placeholder='Nombres' value='{$r['nom_pro']}' readonly/>
							</li>
							<li>
								<label for='txtfec_nac'>Fecha de Nacimiento:</label>
								<input type='date' id='txtfec_nac' name='txtfec_nac' value='{$r['fec_nac']}' required/>
							</li>
							<li>
								<label for='cbogen'>Sexo:</label>
								<select name='cbogen' id='cbogen'/>
									<option value='' selected>Seleccione ...</option>
									<option value='M'";if($r['gen']=='M'){$texto.=" selected";}$texto.=">Masculino</option>
									<option value='F'";if($r['gen']=='F'){$texto.=" selected";}$texto.=">Femenino</option>
								</select>
							</li>
							<li>
								<label for='txtema'>Email:</label>
								<input type='email' id='txtema' name='txtema' placeholder='usuario@".$this->title."' value='{$r['cor_pro']}' readonly/>
							</li>
							<li>
								<label for='cbotip'>Tipo:</label>
								<select name='cbotip' id='cbotip' readonly/>
									<option value='0'";if($r['tip']=='0'){$texto.=" selected";}$texto.=">Maestro</option>
									<option value='1'";if($r['tip']=='1'){$texto.=" selected";}$texto.=">Coordinador de Sección</option>
									<option value='2'";if($r['tip']=='2'){$texto.=" selected";}$texto.=">Desarrollo Humano</option>
								</select>
							</li>
							<li>
								<label for='cbosec'>Sección:</label>
								<select name='cbosec' id='cbosec'/>
									<option value='0'";if($r['sec']=='0'){$texto.=" selected";}$texto.=">J-2°</option>
									<option value='1'";if($r['sec']=='1'){$texto.=" selected";}$texto.=">3°-5°</option>
									<option value='2'";if($r['sec']=='2'){$texto.=" selected";}$texto.=">6°-8°</option>
									<option value='3'";if($r['sec']=='3'){$texto.=" selected";}$texto.=">9°-11°</option>s									
								</select>
							</li>								
							<li>
								<label for='chkcoo_are'>Coordinador de Área:</label>
								<input type='checkbox' id='chkcoo_are' name='chkcoo_are' value='1'";if($r['jef_dep']=='1'){$texto.=" checked";}$texto.=" readonly><label for='chkcoo_are' id='lblchkcoo_are'><span></span></label>
							</li>					
							<li>
								<label for='chkcoo_aca'>Coordinador Académico:</label>
								<input type='checkbox' id='chkcoo_aca' name='chkcoo_aca' value='1'";if($r['coo']=='1'){$texto.=" checked";}$texto.=" readonly><label for='chkcoo_aca' id='lblchkcoo_aca'><span></span></label>
							</li>
							<li>
								<label for='txteli_por'>Eliminado Por:</label>
								<input type='text' id='txteli_por' name='txteli_por' value='{$r['usu']}' readonly/><label for='txteli_por' id='lbltxteli_por'><span></span></label>
							</li>							
							<li>
								<label for='txtfec_eli'>Fecha Eliminado:</label>
								<input type='date' id='txtfec_eli' name='txtfec_eli' value='{$r['fec']}' readonly/>
							</li>							
							<li>
								<label for='txthor_eli'>Hora Eliminado:</label>
								<input type='text' id='txthor_eli' name='txthor_eli' value='{$r['hor']}' readonly/>
							</li>							
							<li><br></li>
							<li>
								<button type='submit' class='bot_for'>Regresar</button>
							</li>
						</ul>
					</div>
					<div id='foto_formulario'>
						<div id='foto' style='position:relative'>
							<img src='img/fotos_".$_SESSION['ie']."/".$r['ced_pro'].".JPG' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
						</div>
					</div>
				</form>		
			";
		}
		return $texto;	
	}
	function coordinacion_maestros_papelera_restaurar($portal)
	{
		$cedenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$ced=$obj_fun->decrypt($cedenc);
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m02t_eli where (ced_pro='$ced')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$ced		=trim($r['ced_pro']);
			$lug_exp	=trim($r['lug_exp']);
			$ape		=trim($r['ape_pro']);
			$nom		=trim($r['nom_pro']);
			$fec_nac	=trim($r['fec_nac']);
			$gen		=trim($r['gen']);
			$cor		=trim($r['cor_pro']);
			$nom_usu	=trim($r['nom_usu']);
			$pas		=trim($r['pas']);
			$tip		=trim($r['tip']);
			$jef_dep	=trim($r['jef_dep']);
			$coo		=trim($r['coo']);
			$fec_reg	=trim($r['fec_reg']);
			$hor_reg	=trim($r['hor_reg']);
			$sec		=trim($r['sec']);
			$rec		=trim($r['rec']);
			$pro		=trim($r['pro']);

			$usu=$_SESSION['ced_pro'];
		
			date_default_timezone_set("America/Bogota");
			
			$fec=date('Y/m/d', time());
			$hor=date('H:i', time());

		
			$obj_bd 	= new data();
			$campos 	= "ced_pro, lug_exp, nom_pro, ape_pro, fec_nac, gen, cor_pro, nom_usu, pas, tip, jef_dep, coo, usu, fec, hor, fec_reg, hor_reg, sec, rec, pro";
			$valores	= "'$ced', '$lug_exp', '$nom', '$ape', '$fec_nac', '$gen', '$cor', '$nom_usu', '$pas', '$tip', '$jef_dep', '$coo', '$usu', '$fec', '$hor', '$fec_reg', '$hor_reg', '$sec', '$rec', '$pro'";
			$obj_bd->bd_insertar("m02t",$campos,$valores);

			$obj_bd 	= new data();
			$condicion 	= "ced_pro='$ced'";
			$obj_bd->bd_eliminar("m02t_eli",$condicion);

			$obj_fun= new functions();
			$texto='RESTAURAR MAESTRO. \\n \\n El maestro se ha restaurado de forma satisfactoria';
			$pag=$portal.'_maestros_papelera';
			print "<script>alert('".$texto."')</script>";
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
		}
	}

	function coordinacion_maestros_email_todos($portal){

		@session_start();
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("usuario_maestro_formulario");
		$ieenc=$obj_fun->encrypt($_SESSION['ie']);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m02t where (nom_usu='')");
		if ($obj_bd->numregistros > 0)
		{
			$i=1;
			$obj_bd1 = new data();
			$obj_bd1->bd_base_gen();
			while ($i<=$obj_bd->numregistros){
				$r = $obj_bd->bd_extraer();
				$cedenc=$obj_fun->encrypt($r['ced_pro']);
				$cor_pro=trim($r['cor_pro']);

				$obj_bd1->bd_consultar("Select * from m07t where (ced='{$r['ced_pro']}') and (ins='".$_SESSION['ie']."')");
				if ($obj_bd1->numregistros == 0)
				{
					
					$asunto = 'Registro de Usuario';

					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
					$mensaje .= "Apreciado maestro, <br><br>";
					$mensaje .= "Debe registrarse en la plataforma académica para tener acceso a todos los recursos tales como planeadores, notas, citaciones a padres de familia, etc.<br><br>";
					$mensaje .= "Recuerde que cualquier movimiento o registro que se realice con su usuario es de su total responsabilidad.<br><br>";
					$mensaje .= "<a href ='".$this->web_pag."/page.php?p=".$pag."&c=".$cedenc."&ie=".$ieenc."'>Pulse Aqu&iacute; para registrarse.</a><br><br>";
					$mensaje .= $this->confidencial;

					$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje);
					
				}
				$i++;
			}
		}
		$texto.="<h1>Registro de Usuario</h1><br/>
				 <p>Se ha enviado un email a cada maestro que aun no se había registrado.</p>";
		$obj_fun= new functions();
		$pag=$portal.'_maestros';
		$texto='REGISTRO DE USUARIOS. \\n \\n Se ha enviado un email a cada maestro que aún no se había registrado.';
		print "<script>alert('".$texto."')</script>";
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
	}

   	function coordinacion_maestros_observaciones($portal)
    {
    	$obj_fun= new functions();
		$var_cp=explode(";",$_REQUEST['c']);
		$cedenc=$var_cp[0];
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$ced_mae=$obj_fun->decrypt($cedenc);
		$pag=$obj_fun->encrypt($portal."_maestros_observaciones_guardar");

		$ced_usu =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];

		$pag2=$obj_fun->encrypt($portal."_maestros");
		$pag3="pdf/inf_obs_mae.php";
		

		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$fec_act=date('Y-m-d', time());

		$obj_bd = new data ();
		$obj_bd->bd_consultar("Select * from m02t where (ced_pro='$ced_mae')");
		if ($obj_bd->numregistros > 0)
		{		
			$registro = $obj_bd->bd_extraer();
			$ape_pro=$registro['ape_pro'];
			$nom_pro=$registro['nom_pro'];
			$est=$ced_mae." - ".$nom_pro." ".$ape_pro;
			$texto = "<div id='encabezado'><h2>Observador del Maestro $ano</h2></div>
						<form name='frming_obs_est' action='page.php?p=$pag&f=$fec&e=$ced_mae' method='post' enctype='multipart/form-data'>
						<div id='formulario'>
							<ul>
								<li>
									<label for='txtest2'>Maestro</label>
									<input type='text' id='txtest2' value='$est' name='txtest2' required disabled='disabled'/>
								</li>
							</ul>
						</div>
						<fieldset id='fiel' style:'background=#fff'>
							";
						$obj_bd2 = new data ();
						$obj_bd2->bd_consultar("Select * from v28t where (ced_mae='$ced_mae') order by fec");
						$i=1;
				
						while ($i<=$obj_bd2->numregistros)
						{	
							$registro2 = $obj_bd2->bd_extraer();
							$id=$registro2['id'];
							$ced_mae=$registro2['ced_mae'];
							$obs=$registro2['obs'];
							$fec=$registro2['fec'];
							$tip=$registro2['tip'];
							$usu=$registro2['usu'];
							$nom_usu=$registro2['nom_usu'];
							$cp=$ced_mae;

							$texto.="<div>
									  <input type='hidden' name='txtid".$i."' id='txtid".$i."' value='".$id."'>

									  <input type='checkbox' name='chk".$i."' id='chk".$i."' value='1' title='Al desactivar esta casilla no se incluirá la observación' checked ";if($usu!=$ced_usu){$texto.=" onChange='return false;'";}$texto.="/><label for='chk".$i."' id='lblchk".$i."' title='Al desactivar esta casilla no se incluirá la observación'><span></span></label>
									  <input type='date' name='txtfec".$i."' id='txtfec".$i."' value='".$fec."'";if($tip=="1"){$texto.=" style='background:#F9FE3D'";}if($usu!=$ced_usu){$texto.=" readonly";}$texto.=">";
							if($usu!=$ced_usu){
								$texto.="
									  <select name='txttip".$i."' id='txttip".$i."'";if($tip=="1"){$texto.=" style='background:#F9FE3D'";}$texto.=">";
								if($tip=="0"){$texto.="<option value='0'>Falta</option>";}
								if($tip=="1"){$texto.="	<option value='1'>Felicitación</option>";}
								if($tip=="2"){$texto.="<option value='2'>Otro</option>";}	
								$texto.="
									  </select>";
							}else{
								$texto.="
									  <select name='txttip".$i."' id='txttip".$i."'";if($tip=="1"){$texto.=" style='background:#F9FE3D'";}$texto.=">
										<option value='0'";if($tip=="0"){$texto.=" selected";}$texto.=">Falta</option>
										<option value='1'";if($tip=="1"){$texto.=" selected";}$texto.=">Felicitación</option>
										<option value='2'";if($tip=="2"){$texto.=" selected";}$texto.=">Otro</option>	
									  </select>";
							}		  
							$texto.=" <textarea rows='4' id='txtobs".$i."' name='txtobs".$i."' title='Digitado por ".$nom_usu."'";if($tip=="1"){$texto.=" style='width:100%;background:#F9FE3D'";}else{$texto.=" style='width:100%;'";}if($usu!=$ced_usu){$texto.=" readonly";}$texto.=">$obs</textarea>
									 </div>
									  ";
							
							$i+=1;
						}
						
						$i=$i-1;
					$texto.="<input name='txtcon' type='hidden' value='".$i."'/>
							<button type='button' class='bot_for' name = 'agregar' onclick='observacion_maestro_crear(this, &quot;$fec_act&quot;)'>Agregar Observación</button>
							<button type='button' class='bot_for' name = 'agregar' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'>Imprimir</button>
						</fieldset>
					";
					$mensaje="¿Desea Salir?";
					$texto.="<button type='submit' class='bot_for' name = 'submit'>Guardar</button>
							 <button type='button' class='bot_for' name = 'cancelar' onclick='javascript:abrir_enlace(&quot;$pag2&quot;,&quot;$mensaje&quot;)'>Cancelar</button>
								  ";
					
					
			$texto.="</form>";
		}
		
		return $texto;
	}

	function coordinacion_maestros_observaciones_guardar($portal){
		@session_start();
		$ced_usu =$_SESSION['ced_pro'];
		$nom_usu =$_SESSION['nom_pro']." ".$_SESSION['ape_pro'];
		date_default_timezone_set("America/Bogota");
		$hor_cre=date('h:i', time());
		$fec_cre=date('Y-m-d', time());

		$ced_mae=$_REQUEST['e'];

		$con=$_POST['txtcon'];

		$i=1;
		$j=1;
		while ($i<=$con)
		{	
			$chkdes=$_POST['chk'.$i];
			$id=$_POST['txtid'.$i];
			$obs=$_POST['txtobs'.$i];
			$fec=$_POST['txtfec'.$i];
			$tip=$_POST['txttip'.$i];
						
			if($chkdes=='1')
			{
				if($obs!='')
				{
					if($id!=0)
					{
						$obj_bd2 = new data ();
						$condicion="(id='$id')";
						$valores="fec='$fec', tip='$tip', obs='$obs'";
						$obj_bd2->bd_modificar_cond('v28t',$valores,$condicion);
					}
					else
					{
						$obj_bd = new data ();
						$campos="ced_mae, fec, tip, obs, usu, nom_usu, fec_cre, hor_cre";
						$valores="'$ced_mae', '$fec', '$tip', '$obs', '$ced_usu', '$nom_usu', '$fec_cre', '$hor_cre'";
						$obj_bd->bd_insertar('v28t',$campos,$valores);
						$j+=1;
					}
				}
			}
			else
			{

				if($id!=0)
				{
					$obj_bd2 = new data ();
					$condicion="(id='$id')";
					$obj_bd2->bd_eliminar_cond('v28t',$condicion);
				}
			}
			$i+=1;
		}
		//exit;
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt($portal."_maestros");
		print "<script>window.location='page.php?p=$pag'</script>";
	}

	function coordinacion_maestros_mosaicos()
    {	
    	@session_start();
    	$obj_fun= new functions();
    	
    	$gru='0';
		if(isset($_REQUEST["cp"])){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$gru=$var_cp[0];
		}else{
			if(isset($_REQUEST['g'])){
				$gru=$_REQUEST['g'];
			}
		}
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];	
		
		$cp=$gru.";";

		$mat_niv=explode("-",$gru);
		$nivel=$mat_niv[0];

		$obj_bd = new data ();
		$obj_bd1 = new data ();
		$obj_bd2 = new data();
		$obj_bd2->bd_base_gen();
		$obj_bd2->bd_consultar("SELECT * from m27t where (niv='$nivel')");
		if($obj_bd2->numregistros>0){
			$registro2 = $obj_bd2->bd_extraer();
			$valor_nivel=$registro2['val'];
		}

		$ano=$_SESSION['ano_lec'];
		
		$pag=$obj_fun->encrypt('coordinacion_mapa_guardar');
		$pag_act=$obj_fun->encrypt('coordinacion_maestros_mosaicos');

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec_act=date('Y-m-d', time());
			
		

		$texto = "
		<div id='encabezado_calendario' style='text-align: left;'>
			<h2 style='width: 100%';>
				<div style='display: inline-block; width: 30%; text-align: left;'>Mosaico Personal Pedagógico $ano </div>
				<div style='display: inline-block; width: 30%;'>Sección ";
		
				
		$texto.="<select name='cbogrupos' id='cbogrupos' onChange='cambiar_grupo_mapa(this.id,&quot;$pag_act&quot;)'>";
		$grupo=$registro["gru"];
		$texto.="<option value='0' ";if($gru=="0"){$texto.="selected";}$texto.="> Preescolar a 5º</option>";
		$texto.="<option value='1' ";if($gru=="1"){$texto.="selected";}$texto.="> 6º a 11º</option>";
		$texto.="<option value='2' ";if($gru=="2"){$texto.="selected";}$texto.="> Preescolar a 11º</option>";
		
		
		$elemento_imprimir='mosaico';
		$texto.="	</select>
				</div>
				<div style='display: inline-block; width: 35%; text-align: right;'>
					<button type='button' class='bot_for' id='imprimir' title='Imprimir' onclick='imprimirElemento(&quot;$elemento_imprimir&quot;)'><i class='fa fa-print fa-fw'></i></button>
				</div>
			</h2>
			<input name='txtced' type='hidden' value='$ced'/>
			<input name='txthoy' type='hidden' value='$fec'/>
			<input name='txtgru' type='hidden' value='$gru'/>
			<input name='txtasi' type='hidden' value='$asi'/>
			<input name='txtpag_act' id='txtpag_act' type='hidden' value='$pag_act'/>
		</div>
		<div id='mosaico' style='margin: auto; text-align: center;'>";
		
		$max_col=6;
		$max_fil=0;
		$texto.="
			<ul id='titulos_mosaico'>
				<li style='width: 100%; text-align: center; font-weight: bold; height: 30px;'>";if(($_SESSION['nom_usu']=='admin')||(($_SESSION['categoria']=='empleados')&&($_SESSION['tip']=='15'))){$texto.="Para rotar haga click sobre la imagen";}$texto.="</li>
			</ul>";
		switch ($gru) {
			case '0':
				$obj_bd1->bd_consultar("SELECT ced_pro, ape_pro, nom_pro from m02t where (sec='0') order by ape_pro, nom_pro");
				break;
			case '1':
				$obj_bd1->bd_consultar("SELECT ced_pro, ape_pro, nom_pro from m02t where (sec='1') order by ape_pro, nom_pro");
				break;
			case '2':
				$obj_bd1->bd_consultar("SELECT ced_pro, ape_pro, nom_pro from m02t order by ape_pro, nom_pro");
				break;
		}
		
		if($obj_bd1->numregistros>0){
			$max_fil=($obj_bd->numregistros - $obj_bd->numregistros % $max_col) / $max_col;
			if(($obj_bd->numregistros % $max_col)!=0){
				$max_fil++;
			}
			$clase="fila_desactivado";
			$fila=1;
			$columna=1; //columna
			$texto.="
			<ul id='filas_mosaico'>
				<li class='$clase' style='width: 30px; height:200px;'>$fila</li>";
			$j=1;
			$Ancho = 200;                                   
	        $Alto = 300;
	        $z =round(200*$Ancho/$Alto);
			while($j<=$obj_bd1->numregistros){
				$registro1 = $obj_bd1->bd_extraer();
				$ced_pro=$registro1['ced_pro'];
				$mat_nom=explode(" ",$registro1['nom_pro']);
				$mat_ape=explode(" ",$registro1['ape_pro']);
				$nom_pro1="";
				$nom_pro="";
				$nom_pro1=$mat_ape[0];
				if(count($mat_ape)>1){
					$nom_pro1.=" ".substr($mat_ape[1],0,1);
				}
				$nom_pro1.=" ".$mat_nom[0];
				if(count($mat_nom)>1){
					$nom_pro1.=" ".substr($mat_nom[1], 0,1);
				}
				//$nom_pro1=substr($nom_pro1,0,18);
				$nom_pro=$registro1['ape_pro']." ".$registro1['nom_pro'];

				$clase="fila_desactivado";
				$arrastrable='false';
				$col_are='#ffffff';
				
				$archivo="img/fotos_".$_SESSION['ie']."/".$ced_pro.".JPG";
				if(!file_exists($archivo)){
					$archivo="img/fotos_".$_SESSION['ie']."/".$ced_pro.".jpg";
					if(!file_exists($archivo)){
						$archivo="";
					}
				}
		        if($archivo!=""){
		        	$Proporciones_Archivo = getimagesize($archivo);     
			        $Ancho = $Proporciones_Archivo[0];                                   
			        $Alto = $Proporciones_Archivo[1];
			        $z =round(200*$Ancho/$Alto);
			        $texto.="<li id='".$gru."_".$i."_".$j."' class='$clase' style='background: ".$col_are."; height:200px; width:".$z."px;'>
			        			<div id='foto_formulario' style='width: 100%;'>
									<div id='foto' style='position:relative'>
										";if(($_SESSION['nom_usu']=='admin')||(($_SESSION['categoria']=='empleados')&&($_SESSION['tip']=='15'))){$texto.="<a href='page.php?p=".$obj_fun->encrypt('coordinacion_mosaicos_maestros_rotar_fotos')."&c=".$ced_pro."&cp=".$gru."'>";}$texto.="<img title='".$ced_pro." -".$nom_pro."' src='".$archivo."?".filemtime($archivo)."' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;' width='100%' />
										";if(($_SESSION['nom_usu']=='admin')||(($_SESSION['categoria']=='empleados')&&($_SESSION['tip']=='15'))){$texto.="</a>";}$texto.="
									</div>
								</div>";
				}else{
			        $texto.="<li id='".$gru."_".$i."_".$j."' class='$clase' style='background: ".$col_are."; height:200px; width:".$z."px;'>
			        			<div id='foto_formulario' style='width: 100%;'>
									<div id='foto' style='position:relative'>
										<img title='".$ced_pro." -".$nom_pro."' src='".$archivo."' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%'  height='90%' />
									</div>
								</div>";
				}				
				$texto.="	<div id='nom_est'>$nom_pro1</div>";
				$texto.="</li>
						<li style='width: 2px;border: none;'> </li>";
				$columna++;		
				$j++;
				if(($columna>$max_col)&&($j<=$obj_bd1->numregistros)){
					$columna=1;
					$fila++;
					$texto.="
					</ul>
					<ul id='filas_mosaico'>
						<li class='$clase' style='width: 30px; height:200px;'>$fila</li>";
				}			
			}
			for($i=$columna;$i<=$max_col;$i++){
				$texto.="<li id='".$gru."_".$i."_".$j."' class='$clase' style='background: ".$col_are."; height:200px; width:".$z."px;'>";
				$texto.="</li>
						<li style='width: 2px;border: none;'> </li>";
			}
			$texto.="
			</ul>
			<ul>
				<li style='height: 2px;border: none;'>.</li>
			</ul>";
		}
			
		$texto .= "
			<ul id='titulos_mapa'>
				<li style='width: 100%; text-align: center; font-weight: bold; height: 30px;'></li>
			</ul>";
		
		$texto .= "
		</div>
		";

		return $texto;
	}

	function coordinacion_maestros_mosaicos_rotar_fotos(){
		$cod_est=$_REQUEST['c'];
		$directorio = 'img/fotos_'.$_SESSION['ie'].'/';
		$directorio_min = 'img/fotos_'.$_SESSION['ie'].'/miniaturas/';
		
		$archivo_origen=$directorio.$cod_est.".JPG";
		if(!file_exists($archivo_origen)){
			$archivo_origen=$directorio.$cod_est.".jpg";
			if(!file_exists($archivo_origen)){
				$archivo_origen="";
			}
		}
		if($archivo_origen!=""){
			$Origen = imagecreatefromjpeg($archivo_origen);
			$image_rotate = imagerotate($Origen, 90, 0);
			imagejpeg($image_rotate, $archivo_origen,75);
		}

		$archivo_origen=$directorio_min.$cod_est.".JPG";
		if(!file_exists($archivo_origen)){
			$archivo_origen=$directorio_min.$cod_est.".jpg";
			if(!file_exists($archivo_origen)){
				$archivo_origen="";
			}
		}
		if($archivo_origen!=""){
			$Origen = imagecreatefromjpeg($archivo_origen);
			$image_rotate = imagerotate($Origen, 90, 0);
			imagejpeg($image_rotate, $archivo_origen,75);
		}
		/*return $texto;*/
		$cp=$_REQUEST['cp'];
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("coordinacion_mosaicos_maestros");
		print "<script>window.location='page.php?p=$pag&cp=$cp'</script>";
	}

	function coordinacion_personal($portal)
	{
		$ced="";$ano="";$usu="";$tip="";$letra="";
		if(isset($_POST['txtbus'])){$ced=$_POST['txtbus'];}
		@session_start();
		if(isset($_SESSION['ano_lec'])){$ano=$_SESSION['ano_lec'];}
		if(isset($_SESSION['usu'])){$usu=$_SESSION['usu'];}
		if(isset($_SESSION['tip'])){$tip=$_SESSION['tip'];}
		if(isset($_REQUEST['l'])){$letra=$_REQUEST['l'];}

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt($portal.'_personal');
		$pag1=$obj_fun->encrypt($portal.'_personal_formulario');
		$pag2=$obj_fun->encrypt($portal.'_personal_papelera');
		$pag3=$obj_fun->encrypt('coordinacion_mosaicos_personal');
		
		$texto="<div id='superior_lista'>";
		if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')||($_SESSION['categoria']=='Administrador')){				
			$texto.="<div id='superior_lista_boton1'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag1&quot;)'><i class='fa fa-plus fa-fw'></i> Crear</button></div>";
		}
		if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')){				
			$texto.="<div id='superior_lista_boton2'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag2&quot;)'><i class='fas fa-trash-alt'></i> Papelera</button></div>";
		}
		$texto.="<div id='superior_lista_boton3'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag3&quot;)'><i class='far fa-id-badge'></i> Mosaico</button></div>";
		$texto.="</div>";
		$texto.="<div id='buscar'>
						<form name='frmbuscar' id='frmbuscar' method='post' action='page.php?p=$pag'>
							<Button type='Submit' class='bot_for'><i class='fa fa-search fa-fw'></i> Buscar Cédula</button>
							<input type='text' id='txtbus' name='txtbus' placeholder='ced' required autocomplete='on'/>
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
				$texto.="<div id='encabezado_lista'><h2>Personal Administrativo Creado $ano</h2></div>";
			}
			else
			{
				$texto.="<div id='encabezado_lista'><h2>Personal Administrativo Filtrado por $letra $ano</h2></div>";
			}
		}else{
			$texto.="<div id='encabezado_lista'><h2>Personal Administrativo Filtrado por $ced $ano</h2></div>";
		}
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		if($ced==""){
			$obj_bd->bd_consultar("Select * from m09t where (ape_pro like '".$letra."%') order by ape_pro");
		}else{
			$obj_bd->bd_consultar("Select * from m09t where (ced_pro like '".$ced."%') order by ced_pro");
		}
		
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:3%'></div>
						 <div id='col2' style='width:3%'></div>
						 <div id='col3' style='width:24%'><h4>Cédula</h4></div>
						 <div id='col4' style='width:51%'><h4>Nombre</h4></div>
						 <div id='col5' style='width:3%'><img src='img/modificar.png' width='20' height='20' title='Señale un registro para modificar'></div>
						 <div id='col6' style='width:3%'><img src='img/prog.png' width='20' height='20' title='Señale un registro para Datos de Contrato'></div>";
			if($_SESSION['rec']=="1"){
				$texto.="<div id='col7' style='width:3%'><img src='img/listados.png' width='20' height='20' title='Señale un registro para Observaciones'></div>";
			}
			if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')||($_SESSION['categoria']=='Administrador')){				
				$texto.="<div id='col8' style='width:3%'><img src='img/jefe.png' width='20' height='20' title='Señale un registro para Matriculas'></div>";
				$texto.="<div id='col9' style='width:3%'><img src='img/eliminar.png' width='20' height='20' title='Señale un registro para Eliminar'></div>";
			}
			$texto.="	 <div id='col10' style='width:3%'><img src='img/carpeta.png' width='20' height='20' title='Señale un registro para ingresar a la Carpeta Virtual'></div>";
			$texto.="</li>";
			
			$pag=$obj_fun->encrypt($portal.'_personal_editar');
			$pag2=$obj_fun->encrypt($portal.'_personal_eliminar');
			$pag3=$obj_fun->encrypt($portal.'_personal_autorizar');
			$pag4=$obj_fun->encrypt($portal.'_personal_contrato');
			$pag5=$obj_fun->encrypt($portal.'_personal_observaciones');
			$pag6=$obj_fun->encrypt($portal.'_personal_asignar_matriculas');
			$pag7=$obj_fun->encrypt($portal.'_personal_carpeta');

			$men='ELIMINAR';
			
			date_default_timezone_set("America/Bogota");
			$hor=date('H:i', time());
			$fec=date('Y-m-d', time());
			//$hor_mod_not=date("h:i",strtotime('+30 minute',strtotime($hor)));

			$i=1;
			$fondo=false;
			$fila=0;
	        $tot_ti=6;
			$obj_bd1 = new data();
			$obj_bd1->bd_base_gen();
			$obj_bd2 = new data();
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$ced=$registro["ced_pro"];
				$cedenc=$obj_fun->encrypt($ced);
				$ape1=$registro["ape_pro"];
				$nom1=$registro["nom_pro"];				
				$nombre = $ape1." ".$nom1;
				$cor_pro=$registro["cor_pro"];
				$tip=$registro["tip"];

				$tie_usu="";
				if(($tip=="3")||($tip=="4")||($tip=="8")){
					$obj_bd1->bd_consultar("Select cp1 from m01t where (cp3 = '".$obj_fun->encrypt($cor_pro)."')");
				}else{
					$obj_bd1->bd_consultar("Select nom_usu from m07t where (ced = '".$ced."') and (cat!='3')");
				}
				if ($obj_bd1->numregistros > 0){
					$registro1 = $obj_bd1->bd_extraer();
					$tie_usu=$registro1[0];
				}
				$act_dat="";
				$obj_bd2->bd_consultar("Select * from m28t where (ced_pro='".$ced."')");
				if ($obj_bd2->numregistros > 0){
					$registro2 = $obj_bd2->bd_extraer();
					$act_dat=$registro2["act_dat"];
				}
				$texto.="
				<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
					<div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.="";if($tie_usu==""){$texto.=" style='background:#FFFF97;'";}$texto.=">
						 <div id='col1' style='width:3%'>";if($tie_usu!=""){$texto.="<img src='img/chulito.png' width='20' height='20' title='Registrado'>";}$texto.="</div>
						 <div id='col2' style='width:3%'>";if($act_dat!=""){$texto.="<img src='img/estrella.png' width='20' height='20' title='Actualizó datos'>";}$texto.="</div>
						 <div id='col3' style='width:24%'>{$ced}</div>
						 <div id='col4' style='width:51%; text-align:left'>$nombre</div>
						 <div id='col5' style='width:3%'><a href='page.php?p=$pag&c=$cedenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/modificar.png' width='20' height='20' title='Modificar registro'></a></div>
						 <div id='col6' style='width:3%'><a href='page.php?p=$pag4&c=$cedenc'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/prog.png' width='20' height='20' title='Datos de Contrato'></a></div>";
				if($_SESSION['rec']=="1"){
					$texto.="<div id='col7' style='width:3%'><a href='page.php?p=$pag5&c=$cedenc'><img id='icono_listado".$fila."_2' style='visibility : hidden;' class='ocultar' src='img/listados.png' width='20' height='20' title='Observaciones'></a></div>";
				}		 
				if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')||($_SESSION['categoria']=='Administrador')){				
					if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')||($_SESSION['rec']=='1')||($_SESSION['categoria']=='Administrador')){
						$texto.="<div id='col8' style='width:3%'><a href='page.php?p=$pag6&c=$cedenc'><img id='icono_listado".$fila."_3' style='visibility : hidden;' class='ocultar' src='img/jefe.png' width='20' height='20' title='Asignar Matrículas'></a></div>";
					}
					$texto.="
						 <div id='col9' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag2&quot;,&quot;$cedenc&quot;)'><img id='icono_listado".$fila."_4' style='visibility : hidden;' class='ocultar' src='img/eliminar.png' width='20' height='20' title='Eliminar registro'></a></div>";
				}
				$texto.="<div id='col11' style='width:3%'><a href='page.php?p=$pag7&c=$cedenc'><img id='icono_listado".$fila."_5' style='visibility : hidden;' class='ocultar' src='img/carpeta.png' width='20' height='20' title='Carpeta Virtual'></a></div>";
				$texto.="
					</div>
				 </li>";
				$i+=1;
				$fila++;
				$fondo=!$fondo;
			}

		}
		$texto.="
			</ul>
		</div>";
		return $texto;	
	}

	function coordinacion_personal_formulario($portal)
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt($portal."_personal_formulario_guardar");
		$texto="
				<div id='encabezado'><h2>Crear Empleado $ano</h2></div>
				<div id='formulario'>
					<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
						<input type='hidden' id='txtnue' name='txtnue' value='1'>
						<ul>
							<li>
							    <label for='cbotip_doc'>Tipo de Documento:</label>";
							    
							    $texto.="
							    <select name='cbotip_doc' id='cbotip_doc' required>
									<option value=''>...</option>";
								$obj_bd2 = new data();
								$obj_bd2->bd_base_gen();
								$obj_bd2->bd_consultar("SELECT cod, des FROM m25t order by cod");				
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
							
							<li>
								<label for='txtced'>Número de Documento:</label>
								<input type='text' id='txtced' name='txtced' placeholder='Número de Documento' required autocomplete='off'/>
							</li>
							<li>
								<label for='txtfec_exp'>Fecha de Expedición:</label>
								<input type='date' id='txtfec_exp' name='txtfec_exp'/>
							</li>
							<li>
								<label for='txtlug_exp'>Lugar de Expedición:</label>
								<input type='text' id='txtlug_exp' name='txtlug_exp' placeholder='Ciudad' required/>
							</li>
							<li>
								<label for='txtape'>Apellidos:</label>
								<input type='text' id='txtape' name='txtape' placeholder='Apellidos' required/>
							</li>
							<li>
								<label for='txtnom'>Nombres:</label>
								<input type='text' id='txtnom' name='txtnom' placeholder='Nombres' required/>
							</li>
							<li>
								<label for='cbogen'>Sexo:</label>
								<select name='cbogen' id='cbogen' required/>
									<option value='' selected>Seleccione ...</option>
									<option value='M'>Masculino</option>
									<option value='F'>Femenino</option>
								</select>
							</li>
							<li>
								<label for='txtfec_nac'>Fecha de Nacimiento:</label>
								<input type='date' id='txtfec_nac' name='txtfec_nac' required/>
							</li>
							<li>
								<label for='txtema'>Email:</label>
								<input type='email' id='txtema' name='txtema' placeholder='usuario@".$this->title."' required autocomplete='off'/>
							</li>
							<li>
								<label for='cbotip'>Cargo:</label>
								<select name='cbotip' id='cbotip'/>
									<option value='0' selected>Secretaría</option>
									<option value='1'>Recepción</option>
									<option value='2'>Portería</option>
									<option value='3'>Tesorería</option>
									<option value='4'>Contabilidad</option>
									<option value='5'>Enfermería</option>
									<option value='6'>Personal Administrativo</option>
									<option value='7'>Servicios Generales</option>
									<option value='8'>Cartera</option>
									<option value='9'>Administrador(a) - Ecónomo</option>
									<option value='10'>Jefe de Mantenimiento</option>
									<option value='11'>Operario de Mantenimiento</option>
									<option value='12'>Jardinería</option>
									<option value='13'>Carpintería</option>
									<option value='14'>Conductor</option>
									<option value='15'>Audiovisuales</option>
									<option value='16'>Electricista</option>
									<option value='17'>Coordinación de Admisiones</option>
									<option value='18'>Trabajo Social</option>
									<option value='19'>Auxiliar Matrículas</option>
									<option value='20'>Coordinador SGC</option>
								</select>
							</li>
							<li>
								<label for='chkjef_tra'>Jefe de Transporte Escolar:</label>
								<input type='checkbox' id='chkjef_tra' name='chkjef_tra' value='1'><label for='chkjef_tra' id='lblchkjef_tra'><span></span></label>
							</li>
							<li>
								<label for='chkjef_ser'>Jefe de Servicios Generales:</label>
								<input type='checkbox' id='chkjef_ser' name='chkjef_ser' value='1'><label for='chkjef_ser' id='lblchkjef_ser'><span></span></label>
							</li>
							<li>
								<label for='chkcoo_eva_per'>Coordinador de Evaluación de Personal:</label>
								<input type='checkbox' id='chkcoo_eva_per' name='chkcoo_eva_per' value='1'><label for='chkcoo_eva_per' id='lblchkcoo_eva_per'><span></span></label>
							</li>
						</ul>
					</div>
					<div id='encabezado'><h2>Admisión de Estudiantes</h2></div>
					<div id='formulario'>
						<ul>
							<li>
								<label for='chkorg_adm'>Coordinador de Admisiones:</label>
								<input type='checkbox' id='chkorg_adm' name='chkorg_adm' value='1'><label for='chkorg_adm' id='lblchkorg_adm'><span></span></label>
							</li>
							<li>
								<label for='chkcon_des_hum_adm'>Emite Concepto Pedagógico:</label>
								<input type='checkbox' id='chkcon_des_hum_adm' name='chkcon_des_hum_adm' value='1'><label for='chkcon_des_hum_adm' id='lblchkcon_des_hum_adm'><span></span></label>
							</li>
							<li>
								<label for='chkcon_eco_adm'>Emite Concepto Económico:</label>
								<input type='checkbox' id='chkcon_eco_adm' name='chkcon_eco_adm' value='1'><label for='chkcon_eco_adm' id='lblchkcon_eco_adm'><span></span></label>
							</li>
						</ul>
					</div>
					<div id='encabezado'><h2>Servicio Social</h2></div>
					<div id='formulario'>
						<ul>
							<li>
								<label for='chkcoo_ser_soc'>Coordinador de Servicio Social:</label>
								<input type='checkbox' id='chkcoo_ser_soc' name='chkcoo_ser_soc' value='1'><label for='chkcoo_ser_soc' id='lblchkcoo_se'><span></span></label>
							</li>
							<li><br></li>";
				if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')||($_SESSION['categoria']=='Administrador')||($_SESSION['categoria']=='rector')){				
					$texto.="
							<li>
								<button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
							</li>";
				}
				$texto.="</ul>
					</form>
				</div>		
		";
		return $texto;	
	}

	function coordinacion_personal_formulario_guardar($portal)
	{	
		$obj_fun= new functions();
		$nue 		=trim($_POST['txtnue']);
		$ced		=trim($_POST['txtced']);
		$fec_exp	=trim($_POST['txtfec_exp']);
		$lug_exp	=trim($_POST['txtlug_exp']);
		$ape		=trim($_POST['txtape']);
		$nom		=trim($_POST['txtnom']);
		$gen		=trim($_POST['cbogen']);
		$fec_nac	=trim($_POST['txtfec_nac']);
		$ema		=trim($_POST['txtema']);
		$tip		=trim($_POST['cbotip']);
		$tip_doc		=trim($_POST['cbotip_doc']);
		$con_des_hum_adm=trim($_POST['chkcon_des_hum_adm']);
		$con_eco_adm=trim($_POST['chkcon_eco_adm']);
		$org_adm=trim($_POST['chkorg_adm']);
		$coo_eva_per=trim($_POST['chkcoo_eva_per']);
		$jef_tra=trim($_POST['chkjef_tra']);
		$jef_ser=trim($_POST['chkjef_ser']);
		$coo_ser_soc=trim($_POST['chkcoo_ser_soc']);

		if(($tip=="3")||($tip=="4")||($tip=="8")){
			$cat="1";
		}else{
			$cat="2";
		}

		$obj_bd = new data();
		$obj_bd1 = new data();

		$obj_bd->bd_consultar("Select * from m09t where (ced_pro='$ced')");
		if ($obj_bd->numregistros > 0)
		{
			$registro=$obj_bd->bd_extraer();
			$tip_ant=$registro['tip'];

			if($nue=="1"){
				$texto='CÉDULA. \\n \\n Esta cédula ya se encuentra registrada en otro empleado';
			}else{
				if($ema!=""){
					$obj_bd1->bd_consultar("Select * from m09t where (cor_pro='$ema')");
					if ($obj_bd1->numregistros > 0){
						$r1 = $obj_bd1->bd_extraer();
						
						if($r1["ced_pro"]!=$ced){
							$texto='CORREO ELECTRÓNICO. \\n \\n Este Email ya se encuentra registrado en otro empleado';
						}else{
							$obj_bd2 	= new data();
							$condicion 	= "ced_pro='$ced'"; 
							$valores	= "nom_pro='$nom', ape_pro='$ape', fec_exp='$fec_exp', lug_exp='$lug_exp', gen='$gen', fec_nac='$fec_nac', cor_pro='$ema', tip='$tip', tip_doc='$tip_doc', con_des_hum_adm='$con_des_hum_adm', con_eco_adm='$con_eco_adm', org_adm='$org_adm', coo_eva_per='$coo_eva_per', jef_tra='$jef_tra', jef_ser='$jef_ser', coo_ser_soc='$coo_ser_soc'"; 
							$obj_bd2->bd_modificar_cond("m09t",$valores,$condicion);

							if(($tip=="3")||($tip=="4")||($tip=="8")){
								$obj_bd2 	= new data();
								$obj_bd2->bd_base_gen();
								$condicion 	= "cp3='{$obj_fun->encrypt($ema)}'";
								if($tip=="3"){
									$valores 	= "cp7=''";
								}else{
									$valores 	= "cp7='{$obj_fun->encrypt('1')}'";
								}
								$obj_bd2->bd_modificar_cond("m01t",$valores,$condicion);
							}else{
								if($tip!=$tip_ant){
									$obj_bd2 	= new data();
									$obj_bd2->bd_base_gen();
									$condicion 	= "cp3='{$obj_fun->encrypt($ema)}'";
									$obj_bd2->bd_eliminar_cond("m01t",$condicion);
								}
							}

							$texto='MODIFICACIÓN DE PERSONAL. \\n \\n El empleado se ha modificado de forma satisfactoria';
						}
					}else{
						$obj_bd2 	= new data();
						$condicion 	= "ced_pro='$ced'"; 
						$valores	= "nom_pro='$nom', ape_pro='$ape', fec_exp='$fec_exp', lug_exp='$lug_exp', gen='$gen', fec_nac='$fec_nac', cor_pro='$ema', tip='$tip', tip_doc='$tip_doc', con_des_hum_adm='$con_des_hum_adm', con_eco_adm='$con_eco_adm', org_adm='$org_adm', coo_eva_per='$coo_eva_per', jef_tra='$jef_tra', jef_ser='$jef_ser', coo_ser_soc='$coo_ser_soc'"; 
						$obj_bd2->bd_modificar_cond("m09t",$valores,$condicion);
						$texto='MODIFICACIÓN DE PERSONAL. \\n \\n El empleado se ha modificado de forma satisfactoria';	
					}
				}else{
					
					$obj_bd2 	= new data();
					$condicion 	= "ced_pro='$ced'"; 
					$valores	= "nom_pro='$nom', ape_pro='$ape', fec_exp='$fec_exp', lug_exp='$lug_exp', gen='$gen', fec_nac='$fec_nac',cor_pro='$ema', tip='$tip', tip_doc='$tip_doc', con_des_hum_adm='$con_des_hum_adm', con_eco_adm='$con_eco_adm', org_adm='$org_adm', coo_eva_per='$coo_eva_per', jef_tra='$jef_tra', jef_ser='$jef_ser', coo_ser_soc='$coo_ser_soc'"; 
					$obj_bd2->bd_modificar_cond("m09t",$valores,$condicion);
					$texto='MODIFICACIÓN DE PERSONAL. \\n \\n El empleado se ha modificado de forma satisfactoria';					
				}
			}
		}
		else
		{	
			$obj_bd = new data();
			$obj_bd->bd_consultar("Select * from m09t where (cor_pro='$ema')");
			$texto="<h1>Correo Electrónico</h1>";
			if ($obj_bd->numregistros > 0)
			{
				$texto='CORREO ELECTRÓNICO. \\n \\n Este Email ya se encuentra registrado en otro empleado';
			}
			else
			{	
			
				@session_start();
				$usu=$_SESSION['ced_pro'];
			
				date_default_timezone_set("America/Bogota");
				
				$fec=date('Y/m/d', time());
				$hor=date('H:i', time());
	
				$obj_bd 	= new data();
				$campos 	= "ced_pro, nom_pro, ape_pro, fec_exp, lug_exp, gen, fec_nac, cor_pro, tip, usu, fec, hor, tip_doc, con_des_hum_adm, con_eco_adm, org_adm, coo_eva_per, jef_tra, jef_ser, coo_ser_soc"; 
				$valores	= "'$ced', '$nom', '$ape', '$fec_exp', '$lug_exp', '$gen', '$fec_nac','$ema', '$tip', '$usu', '$fec', '$hor', '$tip_doc', '$con_des_hum_adm', '$con_eco_adm', '$org_adm','$coo_eva_per','$jef_tra','$jef_ser','$coo_ser_soc'"; 
				$obj_bd->bd_insertar("m09t",$campos,$valores);

				$texto='CREACIÓN DE PERSONAL. \\n \\n El empleado se ha agregado de forma satisfactoria';
			}
		}

		print "<script>alert('".$texto."')</script>";
		$pag=$portal.'_personal';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
	}

	function coordinacion_personal_editar($portal)
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$cedenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$ced=$obj_fun->decrypt($cedenc);
		$pag=$obj_fun->encrypt($portal."_personal_formulario_guardar");

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m09t where (ced_pro='$ced')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$texto="
				<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
					<div id='encabezado'><h2>Modificar Empleado $ano</h2></div>
					<div id='formulario' style='width: 75%; display:inline-block;'>
						<input type='hidden' id='txtnue' name='txtnue' value='0'>
						<ul>
							<li>
							    <label for='cbotip_doc'>Tipo de Documento:</label>";
							    
							    $texto.="
							    <select name='cbotip_doc' id='cbotip_doc' required>
									<option value=''>...</option>";
								$obj_bd2 = new data();
								$obj_bd2->bd_base_gen();
								$obj_bd2->bd_consultar("SELECT cod, des FROM m25t order by cod");				
								if ($obj_bd2->numregistros > 0){		
									$i=1;
									while ($i<=$obj_bd2->numregistros){
										$registro2 = $obj_bd2->bd_extraer();		  
										$cod=$registro2["cod"];
										$des=$registro2["des"];
										$texto.="<option value='$cod'";if($cod==$r['tip_doc']){$texto.=" selected";}$texto.=">$des</option>";
										$i=$i+1;
									}
								}
								$texto.="</select>
					        </li>
							<li>
								<label for='txtced'>Número de Documento:</label>
								<input type='text' id='txtced' name='txtced' placeholder='Número de Documento' value='{$r['ced_pro']}' readonly/>
							</li>
							<li>
								<label for='txtfec_exp'>Fecha de Expedición:</label>
								<input type='date' id='txtfec_exp' name='txtfec_exp' value='{$r['fec_exp']}'/>
							</li>
							<li>
								<label for='txtlug_exp'>Lugar de Expedición:</label>
								<input type='text' id='txtlug_exp' name='txtlug_exp' placeholder='Ciudad' value='{$r['lug_exp']}' required/>
							</li>
							<li>
								<label for='txtape'>Apellidos:</label>
								<input type='text' id='txtape' name='txtape' placeholder='Apellidos' value='{$r['ape_pro']}' required/>
							</li>
							<li>
								<label for='txtnom'>Nombres:</label>
								<input type='text' id='txtnom' name='txtnom' placeholder='Nombres' value='{$r['nom_pro']}' required/>
							</li>
							<li>
								<label for='cbogen'>Sexo:</label>
								<select name='cbogen' id='cbogen' required/>
									<option value='' selected>Seleccione ...</option>
									<option value='M'";if($r['gen']=='M'){$texto.=" selected";}$texto.=">Masculino</option>
									<option value='F'";if($r['gen']=='F'){$texto.=" selected";}$texto.=">Femenino</option>
								</select>
							</li>
							<li>
								<label for='txtfec_nac'>Fecha de Nacimiento:</label>
								<input type='date' id='txtfec_nac' name='txtfec_nac' value='{$r['fec_nac']}' required/>
							</li>
							<li>
								<label for='txtema'>Email:</label>
								<input type='email' id='txtema' name='txtema' placeholder='usuario@".$this->title."' value='{$r['cor_pro']}' required autocomplete='off'/>
							</li>
							<li>
								<label for='cbotip'>Cargo:</label>
								<select name='cbotip' id='cbotip'/>
									<option value='0'";if($r['tip']=='0'){$texto.=" selected";}$texto.=">Secretaría</option>
									<option value='1'";if($r['tip']=='1'){$texto.=" selected";}$texto.=">Recepción</option>
									<option value='2'";if($r['tip']=='2'){$texto.=" selected";}$texto.=">Portería</option>
									<option value='3'";if($r['tip']=='3'){$texto.=" selected";}$texto.=">Tesorería</option>
									<option value='4'";if($r['tip']=='4'){$texto.=" selected";}$texto.=">Contabilidad</option>
									<option value='5'";if($r['tip']=='5'){$texto.=" selected";}$texto.=">Enfermería</option>
									<option value='6'";if($r['tip']=='6'){$texto.=" selected";}$texto.=">Personal Administrativo</option>
									<option value='7'";if($r['tip']=='7'){$texto.=" selected";}$texto.=">Servicios Generales</option>
									<option value='8'";if($r['tip']=='8'){$texto.=" selected";}$texto.=">Cartera</option>
									<option value='9'";if($r['tip']=='9'){$texto.=" selected";}$texto.=">Administrador(a) - Ecónomo</option>
									<option value='10'";if($r['tip']=='10'){$texto.=" selected";}$texto.=">Jefe de Mantenimiento</option>
									<option value='11'";if($r['tip']=='11'){$texto.=" selected";}$texto.=">Operario de Mantenimiento</option>
									<option value='12'";if($r['tip']=='12'){$texto.=" selected";}$texto.=">Jardinería</option>
									<option value='13'";if($r['tip']=='13'){$texto.=" selected";}$texto.=">Carpintería</option>
									<option value='14'";if($r['tip']=='14'){$texto.=" selected";}$texto.=">Conductor</option>
									<option value='15'";if($r['tip']=='15'){$texto.=" selected";}$texto.=">Audiovisuales</option>
									<option value='16'";if($r['tip']=='16'){$texto.=" selected";}$texto.=">Electricista</option>
									<option value='17'";if($r['tip']=='17'){$texto.=" selected";}$texto.=">Coordinación de Admisiones</option>
									<option value='18'";if($r['tip']=='18'){$texto.=" selected";}$texto.=">Trabajo Social</option>
									<option value='19'";if($r['tip']=='19'){$texto.=" selected";}$texto.=">Auxiliar Matrículas</option>
									<option value='20'";if($r['tip']=='20'){$texto.=" selected";}$texto.=">Coordinador SGC</option>
								</select>
							</li>
							<li>
								<label for='chkjef_tra'>Jefe de Transporte Escolar:</label>
								<input type='checkbox' id='chkjef_tra' name='chkjef_tra' value='1'";if($r['jef_tra']=='1'){$texto.=" checked";}$texto.="><label for='chkjef_tra' id='lblchkjef_tra'><span></span></label>
							</li>
							<li>
								<label for='chkjef_ser'>Jefe de Servicios Generales:</label>
								<input type='checkbox' id='chkjef_ser' name='chkjef_ser' value='1'";if($r['jef_ser']=='1'){$texto.=" checked";}$texto.="><label for='chkjef_ser' id='lblchkjef_ser'><span></span></label>
							</li>
							<li>
								<label for='chkcoo_eva_per'>Coordinador de Evaluación de Personal:</label>
								<input type='checkbox' id='chkcoo_eva_per' name='chkcoo_eva_per' value='1'";if($r['coo_eva_per']=='1'){$texto.=" checked";}$texto.="><label for='chkcoo_eva_per' id='lblchkcoo_eva_per'><span></span></label>
							</li>
						</ul>
					</div>
					<div id='foto_formulario'>
						<div id='foto' style='position:relative'>";
		$archivo="img/fotos_".$_SESSION['ie']."/".$r['ced_pro'].".JPG";
		if(!file_exists($archivo)){
			$archivo="img/fotos_".$_SESSION['ie']."/".$r['ced_pro'].".jpg";
			if(!file_exists($archivo)){
				$archivo="img/sin_foto.jpg";
			}
		}
		$texto.="		<img src='".$archivo."' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
						</div>
					</div>
					<div id='encabezado'><h2>Admisión de Estudiantes</h2></div>
					<div id='formulario'>
						<ul>
							<li>
								<label for='chkorg_adm'>Coordinador de Admisiones:</label>
								<input type='checkbox' id='chkorg_adm' name='chkorg_adm' value='1'";if($r['org_adm']=='1'){$texto.=" checked";}$texto.="><label for='chkorg_adm' id='lblchkorg_adm'><span></span></label>
							</li>
							<li>
								<label for='chkcon_des_hum_adm'>Emite Concepto Pedagógico:</label>
								<input type='checkbox' id='chkcon_des_hum_adm' name='chkcon_des_hum_adm' value='1'";if($r['con_des_hum_adm']=='1'){$texto.=" checked";}$texto.="><label for='chkcon_des_hum_adm' id='lblchkcon_des_hum_adm'><span></span></label>
							</li>
							<li>
								<label for='chkcon_eco_adm'>Emite Concepto Económico:</label>
								<input type='checkbox' id='chkcon_eco_adm' name='chkcon_eco_adm' value='1'";if($r['con_eco_adm']=='1'){$texto.=" checked";}$texto.="><label for='chkcon_eco_adm' id='lblchkcon_eco_adm'><span></span></label>
							</li>
						</ul>
					</div>
					<div id='encabezado'><h2>Servicio Social</h2></div>
					<div id='formulario'>
						<ul>
							<li>
								<label for='chkcoo_ser_soc'>Coordinador de Servicio Social:</label>
								<input type='checkbox' id='chkcoo_ser_soc' name='chkcoo_ser_soc' value='1'";if($r['coo_ser_soc']=='1'){$texto.=" checked";}$texto.="><label for='chkcoo_ser_soc' id='lblchkcoo_ser_soc'><span></span></label>
							</li>
							<li><br></li>";
				if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')||($_SESSION['categoria']=='Administrador')||($_SESSION['categoria']=='rector')){				
					$texto.="
							<li>
								<button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
							</li>";
				}
				$texto.="</ul>
					</div>
				</form>		
			";
		}
		return $texto;	
	}

	function coordinacion_personal_eliminar($portal)
	{
		$cedenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$ced=$obj_fun->decrypt($cedenc);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m09t where (ced_pro='$ced')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$ced		=trim($r['ced_pro']);
			$ape		=trim($r['ape_pro']);
			$nom		=trim($r['nom_pro']);
			$cor		=trim($r['cor_pro']);
			$nom_usu	=trim($r['nom_usu']);
			$pas		=trim($r['pas']);
			$tip		=trim($r['tip']);
			$fec_reg	=trim($r['fec_reg']);
			$hor_reg	=trim($r['hor_reg']);
			$fec_nac	=trim($r['fec_nac']);
			$gen		=trim($r['gen']);
			$tip_doc	=trim($r['tip_doc']);

			@session_start();
			$usu=$_SESSION['ced_pro'];
		
			date_default_timezone_set("America/Bogota");
			
			$fec=date('Y/m/d', time());
			$hor=date('H:i', time());

		
			$obj_bd 	= new data();
			$campos 	= "ced_pro, nom_pro, ape_pro, cor_pro, nom_usu, pas, tip, usu, fec, hor, fec_reg, hor_reg, fec_nac, gen, tip_doc";
			$valores	= "'$ced', '$nom', '$ape','$cor', '$nom_usu', '$pas', '$tip', '$usu', '$fec', '$hor', '$fec_reg', '$hor_reg', '$fec_nac', '$gen', '$tip_doc'";
			$obj_bd->bd_insertar("m09t_eli",$campos,$valores);

			$obj_bd 	= new data();
			$condicion 	= "ced_pro='$ced'";
			$obj_bd->bd_eliminar("m09t",$condicion);

			$obj_fun= new functions();
			$texto='ELIMINACIÓN DE EMPLEADO. \\n \\n El empleado se ha eliminado de forma satisfactoria';
			$pag=$portal.'_personal';
			print "<script>alert('".$texto."')</script>";
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
		}
	}

	function coordinacion_personal_contrato($portal)
	{
		$obj_fun= new functions();
		$var_cp=explode(";",$_REQUEST['c']);
		$cedenc=$var_cp[0];
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ini_con=date("Y-m-d",strtotime($ano."/01/01"));
		$fin_con=date("Y-m-d",strtotime($ano."/12/31"));

		$ced=$obj_fun->decrypt($cedenc);
		$pag=$obj_fun->encrypt($portal."_personal_contrato_guardar");

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m09t where (ced_pro='$ced')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();

			$obj_bd1 = new data();
			$obj_bd1->bd_consultar("Select * from m28t where (ced_pro='$ced')");
			if ($obj_bd1->numregistros > 0)
			{
				$r1 = $obj_bd1->bd_extraer();
				$fec_ing=$r1['fec_ing'];
				$ini_con=$r1['ini_con'];
				$fin_con=$r1['fin_con'];
			}
			$texto="<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
					<div id='encabezado'><h2>Contrato Personal $ano</h2></div>
					<div id='formulario' style='width: 75%; display:inline-block;'>
						<ul>
							<li>
								<label for='txtced'>Cédula:</label>
								<input type='text' id='txtced' name='txtced' placeholder='Cédula' value='{$r['ced_pro']}' readonly/>
							</li>
							<li>
								<label for='txtape'>Apellidos:</label>
								<input type='text' id='txtape' name='txtape' placeholder='Apellidos' value='{$r['ape_pro']}' readonly/>
							</li>
							<li>
								<label for='txtnom'>Nombres:</label>
								<input type='text' id='txtnom' name='txtnom' placeholder='Nombres' value='{$r['nom_pro']}' readonly/>
							</li>
							<li>
								<label for='txtfec_ing'>Fecha de Ingreso:</label>
								<input type='date' id='txtfec_ing' name='txtfec_ing' value='{$fec_ing}' required/>
							</li>
							<li>
								<label for='txtini_con'>Fecha de Inicio de Contrato:</label>
								<input type='date' id='txtini_con' name='txtini_con' value='{$ini_con}' required/>
							</li>
							<li>
								<label for='txtfin_con'>Fecha de Finalización de Contrato:</label>
								<input type='date' id='txtfin_con' name='txtfin_con' value='{$fin_con}' required/>
							</li>
							<li>
								<label for='txtesp'>Especialidad:</label>
								<input type='text' id='txtesp' name='txtesp' value='{$r1['esp']}' required/>
							</li>
							<li>
								<label for='txtcar'>Cargo:</label>
								<select id='txtcar' name='txtcar' onChange='Agregar_opcion_select(this.id)' required>
									  <option value=''>Seleccione una opción</option>
									  <option value='-'>Agregar ...</option>";
							$obj_bd3 = new data ();
							$obj_bd3->bd_consultar("SELECT car FROM m28t group by car order by car");				
							if ($obj_bd3->numregistros > 0){	
								$j=0;
								while ($j<$obj_bd3->numregistros){
									$registro3 = $obj_bd3->bd_extraer();		  
									$car=trim($registro3["car"]);
									$texto.="<option value='$car'";if($car==$r1['car']){$texto.=" selected";}$texto.=">$car</option>";
									$j++;
								}
							}
							$texto.="</select>
							</li>
							<li>
								<label for='txtfor_con'>Forma de Contrato:</label>
								<input type='text' id='txtfor_con' name='txtfor_con' value='{$r1['for_con']}' required/>
							</li>
							<li>
								<label for='txtdir'>Dirección:</label>
								<input type='text' id='txtdir' name='txtdir' value='{$r1['dir']}' required/>
							</li>
							<li>
								<label for='txttel'>Teléfono:</label>
								<input type='text' id='txttel' name='txttel' value='{$r1['tel']}' required/>
							</li>
							<li>
								<label for='txtcel'>Celular:</label>
								<input type='text' id='txtcel' name='txtcel' value='{$r1['cel']}' required/>
							</li>
							<li><br></li>
							<div id='encabezado'><h2>Contacto en caso de emergencia</h2></div>
							<li>
								<label for='txtcon_adi'>Nombre:</label>
								<input type='text' id='txtcon_adi' name='txtcon_adi' value='{$r1['nom_con_eme']}' onBlur='validar_parentesco_con_adi(this.id,&quot;1&quot;)'/>
							</li>
							<li>
								<label for='txttel_con_adi'>Teléfono:</label>
								<input type='text' id='txttel_con_adi' name='txttel_con_adi' value='{$r1['tel_con_eme']}' ";if($r1['nom_con_eme']!=""){$texto.=" required";}$texto.="/>
							</li>
							<li>
							    <label for='txtpar_con_adi'>Parentesco:</label>
								    <select name='txtpar_con_adi' id='txtpar_con_adi' onChange='validar_otro_parentesco_con_adi(this.id,&quot;$requerido&quot;)'";if($r1['nom_con_eme']!=""){$texto.=" required";}$texto.=">
										<option value=''>...</option>";
									$obj_bd2 = new data();
									$obj_bd2->bd_base_gen();
									$obj_bd2->bd_consultar("SELECT des FROM c61t order by id");				
									if ($obj_bd2->numregistros > 0){		
										$i=1;
										while ($i<=$obj_bd2->numregistros){
											$registro2 = $obj_bd2->bd_extraer();		  
											$des=$registro2["des"];
											$texto.="<option value='$des'";if($des==$r1['par_con_eme']){$texto.=" selected";}$texto.=">$des</option>";
											$i=$i+1;
										}
									}
							$texto.="</select>
					        </li>";
		if($r1['par_con_eme']=='Otro'){
			$texto.="		<li id='liotr_par_con_adi' style='display: block;'>";
		}else{
			$texto.="		<li id='liotr_par_con_adi' style='display: none;'>";
		}
		$texto.="				<label for='txtotr_par_con_adi' style='text-align: right;'>Cual?</label>
						        <input type='text' id='txtotr_par_con_adi' name='txtotr_par_con_adi' value='{$r1['otr_par_con_eme']}' ";if($r1['par_con_eme']=='Otro'){$texto.=" ".$requerido;}$texto.="/>
						    </li>
							<li><br></li>
							<li>
								<button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
							</li>
						</ul>
					</div>
					<div id='foto_formulario'>
						<div id='foto' style='position:relative'>";
		$archivo="img/fotos_".$_SESSION['ie']."/".$r['ced_pro'].".JPG";
		if(!file_exists($archivo)){
			$archivo="img/fotos_".$_SESSION['ie']."/".$r['ced_pro'].".jpg";
			if(!file_exists($archivo)){
				$archivo="img/sin_foto.jpg";
			}
		}
		$texto.="			<img src='".$archivo."' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
						</div>
					</div>
					<div id='encabezado'><h2>Estudios Realizados</h2></div>
					<div id='listado' style='width:95%;'>
						<ul>
							<li>
								<div id='col0' style='width:15%'><h4>Tipo</h4></div>
								<div id='col1' style='width:45%'><h4>Estudio</h4></div>
								<div id='col2' style='width:35%'><h4>Institución</h4></div>
							</li>
						</ul>
					</div>
					<div id='formulario' style='width:95%;'>
						<ul id='detalle1'>";
					$i=0;
				    $obj_bd2 = new data ();
					$obj_bd2->bd_consultar("SELECT * FROM m29t where (ced_pro='$ced') order by tip, id");				
					if ($obj_bd2->numregistros > 0){
						while ($i<$obj_bd2->numregistros){
							$registro2 = $obj_bd2->bd_extraer();		  
							$tip=trim($registro2["tip"]);
							$est=$registro2["est"];
							$ins=$registro2["ins"];

							$texto.="
							<li>
								<select style='width: 15%;' id='txttip".$i."' name='txttip".$i."' onChange='Agregar_opcion_select(this.id)' required>
									  <option value=''>Seleccione una opción</option>
									  <option value='-'>Agregar ...</option>";
							$obj_bd3 = new data ();
							$obj_bd3->bd_consultar("SELECT tip FROM m29t group by tip order by tip");				
							if ($obj_bd3->numregistros > 0){	
								$j=0;
								while ($j<$obj_bd3->numregistros){
									$registro3 = $obj_bd3->bd_extraer();		  
									$tipo=trim($registro3["tip"]);
									$texto.="<option value='$tipo'";if($tipo==$tip){$texto.=" selected";}$texto.=">$tipo</option>";
									$j++;
								}
							}
							$texto.="</select>
						        <input style='width: 45%;' type='text' id='txtest".$i."' name='txtest".$i."' value='{$est}'/>
						        <input style='width: 35%;' type='text' id='txtins".$i."' name='txtins".$i."' value='{$ins}'/>
						     </li>";
						   	
							$i++;
						}
						
					}
					$texto.="<input id='txtcon' name='txtcon' type='hidden' value='$i'/>";
					$obj_bd3 = new data ();
					$obj_bd3->bd_consultar("SELECT tip FROM m29t group by tip order by tip");				
					if ($obj_bd3->numregistros > 0){
						$mat_tip="";		
						$j=1;
						while ($j<=$obj_bd3->numregistros){
							$registro3 = $obj_bd3->bd_extraer();		  
							$tipo=trim($registro3["tip"]);
							$mat_tip.=$tipo.";";
							$j++;
						}
					}
					$texto.="
						</ul>
						<br>
						<button type='button' class='bot_for' name = 'agregar' onclick='estudio_crear(&quot;$mat_tip&quot;)'><i class='fa fa-plus fa-fw'></i> Estudio</button>
					</div>

				</form>	
			";
		}
		return $texto;	
	}

	function coordinacion_personal_contrato_guardar($portal)
	{	
		$ced	=trim($_POST['txtced']);
		$fec_ing=trim($_POST['txtfec_ing']);
		$ini_con=trim($_POST['txtini_con']);
		$fin_con=trim($_POST['txtfin_con']);
		$esp	=trim($_POST['txtesp']);
		$dir	=trim($_POST['txtdir']);
		$tel	=trim($_POST['txttel']);
		$cel	=trim($_POST['txtcel']);
		$car	=trim($_POST['txtcar']);
		$for_con=trim($_POST['txtfor_con']);
		$nom_con_eme=trim($_POST['txtcon_adi']);
		$tel_con_eme=trim($_POST['txttel_con_adi']);
		$par_con_eme=trim($_POST['txtpar_con_adi']);
		$otr_par_con_eme=trim($_POST['txtotr_par_con_adi']);
		if($nom_con_eme==""){
			$par_con_eme="";
			$otr_par_con_eme="";
		}else{
			if($par_con_eme!="Otro"){
				$otr_par_con_eme="";	
			}
		}

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m28t where (ced_pro='$ced')");
		if ($obj_bd->numregistros > 0)
		{
			$obj_bd2 	= new data();
			$condicion 	= "ced_pro='$ced'"; 
			$valores	= "ini_con='$ini_con',fin_con='$fin_con', esp='$esp', dir='$dir', tel='$tel', cel='$cel', car='$car', for_con='$for_con', fec_ing='$fec_ing', nom_con_eme='$nom_con_eme', tel_con_eme='$tel_con_eme', par_con_eme='$par_con_eme', otr_par_con_eme='$otr_par_con_eme'"; 
			$obj_bd2->bd_modificar_cond("m28t",$valores,$condicion);

			$condicion="(ced_pro='".$ced."')";
			$obj_bd2 = new data ();
			$obj_bd2->bd_eliminar_cond('m29t', $condicion);

			$can=$_POST["txtcon"];
			for($i=0;$i<$can;$i++){
				$tip=trim($_POST['txttip'.$i]);
				if($tip!=""){
					$est=trim($_POST['txtest'.$i]);
					$ins=trim($_POST['txtins'.$i]);

					$obj_bd2 = new data ();
					$campos="ced_pro, tip, est, ins";
					$valores="'$ced', '$tip', '$est', '$ins'";
					$obj_bd2->bd_insertar('m29t',$campos,$valores);
				}
			}

			$texto='MODIFICACIÓN DE CONTRATO. \\n \\n Los datos del empleado se han modificado de forma satisfactoria';
		}else{	
			$obj_bd 	= new data();
			$campos 	= "ced_pro, ini_con, fin_con, esp, dir, tel, cel, car, for_con, fec_ing, nom_con_eme, tel_con_eme, par_con_eme, otr_par_con_eme"; 
			$valores	= "'$ced', '$ini_con', '$fin_con', '$esp', '$dir', '$tel', '$cel', '$car', '$for_con', '$fec_ing','$nom_con_eme','$tel_con_eme','$par_con_eme','$otr_par_con_eme'"; 
			$obj_bd->bd_insertar("m28t",$campos,$valores);

			$can=$_POST["txtcon"];
			for($i=0;$i<$can;$i++){
				$tip=trim($_POST['txttip'.$i]);
				if($tip!=""){
					$est=trim($_POST['txtest'.$i]);
					$ins=trim($_POST['txtins'.$i]);

					$obj_bd2 = new data ();
					$campos="ced_pro, tip, est, ins";
					$valores="'$ced', '$tip', '$est', '$ins'";
					$obj_bd2->bd_insertar('m29t',$campos,$valores);
				}
			}

			$texto='CONTRATO DE PERSONAL. \\n \\n Datos del contrato del empleado se han agregado de forma satisfactoria';
		}
		
		$obj_fun= new functions();
		print "<script>alert('".$texto."')</script>";
		$pag=$portal.'_personal';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
	}

	function coordinacion_personal_asignar_matriculas($portal)
	{
		$obj_fun= new functions();
		$var_cp=explode(";",$_REQUEST['c']);
		$cedenc=$var_cp[0];
		
		@session_start();

		$ced=$obj_fun->decrypt($cedenc);
		$pag=$obj_fun->encrypt($portal."_personal_asignar_matriculas_guardar");
		$pag1=$obj_fun->encrypt($portal."_personal_asignar_matriculas_desvincular");

		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd3 = new data ();
		$obj_bd4 = new data ();
		$obj_bd4->bd_base_gen();

		$obj_bd->bd_consultar("Select * from m09t where (ced_pro='$ced')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			
			$obj_bd1->bd_consultar("Select * from v64t where (ced_pro='$ced')");
			if ($obj_bd1->numregistros > 0)
			{
				$r1 = $obj_bd1->bd_extraer();
				$sec=$r1['sec'];
				$gra=$r1['gra'];
				$nue=$r1['nue'];
			}
			$texto="<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
					<div id='encabezado'><h2>Asignar Empleado a Matrículas $ano</h2></div>
					<div id='formulario' style='width: 75%; display:inline-block;'>
						<ul>
							<li>
								<label for='txtced'>Cédula:</label>
								<input type='text' id='txtced' name='txtced' placeholder='Cédula' value='{$r['ced_pro']}' readonly/>
							</li>
							<li>
								<label for='txtape'>Apellidos:</label>
								<input type='text' id='txtape' name='txtape' placeholder='Apellidos' value='{$r['ape_pro']}' readonly/>
							</li>
							<li>
								<label for='txtnom'>Nombres:</label>
								<input type='text' id='txtnom' name='txtnom' placeholder='Nombres' value='{$r['nom_pro']}' readonly/>
							</li>
							<li>
								<label for='cbosec'>Sección a Matricular:</label>
								<select name='cbosec' id='cbosec' onChange='cambiarNivelesAsignarMaestros(this.id)' required/>
									<option value='' selected>Seleccione una sección ...</option>
									<option value='0' ";if($r1['sec']=='0'){$texto.="selected";}$texto.=">Preescolar</option>
									<option value='1' ";if($r1['sec']=='1'){$texto.="selected";}$texto.=">Preescolar-5°</option>
									<option value='2' ";if($r1['sec']=='2'){$texto.="selected";}$texto.=">1°-5°</option>
									<option value='3' ";if($r1['sec']=='3'){$texto.="selected";}$texto.=">6°-11°</option>
									<option value='4' ";if($r1['sec']=='4'){$texto.="selected";}$texto.=">1°-11°</option>
									<option value='5' ";if($r1['sec']=='5'){$texto.="selected";}$texto.=">Preescolar-11°</option>
									<option value='6' ";if($r1['sec']=='6'){$texto.="selected";}$texto.=">Preescolar-2°</option>
									<option value='7' ";if($r1['sec']=='7'){$texto.="selected";}$texto.=">3°-5°</option>										
									<option value='8' ";if($r1['sec']=='8'){$texto.="selected";}$texto.=">6°-8°</option>
									<option value='9' ";if($r1['sec']=='9'){$texto.="selected";}$texto.=">9-11°</option>
								</select>
							</li>
							<li>
								<label for='cboniv'>Nivel a Matricular:</label>
								<select name='cboniv' id='cboniv' onChange='cambiarGruposAsignarMaestros(this.id)' required/>";
			switch ($r1['sec']) {
				case '0':
					$sql_niv = "Select * from m27t where val<=0 order by val";
					break;
				case '1':
					$sql_niv = "Select * from m27t where val<=5 order by val";
					break;
				case '2':
					$sql_niv = "Select * from m27t where (val>=1) and (val<=5) order by val";
					break;
				case '3':
					$sql_niv = "Select * from m27t where (val>=6) and (val<=11) order by val";
					break;
				case '4':
					$sql_niv = "Select * from m27t where (val>=1) and (val<=11) order by val";
					break;
				case '5':
					$sql_niv = "Select * from m27t where val<=11 order by val";
					break;
				case '6':
					$sql_niv = "Select * from m27t where val<=2 order by val";
					break;
				case '7':
					$sql_niv = "Select * from m27t where (val>=3) and (val<=5) order by val";
					break;
				case '8':
					$sql_niv = "Select * from m27t where (val>=6) and (val<=8) order by val";
					break;
				case '9':
					$sql_niv = "Select * from m27t where (val>=9) and (val<=11) order by val";
					break;
				
			}
			if(isset($r1['sec'])&&($r1['sec']!="")){
				$obj_bd4->bd_consultar($sql_niv,"no");
				if($obj_bd4->numregistros>0){
					$i_niv=0;
					$texto.="		<option value='' selected>Seleccione un nivel ...</option>
									<option value='-99' ";if($r1['niv']=='-99'){$texto.="selected";}$texto.=">Todos</option>";
					while ($i_niv<$obj_bd4->numregistros) {
						$reg_niv = $obj_bd4->bd_extraer();

						$texto.="	<option value='".$reg_niv['val']."' ";if($r1['niv']==$reg_niv['val']){$texto.="selected";}$texto.=">".$reg_niv['des']."</option>";

						$i_niv++;
					}

				}
			}else{
				$texto.="			<option value='' selected>Seleccione una sección ...</option>";
			}					
			$texto.="			</select>
							</li>
							<li>
								<label for='cbogru'>Grupo a Matricular:</label>
								<select name='cbogru' id='cbogru' required/>";
			if(isset($r1['niv'])&&($r1['niv']!="")){
				if($r1['niv']=="-99"){
					$texto.="			<option value='-99' selected>Todos</option>";
				}else{
					switch ($r1['niv']) {
						case '-99':
							switch ($r1['sec']) {
								case '0':
									$sql_gru = "Select * from m03t where niv<=0 order by CAST(niv AS SIGNED), gru";
									break;
								case '1':
									$sql_gru = "Select * from m03t where niv<=5 order by CAST(niv AS SIGNED), gru";
									break;
								case '2':
									$sql_gru = "Select * from m03t where (niv>=1) and (niv<=5) order by CAST(niv AS SIGNED), gru";
									break;
								case '3':
									$sql_gru = "Select * from m03t where (niv>=6) and (niv<=11) order by CAST(niv AS SIGNED), gru";
									break;
								case '4':
									$sql_gru = "Select * from m03t where (niv>=1) and (niv<=11) order by CAST(niv AS SIGNED), gru";
									break;
								case '5':
									$sql_gru = "Select * from m03t where niv<=11 order by CAST(niv AS SIGNED), gru";
									break;
								case '6':
									$sql_gru = "Select * from m03t where niv<=2 order by CAST(niv AS SIGNED), gru";
									break;
								case '7':
									$sql_gru = "Select * from m03t where (niv>=3) and (niv<=5) order by CAST(niv AS SIGNED), gru";
									break;
								case '8':
									$sql_gru = "Select * from m03t where (niv>=6) and (niv<=8) order by CAST(niv AS SIGNED), gru";
									break;
								case '9':
									$sql_gru = "Select * from m03t where (niv>=9) and (niv<=11) order by CAST(niv AS SIGNED), gru";
									break;
							}
							break;
						default:
							$sql_gru = "Select * from m03t where niv='".$r1['niv']."' order by CAST(niv AS SIGNED), gru";
							break;
						
					}
					
					$obj_bd->bd_consultar($sql_gru,"no");
					if($obj_bd->numregistros>0){
						$i_gru=0;
						$texto.="		<option value='' selected>Seleccione un grupo ...</option>
										<option value='-99' ";if($r1['gru']=='-99'){$texto.="selected";}$texto.=">Todos</option>";
						while ($i_gru<$obj_bd->numregistros) {
							$reg_gru = $obj_bd->bd_extraer();

							$texto.="	<option value='".$reg_gru['gru']."' ";if($r1['gru']==$reg_gru['gru']){$texto.="selected";}$texto.=">".$reg_gru['gru']."</option>";

							$i_gru++;
						}

					}
				}
			}else{
				$texto.="			<option value='' selected>Seleccione una sección ...</option>";
			}					
			$texto.="			</select>
							</li>
							<li>
								<label for='chknue'>Matricular Nuevos:</label>
								<input type='checkbox' id='chknue' name='chknue' value='1'";if($r1['nue']=='1'){$texto.=" checked";}$texto.="><label for='chknue' id='lblchknue'><span></span></label>
							</li>
							<li>
								<label for='cbotip'>Tipo:</label>
								<select name='cbotip' id='cbotip' required/>
									<option value='0' ";if($r1['tip']=='0'){$texto.="selected";}$texto.=">Solo Presencial</option>
									<option value='1' ";if($r1['tip']=='1'){$texto.="selected";}$texto.=">Solo Virtual</option>
									<option value='2' ";if($r1['tip']=='2'){$texto.="selected";}$texto.=">Ambos</option>
								</select>
							</li>
							<li><br></li>";
		if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')||($_SESSION['rec']=='1')||($_SESSION['categoria']=='Administrador')){
			$texto.="		<li>	
								<button type='submit' class='bot_for'><i class='fas fa-save'></i> Asignar Empleado</button>";
			if(!empty($r1)){
				$texto.="		<button type='button' class='bot_for' style='float: right;' onclick='desvincular_matrículas(&quot;$pag1&quot;)'><i class='fas fa-close'></i> Desvincular de Matrículas</button>";
			}
			$texto.="		</li>";
		}
		$texto.="		
						</ul>
					</div>
				</form>	
			";
		}
		return $texto;	
	}

	function coordinacion_personal_asignar_matriculas_guardar($portal)
	{	
		date_default_timezone_set("America/Bogota");
		
		$fec=date('Y/m/d H:i', time());

		@session_start();
		$nom_usu = $_SESSION['nom_usu'];

		$ced	=trim($_POST['txtced']);
		$sec	=trim($_POST['cbosec']);
		$niv	=trim($_POST['cboniv']);
		$gru	=trim($_POST['cbogru']);
		$nue	=trim($_POST['chknue']);
		$tip	=trim($_POST['cbotip']);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from v64t where (ced_pro='$ced')");
		if ($obj_bd->numregistros > 0)
		{
			$obj_bd2 	= new data();
			$condicion 	= "ced_pro='$ced'"; 
			$valores	= "sec='$sec', niv='$niv', gru='$gru', nue='$nue', tip='$tip', fec_cre='$fec', usu_cre='$nom_usu'"; 
			$obj_bd2->bd_modificar_cond("v64t",$valores,$condicion);

			$texto='ASIGNACIÓN A MATRÍCULAS. \\n \\n El empleado ha sido asignado satisfactoriamente.';
		}else{	
			$obj_bd2 	= new data();
			$campos 	= "ced_pro, sec, niv, gru, nue, tip, fec_cre, usu_cre"; 
			$valores	= "'$ced', '$sec', '$niv', '$gru', '$nue', '$tip', '$fec', '$nom_usu'"; 
			$obj_bd2->bd_insertar("v64t",$campos,$valores,"no");		

			$texto='ASIGNACIÓN A MATRÍCULAS. \\n \\n El empleado ha sido asignado satisfactoriamente.';
		}
		
		$obj_fun= new functions();
		print "<script>alert('".$texto."')</script>";
		$pag=$portal.'_personal';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
	}

	function coordinacion_personal_asignar_matriculas_desvincular($portal)
	{	
		date_default_timezone_set("America/Bogota");
		
		$fec=date('Y/m/d H:i', time());

		@session_start();
		$nom_usu = $_SESSION['nom_usu'];

		$ced	=trim($_REQUEST['ced']);
		$sec	=trim($_POST['cbosec']);
		$nue	=trim($_POST['chknue']);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from v64t where (ced_pro='$ced')");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();

			$campos 	= "ced_pro, sec, nue, fec_cre, usu_cre"; 
			$valores	= "'$ced', '{$registro['sec']}', '{$registro['nue']}', '$fec', '$nom_usu'"; 
			$obj_bd->bd_insertar("v64t_eli",$campos,$valores,"no");

			$condicion 	= "ced_pro='$ced'"; 
			$obj_bd->bd_eliminar_cond("v64t",$condicion,"no");

			$texto='DESVINCULACIÓN DE MATRÍCULAS. \\n \\n El empleado ha sido desvinculado satisfactoriamente.';
		}
		
		$obj_fun= new functions();
		print "<script>alert('".$texto."')</script>";
		$pag=$portal.'_personal';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
	}

	function coordinacion_personal_carpeta(){
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("coordinacion_maestros");

		

		$ced=$obj_fun->decrypt($_REQUEST['c']);
		$obj_bd = new data();
		$obj_bd1 = new data();
		
		$obj_bd1->bd_base_gen();

		$texto="
			<div id='encabezado'><h2>Carpeta Virtual del Personal Administrativo</h2></div>";

		$obj_bd->bd_consultar("Select * from m09t where (ced_pro=".$ced.")");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$ape1=$registro["ape_pro"];
			$nom1=$registro["nom_pro"];
			$cor_pro=$registro["cor_pro"];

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
						<li style='display: inline-block; width: 22%'>
							<label>Cédula:</label>
							<input type='text' readonly value='$ced'>
						</li>
						<li style='display: inline-block; width: 42%'>
							<label>Nombre:</label>
							<input type='text' readonly value='".$ape1." ".$nom1."'>
						</li>
						<li style='display: inline-block; width: 32%'>
							<label>Correo:</label>
							<input type='text' readonly value='$cor_pro'>
						</li>
					</ul>
				</div>";

			$texto.="
				<div style='vertical-align: top;'>
					<div class='contenedor_carpetas' style='display:inline-block;'>";

			$directorio = str_replace(
			    ['á', 'é', 'í', 'ó', 'ú', 'ñ','Á', 'É', 'Í', 'Ó', 'Ú', 'Ñ', ' '],
			    ['a', 'e', 'i', 'o', 'u', 'n','A', 'E', 'I', 'O', 'U', 'N', '_'],
			    $ced
			);		
			$carpeta = "uploads/".$_SESSION['ie'];
			if(!file_exists($carpeta)){
				mkdir($carpeta);
			}

			$carpeta = "uploads/".$_SESSION['ie']."/administrativo";
			if(!file_exists($carpeta)){
				mkdir($carpeta);
			}

			$carpeta1 = "uploads/".$_SESSION['ie']."/administrativo/".$ced;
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
								title='Agregar una Carpeta a ".$carpeta."'>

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
								        <input type='file' name='txtnom_arc_car[]' id='txtnom_arc_car' accept='image/*,.pdf' multiple required>
								    </li>
									<li>
										<button type='button' class='bot_for' id='anterior' onclick='ocultar_modal(&quot;contenedor_car_archivo&quot;)'><i class='fas fa-times-circle'></i> Cancelar</button>
										<button type='button' class='bot_for'onclick='SubirArchivoCarpeta()'><i class='fas fa-save'></i> Enviar</button>
									</li>
									<li>
										<div id='contenedor_progreso' class='progreso-contenedor'>
											<div id='barra_progreso' class='progreso-barra'>
												<span id='texto_progreso'>0%</span>
											</div>
										</div>
									</li>
								</ul>
							</form>
						</div>
					</div>
				</div>";
		}

		return $texto;
	}

	function coordinacion_personal_papelera($portal)
	{
		$ced=$_POST['txtbus'];
		@session_start();
		$tip=$_SESSION['tip'];
		$ano=$_SESSION['ano_lec'];

		if(isset($_REQUEST['l'])){$letra=$_REQUEST['l'];}
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt($portal.'_personal_papelera');

		$texto="<div id='superior_lista'>";
		$texto.="	
					<div id='buscar'>
						<form name='frmbuscar' id='frmbuscar' method='post' action='page.php?p=$pag'>
							<Button type='Submit' class='bot_for'>Buscar Cédula</button>
							<input type='text' id='txtbus' name='txtbus' placeholder='ced' required autocomplete='on'/>
						</form>
					</div>
				</div>";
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
				$texto.="<div id='encabezado_lista'><h2>Empleados Eliminados $ano</h2></div>";
			}
			else
			{
				$texto.="<div id='encabezado_lista'><h2>Empleados Eliminados Filtrados por $letra $ano</h2></div>";
			}
		}else{
			$texto.="<div id='encabezado_lista'><h2>Empleados Eliminados Filtrados por $ced $ano</h2></div>";
		}
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		if($ced==""){
			$obj_bd->bd_consultar("Select * from m09t_eli where (ape_pro like '".$letra."%') order by ape_pro");
		}else{
			$obj_bd->bd_consultar("Select * from m09t_eli where (ced_pro like '".$ced."%') order by ced_pro");
		}
		
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:27%'><h4>Cédula</h4></div>
						 <div id='col2' style='width:60%'><h4>Nombre</h4></div>";
			$texto.="<div id='col3' style='width:3%'><img src='img/vista.png' width='20' height='20' title='Señale un registro para consultar'></div>
						 <div id='col4' style='width:3%'><img src='img/restaurar.png' width='20' height='20' title='Señale un registro para Restaurar'></div>";
			
			$texto.="</li>";
			
			$pag=$obj_fun->encrypt($portal.'_personal_papelera_consultar');
			$pag1=$obj_fun->encrypt($portal.'_personal_papelera_restaurar');
			$men='RESTAURAR';
			
			$i=1;
			$fondo=false;
			$fila=0;
			$tot_ti=2;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$ced=$registro["ced_pro"];
				$cedenc=$obj_fun->encrypt($ced);
				$ape1=$registro["ape_pro"];
				$nom1=$registro["nom_pro"];
				
				$nombre = $ape1." ".$nom1;
				
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:27%'>$ced</div>
							 <div id='col2' style='width:60%; text-align:left'>$nombre</div>";
				$texto.="<div id='col3' style='width:3%'><a href='page.php?p=$pag&c=$cedenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/vista.png' width='20' height='20' title='Consultar registro'></a></div>
							 <div id='col4' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag1&quot;,&quot;$cedenc&quot;)'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/restaurar.png' width='20' height='20' title='Restaurar registro'></a></div>";
				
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
	function coordinacion_personal_papelera_consultar($portal)
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$cedenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$ced=$obj_fun->decrypt($cedenc);
		$pag=$obj_fun->encrypt($portal."_personal_papelera");

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m09t_eli where (ced_pro='$ced')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$texto="
				<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
					<div id='encabezado'><h2>Consultar Empleado Eliminado $ano</h2></div>
					<div id='formulario' style='width:75%; display:inline-block;'>
						<input type='hidden' id='txtnue' name='txtnue' value='0'>
						<ul>
							<li>
								<label for='txtced'>Cédula:</label>
								<input type='text' id='txtced' name='txtced' placeholder='Cédula' value='{$r['ced_pro']}' readonly/>
							</li>
							<li>
								<label for='txtape'>Apellidos:</label>
								<input type='text' id='txtape' name='txtape' placeholder='Apellidos' value='{$r['ape_pro']}' readonly/>
							</li>
							<li>
								<label for='txtnom'>Nombres:</label>
								<input type='text' id='txtnom' name='txtnom' placeholder='Nombres' value='{$r['nom_pro']}' readonly/>
							</li>
							<li>
								<label for='txtema'>Email:</label>
								<input type='email' id='txtema' name='txtema' placeholder='usuario@".$this->title."' value='{$r['cor_pro']}' readonly/>
							</li>
							<li>
								<label for='cbotip'>Cargo:</label>
								<select name='cbotip' id='cbotip' readonly/>
									<option value='0'";if($r['tip']=='0'){$texto.=" selected";}$texto.=">Secretaría</option>
									<option value='1'";if($r['tip']=='1'){$texto.=" selected";}$texto.=">Recepción</option>
									<option value='2'";if($r['tip']=='2'){$texto.=" selected";}$texto.=">Portería</option>
									<option value='3'";if($r['tip']=='3'){$texto.=" selected";}$texto.=">Tesorería</option>
									<option value='4'";if($r['tip']=='4'){$texto.=" selected";}$texto.=">Contabilidad</option>
									<option value='5'";if($r['tip']=='5'){$texto.=" selected";}$texto.=">Enfermería</option>
									<option value='6'";if($r['tip']=='6'){$texto.=" selected";}$texto.=">Personal Administrativo</option>
									<option value='7'";if($r['tip']=='7'){$texto.=" selected";}$texto.=">Servicios Generales</option>
									<option value='8'";if($r['tip']=='8'){$texto.=" selected";}$texto.=">Cartera</option>
								</select>
							</li>
							<li>
								<label for='txteli_por'>Eliminado Por:</label>
								<input type='text' id='txteli_por' name='txteli_por' value='{$r['usu']}' readonly/>
							</li>							
							<li>
								<label for='txtfec_eli'>Fecha Eliminado:</label>
								<input type='date' id='txtfec_eli' name='txtfec_eli' value='{$r['fec']}' readonly/>
							</li>							
							<li>
								<label for='txthor_eli'>Hora Eliminado:</label>
								<input type='text' id='txthor_eli' name='txthor_eli' value='{$r['hor']}' readonly/>
							</li>							
							<li><br></li>
							<li>
								<button type='submit' class='bot_for'>Regresar</button>
							</li>
						</ul>
					</div>
					<div id='foto_formulario'>
						<div id='foto' style='position:relative'>
							<img src='img/fotos_".$_SESSION['ie']."/".$r['ced_pro'].".JPG' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
						</div>
					</div>
				</form>		
			";
		}
		return $texto;	
	}
	function coordinacion_personal_papelera_restaurar($portal)
	{
		$cedenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$ced=$obj_fun->decrypt($cedenc);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m09t_eli where (ced_pro='$ced')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$ced		=trim($r['ced_pro']);
			$ape		=trim($r['ape_pro']);
			$nom		=trim($r['nom_pro']);
			$cor		=trim($r['cor_pro']);
			$nom_usu	=trim($r['nom_usu']);
			$pas		=trim($r['pas']);
			$tip		=trim($r['tip']);
			$fec_reg	=trim($r['fec_reg']);
			$hor_reg	=trim($r['hor_reg']);
			$fec_nac	=trim($r['fec_nac']);
			$gen		=trim($r['gen']);

			@session_start();
			$usu=$_SESSION['ced_pro'];
		
			date_default_timezone_set("America/Bogota");
			
			$fec=date('Y/m/d', time());
			$hor=date('H:i', time());

		
			$obj_bd 	= new data();
			$campos 	= "ced_pro, nom_pro, ape_pro, cor_pro, nom_usu, pas, tip, usu, fec, hor, fec_reg, hor_reg, fec_nac, gen";
			$valores	= "'$ced', '$nom', '$ape','$cor', '$nom_usu', '$pas', '$tip', '$usu', '$fec', '$hor', '$fec_reg', '$hor_reg', '$fec_nac', '$gen'";
			$obj_bd->bd_insertar("m09t",$campos,$valores);

			$obj_bd 	= new data();
			$condicion 	= "ced_pro='$ced'";
			$obj_bd->bd_eliminar("m09t_eli",$condicion);

			$obj_fun= new functions();
			$texto='RESTAURAR EMPLEADO. \\n \\n El empleado se ha restaurado de forma satisfactoria';
			$pag=$portal.'_personal_papelera';
			print "<script>alert('".$texto."')</script>";
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
		}
	}

	function coordinacion_personal_email_todos($portal){
		@session_start();
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("usuario_empleado_formulario");
		$ieenc=$obj_fun->encrypt($_SESSION['ie']);

		$obj_bd = new data();


		$obj_bd->bd_consultar("Select * from m09t where (nom_usu='')");
		if ($obj_bd->numregistros > 0)
		{
			$i=1;
			$obj_bd1 = new data();
			$obj_bd1->bd_base_gen();
			while ($i<=$obj_bd->numregistros){
				$r = $obj_bd->bd_extraer();
				$cedenc=$obj_fun->encrypt($r['ced_pro']);
				$cor_pro=$r['cor_pro'];
				$tip=$r['tip'];

				if(($tip=="3")||($tip=="4")||($tip=="8")){
					$obj_bd->bd_consultar("Select * from m01t where (cp3='".$obj_fun->encrypt($cor_pro)."') and (cp8='".$ieenc."')");
				}else{
					$obj_bd->bd_consultar("Select * from m07t where (ema='$cor_pro') and (ins='".$_SESSION['ie']."')");
				}
				if ($obj_bd1->numregistros == 0)
				{	
					$asunto = 'Registro de Usuario';

					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
					$mensaje .= "Apreciado empleado, <br><br>";
					$mensaje .= "Debe registrarse en la plataforma académica para tener acceso a todos los recursos tales como planeadores, notas, citaciones a padres de familia, etc.<br><br>";
					$mensaje .= "Recuerde que cualquier movimiento o registro que se realice con su usuario es de su total responsabilidad.<br><br>";
					$mensaje .= "<a href ='".$this->web_pag."/page.php?p=".$pag."&c=".$cedenc."&ie=".$ieenc."'>Pulse Aqu&iacute; para registrarse.</a><br><br>";
					$mensaje .= $this->confidencial;

					$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje);
				
				}
				$i++;
			}
		}
		$texto.="<h1>Registro de Usuario</h1><br/>
				 <p>Se ha enviado un email a cada empleado que aun no se había registrado.</p>";
		$obj_fun= new functions();
		$pag=$portal.'_personal';
		$texto='REGISTRO DE USUARIOS. \\n \\n Se ha enviado un email a cada empleado que aún no se había registrado.';
		print "<script>alert('".$texto."')</script>";
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
	}

	function coordinacion_grupos()
	{
		@session_start();
		$tip=$_SESSION['tip'];
		$ano=$_SESSION['ano_lec'];

		if(isset($_REQUEST['l'])){$letra=$_REQUEST['l'];}
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('coordinacion_grupos');
		$pag1=$obj_fun->encrypt('coordinacion_grupos_formulario');
		$texto="<div id='superior_lista'>";
		$texto.="<div id='superior_lista_boton1'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag1&quot;)'><i class='fa fa-plus fa-fw'></i> Crear</button></div>";
		
		$texto.="</div>
				 <div id='encabezado_lista'><h2>Grupos Creados $ano</h2></div>";
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd->bd_consultar("Select niv, gru, m02t.ape_pro, m02t.nom_pro from m03t inner join m02t on m03t.ced_pro=m02t.ced_pro order by niv, gru");
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:30%'><h4>Grupo</h4></div>
						 <div id='col2' style='width:60%'><h4>Director de Curso</h4></div>";
			$texto.="<div id='col3' style='width:3%'><img src='img/modificar.png' width='20' height='20' title='Señale un registro para modificar'></div>
						 <div id='col4' style='width:3%'><img src='img/eliminar.png' width='20' height='20' title='Señale un registro para Eliminar'></div>";
			
			$texto.="</li>";
			
			$pag=$obj_fun->encrypt('coordinacion_grupos_editar');
			$pag1=$obj_fun->encrypt('coordinacion_grupos_eliminar');
			$men='ELIMINAR';
			
			$i=1;
			$fondo=false;
			$fila=0;
	        $tot_ti=2;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$gru=$registro["gru"];
				$gruenc=$obj_fun->encrypt($gru);
				$ape1=$registro["ape_pro"];
				$nom1=$registro["nom_pro"];
				
				$nombre = $ape1." ".$nom1;
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:30%'>$gru</div>
							 <div id='col2' style='width:60%; text-align:left'>$nombre</div>";
				$texto.="    <div id='col3' style='width:3%'><a href='page.php?p=$pag&c=$gruenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/modificar.png' width='20' height='20' title='Modificar registro'></a></div>
							 <div id='col4' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag1&quot;,&quot;$gruenc&quot;)'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/eliminar.png' width='20' height='20' title='Eliminar registro'></a></div>";
				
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

	function coordinacion_grupos_formulario()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("coordinacion_grupos_formulario_guardar");
		$texto="
				<div id='encabezado'><h2>Crear Grupo $ano</h2></div>
				<div id='formulario'>
					<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
						<input type='hidden' id='txtnue' name='txtnue' value='1'>
						<ul>
							<li>
								<label for='txtval_niv'>Nivel:</label>
								<select id='txtval_niv' name='txtval_niv' required>";
								$obj_bd = new data();
								$obj_bd->bd_base_gen();
								$obj_bd->bd_consultar("Select * from m27t order by val");
								if ($obj_bd->numregistros > 0){
									$texto.="<option value='' selected></option>";
									$i=1;
									while ($i<=$obj_bd->numregistros){
										$registro = $obj_bd->bd_extraer();
										$niv=$registro["niv"];		  
										$des=$registro["des"];
										$val=$registro["val"];
										$nombre = $niv." ".$des;
									
									    $texto.="<option value='$val'>$nombre</option>";
										
									    $i++;
									}
								}
		$texto.="				</select>
							</li>
							<li>
								<label for='txtgru'>Grupo:</label>
								<input type='text' id='txtgru' name='txtgru' placeholder='A ó 01' title='Escriba la letra o el número que corresponde al grupo' maxlength='17' pattern='[A-Z0-9]{1,17}' required autocomplete='off'/>
							</li>
							<li>
								<label for='cbodir'>Director de Curso:</label>";
								$obj_bd = new data();
								$obj_bd->bd_consultar("Select ced_pro, ape_pro, nom_pro from m02t order by nom_pro, ape_pro");
								if ($obj_bd->numregistros > 0){
									$texto.="<select name='cbodir' id='cbodir' required/>";
									$texto.="<option value='' selected></option>";
									$i=1;
									while ($i<=$obj_bd->numregistros){
										$registro = $obj_bd->bd_extraer();
										$ced=$registro["ced_pro"];		  
										$ape1=$registro["ape_pro"];
										$nom1=$registro["nom_pro"];
										$coo=$registro["coo"];
										$nombre = $nom1." ".$ape1;

										if(($_SESSION['rep_dir_cur']=='1')||($coo=='1')){
											$texto.="<option value='$ced'>$nombre</option>";
										}else{
											$obj_bd1 = new data();
											$obj_bd1->bd_consultar("Select ced_pro from m03t where (ced_pro='$ced')");
											if ($obj_bd1->numregistros == 0){
											    $texto.="<option value='$ced'>$nombre</option>";
											}
										}
										
									    $i++;
									}
								}else{
									$texto.="<select name='cbodir' id='cbodir' disabled/>
												<option value='0' selected>No hay registros...</option>
									";
								}
					$texto.="	</select>
							</li>
							<li><br></li>
							<li>
								<button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
							</li>
						</ul>
					</form>
				</div>		
		";
		return $texto;	
	}

	function coordinacion_grupos_formulario_guardar()
	{	
		@session_start();
		$usu=$_SESSION['ced_pro'];

		date_default_timezone_set("America/Bogota");
			
		$fec=date('Y/m/d', time());
		$hor=date('H:i', time());
		$fec_hor=date('Y/m/d H:i', time());


		$obj_fun= new functions();

		$nue 		=trim($_POST['txtnue']);
		$val 		=trim($_POST['txtval_niv']);

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from m27t where (val='$val')");
		if ($obj_bd->numregistros > 0){
			$registro = $obj_bd->bd_extraer();
			$niv=$registro["niv"];		  			
		}

		$gru 		=$niv."-".trim($_POST['txtgru']);
		
		$dir		=trim($_POST['cbodir']);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m03t where (gru='$gru')");
		if ($obj_bd->numregistros > 0)
		{
			if($nue=="1"){
				$texto='GRUPO. \\n \\n Este grupo ya existe';
			}else{
				
				$obj_bd2 	= new data();
				$condicion 	= "gru='$gru'";
				$valores	= "ced_pro='$dir'";
				$obj_bd2->bd_modificar_cond("m03t",$valores,$condicion);
				$texto='MODIFICACIÓN DE GRUPO. \\n \\n El grupo se ha modificado de forma satisfactoria';

				$aut_token = $obj_fun->GetauthToken();
				if($aut_token!=''){
					$documento = [
		                "nivel" => $niv,
		                "grupo" => trim($_POST['txtgru']),
		                "usuario" => $usu
		            ];
		            $documentoCodificado = json_encode($documento);

					$url = $this->web_pag_apicar."/grupos";

		            $ch = curl_init($url);
		            curl_setopt_array($ch, array(
		                CURLOPT_CUSTOMREQUEST => "POST",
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
		                $msg_error = "Problemas en la API de Cartera!\\n\\".$resultado;
		                print "<script>alert('".$msg_error."')</script>";
		                
		            }
		        }		
			}
		}
		else
		{	
			$obj_bd 	= new data();
			$campos 	= "gru, niv, ced_pro, usu, fec, hor"; 
			$valores	= "'$gru', '{$val}', '$dir', '$usu', '$fec', '$hor'"; 
			$obj_bd->bd_insertar("m03t",$campos,$valores);

			$texto='CREACIÓN DE GRUPO. \\n \\n El grupo se ha agregado de forma satisfactoria';

			$aut_token = $obj_fun->GetauthToken();
			if($aut_token!=''){
				$documento = [
	                "nivel" => $niv,
	                "grupo" => trim($_POST['txtgru']),
	                "usuario" => $usu
	            ];
	            $documentoCodificado = json_encode($documento);

				$url = $this->web_pag_apicar."/grupos";

	            $ch = curl_init($url);
	            curl_setopt_array($ch, array(
	                CURLOPT_CUSTOMREQUEST => "POST",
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
	                $msg_error = "Problemas en la API de Cartera!\\n\\".$resultado;
	                print "<script>alert('".$msg_error."')</script>";
	                
	            }
	        }
			
		}
		
		
		print "<script>alert('".$texto."')</script>";
		$pag='coordinacion_grupos';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
	}

	function coordinacion_grupos_editar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$gruenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$gru=$obj_fun->decrypt($gruenc);
		$pag=$obj_fun->encrypt("coordinacion_grupos_formulario_guardar");

		$mat_gru=explode("-",$gru);
		$grupo = $mat_gru[1];

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m03t where (gru='$gru')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$texto="
				<div id='encabezado'><h2>Modificar Grupo $ano</h2></div>
				<div id='formulario'>
					<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
						<input type='hidden' id='txtnue' name='txtnue' value='0'>
						<ul>
							<li>
								<label for='txtval_niv'>Nivel:</label>
								<select id='txtval_niv' name='txtval_niv'>";
								$obj_bd = new data();
								$obj_bd->bd_base_gen();
								$obj_bd->bd_consultar("Select * from m27t WHERE val='{$r['niv']}' order by id");
								if ($obj_bd->numregistros > 0){
									$i=1;
									while ($i<=$obj_bd->numregistros){
										$registro = $obj_bd->bd_extraer();
										$niv=$registro["niv"];
										$des=$registro["des"];
										$val=$registro["val"];
										$nombre = $niv." ".$des;
									
									    $texto.="<option value='$val'";if($r['niv']==$val){$texto.=" selected";}$texto.=">$nombre</option>";
										
									    $i++;
									}
								}
		$texto.="				</select>
							</li>
							<li>
								<label for='txtgru'>Grupo:</label>
								<input type='text' id='txtgru' name='txtgru' placeholder='A ó 01' title='Escriba la letra o el número que corresponde al grupo' maxlength='17' pattern='[A-Z0-9]{1,17}' value='".$grupo."' readonly/>
							</li>
							<li>
								<label for='cbodir'>Director de Curso:</label>";
								$obj_bd = new data();
								$obj_bd->bd_consultar("Select ced_pro, ape_pro, nom_pro from m02t order by nom_pro, ape_pro");
								if ($obj_bd->numregistros > 0){
									$texto.="<select name='cbodir' id='cbodir' required/>";
									$texto.="<option value='' selected></option>";
									$i=1;
									while ($i<=$obj_bd->numregistros){
										$registro = $obj_bd->bd_extraer();
										$ced=$registro["ced_pro"];		  
										$ape1=$registro["ape_pro"];
										$nom1=$registro["nom_pro"];
										$nombre = $nom1." ".$ape1;
										$coo=$registro["coo"];

										if($r['ced_pro']==$ced){
											$texto.="<option value='$ced' selected>$nombre</option>";
										}else{
											if(($_SESSION['rep_dir_cur']=='1')||($coo=='1')){
												$texto.="<option value='$ced'";if($r['ced_pro']==$ced){$texto.=" selected";}$texto.=">$nombre</option>";
											}else{
												$obj_bd1 = new data();
												$obj_bd1->bd_consultar("Select ced_pro from m03t where (ced_pro='$ced')");
												if ($obj_bd1->numregistros == 0){
												    $texto.="<option value='$ced'>$nombre</option>";
												}
											}
										}
									    $i++;
									}
								}else{
									$texto.="<select name='cbodir' id='cbodir' disabled/>
												<option value='0' selected>No hay registros...</option>
									";
								}
					$texto.="	</select>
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

	function coordinacion_grupos_eliminar()
	{
		$gruenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$gru=$obj_fun->decrypt($gruenc);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m03t where (gru='$gru')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$gru		=trim($r['gru']);
			$niv		=trim($r['niv']);
			$ced_pro		=trim($r['ced_pro']);

			@session_start();
			$usu=$_SESSION['ced_pro'];
		
			date_default_timezone_set("America/Bogota");
			
			$fec=date('Y/m/d', time());
			$hor=date('H:i', time());

		
			$obj_bd 	= new data();
			$campos 	= "gru, niv, ced_pro, usu, fec, hor"; 
			$valores	= "'$gru', '$niv', '$ced_pro', '$usu', '$fec', '$hor'"; 
			$obj_bd->bd_insertar("m03t_eli",$campos,$valores);

			$obj_bd 	= new data();
			$condicion 	= "gru='$gru'";
			$obj_bd->bd_eliminar("m03t",$condicion);

			$aut_token = $obj_fun->GetauthToken();
			if($aut_token!=''){

				$url = $this->web_pag_apicar."/grupos";

	            $ch = curl_init($url);
	            curl_setopt_array($ch, array(
	                CURLOPT_CUSTOMREQUEST => "DELETE",
	                CURLOPT_HTTPHEADER => array(
	                    'Content-Type: application/json',
	                    'authToken: '.$aut_token,
	                    'grupo: '.$gru,
	                    'usuario: '.$usu,
	                    'tipo: DELETE'
	                ),
	                # indicar que regrese los datos, no que los imprima directamente
	                CURLOPT_RETURNTRANSFER => true,
	            ));
	            $resultado = curl_exec($ch);
	            $codigoRespuesta = curl_getinfo($ch, CURLINFO_HTTP_CODE);
	            if($codigoRespuesta!=200){
	                $msg_error = "Problemas en la API de Cartera!\\n\\".$resultado;
	                print "<script>alert('".$msg_error."')</script>";
	                
	            }
	        }

			$obj_fun= new functions();
			$texto='ELIMINACIÓN DE GRUPO. \\n \\n El grupo se ha eliminado de forma satisfactoria';
			$pag='coordinacion_grupos';
			print "<script>alert('".$texto."')</script>";
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
		}
	}

	function coordinacion_areas()
	{
		@session_start();
		$tip=$_SESSION['tip'];
		$ano=$_SESSION['ano_lec'];
		
		if(isset($_REQUEST['l'])){$letra=$_REQUEST['l'];}
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('coordinacion_areas');
		$pag1=$obj_fun->encrypt('coordinacion_areas_formulario');
		$texto="<div id='superior_lista'>";
		$texto.="<div id='superior_lista_boton1'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag1&quot;)'><i class='fa fa-plus fa-fw'></i> Crear</button></div>";
		
		$texto.="</div>
				 <div id='encabezado_lista'><h2>Áreas Creadas $ano</h2></div>";
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd->bd_consultar("Select cod, des, m02t.ape_pro, m02t.nom_pro from m04t inner join m02t on m04t.ced_pro=m02t.ced_pro order by des");
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:5%'><h4>Cod</h4></div>
						 <div id='col2' style='width:40%'><h4>Área</h4></div>
						 <div id='col3' style='width:45%'><h4>Coordinador</h4></div>";
			$texto.="<div id='col4' style='width:3%'><img src='img/modificar.png' width='20' height='20' title='Señale un registro para modificar'></div>
						 <div id='col5' style='width:3%'><img src='img/eliminar.png' width='20' height='20' title='Señale un registro para Eliminar'></div>";
			
			$texto.="</li>";
			
			$pag=$obj_fun->encrypt('coordinacion_areas_editar');
			$pag1=$obj_fun->encrypt('coordinacion_areas_eliminar');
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
				$des=$registro["des"];
				$ape1=$registro["ape_pro"];
				$nom1=$registro["nom_pro"];
				
				$nombre = $ape1." ".$nom1;
				
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:5%'>$cod</div>
							 <div id='col2' style='width:40%; text-align:left'>$des</div>
							 <div id='col3' style='width:45%; text-align:left'>$nombre</div>";
				$texto.="    <div id='col4' style='width:3%'><a href='page.php?p=$pag&c=$codenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/modificar.png' width='20' height='20' title='Modificar registro'></a></div>
							 <div id='col5' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag1&quot;,&quot;$codenc&quot;)'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/eliminar.png' width='20' height='20' title='Eliminar registro'></a></div>";
				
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

	function coordinacion_areas_formulario()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("coordinacion_areas_formulario_guardar");
		$texto="
				<div id='encabezado'><h2>Crear Área $ano</h2></div>
				<div id='formulario'>
					<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
						<input type='hidden' id='txtnue' name='txtnue' value='1'>
						<ul>
							<li>
								<label for='txtcod'>Código:</label>
								<input type='text' id='txtcod' name='txtcod' placeholder='00' title='Ej: 01' maxlength='2' pattern='[0-9]{2}' required autocomplete='off'/>
							</li>
							<li>
								<label for='txtdes'>Descripción en Español:</label>
								<input type='text' id='txtdes' name='txtdes' placeholder='Nombre del área' title='Nombre del área' maxlength='255' required autocomplete='off'/>
							</li>
							<li>
								<label for='txtdes_ing'>Descripción en Inglés:</label>
								<input type='text' id='txtdes_ing' name='txtdes_ing' placeholder='Nombre del área en Inglés' title='Nombre del área en Inglés' maxlength='255' autocomplete='off'/>
							</li>
							<li>
								<label for='cbocoo'>Coordinador 1:</label>";
								$obj_bd = new data();
								$obj_bd->bd_consultar("Select ced_pro, ape_pro, nom_pro from m02t where (jef_dep='1') or (coo='1') order by nom_pro, ape_pro");
								if ($obj_bd->numregistros > 0){
									$texto.="<select name='cbocoo' id='cbocoo' required/>";
									$texto.="<option value='' selected></option>";
									$i=1;
									while ($i<=$obj_bd->numregistros){
										$registro = $obj_bd->bd_extraer();
										$ced=$registro["ced_pro"];		  
										$ape1=$registro["ape_pro"];
										$nom1=$registro["nom_pro"];
										$nombre = $nom1." ".$ape1;

										$texto.="<option value='$ced'>$nombre</option>";
										
									    $i++;
									}
								}else{
									$texto.="<select name='cbocoo' id='cbocoo' disabled/>
												<option value='0' selected>No hay Coordinadores de Área...</option>
									";
								}
					$texto.="	</select>
							</li>
							<li>
								<label for='cbocoo2'>Coordinador 2:</label>";
								$obj_bd = new data();
								$obj_bd->bd_consultar("Select ced_pro, ape_pro, nom_pro from m02t where (jef_dep='1') order by nom_pro, ape_pro");
								if ($obj_bd->numregistros > 0){
									$texto.="<select name='cbocoo2' id='cbocoo2'/>";
									$texto.="<option value='' selected></option>";
									$i=1;
									while ($i<=$obj_bd->numregistros){
										$registro = $obj_bd->bd_extraer();
										$ced=$registro["ced_pro"];		  
										$ape1=$registro["ape_pro"];
										$nom1=$registro["nom_pro"];
										$nombre = $nom1." ".$ape1;

										$texto.="<option value='$ced'>$nombre</option>";
										
									    $i++;
									}
								}else{
									$texto.="<select name='cbocoo2' id='cbocoo2' disabled/>
												<option value='0' selected>No hay Coordinadores de Área...</option>
									";
								}
					$texto.="	</select>
							</li>
							<li>
								<label for='chkpro'>Promoción:</label>
								<input type='checkbox' id='chkpro' name='chkpro' value='1' title='Es un área de promoción'/><label for='chkpro' id='lblchkpro' title='Es un área de promoción'><span></span></label>
							</li>
							<li>
								<label for='chkfun_pro'>Fundamental:</label>
								<input type='checkbox' id='chkfun_pro' name='chkfun_pro' value='1' title='Es un área fundamental para promoción'/><label for='chkfun_pro' id='lblchkfun_pro' title='Es un área fundamental para promoción'><span></span></label>
							</li>
							<li>
								<label for='cbogra_min'>Nivel Mínimo:</label>
								<select name='cbogra_min' id='cbogra_min' title='Mínimo donde es fundamental' required>";
								$obj_bd = new data();
								$obj_bd->bd_base_gen();
								$obj_bd->bd_consultar("Select * from m27t order by id");
								if ($obj_bd->numregistros > 0){
									$texto.="<option value='' selected></option>";
									$i=1;
									while ($i<=$obj_bd->numregistros){
										$registro = $obj_bd->bd_extraer();
										$niv=$registro["niv"];		  
										$des=$registro["des"];
										$val=$registro["val"];
										$nombre = $niv." ".$des;
									
									    $texto.="<option value='$val'>$nombre</option>";
										
									    $i++;
									}
								}
		$texto.="				</select>
							</li>
							<li>				
								<label for='cbogra_max'>Nivel Máximo:</label>
								<select name='cbogra_max' id='cbogra_max' title='Máximo donde es fundamental' required>";
								$obj_bd = new data();
								$obj_bd->bd_base_gen();
								$obj_bd->bd_consultar("Select * from m27t order by id");
								if ($obj_bd->numregistros > 0){
									$texto.="<option value='' selected></option>";
									$i=1;
									while ($i<=$obj_bd->numregistros){
										$registro = $obj_bd->bd_extraer();
										$niv=$registro["niv"];		  
										$des=$registro["des"];
										$val=$registro["val"];
										$nombre = $niv." ".$des;
									
									    $texto.="<option value='$val'>$nombre</option>";
										
									    $i++;
									}
								}
		$texto.="				</select>
							</li>
							<li>
								<label for='chkcal_pro'>Sumar en el Promedio:</label>
								<input type='checkbox' id='chkcal_pro' name='chkcal_pro' value='1' title='Esta área se sumará para calcular el promedio del estudiante'/><label for='chkcal_pro' id='lblchkcal_pro' title='Esta área se sumará para calcular el promedio del estudiante'><span></span></label>
							</li>
							<li>
								<label for='txtcol'>Color en el Horario:</label>
								<input type='color' id='txtcol' name='txtcol' value='#bfc5ff'>
							</li>
							
							<li><br></li>
							<li>
								<button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
							</li>
						</ul>
					</form>
				</div>		
		";
		return $texto;	
	}

	function coordinacion_areas_formulario_guardar()
	{	
		$nue 		=trim($_POST['txtnue']);
		$cod 		=trim($_POST['txtcod']);
		$des 		=trim($_POST['txtdes']);
		$des_ing 		=trim($_POST['txtdes_ing']);
		$coo		=trim($_POST['cbocoo']);
		$coo2		=trim($_POST['cbocoo2']);
		$pro		=trim($_POST['chkpro']);
		$fun_pro	=trim($_POST['chkfun_pro']);
		$gra_min	=trim($_POST['cbogra_min']);
		$gra_max	=trim($_POST['cbogra_max']);
		$cal_pro	=trim($_POST['chkcal_pro']);
		$col 		=trim($_POST['txtcol']);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m04t where (cod='$cod')");
		if ($obj_bd->numregistros > 0)
		{
			if($nue=="1"){
				$texto='ÁREA. \\n \\n Este código ya existe';
			}else{
				
				$obj_bd2 	= new data();
				$condicion 	= "cod='$cod'";
				$valores	= "des='$des', ced_pro='$coo', pro='$pro', fun_pro='$fun_pro', gra_min='$gra_min', gra_max='$gra_max', cal_pro='$cal_pro', col='$col', ced_pro2='$coo2', des_ing='$des_ing'";
				$obj_bd2->bd_modificar_cond("m04t",$valores,$condicion);
					$texto='MODIFICACIÓN DE ÁREA. \\n \\n El área se ha modificado de forma satisfactoria';					
			}
		}
		else
		{	
			@session_start();
			$usu=$_SESSION['ced_pro'];
		
			date_default_timezone_set("America/Bogota");
			
			$fec=date('Y/m/d', time());
			$hor=date('H:i', time());

			$obj_bd 	= new data();
			$campos 	= "cod, des, ced_pro, usu, fec, hor, pro, fun_pro, gra_min, gra_max, cal_pro, col, ced_pro2, des_ing"; 
			$valores	= "'$cod', '$des', '$coo', '$usu', '$fec', '$hor','$pro','$fun_pro','$gra_min','$gra_max', '$cal_pro', '$col', '$coo2', '$des_ing'";
			$obj_bd->bd_insertar("m04t",$campos,$valores);

			$texto='CREACIÓN DE ÁREA. \\n \\n El área se ha agregado de forma satisfactoria';
			
		}
		
		$obj_fun= new functions();
		print "<script>alert('".$texto."')</script>";
		$pag='coordinacion_areas';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
	}

	function coordinacion_areas_editar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$codenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$cod=$obj_fun->decrypt($codenc);
		$pag=$obj_fun->encrypt("coordinacion_areas_formulario_guardar");

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m04t where (cod='$cod')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$texto="
				<div id='encabezado'><h2>Modificar Área $ano</h2></div>
				<div id='formulario'>
					<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
						<input type='hidden' id='txtnue' name='txtnue' value='0'>
						<ul>
							<li>
								<label for='txtcod'>Código:</label>
								<input type='text' id='txtcod' name='txtcod' placeholder='00' title='Ej: 01' maxlength='2' pattern='[0-9]{2}' value='{$r['cod']}' readonly/>
							</li>
							<li>
								<label for='txtdes'>Descripción en Español:</label>
								<input type='text' id='txtdes' name='txtdes' placeholder='Nombre del área' title='Nombre del área' maxlength='255' value='{$r['des']}' required autocomplete='off'/>
							</li>
							<li>
								<label for='txtdes_ing'>Descripción en Inglés:</label>
								<input type='text' id='txtdes_ing' name='txtdes_ing' placeholder='Nombre del área en Inglés' title='Nombre del área en Inglés' maxlength='255' value='{$r['des_ing']}' autocomplete='off'/>
							</li>
							<li>
								<label for='cbocoo'>Coordinador 1:</label>";
								$obj_bd = new data();
								$obj_bd->bd_consultar("Select ced_pro, ape_pro, nom_pro from m02t where (jef_dep='1') or (coo='1') order by nom_pro, ape_pro");
								if ($obj_bd->numregistros > 0){
									$texto.="<select name='cbocoo' id='cbocoo' required/>";
									$texto.="<option value='' selected></option>";
									$i=1;
									while ($i<=$obj_bd->numregistros){
										$registro = $obj_bd->bd_extraer();
										$ced=$registro["ced_pro"];		  
										$ape1=$registro["ape_pro"];
										$nom1=$registro["nom_pro"];
										$nombre = $nom1." ".$ape1;

										$texto.="<option value='$ced'";if($r['ced_pro']==$ced){$texto.=" selected";}$texto.=">$nombre</option>";
										
									    $i++;
									}
								}else{
									$texto.="<select name='cbocoo' id='cbocoo' disabled/>
												<option value='0' selected>No hay Coordinadores de Área...</option>
									";
								}
					$texto.="	</select>
							</li>
							<li>
								<label for='cbocoo2'>Coordinador 2:</label>";
								$obj_bd = new data();
								$obj_bd->bd_consultar("Select ced_pro, ape_pro, nom_pro from m02t where (jef_dep='1') order by nom_pro, ape_pro");
								if ($obj_bd->numregistros > 0){
									$texto.="<select name='cbocoo2' id='cbocoo2'/>";
									$texto.="<option value='' selected></option>";
									$i=1;
									while ($i<=$obj_bd->numregistros){
										$registro = $obj_bd->bd_extraer();
										$ced=$registro["ced_pro"];		  
										$ape1=$registro["ape_pro"];
										$nom1=$registro["nom_pro"];
										$nombre = $nom1." ".$ape1;

										$texto.="<option value='$ced'";if($r['ced_pro2']==$ced){$texto.=" selected";}$texto.=">$nombre</option>";
										
									    $i++;
									}
								}else{
									$texto.="<select name='cbocoo2' id='cbocoo2' disabled/>
												<option value='0' selected>No hay Coordinadores de Área...</option>
									";
								}
					$texto.="	</select>
							</li>
							<li>
								<label for='chkpro'>Promoción:</label>
								<input type='checkbox' id='chkpro' name='chkpro' value='1' title='Es un área de promoción' ";if($r['pro']=="1"){$texto.=" checked";}$texto.="/><label for='chkpro' id='lblchkpro' title='Es un área de promoción'><span></span></label>
							</li>
							<li>
								<label for='chkfun_pro'>Fundamental:</label>
								<input type='checkbox' id='chkfun_pro' name='chkfun_pro' value='1' title='Es un área fundamental para promoción'";if($r['fun_pro']=="1"){$texto.=" checked";}$texto.="/><label for='chkfun_pro' id='lblchkfun_pro' title='Es un área fundamental para promoción'><span></span></label>
							</li>
							<li>
								<label for='cbogra_min'>Grado Mínimo:</label>
								<select name='cbogra_min' id='cbogra_min' title='Mínimo donde es fundamental' required>";
								$obj_bd = new data();
								$obj_bd->bd_base_gen();
								$obj_bd->bd_consultar("Select * from m27t order by id");
								if ($obj_bd->numregistros > 0){
									$texto.="<option value='' selected></option>";
									$i=1;
									while ($i<=$obj_bd->numregistros){
										$registro = $obj_bd->bd_extraer();
										$niv=$registro["niv"];		  
										$des=$registro["des"];
										$val=$registro["val"];
										$nombre = $niv." ".$des;
									
									    $texto.="<option value='$val'";if($r['gra_min']==$val){$texto.=" selected";}$texto.=">$nombre</option>";
										
									    $i++;
									}
								}
					$texto.="	</select>
							</li>
							<li>				
								<label for='cbogra_max'>Grado Máximo:</label>
								<select name='cbogra_max' id='cbogra_max' title='Máximo donde es fundamental' required>";
								$obj_bd = new data();
								$obj_bd->bd_base_gen();
								$obj_bd->bd_consultar("Select * from m27t order by id");
								if ($obj_bd->numregistros > 0){
									$texto.="<option value='' selected></option>";
									$i=1;
									while ($i<=$obj_bd->numregistros){
										$registro = $obj_bd->bd_extraer();
										$niv=$registro["niv"];		  
										$des=$registro["des"];
										$val=$registro["val"];
										$nombre = $niv." ".$des;
									
									    $texto.="<option value='$val'";if($r['gra_max']==$val){$texto.=" selected";}$texto.=">$nombre</option>";
										
									    $i++;
									}
								}
					$texto.="	</select>
							</li>
							<li>
								<label for='chkcal_pro'>Sumar en el Promedio:</label>
								<input type='checkbox' id='chkcal_pro' name='chkcal_pro' value='1' title='Esta área se sumará para calcular el promedio del estudiante'";if($r['cal_pro']=="1"){$texto.=" checked";}$texto.="/><label for='chkcal_pro' id='lblchkcal_pro' title='Esta área se sumará para calcular el promedio del estudiante'><span></span></label>
							</li>
							<li>
								<label for='txtcol'>Color en el Horario:</label>
								<input type='color' id='txtcol' name='txtcol'";if($r['col']!=""){$texto.=" value='{$r['col']}'";}else{$texto.=" value='#ffffff'";}$texto.=" >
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

	function coordinacion_areas_eliminar()
	{
		$codenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$cod=$obj_fun->decrypt($codenc);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m04t where (cod='$cod')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$cod		=trim($r['cod']);
			$des		=trim($r['des']);
			$des_ing		=trim($r['des_ing']);
			$ced_pro	=trim($r['ced_pro']);
			$fun_pro	=trim($r['fun_pro']);
			$gra_min	=trim($r['gra_min']);
			$gra_max	=trim($r['gra_max']);
			$cal_pro	=trim($r['cal_pro']);
			$col		=trim($r['col']);
			$ced_pro2	=trim($r['ced_pro2']);

			@session_start();
			$usu=$_SESSION['ced_pro'];
		
			date_default_timezone_set("America/Bogota");
			
			$fec=date('Y/m/d', time());
			$hor=date('H:i', time());

			$obj_bd 	= new data();
			$campos 	= "cod, des, ced_pro, usu, fec, hor, pro, fun_pro, gra_min, gra_max, cal_pro, ced_pro2, des_ing"; 
			$valores	= "'$cod', '$des', '$coo', '$usu', '$fec', '$hor','$pro','$fun_pro','$gra_min','$gra_max', '$cal_pro', '$ced_pro2', '$des_ing'";
			$obj_bd->bd_insertar("m04t_eli",$campos,$valores);

			$obj_bd 	= new data();
			$condicion 	= "cod='$cod'";
			$obj_bd->bd_eliminar("m04t",$condicion);

			$obj_fun= new functions();
			$texto='ELIMINACIÓN DE ÁREA. \\n \\n El área se ha eliminado de forma satisfactoria';
			$pag='coordinacion_areas';
			print "<script>alert('".$texto."')</script>";
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
		}
	}	

	function coordinacion_grupos_focales()
	{
		@session_start();
		$jef_dep=$_SESSION['jef_dep'];
		$tip=$_SESSION['tip'];
		$coo=$_SESSION['coo'];
		$ano=$_SESSION['ano_lec'];
		$ced_pro=$_SESSION['ced_pro'];

		if(isset($_REQUEST['l'])){$letra=$_REQUEST['l'];}
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('coordinacion_grupos_focales');
		$pag1=$obj_fun->encrypt('coordinacion_grupos_focales_editar');
		$texto="";
		if(($jef_dep=='1')||($coo=='1')||($_SESSION['cargo']=="Secretaría Académica")){
			$texto.="<div id='superior_lista'>";
			$texto.="	<div id='superior_lista_boton1'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag1&quot;)'><i class='fa fa-plus fa-fw'></i> Crear</button></div>";			
			$texto.="</div>";
		}
		$texto.="<div id='encabezado_lista'><h2>Grupos Focales Creados $ano</h2></div>";
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();
		$obj_bd2 = new data();
		$obj_bd3 = new data();

		$obj_bd->bd_consultar("Select * from m48t order by CAST(niv AS SIGNED), des");
		if ($obj_bd->numregistros > 0){
			$texto.="<li>
						<div id='col1' style='width:30%'><h4>Nivel</h4></div>
						<div id='col2' style='width:54%'><h4>Descripción</h4></div>";
			if(($jef_dep=='1')||($coo=='1')||($_SESSION['cargo']=="Secretaría Académica")){
				$texto.="	<div id='col3' style='width:3%'><img src='img/modificar.png' width='20' height='20' title='Señale un registro para modificar'></div>";
			}
			$texto.="<div id='col4' style='width:3%'><img src='img/users.png' width='20' height='20' title='Señale un registro para Asignar Estudiantes'></div>";
			$texto.="<div id='col5' style='width:3%'><img src='img/prog.png' width='20' height='20' title='Señale un registro para Planeación'></div>";
			$texto.="<div id='col6' style='width:3%'><img src='img/autoriza.png' width='20' height='20' title='Señale un registro para Valoraciones'></div>";
			if(($coo=='1')||($_SESSION['cargo']=="Secretaría Académica")){
				$texto.="<div id='col7' style='width:3%'><img src='img/eliminar.png' width='20' height='20' title='Señale un registro para Eliminar'></div>";
			}
			$texto.="</li>";
			
			$pag=$obj_fun->encrypt('coordinacion_grupos_focales_editar');
			$pag1=$obj_fun->encrypt('coordinacion_grupos_focales_estudiantes');
			$pag2=$obj_fun->encrypt('coordinacion_grupos_focales_planeador');
			$pag3=$obj_fun->encrypt('coordinacion_grupos_focales_valoraciones');
			$pag4=$obj_fun->encrypt('coordinacion_grupos_focales_eliminar');
			$men='ELIMINAR';
			
			$i=1;
			$fondo=false;
			$fila=0;
	        $tot_ti=5;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();
				$id=($registro["id"]);		  
				$niv=$registro["niv"];
				$des=($registro["des"]);
				$man_val=($registro["man_val"]);

				if(($jef_dep!='1')&&($coo!='1')&&($_SESSION['cargo']!='Secretaría Académica')){
					if($man_val==""){
						goto continuar;
					}else{
						$can_asi=0;
						$obj_bd2->bd_consultar("Select * from m49t where (cod_gru_foc='$id') order by cod_asi, CAST(gru AS SIGNED)","no");
						if ($obj_bd2->numregistros > 0){
							$j=0;
							while ($j<$obj_bd2->numregistros)
							{
								$registro2 = $obj_bd2->bd_extraer();
								$gru = $registro2['gru'];
								$cod_asi = $registro2['cod_asi'];

								$obj_bd3->bd_consultar("Select * from v01t where (ced_pro='$ced_pro') and (cod_asi='$cod_asi') and (gru='$gru')","no");
								if ($obj_bd3->numregistros > 0){
									$can_asi++;
								}

								$j++;
							}
						}
						if($can_asi==0){
							goto continuar;
						}
					}
				}
				
				if($niv=="T"){
					$des_niv= "Todos";
				}else{
					$obj_bd1->bd_consultar("Select * from m27t where val='$niv' order by val");
					if ($obj_bd1->numregistros > 0){
						$registro1 = $obj_bd1->bd_extraer();		  
						$des_niv=($registro1["des"]);
					}
				}
				$idenc=$obj_fun->encrypt($id);
				
				
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:30%'>$des_niv</div>
							 <div id='col2' style='width:54%; text-align:left'>$des</div>";
				if(($jef_dep=='1')||($coo=='1')||($_SESSION['cargo']=="Secretaría Académica")){
					$texto.="<div id='col3' style='width:3%'><a href='page.php?p=$pag&c=$idenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/modificar.png' width='20' height='20' title='Modificar registro'></a></div>";
				}
				$texto.="<div id='col4' style='width:3%'><a href='page.php?p=$pag1&c=$idenc'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/users.png' width='20' height='20' title='Asignar Estudiantes'></a></div>";
				$texto.="<div id='col5' style='width:3%'><a href='page.php?p=$pag2&c=$idenc'><img id='icono_listado".$fila."_2' style='visibility : hidden;' class='ocultar' src='img/prog.png' width='20' height='20' title='Planeación'></a></div>";
				$texto.="<div id='col6' style='width:3%'><a href='page.php?p=$pag3&c=$idenc'><img id='icono_listado".$fila."_3' style='visibility : hidden;' class='ocultar' src='img/autoriza.png' width='20' height='20' title='Valoraciones'></a></div>";
				if(($jef_dep=='1')||($coo=='1')||($_SESSION['cargo']=="Secretaría Académica")){
					$texto.="<div id='col7' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag4&quot;,&quot;$idenc&quot;)'><img id='icono_listado".$fila."_4' style='visibility : hidden;' class='ocultar' src='img/eliminar.png' width='20' height='20' title='Eliminar registro'></a></div>";
				}
				$texto.="	</div>
						 </li>";
				$fila++;
				$fondo=!$fondo;
continuar:
				$i++;
				
			}

		}
		$texto.="</ul>
				</div>		
		";
		return $texto;	
	}

	function coordinacion_grupos_focales_formulario_guardar()
	{	
		@session_start();
		$usu=$_SESSION['ced_pro'];

		date_default_timezone_set("America/Bogota");
			
		$fec=date('Y/m/d', time());
		$hor=date('H:i', time());

		$nue 		=trim($_POST['txtnue']);
		$id 		=$_POST['txtid'];
		$des 		=trim($_POST['txtdes']);
		$niv 		=$_POST['txtniv'];
		$man_val 	=$_POST['chkman_val'];
		$con_asi 	=trim($_POST['txtcon_asi']);

		$obj_bd = new data();
		if($id==""){
			$obj_bd->bd_consultar("Select * from m48t where (des='$des')");
		}else{
			$obj_bd->bd_consultar("Select * from m48t where (id='$id')");
		}
		if ($obj_bd->numregistros > 0)
		{
			if($nue=="1"){
				$texto='GRUPO FOCAL. \\n \\n Este grupo focal ya existe';
			}else{
				$obj_bd2 	= new data();
				$condicion 	= "id='$id'";
				$valores	= "des='$des', niv='$niv', man_val='$man_val', usu='$usu', fec='$fec', hor='$hor'";
				
				$obj_bd2->bd_modificar_cond("m48t",$valores,$condicion);

				$condicion 	= "cod_gru_foc='$id'";
				$obj_bd2->bd_eliminar_cond("m49t",$condicion);

				for($i=0;$i<$con_asi;$i++){
					$gru = $_POST['cbogru_'.$i];
					$asi = $_POST['cboasi_'.$i];

					if($gru!="-"){
						$campos 	= "cod_gru_foc, gru, cod_asi"; 
						$valores	= "'$id', '$gru', '$asi'"; 
						$obj_bd2->bd_insertar("m49t",$campos,$valores);
					}
				}

				$texto='MODIFICACIÓN DE GRUPO FOCAL. \\n \\n El grupo focal se ha modificado de forma satisfactoria';					
			}
		}
		else
		{	
			$obj_bd 	= new data();
			$campos 	= "des, niv, man_val, usu, fec, hor"; 
			$valores	= "'$des', '$niv', '$man_val', '$usu', '$fec', '$hor'"; 
			$obj_bd->bd_insertar("m48t",$campos,$valores);

			$obj_bd->bd_consultar("Select * from m48t where (des='$des')");
			if ($obj_bd->numregistros > 0)
			{
				$registro = $obj_bd->bd_extraer();
				$cod_gru_foc = $registro['id'];

				for($i=0;$i<$con_asi;$i++){
					$gru = $_POST['cbogru_'.$i];
					$asi = $_POST['cboasi_'.$i];

					if($gru!="-"){
						$campos 	= "cod_gru_foc, gru, cod_asi"; 
						$valores	= "'$cod_gru_foc', '$gru', '$asi'"; 
						$obj_bd->bd_insertar("m49t",$campos,$valores);
					}
				}
			}

			$texto='CREACIÓN DE GRUPO FOCAL. \\n \\n El grupo focal se ha agregado de forma satisfactoria';
		}
		
		$obj_fun= new functions();
		print "<script>alert('".$texto."')</script>";
		$pag='coordinacion_grupos_focales';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
	}

	function coordinacion_grupos_focales_editar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$mat_gru="";
		$mat_niv="";
		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m03t order by CAST(niv AS SIGNED), gru");
		if ($obj_bd->numregistros > 0){
			$i=1;
			while ($i<=$obj_bd->numregistros){
				$registro = $obj_bd->bd_extraer();
				$mat_gru.=$registro["gru"].";";		  
				$mat_niv.=$registro["niv"].";";
			    $i++;
			}
		}

		$idenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$id=$obj_fun->decrypt($idenc);
		$pag=$obj_fun->encrypt("coordinacion_grupos_focales_formulario_guardar");

		$texto="
			<form action='page.php?p=$pag' method='post' name='frmregistro_grupo_focal'>
				<input type='hidden' id='txtnue' name='txtnue' value='1'>
				<div id='encabezado'><h2>Crear Grupo Focal $ano</h2></div>";
		$tie_est=false;
		$tie_not=false;
		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd2 = new data();

		$obj_bd->bd_consultar("Select * from m48t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();


			$sql="Select * from v05t where (cod_gru_foc='$id')";
			$obj_bd2->bd_consultar($sql,"No");
			if ($obj_bd2->numregistros > 0)
			{
				$tie_not=true;
			}else{
				$i=0;
				$obj_bd1->bd_consultar("Select * from m49t where (cod_gru_foc='$id')");
				if ($obj_bd1->numregistros > 0)
				{
					
					while ($i<$obj_bd1->numregistros){
						$registro1 = $obj_bd1->bd_extraer();
						$k=1;
						while(($tie_est==false)&&($k<=4)){
							$sql="Select * from m52t_".$k." where (cod_gru_foc='$id') and (gru='{$registro1['gru']}')";
							$obj_bd2->bd_consultar($sql,"No");
							if ($obj_bd2->numregistros > 0)
							{
								$tie_est=true;
							}
							$k++;
						}
						$i++;
					}
				}
			}
			
			$texto="
			<form action='page.php?p=$pag' method='post' name='frmregistro_grupo_focal'>
				<input type='hidden' id='txtnue' name='txtnue' value='0'>
				<div id='encabezado'><h2>Modificar Grupo Focal $ano</h2></div>";
		}
		$texto.="	
				<div id='formulario'>
					
					<input type='hidden' id='txtid' name='txtid' value='$id'>
					<ul>
						<li>
							<label for='txtdes'>Descripción:</label>
							<input type='text' id='txtdes' name='txtdes' placeholder='Nombre del Grupo' title='Escriba el nombre del grupo focal' value='{$r['des']}' required/>
						</li>
						<li>
							<label for='txtniv'>Nivel:</label>
							<select id='txtniv' name='txtniv' required onChange='quitar_asignaturas_grupo_focal()'>";
		if(($tie_est==false)&&($tie_not==false)){
							$obj_bd = new data();
							$obj_bd->bd_base_gen();
							$obj_bd->bd_consultar("Select * from m27t order by id");
							if ($obj_bd->numregistros > 0){
								$texto.="<option value='T'";if($r['niv']=="T"){$texto.=" selected";}$texto.=">Sin restricci&oacute;n</option>";
								$i=1;
								while ($i<=$obj_bd->numregistros){
									$registro = $obj_bd->bd_extraer();
									$niv=$registro["niv"];
									$des=$registro["des"];
									$val=$registro["val"];
									$nombre = $niv." ".$des;
								
								    $texto.="<option value='$val'";if($r['niv']==$val){$texto.=" selected";}$texto.=">$nombre</option>";
									
								    $i++;
								}
							}
		}else{
			if($r['niv']=="T"){
				$texto.="<option value='T'>Sin restricci&oacute;n</option>";
			}else{
				$obj_bd = new data();
				$obj_bd->bd_base_gen();
				$obj_bd->bd_consultar("Select * from m27t where val='{$r['niv']}' order by id");
				if ($obj_bd->numregistros > 0){
					$i=1;
					while ($i<=$obj_bd->numregistros){
						$registro = $obj_bd->bd_extraer();
						$niv=$registro["niv"];
						$des=$registro["des"];
						$val=$registro["val"];
						$nombre = $niv." ".$des;
					
					    $texto.="<option value='$val'";if($r['niv']==$val){$texto.=" selected";}$texto.=">$nombre</option>";
						
					    $i++;
					}
				}
			}
		}
		$texto.="			</select>
						</li>
						<li>
							<label for='chkman_val'>Digitar Valoraciones:</label>";
		
		if(($tie_est==false)&&($tie_not==false)){
			$texto.="		<input type='checkbox' id='chkman_val' name='chkman_val' value='1' ";if($r['man_val']=='1'){$texto.=" checked";}$texto.=" onChange='validar_digitar_valoraciones_grupo_focal(this.id)'/><label for='chkman_val' id='lblchkman_val' title='Se digitarán valoraciones'><span></span></label>";
		}else{
			$texto.="		<input type='checkbox' id='chkman_val2' name='chkman_val2' disabled value='1' ";if($r['man_val']=='1'){$texto.=" checked";}$texto.=" onChange='validar_digitar_valoraciones_grupo_focal(this.id)'/><label for='chkman_val' id='lblchkman_val' title='Se digitarán valoraciones'><span></span></label>
							<input type='hidden' id='chkman_val' name='chkman_val' value='{$r['man_val']}'>";
		}
		$texto.="		</li>";
		if(($r['man_val']=='1')&&($id!="")){					
			$texto.="	<li id='lidig_val' style='display: block;'>";
		}else{
			$texto.="	<li id='lidig_val' style='display: none;'>";
		}
		$obj_bd1->bd_consultar("Select * from v02t where (cod_gru_foc='$id')");
		if(($obj_bd1->numregistros == 0)||($id==""))
		{
			$texto.="<div id='encabezado'><h2>Agregar Asignaturas <button type='button' class='bot_for' name = 'agregar' onclick='incluir_asignatura_grupo_focal(&quot;$mat_gru&quot;,&quot;$mat_niv&quot;)'><i class='fa fa-plus fa-fw'></i> </button></h2></div>";
		}
		$texto.="<ul id='uldig_val' style='width:95%;'>";
		$i=0;
		$obj_bd1->bd_consultar("Select * from m49t where (cod_gru_foc='$id')");
		if ($obj_bd1->numregistros > 0)
		{
			while ($i<$obj_bd1->numregistros){
				$registro1 = $obj_bd1->bd_extraer();
				$texto.="		<li id='li_asignatura".$i."'>";
				$texto.="			<div style='width:45%; display: inline-block;'>";
				$texto.="				<label id = 'lblinc_gru_".$i."' style = 'width:30%; text-align:right;'>Grupo:</label>";
				if($tie_not==false){
					$tie_est=false;
					$k=1;
					while(($tie_est==false)&&($k<=4)){
						$sql="Select * from m52t_".$k." where (cod_gru_foc='$id') and (gru='{$registro1['gru']}') and (cod_asi='{$registro1['cod_asi']}')";
						$obj_bd2->bd_consultar($sql,"No");
						if ($obj_bd2->numregistros > 0)
						{
							$tie_est=true;
						}
						$k++;
					}
				}
				if(($tie_est==false)&&($tie_not==false)){
					$texto.="			<select id='cbogru_".$i."' name='cbogru_".$i."' style = 'width:65%;'>
											<option value='-'>...</option>";
					$array_gru=explode(";", $mat_gru);
					$array_niv=explode(";", $mat_niv);
					for($j=0;$j<count($array_gru);$j++){
						if($r['niv']=="T"){
							$texto.="		<option value='{$array_gru[$j]}'";if($array_gru[$j]==$registro1['gru']){$texto.=" selected";}$texto.=">$array_gru[$j]</option>";
						}else{
							if($r['niv']==$array_niv[$j]){
								$texto.="	<option value='{$array_gru[$j]}'";if($array_gru[$j]==$registro1['gru']){$texto.=" selected";}$texto.=">$array_gru[$j]</option>";
							}
						}
					}
					$texto.="			</select>";
				}else{
					$texto.="			<input type='text' id='cbogru_".$i."' name='cbogru_".$i."' style = 'width:65%;' value='{$registro1['gru']}' readonly>";
				}						
				$texto.="			</div>";
				$texto.="			<div style='width:45%; display: inline-block;'>";
				$texto.="				<label id = 'lblinc_asi_".$i."' style = 'width:30%; text-align:right;'>Asignatura:</label>
										<select id='cboasi_".$i."' name='cboasi_".$i."' style = 'width:65%;'>";
				if(($tie_est==false)&&($tie_not==false)){
					$texto.="				<option value='-'>...</option>";

					$nivel=explode("-",$registro1['gru']);
					$obj_bd->bd_consultar("SELECT * from m27t WHERE (niv='{$nivel[0]}')");
					if ($obj_bd->numregistros > 0)
					{
						$registro2 = $obj_bd->bd_extraer();
						$val=$registro2['val']; 
						if($val>=0){
							$campo="n".$val;
						}else{
							$val=abs($val);
							$campo="n_".$val;
						}
					}
					$sql="SELECT cod, des, ".$campo." from m05t WHERE (".$campo."<>'0') order by des";
					$obj_bd2->bd_consultar($sql);
					if ($obj_bd2->numregistros > 0){
						$j=1;
						while ($j<=$obj_bd2->numregistros){
							$registro2 = $obj_bd2->bd_extraer();
							$cod = $registro2[0];
							$des = $registro2[1];
							$texto.="		<option value='$cod'";if($cod==$registro1['cod_asi']){$texto.=" selected";}$texto.=">$des</option>";
						    $j++;
						}
					}
				}else{
					$sql="SELECT cod, des from m05t WHERE (cod='{$registro1['cod_asi']}') order by des";
					$obj_bd2->bd_consultar($sql);
					if ($obj_bd2->numregistros > 0){
						$j=1;
						while ($j<=$obj_bd2->numregistros){
							$registro2 = $obj_bd2->bd_extraer();
							$cod = $registro2[0];
							$des = $registro2[1];
							$texto.="		<option value='$cod'";if($cod==$registro1['cod_asi']){$texto.=" selected";}$texto.=">$des</option>";
						    $j++;
						}
					}
				}						
				$texto.="				</select>
									</div>";
				$texto.="		</li>";
				$i++;
			}
		}
		$texto.="			</ul>
						</li>
							<input type='hidden' id='txtcon_asi' name='txtcon_asi' value='$i'>
						<li><br></li>
						<li>
							<button type='button' class='bot_for' onclick='GuardarGrupoFocal()' name='btnenviar' id='btnenviar'><i class='fas fa-save'></i> Enviar</button>
						</li>
					</ul>
				</div>
			</form>";
		return $texto;	
	}

	function coordinacion_grupos_focales_estudiantes()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		if(isset($_REQUEST['per'])){
			$per_act=$_REQUEST['per'];
		}else{
			$per_act=$this->buscar_periodo();
		}
		$mat_gru="";
		$mat_niv="";
		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m03t order by CAST(niv AS SIGNED), gru");
		if ($obj_bd->numregistros > 0){
			$i=1;
			while ($i<=$obj_bd->numregistros){
				$registro = $obj_bd->bd_extraer();
				$mat_gru.=$registro["gru"].";";		  
				$mat_niv.=$registro["niv"].";";
			    $i++;
			}
		}

		$idenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$id=$obj_fun->decrypt($idenc);
		$pag_act=$obj_fun->encrypt("coordinacion_grupos_focales_estudiantes");
		$pag=$obj_fun->encrypt("coordinacion_grupos_focales_estudiantes_guardar");
		$pag1="pdf/inf_gru_foc.php";
		$pag2="exportar_lista_grupo_focal.php";$pag2_fol="xls/academico/";$pag2_var="txtid;cboperiodo";$pag2_nom="Periodos;Grupos";
		$pag3=$obj_fun->encrypt("coordinacion_grupos_focales_estudiantes_trasladar");

		$cp=$idenc.";".$per_act;
		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m48t where (id='$id')","no");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$texto="
			<form action='page.php?p=$pag' method='post' name='frmregistro_grupo_focal'>
				<input type='hidden' id='txtnue' name='txtnue' value='0'>
				<div id='encabezado'><h2>Estudiantes en el Grupo Focal $ano</h2></div>";
		}
		$texto.="	
				<div id='formulario'>
					
					<input type='hidden' id='txtid' name='txtid' value='$id'>
					<ul>
						<li style='display: inline-block; width: 15%;'>
						  <label for='cboperiodo'>Período:</label>
						  <select name='cboperiodo' id='cboperiodo' onChange='cambiar_periodo_gru_foc(this.id,&quot;$idenc&quot;,&quot;$pag_act&quot;)'>";
								for($i=1;$i<=4;$i++){
									$texto.="<option value='".$i."'";if($i==$per_act){$texto.=" selected";}$texto.=">".$i."°</option>";	
								}
								
							$texto.="
							</select>						
						</li>
						<li style='display: inline-block; width: 65%;'>
							<label for='txtdes' style='width: 15%; display:inline-block;'>Descripción:</label>
							<input type='text'  style='width: 30%; display:inline-block;' id='txtdes' name='txtdes' placeholder='Nombre del Grupo' title='Escriba el nombre del grupo focal' value='{$r['des']}' readonly/>
							<label for='txtniv' style='width: 15%; display:inline-block;text-align:center;'>Nivel:</label>
							<select id='txtniv' style='width: 30%; display:inline-block;' name='txtniv' disabled>";
							$obj_bd = new data();
							$obj_bd->bd_base_gen();
							$obj_bd->bd_consultar("Select * from m27t order by id","no");
							if ($obj_bd->numregistros > 0){
								$texto.="<option value='T'";if($r['niv']=="T"){$texto.=" selected";}$texto.=">Sin restricci&oacute;n</option>";
								$i=1;
								while ($i<=$obj_bd->numregistros){
									$registro = $obj_bd->bd_extraer();
									$niv=$registro["niv"];
									$des=$registro["des"];
									$val=$registro["val"];
									$nombre = $niv." ".$des;
								
								    $texto.="<option value='$val'";if($r['niv']==$val){$texto.=" selected";}$texto.=">$nombre</option>";
									
								    $i++;
								}
							}
			$texto.="		</select>
						</li>
						<li style='display: inline-block; width: 15%;'>
							<button type='button' class='bot_for' id='imprimir' title='Imprimir' onclick='abrir_ventana(&quot;$pag1&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i></button>
							<button type='button' class='bot_for' id='btndescargar' title='Descargar' onclick='descargar(&quot;$pag2&quot;,&quot;$pag2_fol&quot;,&quot;$pag2_var&quot;,&quot;$pag2_nom&quot;)'><i class='fa fa-download fa-fw'></i></button>";
		$obj_bd1 = new data();
		$obj_bd2 = new data();
		$obj_bd3 = new data();
		$obj_bd3->bd_consultar("Select cod_est, cod_gru_foc, cod_asi from m52t_".$per_act." where (cod_gru_foc='".$id."')","no");
		if($obj_bd3->numregistros == 0){
			if($per_act>1){
				$per_ant=$per_act-1;
				$cp=$per_act.";".$id;
				$men3 = "¿Desea copiar los estudiantes del ".$per_ant."º periodo?";
				$obj_bd3->bd_consultar("Select cod_est, cod_gru_foc, cod_asi from m52t_".$per_ant." where (cod_gru_foc='".$id."')","no");
				if($obj_bd3->numregistros > 0){
					$texto.="<button type='button' class='bot_for' style='background: #ffa6a6;' id='btntrasladar' title='Trasladar Estudiantes' onclick='abrir_enlace(&quot;$pag3&quot;,&quot;$men3&quot;,this.id,&quot;$cp&quot;)'><i class='fas fa-people-arrows'></i></button>";
				}
			}
		}
		$texto.="		</li>";
		if($r['man_val']=='1'){					
			$texto.="	<li id='lidig_val' style='display: block;'>";
			
			$i=0;
			$obj_bd1->bd_consultar("Select * from m49t where (cod_gru_foc='$id')","no");
			if ($obj_bd1->numregistros > 0)
			{
				while ($i<$obj_bd1->numregistros){
					$registro1 = $obj_bd1->bd_extraer();
					$texto.="<div id='encabezado'><h2>Grupo ".$registro1['gru']."</h2></div>
							<ul id='uldig_val' style='max-width: 95%; margin:0 auto; height: 100px; resize: vertical; overflow-y: scroll; border:0.1em solid #c1c1c1;'>";
					$obj_bd2->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (gru='".$registro1['gru']."') and mat='1' and can='' order by ape_est, nom_est");
					if ($obj_bd2->numregistros > 0)
					{
						$j=0;
						while ($j<$obj_bd2->numregistros){
							$registro2 = $obj_bd2->bd_extraer();
							$filename="img/fotos_".$_SESSION["ie"]."/miniaturas/".$registro2['cod_est'].".JPG";
					  		if(!file_exists($filename)){
					  			$filename="img/fotos_".$_SESSION["ie"]."/miniaturas/".$registro2['cod_est'].".jpg";
					  		}
					  		$texto.="<li id='li_estudiante".$registro2['cod_est']."' style='border-bottom:0.1em solid #c1c1c1;'>";
							if(file_exists($filename)){
								$texto.="<div style='width:5%; display: inline-block;'><a class='con_imagen'>".$registro2['cod_est']."<img src='$filename' alt='$filename'></a></div>";		
								$texto.="<div style='width:35%; display: inline-block;'><a class='con_imagen'>".$registro2['ape_est']."<img src='$filename' alt='$filename'></a></div>";		
								$texto.="<div style='width:35%; display: inline-block;'><a class='con_imagen'>".$registro2['nom_est']."<img src='$filename' alt='$filename'></a></div>";
							}else{
								$texto.="<div style='width:5%; display: inline-block;'>".$registro2['cod_est']."</div>";		
								$texto.="<div style='width:35%; display: inline-block;'>".$registro2['ape_est']."</div>";		
								$texto.="<div style='width:35%; display: inline-block;'>".$registro2['nom_est']."</div>";								
							}
							$activo=false;
							$bloqueado=false;
							$sql="";
							$obj_bd3->bd_consultar("Select cod_est, cod_gru_foc, cod_asi from m52t_".$per_act." where (cod_gru_foc='".$id."') and (cod_est='".$registro2['cod_est']."')","no");
							if($obj_bd3->numregistros > 0){
								$activo=true;
								$registro3 = $obj_bd3->bd_extraer();
								$sql="Select cod_est, val_not from v10t_".$per_act." where (cod_asi='".$registro3['cod_asi']."') and (cod_est='".$registro2['cod_est']."') LIMIT 1";
								$obj_bd3->bd_consultar("Select cod_est, val_not from v10t_".$per_act." where (cod_asi='".$registro3['cod_asi']."') and (cod_est='".$registro2['cod_est']."') LIMIT 1","No");
								if($obj_bd3->numregistros > 0){
									$bloqueado=true;
								}
							}
							$texto.="	<div style='width:20%; display: inline-block;'>
										<input type='checkbox' id='chkest_gru_foc_".$registro2['cod_est']."' name='chkest_gru_foc_".$registro2['cod_est']."' value='1' ";
										if($activo){$texto.=" checked";}
										if($bloqueado){$texto.=" disabled";}
										$texto.=" onChange='grabar_estudiante_grupo_focal(&quot;$pag&quot;,this,&quot;".$registro2['cod_est']."&quot;,&quot;".$registro1['gru']."&quot;,&quot;$id&quot;,&quot;".$registro1['cod_asi']."&quot;,&quot;$per_act&quot;)'/><label for='chkest_gru_foc_".$registro2['cod_est']."' id='lblchkest_gru_foc_".$registro2['cod_est']."' ";if($bloqueado){$texto.=" title='Posee Valoraciones, No se puede desactivar'";}else{$texto.=" title='Se digitarán valoraciones'";}$texto.="><span></span></label></div>";
							$texto.="</li>";
							$j++;
						}
					}
					$texto.="</ul><br>";
					$i++;
				}

			}
			$texto.="	</li>";
		}else{
			//no maneja valoraciones, verificamos si es para un determinado nivel
			if($r['niv']!='T'){
				$texto.="	<li id='lidig_val' style='display: block;'>";
				$obj_bd1 = new data();
				$obj_bd2 = new data();
				$obj_bd3 = new data();
				$i=0;
				$obj_bd1->bd_consultar("Select * from m03t where (niv='{$r['niv']}')","no");
				if ($obj_bd1->numregistros > 0)
				{
					while ($i<$obj_bd1->numregistros){
						$registro1 = $obj_bd1->bd_extraer();
						$texto.="<div id='encabezado'><h2>Grupo ".$registro1['gru']."</button></h2></div>
								<ul id='uldig_val' style='max-width: 95%; margin:0 auto; height: 100px; resize: vertical; overflow-y: scroll; border:0.1em solid #c1c1c1;'>";
						$obj_bd2->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (gru='".$registro1['gru']."') and mat='1' and can='' order by ape_est, nom_est","no");
						if ($obj_bd2->numregistros > 0)
						{
							$j=0;
							while ($j<$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();
								$filename="img/fotos_".$_SESSION["ie"]."/miniaturas/".$registro2['cod_est'].".JPG";
						  		if(!file_exists($filename)){
						  			$filename="img/fotos_".$_SESSION["ie"]."/miniaturas/".$registro2['cod_est'].".jpg";
						  		}
						  		$texto.="<li id='li_estudiante".$registro2['cod_est']."' style='border-bottom:0.1em solid #c1c1c1;'>";
								if(file_exists($filename)){
									$texto.="	<div style='width:5%; display: inline-block;'><a class='con_imagen'>".$registro2['cod_est']."<img src='$filename' alt='$filename'></a></div>";		
									$texto.="	<div style='width:35%; display: inline-block;'><a class='con_imagen'>".$registro2['ape_est']."<img src='$filename' alt='$filename'></a></div>";		
									$texto.="	<div style='width:35%; display: inline-block;'><a class='con_imagen'>".$registro2['nom_est']."<img src='$filename' alt='$filename'></a></div>";
								}else{
									$texto.="	<div style='width:5%; display: inline-block;'>".$registro2['cod_est']."</div>";		
									$texto.="	<div style='width:35%; display: inline-block;'>".$registro2['ape_est']."</div>";		
									$texto.="	<div style='width:35%; display: inline-block;'>".$registro2['nom_est']."</div>";								
								}
								$obj_bd3->bd_consultar("Select cod_est, cod_gru_foc from m52t_".$per_act." where (cod_gru_foc='".$id."') and (cod_est='".$registro2['cod_est']."')","no");
								$texto.="	<div style='width:20%; display: inline-block;'><input type='checkbox' id='chkest_gru_foc_".$registro2['cod_est']."' name='chkest_gru_foc_".$registro2['cod_est']."' value='1' ";if ($obj_bd3->numregistros > 0){$texto.=" checked";}$texto.=" onChange='grabar_estudiante_grupo_focal(&quot;$pag&quot;,this,&quot;".$registro2['cod_est']."&quot;,&quot;".$registro1['gru']."&quot;,&quot;$id&quot;,&quot;".$registro1['cod_asi']."&quot;)'/><label for='chkest_gru_foc_".$registro2['cod_est']."' id='lblchkest_gru_foc_".$registro2['cod_est']."' title='Se digitarán valoraciones'><span></span></label></div>";
								$texto.="</li>";
								$j++;
							}
						}
						$texto.="</ul><br>";
						$i++;
					}

				}
				$texto.="	</li>";

			}else{
				//No maneja valoraciones y no tiene restricción de grado
				$texto.="	<li id='lidig_val' style='display: block;'>";
				$obj_bd1 = new data();
				$obj_bd2 = new data();
				$obj_bd3 = new data();
				$i=0;
				$obj_bd1->bd_consultar("Select * from m03t order by CAST(niv AS SIGNED), gru","no");
				if ($obj_bd1->numregistros > 0)
				{
					while ($i<$obj_bd1->numregistros){
						$registro1 = $obj_bd1->bd_extraer();
						$texto.="<div id='encabezado'><h2>Grupo ".$registro1['gru']."</button></h2></div>
								<ul id='uldig_val' style='max-width: 95%; margin:0 auto; height: 100px; resize: vertical; overflow-y: scroll; border:0.1em solid #c1c1c1;'>";
						$obj_bd2->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (gru='".$registro1['gru']."') and mat='1' and can='' order by ape_est, nom_est","no");
						if ($obj_bd2->numregistros > 0)
						{
							$j=0;
							while ($j<$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();
								$filename="img/fotos_".$_SESSION["ie"]."/miniaturas/".$registro2['cod_est'].".JPG";
						  		if(!file_exists($filename)){
						  			$filename="img/fotos_".$_SESSION["ie"]."/miniaturas/".$registro2['cod_est'].".jpg";
						  		}
						  		$texto.="<li id='li_estudiante".$registro2['cod_est']."' style='border-bottom:0.1em solid #c1c1c1;'>";
								if(file_exists($filename)){
									$texto.="	<div style='width:5%; display: inline-block;'><a class='con_imagen'>".$registro2['cod_est']."<img src='$filename' alt='$filename'></a></div>";		
									$texto.="	<div style='width:35%; display: inline-block;'><a class='con_imagen'>".$registro2['ape_est']."<img src='$filename' alt='$filename'></a></div>";		
									$texto.="	<div style='width:35%; display: inline-block;'><a class='con_imagen'>".$registro2['nom_est']."<img src='$filename' alt='$filename'></a></div>";
								}else{
									$texto.="	<div style='width:5%; display: inline-block;'>".$registro2['cod_est']."</div>";		
									$texto.="	<div style='width:35%; display: inline-block;'>".$registro2['ape_est']."</div>";		
									$texto.="	<div style='width:35%; display: inline-block;'>".$registro2['nom_est']."</div>";								
								}
								$obj_bd3->bd_consultar("Select cod_est, cod_gru_foc from m52t_".$per_act." where (cod_gru_foc='".$id."') and (cod_est='".$registro2['cod_est']."')","no");
								$texto.="	<div style='width:20%; display: inline-block;'><input type='checkbox' id='chkest_gru_foc_".$registro2['cod_est']."' name='chkest_gru_foc_".$registro2['cod_est']."' value='1' ";if ($obj_bd3->numregistros > 0){$texto.=" checked";}$texto.=" onChange='grabar_estudiante_grupo_focal(&quot;$pag&quot;,this,&quot;".$registro2['cod_est']."&quot;,&quot;".$registro1['gru']."&quot;,&quot;$id&quot;,&quot;".$registro1['cod_asi']."&quot;)'/><label for='chkest_gru_foc_".$registro2['cod_est']."' id='lblchkest_gru_foc_".$registro2['cod_est']."' title='Se digitarán valoraciones'><span></span></label></div>";
								$texto.="</li>";
								$j++;
							}
						}
						$texto.="</ul><br>";
						$i++;
					}

				}
			}
		}
		$texto.="	</ul>
				</div>
			</form>";
		return $texto;	
	}

	function coordinacion_grupos_focales_estudiantes_trasladar(){
		$obj_fun= new functions();
		$var_cp = explode(";",$_REQUEST['cp']);
		$per_act = $var_cp[0];
		$id = $var_cp[1];

		$obj_bd3 = new data();
		$obj_bd3->bd_consultar("Select cod_est, cod_gru_foc, cod_asi from m52t_".$per_act." where (cod_gru_foc='".$id."')","no");
		if($obj_bd3->numregistros == 0){
			if($per_act>1){
				$per_ant=$per_act-1;
				
				$sql = "INSERT INTO m52t_".$per_act." (cod_gru_foc, gru, cod_asi, cod_est, usu, fec, hor) SELECT cod_gru_foc, gru, cod_asi, cod_est, usu, fec, hor FROM m52t_".$per_ant." WHERE cod_gru_foc='".$id."'";
				$obj_bd3->bd_consultar($sql,"no");
			}
		}
		$idenc=$obj_fun->encrypt($id);
		$pag='coordinacion_grupos_focales_estudiantes';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."&per=$per_act&c=$idenc'</script>";
	}

	function coordinacion_grupos_focales_eliminar()
	{
		$idenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$id=$obj_fun->decrypt($idenc);

		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd->bd_consultar("Select * from m48t where (id='$id')","No");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$i=1;
			$tie_est=false;
			while(($tie_est==false)&&($i<=4)){
				$obj_bd->bd_consultar("Select * from m52t_".$i." where (cod_gru_foc='$id')","No");
				if ($obj_bd->numregistros > 0)
				{
					$tie_est=true;
				}
				$i++;
			}
			if($tie_est==false){
				@session_start();
				$usu=$_SESSION['ced_pro'];
			
				date_default_timezone_set("America/Bogota");
				
				$fec=date('Y/m/d', time());
				$hor=date('H:i', time());
			
				$campos 	= "des, niv, man_val, usu, fec, hor"; 
				$valores	= "'{$r['des']}', '{$r['niv']}', '{$r['man_val']}', '$usu', '$fec', '$hor'"; 
				$obj_bd->bd_insertar("m48t_eli",$campos,$valores);

				$condicion 	= "id='$id'";
				$obj_bd->bd_eliminar("m48t",$condicion);

				$obj_bd->bd_consultar("Select * from m49t where (cod_gru_foc='$id')","No");
				if ($obj_bd->numregistros > 0)
				{
					$i=0;
					while($i<$obj_bd->numregistros){
						$r = $obj_bd->bd_extraer();
					
						$campos 	= "cod_gru_foc, gru, cod_asi"; 
						$valores	= "'{$r['cod_gru_foc']}', '{$r['gru']}', '{$r['cod_asi']}'"; 
						$obj_bd1->bd_insertar("m49t_eli",$campos,$valores);
						$i++;
					}
					$condicion 	= "cod_gru_foc='$id'";
					$obj_bd->bd_eliminar("m49t",$condicion);
				}

				$texto='ELIMINACIÓN DE GRUPO FOCAL. \\n \\n El grupo focal se ha eliminado de forma satisfactoria';
				print "<script>alert('".$texto."')</script>";
				
			}else{
				$texto='ADVERTENCIA!!. \\n \\n No se puede eliminar el grupo focal porque tiene estudiantes asignados.';
				print "<script>alert('".$texto."')</script>";
			}
			$pag='coordinacion_grupos_focales';
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
		}
		$obj_bd->bd_desconectar();
	}

	function coordinacion_grupos_focales_planeador()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$cedula=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		$fec_cie=$_SESSION['fec_cie'];
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$per_act=$this->buscar_periodo();
		
		if(isset($_REQUEST['c'])){
			$idenc=$_REQUEST['c'];
		}else{
			if(isset($_REQUEST['cp'])){
				$idenc=$_REQUEST['cp'];
			}
		}
		$obj_fun= new functions();
		$id=$obj_fun->decrypt($idenc);
		$cp=$idenc;
		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m48t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
		}
		$pag=$obj_fun->encrypt('coordinacion_grupos_focales_planeador_digitar');
		$pag1=$obj_fun->encrypt('coordinacion_grupos_focales_planeador_notas');
		
		$texto="
		<div id='encabezado'><h2>Planeador Diario de Clases Grupos Focales $ano</h2></div>
		<form action='' method='post' enctype='multipart/form-data'>
			<input name='txtdoc_uid' type='hidden' value='$cedula'/>
			<input name='txtcon' type='hidden' value='0'/>
			<input type='hidden' name='txtfec' id='txtfec' value='$fec'>
			<div id='formulario'>
			  <ul>
				  <li style='display: inline-block; width: 20%;'>
					  <label for='cboperiodo'>Período:</label>
					  <select name='cboperiodo' id='cboperiodo' onChange='mostrar_importar(this.id,&quot;$per_act&quot;,&quot;$fec&quot;,&quot;$fec_cie&quot;)'>";
							for($i=1;$i<=4;$i++){
								$texto.="<option value='".$i."'";if($i==$per_act){$texto.=" selected";}$texto.=">".$i."°</option>";	
							}
							
						$texto.="
						</select>						
					</li>
					<li style='display: inline-block; width: 75%;'>
						<label for='txtdes' style='width: 15%; display:inline-block;'>Descripción:</label>
						<input type='text'  style='width: 40%; display:inline-block;' id='txtdes' name='txtdes' placeholder='Nombre del Grupo' title='Escriba el nombre del grupo focal' value='{$r['des']}' readonly/>
						<input type='hidden' id='cbogrupos' name='cbogrupos' value='$id'/>
						<label for='txtniv' style='width: 15%; display:inline-block;text-align:center;'>Nivel:</label>
						<select id='txtniv' style='width: 20%; display:inline-block;' name='txtniv' disabled>";
						$obj_bd = new data();
						$obj_bd->bd_base_gen();
						$obj_bd->bd_consultar("Select * from m27t order by id");
						if ($obj_bd->numregistros > 0){
							$texto.="<option value='T'";if($r['niv']=="T"){$texto.=" selected";}$texto.=">Sin restricci&oacute;n</option>";
							$i=1;
							while ($i<=$obj_bd->numregistros){
								$registro = $obj_bd->bd_extraer();
								$niv=$registro["niv"];
								$des=$registro["des"];
								$val=$registro["val"];
								$nombre = $niv." ".$des;
							
							    $texto.="<option value='$val'";if($r['niv']==$val){$texto.=" selected";}$texto.=">$nombre</option>";
								
							    $i++;
							}
						}
		$texto.="		</select>
					</li>		
					<li><br></li>";
		$texto.="</ul>
			</div>
			<div id='encabezado'><h2></h2></div>
			<div id='formulario' style='text-align:left;'>	
				<ul>
					<li>";			
		$texto.="		<button type='button' class='bot_for' name = 'btnplaneador_maestro' onclick='validar_per_gru(&quot;$pag&quot;)'><i class='fa fa-indent fa-fw'></i>Planeador Diario</button>";
		/*if(($fec<=$fec_cie)||($coo=="1")){			
			$texto.="	<button type='button' class='bot_for' id='btnsubir' style='visibility:visible;' onclick='upload_crear()'><i class='fa fa-upload fa-fw'></i> Importar</button>";
		}else{			
			$texto.="	<button type='button' class='bot_for' id='btnsubir' style='visibility:hidden;' onclick='upload_crear()'><i class='fa fa-upload fa-fw'></i> Importar</button>";
		}

				<button type='button' class='bot_for' id='btndescargar' name='btndescargar' onclick='descargar(&quot;$pag4&quot;,&quot;$pag4_fol&quot;,&quot;$pag4_var&quot;,&quot;$pag4_nom&quot;)'><i class='fa fa-download fa-fw'></i>Descargar</button>
		*/
		$texto.="		 		<button type='button' class='bot_for' name = 'btnplaneador_notas' onclick='validar_all_cbo(&quot;$pag1&quot;)'><i class='fa fa-book fa-fw'></i>Notas</button>";
		$texto.="
					</li>
				</ul>
			</div>";
		/*<form action='page.php?p=$pag5' method='post' name='frmupload' enctype='multipart/form-data'>
					<input type='hidden' id='txtper' name='txtper' value='$per_act'>
					<input type='file' name='txtarc' id='txtarc' placeholder='Nombre de Archivo' title='Nombre de Archivo' required>
					<button type='button' id='btnenviar' class='bot_for' onclick='validar_archivo(this.form)'>Subir</button>
				</form>*/
		$texto.="
			<div id='upload' class='detalle' style='visibility : hidden;'>
				<ul>
					<li style='width:95%;'>
					
					<div class='container'>
					  <!-- multiple file upload form -->
					  
					  	<input type='file' name='txtarc' id='txtarc' placeholder='Nombre de Archivo' title='Nombre de Archivo' accept='application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' required>
					    <button type='submit' class='bot_for'><i class='fas fa-save'></i> Subir</button>
					  
					  <div class='status'></div>
					  <script type='text/javascript' src='../js/jquery.js'></script>
					  <script type='text/javascript' src='../js/jquery.form.js'></script>
					</div>
					</li>
				</ul>
		 	</div>
	 	</form>";		
		return $texto;			   
	}

	function coordinacion_grupos_focales_planeador_digitar(){ 		  
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		$fec_cie=$_SESSION['fec_cie'];

		$per_act=$this->buscar_periodo();
		if($_REQUEST["cp"]){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$per=$var_cp[0];
			$cod_gru_foc=$var_cp[1];
		}else{
			$per=$_REQUEST['per'];
			$cod_gru_foc=$_REQUEST['g'];			
		}

		$cp=$per.";".$cod_gru_foc.";";
		
		$obj_fun= new functions();
		$cod_gru_focenc=$obj_fun->encrypt($cod_gru_foc);
		$pag=$obj_fun->encrypt('coordinacion_grupos_focales_planeador_digitar_guardar');
		$pag2=$obj_fun->encrypt('coordinacion_grupos_focales_planeador');
		$pag3="pdf/inf_pla.php";

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		
		$fec_act=date('Y-m-d', time());
		$dia_ano=$_SESSION["dia_ant_cal"];
		$fec_ant_cal=date('Y-m-d',strtotime("$fec_act +$dia_ano days"));		
		
		$obj_bd = new data ();
		$obj_bd1 = new data ();

		$obj_bd->bd_consultar("Select * from m48t where (id='$cod_gru_foc')","no");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$des_gru = $r['des'];
		}

		$obj_bd1->bd_consultar("Select * from m49t where (cod_gru_foc='$cod_gru_foc')","no");
        if ($obj_bd1->numregistros > 0)
        {
            $r = $obj_bd1->bd_extraer();
            $asi = $r['cod_asi'];
            $gru = $r['gru'];

            $obj_bd1->bd_consultar("Select * from m03t where (gru='$gru')","no");
	        if ($obj_bd1->numregistros > 0)
	        {
	            $r_gru = $obj_bd1->bd_extraer();
	            $val_niv= $r_gru['niv'];
			}
        }

        $mat_cod="";
        $mat_ind_des="";
		$obj_bd1->bd_consultar("SELECT cod, ind_des FROM v38t WHERE (p".$per."='1') and (cod_asi='$asi') and (niv='$val_niv') ORDER BY cod","no");
		if ($obj_bd1->numregistros > 0)
		{		
			$i=1;
			while ($i<$obj_bd1->numregistros)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$mat_cod.=$registro1["cod"].";";		  
				$mat_ind_des.=htmlspecialchars($registro1["ind_des"], ENT_QUOTES).";";
				$i++;
			}
			$registro1 = $obj_bd1->bd_extraer();
			$mat_cod.=$registro1["cod"];
			$mat_ind_des.=htmlspecialchars($registro1["ind_des"], ENT_QUOTES);			
		}else{
			$mat_cod="";
			$mat_ind_des="No hay Indicadores ...";
		}

		$obj_bd2 = new data ();
		$obj_bd3 = new data ();

		$texto = "
			<div id='encabezado'><h2>Planeador Diario de Clases x Grupo Focal $ano</h2></div>
			<form name='frmdig_pla' action='page.php?p=$pag&g=$cod_gru_foc&per=$per' method='post' enctype='multipart/form-data'>
				<input name='txtced' type='hidden' value='$ced'/>
				<input name='txthoy' type='hidden' value='$fec_act'/>
				<input name='txtfec_ant_cal' type='hidden' value='$fec_ant_cal'/>
				<input name='txtgru_foc' type='hidden' value='$cod_gru_foc'/>
				<input name='txtgru' type='hidden' value='$gru'/>
				<input name='txtasi' type='hidden' value='$asi'/>
				<input name='txtper' type='hidden' value='$per'/>
				<div id='formulario'>
					<ul>
						<li style='display: inline-block; width: 10%;'>
							<label for='txtper2' style='display: inline-block; width: 57%;'>Período</label>
							<input type='text' style='display: inline-block; width: 37%;' id='txtper2' value='$per' name='txtper2' required disabled='disabled'/>
						</li>			
						<li style='display: inline-block; width: 85%;'>
							<label for='txtdes' style='width: 15%; display:inline-block;'>Descripción:</label>
							<input type='text'  style='width: 40%; display:inline-block;' id='txtdes' name='txtdes' placeholder='Nombre del Grupo' title='Escriba el nombre del grupo focal' value='$des_gru' readonly/>
							<label for='txtniv' style='width: 15%; display:inline-block;text-align:center;'>Nivel:</label>
							<select id='txtniv' style='width: 20%; display:inline-block;' name='txtniv' disabled>";
							$obj_bd = new data();
							$obj_bd->bd_base_gen();
							$obj_bd->bd_consultar("Select * from m27t order by id");
							if ($obj_bd->numregistros > 0){
								$texto.="<option value='T'";if($r['niv']=="T"){$texto.=" selected";}$texto.=">Sin restricci&oacute;n</option>";
								$i=1;
								while ($i<=$obj_bd->numregistros){
									$registro = $obj_bd->bd_extraer();
									$niv=$registro["niv"];
									$des=$registro["des"];
									$val=$registro["val"];
									$nombre = $niv." ".$des;
								
								    $texto.="<option value='$val'";if($r['niv']==$val){$texto.=" selected";}$texto.=">$nombre</option>";
									
								    $i++;
								}
							}
		$texto.="			</select>
						</li>";
		if(($per==$per_act) and ($fec_act>$fec_cie)){
			$texto.="	<li style='display: inline-block; width: 75%;'>
							<p>La fecha límite para digitar el planeador en el $per ° periodo fue $fec_cie.</p>
						</li>";			
		}else{
			if($per<$per_act){
					$texto.="
						<li style='display: inline-block; width: 75%;'>
							<p><br>El $per ° periodo ya finalizó.</p>
						</li>";
			}
		}
		$texto.="	</ul>
			</div>
			<div id='detalle1' class='detalle'>
				<ul>
					<li style='width:3%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.5em;'><label><i class='fas fa-check'></i></label></li>
					<li style='width:12%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Fecha</label></li>
					<div class='planeador_indicador_mostrar' id='planeador_indicador'>
						<li style='width:46%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Indicador de Desempe&ntilde;o</label></li>
						<li style='width:46%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Actividad</label></li>
						<li style='width:3%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;' title='Agregar al Calendario'><label><i class='fas fa-calendar-alt'></i></label></li>
						<a onclick='mostrar_adaptaciones_curriculares()'><li style='width:3%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;' title='Mostrar Adaptaciones'><label><i class='fas fa-angle-double-left'></i></label></li></a>
					</div>
					<div class='planeador_indicador_ocultar' id='planeador_adaptaciones'>
						<a onclick='ocultar_adaptaciones_indicadores()'><li style='width:3%; background:#92e745; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;' title='Ocultar Adaptaciones'><label><i class='fas fa-angle-double-right'></i></label></li></a>
						<li style='width:32%; background:#92e745; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Adaptaciones Curriculares</label></li>
						<li style='width:31%; background:#92e745; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Recursos</label></li>
						<li style='width:32%; background:#92e745; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Encuentro de Saberes</label></li>
					</div>
				</ul>";
			if($per==1){
				$fec_ini_bim=$_SESSION['fec_ini_ano_lec'];
			}else{
				$per_ant=$per-1;
				$fec_ini_bim=date("Y-m-d",strtotime($_SESSION['fin_'.$per_ant]." +1 days"));
			}
			$fec_fin_bim=$_SESSION['fin_'.$per];

			$obj_bd2->bd_consultar("Select * from v02t where (per='$per') and (gru='$gru') and (cod_asi='$asi') order by fec");
			$i=0;
	
			while ($i<$obj_bd2->numregistros)
			{	
				$registro2 = $obj_bd2->bd_extraer();
				$id=$registro2['id'];
				$fec=$registro2['fec'];
				$fec_ini_bim=date("Y-m-d",strtotime($fec." +1 days"));
				$tem=stripslashes($registro2['tem']);
				$act=stripslashes($registro2['act']);
				$ada_cur=stripslashes($registro2['ada_cur']);
				$rec=stripslashes($registro2['rec']);
				$enc_sab=stripslashes($registro2['enc_sab']);
				$ced_mae=$registro2['ced_mae'];
				$inc_cal=$registro2['inc_cal'];
				
				$texto.="
				<ul style='border:0.1em solid #0CC;'>
					<li style='width:3%;'>";if(($ced==$ced_mae)||($coo=="1")){$texto.="<input type='checkbox' name='chk".$i."' id='chk".$i."' value='1' checked><label for='chk".$i."' title='Al desactivar esta casilla no se incluirá la planeación de este día'><span></span></label>";}else{$texto.="<i class='fas fa-check'></i><input type='hidden' name='chk".$i."' id='chk".$i."' value='1'>";}
			$texto.="<input type='hidden' name='txtid".$i."' id='txtid".$i."' value='".$id."'></li>
					<li style='width:12%;'>
						<input type='hidden' name='txtfec_act".$i."' id='txtfec_act".$i."' value='".$fec."'>
						<input type='date' name='txtfec".$i."' id='txtfec".$i."' value='".$fec."' title = 'Fecha de Inicio de la actividad' onchange='verificar_calendario_dias(&quot;$i&quot;,&quot;$fec_ant_cal&quot;)' style='width:100%' required";if($ced!=$ced_mae){$texto.=" readonly";}$texto.="></li>
					<div class='planeador_indicador_mostrar' id='planeador_indicador".$i."'>
					<li style='width:46%;'>";
						$obj_bd1->bd_consultar("SELECT cod, ind_des FROM v38t WHERE (p".$per."='1') and (cod_asi='$asi') and (niv='$val_niv') ORDER BY cod");
						if ($obj_bd1->numregistros > 0)
						{
							$texto.="
							<select id='txttem".$i."' name='txttem".$i."' title='Indicador de Desempeño' style='width:100%' required";if($ced!=$ced_mae){if($coo!="1"){$texto.=" readonly";}}$texto.=">
								<option value=''>Seleccione un indicador ...</option>";
							$j=1;
							while ($j<=$obj_bd1->numregistros)
							{	
								$registro2 = $obj_bd1->bd_extraer();
								$cod=$registro2['cod'];
								$ind_des=$registro2['ind_des'];
								$texto.="<option value='".($cod)."' title='".$ind_des."' ";if($registro2['cod']==$tem){$texto.="selected";}$texto.=">$ind_des</option>";
								$j++;
							}							
						}else{
							$texto.="<select id='txttem".$i."' name='txttem".$i."' title='Indicador de Desempeño' style='width:100%' readonly>
										<option value=''>No hay Indicadores...</option>";
						}
				$texto.="   </select>
					</li>
					<li style='width:46%;'><textarea cols='50' id='txtact".$i."' name='txtact".$i."' title='Digite la actividad' style='width:100%' required";if($ced!=$ced_mae){$texto.=" readonly";}$texto.=">$act</textarea></li>
					<li style='width:3%; text-align: center;'>";
			$id_cal=0;
			if($fec>=$fec_ant_cal){
				if($inc_cal=='1'){
					
					$obj_bd3->bd_consultar("Select * from v27t where (fec='$fec') and (cod_asi='$asi') and (gru='$gru')");
					if($obj_bd3->numregistros>0){
						$registro3 = $obj_bd3->bd_extraer();
						$id_cal=$registro3['id'];
					}
				}
				$estilo_check=" style='visibility: visible;'";
			}else{
				if($inc_cal=='1'){
					$texto.="<i class='fas fa-check'></i>";
				}
				$estilo_check=" style='visibility: hidden;'";
			}
			$texto.="<input type='hidden' name='txtid_cal".$i."' id='txtid_cal".$i."' value='".$id_cal."'>";
			$texto.="<input type='checkbox' name='chkinc_cal".$i."' id='chkinc_cal".$i."' value='1' onChange='verificar_calendario_actividades(&quot;$i&quot;,&quot;$gru&quot;)' title='Al activar esta casilla la actividad se incluirá en el calendario' ";if($inc_cal=='1'){$texto.="checked";}$texto.="><label for='chkinc_cal".$i."' id='lblchkinc_cal".$i."' title='Al activar esta casilla la actividad se incluirá en el calendario'".$estilo_check."><span></span></label>";
			$texto.="</li>
					 <li style='width:3%; text-align: center;'></li>
					 </div>
					 <div class='planeador_indicador_ocultar' id='planeador_adaptaciones".$i."'>
					 	<li style='width:3%; text-align: center;'></li>
					 	<li style='width:32%;'><textarea cols='50' id='txtada_cur".$i."' name='txtada_cur".$i."' title='Digite las Adaptaciones Curriculares' placeholder='Digite las adaptaciones curriculares' style='width:100%'";if($ced!=$ced_mae){$texto.=" readonly";}$texto.=">$ada_cur</textarea></li>
					 	<li style='width:31%;'><textarea cols='50' id='txtrec".$i."' name='txtrec".$i."' title='Digite los Recursos' placeholder='Digite los recursos' style='width:100%'";if($ced!=$ced_mae){$texto.=" readonly";}$texto.=">$rec</textarea></li>
					 	<li style='width:32%;'><textarea cols='50' id='txtenc_sab".$i."' name='txtenc_sab".$i."' title='Digite el Encuentro de Saberes' placeholder='Digite el encuentro de saberes' style='width:100%'";if($ced!=$ced_mae){$texto.=" readonly";}$texto.=">$enc_sab</textarea></li>
					 </div>
				</ul>";
				
				$i++;
			}

			$texto.="<input name='txtcon' id='txtcon' type='hidden' value='".$i."'/>
					 <div style='display: none;'><input name='txtfec_ini_bim' type='text' value='".$fec_ini_bim."'/></div>
					 <input name='txtfec_fin_bim' type='hidden' value='".$fec_fin_bim."'/>
			</div>";
			$i=$i-1;
		if(($jef_dep=="1")||($coo=="1")){			
			$texto.="
			<div id='detalle2' class='detalle'>
				<ul>
					<li style='width:3%; background:#E1C4C4; text-align:center; border:0.1em solid #92852E; border-radius:0.5em;'><label><i class='fas fa-check'></i></label></li>
					<li style='width:17%; background:#E1C4C4; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Fecha</label></li>
					<li style='width:75%; background:#E1C4C4; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Anotación al Planeador</label></li>
				</ul>";
			
			$obj_bd2->bd_consultar("Select * from v49t where (per='$per') and (cod_gru_foc='$id') order by fec");
			
			$j=1;
	
			while ($j<=$obj_bd2->numregistros)
			{
				$registro2 = $obj_bd2->bd_extraer();
				$id=$registro2['id'];
				$fec=$registro2['fec'];
				$apo=stripslashes($registro2['apo']);
				$ano=stripslashes($registro2['ano']);
				
				$texto.="
				<ul style='border:0.1em solid #0CC;'>
					<li style='width:5%;'><input type='checkbox' name='chk2".$j."' id='chk2".$j."' value='1' title='Active esta casilla si aprueba el planeador' ";if($apo=='1'){$texto.=" checked";}$texto.="><label for='chk2".$j."' id='lblchk2".$j."' title='Active esta casilla si aprueba el planeador'><span></span></label>
					<input type='hidden' name='txtid2".$j."' id='txtid2".$j."' value='".$id."'></li>
					<li style='width:10%;'><input type='date' name='txtfec2".$j."' id='txtfec2".$j."' value='".$fec."' style='width:100%' title='Fecha de realizada la anotación' required></li>
					<li style='width:80%;'><textarea cols='50' id='txtano2".$j."' name='txtano2".$j."' title='Digite la anotación al planeador' style='width:100%' required>$ano</textarea></li>
				</ul>";
				
				$j+=1;
			}
			$texto.="<input name='txtcon2' type='hidden' value='".$j."'/>
			</div>
			<div id='encabezado'><h2></h2></div>
			<div id='formulario' style='text-align:left;'>	
				<ul>
					<li>";
		}
		$bot_gua=false;
		if((($per==$per_act) and ($fec_act<=$fec_cie))||($per>$per_act)||($jef_dep=="1")||($coo=="1"))
		{
			$texto.="
				<button type='button' class='bot_for' name = 'agregar' onclick='planeador_crear(&quot;$mat_cod&quot;,&quot;$mat_ind_des&quot;)'><i class='fa fa-plus fa-fw'></i> Día</button>
				<button type='button' class='bot_for' onclick='guardar_planeador()'><i class='fas fa-save'></i> Guardar</button>
			";
			
		}		
		if(($jef_dep=="1")||($coo=="1")){
			$texto.="
					<button type='button' class='bot_for' name = 'agregar' onclick='planeador_crear_anotacion()'><i class='fa fa-plus fa-fw'></i> Anotación</button>";
		}
		
		$men_reg="¿Salir sin guardar cambios?";
		$texto.="<button type='button' class='bot_for' id='cancelar' onclick='abrir_enlace(&quot;$pag2&quot;,&quot;$men_reg&quot;,this.id,&quot;$cod_gru_focenc&quot;)'><i class='fas fa-sign-out-alt'></i> Regresar</button>
				</li>
			</ul>
		</div>
		</form>";
			
			
		return $texto;
	}

	function coordinacion_grupos_focales_planeador_digitar_guardar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced_mae=$_SESSION['ced_pro'];
		$per_act=$this->buscar_periodo();
		$per=$_REQUEST['per'];
		$cod_gru_foc=$_REQUEST['g'];

		date_default_timezone_set("America/Bogota");
		$hor_cre=date('H:i', time());
		$fec_cre=date('Y-m-d', time());
		
		$con=$_POST['txtcon'];
		
		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd1->bd_consultar("Select * from m49t where (cod_gru_foc='$cod_gru_foc')","No");
        if ($obj_bd1->numregistros > 0)
        {
	        $k=0;
			while ($k<$obj_bd1->numregistros){
	            $r = $obj_bd1->bd_extraer();
	            $cod_asi = $r['cod_asi'];
	            $gru = $r['gru'];
	        
			
				$obj_bd->bd_consultar("SELECT cod_are, agr_niv from m05t where (cod='$cod_asi')","No");
				if ($obj_bd->numregistros > 0){
					$registro = $obj_bd->bd_extraer();
					$cod_are=$registro['cod_are'];
					$agr_niv=$registro['agr_niv'];
				}

				$i=0;
				$j=1;
				while ($i<$con)
				{	
					$chkdes=$_POST['chk'.$i];
					$id=$_POST['txtid'.$i];
					$fec_act=$_POST['txtfec_act'.$i];
					$fec=$_POST['txtfec'.$i];
					$text = str_replace('"', "'", $_POST['txttem'.$i]);
					$text = str_replace(';', ",", $text);
					$text = str_replace('#', "Nº", $text);  
					$tem=mberegi_replace("[\n|\r|\n\r|\t|\0|\x0B]", " ",$text);
					$tem=addslashes(trim($tem));
					$act=addslashes($_POST['txtact'.$i]);
					$ada_cur=addslashes($_POST['txtada_cur'.$i]);
					$rec=addslashes($_POST['txtrec'.$i]);
					$enc_sab=addslashes($_POST['txtenc_sab'.$i]);
					$id_cal=$_POST['txtid_cal'.$i];
					$inc_cal=$_POST['chkinc_cal'.$i];
					
					if($chkdes=='1') 
					{
						if($tem!='')
						{
							if($id!=0)
							{
								if($id_cal==0){
									if($inc_cal=='1'){
										$obj_bd->bd_consultar("select * from v27t where (gru='$gru') and (fec='$fec') and (tip='0')","No");
										if($obj_bd->numregistros>=$_SESSION['max_act_cal']){
											$texto="Advertencia!!. \\n \\n Ya hay ".$_SESSION['max_act_cal']." actividades para el día ".$fec;
											print "<script>alert('".$texto."')</script>";

											$inc_cal="";
										}else{
											$campos="ced_mae, cod_asi, gru, fec, des, tip, fec_cre, hor_cre, cod_are, agr_niv";
											$valores="'$ced_mae', '$cod_asi', '$gru', '$fec', '$act', '0', '$fec_cre', '$hor_cre', '$cod_are', '$agr_niv'";
											$obj_bd->bd_insertar('v27t',$campos,$valores,"No");
										}
									}
								}else{
									$condicion="(gru='$gru') and (cod_asi='$cod_asi') and (fec='$fec_act')";
									$obj_bd->bd_eliminar_cond('v27t',$condicion,"No");

									if($inc_cal=='1'){
										$obj_bd->bd_consultar("select * from v27t where (gru='$gru') and (fec='$fec') and (tip='0')","No");
										if($obj_bd->numregistros>=$_SESSION['max_act_cal']){
											$texto="Advertencia!!. \\n \\n Ya hay ".$_SESSION['max_act_cal']." actividades para el día ".$fec;
											print "<script>alert('".$texto."')</script>";
											$inc_cal="";
										}else{
											$campos="ced_mae, cod_asi, gru, fec, des, tip, fec_cre, hor_cre, cod_are, agr_niv";
											$valores="'$ced_mae', '$cod_asi', '$gru', '$fec', '$act', '0', '$fec_cre', '$hor_cre', '$cod_are', '$agr_niv'";
											$obj_bd->bd_insertar('v27t',$campos,$valores,"No");
										}
									}
								}

								$valores="fec='$fec', tem='$tem', act='$act', inc_cal='$inc_cal', ada_cur='$ada_cur', rec='$rec', enc_sab='$enc_sab', cod_gru_foc='$cod_gru_foc'";
								$condicion="(per='$per') and (gru='$gru') and (cod_asi='$cod_asi') and (fec='$fec_act')";
								$obj_bd->bd_modificar_cond('v02t',$valores,$condicion,"No");
							}
							else
							{
								if($inc_cal=='1'){
									if($inc_cal=='1'){
										$obj_bd->bd_consultar("select * from v27t where (gru='$gru') and (fec='$fec') and (tip='0')","No");
										if($obj_bd->numregistros>=$_SESSION['max_act_cal']){
											$texto="Advertencia!!. \\n \\n Ya hay ".$_SESSION['max_act_cal']." actividades para el día ".$fec;
											print "<script>alert('".$texto."')</script>";
											$inc_cal="";
										}else{
											$obj_bd = new data ();
											$campos="ced_mae, cod_asi, gru, fec, des, tip, fec_cre, hor_cre, cod_are, agr_niv";
											$valores="'$ced_mae', '$cod_asi', '$gru', '$fec', '$act', '0', '$fec_cre', '$hor_cre', '$cod_are', '$agr_niv'";
											$obj_bd->bd_insertar('v27t',$campos,$valores,"No");
										}
									}
								}
								$campos="ced_mae, cod_asi, gru, per, fec, tem, act, orden, fec_cre, hor_cre, inc_cal, ada_cur, rec, enc_sab, cod_gru_foc";
								$valores="'$ced_mae', '$cod_asi', '$gru', '$per', '$fec', '$tem', '$act', '$j', '$fec_cre', '$hor_cre', '$inc_cal', '$ada_cur', '$rec', '$enc_sab', '$cod_gru_foc'";
								$obj_bd->bd_insertar('v02t',$campos,$valores,"No");

								$j+=1;
							}
						}
					}
					else
					{
						if($id!=0)
						{
							$condicion="(per='$per') and (gru='$gru') and (cod_asi='$cod_asi') and (fec='$fec')";
							$obj_bd->bd_eliminar_cond('v02t',$condicion,"No");

							$condicion="(gru='$gru') and (cod_asi='$cod_asi') and (fec='$fec')";
							$obj_bd->bd_eliminar_cond('v27t',$condicion,"No");				
						}
					}
					$i+=1;
				}

				$con2=$_POST['txtcon2'];

				$i=1;
				$j=1;
				while ($i<=$con2)
				{	
					$chkdes=$_POST['chk2'.$i];
					$id=$_POST['txtid2'.$i];
					$fec=$_POST['txtfec2'.$i];
					$ano=addslashes($_POST['txtano2'.$i]);
					
					if($ano!='')
					{
						if($id!=0)
						{
							$valores="fec='$fec', apo='$chkdes', ano='$ano'";
							$condicion="(id='$id')";
							$obj_bd->bd_modificar_cond('v03t',$valores,$condicion,"No");
						}
						else
						{
							$campos="ced_mae, cod_asi, gru, per, fec, apo, ano, orden, fec_cre, hor_cre, cod_gru_foc";
							$valores="'$ced_mae', '$cod_asi', '$gru', '$per', '$fec', '$chkdes', '$ano', '$j', '$fec_cre', '$hor_cre', '$cod_gru_foc'";
							$obj_bd->bd_insertar('v03t',$campos,$valores,"No");
							$j+=1;
						}
					}

					$i+=1;
				}
				$k++;
			}
		}
		$obj_bd->bd_desconectar();
		$obj_bd1->bd_desconectar();
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('coordinacion_grupos_focales_planeador');
		$cod_gru_foc_enc=$obj_fun->encrypt($cod_gru_foc);
		print "<script>window.location='page.php?p=$pag&c=$cod_gru_foc_enc'</script>";
	}

	function coordinacion_grupos_focales_planeador_notas()
    { 		  
		$obj_fun= new functions();
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];

		$per_act=$this->buscar_periodo();
		if($_REQUEST["cp"]){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$per=$var_cp[0];
			$cod_gru_foc=$var_cp[1];
		}else{
			$per=$_REQUEST['per'];
			$cod_gru_foc=$_REQUEST['g'];			
		}

		$cp=$per.";".$cod_gru_foc.";";
		
		$obj_fun= new functions();
		$cod_gru_focenc=$obj_fun->encrypt($cod_gru_foc);
		$pag=$obj_fun->encrypt('coordinacion_grupos_focales_planeador_notas_guardar');
		$pag2=$obj_fun->encrypt('coordinacion_grupos_focales_planeador');
		$pag3="pdf/inf_pla_not.php";

		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());

		$rea_cie="";
		$obj_bd = new data ();
		$obj_bd1 = new data ();
		$obj_bd2 = new data ();
		$obj_bd3 = new data ();

		$obj_bd->bd_consultar("Select * from m48t where (id='$cod_gru_foc')","no");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$des_gru = $r['des'];
		}
		
		$obj_bd1->bd_consultar("Select * from m49t where (cod_gru_foc='$cod_gru_foc')");
        if ($obj_bd1->numregistros > 0)
        {
            $r = $obj_bd1->bd_extraer();
            $asi = $r['cod_asi'];
            $gru = $r['gru'];

            $obj_bd1->bd_consultar("Select * from m03t where (gru='$gru')");
	        if ($obj_bd1->numregistros > 0)
	        {
	            $r_gru = $obj_bd1->bd_extraer();
	            $val_niv= $r_gru['niv'];
			}
        }

		$obj_bd3->bd_consultar("SELECT * FROM m08t WHERE (per='$per') and (gru='$gru')");
		if ($obj_bd3->numregistros > 0){
			$registro3 = $obj_bd3->bd_extraer();
			$rea_cie=$registro3['rea_cie_asi'];
		}else{
			$rea_cie="NO";
		}
		if($coo=="1"){
			$permiso='true';
		}else{
			if($rea_cie=="NO"){
				$permiso='true';
			}else{
				//revisar si el profe tiene permiso para editar nota
				$permiso='false';
				
				$obj_bd3->bd_consultar("SELECT * FROM m02t WHERE (ced_pro='$ced')");
				if ($obj_bd3->numregistros > 0){
					$registro3 = $obj_bd3->bd_extraer();
					$per_aut=$obj_fun->decrypt($registro3['per_aut']);
					$fec_mod_not=date('Y-m-d', strtotime($obj_fun->decrypt($registro3["fec_mod_not"])));
					$hor_mod_not=date('H:i', strtotime($obj_fun->decrypt($registro3["hor_mod_not"])));
					if($per_aut==$per){
						if($fec==$fec_mod_not){
							if($hor<=$hor_mod_not){
								$permiso='true';
							}
						}
					}
				}
			}
		}
		
		$mat_cod_ind="";
        $mat_ind_des="";
        if($_SESSION['pla_fec']=="1"){
        	$sql="SELECT tem, v38t.ind_des FROM (v02t INNER JOIN v38t ON v02t.tem=v38t.cod) WHERE (per='".$per."') and (v02t.cod_asi='$asi') and (gru='$gru') GROUP BY tem, v38t.ind_des ORDER BY orden";
        	$obj_bd1->bd_consultar("SELECT tem, v38t.ind_des FROM (v02t INNER JOIN v38t ON v02t.tem=v38t.cod) WHERE (per='".$per."') and (v02t.cod_asi='$asi') and (gru='$gru') GROUP BY tem, v38t.ind_des ORDER BY orden");
        }else{		
			$obj_bd1->bd_consultar("SELECT cod, ind_des FROM v38t WHERE (p".$per."='1') and (cod_asi='$asi') and (niv='$val_niv') ORDER BY cod");
		}
		if ($obj_bd1->numregistros > 0)
		{		
			$i=1;
			while ($i<$obj_bd1->numregistros)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$mat_cod_ind.=$registro1[0].";";		  
				$mat_ind_des.=htmlspecialchars($registro1[1], ENT_QUOTES).";";
				$i++;
			}
			$registro1 = $obj_bd1->bd_extraer();
			$mat_cod_ind.=$registro1[0];
			$mat_ind_des.=htmlspecialchars($registro1[1], ENT_QUOTES);			
		}else{
			$mat_cod_ind="";
			if($_SESSION['pla_fec']=="1"){
				$mat_ind_des="Aún no hay planeación por fecha ...";
			}else{
				$mat_ind_des="No hay Indicadores ...";
			}
		}

		$mat_pro_cod="";
		$mat_pro_des="";
		
		$obj_bd2->bd_consultar("Select cod, des from m06t order by des");
		$mat_pro_cod=";";
		$mat_pro_des=";";
		if ($obj_bd2->numregistros > 0)
		{		
			$i=1;
			while ($i<$obj_bd2->numregistros)
			{
				$registro2 = $obj_bd2->bd_extraer();		  
				$mat_pro_cod.=($registro2["cod"]).";";
				$mat_pro_des.=($registro2["des"]).";";
				$i++;
			}
			$registro2 = $obj_bd2->bd_extraer();
			$mat_pro_cod.=($registro2["cod"]);
			$mat_pro_des.=($registro2["des"]);			
		}else{
			$mat_pro_cod="";
			$mat_pro_des="No hay proyectos ...";
		}
			
		
		
		$texto="
		<div id='superior_lista'>
		<div id='superior_lista_boton1'></div>
			<div id='superior_lista_boton2'></div>
		";
		$texto.="
		</div>
		<div id='encabezado'><h2>Planeador de Notas $ano</h2></div>
		<form name='frmdig_pla' action='page.php?p=$pag&g=$cod_gru_foc&per=$per' method='post' enctype='multipart/form-data'>
			<input name='txtced' type='hidden' value='$ced'/>
			<input name='txtgru' type='hidden' value='$gru'/>
			<input name='txtper' type='hidden' value='$per'/>
			<input name='txtasi' type='hidden' value='$asi'/>
			<div id='formulario'>
				<ul>
					<li style='display: inline-block; width: 10%;'>
						<label for='txtper2' style='display: inline-block; width: 57%;'>Período</label>
						<input type='text' style='display: inline-block; width: 37%;' id='txtper2' value='$per' name='txtper2' required disabled='disabled'/>
					</li>			
					<li style='display: inline-block; width: 85%;'>
						<label for='txtdes' style='width: 15%; display:inline-block;'>Descripción:</label>
						<input type='text'  style='width: 40%; display:inline-block;' id='txtdes' name='txtdes' placeholder='Nombre del Grupo' title='Escriba el nombre del grupo focal' value='$des_gru' readonly/>
						<label for='txtniv' style='width: 15%; display:inline-block;text-align:center;'>Nivel:</label>
						<select id='txtniv' style='width: 20%; display:inline-block;' name='txtniv' disabled>";
						$obj_bd = new data();
						$obj_bd->bd_base_gen();
						$obj_bd->bd_consultar("Select * from m27t order by id");
						if ($obj_bd->numregistros > 0){
							$texto.="<option value='T'";if($r['niv']=="T"){$texto.=" selected";}$texto.=">Sin restricci&oacute;n</option>";
							$i=1;
							while ($i<=$obj_bd->numregistros){
								$registro = $obj_bd->bd_extraer();
								$niv=$registro["niv"];
								$des=$registro["des"];
								$val=$registro["val"];
								$nombre = $niv." ".$des;
							
							    $texto.="<option value='$val'";if($r['niv']==$val){$texto.=" selected";}$texto.=">$nombre</option>";
								
							    $i++;
							}
						}
	$texto.="			</select>
					</li>
				</ul>
			</div>
			<div id='detalle1' class='detalle'>
				<ul>
					<li style='width:5%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.5em;'><label><i class='fas fa-check'></i></label></li>";
			if($_SESSION['not_por']==""){
				$texto.="
					<li style='width:5%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>%</label></li>";
			}
			$texto.="<li style='width:40%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Descripción</label></li>
					<li style='width:45%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Interfases</label></li>
				</ul>";
			$tot_por=0;
			$i=1;
			$sql = "Select * from v05t where (per='$per') and (cod_asi='$asi') and (gru='$gru') and cod_est='' order by id";
			//$texto.="<ul><li>".$sql."</li></ul>";
			$obj_bd2->bd_consultar($sql, "no");
			if ($obj_bd2->numregistros > 0)
			{
				while ($i<=$obj_bd2->numregistros)
				{	
					$registro2 = $obj_bd2->bd_extraer();
					$id=$registro2['id'];
					$por=$registro2['por'];
					$tot_por+=$por;
					$des=stripslashes($registro2['des']);
					$ind_des=($registro2['ind_des']);
					$cod_pro=stripslashes($registro2['cod_pro']);
					$ced_mae=$registro2['ced_mae'];
					$fec_act=$registro2['fec_act'];
					$id_not_rel=$registro2['id_not_rel'];
					
					$tie_not=0;
					$obj_bd1->bd_consultar("SELECT id_not FROM v10t_".$per." WHERE (id_not='$id') LIMIT 1");
					if ($obj_bd1->numregistros > 0)
					{
						$tie_not=1;
					}

					$texto.="
					<ul style='border:0.1em solid #0CC;'>
						<li style='width:5%;'>";
						if($tie_not=="1"){
							$texto.="<i class='fas fa-check'></i><input type='hidden' name='chk".$i."' id='chk".$i."' value='1'>";
						}else{
							if($coo=="1"){	
								$texto.="<input type='checkbox' name='chk".$i."' id='chk".$i."' value='1' title='Al desactivar esta casilla no se incluirá la nota' checked><label for='chk".$i."' id='lblchk".$i."' title='Al desactivar esta casilla no se incluirá la nota'><span></span></label>";
							}else{
								if(($ced==$ced_mae)&&($permiso=='true')){
									$texto.="<input type='checkbox' name='chk".$i."' id='chk".$i."' value='1' title='Al desactivar esta casilla no se incluirá la nota' checked><label for='chk".$i."' id='lblchk".$i."' title='Al desactivar esta casilla no se incluirá la nota'><span></span></label>";
								}else{
									$texto.="<i class='fas fa-check'></i><input type='hidden' name='chk".$i."' id='chk".$i."' value='1'>";
								}
							}
						}
				$texto.="<input type='hidden' name='txtid".$i."' id='txtid".$i."' value='".$id."' title='".$id."'></li>";
				if($_SESSION['not_por']==""){
					$texto.="
						<li style='width:5%;'><input type='number' step='any' name='txtpor".$i."' min='0' max='100' id='txtpor".$i."' value='".$por."' title = 'Porcentaje' style='width:100%' onKeyDown='return solo_numeros(event)' onChange='sumarPorcentajes(this.id)' required";
						if($coo!="1"){
							if($permiso=='false'){
								$texto.=" readonly";
							}else{
								if($ced!=$ced_mae){
									$texto.=" readonly";
								}else{
									if($fec_act!="0000-00-00"){
										$texto.=" ";
									}
								}
							}
						}
						$texto.="></li>";
				}
				$texto.="
						<li style='width:40%;'><textarea cols='50' id='txtdes".$i."' name='txtdes".$i."' placeholder='Descripción' title='Descripción' style='width:100%' required";if($ced!=$ced_mae){if($coo!="1"){$texto.=" readonly";}}$texto.=">$des</textarea></li>
						<li style='width:45%;'>";
						if($_SESSION['pla_fec']=="1"){
				        	$obj_bd1->bd_consultar("SELECT tem, v38t.ind_des FROM (v02t INNER JOIN v38t ON v02t.tem=v38t.cod) WHERE (per='".$per."') and (v02t.cod_asi='$asi') and (gru='$gru') GROUP BY tem, v38t.ind_des ORDER BY orden");
				        }else{		
							$obj_bd1->bd_consultar("SELECT cod, ind_des FROM v38t WHERE (p".$per."='1') and (cod_asi='$asi') and (niv='$val_niv') ORDER BY cod");
						}
						if ($obj_bd1->numregistros > 0)
						{
							$texto.="
							<select id='cboind".$i."' name='cboind".$i."' title='Indicador de Desempeño' style='width:100%' required";if($ced!=$ced_mae){if($coo!="1"){$texto.=" readonly";}}$texto.=">
								<option value='' selected></option>";
							$j=1;
							while ($j<=$obj_bd1->numregistros)
							{	
								$registro2 = $obj_bd1->bd_extraer();
								$cod_ind=$registro2[0];
								$ind_des2=$registro2[1];
								$texto.="<option value='".($cod_ind)."' title='".($ind_des2)."' ";if($cod_ind==$ind_des){$texto.="selected";}$texto.=">$ind_des2</option>";
								$j++;
							}							
						}else{
							$texto.="<select id='cboind".$i."' name='cboind".$i."' title='Indicador de Desempeño' style='width:100%' readonly>
										<option value=''>No hay Indicadores...</option>";
						}
				$texto.="   </select>";							
						$obj_bd1->bd_consultar("Select cod, des from m06t order by des");
						if ($obj_bd1->numregistros > 0)
						{
							$texto.="
							<select id='cbopro".$i."' name='cbopro".$i."' title='Proyecto Transversal' style='width:100%' ";if($ced!=$ced_mae){if($coo!="1"){$texto.=" readonly";}}$texto.=">
								<option value='' selected></option>";
							$j=1;
							while ($j<=$obj_bd1->numregistros)
							{	
								$registro2 = $obj_bd1->bd_extraer();
								$cod=$registro2['cod'];
								$des_pro=$registro2['des'];	
								$texto.="<option value='$cod' title='$des_pro' ";if($cod==$cod_pro){$texto.="selected";}$texto.=">$des_pro</option>";
								$j++;
							}							
						}else{
							$texto.="<select id='cbopro".$i."' name='cbopro".$i."' title='Proyecto Transversal' style='width:100%' readonly>
										<option value=''>No hay Proyectos...</option>";
						}
				$texto.="   </select>";
				$texto.="</li>
					</ul>";
					
					$i+=1;
				}
			}
			$i=$i-1;
			$texto.="
				<input type='hidden' name='txtcon' id='txtcon' value='".$i."'/><input type='hidden' name='max' id='max' value='100'/>
				</div>";
			if($_SESSION['not_por']==""){
				$texto.="
				<div id='detalle2' class='detalle'>
					<ul style='border:0.1em solid #0CC;'>
						<li style='width:5%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.5em;'><label>Total</label></li>
						<li style='width:5%;'><input type='number' step='any' name='txttot_por' id='txttot_por' value='".$tot_por."' title = 'Total Planeado' style='width:100%' readonly></li>
						<li style='width:85%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.5em;'><label> </label></li>
					</ul>
				</div>";
			}
			$texto.="
				<div id='encabezado'><h2></h2></div>
				<div id='formulario' style='text-align:left;'>	
					<ul>
						<li>";			
		$bot_gua=false;
		if($permiso=='true'){
			$bot_gua=true;
			$texto.="
				<button type='button' class='bot_for' name = 'agregar' onclick='nota_crear(&quot;$mat_cod_ind&quot;,&quot;$mat_ind_des&quot;,&quot;$mat_pro_cod&quot;,&quot;$mat_pro_des&quot;,&quot;".$_SESSION['not_por']."&quot;)'><i class='fa fa-plus fa-fw'></i> Nota</button>
				<button type='submit' class='bot_for' name = 'submit'><i class='fas fa-save'></i> Guardar</button>";
		}
		$men_reg="¿Salir sin guardar cambios?";
		$texto.="	<button type='button' class='bot_for' id='cancelar' onclick='abrir_enlace(&quot;$pag2&quot;,&quot;$men_reg&quot;,this.id,&quot;$cod_gru_focenc&quot;)'><i class='fas fa-sign-out-alt'></i> Regresar</button>
					</li>
				</ul>
			</div>
		</form>";
		
		return $texto;
	}

	function coordinacion_grupos_focales_planeador_notas_guardar()
	{
		@session_start();
		$obj_fun= new functions();
		
		$ced_mae=$_SESSION['ced_pro'];
		$per_act=$this->buscar_periodo();
		$per=$_REQUEST['per'];
		$cod_gru_foc=$_REQUEST['g'];
		
		date_default_timezone_set("America/Bogota");
		$hor_cre=date('H:i', time());
		$fec_cre=date('Y-m-d', time());
		
		$con=$_POST['txtcon'];

		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd2 = new data();
		$obj_bd3 = new data();

		$i=1;
		$j=1;
		$calcular_definitiva=false;
		while ($i<=$con)
		{	
			$chkdes=$_POST['chk'.$i];
			$id=$_POST['txtid'.$i];
			$por=$_POST['txtpor'.$i];
			$des=addslashes($_POST['txtdes'.$i]);
			$ind_des=($_POST['cboind'.$i]);
			$mat_ind_des=explode("_",$ind_des);
			$cod_pro=addslashes($_POST['cbopro'.$i]);
			$id_not_rel="0";

			$obj_bd->bd_consultar("Select * from v38t where (cod='$ind_des')");
	        if ($obj_bd->numregistros > 0)
	        {
	            $r_gru = $obj_bd->bd_extraer();
	            $des_ind= $r_gru['ind_des'];
			}
					
			$obj_bd1->bd_consultar("Select * from m49t where (cod_gru_foc='$cod_gru_foc') order by gru","No");
	        if ($obj_bd1->numregistros > 0)
	        {
		        $k=0;
		        while ($k<$obj_bd1->numregistros){
		            $r = $obj_bd1->bd_extraer();
		            $cod_asi = $r['cod_asi'];
		            $gru = $r['gru'];

		            $obj_bd->bd_consultar("Select * from m03t where (gru='$gru')");
			        if ($obj_bd->numregistros > 0)
			        {
			            $r_gru = $obj_bd->bd_extraer();
			            $val_niv= $r_gru['niv'];
					}

					$obj_bd->bd_consultar("Select * from v38t where (ind_des='$des_ind') and (niv='$val_niv') and (cod_asi='$cod_asi')");
			        if ($obj_bd->numregistros > 0)
			        {
			            $r_gru = $obj_bd->bd_extraer();
			            $ind_des= $r_gru['cod'];
					}
		            	            
					if($chkdes=='1'){
						if($des!=''){
							if($id!=0){
								$obj_bd->bd_consultar("SELECT * from v05t WHERE (gru='$gru') and (id='$id')","no");
								if($obj_bd->numregistros>0){
									$registro = $obj_bd->bd_extraer();
									$por_ant = $registro['por'];
									$ind_des_ant = $registro['ind_des'];
									$des_ant = $registro['des'];
									$cod_pro_ant = $registro['cod_pro'];

									if(($por!=$por_ant)||($ind_des!=$ind_des_ant)||($des!=$des_ant)||($cod_pro!=$cod_pro_ant)){
										$valores="por='$por', des='$des', ind_des='$ind_des', cod_pro='$cod_pro', cod_gru_foc='$cod_gru_foc'";
										$condicion="(id='$id') and (gru='$gru')";
										$obj_bd->bd_modificar_cond('v05t',$valores,$condicion,"No");

										$calcular_definitiva = true;
									}
								}else{
									$obj_bd->bd_consultar("SELECT * from v05t WHERE (gru='$gru') and (id_not_rel='$id')","no");
									if($obj_bd->numregistros>0){
										$registro = $obj_bd->bd_extraer();
										$por_ant = $registro['por'];
										$ind_des_ant = $registro['ind_des'];
										$des_ant = $registro['des'];
										$cod_pro_ant = $registro['cod_pro'];

										if(($por!=$por_ant)||($ind_des!=$ind_des_ant)||($des!=$des_ant)||($cod_pro!=$cod_pro_ant)){
											$valores="por='$por', des='$des', ind_des='$ind_des', cod_pro='$cod_pro', cod_gru_foc='$cod_gru_foc'";
											$condicion="(id_not_rel='$id') and (gru='$gru')";
											$obj_bd->bd_modificar_cond('v05t',$valores,$condicion,"No");

											$calcular_definitiva = true;
										}

									}
								}
							}else{
								$campos="ced_mae, cod_asi, gru, per, por, des, ind_des, cod_pro, fec_cre, hor_cre, cod_gru_foc, id_not_rel";
								$valores="'$ced_mae', '$cod_asi', '$gru', '$per', '$por', '$des', '$ind_des', '$cod_pro', '$fec_cre', '$hor_cre', '$cod_gru_foc', '$id_not_rel'";
								$obj_bd->bd_insertar('v05t',$campos,$valores,"No");

								if($id_not_rel=="0"){
									$obj_bd->bd_consultar("Select * from v05t where ced_mae='$ced_mae' order by id DESC LIMIT 1");
									if ($obj_bd1->numregistros > 0)
	        						{
	        							$registro = $obj_bd->bd_extraer();
	        							$id_not_rel = $registro['id'];
	        						}
								}

								if($_SESSION['not_por']!=""){
									$calcular_definitiva = true;
								}

								$j+=1;
							}
						}
					}
					else
					{
						if($id!=0)
						{
							$obj_bd->bd_consultar("SELECT * from v10t_".$per." WHERE (id_not='{$id}')","No");
							if($obj_bd->numregistros>0){
								$texto="ATENCIÓN!!. \\n \\n No se puede eliminar la nota N°".$i." debido a que posee valoraciones.";
								print "<script>alert('".$texto."')</script>";
							}else{
								$condicion="(id='$id')";
								$obj_bd->bd_eliminar_cond('v05t',$condicion,"No");

								$condicion="(id_not_rel='$id')";
								$obj_bd->bd_eliminar_cond('v05t',$condicion,"No");
							}
						}
					}
					
					$k++;
				}

				$i++;
			}
		}
		$obj_bd3->bd_consultar("SELECT gru, cod_asi FROM m49t WHERE cod_gru_foc='$cod_gru_foc' order by gru","No");
        if ($obj_bd3->numregistros > 0)
        {
	        $h=0;
			while ($h<$obj_bd3->numregistros){
	            $r = $obj_bd3->bd_extraer();
	            $cod_asi = $r['cod_asi'];
	            $gru = $r['gru'];

	            if($calcular_definitiva==true){
	            	if(($per==$per_act)||($per==5)){
						$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est, m03t.niv, per_pro_ant FROM (m10t INNER JOIN m03t ON m10t.gru=m03t.gru) where (m10t.gru='$gru') and (mat='1') and (can='') order by ape_est, nom_est","no");
					}else{
						
						$consulta="Select cod_est from v10t_".$per." where (gru='$gru')  group by cod_est";
						
						$obj_bd->bd_consultar($consulta,"no");
						if ($obj_bd->numregistros > 0)
						{
							$i=1;
							while ($i<=$obj_bd->numregistros){
								$registro = $obj_bd->bd_extraer();
								$cod_est=($registro['cod_est']);
								$obj_bd1->bd_consultar("Select cod_est, ape_est, nom_est, m03t.niv, per_pro_ant FROM (m10t INNER JOIN m03t ON m10t.gru=m03t.gru) where cod_est='$cod_est' LIMIT 1","no");
								if ($obj_bd1->numregistros > 0)
								{
									$registro1 = $obj_bd1->bd_extraer();
									$listado[]=$registro1;
								}	
								$i++;
							}
							/*SE DEBE BUSCAR SI HAY NOTAS EN v30t para agregar la nota de los estudiantes faltantes*/
							$consulta="Select cod_est from v30t_".$per." where (gru='$gru') and (val_not!='') group by cod_est";
							$obj_bd->bd_consultar($consulta,"no");
							if ($obj_bd->numregistros > 0)
							{
								$i=1;
								while ($i<=$obj_bd->numregistros){
									$registro = $obj_bd->bd_extraer();
									$cod_est=($registro['cod_est']);

									$encontrado=0;
									$fil=0;
									while(($encontrado==0)&&($fil<count($listado))){
										if($listado[$fil][0]==$cod_est){
											$encontrado=1;
										}
										$fil++;
									}
									if($encontrado==0){
										$obj_bd1->bd_consultar("Select cod_est, ape_est, nom_est, m03t.niv, per_pro_ant FROM (m10t INNER JOIN m03t ON m10t.gru=m03t.gru) where cod_est='$cod_est' LIMIT 1","no");
										if ($obj_bd1->numregistros > 0)
										{
											$registro1 = $obj_bd1->bd_extraer();
											$listado[]=$registro1;
										}	
									}
									$i++;
								}
							}

							$obj_bd->numregistros=count($listado);
							if(count($listado)>0)
				            {
				               	foreach ($listado as $key => $fila) 
				               	{
				                  $vector1[$key]  = $obj_fun->quitar_tildes($fila[1]); // columna de primera ordenacion
				                  $vector2[$key]  = $obj_fun->quitar_tildes($fila[2]); // columna de segunda ordenación
				               	}
			                  	array_multisort($vector1, SORT_ASC,$vector2, SORT_ASC, $listado);
				            }
						}
					}
					if ($obj_bd->numregistros>0)
					{
						$i=0;
						while ($i<$obj_bd->numregistros)
						{
							if(($per==$per_act)||($per==5)){
								$registro=$obj_bd->bd_extraer();
							}else{
								$registro=$listado[$i];
							}
							$cod_est=$registro[0];
							$ape_est=($registro[1]);	
							$nom_est=($registro[2]);
							$per_pro_ant=$registro[4];
							$per_ini = $per_pro_ant + 1;

							$niv=$registro[3];
							if($niv<0){
								$niv=abs($niv);
								$niv="_".$niv;
							}	
								
							$sp=0;
							$n_a=0;
							$can_asi_des_baj=0;
							$cal_req=0;

							$tpor=0;
							$obj_bd1->bd_consultar("SELECT cod_est, val_not, por_acu FROM (v30t_".$per.") WHERE (cod_asi='{$cod_asi}') and (cod_est='$cod_est')","false");
							if ($obj_bd1->numregistros > 0){
								$registro2=$obj_bd1->bd_extraer();
								$p=($registro2["val_not"]);
								$por=$registro2["por_acu"];
								$tpor+=$por;
								
								$sp+=$p;
								$n_a++;
							}else{
								$sql="SELECT v05t.ced_mae, cod_est, id_not, val_not, v05t.por FROM (v10t_".$per." INNER JOIN v05t ON v10t_".$per.".id_not=v05t.id) WHERE (v10t_".$per.".cod_asi='{$cod_asi}') and (v10t_".$per.".cod_est='$cod_est')";
								$obj_bd1->bd_consultar("SELECT v05t.ced_mae, cod_est, id_not, val_not, v05t.por FROM (v10t_".$per." INNER JOIN v05t ON v10t_".$per.".id_not=v05t.id) WHERE (v10t_".$per.".cod_asi='{$cod_asi}') and (v10t_".$per.".cod_est='$cod_est')","false");
								if ($obj_bd1->numregistros > 0){
									$s=0;
									$j=1;
									while ($j<=$obj_bd1->numregistros)
									{
										$registro2=$obj_bd1->bd_extraer();
										$ced_mae=$registro2["ced_mae"];
										$val_not=($registro2["val_not"]);
										if($_SESSION['not_por']==""){
											$por=$registro2["por"];
											$tpor+=$por;
											if($por!=0){
												$nota=$val_not*$por/100;
												$s+=$nota;
											}
											
										}else{
											$s+=$val_not;
											$tpor++;
										}
										$j++;
									}
									if($_SESSION['not_por']==""){
										$p=$obj_fun->redondear($s,1);
										$sp+=$p;
									}else{
										$p=$obj_fun->redondear($s/$tpor,1);
										$sp+=$p;
									}
									$n_a++;
								}else{
									$p=0;
								}
							}
							if($p>0){
								$obj_bd1->bd_consultar("SELECT * FROM v16t_".$per." WHERE (cod_asi='{$cod_asi}') and (cod_est='$cod_est')","false");
								if ($obj_bd1->numregistros == 0){
									$campos = "ced_mae, cod_asi, gru, cod_est, val_not, por_acu, fec_cre, hor_cre";
									$valores = "'$ced_mae','{$cod_asi}','$gru','$cod_est','$p','$tpor','$fec','$hor'";
									$obj_bd1->bd_insertar('v16t_'.$per,$campos,$valores,"false");
								}else{
									
									$condicion = "(cod_asi='{$cod_asi}') and (cod_est='$cod_est')";
									$valores = "val_not='$p', por_acu='$tpor'";
									$obj_bd1->bd_modificar_cond('v16t_'.$per,$valores,$condicion,"false");
								}

								//Buscamos el area al que pertenece la asignatura
								$obj_bd1->bd_consultar("SELECT cod_are FROM m05t WHERE cod='$cod_asi' LIMIT 1","false");
								if ($obj_bd1->numregistros > 0){
									$registro1=$obj_bd1->bd_extraer();
									$cod_are=$registro1[0];
									//Buscamos las definitivas de cada una de las asignaturas con su respectiva intensidad horaria y calculamos la definitiva del área
									$obj_bd1->bd_consultar("SELECT cod, n".$niv." FROM m05t WHERE (cod_are='{$cod_are}') and (n".$niv."!='0')","false");
									if ($obj_bd1->numregistros > 0){
										$k=0;
										$sum_not=0;
										$sum_not_pue=0;
										$tot_hor=0;
										$por_are=100;
										while($k<$obj_bd1->numregistros){
											$registro1=$obj_bd1->bd_extraer();
											$cod_asi2=$registro1[0];
											$ih=$registro1[1];

											$obj_bd2->bd_consultar("SELECT val_not, por_acu FROM v16t_".$per." WHERE (cod_est='{$cod_est}') and (cod_asi='{$cod_asi2}') and (val_not!='')","false");
											if ($obj_bd2->numregistros > 0){
												$registro2=$obj_bd2->bd_extraer();
												$val_not=($registro2['val_not']);
												$por_acu=($registro2['por_acu']);

												if($por_acu<$por_are){
													$por_are=$por_acu;
												}
												$sum_not+=($val_not * $ih);
												$sum_not_pue+=($val_not * $ih);
												$tot_hor+=$ih;
											}
											$k++;
										}
										if($sum_not!=0){
											$def=$obj_fun->redondear(($sum_not/$tot_hor),1);
											$def_pue=$obj_fun->redondear(($sum_not_pue/$tot_hor),5);

											$obj_bd1->bd_consultar("SELECT id, val_not FROM v17t_".$per." WHERE (cod_est='{$cod_est}') and (cod_are='{$cod_are}')","false");
											if ($obj_bd1->numregistros > 0){
												$registro1=$obj_bd1->bd_extraer();
												$val_are=($registro1['val_not']);

												if($val_are!=$def){
													$condicion="(cod_est='{$cod_est}') and (cod_are='{$cod_are}')";			
													$valores="val_not = '".$def."', por_acu='{$por_are}', pro_pue='$def_pue'";
													$obj_bd2->bd_modificar_cond('v17t_'.$per,$valores,$condicion,"false");
												}
											}else{
												$campos="ced_mae, cod_are, gru, cod_est, val_not, por_acu, fec_cre, hor_cre, pro_pue";
												$valores="'$ced_mae', '$cod_are', '{$gru}', '{$cod_est}', '{$def}', '{$por_are}', '$fec_cre', '$hor_cre', '$def_pue'";
												$obj_bd2->bd_insertar('v17t_'.$per,$campos,$valores,"false");
											}

											$pro_are=0;
											$pro_are_pue=0;
											//se debe tomar las definitivas del estudiante para calcular el nuevo promedio y los puestos
											$obj_bd1->bd_consultar("SELECT val_not, cal_pro, pro_pue FROM (v17t_".$per." INNER JOIN m04t ON v17t_".$per.".cod_are=m04t.cod) WHERE (cod_est='{$cod_est}') and (val_not!='0')","false");
											if ($obj_bd1->numregistros > 0){
												$k=0;
												$sum_are=0;
												$sum_are_pue=0;
												$tot_are=0;
												while($k<$obj_bd1->numregistros){
													$registro1=$obj_bd1->bd_extraer();
													$cal_pro=$registro1['cal_pro'];
													if($cal_pro=='1'){
														$sum_are+=($registro1['val_not']);
														$sum_are_pue+=$registro1['pro_pue'];
														$tot_are++;
													}
													$k++;
												}
												
												if($tot_are!=0){
													$pro_are=$obj_fun->redondear($sum_are/$tot_are,1);
													$pro_are_pue=$obj_fun->redondear($sum_are_pue/$tot_are,5);
												}
											}
											$obj_bd1->bd_consultar("SELECT * FROM v29t_".$per." WHERE (cod_est='{$cod_est}')","false");
											if ($obj_bd1->numregistros > 0){
												$condicion="(cod_est='{$cod_est}')";			
												$valores="pro = '".$pro_are."', pro_pue='".$pro_are_pue."'";
												$obj_bd2->bd_modificar_cond('v29t_'.$per,$valores,$condicion,"false");
											}else{
												$nombre = $ape_est.' '.$nom_est;
												$campos="gru, cod_est, nom_est, pro, num, pro_pue";
												$valores="'{$gru}', '{$cod_est}', '$nombre', '{$pro_are}', '0', '{$pro_are_pue}'";
												$obj_bd2->bd_insertar('v29t_'.$per,$campos,$valores,"false");
											}
										}
									}
								}
								
								$obj_bd1->bd_consultar("SELECT cod_are FROM m05t WHERE cod='$cod_asi' LIMIT 1", "No");
								if ($obj_bd1->numregistros > 0){
									$registro1=$obj_bd1->bd_extraer();
									$cod_are=$registro1[0];

									$sum_not=0;
									$tot_not=0;
									for($j=$per_ini;$j<=4;$j++){
										$obj_bd2->bd_consultar("SELECT val_not, por_acu FROM v16t_".$j." WHERE (cod_est='$cod_est') and (cod_asi='$cod_asi') and (val_not!='')", "No");
										if ($obj_bd2->numregistros > 0){
											$registro2=$obj_bd2->bd_extraer();
											$val_not=($registro2['val_not']);

											$sum_not+=$val_not;
											$tot_not++;
										}
									}
									if($sum_not!=0){
										$def=$obj_fun->redondear(($sum_not/$tot_not),1);
										
										$sql="SELECT val_not, por_acu FROM v16t_5 WHERE (cod_est='$cod_est') and (cod_asi='$cod_asi')";
										$obj_bd2->bd_consultar($sql, "No");
										if ($obj_bd2->numregistros > 0){
											$condicion="(cod_est='$cod_est') and (cod_asi='$cod_asi')";			
											$valores="val_not = '".$def."'";
											$obj_bd2->bd_modificar_cond('v16t_5',$valores,$condicion, "No");
										}else{
											$campos="ced_mae, cod_asi, gru, cod_est, val_not, por_acu, fec_cre, hor_cre";
											$valores="'$ced_mae', '$cod_asi', '{$gru}', '$cod_est', '{$def}', '0', '$fec_cre', '$hor_cre'";
											$obj_bd2->bd_insertar('v16t_5',$campos,$valores, "No");
										}
									}
									
									$sum_not=0;
									$sum_not_pue=0;
									$tot_not=0;
									for($j=$per_ini;$j<=4;$j++){
										$obj_bd2->bd_consultar("SELECT val_not, por_acu, pro_pue FROM v17t_".$j." WHERE (cod_est='$cod_est') and (cod_are='{$cod_are}') and (val_not!='')", "No");
										if ($obj_bd2->numregistros > 0){
											$registro2=$obj_bd2->bd_extraer();
											$val_not=($registro2['val_not']);
											$sum_not_pue+=($registro2['pro_pue']);

											$sum_not+=$val_not;
											$tot_not++;
										}
									}
									if($sum_not!=0){
										$def=$obj_fun->redondear(($sum_not/$tot_not),1);
										$def_pue=$obj_fun->redondear(($sum_not_pue/$tot_not),5);

										$obj_bd2->bd_consultar("SELECT val_not, por_acu FROM v17t_5 WHERE (cod_est='$cod_est') and (cod_are='{$cod_are}')", "No");
										if ($obj_bd2->numregistros > 0){
											$condicion="(cod_est='$cod_est') and (cod_are='{$cod_are}')";			
											$valores="val_not = '".$def."', pro_pue='".$def_pue."'";
											$obj_bd2->bd_modificar_cond('v17t_5',$valores,$condicion, "No");
										}else{
											$campos="ced_mae, cod_are, gru, cod_est, val_not, por_acu, fec_cre, hor_cre, pro_pue";
											$valores="'$ced_mae', '$cod_are', '{$gru}', '$cod_est', '{$def}', '0', '$fec_cre', '$hor_cre', '$def_pue'";
											$obj_bd2->bd_insertar('v17t_5',$campos,$valores, "No");
										}
									}

								}

								$pro_are=0;
								$pro_are_pue=0;
								//se debe tomar las definitivas del estudiante para calcular el nuevo promedio y los puestos
								$obj_bd1->bd_consultar("SELECT val_not, cal_pro, pro_pue FROM (v17t_5 INNER JOIN m04t ON v17t_5.cod_are=m04t.cod) WHERE (cod_est='$cod_est') and (val_not!='0')", "No");
								if ($obj_bd1->numregistros > 0){
									$j=0;
									$sum_are=0;
									$sum_are_pue=0;
									$tot_are=0;
									while($j<$obj_bd1->numregistros){
										$registro1=$obj_bd1->bd_extraer();
										$cal_pro=$registro1['cal_pro'];
										if($cal_pro=='1'){
											$sum_are+=($registro1['val_not']);
											$sum_are_pue+=$registro1['pro_pue'];
											$tot_are++;
										}
										$j++;
									}
									
									if($tot_are!=0){
										$pro_are=$obj_fun->redondear($sum_are/$tot_are,1);
										$pro_are_pue=$obj_fun->redondear($sum_are_pue/$tot_are,5);
									}
								}
								$obj_bd1->bd_consultar("SELECT * FROM v29t_5 WHERE (cod_est='$cod_est')", "No");
								if ($obj_bd1->numregistros > 0){
									$condicion="(cod_est='$cod_est')";			
									$valores="pro = '".$pro_are."', pro_pue='".$pro_are_pue."'";
									$obj_bd1->bd_modificar_cond('v29t_5',$valores,$condicion, "No");
								}else{
									$nombre = $ape_est.' '.$nom_est;
									$campos="gru, cod_est, nom_est, pro, num, pro_pue";
									$valores="'{$gru}', '$cod_est', '$nombre', '{$pro_are}', '0', '{$pro_are_pue}'";
									$obj_bd1->bd_insertar('v29t_5',$campos,$valores, "No");
								}
								
							}
							$i++;
						}
						$obj_bd1->bd_consultar("SELECT * FROM v29t_".$per." WHERE (gru='{$gru}') ORDER BY pro_pue DESC","false");
						if ($obj_bd1->numregistros > 0){
							$k=1;
							$ult_pro=0;
							$num=0;
							while($k<=$obj_bd1->numregistros){
								$registro3=$obj_bd1->bd_extraer();
								$pro=$registro3['pro_pue'];
								$cod_est=$registro3['cod_est'];

								if($pro!=$ult_pro){
									$ult_pro=$pro;
									$num++;
								}

								$condicion="(cod_est='$cod_est')";
								$valores="num='$num'";
								$obj_bd2->bd_modificar_cond("v29t_".$per,$valores,$condicion,"false");

								$k++;
							}
						}
						$obj_bd1->bd_consultar("SELECT * FROM v29t_5 WHERE (gru='{$gru}') ORDER BY pro_pue DESC", "No");
						if ($obj_bd1->numregistros > 0){
							$j=1;
							$ult_pro=0;
							$num=0;
							while($j<=$obj_bd1->numregistros){
								$registro3=$obj_bd1->bd_extraer();
								$pro=$registro3['pro_pue'];
								$cod_est2=$registro3['cod_est'];

								if($pro!=$ult_pro){
									$ult_pro=$pro;
									$num++;
								}

								$condicion="(cod_est='$cod_est2')";
								$valores="num='$num'";
								$obj_bd2->bd_modificar_cond("v29t_5",$valores,$condicion, "No");

								$j++;
							}
						}	
					}
				}

	            $h++;
			}
		}

		$obj_bd->bd_desconectar();
		$obj_bd1->bd_desconectar();
		$obj_bd3->bd_desconectar();
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('coordinacion_grupos_focales_planeador');
		$cod_gru_foc_enc=$obj_fun->encrypt($cod_gru_foc);
		print "<script>window.location='page.php?p=$pag&c=$cod_gru_foc_enc'</script>";
	}

	function coordinacion_grupos_focales_valoraciones(){
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		$per_act=$this->buscar_periodo();

		if(isset($_REQUEST['per'])){
			$per=$_REQUEST['per'];
		}else{
			$per=$per_act;
		}
		if(isset($_REQUEST['c'])){
			$idenc=$_REQUEST['c'];
		}else{
			if(isset($_REQUEST['cp'])){
				$idenc=$_REQUEST['cp'];
			}
		}
		$obj_fun= new functions();
		$id=$obj_fun->decrypt($idenc);

		$obj_bd = new data();
		$obj_bd1 = new data ();
		$obj_bd2 = new data ();
				
		$obj_bd->bd_consultar("Select * from m48t where (id='$id')","no");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
		}
		$obj_bd->bd_consultar("Select * from m49t where (cod_gru_foc='$id') order by gru","no");
		if ($obj_bd->numregistros > 0)
		{
			$r_49t = $obj_bd->bd_extraer();
			$gru = $r_49t['gru'];
			$asi = $r_49t['cod_asi'];
		}

		$cp=$gru.";".$per.";".$asi.";".$id.";";
		
		$obj_fun= new functions();
		$pag_act=$obj_fun->encrypt("coordinacion_grupos_focales_valoraciones");
		$pag=$obj_fun->encrypt('coordinacion_grupos_focales_valoraciones_guardar');
		$pag2=$obj_fun->encrypt('coordinacion_grupos_focales_valoraciones');
		$pag3="pdf/inf_val_gru_foc.php";
		$pag4=$obj_fun->encrypt('coordinacion_grupos_focales_valoraciones_borrar');
		$pag5=$obj_fun->encrypt('coordinacion_grupos_focales_valoraciones_guardar_cambio_nota');
		$pag6="exportar_valoracion_grupo_focal.php";$pag6_fol="xls/academico/";$pag6_var="txtgru;cboperiodo;txtasi;txtid";$pag6_nom="Periodos;Grupos";
		$pag7=$obj_fun->encrypt('coordinacion_grupos_focales_valoraciones_trasladar');

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		
		$rea_cie="";
		
		$obj_bd->bd_consultar("SELECT * FROM m08t WHERE (per='$per') and (gru='$gru')","no");
		if ($obj_bd->numregistros > 0){
			$registro3 = $obj_bd->bd_extraer();
			$rea_cie=$registro3['rea_cie_asi'];
		}else{
			$rea_cie="NO";
		}
		if($coo=="1"){
			$editar='true';
		}else{
			if($rea_cie=="NO"){
				$editar='true';
			}else{
				//revisar si el profe tiene permiso para editar nota
				$permiso='false';
				
				$obj_bd->bd_consultar("SELECT * FROM m02t WHERE (ced_pro='$ced')","no");
				if ($obj_bd->numregistros > 0){
					$registro3 = $obj_bd->bd_extraer();
					$per_aut=$obj_fun->decrypt($registro3['per_aut']);
					$fec_mod_not=$obj_fun->decrypt($registro3["fec_mod_not"]);
					$hor_mod_not=$obj_fun->decrypt($registro3["hor_mod_not"]);
					if($per_aut==$per){
						if($fec==$fec_mod_not){
							date_default_timezone_set("America/Bogota");
							$hor1=date('H:i', time());
							if($hor1<=$hor_mod_not){
								$permiso='true';
							}
						}
					}
				}
			}
		}
		
		$texto = "
		<input type='hidden' id='txtgru' name='txtgru' value='$gru'>
		<input type='hidden' id='txtasi' name='txtasi' value='$asi'>
		<input type='hidden' id='txtid' name='txtid' value='$id'>
		<div id='encabezado'><h2>Digitación de Valoraciones x Grupo Focal $ano</h2></div>
		<div id='formulario'>
			<ul>
				<li style='display: inline-block; width: 15%;'>
				  <label for='cboperiodo'>Período:</label>
				  <select name='cboperiodo' id='cboperiodo' onChange='cambiar_periodo_gru_foc(this.id,&quot;$idenc&quot;,&quot;$pag_act&quot;)'>";
					for($i=1;$i<=4;$i++){
						$texto.="<option value='".$i."'";if($i==$per){$texto.=" selected";}$texto.=">".$i."°</option>";	
					}
					$texto.="
					</select>						
				</li>			
				<li style='display: inline-block; width: 65%;'>
					<label for='txtdes' style='width: 15%; display:inline-block;'>Descripción:</label>
					<input type='text'  style='width: 40%; display:inline-block;' id='txtdes' name='txtdes' placeholder='Nombre del Grupo' value='".$r['des']."' readonly/>
					<label for='txtniv' style='width: 15%; display:inline-block;text-align:center;'>Nivel:</label>
					<select id='txtniv' style='width: 20%; display:inline-block;' name='txtniv' disabled>";
					$obj_bd = new data();
					$obj_bd->bd_base_gen();
					$obj_bd->bd_consultar("Select * from m27t order by id","no");
					if ($obj_bd->numregistros > 0){
						$texto.="<option value='T'";if($r['niv']=="T"){$texto.=" selected";}$texto.=">Sin restricci&oacute;n</option>";
						$i=1;
						while ($i<=$obj_bd->numregistros){
							$registro = $obj_bd->bd_extraer();
							$niv=$registro["niv"];
							$des=$registro["des"];
							$val=$registro["val"];
							$nombre = $niv." ".$des;
						
						    $texto.="<option value='$val'";if($r['niv']==$val){$texto.=" selected";}$texto.=">$nombre</option>";
							
						    $i++;
						}
					}
					$obj_bd->bd_desconectar();
	$texto.="		</select>
				</li>				
				<li style='display: inline-block; width: 15%;'>
					<button type='button' class='bot_for' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)' title='Imprimir'><i class='fa fa-print fa-fw'></i></button>
					<button type='button' class='bot_for' id='btndescargar' title='Descargar' onclick='descargar(&quot;$pag6&quot;,&quot;$pag6_fol&quot;,&quot;$pag6_var&quot;,&quot;$pag6_nom&quot;)'><i class='fa fa-download fa-fw'></i></button>";
		$obj_bd1 = new data();
		$obj_bd2 = new data();
		$obj_bd3 = new data();
		$obj_bd3->bd_consultar("Select cod_est, cod_gru_foc, cod_asi from m52t_".$per." where (cod_gru_foc='".$id."')","no");
		if($obj_bd3->numregistros == 0){
			if($per_act>1){
				$per_ant=$per-1;
				$cp=$per.";".$id;
				$men3 = "¿Desea copiar los estudiantes del ".$per_ant."º periodo?";
				$obj_bd3->bd_consultar("Select cod_est, cod_gru_foc, cod_asi from m52t_".$per_ant." where (cod_gru_foc='".$id."')","no");
				if($obj_bd3->numregistros > 0){
					$texto.="<button type='button' class='bot_for' style='background: #ffa6a6;' id='btntrasladar' title='Trasladar Estudiantes' onclick='abrir_enlace(&quot;$pag7&quot;,&quot;$men3&quot;,this.id,&quot;$cp&quot;)'><i class='fas fa-people-arrows'></i></button>";
				}
			}
		}
		$texto.="		
				</li>
			</ul>
		</div>
		<div id='tabla'>";
		
		$tabla="v10t_".$per;
		$obj_bd = new data();
		if($per>=$per_act){
			$consulta="SELECT m10t.cod_est, m10t.ape_est, m10t.nom_est, m10t.gru FROM (m10t INNER JOIN m52t_".$per." ON m10t.cod_est=m52t_".$per.".cod_est) WHERE (m52t_".$per.".cod_gru_foc='".$id."') and (m10t.can='') and (m10t.mat='1') order by m10t.ape_est, m10t.nom_est";
			$obj_bd->bd_consultar($consulta,"no");
		}else{
			$consulta="SELECT v10t_".$per.".cod_est, v10t_".$per.".gru from (v10t_".$per." INNER JOIN m52t_".$per." ON v10t_".$per.".cod_est=m52t_".$per.".cod_est) WHERE (m52t_".$per.".cod_gru_foc='".$id."') group by v10t_".$per.".cod_est, v10t_".$per.".gru";			
			$obj_bd->bd_consultar($consulta,"no");
			//$texto="Registros ".$obj_bd->numregistros."<br>";
			if ($obj_bd->numregistros > 0)
			{
				$i=1;
				while ($i<=$obj_bd->numregistros){
					$registro = $obj_bd->bd_extraer();
					$cod_est=($registro[0]);
					$grupo=($registro[1]);
					$obj_bd1->bd_consultar("Select cod_est, ape_est, nom_est from m10t where cod_est='$cod_est' LIMIT 1");
					if ($obj_bd1->numregistros > 0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						array_push($registro1,$grupo);
						$listado[]=$registro1;
						//$texto.="Datos ".$registro1[0].", ".$registro1[1].", ".$registro1[2].", ".$registro1[3]<br>";
					}	
					$i++;
				}
				$obj_bd->numregistros=count($listado);
				if(count($listado)>0)
	            {
	               	foreach ($listado as $key => $fila) 
	               	{
	                  $vector1[$key]  = $obj_fun->quitar_tildes($fila[1]); // columna de primera ordenacion
	                  $vector2[$key]  = $obj_fun->quitar_tildes($fila[2]); // columna de segunda ordenación
	               	}
                  	array_multisort($vector1, SORT_ASC,$vector2, SORT_ASC, $listado);
	            }
			}
		}
		if ($obj_bd->numregistros > 0)
		{
			$mat_not="";
			$mat_por="";
			$mat_not=array();
			$mat_por=array();
			$texto.="
			<table class='styled-table'>
			  <thead>
				<tr>
				  	<th rowspan='2'>N°</th>
				  	<th rowspan='2'>Grupo</th>
					<th rowspan='2'>Código</th>
					<th rowspan='2'>Nombre</th>";
			
			$obj_bd1->bd_consultar("SELECT id, des, fec_act, por FROM v05t WHERE (gru='$gru') and (per='$per') and (cod_asi='$asi') AND (v05t.cod_est='') order by id","no");
			if ($obj_bd1->numregistros > 0){
				$j=1;
				while ($j<=$obj_bd1->numregistros){
					$registro1 = $obj_bd1->bd_extraer();
					$id_not=$registro1["id"];
					$por=$registro1["por"];
					$des_act=$registro1["des"];
					$des=$id_not." - ".$registro1["des"];
					$mat_not[]=$id_not;
					$mat_por[]=$por;
					$fec_act=$registro1["fec_act"];
					if($fec_act!="0000-00-00"){$des=$fec_act." - ".$des;}
					$texto.="<th title='{$des}' id='th_".$id_not."' style='text-align: center;'><a href='javascript:cambiar_fecha_nota(&quot;$id_not&quot;,&quot;$fec_act&quot;,&quot;$des_act&quot;,&quot;$per&quot;)'>N{$j}</a><input type='hidden' id='txtfec_act_".$id_not."' title='txtfec_act_".$id_not."' value='$fec_act'></th>";
					$j++;
				}
				$can_tot_not = $j-2;
				if($_SESSION['not_por']==""){
					$texto.="
					<th title='Definitiva' style='text-align: center;'>% Acu</th>";
				}else{
					$texto.="
					<th title='Definitiva' style='text-align: center;'>Def</th>";
				}
			}
			$texto.="
				</tr>";
			if($_SESSION['not_por']==""){
				$texto.="
				<tr>";
				$tot=0;	
				for($p=0;$p<count($mat_por);$p++){
					$texto.="<th>{$mat_por[$p]} %</th>";
					$tot+=$mat_por[$p];
				}	
			$texto.="
					<th id='txtpor_acu' name='txtpor_acu'>{$tot}</th>
				</tr>";
			}
			$texto.="
			  </thead>
			  <tbody>";
			$i=0;
		 	while($i<$obj_bd->numregistros) //estudiantes
			{
				$acu=0;
				$can_not=0;
				$cad_not="";
				$cad_por="";
				$cad_id="";
				if($per==$per_act){
					$registro=$obj_bd->bd_extraer();
				}else{
					$registro=$listado[$i];
				}
				$gru=$registro[3];

				//buscar si el estudiante tiene valoracion diferente en esta asignatura
				$consulta2="SELECT * FROM v05t WHERE (cod_est='{$registro[0]}') and (cod_asi='$asi') and (per='$per') LIMIT 1";
				//$texto.="<td>{$consulta2}</td>";
				$obj_bd2->bd_consultar($consulta2,"false");
				if ($obj_bd2->numregistros == 0){
					$linea=$i+1;			  
				$texto.="
					<tr>
						<td>{$linea}</td>
						<td>{$gru}</td>";
				  		$filename="img/fotos_".$_SESSION["ie"]."/miniaturas/".$registro[0].".JPG";
				  		if(!file_exists($filename)){
				  			$filename="img/fotos_".$_SESSION["ie"]."/miniaturas/".$registro[0].".jpg";
				  		}
				  		if(file_exists($filename)){
				  			$texto.="<td>
				  					<a class='con_imagen'>{$registro[0]}<img src='$filename' alt='$filename'></a>
				  					</td>
				  					<td>
				  					<a class='con_imagen'>{$registro[1]} {$registro[2]}<img src='$filename' alt='$filename'></a>
				  					</td>";
				  		}else{
				  			$texto.="<td>{$registro[0]}</td>
				  					 <td style='text-align: left;'>{$registro[1]} {$registro[2]}</td>";
				  		}
				  		$consulta2="SELECT val_not, fec, v10t_".$per.".ced_mae, id_not, id_not_rel FROM (v10t_".$per." INNER JOIN v05t ON v10t_".$per.".id_not=v05t.id) WHERE (v10t_".$per.".cod_est='{$registro[0]}') and (v10t_".$per.".cod_asi='$asi') order by id_not";
						//$texto.="<td>{$consulta2}</td>";
						$index=1;
						$obj_bd2->bd_consultar($consulta2,"false");
						if ($obj_bd2->numregistros > 0){ 	
							$j=0;
							$k=0;
							while($j<$obj_bd2->numregistros){   //recorre las valoraciones
								$registro2=$obj_bd2->bd_extraer();
								$id_not=$registro2["id_not"];
								if($gru!=$r_49t['gru']){
									$id_not=$registro2["id_not_rel"];
								}
	volver:							
								if($id_not==$mat_not[$k]){
									$val_not=($registro2["val_not"]);
									if($coo=="1"){
										$editar='true';
									}else{
										if($rea_cie=="NO"){
											$ced_mae=$registro2["ced_mae"];
											if($ced_mae!=$ced){
												$editar='false';
											}else{
												$editar='true';
											}
										}else{
											$editar=$permiso;
										}
									}
									if($_SESSION['not_por']==""){
										if($mat_por[$k]!=""){$acu+=$val_not*$mat_por[$k]/100;}
									}else{
										$acu+=$val_not;
										$can_not++;
									}
									$cad_not.=$val_not.";";
									$cad_por.=$mat_por[$k].";";
									$cad_id.=$mat_not[$k].";";
									$cp=$gru.";".$per.";".$asi.";".$registro[0].";".$registro2["id_not"].";".$fec.";".$val_not.";".$mat_not[$k].";";
									$texto.="<td id='".$fil."-".$col."' contenteditable='$editar' title='$val_not' onKeyDown='return solo_numeros(event)' tabindex='".$index."' onBlur='grabar_Nota(&quot;$pag&quot;,&quot;$pag4&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;,&quot;{$_SESSION['des_sup']}&quot;,&quot;$editar&quot;,&quot;".$_SESSION['not_por']."&quot;,&quot;$pag5&quot;,&quot;".$_SESSION['tru_not']."&quot;)' style='text-align: right;'>$val_not</td>";
									$k++;
									$index++;
								}else{
									if($coo=="1"){
										$editar='true';
									}else{
										if($rea_cie=="NO"){
											$editar='true';
										}else{
											$editar=$permiso;
										}
									}
									$editar='true';
									$val_not="";
									$cad_not.=$val_not.";";
									$cad_por.=$mat_por[$k].";";
									if($gru!=$r_49t['gru']){
										$obj_bd1->bd_consultar("SELECT id FROM v05t WHERE (id_not_rel='{$mat_not[$k]}') and (gru='$gru')","no");
										if ($obj_bd1->numregistros > 0){
											$r1 = $obj_bd1->bd_extraer();
											$cad_id.=$r1['id'].";";
											$cp=$gru.";".$per.";".$asi.";".$registro[0].";".$r1['id'].";".$fec.";".$val_not.";".$mat_not[$k].";";
										}else{
											$cad_id.=$mat_not[$k].";";
											$cp=$gru.";".$per.";".$asi.";".$registro[0].";".$mat_not[$k].";".$fec.";".$val_not.";".$mat_not[$k].";";
										}
									}else{
										$cad_id.=$mat_not[$k].";";
										$cp=$gru.";".$per.";".$asi.";".$registro[0].";".$mat_not[$k].";".$fec.";".$val_not.";".$mat_not[$k].";";
									}
									$texto.="<td class='table-td-empty' id='".$fil."-".$col."' contenteditable='$editar' title='$val_not' onKeyDown='return solo_numeros(event)' tabindex='".$index."'  onBlur='grabar_Nota(&quot;$pag&quot;,&quot;$pag4&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;,&quot;{$_SESSION['des_sup']}&quot;,&quot;$editar&quot;,&quot;".$_SESSION['not_por']."&quot;,&quot;$pag5&quot;,&quot;".$_SESSION['tru_not']."&quot;)' style='text-align: right;'>$val_not</td>";
									$k++;
									$index++;
									if($k<=$can_tot_not){
										goto volver;
									}
									/*$texto.="<td>".$id_not."-".$mat_not[$k]."</td>";*/
								}
								$j++;
							}
				  		}else{
				  			if($coo=="1"){
								$editar='true';
							}else{
								if($rea_cie=="NO"){
									$editar='true';
								}else{
									$editar=$permiso;
								}
							}
				  			$val_not="";
				  			for($k=0;$k<count($mat_not);$k++){			  				
				  				$cad_not.=$val_not.";";
								$cad_por.=$mat_por[$k].";";						

								if($gru!=$r_49t['gru']){
									$obj_bd1->bd_consultar("SELECT id FROM v05t WHERE (id_not_rel='{$mat_not[$k]}') and (gru='$gru')","no");
									if ($obj_bd1->numregistros > 0){
										$r1 = $obj_bd1->bd_extraer();
										$cad_id.=$r1['id'].";";
										$cp=$gru.";".$per.";".$asi.";".$registro[0].";".$r1['id'].";".$fec.";".$val_not.";".$mat_not[$k].";";
									}else{
										$cad_id.=$mat_not[$k].";";
										$cp=$gru.";".$per.";".$asi.";".$registro[0].";".$mat_not[$k].";".$fec.";".$val_not.";".$mat_not[$k].";";
									}
								}else{
									$cad_id.=$mat_not[$k].";";
									$cp=$gru.";".$per.";".$asi.";".$registro[0].";".$mat_not[$k].";".$fec.";".$val_not.";".$mat_not[$k].";";
								}
								$texto.="<td class='table-td-empty' id='".$fil."-".$col."' contenteditable='$editar' title='$val_not' onKeyDown='return solo_numeros(event)' tabindex='".$index."'  onBlur='grabar_Nota(&quot;$pag&quot;,&quot;$pag4&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;,&quot;{$_SESSION['des_sup']}&quot;,&quot;$editar&quot;,&quot;".$_SESSION['not_por']."&quot;,&quot;$pag5&quot;,&quot;".$_SESSION['tru_not']."&quot;)' style='text-align: right;'>$val_not</td>";
				  				$index++;
				  			}
				  			$acu=0;
				  		}
				  		if($coo=="1"){
							$editar='true';
						}else{
							if($rea_cie=="NO"){
								$editar='true';
							}else{
								$editar=$permiso;
							}
						}
				  		$val_not="";
			  			while($k<count($mat_not)){			  				
			  				$cad_not.=$val_not.";";
							$cad_por.=$mat_por[$k].";";
							if($gru!=$r_49t['gru']){
								$obj_bd1->bd_consultar("SELECT id FROM v05t WHERE (id_not_rel='{$mat_not[$k]}') and (gru='$gru')","no");
								if ($obj_bd1->numregistros > 0){
									$r1 = $obj_bd1->bd_extraer();
									$cad_id.=$r1['id'].";";
									$cp=$gru.";".$per.";".$asi.";".$registro[0].";".$r1['id'].";".$fec.";".$val_not.";".$mat_not[$k].";";
								}else{
									$cad_id.=$mat_not[$k].";";
									$cp=$gru.";".$per.";".$asi.";".$registro[0].";".$mat_not[$k].";".$fec.";".$val_not.";".$mat_not[$k].";";
								}
							}else{
								$cad_id.=$mat_not[$k].";";
								$cp=$gru.";".$per.";".$asi.";".$registro[0].";".$mat_not[$k].";".$fec.";".$val_not.";".$mat_not[$k].";";
							}
							$texto.="<td class='table-td-empty' id='".$fil."-".$col."' contenteditable='$editar' title='$val_not' onKeyDown='return solo_numeros(event)' tabindex='".$index."'  onBlur='grabar_Nota(&quot;$pag&quot;,&quot;$pag4&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;,&quot;{$_SESSION['des_sup']}&quot;,&quot;$editar&quot;,&quot;".$_SESSION['not_por']."&quot;,&quot;$pag5&quot;,&quot;".$_SESSION['tru_not']."&quot;)' style='text-align: right; box-shadow: 0 0 5px #d45252;'>$val_not</td>";
							$k++;
							$index++;
			  			}
			  			if($_SESSION['not_por']=="1"){
			  				if($can_not!=0){$pro=$acu/$can_not;$acu=$pro;}		  				
			  			}
				  		$acu=$obj_fun->redondear($acu,1);
				  		$texto.="<td style='text-align: center;'><input type='text' title='txtdef_".$registro[0]."' id='txtdef_".$registro[0]."' style='text-align: right; width: 30px;";if($acu<=$_SESSION['des_baj']){$texto.=" background:#FF4040;";}$texto.="' value='$acu' readonly><input type='hidden' maxlength='3' id='txtcad_not_".$registro[0]."' title='txtcad_not_".$registro[0]."' value='$cad_not'><input type='hidden' maxlength='3' id='txtcad_por_".$registro[0]."' title='txtcad_por_".$registro[0]."' value='$cad_por'><input type='hidden' maxlength='3' id='txtcad_id_".$registro[0]."' title='txtcad_id_".$registro[0]."' value='$cad_id'></td>";
					$texto.="</tr>";
				}
				$i++;	
			}
					
		$texto.="</tbody>
				</table>";
		}
		$obj_bd->bd_desconectar();
		$obj_bd1->bd_desconectar();
		$obj_bd2->bd_desconectar();
		$texto.="
			</div>
		";
		
		return $texto;
	}

	function coordinacion_grupos_focales_valoraciones_guardar(){
		@session_start();
		$ced_mae =$_SESSION['ced_pro'];
		$cor_pro =$_SESSION['cor_pro'];
		$ape_pro = $_SESSION['ape_pro'];
		$nom_pro = $_SESSION['nom_pro'];
		$par_not_pad = $_SESSION['not_pad'];

		date_default_timezone_set("America/Bogota");
		$hor_cre=date('H:i', time());
		$fec_cre=date('Y-m-d', time());
		$obj_fun= new functions();

		$var_cp=explode(";",$_POST['campo']);

		
		$obj_bd = new data ();
		$obj_bd1 = new data ();
		$obj_bd2 = new data ();
		
		$rea_cie='NO';
		$rea_cie_are='NO';
		$obj_bd->bd_consultar("SELECT * FROM m08t WHERE (per='{$var_cp[1]}') and (gru='{$var_cp[0]}')");
		if ($obj_bd->numregistros > 0){
			$registro3 = $obj_bd->bd_extraer();
			$rea_cie=$registro3['rea_cie_asi'];
			$rea_cie_are=$registro3['rea_cie_are'];
		}
		$obj_bd->bd_consultar("SELECT * FROM m08t WHERE (per='5') and (gru='{$var_cp[0]}')");
		if ($obj_bd->numregistros > 0){
			$registro3 = $obj_bd->bd_extraer();
			$rea_cie_5=$registro3['rea_cie_asi'];
			$rea_cie_are_5=$registro3['rea_cie_are'];
		}

		$valoracion=$obj_fun->redondear($_POST["valor"],1);
		$calcular_definitiva='false';

		$obj_bd1->bd_consultar("SELECT id, val_not, fec FROM {$_POST["tabla"]} WHERE (id_not='{$var_cp[4]}') and (cod_est='{$var_cp[3]}')");
		if ($obj_bd1->numregistros == 0){
			
			$campos="ced_mae, cod_asi, gru, cod_est, id_not, val_not, fec, fec_cre, hor_cre";
			$valores="'$ced_mae', '{$var_cp[2]}', '{$var_cp[0]}', '{$var_cp[3]}', '{$var_cp[4]}', '{$valoracion}', '{$var_cp[8]}', '$fec_cre', '$hor_cre'";
			$obj_bd->bd_insertar('v10t_'.$var_cp[1],$campos,$valores);
			
			$condicion="id=".$var_cp[4];
			$valores="fec_act = '".$var_cp[8]."'";
			$obj_bd->bd_modificar_cond('v05t',$valores,$condicion);

			$condicion="id=".$var_cp[7];
			$valores="fec_act = '".$var_cp[8]."'";
			$obj_bd->bd_modificar_cond('v05t',$valores,$condicion);

			$calcular_definitiva='true';
		}else{
			$registro1=$obj_bd1->bd_extraer();
			$val_ant=($registro1['val_not']);

			if($val_ant!=$valoracion){			
				$condicion="id='".$registro1['id']."'";			
				$valores="val_not = '".$valoracion."'";
				$obj_bd->bd_modificar_cond('v10t_'.$var_cp[1],$valores,$condicion);

				$calcular_definitiva='true';
			}
		}
		//if($rea_cie=='1'){
			if($calcular_definitiva=='true'){

				$sql = "SELECT v05t.ced_mae, v10t_".$var_cp[1].".cod_est, id_not, val_not, v05t.por FROM (v10t_".$var_cp[1]." INNER JOIN v05t ON v10t_".$var_cp[1].".id_not=v05t.id) WHERE (v10t_".$var_cp[1].".cod_asi='{$var_cp[2]}') and (v10t_".$var_cp[1].".cod_est='{$var_cp[3]}')";
				$obj_bd1->bd_consultar($sql,"false");
				if ($obj_bd1->numregistros > 0){
					$s=0;
					$j=1;
					while ($j<=$obj_bd1->numregistros)
					{
						$registro2=$obj_bd1->bd_extraer();
						$ced_mae=$registro2["ced_mae"];
						$val_not=($registro2["val_not"]);
						if($_SESSION['not_por']==""){
							$por=$registro2["por"];
							$tpor+=$por;
							if($por!=0){
								$nota=$val_not*$por/100;
								$s+=$nota;
							}
						}else{
							$s+=$val_not;
							$tpor++;
						}
						$j++;
					}
					if($_SESSION['not_por']==""){
						$p=$obj_fun->redondear($s,1);
						$sp+=$p;
					}else{
						$p=$obj_fun->redondear($s/$tpor,1);
						$sp+=$p;
					}
				}else{
					$p=0;
				}

				$def=$p;
				$por_acu=$_POST['por_acu'];

				$obj_bd1->bd_consultar("SELECT id FROM v16t_".$var_cp[1]." WHERE (cod_est='{$var_cp[3]}') and (cod_asi='{$var_cp[2]}')");
				if ($obj_bd1->numregistros == 0){
					$campos="ced_mae, cod_asi, gru, cod_est, val_not, por_acu, fec_cre, hor_cre";
					$valores="'$ced_mae', '{$var_cp[2]}', '{$var_cp[0]}', '{$var_cp[3]}', '{$def}', '{$por_acu}', '$fec_cre', '$hor_cre'";
					$obj_bd->bd_insertar('v16t_'.$var_cp[1],$campos,$valores);
				}else{
					$condicion="(cod_est='{$var_cp[3]}') and (cod_asi='{$var_cp[2]}')";			
					$valores="val_not = '".$def."', por_acu='{$por_acu}'";
					$obj_bd->bd_modificar_cond('v16t_'.$var_cp[1],$valores,$condicion);
				}

				/* Se debe verificar si ya se calculó el condensado del área */
				//if($rea_cie_are=='1'){
					//Buscamos el nivel al que pertenece el estudiante
					$obj_bd1->bd_consultar("SELECT ape_est, nom_est, m10t.gru, m03t.niv, per_pro_ant FROM (m10t INNER JOIN m03t ON m10t.gru=m03t.gru) WHERE m10t.cod_est='{$var_cp[3]}' LIMIT 1");
					if ($obj_bd1->numregistros > 0){
						$registro1=$obj_bd1->bd_extraer();
						$ape_est=$registro1[0];
						$nom_est=$registro1[1];
						$per_pro_ant=$registro1[4];
						$per_ini = $per_pro_ant + 1;

						$niv=$registro1[3];
						if($niv<0){
							$niv=abs($niv);
							$niv="_".$niv;
						}
						//Buscamos el area al que pertenece la asignatura
						$obj_bd1->bd_consultar("SELECT cod_are FROM m05t WHERE cod='{$var_cp[2]}' LIMIT 1");
						if ($obj_bd1->numregistros > 0){
							$registro1=$obj_bd1->bd_extraer();
							$cod_are=$registro1[0];
							//Buscamos las definitivas de cada una de las asignaturas con su respectiva intensidad horaria y calculamos la definitiva del área
							$obj_bd1->bd_consultar("SELECT cod, n".$niv." FROM m05t WHERE (cod_are='{$cod_are}') and (n".$niv."!='0')");
							if ($obj_bd1->numregistros > 0){
								$i=0;
								$sum_not=0;
								$sum_not_pue=0;
								$tot_hor=0;
								$por_are=100;
								while($i<$obj_bd1->numregistros){
									$registro1=$obj_bd1->bd_extraer();
									$cod_asi=$registro1[0];
									$ih=$registro1[1];

									$obj_bd->bd_consultar("SELECT val_not, por_acu FROM v16t_".$var_cp[1]." WHERE (cod_est='{$var_cp[3]}') and (cod_asi='{$cod_asi}') and (val_not!='')");
									if ($obj_bd->numregistros > 0){
										$registro=$obj_bd->bd_extraer();
										$val_not=($registro['val_not']);
										$por_acu=($registro['por_acu']);

										if($por_acu<$por_are){
											$por_are=$por_acu;
										}
										$sum_not+=($val_not * $ih);
										$sum_not_pue+=($val_not * $ih);
										$tot_hor+=$ih;
									}
									$i++;
								}
								if($sum_not!=0){
									$def=$obj_fun->redondear(($sum_not/$tot_hor),1);
									$def_pue=$obj_fun->redondear(($sum_not_pue/$tot_hor),5);

									$obj_bd1->bd_consultar("SELECT id, val_not FROM v17t_".$var_cp[1]." WHERE (cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}')");
									if ($obj_bd1->numregistros > 0){
										$registro1=$obj_bd1->bd_extraer();
										$val_are=($registro1['val_not']);

										if($val_are!=$def){
											$condicion="(cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}')";			
											$valores="val_not = '".$def."', por_acu='{$por_are}', pro_pue='$def_pue'";
											$obj_bd->bd_modificar_cond('v17t_'.$var_cp[1],$valores,$condicion);
										}
									}else{
										$campos="ced_mae, cod_are, gru, cod_est, val_not, por_acu, fec_cre, hor_cre, pro_pue";
										$valores="'$ced_mae', '$cod_are', '{$var_cp[0]}', '{$var_cp[3]}', '{$def}', '{$por_are}', '$fec_cre', '$hor_cre', '$def_pue'";
										$obj_bd->bd_insertar('v17t_'.$var_cp[1],$campos,$valores);
									}

									$pro_are=0;
									$pro_are_pue=0;
									//se debe tomar las definitivas del estudiante para calcular el nuevo promedio y los puestos
									$obj_bd1->bd_consultar("SELECT val_not, cal_pro, pro_pue FROM (v17t_".$var_cp[1]." INNER JOIN m04t ON v17t_".$var_cp[1].".cod_are=m04t.cod) WHERE (cod_est='{$var_cp[3]}') and (val_not!='0')");
									if ($obj_bd1->numregistros > 0){
										$i=0;
										$sum_are=0;
										$sum_are_pue=0;
										$tot_are=0;
										while($i<$obj_bd1->numregistros){
											$registro1=$obj_bd1->bd_extraer();
											$cal_pro=$registro1['cal_pro'];
											if($cal_pro=='1'){
												$sum_are+=($registro1['val_not']);
												$sum_are_pue+=$registro1['pro_pue'];
												$tot_are++;
											}
											$i++;
										}
										
										if($tot_are!=0){
											$pro_are=$obj_fun->redondear($sum_are/$tot_are,1);
											$pro_are_pue=$obj_fun->redondear($sum_are_pue/$tot_are,5);
										}
									}
									$obj_bd1->bd_consultar("SELECT * FROM v29t_".$var_cp[1]." WHERE (cod_est='{$var_cp[3]}')");
									if ($obj_bd1->numregistros > 0){
										$condicion="(cod_est='{$var_cp[3]}')";			
										$valores="pro = '".$pro_are."', pro_pue='".$pro_are_pue."'";
										$obj_bd->bd_modificar_cond('v29t_'.$var_cp[1],$valores,$condicion);
									}else{
										$nombre = $ape_est.' '.$nom_est;
										$campos="gru, cod_est, nom_est, pro, num, pro_pue";
										$valores="'{$var_cp[0]}', '{$var_cp[3]}', '$nombre', '{$pro_are}', '0', '{$pro_are_pue}'";
										$obj_bd->bd_insertar('v29t_'.$var_cp[1],$campos,$valores);
									}
									$obj_bd1->bd_consultar("SELECT * FROM v29t_".$var_cp[1]." WHERE (gru='{$var_cp[0]}') ORDER BY pro_pue DESC");
									if ($obj_bd1->numregistros > 0){
										$i=1;
										$ult_pro=0;
										$num=0;
										while($i<=$obj_bd1->numregistros){
											$registro3=$obj_bd1->bd_extraer();
											$pro=$registro3['pro_pue'];
											$cod_est=$registro3['cod_est'];

											if($pro!=$ult_pro){
												$ult_pro=$pro;
												$num++;
											}

											$condicion="(cod_est='$cod_est')";
											$valores="num='$num'";
											$obj_bd->bd_modificar_cond("v29t_".$var_cp[1],$valores,$condicion);

											$i++;
										}
									}								
								}
							}
						}
					}
				//}

				/* verificamos si el período final ya estaba cerrado para hacer el cálculo de los cuatro períodos */
				//if($rea_cie_5=='1'){
					$obj_bd1->bd_consultar("SELECT cod_are FROM m05t WHERE cod='{$var_cp[2]}' LIMIT 1");
					if ($obj_bd1->numregistros > 0){
						$registro1=$obj_bd1->bd_extraer();
						$cod_are=$registro1[0];

						$sum_not=0;
						$tot_not=0;
						for($i=$per_ini;$i<=4;$i++){
							$obj_bd->bd_consultar("SELECT val_not, por_acu FROM v16t_".$i." WHERE (cod_est='{$var_cp[3]}') and (cod_asi='{$var_cp[2]}') and (val_not!='')");
							if ($obj_bd->numregistros > 0){
								$registro=$obj_bd->bd_extraer();
								$val_not=($registro['val_not']);

								$sum_not+=$val_not;
								$tot_not++;
							}
						}
						if($sum_not!=0){
							$def=$obj_fun->redondear(($sum_not/$tot_not),1);

							$obj_bd->bd_consultar("SELECT val_not, por_acu FROM v16t_5 WHERE (cod_est='{$var_cp[3]}') and (cod_asi='{$var_cp[2]}')");
							if ($obj_bd->numregistros > 0){
								$condicion="(cod_est='{$var_cp[3]}') and (cod_asi='{$var_cp[2]}')";			
								$valores="val_not = '".$def."'";
								$obj_bd->bd_modificar_cond('v16t_5',$valores,$condicion);
							}else{
								$campos="ced_mae, cod_asi, gru, cod_est, val_not, por_acu, fec_cre, hor_cre";
								$valores="'$ced_mae', '{$var_cp[2]}', '{$var_cp[0]}', '{$var_cp[3]}', '{$def}', '0', '$fec_cre', '$hor_cre'";
								$obj_bd->bd_insertar('v16t_5',$campos,$valores);
							}
						}
						//if($rea_cie_are_5=='1'){
							$sum_not=0;
							$sum_not_pue=0;
							$tot_not=0;
							for($i=$per_ini;$i<=4;$i++){
								$obj_bd->bd_consultar("SELECT val_not, por_acu, pro_pue FROM v17t_".$i." WHERE (cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}') and (val_not!='')");
								if ($obj_bd->numregistros > 0){
									$registro=$obj_bd->bd_extraer();
									$val_not=($registro['val_not']);
									$sum_not_pue+=($registro['pro_pue']);

									$sum_not+=$val_not;
									$tot_not++;
								}
							}
							if($sum_not!=0){
								$def=$obj_fun->redondear(($sum_not/$tot_not),1);
								$def_pue=$obj_fun->redondear(($sum_not_pue/$tot_not),5);

								$obj_bd->bd_consultar("SELECT val_not, por_acu FROM v17t_5 WHERE (cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}')");
								if ($obj_bd->numregistros > 0){
									$condicion="(cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}')";			
									$valores="val_not = '".$def."', pro_pue='".$def_pue."'";
									$obj_bd->bd_modificar_cond('v17t_5',$valores,$condicion);
								}else{
									$campos="ced_mae, cod_are, gru, cod_est, val_not, por_acu, fec_cre, hor_cre, pro_pue";
									$valores="'$ced_mae', '$cod_are', '{$var_cp[0]}', '{$var_cp[3]}', '{$def}', '0', '$fec_cre', '$hor_cre', '$def_pue'";
									$obj_bd->bd_insertar('v17t_5',$campos,$valores);
								}
								$pro_are=0;
								$pro_are_pue=0;
								//se debe tomar las definitivas del estudiante para calcular el nuevo promedio y los puestos
								$obj_bd1->bd_consultar("SELECT val_not, cal_pro, pro_pue FROM (v17t_5 INNER JOIN m04t ON v17t_5.cod_are=m04t.cod) WHERE (cod_est='{$var_cp[3]}') and (val_not!='0')");
								if ($obj_bd1->numregistros > 0){
									$i=0;
									$sum_are=0;
									$sum_are_pue=0;
									$tot_are=0;
									while($i<$obj_bd1->numregistros){
										$registro1=$obj_bd1->bd_extraer();
										$cal_pro=$registro1['cal_pro'];
										if($cal_pro=='1'){
											$sum_are+=($registro1['val_not']);
											$sum_are_pue+=$registro1['pro_pue'];
											$tot_are++;
										}
										$i++;
									}
									
									if($tot_are!=0){
										$pro_are=$obj_fun->redondear($sum_are/$tot_are,1);
										$pro_are_pue=$obj_fun->redondear($sum_are_pue/$tot_are,5);
									}
								}
								$obj_bd1->bd_consultar("SELECT * FROM v29t_5 WHERE (cod_est='{$var_cp[3]}')");
								if ($obj_bd1->numregistros > 0){
									$condicion="(cod_est='{$var_cp[3]}')";			
									$valores="pro = '".$pro_are."', pro_pue='".$pro_are_pue."'";
									$obj_bd->bd_modificar_cond('v29t_5',$valores,$condicion);
								}else{
									$nombre = $ape_est.' '.$nom_est;
									$campos="gru, cod_est, nom_est, pro, num, pro_pue";
									$valores="'{$var_cp[0]}', '{$var_cp[3]}', '$nombre', '{$pro_are}', '0', '{$pro_are_pue}'";
									$obj_bd->bd_insertar('v29t_5',$campos,$valores);
								}
								$obj_bd1->bd_consultar("SELECT * FROM v29t_5 WHERE (gru='{$var_cp[0]}') ORDER BY pro_pue DESC");
								if ($obj_bd1->numregistros > 0){
									$i=1;
									$ult_pro=0;
									$num=0;
									while($i<=$obj_bd1->numregistros){
										$registro3=$obj_bd1->bd_extraer();
										$pro=$registro3['pro_pue'];
										$cod_est=$registro3['cod_est'];

										if($pro!=$ult_pro){
											$ult_pro=$pro;
											$num++;
										}

										$condicion="(cod_est='$cod_est')";
										$valores="num='$num'";
										$obj_bd->bd_modificar_cond("v29t_5",$valores,$condicion);

										$i++;
									}
								}
							}
						//}							
					}
				//}
			}
		//}
		
		$obj_bd->bd_consultar("SELECT * from m05t where (cod='{$var_cp[2]}')");
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
			$nom_asi = $registro['des'];
		}

		$cor_pad="";
		$cor_mad="";

		$obj_bd1->bd_consultar("Select m10t.cod_est, ape_est, nom_est from (m10t) where (m10t.cod_est='{$var_cp[3]}')");
		if ($obj_bd1->numregistros>0)
		{
			$registro1 = $obj_bd1->bd_extraer();
			$ape_est=$registro1['ape_est'];
			$nom_est=$registro1['nom_est'];

			if($par_not_pad=="1"){
				$obj_bd1->bd_consultar("Select m12t.cor from m12t where (m12t.cod_est='{$var_cp[3]}')");
				if ($obj_bd1->numregistros>0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$cor_pad = $registro1[0];
				}
				$obj_bd1->bd_consultar("Select m13t.cor from m13t where (m13t.cod_est='{$var_cp[3]}')");
				if ($obj_bd1->numregistros>0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$cor_mad = $registro1[0];
				}
			}
		}	
		
		$obj_bd2->bd_consultar("SELECT id, val_not, fec, fec_not_mae FROM {$_POST["tabla"]} WHERE (cod_asi='{$var_cp[2]}') and (cod_est='{$var_cp[3]}') order by id");
		if ($obj_bd2->numregistros > 0){		  
			$i=1;
			$n=0;
			while($i<=$obj_bd2->numregistros){
				$registro2=$obj_bd2->bd_extraer();
				$valor=($registro2['val_not']);
				$fec_not_mae=$registro2['fec_not_mae'];
				if(($valor>0)&&($valor<=$_SESSION['des_baj'])){
					if($fec_not_mae=="0000-00-00"){
						$n++;
						if($n==2){
							$obj_bd = new data ();
							$condicion="id='".$registro2['id']."'";
							$valores="fec_not_mae = '".$fec_cre."'";
							$obj_bd->bd_modificar_cond($_POST["tabla"],$valores,$condicion);

							$not_pad=false;
							if($par_not_pad=="1"){
								$pag=$obj_fun->encrypt("index");
									
								$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
				
								$mensaje .= "Apreciado padre de familia o acudiente,<br><br>";
								$mensaje .= "El estudiante <b>".$ape_est." ".$nom_est."</b> del grupo ".$var_cp[0]." ha completado dos notas con desempeño bajo en <b>".$nom_asi."</b>.<br><br>";
								$mensaje .= "Si desea puede comunicarse con el maestro ".$nom_pro." ".$ape_pro." al correo ".$cor_pro."<br><br>";
								$mensaje .= "<a href ='".$this->web_pag."/page.php?p=".$pag."'>Pulse Aqu&iacute; para ingresar a la plataforma académica y consultar las calificaciones.</a><br><br>";
								$mensaje .= $this->confidencial;

								$asunto = 'Importante! Notificación Académica';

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
							}

							$pag=$obj_fun->encrypt("index");

							$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
				
							$mensaje .= "Apreciado maestro, <br><br>";
							$mensaje .= "<b>".$ape_est." ".$nom_est."</b> del grupo ".$var_cp[0]." ha completado dos notas con desempeño bajo en ".$nom_asi.".<br><br>";
							if($not_pad){
								$mensaje .= "La notificación ha sido enviada a los padres o acudientes.<br><br>";	
							}else{
								$mensaje .= "La notificación no fue enviada a los padres o acudientes, por favor realice la respectiva citación si es del caso.<br><br>";
							}							
							$mensaje .= "<a href ='".$this->web_pag."/page.php?p=".$pag."'>Si desea pulse Aqu&iacute; para hacer la respectiva citación.</a><br><br>";
							$mensaje .= $this->confidencial;

							$asunto = 'Notificación Plataforma Académica';
						
							$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje);
							
						}
					}else{
						$n=0;
					}
				}
				$i++;
			}
		}
		
	}

	function coordinacion_grupos_focales_valoraciones_borrar(){
		@session_start();
		$ced_mae =$_SESSION['ced_pro'];
		date_default_timezone_set("America/Bogota");
		$hor_cre=date('H:i', time());
		$fec_cre=date('Y-m-d', time());
		$obj_fun= new functions();

		$var_cp=explode(";",$_POST['campo']);

		$obj_bd = new data ();
		$obj_bd1 = new data ();

		$rea_cie='NO';
		$rea_cie_are='NO';
		$obj_bd->bd_consultar("SELECT * FROM m08t WHERE (per='{$var_cp[1]}') and (gru='{$var_cp[0]}')");
		if ($obj_bd->numregistros > 0){
			$registro3 = $obj_bd->bd_extraer();
			$rea_cie=$registro3['rea_cie_asi'];
			$rea_cie_are=$registro3['rea_cie_are'];
		}
		$obj_bd->bd_consultar("SELECT * FROM m08t WHERE (per='5') and (gru='{$var_cp[0]}')");
		if ($obj_bd->numregistros > 0){
			$registro3 = $obj_bd->bd_extraer();
			$rea_cie_5=$registro3['rea_cie_asi'];
			$rea_cie_are_5=$registro3['rea_cie_are'];
		}

		$calcular_definitiva='false';

		$obj_bd1->bd_consultar("SELECT id, val_not, fec FROM {$_POST["tabla"]} WHERE (id_not='{$var_cp[4]}') and (cod_est='{$var_cp[3]}')");
		if ($obj_bd1->numregistros > 0){
			$registro1=$obj_bd1->bd_extraer();
			$condicion="id='".$registro1['id']."'";
			$obj_bd->bd_eliminar_cond('v10t_'.$var_cp[1],$condicion);

			if($var_cp[8]){
				$campos="ced_mae, cod_asi, gru, cod_est, id_not, val_ant, val_not, raz_cam, fec_cre, hor_cre";
				$valores="'$ced_mae', '{$var_cp[2]}', '{$var_cp[0]}', '{$var_cp[3]}', '{$var_cp[4]}', '{$var_cp[6]}', '{$obj_fun->redondear($_POST["valor"],1)}', '{$var_cp[8]}', '$fec_cre', '$hor_cre'";
				$obj_bd->bd_insertar('v12t_'.$var_cp[1],$campos,$valores);
			}
			$calcular_definitiva='true';
		}
		//if($rea_cie=='1'){
			if($calcular_definitiva=='true'){

				$sql = "SELECT v05t.ced_mae, v10t_".$var_cp[1].".cod_est, id_not, val_not, v05t.por FROM (v10t_".$var_cp[1]." INNER JOIN v05t ON v10t_".$var_cp[1].".id_not=v05t.id) WHERE (v10t_".$var_cp[1].".cod_asi='{$var_cp[2]}') and (v10t_".$var_cp[1].".cod_est='{$var_cp[3]}')";
				$obj_bd1->bd_consultar($sql,"false");
				if ($obj_bd1->numregistros > 0){
					$s=0;
					$j=1;
					while ($j<=$obj_bd1->numregistros)
					{
						$registro2=$obj_bd1->bd_extraer();
						$ced_mae=$registro2["ced_mae"];
						$val_not=($registro2["val_not"]);
						if($_SESSION['not_por']==""){
							$por=$registro2["por"];
							$tpor+=$por;
							if($por!=0){
								$nota=$val_not*$por/100;
								$s+=$nota;
							}
						}else{
							$s+=$val_not;
							$tpor++;
						}
						$j++;
					}
					if($_SESSION['not_por']==""){
						$p=$obj_fun->redondear($s,1);
						$sp+=$p;
					}else{
						$p=$obj_fun->redondear($s/$tpor,1);
						$sp+=$p;
					}
				}else{
					$p=0;
				}

				$def=$p;
				$por_acu=$_POST['por_acu'];

				$obj_bd1->bd_consultar("SELECT id FROM v16t_".$var_cp[1]." WHERE (cod_est='{$var_cp[3]}') and (cod_asi='{$var_cp[2]}')");
				if ($obj_bd1->numregistros == 0){
					$campos="ced_mae, cod_asi, gru, cod_est, val_not, por_acu, fec_cre, hor_cre";
					$valores="'$ced_mae', '{$var_cp[2]}', '{$var_cp[0]}', '{$var_cp[3]}', '{$def}', '{$por_acu}', '$fec_cre', '$hor_cre'";
					$obj_bd->bd_insertar('v16t_'.$var_cp[1],$campos,$valores);
				}else{
					$condicion="(cod_est='{$var_cp[3]}') and (cod_asi='{$var_cp[2]}')";			
					$valores="val_not = '".$def."', por_acu='{$por_acu}'";
					$obj_bd->bd_modificar_cond('v16t_'.$var_cp[1],$valores,$condicion);
				}

				/* Se debe verificar si ya se calculó el condensado del área */
				//if($rea_cie_are=='1'){
					//Buscamos el nivel al que pertenece el estudiante
					$obj_bd1->bd_consultar("SELECT ape_est, nom_est, m10t.gru, m03t.niv, per_pro_ant FROM (m10t INNER JOIN m03t ON m10t.gru=m03t.gru) WHERE m10t.cod_est='{$var_cp[3]}' LIMIT 1");
					if ($obj_bd1->numregistros > 0){

						$registro1=$obj_bd1->bd_extraer();
						$ape_est=$registro1[0];
						$nom_est=$registro1[1];
						$per_pro_ant=$registro1[4];
						$per_ini = $per_pro_ant + 1;

						$niv=$registro1[3];
						if($niv<0){
							$niv=abs($niv);
							$niv="_".$niv;
						}
						//Buscamos el area al que pertenece la asignatura
						$obj_bd1->bd_consultar("SELECT cod_are FROM m05t WHERE cod='{$var_cp[2]}' LIMIT 1");
						if ($obj_bd1->numregistros > 0){
							$registro1=$obj_bd1->bd_extraer();
							$cod_are=$registro1[0];
							//Buscamos las definitivas de cada una de las asignaturas con su respectiva intensidad horaria y calculamos la definitiva del área
							$obj_bd1->bd_consultar("SELECT cod, n".$niv." FROM m05t WHERE (cod_are='{$cod_are}') and (n".$niv."!='0')");
							if ($obj_bd1->numregistros > 0){
								$i=0;
								$sum_not=0;
								$sum_not_pue=0;
								$tot_hor=0;
								$por_are=100;
								while($i<$obj_bd1->numregistros){
									$registro1=$obj_bd1->bd_extraer();
									$cod_asi=$registro1[0];
									$ih=$registro1[1];

									$obj_bd->bd_consultar("SELECT val_not, por_acu FROM v16t_".$var_cp[1]." WHERE (cod_est='{$var_cp[3]}') and (cod_asi='{$cod_asi}') and (val_not!='')");
									if ($obj_bd->numregistros > 0){
										$registro=$obj_bd->bd_extraer();
										$val_not=($registro['val_not']);
										$por_acu=($registro['por_acu']);

										if($por_acu<$por_are){
											$por_are=$por_acu;
										}
										$sum_not+=($val_not * $ih);
										$sum_not_pue+=($val_not * $ih);
										$tot_hor+=$ih;
									}
									$i++;
								}
								$def=0;
								$def_pue=0;
								if($sum_not!=0){
									$def=$obj_fun->redondear(($sum_not/$tot_hor),1);
									$def_pue=$obj_fun->redondear(($sum_not_pue/$tot_hor),5);
								}

								$obj_bd1->bd_consultar("SELECT id, val_not FROM v17t_".$var_cp[1]." WHERE (cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}')");
								if ($obj_bd1->numregistros > 0){
									$registro1=$obj_bd1->bd_extraer();
									$val_are=($registro1['val_not']);

									if($val_are!=$def){
										$condicion="(cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}')";			
										$valores="val_not = '".$def."', por_acu='{$por_are}', pro_pue='$def_pue'";
										$obj_bd->bd_modificar_cond('v17t_'.$var_cp[1],$valores,$condicion);
									}
								}else{
									$campos="ced_mae, cod_are, gru, cod_est, val_not, por_acu, fec_cre, hor_cre, pro_pue";
									$valores="'$ced_mae', '$cod_are', '{$var_cp[0]}', '{$var_cp[3]}', '{$def}', '{$por_are}', '$fec_cre', '$hor_cre', '$def_pue'";
									$obj_bd->bd_insertar('v17t_'.$var_cp[1],$campos,$valores);
								}

								$pro_are=0;
								$pro_are_pue=0;
								//se debe tomar las definitivas del estudiante para calcular el nuevo promedio y los puestos
								$obj_bd1->bd_consultar("SELECT val_not, cal_pro, pro_pue FROM (v17t_".$var_cp[1]." INNER JOIN m04t ON v17t_".$var_cp[1].".cod_are=m04t.cod) WHERE (cod_est='{$var_cp[3]}') and (val_not!='0')");
								if ($obj_bd1->numregistros > 0){
									$i=0;
									$sum_are=0;
									$sum_are_pue=0;
									$tot_are=0;
									while($i<$obj_bd1->numregistros){
										$registro1=$obj_bd1->bd_extraer();
										$cal_pro=$registro1['cal_pro'];
										if($cal_pro=='1'){
											$sum_are+=($registro1['val_not']);
											$sum_are_pue+=$registro1['pro_pue'];
											$tot_are++;
										}
										$i++;
									}
									
									if($tot_are!=0){
										$pro_are=$obj_fun->redondear($sum_are/$tot_are,1);
										$pro_are_pue=$obj_fun->redondear($sum_are_pue/$tot_are,5);
									}
								}
								$obj_bd1->bd_consultar("SELECT * FROM v29t_".$var_cp[1]." WHERE (cod_est='{$var_cp[3]}')");
								if ($obj_bd1->numregistros > 0){
									$condicion="(cod_est='{$var_cp[3]}')";			
									$valores="pro = '".$pro_are."', pro_pue='".$pro_are_pue."'";
									$obj_bd->bd_modificar_cond('v29t_'.$var_cp[1],$valores,$condicion);
								}else{
									$nombre = $ape_est.' '.$nom_est;
									$campos="gru, cod_est, nom_est, pro, num, pro_pue";
									$valores="'{$var_cp[0]}', '{$var_cp[3]}', '$nombre', '{$pro_are}', '0', '{$pro_are_pue}'";
									$obj_bd->bd_insertar('v29t_'.$var_cp[1],$campos,$valores);
								}
								$obj_bd1->bd_consultar("SELECT * FROM v29t_".$var_cp[1]." WHERE (gru='{$var_cp[0]}') ORDER BY pro_pue DESC");
								if ($obj_bd1->numregistros > 0){
									$i=1;
									$ult_pro=0;
									$num=0;
									while($i<=$obj_bd1->numregistros){
										$registro3=$obj_bd1->bd_extraer();
										$pro=$registro3['pro_pue'];
										$cod_est=$registro3['cod_est'];

										if($pro!=$ult_pro){
											$ult_pro=$pro;
											$num++;
										}

										$condicion="(cod_est='$cod_est')";
										$valores="num='$num'";
										$obj_bd->bd_modificar_cond("v29t_".$var_cp[1],$valores,$condicion);

										$i++;
									}
								}								
							}
						}
					}
				//}

				/* verificamos si el período final ya estaba cerrado para hacer el cálculo de los cuatro períodos */
				//if($rea_cie_5=='1'){
					$obj_bd1->bd_consultar("SELECT cod_are FROM m05t WHERE cod='{$var_cp[2]}' LIMIT 1");
					if ($obj_bd1->numregistros > 0){
						$registro1=$obj_bd1->bd_extraer();
						$cod_are=$registro1[0];

						$sum_not=0;
						$tot_not=0;
						for($i=$per_ini;$i<=4;$i++){
							$obj_bd->bd_consultar("SELECT val_not, por_acu FROM v16t_".$i." WHERE (cod_est='{$var_cp[3]}') and (cod_asi='{$var_cp[2]}') and (val_not!='')");
							if ($obj_bd->numregistros > 0){
								$registro=$obj_bd->bd_extraer();
								$val_not=($registro['val_not']);

								$sum_not+=$val_not;
								$tot_not++;
							}
						}
						$def=0;
						if($sum_not!=0){
							$def=$obj_fun->redondear(($sum_not/$tot_not),1);
						}

						$obj_bd->bd_consultar("SELECT val_not, por_acu FROM v16t_5 WHERE (cod_est='{$var_cp[3]}') and (cod_asi='{$var_cp[2]}')");
						if ($obj_bd->numregistros > 0){
							$condicion="(cod_est='{$var_cp[3]}') and (cod_asi='{$var_cp[2]}')";			
							$valores="val_not = '".$def."'";
							$obj_bd->bd_modificar_cond('v16t_5',$valores,$condicion);
						}else{
							$campos="ced_mae, cod_asi, gru, cod_est, val_not, por_acu, fec_cre, hor_cre";
							$valores="'$ced_mae', '{$var_cp[2]}', '{$var_cp[0]}', '{$var_cp[3]}', '{$def}', '0', '$fec_cre', '$hor_cre'";
							$obj_bd->bd_insertar('v16t_5',$campos,$valores);
						}
						//if($rea_cie_are_5=='1'){
							$sum_not=0;
							$sum_not_pue=0;
							$tot_not=0;
							for($i=$per_ini;$i<=4;$i++){
								$obj_bd->bd_consultar("SELECT val_not, por_acu, pro_pue FROM v17t_".$i." WHERE (cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}') and (val_not!='')");
								if ($obj_bd->numregistros > 0){
									$registro=$obj_bd->bd_extraer();
									$val_not=($registro['val_not']);
									$sum_not_pue+=($registro['pro_pue']);

									$sum_not+=$val_not;
									$tot_not++;
								}
							}
							$def=0;
							$def_pue=0;
							if($sum_not!=0){
								$def=$obj_fun->redondear(($sum_not/$tot_not),1);
								$def_pue=$obj_fun->redondear(($sum_not_pue/$tot_not),5);
							}
							$obj_bd->bd_consultar("SELECT val_not, por_acu FROM v17t_5 WHERE (cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}')");
							if ($obj_bd->numregistros > 0){
								$condicion="(cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}')";			
								$valores="val_not = '".$def."', pro_pue='".$def_pue."'";
								$obj_bd->bd_modificar_cond('v17t_5',$valores,$condicion);
							}else{
								$campos="ced_mae, cod_are, gru, cod_est, val_not, por_acu, fec_cre, hor_cre, pro_pue";
								$valores="'$ced_mae', '$cod_are', '{$var_cp[0]}', '{$var_cp[3]}', '{$def}', '0', '$fec_cre', '$hor_cre', '$def_pue'";
								$obj_bd->bd_insertar('v17t_5',$campos,$valores);
							}
							$pro_are=0;
							$pro_are_pue=0;
							//se debe tomar las definitivas del estudiante para calcular el nuevo promedio y los puestos
							$obj_bd1->bd_consultar("SELECT val_not, cal_pro, pro_pue FROM (v17t_5 INNER JOIN m04t ON v17t_5.cod_are=m04t.cod) WHERE (cod_est='{$var_cp[3]}') and (val_not!='0')");
							if ($obj_bd1->numregistros > 0){
								$i=0;
								$sum_are=0;
								$sum_are_pue=0;
								$tot_are=0;
								while($i<$obj_bd1->numregistros){
									$registro1=$obj_bd1->bd_extraer();
									$cal_pro=$registro1['cal_pro'];
									if($cal_pro=='1'){
										$sum_are+=($registro1['val_not']);
										$sum_are_pue+=$registro1['pro_pue'];
										$tot_are++;
									}
									$i++;
								}
								
								if($tot_are!=0){
									$pro_are=$obj_fun->redondear($sum_are/$tot_are,1);
									$pro_are_pue=$obj_fun->redondear($sum_are_pue/$tot_are,5);
								}
							}
							$obj_bd1->bd_consultar("SELECT * FROM v29t_5 WHERE (cod_est='{$var_cp[3]}')");
							if ($obj_bd1->numregistros > 0){
								$condicion="(cod_est='{$var_cp[3]}')";			
								$valores="pro = '".$pro_are."', pro_pue='".$pro_are_pue."'";
								$obj_bd->bd_modificar_cond('v29t_5',$valores,$condicion);
							}else{
								$nombre = $ape_est.' '.$nom_est;
								$campos="gru, cod_est, nom_est, pro, num, pro_pue";
								$valores="'{$var_cp[0]}', '{$var_cp[3]}', '$nombre', '{$pro_are}', '0', '{$pro_are_pue}'";
								$obj_bd->bd_insertar('v29t_'.$var_cp[1],$campos,$valores);
							}
							$obj_bd1->bd_consultar("SELECT * FROM v29t_5 WHERE (gru='{$var_cp[0]}') ORDER BY pro_pue DESC");
							if ($obj_bd1->numregistros > 0){
								$i=1;
								$ult_pro=0;
								$num=0;
								while($i<=$obj_bd1->numregistros){
									$registro3=$obj_bd1->bd_extraer();
									$pro=$registro3['pro_pue'];
									$cod_est=$registro3['cod_est'];

									if($pro!=$ult_pro){
										$ult_pro=$pro;
										$num++;
									}

									$condicion="(cod_est='$cod_est')";
									$valores="num='$num'";
									$obj_bd->bd_modificar_cond("v29t_5",$valores,$condicion);

									$i++;
								}
							}	
						//}							
					}
				//}	
			}
		//}		
	}

	function coordinacion_grupos_focales_valoraciones_guardar_cambio_nota(){
		@session_start();
		$ced_mae =$_SESSION['ced_pro'];
		$cor_pro =$_SESSION['cor_pro'];
		$ape_pro = $_SESSION['ape_pro'];
		$nom_pro = $_SESSION['nom_pro'];

		date_default_timezone_set("America/Bogota");
		$hor_cre=date('H:i', time());
		$fec_cre=date('Y-m-d', time());
		$obj_fun= new functions();

		$var_cp=explode(";",$_REQUEST['campo']);

		$obj_bd = new data ();
		$campos="ced_mae, cod_asi, gru, cod_est, id_not, val_ant, val_not, raz_cam, fec_cre, hor_cre";
		$valores="'$ced_mae', '{$var_cp[2]}', '{$var_cp[0]}', '{$var_cp[3]}', '{$var_cp[4]}', '{$var_cp[6]}', '{$obj_fun->redondear($_REQUEST['valor'],1)}', '{$var_cp[9]}', '$fec_cre', '$hor_cre'";
		$obj_bd->bd_insertar('v12t_'.$var_cp[1],$campos,$valores);

	}

	function coordinacion_grupos_focales_valoraciones_trasladar(){
		$obj_fun= new functions();
		$var_cp = explode(";",$_REQUEST['cp']);
		$per_act = $var_cp[0];
		$id = $var_cp[1];

		$obj_bd3 = new data();
		$obj_bd3->bd_consultar("Select cod_est, cod_gru_foc, cod_asi from m52t_".$per_act." where (cod_gru_foc='".$id."')","no");
		if($obj_bd3->numregistros == 0){
			if($per_act>1){
				$per_ant=$per_act-1;
				
				$sql = "INSERT INTO m52t_".$per_act." (cod_gru_foc, gru, cod_asi, cod_est, usu, fec, hor) SELECT cod_gru_foc, gru, cod_asi, cod_est, usu, fec, hor FROM m52t_".$per_ant." WHERE cod_gru_foc='".$id."'";
				$obj_bd3->bd_consultar($sql,"no");
			}
		}
		$idenc=$obj_fun->encrypt($id);
		$pag='coordinacion_grupos_focales_valoraciones';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."&per=$per_act&c=$idenc'</script>";
	}

	function coordinacion_asignaturas()
	{
		@session_start();
		$tip=$_SESSION['tip'];
		$ano=$_SESSION['ano_lec'];

		if(isset($_REQUEST['l'])){$letra=$_REQUEST['l'];}
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('coordinacion_asignaturas');
		$pag1=$obj_fun->encrypt('coordinacion_asignaturas_formulario');
		$pag2=$obj_fun->encrypt('coordinacion_asignaturas_papelera');
		$pag3=$obj_fun->encrypt('coordinacion_asignaturas_intensidad');
		$pag4="exportar_asignaturas.php";$pag4_fol="xls/coordinacion/";$pag4_var="";$pag4_nom="";

		$texto="<div id='superior_lista'>";
		$texto.="	<div id='superior_lista_boton1'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag1&quot;)'><i class='fa fa-plus fa-fw'></i> Crear</button></div>";
		$texto.="	<div id='superior_lista_boton2'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag2&quot;)'><i class='fas fa-trash-alt'></i> Papelera</button></div>";
		$texto.="	<div id='superior_lista_boton3'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag3&quot;)'><i class='fa fa-calendar fa-fw'></i> IH General</button></div>";
		$texto.="	<div id='superior_lista_boton3'><button type='button' class='bot_for' id='btndescargar' onclick='descargar(&quot;$pag4&quot;,&quot;$pag4_fol&quot;,&quot;$pag4_var&quot;,&quot;$pag4_nom&quot;)'><i class='fa fa-download fa-fw'></i> Exportar</button></div>";
		$texto.="</div>
				 <div id='encabezado_lista'><h2>Asignaturas Creadas $ano</h2></div>";
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd->bd_consultar("Select m05t.cod, m05t.des, m04t.cod, m04t.des from m05t inner join m04t on m05t.cod_are=m04t.cod order by m04t.des, m05t.des");
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:40%'><h4>Área</h4></div>
						 <div id='col2' style='width:5%'><h4>Cod</h4></div>
						 <div id='col3' style='width:45%'><h4>Asignatura</h4></div>";
			$texto.="<div id='col4' style='width:3%'><img src='img/modificar.png' width='20' height='20' title='Señale un registro para modificar'></div>
						 <div id='col5' style='width:3%'><img src='img/eliminar.png' width='20' height='20' title='Señale un registro para Eliminar'></div>";
			
			$texto.="</li>";
			
			$pag=$obj_fun->encrypt('coordinacion_asignaturas_editar');
			$pag1=$obj_fun->encrypt('coordinacion_asignaturas_eliminar');
			$men='ELIMINAR';
			
			$i=1;
			$fondo=false;
			$fila=0;
	        $tot_ti=2;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$cod=$registro[0];
				$codenc=$obj_fun->encrypt($cod);
				$des=$registro[1];
				$des_are=$registro[3];
								
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:40%; text-align:left'>$des_are</div>
							 <div id='col1' style='width:5%'>$cod</div>
							 <div id='col2' style='width:45%; text-align:left'>$des</div>";
				$texto.="<div id='col3' style='width:3%'><a href='page.php?p=$pag&c=$codenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/modificar.png' width='20' height='20' title='Modificar registro'></a></div>
							 <div id='col4' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag1&quot;,&quot;$codenc&quot;)'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/eliminar.png' width='20' height='20' title='Eliminar registro'></a></div>";
				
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

	function coordinacion_asignaturas_formulario()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("coordinacion_asignaturas_formulario_guardar");
		$texto="
				<div id='encabezado'><h2>Crear Asignatura $ano</h2></div>
				<div id='formulario'>
					<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
						<input type='hidden' id='txtnue' name='txtnue' value='1'>
						<ul>
							<li>
								<label for='txtcod'>Código:</label>
								<input type='text' id='txtcod' name='txtcod' placeholder='00' title='Ej: 01' maxlength='2' pattern='[0-9]{2}' required autocomplete='off'/>
							</li>
							<li>
								<label for='txtdes'>Descripción en Español:</label>
								<input type='text' id='txtdes' name='txtdes' placeholder='Nombre de la asignatura' title='Nombre de la asignatura' maxlength='255' required/>
							</li>
							<li>
								<label for='txtdes_ing'>Descripción en Inglés:</label>
								<input type='text' id='txtdes_ing' name='txtdes_ing' placeholder='Nombre de la asignatura en Inglés' title='Nombre de la asignatura en Inglés' maxlength='255' autocomplete='off'/>
							</li>							
							<li>
								<label for='cbocoo'>Área:</label>";
								$obj_bd = new data();
								$obj_bd->bd_consultar("Select cod, des from m04t order by des");
								if ($obj_bd->numregistros > 0){
									$texto.="<select name='cbocoo' id='cbocoo' required/>";
									$texto.="<option value='' selected></option>";
									$i=1;
									while ($i<=$obj_bd->numregistros){
										$registro = $obj_bd->bd_extraer();
										$cod=$registro["cod"];		  
										$des=$registro["des"];

										$texto.="<option value='$cod'>$des</option>";
										
									    $i++;
									}
								}else{
									$texto.="<select name='cbocoo' id='cbocoo' disabled/>
												<option value='0' selected>No hay Áreas...</option>
									";
								}
					$texto.="	</select>
							</li>
							<li>
								<label for='chkagr_niv'>Agrupar por Nivel:</label>
								<input type='checkbox' id='chkagr_niv' name='chkagr_niv' value='1'><label for='chkagr_niv' id='lblchkagr_niv' title='Esto permite que un maestro pueda ingresar al mismo tiempo a dos grupos distintos del mismo nivel'><span></span></label>
							</li>
							<li>
								<label for='chkagr_con'>Agrupar en Condensado:</label>
								<input type='checkbox' id='chkagr_con' name='chkagr_con' value='1'><label for='chkagr_con' id='lblchkagr_con' title='Si se activa esta casilla, las asignaturas de las misma área se colocan en una sola columna con el nombre del área en los condensados'><span></span></label>
							</li>
							<li>
								<label for='chkdig_val'>Digitar Valoraciones:</label>
								<input type='checkbox' id='chkdig_val' name='chkdig_val' value='1' checked><label for='chkdig_val' id='lblchkdig_val' title='Permite Guardar Valoraciones en la Asignatura'><span></span></label>
							</li>
							<li><br></li>
							<li>
								<button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
							</li>
						</ul>
					</form>
				</div>		
		";
		return $texto;	
	}

	function coordinacion_asignaturas_formulario_guardar()
	{	
		$nue 		=trim($_POST['txtnue']);
		$cod 		=trim($_POST['txtcod']);
		$des 		=trim($_POST['txtdes']);
		$des_ing 		=trim($_POST['txtdes_ing']);
		$coo		=trim($_POST['cbocoo']);
		$agr_niv	=trim($_POST['chkagr_niv']);
		$agr_con	=trim($_POST['chkagr_con']);
		$dig_val	=trim($_POST['chkdig_val']);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m05t where (cod='$cod')");
		if ($obj_bd->numregistros > 0)
		{
			if($nue=="1"){
				$texto='ASIGNATURA. \\n \\n Este código ya existe';
			}else{
				
				$obj_bd2 	= new data();
				$condicion 	= "cod='$cod'";
				$valores	= "des='$des', cod_are='$coo', agr_niv='$agr_niv', agr_con='$agr_con', dig_val='$dig_val', des_ing='$des_ing'";
				$obj_bd2->bd_modificar_cond("m05t",$valores,$condicion);
					$texto='MODIFICACIÓN DE ASIGNATURA. \\n \\n La asignatura se ha modificado de forma satisfactoria';					
			}
		}
		else
		{	
			@session_start();
			$usu=$_SESSION['ced_pro'];
		
			date_default_timezone_set("America/Bogota");
			
			$fec=date('Y/m/d', time());
			$hor=date('H:i', time());

			$obj_bd 	= new data();
			$campos 	= "cod, des, cod_are, usu, fec, hor, agr_niv, agr_con, dig_val, des_ing";
			$valores	= "'$cod', '$des', '$coo', '$usu', '$fec', '$hor', '$agr_niv', '$agr_con', '$dig_val', '$des_ing'";
			$obj_bd->bd_insertar("m05t",$campos,$valores);

			$texto='CREACIÓN DE ASIGNATURA. \\n \\n La asignatura se ha agregado de forma satisfactoria';
			
		}
		
		$obj_fun= new functions();
		print "<script>alert('".$texto."')</script>";
		$pag='coordinacion_asignaturas';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
	}

	function coordinacion_asignaturas_editar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$codenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$cod=$obj_fun->decrypt($codenc);
		$pag=$obj_fun->encrypt("coordinacion_asignaturas_formulario_guardar");

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m05t where (cod='$cod')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$texto="
				<div id='encabezado'><h2>Modificar Asignatura $ano</h2></div>
				<div id='formulario'>
					<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
						<input type='hidden' id='txtnue' name='txtnue' value='0'>
						<ul>
							<li>
								<label for='txtcod'>Código:</label>
								<input type='text' id='txtcod' name='txtcod' placeholder='00' title='Ej: 01' maxlength='2' pattern='[0-9]{2}' value='{$r['cod']}' readonly/>
							</li>
							<li>
								<label for='txtdes'>Descripción en Español:</label>
								<input type='text' id='txtdes' name='txtdes' placeholder='Nombre de la asignatura' title='Nombre de la asignatura' maxlength='255' value='{$r['des']}' required/>
							</li>
							<li>
								<label for='txtdes_ing'>Descripción en Inglés:</label>
								<input type='text' id='txtdes_ing' name='txtdes_ing' placeholder='Nombre de la asignatura en Inglés' title='Nombre de la asignatura en Inglés' maxlength='255' value='{$r['des_ing']}' autocomplete='off'/>
							</li>							
							
							<li>
								<label for='cbocoo'>Área:</label>";
								$obj_bd = new data();
								$obj_bd->bd_consultar("Select cod, des from m04t order by des");
								if ($obj_bd->numregistros > 0){
									$texto.="<select name='cbocoo' id='cbocoo' required/>";
									$texto.="<option value='' selected></option>";
									$i=1;
									while ($i<=$obj_bd->numregistros){
										$registro = $obj_bd->bd_extraer();
										$cod=$registro["cod"];		  
										$des=$registro["des"];

										$texto.="<option value='$cod'";if($r['cod_are']==$cod){$texto.=" selected";}$texto.=">$des</option>";
										
									    $i++;
									}
								}else{
									$texto.="<select name='cbocoo' id='cbocoo' disabled/>
												<option value='0' selected>No hay Áreas...</option>
									";
								}
					$texto.="	</select>
							</li>
							<li>
								<label for='chkagr_niv'>Agrupar por Nivel:</label>
								<input type='checkbox' id='chkagr_niv' name='chkagr_niv' value='1'";if($r['agr_niv']=='1'){$texto.=" checked";}$texto.="><label for='chkagr_niv' id='lblchkagr_niv' title='Esto permite que un maestro pueda ingresar al mismo tiempo a dos grupos distintos del mismo nivel'><span></span></label>
							</li>
							<li>
								<label for='chkagr_con'>Agrupar en Condensado:</label>
								<input type='checkbox' id='chkagr_con' name='chkagr_con' value='1'";if($r['agr_con']=='1'){$texto.=" checked";}$texto.="><label for='chkagr_con' id='lblchkagr_con' title='Si se activa esta casilla, las asignaturas de las misma área se colocan en una sola columna con el nombre del área en los condensados'><span></span></label>
							</li>
							<li>
								<label for='chkdig_val'>Digitar Valoraciones:</label>
								<input type='checkbox' id='chkdig_val' name='chkdig_val' value='1'";if($r['dig_val']=='1'){$texto.=" checked";}$texto.="><label for='chkdig_val' id='lblchkdig_val' title='Permite Guardar Valoraciones en la Asignatura'><span></span></label>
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

	function coordinacion_asignaturas_eliminar()
	{
		$codenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$cod=$obj_fun->decrypt($codenc);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m05t where (cod='$cod')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$cod		=trim($r['cod']);
			$des		=trim($r['des']);
			$cod_are	=trim($r['cod_are']);
			$n_1		=trim($r['n_1']);
			$n0			=trim($r['n0']);
			$n1			=trim($r['n1']);
			$n2			=trim($r['n2']);
			$n3			=trim($r['n3']);
			$n4			=trim($r['n4']);
			$n5			=trim($r['n5']);
			$n6			=trim($r['n6']);
			$n7			=trim($r['n7']);
			$n8			=trim($r['n8']);
			$n9			=trim($r['n9']);
			$n10		=trim($r['n10']);
			$n11		=trim($r['n11']);
			$agr_niv	=trim($r['agr_niv']);
			$agr_con	=trim($r['agr_con']);
			$dig_val	=trim($r['dig_val']);
			$des_ing		=trim($r['des_ing']);

			@session_start();
			$usu=$_SESSION['ced_pro'];
		
			date_default_timezone_set("America/Bogota");
			
			$fec=date('Y/m/d', time());
			$hor=date('H:i', time());

		
			$obj_bd 	= new data();
			$campos 	= "cod, des, cod_are, usu, fec, hor, agr_niv, agr_con, dig_val, n_1, n0, n1, n2, n3, n4, n5, n6, n7, n8, n9, n10, n11, des_ing";
			$valores	= "'$cod', '$des', '$cod_are', '$usu', '$fec', '$hor', '$agr_niv', '$agr_con', '$dig_val', '$n_1', '$n0', '$n1', '$n2', '$n3', '$n4', '$n5', '$n6', '$n7', '$n8', '$n9', '$n10', '$n11', '$des_ing'";
			$obj_bd->bd_insertar("m05t_eli",$campos,$valores);

			$obj_bd 	= new data();
			$condicion 	= "cod='$cod'";
			$obj_bd->bd_eliminar("m05t",$condicion);

			$obj_fun= new functions();
			$texto='ELIMINACIÓN DE ASIGNATURA. \\n \\n La asignatura se ha eliminado de forma satisfactoria';
			$pag='coordinacion_asignaturas';
			print "<script>alert('".$texto."')</script>";
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
		}
	}
	function coordinacion_asignaturas_papelera()
	{
		@session_start();
		$tip=$_SESSION['tip'];
		$ano=$_SESSION['ano_lec'];
		
		if(isset($_REQUEST['l'])){$letra=$_REQUEST['l'];}
		$obj_fun= new functions();
		$texto.="<div id='encabezado_lista'><h2>Asignaturas Eliminadas $ano</h2></div>";
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd->bd_consultar("Select m05t_eli.cod, m05t_eli.des, m04t.cod, m04t.des from m05t_eli inner join m04t on m05t_eli.cod_are=m04t.cod order by m04t.des, m05t_eli.des");
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:40%'><h4>Área</h4></div>
						 <div id='col2' style='width:5%'><h4>Cod</h4></div>
						 <div id='col3' style='width:45%'><h4>Asignatura</h4></div>";
			$texto.="<div id='col4' style='width:3%'><img src='img/vista.png' width='20' height='20' title='Señale un registro para consultar'></div>
						 <div id='col5' style='width:3%'><img src='img/restaurar.png' width='20' height='20' title='Señale un registro para restaurar'></div>";
			
			$texto.="</li>";
			
			$pag=$obj_fun->encrypt('coordinacion_asignaturas_papelera_consultar');
			$pag1=$obj_fun->encrypt('coordinacion_asignaturas_papelera_restaurar');
			$men='RESTAURAR';
			
			$i=1;
			$fondo=false;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$cod=$registro[0];
				$codenc=$obj_fun->encrypt($cod);
				$des=$registro[1];
				$des_are=$registro[3];
								
				$texto.="<li>
							 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:40%; text-align:left'>$des_are</div>
							 <div id='col1' style='width:5%'>$cod</div>
							 <div id='col2' style='width:45%; text-align:left'>$des</div>";
				$texto.="<div id='col3' style='width:3%'><a href='page.php?p=$pag&c=$codenc'><img class='ocultar' src='img/vista.png' width='20' height='20' title='Consultar registro'></a></div>
							 <div id='col4' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag1&quot;,&quot;$codenc&quot;)'><img class='ocultar' src='img/restaurar.png' width='20' height='20' title='Restaurar registro'></a></div>";
				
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
	function coordinacion_asignaturas_papelera_consultar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$cedenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$ced=$obj_fun->decrypt($cedenc);
		$pag=$obj_fun->encrypt("coordinacion_asignaturas_papelera");

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m05t_eli where (cod=$ced)");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$texto="
				<div id='encabezado'><h2>Consultar Asignatura Eliminada $ano</h2></div>
				<div id='formulario'>
					<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
						<input type='hidden' id='txtnue' name='txtnue' value='0'>
						<ul>
							<li>
								<label for='txtcod'>Código:</label>
								<input type='text' id='txtcod' name='txtcod' placeholder='00' title='Ej: 01' maxlength='2' pattern='[0-9]{2}' value='{$r['cod']}' readonly/>
							</li>
							<li>
								<label for='txtdes'>Nombre:</label>
								<input type='text' id='txtdes' name='txtdes' placeholder='Nombre de la asignatura' title='Nombre de la asignatura' maxlength='255' value='{$r['des']}' readonly/>
							</li>
							<li>
								<label for='cbocoo'>Área:</label>";
								$obj_bd = new data();
								$obj_bd->bd_consultar("Select cod, des from m04t order by des");
								if ($obj_bd->numregistros > 0){
									$texto.="<select name='cbocoo' id='cbocoo' disabled/>";
									$texto.="<option value='' selected></option>";
									$i=1;
									while ($i<=$obj_bd->numregistros){
										$registro = $obj_bd->bd_extraer();
										$cod=$registro["cod"];		  
										$des=$registro["des"];

										$texto.="<option value='$cod'";if($r['cod_are']==$cod){$texto.=" selected";}$texto.=">$des</option>";
										
									    $i++;
									}
								}else{
									$texto.="<select name='cbocoo' id='cbocoo' disabled/>
												<option value='0' selected>No hay Áreas...</option>
									";
								}
					$texto.="	</select>
							</li>
							<li>
								<label for='txteli_por'>Eliminado Por:</label>
								<input type='text' id='txteli_por' name='txteli_por' value='{$r['usu']}' readonly/>
							</li>							
							<li>
								<label for='txtfec_eli'>Fecha Eliminado:</label>
								<input type='date' id='txtfec_eli' name='txtfec_eli' value='{$r['fec']}' readonly/>
							</li>							
							<li>
								<label for='txthor_eli'>Hora Eliminado:</label>
								<input type='text' id='txthor_eli' name='txthor_eli' value='{$r['hor']}' readonly/>
							</li>							
							<li><br></li>
							<li>
								<button type='submit' class='bot_for'>Regresar</button>
							</li>							
						</ul>
					</form>
				</div>		
			";
		}
		return $texto;	
	}
	function coordinacion_asignaturas_papelera_restaurar()
	{
		$codenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$cod=$obj_fun->decrypt($codenc);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m05t_eli where (cod='$cod')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$cod		=trim($r['cod']);
			$des		=trim($r['des']);
			$cod_are	=trim($r['cod_are']);
			$n_1		=trim($r['n_1']);
			$n0			=trim($r['n0']);
			$n1			=trim($r['n1']);
			$n2			=trim($r['n2']);
			$n3			=trim($r['n3']);
			$n4			=trim($r['n4']);
			$n5			=trim($r['n5']);
			$n6			=trim($r['n6']);
			$n7			=trim($r['n7']);
			$n8			=trim($r['n8']);
			$n9			=trim($r['n9']);
			$n10		=trim($r['n10']);
			$n11		=trim($r['n11']);
			$agr_niv	=trim($r['agr_niv']);
			$agr_con	=trim($r['agr_con']);
			$dig_val	=trim($r['dig_val']);
			$des_ing	=trim($r['des_ing']);

			@session_start();
			$usu=$_SESSION['ced_pro'];
		
			date_default_timezone_set("America/Bogota");
			
			$fec=date('Y/m/d', time());
			$hor=date('H:i', time());

		
			$obj_bd 	= new data();
			$campos 	= "cod, des, cod_are, usu, fec, hor, agr_niv, agr_con, dig_val, des_ing, n_1, n0, n1, n2, n3, n4, n5, n6, n7, n8, n9, n10, n11";
			$valores	= "'$cod', '$des', '$cod_are', '$usu', '$fec', '$hor', '$agr_niv', '$agr_con', '$dig_val', '$des_ing', '$n_1', '$n0', '$n1', '$n2', '$n3', '$n4', '$n5', '$n6', '$n7', '$n8', '$n9', '$n10', '$n11'";
			$obj_bd->bd_insertar("m05t",$campos,$valores);

			$obj_bd 	= new data();
			$condicion 	= "cod='$cod'";
			$obj_bd->bd_eliminar("m05t_eli",$condicion);

			$obj_fun= new functions();
			$texto='RESTAURAR ASIGNATURA. \\n \\n La asignatura se ha restaurado de forma satisfactoria';
			$pag='coordinacion_asignaturas_papelera';
			print "<script>alert('".$texto."')</script>";
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
		}
	}
	function coordinacion_asignaturas_intensidad(){
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$texto="<div id='encabezado_lista'><h2>Intensidad Horaria General $ano</h2></div>
				<div>";
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('coordinacion_asignaturas_intensidad_guardar');
		$tabla="m05t";
		$consulta="Select m05t.id, m04t.des, m05t.des";
		for($j=(-4);$j<=11;$j++){
			if($j>=0){
				$consulta.=", n".$j;
			}else{
				$consulta.=", n_".abs($j);
			}
		}
		$consulta.=" from (m05t inner join m04t on m05t.cod_are=m04t.cod) order by m04t.des, m05t.des";

		$obj_bd = new data();
		$obj_bd->bd_consultar($consulta);
		if ($obj_bd->numregistros > 0)
		{
			$texto.="
			<table class='styled-table'>
			  <thead>
				  <tr>
				  	<th>Área</th>
					<th>Asignatura</th>";
			$obj_bd1 = new data();
			$obj_bd1->bd_base_gen();
			$obj_bd1->bd_consultar("select * from m27t order by val");
			if ($obj_bd1->numregistros > 0)
			{
				$i=0;
				while($i<$obj_bd1->numregistros)
				{
					$registro1=$obj_bd1->bd_extraer();
					$texto.="
					<th title='{$registro1['des']}'>{$registro1['niv']}</th>";
					$i++;
				}
			}
			$texto.="</tr>
			  </thead>
			  <tbody>";
			 	$i=0;
				while($i<$obj_bd->numregistros)
				{
					$registro=$obj_bd->bd_extraer();			  
			$texto.="<tr>
			  		<td>{$registro[1]}</td>
			  		<td>{$registro[2]}</td>";
			  		$encriptar="0";
					for($k=-4;$k<=11;$k++){
						if($k>=0){
							$campo="n".$k;
						}else{
							$campo="n_".abs($k);
						}
						$texto.="<td contenteditable='true' onBlur='saveToDatabase(&quot;$pag&quot;,this,&quot;$tabla&quot;,&quot;$campo&quot;,&quot;$registro[0]&quot;,&quot;$encriptar&quot;)' >{$registro[($k+7)]}</td>";		  
					}
			$texto.="</tr>";
					$i++;	
				}
				
	$texto.="</tbody>
			</table>
			</div>";
		}
		return $texto;
	}

	function coordinacion_asignaturas_intensidad_guardar(){
		$obj_fun= new functions();
		$obj_bd = new data();
		$condicion="id=".$_POST['id'];
		if($_POST["encriptar"]=="1"){
			$valores=$_POST["campo"] . " = '".$obj_fun->encrypt($_POST["valor"])."'";
		}else{
			$valores=$_POST["campo"] . " = '".$_POST["valor"]."'";	
		}
		$obj_bd->bd_modificar_cond($_POST["tabla"],$valores,$condicion);		
	}

	function coordinacion_proyectos()
	{
		@session_start();
		$tip=$_SESSION['tip'];
		$ano=$_SESSION['ano_lec'];

		if(isset($_REQUEST['l'])){$letra=$_REQUEST['l'];}
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('coordinacion_proyectos');
		$pag1=$obj_fun->encrypt('coordinacion_proyectos_formulario');
		$texto="<div id='superior_lista'>";
		$texto.="<div id='superior_lista_boton1'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag1&quot;)'><i class='fa fa-plus fa-fw'></i> Crear</button></div>";
		
		$texto.="</div>
				 <div id='encabezado_lista'><h2>Proyectos Creados $ano</h2></div>";
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd->bd_consultar("Select m06t.cod, m06t.des, m04t.des  from m06t inner join m04t on m06t.cod_are=m04t.cod order by m06t.cod");
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col2' style='width:5%'><h4>Cod</h4></div>
						 <div id='col3' style='width:45%'><h4>Proyecto</h4></div>
						 <div id='col1' style='width:40%'><h4>Área</h4></div>";

			$texto.="<div id='col4' style='width:3%'><img src='img/modificar.png' width='20' height='20' title='Señale un registro para modificar'></div>
						 <div id='col5' style='width:3%'><img src='img/eliminar.png' width='20' height='20' title='Señale un registro para Eliminar'></div>";
			
			$texto.="</li>";
			
			$pag=$obj_fun->encrypt('coordinacion_proyectos_editar');
			$pag1=$obj_fun->encrypt('coordinacion_proyectos_eliminar');
			$men='ELIMINAR';
			
			$i=1;
			$fondo=false;
			$fila=0;
	        $tot_ti=2;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$cod=$registro[0];
				$codenc=$obj_fun->encrypt($cod);
				$des=$registro[1];
				$des_are=$registro[2];
				
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:5%'>$cod</div>
							 <div id='col2' style='width:45%; text-align:left'>$des</div>
							 <div id='col3' style='width:40%; text-align:left'>$des_are</div>";
				$texto.="<div id='col4' style='width:3%'><a href='page.php?p=$pag&c=$codenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/modificar.png' width='20' height='20' title='Modificar registro'></a></div>
							 <div id='col5' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag1&quot;,&quot;$codenc&quot;)'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/eliminar.png' width='20' height='20' title='Eliminar registro'></a></div>";
				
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

	function coordinacion_proyectos_formulario()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("coordinacion_proyectos_formulario_guardar");
		$texto="
				<div id='encabezado'><h2>Crear Proyecto $ano</h2></div>
				<div id='formulario'>
					<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
						<input type='hidden' id='txtnue' name='txtnue' value='1'>
						<ul>
							<li>
								<label for='txtcod'>Código:</label>
								<input type='text' id='txtcod' name='txtcod' placeholder='00' title='Ej: 01' maxlength='2' pattern='[0-9]{2}' required autocomplete='off'/>
							</li>
							<li>
								<label for='txtdes'>Nombre:</label>
								<input type='text' id='txtdes' name='txtdes' placeholder='Nombre del proyecto' title='Nombre del proyecto' maxlength='255' required autocomplete='off'/>
							</li>
							<li>
								<label for='cbocoo'>Área:</label>";
								$obj_bd = new data();
								$obj_bd->bd_consultar("Select cod, des from m04t order by des");
								if ($obj_bd->numregistros > 0){
									$texto.="<select name='cbocoo' id='cbocoo' required/>";
									$texto.="<option value='' selected></option>";
									$i=1;
									while ($i<=$obj_bd->numregistros){
										$registro = $obj_bd->bd_extraer();
										$cod=$registro["cod"];		  
										$des=$registro["des"];

										$texto.="<option value='$cod'>$des</option>";
										
									    $i++;
									}
								}else{
									$texto.="<select name='cbocoo' id='cbocoo' disabled/>
												<option value='0' selected>No hay Áreas...</option>
									";
								}
					$texto.="	</select>
							</li>
							<li><br></li>
							<li>
								<button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
							</li>
						</ul>
					</form>
				</div>		
		";
		return $texto;	
	}

	function coordinacion_proyectos_formulario_guardar()
	{	
		$nue 		=trim($_POST['txtnue']);
		$cod 		=trim($_POST['txtcod']);
		$des 		=trim($_POST['txtdes']);
		$coo		=trim($_POST['cbocoo']);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m06t where (cod='$cod')");
		if ($obj_bd->numregistros > 0)
		{
			if($nue=="1"){
				$texto='PROYECTO. \\n \\n Este código ya existe';
			}else{
				
				$obj_bd2 	= new data();
				$condicion 	= "cod='$cod'";
				$valores	= "des='$des', cod_are='$coo'";
				$obj_bd2->bd_modificar_cond("m06t",$valores,$condicion);
					$texto='MODIFICACIÓN DE PROYECTO. \\n \\n El proyecto se ha modificado de forma satisfactoria';					
			}
		}
		else
		{	
			@session_start();
			$usu=$_SESSION['ced_pro'];
		
			date_default_timezone_set("America/Bogota");
			
			$fec=date('Y/m/d', time());
			$hor=date('H:i', time());

			$obj_bd 	= new data();
			$campos 	= "cod, des, cod_are, usu, fec, hor"; 
			$valores	= "'$cod', '$des', '$coo', '$usu', '$fec', '$hor'";
			$obj_bd->bd_insertar("m06t",$campos,$valores);

			$texto='CREACIÓN DE PROYECTO. \\n \\n El proyecto se ha agregado de forma satisfactoria';
			
		}
		
		$obj_fun= new functions();
		print "<script>alert('".$texto."')</script>";
		$pag='coordinacion_proyectos';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
	}

	function coordinacion_proyectos_editar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$codenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$cod=$obj_fun->decrypt($codenc);
		$pag=$obj_fun->encrypt("coordinacion_proyectos_formulario_guardar");

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m06t where (cod='$cod')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$texto="
				<div id='encabezado'><h2>Modificar Proyecto $ano</h2></div>
				<div id='formulario'>
					<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
						<input type='hidden' id='txtnue' name='txtnue' value='0'>
						<ul>
							<li>
								<label for='txtcod'>Código:</label>
								<input type='text' id='txtcod' name='txtcod' placeholder='00' title='Ej: 01' maxlength='2' pattern='[0-9]{2}' value='{$r['cod']}' readonly/>
							</li>
							<li>
								<label for='txtdes'>Nombre:</label>
								<input type='text' id='txtdes' name='txtdes' placeholder='Nombre del área' title='Nombre del área' maxlength='255' value='{$r['des']}' required autocomplete='off'/>
							</li>
							<li>
								<label for='cbocoo'>Área:</label>";
								$obj_bd = new data();
								$obj_bd->bd_consultar("Select cod, des from m04t order by des");
								if ($obj_bd->numregistros > 0){
									$texto.="<select name='cbocoo' id='cbocoo' required/>";
									$texto.="<option value='' selected></option>";
									$i=1;
									while ($i<=$obj_bd->numregistros){
										$registro = $obj_bd->bd_extraer();
										$cod=$registro["cod"];		  
										$des=$registro["des"];

										$texto.="<option value='$cod'";if($r['cod_are']==$cod){$texto.=" selected";}$texto.=">$des</option>";
										
									    $i++;
									}
								}else{
									$texto.="<select name='cbocoo' id='cbocoo' disabled/>
												<option value='0' selected>No hay Áreas...</option>
									";
								}
					$texto.="	</select>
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

	function coordinacion_proyectos_eliminar()
	{
		$codenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$cod=$obj_fun->decrypt($codenc);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m06t where (cod='$cod')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$cod		=trim($r['cod']);
			$des		=trim($r['des']);
			$cod_are	=trim($r['cod_are']);

			@session_start();
			$usu=$_SESSION['ced_pro'];
		
			date_default_timezone_set("America/Bogota");
			
			$fec=date('Y/m/d', time());
			$hor=date('H:i', time());

		
			$obj_bd 	= new data();
			$campos 	= "cod, des, cod_are, usu, fec, hor";
			$valores	= "'$cod', '$des', '$cod_are', '$usu', '$fec', '$hor'";
			$obj_bd->bd_insertar("m06t_eli",$campos,$valores);

			$obj_bd 	= new data();
			$condicion 	= "cod='$cod'";
			$obj_bd->bd_eliminar("m06t",$condicion);

			$obj_fun= new functions();
			$texto='ELIMINACIÓN DE PROYECTO. \\n \\n El proyecto se ha eliminado de forma satisfactoria';
			$pag='coordinacion_proyectos';
			print "<script>alert('".$texto."')</script>";
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
		}
	}	

	function coordinacion_boletines($portal)
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$cedula=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());
		
		$per_act=$this->buscar_periodo();
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt($portal.'_boletines_estudiante');
		$pag1=$obj_fun->encrypt($portal.'_boletines_grupo');

		$texto="
		<div id='encabezado'><h2>Consulta de Boletines / Valoraciones $ano</h2></div>
		<form name='frmgru_asi' action='' method='post' enctype='multipart/form-data'>
			<input name='txtdoc_uid' type='hidden' value='$cedula'/>
			<input name='txtcon' type='hidden' value='0'/>
			<input type='hidden' name='txtfec' id='txtfec' value='$fec'>
			<div id='formulario'>
			  <ul>
			  	<li>
				  <label for='cboperiodo'>Período:</label>
				  	<select name='cboperiodo' id='cboperiodo'>";
						for($i=1;$i<=$per_act;$i++){
							$texto.="<option value='".$i."'";if($i==$per_act){$texto.=" selected";}$texto.=">".$i."° período</option>";	
						}
					$texto.="
					</select>						
				</li>
				<li>
					<label for='cbogrupos'>Grupo:</label><input type='hidden' id='chkree' name='chkree' value='1'>";
				$obj_bd = new data ();
				$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");				
				if ($obj_bd->numregistros > 0){		
					$texto.="<select name='cbogrupos' id='cbogrupos' onChange='cargaContenido(this.id,&quot;$cedula&quot;)'>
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
					<li><br></li>";
		$texto.="</ul>
			</div>			
		    <button type='button' class='bot_for' id='citar' onclick='validar_per_gru(&quot;$pag&quot;)'><i class='fa fa-print fa-fw'></i>Generar Individual</button>
		    <button type='button' class='bot_for' id='citar' onclick='validar_per_gru(&quot;$pag1&quot;)'><i class='fa fa-print fa-fw'></i>Generar Grupal</button>			
		</form>";		
		return $texto;			   
	}

	function coordinacion_boletines_estudiante($portal){
		@session_start();
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		$ano=$_SESSION['ano_lec'];

		$per_act=$this->buscar_periodo();
		if($_REQUEST["cp"]){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$per=$var_cp[0];
			$gru=$var_cp[1];
		}else{
			$per=$_REQUEST['per'];
			$gru=$_REQUEST['g'];			
		}
		
		$obj_fun= new functions();

		$perenc=$obj_fun->encrypt($per);		

		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());
			
		$texto .= "
		<div id='encabezado'><h2>Consulta de Boletines / Valoraciones $ano</h2></div>
		<div id='formulario'>
			<ul>
				<li>
					<label for='txtper2'>Período</label>
					<input type='text' id='txtper2' value='$per' name='txtper2' required disabled='disabled'/>
				</li>			
				<li>
					<label for='txtgru2'>Grupo</label>
					<input type='text' id='txtgru2' value='$gru' name='txtgru2' required disabled='disabled'/>
				</li>			
			</ul>
		</div>";

		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data ();
		$obj_bd->bd_consultar("Select m10t.cod_est, m10t.ape_est, m10t.nom_est from (m10t INNER JOIN v16t_".$per." ON m10t.cod_est=v16t_".$per.".cod_est) where (v16t_".$per.".gru='$gru') and (m10t.mat='1') and (v16t_1.val_not!=0) GROUP BY cod_est, ape_est, nom_est order by ape_est, nom_est");
		if ($obj_bd->numregistros==0)
		{
			$obj_bd->bd_consultar("Select m10t.cod_est, m10t.ape_est, m10t.nom_est from m10t where (gru='$gru') and (m10t.mat='1') order by ape_est, nom_est");			
		}
		if ($obj_bd->numregistros>0)
		{
			$texto.="<li>
						<div id='col1' style='width:3%'><h4>N°</h4></div>
						<div id='col2' style='width:6%'><h4>Cod</h4></div>
						<div id='col3' style='width:35%'><h4>Apellidos</h4></div>
						<div id='col4' style='width:35%'><h4>Nombres</h4></div>
						<div id='col5' style='width:3%'><img src='img/listados.png' width='20' height='20' title='Señale un registro para Boletín'></div>
						<div id='col6' style='width:3%'><img src='img/autoriza.png' width='20' height='20' title='Señale un registro para Valoraciones'></div>
						<div id='col7' style='width:10%'><h4>Estado</h4></div>
					</li>";
			
			$pag=$obj_fun->encrypt($portal.'_boletines_estudiante_generar');
			$pag1=$obj_fun->encrypt($portal.'_boletines_estudiante_valoraciones');
			$men='';
			
			$i=1;
			$fondo=false;
			$fila=0;
			$tot_ti=2;
			while ($i<=$obj_bd->numregistros){
				$registro = $obj_bd->bd_extraer();
				$cod=$registro[0];
				$codenc=$obj_fun->encrypt($cod);
				$ape_est=$registro['ape_est'];
				$nom_est=$registro['nom_est'];
				$est=$registro['can'];
				switch ($est){
					case 0:
						$estado="";
						break;
					case 1:
						$estado="Retirado";
						break;
				}
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							<div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							<div id='col1' style='width:3%'>$i</div>
							<div id='col2' style='width:6%'>$cod</div>
							<div id='col3' style='width:35%; text-align:left'>$ape_est</div>
							<div id='col4' style='width:35%; text-align:left'>$nom_est</div>
							<div id='col5' style='width:3%'><a href='page.php?p=$pag&c=$codenc&cp=$perenc&g=$gru'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/listados.png' width='20' height='20' title='Boletín'></a></div>
							<div id='col6' style='width:3%'><a href='page.php?p=$pag1&c=$codenc&cp=$perenc'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/autoriza.png' width='20' height='20' title='Valoraciones'></a></div>
							<div id='col7' style='width:10%; text-align:left'>$estado</div>
							</div>";
				$texto.="</li>";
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

	function coordinacion_boletines_estudiante_generar($portal)
	{
		$obj_fun= new functions();
		$codenc=$_REQUEST['c'];
		$perenc=$_REQUEST['cp'];
		$gra=$_REQUEST['g'];

		$per=$obj_fun->decrypt($perenc);
		$graenc=$obj_fun->encrypt($gra);

		$cp=$per.";".$gra.";";
		
		$pag=$obj_fun->encrypt($portal.'_boletines_estudiante');
		$texto= "<script>window.location='pdf_".$_SESSION['ie']."/inf_bol.php?c=$codenc&p=$perenc&g=$graenc&t=0'</script>";
		return $texto;
	}

	function coordinacion_boletines_grupo($portal)
	{
		$obj_fun= new functions();
		if($_REQUEST["cp"]){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$per=$var_cp[0];
			$gru=$var_cp[1];
		}

		$perenc=$obj_fun->encrypt($per);
		$graenc=$obj_fun->encrypt($gru);
		$codenc="";

		$pag=$obj_fun->encrypt($portal.'_boletines');
		$texto= "<script>window.location='pdf_".$_SESSION['ie']."/inf_bol.php?c=$codenc&p=$perenc&g=$graenc&t=1'</script>";
		return $texto;
	}

	function coordinacion_boletines_estudiante_valoraciones($portal){
		$obj_fun= new functions();
		$codenc=$_REQUEST["c"];
		$perenc=$_REQUEST["cp"];
		$per=$obj_fun->decrypt($_REQUEST["cp"]);
		$cod=$obj_fun->decrypt($_REQUEST["c"]);

		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());
		@session_start();
		
		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd2 = new data();

		$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est, gru from m10t where (cod_est='$cod') LIMIT 1");
		if ($obj_bd->numregistros>0)
		{
			$r = $obj_bd->bd_extraer();
			$gru = $r['gru'];
			$nom =  $r['cod_est']." - ". $r['ape_est']." ". $r['nom_est'];
		
			$texto="<div id='encabezado' style='padding: 0px;'>
					  <h2 style='display: inline-block; width:63%;'>VALORACIONES : ".$nom."</h2>
					  <h2 style='display: inline-block; width:10%;'>GRADO: ".$gru ."</h2>
					  <h2 style='display: inline-block; width:10%;'>PERIODO: ".$per."°</h2>
					  <h2 style='display: inline-block; width:15%;'>AÑO LECTIVO: ".$_SESSION['ano_lec']."</h2>
					</div>";

			$texto.="<div id='asignaturas_estudiante'>
						<ul><li><br></li></ul>
						<ul class='dat_val_asignatura'>
							<li>
								<div class='col_val_asignatura' style='width: 30%;'>Desempeños:</div>
								<div class='col_val_asignatura dat_val_asignatura_des_baj' style='width: 10%;'>Bajo</div>
						  		<div class='col_val_asignatura dat_val_asignatura_des_bas' style='width: 10%;'>Básico</div>
						  		<div class='col_val_asignatura dat_val_asignatura_des_alt' style='width: 10%;'>Alto</div>
						  		<div class='col_val_asignatura dat_val_asignatura_des_sup' style='width: 10%;'>Superior</div>
					  		</li>
					  	</ul>
					  	<ul>";				
			
			$obj_bd1->bd_consultar("SELECT cod_asi, m05t.des FROM (v01t INNER JOIN m05t ON v01t.cod_asi=m05t.cod) WHERE (gru='$gru') and (est='1') GROUP BY cod_asi, m05t.des ORDER BY m05t.des");
			if ($obj_bd1->numregistros > 0)
			{
				$i=1;
				while ($i<=$obj_bd1->numregistros){
					$r1 = $obj_bd1->bd_extraer();
					$cod_asi=$obj_fun->encrypt($r1[0]);
					$nom_asi=$r1[1];

					$mat_fec="";
					$mat_fec=array();
					$mat_des="";
					$mat_des=array();
					$mat_val="";
					$mat_val=array();

					$obj_bd->bd_consultar("SELECT fec, v05t.des, val_not FROM (v10t_".$per." INNER JOIN v05t ON v10t_".$per.".id_not=v05t.id) WHERE (cod_est='".$cod."') and (v10t_".$per.".cod_asi='{$r1[0]}') ORDER BY fec");
					if ($obj_bd->numregistros > 0)
					{
						$j=1;
					 	$can_not=0;
					 	$acu=0;
						while($j<=$obj_bd->numregistros)
						{
							$r=$obj_bd->bd_extraer();
							$mat_fec[]=$r[0];
							$mat_des[]=$r[1];
							$mat_val[]=$r[2];
							$can_not++;
							$acu+=$r[2];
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
							$texto.="	<div style='width: 20%; text-align: right; display: inline-block;'>Promedio parcial</div>
										<div class='$clase_not' style='width: 5%; display: inline-block;'>$acu</div>";
						}
						$texto.="	</div>";
						$texto.="	<div id='cont_val_asignatura_".$i."' class='cont_val_asignatura'>
								 		<div id='val_asignatura_".$i."' class='val_asignatura'>
											<ul class='enc_val_asignatura'>
												<li style='border: none;'>
													<div class='col_val_asignatura' style='width: 50%;'>Maestro</div>
													<div class='col_val_asignatura' style='width: 45%;'>Correo Electrónico</div>
												</li>
											</ul>
								  			<ul class='dat_val_asignatura'>";
						$obj_bd2->bd_consultar("Select m02t.nom_pro, m02t.ape_pro, m02t.cor_pro from (v01t INNER JOIN m02t ON v01t.ced_pro=m02t.ced_pro) where (cod_asi='{$r1[0]}') and (gru='$gru') and (est='1')");
						if ($obj_bd2->numregistros > 0)
						{
							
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
						}
						$texto.="			</ul>
											<ul class='enc_val_asignatura'>
												<li style='border: none;'>
													<div class='col_val_asignatura' style='width: 10%;'>Fecha</div>
													<div class='col_val_asignatura' style='width: 75%;'>Descripción</div>
													<div class='col_val_asignatura' style='width: 9%; text-align: right;'>Valoración</div>
												</li>
											</ul>
								  			<ul class='dat_val_asignatura'>";
						for($k=0;$k<count($mat_fec);$k++){ 	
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
								</li>";
					}else{
						$texto.="<li>
									<div id='enc_asignatura_".$i."' class='enc_asignatura'>
										<div style='width: 3%; display: inline-block;'></div><div style='width: 96%; display: inline-block;'>$nom_asi</div>
									</div>";
					}
					$texto.="	</li>";
					$i++;
				}
			}
			$texto.="	</ul>
					</div>";		
		}
		
		return $texto;
	}
	
	function coordinacion_cierre()
	{
		@session_start();
		$cedula=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());
		if(isset($_REQUEST["cp"])){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$per=$var_cp[0];
		}else{
			$per=$this->buscar_periodo();
		}
		$per_act=$this->buscar_periodo();
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('coordinacion_cierre_periodo');
		$pag1=$obj_fun->encrypt('coordinacion_cierre');
		$pag2=$obj_fun->encrypt('coordinacion_abrir_periodo');

		$men="Verifique el período. ¿Desea realizar el cierre?";
		$men2="Confirmar. ¿Desea eliminar el cierre y reabrir el período?";
		$obj_bd3 = new data ();
		$obj_bd3->bd_consultar("SELECT * FROM m08t WHERE (per='$per')");
		if ($obj_bd3->numregistros > 0){
			$rea_cie="1";
		}else{
			if($coo=="1"){
				$rea_cie="1";
			}
		}
		$texto="
		<div id='encabezado'><h2>Cierre de Períodos</h2></div>
		<form name='frmgru_asi' action='' method='post' enctype='multipart/form-data'>
			<input name='txtdoc_uid' type='hidden' value='$cedula'/>
			<input name='txtcon' type='hidden' value='0'/>
			<input type='hidden' name='txtfec' id='txtfec' value='$fec'>
			<div id='formulario'>
			  <ul>
			  	<li>
				  <label for='cboperiodo'>Período:</label>
				  	<select name='cboperiodo' id='cboperiodo' onChange='validar_per(&quot;$pag1&quot;)'>";
						for($i=1;$i<=$per_act;$i++){
							$texto.="<option value='".$i."'";if($i==$per){$texto.=" selected";}$texto.=">".$i."° período</option>";	
						}
						if($per_act==4){
							if($per==5){
									$texto.="<option value='5' selected>Final</option>";
							}else{
								//$rea_cie="";
								
								if($rea_cie=="1"){
									$texto.="<option value='5'>Final</option>";	
								}								
							}
						}
					$texto.="
					</select>";
				if ($obj_bd3->numregistros == 0){
					$texto.="
					
						<button type='button' class='bot_for' id='citar' onclick='validar_per(&quot;$pag&quot;,&quot;&quot;,&quot;$men&quot;)'><i class='fa fa-print fa-fw'></i>Cerrar Periodo</button>
					</li>
					<li><br></li>
					";
				}else{
					$texto.="
					
						<button type='button' class='bot_for' id='citar' onclick='validar_per(&quot;$pag2&quot;,&quot;&quot;,&quot;$men2&quot;)'><i class='fa fa-print fa-fw'></i>Reabrir Periodo</button>
					</li>
					<li><br></li>
					";
				}
		$texto.="</ul>
			</div>			
		    			
		</form>";
		$obj_bd2 = new data();
		$obj_bd2->bd_consultar("SELECT * FROM m08t WHERE (per='$per')");
		if ($obj_bd2->numregistros > 0)
		{	
			$obj_bd = new data();
			$obj_bd->bd_consultar("Select niv, gru from m03t order by niv, gru");
			if ($obj_bd->numregistros > 0)
			{
				$texto.="
				<div id='encabezado'><h2>Grupos Cerrados</h2></div>
				<div id='listado'>
					<ul>
						<li>
							<div id='col1' style='width:35%'><h4>Grupo</h4></div>
							<div id='col2' style='width:30%'><h4>ASIGNATURAS</h4></div>
							<div id='col3' style='width:30%'><h4>&Aacute;REAS</h4></div>
						</li>";			
				$i=1;
				$fondo=false;
				while ($i<=$obj_bd->numregistros)
				{
					$registro = $obj_bd->bd_extraer();		  
					$gru=$registro["gru"];
					$rea_cie="";

					$obj_bd3 = new data ();
					$obj_bd3->bd_consultar("SELECT * FROM m08t WHERE (per='$per') and (gru='$gru')");
					if ($obj_bd3->numregistros > 0){
						$registro3 = $obj_bd3->bd_extraer();
						$rea_cie_asi=$registro3["rea_cie_asi"];
						$rea_cie_are=$registro3["rea_cie_are"];
					}
					$pag=$obj_fun->encrypt('coordinacion_cierre_reversar_asignaturas');
					$pag1=$obj_fun->encrypt('coordinacion_cierre_reversar_areas');
					$texto.="<li>
								<div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.="";if(($rea_cie_asi!="1")||($rea_cie_are!="1")){$texto.=" style='background:#FFFF97;'";}$texto.=">
								<div id='col1' style='width:35%'>$gru</div>
								<div id='col2' style='width:30%; text-align:left'>";if($rea_cie_asi=="1"){$texto.="CERRADO <a href='page.php?p=$pag&g=$gru&per=$per' Title='Abrir Grupo'><i class='fa fa-undo fa-fw'></i></a>";}else{$texto.="SIN CERRAR";}$texto.="</div>
								<div id='col3' style='width:30%; text-align:left'>";if($rea_cie_are=="1"){$texto.="CERRADO <a href='page.php?p=$pag1&g=$gru&per=$per' Title='Abrir Grupo'><i class='fa fa-undo fa-fw'></i></a>";}else{$texto.="SIN CERRAR";}$texto.="</div>
								</div>
							 </li>";
					$i++;
					$fondo=!$fondo;
				}
				$texto.="	
				</ul>	
			</div>";
			}
		}
				
		return $texto;			   
	}

	function coordinacion_cierre_periodo(){
		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());

		@session_start();
		$ced =$_SESSION['ced_pro'];

		if($_REQUEST["cp"]){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$per=$var_cp[0];
		}else{
			$per=$_REQUEST['per'];
		}
		
		$obj_fun= new functions();

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select niv, gru from m03t order by niv, gru");
		if ($obj_bd->numregistros > 0)
		{
			$i=0;

			while($i<$obj_bd->numregistros){
				$registro = $obj_bd->bd_extraer();
				$gru = $registro['gru'];

				$obj_bd3 = new data ();
				$obj_bd3->bd_consultar("SELECT * FROM m08t WHERE (per='$per') and (gru='$gru')");
				if ($obj_bd3->numregistros == 0){

					$obj_bd1 = new data();
					$campos = "per, gru, fec_cie, hor_cie, rea_cie_are, rea_cie_asi";
					if($per!=5){
						$valores = "'$per','$gru','$fec','$hor','',''";
					}else{
						$valores = "'$per','$gru','$fec','$hor','',''";
					}
					$obj_bd1->bd_insertar('m08t',$campos,$valores);	
				}
				$i++;
			}
		}

		$pag=$obj_fun->encrypt('coordinacion_cierre');
		$texto= "<script>window.location='page.php?p=$pag&cp={$_REQUEST["cp"]}'</script>";
		return $texto;
	}

	function coordinacion_abrir_periodo(){
		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());

		@session_start();
		$ced =$_SESSION['ced_pro'];

		if($_REQUEST["cp"]){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$per=$var_cp[0];
		}else{
			$per=$_REQUEST['per'];
		}
		
		$obj_fun= new functions();

		$obj_bd1 = new data();
		$condicion = "per='$per'";
		$obj_bd1->bd_eliminar_cond('m08t',$condicion);	

		$pag=$obj_fun->encrypt('coordinacion_cierre');
		$texto= "<script>window.location='page.php?p=$pag&cp={$_REQUEST["cp"]}'</script>";
		return $texto;
	}

	function coordinacion_cierre_reversar_areas(){
		$obj_fun= new functions();
		$gru=$_REQUEST['g'];
		$per=$_REQUEST['per'];

		$obj_bd = new data ();
		$valores="rea_cie_are=''";
		$condicion="(per='$per') and (gru='$gru')";
		$obj_bd->bd_modificar_cond('m08t',$valores,$condicion);

		$condicion="(gru='$gru')";
		$obj_bd->bd_eliminar_cond('v29t_'.$per,$condicion);

		$condicion="(gru='$gru')";
		$obj_bd->bd_eliminar_cond('v17t_'.$per,$condicion);

		$valores="rea_cie_are=''";
		$condicion="(per='5') and (gru='$gru')";
		$obj_bd->bd_modificar_cond('m08t',$valores,$condicion);

		$condicion="(gru='$gru')";
		$obj_bd->bd_eliminar_cond('v29t_5',$condicion);

		$condicion="(gru='$gru')";
		$obj_bd->bd_eliminar_cond('v17t_5',$condicion);

		$pag=$obj_fun->encrypt('coordinacion_cierre');
		$texto= "<script>window.location='page.php?p=$pag'</script>";
		return $texto;
	}

	function coordinacion_cierre_reversar_asignaturas(){
		$obj_fun= new functions();
		$gru=$_REQUEST['g'];
		$per=$_REQUEST['per'];

		$obj_bd = new data ();
		$valores="rea_cie_asi='', rea_cie_are=''";
		$condicion="(per='$per') and (gru='$gru')";
		$obj_bd->bd_modificar_cond('m08t',$valores,$condicion);

		$condicion="(gru='$gru')";
		$obj_bd->bd_eliminar_cond('v29t_'.$per,$condicion);

		$condicion="(gru='$gru')";
		$obj_bd->bd_eliminar_cond('v16t_'.$per,$condicion);

		$condicion="(gru='$gru')";
		$obj_bd->bd_eliminar_cond('v17t_'.$per,$condicion);

		$valores="rea_cie_asi='', rea_cie_are=''";
		$condicion="(per='5') and (gru='$gru')";
		$obj_bd->bd_modificar_cond('m08t',$valores,$condicion);

		$condicion="(gru='$gru')";
		$obj_bd->bd_eliminar_cond('v29t_5',$condicion);

		$condicion="(gru='$gru')";
		$obj_bd->bd_eliminar_cond('v16t_5',$condicion);

		$condicion="(gru='$gru')";
		$obj_bd->bd_eliminar_cond('v17t_5',$condicion);


		$pag=$obj_fun->encrypt('coordinacion_cierre');
		$texto= "<script>window.location='page.php?p=$pag'</script>";
		return $texto;
	}

	function coordinacion_crear_ano(){
		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
		$ano=date('Y', time());
		$nue_ano=$ano+1;

		$obj_fun= new functions();
		$pag1=$obj_fun->encrypt('coordinacion_crear_ano_generar');

		$obj_bd = new data();
		$obj_bd->bd_base($this->bdatos_pacad.$nue_ano);
		$obj_bd->bd_consultar("Select * from m01t");
		if ($obj_bd->numregistros == 0){ 		
			$mensaje="Nuevo Año \\n\\n ¿Desea Crear el Nuevo Año? \\n\\n Recuerde que antes de crear el nuevo año debe revisar todos los grupos en la comisión de evaluación después de las recuperaciones.";
		}else{
			$mensaje="Nuevo Año \\n\\n El nuevo año ya ha sido creado, ¿Desea sobre escribir los datos? \\n\\n Recuerde que antes de crear el nuevo año debe revisar todos los grupos en la comisión de evaluación después de las recuperaciones.";
		}
		$texto="<div id='superior_lista'>";
		$texto.="<div id='superior_lista_boton1'>
					<button type='button' id='btncrear' class='bot_for' onclick='abrir_enlace(&quot;$pag1&quot;,&quot;$mensaje&quot;, this.id)'><i class='fa fa-plus fa-fw'></i> Crear Nuevo Año</button></div>";
		$texto.="</div>
				</div>";
		return $texto;
	}

	function coordinacion_crear_ano_generar(){
		@session_start();
		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());

		$ano=$_SESSION['ano_lec'];
		$nue_ano=$ano+1;

		$base_actual=$this->bdatos_pacad.$ano.$_SESSION['ie'];
		$base_nueva=$this->bdatos_pacad.$nue_ano.$_SESSION['ie'];

		$obj_fun= new functions();

		$obj_bd_actual = new data();
		$obj_bd_actual2 = new data();
		$obj_bd_nueva = new data();
		$obj_bd_nueva->bd_base_sola($base_nueva);
		$obj_bd_nueva2 = new data();
		$obj_bd_nueva2->bd_base_sola($base_nueva);
		$obj_bd_gen = new data();
		$obj_bd_gen->bd_base_gen();

		$obj_bd_nueva->bd_consultar("truncate m01t_eda_ins","no");
		$obj_bd_nueva->bd_consultar("insert into ".$base_nueva.".m01t_eda_ins select * from ".$base_actual.".m01t_eda_ins","no");
		
		for($i=1;$i<=6;$i++){
			$obj_bd_nueva->bd_consultar("truncate m0".$i."t","no");
			$obj_bd_nueva->bd_consultar("insert into ".$base_nueva.".m0".$i."t select * from ".$base_actual.".m0".$i."t","no");

			$obj_bd_nueva->bd_consultar("truncate m0".$i."t_eli");
			$obj_bd_nueva->bd_consultar("insert into ".$base_nueva.".m0".$i."t_eli select * from ".$base_actual.".m0".$i."t_eli","no");
		}
		//ojo que cosas que pasaron de m01t se deben vaciar
		//gen_fol_lib_val, pub_res_com
		$condicion="";
		$valores = "gen_fol_lib_val='', pub_res_com=''";
		$obj_bd_nueva->bd_modificar_cond("m01t",$valores,$condicion,"no");

		$i=9;
		$obj_bd_nueva->bd_consultar("truncate m0".$i."t","no");
		$obj_bd_nueva->bd_consultar("insert into ".$base_nueva.".m0".$i."t select * from ".$base_actual.".m0".$i."t","no");

		$obj_bd_nueva->bd_consultar("truncate m0".$i."t_eli","no");
		$obj_bd_nueva->bd_consultar("insert into ".$base_nueva.".m0".$i."t_eli select * from ".$base_actual.".m0".$i."t_eli","no");

		$obj_bd_nueva->bd_consultar("select cod_est from m10t where nue='' order by id","no");
		if($obj_bd_nueva->numregistros>0){
			$j=0;
			while ($j<$obj_bd_nueva->numregistros) {
				$registro = $obj_bd_nueva->bd_extraer();
				$cod_est = $registro['cod_est'];
				for($i=11;$i<=18;$i++){
					$obj_bd_nueva2->bd_consultar("delete from m".$i."t where cod_est='".$cod_est."'","no");
				}
				$obj_bd_nueva2->bd_consultar("delete from m34t where cod_est='".$cod_est."'","no");

				$j++;
			}
		}
		$obj_bd_nueva2->bd_consultar("delete from m10t where nue=''","no");

		for($i=10;$i<=18;$i++){
			$obj_bd_nueva->bd_consultar("insert into c".$i."t select * from m".$i."t","no");

			$obj_bd_nueva->bd_consultar("insert into c".$i."t_eli select * from m".$i."t_eli","no");

			$obj_bd_nueva->bd_consultar("truncate m".$i."t","no");

			$obj_bd_nueva->bd_consultar("truncate m".$i."t_eli","no");
		}

		for($i=34;$i<=34;$i++){
			$obj_bd_nueva->bd_consultar("insert into c".$i."t select * from m".$i."t","no");

			$obj_bd_nueva->bd_consultar("insert into c".$i."t_eli select * from m".$i."t_eli","no");

			$obj_bd_nueva->bd_consultar("truncate m".$i."t","no");

			$obj_bd_nueva->bd_consultar("truncate m".$i."t_eli","no");
		}

		for($i=20;$i<=21;$i++){
			$obj_bd_nueva->bd_consultar("truncate m".$i."t","no");
			$obj_bd_nueva->bd_consultar("insert into ".$base_nueva.".m".$i."t select * from ".$base_actual.".m".$i."t","no");

			$obj_bd_nueva->bd_consultar("truncate m".$i."t_eli","no");
			$obj_bd_nueva->bd_consultar("insert into ".$base_nueva.".m".$i."t_eli select * from ".$base_actual.".m".$i."t_eli","no");
		}

		for($i=28;$i<=29;$i++){
			$obj_bd_nueva->bd_consultar("truncate m".$i."t","no");
			$obj_bd_nueva->bd_consultar("insert into ".$base_nueva.".m".$i."t select * from ".$base_actual.".m".$i."t","no");

			$obj_bd_nueva->bd_consultar("truncate m".$i."t_eli","no");
			$obj_bd_nueva->bd_consultar("insert into ".$base_nueva.".m".$i."t_eli select * from ".$base_actual.".m".$i."t_eli","no");
		}

		for($i=48;$i<=49;$i++){
			$obj_bd_nueva->bd_consultar("truncate m".$i."t","no");
			$obj_bd_nueva->bd_consultar("insert into ".$base_nueva.".m".$i."t select * from ".$base_actual.".m".$i."t","no");

			$obj_bd_nueva->bd_consultar("truncate m".$i."t_eli","no");
			$obj_bd_nueva->bd_consultar("insert into ".$base_nueva.".m".$i."t_eli select * from ".$base_actual.".m".$i."t_eli","no");
		}

		for($i=53;$i<=54;$i++){
			$obj_bd_nueva->bd_consultar("truncate m".$i."t","no");
			$obj_bd_nueva->bd_consultar("insert into ".$base_nueva.".m".$i."t select * from ".$base_actual.".m".$i."t","no");

			$obj_bd_nueva->bd_consultar("truncate m".$i."t_eli","no");
			$obj_bd_nueva->bd_consultar("insert into ".$base_nueva.".m".$i."t_eli select * from ".$base_actual.".m".$i."t_eli","no");
		}

		$texto="";
		$obj_bd_actual->bd_consultar("Select * from m10t where (can='')","no");
		if ($obj_bd_actual->numregistros > 0){
			$i=0;
			while($i<$obj_bd_actual->numregistros){
				$registro = $obj_bd_actual->bd_extraer();
				$cod_est=$registro['cod_est'];
				$gru=$registro['gru'];
				$mat_gru=explode("-",$gru);
				$nivel=$mat_gru[0];
				$grado=$mat_gru[1];

				$obj_bd_nueva->bd_consultar("Select * from m10t where (cod_est='$cod_est')","no");
				if ($obj_bd_nueva->numregistros == 0){
					$obj_bd_actual2->bd_consultar("Select * from v20t where (cod_est='$cod_est')","no");
					if ($obj_bd_actual2->numregistros == 0){
						$obj_bd_actual2->bd_consultar("Select * from v18t where (cod_est='$cod_est')","no");
					}
					if ($obj_bd_actual2->numregistros > 0){
						$registro1 = $obj_bd_actual2->bd_extraer();
						if($registro1['cup']=="1"){
							$nniv=$nivel;
							if($registro1['pro']=="1"){
								$obj_bd_gen->bd_consultar("SELECT * from m27t WHERE (niv='{$nivel}')","no");
								if ($obj_bd_gen->numregistros > 0)
								{
									$registro4 = $obj_bd_gen->bd_extraer();
									$val=$registro4['val'];
									$val++;
									$obj_bd_gen->bd_consultar("SELECT * from m27t WHERE (val='{$val}')","no");
									if ($obj_bd_gen->numregistros > 0)
									{
										$registro4 = $obj_bd_gen->bd_extraer();
										$nniv=$registro4['niv'];
									}
								}
							}
							$ngru=$nniv."-".$grado;
							for($j=10;$j<=18;$j++){
								$texto.="insert into ".$base_nueva.".m".$j."t select * from ".$base_actual.".m".$j."t where (cod_est='$cod_est')"."<br>";							
								$obj_bd_nueva->bd_consultar("insert into ".$base_nueva.".m".$j."t select * from ".$base_actual.".m".$j."t where (cod_est='$cod_est')","no");
							}

							$campos="cod_est, ra, rc, re, rf";
							$valores="'$cod_est', '{$registro1['ra']}', '{$registro1['rc']}', '{$registro1['re']}', '{$registro1['rf']}'";
							$obj_bd_nueva->bd_insertar('m22t',$campos,$valores,"no");

							$obj_bd_nueva->bd_consultar("update m10t set gru='$ngru', niv='$nniv', n_for='', mat='', fec_mat='0000-00-00', can='', fec_can='0000-00-00', usu_mat='', sep_cup='', fol_mat='0', fol_lib_val='0', nue='', env_doc='', fec_env='0000-00-00', per_pro_ant='0', res_pro_ant='', gra_pro_ant='', fol_lib_val_pro_ant='0' where (cod_est='$cod_est')","no");
						}
					}
				}
				$i++;
			}
		}
		//copiar casos de inclusión
		$obj_bd_nueva->bd_consultar("truncate v54t","no");
		$obj_bd_nueva->bd_consultar("insert into ".$base_nueva.".v54t select * from ".$base_actual.".v54t","no");

		//copiar perfiles de evaluacion y preguntas
		$obj_bd_nueva->bd_consultar("truncate c55t","no");
		$obj_bd_nueva->bd_consultar("truncate c57t","no");
		$obj_bd_nueva->bd_consultar("truncate c58t","no");
		$obj_bd_nueva->bd_consultar("truncate c55t_eli","no");
		$obj_bd_nueva->bd_consultar("truncate c57t_eli","no");
		$obj_bd_nueva->bd_consultar("truncate c58t_eli","no");

		$obj_bd_nueva->bd_consultar("insert into ".$base_nueva.".c55t select * from ".$base_actual.".c55t","no");
		$obj_bd_nueva->bd_consultar("insert into ".$base_nueva.".c55t_eli select * from ".$base_actual.".c55t_eli","no");
		$obj_bd_nueva->bd_consultar("insert into ".$base_nueva.".c57t select * from ".$base_actual.".c57t","no");
		$obj_bd_nueva->bd_consultar("insert into ".$base_nueva.".c57t_eli select * from ".$base_actual.".c57t_eli","no");
		$obj_bd_nueva->bd_consultar("insert into ".$base_nueva.".c58t select * from ".$base_actual.".c58t","no");
		$obj_bd_nueva->bd_consultar("insert into ".$base_nueva.".c58t_eli select * from ".$base_actual.".c58t_eli","no");

		for($i=10;$i<=18;$i++){
			
			$obj_bd_nueva->bd_campos("m".$i."t","no");
			$campos="";
			for($j=0;$j<(count($obj_bd_nueva->campos)-1);$j++){
				$campos.=$obj_bd_nueva->campos[$j].",";
			}
			$campos.=$obj_bd_nueva->campos[$j];
			$obj_bd_nueva->bd_consultar("insert into m".$i."t (".$campos.") select ".$campos." from c".$i."t","no");

			$obj_bd_nueva->bd_campos("m".$i."t_eli","no");
			$campos="";
			for($j=0;$j<(count($obj_bd_nueva->campos)-1);$j++){
				$campos.=$obj_bd_nueva->campos[$j].",";
			}
			$campos.=$obj_bd_nueva->campos[$j];
			$obj_bd_nueva->bd_consultar("insert into m".$i."t_eli (".$campos.") select ".$campos." from c".$i."t_eli","no");

			$obj_bd_nueva->bd_consultar("truncate c".$i."t","no");

			$obj_bd_nueva->bd_consultar("truncate c".$i."t_eli","no");
		}
		for($i=34;$i<=34;$i++){
			
			$obj_bd_nueva->bd_campos("m".$i."t","no");
			$campos="";
			for($j=0;$j<(count($obj_bd_nueva->campos)-1);$j++){
				$campos.=$obj_bd_nueva->campos[$j].",";
			}
			$campos.=$obj_bd_nueva->campos[$j];
			$obj_bd_nueva->bd_consultar("insert into m".$i."t (".$campos.") select ".$campos." from c".$i."t","no");

			$obj_bd_nueva->bd_campos("m".$i."t_eli","no");
			$campos="";
			for($j=0;$j<(count($obj_bd_nueva->campos)-1);$j++){
				$campos.=$obj_bd_nueva->campos[$j].",";
			}
			$campos.=$obj_bd_nueva->campos[$j];
			$obj_bd_nueva->bd_consultar("insert into m".$i."t_eli (".$campos.") select ".$campos." from c".$i."t_eli","no");

			$obj_bd_nueva->bd_consultar("truncate c".$i."t","no");

			$obj_bd_nueva->bd_consultar("truncate c".$i."t_eli","no");
		}


		$ini_con = date("Y-m-d",strtotime($nue_ano."-01-01"));
		$fin_con = date("Y-m-d",strtotime($nue_ano."-12-31"));
		$obj_bd_nueva->bd_consultar("Select * from m02t","no");
		if ($obj_bd_nueva->numregistros > 0){
			$i=0;
			while($i<$obj_bd_nueva->numregistros){
				$registro = $obj_bd_nueva->bd_extraer();

				$ced_pro = $registro['ced_pro'];

				$condicion = "ced_pro='".$ced_pro."'";
				$valores = "ini_con='$ini_con', fin_con='$fin_con'";
				$obj_bd_nueva2->bd_modificar_cond("m20t",$valores,$condicion,"no");

				$i++;
			}
		}

		$obj_bd_nueva->bd_consultar("Select * from m09t","no");
		if ($obj_bd_nueva->numregistros > 0){
			$i=0;
			while($i<$obj_bd_nueva->numregistros){
				$registro = $obj_bd_nueva->bd_extraer();

				$ced_pro = $registro['ced_pro'];

				$condicion = "ced_pro='".$ced_pro."'";
				$valores = "ini_con='$ini_con', fin_con='$fin_con'";
				$obj_bd_nueva2->bd_modificar_cond("m28t",$valores,$condicion,"no");

				$i++;
			}
		}
		
		$texto='NUEVO AÑO. \\n \\n El nuevo año se ha creado con éxito';
		print "<script>alert('".$texto."')</script>";
		$pag=$obj_fun->encrypt('coordinacion_crear_ano');
		$texto= "<script>window.location='page.php?p=$pag&cp={$_REQUEST["cp"]}'</script>";
		return $texto;
	}

	function coordinacion_seminarios()
	{
		@session_start();
		$cedula=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		$ano=$_SESSION['ano_lec'];

		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());
		$per_act=$this->buscar_periodo();
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('coordinacion_seminarios_consultar');
		$pag1=$obj_fun->encrypt('coordinacion_seminarios_cerrar');
		$pag2=$obj_fun->encrypt('coordinacion_seminarios_informe');
		$pag3=$obj_fun->encrypt('coordinacion_seminarios_distribuir');

		$mensaje = "Advertencia : ¿Desea distribuir a todos los estudiantes que aún no están inscritos en un seminario?";

		$texto="
		<div id='encabezado'><h2>Consulta de {$_SESSION['nom_sem']} $ano</h2></div>
		<form name='frmgru_asi' action='' method='post' enctype='multipart/form-data'>
			<input name='txtdoc_uid' type='hidden' value='$cedula'/>
			<input name='txtcon' type='hidden' value='0'/>
			<input type='hidden' name='txtfec' id='txtfec' value='$fec'>
			<div id='formulario'>
			  <ul>
			  	<li>
				  <label for='cboperiodo'>Período:</label>
				  	<select name='cboperiodo' id='cboperiodo'>";
						for($i=1;$i<=$per_act;$i++){
							$texto.="<option value='".$i."'";if($i==$per_act){$texto.=" selected";}$texto.=">".$i."° período</option>";	
						}
					$texto.="
					</select>
				</li>
				<li><br></li>";
		$texto.="
				</ul>
			</div>
		    <button type='button' class='bot_for' id='citar' onclick='validar_per(&quot;$pag&quot;)'><i class='fa fa-indent fa-fw'></i>Ingresar</button>
		    <button type='button' class='bot_for' id='inf_not' onclick='validar_per(&quot;$pag2&quot;)'><i class='fa fa-print fa-fw'></i>Informe</button>
		    <button type='button' class='bot_for' id='inf_not' onclick='validar_per(&quot;$pag3&quot;,&quot;&quot;,&quot;$mensaje&quot;)'><i class='fa fa-crosshairs fa-fw'></i>Distribuir</button>			
		</form>";		
		return $texto;			   
	}

	function coordinacion_seminarios_consultar()
    { 		  
		$obj_fun= new functions();
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$var_cp=explode(";",$_REQUEST["cp"]);
		$per=$var_cp[0];
		
		$pag=$obj_fun->encrypt('coordinacion_seminarios_consultar_guardar');
		$pag1="pdf/inf_est_sem.php";

		date_default_timezone_set("America/Bogota");
		$hor=$obj_fun->encrypt(date('h:i', time()));
		$fec=$obj_fun->encrypt(date('Y-m-d', time()));
		$fec_act=$obj_fun->encrypt(date('Y-m-d', time()));
		$fec_cie=$obj_fun->encrypt(date('Y-m-d', time()));
		
		$texto = "<div id='encabezado'><h2>{$_SESSION['nom_sem']} para el Período $ano</h2></div>
					<form name='frmact_per' action='page.php?p=$pag&per=$per' method='post' enctype='multipart/form-data'>
					<div id='formulario'>
						<ul>
							<li>
								<label for='txtper2'>Período</label>
								<input type='text' id='txtper2' value='$per' name='txtper2' required disabled='disabled'/>
							</li>			
						</ul>
					</div>
					<fieldset id='fiel' style:'background=#fff'>
						";
					$obj_bd = new data ();
					$obj_bd->bd_consultar("Select * from v21t where (cp3='$per') order by cp0");
					if($obj_bd->numregistros>0){
						$i=1;
				
						while ($i<=$obj_bd->numregistros)
						{	
							$registro = $obj_bd->bd_extraer();
							$id=$registro['id'];
							$cp=array();
							for($j=0;$j<=8;$j++)
							{
								$cp[$j]=$registro['cp'.$j];
							}
							
							$texto.="<div>";
							$obj_bd1 = new data ();
							$obj_bd1->bd_consultar("Select cp0 from v22t where (cp0='$id')");
							if($obj_bd1->numregistros==0){
								$texto.="<input type='checkbox' name='chk".$i."' id='chk".$i."' value='1' title='Al desactivar esta casilla no se incluirá el seminario' checked><label for='chk".$i."' id='lblchk".$i."' title='Al desactivar esta casilla no se incluirá el seminario'><span></span></label>";
							}else{
								$texto.="<i class='fas fa-check'></i><input type='hidden' name='chk".$i."' id='chk".$i."' value='1'>";
							}
							$cp_=$per.";".$id.";";
							$texto.="<input type='hidden' name='txtid".$i."' id='txtid".$i."' value='".$id."'>
									 <input type='hidden' name='txtced".$i."' id='txtced".$i."' value='".$cp[4]."'>
									 <input type='number' name='txtcup".$i."' id='txtcup".$i."' value='".$cp[5]."' style='width:5%' title = 'Cupo'>						
									 <input type='text' name='txtnom".$i."' id='txtnom".$i."' value='".$cp[0]."' style='width:";if($_SESSION['num_cic_jor']==1){$texto.="50";}else{$texto.="40";}$texto.="%' required>
									 <input type='text' name='txtlug".$i."' id='txtlug".$i."' value='".$cp[2]."' style='width:20%' required>";
							if($_SESSION['num_cic_jor']!=1){
								$texto.="
									<select name='cbocic_sem".$i."' id='cbocic_sem".$i."' style='width:10%;'>
										<option value='0'>Todos los ciclos</option>";
								for ($j=1; $j <= $_SESSION['num_cic_jor']; $j++) { 
									$texto.="<option value='$j'";if($cp[8]==$j){$texto.=" Selected";}$texto.=">Ciclo $j</option>";
								}
								$texto.="
									</select>";	
							}else{
								$texto.="<input type='hidden' name='cbocic_sem".$i."' id='cbocic_sem".$i."' value='0'>";
							}
							$texto.="<button type='button' class='bot_for' name = 'ver_inscritos' onclick='abrir_ventana(&quot;$pag1&quot;,&quot;$cp_&quot;)'>Ver Inscritos</button>
									 <textarea cols='50' rows='4' id='txtdes".$i."' name='txtdes".$i."' title='Digite la descripción' style='width:90%' required>$cp[1]</textarea>
									</div>
									  ";
							$i+=1;
						}
						$i=$i-1;
					}
		$texto.="	</fieldset>";			
		$texto.="	<input name='txtcon' type='hidden' value='".$i."'/>";
		$obj_bd1 = new data();
		$obj_bd1->bd_consultar("Select * from v22t where (cp2='$per')");
		if($obj_bd1->numregistros==0){
			$texto.="
					<button type='button' class='bot_for' name = 'agregar' onclick='actividad_crear(this,true,&quot;".$_SESSION['num_cic_jor']."&quot;)'>Agregar {$_SESSION['nom_sem']}</button>
							";
		}else{
			$texto.="<div id='encabezado'><h2>Las inscripciones ya han comenzado y no puede agregar {$_SESSION['nom_sem']}.</h2></div>";
		}
				$texto.=" <button type='submit' class='bot_for' name = 'submit'>Guardar</button>";
				
		$texto.="</form>";
		return $texto;
      }

	function coordinacion_seminarios_consultar_guardar()
	{
		$obj_fun= new functions();

		@session_start();
		$coo =$_SESSION['coo'];
		$ced =$_SESSION['ced_pro'];
		$per=$this->buscar_periodo();
		$ced_enc=$_SESSION['ced_pro'];
		$per_enc=$this->buscar_periodo();
		
		date_default_timezone_set("America/Bogota");
		$hor_cre=date('h:i', time());
		$fec_cre=date('Y-m-d', time());
		
		$con=$_POST['txtcon'];

		$i=1;
		$j=1;
		while ($i<=$con)
		{	
			$chkdes=$_POST['chk'.$i];
			$id=$_POST['txtid'.$i];
			$cp[0]=$_POST['txtnom'.$i];
			$cp[1]=$_POST['txtdes'.$i];
			$cp[2]=$_POST['txtlug'.$i];
			$cp[3] =$per_enc;
			$cp[4]=$_POST['txtced'.$i]!="" ? $_POST['txtced'.$i] : $ced;
			$cp[5] =$_POST['txtcup'.$i];
			$cp[6] =$fec_cre;
			$cp[7] =$hor_cre;
			$cp[8] =$_POST['cbocic_sem'.$i];

			if($chkdes=='1')
			{
				if($cp[0]!='')
				{
					if($id!=0)
					{
						$obj_bd2 = new data ();
						$valores="cp0='$cp[0]', cp1='$cp[1]', cp2='$cp[2]', cp5='$cp[5]', cp8='$cp[8]'";
						$condicion="(id='$id')";
						$obj_bd2->bd_modificar_cond('v21t',$valores,$condicion);
					}
					else
					{
						$obj_bd = new data ();
						$obj_bd->bd_guardar('v21t',$cp);
						$j+=1;
					}
				}
			}
			else
			{
				if($id!=0)
				{
					$obj_bd = new data ();
					$condicion="(id='$id')";
					$obj_bd->bd_eliminar_cond('v21t',$condicion);				
				}
			}
			$i+=1;
		}
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('coordinacion_seminarios');
		print "<script>window.location='page.php?p=$pag'</script>";
	}

	function coordinacion_seminarios_informe()
	{
		$obj_fun= new functions();
		$texto= "<script>window.location='pdf/inf_coo_sem.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function coordinacion_seminarios_distribuir()
	{
		$obj_fun= new functions();

		@session_start();
		$ced =$_SESSION['ced_pro'];
		$nom_usu =$_SESSION['nom_usu'];
		$fec_cie_sem = $_SESSION['fec_cie_sem'];
		
		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());
		$fec_act=date('Y-m-d H:i', time());
		
		if($fec<=$fec_cie_sem){
			$texto="NO SE PUEDE DISTRIBUIR!. \\n \\n La fecha de cierre de {$_SESSION['nom_sem']} será ".$fec_cie_sem;
			print "<script>alert('".$texto."')</script>";
		}else{
			$var_cp=explode(";",$_REQUEST["cp"]);
			$per=$var_cp[0];

			$obj_bd = new data ();
			$obj_bd->bd_consultar("Select * from m10t where ((niv>='".$_SESSION['gra_min_sem']."') and (niv<='".$_SESSION['gra_max_sem']."')) and (mat='1') and (can='') order by gru, ape_est, nom_est");
			if($obj_bd->numregistros>0){
				$i=1;
				while ($i<=$obj_bd->numregistros)
				{	
					$registro = $obj_bd->bd_extraer();
					$cod_est=$registro['cod_est'];

					$obj_bd1 = new data();
					$obj_bd1->bd_consultar("Select * from v22t where (cp1='$cod_est')");
					if($obj_bd1->numregistros==0){
						$ingresado=false;
						$obj_bd2 = new data();
						$obj_bd2->bd_consultar("SELECT id, cp5 FROM v21t order by cp0");
						if ($obj_bd2->numregistros>0)
						{
							$j=1;
							while (($j<=($obj_bd2->numregistros)) and ($ingresado==false))
							{
								$registro2 = $obj_bd2->bd_extraer();
								$id_sem=$registro2['id'];
								$cup=$registro2['cp5'];	

								$num_ins=0;
								$obj_bd3 = new data();
								$obj_bd3->bd_consultar("SELECT cp0, count(cp0) FROM v22t WHERE cp0='$id_sem'");
								if ($obj_bd3->numregistros>0)
								{				
									$registro3 = $obj_bd3->bd_extraer();
									$num_ins=$registro3[1];
								}

								if($cup>$num_ins){
									$cp[0]=$id_sem;
									$cp[1]=$cod_est;
									$cp[2]=$per;
									$cp[3]="1";
									$cp[4]=$nom_usu;
									$cp[5]=$fec_act;

									$obj_bd4 = new data ();
									$obj_bd4->bd_guardar('v22t',$cp);

									$ingresado=true;
								}
								$j++;
							}
						}
					}
					$i++;
				}
			}
			$texto="DISTRIBUCIÓN!. \\n \\n Se han distribuido con éxito!";
			print "<script>alert('".$texto."')</script>";
		}
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('coordinacion_seminarios');
		print "<script>window.location='page.php?p=$pag'</script>";
	}

	function coordinacion_informes(){
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$cedula=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		
		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());
		$per_act=$this->buscar_periodo();

		for($i=1;$i<=4;$i++){
			$fec_cie_dig[$i-1]=$_SESSION['fec_cie_dig_'.$i];
			$mat_fec_cie_dig.=$fec_cie_dig[$i-1].";";
		}

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('coordinacion_informes_cambio');
		$pag1=$obj_fun->encrypt('coordinacion_informes_resumen_asignaturas');
		$pag2=$obj_fun->encrypt('coordinacion_informes_resumen_areas');
		$pag3=$obj_fun->encrypt('coordinacion_informes_resumen_asignaturas_general');
		$pag4=$obj_fun->encrypt('coordinacion_informes_resumen_areas_general');
		$pag5=$obj_fun->encrypt('coordinacion_informes_indicadores_asignatura');
		$pag6=$obj_fun->encrypt('coordinacion_informes_indicadores_grupo');
		$pag7=$obj_fun->encrypt('coordinacion_informes_indicadores_general');
		$pag8=$obj_fun->encrypt('coordinacion_informes_indicadores_cerrados');
		$pag9=$obj_fun->encrypt('coordinacion_informes_proyectos');
		$pag10=$obj_fun->encrypt('coordinacion_informes_estudiantes_recuperaciones');
		$pag11=$obj_fun->encrypt('coordinacion_informes_caracterizacion_familias');
		$pag12=$obj_fun->encrypt('coordinacion_informes_resumen_valoraciones');
		$pag13=$obj_fun->encrypt('coordinacion_informes_resumen_valoraciones_grupos');
		$pag14=$obj_fun->encrypt('coordinacion_informes_valoraciones_faltantes');
		$pag15="exp_con_ano_dia.php";$pag15_fol="xls/coordinacion/";$pag15_var="cboperiodo;";$pag15_nom="Periodos;";
		$pag16="exp_bar_est.php";$pag16_fol="xls/secretaria/";$pag16_var="";$pag16_nom="";
		$pag17="exp_pro_est.php";$pag17_fol="xls/secretaria/";$pag17_var="";$pag17_nom="";
		$btn_imp='subir';
		$texto="
		<div id='encabezado'><h2>Informes $ano</h2></div>
		<form name='frmgru_asi' action='' method='post' enctype='multipart/form-data'>
			<input name='txtdoc_uid' type='hidden' value='$cedula'/>
			<input name='txtcon' type='hidden' value='0'/>
			<input type='hidden' name='txtfec' id='txtfec' value='$fec'>
			<div id='formulario'>
			  <ul>
				  <li>
					  <label for='cboperiodo'>Período:</label>
					  <select name='cboperiodo' id='cboperiodo' onChange='ver_boton(this.id)'>";
							for($i=1;$i<=$per_act;$i++){
								$texto.="<option value='".$i."'";if($i==$per_act){$texto.=" selected";}$texto.=">".$i."° período</option>";	
							}
							if($per_act==4){
								$texto.="<option value='5'>Final</option>";
							}
						$texto.="
						</select>						
					</li>";
		if($_SESSION['rec']=='1'){
			$texto.="<li><label for='chkree'>Rector:</label>";
		}else{
			$texto.="<li><label for='chkree'>Coordinador:</label>";
		}
		$texto.="		<input type='checkbox' name='chkree' id='chkree' value='1' onChange='cargaGruposReemplazo(&quot;cbogrupos&quot;,&quot;$cedula&quot;)'><label for='chkree' id='lblchkree'><span></span></label>
					</li>
					<li>
					<label for='cbogrupos'>Grupo:</label>";
				$obj_bd = new data ();
				if($tip=="1"){
					switch ($sec){
						case 0:
							if($ano<2018){
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-1') and (niv<='2') order by niv, gru");
							}else{
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-1') and (niv<='5') order by niv, gru");
							}
							break;
						case 1:
							if($ano<2018){
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='3') and (niv<='5') order by niv, gru");
							}else{
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='6') and (niv<='11') order by niv, gru");
							}
							break;
						case 2:
							$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='6') and (niv<='8') order by niv, gru");
							break;
						case 3:
							$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='9') and (niv<='11') order by niv, gru");
							break;
					}
					if ($obj_bd->numregistros > 0){		
						$texto.="<select name='cbogrupos' id='cbogrupos' onChange='cargaContenido(this.id,&quot;$cedula&quot;)'>
								  <option value='0'>Seleccione un grupo...</option>";
						$i=1;
						while ($i<=$obj_bd->numregistros){
							$registro = $obj_bd->bd_extraer();		  
							$gru=$registro["gru"];
							$texto.="<option value='$gru'>$gru</option>";
							$i=$i+1;
						}
					}
					$obj_bd->bd_consultar("SELECT v01t.gru, m03t.niv FROM v01t INNER JOIN m03t ON v01t.gru=m03t.gru WHERE (v01t.ced_pro='$cedula') and (est='1') GROUP BY v01t.gru, m03t.niv order by m03t.niv, v01t.gru");
					if ($obj_bd->numregistros > 0){		
						$i=1;
						while ($i<=$obj_bd->numregistros){
							$registro = $obj_bd->bd_extraer();		  
							$gru=$registro["gru"];
							$texto.="<option value='$gru'>$gru</option>";
							$i=$i+1;
						}
					}

				}else{
					$obj_bd->bd_consultar("SELECT v01t.gru, m03t.niv FROM v01t INNER JOIN m03t ON v01t.gru=m03t.gru WHERE (v01t.ced_pro='$cedula') and (est='1') GROUP BY v01t.gru, m03t.niv order by m03t.niv, v01t.gru");
					if ($obj_bd->numregistros > 0){		
						$texto.="<select name='cbogrupos' id='cbogrupos' onChange='cargaContenido(this.id,&quot;$cedula&quot;)'>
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
				}
				$texto.="</select>
						 
					</li>
					<li>
						<label for='cboasignaturas'>Asignatura:</label>
						<select disabled='disabled' name='cboasignaturas' id='cboasignaturas'>
						 	<option value='0'>Seleccione una asignatura...</option>
						</select>
					</li>					
					<li><br></li>
				</ul>
			</div>
			<div id='encabezado'><h2>Valoraciones</h2></div>
			<div id='formulario' style='text-align:left;'>
				<ul>
					<li>
			    		<button type='button' class='bot_for' id='inf_not' onclick='validar_per(&quot;$pag&quot;)'><i class='fa fa-print fa-fw'></i>Cambios de Nota</button>";
			    		if(file_exists("pdf/inf_res_val_mae.php")){$texto.="<button type='button' class='bot_for' id='inf_not' onclick='validar_per(&quot;$pag12&quot;)'><i class='fa fa-print fa-fw'></i>Resumen Valoraciones Maestros</button>";}
			    		if(file_exists("pdf/inf_res_val_gru.php")){$texto.="<button type='button' class='bot_for' id='inf_not' onclick='validar_per(&quot;$pag13&quot;)'><i class='fa fa-print fa-fw'></i>Resumen Valoraciones Grupos</button>";}		
			$texto.="	<button type='button' class='bot_for' id='btnestudiantes_recuperacion' onclick='validar_per(&quot;$pag10&quot;)'><i class='fa fa-print fa-fw'></i>Estudiantes->Recuperaciones</button>
	   				</li>
	   				<li><br></li>
			    </ul>
			</div>
			<div id='encabezado'><h2>Desempeño Bajo</h2></div>
			<div id='formulario' style='text-align:left;'>
				<ul>
					<li>
			    		<button type='button' class='bot_for' id='inf_not' onclick='validar_per_gru(&quot;$pag1&quot;)'><i class='fa fa-print fa-fw'></i>Por Asignaturas x Grupo</button>
			    		<button type='button' class='bot_for' id='inf_not' onclick='validar_per_gru(&quot;$pag2&quot;)'><i class='fa fa-print fa-fw'></i>Por Áreas x Grupo</button>
	   					<button type='button' class='bot_for' id='inf_not' onclick='validar_per(&quot;$pag3&quot;)'><i class='fa fa-print fa-fw'></i>General por Asignaturas</button>
			    		<button type='button' class='bot_for' id='inf_not' onclick='validar_per(&quot;$pag4&quot;)'><i class='fa fa-print fa-fw'></i>General por Áreas</button>
	   				</li>
	  				<li><br></li>
			    </ul>
		    </div>
			<div id='encabezado'><h2>Observaciones</h2></div>
			<div id='formulario' style='text-align:left;'>
			    <ul>
					<li>
			    		<button type='button' class='bot_for' id='inf_not' onclick='validar_all_cbo(&quot;$pag5&quot;)'><i class='fa fa-print fa-fw'></i>Indicadores por Asignatura</button>
			    		<button type='button' class='bot_for' id='inf_not' onclick='validar_per_gru(&quot;$pag6&quot;)'><i class='fa fa-print fa-fw'></i>Indicadores por Grupo</button>
			    		<button type='button' class='bot_for' id='inf_not' onclick='validar_per(&quot;$pag7&quot;)'><i class='fa fa-print fa-fw'></i>Indicadores Colegio</button>
	 		    		<button type='button' class='bot_for' id='inf_not' onclick='validar_per(&quot;$pag8&quot;)'><i class='fa fa-print fa-fw'></i>Grupos Digitados</button>
	   				</li>
	  				<li><br></li>
			    </ul>
		    </div>
			<div id='encabezado'><h2>Varios</h2></div>
			<div id='formulario' style='text-align:left;'>
			    <ul>
					<li>
			    		<button type='button' class='bot_for' id='inf_not' onclick='validar_per(&quot;$pag9&quot;)'><i class='fa fa-print fa-fw'></i>Proyectos Transversales</button>
				    	<button type='button' class='bot_for' id='btninf_not_fal' onclick='validar_per(&quot;$pag14&quot;)'><i class='fa fa-print fa-fw'></i>Informe de Notas Faltantes</button>
				    	<button type='button' class='bot_for' id='inf_not' onclick='abrir_enlace(&quot;$pag11&quot;)'><i class='fa fa-print fa-fw'></i>Caracterizaci&oacute;n familias</button>
				    	<button type='button' class='bot_for' id='inf_not' onclick='descargar(&quot;$pag15&quot;,&quot;$pag15_fol&quot;,&quot;$pag15_var&quot;,&quot;$pag15_nom&quot;)'><i class='fa fa-download fa-fw'></i>Registro Anotador Diario</button>
	   					<button type='button' class='bot_for' id='inf_not' onclick='descargar(&quot;$pag16&quot;,&quot;$pag16_fol&quot;,&quot;$pag16_var&quot;,&quot;$pag16_nom&quot;)'><i class='fa fa-download fa-fw'></i>Barrios / Estudiantes</button>
	   				</li>
	   			</ul>
		    </div>
		   	<div id='formulario' style='text-align:left;'>
			    <ul>
					<li>
	   					<button type='button' class='bot_for' id='inf_not' onclick='descargar(&quot;$pag17&quot;,&quot;$pag17_fol&quot;,&quot;$pag17_var&quot;,&quot;$pag17_nom&quot;)'><i class='fa fa-download fa-fw'></i>Ocupación / Padres-Acudientes</button>
	   				</li>
	   				<li><br></li>
			    </ul>
		    </div>		
		</form>";
		return $texto;			   
	}
	function coordinacion_informes_cambio()
	{
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('coordinacion_informes');
		$texto= "<script>window.location='pdf/inf_cam_not.php?cp={$_REQUEST['cp']}';</script>";
		return $texto;
	}
	function coordinacion_informes_estudiantes_recuperaciones()
	{
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('coordinacion_informes');
		$texto= "<script>window.location='pdf/inf_gen_rec_are.php?cp={$_REQUEST['cp']}';</script>";
		return $texto;
	}
	function coordinacion_informes_caracterizacion_familias()
	{
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('coordinacion_informes');
		$texto= "<script>window.location='pdf/inf_car_fam.php';</script>";
		return $texto;
	}
	function coordinacion_informes_recuperaciones()
	{
		$texto= "<script>window.location='pdf/inf_res_asi.php?cp={$_REQUEST['cp']}';</script>";
		return $texto;
	}
	function coordinacion_informes_resumen_asignaturas() 
	{
		$texto= "<script>window.location='pdf/inf_res_asi.php?cp={$_REQUEST['cp']}';</script>";
		return $texto;
	}
	
	function coordinacion_informes_resumen_valoraciones() 
	{
		$texto= "<script>window.location='pdf/inf_res_val_mae.php?cp={$_REQUEST['cp']}';</script>";
		return $texto;
	}
	
	function coordinacion_informes_resumen_valoraciones_grupos() 
	{
		$texto= "<script>window.location='pdf/inf_res_val_gru.php?cp={$_REQUEST['cp']}';</script>";
		return $texto;
	}
	function coordinacion_informes_resumen_areas()
	{
		$texto= "<script>window.location='pdf/inf_res_are.php?cp={$_REQUEST['cp']}';</script>";
		return $texto;
	}	
	function coordinacion_informes_resumen_asignaturas_general() 
	{
		$texto= "<script>window.location='pdf/inf_res_asi_gen.php?cp={$_REQUEST['cp']}';</script>";
		return $texto;
	}
	function coordinacion_informes_resumen_areas_general()
	{
		$texto= "<script>window.location='pdf/inf_res_are_gen.php?cp={$_REQUEST['cp']}';</script>";
		return $texto;
	}
	function coordinacion_informes_indicadores_asignatura()
	{
		$cp=$_REQUEST['per'].";".$_REQUEST['g'].";".$_REQUEST['a'].";";
		$texto= "<script>window.location='pdf/inf_ind_asi.php?cp={$cp}';</script>";
		return $texto;
	}
	function coordinacion_informes_indicadores_grupo()
	{
		$texto= "<script>window.location='pdf/inf_ind_gru.php?cp={$_REQUEST['cp']}';</script>";
		return $texto;
	}
	function coordinacion_informes_indicadores_general()
	{
		$texto= "<script>window.location='pdf/inf_ind_gen.php?cp={$_REQUEST['cp']}';</script>";
		return $texto;
	}		
	function coordinacion_informes_indicadores_cerrados()
	{
		$texto= "<script>window.location='pdf/inf_ind_cer.php?cp={$_REQUEST['cp']}';</script>";
		return $texto;
	}
	function coordinacion_informes_proyectos()
	{
		$texto= "<script>window.location='pdf/inf_pro_tra.php?cp={$_REQUEST['cp']}';</script>";
		return $texto;
	}
	function coordinacion_informes_valoraciones_faltantes()
	{
		$texto= "<script>window.location='pdf/inf_not_fal.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function coordinacion_prefijos()
	{
		@session_start();
		$tip=$_SESSION['tip'];
		$ano=$_SESSION['ano_lec'];

		if(isset($_REQUEST['l'])){$letra=$_REQUEST['l'];}
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('coordinacion_prefijos');
		$pag1=$obj_fun->encrypt('coordinacion_prefijos_formulario');
		$texto="<div id='superior_lista'>";
		$texto.="<div id='superior_lista_boton1'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag1&quot;)'><i class='fa fa-plus fa-fw'></i> Crear</button></div>";
		
		$texto.="</div>
				 <div id='encabezado_lista'><h2>Prefijos para Indicadores de Desempeño</h2></div>";
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select val_sig, pre, id from m38t order by val, pre");
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:30%'><h4>Valoración</h4></div>
						 <div id='col2' style='width:60%'><h4>Prefijo</h4></div>";
			$texto.="<div id='col3' style='width:3%'><img src='img/modificar.png' width='20' height='20' title='Señale un registro para modificar'></div>
						 <div id='col4' style='width:3%'><img src='img/eliminar.png' width='20' height='20' title='Señale un registro para Eliminar'></div>";
			
			$texto.="</li>";
			
			$pag=$obj_fun->encrypt('coordinacion_prefijos_editar');
			$pag1=$obj_fun->encrypt('coordinacion_prefijos_eliminar');
			$men='ELIMINAR';
			
			$i=1;
			$fondo=false;
			$fila=0;
	        $tot_ti=2;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$id=$registro["id"];
				$idenc=$obj_fun->encrypt($id);
				$val=$registro["val_sig"];
				$pre=utf8_decode($registro["pre"]);
				
				$nombre = $ape1." ".$nom1;
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:30%'>$val</div>
							 <div id='col2' style='width:60%; text-align:left'>$pre</div>
							 <div id='col3' style='width:3%'><a href='page.php?p=$pag&c=$idenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/modificar.png' width='20' height='20' title='Modificar registro'></a></div>
							 <div id='col4' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag1&quot;,&quot;$idenc&quot;)'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/eliminar.png' width='20' height='20' title='Eliminar registro'></a></div>";
				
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

	function coordinacion_prefijos_formulario()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("coordinacion_prefijos_formulario_guardar");
		$texto="
				<div id='encabezado'><h2>Crear Prefijo para Indicadores de Desempeño</h2></div>
				<div id='formulario'>
					<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
						<input type='hidden' id='txtnue' name='txtnue' value='1'>
						<input type='hidden' id='txtid' name='txtid' value=''>
						<ul>
							<li>
								<label for='txtval'>Valoración:</label>
								<select id='txtval' name='txtval' onChange='seleccionar_valor_signo(this)' required>
									<option value='1'>= 1</option>
									<option value='".$_SESSION['des_baj']."'><=".$_SESSION['des_baj']."</option>
									<option value='".$_SESSION['des_bas']."'><=".$_SESSION['des_bas']."</option>
									<option value='".$_SESSION['des_alt']."'><=".$_SESSION['des_alt']."</option>
									<option value='".$_SESSION['des_sup']."'><=".$_SESSION['des_sup']."</option>
								</select>
								<input type='hidden' id='txtval_sig' name='txtval_sig' value='=1'>
							</li>
							<li>
								<label for='txtpre'>prefijo:</label>
								<input type='text' id='txtpre' name='txtpre' placeholder='Demuestra habilidades para' required autocomplete='off'/>
							</li>
							<li><br></li>
							<li>
								<button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
							</li>
						</ul>
					</form>
				</div>		
		";
		return $texto;	
	}

	function coordinacion_prefijos_formulario_guardar()
	{	
		$nue 		=trim($_POST['txtnue']);
		$id 		=trim($_POST['txtid']);
		$val 		=trim($_POST['txtval']);
		$val_sig 	=trim($_POST['txtval_sig']);
		$pre 		=trim($_POST['txtpre']);

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from m38t where (pre='$pre')");
		if ($obj_bd->numregistros > 0)
		{
			if($nue=="1"){
				$texto='Advertencia. \\n \\n Este prefijo ya existe';
			}else{
				$r = $obj_bd->bd_extraer();
				if($id==$r['id']){
					$condicion 	= "id='$id'";
					$valores	= "pre='$pre'";
					$obj_bd->bd_modificar_cond("m38t",$valores,$condicion);
					$texto='MODIFICACIÓN DE GRUPO. \\n \\n El grupo se ha modificado de forma satisfactoria';
				}else{
					$texto='Advertencia. \\n \\n Este prefijo ya existe';
				}					
			}
		}
		else
		{	
			if($nue=="1"){
				@session_start();
				$usu=$_SESSION['ced_pro'];
			
				date_default_timezone_set("America/Bogota");
				
				$fec=date('Y/m/d', time());
				$hor=date('H:i', time());

				$campos 	= "val, val_sig, pre, ced_cre, fec_cre, hor_cre"; 
				$valores	= "'{$val}', '{$val_sig}', '$pre', '$usu', '$fec', '$hor'"; 
				$obj_bd->bd_insertar("m38t",$campos,$valores);

				$texto='CREACIÓN DE PREFIJO. \\n \\n El prefijo se ha agregado de forma satisfactoria';
			}else{
				$condicion 	= "id='$id'";
				$valores	= "pre='$pre'";
				$obj_bd->bd_modificar_cond("m38t",$valores,$condicion);
				$texto='MODIFICACIÓN DE GRUPO. \\n \\n El grupo se ha modificado de forma satisfactoria';
			}
		}
		
		$obj_fun= new functions();
		print "<script>alert('".$texto."')</script>";
		$pag='coordinacion_prefijos';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
	}

	function coordinacion_prefijos_editar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$idenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$id=$obj_fun->decrypt($idenc);
		$pag=$obj_fun->encrypt("coordinacion_prefijos_formulario_guardar");

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from m38t where (id='$id')");
		if ($obj_bd->numregistros > 0){
			$r = $obj_bd->bd_extraer();
			$texto="
				<div id='encabezado'><h2>Modificar Prefijo para Indicadores de Desempeño</h2></div>
				<div id='formulario'>
					<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
						<input type='hidden' id='txtnue' name='txtnue' value='0'>
						<input type='hidden' id='txtid' name='txtid' value='$id'>
						<ul>
							<li>
								<label for='txtval'>Valoración:</label>
								<select id='txtval' name='txtval' required>
									<option value='=1'";if($r['val']=='1'){$texto.=" selected";}$texto.=">= 1</option>
									<option value='<=".$_SESSION['des_baj']."'";if($r['val']==$_SESSION['des_baj']){$texto.=" selected";}$texto.="><=".$_SESSION['des_baj']."</option>
									<option value='<=".$_SESSION['des_bas']."'";if($r['val']==$_SESSION['des_bas']){$texto.=" selected";}$texto.="><=".$_SESSION['des_bas']."</option>
									<option value='<=".$_SESSION['des_alt']."'";if($r['val']==$_SESSION['des_alt']){$texto.=" selected";}$texto.="><=".$_SESSION['des_alt']."</option>
									<option value='<=".$_SESSION['des_sup']."'";if($r['val']==$_SESSION['des_sup']){$texto.=" selected";}$texto.="><=".$_SESSION['des_sup']."</option>
								</select>
								<input type='hidden' id='txtval_sig' name='txtval_sig' value='{$r['val_sig']}'>
							</li>
							<li>
								<label for='txtpre'>prefijo:</label>
								<input type='text' id='txtpre' name='txtpre' value='{$r['pre']}' placeholder='Demuestra habilidades para' required autocomplete='off'/>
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

	function coordinacion_prefijos_eliminar()
	{
		$idenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$id=$obj_fun->decrypt($idenc);

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from m38t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$condicion 	= "id='$id'";
			$obj_bd->bd_eliminar_cond("m38t",$condicion);

			$obj_fun= new functions();
			$texto='ELIMINACIÓN DE PREFIJOS. \\n \\n El prefijo se ha eliminado de forma satisfactoria';
			$pag='coordinacion_prefijos';
			print "<script>alert('".$texto."')</script>";
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
		}
	}

	function coordinacion_actualizar_datos()
	{
		$obj_fun= new functions();
		@session_start();
		$ced=$_SESSION['ced_pro'];
		$ano=$_SESSION['ano_lec'];

		$pag=$obj_fun->encrypt('coordinacion_datos_actualizar_guardar');

		$obj_bd = new data();
		$obj_bd2 = new data ();
		$obj_bd2->bd_base_gen();

		switch ($_SESSION['categoria']) {
			case "maestros":
				$tabla="m20t";
				$tabla1="m02t";
				break;
			case "rector":
				$tabla="m20t";
				$tabla1="m02t";
				break;
			case "empleados":
				$tabla="m28t";
				$tabla1="m09t";				
				break;
		}
		$ver_dep="none";
		$ver_ciu="none";
		$obj_bd->bd_consultar("Select * from ".$tabla1." where (ced_pro='$ced')");
		if ($obj_bd->numregistros > 0){
			$r1 = $obj_bd->bd_extraer();
			$fec_exp=$r1['fec_exp'];
			$lug_exp=$r1['lug_exp'];
		}
		$obj_bd->bd_consultar("Select * from ".$tabla." where (ced_pro='$ced')");
		$texto=$_SESSION['categoria']." - ".$ced;
		if ($obj_bd->numregistros > 0){
			$r1 = $obj_bd->bd_extraer();
			if($r1['pai_dir']=='169'){
				$ver_dep="block";
				$ver_ciu="block";
			}
		}
		$requerido="required";
		$texto="
			<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
				<div id='encabezado'><h2>Actualizar Datos $ano {$_SESSION['categoria']}</h2></div>
				<div style='width:95%; display:inline-block;vertical-align:top; background:#e1e4d7;border:1px solid #555;box-shadow: 0 0 3px #aaa;'>
					<img src='img/requerimientos.png' alt='!' width='3%' style='vertical-align:top;'/>
					<p style='width: 75%; display:inline-block; color:#000000; text-align:justify; font-size:0.8em;'>
						Si sus datos están correctos presione el botón ENVIAR.
					</p>
				</div>
				<div id='formulario' style='width: 95%; display:inline-block;'>
					<input type='hidden' id='txtano' name='txtano' value='$ano'>
					<ul>
						<li>
							<label for='txtfec_exp'>Fecha Expedición Documento:</label>
							<input type='date' id='txtfec_exp' name='txtfec_exp' value='{$fec_exp}' required/>
						</li>
						<li>
							<label for='txtlug_exp'>Lugar de Expedición Documento:</label>
							<input type='text' id='txtlug_exp' name='txtlug_exp' value='{$lug_exp}' required/>
						</li>
						<li>
							<label for='txtdir'>Dirección:</label>
							<input type='text' id='txtdir' name='txtdir' value='{$r1['dir']}' required/>
						</li>
						<li>
					    	<label for='txtpai_dir'>Lugar de Residencia</label>";
							$texto.="<select name='txtpai_dir' id='txtpai_dir' onChange='seleccionar_pais_residencia(this.id,&quot;$requerido&quot;)' required>";
							$texto.="	<option value='' selected>...</option>";
							
							$obj_bd2->bd_consultar("SELECT cod, des FROM m35t order by des");
							if ($obj_bd2->numregistros > 0){
								$i=1;
								while ($i<=$obj_bd2->numregistros){
									$registro2 = $obj_bd2->bd_extraer();
									$cod=$registro2["cod"];
									$des=$registro2["des"];
									$texto.="<option value='$cod'";if($cod==$r1['pai_dir']){$texto.=" selected";}$texto.=">$des</option>";
									$i=$i+1;
								}
							}
							$texto.="</select>
					    </li>
					    <li id='lidep_dir' style='display: ".$ver_dep.";'>
					    	<label for='txtdep_dir'></label>";
							$origen="txtdep_dir";
						    $destino='txtciu_dir';
						    $ref=1;
							$texto.="<select name='txtdep_dir' id='txtdep_dir' onChange='cargaCiudades(&quot;$origen&quot;,&quot;$destino&quot;,&quot;$requerido&quot;)' required>";
							$texto.="	<option value=''>...</option>";
							$obj_bd2->bd_consultar("SELECT cod, des FROM m23t order by des");
							if ($obj_bd2->numregistros > 0){
								$i=1;
								while ($i<=$obj_bd2->numregistros){
									$registro2 = $obj_bd2->bd_extraer();
									$cod=$registro2["cod"];
									$des=$registro2["des"];
									$texto.="<option value='$cod'";if($cod==$r1['dep_dir']){$texto.=" selected";}$texto.=">$des</option>";
									$i=$i+1;
								}
							}
							$texto.="</select>
				        </li>
				        <li id='liciu_dir' style='display: ".$ver_ciu.";'>
					    	<label for='txtciu_dir'></label>";
					    	$texto.="<select name='txtciu_dir' id='txtciu_dir' required>";
							$texto.="	<option value=''>...</option>";
							$obj_bd2->bd_consultar("SELECT cod, des FROM m24t where (cod_dep='{$r1['dep_dir']}') order by des");
							if ($obj_bd2->numregistros > 0){
								$i=1;
								while ($i<=$obj_bd2->numregistros){
									$registro2 = $obj_bd2->bd_extraer();
									$cod=$registro2["cod"];
									$des=$registro2["des"];
									$texto.="<option value='$cod'";if($cod==$r1['ciu_dir']){$texto.=" selected";}$texto.=">$des</option>";
									$i=$i+1;
								}
							}
							$texto.="</select>
				       	</li>
						<li>
							<label for='txttel'>Teléfono:</label>
							<input type='text' id='txttel' name='txttel' value='{$r1['tel']}'/>
						</li>
						<li>
							<label for='txtcel'>Celular:</label>
							<input type='text' id='txtcel' name='txtcel' value='{$r1['cel']}' required/>
						</li>
						<li><br></li>
						<div id='encabezado'><h2>Contacto en caso de emergencia</h2></div>
						<li>
							<label for='txtcon_adi'>Nombre:</label>
							<input type='text' id='txtcon_adi' name='txtcon_adi' value='{$r1['nom_con_eme']}' onBlur='validar_parentesco_con_adi(this.id,&quot;$requerido&quot;)' required/>
						</li>
						<li>
							<label for='txttel_con_adi'>Teléfono:</label>
							<input type='text' id='txttel_con_adi' name='txttel_con_adi' value='{$r1['tel_con_eme']}' required/>
						</li>
						<li>
						    <label for='txtpar_con_adi'>Parentesco:</label>
							    <select name='txtpar_con_adi' id='txtpar_con_adi' onChange='validar_otro_parentesco_con_adi(this.id,&quot;$requerido&quot;)' required>
									<option value=''>...</option>";
								$obj_bd2 = new data();
								$obj_bd2->bd_base_gen();
								$obj_bd2->bd_consultar("SELECT des FROM c61t order by id");				
								if ($obj_bd2->numregistros > 0){		
									$i=1;
									while ($i<=$obj_bd2->numregistros){
										$registro2 = $obj_bd2->bd_extraer();		  
										$des=$registro2["des"];
										$texto.="<option value='$des'";if($des==$r1['par_con_eme']){$texto.=" selected";}$texto.=">$des</option>";
										$i=$i+1;
									}
								}
						$texto.="</select>
				        </li>";
	if($r1['par_con_eme']=='Otro'){
		$texto.="		<li id='liotr_par_con_adi' style='display: block;'>";
	}else{
		$texto.="		<li id='liotr_par_con_adi' style='display: none;'>";
	}
	$texto.="				<label for='txtotr_par_con_adi' style='text-align: right;'>Cual?</label>
					        <input type='text' id='txtotr_par_con_adi' name='txtotr_par_con_adi' value='{$r1['otr_par_con_eme']}' ";if($r1['par_con_eme']=='Otro'){$texto.=" ".$requerido;}$texto.="/>
					    </li>
						<li><br></li>
						<li>
							<button type='submit' class='bot_for'><i class='fas fa-save'></i> Enviar</button>
						</li>
					</ul>
				</div>
				
			</form>";
		
		return $texto;	
	}

	function coordinacion_datos_actualizar_guardar()
	{	
		@session_start();
		$ced=$_SESSION['ced_pro'];
		$fec_exp	=trim($_POST['txtfec_exp']);
		$lug_exp	=trim($_POST['txtlug_exp']);
		$dir	=trim($_POST['txtdir']);
		$tel	=trim($_POST['txttel']);
		$cel	=trim($_POST['txtcel']);
		$pai_dir=$_POST['txtpai_dir'];
		$dep_dir="";
		$ciu_dir="";
		if($pai_dir=='169'){
			$dep_dir=$_POST['txtdep_dir'];
			$ciu_dir=$_POST['txtciu_dir'];
		}
		$nom_con_eme=trim($_POST['txtcon_adi']);
		$tel_con_eme=trim($_POST['txttel_con_adi']);
		$par_con_eme=trim($_POST['txtpar_con_adi']);
		$otr_par_con_eme=trim($_POST['txtotr_par_con_adi']);
		if($nom_con_eme==""){
			$par_con_eme="";
			$otr_par_con_eme="";
		}else{
			if($par_con_eme!="Otro"){
				$otr_par_con_eme="";	
			}
		}


		$obj_bd = new data();
		switch ($_SESSION['categoria']) {
			case "maestros":
				$tabla="m20t";
				$tabla1="m02t";
				break;
			case "rector":
				$tabla="m20t";
				$tabla1="m02t";
				break;
			case "empleados":
				$tabla="m28t";
				$tabla1="m09t";			
				break;
		}
		$obj_bd->bd_consultar("Select * from ".$tabla." where (ced_pro='$ced')");
		if ($obj_bd->numregistros > 0)
		{
			$obj_bd2 	= new data();
			$condicion 	= "ced_pro='$ced'"; 
			$valores	= "dir='$dir', tel='$tel', cel='$cel', pai_dir='$pai_dir', dep_dir='$dep_dir', ciu_dir='$ciu_dir', act_dat='1', nom_con_eme='$nom_con_eme', tel_con_eme='$tel_con_eme', par_con_eme='$par_con_eme', otr_par_con_eme='$otr_par_con_eme'"; 
			$obj_bd2->bd_modificar_cond($tabla,$valores,$condicion);

			$condicion 	= "ced_pro='$ced'"; 
			$valores	= "fec_exp='$fec_exp', lug_exp='$lug_exp'"; 
			$obj_bd2->bd_modificar_cond($tabla1,$valores,$condicion);

			$texto='MODIFICACIÓN '.$_SESSION['categoria'].'. \\n \\n Los datos se han actualizado de forma satisfactoria';
		}else{	
			$obj_bd 	= new data();
			$campos 	= "ced_pro, dir, tel, cel, pai_dir, dep_dir, ciu_dir, act_dat, nom_con_eme, tel_con_eme, par_con_eme, otr_par_con_eme"; 
			$valores	= "'$ced', '$dir', '$tel', '$cel', '$pai_dir', '$dep_dir', '$ciu_dir', '1','$nom_con_eme','$tel_con_eme','$par_con_eme','$otr_par_con_eme'"; 
			$obj_bd->bd_insertar($tabla,$campos,$valores);

			$condicion 	= "ced_pro='$ced'"; 
			$valores	= "fec_exp='$fec_exp', lug_exp='$lug_exp'"; 
			$obj_bd->bd_modificar_cond($tabla1,$valores,$condicion);

			$texto='ACTUALIZACIÓN '.$_SESSION['categoria'].'. \\n \\n Los datos se han actualizado de forma satisfactoria';
		}
		
		$obj_fun= new functions();
		print "<script>alert('".$texto."')</script>";
		$pag='index';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
	}
	function coordinacion_personal_observaciones($portal)
    {
    	$obj_fun= new functions();
		$var_cp=explode(";",$_REQUEST['c']);
		$cedenc=$var_cp[0];
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$ced_mae=$obj_fun->decrypt($cedenc);
		$pag=$obj_fun->encrypt($portal."_personal_observaciones_guardar");

		$ced_usu =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];

		$pag2=$obj_fun->encrypt($portal."_personal");
		$pag3="pdf/inf_obs_per.php";
		

		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$fec_act=date('Y-m-d', time());

		$obj_bd = new data ();
		$obj_bd->bd_consultar("Select * from m09t where (ced_pro='$ced_mae')");
		if ($obj_bd->numregistros > 0)
		{		
			$registro = $obj_bd->bd_extraer();
			$ape_pro=$registro['ape_pro'];
			$nom_pro=$registro['nom_pro'];
			$est=$ced_mae." - ".$nom_pro." ".$ape_pro;
			$texto = "<div id='encabezado'><h2>Observador del Personal $ano</h2></div>
						<form name='frming_obs_est' action='page.php?p=$pag&f=$fec&e=$ced_mae' method='post' enctype='multipart/form-data'>
						<div id='formulario'>
							<ul>
								<li>
									<label for='txtest2'>Empleado</label>
									<input type='text' id='txtest2' value='$est' name='txtest2' required disabled='disabled'/>
								</li>
							</ul>
						</div>
						<fieldset id='fiel' style:'background=#fff'>
							";
						$obj_bd2 = new data ();
						$obj_bd2->bd_consultar("Select * from v39t where (ced_mae='$ced_mae') order by fec");
						$i=1;
				
						while ($i<=$obj_bd2->numregistros)
						{	
							$registro2 = $obj_bd2->bd_extraer();
							$id=$registro2['id'];
							$ced_mae=$registro2['ced_mae'];
							$obs=$registro2['obs'];
							$fec=$registro2['fec'];
							$tip=$registro2['tip'];
							$usu=$registro2['usu'];
							$nom_usu=$registro2['nom_usu'];
							$cp=$ced_mae;

							$texto.="<div>
									  <input type='hidden' name='txtid".$i."' id='txtid".$i."' value='".$id."'>

									  <input type='checkbox' name='chk".$i."' id='chk".$i."' value='1' title='Al desactivar esta casilla no se incluirá la observación' checked ";if($usu!=$ced_usu){$texto.=" onChange='return false;'";}$texto.="/><label for='chk".$i."' id='lblchk".$i."' title='Al desactivar esta casilla no se incluirá la observación'><span></span></label>
									  <input type='date' name='txtfec".$i."' id='txtfec".$i."' value='".$fec."'";if($tip=="1"){$texto.=" style='background:#F9FE3D'";}if($usu!=$ced_usu){$texto.=" readonly";}$texto.=">";
							if($usu!=$ced_usu){
								$texto.="<input type='text' name='txttip".$i."' id='txttip".$i."' ";if($tip=="0"){$texto.="value='Falta'";}else{$texto.="value='Felicitación' style='background:#F9FE3D'";}$texto.=" readonly>";
							}else{
								$texto.="
									  <select name='txttip".$i."' id='txttip".$i."'";if($tip=="1"){$texto.=" style='background:#F9FE3D'";}$texto.=">
										<option value='0'";if($tip=="0"){$texto.=" selected";}$texto.=">Falta</option>
										<option value='1'";if($tip=="1"){$texto.=" selected";}$texto.=">Felicitación</option>
										<option value='2'";if($tip=="2"){$texto.=" selected";}$texto.=">Otro</option>	
									  </select>";
							}		  
							$texto.=" <textarea rows='4' id='txtobs".$i."' name='txtobs".$i."' title='Digitado por ".$nom_usu."'";if($tip=="1"){$texto.=" style='width:100%;background:#F9FE3D'";}else{$texto.=" style='width:100%;'";}if($usu!=$ced_usu){$texto.=" readonly";}$texto.=">$obs</textarea>
									 </div>
									  ";
							
							$i+=1;
						}
						
						$i=$i-1;
					$texto.="<input name='txtcon' type='hidden' value='".$i."'/>
							<button type='button' class='bot_for' name = 'agregar' onclick='observacion_maestro_crear(this, &quot;$fec_act&quot;)'>Agregar Observación</button>
							<button type='button' class='bot_for' name = 'agregar' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'>Imprimir</button>
						</fieldset>
					";
					$mensaje="¿Desea Salir?";
					$texto.="<button type='submit' class='bot_for' name = 'submit'>Guardar</button>
							 <button type='button' class='bot_for' name = 'cancelar' onclick='javascript:abrir_enlace(&quot;$pag2&quot;,&quot;$mensaje&quot;)'>Cancelar</button>
								  ";
					
					
			$texto.="</form>";
		}
		
		return $texto;
	}

	function coordinacion_personal_observaciones_guardar($portal)
	{
		@session_start();
		$ced_usu =$_SESSION['ced_pro'];
		$nom_usu =$_SESSION['nom_pro']." ".$_SESSION['ape_pro'];
		date_default_timezone_set("America/Bogota");
		$hor_cre=date('h:i', time());
		$fec_cre=date('Y-m-d', time());

		$ced_mae=$_REQUEST['e'];

		$con=$_POST['txtcon'];

		$i=1;
		$j=1;
		while ($i<=$con)
		{	
			$chkdes=$_POST['chk'.$i];
			$id=$_POST['txtid'.$i];
			$obs=$_POST['txtobs'.$i];
			$fec=$_POST['txtfec'.$i];
			$tip=$_POST['txttip'.$i];
						
			if($chkdes=='1')
			{
				if($obs!='')
				{
					if($id!=0)
					{
						$obj_bd2 = new data ();
						$condicion="(id='$id')";
						$valores="fec='$fec', tip='$tip', obs='$obs'";
						$obj_bd2->bd_modificar_cond('v39t',$valores,$condicion);
					}
					else
					{
						$obj_bd = new data ();
						$campos="ced_mae, fec, tip, obs, usu, nom_usu, fec_cre, hor_cre";
						$valores="'$ced_mae', '$fec', '$tip', '$obs', '$ced_usu', '$nom_usu', '$fec_cre', '$hor_cre'";
						$obj_bd->bd_insertar('v39t',$campos,$valores);
						$j+=1;
					}
				}
			}
			else
			{

				if($id!=0)
				{
					$obj_bd2 = new data ();
					$condicion="(id='$id')";
					$obj_bd2->bd_eliminar_cond('v39t',$condicion);
				}
			}
			$i+=1;
		}
		//exit;
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt($portal."_personal");
		print "<script>window.location='page.php?p=$pag'</script>";
	}

	function coordinacion_mosaicos($portal)
    {	
    	@session_start();
    	$obj_fun= new functions();
    	
		if(isset($_REQUEST["cp"])){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$gru=$var_cp[0];
		}else{
			if(isset($_REQUEST['g'])){
				$gru=$_REQUEST['g'];
			}
		}
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];	
		
		$cp=$gru.";";

		$mat_niv=explode("-",$gru);
		$nivel=$mat_niv[0];

		$obj_bd = new data ();
		$obj_bd1 = new data ();
		$obj_bd2 = new data();
		$obj_bd2->bd_base_gen();
		$obj_bd2->bd_consultar("SELECT * from m27t where (niv='$nivel')");
		if($obj_bd2->numregistros>0){
			$registro2 = $obj_bd2->bd_extraer();
			$valor_nivel=$registro2['val'];
		}

		$ano=$_SESSION['ano_lec'];
		
		$pag=$obj_fun->encrypt($portal.'_mapa_guardar');
		$pag_act=$obj_fun->encrypt($portal.'_mosaicos');

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec_act=date('Y-m-d', time());
			
		

		$texto = "
		<div id='encabezado_calendario' style='text-align: left;'>
			<h2 style='width: 100%';>
				<div style='display: inline-block; width: 40%; text-align: left;'>Mosaico de Grupo $ano </div>
				<div style='display: inline-block; width: 20%;'>Grupo ";
		
		$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");
		
		if ($obj_bd->numregistros > 0){		
			$texto.="<select name='cbogrupos' id='cbogrupos' onChange='cambiar_grupo_mapa(this.id,&quot;$pag_act&quot;)'>";
			$i=1;
			while ($i<=$obj_bd->numregistros){
				$registro = $obj_bd->bd_extraer();
				if(($i==1)&&($gru=='')){
					$gru=$registro["gru"];
				}		  
				$grupo=$registro["gru"];
				$texto.="<option value='$grupo' ";if($gru==$grupo){$texto.="selected";}$texto.=">$grupo</option>";
				$i=$i+1;
			}
		}
		else{
			$texto.= "<select disabled='disabled' name='cbogrupos' id='cbogrupos'>";		
			$texto.= "	<option value='0'>No hay grupos...</option>";
		}
		
		$elemento_imprimir='mosaico';
		$texto.="	</select>
				</div>
				<div style='display: inline-block; width: 35%; text-align: right;'>
					<button type='button' class='bot_for' id='imprimir' title='Imprimir' onclick='imprimirElemento(&quot;$elemento_imprimir&quot;)'><i class='fa fa-print fa-fw'></i></button>
				</div>
			</h2>
			<input name='txtced' type='hidden' value='$ced'/>
			<input name='txthoy' type='hidden' value='$fec'/>
			<input name='txtgru' type='hidden' value='$gru'/>
			<input name='txtasi' type='hidden' value='$asi'/>
			<input name='txtpag_act' id='txtpag_act' type='hidden' value='$pag_act'/>
		</div>
		<div id='mosaico' style='margin: auto; text-align: center;'>";
		
		$max_col=6;
		$max_fil=0;
		$texto.="
			<ul id='titulos_mosaico'>
				<li style='width: 100%; text-align: center; font-weight: bold; height: 30px;'>";if(($_SESSION['nom_usu']=='admin')||(($_SESSION['categoria']=='empleados')&&($_SESSION['tip']=='15'))){$texto.="Para rotar haga click sobre la imagen";}$texto.="</li>
			</ul>";
		$obj_bd1->bd_consultar("SELECT cod_est, ape_est, nom_est from m10t where (mat='1') and (can='') and (gru='$gru') order by ape_est, nom_est");
		if($obj_bd1->numregistros>0){
			$max_fil=($obj_bd->numregistros - $obj_bd->numregistros % $max_col) / $max_col;
			if(($obj_bd->numregistros % $max_col)!=0){
				$max_fil++;
			}
			$clase="fila_desactivado";
			$fila=1;
			$columna=1; //columna
			$texto.="
			<ul id='filas_mosaico'>
				<li class='$clase' style='width: 30px; height:200px;'>$fila</li>";
			$j=1;
			$Ancho = 200;                                   
	        $Alto = 300;
	        $z =round(200*$Ancho/$Alto);
			while($j<=$obj_bd1->numregistros){
				$registro1 = $obj_bd1->bd_extraer();
				$cod_est=$registro1['cod_est'];
				$mat_nom=explode(" ",$registro1['nom_est']);
				$mat_ape=explode(" ",$registro1['ape_est']);
				$nom_est1="";
				$nom_est="";
				$nom_est1=$mat_ape[0];
				if(count($mat_ape)>1){
					$nom_est1.=" ".substr($mat_ape[1],0,1);
				}
				$nom_est1.=" ".$mat_nom[0];
				if(count($mat_nom)>1){
					$nom_est1.=" ".substr($mat_nom[1], 0,1);
				}
				//$nom_est1=substr($nom_est1,0,18);
				$nom_est=$registro1['ape_est']." ".$registro1['nom_est'];

				$clase="fila_desactivado";
				$arrastrable='false';
				$col_are='#ffffff';
				
				$archivo="img/fotos_".$_SESSION['ie']."/".$cod_est.".JPG";
				if(!file_exists($archivo)){
					$archivo="img/fotos_".$_SESSION['ie']."/".$cod_est.".jpg";
					if(!file_exists($archivo)){
						$archivo="";
					}
				}
		        if($archivo!=""){
		        	$Proporciones_Archivo = getimagesize($archivo);     
			        $Ancho = $Proporciones_Archivo[0];                                   
			        $Alto = $Proporciones_Archivo[1];
			        $z =round(200*$Ancho/$Alto);
			        $texto.="<li id='".$gru."_".$i."_".$j."' class='$clase' style='background: ".$col_are."; height:200px; width:".$z."px;'>
			        			<div id='foto_formulario' style='width: 100%;'>
									<div id='foto' style='position:relative'>
										";if(($_SESSION['nom_usu']=='admin')||(($_SESSION['categoria']=='empleados')&&($_SESSION['tip']=='15'))){$texto.="<a href='page.php?p=".$obj_fun->encrypt('coordinacion_mosaicos_rotar_fotos')."&c=".$cod_est."&cp=".$gru."'>";}$texto.="<img title='".$cod_est." -".$nom_est."' src='".$archivo."?".filemtime($archivo)."' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;' width='100%' />
										";if(($_SESSION['nom_usu']=='admin')||(($_SESSION['categoria']=='empleados')&&($_SESSION['tip']=='15'))){$texto.="</a>";}$texto.="
									</div>
								</div>";
				}else{
			        $texto.="<li id='".$gru."_".$i."_".$j."' class='$clase' style='background: ".$col_are."; height:200px; width:".$z."px;'>
			        			<div id='foto_formulario' style='width: 100%;'>
									<div id='foto' style='position:relative'>
										<img title='".$cod_est." -".$nom_est."' src='".$archivo."' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%'  height='90%' />
									</div>
								</div>";
				}				
				$texto.="	<div id='nom_est'>$nom_est1</div>";
				$texto.="</li>
						<li style='width: 2px;border: none;'> </li>";
				$columna++;		
				$j++;
				if(($columna>$max_col)&&($j<=$obj_bd1->numregistros)){
					$columna=1;
					$fila++;
					$texto.="
					</ul>
					<ul id='filas_mosaico'>
						<li class='$clase' style='width: 30px; height:200px;'>$fila</li>";
				}			
			}
			for($i=$columna;$i<=$max_col;$i++){
				$texto.="<li id='".$gru."_".$i."_".$j."' class='$clase' style='background: ".$col_are."; height:200px; width:".$z."px;'>";
				$texto.="</li>
						<li style='width: 2px;border: none;'> </li>";
			}
			$texto.="
			</ul>
			<ul>
				<li style='height: 2px;border: none;'>.</li>
			</ul>";
		}
			
		$texto .= "
			<ul id='titulos_mapa'>
				<li style='width: 100%; text-align: center; font-weight: bold; height: 30px;'></li>
			</ul>";
		
		$texto .= "
		</div>
		";

		return $texto;
	}

	function coordinacion_mosaicos_rotar_fotos(){
		$cod_est=$_REQUEST['c'];
		$directorio = 'img/fotos_'.$_SESSION['ie'].'/';
		$directorio_min = 'img/fotos_'.$_SESSION['ie'].'/miniaturas/';
		
		$archivo_origen=$directorio.$cod_est.".JPG";
		if(!file_exists($archivo_origen)){
			$archivo_origen=$directorio.$cod_est.".jpg";
			if(!file_exists($archivo_origen)){
				$archivo_origen="";
			}
		}
		if($archivo_origen!=""){
			$Origen = imagecreatefromjpeg($archivo_origen);
			$image_rotate = imagerotate($Origen, 90, 0);
			imagejpeg($image_rotate, $archivo_origen,75);
		}

		$archivo_origen=$directorio_min.$cod_est.".JPG";
		if(!file_exists($archivo_origen)){
			$archivo_origen=$directorio_min.$cod_est.".jpg";
			if(!file_exists($archivo_origen)){
				$archivo_origen="";
			}
		}
		if($archivo_origen!=""){
			$Origen = imagecreatefromjpeg($archivo_origen);
			$image_rotate = imagerotate($Origen, 90, 0);
			imagejpeg($image_rotate, $archivo_origen,75);
		}
		/*return $texto;*/
		$cp=$_REQUEST['cp'];
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("coordinacion_mosaicos");
		print "<script>window.location='page.php?p=$pag&cp=$cp'</script>";
	}

	
	function coordinacion_mosaicos_personal()
    {	
    	@session_start();
    	$obj_fun= new functions();
    	
    	$gru='0';
		if(isset($_REQUEST["cp"])){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$gru=$var_cp[0];
		}else{
			if(isset($_REQUEST['g'])){
				$gru=$_REQUEST['g'];
			}
		}
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];	
		
		$cp=$gru.";";

		$mat_niv=explode("-",$gru);
		$nivel=$mat_niv[0];

		$obj_bd = new data ();
		$obj_bd1 = new data ();
		$obj_bd2 = new data();
		$obj_bd2->bd_base_gen();
		$obj_bd2->bd_consultar("SELECT * from m27t where (niv='$nivel')");
		if($obj_bd2->numregistros>0){
			$registro2 = $obj_bd2->bd_extraer();
			$valor_nivel=$registro2['val'];
		}

		$ano=$_SESSION['ano_lec'];
		
		$pag=$obj_fun->encrypt('coordinacion_mapa_guardar');
		$pag_act=$obj_fun->encrypt('coordinacion_mosaicos_personal');

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec_act=date('Y-m-d', time());
			
		

		$texto = "
		<div id='encabezado_calendario' style='text-align: left;'>
			<h2 style='width: 100%';>
				<div style='display: inline-block; width: 40%; text-align: left;'>Mosaico Personal Administrativo $ano </div>
				<div style='display: inline-block; width: 20%;'> ";
		$elemento_imprimir='mosaico';
		
		$texto.="	
				</div>
				<div style='display: inline-block; width: 35%; text-align: right;'>
					<button type='button' class='bot_for' id='imprimir' title='Imprimir' onclick='imprimirElemento(&quot;$elemento_imprimir&quot;)'><i class='fa fa-print fa-fw'></i></button>
				</div>
			</h2>
			<input name='txtced' type='hidden' value='$ced'/>
			<input name='txthoy' type='hidden' value='$fec'/>
			<input name='txtgru' type='hidden' value='$gru'/>
			<input name='txtasi' type='hidden' value='$asi'/>
			<input name='txtpag_act' id='txtpag_act' type='hidden' value='$pag_act'/>
		</div>
		<div id='mosaico' style='margin: auto; text-align: center;'>";
		
		$max_col=6;
		$max_fil=0;
		$texto.="
			<ul id='titulos_mosaico'>
				<li style='width: 100%; text-align: center; font-weight: bold; height: 30px;'>";if(($_SESSION['nom_usu']=='admin')||(($_SESSION['categoria']=='empleados')&&($_SESSION['tip']=='15'))){$texto.="Para rotar haga click sobre la imagen";}$texto.="</li>
			</ul>";
		$obj_bd1->bd_consultar("SELECT ced_pro, ape_pro, nom_pro from m09t order by ape_pro, nom_pro");
		if($obj_bd1->numregistros>0){
			$max_fil=($obj_bd->numregistros - $obj_bd->numregistros % $max_col) / $max_col;
			if(($obj_bd->numregistros % $max_col)!=0){
				$max_fil++;
			}
			$clase="fila_desactivado";
			$fila=1;
			$columna=1; //columna
			$texto.="
			<ul id='filas_mosaico'>
				<li class='$clase' style='width: 30px; height:200px;'>$fila</li>";
			$j=1;
			$Ancho = 200;                                   
	        $Alto = 300;
	        $z =round(200*$Ancho/$Alto);
			while($j<=$obj_bd1->numregistros){
				$registro1 = $obj_bd1->bd_extraer();
				$ced_pro=$registro1['ced_pro'];
				$mat_nom=explode(" ",$registro1['nom_pro']);
				$mat_ape=explode(" ",$registro1['ape_pro']);
				$nom_pro1="";
				$nom_pro="";
				$nom_pro1=$mat_ape[0];
				if(count($mat_ape)>1){
					$nom_pro1.=" ".substr($mat_ape[1],0,1);
				}
				$nom_pro1.=" ".$mat_nom[0];
				if(count($mat_nom)>1){
					$nom_pro1.=" ".substr($mat_nom[1], 0,1);
				}
				//$nom_pro1=substr($nom_pro1,0,18);
				$nom_pro=$registro1['ape_pro']." ".$registro1['nom_pro'];

				$clase="fila_desactivado";
				$arrastrable='false';
				$col_are='#ffffff';
				
				$archivo="img/fotos_".$_SESSION['ie']."/".$ced_pro.".JPG";
				if(!file_exists($archivo)){
					$archivo="img/fotos_".$_SESSION['ie']."/".$ced_pro.".jpg";
					if(!file_exists($archivo)){
						$archivo="";
					}
				}
		        if($archivo!=""){
		        	$Proporciones_Archivo = getimagesize($archivo);     
			        $Ancho = $Proporciones_Archivo[0];                                   
			        $Alto = $Proporciones_Archivo[1];
			        $z =round(200*$Ancho/$Alto);
			        $texto.="<li id='".$gru."_".$i."_".$j."' class='$clase' style='background: ".$col_are."; height:200px; width:".$z."px;'>
			        			<div id='foto_formulario' style='width: 100%;'>
									<div id='foto' style='position:relative'>
										";if(($_SESSION['nom_usu']=='admin')||(($_SESSION['categoria']=='empleados')&&($_SESSION['tip']=='15'))){$texto.="<a href='page.php?p=".$obj_fun->encrypt('coordinacion_mosaicos_rotar_fotos_personal')."&c=".$ced_pro."&cp=".$gru."'>";}$texto.="<img title='".$ced_pro." -".$nom_pro."' src='".$archivo."?".filemtime($archivo)."' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;' width='100%' />
										";if(($_SESSION['nom_usu']=='admin')||(($_SESSION['categoria']=='empleados')&&($_SESSION['tip']=='15'))){$texto.="</a>";}$texto.="
									</div>
								</div>";
				}else{
			        $texto.="<li id='".$gru."_".$i."_".$j."' class='$clase' style='background: ".$col_are."; height:200px; width:".$z."px;'>
			        			<div id='foto_formulario' style='width: 100%;'>
									<div id='foto' style='position:relative'>
										<img title='".$ced_pro." -".$nom_pro."' src='".$archivo."' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%'  height='90%' />
									</div>
								</div>";
				}				
				$texto.="	<div id='nom_est'>$nom_pro1</div>";
				$texto.="</li>
						<li style='width: 2px;border: none;'> </li>";
				$columna++;		
				$j++;
				if(($columna>$max_col)&&($j<=$obj_bd1->numregistros)){
					$columna=1;
					$fila++;
					$texto.="
					</ul>
					<ul id='filas_mosaico'>
						<li class='$clase' style='width: 30px; height:200px;'>$fila</li>";
				}			
			}
			for($i=$columna;$i<=$max_col;$i++){
				$texto.="<li id='".$gru."_".$i."_".$j."' class='$clase' style='background: ".$col_are."; height:200px; width:".$z."px;'>";
				$texto.="</li>
						<li style='width: 2px;border: none;'> </li>";
			}
			$texto.="
			</ul>
			<ul>
				<li style='height: 2px;border: none;'>.</li>
			</ul>";
		}
			
		$texto .= "
			<ul id='titulos_mapa'>
				<li style='width: 100%; text-align: center; font-weight: bold; height: 30px;'></li>
			</ul>";
		
		$texto .= "
		</div>
		";

		return $texto;
	}

	function coordinacion_mosaicos_rotar_fotos_personal(){
		$cod_est=$_REQUEST['c'];
		$directorio = 'img/fotos_'.$_SESSION['ie'].'/';
		$directorio_min = 'img/fotos_'.$_SESSION['ie'].'/miniaturas/';
		
		$archivo_origen=$directorio.$cod_est.".JPG";
		if(!file_exists($archivo_origen)){
			$archivo_origen=$directorio.$cod_est.".jpg";
			if(!file_exists($archivo_origen)){
				$archivo_origen="";
			}
		}
		if($archivo_origen!=""){
			$Origen = imagecreatefromjpeg($archivo_origen);
			$image_rotate = imagerotate($Origen, 90, 0);
			imagejpeg($image_rotate, $archivo_origen,75);
		}

		$archivo_origen=$directorio_min.$cod_est.".JPG";
		if(!file_exists($archivo_origen)){
			$archivo_origen=$directorio_min.$cod_est.".jpg";
			if(!file_exists($archivo_origen)){
				$archivo_origen="";
			}
		}
		if($archivo_origen!=""){
			$Origen = imagecreatefromjpeg($archivo_origen);
			$image_rotate = imagerotate($Origen, 90, 0);
			imagejpeg($image_rotate, $archivo_origen,75);
		}
		/*return $texto;*/
		$cp=$_REQUEST['cp'];
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("coordinacion_mosaicos_personal");
		print "<script>window.location='page.php?p=$pag&cp=$cp'</script>";
	}
}
?>