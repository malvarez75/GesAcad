<?php

class registro_academico extends sources
{
	function academico_carga(){
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		
		$letra=$_REQUEST['l'];
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('academico_carga');
		$pag1=$obj_fun->encrypt('academico_carga_formulario');
		$pag2=$obj_fun->encrypt('academico_carga_area');
		$texto="<div id='superior_lista'>";
		$texto.="<div id='superior_lista_boton1'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag1&quot;)'><i class='fa fa-plus fa-fw'></i> Asignatura</button></div>";
		$texto.="</div>";
		if(($jef_dep=="1")||($coo=="1")){
			$obj_bd = new data();
			if($coo=="1"){
				$obj_bd->bd_consultar("SELECT cod, des, ced_pro FROM m04t order by des");
			}else{
				$obj_bd->bd_consultar("SELECT cod, des, ced_pro FROM m04t WHERE (ced_pro='$ced') or (ced_pro2='$ced') order by des");
			}
			if ($obj_bd->numregistros > 0)
			{			
				$texto.="<div id='buscar'>
							<form name='frmbuscar' id='frmbuscar' method='post' action='page.php?p=$pag2'>
								<select name='cboare' id='cboare' onchange='this.form.submit()' required style='width: 100%;'>
									<option value=''>Seleccione un Área</option>";
									$i=1;
									$fondo=false;
									while ($i<=$obj_bd->numregistros)
									{
										$registro = $obj_bd->bd_extraer();		  
										$cod=$registro["cod"];
										$des=$registro["des"];
										$texto.="<option value='$cod'>$des</option>";
										$i++;
									}
				$texto.="		</select>
								
							</form>
						</div>";
			}
		}		
		$texto.="<div id='encabezado_lista'><h2>Carga Académica Maestro $ano</h2></div>";
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd->bd_consultar("SELECT v01t.id, v01t.gru, m04t.des, m05t.des, est FROM v01t INNER JOIN m05t ON cod_asi=m05t.cod INNER JOIN m04t ON cod_are=m04t.cod INNER JOIN m03t ON v01t.gru=m03t.gru WHERE (v01t.ced_pro='$ced') order by niv, v01t.gru, m04t.des, m05t.des");
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						<div id='col1' style='width:10%'><h4>Grado</h4></div>
						<div id='col2' style='width:40%'><h4>Área</h4></div>
						<div id='col3' style='width:30%'><h4>Asignatura</h4></div>
						<div id='col4' style='width:10%'><h4>Estado</h4></div>
						<div id='col5' style='width:5%'><img src='img/eliminar.png' width='20' height='20' title='Señale un registro para Eliminar'></div>
					</li>";
			
			$pag1=$obj_fun->encrypt('academico_carga_eliminar');
			$men='ELIMINAR';
			
			$i=1;
			$fondo=false;
			$fila=0;
	        $tot_ti=1;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$cod=$registro[0];
				$codenc=$obj_fun->encrypt($cod);
				$gru=$registro[1];
				$des_are=$registro[2];
				$des_asi=$registro[3];
				$est=$registro[4];
				
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:10%'>$gru</div>
							 <div id='col2' style='width:40%; text-align:left'>$des_are</div>
							 <div id='col3' style='width:30%; text-align:left'>$des_asi</div>
							 <div id='col4' style='width:10%'>";if($est==0){$texto.="<img src='img/prohibido.png' width='20' height='20' title='Inactivo'>";}else{$texto.="<img src='img/chulito.png' width='20' height='20' title='Activo'>";}$texto.="</div>";				
				$texto.="	 <div id='col5' style='width:5%'><a href='#' onclick='confirmar_accion(&quot;$men&quot;,&quot;$pag1&quot;,&quot;$codenc&quot;)'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/eliminar.png' width='20' height='20' title='Eliminar registro'></a></div>";
				$texto.="	 </div>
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

	function academico_carga_formulario()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("academico_carga_formulario_guardar");
		$texto="
				<div id='encabezado'><h2>Cargar Asignatura $ano</h2></div>
				<div id='formulario'>
					<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
						<input type='hidden' id='txtnue' name='txtnue' value='1'>
						<ul>
							<li>
						  		<label for='cbogrupos'>Grupo:</label>";
						$obj_bd = new data ();
						$obj_bd->bd_consultar("Select gru from m03t order by niv, gru");
						if ($obj_bd->numregistros > 0)
						{		
							$texto.="<select name='cbogrupos' id='cbogrupos' onChange='cargaAsignatura(this.id)' required>
									  <option value=''></option>";
							$i=1;
							while ($i<=$obj_bd->numregistros)
							{
								$registro = $obj_bd->bd_extraer();		  
								$gru=$registro["gru"];
								$texto.="<option value='$gru'>$gru</option>";
								$i=$i+1;
							}
						}
						else
						{
							$texto.= "<select disabled='disabled' name='cbogrupos' id='cbogrupos'>";		
							$texto.= "<option value='0'>No hay grupos...</option>";
						}
						$texto.="</select>
								 
							</li>
							<li>
								 <label for='cboasignaturas'>Asignatura:</label>
								<select disabled='disabled' name='cboasignaturas' id='cboasignaturas' required>
								 	<option value=''></option>
								</select>
							</li>
							<li><br></li>
							<li>
								<button type='submit' class='bot_for'><i class='fas fa-save'></i>  Enviar</button>
							</li>
						</ul>
					</form>
				</div>		
		";
		return $texto;	
	}
	function academico_carga_formulario_guardar()
	{	
		@session_start();
		$usu=$_SESSION['ced_pro'];

		$gru 		=trim($_POST['cbogrupos']);
		$cod_asi 	=trim($_POST['cboasignaturas']);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from v01t where (ced_pro='$usu') and (gru='$gru') and (cod_asi='$cod_asi')");
		if ($obj_bd->numregistros > 0)
		{
			$texto='ASIGNATURA. \\n \\n Este asignatura ya fue cargada en este grupo';
		}
		else
		{	
			date_default_timezone_set("America/Bogota");
			
			$fec=date('Y/m/d', time());
			$hor=date('H:i', time());

			$obj_bd 	= new data();
			$campos 	= "cod_asi, gru, ced_pro, usu, fec, hor"; 
			$valores	= "'$cod_asi', '$gru', '$usu', '$usu', '$fec', '$hor'";
			$obj_bd->bd_insertar("v01t",$campos,$valores);

			$texto='ASIGNATURA. \\n \\n La asignatura se ha agregado de forma satisfactoria';
			
		}
		
		$obj_fun= new functions();
		print "<script>alert('".$texto."')</script>";
		$pag='academico_carga';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
	}

	function academico_carga_eliminar()
	{
		$codenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$cod=$obj_fun->decrypt($codenc);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from v01t where (id='$cod')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$ced_pro	=trim($r['ced_pro']);
			$gru		=trim($r['gru']);
			$cod_asi	=trim($r['cod_asi']);
			$est	=trim($r['est']);

			@session_start();
			$usu=$_SESSION['ced_pro'];
		
			date_default_timezone_set("America/Bogota");
			
			$fec=date('Y/m/d', time());
			$hor=date('H:i', time());

			$obj_bd->bd_consultar("Select * from v33t where (ced_mae='$ced_pro') and (cod_asi='$cod_asi') and (gru='$gru')");
			if ($obj_bd->numregistros == 0){
				$campos 	= "cod_asi, gru, ced_pro, est, usu, fec, hor"; 
				$valores	= "'$cod_asi', '$gru', '$ced_pro', '$est', '$usu', '$fec', '$hor'";
				$obj_bd->bd_insertar("v01t_eli",$campos,$valores);

				$obj_bd 	= new data();
				$condicion 	= "id='$cod'";
				$obj_bd->bd_eliminar("v01t",$condicion);

				$texto='ELIMINACIÓN DE ASIGNATURA. \\n \\n La asignatura se ha eliminado de forma satisfactoria';
			}else{
				$texto='ADVERTENCIA !!!. \\n \\n Primero debe eliminar esta asignatura de su horario';
			}
			$pag='academico_carga';
			print "<script>alert('".$texto."')</script>";
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
		}
	}

	function academico_carga_area(){
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('academico_carga_area');
		$pag2=$obj_fun->encrypt('academico_carga_area');

		$cod_are=$_POST['cboare'];
		if($cod_are==""){
			$cod_are=$obj_fun->decrypt($_REQUEST["c"]);
		}

		if(($jef_dep=="1")||($coo=="1")){
			$obj_bd = new data();
			if($coo=="1"){
				$obj_bd->bd_consultar("SELECT cod, des, ced_pro FROM m04t order by des");
				
			}else{
				$obj_bd->bd_consultar("SELECT cod, des, ced_pro FROM m04t WHERE (ced_pro='$ced') or (ced_pro2='$ced') order by des");
			}
			if ($obj_bd->numregistros > 0)
			{			
				$texto.="<div id='buscar'>
							<form name='frmbuscar' id='frmbuscar' method='post' action='page.php?p=$pag2'>
								<select name='cboare' id='cboare' onchange='this.form.submit()' required style='width: 100%;'>";
									$i=1;
									$fondo=false;
									while ($i<=$obj_bd->numregistros)
									{
										$registro = $obj_bd->bd_extraer();		  
										$cod=$registro["cod"];
										$des=$registro["des"];
										$texto.="<option value='$cod'";if($cod==$cod_are){$texto.=" selected";}$texto.=">$des</option>";
										$i++;
									}
				$texto.="		</select>
								
							</form>
						</div>";
			}
		}
		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m04t where (cod='$cod_are')");
		if ($obj_bd->numregistros > 0)
		{
			$r=$obj_bd->bd_extraer();
			$des_are=$r['des'];
		}			
		$texto.="<div id='encabezado_lista'><h2>Carga Académica $des_are $ano</h2></div>";
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd->bd_consultar("select v01t.id, m02t.nom_pro, m02t.ape_pro, v01t.gru, m05t.des, v01t.est from v01t inner join m02t on v01t.ced_pro=m02t.ced_pro inner join m03t on v01t.gru=m03t.gru inner join m05t on v01t.cod_asi=m05t.cod inner join m04t on m05t.cod_are=m04t.cod where (m04t.cod='$cod_are') order by v01t.ced_pro, m03t.niv, v01t.gru, m05t.des");
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						<div id='col1' style='width:45%'><h4>Maestro</h4></div>
						<div id='col2' style='width:10%'><h4>Grupo</h4></div>
						<div id='col3' style='width:30%'><h4>Asignatura</h4></div>
						<div id='col4' style='width:10%' title='Señale un registro para Cambiar Estado'><h4>Estado</h4></div>
					</li>";
			
			$pag1=$obj_fun->encrypt('academico_carga_area_cambiar');
			$men='';
			
			$i=1;
			$fondo=false;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$cod=$registro[0];
				$codenc=$obj_fun->encrypt($cod).";".$obj_fun->encrypt($cod_are).";";
				$nom_pro=$registro[1];
				$ape_pro=$registro[2];
				$gru=$registro[3];
				$des_asi=$registro[4];
				$est=$registro[5];
				
				$texto.="<li>
							 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:45%; text-align:left'>$nom_pro $ape_pro</div>
							 <div id='col2' style='width:10%'>$gru</div>
							 <div id='col3' style='width:30%; text-align:left'>$des_asi</div>
							 <div id='col4' style='width:10%'><a href='#' onclick='confirmar_accion(&quot;$men&quot;,&quot;$pag1&quot;,&quot;$codenc&quot;)'>";if($est==0){$texto.="<img src='img/prohibido.png' width='20' height='20' title='Inactivo'>";}else{$texto.="<img src='img/chulito.png' width='20' height='20' title='Activo'>";}$texto.="</a></div>";				
				
				$texto.="	 </div>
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


	function academico_carga_area_cambiar()
	{
		$c=explode(";",$_REQUEST["c"]);
		$codenc=$c[0];
		$cod_are=$c[1];

		/*$codenc=$_REQUEST["c"];*/
		$obj_fun= new functions();
		$cod=$obj_fun->decrypt($codenc);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from v01t where (id='$cod')");
		if ($obj_bd->numregistros > 0)
		{
			$r=$obj_bd->bd_extraer();

			$est=$r['est'];

			$nue_est=2;
			switch($est)
			{
				case "0":
					$nue_est=1;
					break;
				case "1":
					$nue_est=0;
					break;
			}
			$obj_bd2 	= new data();
			$condicion 	= "id='$cod'"; 
			$valores	= "est='$nue_est'"; 
			$obj_bd2->bd_modificar_cond("v01t",$valores,$condicion);

			$obj_fun= new functions();
			$pag='academico_carga_area';
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."&c=".$cod_are."'</script>";
		}
	}

	function academico_estandares()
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
		
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('academico_estandares_digitar');
		$pag4="exportar_estandares.php";$pag4_fol="xls/academico/";$pag4_var="";$pag4_nom="Periodos;";
		
		$texto="
		<div id='encabezado'><h2>Estándares Básicos de Competencias $ano</h2></div>
		<form action='class/academico/academico_estandares_importar.php' method='post' enctype='multipart/form-data'>
			<input name='txtdoc_uid' type='hidden' value='$cedula'/>
			<input name='txtcon' type='hidden' value='0'/>
			<input type='hidden' name='txtfec' id='txtfec' value='$fec'>
			<div id='formulario'>
			  <ul>
				  ";
				if($coo=="1"){
					$texto.="
					<li><label for='chkree'>Coordinador:</label>
						<input type='checkbox' name='chkree' id='chkree' value='1' onChange='cargaNivelesTodos(&quot;cbogrupos&quot;,&quot;$cedula&quot;)'><label for='chkree'><span></span>
					</li>";
				}	
				$texto.="
					<li>
					<label for='cbogrupos'>Nivel:</label>";
				$obj_bd = new data ();
				if($tip=="1"){
					switch ($sec){
						case 0:
							if($ano<2018){
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='2') order by niv, gru");
							}else{
								//$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='5') order by niv, gru");
								$obj_bd->bd_consultar("SELECT m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des FROM (m03t inner join ".$obj_bd->bdatos_gen.".m27t ON ".$obj_bd->bdatos_gen.".m27t.val=m03t.niv) where (m03t.niv>='-4') and (m03t.niv<='5') GROUP BY m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des order by m03t.niv");
							}
							break;
						case 1:
							if($ano<2018){
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='3') and (niv<='5') order by niv, gru");
							}else{
								//$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='6') and (niv<='11') order by niv, gru");
								$obj_bd->bd_consultar("SELECT m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des FROM (m03t inner join ".$obj_bd->bdatos_gen.".m27t ON ".$obj_bd->bdatos_gen.".m27t.val=m03t.niv) where (m03t.niv>='6') and (m03t.niv<='11') GROUP BY m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des order by m03t.niv");
							}
							break;
						case 2:
							if($ano<2018){
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='6') and (niv<='8') order by niv, gru");
							}else{
								//$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");
								$obj_bd->bd_consultar("SELECT m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des FROM (m03t inner join ".$obj_bd->bdatos_gen.".m27t ON ".$obj_bd->bdatos_gen.".m27t.val=m03t.niv) where (m03t.niv>='-4') and (m03t.niv<='11') GROUP BY m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des order by m03t.niv");
							}
							break;
						case 3:
							$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='9') and (niv<='11') order by niv, gru");
							break;
					}
					if ($obj_bd->numregistros > 0){
						$texto.="<select name='cbogrupos' id='cbogrupos' onChange='cargaContenidoNivel(this.id,&quot;$cedula&quot;)'>
								  <option value='0'>Seleccione un nivel...</option>";
						$i=1;
						while ($i<=$obj_bd->numregistros){
							$registro = $obj_bd->bd_extraer();		  
							$niv=$registro[0];
							$gru=$registro[1];
							$texto.="<option value='$niv'>$gru</option>";
							$i=$i+1;
						}
					}
					$obj_bd->bd_consultar("SELECT m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des FROM ((v01t INNER JOIN m03t ON v01t.gru=m03t.gru) inner join ".$obj_bd->bdatos_gen.".m27t ON ".$obj_bd->bdatos_gen.".m27t.val=m03t.niv) WHERE (v01t.ced_pro='$cedula') and (est='1') GROUP BY m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des order by m03t.niv");
					if ($obj_bd->numregistros > 0){		
						$i=1;
						while ($i<=$obj_bd->numregistros){
							$registro = $obj_bd->bd_extraer();		  
							$niv=$registro[0];
							$gru=$registro[1];
							$texto.="<option value='$niv'>$gru</option>";
							$i=$i+1;
						}
					}
				}else{
					//$obj_bd->bd_consultar("SELECT m03t.niv FROM v01t INNER JOIN m03t ON v01t.gru=m03t.gru WHERE (v01t.ced_pro='$cedula') and (est='1') GROUP BY m03t.niv order by m03t.niv");
					$sql="SELECT m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des FROM ((v01t INNER JOIN m03t ON v01t.gru=m03t.gru) inner join ".$obj_bd->bdatos_gen.".m27t ON ".$obj_bd->bdatos_gen.".m27t.val=m03t.niv) WHERE (v01t.ced_pro='$cedula') and (est='1') GROUP BY m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des order by m03t.niv";
					$obj_bd->bd_consultar("SELECT m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des FROM ((v01t INNER JOIN m03t ON v01t.gru=m03t.gru) inner join ".$obj_bd->bdatos_gen.".m27t ON ".$obj_bd->bdatos_gen.".m27t.val=m03t.niv) WHERE (v01t.ced_pro='$cedula') and (est='1') GROUP BY m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des order by m03t.niv");
					//$texto.=$sql;
					if ($obj_bd->numregistros > 0){		
						$texto.="<select name='cbogrupos' id='cbogrupos' onChange='cargaContenidoNivel(this.id,&quot;$cedula&quot;)'>
								  <option value=''>Seleccione un nivel...</option>";
						$i=1;
						while ($i<=$obj_bd->numregistros){
							$registro = $obj_bd->bd_extraer();		  
							$niv=$registro[0];
							$gru=$registro[1];
							$texto.="<option value='$niv'>$gru</option>";
							$i=$i+1;
						}
					}
					else{
						$texto.= "<select disabled='disabled' name='cbogrupos' id='cbogrupos'>";		
						$texto.= "<option value=''>No hay Niveles...</option>";
					}
				}
				$texto.="</select>
						 
					</li>
					<li>
						<label for='cboasignaturas'>Asignatura:</label>
						<select disabled='disabled' name='cboasignaturas' id='cboasignaturas'>
						 	<option value=''>Seleccione una asignatura...</option>
						</select>
					</li>					
					<li><br></li>";
		$texto.="</ul>
			</div>
			<div id='encabezado'><h2></h2></div>
			<div id='formulario' style='text-align:left;'>	
				<ul>
					<li>";			
		$texto.="		<button type='button' class='bot_for' name = 'btnplaneador_maestro' onclick='validar_all_cbo_nivel(&quot;$pag&quot;)'><i class='fa fa-indent fa-fw'></i>Ingresar</button>";
		if(($fec<=$fec_cie)||($coo=="1"))
		{			
			$texto.="	<button type='button' class='bot_for' id='subir' onclick='upload_crear()'><i class='fa fa-upload fa-fw'></i> Importar</button>";
		}
		$texto.="		<button type='button' class='bot_for' id='btndescargar' name='btndescargar' onclick='descargar(&quot;$pag4&quot;,&quot;$pag4_fol&quot;,&quot;$pag4_var&quot;,&quot;$pag4_nom&quot;)'><i class='fa fa-download fa-fw'></i>Descargar</button>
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

	function academico_estandares_digitar()
    { 		  
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];

		$per_act=$this->buscar_periodo();
		if($_REQUEST["cp"]){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$niv=$var_cp[0];
			$asi=$var_cp[1];
		}else{
			$niv=$_REQUEST['g'];
			$asi=$_REQUEST['a'];			
		}

		$cp=$niv.";".$asi.";";
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('academico_estandares_digitar_guardar');
		$pag2=$obj_fun->encrypt('academico_estandares');
		$pag3="pdf/inf_est.php";

		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());	
		
		$obj_bd = new data ();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from m27t where (val='$niv')");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$nom_niv = $registro['des'];
		}
		$obj_bd = new data ();
		$obj_bd2 = new data ();
		$obj_bd3 = new data ();

		$obj_bd->bd_consultar("Select * from m05t where (cod='$asi')");
		if ($obj_bd->numregistros > 0)
		{		
			$registro = $obj_bd->bd_extraer();
			$nom_asi=$registro['des'];
			$texto="<div id='superior_lista'>";
			$texto.="<div id='superior_lista_boton1'></div>
					 <div id='superior_lista_boton2'></div>
			";
			$texto.="</div>";		
			$men_reg="¿Salir sin guardar cambios?";
			$texto .= "
			<div id='encabezado'><h2>Estándares Básicos de Competencias $ano</h2></div>
			<form name='frmdig_pla' action='page.php?p=$pag&n=$niv&a=$asi' method='post' enctype='multipart/form-data'>
				<input name='txtced' type='hidden' value='$ced'/>
				<input name='txthoy' type='hidden' value='$fec'/>
				<input name='txtniv' type='hidden' value='$niv'/>
				<input name='txtasi' type='hidden' value='$asi'/>
				<div id='formulario'>
					<ul>
						<li>
							<label for='txtgru2' style='display:inline-block; width:10%'>Nivel</label>
							<input type='text' style='display:inline-block; width:33%' id='txtgru2' value='$nom_niv' name='txtgru2' required disabled='disabled'/>
							<label for='txtasi2' style='display:inline-block; width:10%'>Asignatura</label>
							<input type='text' style='display:inline-block; width:38%' id='txtasi2' value='$nom_asi' name='txtasi2' required disabled='disabled'/>
							<button type='button' class='bot_for' style='display:inline-block; width:5%' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)' title='Imprimir'><i class='fa fa-print fa-fw'></i></button>
						</li>
					</ul>
				</div>
				<div id='detalle1' class='detalle'>
					<ul>
						<li style='width:3%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.5em;'><label><i class='fas fa-check'></i></label></li>
						<li style='width:70%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Descripción</label></li>
						<li style='width:5%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Per. 1</label></li>
						<li style='width:5%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Per. 2</label></li>
						<li style='width:5%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Per. 3</label></li>
						<li style='width:5%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Per. 4</label></li>
						
					</ul>";
				$obj_bd2->bd_consultar("Select * from m55t where (cod_asi='$asi') and (niv='$niv') order by id");
				$i=0;
				$ult_cod=0;
				while ($i<$obj_bd2->numregistros)
				{	
					$registro2 = $obj_bd2->bd_extraer();
					$id=$registro2['id'];
					$cod=$registro2['cod'];
					$mat_cod=explode("_", $cod);
					$ult_cod=$mat_cod[2];
					$ind_des=stripslashes($registro2['ind_des']);
					$sin_val=$registro2['sin_val'];
					$p1=$registro2['p1'];
					$p2=$registro2['p2'];
					$p3=$registro2['p3'];
					$p4=$registro2['p4'];

					$editar=true;
					/*$obj_bd3->bd_consultar("SELECT per FROM v05t WHERE ind_des='$cod' GROUP BY per");
					if ($obj_bd3->numregistros > 0){
						$editar=false;
						$p1="1";
						$j=0;
						while ($j<$obj_bd3->numregistros)
						{
							$registro3 = $obj_bd3->bd_extraer();
							$per = $registro3['per'];
							switch ($per) {
			            		case '1':
			            			$p1='1';
			            			break;
			            		case '2':
			            			$p2='1';
			            			break;
			            		case '3':
			            			$p3='1';
			            			break;
			            		case '4':
			            			$p4='1';
			            			break;
			            	}
							$j++;
						}
					}
					if($editar==true){
						$obj_bd3->bd_consultar("Select * from v02t where (tem='$cod') limit 1");
						if ($obj_bd3->numregistros > 0)
						{		
							$editar=false;
						}
					}*/
					$texto.="
					<ul style='border:0.1em solid #0CC;'>
						<li style='width:3%;'>";if($editar){$texto.="<input type='checkbox' name='chk".$i."' id='chk".$i."' value='1'  checked><label for='chk".$i."' title='Al desactivar esta casilla el estándar se borrará'><span></span>";}else{$texto.="<i class='fas fa-check'></i><input type='hidden' name='chk".$i."' id='chk".$i."' value='1'>";}
				$texto.="	<input type='hidden' name='txtid".$i."' id='txtid".$i."' value='".$id."'>
							<input type='hidden' name='txtcod".$i."' id='txtcod".$i."' value='".$cod."'>
						</li>
						<li style='width:70%;'><textarea cols='50' id='txtind_des".$i."' name='txtind_des".$i."' title='Descripción' style='width:100%' required>$ind_des</textarea></li>
						<li style='width:5%; text-align: center;'><input type='checkbox' name='chkp1".$i."' id='chkp1".$i."' value='1'";if($p1=='1'){$texto.=" checked";}$texto.="><label for='chkp1".$i."' title='Al activar esta casilla, el estándar se podrá incluir en el período 1'><span></span></label></li>
						<li style='width:5%; text-align: center;'><input type='checkbox' name='chkp2".$i."' id='chkp2".$i."' value='1'";if($p2=='1'){$texto.=" checked";}$texto.="><label for='chkp2".$i."' title='Al activar esta casilla, el estándar se podrá incluir en el período 2'><span></span></label></li>
						<li style='width:5%; text-align: center;'><input type='checkbox' name='chkp3".$i."' id='chkp3".$i."' value='1'";if($p3=='1'){$texto.=" checked";}$texto.="><label for='chkp3".$i."' title='Al activar esta casilla, el estándar se podrá incluir en el período 3'><span></span></label></li>
						<li style='width:5%; text-align: center;'><input type='checkbox' name='chkp4".$i."' id='chkp4".$i."' value='1'";if($p4=='1'){$texto.=" checked";}$texto.="><label for='chkp4".$i."' title='Al activar esta casilla, el estándar se podrá incluir en el período 4'><span></span></label></li>
						
					</ul>";
					
					$i++;
					$ult_cod++;
				}
				$texto.="<input name='txtcon' id='txtcon' type='hidden' value='".$ult_cod."'/>
				</div>
				<div id='detalle3' class='detalle'>
					<ul>
						<li>
							<button type='button' class='bot_for' name = 'agregar' onclick='estandar_crear(&quot;$per_act&quot;,&quot;estándar&quot;)'><i class='fa fa-plus fa-fw'></i> Agregar</button>
							<button type='submit' class='bot_for' name = 'submit'><i class='fas fa-save'></i> Guardar</button>
							<button type='button' class='bot_for' id='cancelar' onclick='abrir_enlace(&quot;$pag2&quot;,&quot;$men_reg&quot;,this.id)'><i class='fas fa-sign-out-alt'></i> Regresar</button>
						</li>
					</ul>
				</div>
			</form>";
			
			}
		return $texto;
	}

	function academico_estandares_digitar_guardar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced_mae=$_SESSION['ced_pro'];
		$per_act=$this->buscar_periodo();
		$niv=$_REQUEST['n'];
		$cod_asi=$_REQUEST['a'];
		
		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd->bd_consultar("SELECT cod_are, agr_niv from m05t where (cod='$cod_asi')");
		if ($obj_bd->numregistros > 0){
			$registro = $obj_bd->bd_extraer();
			$cod_are=$registro['cod_are'];
			$agr_niv=$registro['agr_niv'];
		}

		date_default_timezone_set("America/Bogota");
		$hor_cre=date('H:i', time());
		$fec_cre=date('Y-m-d', time());
		
		$con=$_POST['txtcon'];

		$i=0;
		while ($i<=$con)
		{	
			$chkdes=$_POST['chk'.$i];
			$id=$_POST['txtid'.$i];
			$cod=$_POST['txtcod'.$i];
			$text = str_replace('"', "'", $_POST['txtind_des'.$i]);
			$text = str_replace(';', ",", $text);
			$text = str_replace('#', "Nº", $text);   
			$ind_des=mberegi_replace("[\n|\r|\n\r|\t|\0|\x0B]", " ",$text);
			$ind_des=addslashes(trim($ind_des));
			
			$p1=$_POST['chkp1'.$i];
			$p2=$_POST['chkp2'.$i];
			$p3=$_POST['chkp3'.$i];
			$p4=$_POST['chkp4'.$i];

			if(($p1=='')&&($p2=='')&&($p3=='')&&($p4=='')){
            	switch ($per_act) {
            		case '1':
            			$p1='1';
            			break;
            		case '2':
            			$p2='1';
            			break;
            		case '3':
            			$p3='1';
            			break;
            		case '4':
            			$p4='1';
            			break;
            	}
            }
			
			if($chkdes=='1'){
				if($ind_des!=''){
					if($id!=0){
						$obj_bd = new data ();
						$valores="ind_des='$ind_des', p1='$p1', p2='$p2', p3='$p3', p4='$p4', ced_mod='$ced_mae', fec_mod='$fec_cre', hor_mod='$hor_cre'";
						$condicion="(id='$id')";
						$obj_bd->bd_modificar_cond('m55t',$valores,$condicion);
					}else{
						$obj_bd = new data ();
						$campos="cod, niv, cod_asi, ind_des, p1, p2, p3, p4, ced_cre, fec_cre, hor_cre";
						$valores="'$cod', '$niv', '$cod_asi', '$ind_des', '$p1', '$p2', '$p3', '$p4', '$ced_mae', '$fec_cre', '$hor_cre'";
						$obj_bd->bd_insertar('m55t',$campos,$valores);
					}
				}
			}else{
				$obj_bd = new data ();
				$condicion="(id='$id')";
				$obj_bd->bd_eliminar_cond('m55t',$condicion);
			}
			$i++;
		}
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('academico_estandares');
		print "<script>window.location='page.php?p=$pag'</script>";
	}

	function academico_dba()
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
		
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('academico_dba_digitar');
		$pag4="exportar_dba.php";$pag4_fol="xls/academico/";$pag4_var="";$pag4_nom="Periodos;";
		
		$texto="
		<div id='encabezado'><h2>Derechos Básicos de Aprendizaje (DBA) $ano</h2></div>
		<form action='class/academico/academico_dba_importar.php' method='post' enctype='multipart/form-data'>
			<input name='txtdoc_uid' type='hidden' value='$cedula'/>
			<input name='txtcon' type='hidden' value='0'/>
			<input type='hidden' name='txtfec' id='txtfec' value='$fec'>
			<div id='formulario'>
			  <ul>
				  ";
				if($coo=="1"){
					$texto.="
					<li><label for='chkree'>Coordinador:</label>
						<input type='checkbox' name='chkree' id='chkree' value='1' onChange='cargaNivelesTodos(&quot;cbogrupos&quot;,&quot;$cedula&quot;)'><label for='chkree'><span></span>
					</li>";
				}	
				$texto.="
					<li>
					<label for='cbogrupos'>Nivel:</label>";
				$obj_bd = new data ();
				if($tip=="1"){
					switch ($sec){
						case 0:
							if($ano<2018){
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='2') order by niv, gru");
							}else{
								//$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='5') order by niv, gru");
								$obj_bd->bd_consultar("SELECT m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des FROM (m03t inner join ".$obj_bd->bdatos_gen.".m27t ON ".$obj_bd->bdatos_gen.".m27t.val=m03t.niv) where (m03t.niv>='-4') and (m03t.niv<='5') GROUP BY m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des order by m03t.niv");
							}
							break;
						case 1:
							if($ano<2018){
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='3') and (niv<='5') order by niv, gru");
							}else{
								//$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='6') and (niv<='11') order by niv, gru");
								$obj_bd->bd_consultar("SELECT m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des FROM (m03t inner join ".$obj_bd->bdatos_gen.".m27t ON ".$obj_bd->bdatos_gen.".m27t.val=m03t.niv) where (m03t.niv>='6') and (m03t.niv<='11') GROUP BY m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des order by m03t.niv");
							}
							break;
						case 2:
							if($ano<2018){
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='6') and (niv<='8') order by niv, gru");
							}else{
								//$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");
								$obj_bd->bd_consultar("SELECT m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des FROM (m03t inner join ".$obj_bd->bdatos_gen.".m27t ON ".$obj_bd->bdatos_gen.".m27t.val=m03t.niv) where (m03t.niv>='-4') and (m03t.niv<='11') GROUP BY m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des order by m03t.niv");
							}
							break;
						case 3:
							$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='9') and (niv<='11') order by niv, gru");
							break;
					}
					if ($obj_bd->numregistros > 0){
						$texto.="<select name='cbogrupos' id='cbogrupos' onChange='cargaContenidoNivel(this.id,&quot;$cedula&quot;)'>
								  <option value='0'>Seleccione un nivel...</option>";
						$i=1;
						while ($i<=$obj_bd->numregistros){
							$registro = $obj_bd->bd_extraer();		  
							$niv=$registro[0];
							$gru=$registro[1];
							$texto.="<option value='$niv'>$gru</option>";
							$i=$i+1;
						}
					}
					$obj_bd->bd_consultar("SELECT m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des FROM ((v01t INNER JOIN m03t ON v01t.gru=m03t.gru) inner join ".$obj_bd->bdatos_gen.".m27t ON ".$obj_bd->bdatos_gen.".m27t.val=m03t.niv) WHERE (v01t.ced_pro='$cedula') and (est='1') GROUP BY m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des order by m03t.niv");
					if ($obj_bd->numregistros > 0){		
						$i=1;
						while ($i<=$obj_bd->numregistros){
							$registro = $obj_bd->bd_extraer();		  
							$niv=$registro[0];
							$gru=$registro[1];
							$texto.="<option value='$niv'>$gru</option>";
							$i=$i+1;
						}
					}
				}else{
					//$obj_bd->bd_consultar("SELECT m03t.niv FROM v01t INNER JOIN m03t ON v01t.gru=m03t.gru WHERE (v01t.ced_pro='$cedula') and (est='1') GROUP BY m03t.niv order by m03t.niv");
					$sql="SELECT m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des FROM ((v01t INNER JOIN m03t ON v01t.gru=m03t.gru) inner join ".$obj_bd->bdatos_gen.".m27t ON ".$obj_bd->bdatos_gen.".m27t.val=m03t.niv) WHERE (v01t.ced_pro='$cedula') and (est='1') GROUP BY m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des order by m03t.niv";
					$obj_bd->bd_consultar("SELECT m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des FROM ((v01t INNER JOIN m03t ON v01t.gru=m03t.gru) inner join ".$obj_bd->bdatos_gen.".m27t ON ".$obj_bd->bdatos_gen.".m27t.val=m03t.niv) WHERE (v01t.ced_pro='$cedula') and (est='1') GROUP BY m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des order by m03t.niv");
					//$texto.=$sql;
					if ($obj_bd->numregistros > 0){		
						$texto.="<select name='cbogrupos' id='cbogrupos' onChange='cargaContenidoNivel(this.id,&quot;$cedula&quot;)'>
								  <option value=''>Seleccione un nivel...</option>";
						$i=1;
						while ($i<=$obj_bd->numregistros){
							$registro = $obj_bd->bd_extraer();		  
							$niv=$registro[0];
							$gru=$registro[1];
							$texto.="<option value='$niv'>$gru</option>";
							$i=$i+1;
						}
					}
					else{
						$texto.= "<select disabled='disabled' name='cbogrupos' id='cbogrupos'>";		
						$texto.= "<option value=''>No hay Niveles...</option>";
					}
				}
				$texto.="</select>
						 
					</li>
					<li>
						<label for='cboasignaturas'>Asignatura:</label>
						<select disabled='disabled' name='cboasignaturas' id='cboasignaturas'>
						 	<option value=''>Seleccione una asignatura...</option>
						</select>
					</li>					
					<li><br></li>";
		$texto.="</ul>
			</div>
			<div id='encabezado'><h2></h2></div>
			<div id='formulario' style='text-align:left;'>	
				<ul>
					<li>";			
		$texto.="		<button type='button' class='bot_for' name = 'btnplaneador_maestro' onclick='validar_all_cbo_nivel(&quot;$pag&quot;)'><i class='fa fa-indent fa-fw'></i>Ingresar</button>";
		if(($fec<=$fec_cie)||($coo=="1"))
		{			
			$texto.="	<button type='button' class='bot_for' id='subir' onclick='upload_crear()'><i class='fa fa-upload fa-fw'></i> Importar</button>";
		}
		$texto.="		<button type='button' class='bot_for' id='btndescargar' name='btndescargar' onclick='descargar(&quot;$pag4&quot;,&quot;$pag4_fol&quot;,&quot;$pag4_var&quot;,&quot;$pag4_nom&quot;)'><i class='fa fa-download fa-fw'></i>Descargar</button>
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

	function academico_dba_digitar()
      { 		  
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];

		$per_act=$this->buscar_periodo();
		if($_REQUEST["cp"]){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$niv=$var_cp[0];
			$asi=$var_cp[1];
		}else{
			$niv=$_REQUEST['g'];
			$asi=$_REQUEST['a'];			
		}

		$cp=$niv.";".$asi.";";
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('academico_dba_digitar_guardar');
		$pag2=$obj_fun->encrypt('academico_dba');
		$pag3="pdf/inf_ind.php";

		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());	
		
		$obj_bd = new data ();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from m27t where (val='$niv')");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$nom_niv = $registro['des'];
		}
		$obj_bd = new data ();
		$obj_bd2 = new data ();
		$obj_bd3 = new data ();

		$obj_bd->bd_consultar("Select * from m05t where (cod='$asi')");
		if ($obj_bd->numregistros > 0)
		{		
			$registro = $obj_bd->bd_extraer();
			$nom_asi=$registro['des'];
			$texto="<div id='superior_lista'>";
			$texto.="<div id='superior_lista_boton1'></div>
					 <div id='superior_lista_boton2'></div>
			";
			$texto.="</div>";		
			$men_reg="¿Salir sin guardar cambios?";
			$texto .= "
			<div id='encabezado'><h2>Derechos Básicos de Aprendizaje (DBA) $ano</h2></div>
			<form name='frmdig_pla' action='page.php?p=$pag&n=$niv&a=$asi' method='post' enctype='multipart/form-data'>
				<input name='txtced' type='hidden' value='$ced'/>
				<input name='txthoy' type='hidden' value='$fec'/>
				<input name='txtniv' type='hidden' value='$niv'/>
				<input name='txtasi' type='hidden' value='$asi'/>
				<div id='formulario'>
					<ul>
						<li>
							<label for='txtgru2' style='display:inline-block; width:10%'>Nivel</label>
							<input type='text' style='display:inline-block; width:33%' id='txtgru2' value='$nom_niv' name='txtgru2' required disabled='disabled'/>
							<label for='txtasi2' style='display:inline-block; width:10%'>Asignatura</label>
							<input type='text' style='display:inline-block; width:38%' id='txtasi2' value='$nom_asi' name='txtasi2' required disabled='disabled'/>
							<button type='button' class='bot_for' style='display:inline-block; width:5%' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)' title='Imprimir'><i class='fa fa-print fa-fw'></i></button>
						</li>
					</ul>
				</div>
				<div id='detalle1' class='detalle'>
					<ul>
						<li style='width:3%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.5em;'><label><i class='fas fa-check'></i></label></li>
						<li style='width:70%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Descripción</label></li>
						<li style='width:5%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Per. 1</label></li>
						<li style='width:5%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Per. 2</label></li>
						<li style='width:5%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Per. 3</label></li>
						<li style='width:5%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Per. 4</label></li>
					</ul>";
				$obj_bd2->bd_consultar("Select * from m56t where (cod_asi='$asi') and (niv='$niv') order by id");
				$i=0;
				$ult_cod=0;
				while ($i<$obj_bd2->numregistros)
				{	
					$registro2 = $obj_bd2->bd_extraer();
					$id=$registro2['id'];
					$cod=$registro2['cod'];
					$mat_cod=explode("_", $cod);
					$ult_cod=$mat_cod[2];
					$ind_des=stripslashes($registro2['ind_des']);
					$sin_val=$registro2['sin_val'];
					$p1=$registro2['p1'];
					$p2=$registro2['p2'];
					$p3=$registro2['p3'];
					$p4=$registro2['p4'];

					$editar=true;
					/*$obj_bd3->bd_consultar("SELECT per FROM v05t WHERE ind_des='$cod' GROUP BY per");
					if ($obj_bd3->numregistros > 0){
						$editar=false;
						$p1="1";
						$j=0;
						while ($j<$obj_bd3->numregistros)
						{
							$registro3 = $obj_bd3->bd_extraer();
							$per = $registro3['per'];
							switch ($per) {
			            		case '1':
			            			$p1='1';
			            			break;
			            		case '2':
			            			$p2='1';
			            			break;
			            		case '3':
			            			$p3='1';
			            			break;
			            		case '4':
			            			$p4='1';
			            			break;
			            	}
							$j++;
						}
					}
					if($editar==true){
						$obj_bd3->bd_consultar("Select * from v02t where (tem='$cod') limit 1");
						if ($obj_bd3->numregistros > 0)
						{		
							$editar=false;
						}
					}*/
					$texto.="
					<ul style='border:0.1em solid #0CC;'>
						<li style='width:3%;'>";if($editar){$texto.="<input type='checkbox' name='chk".$i."' id='chk".$i."' value='1'  checked><label for='chk".$i."' title='Al desactivar esta casilla el indicador se borrará'><span></span>";}else{$texto.="<i class='fas fa-check'></i><input type='hidden' name='chk".$i."' id='chk".$i."' value='1'>";}
				$texto.="	<input type='hidden' name='txtid".$i."' id='txtid".$i."' value='".$id."'>
							<input type='hidden' name='txtcod".$i."' id='txtcod".$i."' value='".$cod."'>
						</li>
						<li style='width:70%;'><textarea cols='50' id='txtind_des".$i."' name='txtind_des".$i."' title='Descripción' style='width:100%' required>$ind_des</textarea></li>
						<li style='width:5%; text-align: center;'><input type='checkbox' name='chkp1".$i."' id='chkp1".$i."' value='1'";if($p1=='1'){$texto.=" checked";}$texto.="><label for='chkp1".$i."' title='Al activar esta casilla, el DBA se podrá incluir en el período 1'><span></span></label></li>
						<li style='width:5%; text-align: center;'><input type='checkbox' name='chkp2".$i."' id='chkp2".$i."' value='1'";if($p2=='1'){$texto.=" checked";}$texto.="><label for='chkp2".$i."' title='Al activar esta casilla, el DBA se podrá incluir en el período 2'><span></span></label></li>
						<li style='width:5%; text-align: center;'><input type='checkbox' name='chkp3".$i."' id='chkp3".$i."' value='1'";if($p3=='1'){$texto.=" checked";}$texto.="><label for='chkp3".$i."' title='Al activar esta casilla, el DBA se podrá incluir en el período 3'><span></span></label></li>
						<li style='width:5%; text-align: center;'><input type='checkbox' name='chkp4".$i."' id='chkp4".$i."' value='1'";if($p4=='1'){$texto.=" checked";}$texto.="><label for='chkp4".$i."' title='Al activar esta casilla, el DBA se podrá incluir en el período 4'><span></span></label></li>
					</ul>";
					
					$i++;
					$ult_cod++;
				}
				$texto.="<input name='txtcon' id='txtcon' type='hidden' value='".$ult_cod."'/>
				</div>
				<div id='detalle3' class='detalle'>
					<ul>
						<li>
							<button type='button' class='bot_for' name = 'agregar' onclick='estandar_crear(&quot;$per_act&quot;,&quot;DBA&quot;)'><i class='fa fa-plus fa-fw'></i> Agregar</button>
							<button type='submit' class='bot_for' name = 'submit'><i class='fas fa-save'></i> Guardar</button>
							<button type='button' class='bot_for' id='cancelar' onclick='abrir_enlace(&quot;$pag2&quot;,&quot;$men_reg&quot;,this.id)'><i class='fas fa-sign-out-alt'></i> Regresar</button>
						</li>
					</ul>
				</div>
			</form>";
			
			}
		return $texto;
	}

	function academico_dba_digitar_guardar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced_mae=$_SESSION['ced_pro'];
		$per_act=$this->buscar_periodo();
		$niv=$_REQUEST['n'];
		$cod_asi=$_REQUEST['a'];
		
		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd->bd_consultar("SELECT cod_are, agr_niv from m05t where (cod='$cod_asi')");
		if ($obj_bd->numregistros > 0){
			$registro = $obj_bd->bd_extraer();
			$cod_are=$registro['cod_are'];
			$agr_niv=$registro['agr_niv'];
		}

		date_default_timezone_set("America/Bogota");
		$hor_cre=date('H:i', time());
		$fec_cre=date('Y-m-d', time());
		
		$con=$_POST['txtcon'];

		$i=0;
		while ($i<=$con)
		{	
			$chkdes=$_POST['chk'.$i];
			$id=$_POST['txtid'.$i];
			$cod=$_POST['txtcod'.$i];
			$text = str_replace('"', "'", $_POST['txtind_des'.$i]);
			$text = str_replace(';', ",", $text);
			$text = str_replace('#', "Nº", $text);   
			$ind_des=mberegi_replace("[\n|\r|\n\r|\t|\0|\x0B]", " ",$text);
			$ind_des=addslashes(trim($ind_des));
			
			$p1=$_POST['chkp1'.$i];
			$p2=$_POST['chkp2'.$i];
			$p3=$_POST['chkp3'.$i];
			$p4=$_POST['chkp4'.$i];

			if(($p1=='')&&($p2=='')&&($p3=='')&&($p4=='')){
            	switch ($per_act) {
            		case '1':
            			$p1='1';
            			break;
            		case '2':
            			$p2='1';
            			break;
            		case '3':
            			$p3='1';
            			break;
            		case '4':
            			$p4='1';
            			break;
            	}
            }
			
			if($chkdes=='1'){
				if($ind_des!=''){
					if($id!=0){
						$obj_bd = new data ();
						$valores="ind_des='$ind_des', p1='$p1', p2='$p2', p3='$p3', p4='$p4', ced_mod='$ced_mae', fec_mod='$fec_cre', hor_mod='$hor_cre'";
						$condicion="(id='$id')";
						$obj_bd->bd_modificar_cond('m56t',$valores,$condicion);
					}else{
						$obj_bd = new data ();
						$campos="cod, niv, cod_asi, ind_des, p1, p2, p3, p4, ced_cre, fec_cre, hor_cre";
						$valores="'$cod', '$niv', '$cod_asi', '$ind_des', '$p1', '$p2', '$p3', '$p4', '$ced_mae', '$fec_cre', '$hor_cre'";
						$obj_bd->bd_insertar('m56t',$campos,$valores);
					}
				}
			}else{
				$obj_bd = new data ();
				$condicion="(id='$id')";
				$obj_bd->bd_eliminar_cond('m56t',$condicion);
			}
			$i++;
		}
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('academico_dba');
		print "<script>window.location='page.php?p=$pag'</script>";
	}

	function academico_indicadores()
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
		
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('academico_indicadores_digitar');
		$pag4="exportar_indicadores.php";$pag4_fol="xls/academico/";$pag4_var="";$pag4_nom="Periodos;";
		
		$texto="
		<div id='encabezado'><h2>Indicadores de Desempeño $ano</h2></div>
		<form action='class/academico/academico_indicadores_importar.php' method='post' enctype='multipart/form-data'>
			<input name='txtdoc_uid' type='hidden' value='$cedula'/>
			<input name='txtcon' type='hidden' value='0'/>
			<input type='hidden' name='txtfec' id='txtfec' value='$fec'>
			<div id='formulario'>
			  <ul>
				  ";
				if($coo=="1"){
					$texto.="
					<li><label for='chkree'>Coordinador:</label>
						<input type='checkbox' name='chkree' id='chkree' value='1' onChange='cargaNivelesTodos(&quot;cbogrupos&quot;,&quot;$cedula&quot;)'><label for='chkree'><span></span>
					</li>";
				}	
				$texto.="
					<li>
					<label for='cbogrupos'>Nivel:</label>";
				$obj_bd = new data ();
				if($tip=="1"){
					switch ($sec){
						case 0:
							if($ano<2018){
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='2') order by niv, gru");
							}else{
								//$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='5') order by niv, gru");
								$obj_bd->bd_consultar("SELECT m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des FROM (m03t inner join ".$obj_bd->bdatos_gen.".m27t ON ".$obj_bd->bdatos_gen.".m27t.val=m03t.niv) where (m03t.niv>='-4') and (m03t.niv<='5') GROUP BY m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des order by m03t.niv");
							}
							break;
						case 1:
							if($ano<2018){
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='3') and (niv<='5') order by niv, gru");
							}else{
								//$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='6') and (niv<='11') order by niv, gru");
								$obj_bd->bd_consultar("SELECT m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des FROM (m03t inner join ".$obj_bd->bdatos_gen.".m27t ON ".$obj_bd->bdatos_gen.".m27t.val=m03t.niv) where (m03t.niv>='6') and (m03t.niv<='11') GROUP BY m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des order by m03t.niv");
							}
							break;
						case 2:
							if($ano<2018){
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='6') and (niv<='8') order by niv, gru");
							}else{
								//$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");
								$obj_bd->bd_consultar("SELECT m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des FROM (m03t inner join ".$obj_bd->bdatos_gen.".m27t ON ".$obj_bd->bdatos_gen.".m27t.val=m03t.niv) where (m03t.niv>='-4') and (m03t.niv<='11') GROUP BY m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des order by m03t.niv");
							}
							break;
						case 3:
							$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='9') and (niv<='11') order by niv, gru");
							break;
					}
					if ($obj_bd->numregistros > 0){
						$texto.="<select name='cbogrupos' id='cbogrupos' onChange='cargaContenidoNivel(this.id,&quot;$cedula&quot;)'>
								  <option value='0'>Seleccione un nivel...</option>";
						$i=1;
						while ($i<=$obj_bd->numregistros){
							$registro = $obj_bd->bd_extraer();		  
							$niv=$registro[0];
							$gru=$registro[1];
							$texto.="<option value='$niv'>$gru</option>";
							$i=$i+1;
						}
					}
					$obj_bd->bd_consultar("SELECT m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des FROM ((v01t INNER JOIN m03t ON v01t.gru=m03t.gru) inner join ".$obj_bd->bdatos_gen.".m27t ON ".$obj_bd->bdatos_gen.".m27t.val=m03t.niv) WHERE (v01t.ced_pro='$cedula') and (est='1') GROUP BY m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des order by m03t.niv");
					if ($obj_bd->numregistros > 0){		
						$i=1;
						while ($i<=$obj_bd->numregistros){
							$registro = $obj_bd->bd_extraer();		  
							$niv=$registro[0];
							$gru=$registro[1];
							$texto.="<option value='$niv'>$gru</option>";
							$i=$i+1;
						}
					}
				}else{
					//$obj_bd->bd_consultar("SELECT m03t.niv FROM v01t INNER JOIN m03t ON v01t.gru=m03t.gru WHERE (v01t.ced_pro='$cedula') and (est='1') GROUP BY m03t.niv order by m03t.niv");
					$sql="SELECT m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des FROM ((v01t INNER JOIN m03t ON v01t.gru=m03t.gru) inner join ".$obj_bd->bdatos_gen.".m27t ON ".$obj_bd->bdatos_gen.".m27t.val=m03t.niv) WHERE (v01t.ced_pro='$cedula') and (est='1') GROUP BY m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des order by m03t.niv";
					$obj_bd->bd_consultar("SELECT m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des FROM ((v01t INNER JOIN m03t ON v01t.gru=m03t.gru) inner join ".$obj_bd->bdatos_gen.".m27t ON ".$obj_bd->bdatos_gen.".m27t.val=m03t.niv) WHERE (v01t.ced_pro='$cedula') and (est='1') GROUP BY m03t.niv, ".$obj_bd->bdatos_gen.".m27t.des order by m03t.niv");
					//$texto.=$sql;
					if ($obj_bd->numregistros > 0){		
						$texto.="<select name='cbogrupos' id='cbogrupos' onChange='cargaContenidoNivel(this.id,&quot;$cedula&quot;)'>
								  <option value=''>Seleccione un nivel...</option>";
						$i=1;
						while ($i<=$obj_bd->numregistros){
							$registro = $obj_bd->bd_extraer();		  
							$niv=$registro[0];
							$gru=$registro[1];
							$texto.="<option value='$niv'>$gru</option>";
							$i=$i+1;
						}
					}
					else{
						$texto.= "<select disabled='disabled' name='cbogrupos' id='cbogrupos'>";		
						$texto.= "<option value=''>No hay Niveles...</option>";
					}
				}
				$texto.="</select>
						 
					</li>
					<li>
						<label for='cboasignaturas'>Asignatura:</label>
						<select disabled='disabled' name='cboasignaturas' id='cboasignaturas'>
						 	<option value=''>Seleccione una asignatura...</option>
						</select>
					</li>					
					<li><br></li>";
		$texto.="</ul>
			</div>
			<div id='encabezado'><h2></h2></div>
			<div id='formulario' style='text-align:left;'>	
				<ul>
					<li>";			
		$texto.="		<button type='button' class='bot_for' name = 'btnplaneador_maestro' onclick='validar_all_cbo_nivel(&quot;$pag&quot;)'><i class='fa fa-indent fa-fw'></i>Ingresar</button>";
		if(($fec<=$fec_cie)||($coo=="1"))
		{			
			$texto.="	<button type='button' class='bot_for' id='subir' onclick='upload_crear()'><i class='fa fa-upload fa-fw'></i> Importar</button>";
		}
		$texto.="		<button type='button' class='bot_for' id='btndescargar' name='btndescargar' onclick='descargar(&quot;$pag4&quot;,&quot;$pag4_fol&quot;,&quot;$pag4_var&quot;,&quot;$pag4_nom&quot;)'><i class='fa fa-download fa-fw'></i>Descargar</button>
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

	function academico_indicadores_digitar()
      { 		  
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];

		$per_act=$this->buscar_periodo();
		if($_REQUEST["cp"]){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$niv=$var_cp[0];
			$asi=$var_cp[1];
		}else{
			$niv=$_REQUEST['g'];
			$asi=$_REQUEST['a'];			
		}

		$cp=$niv.";".$asi.";";
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('academico_indicadores_digitar_guardar');
		$pag2=$obj_fun->encrypt('academico_indicadores');
		$pag3="pdf/inf_ind.php";

		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());	
		
		$obj_bd = new data ();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from m27t where (val='$niv')");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$nom_niv = $registro['des'];
		}
		$obj_bd = new data ();
		$obj_bd2 = new data ();
		$obj_bd3 = new data ();

		$obj_bd->bd_consultar("Select * from m05t where (cod='$asi')");
		if ($obj_bd->numregistros > 0)
		{		
			$registro = $obj_bd->bd_extraer();
			$nom_asi=$registro['des'];
			$texto="<div id='superior_lista'>";
			$texto.="<div id='superior_lista_boton1'></div>
					 <div id='superior_lista_boton2'></div>
			";
			$texto.="</div>";		
			$men_reg="¿Salir sin guardar cambios?";
			$texto .= "
			<div id='encabezado'><h2>Indicadores de Desempeño $ano</h2></div>
			<form name='frmdig_pla' action='page.php?p=$pag&n=$niv&a=$asi' method='post' enctype='multipart/form-data'>
				<input name='txtced' type='hidden' value='$ced'/>
				<input name='txthoy' type='hidden' value='$fec'/>
				<input name='txtniv' type='hidden' value='$niv'/>
				<input name='txtasi' type='hidden' value='$asi'/>
				<div id='formulario'>
					<ul>
						<li>
							<label for='txtgru2' style='display:inline-block; width:10%'>Nivel</label>
							<input type='text' style='display:inline-block; width:33%' id='txtgru2' value='$nom_niv' name='txtgru2' required disabled='disabled'/>
							<label for='txtasi2' style='display:inline-block; width:10%'>Asignatura</label>
							<input type='text' style='display:inline-block; width:38%' id='txtasi2' value='$nom_asi' name='txtasi2' required disabled='disabled'/>
							<button type='button' class='bot_for' style='display:inline-block; width:5%' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)' title='Imprimir'><i class='fa fa-print fa-fw'></i></button>
						</li>
					</ul>
				</div>
				<div id='detalle1' class='detalle'>
					<ul>
						<li style='width:3%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.5em;'><label><i class='fas fa-check'></i></label></li>
						<li style='width:55%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Indicador de Desempe&ntilde;o</label></li>
						<li style='width:5%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Per. 1</label></li>
						<li style='width:5%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Per. 2</label></li>
						<li style='width:5%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Per. 3</label></li>
						<li style='width:5%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Per. 4</label></li>
						<li style='width:10%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Sin Valoraciones</label></li>
						<li style='width:10%; background:#bfc5ff; text-align:center; border:0.1em solid #92852E; border-radius:0.25em;'><label>Solo Inclusión</label></li>
					</ul>";
				$obj_bd2->bd_consultar("Select * from v38t where (cod_asi='$asi') and (niv='$niv') order by id");
				$i=0;
				$ult_cod=0;
				while ($i<$obj_bd2->numregistros)
				{	
					$registro2 = $obj_bd2->bd_extraer();
					$id=$registro2['id'];
					$cod=$registro2['cod'];
					$mat_cod=explode("_", $cod);
					$ult_cod=$mat_cod[2];
					$ind_des=stripslashes($registro2['ind_des']);
					$sin_val=$registro2['sin_val'];
					$inc=$registro2['inc'];
					$p1=$registro2['p1'];
					$p2=$registro2['p2'];
					$p3=$registro2['p3'];
					$p4=$registro2['p4'];

					$editar=true;
					$obj_bd3->bd_consultar("SELECT per FROM v05t WHERE ind_des='$cod' GROUP BY per");
					if ($obj_bd3->numregistros > 0){
						$editar=false;
						//$p1="1";
						$j=0;
						while ($j<$obj_bd3->numregistros)
						{
							$registro3 = $obj_bd3->bd_extraer();
							$per = $registro3['per'];
							switch ($per) {
			            		case '1':
			            			$p1='1';
			            			break;
			            		case '2':
			            			$p2='1';
			            			break;
			            		case '3':
			            			$p3='1';
			            			break;
			            		case '4':
			            			$p4='1';
			            			break;
			            	}
							$j++;
						}
					}
					if($editar==true){
						$obj_bd3->bd_consultar("Select * from v02t where (tem='$cod') limit 1");
						if ($obj_bd3->numregistros > 0)
						{		
							$editar=false;
						}
					}
					$texto.="
					<ul style='border:0.1em solid #0CC;'>
						<li style='width:3%;'>";if($editar){$texto.="<input type='checkbox' name='chk".$i."' id='chk".$i."' value='1'  checked><label for='chk".$i."' title='Al desactivar esta casilla el indicador se borrará'><span></span>";}else{$texto.="<i class='fas fa-check'></i><input type='hidden' name='chk".$i."' id='chk".$i."' value='1'>";}
				$texto.="	<input type='hidden' name='txtid".$i."' id='txtid".$i."' value='".$id."'>
							<input type='hidden' name='txtcod".$i."' id='txtcod".$i."' value='".$cod."'>
						</li>
						<li style='width:55%;'><textarea cols='50' id='txtind_des".$i."' name='txtind_des".$i."' title='Digite el Indicador de Desempeño' style='width:100%' required>$ind_des</textarea></li>
						<li style='width:5%; text-align: center;'><input type='checkbox' name='chkp1".$i."' id='chkp1".$i."' value='1'";if($p1=='1'){$texto.=" checked";}$texto.="><label for='chkp1".$i."' title='Al activar esta casilla, el indicador se podrá incluir en el período 1'><span></span></label></li>
						<li style='width:5%; text-align: center;'><input type='checkbox' name='chkp2".$i."' id='chkp2".$i."' value='1'";if($p2=='1'){$texto.=" checked";}$texto.="><label for='chkp2".$i."' title='Al activar esta casilla, el indicador se podrá incluir en el período 2'><span></span></label></li>
						<li style='width:5%; text-align: center;'><input type='checkbox' name='chkp3".$i."' id='chkp3".$i."' value='1'";if($p3=='1'){$texto.=" checked";}$texto.="><label for='chkp3".$i."' title='Al activar esta casilla, el indicador se podrá incluir en el período 3'><span></span></label></li>
						<li style='width:5%; text-align: center;'><input type='checkbox' name='chkp4".$i."' id='chkp4".$i."' value='1'";if($p4=='1'){$texto.=" checked";}$texto.="><label for='chkp4".$i."' title='Al activar esta casilla, el indicador se podrá incluir en el período 4'><span></span></label></li>
						<li style='width:10%; text-align: center;'><input type='checkbox' name='chksin_val".$i."' id='chksin_val".$i."' value='1'";if($sin_val=='1'){$texto.=" checked";}$texto.="><label for='chksin_val".$i."' title='Al activar esta casilla, el indicador irá directamente al boletín sin requerir valoraciones'><span></span></label></li>
						<li style='width:10%; text-align: center;'><input type='checkbox' name='chkinc".$i."' id='chkinc".$i."' value='1'";if($inc=='1'){$texto.=" checked";}$texto.="><label for='chkinc".$i."' title='Al activar esta casilla, el indicador será usado solo para inclusión'><span></span></label></li>
					</ul>";
					
					$i++;
					$ult_cod++;
				}
				$texto.="<input name='txtcon' id='txtcon' type='hidden' value='".$ult_cod."'/>
				</div>
				<div id='detalle3' class='detalle'>
					<ul>
						<li>
							<button type='button' class='bot_for' name = 'agregar' onclick='indicador_crear(&quot;$per_act&quot;)'><i class='fa fa-plus fa-fw'></i> Agregar</button>
							<button type='submit' class='bot_for' name = 'submit'><i class='fas fa-save'></i> Guardar</button>
							<button type='button' class='bot_for' id='cancelar' onclick='abrir_enlace(&quot;$pag2&quot;,&quot;$men_reg&quot;,this.id)'><i class='fas fa-sign-out-alt'></i> Regresar</button>
						</li>
					</ul>
				</div>
			</form>";
			
			}
		return $texto;
	}

	function academico_indicadores_digitar_guardar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced_mae=$_SESSION['ced_pro'];
		$per_act=$this->buscar_periodo();
		$niv=$_REQUEST['n'];
		$cod_asi=$_REQUEST['a'];
		
		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd->bd_consultar("SELECT cod_are, agr_niv from m05t where (cod='$cod_asi')");
		if ($obj_bd->numregistros > 0){
			$registro = $obj_bd->bd_extraer();
			$cod_are=$registro['cod_are'];
			$agr_niv=$registro['agr_niv'];
		}

		date_default_timezone_set("America/Bogota");
		$hor_cre=date('H:i', time());
		$fec_cre=date('Y-m-d', time());
		
		$con=$_POST['txtcon'];

		$i=0;
		while ($i<=$con)
		{	
			$chkdes=$_POST['chk'.$i];
			$id=$_POST['txtid'.$i];
			$cod=$_POST['txtcod'.$i];
			$text = str_replace('"', "'", $_POST['txtind_des'.$i]);
			$text = str_replace(';', ",", $text);
			$text = str_replace('#', "Nº", $text);   
			$ind_des=mberegi_replace("[\n|\r|\n\r|\t|\0|\x0B]", " ",$text);
			$ind_des=addslashes(trim($ind_des));
			
			$p1=$_POST['chkp1'.$i];
			$p2=$_POST['chkp2'.$i];
			$p3=$_POST['chkp3'.$i];
			$p4=$_POST['chkp4'.$i];

			$sin_val=$_POST['chksin_val'.$i];
			$inc=$_POST['chkinc'.$i];

			$obj_bd1->bd_consultar("SELECT per FROM v05t WHERE ind_des='$cod' GROUP BY per");
			if ($obj_bd1->numregistros > 0){
				//$p1="1";
				$j=0;
				while ($j<$obj_bd1->numregistros)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$per = $registro1['per'];
					switch ($per) {
	            		case '1':
	            			$p1='1';
	            			break;
	            		case '2':
	            			$p2='1';
	            			break;
	            		case '3':
	            			$p3='1';
	            			break;
	            		case '4':
	            			$p4='1';
	            			break;
	            	}
					$j++;
				}
			}

			if(($p1=='')&&($p2=='')&&($p3=='')&&($p4=='')&&($inc=='')){
            	switch ($per_act) {
            		case '1':
            			$p1='1';
            			break;
            		case '2':
            			$p2='1';
            			break;
            		case '3':
            			$p3='1';
            			break;
            		case '4':
            			$p4='1';
            			break;
            	}
            }
			
			if($chkdes=='1'){
				if($ind_des!=''){
					if($id!=0){
						$valores="ind_des='$ind_des', p1='$p1', p2='$p2', p3='$p3', p4='$p4', sin_val='$sin_val', inc='$inc', ced_mod='$ced_mae', fec_mod='$fec_cre', hor_mod='$hor_cre'";
						$condicion="(id='$id')";
						$obj_bd->bd_modificar_cond('v38t',$valores,$condicion);						
					}else{
						$obj_bd = new data ();
						$obj_bd1->bd_consultar("SELECT id, ind_des from v38t where (ind_des='$ind_des') and (cod_asi='$cod_asi') and (niv='$niv')");
						if ($obj_bd1->numregistros == 0){
							$obj_bd = new data ();
							$campos="cod, niv, cod_asi, ind_des, p1, p2, p3, p4, sin_val, inc, ced_cre, fec_cre, hor_cre";
							$valores="'$cod', '$niv', '$cod_asi', '$ind_des', '$p1', '$p2', '$p3', '$p4', '$sin_val','$inc', '$ced_mae', '$fec_cre', '$hor_cre'";
							$obj_bd->bd_insertar('v38t',$campos,$valores);
						}else{
							$registro = $obj_bd1->bd_extraer();
							$id_ant = $registro['id'];

							$valores="ind_des='$ind_des'";
							if($p1=='1'){$valores.=", p1='$p1'";}
							if($p2=='1'){$valores.=", p2='$p2'";}
							if($p3=='1'){$valores.=", p3='$p3'";}
							if($p4=='1'){$valores.=", p4='$p4'";}
							$valores.=", sin_val='$sin_val', inc='$inc'";
							$valores.=", ced_mod='$ced_mae', fec_mod='$fec_cre', hor_mod='$hor_cre'";
							$condicion="(id='$id_ant')";
							$obj_bd->bd_modificar_cond('v38t',$valores,$condicion);
						}
					}
				}
			}else{
				if($id!=0){
					$obj_bd1->bd_consultar("SELECT ind_des from v05t where (ind_des='$cod')");
					if ($obj_bd1->numregistros == 0){
						$obj_bd = new data ();
						$condicion="(id='$id')";
						$obj_bd->bd_eliminar_cond('v38t',$condicion);
					}
				}
			}
			$i++;
		}
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('academico_indicadores');
		print "<script>window.location='page.php?p=$pag'</script>";
	}

	function academico_planeador()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$cedula=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		$rec=$_SESSION['rec'];
		$fec_cie=$_SESSION['fec_cie'];
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$per_act=$this->buscar_periodo();
		
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('academico_planeador_digitar');
		$pag1=$obj_fun->encrypt('academico_planeador_notas');
		$pag2=$obj_fun->encrypt('academico_planeador_area');
		$pag3=$obj_fun->encrypt('academico_planeador_notas_no_100');
		$pag4="exportar_planeador.php";$pag4_fol="xls/academico/";$pag4_var="cboperiodo;";$pag4_nom="Periodos;";
		$pag5=$obj_fun->encrypt('academico_planeador_indicadores');
		
		$texto="
		<div id='encabezado'><h2>Planeador Diario de Clases $ano</h2></div>
		<form action='class/academico/academico_planeador_importar.php' method='post' enctype='multipart/form-data'>
			<input name='txtdoc_uid' type='hidden' value='$cedula'/>
			<input name='txtcon' type='hidden' value='0'/>
			<input type='hidden' name='txtfec' id='txtfec' value='$fec'>
			<div id='formulario'>
			  <ul>
				  <li>
					  <label for='cboperiodo'>Período:</label>
					  <select name='cboperiodo' id='cboperiodo' onChange='mostrar_importar(this.id,&quot;$per_act&quot;,&quot;$fec&quot;,&quot;$fec_cie&quot;)'>";
							for($i=1;$i<=4;$i++){
								$texto.="<option value='".$i."'";if($i==$per_act){$texto.=" selected";}$texto.=">".$i."° período</option>";	
							}
							
						$texto.="
						</select>						
					</li>
					<li>
						<label for='cbogrupos'>Grupo:</label>";
				$obj_bd = new data ();
				if($tip=="1"){
					switch ($sec){
						case 0:
							if($ano<2018){
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='2') order by niv, gru");
							}else{
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='5') order by niv, gru");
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
							if($ano<2018){
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='6') and (niv<='8') order by niv, gru");
							}else{
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");
							}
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
					if(($coo=="1")||($rec=="1")){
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
						}else{
							$texto.= "<select disabled='disabled' name='cbogrupos' id='cbogrupos'>";		
							$texto.= "<option value='0'>No hay grupos...</option>";
						}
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
					<li><br></li>";
		$texto.="</ul>
			</div>
			<div id='encabezado'><h2></h2></div>
			<div id='formulario' style='text-align:left;'>	
				<ul>
					<li>";			
		$texto.="		<button type='button' class='bot_for' name = 'btnplaneador_maestro' onclick='validar_all_cbo(&quot;$pag&quot;)'><i class='fa fa-indent fa-fw'></i>Ingresar</button>";
		if(($fec<=$fec_cie)||($coo=="1")){			
			$texto.="	<button type='button' class='bot_for' id='btnsubir' style='visibility:visible;' onclick='upload_crear()'><i class='fa fa-upload fa-fw'></i> Importar</button>";
		}else{			
			$texto.="	<button type='button' class='bot_for' id='btnsubir' style='visibility:hidden;' onclick='upload_crear()'><i class='fa fa-upload fa-fw'></i> Importar</button>";
		}

		$texto.="		<button type='button' class='bot_for' id='btndescargar' name='btndescargar' onclick='descargar(&quot;$pag4&quot;,&quot;$pag4_fol&quot;,&quot;$pag4_var&quot;,&quot;$pag4_nom&quot;)'><i class='fa fa-download fa-fw'></i>Descargar</button>
				 		<button type='button' class='bot_for' name = 'btnplaneador_notas' onclick='validar_all_cbo(&quot;$pag1&quot;)'><i class='fa fa-book fa-fw'></i>Notas</button>
				 		<button type='button' class='bot_for' name = 'btnplaneador_maestro' onclick='validar_all_cbo(&quot;$pag5&quot;)'><i class='fa fa-comment fa-fw'></i>Indicadores</button>";
		if(($jef_dep=="1")||($coo=="1")||($rec=="1")){
			$texto.="	<button type='button' class='bot_for' name = 'btnplaneador_area' onclick='abrir_enlace(&quot;$pag2&quot;)'><i class='fa fa-users fa-fw'></i>Área</button>";
		}
		if(($coo=="1")||($rec=="1")){
			$texto.="	<button type='button' class='bot_for' name = 'btnplaneador_area' onclick='validar_per(&quot;$pag3&quot;)'><i class='fa fa-print fa-fw'></i>Notas < 100%</button>";
			
		}	$texto.="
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

    function academico_planeador_digitar()
      { 		  
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		$fec_cie=$_SESSION['fec_cie'];

		$per_act=$this->buscar_periodo();
		if($_REQUEST["cp"]){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$gru=$var_cp[0];
			$per=$var_cp[1];
			$asi=$var_cp[2];
		}else{
			$per=$_REQUEST['per'];
			$gru=$_REQUEST['g'];
			$asi=$_REQUEST['a'];			
		}

		$cp=$gru.";".$per.";".$asi.";";
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('academico_planeador_digitar_guardar');
		$pag2=$obj_fun->encrypt('academico_planeador');
		$pag3="pdf/inf_pla.php";

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		
		$fec_act=date('Y-m-d', time());
		$dia_ano=$_SESSION["dia_ant_cal"];
		$fec_ant_cal=date('Y-m-d',strtotime("$fec_act +$dia_ano days"));		
		
		$obj_bd = new data ();
		$obj_bd1 = new data ();
		$obj_bd1->bd_consultar("Select * from m03t where (gru='$gru')");
        if ($obj_bd1->numregistros > 0)
        {
            $registro1 = $obj_bd1->bd_extraer();
            $val_niv = $registro1['niv'];
        }

        $mat_cod="";
        $mat_ind_des="";
		$obj_bd1 = new data ();
		$obj_bd1->bd_consultar("SELECT * FROM m52t_".$per." WHERE (gru='$gru') and (cod_asi='$asi') limit 1");
		if ($obj_bd1->numregistros == 0){
			$obj_bd1->bd_consultar("SELECT cod, ind_des FROM v38t WHERE (p".$per."='1') and (cod_asi='$asi') and (niv='$val_niv') and (inc='') ORDER BY cod");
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

			$obj_bd->bd_consultar("Select * from m05t where (cod='$asi')");
			if ($obj_bd->numregistros > 0)
			{		
				$registro = $obj_bd->bd_extraer();
				$nom_asi=$registro['des'];
				$texto = "
				<div id='encabezado'><h2>Planeador Diario de Clases $ano</h2></div>
				<form name='frmdig_pla' action='page.php?p=$pag&g=$gru&a=$asi&per=$per' method='post' enctype='multipart/form-data'>
					<input name='txtced' type='hidden' value='$ced'/>
					<input name='txthoy' type='hidden' value='$fec_act'/>
					<input name='txtfec_ant_cal' type='hidden' value='$fec_ant_cal'/>
					<input name='txtgru' type='hidden' value='$gru'/>
					<input name='txtper' type='hidden' value='$per'/>
					<input name='txtasi' type='hidden' value='$asi'/>
					<div id='formulario'>
						<ul>
							<li style='display: inline-block; width: 10%;'>
								<label for='txtper2' style='display: inline-block; width: 57%;'>Período</label>
								<input type='text' style='display: inline-block; width: 37%;' id='txtper2' value='$per' name='txtper2' required disabled='disabled'/>
							</li>			
							<li style='display: inline-block; width: 10%;'>
								<label for='txtgru2' style='display: inline-block; width: 47%;'>Grupo</label>
								<input type='text' style='display: inline-block; width: 47%;' id='txtgru2' value='$gru' name='txtgru2' required disabled='disabled'/>
							</li>			
							<li style='display: inline-block; width: 70%;'>
								<label for='txtasi2' style='display: inline-block; width: 10%;'>Asignatura</label>
								<input type='text' style='display: inline-block; width: 84%;' id='txtasi2' value='$asi $nom_asi' name='txtasi2' required disabled='disabled'/>
							</li>
							<li style='display: inline-block; width: 5%;'>
								<button type='button' class='bot_for' id='imprimir' title='Imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i></button>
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

				$obj_bd2->bd_consultar("Select * from v02t where (per='$per') and (cod_asi='$asi') and (gru='$gru') order by fec");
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
						<li style='width:12%;'><input type='date' name='txtfec".$i."' id='txtfec".$i."' value='".$fec."' title = 'Fecha de Inicio de la actividad' onchange='verificar_calendario_dias(&quot;$i&quot;,&quot;$fec_ant_cal&quot;)' style='width:100%' required";if($ced!=$ced_mae){$texto.=" readonly";}$texto.="></li>
						<div class='planeador_indicador_mostrar' id='planeador_indicador".$i."'>
						<li style='width:46%;'>";
							$obj_bd1->bd_consultar("SELECT cod, ind_des FROM v38t WHERE (p".$per."='1') and (cod_asi='$asi') and (niv='$val_niv') and (inc='') ORDER BY cod");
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
				
				$obj_bd2->bd_consultar("Select * from v03t where (per='$per') and (cod_asi='$asi') and (gru='$gru') order by fec");
				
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
			$men_reg="		¿Salir sin guardar cambios?";
			$texto.="		<button type='button' class='bot_for' id='cancelar' onclick='abrir_enlace(&quot;$pag2&quot;,&quot;$men_reg&quot;,this.id)'><i class='fas fa-sign-out-alt'></i> Regresar</button>
						</li>
					</ul>
				</div>
			</form>";
			
			}
		}else{
			$registro1 = $obj_bd1->bd_extraer();
			$obj_bd1->bd_consultar("SELECT * FROM m48t WHERE (id='".$registro1['cod_gru_foc']."')");
			if ($obj_bd1->numregistros > 0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$texto.="<div id='encabezado'><h2>Atención!</h2></div>
						 <p style='color:#000;'>Esta Asignatura en el grupo $gru, pertenece al grupo focal:".$registro1['des']."<br><br>Para cambiar la planeación ingrese a GRUPOS FOCALES </p>";
			}
		}
		return $texto;
	}

	function academico_planeador_digitar_guardar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced_mae=$_SESSION['ced_pro'];
		$per_act=$this->buscar_periodo();
		$per=$_REQUEST['per'];
		$gru=$_REQUEST['g'];
		$cod_asi=$_REQUEST['a'];
		
		$obj_bd = new data();
		$obj_bd->bd_consultar("SELECT cod_are, agr_niv from m05t where (cod='$cod_asi')");
		if ($obj_bd->numregistros > 0){
			$registro = $obj_bd->bd_extraer();
			$cod_are=$registro['cod_are'];
			$agr_niv=$registro['agr_niv'];
		}

		date_default_timezone_set("America/Bogota");
		$hor_cre=date('H:i', time());
		$fec_cre=date('Y-m-d', time());
		
		$con=$_POST['txtcon'];

		$i=0;
		$j=1;
		while ($i<$con)
		{	
			$chkdes=$_POST['chk'.$i];
			$id=$_POST['txtid'.$i];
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
								$obj_bd = new data ();
								$obj_bd->bd_consultar("select * from v27t where (gru='$gru') and (fec='$fec') and (tip='0')");
								if($obj_bd->numregistros>=$_SESSION['max_act_cal']){
									$texto="Advertencia!!. \\n \\n Ya hay ".$_SESSION['max_act_cal']." actividades para el día ".$fec;
									print "<script>alert('".$texto."')</script>";

									$inc_cal="";
								}else{
									$obj_bd = new data ();
									$campos="ced_mae, cod_asi, gru, fec, des, tip, fec_cre, hor_cre, cod_are, agr_niv";
									$valores="'$ced_mae', '$cod_asi', '$gru', '$fec', '$act', '0', '$fec_cre', '$hor_cre', '$cod_are', '$agr_niv'";
									$obj_bd->bd_insertar('v27t',$campos,$valores);
								}
							}
						}else{
							$obj_bd = new data ();
							$condicion="(id='$id_cal')";
							$obj_bd->bd_eliminar_cond('v27t',$condicion);

							if($inc_cal=='1'){
								$obj_bd = new data ();
								$obj_bd->bd_consultar("select * from v27t where (gru='$gru') and (fec='$fec') and (tip='0')");
								if($obj_bd->numregistros>=$_SESSION['max_act_cal']){
									$texto="Advertencia!!. \\n \\n Ya hay ".$_SESSION['max_act_cal']." actividades para el día ".$fec;
									print "<script>alert('".$texto."')</script>";
									$inc_cal="";
								}else{
									$obj_bd = new data ();
									$campos="ced_mae, cod_asi, gru, fec, des, tip, fec_cre, hor_cre, cod_are, agr_niv";
									$valores="'$ced_mae', '$cod_asi', '$gru', '$fec', '$act', '0', '$fec_cre', '$hor_cre', '$cod_are', '$agr_niv'";
									$obj_bd->bd_insertar('v27t',$campos,$valores);
								}
							}
						}

						$obj_bd = new data ();
						$valores="fec='$fec', tem='$tem', act='$act', inc_cal='$inc_cal', ada_cur='$ada_cur', rec='$rec', enc_sab='$enc_sab'";
						$condicion="(id='$id')";
						$obj_bd->bd_modificar_cond('v02t',$valores,$condicion);
					}
					else
					{
						if($inc_cal=='1'){
							if($inc_cal=='1'){
								$obj_bd = new data ();
								$obj_bd->bd_consultar("select * from v27t where (gru='$gru') and (fec='$fec') and (tip='0')");
								if($obj_bd->numregistros>=$_SESSION['max_act_cal']){
									$texto="Advertencia!!. \\n \\n Ya hay ".$_SESSION['max_act_cal']." actividades para el día ".$fec;
									print "<script>alert('".$texto."')</script>";
									$inc_cal="";
								}else{
									$obj_bd = new data ();
									$campos="ced_mae, cod_asi, gru, fec, des, tip, fec_cre, hor_cre, cod_are, agr_niv";
									$valores="'$ced_mae', '$cod_asi', '$gru', '$fec', '$act', '0', '$fec_cre', '$hor_cre', '$cod_are', '$agr_niv'";
									$obj_bd->bd_insertar('v27t',$campos,$valores);
								}
							}
						}
						$obj_bd = new data ();
						$campos="ced_mae, cod_asi, gru, per, fec, tem, act, orden, fec_cre, hor_cre, inc_cal, ada_cur, rec, enc_sab";
						$valores="'$ced_mae', '$cod_asi', '$gru', '$per', '$fec', '$tem', '$act', '$j', '$fec_cre', '$hor_cre', '$inc_cal', '$ada_cur', '$rec', '$enc_sab'";
						$obj_bd->bd_insertar('v02t',$campos,$valores);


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
					$obj_bd->bd_eliminar_cond('v02t',$condicion);

					$obj_bd = new data ();
					$condicion="(id='$id_cal')";
					$obj_bd->bd_eliminar_cond('v27t',$condicion);				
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
					$obj_bd2 = new data ();
					$valores="fec='$fec', apo='$chkdes', ano='$ano'";
					$condicion="(id='$id')";
					$obj_bd2->bd_modificar_cond('v03t',$valores,$condicion);
				}
				else
				{
					$obj_bd = new data ();
					$campos="ced_mae, cod_asi, gru, per, fec, apo, ano, orden, fec_cre, hor_cre";
					$valores="'$ced_mae', '$cod_asi', '$gru', '$per', '$fec', '$chkdes', '$ano', '$j', '$fec_cre', '$hor_cre'";
					$obj_bd->bd_insertar('v03t',$campos,$valores);
					$j+=1;
				}
			}

			$i+=1;
		}
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('academico_planeador');
		print "<script>window.location='page.php?p=$pag'</script>";
	}

   	function academico_planeador_notas()
      { 		  
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];

		$per_act=$this->buscar_periodo();
		if($_REQUEST["cp"]){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$gru=$var_cp[0];
			$per=$var_cp[1];
			$asi=$var_cp[2];
		}else{
			$per=$_REQUEST['per'];
			$gru=$_REQUEST['g'];
			$asi=$_REQUEST['a'];			
		}

		$cp=$gru.";".$per.";".$asi.";";
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('academico_planeador_notas_guardar');
		$pag2=$obj_fun->encrypt('academico_planeador');
		$pag3="pdf/inf_pla_not.php";

		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());

		$rea_cie="";
		$obj_bd = new data ();
		$obj_bd1 = new data ();
		$obj_bd2 = new data ();
		$obj_bd3 = new data ();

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
		
		$obj_bd1->bd_consultar("Select * from m03t where (gru='$gru')");
        if ($obj_bd1->numregistros > 0)
        {
            $registro1 = $obj_bd1->bd_extraer();
            $val_niv = $registro1['niv'];
        }
        $obj_bd1->bd_consultar("SELECT * FROM m49t WHERE (gru='$gru') and (cod_asi='$asi') limit 1");
		if ($obj_bd1->numregistros == 0){
			$mat_cod_ind="";
	        $mat_ind_des="";
	        if($_SESSION['pla_fec']=="1"){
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
				
			
			$obj_bd->bd_consultar("Select * from m05t where (cod='$asi')");
			if ($obj_bd->numregistros > 0)
			{		
				$registro = $obj_bd->bd_extraer();
				$nom_asi=$registro['des'];
				$texto="
				<div id='superior_lista'>
				<div id='superior_lista_boton1'></div>
					<div id='superior_lista_boton2'></div>
				";
				$texto.="
				</div>
				<div id='encabezado'><h2>Planeador de Notas $ano</h2></div>
				<form name='frmdig_pla' action='page.php?p=$pag&g=$gru&a=$asi&per=$per' method='post' enctype='multipart/form-data'>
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
							<li style='display: inline-block; width: 10%;'>
								<label for='txtgru2' style='display: inline-block; width: 47%;'>Grupo</label>
								<input type='text' style='display: inline-block; width: 47%;' id='txtgru2' value='$gru' name='txtgru2' required disabled='disabled'/>
							</li>			
							<li style='display: inline-block; width: 70%;'>
								<label for='txtasi2' style='display: inline-block; width: 10%;'>Asignatura</label>
								<input type='text' style='display: inline-block; width: 84%;' id='txtasi2' value='$asi $nom_asi' name='txtasi2' required disabled='disabled'/>
							</li>
							<li style='display: inline-block; width: 5%;'>
								<button type='button' class='bot_for' id='imprimir' title='Imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i></button>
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
					$obj_bd2 = new data ();
					$obj_bd2->bd_consultar("Select * from v05t where (per='$per') and (cod_asi='$asi') and (gru='$gru') and (inc='') order by id");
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
										$texto.="<input type='checkbox' name='chk".$i."' id='chk".$i."' value='1' title='Al desactivar esta casilla no se incluirá la nota' checked onclick='activarCheckNota(this.id)'><label for='chk".$i."' id='lblchk".$i."' title='Al desactivar esta casilla no se incluirá la nota'><span></span></label>";
									}else{
										if(($ced==$ced_mae)&&($permiso=='true')){
											$texto.="<input type='checkbox' name='chk".$i."' id='chk".$i."' value='1' title='Al desactivar esta casilla no se incluirá la nota' checked onclick='activarCheckNota(this.id)'><label for='chk".$i."' id='lblchk".$i."' title='Al desactivar esta casilla no se incluirá la nota'><span></span></label>";
										}else{
											$texto.="<i class='fas fa-check'></i><input type='hidden' name='chk".$i."' id='chk".$i."' value='1'>";
										}
									}
								}
						$texto.="<input type='hidden' name='txtid".$i."' id='txtid".$i."' value='".$id."'></li>";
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
						<button type='submit' class='bot_for' name = 'submit'><i class='fas fa-save'></i> Guardar</button>
					";
				}	
				$men_reg="¿Salir sin guardar cambios?";
				$texto.="	<button type='button' class='bot_for' id='cancelar' onclick='abrir_enlace(&quot;$pag2&quot;,&quot;$men_reg&quot;,this.id)'><i class='fas fa-sign-out-alt'></i> Regresar</button>
							</li>
						</ul>
					</div>
				</form>";
			}
		}else{
			$registro1 = $obj_bd1->bd_extraer();
			$obj_bd1->bd_consultar("SELECT * FROM m48t WHERE (id='".$registro1['cod_gru_foc']."')");
			if ($obj_bd1->numregistros > 0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$texto.="<div id='encabezado'><h2>Atención!</h2></div>
						 <p style='color:#000;'>Esta Asignatura en el grupo $gru, pertenece al grupo focal:".$registro1['des']."<br><br>Para cambiar la planeación de notas ingrese a GRUPOS FOCALES </p>";
			}
		}
		return $texto;
	}

	function academico_planeador_notas_guardar()
	{
		@session_start();
		$obj_fun= new functions();
		
		$ced_mae=$_SESSION['ced_pro'];
		$per_act=$this->buscar_periodo();
		$per=$_REQUEST['per'];
		$gru=$_REQUEST['g'];
		$cod_asi=$_REQUEST['a'];
		
		date_default_timezone_set("America/Bogota");
		$hor_cre=date('H:i', time());
		$fec_cre=date('Y-m-d', time());
		
		$con=$_POST['txtcon'];

		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd2 = new data();

		$i=1;
		$j=1;
		$calcular_definitiva=false;
		while ($i<=$con){

			$chkdes=$_POST['chk'.$i];
			$id=$_POST['txtid'.$i];
			$por=$_POST['txtpor'.$i];
			$des=addslashes($_POST['txtdes'.$i]);
			$ind_des=($_POST['cboind'.$i]);
			$cod_pro=addslashes($_POST['cbopro'.$i]);
			
			if($chkdes=='1')
			{
				if($des!='')
				{
					if($id!=0)
					{
						$obj_bd->bd_consultar("SELECT * from v05t WHERE (id='$id')","no");
						if($obj_bd->numregistros>0){
							$registro = $obj_bd->bd_extraer();
							$por_ant = $registro['por'];

							$condicion="(id='$id')";
							$valores="por='$por', des='$des', ind_des='$ind_des', cod_pro='$cod_pro'";
							$obj_bd->bd_modificar_cond('v05t',$valores,$condicion,"no");

							if($por!=$por_ant){
								$calcular_definitiva = true;
							}
						}
					}
					else
					{
						
						$campos="ced_mae, cod_asi, gru, per, por, des, ind_des, cod_pro, fec_cre, hor_cre";
						$valores="'$ced_mae', '$cod_asi', '$gru', '$per', '$por', '$des', '$ind_des', '$cod_pro', '$fec_cre', '$hor_cre'";
						$obj_bd->bd_insertar('v05t',$campos,$valores,"no");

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
					
					$obj_bd->bd_consultar("SELECT * from v10t_".$per." WHERE (id_not='{$id}')","no");
					if($obj_bd->numregistros>0){
						$texto="ATENCIÓN!!. \\n \\n No se puede eliminar la nota N°".$i." debido a que posee valoraciones.";
						print "<script>alert('".$texto."')</script>";
					}else{
						$condicion="(id='$id')";
						$obj_bd->bd_eliminar_cond('v05t',$condicion,"no");

						$calcular_definitiva = true;
					}
				}
			}
			$i+=1;
		}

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

						$obj_bd1->bd_consultar("SELECT cod_are FROM m05t WHERE cod='{$cod_asi}' LIMIT 1","no");
						if ($obj_bd1->numregistros > 0){
							$registro1=$obj_bd1->bd_extraer();
							$cod_are=$registro1[0];

							$sum_not=0;
							$tot_not=0;
							for($j=$per_ini;$j<=4;$j++){
								$obj_bd2->bd_consultar("SELECT val_not, por_acu FROM v16t_".$j." WHERE (cod_est='{$cod_est}') and (cod_asi='{$cod_asi}') and (val_not!='')","no");
								if ($obj_bd2->numregistros > 0){
									$registro2=$obj_bd2->bd_extraer();
									$val_not=($registro2['val_not']);

									$sum_not+=$val_not;
									$tot_not++;
								}
							}
							if($sum_not!=0){
								$def=$obj_fun->redondear(($sum_not/$tot_not),1);

								$obj_bd2->bd_consultar("SELECT val_not, por_acu FROM v16t_5 WHERE (cod_est='{$cod_est}') and (cod_asi='{$cod_asi}')","no");
								if ($obj_bd2->numregistros > 0){
									$condicion="(cod_est='{$cod_est}') and (cod_asi='{$cod_asi}')";			
									$valores="val_not = '".$def."'";
									$obj_bd2->bd_modificar_cond('v16t_5',$valores,$condicion,"no");
								}else{
									$campos="ced_mae, cod_asi, gru, cod_est, val_not, por_acu, fec_cre, hor_cre";
									$valores="'$ced_mae', '$cod_asi', '{$gru}', '{$cod_est}', '{$def}', '0', '$fec_cre', '$hor_cre'";
									$obj_bd2->bd_insertar('v16t_5',$campos,$valores,"no");
								}
							}
							
							$sum_not=0;
							$sum_not_pue=0;
							$tot_not=0;
							for($j=$per_ini;$j<=4;$j++){
								$obj_bd2->bd_consultar("SELECT val_not, por_acu, pro_pue FROM v17t_".$j." WHERE (cod_est='{$cod_est}') and (cod_are='{$cod_are}') and (val_not!='')","no");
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

								$obj_bd2->bd_consultar("SELECT val_not, por_acu FROM v17t_5 WHERE (cod_est='{$cod_est}') and (cod_are='{$cod_are}')","no");
								if ($obj_bd2->numregistros > 0){
									$condicion="(cod_est='{$cod_est}') and (cod_are='{$cod_are}')";			
									$valores="val_not = '".$def."', pro_pue='$def_pue'";
									$obj_bd2->bd_modificar_cond('v17t_5',$valores,$condicion,"no");
								}else{
									$campos="ced_mae, cod_are, gru, cod_est, val_not, por_acu, fec_cre, hor_cre, pro_pue";
									$valores="'$ced_mae', '$cod_are', '{$gru}', '{$cod_est}', '{$def}', '0', '$fec_cre', '$hor_cre', '$def_pue'";
									$obj_bd2->bd_insertar('v17t_5',$campos,$valores,"no");
								}
							}
													
						}
						$pro_are=0;
						$pro_are_pue=0;
						//se debe tomar las definitivas del estudiante para calcular el nuevo promedio y los puestos
						$obj_bd1->bd_consultar("SELECT val_not, cal_pro, pro_pue FROM (v17t_5 INNER JOIN m04t ON v17t_5.cod_are=m04t.cod) WHERE (cod_est='{$cod_est}') and (val_not!='0')", "No");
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
						$obj_bd1->bd_consultar("SELECT * FROM v29t_5 WHERE (cod_est='{$cod_est}')", "No");
						if ($obj_bd1->numregistros > 0){
							$condicion="(cod_est='{$cod_est}')";			
							$valores="pro = '".$pro_are."', pro_pue='".$pro_are_pue."'";
							$obj_bd1->bd_modificar_cond('v29t_5',$valores,$condicion, "No");
						}else{
							$nombre = $ape_est.' '.$nom_est;
							$campos="gru, cod_est, nom_est, pro, num, pro_pue";
							$valores="'{$gru}', '{$cod_est}', '$nombre', '{$pro_are}', '0', '{$pro_are_pue}'";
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
						$cod_est2=$registro3['cod_est'];

						if($pro!=$ult_pro){
							$ult_pro=$pro;
							$num++;
						}

						$condicion="(cod_est='$cod_est2')";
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

		$obj_bd->bd_desconectar();
		$obj_bd1->bd_desconectar();
		$obj_bd2->bd_desconectar();
		
		$pag=$obj_fun->encrypt('academico_planeador');
		print "<script>window.location='page.php?p=$pag'</script>";
	}

	function academico_planeador_area()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$cedula=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		$rec=$_SESSION['rec'];
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$per_act=$this->buscar_periodo();
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('academico_planeador_digitar');
		$pag1=$obj_fun->encrypt('academico_planeador_notas');
		$pag2=$obj_fun->encrypt('academico_planeador_area_imprimir');

		$cod_are="11";
		
		$texto="
		<div id='encabezado'><h2>Planeador por &Aacute;rea $ano</h2></div>
		<div id='formulario'>
			<form name='frmgru_asi' action='' method='post' enctype='multipart/form-data'>
				<input name='txtdoc_uid' type='hidden' value='$cedula'/>
				<input name='txtcon' type='hidden' value='0'/>
				<input type='hidden' name='txtfec' id='txtfec' value='$fec'>
				<ul>
				  	<li>
					  	<label for='cboperiodo'>Per&iacute;odo:</label>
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
						<label for='cboareas'>&Aacute;rea:</label>
					";
			$obj_bd = new data();
			if(($coo=="1")||($rec=="1")){
				$obj_bd->bd_consultar("SELECT cod, des, ced_pro FROM m04t order by des");
			}else{
				$obj_bd->bd_consultar("SELECT cod, des, ced_pro FROM m04t WHERE (ced_pro='$cedula') or (ced_pro2='$cedula') order by des");
			}
			if ($obj_bd->numregistros > 0)
			{			
				$texto.="
						<select name='cboareas' id='cboareas' onchange='cargaMaestros(this.id)' required>
							<option value='0'>Seleccione un Área</option>";
								$i=1;
								while ($i<=$obj_bd->numregistros)
								{
									$registro = $obj_bd->bd_extraer();		  
									$cod=$registro["cod"];
									$des=$registro["des"];
									$texto.="<option value='$cod'>$des</option>";
									$i++;
								}
			$texto.="	</select>	
					</li>";
			}					
			$texto.="<li>
						<label for='cbomaestros'>Maestro:</label>
						<select disabled='disabled' name='cbomaestros' id='cbomaestros'>
							<option value='0'>Seleccione un maestro...</option>
						</select>
					</li>
					<li>
						<label for='cbogrupos'>Grupo:</label>
						<select disabled='disabled' name='cbogrupos' id='cbogrupos'>
							<option value='0'>Seleccione un grupo...</option>
						</select>
					</li>						
					<li>
						<label for='cboasignaturas'>Asignatura:</label>
						<select disabled='disabled' name='cboasignaturas' id='cboasignaturas'>
						<option value='0'>Seleccione una asignatura...</option>
						</select>
					</li>					
					<li><br></li>
					<li>
						<button type='button' class='bot_for' name = 'btnplaneador_maestro' onclick='validar_all_cbo(&quot;$pag&quot;)'><i class='fa fa-indent fa-fw'></i>Ingresar</button>
						<button type='button' class='bot_for' name = 'btnplaneador_notas' onclick='validar_all_cbo(&quot;$pag1&quot;)'><i class='fa fa-book fa-fw'></i>Notas</button>
						<button type='button' class='bot_for' id='imprimir' onclick='validar_per_area(&quot;$pag2&quot;)'><i class='fa fa-print fa-fw'></i>Planeadores</button>
					</li>
				</ul>
			</form>
		</div>";
		return $texto;			   
	}

	function academico_planeador_area_imprimir()
	{
		$texto= "<script>window.location='pdf/inf_pla_are.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function academico_planeador_notas_no_100()
	{
		$texto= "<script>window.location='pdf/inf_pla_not_inc.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function buscar_indicador($indicador, $mat_ind){
		$encontrado=false;
		$i=0;
		$pos=-1;
		while(($encontrado==false)&&($i<count($mat_ind))){
			if($indicador==$mat_ind[$i]){
				$encontrado=true;
				$pos=$i;
			}
			$i++;
		}
		return $pos;
	}

	function academico_planeador_indicadores()
      { 		  
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		$fec_cie=$_SESSION['fec_cie_obs'];

		$per_act=$this->buscar_periodo();
		if($_REQUEST["cp"]){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$gru=$var_cp[0];
			$per=$var_cp[1];
			$asi=$var_cp[2];
		}else{
			$per=$_REQUEST['per'];
			$gru=$_REQUEST['g'];
			$asi=$_REQUEST['a'];			
		}

		$cp=$gru.";".$per.";".$asi.";";

		$g1=explode("-", $gru);
		$niv=$g1[0];

		$obj_bd1 = new data ();
		$obj_bd1->bd_consultar("Select * from m03t where (gru='$gru')");
        if ($obj_bd1->numregistros > 0)
        {
            $registro1 = $obj_bd1->bd_extraer();
            $val_niv = $registro1['niv'];
        }
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('academico_planeador_indicadores_guardar');
		$pag2=$obj_fun->encrypt('academico_planeador');
		$pag3="pdf/inf_pla_ind.php";
		

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$fec_act=date('Y-m-d', time());
		$fec_cie=date('Y-m-d', time());
		
		$mat_sig=array("==","<=","<=","<=","<=");
		$mat_not=array("1.0",$_SESSION['des_baj'],$_SESSION['des_bas'],$_SESSION['des_alt'],$_SESSION['des_sup']);

		$obj_bd = new data ();
		$obj_bd1 = new data ();
		$obj_bd1->bd_base_gen();
		
		$mat_fra="";
		$mat_fra=array();
		for($j=0;$j<count($mat_not);$j++){
			$i=0;
			$obj_bd1->bd_consultar("Select pre from m38t where (val='{$mat_not[$j]}') order by pre");
			if($obj_bd1->numregistros>0){
				while ($i<$obj_bd1->numregistros)
				{	
					$registro1 = $obj_bd1->bd_extraer();
					$mat_fra[$j][$i]=$registro1['pre'];
					$i++;
				}
			}
			$p=$i;
			$i=0;
			$obj_bd->bd_consultar("Select fra from v13t where (val='{$mat_not[$j]}') group by fra order by fra");
			if($obj_bd->numregistros>0){
				while ($i<$obj_bd->numregistros)
				{	
					$registro = $obj_bd->bd_extraer();

					$pos=$this->buscar_indicador($registro['fra'],$mat_fra[$j]);
					if($pos==-1){
						$mat_fra[$j][$p]=$registro['fra'];
						$p++;
					}

					$i++;
				}
			}
		}
		$obj_bd1 = new data ();
		$obj_bd2 = new data ();
		$obj_bd3 = new data ();

		$obj_bd->bd_consultar("Select * from m05t where (cod='$asi')");
		if ($obj_bd->numregistros > 0)
		{		
			$registro = $obj_bd->bd_extraer();
			$nom_asi=$registro['des'];
			$texto.="
					<div id='superior_lista'>
					<div id='superior_lista_boton1'></div>
					 <div id='superior_lista_boton2'><button type='button' class='bot_for' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Imprimir</button></div>
			";
			$texto.="</div>";		

			$texto .= "
			<div id='encabezado'><h2>Cualificación de Indicadores $ano</h2></div>
			<form name='frmdig_pla' action='page.php?p=$pag&g=$gru&a=$asi&per=$per' method='post' enctype='multipart/form-data'>
				<input name='txtced' type='hidden' value='$ced'/>
				<input name='txthoy' type='hidden' value='$fec'/>
				<input name='txtgru' type='hidden' value='$gru'/>
				<input name='txtper' type='hidden' value='$per'/>
				<input name='txtasi' type='hidden' value='$asi'/>
				<div id='formulario'>
					<ul>
						<li style='display: inline-block; width: 10%;'>
							<label for='txtper2' style='display: inline-block; width: 57%;'>Período</label>
							<input type='text' style='display: inline-block; width: 37%;' id='txtper2' value='$per' name='txtper2' required disabled='disabled'/>
						</li>			
						<li style='display: inline-block; width: 10%;'>
							<label for='txtgru2' style='display: inline-block; width: 47%;'>Grupo</label>
							<input type='text' style='display: inline-block; width: 47%;' id='txtgru2' value='$gru' name='txtgru2' required disabled='disabled'/>
						</li>			
						<li style='display: inline-block; width: 75%;'>
							<label for='txtasi2' style='display: inline-block; width: 10%;'>Asignatura</label>
							<input type='text' style='display: inline-block; width: 84%;' id='txtasi2' value='$asi $nom_asi' name='txtasi2' required disabled='disabled'/>
						</li>
					</ul>
				</div>
				<div id='detalle1' class='detalle'>";
				$obj_bd2->bd_consultar("Select * from v38t where (p".$per."='1') and (cod_asi='$asi') and (niv='$val_niv') order by cod");
				if($obj_bd2->numregistros>0){
					$i=0;
			
					while ($i<$obj_bd2->numregistros)
					{	
						$registro2 = $obj_bd2->bd_extraer();
						$id=$registro2['id'];
						$cod_ind=$registro2['cod'];
						$tem=htmlspecialchars($registro2["ind_des"], ENT_QUOTES); //stripslashes($registro2['tem']);	
						$p_l_tem=substr($tem, 0,1);
						$p_l_tem=strtolower($p_l_tem);
						$cad_tem=substr($tem, 1);
						$tem =$p_l_tem.$cad_tem;

						$texto.="
						<ul>
							<li style='width:95%; background:#bfc5ff; text-align:left; border:0.1em solid #92852E; border-radius:0.25em;'><label>$tem</label></li>
							<input type='hidden' id='txtind_des".$i."' name='txtind_des".$i."' value='$cod_ind'>
						</ul>
						<ul style='border:0.1em solid #0CC;'>";
						for ($j=0; $j <count($mat_not); $j++){ 
							$obj_bd3->bd_consultar("SELECT id, val, fra, ind_des FROM v13t WHERE (ind_des='$cod_ind') and (per='$per') and (val='{$mat_not[$j]}') order by val","no");
							$mat_fra_ind="";
							$id="0";
							if($obj_bd3->numregistros>0){
								$registro3 = $obj_bd3->bd_extraer();
								$id=$registro3['id'];
								$val=$registro3['val'];
								$mat_fra_ind=$registro3['fra'];
							}
							$texto.="
							<li style='width:5%;'>{$mat_sig[$j]} {$mat_not[$j]}</li>
							<li style='width:30%;'>
								<input type='hidden' id='txtid".$i."_".$j."' name='txtid".$i."_".$j."' value='$id'>
								<select id='txtfra".$i."_".$j."' name='txtfra".$i."_".$j."' style='width:100%' required title='Cualificador' onChange='Agregar_opcion_select(this.id)'>
									<option value=''>...</option>
									<option value='-'>Agregar ...</option>";
								for($k=0;$k<count($mat_fra[$j]);$k++){
									$texto.="
									<option value='{$mat_fra[$j][$k]}'";if($mat_fra[$j][$k]==$mat_fra_ind){$texto.=" selected";}$texto.=">{$mat_fra[$j][$k]}</option>";
								}
							$texto.="
								</select>
							</li>
							<li style='width:60%;'><input type='text' id='txtind_mod".$i."_".$j."' name='txtind_mod".$i."_".$j."' style='width:100%' value='$tem' readonly/>
							</li>";
							
						}						
						$texto.=
						"</ul>";
						
						$i++;
					}
					$texto.="<input name='txtcon' type='hidden' value='".$i."'/>";
				}
				$texto.="
				</div>";
				$i=$i-1;
			
			$bot_gua=false;
			if($fec_act<=$fec_cie)
			{
				$bot_gua=true;
				$texto.="
					<button type='button' class='bot_for' name = 'btnguardar_indicadores' id = 'btnguardar_indicadores' onclick='guardar_indicadores()'><i class='fas fa-save'></i> Guardar</button>
				";
			}
			if(($jef_dep=="1")||($coo=="1")){				
				if($bot_gua==false){
					$texto.="
						<button type='button' class='bot_for' name = 'btnguardar_indicadores' id = 'btnguardar_indicadores' onclick='guardar_indicadores()'><i class='fas fa-save'></i> Guardar</button>";
				}
			}
			$men_reg="¿Salir sin guardar cambios?";
			$texto.="<button type='button' class='bot_for' id='cancelar' onclick='abrir_enlace(&quot;$pag2&quot;,&quot;$men_reg&quot;,this.id)'><i class='fas fa-sign-out-alt'></i> Regresar</button>
			</form>";
		}
		return $texto;
	}

	function academico_planeador_indicadores_guardar()
	{
		@session_start();
		$ced_mae=$_SESSION['ced_pro'];
		$per_act=$this->buscar_periodo();
		$per=$_REQUEST['per'];
		$gru=$_REQUEST['g'];
		$cod_asi=$_REQUEST['a'];

		$g1=explode("-", $gru);
		$niv=$g1[0];
		
		date_default_timezone_set("America/Bogota");
		$hor_cre=date('H:i', time());
		$fec_cre=date('Y-m-d', time());
		
		$con=$_POST['txtcon'];
		$mat_not=array("1.0",$_SESSION['des_baj'],$_SESSION['des_bas'],$_SESSION['des_alt'],$_SESSION['des_sup']);
		
		$obj_bd = new data ();

		$i=0;
		while ($i<$con)
		{	
			$ind_des=addslashes($_POST['txtind_des'.$i]);
			for($j=0;$j<count($mat_not);$j++){
				$id=$_POST["txtid".$i."_".$j];
				$val=$mat_not[$j];
				$fra=addslashes($_POST["txtfra".$i."_".$j]);
				$fra2=mb_strtolower($fra,'UTF-8');
				$fra3=substr($fra2,0,1);
				$fra4=mb_strtoupper($fra3,'UTF-8');
				$fra5=substr($fra2, 1,strlen($fra2)-1);
				$fra=$fra4.$fra5;
				$ind_mod=$_POST["txtind_mod".$i."_".$j];
				if($fra!=""){
					if($id=="0"){
						$obj_bd->bd_consultar("SELECT id, val, fra, ind_des FROM v13t WHERE (ind_des='$ind_des') and (val=='$val') order by val","no");
						if($obj_bd->numregistros==0){
							$campos="per, ind_des, val, fra, ced_mae, fec_cre, hor_cre";
							$valores="'$per', '$ind_des', '$val', '$fra', '$ced_mae', '$fec_cre', '$hor_cre'";
							$obj_bd->bd_insertar('v13t',$campos,$valores);
						}
					}else{
						$obj_bd = new data ();
						$valores="fra='$fra'";
						$condicion="(id='$id')";
						$obj_bd->bd_modificar_cond('v13t',$valores,$condicion);
					}
				}
			}
			$i++;
		}
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('academico_planeador');
		print "<script>window.location='page.php?p=$pag'</script>";
	}

	function academico_valoraciones($portal)
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$cedula=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$per_act=$this->buscar_periodo();

		$mat_fec_cie_dig="";
		$fec_cie_dig=array();
		for($i=1;$i<=4;$i++){
			$fec_cie_dig[$i-1]=$_SESSION['fec_cie_dig_'.$i];
			$mat_fec_cie_dig.=$fec_cie_dig[$i-1].";";
		}

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt($portal.'_valoraciones_digitar');
		$pag4=$obj_fun->encrypt($portal.'_valoraciones_exportar');
		$pag4="exportar_valoracion.php";$pag4_fol="xls/academico/";$pag4_var="cboperiodo;cbogrupos;cboasignaturas";$pag4_nom="Periodos;Grupos;Asignaturas";
		$pag7=$obj_fun->encrypt($portal.'_valoraciones_condensado');
		$pag8=$obj_fun->encrypt($portal.'_valoraciones_observaciones');
		$pag9=$obj_fun->encrypt($portal.'_valoraciones_condensado_areas');
		$pag10=$obj_fun->encrypt($portal.'_valoraciones_faltantes_asignatura');
		$pag11=$obj_fun->encrypt($portal.'_valoraciones_faltantes_area');
		$pag12=$obj_fun->encrypt($portal.'_valoraciones_individual');
		$pag13=$obj_fun->encrypt($portal.'_valoraciones_digitar_faltantes');
		$pag14=$obj_fun->encrypt($portal.'_valoraciones_frases_antes');
		$pag15=$obj_fun->encrypt($portal.'_valoraciones_frases_despues');
		$pag16=$obj_fun->encrypt($portal.'_valoraciones_digitar_recuperaciones');
		$pag17=$obj_fun->encrypt($portal.'_valoraciones_condensado_recuperaciones');
		$pag18=$obj_fun->encrypt($portal.'_valoraciones_condensado_acumulado');
		$pag19=$obj_fun->encrypt($portal.'_valoraciones_condensado_acumulado_areas');
		$pag20=$obj_fun->encrypt($portal.'_valoraciones_resumen_desempenos');
		$pag21=$obj_fun->encrypt($portal.'_valoraciones_resumen_comision');
		$pag22=$obj_fun->encrypt($portal.'_valoraciones_resumen_no_aprobados');
		if($_SESSION['prom_are']=='1'){
			$pag23=$obj_fun->encrypt($portal.'_valoraciones_condensado_asignaturas_recuperaciones');
		}else{
			$pag23=$obj_fun->encrypt($portal.'_valoraciones_condensado_areas_recuperaciones');
		}
		$pag24=$obj_fun->encrypt($portal.'_valoraciones_resumen_areas');
		$pag25=$obj_fun->encrypt($portal.'_valoraciones_parcial');
		$pag26=$obj_fun->encrypt($portal.'_valoraciones_condensado_acumulado_parcial');
		$pag27="exp_gen_val_bim.php";$pag27_fol="xls/academico/";$pag27_var="cboperiodo";$pag27_nom="Periodos";
		$pag28="exp_gen_val_bim_are.php";$pag28_fol="xls/academico/";$pag28_var="cboperiodo";$pag28_nom="Periodos";
		$pag29="exportar_resumen_acta.php";$pag29_fol="xls/academico/";$pag29_var="cboperiodo;cbogrupos";$pag29_nom="Periodos;Grupos";
		

		$rea_cie="*";
		$obj_bd3 = new data ();
		$obj_bd3->bd_consultar("SELECT * FROM m08t WHERE (per='$per_act')");
		if ($obj_bd3->numregistros > 0){
			$rea_cie="1";
		}else{
			/*if($coo=="1"){
				$rea_cie="1";
			}*/
		}

		$mat_per="";
		$obj_bd3->bd_consultar("SELECT per FROM `m08t` group by per");
		if ($obj_bd3->numregistros > 0){
			$i=0;
			while($i<$obj_bd3->numregistros){
				$r=$obj_bd3->bd_extraer();
				$mat_per.=$r['per'].";";
				$i++;
			}
		}

		$btn_imp='subir';
		$texto="
		<form action='class/academico/academico_valoraciones_importar.php' method='post' enctype='multipart/form-data'>
			<div id='encabezado'><h2>Valoraciones $ano</h2></div>
			<input name='txtdoc_uid' type='hidden' value='$cedula'/>
			<input name='txtcon' type='hidden' value='0'/>
			<input type='hidden' name='txtfec' id='txtfec' value='$fec'>
			<div id='formulario'>
			  <ul>
				  <li>
					  <label for='cboperiodo'>Período:</label>
					  <select name='cboperiodo' id='cboperiodo' onChange='ver_boton(this.id,&quot;$mat_per&quot;)'>";
							for($i=1;$i<=$per_act;$i++){
								$texto.="<option value='".$i."'";if($i==$per_act){$texto.=" selected";}$texto.=">".$i."° período</option>";	
							}
							if($per_act==4){
								if($rea_cie=="1"){
									$texto.="<option value='5'>Final</option>";	
								}
							}
						$texto.="
						</select>						
					</li>";
				$texto.="
					<li>
					<label for='cbogrupos'>Grupo:</label>";
				$obj_bd = new data ();
				$tipo="";
				if((($_SESSION['categoria']=="maestros") and ($_SESSION['tip']=='4'))||(($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')||($_SESSION['rec']=="1")){
					$tipo="1";
					$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");
					if ($obj_bd->numregistros > 0){		
						$texto.="<select name='cbogrupos' id='cbogrupos' onChange='cargaContenido(this.id,&quot;$cedula&quot;,&quot;$tipo&quot;)'>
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
				}else{
					if($tip=="1"){
						switch ($sec){
							case 0:
								if($ano<2018){
									$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='2') order by niv, gru");
								}else{
									$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='5') order by niv, gru");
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
								if($ano<2018){
									$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='6') and (niv<='8') order by niv, gru");
								}else{
									$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, CAST(gru AS SIGNED)");
								}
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
				}
				$texto.="</select>
					</li>
					<li>
						<label for='cboasignaturas'>Asignatura:</label>
						<select disabled='disabled' name='cboasignaturas' id='cboasignaturas'>
						 	<option value='0'>Seleccione una asignatura...</option>
						</select>
					</li>					
					<li><br></li>";
		$texto.="</ul>
			</div>";
		$texto.="
			<div id='registro_periodico' style='display: block;'>
				<div id='encabezado'><h2>Registros periodo</h2></div>
				<div id='formulario' style='text-align:left;'>	
					<ul>
						<li>";
			if(($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0')){

			}else{		
				$texto.="	<button type='button' class='bot_for' name='btningresar' id='btningresar' onclick='validar_all_cbo(&quot;$pag&quot;)'><i class='fa fa-indent fa-fw'></i>Ingresar</button>";
				if($rea_cie!="1"){
					$texto.="<button type='button' class='bot_for' id='btnimportar' onclick='mostrar_div(&quot;upload&quot;)'><i class='fa fa-upload fa-fw'></i>Importar</button>";
				}
				$texto.="	<button type='button' class='bot_for' id='btndescargar_valoraciones' onclick='descargar(&quot;$pag4&quot;,&quot;$pag4_fol&quot;,&quot;$pag4_var&quot;,&quot;$pag4_nom&quot;)'><i class='fa fa-download fa-fw'></i>Descargar</button>
							<button type='button' class='bot_for' name = 'btnobservaciones' id='btnaca_obs' onclick='validar_all_cbo(&quot;$pag8&quot;)'><i class='fa fa-indent fa-fw'></i>Observaciones</button>";
				if($rea_cie!="1"){
					$texto.="<button type='button' class='bot_for' id='inf_par' onclick='validar_per_gru(&quot;$pag25&quot;)' style='display: inline-block;'><i class='fa fa-print fa-fw'></i>Informe Parcial</button>";
				}else{
					$texto.="<button type='button' class='bot_for' id='inf_par' onclick='validar_per_gru(&quot;$pag25&quot;)' style='display: none;'><i class='fa fa-print fa-fw'></i>Informe Parcial</button>";
				}
				if($rea_cie!="1"){
					$texto.="<button type='button' class='bot_for' id='acu_par' onclick='validar_per_gru(&quot;$pag26&quot;)' style='display: inline-block;'><i class='fa fa-print fa-fw'></i>Acumulado</button>";
				}else{
					$texto.="<button type='button' class='bot_for' id='acu_par' onclick='validar_per_gru(&quot;$pag26&quot;)' style='display: none;'><i class='fa fa-print fa-fw'></i>Acumulado</button>";
				}
			}
			$texto.="		<button type='button' class='bot_for' id='btnreg_not_ind' title='Permite consultar las valoraciones de un estudiante' onclick='validar_per_gru(&quot;$pag12&quot;)'><i class='fa fa-indent fa-fw'></i>Valoraciones x Estudiante</button>";
			if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')){
				$texto.="	
							<button type='button' class='bot_for' id='btnreg_not_fal' title='Permite modificar las valoraciones finales de la asignatura seleccionada' onclick='validar_all_cbo(&quot;$pag13&quot;)'";if($rea_cie!="1"){/*$texto.=" style='visibility: hidden'";*/}$texto.="><i class='fa fa-indent fa-fw'></i>Definitivas x Asignatura</button>";
			}    					    		
			$texto.="  	</li>
				    	<li><br></li>
				    </ul>
				</div>
			</div>";
		if($rea_cie=="1"){
			$texto.="
			<div id='informes_periodo' style='display: block;'>";
		}else{
			$texto.="
			<div id='informes_periodo' style='display: none;'>";
		}
		$texto.="<div id='encabezado'><h2>Informes de Período</h2></div>
				<div id='formulario' style='text-align:left;'>    
					<ul>
						<li>		
				    		<button type='button' class='bot_for' id='inf_not' onclick='validar_per_gru(&quot;$pag7&quot;)'><i class='fa fa-print fa-fw'></i>Condensado Asignaturas</button>";
		if(($coo=="1")||($tip=='1')||(($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))){
			$texto.="		<button type='button' class='bot_for' id='btndescargar_condensado_asignaturas' onclick='descargar(&quot;$pag27&quot;,&quot;$pag27_fol&quot;,&quot;$pag27_var&quot;,&quot;$pag27_nom&quot;)' Title='Descargar Condensado de Valoraciones por Asignatura'><i class='fa fa-download fa-fw'></i> </button>";
		}
		$texto.="    		<button type='button' class='bot_for' id='inf_not' onclick='validar_per_gru(&quot;$pag9&quot;)'><i class='fa fa-print fa-fw'></i>Condensado Areas</button>";
		if(($coo=="1")||($tip=='1')||(($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))){
			$texto.="		<button type='button' class='bot_for' id='btndescargar_condensado_areas' onclick='descargar(&quot;$pag28&quot;,&quot;$pag28_fol&quot;,&quot;$pag28_var&quot;,&quot;$pag28_nom&quot;)' Title='Descargar Condensado de Valoraciones por Área'><i class='fa fa-download fa-fw'></i> </button>";
		}
		$texto.="    		
				    		<button type='button' class='bot_for' id='inf_not' onclick='validar_per_gru(&quot;$pag23&quot;)'><i class='fa fa-print fa-fw'></i>Condensado con Recuperaciones</button>
				    		<button type='button' class='bot_for' id='btndescargar_resumen_acta' onclick='descargar(&quot;$pag29&quot;,&quot;$pag29_fol&quot;,&quot;$pag29_var&quot;,&quot;$pag29_nom&quot;)'";if($per_act!='5'){$texto.=" style='visibility: visible;'";}$texto.="><i class='fa fa-download fa-fw'></i> Resumen - Acta</button>
				    	</li>
				    </ul>
				    <ul>
						<li>";
		if(($coo=="1")||($tip=='1')){
			$texto.="		<button type='button' class='bot_for' id='inf_not' onclick='validar_per(&quot;$pag20&quot;)'><i class='fa fa-indent fa-fw'></i>Resumen x Desempeños</button>";
		}
		$texto.="		</li>
		   				<li><br></li>
				    </ul>
				</div>
			</div>";
		if($rea_cie=="1"){
			$texto.="
			<div id='informes_acumulados' style='display: block;'>";
		}else{
			$texto.="
			<div id='informes_acumulados' style='display: none;'>";
		}
		$texto.="
				<div id='encabezado'><h2>Informes Acumulados Año Lectivo</h2></div>
				<div id='formulario' style='text-align:left;'>
					<ul>
						<li>		
				    		<button type='button' class='bot_for' id='inf_not' onclick='validar_per_gru(&quot;$pag18&quot;)'><i class='fa fa-print fa-fw'></i>Acumulado Asignaturas</button>
				    		<button type='button' class='bot_for' id='inf_not' onclick='validar_per_gru(&quot;$pag19&quot;)'><i class='fa fa-print fa-fw'></i>Acumulado Areas</button>
				    		<button type='button' class='bot_for' id='inf_fal_asi' onclick='validar_per_gru(&quot;$pag10&quot;)'";if($per_act!='3'){$texto.=" style='visibility:hidden;'";}$texto.="><i class='fa fa-print fa-fw'></i>Faltantes x Asignaturas</button>
		   					<button type='button' class='bot_for' id='inf_fal_are' onclick='validar_per_gru(&quot;$pag11&quot;)'";if($per_act!='3'){$texto.=" style='visibility:hidden;'";}$texto.="><i class='fa fa-print fa-fw'></i>Faltantes x Áreas</button>
		   				</li>
		   				<li><br></li>
				    </ul>
				</div>
			</div>
			<div id='comisiones' style='display: none;'>";
		if(($coo=="1")||(($_SESSION['categoria']=='empleados')&&($tip=='0'))){
			$texto.="
				<div id='encabezado'><h2>Comisiones de Evaluación y Promoción</h2></div>
				<div id='formulario' style='text-align:left;'>
					<ul>
						<li>";
			if($coo=="1"){
				$texto.="	<button type='button' class='bot_for' id='btnfrases_finales_antes' onclick='validar_per_gru(&quot;$pag14&quot;)'><i class='fa fa-comment fa-fw'></i>Comisi&oacute;n Antes Recuperaciones</button>
							<button type='button' class='bot_for' id='btnfrases_finales_despues' onclick='validar_per_gru(&quot;$pag15&quot;)'><i class='fa fa-comment fa-fw'></i>Comisi&oacute;n Despu&eacute;s Recuperaciones</button>";
			}
			$texto.="		<button type='button' class='bot_for' id='btnresumen_comision' onclick='validar_per(&quot;$pag21&quot;)'><i class='fa fa-indent fa-fw'></i>Resumen Comisi&oacute;n</button>
							<button type='button' class='bot_for' id='btnresumen_comision' onclick='validar_per(&quot;$pag22&quot;)'><i class='fa fa-indent fa-fw'></i>Resumen No Aprobados</button>
						</li>
		   				<li><br></li>
				    </ul>
			    </div>";
		}	    
		$texto.="
				<div id='encabezado'><h2>Recuperaciones Final Año Lectivo</h2></div>
				<div id='formulario' style='text-align:left;'>
					<ul>
						<li>
							<button type='button' class='bot_for' id='btnrecuperaciones' onclick='validar_all_cbo(&quot;$pag16&quot;)'><i class='fa fa-indent fa-fw'></i>Recuperaciones</button>
							<button type='button' class='bot_for' id='btninf_rec' onclick='validar_per_gru(&quot;$pag17&quot;)'><i class='fa fa-print fa-fw'></i>Condensado Recuperaciones</button>
						</li>
		   				<li><br></li>
				    </ul>
				</div>
			</div>";
		
		/*<form action='page.php?p=$pag5' method='post' name='frmupload' enctype='multipart/form-data'>
					<input type='hidden' id='txtper' name='txtper' value='$per_act'>
					<input type='file' name='txtarc' id='txtarc' placeholder='Nombre de Archivo' title='Nombre de Archivo' accept='application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' required>
					<button type='button' id='btnenviar' class='bot_for' onclick='validar_archivo(this.form)'>Subir</button> 
				</form>
				</li>*/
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
	 	</form>
	 	";		
		return $texto;			   
	}

	function academico_valoraciones_individual($portal)
	{
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_lec'];
		
		$var_cp=explode(";",$_REQUEST['cp']);

		$per=$var_cp[0];
		$gru=$var_cp[1];

		$obj_fun= new functions();

		$texto.="<div id='encabezado_lista'><h2>Valoración Por Estudiante - Periodo ".$per."° de $ano_mat</h2></div>";

		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$rea_cie="*";
		$obj_bd3 = new data ();
		$obj_bd3->bd_consultar("SELECT * FROM m08t WHERE (per='$per')");
		if ($obj_bd3->numregistros > 0){
			$rea_cie="1";
		}

		$obj_bd->bd_consultar("Select * from m10t where (gru='$gru') order by gru, ape_est, nom_est");
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:3%'><h4>N°</h4></div>
						 <div id='col2' style='width:7%'><h4>Grupo</h4></div>
						 <div id='col3' style='width:10%'><h4>Código</h4></div>
						 <div id='col4' style='width:29%'><h4>Apellidos</h4></div>
						 <div id='col5' style='width:29%'><h4>Nombre</h4></div>
						 <div id='col6' style='width:3%'><img src='img/listados.png' width='20' height='20' title='Señale un estudiante para ver sus Valoraciones'></div>";
			if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')){
				$texto.="<div id='col7' style='width:3%'><img src='img/prog.png' width='20' height='20' title='Señale un registro para Certificado'></div>";
				$texto.="<div id='col8' style='width:3%'><img src='img/informe3.png' width='20' height='20' title='Señale un registro para Certificado Detallado'></div>";
				if($rea_cie=="1"){
					$texto.="<div id='col9' style='width:3%'><img src='img/autoriza.png' width='20' height='20' title='Señale un registro para Valoraciones Finales de Periodo'></div>";
				}
				if($_SESSION['env_inf_par']=='1'){
					$texto.="<div id='col10' style='width:7%'><h4>Envío</h4></div>";
				}
			}
			$texto.="</li>";
			
			$pag1=$obj_fun->encrypt($portal.'_valoraciones_individual_finales');
			$pag2=$obj_fun->encrypt($portal.'_valoraciones_individual_certificado_parcial_generar');
			$pag3=$obj_fun->encrypt($portal.'_valoraciones_individual_valoraciones');

			$men='';
			
			date_default_timezone_set("America/Bogota");
			$hor=date('H:i', time());
			$fec=date('Y-m-d', time());
			//$hor_mod_not=date("h:i",strtotime('+30 minute',strtotime($hor)));

			$i=1;
			$fondo=false;
			$fila=0;
			if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')){
				if($rea_cie=="1"){
		        	$tot_ti=4;
		        }else{
		        	$tot_ti=2;
		        }
		    }else{
		    	$tot_ti=1;
		    }
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$cod_est=$registro["cod_est"];
				$codenc=$obj_fun->encrypt($cod_est);
				$gru=$registro["gru"];
				$ape1=$registro["ape_est"];
				$nom1=$registro["nom_est"];
				$fol_mat=$registro["fol_mat"];
				$cp=$cod_est.";".$per.";".$gru;
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:3%'>{$i}</div>
							 <div id='col2' style='width:7%'>{$gru}</div>
							 <div id='col3' style='width:10%'>{$cod_est}</div>
							 <div id='col4' style='width:29%'>{$ape1}</div>
							 <div id='col5' style='width:29%'>{$nom1}</div>
							 <div id='col6' style='width:3%'><a href='#' onclick='javascript:abrir_enlace(&quot;$pag3&quot;,&quot;$men&quot;,&quot;&quot;,&quot;$cp&quot;)'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/listados.png' width='20' height='20' title='Valoraciones del Estudiante'></a></div>";
				if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0'))||($_SESSION['coo']=='1')){
					$texto.="<div id='col7' style='width:3%'><a href='#' onclick='javascript:abrir_enlace(&quot;$pag2&quot;,&quot;$men&quot;,&quot;&quot;,&quot;$cp&quot;)'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/prog.png' width='20' height='20' title='Certificado Parcial'></a></div>";
					$cp.=";1";
					$texto.="<div id='col8' style='width:3%'><a href='#' onclick='javascript:abrir_enlace(&quot;$pag2&quot;,&quot;$men&quot;,&quot;&quot;,&quot;$cp&quot;)'><img id='icono_listado".$fila."_2' style='visibility : hidden;' class='ocultar' src='img/informe3.png' width='20' height='20' title='Certificado Parcial Detallado'></a></div>";
					if($rea_cie=="1"){
						$texto.="
							<div id='col9' style='width:3%'><a href='#' onclick='javascript:abrir_enlace(&quot;$pag1&quot;,&quot;$men&quot;,&quot;&quot;,&quot;$cp&quot;)'><img id='icono_listado".$fila."_3' style='visibility : hidden;' class='ocultar' src='img/autoriza.png' width='20' height='20' title='Valoraciones Finales'></a></div>";
					}
					if($_SESSION['env_inf_par']=='1'){
						$obj_bd3->bd_consultar("SELECT * FROM v52t_".$per." WHERE (cod_est='$cod_est')","no");
						if ($obj_bd3->numregistros > 0){
							$r3 = $obj_bd3->bd_extraer();
							if($r3['env_cor']=='1'){
								$texto.="
									<div id='col10' style='width:3%'><img src='img/email.png' width='20' height='20' title='Informe Parcial enviado a: ".$r3['cor_pad'].", ".$r3['cor_mad']."'></div>";
							}else{
								$texto.="
									<div id='col10' style='width:3%'></div>";
							}
							if($r3['con_rec']=='1'){
								$texto.="
									<div id='col11' style='width:3%'><img src='img/chulito.png' width='20' height='20' title='Recibido y Confirmado por los Padres de Familia'></div>";
							}else{
								$texto.="
									<div id='col11' style='width:3%'></div>";
							}
						}else{
							$texto.="
							<div id='col10' style='width:3%'></div>
							<div id='col11' style='width:3%'></div>";
						}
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
		$obj_bd3->bd_desconectar();
		return $texto;	
	}

	function academico_valoraciones_individual_valoraciones($portal){
		$obj_fun= new functions();

		$var_cp=explode(";",$_REQUEST['cp']);
		$cod=$var_cp[0];
		$per=$var_cp[1];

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
							<li style='color: #000000;'>
								<div class='col_val_asignatura' style='width: 45%;'></div>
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
							$obj_bd2->bd_consultar("SELECT cod_est FROM m52t_".$per." WHERE (cod_est='".$cod."') and (cod_asi='$cod_asi')");
							if ($obj_bd2->numregistros > 0)
							{
								$per_gru_foc = true;
							}
							$j++;
						}
					}
					if((!$es_gru_foc)||($per_gru_foc)){
						$obj_bd->bd_consultar("SELECT fec_act, des, id FROM v05t WHERE (gru='".$gru."') and (cod_asi='$cod_asi') and (per='$per') ORDER BY id, fec_act");
						if ($obj_bd->numregistros > 0)
						{
							$j=1;
						 	$can_not=0;
						 	$acu=0;
							while($j<=$obj_bd->numregistros)
							{
								$r=$obj_bd->bd_extraer();

								$obj_bd2->bd_consultar("SELECT fec, val_not FROM v10t_".$per." WHERE (cod_est='".$cod."') and (id_not='{$r['id']}')");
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
							$texto.="	</div>
										<div id='cont_val_asignatura_".$i."' class='cont_val_asignatura'>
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
								$texto.="		</ul>";
							}
							$texto.="
											</div>
										</div>";
						}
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
	

	function academico_valoraciones_individual_finales($portal){
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];

		$per_act=$this->buscar_periodo();
		if($_REQUEST["cp"]){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$cod_est=$var_cp[0];
			$per=$var_cp[1];
			$gru=$var_cp[2];
		}else{
			$per=$_REQUEST['per'];
			$gru=$_REQUEST['g'];
			$cod_est=$_REQUEST['c'];			
		}

		$cp=$cod_est.";".$per.";".$gru.";";
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt($portal.'_valoraciones_digitar_faltantes_guardar');
		$pag2=$obj_fun->encrypt($portal.'_valoraciones_individual_finales');
		$pag3="pdf/inf_val.php";
		$pag4=$obj_fun->encrypt($portal.'_valoraciones_digitar_faltantes_borrar');
		

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		
		$rea_cie="";
		$obj_bd3 = new data ();
		$obj_bd3->bd_consultar("SELECT * FROM m08t WHERE (per='$per') and (gru='$gru')");
		if ($obj_bd3->numregistros > 0){
			$registro3 = $obj_bd3->bd_extraer();
			$rea_cie=$registro3['rea_cie_asi'];
		}else{
			$rea_cie="0";
		}
		if($rea_cie=="1"){
			$obj_bd = new data ();
			$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (cod_est='$cod_est') LIMIT 1");
			if ($obj_bd->numregistros > 0)
			{		
				$registro = $obj_bd->bd_extraer();
				$nom_est=$registro['ape_est']." ".$registro['nom_est'];
			}
			$texto="
			<div id='encabezado'><h2>Valoraciones Finales de Período $ano</h2></div>
			<div id='formulario'>
				<ul>
					<li style='display: inline-block; width: 10%;'>
						<label for='txtper2' style='display: inline-block; width: 57%;'>Período</label>
						<input type='text' style='display: inline-block; width: 37%;' id='txtper2' value='$per' name='txtper2' required disabled='disabled'/>
					</li>			
					<li style='display: inline-block; width: 10%;'>
						<label for='txtgru2' style='display: inline-block; width: 47%;'>Grupo</label>
						<input type='text' style='display: inline-block; width: 47%;' id='txtgru2' value='$gru' name='txtgru2' required disabled='disabled'/>
					</li>			
					<li style='display: inline-block; width: 70%;'>
						<label for='txtasi2' style='display: inline-block; width: 10%;'>Estudiante</label>
						<input type='text' style='display: inline-block; width: 84%;' id='txtest2' value='$nom_est' name='txtest2' required disabled='disabled'/>
					</li>
					<li style='display: inline-block; width: 5%;'>
						<button type='button' class='bot_for' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)' title='Imprimir'><i class='fa fa-print fa-fw'></i></button>
					</li>
				</ul>
				
			</div>
			<div id='tabla'>";
			$obj_fun= new functions();
			$tabla="v16t_".$per;

			$obj_bd = new data();
			$obj_bd->bd_consultar("SELECT cod_asi, m05t.des FROM (v01t INNER JOIN m05t ON v01t.cod_asi=m05t.cod) WHERE (gru='{$gru}') and (est='1') GROUP BY cod_asi, m05t.des ORDER BY m05t.des");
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
					  	<th>Asignatura</th>";
				$texto.="<th title='Definitiva'>Def</th>";
				$texto.="<th title='Definitiva'>Es Recuperación?</th>";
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
						$asi=$registro[0];
						$val_not="";
						$por_acu='0';			  

				$texto.="<tr>
						<td>{$registro[1]}</td>";
						$rec="";
			  			$obj_bd2 = new data ();
						$obj_bd2->bd_consultar("SELECT val_not, por_acu, rec FROM v30t_".$per." WHERE (cod_est='{$cod_est}') and (cod_asi='$asi')");
						if ($obj_bd2->numregistros > 0){
							$registro2=$obj_bd2->bd_extraer();
							$val_not=($registro2["val_not"]);
							$por_acu=($registro2["por_acu"]);
							$rec=($registro2["rec"]);
						}else{
							$obj_bd2->bd_consultar("SELECT val_not, por_acu FROM {$tabla} WHERE (cod_est='{$cod_est}') and (cod_asi='$asi')");
							if ($obj_bd2->numregistros > 0){
								$registro2=$obj_bd2->bd_extraer();
								$val_not=($registro2["val_not"]);
								$por_acu=($registro2["por_acu"]);
							}
						}
						$cad_not.=$val_not.";";
						$cad_por.=$mat_por[$k].";";
						$cad_id.=$mat_not[$k].";";
						$cp=$gru.";".$per.";".$asi.";".$cod_est.";".$val_not.";";
						$texto.="<td contenteditable='$editar' title='' onBlur='grabar_Nota_Definitiva(&quot;$pag&quot;,&quot;$pag4&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;)' style='text-align: right;'>$val_not</td>";
						if($val_not!=""){
							$texto.="<td ><input type='checkbox' name='chkrec".$asi."_".$cod_est."' id='chkrec".$asi."_".$cod_est."' value='1' onChange='marcar_recuperacion(&quot;$cp&quot;)'";if($rec=='1'){$texto.=" checked";}$texto.="><label for='chkrec".$asi."_".$cod_est."' title='Al activar esta casilla, la nota se tomará como una recuperación'><span></span></label></td>";
						}
				$texto.="</tr>";
						$i++;	
					}

		$texto.="</tbody>
				</table>
			</div>
				";
			}
		}else{
			$texto.="<div id='encabezado'><h2>Debe Realizar el Cierre de Asignaturas de este Grupo</h2></div>";
		}
		return $texto;
	}

	function academico_valoraciones_individual_certificado_parcial_generar($portal)
	{
		print "<script>alert('Este informe puede demorar unos minutos.')</script>";
		$texto= "<script>window.location='pdf/inf_cer_not_par.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function academico_valoraciones_digitar($portal){
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];

		$per_act=$this->buscar_periodo();
		if(isset($_REQUEST["cp"])){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$gru=$var_cp[0];
			$per=$var_cp[1];
			$asi=$var_cp[2];
		}else{
			$per=$_REQUEST['per'];
			$gru=$_REQUEST['g'];
			$asi=$_REQUEST['a'];			
		}

		$cp=$gru.";".$per.";".$asi.";";
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt($portal.'_valoraciones_digitar_guardar');
		$pag2=$obj_fun->encrypt($portal.'_valoraciones');
		$pag3="pdf/inf_val.php";
		$pag4=$obj_fun->encrypt($portal.'_valoraciones_digitar_borrar');
		$pag5=$obj_fun->encrypt($portal.'_valoraciones_digitar_guardar_cambio_nota');
		
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		
		$rea_cie="";
		$obj_bd = new data ();
		$obj_bd1 = new data ();

		$obj_bd->bd_consultar("SELECT * FROM m08t WHERE (per='$per') and (gru='$gru')");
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
				
				$obj_bd->bd_consultar("SELECT * FROM m02t WHERE (ced_pro='$ced')");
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
		$sql="SELECT * FROM m52t_".$per." WHERE (gru='$gru') and (cod_asi='$asi') limit 1";
		$obj_bd1->bd_consultar("SELECT * FROM m52t_".$per." WHERE (gru='$gru') and (cod_asi='$asi') limit 1");
		if ($obj_bd1->numregistros == 0){
			$obj_bd->bd_consultar("Select * from m05t where (cod='$asi')");
			if ($obj_bd->numregistros > 0)
			{		
				$registro = $obj_bd->bd_extraer();
				$nom_asi=$registro['des'];
			}
			$texto = $sql."
			<div id='encabezado'><h2>Digitación de Valoraciones $ano</h2></div>
			<div id='formulario'>
				<ul>
					<li style='display: inline-block; width: 10%;'>
						<label for='txtper2' style='display: inline-block; width: 57%;'>Período</label>
						<input type='text' style='display: inline-block; width: 37%;' id='txtper2' value='$per' name='txtper2' required disabled='disabled'/>
					</li>			
					<li style='display: inline-block; width: 10%;'>
						<label for='txtgru2' style='display: inline-block; width: 47%;'>Grupo</label>
						<input type='text' style='display: inline-block; width: 47%;' id='txtgru2' value='$gru' name='txtgru2' required disabled='disabled'/>
					</li>			
					<li style='display: inline-block; width: 70%;'>
						<label for='txtasi2' style='display: inline-block; width: 10%;'>Asignatura</label>
						<input type='text' style='display: inline-block; width: 84%;' id='txtasi2' value='$asi $nom_asi' name='txtasi2' required disabled='disabled'/>
					</li>
					<li style='display: inline-block; width: 5%;'>
						<button type='button' class='bot_for' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)' title='Imprimir'><i class='fa fa-print fa-fw'></i></button>
					</li>
				</ul>
			</div>
			<div id='tabla'>";
			
			$obj_fun= new functions();
			$tabla="v10t_".$per;
			if($per==$per_act){
				$consulta="Select cod_est, ape_est, nom_est from m10t where (gru='$gru') and (can='') and (mat='1') order by ape_est, nom_est";
				$obj_bd->bd_consultar($consulta);
			}else{
				$listado=array();
				$consulta="Select cod_est from v10t_".$per." where (gru='$gru')  group by cod_est";
				$obj_bd->bd_consultar($consulta);
				//$texto="Registros ".$obj_bd->numregistros."<br>";
				if ($obj_bd->numregistros > 0)
				{
					$i=1;
					while ($i<=$obj_bd->numregistros){
						$registro = $obj_bd->bd_extraer();
						$cod_est=($registro['cod_est']);
						//$texto.="Código ".$cod_est."<br>";
						$obj_bd1->bd_consultar("Select cod_est, ape_est, nom_est from m10t where cod_est='$cod_est' LIMIT 1");
						if ($obj_bd1->numregistros > 0)
						{
							$registro1 = $obj_bd1->bd_extraer();
							$listado[]=$registro1;
							//$texto.="Datos ".$registro1[0].", ".$registro1[1].", ".$registro1[2]."<br>";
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
			
			if ($obj_bd->numregistros > 0){
				$mat_not="";
				$mat_por="";
				$mat_not=array();
				$mat_por=array();
				$texto.="
				<table class='styled-table'>
				  <thead>
					<tr>
					  	<th rowspan='2'>N°</th>
						<th rowspan='2'>Código</th>
						<th rowspan='2'>Nombre</th>";
				
				$obj_bd1->bd_consultar("SELECT id, des, fec_act, por FROM v05t WHERE (gru='$gru') and (per='$per') and (cod_asi='$asi') and (cod_est='') and (inc='') order by id");
				if ($obj_bd1->numregistros > 0){
					$j=1;
					while ($j<=$obj_bd1->numregistros){
						$registro1 = $obj_bd1->bd_extraer();
						$id_not=$registro1["id"];
						$por=$registro1["por"];
						$des_act=$registro1["des"];
						$des=$registro1["des"];
						$mat_not[]=$id_not;
						$mat_por[]=$por;
						$fec_act=$registro1["fec_act"];
						if($fec_act!="0000-00-00"){$des=$fec_act." - ".$des;}
						$texto.="<th title='{$des}' id='th_".$id_not."' style='text-align: right;'><a href='javascript:cambiar_fecha_nota(&quot;$id_not&quot;,&quot;$fec_act&quot;,&quot;$des_act&quot;,&quot;$per&quot;)'>N{$j}</a><input type='hidden' id='txtfec_act_".$id_not."' title='txtfec_act_".$id_not."' value='$fec_act'></th>";
						$j++;
					}
					if($_SESSION['not_por']==""){
						$texto.="
						<th title='Definitiva' style='text-align: right;'>% Acu</th>";
					}else{
						$texto.="
						<th title='Definitiva' style='text-align: right;'>Def</th>";
					}
				}
				$texto.="
					</tr>";
				if($_SESSION['not_por']==""){
					$texto.="
					<tr>";
					$tot=0;	
					for($p=0;$p<count($mat_por);$p++){
						$texto.="<th style='text-align: right;'>{$mat_por[$p]} %</th>";
						$tot+=$mat_por[$p];
					}	
				$texto.="
						<th id='txtpor_acu' name='txtpor_acu' style='text-align: right;'>{$tot} %</th>
					</tr>";
				}
				$texto.="
				  </thead>
				  <tbody>";
				
				 	$i=0;
				 	$obj_bd2 = new data ();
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
						//buscar si el estudiante tiene valoracion diferente en esta asignatura
						$consulta2="SELECT * FROM v05t WHERE (cod_est='{$registro[0]}') and (cod_asi='$asi') and (per='$per') LIMIT 1";
						//$texto.="<td>{$consulta2}</td>";
						$obj_bd2->bd_consultar($consulta2,"false");
						if ($obj_bd2->numregistros == 0){ 

							$linea=$i+1;			  
					$texto.="<tr>
							<td>{$linea}</td>
					  		";
					  		$filename="img/fotos_".$_SESSION["ie"]."/miniaturas/".$registro[0].".JPG";
					  		if(!file_exists($filename)){
					  			$filename="img/fotos_".$_SESSION["ie"]."/miniaturas/".$registro[0].".jpg";
					  		}
					  		if(file_exists($filename)){
					  			$texto.="<td>
					  					<a class='con_imagen'>{$registro[0]}<img src='".$filename."?".filemtime($filename)."' alt='".$filename."?".filemtime($filename)."'></a>
					  					</td>
					  					<td>
					  					<a class='con_imagen'>{$registro[1]} {$registro[2]}<img src='".$filename."?".filemtime($filename)."' alt='".$filename."?".filemtime($filename)."'></a>
					  					</td>";
					  		}else{
					  			$texto.="<td>{$registro[0]}</td>
					  					 <td style='text-align: left;'>{$registro[1]} {$registro[2]}</td>";
					  		}
					  		$consulta2="SELECT val_not, fec, v10t_".$per.".ced_mae, id_not FROM (v10t_".$per." INNER JOIN v05t ON v10t_".$per.".id_not=v05t.id) WHERE (v10t_".$per.".cod_est='{$registro[0]}') and (v10t_".$per.".cod_asi='$asi') and (v10t_".$per.".gru='$gru') order by id_not";
							/*$texto.="<td>{$consulta2}</td>";	*/
							$index=1;
							$obj_bd2->bd_consultar($consulta2,"false");
							if ($obj_bd2->numregistros > 0){ 	
								$j=0;
								$k=0;
								while($j<$obj_bd2->numregistros){   //recorre las valoraciones
									$registro2=$obj_bd2->bd_extraer();
									$id_not=$registro2["id_not"];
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
										$cp=$gru.";".$per.";".$asi.";".$registro[0].";".$mat_not[$k].";".$fec.";".$val_not.";".$mat_not[$k].";";
										$texto.="<td contenteditable='$editar' title='$val_not' onKeyDown='return solo_numeros(event)' tabindex='".$index."' onBlur='grabar_Nota(&quot;$pag&quot;,&quot;$pag4&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;,&quot;{$_SESSION['des_sup']}&quot;,&quot;$editar&quot;,&quot;".$_SESSION['not_por']."&quot;,&quot;$pag5&quot;,&quot;".$_SESSION['tru_not']."&quot;)' style='text-align: right;'>$val_not</td>";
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
										$val_not="";
										$cad_not.=$val_not.";";
										$cad_por.=$mat_por[$k].";";
										$cad_id.=$mat_not[$k].";";
										$cp=$gru.";".$per.";".$asi.";".$registro[0].";".$mat_not[$k].";".$fec.";".$val_not.";".$mat_not[$k].";";
										$texto.="<td class='table-td-empty' contenteditable='$editar' title='$val_not' onKeyDown='return solo_numeros(event)' tabindex='".$index."'  onBlur='grabar_Nota(&quot;$pag&quot;,&quot;$pag4&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;,&quot;{$_SESSION['des_sup']}&quot;,&quot;$editar&quot;,&quot;".$_SESSION['not_por']."&quot;,&quot;$pag5&quot;,&quot;".$_SESSION['tru_not']."&quot;)' style='text-align: right;'>$val_not</td>";
										$k++;
										$index++;
										goto volver;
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
									$cad_id.=$mat_not[$k].";";
									$cp=$gru.";".$per.";".$asi.";".$registro[0].";".$mat_not[$k].";".$fec.";".$val_not.";".$mat_not[$k].";";
									$texto.="<td class='table-td-empty' contenteditable='$editar' title='$val_not' onKeyDown='return solo_numeros(event)' tabindex='".$index."'  onBlur='grabar_Nota(&quot;$pag&quot;,&quot;$pag4&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;,&quot;{$_SESSION['des_sup']}&quot;,&quot;$editar&quot;,&quot;".$_SESSION['not_por']."&quot;,&quot;$pag5&quot;,&quot;".$_SESSION['tru_not']."&quot;)' style='text-align: right;'>$val_not</td>";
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
								$cad_id.=$mat_not[$k].";";
								$cp=$gru.";".$per.";".$asi.";".$registro[0].";".$mat_not[$k].";".$fec.";".$val_not.";".$mat_not[$k].";";
								$texto.="<td class='table-td-empty' contenteditable='$editar' title='$val_not' onKeyDown='return solo_numeros(event)' tabindex='".$index."'  onBlur='grabar_Nota(&quot;$pag&quot;,&quot;$pag4&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;,&quot;{$_SESSION['des_sup']}&quot;,&quot;$editar&quot;,&quot;".$_SESSION['not_por']."&quot;,&quot;$pag5&quot;,&quot;".$_SESSION['tru_not']."&quot;)' style='text-align: right; box-shadow: 0 0 5px #d45252;'>$val_not</td>";
								$k++;
								$index++;
				  			}
				  			if($_SESSION['not_por']=="1"){
				  				if($can_not!=0){$pro=$acu/$can_not;$acu=$pro;}		  				
				  			}
					  		$acu=$obj_fun->redondear($acu,1);
					  		$texto.="<td style='text-align: right;'><input type='text' title='$acu' id='txtdef_".$registro[0]."' style='text-align: right; width: 30px;";if($acu<=$_SESSION['des_baj']){$texto.=" background:#FF4040;";}$texto.="' value='$acu' readonly><input type='hidden' maxlength='3' id='txtcad_not_".$registro[0]."' title='txtcad_not_".$registro[0]."' value='$cad_not'><input type='hidden' maxlength='3' id='txtcad_por_".$registro[0]."' title='txtcad_por_".$registro[0]."' value='$cad_por'><input type='hidden' maxlength='3' id='txtcad_id_".$registro[0]."' title='txtcad_id_".$registro[0]."' value='$cad_id'></td>";
					$texto.="</tr>";
						}
						$i++;	
					}
					$obj_bd2->bd_desconectar();
			$texto.="</tbody>
					</table>";
				}
			$texto.="
				</div>";
		}else{
			$registro1 = $obj_bd1->bd_extraer();
			$obj_bd1->bd_consultar("SELECT * FROM m48t WHERE (id='".$registro1['cod_gru_foc']."')");
			if ($obj_bd1->numregistros > 0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$texto.="<div id='encabezado'><h2>Atención!</h2></div>
						 <p style='color:#000;'>Esta Asignatura en el grupo $gru, pertenece al grupo focal:".$registro1['des']."<br><br>Para digitar valoraciones ingrese a GRUPOS FOCALES </p>";
			}
		}
		
		return $texto;
	}

	function academico_valoraciones_digitar_borrar($portal){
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
		$obj_bd->bd_consultar("SELECT * FROM m08t WHERE (per='{$var_cp[1]}') and (gru='{$var_cp[0]}')", "No");
		if ($obj_bd->numregistros > 0){
			$registro3 = $obj_bd->bd_extraer();
			$rea_cie=$registro3['rea_cie_asi'];
			$rea_cie_are=$registro3['rea_cie_are'];
		}
		$obj_bd->bd_consultar("SELECT * FROM m08t WHERE (per='5') and (gru='{$var_cp[0]}')", "No");
		if ($obj_bd->numregistros > 0){
			$registro3 = $obj_bd->bd_extraer();
			$rea_cie_5=$registro3['rea_cie_asi'];
			$rea_cie_are_5=$registro3['rea_cie_are'];
		}

		$calcular_definitiva='false';

		$obj_bd1->bd_consultar("SELECT id, val_not, fec FROM {$_POST["tabla"]} WHERE (id_not='{$var_cp[4]}') and (cod_est='{$var_cp[3]}')", "No");
		if ($obj_bd1->numregistros > 0){
			$registro1=$obj_bd1->bd_extraer();
			$condicion="id='".$registro1['id']."'";
			$obj_bd->bd_eliminar_cond('v10t_'.$var_cp[1],$condicion, "No");

			if($var_cp[8]){
				$campos="ced_mae, cod_asi, gru, cod_est, id_not, val_ant, val_not, raz_cam, fec_cre, hor_cre";
				$valores="'$ced_mae', '{$var_cp[2]}', '{$var_cp[0]}', '{$var_cp[3]}', '{$var_cp[4]}', '{$var_cp[6]}', '{$obj_fun->redondear($_POST["valor"],1)}', '{$var_cp[8]}', '$fec_cre', '$hor_cre'";
				$obj_bd->bd_insertar('v12t_'.$var_cp[1],$campos,$valores, "No");
			}
			$calcular_definitiva='true';
		}
		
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

			$obj_bd1->bd_consultar("SELECT id FROM v16t_".$var_cp[1]." WHERE (cod_est='{$var_cp[3]}') and (cod_asi='{$var_cp[2]}')", "No");
			if ($obj_bd1->numregistros == 0){
				$campos="ced_mae, cod_asi, gru, cod_est, val_not, por_acu, fec_cre, hor_cre";
				$valores="'$ced_mae', '{$var_cp[2]}', '{$var_cp[0]}', '{$var_cp[3]}', '{$def}', '{$por_acu}', '$fec_cre', '$hor_cre'";
				$obj_bd->bd_insertar('v16t_'.$var_cp[1],$campos,$valores, "No");
			}else{
				$condicion="(cod_est='{$var_cp[3]}') and (cod_asi='{$var_cp[2]}')";			
				$valores="val_not = '".$def."', por_acu='{$por_acu}'";
				$obj_bd->bd_modificar_cond('v16t_'.$var_cp[1],$valores,$condicion, "No");
			}

			$obj_bd1->bd_consultar("SELECT ape_est, nom_est, m10t.gru, m03t.niv, per_pro_ant FROM (m10t INNER JOIN m03t ON m10t.gru=m03t.gru) WHERE m10t.cod_est='{$var_cp[3]}' LIMIT 1", "No");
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
				$obj_bd1->bd_consultar("SELECT cod_are FROM m05t WHERE cod='{$var_cp[2]}' LIMIT 1", "No");
				if ($obj_bd1->numregistros > 0){
					$registro1=$obj_bd1->bd_extraer();
					$cod_are=$registro1[0];
					//Buscamos las definitivas de cada una de las asignaturas con su respectiva intensidad horaria y calculamos la definitiva del área
					$obj_bd1->bd_consultar("SELECT cod, n".$niv." FROM m05t WHERE (cod_are='{$cod_are}') and (n".$niv."!='0')", "No");
					if ($obj_bd1->numregistros > 0){
						$i=0;
						$sum_not=0;
						$sum_not_pue=0;
						$tot_hor=0;
						$por_are=100;
						while($i<$obj_bd1->numregistros){
							$registro1=$obj_bd1->bd_extraer();
							$cod_asi2=$registro1[0];
							$ih=$registro1[1];

							$obj_bd->bd_consultar("SELECT val_not, por_acu FROM v16t_".$var_cp[1]." WHERE (cod_est='{$var_cp[3]}') and (cod_asi='{$cod_asi2}') and (val_not!='')", "No");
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
						$obj_bd1->bd_consultar("SELECT id, val_not FROM v17t_".$var_cp[1]." WHERE (cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}')", "No");
						if ($obj_bd1->numregistros > 0){
							$registro1=$obj_bd1->bd_extraer();
							$val_are=($registro1['val_not']);

							if($val_are!=$def){
								$condicion="(cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}')";			
								$valores="val_not = '".$def."', por_acu='{$por_are}', pro_pue='$def_pue'";
								$obj_bd->bd_modificar_cond('v17t_'.$var_cp[1],$valores,$condicion, "No");
							}
						}else{
							$campos="ced_mae, cod_are, gru, cod_est, val_not, por_acu, fec_cre, hor_cre, pro_pue";
							$valores="'$ced_mae', '$cod_are', '{$var_cp[0]}', '{$var_cp[3]}', '{$def}', '{$por_are}', '$fec_cre', '$hor_cre', '$def_pue'";
							$obj_bd->bd_insertar('v17t_'.$var_cp[1],$campos,$valores, "No");
						}

						$pro_are=0;
						$pro_are_pue=0;
						//se debe tomar las definitivas del estudiante para calcular el nuevo promedio y los puestos
						$obj_bd1->bd_consultar("SELECT val_not, cal_pro, pro_pue FROM (v17t_".$var_cp[1]." INNER JOIN m04t ON v17t_".$var_cp[1].".cod_are=m04t.cod) WHERE (cod_est='{$var_cp[3]}') and (val_not!='0')", "No");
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
						$obj_bd1->bd_consultar("SELECT * FROM v29t_".$var_cp[1]." WHERE (cod_est='{$var_cp[3]}')", "No");
						if ($obj_bd1->numregistros > 0){
							$condicion="(cod_est='{$var_cp[3]}')";			
							$valores="pro = '".$pro_are."', pro_pue='".$pro_are_pue."'";
							$obj_bd->bd_modificar_cond('v29t_'.$var_cp[1],$valores,$condicion, "No");
						}else{
							$nombre = $ape_est.' '.$nom_est;
							$campos="gru, cod_est, nom_est, pro, num, pro_pue";
							$valores="'{$var_cp[0]}', '{$var_cp[3]}', '$nombre', '{$pro_are}', '0', '{$pro_are_pue}'";
							$obj_bd->bd_insertar('v29t_'.$var_cp[1],$campos,$valores, "No");
						}
						$obj_bd1->bd_consultar("SELECT * FROM v29t_".$var_cp[1]." WHERE (gru='{$var_cp[0]}') ORDER BY pro_pue DESC", "No");
						if ($obj_bd1->numregistros > 0){
							$i=1;
							$ult_pro=0;
							$num=0;
							while($i<=$obj_bd1->numregistros){
								$registro3=$obj_bd1->bd_extraer();
								$pro=$registro3['pro_pue'];
								$cod_est2=$registro3['cod_est'];

								if($pro!=$ult_pro){
									$ult_pro=$pro;
									$num++;
								}

								$condicion="(cod_est='$cod_est2')";
								$valores="num='$num'";
								$obj_bd->bd_modificar_cond("v29t_".$var_cp[1],$valores,$condicion, "No");

								$i++;
							}
						}								
						
					}
				}
			}
			
			$obj_bd1->bd_consultar("SELECT cod_are FROM m05t WHERE cod='{$var_cp[2]}' LIMIT 1", "No");
			if ($obj_bd1->numregistros > 0){
				$registro1=$obj_bd1->bd_extraer();
				$cod_are=$registro1[0];

				$sum_not=0;
				$tot_not=0;
				for($i=$per_ini;$i<=4;$i++){
					$obj_bd->bd_consultar("SELECT val_not, por_acu FROM v16t_".$i." WHERE (cod_est='{$var_cp[3]}') and (cod_asi='{$var_cp[2]}') and (val_not!='')", "No");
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
				$obj_bd->bd_consultar("SELECT val_not, por_acu FROM v16t_5 WHERE (cod_est='{$var_cp[3]}') and (cod_asi='{$var_cp[2]}')", "No");
				if ($obj_bd->numregistros > 0){
					$condicion="(cod_est='{$var_cp[3]}') and (cod_asi='{$var_cp[2]}')";			
					$valores="val_not = '".$def."'";
					$obj_bd->bd_modificar_cond('v16t_5',$valores,$condicion, "No");
				}else{
					$campos="ced_mae, cod_asi, gru, cod_est, val_not, por_acu, fec_cre, hor_cre";
					$valores="'$ced_mae', '{$var_cp[2]}', '{$var_cp[0]}', '{$var_cp[3]}', '{$def}', '0', '$fec_cre', '$hor_cre'";
					$obj_bd->bd_insertar('v16t_5',$campos,$valores, "No");
				}
				
				
				$sum_not=0;
				$sum_not_pue=0;
				$tot_not=0;
				for($i=$per_ini;$i<=4;$i++){
					$obj_bd->bd_consultar("SELECT val_not, por_acu, pro_pue FROM v17t_".$i." WHERE (cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}') and (val_not!='')", "No");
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
				$obj_bd->bd_consultar("SELECT val_not, por_acu FROM v17t_5 WHERE (cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}')", "No");
				if ($obj_bd->numregistros > 0){
					$condicion="(cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}')";			
					$valores="val_not = '".$def."', pro_pue='$def_pue'";
					$obj_bd->bd_modificar_cond('v17t_5',$valores,$condicion, "No");
				}else{
					$campos="ced_mae, cod_are, gru, cod_est, val_not, por_acu, fec_cre, hor_cre, pro_pue";
					$valores="'$ced_mae', '$cod_are', '{$var_cp[0]}', '{$var_cp[3]}', '{$def}', '0', '$fec_cre', '$hor_cre', '$def_pue'";
					$obj_bd->bd_insertar('v17t_5',$campos,$valores, "No");
				}
				
				$pro_are=0;
				$pro_are_pue=0;
				//se debe tomar las definitivas del estudiante para calcular el nuevo promedio y los puestos
				$obj_bd1->bd_consultar("SELECT val_not, cal_pro, pro_pue FROM (v17t_5 INNER JOIN m04t ON v17t_5.cod_are=m04t.cod) WHERE (cod_est='{$var_cp[3]}') and (val_not!='0')", "No");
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
				$obj_bd1->bd_consultar("SELECT * FROM v29t_5 WHERE (cod_est='{$var_cp[3]}')", "No");
				if ($obj_bd1->numregistros > 0){
					$condicion="(cod_est='{$var_cp[3]}')";			
					$valores="pro = '".$pro_are."', pro_pue='".$pro_are_pue."'";
					$obj_bd->bd_modificar_cond('v29t_5',$valores,$condicion, "No");
				}else{
					$nombre = $ape_est.' '.$nom_est;
					$campos="gru, cod_est, nom_est, pro, num, pro_pue";
					$valores="'{$var_cp[0]}', '{$var_cp[3]}', '$nombre', '{$pro_are}', '0', '{$pro_are_pue}'";
					$obj_bd->bd_insertar('v29t_5',$campos,$valores, "No");
				}
				$obj_bd1->bd_consultar("SELECT * FROM v29t_5 WHERE (gru='{$var_cp[0]}') ORDER BY pro_pue DESC", "No");
				if ($obj_bd1->numregistros > 0){
					$i=1;
					$ult_pro=0;
					$num=0;
					while($i<=$obj_bd1->numregistros){
						$registro3=$obj_bd1->bd_extraer();
						$pro=$registro3['pro_pue'];
						$cod_est2=$registro3['cod_est'];

						if($pro!=$ult_pro){
							$ult_pro=$pro;
							$num++;
						}

						$condicion="(cod_est='$cod_est2')";
						$valores="num='$num'";
						$obj_bd->bd_modificar_cond("v29t_5",$valores,$condicion, "No");

						$i++;
					}
				}						
			}
		}
	
		$obj_bd->bd_desconectar();
		$obj_bd1->bd_desconectar();
		
	}

	function academico_valoraciones_digitar_guardar($portal){
		@session_start();
		$ced_mae =$_SESSION['ced_pro'];
		$cor_pro =$_SESSION['cor_pro'];
		$ape_pro = $_SESSION['ape_pro'];
		$nom_pro = $_SESSION['nom_pro'];
		$par_not_pad = $_SESSION['not_pad'];
		$par_not_mae = $_SESSION['not_aca_mae'];

		date_default_timezone_set("America/Bogota");
		$hor_cre=date('H:i', time());
		$fec_cre=date('Y-m-d', time());
		$obj_fun= new functions();

		$var_cp=explode(";",$_POST['campo']);

		
		$obj_bd = new data ();
		$obj_bd1 = new data ();
		$obj_bd2 = new data ();

		$valoracion=$obj_fun->redondear($_POST["valor"],1);
		$calcular_definitiva='false';

		$obj_bd1->bd_consultar("SELECT id, val_not, fec FROM {$_POST["tabla"]} WHERE (id_not='{$var_cp[4]}') and (cod_est='{$var_cp[3]}')", "No");
		if ($obj_bd1->numregistros == 0){
			
			$campos="ced_mae, cod_asi, gru, cod_est, id_not, val_not, fec, fec_cre, hor_cre";
			$valores="'$ced_mae', '{$var_cp[2]}', '{$var_cp[0]}', '{$var_cp[3]}', '{$var_cp[4]}', '{$valoracion}', '{$var_cp[8]}', '$fec_cre', '$hor_cre'";
			$obj_bd->bd_insertar('v10t_'.$var_cp[1],$campos,$valores, "No");
			
			$condicion="id=".$var_cp[4];
			$valores="fec_act = '".$var_cp[8]."'";
			$obj_bd->bd_modificar_cond('v05t',$valores,$condicion, "No");

			$calcular_definitiva='true';
		}else{
			$registro1=$obj_bd1->bd_extraer();
			$val_ant=($registro1['val_not']);
			$fec_act=($registro1['fec']);

			if($val_ant!=$valoracion){			
				$condicion="id='".$registro1['id']."'";			
				$valores="val_not = '".$valoracion."'";
				$obj_bd->bd_modificar_cond('v10t_'.$var_cp[1],$valores,$condicion, "No");

				$calcular_definitiva='true';
			}
			if($fec_act=='0000-00-00'){
				if($var_cp[8]!='0000-00-00'){
					$condicion="id=".$var_cp[4];
					$valores="fec_act = '".$var_cp[8]."'";
					$obj_bd->bd_modificar_cond('v05t',$valores,$condicion, "No");
				}
			}
		}
		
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

			$obj_bd1->bd_consultar("SELECT id FROM v16t_".$var_cp[1]." WHERE (cod_est='{$var_cp[3]}') and (cod_asi='{$var_cp[2]}')", "No");
			if ($obj_bd1->numregistros == 0){
				$campos="ced_mae, cod_asi, gru, cod_est, val_not, por_acu, fec_cre, hor_cre";
				$valores="'$ced_mae', '{$var_cp[2]}', '{$var_cp[0]}', '{$var_cp[3]}', '{$def}', '{$por_acu}', '$fec_cre', '$hor_cre'";
				$obj_bd->bd_insertar('v16t_'.$var_cp[1],$campos,$valores, "No");
			}else{
				$condicion="(cod_est='{$var_cp[3]}') and (cod_asi='{$var_cp[2]}')";			
				$valores="val_not = '".$def."', por_acu='{$por_acu}'";
				$obj_bd->bd_modificar_cond('v16t_'.$var_cp[1],$valores,$condicion, "No");
			}

			
			$obj_bd1->bd_consultar("SELECT ape_est, nom_est, m10t.gru, m03t.niv, per_pro_ant FROM (m10t INNER JOIN m03t ON m10t.gru=m03t.gru) WHERE m10t.cod_est='{$var_cp[3]}' LIMIT 1", "No");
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
				$obj_bd1->bd_consultar("SELECT cod_are FROM m05t WHERE cod='{$var_cp[2]}' LIMIT 1", "No");
				if ($obj_bd1->numregistros > 0){
					$registro1=$obj_bd1->bd_extraer();
					$cod_are=$registro1[0];
					//Buscamos las definitivas de cada una de las asignaturas con su respectiva intensidad horaria y calculamos la definitiva del área
					$obj_bd1->bd_consultar("SELECT cod, n".$niv." FROM m05t WHERE (cod_are='{$cod_are}') and (n".$niv."!='0')", "No");
					if ($obj_bd1->numregistros > 0){
						$i=0;
						$sum_not=0;
						$sum_not_pue=0;
						$tot_hor=0;
						$por_are=100;
						while($i<$obj_bd1->numregistros){
							$registro1=$obj_bd1->bd_extraer();
							$cod_asi2=$registro1[0];
							$ih=$registro1[1];

							$obj_bd->bd_consultar("SELECT val_not, por_acu FROM v16t_".$var_cp[1]." WHERE (cod_est='{$var_cp[3]}') and (cod_asi='{$cod_asi2}') and (val_not!='')", "No");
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

							$obj_bd1->bd_consultar("SELECT id, val_not FROM v17t_".$var_cp[1]." WHERE (cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}')", "No");
							if ($obj_bd1->numregistros > 0){
								$registro1=$obj_bd1->bd_extraer();
								$val_are=($registro1['val_not']);

								if($val_are!=$def){
									$condicion="(cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}')";			
									$valores="val_not = '".$def."', por_acu='{$por_are}', pro_pue='$def_pue'";
									$obj_bd->bd_modificar_cond('v17t_'.$var_cp[1],$valores,$condicion, "No");
								}
							}else{
								$campos="ced_mae, cod_are, gru, cod_est, val_not, por_acu, fec_cre, hor_cre, pro_pue";
								$valores="'$ced_mae', '$cod_are', '{$var_cp[0]}', '{$var_cp[3]}', '{$def}', '{$por_are}', '$fec_cre', '$hor_cre', '$def_pue'";
								$obj_bd->bd_insertar('v17t_'.$var_cp[1],$campos,$valores, "No");
							}

							$pro_are=0;
							$pro_are_pue=0;
							//se debe tomar las definitivas del estudiante para calcular el nuevo promedio y los puestos
							$obj_bd1->bd_consultar("SELECT val_not, cal_pro, pro_pue FROM (v17t_".$var_cp[1]." INNER JOIN m04t ON v17t_".$var_cp[1].".cod_are=m04t.cod) WHERE (cod_est='{$var_cp[3]}') and (val_not!='0')", "No");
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
							$obj_bd1->bd_consultar("SELECT * FROM v29t_".$var_cp[1]." WHERE (cod_est='{$var_cp[3]}')", "No");
							if ($obj_bd1->numregistros > 0){
								$condicion="(cod_est='{$var_cp[3]}')";			
								$valores="pro = '".$pro_are."', pro_pue='".$pro_are_pue."'";
								$obj_bd->bd_modificar_cond('v29t_'.$var_cp[1],$valores,$condicion, "No");
							}else{
								$nombre = $ape_est.' '.$nom_est;
								$campos="gru, cod_est, nom_est, pro, num, pro_pue";
								$valores="'{$var_cp[0]}', '{$var_cp[3]}', '$nombre', '{$pro_are}', '0', '{$pro_are_pue}'";
								$obj_bd->bd_insertar('v29t_'.$var_cp[1],$campos,$valores, "No");
							}
							$obj_bd1->bd_consultar("SELECT * FROM v29t_".$var_cp[1]." WHERE (gru='{$var_cp[0]}') ORDER BY pro_pue DESC", "No");
							if ($obj_bd1->numregistros > 0){
								$i=1;
								$ult_pro=0;
								$num=0;
								while($i<=$obj_bd1->numregistros){
									$registro3=$obj_bd1->bd_extraer();
									$pro=$registro3['pro_pue'];
									$cod_est2=$registro3['cod_est'];

									if($pro!=$ult_pro){
										$ult_pro=$pro;
										$num++;
									}

									$condicion="(cod_est='$cod_est2')";
									$valores="num='$num'";
									$obj_bd->bd_modificar_cond("v29t_".$var_cp[1],$valores,$condicion, "No");

									$i++;
								}
							}								
						}
					}
				}
			}

			
			$obj_bd1->bd_consultar("SELECT cod_are FROM m05t WHERE cod='{$var_cp[2]}' LIMIT 1", "No");
			if ($obj_bd1->numregistros > 0){
				$registro1=$obj_bd1->bd_extraer();
				$cod_are=$registro1[0];

				$sum_not=0;
				$tot_not=0;
				for($i=$per_ini;$i<=4;$i++){
					$obj_bd->bd_consultar("SELECT val_not, por_acu FROM v16t_".$i." WHERE (cod_est='{$var_cp[3]}') and (cod_asi='{$var_cp[2]}') and (val_not!='')", "No");
					if ($obj_bd->numregistros > 0){
						$registro=$obj_bd->bd_extraer();
						$val_not=($registro['val_not']);

						$sum_not+=$val_not;
						$tot_not++;
					}
				}
				if($sum_not!=0){
					$def=$obj_fun->redondear(($sum_not/$tot_not),1);
					$sql="SELECT val_not, por_acu FROM v16t_5 WHERE (cod_est='{$var_cp[3]}') and (cod_asi='{$var_cp[2]}')";
					
					$obj_bd->bd_consultar($sql, "No");
					if ($obj_bd->numregistros > 0){
						$condicion="(cod_est='{$var_cp[3]}') and (cod_asi='{$var_cp[2]}')";			
						$valores="val_not = '".$def."'";
						$obj_bd->bd_modificar_cond('v16t_5',$valores,$condicion, "No");
					}else{
						$campos="ced_mae, cod_asi, gru, cod_est, val_not, por_acu, fec_cre, hor_cre";
						$valores="'$ced_mae', '{$var_cp[2]}', '{$var_cp[0]}', '{$var_cp[3]}', '{$def}', '0', '$fec_cre', '$hor_cre'";
						$obj_bd->bd_insertar('v16t_5',$campos,$valores, "No");
					}
				}
				
				$sum_not=0;
				$sum_not_pue=0;
				$tot_not=0;
				for($i=$per_ini;$i<=4;$i++){
					$obj_bd->bd_consultar("SELECT val_not, por_acu, pro_pue FROM v17t_".$i." WHERE (cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}') and (val_not!='')", "No");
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

					$obj_bd->bd_consultar("SELECT val_not, por_acu FROM v17t_5 WHERE (cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}')", "No");
					if ($obj_bd->numregistros > 0){
						$condicion="(cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}')";			
						$valores="val_not = '".$def."', pro_pue='".$def_pue."'";
						$obj_bd->bd_modificar_cond('v17t_5',$valores,$condicion, "No");
					}else{
						$campos="ced_mae, cod_are, gru, cod_est, val_not, por_acu, fec_cre, hor_cre, pro_pue";
						$valores="'$ced_mae', '$cod_are', '{$var_cp[0]}', '{$var_cp[3]}', '{$def}', '0', '$fec_cre', '$hor_cre', '$def_pue'";
						$obj_bd->bd_insertar('v17t_5',$campos,$valores, "No");
					}
				}

				$pro_are=0;
				$pro_are_pue=0;
				//se debe tomar las definitivas del estudiante para calcular el nuevo promedio y los puestos
				$obj_bd1->bd_consultar("SELECT val_not, cal_pro, pro_pue FROM (v17t_5 INNER JOIN m04t ON v17t_5.cod_are=m04t.cod) WHERE (cod_est='{$var_cp[3]}') and (val_not!='0')", "No");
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
				$obj_bd1->bd_consultar("SELECT * FROM v29t_5 WHERE (cod_est='{$var_cp[3]}')", "No");
				if ($obj_bd1->numregistros > 0){
					$condicion="(cod_est='{$var_cp[3]}')";			
					$valores="pro = '".$pro_are."', pro_pue='".$pro_are_pue."'";
					$obj_bd->bd_modificar_cond('v29t_5',$valores,$condicion, "No");
				}else{
					$nombre = $ape_est.' '.$nom_est;
					$campos="gru, cod_est, nom_est, pro, num, pro_pue";
					$valores="'{$var_cp[0]}', '{$var_cp[3]}', '$nombre', '{$pro_are}', '0', '{$pro_are_pue}'";
					$obj_bd->bd_insertar('v29t_5',$campos,$valores, "No");
				}
				$obj_bd1->bd_consultar("SELECT * FROM v29t_5 WHERE (gru='{$var_cp[0]}') ORDER BY pro_pue DESC", "No");
				if ($obj_bd1->numregistros > 0){
					$i=1;
					$ult_pro=0;
					$num=0;
					while($i<=$obj_bd1->numregistros){
						$registro3=$obj_bd1->bd_extraer();
						$pro=$registro3['pro_pue'];
						$cod_est2=$registro3['cod_est'];

						if($pro!=$ult_pro){
							$ult_pro=$pro;
							$num++;
						}

						$condicion="(cod_est='$cod_est2')";
						$valores="num='$num'";
						$obj_bd->bd_modificar_cond("v29t_5",$valores,$condicion, "No");

						$i++;
					}
				}					
			}
		}
		
		$obj_bd->bd_consultar("SELECT * from m05t where (cod='{$var_cp[2]}')", "No");
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
			$nom_asi = $registro['des'];
		}

		$cor_pad="";
		$cor_mad="";

		$obj_bd1->bd_consultar("Select m10t.cod_est, ape_est, nom_est from (m10t) where (m10t.cod_est='{$var_cp[3]}')", "No");
		if ($obj_bd1->numregistros>0)
		{
			$registro1 = $obj_bd1->bd_extraer();
			$ape_est=$registro1['ape_est'];
			$nom_est=$registro1['nom_est'];

			if($par_not_pad=="1"){
				$obj_bd1->bd_consultar("Select m12t.cor from m12t where (m12t.cod_est='{$var_cp[3]}')", "No");
				if ($obj_bd1->numregistros>0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$cor_pad = $registro1[0];
				}
				$obj_bd1->bd_consultar("Select m13t.cor from m13t where (m13t.cod_est='{$var_cp[3]}')", "No");
				if ($obj_bd1->numregistros>0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$cor_mad = $registro1[0];
				}
			}
		}	
		if(($par_not_pad=="1")||($par_not_mae=="1")){
			$obj_bd2->bd_consultar("SELECT id, val_not, fec, fec_not_mae FROM {$_POST["tabla"]} WHERE (cod_asi='{$var_cp[2]}') and (cod_est='{$var_cp[3]}') order by id","No");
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
								$obj_bd->bd_modificar_cond($_POST["tabla"],$valores,$condicion, "No");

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
								if($par_not_mae=="1"){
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
							}
						}else{
							$n=0;
						}
					}
					$i++;
				}
			}
		}
		$obj_bd->bd_desconectar();
		$obj_bd1->bd_desconectar();
		$obj_bd2->bd_desconectar();
	}

	function academico_valoraciones_digitar_guardar_cambio_nota($portal){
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

	function academico_valoraciones_digitar_faltantes($portal){
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];

		$per_act=$this->buscar_periodo();
		if($_REQUEST["cp"]){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$gru=$var_cp[0];
			$per=$var_cp[1];
			$asi=$var_cp[2];
		}else{
			$per=$_REQUEST['per'];
			$gru=$_REQUEST['g'];
			$asi=$_REQUEST['a'];			
		}

		$cp=$gru.";".$per.";".$asi.";";
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt($portal.'_valoraciones_digitar_faltantes_guardar');
		$pag2=$obj_fun->encrypt($portal.'_valoraciones');
		$pag3="pdf/inf_val.php";
		$pag4=$obj_fun->encrypt($portal.'_valoraciones_digitar_faltantes_borrar');
		

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		
		$rea_cie="";
		$obj_bd3 = new data ();
		$obj_bd3->bd_consultar("SELECT * FROM m08t WHERE (per='$per') and (gru='$gru')");
		if ($obj_bd3->numregistros > 0){
			$registro3 = $obj_bd3->bd_extraer();
			$rea_cie=$registro3['rea_cie_asi'];
		}else{
			$rea_cie="0";
		}
		//if($rea_cie=="1"){
			$obj_bd = new data ();
			$obj_bd->bd_consultar("Select * from m05t where (cod='$asi')");
			if ($obj_bd->numregistros > 0)
			{		
				$registro = $obj_bd->bd_extraer();
				$nom_asi=$registro['des'];
			}
			$texto="
			<div id='encabezado'><h2>Ingreso y/o Modificación de Valoraciones Finales de período $ano</h2></div>
			<div id='formulario'>
				<ul>
					<li style='display: inline-block; width: 10%;'>
						<label for='txtper2' style='display: inline-block; width: 57%;'>Período</label>
						<input type='text' style='display: inline-block; width: 37%;' id='txtper2' value='$per' name='txtper2' required disabled='disabled'/>
					</li>			
					<li style='display: inline-block; width: 10%;'>
						<label for='txtgru2' style='display: inline-block; width: 47%;'>Grupo</label>
						<input type='text' style='display: inline-block; width: 47%;' id='txtgru2' value='$gru' name='txtgru2' required disabled='disabled'/>
					</li>			
					<li style='display: inline-block; width: 70%;'>
						<label for='txtasi2' style='display: inline-block; width: 10%;'>Asignatura</label>
						<input type='text' style='display: inline-block; width: 84%;' id='txtasi2' value='$asi $nom_asi' name='txtasi2' required disabled='disabled'/>
					</li>
					<li style='display: inline-block; width: 5%;'>
						<button type='button' class='bot_for' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)' title='Imprimir'><i class='fa fa-print fa-fw'></i></button>
					</li>
				</ul>
			</div>
			<div id='tabla'>";
			$obj_fun= new functions();
			$tabla="v16t_".$per;

			$obj_bd = new data();
			$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (gru='$gru') and (can='') and (mat='1') order by ape_est, nom_est");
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
					  	<th>N°</th>
						<th>Código</th>
						<th>Nombre</th>";
				$texto.="<th title='Definitiva' style='text-align: right;'>Def</th>";
				$texto.="<th>Es Recuperación?</th>";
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
				$texto.="<tr>
						<td>{$i}</td>
				  		<td>{$registro[0]}</td>
				  		<td>{$registro[1]} {$registro[2]}</td>";
				  		$rec="";
			  			$obj_bd2 = new data ();
						$obj_bd2->bd_consultar("SELECT val_not, por_acu, rec FROM v30t_".$per." WHERE (cod_est='{$registro[0]}') and (cod_asi='$asi')");
						if ($obj_bd2->numregistros > 0){
							$registro2=$obj_bd2->bd_extraer();
							$val_not=($registro2["val_not"]);
							$por_acu=($registro2["por_acu"]);
							$rec=($registro2["rec"]);
						}else{
							$obj_bd2->bd_consultar("SELECT val_not, por_acu FROM {$tabla} WHERE (cod_est='{$registro[0]}') and (cod_asi='$asi')");
							if ($obj_bd2->numregistros > 0){
								$registro2=$obj_bd2->bd_extraer();
								$val_not=($registro2["val_not"]);
								$por_acu=($registro2["por_acu"]);
							}else{
								$val_not="";
								$por_acu='0';
							}
						}
						$cad_not.=$val_not.";";
						$cad_por.=$mat_por[$k].";";
						$cad_id.=$mat_not[$k].";";
						$cp=$gru.";".$per.";".$asi.";".$registro[0].";".$val_not.";";
						$texto.="<td contenteditable='$editar' title='' onBlur='grabar_Nota_Definitiva(&quot;$pag&quot;,&quot;$pag4&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;)' style='text-align: right;'>$val_not</td>";
						if($val_not!=""){
							$texto.="<td ><input type='checkbox' name='chkrec".$asi."_".$registro[0]."' id='chkrec".$asi."_".$registro[0]."' value='1' onChange='marcar_recuperacion(&quot;$cp&quot;)'";if($rec=='1'){$texto.=" checked";}$texto.="><label for='chkrec".$asi."_".$registro[0]."' title='Al activar esta casilla, la nota se tomará como una recuperación'><span></span></label></td>";
						}
				$texto.="</tr>";
						$i++;	
					}

		$texto.="</tbody>
				</table>
			</div>";
			}
		/*}else{
			$texto.="<div id='encabezado'><h2>Debe Realizar el Cierre de Asignaturas de este Grupo</h2></div>";
		}*/
		return $texto;
	}

	function academico_valoraciones_digitar_faltantes_guardar($portal){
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

		if($_POST['valor']!=$var_cp[4]){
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
			$val_ori='';
			$obj_bd1->bd_consultar("SELECT val_ant, val_not FROM v30t_".$var_cp[1]." WHERE (cod_asi='{$var_cp[2]}') and (cod_est='{$var_cp[3]}')");
			if ($obj_bd1->numregistros > 0){
				$registro1=$obj_bd1->bd_extraer();
				$val_ori=($registro1["val_ant"]);
			}
			$obj_bd1->bd_consultar("SELECT id, val_not FROM {$_POST["tabla"]} WHERE (cod_asi='{$var_cp[2]}') and (cod_est='{$var_cp[3]}')");
			if ($obj_bd1->numregistros > 0){
				$registro1=$obj_bd1->bd_extraer();
				if($val_ori==""){$val_ori=($registro1["val_not"]);}
				if($registro1["val_not"]!=$_POST["valor"]){
					$condicion="id='".$registro1['id']."'";			
					$valores="val_not = '".$obj_fun->redondear($_POST["valor"],1)."', por_acu='100'";
					$obj_bd->bd_modificar_cond($_POST["tabla"],$valores,$condicion);
				}
			}else{
				$campos="ced_mae, cod_asi, gru, cod_est, val_not, por_acu, fec_cre, hor_cre";
				$valores="'$ced_mae', '{$var_cp[2]}', '{$var_cp[0]}', '{$var_cp[3]}', '".$obj_fun->redondear($_POST["valor"],1)."', '100', '$fec_cre', '$hor_cre'";
				$obj_bd->bd_insertar($_POST["tabla"],$campos,$valores);
			}
			
			$obj_bd1->bd_consultar("SELECT val_not FROM v30t_".$var_cp[1]." WHERE (cod_asi='{$var_cp[2]}') and (cod_est='{$var_cp[3]}')");
			if ($obj_bd1->numregistros == 0){
				$campos="gru, cod_asi, cod_est, val_ant, val_not, por_acu, usu, fec_cre, hor_cre, rec";
				$valores="'{$var_cp[0]}', '{$var_cp[2]}', '{$var_cp[3]}','".$val_ori."', '{$obj_fun->redondear($_POST["valor"],1)}', '100', '$ced_mae', '$fec_cre', '$hor_cre', '{$var_cp[5]}'";
				$obj_bd->bd_insertar('v30t_'.$var_cp[1],$campos,$valores);
			}else{
				$condicion="(cod_asi='{$var_cp[2]}') and (cod_est='{$var_cp[3]}')";
				$valores="val_ant = '".$val_ori."', val_not = '".$obj_fun->redondear($_POST["valor"],1)."', por_acu='100', rec='{$var_cp[5]}'";
				$obj_bd->bd_modificar_cond('v30t_'.$var_cp[1],$valores,$condicion);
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
								$cod_asi2=$registro1[0];
								$ih=$registro1[1];
								$obj_bd->bd_consultar("SELECT val_not, por_acu FROM v16t_".$var_cp[1]." WHERE (cod_est='{$var_cp[3]}') and (cod_asi='{$cod_asi2}') and (val_not!='')");
								if ($obj_bd->numregistros > 0){
									$registro=$obj_bd->bd_extraer();
									$val_not=($registro['val_not']);
									$por_acu=($registro['por_acu']);

									if($por_acu<$por_are){
										$por_are=$por_acu;
									}
									$sum_not+=$obj_fun->redondear($val_not * $ih,1);
									$sum_not_pue+=$obj_fun->redondear($val_not * $ih,5);
									$tot_hor+=$ih;
								}
								$i++;
							}
							if($sum_not!=0){
								$def=$obj_fun->redondear(($sum_not/$tot_hor),1);
								$def_pue=$obj_fun->redondear(($sum_not_pue/$tot_hor),5);

								$obj_bd1->bd_consultar("SELECT id FROM v17t_".$var_cp[1]." WHERE (cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}')");
								if ($obj_bd1->numregistros > 0){
									$registro1=$obj_bd1->bd_extraer();
									$val_are=($registro1['val_not']);

									if($val_are!=$def){
										$condicion="(cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}')";			
										$valores="val_not = '".$def."', por_acu='{$por_are}', pro_pue='{$def_pue}'";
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
											$val_not=($registro1['val_not']);
											$sum_are+=$val_not;
											$sum_are_pue+=($registro1['pro_pue']);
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
										$cod_est2=$registro3['cod_est'];

										if($pro!=$ult_pro){
											$ult_pro=$pro;
											$num++;
										}

										$condicion="(cod_est='$cod_est2')";
										$valores="num='$num'";
										$obj_bd->bd_modificar_cond("v29t_".$var_cp[1],$valores,$condicion);

										$i++;
									}
								}								
							}
						}
					}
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
										$valores="val_not = '".$def."', pro_pue='{$def_pue}'";
										$obj_bd->bd_modificar_cond('v17t_5',$valores,$condicion);
									}else{
										$campos="ced_mae, cod_are, gru, cod_est, val_not, por_acu, fec_cre, hor_cre, pro_pue";
										$valores="'$ced_mae', '$cod_are', '{$var_cp[0]}', '{$var_cp[3]}', '{$def}', '0', '$fec_cre', '$hor_cre', '$def_pue'";
										$obj_bd->bd_insertar('v17t_5',$campos,$valores);
									}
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
											$val_not=($registro1['val_not']);
											$sum_are+=$val_not;
											$sum_are_pue+=($registro1['pro_pue']);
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
										$cod_est2=$registro3['cod_est'];

										if($pro!=$ult_pro){
											$ult_pro=$pro;
											$num++;
										}

										$condicion="(cod_est='$cod_est2')";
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
	}

	function academico_valoraciones_digitar_recuperaciones($portal){
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];

		$per_act=$this->buscar_periodo();
		if($_REQUEST["cp"]){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$gru=$var_cp[0];
			$per=$var_cp[1];
			$asi=$var_cp[2];
		}else{
			$per=$_REQUEST['per'];
			$gru=$_REQUEST['g'];
			$asi=$_REQUEST['a'];			
		}

		$cp=$gru.";".$per.";".$asi.";";
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt($portal.'_valoraciones_digitar_recuperaciones_guardar');
		$pag2=$obj_fun->encrypt($portal.'_valoraciones');
		$pag3="pdf/inf_val.php";
		$pag4=$obj_fun->encrypt($portal.'_valoraciones_digitar_recuperaciones_borrar');
		

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		
		$obj_bd = new data ();
		if($_SESSION['rec_asi']=='1'){
			$obj_bd->bd_consultar("Select m05t.cod_are, m05t.des, m05t.cod  from m05t where (m05t.cod='$asi')");
		}else{
			$obj_bd->bd_consultar("Select m04t.cod, m04t.des from (m04t INNER JOIN m05t ON m05t.cod_are=m04t.cod) where (m05t.cod='$asi')");
		}
		if ($obj_bd->numregistros > 0)
		{		
			$registro = $obj_bd->bd_extraer();
			$cod_are=$registro[0];
			$des_are=$registro[1];
			$cod_asi="";
			if($_SESSION['rec_asi']=='1'){
				$cod_asi=$registro[2];
			}
		}

		$texto="
		<div id='encabezado'><h2>Digitación de Recuperaciones $ano {$_SESSION['prom_are']}</h2></div>
		<div id='formulario'>
			<ul>
				<li>
					<label for='txtper'>Período</label>
					<input type='text' id='txtper' value='$per' name='txtper' required readonly/>
				</li>			
				<li>
					<label for='txtgru'>Grupo</label>
					<input type='text' id='txtgru' value='$gru' name='txtgru' required readonly/>
				</li>";		
		if($_SESSION['rec_asi']=='1'){
			$texto.="
				<li>
					<label for='txtasi'>Asignatura</label>
					<input type='hidden' name='txtare' id='txtare' value='$cod_are'/>
					<input type='text' id='txtasi' value='$cod_asi $des_are' name='txtasi' required readonly/>
				</li>";
		}else{
			$texto.="		
				<li>
					<label for='txtare'>Área</label>
					<input type='text' name='txtare' id='txtare' value='$cod_are $des_are'  required readonly/>
					<input type='hidden' name='txtasi' id='txtasi' value=''/>
				</li>";
		}
		$texto.="</ul>
		</div>
		<div id='tabla'>";
		$obj_fun= new functions();
		$tabla="v19t";

		$obj_bd2 = new data();
		$obj_bd3 = new data();

		$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (gru='$gru') and (can='') and (mat='1') order by ape_est, nom_est");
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
				  	<th>N°</th>
					<th>Código</th>
					<th>Nombre</th>";
			$texto.="<th title='Recuperación'>Rec</th>";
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
					$obj_bd1 = new data();
					$obj_bd1->bd_consultar("Select cod_est, ape_est, nom_est from v18t where (cod_est='$registro[0]') and (rec='1') order by ape_est, nom_est");
					if ($obj_bd1->numregistros > 0){
						if($_SESSION['rec_asi']=='1'){
							$obj_bd3->bd_consultar("Select cod_est, val_not from v16t_5 where (cod_est='{$registro[0]}') and (cod_asi='$asi')");
						}else{
							$obj_bd3->bd_consultar("Select cod_est, val_not from v17t_5 where (cod_est='{$registro[0]}') and (cod_are='$cod_are')");							
						}
						if ($obj_bd3->numregistros > 0){
							$registro3=$obj_bd3->bd_extraer();
							$val_def=($registro3["val_not"]);
							$por_def=($registro3["por_acu"]);
							If($val_def<=$_SESSION['des_baj']){
								$texto.="<tr>
										<td>{$i}</td>
								  		<td>{$registro[0]}</td>
								  		<td>{$registro[1]} {$registro[2]}</td>";
							  			
							  			if($_SESSION['rec_asi']=='1'){
							  				$obj_bd2->bd_consultar("SELECT val_not FROM {$tabla} WHERE (cod_est='{$registro[0]}') and (cod_asi='$asi')");
										}else{
											$obj_bd2->bd_consultar("SELECT val_not FROM {$tabla} WHERE (cod_est='{$registro[0]}') and (cod_are='$cod_are')");											
										}
										if ($obj_bd2->numregistros > 0){
											$registro2=$obj_bd2->bd_extraer();
											$val_not=($registro2["val_not"]);
											$por_acu=($registro2["por_acu"]);
										}else{
											$val_not="";
											$por_acu=0;
										}
										$cad_not.=$val_not.";";
										$cad_por.=$mat_por[$k].";";
										$cad_id.=$mat_not[$k].";";
										$cp=$gru.";".$per.";".$cod_are.";".$registro[0].";".$val_not.";".$cod_asi.";1";
										$texto.="<td contenteditable='$editar' title='' onBlur='grabar_Nota_Definitiva(&quot;$pag&quot;,&quot;$pag4&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;)' style='text-align: right;'>$val_not</td>";
								$texto.="</tr>";
							}
						}
					}
					$i++;	
				}

		$texto.="</tbody>
			</table>";
		}
		$texto.="</div>";
		return $texto;
	}

	function academico_valoraciones_digitar_recuperaciones_guardar($portal){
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

		/*$texto="DATOS. \\n \\n Tabla =".$_POST["tabla"].", Asignatura =".$var_cp[2].", estudiante =".$var_cp[3];
		print "<script>alert('".$texto."')</script>";*/

		$obj_bd1 = new data ();
		if($_SESSION['rec_asi']=='1'){
			$obj_bd1->bd_consultar("SELECT id FROM {$_POST["tabla"]} WHERE (cod_asi='{$var_cp[5]}') and (cod_est='{$var_cp[3]}')");
		}else{
			$obj_bd1->bd_consultar("SELECT id FROM {$_POST["tabla"]} WHERE (cod_are='{$var_cp[2]}') and (cod_est='{$var_cp[3]}')");			
		}
		if ($obj_bd1->numregistros == 0){
			$obj_bd = new data ();
			$campos="ced_mae, cod_are, cod_asi, gru, cod_est, val_not, por_acu, fec_cre, hor_cre";
			$valores="'$ced_mae', '{$var_cp[2]}', '{$var_cp[5]}', '{$var_cp[0]}', '{$var_cp[3]}', '{$obj_fun->redondear($_POST["valor"],1)}', '100', '$fec_cre', '$hor_cre'";
			$obj_bd->bd_insertar($_POST["tabla"],$campos,$valores);

		}else{
			$registro1=$obj_bd1->bd_extraer();
			
			$obj_bd = new data ();
			$condicion="id='".$registro1['id']."'";			
			$valores="val_not = '".$obj_fun->redondear($_POST["valor"],1)."'";
			$obj_bd->bd_modificar_cond($_POST["tabla"],$valores,$condicion);
		}
	}

	function academico_valoraciones_digitar_recuperaciones_borrar($portal){
		@session_start();
		$ced_mae =$_SESSION['ced_pro'];
		date_default_timezone_set("America/Bogota");
		$hor_cre=date('H:i', time());
		$fec_cre=date('Y-m-d', time());
		$obj_fun= new functions();

		$var_cp=explode(";",$_POST['campo']);

		$obj_bd1 = new data ();
		if($_SESSION['prom_are']!='1'){
			$obj_bd1->bd_consultar("SELECT id FROM {$_POST["tabla"]} WHERE (cod_are='{$var_cp[2]}') and (cod_est='{$var_cp[3]}')");
		}else{
			$obj_bd1->bd_consultar("SELECT id FROM {$_POST["tabla"]} WHERE (cod_asi='{$var_cp[5]}') and (cod_est='{$var_cp[3]}')");
		}
		if ($obj_bd1->numregistros == 0){
			$obj_bd = new data ();
			$campos="ced_mae, cod_are, cod_asi, gru, cod_est, val_not, por_acu, fec_cre, hor_cre";
			$valores="'$ced_mae', '{$var_cp[2]}', '{$var_cp[5]}', '{$var_cp[0]}', '{$var_cp[3]}', '', '0', '$fec_cre', '$hor_cre'";
			$obj_bd->bd_insertar($_POST["tabla"],$campos,$valores);

		}else{
			$registro1=$obj_bd1->bd_extraer();
			
			$obj_bd = new data ();
			$condicion="id='".$registro1['id']."'";			
			$valores="val_not = '', por_acu='0'";
			$obj_bd->bd_modificar_cond($_POST["tabla"],$valores,$condicion);
		}
	}

	function academico_valoraciones_frases_antes($portal){
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];

		$per_act=$this->buscar_periodo();
		if($_REQUEST["cp"]){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$per=$var_cp[0];
			$gru=$var_cp[1];
		}else{
			$per=$_REQUEST['per'];
			$gru=$_REQUEST['g'];
		}
		$mat_gru=explode("-",$gru);
		$nivel=$mat_gru[0];

		$val_niv="";
		$obj_bd = new data ();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("SELECT * FROM m27t WHERE (niv='$nivel')");
		if ($obj_bd->numregistros > 0){
			$registro = $obj_bd->bd_extraer();
			$val_niv=$registro['val'];
		}

		$cp=$gru.";".$per.";";
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt($portal.'_valoraciones_frases_antes_guardar');
		$pag2=$obj_fun->encrypt($portal.'_valoraciones');
		$pag3="pdf/inf_fra.php";
		

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		
		$rea_cie="";
		$obj_bd3 = new data ();
		$obj_bd3->bd_consultar("SELECT * FROM m08t WHERE (per='$per') and (gru='$gru')");
		if ($obj_bd3->numregistros > 0){
			$registro3 = $obj_bd3->bd_extraer();
			$rea_cie=$registro3['rea_cie_are'];
		}else{
			$rea_cie="0";
		}
		if(!is_numeric($nivel)){
			$rea_cie="1";
		}
		if($rea_cie=="1"){
			$obj_bd = new data ();
			$obj_bd->bd_consultar("Select * from m05t where (cod='$asi')");
			if ($obj_bd->numregistros > 0)
			{		
				$registro = $obj_bd->bd_extraer();
				$nom_asi=$registro['des'];
			}
			$texto="
			<div id='superior_lista'>
				<div id='superior_lista_boton2'>
					<button type='button' class='bot_for' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Imprimir</button>
				</div>
			</div>
			<div id='encabezado'><h2>Frases Final de A&ntilde;o Antes de Recuperaciones $ano</h2></div>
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
			</div>
			<div id='tabla'>";
			$obj_fun= new functions();
			$tabla="v18t";

			$obj_bd = new data();
			$obj_bd2 = new data ();

			$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est, gen from m10t where (gru='$gru') and (can='') and (mat='1') order by ape_est, nom_est");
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
					  	<th>N°</th>
						<th>Código</th>
						<th>Nombre</th>";
				$texto.="<th>Frase</th>";
				$texto.="<th title='Debe Recuperar'>REC</th>";
				$texto.="<th title='Promovido'>PRO</th>";
				$texto.="<th title='Cupo'>CUP</th>";
				$texto.="<th title='Requerimiento Académico'>RA</th>";
				$texto.="<th title='Requerimiento de Convivencia'>RC</th>";
				$texto.="<th title='Requerimiento Especial'>RE</th>";
				$texto.="<th title='Requerimiento Familiar'>RF</th>";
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
					if($registro["gen"]=="M"){
						$letra="o";		  
					}else{
						$letra="a";
					}
					$texto.="
					<tr>
						<td>{$i}</td>
			  			<td>{$registro[0]}</td>
			  			<td>{$registro[1]} {$registro[2]}</td>";
		  			
					$obj_bd2->bd_consultar("SELECT fra, ra, rc, re, rf, pro, cup, rec FROM ".$tabla." WHERE (cod_est='{$registro[0]}')");
					if ($obj_bd2->numregistros > 0){
						$registro2=$obj_bd2->bd_extraer();
						$fra=$registro2["fra"];
						$ra=$registro2["ra"];
						$rc=$registro2["rc"];
						$re=$registro2["re"];
						$rf=$registro2["rf"];
						$pro=$registro2["pro"];
						$cup=$registro2["cup"];
						$rec=$registro2["rec"];
					}else{

						$fra="";
						$ra="";
						$rc="";
						$re="";
						$rf="";
						$pro="";
						$cup="1";
						$rec="";
						
						$mat_are_rep="";
						$mat_are_rep=array();

						if($_SESSION['prom_are']=='0'){
							$obj_bd2->bd_consultar("SELECT v17t_5.cod_are, val_not, m04t.pro, m04t.fun_pro, m04t.gra_min, m04t.gra_max, m04t.des FROM (v17t_5 INNER JOIN m04t ON v17t_5.cod_are=m04t.cod) WHERE (cod_est='{$registro[0]}') order by m04t.cod");
						}else{
							$obj_bd2->bd_consultar("SELECT v16t_5.cod_asi, val_not, m04t.pro, m04t.fun_pro, m04t.gra_min, m04t.gra_max, m05t.des FROM ((v16t_5 INNER JOIN m05t ON v16t_5.cod_asi=m05t.cod) INNER JOIN m04t ON m05t.cod_are=m04t.cod) WHERE (cod_est='{$registro[0]}') order by m05t.cod");
						}
						if ($obj_bd2->numregistros > 0){
							$j=1;
							$num_are=0;
							$num_are_fun=0;
							$num_are_fun_rep=0;
							while($j<=$obj_bd2->numregistros)
							{
								$registro2=$obj_bd2->bd_extraer();
								$cod_are=$registro2[0];
								$val_not=($registro2[1]);
								$prom=$registro2[2];
								$fun_pro=$registro2[3];
								$gra_min=$registro2[4];
								$gra_max=$registro2[5];
								$des=$registro2[6];
								if($fun_pro=="1"){
									$num_are_fun++;
								}
								if($val_not<=$_SESSION['des_baj']){
									if($prom=="1"){
										$num_are++;
										$mat_are_rep[]=$des;
										if($fun_pro=="1"){
											if(($nivel>=$gra_min) and ($nivel<=$gra_max)){
												$num_are_fun_rep++;
											}
										}
									}
								}
								$j++;
							}
							if($num_are>$_SESSION['num_are']){
								$fra="Debes presentarte con tus acudientes ante el Coordinador de Sección y/o Director de Curso el ";
								$re="1";
							}else{
								if($num_are!=0){
									if(($num_are_fun!=0)&&($num_are_fun==$num_are_fun_rep)){
										$fra="*Debes presentarte con tus acudientes ante el Coordinador de Sección y/o Director de Curso el ";
										$re="1";
									}else{
										$fra="";
										for($j=0;$j<(count($mat_are_rep)-1);$j++){
											$fra.=$mat_are_rep[$j].", ";
										}
										if($fra!=""){
											$rec="1";
											$fra="Debes recuperar ".$fra;
											$fra=substr($fra,0,strlen($fra)-2);
											$pri_let=strtoupper(substr($mat_are_rep[count($mat_are_rep)-1],0,1));
											switch ($pri_let) {
												case 'I':
													$fra.=" e ";
													break;
												default:
													$fra.=" y ";
													break;
											}

										}else{
											$rec="1";
											$fra="Debes recuperar ";
										}
										$fra.=$mat_are_rep[count($mat_are_rep)-1].".";
										/*if($num_are==2){
											$ra="1";
										}*/
									}
								}else{
									$pro="1";
									if($nivel<11){
										$fra="Felicitaciones fuiste promovid".$letra." al siguiente nivel.";
									}else{
										$fra="Felicitaciones fuiste promovid".$letra.".";
										$cup="";
									}
								}
							}
						}
						
						//insertar la frase en v18t
						$obj_bd1 = new data();
						$campos = "gru, niv, cod_est, ape_est, nom_est, fra, ra, rc, re, rf, pro, cup, rec";
						$valores = "'{$gru}','$val_niv','{$registro[0]}','{$registro[1]}', '{$registro[2]}','{$fra}','{$ra}','{$rc}','{$re}','{$rf}','{$pro}','{$cup}','{$rec}'";
						$obj_bd1->bd_insertar('v18t',$campos,$valores);
					}
					$cp=$registro[0].";".$nivel.";0;";
					$texto.="<td contenteditable='$editar' title='' onBlur='grabar_frase(&quot;$pag&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;,&quot;0&quot;)'>$fra</td>";
					$texto.="<td><input style='width:5%;' type='checkbox' name='chkrec_".$registro[0]."' id='chkrec_".$registro[0]."' value='1' onChange='grabar_frase(&quot;$pag&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;,&quot;1&quot;)'";if($rec!=""){$texto.=" checked";}$texto.="><label for='chkrec_".$registro[0]."' id='lblchkrec_".$registro[0]."' title='Active esta casilla si el estudiante debe presentar recuperación'><span></span></label></td>";
					$texto.="<td><input style='width:5%;' type='checkbox' name='chkpro_".$registro[0]."' id='chkpro_".$registro[0]."' value='1' onChange='grabar_frase(&quot;$pag&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;,&quot;2&quot;)'";if($pro!=""){$texto.=" checked";}$texto.="><label for='chkpro_".$registro[0]."' id='lblchkpro_".$registro[0]."' title='Active esta casilla si el estudiante fue promovido'><span></span></label></td>";
					$texto.="<td><input style='width:5%;' type='checkbox' name='chkcup_".$registro[0]."' id='chkcup_".$registro[0]."' value='1' onChange='grabar_frase(&quot;$pag&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;,&quot;3&quot;)'";if($cup!=""){$texto.=" checked";}$texto.="><label for='chkcup_".$registro[0]."' id='lblchkcup_".$registro[0]."' title='Active esta casilla si el estudiante tiene cupo'><span></span></label></td>";
					$texto.="<td><input style='width:5%;' type='checkbox' name='chkra_".$registro[0]."' id='chkra_".$registro[0]."' value='1' onChange='grabar_frase(&quot;$pag&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;,&quot;4&quot;)'";if($ra!=""){$texto.=" checked";}$texto.="><label for='chkra_".$registro[0]."' id='lblchkra_".$registro[0]."' title='Active esta casilla si el estudiante tendrá requerimiento académico'><span></span></label></td>";
					$texto.="<td><input style='width:5%;' type='checkbox' name='chkrc_".$registro[0]."' id='chkrc_".$registro[0]."' value='1' onChange='grabar_frase(&quot;$pag&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;,&quot;5&quot;)'";if($rc!=""){$texto.=" checked";}$texto.="><label for='chkrc_".$registro[0]."' id='lblchkrc_".$registro[0]."' title='Active esta casilla si el estudiante tendrá requerimiento de convivencia'><span></span></label></td>";
					$texto.="<td><input style='width:5%;' type='checkbox' name='chkre_".$registro[0]."' id='chkre_".$registro[0]."' value='1' onChange='grabar_frase(&quot;$pag&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;,&quot;6&quot;)'";if($re!=""){$texto.=" checked";}$texto.="><label for='chkre_".$registro[0]."' id='lblchkre_".$registro[0]."' title='Active esta casilla si el estudiante tendrá requerimiento especial'><span></span></label></td>";
					$texto.="<td><input style='width:5%;' type='checkbox' name='chkrf_".$registro[0]."' id='chkrf_".$registro[0]."' value='1' onChange='grabar_frase(&quot;$pag&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;,&quot;7&quot;)'";if($rf!=""){$texto.=" checked";}$texto.="><label for='chkrf_".$registro[0]."' id='lblchkrf_".$registro[0]."' title='Active esta casilla si el estudiante tendrá requerimiento familiar'><span></span></label></td>";
			$texto.="</tr>";
					$i++;	
				}

		$texto.="</tbody>
				</table>
				
				";
			}
		$texto.="</div>";

		}else{
			$texto.="<div id='encabezado'><h2>Debe Realizar el Cierre Final de Áreas de este Grupo</h2></div>";
		}
		return $texto;
	}

	function academico_valoraciones_frases_antes_guardar($portal){
		@session_start();
		$ced_mae =$_SESSION['ced_pro'];

		date_default_timezone_set("America/Bogota");
		$hor_cre=date('H:i', time());
		$fec_cre=date('Y-m-d', time());
		$obj_fun= new functions();

		$var_cp=explode(";",$_POST['campo']);

		$obj_bd1 = new data ();
		$obj_bd1->bd_consultar("SELECT id FROM {$_POST["tabla"]} WHERE (cod_est='{$var_cp[0]}')");
		if ($obj_bd1->numregistros > 0){
			$registro1=$obj_bd1->bd_extraer();			
			$obj_bd = new data ();
			$condicion="id='".$registro1['id']."'";
			switch ($var_cp[3]) {
				case '0':
					$valores="fra = '".$_POST["valor"]."'";
					break;
				case '1':
					$valores="rec = '".$_POST["valor"]."'";
					break;
				case '2':
					$valores="pro = '".$_POST["valor"]."'";
					break;
				case '3':
					$valores="cup = '".$_POST["valor"]."'";
					break;
				case '4':
					$valores="ra = '".$_POST["valor"]."'";
					break;
				case '5':
					$valores="rc = '".$_POST["valor"]."'";
					break;
				case '6':
					$valores="re = '".$_POST["valor"]."'";
					break;
				case '7':
					$valores="rf = '".$_POST["valor"]."'";
					break;
			}			
			$obj_bd->bd_modificar_cond($_POST["tabla"],$valores,$condicion);
		}
	}

	function academico_valoraciones_frases_despues($portal){
		date_default_timezone_set("America/Bogota");
		$ano=$_SESSION['ano_lec'];

		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];

		$per_act=$this->buscar_periodo();
		if($_REQUEST["cp"]){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$per=$var_cp[0];
			$gru=$var_cp[1];
		}else{
			$per=$_REQUEST['per'];
			$gru=$_REQUEST['g'];
		}
		$mat_gru=explode("-",$gru);
		$nivel=$mat_gru[0];

		$val_niv="";
		$obj_bd = new data ();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("SELECT * FROM m27t WHERE (niv='$nivel')");
		if ($obj_bd->numregistros > 0){
			$registro = $obj_bd->bd_extraer();
			$val_niv=$registro['val'];
		}

		$cp=$gru.";".$per.";";
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt($portal.'_valoraciones_frases_despues_guardar');
		$pag2=$obj_fun->encrypt($portal.'_valoraciones');
		$pag3="pdf/inf_fra_des.php";
		

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		
		$rea_cie="";
		$obj_bd3 = new data ();
		$obj_bd3->bd_consultar("SELECT * FROM v18t where gru='$gru'");
		if ($obj_bd3->numregistros > 0){
			$rea_cie="1";
		}else{
			$rea_cie="0";
		}
		if(!is_numeric($nivel)){
			$rea_cie="1";
		}
		if($rea_cie=="1"){
			$texto="
			<div id='superior_lista'>
				<div id='superior_lista_boton2'>
					<button type='button' class='bot_for' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Imprimir</button>
				</div>
			</div>
			<div id='encabezado'><h2>Comisi&oacute;n Final de A&ntilde;o Después de Recuperaciones $ano</h2></div>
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
			</div>
				<div id='tabla'>";
			$obj_fun= new functions();
			$tabla="v20t";

			$obj_bd = new data();
			$obj_bd1 = new data();
			$obj_bd2 = new data ();
			$obj_bd3 = new data ();
			$obj_bd4 = new data ();
			$obj_bd4->bd_base_gen();

			$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est, gen, tip_doc, num_doc, dir, ciu_dir, tel, obs, cor_est  from m10t where (gru='$gru') and (can='') and (mat='1') order by ape_est, nom_est");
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
					  	<th>N°</th>
						<th>Código</th>
						<th>Nombre</th>";
				$texto.="<th>Frase</th>";
				$texto.="<th title='Realizó Recuperación'>REC</th>";
				$texto.="<th title='Promovido'>PRO</th>";
				$texto.="<th title='Cupo'>CUP</th>";
				$texto.="<th title='Requerimiento Académico'>RA</th>";
				$texto.="<th title='Requerimiento de Convivencia'>RC</th>";
				$texto.="<th title='Requerimiento Especial'>RE</th>";
				$texto.="<th title='Requerimiento Familiar'>RF</th>";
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
					if($registro["gen"]=="M"){
						$letra="o";		  
					}else{
						$letra="a";
					}
					$texto.="
					<tr>
						<td>{$i}</td>
			  			<td>{$registro[0]}</td>
			  			<td>{$registro[1]} {$registro[2]}</td>";
		  			
					$obj_bd2->bd_consultar("SELECT fra, ra, rc, re, rf, pro, cup, rec FROM v20t WHERE (cod_est='{$registro[0]}')");
					if ($obj_bd2->numregistros > 0){
						$registro2=$obj_bd2->bd_extraer();
						$fra=$registro2["fra"];
						$ra=$registro2["ra"];
						$rc=$registro2["rc"];
						$re=$registro2["re"];
						$rf=$registro2["rf"];
						$pro=$registro2["pro"];
						$cup=$registro2["cup"];
						$rec=$registro2["rec"];

						if(($pro=='1')&&($nivel=='11')){
							$obj_bd4->bd_consultar("SELECT cod_est FROM m31t WHERE (cod_est='{$registro[0]}') LIMIT 1");
							if ($obj_bd4->numregistros == 0){
								$t_doc="";
								$obj_bd4->bd_consultar("SELECT cod, sig FROM m25t WHERE (cod='{$registro['tip_doc']}')");
								if ($obj_bd4->numregistros > 0){
									$registro4=$obj_bd4->bd_extraer();
									$t_doc=$registro4['sig'];
								}

								$ciu="";
								$obj_bd4->bd_consultar("SELECT cod, des FROM m24t WHERE (cod='{$registro['ciu_dir']}')");
								if ($obj_bd4->numregistros > 0){
									$registro4=$obj_bd4->bd_extraer();
									$ciu=$registro4['des'];
								}

								$campos = "ano, num_act, pro, cod_est, tip_doc, num_doc, ape_est, nom_est, dir, ciu, tel, gra_des, pos_car, pos_ins, fec_gra, cor";
								$valores = "'$ano','0','','{$registro[0]}','$t_doc','{$registro['num_doc']}','{$registro[1]}', '{$registro[2]}','{$registro[dir]}','$ciu','{$registro['tel']}','{$registro['obs']}','','','','{$registro['cor_est']}'";
								$obj_bd4->bd_insertar('m31t',$campos,$valores);
							}
						}
					}else{
						$obj_bd2->bd_consultar("SELECT fra, ra, rc, re, rf, pro, cup, rec FROM v18t WHERE (cod_est='{$registro[0]}')");
						if ($obj_bd2->numregistros > 0){
							$registro2=$obj_bd2->bd_extraer();
							$fra=$registro2["fra"];
							$ra=$registro2["ra"];
							$rc=$registro2["rc"];
							$re=$registro2["re"];
							$rf=$registro2["rf"];
							$pro=$registro2["pro"];
							$cup=$registro2["cup"];
							$rec=$registro2["rec"];
						}else{
							$fra="";
							$ra="";
							$rc="";
							$re="";
							$rf="";
							$pro="";
							$cup="1";
							$rec="";
						}
						if($rec=='1'){
							$mat_are_rep="";
							$mat_cod="";
							$mat_are_rep=array();
							$mat_cod=array();
							
							if($_SESSION['prom_are']!='1'){
								$obj_bd2->bd_consultar("SELECT v17t_5.cod_are, val_not, m04t.pro, m04t.fun_pro, m04t.gra_min, m04t.gra_max, m04t.des FROM (v17t_5 INNER JOIN m04t ON v17t_5.cod_are=m04t.cod) WHERE (cod_est='{$registro[0]}') order by m04t.cod");
							}else{
								$obj_bd2->bd_consultar("SELECT v16t_5.cod_asi, val_not, m04t.pro, m04t.fun_pro, m04t.gra_min, m04t.gra_max, m05t.des FROM ((v16t_5 INNER JOIN m05t ON v16t_5.cod_asi=m05t.cod) INNER JOIN m04t ON m05t.cod_are=m04t.cod) WHERE (cod_est='{$registro[0]}') order by m05t.cod");
							}
							
							if ($obj_bd2->numregistros > 0){
								$j=1;
								$num_are=0;
								$num_are_fun=0;
								$num_are_fun_rep=0;
								while($j<=$obj_bd2->numregistros)
								{
									$registro2=$obj_bd2->bd_extraer();
									$cod_are=$registro2[0];
									$val_not=($registro2[1]);
									$prom=$registro2[2];
									$fun_pro=$registro2[3];
									$gra_min=$registro2[4];
									$gra_max=$registro2[5];
									$des=$registro2[6];
									if($fun_pro=="1"){
										$num_are_fun++;
									}
									if($val_not<=$_SESSION['des_baj']){
										if($prom=="1"){
											$num_are++;
											$mat_are_rep[]=$des;
											$mat_cod[]=$cod_are;
											if($fun_pro=="1"){
												if(($nivel>=$gra_min) and ($nivel<=$gra_max)){
													$num_are_fun_rep++;
												}
											}
										}
									}
									$j++;
								}
								
								$fra="";
								$fal="";
								$no_rec="";
								$sql=$obj_fun->encrypt($registro[0]);
								$j=0;
								for($j=0;$j<(count($mat_are_rep)-1);$j++){
									$des_are=$mat_are_rep[$j];
									$cod_are=$mat_cod[$j];
									
									if($_SESSION['prom_are']!='1'){
										$obj_bd3->bd_consultar("SELECT val_not FROM v19t WHERE (cod_est='{$registro[0]}') and (cod_are='$cod_are')");
									}else{
										$obj_bd3->bd_consultar("SELECT val_not FROM v19t WHERE (cod_est='{$registro[0]}') and (cod_asi='$cod_are')");
									}
									if ($obj_bd3->numregistros > 0){
										$registro3=$obj_bd3->bd_extraer();
										$val_rec=($registro3[0]);
										if($val_rec>=3){
											$fra.=$mat_are_rep[$j].", ";
										}else{
											$no_rec="1";
										}
									}else{
										$fal.=$des_are.", ";
									}
								}
								
								if($no_rec=="1"){
									$pro="";
									$fra="Debes presentarte con tus acudientes ante el Coordinador de Sección y/o Director de Curso el ";
									$re="1";
								}else{
									if($fal==""){
										$pro="1";
										$rec="1";
										$des_are=$mat_are_rep[$j];
										$cod_are=$mat_cod[$j];
										
										if($_SESSION['prom_are']!='1'){
											$obj_bd3->bd_consultar("SELECT val_not FROM v19t WHERE (cod_est='{$registro[0]}') and (cod_are='$cod_are')");
										}else{
											$obj_bd3->bd_consultar("SELECT val_not FROM v19t WHERE (cod_est='{$registro[0]}') and (cod_asi='$cod_are')");
										}
										if ($obj_bd3->numregistros > 0){
											$registro3=$obj_bd3->bd_extraer();
											$val_rec=($registro3[0]);
											if($val_rec>=3){
												if($j>0){
													$fra=substr($fra,0,strlen($fra)-2);
													$pri_let=strtoupper(substr($mat_are_rep[$j],0,1));
													switch ($pri_let) {
														case 'I':
															$fra.=" e ";
															break;
														default:
															$fra.=" y ";
															break;
													}

												}
												$fra.=$mat_are_rep[$j].", ";
											}else{
												$no_rec="1";
											}
										}else{
											$fal=$des_are;
										}
										if($fal==""){
											if($no_rec=="1"){
												$pro="";
												$fra="Debes presentarte con tus acudientes ante el Coordinador de Sección y/o Director de Curso el ";
												$re="1";
											}else{
												$fra="Recuperaste ".$fra;
												$fra=substr($fra,0,strlen($fra)-2);
												$fra.=".";
											}
										}else{
											$fra="Faltan valoraciones de recuperación: ".$fal;
										}
										
										if($nivel==11){
											$cup="";
										}
									}else{
										$fra="Faltan valoraciones de recuperación: ".$fal;
									}
								}	
							}
						}else{
							if($pro=="1"){
								$fra="No debía presentar recuperación, porque fue promovido";
							}else{
								$fra="No debía presentar recuperación, porque no fue promovido(a)";
							}
						}
						//insertar la frase en v18t
						
						$campos = "gru, niv, cod_est, ape_est, nom_est, fra, ra, rc, re, rf, pro, cup, rec";
						$valores = "'{$gru}','$val_niv','{$registro[0]}','{$registro[1]}', '{$registro[2]}','{$fra}','{$ra}','{$rc}','{$re}','{$rf}','{$pro}','{$cup}','{$rec}'";
						$obj_bd1->bd_insertar('v20t',$campos,$valores);

						if(($pro=='1')&&($nivel=='11')){
							$obj_bd4->bd_consultar("SELECT cod_est FROM m31t WHERE (cod_est='{$registro[0]}') LIMIT 1");
							if ($obj_bd4->numregistros == 0){
								$t_doc="";
								$obj_bd4->bd_consultar("SELECT cod, sig FROM m25t WHERE (cod='{$registro['tip_doc']}')");
								if ($obj_bd4->numregistros > 0){
									$registro4=$obj_bd4->bd_extraer();
									$t_doc=$registro4['sig'];
								}

								$ciu="";
								$obj_bd4->bd_consultar("SELECT cod, des FROM m24t WHERE (cod='{$registro['ciu_dir']}')");
								if ($obj_bd4->numregistros > 0){
									$registro4=$obj_bd4->bd_extraer();
									$ciu=$registro4['des'];
								}

								$campos = "ano, num_act, pro, cod_est, tip_doc, num_doc, ape_est, nom_est, dir, ciu, tel, gra_des, pos_car, pos_ins, fec_gra, cor";
								$valores = "'$ano','0','','{$registro[0]}','$t_doc','{$registro['num_doc']}','{$registro[1]}', '{$registro[2]}','{$registro[dir]}','$ciu','{$registro['tel']}','{$registro['obs']}','','','','{$registro['cor_est']}'";
								$obj_bd4->bd_insertar('m31t',$campos,$valores);
							}
						}
					}
					$cp=$registro[0].";".$nivel.";1;";
					$texto.="<td contenteditable='$editar' title='' onBlur='grabar_frase(&quot;$pag&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;,&quot;0&quot;)'>$fra</td>";
					$texto.="<td><input style='width:5%;' type='checkbox' name='chkrec_".$registro[0]."' id='chkrec_".$registro[0]."' value='1' onChange='grabar_frase(&quot;$pag&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;,&quot;1&quot;)'";if($rec!=""){$texto.=" checked";}$texto.="><label for='chkrec_".$registro[0]."' id='lblchkrec_".$registro[0]."' title='Active esta casilla si el estudiante realizó recuperación'><span></span></label></td>";
					$texto.="<td><input style='width:5%;' type='checkbox' name='chkpro_".$registro[0]."' id='chkpro_".$registro[0]."' value='1' onChange='grabar_frase(&quot;$pag&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;,&quot;2&quot;)'";if($pro!=""){$texto.=" checked";}$texto.="><label for='chkpro_".$registro[0]."' id='lblchkpro_".$registro[0]."' title='Active esta casilla si el estudiante fue promovido'><span></span></label></td>";
					$texto.="<td><input style='width:5%;' type='checkbox' name='chkcup_".$registro[0]."' id='chkcup_".$registro[0]."' value='1' onChange='grabar_frase(&quot;$pag&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;,&quot;3&quot;)'";if($cup!=""){$texto.=" checked";}$texto.="><label for='chkcup_".$registro[0]."' id='lblchkcup_".$registro[0]."' title='Active esta casilla si el estudiante tiene cupo'><span></span></label></td>";
					$texto.="<td><input style='width:5%;' type='checkbox' name='chkra_".$registro[0]."' id='chkra_".$registro[0]."' value='1' onChange='grabar_frase(&quot;$pag&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;,&quot;4&quot;)'";if($ra!=""){$texto.=" checked";}$texto.="><label for='chkra_".$registro[0]."' id='lblchkra_".$registro[0]."' title='Active esta casilla si el estudiante tiene requerimiento académico'><span></span></label></td>";
					$texto.="<td><input style='width:5%;' type='checkbox' name='chkrc_".$registro[0]."' id='chkrc_".$registro[0]."' value='1' onChange='grabar_frase(&quot;$pag&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;,&quot;5&quot;)'";if($rc!=""){$texto.=" checked";}$texto.="><label for='chkrc_".$registro[0]."' id='lblchkrc_".$registro[0]."' title='Active esta casilla si el estudiante tiene requerimiento de convivencia'><span></span></label></td>";
					$texto.="<td><input style='width:5%;' type='checkbox' name='chkre_".$registro[0]."' id='chkre_".$registro[0]."' value='1' onChange='grabar_frase(&quot;$pag&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;,&quot;6&quot;)'";if($re!=""){$texto.=" checked";}$texto.="><label for='chkre_".$registro[0]."' id='lblchkre_".$registro[0]."' title='Active esta casilla si el estudiante tiene requerimiento especial'><span></span></label></td>";
					$texto.="<td><input style='width:5%;' type='checkbox' name='chkrf_".$registro[0]."' id='chkrf_".$registro[0]."' value='1' onChange='grabar_frase(&quot;$pag&quot;,this,&quot;$tabla&quot;,&quot;$cp&quot;,&quot;7&quot;)'";if($rf!=""){$texto.=" checked";}$texto.="><label for='chkrf_".$registro[0]."' id='lblchkrf_".$registro[0]."' title='Active esta casilla si el estudiante tiene requerimiento familiar'><span></span></label></td>";
			$texto.="</tr>";
					$i++;	
				}

		$texto.="</tbody>
				</table>
				
				";
			}
		$texto.="</div>";

		}else{
			$texto.="<div id='encabezado'><h2>No se ha realizado la comisión antes de las recuperaciones de este grupo</h2></div>";
		}
		return $texto;
	}

	function academico_valoraciones_frases_despues_guardar(){
		@session_start();
		$ced_mae =$_SESSION['ced_pro'];
		$ano=$_SESSION['ano_lec'];

		date_default_timezone_set("America/Bogota");
		$hor_cre=date('H:i', time());
		$fec_cre=date('Y-m-d', time());
		$obj_fun= new functions();

		$var_cp=explode(";",$_POST['campo']);

		$obj_bd = new data ();
		$obj_bd1 = new data ();
		$obj_bd4 = new data ();
		$obj_bd4->bd_base_gen();

		$obj_bd1->bd_consultar("SELECT id, niv FROM {$_POST["tabla"]} WHERE (cod_est='{$var_cp[0]}')");
		if ($obj_bd1->numregistros > 0){
			$registro1=$obj_bd1->bd_extraer();			
			
			$condicion="id='".$registro1['id']."'";
			$pro="";
			switch ($var_cp[3]) {
				case '0':
					$valores="fra = '".$_POST["valor"]."'";
					break;
				case '1':
					$valores="rec = '".$_POST["valor"]."'";
					break;
				case '2':
					$valores="pro = '".$_POST["valor"]."'";
					$pro=$_POST["valor"];
					break;
				case '3':
					$valores="cup = '".$_POST["valor"]."'";
					break;
				case '4':
					$valores="ra = '".$_POST["valor"]."'";
					break;
				case '5':
					$valores="rc = '".$_POST["valor"]."'";
					break;
				case '6':
					$valores="re = '".$_POST["valor"]."'";
					break;
				case '7':
					$valores="rf = '".$_POST["valor"]."'";
					break;
				case '8':
					$valores="ti = '".$_POST["valor"]."'";
					break;
				case '9':
					$valores="eps = '".$_POST["valor"]."'";
					break;
			}			
			$obj_bd->bd_modificar_cond($_POST["tabla"],$valores,$condicion);

			if($registro1['niv']=='11'){
				if($pro=='1'){
					$obj_bd4->bd_consultar("SELECT cod_est FROM m31t WHERE (cod_est='{$var_cp[0]}') LIMIT 1");
					if ($obj_bd4->numregistros == 0){
						$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est, gen, tip_doc, num_doc, dir, ciu_dir, tel, obs, cor_est  from m10t where (cod_est='{$var_cp[0]}') LIMIT 1");
						if ($obj_bd->numregistros > 0)
						{
							$registro=$obj_bd->bd_extraer();

							$t_doc="";
							$obj_bd4->bd_consultar("SELECT cod, sig FROM m25t WHERE (cod='{$registro['tip_doc']}')");
							if ($obj_bd4->numregistros > 0){
								$registro4=$obj_bd4->bd_extraer();
								$t_doc=$registro4['sig'];
							}

							$ciu="";
							$obj_bd4->bd_consultar("SELECT cod, des FROM m24t WHERE (cod='{$registro['ciu_dir']}')");
							if ($obj_bd4->numregistros > 0){
								$registro4=$obj_bd4->bd_extraer();
								$ciu=$registro4['des'];
							}

							$campos = "ano, num_act, pro, cod_est, tip_doc, num_doc, ape_est, nom_est, dir, ciu, tel, gra_des, pos_car, pos_ins, fec_gra, cor";
							$valores = "'$ano','0','','{$registro[0]}','$t_doc','{$registro['num_doc']}','{$registro[1]}', '{$registro[2]}','{$registro[dir]}','$ciu','{$registro['tel']}','{$registro['obs']}','','','','{$registro['cor_est']}'";
							$obj_bd4->bd_insertar('m31t',$campos,$valores);
						}
					}
				}else{
					$obj_bd4->bd_consultar("SELECT cod_est FROM m31t WHERE (cod_est='{$var_cp[0]}') LIMIT 1");
					if ($obj_bd4->numregistros > 0){
						$condicion="cod_est='{$var_cp[0]}'";
						$obj_bd4->bd_eliminar_cond('m31t',$condicion);
					}
				}
			}
		}
	}

	function academico_valoraciones_parcial($portal)
	{
		print "<script>alert('Este informe puede demorar unos minutos.')</script>";
		$texto= "<script>window.location='pdf/inf_gen_val_par.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function academico_valoraciones_condensado($portal)
	{
		print "<script>alert('Este informe puede demorar unos minutos.')</script>";
		$texto= "<script>window.location='pdf/inf_gen_val_bim.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function academico_valoraciones_faltantes_asignatura($portal)
	{
		print "<script>alert('Este informe puede demorar unos minutos.')</script>";
		$texto= "<script>window.location='pdf/inf_gen_val_fal.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function academico_valoraciones_faltantes_area($portal)
	{
		print "<script>alert('Este informe puede demorar unos minutos.')</script>";
		$texto= "<script>window.location='pdf/inf_gen_val_fal_are.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function academico_valoraciones_condensado_areas($portal)
	{
		print "<script>alert('Este informe puede demorar unos minutos.')</script>";
		$texto= "<script>window.location='pdf/inf_gen_val_bim_are.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function academico_valoraciones_condensado_recuperaciones($portal)
	{
		print "<script>alert('Este informe puede demorar unos minutos.')</script>";
		$texto= "<script>window.location='pdf/inf_gen_rec.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function academico_valoraciones_condensado_acumulado($portal)
	{
		print "<script>alert('Este informe puede demorar unos minutos.')</script>";
		$texto= "<script>window.location='pdf/inf_gen_val_acu.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function academico_valoraciones_condensado_acumulado_areas($portal)
	{
		print "<script>alert('Este informe puede demorar unos minutos.')</script>";
		$texto= "<script>window.location='pdf/inf_gen_val_acu_are.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}
	function academico_valoraciones_condensado_acumulado_parcial($portal)
	{
		print "<script>alert('Este informe puede demorar unos minutos.')</script>";
		$texto= "<script>window.location='pdf/inf_gen_val_acu_par.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}
	function academico_valoraciones_resumen_desempenos($portal)
	{
		print "<script>alert('Este informe puede demorar unos minutos.')</script>";
		$texto= "<script>window.location='pdf/inf_res_des.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}
	function academico_valoraciones_resumen_comision($portal)
	{
		print "<script>alert('Este informe puede demorar unos minutos.')</script>";
		$texto= "<script>window.location='pdf/inf_res_pro_rec.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}
	function academico_valoraciones_resumen_no_aprobados($portal)
	{
		print "<script>alert('Este informe puede demorar unos minutos.')</script>";
		$texto= "<script>window.location='pdf/inf_est_rep_no_cup.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}
	
	function academico_valoraciones_condensado_asignaturas_recuperaciones($portal)
	{
		print "<script>alert('Este informe puede demorar unos minutos.')</script>";
		$texto= "<script>window.location='pdf/inf_gen_val_bim_fin.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}
	function academico_valoraciones_condensado_areas_recuperaciones($portal)
	{
		print "<script>alert('Este informe puede demorar unos minutos.')</script>";
		$texto= "<script>window.location='pdf/inf_gen_val_bim_are_fin.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}
	function academico_valoraciones_observaciones($portal)
    {		  
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];

		$per_act=$this->buscar_periodo();
		if($_REQUEST["cp"]){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$per=$var_cp[0];
			$gru=$var_cp[1];
			$asi=$var_cp[2];
		}else{
			$per=$_REQUEST['per'];
			$gru=$_REQUEST['g'];
			$asi=$_REQUEST['a'];			
		}
		$fec_cie=$_SESSION['fec_cie_obs_'.$per];
		$cp=$gru.";".$per.";".$asi.";";

		$g1=explode("-", $gru);
		$niv=$g1[0];
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt($portal.'_valoraciones_observaciones_guardar');
		$pag2=$obj_fun->encrypt($portal.'_valoraciones');
		$pag3="pdf/inf_val_obs.php";
		$pag4="exportar_observaciones.php";$pag4_fol="xls/academico/";$pag4_var="txtper;txtgru;txtasi";$pag4_nom="Periodos;Grupos;Asignaturas";				

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$fec_act=date('Y-m-d', time());
		
		$obj_bd = new data ();
		$obj_bd->bd_consultar("Select * from m05t where (cod='$asi')");
		if ($obj_bd->numregistros > 0)
		{		
			$registro = $obj_bd->bd_extraer();
			$nom_asi=$registro['des'];
			$agr_niv=$registro['agr_niv'];
			
			$texto="
			<div id='superior_lista'>";
			$texto.="	
				<div id='superior_lista_boton1'></div>
				<div id='superior_lista_boton2'><button type='button' class='bot_for' id='imprimir' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Imprimir</button></div>";
			if($ced=="10024433"){
				$texto.="
				<div id='superior_lista_boton3'><button type='button' class='bot_for' id='btndescargar_observaciones' title='Descargar las Observaciones' onclick='descargar(&quot;$pag4&quot;,&quot;$pag4_fol&quot;,&quot;$pag4_var&quot;,&quot;$pag4_nom&quot;)'><i class='fa fa-download fa-fw'></i>Descargar</button></div>";
				if(($fec_act<=$fec_cie)||($coo=="1"))
				{
					$texto.="				
				<div id='superior_lista_boton4'><button type='button' class='bot_for' id='btnimportar' onclick='mostrar_div(&quot;upload&quot;)'><i class='fa fa-upload fa-fw'></i>Importar</button></div>";
				}
			}
			$texto.="</div>";
			/*if($ced=="10024433"){		
				$texto.="
				<div id='upload' class='detalle' style='display : none;'>
					<form action='class/academico/academico_observaciones_importar.php' method='post' enctype='multipart/form-data'>
						<input name='txtper1' id='txtper1' type='hidden' value='$per'/>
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
				 	</form>
				</div>";
			}*/
			$texto .= "
			<div id='encabezado'><h2>Observaciones $ano</h2></div>
			<form name='frmdig_pla' action='page.php?p=$pag&g=$gru&a=$asi&per=$per' method='post' enctype='multipart/form-data'>
				<input name='txtced' id='txtced' type='hidden' value='$ced'/>
				<input name='txthoy' id='txthoy' type='hidden' value='$fec'/>
				<input name='txtgru' id='txtgru' type='hidden' value='$gru'/>
				<input name='txtper' id='txtper' type='hidden' value='$per'/>
				<input name='txtasi' id='txtasi' type='hidden' value='$asi'/>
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
						<li>
							<label for='txtasi2'>Asignatura</label>
							<input type='text' id='txtasi2' value='$asi $nom_asi' name='txtasi2' required disabled='disabled'/>
						</li>
					</ul>
				</div>
				<div id='detalle1' class='detalle'>";
				$num_d="";
				$num_d=array();
				$obj_bd2 = new data ();
				$obj_bd2->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (gru='$gru') and (can='') and (mat='1') order by ape_est, nom_est");
				if($obj_bd2->numregistros>0){
					$i=0;
					$mej_not=0;
					$obj_bd4 = new data ();
					$obj_bd4->bd_consultar("Select val_not from v16t_".$per." where (cod_asi='$asi') and (gru='$gru') group by val_not");
					if($obj_bd4->numregistros>0){
						$i_not=0;
						while($i_not<$obj_bd4->numregistros){
							$registro4 = $obj_bd4->bd_extraer();
							$val_not=($registro4[0]);
							if($val_not>$mej_not){
								$mej_not=$val_not;
							}
							$i_not++;
						}
					}
					while ($i<$obj_bd2->numregistros){	
						$registro2 = $obj_bd2->bd_extraer();
						$cod_est=$registro2['cod_est'];
						$ape_est=$registro2['ape_est'];
						$nom_est=$registro2['nom_est'];

						$texto.="
						<ul>";
						$filename="img/fotos_".$_SESSION["ie"]."/miniaturas/".$cod_est.".JPG";
				  		if(!file_exists($filename)){
				  			$filename="img/fotos_".$_SESSION["ie"]."/miniaturas/".$cod_est.".jpg";
				  		}
				  		if(file_exists($filename)){
				  			$texto.="
				  					<li style='width:95%; background:#bfc5ff; text-align:left; border:0.1em solid #92852E; border-radius:0.25em;'>
				  					<label><a class='con_imagen'>$cod_est - $ape_est $nom_est<img src='img/fotos_".$_SESSION['ie']."/miniaturas/".$registro2[0].".JPG' alt='img/fotos_".$_SESSION['ie']."/miniaturas/".$registro2[0].".JPG'></a></label>
				  					</li>";
				  		}else{
				  			$texto.="
							<li style='width:95%; background:#bfc5ff; text-align:left; border:0.1em solid #92852E; border-radius:0.25em;'><label>$cod_est - $ape_est $nom_est</label></li>";
				  		}

						
						
						$texto.="<input type='hidden' id='txtcod_est".$i."' name='txtcod_est".$i."' value='$cod_est'>
						</ul>";
												
						$anc_obs=96;
						$acu=0;
						$tot_not=0;
						$obj_bd3 = new data ();
						$sql="SELECT v05t.ind_des, val_not, v05t.por FROM (v10t_".$per." INNER JOIN v05t ON v10t_".$per.".id_not=v05t.id) WHERE (v10t_".$per.".cod_est='{$cod_est}') and (v10t_".$per.".cod_asi='$asi') order by v05t.ind_des";
						$obj_bd3->bd_consultar($sql);
						
						if($obj_bd3->numregistros>0){
							if($asi!="99"){
								$anc_obs=48;
							}
							$texto.="
							<ul style='border:0.1em solid #0CC;display: inline-block;width:".$anc_obs."%;vertical-align:top;'>";
							$j=0;
							$sum_not=0;
							$num_not=0;							
							$registro3 = $obj_bd3->bd_extraer();
							$ind_des=$registro3['ind_des'];
							$aux_ind=$ind_des;
							$por=$registro3['por'];
							$val_not=($registro3['val_not']);
							if($_SESSION['not_por']==""){ 
								$not_por=$val_not." ".$por."%,";
								$acu+=($val_not*$por/100);
								$sum_not+=($val_not*$por);
								$num_not+=$por;
							}else{
								$acu+=$val_not;
								$sum_not+=$val_not;
								$num_not++;
								$tot_not++;
							}
							$j++;
							while ($j<$obj_bd3->numregistros){	
								$registro3 = $obj_bd3->bd_extraer();
								$ind_des=$registro3['ind_des'];
								if($aux_ind!=$ind_des){
									$pro_not=$obj_fun->redondear($sum_not/$num_not,1);
									if($asi!="99"){
										$obj_bd4 = new data ();
										if($pro_not==1){
											$num_d[0]++;
											$ind_fas="(D).";
											$obj_bd4->bd_consultar("SELECT val, fra, v38t.ind_des FROM (v13t INNER JOIN v38t ON v13t.ind_des=v38t.cod) WHERE (v13t.ind_des='$aux_ind') and (val='1')");
										}else{
											if($pro_not<=$_SESSION['des_baj']){
												$num_d[1]++;
												$ind_fas="(D).";
												$obj_bd4->bd_consultar("SELECT val, fra, v38t.ind_des FROM (v13t INNER JOIN v38t ON v13t.ind_des=v38t.cod) WHERE (v13t.ind_des='$aux_ind') and (val='{$_SESSION['des_baj']}')");
											}else{
												if($pro_not<=$_SESSION['des_bas']){
													$num_d[2]++;
													$ind_fas="(F).";
													$obj_bd4->bd_consultar("SELECT val, fra, v38t.ind_des FROM (v13t INNER JOIN v38t ON v13t.ind_des=v38t.cod) WHERE (v13t.ind_des='$aux_ind') and (val='{$_SESSION['des_bas']}')");
												}else{
													if($pro_not<=$_SESSION['des_alt']){
														$num_d[3]++;
														$ind_fas="(F).";
														$obj_bd4->bd_consultar("SELECT val, fra, v38t.ind_des FROM (v13t INNER JOIN v38t ON v13t.ind_des=v38t.cod) WHERE (v13t.ind_des='$aux_ind') and (val='{$_SESSION['des_alt']}')");
													}else{
														if($pro_not<=$_SESSION['des_sup']){
															$num_d[4]++;
															$ind_fas="(F).";
															$obj_bd4->bd_consultar("SELECT val, fra, v38t.ind_des FROM (v13t INNER JOIN v38t ON v13t.ind_des=v38t.cod) WHERE (v13t.ind_des='$aux_ind') and (val='{$_SESSION['des_sup']}')");
														}													
													}
												}											
											}
										}
										if($obj_bd4->numregistros>0){											
											$registro4 = $obj_bd4->bd_extraer();
											$fra=$registro4['fra'];
											$tem=$registro4[2];
											$p_l_tem=substr($tem, 0,1);
											$p_l_tem=strtolower($p_l_tem);
											$cad_tem=substr($tem, 1);
											$ind_mod=$p_l_tem.$cad_tem;
											$frase=$ind_fas." ".$fra." ".$ind_mod;
											$texto.="
											<li style='width:100%;'><input type='text' id='txtind_des".$i."_".$j."' name='txtind_des".$i."_".$j."' style='width:100%' value='".$frase."' title='".$frase."' readonly/></li>";
										}
									}
									$sum_not=0;
									$num_not=0;
									$not_por="";
									$aux_ind=$ind_des;
								}
								$val_not=($registro3['val_not']);
								$por=$registro3['por'];
								if($_SESSION['not_por']==""){ 
									$not_por.=$val_not." ".$por."%,";
									$acu+=($val_not*$por/100);
									$sum_not+=($val_not*$por);
									$num_not+=$por;
								}else{
									$acu+=$val_not;
									$sum_not+=$val_not;
									$num_not++;
									$tot_not++;
								}
								$j++;
							}
							$pro_not=$obj_fun->redondear($sum_not/$num_not,1);
							
								
							if($asi!="99"){
								$obj_bd4 = new data ();
								if($pro_not==1){
									$num_d[0]++;
									$ind_fas="(D).";
									$obj_bd4->bd_consultar("SELECT val, fra, v38t.ind_des FROM (v13t INNER JOIN v38t ON v13t.ind_des=v38t.cod) WHERE (v13t.ind_des='$aux_ind') and (val='1')");
								}else{
									if($pro_not<=$_SESSION['des_baj']){
										$num_d[1]++;
										$ind_fas="(D).";
										$obj_bd4->bd_consultar("SELECT val, fra, v38t.ind_des FROM (v13t INNER JOIN v38t ON v13t.ind_des=v38t.cod) WHERE (v13t.ind_des='$aux_ind') and (val='{$_SESSION['des_baj']}')");
									}else{
										if($pro_not<=$_SESSION['des_bas']){
											$num_d[2]++;
											$ind_fas="(F).";
											$obj_bd4->bd_consultar("SELECT val, fra, v38t.ind_des FROM (v13t INNER JOIN v38t ON v13t.ind_des=v38t.cod) WHERE (v13t.ind_des='$aux_ind') and (val='{$_SESSION['des_bas']}')");
										}else{
											if($pro_not<=$_SESSION['des_alt']){
												$num_d[3]++;
												$ind_fas="(F).";
												$obj_bd4->bd_consultar("SELECT val, fra, v38t.ind_des FROM (v13t INNER JOIN v38t ON v13t.ind_des=v38t.cod) WHERE (v13t.ind_des='$aux_ind') and (val='{$_SESSION['des_alt']}')");
											}else{
												if($pro_not<=$_SESSION['des_sup']){
													$num_d[4]++;
													$ind_fas="(F).";
													$sql="SELECT val, fra, v38t.ind_des FROM (v13t INNER JOIN v38t ON v13t.ind_des=v38t.cod) WHERE (v13t.ind_des='$aux_ind') and (val='{$_SESSION['des_sup']}')";
													$obj_bd4->bd_consultar($sql);
												}													
											}
										}											
									}
								}
								
								if($obj_bd4->numregistros>0){
									$registro4 = $obj_bd4->bd_extraer();
									$fra=$registro4['fra'];
									$tem=$registro4[2];
									$p_l_tem=substr($tem, 0,1);
									$p_l_tem=strtolower($p_l_tem);
									$cad_tem=substr($tem, 1);
									$ind_mod=$p_l_tem.$cad_tem;
									$frase=$ind_fas." ".$fra." ".$ind_mod;
									$texto.="
									<li style='width:100%;'><input type='text' id='txtind_des".$i."_".$j."' name='txtind_des".$i."_".$j."' style='width:100%' value='".$frase."' title='".$frase."' readonly/></li>";
								}
							}
							$texto.="
							</ul>";
						}
						
						$obs="";
						if($acu!=0){						
							if($_SESSION['not_por']==""){ 
								$acu=$obj_fun->redondear($acu,1);
							}else{
								$acu=$acu/$tot_not;
								$acu=$obj_fun->redondear($acu,1);
							}
							$titulo="Def: ".$acu." - Observación opcional";
						}else{
							$titulo="Observación opcional";
						}
						
						$requerido="";
						if($acu<=$_SESSION['des_baj']){
							if($acu>0){
								$titulo="Def: ".$acu." - Debe digitar una observación";
								$requerido="";
							}else{
								$titulo="Debe digitar una observación";
							}
						}
						$id="0";
						$obs="";
						$obj_bd4 = new data ();
						$obj_bd4->bd_consultar("Select id, obs from v14t_".$per." where (cod_est='{$cod_est}') and (cod_asi='$asi')");
						if($obj_bd4->numregistros>0){
							$registro4 = $obj_bd4->bd_extraer();
							$id=$registro4['id'];
							$obs=$registro4['obs'];
						}
						if($asi=="99"){
							if($obs==""){
								$obj_bd4 = new data ();
								$obj_bd4->bd_consultar("SELECT det FROM v08t WHERE (cod_est='".$cod_est."') and (per='".$per."') ORDER BY id");
								if($obj_bd4->numregistros>0){
									$j=0;
									while($j<$obj_bd4->numregistros){
										$registro4 = $obj_bd4->bd_extraer();
										$obs.= $registro4["det"];
										if(substr(trim($registro4["det"]),strlen(trim($registro4["det"]))-1,1)!="."){
											$obs.= ". ";
										}else{
											$obs.= " ";
										}
										$j++;
									}
								}
								$obj_bd4 = new data ();
								$obj_bd4->bd_consultar("SELECT det FROM v09t WHERE (gru='".$gru."') and (per='".$per."') ORDER BY id");
								if($obj_bd4->numregistros>0){
									$j=0;
									while($j<$obj_bd4->numregistros){
										$registro4 = $obj_bd4->bd_extraer();
										$obs.= $registro4["det"];
										if(substr(trim($registro4["det"]),strlen(trim($registro4["det"]))-1,1)!="."){
											$obs.= ". ";
										}else{
											$obs.= " ";
										}
										$j++;
									}
								}
							}
						}
						/*****************************************************/
						if($agr_niv!="1"){
							if($obs==""){
								if($mej_not!=0){
									if($mej_not==$acu){
										$obs=$obj_bd4->fra_mej_not;
									}
								}
							}
						}
						$obs=trim($obs);
						$texto.="
					 	<ul style='border:0.1em solid #0CC; display: inline-block;width:".$anc_obs."%;'>
					 		<input type='hidden' id='txtid".$i."' name='txtid".$i."' value='$id'>
					 		<li style='width:100%;'><textarea cols='50' id='txtobs".$i."' name='txtobs".$i."' title='".$titulo."' placeholder='".$titulo."' style='width:100%' ".$requerido.">$obs</textarea></li>
						</ul>
						 ";
						$i++;
					}
					$texto.="<input name='txtcon' type='hidden' value='".$i."'/>";
				}
				if($num_d!=""){
					$obj_bd4 = new data ();
					$obj_bd4->bd_consultar("SELECT * FROM v24t_".$per." WHERE (gru='".$gru."') and (cod_asi='".$asi."')");
					if($obj_bd4->numregistros==0){
						$obj_bd=new data();
						$campos="gru, cod_asi, r0, r1, r2, r3, r4";
						$valores = "'$gru', '$asi', '{$num_d[0]}', '{$num_d[1]}', '{$num_d[2]}', '{$num_d[3]}', '{$num_d[4]}'";
						$obj_bd->bd_insertar('v24t_'.$per,$campos,$valores);
					}else{
						$obj_bd=new data();
						$condicion="(gru='".$gru."') and (cod_asi='".$asi."')";
						$valores="gru='$gru', cod_asi='$asi', r0='{$num_d[0]}', r1='{$num_d[1]}', r2='{$num_d[2]}', r3='{$num_d[3]}', r4='{$num_d[4]}'";
						$obj_bd->bd_modificar_cond('v24t_'.$per,$valores,$condicion);
					}
				}

			$texto.="
				</div>";
			$i=$i-1;
			
			if(($fec_act<=$fec_cie)||($coo=="1"))
			{
				$texto.="<button type='submit' class='bot_for' name = 'submit'><i class='fas fa-save'></i> Guardar</button>";
			}				
			$men_reg="¿Salir sin guardar cambios?";
			$texto.="<button type='button' class='bot_for' id='cancelar' onclick='abrir_enlace(&quot;$pag2&quot;,&quot;$men_reg&quot;,this.id)'><i class='fas fa-sign-out-alt'></i> Regresar</button>
			</form>";
				
		}
		return $texto;
	}

	function academico_valoraciones_observaciones_guardar($portal)
	{
		@session_start();
		$ced_mae=$_SESSION['ced_pro'];
		$per=$_REQUEST['per'];
		$gru=$_REQUEST['g'];
		$cod_asi=$_REQUEST['a'];
		
		date_default_timezone_set("America/Bogota");
		$hor_cre=date('H:i', time());
		$fec_cre=date('Y-m-d', time());
		
		$con=$_POST['txtcon'];

		$i=0;
		while ($i<$con)
		{	
			$cod_est=$_POST["txtcod_est".$i];
			$obs=addslashes(trim($_POST['txtobs'.$i]));
			$id=$_POST["txtid".$i];
			if($id=="0"){
				if($obs!=""){
					$obj_bd = new data ();
					$campos="cod_est, gru, cod_asi, obs, ced_mae, fec_cre, hor_cre";
					$valores="'$cod_est', '$gru', '$cod_asi', '$obs', '$ced_mae', '$fec_cre', '$hor_cre'";
					$obj_bd->bd_insertar('v14t_'.$per,$campos,$valores);
				}
			}else{
				if($obs!=""){
					$obj_bd = new data ();
					$valores="obs='$obs'";
					$condicion="(id='$id')";
					$obj_bd->bd_modificar_cond('v14t_'.$per,$valores,$condicion);
				}else{
					$obj_bd = new data ();
					$condicion="(id='$id')";
					$obj_bd->bd_eliminar_cond('v14t_'.$per,$condicion);
				}
			}
			$i++;
		}
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt($portal.'_valoraciones');
		print "<script>window.location='page.php?p=$pag'</script>";
	}

	function academico_citas()
	{
		$ced=$_POST['txtbus'];
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced_pro=$_SESSION['ced_pro'];
		$usu=$_SESSION['usu'];
		$tip=$_SESSION['tip'];
		$coo=$_SESSION['coo'];
		$sec=$_SESSION['sec'];

		$per_act=$this->buscar_periodo();
		$letra=$_REQUEST['l'];
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('academico_citas');
		$pag1=$obj_fun->encrypt('academico_citas_crear');
		$pag2=$obj_fun->encrypt('academico_citas_informes');
		$pag3=$obj_fun->encrypt('academico_citas_estadistico');
		$pag4=$obj_fun->encrypt('academico_citas_clasificacion_estudiante');

		$cp="";

		$texto="
		<div id='superior_lista'>";
		$texto.="<div id='superior_lista_boton1'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag1&quot;)'><i class='fa fa-plus fa-fw'></i> Crear</button></div>";
		$texto.="<div id='superior_lista_boton2'>
					<button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag2&quot;)'><i class='fa fa-indent fa-fw'></i> Informes</button>				
				 </div>
		</div>";
		$texto.="
		<div id='menu_buscar'>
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
			$texto.="<div id='encabezado_lista'><h2>Citaciones Sin Atender $ano</h2></div>";
		}
		else
		{
			$texto.="<div id='encabezado_lista'><h2>Citaciones Sin Atender Filtradas por $letra $ano</h2></div>";
		}
		
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd->bd_consultar("SELECT id, fec_cit, hor_cit, gru, cod_est, nom_est, est, con_cit, rep_por, tip FROM v11t where (nom_est like '".$letra."%') and (est=0) and (ced_mae='$ced_pro') order by fec_cit, hor_cit");		
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:3%'><h4> </h4></div>
						 <div id='col2' style='width:15%'><h4>Fecha</h4></div>
						 <div id='col3' style='width:10%'><h4>Hora</h4></div>
						 <div id='col4' style='width:10%'><h4>Grupo</h4></div>
						 <div id='col5' style='width:33%'><h4>Estudiante</h4></div>
						 <div id='col6' style='width:15%'><h4>Citado</h4></div>
						 <div id='col7' style='width:3%'><img src='img/modificar.png' width='20' height='20' title='Señale un registro para MODIFICAR'></div>
						 <div id='col8' style='width:3%'><img src='img/refresh.png' width='20' height='20' title='Señale una cita para registrar'></div>";
				if($coo=="1"){
					$texto.="	
						 <div id='col6' style='width:3%'><img src='img/print.png' width='20' height='20' title='Señale una cita para Imprimir'></div>";								
				}
				$texto.="		
					 </li>";
			
			$pag=$obj_fun->encrypt('academico_citas_editar');
			$pag1=$obj_fun->encrypt('academico_citas_registrar');
			$pag2=$obj_fun->encrypt('academico_citas_eliminar');
			$pag3=$obj_fun->encrypt('academico_citas_formato');
			$men='CANCELAR';
			
			$i=1;
			$fondo=false;
			$fila=0;
	        $tot_ti=3;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$id=$registro["id"];
				$idenc=$obj_fun->encrypt($id);
				$con_cit=$registro["con_cit"];
				$rep_por=$registro["rep_por"];
				$fec_cit=$registro["fec_cit"];
				$hor_cit=$registro["hor_cit"];
				$gru=$registro["gru"];
				$nom_est=$registro["nom_est"];
				$tip=$registro["tip"];
				
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							<div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.="";$texto.=">
								<div id='col1' style='width:3%'>";if(($con_cit=="1")||($rep_por=="1")){$texto.="<img src='img/chulito.png' width='20' height='20' title='Confirmado'>";}$texto.="</div>
								<div id='col2' style='width:15%'>$fec_cit</div>
								<div id='col3' style='width:10%'>$hor_cit</div>
								<div id='col4' style='width:10%'>$gru</div>
								<div id='col5' style='width:33%; text-align:left'>$nom_est</div>";
				if($tip!="1"){
					$texto.="<div id='col6' style='width:15%; text-align:left'>Padres de Familia</div>";
				}else{
					$texto.="<div id='col6' style='width:15%; text-align:left'>Estudiante</div>";					
				}
				$texto.="		<div id='col7' style='width:3%'><a href='page.php?p=$pag&id=$idenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/modificar.png' width='20' height='20' title='Modificar cita'></a></div>
								<div id='col8' style='width:3%'><a href='page.php?p=$pag1&c=$idenc'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/refresh.png' width='20' height='20' title='Registrar'></a></div>";
				if($coo=="1"){
					$texto.="	<div id='col9' style='width:3%'><a href='page.php?p=$pag3&c=$idenc'><img id='icono_listado".$fila."_2' style='visibility : hidden;' class='ocultar' src='img/print.png' width='20' height='20' title='Imprimir'></a></div>";								
				}
				$texto.="		</div>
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

	function academico_citas_crear()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$cedula=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$per_act=$this->buscar_periodo();
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('academico_citas_crear_citar');

		$texto="
		<div id='encabezado'><h2>Registro de Citaciones a Padres de Familia / Estudiantes $ano</h2></div>
		<form name='frmgru_asi' action='' method='post' enctype='multipart/form-data'>
			<input name='txtdoc_uid' type='hidden' value='$cedula'/>
			<input name='txtcon' type='hidden' value='0'/>
			<input type='hidden' name='txtfec' id='txtfec' value='$fec'>
			<div id='formulario'>
			  <ul>";
			$texto.="<li>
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
				if(($coo=="1")||($_SESSION['rec']=="1")||($_SESSION['cargo']=="Coordinación de Admisiones")){
					$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");
				}else{
					if(($tip=="1")||($tip=="4")){
						//coordinadores
						switch ($sec){
							case 0:
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='5') order by niv, gru");
								break;
							case 1:
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='6') and (niv<='11') order by niv, gru");
								break;
							case 2:
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='11') order by niv, gru");
								break;
							case 4:
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='11') order by niv, gru");
								break;
						}
					}else{
						$obj_bd->bd_consultar("SELECT v01t.gru, m03t.niv FROM v01t INNER JOIN m03t ON v01t.gru=m03t.gru WHERE (v01t.ced_pro='$cedula') and (est='1') GROUP BY v01t.gru, m03t.niv order by m03t.niv, v01t.gru");
					}
				}

				if ($obj_bd->numregistros > 0){
					if(($tip=="1")||($tip=="4")||($coo=="1")||($_SESSION['rec']=="1")||($_SESSION['cargo']=="Coordinación de Admisiones")){		
						$texto.="<select name='cbogrupos' id='cbogrupos'>
								  <option value='0'>Seleccione un grupo...</option>";
					}else{
						$texto.="<select name='cbogrupos' id='cbogrupos' onChange='cargaContenido(this.id,&quot;$cedula&quot;)'>
								  <option value='0'>Seleccione un grupo...</option>";
					}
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
					<li>
						<label for='cboasignaturas'>Citado por:</label>
						<select disabled='disabled' name='cboasignaturas' id='cboasignaturas'>";
						if($_SESSION['rec']=="1"){
					 		$texto.="<option value='103'>Rectoría</option>";
					 	}else{
							if($tip=="1"){
								$texto.="<option value='100'>Coordinación Convivencia</option>";
							 }else{
							 	if($tip=="4"){
									$texto.="<option value='105'>Coordinación Pastoral y Desarrollo Humano</option>";
								}else{						 	
								 	if($coo=="1"){
								 		$texto.="<option value='102'>Coordinación Académica</option>";
								 	}else{
								 		if($_SESSION['cargo']=="Coordinación de Admisiones"){
									 		$texto.="<option value='104'>Coordinación de Admisiones</option>";
									 	}else{
									 		$texto.="<option value='0'>Seleccione una asignatura...</option>";
									 	}
									}
								}
							 }
						 }
				$texto.="</select>
					</li>					
					<li><br></li>";
		$texto.="</ul>
			</div>			
		    <button type='button' class='bot_for' id='citar' onclick='validar_all_cbo(&quot;$pag&quot;,this.id)'><i class='fa fa-phone fa-fw'></i>Citación</button>			
		</form>";		
		return $texto;			   
	}

	function academico_citas_crear_citar(){
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		$tip=$_SESSION['tip'];

		$per_act=$this->buscar_periodo();
		if($_REQUEST["cp"]){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$gru=$var_cp[0];
			$per=$var_cp[1];
			$asi=$var_cp[2];
		}else{
			$per=$_REQUEST['per'];
			$gru=$_REQUEST['g'];
			$asi=$_REQUEST['a'];			
		}

		$cp=$gru.";".$per.";".$asi.";";
		
		$obj_fun= new functions();		

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		
		if($asi=="103"){
	 		$nom_asi="Rectoría";
	 	}else{
			if($asi=="100"){
				$nom_asi="Coordinación de Convivencia";
			}else{
				if($asi=="102"){
			 		$nom_asi="Coordinación Académica";
			 	}else{
			 		if($asi=="104"){
				 		$nom_asi="Coordinación de Admisiones";
				 	}else{
						if($asi=="105"){
					 		$nom_asi="Coordinación Pastoral y Desarrollo Humano";
					 	}else{
					 		$obj_bd = new data ();
							$obj_bd->bd_consultar("Select * from m05t where (cod='$asi')");
							if ($obj_bd->numregistros > 0)
							{		
								$registro = $obj_bd->bd_extraer();
								$nom_asi=$registro['des'];
							}
						}
					}
				}
			}
		}
		$texto .= "
		<div id='encabezado'><h2>Citación a Padres de Familia / Estudiantes $ano</h2></div>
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
				<li>
					<label for='txtasi2'>Citado por:</label>
					<input type='text' id='txtasi2' value='".$nom_asi."' name='txtasi2' required disabled='disabled'/>
				</li>
			</ul>
		</div>";

		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data ();
		if($asi<100){
			$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (gru='$gru') and (mat='1') and (can='') order by ape_est, nom_est");
		}else{
			$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (gru='$gru') order by ape_est, nom_est");			
		}
		if ($obj_bd->numregistros>0)
		{
			$texto.="<li>
						<div id='col1' style='width:3%'><h4>N°</h4></div>
						<div id='col2' style='width:6%'><h4>Cod</h4></div>
						<div id='col3' style='width:43%'><h4>Apellidos</h4></div>
						<div id='col4' style='width:43%'><h4>Nombres</h4></div>
					</li>";
			
			$pag=$obj_fun->encrypt('academico_citas_editar');
			$men='ELIMINAR';
			
			$i=1;
			$fondo=false;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();
				$cod=$registro[0];
				$codenc=$obj_fun->encrypt($cod);
				$ape_est=$registro['ape_est'];
				$nom_est=$registro['nom_est'];

				$texto.="<li>
							 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.="><a href='page.php?p=$pag&c=$codenc&cp=$cp'>
							 <div id='col1' style='width:3%'>$i</div>
							 <div id='col2' style='width:6%'>$cod</div>
							 <div id='col3' style='width:43%; text-align:left'>$ape_est</div>
							 <div id='col4' style='width:43%; text-align:left'>$nom_est</div>
							 </a></div>";
				$texto.="</li>";
				$i+=1;
				$fondo=!$fondo;
			}

		}
		$texto.="</ul>
				</div>		
		";

		return $texto;
	}

	function academico_citas_editar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$per=$this->buscar_periodo();
		$tip=$_SESSION['tip'];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$ano_cit="0";

		$obj_fun= new functions();
		$obj_bd = new data();

		$gru="";
		$asi="";
		$cod="";
		$asunto="";
		$cit_gru="";
		$id=0;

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
			$obj_bd->bd_consultar("Select cod_est, cod_asi, gru, fec_cit, hor_cit, asunto, cit_gru, lug, tip, ano, cla from v11t where (id='$id')");
			if ($obj_bd->numregistros > 0){
				$r = $obj_bd->bd_extraer();
				$fec=date("Y-m-d",strtotime($r['fec_cit']));
				$hor=date("H:i",strtotime($r['hor_cit']));
				$gru=$r['gru'];
				$asi=$r['cod_asi'];
				$cod=$r['cod_est'];
				$asunto=$r['asunto'];
				$cit_gru=$r['cit_gru'];
				$tip=$r['cit_gru'];
				$ano_cit=$r['ano'];
				$cla=$r['cla'];
			}
			$edi_reg=1;
		}
		
		$cp=$gru.";".$per.";".$asi.";";

		if($asi=="103"){
	 		$nom_asi="Rectoría";
	 	}else{
			if($asi=="100"){
				$nom_asi="Coordinación de Convivencia";
			}else{
				if($asi=="102"){
			 		$nom_asi="Coordinación Académica";
			 	}else{		 		
			 		if($asi=="104"){
				 		$nom_asi="Admisiones";
				 	}else{
				 		if($asi=="105"){
					 		$nom_asi="Coordinación Pastoral y Desarrollo Humano";
					 	}else{
							$obj_bd->bd_consultar("Select * from m05t where (cod='$asi')");
							if ($obj_bd->numregistros > 0)
							{		
								$registro1 = $obj_bd->bd_extraer();
								$nom_asi=$registro1['des'];
							}
						}
					}
				}
			}
		}
		$cor_pad="";
		$cor_mad="";
		$obj_bd->bd_consultar("Select m10t.cod_est, ape_est, nom_est from (m10t) where (m10t.cod_est='$cod')");
		if ($obj_bd->numregistros>0)
		{
			$registro1 = $obj_bd->bd_extraer();
			$ape_est=$registro1['ape_est'];
			$nom_est=$registro1['nom_est'];
		}else{
			$obj_bd->bd_base_sola($obj_bd1->bdatos_pacad.$ano_cit.$_SESSION['ie']);
			$obj_bd->bd_consultar("Select m10t.cod_est, ape_est, nom_est from (m10t) where (m10t.cod_est='$cod')");
			if ($obj_bd->numregistros>0)
			{
				$registro1 = $obj_bd->bd_extraer();
				$ape_est=$registro1['ape_est'];
				$nom_est=$registro1['nom_est'];
			}
		}
		$requerido="";
		$tex_opcional="(Opcional)";
		if($_SESSION['obl_lug_cit']=="1"){
			$requerido = "required";
			$tex_opcional="";
		}
		$obj_bd1 = new data ();
		$obj_bd1->bd_base_gen();

		$pag=$obj_fun->encrypt("academico_citas_editar_guardar");
		$texto="
			<div id='encabezado'><h2>Citación a Padres de Familia / Estudiante $ano</h2></div>
			<div id='formulario' style='width: 75%; display:inline-block;'>
				<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
					<input type='hidden' id='txtano_cit' name='txtano_cit' value='$ano_cit'>
					<input type='hidden' id='txtnue' name='txtnue' value='$edi_reg'>
					<input type='hidden' id='txtid' name='txtid' value='$id'>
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
							<label for='txtasi'>Asignatura:</label>
							<input type='text' id='txtasi' name='txtasi' title='Asignatura' maxlength='255' value='".$asi." ".$nom_asi."' readonly/>
						</li>						
						<li>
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
							<label for='txtcla'>Clasificaci&oacute;n:</label>
						    <select name='txtcla' id='txtcla' onChange='Agregar_opcion_select(this.id,false)' required>
								<option value='' selected>...</option>";
		$obj_bd1->bd_consultar("SELECT * FROM c65t order by cod");				
		if ($obj_bd1->numregistros > 0){		
			$i=1;
			while ($i<=$obj_bd1->numregistros){
				$registro2 = $obj_bd1->bd_extraer();		  
				$cla=$registro2["des"];
				$texto.="		<option value='$cla'";if($cla==$r['cla']){$texto.=" selected";}$texto.=">$cla</option>";
				$i=$i+1;
			}
		}
		$texto.="			</select>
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
					    		<input type='radio' style='width: 10%; display: inline-block;' id='opttip1' name='opttip' value='1' ";if($r['tip']=="1"){$texto.=" checked";}$texto.=" onChange='citaEstudiante()'><label style='width: 20%; display: inline-block;' for='optact_eco_pri1'>Estudiante</label>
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

	function academico_citas_editar_guardar()
	{	
		@session_start();
		$ced =$_SESSION['ced_pro'];
		$cor_pro =$_SESSION['cor_pro'];
		$ape_pro = $_SESSION['ape_pro'];
		$nom_pro = $_SESSION['nom_pro'];
		$cor_rec =$_SESSION['cor_rec'];
		$tip=$_SESSION['tip'];

		$obj_fun= new functions();

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());		

		$id_cit 		=trim($_POST['txtid']);
		$nue 		=trim($_POST['txtnue']);
		$edi 		=trim($_POST['txtedi']);
		$cp			=trim($_POST['txtcp']);
		$var_cp     =explode(";",$cp);
		$asi        =$var_cp[2];		
		$fec_cit	=date("Y-m-d",strtotime($_POST['txtfec']));
		$hor_cit	=date("H:i",strtotime($_POST['txthor']));
		$cod		=trim($_POST['txtcod']);
		$nom_est	=($_POST['txtnom']);
		
		$asu_cit	=addslashes(trim($_POST['txtasunto']));
		$cit_gru	=$_POST['chkcit_gru'];
		$lug		=addslashes(trim($_POST['txtlug']));
		$tip		=trim($_POST['opttip']);
		$ano_cit	=trim($_POST['txtano_cit']);
		$cla		=trim($_POST['txtcla']);

		$obj_bd = new data();
		$obj_bd1 = new data ();

		$obj_bd->bd_consultar("SELECT * from m03t where (gru='{$var_cp[0]}')");
		if ($obj_bd->numregistros>0)
		{
			$registro1 = $obj_bd1->bd_extraer();
			$niv = $registro1['niv'];
		}
		$cor_coo="";
		if($_SESSION['not_coo']=="1"){
			if($niv<=5){
				$obj_bd->bd_consultar("SELECT * from m02t where (tip='1') and (sec='0')");
			}else{
				if($niv<=11){
					$obj_bd->bd_consultar("SELECT * from m02t where (tip='1') and (sec='1')");
				}
			}
			if ($obj_bd->numregistros>0)
			{
				$registro1 = $obj_bd->bd_extraer();
				$cor_coo=$registro1['cor_pro'];				
			}
		}
		if($asi=="103"){
	 		$nom_asi="Rectoría";
	 	}else{
			if($asi=="100"){
				$nom_asi="Coordinación de Convivencia";
			}else{
				if($asi=="102"){
			 		$nom_asi="Coordinación Académica";
			 	}else{		 		
			 		if($asi=="104"){
			 			$nom_asi="Admisiones";
				 	}else{
				 		if($asi=="105"){
					 		$nom_asi="Coordinación Pastoral y Desarrollo Humano";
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
		}
		$cor_pad="";
		$cor_mad="";
		$env_ema="";
		if($tip!="1"){
			$env_ema	=$_POST['chkenv_ema'];
			if($ano_cit!='0'){
				$obj_bd1->bd_base_sola($obj_bd1->bdatos_pacad.$ano_cit.$_SESSION['ie']);
			}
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
		$encontrado=false;
		$obj_bd->bd_consultar("Select * from v11t where (ced_mae='$ced') and (est='0') and (fec_cit='$fec_cit') and (hor_cit='$hor_cit')");
		if ($obj_bd->numregistros > 0){
			if($id_cit!=0){
				$registro = $obj_bd->bd_extraer();
				if($registro['id']!=$id_cit){
					if($cit_gru!='1'){
						$texto='ADVERTENCIA!. \\n \\n Ya posee otra cita para la fecha y hora indicados.';
						$encontrado=true;
					}						
				}
			}
			if($encontrado==false){
				if($id_cit==0){
					$campos="ced_mae, cod_asi, gru, cod_est, nom_est, fec_cit, hor_cit, est, fec_cre, hor_cre, asunto, cit_gru, lug, tip, cla";
					$valores="'$ced', '{$var_cp[2]}', '{$var_cp[0]}', '{$cod}', '{$nom_est}', '{$fec_cit}', '{$hor_cit}', '0', '$fec', '$hor', '$asu_cit', '$cit_gru', '$lug', '$tip', '$cla'";
					$id_cit = $obj_bd->bd_insertar("v11t",$campos,$valores);

					if($env_ema=="1"){
						$not_pad=false;

						$id=$obj_fun->encrypt($id_cit);

						$pag=$obj_fun->encrypt("academico_citas_confirmar");

					
						$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
		
						$mensaje .= "Apreciado padre de familia o acudiente de <b>".$nom_est."</b> del grupo ".$var_cp[0]."<br><br>";
						$mensaje .= "Reciba usted un cordial saludo, a través de nuestra plataforma académica se ha enviado la siguiente citación:<br><br>";
						$mensaje .= "Citado por :".$nom_pro." ".$ape_pro."<br>";
						$mensaje .= "Correo     :<b>".$cor_pro."</b><br>";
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
						$mensaje .= $this->confidencial;

						$asunto = 'Citación';							
					
						if($cor_pad!=""){		
							$intento="";
							reintentar_cita_pad:
							$array_adjuntos=array();
							$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje,$array_adjuntos,false,'','1',$id_cit);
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
							$array_adjuntos=array();
							$enviado=$obj_fun->enviar_email($cor_mad,$asunto,$mensaje,$array_adjuntos,false,'','1',$id_cit);
							if ($enviado){
								$not_pad=true;
							}else{
								if($intento==""){
									$intento=1;
									goto reintentar_cita_mad;
								}
							}
						}
						
						$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
					
						$mensaje .= "Se ha creado la siguiente citación:<br><br>";
						$mensaje .= "Estudiante :<b>".$ape_est." ".$nom_est."</b><br>";
						$mensaje .= "Grupo      :<b>".$var_cp[0]."</b><br><br>";
						$mensaje .= "Citado por :".$nom_pro." ".$ape_pro."<br>";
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
						$mensaje .= $this->confidencial;

						$asunto = $var_cp[0].' Citación a Padres de Familia o Acudientes';
						$array_adjuntos=array();
						$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje,$array_adjuntos,false,'','1',$id_cit);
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
					$condicion="id='".$id_cit."'";
					$valores="fec_cit = '$fec_cit', hor_cit = '$hor_cit', asunto = '$asu_cit', cit_gru = '$cit_gru', lug = '$lug', tip = '$tip', cla = '$cla'";
					$obj_bd->bd_modificar_cond("v11t",$valores,$condicion);

					if($env_ema=="1"){
						$not_pad=false;

						$id=$obj_fun->encrypt($id_cit);
						
						$pag=$obj_fun->encrypt("academico_citas_confirmar");
					
						$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
	
						$mensaje .= "Apreciado padre de familia o acudiente de <b>".$nom_est."</b> del grupo ".$var_cp[0]."<br><br>";
						$mensaje .= "Presentamos excusas por las posibles molestias generadas, pero se ha modificado una citación y estos son los nuevos datos:<br><br>";
						$mensaje .= "Citado por  :".$nom_pro." ".$ape_pro."<br>";
						$mensaje .= "Correo      :".$cor_pro.".<br>";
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
						$mensaje .= $this->confidencial;

						$asunto = 'Modificación Cita';

						if($cor_pad!=""){
							$intento="";
							reintentar_cita_pad2:
							$array_adjuntos=array();
							$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje,$array_adjuntos,false,'','1',$id_cit);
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
							$array_adjuntos=array();
							$enviado=$obj_fun->enviar_email($cor_mad,$asunto,$mensaje,$array_adjuntos,false,'','1',$id_cit);
							if ($enviado){
								$not_pad=true;
							}else{
								if($intento==""){
									$intento=1;
									goto reintentar_cita_mad2;
								}
							}
						}
						
						
						$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
				
						$mensaje .= "Se ha modificado una citación y estos son los nuevos datos:<br><br>";
						$mensaje .= "Estudiante :<b>".$ape_est." ".$nom_est."</b><br>";
						$mensaje .= "Grupo      :<b>".$var_cp[0]."</b><br><br>";
						$mensaje .= "Citado por    :".$nom_pro." ".$ape_pro."<br>";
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
						$mensaje .= $this->confidencial;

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
		}else{
			if($id_cit==0){
				$campos="ced_mae, cod_asi, gru, cod_est, nom_est, fec_cit, hor_cit, est, fec_cre, hor_cre, asunto, cit_gru, lug, tip, cla";
				$valores="'$ced', '{$var_cp[2]}', '{$var_cp[0]}', '{$cod}', '{$nom_est}', '{$fec_cit}', '{$hor_cit}', '0', '$fec', '$hor', '$asu_cit', '$cit_gru', '$lug', '$tip', '$cla'";
				$id_cit = $obj_bd->bd_insertar("v11t",$campos,$valores);

				if($env_ema=="1"){
					$not_pad=false;
					
					$id=$obj_fun->encrypt($id_cit);
					
					$pag=$obj_fun->encrypt("academico_citas_confirmar");
						
					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
			
					$mensaje .= "Apreciado padre de familia o acudiente de <b>".$nom_est."</b> del grupo ".$var_cp[0]."<br><br>";
					$mensaje .= "Reciba usted un cordial saludo, a través de nuestra plataforma académica se ha enviado la siguiente citación:<br><br>";
					$mensaje .= "Citado por :".$nom_pro." ".$ape_pro."<br>";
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
					$mensaje .= $this->confidencial;

					$asunto = 'Citación';

					if($cor_pad!=""){
						$intento="";
						reintentar_cita_pad3:
						$array_adjuntos=array();
						$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje,$array_adjuntos,false,'','1',$id_cit);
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
						$array_adjuntos=array();
						$enviado=$obj_fun->enviar_email($cor_mad,$asunto,$mensaje,$array_adjuntos,false,'','1',$id_cit);
						if ($enviado){
							$not_pad=true;
						}else{
							if($intento==""){
								$intento=1;
								goto reintentar_cita_mad3;
							}
						}
					}
					
					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
						
					$mensaje .= "Se ha creado la siguiente citación:<br><br>";
					$mensaje .= "Estudiante :<b>".$ape_est." ".$nom_est."</b><br>";
					$mensaje .= "Grupo      :<b>".$var_cp[0]."</b><br><br>";
					$mensaje .= "Citado por :".$nom_pro." ".$ape_pro."<br>";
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
					$mensaje .= $this->confidencial;

					$asunto = $var_cp[0].' Citación a Padres de Familia o Acudientes';
				
					$array_adjuntos=array();
					$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje,$array_adjuntos,false,'','1',$id_cit);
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
				$condicion="id='".$id_cit."'";
				$valores="fec_cit = '$fec_cit', hor_cit = '$hor_cit', asunto = '$asu_cit', cit_gru = '$cit_gru', lug = '$lug', tip = '$tip', cla = '$cla'";
				$obj_bd->bd_modificar_cond("v11t",$valores,$condicion);

				if($env_ema=="1"){
					$not_pad=false;

					$id=$obj_fun->encrypt($id_cit);
					
					$pag=$obj_fun->encrypt("academico_citas_confirmar");
				
					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";

					$mensaje .= "Apreciado padre de familia o acudiente de <b>".$nom_est."</b> del grupo ".$var_cp[0]."<br><br>";
					$mensaje .= "Presentamos excusas por las posibles molestias generadas, pero se ha modificado una citación y estos son los nuevos datos:<br><br>";
					$mensaje .= "Citado por  :".$nom_pro." ".$ape_pro."<br>";
					$mensaje .= "Correo      :".$cor_pro.".<br>";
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
					$mensaje .= $this->confidencial;

					$asunto = 'Modificación Cita';

					if($cor_pad!=""){
						$intento="";
						reintentar_cita_pad4:
						$array_adjuntos=array();
						$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje,$array_adjuntos,false,'','1',$id_cit);
						if ($enviado){
							$not_pad=true;
						}else{
							if($intento==""){
								$intento=1;
								goto reintentar_cita_pad4;
							}
						}
					}
					if($cor_mad!=""){
						$intento="";
						reintentar_cita_mad4:
						$array_adjuntos=array();
						$enviado=$obj_fun->enviar_email($cor_mad,$asunto,$mensaje,$array_adjuntos,false,'','1',$id_cit);
						if ($enviado){
							$not_pad=true;
						}else{
							if($intento==""){
								$intento=1;
								goto reintentar_cita_mad4;
							}
						}
					}
					
					
					$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
			
					$mensaje .= "Se ha modificado una citación y estos son los nuevos datos:<br><br>";
					$mensaje .= "Estudiante :<b>".$ape_est." ".$nom_est."</b><br>";
					$mensaje .= "Grupo      :<b>".$var_cp[0]."</b><br><br>";
					$mensaje .= "Citado por    :".$nom_pro." ".$ape_pro."<br>";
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
					$mensaje .= $this->confidencial;

					$asunto = $var_cp[0].' Citación a Padres de Familia o Acudientes';
				
					$array_adjuntos=array();
					$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje,$array_adjuntos,false,'','1',$id_cit);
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

		if($edi=="0"){
			
			print "<script>alert('".$texto."')</script>";
			$pag='academico_citas_crear_citar';
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."&cp=".$cp."'</script>";			
		}else{
			
			print "<script>alert('".$texto."')</script>";
			$pag='academico_citas';
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	
		}
		//return $texto;
	}

	function academico_citas_registrar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$per=$this->buscar_periodo();

		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());
		

		$idenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$id=$obj_fun->decrypt($idenc);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select cod_est, cod_asi, gru, fec_cit, hor_cit, asunto, ano, tip from v11t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$fec=date("Y-m-d",strtotime($r['fec_cit']));
			$hor=date("H:i",strtotime($r['hor_cit']));
			$cod_asi=$r['cod_asi'];
			$cod=$r['cod_est'];
			$asunto=$r['asunto'];
			$ano_cit=$r['ano'];
			$tip=$r['tip'];

			if($cod_asi=="103"){
		 		$nom_asi="Rectoría";
		 	}else{
				if($cod_asi=="100"){
					$nom_asi="Coordinación de Convivencia";
				}else{
					if($cod_asi=="102"){
				 		$nom_asi="Coordinación Académica";
				 	}else{			 		
				 		if($cod_asi=="104"){
					 		$nom_asi="Admisiones";
					 	}else{
					 		if($asi=="105"){
						 		$nom_asi="Coordinación Pastoral y Desarrollo Humano";
						 	}else{
								$obj_bd1 = new data ();
								$obj_bd1->bd_consultar("Select * from m05t where (cod='$cod_asi')");
								if ($obj_bd1->numregistros > 0)
								{		
									$registro1 = $obj_bd1->bd_extraer();
									$nom_asi=$registro1['des'];
								}
							}
						}
					}
				}
			}
			$obj_bd1 = new data ();
			if($ano_cit!='0'){
				$obj_bd1->bd_base_sola($obj_bd1->bdatos_pacad.$ano_cit.$_SESSION['ie']);
			}
			$obj_bd1->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (cod_est='$cod') order by ape_est, nom_est");
			if ($obj_bd1->numregistros>0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$ape_est=$registro1['ape_est'];
				$nom_est=$registro1['nom_est'];
			}		

			$pag=$obj_fun->encrypt("academico_citas_registrar_guardar");
			$texto="
				<div id='encabezado'><h2>Registrar Citación a ";if($tip=="0"){$texto.="Padres de Familia";}else{$texto.=" Estudiante";}$texto.=" $ano</h2></div>
				<div id='formulario' style='width: 75%; display:inline-block;'>
					<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>						
						<input type='hidden' name='txtid' id='txtid' value='{$id}'>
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
								<label for='txtasi'>Asignatura:</label>
								<input type='text' id='txtasi' name='txtasi' title='Asignatura' maxlength='255' value='".$cod_asi." ".$nom_asi."' readonly/>
							</li>						
							<li>
								<label for='txtfec'>Fecha:</label>
								<input type='date' id='txtfec' name='txtfec' title='Fecha de la cita' maxlength='255' value='{$fec}' readonly/>
							</li>						
							<li>
								<label for='txthor'>Hora:</label>
								<input type='time' id='txthor' name='txthor' title='Hora de la cita' maxlength='255' value='{$hor}' readonly/>
							</li>						
							<li>
								<label for='chkasi'>Atendido:</label>
								<input type='checkbox' id='chkasi' name='chkasi' title='Active si fue atendido' value='1' checked/><label for='chkasi' id='lblchkasi' title='Active si fue atendido'><span></span></label>
							</li>
							<li>
								<label for='txtnom_pad'>Nombre del Asistente:</label>
								<input type='text' id='txtnom_pad' name='txtnom_pad' title='Nombre del Padre o Acudiente' maxlength='255' required/>
							</li>														
							<li>
								<label for='txtobs'>Motivo:</label>
								<textarea id='txtobs' name='txtobs' title='Motivo de la citación' Col='4' readonly/>$asunto</textarea>
							</li>
							<li>
								<label for='chkasi_est'>Asiste el estudiante:</label>
								<input type='checkbox' id='chkasi_est' name='chkasi_est' title='Active si el estudiante asiste a la cita' value='1' checked/><label for='chkasi_est' id='lblchkasi_est' title='Active si el estudiante asiste a la cita'><span></span></label>
							</li>
							<li>
								<label for='chkact'>Se registró Acta:</label>
								<input type='checkbox' id='chkact' name='chkact' title='Active si el registro de la atención tuvo Acta' value='1' checked";if($act=='1'){$texto.="checked";}$texto.="/><label for='chkact' id='lblchkact' title='Active si la cita se registró en un Acta'><span></span></label>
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
		}
		return $texto;	
	}

	function academico_citas_registrar_guardar()
	{	
		@session_start();
		$ced =$_SESSION['ced_pro'];
		$nom_pro =$_SESSION['nom_pro'];
		$ape_pro =$_SESSION['ape_pro'];
		$per=$this->buscar_periodo();
		$obj_fun= new functions();

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());		

		$id	=trim($_POST['txtid']);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from v11t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$gru = $registro['gru'];
			$nom_est = $registro['nom_est'];
			$fec_cit = $registro['fec_cit'];
			$hor_cit = $registro['hor_cit'];
			$nom_pad = $registro['nom_pad'];
			$asi = $registro['asi'];
			$asi_est = $registro['asi_est'];
			$cod_asi = $registro['cod_asi'];
			$asu_cit = $registro['asunto'];

			$obj_bd1 = new data();
			$obj_bd1->bd_consultar("Select * from m03t where (gru='$gru')");
			if ($obj_bd1->numregistros > 0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$ced_dir = $registro1['ced_pro'];

				if ($ced_dir!=$ced){
					$obj_bd2 = new data();
					$obj_bd2->bd_consultar("Select * from m02t where (ced_pro='$ced_dir')");
					if ($obj_bd2->numregistros > 0)
					{
						$registro2 = $obj_bd2->bd_extraer();
						$cor_pro = $registro2['cor_pro'];

						$mensaje = "<img alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$this->logo_width}' height='{$this->logo_height}' /><br><br>";
				
						$mensaje .= "Se ha registrado la siguiente citación en el grupo : $gru<br><br>";
						$mensaje .= "Estudiante      :<b>".$_POST['txtnom']."</b><br>";
						$mensaje .= "Maestro         :".$nom_pro." ".$ape_pro."<br>";
						if($cod_asi>='100'){
							$mensaje .= "Dependencia     :".$_POST['txtasi'].".<br>";
						}else{
							$mensaje .= "Asignatura      :".$_POST['txtasi'].".<br>";
						}
						$mensaje .= "Fecha de la cita:".$fec_cit.".<br>";
						$mensaje .= "Hora de la cita :".$hor_cit.".<br><br>";					
						if($asu_cit!=""){
							$mensaje .= "Motivo          :".$_POST['txtobs'].".<br><br>";
						}
						if($_POST['chkasi']=='1'){
							$mensaje .= "Asistió          :".$_POST['txtnom_pad'].".<br><br>";
						}else{
							$mensaje .= "Los acudientes no asisteron a la citación.<br><br>";
						}
						if($_POST['chkasi_est']=='1'){
							$mensaje .= "El estudiante asistió a la citación.<br><br>";
						}else{
							$mensaje .= "El estudiante no asistió a la citación.<br><br>";
						}
							
						$mensaje .= $this->confidencial;

						$asunto = 'Registro de Citación a Padres de Familia - Para Director de Curso';
					
						$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje);
						if ($enviado){
							$texto='CITACIÓN!. \\n \\n La citación se ha registrado con éxito.\\n \\n'.$fec_cit.' '.$hor_cit;
						}

					}
				}
			}

			$obj_bd = new data ();
			$condicion="id='".$id."'";
			$valores="asi = '{$_POST['chkasi']}', nom_pad = '{$_POST['txtnom_pad']}', obs = '".addslashes($_POST['txtobs'])."', est='1', asi_est = '{$_POST['chkasi_est']}', act = '{$_POST['chkact']}'";
			$obj_bd->bd_modificar_cond("v11t",$valores,$condicion);

			$texto='CITACIÓN!. \\n \\n La citación se ha registrado con éxito.';

			$obj_fun= new functions();
			print "<script>alert('".$texto."')</script>";
			$pag='academico_citas';
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	
		}
	}

	function academico_citas_confirmar(){
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$per=$this->buscar_periodo();

		$obj_fun = new functions();
		$id	=$obj_fun->decrypt($_REQUEST['id']);

		$obj_bd = new data ();
		$condicion="id='".$id."'";
		$valores="con_cit = '1', fec_con='$fec', hor_con='$hor'";
		$obj_bd->bd_modificar_cond("v11t",$valores,$condicion);

		$texto='CITACIÓN! \\n \\n La cita ha sido confirmada.';
		
		print "<script>alert('".$texto."')</script>";
		print "<script>window.close();</script>";					
		return;		
	}

	function academico_citas_informes()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$cedula=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		$rec=$_SESSION['rec'];
		$fec_cie=$_SESSION['fec_cie'];
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$per_act=$this->buscar_periodo();
		
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('academico_citas_imprimir');
		$pag1=$obj_fun->encrypt('academico_citas_estadistico');
		$pag2=$obj_fun->encrypt('academico_citas_clasificacion_estudiante');
		$pag3=$obj_fun->encrypt('academico_citas_resumen_estudiante');
		$pag4="exportar_citas_resumen_estudiantes.php";$pag4_fol="xls/academico/";$pag4_var="cboperiodo;cbosec";$pag4_nom="Periodos;Sección";
		$pag5=$obj_fun->encrypt('academico_citas_estadistico_periodo');		
		
		$texto="
		<div id='encabezado'><h2>Informes y Estadísticos de Citaciones $ano</h2></div>
			<div id='formulario'>
			  <ul>
				  <li>
					  <label for='cboperiodo'>Período:</label>
					  <select name='cboperiodo' id='cboperiodo' onChange='mostrar_importar(this.id,&quot;$per_act&quot;,&quot;$fec&quot;,&quot;$fec_cie&quot;)'>";
							for($i=1;$i<=4;$i++){
								$texto.="<option value='".$i."'";if($i==$per_act){$texto.=" selected";}$texto.=">".$i."° período</option>";	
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
					<li>
						<label for='cbogrupos'>Grupo:</label>";
				$obj_bd = new data ();
				if($tip=="1"){
					switch ($sec){
						case 0:
							if($ano<2018){
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='2') order by niv, gru");
							}else{
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='5') order by niv, gru");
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
							if($ano<2018){
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='6') and (niv<='8') order by niv, gru");
							}else{
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");
							}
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
					if(($coo=="1")||($rec=="1")){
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
						}else{
							$texto.= "<select disabled='disabled' name='cbogrupos' id='cbogrupos'>";		
							$texto.= "<option value='0'>No hay grupos...</option>";
						}
					}
				}
				$texto.="</select>
						 
					</li>				
					<li><br></li>";
		$texto.="</ul>
			</div>
			<div id='encabezado'><h2>Informes</h2></div>
			<div id='formulario' style='text-align:left;'>	
				<ul>
					<li>";			
		$texto.="		<button type='button' class='bot_for' name = 'btnplaneador_maestro' onclick='validar_per(&quot;$pag&quot;)'><i class='fa fa-indent fa-fw'></i>Citas por Usuario</button>";
		if(($tip=='1')||($coo=='1')){
			$texto.="	<button type='button' class='bot_for' name = 'btnplaneador_maestro' onclick='validar_per_gru(&quot;$pag&quot;)'><i class='fa fa-indent fa-fw'></i>Citas por Grupo</button>";
			$texto.="	<button type='button' class='bot_for' name = 'btnplaneador_maestro' onclick='validar_per_gru(&quot;$pag2&quot;)'><i class='fa fa-indent fa-fw'></i>Informe por Clasificación</button>";
		}
		$texto.="	</li>
				</ul>
			</div>";
		if(($tip=='1')||($coo=='1')){
			$texto.="	
			<div id='encabezado'><h2>Estadísticos</h2></div>
			<div id='formulario' style='text-align:left;'>	
				<ul>
					<li>";
			$texto.="	<button type='button' class='bot_for' name = 'btnplaneador_maestro' onclick='validar_per(&quot;$pag5&quot;)'><i class='fa fa-indent fa-fw'></i>Clasificación Periodo</button>";
			$texto.="	<button type='button' class='bot_for' name = 'btnplaneador_maestro' onclick='validar_per(&quot;$pag1&quot;)'><i class='fa fa-indent fa-fw'></i>Clasificación Anual</button>";
			$texto.="	<button type='button' class='bot_for' name = 'btnplaneador_maestro' onclick='validar_per_sec(&quot;$pag3&quot;)'><i class='fa fa-indent fa-fw'></i>Resumen Estudiantes Sección</button>";					
			$texto.="	<button type='button' class='bot_for' id='btndescargar' name='btndescargar' onclick='descargar(&quot;$pag4&quot;,&quot;$pag4_fol&quot;,&quot;$pag4_var&quot;,&quot;$pag4_nom&quot;)'><i class='fa fa-download fa-fw'></i>Descargar</button>";
			$texto.="
					</li>
				</ul>
			</div>";
		}
		return $texto;			   
	}

	function academico_citas_imprimir()
	{
		if(isset($_REQUEST['cp'])){
			$var_cp = explode(";",$_REQUEST['cp']);
			$per=$var_cp[0];
			$gru='';
			if(isset($var_cp[1])){
				if(($var_cp[1]!='')&&($var_cp[1]!='0')){
					$gru=$var_cp[1];
				}
			}	
		}
		if(($gru=="")||($gru=="0")){
			$cp=$per;
			$pagina= "inf_cit";
		}else{
			$cp=$_REQUEST['cp'];
			$pagina= "inf_cit_gru";
		}
		$texto= "<script>window.location='pdf/".$pagina.".php?cp=$cp'</script>";
		return $texto;
	}

	function academico_citas_formato()
	{
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('academico_citas');
		$texto= "<script>window.location='page.php?p=$pag'</script>";
		print "<script>
				  if(navigator.appName.indexOf('Microsoft Internet Explorer') !=-1)
				  {
					  window.location='pdf/inf_cit_ppff.php?id={$_REQUEST['c']}';
				  }
				  else
				  {
					  if(!window.open('pdf/inf_cit_ppff.php?id={$_REQUEST['c']}','','width='+screen.width+', height='+screen.width+',toolbar=no'))
					  {
					  		alert('Las ventanas emergentes o POPUPS en este navegador están bloqueadas, por favor active las ventanas emergentes y reintente de nuevo.')
					  };
				   }
				</script>";
		return $texto;
	}

	function academico_citas_estadistico_periodo()
	{
		$texto= "<script>window.location='pdf/inf_cit_cla.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function academico_citas_estadistico()
	{
		$texto= "<script>window.location='pdf/inf_cit_cla.php'</script>";
		return $texto;
	}

	function academico_citas_clasificacion_estudiante()
	{
		$texto= "<script>window.location='pdf/inf_cit_cla_est.php'</script>";
		return $texto;
	}

	function academico_citas_resumen_estudiante()
	{
		$cp=$_REQUEST['cp'];
		$texto= "<script>window.location='pdf/inf_cit_res_est.php?cp=$cp'</script>";		
		return $texto;
	}

	function academico_anotador()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$cedula=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$coo=$_SESSION['coo'];
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$per_act=$this->buscar_periodo();

		$tipo=0;
		if(($tip=="1")||($coo=="1")||(($_SESSION['categoria']=='empleados')&&($tip=='5'))){
			$tipo=1;
		}
		
		$sql="Select gra, nom_gra, niv from m03t order by niv";
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('academico_anotador_ingresar');
		$pag2=$obj_fun->encrypt('academico_anotador_imprimir');
		$pag3=$obj_fun->encrypt('academico_anotador_imprimir_grupo');
		$pag4=$obj_fun->encrypt('academico_anotador_llegadas_tarde');

		$texto="
		<form name='frmasi' action='' method='post' enctype='multipart/form-data'>
			<div id='encabezado'><h2>Anotador Diario $ano</h2></div>
			<div id='formulario'>
				<input name='txtdoc_uid' type='hidden' value='$cedula'/>
				<input name='txtcon' type='hidden' value='0'/>
				<ul>
					<li>
					  <label for='cboperiodo'>Período:</label>
					  <select name='cboperiodo' id='cboperiodo'>";
							for($i=1;$i<=$per_act;$i++){
								$texto.="<option value='".$i."'";if($i==$per_act){$texto.=" selected";}$texto.=">".$i."° período</option>";	
							}
							
						$texto.="
						</select>						
					</li>";
			$texto.="<li>
						<label for='txtfec'>Fecha:</label>
						<input type='date' id='txtfec' name='txtfec' value='$fec' placeholder='Fecha' required autocomplete='off'/>
					 </li>";
			if(($coo=='1')||($rec=='1')){
				$texto.="<li>
							<label for='chkree'>TODOS</label>
							<input type='checkbox' name='chkree' id='chkree' value='1' title='Seleccione para cargar todos los grupos' disabled><label for='chkree' id='lblchkree' title='Seleccione para cargar todos los grupos'><span></span></label>
						</li>";
			}else{
				$texto.="<li>
							<label for='chkree'>REEMPLAZO</label>
							<input type='checkbox' name='chkree' id='chkree' value='1' title='Seleccione para cargar todos los grupos'  onChange='cargaGruposReemplazo(&quot;cbogrupos&quot;,&quot;$cedula&quot;)'><label for='chkree' id='lblchkree' title='Seleccione para cargar todos los grupos'><span></span></label>
						</li>";
			}
			$texto.="<li>
						<label for='cbogrupos'>Grupo:</label>";
						$obj_bd = new data ();
						if(($coo=="1")||(($_SESSION['categoria']=='empleados')&&($tip=='5'))){
							$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");
						}else{
							if($tip=="1"){
								switch ($sec){
									case 0:
										$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='5') order by niv, gru");
										break;
									case 1:
										$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='6') and (niv<='11') order by niv, gru");
										break;
									case 2:
										$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");
										break;
								}
							}else{
								$obj_bd->bd_consultar("SELECT v01t.gru, m03t.niv FROM v01t INNER JOIN m03t ON v01t.gru=m03t.gru WHERE (v01t.ced_pro='$cedula') and (est='1') GROUP BY v01t.gru, m03t.niv order by m03t.niv, v01t.gru");
							}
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
						else{
							$texto.= "<select disabled='disabled' name='cbogrupos' id='cbogrupos'>";		
							$texto.= "<option value='0'>No hay grupos...</option>";
						}
						$texto.="</select>
					</li>					
					<li>
						<label for='cboasignaturas'>Asignatura:</label>
						<select disabled='disabled' name='cboasignaturas' id='cboasignaturas'>
						 	<option value='0'>Selecciona una asignatura...</option>
						</select>
					</li>
					<li><br></li>
				</ul>
			</div>
		
			<div id='encabezado'><h2></h2></div>
			<div id='formulario' style='text-align:left;'>	
				<ul>
					<li>
						<button type='button' class='bot_for' name = 'btnplaneador_ingresar' onclick='validar_digitar_asistencia(&quot;$pag&quot;,&quot;$tipo&quot;)'><i class='fa fa-indent fa-fw'></i>Ingresar</button>
						<button type='button' class='bot_for' name = 'btnplaneador_ver_dia' onclick='ver_anotador(&quot;$pag2&quot;)'><i class='fa fa-print fa-fw'></i> Informe Día Grupo</button>
						<button type='button' class='bot_for' name = 'btnplaneador_ver_dia' onclick='validar_all_cbo(&quot;$pag3&quot;)'><i class='fa fa-print fa-fw'></i> Informe Período Grupo</button>";
		if($coo=="1"){
			$texto.="	<button type='button' class='bot_for' name = 'btnplaneador_ver_dia_todos' onclick='ver_anotador_todos(&quot;$pag2&quot;)'><i class='fa fa-print fa-fw'></i> Informe Día Todos</button>";
		}		
		if(($_SESSION['cargo']=="Rector")||($_SESSION['cargo']=="Recepción")){
			$txtfec = 'txtfec';
			$texto.="	<button type='button' class='bot_for' name = 'btnplaneador_lleg_tar' onclick='abrir_enlace2(&quot;$pag4&quot;,&quot;&quot;,&quot;&quot;,&quot;$per_act&quot;,&quot;$txtfec&quot;)'><i class='fa-solid fa-person-running'></i> Registro Llegada Tarde</button>";
		}
		
		$texto.="	</li>
				</ul>
			</div>
		</form>";
		return $texto;			
	}

	function academico_anotador_llegadas_tarde(){

		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());

		if(isset($_REQUEST['cp'])){
			$var_cp = explode(";",$_REQUEST['cp']);
			$fec=date('Y-m-d', strtotime($var_cp[1]));
		}
		$texto="
		<style>
			#sugerencias_nombre {
			  position: absolute;
			  top: 100%;
			  left: 0;
			  background: white;
			  border: 1px solid #ccc;
			  z-index: 999;
			  max-height: 150px;
			  overflow-y: auto;
			  width: 100%; /* igual al contenedor del input */
			  display: none;
			}
			#sugerencias_nombre div {
			  padding: 8px;
			  cursor: pointer;
			}
			#sugerencias_nombre div:hover {
			  background-color: #f0f0f0;
			}
		</style>
		
		<div id='encabezado'><h2>Registro Llegadas Tarde $ano</h2></div>
		<div id='formulario'>
			<ul>
				<div class='campos_llegada_tarde'>
					<li>
						<div style='width: 40%; display: inline-block;'>
							<label for='txtfec'>Fecha:</label>
							<input type='date' id='txtfec' name='txtfec' value='$fec' placeholder='Fecha' required autocomplete='off'/>
						</div>
						<div style='width: 55%; display: inline-block; vertical-align: middle;'>
							<button type='button' class='bot_for btnvolver_lleg_tar' style='float: right; display: none;'><i class='fa-solid fa-rotate-left'></i> Registrar</button>
							<button type='button' class='bot_for btnver_lleg_tar' style='float: right;'><i class='fas fa-list'></i> Ver Lista</button>
							
						</div>
					</li>
				</div>
			</ul>
		</div>
		<div id='formulario' class='formulario_llegadas_tarde'>
			<ul>
				<div class='campos_llegada_tarde'>
					<li>
						<label for='txtcod_est_lleg_tar'>Codigo:</label>
						<input type='number' class='cod_est_lleg_tar' id='txtcod_est_lleg_tar' name='txtcod_est_lleg_tar' value='' placeholder='0000' required autocomplete='off'/>
					</li>
					<li>
						<label for='txtnom_est_lleg_tar'>Apellidos y Nombre:</label>
						<input type='text' class='nom_est_lleg_tar' id='txtnom_est_lleg_tar' name='txtnom_est_lleg_tar' value='' placeholder='AAAAAA' required readonly onclick='buscar_nombre_estudiantes(this)'/>
						<div id='sugerencias_nombre' style='position:relative;'></div>
						
					</li>
				</div>
				<li>
					<div style='width: 45%; display: inline-block;'>
						<label for='txtgru_lleg_tar'>Grupo:</label>
						<input type='text' class='gru_lleg_tar' id='txtgru_lleg_tar' name='txtgru_lleg_tar' value='' placeholder='00-00' required readonly/>
					</div>
					<div style='width: 50%; display: inline-block; vertical-align: middle;'>
						<button type='button' class='bot_for btnregistrar_lleg_tar' style='float: right;'><i class='fa-solid fa-person-running'></i> Registrar</button>
					</div>
				</li>
				<li>
					<div id='foto_formulario'>
						<div id='foto' style='position:relative;margin: auto;'> 
							<img src='".$carpeta.$archivo."?".filemtime($carpeta.$archivo)."' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
								
						</div>
					</div>
				</li>
			</ul>
		</div>";
		$texto.="
		<div id='listado' class='lista_llegadas_tarde'>
		</div>";
		return $texto;
	}

	function academico_anotador_imprimir()
	{
		$gra=$_REQUEST['g'];
		$fec=$_REQUEST['f'];

		$texto= "<script>window.location='pdf/inf_ano_dia.php?g=$gra&p=$per&f=$fec'</script>";
		return $texto;
	}

	function academico_anotador_imprimir_grupo()
	{
		$per=$_REQUEST['per'];
		$gra=$_REQUEST['g'];
		$asi=$_REQUEST['a'];

		$texto= "<script>window.location='pdf/inf_ano_dia_per_gru_asi.php?g=$gra&per=$per&a=$asi'</script>";
		return $texto;
	}
	
	function academico_anotador_ingresar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$cedula=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$coo=$_SESSION['coo'];
		$rec=$_SESSION['rec'];
		
		$gra=$_REQUEST['g'];
		$ree="";
		if(isset($_REQUEST['r'])){$ree=$_REQUEST['r'];}
		$cod_asi_sel=$_REQUEST['a'];
		$niv= explode("-",$gra);

		$obj_bd2 = new data();
		$obj_bd2->bd_base_gen();
		$obj_bd2->bd_consultar("SELECT * from m27t where (niv='{$niv[0]}')");
		if($obj_bd2->numregistros>0){
			$registro2 = $obj_bd2->bd_extraer();
			$val_niv=$registro2['val'];
		}
		
		$fec=$_REQUEST['f'];
		$per_act=$this->buscar_periodo($fec);
		$per=$this->buscar_periodo($fec);
		$fec=date('Y-m-d',strtotime($fec));
		$fec_act=date('Y-m-d', time());
		$dia_ano=$_SESSION["dia_ano"];
		$fec_ant=date('Y-m-d',strtotime("$fec_act -$dia_ano days"));

		if($fec>=$fec_ant){
			$permiso=1;				
		}else{
			if($coo=="1"){
				$permiso=1;
			}else{
				$permiso=0;
			}	
		}
		
		if($permiso==1){
			$general='*';	
		
			$dia=date("w",strtotime($fec));
			
			$obj_bd3 = new data ();
			$obj_bd3->bd_consultar("Select * from m05t where (cod='$cod_asi_sel')");
			if ($obj_bd3->numregistros > 0){
				$registro3 = $obj_bd3->bd_extraer();		  
				$nom_asi=$registro3["des"];
				$cod_are_sel=$registro3["cod_are"];
			}

			$obj_bd3->bd_consultar("Select * from m03t where (gru='$gra')");
			if ($obj_bd3->numregistros > 0){
				$registro3 = $obj_bd3->bd_extraer();		  
				$ced_dir=$registro3["ced_pro"];
			}						
			
			$obj_fun= new functions();
			$pag=$obj_fun->encrypt('academico_anotador');
			$pag2=$obj_fun->encrypt('academico_anotador_ingresar2');
	
			$texto="<div id='encabezado'><h2>Anotador Diario $ano</h2></div>";
			if($ree=='true'){
				$texto.="<div id='encabezado'><h2>REEMPLAZO</h2></div>";
			}
			$texto.="<div id='formulario'>
						<form name='frming_asi' action='' method='post' enctype='multipart/form-data'>
							<input name='txtper' type='hidden' value='$per'/>
							<input name='txtfec' type='hidden' value='$fec'/>
							<ul>
								<li style='display: inline-block; width: 10%;'>
									<label for='txtper2' style='display: inline-block; width: 57%;'>Período</label>
									<input type='text' style='display: inline-block; width: 37%;' id='txtper2' value='$per' name='txtper2' required disabled='disabled'/>
								</li>
								<li style='display: inline-block; width: 15%;'>
									<label for='txtfec2' style='display: inline-block; width: 37%;'>Fecha</label>
									<input type='text' style='display: inline-block; width: 57%;' id='txtfec2' value='$fec' name='txtfec2' required disabled='disabled'/>
								</li>
								<li style='display: inline-block; width: 10%;'>
									<label for='txtgru2' style='display: inline-block; width: 57%;'>Grupo</label>
									<input type='text' style='display: inline-block; width: 37%;' id='txtgru2' value='$gra' name='txtgru2' required disabled='disabled'/>
								</li>
								<li style='display: inline-block; width: 50%;'>
									<label for='txtasi' style='display: inline-block; width: 17%;'>Asignatura</label>
									<input type='text' style='display: inline-block; width: 77%;' id='txtasi' value='$nom_asi' name='txtasi' required disabled='disabled'/>
								</li>
								<li style='display: inline-block; width: 10%;'>
									<button type='button' class='bot_for' onclick='javascript:volver_seleccionar_grupo_asistencia(&quot;$pag&quot;)'>Regresar</button>
								</li>		
							</ul>
						</form>
					</div>			
					<div id='encabezado'><h2>HORAS</h2></div>
					<div id='listado'>
						<ul>
							<li>
							<div "; 
								$nom_asi="REFLEXION";
								$obj_bd2 = new data ();
								$obj_bd2->bd_consultar("Select * from v07t_".$per." where (fec='$fec') and (gra='$gra') and (hora='0')");
								if ($obj_bd2->numregistros > 0){		
									$texto.="id='fila_sel'>";
								}else{
									$texto.="id='fila'>";
								}
								if(($cedula==$ced_dir)||($coo=="1")||($rec=="1")||($tip=="1")||(($_SESSION['categoria']=='empleados')&&($tip=='5'))){
									$texto.="<a href='page.php?p=$pag2&f=$fec&g=$gra&h=0&hf=0&per=$per&a=$cod_asi_sel&r=$ree' title='Seleccione una hora para digitar asistencia'>";
								}
								$texto.="<div id='col1' style='width:20%'>".$nom_asi."</div>";
								if(($cedula==$ced_dir)||($coo=="1")||($tip=="1")){
									$texto.="</a>";
								}
								$texto.="</div>
							</li>";
						switch ($dia) {
							case 1:
								if($val_niv<=0){
									$ult_hor=$_SESSION['num_hor_lun_pre'];
								}else{
									if($val_niv<=5){
										$ult_hor=$_SESSION['num_hor_lun_pri'];
									}else{
										$ult_hor=$_SESSION['num_hor_lun'];
									}	
								}
								break;
							case 2:
								if($val_niv<=0){
									$ult_hor=$_SESSION['num_hor_mar_pre'];
								}else{
									if($val_niv<=5){
										$ult_hor=$_SESSION['num_hor_mar_pri'];
									}else{
										$ult_hor=$_SESSION['num_hor_mar'];
									}	
								}
								
								break;
							case 3:
								if($val_niv<=0){
									$ult_hor=$_SESSION['num_hor_mie_pre'];
								}else{
									if($val_niv<=5){
										$ult_hor=$_SESSION['num_hor_mie_pri'];
									}else{
										$ult_hor=$_SESSION['num_hor_mie'];
									}	
								}
								break;
							case 4:
								if($val_niv<=0){
									$ult_hor=$_SESSION['num_hor_jue_pre'];
								}else{
									if($val_niv<=5){
										$ult_hor=$_SESSION['num_hor_jue_pri'];
									}else{
										$ult_hor=$_SESSION['num_hor_jue'];
									}	
								}
								
								break;
							case 5:
								if($val_niv<=0){
									$ult_hor=$_SESSION['num_hor_vie_pre'];
								}else{
									if($val_niv<=5){
										$ult_hor=$_SESSION['num_hor_vie_pri'];
									}else{
										$ult_hor=$_SESSION['num_hor_vie'];
									}	
								}
								
								break;
						}
						$obj_bd2 = new data ();
						$obj_bd4 = new data ();
						for($i=1;$i<=$ult_hor;$i++){
							$dia = date('w', strtotime($fec));
							$obj_bd2->bd_consultar("Select * from v33t where (gru='$gra') and (dia='$dia') and (hor='$i')");
							if ($obj_bd2->numregistros > 0){		
								$texto.="<li><div "; 
								$texto.="id='fila'>";
								
								$k=0;
								while($k<$obj_bd2->numregistros){
									$registro2 = $obj_bd2->bd_extraer();		  
									$asi=$registro2["cod_asi"];
									$ced_pro=$registro2["ced_mae"];
									$enlace='0';
									$nom_asi="-";
									$nom_pro="Digitado por: ";
									$estilo="bot_for_inactivo";
									$obj_bd3->bd_consultar("Select * from m05t where (cod='$asi')");
									if ($obj_bd3->numregistros > 0){
										$registro3 = $obj_bd3->bd_extraer();
										$nom_asi.=stripslashes($registro3["des"]);
									}
									$fec_reg="";
									$hor_reg="";
									$obj_bd4->bd_consultar("Select * from v06t_".$per." where (fec='$fec') and (gru='$gra') and (hor='$i') and (cod_asi='$asi')");
									if ($obj_bd4->numregistros == 0){
										$obj_bd4->bd_consultar("Select * from v07t_".$per." where (fec='$fec') and (gru='$gra') and (hor='$i') and (cod_asi='$asi')");
										if ($obj_bd4->numregistros == 0){
											$nom_asi.=" (Sin registrar)-";
											$estilo="bot_for_inactivo";
											$nom_pro="";
										}else{
											$registro4 = $obj_bd4->bd_extraer();
											$ced_pro=$registro4["ced_pro"];
											$fec_reg="(".$registro4["fec_mov"]." ";
											$hor_reg=$registro4["hor_mov"].")";
											$nom_asi.=" (Solo Asistencia)-";
											$estilo="bot_for_inactivo";
										}
									}else{
										$registro4 = $obj_bd4->bd_extraer();
										$ced_pro=$registro4["ced_pro"];
										$fec_reg="(".$registro4["fec_mov"]." ";
										$hor_reg=$registro4["hor_mov"].")";
										$nom_asi.="-";
										$estilo="bot_for";
									}
									$obj_bd3->bd_consultar("Select * from m02t where (ced_pro='$ced_pro')");
									if ($obj_bd3->numregistros > 0){
										$registro3 = $obj_bd3->bd_extraer();		  
										$nom_pro.=$registro3["nom_pro"]." ".$registro3["ape_pro"]."-";
									}

									if(($asi==$cod_asi_sel)||($coo=="1")||($tip=="1")){
										$enlace='1';
									}
									if($enlace=='1'){
										$texto.="<a href='page.php?p=$pag2&f=$fec&g=$gra&h=$i&hf=$i&per=$per&a=$cod_asi_sel&r=$ree' title='$nom_pro $fec_reg $hor_reg'>";
									}
									$texto.="<div id='col1' style='width:".(90/$obj_bd2->numregistros)."%; text-align:left;' class='$estilo' title='$nom_pro $fec_reg $hor_reg'>".$i."° ".$nom_asi."</div>";
									if($enlace=='1'){
										$texto.="</a>";
									}
									$k++;
								}
								
								$texto.="</div>
										</li>";	
							}else{
								$nom_asi="";
								$texto.="<li><div id='fila'>";
								$obj_bd2->bd_consultar("Select * from v06t_".$per." where (fec='$fec') and (gru='$gra') and (hor='$i')");
								if ($obj_bd2->numregistros > 0){		
									$j=0;
									$nom_pro="Digitado por: ";
									while($j<$obj_bd2->numregistros){
										$registro2 = $obj_bd2->bd_extraer();		  
										$asi=$registro2["cod_asi"];
										$ced_pro=$registro2["ced_pro"];
										$fec_reg="(".$registro2["fec_mov"]." ";
										$hor_reg=$registro2["hor_mov"].")";
										$enlace='0';
										$estilo="bot_for";
										$obj_bd3->bd_consultar("Select * from m02t where (ced_pro='$ced_pro')");
										if ($obj_bd3->numregistros > 0){
											$registro3 = $obj_bd3->bd_extraer();		  
											$nom_pro.=$registro3["nom_pro"]." ".$registro3["ape_pro"]."-";
										}
										$agr_niv="";
										$obj_bd3->bd_consultar("Select * from m05t where (cod='$asi')");
										if ($obj_bd3->numregistros > 0){
											$registro3 = $obj_bd3->bd_extraer();
											$agr_niv=$registro3['agr_niv'];
											$nom_asi=stripslashes($registro3["des"])."-";
										}
										if(($agr_niv=='1')||($asi==$cod_asi_sel)||($coo=="1")||($tip=="1")){
											$enlace='1';
										}
										
										if($enlace=='1'){
											$texto.="<a href='page.php?p=$pag2&f=$fec&g=$gra&h=$i&hf=$i&per=$per&a=$cod_asi_sel&r=$ree' title='$nom_pro $fec_reg $hor_reg'>";
										}
										$texto.="<div id='col1' style='width:".(90/$obj_bd2->numregistros)."%; text-align:left;' class='$estilo' title='$nom_pro $fec_reg $hor_reg'>".$i."° ".$nom_asi."</div>";
										if($enlace=='1'){
											$texto.="</a>";
										}
										$j++;
									}
								}else{
									$obj_bd2->bd_consultar("Select * from v07t_".$per." where (fec='$fec') and (gru='$gra') and (hor='$i')");
									if ($obj_bd2->numregistros > 0){		
										$j=0;
										$nom_pro="Digitado por: ";
										while($j<$obj_bd2->numregistros){
											$registro2 = $obj_bd2->bd_extraer();		  
											$asi=$registro2["cod_asi"];
											$ced_pro=$registro2["ced_pro"];
											$fec_reg="(".$registro2["fec_mov"]." ";
											$hor_reg=$registro2["hor_mov"].")";
											$enlace='0';
											$estilo="bot_for";
											$obj_bd3->bd_consultar("Select * from m02t where (ced_pro='$ced_pro')");
											if ($obj_bd3->numregistros > 0){
												$registro3 = $obj_bd3->bd_extraer();		  
												$nom_pro.=$registro3["nom_pro"]." ".$registro3["ape_pro"]."-";
											}

											$agr_niv="";
											$obj_bd3->bd_consultar("Select * from m05t where (cod='$asi')");
											if ($obj_bd3->numregistros > 0){
												$registro3 = $obj_bd3->bd_extraer();
												$agr_niv=$registro3['agr_niv'];
												$nom_asi=stripslashes($registro3["des"])."-";
											}
											if(($agr_niv=='1')||($asi==$cod_asi_sel)||($coo=="1")||($tip=="1")){
												$enlace='1';
											}
											
											if($enlace=='1'){
												$texto.="<a href='page.php?p=$pag2&f=$fec&g=$gra&h=$i&hf=$i&per=$per&a=$cod_asi_sel&r=$ree' title='$nom_pro $fec_reg $hor_reg'>";
											}
											$texto.="<div id='col1' style='width:".(90/$obj_bd2->numregistros)."%; text-align:left;' class='$estilo' title='$nom_pro $fec_reg $hor_reg'>".$i."° ".$nom_asi."</div>";
											if($enlace=='1'){
												$texto.="</a>";
											}
											$j++;
										}
									}else{
										$nom_asi="-";
										$nom_pro="";
										$estilo="bot_for";
										$enlace='0';
										if($cod_asi_sel!="0"){
											$enlace='1';
										}
										if($enlace=='1'){
											$texto.="<a href='page.php?p=$pag2&f=$fec&g=$gra&h=$i&hf=$i&per=$per&a=$cod_asi_sel&r=$ree' title='$nom_pro'>";
										}
										$texto.="<div id='col1' style='width:90%; text-align:left;' class='$estilo' title='$nom_pro'>".$i."° ".$nom_asi."</div>";
										if($enlace=='1'){
											$texto.="</a>";
										}
									}
								}
								$texto.="</div>
										</li>";
							}
						}
						
			$texto.="</ul>
					</div>
					<input name='txtcan' type='hidden' value='$i'/>";
	
		}else{
			$texto="<div id='encabezado'><h2>Anotador Diario</h2></div>
					<div id='formulario'>
						<ul>
							<li>
								<label for='txtper2'>Apreciado Maestro sólo puede ingresar al anotador hasta el día ".date("d-m-Y",strtotime($fec_ant)).".</label>
							</li>
							<li>
								<label for='txtper2'>Para mayor información comuníquese con el Coordinador Académico y/o el Administrador de la plataforma.</label>
							</li>

						</ul>
					</div>";			
		}
		return $texto;		
	}

	function academico_anotador_ingresar2()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$tipo=$_SESSION['tip'];
		$coo=$_SESSION['coo'];

		
		$hor=$_REQUEST['h'];
		$hor_fin=$_REQUEST['hf'];
		$cod_asi=$_REQUEST['a'];

		$gra=$_REQUEST['g'];
		$ree="";
		$gf="";
		if(isset($_REQUEST['r'])){$ree=$_REQUEST['r'];}
		if(isset($_REQUEST['gf'])){$gf=$_REQUEST['gf'];}
		$niv= explode("-",$gra);
		$obj_bd2 = new data();
		$obj_bd2->bd_base_gen();
		$obj_bd2->bd_consultar("SELECT * from m27t where (niv='{$niv[0]}')");
		if($obj_bd2->numregistros>0){
			$registro2 = $obj_bd2->bd_extraer();
			$val_niv=$registro2['val'];
		}
		$fec=$_REQUEST['f'];
		$per_act=$this->buscar_periodo($fec);
		$per=$this->buscar_periodo($fec);
		$fec_hoy=date('m-d', strtotime($fec));
		$dia=date("w",strtotime($fec));	
		switch ($dia) {
			case 1:
				if($val_niv<=0){
					$ult_hor=$_SESSION['num_hor_lun_pre'];
				}else{
					if($val_niv<=5){
						$ult_hor=$_SESSION['num_hor_lun_pri'];
					}else{
						$ult_hor=$_SESSION['num_hor_lun'];
					}	
				}
				break;
			case 2:
				if($val_niv<=0){
					$ult_hor=$_SESSION['num_hor_mar_pre'];
				}else{
					if($val_niv<=5){
						$ult_hor=$_SESSION['num_hor_mar_pri'];
					}else{
						$ult_hor=$_SESSION['num_hor_mar'];
					}	
				}
				
				break;
			case 3:
				if($val_niv<=0){
					$ult_hor=$_SESSION['num_hor_mie_pre'];
				}else{
					if($val_niv<=5){
						$ult_hor=$_SESSION['num_hor_mie_pri'];
					}else{
						$ult_hor=$_SESSION['num_hor_mie'];
					}	
				}
				break;
			case 4:
				if($val_niv<=0){
					$ult_hor=$_SESSION['num_hor_jue_pre'];
				}else{
					if($val_niv<=5){
						$ult_hor=$_SESSION['num_hor_jue_pri'];
					}else{
						$ult_hor=$_SESSION['num_hor_jue'];
					}	
				}
				
				break;
			case 5:
				if($val_niv<=0){
					$ult_hor=$_SESSION['num_hor_vie_pre'];
				}else{
					if($val_niv<=5){
						$ult_hor=$_SESSION['num_hor_vie_pri'];
					}else{
						$ult_hor=$_SESSION['num_hor_vie'];
					}	
				}
				
				break;
		}
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('academico_anotador_ingresar');
		$pag2=$obj_fun->encrypt('academico_anotador_ingresar_guardar');
		$pag3=$obj_fun->encrypt('academico_anotador_ingresar_eliminar');
		$pag4=$obj_fun->encrypt('academico_anotador_ingresar2');
		
		$obj_bd2 = new data ();
		$obj_bd3 = new data ();

		$obj_bd3->bd_consultar("Select * from m05t where (cod='$cod_asi')");
		if ($obj_bd3->numregistros > 0){
			$registro3 = $obj_bd3->bd_extraer();		  
			$nom_asi=$registro3["des"];
			$cod_are_sel=$registro3["cod_are"];
		}		

		$obj_bd3->bd_consultar("Select * from m03t where (gru='$gra')");
        if ($obj_bd3->numregistros > 0)
        {
            $registro1 = $obj_bd3->bd_extraer();
            $val_niv = $registro1['niv'];
        }

		if($hor=='0'){
			$texto="<div id='encabezado'><h2>Anotador para REFLEXIÓN $ano</h2></div>";
		}else{
			$texto="<div id='encabezado'><h2>Anotador ".$hor."° HORA $ano</h2></div>";
		}
		if($ree=='true'){
			$texto.="<div id='encabezado'><h2>REEMPLAZO</h2></div>";
		}
		
		$texto.="<div id='formulario'>
					<form name='frming_asi2' action='' method='post' enctype='multipart/form-data'>
						<input name='txtper' id='txtper' type='hidden' value='$per'/>
						<input name='txtfec' id='txtfec' type='hidden' value='$fec'/>
						<input name='txthor' id='txthor' type='hidden' value='$hor'/>
						
						<input name='txtgru' id='txtgru' type='hidden' value='$gra'/>
						<input name='txtasi' id='txtasi' type='hidden' value='$cod_asi'/>
						<input name='txtree' id='txtree' type='hidden' value='$ree'/>
						<ul><div style='display: block;'>
							<li style='display: inline-block; width: 10%;'>
								<label for='txtper2' style='display: inline-block; width: 57%;'>Período</label>
								<input type='text' style='display: inline-block; width: 37%;' id='txtper2' value='$per' name='txtper2' required disabled='disabled'/>
							</li>
							<li style='display: inline-block; width: 15%;'>
								<label for='txtfec2' style='display: inline-block; width: 37%;'>Fecha</label>
								<input type='text' style='display: inline-block; width: 57%;' id='txtfec2' value='$fec' name='txtfec2' required disabled='disabled'/>
							</li>
							<li style='display: inline-block; width: 10%;'>
								<label for='txtgru2' style='display: inline-block; width: 57%;'>Grupo</label>
								<input type='text' style='display: inline-block; width: 37%;' id='txtgru2' value='$gra' name='txtgru2' required disabled='disabled'/>
							</li>
							<li style='display: inline-block; width: 10%;'>
							";
		if($hor=='0'){
			$texto.="		<li style='display: inline-block; width: 54%;'>
								<label for='txtasi' style='display: inline-block; width: 14%;'>Asignatura</label>
								<input type='text' style='display: inline-block; width: 80%;' id='txtasi2' value='REFLEXION' name='txtasi2' required disabled/>
								<input type='hidden' id='cbohor_fin' name ='cbohor_fin' value='0'>
							</li>
							<li><br></li>	
							</div>
							";
		}else{
			if($cod_asi!="0"){
				$texto.="	<li style='display: inline-block; width: 54%;'>
								<label for='txtasi' style='display: inline-block; width: 14%;'>Asignatura</label>
								<input type='text' style='display: inline-block; width: 80%;' id='txtasi2' value='$nom_asi' name='txtasi2' required disabled/>
							</li>
							<li><br></li>

							</div>";
			}
			$texto.="		<li>
								<label for='cbohor_fin'>Hora de Finalización:</label>
								<select name='cbohor_fin' id='cbohor_fin'>";
			if($cod_asi=="0"){
				$h=$hor;
				$texto.="<option value='$h' selected>$h</option>";
			}else{
				$h=$hor;
				$habi=0;						
				while (($h<=$ult_hor) && ($habi==0)){
					$obj_bd2->bd_consultar("Select * from v06t_".$per." where (fec='$fec') and (gru='$gra') and (hor='$h')");
					if ($obj_bd2->numregistros == 0){
						$obj_bd2 = new data ();
						$obj_bd2->bd_consultar("Select * from v07t_".$per." where (fec='$fec') and (gru='$gra') and (hor='$h') and (cod_asi!='0')");
						if ($obj_bd2->numregistros == 0){
							//la hora está vacía
							$obj_bd2->bd_consultar("Select * from v33t where (gru='$gra') and (dia='$dia') and (cod_asi='$cod_asi')");
							if ($obj_bd2->numregistros == 0){
								$texto.="<option value='$h'";if($hor_fin==$h){$texto.=" selected";}$texto.=">$h</option>";
							}else{
								$obj_bd2->bd_consultar("Select * from v33t where (gru='$gra') and (dia='$dia') and (hor='$h') and (cod_asi='$cod_asi')");
								if ($obj_bd2->numregistros > 0){
									$texto.="<option value='$h'";if($hor_fin==$h){$texto.=" selected";}$texto.=">$h</option>";
								}
							}
						}else{
							//hay un llamado a lista
							$registro2 = $obj_bd2->bd_extraer();		  
							$asi=$registro2["cod_asi"];
							if($asi==$cod_asi){
								$texto.="<option value='$h' selected>$h</option>";
							}else{
								
								$obj_bd3->bd_consultar("Select * from m05t where (cod='$asi')");
								if ($obj_bd3->numregistros > 0){
									$registro3 = $obj_bd3->bd_extraer();		  
									$cod_are=$registro3["cod_are"];
								}
								if($cod_are_sel==$cod_are){
									//la asignatura es del área
									$obj_bd2->bd_consultar("Select * from v33t where (gru='$gra') and (dia='$dia') and (hor='$h') and (cod_asi='$cod_asi')");
									if ($obj_bd2->numregistros > 0){
										$texto.="<option value='$h' selected>$h</option>";
									}else{
										$habi=1;
									}
								}else{
									$habi=1;
								}
							}
						}
					}else{
						//hay una asignatura registrada
						$registro2 = $obj_bd2->bd_extraer();		  
						$asi=$registro2["cod_asi"];
						if($asi==$cod_asi){
							$texto.="<option value='$h' selected>$h</option>";
						}else{
							$obj_bd3->bd_consultar("Select * from m05t where (cod='$asi')");
							if ($obj_bd3->numregistros > 0){
								$registro3 = $obj_bd3->bd_extraer();		  
								$cod_are=$registro3["cod_are"];
							}
							if($cod_are_sel==$cod_are){
								//la asignatura es del área
								$obj_bd2->bd_consultar("Select * from v33t where (gru='$gra') and (dia='$dia') and (hor='$h') and (cod_asi='$cod_asi')");
								if ($obj_bd2->numregistros > 0){
									$texto.="<option value='$h' selected>$h</option>";
								}else{
									$habi=1;
								}
							}else{
								$habi=1;
							}
						}
					}
					$h+=1;
				}
			}
			$texto.="			</select>
							</li>
							";
			if($cod_asi!="0"){					
				$tem='Sin planeación';
				$act='Sin planeación';
				$otr=0;
				$reg_aca=false;
				$reg_sol_asi=false;
				$obj_bd2->bd_consultar("Select * from v06t_".$per." where (fec='$fec') and (gru='$gra') and (hor='$hor') and (cod_asi='$cod_asi')");
				if ($obj_bd2->numregistros > 0){	
					$reg_aca=true;	
					$registro2 = $obj_bd2->bd_extraer();		  
					$asi=$registro2["cod_asi"];
					$cod_ind=$registro2['tem'];
					$act=stripslashes($registro2["act"]);
					$otr=$registro2["otr"];
				}else{
					$obj_bd2->bd_consultar("Select * from v02t where (fec<='$fec') and (cod_asi='$cod_asi') and (gru='$gra') and (per='$per') order by per DESC, fec DESC");
					if ($obj_bd2->numregistros > 0){				
						$registro2 = $obj_bd2->bd_extraer();		  
						$cod_ind=$registro2['tem'];
						$act=stripslashes($registro2["act"]);
					}else{
						if($_SESSION['pla_fec']==""){
							$reg_sol_asi=true;
							$reg_aca=true;
						}
					}
				}
				if(!$reg_sol_asi){
					$texto.="		<li>
										<label for='txttem'>Indicador de Desempeño:</label>";
					$obj_bd3->bd_consultar("SELECT cod, ind_des FROM v38t WHERE (p".$per."='1') and (cod_asi='$cod_asi') and (niv='$val_niv') ORDER BY cod");
					if ($obj_bd3->numregistros > 0)
					{
						$texto.="
										<select id='txttem' name='txttem' title='Indicador de Desempeño' ";if($otr=='0'){$texto.="disabled='true'";}$texto.=" style='width:67%'>
											<option value=''>Seleccione un indicador ...</option>";
						$j=1;
						while ($j<=$obj_bd3->numregistros)
						{	
							$registro3 = $obj_bd3->bd_extraer();
							$cod=$registro3['cod'];
							$ind_des=$registro3['ind_des'];
							$texto.="		<option value='".($cod)."' title='".$ind_des."' ";if($registro3['cod']==$cod_ind){$texto.="selected";}$texto.=">$ind_des</option>";
							$j++;
						}							
					}else{
						$texto.="		<select id='txttem' name='txttem' title='Indicador de Desempeño' style='width:100%' readonly>
											<option value=''>No hay Indicadores...</option>";
					}	
					$texto.="   		</select>
									</li>
									<li>
										<label for='txtact'>Actividad:</label>
										<textarea style='width: 67%;' cols='50' rows='4' id='txtact' name='txtact' required ";if($otr=='0'){$texto.="disabled";}$texto.=">$act</textarea>
									</li>";
					if($otr=='0'){
						$texto.="	<li>
										<label for='chkotr'>Cambiar Planeación</label>
										<input type='checkbox' name='chkotr' id='chkotr' value='1' onChange='activar_temas()'";if($otr=='1'){$texto.=" checked";} 	
										$texto.=" ><label for='chkotr' id='lblchkotr'><span></span></label>
									</li>";
					}
					$texto.="		<li><br></li>
										";
				}
			}
		}
		$texto.="			<li>
								<button type='button' class='bot_for' onclick='javascript:volver_ingresar_asistencia(&quot;$pag&quot;)'>Regresar</button>";
		if($hor!='0'){
			if(($cod_asi!="0")&&(!$reg_sol_asi)){
				$texto.="		<button type='button' class='bot_for' onclick='javascript:validar_guardar_academico(&quot;$pag2&quot;)'>Guardar</button>";
				$texto.="		<button type='button' class='bot_for' onclick='javascript:validar_eliminar_academico(&quot;$pag3&quot;)'>Eliminar</button>";
			}
		}
		if(($hor=='0')&&($_SESSION['env_cor_lleg_tar'])){
			$texto.="				<button type='button' class='bot_for' style='float: right;' onclick='javascript:enviar_correo_llegadas_tarde(&quot;$pag2&quot;)'><i class='fas fa-paper-plane'></i> Enviar Correo Inasistencia</button>";
		}
		$texto.="			</li>
						</ul>
					</form>
				</div>";
		if(($reg_aca==true)||($tipo=='1')||($coo=='1')||($hor==0)){
			$gru_foc=false;
			$sql="SELECT m49t.cod_gru_foc, m48t.des FROM (m49t INNER JOIN m48t ON m49t.cod_gru_foc=m48t.id) WHERE (m49t.gru='$gra') and (m49t.cod_asi='$cod_asi')";			
			$obj_bd3->bd_consultar($sql);
			if ($obj_bd3->numregistros > 0){
				$texto.="
				<div id='encabezado_lista'><h2>Asistencia de Estudiantes x Grupo Focal  => ";

				$texto.="<select name='cbogru_foc' id='cbogru_foc' onchange='validar_cambiar_grupo_focal(&quot;$pag4&quot;)'>";
				$gru_foc=true;
				$ig=0;
				while($ig<$obj_bd3->numregistros){
					$r3=$obj_bd3->bd_extraer();
					$cod_gf = $r3[0];
					$des_gf = $r3[1];
					$texto.="<option value='$cod_gf' ";if($gf==$cod_gf){$texto.="selected";}$texto.=">$des_gf</option>";
					if($gf==""){
						if($ig==0){
							$cod_gru_foc=$cod_gf;
						}
					}else{
						$cod_gru_foc=$gf;
					}
					$ig++;
				}
				$texto.="</select>";
			}else{
				$texto.="
				<div id='encabezado_lista'><h2>Asistencia de Estudiantes";
			}
			$texto.="
				</h2></div>";
			$texto.="
				<div id='listado'>
					<ul>
						<li style='width: 80%; display: inline-block;'>";
			if(!$gru_foc){
				$texto.="	<div id='col1' style='width:5%'><h4>N°</h4></div>
							<div id='col2' style='width:10%'><h4>Código</h4></div>
							<div id='col3' style='width:83%'><h4>Apellidos y Nombres</h4></div>";
			}else{
				$texto.="	<div id='col1' style='width:5%'><h4>N°</h4></div>
							<div id='col2' style='width:10%'><h4>Grupo</h4></div>
							<div id='col2' style='width:10%'><h4>Código</h4></div>
							<div id='col3' style='width:73%'><h4>Apellidos y Nombres</h4></div>";
			}
			$texto.="	</li>
						<li style='width: 17%; display: inline-block;'>
							<div id='col1' style='width: 97%'><h4>Justificación</h4></div>
						</li>
					</ul>
					<ul>
					";
			$obj_fun= new functions();
			$pag=$obj_fun->encrypt('academico_anotador_asistencia_guardar');

			$obj_bd = new data ();
			$obj_bd1 = new data ();
			$obj_bd2 = new data ();

			$obj_bd->bd_base($this->bdatos_pacad.$obj_bd->ano_act);

			if(!$gru_foc){
				$consulta="Select * from m10t where (gru='$gra') and (mat='1') and (can='') order by ape_est";
			}else{
				if($per>=$per_act){
					$consulta="SELECT m10t.cod_est, m10t.ape_est, m10t.nom_est, m10t.gru, m10t.fec_nac FROM (m10t INNER JOIN m52t_".$per." ON m10t.cod_est=m52t_".$per.".cod_est) WHERE (m52t_".$per.".cod_gru_foc='".$cod_gru_foc."') and (m10t.can='') and (m10t.mat='1') order by m10t.ape_est, m10t.nom_est";
				}else{
					$consulta="SELECT m10t.cod_est, m10t.ape_est, m10t.nom_est, m10t.gru, m10t.fec_nac FROM (m10t INNER JOIN m52t_".$per." ON m10t.cod_est=m52t_".$per.".cod_est) WHERE (m52t_".$per.".cod_gru_foc='".$cod_gru_foc."') and (m10t.mat='1') order by m10t.ape_est, m10t.nom_est";			
				}
			}
			$obj_bd->bd_consultar($consulta);
			if ($obj_bd->numregistros > 0){		
				$i=1;
				$llenar=0;
				$fondo=false;
				while ($i<=$obj_bd->numregistros){
					if($llenar==0){
						$color_fondo="#FFFFFF";
						$llenar=1;
					}else{
						$color_fondo="#A4FFD1";
						$llenar=0;
					}
					$registro = $obj_bd->bd_extraer();
					$gru=$registro["gru"];  
					$cod_est=$registro["cod_est"];
					$ape_est=$registro["ape_est"];
					$nom_est=$registro["nom_est"];
					$nombre=$ape_est." ".$nom_est;
					$fec_nac=date('m-d', strtotime($registro["fec_nac"]));
					$clase_cumple="style='visibility: hidden'";
					
					if($fec_hoy==$fec_nac){
						$clase_cumple="class='parpadea' title='Feliz Cumplea&ntilde;os' name='parpadeante'";
					}
					$tip="0";
					$mot="";
					$fec_has="";
					$obj_bd2->bd_consultar("Select * from v07t_".$per." where (fec='$fec') and (cod_est='$cod_est') and (hor='$hor')");
					if ($obj_bd2->numregistros > 0){		
					 	//$texto.="class='fila_sel'";
					 	$registro2=$obj_bd2->bd_extraer();
					 	$mot=$registro2['mot'];
					 	$tip=$registro2['tip'];
					 	$ausente="Ausente";
					 	$estilo_texto="text-decoration:line-through;";
					 	$estilo_ausente="visibility : visible;";					 	
					 	$obj_bd1->bd_consultar("Select * from v36t where ((fec_ini<='$fec') and (fec_fin>='$fec')) and (cod_est='$cod_est')");
						if ($obj_bd1->numregistros > 0){
							$registro1=$obj_bd1->bd_extraer();
					 		$fec_has=$registro1['fec_fin'];
						}
					}else{	
						$ausente="";
						$estilo_texto="";
						$estilo_ausente="visibility : hidden;";
					}
					$nom_fila="fila_".$cod_est;
					$texto.="<li onclick='validar_guardar_asistencia(&quot;$pag&quot;,&quot;$cod_est&quot;)' style='width:80%; display:inline-block;'>
								<input type='hidden' id='tip_".$cod_est."' name='tip_".$cod_est."' value='$tip'>
								<input type='hidden' id='mot_".$cod_est."' name='mot_".$cod_est."' value='$mot'>
								<input type='hidden' id='fec_has_".$cod_est."' name='fec_has_".$cod_est."' value='$fec_has'>
								<div id='$nom_fila'";if(!$fondo){$texto.="class='fila'";}else{$texto.="class='fila1'";}$texto.=">
									<div id='col1' style='width:5%; display:inline-block;'>$i</div>";
					if($gru_foc){
						$texto.="<div id='col1' style='width:10%; display:inline-block;'>$gru</div>";
					}
					$filename="img/fotos_".$_SESSION["ie"]."/miniaturas/".$cod_est.".JPG";
					if(!file_exists($filename)){
						$filename="img/fotos_".$_SESSION["ie"]."/miniaturas/".$cod_est.".jpg";
						if(!file_exists($filename)){
							$filename="img/fotos_".$_SESSION["ie"]."/miniaturas/".$cod_est.".jpeg";
						}
					}
					if(file_exists($filename)){
						$texto.="	<div id='col2_".$cod_est."' style='width:10%; display:inline-block;".$estilo_texto."'><a class='con_imagen'>$cod_est<img src='".$filename."?".filemtime($filename)."' alt='".$filename."?".filemtime($filename)."'></a></div>
									<div id='col3_".$cod_est."' style='width:40%; text-align:left; display:inline-block;".$estilo_texto."'><a class='con_imagen'>$nombre <img src='".$filename."?".filemtime($filename)."' alt='".$filename."?".filemtime($filename)."'></a></div>";
					}else{
						$texto.="	<div id='col2_".$cod_est."' style='width:10%; display:inline-block;".$estilo_texto."'>$cod_est</div>
									<div id='col3_".$cod_est."' style='width:40%; text-align:left; display:inline-block;".$estilo_texto."'>$nombre</div>";
					}
					if(!$gru_foc){
						$texto.="
						  			<div id='col4' style='width:40%; text-align:center; display:inline-block;'><img ".$clase_cumple." src='img/cumple.png' width='140' height='20' ></div>";
					}else{
						$texto.="
						  			<div id='col4' style='width:30%; text-align:center; display:inline-block;'><img ".$clase_cumple." src='img/cumple.png' width='140' height='20' ></div>";
					}	
					$texto.="	</div>
							</li>
							<li style='width:15%; display:inline-block; color: #000000; text-align: left;'>
								<div id='col5_".$cod_est."' style='width:40%; display:inline-block;'>$ausente</div>";
					if(($tipo=='1')||($hor=='0')||($_SESSION['dig_jus']=='1')){
						$texto.="<div id='col6_".$cod_est."' style='width:10%; display:inline-block;".$estilo_ausente."'><a href='#' onclick='mostrar_contenedor_jus_aus(&quot;$cod_est&quot;,&quot;$nombre&quot;)'><img src='img/autoriza.png' width='15' height='15' title='Justificar Ausencia'></a></div>
								<div id='col7_".$cod_est."' style='width:10%;";if($tip!="0"){$texto.=" display:inline-block;";}else{$texto.=" display:none;";}$texto.="'><img src='img/chulito.png' width='15' height='15' title='Ausencia Justificada'></div>";
					}
					$texto.="</li>";
					$i=$i+1;
					$fondo=!$fondo;
				}
				$i=$i-1;
			}
			$texto.="
				</ul>
			</div>
			<input name='txtcan' type='hidden' value='$i'/>";
		}
		return $texto;
	}
	
	function academico_anotador_ingresar_guardar()
	{
		@session_start();
		$cedula=$_SESSION['ced_pro'];
		
		$gra=$_REQUEST['g'];
		$gf=$_REQUEST['gf'];
		$ree=$_REQUEST['r'];
		if($ree=='true')
		{
			$reem='1';	
		}
		else
		{
			$reem='0';	
		}
		$fec=$_REQUEST['f'];
		$dia = date("w",strtotime($fec));

		$per_act=$this->buscar_periodo($fec);
		$per=$this->buscar_periodo($fec);
		$cod_asi=$_REQUEST['a'];		
		$hor=$_REQUEST['h'];
		$hor_fin=$_REQUEST['hf'];
		$tem=addslashes($_REQUEST['t']);		
		$act=addslashes($_REQUEST['ac']);
		$otr=$_REQUEST['o'];
		
		date_default_timezone_set("America/Bogota");
		$hor_mov=date('H:i', time());
		$fec_mov=date('Y-m-d', time());
		
		$obj_bd2 = new data ();
		$mat_gru=array();
		$gru_foc=false;
		$sql="SELECT * FROM m49t WHERE (gru='$gra') and (cod_asi='$cod_asi') order by gru";
		$obj_bd2->bd_consultar($sql);
		if ($obj_bd2->numregistros == 0){
			$mat_gru[]=$gra;
		}else{
			$r=$obj_bd2->bd_extraer();
			$cod_gru_foc=$r['cod_gru_foc'];
			$sql="SELECT * FROM m49t WHERE (cod_gru_foc='$cod_gru_foc') order by gru";
			$obj_bd2->bd_consultar($sql);
			if ($obj_bd2->numregistros > 0){
				$i=0;
				while($i<$obj_bd2->numregistros){
					$r=$obj_bd2->bd_extraer();
					$mat_gru[]=$r['gru'];
					$i++;
				}
			}
		}
		$log = "[".$fec_mov.", ".$hor_mov."] Se comienza a guardar"."\n\n";
		file_put_contents('log_guardar_anotador.log', $log,FILE_APPEND);
		foreach ($mat_gru as $gru) {
			for($i=$hor;$i<=$hor_fin;$i++)
			{
				$obj_bd2->bd_consultar("Select * from v33t where (gru='$gru') and (dia='$dia') and (hor='$i') and (cod_asi='$cod_asi')","no");
				if ($obj_bd2->numregistros > 0){
					$condicion="(gru='$gru') and (fec='$fec') and (hor='$i') and (cod_asi='$cod_asi')";
					$obj_bd2->bd_eliminar_cond('v06t_'.$per,$condicion,"no");
					
					$campos="fec, hor, ced_pro, gru, cod_asi, per, tem, act, otr, fec_mov, hor_mov, ree";
					$valores="'$fec', '$i', '$cedula', '$gru', '$cod_asi', '$per', '$tem', '$act', '$otr', '$fec_mov', '$hor_mov', '$reem'";
					$obj_bd2->bd_insertar('v06t_'.$per,$campos,$valores,"no");
				}else{
					$sql="SELECT niv FROM m03t WHERE (gru='$gru')";
					$obj_bd2->bd_consultar($sql);
					if ($obj_bd2->numregistros > 0){
						$r_m03t=$obj_bd2->bd_extraer();
						$nivel = $r_m03t['niv'];
						if($nivel<=0){
							$condicion="(gru='$gru') and (fec='$fec') and (hor='$i') and (cod_asi='$cod_asi')";
							$obj_bd2->bd_eliminar_cond('v06t_'.$per,$condicion,"no");
							
							$campos="fec, hor, ced_pro, gru, cod_asi, per, tem, act, otr, fec_mov, hor_mov, ree";
							$valores="'$fec', '$i', '$cedula', '$gru', '$cod_asi', '$per', '$tem', '$act', '$otr', '$fec_mov', '$hor_mov', '$reem'";
							$obj_bd2->bd_insertar('v06t_'.$per,$campos,$valores,"no");
							
						}
					}
				}
			}
		}
		$obj_bd2->bd_desconectar();

		$obj_fun= new functions();
		$pag2=$obj_fun->encrypt('academico_anotador_ingresar2');
		$texto="<script>window.location='page.php?p=$pag2&f=$fec&g=$gra&h=$hor&hf=$hor_fin&per=$per&a=$cod_asi&gf=$gf' </script>";

		return $texto;
		
	}
	
	function academico_anotador_ingresar_eliminar()
	{
		@session_start();
		$cedula=$_SESSION['ced_pro'];
		
		$per_act=$this->buscar_periodo();
		$per=$_REQUEST['per'];
		$gra=$_REQUEST['g'];
		$fec=$_REQUEST['f'];
		$cod_asi=$_REQUEST['a'];		
		$hor=$_REQUEST['h'];
		
		date_default_timezone_set("America/Bogota");
		$hor_mov=date('H:i', time());
		$fec_mov=date('Y-m-d', time());
		
		$obj_bd2 = new data ();
		$condicion="(gru='$gra') and (fec='$fec') and (hor='$hor') and (cod_asi='$cod_asi')";
		$obj_bd2->bd_eliminar_cond('v06t_'.$per,$condicion);

		$obj_bd = new data ();
		$condicion="(gru='$gra') and (fec='$fec') and (hor='$hor') and (cod_asi='$cod_asi')";
		$obj_bd->bd_eliminar_cond('v07t_'.$per,$condicion);
		
		$obj_fun= new functions();
		$pag2=$obj_fun->encrypt('academico_anotador_ingresar');
		$texto="<script>window.location='page.php?p=$pag2&f=$fec&g=$gra&h=$hor&per=$per&a=$cod_asi' </script>";

		return $texto;
	}
	
	function academico_anotador_asistencia_guardar()
	{
		@session_start();
		$cedula=$_SESSION['ced_pro'];
		
		$per_act=$this->buscar_periodo();
		$per=$_REQUEST['per'];
		$gra=$_REQUEST['g'];
		$fec=$_REQUEST['f'];
		$dia = date("w",strtotime($fec));
		$cod_est=$_REQUEST['e'];		
		$cod_asi=$_REQUEST['a'];		
		$hor=$_REQUEST['h'];		
		$hor_fin=$_REQUEST['hf'];
		
		date_default_timezone_set("America/Bogota");
		$hor_mov=date('H:i', time());
		$fec_mov=date('Y-m-d', time());

		$obj_bd = new data ();
		$obj_bd2 = new data ();

		for($i=$hor;$i<=$hor_fin;$i++)
		{
			if($i==0){
				$obj_bd2->bd_consultar ("select * from v07t_".$per." where (cod_est='$cod_est') and (fec='$fec') and (hor='$i')");
				if ($obj_bd2->numregistros > 0)
				{		
					$condicion="(cod_est='$cod_est') and (fec='$fec') and (hor='$i')";
					$obj_bd->bd_eliminar_cond('v07t_'.$per,$condicion);
				}
				else
				{
					$campos="fec, hor, ced_pro, cod_est, gru, cod_asi, per, fec_mov, hor_mov";
					$valores="'$fec', '$i', '$cedula', '$cod_est', '$gra', '$cod_asi', '$per', '$fec_mov', '$hor_mov'";
					$obj_bd->bd_insertar('v07t_'.$per,$campos,$valores);
				}
			}else{
				$obj_bd2->bd_consultar("Select * from v33t where (gru='$gra') and (dia='$dia') and (hor='$i') and (cod_asi='$cod_asi')","no");
				if ($obj_bd2->numregistros > 0){
					$obj_bd2->bd_consultar ("select * from v07t_".$per." where (cod_est='$cod_est') and (fec='$fec') and (hor='$i')");
					if ($obj_bd2->numregistros > 0)
					{		
						$condicion="(cod_est='$cod_est') and (fec='$fec') and (hor='$i')";
						$obj_bd->bd_eliminar_cond('v07t_'.$per,$condicion);
					}
					else
					{
						$campos="fec, hor, ced_pro, cod_est, gru, cod_asi, per, fec_mov, hor_mov";
						$valores="'$fec', '$i', '$cedula', '$cod_est', '$gra', '$cod_asi', '$per', '$fec_mov', '$hor_mov'";
						$obj_bd->bd_insertar('v07t_'.$per,$campos,$valores);
					}
				}
			}
		}
	}

	function academico_anotador_asistencia_guardar_justificacion()
	{
		@session_start();
		$cedula=$_SESSION['ced_pro'];
		
		$var_cp=explode(";", $_POST['campo']);
		$per=$var_cp[0];
		$fec=$var_cp[1];
		$dia=date("w",strtotime($fec));
		$cod_est=$var_cp[2];
		$hor=$var_cp[3];
		$hor_fin=$var_cp[4];
		$mot=$var_cp[5];
		$tip=$var_cp[6];
		$fec_has=$var_cp[7];
		$gru=$var_cp[8];
		$asi=$var_cp[9];	
		
		date_default_timezone_set("America/Bogota");
		$hor_mov=date('H:i', time());
		$fec_mov=date('Y-m-d', time());

		$nivel="";
		$obj_bd = new data ();
		$obj_bd->bd_consultar ("select niv from m03t where (gru='$gru')");
		if ($obj_bd->numregistros > 0)
		{
			$reg_m03t = $obj_bd->bd_extraer();
			$nivel = $reg_m03t['niv'];
		}

		$obj_bd2 = new data ();
		if($hor>0){
			for($i=$hor;$i<=$hor_fin;$i++){
				$obj_bd2->bd_consultar ("select * from v07t_".$per." where (cod_est='$cod_est') and (fec='$fec') and (hor='$i')");
				if ($obj_bd2->numregistros > 0)
				{		
					$condicion="(cod_est='$cod_est') and (fec='$fec') and (hor='$i')";
					$valores="mot='$mot', tip='$tip'";
					$obj_bd->bd_modificar_cond('v07t_'.$per,$valores,$condicion);
				}
			}
		}else{
			if($nivel<=0){
				$max_hor = $_SESSION['num_hor_lun_pre'];
			}else{
				if($nivel<=5){
					$max_hor = $_SESSION['num_hor_lun_pri'];
				}else{
					$max_hor = $_SESSION['num_hor_lun'];
				}	
			}
			for($i=0;$i<=$max_hor;$i++){
				$obj_bd2->bd_consultar ("select * from v07t_".$per." where (cod_est='$cod_est') and (fec='$fec') and (hor='$i')");
				if ($obj_bd2->numregistros > 0)
				{		
					$condicion="(cod_est='$cod_est') and (fec='$fec') and (hor='$i')";
					$valores="mot='$mot', tip='$tip'";
					$obj_bd->bd_modificar_cond('v07t_'.$per,$valores,$condicion);
				}else{
					//Buscamos en el horario, qué asignatura tienen a esa hora en ese grupo y ese día
					if($i>0){
						$obj_bd2->bd_consultar ("select * from v33t where (gru='$gru') and (dia='$dia') and (hor='$i')");
						if ($obj_bd2->numregistros > 0)
						{
							$registro2 = $obj_bd2->bd_extraer();
							$asi = $registro2['cod_asi'];
						}
					}
					$campos="fec, hor, ced_pro, cod_est, gru, cod_asi, per, fec_mov, hor_mov, mot, tip";
					$valores="'$fec', '$i', '$cedula', '$cod_est', '$gru', '$asi', '$per', '$fec_mov', '$hor_mov', '$mot', '$tip'";
					$obj_bd->bd_insertar('v07t_'.$per,$campos,$valores);
				}
			}
		}
		if($fec_has!=""){
			if($fec!=$fec_has){
				$obj_bd2->bd_consultar ("select * from v36t where (cod_est='$cod_est') and (fec_fin>'$fec') order by fec_ini DESC");
				if ($obj_bd2->numregistros > 0)
				{
					$registro2 = $obj_bd2->bd_extraer();
					$id=$registro2['id'];
					$fec_ini=$registro2['fec_ini'];
					$fec_fin=$registro2['fec_fin'];

					if($fec_ini==$fec){
						$condicion="(id='$id')";
						$valores="fec_ini='$fec', fec_fin='$fec_has', mot='$mot', tip='$tip'";
						$obj_bd->bd_modificar_cond('v36t',$valores,$condicion);

						$fec_jus=$fec;
						while($fec_jus<=$fec_fin){
							$per_jus = $this->buscar_periodo($fec_jus);
							$obj_bd2->bd_consultar ("select * from v07t_".$per_jus." where (cod_est='$cod_est') and (fec='$fec_jus') and (hor='0')");
							if ($obj_bd2->numregistros > 0)
							{		
								$condicion="(cod_est='$cod_est') and (fec='$fec_jus') and (hor='0') and (per_con='1')";
								$obj_bd->bd_eliminar_cond('v07t_'.$per_jus,$condicion);
							}
							$fec_jus=date("Y-m-d",strtotime($fec_jus." +1 days"));
						}
					}else{
						if($fec_ini>$fec){
							if($fec_fin<=$fec_has){
								$condicion="(id='$id')";
								$valores="fec_ini='$fec', fec_fin='$fec_has', mot='$mot', tip='$tip'";
								$obj_bd->bd_modificar_cond('v36t',$valores,$condicion);
							}else{
								$fec_ini=date("Y-m-d",strtotime($fec_has." +1 days"));
								$condicion="(id='$id')";
								$valores="fec_ini='$fec_ini', fec_fin='$fec_fin'";
								$obj_bd->bd_modificar_cond('v36t',$valores,$condicion);

								$campos="cod_est, fec_ini, fec_fin, tip, mot, usu, fec_mov, hor_mov";
								$valores="'$cod_est','$fec','$fec_has','$tip','$mot','$cedula','$fec_mov','$hor_mov'";
								$obj_bd->bd_insertar("v36t",$campos,$valores);
							}
						}else{
							$fec_ant=date("Y-m-d",strtotime($fec." -1 days"));

							$condicion="(id='$id')";
							$valores="fec_fin='$fec_ant'";
							$obj_bd->bd_modificar_cond('v36t',$valores,$condicion);

							$campos="cod_est, fec_ini, fec_fin, tip, mot, usu, fec_mov, hor_mov";
							$valores="'$cod_est','$fec','$fec_has','$tip','$mot','$cedula','$fec_mov','$hor_mov'";
							$obj_bd->bd_insertar("v36t",$campos,$valores);

							$fec_jus=date("Y-m-d",strtotime($fec_has." +1 days"));
							while($fec_jus<=$fec_fin){
								$per_jus = $this->buscar_periodo($fec_jus);
								$obj_bd2->bd_consultar ("select * from v07t_".$per_jus." where (cod_est='$cod_est') and (fec='$fec_jus') and (hor='0')");
								if ($obj_bd2->numregistros > 0)
								{		
									$condicion="(cod_est='$cod_est') and (fec='$fec_jus') and (hor='0') and (per_con='1')";
									$obj_bd->bd_eliminar_cond('v07t_'.$per_jus,$condicion);
								}
								$fec_jus=date("Y-m-d",strtotime($fec_jus." +1 days"));
							}
						}
					}
				}else{
					$campos="cod_est, fec_ini, fec_fin, tip, mot, usu, fec_mov, hor_mov";
					$valores="'$cod_est','$fec','$fec_has','$tip','$mot','$cedula','$fec_mov','$hor_mov'";
					$obj_bd->bd_insertar("v36t",$campos,$valores);
				}
				$fec_jus=$fec;
				while($fec_jus<=$fec_has){
					$per_jus = $this->buscar_periodo($fec_jus);
					$obj_bd2->bd_consultar ("select * from v07t_".$per_jus." where (cod_est='$cod_est') and (fec='$fec_jus') and (hor='0')");
					if ($obj_bd2->numregistros > 0)
					{		
						$condicion="(cod_est='$cod_est') and (fec='$fec_jus') and (hor='0')";
						$valores="mot='$mot', tip='$tip'";
						$obj_bd->bd_modificar_cond('v07t_'.$per_jus,$valores,$condicion);
					}else{
						$campos="fec, hor, ced_pro, cod_est, gru, cod_asi, per, fec_mov, hor_mov, tip, mot, per_con";
						$valores="'$fec_jus', '0', '$cedula', '$cod_est', '$gru', '$asi', '$per_jus', '$fec_mov', '$hor_mov', '$tip', '$mot', '1'";
						$obj_bd->bd_insertar('v07t_'.$per_jus,$campos,$valores);
					}
					$fec_jus=date("Y-m-d",strtotime($fec_jus." +1 days"));
				}
			}			
		}
	}

	function academico_anotador_asistencia_eliminar_justificacion()
	{
		@session_start();
		$cedula=$_SESSION['ced_pro'];
		
		$var_cp=explode(";", $_POST['campo']);
		$per=$var_cp[0];
		$fec=$var_cp[1];
		$cod_est=$var_cp[2];
		$hor=$var_cp[3];
		$hor_fin=$var_cp[4];
		$fec_has=$var_cp[5];
		
		date_default_timezone_set("America/Bogota");
		$hor_mov=date('H:i', time());
		$fec_mov=date('Y-m-d', time());

		$obj_bd2 = new data ();
		for($i=$hor;$i<=$hor_fin;$i++){
			$obj_bd2->bd_consultar ("select * from v07t_".$per." where (cod_est='$cod_est') and (fec='$fec') and (hor='$i')");
			if ($obj_bd2->numregistros > 0)
			{		
				$obj_bd = new data ();
				$condicion="(cod_est='$cod_est') and (fec='$fec') and (hor='$i')";
				$valores="mot='', tip='0'";
				$obj_bd->bd_modificar_cond('v07t_'.$per,$valores,$condicion);
			}
		}

		if($fec_has!=""){
			$obj_bd2->bd_consultar ("select * from v36t where (cod_est='$cod_est') and (fec_fin='$fec_has') order by fec_ini DESC");
			if ($obj_bd2->numregistros > 0)
			{
				$registro2 = $obj_bd2->bd_extraer();
				$id=$registro2['id'];
				$fec_ini=$registro2['fec_ini'];
				$fec_fin=$registro2['fec_fin'];
				if($fec_ini==$fec){
					$fec_jus=date("Y-m-d",strtotime($fec_ini." +1 days"));
					while($fec_jus<=$fec_fin){
						$per_jus = $this->buscar_periodo($fec_jus);
						$obj_bd2->bd_consultar ("select * from v07t_".$per_jus." where (cod_est='$cod_est') and (fec='$fec_jus') and (hor='0')");
						if ($obj_bd2->numregistros > 0)
						{		
							$condicion="(cod_est='$cod_est') and (fec='$fec_jus') and (hor='0') and (per_con='1')";
							$obj_bd->bd_eliminar_cond('v07t_'.$per_jus,$condicion);
						}
						$fec_jus=date("Y-m-d",strtotime($fec_jus." +1 days"));
					}
					$campos="cod_est, fec_ini, fec_fin, tip, mot, usu, fec_mov, hor_mov, usu_eli, fec_eli, hor_eli";
					$valores="'{$registro2['cod_est']}','{$registro2['fec_ini']}','{$registro2['fec_fin']}','{$registro2['tip']}','{$registro2['mot']}','{$registro2['usu']}','{$registro2['fec_mov']}','{$registro2['hor_mov']}','$cedula','$fec_mov','$hor_mov'";
					$obj_bd->bd_insertar("v36t_eli",$campos,$valores);

					$condicion="(id='$id')";
					$obj_bd->bd_eliminar_cond('v36t',$condicion);
				}else{
					$fec_jus=$fec;
					while($fec_jus<=$fec_fin){
						$per_jus = $this->buscar_periodo($fec_jus);
						$obj_bd2->bd_consultar ("select * from v07t_".$per_jus." where (cod_est='$cod_est') and (fec='$fec_jus') and (hor='0')");
						if ($obj_bd2->numregistros > 0)
						{
							$condicion="(cod_est='$cod_est') and (fec='$fec_jus') and (hor='0') and (per_con='1')";
							$obj_bd->bd_eliminar_cond('v07t_'.$per_jus,$condicion);
						}
						$fec_jus=date("Y-m-d",strtotime($fec_jus." +1 days"));
					}

					$fec_ant=date("Y-m-d",strtotime($fec." -1 days"));

					$condicion="(id='$id')";
					$valores="fec_fin='$fec_ant'";
					$obj_bd->bd_modificar_cond('v36t',$valores,$condicion);
				}
			}
		}

	}

	function academico_anotador_vs_horario($portal){
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec_act=date('Y-m-d', time());
		

		@session_start();
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];

    	$obj_fun= new functions();
		if(isset($_REQUEST["cp"])){
			$var_cp=explode(";",$_REQUEST["cp"]);
			$gru=$var_cp[0];
			$tip_hor=$var_cp[1];
			$fec_act=$var_cp[2];
		}else{
			if(isset($_REQUEST['g'])){
				$gru=$_REQUEST['g'];
			}
			$tip_hor='1';
		}
		$dia_sem=date('w',strtotime($fec_act));
		
		$cp=$gru.";";

		$per=1;

		$obj_bd = new data ();
		$obj_bd->bd_consultar("Select * from m01t");
		if($obj_bd->numregistros!=0)
		{
			$registro = $obj_bd->bd_extraer();
			$fin_1=date("Y-m-d",strtotime($obj_fun->decrypt($registro["fin_1"])));
			$fin_2=date("Y-m-d",strtotime($obj_fun->decrypt($registro["fin_2"])));
			$fin_3=date("Y-m-d",strtotime($obj_fun->decrypt($registro["fin_3"])));
			$fin_4=date("Y-m-d",strtotime($obj_fun->decrypt($registro["fin_4"])));
			
			if($fec_act<=$fin_1){
				$per=1;
			}else{
				if($fec_act<=$fin_2){
					$per=2;
				}else{
					if($fec_act<=$fin_3){
						$per=3;
					}else{
						$per=4;
					}
				}
			}
		}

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
		
		$pag_act=$obj_fun->encrypt($portal.'_anotador_vs_horario');

		if($dia_sem==0){
			$dia_sem=1;
			$fec_act=date('Y-m-d',strtotime("$fec_act +1 days"));
		}else{
			if($dia_sem>1){
				$fec_act=date('Y-m-d',strtotime("$fec_act -".($dia_sem-1)." days"));
				$dia_sem=1;
			}
		}
			
		$mat_dia=array('Lunes','Martes','Miércoles','Jueves','viernes');
		$mat_fec="";
		$mat_fec=array();
		for($i=0;$i<=4;$i++){
			$mat_fec[]=date('Y-m-d',strtotime("$fec_act +".$i." days"));
		}
		$texto = "
		<div id='encabezado_calendario' style='text-align: left;'>
			<h2 style='width: 100%';>
				<div style='display: inline-block; width: 30%; text-align: left;'>
					Horario Vs Anotador $ano
				</div>
				<div style='display: inline-block; width: 20%;'>Semana <input type='date' id='txtfec_hor' name='txtfec_hor' value='$fec_act' onChange='cambiar_horario(&quot;$pag_act&quot;)'></div>
				<div style='display: inline-block; width: 20%;'>Grupo ";
		if($tip=="1"){
			switch ($sec){
				case 0:
					if($ano<2018){
						$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='2') order by niv, gru");
					}else{
						$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='5') order by niv, gru");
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
					if($ano<2018){
						$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='6') and (niv<='8') order by niv, gru");
					}else{
						$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");
					}
					break;
				case 3:
					$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='9') and (niv<='11') order by niv, gru");
					break;
			}
			if ($obj_bd->numregistros > 0){
				$texto.="<select name='cbogrupos' id='cbogrupos' onChange='cambiar_horario(&quot;$pag_act&quot;)'>
						  <option value='0'>Seleccione un grupo...</option>";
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
			$obj_bd->bd_consultar("SELECT v01t.gru, m03t.niv FROM v01t INNER JOIN m03t ON v01t.gru=m03t.gru WHERE (v01t.ced_pro='$ced') and (est='1') GROUP BY v01t.gru, m03t.niv order by m03t.niv, v01t.gru");
			if ($obj_bd->numregistros > 0){		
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
		}else{
			if($coo=="1"){
				$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");
			}else{
				$obj_bd->bd_consultar("SELECT v01t.gru, m03t.niv FROM v01t INNER JOIN m03t ON v01t.gru=m03t.gru WHERE (v01t.ced_pro='$ced') and (est='1') GROUP BY v01t.gru, m03t.niv order by m03t.niv, v01t.gru");
			}
			if ($obj_bd->numregistros > 0){		
				$texto.="<select name='cbogrupos' id='cbogrupos' onChange='cambiar_horario(&quot;$pag_act&quot;)'>";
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
				$texto.= "<option value='0'>No hay grupos...</option>";
			}
		}
		$texto.="</select>
			 </div>
			 <div style='display: inline-block; width: 15%;'>
			 	<input type='radio' name='opttip' id='opttip1' value='1' ";if($tip_hor!='2'){$texto.=" checked";}$texto.=" onclick='cambiar_horario(&quot;$pag_act&quot;)'>Maestro
			 </div>
			 <div style='display: inline-block; width: 10%;'>
			 	<input type='radio' name='opttip' id='opttip2' value='2' ";if($tip_hor=='2'){$texto.=" checked";}$texto.=" onclick='cambiar_horario(&quot;$pag_act&quot;)'>Grupo
			 </div>";
		
		$texto.="
			</h2>
		</div>
		<input name='txtced' type='hidden' value='$ced'/>
		<input name='txthoy' type='hidden' value='$fec'/>
		<input name='txtgru' type='hidden' value='$gru'/>
		<input name='txtasi' type='hidden' value='$asi'/>
		<input name='txtpag_act' id='txtpag_act' type='hidden' value='$pag_act'/>
		<div id='horario'>
			<ul id='titulos_horario'>";
			$texto .= "<li style='width: 5%;'>N°<br>*</li>";
			for($i=0;$i<count($mat_dia);$i++) {
				$texto .= "<li>{$mat_dia[$i]}<br>".date('d-m-Y',strtotime($mat_fec[$i]))."</li>";
			}
		$texto .= "
			</ul>";
			
			$j=1;
			$mat_gru=explode("-",$gru);
			$nivel=$mat_gru[0];
			$val_niv=0;

			$obj_bd2 = new data();
			$obj_bd2->bd_base_gen();
			$obj_bd2->bd_consultar("SELECT val from m27t where (niv='$nivel')");
			if ($obj_bd2->numregistros > 0){
				$registro2 = $obj_bd2->bd_extraer();
				$val_niv=$registro2['val'];
			}
			$tot_hor=0;
			if($val_niv<=0){
				$tot_hor=$_SESSION['num_hor_lun_pre'];
			}else{
				if($val_niv<=5){
					$tot_hor=$_SESSION['num_hor_lun_pri'];
				}else{
					$tot_hor=$_SESSION['num_hor_lun'];
				}	
			}
			while($j<=$tot_hor){
				$texto.="<ul id='horas_horario'>";
				$clase="hora_desactivado";
				$texto.="	<li class='$clase' style='width: 5%;'>$j</li>";
				for($i=1;$i<=5;$i++){
					$clase="hora_normal";
					$ced_mae="";
					$des_asi="";
					
					if($tip_hor=='2'){  //horario grupo
						$obj_bd->bd_consultar("SELECT * FROM v33t WHERE (gru='$gru') and (dia='$i') and (hor='$j')");
						if ($obj_bd->numregistros > 0){
							$k=0;
							$des_asi="";
							while($k<$obj_bd->numregistros){
								$registro = $obj_bd->bd_extraer();
								$gru2=$registro['gru'];		  
								$cod_are=$registro['cod_are'];
								$cod_asi=$registro['cod_asi'];
								$ced_mae=$registro['ced_mae'];
								$obj_bd1->bd_consultar("SELECT * from m05t where (cod='$cod_asi')");
								if($obj_bd1->numregistros>0){
									$registro1 = $obj_bd1->bd_extraer();
									$des_asi.=$registro1['des']." - ";
								}
								$clase="hora_sin_registrar";
								$obj_bd1->bd_consultar("SELECT * from v06t_".$per." where (gru='$gru') and (cod_asi='$cod_asi') and (fec='".$mat_fec[$i-1]."') and (hor='$j')");
								if($obj_bd1->numregistros>0){
									$clase="hora_registrada";
								}
								if ($clase=="hora_registrada"){
									$des_asi.="<img src='../img/chulito2.png' width='20px' height='20px'>";
								}else{
									if ($clase=="hora_sin_registrar"){
										$des_asi.="<img src='../img/mal.png' width='10px' height='10px'>";
									}
								}
								$k++;
							}
							if($tip_hor!='2'){
								$des_asi.=$gru2;
							}
						}
						
					}else{  //horario maestro
						
						if($val_niv<=5){
							$obj_bd->bd_consultar("SELECT * FROM v33t WHERE (val_niv<='5') and (dia='$i') and (hor='$j')");
						}else{
							$obj_bd->bd_consultar("SELECT * FROM v33t WHERE ((val_niv>'5') and (val_niv<='11')) and (dia='$i') and (hor='$j')");
						}
						
						if ($obj_bd->numregistros > 0){
							$k=0;
							$des_asi="";
							
							while($k<$obj_bd->numregistros){
								$registro = $obj_bd->bd_extraer();
								$gru2=$registro['gru'];		  
								$cod_are=$registro['cod_are'];
								$cod_asi=$registro['cod_asi'];
								$ced_mae=$registro['ced_mae'];

								$obj_bd1->bd_consultar("SELECT * from v01t where ((ced_pro='$ced') and (cod_asi='$cod_asi') and (gru='$gru2') and (est='1'))");
								if($obj_bd1->numregistros>0){

									$obj_bd1->bd_consultar("SELECT * from m05t where (cod='$cod_asi')");
									if($obj_bd1->numregistros>0){
										$registro1 = $obj_bd1->bd_extraer();
										$des_asi.=$registro1['des']." - ".$gru2." - ";
									}
									$clase="hora_sin_registrar";
									$obj_bd1->bd_consultar("SELECT * from v06t_".$per." where (gru='$gru2') and (cod_asi='$cod_asi') and (fec='".$mat_fec[$i-1]."') and (hor='$j')");
									if($obj_bd1->numregistros>0){
										$clase="hora_registrada";
									}
									if ($clase=="hora_registrada"){
										$des_asi.="<img src='../img/chulito2.png' width='20px' height='20px'>";
									}else{
										if ($clase=="hora_sin_registrar"){
											$des_asi.="<img src='../img/mal.png' width='10px' height='10px'>";
										}
									}
								}
								$k++;
							}
						}
						
					}
					
					$texto.="<li id='".$gru."_".$i."_".$j."' class='$clase'>";
					$texto.=$des_asi;
					
					$texto.="</li>";
				}
				$texto.="
					</ul>";
				$j++;
			}

		$texto .= "
		</div>
		";

		return $texto;
	}

	function academico_matriculas(){
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_mat'];
		$obj_fun = new functions();
		$pag1=$obj_fun->encrypt('academico_matriculas_matricular');
		$pag2=$obj_fun->encrypt('academico_matriculas_listado');
		$pag3=$obj_fun->encrypt('academico_matriculas_documentos_enviados');
		$texto="<div id='encabezado'><h2>MATRÍCULAS $ano_mat</h2></div>";
		$texto.="<div id='formulario'>
						<ul>
							
							<li>
								<button type='button' class='bot_for' id='btn' onclick='abrir_enlace(&quot;$pag1&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-indent fa-fw'></i>Matricular</button>
							</li>
	   						<li><br></li>
	   						<li>
								<button type='button' class='bot_for' id='btn' onclick='abrir_enlace(&quot;$pag2&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Listado</button>
							</li><li><br></li>
							<li>
								<button type='button' class='bot_for' id='btn' onclick='abrir_enlace(&quot;$pag3&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Documentos Enviados</button>
							</li>
							<li><br></li>
						</ul>
			    </div>";

		return $texto;
	}

	function academico_matriculas_listado()
	{
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_mat'];
		
		$obj_fun= new functions();
		$texto.="<div id='encabezado_lista'><h2>Estudiantes Matriculados por el Usuario para el año $ano_mat</h2></div>";

		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd->bd_base($this->bdatos_pacad.$ano_mat);
		$obj_bd->bd_consultar("Select * from m10t where (mat='1') and (usu_mat='$usu') order by gru, ape_est, nom_est");
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:3%'><h4>N°</h4></div>
						 <div id='col2' style='width:7%'><h4>Grupo</h4></div>
						 <div id='col3' style='width:10%'><h4>Código</h4></div>
						 <div id='col4' style='width:35%'><h4>Apellidos</h4></div>
						 <div id='col5' style='width:30%'><h4>Nombre</h4></div>
						  <div id='col6' style='width:5%'><h4>Folio</h4></div>
						 <div id='col7' style='width:3%'><img src='img/eliminar.png' width='20' height='20' title='Señale un registro para Eliminar'></div>";
			$texto.="</li>";
			
			$pag1=$obj_fun->encrypt('academico_matriculas_listado_eliminar');
			
			$men='ELIMINAR';
			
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
				$cod_est=$registro["cod_est"];
				$codenc=$obj_fun->encrypt($cod_est);
				$gru=$registro["gru"];
				$ape1=$registro["ape_est"];
				$nom1=$registro["nom_est"];
				$fol_mat=$registro["fol_mat"];
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:3%'>{$i}</div>
							 <div id='col2' style='width:7%'>{$gru}</div>
							 <div id='col3' style='width:10%'>{$cod_est}</div>
							 <div id='col4' style='width:35%'>{$ape1}</div>
							 <div id='col5' style='width:30%'>{$nom1}</div>
							 <div id='col5' style='width:5%'>{$fol_mat}</div>
							 <div id='col6' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag1&quot;,&quot;$codenc&quot;)'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/eliminar.png' width='20' height='20' title='Eliminar registro'></a></div>";
				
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

	function academico_matriculas_listado_eliminar()
	{
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_mat'];

		$codenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$cod_est=$obj_fun->decrypt($codenc);

		$obj_bd = new data();
		$obj_bd->bd_base($this->bdatos_pacad.$ano_mat);
		$obj_bd->bd_consultar("Select * from m10t where (cod_est='$cod_est')");
		if ($obj_bd->numregistros > 0)
		{
			$condicion 	= "cod_est='$cod_est'";
			$valores	= "mat='', fec_mat='0000-00-00', usu_mat=''";
			$obj_bd->bd_modificar_cond("m10t",$valores,$condicion);

			$condicion 	= "cod_est='$cod_est'";
			$valores	= "obl='1', rec='0', ced_mae='', fec_rec='0000-00-00', hor_rec='00:00:00'";
			$obj_bd->bd_modificar_cond("v31t",$valores,$condicion);

			$texto='ELIMINACIÓN DE MATRÍCULA. \\n \\n La matrícula ha sido eliminada';
			$pag='academico_matriculas_listado';
			print "<script>alert('".$texto."')</script>";
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
		}
	}

	function academico_matriculas_documentos_enviados()
	{
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_lec=$_SESSION['ano_lec'];
		$ano_mat=$_SESSION['ano_mat'];
		
		$obj_fun= new functions();
		$texto.="<div id='encabezado_lista'><h2>Documentos enviados para matricula del año $ano_mat</h2></div>";

		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano_lec);

		$obj_bd2 = new data();
		$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano_lec);

		$obj_bd1 = new data();
		$obj_bd1->bd_base($obj_bd1->bdatos_pacad.$ano_mat);

		$sec="";
		$obj_bd->bd_consultar("Select * from v64t where (ced_pro='$usu')");
		if ($obj_bd->numregistros > 0){
			$registro = $obj_bd->bd_extraer();
			$sec = $registro['sec'];
			switch ($sec) {
				case '0':
					$sec = "where (niv<=0)";
					break;
				case '1':
					$sec = "where (niv<=5)";
					break;
				case '2':
					$sec = "where (niv>=1) and (niv<=5)";
					break;
				case '3':
					$sec = "where (niv>=6)";
					break;
				case '4':
					$sec = "where (niv>=1)";
					break;
				case '5':
					$sec = "";
					break;
			}
		}else{
			return;
		}		
		$obj_bd2->bd_consultar("Select * from m03t ".$sec." order by gru");
		if ($obj_bd2->numregistros > 0){
			$texto.="<li>
						 <div id='col1' style='width:3%'><h4>N°</h4></div>
						 <div id='col2' style='width:5%'><h4>Grupo</h4></div>
						 <div id='col3' style='width:10%'><h4>Código</h4></div>
						 <div id='col4' style='width:20%'><h4>Apellidos</h4></div>
						 <div id='col5' style='width:20%'><h4>Nombre</h4></div>
						 <div id='col6' style='width:25%'><h4>Estado</h4></div>
						 <div id='col7' style='width:10%'><h4>Matriculado</h4></div>
						 <div id='col8' style='width:3%'><img src='img/autoriza.png' width='20' height='20' title='Señale un registro para Ver Documentos'></div>";
			$texto.="</li>";
			
			$pag1=$obj_fun->encrypt('academico_matriculas_listado_documentos_ver');
			
			date_default_timezone_set("America/Bogota");
			$hor=date('H:i', time());
			$fec=date('Y-m-d', time());
			//$hor_mod_not=date("h:i",strtotime('+30 minute',strtotime($hor)));
			$j=1;
			while ($j<=$obj_bd2->numregistros)
			{
				$registro2 = $obj_bd2->bd_extraer();
				$gru=$registro2["gru"];

				$obj_bd->bd_consultar("Select * from m10t where (gru='$gru') and (can='') order by gru, ape_est, nom_est");
				if ($obj_bd->numregistros > 0)
				{
					$i=1;
					$fondo=false;
					$fila=0;
			        $tot_ti=1;
					while ($i<=$obj_bd->numregistros)
					{
						$registro = $obj_bd->bd_extraer();		  
						$cod_est=$registro["cod_est"];
						$codenc=$obj_fun->encrypt($cod_est);
						$ape1=$registro["ape_est"];
						$nom1=$registro["nom_est"];
						
						$clase_autorizado="id='icono_listado".$fila."_4' style='visibility : hidden;' class='ocultar' title='Pendiente por revisar'";
						$estado="";
						$obj_bd1->bd_consultar("Select * from m34t where (cod_est='$cod_est')");
						if ($obj_bd1->numregistros > 0){
							$estado="Revisados y Aprobados";
							$k=1;
							while ($k<=$obj_bd1->numregistros)
							{
								$registro1 = $obj_bd1->bd_extraer();
								$rec=$registro1["rec"];
								$fec_rec=$registro1["fec_rec"];
								$fec=$registro1["fec"];
								$hor_rec=$registro1["hor_rec"];
								$hor=$registro1["hor"];
								if($rec!="1"){
									$estado="Revisados y Rechazados";
									if($fec_rec<$fec){
										$estado="Pendiente por Revisar";
										$clase_autorizado="style='opacity:1; filter:alpha(opacity=100);' class='parpadea' name='parpadeante' title='Pendiente por revisar'";
										break;
									}else{
										if($fec_rec==$fec){
											if($hor_rec<$hor){
												$estado="Pendiente por Revisar";
												$clase_autorizado="style='opacity:1; filter:alpha(opacity=100);' class='parpadea' name='parpadeante' title='Pendiente por revisar'";
												break;
											}
										}
									}
								}
								$k++;
							}
						}
						$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
									 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
									 <div id='col1' style='width:3%'>{$i}</div>
									 <div id='col2' style='width:5%'>{$gru}</div>
									 <div id='col3' style='width:10%'>{$cod_est}</div>
									 <div id='col4' style='width:20%'>{$ape1}</div>
									 <div id='col5' style='width:20%'>{$nom1}</div>
									 <div id='col6' style='width:25%'>".$estado." <img ".$clase_autorizado." src='img/requerimientos.png' width='20' height='20'></div>
									 <div id='col7' style='width:10%'>";if($registro['mat']=='1'){$texto.="<img src='img/chulito.png' height='10px'>";}else{$texto.="<img src='img/mal.png' height='10px'>";}$texto.="</div>
									 <div id='col8' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag1&quot;,&quot;$codenc&quot;)'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/autoriza.png' width='20' height='20' title='Ver Documentos'></a></div>";
						
						$texto.="	</div>
								 </li>";
						$i+=1;
						$fila++;
						$fondo=!$fondo;
					}

				}
				$j++;
			}
		}
		$texto.="</ul>
				</div>		
		";
		return $texto;	
	}

	function academico_matriculas_listado_documentos_ver()
	{
		@session_start();
		$usu=$_SESSION['ced_pro'];
		$ano_mat=$_SESSION['ano_mat'];

		$codenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$cod_est=$obj_fun->decrypt($codenc);

		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd2 = new data();

		$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano_mat);
		$obj_bd1->bd_base_gen();
		$obj_bd2->bd_base($obj_bd2->bdatos_pacad.$ano_mat);
		
		$pag=$obj_fun->encrypt('secretaria_matriculas_listado_documentos_grupo_matricula_guardar');
		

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
				<form action='page.php?p=$pag' method='post' name='frmdoc_mat'>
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
				<div id='encabezado'><h2></h2></div>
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
						$texto.="	<li style='padding: 0.5em;'>";if($ins_dil!=""){$texto.="<button type='button' id='btnayuda_".$i."' name='btnayuda_".$i."' class='bot_for' title='Haga click para ver una pequeña ayuda' onclick='alert(&quot;".$ins_dil."&quot;);'>Ayuda?</button>";}
						
						$carpeta = "uploads/estudiantes/".$cod_est."/matricula/".$ano_mat."/";
					    $ficheros1  = scandir($carpeta);
					    $enlace_archivo="";
						foreach ($ficheros1 as $archivo){
							if(!is_dir($archivo)){
								$path = pathinfo($archivo);
								if($path['filename'] ==$nom_vir){
									$obj_bd2->bd_consultar("Select * from m34t where (cod_est='$cod_est') and (cod_doc='$cod')");
									if ($obj_bd2->numregistros > 0){
										$registro2 = $obj_bd2->bd_extraer();
										$mot_no_rec=$registro2["mot_no_rec"];
									}
									$enlace_archivo="<div style='width: 20%; display: inline-block;'><a href='".$carpeta.$archivo."' target='_blank' style='font-size:1.5em;'><i class='fa fa-print fa-fw'></i> ".$path['filename']."</a></div>
													 <div style='width: 10%; display: inline-block;'><input style='width: 10%;' type='checkbox' name='chknom_arc_".$j."' id='chknom_arc_".$j."' value='1' onChange='verificar_motivo_rechazo(&quot;$j&quot;)' title='Active la casilla si ACEPTA este documento'";if($registro2['rec']=="1"){$enlace_archivo.=" checked";}$enlace_archivo.="><label for='chknom_arc_".$j."' id='lblchknom_arc_".$j."' title='Active la casilla si ACEPTA este documento'><span></span></label></div>";
									if($registro2['rec']!='1'){
										$enlace_archivo.="
													 <div id='divmot_rec_".$j."' style='width: 50%; display: inline-block;'>
													 <select name='txtmot_rec_".$j."' id='txtmot_rec_".$j."' required>";
									}else{
										$enlace_archivo.="
													 <div id='divmot_rec_".$j."' style='width: 50%; display: none;'>
													 <select name='txtmot_rec_".$j."' id='txtmot_rec_".$j."'>";
									}
									$enlace_archivo.="  <option value='' Selected>Seleccione una opción ...</opcion>
													 	<option value='Al documento le faltan páginas'";if($mot_no_rec=='Al documento le faltan páginas'){$enlace_archivo.=" selected";}$enlace_archivo.=">Al documento le faltan páginas</option>
													 	<option value='El archivo enviado no corresponde al documento solicitado'";if($mot_no_rec=='El archivo enviado no corresponde al documento solicitado'){$enlace_archivo.=" selected";}$enlace_archivo.=">El archivo enviado no corresponde al documento al solicitado</option>
													 	<option value='El acudiente que figura en la parte inicial del documento es quien debe firmar el mismo'";if($mot_no_rec=='El acudiente que figura en la parte inicial del documento es quien debe firmar el mismo'){$enlace_archivo.=" selected";}$enlace_archivo.=">El acudiente que figura en la parte inicial del documento es quien debe firmar el mismo</option>
													 	<option value='El acudiente que firma el contrato debe firmar pagaré con fotocopia de cédula legible'";if($mot_no_rec=='El acudiente que firma el contrato debe firmar pagaré con fotocopia de cédula legible'){$enlace_archivo.=" selected";}$enlace_archivo.=">El acudiente que firma el contrato debe firmar pagaré con fotocopia de cédula legible</option>
													 	<option value='El documento debe estar por ambas caras'";if($mot_no_rec=='El documento debe estar por ambas caras'){$enlace_archivo.=" selected";}$enlace_archivo.=">El documento debe estar por ambas caras</option>
														<option value='El documento debe ser diligenciado en su totalidad'";if($mot_no_rec=='El documento debe ser diligenciado en su totalidad'){$enlace_archivo.=" selected";}$enlace_archivo.=">El documento debe ser diligenciado en su totalidad</option>
													 	<option value='El documento no es legible o está borroso'";if($mot_no_rec=='El documento no es legible o está borroso'){$enlace_archivo.=" selected";}$enlace_archivo.=">El documento no es legible o está borroso</option>
													 	<option value='El documento no está vigente'";if($mot_no_rec=='El documento no está vigente'){$enlace_archivo.=" selected";}$enlace_archivo.=">El documento no está vigente</option>
													 	<option value='El documento no se debe diligenciar, sólo colocar la firma y la huella'";if($mot_no_rec=='El documento no se debe diligenciar, sólo colocar la firma y la huella'){$enlace_archivo.=" selected";}$enlace_archivo.=">El documento no se debe diligenciar, sólo colocar la firma y la huella</option>
													 	<option value='El documento se debe autenticar en una Notaría'";if($mot_no_rec=='El documento se debe autenticar en una Notaría'){$enlace_archivo.=" selected";}$enlace_archivo.=">El documento se debe autenticar en una Notaría</option>
												 		<option value='El documento está mal diligenciado revise FECHA Y FIRMAS'";if($mot_no_rec=='El documento está mal diligenciado revise FECHA Y FIRMAS'){$enlace_archivo.=" selected";}$enlace_archivo.=">El documento está mal diligenciado revise FECHA Y FIRMAS</option>
													 	<option value='El documento está mal diligenciado revise FECHA , FIRMAS Y/O HUELLAS'";if($mot_no_rec=='El documento está mal diligenciado revise FECHA , FIRMAS Y/O HUELLAS'){$enlace_archivo.=" selected";}$enlace_archivo.=">El documento está mal diligenciado revise FECHA , FIRMAS Y/O HUELLAS</option>
													 	<option value='Los nombres y/o apellidos están incompletos'";if($mot_no_rec=='Los nombres y/o apellidos están incompletos'){$enlace_archivo.=" selected";}$enlace_archivo.=">Los nombres y/o apellidos están incompletos</option>
													 	<option value='Los nombres y/o apellidos están incompletos'";if($mot_no_rec=='Los nombres y/o apellidos están incompletos'){$enlace_archivo.=" selected";}$enlace_archivo.=">Los nombres y/o apellidos están incompletos</option>
													 	<option value='El número del documento es erróneo'";if($mot_no_rec=='El número del documento es erróneo'){$enlace_archivo.=" selected";}$enlace_archivo.=">El número del documento es erróneo</option>
													 	<option value='Faltan ambas firmas'";if($mot_no_rec=='Faltan ambas firmas'){$enlace_archivo.=" selected";}$enlace_archivo.=">Faltan ambas firmas</option>
													 	<option value='Faltan boletines de años anteriores'";if($mot_no_rec=='Faltan boletines de años anteriores'){$enlace_archivo.=" selected";}$enlace_archivo.=">Faltan boletines de años anteriores</option>
													 	<option value='Falta la firma del padre'";if($mot_no_rec=='Falta la firma del padre'){$enlace_archivo.=" selected";}$enlace_archivo.=">Falta la firma del padre</option>
													 	<option value='Falta la firma de la madre'";if($mot_no_rec=='Falta la firma de la madre'){$enlace_archivo.=" selected";}$enlace_archivo.=">Falta la firma de la madre</option>
													 	<option value='Faltan ambas huellas'";if($mot_no_rec=='Faltan ambas huellas'){$enlace_archivo.=" selected";}$enlace_archivo.=">Faltan ambas huellas</option>
													 	<option value='Falta la huella del padre'";if($mot_no_rec=='Falta la huella del padre'){$enlace_archivo.=" selected";}$enlace_archivo.=">Falta la huella del padre</option>
													 	<option value='Falta la huella de la madre'";if($mot_no_rec=='Falta la huella de la madre'){$enlace_archivo.=" selected";}$enlace_archivo.=">Falta la huella de la madre</option>
													 	<option value='Falta diligenciar la fecha del documento'";if($mot_no_rec=='Falta diligenciar la fecha del documento'){$enlace_archivo.=" selected";}$enlace_archivo.=">Falta diligenciar la fecha del documento</option>
													 	<option value='La firma en este documento no corresponde con la firma autenticada'";if($mot_no_rec=='La firma en este documento no corresponde con la firma autenticada'){$enlace_archivo.=" selected";}$enlace_archivo.=">La firma en este documento no corresponde con la firma autenticada</option>
													 	<option value='La huella del padre está borrosa'";if($mot_no_rec=='La huella del padre está borrosa'){$enlace_archivo.=" selected";}$enlace_archivo.=">La huella del padre está borrosa</option>
													 	<option value='La huella de la madre está borrosa'";if($mot_no_rec=='La huella de la madre está borrosa'){$enlace_archivo.=" selected";}$enlace_archivo.=">La huella de la madre está borrosa</option>
													 	<option value='Las huellas están borrosas'";if($mot_no_rec=='Las huellas están borrosas'){$enlace_archivo.=" selected";}$enlace_archivo.=">Las huellas están borrosas</option>
													 	<option value='Los datos del estudiante no son correctos'";if($mot_no_rec=='Los datos del estudiante no son correctos'){$enlace_archivo.=" selected";}$enlace_archivo.=">Los datos del estudiante no son correctos</option>
														<option value='No se debía diligenciar el espacio para la fecha'";if($mot_no_rec=='No se debía diligenciar el espacio para la fecha'){$enlace_archivo.=" selected";}$enlace_archivo.=">No se debía diligenciar el espacio para la fecha</option>
													 	<option value='No se debía diligenciar el espacio para la fecha y verifique firmas y/o huellas'";if($mot_no_rec=='No se debía diligenciar el espacio para la fecha y verifique firmas y/o huellas'){$enlace_archivo.=" selected";}$enlace_archivo.=">No se debía diligenciar el espacio para la fecha y verifique firmas y/o huellas</option>
													 	<option value='No es posible abrir el archivo enviado'";if($mot_no_rec=='No es posible abrir el archivo enviado'){$enlace_archivo.=" selected";}$enlace_archivo.=">No es posible abrir el archivo enviado</option>
													 	</select>
													 </div>
													 ";
								}
					   		}
						}
						$texto.=$enlace_archivo."
								    </li>";
					}
					$j++;
				}
			}
			
			$texto.="	<input type='hidden' id='txtcan_doc' name='txtcan_doc' value='$j'>";			
			$texto.="		
						<li><br></li><input type='hidden' id='txtcan_doc_vir' name='txtcan_doc_vir' value='$j'>
						<li style='display:inline-block;'>
							<button type='submit' class='bot_for' id='enviar'><i class='far fa-paper-plane'></i>Notificar</button>
						</li>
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

	function academico_seminarios()
    { 		  
		$obj_fun= new functions();
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$per=$this->buscar_periodo();
		
		$pag=$obj_fun->encrypt('academico_seminarios_guardar');
		$pag2=$obj_fun->encrypt('academico');
		$pag3="pdf/inf_est_sem.php";

		date_default_timezone_set("America/Bogota");
		$hor=$obj_fun->encrypt(date('H:i', time()));
		$fec=$obj_fun->encrypt(date('Y-m-d', time()));
		$fec_act=$obj_fun->encrypt(date('Y-m-d', time()));
		$fec_cie=$obj_fun->encrypt(date('Y-m-d', time()));
		
		$texto = "<div id='encabezado'><h2>{$_SESSION['nom_sem']} $ano</h2></div>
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
					$obj_bd->bd_consultar("Select * from v21t where (cp3='$per') and (cp4='$ced') order by cp0");
					
					$i=1;
			
					while ($i<=$obj_bd->numregistros)
					{	
						$registro = $obj_bd->bd_extraer();
						$id=$registro['id'];
						for($j=0;$j<=7;$j++)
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
								 <input type='hidden' name='txtcup".$i."' id='txtcup".$i."' value='".$cp[5]."'>						
								 <input type='text' name='txtnom".$i."' id='txtnom".$i."' value='".$cp[0]."' style='width:50%' required>
								 <input type='text' name='txtlug".$i."' id='txtlug".$i."' value='".$cp[2]."' style='width:20%' required>
								 <button type='button' class='bot_for' name = 'ver_inscritos' onclick='abrir_ventana(&quot;$pag3&quot;,&quot;$cp_&quot;)'>Ver Inscritos</button>
								 <textarea cols='50' rows='4' id='txtdes".$i."' name='txtdes".$i."' title='Digite la descripción' style='width:90%' required>$cp[1]</textarea>
								</div>
								  ";
						$i+=1;
					}
					$i=$i-1;
		$texto.="	</fieldset>";			
		$texto.="	<input name='txtcon' type='hidden' value='".$i."'/>";
		$obj_bd1 = new data();
		$obj_bd1->bd_consultar("Select * from v22t where (cp2='$per')");
		if($obj_bd1->numregistros==0){
			$texto.="
					<button type='button' class='bot_for' name = 'agregar' onclick='actividad_crear(this)'>Agregar {$_SESSION['nom_sem']}</button>
							";
		}else{
			$texto.="<div id='encabezado'><h2>Las inscripciones ya han comenzado y no puede agregar {$_SESSION['nom_sem']}.</h2></div>";
		}
		
		$texto.=" <button type='submit' class='bot_for' name = 'submit'>Guardar</button>";
				
		$texto.="</form>";
		return $texto;
    }

	function academico_seminarios_guardar()
	{
		$obj_fun= new functions();

		@session_start();
		$ced =$_SESSION['ced_pro'];
		$per=$this->buscar_periodo();
		$ced_enc=$_SESSION['ced_pro'];
		$per_enc=$this->buscar_periodo();
		
		date_default_timezone_set("America/Bogota");
		$hor_cre=date('H:i', time());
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
			$cp[4] =$ced_enc;
			$cp[5] =$_POST['txtcup'.$i];
			$cp[6] =$fec_cre;
			$cp[7] =$hor_cre;
			
			if($chkdes=='1')
			{
				if($cp[0]!='')
				{
					if($id!=0)
					{
						$obj_bd2 = new data ();
						$valores="cp0='$cp[0]', cp1='$cp[1]', cp5='$cp[5]'";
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
		$pag=$obj_fun->encrypt('academico_seminarios');
		print "<script>window.location='page.php?p=$pag'</script>";
	}

	function academico_calendario($portal){	
    	@session_start();
    	$ano=$_SESSION['ano_lec'];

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

    	$obj_fun= new functions();
    	
    	$obj_bd = new data ();


    	$pag=$obj_fun->encrypt($portal.'_calendario_digitar_guardar');
		$pag_act=$obj_fun->encrypt($portal.'_calendario');
		
    	$gru='';
    	if(($_SESSION['categoria']=='familia')||($_SESSION['categoria']=='estudiante')){
	    	$codenc=$_REQUEST["c"];
			$nomenc=$_REQUEST["n"];
			$graenc=$_REQUEST["g"];

			$gru=$obj_fun->decrypt($_REQUEST['g']);
			$cod_est=$obj_fun->decrypt($_REQUEST['c']);
			$ced ="0";
			$obj_bd->bd_consultar("SELECT mat FROM m10t WHERE (cod_est='$cod_est')","no");
			if ($obj_bd->numregistros > 0)
			{
				$r_est = $obj_bd->bd_extraer();
				$mat=($r_est['mat']);
			} 	 		  
		}else{
			if($_REQUEST["cp"]){
				$var_cp=explode(";",$_REQUEST["cp"]);
				$gru=$var_cp[0];
			}else{
				$gru=$_REQUEST['g'];
			}
			$ced =$_SESSION['ced_pro'];
			$jef_dep=$_SESSION['jef_dep'];
			$coo=$_SESSION['coo'];
			$tip=$_SESSION['tip'];
			$sec=$_SESSION['sec'];	
		}
		$mat_niv=explode("-",$gru);
		$nivel=$mat_niv[0];
		$texto = "
		<div id='encabezado_calendario'><h2>Calendario de Actividades ".$ano." ";
		if(($_SESSION['categoria']=='familia')||($_SESSION['categoria']=='estudiante')){
			if(($mat=="1")&&($_SESSION['mos_gru']=='1')){
				$texto.="(Grado : ".$gru.")";
			}else{
				$texto.="(Nivel : ".$nivel."º)";
			}
		}else{
			
			if($tip=="1"){
				switch ($sec){
					case 0:
						if($ano<2018){
							$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='2') order by niv, gru");
						}else{
							$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='5') order by niv, gru");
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
						if($ano<2018){
							$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='6') and (niv<='8') order by niv, gru");
						}else{
							$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");
						}
						break;
					case 3:
						$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='9') and (niv<='11') order by niv, gru");
						break;
				}
				if ($obj_bd->numregistros > 0){
					$texto.="<select name='cbogrupos' id='cbogrupos' onChange='cambiar_grupo_calendario(this.id,&quot;$mes_act&quot;,&quot;$pag_act&quot;)'>
							  <option value='0'>Seleccione un grupo...</option>";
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
				$obj_bd->bd_consultar("SELECT v01t.gru, m03t.niv FROM v01t INNER JOIN m03t ON v01t.gru=m03t.gru WHERE (v01t.ced_pro='$ced') and (est='1') GROUP BY v01t.gru, m03t.niv order by m03t.niv, v01t.gru");
				if ($obj_bd->numregistros > 0){		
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
			}else{
				if(($coo=="1")||($_SESSION['rec']=="1")){
					$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");
				}else{
					$obj_bd->bd_consultar("SELECT v01t.gru, m03t.niv FROM v01t INNER JOIN m03t ON v01t.gru=m03t.gru WHERE (v01t.ced_pro='$ced') and (est='1') GROUP BY v01t.gru, m03t.niv order by m03t.niv, v01t.gru");
				}
				if ($obj_bd->numregistros > 0){		
					$texto.="<select name='cbogrupos' id='cbogrupos' onChange='cambiar_grupo_calendario(this.id,&quot;$mes_act&quot;,&quot;$pag_act&quot;)'>";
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
					$texto.= "<option value='0'>No hay grupos...</option>";
				}
			}
		}

		$cp=$gru.";";

		$mat_niv=explode("-",$gru);
		$nivel=$mat_niv[0];

		$obj_bd2 = new data();
		$obj_bd2->bd_base_gen();
		$obj_bd2->bd_consultar("SELECT * from m27t where (niv='$nivel')");
		if($obj_bd2->numregistros>0){
			$registro2 = $obj_bd2->bd_extraer();
			$valor_nivel=$registro2['val'];
		}	
		
		

		
		if($mes_act==1){
			$enlace_ant="";
			$mes_sig=$mes_act+1;
			if(($_SESSION['categoria']=='familia')||($_SESSION['categoria']=='estudiante')){
				$enlace_sig="<a href='page.php?p=$pag_act&cp=$cp&m=$mes_sig&c=$codenc&n=$nomenc&g=$graenc'>>></a>";
			}else{
				$enlace_sig="<a href='page.php?p=$pag_act&cp=$cp&m=$mes_sig'>>></a>";
			}
		}else{
			if($mes_act==12){
				$mes_ant=$mes_act-1;
				if(($_SESSION['categoria']=='familia')||($_SESSION['categoria']=='estudiante')){
					$enlace_ant="<a href='page.php?p=$pag_act&cp=$cp&m=$mes_ant&c=$codenc&n=$nomenc&g=$graenc'><<</a>";
				}else{
					$enlace_ant="<a href='page.php?p=$pag_act&cp=$cp&m=$mes_ant'><<</a>";
				}
				
				$enlace_sig="";
			}else{
				$mes_ant=$mes_act-1;
				$mes_sig=$mes_act+1;
				if(($_SESSION['categoria']=='familia')||($_SESSION['categoria']=='estudiante')){
					$enlace_ant="<a href='page.php?p=$pag_act&cp=$cp&m=$mes_ant&c=$codenc&n=$nomenc&g=$graenc'><<</a>";
					$enlace_sig="<a href='page.php?p=$pag_act&cp=$cp&m=$mes_sig&c=$codenc&n=$nomenc&g=$graenc'>>></a>";
				}else{
					$enlace_ant="<a href='page.php?p=$pag_act&cp=$cp&m=$mes_ant'><<</a>";
					$enlace_sig="<a href='page.php?p=$pag_act&cp=$cp&m=$mes_sig'>>></a>";
				}
			}
		}		
		$mat_dia=array('Lunes','Martes','Miércoles','Jueves','viernes','Sábado');

		
		$texto.="</select></h2><div id='mes'>".$enlace_ant." ".strtoupper($obj_fun->mes_texto($mes_act))." ".$enlace_sig."</div>
		<input name='txtced' type='hidden' value='$ced'/>
		<input name='txthoy' type='hidden' value='$fec'/>
		<input name='txtgru' type='hidden' value='$gru'/>
		<input name='txtasi' type='hidden' value='$asi'/>
		<div id='calendario'>
			<ul id='titulos_calendario'>";
			foreach ($mat_dia as $d) {
				$texto .= "<li>$d</li>";
			}
		$texto .= "
			</ul>";

		$fec_ini=date("Y-m-d",strtotime($ano."-".$mes_act."-01"));
		$dia_sem=date("w",strtotime($fec_ini));
		if($dia_sem==0){
			$fec=date('Y-m-d',strtotime("$fec +1 days"));
			$dia_sem=date("w",strtotime($fec_ini));
		}
		$n_dias=$dia_sem-1;
		$fec=date('Y-m-d',strtotime("$fec_ini -$n_dias days"));
	
		$fec_fin=date("Y-m-d",strtotime($ano."-".$mes_act."-".$obj_fun->ultimo_dia($mes_act, $ano)));
		$col=0;

		$mat_fec="";
		$mat_tip="";
		$mat_can="";
		$mat_fec=array();
		$mat_tip=array();
		$mat_can=array();
		$obj_bd1 = new data ();
		$obj_bd = new data ();
		$sql="SELECT fec FROM v27t WHERE (gru='$gru') and ((fec>='$fec_ini') and (fec<='$fec_fin')) GROUP BY fec order by fec";
		$obj_bd->bd_consultar($sql);
		if ($obj_bd->numregistros > 0){		
			$i=0;
			while ($i<$obj_bd->numregistros){
				$registro = $obj_bd->bd_extraer();		  
				$fec2=$registro[0];
				$sql="SELECT X.tip, count(X.cod_are)  FROM (SELECT cod_are, tip FROM v27t WHERE (gru='$gru') and (fec='$fec2') GROUP BY cod_are, tip) X GROUP BY X.tip ORDER BY X.tip";
				$obj_bd1->bd_consultar($sql);
				if ($obj_bd1->numregistros > 0){		
					$j=0;
					while ($j<$obj_bd1->numregistros){
						$registro1 = $obj_bd1->bd_extraer();		  

						$tip=$registro1[0];
						$can=$registro1[1];

						$mat_fec[]=date("Y-m-d",strtotime($fec2));
						$mat_tip[]=$tip;
						$mat_can[]=$can;
						$j++;
					}
				}
				$i++;
			}
		}
		/*for($w=0;$w<count($mat_fec);$w++){
			$texto.=$mat_fec[$w].", ".$mat_tip[$w].", ".$mat_can[$w]."<br>";
		}*/
		$i=0;
		while ($fec<=$fec_fin){
			$dia=date("d",strtotime($fec));
			$dia_sem=date("w",strtotime($fec));
			if($dia_sem>0){
				if($col==0){
					$texto.="<ul id='dias_calendario'>";
				}
				$clase="dia_normal";
				$dia_mostrar=$dia;
				if($fec<$fec_ini){
					$clase="dia_desactivado";
					$dia_mostrar="";
				}else{
					if($dia_sem==6){
						$clase="dia_desactivado";
					}else{
						if($fec==$fec_act){
							$clase="dia_hoy";
						}
					}
				}
				$texto.="<li class='$clase'>".$dia_mostrar."<br>";

				$fec3=date("d",strtotime($fec))." - ";
				$fec3.=strtoupper(substr($obj_fun->mes_texto(date("m",strtotime($fec))),0,3))." - ";
				$fec3.=date("Y",strtotime($fec));
				if(($_SESSION['categoria']!='familia')&&($_SESSION['categoria']!='estudiante')){
					if($fec>$fec_act){
						if($clase!="dia_desactivado"){
							$texto.="<a href='#' onclick='crear_actividades_calendario(&quot;$gru&quot;,&quot;$valor_nivel&quot;,&quot;$fec&quot;,&quot;$fec3&quot;,&quot;$ced&quot;,&quot;$mes_act&quot;,&quot;$pag_act&quot;,&quot;$fec_ant_cal&quot;,&quot;{$_SESSION['adj_doc_cal']}&quot;)' title='Agregar un Evento el ".$fec."' class='add agregar_evento' rel='".$fec."'>&nbsp;</a>";
						}
					}
				}
				if(!empty($mat_fec)){
					$texto.="<div onclick='mostrar_actividades_calendario(&quot;$gru&quot;,&quot;$fec&quot;,&quot;$fec3&quot;,&quot;$ced&quot;,&quot;$mes_act&quot;,&quot;$pag_act&quot;,&quot;$fec_act&quot;)'>";
					if($mat_fec[$i]==$fec){
						if($mat_tip[$i]=='0'){
							$texto.="<div id='img_act'><img alt='Actividades' src='img/tarea1.png' width='25' height='25' title='Tarea o Evaluación'/></div>";
							$i++;
						}
						if($mat_fec[$i]==$fec){
							if($mat_tip[$i]=='1'){
								$texto.="<div id='img_act'><img alt='Avisos' src='img/aviso1.png' width='27' height='27' title='Aviso o Recordatorio'/></div>";
								$i++;
							}
						}
					}else{
						if($mat_fec[$i]<$fec){
							$i++;
						}
					}
					$texto.="</div>";
				}
				$texto.="</li>";
				$col++;
			}
			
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

	function academico_calendario_docente($portal){	
    	@session_start();
    	$obj_fun= new functions();

		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];	
		
		$cp=";";

		$ano=$_SESSION['ano_lec'];
		
		$pag=$obj_fun->encrypt($portal.'_calendario_docente_digitar_guardar');
		$pag_act=$obj_fun->encrypt($portal.'_calendario_docente');

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec_act=date('Y-m-d', time());
		$fec_ant_cal=date('Y-m-d',strtotime("$fec_act"));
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
		$mat_dia=array('Lunes','Martes','Miércoles','Jueves','viernes','Sábado');

		$texto = "
		<div id='encabezado_calendario'><h2>Calendario Docente $ano ";
		$texto.="</select></h2><div id='mes'>".$enlace_ant." ".strtoupper($obj_fun->mes_texto($mes_act))." ".$enlace_sig."</div>
		<input name='txtced' type='hidden' value='$ced'/>
		<input name='txthoy' type='hidden' value='$fec'/>
		<input name='txtgru' type='hidden' value='$gru'/>
		<input name='txtasi' type='hidden' value='$asi'/>
		<div id='calendario'>
			<ul id='titulos_calendario'>";
			foreach ($mat_dia as $d) {
				$texto .= "<li>$d</li>";
			}
		$texto .= "
			</ul>";

		$fec_ini=date("Y-m-d",strtotime($ano."-".$mes_act."-01"));
		$dia_sem=date("w",strtotime($fec_ini));
		if($dia_sem==0){
			$fec=date('Y-m-d',strtotime("$fec +1 days"));
			$dia_sem=date("w",strtotime($fec_ini));
		}
		$n_dias=$dia_sem-1;
		$fec=date('Y-m-d',strtotime("$fec_ini -$n_dias days"));
	
		$fec_fin=date("Y-m-d",strtotime($ano."-".$mes_act."-".$obj_fun->ultimo_dia($mes_act, $ano)));
		$col=0;

		$mat_fec="";
		$mat_tip="";
		$mat_can="";
		$obj_bd = new data ();
		$obj_bd1 = new data ();		
		$i=0;
		while ($fec<=$fec_fin){
			$dia=date("d",strtotime($fec));
			$dia_sem=date("w",strtotime($fec));
			if($dia_sem>0){
				if($col==0){
					$texto.="<ul id='dias_calendario'>";
				}
				$clase="dia_normal";
				$dia_mostrar=$dia;
				if($fec<$fec_ini){
					$clase="dia_desactivado";
					$dia_mostrar="";
				}else{
					if($dia_sem==6){
						$clase="dia_desactivado";
					}else{
						if($fec==$fec_act){
							$clase="dia_hoy";
						}
					}
				}
				$texto.="<li class='$clase'>".$dia_mostrar."<br>";

				$fec3=date("d",strtotime($fec))." - ";
				$fec3.=strtoupper(substr($obj_fun->mes_texto(date("m",strtotime($fec))),0,3))." - ";
				$fec3.=date("Y",strtotime($fec));
				if($fec>=$fec_act){
					if($clase!="dia_desactivado"){
						$texto.="<a href='#' onclick='crear_actividades_calendario_docente(&quot;$fec&quot;,&quot;$fec3&quot;,&quot;$ced&quot;,&quot;$mes_act&quot;,&quot;$pag_act&quot;,&quot;$fec_ant_cal&quot;)' title='Agregar un Evento el ".$fec."' class='add agregar_evento' rel='".$fec."'>&nbsp;</a>";
					}
				}
				$mat_fec="";
				$mat_pla="";
				$mat_avi="";
				$obj_bd->bd_consultar("SELECT fec, count(fec) FROM v02t WHERE (ced_mae='$ced') and (fec='$fec') GROUP BY fec order by fec");
				if ($obj_bd->numregistros > 0){
					$registro = $obj_bd->bd_extraer();
					$mat_fec=$fec;
					$mat_pla="1";
					$mat_can_pla=$registro[1];
				}
				$obj_bd->bd_consultar("SELECT fec, count(fec)  FROM v37t WHERE (ced_mae='$ced') and (fec='$fec') GROUP BY fec order by fec");
				if ($obj_bd->numregistros > 0){
					$registro = $obj_bd->bd_extraer();
					$mat_fec=$fec;
					$mat_avi="1";
					$mat_can_avi=$registro[1];
				}
				if($mat_fec!=""){
					$texto.="<div onclick='mostrar_actividades_calendario_docente(&quot;$fec&quot;,&quot;$fec3&quot;,&quot;$ced&quot;,&quot;$mes_act&quot;,&quot;$pag_act&quot;,&quot;$fec_act&quot;)'>";
					if($mat_pla=='1'){
						$texto.="<div id='img_act'><img alt='Planeador' src='img/tarea1.png' width='25' height='25' title='Planeación por Grupo'/>(".$mat_can_pla.")</div>";
						$i++;
					}
					if($mat_avi=='1'){
						$texto.="<div id='img_act'><img alt='Avisos' src='img/aviso1.png' width='27' height='27' title='Notas por Grupo'/>(".$mat_can_avi.")</div>";
						$i++;
					}
					$texto.="</div>";
				}
				$texto.="</li>";
				$col++;
			}
			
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

	function academico_horario($portal)
    {	
    	@session_start();
    	$obj_fun= new functions();

    	$obj_bd = new data ();
		$obj_bd1 = new data ();
		$obj_bd2 = new data();
    	
		if(($_SESSION['categoria']=='familia')||($_SESSION['categoria']=='estudiante')){
	    	$codenc=$_REQUEST["c"];
			$nomenc=$_REQUEST["n"];
			$graenc=$_REQUEST["g"];

			$gru=$obj_fun->decrypt($_REQUEST['g']);
			$cod_est=$obj_fun->decrypt($_REQUEST['c']);
			$ced ="0";
			$tip_hor='2';
			$bus_ree="";

			$obj_bd1->bd_consultar("SELECT mat FROM m10t WHERE (cod_est='$cod_est')","no");
			if ($obj_bd1->numregistros > 0)
			{
				$r_est = $obj_bd1->bd_extraer();
				$mat=($r_est['mat']);
			} 		  
		}else{
			$bus_ree="";
			if(isset($_REQUEST["cp"])){
				$var_cp=explode(";",$_REQUEST["cp"]);
				$gru=$var_cp[0];
				$tip_hor=$var_cp[1];
				$bus_ree=$var_cp[2];
			}else{
				if(isset($_REQUEST['g'])){
					$gru=$_REQUEST['g'];
				}
				$tip_hor='1';
			}
			$ced =$_SESSION['ced_pro'];
			$jef_dep=$_SESSION['jef_dep'];
			$coo=$_SESSION['coo'];
			$tip=$_SESSION['tip'];
			$sec=$_SESSION['sec'];	
		}
		$cp=$gru.";";

		$mat_niv=explode("-",$gru);
		$nivel=$mat_niv[0];
		
		$g1=explode("-", $gru);

		$obj_bd2->bd_base_gen();
		$obj_bd2->bd_consultar("SELECT * from m27t where (niv='$nivel')");
		if($obj_bd2->numregistros>0){
			$registro2 = $obj_bd2->bd_extraer();
			$valor_nivel=$registro2['val'];
		}

		$ano=$_SESSION['ano_lec'];
		
		$pag=$obj_fun->encrypt($portal.'_horario_guardar');
		$pag_act=$obj_fun->encrypt($portal.'_horario');

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec_act=date('Y-m-d', time());
		$dia_ano=$_SESSION["dia_ant_cal"];
		$fec_ant_cal=date('Y-m-d',strtotime("$fec_act +$dia_ano days"));
			
		$mat_dia=array('Lunes','Martes','Miércoles','Jueves','viernes');

		$texto = "
		<div id='encabezado_calendario' style='text-align: left;'>
			<h2 style='width: 100%';>
				<div style='display: inline-block; width: 25%; text-align: left;'>
					Horario de Clases $ano
				</div>
				<div style='display: inline-block; width: 25%;'>Grado ";
		if(($_SESSION['categoria']=='familia')||($_SESSION['categoria']=='estudiante')){
			if(($mat=="1")&&($_SESSION['mos_gru']=='1')){
				$texto.="(".$gru.")";
			}else{
				$texto.="(".$nivel."º)";
			}
			$texto.="</div>";
		}else{
			
			if($tip=="1"){
				switch ($sec){
					case 0:
						if($ano<2018){
							$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='2') order by niv, gru");
						}else{
							$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='5') order by niv, gru");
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
						if($ano<2018){
							$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='6') and (niv<='8') order by niv, gru");
						}else{
							$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='11') order by niv, gru");
						}
						break;
					case 3:
						$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='9') and (niv<='11') order by niv, gru");
						break;
				}
				if ($obj_bd->numregistros > 0){
					$texto.="<select name='cbogrupos' id='cbogrupos' onChange='cambiar_horario(&quot;$pag_act&quot;)'>
							  <option value='0'>Seleccione un grupo...</option>";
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
				$obj_bd->bd_consultar("SELECT v01t.gru, m03t.niv FROM v01t INNER JOIN m03t ON v01t.gru=m03t.gru WHERE (v01t.ced_pro='$ced') and (est='1') GROUP BY v01t.gru, m03t.niv order by m03t.niv, v01t.gru");
				if ($obj_bd->numregistros > 0){		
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
			}else{
				if(($coo=="1")||($_SESSION['rec']=="1")){
					$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");
				}else{
					$obj_bd->bd_consultar("SELECT v01t.gru, m03t.niv FROM v01t INNER JOIN m03t ON v01t.gru=m03t.gru WHERE (v01t.ced_pro='$ced') and (est='1') GROUP BY v01t.gru, m03t.niv order by m03t.niv, v01t.gru");
				}
				if ($obj_bd->numregistros > 0){		
					$texto.="<select name='cbogrupos' id='cbogrupos' onChange='cambiar_horario(&quot;$pag_act&quot;)'>";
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
					$texto.= "<option value='0'>No hay grupos...</option>";
				}
			}
			$texto.="</select>
				 </div>
				 <div style='display: inline-block; width: 15%;'>
				 	<input type='radio' name='opttip' id='opttip1' value='1' ";if($tip_hor!='2'){$texto.=" checked";}$texto.=" onclick='cambiar_horario(&quot;$pag_act&quot;)'>Maestro
				 </div>
				 <div style='display: inline-block; width: 30%;'>
				 	<div id='div_bus_ree' style='display: inline-block; width: 45%'>
				 		<input type='radio' name='opttip' id='opttip2' value='2' ";if($tip_hor=='2'){$texto.=" checked";}$texto.=" onclick='cambiar_horario(&quot;$pag_act&quot;)'>Grupo
				 	</div>";
			if($tip=='1'){
					$texto.="
					<div id='div_bus_ree' style='display: ";if($tip_hor=='2'){$texto.="inline-block";}else{$texto.="none";}$texto.="; width: 45%'>
						<input type='checkbox' id='chkbus_ree' name='chkbus_ree' value='1' ";if($bus_ree=='1'){$texto.=" checked";}$texto.=" Title='Active esta casilla y seleccione una hora para buscar reemplazo' onChange='cambiar_horario(&quot;$pag_act&quot;)'><label for='chkbus_ree' id='lblchkbus_ree' title='Active esta casilla y seleccione una hora para buscar reemplazo'><span></span></label> Reemplazo
					</div>";
			}
			$texto.="
				 </div>";
		}
		$texto.="
			</h2>
		</div>
		<input name='txtced' type='hidden' value='$ced'/>
		<input name='txthoy' type='hidden' value='$fec'/>
		<input name='txtgru' type='hidden' value='$gru'/>
		<input name='txtasi' type='hidden' value='$asi'/>
		<input name='txtpag_act' id='txtpag_act' type='hidden' value='$pag_act'/>
		<div id='horario'>
			<ul id='titulos_horario'>";
			$texto .= "<li style='width: 5%;'>N°</li>";
			foreach ($mat_dia as $d) {
				$texto .= "<li>$d</li>";
			}
		$texto .= "
			</ul>";
			
			$j=1;
			$mat_gru=explode("-",$gru);
			$nivel=$mat_gru[0];
			$val_niv=0;

			$obj_bd2 = new data();
			$obj_bd2->bd_base_gen();
			$obj_bd2->bd_consultar("SELECT val from m27t where (niv='$nivel')");
			if ($obj_bd2->numregistros > 0){
				$registro2 = $obj_bd2->bd_extraer();
				$val_niv=$registro2['val'];
			}
			$tot_hor=0;
			if($val_niv<=0){
				$tot_hor=$_SESSION['num_hor_lun_pre'];
			}else{
				if($val_niv<=5){
					$tot_hor=$_SESSION['num_hor_lun_pri'];
				}else{
					$tot_hor=$_SESSION['num_hor_lun'];
				}	
			}
			while($j<=$tot_hor){
				$texto.="<ul id='horas_horario'>";
				$clase="hora_desactivado";
				$texto.="	<li class='$clase' style='width: 5%;'>$j</li>";
				for($i=1;$i<=5;$i++){
					$clase="hora_normal";
					$arrastrable='true';
					$ced_mae="";
					$col_are='#ffffff';
					$des_asi="+";
					
					if($tip_hor=='2'){  //horario grupo
						$obj_bd->bd_consultar("SELECT * FROM v33t WHERE (gru='$gru') and (dia='$i') and (hor='$j')");
						if ($obj_bd->numregistros > 0){
							$k=0;
							$des_asi="";
							$tie_cla=false;
							while($k<$obj_bd->numregistros){
								$registro = $obj_bd->bd_extraer();
								$gru2=$registro['gru'];		  
								$cod_are=$registro['cod_are'];
								$cod_asi=$registro['cod_asi'];
								$ced_mae=$registro['ced_mae'];
								$agr_niv='';
								$obj_bd1->bd_consultar("SELECT * from m04t where (cod='$cod_are')");
								if($obj_bd1->numregistros>0){
									$registro1 = $obj_bd1->bd_extraer();
									if($registro1['col']!=""){$col_are=$registro1['col'];}
								}
								$obj_bd1->bd_consultar("SELECT * from m05t where (cod='$cod_asi')");
								if($obj_bd1->numregistros>0){
									$registro1 = $obj_bd1->bd_extraer();
									$agr_niv=$registro1['agr_niv'];
									$des_asi.=$registro1['des']." - ";
								}
								$obj_bd1->bd_consultar("SELECT * from v01t where ((ced_pro='$ced') and (cod_asi='$cod_asi') and (gru='$gru2') and (est='1'))");
								if($obj_bd1->numregistros>0){
									$tie_cla=true;
								}
								$k++;
							}
							if($tip_hor!='2'){
								$des_asi.=$gru2;
							}
							if(($tie_cla==true)||($coo=='1')||($_SESSION['rec']=="1")){
								$clase="hora_hoy";
							}else{
								$arrastrable='false';
								$clase="hora_desactivado";
								$obj_bd1->bd_consultar("SELECT gru, cod_are FROM (v01t INNER JOIN m05t ON v01t.cod_asi=m05t.cod) WHERE (ced_pro='$ced') and (gru='$gru') and (cod_are='$cod_are') and (est='1')");
								if($obj_bd1->numregistros>0){
									$clase="hora_hoy";
								}else{
									$clase="hora_desactivado";
								}
							}
						}
					}else{  //horario maestro
						if($val_niv<=5){
							$obj_bd->bd_consultar("SELECT * FROM v33t WHERE (val_niv<='5') and (dia='$i') and (hor='$j')");
						}else{
							$obj_bd->bd_consultar("SELECT * FROM v33t WHERE ((val_niv>'5') and (val_niv<='11')) and (dia='$i') and (hor='$j')");
						}
						$des_asi="+";
						if ($obj_bd->numregistros > 0){
							$k=0;
							
							
							while($k<$obj_bd->numregistros){
								$registro = $obj_bd->bd_extraer();
								$gru2=$registro['gru'];		  
								$cod_are=$registro['cod_are'];
								$cod_asi=$registro['cod_asi'];
								$ced_mae=$registro['ced_mae'];

								$obj_bd1->bd_consultar("SELECT * from v01t where ((ced_pro='$ced') and (cod_asi='$cod_asi') and (gru='$gru2') and (est='1'))");
								if($obj_bd1->numregistros>0){
									$obj_bd1->bd_consultar("SELECT * from m04t where (cod='$cod_are')");
									if($obj_bd1->numregistros>0){
										$registro1 = $obj_bd1->bd_extraer();
										if($registro1['col']!=""){$col_are=$registro1['col'];}
									}
									$obj_bd1->bd_consultar("SELECT * from m05t where (cod='$cod_asi')");
									if($obj_bd1->numregistros>0){
										$registro1 = $obj_bd1->bd_extraer();
										$agr_niv=$registro1['agr_niv'];
										$des_asi.=$registro1['des']." - ".$gru2." - ";
									}
									if($gru==$gru2){
										$clase="hora_hoy";
									}else{
										$arrastrable='false';
										$clase="hora_desactivado";
										$mat_gru2=explode("-",$gru2);
										$nivel2=$mat_gru2[0];
										$val_niv2=0;

										$obj_bd2 = new data();
										$obj_bd2->bd_base_gen();
										$obj_bd2->bd_consultar("SELECT val from m27t where (niv='$nivel2')");
										if ($obj_bd2->numregistros > 0){
											$registro2 = $obj_bd2->bd_extraer();
											$val_niv2=$registro2['val'];
										}
										if($val_niv==$val_niv2){
											if($agr_niv=='1'){
												$obj_bd1->bd_consultar("SELECT gru, cod_are FROM (v01t INNER JOIN m05t ON v01t.cod_asi=m05t.cod) WHERE (ced_pro='$ced') and (gru='$gru') and (cod_are='$cod_are') and (est='1')");
												if($obj_bd1->numregistros>0){
													$clase="hora_hoy";
												}else{
													$clase="hora_desactivado";
												}
											}
										}
									}
								}								
								$k++;
							}
						}
						
					}
					
					$texto.="<li id='".$gru."_".$i."_".$j."' class='$clase' style='background: ".$col_are.";'>";
					switch ($i) {
						case '1':
							$men_mos='Lunes';
							break;
						case '2':
							$men_mos='Martes';
							break;
						case '3':
							$men_mos='Miércoles';
							break;
						case '4':
							$men_mos='Jueves';
							break;
						case '5':
							$men_mos='Viernes';
							break;
					}
					if($clase!="hora_desactivado"){
						if($_SESSION['categoria']!='familia'){
							if($bus_ree!="1"){
								$texto.="<a id='".$gru."_".$i."_".$j."' href='#' onclick='crear_actividades_horario(&quot;$gru&quot;,&quot;$valor_nivel&quot;,&quot;$men_mos&quot;,&quot;$i&quot;,&quot;$j&quot;,&quot;$ced&quot;,&quot;$pag_act&quot;,&quot;$tip_hor&quot;)'";
								if($des_asi!="+"){
									$texto.=" title='Arrastre para mover - Click para Eliminar' draggable='".$arrastrable."' ondragenter='return enter_horario(event)' ondragleave='return leave_horario(event)' ondragstart='start_horario(event)' ondragend='end_horario(event)' ondragover='return over_horario(event)' ondrop='return drop_horario(event)'";
								}else{
									$texto.=" title='Click para insertar asignatura'";
								}
								$texto.="><div id='".$gru."_".$i."_".$j."' draggable='".$arrastrable."' ondragenter='return enter_horario(event)' ondragleave='return leave_horario(event)' ondragstart='start_horario(event)' ondragend='end_horario(event)' ondragover='return over_horario(event)' ondrop='return drop_horario(event)'>";
							}else{
								$texto.="<a id='".$gru."_".$i."_".$j."' href='#' onclick='mostrar_reemplazos_horario(&quot;$gru&quot;,&quot;$valor_nivel&quot;,&quot;$men_mos&quot;,&quot;$i&quot;,&quot;$j&quot;,&quot;$ced&quot;,&quot;$pag_act&quot;)' title='Click para Buscar Reemplazo'>
										 <div>";
							}
						}else{
							$texto.="<div>";
						}
					}else{
						if($bus_ree=="1"){
							$texto.="<a id='".$gru."_".$i."_".$j."' href='#' onclick='mostrar_reemplazos_horario(&quot;$gru&quot;,&quot;$valor_nivel&quot;,&quot;$men_mos&quot;,&quot;$i&quot;,&quot;$j&quot;,&quot;$ced&quot;,&quot;$pag_act&quot;)' title='Click para Buscar Reemplazo'>
									 <div>";
						}
					}
					$texto.="$des_asi";
					if($clase!="hora_desactivado"){
						$texto.="</div>
								</a>";
					}else{
						if($bus_ree=="1"){
							$texto.="</div>
								</a>";
						}
					}
					$texto.="</li>";
				}
				$texto.="
					</ul>";
				$j++;
			}

		$texto .= "
		</div>
		";

		return $texto;
	}

	function academico_mapa_grupo($portal)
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
		$pag_act=$obj_fun->encrypt($portal.'_mapa_grupo');

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec_act=date('Y-m-d', time());
			
		

		$texto = "
		<div id='encabezado_calendario' style='text-align: left;'><h2 style='width: 100%';><div style='display: inline-block; width: 40%; text-align: left;'>Mapa de Grupo $ano </div><div style='display: inline-block; width: 20%;'>Grupo ";
		if($tip=="1"){
			switch ($sec){
				case 0:
					if($ano<2018){
						$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='2') order by niv, gru");
					}else{
						$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='5') order by niv, gru");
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
					if($ano<2018){
						$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='6') and (niv<='8') order by niv, gru");
					}else{
						$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='11') order by niv, gru");
					}
					break;
				case 3:
					$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='9') and (niv<='11') order by niv, gru");
					break;
			}
			if ($obj_bd->numregistros > 0){
				$texto.="<select name='cbogrupos' id='cbogrupos' onChange='cambiar_grupo_mapa(this.id,&quot;$pag_act&quot;)'>
						  <option value='0'>Seleccione un grupo...</option>";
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
			$obj_bd->bd_consultar("SELECT v01t.gru, m03t.niv FROM v01t INNER JOIN m03t ON v01t.gru=m03t.gru WHERE (v01t.ced_pro='$ced') and (est='1') GROUP BY v01t.gru, m03t.niv order by m03t.niv, v01t.gru");
			if ($obj_bd->numregistros > 0){		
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
		}else{
			if(($coo=="1")||($_SESSION['rec']=="1")){
				$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");
			}else{
				$obj_bd->bd_consultar("SELECT v01t.gru, m03t.niv FROM v01t INNER JOIN m03t ON v01t.gru=m03t.gru WHERE (v01t.ced_pro='$ced') and (est='1') GROUP BY v01t.gru, m03t.niv order by m03t.niv, v01t.gru");
			}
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
				$texto.= "<option value='0'>No hay grupos...</option>";
			}
		}
		
		$texto.="</select></div>";
		$ced_dir="";
		$obj_bd->bd_consultar("SELECT ced_pro from m03t where (gru='$gru')");
		if($obj_bd->numregistros>0){
			$registro = $obj_bd->bd_extraer();
			$ced_dir=$registro['ced_pro'];
			if($ced_dir==$ced){
				$pag='academico_mapa_grupo_formulario';
				$texto.="<div style='display: inline-block;'><a href='page.php?p=".$obj_fun->encrypt($pag)."&c=".$obj_fun->encrypt($gru)."'><i class='fas fa-cog'></i> Configurar</a></div>";
			}
		}
		
		$texto.="</h2>
		<input name='txtced' type='hidden' value='$ced'/>
		<input name='txthoy' type='hidden' value='$fec'/>
		<input name='txtgru' type='hidden' value='$gru'/>
		<input name='txtasi' type='hidden' value='$asi'/>
		<input name='txtpag_act' id='txtpag_act' type='hidden' value='$pag_act'/>
		<div id='mapa' style='margin: auto; text-align: center;'>";
			
		$obj_bd->bd_consultar("SELECT max_col FROM v35t WHERE (gru='$gru') LIMIT 1");
		if ($obj_bd->numregistros > 0){
			$registro = $obj_bd->bd_extraer();
			$max_col=$registro['max_col'];
			$org_aut=$registro['org_aut'];

			$max_fil=0;
			$sql="SELECT cod_est FROM m10t WHERE (mat='1') and (can='') and (gru='$gru') order by ape_est, nom_est";
			$obj_bd->bd_consultar($sql);
			if ($obj_bd->numregistros > 0){
				$max_fil=($obj_bd->numregistros - $obj_bd->numregistros % $max_col) / $max_col;
				if(($obj_bd->numregistros % $max_col)!=0){
					$max_fil++;
				}
			}

			$texto.="
			<ul id='titulos_mapa'>
				<li style='width: 100%; text-align: center; font-weight: bold; height: 30px;'>Pared Posterior</li>
			</ul>";
			$j=$max_fil;
			while($j>=1){
				$texto.="<ul id='filas_mapa'>";
				$clase="fila_desactivado";
				$texto.="	<li class='$clase' style='width: 30px;'>$j</li>";
				for($i=1;$i<=$max_col;$i++){
					$clase="fila_normal";
					$arrastrable='true';
					$ced_mae="";
					$col_are='#ffffff';
					$cod_est="+";
					$nom_est1="";
					$nom_est="";
					$obj_bd->bd_consultar("SELECT * FROM v34t WHERE (gru='$gru') and (col='$i') and (fil='$j') LIMIT 1");
					if ($obj_bd->numregistros > 0){
						$registro = $obj_bd->bd_extraer();
						$gru2=$registro['gru'];		  
						$cod_est=$registro['cod_est'];
						$ced_mae=$registro['ced_mae'];

						$obj_bd1->bd_consultar("SELECT ape_est, nom_est from m10t where (cod_est='$cod_est') LIMIT 1");
						if($obj_bd1->numregistros>0){
							$registro1 = $obj_bd1->bd_extraer();
							$mat_nom=explode(" ",$registro1['nom_est']);
							$mat_ape=explode(" ",$registro1['ape_est']);
							$nom_est1=$mat_nom[0];
							if(count($mat_nom)>1){
								$nom_est1.=" ".substr($mat_nom[1], 0,1);
							}
							$nom_est1.=" ".$mat_ape[0];
							if(count($mat_ape)>1){
								$nom_est1.=" ".substr($mat_ape[1], 0,1);
							}
							$nom_est1=substr($nom_est1, 0,18);
							$nom_est=$registro1['nom_est']." ".$registro1['ape_est'];

						}

						if($ced==$ced_mae){
							$clase="fila_hoy";
						}else{
							$clase="fila_desactivado";
							$arrastrable='false';
						}
					}
					if($ced_dir!=$ced){
						$clase="fila_desactivado";
					}
					$texto.="<li id='".$gru."_".$i."_".$j."' class='$clase' style='background: ".$col_are.";'>";
					if($clase!="fila_desactivado"){
						$texto.="<a id='".$gru."_".$i."_".$j."' href='#' onclick='crear_actividades_mapa(&quot;$gru&quot;,&quot;$valor_nivel&quot;,&quot;$men_mos&quot;,&quot;$i&quot;,&quot;$j&quot;,&quot;$ced&quot;,&quot;$pag_act&quot;)'";
						if($cod_est!="+"){
							$texto.=" title='".$nom_est." (Arrastre para mover - Click para Eliminar)' draggable='".$arrastrable."' ondragenter='return enter_mapa(event)' ondragleave='return leave_mapa(event)' ondragstart='start_mapa(event)' ondragend='end_mapa(event)' ondragover='return over_mapa(event)' ondrop='return drop_mapa(event)'";
						}else{
							$texto.=" title='Click para Agregar Estudiante'";
						}
						$texto.="><div style='width: 100%; height: 100%;' id='".$gru."_".$i."_".$j."' draggable='".$arrastrable."' ondragenter='return enter_mapa(event)' ondragleave='return leave_mapa(event)' ondragstart='start_mapa(event)' ondragend='end_mapa(event)' ondragover='return over_mapa(event)' ondrop='return drop_mapa(event)'>";
					}
					if($cod_est!="+"){
						$archivo="img/fotos_".$_SESSION['ie']."/miniaturas/".$cod_est.".JPG";
						if(!file_exists($archivo)){
							$archivo="img/fotos_".$_SESSION['ie']."/miniaturas/".$cod_est.".jpg";
							if(!file_exists($archivo)){
								$archivo="img/sin_foto.jpg";
							}
						}
						if($clase!="fila_desactivado"){
							$texto.="<img src='".$archivo."' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%'  height='90%' />";
						}else{
							$texto.="<img title='".$nom_est."' src='".$archivo."' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%'  height='90%' />";							
						}
					}else{
						if($ced_dir==$ced){
							$texto.="$cod_est";
						}
					}
					if($clase!="fila_desactivado"){
						$texto.="</div>
								</a>";
					}
					$texto.="<div id='nom_est'>$nom_est1</div>";
					$texto.="</li>
					<li style='width: 2px;border: none;'> </li>";
				}
				$texto.="

					</ul>
					<ul>
						<li style='height: 2px;border: none;'>.</li>
					</ul>";
				$j--;
			}
			$texto .= "
			<ul id='titulos_mapa'>
				<li style='width: 100%; text-align: center; font-weight: bold; height: 30px;'>Tablero</li>
			</ul>";
		}else{
			$texto .= "
			<ul id='titulos_mapa'>
				<li style='width: 100%; height: 30px;'>Sin Mapa</li>
			</ul>";
		}
		$texto .= "
		</div>
		";

		return $texto;
	}
	function academico_mapa_grupo_formulario()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$gruenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$gru=$obj_fun->decrypt($gruenc);
		$pag=$obj_fun->encrypt("academico_mapa_grupo_formulario_guardar");

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from v35t where (gru='$gru')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
		}
		$texto="
			<div id='encabezado'><h2>Crear/Modificar Mapa de Grupo $ano</h2></div>
			<div id='formulario'>
				<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
					<ul>
						<li>
							<label for='txtgru'>Grupo:</label>
							<input type='text' id='txtgru' name='txtgru' placeholder='A ó 01' title='Escriba la letra o el número que corresponde al grupo' maxlength='17' pattern='[A-Z0-9]{1,17}' value='{$gru}' readonly/>
						</li>
						<li>
							<label for='txtcol'>Número de Filas:</label>
							<input type='number' min='1' max='7' id='txtcol' name='txtcol' title='Número de máximo de Filas en el grupo' pattern='[0-9]' value='{$r['max_col']}' required/>
						</li>
						<li>
							<label for='chkorg'>Organizar Automáticamente:</label>
							<input type='checkbox' name='chkorg' id='chkorg' value='1'><label for='chkorg' id='lblchkorg'><span></span></label>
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

	function academico_mapa_grupo_formulario_guardar()
	{	
		$gru 		=trim($_POST['txtgru']);
		$mat_niv=explode("-",$gru);
		$nivel=$mat_niv[0];
		$obj_bd2 = new data();
		$obj_bd2->bd_base_gen();
		$obj_bd2->bd_consultar("SELECT val from m27t where (niv='$nivel')");
		if ($obj_bd2->numregistros > 0){
			$registro2 = $obj_bd2->bd_extraer();
			$val_niv=$registro2['val'];
		}

		$max_col	=trim($_POST['txtcol']);
		$org_aut	=($_POST['chkorg']);

		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd2 = new data();	
		@session_start();
		$usu=$_SESSION['ced_pro'];
	
		date_default_timezone_set("America/Bogota");
		$sql="SELECT cod_est FROM m10t WHERE (mat='1') and (can='') and (gru='$gru') order by ape_est, nom_est";
		$obj_bd->bd_consultar($sql);
		if ($obj_bd->numregistros > 0){
			$max_fil=($obj_bd->numregistros - $obj_bd->numregistros % $max_col) / $max_col;
			if(($obj_bd->numregistros % $max_col)!=0){
				$max_fil++;
			}
			$modificar=0;
			$obj_bd1->bd_consultar("Select * from v35t where (gru='$gru')");
			if ($obj_bd1->numregistros > 0){
				$modificar=1;
				$registro1 = $obj_bd1->bd_extraer();
				$max_col_ant=$registro1['max_col'];

				$max_fil_ant=($obj_bd->numregistros - $obj_bd->numregistros % $max_col_ant) / $max_col_ant;
				if(($obj_bd->numregistros % $max_col_ant)!=0){
					$max_fil_ant++;
				}

				$condicion 	= "gru='$gru'";
				$valores	= "max_col='$max_col', org_aut='$org_aut'";
				$obj_bd1->bd_modificar_cond("v35t",$valores,$condicion);
				$texto='MODIFICACIÓN DE GRUPO. \\n \\n El grupo se ha modificado de forma satisfactoria';

				if($max_col>$max_col_ant){
					//tenemos más filas en el salón y por ende menos estudiantes por fila
					for($i=($max_fil+1);$i<=$max_fil_ant;$i++){
						for($j=1;$j<=$max_col_ant;$j++){
							$condicion 	= "gru='$gru' and col='$j' and fil='$i'";
							$obj_bd1->bd_eliminar_cond("v34t",$condicion);
						}
					}

				}else{
					if($max_col<$max_col_ant){
						//tenemos menos filas en el salón y por ende más estudiantes por fila
						for($j=($max_col+1);$j<=$max_col_ant;$j++){
							for($i=1;$i<=$max_fil_ant;$i++){
								$condicion 	= "gru='$gru' and col='$j' and fil='$i'";
								$obj_bd1->bd_eliminar_cond("v34t",$condicion);
							}
						}

					}
				}
			}else{
				$campos 	= "gru, max_col, ced_mae, org_aut"; 
				$valores	= "'$gru', '{$max_col}', '$usu', '$org_aut'"; 
				$obj_bd1->bd_insertar("v35t",$campos,$valores);

				$texto='CREACIÓN DE GRUPO. \\n \\n El grupo se ha agregado de forma satisfactoria';
			}
			/*$condicion 	= "gru='$gru'";
			$obj_bd1->bd_eliminar_cond("v34t",$condicion);*/
			
			$k=0;
			$col=1;
			$fil=1;
			while ($k<$obj_bd->numregistros){
				$registro = $obj_bd->bd_extraer();
				$cod_est=$registro[0];
				if($modificar==1){
					$obj_bd1->bd_consultar("Select * from v34t where (cod_est='$cod_est') limit 1");
					if ($obj_bd1->numregistros == 0){
						for($j=1;$j<=$max_col;$j++){
							for($i=1;$i<=$max_fil;$i++){
								$obj_bd1->bd_consultar("Select * from v34t where (gru='$gru') and (col='$j') and (fil='$i') limit 1");
								if ($obj_bd1->numregistros == 0)
								{
									$campos 	= "gru, val_niv, col, fil, cod_est, ced_mae";
									$valores	= "'$gru', '$val_niv', '$j', '$i', '$cod_est', '$usu'";
									$obj_bd1->bd_insertar("v34t",$campos,$valores);

									goto seguir;
								}
							}
						}
						seguir:
					}
				}else{
					if($org_aut=='1'){
						$campos 	= "gru, val_niv, col, fil, cod_est, ced_mae";
						$valores	= "'$gru', '$val_niv', '$col', '$fil', '$cod_est', '$usu'";
						$obj_bd1->bd_insertar("v34t",$campos,$valores);

						$col++;
						if($col>$max_col){
							$fil++;
							$col=1;
						}
					}
				}
				$k++;
			}
			
		}		

		
		$obj_fun= new functions();
		print "<script>alert('".$texto."')</script>";
		$pag='academico_mapa_grupo';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."&g=".$gru."'</script>";		
	}

	function academico_valoraciones_resumen_areas($portal){
		$obj_fun= new functions();
		$pag1="class/exp_word_res_are.php?cp=".$_REQUEST['cp'];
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
		$pag="academico_valoraciones";
		$texto="<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
		return $texto;
	}


	function academico_recibido_informe_parcial_confirmar(){
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun = new functions();
		$id	=$obj_fun->decrypt($_REQUEST['id']);
		$per=$_REQUEST['per'];
		
		$obj_bd = new data ();
		$condicion="id='".$id."'";
		$valores="con_rec = '1', fec_rec='$fec', hor_rec='$hor'";
		$obj_bd->bd_modificar_cond("v52t_".$per,$valores,$condicion);

		$texto='Recibido! \\n \\n Se ha confirmado el Recibido.';
		
		print "<script>alert('".$texto."')</script>";
		print "<script>window.close();</script>";					
		return;		
	}
}
?>