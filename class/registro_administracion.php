<?php

class registro_administracion extends sources{
	
	function administracion_solicitudes(){
		$obj_fun = new functions();
		$pag=$obj_fun->encrypt('administracion_solicitudes_mantenimiento');
		$pag1=$obj_fun->encrypt('administracion_solicitudes_insumos');
		$pag2=$obj_fun->encrypt('administracion_solicitudes_reservas');

		$texto.="<div id='encabezado'><h2>CENTRO DE SERVICIOS</h2></div>";
		$texto.="<div id='formulario'>
						<ul>";   	
		$texto.="			<li>
								<button type='button' class='bot_for' id='btnmantenimiento' onclick='abrir_enlace(&quot;$pag&quot;)'><i class='fa fa-house-damage fa-fw'></i> Mantenimiento / Reparaci&oacute;n</button>
							</li>
	   						<li><br></li>";
	   	$texto.="			<li>
								<button type='button' class='bot_for' id='btnmantenimiento' onclick='abrir_enlace(&quot;$pag1&quot;)'><i class='fa fa-flask fa-fw'></i> Insumos / Suministros</button>
							</li>
	   						<li><br></li>";
	   	$texto.="			<li>
								<button type='button' class='bot_for' id='btnmantenimiento' onclick='abrir_enlace(&quot;$pag2&quot;)'><i class='fa fa-bell fa-fw'></i> Reservas </button>
							</li>
	   						<li><br></li>";
		$texto.="		</ul>
			    </div>";

		return $texto;

	}

