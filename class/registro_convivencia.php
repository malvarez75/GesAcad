<?php
class registro_convivencia extends sources
{		
	function convivencia_registrar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$cedula=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$per_act=$this->buscar_periodo();
		
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('ingresar_observacion');
		$pag2=$obj_fun->encrypt('condensado_valoraciones');
		$pag3=$obj_fun->encrypt('condensado_felicitaciones');
		$pag4=$obj_fun->encrypt('observaciones_generales');
		$pag5=$obj_fun->encrypt('condensado_generales');
		$pag6=$obj_fun->encrypt('convivencia_individual');
		
		$texto="<div id='encabezado'><h2>Portal de convivencia $ano</h2></div>
				<div id='formulario'>
				<form name='frmgru_asi' action='' method='post' enctype='multipart/form-data'>
				  <input name='txtdoc_uid' type='hidden' value='$cedula'/>
				  <input name='txtcon' type='hidden' value='0'/>
				  
				  <ul>
					  <li>
						  <label for='cboperiodo'>Período:</label>
						  <select name='cboperiodo' id='cboperiodo'>";
								for($i=1;$i<=$per_act;$i++)
								{
									$texto.="<option value='".$i."'";if($i==$per_act){$texto.=" selected";}$texto.=">".$i."° período</option>";	
								}
							$texto.="
							</select>						
						</li>
					  <li>
						  <label for='cbogrupos'>Grupo:</label>";
						$obj_bd = new data ();
						$obj_bd->bd_consultar("SELECT * FROM m03t order by niv, gru");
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
						<li><br></li>
						<li><h2><a href='#' onclick='javascript:validar_digitar(&quot;$pag&quot;)'>&raquo; Digitar observaci&oacute;n Individual</a></h2>
						</li>
						<li><br></li>
						<li><h2><a href='#' onclick='javascript:validar_digitar(&quot;$pag4&quot;)'>&raquo; Digitar observaci&oacute;n general</a></h2>
						</li>
						<li><br></li>
						<li><h2><a href='#' onclick='javascript:condensado_valoraciones(&quot;$pag6&quot;)'>&raquo; Informe Individual de Convivencia</a></h2>
						</li>
						<li><br></li>
						<li><h2><a href='#' onclick='javascript:condensado_valoraciones(&quot;$pag2&quot;)'>&raquo; Ver Faltas por Grupo</a></h2>
						</li>
						<li><br></li>
						<li><h2><a href='#' onclick='javascript:condensado_valoraciones(&quot;$pag3&quot;)'>&raquo; Ver Felicitaciones por Grupo</a></h2>
						</li>				   
						<li><br></li>
						<li><h2><a href='#' onclick='javascript:condensado_valoraciones(&quot;$pag5&quot;)'>&raquo; Ver observaciones generales por Grupo</a></h2>
						</li>				   
						</ul>
				   </form>";
		return $texto;			   
	}

	function ingresar_observacion()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$per_act=$this->buscar_periodo();
		$per=$_REQUEST['per'];
		$gra=$_REQUEST['g'];
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('convivencia_registrar');

		$texto="<div id='encabezado'><h2>Ingreso de Observaciones de Convivencia $ano</h2></div>
				<div id='formulario'>
					<form name='frming_obs' action='' method='post' enctype='multipart/form-data'>
						<input name='txtper' type='hidden' value='$per'/>
						<input name='txtfec' type='hidden' value='$fec'/>
						<ul>
							<li>
								<label for='txtper2'>Período</label>
								<input type='text' id='txtper2' value='$per' name='txtper2' required disabled='disabled'/>
							</li>
							<li>
								<label for='txtgru2'>Grupo</label>
								<input type='text' id='txtgru2' value='$gra' name='txtgru2' required disabled='disabled'/>
							</li>
							<li>
								<button type='button' class='bot_for' onclick='javascript:volver_seleccionar_grupo(&quot;$pag&quot;)'>Regresar</button>
							</li>		
						</ul>
					</form>
				</div>			
				<div id='encabezado'><h2>Estudiantes</h2></div>
				<div id='listado'>
					<ul>
						<li>
							 <div id='col1' style='width:20%; background:#707070;'><h3>Código</h3></div>
							 <div id='col2' style='width:70%; background:#707070;'><h3>Apellidos y Nombres</h3></div>
						</li>
					";
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('ingresar_observacion_estudiante');
					
		$obj_bd = new data ();
		$obj_bd->bd_consultar("Select * from m10t where (gru='$gra') and (mat='1') and (can='') order by ape_est");
		if ($obj_bd->numregistros > 0)
		{		
			$i=1;
			$llenar=0;
			
			while ($i<=$obj_bd->numregistros)
			{
				if($llenar==0)
				{
					$color_fondo="#FFFFFF";
					$llenar=1;
				}
				else
				{
					$color_fondo="#A4FFD1";
					$llenar=0;
				}
				$registro = $obj_bd->bd_extraer();		  
				$cod_est=$registro["cod_est"];
				$ape_est=$registro["ape_est"];
				$nom_est=$registro["nom_est"];
				$texto.="<li><div "; 
							$obj_bd2 = new data ();
							$obj_bd2->bd_consultar("Select * from v08t where (cod_est='$cod_est') and (per='$per')");
							if ($obj_bd2->numregistros > 0)
							{		
							 	$texto.="id='fila_sel'";
							}
							else
							{
								$texto.="id='fila'";
							}
							$texto.="><a href='page.php?p=$pag&g=$gra&e=$cod_est&per=$per' title='Seleccione el estudiante para digitar observación'>
							<div id='col1' style='width:20%'>$cod_est</div>
							<div id='col2' style='width:50%'>$ape_est $nom_est</div>
							<div id='col3' style='width:20%'>";
				$texto.="	</a></div>
						</li>";
				$i=$i+1;
			}
			$i=$i-1;
		}
		$texto.="</ul>
				</div>
				<input name='txtcan' type='hidden' value='$i'/>";
		return $texto;
	}
	
    function ingresar_observacion_estudiante()
    { 	
		date_default_timezone_set("America/Bogota");
		$hoy=date('Y-m-d', time());
		  
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$tip_usu=$_SESSION['tip'];
		$cedula=$_SESSION['ced_pro'];
		$per_act=$this->buscar_periodo();
		$per=$_REQUEST['per'];
		$gra=$_REQUEST['g'];
		$cod_est=$_REQUEST['e'];
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('guardar_observacion');
		$pag2=$obj_fun->encrypt('ingresar_observacion');
		
		$obj_bd = new data ();
		$obj_bd->bd_consultar("Select * from m10t where (cod_est='$cod_est')");
		if ($obj_bd->numregistros > 0)
		{		
			$registro = $obj_bd->bd_extraer();
			$ape_est=$registro['ape_est'];
			$nom_est=$registro['nom_est'];
			$niv=$registro['niv'];
			$est=$cod_est." - ".$ape_est." ".$nom_est;
			$texto = "<div id='encabezado'><h2>Observaciones de Convivencia $ano</h2></div>
						<form name='frming_obs_est' action='page.php?p=$pag&f=$fec&g=$gra&e=$cod_est&per=$per' method='post' enctype='multipart/form-data'>
						<input name='txtgru' type='hidden' value='$gra'/>
						<input name='txtniv' type='hidden' value='$niv'/>
						<input name='txtper' type='hidden' value='$per'/>
						<input name='txtasi' type='hidden' value='$asi_uid'/>
						<div id='formulario'>
							<ul>
								<li>
									<label for='txtper2'>Período</label>
									<input type='text' id='txtper2' value='$per' name='txtper2' required disabled='disabled'/>
								</li>			
								<li>
									<label for='txtgru2'>Grupo</label>
									<input type='text' id='txtgru2' value='$gra' name='txtgru2' required disabled='disabled'/>
								</li>			
								<li>
									<label for='txtest2'>Estudiante</label>
									<input type='text' id='txtest2' value='$est' name='txtest2' required disabled='disabled'/>
								</li>
							</ul>
						</div>
						<fieldset id='fiel' style:'background=#fff'>
							";
						$obj_bd2 = new data ();
						$obj_bd2->bd_consultar("Select * from v08t where (cod_est='$cod_est') and (per='$per') order by fec");
						$i=1;
				
						while ($i<=$obj_bd2->numregistros)
						{	
							$registro2 = $obj_bd2->bd_extraer();
							$id=$registro2['id'];
							$cod_est=$registro2['cod_est'];
							$orden=$registro2['orden'];
							$det=$registro2['det'];
							$ced_mae=$registro2['ced_mae'];
							$fec=$registro2['fec'];
							$tip=$registro2['cla'];
							
							$obj_bd3 = new data ();
							$obj_bd3->bd_consultar("Select * from m02t where (ced_pro='$ced_mae')");
							if ($obj_bd3->numregistros > 0)
							{		
								$registro3 = $obj_bd3->bd_extraer();
								$ape_pro=$registro3['ape_pro'];
								$nom_pro=$registro3['nom_pro'];
							}
							//title='Al desactivar esta casilla no se incluirá el concepto'
							if((($ced_mae==$cedula)&&($_SESSION['eli_ano_con']=='1'))||($_SESSION['tip']=='1')){
								$texto.="<div>
										  <input type='hidden' name='txtid".$i."' id='txtid".$i."' value='".$id."'>
										  <input type='hidden' name='txtord".$i."' id='txtord".$i."' value='".$i."'>
										  <input type='hidden' name='txtced".$i."' id='txtced".$i."' value='".$cedula."'>

										  <input type='checkbox' name='chk".$i."' id='chk".$i."' value='1' title='Al desactivar esta casilla no se incluirá la observación' checked><label for='chk".$i."' id='lblchk".$i."' title='Al desactivar esta casilla no se incluirá la observación'><span></span></label>
										  <input type='date' style='width: 10%' name='txtfec".$i."' id='txtfec".$i."' value='".$fec."'";if($tip=="2"){$texto.=" style='background:#F9FE3D'";}$texto.=">
										  <select style='width: 10%' name='txttip".$i."' id='txttip".$i."'";if($tip=="2"){$texto.=" style='background:#F9FE3D'";}$texto.=">
											<option value='1'";if($tip=="1"){$texto.=" selected";}$texto.=">Falta</option>
											<option value='2'";if($tip=="2"){$texto.=" selected";}$texto.=">Felicitación</option>
											<option value='3'";if($tip=="3"){$texto.=" selected";}$texto.=">Otro</option>	
										  </select>
										  <textarea cols='50' rows='4' id='txtdes".$i."' name='txtdes".$i."' title='Digite la observación'";if($tip=="2"){$texto.=" style='background:#F9FE3D'";}$texto.=">$det</textarea>
										 </div>
										  ";
							}
							else
							{
								$texto.="<div>
										 <input type='hidden' name='chk".$i."' id='chk".$i."' value='1'>
										 <input type='hidden' name='txtid".$i."' id='txtid".$i."' value='".$id."'>
										 <input type='hidden' name='txtord".$i."' id='txtord".$i."' value='".$i."'>
										 <input type='hidden' name='txtfec".$i."' id='txtfec".$i."' value='".$fec."'>
										 <input type='hidden' name='txttip".$i."' id='txttip".$i."' value='".$tip."'>
										 <input type='hidden' name='txtced".$i."' id='txtced".$i."' value='".$ced_mae."'>
										 <input type='hidden' name='txtdes".$i."' id='txtdes".$i."' value='".$det."'>

										 <input type='checkbox' name='xchk".$i."' id='xchk".$i."' value='1' title='Al desactivar esta casilla no se incluirá la observación' disabled='disabled' checked><label for='xchk".$i."' id='lblxchk".$i."' title='Al desactivar esta casilla no se incluirá la observación'disabled='disabled' ><span></span></label>
										 <input type='text' style='width: 10%' name='xtxtfec".$i."' id='xtxtfec".$i."' value='".$fec."' maxlength='10' size='10' ";if($tip=="2"){$texto.=" style='background:#F9FE3D'";}$texto.=" disabled>
										  <select style='width: 10%' name='xtxttip' id='xtxttip'";if($tip=="2"){$texto.=" style='background:#F9FE3D'";}$texto.=" disabled>
											<option value='1'";if($tip=="1"){$texto.=" selected";}$texto.=">Falta</option>
											<option value='2'";if($tip=="2"){$texto.=" selected";}$texto.=">Felicitación</option>	
											<option value='3'";if($tip=="3"){$texto.=" selected";}$texto.=">Otro</option>
										  </select>
										  <textarea cols='50' rows='4' id='xtxtdes".$i."' name='xtxtdes".$i."' title='Digitada por $nom_pro $ape_pro'";if($tip=="2"){$texto.=" style='background:#F9FE3D'";}$texto.=" disabled>$det</textarea>

										 </div>
											";
								
							}
							$i+=1;
						}
						
						$i=$i-1;
					$texto.="	<input name='txtcon' type='hidden' value='".$i."'/>
								<input name='txtcedula' type='hidden' value='".$cedula."'/>
								<button type='button' class='bot_for' name = 'agregar' onclick='convivencia_crear(this, &quot;$hoy&quot;)'>Agregar Observación</button>
						</fieldset>
					";
					if(($per==$per_act)||($tip_usu=="1")){
						$texto.="<button type='submit' class='bot_for' name = 'submit'>Guardar</button>
								  <button type='button' class='bot_for' name = 'cancelar' onclick='javascript:volver_ingresar_observacion(&quot;$pag2&quot;)'>Cancelar</button>
								  ";
					}
					
			$texto.="</form>";
		}
		return $texto;
      }

	function guardar_observacion()
	{
		@session_start();
		$obj_fun= new functions();
		$cedula=$_SESSION['ced_pro'];
		$per_act=$this->buscar_periodo();
		$per=$_REQUEST['per'];
		$gra=$_REQUEST['g'];
		date_default_timezone_set("America/Bogota");
		$hor_cre=date('h:i', time());
		$fec_cre=date('Y-m-d', time());

		$cod_est=$_REQUEST['e'];		
		$con=$_POST['txtcon'];
		$niv=$_POST['txtniv'];

		$i=1;
		$j=1;
		while ($i<=$con)
		{	
			$chkdes=$_POST['chk'.$i];
			$id=$_POST['txtid'.$i];
			$orden=$_POST['txtord'.$i];
			$det=$_POST['txtdes'.$i];
			$ced=$_POST['txtced'.$i];
			$fec=$_POST['txtfec'.$i];
			$tip=$_POST['txttip'.$i];
			
			//print "Observación ".$i.", chkdes=".$chkdes." , Orden=".$orden.", Detalle=".$det.", Cedula=".$ced.", Id=".$id."<br>";
			
			if($chkdes=='1')
			{
				if($det!='')
				{
					if($id!=0)
					{
						$obj_bd1 = new data ();
						$condicion="(id='$id')";
						$valores="fec='$fec', cla='$tip', det='$det'";
						$obj_bd1->bd_modificar_cond('v08t',$valores,$condicion);
					}
					else
					{
						$obj_bd1 = new data ();
						$campos="fec, hor, ced_mae, cod_est, gru, per, orden, det, niv, cla, fec_cre, hor_cre";
						$valores="'$fec', '$hor', '$ced', '$cod_est', '$gra', '$per', '$j', '$det', '$niv', '$tip', '$fec_cre', '$hor_cre'";
						$obj_bd1->bd_insertar('v08t',$campos,$valores);

						if($obj_fun->decrypt($this->ssq)=="1"){
							if($_SESSION['not_con']=="1"){
								$cor_pad="";
								$cor_mad="";

								$obj_bd1->bd_consultar("Select m10t.cod_est, ape_est, nom_est, gru from (m10t) where (m10t.cod_est='$cod_est')");
								if ($obj_bd1->numregistros>0)
								{
									$registro1 = $obj_bd1->bd_extraer();
									$ape_est=$registro1['ape_est'];
									$nom_est=$registro1['nom_est'];
									$gru=$registro1['gru'];

									
									$obj_bd1->bd_consultar("Select m12t.cor from m12t where (m12t.cod_est='$cod_est')");
									if ($obj_bd1->numregistros>0)
									{
										$registro1 = $obj_bd1->bd_extraer();
										$cor_pad = $registro1[0];
									}
									$obj_bd1->bd_consultar("Select m13t.cor from m13t where (m13t.cod_est='$cod_est')");
									if ($obj_bd1->numregistros>0)
									{
										$registro1 = $obj_bd1->bd_extraer();
										$cor_mad = $registro1[0];
									}
								
									$pag=$obj_fun->encrypt("index");
									
									$mensaje = "<div style='vertical-align: middle;'>
													<div style='width:40%; display: inline-block;'>
														<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>
													</div>
													<div style='width:55%; font-size: 2em; font-bold: true; display: inline-block;'>
														REGISTRO DE CONVIVENCIA
													</div>
												</div>";
					
									$mensaje .= "Apreciado padre de familia o acudiente, se ha registrado la siguiente anotación de convivencia:<br><br>";
									$mensaje .= "<div><div style='width:20%; display: inline-block; background: #a6a6ff; border-radius:5px;'><b>ESTUDIANTE</b></div>";
									$mensaje .= "<div style='width:40%; display: inline-block;'>".$nom_est." ".$ape_est."</div>";
									$mensaje .= "<div style='width:20%; display: inline-block; background: #a6a6ff'; border-radius:5px;'><b>GRUPO</b></div>";
									$mensaje .= "<div style='width:15%; display: inline-block;'>".$gru."</div></div><br>";
									if($tip=='1'){
										$mensaje .= "<div><div style='width:20%; display: inline-block; background: #a6a6ff; border-radius:5px;'><b>COORDINADOR(A)</b></div>";
									}else{
										$mensaje .= "<div><div style='width:20%; display: inline-block; background: #a6a6ff; border-radius:5px;'><b>MAESTRO(A)</b></div>";										
									}
									$mensaje .= "<div style='width:75%; display: inline-block;'>".$_SESSION['nom_pro']." ".$_SESSION['ape_pro']."</div></div><br>";
									$mensaje .= "<div><div style='width:20%; display: inline-block; background: #a6a6ff'; border-radius:5px;'><b>CORREO</b></div>";
									$mensaje .= "<div style='width:75%; display: inline-block;'>".$_SESSION['cor_pro']."</div></div><br>";

									$mensaje .= "<div><div style='width:100%; display: block; background: #a6a6ff'; border-radius:5px;'><b>DESCRIPCIÓN</b></div>";
									$mensaje .= "<div style='width:20%; display: inline-block;'>";
									switch ($tip) {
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
									$mensaje .= " <img src='".$this->web_pag."/img/".$imagen."' width='25' height='25'>
												</div>";
									$mensaje .= "<div style='width:75%; display: inline-block;'>";
									$mensaje .= $det.".
												</div></div>
												<br><br>";
									$mensaje .= "<a href ='".$this->web_pag."/page.php?p=".$pag."'>Pulse Aqu&iacute; para ingresar a la plataforma académica y consultar las anotaciones de convivencia.</a><br><br>";
									$mensaje .= $this->confidencial;

									$asunto = 'Importante! Registro de Convivencia';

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
										$texto='NOTIFICACIÓN! \\n \\n Se ha enviado a los correos de los padres de familia.';
										print "<script>alert('".$texto."')</script>";
									}	
								}	
							}
						}
						$j+=1;
					}
				}
			}
			else
			{

				if($id!=0)
				{
					$obj_bd2 = new data ();
					$obj_bd2->bd_consultar("Select * from v08t where (id='$id')");
					if($obj_bd2->numregistros>0){	
						$registro2 = $obj_bd2->bd_extraer();
						$id=$registro2['id'];
						$cod_est=$registro2['cod_est'];
						$orden=$registro2['orden'];
						$det=$registro2['det'];
						$ced_mae=$registro2['ced_mae'];
						$fec=$registro2['fec'];
						$hor=$registro2['hor'];
						$tip=$registro2['cla'];
						$fec_cre2=$registro2['fec_cre'];
						$hor_cre2=$registro2['hor_cre'];

						$campos="fec, hor, ced_mae, cod_est, gru, per, orden, det, niv, cla, fec_cre, hor_cre, usu_eli, fec_eli, hor_eli";
						$valores="'$fec', '$hor', '$ced_mae', '$cod_est', '$gra', '$per', '$orden', '$det', '$niv', '$tip', '$fec_cre2', '$hor_cre2', '$ced', '$fec_cre', '$hor_cre'";
						$obj_bd2->bd_insertar('v08t_eli',$campos,$valores);

					}
					$condicion="(id='$id')";
					$obj_bd2->bd_eliminar_cond('v08t',$condicion);
				}
			}
			$i+=1;
		}
		//exit;
		$pag=$obj_fun->encrypt('ingresar_observacion');
		print "<script>window.location='page.php?p=$pag&g=$gra&f=$fec&per=$per'</script>";
	}

    function observaciones_generales()
    { 	
		date_default_timezone_set("America/Bogota");
		$hoy=date('Y-m-d', time());
		  
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$cedula=$_SESSION['ced_pro'];
		$per_act=$this->buscar_periodo();
		$per=$_REQUEST['per'];
		$gra=$_REQUEST['g'];

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('guardar_observacion_general');
		$pag2=$obj_fun->encrypt('convivencia_registrar');
		
		$texto = "<div id='encabezado'><h2>Observaciones Generales de Convivencia $ano</h2></div>
					<form name='frming_obs_est' action='page.php?p=$pag&f=$fec&g=$gra&e=$cod_est&per=$per' method='post' enctype='multipart/form-data'>
					<input name='txtgru' type='hidden' value='$gra'/>
					<input name='txtniv' type='hidden' value='$niv'/>
					<input name='txtper' type='hidden' value='$per'/>
					<input name='txtasi' type='hidden' value='$asi_uid'/>
					<div id='formulario'>
						<ul>
							<li>
								<label for='txtper2'>Período</label>
								<input type='text' id='txtper2' value='$per' name='txtper2' required disabled='disabled'/>
							</li>			
							<li>
								<label for='txtgru2'>Grupo</label>
								<input type='text' id='txtgru2' value='$gra' name='txtgru2' required disabled='disabled'/>
							</li>			
						</ul>
					</div>
					<fieldset id='fiel' style:'background=#fff'>
						";
					$obj_bd2 = new data ();
					$obj_bd2->bd_consultar("Select * from v09t where (gru='$gra') and (per='$per') order by fec, hor");
					$i=1;
			
					while ($i<=$obj_bd2->numregistros)
					{	
						$registro2 = $obj_bd2->bd_extraer();
						$id=$registro2['id'];
						$orden=$registro2['orden'];
						$det=$registro2['det'];
						$ced_mae=$registro2['ced_mae'];
						$fec=$registro2['fec'];
						$tip=$registro2['cla'];
						
						$obj_bd3 = new data ();
						$obj_bd3->bd_consultar("Select * from m02t where (ced_pro='$ced_mae')");
						if ($obj_bd3->numregistros > 0)
						{		
							$registro3 = $obj_bd3->bd_extraer();
							$ape_pro=$registro3['ape_pro'];
							$nom_pro=$registro3['nom_pro'];
						}
						//title='Al desactivar esta casilla no se incluirá el concepto'
						if($ced_mae!=$cedula)
						{
							$texto.="<div>
									 <input type='hidden' name='chk".$i."' id='chk".$i."' value='1'>
									 <input type='hidden' name='txtid".$i."' id='txtid".$i."' value='".$id."'>
									 <input type='hidden' name='txtord".$i."' id='txtord".$i."' value='".$i."'>
									 <input type='hidden' name='txtced".$i."' id='txtced".$i."' value='".$ced_mae."'>
									 <input type='hidden' name='txtfec".$i."' id='txtfec".$i."' value='".$fec."'>
									 <input type='hidden' name='txttip".$i."' id='txttip".$i."' value='".$tip."'>									 
									 <input type='hidden' name='txtdes".$i."' id='txtdes".$i."' value='".$det."'>

									 <input type='checkbox' name='xchk".$i."' id='xchk".$i."' value='1' title='Al desactivar esta casilla no se incluirá la observación' disabled='disabled' checked><label for='xchk".$i."' id='lblxchk".$i."' title='Al desactivar esta casilla no se incluirá la observación' disabled='disabled'><span></span></label>
									 <input type='text' name='xtxtfec".$i."' id='xtxtfec".$i."' value='".$fec."' maxlength='10' size='10' ";if($tip=="2"){$texto.=" style='background:#F9FE3D'";}$texto.=" disabled>
									  <select name='xtxttip' id='xtxttip'";if($tip=="2"){$texto.=" style='background:#F9FE3D'";}$texto.=" disabled>
										<option value='1'";if($tip=="1"){$texto.=" selected";}$texto.=">Falta</option>
										<option value='2'";if($tip=="2"){$texto.=" selected";}$texto.=">Felicitación</option>
										<option value='3'";if($tip=="3"){$texto.=" selected";}$texto.=">Otro</option>	
									  </select>
									  <textarea cols='50' rows='4' id='xtxtdes".$i."' name='xtxtdes".$i."' title='Digitada por $nom_pro $ape_pro'";if($tip=="2"){$texto.=" style='background:#F9FE3D'";}$texto.=" disabled>$det</textarea>

									 </div>
										";
						}
						else
						{
							$texto.="<div>
									  <input type='hidden' name='txtid".$i."' id='txtid".$i."' value='".$id."'>
									  <input type='hidden' name='txtord".$i."' id='txtord".$i."' value='".$i."'>
									  <input type='hidden' name='txtced".$i."' id='txtced".$i."' value='".$cedula."'>
									  <input type='hidden' name='txtfec".$i."' id='txtfec".$i."' value='".$fec."'>
									  <input type='hidden' name='txttip".$i."' id='txttip".$i."' value='".$tip."'>									 
									  <input type='hidden' name='txtdes".$i."' id='txtdes".$i."' value='".$det."'>

									  <input type='checkbox' name='chk".$i."' id='chk".$i."' value='1' title='Al desactivar esta casilla no se incluirá la observación' checked><label for='chk".$i."' id='lblchk".$i."' title='Al desactivar esta casilla no se incluirá la observación'><span></span></label>
									  <input type='date' name='txtfec".$i."' id='txtfec".$i."' value='".$fec."'";if($tip=="2"){$texto.=" style='background:#F9FE3D'";}$texto.=">
									  <select name='txttip".$i."' id='txttip".$i."'";if($tip=="2"){$texto.=" style='background:#F9FE3D'";}$texto.=">
										<option value='1'";if($tip=="1"){$texto.=" selected";}$texto.=">Falta</option>
										<option value='2'";if($tip=="2"){$texto.=" selected";}$texto.=">Felicitación</option>
										<option value='3'";if($tip=="3"){$texto.=" selected";}$texto.=">Otro</option>	
									  </select>
									  <textarea cols='50' rows='4' id='txtdes".$i."' name='txtdes".$i."' title='Digite la observación'";if($tip=="2"){$texto.=" style='background:#F9FE3D'";}$texto.=">$det</textarea>
									 </div>
									  ";
						}
						$i+=1;
					}
					
					$i=$i-1;
		$texto.="			<input name='txtcon' type='hidden' value='".$i."'/>
							<input name='txtcedula' type='hidden' value='".$cedula."'/>
							<button type='button' class='bot_for' name = 'agregar' onclick='convivencia_crear(this, &quot;$hoy&quot;)'>Agregar Observación</button>
					</fieldset>
				";
				if($per==$per_act)
				{
					$texto.="<button type='submit' class='bot_for' name = 'submit'>Guardar</button>
							  <button type='button' class='bot_for' name = 'cancelar' onclick='javascript:volver_ingresar_observacion(&quot;$pag2&quot;)'>Cancelar</button>
							  ";
				}
				
		$texto.="</form>";
		return $texto;
      }
 	function guardar_observacion_general()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$cedula=$_SESSION['ced_pro'];
		$per_act=$this->buscar_periodo();
		$per=$_REQUEST['per'];
		$gra=$_REQUEST['g'];
		date_default_timezone_set("America/Bogota");
		$hor_cre=date('h:i', time());
		$fec_cre=date('Y-m-d', time());
		$con=$_POST['txtcon'];
		$niv=$_POST['txtniv'];

		$i=1;
		$j=1;
		while ($i<=$con)
		{	
			$chkdes=$_POST['chk'.$i];
			$id=$_POST['txtid'.$i];
			$orden=$_POST['txtord'.$i];
			$det=$_POST['txtdes'.$i];
			$ced=$_POST['txtced'.$i];
			$fec=$_POST['txtfec'.$i];
			$tip=$_POST['txttip'.$i];
			
			//print "Observación ".$i.", chkdes=".$chkdes." , Orden=".$orden.", Detalle=".$det.", Cedula=".$ced.", Id=".$id."<br>";
			
			if($chkdes=='1')
			{
				if($det!='')
				{
					if($id!=0)
					{
						$obj_bd2 = new data ();
						$condicion="(id='$id')";
						$valores="fec='$fec', cla='$tip', det='$det'";
						$obj_bd2->bd_modificar_cond('v09t',$valores,$condicion);
					}
					else
					{
						$obj_bd = new data ();
						$campos="fec, hor, ced_mae, gru, per, orden, det, niv, cla, fec_cre, hor_cre";
						$valores="'$fec', '$hor', '$ced', '$gra', '$per', '$j', '$det', '$niv', '$tip', '$fec_cre', '$hor_cre'";
						$obj_bd->bd_insertar('v09t',$campos,$valores);
						$j+=1;
					}
				}
			}
			else
			{

				if($id!=0)
				{
					$obj_bd2 = new data ();
					$obj_bd2->bd_consultar("Select * from v09t where (id='$id')");
					if($obj_bd2->numregistros>0){	
						$registro2 = $obj_bd2->bd_extraer();
						$id=$registro2['id'];
						$cod_est=$registro2['cod_est'];
						$orden=$registro2['orden'];
						$det=$registro2['det'];
						$ced_mae=$registro2['ced_mae'];
						$fec=$registro2['fec'];
						$hor=$registro2['hor'];
						$tip=$registro2['cla'];
						$fec_cre2=$registro2['fec_cre'];
						$hor_cre2=$registro2['hor_cre'];

						$campos="fec, hor, ced_mae, gru, per, orden, det, niv, cla, fec_cre, hor_cre, usu_eli, fec_eli, hor_eli";
						$valores="'$fec', '$hor', '$ced_mae', '$gra', '$per', '$orden', '$det', '$niv', '$tip', '$fec_cre2', '$hor_cre2', '$ced', '$fec_cre', '$hor_cre'";
						$obj_bd2->bd_insertar('v09t_eli',$campos,$valores);

					}
					$obj_bd2 = new data ();
					$condicion="(id='$id')";
					$obj_bd2->bd_eliminar_cond('v09t',$condicion);
				}
			}
			$i+=1;
		}
		//exit;
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('observaciones_generales');
		print "<script>window.location='page.php?p=$pag&g=$gra&f=$fec&per=$per'</script>";
	}     	
	
	
	
	function condensado_valoraciones()
	{
		@session_start();
		$obj_fun= new functions();
		$ced_pro=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$rec=$_SESSION['rec'];

		$nom=$nom_pro." ".$ape_pro;
		$gra=$_REQUEST['g'];
		$per_act=$this->buscar_periodo();
		$per=$_REQUEST['per'];

		$obj_bd = new data ();
		$obj_bd->bd_consultar("Select * from m03t where (gru='$gra')");
		if($obj_bd->numregistros!=0)
		{
			$registro = $obj_bd->bd_extraer();
			$dir_cur=$registro["ced_pro"];
			
			if($dir_cur==$ced_pro)
			{
				$texto= "<script>window.location='pdf/inf_conv.php?g=$gra&p=$per'</script>";
				return $texto;
			}
			else
			{
				if(($tip=="1")||($rec=="1"))
				{
					$texto= "<script>window.location='pdf/inf_conv.php?g=$gra&p=$per'</script>";
					return $texto;
				}
				else
				{
					$texto="Advertencia!. \\n \\n $nom Este informe sólo es para el Director del Curso.";
					print "<script>alert('".$texto."')</script>";
					$pag=$obj_fun->encrypt("convivencia_registrar");
					$texto= "<script>window.location='page.php?p=$pag'</script>";
					return $texto;
				}
			}
		}
	}

	function condensado_felicitaciones()
	{
		@session_start();
		$obj_fun= new functions();
		$ced_pro=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$rec=$_SESSION['rec'];

		$nom=$nom_pro." ".$ape_pro;
		$gra=$_REQUEST['g'];
		$per_act=$this->buscar_periodo();
		$per=$_REQUEST['per'];
		
		$obj_bd = new data ();
		$obj_bd->bd_consultar("Select * from m03t where (gru='$gra')");
		if($obj_bd->numregistros!=0)
		{
			$registro = $obj_bd->bd_extraer();
			$dir_cur=$registro["ced_pro"];
			
			if($dir_cur==$ced_pro)
			{
				print "<script>window.location='pdf/inf_fel.php?g=$gra&p=$per'</script>";
			}
			else
			{
				if(($tip=="1")||($rec=="1"))
				{
					print "<script>window.location='pdf/inf_fel.php?g=$gra&p=$per'</script>";
				}
				else
				{
					$texto="Advertencia!. \\n \\n $nom Este informe sólo es para el Director del Curso.";
					print "<script>alert('".$texto."')</script>";
					$pag=$obj_fun->encrypt("convivencia_registrar");
					$texto= "<script>window.location='page.php?p=$pag'</script>";
					return $texto;
				}
			}
		}
		return $texto;
	}	
	function condensado_generales()
	{
		@session_start();
		$obj_fun= new functions();
		$ced_pro=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$rec=$_SESSION['rec'];

		$nom=$nom_pro." ".$ape_pro;
		$gra=$_REQUEST['g'];
		$per_act=$this->buscar_periodo();
		$per=$_REQUEST['per'];
		
		$obj_bd = new data ();
		$obj_bd->bd_consultar("Select * from m03t where (gru='$gra')");
		if($obj_bd->numregistros!=0)
		{
			$registro = $obj_bd->bd_extraer();
			$dir_cur=$registro["ced_pro"];
			
			if($dir_cur==$ced_pro)
			{
				print "<script>window.location='pdf/inf_obs_gen.php?g=$gra&p=$per'</script>";
			}
			else
			{
				if(($tip=="1")||($rec=="1"))
				{
					print "<script>window.location='pdf/inf_obs_gen.php?g=$gra&p=$per'</script>";
				}
				else
				{
					$texto="Advertencia!. \\n \\n $nom Este informe sólo es para el Director del Curso.";
					print "<script>alert('".$texto."')</script>";
					$pag=$obj_fun->encrypt("convivencia_registrar");
					$texto= "<script>window.location='page.php?p=$pag'</script>";
					return $texto;
				}
			}
		}
		return $texto;
	}

	function convivencia_informes()
	{
		$per_act=$this->buscar_periodo();
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('condensado_valoraciones_seccion');
		$pag1=$obj_fun->encrypt('condensado_felicitaciones_seccion');
		$pag2=$obj_fun->encrypt('condensado_generales_seccion');
		$pag3="exp_ret_lleg_sec.php";$pag3_fol="xls/convivencia/";$pag3_var="cboperiodo;cbosec;";$pag3_nom="Periodo;Sección";
		$pag4=$obj_fun->encrypt('observaciones_dia');
		$pag5=$obj_fun->encrypt('justificacion_faltas');
		$pag6=$obj_fun->encrypt('justificacion_ausencias_prolongadas');
		$pag7="exp_con_ano.php";$pag7_fol="xls/convivencia/";$pag7_var="cboperiodo;";$pag7_nom="Periodo;";

		$texto="
			<form name='frminf_con' action='page.php?p=$pag' method='post' enctype='multipart/form-data'>
				<div id='encabezado'><h2>Portal de convivencia</h2></div>";
		$texto.="
				<div id='formulario'>
					<ul>
					  <li>
						  <label for='cboperiodo'>Período:</label>
						  <select name='cboperiodo' id='cboperiodo'>";
								for($i=1;$i<=$per_act;$i++)
								{
									if($i==$per_act)
									{
										$texto.="<option value='".$i."' selected>".$i."°</option>";	
									}
									else
									{
										$texto.="<option value='".$i."'>".$i."°</option>";	
									}
								}
							$texto.="
							</select>						
						</li>
					  <li>
						<label for='cbosec'>Sección:</label>
						<select name='cbosec' id='cbosec'>
							<option value='1'>Sección Infantil</option>
							<option value='2'>Sección 3° a 5°</option>
							<option value='3'>Sección 6° a 8°</option>
							<option value='4'>Sección 9° a 11°</option>
						</select>
					  </li>
					  <li><br></li>";
		$texto.="	</ul>
				</div>
				<div id='encabezado'><h2>Condensados</h2></div>
				<div id='formulario' style='text-align:left;'>	
					<ul>
						<li>
							<button type='button' class='bot_for' name = 'btnplaneador_maestro' onclick='validar_per_sec(&quot;$pag&quot;)'><i class='fa fa-print fa-fw'></i>Faltas de Convivencia</button>
							<button type='button' class='bot_for' name = 'btnplaneador_maestro' onclick='validar_per_sec(&quot;$pag1&quot;)'><i class='fa fa-print fa-fw'></i>Felicitaciones</button>
							<button type='button' class='bot_for' name = 'btnplaneador_maestro' onclick='validar_per_sec(&quot;$pag2&quot;)'><i class='fa fa-print fa-fw'></i>Observaciones Generales</button>
							<button type='button' class='bot_for' name = 'btnplaneador_maestro' onclick='validar_per_sec(&quot;$pag6&quot;)'><i class='fa fa-print fa-fw'></i>Ausencias Prolongadas</button>
						</li>
							  <li><br></li>";
		$texto.="	</ul>
				</div>
				<div id='encabezado'><h2>Estadísticos</h2></div>
				<div id='formulario' style='text-align:left;'>	
					<ul>
						<li>
							<button type='button' class='bot_for' name = 'btnplaneador_maestro' onclick='descargar(&quot;$pag3&quot;,&quot;$pag3_fol&quot;,&quot;$pag3_var&quot;,&quot;$pag3_nom&quot;)'><i class='fa fa-download fa-fw'></i>Fallas, Retardos y Ausencias</button>
							<button type='button' class='bot_for' name = 'btnplaneador_maestro' onclick='validar_per_sec(&quot;$pag4&quot;)'><i class='fa fa-print fa-fw'></i>Observaciones de Convivencia x día</button>
							<button type='button' class='bot_for' name = 'btnplaneador_maestro' onclick='validar_per_sec(&quot;$pag5&quot;)'><i class='fa fa-print fa-fw'></i>Justificación de Ausencias</button>
							<button type='button' class='bot_for' name = 'btnplaneador_maestro' onclick='descargar(&quot;$pag7&quot;,&quot;$pag7_fol&quot;,&quot;$pag7_var&quot;,&quot;$pag7_nom&quot;)'><i class='fa fa-download fa-fw'></i>Condensado de Anotaciones</button>

						</li>
							  <li><br></li>";
		$texto.="	</ul>
				</div>
			</form>";
		
		return $texto;
	}

	function condensado_valoraciones_seccion()
	{
		@session_start();
		$ced_pro=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];

		$nom=$nom_pro." ".$ape_pro;
		$var_cp=explode(";",$_REQUEST['cp']);
		$per = $var_cp[0];
		$sec = $var_cp[1];
		$per_act=$this->buscar_periodo();
			
		if(($tip=="1")||($_SESSION['rec']=='1'))
		{
			print "<script>window.location='pdf/inf_conv_sec.php?s=$sec&p=$per'</script>";
		}
		else
		{
			$texto="Advertencia!. \\n \\n $nom Este informe sólo es para el Coordinador.";
			print "<script>alert('".$texto."')</script>";
			$pag=$obj_fun->encrypt("convivencia_informes");
			$texto= "<script>window.location='page.php?p=$pag'</script>";
			return $texto;
		}
		
		return $texto;
	}	
	function condensado_felicitaciones_seccion()
	{
		@session_start();
		$ced_pro=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];

		$nom=$nom_pro." ".$ape_pro;
		$var_cp=explode(";",$_REQUEST['cp']);
		$per = $var_cp[0];
		$sec = $var_cp[1];
		$per_act=$this->buscar_periodo();

		if(($tip=="1")||($_SESSION['rec']=='1'))
		{
			print "<script>window.location='pdf/inf_fel_sec.php?s=$sec&p=$per'</script>";
		}
		else
		{
			$texto="Advertencia!. \\n \\n $nom Este informe sólo es para el Coordinador.";
			print "<script>alert('".$texto."')</script>";
			$pag=$obj_fun->encrypt("convivencia_informes");
			$texto= "<script>window.location='page.php?p=$pag'</script>";
			return $texto;
		}
	
		return $texto;
	}	
	
	function justificacion_ausencias_prolongadas()
	{
		@session_start();
		$ced_pro=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];

		$nom=$nom_pro." ".$ape_pro;
		$var_cp=explode(";",$_REQUEST['cp']);
		$per = $var_cp[0];
		$sec = $var_cp[1];
		$per_act=$this->buscar_periodo();

		if(($tip=="1")||($_SESSION['rec']=='1'))
		{
			print "<script>window.location='pdf/inf_aus_pro.php?s=$sec&p=$per'</script>";
		}
		else
		{
			$texto="Advertencia!. \\n \\n $nom Este informe sólo es para el Coordinador.";
			print "<script>alert('".$texto."')</script>";
			$pag=$obj_fun->encrypt("convivencia_informes");
			$texto= "<script>window.location='page.php?p=$pag'</script>";
			return $texto;
		}
	
		return $texto;
	}
	function condensado_generales_seccion()
	{
		@session_start();
		$ced_pro=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];

		$nom=$nom_pro." ".$ape_pro;
		$var_cp=explode(";",$_REQUEST['cp']);
		$per = $var_cp[0];
		$sec = $var_cp[1];
		$per_act=$this->buscar_periodo();
		
		if(($tip=="1")||($_SESSION['rec']=='1'))
		{
			print "<script>window.location='pdf/inf_gen_sec.php?s=$sec&p=$per'</script>";
		}
		else
		{
			$texto="Advertencia!. \\n \\n $nom Este informe sólo es para el Coordinador.";
			print "<script>alert('".$texto."')</script>";
			$pag=$obj_fun->encrypt("convivencia_informes");
			$texto= "<script>window.location='page.php?p=$pag'</script>";
			return $texto;
		}
		
		return $texto;
	}	
	function comparativo_valoraciones_seccion()
	{
		@session_start();
		$ced_pro=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];

		$nom=$nom_pro." ".$ape_pro;
		$sec=$_REQUEST['s'];
		$per_act=$this->buscar_periodo();
		$per=$_REQUEST['per'];
		
		if(($tip=="1")||($_SESSION['rec']=='1'))
		{
			print "<script>window.location='pdf/inf_comp_sec.php?s=$sec&p=$per'</script>";
		}
		else
		{
			$texto="Advertencia!. \\n \\n $nom Este informe sólo es para el Coordinador.";
			print "<script>alert('".$texto."')</script>";
			$pag=$obj_fun->encrypt("convivencia_informes");
			$texto= "<script>window.location='page.php?p=$pag'</script>";
			return $texto;
		}
		
		return $texto;
	}
	
	function justificacion_faltas()
	{
		@session_start();
		$ced_pro=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];

		$nom=$nom_pro." ".$ape_pro;
		$var_cp=explode(";",$_REQUEST['cp']);
		$per = $var_cp[0];
		$sec = $var_cp[1];
		$per_act=$this->buscar_periodo();
		$cp=$per.";".$sec.";";
		if(($tip=="1")||($_SESSION['rec']=='1'))
		{
			print "<script>window.location='pdf/inf_est_jus_fal.php?cp=$cp'</script>";
		}
		else
		{
			$texto="Advertencia!. \\n \\n $nom Este informe sólo es para el Coordinador.";
			print "<script>alert('".$texto."')</script>";
			$pag=$obj_fun->encrypt("convivencia_informes");
			$texto= "<script>window.location='page.php?p=$pag'</script>";
			return $texto;
		}
		
		return $texto;
	}

	function fallas_retardos()
	{
		@session_start();
		$ced_pro=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];

		$nom=$nom_pro." ".$ape_pro;
		$sec=$_REQUEST['s'];
		$per_act=$this->buscar_periodo();
		$per=$_REQUEST['per'];
		$pag1="pdf/inf_ret_lleg_sec.php?s=$sec&p=$per";
		print "<script>
					  if(navigator.appName.indexOf('Microsoft Internet Explorer') !=-1)
					  {
						  window.location='".$pag1."';
					  }
					  else
					  {
						  if(!window.open('".$pag1."','','toolbar=no'))
						  {
						  		alert('Las ventanas emergentes o POPUPS en este navegador están bloqueadas, por favor active las ventanas emergentes y reintente de nuevo.')
						  };
					   }
					</script>";
		$pag=$obj_fun->encrypt("convivencia_informes");
		$texto= "<script>window.location='page.php?p=$pag'</script>";
		return $texto;
	}

	function observaciones_dia(){
		date_default_timezone_set("America/Bogota");
		$var_cp=explode(";",$_REQUEST['cp']);
		$per = $var_cp[0];
		$sec = $var_cp[1];
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();
		$mensaje="";
		$pag=$obj_fun->encrypt("observaciones_dia_generar");
		$texto.="<div id='encabezado'><h2>Observaciones por día</h2></div>
				<div id='formulario'>
					<form action='' method='post' name='frm'>
							<input type='hidden' id='txtsec' name='txtsec' value='$sec'/>
						<ul>
							<li>
								<label for='txtdes'>Desde:</label>
								<input type='date' id='txtdes' name='txtdes' title='Fecha Desde' value='$fec' required/>
							</li>
							<li>
								<label for='txthas'>Hasta:</label>
								<input type='date' id='txthas' name='txthas' title='Fecha Hasta' value='$fec' required/>
							</li>
							<li><br><br></li>							
							<li>
								<button type='button' id='btnenviar' class='bot_for' onclick='validar_fechas(&quot;$pag&quot;)'>Generar</button>
							</li>
						</ul>
					</form>
				</div>";
		return $texto;		
	}

	function observaciones_dia_generar()
	{
		$texto="<script>window.location='pdf/inf_conv_dia.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}



	function convivencia_individual()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$per_act=$this->buscar_periodo();
		$per=$_REQUEST['per'];
		$gra=$_REQUEST['g'];
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('convivencia_registrar');

		$texto="<div id='encabezado'><h2>Informe Individual de Convivencia $ano</h2></div>
				<div id='formulario'>
					<form name='frming_obs' action='' method='post' enctype='multipart/form-data'>
						<input name='txtper' type='hidden' value='$per'/>
						<input name='txtfec' type='hidden' value='$fec'/>
						<ul>
							<li>
								<label for='txtper2'>Período</label>
								<input type='text' id='txtper2' value='$per' name='txtper2' required disabled='disabled'/>
							</li>
							<li>
								<label for='txtgru2'>Grupo</label>
								<input type='text' id='txtgru2' value='$gra' name='txtgru2' required disabled='disabled'/>
							</li>
							<li>
								<button type='button' class='bot_for' onclick='javascript:volver_seleccionar_grupo(&quot;$pag&quot;)'>Regresar</button>
							</li>		
						</ul>
					</form>
				</div>			
				<div id='encabezado'><h2>Estudiantes</h2></div>
				<div id='listado'>
					<ul>
						<li>
							 <div id='col1' style='width:20%; background:#707070;'><h3>Código</h3></div>
							 <div id='col2' style='width:70%; background:#707070;'><h3>Apellidos y Nombres</h3></div>
						</li>
					";
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('convivencia_individual_generar');
					
		$obj_bd = new data ();
		$obj_bd->bd_consultar("Select * from m10t where (gru='$gra') and (mat='1') order by ape_est");
		if ($obj_bd->numregistros > 0)
		{		
			$i=1;
			$llenar=0;
			
			while ($i<=$obj_bd->numregistros)
			{
				if($llenar==0)
				{
					$color_fondo="#FFFFFF";
					$llenar=1;
				}
				else
				{
					$color_fondo="#A4FFD1";
					$llenar=0;
				}
				$registro = $obj_bd->bd_extraer();		  
				$cod_est=$registro["cod_est"];
				$ape_est=$registro["ape_est"];
				$nom_est=$registro["nom_est"];
				$texto.="<li><div "; 
							$obj_bd2 = new data ();
							$obj_bd2->bd_consultar("Select * from v08t where (cod_est='$cod_est') and (per='$per')");
							if ($obj_bd2->numregistros > 0)
							{		
							 	$texto.="id='fila_sel'";
							}
							else
							{
								$texto.="id='fila'";
							}
							$texto.="><a href='page.php?p=$pag&g=$gra&e=$cod_est' title='Seleccione el estudiante para generar informe'>
							<div id='col1' style='width:20%'>$cod_est</div>
							<div id='col2' style='width:50%'>$ape_est $nom_est</div>
							<div id='col3' style='width:20%'>";
				$texto.="	</a></div>
						</li>";
				$i=$i+1;
			}
			$i=$i-1;
		}
		$texto.="</ul>
				</div>
				<input name='txtcan' type='hidden' value='$i'/>";
		return $texto;
	}
	function convivencia_individual_generar()
	{
		$texto="<script>window.location='pdf/inf_conv_ind.php?g={$_REQUEST['g']}&e={$_REQUEST['e']}'</script>";
		return $texto;
	}
}
?>