	function administracion_solicitudes_mantenimiento(){
		$ced=$_POST['txtbus'];
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced_pro=$_SESSION['ced_pro'];
		$usu=$_SESSION['usu'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$cat=$_SESSION['categoria'];

		$per_act=$this->buscar_periodo();
		$letra=$_REQUEST['l'];
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('administracion_solicitudes_mantenimiento');
		$pag1=$obj_fun->encrypt('administracion_solicitudes_mantenimiento_crear');
		$pag2=$obj_fun->encrypt('administracion_solicitudes_mantenimiento_consultar');
		$pag3=$obj_fun->encrypt('administracion_solicitudes_mantenimiento_listados');

		$cp="";

		$texto="<div id='superior_lista'>";
		$obj_bd = new data ();
		$obj_bd->bd_consultar("SELECT cal_sol FROM v40t WHERE ced_sol='".$_SESSION['ced']."' and rea='1' and cal_sol='0'");
		if ($obj_bd->numregistros == 0){	
			$texto.="<div id='superior_lista_boton1'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag1&quot;)'><i class='fa fa-plus fa-fw'></i> Crear Solicitud</button></div>";
		}
		if(($tip=="9")||($_SESSION['jef_man']==$_SESSION['ced_pro'])){
			$texto.="<div id='superior_lista_boton2'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag2&quot;)'><i class='fa fa-eye fa-fw'></i> Consultar</button></div>";
		}
		$texto.="<div id='superior_lista_boton3'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag3&quot;)'><i class='fa fa-chart-line fa-fw'></i> Listados</button></div>";
		
		$texto.="</div>";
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

		if (($letra=='')||($letra=='%'))
		{	
			$texto.="<div id='encabezado_lista'><h2>Mantenimientos / Reparaciones Pendientes $ano</h2></div>";
		}
		else
		{
			$texto.="<div id='encabezado_lista'><h2>Mantenimientos / Reparaciones Pendientes Filtradas por $letra $ano</h2></div>";
		}
		$pre_apr_sol="";
		$dep="";
		$sql ="SELECT id, fec_sol, car, nom_sol, apr, cal_sol, est, rea, ced_sol, ced_res_asi FROM v40t where (nom_sol like '".$letra."%') and (((apr='') and (est='') and (rev='') and (ced_sol='$ced_pro')) or ((apr='1') and (rea='1') and (est='1') and (cal_sol='0') and (ced_sol='$ced_pro'))";
		if($cat=="empleados"){
			if($tip=="9"){  //administrador
				if($_SESSION['pre_apr_sol']=='1'){
					$sql.=" or ((rev='1') and (apr='') and (est=''))";
				}
			}else{
				if($_SESSION['jef_man']==$_SESSION['ced_pro']){  //jefe de mantenimiento
					$sql.=" or ((apr='1') and (est=''))";
				}else{
					if($_SESSION['jef_man']=='variable'){
						$sql.=" or ((ced_res_asi='$ced_pro') and (apr='1') and (est=''))";
					}
				}
			}
		}else{
			if($_SESSION['pre_apr_sol']=='1'){
				if($tip==1){
					$pre_apr_sol="1";
					if($sec==0){
						$sql.=" or ((rev='') and (apr='') and (est='') and ((car='Maestro') or (car='Pastoral') or (car='Desarrollo Humano')) and (sec='0'))";
					}else{
						if($sec==1){
							$sql.=" or ((rev='') and (apr='') and (est='') and ((car='Maestro') or (car='Pastoral') or (car='Desarrollo Humano')) and (sec='1'))";
						}else{
							$sql.=" or ((rev='') and (apr='') and (est='') and ((car='Maestro') or (car='Pastoral') or (car='Desarrollo Humano')))";
						}
					}
				}
			}
		}
		$sql.=")  order by fec_sol";
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd->bd_consultar($sql);		
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:15%'><h4>Fecha</h4></div>
						 <div id='col2' style='width:20%'><h4>Cargo</h4></div>
						 <div id='col3' style='width:35%'><h4>Nombre</h4></div>
						 <div id='col4' style='width:15%'><h4>Estado</h4></div>
						 ";
			if($tip=="9"){		 
				$texto.="<div id='col5' style='width:3%'><img src='img/autoriza.png' width='20' height='20' title='Señale un registro para APROBAR'></div>";
			}else{
				if($cat=="empleados"){
					if($_SESSION['jef_man']==$_SESSION['ced_pro']){
						$texto.="<div id='col5' style='width:3%'><img src='img/refresh.png' width='20' height='20' title='Señale un registro para EJECUTAR'></div>";
					}else{
						if($_SESSION['jef_man']=='variable'){
							$texto.="<div id='col5' style='width:3%'><img src='img/refresh.png' width='20' height='20' title='Señale un registro para EJECUTAR'></div>";
						}
					}
				}else{
					if($pre_apr_sol=="1"){
						$texto.="<div id='col5' style='width:3%'><img src='img/autoriza.png' width='20' height='20' title='Señale un registro para PRE-APROBAR'></div>";
					}
				}				
			}	
			$texto.="	<div id='col6' style='width:3%'><img src='img/modificar.png' width='20' height='20' title='Señale un registro para MODIFICAR'></div>
						<div id='col7' style='width:3%'><img src='img/eliminar.png' width='20' height='20' title='Señale un registro para ELIMINAR'></div>
						<div id='col8' style='width:3%'><img src='img/estrella.png' width='20' height='20' title='Señale un registro para CALIFICAR'></div>";
			
			$texto.="</li>";
			
			$pag=$obj_fun->encrypt('administracion_solicitudes_mantenimiento_aprobar');
			$pag2=$obj_fun->encrypt('administracion_solicitudes_mantenimiento_realizar');
			$pag3=$obj_fun->encrypt('administracion_solicitudes_mantenimiento_editar');
			$pag4=$obj_fun->encrypt('administracion_solicitudes_mantenimiento_eliminar');
			$pag5=$obj_fun->encrypt('administracion_solicitudes_mantenimiento_calificar');
			$pag6=$obj_fun->encrypt('administracion_solicitudes_mantenimiento_revisar');

			$men='CANCELAR';
			$mensaje='Eliminar';
			
			$i=1;
			$fondo=false;
			$fila=0;
	        $tot_ti=3;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$id=$registro["id"];
				$idenc=$obj_fun->encrypt($id);
				$fec_sol=$registro["fec_sol"];
				$car=$registro["car"];
				$nom_sol=$registro["nom_sol"];
				$apr=$registro["apr"];
				$est=$registro["est"];
				$rea=$registro["rea"];
				$cal_sol=$registro["cal_sol"];
				$clase_autorizado="id='icono_listado".$fila."_4' style='visibility : hidden;' class='ocultar' title='Pendiente por revisar'";
				if($apr=="1"){
					$estado="Aprobado";					
					if(($rea=='1')&&($est=='1')&&($cal_sol=="0")){
						$estado = "Por Calificar";
						$clase_autorizado="style='opacity:1; filter:alpha(opacity=100);' class='parpadea' name='parpadeante' title='Pendiente por revisar'";
					}
				}else{
					$estado="Pendiente";
				}
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							<div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.="";$texto.=">								
								<div id='col1' style='width:15%'>$fec_sol</div>
								<div id='col2' style='width:20%'>$car</div>
								<div id='col3' style='width:35%; text-align:left'>$nom_sol</div>
								<div id='col4' style='width:15%'>".$estado." <img ".$clase_autorizado." src='img/requerimientos.png' width='20' height='20'></div>";
				if($apr==""){
					if($registro['ced_sol']==$_SESSION['ced']){
						$texto.="<div id='col5' style='width:3%'></div>";
						$texto.="<div id='col6' style='width:3%'><a href='page.php?p=$pag3&c=$idenc'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/modificar.png' width='20' height='20' title='Modificar'></a></div>
								 <div id='col7' style='width:3%'><a href=# onclick='accion_registro(&quot;$pag4&quot;,&quot;$idenc&quot;,&quot;$mensaje&quot;,&quot;$cp&quot;)'><img id='icono_listado".$fila."_2' style='visibility : hidden;' class='ocultar' src='img/eliminar.png' width='20' height='20' title='Eliminar'></a></div>";
						$texto.="<div id='col8' style='width:3%'></div>";
					}else{
						if($cat=="empleados"){
							if($tip=="9"){
								$texto.="
								<div id='col5' style='width:3%'><a href='page.php?p=$pag&c=$idenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/autoriza.png' width='20' height='20' title='Aprobar'></a></div>";
							}else{								
								$texto.="	<div id='col5' style='width:3%'></div>";
							}
						}else{
							if($pre_apr_sol=="1"){
								$texto.="<div id='col5' style='width:3%'><a href='page.php?p=$pag6&c=$idenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/autoriza.png' width='20' height='20' title='Revisar'></a></div>";
							}else{
								$texto.="<div id='col5' style='width:3%'></div>";
							}
						}
						$texto.="<div id='col6' style='width:3%'></div>";
						$texto.="	<div id='col7' style='width:3%'></div>";
						$texto.="	<div id='col8' style='width:3%'></div>";
					}
				}else{
					//ya fue aprobada
					if($registro['ced_sol']==$_SESSION['ced_pro']){
						if(($rea=='1')&&($est=='1')&&($cal_sol=="0")){
							$texto.="<div id='col5' style='width:3%'></div>";
							$texto.="<div id='col6' style='width:3%'></div>";
							$texto.="<div id='col7' style='width:3%'></div>";
							$texto.="<div id='col8' style='width:3%'><a href='page.php?p=$pag5&c=$idenc'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/estrella.png' width='20' height='20' title='Calificar'></a></div>";
						}else{
							if($_SESSION['jef_man']==$_SESSION['ced_pro']){						
								$texto.="<div id='col5' style='width:3%'><a href='page.php?p=$pag2&c=$idenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/refresh.png' width='20' height='20' title='Ejecutar'></a></div>";
							}else{
								if($_SESSION['jef_man']=='variable'){
									if($_SESSION['ced_pro']==$registro['ced_res_asi']){
										$texto.="<div id='col5' style='width:3%'><a href='page.php?p=$pag2&c=$idenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/refresh.png' width='20' height='20' title='Ejecutar'></a></div>";
									}else{
										$texto.="<div id='col5' style='width:3%'></div>";
									}
								}else{
									$texto.="<div id='col5' style='width:3%'></div>";
								}								
							}
							$texto.="<div id='col6' style='width:3%'></div>";
							$texto.="<div id='col7' style='width:3%'></div>";
							$texto.="<div id='col8' style='width:3%'></div>";
						}
					}else{
						if($_SESSION['jef_man']==$_SESSION['ced_pro']){						
							$texto.="<div id='col5' style='width:3%'><a href='page.php?p=$pag2&c=$idenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/refresh.png' width='20' height='20' title='Ejecutar'></a></div>";
						}else{
							if($_SESSION['jef_man']=='variable'){
								if($_SESSION['ced_pro']==$registro['ced_res_asi']){
									$texto.="<div id='col5' style='width:3%'><a href='page.php?p=$pag2&c=$idenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/refresh.png' width='20' height='20' title='Ejecutar'></a></div>";
								}else{
									$texto.="<div id='col5' style='width:3%'></div>";								
								}
							}else{
								$texto.="<div id='col5' style='width:3%'></div>";
							}
						}
						$texto.="<div id='col6' style='width:3%'></div>";
						$texto.="<div id='col7' style='width:3%'></div>";
						$texto.="<div id='col8' style='width:3%'></div>";
					}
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

	function administracion_solicitudes_mantenimiento_crear()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$dia_sem=date('w', time());

		$obj_fun= new functions();

		$nombre_dias=array("Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado");
		$letra_dias=array("D", "L", "M", "X", "J", "V", "S");

		$dias_sol = explode(",",$_SESSION['dias_sol']);

		$dias_texto = array();

		foreach ($dias_sol as $letra) {
		    $pos = array_search($letra, $letra_dias);
		    if ($pos !== false) {
		        $dias_texto[] = $nombre_dias[$pos];
		    }
		}

		$cantidad = count($dias_texto);

		if ($cantidad == 1) {
		    $texto_dias = "el día ".$dias_texto[0];
		} elseif ($cantidad == 2) {
		    $texto_dias = "los días ".implode(" y ", $dias_texto);
		} else {
		    $ultimo = array_pop($dias_texto);
		    $texto_dias = "los días ".implode(", ", $dias_texto) . " y " . $ultimo;
		}

		switch ($dia_sem) {
			case '0':
				$dia_sem = "D";
				break;
			case '1':
				$dia_sem = "L";
				break;
			case '2':
				$dia_sem = "M";
				break;
			case '3':
				$dia_sem = "X";
				break;
			case '4':
				$dia_sem = "J";
				break;
			case '5':
				$dia_sem = "V";
				break;
			case '6':
				$dia_sem = "S";
				break;
		}
		$hor_ini="00:00";
		$hor_fin="23:59";
		if(isset($_SESSION['hor_sol'])){
			if($_SESSION['hor_sol']!=""){
				$mat_horas = explode("-",$_SESSION['hor_sol']);
				if($mat_horas[0]!=""){
					$hor_ini = date("H:i",strtotime($mat_horas[0].":00"));
				}
				if($mat_horas[1]!=""){
					$hor_fin = date("H:i",strtotime($mat_horas[1].":00"));
				}
			}
		}
		$texto_horas="";
		if($hor_ini!='00:00'){
			if($hor_fin!='23:59'){
				$texto_horas = ", entre las ".$hor_ini." y las ".$hor_fin;
			}else{
				$texto_horas = ", desde las ".$hor_ini;
			}
		}else{
			if($hor_fin!='23:59'){
				$texto_horas = ", hasta las ".$hor_fin;
			}
		}
		if(in_array($dia_sem,$dias_sol)){
			if(($hor >= $hor_ini) && ($hor <= $hor_fin)) {
				solicitar1:
				$pag=$obj_fun->encrypt("administracion_solicitudes_mantenimiento_guardar");
				$texto="
					<div id='encabezado'><h2>Solicitud de mantenimiento / reparación $ano</h2></div>
					<div id='formulario' style='width: 75%; display:inline-block;'>
						<form action='page.php?p=$pag' method='post' name='frm_citar' id='frm_citar' enctype='multipart/form-data'>
							<input type='hidden' id='txtnue' name='txtnue' value='1'>
							<input type='hidden' id='txtid' name='txtid' value=''>
							<ul>
								<li>
									<label for='txtfec_sol'>Fecha:</label>
									<input type='date' id='txtfec_sol' name='txtfec_sol' title='Fecha de la solicitud' maxlength='255' value='{$fec}' readonly/>
								</li>						
								<li>
									<label for='txthor_sol'>Hora:</label>
									<input type='time' id='txthor_sol' name='txthor_sol' title='Hora de la solicitud' maxlength='255' value='{$hor}' readonly/>
								</li>
								<li>
									<label for='txtdep'>Dependencia:</label>
									<select name='txtdep' id='txtdep' onChange='Agregar_opcion_select(this.id)'".$requerido." title='Dependencia'>
										  <option value=''>...</option>
										  <option value='-'>Agregar ...</option>";
								$obj_bd2 = new data ();
								$obj_bd2->bd_base_gen();
								$obj_bd2->bd_consultar("SELECT des FROM m40t WHERE des<>'' order by des");				
								if ($obj_bd2->numregistros > 0){		
									$i=1;
									while ($i<=$obj_bd2->numregistros){
										$registro2 = $obj_bd2->bd_extraer();		  
										$des=$registro2["des"];
										$texto.="<option value='$des'>$des</option>";
										$i=$i+1;
									}
								}
								$texto.="</select>
								</li>						
								<li>
							        <label for='txtpro_sol'>Tipo:</label>
							        <select name='txtpro_sol' id='txtpro_sol' onChange='Agregar_opcion_select(this.id)'".$requerido." title='Mantenimiento, Reparación, Limpieza, etc'>
										  <option value=''>...</option>
										  <option value='-'>Agregar ...</option>";
								$obj_bd2 = new data ();
								$obj_bd2->bd_base_gen();
								$obj_bd2->bd_consultar("SELECT des FROM m39t WHERE des<>'' order by des");				
								if ($obj_bd2->numregistros > 0){		
									$i=1;
									while ($i<=$obj_bd2->numregistros){
										$registro2 = $obj_bd2->bd_extraer();		  
										$des=$registro2["des"];
										$texto.="<option value='$des'>$des</option>";
										$i=$i+1;
									}
								}
								$texto.="</select>
						        </li>
								<li>
									<label for='txtdes' style='vertical-align:top;'>Descripción de la solicitud:</label>
									<textarea id='txtdes' name='txtdes' style='height:15%;' Title='Descripción del daño, avería, mantenimiento o solicitud.' placeholder='Escriba aquí la descripción de la solicitud.'></textarea>
								</li>
								<li>
									<label for='txtarc' style='vertical-align:top;'>Adjuntar Imagen (opcional):</label>
									<input type='file' name='txtarc' id='txtarc' accept='image/*'>
								</li>
								<li><br></li>
								<li>
									<button type='button' id='btnenviar' name='btnenviar' class='bot_for' onclick='guardar_mantenimiento(this.form,this.id)'><i class='fas fa-save'></i>  Enviar</button>
								</li> 
							</ul>
						</form>
					</div>		
				";
				$texto.="
					<div id='foto_formulario'>
						<div id='foto' style='position:relative'>
							<img src='../img/fotos_".$_SESSION['ie']."/".$ced.".JPG' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
						</div>
					</div>";
			}else{
				if($_SESSION['tip_dia_sol'][0]=='0'){
					goto solicitar1;
				}
				
				$texto="<div id='encabezado'><h2>Solicitud de mantenimiento / reparación $ano</h2></div>";
				$texto.="<div id='formulario'>
						<ul>
						<li><label>Estimado educador,</label></li>
						<li><label style='width:100%;'>Le recordamos que las solicitudes únicamente se podrán realizar ".$texto_dias.$texto_horas.".
			Agradecemos su comprensión y colaboración para el cumplimiento de este lineamiento.</label>
						</li>
						</ul>";
			}
		}else{
			if($_SESSION['tip_dia_sol'][0]=='0'){
				goto solicitar1;
			}
			$texto="<div id='encabezado'><h2>Solicitud de mantenimiento / reparación $ano</h2></div>";
			$texto.="<div id='formulario'>
						<ul>
						<li><label>Estimado educador,</label></li>
						<li><label style='width:100%;'>Le recordamos que las solicitudes únicamente se podrán realizar ".$texto_dias.$texto_horas.".
			Agradecemos su comprensión y colaboración para el cumplimiento de este lineamiento.</label>
						</li>
						</ul>";

		}
		return $texto;	
	}

	function administracion_solicitudes_mantenimiento_guardar()
	{	
		@session_start();
		$ced =$_SESSION['ced_pro'];
		$cor_pro =$_SESSION['cor_pro'];
		$ape_pro = $_SESSION['ape_pro'];
		$nom_pro = $_SESSION['nom_pro'];
		$nom_sol = $nom_pro." ".$ape_pro;

		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$categoria=$_SESSION['categoria'];
		$car=$_SESSION['cargo'];

		$obj_fun= new functions();

		$nue 		=trim($_POST['txtnue']);
		$id 		=trim($_POST['txtid']);
		$fec_sol 	=trim($_POST['txtfec_sol']);
		$hor_sol 	=trim($_POST['txthor_sol']);
		$dep 		=trim($_POST['txtdep']);
		$pro_sol 	=trim($_POST['txtpro_sol']);		
		$des		=addslashes(trim($_POST['txtdes']));
		$apr 		='';
		$nom_arc    ='';
		$rev 		='';
		$usu_rev	='';
		$fec_rev	='0000-00-00 00:00:00';
		if (($_SERVER['REQUEST_METHOD'] == 'POST') and isset($_FILES['txtarc'])){
			$carpeta = 'uploads/';
			if(!file_exists($carpeta)){
			  mkdir($carpeta);
			}
			$carpeta = 'uploads/'.$_SESSION['ie'].'/';
			if(!file_exists($carpeta)){
			  mkdir($carpeta);
			}
			$carpeta = 'uploads/'.$_SESSION['ie'].'/solicitudes/';
			if(!file_exists($carpeta)){
			  mkdir($carpeta);
			}
			$carpeta = 'uploads/'.$_SESSION['ie'].'/solicitudes/'.$ced."/";
			if(!file_exists($carpeta)){
			  mkdir($carpeta);
			}
			$nombre_archivo = basename($_FILES['txtarc']['name']);
			if($nombre_archivo!=''){ 
				$tipo_archivo = $_FILES['txtarc']['type']; 
				$tamano_archivo = $_FILES['txtarc']['size'];
				$tmp_archivo=$_FILES['txtarc']['tmp_name'];
				$destino=$carpeta.$nombre_archivo;
				if(file_exists($destino)){
					unlink($destino);
				}
				$estado = "";
				if(move_uploaded_file($tmp_archivo, $destino)){
					$nom_arc=$nombre_archivo;
					$Proporciones_Archivo = getimagesize($destino);     
			        $Ancho = $Proporciones_Archivo[0];                                   
			        $Alto = $Proporciones_Archivo[1];
			        $proporcion=$Alto/$Ancho*800;
			        if($Ancho>800){
			          $Nueva_Imagen = imagecreatetruecolor(800, $proporcion);     
			          switch ($tipo_archivo) {
			          	case 'image/jpeg':
			          		$Origen = imagecreatefromjpeg($destino);           
			          		imagecopyresized($Nueva_Imagen, $Origen, 0, 0, 0, 0, 800, $proporcion, $Ancho, $Alto);
			          		imagejpeg($Nueva_Imagen, $destino, 75);
			          		break;
			          	case 'image/png':
			          		$Origen = imagecreatefrompng($destino);           
			         
			          		imagealphablending($Nueva_Imagen, false);
							imagesavealpha($Nueva_Imagen,true);
							$transparency = imagecolorallocatealpha($Nueva_Imagen, 255, 255, 255, 127);
							imagefilledrectangle($Nueva_Imagen, 0, 0, 800, $proporcion, $transparency);
							imagecopyresampled($Nueva_Imagen, $Origen, 0, 0, 0, 0, 800, $proporcion, $Ancho, $Alto);
							imagepng($Nueva_Imagen,$destino);

			          		break;
			          	case 'image/gif':
			          		$Origen = imagecreatefromgif($destino);           
			          		imagecopyresized($Nueva_Imagen, $Origen, 0, 0, 0, 0, 800, $proporcion, $Ancho, $Alto);
			          		imagegif($Nueva_Imagen, $destino, 75);
			          		break;
			          }
			        }
				}else{
					$texto='ADVERTENCIA!. \\n \\n El archivo adjunto NO se ha podido subir.';
					print "<script>alert('".$texto."')</script>";
				}
			}
		}
		
		$obj_bd = new data();
		$obj_bd1 = new data ();
		$obj_bd2 = new data ();
		$obj_bd2->bd_base_gen();

		$cor_adm="";
		if($tip!="9"){
			if($_SESSION['pre_apr_sol']==''){
				$obj_bd1->bd_consultar("SELECT * from m09t where (tip='9')");
				if ($obj_bd1->numregistros>0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$cor_adm=$registro1['cor_pro'];				
				}
			}else{
				if($_SESSION['categoria']=="maestros"){
					if($tip=="1"){
						$rev='1';
						$usu_rev = $nom_pro." ".$ape_pro;
						$fec_rev = date('Y-m-d H:i:s',time());
						$obj_bd1->bd_consultar("SELECT * from m09t where (tip='9')");
						if ($obj_bd1->numregistros>0)
						{
							$registro1 = $obj_bd1->bd_extraer();
							$cor_adm=$registro1['cor_pro'];				
						}
					}else{						
						$obj_bd1->bd_consultar("SELECT * from m02t where (tip='1') and ((sec='{$sec}')or(sec='2'))");
						if ($obj_bd1->numregistros>0){
							$i=0;
							while($i<$obj_bd1->numregistros){
								$registro1 = $obj_bd1->bd_extraer();
								if($i!=0){$cor_adm.=",";}
								$cor_adm.=$registro1['cor_pro'];
								$i++;
							}				
						}
					}
				}else{
					$rev='1';
					$obj_bd1->bd_consultar("SELECT * from m09t where (tip='9')");
					if ($obj_bd1->numregistros>0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						$cor_adm=$registro1['cor_pro'];				
					}
				}
			}
		}else{
			$apr='1';
		}
		$obj_bd->bd_consultar("Select * from v40t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$num = $registro['id'];

			$archivo="uploads/".$_SESSION['ie']."/solicitudes/".$ced."/".$registro['nom_arc'];
			if(file_exists($archivo)){
				unlink($archivo);
			}

			if($nom_arc!=""){				
				$condicion="id='".$registro['id']."'";
				$valores="dep = '$dep', pro_sol = '$pro_sol', des = '$des', nom_arc='$nom_arc'";
				$obj_bd->bd_modificar_cond("v40t",$valores,$condicion);
			}else{
				$condicion="id='".$registro['id']."'";
				$valores="dep = '$dep', pro_sol = '$pro_sol', des = '$des'";
				$obj_bd->bd_modificar_cond("v40t",$valores,$condicion);
			}

			$tabla_mensaje = "<table border='1'>";
			$tabla_mensaje .= "<tr bgcolor='#a6f4eb'>";
			$tabla_mensaje .= "		<td colspan='4'>";
			$tabla_mensaje .= "<font size='+2' color='#9d0000'>MODIFICACIÓN DE SOLICITUD DE MANTENIMIENTO / REPARACIÓN</font>";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "FECHA:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $fec_sol;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "NÚMERO:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $num;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "NOMBRE:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $nom_sol;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "CARGO:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $car;
			$tabla_mensaje .= "		</td>";		
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "DEPENDENCIA:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td colspan='3'>";
			$tabla_mensaje .= $dep;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr bgcolor='#a6f4eb'>";
			$tabla_mensaje .= "		<td colspan='4'>";
			$tabla_mensaje .= "DESCRIPCIÓN DE LA SOLICITUD";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td colspan='4'>";
			$tabla_mensaje .= $des;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "</table>";

			

			$obj_bd2->bd_consultar("SELECT * from m39t where (des='$pro_sol')");
			if ($obj_bd2->numregistros==0)
			{
				$campos="des";
				$valores="'$pro_sol'";
				$obj_bd2->bd_insertar("m39t",$campos,$valores);
			}

			$obj_bd2->bd_consultar("SELECT * from m40t where (des='$dep')");
			if ($obj_bd2->numregistros==0)
			{
				$campos="des";
				$valores="'$dep'";
				$obj_bd2->bd_insertar("m40t",$campos,$valores);
			}

			if($cor_adm!=""){

				$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
				
				$mensaje .= $tabla_mensaje;
				$mensaje .= $this->confidencial;
				$asunto = 'Modificación de Solicitud de Mantenimiento / Reparación';

				$enviado=$obj_fun->enviar_email($cor_adm,$asunto,$mensaje);				
			}
		}else{
			date_default_timezone_set("America/Bogota");
			$hor_sol=date('H:i', time());
			$fec_sol=date('Y-m-d', time());
			$hor_apr=date('H:i', time());
			$fec_apr=date('Y-m-d', time());	

			$campos="ced_sol, nom_sol, dep, pro_sol, des, fec_sol, hor_sol, car, sec, apr, fec_apr, hor_apr, nom_arc, rev, usu_rev, fec_hor_rev";
			$valores="'$ced', '$nom_sol', '$dep', '$pro_sol', '$des', '$fec_sol', '$hor_sol', '$car', '$sec', '$apr', '$fec_apr', '$hor_apr', '$nom_arc', '$rev', '$usu_rev', '$fec_rev'";
			$obj_bd->bd_insertar("v40t",$campos,$valores);

			$obj_bd2->bd_consultar("SELECT * from m39t where (des='$pro_sol')");
			if ($obj_bd2->numregistros==0)
			{
				$campos="des";
				$valores="'$pro_sol'";
				$obj_bd2->bd_insertar("m39t",$campos,$valores);
			}

			$obj_bd2->bd_consultar("SELECT * from m40t where (des='$dep')");
			if ($obj_bd2->numregistros==0)
			{
				$campos="des";
				$valores="'$dep'";
				$obj_bd2->bd_insertar("m40t",$campos,$valores);
			}

			$obj_bd1->bd_consultar("SELECT id from v40t where (ced_sol='$ced') order by id desc limit 1");
			if ($obj_bd1->numregistros>0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$num=$registro1['id'];				
			}

			$tabla_mensaje = "<table border='1'>";
			$tabla_mensaje .= "<tr bgcolor='#a6f4eb'>";
			$tabla_mensaje .= "		<td colspan='4'>";
			$tabla_mensaje .= "<font size='+2' color='#9d0000'>SOLICITUD DE MANTENIMIENTO / REPARACIÓN</font>";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "FECHA:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $fec_sol;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "NÚMERO:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $num;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "NOMBRE:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $nom_sol;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "CARGO:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $car;
			$tabla_mensaje .= "		</td>";		
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "DEPENDENCIA:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td colspan='3'>";
			$tabla_mensaje .= $dep;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr bgcolor='#a6f4eb'>";
			$tabla_mensaje .= "		<td colspan='4'>";
			$tabla_mensaje .= "DESCRIPCIÓN DE LA SOLICITUD";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td colspan='4'>";
			$tabla_mensaje .= $_POST['txtdes'];
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "</table>";

			if($cor_adm!=""){

				$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
				$mensaje .= $tabla_mensaje;
				$mensaje .= $this->confidencial;
				$asunto = 'Solicitud de Mantenimiento / Reparación';
				$enviado=$obj_fun->enviar_email($cor_adm,$asunto,$mensaje);				
			}
			
		}
		$obj_fun= new functions();
		$texto='SOLICITUD. \\n \\n Se ha guardado con éxito';
		print "<script>alert('".$texto."')</script>";
		$pag='administracion_solicitudes_mantenimiento';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	
	}

	function administracion_solicitudes_mantenimiento_editar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];


		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();

		$id = $obj_fun->decrypt($_REQUEST['c']);
		$obj_bd = new data();
		$obj_bd->bd_consultar("SELECT * from v40t where (id='$id')");
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
		}
		$pag=$obj_fun->encrypt("administracion_solicitudes_mantenimiento_guardar");
		$texto="
			<div id='encabezado'><h2>Modificar solicitud de mantenimiento / reparación $ano</h2></div>
			<div id='formulario' style='width: 75%; display:inline-block;'>
				<form action='page.php?p=$pag' method='post' name='frm_citar' id='frm_citar' enctype='multipart/form-data'>
					<input type='hidden' id='txtnue' name='txtnue' value='0'>
					<input type='hidden' id='txtid' name='txtid' value='$id'>
					<ul>
						<li>
							<label for='txtfec_sol'>Fecha:</label>
							<input type='date' id='txtfec_sol' name='txtfec_sol' title='Fecha de la solicitud' maxlength='255' value='{$registro['fec_sol']}' readonly/>
						</li>						
						<li>
							<label for='txthor_sol'>Hora:</label>
							<input type='time' id='txthor_sol' name='txthor_sol' title='Hora de la solicitud' maxlength='255' value='{$registro['hor_sol']}' readonly/>
						</li>
						<li>
							<label for='txtdep'>Dependencia:</label>
							<select name='txtdep' id='txtdep' onChange='Agregar_opcion_select(this.id)'".$requerido." title='Dependencia'>
								  <option value=''>...</option>
								  <option value='-'>Agregar ...</option>";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base_gen();
						$obj_bd2->bd_consultar("SELECT des FROM m40t WHERE des<>'' order by des");				
						if ($obj_bd2->numregistros > 0){		
							$i=1;
							while ($i<=$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();		  
								$des=$registro2["des"];
								$texto.="<option value='$des'";if($registro['dep']==$des){$texto.=" selected";}$texto.=">$des</option>";
								$i=$i+1;
							}
						}
						$texto.="</select>
						</li>						
						<li>
					        <label for='txtpro_sol'>Tipo:</label>
					        <select name='txtpro_sol' id='txtpro_sol' onChange='Agregar_opcion_select(this.id)'".$requerido." title='Mantenimiento, Reparación, Limpieza, etc'>
								  <option value=''>...</option>
								  <option value='-'>Agregar ...</option>";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base_gen();
						$obj_bd2->bd_consultar("SELECT des FROM m39t WHERE des<>'' order by des");				
						if ($obj_bd2->numregistros > 0){		
							$i=1;
							while ($i<=$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();		  
								$des=$registro2["des"];
								$texto.="<option value='$des'";if($registro['pro_sol']==$des){$texto.=" selected";}$texto.=">$des</option>";
								$i=$i+1;
							}
						}
						$texto.="</select>
				        </li>
						<li>
							<label for='txtdes' style='vertical-align:top;'>Descripción de la solicitud:</label>
							<textarea id='txtdes' name='txtdes' style='height:15%;' Title='Descripción del daño, avería, mantenimiento o solicitud.' placeholder='Escriba aquí la descripción de la solicitud.'>{$registro['des']}</textarea>
						</li>
						<li>
							<label for='txtarc' style='vertical-align:top;'>Modificar Imagen:</label>
							<input type='file' name='txtarc' id='txtarc' accept='image/*'>
						</li>";
							if($registro['nom_arc']!=''){
								$archivo="uploads/".$_SESSION['ie']."/solicitudes/".$ced."/".$registro['nom_arc'];
								if(file_exists($archivo)){
									$texto.="<a href='".$archivo."?".filemtime($archivo)."' target='_blank' style='font-size:1.5em;'>
												<i class='fa fa-print fa-fw'></i> Ver Imagen
											 </a>";
								}
							}
						$texto.="
						<li><br></li>
						<li>
							<button type='button' id='btnenviar' name='btnenviar' class='bot_for' onclick='guardar_mantenimiento(this.form,this.id)'><i class='fas fa-save'></i>  Enviar</button>
						</li> 
					</ul>
				</form>
			</div>		
		";
		$texto.="
			<div id='foto_formulario'>
				<div id='foto' style='position:relative'>
					<img src='../img/fotos_".$_SESSION['ie']."/".$ced.".JPG' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
				</div>
			</div>";
		return $texto;	
	}

	function administracion_solicitudes_mantenimiento_eliminar()
	{	
		@session_start();
		$ced =$_SESSION['ced_pro'];
		$cor_pro =$_SESSION['cor_pro'];
		$ape_pro = $_SESSION['ape_pro'];
		$nom_pro = $_SESSION['nom_pro'];
		$nom_sol = $nom_pro." ".$ape_pro;

		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$categoria=$_SESSION['categoria'];
		$car=$_SESSION['cargo'];

		$obj_fun= new functions();

		$id = $obj_fun->decrypt($_REQUEST['id']);

		$obj_bd = new data();
		$obj_bd1 = new data ();
		
		$cor_adm="";
		if($tip!="9"){
			if($_SESSION['pre_apr_sol']==''){
				$obj_bd1->bd_consultar("SELECT * from m09t where (tip='9')");
				if ($obj_bd1->numregistros>0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$cor_adm=$registro1['cor_pro'];				
				}
			}else{
				if($_SESSION['categoria']=="maestros"){
					if($tip=="1"){
						$rev='1';
						$usu_rev = $nom_pro." ".$ape_pro;
						$fec_rev = date('Y-m-d H:i:s',time());
						$obj_bd1->bd_consultar("SELECT * from m09t where (tip='9')");
						if ($obj_bd1->numregistros>0)
						{
							$registro1 = $obj_bd1->bd_extraer();
							$cor_adm=$registro1['cor_pro'];				
						}
					}else{						
						$obj_bd1->bd_consultar("SELECT * from m02t where (tip='1') and ((sec='{$sec}')or(sec='2'))");
						if ($obj_bd1->numregistros>0){
							$i=0;
							while($i<$obj_bd1->numregistros){
								$registro1 = $obj_bd1->bd_extraer();
								if($i!=0){$cor_adm.=",";}
								$cor_adm.=$registro1['cor_pro'];
								$i++;
							}				
						}
					}
				}else{
					$obj_bd1->bd_consultar("SELECT * from m09t where (tip='9')");
					if ($obj_bd1->numregistros>0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						$cor_adm=$registro1['cor_pro'];				
					}
				}
			}
		}
			
		$obj_bd->bd_consultar("Select * from v40t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$num = $registro['id'];
			$fec_sol 	=$registro['fec_sol'];
			$hor_sol 	=$registro['hor_sol'];
			$dep 		=$registro['dep'];
			$pro_sol 	=$registro['pro_sol'];		
			$des		=$registro['des'];

			$tabla_mensaje = "<table border='1'>";
			$tabla_mensaje .= "<tr bgcolor='#ffbfbf'>";
			$tabla_mensaje .= "		<td colspan='4'>";
			$tabla_mensaje .= "<font size='+2' color='#9d0000'>ELIMINACIÓN DE SOLICITUD DE MANTENIMIENTO / REPARACIÓN</font>";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "FECHA:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $fec_sol;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "NÚMERO:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $num;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "NOMBRE:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $nom_sol;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "CARGO:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $car;
			$tabla_mensaje .= "		</td>";		
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "DEPENDENCIA:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td colspan='3'>";
			$tabla_mensaje .= $dep;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr bgcolor='#ffbfbf'>";
			$tabla_mensaje .= "		<td colspan='4'>";
			$tabla_mensaje .= "DESCRIPCIÓN DE LA SOLICITUD";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td colspan='4'>";
			$tabla_mensaje .= $des;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "</table>";

			$condicion="id='".$registro['id']."'";
			$obj_bd1->bd_eliminar_cond("v40t",$condicion);

			if($cor_adm!=""){

				$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
				
				$mensaje .= $tabla_mensaje;
				$mensaje .= $this->confidencial;
				$asunto = 'Eliminación de Solicitud de Mantenimiento / Reparación';

				$enviado=$obj_fun->enviar_email($cor_adm,$asunto,$mensaje);				
			}
		}
		$obj_fun= new functions();
		$texto='SOLICITUD. \\n \\n Se ha eliminado con éxito.';
		print "<script>alert('".$texto."')</script>";
		$pag='administracion_solicitudes_mantenimiento';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	
	}

	function administracion_solicitudes_mantenimiento_calificar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];


		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();

		$id = $obj_fun->decrypt($_REQUEST['c']);
		$obj_bd = new data();
		$obj_bd->bd_consultar("SELECT * from v40t where (id='$id') and (cal_sol='0')");
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
		
			$pag=$obj_fun->encrypt("administracion_solicitudes_mantenimiento_calificar_guardar");
			$texto="
			<form action='page.php?p=$pag' method='post' name='frm_citar' id='frm_citar'>
				<div id='encabezado'><h2>Calificar solicitud de mantenimiento / reparación $ano</h2></div>
				<div id='formulario' style='width: 75%; display:inline-block;'>
					<input type='hidden' id='txtnue' name='txtnue' value='0'>
					<input type='hidden' id='txtid' name='txtid' value='$id'>
					<ul>
						<li>
							<label for='txtfec_sol'>Fecha:</label>
							<input type='date' id='txtfec_sol' name='txtfec_sol' title='Fecha de la solicitud' maxlength='255' value='{$registro['fec_sol']}' readonly/>
						</li>						
						<li>
							<label for='txthor_sol'>Hora:</label>
							<input type='time' id='txthor_sol' name='txthor_sol' title='Hora de la solicitud' maxlength='255' value='{$registro['hor_sol']}' readonly/>
						</li>
						<li>
							<label for='txtdep'>Dependencia:</label>
							<input type='text' id='txtdep' name='txtdep' title='Dependencia' value='{$registro['dep']}' placeholder='Dependencia' maxlength='255' readonly/>
						</li>						
						<li>
					        <label for='txtpro_sol'>Tipo:</label>
					        <input type='text' id='txtpro_sol' name='txtpro_sol' title='Mantenimiento, Reparación, Limpieza, etc' value='{$registro['pro_sol']}' maxlength='255' readonly/>
				        </li>
						<li>
							<label for='txtdes' style='vertical-align:top;'>Descripción de la solicitud:</label>
							<textarea id='txtdes' name='txtdes' style='height:18%;'  Title='Descripción del daño, avería, mantenimiento o solicitud.' placeholder='Escriba aquí la descripción de la solicitud.' readonly>{$registro['des']}</textarea>
						</li>
						<li>
							<label for='txtdes_rea' style='vertical-align:top;'>Descripción de lo Realizado:</label>
							<textarea id='txtdes_rea' name='txtdes_rea' style='height:18%;'  Title='Descripción de la solución realizada.' readonly>{$registro['des_rea']}</textarea>
						</li>
					</ul>
				</div>";
			$texto.="
				<div id='foto_formulario'>
					<div id='foto' style='position:relative'>
						<img src='../img/fotos_".$_SESSION['ie']."/".$ced.".JPG' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
						<p style='color:#000000; font-size: 0.8em;'>".$registro['nom_sol']."</p>
					</div>
				</div>";
			$texto.="
				<div id='encabezado'><h2>Calificar Solicitud</h2></div>
				<div id='formulario' style='width: 75%; display:inline-block;'>
					<ul>
						<li>
							<label for='txtcal_sol'>Calificación:</label>
							<select id='txtcal_sol' name='txtcal_sol' onChange='ver_calificacion_solicitante(this.id)'>
								<option value='5' Selected>Excelente</option>
								<option value='4'>Sobresaliente</option>
								<option value='3'>Aceptable</option>
								<option value='2'>Insuficiente</option>
								<option value='1'>Deficiente</option> 
							</select>
						</li>
						<li id='idcal_sol' style='display: none;'>
							<label for='chkcre_sol'>¿Crear una nueva solicitud?:</label>
							<input type='checkbox' id='chkcre_sol' name='chkcre_sol' title='Active esta casilla para enviar una nueva solicitud' value='1'/><label for='chkcre_sol' id='lblchkcre_sol' title='Active esta casilla para enviar una nueva solicitud'><span></span></label>
						</li>
						
						<li>
							<label for='txtano_sol' style='vertical-align:top;'>Observaciones:</label>
							<textarea id='txtano_sol' name='txtano_sol' style='height:15%;'  Title='Observaciones de la calificación' placeholder='Escriba aquí la observación.'>{$registro['ano_sol']}</textarea>
						</li>
						<li><br></li>
						<li>
							<button type='button' id='btnenviar' name='btnenviar' class='bot_for' onclick='guardar_calificacion(this.form,this.id)'><i class='fas fa-save'></i>  Enviar</button>
						</li> 
					</ul>
				</div>
				<div id='formulario' style='width: 20%; display:inline-block;'>
				</div>
				";
			$texto.="
			</form>";
		}else{
			$texto='CALIFICACIÓN. \\n \\n Esta solicitud ya fue calificada con anterioridad.';
			print "<script>alert('".$texto."')</script>";
			print "<script>window.close();</script>";
		}
		return $texto;	
	}
	function administracion_solicitudes_mantenimiento_calificar_guardar()
	{	
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		@session_start();
		$ced =$_SESSION['ced_pro'];

		$obj_fun= new functions();

		$id =  $_POST['txtid'];
		$cal_sol = $_POST['txtcal_sol'];
		$cre_sol = $_POST['chkcre_sol'];
		$ano_sol = addslashes(trim($_POST['txtano_sol']));

		$obj_bd = new data();
		$obj_bd1 = new data ();

		$condicion="id='".$id."'";
		$valores="cal_sol='$cal_sol', ano_sol = '$ano_sol', fec_ace='$fec', hor_ace='$hor'";
		$obj_bd->bd_modificar_cond("v40t",$valores,$condicion);
		
		if($cal_sol<3){
			$cor_jef_man="";
			if($_SESSION['jef_man']!=$_SESSION['ced_pro']){
				$obj_bd1->bd_consultar("SELECT * from m09t where (ced_pro='".$_SESSION['jef_man']."')");
				if ($obj_bd1->numregistros>0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$cor_jef_man=$registro1['cor_pro'];				
				}
			}		
		
			$obj_bd->bd_consultar("Select * from v40t where (id='$id')");
			if ($obj_bd->numregistros > 0){
				$registro = $obj_bd->bd_extraer();
				$num = $registro['id'];
				$ced_sol 	=$registro['ced_sol'];
				$nom_sol 	=$registro['nom_sol'];
				$car 		=$registro['car'];
				$sec 		=$registro['sec'];
				$fec_sol 	=$registro['fec_sol'];
				$fec_sol 	=$registro['fec_sol'];
				$hor_sol 	=$registro['hor_sol'];
				$dep 		=$registro['dep'];
				$pro_sol 	=$registro['pro_sol'];		
				$des		=$registro['des'];

				if($cre_sol=="1"){
					$nue_des=$des.". ".$ano_sol;
					if($tip!="9"){
						$cor_adm="";
						$obj_bd1->bd_consultar("SELECT * from m09t where (tip='9')");
						if ($obj_bd1->numregistros>0)
						{
							$registro1 = $obj_bd1->bd_extraer();
							$cor_adm=$registro1['cor_pro'];				
						}
						
						$campos="ced_sol, nom_sol, dep, pro_sol, des, fec_sol, hor_sol, car, sec";
						$valores="'$ced_sol', '$nom_sol', '$dep', '$pro_sol', '$nue_des', '$fec', '$hor', '$car', '$sec'";
						$obj_bd->bd_insertar("v40t",$campos,$valores);

						$obj_bd1->bd_consultar("SELECT id from v40t where (ced_sol='$ced_sol') order by id desc limit 1");
						if ($obj_bd1->numregistros>0)
						{
							$registro1 = $obj_bd1->bd_extraer();
							$num=$registro1['id'];				
						}

						$tabla_mensaje = "<table border='1'>";
						$tabla_mensaje .= "<tr bgcolor='#a6f4eb'>";
						$tabla_mensaje .= "		<td colspan='4'>";
						$tabla_mensaje .= "<font size='+2' color='#9d0000'>SOLICITUD DE MANTENIMIENTO / REPARACIÓN</font>";
						$tabla_mensaje .= "		</td>";
						$tabla_mensaje .= "</tr>";
						$tabla_mensaje .= "<tr>";
						$tabla_mensaje .= "		<td>";
						$tabla_mensaje .= "FECHA:";
						$tabla_mensaje .= "		</td>";
						$tabla_mensaje .= "		<td>";
						$tabla_mensaje .= $fec;
						$tabla_mensaje .= "		</td>";
						$tabla_mensaje .= "		<td>";
						$tabla_mensaje .= "NÚMERO:";
						$tabla_mensaje .= "		</td>";
						$tabla_mensaje .= "		<td>";
						$tabla_mensaje .= $num;
						$tabla_mensaje .= "		</td>";
						$tabla_mensaje .= "</tr>";
						$tabla_mensaje .= "<tr>";
						$tabla_mensaje .= "		<td>";
						$tabla_mensaje .= "NOMBRE:";
						$tabla_mensaje .= "		</td>";
						$tabla_mensaje .= "		<td>";
						$tabla_mensaje .= $nom_sol;
						$tabla_mensaje .= "		</td>";
						$tabla_mensaje .= "		<td>";
						$tabla_mensaje .= "CARGO:";
						$tabla_mensaje .= "		</td>";
						$tabla_mensaje .= "		<td>";
						$tabla_mensaje .= $car;
						$tabla_mensaje .= "		</td>";		
						$tabla_mensaje .= "</tr>";
						$tabla_mensaje .= "<tr>";
						$tabla_mensaje .= "		<td>";
						$tabla_mensaje .= "DEPENDENCIA:";
						$tabla_mensaje .= "		</td>";
						$tabla_mensaje .= "		<td colspan='3'>";
						$tabla_mensaje .= $dep;
						$tabla_mensaje .= "		</td>";
						$tabla_mensaje .= "</tr>";
						$tabla_mensaje .= "<tr bgcolor='#a6f4eb'>";
						$tabla_mensaje .= "		<td colspan='4'>";
						$tabla_mensaje .= "DESCRIPCIÓN DE LA SOLICITUD";
						$tabla_mensaje .= "		</td>";
						$tabla_mensaje .= "</tr>";
						$tabla_mensaje .= "<tr>";
						$tabla_mensaje .= "		<td colspan='4'>";
						$tabla_mensaje .= $des." ".trim($_POST['txtano_sol']);
						$tabla_mensaje .= "		</td>";
						$tabla_mensaje .= "</tr>";
						$tabla_mensaje .= "</table>";

						if($cor_adm!=""){

							$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
							$mensaje .= $tabla_mensaje;
							$mensaje .= $this->confidencial;
							$asunto = 'Solicitud de Mantenimiento / Reparación';
							$enviado=$obj_fun->enviar_email($cor_adm,$asunto,$mensaje);				
						}
					}else{
						$campos="ced_sol, nom_sol, dep, pro_sol, des, fec_sol, hor_sol, car, sec, apr, fec_apr, hor_apr";
						$valores="'$ced_sol', '$nom_sol', '$dep', '$pro_sol', '$nue_des', '$fec', '$hor', '$car', '$sec', '1', '$fec', '$hor'";
						$obj_bd->bd_insertar("v40t",$campos,$valores);
					}
				}
				$tabla_mensaje = "<table border='1'>";
				$tabla_mensaje .= "<tr bgcolor='#ffbfbf'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2' color='#9d0000'>CALIFICACIÓN NEGATIVA POR PARTE DEL SOLICITANTE</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "FECHA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $fec;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NÚMERO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $num;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NOMBRE:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $nom_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "CARGO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $car;
				$tabla_mensaje .= "		</td>";		
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "DEPENDENCIA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $dep;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr bgcolor='#ffbfbf'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "DESCRIPCIÓN DE LA SOLICITUD";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= $des;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr bgcolor='#ffbfbf'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2'>CALIFICACIÓN</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				switch ($cal_sol) {
					case '1':
						$tabla_mensaje .= "Deficiente";
						break;
					case '2':
						$tabla_mensaje .= "Insuficiente";
						break;
				}
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr bgcolor='#ffbfbf'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "OBSERVACIONES";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= $ano_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "</table>";

				if($cor_jef_man!=""){
					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
					$mensaje .= $tabla_mensaje;
					$mensaje .= $this->confidencial;
					$asunto = 'Calificación del Usuario';

					$enviado=$obj_fun->enviar_email($cor_jef_man,$asunto,$mensaje);				
				}
			}
		}
		$texto='CALIFICACIÓN. \\n \\n Se ha registrado con éxito.';
		print "<script>alert('".$texto."')</script>";
		
		$pag='administracion_solicitudes_mantenimiento';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	
	}

	function administracion_solicitudes_mantenimiento_aprobar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];


		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();

		$id = $obj_fun->decrypt($_REQUEST['c']);
		$obj_bd = new data();
		$obj_bd->bd_consultar("SELECT * from v40t where (id='$id')");
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
		}
		$pag=$obj_fun->encrypt("administracion_solicitudes_mantenimiento_aprobar_guardar");
		$texto="
		<form action='page.php?p=$pag' method='post' name='frm_citar' id='frm_citar'>
			<div id='encabezado'><h2>Aprobar solicitud de mantenimiento / reparación $ano</h2></div>
			<div id='formulario' style='width: 75%; display:inline-block;'>
				<input type='hidden' id='txtnue' name='txtnue' value='0'>
				<input type='hidden' id='txtid' name='txtid' value='$id'>
				<ul>
					<li>
						<label for='txtfec_sol'>Fecha:</label>
						<input type='date' id='txtfec_sol' name='txtfec_sol' title='Fecha de la solicitud' maxlength='255' value='{$registro['fec_sol']}' readonly/>
					</li>						
					<li>
						<label for='txthor_sol'>Hora:</label>
						<input type='time' id='txthor_sol' name='txthor_sol' title='Hora de la solicitud' maxlength='255' value='{$registro['hor_sol']}' readonly/>
					</li>
					<li>
						<label for='txtdep'>Dependencia:</label>
						<input type='text' id='txtdep' name='txtdep' title='Dependencia' value='{$registro['dep']}' placeholder='Dependencia' maxlength='255' readonly/>
					</li>						
					<li>
				        <label for='txtpro_sol'>Tipo:</label>
				        <input type='text' id='txtpro_sol' name='txtpro_sol' title='Mantenimiento, Reparación, Limpieza, etc' value='{$registro['pro_sol']}' maxlength='255' readonly/>
			        </li>
					<li>
						<label for='txtdes' style='vertical-align:top;'>Descripción de la solicitud:</label>
						<textarea id='txtdes' name='txtdes' style='height:18%;'  Title='Descripción del daño, avería, mantenimiento o solicitud.' readonly>{$registro['des']}</textarea>
					</li>";
		if($_SESSION['pre_apr_sol']=='1'){
			if($registro['ano_rev']!=''){
				$texto.="<li>
							<label for='txtano_rev' style='vertical-align:top;'>Anotaciones en la revisión:</label>
							<textarea id='txtano_rev' name='txtano_rev' style='height:50px;'  Title='Revisó ".$registro['usu_rev']."' readonly>{$registro['ano_rev']}</textarea>
						</li>";
			}
		}
		if($registro['nom_arc']!=''){
			$archivo="uploads/".$_SESSION['ie']."/solicitudes/".$registro['ced_sol']."/".$registro['nom_arc'];
			if(file_exists($archivo)){
				$texto.="<li>
							<a href='".$archivo."?".filemtime($archivo)."' target='_blank' style='font-size:1.5em;'>
								<i class='fa fa-print fa-fw'></i> Ver Imagen
						 	</a>
						 </li>";
			}
		}
		$texto.="		
				</ul>
			</div>";
		$texto.="
			<div id='foto_formulario'>
				<div id='foto' style='position:relative'>
					<img src='../img/fotos_".$_SESSION['ie']."/".$registro['ced_sol'].".JPG' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
					<p style='color:#000000; font-size: 0.8em;'>".$registro['nom_sol']."</p>
				</div>
			</div>";
		$texto.="
			<div id='encabezado'><h2>Aprobar Solicitud</h2></div>
			<div id='formulario' style='width: 75%; display:inline-block;'>
				<ul>
					<li>
						<label for='chkapr'>Aprobado:</label>
						<input type='checkbox' id='chkapr' name='chkapr' title='Active esta casilla para aprobar la solicitud' value='1'/><label for='chkapr' id='lblchkapr' title='Active esta casilla para aprobar la solicitud'><span></span></label>
					</li>
					<li>
						<label for='txtano_des' style='vertical-align:top;'>Observaciones:</label>
						<textarea id='txtano_des' name='txtano_des' style='height:15%;'  Title='Observaciones' placeholder='Escriba aquí la observación.'>{$registro['ano_des']}</textarea>
					</li>";
		if($_SESSION['jef_man']=='variable'){
			$texto.="<li>
					  	<label for='txtced_res_asi'>Designar a:</label>
					  	<select id='txtced_res_asi' name='txtced_res_asi'>
							<option value=''>Seleccione una opción</option>";
			$obj_bd3 = new data();
			$obj_bd3->bd_consultar("SELECT ced_pro, ape_pro, nom_pro FROM m09t order by ape_pro, nom_pro");				
			if ($obj_bd3->numregistros > 0){
				$j=0;
				while ($j<$obj_bd3->numregistros){
					$registro3 = $obj_bd3->bd_extraer();		  
					$ced_pro=trim($registro3["ced_pro"]);
					$nom=trim($registro3["ape_pro"]." ".$registro3["nom_pro"]);
					$texto.="<option value='$ced_pro'";if($ced_pro==$obj_fun->decrypt($registro['ced_res_asi'])){$texto.=" selected";}$texto.=">$nom</option>";
					$j++;
				}
			}
			$texto.="	</select>
					</li>";
		}
		$texto.="	<li><br></li>
					<li>
						<button type='button' id='btnenviar' name='btnenviar' class='bot_for' onclick='guardar_aprobacion(this.form,this.id)'><i class='fas fa-save'></i>  Enviar</button>
					</li> 
				</ul>
			</div>
			<div id='formulario' style='width: 20%; display:inline-block;'>
			</div>
			";
		$texto.="
		</form>";
		return $texto;	
	}
	function administracion_solicitudes_mantenimiento_aprobar_guardar()
	{	
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		@session_start();
		$ced =$_SESSION['ced_pro'];

		$obj_fun= new functions();

		$id =  $_POST['txtid'];
		$apr = $_POST['chkapr'];
		$ano_des = addslashes(trim($_POST['txtano_des']));

		$obj_bd = new data();
		$obj_bd1 = new data ();
		
		$cor_jef_man = "";
		$ced_res_asi = "";
		if($_SESSION['jef_man']=='variable'){
			$ced_res_asi = $_POST['txtced_res_asi'];
			$obj_bd1->bd_consultar("SELECT * from m09t where (ced_pro='".$ced_res_asi."')");
			if ($obj_bd1->numregistros>0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$cor_jef_man=$registro1['cor_pro'];				
			}
		}else{
			if($_SESSION['jef_man']!=$_SESSION['ced_pro']){
				$obj_bd1->bd_consultar("SELECT * from m09t where (ced_pro='".$_SESSION['jef_man']."')");
				if ($obj_bd1->numregistros>0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$cor_jef_man=$registro1['cor_pro'];				
				}
			}
		}
		
		$obj_bd->bd_consultar("Select * from v40t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$num = $registro['id'];
			$ced_sol 	=$registro['ced_sol'];
			$nom_sol 	=$registro['nom_sol'];
			$car 		=$registro['car'];
			$fec_sol 	=$registro['fec_sol'];
			$fec_sol 	=$registro['fec_sol'];
			$hor_sol 	=$registro['hor_sol'];
			$dep 		=$registro['dep'];
			$pro_sol 	=$registro['pro_sol'];		
			$des		=$registro['des'];

			if($apr=="1"){
				$tabla_mensaje = "<table border='1'>";
				$tabla_mensaje .= "<tr bgcolor='#a6f4eb'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2' color='#9d0000'>APROBACIÓN DE SOLICITUD DE MANTENIMIENTO / REPARACIÓN</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "FECHA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $fec_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NÚMERO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $num;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NOMBRE:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $nom_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "CARGO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $car;
				$tabla_mensaje .= "		</td>";		
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "DEPENDENCIA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $dep;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "DESCRIPCIÓN DE LA SOLICITUD";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= $des;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr bgcolor='#a6f4eb'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2'>APROBACIÓN</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "FECHA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $fec;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "OBSERVACIONES";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= $ano_des;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "</table>";

				$condicion="id='".$id."'";
				$valores="apr = '1', est='', ano_des = '$ano_des', fec_apr='$fec', hor_apr='$hor', ced_res_asi='$ced_res_asi'";
				$obj_bd->bd_modificar_cond("v40t",$valores,$condicion);

				if($cor_jef_man!=""){

					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
					
					$mensaje .= $tabla_mensaje;
					$mensaje .= $this->confidencial;
					$asunto = 'Aprobación de Solicitud de Mantenimiento / Reparación';

					$enviado=$obj_fun->enviar_email($cor_jef_man,$asunto,$mensaje);				
				}
				$texto='SOLICITUD. \\n \\n Se ha aprobado con éxito.';
				print "<script>alert('".$texto."')</script>";
			}else{
				$tabla_mensaje = "<table border='1'>";
				$tabla_mensaje .= "<tr bgcolor='#ffbfbf'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2' color='#9d0000'>RECHAZO DE SOLICITUD DE MANTENIMIENTO / REPARACIÓN</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "FECHA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $fec_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NÚMERO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $num;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NOMBRE:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $nom_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "CARGO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $car;
				$tabla_mensaje .= "		</td>";		
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "DEPENDENCIA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $dep;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "DESCRIPCIÓN DE LA SOLICITUD";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= $des;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr bgcolor='#ffbfbf'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2'>REPROBADA</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "FECHA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $fec;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "OBSERVACIONES";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= $ano_des;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "</table>";

				$condicion="id='".$id."'";
				$valores="apr = '', est='1', ano_des = '$ano_des', fec_apr='$fec', hor_apr='$hor'";
				$obj_bd->bd_modificar_cond("v40t",$valores,$condicion);

				$cor_pro="";
				$obj_bd1->bd_consultar("SELECT cor_pro from m02t where (ced_pro='$ced_sol')");
				if ($obj_bd1->numregistros>0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$cor_pro=$registro1['cor_pro'];				
				}else{
					$obj_bd1->bd_consultar("SELECT cor_pro from m09t where (ced_pro='$ced_sol')");
					if ($obj_bd1->numregistros>0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						$cor_pro=$registro1['cor_pro'];				
					}						
				}

				if($cor_pro!=""){

					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
					
					$mensaje .= $tabla_mensaje;
					$mensaje .= $this->confidencial;
					$asunto = 'Rechazo de Solicitud de Mantenimiento / Reparación';

					$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje);				
				}
				$texto='SOLICITUD. \\n \\n Se ha rechazado con éxito.';
				print "<script>alert('".$texto."')</script>";
			}
		}
		
		
		$pag='administracion_solicitudes_mantenimiento';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	
	}

	function administracion_solicitudes_mantenimiento_revisar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];


		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();

		$id = $obj_fun->decrypt($_REQUEST['c']);
		$obj_bd = new data();
		$obj_bd->bd_consultar("SELECT * from v40t where (id='$id')");
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
		}
		$pag=$obj_fun->encrypt("administracion_solicitudes_mantenimiento_revisar_guardar");
		$texto="
		<form action='page.php?p=$pag' method='post' name='frm_citar' id='frm_citar'>
			<div id='encabezado'><h2>Revisar solicitud de mantenimiento / reparación $ano</h2></div>
			<div id='formulario' style='width: 75%; display:inline-block;'>
				<input type='hidden' id='txtnue' name='txtnue' value='0'>
				<input type='hidden' id='txtid' name='txtid' value='$id'>
				<ul>
					<li>
						<label for='txtfec_sol'>Fecha:</label>
						<input type='date' id='txtfec_sol' name='txtfec_sol' title='Fecha de la solicitud' maxlength='255' value='{$registro['fec_sol']}' readonly/>
					</li>						
					<li>
						<label for='txthor_sol'>Hora:</label>
						<input type='time' id='txthor_sol' name='txthor_sol' title='Hora de la solicitud' maxlength='255' value='{$registro['hor_sol']}' readonly/>
					</li>
					<li>
						<label for='txtdep'>Dependencia:</label>
						<input type='text' id='txtdep' name='txtdep' title='Dependencia' value='{$registro['dep']}' placeholder='Dependencia' maxlength='255' readonly/>
					</li>						
					<li>
				        <label for='txtpro_sol'>Tipo:</label>
				        <input type='text' id='txtpro_sol' name='txtpro_sol' title='Mantenimiento, Reparación, Limpieza, etc' value='{$registro['pro_sol']}' maxlength='255' readonly/>
			        </li>
					<li>
						<label for='txtdes' style='vertical-align:top;'>Descripción de la solicitud:</label>
						<textarea id='txtdes' name='txtdes' style='height:18%;'  Title='Descripción del daño, avería, mantenimiento o solicitud.' placeholder='Escriba aquí la descripción de la solicitud.' readonly>{$registro['des']}</textarea>
					</li>";
		if($registro['nom_arc']!=''){
			$archivo="uploads/".$_SESSION['ie']."/solicitudes/".$registro['ced_sol']."/".$registro['nom_arc'];
			if(file_exists($archivo)){
				$texto.="<li>
							<a href='".$archivo."?".filemtime($archivo)."' target='_blank' style='font-size:1.5em;'>
								<i class='fa fa-print fa-fw'></i> Ver Imagen
						 	</a>
						 </li>";
			}
		}
		$texto.="		
				</ul>
			</div>";
		$texto.="
			<div id='foto_formulario'>
				<div id='foto' style='position:relative'>
					<img src='../img/fotos_".$_SESSION['ie']."/".$registro['ced_sol'].".JPG' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
					<p style='color:#000000; font-size: 0.8em;'>".$registro['nom_sol']."</p>
				</div>
			</div>";
		$texto.="
			<div id='encabezado'><h2>Revisar Solicitud</h2></div>
			<div id='formulario' style='width: 75%; display:inline-block;'>
				<ul>
					<li>
						<label for='chkrev'>Pre-aprobado:</label>
						<input type='checkbox' id='chkrev' name='chkrev' title='Active esta casilla para aprobar la solicitud' value='1'/><label for='chkrev' id='lblchkrev' title='Active esta casilla para pre-aprobar la solicitud'><span></span></label>
					</li>
					<li>
						<label for='txtano_rev' style='vertical-align:top;'>Anotaciones:</label>
						<textarea id='txtano_rev' name='txtano_rev' style='height:15%;'  Title='Observaciones' placeholder='Escriba aquí la anotación.'>{$registro['ano_rev']}</textarea>
					</li>
					<li><br></li>
					<li>
						<button type='button' id='btnenviar' name='btnenviar' class='bot_for' onclick='guardar_revision(this.form,this.id)'><i class='fas fa-save'></i>  Guardar</button>
					</li> 
				</ul>
			</div>
			<div id='formulario' style='width: 20%; display:inline-block;'>
			</div>
			";
		$texto.="
		</form>";
		return $texto;	
	}
	function administracion_solicitudes_mantenimiento_revisar_guardar()
	{	
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$fec_hor=date('Y-m-d H:i:s', time());

		@session_start();
		$ced =$_SESSION['ced_pro'];

		$obj_fun= new functions();

		$id =  $_POST['txtid'];
		$apr = $_POST['chkrev'];
		$ano_des = addslashes(trim($_POST['txtano_rev']));

		$obj_bd = new data();
		$obj_bd1 = new data ();
		
		$cor_jef_man="";
		$obj_bd1->bd_consultar("SELECT * from m09t where (tip='9')");
		if ($obj_bd1->numregistros>0)
		{
			$registro1 = $obj_bd1->bd_extraer();
			$cor_jef_man=$registro1['cor_pro'];				
		}		
		
		$obj_bd->bd_consultar("Select * from v40t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$num = $registro['id'];
			$ced_sol 	=$registro['ced_sol'];
			$nom_sol 	=$registro['nom_sol'];
			$car 		=$registro['car'];
			$fec_sol 	=$registro['fec_sol'];
			$fec_sol 	=$registro['fec_sol'];
			$hor_sol 	=$registro['hor_sol'];
			$dep 		=$registro['dep'];
			$pro_sol 	=$registro['pro_sol'];		
			$des		=$registro['des'];
			$usu_rev	=$registro['usu_rev'];

			if($apr=="1"){
				$tabla_mensaje = "<table border='1'>";
				$tabla_mensaje .= "<tr bgcolor='#a6f4eb'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2' color='#9d0000'>SOLICITUD DE MANTENIMIENTO / REPARACIÓN REVISADA</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "FECHA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $fec_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NÚMERO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $num;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NOMBRE:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $nom_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "CARGO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $car;
				$tabla_mensaje .= "		</td>";		
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "DEPENDENCIA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $dep;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "DESCRIPCIÓN DE LA SOLICITUD";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= $des;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr bgcolor='#a6f4eb'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2'>REVISIÓN</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "FECHA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $fec;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "REVISÓ:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $usu_rev;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "ANOTACIONES";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= $ano_des;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "</table>";

				$condicion="id='".$id."'";
				$valores="rev = '1', est='', ano_rev = '$ano_des', fec_hor_rev='$fec_hor', usu_rev='".$_SESSION['nom_pro']." ".$_SESSION['ape_pro']."'";
				$obj_bd->bd_modificar_cond("v40t",$valores,$condicion);

				if($cor_jef_man!=""){

					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
					
					$mensaje .= $tabla_mensaje;
					$mensaje .= $this->confidencial;
					$asunto = 'Solicitud de Mantenimiento / Reparación Revisada';

					$enviado=$obj_fun->enviar_email($cor_jef_man,$asunto,$mensaje);				
				}
				$texto='SOLICITUD. \\n \\n Se ha revisado con éxito.';
				print "<script>alert('".$texto."')</script>";
			}else{
				$tabla_mensaje = "<table border='1'>";
				$tabla_mensaje .= "<tr bgcolor='#ffbfbf'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2' color='#9d0000'>RECHAZO DE SOLICITUD DE MANTENIMIENTO / REPARACIÓN</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "FECHA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $fec_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NÚMERO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $num;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NOMBRE:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $nom_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "CARGO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $car;
				$tabla_mensaje .= "		</td>";		
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "DEPENDENCIA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $dep;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "DESCRIPCIÓN DE LA SOLICITUD";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= $des;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr bgcolor='#ffbfbf'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2'>REPROBADA</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "FECHA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $fec;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "REVISÓ:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $usu_rev;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "ANOTACIONES";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= $ano_des;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "</table>";

				$condicion="id='".$id."'";
				$valores="rev = '2', est='1', ano_rev = '$ano_des', fec_hor_rev='$fec_hor', usu_rev='".$_SESSION['nom_pro']." ".$_SESSION['ape_pro']."'";
				$obj_bd->bd_modificar_cond("v40t",$valores,$condicion);

				$cor_pro="";
				$obj_bd1->bd_consultar("SELECT cor_pro from m02t where (ced_pro='$ced_sol')");
				if ($obj_bd1->numregistros>0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$cor_pro=$registro1['cor_pro'];				
				}else{
					$obj_bd1->bd_consultar("SELECT cor_pro from m09t where (ced_pro='$ced_sol')");
					if ($obj_bd1->numregistros>0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						$cor_pro=$registro1['cor_pro'];				
					}						
				}

				if($cor_pro!=""){

					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
					
					$mensaje .= $tabla_mensaje;
					$mensaje .= $this->confidencial;
					$asunto = 'Rechazo de Solicitud de Mantenimiento / Reparación';

					$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje);				
				}
				$texto='SOLICITUD. \\n \\n Se ha rechazado con éxito.';
				print "<script>alert('".$texto."')</script>";
			}
		}
		
		
		$pag='administracion_solicitudes_mantenimiento';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	
	}

	function administracion_solicitudes_mantenimiento_realizar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];


		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();

		$id = $obj_fun->decrypt($_REQUEST['c']);
		$obj_bd = new data();
		$obj_bd->bd_consultar("SELECT * from v40t where (id='$id')");
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
		}
		$pag=$obj_fun->encrypt("administracion_solicitudes_mantenimiento_realizar_guardar");
		$texto="
		<form action='page.php?p=$pag' method='post' name='frm_citar' id='frm_citar' enctype='multipart/form-data'>
			<div id='encabezado'><h2>Solicitud de mantenimiento / reparación $ano</h2></div>
			<div id='formulario' style='width: 75%; display:inline-block;'>
				<input type='hidden' id='txtnue' name='txtnue' value='0'>
				<input type='hidden' id='txtid' name='txtid' value='$id'>
				<ul>
					<li>
						<label for='txtfec_sol'>Fecha:</label>
						<input type='date' id='txtfec_sol' name='txtfec_sol' title='Fecha de la solicitud' maxlength='255' value='{$registro['fec_sol']}' readonly/>
					</li>						
					<li>
						<label for='txthor_sol'>Hora:</label>
						<input type='time' id='txthor_sol' name='txthor_sol' title='Hora de la solicitud' maxlength='255' value='{$registro['hor_sol']}' readonly/>
					</li>
					<li>
						<label for='txtdep'>Dependencia:</label>
						<input type='text' id='txtdep' name='txtdep' title='Dependencia' value='{$registro['dep']}' placeholder='Dependencia' maxlength='255' readonly/>
					</li>						
					<li>
				        <label for='txtpro_sol'>Tipo:</label>
				        <input type='text' id='txtpro_sol' name='txtpro_sol' title='Mantenimiento, Reparación, Limpieza, etc' value='{$registro['pro_sol']}' maxlength='255' readonly/>
			        </li>
					<li>
						<label for='txtdes' style='vertical-align:top;'>Descripción de la solicitud:</label>
						<textarea id='txtdes' name='txtdes' style='height:18%;'  Title='Descripción del daño, avería, mantenimiento o solicitud.' placeholder='Escriba aquí la descripción de la solicitud.' readonly>{$registro['des']}</textarea>
					</li>";
		if($registro['nom_arc']!=''){
			$archivo="uploads/".$_SESSION['ie']."/solicitudes/".$registro['ced_sol']."/".$registro['nom_arc'];
			if(file_exists($archivo)){
				$texto.="<li>
							<a href='".$archivo."?".filemtime($archivo)."' target='_blank' style='font-size:1.5em;'>
								<i class='fa fa-print fa-fw'></i> Ver Imagen
						 	</a>
						 </li>";
			}
		}
		$texto.="							
					<li>
						<label for='txtano_des' style='vertical-align:top;'>Observaciones:</label>
						<textarea id='txtano_des' name='txtano_des' style='height:15%;'  Title='Observaciones' placeholder='Escriba aquí la observación.' readonly>{$registro['ano_des']}</textarea>
					</li>
				</ul>
			</div>";
		$texto.="
			<div id='foto_formulario'>
				<div id='foto' style='position:relative'>
					<img src='../img/fotos_".$_SESSION['ie']."/".$ced.".JPG' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
					<p style='color:#000000; font-size: 0.8em;'>".$registro['nom_sol']."</p>
				</div>
			</div>";
		$texto.="
			<div id='encabezado'><h2>Ejecución de la Solicitud</h2></div>
			<div id='formulario' style='width: 75%; display:inline-block;'>
				<ul>
					<li>
						<label for='chkrea'>Realizado:</label>
						<input type='checkbox' id='chkrea' name='chkrea' title='Active esta casilla si lo solicitado se realizó' value='1'/><label for='chkrea' id='lblchkrea' title='Active esta casilla si lo solicitado se realizó'><span></span></label>
					</li>
					<li>
						<label for='txtfec_rea'>Fecha:</label>
						<input type='date' id='txtfec_rea' name='txtfec_rea' title='Fecha de la ejecución' maxlength='255' value='$fec'/>
					</li>
					<li>
						<label for='chkrel_res'>Proveedor Externo:</label>
						<input type='checkbox' id='chkrel_res' name='chkrel_res' title='Active esta casilla si fue realizada por un proveedor externo' value='1' onChange='ver_calificacion_proveedor(this.id)'/><label for='chkrel_res' id='lblchkrel_res' title='Active esta casilla si fue realizada por un proveedor externo'><span></span></label>
					</li>
					<li>
						<label for='txtnom_res'>Nombre del Responsable:</label>
						<input type='text' id='txtnom_res' name='txtnom_res' title='Nombre del Responsable' maxlength='255'/>
					</li>
					<li>
						<label for='txtdes_rea' style='vertical-align:top;'>Descripción del proceso realizado:</label>
						<textarea id='txtdes_rea' name='txtdes_rea' style='height:15%;'  Title='Descripción del proceso realizado' placeholder='Escriba aquí la descripción.'></textarea>
					</li>
					<li>
						<label for='txtarc_rea' style='vertical-align:top;'>Adjuntar Imagen (opcional):</label>
						<input type='file' name='txtarc_rea' id='txtarc_rea' accept='image/*'>
					</li>
				</ul>
				<ul id ='cal_pro_ext' style='display: none;'>
					<ul>
						<li>
							<label for='txtcos'>Costo  $:</label>
							<input type='text' id='txtcos' name='txtcos' title='Digite sin puntos para los miles' placeholder='Digite sin puntos para los miles' onKeyDown='return solo_numeros(event)'/>
						</li>
					</ul>
					<ul style='border:0.1em solid #000000;'>
						<li style='display: block; background: #008FD5; width: 100%;text-align: center;'>
							CALIFICACIÓN SERVICIO DE PROVEEDORES
						</li>
						<li style='display: inline-block; background: #C1EBFF; width: 36%;text-align: center;'>
							Cumplimiento Especificaciones del Servicio
						</li>
						<li style='display: inline-block; background: #C1EBFF; width: 20%;text-align: center;'>
							Tiempo de Respuesta
						</li>
						<li style='display: inline-block; background: #C1EBFF; width: 20%;text-align: center;'>
							Precio
						</li>
						<li style='display: inline-block; background: #C1EBFF; width: 20%;text-align: center;'>
							Garantía
						</li>
					</ul>
					<ul style='border:0.1em solid #000000;'>
						<li style='display: inline-block; background: #C1EBFF; width: 36%;'>
							<input type='number' id='txtcum_esp' name='txtcum_esp' title='Cumplimiento Especificaciones del Servicio' style='width: 100%;'/>
						</li>
						<li style='display: inline-block; background: #C1EBFF; width: 20%;'>
							<input type='number' id='txttie_res' name='txttie_res' title='Cumplimiento Especificaciones del Servicio' style='width: 100%;'/>
						</li>
						<li style='display: inline-block; background: #C1EBFF; width: 20%;'>
							<input type='number' id='txtpre' name='txtpre' title='Cumplimiento Especificaciones del Servicio' style='width: 100%;'/>
						</li>
						<li style='display: inline-block; background: #C1EBFF; width: 20%;'>
							<input type='number' id='txtgar' name='txtgar' title='Cumplimiento Especificaciones del Servicio' style='width: 100%;'/>
						</li>
					</ul>
				</ul>
				<ul>
					<li><br></li>
					<li>
						<button type='button' id='btnenviar' name='btnenviar' class='bot_for' onclick='guardar_ejecucion(this.form,this.id)'><i class='fas fa-save'></i>  Enviar</button>
					</li> 
				</ul>
			</div>
			<div id='formulario' style='width: 20%; display:inline-block;'>
			</div>
			";
		$texto.="
		</form>";
		return $texto;	
	}
	function administracion_solicitudes_mantenimiento_realizar_guardar()
	{	
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		@session_start();
		$ced =$_SESSION['ced_pro'];
		$cor_pro =$_SESSION['cor_pro'];
		$ape_pro = $_SESSION['ape_pro'];
		$nom_pro = $_SESSION['nom_pro'];

		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$categoria=$_SESSION['categoria'];
		$car=$_SESSION['cargo'];

		$obj_fun= new functions();

		$id =  $_POST['txtid'];
		$rea = $_POST['chkrea'];
		$fec_eje = $_POST['txtfec_rea'];
		$rel_res = $_POST['chkrel_res'];
		$nom_res = $_POST['txtnom_res'];
		$des_rea = addslashes(trim($_POST['txtdes_rea']));
		$cos = $_POST['txtcos'];
		$cum_esp = $_POST['txtcum_esp'];
		$tie_res = $_POST['txttie_res'];
		$pre = $_POST['txtpre'];
		$gar = $_POST['txtgar'];
		$nom_arc    ='';
		if (($_SERVER['REQUEST_METHOD'] == 'POST') and isset($_FILES['txtarc_rea'])){
			$carpeta = 'uploads/';
			if(!file_exists($carpeta)){
			  mkdir($carpeta);
			}
			$carpeta = 'uploads/'.$_SESSION['ie'].'/';
			if(!file_exists($carpeta)){
			  mkdir($carpeta);
			}

			$carpeta = 'uploads/'.$_SESSION['ie'].'/solicitudes/';
			if(!file_exists($carpeta)){
			  mkdir($carpeta);
			}
			$carpeta = 'uploads/'.$_SESSION['ie'].'/solicitudes/'.$ced."/";
			if(!file_exists($carpeta)){
			  mkdir($carpeta);
			}
			$nombre_archivo = basename($_FILES['txtarc_rea']['name']);
			if($nombre_archivo!=''){ 
				$tipo_archivo = $_FILES['txtarc_rea']['type']; 
				$tamano_archivo = $_FILES['txtarc_rea']['size'];
				$tmp_archivo=$_FILES['txtarc_rea']['tmp_name'];
				$destino=$carpeta.$nombre_archivo;
				if(file_exists($destino)){
					unlink($destino);
				}
				$estado = "";
				if(move_uploaded_file($tmp_archivo, $destino)){
					$nom_arc=$nombre_archivo;
					$Proporciones_Archivo = getimagesize($destino);     
			        $Ancho = $Proporciones_Archivo[0];                                   
			        $Alto = $Proporciones_Archivo[1];
			        $proporcion=$Alto/$Ancho*800;
			        if($Ancho>800){
			          $Nueva_Imagen = imagecreatetruecolor(800, $proporcion);     
			          switch ($tipo_archivo) {
			          	case 'image/jpeg':
			          		$Origen = imagecreatefromjpeg($destino);           
			          		imagecopyresized($Nueva_Imagen, $Origen, 0, 0, 0, 0, 800, $proporcion, $Ancho, $Alto);
			          		imagejpeg($Nueva_Imagen, $destino, 75);
			          		break;
			          	case 'image/png':
			          		$Origen = imagecreatefrompng($destino);           
			         
			          		imagealphablending($Nueva_Imagen, false);
							imagesavealpha($Nueva_Imagen,true);
							$transparency = imagecolorallocatealpha($Nueva_Imagen, 255, 255, 255, 127);
							imagefilledrectangle($Nueva_Imagen, 0, 0, 800, $proporcion, $transparency);
							imagecopyresampled($Nueva_Imagen, $Origen, 0, 0, 0, 0, 800, $proporcion, $Ancho, $Alto);
							imagepng($Nueva_Imagen,$destino);

			          		break;
			          	case 'image/gif':
			          		$Origen = imagecreatefromgif($destino);           
			          		imagecopyresized($Nueva_Imagen, $Origen, 0, 0, 0, 0, 800, $proporcion, $Ancho, $Alto);
			          		imagegif($Nueva_Imagen, $destino, 75);
			          		break;
			          }
			        }
				}else{
					$texto='ADVERTENCIA!. \\n \\n El archivo adjunto NO se ha podido subir.';
					print "<script>alert('".$texto."')</script>";
				}
			}
		}

		$obj_bd = new data();
		$obj_bd1 = new data ();
		
		$obj_bd->bd_consultar("Select * from v40t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$num = $registro['id'];
			$idenc=$obj_fun->encrypt($num);
			$ced_sol 	=$registro['ced_sol'];
			$nom_sol 	=$registro['nom_sol'];
			$car 		=$registro['car'];
			$fec_sol 	=$registro['fec_sol'];
			$fec_sol 	=$registro['fec_sol'];
			$hor_sol 	=$registro['hor_sol'];
			$dep 		=$registro['dep'];
			$pro_sol 	=$registro['pro_sol'];		
			$des		=$registro['des'];

			$cor_pro="";
			if($ced!=$ced_sol){
				$obj_bd1->bd_consultar("SELECT cor_pro from m02t where (ced_pro='$ced_sol')");
				if ($obj_bd1->numregistros>0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$cor_pro=$registro1['cor_pro'];				
				}else{
					$obj_bd1->bd_consultar("SELECT cor_pro from m09t where (ced_pro='$ced_sol')");
					if ($obj_bd1->numregistros>0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						$cor_pro=$registro1['cor_pro'];				
					}						
				}
			}
			if($rea=="1"){
				$tabla_mensaje = "<table border='1'>";
				$tabla_mensaje .= "<tr bgcolor='#a6f4eb'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2' color='#9d0000'>SOLICITUD DE MANTENIMIENTO / REPARACIÓN REALIZADA</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "FECHA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $fec_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NÚMERO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $num;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NOMBRE:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $nom_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "CARGO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $car;
				$tabla_mensaje .= "		</td>";		
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "DEPENDENCIA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $dep;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "DESCRIPCIÓN DE LA SOLICITUD";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= $des;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr bgcolor='#a6f4eb'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2'>REALIZADA</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "FECHA EJECUCIÓN:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $fec_eje;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "OBSERVACIONES";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= $des_rea;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "</table>";

				$condicion="id='".$id."'";
				$valores="est='1', rea = '1', fec_eje='$fec_eje', fec_rea='$fec', hor_rea='$hor', rel_res='$rel_res', nom_res='$nom_res', des_rea = '$des_rea', cos = '$cos', cum_esp = '$cum_esp', tie_res = '$tie_res', pre = '$pre', gar = '$gar', nom_arc_rea='$nom_arc'";
				$obj_bd->bd_modificar_cond("v40t",$valores,$condicion);

				if($cor_pro!=""){
					$pag=$obj_fun->encrypt("administracion_solicitudes_mantenimiento_calificar");
					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
					
					$mensaje .= $tabla_mensaje."<br><br>";
					$mensaje .= "<a href ='".$this->web_pag."/page.php?p=".$pag."&c=".$idenc."'>Pulse Aqu&iacute; para Aceptar o Rechazar el procedimiento realizado.</a><br><br>";
					$mensaje .= $this->confidencial;
					$asunto = 'Ejecución de Solicitud de Mantenimiento / Reparación';

					$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje);				
				}
				$texto='SOLICITUD. \\n \\n Se ha ejecutado con éxito.';
				print "<script>alert('".$texto."')</script>";
			}else{
				$tabla_mensaje = "<table border='1'>";
				$tabla_mensaje .= "<tr bgcolor='#ffbfbf'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2' color='#9d0000'>RECHAZO DE SOLICITUD DE MANTENIMIENTO / REPARACIÓN</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "FECHA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $fec_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NÚMERO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $num;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NOMBRE:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $nom_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "CARGO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $car;
				$tabla_mensaje .= "		</td>";		
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "DEPENDENCIA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $dep;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "DESCRIPCIÓN DE LA SOLICITUD";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= $des;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr bgcolor='#ffbfbf'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2'>NO FUE REALIZADO</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "FECHA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $fec;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "OBSERVACIONES";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= $des_rea;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "</table>";

				$condicion="id='".$id."'";
				$valores="est='1', rea = '', fec_eje='$fec_eje', fec_rea='$fec', hor_rea='$hor', rel_res='$rel_res', nom_res='$nom_res', des_rea = '$des_rea', cos = '$cos', cum_esp = '$cum_esp', tie_res = '$tie_res', pre = '$pre', gar = '$gar', nom_arc_rea='$nom_arc_rea'";
				$obj_bd->bd_modificar_cond("v40t",$valores,$condicion);

				if($cor_pro!=""){

					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
					
					$mensaje .= $tabla_mensaje;
					$mensaje .= $this->confidencial;
					$asunto = 'Rechazo de Solicitud de Mantenimiento / Reparación';

					$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje);				
				}
				$texto='SOLICITUD. \\n \\n Se ha rechazado con éxito.';
				print "<script>alert('".$texto."')</script>";
			}
		}
		
		
		$pag='administracion_solicitudes_mantenimiento';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	
	}


	function administracion_solicitudes_mantenimiento_consultar()
	{
		@session_start();
		$nom=$_SESSION['nom'];
		$tip=$_SESSION['tip'];

		$buscar=$_REQUEST['b'];
		$cam_buscar=$_REQUEST['cb'];
		$o_c=$_REQUEST['co'];
		$signo=$_REQUEST['s'];

		$obj_fun= new functions();
		
		$pag_act=$obj_fun->encrypt("administracion_solicitudes_mantenimiento_consultar");
		$pag_rei=$obj_fun->encrypt("administracion_solicitudes_mantenimiento_consultar_reimprimir");
		$pag_ema=$obj_fun->encrypt("administracion_solicitudes_mantenimiento_consultar_email");
		$pag_cre="";

		$tabla	="select id, fec_sol, car, dep, nom_sol, apr, rea, est, cal_sol from v40t";
		$co     =array('0','1','2','3','4', '5', '6', '7', '8','',''); //criterio de ordenacion
		$ti     =array('N°','Fecha','Cargo','Dependencia','Nombre','Aprobada','Ejecutada','Cerrada','Calificada','Ver','Enviar Recordatorio para Calificar');//titulos de columnas
		$an     =array(5,7,15,15,20,7,7,7,7,3,3); //ancho de columnas
		$td     =array('T','T','T','T','T','V','V','V','V','',''); //tipo de datos
		$ali     =array('C','L','L','L','L','C','C','C','C','',''); //Alineación
		$bot    =array('','','','','','','','','','impresion.png','email.png'); //botones
		$lnk_bot=array('','','','','','','','','',$pag_rei,$pag_ema); //link botones
		$enc 	= array('Número','Fecha','Cargo','Dependencia','Nombre'); //encabezados para la búsqueda
		$cam_enc= array('id','fec_sol','car','dep','nom_sol');  //campos para la búsqueda
		$tl="Consultar Solicitudes de Mantenimiento / Reparación"; //titulo de la lista
		
		if($cam_buscar==""){$cam_buscar=$cam_enc[0];}
		if($buscar==""){$buscar="";}
		if($signo==""){$signo=-1;}
		if($o_c==""){$o_c=$co[0];}
		$nue_signo=$signo*-1;

		$listado=new listados();
		$texto.=$listado->crear_2($pag_act,$tl,$tabla,$ti,$an,$td,$ali,$bot,$lnk_bot,$co,$o_c,$signo,$nue_signo,$cam_buscar,$buscar,$pag_cre,"1",$enc,$cam_enc);
		return $texto;				
	}

	function administracion_solicitudes_mantenimiento_consultar_reimprimir(){
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];


		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();

		$id = $_REQUEST['id'];
		$obj_bd = new data();
		$obj_bd->bd_consultar("SELECT * from v40t where (id='$id')");
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
		}
		$solo_lectura=" ";
		if(($registro['est']=='1')||($tip!='9')){
			$solo_lectura=" readonly";
		}
		$pag=$obj_fun->encrypt("administracion_solicitudes_mantenimiento_consultar_reimprimir_guardar");
		$texto="
		<form action='page.php?p=$pag' method='post' name='frm_citar' id='frm_citar'>
			<div id='encabezado'><h2>Solicitud de mantenimiento / reparación $ano</h2></div>
			<div id='formulario' style='width: 75%; display:inline-block;'>
				<input type='hidden' id='txtnue' name='txtnue' value='0'>
				<input type='hidden' id='txtid' name='txtid' value='$id'>
				<ul>
					<li>
						<label for='txtfec_sol'>Fecha:</label>
						<input type='date' id='txtfec_sol' name='txtfec_sol' title='Fecha de la solicitud' maxlength='255' value='{$registro['fec_sol']}' readonly/>
					</li>						
					<li>
						<label for='txthor_sol'>Hora:</label>
						<input type='time' id='txthor_sol' name='txthor_sol' title='Hora de la solicitud' maxlength='255' value='{$registro['hor_sol']}' readonly/>
					</li>
					<li>
						<label for='txtdep'>Dependencia:</label>
						<input type='text' id='txtdep' name='txtdep' title='Dependencia' value='{$registro['dep']}' placeholder='Dependencia' maxlength='255' readonly/>
					</li>						
					<li>
				        <label for='txtpro_sol'>Tipo:</label>
				        <input type='text' id='txtpro_sol' name='txtpro_sol' title='Mantenimiento, Reparación, Limpieza, etc' value='{$registro['pro_sol']}' maxlength='255' readonly/>
			        </li>
					<li>
						<label for='txtdes' style='vertical-align:top;'>Descripción de la solicitud:</label>
						<textarea id='txtdes' name='txtdes' style='height:18%;'  Title='Descripción del daño, avería, mantenimiento o solicitud.' placeholder='Escriba aquí la descripción de la solicitud.' readonly>{$registro['des']}</textarea>
					</li>";
		if($registro['nom_arc']!=''){
			$archivo="uploads/".$_SESSION['ie']."/solicitudes/".$registro['ced_sol']."/".$registro['nom_arc'];
			if(file_exists($archivo)){
				$texto.="<li>
							<a href='".$archivo."?".filemtime($archivo)."' target='_blank' style='font-size:1.5em;'>
								<i class='fa fa-print fa-fw'></i> Ver Imagen
						 	</a>
						 </li>";
			}
		}
		
		if($tip=='9'){			
			$texto.="<li>
						<label for='chkapr'>Aprobado:</label>
						<input type='checkbox' id='chkapr' name='chkapr' title='Active esta casilla para aprobar la solicitud' value='1' ";if($registro['apr']=='1'){$texto.=" checked";}$texto.="/><label for='chkapr' id='lblchkapr' title='Active esta casilla para aprobar la solicitud'><span></span></label>
					</li>
					<li>
						<label for='txtano_des' style='vertical-align:top;'>Observaciones:</label>
						<textarea id='txtano_des' name='txtano_des' style='height:15%;'  Title='Observaciones' placeholder='Escriba aquí la observación.' ";if($registro['apr']=='1'){$texto.=$solo_lectura;}$texto.=">{$registro['ano_des']}</textarea>
					</li>";
		}else{
			$texto.="<li>
						<label for='chkapr'>Aprobado:</label>
						";if($registro['apr']=='1'){$texto.=" Sí";}else{$texto.=" No";}$texto.="
					</li>
					<li>
						<label for='txtano_des' style='vertical-align:top;'>Observaciones:</label>
						<textarea id='txtano_des' name='txtano_des' style='height:15%;'  Title='Observaciones' placeholder='Escriba aquí la observación.' ".$solo_lectura.">{$registro['ano_des']}</textarea>
					</li>";
		}
		$texto.="	
				</ul>
			</div>";
		$texto.="
			<div id='foto_formulario'>
				<div id='foto' style='position:relative'>
					<img src='../img/fotos_".$_SESSION['ie']."/".$registro['ced_sol'].".JPG' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
					<p style='color:#000000; font-size: 0.8em;'>".$registro['nom_sol']."</p>
				</div>
			</div>";
		if(($registro['est']=='1')&&($registro['apr']=='1')){
			$texto.="
			<div id='encabezado'><h2>Ejecución de la Solicitud</h2></div>
			<div id='formulario' style='width: 75%; display:inline-block;'>
				<ul>
					<li>
						<label for='chkrea'>Realizado:</label>
						";if($registro['rea']=='1'){$texto.=" Sí";}else{$texto.=" No";}$texto.="
					</li>
					<li>
						<label for='txtfec_rea'>Fecha:</label>
						<input type='date' id='txtfec_rea' name='txtfec_rea' title='Fecha de la ejecución' maxlength='255' value='{$registro['fec_rea']}' ".$solo_lectura."/>
					</li>
					<li>
						<label for='chkrel_res'>Proveedor Externo:</label>
						";if($registro['rel_res']=='1'){$texto.=" Sí";}else{$texto.=" No";}$texto.="
					</li>
					<li>
						<label for='txtnom_res'>Nombre del Responsable:</label>
						<input type='text' id='txtnom_res' name='txtnom_res' title='Nombre del Responsable' maxlength='255' value='{$registro['nom_res']}' ".$solo_lectura."/>
					</li>
					<li>
						<label for='txtdes_rea' style='vertical-align:top;'>Descripción del proceso realizado:</label>
						<textarea id='txtdes_rea' name='txtdes_rea' style='height:15%;'  Title='Descripción del proceso realizado' placeholder='Escriba aquí la descripción.'".$solo_lectura.">{$registro['des_rea']}</textarea>
					</li>";
				if($registro['nom_arc_rea']!=''){
					$archivo="uploads/".$_SESSION['ie']."/solicitudes/".$registro['ced_res_asi']."/".$registro['nom_arc_rea'];
					if(file_exists($archivo)){
						$texto.="<li>
									<a href='".$archivo."?".filemtime($archivo)."' target='_blank' style='font-size:1.5em;'>
										<i class='fa fa-print fa-fw'></i> Ver Imagen Preceso Realizado
								 	</a>
								 </li>";
					}
				}
			$texto.="
				</ul>";
			if($registro['rel_res']=='1'){
				$texto.="
				<ul id ='cal_pro_ext' style='display: block;'>";
			}else{
				$texto.="
				<ul id ='cal_pro_ext' style='display: none;'>";
			}
			$texto.="	
					<ul>
						<li>
							<label for='txtcos'>Costo  $:</label>
							<input type='text' id='txtcos' name='txtcos' title='Digite sin puntos para los miles' placeholder='Digite sin puntos para los miles' value='{$registro['cos']}' ".$solo_lectura."/>
						</li>
					</ul>
					<ul style='border:0.1em solid #000000;'>
						<li style='display: block; background: #008FD5; width: 100%;text-align: center;'>
							CALIFICACIÓN SERVICIO DE PROVEEDORES
						</li>
						<li style='display: inline-block; background: #C1EBFF; width: 36%;text-align: center;'>
							Cumplimiento Especificaciones del Servicio
						</li>
						<li style='display: inline-block; background: #C1EBFF; width: 20%;text-align: center;'>
							Tiempo de Respuesta
						</li>
						<li style='display: inline-block; background: #C1EBFF; width: 20%;text-align: center;'>
							Precio
						</li>
						<li style='display: inline-block; background: #C1EBFF; width: 20%;text-align: center;'>
							Garantía
						</li>
					</ul>
					<ul style='border:0.1em solid #000000;'>
						<li style='display: inline-block; background: #C1EBFF; width: 36%;'>
							<input type='text' id='txtcum_esp' name='txtcum_esp' title='Cumplimiento Especificaciones del Servicio' style='width: 100%;' value='{$registro['cum_esp']}' ".$solo_lectura."/>
						</li>
						<li style='display: inline-block; background: #C1EBFF; width: 20%;'>
							<input type='text' id='txttie_res' name='txttie_res' title='Cumplimiento Especificaciones del Servicio' style='width: 100%;' value='{$registro['tie_res']}' ".$solo_lectura."/>
						</li>
						<li style='display: inline-block; background: #C1EBFF; width: 20%;'>
							<input type='text' id='txtpre' name='txtpre' title='Cumplimiento Especificaciones del Servicio' style='width: 100%;' value='{$registro['pre']}' ".$solo_lectura."/>
						</li>
						<li style='display: inline-block; background: #C1EBFF; width: 20%;'>
							<input type='text' id='txtgar' name='txtgar' title='Cumplimiento Especificaciones del Servicio' style='width: 100%;' value='{$registro['gar']}' ".$solo_lectura."/>
						</li>
					</ul>
				</ul>
			</div>";
			if($registro['cal_sol']!='0'){
				$texto.="
					
			<div id='encabezado'><h2>Calificación por parte del Solicitante</h2></div>
			<div id='formulario' style='width: 100%; display:inline-block;'>
				<ul>
					<li>
						<label for='txtcal_sol'>Calificación:</label>";
						switch ($registro['cal_sol']) {
							case '1':
								$texto.="<input type='text' value='Deficiente' readonly>";
								break;
							case '2':
								$texto.="<input type='text' value='Insuficiente' readonly>";
								break;
							case '3':
								$texto.="<input type='text' value='Aceptable' readonly>";
								break;
							case '4':
								$texto.="<input type='text' value='Sobresaliente' readonly>";
								break;
							case '5':
								$texto.="<input type='text' value='Excelente' readonly>";
								break;
						}
				$texto.="
					</li>";
				if($registro['ano_sol']!=''){
					$texto.="
					<li>
						<label for='txtano_sol' style='vertical-align:top;'>Observaciones:</label>
						<textarea id='txtano_sol' name='txtano_sol' style='height:15%;'  Title='Observaciones de la calificación' placeholder='Observación a la Calificación.' readonly>{$registro['ano_sol']}</textarea>
					</li>";
				}

				$texto.="		
				</ul>
			</div>";
			} 			
			$texto.="
			<div id='formulario' style='width: 20%; display:inline-block;'>
			</div>";
		}else{
			if($tip=='9'){
				$texto.="
				<div id='formulario' style='width: 75%; display:inline-block;'>
					<ul>
						<li><br></li>
						<li>
							<button type='button' id='btnenviar' name='btnenviar' class='bot_for' onclick='guardar_aprobacion(this.form,this.id)'><i class='fas fa-save'></i>  Enviar</button>
						</li> 
					</ul>
				</div>
				<div id='formulario' style='width: 20%; display:inline-block;'>
				</div>";
			}
		}
		$texto.="
		</form>";
		return $texto;	
	}

	function administracion_solicitudes_mantenimiento_consultar_reimprimir_guardar()
	{	
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		@session_start();
		$ced =$_SESSION['ced_pro'];

		$obj_fun= new functions();

		$id =  $_POST['txtid'];
		$apr = $_POST['chkapr'];
		$ano_des = $_POST['txtano_des'];

		$obj_bd = new data();
		$obj_bd1 = new data ();
		
		$cor_jef_man="";
		if($_SESSION['jef_man']!=$_SESSION['ced_pro']){
			$obj_bd1->bd_consultar("SELECT * from m09t where (ced_pro='".$_SESSION['jef_man']."')");
			if ($obj_bd1->numregistros>0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$cor_jef_man=$registro1['cor_pro'];				
			}
		}
		
		$obj_bd->bd_consultar("Select * from v40t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$num = $registro['id'];
			$ced_sol 	=$registro['ced_sol'];
			$nom_sol 	=$registro['nom_sol'];
			$car 		=$registro['car'];
			$fec_sol 	=$registro['fec_sol'];
			$fec_sol 	=$registro['fec_sol'];
			$hor_sol 	=$registro['hor_sol'];
			$dep 		=$registro['dep'];
			$pro_sol 	=$registro['pro_sol'];		
			$des		=$registro['des'];

			if($apr=="1"){
				$tabla_mensaje = "<table border='1'>";
				$tabla_mensaje .= "<tr bgcolor='#a6f4eb'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2' color='#9d0000'>APROBACIÓN DE SOLICITUD DE MANTENIMIENTO / REPARACIÓN</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "FECHA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $fec_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NÚMERO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $num;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NOMBRE:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $nom_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "CARGO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $car;
				$tabla_mensaje .= "		</td>";		
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "DEPENDENCIA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $dep;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "DESCRIPCIÓN DE LA SOLICITUD";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= $des;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr bgcolor='#a6f4eb'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2'>APROBACIÓN</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "FECHA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $fec;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "OBSERVACIONES";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= $ano_des;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "</table>";

				$condicion="id='".$id."'";
				$valores="apr = '1', est='', ano_des = '$ano_des', fec_apr='$fec', hor_apr='$hor'";
				$obj_bd->bd_modificar_cond("v40t",$valores,$condicion);

				if($cor_jef_man!=""){

					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
					
					$mensaje .= $tabla_mensaje;
					$mensaje .= $this->confidencial;
					$asunto = 'Aprobación de Solicitud de Mantenimiento / Reparación';

					$enviado=$obj_fun->enviar_email($cor_jef_man,$asunto,$mensaje);				
				}
				$texto='SOLICITUD. \\n \\n Se ha aprobado con éxito.';
				print "<script>alert('".$texto."')</script>";
			}else{
				$tabla_mensaje = "<table border='1'>";
				$tabla_mensaje .= "<tr bgcolor='#ffbfbf'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2' color='#9d0000'>RECHAZO DE SOLICITUD DE MANTENIMIENTO / REPARACIÓN</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "FECHA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $fec_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NÚMERO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $num;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NOMBRE:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $nom_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "CARGO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $car;
				$tabla_mensaje .= "		</td>";		
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "DEPENDENCIA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $dep;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "DESCRIPCIÓN DE LA SOLICITUD";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= $des;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr bgcolor='#ffbfbf'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2'>REPROBADA</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "FECHA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $fec;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "OBSERVACIONES";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= $ano_des;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "</table>";

				$condicion="id='".$id."'";
				$valores="apr = '', est='1', ano_des = '$ano_des', fec_apr='$fec', hor_apr='$hor'";
				$obj_bd->bd_modificar_cond("v40t",$valores,$condicion);

				$cor_pro="";
				$obj_bd1->bd_consultar("SELECT cor_pro from m02t where (ced_pro='$ced_sol')");
				if ($obj_bd1->numregistros>0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$cor_pro=$registro1['cor_pro'];				
				}else{
					$obj_bd1->bd_consultar("SELECT cor_pro from m09t where (ced_pro='$ced_sol')");
					if ($obj_bd1->numregistros>0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						$cor_pro=$registro1['cor_pro'];				
					}						
				}

				if($cor_pro!=""){

					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
					
					$mensaje .= $tabla_mensaje;
					$mensaje .= $this->confidencial;
					$asunto = 'Rechazo de Solicitud de Mantenimiento / Reparación';

					$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje);				
				}
				$texto='SOLICITUD. \\n \\n Se ha rechazado con éxito.';
				print "<script>alert('".$texto."')</script>";
			}
		}
		
		
		$pag='administracion_solicitudes_mantenimiento_consultar';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	
	}

	function administracion_solicitudes_mantenimiento_consultar_email()
	{	
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		@session_start();
		$ced =$_SESSION['ced_pro'];
		$cor_pro =$_SESSION['cor_pro'];
		$ape_pro = $_SESSION['ape_pro'];
		$nom_pro = $_SESSION['nom_pro'];

		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$categoria=$_SESSION['categoria'];
		$car=$_SESSION['cargo'];

		$obj_fun= new functions();

		$id = $_REQUEST['id'];

		$obj_bd = new data();
		$obj_bd1 = new data ();
		
		$obj_bd->bd_consultar("Select * from v40t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$num = $registro['id'];
			$idenc=$obj_fun->encrypt($num);
			$ced_sol 	=$registro['ced_sol'];
			$nom_sol 	=$registro['nom_sol'];
			$car 		=$registro['car'];
			$fec_sol 	=$registro['fec_sol'];
			$fec_sol 	=$registro['fec_sol'];
			$hor_sol 	=$registro['hor_sol'];
			$dep 		=$registro['dep'];
			$pro_sol 	=$registro['pro_sol'];		
			$des		=$registro['des'];

			$rea = $registro['rea'];
			$fec_eje = $registro['fec_eje'];
			$rel_res = $registro['rel_res'];
			$nom_res = $registro['nom_res'];
			$des_rea = $registro['des_rea'];
			$cos = $registro['cos'];
			$cum_esp = $registro['cum_esp'];
			$tie_res = $registro['tie_res'];
			$pre = $registro['pre'];
			$gar = $registro['gar'];

			$cor_pro="";
			
			$obj_bd1->bd_consultar("SELECT cor_pro from m02t where (ced_pro='$ced_sol')");
			if ($obj_bd1->numregistros>0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$cor_pro=$registro1['cor_pro'];				
			}else{
				$obj_bd1->bd_consultar("SELECT cor_pro from m09t where (ced_pro='$ced_sol')");
				if ($obj_bd1->numregistros>0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$cor_pro=$registro1['cor_pro'];				
				}						
			}
			
			if($rea=="1"){
				$tabla_mensaje = "<table border='1'>";
				$tabla_mensaje .= "<tr bgcolor='#a6f4eb'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2' color='#9d0000'>SOLICITUD DE MANTENIMIENTO / REPARACIÓN REALIZADA</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "FECHA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $fec_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NÚMERO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $num;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NOMBRE:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $nom_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "CARGO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $car;
				$tabla_mensaje .= "		</td>";		
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "DEPENDENCIA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $dep;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "DESCRIPCIÓN DE LA SOLICITUD";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= $des;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr bgcolor='#a6f4eb'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2'>REALIZADA</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "FECHA EJECUCIÓN:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $fec_eje;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "OBSERVACIONES";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= $des_rea;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "</table>";

				if($cor_pro!=""){
					$pag=$obj_fun->encrypt("administracion_solicitudes_mantenimiento_calificar");
					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
					$mensaje .= "Cordial saludo,<br><br>";
					$mensaje .= "Recuerde que para nuestra Institución es de vital importancia conocer su grado de satisfacción por el mantenimiento o la reparación realizada. Le relacionamos a continuación los detalles de la solicitud y le pedimos que ingrese a la plataforma para realizar la respectiva Calificación.<br><br>";
					$mensaje .= $tabla_mensaje."<br><br>";
					$mensaje .= "<a href ='".$this->web_pag."/page.php?p=".$pag."&c=".$idenc."'>Pulse Aqu&iacute; para Calificar el procedimiento realizado.</a><br><br>";
					$mensaje .= $this->confidencial;
					$asunto = 'Favor Calificar Ejecución de Solicitud de Mantenimiento / Reparación';

					$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje);				
				}
				$texto='RECORDATORIO. \\n \\n Se ha enviado recordatorio de calificación.';
				print "<script>alert('".$texto."')</script>";
			}else{
				
				$texto='ADVERTENCIA. \\n \\n Esta solicitud no fue realizada.';
				print "<script>alert('".$texto."')</script>";
			}
		}
		
		$pag='administracion_solicitudes_mantenimiento_consultar';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	
	}

	function administracion_solicitudes_mantenimiento_listados(){
		@session_start();
		$ced =$_SESSION['ced_pro'];
		$tip =$_SESSION['tip'];

		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());

		$obj_fun = new functions();
		$pag1=$obj_fun->encrypt('administracion_solicitudes_mantenimiento_listados_buscar');
		$pag2=$obj_fun->encrypt('administracion_solicitudes_mantenimiento_listados_estadistico');
		
		$texto.="<div id='encabezado'><h2>LISTADOS Y ESTADÍSTICOS DE MANTENIMIENTO / REPARACIÓN</h2></div>";
		$texto.="<div id='formulario'>
						<ul>";   	
		$texto.="			<li style='width:100%; border:0.1em solid #bebebe; border-radius: 5px; padding: 5px;'>
								<div style='width:10%; display:inline-block; text-align: right;'><p style='font-size: 1.3em;'>Desde</p></div>
								<div style='width:20%; display:inline-block;'><input type='date' id='txtdesde' name='txtdesde' value='$fec' style='width:100%;'></div>
								<div style='width:10%; display:inline-block; text-align: right;'><p style='font-size: 1.3em;'>Hasta</p></div>
								<div style='width:20%; display:inline-block;'><input type='date' id='txthasta' name='txthasta' value='$fec' style='width:100%;'></div>
							";

		if(($tip=='9')||($_SESSION['jef_man']==$_SESSION['ced_pro'])){
			$texto.="		</li>
							<li style='width:100%; border:0.1em solid #bebebe; border-radius: 5px; padding: 5px;'>	
								<div style='width:10%; display:inline-block; text-align: right;'><p style='font-size: 1.3em;'>Dependencia</p></div>
								<div style='width:20%; display:inline-block;'>
									<select name='txtdep' id='txtdep' style='width:100%;'>
								  		<option value=''>Todas ...</option>";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base_gen();
						$obj_bd2->bd_consultar("SELECT des FROM m40t order by des");				
						if ($obj_bd2->numregistros > 0){		
							$i=1;
							while ($i<=$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();		  
								$des=$registro2["des"];
								$texto.="<option value='$des'>$des</option>";
								$i=$i+1;
							}
						}
						$texto.="	</select>
								</div>";
			$texto.="			<div style='width:10%; display:inline-block; text-align: right;'><p style='font-size: 1.3em;'>Cargo</p></div>
								<div style='width:20%; display:inline-block;'>
									<select name='txtcar' id='txtcar' style='width:100%;'>
								  		<option value=''>Todos ...</option>";
						$obj_bd2 = new data ();
						$obj_bd2->bd_consultar("SELECT car FROM v40t group by car order by car");				
						if ($obj_bd2->numregistros > 0){
							$i=1;
							while ($i<=$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();		  
								$des=$registro2["car"];
								$texto.="<option value='$des'>$des</option>";
								$i=$i+1;
							}
						}
						$texto.="	</select>
								</div>
							</li>";
			$texto.="		<li style='width:100%; border:0.1em solid #bebebe; border-radius: 5px; padding: 5px;'>	
								<div style='width:10%; display:inline-block; text-align: right;'><p style='font-size: 1.3em;'>Tipo</p></div>
								<div style='width:20%; display:inline-block;'>
									<select name='txttip' id='txttip' style='width:100%;'>
								  		<option value=''>Todos ...</option>";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base_gen();
						$obj_bd2->bd_consultar("SELECT des FROM m39t order by des");				
						if ($obj_bd2->numregistros > 0){
							$i=1;
							while ($i<=$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();
								$des=$registro2["des"];
								$texto.="<option value='$des'>$des</option>";
								$i=$i+1;
							}
						}
						$texto.="	</select>
								</div>";
			$texto.="			<div style='width:10%; display:inline-block; text-align: right;'><p style='font-size: 1.3em;'>Responsable</p></div>
								<div style='width:20%; display:inline-block;'>
									<select name='txtrel_res' id='txtrel_res' style='width:100%;'>
								  		<option value=''>Todos ...</option>
								  		<option value='0'>Interno</option>
								  		<option value='1'>Externo</option>
								  		</select>
								</div>
							</li>";
		}
		$texto.="			<li style='width:100%; border:0.1em solid #bebebe; border-radius: 5px; padding: 5px;'>
								<div style='width:30%; display:inline-block; text-align: center;'><a href='#' onclick='abrir_enlace_mantenimiento(&quot;$pag1&quot;)'><img src='img/vista.png' width='35' height='35' title='Informe'> </a></div>
								<div style='width:30%; display:inline-block; text-align: center;'><a href='#' onclick='abrir_enlace_mantenimiento(&quot;$pag2&quot;)'><img src='img/estadistico.png' width='35' height='35' title='Estadístico'> </a></div>
							</li>
	   						<li><br></li>";
	   	$texto.="		</ul>
			    </div>";
		return $texto;
	}

	function administracion_solicitudes_mantenimiento_listados_buscar()
	{
		$var_cp=explode(';',$_REQUEST['cp']);
		if($var_cp[5]==""){
			$texto= "<script>window.location='pdf/inf_sol_man.php?cp={$_REQUEST['cp']}'</script>";
		}else{
			$texto= "<script>window.location='pdf/inf_sol_man_rel.php?cp={$_REQUEST['cp']}'</script>";
		}
		return $texto;
	}

	function administracion_solicitudes_mantenimiento_listados_estadistico()
	{
		$texto= "<script>window.location='pdf/inf_sol_man_est.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}
	
/*********************************************************************************************************************************************************************************/

	function administracion_solicitudes_insumos(){
		$ced=$_POST['txtbus'];
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced_pro=$_SESSION['ced_pro'];
		$usu=$_SESSION['usu'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$cat=$_SESSION['categoria'];

		$per_act=$this->buscar_periodo();
		$letra=$_REQUEST['l'];
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('administracion_solicitudes_insumos');
		$pag1=$obj_fun->encrypt('administracion_solicitudes_insumos_crear');
		$pag2=$obj_fun->encrypt('administracion_solicitudes_insumos_consultar');
		$pag3=$obj_fun->encrypt('administracion_solicitudes_insumos_listados');

		$cp="";

		$texto="<div id='superior_lista'>";
		$obj_bd = new data ();
		$obj_bd->bd_consultar("SELECT cal_sol FROM v41t WHERE ced_sol='".$_SESSION['ced']."' and rea='1' and cal_sol='0'");
		if ($obj_bd->numregistros == 0){	
			$texto.="<div id='superior_lista_boton1'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag1&quot;)'><i class='fa fa-plus fa-fw'></i> Crear Solicitud</button></div>";
		}
		if(($tip=="9")||($_SESSION['alm']==$_SESSION['ced_pro'])||($_SESSION['jef_com']==$_SESSION['ced_pro'])){
			$texto.="<div id='superior_lista_boton2'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag2&quot;)'><i class='fa fa-eye fa-fw'></i> Consultar</button></div>";
		}
		$texto.="<div id='superior_lista_boton3'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag3&quot;)'><i class='fa fa-chart-line fa-fw'></i> Listados</button></div>";
		
		$texto.="</div>";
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

		if (($letra=='')||($letra=='%'))
		{	
			$texto.="<div id='encabezado_lista'><h2>Insumos / Suministros Pendientes $ano</h2></div>";
		}
		else
		{
			$texto.="<div id='encabezado_lista'><h2>Insumos / Suministros Pendientes Filtradas por $letra $ano</h2></div>";
		}
		$dep="";
		$pre_apr_sol="";

		$sql ="SELECT id, fec_sol, car, nom_sol, apr, cal_sol, est, rea, ced_sol FROM v41t where (nom_sol like '".$letra."%') and (((apr='') and (est='') and (rev='') and (ced_sol='$ced_pro')) or ((apr='1') and (rea='1') and (est='1') and (cal_sol='0') and (ced_sol='$ced_pro'))";
		if($cat=="empleados"){
			if(($tip=="9")||($_SESSION['jef_com']==$_SESSION['ced_pro'])){  //administrador
				if($_SESSION['pre_apr_sol']=='1'){
					$sql.=" or ((rev='1') and (apr='') and (est=''))";
				}
			}else{
				if($_SESSION['alm']==$_SESSION['ced_pro']){  //Almacenista
					$sql.=" or ((apr='1') and (est=''))";
				}
			}
		}else{
			if($_SESSION['pre_apr_sol']=='1'){
				if($tip==1){
					$pre_apr_sol="1";
					if($sec==0){
						$sql.=" or ((rev='') and (apr='') and (est='') and ((car='Maestro') or (car='Pastoral') or (car='Desarrollo Humano')) and (sec='0'))";
					}else{
						if($sec==1){
							$sql.=" or ((rev='') and (apr='') and (est='') and ((car='Maestro') or (car='Pastoral') or (car='Desarrollo Humano')) and (sec='1'))";
						}else{
							$sql.=" or ((rev='') and (apr='') and (est='') and ((car='Maestro') or (car='Pastoral') or (car='Desarrollo Humano')))";
						}
					}
				}
			}
		}
		$sql.=")  order by fec_sol";
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd->bd_consultar($sql);		
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:15%'><h4>Fecha</h4></div>
						 <div id='col2' style='width:20%'><h4>Cargo</h4></div>
						 <div id='col3' style='width:35%'><h4>Nombre</h4></div>
						 <div id='col4' style='width:15%'><h4>Estado</h4></div>
						 ";
			if($tip=="9"){		 
				$texto.="<div id='col5' style='width:3%'><img src='img/autoriza.png' width='20' height='20' title='Señale un registro para APROBAR'></div>";
			}else{
				if($cat=="empleados"){
					if($_SESSION['jef_com']==$_SESSION['ced_pro']){		 
						$texto.="<div id='col5' style='width:3%'><img src='img/autoriza.png' width='20' height='20' title='Señale un registro para CONSULTAR'></div>";
					}else{
						if($_SESSION['alm']==$_SESSION['ced_pro']){
							$texto.="<div id='col5' style='width:3%'><img src='img/refresh.png' width='20' height='20' title='Señale un registro para ENTREGAR'></div>";
						}
					}
				}else{
					if($pre_apr_sol=="1"){
						$texto.="<div id='col5' style='width:3%'><img src='img/autoriza.png' width='20' height='20' title='Señale un registro para PRE-APROBAR'></div>";
					}
				}
			}	
			$texto.="	<div id='col6' style='width:3%'><img src='img/modificar.png' width='20' height='20' title='Señale un registro para MODIFICAR'></div>
						<div id='col7' style='width:3%'><img src='img/eliminar.png' width='20' height='20' title='Señale un registro para ELIMINAR'></div>
						<div id='col8' style='width:3%'><img src='img/estrella.png' width='20' height='20' title='Señale un registro para CALIFICAR'></div>";
			
			$texto.="</li>";
			$pag=$obj_fun->encrypt('administracion_solicitudes_insumos_aprobar');
			$pag2=$obj_fun->encrypt('administracion_solicitudes_insumos_realizar');
			$pag3=$obj_fun->encrypt('administracion_solicitudes_insumos_editar');
			$pag4=$obj_fun->encrypt('administracion_solicitudes_insumos_eliminar');
			$pag5=$obj_fun->encrypt('administracion_solicitudes_insumos_calificar');
			$pag6=$obj_fun->encrypt('administracion_solicitudes_insumos_revisar');
			$men='CANCELAR';
			$mensaje='Eliminar';
			
			$i=1;
			$fondo=false;
			$fila=0;
	        $tot_ti=3;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$id=$registro["id"];
				$idenc=$obj_fun->encrypt($id);
				$fec_sol=$registro["fec_sol"];
				$car=$registro["car"];
				$nom_sol=$registro["nom_sol"];
				$apr=$registro["apr"];
				$est=$registro["est"];
				$rea=$registro["rea"];
				$cal_sol=$registro["cal_sol"];
				$clase_autorizado="id='icono_listado".$fila."_4' style='visibility : hidden;' class='ocultar' title='Pendiente por revisar'";
				if($apr=="1"){
					$estado="Aprobado";
					if(($rea=='1')&&($est=='1')&&($cal_sol=="0")){
						$estado = "Por Calificar";
						$clase_autorizado="style='opacity:1; filter:alpha(opacity=100);' class='parpadea' name='parpadeante' title='Pendiente por revisar'";
					}					
				}else{
					$estado="Pendiente";
				}
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							<div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.="";$texto.=">								
								<div id='col1' style='width:15%'>$fec_sol</div>
								<div id='col2' style='width:20%'>$car</div>
								<div id='col3' style='width:35%; text-align:left'>$nom_sol</div>
								<div id='col4' style='width:15%'>".$estado." <img ".$clase_autorizado." src='img/requerimientos.png' width='20' height='20'></div>";
				if($apr==""){
					if($registro['ced_sol']==$_SESSION['ced_pro']){
						$texto.="<div id='col5' style='width:3%'></div>";
						$texto.="<div id='col6' style='width:3%'><a href='page.php?p=$pag3&c=$idenc'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/modificar.png' width='20' height='20' title='Modificar'></a></div>
								 <div id='col7' style='width:3%'><a href=# onclick='accion_registro(&quot;$pag4&quot;,&quot;$idenc&quot;,&quot;$mensaje&quot;,&quot;$cp&quot;)'><img id='icono_listado".$fila."_2' style='visibility : hidden;' class='ocultar' src='img/eliminar.png' width='20' height='20' title='Eliminar'></a></div>";
						$texto.="<div id='col8' style='width:3%'></div>";
					}else{
						if($cat=="empleados"){
							if($tip=="9"){
								$texto.="
								<div id='col5' style='width:3%'><a href='page.php?p=$pag&c=$idenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/autoriza.png' width='20' height='20' title='Aprobar'></a></div>";
							}else{								
								$texto.="	<div id='col5' style='width:3%'></div>";
							}
						}else{
							if($pre_apr_sol=="1"){
								$texto.="<div id='col5' style='width:3%'><a href='page.php?p=$pag6&c=$idenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/autoriza.png' width='20' height='20' title='Revisar'></a></div>";
							}else{
								$texto.="<div id='col5' style='width:3%'></div>";
							}
						}
						if($_SESSION['jef_com']==$_SESSION['ced_pro']){
							$texto.="<div id='col6' style='width:3%'><a href='page.php?p=$pag3&c=$idenc'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/modificar.png' width='20' height='20' title='Modificar'></a></div>";
						}else{
							$texto.="<div id='col6' style='width:3%'></div>";
						}
						$texto.="	<div id='col7' style='width:3%'></div>";
						$texto.="	<div id='col8' style='width:3%'></div>";
					}
				}else{
					//ya fue aprobada
					if($registro['ced_sol']==$_SESSION['ced']){
						if(($rea=='1')&&($est=='1')&&($cal_sol=="0")){
							$texto.="<div id='col5' style='width:3%'></div>";
							$texto.="<div id='col6' style='width:3%'></div>";
							$texto.="<div id='col7' style='width:3%'></div>";
							$texto.="<div id='col8' style='width:3%'><a href='page.php?p=$pag5&c=$idenc'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/estrella.png' width='20' height='20' title='Calificar'></a></div>";
						}else{
							if($_SESSION['alm']==$_SESSION['ced_pro']){						
								$texto.="<div id='col5' style='width:3%'><a href='page.php?p=$pag2&c=$idenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/refresh.png' width='20' height='20' title='Entregar'></a></div>";
							}else{
								$texto.="<div id='col5' style='width:3%'></div>";								
							}
							$texto.="<div id='col6' style='width:3%'></div>";
							$texto.="<div id='col7' style='width:3%'></div>";
							$texto.="<div id='col8' style='width:3%'></div>";
						}
					}else{
						if($_SESSION['alm']==$_SESSION['ced_pro']){						
							$texto.="<div id='col5' style='width:3%'><a href='page.php?p=$pag2&c=$idenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/refresh.png' width='20' height='20' title='Entregar'></a></div>";
						}else{
							$texto.="<div id='col5' style='width:3%'></div>";								
						}
						$texto.="<div id='col6' style='width:3%'></div>";
						$texto.="<div id='col7' style='width:3%'></div>";
						$texto.="<div id='col8' style='width:3%'></div>";
					}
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

	function administracion_solicitudes_insumos_crear()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$dia_sem=date('w', time());

		$obj_fun= new functions();

		$nombre_dias=array("Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado");
		$letra_dias=array("D", "L", "M", "X", "J", "V", "S");

		$dias_sol = explode(",",$_SESSION['dias_sol']);

		$dias_texto = array();

		foreach ($dias_sol as $letra) {
		    $pos = array_search($letra, $letra_dias);
		    if ($pos !== false) {
		        $dias_texto[] = $nombre_dias[$pos];
		    }
		}

		$cantidad = count($dias_texto);

		if ($cantidad == 1) {
		    $texto_dias = "el día ".$dias_texto[0];
		} elseif ($cantidad == 2) {
		    $texto_dias = "los días ".implode(" y ", $dias_texto);
		} else {
		    $ultimo = array_pop($dias_texto);
		    $texto_dias = "los días ".implode(", ", $dias_texto) . " y " . $ultimo;
		}

		switch ($dia_sem) {
			case '0':
				$dia_sem = "D";
				break;
			case '1':
				$dia_sem = "L";
				break;
			case '2':
				$dia_sem = "M";
				break;
			case '3':
				$dia_sem = "X";
				break;
			case '4':
				$dia_sem = "J";
				break;
			case '5':
				$dia_sem = "V";
				break;
			case '6':
				$dia_sem = "S";
				break;
		}
		$hor_ini="00:00";
		$hor_fin="23:59";
		if(isset($_SESSION['hor_sol'])){
			if($_SESSION['hor_sol']!=""){
				$mat_horas = explode("-",$_SESSION['hor_sol']);
				if($mat_horas[0]!=""){
					$hor_ini = date("H:i",strtotime($mat_horas[0].":00"));
				}
				if($mat_horas[1]!=""){
					$hor_fin = date("H:i",strtotime($mat_horas[1].":00"));
				}
			}
		}
		$texto_horas="";
		if($hor_ini!='00:00'){
			if($hor_fin!='23:59'){
				$texto_horas = ", entre las ".$hor_ini." y las ".$hor_fin;
			}else{
				$texto_horas = ", desde las ".$hor_ini;
			}
		}else{
			if($hor_fin!='23:59'){
				$texto_horas = ", hasta las ".$hor_fin;
			}
		}
		if(in_array($dia_sem,$dias_sol)){			
			if(($hor >= $hor_ini) && ($hor <= $hor_fin)) {
				solicitar2:
				$pag=$obj_fun->encrypt("administracion_solicitudes_insumos_guardar");
				$readonly = $_SESSION['jef_com']==$_SESSION['ced_pro'] ? "" : "readonly";
				$texto="
					<div id='encabezado'><h2>Solicitud de Insumos / Suministros $ano</h2></div>
					<div id='formulario' style='width: 75%; display:inline-block;'>
						<form action='page.php?p=$pag' method='post' name='frm_citar' id='frm_citar' enctype='multipart/form-data'>
							<input type='hidden' id='txtnue' name='txtnue' value='1'>
							<input type='hidden' id='txtid' name='txtid' value=''>
							<ul>
								<li>
									<label for='txtfec_sol'>Fecha:</label>
									<input type='date' id='txtfec_sol' name='txtfec_sol' title='Fecha de la solicitud' maxlength='255' value='{$fec}' $readonly/>
								</li>						
								<li>
									<label for='txthor_sol'>Hora:</label>
									<input type='time' id='txthor_sol' name='txthor_sol' title='Hora de la solicitud' maxlength='255' value='{$hor}' $readonly/>
								</li>
								<li>
									<label for='txtdep'>Dependencia:</label>
									<select name='txtdep' id='txtdep' onChange='Agregar_opcion_select(this.id)' title='Dependencia' required>
										  <option value=''>...</option>
										  <option value='-'>Agregar ...</option>";
								$obj_bd2 = new data ();
								$obj_bd2->bd_base_gen();
								$obj_bd2->bd_consultar("SELECT des FROM m40t WHERE des<>'' order by des");				
								if ($obj_bd2->numregistros > 0){		
									$i=1;
									while ($i<=$obj_bd2->numregistros){
										$registro2 = $obj_bd2->bd_extraer();		  
										$des=$registro2["des"];
										$texto.="<option value='$des'>$des</option>";
										$i=$i+1;
									}
								}
								if(intval($_SESSION['dias_pre_ent_ins'])!=0)
								$fec_pre_ent = date("Y-m-d", strtotime($fec." + ".$_SESSION['dias_pre_ent_ins']." days"));
								$texto.="</select>
								</li>
								<li>
									<label for='txtfec_pre_ent'>Fecha Prevista de Entrega:</label>
									<input type='date' id='txtfec_pre_ent' name='txtfec_pre_ent' title='Fecha de la solicitud' maxlength='255' value='{$fec_pre_ent}' readonly/>
								</li>	
								<li>
									<label for='txtdes' style='vertical-align:top;'>Justificación de la solicitud:</label>
									<textarea id='txtdes' name='txtdes' style='height:15%;' Title='Explique para qué requiere los insumos solicitados' placeholder='Explique para qué requiere los insumos solicitados' required></textarea>
								</li>
								<li>
									<label for='txtarc' style='vertical-align:top;'>Adjuntar Imagen (opcional):</label>
									<input type='file' name='txtarc' id='txtarc' accept='image/*'>
								</li>						
								<li>
									<ul style='border:0.1em solid #000000;'>
										<li style='display: block; background: #008FD5; width: 100%;text-align: center; font-size:1.3em;'>
											ARTÍCULOS
										</li>
										<li style='display: inline-block; background: #C1EBFF; width: 75%;text-align: center; font-size:1.3em;'>
											Descripción
										</li>
										<li style='display: inline-block; background: #C1EBFF; width: 13%;text-align: center; font-size:1.3em;'>
											Unidad
										</li>
										<li style='display: inline-block; background: #C1EBFF; width: 10%;text-align: center; font-size:1.3em;'>
											Cantidad
										</li>
									</ul>
									<ul id='ul_articulos' style='border:0.1em solid #000000;'>
										<li style='display: inline-block; background: #C1EBFF; width: 75%; font-size:1.3em;'>
											<select id='txtart0' name='txtart0' style='width: 100%;' onChange='Agregar_opcion_select(this.id)' required>
												  <option value=''>Seleccione una opción</option>
												  <option value='-'>Agregar ...</option>";
										$obj_bd3 = new data ();
										$obj_bd3->bd_base_gen();
										$obj_bd3->bd_consultar("SELECT des FROM m41t order by des");				
										if ($obj_bd3->numregistros > 0){
											$j=0;
											while ($j<$obj_bd3->numregistros){
												$registro3 = $obj_bd3->bd_extraer();		  
												$des=addslashes(trim($registro3["des"]));
												$texto.="<option value='$des'>$des</option>";
												$j++;
											}
										}
										$texto.="
											</select>
										</li>
										<li style='display: inline-block; background: #C1EBFF; width: 13%; font-size:1.3em;'>
											<select id='txtuni0' name='txtuni0' style='width: 100%;' onChange='Agregar_opcion_select(this.id)' required>
												  <option value=''>Seleccione una opción</option>
												  <option value='-'>Agregar ...</option>";
										$obj_bd3 = new data ();
										$obj_bd3->bd_base_gen();
										$obj_bd3->bd_consultar("SELECT des FROM m45t order by des");				
										if ($obj_bd3->numregistros > 0){
											$j=0;
											while ($j<$obj_bd3->numregistros){
												$registro3 = $obj_bd3->bd_extraer();		  
												$des=trim($registro3["des"]);
												$texto.="<option value='$des'>$des</option>";
												$j++;
											}
										}
										$texto.="
											</select>
										</li>
										<li style='display: inline-block; background: #C1EBFF; width: 10%; font-size:1.3em;'>
											<input type='number' id='txtcan_sol0' name='txtcan_sol0' title='Cantidad' min='0' placeholder='0' style='width: 100%; text-align: center;'  onKeyDown='return solo_numeros(event)' required/>
										</li>
									</ul>
									<ul>
										<li><br></li>
										<li>
										<button type='button' class='bot_for' name = 'agregar' onclick='articulo_crear()'><i class='fa fa-plus fa-fw'></i> Agregar</button>
										<input id='txtcon' name='txtcon' type='hidden' value='1'/>
									</ul>
								</li>
								<li><br></li>
								<li>
									<button type='button' id='btnenviar' name='btnenviar' class='bot_for' onclick='guardar_insumos(this.form,this.id)'><i class='fas fa-save'></i>  Enviar</button>
								</li>
							</ul>
						</form>
					</div>		
				";
				$texto.="
					<div id='foto_formulario'>
						<div id='foto' style='position:relative'>
							<img src='../img/fotos_".$_SESSION['ie']."/".$ced.".JPG' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
						</div>
					</div>";
			}else{
				if($_SESSION['tip_dia_sol'][1]=='0'){
					goto solicitar2;
				}
				$texto="<div id='encabezado'><h2>Solicitud de Insumos / Suministros $ano</h2></div>";
				$texto.="<div id='formulario'>
						<ul>
						<li><label>Estimado educador,</label></li>
						<li><label style='width:100%;'>Le recordamos que las solicitudes únicamente se podrán realizar ".$texto_dias.$texto_horas.".
			Agradecemos su comprensión y colaboración para el cumplimiento de este lineamiento.</label>
						</li>
						</ul>";
			}
		}else{
			if($_SESSION['tip_dia_sol'][1]=='0'){
				goto solicitar2;
			}
			$texto="<div id='encabezado'><h2>Solicitud de Insumos / Suministros $ano</h2></div>";
			$texto.="<div id='formulario'>
						<ul>
						<li><label>Estimado educador,</label></li>
						<li><label style='width:100%;'>Le recordamos que las solicitudes únicamente se podrán realizar ".$texto_dias.$texto_horas.".
			Agradecemos su comprensión y colaboración para el cumplimiento de este lineamiento.</label>
						</li>
						</ul>";

		}
		return $texto;	
	}

	function administracion_solicitudes_insumos_guardar()
	{	
		@session_start();
		$ced =$_SESSION['ced_pro'];
		$cor_pro =$_SESSION['cor_pro'];
		$ape_pro = $_SESSION['ape_pro'];
		$nom_pro = $_SESSION['nom_pro'];
		$nom_sol = $nom_pro." ".$ape_pro;

		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$categoria=$_SESSION['categoria'];
		$car=$_SESSION['cargo'];

		$obj_fun= new functions();

		$nue 		=trim($_POST['txtnue']);
		$id 		=trim($_POST['txtid']);
		$fec_sol 	=trim($_POST['txtfec_sol']);
		$hor_sol 	=trim($_POST['txthor_sol']);
		$dep 		=trim($_POST['txtdep']);
		$des 		=trim($_POST['txtdes']);
		$nom_arc    ='';
		$rev 		='';
		$usu_rev	='';
		$fec_rev	='0000-00-00 00:00:00';
		if (($_SERVER['REQUEST_METHOD'] == 'POST') and isset($_FILES['txtarc'])){
			$carpeta = 'uploads/';
			if(!file_exists($carpeta)){
			  mkdir($carpeta);
			}
			$carpeta = 'uploads/'.$_SESSION['ie'].'/';
			if(!file_exists($carpeta)){
			  mkdir($carpeta);
			}
			$carpeta = 'uploads/'.$_SESSION['ie'].'/solicitudes/';
			if(!file_exists($carpeta)){
			  mkdir($carpeta);
			}
			$carpeta = 'uploads/'.$_SESSION['ie'].'/solicitudes/'.$ced."/";
			if(!file_exists($carpeta)){
			  mkdir($carpeta);
			}
			$nombre_archivo = basename($_FILES['txtarc']['name']);
			if($nombre_archivo!=''){  
				$tipo_archivo = $_FILES['txtarc']['type']; 
				$tamano_archivo = $_FILES['txtarc']['size'];
				$tmp_archivo=$_FILES['txtarc']['tmp_name'];
				$destino=$carpeta.$nombre_archivo;
				if(file_exists($destino)){
					unlink($destino);
				}
				$estado = "";
				if(move_uploaded_file($tmp_archivo, $destino)){
					$nom_arc=$nombre_archivo;
					$Proporciones_Archivo = getimagesize($destino);     
			        $Ancho = $Proporciones_Archivo[0];                                   
			        $Alto = $Proporciones_Archivo[1];
			        $proporcion=$Alto/$Ancho*800;
			        if($Ancho>800){
			          $Nueva_Imagen = imagecreatetruecolor(800, $proporcion);     
			          switch ($tipo_archivo) {
			          	case 'image/jpeg':
			          		$Origen = imagecreatefromjpeg($destino);           
			          		imagecopyresized($Nueva_Imagen, $Origen, 0, 0, 0, 0, 800, $proporcion, $Ancho, $Alto);
			          		imagejpeg($Nueva_Imagen, $destino, 75);
			          		break;
			          	case 'image/png':
			          		$Origen = imagecreatefrompng($destino);           
			         
			          		imagealphablending($Nueva_Imagen, false);
							imagesavealpha($Nueva_Imagen,true);
							$transparency = imagecolorallocatealpha($Nueva_Imagen, 255, 255, 255, 127);
							imagefilledrectangle($Nueva_Imagen, 0, 0, 800, $proporcion, $transparency);
							imagecopyresampled($Nueva_Imagen, $Origen, 0, 0, 0, 0, 800, $proporcion, $Ancho, $Alto);
							imagepng($Nueva_Imagen,$destino);

			          		break;
			          	case 'image/gif':
			          		$Origen = imagecreatefromgif($destino);           
			          		imagecopyresized($Nueva_Imagen, $Origen, 0, 0, 0, 0, 800, $proporcion, $Ancho, $Alto);
			          		imagegif($Nueva_Imagen, $destino, 75);
			          		break;
			          }
			        }
				}else{
					$texto='ADVERTENCIA!. \\n \\n El archivo adjunto NO se ha podido subir.';
					print "<script>alert('".$texto."')</script>";
				}
			}
		}
		$con =trim($_POST['txtcon']);
		$mat_art=array(array(),array());
		for($i=0;$i<$con;$i++){
			if(($_POST['txtcan_sol'.$i]!="0")&&($_POST['txtcan_sol'.$i]!="")){
				$mat_art[0][]=$_POST['txtart'.$i];
				$mat_art[1][]=$_POST['txtcan_sol'.$i];
				$mat_art[2][]=$_POST['txtuni'.$i];
			}
		}

		$apr='';
		
		$obj_bd = new data();
		$obj_bd1 = new data ();
		$obj_bd2 = new data ();
		$obj_bd2->bd_base_gen();

		$cor_adm="";
		if($tip!="9"){
			if($_SESSION['pre_apr_sol']==''){
				$obj_bd1->bd_consultar("SELECT * from m09t where (tip='9')");
				if ($obj_bd1->numregistros>0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$cor_adm=$registro1['cor_pro'];				
				}
			}else{
				if($_SESSION['categoria']=="maestros"){
					if($tip=="1"){
						$rev='1';
						$usu_rev = $nom_pro." ".$ape_pro;
						$fec_rev = date('Y-m-d H:i:s',time());
						$obj_bd1->bd_consultar("SELECT * from m09t where (tip='9')");
						if ($obj_bd1->numregistros>0)
						{
							$registro1 = $obj_bd1->bd_extraer();
							$cor_adm=$registro1['cor_pro'];				
						}
					}else{						
						$obj_bd1->bd_consultar("SELECT * from m02t where (tip='1') and ((sec='{$sec}')or(sec='2'))");
						if ($obj_bd1->numregistros>0){
							$i=0;
							while($i<$obj_bd1->numregistros){
								$registro1 = $obj_bd1->bd_extraer();
								if($i!=0){$cor_adm.=",";}
								$cor_adm.=$registro1['cor_pro'];
								$i++;
							}				
						}
					}
				}else{
					$rev='1';
					$obj_bd1->bd_consultar("SELECT * from m09t where (tip='9')");
					if ($obj_bd1->numregistros>0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						$cor_adm=$registro1['cor_pro'];				
					}
				}
			}
		}else{
			$apr='1';
		}
		
		$obj_bd->bd_consultar("Select id from v41t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$num = $registro['id'];

			$tabla_mensaje = "<table border='1'>";
			$tabla_mensaje .= "<tr bgcolor='#a6f4eb'>";
			$tabla_mensaje .= "		<td colspan='4'>";
			$tabla_mensaje .= "	<font size='+2' color='#9d0000'>MODIFICACIÓN DE SOLICITUD DE INSUMOS / SUMINISTROS</font>";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "FECHA:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $fec_sol;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "NÚMERO:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $num;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "NOMBRE:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $nom_sol;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "CARGO:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $car;
			$tabla_mensaje .= "		</td>";		
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "DEPENDENCIA:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td colspan='3'>";
			$tabla_mensaje .= $dep;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "JUSTIFICACIÓN:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td colspan='3'>";
			$tabla_mensaje .= $des;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr bgcolor='#a6f4eb'>";
			$tabla_mensaje .= "		<td colspan='4'>";
			$tabla_mensaje .= "ARTÍCULOS";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr bgcolor='#a6f4eb'>";
			$tabla_mensaje .= "		<td colspan='2'>";
			$tabla_mensaje .= "DESCRIPCIÓN";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "UNIDAD";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "CANTIDAD";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			for($i=0;$i<$con;$i++){
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='2'>";
				$tabla_mensaje .= $mat_art[0][$i];
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $mat_art[2][$i];
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $mat_art[1][$i];
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
			}
			$tabla_mensaje .= "</table>";

			$archivo="uploads/".$_SESSION['ie']."/solicitudes/".$ced."/".$registro['nom_arc'];
			if(file_exists($archivo)){
				unlink($archivo);
			}
			
			if($nom_arc!=""){
				$condicion="id='".$registro['id']."'";
				$valores="dep = '$dep', des = '$des', nom_arc='$nom_arc'";
				$obj_bd->bd_modificar_cond("v41t",$valores,$condicion);
			}else{
				$condicion="id='".$registro['id']."'";
				$valores="dep = '$dep', des = '$des'";
				$obj_bd->bd_modificar_cond("v41t",$valores,$condicion);
			}
			for($i=0;$i<count($mat_art[0]);$i++){
				$obj_bd2->bd_consultar("SELECT * from m41t where (des='{$mat_art[0][$i]}')");
				if ($obj_bd2->numregistros==0)
				{
					$campos="des, uni";
					$valores="'{$mat_art[0][$i]}','{$mat_art[2][$i]}'";
					$obj_bd2->bd_insertar("m41t",$campos,$valores);
				}

				$obj_bd2->bd_consultar("SELECT * from m45t where (des='{$mat_art[2][$i]}')");
				if ($obj_bd2->numregistros==0)
				{
					$campos="des";
					$valores="'{$mat_art[2][$i]}'";
					$obj_bd2->bd_insertar("m45t",$campos,$valores);
				}

				$can_apr=0;

				if($tip=="9"){
					$can_apr=$mat_art[1][$i];
				}
				$obj_bd1->bd_consultar("SELECT * from v42t where (id_sol='".$registro['id']."') and (art_sol='{$mat_art[0][$i]}')");
				if ($obj_bd1->numregistros==0)
				{
					$campos="id_sol, art_sol, can_sol, uni, can_apr";
					$valores="'".$registro['id']."', '{$mat_art[0][$i]}', '{$mat_art[1][$i]}', '{$mat_art[2][$i]}', '$can_apr'";
					$obj_bd1->bd_insertar("v42t",$campos,$valores);
				}else{
					$registro1 = $obj_bd1->bd_extraer();

					$condicion="id='".$registro2['id']."'";
					$valores="art_sol = '{$mat_art[0][$i]}', can_sol = '{$mat_art[1][$i]}', uni = '{$mat_art[2][$i]}', can_apr = '$can_apr'";
					$obj_bd1->bd_modificar_cond("v42t",$valores,$condicion);
				}
			}

			if($cor_adm!=""){

				$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
				
				$mensaje .= $tabla_mensaje;
				$mensaje .= $this->confidencial;
				$asunto = 'Modificación de Solicitud de Insumos / Suministros';

				$enviado=$obj_fun->enviar_email($cor_adm,$asunto,$mensaje);				
			}
		}else{
			date_default_timezone_set("America/Bogota");
			$hor=date('H:i', time());
			$fec=date('Y-m-d', time());
			$hor_apr=date('H:i', time());
			$fec_apr=date('Y-m-d', time());	

			$campos="ced_sol, nom_sol, dep, des, fec_sol, hor_sol, car, sec, apr, fec_apr, hor_apr, nom_arc, usu, fec_cre, hor_cre, rev";
			$valores="'$ced', '$nom_sol', '$dep', '$des', '$fec_sol', '$hor_sol', '$car', '$sec', '$apr', '$fec_apr', '$hor_apr', '$nom_arc', '$ced', '$fec', '$hor','$rev'";
			$obj_bd->bd_insertar("v41t",$campos,$valores);

			$obj_bd2->bd_consultar("SELECT * from m40t where (des='$dep')");
			if ($obj_bd2->numregistros==0)
			{
				$campos="des";
				$valores="'$dep'";
				$obj_bd2->bd_insertar("m40t",$campos,$valores);
			}

			$obj_bd1->bd_consultar("SELECT id from v41t where (ced_sol='$ced') order by id desc limit 1");
			if ($obj_bd1->numregistros>0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$num=$registro1['id'];				
			}

			for($i=0;$i<count($mat_art[0]);$i++){
				$obj_bd2->bd_consultar("SELECT * from m41t where (des='{$mat_art[0][$i]}')");
				if ($obj_bd2->numregistros==0)
				{
					$campos="des, uni";
					$valores="'{$mat_art[0][$i]}','{$mat_art[2][$i]}'";
					$obj_bd2->bd_insertar("m41t",$campos,$valores);
				}

				$obj_bd2->bd_consultar("SELECT * from m45t where (des='{$mat_art[2][$i]}')");
				if ($obj_bd2->numregistros==0)
				{
					$campos="des";
					$valores="'{$mat_art[2][$i]}'";
					$obj_bd2->bd_insertar("m45t",$campos,$valores);
				}

				$can_apr=0;

				if($tip=="9"){
					$can_apr=$mat_art[1][$i];
				}

				$campos="id_sol, art_sol, uni, can_sol, can_apr";
				$valores="'$num', '{$mat_art[0][$i]}', '{$mat_art[2][$i]}', '{$mat_art[1][$i]}', '$can_apr'";
				$obj_bd->bd_insertar("v42t",$campos,$valores);
			}
			

			$tabla_mensaje = "<table border='1'>";
			$tabla_mensaje .= "<tr bgcolor='#a6f4eb'>";
			$tabla_mensaje .= "		<td colspan='4'>";
			$tabla_mensaje .= "<font size='+2' color='#9d0000'>SOLICITUD DE INSUMOS / SUMINISTROS</font>";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "FECHA:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $fec_sol;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "NÚMERO:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $num;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "NOMBRE:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $nom_sol;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "CARGO:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $car;
			$tabla_mensaje .= "		</td>";		
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "DEPENDENCIA:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td colspan='3'>";
			$tabla_mensaje .= $dep;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "JUSTIFICACIÓN:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td colspan='3'>";
			$tabla_mensaje .= $des;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr bgcolor='#a6f4eb'>";
			$tabla_mensaje .= "		<td colspan='4'>";
			$tabla_mensaje .= "ARTÍCULOS";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr bgcolor='#a6f4eb'>";
			$tabla_mensaje .= "		<td colspan='2'>";
			$tabla_mensaje .= "DESCRIPCIÓN";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "UNIDAD";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "CANTIDAD";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			for($i=0;$i<$con;$i++){
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='2'>";
				$tabla_mensaje .= $mat_art[0][$i];
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $mat_art[2][$i];
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='2'>";
				$tabla_mensaje .= $mat_art[1][$i];
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
			}

			$tabla_mensaje .= "</table>";

			if($cor_adm!=""){

				$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
				$mensaje .= $tabla_mensaje;
				$mensaje .= $this->confidencial;
				$asunto = 'Solicitud de Insumos / Suministros';
				$enviado=$obj_fun->enviar_email($cor_adm,$asunto,$mensaje);				
			}
			
		}
		$obj_fun= new functions();
		$texto='SOLICITUD. \\n \\n Se ha guardado con éxito';
		print "<script>alert('".$texto."')</script>";
		$pag='administracion_solicitudes_insumos';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
	}

	function administracion_solicitudes_insumos_editar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];


		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();

		$id = $obj_fun->decrypt($_REQUEST['c']);
		$obj_bd = new data();
		$obj_bd1 = new data();

		$obj_bd->bd_consultar("SELECT * from v41t where (id='$id')");
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
		}
		$pag=$obj_fun->encrypt("administracion_solicitudes_insumos_guardar");
		$texto="
			<div id='encabezado'><h2>Modificar solicitud de Insumos / Suministros $ano</h2></div>
			<div id='formulario' style='width: 75%; display:inline-block;'>
				<form action='page.php?p=$pag' method='post' name='frm_citar' id='frm_citar' enctype='multipart/form-data'>
					<input type='hidden' id='txtnue' name='txtnue' value='0'>
					<input type='hidden' id='txtid' name='txtid' value='$id'>
					<ul>
						<li>
							<label for='txtfec_sol'>Fecha:</label>
							<input type='date' id='txtfec_sol' name='txtfec_sol' title='Fecha de la solicitud' maxlength='255' value='{$registro['fec_sol']}' readonly/>
						</li>						
						<li>
							<label for='txthor_sol'>Hora:</label>
							<input type='time' id='txthor_sol' name='txthor_sol' title='Hora de la solicitud' maxlength='255' value='{$registro['hor_sol']}' readonly/>
						</li>
						<li>
							<label for='txtdep'>Dependencia:</label>
							<select name='txtdep' id='txtdep' onChange='Agregar_opcion_select(this.id)'".$requerido." title='Dependencia'>
								  <option value=''>...</option>
								  <option value='-'>Agregar ...</option>";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base_gen();
						$obj_bd2->bd_consultar("SELECT des FROM m40t WHERE des<>'' order by des");				
						if ($obj_bd2->numregistros > 0){		
							$i=1;
							while ($i<=$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();		  
								$des=$registro2["des"];
								$texto.="<option value='$des'";if($registro['dep']==$des){$texto.=" selected";}$texto.=">$des</option>";
								$i=$i+1;
							}
						}
						$texto.="</select>
						</li>
						<li>
							<label for='txtdes' style='vertical-align:top;'>Justificación de la solicitud:</label>
							<textarea id='txtdes' name='txtdes' style='height:15%;' Title='Explique para qué requiere los insumos solicitados' placeholder='Explique para qué requiere los insumos solicitados' required>{$registro['des']}</textarea>
						</li>						
						<li>
							<label for='txtarc' style='vertical-align:top;'>Modificar Imagen:</label>
							<input type='file' name='txtarc' id='txtarc' accept='image/*'>";
							if($registro['nom_arc']!=''){
								$archivo="uploads/".$_SESSION['ie']."/solicitudes/".$ced."/".$registro['nom_arc'];
								if(file_exists($archivo)){
									$texto.="<a href='".$archivo."?".filemtime($archivo)."' target='_blank' style='font-size:1.5em;'>
												<i class='fa fa-print fa-fw'></i> Ver Imagen
											 </a>";
								}
							}
						$texto.="
						</li>
						<li>
							<ul style='border:0.1em solid #000000;'>
								<li style='display: block; background: #008FD5; width: 100%;text-align: center; font-size:1.3em;'>
									ARTÍCULOS
								</li>
								<li style='display: inline-block; background: #C1EBFF; width: 75%;text-align: center; font-size:1.3em;'>
									Descripción
								</li>
								<li style='display: inline-block; background: #C1EBFF; width: 13%;text-align: center; font-size:1.3em;'>
									Unidad
								</li>
								<li style='display: inline-block; background: #C1EBFF; width: 10%;text-align: center; font-size:1.3em;'>
									Cantidad
								</li>
							</ul>
							<ul id='ul_articulos' style='border:0.1em solid #000000;'>";
						$obj_bd1->bd_consultar("SELECT * from v42t where (id_sol='$id')");
						if ($obj_bd1->numregistros>0)
						{
							$i=0;
							while ($i<$obj_bd1->numregistros){
								$registro1 = $obj_bd1->bd_extraer();

								$texto.="
								<li style='display: inline-block; background: #C1EBFF; width: 75%; font-size:1.3em;'>
									<select id='txtart".$i."' name='txtart".$i."' style='width: 100%;' onChange='Agregar_opcion_select(this.id)' required>
										  <option value=''>Seleccione una opción</option>
										  <option value='-'>Agregar ...</option>";
								$obj_bd3 = new data ();
								$obj_bd3->bd_base_gen();
								$obj_bd3->bd_consultar("SELECT des FROM m41t order by des");				
								if ($obj_bd3->numregistros > 0){
									$j=0;
									while ($j<$obj_bd3->numregistros){
										$registro3 = $obj_bd3->bd_extraer();		  
										$des=trim($registro3["des"]);
										$texto.="<option value='$des'";if($des==$registro1['art_sol']){$texto.=" selected";}$texto.=">$des</option>";
										$j++;
									}
								}
								$texto.="
									</select>
								</li>
								<li style='display: inline-block; background: #C1EBFF; width: 13%; font-size:1.3em;'>
									<select id='txtuni".$i."' name='txtuni".$i."' style='width: 100%;' onChange='Agregar_opcion_select(this.id)' required>
										  <option value=''>Seleccione una opción</option>
										  <option value='-'>Agregar ...</option>";
								$obj_bd3 = new data ();
								$obj_bd3->bd_base_gen();
								$obj_bd3->bd_consultar("SELECT des FROM m45t order by des");				
								if ($obj_bd3->numregistros > 0){
									$j=0;
									while ($j<$obj_bd3->numregistros){
										$registro3 = $obj_bd3->bd_extraer();		  
										$des=trim($registro3["des"]);
										$texto.="<option value='$des'";if($des==$registro1['uni']){$texto.=" selected";}$texto.=">$des</option>";
										$j++;
									}
								}
								$texto.="
									</select>
								</li>
								<li style='display: inline-block; background: #C1EBFF; width: 10%; font-size:1.3em;'>
									<input type='number' id='txtcan_sol".$i."' name='txtcan_sol".$i."' title='Cantidad' min='0' placeholder='0' value='{$registro1['can_sol']}' style='width: 100%; text-align: center;'  onKeyDown='return solo_numeros(event)' required/>
								</li>
							";
								$i++;
							}
						}
						$texto.="
							</ul>
							<ul>
								<li><br></li>
								<li>
								<button type='button' class='bot_for' name = 'agregar' onclick='articulo_crear()'><i class='fa fa-plus fa-fw'></i> Agregar</button>
								<input id='txtcon' name='txtcon' type='hidden' value='$i'/>
							</ul>
						</li> 
						<li><br></li>
						<li>
							<button type='button' id='btnenviar' name='btnenviar' class='bot_for' onclick='guardar_insumos(this.form,this.id)'><i class='fas fa-save'></i>  Enviar</button>
						</li> 
					</ul>
				</form>
			</div>		
		";
		$texto.="
			<div id='foto_formulario'>
				<div id='foto' style='position:relative'>
					<img src='../img/fotos_".$_SESSION['ie']."/".$ced.".JPG' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
				</div>
			</div>";
		return $texto;	
	}

	function administracion_solicitudes_insumos_eliminar()
	{	
		@session_start();
		$ced =$_SESSION['ced_pro'];
		$cor_pro =$_SESSION['cor_pro'];
		$ape_pro = $_SESSION['ape_pro'];
		$nom_pro = $_SESSION['nom_pro'];
		$nom_sol = $nom_pro." ".$ape_pro;

		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$categoria=$_SESSION['categoria'];
		$car=$_SESSION['cargo'];

		$obj_fun= new functions();

		$id = $obj_fun->decrypt($_REQUEST['id']);

		$obj_bd = new data();
		$obj_bd1 = new data ();
		
		$cor_adm="";
		if($tip!="9"){
			$obj_bd1->bd_consultar("SELECT * from m09t where (tip='9')");
			if ($obj_bd1->numregistros>0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$cor_adm=$registro1['cor_pro'];				
			}
		}
			
		$obj_bd->bd_consultar("Select * from v41t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$num = $registro['id'];
			$fec_sol 	=$registro['fec_sol'];
			$hor_sol 	=$registro['hor_sol'];
			$dep 		=$registro['dep'];
			$pro_sol 	=$registro['pro_sol'];		
			$des		=$registro['des'];

			$tabla_mensaje = "<table border='1'>";
			$tabla_mensaje .= "<tr bgcolor='#ffbfbf'>";
			$tabla_mensaje .= "		<td colspan='4'>";
			$tabla_mensaje .= "<font size='+2' color='#9d0000'>ELIMINACIÓN DE SOLICITUD DE INSUMOS / SUMINISTROS</font>";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "FECHA:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $fec_sol;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "NÚMERO:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $num;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "NOMBRE:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $nom_sol;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "CARGO:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $car;
			$tabla_mensaje .= "		</td>";		
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "DEPENDENCIA:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td colspan='3'>";
			$tabla_mensaje .= $dep;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr bgcolor='#ffbfbf'>";
			$tabla_mensaje .= "		<td colspan='4'>";
			$tabla_mensaje .= "ARTÍCULOS";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr bgcolor='#ffbfbf'>";
			$tabla_mensaje .= "		<td colspan='2'>";
			$tabla_mensaje .= "DESCRIPCIÓN";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "UNIDAD";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "CANTIDAD";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";

			$obj_bd1->bd_consultar("Select * from v42t where (id_sol='$id')");
			if ($obj_bd1->numregistros > 0)
			{
				$i=0;
				while ($i<$obj_bd1->numregistros){
					$registro1 = $obj_bd1->bd_extraer();

					$tabla_mensaje .= "<tr>";
					$tabla_mensaje .= "		<td colspan='2'>";
					$tabla_mensaje .= $registro1['art_sol'];
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "		<td>";
					$tabla_mensaje .= $registro1['uni'];
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "		<td>";
					$tabla_mensaje .= $registro1['can_sol'];
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "</tr>";
					$i++;
				}

			}
			$tabla_mensaje .= "</table>";

			$condicion="id='".$registro['id']."'";
			$obj_bd1->bd_eliminar_cond("v41t",$condicion);

			$condicion="id_sol='".$registro['id']."'";
			$obj_bd1->bd_eliminar_cond("v42t",$condicion);

			if($cor_adm!=""){

				$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
				
				$mensaje .= $tabla_mensaje;
				$mensaje .= $this->confidencial;
				$asunto = 'Eliminación de Solicitud de Insumos / Suministros';

				$enviado=$obj_fun->enviar_email($cor_adm,$asunto,$mensaje);				
			}
		}
		$obj_fun= new functions();
		$texto='SOLICITUD. \\n \\n Se ha eliminado con éxito.';
		print "<script>alert('".$texto."')</script>";
		$pag='administracion_solicitudes_insumos';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	
	}

	function administracion_solicitudes_insumos_calificar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();

		$id = $obj_fun->decrypt($_REQUEST['c']);
		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd->bd_consultar("SELECT * from v41t where (id='$id') and (cal_sol='0')");
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
		
			$pag=$obj_fun->encrypt("administracion_solicitudes_insumos_calificar_guardar");
			$texto="
			<form action='page.php?p=$pag' method='post' name='frm_citar' id='frm_citar'>
			<div style='width: 75%; display:inline-block;'>
				<div id='encabezado'><h2>Calificar entrega de Insumos / Suministros $ano</h2></div>
				<div id='formulario' style='width:100%; display:inline-block;'>
					<input type='hidden' id='txtnue' name='txtnue' value='0'>
					<input type='hidden' id='txtid' name='txtid' value='$id'>
					<ul>
						<li>
							<label for='txtfec_sol'>Fecha:</label>
							<input type='date' id='txtfec_sol' name='txtfec_sol' title='Fecha de la solicitud' maxlength='255' value='{$registro['fec_sol']}' readonly/>
						</li>						
						<li>
							<label for='txthor_sol'>Hora:</label>
							<input type='time' id='txthor_sol' name='txthor_sol' title='Hora de la solicitud' maxlength='255' value='{$registro['hor_sol']}' readonly/>
						</li>
						<li>
							<label for='txtdep'>Dependencia:</label>
							<input type='text' id='txtdep' name='txtdep' title='Dependencia' value='{$registro['dep']}' placeholder='Dependencia' maxlength='255' readonly/>
						</li>
						<li>
							<ul style='border:0.1em solid #000000;'>
								<li style='display: block; background: #008FD5; width: 100%;text-align: center; font-size:1.3em;'>
									ARTÍCULOS
								</li>
								<li style='display: inline-block; background: #C1EBFF; width: 55%;text-align: center; font-size:1.3em;'>
									Descripción
								</li>
								<li style='display: inline-block; background: #C1EBFF; width: 10%;text-align: center; font-size:1.3em;'>
									Unidad
								</li>
								<li style='display: inline-block; background: #C1EBFF; width: 10%;text-align: center; font-size:1.3em;'>
									Solicitado
								</li>
								<li style='display: inline-block; background: #C1EBFF; width: 10%;text-align: center; font-size:1.3em;'>
									Aprobado
								</li>
								<li style='display: inline-block; background: #C1EBFF; width: 10%;text-align: center; font-size:1.3em;'>
									Entregado
								</li>
							</ul>
							<ul id='ul_articulos' style='border:0.1em solid #000000;'>";
						$obj_bd1->bd_consultar("SELECT * from v42t where (id_sol='$id')");
						if ($obj_bd1->numregistros>0)
						{
							$i=0;
							while ($i<$obj_bd1->numregistros){
								$registro1 = $obj_bd1->bd_extraer();

								$texto.="
								<li style='display: inline-block; background: #C1EBFF; width: 55%; font-size:1.3em;'>
									<input type='text' id='txtart".$i."' name='txtart".$i."' title='Artículo' value='{$registro1['art_sol']}' style='width: 100%;' readonly/>
								</li>
								<li style='display: inline-block; background: #C1EBFF; width: 10%; font-size:1.3em;'>
									<input type='text' id='txtuni".$i."' name='txtuni".$i."' title='Unidad' value='{$registro1['uni']}' style='width: 100%;' readonly/>
								</li>
								<li style='display: inline-block; background: #C1EBFF; width: 10%; font-size:1.3em;'>
									<input type='number' id='txtcan_sol".$i."' name='txtcan_sol".$i."' title='Cantidad' placeholder='0' value='{$registro1['can_sol']}' style='width: 100%; text-align: center;' readonly/>
								</li>
								<li style='display: inline-block; background: #C1EBFF; width: 10%; font-size:1.3em;'>
									<input type='number' id='txtcan_apr".$i."' name='txtcan_apr".$i."' title='Cantidad' placeholder='0' value='{$registro1['can_apr']}' style='width: 100%; text-align: center;' readonly/>
								</li>
								<li style='display: inline-block; background: #C1EBFF; width: 10%; font-size:1.3em;'>
									<input type='number' id='txtcan_ent".$i."' name='txtcan_ent".$i."' title='Cantidad' placeholder='0' value='{$registro1['can_ent']}' style='width: 100%; text-align: center;' readonly/>
								</li>";
								$i++;
							}
						}
						$texto.="
							</ul>
							<input id='txtcon' name='txtcon' type='hidden' value='$i'/>
						</li>						
					</ul>
				</div>";
			$texto.="
				<div id='encabezado'><h2>Calificar Solicitud</h2></div>
				<div id='formulario' style='width: 100%; display:inline-block;'>
					<ul>
						<li>
							<label for='txtcal_sol'>Calificación:</label>
							<select id='txtcal_sol' name='txtcal_sol' onChange='ver_calificacion_solicitante(this.id)'>
								<option value='5' Selected>Excelente</option>
								<option value='4'>Sobresaliente</option>
								<option value='3'>Aceptable</option>
								<option value='2'>Insuficiente</option>
								<option value='1'>Deficiente</option> 
							</select>
						</li>
						<li id='idcal_sol' style='display: none;'>
							<label for='chkcre_sol'>¿Crear una nueva solicitud?:</label>
							<input type='checkbox' id='chkcre_sol' name='chkcre_sol' title='Active esta casilla para enviar una nueva solicitud' value='1'/><label for='chkcre_sol' id='lblchkcre_sol' title='Active esta casilla para enviar una nueva solicitud'><span></span></label>
						</li>
						
						<li>
							<label for='txtano_sol' style='vertical-align:top;'>Observaciones:</label>
							<textarea id='txtano_sol' name='txtano_sol' style='height:15%;'  Title='Observaciones de la calificación' placeholder='Escriba aquí la observación.'>{$registro['ano_sol']}</textarea>
						</li>
						<li><br></li>
						<li>
							<button type='button' id='btnenviar' name='btnenviar' class='bot_for' onclick='guardar_calificacion(this.form,this.id)'><i class='fas fa-save'></i>  Enviar</button>
						</li> 
					</ul>
				</div>
			</div>";
			$texto.="
			<div id='foto_formulario'>
				<div id='foto' style='position:relative'>
					<img src='../img/fotos_".$_SESSION['ie']."/".$ced.".JPG' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
					<p style='color:#000000; font-size: 0.8em;'>".$registro['nom_sol']."</p>
				</div>
			</div>";
			$texto.="
			</form>";
		}else{
			$texto='CALIFICACIÓN. \\n \\n Esta solicitud ya fue calificada con anterioridad.';
			print "<script>alert('".$texto."')</script>";
			print "<script>window.close();</script>";
		}
		return $texto;	
	}
	function administracion_solicitudes_insumos_calificar_guardar()
	{	
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		@session_start();
		$ced =$_SESSION['ced_pro'];

		$obj_fun= new functions();

		$id =  $_POST['txtid'];
		$cal_sol = $_POST['txtcal_sol'];
		$cre_sol = $_POST['chkcre_sol'];
		$ano_sol = addslashes(trim($_POST['txtano_sol']));

		$con =trim($_POST['txtcon']);
		$mat_art=array(array(),array());
		for($i=0;$i<$con;$i++){
			$mat_art[0][]=$_POST['txtart'.$i];
			$mat_art[1][]=$_POST['txtcan_sol'.$i];
			$mat_art[2][]=$_POST['txtcan_apr'.$i];
			$mat_art[3][]=$_POST['txtcan_ent'.$i];
			$mat_art[4][]=$_POST['txtuni'.$i];
		}

		$obj_bd = new data();
		$obj_bd1 = new data ();

		$condicion="id='".$id."'";
		$valores="cal_sol='$cal_sol', ano_sol = '$ano_sol', fec_ace='$fec', hor_ace='$hor'";
		$obj_bd->bd_modificar_cond("v41t",$valores,$condicion);
		
		if($cal_sol<3){
			$cor_jef_man="";
			if($_SESSION['alm']!=$_SESSION['ced_pro']){
				$obj_bd1->bd_consultar("SELECT * from m09t where (ced_pro='".$_SESSION['alm']."')");
				if ($obj_bd1->numregistros>0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$cor_jef_man=$registro1['cor_pro'];				
				}
			}		
		
			$obj_bd->bd_consultar("Select * from v41t where (id='$id')");
			if ($obj_bd->numregistros > 0){
				$registro = $obj_bd->bd_extraer();
				$num = $registro['id'];
				$ced_sol 	=$registro['ced_sol'];
				$nom_sol 	=$registro['nom_sol'];
				$car 		=$registro['car'];
				$sec 		=$registro['sec'];
				$fec_sol 	=$registro['fec_sol'];
				$fec_sol 	=$registro['fec_sol'];
				$hor_sol 	=$registro['hor_sol'];
				$dep 		=$registro['dep'];

				if($cre_sol=="1"){
					$apr="1";
					if($tip!="9"){
						$apr="";
						$cor_adm="";
						$obj_bd1->bd_consultar("SELECT * from m09t where (tip='9')");
						if ($obj_bd1->numregistros>0)
						{
							$registro1 = $obj_bd1->bd_extraer();
							$cor_adm=$registro1['cor_pro'];				
						}

					}
					$campos="ced_sol, nom_sol, dep, fec_sol, hor_sol, car, sec, apr, fec_apr, hor_apr";
					$valores="'$ced', '$nom_sol', '$dep', '$fec', '$hor', '$car', '$sec', '$apr', '$fec', '$hor'";
					$obj_bd->bd_insertar("v41t",$campos,$valores);

					$obj_bd1->bd_consultar("SELECT id from v41t where (ced_sol='$ced') order by id desc limit 1");
					if ($obj_bd1->numregistros>0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						$num=$registro1['id'];				
					}

					for($i=0;$i<$con;$i++){
						$can_apr=0;

						if($tip=="9"){
							$can_apr=$mat_art[1][$i];
						}

						$campos="id_sol, art_sol, uni, can_sol, can_apr";
						$valores="'$num', '{$mat_art[0][$i]}', '{$mat_art[4][$i]}', '{$mat_art[1][$i]}', '$can_apr'";
						$obj_bd1->bd_insertar("v42t",$campos,$valores);
					}

					$tabla_mensaje = "<table border='1'>";
					$tabla_mensaje .= "<tr bgcolor='#a6f4eb'>";
					$tabla_mensaje .= "		<td colspan='4'>";
					$tabla_mensaje .= "<font size='+2' color='#9d0000'>SOLICITUD DE INSUMOS / SUMINISTROS</font>";
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "</tr>";
					$tabla_mensaje .= "<tr>";
					$tabla_mensaje .= "		<td>";
					$tabla_mensaje .= "FECHA:";
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "		<td>";
					$tabla_mensaje .= $fec;
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "		<td>";
					$tabla_mensaje .= "NÚMERO:";
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "		<td>";
					$tabla_mensaje .= $num;
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "</tr>";
					$tabla_mensaje .= "<tr>";
					$tabla_mensaje .= "		<td>";
					$tabla_mensaje .= "NOMBRE:";
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "		<td>";
					$tabla_mensaje .= $nom_sol;
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "		<td>";
					$tabla_mensaje .= "CARGO:";
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "		<td>";
					$tabla_mensaje .= $car;
					$tabla_mensaje .= "		</td>";		
					$tabla_mensaje .= "</tr>";
					$tabla_mensaje .= "<tr>";
					$tabla_mensaje .= "		<td>";
					$tabla_mensaje .= "DEPENDENCIA:";
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "		<td colspan='3'>";
					$tabla_mensaje .= $dep;
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "</tr>";
					$tabla_mensaje .= "<tr bgcolor='#ffbfbf'>";
					$tabla_mensaje .= "		<td colspan='4'>";
					$tabla_mensaje .= "ARTÍCULOS";
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "</tr>";
					$tabla_mensaje .= "<tr bgcolor='#ffbfbf'>";
					$tabla_mensaje .= "		<td colspan='2'>";
					$tabla_mensaje .= "DESCRIPCIÓN";
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "		<td>";
					$tabla_mensaje .= "UNIDAD";
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "		<td>";
					$tabla_mensaje .= "CANTIDAD";
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "</tr>";

					for($i=0;$i<$con;$i++){
						$tabla_mensaje .= "<tr>";
						$tabla_mensaje .= "		<td colspan='2'>";
						$tabla_mensaje .= $mat_art[0][$i];
						$tabla_mensaje .= "		</td>";
						$tabla_mensaje .= "		<td>";
						$tabla_mensaje .= $mat_art[4][$i];
						$tabla_mensaje .= "		</td>";
						$tabla_mensaje .= "		<td>";
						$tabla_mensaje .= $mat_art[1][$i];
						$tabla_mensaje .= "		</td>";
						$tabla_mensaje .= "</tr>";
					}
					$tabla_mensaje .= "</table>";

					if($cor_adm!=""){

						$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
						$mensaje .= $tabla_mensaje;
						$mensaje .= $this->confidencial;
						$asunto = 'Solicitud de Insumos / Suministros';
						$enviado=$obj_fun->enviar_email($cor_adm,$asunto,$mensaje);				
					}
					
				}
				$tabla_mensaje = "<table border='1'>";
				$tabla_mensaje .= "<tr bgcolor='#ffbfbf'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2' color='#9d0000'>CALIFICACIÓN NEGATIVA POR PARTE DEL SOLICITANTE</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "FECHA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $fec;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NÚMERO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $num;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NOMBRE:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $nom_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "CARGO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $car;
				$tabla_mensaje .= "		</td>";		
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "DEPENDENCIA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $dep;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr bgcolor='#ffbfbf'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "ARTÍCULOS";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr bgcolor='#ffbfbf'>";
				$tabla_mensaje .= "		<td colspan='2'>";
				$tabla_mensaje .= "DESCRIPCIÓN";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "UNIDAD";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "ENTREGADO";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";

				for($i=0;$i<$con;$i++){
					$tabla_mensaje .= "<tr>";
					$tabla_mensaje .= "		<td colspan='2'>";
					$tabla_mensaje .= $mat_art[0][$i];
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "		<td>";
					$tabla_mensaje .= $mat_art[4][$i];
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "		<td>";
					$tabla_mensaje .= $mat_art[3][$i];
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "</tr>";
				}
				$tabla_mensaje .= "<tr bgcolor='#ffbfbf'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2'>CALIFICACIÓN</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				switch ($cal_sol) {
					case '1':
						$tabla_mensaje .= "Deficiente";
						break;
					case '2':
						$tabla_mensaje .= "Insuficiente";
						break;
				}
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr bgcolor='#ffbfbf'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "OBSERVACIONES";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= $ano_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "</table>";

				if($cor_jef_man!=""){
					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
					$mensaje .= $tabla_mensaje;
					$mensaje .= $this->confidencial;
					$asunto = 'Calificación del Usuario';

					$enviado=$obj_fun->enviar_email($cor_jef_man,$asunto,$mensaje);				
				}
			}
		}
		$texto='CALIFICACIÓN. \\n \\n Se ha registrado con éxito.';
		print "<script>alert('".$texto."')</script>";
		
		$pag='administracion_solicitudes_insumos';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	
	}

	function administracion_solicitudes_insumos_aprobar()
	{
		setlocale(LC_MONETARY, 'en_US');
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();

		$id = $obj_fun->decrypt($_REQUEST['c']);
		$obj_bd = new data();
		$obj_bd1 = new data();

		$obj_bd->bd_consultar("SELECT * from v41t where (id='$id')");
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
		}
		$pag=$obj_fun->encrypt("administracion_solicitudes_insumos_aprobar_guardar");
		$texto="
		<form action='page.php?p=$pag' method='post' name='frm_citar' id='frm_citar'>
			<div id='encabezado'><h2>Aprobar solicitud de Insumos / Suministros $ano</h2></div>
			<div id='formulario' style='width: 75%; display:inline-block;'>
				<input type='hidden' id='txtnue' name='txtnue' value='0'>
				<input type='hidden' id='txtid' name='txtid' value='$id'>
				<ul>
					<li>
						<label for='txtfec_apr'>Fecha Aprobación:</label>
						<input type='date' id='txtfec_apr' name='txtfec_apr' title='Fecha de la aprobación' maxlength='255' value='{$fec}'  ";if($tip=="9"){$texto.="";}else{$texto.="readonly";}$texto.="/>
					</li>						
					<li>
						<label for='txthor_apr'>Hora Aprobación:</label>
						<input type='time' id='txthor_apr' name='txthor_apr' title='Hora de la aprobación' maxlength='255' value='{$hor}' readonly/>
					</li>
					<li>
						<label for='txtdep'>Dependencia:</label>
						<input type='text' id='txtdep' name='txtdep' title='Dependencia' value='{$registro['dep']}' placeholder='Dependencia' maxlength='255' readonly/>
					</li>
					<li>
						<label for='txtdes' style='vertical-align:top;'>Justificación de la solicitud:</label>
						<textarea id='txtdes' name='txtdes' style='height:15%;' Title='Explique para qué requiere los insumos solicitados' placeholder='Explique para qué requiere los insumos solicitados' readonly>{$registro['des']}</textarea>
					</li>";
		if($registro['nom_arc']!=''){
			$archivo="uploads/".$_SESSION['ie']."/solicitudes/".$registro['ced_sol']."/".$registro['nom_arc'];
			if(file_exists($archivo)){
				$texto.="<li>
							<a href='".$archivo."?".filemtime($archivo)."' target='_blank' style='font-size:1.5em;'>
								<i class='fa fa-print fa-fw'></i> Ver Imagen
						 	</a>
						 </li>";
			}
		}
		if($_SESSION['pre_apr_sol']=='1'){
			if($registro['ano_rev']!=''){
				$texto.="<li>
							<label for='txtano_rev' style='vertical-align:top;'>Anotaciones en la revisión:</label>
							<textarea id='txtano_rev' name='txtano_rev' style='height:50px;'  Title='Revisó ".$registro['usu_rev']."' readonly>{$registro['ano_rev']}</textarea>
						</li>";
			}
		}
		$texto.="							
					<li>
						<ul style='border:0.1em solid #000000;'>
							<li style='display: block; background: #008FD5; width: 100%;text-align: center; font-size:1.3em;'>
								ARTÍCULOS
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 45%;text-align: center; font-size:1.3em;'>
								Descripción
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%;text-align: center; font-size:1.3em;'>
								Unidad
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%;text-align: center; font-size:1.3em;'>
								Solicitado
							</li>";
		if($tip=="9"){
			$texto.="		<li style='display: inline-block; background: #C1EBFF; width: 10%;text-align: center; font-size:1.3em;'>
								Aprobado
							</li>";
		}
		$texto.="			<li style='display: inline-block; background: #C1EBFF; width: 10%;text-align: center; font-size:1.3em;'>
								Valor Unitario
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%;text-align: center; font-size:1.3em;'>
								Subtotal
							</li>";
		$texto.="		</ul>";
		$obj_bd3 = new data ();
		$obj_bd3->bd_base_gen();

		$obj_bd1->bd_consultar("SELECT * from v42t where (id_sol='$id')");
		if ($obj_bd1->numregistros>0)
		{
			$i=0;
			$tot=0;
			while ($i<$obj_bd1->numregistros){
				$registro1 = $obj_bd1->bd_extraer();

				$ult_cos=$registro1['val_uni'];
				if($registro1['val_uni']==0){
					$obj_bd3->bd_consultar("SELECT ult_cos FROM m41t where (des='{$registro1['art_sol']}') and (uni='{$registro1['uni']}')");				
					if ($obj_bd3->numregistros > 0){
						$registro3 = $obj_bd3->bd_extraer();
						$ult_cos=$registro3['ult_cos'];		  
					}
				}
				
				$texto.="
						<ul id='ul_articulos' style='border:0.1em solid #000000;'>
							<li style='display: inline-block; background: #C1EBFF; width: 45%; font-size:1.3em;'>
								<input type='text' id='txtart".$i."' name='txtart".$i."' value='{$registro1['art_sol']}' style='width: 100%;' readonly>
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%; font-size:1.3em;'>
								<input type='text' id='txtuni".$i."' name='txtuni".$i."' value='{$registro1['uni']}' style='width: 100%;' readonly>
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%; font-size:1.3em;'>
								<input type='number' id='txtcan_sol".$i."' name='txtcan_sol".$i."' title='Cantidad Solicitada' placeholder='0' value='{$registro1['can_sol']}' style='width: 100%; text-align: center;' readonly/>
							</li>";
				if($tip=="9"){
					$texto.="<li style='display: inline-block; background: #C1EBFF; width: 10%; font-size:1.3em;'>
								<input type='number' id='txtcan_apr".$i."' name='txtcan_apr".$i."' title='Cantidad Aprobada' placeholder='0' min='0' value='{$registro1['can_sol']}' style='width: 100%; text-align: center;'  onKeyDown='return solo_numeros(event)' onChange='calcular_aprobacion_insumos(&quot;$i&quot;)' required/>
							</li>";
				}
				$texto.="	<li style='display: inline-block; background: #C1EBFF; width: 10%; font-size:1.3em;'>
								<input type='number' id='txtval_uni".$i."' name='txtval_uni".$i."' title='Valor Unitario' min='0' placeholder='$ult_cos' value='$ult_cos' style='width: 100%; text-align: center;' onKeyDown='return solo_numeros(event)' onChange='calcular_aprobacion_insumos(&quot;$i&quot;)' required/>
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%; font-size:1.3em;'>
								<input type='text' id='txtsub".$i."' name='txtsub".$i."' value='".($registro1['can_sol']*$ult_cos)."' style='width: 100%;text-align: right;' readonly>
							</li>";		
				$tot+=$registro1['can_sol']*$ult_cos;
				$texto.="</ul>";
				$i++;
			}
		}
		$texto.="		<ul style='border:0.1em solid #000000;'>";
		if($tip=="9"){	
			$texto.="		<li style='display: inline-block; background: #C1EBFF; width: 75%;text-align: center; font-size:1.3em;'>";
		}else{
			$texto.="		<li style='display: inline-block; background: #C1EBFF; width: 65%;text-align: center; font-size:1.3em;'>";
		}
		$texto.="				TOTAL
							</li>
							<li id='litot' style='display: inline-block; background: #C1EBFF; width: 20%;text-align: center; font-size:1.3em;'>
								".money_format('%(#10n', $tot)."
							</li>";
		$texto.="		</ul>
						<input id='txtcon' name='txtcon' type='hidden' value='$i'/>
					</li>
					";
		if($tip=="9"){
			$texto.="<li>
						<label for='txtano_des' style='vertical-align:top;'>Observaciones:</label>
						<textarea id='txtano_des' name='txtano_des' style='height:15%;' Title='Observación hecha por el ecónomo o administrador' placeholder='Observación hecha por el ecónomo o administrador'>{$registro['ano_des']}</textarea>
					</li> 
					<li><br></li>
					<li>
						<button type='button' id='btnenviar' name='btnenviar' class='bot_for' onclick='guardar_aprobacion_insumos(this.form,this.id)'><i class='fas fa-save'></i>  Enviar</button>
					</li>";
		}elseif($_SESSION['jef_com']==$_SESSION['ced_pro']){
			$texto.="<li><br></li>
					<li>
						<button type='button' id='btnenviar' name='btnenviar' class='bot_for' onclick='guardar_modificacion_insumos(this.form,this.id)'><i class='fas fa-save'></i>  Modificar</button>
					</li>";
		}  						
		$texto.="</ul>
			</div>
			<div id='foto_formulario'>
				<div id='foto' style='position:relative'>
					<img src='../img/fotos_".$_SESSION['ie']."/".$registro['ced_sol'].".JPG' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
					<p style='color:#000000; font-size: 0.8em;'>".$registro['nom_sol']."</p>
				</div>
			</div>
		</form>";
		return $texto;	
	}
	function administracion_solicitudes_insumos_aprobar_guardar()
	{	
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		@session_start();
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];

		$obj_fun= new functions();

		$id =  $_POST['txtid'];

		$con =trim($_POST['txtcon']);
		$fec_apr =trim($_POST['txtfec_apr']);
		$hor_apr =trim($_POST['txthor_apr']);

		$tot_apr=0;
		$mat_art=array(array(),array());
		for($i=0;$i<$con;$i++){
			$mat_art[0][]=$_POST['txtart'.$i];
			if($tip=="9"){
				$mat_art[1][]=$_POST['txtcan_apr'.$i];
			}else{
				$mat_art[1][]=$_POST['txtval_uni'.$i];
			}
			$mat_art[2][]=$_POST['txtuni'.$i];
			$tot_apr+=$_POST['txtcan_apr'.$i];
		}

		$ano_des =trim($_POST['txtano_des']);

		$obj_bd = new data();
		$obj_bd1 = new data ();
		
		if($tip=="9"){
			if($ano_des!=""){
				$condicion="(id='".$id."')";
				$valores="ano_des = '".$ano_des."'";
				$obj_bd->bd_modificar_cond("v41t",$valores,$condicion);
			}
			$cor_jef_man="";
			if($_SESSION['alm']!=$_SESSION['ced_pro']){
				$obj_bd1->bd_consultar("SELECT * from m09t where (ced_pro='".$_SESSION['alm']."')");
				if ($obj_bd1->numregistros>0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$cor_jef_man=$registro1['cor_pro'];				
				}
			}
			
			$obj_bd->bd_consultar("Select * from v41t where (id='$id')");
			if ($obj_bd->numregistros > 0)
			{
				$registro = $obj_bd->bd_extraer();
				$num = $registro['id'];
				$ced_sol 	=$registro['ced_sol'];
				$nom_sol 	=$registro['nom_sol'];
				$car 		=$registro['car'];
				$fec_sol 	=$registro['fec_sol'];
				$fec_sol 	=$registro['fec_sol'];
				$hor_sol 	=$registro['hor_sol'];
				$dep 		=$registro['dep'];
				$ano_des 	=$registro['ano_des'];

				$tabla_mensaje = "<table border='1'>";
				if($tot_apr>0){
					$condicion="id='".$id."'";
					$valores="apr = '1', est='', fec_apr='$fec_apr', hor_apr='$hor_apr'";
					$obj_bd->bd_modificar_cond("v41t",$valores,$condicion);

					$col_tr="#a6f4eb";
					$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
					$tabla_mensaje .= "		<td colspan='4'>";
					$tabla_mensaje .= "<font size='+2' color='#9d0000'>APROBACIÓN DE SOLICITUD DE INSUMOS / SUMINISTROS</font>";
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "</tr>";
				}else{
					$cor_pro="";
					if($ced!=$ced_sol){
						$obj_bd1->bd_consultar("SELECT cor_pro from m02t where (ced_pro='$ced_sol')");
						if ($obj_bd1->numregistros>0)
						{
							$registro1 = $obj_bd1->bd_extraer();
							$cor_pro=$registro1['cor_pro'];				
						}else{
							$obj_bd1->bd_consultar("SELECT cor_pro from m09t where (ced_pro='$ced_sol')");
							if ($obj_bd1->numregistros>0)
							{
								$registro1 = $obj_bd1->bd_extraer();
								$cor_pro=$registro1['cor_pro'];				
							}						
						}
					}

					$condicion="id='".$id."'";
					$valores="apr = '', est='1', fec_apr='$fec_apr', hor_apr='$hor_apr'";
					$obj_bd->bd_modificar_cond("v41t",$valores,$condicion);

					$col_tr="#ffbfbf";
					$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
					$tabla_mensaje .= "		<td colspan='4'>";
					$tabla_mensaje .= "<font size='+2' color='#9d0000'>RECHAZO DE SOLICITUD DE INSUMOS / SUMINISTROS</font>";
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "</tr>";
				}
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "FECHA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $fec_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NÚMERO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $num;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NOMBRE:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $nom_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "CARGO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $car;
				$tabla_mensaje .= "		</td>";		
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "DEPENDENCIA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $dep;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2'>REVISIÓN</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "FECHA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $fec_apr;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "OBSERVACIÓN:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $ano_des;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "ARTÍCULOS APROBADOS";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
				$tabla_mensaje .= "		<td colspan='2'>";
				$tabla_mensaje .= "DESCRIPCIÓN";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "UNIDAD";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "CANTIDAD";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				for($i=0;$i<$con;$i++){
					$tabla_mensaje .= "<tr>";
					$tabla_mensaje .= "		<td colspan='2'>";
					$tabla_mensaje .= $mat_art[0][$i];
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "		<td>";
					$tabla_mensaje .= $mat_art[2][$i];
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "		<td>";
					$tabla_mensaje .= $mat_art[1][$i];
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "</tr>";
				}
				$tabla_mensaje .= "</table>";

				for($i=0;$i<$con;$i++){
					$condicion="(id_sol='".$registro['id']."') and (art_sol='".$mat_art[0][$i]."')";
					$valores="can_apr = '".$mat_art[1][$i]."'";
					$obj_bd1->bd_modificar_cond("v42t",$valores,$condicion);
					
				}
				if($tot_apr>0){
					
					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
					
					$mensaje .= $tabla_mensaje;
					$mensaje .= $this->confidencial;
					$asunto = 'Aprobación de Solicitud de Insumos / Suministros';
					if($cor_jef_man!=""){
						$enviado=$obj_fun->enviar_email($cor_jef_man,$asunto,$mensaje);				
					}
					$texto='SOLICITUD. \\n \\n Se ha aprobado con éxito.';
					print "<script>alert('".$texto."')</script>";
				}else{
					$cor_pro="";
					if($ced!=$ced_sol){
						$obj_bd1->bd_consultar("SELECT cor_pro from m02t where (ced_pro='$ced_sol')");
						if ($obj_bd1->numregistros>0)
						{
							$registro1 = $obj_bd1->bd_extraer();
							$cor_pro=$registro1['cor_pro'];				
						}else{
							$obj_bd1->bd_consultar("SELECT cor_pro from m09t where (ced_pro='$ced_sol')");
							if ($obj_bd1->numregistros>0)
							{
								$registro1 = $obj_bd1->bd_extraer();
								$cor_pro=$registro1['cor_pro'];				
							}						
						}
					}

					if($cor_pro!=""){

						$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
						
						$mensaje .= $tabla_mensaje;
						$mensaje .= $this->confidencial;
						$asunto = 'Rechazo de Solicitud de Insumos / Suministros';

						$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje);				
					}
					$texto='SOLICITUD. \\n \\n Se ha rechazado con éxito.';
					print "<script>alert('".$texto."')</script>";
				}
				
			}
		}elseif($_SESSION['jef_com']==$_SESSION['ced_pro']){
			$obj_bd2 = new data ();
			$obj_bd2->bd_base_gen();

			$obj_bd->bd_consultar("Select * from v41t where (id='$id')");
			if ($obj_bd->numregistros > 0)
			{
				$registro = $obj_bd->bd_extraer();

				for($i=0;$i<$con;$i++){
					$condicion="(id_sol='".$registro['id']."') and (art_sol='".$mat_art[0][$i]."') and (uni='".$mat_art[2][$i]."')";
					$valores="val_uni = '".$mat_art[1][$i]."'";
					$obj_bd1->bd_modificar_cond("v42t",$valores,$condicion);

					$condicion="(des='".$mat_art[0][$i]."') and (uni='".$mat_art[2][$i]."')";
					$valores="ult_cos = '".$mat_art[1][$i]."'";
					$obj_bd2->bd_modificar_cond("m41t",$valores,$condicion);

					
				}
			}
		}
		
		$pag='administracion_solicitudes_insumos';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	
	}

	function administracion_solicitudes_insumos_revisar()
	{
		setlocale(LC_MONETARY, 'en_US');
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();

		$id = $obj_fun->decrypt($_REQUEST['c']);
		$obj_bd = new data();
		$obj_bd1 = new data();

		$obj_bd->bd_consultar("SELECT * from v41t where (id='$id')");
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
		}
		$pag=$obj_fun->encrypt("administracion_solicitudes_insumos_revisar_guardar");
		$texto="
		<form action='page.php?p=$pag' method='post' name='frm_citar' id='frm_citar'>
			<div id='encabezado'><h2>Revisar solicitud de Insumos / Suministros $ano</h2></div>
			<div id='formulario' style='width: 75%; display:inline-block;'>
				<input type='hidden' id='txtnue' name='txtnue' value='0'>
				<input type='hidden' id='txtid' name='txtid' value='$id'>
				<ul>
					<li>
						<label for='txtfec_apr'>Fecha Revisión:</label>
						<input type='date' id='txtfec_apr' name='txtfec_apr' title='Fecha de la aprobación' maxlength='255' value='{$fec}'  ";if($tip=="9"){$texto.="";}else{$texto.="readonly";}$texto.="/>
					</li>						
					<li>
						<label for='txthor_apr'>Hora Revisión:</label>
						<input type='time' id='txthor_apr' name='txthor_apr' title='Hora de la aprobación' maxlength='255' value='{$hor}' readonly/>
					</li>
					<li>
						<label for='txtdep'>Dependencia:</label>
						<input type='text' id='txtdep' name='txtdep' title='Dependencia' value='{$registro['dep']}' placeholder='Dependencia' maxlength='255' readonly/>
					</li>
					<li>
						<label for='txtdes' style='vertical-align:top;'>Justificación de la solicitud:</label>
						<textarea id='txtdes' name='txtdes' style='height:15%;' Title='Explique para qué requiere los insumos solicitados' placeholder='Explique para qué requiere los insumos solicitados' readonly>{$registro['des']}</textarea>
					</li>";
		if($registro['nom_arc']!=''){
			$archivo="uploads/".$_SESSION['ie']."/solicitudes/".$registro['ced_sol']."/".$registro['nom_arc'];
			if(file_exists($archivo)){
				$texto.="<li>
							<a href='".$archivo."?".filemtime($archivo)."' target='_blank' style='font-size:1.5em;'>
								<i class='fa fa-print fa-fw'></i> Ver Imagen
						 	</a>
						 </li>";
			}
		}
		$texto.="							
					<li>
						<ul style='border:0.1em solid #000000;'>
							<li style='display: block; background: #008FD5; width: 100%;text-align: center; font-size:1.3em;'>
								ARTÍCULOS
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 45%;text-align: center; font-size:1.3em;'>
								Descripción
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%;text-align: center; font-size:1.3em;'>
								Unidad
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%;text-align: center; font-size:1.3em;'>
								Solicitado
							</li>";
		if($tip=="9"){
			$texto.="		<li style='display: inline-block; background: #C1EBFF; width: 10%;text-align: center; font-size:1.3em;'>
								Aprobado
							</li>";
		}
		$texto.="			<li style='display: inline-block; background: #C1EBFF; width: 10%;text-align: center; font-size:1.3em;'>
								Valor Unitario
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%;text-align: center; font-size:1.3em;'>
								Subtotal
							</li>";
		$texto.="		</ul>";
		$obj_bd3 = new data ();
		$obj_bd3->bd_base_gen();

		$obj_bd1->bd_consultar("SELECT * from v42t where (id_sol='$id')");
		if ($obj_bd1->numregistros>0)
		{
			$i=0;
			$tot=0;
			while ($i<$obj_bd1->numregistros){
				$registro1 = $obj_bd1->bd_extraer();

				$ult_cos=$registro1['val_uni'];
				if($registro1['val_uni']==0){
					$obj_bd3->bd_consultar("SELECT ult_cos FROM m41t where (des='{$registro1['art_sol']}') and (uni='{$registro1['uni']}')");				
					if ($obj_bd3->numregistros > 0){
						$registro3 = $obj_bd3->bd_extraer();
						$ult_cos=$registro3['ult_cos'];		  
					}
				}
				
				$texto.="
						<ul id='ul_articulos' style='border:0.1em solid #000000;'>
							<li style='display: inline-block; background: #C1EBFF; width: 45%; font-size:1.3em;'>
								<input type='text' id='txtart".$i."' name='txtart".$i."' value='{$registro1['art_sol']}' style='width: 100%;' readonly>
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%; font-size:1.3em;'>
								<input type='text' id='txtuni".$i."' name='txtuni".$i."' value='{$registro1['uni']}' style='width: 100%;' readonly>
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%; font-size:1.3em;'>
								<input type='number' id='txtcan_sol".$i."' name='txtcan_sol".$i."' title='Cantidad Solicitada' placeholder='0' value='{$registro1['can_sol']}' style='width: 100%; text-align: center;'  onKeyDown='return solo_numeros(event)' onChange='calcular_aprobacion_insumos(&quot;$i&quot;)'/>
							</li>";
				if($tip=="9"){
					$texto.="<li style='display: inline-block; background: #C1EBFF; width: 10%; font-size:1.3em;'>
								<input type='number' id='txtcan_apr".$i."' name='txtcan_apr".$i."' title='Cantidad Aprobada' placeholder='0' min='0' value='{$registro1['can_sol']}' style='width: 100%; text-align: center;'  onKeyDown='return solo_numeros(event)' onChange='calcular_aprobacion_insumos(&quot;$i&quot;)' required/>
							</li>";
				}
				$texto.="	<li style='display: inline-block; background: #C1EBFF; width: 10%; font-size:1.3em;'>
								<input type='number' id='txtval_uni".$i."' name='txtval_uni".$i."' title='Valor Unitario' min='0' placeholder='$ult_cos' value='$ult_cos' style='width: 100%; text-align: center;' onKeyDown='return solo_numeros(event)' onChange='calcular_aprobacion_insumos(&quot;$i&quot;)' required/>
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%; font-size:1.3em;'>
								<input type='text' id='txtsub".$i."' name='txtsub".$i."' value='".($registro1['can_sol']*$ult_cos)."' style='width: 100%;text-align: right;' readonly>
							</li>";		
				$tot+=$registro1['can_sol']*$ult_cos;
				$texto.="</ul>";
				$i++;
			}
		}
		$texto.="		<ul style='border:0.1em solid #000000;'>";
		if($tip=="9"){	
			$texto.="		<li style='display: inline-block; background: #C1EBFF; width: 75%;text-align: center; font-size:1.3em;'>";
		}else{
			$texto.="		<li style='display: inline-block; background: #C1EBFF; width: 65%;text-align: center; font-size:1.3em;'>";
		}
		$texto.="				TOTAL
							</li>
							<li id='litot' style='display: inline-block; background: #C1EBFF; width: 20%;text-align: center; font-size:1.3em;'>
								".money_format('%(#10n', $tot)."
							</li>";
		$texto.="		</ul>
						<input id='txtcon' name='txtcon' type='hidden' value='$i'/>
					</li>
					<li>
						<label for='txtano_rev' style='vertical-align:top;'>Anotaciones:</label>
						<textarea id='txtano_rev' name='txtano_rev' style='height:15%;'  Title='Observaciones' placeholder='Escriba aquí la anotación.'>{$registro['ano_rev']}</textarea>
					</li>					
					<li><br></li>
					<li>
						<button type='button' id='btnenviar' name='btnenviar' class='bot_for' onclick='guardar_revision_insumos(this.form,this.id)'><i class='fas fa-save'></i>  Guardar</button>
					</li>
				</ul>
			</div>
			<div id='foto_formulario'>
				<div id='foto' style='position:relative'>
					<img src='../img/fotos_".$_SESSION['ie']."/".$registro['ced_sol'].".JPG' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
					<p style='color:#000000; font-size: 0.8em;'>".$registro['nom_sol']."</p>
				</div>
			</div>
		</form>";
		return $texto;	
	}
	function administracion_solicitudes_insumos_revisar_guardar()
	{	
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$fec_hor=date('Y-m-d H:i:s', time());

		@session_start();
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];

		$obj_fun= new functions();

		$id =  $_POST['txtid'];

		$con =trim($_POST['txtcon']);
		$fec_apr =trim($_POST['txtfec_apr']);
		$hor_apr =trim($_POST['txthor_apr']);

		$tot_apr=0;
		$mat_art=array(array(),array());
		for($i=0;$i<$con;$i++){
			$mat_art[0][]=$_POST['txtart'.$i];
			$mat_art[1][]=$_POST['txtcan_sol'.$i];
			$mat_art[2][]=$_POST['txtval_uni'.$i];
			$mat_art[3][]=$_POST['txtuni'.$i];
			$tot_apr+=$_POST['txtcan_sol'.$i];
		}

		$ano_des =trim($_POST['txtano_rev']);

		$obj_bd = new data();
		$obj_bd1 = new data ();

		$obj_bd2 = new data ();
		$obj_bd2->bd_base_gen();

		$condicion="(id='".$id."')";
		if($tot_apr>0){
			$valores="rev='1', ano_rev = '".$ano_des."', usu_rev='".$_SESSION['nom_pro']." ".$_SESSION['ape_pro']."', fec_hor_rev='$fec_hor'";
		}else{
			$valores="rev='1', est='1', ano_rev = '".$ano_des."', usu_rev='".$_SESSION['nom_pro']." ".$_SESSION['ape_pro']."', fec_hor_rev='$fec_hor'";

		}
		$obj_bd->bd_modificar_cond("v41t",$valores,$condicion);
		
		$obj_bd->bd_consultar("Select * from v41t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$num = $registro['id'];
			$ced_sol 	=$registro['ced_sol'];
			$nom_sol 	=$registro['nom_sol'];
			$car 		=$registro['car'];
			$fec_sol 	=$registro['fec_sol'];
			$fec_sol 	=$registro['fec_sol'];
			$hor_sol 	=$registro['hor_sol'];
			$dep 		=$registro['dep'];
			$ano_des 	=$registro['ano_rev'];
			$usu_rev 	=$registro['usu_rev'];

			for($i=0;$i<$con;$i++){
				$condicion="(id_sol='".$registro['id']."') and (art_sol='".$mat_art[0][$i]."') and (uni='".$mat_art[3][$i]."')";
				$valores="can_sol = '".$mat_art[1][$i]."', val_uni = '".$mat_art[2][$i]."'";
				$obj_bd1->bd_modificar_cond("v42t",$valores,$condicion);

				if(intval($mat_art[2][$i])!=0){
					$condicion="(des='".$mat_art[0][$i]."') and (uni='".$mat_art[3][$i]."')";
					$valores="ult_cos = '".$mat_art[2][$i]."'";
					$obj_bd2->bd_modificar_cond("m41t",$valores,$condicion);
				}
			}

			$tabla_mensaje = "<table border='1'>";
			if($tot_apr>0){
				$cor_pro="";				
				$obj_bd1->bd_consultar("SELECT * from m09t where (tip='9')");
				if ($obj_bd1->numregistros>0){
					$registro1 = $obj_bd1->bd_extraer();
					$cor_pro=$registro1['cor_pro'];				
				}
				$col_tr="#a6f4eb";
				$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2' color='#9d0000'>REVISIÓN DE SOLICITUD DE INSUMOS / SUMINISTROS</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
			}else{
				$cor_pro="";
				if($ced!=$ced_sol){
					$obj_bd1->bd_consultar("SELECT cor_pro from m02t where (ced_pro='$ced_sol')");
					if ($obj_bd1->numregistros>0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						$cor_pro=$registro1['cor_pro'];				
					}else{
						$obj_bd1->bd_consultar("SELECT cor_pro from m09t where (ced_pro='$ced_sol')");
						if ($obj_bd1->numregistros>0)
						{
							$registro1 = $obj_bd1->bd_extraer();
							$cor_pro=$registro1['cor_pro'];				
						}						
					}
				}

				$col_tr="#ffbfbf";
				$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2' color='#9d0000'>RECHAZO DE SOLICITUD DE INSUMOS / SUMINISTROS</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
			}
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "FECHA:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $fec_sol;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "NÚMERO:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $num;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "NOMBRE:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $nom_sol;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "CARGO:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $car;
			$tabla_mensaje .= "		</td>";		
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "DEPENDENCIA:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td colspan='3'>";
			$tabla_mensaje .= $dep;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
			$tabla_mensaje .= "		<td colspan='4'>";
			$tabla_mensaje .= "<font size='+2'>REVISIÓN</font>";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "FECHA:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td colspan='3'>";
			$tabla_mensaje .= $fec_apr;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "REVISÓ:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td colspan='3'>";
			$tabla_mensaje .= $usu_rev;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "OBSERVACIÓN:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td colspan='3'>";
			$tabla_mensaje .= $ano_des;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
			$tabla_mensaje .= "		<td colspan='4'>";
			$tabla_mensaje .= "ARTÍCULOS APROBADOS";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
			$tabla_mensaje .= "		<td colspan='2'>";
			$tabla_mensaje .= "DESCRIPCIÓN";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "UNIDAD";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "CANTIDAD";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			for($i=0;$i<$con;$i++){
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='2'>";
				$tabla_mensaje .= $mat_art[0][$i];
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $mat_art[2][$i];
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $mat_art[1][$i];
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
			}
			$tabla_mensaje .= "</table>";

			if($tot_apr>0){
				
				$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
				
				$mensaje .= $tabla_mensaje;
				$mensaje .= $this->confidencial;
				$asunto = 'Revisión de Solicitud de Insumos / Suministros';
				if($cor_pro!=""){
					$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje);				
				}
				$texto='SOLICITUD. \\n \\n Se ha revisado con éxito.';
				print "<script>alert('".$texto."')</script>";
			}else{
				if($cor_pro!=""){
					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
					
					$mensaje .= $tabla_mensaje;
					$mensaje .= $this->confidencial;
					$asunto = 'Rechazo de Solicitud de Insumos / Suministros';

					$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje);				
				}
				$texto='SOLICITUD. \\n \\n Se ha rechazado con éxito.';
				print "<script>alert('".$texto."')</script>";
			}
		}
		
		$pag='administracion_solicitudes_insumos';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	
	}

	function administracion_solicitudes_insumos_realizar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];


		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();

		$id = $obj_fun->decrypt($_REQUEST['c']);
		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd->bd_consultar("SELECT * from v41t where (id='$id')");
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
		}
		$pag=$obj_fun->encrypt("administracion_solicitudes_insumos_realizar_guardar");
		$texto="
		<form action='page.php?p=$pag' method='post' name='frm_citar' id='frm_citar'>
			<div id='encabezado'><h2>Entrega de Insumos / Suministros $ano</h2></div>
			<div id='formulario' style='width: 75%; display:inline-block;'>
				<input type='hidden' id='txtnue' name='txtnue' value='0'>
				<input type='hidden' id='txtenv' name='txtenv' value='1'>
				<input type='hidden' id='txtid' name='txtid' value='$id'>
				<ul>
					<li>
						<label for='txtfec_ent'>Fecha:</label>
						<input type='date' id='txtfec_ent' name='txtfec_ent' title='Fecha de la entrega' maxlength='255' value='$fec'/>
					</li>						
					<li>
						<label for='txtdep'>Dependencia:</label>
						<input type='text' id='txtdep' name='txtdep' title='Dependencia' value='{$registro['dep']}' placeholder='Dependencia' maxlength='255' readonly/>
					</li>						
					<li>
						<label for='txtdes' style='vertical-align:top;'>Justificación de la solicitud:</label>
						<textarea id='txtdes' name='txtdes' style='height:15%;' Title='Explique para qué requiere los insumos solicitados' placeholder='Explique para qué requiere los insumos solicitados' readonly>{$registro['des']}</textarea>
					</li>";
		if($registro['nom_arc']!=''){
			$archivo="uploads/".$_SESSION['ie']."/solicitudes/".$registro['ced_sol']."/".$registro['nom_arc'];
			if(file_exists($archivo)){
				$texto.="<li>
							<a href='".$archivo."?".filemtime($archivo)."' target='_blank' style='font-size:1.5em;'>
								<i class='fa fa-print fa-fw'></i> Ver Imagen
						 	</a>
						 </li>";
			}
		}
		$texto.="							
											
					<li>
						<ul style='border:0.1em solid #000000;'>
							<li style='display: block; background: #008FD5; width: 100%;text-align: center; font-size:1.3em;'>
								ARTÍCULOS
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 55%;text-align: center; font-size:1.3em;'>
								Descripción
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%;text-align: center; font-size:1.3em;'>
								Unidad
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%;text-align: center; font-size:1.3em;'>
								Aprobado
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%;text-align: center; font-size:1.3em;'>
								Entregado
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%;text-align: center; font-size:1.3em;'>
								Valor Unitario
							</li>
						</ul>";
		$obj_bd3 = new data ();
		$obj_bd3->bd_base_gen();

		$obj_bd1->bd_consultar("SELECT * from v42t where (id_sol='$id')");
		if ($obj_bd1->numregistros>0)
		{
			$i=0;
			while ($i<$obj_bd1->numregistros){
				$registro1 = $obj_bd1->bd_extraer();
				
				$ult_cos=0;
				$obj_bd3->bd_consultar("SELECT ult_cos FROM m41t where des='{$registro1['art_sol']}'");				
				if ($obj_bd3->numregistros > 0){
					$registro3 = $obj_bd3->bd_extraer();
					$ult_cos=$registro3['ult_cos'];		  
				}

				$texto.="
						<ul id='ul_articulos' style='border:0.1em solid #000000;'>
							<li style='display: inline-block; background: #C1EBFF; width: 55%; font-size:1.3em;'>
								<input type='text' id='txtart".$i."' name='txtart".$i."' value='{$registro1['art_sol']}' style='width: 100%;' readonly>
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%; font-size:1.3em;'>
								<input type='text' id='txtuni".$i."' name='txtuni".$i."' value='{$registro1['uni']}' style='width: 100%;' readonly>
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%; font-size:1.3em;'>
								<input type='number' id='txtcan_apr".$i."' name='txtcan_apr".$i."' title='Cantidad Aprobada' placeholder='99' value='{$registro1['can_apr']}' style='width: 100%; text-align: center;' readonly/>
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%; font-size:1.3em;'>
								<input type='number' id='txtcan_ent".$i."' name='txtcan_ent".$i."' title='Cantidad Entregada' placeholder='99' value='{$registro1['can_apr']}' style='width: 100%; text-align: center;' onKeyDown='return solo_numeros(event)' required/>
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%; font-size:1.3em;'>
								<input type='number' id='txtval_uni".$i."' name='txtval_uni".$i."' title='Valor Unitario' min='0' placeholder='$ult_cos' value='$ult_cos' style='width: 100%; text-align: center;' onKeyDown='return solo_numeros(event)' required/>
							</li>
							
						</ul>";
				$i++;
			}
		}
		$texto.="		<input id='txtcon' name='txtcon' type='hidden' value='$i'/>
					</li>
					<li>
						<label for='txtano_des' style='vertical-align:top;'>Observación:</label>
						<textarea id='txtano_des' name='txtano_des' style='height:15%;' Title='Explique para qué requiere los insumos solicitados' placeholder='Explique para qué requiere los insumos solicitados' readonly>{$registro['ano_des']}</textarea>
					</li> 
					<li><br></li>
					<li>
						<button type='button' id='btnguardar' name='btnguardar' class='bot_for' onclick='guardar_entrega_insumos(this.form,this.id,&quot;1&quot;)'><i class='fas fa-save'></i>  Guardar sin Enviar</button>
						<button type='button' id='btnenviar' name='btnenviar' class='bot_for' onclick='guardar_entrega_insumos(this.form,this.id,&quot;&quot;)'><i class='fas fa-save'></i>  Enviar</button>
					</li> 						
				</ul>
			</div>
			<div id='foto_formulario'>
				<div id='foto' style='position:relative'>
					<img src='../img/fotos_".$_SESSION['ie']."/".$registro['ced_sol'].".JPG' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
					<p style='color:#000000; font-size: 0.8em;'>".$registro['nom_sol']."</p>
				</div>
			</div>
			";
		$texto.="
		</form>";
		return $texto;	
	}
	function administracion_solicitudes_insumos_realizar_guardar()
	{	
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		@session_start();
		$ced =$_SESSION['ced_pro'];
		$cor_pro =$_SESSION['cor_pro'];
		$ape_pro = $_SESSION['ape_pro'];
		$nom_pro = $_SESSION['nom_pro'];

		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$categoria=$_SESSION['categoria'];
		$car=$_SESSION['cargo'];

		$obj_fun= new functions();

		$id =  $_POST['txtid'];
		$env =  $_POST['txtenv'];
		$fec_ent =  $_POST['txtfec_ent'];
		$con =trim($_POST['txtcon']);

		$tot_ent=0;
		$mat_art=array(array(),array());
		for($i=0;$i<$con;$i++){
			$mat_art[0][]=$_POST['txtart'.$i];
			$mat_art[1][]=$_POST['txtcan_ent'.$i];
			$mat_art[2][]=$_POST['txtval_uni'.$i];
			$mat_art[3][]=$_POST['uni'.$i];			
			$tot_ent+=$_POST['txtcan_ent'.$i];
		}

		$obj_bd = new data();
		$obj_bd1 = new data ();
		$obj_bd2 = new data ();
		$obj_bd2->bd_base_gen();

		if($env=='0'){
			for($i=0;$i<$con;$i++){
				$condicion="des='".$mat_art[0][$i]."'";
				$valores="ult_cos = '".$mat_art[2][$i]."'";
				$obj_bd2->bd_modificar_cond("m41t",$valores,$condicion);
			}
		}else{			
			$obj_bd->bd_consultar("Select * from v41t where (id='$id')");
			if ($obj_bd->numregistros > 0)
			{
				$registro = $obj_bd->bd_extraer();
				$num = $registro['id'];
				$idenc=$obj_fun->encrypt($num);
				$ced_sol 	=$registro['ced_sol'];
				$nom_sol 	=$registro['nom_sol'];
				$car 		=$registro['car'];
				$fec_sol 	=$registro['fec_sol'];
				$fec_sol 	=$registro['fec_sol'];
				$hor_sol 	=$registro['hor_sol'];
				$dep 		=$registro['dep'];

				$cor_pro="";
				if($ced!=$ced_sol){
					$obj_bd1->bd_consultar("SELECT cor_pro from m02t where (ced_pro='$ced_sol')");
					if ($obj_bd1->numregistros>0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						$cor_pro=$registro1['cor_pro'];				
					}else{
						$obj_bd1->bd_consultar("SELECT cor_pro from m09t where (ced_pro='$ced_sol')");
						if ($obj_bd1->numregistros>0)
						{
							$registro1 = $obj_bd1->bd_extraer();
							$cor_pro=$registro1['cor_pro'];				
						}						
					}
				}
				$tabla_mensaje = "<table border='1'>";
				if($tot_ent>0){
					$condicion="id='".$id."'";
					$valores="rea = '1', est='1', fec_apr='$fec', hor_apr='$hor'";
					$obj_bd->bd_modificar_cond("v41t",$valores,$condicion);

					$col_tr="#a6f4eb";
					$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
					$tabla_mensaje .= "		<td colspan='4'>";
					$tabla_mensaje .= "<font size='+2' color='#9d0000'>SOLICITUD DE INSUMOS / SUMINISTROS ENTREGADA</font>";
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "</tr>";
				}else{
					$condicion="id='".$id."'";
					$valores="rea = '', est='1', fec_apr='$fec', hor_apr='$hor'";
					$obj_bd->bd_modificar_cond("v41t",$valores,$condicion);

					$col_tr="#ffbfbf";
					$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
					$tabla_mensaje .= "		<td colspan='4'>";
					$tabla_mensaje .= "<font size='+2' color='#9d0000'>RECHAZO DE SOLICITUD DE INSUMOS / SUMINISTROS</font>";
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "</tr>";
				}
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "FECHA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $fec_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NÚMERO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $num;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "NOMBRE:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $nom_sol;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "CARGO:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $car;
				$tabla_mensaje .= "		</td>";		
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "DEPENDENCIA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $dep;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2'>REVISIÓN</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "FECHA:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $fec;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "OBSERVACIÓN:";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td colspan='3'>";
				$tabla_mensaje .= $dep;
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "ARTÍCULOS ENTREGADOS";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
				$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
				$tabla_mensaje .= "		<td colspan='2'>";
				$tabla_mensaje .= "DESCRIPCIÓN";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "UNIDAD";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= "CANTIDAD";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";

				for($i=0;$i<$con;$i++){
					$tabla_mensaje .= "<tr>";
					$tabla_mensaje .= "		<td colspan='2'>";
					$tabla_mensaje .= $mat_art[0][$i];
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "		<td>";
					$tabla_mensaje .= $mat_art[3][$i];
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "		<td>";
					$tabla_mensaje .= $mat_art[1][$i];
					$tabla_mensaje .= "		</td>";
					$tabla_mensaje .= "</tr>";
				}
				$tabla_mensaje .= "</table>";
				
				for($i=0;$i<$con;$i++){

					$condicion="(id_sol='".$registro['id']."') and (art_sol='".$mat_art[0][$i]."')";
					$valores="can_ent = '".$mat_art[1][$i]."', val_uni = '".$mat_art[2][$i]."'";
					$obj_bd1->bd_modificar_cond("v42t",$valores,$condicion);

					$condicion="des='".$mat_art[0][$i]."'";
					$valores="ult_cos = '".$mat_art[2][$i]."'";
					$obj_bd2->bd_modificar_cond("m41t",$valores,$condicion);
					
				}
				if($tot_ent>0){
					$condicion="id='".$id."'";
					$valores="est='1', rea = '1', fec_eje='$fec_ent', fec_rea='$fec', hor_rea='$hor'";
					$obj_bd->bd_modificar_cond("v41t",$valores,$condicion);

					if($cor_pro!=""){
						$pag=$obj_fun->encrypt("administracion_solicitudes_insumos_calificar");
						$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
						
						$mensaje .= $tabla_mensaje."<br><br>";
						$mensaje .= $tabla_calificar."<br><br>";
						$mensaje .= "<a href ='".$this->web_pag."/page.php?p=".$pag."&c=".$idenc."'>Pulse Aqu&iacute; para Calificar los Insumos Recibidos.</a><br><br>";
						$mensaje .= $this->confidencial;
						$asunto = 'Favor Calificar Entrega de Insumos / Suministros';

						$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje);				
					}
					$texto='SOLICITUD. \\n \\n Se ha enviado con éxito.';
					print "<script>alert('".$texto."')</script>";
				}else{

					$condicion="id='".$id."'";
					$valores="est='1', rea = '', fec_eje='$fec_eje', fec_rea='$fec', hor_rea='$hor'";
					$obj_bd->bd_modificar_cond("v41t",$valores,$condicion);

					if($cor_pro!=""){

						$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
						
						$mensaje .= $tabla_mensaje;
						$mensaje .= $this->confidencial;
						$asunto = 'Rechazo de Solicitud de Insumos / Suministros';

						$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje);				
					}
					$texto='SOLICITUD. \\n \\n Se ha rechazado con éxito.';
					print "<script>alert('".$texto."')</script>";
				}
			}
		}
		
		$pag='administracion_solicitudes_insumos';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	
	}

	function administracion_solicitudes_insumos_consultar()
	{
		@session_start();
		$nom=$_SESSION['nom'];
		$tip=$_SESSION['tip'];

		$buscar=$_REQUEST['b'];
		$cam_buscar=$_REQUEST['cb'];
		$o_c=$_REQUEST['co'];
		$signo=$_REQUEST['s'];

		$obj_fun= new functions();
		
		
		$pag_act=$obj_fun->encrypt("administracion_solicitudes_insumos_consultar");
		$pag_rei=$obj_fun->encrypt("administracion_solicitudes_insumos_consultar_reimprimir");
		$pag_ema=$obj_fun->encrypt("administracion_solicitudes_insumos_consultar_email");
		$pag_cre="";

		$tabla	="select id, fec_sol, car, dep, nom_sol, apr, rea, est, cal_sol from v41t";
		$co     =array('0','1','2','3','4', '5', '6', '7', '8','',''); //criterio de ordenacion
		$ti     =array('N°','Fecha','Cargo','Dependencia','Nombre','Aprobada','Entregada','Cerrada','Calificada','Ver','Enviar Recordatorio para Calificar');//titulos de columnas
		$an     =array(5,7,15,15,20,7,7,7,7,3,3); //ancho de columnas
		$td     =array('T','T','T','T','T','V','V','V','V','',''); //tipo de datos
		$ali     =array('C','L','L','L','L','C','C','C','C','',''); //Alineación
		$bot    =array('','','','','','','','','','impresion.png','email.png'); //botones
		$lnk_bot=array('','','','','','','','','',$pag_rei,$pag_ema); //link botones
		$enc 	= array('Número','Fecha','Cargo','Dependencia','Nombre'); //encabezados para la búsqueda
		$cam_enc= array('id','fec_sol','car','dep','nom_sol'); //campos para la búsqueda
		$tl="Consultar Solicitudes de Insumos / Suministros"; //titulo de la lista

		if($cam_buscar==""){$cam_buscar=$cam_enc[0];}
		if($buscar==""){$buscar="";}
		if($signo==""){$signo=-1;}
		if($o_c==""){$o_c=$co[0];}
		$nue_signo=$signo*-1;

		$listado=new listados();
		$texto.=$listado->crear_2($pag_act,$tl,$tabla,$ti,$an,$td,$ali,$bot,$lnk_bot,$co,$o_c,$signo,$nue_signo,$cam_buscar,$buscar,$pag_cre,"1",$enc,$cam_enc);
		return $texto;				
	}

	function administracion_solicitudes_insumos_consultar_reimprimir()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];


		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();

		$id = $_REQUEST['id'];
		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd->bd_consultar("SELECT * from v41t where (id='$id')");
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
		}
		$solo_lectura=" ";
		if(($registro['est']=='1')||($tip!=9)){
			$solo_lectura=" readonly";
		}
		$obj_bd->bd_consultar("SELECT * from v41t where (id='$id')");
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
		}
		$pag=$obj_fun->encrypt("administracion_solicitudes_insumos_aprobar_guardar");
		$texto="
		<form action='page.php?p=$pag' method='post' name='frm_citar' id='frm_citar'>
			<div id='encabezado'><h2>Consultar solicitud de Insumos / Suministros $ano</h2></div>
			<div id='formulario' style='width: 75%; display:inline-block;'>
				<input type='hidden' id='txtnue' name='txtnue' value='0'>
				<input type='hidden' id='txtid' name='txtid' value='$id'>
				<ul>
					<li>
						<label for='txtfec_sol'>Fecha:</label>
						<input type='date' id='txtfec_sol' name='txtfec_sol' title='Fecha de la solicitud' maxlength='255' value='{$fec}' readonly/>
					</li>						
					<li>
						<label for='txthor_sol'>Hora:</label>
						<input type='time' id='txthor_sol' name='txthor_sol' title='Hora de la solicitud' maxlength='255' value='{$hor}' readonly/>
					</li>
					<li>
						<label for='txtdep'>Dependencia:</label>
						<input type='text' id='txtdep' name='txtdep' title='Dependencia' value='{$registro['dep']}' placeholder='Dependencia' maxlength='255' readonly/>
					</li>
					<li>
						<label for='txtdes' style='vertical-align:top;'>Justificación de la solicitud:</label>
						<textarea id='txtdes' name='txtdes' style='height:15%;' Title='Explique para qué requiere los insumos solicitados' placeholder='Explique para qué requiere los insumos solicitados' readonly>{$registro['des']}</textarea>
					</li>";
		if($registro['nom_arc']!=''){
			$archivo="uploads/".$_SESSION['ie']."/solicitudes/".$registro['ced_sol']."/".$registro['nom_arc'];
			if(file_exists($archivo)){
				$texto.="<li>
							<a href='".$archivo."?".filemtime($archivo)."' target='_blank' style='font-size:1.5em;'>
								<i class='fa fa-print fa-fw'></i> Ver Imagen
						 	</a>
						 </li>";
			}
		}
		$texto.="							
											
					<li>
						<ul style='border:0.1em solid #000000;'>
							<li style='display: block; background: #008FD5; width: 100%;text-align: center; font-size:1.3em;'>
								ARTÍCULOS
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 55%;text-align: center; font-size:1.3em;'>
								Descripción
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%;text-align: center; font-size:1.3em;'>
								Unidad
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%;text-align: center; font-size:1.3em;'>
								Solicitado
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%;text-align: center; font-size:1.3em;'>
								Aprobado
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%;text-align: center; font-size:1.3em;'>
								Entregado
							</li>
						</ul>";
		$obj_bd1->bd_consultar("SELECT * from v42t where (id_sol='$id')");
		if ($obj_bd1->numregistros>0)
		{
			$i=0;
			while ($i<$obj_bd1->numregistros){
				$registro1 = $obj_bd1->bd_extraer();
				$texto.="
						<ul id='ul_articulos' style='border:0.1em solid #000000;'>
							<li style='display: inline-block; background: #C1EBFF; width: 55%; font-size:1.3em;'>
								<input type='text' id='txtart".$i."' name='txtart".$i."' value='{$registro1['art_sol']}' style='width: 100%;' readonly>
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%; font-size:1.3em;'>
								<input type='text' id='txtuni".$i."' name='txtuni".$i."' value='{$registro1['uni']}' style='width: 100%;' readonly>
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%; font-size:1.3em;'>
								<input type='number' id='txtcan_sol".$i."' name='txtcan_sol".$i."' title='Cantidad Solicitada' placeholder='0' value='{$registro1['can_sol']}' style='width: 100%;text-align: center; ' readonly/>
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%; font-size:1.3em;'>
								<input type='number' id='txtcan_apr".$i."' name='txtcan_apr".$i."' title='Cantidad Aprobada' placeholder='0' min='0' value='{$registro1['can_apr']}' style='width: 100%;text-align: center; '  onKeyDown='return solo_numeros(event)' ".$solo_lectura." required/>
							</li>
							<li style='display: inline-block; background: #C1EBFF; width: 10%; font-size:1.3em;'>
								<input type='number' id='txtcan_ent".$i."' name='txtcan_ent".$i."' title='Cantidad Entregada' placeholder='0' min='0' value='{$registro1['can_ent']}' style='width: 100%;text-align: center; '  onKeyDown='return solo_numeros(event)' ".$solo_lectura." required/>
							</li>
						</ul>";
				$i++;
			}
		}
		$texto.="		<input id='txtcon' name='txtcon' type='hidden' value='$i'/>
					</li>
					<li>
						<label for='txtano_des' style='vertical-align:top;'>Observación:</label>
						<textarea id='txtano_des' name='txtano_des' style='height:15%;' Title='Explique para qué requiere los insumos solicitados' placeholder='Explique para qué requiere los insumos solicitados' readonly>{$registro['ano_des']}</textarea>
					</li> ";
		if(($registro['est']!='1')&&($tip==9)){
			$texto.="<li><br></li>
					<li>
						<button type='button' id='btnenviar' name='btnenviar' class='bot_for' onclick='guardar_aprobacion_insumos(this.form,this.id)'><i class='fas fa-save'></i>  Enviar</button>
					</li>";
		}
		if($registro['cal_sol']!='0'){
			$texto.="<li>
						<div id='encabezado'><h2>Calificación por parte del Solicitante</h2></div>
						<div id='formulario' style='width: 100%; display:inline-block;'>
							<ul>
								<li>
									<label for='txtcal_sol'>Calificación:</label>";
									switch ($registro['cal_sol']) {
										case '1':
											$texto.="<input type='text' value='Deficiente' readonly>";
											break;
										case '2':
											$texto.="<input type='text' value='Insuficiente' readonly>";
											break;
										case '3':
											$texto.="<input type='text' value='Aceptable' readonly>";
											break;
										case '4':
											$texto.="<input type='text' value='Sobresaliente' readonly>";
											break;
										case '5':
											$texto.="<input type='text' value='Excelente' readonly>";
											break;
									}
			$texto.="			</li>";
			if($registro['ano_sol']!=''){
				$texto.="
								<li>
									<label for='txtano_sol' style='vertical-align:top;'>Observaciones:</label>
									<textarea id='txtano_sol' name='txtano_sol' style='height:15%;'  Title='Observaciones de la calificación' placeholder='Observación a la Calificación.' readonly>{$registro['ano_sol']}</textarea>
								</li>";
			}
			$texto.="		</ul>
						</div>
					</li>";
		} 						
		$texto.="</ul>
			</div>
			<div id='foto_formulario'>
				<div id='foto' style='position:relative'>
					<img src='../img/fotos_".$_SESSION['ie']."/".$registro['ced_sol'].".JPG' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
					<p style='color:#000000; font-size: 0.8em;'>".$registro['nom_sol']."</p>
				</div>
			</div>
		</form>";
		return $texto;		
	}

	function administracion_solicitudes_insumos_consultar_reimprimir_guardar()
	{	
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		@session_start();
		$ced =$_SESSION['ced_pro'];

		$obj_fun= new functions();

		$id =  $_POST['txtid'];

		$con =trim($_POST['txtcon']);

		$tot_apr=0;
		$mat_art=array(array(),array());
		for($i=0;$i<$con;$i++){
			$mat_art[0][]=$_POST['txtart'.$i];
			$mat_art[1][]=$_POST['txtcan_apr'.$i];
			$mat_art[2][]=$_POST['txtuni'.$i];
			$tot_apr+=$_POST['txtcan_apr'.$i];
		}
		$ano_des =trim($_POST['txtano_des']);

		$obj_bd = new data();
		$obj_bd1 = new data ();
		
		$cor_jef_man="";
		if($_SESSION['alm']!=$_SESSION['ced_pro']){
			$obj_bd1->bd_consultar("SELECT * from m09t where (ced_pro='".$_SESSION['alm']."')");
			if ($obj_bd1->numregistros>0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$cor_jef_man=$registro1['cor_pro'];				
			}
		}
		
		$obj_bd->bd_consultar("Select * from v41t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$num = $registro['id'];
			$ced_sol 	=$registro['ced_sol'];
			$nom_sol 	=$registro['nom_sol'];
			$car 		=$registro['car'];
			$fec_sol 	=$registro['fec_sol'];
			$fec_sol 	=$registro['fec_sol'];
			$hor_sol 	=$registro['hor_sol'];
			$dep 		=$registro['dep'];

			$tabla_mensaje = "<table border='1'>";
			if($tot_apr>0){
				$condicion="id='".$id."'";
				$valores="apr = '1', est='', fec_apr='$fec', hor_apr='$hor', ano_des='$ano_des'";
				$obj_bd->bd_modificar_cond("v41t",$valores,$condicion);

				$col_tr="#a6f4eb";
				$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2' color='#9d0000'>APROBACIÓN DE SOLICITUD DE INSUMOS / SUMINISTROS</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
			}else{
				$condicion="id='".$id."'";
				$valores="apr = '', est='1', fec_apr='$fec', hor_apr='$hor'";
				$obj_bd->bd_modificar_cond("v41t",$valores,$condicion);

				$col_tr="#ffbfbf";
				$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2' color='#9d0000'>RECHAZO DE SOLICITUD DE INSUMOS / SUMINISTROS</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
			}
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "FECHA:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $fec_sol;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "NÚMERO:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $num;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "NOMBRE:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $nom_sol;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "CARGO:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $car;
			$tabla_mensaje .= "		</td>";		
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "DEPENDENCIA:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td colspan='3'>";
			$tabla_mensaje .= $dep;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
			$tabla_mensaje .= "		<td colspan='4'>";
			$tabla_mensaje .= "<font size='+2'>REVISIÓN</font>";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "FECHA:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td colspan='3'>";
			$tabla_mensaje .= $fec;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "OBSERVACIÓN:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td colspan='3'>";
			$tabla_mensaje .= $ano_des;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
			$tabla_mensaje .= "		<td colspan='4'>";
			$tabla_mensaje .= "ARTÍCULOS APROBADOS";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
			$tabla_mensaje .= "		<td colspan='2'>";
			$tabla_mensaje .= "DESCRIPCIÓN";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "UNIDAD";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "CANTIDAD";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			for($i=0;$i<$con;$i++){
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='2'>";
				$tabla_mensaje .= $mat_art[0][$i];
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $mat_art[2][$i];
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $mat_art[1][$i];
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
			}
			$tabla_mensaje .= "</table>";

			for($i=0;$i<$con;$i++){
				$condicion="(id_sol='".$registro['id']."') and (art_sol='".$mat_art[0][$i]."')";
				$valores="can_apr = '".$mat_art[1][$i]."'";
				$obj_bd1->bd_modificar_cond("v42t",$valores,$condicion);
				
			}
			if($tot_apr>0){
				if($cor_jef_man!=""){

					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
					
					$mensaje .= $tabla_mensaje;
					$mensaje .= $this->confidencial;
					$asunto = 'Aprobación de Solicitud de Insumos / Suministros';

					$enviado=$obj_fun->enviar_email($cor_jef_man,$asunto,$mensaje);				
				}
				$texto='SOLICITUD. \\n \\n Se ha aprobado con éxito.';
				print "<script>alert('".$texto."')</script>";
			}else{
				$cor_pro="";
				$obj_bd1->bd_consultar("SELECT cor_pro from m02t where (ced_pro='$ced_sol')");
				if ($obj_bd1->numregistros>0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$cor_pro=$registro1['cor_pro'];				
				}else{
					$obj_bd1->bd_consultar("SELECT cor_pro from m09t where (ced_pro='$ced_sol')");
					if ($obj_bd1->numregistros>0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						$cor_pro=$registro1['cor_pro'];				
					}						
				}

				if($cor_pro!=""){

					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
					
					$mensaje .= $tabla_mensaje;
					$mensaje .= $this->confidencial;
					$asunto = 'Rechazo de Solicitud de Insumos / Suministros';

					$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje);				
				}
				$texto='SOLICITUD. \\n \\n Se ha rechazado con éxito.';
				print "<script>alert('".$texto."')</script>";
			}
			
		}
		
		$pag='administracion_solicitudes_insumos_consultar';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	
	}

	function administracion_solicitudes_insumos_consultar_email()
	{	
		$obj_fun= new functions();
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		@session_start();
		$ced =$_SESSION['ced_pro'];

		$id = $_REQUEST['id'];
		
		$fec_ent =  $_POST['txtfec_ent'];
		$con =trim($_POST['txtcon']);

		$tot_ent=0;
		$mat_art=array(array(),array());

		$obj_bd = new data();
		$obj_bd1 = new data ();
		$obj_bd->bd_consultar("Select * from v42t where (id_sol='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$i=0;
			while($i<=$obj_bd->numregistros){
				$registro = $obj_bd->bd_extraer();
				$mat_art[0][]=$registro['art_sol'];
				$mat_art[1][]=$registro['can_ent'];
				$mat_art[2][]=$registro['val_uni'];
				$mat_art[3][]=$registro['uni'];
				$tot_ent+=$registro['can_ent'];

				$i++;
			}
		}
		$con =$i;
		
		$obj_bd->bd_consultar("Select * from v41t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$num = $registro['id'];
			$idenc=$obj_fun->encrypt($num);
			$ced_sol 	=$registro['ced_sol'];
			$nom_sol 	=$registro['nom_sol'];
			$car 		=$registro['car'];
			$fec_sol 	=$registro['fec_sol'];
			$fec_sol 	=$registro['fec_sol'];
			$hor_sol 	=$registro['hor_sol'];
			$dep 		=$registro['dep'];

			$cor_pro="";
			
			$obj_bd1->bd_consultar("SELECT cor_pro from m02t where (ced_pro='$ced_sol')");
			if ($obj_bd1->numregistros>0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$cor_pro=$registro1['cor_pro'];				
			}else{
				$obj_bd1->bd_consultar("SELECT cor_pro from m09t where (ced_pro='$ced_sol')");
				if ($obj_bd1->numregistros>0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$cor_pro=$registro1['cor_pro'];				
				}						
			}
			
			$tabla_mensaje = "<table border='1'>";
			if($tot_ent>0){

				$col_tr="#a6f4eb";
				$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2' color='#9d0000'>SOLICITUD DE INSUMOS / SUMINISTROS ENTREGADA</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
			}else{

				$col_tr="#ffbfbf";
				$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
				$tabla_mensaje .= "		<td colspan='4'>";
				$tabla_mensaje .= "<font size='+2' color='#9d0000'>RECHAZO DE SOLICITUD DE INSUMOS / SUMINISTROS</font>";
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
			}
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "FECHA:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $fec_sol;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "NÚMERO:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $num;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "NOMBRE:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $nom_sol;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "CARGO:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= $car;
			$tabla_mensaje .= "		</td>";		
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "DEPENDENCIA:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td colspan='3'>";
			$tabla_mensaje .= $dep;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
			$tabla_mensaje .= "		<td colspan='4'>";
			$tabla_mensaje .= "<font size='+2'>REVISIÓN</font>";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "FECHA:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td colspan='3'>";
			$tabla_mensaje .= $fec;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "OBSERVACIÓN:";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td colspan='3'>";
			$tabla_mensaje .= $dep;
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
			$tabla_mensaje .= "		<td colspan='4'>";
			$tabla_mensaje .= "ARTÍCULOS ENTREGADOS";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";
			$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
			$tabla_mensaje .= "		<td colspan='2'>";
			$tabla_mensaje .= "DESCRIPCIÓN";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "UNIDAD";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "		<td>";
			$tabla_mensaje .= "CANTIDAD";
			$tabla_mensaje .= "		</td>";
			$tabla_mensaje .= "</tr>";

			for($i=0;$i<$con;$i++){
				$tabla_mensaje .= "<tr>";
				$tabla_mensaje .= "		<td colspan='2'>";
				$tabla_mensaje .= $mat_art[0][$i];
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $mat_art[3][$i];
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "		<td>";
				$tabla_mensaje .= $mat_art[1][$i];
				$tabla_mensaje .= "		</td>";
				$tabla_mensaje .= "</tr>";
			}
			$tabla_mensaje .= "</table>";
			
			if($tot_ent>0){

				if($cor_pro!=""){
					$pag=$obj_fun->encrypt("administracion_solicitudes_insumos_calificar");
					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
					$mensaje .= "Cordial saludo,<br><br>";
					$mensaje .= "Recuerde que para nuestra Institución es de vital importancia conocer su grado de satisfacción por los insumos entregados. Le relacionamos a continuación los detalles de la solicitud y le pedimos que ingrese a la plataforma para realizar la respectiva Calificación.<br><br>";
					$mensaje .= $tabla_mensaje."<br><br>";
					$mensaje .= "<a href ='".$this->web_pag."/page.php?p=".$pag."&c=".$idenc."'>Pulse Aqu&iacute; para Calificar los Insumos Recibidos.</a><br><br>";
					$mensaje .= $this->confidencial;
					$asunto = 'Favor Calificar Entrega de Insumos / Suministros';

					$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje);				
				}
				$texto='Recordatorio. \\n \\n Se ha enviado con éxito.';
				print "<script>alert('".$texto."')</script>";
			}else{
				$texto='ADVERTENCIA!!. \\n \\n Esta solicitud no fue aprobada.';
				print "<script>alert('".$texto."')</script>";
			}
		}	
		$pag='administracion_solicitudes_insumos_consultar';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	
	}

	function administracion_solicitudes_insumos_listados(){
		@session_start();
		$ced =$_SESSION['ced_pro'];
		$tip =$_SESSION['tip'];

		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());

		$obj_fun = new functions();
		$pag1=$obj_fun->encrypt('administracion_solicitudes_insumos_listados_buscar');
		$pag2=$obj_fun->encrypt('administracion_solicitudes_insumos_listados_estadistico');
		
		$texto.="<div id='encabezado'><h2>LISTADOS Y ESTADÍSTICOS DE INSUMOS / SUMINISTROS</h2></div>";
		$texto.="<div id='formulario'>
						<ul>";   	
		$texto.="			<li style='width:100%; border:0.1em solid #bebebe; border-radius: 5px; padding: 5px;'>
								<div style='width:10%; display:inline-block; text-align: right;'><p style='font-size: 1.3em;'>Desde</p></div>
								<div style='width:20%; display:inline-block;'><input type='date' id='txtdesde' name='txtdesde' value='$fec' style='width:100%;'></div>
								<div style='width:10%; display:inline-block; text-align: right;'><p style='font-size: 1.3em;'>Hasta</p></div>
								<div style='width:20%; display:inline-block;'><input type='date' id='txthasta' name='txthasta' value='$fec' style='width:100%;'></div>
							";

		if(($tip=='9')||($_SESSION['alm']==$_SESSION['ced_pro'])||($_SESSION['jef_com']==$_SESSION['ced_pro'])){
			$texto.="		</li>
							<li style='width:100%; border:0.1em solid #bebebe; border-radius: 5px; padding: 5px;'>	
								<div style='width:10%; display:inline-block; text-align: right;'><p style='font-size: 1.3em;'>Dependencia</p></div>
								<div style='width:20%; display:inline-block;'>
									<select name='txtdep' id='txtdep' style='width:100%;'>
								  		<option value=''>Todas ...</option>";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base_gen();
						$obj_bd2->bd_consultar("SELECT des FROM m40t order by des");				
						if ($obj_bd2->numregistros > 0){		
							$i=1;
							while ($i<=$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();		  
								$des=$registro2["des"];
								$texto.="<option value='$des'>$des</option>";
								$i=$i+1;
							}
						}
						$texto.="	</select>
								</div>";
			$texto.="			<div style='width:10%; display:inline-block; text-align: right;'><p style='font-size: 1.3em;'>Cargo</p></div>
								<div style='width:20%; display:inline-block;'>
									<select name='txtcar' id='txtcar' style='width:100%;'>
								  		<option value=''>Todos ...</option>";
						$obj_bd2 = new data ();
						$obj_bd2->bd_consultar("SELECT car FROM v41t group by car order by car");				
						if ($obj_bd2->numregistros > 0){
							$i=1;
							while ($i<=$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();		  
								$des=$registro2["car"];
								$texto.="<option value='$des'>$des</option>";
								$i=$i+1;
							}
						}
						$texto.="	</select>
								</div>
							</li>";
			$texto.="		<li style='width:100%; border:0.1em solid #bebebe; border-radius: 5px; padding: 5px;'>	
								<div style='width:10%; display:inline-block; text-align: right;'><p style='font-size: 1.3em;'>Artículo</p></div>
								<div style='width:20%; display:inline-block;'>
									<select name='txtart' id='txtart' style='width:100%;'>
								  		<option value=''>Todos ...</option>";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base_gen();
						$obj_bd2->bd_consultar("SELECT des FROM m41t order by des");				
						if ($obj_bd2->numregistros > 0){
							$i=1;
							while ($i<=$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();
								$des=$registro2["des"];
								$texto.="<option value='$des'>$des</option>";
								$i=$i+1;
							}
						}
						$texto.="	</select>
								</div>";
			$texto.="			<div style='width:10%; display:inline-block; text-align: right;'><p style='font-size: 1.3em;'>Tipo</p></div>
								<div style='width:20%; display:inline-block;'>
									<select name='txttip' id='txttip' style='width:100%;'>
								  		<option value='0'>Solo Cantidades</option>
								  		<option value='1'>Valorizado</option>
								  	</select>
								</div>
							</li>";
		}
		$texto.="			<li style='width:100%; border:0.1em solid #bebebe; border-radius: 5px; padding: 5px;'>
								<div style='width:30%; display:inline-block; text-align: center;'><a href='#' onclick='abrir_enlace_insumos(&quot;$pag1&quot;)'><img src='img/vista.png' width='35' height='35' title='Informe'> </a></div>
								<div style='width:30%; display:inline-block; text-align: center;'><a href='#' onclick='abrir_enlace_insumos(&quot;$pag2&quot;)'><img src='img/estadistico.png' width='35' height='35' title='Estadístico'> </a></div>
							</li>
	   						<li><br></li>";
	   	$texto.="		</ul>
			    </div>";
		return $texto;
	}

	function administracion_solicitudes_insumos_listados_buscar()
	{
		$var_cp=explode(';',$_REQUEST['cp']);
		$texto= "<script>window.location='pdf/inf_sol_ins.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function administracion_solicitudes_insumos_listados_estadistico()
	{
		$texto= "<script>window.location='pdf/inf_sol_ins_est.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}


/*********************************************************************************************************************************************************************************/

	function administracion_solicitudes_reservas(){
    	@session_start();
    	$obj_fun= new functions();

		if($_REQUEST["cp"]){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$id_item=$var_cp[0];
		}else{
			$id_item=$_REQUEST['g'];
		}
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];	

		$cp=$id_item.";";

		$mat_niv=explode("-",$id_item);
		$nivel=$mat_niv[0];

		$obj_bd2 = new data();
		$obj_bd2->bd_base_gen();
		$obj_bd2->bd_consultar("SELECT * from m27t where (niv='$nivel')");
		if($obj_bd2->numregistros>0){
			$registro2 = $obj_bd2->bd_extraer();
			$valor_nivel=$registro2['val'];
		}

		$ano=$_SESSION['ano_lec'];
		
		$pag=$obj_fun->encrypt($portal.'_calendario_digitar_guardar');
		$pag_act=$obj_fun->encrypt('administracion_solicitudes_reservas');
		$pag_cre_item=$obj_fun->encrypt('administracion_solicitudes_reservas_items_crear');
		$pag_edi_item=$obj_fun->encrypt('administracion_solicitudes_reservas_items_editar');
		$pag_eli_item=$obj_fun->encrypt('administracion_solicitudes_reservas_items_eliminar');
		$pag_dis=$obj_fun->encrypt('administracion_solicitudes_reservas_items_disponibilidad_editar');
		$pag_lis=$obj_fun->encrypt('administracion_solicitudes_reservas_listados');

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec_act=date('Y-m-d', time());
		$dia_ano=$_SESSION["dia_ant_cal"];
		$fec_ant_cal=date('Y-m-d',strtotime("$fec_act +$dia_ano days"));
		if($_REQUEST["m"]){
			$mes_act=$_REQUEST["m"];
		}else{
			$mes_act=date('m', time());
		}
		if($mes_act==1){
			$enlace_ant="";
			$mes_sig=$mes_act+1;
			$enlace_sig="<a href='page.php?p=$pag_act&cp=$cp&m=$mes_sig'>>></a>";
		}else{
			if($mes_act==12){
				$mes_ant=$mes_act-1;
				$enlace_ant="<a href='page.php?p=$pag_act&cp=$cp&m=$mes_ant'><<</a>";
				$enlace_sig="";
			}else{
				$mes_ant=$mes_act-1;
				$mes_sig=$mes_act+1;
				$enlace_ant="<a href='page.php?p=$pag_act&cp=$cp&m=$mes_ant'><<</a>";
				$enlace_sig="<a href='page.php?p=$pag_act&cp=$cp&m=$mes_sig'>>></a>";
			}
		}		
		$mat_dia=array('Domingo','Lunes','Martes','Miércoles','Jueves','viernes','Sábado');

		$texto = "
		<div id='encabezado_calendario'>
			<div style='width: 12%;display: inline-block;'>
				<h2 style='width: 100%;'>RESERVAS $ano</h2>
			</div>
			<div style='width: 70%;display: inline-block; color:#000000;font-size:0.8em;'>Reserva de:";
		$responsable=0;
		$responsable_seleccion = 0;
		$des_item="";
		$dia_ant=0;
		$sol_jus="";
		$obj_bd = new data ();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("SELECT id, des, ced_res, dia_ant, sol_jus, res_per FROM m43t order by des");
		if ($obj_bd->numregistros > 0){		
			$texto.="
				<select name='cboitem' id='cboitem' style='width: 20%;display:' onChange='cambiar_item_reservas(this.id,&quot;$mes_act&quot;,&quot;$pag_act&quot;)'>";
			$i=1;
			while ($i<=$obj_bd->numregistros){
				$registro = $obj_bd->bd_extraer();
				$id=$registro["id"];		  
				$des=$registro["des"];
				$ced_res=$registro["ced_res"];
				$res_per=$registro["res_per"];
				
				if(($i==1)&&($id_item=='')){
					$id_item=$registro["id"];
				}	
				if($ced==$ced_res){
					$responsable=1;
				}else{
					$responsable=0;
				}				

				if(($res_per=='1')||($tip=='9')||($responsable==1)){
					$texto.="<option value='$id' ";
					if($id_item==$id){
						$texto.="selected";
						$des_item=$des;
						$dia_ant=$registro["dia_ant"];
						$sol_jus=$registro["sol_jus"];
						if($ced==$ced_res){
							$responsable_seleccion=1;
						}
					}
					$texto.=">$des</option>";
				}
				$i=$i+1;
			}
		}
		else{
			$texto.= "
				<select disabled='disabled' name='cboitem' id='cboitem'>";		
			$texto.= "<option value=''>No hay Items...</option>";
		}
			
		$texto.="</select> ";
		if($tip=='9'){
			$mensaje="¿Desea eliminar este ITEM?";
			$texto.="
				<button type='button' class='bot_for' id='btnmantenimiento' onclick='abrir_enlace(&quot;$pag_cre_item&quot;)'><i class='fa fa-plus fa-fw'></i> Crear</button>
				<button type='button' class='bot_for' id='btnmantenimiento' onclick='editar_item(&quot;$pag_edi_item&quot;)'><i class='fa fa-edit fa-fw'></i> Editar</button>
				<button type='button' class='bot_for' id='btnmantenimiento' onclick='editar_item(&quot;$pag_dis&quot;)'><i class='fa fa-edit fa-fw'></i> Disponibilidad</button>
				<button type='button' class='bot_for' id='btnmantenimiento' onclick='editar_item(&quot;$pag_eli_item&quot;,&quot;$mensaje&quot;)'><i class='fa fa-trash-alt fa-fw'></i> Eliminar</button>
				";
		}else{
			if($responsable_seleccion==1){
				$texto.="
				<button type='button' class='bot_for' id='btnmantenimiento' onclick='editar_item(&quot;$pag_dis&quot;)'><i class='fa fa-edit fa-fw'></i> Disponibilidad</button>";
			}
		}
		$texto.="<button type='button' class='bot_for' id='btnmantenimiento' onclick='abrir_enlace(&quot;$pag_lis&quot;)'><i class='fa fa-chart-line fa-fw'></i> Listados</button></button>";
		$texto.="
			</div>
			<div id='mes' style='width: 13%;display: inline-block;'>".$enlace_ant." ".strtoupper($obj_fun->mes_texto($mes_act))." ".$enlace_sig."</div>
		</div>
		<input name='txtced' type='hidden' value='$ced'/>
		<input name='txthoy' type='hidden' value='$fec'/>
		<input name='txtgru' type='hidden' value='$id_item'/>
		<input name='txtasi' type='hidden' value='$asi'/>
		<div id='calendario'>
			<ul id='titulos_reservas'>";
			foreach ($mat_dia as $d) {
				$texto .= "<li>$d</li>";
			}
		$texto .= "
			</ul>";

		$fec_ini=date("Y-m-d",strtotime($ano."-".$mes_act."-01"));
		$dia_sem=date("w",strtotime($fec_ini));
		
		$n_dias=$dia_sem;
		$fec=date('Y-m-d',strtotime("$fec_ini -$n_dias days"));
	
		$fec_fin=date("Y-m-d",strtotime($ano."-".$mes_act."-".$obj_fun->ultimo_dia($mes_act, $ano)));
		$col=0;

		$mat_dia="";
		$mat_dia=array();
		$mat_min="";
		$mat_min=array();
		for($i=0;$i<=6;$i++){
			$mat_dia[$i]="0";
			$min_dis=0;
			$obj_bd->bd_consultar("SELECT * FROM m44t WHERE (id_item='$id_item') and (dia='$i')");
			if ($obj_bd->numregistros > 0){	
				$mat_dia[$i]="1";
				$j=0;
				while($j<$obj_bd->numregistros){
					$registro = $obj_bd->bd_extraer();
					$hor_ini=date("H:i",strtotime($registro['hor_ini']));
					$hor_fin=date("H:i",strtotime($registro['hor_fin']));
					$min_dis+=$obj_fun->minutos_transcurridos($hor_ini,$hor_fin);
					$j++;
				}	
			}
			$mat_min[$i]=$min_dis;
		}
		$mat_fec="";
		$mat_tra="";
		$mat_tra=array();
		$obj_bd = new data ();
		$obj_bd1 = new data ();
		$obj_bd->bd_consultar("SELECT fec_res FROM v43t WHERE (id_item='$id_item') and ((fec_res>='$fec_ini') and (fec_res<='$fec_fin')) GROUP BY fec_res order by fec_res");
		if ($obj_bd->numregistros > 0){		
			$i=0;
			while ($i<$obj_bd->numregistros){
				$registro = $obj_bd->bd_extraer();		  
				$fec2=$registro[0];
				$min_tra=0;

				$obj_bd1->bd_consultar("SELECT * FROM v43t WHERE (id_item='$id_item') and (fec_res='$fec2')");
				if ($obj_bd1->numregistros > 0){		
					$j=0;
					while ($j<$obj_bd1->numregistros){
						$registro1 = $obj_bd1->bd_extraer();
						$hor_ini=date("H:i",strtotime($registro1['hor_ini_res']));
						$hor_fin=date("H:i",strtotime($registro1['hor_fin_res']));
						$min_tra += $obj_fun->minutos_transcurridos($hor_ini,$hor_fin);
						
						$j++;
					}
				}
				$mat_tra[$fec2]=$min_tra;
				$i++;
			}
		}
		$i=0;
		while ($fec<=$fec_fin){
			$dia=date("d",strtotime($fec));
			$dia_sem=date("w",strtotime($fec));
			
			if($col==0){
				$texto.="<ul id='dias_reserva'>";
			}

			$clase="dia_normal";
			$dia_mostrar=$dia;
			if($fec<$fec_ini){
				$clase="dia_desactivado";
				$dia_mostrar="";
			}else{
				if($fec==$fec_act){
					$clase="dia_hoy";
				}
			}
			$fec_ant=date('Y-m-d',strtotime("$fec -$dia_ant days"));
			$texto.="<li class='$clase'>".$dia_mostrar."<br>";

			$fec3=date("d",strtotime($fec))." - ";
			$fec3.=strtoupper(substr($obj_fun->mes_texto(date("m",strtotime($fec))),0,3))." - ";
			$fec3.=date("Y",strtotime($fec));
			if($fec>=$fec_act){
				if($clase!="dia_desactivado"){
					if(($mat_dia[$dia_sem]==1)&&(($mat_min[$dia_sem]-$mat_tra[$fec])>0)&&($fec_act<=$fec_ant)){
						$texto.="<a href='#' onclick='crear_reserva_calendario(&quot;$id_item&quot;,&quot;$des_item&quot;,&quot;".$mat_min[$dia_sem]."&quot;,&quot;$fec&quot;,&quot;$fec3&quot;,&quot;$mes_act&quot;,&quot;$pag_act&quot;,&quot;$sol_jus&quot;)' title='Agregar una reserva el ".$fec."' class='add agregar_evento' rel='".$fec."'>&nbsp;</a>";
					}
				}
			}
			if($mat_tra[$fec]>0){
				$texto.="<div style='border:0.1em solid #000000; width: 100%; height: 30%;' title='Click para ver las reservas' onclick='mostrar_reserva_calendario(&quot;$id_item&quot;,&quot;$des_item&quot;,&quot;$fec&quot;,&quot;$fec3&quot;,&quot;$ced&quot;,&quot;$mes_act&quot;,&quot;$pag_act&quot;,&quot;$responsable&quot;)'>";
				$por=$obj_fun->redondear($mat_tra[$fec]/$mat_min[$dia_sem]*100,0);
				if($por<=25){
					$col_fon="#b1fef7";
				}else{
					if($por<=50){
						$col_fon="#adfd9f";
					}else{
						if($por<=75){
							$col_fon="#fefc9e";
						}else{
							if($por<=99){
								$col_fon="#f8a34e";
							}else{
								$col_fon="#ff4646";
							}
						}
					}
				}
				$texto.="<div style='width: ".$por."%; height: 100%; background:".$col_fon."; text-align:center; font-size: 0.7em;'>$por %
						 </div>";
				
				$texto.="</div>";
			}
			$texto.="</li>";
			$col++;
			
			
			if($dia_sem==6){
				$texto.="</ul>";
				$col=0;
			}else{
				if($fec==$fec_fin){
					if($dia_sem>0){
						for($i=$dia_sem;$i<=5;$i++){
							$fec=date('Y-m-d',strtotime("$fec +1 days"));
							$dia=date("d",strtotime($fec));
							$texto.="<li class='dia_desactivado'></li>";
						}
						$texto.="</ul>";
					}
				}
			}
			$fec=date('Y-m-d',strtotime("$fec +1 days"));
		}
		$texto .= "
		</div>
		";
		
			
		return $texto;
	}

	function administracion_solicitudes_reservas_items_crear()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();
		
		$pag=$obj_fun->encrypt("administracion_solicitudes_reservas_items_crear_guardar");
		$pag2=$obj_fun->encrypt("administracion_solicitudes_reservas");
		$texto="
		<form action='page.php?p=$pag' method='post' name='frm_citar' id='frm_citar'>
			<div id='encabezado'><h2>Crear Items de Reserva $ano</h2></div>
			<div id='formulario' style='width: 100%; display:inline-block;'>
				<input type='hidden' id='txtnue' name='txtnue' value='1'>
				<input type='hidden' id='txtid' name='txtid' value=''>
				<ul>
					<li>
						<label for='txtdes'>Descripción:</label>
						<input type='text' id='txtdes' name='txtdes' title='Descripción del Item' placeholder='Auditorio, Cancha, Sala de Informática, Bus, Video Beam, etc' maxlength='255' required/>
					</li>
					<li>
						<label for='cbotip_res'>Tipo de Responsable:</label>
						<select name='cbotip_res' id='cbotip_res' title='Tipo de Responsable' onChange='cargaResponsable(this.id)' required>
							  <option value='0'>Personal Administrativo</option>
							  <option value='1'>Personal Pedagógico</option>
						</select>	  
					</li>						
					<li>
						<label for='cboced_res'>Nombre del Responsable:</label>
						<select name='cboced_res' id='cboced_res' required>
							  <option value=''>Seleccione un responsable...</option>";
					$obj_bd2 = new data ();
					$obj_bd2->bd_consultar("SELECT ced_pro, ape_pro, nom_pro FROM m09t order by ape_pro, nom_pro");				
					if ($obj_bd2->numregistros > 0){		
						$i=1;
						while ($i<=$obj_bd2->numregistros){
							$registro2 = $obj_bd2->bd_extraer();		  
							$ced_pro=$registro2["ced_pro"];
							$ape_pro=($registro2["ape_pro"]);
							$nom_pro=($registro2["nom_pro"]);
							$nom = $ape_pro." ".$nom_pro;
							$texto.="<option value='$ced_pro'>$nom</option>";
							$i=$i+1;
						}
					}
					$texto.="</select>
					</li>
					<li>
						<label for='chkres_per'>Reserva desde Plataforma:</label>
						<input type='checkbox' id='chkres_per' name='chkres_per' value='1'><label for='chkres_per' id='lblchkres_per' title='Active esta casilla para permitir al personal hacer reservas desde la plataforma'><span></span></label>
					</li>
					<li>
						<label for='txtdia_ant'>Dias de Anticipación:</label>
						<input type='number' id='txtdia_ant' name='txtdia_ant' title='¿Con cuántos días de anticipación se debe hacer la reserva?' onKeyDown='return solo_numeros(event);'/>
					</li>
					<li>
						<label for='chksol_jus'>Solicitar Justificación:</label>
						<input type='checkbox' id='chksol_jus' name='chksol_jus' value='1'><label for='chksol_jus' id='lblchksol_jus' title='Active esta casilla para exigir una justificación de la solicitud'><span></span></label>
					</li>
					<li><br></li>
					<li>
						<button type='button' class='bot_for' id='btnenviar' name='btnenviar' onclick='abrir_enlace(&quot;$pag2&quot;)'><i class='fas fa-sign-out-alt'></i>  Salir</button>
						<button type='submit' id='btnenviar' name='btnenviar' class='bot_for'><i class='fas fa-save'></i>  Guardar</button>
					</li> 
					
				</ul>
			</div>
		</form>	
		";
		return $texto;	
	}

	function administracion_solicitudes_reservas_items_crear_guardar()
	{	
		@session_start();
		$ced =$_SESSION['ced_pro'];
		$cor_pro =$_SESSION['cor_pro'];
		$ape_pro = $_SESSION['ape_pro'];
		$nom_pro = $_SESSION['nom_pro'];
		$nom_sol = $nom_pro." ".$ape_pro;

		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$categoria=$_SESSION['categoria'];
		$car=$_SESSION['cargo'];

		$obj_fun= new functions();

		$id 		=trim($_POST['txtid']);
		$des 		=trim($_POST['txtdes']);
		$tip_res 	=trim($_POST['cbotip_res']);
		$ced_res 	=trim($_POST['cboced_res']);
		$dia_ant 	=trim($_POST['txtdia_ant']);
		$sol_jus 	=trim($_POST['chksol_jus']);
		$res_per 	=trim($_POST['chkres_per']);

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		
		$obj_bd->bd_consultar("Select id from m43t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$condicion="id='$id'";
			$valores="des = '$des', tip_res = '$tip_res', ced_res = '$ced_res', dia_ant = '$dia_ant', sol_jus = '$sol_jus', res_per = '$res_per'";
			$obj_bd->bd_modificar_cond("m43t",$valores,$condicion);
			
		}else{
			date_default_timezone_set("America/Bogota");
			$hor_sol=date('H:i', time());
			$fec_sol=date('Y-m-d', time());
			$hor_apr=date('H:i', time());
			$fec_apr=date('Y-m-d', time());	

			$campos="des, tip_res, ced_res, dia_ant, sol_jus, res_per";
			$valores="'$des', '$tip_res', '$ced_res', '$dia_ant', '$sol_jus', '$res_per'";
			$obj_bd->bd_insertar("m43t",$campos,$valores);
			
		}
		$obj_fun= new functions();
		$texto='ITEM. \\n \\n Se ha guardado con éxito';
		print "<script>alert('".$texto."')</script>";
		$pag='administracion_solicitudes_reservas';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	
	}

	function administracion_solicitudes_reservas_items_editar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();

		$pag=$obj_fun->encrypt("administracion_solicitudes_reservas_items_crear_guardar");
		$pag2=$obj_fun->encrypt("administracion_solicitudes_reservas");

		$var_cp=explode(";",$_REQUEST['cp']);

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from m43t where (id='{$var_cp[0]}')");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$id = $registro['id'];
		}
		$texto="
		<form action='page.php?p=$pag' method='post' name='frm_citar' id='frm_citar'>
			<div id='encabezado'><h2>Editar Item de Reserva $ano  ".$var_cp[0]."</h2></div>
			<div id='formulario' style='width: 100%; display:inline-block;'>
				<input type='hidden' id='txtnue' name='txtnue' value='1'>
				<input type='hidden' id='txtid' name='txtid' value='$id'>
				<ul>
					<li>
						<label for='txtdes'>Descripción:</label>
						<input type='text' id='txtdes' name='txtdes' value='{$registro['des']}' title='Descripción del Item' placeholder='Auditorio, Cancha, Sala de Informática, Bus, Video Beam, etc' maxlength='255' required/>
					</li>
					<li>
						<label for='cbotip_res'>Tipo de Responsable:</label>
						<select name='cbotip_res' id='cbotip_res' title='Tipo de Responsable' onChange='cargaResponsable(this.id)' required>
							  <option value='0' ";if($registro['tip_res']=='0'){$texto.=" selected";}$texto.=">Personal Administrativo</option>
							  <option value='1' ";if($registro['tip_res']=='1'){$texto.=" selected";}$texto.=">Personal Pedagógico</option>
						</select>	  
					</li>						
					<li>
						<label for='cboced_res'>Nombre del Responsable:</label>
						<select name='cboced_res' id='cboced_res' required>
							  <option value=''>Seleccione un responsable...</option>";
					$obj_bd2 = new data ();
					if($registro['tip_res']=='0'){
						$obj_bd2->bd_consultar("SELECT ced_pro, ape_pro, nom_pro FROM m09t order by ape_pro, nom_pro");				
					}else{
						$obj_bd2->bd_consultar("SELECT ced_pro, ape_pro, nom_pro FROM m02t order by ape_pro, nom_pro");										
					}
					if ($obj_bd2->numregistros > 0){		
						$i=1;
						while ($i<=$obj_bd2->numregistros){
							$registro2 = $obj_bd2->bd_extraer();		  
							$ced_pro=$registro2["ced_pro"];
							$ape_pro=($registro2["ape_pro"]);
							$nom_pro=($registro2["nom_pro"]);
							$nom = $ape_pro." ".$nom_pro;
							$texto.="<option value='$ced_pro' ";if($registro['ced_res']==$ced_pro){$texto.=" selected";}$texto.=">$nom</option>";
							$i=$i+1;
						}
					}
					$texto.="</select>
					</li>
					<li>
						<label for='chkres_per'>Reserva desde Plataforma:</label>
						<input type='checkbox' id='chkres_per' name='chkres_per' value='1'";if($registro['res_per']=="1"){$texto.=" checked";}$texto.="><label for='chkres_per' id='lblchkres_per' title='Active esta casilla para permitir al personal hacer reservas desde la plataforma'><span></span></label>
					</li>
					<li>
						<label for='txtdia_ant'>Dias de Anticipación:</label>
						<input type='number' id='txtdia_ant' name='txtdia_ant' value='{$registro['dia_ant']}' title='¿Con cuántos días de anticipación se debe hacer la reserva?' onKeyDown='return solo_numeros(event);'/>
					</li>
					<li>
						<label for='chksol_jus'>Solicitar Justificación:</label>
						<input type='checkbox' id='chksol_jus' name='chksol_jus' value='1'";if($registro['sol_jus']=="1"){$texto.=" checked";}$texto.="><label for='chksol_jus' id='lblchksol_jus' title='Active esta casilla para exigir una justificación de la solicitud'><span></span></label>
					</li>
					
					<li><br></li>
					<li>
						<button type='button' class='bot_for' id='btnenviar' name='btnenviar' onclick='abrir_enlace(&quot;$pag2&quot;)'><i class='fas fa-sign-out-alt'></i>  Salir</button>
						<button type='submit' id='btnenviar' name='btnenviar' class='bot_for'><i class='fas fa-save'></i>  Guardar</button>
					</li> 
				</ul>
			</div>
		</form>	
		";
		return $texto;	
	}

	function administracion_solicitudes_reservas_items_eliminar()
	{	
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		@session_start();
		$ced =$_SESSION['ced_pro'];
		$cor_pro =$_SESSION['cor_pro'];
		$ape_pro = $_SESSION['ape_pro'];
		$nom_pro = $_SESSION['nom_pro'];
		$nom_sol = $nom_pro." ".$ape_pro;

		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$categoria=$_SESSION['categoria'];
		$car=$_SESSION['cargo'];

		$obj_fun= new functions();

		$var_cp=explode(";",$_REQUEST['cp']);
		
		$obj_bd = new data();		
		$obj_bd->bd_consultar("Select id_item from v43t where (id_item='".$var_cp[0]."') and (fec_res>='$fec')");
		if ($obj_bd->numregistros > 0)
		{
			$texto='ADVERTENCIA!. \\n \\n Hay reservas pendientes para este item, no se puede eliminar.';
		}else{
			$obj_bd1 = new data();
			$obj_bd1->bd_base_gen();
			$condicion="id='".$var_cp[0]."'";
			$obj_bd1->bd_eliminar_cond("m43t",$condicion);			

			$texto='ITEM.\\n \\n Se ha ELIMINADO con éxito';
			
		}
		print "<script>alert('".$texto."')</script>";
		$pag='administracion_solicitudes_reservas';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	
	}

	function administracion_solicitudes_reservas_items_disponibilidad_editar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();

		$cp=$_REQUEST['cp'];
		$var_cp=explode(";",$_REQUEST['cp']);

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from m43t where (id='{$var_cp[0]}')");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$id = $registro['id'];
			$des = $registro['des'];
		}
		
		$pag=$obj_fun->encrypt("administracion_solicitudes_reservas_items_disponibilidad_editar_guardar");
		$pag2=$obj_fun->encrypt("administracion_solicitudes_reservas");
		$texto="
		<form action='page.php?p=$pag' method='post' name='frm_citar' id='frm_citar'>
			<div id='encabezado'><h2>Disponibilidad de Reserva $ano : ".$des."</h2></div>
			<div style='width: 100%; margin:0 auto; background:#ffffff; color:#000;font-size:10px;'>
				<input type='hidden' id='txtid' name='txtid' value='$id'>
				<ul>
					<li>
						<ul style='border:0.1em solid #000000;'>
							<li style='display: block; background: #008FD5; width: 100%;text-align: center; font-size:1.3em;'>
								DISPONIBILIDAD
							</li>";

		$mat_dia=array('Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado');
		$mat_dia2=array('dom','lun','mar','mie','jue','vie','sab');
		$mat_dia3=array(0,1,2,3,4,5,6);				
		for($i=0;$i<count($mat_dia);$i++){
			$chequeado="";
			$obj_bd->bd_consultar("Select * from m44t where (id_item='{$var_cp[0]}') and (dia='$i')");
			if ($obj_bd->numregistros > 0)
			{
				$chequeado=" checked";
			}
			$link_dia=$mat_dia3[$i];
			$texto.="		<li style='display: inline-block; background: #C1EBFF; width: 14%;text-align: center; font-size:1.3em;'>
								<div style='width=55%; display:inline-block;'>".$mat_dia[$i]."</div>
								<div style='width=20%; display:inline-block;'><input type='checkbox' id='chkinc_".$mat_dia3[$i]."' name='chkinc_".$mat_dia3[$i]."' value='1' style='width=100%; background: #C1EBFF;' title='Active esta casilla para incluir el día' onChange='incluir_dia_reservas(this.id,&quot;$link_dia&quot;)' ".$chequeado."><label for='chkinc_".$mat_dia3[$i]."' id='lblchkinc_".$mat_dia3[$i]."' title='Active esta casilla para incluir el día'><span></span></label></div>
							</li>";
		}
		$texto.="		</ul>";

		for($i=0;$i<count($mat_dia);$i++){
			$visibilidad="hidden";
			$link_dia=$mat_dia3[$i];
			$obj_bd->bd_consultar("Select * from m44t where (id_item='{$var_cp[0]}') and (dia='$i')");
			if ($obj_bd->numregistros == 0)
			{
				
				$j=0;
				$texto.="<ul id='ul_".$mat_dia3[$i]."' style='border:0.1em solid #000000; padding: 3px; width: 14%; display:inline-block; vertical-align: top; visibility:".$visibilidad.";'>
							<li id='li_".$mat_dia3[$i]."' style='width=100%'>
								<ul id='li_".$mat_dia3[$i]."_ul_".$j."' style='width=100%' >
									<li style='display: inline-block; background: #C1EBFF; width: 47.5%;'>
										<input type='time' id='txthor_ini_".$mat_dia3[$i]."_".$j."' name='txthor_ini_".$mat_dia3[$i]."_".$j."' title='Hora Inicial' style='width: 100%; font-size: 10px;' onBlur='verificar_hora_ini(&quot;$link_dia&quot;,&quot;$j&quot;)' required/>
									</li>
									<li style='display: inline-block; background: #C1EBFF; width: 47.5%;'>
										<input type='time' id='txthor_fin_".$mat_dia3[$i]."_".$j."' name='txthor_fin_".$mat_dia3[$i]."_".$j."' title='Hora Final' style='width: 100%; font-size: 10px;' onBlur='verificar_hora_fin(&quot;$link_dia&quot;,&quot;$j&quot;)' required/>
									</li>
								</ul>	
							</li>
							<li><br></li>
							<li>
								<button type='button' class='bot_for' name = 'agregar' onclick='hora_reserva_crear(&quot;$link_dia&quot;)'><i class='fa fa-plus fa-fw'></i> Agregar</button>
								<input id='txtcon".$mat_dia3[$i]."' name='txtcon".$mat_dia3[$i]."' type='hidden' value='1'/>
							</li>
						</ul>";
			}else{
				$visibilidad="visible";
				$texto.="<ul id='ul_".$mat_dia3[$i]."' style='border:0.1em solid #000000; padding: 3px; width: 14%; display:inline-block; vertical-align: top; visibility:".$visibilidad.";'>
							<li id='li_".$mat_dia3[$i]."' style='width=100%'>";
				$j=0;
				while($j<$obj_bd->numregistros){
					$registro=$obj_bd->bd_extraer();
					$hor_ini=date("H:i", strtotime($registro['hor_ini']));
					$hor_fin=date("H:i", strtotime($registro['hor_fin']));
					$texto.="	<ul id='li_".$mat_dia3[$i]."_ul_".$j."' style='width=100%' >
									<li style='display: inline-block; background: #C1EBFF; width: 47.5%;'>
										<input type='time' id='txthor_ini_".$mat_dia3[$i]."_".$j."' name='txthor_ini_".$mat_dia3[$i]."_".$j."' value='".$hor_ini."' title='Hora Inicial' style='width: 100%; font-size: 10px;' onBlur='verificar_hora_ini(&quot;$link_dia&quot;,&quot;$j&quot;)' required/>
									</li>
									<li style='display: inline-block; background: #C1EBFF; width: 47.5%;'>
										<input type='time' id='txthor_fin_".$mat_dia3[$i]."_".$j."' name='txthor_fin_".$mat_dia3[$i]."_".$j."' value='".$hor_fin."' title='Hora Final' style='width: 100%; font-size: 10px;' onBlur='verificar_hora_fin(&quot;$link_dia&quot;,&quot;$j&quot;)' required/>
									</li>
								</ul>";
					$j++;
				}		
				$texto.="	</li>
							<li><br></li>
							<li>
								<button type='button' class='bot_for' name = 'agregar' onclick='hora_reserva_crear(&quot;$link_dia&quot;)'><i class='fa fa-plus fa-fw'></i> Agregar</button>
								<input id='txtcon".$mat_dia3[$i]."' name='txtcon".$mat_dia3[$i]."' type='hidden' value='$j'/>
							</li>
						</ul>";
			}
		}
		$texto.="	</li> 
					<li><br></li>
					<li>
						<button type='button' class='bot_for' id='btnsalir' name='btnsalir' onclick='abrir_enlace(&quot;$pag2&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fas fa-sign-out-alt'></i>  Salir</button>
						<button type='button' id='btnenviar' name='btnenviar' class='bot_for' onclick='guardar_disponibilidad(this.form,this.id)'><i class='fas fa-save'></i>  Guardar</button>
					</li> 
				</ul>
			</div>
		</form>	
		";
		return $texto;	
	}

	function administracion_solicitudes_reservas_items_disponibilidad_editar_guardar()
	{	
		@session_start();
		$ced =$_SESSION['ced_pro'];
		$cor_pro =$_SESSION['cor_pro'];
		$ape_pro = $_SESSION['ape_pro'];
		$nom_pro = $_SESSION['nom_pro'];
		$nom_sol = $nom_pro." ".$ape_pro;

		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$categoria=$_SESSION['categoria'];
		$car=$_SESSION['cargo'];

		$obj_fun= new functions();

		$id 		=trim($_POST['txtid']);
		
		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		
		$condicion="id_item='$id'";
		$obj_bd->bd_eliminar_cond("m44t",$condicion);

		for($i=0;$i<=6;$i++){
			if($_POST['chkinc_'.$i]=="1"){
				$num=$_POST['txtcon'.$i];
				for($j=0;$j<$num;$j++){
					if($_POST['txthor_ini_'.$i.'_'.$j]!=""){
						$campos="id_item, dia, hor_ini, hor_fin";
						$valores="'$id', '$i', '{$_POST['txthor_ini_'.$i.'_'.$j]}','{$_POST['txthor_fin_'.$i.'_'.$j]}'";
						$obj_bd->bd_insertar("m44t",$campos,$valores);
					}
				}
			}
		}

		$obj_fun= new functions();
		$texto='DISPONIBILIDAD. \\n \\n Se ha guardado con éxito';
		print "<script>alert('".$texto."')</script>";
		$pag='administracion_solicitudes_reservas';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."&cp=$id'</script>";
	}

	function administracion_solicitudes_reservas_listados(){
		@session_start();
		$ced =$_SESSION['ced_pro'];
		$tip =$_SESSION['tip'];

		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());

		$obj_fun = new functions();

		$pag1=$obj_fun->encrypt('administracion_solicitudes_reservas_listados_buscar');
		$pag2=$obj_fun->encrypt('administracion_solicitudes_reservas_listados_estadistico');
		
		$texto.="<div id='encabezado'><h2>LISTADOS Y ESTADÍSTICOS DE RESERVAS</h2></div>";
		$texto.="<div id='formulario'>
						<ul>";   	
		$texto.="			<li style='width:100%; border:0.1em solid #bebebe; border-radius: 5px; padding: 5px;'>
								<div style='width:10%; display:inline-block; text-align: right;'><p style='font-size: 1.3em;'>Desde</p></div>
								<div style='width:20%; display:inline-block;'><input type='date' id='txtdesde' name='txtdesde' value='$fec' style='width:100%;'></div>
								<div style='width:10%; display:inline-block; text-align: right;'><p style='font-size: 1.3em;'>Hasta</p></div>
								<div style='width:20%; display:inline-block;'><input type='date' id='txthasta' name='txthasta' value='$fec' style='width:100%;'></div>
							</li>
							<li style='width:100%; border:0.1em solid #bebebe; border-radius: 5px; padding: 5px;'>	
								<div style='width:10%; display:inline-block; text-align: right;'><p style='font-size: 1.3em;'>Item de Reserva</p></div>
								<div style='width:50%; display:inline-block;'>
									<select name='txtdep' id='txtdep' style='width:100%;'>
								  		<option value=''>Todos ...</option>";
						$obj_bd2 = new data ();
						$obj_bd2->bd_base_gen();
						$obj_bd2->bd_consultar("SELECT id, des FROM m43t order by des");				
						if ($obj_bd2->numregistros > 0){		
							$i=1;
							while ($i<=$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();
								$id=$registro2["id"];		  
								$des=$registro2["des"];
								$texto.="<option value='$id'>$des</option>";
								$i=$i+1;
							}
						}
						$texto.="	</select>
								</div>
							</li>
							<li style='width:100%; border:0.1em solid #bebebe; border-radius: 5px; padding: 5px;'>
								<div style='width:30%; display:inline-block; text-align: center;'><a href='#' onclick='abrir_enlace_reservas(&quot;$pag1&quot;)'><img src='img/vista.png' width='35' height='35' title='Informe'> </a></div>";
		if($tip=='9'){
			$texto.="			<div style='width:30%; display:inline-block; text-align: center;'><a href='#' onclick='abrir_enlace_reservas(&quot;$pag2&quot;)'><img src='img/estadistico.png' width='35' height='35' title='Estadístico'> </a></div>";
		}
		$texto.="			</li>
	   						<li><br></li>";
	   	$texto.="		</ul>
			    </div>";
		return $texto;
	}

	function administracion_solicitudes_reservas_listados_buscar()
	{
		$var_cp=explode(';',$_REQUEST['cp']);
		$texto= "<script>window.location='pdf/inf_sol_res.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function administracion_solicitudes_reservas_listados_estadistico()
	{
		$texto= "<script>window.location='pdf/inf_sol_res_est.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}
}
?>