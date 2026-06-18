<?php
class registro_desarrollo extends sources
{
	function desarrollo_remisiones_estudiantes()
	{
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
		$pag=$obj_fun->encrypt('desarrollo_remisiones_estudiantes');
		$pag1=$obj_fun->encrypt('desarrollo_remisiones_estudiantes_crear');

		$cp="";

		$texto="<div id='superior_lista'>";
		$texto.="<div id='superior_lista_boton1'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag1&quot;)'><i class='fa fa-plus fa-fw'></i> Crear</button></div>";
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
			$texto.="<div id='encabezado_lista'><h2>Remisiones Sin Atender $ano</h2></div>";
		}
		else
		{
			$texto.="<div id='encabezado_lista'><h2>Remisiones Sin Atender Filtradas por $letra $ano</h2></div>";
		}
		if($per_act=="1"){
			$fec_ini=date("Y-m-d",strtotime($ano."-01-01"));
		}else{
			$fec_ini=date("Y-m-d",strtotime($_SESSION["fin_".($per_act-1)]));		
		}
		$fec_fin=date("Y-m-d",strtotime($_SESSION["fin_".$per_act]));
		$dep="";
		//quiero mirar quien ingresa si es profesional o es maestro
		if($cat=="maestros"){
			if(($tip=='0')||($tip=='1')){  //maestro normal
				$sql="SELECT id, fec_rem, gru, dep, cod_est, nom_est FROM v25t where (nom_est like '".$letra."%') and (est='0') and (ced_mae='$ced_pro') order by fec_rem, gru";
			}else{
				if($tip=="2"){  //desarrollo humano o maestro de pastoral
					$obj_bd = new data ();
					$obj_bd->bd_consultar("Select * from m20t where (ced_pro='$ced_pro')");
					if ($obj_bd->numregistros>0)
					{
						$registro=$obj_bd->bd_extraer();
						if(strpos(trim($registro['car']), "Psicólo")===false){
							if(strpos(trim($registro['car']), "Psicolo")===false){
								if(strpos(trim($registro['car']), "Fonoaud")===false){
									if(strpos(trim($registro['car']), "Psicope")===false){
										$dep="";
									}else{
										$dep="S";
									}
								}else{
									$dep="F";
								}
							}else{
								$dep="P";
							}
						}else{
							$dep="P";
						}
						
					}
				}else{
					if($tip=="3"){
						$dep="E";  //maestro de pastoral
						$sec=2;
					}else{
						if($tip=="4"){
							$dep="P') OR (dep='E";  //Desarrollo Humano y maestro de pastoral
							$sec=2;
						}
					}
				}
				switch($sec){
					case 0:
						$li="-4";$ls="5";
						break;
					case 1:
						$li="6";$ls="11";
						break;
					case 2:
						$li="-4";$ls="11";
						break;
				}
				$sql="SELECT v25t.id, fec_rem, v25t.gru, dep, cod_est, nom_est FROM (v25t INNER JOIN m03t ON v25t.gru=m03t.gru) where (dep='$dep') and (est='0') and ((niv>='".$li."') and (niv<='".$ls."')) order by fec_rem, niv, gru";
			}
		}else{
			if($cat=="empleados"){
				if($tip=="5"){  //enfermería
					$dep="R";
					$sec=2;
					$li="-4";$ls="11";
					$sql="SELECT v25t.id, fec_rem, v25t.gru, dep, cod_est, nom_est FROM (v25t INNER JOIN m03t ON v25t.gru=m03t.gru) where (dep='$dep') and (est='0') and ((niv>='".$li."') and (niv<='".$ls."')) order by fec_rem, niv, gru";
				}
			}
		}
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd->bd_consultar($sql);		
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:15%'><h4>Fecha</h4></div>
						 <div id='col2' style='width:10%'><h4>Grupo</h4></div>
						 <div id='col3' style='width:27%'><h4>Dependencia</h4></div>
						 <div id='col4' style='width:35%'><h4>Estudiante</h4></div>";
			if(($tip=="2")||($tip=="3")||($tip=="4")||($tip=="5")){			 
				$texto.="<div id='col5' style='width:3%'><img src='img/refresh.png' width='20' height='20' title='Señale un registro para ATENDER'></div>";
			}else{
				$texto.="<div id='col5' style='width:3%'><img src='img/modificar.png' width='20' height='20' title='Señale un registro para MODIFICAR'></div>
						 <div id='col6' style='width:3%'><img src='img/eliminar.png' width='20' height='20' title='Señale un registro para ELIMINAR'></div>";
			}
			$texto.="</li>";
			
			$pag=$obj_fun->encrypt('desarrollo_remisiones_estudiantes_editar');
			$pag1=$obj_fun->encrypt('desarrollo_remisiones_estudiantes_registrar');
			$pag2=$obj_fun->encrypt('desarrollo_remisiones_estudiantes_eliminar');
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
				$fec_rem=$registro["fec_rem"];
				$gru=$registro["gru"];
				$dep=$registro["dep"];
				$nom_est=$registro["nom_est"];
				switch ($dep){
					case "P":
						$dependencia="Psicología";
						break;
					case "F":
						$dependencia="Fonoaudiología";
						break;
					case "E":
						$dependencia="Pastoral";
						break;
					case "R":
						$dependencia="Enfermería";
						break;
					case "S":
						$dependencia="Psicopedagogía";
						break;					
				}
				
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							<div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.="";$texto.=">								
								<div id='col1' style='width:15%'>$fec_rem</div>
								<div id='col2' style='width:10%'>$gru</div>
								<div id='col3' style='width:27%'>$dependencia</div>
								<div id='col4' style='width:35%; text-align:left'>$nom_est</div>";
				if(($tip=="2")||($tip=="3")||($tip=="4")||($tip=="5")){
					$texto.="	<div id='col5' style='width:3%'><a href='page.php?p=$pag1&c=$idenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/refresh.png' width='20' height='20' title='Atender'></a></div>";
				}else{
					$texto.="	<div id='col5' style='width:3%'><a href='page.php?p=$pag&c=$idenc'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/modificar.png' width='20' height='20' title='Modificar Remisión'></a></div>
								<div id='col6' style='width:3%'><a href=# onclick='accion_registro(&quot;$pag2&quot;,&quot;$idenc&quot;,&quot;$mensaje&quot;,&quot;$cp&quot;)'><img id='icono_listado".$fila."_2' style='visibility : hidden;' class='ocultar' src='img/eliminar.png' width='20' height='20' title='Eliminar Remisión'></a></div>";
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

	function desarrollo_remisiones_estudiantes_crear()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$cedula=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		$cat=$_SESSION['categoria'];

		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());
		$per_act=$this->buscar_periodo();
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('desarrollo_remisiones_estudiantes_crear_citar');

		$texto="
		<div id='encabezado'><h2>Registro de remisiones $ano</h2></div>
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
				if($cat=="maestros"){
					if(($coo=="1")||($tip=="3")||($tip=="4")){
						$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");
					}else{
						if(($tip=="1")||($tip=="2")){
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
							}
						}else{
							$obj_bd->bd_consultar("SELECT v01t.gru, m03t.niv FROM v01t INNER JOIN m03t ON v01t.gru=m03t.gru WHERE (v01t.ced_pro='$cedula') and (est='1') GROUP BY v01t.gru, m03t.niv order by m03t.niv, v01t.gru");
						}
					}
				}else{
					if($cat=="empleados"){
						if($tip=="5"){
							$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");
						}
					}
				}
				if ($obj_bd->numregistros > 0){
					if($cat=="maestros"){
						if(($coo=="1")||($tip=="3")||($tip=="4")){
							$texto.="<select name='cbogrupos' id='cbogrupos'>
								 <option value='0'>Seleccione un grupo...</option>";
						}else{
							if(($tip=="1")||($tip=="2")){
								$texto.="<select name='cbogrupos' id='cbogrupos'>
								 		 <option value='0'>Seleccione un grupo...</option>";
							}else{
								$texto.="<select name='cbogrupos' id='cbogrupos' onChange='cargaContenido(this.id,&quot;$cedula&quot;)'>
											  <option value='0'>Seleccione un grupo...</option>";
							}
						}
					}else{
						if($cat=="empleados"){
							if($tip=="5"){
								$texto.="<select name='cbogrupos' id='cbogrupos'>
								 <option value='0'>Seleccione un grupo...</option>";
							}
						}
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
						<label for='cboasignaturas'>Remite:</label>
						<select disabled='disabled' name='cboasignaturas' id='cboasignaturas'>";
						if($coo=="1"){
							$texto.="<option value='102'>Coordinación Académica</option>";
						}else{
							switch ($tip) {
								case '1':
									$texto.="<option value='100'>Coordinación de Sección</option>";
									break;
								case '2':
									$texto.="<option value='101'>Desarrollo Humano</option>";
									break;
								case '3':
								case '4':
									$texto.="<option value='103'>Pastoral</option>";
									break;
								case '5':
									$texto.="<option value='105'>Enfermer&iacute;a</option>";
									break;
								default:
									$texto.="<option value='0'>Seleccione una asignatura...</option>";
									break;
							}
						}
				$texto.="</select>
					</li>					
					<li><br></li>
					<li style='text-align: center;'>
						<button type='button' class='bot_for' id='citar' onclick='validar_all_cbo(&quot;$pag&quot;,this.id)'><i class='fas fa-address-book'></i> Remisión</button>
					</li>";
		$texto.="</ul>
			</div>			
		    			
		</form>";		
		return $texto;			   
	}

	function desarrollo_remisiones_estudiantes_crear_citar(){
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		$tip=$_SESSION['tip'];
		$cat=$_SESSION['categoria'];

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
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());
		
		if($coo=="1"){
			$nom_asi="Coordinación Académica";
		}else{
			switch ($tip) {
				case '1':
					$nom_asi="Coordinación de Sección";
					break;
				case '2':
					$nom_asi="Desarrollo Humano";
					break;
				case '3':
				case '4':
					$nom_asi="Pastoral";
					break;
				case '5':
					$nom_asi="Enfermería";
					break;
				default:
					$obj_bd = new data ();
					$obj_bd->bd_consultar("Select * from m05t where (cod='$asi')");
					if ($obj_bd->numregistros > 0)
					{		
						$registro = $obj_bd->bd_extraer();
						$nom_asi=$registro['des'];
					}
					break;
			}
		}
		$texto .= "
		<div id='encabezado'><h2>Remisiones $ano</h2></div>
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
					<label for='txtasi2'>Remite</label>
					<input type='text' id='txtasi2' value='".$asi." ".$nom_asi."' name='txtasi2' required disabled='disabled'/>
				</li>
			</ul>
		</div>";

		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data ();
		$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (gru='$gru') and (mat='1') and (can='') order by ape_est, nom_est");
		if ($obj_bd->numregistros>0)
		{
			$texto.="<li>
						<div id='col1' style='width:3%'><h4>N°</h4></div>
						<div id='col2' style='width:6%'><h4>Cod</h4></div>
						<div id='col3' style='width:43%'><h4>Apellidos</h4></div>
						<div id='col4' style='width:43%'><h4>Nombres</h4></div>
					</li>";
			
			$pag=$obj_fun->encrypt('desarrollo_remisiones_estudiantes_crear_citar_formulario');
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

	function desarrollo_remisiones_estudiantes_crear_citar_formulario()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$coo=$_SESSION['coo'];
		$cat=$_SESSION['categoria'];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$codenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$cod=$obj_fun->decrypt($codenc);

		$var_cp=explode(";",$_REQUEST['cp']);
		
		$obj_bd = new data ();
		if($coo=="1"){
			$nom_asi="Coordinación Académica";
		}else{
			switch ($tip) {
				case '1':
					$nom_asi="Coordinación de Sección";
					break;
				case '2':
					$nom_asi="Desarrollo Humano";
					break;
				case '3':
				case '4':
					$nom_asi="Pastoral";
					break;
				case '5':
					$nom_asi="Enfermería";
					break;
				default:
					
					$obj_bd->bd_consultar("SELECT * from m05t where (cod='{$var_cp[2]}')");
					if ($obj_bd->numregistros>0)
					{
						$registro = $obj_bd->bd_extraer();
						$nom_asi = $registro['des'];
					}
					break;
			}
		}
		$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (cod_est='$cod')");
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
			$ape_est=$registro['ape_est'];
			$nom_est=$registro['nom_est'];
		}
		$dep="";
		$acompanante=0;
		if($tip=="2"){
			$acompanante=1;
			$obj_bd->bd_consultar("Select * from m20t where (ced_pro='$ced')");
			if ($obj_bd->numregistros>0)
			{
				$registro=$obj_bd->bd_extraer();
				if(strpos(trim($registro['car']), "Psicólo")===false){
					if(strpos(trim($registro['car']), "Psicolo")===false){
						if(strpos(trim($registro['car']), "Fonoaud")===false){
							if(strpos(trim($registro['car']), "Psicope")===false){
								$dep="";
							}else{
								$dep="S";
							}
						}else{
							$dep="F";
						}
					}else{
						$dep="P";
					}
				}else{
					$dep="P";
				}
			}
		}else{
			if(($tip=='3')||($tip=='4')){
				$acompanante=1;
				$dep="E";
				$dependencia="Pastoral";
			}else{
				if($tip=='5'){
					$acompanante=1;
					$dep="R";
					$dependencia="Enfermería";
				}
			}
		}
		$pag=$obj_fun->encrypt("desarrollo_remisiones_estudiantes_editar_guardar");
		$texto="
			<form action='page.php?p=$pag' method='post'  name='frm_formulario' id='frm_formulario'>
				<input type='hidden' id='txtnue' name='txtnue' value='{$obj_bd->numregistros}'>
				<input type='hidden' id='txtaco' name='txtaco' value='{$acompanante}'>
				<input type='hidden' name='txtcp' id='txtcp' value='{$_REQUEST['cp']}'>
				<input type='hidden' id='txtedi' name='txtedi' value='0'>";
		if($acompanante==0){		
			$texto.="<div id='encabezado'><h2>Remisi&oacute;n a ".strtoupper($this->nom_aco_int)." ESTUDIANTES $ano</h2></div>";
		}else{
			$texto.="<div id='encabezado'><h2>Registro de Atenci&oacute;n a ESTUDIANTES $ano</h2></div>";
		}
		$texto.="<div id='formulario' style='width: 75%; display:inline-block;'>
					<ul>
						<li>
							<label for='txtcod'>Código:</label>
							<input type='text' id='txtcod' name='txtcod' placeholder='00' title='Ej: 01' maxlength='2' pattern='[0-9]{2}' value='{$cod}' readonly/>
						</li>
						<li>
							<label for='txtnom'>Nombre:</label>
							<input type='text' id='txtnom' name='txtnom' title='Nombre del Estudiante' maxlength='255' value='".$ape_est." ".$nom_est."' readonly/>
						</li>";
						$texto.="
						<li>
							<label for='txtasi'>Remite:</label>
							<input type='text' id='txtasi' name='txtasi' title='Quien Remite' maxlength='255' value='".$var_cp[2]." ".$nom_asi."' readonly/>
						</li>";
						
						$texto.="						
						<li>
							<label for='txtfec'>Fecha:</label>
							<input type='date' id='txtfec' name='txtfec' title='Fecha de la remisión' maxlength='255' value='{$fec}' ";if($tip<2){$texto.="readonly";}$texto.="/>
						</li>
						<li>
							<label for='txtdep'>Remitir A:</label>";
							$texto.="
							<select id='txtdep' name='txtdep' onChange='validar_atencion(this.id,&quot;$dep&quot;);' required>
								<option value='P' ";if($dep=="P"){$texto.="selected";}$texto.="/>Psicología</option>
								<option value='F' ";if($dep=="F"){$texto.="selected";}$texto.="/>Fonoaudiología</option>
								<option value='E' ";if($dep=="E"){$texto.="selected";}$texto.="/>Pastoral</option>
								<option value='R' ";if($dep=="R"){$texto.="selected";}$texto.="/>Enfermería</option>
								<option value='S' ";if($dep=="S"){$texto.="selected";}$texto.="/>Psicopedagogía</option>
							</select>";
						$texto.="
						</li>";
			if($acompanante==0){
				$texto.="<input type='hidden' id='txtsol' name='txtsol' value='0'>";
			}else{
				$texto.="<li>
							<label for='txtsol'>Solicitado por:</label>
							<select id='txtsol' name='txtsol' title='Solicitado por'>
								<option value='1' Selected/>Profesional Tratante</option>
								<option value='2' />Estudiante</option>
								<option value='3' />Padre de Familia / Acudiente</option>
								<option value='4' />Compañero(a) / Amigo(a)</option>
							</select>
						</li>";
			}
			$requerido = "";
			if($_SESSION['cargo']!="Desarrollo Humano"){
				$requerido = "";
			}				
			$texto.="	<li>
							<label for='txtmot' style='vertical-align:top;'>Motivo:</label>
							<textarea id='txtmot' name='txtmot' Title='Motivo de Consulta' placeholder='Motivo de Consulta' ".$requerido."></textarea>
						</li>						
						<li>
							<label for='txtcon_obs' style='vertical-align:top;'>Conductas Observadas:</label>
							<textarea id='txtcon_obs' name='txtcon_obs' Title='Conductas Observadas' placeholder='Conductas Observadas' ".$requerido."></textarea>
						</li>						
						<li>
							<label for='txtest_uti' style='vertical-align:top;'>Estrategias Utilizadas:</label>
							<textarea id='txtest_uti' name='txtest_uti' Title='Estrategias Utilizadas' placeholder='Estrategias Utilizadas' ".$requerido."></textarea>
						</li>						
						<li><br></li>
					</ul>
				</div>
				<div id='foto_formulario'>
					<div id='foto' style='position:relative'>
						<img src='img/fotos_".$_SESSION['ie']."/".$cod.".JPG' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
					</div>";
		if(($_SESSION['cargo']=="Enfermería")||($_SESSION['cargo']=="Desarrollo Humano")){
			$texto.="<br>
					<button type='button' class='bot_for' id='btnhistoria_estudiante' onclick='mostrar_historia_clinica(&quot;$cod&quot;,&quot;".$ape_est." ".$nom_est."&quot;)' style='visibility : visible;' title='Mostrar Historia'><i class='fas fa-user-md'></i> Historia Clínica</button>
					<br><br>
					<button type='button' class='bot_for' id='btncontactos_estudiante' onclick='mostrar_contactos_estudiante(&quot;$cod&quot;,&quot;".$ape_est." ".$nom_est."&quot;)' style='visibility : visible;' title='Mostrar Contactos'><i class='fas fa-user-md'></i> Datos Contacto</button>
					<br>";
		}
		$texto.="</div>";
		if($acompanante==0){
			$texto.="
				<div id='formulario_atencion' style='display: none;'>";	
		}else{
			$texto.="
				<div id='formulario_atencion' style='display: block;'>";
		}
		$texto.="	
				<div id='encabezado'><h2>Registro de Atención</h2></div>
				<div id='formulario'>
					<ul>
						<li>
							<label for='chkasi'>Atendido:</label>
							<input type='checkbox' id='chkasi' name='chkasi' title='Active si fue atendido' value='1' checked/><label for='chkasi' id='lblchkasi' title='Active si fue atendido'><span></span></label>
						</li>
						<li>
							<label for='txtfec_ate'>Fecha de Atención:</label>
							<input type='date' id='txtfec_ate' name='txtfec_ate' title='Fecha de atención' maxlength='255' value='{$fec}' ";if($acompanante!=0){$texto.=" required";}$texto.="/>
						</li>";
		if($_SESSION['cargo']=="Enfermería"){
			$texto.="	<div style='display: block'>";
		}else{
			$texto.="	<div style='display: none'>";
		}
		$texto.="		<li>
							<label for='chkinc'>Accidente/Incidente:</label>
							<input type='checkbox' id='chkinc' name='chkinc' value='1' onChange='mostrar_ocultar_datos_accidente()'/><label for='chkinc' id='lblchkinc' title='Active si corresponde a un Accidente o Incidente escolar'><span></span></label>
						</li>";
		$texto.="		<div id='div_inc' style='display: none'>
							<li>
								<label for='txthor_inc'>Hora del Incidente:</label>
								<input type='time' id='txthor_inc' name='txthor_inc' title='Hora del Incidente' value='{$hor}'/>
							</li>
							<li>
								<label for='txtlug_inc'>Lugar del Incidente:</label>
								<input type='text' id='txtlug_inc' name='txtlug_inc' title='Lugar del Incidente' maxlength='255'/>
							</li>
							<li>
								<label for='txtdoc_res'>Docente Responsable:</label>";
								$obj_bd->bd_consultar("Select ced_pro, ape_pro, nom_pro from m02t order by nom_pro, ape_pro");
								if ($obj_bd->numregistros > 0){
									$texto.="<select name='txtdoc_res' id='txtdoc_res' title='Responsable de la zona de acompañamiento'/>";
									$texto.="<option value='' selected>Responsable de la zona de acompañamiento</option>";
									$i=1;
									while ($i<=$obj_bd->numregistros){
										$registro = $obj_bd->bd_extraer();
										$ced=$registro["ced_pro"];		  
										$ape1=$registro["ape_pro"];
										$nom1=$registro["nom_pro"];
										$coo=$registro["coo"];
										$nombre = $nom1." ".$ape1;

										$texto.="<option value='$ced'>$nombre</option>";
										
									    $i++;
									}
								}else{
									$texto.="<select name='txtdoc_res' id='txtdoc_res' disabled/>
												<option value='0' selected>No hay registros...</option>
									";
								}								
		$texto.="				</select>
							</li>
						</div>
						</div>						
						<li>
							<label for='chkper_con'>Confidencial:</label>
							<input type='checkbox' id='chkper_con' name='chkper_con' title='Permitir que Maestros consulten la observación.' value='1' checked/><label for='chkper_con' id='lblchkper_con' title='Permitir que Maestros consulten la observación.'><span></span></label>
						</li>
						<li>
							<label for='chkcor_dir'>Enviar Correo a Director de Curso:</label>
							<input type='checkbox' id='chkcor_dir' name='chkcor_dir' title='Notificar que fue atendido' value='1'/><label for='chkcor_dir' id='lblchkcor_dir' title='Notificar que fue atendido'><span></span></label>
						</li>
						<li>
							<label for='chkenv_cor'>Enviar Correo a Padres de Familia:</label>
							<input type='checkbox' id='chkenv_cor' name='chkenv_cor' title='Notificar que fue atendido' value='1'/><label for='chkenv_cor' id='lblchkenv_cor' title='Notificar que fue atendido'><span></span></label>
						</li>
						";
		if($_SESSION['cargo']=="Enfermería"){
			$texto.="	<li>
							<label for='chkenv_obs'>Enviar Observación a Padres de Familia:</label>
							<input type='checkbox' id='chkenv_obs' name='chkenv_obs' title='Enviar la observación de la atención a los padres de familia' value='1'/><label for='chkenv_obs' id='lblchkenv_obs' title='Enviar la observación de la atención a los padres de familia'><span></span></label>
						</li>";
		}else{
			$texto.="	<input type='hidden' name='chkenv_obs' id='chkenv_obs' value=''>";
		}
		$texto.="		<li>
							<ul id='impresion' style='border: 2px solid;'>
								<li>
									<label for='txtcla0'>Situaci&oacute;n Acompa&ntilde;ada 1:</label>
									<select id='txtcla0' name='txtcla0' onChange='Agregar_opcion_select(this.id)' ";if($acompanante!=0){$texto.=" required";}$texto.=">
										  <option value=''>Seleccione una opción</option>
										  <option value='-'>Agregar ...</option>";
								$obj_bd3 = new data ();
								$obj_bd3->bd_consultar("SELECT cla FROM v26t where (dep='$dep') group by cla order by cla");				
								if ($obj_bd3->numregistros > 0){
									$mat_imp="";	
									$j=0;
									while ($j<$obj_bd3->numregistros){
										$registro3 = $obj_bd3->bd_extraer();		  
										$cla=trim($registro3["cla"]);
										$mat_imp.=$cla.";";
										$texto.="<option value='$cla'>$cla</option>";
										$j++;
									}
								}
								$texto.="
									</select>
									<input type='hidden' id='chk0' name='chk0' value='1'>
								</li>
							</ul>
							<button type='button' class='bot_for' name = 'agregar' onclick='impresion_crear(&quot;$mat_imp&quot;)'><i class='fa fa-plus fa-fw'></i> Agregar</button>
							<input id='txtcon' name='txtcon' type='hidden' value='1'/>
						</li>
						<li>
							<label for='txtobs' style='vertical-align:top;'>Observaciones/Seguimiento:</label>
							<textarea id='txtobs' name='txtobs' Title='Observación del profesional' placeholder='Observación del profesional' ";if($acompanante!=0){$texto.=" required";}$texto.="></textarea>
						</li>
						<li>
							<label for='chktie_com'>Queda un compromiso:</label>
							<input type='checkbox' id='chktie_com' name='chktie_com' title='Active si queda un compromiso' value='1' onChange='mostrar_ocultar_compromiso()'/><label for='chktie_com' id='lblchktie_com' title='Active si queda un compromiso'><span></span></label>
						</li>
						<div id='compromiso' style='display: none;'>
						<li>
							<label for='txtcom' style='vertical-align:top;'>Compromisos:</label>
							<textarea id='txtcom' name='txtcom' Title='Compromisos Adquiridos' placeholder='Compromisos Adquiridos'></textarea>
						</li>
						<li>
							<label for='txtfec_cum_com'>Vencimiento del Compromiso:</label>
							<input type='date' id='txtfec_cum_com' name='txtfec_cum_com' title='Fecha de cumplimiento del compromiso' maxlength='255' value='{$fec}'/>
						</li>
						</div>
						<li><br></li>
					</ul>
				</div>
				</div>
				<div id='formulario'>
					<ul>
						<li>
							<button type='submit' class='bot_for' name='btnenviar' id='btnenviar'><i class='fas fa-save'></i>  Enviar / Guardar</button>
						</li>
						<li><br></li>
					</ul>
				</div>";
		if($acompanante==0){
			$texto.="
				<div id='formulario_atencion2' style='display: none;'";	
		}else{
			$texto.="
				<div id='formulario_atencion2' style='display: block;'";
		}
		$texto.="	
				<div id='formulario'>
					<ul>
						<li>
							<button type='button' class='bot_for' id='btnmostrar' onclick='mostrar_display(&quot;historia&quot;)' style='visibility : visible;' title='Mostrar Historia'><i class='fas fa-eye'></i> Historial de Atención</button>
							<button type='button' class='bot_for' id='btnocultar' onclick='ocultar_display(&quot;historia&quot;)' style='visibility : hidden;' title='Ocultar Historia'><i class='fas fa-eye-slash'></i> Historial de Atención</button>
						</li>
					</ul>
				</div>
				<div id='historia' style='display : none;'>
					<div id='encabezado'><h2>Histórico de Atención</h2></div>
					<div id='listado' style='width:95%;'>
						<ul>
							<li>
								<div id='col0' style='width:13%'><h4>Fecha Atención</h4></div>
								<div id='col1' style='width:10%'><h4>Dependencia</h4></div>
								<div id='col2' style='width:42%'><h4>Observaciones</h4></div>
								<div id='col3' style='width:30%'><h4>Compromisos</h4></div>
							</li>
						</ul>
					</div>
				
					<div id='formulario' style='width:95%;'>
						<ul id='detalle1'>";
						$continuar=true;
						$ano1=$ano;
						while($continuar==true){
							$obj_bd3 = new data ();
							$obj_bd3->bd_base($obj_bd3->bdatos_pacad.$ano1);
							$obj_bd1 = new data ();
							$obj_bd1->bd_base($obj_bd1->bdatos_pacad.$ano1);

							$obj_bd3->bd_consultar("SELECT * FROM v25t where (cod_est='$cod') and (est='1') order by fec_rem DESC","1");
							if($obj_bd3->conectado){
								if ($obj_bd3->numregistros > 0){	
									$j=0;
									while ($j<$obj_bd3->numregistros){
										$registro3 = $obj_bd3->bd_extraer();
										$fec_ate=date("Y-m-d",strtotime($registro3["fec_ate"]));
										$fec_cre=date("Y-m-d",strtotime($registro3["fec_cre"]));
										$hor_cre=date("H:i",strtotime($registro3["hor_cre"]));
										$id_rem=$registro3['id'];		  
										$dep2=$registro3['dep'];
										$obs=$registro3['obs'];
										$com=$registro3['com'];
										$fec_cum_com=$registro3['fec_cum_com'];
										switch ($dep2) {
											case 'P':
												$dependencia='Psicología';
												break;
											case 'F':
												$dependencia='Fonoaudiología';
												break;
											case 'E':
												$dependencia='Pastoral';
												break;
											case 'R':
												$dependencia='Enfermería';
												break;
											case 'S':
												$dependencia='Psicopedagogía';
												break;
										}
										$sit_aco="";
										$sql="Select * from v26t where (id_rem='$id_rem')";
										$obj_bd1->bd_consultar($sql);
										if ($obj_bd1->numregistros>0)
										{
											$k=1;
											while ($k<=($obj_bd1->numregistros))
											{
												$registro1 = $obj_bd1->bd_extraer();
												$cla = ($registro1['cla']);
												
												$sit_aco.=$cla.". ";
												$k++;
											}
										}												
										$texto.="
										
										<li style='border-style: solid; border-width: 2px;'>
										<div>
											<input style='width: 13%;vertical-align:top;' type='date' id='txtfec_rem_".$j."' name='txtfec_rem_".$i."' value='{$fec_ate}' readonly/>
											<input style='width: 10%;vertical-align:top;' type='text' id='txtdep_".$j."' name='txtdep_".$i."' value='{$dependencia}' readonly/>
											<textarea style='width: 42%;' id='txtobs_' name='txtobs_".$j."' Title='Observación del profesional' readonly>$obs</textarea>
											<textarea style='width: 30%;' id='txtcom_' name='txtcom_".$j."' Title='Compromiso' readonly>";if($com!=""){$texto.=$fec_cum_com.". ".$com;}$texto.="</textarea>
										</div>
										<div style='padding: 5px;'>
											<input style='width: 100%;vertical-align:top;' type='text' id='txtsit_aco_".$j."' name='txtsit_aco_".$i."' value='{$sit_aco}' readonly/>
										</div>
										<div style='padding: 5px;'>
											<div id='col0' style='width:15%; display:inline-block'><h4>Fecha y Hora del Registro en Plataforma</h4></div>
											<input style='width: 80%; display:inline-block;vertical-align:top;' type='text' id='txtsit_aco_".$j."' name='txtsit_aco_".$i."' value='".$fec_cre." ".$hor_cre."' readonly/>
										</div>
										</li><br><br>";
										$j++;
									}
								}
								
								$ano1--;
							}else{
								$continuar=false;
							}
						}
						$_SESSION['ano_lec']=$ano;
			$texto.="	</ul>
					</div>
					<div id='encabezado'><h2></h2></div>
				</div>
				</div>";
		
		$texto.="
			</form>";

		return $texto;	
	}

	function desarrollo_remisiones_estudiantes_editar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$per=$this->buscar_periodo();
		$tip=$_SESSION['tip'];
		$coo=$_SESSION['coo'];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$idenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$id=$obj_fun->decrypt($idenc);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from v25t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$fec=date("Y-m-d",strtotime($r['fec_rem']));
			$gru=$r['gru'];
			$asi=$r['cod_asi'];
			$cod=$r['cod_est'];
			$dep=$r['dep'];
			$mot=$r['mot'];
			$con_obs=$r['con_obs'];
			$est_uti=$r['est_uti'];
			$sol=$r['sol'];

			$cp=$gru.";".$per.";".$asi.";";

			if($coo=="1"){
				$nom_asi="Coordinación Académica";
			}else{
				switch ($tip) {
					case '1':
						$nom_asi="Coordinación de Sección";
						break;
					case '2':
						$nom_asi="Desarrollo Humano";
						break;
					case '3':
						$nom_asi="Pastoral";
						break;
					case '5':
						$nom_asi="Enfermería";
						break;
					default:
						$obj_bd1 = new data ();
						$obj_bd1->bd_consultar("Select * from m05t where (cod='$asi')");
						if ($obj_bd1->numregistros > 0)
						{		
							$registro1 = $obj_bd1->bd_extraer();
							$nom_asi=$registro1['des'];
						}
						break;
				}
			}
			$obj_bd1 = new data ();
			$obj_bd1->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (m10t.cod_est='$cod')");
			if ($obj_bd1->numregistros>0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$ape_est=$registro1['ape_est'];
				$nom_est=$registro1['nom_est'];
			}
			$acompanante=0;
			$pag=$obj_fun->encrypt("desarrollo_remisiones_estudiantes_editar_guardar");
			$texto="
				<div id='encabezado'><h2>Modificar Remisión a Desarrollo Humano $ano</h2></div>
				<div id='formulario' style='width: 75%; display:inline-block;'>	
					<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>				
						<input type='hidden' id='txtid' name='txtid' value='{$id}'>
						<input type='hidden' id='txtaco' name='txtaco' value='{$acompanante}'>
						<input type='hidden' id='txtedi' name='txtedi' value='1'>
						<input type='hidden' name='txtcp' id='txtcp' value='{$cp}'>
						<ul>
							<li>
								<label for='txtcod'>Código:</label>
								<input type='text' id='txtcod' name='txtcod' placeholder='00' title='Ej: 01' maxlength='2' pattern='[0-9]{2}' value='{$cod}' readonly/>
							</li>
							<li>
								<label for='txtnom'>Nombre:</label>
								<input type='text' id='txtnom' name='txtnom' title='Nombre del Estudiante' maxlength='255' value='".$ape_est." ".$nom_est."' readonly/>
							</li>
							<li>
								<label for='txtasi'>Asignatura:</label>
								<input type='text' id='txtasi' name='txtasi' title='Asignatura' maxlength='255' value='".$var_cp[2]." ".$nom_asi."' readonly/>
							</li>						
							<li>
								<label for='txtfec'>Fecha:</label>
								<input type='date' id='txtfec' name='txtfec' title='Fecha de la remisión' maxlength='255' value='{$fec}' readonly/>
							</li>
							<li>
								<label for='txtdep'>Remitir A:</label>
								<select id='txtdep' name='txtdep'>
									<option value='P' ";if($dep=="P"){$texto.="selected";}$texto.="/>Psicología</option>
									<option value='F' ";if($dep=="F"){$texto.="selected";}$texto.="/>Fonoaudiología</option>
									<option value='E' ";if($dep=="E"){$texto.="selected";}$texto.="/>Pastoral</option>
									<option value='R' ";if($dep=="R"){$texto.="selected";}$texto.="/>Enfermería</option>
									<option value='S' ";if($dep=="S"){$texto.="selected";}$texto.="/>Psicopedagogía</option>
								</select>
							</li>
							<input type='hidden' id='txtsol' name='txtsol' value='0'>
							<li>
								<label for='txtmot' style='vertical-align:top;'>Motivo:</label>
								<textarea id='txtmot' name='txtmot' Title='Motivo de Consulta' placeholder='Motivo de Consulta'>$mot</textarea>
							</li>						
							<li>
								<label for='txtcon_obs' style='vertical-align:top;'>Conductas Observadas:</label>
								<textarea id='txtcon_obs' name='txtcon_obs' Title='Conductas Observadas' placeholder='Conductas Observadas'>$con_obs</textarea>
							</li>						
							<li>
								<label for='txtest_uti' style='vertical-align:top;'>Estrategias Utilizadas:</label>
								<textarea id='txtest_uti' name='txtest_uti' Title='Estrategias Utilizadas' placeholder='Estrategias Utilizadas'>$est_uti</textarea>
							</li>						
							<li><br></li>
							<input type='hidden' id='chkinc' name='chkinc' value=''>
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
					</div>";
			if(($_SESSION['cargo']=="Enfermería")||($_SESSION['cargo']=="Desarrollo Humano")){
				$texto.="<br>
						<button type='button' class='bot_for' id='btnhistoria_estudiante' onclick='mostrar_historia_clinica(&quot;$cod&quot;,&quot;".$ape_est." ".$nom_est."&quot;)' style='visibility : visible;' title='Mostrar Historia'><i class='fas fa-user-md'></i> Historia Clínica</button>
						<br><br>
						<button type='button' class='bot_for' id='btncontactos_estudiante' onclick='mostrar_contactos_estudiante(&quot;$cod&quot;,&quot;".$ape_est." ".$nom_est."&quot;)' style='visibility : visible;' title='Mostrar Contactos'><i class='fas fa-user-md'></i> Datos Contacto</button>
						<br>";
			}
			$texto.="
				</div>";
		}
		return $texto;	
	}

	function desarrollo_remisiones_estudiantes_editar_guardar()
	{	
		@session_start();
		$ced 	 = $_SESSION['ced_pro'];
		$ape_pro = $_SESSION['ape_pro'];
		$nom_pro = $_SESSION['nom_pro'];
		$tip	 = $_SESSION['tip'];

		$obj_fun= new functions();

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		
		$edi 		=trim($_POST['txtedi']);
		$acompanante=trim($_POST['txtaco']);
		$cp			=trim($_POST['txtcp']);
		$var_cp     =explode(";",$cp);
		$fec_rem	=date("Y-m-d",strtotime($_POST['txtfec']));
		$cod		=trim($_POST['txtcod']);
		$nom_est	=trim($_POST['txtnom']);
		$dep		=trim($_POST['txtdep']);
		$mot		=trim($_POST['txtmot']);
		$con_obs	=trim($_POST['txtcon_obs']);
		$est_uti	=trim($_POST['txtest_uti']);
		$sol 		=trim($_POST['txtsol']);
		$est 		= '0';

		$inc 		= $_POST['chkinc'];
		if($inc=='1'){
			$hor_inc = trim($_POST['txthor_inc']);
			$lug_inc = trim($_POST['txtlug_inc']);
			$doc_res = trim($_POST['txtdoc_res']);
		}

		if($acompanante==1){
			$asi 		= $_POST['chkasi'];
			$env_cor 	= $_POST['chkenv_cor'];
			$per_con 	= $_POST['chkper_con'];
			$obs 		= $_POST['txtobs'];
			$tie_com	= $_POST['chktie_com'];
			$com 		= $_POST['txtcom'];
			$fec_cum_com= $_POST['txtfec_cum_com'];
			$fec_ate 	= $_POST['txtfec_ate'];
			$ced_pro 	= $ced;
			$est 		= '1';
		}

		if($edi=="1"){
			$id =trim($_POST['txtid']);
			
			$obj_bd = new data ();
			$condicion="id='$id'";
			$valores="fec_rem = '$fec_rem', dep = '$dep', mot = '$mot', con_obs = '$con_obs', est_uti = '$est_uti', sol='$sol', est = '$est'";
			if($acompanante==1){
				$valores.=", asi = '$asi', per_con = '$per_con', obs = '$obs', tie_com = '$tie_com', com = '$com', fec_cum_com = '$fec_cum_com', fec_ate = '$fec_ate', ced_pro = '$ced_pro'";
			}
			if($inc=='1'){
				$valores.=", inc='$inc', hor_inc='$hor_inc', lug_inc='$lug_inc', doc_res='$doc_res'";
			}
			$obj_bd->bd_modificar_cond("v25t",$valores,$condicion);

			$texto='REMISIÓN!. \\n \\n La remisión se ha modificado con éxito.';
		}else{
			$obj_bd1 = new data ();
			$obj_bd2 = new data ();

			$obj_bd1->bd_consultar("Select * from v25t where (cod_est='$cod') and (ced_mae='$ced') and (dep='$dep') and (est='0')");
			if ($obj_bd1->numregistros>0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$id=$registro1['id'];

				$obj_bd = new data ();
				$condicion="id='$id'";
				$valores="fec_rem = '$fec_rem', dep = '$dep', mot = '$mot', con_obs = '$con_obs', est_uti = '$est_uti', sol='$sol', est = '$est'";
				if($acompanante==1){
					$valores.=", asi = '$asi', per_con = '$per_con', obs = '$obs', tie_com = '$tie_com', com = '$com', fec_cum_com = '$fec_cum_com', fec_ate = '$fec_ate', ced_pro = '$ced_pro'";
				}
				if($inc=='1'){
					$valores.=", inc='$inc', hor_inc='$hor_inc', lug_inc='$lug_inc', doc_res='$doc_res'";
				}
				$obj_bd->bd_modificar_cond("v25t",$valores,$condicion);
				$texto='REMISIÓN!. \\n \\n Se ha encontrado una remisión para este estudiante hacia la misma dependencia y se ha modificado con éxito.';

			}else{
				$obj_bd = new data ();
				$campos="ced_mae, cod_asi, gru, cod_est, nom_est, fec_rem, dep, mot, con_obs, est_uti, sol, fec_cre, hor_cre, est";
				$valores="'$ced', '{$var_cp[2]}', '{$var_cp[0]}', '{$cod}', '{$nom_est}', '{$fec_rem}', '{$dep}', '{$mot}', '{$con_obs}', '{$est_uti}', '{$sol}', '$fec', '$hor', '$est'";
				if($inc=='1'){
					$campos.=", inc, hor_inc, lug_inc, doc_res";
					$valores.=", '$inc', '$hor_inc', '$lug_inc', '$doc_res'";
				}
				$texto='REMISIÓN!. \\n \\n La remisión se ha generado con éxito.';
				if($acompanante==1){
					$campos.=", asi, per_con, obs, tie_com, com, fec_cum_com, fec_ate, ced_pro";
					$valores.=", '$asi', '$per_con', '$obs', '$tie_com', '$com', '$fec_cum_com', '$fec_ate', '$ced_pro'";
					$texto='ATENCIÓN!. \\n \\n La atención se ha registrado con éxito.';

					switch ($dep) {
						case 'P':
							$dependencia = "Psicología";
							break;
						case 'F':
							$dependencia = "Fonoaudiología";
							break;
						case 'E':
							$dependencia = "Pastoral";
							break;
						case 'R':
							$dependencia = "Enfermería";
							break;
						case 'S':
							$dependencia = "Psicopedagogía";
							break;
					}

					if($_POST['chkasi']=="1"){
						if($_POST['chkenv_cor']=="1"){
							$cor_pad = "";
							$obj_bd2->bd_consultar("Select m12t.cor from m12t where (m12t.cod_est='$cod')");
							if ($obj_bd2->numregistros>0)
							{
								$registro2 = $obj_bd2->bd_extraer();
								$cor_pad = $registro2[0];
							}
							$cor_mad = "";
							$obj_bd2->bd_consultar("Select m13t.cor from m13t where (m13t.cod_est='$cod')");
							if ($obj_bd2->numregistros>0)
							{
								$registro2 = $obj_bd2->bd_extraer();
								$cor_mad = $registro2[0];
							}							

							$mensaje = "<img class='fade' alt='{$this->title}' src='".$this->web_pag."/img/identidad.png' /><br><br>";
							$mensaje .= "Apreciado padre de familia o acudiente,<br><br>";
							$mensaje .= "<b>".$nom_est."</b> fue atendido(a) el día ".$fec_ate." por la dependencia de ".$dependencia.".<br><br>";
							if($_POST['chkenv_obs']=='1'){
								$mensaje .= "Observación: ".$_POST['txtobs']."<br><br>";
							}
							$mensaje .= "Atentamente, <br><br>";
							$mensaje .= $this->confidencial;

							$asunto = 'Estudiante Atendido';

							$not_pad=false;							
							if($cor_pad!=""){
								$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje);
								if ($enviado){
									$not_pad=true;
									$campos.=", cor_pad";
									$valores.= ", '$cor_pad'";
								}
							}
							if($cor_mad!=""){
								$enviado=$obj_fun->enviar_email($cor_mad,$asunto,$mensaje);
								if ($enviado){
									$not_pad=true;
									$campos.=", cor_mad";
									$valores.= ", '$cor_mad'";
								}
							}
							if($not_pad){
								$texto.=', ha sido enviada la notificación a sus padres o acudientes';

							}
						}
						if($_POST['chkcor_dir']=="1"){
							$gru = "";
							$obj_bd2->bd_consultar("Select gru from m10t where (cod_est='$cod')");
							if ($obj_bd2->numregistros>0)
							{
								$registro2 = $obj_bd2->bd_extraer();
								$gru = $registro2[0];

								$ced_dir = "";
								$obj_bd2->bd_consultar("Select ced_pro from m03t where (gru='$gru')");
								if ($obj_bd2->numregistros>0)
								{
									$registro2 = $obj_bd2->bd_extraer();
									$ced_dir = $registro2[0];

									$cor_dir = "";
									$obj_bd2->bd_consultar("Select cor_pro from m02t where (ced_pro='$ced_dir')");
									if ($obj_bd2->numregistros>0)
									{
										$registro2 = $obj_bd2->bd_extraer();
										$cor_dir = $registro2[0];

										$mensaje = "<img class='fade' alt='{$this->title}' src='".$this->web_pag."/img/identidad.png' /><br><br>";
										$mensaje .= "Apreciado director de curso del grado $gru,<br><br>";
										$mensaje .= "<b>".$nom_est."</b> fue atendido(a) el día ".$fec_ate." por la dependencia de ".$dependencia.".<br><br>";
										$mensaje .= "Atentamente, <br><br>";
										$mensaje .= $this->confidencial;

										$asunto = 'Estudiante Atendido - '.$gru;

										$not_dir=false;							
										if($cor_dir!=""){
											$enviado=$obj_fun->enviar_email($cor_dir,$asunto,$mensaje);
											if ($enviado){
												$not_dir=true;
												$campos.=", cor_dir";
												$valores.= ", '$cor_dir'";
											}
										}
										if($not_dir){
											$texto.='y ha sido enviada la notificación a su director de curso';
										}
									}
								}
							}
						}
					}
				}
				$obj_bd->bd_insertar("v25t",$campos,$valores);
				if($acompanante==1){
					$obj_bd2 = new data ();
					$obj_bd2->bd_consultar("Select * from v25t where (ced_pro='$ced') and (est='1') order by id DESC");
					if ($obj_bd2->numregistros>0)
					{
						$registro2 = $obj_bd2->bd_extraer();
						$id=$registro2['id'];
						
						$can=$_POST["txtcon"];
						for($i=0;$i<$can;$i++){
							$cla=trim($_POST['txtcla'.$i]);
							if($_POST['chk'.$i]=='1'){
								if($cla!=""){
									$obj_bd2 = new data ();
									$campos="id_rem, cla, dep";
									$valores="'$id', '$cla', '{$dep}'";
									$obj_bd2->bd_insertar('v26t',$campos,$valores);
								}
							}
						}
					}
				}
			}
		}

		if($edi=="0"){
			print "<script>alert('".$texto."')</script>";
			$pag='desarrollo_remisiones_estudiantes_crear_citar';
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."&cp=".$cp."'</script>";			
		}else{
			print "<script>alert('".$texto."')</script>";
			$pag='desarrollo_remisiones_estudiantes';
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	
		}
		
		return $texto;
	}

	function desarrollo_remisiones_estudiantes_eliminar()
	{	
		@session_start();
		$ced 	 = $_SESSION['ced_pro'];
		$ape_pro = $_SESSION['ape_pro'];
		$nom_pro = $_SESSION['nom_pro'];
		$tip	 = $_SESSION['tip'];

		$obj_fun= new functions();
		$idenc=$_REQUEST['id'];
		$id=$obj_fun->decrypt($idenc);

		$per=$this->buscar_periodo();

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_bd = new data ();
		$condicion="id='$id'";
		$obj_bd->bd_eliminar_cond("v25t",$condicion);

		$texto='REMISIÓN!. \\n \\n La remisión se ha ELIMINADO con éxito.';

		print "<script>alert('".$texto."')</script>";
		$pag='desarrollo_remisiones_estudiantes';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	

		return $texto;
	}

	function desarrollo_remisiones_estudiantes_registrar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$per=$this->buscar_periodo();
		$tip=$_SESSION['tip'];
		$coo=$_SESSION['coo'];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$idenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$id=$obj_fun->decrypt($idenc);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from v25t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$fec_rem=date("Y-m-d",strtotime($r["fec_rem"]));
			$gru=$r['gru'];
			$asi=$r['cod_asi'];
			$cod=$r['cod_est'];
			$dep=$r['dep'];
			$mot=$r['mot'];
			$con_obs=$r['con_obs'];
			$est_uti=$r['est_uti'];
			$ced_mae=$r['ced_mae'];

			$cp=$gru.";".$per.";".$asi.";";

			switch($asi){
				case '100':
					$nom_asi='Coordinación de Sección';
					break;
				case '101':
					$nom_asi='Profesional Tratante';
					break;
				case '102':
					$nom_asi='Coordinación Académica';
					break;
				case '103':
					$nom_asi='Pastoral';
					break;
				case '105':
					$nom_asi='Enfermería';
					break;
				default:
					$obj_bd1 = new data ();
					$obj_bd1->bd_consultar("Select * from m05t where (cod='$asi')");
					if ($obj_bd1->numregistros > 0){		
						$registro1 = $obj_bd1->bd_extraer();
						$nom_asi=$registro1['des'];
					}
					break;
			}
			$obj_bd1 = new data ();
			$obj_bd1->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (cod_est='$cod')");
			if ($obj_bd1->numregistros>0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$ape_est=$registro1['ape_est'];
				$nom_est=$registro1['nom_est'];
			}

			$obj_bd1 = new data ();
			$obj_bd1->bd_consultar("Select ced_pro, ape_pro, nom_pro from m02t where (ced_pro='$ced_mae')");
			if ($obj_bd1->numregistros>0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$ape_pro=$registro1['ape_pro'];
				$nom_pro=$registro1['nom_pro'];
			}else{
				$obj_bd1->bd_consultar("Select ced_pro, ape_pro, nom_pro from m09t where (ced_pro='$ced_mae')");
				if ($obj_bd1->numregistros>0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$ape_pro=$registro1['ape_pro'];
					$nom_pro=$registro1['nom_pro'];
				}
			}

			$pag=$obj_fun->encrypt("desarrollo_remisiones_estudiantes_registrar_guardar");
			$texto="
			<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>
				<div id='encabezado'><h2>Remisión a Acompa&ntilde;amiento Integral $ano</h2></div>
				<div id='formulario' style='width: 75%; display:inline-block;'>
					<ul>
						<li>
							<label for='txtcod'>Código:</label>
							<input type='text' id='txtcod' name='txtcod' placeholder='00' title='Ej: 01' maxlength='2' pattern='[0-9]{2}' value='{$cod}' readonly/>
						</li>
						<li>
							<label for='txtnom'>Estudiante:</label>
							<input type='text' id='txtnom' name='txtnom' title='Nombre del Estudiante' maxlength='255' value='".$ape_est." ".$nom_est."' readonly/>
						</li>
						<li>
							<label for='txtnom_pro'>Remitido por:</label>
							<input type='text' id='txtnom_pro' name='txtnom_pro' title='Maestro que remite' maxlength='255' value='".$nom_pro." ".$ape_pro."' readonly/>
						</li>
						<li>
							<label for='txtasi'>Remite Desde:</label>
							<input type='text' id='txtasi' name='txtasi' title='Asignatura' maxlength='255' value='".$var_cp[2]." ".$nom_asi."' readonly/>
						</li>						
						<li>
							<label for='txtfec_rem'>Fecha:</label>
							<input type='date' id='txtfec_rem' name='txtfec_rem' title='Fecha de la remisión' maxlength='255' value='{$fec_rem}' readonly/>
						</li>
						<li>
							<label for='txtdep'>Remitido A:</label>
							<select id='txtdep' name='txtdep'>";
								if($dep=="P"){$texto.="<option value='P' selected/>Psicología</option>";}
								if($dep=="F"){$texto.="<option value='F' selected/>Fonoaudiología</option>";}
								if($dep=="E"){$texto.="<option value='E' selected/>Pastoral</option>";}
								if($dep=="R"){$texto.="<option value='R' selected/>Enfermería</option>";}
								if($dep=="S"){$texto.="<option value='S' selected/>Psicopedagogía</option>";}
							$texto.="</select>
						</li>
						<li>
							<label for='txtmot' style='vertical-align:top;'>Motivo:</label>
							<textarea id='txtmot' name='txtmot' Title='Motivo de Consulta' readonly>$mot</textarea>
						</li>						
						<li>
							<label for='txtcon_obs' style='vertical-align:top;'>Conductas Observadas:</label>
							<textarea id='txtcon_obs' name='txtcon_obs' Title='Conductas Observadas' readonly>$con_obs</textarea>
						</li>						
						<li>
							<label for='txtest_uti' style='vertical-align:top;'>Estrategias Utilizadas:</label>
							<textarea id='txtest_uti' name='txtest_uti' Title='Estrategias Utilizadas' readonly>$est_uti</textarea>
						</li>
					</ul>
				</div>";
			$texto.="
				<div id='foto_formulario'>
					<div id='foto' style='position:relative'>
						<img src='img/fotos_".$_SESSION['ie']."/".$cod.".JPG' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
					</div>";
		if(($_SESSION['cargo']=="Enfermería")||($_SESSION['cargo']=="Desarrollo Humano")){
			$texto.="<br>
					<button type='button' class='bot_for' id='btnhistoria_estudiante' onclick='mostrar_historia_clinica(&quot;$cod&quot;,&quot;".$ape_est." ".$nom_est."&quot;)' style='visibility : visible;' title='Mostrar Historia'><i class='fas fa-user-md'></i> Historia Clínica</button>
					<br><br>
					<button type='button' class='bot_for' id='btncontactos_estudiante' onclick='mostrar_contactos_estudiante(&quot;$cod&quot;,&quot;".$ape_est." ".$nom_est."&quot;)' style='visibility : visible;' title='Mostrar Contactos'><i class='fas fa-user-md'></i> Datos Contacto</button>
					<br>";
		}
		$texto.="
				</div>";

		$texto.="
				<div id='encabezado'><h2>Registro de Atención</h2></div>
				<div id='formulario'>
					<input type='hidden' id='txtid' name='txtid' value='{$id}'>
					<input type='hidden' id='txtedi' name='txtedi' value='1'>
					<input type='hidden' name='txtcp' id='txtcp' value='{$cp}'>
					<ul>
						<li>
							<label for='chkasi'>Atendido:</label>
							<input type='checkbox' id='chkasi' name='chkasi' title='Active si fue atendido' value='1' checked/><label for='chkasi' id='lblchkasi' title='Active si fue atendido'><span></span></label>
						</li>
						<li>
							<label for='txtfec_ate'>Fecha de Atención:</label>
							<input type='date' id='txtfec_ate' name='txtfec_ate' title='Fecha de atención' maxlength='255' value='{$fec}' required/>
						</li>						
							";
		if($_SESSION['cargo']=="Enfermería"){
			$texto.="	<div style='display: block'>";
		}else{
			$texto.="	<div style='display: none'>";
		}
		$texto.="		<li>
							<label for='chkinc'>Accidente/Incidente:</label>
							<input type='checkbox' id='chkinc' name='chkinc' value='1' onChange='mostrar_ocultar_datos_accidente()'/><label for='chkinc' id='lblchkinc' title='Active si corresponde a un Accidente o Incidente escolar'><span></span></label>
						</li>";
		$texto.="		<div id='div_inc' style='display: none'>
							<li>
								<label for='txthor_inc'>Hora del Incidente:</label>
								<input type='time' id='txthor_inc' name='txthor_inc' title='Hora del Incidente' value='{$hor}'/>
							</li>
							<li>
								<label for='txtlug_inc'>Lugar del Incidente:</label>
								<input type='text' id='txtlug_inc' name='txtlug_inc' title='Lugar del Incidente' maxlength='255'/>
							</li>
							<li>
								<label for='txtdoc_res'>Docente Responsable:</label>";
								$obj_bd->bd_consultar("Select ced_pro, ape_pro, nom_pro from m02t order by nom_pro, ape_pro");
								if ($obj_bd->numregistros > 0){
									$texto.="<select name='txtdoc_res' id='txtdoc_res' title='Responsable de la zona de acompañamiento'/>";
									$texto.="<option value='' selected>Responsable de la zona de acompañamiento</option>";
									$i=1;
									while ($i<=$obj_bd->numregistros){
										$registro = $obj_bd->bd_extraer();
										$ced=$registro["ced_pro"];		  
										$ape1=$registro["ape_pro"];
										$nom1=$registro["nom_pro"];
										$coo=$registro["coo"];
										$nombre = $nom1." ".$ape1;

										$texto.="<option value='$ced'>$nombre</option>";
										
									    $i++;
									}
								}else{
									$texto.="<select name='txtdoc_res' id='txtdoc_res' disabled/>
												<option value='0' selected>No hay registros...</option>
									";
								}								
		$texto.="				</select>
							</li>
						</div>
						</div>
						<li>
							<label for='chkcor_dir'>Enviar Correo a Director de Curso:</label>
							<input type='checkbox' id='chkcor_dir' name='chkcor_dir' title='Notificar que fue atendido' value='1'/><label for='chkcor_dir' id='lblchkcor_dir' title='Notificar que fue atendido'><span></span></label>
						</li>
						
						<li>
							<label for='chkenv_cor'>Enviar Correo a Padres de Familia:</label>
							<input type='checkbox' id='chkenv_cor' name='chkenv_cor' title='Notificar que fue atendido' value='1'/><label for='chkenv_cor' id='lblchkenv_cor' title='Notificar que fue atendido'><span></span></label>
						</li>";
		if($_SESSION['cargo']=="Enfermería"){
			$texto.="	<li>
							<label for='chkenv_obs'>Enviar Observación a Padres de Familia:</label>
							<input type='checkbox' id='chkenv_obs' name='chkenv_obs' title='Enviar la observación de la atención a los padres de familia' value='1'/><label for='chkenv_obs' id='lblchkenv_obs' title='Enviar la observación de la atención a los padres de familia'><span></span></label>
						</li>";
		}else{
			$texto.="	<input type='hidden' name='chkenv_obs' id='chkenv_obs' value=''>";
		}
		$texto.="		<li>
							<label for='chkper_con'>Confidencial:</label>
							<input type='checkbox' id='chkper_con' name='chkper_con' title='Permitir que Maestros consulten la observación.' value='1' checked/><label for='chkper_con' id='lblchkper_con' title='Permitir que Maestros consulten la observación.'><span></span></label>
						</li>
						<li>
							<ul id='impresion' style='border: 2px solid;'>
								<li>
									<label for='txtcla0'>Situaci&oacute;n Acompa&ntilde;ada 1:</label>
									<select id='txtcla0' name='txtcla0' onChange='Agregar_opcion_select(this.id)' required>
										  <option value=''>Seleccione una opción</option>
										  <option value='-'>Agregar ...</option>";
								$obj_bd3 = new data ();
								$obj_bd3->bd_consultar("SELECT cla FROM v26t where (dep='$dep') group by cla order by cla");				
								if ($obj_bd3->numregistros > 0){
									$mat_imp="";	
									$j=0;
									while ($j<$obj_bd3->numregistros){
										$registro3 = $obj_bd3->bd_extraer();		  
										$cla=trim($registro3["cla"]);
										$mat_imp.=$cla.";";
										$texto.="<option value='$cla'>$cla</option>";
										$j++;
									}
								}
								$texto.="
									</select>
									<input type='hidden' id='chk0' name='chk0' value='1'>
								</li>
							</ul>
							<button type='button' class='bot_for' name = 'agregar' onclick='impresion_crear(&quot;$mat_imp&quot;)'><i class='fa fa-plus fa-fw'></i> Agregar</button>
							<input id='txtcon' name='txtcon' type='hidden' value='1'/>
						</li>
						<li>
							<label for='txtobs' style='vertical-align:top;'>Observaciones/Seguimiento:</label>
							<textarea id='txtobs' name='txtobs' Title='Observación del profesional' placeholder='Observación del profesional' required></textarea>
						</li>
						<li>
							<label for='chktie_com'>Queda un compromiso:</label>
							<input type='checkbox' id='chktie_com' name='chktie_com' title='Active si queda un compromiso' value='1' onChange='mostrar_ocultar_compromiso()'/><label for='chktie_com' id='lblchktie_com' title='Active si queda un compromiso'><span></span></label>
						</li>
						<div id='compromiso' style='display: none;'>
						<li>
							<label for='txtcom' style='vertical-align:top;'>Compromisos:</label>
							<textarea id='txtcom' name='txtcom' Title='Compromisos Adquiridos' placeholder='Compromisos Adquiridos'></textarea>
						</li>
						<li>
							<label for='txtfec_cum_com'>Vencimiento del Compromiso:</label>
							<input type='date' id='txtfec_cum_com' name='txtfec_cum_com' title='Fecha de cumplimiento del compromiso' maxlength='255' value='{$fec}'/>
						</li>
						</div>
						<li><br></li>
						<li>
							<button type='submit' class='bot_for'><i class='fas fa-save'></i>  Enviar/ Guardar</button>
						</li>
						<li><br></li>
						<li>
							<button type='button' class='bot_for' id='btnmostrar' onclick='mostrar_div(&quot;historia&quot;)' style='visibility : visible;' title='Mostrar Historia'><i class='fas fa-eye'></i> Historial de Atención</button>
							<button type='button' class='bot_for' id='btnocultar' onclick='ocultar_div(&quot;historia&quot;)' style='visibility : hidden;' title='Ocultar Historia'><i class='fas fa-eye-slash'></i> Historial de Atención</button>
						</li>
						
					</ul>
				</div>
			</form>
			<div id='historia' style='display : none;'>
				<div id='encabezado'><h2>Histórico de Atención</h2></div>
				<div id='listado' style='width:95%;'>
					<ul>
						<li>
							<div id='col0' style='width:13%'><h4>Fecha</h4></div>
							<div id='col1' style='width:10%'><h4>Dependencia</h4></div>
							<div id='col2' style='width:42%'><h4>Observaciones</h4></div>
							<div id='col3' style='width:30%'><h4>Compromisos</h4></div>
						</li>
					</ul>
				</div>
			
				<div id='formulario' style='width:95%;'>
					<ul id='detalle1'>";
					$continuar=true;
					$ano1=$ano;
					while($continuar==true){
						$obj_bd3 = new data ();
						$obj_bd3->bd_base($obj_bd3->bdatos_pacad.$ano1);

						$obj_bd1 = new data ();
						$obj_bd1->bd_base($obj_bd1->bdatos_pacad.$ano1);
						
						$sql="SELECT * FROM v25t where (cod_est='$cod') and (est='1') order by fec_rem DESC";
						$obj_bd3->bd_consultar("SELECT * FROM v25t where (cod_est='$cod') and (est='1') order by fec_rem DESC","1");
						if($obj_bd3->conectado){
							if ($obj_bd3->numregistros > 0){	
								$j=0;
								while ($j<$obj_bd3->numregistros){
									$registro3 = $obj_bd3->bd_extraer();
									$fec_rem=date("Y-m-d",strtotime($registro3["fec_rem"]));		  
									$id_rem=$registro3['id'];
									$dep_=$registro3['dep'];
									$obs=$registro3['obs'];
									$com=$registro3['com'];
									$fec_cum_com=$registro3['fec_cum_com'];
									switch ($dep_) {
										case 'P':
											$dependencia='Psicología';
											break;
										case 'F':
											$dependencia='Fonoaudiología';
											break;
										case 'E':
											$dependencia='Pastoral';
											break;
										case 'R':
											$dependencia='Enfermería';
											break;
									}
									$sit_aco="";
									$sql="Select * from v26t where (id_rem='$id_rem')";
									$obj_bd1->bd_consultar($sql);
									if ($obj_bd1->numregistros>0)
									{
										$k=1;
										while ($k<=($obj_bd1->numregistros))
										{
											$registro1 = $obj_bd1->bd_extraer();
											$cla = ($registro1['cla']);
											
											$sit_aco.=$cla.". ";
											$k++;
										}
									}										
									$texto.="
									<li style='border-style: solid; border-width: 2px;'>
										<div>
											<input style='width: 13%;vertical-align:top;' type='date' id='txtfec_rem".$j."' name='txtfec_rem".$i."' value='{$fec_rem}' readonly/>
											<input style='width: 10%;vertical-align:top;' type='text' id='txtdep".$j."' name='txtdep".$i."' value='{$dependencia}' readonly/>
											<textarea style='width: 42%;' id='txtobs' name='txtobs".$j."' Title='Observación del profesional' readonly>$obs</textarea>
											<textarea style='width: 30%;' id='txtcom' name='txtcom".$j."' Title='Compromiso' readonly>";if($com!=""){$texto.=$fec_cum_com.". ".$com;}$texto.="</textarea>
										</div>
										<div style='padding: 5px;'>
											<input style='width: 100%;vertical-align:top;' type='text' id='txtdep".$j."' name='txtdep".$i."' value='{$sit_aco}' readonly/>
										</div>
									</li><br><br>
									";
									$j++;
								}
							}
							
							$ano1--;
						}else{
							$continuar=false;
						}
						
					}
					$_SESSION['ano_lec']=$ano;
		$texto.="	</ul>
				</div>
				<div id='encabezado'><h2></h2></div>
			</div>
			";
		}
		return $texto;		
	}

	function desarrollo_remisiones_estudiantes_registrar_guardar()
	{	
		$obj_fun= new functions();
		@session_start();
		$ced =$_SESSION['ced_pro'];
		$per=$this->buscar_periodo();

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());		

		$id	=$_POST['txtid'];

		
		$obj_bd = new data();
		$obj_bd2 = new data();

		$obj_bd->bd_consultar("Select * from v25t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$cod_est=$registro['cod_est'];
			switch ($registro['dep']) {
				case 'E':
					$dependencia="Pastoral";
					break;
				case 'F':
					$dependencia="Fonoaudiología";
					break;
				case 'P':
					$dependencia="Psicología";
					break;
				case 'R':
					$dependencia="Enfermería";
					break;
			}
						
			$condicion="id='".$id."'";
			$valores="asi = '{$_POST['chkasi']}', per_con = '{$_POST['chkper_con']}', obs = '{$_POST['txtobs']}', tie_com = '{$_POST['chktie_com']}', com = '{$_POST['txtcom']}', fec_cum_com = '{$_POST['txtfec_cum_com']}', fec_ate = '{$_POST['txtfec_ate']}', ced_pro = '{$ced}', est='1'";
			
			$can=$_POST["txtcon"];
			for($i=0;$i<$can;$i++){
				$cla=trim($_POST['txtcla'.$i]);
				if($_POST['chk'.$i]=='1'){
					if($cla!=""){
						$obj_bd2 = new data ();
						$campos2="id_rem, cla, dep";
						$valores2="'$id', '$cla', '{$registro['dep']}'";
						$obj_bd2->bd_insertar('v26t',$campos2,$valores2);
					}
				}
			}
			$texto='ATENCIÓN!. \\n \\n La atención se ha registrado con éxito.';

			if($_POST['chkasi']=="1"){
				if($_POST['chkenv_cor']=="1"){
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
					$mensaje .= "<b>".$_POST['txtnom']."</b>, fue atendido(a) el día ".$_POST['txtfec_ate']." por la dependencia de ".$dependencia.".<br><br>";
					if($_POST['chkenv_obs']=='1'){
						$mensaje .= "Observación: ".$_POST['txtobs']."<br><br>";
					}
					$mensaje .= "Atentamente, <br><br>";
					$mensaje .= $this->confidencial;

					$asunto = 'Estudiante Atendido';

					$not_pad=false;							
					if($cor_pad!=""){
						$enviado=$obj_fun->enviar_email($cor_pad,$asunto,$mensaje);
						if ($enviado){
							$not_pad=true;
							$valores.=", cor_pad = '$cor_pad'";
						}
					}
					if($cor_mad!=""){
						$enviado=$obj_fun->enviar_email($cor_mad,$asunto,$mensaje);
						if ($enviado){
							$not_pad=true;
							$valores.=", cor_mad = '$cor_mad'";
						}
					}
				}
			}
			$obj_bd->bd_modificar_cond("v25t",$valores,$condicion);
			
			if($not_pad){
				$texto.='y ha sido enviada la notificación a sus padres o acudientes.';
			}
			
			print "<script>alert('".$texto."')</script>";
			$pag='desarrollo_remisiones_estudiantes';
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
		}
		//return $texto;

	}

	function desarrollo_informes_estudiantes(){
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$cedula=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$coo=$_SESSION['coo'];

		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());
		$per_act=$this->buscar_periodo();
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('desarrollo_informes_estudiantes');
		$pag1=$obj_fun->encrypt('desarrollo_informes_estudiantes_remisiones');
		$pag2=$obj_fun->encrypt('desarrollo_informes_estudiantes_atenciones');
		$pag3=$obj_fun->encrypt('desarrollo_informes_estudiantes_estadisticos_grupos');
		$pag4=$obj_fun->encrypt('desarrollo_informes_estudiantes_estadisticos_solicitantes');
		$pag5=$obj_fun->encrypt('desarrollo_informes_estudiantes_estadisticos_clasificacion');
		$pag6=$obj_fun->encrypt('desarrollo_informes_estudiantes_compromisos');
		$pag7=$obj_fun->encrypt('desarrollo_informes_estudiantes_estadisticos_remision');
		$pag8=$obj_fun->encrypt('desarrollo_informes_estudiantes_estadisticos_estudiantes');
		$pag9=$obj_fun->encrypt('desarrollo_informes_estudiantes_atencion_fecha');
		$pag10=$obj_fun->encrypt('desarrollo_informes_estudiantes_inclusion_registro');
		$pag14=$obj_fun->encrypt('desarrollo_informes_estudiantes_inclusion_registro_asignaturas');
		$pag11="exportar_directorio_inclusion.php";$pag11_fol="xls/desarrollo/";$pag11_var="";$pag11_nom="";
		$pag12="exportar_registro_asignaturas.php";$pag12_fol="xls/desarrollo/";$pag12_var="cboperiodo;";$pag12_nom="Periodos;";
		$pag13="exportar_control_digitacion.php";$pag13_fol="xls/desarrollo/";$pag13_var="cboperiodo";$pag13_nom="Periodos";
		$pag14="exportar_anexo1.php";$pag14_fol="xls/desarrollo/";$pag14_var="cboperiodo";$pag14_nom="Periodos";
		$pag15="exportar_anexo2.php";$pag15_fol="xls/desarrollo/";$pag15_var="cboperiodo";$pag15_nom="Periodos";
		$pag16="exportar_anexo3.php";$pag16_fol="xls/desarrollo/";$pag16_var="cboperiodo";$pag16_nom="Periodos";

		$texto="
		<div id='encabezado'><h2>".$this->nom_aco_int." Estudiantes $ano</h2></div>
		<form name='frmgru_asi' action='' method='post' enctype='multipart/form-data'>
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
				<li><br></li>
				</ul>
			</div>
			<div id='encabezado'><h2>Informes</h2></div>
			<div id='formulario' style='text-align:left;'>
				<button type='button' class='bot_for' id='opcion' onclick='validar_per(&quot;$pag1&quot;)'><i class='fa fa-print fa-fw'></i>Remisiones</button>";
		if($tip>='2'){
			$texto.="
				<button type='button' class='bot_for' id='opcion' onclick='abrir_enlace(&quot;$pag9&quot;,&quot;&quot;,&quot;&quot;,&quot;&quot;)'><i class='fa fa-calendar fa-fw'></i>Atención x Fecha</button>
				<button type='button' class='bot_for' id='opcion' onclick='validar_per(&quot;$pag2&quot;)'><i class='fa fa-print fa-fw'></i>Atenciones</button>
				<button type='button' class='bot_for' id='opcion' onclick='validar_per(&quot;$pag6&quot;)'><i class='fa fa-print fa-fw'></i>Compromisos</button>";
		}else{
			$obj_bd = new data();
			$obj_bd->bd_consultar("Select * from m03t where (ced_pro='$cedula')");
			if ($obj_bd->numregistros > 0)
			{
				$texto.="
					<button type='button' class='bot_for' id='opcion' onclick='validar_per(&quot;$pag2&quot;)'><i class='fa fa-print fa-fw'></i>Atenciones</button>";
			}
		}
		$texto.="	
			</div>";
		if($tip>='2'){
			$texto.="
			<div id='encabezado'><h2>Estadísticos</h2></div>
			<div id='formulario' style='text-align:left;'>
				<button type='button' class='bot_for' id='protocolo' onclick='validar_per(&quot;$pag3&quot;)'><i class='fa fa-print fa-fw'></i>x Grupo</button>
				<button type='button' class='bot_for' id='protocolo' onclick='validar_per(&quot;$pag4&quot;)'><i class='fa fa-print fa-fw'></i>x Solicitante</button>
				<button type='button' class='bot_for' id='protocolo' onclick='validar_per(&quot;$pag5&quot;)'><i class='fa fa-print fa-fw'></i>x Situaci&oacute;n</button>
				<button type='button' class='bot_for' id='protocolo' onclick='validar_per(&quot;$pag7&quot;)'><i class='fa fa-print fa-fw'></i>x Remisi&oacute;n</button>
				<button type='button' class='bot_for' id='protocolo' onclick='validar_per(&quot;$pag8&quot;)'><i class='fa fa-print fa-fw'></i>x Estudiantes</button>
			</div>";
		}
		if(($tip>='2')||($coo=='1')){ //<button type='button' class='bot_for' id='opcion' onclick='validar_per(&quot;$pag14&quot;)'><i class='fa fa-print fa-fw'></i>Registro Asignaturas</button>
			$texto.="
			<div id='encabezado'><h2>INCLUSIÓN</h2></div>
			<div id='formulario' style='text-align:left;'>
				<button type='button' class='bot_for' id='opcion' onclick='validar_per(&quot;$pag10&quot;)'><i class='fa fa-print fa-fw'></i>Evaluación de Ajustes</button>
				
				<button type='button' class='bot_for' id='btndescargar' onclick='descargar(&quot;$pag11&quot;,&quot;$pag11_fol&quot;,&quot;$pag11_var&quot;,&quot;$pag11_nom&quot;)'><i class='fa fa-download fa-fw'></i> Directorio</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='descargar(&quot;$pag12&quot;,&quot;$pag12_fol&quot;,&quot;$pag12_var&quot;,&quot;$pag12_nom&quot;)'><i class='fa fa-download fa-fw'></i> Registro Asignaturas</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='descargar(&quot;$pag13&quot;,&quot;$pag13_fol&quot;,&quot;$pag13_var&quot;,&quot;$pag13_nom&quot;)'><i class='fa fa-download fa-fw'></i> Control Digitación</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='descargar(&quot;$pag14&quot;,&quot;$pag14_fol&quot;,&quot;$pag14_var&quot;,&quot;$pag14_nom&quot;)'><i class='fa fa-download fa-fw'></i> Anexo 1</button>
				<button type='button' class='bot_for' id='btndescargar' onclick='descargar(&quot;$pag15&quot;,&quot;$pag15_fol&quot;,&quot;$pag15_var&quot;,&quot;$pag15_nom&quot;)'><i class='fa fa-download fa-fw'></i> Anexos 2 y 3</button>
			</div>";
		}
		$texto.="
		</form>";		
		return $texto;
	}

	function desarrollo_informes_estudiantes_remisiones()
	{
		$texto= "<script>window.location='pdf/inf_des_rem.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function desarrollo_informes_estudiantes_atencion_fecha(){
		date_default_timezone_set("America/Bogota");
		$var_cp=explode(";",$_REQUEST['cp']);
		$per = $var_cp[0];
		$sec = $var_cp[1];
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();
		$mensaje="";
		$pag="pdf/inf_des_ate_fec.php";
		$texto.="<div id='encabezado'><h2>Atenciones a Estudiantes por Fecha</h2></div>
				<div id='formulario'>
					<form action='' method='post' name='frm'>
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
								<button type='button' id='btnenviar' class='bot_for' onclick='validar_fechas(&quot;$pag&quot;,&quot;1&quot;)'>Generar</button>
							</li>
						</ul>
					</form>
				</div>";
		return $texto;		
	}

	function desarrollo_informes_estudiantes_atenciones()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$cedula=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];

		$texto= "<script>window.location='pdf/inf_des_ate_gru.php?cp={$_REQUEST['cp']}'</script>";
			
		
		return $texto;
	}

	function desarrollo_informes_estudiantes_compromisos()
	{
		$texto= "<script>window.location='pdf/inf_des_com.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}		

	function desarrollo_informes_estudiantes_estadisticos_grupos()
	{
		$texto= "<script>window.location='pdf/inf_des_est_gru.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function desarrollo_informes_estudiantes_estadisticos_solicitantes()
	{
		$texto= "<script>window.location='pdf/inf_des_est_sol.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}

	function desarrollo_informes_estudiantes_estadisticos_clasificacion()
	{
		$texto= "<script>window.location='pdf/inf_des_est_cla.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}
	function desarrollo_informes_estudiantes_estadisticos_remision()
	{
		$texto= "<script>window.location='pdf/inf_des_est_rem.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}
	function desarrollo_informes_estudiantes_estadisticos_estudiantes()
	{
		$texto= "<script>window.location='pdf/inf_des_est_est.php?cp={$_REQUEST['cp']}'</script>";
		return $texto;
	}
	function desarrollo_informes_estudiantes_inclusion_registro()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$cedula=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];

		$texto= "<script>window.location='pdf/inf_des_inc_reg.php?cp={$_REQUEST['cp']}'</script>";
		
		return $texto;
	}

	function desarrollo_informes_estudiantes_inclusion_registro_asignaturas()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$cedula=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];

		$texto= "<script>window.location='pdf/inf_des_inc_reg_asi.php?cp={$_REQUEST['cp']}'</script>";
		
		return $texto;
	}

/************************  INCLUSION ********************************************/

	function desarrollo_inclusion()
	{
		$ced=$_POST['txtbus'];
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced_pro=$_SESSION['ced_pro'];
		$usu=$_SESSION['usu'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$cat=$_SESSION['categoria'];

		$per_act=$this->buscar_periodo();
		$per=$per_act;
		if(isset($_REQUEST['per'])){$per=$_REQUEST['per'];}
		$letra=$_REQUEST['l'];
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('desarrollo_inclusion');
		$pag1=$obj_fun->encrypt('desarrollo_inclusion_crear');
		$pag2=$obj_fun->encrypt('desarrollo_inclusion_papelera');

		$cp="";
		$texto="";
		if($cat=="maestros"){
			$texto="<div id='superior_lista'>";
			if($tip=="2"){  //Desarrollo Humano
				$texto.="<div id='superior_lista_boton1'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag1&quot;)'><i class='fa fa-plus fa-fw'></i> Crear</button></div>";
				$texto.="<div id='superior_lista_boton1'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag2&quot;)'><i class='fas fa-trash-alt'></i> Papelera</button></div>";
			}
			$texto.="	<div id='superior_lista_boton2'>
							<select name='cboperiodo' id='cboperiodo' onchange='cambiar_periodo_inclusion(&quot;$pag&quot;)' style='width:100%'>";
							for($i=1;$i<=$per_act;$i++){
								$texto.="<option value='".$i."'";if($i==$per){$texto.=" selected";}$texto.=">".$i."° período</option>";	
							}
							$texto.="
							</select>
						</div>";
			$texto.="</div>";
		}
		$texto.="
				<div id='menu_buscar'>
				<ul>
					<li>";
			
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
			$texto.="<div id='encabezado_lista'><h2>Estudiantes en Inclusión $ano</h2></div>";
		}
		else
		{
			$texto.="<div id='encabezado_lista'><h2>Estudiantes en Inclusión - Filtro por $letra $ano</h2></div>";
		}
		$dep="";
		//quiero mirar quien ingresa si es profesional o es maestro
		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd2 = new data();
		if($cat=="maestros"){
			if($tip!="2"){  //maestro normal y coordinadores
				$listado=array();
				$sql = "Select gru from v01t where ced_pro='$ced_pro' GROUP BY gru ORDER BY gru";
				$obj_bd->bd_consultar($sql);		
				if ($obj_bd->numregistros > 0)
				{
					$i=1;
					while ($i<=$obj_bd->numregistros)
					{
						$registro = $obj_bd->bd_extraer();		  
						$gru=$registro["gru"];
						
						$sql = "Select cod_est, ape_est, nom_est from m10t where gru='$gru' and mat='1' ORDER BY ape_est, cod_est";

						$obj_bd1->bd_consultar($sql);		
						if ($obj_bd1->numregistros > 0)
						{
							$j=1;
							while ($j<=$obj_bd1->numregistros)
							{
								$registro1 = $obj_bd1->bd_extraer();		  
								$cod_est=$registro1["cod_est"];

								$ape_est=$registro1["ape_est"];
								$nom_est=$registro1["nom_est"];

								$sql = "Select id, tip, req from v54t where cod_est='$cod_est' ORDER BY tip";
								$obj_bd2->bd_consultar($sql);		
								if ($obj_bd2->numregistros > 0)
								{
									$registro2 = $obj_bd2->bd_extraer();
									$id=$registro2["id"];
									$tip=$registro2["tip"];
									$req=$registro2["req"];
									$estudiante=array($id,$gru,$cod_est,$ape_est,$nom_est,$tip,$req);

									array_push($listado,$estudiante);
								}
								$j++;
							}
						}

						$i++;
					}
				}
				$obj_bd->numregistros=count($listado);
				$texto.="<div id='listado'>
							<ul>";
				if ($obj_bd->numregistros > 0)
				{
					$texto.="<li>
								 <div id='col1' style='width:5%'><h4>Grupo</h4></div>
								 <div id='col2' style='width:10%'><h4>Codigo</h4></div>
								 <div id='col3' style='width:15%'><h4>Apellidos</h4></div>
								 <div id='col4' style='width:15%'><h4>Nombres</h4></div>
								 <div id='col5' style='width:10%'><h4>Tipo</h4></div>
								 <div id='col5' style='width:15%'><h4>Requiere</h4></div>
								 <div id='col6' style='width:24%'><h4>Asignaturas Registradas</h4></div>
								 <div id='col7' style='width:3%'><img src='img/refresh.png' width='20' height='20' title='Señale un registro para REGISTRAR'></div>
							</li>";
					
					$pag=$obj_fun->encrypt('desarrollo_inclusion_editar');
					$pag1=$obj_fun->encrypt('desarrollo_inclusion_registrar');
					$pag2=$obj_fun->encrypt('desarrollo_inclusion_eliminar');
					$men='CANCELAR';
					$mensaje='Eliminar';
					
					$i=0;
					$fondo=false;
					$fila=0;
			        $tot_ti=3;
					while ($i<$obj_bd->numregistros)
					{
						$registro=$listado[$i];
								  
						$id=$registro[0];
						$idenc=$obj_fun->encrypt($id);
						$gru=$registro[1];
						$cod_est=$registro[2];
						$ape_est=$registro[3];
						$nom_est=$registro[4];
						$tipo=$registro[5];
						$req=$registro[6];

						$des="";

						$sql = "Select cod_asi from v01t where ced_pro='$ced_pro' and gru='$gru' GROUP BY cod_asi ORDER BY cod_asi";
						$obj_bd1->bd_consultar($sql);		
						if ($obj_bd1->numregistros > 0)
						{
							$j=1;
							while ($j<=$obj_bd1->numregistros)
							{
								$registro = $obj_bd1->bd_extraer();		  
								$cod_asi=$registro["cod_asi"];

								$sql = "SELECT m05t.des FROM (v55t INNER JOIN m05t ON v55t.cod_asi=m05t.cod) WHERE per = '$per' AND cod_est = '$cod_est' and cod_asi='$cod_asi' order by m05t.des";

								$obj_bd2->bd_consultar($sql);		
								if ($obj_bd2->numregistros > 0)
								{
									$registro2 = $obj_bd2->bd_extraer();
									$var_mat=explode(" ",$registro2['des']);
									$des_mat="";
									$n_des=0;
									$i_des=0;
									while($i_des<count($var_mat)){
										if($n_des<2){
											if(strlen($var_mat[$i_des])>2){
												$des_mat.=substr($var_mat[$i_des],0,3)."_";
												$n_des++;
											}
										}
										$i_des++;
									}
									if(strlen($des_mat)>0){
										$des_mat=substr($des_mat,0,strlen($des_mat)-1);
										$des.=$des_mat.", ";
									}
								}
								$j++;
							}
						}

						$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
									<div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.="";$texto.=">								
										<div id='col1' style='width:5%'>$gru</div>
										<div id='col2' style='width:10%'>$cod_est</div>
										<div id='col3' style='width:15%; text-align:left'>$ape_est</div>
										<div id='col4' style='width:15%; text-align:left'>$nom_est</div>
										<div id='col5' style='width:10%'>$tipo</div>
										<div id='col5' style='width:15%'>";if($tipo=="PIAR"){if($req=="AM"){$texto.="Adecuación Metodológica";}else{$texto.="Ajustes Razonables";}}$texto.="</div>
										<div id='col6' style='width:24%'>$des</div>
										<div id='col7' style='width:3%'><a href='page.php?p=$pag1&c=$idenc&per=$per'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/refresh.png' width='20' height='20' title='Registrar'></a></div>
									</div>
								 </li>";
						$i+=1;
						$fila++;
						$fondo=!$fondo;
					}
				}
				$texto.="</ul>
						</div>";
			}else{
				//desarrollo humano
				switch($sec){
					case 0:
						$li="-4";$ls="5";
						break;
					case 1:
						$li="6";$ls="11";
						break;
					case 2:
						$li="-4";$ls="11";
						break;
				}
				$sql="SELECT v54t.id, m10t.gru, v54t.cod_est, m10t.ape_est, m10t.nom_est, v54t.tip, v54t.req FROM ((v54t INNER JOIN m10t ON v54t.cod_est=m10t.cod_est) INNER JOIN m03t ON m10t.gru=m03t.gru) where ((m03t.niv>='".$li."') and (m03t.niv<='".$ls."')) AND (m10t.ape_est like '".$letra."%') order by CAST(m03t.niv AS SIGNED), m10t.gru, m10t.ape_est, m10t.nom_est";
				$obj_bd->bd_consultar($sql);
			
				$texto.="<div id='listado'>
							<ul>";
				if ($obj_bd->numregistros > 0)
				{
					$texto.="<li>
								 <div id='col1' style='width:5%'><h4>Grupo</h4></div>
								 <div id='col2' style='width:10%'><h4>Codigo</h4></div>
								 <div id='col3' style='width:20%'><h4>Apellidos</h4></div>
								 <div id='col4' style='width:20%'><h4>Nombres</h4></div>
								 <div id='col5' style='width:15%'><h4>Tipo</h4></div>
								 <div id='col5' style='width:20%'><h4>Requiere</h4></div>
								 <div id='col6' style='width:3%'><img src='img/modificar.png' width='20' height='20' title='Señale un registro para MODIFICAR'></div>
								 <div id='col7' style='width:3%'><img src='img/eliminar.png' width='20' height='20' title='Señale un registro para ELIMINAR'></div>
							</li>";
					
					$pag=$obj_fun->encrypt('desarrollo_inclusion_editar');
					$pag1=$obj_fun->encrypt('desarrollo_inclusion_registrar');
					$pag2=$obj_fun->encrypt('desarrollo_inclusion_eliminar');
					$men='CANCELAR';
					$mensaje='Eliminar';
					
					$i=0;
					$fondo=false;
					$fila=0;
			        $tot_ti=3;
					while ($i<$obj_bd->numregistros)
					{
						$registro=$obj_bd->bd_extraer();						
							  
						$id=$registro[0];
						$idenc=$obj_fun->encrypt($id);
						$gru=$registro[1];
						$cod_est=$registro[2];
						$ape_est=$registro[3];
						$nom_est=$registro[4];
						$tipo=$registro[5];
						$req=$registro[6];
						$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
									<div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.="";$texto.=">								
										<div id='col1' style='width:5%'>$gru</div>
										<div id='col2' style='width:10%'>$cod_est</div>
										<div id='col3' style='width:20%; text-align:left'>$ape_est</div>
										<div id='col4' style='width:20%; text-align:left'>$nom_est</div>
										<div id='col5' style='width:15%'>$tipo</div>
										<div id='col5' style='width:20%'>";if($tipo=="PIAR"){if($req=="AM"){$texto.="Adecuación Metodológica";}else{$texto.="Ajustes Razonables";}}$texto.="</div>
										<div id='col6' style='width:3%'><a href='page.php?p=$pag&c=$idenc'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/modificar.png' width='20' height='20' title='Modificar'></a></div>
										<div id='col7' style='width:3%'><a href=# onclick='accion_registro(&quot;$pag2&quot;,&quot;$idenc&quot;,&quot;$mensaje&quot;,&quot;$cp&quot;)'><img id='icono_listado".$fila."_2' style='visibility : hidden;' class='ocultar' src='img/eliminar.png' width='20' height='20' title='Eliminar'></a></div>
									</div>
								 </li>";
						$i+=1;
						$fila++;
						$fondo=!$fondo;
					}
				}
				$texto.="</ul>
						</div>";
			}
		}
		
		return $texto;	
	}

	function desarrollo_inclusion_crear()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$cedula=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		$cat=$_SESSION['categoria'];

		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());
		$per_act=$this->buscar_periodo();
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('desarrollo_inclusion_crear_citar');

		$texto="
		<div id='encabezado'><h2>Registro de Estudiantes de Inclusión $ano</h2></div>
		<form name='frmgru_asi' action='' method='post' enctype='multipart/form-data'>
			<input name='txtdoc_uid' type='hidden' value='$cedula'/>
			<input name='txtcon' type='hidden' value='0'/>
			<input type='hidden' name='txtfec' id='txtfec' value='$fec'>
			<div id='formulario'>
			  <ul>
			  	<li>
					<label for='cbogrupos'>Grupo:</label><input type='hidden' id='chkree' name='chkree' value='1'>";
				$obj_bd = new data ();
				if($cat=="maestros"){
					if(($coo=="1")||($tip=="3")){
						$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");
					}else{
						if(($tip=="1")||($tip=="2")){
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
							}
						}else{
							$obj_bd->bd_consultar("SELECT v01t.gru, m03t.niv FROM v01t INNER JOIN m03t ON v01t.gru=m03t.gru WHERE (v01t.ced_pro='$cedula') and (est='1') GROUP BY v01t.gru, m03t.niv order by m03t.niv, v01t.gru");
						}
					}
				}
				if ($obj_bd->numregistros > 0){
					if($cat=="maestros"){
						if(($coo=="1")||($tip=="3")){
							$texto.="<select name='cbogrupos' id='cbogrupos'>
								 <option value='0'>Seleccione un grupo...</option>";
						}else{
							if(($tip=="1")||($tip=="2")){
								$texto.="<select name='cbogrupos' id='cbogrupos'>
								 		 <option value='0'>Seleccione un grupo...</option>";
							}else{
								$texto.="<select name='cbogrupos' id='cbogrupos' onChange='cargaContenido(this.id,&quot;$cedula&quot;)'>
											  <option value='0'>Seleccione un grupo...</option>";
							}
						}
					}else{
						if($cat=="empleados"){
							if($tip=="5"){
								$texto.="<select name='cbogrupos' id='cbogrupos'>
								 <option value='0'>Seleccione un grupo...</option>";
							}
						}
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
						<label for='cboasignaturas'>Creado por:</label>
						<select disabled='disabled' name='cboasignaturas' id='cboasignaturas'>";
						if($coo=="1"){
							$texto.="<option value='102'>Coordinación Académica</option>";
						}else{
							switch ($tip) {
								case '1':
									$texto.="<option value='100'>Coordinación de Sección</option>";
									break;
								case '2':
									$texto.="<option value='101'>Desarrollo Humano</option>";
									break;
								case '3':
									$texto.="<option value='103'>Pastoral</option>";
									break;
								case '5':
									$texto.="<option value='105'>Enfermer&iacute;a</option>";
									break;
								default:
									$texto.="<option value='0'>Seleccione una asignatura...</option>";
									break;
							}
						}
				$texto.="</select>
					</li>					
					<li><br></li>
					<li style='text-align: center;'>
						<button type='button' class='bot_for' id='citar' onclick='validar_all_cbo(&quot;$pag&quot;,this.id)'><i class='fas fa-address-book'></i> Crear</button>
					</li>";
		$texto.="</ul>
			</div>			
		    			
		</form>";		
		return $texto;			   
	}

	function desarrollo_inclusion_crear_citar(){
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		$tip=$_SESSION['tip'];
		$cat=$_SESSION['categoria'];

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
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());
		
		if($coo=="1"){
			$nom_asi="Coordinación Académica";
		}else{
			switch ($tip) {
				case '1':
					$nom_asi="Coordinación de Sección";
					break;
				case '2':
					$nom_asi="Desarrollo Humano";
					break;
				case '3':
					$nom_asi="Pastoral";
					break;
				case '5':
					$nom_asi="Enfermería";
					break;
				default:
					$obj_bd = new data ();
					$obj_bd->bd_consultar("Select * from m05t where (cod='$asi')");
					if ($obj_bd->numregistros > 0)
					{		
						$registro = $obj_bd->bd_extraer();
						$nom_asi=$registro['des'];
					}
					break;
			}
		}
		$texto .= "
		<div id='encabezado'><h2>Crear Estudiantes en Inclusión $ano</h2></div>
		<div id='formulario'>
			<ul>
				<li>
					<label for='txtgru2'>Grupo</label>
					<input type='text' id='txtgru2' value='$gru' name='txtgru2' required disabled='disabled'/>
				</li>			
				<li>
					<label for='txtasi2'>Creado por</label>
					<input type='text' id='txtasi2' value='".$asi." ".$nom_asi."' name='txtasi2' required disabled='disabled'/>
				</li>
			</ul>
		</div>";

		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data ();
		$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (gru='$gru') and (mat='1') and (can='') order by ape_est, nom_est");
		if ($obj_bd->numregistros>0)
		{
			$texto.="<li>
						<div id='col1' style='width:3%'><h4>N°</h4></div>
						<div id='col2' style='width:6%'><h4>Cod</h4></div>
						<div id='col3' style='width:43%'><h4>Apellidos</h4></div>
						<div id='col4' style='width:43%'><h4>Nombres</h4></div>
					</li>";
			
			$pag=$obj_fun->encrypt('desarrollo_inclusion_crear_citar_formulario');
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

	function desarrollo_inclusion_crear_citar_formulario()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$coo=$_SESSION['coo'];
		$cat=$_SESSION['categoria'];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$codenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$cod=$obj_fun->decrypt($codenc);

		$var_cp=explode(";",$_REQUEST['cp']);

		$obj_bd = new data ();
		if($coo=="1"){
			$nom_asi="Coordinación Académica";
		}else{
			switch ($tip) {
				case '1':
					$nom_asi="Coordinación de Sección";
					break;
				case '2':
					$nom_asi="Desarrollo Humano";
					break;
				case '3':
					$nom_asi="Pastoral";
					break;
				case '5':
					$nom_asi="Enfermería";
					break;
				default:
					
					$obj_bd->bd_consultar("SELECT * from m05t where (cod='{$var_cp[2]}')");
					if ($obj_bd->numregistros>0)
					{
						$registro = $obj_bd->bd_extraer();
						$nom_asi = $registro['des'];
					}
					break;
			}
		}
		$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (cod_est='$cod')");
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
			$ape_est=$registro['ape_est'];
			$nom_est=$registro['nom_est'];
		}
		$dep="";
		$acompanante=0;
		if($tip=="2"){
			$acompanante=1;
		}else{
			if($tip=='3'){
				$acompanante=1;
				$dep="E";
				$dependencia="Pastoral";
			}else{
				if($tip=='5'){
					$acompanante=1;
					$dep="R";
					$dependencia="Enfermería";
				}
			}
		}
		$pag=$obj_fun->encrypt("desarrollo_inclusion_editar_guardar");
		$texto="
			<form action='page.php?p=$pag' method='post'  name='frm_formulario' id='frm_formulario'>
				<input type='hidden' id='txtnue' name='txtnue' value='{$obj_bd->numregistros}'>
				<input type='hidden' id='txtaco' name='txtaco' value='{$acompanante}'>
				<input type='hidden' name='txtcp' id='txtcp' value='{$_REQUEST['cp']}'>
				<input type='hidden' id='txtedi' name='txtedi' value='0'>";
		/*if($acompanante==0){		
			$texto.="<div id='encabezado'><h2>Remisi&oacute;n a Acompa&ntilde;amiento Integral $ano</h2></div>";
		}else{*/
			$texto.="<div id='encabezado'><h2>Registro de Inclusi&oacuten $ano</h2></div>";
		//}
		$texto.="<div id='formulario' style='width: 75%; display:inline-block;'>
					<ul>
						<li>
							<label for='txtcod'>Código:</label>
							<input type='text' id='txtcod' name='txtcod' placeholder='00' title='Ej: 01' maxlength='2' pattern='[0-9]{2}' value='{$cod}' readonly/>
						</li>
						<li>
							<label for='txtnom'>Nombre:</label>
							<input type='text' id='txtnom' name='txtnom' title='Nombre del Estudiante' maxlength='255' value='".$ape_est." ".$nom_est."' readonly/>
						</li>";
						$texto.="
						<li>
							<label for='txtasi'>Creado por:</label>
							<input type='text' id='txtasi' name='txtasi' title='Quien Remite' maxlength='255' value='".$var_cp[2]." ".$nom_asi."' readonly/>
						</li>";
						
						$texto.="						
						<li>
							<label for='txtfec'>Fecha de Ingreso:</label>
							<input type='date' id='txtfec' name='txtfec' title='Fecha de la remisión' maxlength='255' value='{$fec}' ";if($tip<2){$texto.="readonly";}$texto.="/>
						</li>
						<li>
							<label for='txttip'>Tipo:</label>
							<select id='txttip' name='txttip' onchange='mostrar_tipo_piar(this.id)'>
								<option value='PIAR' Selected/>PIAR</option>
								<option value='TALENTO EXCEPCIONAL' />TALENTO EXCEPCIONAL</option>
							</select>
						</li>
						
						<li>
							<label for='txtide' style='vertical-align:top;'>Identificación:</label>
							<textarea id='txtide' name='txtide' Title='Identificación' placeholder='Identificación' required></textarea>
						</li>
						<div id='div_tip_piar' style='display: block;'>
						<li>
							<label for='txtreq'>Requiere:</label>
							<select id='txtreq' name='txtreq'>
								<option value='AR' Selected/>Ajustes Razonables</option>
								<option value='AM' />Adecuación Metodológica</option>
							</select>
						</li>						
						<li>
							<label for='txtval_int' style='vertical-align:top;'>Valoración Interna:</label>
							<textarea id='txtval_int' name='txtval_int' Title='Valoración Interna' placeholder='Valoración Interna' required></textarea>
						</li>						
						<li>
							<label for='txtdia' style='vertical-align:top;'>Diagnóstico:</label>
							<textarea id='txtdia' name='txtdia' Title='Diagnóstico - Evaluación Externa' placeholder='Evaluación Externa' required></textarea>
						</li>
						<li>
							<label for='txtcar' style='vertical-align:top;'>Caracterización:</label>
							<textarea id='txtcar' name='txtcar' Title='Caracterización - Evaluación Externa' placeholder='Evaluación Externa' required></textarea>
						</li>
						</div>						
						<li><br></li>
					</ul>
				</div>";
		$archivo="img/fotos_".$_SESSION['ie']."/".$cod.".JPG";
		if(!file_exists($archivo)){
			$archivo="img/fotos_".$_SESSION['ie']."/".$cod.".jpg";
			if(!file_exists($archivo)){
				$archivo="";
			}
		}
		$texto.="
				<div id='foto_formulario'>
					<div id='foto' style='position:relative'>
						<img src='".$archivo."?".filemtime($archivo)."' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
					</div>
				</div>";
		$texto.="</div>
				<div id='formulario'>
					<ul>
						<li>
							<button type='button' class='bot_for' onclick='submit_boton(this.form,this.id)' name='btnenviar' id='btnenviar'><i class='fas fa-save'></i>  Enviar / Guardar</button>
						</li>
						<li><br></li>
					</ul>
				</div>";
		$texto.="
			</form>";

		return $texto;	
	}

	function desarrollo_inclusion_editar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$coo=$_SESSION['coo'];
		$cat=$_SESSION['categoria'];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$idenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$id=$obj_fun->decrypt($idenc);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from v54t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$fec_ing=date("Y-m-d",strtotime($r['fec_ing']));
			$cod_est=$r['cod_est'];
			$tip2=$r['tip'];
			$ide=$r['ide'];
			$val_int=$r['val_int'];
			$dia=$r['dia'];
			$car=$r['car'];
			$req=$r['req'];

			$cp=$gru.";".$per.";".$asi.";";
		
			$obj_bd = new data ();
			if($coo=="1"){
				$nom_asi="Coordinación Académica";
			}else{
				switch ($tip) {
					case '1':
						$nom_asi="Coordinación de Sección";
						break;
					case '2':
						$nom_asi="Desarrollo Humano";
						break;
					case '3':
						$nom_asi="Pastoral";
						break;
					case '5':
						$nom_asi="Enfermería";
						break;
					default:
						
						$obj_bd->bd_consultar("SELECT * from m05t where (cod='{$var_cp[2]}')");
						if ($obj_bd->numregistros>0)
						{
							$registro = $obj_bd->bd_extraer();
							$nom_asi = $registro['des'];
						}
						break;
				}
			}
			$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (cod_est='$cod_est')");
			if ($obj_bd->numregistros>0)
			{
				$registro = $obj_bd->bd_extraer();
				$ape_est=$registro['ape_est'];
				$nom_est=$registro['nom_est'];
			}
			$dep="";
			
			$pag=$obj_fun->encrypt("desarrollo_inclusion_editar_guardar");
			$texto="
				<form action='page.php?p=$pag' method='post'  name='frm_formulario' id='frm_formulario'>
					<input type='hidden' id='txtid' name='txtid' value='{$id}'>
					<input type='hidden' id='txtaco' name='txtaco' value='{$acompanante}'>
					<input type='hidden' id='txtedi' name='txtedi' value='1'>
					<input type='hidden' name='txtcp' id='txtcp' value='{$cp}'>";
			/*if($acompanante==0){		
				$texto.="<div id='encabezado'><h2>Remisi&oacute;n a Acompa&ntilde;amiento Integral $ano</h2></div>";
			}else{*/
				$texto.="<div id='encabezado'><h2>Registro de Inclusi&oacuten $ano</h2></div>";
			//}
			$texto.="<div id='formulario' style='width: 75%; display:inline-block;'>
						<ul>
							<li>
								<label for='txtcod'>Código:</label>
								<input type='text' id='txtcod' name='txtcod' placeholder='00' title='Ej: 01' maxlength='2' pattern='[0-9]{2}' value='{$cod_est}' readonly/>
							</li>
							<li>
								<label for='txtnom'>Nombre:</label>
								<input type='text' id='txtnom' name='txtnom' title='Nombre del Estudiante' maxlength='255' value='".$ape_est." ".$nom_est."' readonly/>
							</li>";
							$texto.="
							<li>
								<label for='txtasi'>Creado por:</label>
								<input type='text' id='txtasi' name='txtasi' title='Quien Remite' maxlength='255' value='".$nom_asi."' readonly/>
							</li>";
							
							$texto.="						
							<li>
								<label for='txtfec'>Fecha de Ingreso:</label>
								<input type='date' id='txtfec' name='txtfec' title='Fecha de la remisión' maxlength='255' value='{$fec_ing}' ";if($tip<2){$texto.="readonly";}$texto.="/>
							</li>
							<li>
								<label for='txttip'>Tipo:</label>
								<select id='txttip' name='txttip' onchange='mostrar_tipo_piar(this.id)'>
									<option value='PIAR' ";if($tip2=='PIAR'){$texto.="Selected";}$texto.="/>PIAR</option>
									<option value='TALENTO EXCEPCIONAL' ";if($tip2=='TALENTO EXCEPCIONAL'){$texto.="Selected";}$texto.="/>TALENTO EXCEPCIONAL</option>
								</select>
							</li>
							<li>
								<label for='txtide' style='vertical-align:top;'>Identificación:</label>
								<textarea id='txtide' name='txtide' Title='Identificación' placeholder='Identificación' required>$ide</textarea>
							</li>";
			if($tip2=='PIAR'){
				$texto.="	<div id='div_tip_piar' style='display: block;'>
							<li>
								<label for='txtreq'>Requiere:</label>
								<select id='txtreq' name='txtreq'>
									<option value='AR' ";if($req=='AR'){$texto.="Selected";}$texto.="/>Ajustes Razonables</option>
									<option value='AM' ";if($req=='AM'){$texto.="Selected";}$texto.="/>Adecuación Metodológica</option>
								</select>
							</li>";
			}else{
				$texto.="	<div id='div_tip_piar' style='display: none;'>";
			}
			$texto.="		
							<li>
								<label for='txtval_int' style='vertical-align:top;'>Valoración Interna:</label>
								<textarea id='txtval_int' name='txtval_int' Title='Valoración Interna' placeholder='Valoración Interna' required>$val_int</textarea>
							</li>						
							<li>
								<label for='txtdia' style='vertical-align:top;'>Diagnóstico:</label>
								<textarea id='txtdia' name='txtdia' Title='Diagnóstico - Evaluación Externa' placeholder='Evaluación Externa' required>$dia</textarea>
							</li>
							<li>
								<label for='txtcar' style='vertical-align:top;'>Caracterización:</label>
								<textarea id='txtcar' name='txtcar' Title='Caracterización - Evaluación Externa' placeholder='Evaluación Externa' required>$car</textarea>
							</li>
							
							</div>						
							<li><br></li>
						</ul>
					</div>";
			$archivo="img/fotos_".$_SESSION['ie']."/".$cod_est.".JPG";
			if(!file_exists($archivo)){
				$archivo="img/fotos_".$_SESSION['ie']."/".$cod_est.".jpg";
				if(!file_exists($archivo)){
					$archivo="";
				}
			}
			$texto.="
					<div id='foto_formulario'>
						<div id='foto' style='position:relative'>
							<img src='".$archivo."?".filemtime($archivo)."' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
						</div>
					</div>";
			$texto.="</div>
					<div id='formulario'>
						<ul>
							<li>
								<button type='button' class='bot_for' onclick='submit_boton(this.form,this.id)' name='btnenviar' id='btnenviar'><i class='fas fa-save'></i>  Enviar / Guardar</button>
							</li>
							<li><br></li>
						</ul>
					</div>";
			$texto.="
				</form>";
		}
		return $texto;	
	}

	function desarrollo_inclusion_editar_guardar()
	{	
		@session_start();
		$ced 	 = $_SESSION['ced_pro'];
		$ape_pro = $_SESSION['ape_pro'];
		$nom_pro = $_SESSION['nom_pro'];
		$tip	 = $_SESSION['tip'];

		$obj_fun= new functions();

		date_default_timezone_set("America/Bogota");
		$hor_cre=date('H:i', time());
		$fec_cre=date('Y-m-d', time());

		
		$cp 	=trim($_POST['txtcp']);
		$edi 	=trim($_POST['txtedi']);
		$cod_est 	=trim($_POST['txtcod']);
		$fec_ing	=date("Y-m-d",strtotime($_POST['txtfec']));
		$tip		=trim($_POST['txttip']);
		$ide		=trim(($_POST['txtide']));
		if($tip=='PIAR'){
			$val_int    =addslashes(trim($_POST['txtval_int']));
			$dia		=trim(addslashes($_POST['txtdia']));
			$car		=trim(addslashes($_POST['txtcar']));
			$req		=trim(addslashes($_POST['txtreq']));
		}else{
			$val_int    ="";
			$dia		="";
			$car		="";
			$req		="";
		}

		if($edi=="1"){
			$id =trim($_POST['txtid']);
			
			$obj_bd1 = new data ();
			$condicion="id='$id'";
			$valores="fec_ing = '$fec_ing', tip='$tip', ide = '$ide', val_int = '$val_int', dia = '$dia', car = '$car', req = '$req', ced_pro='$ced', fec_cre = '$fec_cre', hor_cre = '$hor_cre'";
			$obj_bd1->bd_modificar_cond("v54t",$valores,$condicion);

			$texto='GUARDADO!. \\n \\n El ingreso se ha modificado con éxito.';
		}else{
			$obj_bd1 = new data ();
			$obj_bd1->bd_consultar("Select * from v54t where (cod_est='$cod_est') and (tip='$tip')");
			if ($obj_bd1->numregistros>0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$id=$registro1['id'];

				$condicion="id='$id'";
				$valores="fec_ing = '$fec_ing', tip='$tip', ide = '$ide', val_int = '$val_int', dia = '$dia', car = '$car', req = '$req', ced_pro='$ced', fec_cre = '$fec_cre', hor_cre = '$hor_cre'";
				$obj_bd1->bd_modificar_cond("v54t",$valores,$condicion);
				$texto='GUARDADO!. \\n \\n Se ha encontrado un ingreso para este estudiante con el mismo tipo y se ha modificado con éxito.';

			}else{
				$obj_bd = new data ();
				$campos="cod_est, fec_ing, tip, ide, val_int, dia, car, req, ced_pro, fec_cre, hor_cre";
				$valores="'{$cod_est}','{$fec_ing}', '{$tip}', '{$ide}', '{$val_int}', '{$dia}', '{$car}', '{$req}',  '$ced', '$fec_cre', '$hor_cre'";
				$obj_bd1->bd_insertar("v54t",$campos,$valores);

				$texto='GUARDADO!. \\n \\n El ingreso se ha generado con éxito.';
			}
		}

		if($edi=="0"){
			print "<script>alert('".$texto."')</script>";
			$pag='desarrollo_inclusion_crear_citar';
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."&cp=".$cp."'</script>";			
		}else{
			print "<script>alert('".$texto."')</script>";
			$pag='desarrollo_inclusion';
			print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	
		}
		
		return $texto;
	}


	function desarrollo_inclusion_eliminar()
	{	
		@session_start();
		$ced 	 = $_SESSION['ced_pro'];
		$ape_pro = $_SESSION['ape_pro'];
		$nom_pro = $_SESSION['nom_pro'];
		$tip	 = $_SESSION['tip'];

		$obj_fun= new functions();
		$idenc=$_REQUEST['id'];
		$id=$obj_fun->decrypt($idenc);

		$per=$this->buscar_periodo();

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_bd = new data ();
			
		$obj_bd->bd_consultar("INSERT INTO v54t_eli select * from v54t where (id='$id')");
		
		$condicion="id='$id'";
		$obj_bd->bd_eliminar_cond("v54t",$condicion);

		$texto='ELIMINADO!. \\n \\n El ingreso se ha ELIMINADO con éxito.';

		print "<script>alert('".$texto."')</script>";
		$pag='desarrollo_inclusion';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	

		return $texto;
	}

	function desarrollo_inclusion_registrar()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$per_act=$this->buscar_periodo();
		$tip=$_SESSION['tip'];
		$coo=$_SESSION['coo'];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$idenc=$_REQUEST['c'];
		$per=$per_act;
		if(isset($_REQUEST['per'])){$per=$_REQUEST['per'];}
		$cod_asi="";
		if(isset($_REQUEST['ca'])){$cod_asi=$_REQUEST['ca'];}

		$obj_fun= new functions();
		$id=$obj_fun->decrypt($idenc);

		$fec_cie=$_SESSION['fec_lim_dig_inc_'.$per];

		$obj_bd = new data();
		$obj_bd1 = new data ();
		$obj_bd2 = new data();
		$obj_bd3 = new data ();

		$obj_bd->bd_consultar("Select * from v54t where (id='$id')","No");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$cod_est = $r['cod_est'];
			$tip_piar = $r['tip'];
			$ide=$r['ide'];
			$val_int=$r['val_int'];
			$dia=$r['dia'];
			$car=$r['car'];
			$req=$r['req'];
		}
		$obj_bd1->bd_consultar("Select cod_est, ape_est, nom_est, gru from m10t where (cod_est='$cod_est')","No");
		if ($obj_bd1->numregistros>0)
		{
			$registro1 = $obj_bd1->bd_extraer();
			$ape_est=$registro1['ape_est'];
			$nom_est=$registro1['nom_est'];
			$gru=$registro1['gru'];
			$niv= explode("-",$gru);
			
			$obj_bd2->bd_base_gen();
			$obj_bd2->bd_consultar("SELECT * from m27t where (niv='{$niv[0]}')");
			if($obj_bd2->numregistros>0){
				$registro2 = $obj_bd2->bd_extraer();
				$val_niv=$registro2['val'];
			}
			$obj_bd2 = new data();
		}
		$mat_cod_asi=array();
		$mat_des_asi=array();
		$sql="SELECT v01t.cod_asi, m05t.des FROM v01t INNER JOIN m05t ON v01t.cod_asi=m05t.cod WHERE (ced_pro='$ced') and (est='1') and (gru='$gru') order by m05t.des";
		$obj_bd3->bd_consultar($sql,"no");				
		if ($obj_bd3->numregistros > 0){
			$j=0;
			while ($j<$obj_bd3->numregistros){
				$registro3 = $obj_bd3->bd_extraer();		  
				$cod=trim($registro3[0]);
				$des=trim($registro3[1]);
				$mat_cod_asi[]=$cod;
				$mat_des_asi[]=$des;
				if(($cod_asi=="")&&($j==0)){
					$cod_asi = $cod;
				}
				$j++;
			}
		}
		$req_aju = "1";
		$bar = "";
		$aju_raz="";
		$eva_aju="";
		$nom_arc="";
		$id_piar=0;
		$obj_bd->bd_consultar("Select * from v55t where (per='".$per."') and (cod_est='".$cod_est."') and (tip='".$tip_piar."') and (cod_asi='".$cod_asi."')","No");
		if ($obj_bd->numregistros > 0)
		{
			$r1 = $obj_bd->bd_extraer();
			$id_piar=$r1['id'];
			$est = $r1['est'];
			$req_aju = $r1['req_aju'];
			$jus = $r1['jus'];
			$bar = $r1['bar'];
			$aju_raz=$r1['aju_raz'];
			$eva_aju=$r1['eva_aju'];
			$cap_gus=$r1['cap_gus'];
			$nom_arc=$r1['nom_arc'];
			$val_ind=$r1['val_ind'];
		}else{
			if($per>1){
				$per_ant=$per-1;
				$obj_bd->bd_consultar("Select * from v55t where (per='".$per_ant."') and (cod_est='".$cod_est."') and (tip='".$tip_piar."') and (cod_asi='".$cod_asi."')","No");
				if ($obj_bd->numregistros > 0)
				{
					$r1 = $obj_bd->bd_extraer();
					$id_piar=$r1['id'];
					$est = $r1['est'];
					$req_aju = $r1['req_aju'];
					$jus = $r1['jus'];
					$bar = $r1['bar'];
					$aju_raz=$r1['aju_raz'];
					$eva_aju=$r1['eva_aju'];
					$nom_arc=$r1['nom_arc'];
					$val_ind=$r1['val_ind'];
				}
			}
		}

		
		$pag=$obj_fun->encrypt("desarrollo_inclusion_registrar_guardar");
		$pag1=$obj_fun->encrypt("desarrollo_inclusion_registrar");
		$texto="
		<form action='page.php?p=$pag' method='post' name='frmdig_pla' id='frmdig_pla' enctype='multipart/form-data'>
			<input type='hidden' id='txtgru' name='txtgru' value='$gru'>
			<div id='encabezado'><h2>Estudiante en Inclusi&oacute;n $ano</h2></div>
			<div id='formulario' style='width: 75%; display:inline-block;'>
				<ul>
					<li>
						<label for='txtcod_est'>Código:</label>
						<input type='text' id='txtcod_est' name='txtcod_est' placeholder='00' title='Ej: 01' maxlength='2' pattern='[0-9]{2}' value='{$cod_est}' readonly/>
					</li>
					<li>
						<label for='txtnom'>Estudiante:</label>
						<input type='text' id='txtnom' name='txtnom' title='Nombre del Estudiante' maxlength='255' value='".$ape_est." ".$nom_est."' readonly/>
					</li>
					<li>
						<label for='txttip_piar'>Tipo:</label>
						<input type='text' id='txttip_piar' name='txttip_piar' title='Tipo de Inclusión' maxlength='255' value='".$tip_piar."' readonly/>
					</li>
					<li>
						<label for='txtide' style='vertical-align:top;'>Identificación:</label>
						<textarea id='txtide' name='txtide' Title='Identificación' readonly>$ide</textarea>
					</li>";
		if($tip_piar!="PIAR"){
			$texto.="<div style='display: none;'>";
		}else{
			$texto.="<div style='display: block;'>
					<li>
						<label for='txtreq'>Requiere:</label>
						<select id='txtreq' name='txtreq' disabled>
							<option value='AR' ";if($req=='AR'){$texto.="Selected";}$texto.="/>Ajustes Razonables</option>
							<option value='AM' ";if($req=='AM'){$texto.="Selected";}$texto.="/>Adecuación Metodológica</option>
						</select>
					</li>";			
		}						
		$texto.="	<li>
						<label for='txtval_int' style='vertical-align:top;'>Valoración Interna:</label>
						<textarea id='txtval_int' name='txtval_int' Title='Valoración Interna' readonly>$val_int</textarea>
					</li>";
		if($_SESSION['ver_dia_inc']){						
			$texto.="<li>
						<label for='txtdia' style='vertical-align:top;'>Diagnóstico:</label>
						<textarea id='txtdia' name='txtdia' Title='Valoración Externa' readonly>$dia</textarea>
					</li>";
		}
		$texto.="	<li>
						<label for='txtcar' style='vertical-align:top;'>Caracterización:</label>
						<textarea id='txtcar' name='txtcar' Title='Valoración Externa' readonly>$car</textarea>
					</li>
					</div>
				</ul>
			</div>";
		$archivo="img/fotos_".$_SESSION['ie']."/".$cod_est.".JPG";
		if(!file_exists($archivo)){
			$archivo="img/fotos_".$_SESSION['ie']."/".$cod_est.".jpg";
			if(!file_exists($archivo)){
				$archivo="";
			}
		}
		$texto.="
			<div id='foto_formulario'>
				<div id='foto' style='position:relative'>
					<img src='".$archivo."?".filemtime($archivo)."' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
				</div>
			</div>";
		$texto.="
			<div id='encabezado'><h2>Registro del maestro</h2></div>
			<div id='formulario'>
				<input type='hidden' id='txtidenc' name='txtidenc' value='{$idenc}'>
				<input type='hidden' id='txtid_piar' name='txtid_piar' value='{$id_piar}'>
				<ul>
					<li>
						<label for='cboperiodo'>Período:</label>
					  	<select name='cboperiodo' id='cboperiodo' onchange='cargar_inclusion_estudiante(&quot;$pag1&quot;)'>";
						for($i=1;$i<=$per_act;$i++){
							$texto.="<option value='".$i."'";if($i==$per){$texto.=" selected";}$texto.=">".$i."° período</option>";	
						}
						$texto.="
						</select>						
					</li>
					<li>
						<label for='cboasi' style='vertical-align:top;'>Asignatura:</label>
						<select id='cboasi' name='cboasi' onchange='cargar_inclusion_estudiante(&quot;$pag1&quot;)'>";
		for($ia=0;$ia<(count($mat_cod_asi));$ia++){
			$texto.="		<option value='{$mat_cod_asi[$ia]}' ";if($mat_cod_asi[$ia]==$cod_asi){$texto.="selected";}$texto.=">".$mat_des_asi[$ia]."</option>";
		}
		$mat_cod_ind="";
        $mat_ind_des="";
        $obj_bd1->bd_consultar("SELECT cod, ind_des FROM v38t WHERE (cod_asi='$cod_asi') and (niv='$val_niv') ORDER BY CAST(cod AS SIGNED), id");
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
			$mat_ind_des="No hay Indicadores ...";
			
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
		$texto.="		</select>
					</li>";
		if($tip_piar!="PIAR"){
			$texto.="<li>
						<label for='txtest' style='vertical-align:top;'>Estrategias:</label>
						<textarea id='txtest' name='txtest' Title='Estrategias de apoyo' placeholder='Estrategias de apoyo' required>$est</textarea>
					</li>
					<input type='hidden' id='chkreq_aju' name='chkreq_aju' value=''>
					<input type='hidden' id='txtjus' name='txtjus' value=''>
					<input type='hidden' id='txtbar' name='txtbar' value=''>
					<input type='hidden' id='txtaju_raz' name='txtaju_raz' value=''>
					<input type='hidden' id='txteva_aju' name='txteva_aju' value=''>";
		}else{
			$texto.="<input type='hidden' id='txtest' name='txtest' value=''>
					<input type='hidden' id='txtreq' name='txtreq' value=''>
					<li>
						<label for='chkreq_aju'>Requiere ";if($req=='AM'){$texto.="Adecuaciones";}else{$texto.="Ajustes";}$texto.=":</label>
						<input type='checkbox' id='chkreq_aju' name='chkreq_aju' value='1' ";if($req_aju=="1"){$texto.=" checked";}$texto.=" onchange='mostrar_req_aju(this.id)'/><label for='chkreq_aju' id='lblchkreq_aju' title='Active si requiere ";if($req=='AM'){$texto.="Adecuaciones";}else{$texto.="Ajustes";}$texto.="'><span></span></label>
					</li>
					";
			if($req_aju=="1"){
				$required_bar='required';
				$display_jus='none';
				$required_jus='';
				$required='required'; //para barreras, evaluacion
				$display='block';
				if($req=='AM'){
					$display_req='none';
					$display_est='none';
					$display_dba='none';
					$display_ind='none';
					$display_not = "none";
				}else{
					$display_req='block';
					$display_est='block';
					$display_dba='block';
					if($val_ind=="1"){
						$display_not = "block";
						$display_ind='none';
					}else{
						$display_not = "none";
						$display_ind='block';
					}
				}
			}else{
				$required_bar='';
				$display_bar='none';
				$required_jus='required';
				$display_jus='block';
				$display_est='none';
				$display_dba='none';
				$display_ind='none';
				$display_not = "none";
				$required='';
				$display='none';
			}
			
			$texto.="
				<div id='div_req' style='display: ".$display_req.";'>
					<div id='div_est' style='display: ".$display_est.";'>
						<li>						
							<div id='encabezado'><h2>Estándares Básicos de Competencia</h2></div>
							<ul id='uldig_val' style='max-width: 95%; margin:0 auto; height: 100px; resize: vertical; overflow-y: scroll; border:0.1em solid #c1c1c1;'>";
			$obj_bd2->bd_consultar("Select * from m55t where (niv='".$val_niv."') and (cod_asi='".$cod_asi."') order by id");
			$j=0;
			if ($obj_bd2->numregistros > 0)
			{
				
				while ($j<$obj_bd2->numregistros){
					$registro2 = $obj_bd2->bd_extraer();
					
			  		$texto.="	<li id='li_est_".$registro2['cod']."' style='border-bottom:0.1em solid #c1c1c1;'>";
					$activo=false;
					if($id_piar!=0){
						$sql="";
						$obj_bd3->bd_consultar("Select * from v56t_".$per." where (id_piar='".$id_piar."') and (cod='".$registro2['cod']."') and (tip='0')","no");
						if($obj_bd3->numregistros > 0){
							$activo=true;
						}
					}
					$texto.="		<div style='width:5%; display: inline-block;'>
										<input type='hidden' id='txtest_piar_".$j."' name='txtest_piar_".$j."' value='".$registro2['cod']."'>
										<input type='checkbox' id='chkest_piar_".$j."' name='chkest_piar_".$j."' value='1' ";if($activo){$texto.=" checked";}$texto.=" />
										<label for='chkest_piar_".$j."' id='lblchkest_piar_".$j."'><span></span></label>
									</div>";
					$texto.="		<div style='width:90%; display: inline-block;'>".$registro2['ind_des']."</div>";
					$texto.="	</li>";
					$j++;
				}
			}
			$texto.="
								<input type='hidden' id='txtcan_est' name='txtcan_est' value='$j'>
							</ul><br>
						</li>
					</div>";
			$texto.="
					<div id='div_dba' style='display: ".$display_dba.";'>
						<li>
							<div id='encabezado'><h2>Derechos Básicos de Aprendizaje (DBA)</h2></div>
							<ul id='uldig_val' style='max-width: 95%; margin:0 auto; height: 100px; resize: vertical; overflow-y: scroll; border:0.1em solid #c1c1c1;'>";
			$obj_bd2->bd_consultar("Select * from m56t where (niv='".$val_niv."') and (cod_asi='".$cod_asi."') order by id");
			$j=0;
			if ($obj_bd2->numregistros > 0)
			{
				
				while ($j<$obj_bd2->numregistros){
					$registro2 = $obj_bd2->bd_extraer();
					
			  		$texto.="	<li id='li_dba_".$registro2['cod']."' style='border-bottom:0.1em solid #c1c1c1;'>";
					
					$activo=false;
					if($id_piar!=0){
						$sql="";
						$obj_bd3->bd_consultar("Select * from v56t_".$per." where (id_piar='".$id_piar."') and (cod='".$registro2['cod']."') and (tip='1')","no");
						if($obj_bd3->numregistros > 0){
							$activo=true;
						}
					}
					$texto.="		<div style='width:5%; display: inline-block;'>
										<input type='hidden' id='txtdba_piar_".$j."' name='txtdba_piar_".$j."' value='".$registro2['cod']."'>
										<input type='checkbox' id='chkdba_piar_".$j."' name='chkdba_piar_".$j."' value='1' ";if($activo){$texto.=" checked";}$texto.=" />
										<label for='chkdba_piar_".$j."' id='lblchkdba_piar_".$j."'><span></span></label>
									</div>";
					$texto.="		<div style='width:90%; display: inline-block;'>".$registro2['ind_des']."</div>";								
					$texto.="	</li>";
					$j++;
				}
			}
			$texto.="
								<input type='hidden' id='txtcan_dba' name='txtcan_dba' value='$j'>
							</ul><br>
						</li>
					</div>";
			$texto.="
					<li id='lireq_val_ind' style='display: ".$display_est.";'>
						<label for='chkval_ind'>Requiere Valoración Individual:</label>
						<input type='checkbox' id='chkval_ind' name='chkval_ind' value='1' ";if($val_ind=="1"){$texto.=" checked";}$texto.=" onchange='mostrar_pla_not_val_ind(this.id)'/><label for='chkval_ind' id='lblchkval_ind' title='Active si requiere valoración Individual'><span></span></label>
					</li>
					<div id='div_ind' style='display: ".$display_ind.";'>					
						<li>
							<div id='encabezado'><h2>Indicadores de Desempeño</h2></div>
							<ul id='uldig_val' style='max-width: 95%; margin:0 auto; height: 150px; resize: vertical; overflow-y: scroll; border:0.1em solid #c1c1c1;'>";
			$obj_bd2->bd_consultar("Select * from v38t where (niv='".$val_niv."') and (cod_asi='".$cod_asi."') order by CAST(cod AS SIGNED), id");
			$j=0;
			if ($obj_bd2->numregistros > 0)
			{
				while ($j<$obj_bd2->numregistros){
					$registro2 = $obj_bd2->bd_extraer();
					
			  		$texto.="	<li id='li_ind_".$registro2['cod']."' style='border-bottom:0.1em solid #c1c1c1;'>";
					
					$activo=false;
					if($id_piar!=0){
						$sql="";
						$obj_bd3->bd_consultar("Select * from v56t_".$per." where (id_piar='".$id_piar."') and (cod='".$registro2['cod']."') and (tip='2')","no");
						if($obj_bd3->numregistros > 0){
							$activo=true;
						}
					}
					$texto.="		<div style='width:5%; display: inline-block;'>
										<input type='hidden' id='txtind_piar_".$j."' name='txtind_piar_".$j."' value='".$registro2['cod']."'>
										<input type='checkbox' id='chkind_piar_".$j."' name='chkind_piar_".$j."' value='1' ";if($activo){$texto.=" checked";}$texto.=" />
										<label for='chkind_piar_".$j."' id='lblchkind_piar_".$j."'><span></span></label>
									</div>";
					$texto.="		<div style='width:90%; display: inline-block;'>".$registro2['ind_des']."</div>";								
					$texto.="	</li>";
					$j++;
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
				$editar='true';
			}else{
				if($rea_cie=="NO"){
					$permiso='true';
					$editar='true';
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
			$tot_por=0;
			$obj_bd2->bd_consultar("Select * from v05t where (cod_est='".$cod_est."') and (cod_asi='".$cod_asi."') and (per='".$per."') order by id");
			$i=0;
			if ($obj_bd2->numregistros > 0)
			{
				
				while ($i<$obj_bd2->numregistros){
					$registro2 = $obj_bd2->bd_extraer();
					$id=$registro2['id'];
					$por=$registro2['por'];

					$tot_por+=$por;

					$i++;
				}
			}
			$texto.="
								<input type='hidden' id='txtcan_ind' name='txtcan_ind' value='$j'>
							</ul><br>
						</li>
					</div>
					<div id='div_not' style='display: ".$display_not.";'>
						<li>
							<div id='encabezado'>
								<h2>
									Planeador de Notas 
									<button type='button' class='bot_for' name = 'agregar' onclick='nota_crear(&quot;$mat_cod_ind&quot;,&quot;$mat_ind_des&quot;,&quot;$mat_pro_cod&quot;,&quot;$mat_pro_des&quot;,&quot;".$_SESSION['not_por']."&quot;)'><i class='fa fa-plus fa-fw'></i> Nota</button>
									<div style='display: inline-block; width:30%; float: right;'>
										Total Planeado: 
										<input type='number' step='any' name='txttot_por' id='txttot_por' value='".$tot_por."' title = 'Total Planeado' style='width:20%' readonly>
										";if($_SESSION['not_por']==""){$texto.="%";}$texto.="
										";if($tot_por!=0){$texto.="<button type='button' class='bot_for' name = 'agregar' onclick='mostrar_val_ind()'><i class='fas fa-user-edit'></i> Valoraciones</button>";}$texto.="
									</div>
								</h2>
							</div>
							<div id='detalle1' class='detalle' style='max-width: 95%; margin:0 auto; height: 150px; resize: vertical; overflow-y: scroll; border:0.1em solid #c1c1c1;'>";
						$obj_bd2->bd_consultar("Select * from v05t where (cod_est='".$cod_est."') and (cod_asi='".$cod_asi."') and (per='".$per."') order by id");
						$i=1;
						if ($obj_bd2->numregistros > 0)
						{
							
							while ($i<=$obj_bd2->numregistros){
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
								if ($obj_bd1->numregistros > 0){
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
												$texto.="<i class='fas fa-check'>*</i><input type='hidden' name='chk".$i."' id='chk".$i."' value='1'>";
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
									$texto.=">
									</li>";
							}
							$texto.="
									<li style='width:40%;'><textarea cols='50' id='txtdes".$i."' name='txtdes".$i."' placeholder='Descripción' title='Descripción' style='width:100%' required";if($ced!=$ced_mae){if($coo!="1"){$texto.=" readonly";}}$texto.=">$des</textarea></li>
									<li style='width:45%;'>";
									$obj_bd1->bd_consultar("SELECT cod, ind_des FROM v38t WHERE (cod_asi='$cod_asi') and (niv='$val_niv') ORDER BY cod");
									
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
								$i++;
							}
						}
				$i=$i-1;
				$texto.="		<input type='hidden' id='txtcon' name='txtcon' value='$i'>
								<input type='hidden' name='max' id='max' value='100'/>
							</div>
							<br>
						</li>
					</div>
					<div id='div_val_ind' style='display: none;'>
						<li>
							<div id='encabezado'>
								<h2 style='height: 50px;'>
									
										Valoraciones Individuales del Estudiante
										<button type='button' class='bot_for' style='float: right;' name = 'ver_notas' onclick='ocultar_val_ind()'><i class='fas fa-user-edit'></i> Notas</button>
									
								</h2>
							</div>
							<ul id='uldig_val' style='max-width: 95%; margin:0 auto; height: 150px; resize: vertical; overflow-y: scroll; border:0.1em solid #c1c1c1;'>
							<div id='tabla'>";
			$pag=$obj_fun->encrypt('academico_valoraciones_digitar_guardar');
			$pag4=$obj_fun->encrypt('academico_valoraciones_digitar_borrar');
			$pag5=$obj_fun->encrypt('academico_valoraciones_digitar_guardar_cambio_nota');
			
			date_default_timezone_set("America/Bogota");
			$hor=date('H:i', time());
			$fec=date('Y-m-d', time());

			$asi=$cod_asi;							
			$tabla="v10t_".$per;
			$consulta="Select cod_est, ape_est, nom_est from m10t where (cod_est='$cod_est')";
			$obj_bd->bd_consultar($consulta);
			$texto.="
								<table class='styled-table' style='font-size: 1em;'>
								  <thead>
									<tr>
									  	<th rowspan='2'>Código</th>
										<th rowspan='2'>Nombre</th>";
								
								$obj_bd1->bd_consultar("SELECT id, des, fec_act, por FROM v05t WHERE (gru='$gru') and (per='$per') and (cod_asi='$asi') and (cod_est='".$cod_est."') and (inc='1') order by id");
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
						$acu=0;
						$can_not=0;
						$cad_not="";
						$cad_por="";
						$cad_id="";
						$registro=$obj_bd->bd_extraer();
						$linea=1;			  
						$texto.="	<tr>";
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
							  		$consulta2="SELECT val_not, fec, v10t_".$per.".ced_mae, id_not FROM (v10t_".$per." INNER JOIN v05t ON v10t_".$per.".id_not=v05t.id) WHERE (v10t_".$per.".cod_est='{$registro[0]}') and (v10t_".$per.".cod_asi='$asi') and (v10t_".$per.".gru='$gru') AND (v05t.inc='1') order by id_not";
									/*$texto.="<td>{$consulta2}</td>";	*/
									$msgalert=$consulta2;
									print "<script>alert('".$msgalert."')</script>";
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
						
			$texto.="			   </body>
							  	</table>
							</div>
							</ul><br>
						</li>
					</div>
				</div>
					<li>
						<label for='txtcap_gus' style='vertical-align:top;'>Capacidades, Gustos e Intereses:</label>
						<textarea id='txtcap_gus' name='txtcap_gus' Title='Capacidades, Gustos e Intereses' placeholder='Capacidades, Gustos e Intereses' ".$required.">$cap_gus</textarea>
					</li>
					<li id='libar' style='display: ".$display.";'>
						<label id='lblbar' for='txtbar' style='vertical-align:top;'>";if($req=='AM'){$texto.="Retos o Dificultades";}else{$texto.="Barreras";}$texto.=":</label>
						<textarea id='txtbar' name='txtbar' Title='Barreras' placeholder='Barreras' ".$required_bar.">$bar</textarea>
					</li>
					<li id='lijus' style='display: ".$display_jus.";'>
						<label id='lblbar' for='txtjus' style='vertical-align:top;'>Justificación:</label>
						<textarea id='txtjus' name='txtjus' Title='Justificación' placeholder='Justificación' ".$required_jus.">$jus</textarea>
					</li>
					<div id='divaju' style='display: ".$display.";'>			
						<li>
							<label for='txtaju_raz' style='vertical-align:top;'>";if($req=='AM'){$texto.="Adecuación Metodológica";}else{$texto.="Ajustes Razonables";}$texto.=":</label>
							<textarea id='txtaju_raz' name='txtaju_raz' title='Ajustes Razonables' placeholder='";if($req=='AM'){$texto.="Adecuación Metodológica";}else{$texto.="Ajustes Razonables";}$texto.="' ".$required.">$aju_raz</textarea>
						</li>
						<li>
							<label for='txteva_aju' style='vertical-align:top;'>Evaluación de los Ajustes:</label>
							<textarea id='txteva_aju' name='txteva_aju' Title='Evaluación de los Ajustes' placeholder='Evaluación de los Ajustes' ".$required.">$eva_aju</textarea>
						</li>
						
						<li>
							<label for='txtarc' style='vertical-align:top;'>Adjuntar Evidencia (opcional):</label>
							<input type='file' name='txtarc' id='txtarc' accept='.xlsx,.xls, .doc, .docx, .ppt, .pptx, .txt, .pdf, audio/*,video/*,image/*'>";
							if($nom_arc!=''){
								$carpeta = "uploads/estudiantes/".$cod_est."/inclusion/".$ano."/".$cod_asi."/";
								$archivo = $nom_arc;
								$texto.="<a href='".$carpeta.$archivo."?".filemtime($carpeta.$archivo)."'>$nom_arc</a>";
							}
			$texto.="
						</li>
						
					</div>";
		}
		if(($fec<=$fec_cie)||($coo=="1")){
			$texto.="<li><br></li>
					<li>
						<button type='submit' class='bot_for'><i class='fas fa-save'></i>  Enviar/ Guardar</button>
					</li>";
		}
		$texto.="</ul>
			</div>;";
		return $texto;		
	}

	function desarrollo_inclusion_registrar_guardar()
	{	
		$obj_fun= new functions();
		@session_start();
		$ced_pro =$_SESSION['ced_pro'];
		$per_act=$this->buscar_periodo();

		date_default_timezone_set("America/Bogota");
		$hor_cre=date('H:i', time());
		$fec_cre=date('Y-m-d', time());
		$ano_lec=$_SESSION['ano_lec'];		

		$gru 		=$_POST['txtgru'];
		$codigo_est =$_POST['txtcod_est'];
		$id_piar	=$_POST['txtid_piar'];
		$per		=$_POST['cboperiodo'];
		$cod_est	=$_POST['txtcod_est'];
		$cod_asi	=$_POST['cboasi'];
		$tip_piar	=$_POST['txttip_piar'];
		$est		=addslashes(trim($_POST['txtest']));
		$req_aju	=$_POST['chkreq_aju'];
		$jus		=addslashes(trim($_POST['txtjus']));
		$bar		=addslashes(trim($_POST['txtbar']));
		$aju_raz	=addslashes(trim($_POST['txtaju_raz']));
		$eva_aju	=addslashes(trim($_POST['txteva_aju']));
		$cap_gus	=addslashes(trim($_POST['txtcap_gus']));
		$val_ind	=$_POST['chkval_ind'];

		$can_est	=$_POST['txtcan_est'];
		$can_dba	=$_POST['txtcan_dba'];
		$can_ind	=$_POST['txtcan_ind'];
		$can_not = 0;
		if($val_ind=='1'){
			$can_not	=$_POST['txtcon'];
		}

		if($tip_piar!='PIAR'){
			$req_aju="";
			$jus="";
			$bar="";
			$aju_raz="";
			$eva_aju="";
			$can_est	=0;
			$can_dba	=0;
			$can_ind	=0;
		}else{
			$est="";
			if($req_aju==""){
				$bar="";
				$aju_raz="";
				$eva_aju="";
				$can_est	=0;
				$can_dba	=0;
				$can_ind	=0;
			}else{
				$jus="";
			}
		}
		$nom_arc    ='';
		if (($_SERVER['REQUEST_METHOD'] == 'POST') and isset($_FILES['txtarc'])){
			$nombre_archivo = basename($_FILES['txtarc']['name']);
			if($nombre_archivo!=''){
				$carpeta = 'uploads/';
				if(!file_exists($carpeta)){
				  mkdir($carpeta);
				}
				$carpeta = 'uploads/estudiantes/';
				if(!file_exists($carpeta)){
				  mkdir($carpeta);
				}
				$carpeta = 'uploads/estudiantes/'.$cod_est.'/';
				if(!file_exists($carpeta)){
				  mkdir($carpeta);
				}
				$carpeta = 'uploads/estudiantes/'.$cod_est.'/inclusion/';
				if(!file_exists($carpeta)){
				  mkdir($carpeta);
				}
				$carpeta = 'uploads/estudiantes/'.$cod_est.'/inclusion/'.$ano_lec.'/';
				if(!file_exists($carpeta)){
				  mkdir($carpeta);
				}
				$carpeta = 'uploads/estudiantes/'.$cod_est.'/inclusion/'.$ano_lec.'/'.$cod_asi.'/';
				if(!file_exists($carpeta)){
				  mkdir($carpeta);
				}

				 
				$tipo_archivo = $_FILES['txtarc']['type']; 
				$tamano_archivo = $_FILES['txtarc']['size'];
				$tmp_archivo=$_FILES['txtarc']['tmp_name'];
				$destino=$carpeta.$nombre_archivo;
				if(file_exists($destino)){
					unlink($destino);
				}
				$estado = "";
				if(!move_uploaded_file($tmp_archivo, $destino)){
					$texto='ADVERTENCIA!. \\n \\n El archivo adjunto NO se ha podido subir.';
					print "<script>alert('".$texto."')</script>";
				}else{
					$nom_arc=$nombre_archivo;
				}
			}
		}

		$obj_bd = new data();
		$obj_bd2 = new data();

		$texto='GUARDADO!. \\n \\n Se ha registrado con éxito.';
		
		$obj_bd->bd_consultar("Select * from v55t where (per='".$per."') and (cod_est='".$cod_est."') and (tip='".$tip_piar."') and (cod_asi='".$cod_asi."')","No");
		if ($obj_bd->numregistros == 0){
			$campos2="per, cod_est, cod_asi, tip, est, req_aju, jus, bar, aju_raz, eva_aju, cap_gus, nom_arc, val_ind, ced_pro, fec_cre, hor_cre";
			$valores2="'$per', '$cod_est', '$cod_asi', '$tip_piar', '$est', '$req_aju', '$jus', '$bar', '$aju_raz', '$eva_aju', '$cap_gus', '$nom_arc', '$val_ind','$ced_pro', '$fec_cre', '$hor_cre'";
			$obj_bd->bd_insertar('v55t',$campos2,$valores2,"no");

			$obj_bd->bd_consultar("Select * from v55t where (per='".$per."') and (cod_est='".$cod_est."') and (tip='".$tip_piar."') and (cod_asi='".$cod_asi."')","No");
			if ($obj_bd->numregistros > 0){
				$registro = $obj_bd->bd_extraer();
				$id_piar = $registro['id'];
			}

		}else{
			$condicion = "(per='".$per."') and (cod_est='".$cod_est."') and (tip='".$tip_piar."') and (cod_asi='".$cod_asi."')";
			$valores = "est='$est', req_aju='$req_aju', jus='$jus', bar='$bar', aju_raz='$aju_raz', eva_aju='$eva_aju', cap_gus='$cap_gus', val_ind='$val_ind', ced_pro='$ced_pro', fec_cre='$fec_cre', hor_cre='$hor_cre'";
			if($nom_arc!=''){
				$valores .= ", nom_arc='$nom_arc'";
			}
			$obj_bd->bd_modificar_cond("v55t",$valores,$condicion,"no");
		}

		if(($can_est>0)||($can_dba>0)||($can_ind>0)){
			if($id_piar!=0){
				$condicion = "id_piar='".$id_piar."'";
				$obj_bd->bd_eliminar_cond('v56t_'.$per,$condicion,"no");
			}
			for($i=0;$i<$can_est;$i++){
				$cod_est=$_POST['txtest_piar_'.$i];
				$chkest=$_POST['chkest_piar_'.$i];
				if($chkest=='1'){
					$campos = "id_piar, tip, cod, usu, fec, hor";
					$valores = "'$id_piar', '0', '$cod_est', '$ced_pro', '$fec_cre', '$hor_cre'";
					$obj_bd->bd_insertar('v56t_'.$per,$campos,$valores,"no");
				}
			}

			for($i=0;$i<$can_dba;$i++){
				$cod_dba=$_POST['txtdba_piar_'.$i];
				$chkdba=$_POST['chkdba_piar_'.$i];
				if($chkdba=='1'){
					$campos = "id_piar, tip, cod, usu, fec, hor";
					$valores = "'$id_piar', '1', '$cod_dba', '$ced_pro', '$fec_cre', '$hor_cre'";
					$obj_bd->bd_insertar('v56t_'.$per,$campos,$valores,"no");
				}
			}
			if($val_ind==""){
				for($i=0;$i<$can_ind;$i++){
					$cod_ind=$_POST['txtind_piar_'.$i];
					$chkind=$_POST['chkind_piar_'.$i];
					if($chkind=='1'){
						$campos = "id_piar, tip, cod, usu, fec, hor";
						$valores = "'$id_piar', '2', '$cod_ind', '$ced_pro', '$fec_cre', '$hor_cre'";
						$obj_bd->bd_insertar('v56t_'.$per,$campos,$valores,"no");
					}
				}

				$condicion = "(per='".$per."') and (cod_est='".$cod_est."') and (cod_asi='".$cod_asi."') and (inc='1')";
				$obj_bd->bd_eliminar_cond('v05t',$condicion,"no");

			}else{
				$condicion = "id_piar='$id_piar'";
				$obj_bd->bd_eliminar_cond('v56t_'.$per,$condicion,"no");
				
				$i=1;
				$j=1;
				$calcular_definitiva=false;
				while ($i<=$can_not){

					$chkdes=$_POST['chk'.$i];
					$id=$_POST['txtid'.$i];
					$por=$_POST['txtpor'.$i];
					$des=addslashes($_POST['txtdes'.$i]);
					$ind_des=($_POST['cboind'.$i]);
					$cod_pro=addslashes($_POST['cbopro'.$i]);
					
					if($chkdes=='1'){
						if($des!=''){
							if($id!=0){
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
							}else{
								$campos="ced_mae, cod_asi, gru, cod_est, per, por, des, ind_des, cod_pro, fec_cre, hor_cre, inc";
								$valores="'$ced_pro', '$cod_asi', '$gru', '$codigo_est', '$per', '$por', '$des', '$ind_des', '$cod_pro', '$fec_cre', '$hor_cre', '1'";
								$obj_bd->bd_insertar('v05t',$campos,$valores,"no");

								if($_SESSION['not_por']!=""){
									$calcular_definitiva = true;
								}
								$j+=1;
							}
						}
					}else{
						if($id!=0){
							$condicion="(id='$id')";
							$obj_bd->bd_eliminar_cond('v05t',$condicion,"no");
						}
					}
					$i+=1;
				}

				if($calcular_definitiva==true){
					$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est, m03t.niv, per_pro_ant FROM (m10t INNER JOIN m03t ON m10t.gru=m03t.gru) where (m10t.cod_est='$cod_est')","no");
					if ($obj_bd->numregistros>0)
					{
						$i=0;
					
						$registro=$obj_bd->bd_extraer();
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
			}
		}
		print "<script>alert('".$texto."')</script>";
		$pag='desarrollo_inclusion';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
			
	}

	function desarrollo_inclusion_papelera()
	{
		$ced=$_POST['txtbus'];
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced_pro=$_SESSION['ced_pro'];
		$usu=$_SESSION['usu'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$cat=$_SESSION['categoria'];

		$per_act=$this->buscar_periodo();
		$per=$per_act;
		if(isset($_REQUEST['per'])){$per=$_REQUEST['per'];}
		$letra=$_REQUEST['l'];
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('desarrollo_inclusion');
		$pag1=$obj_fun->encrypt('desarrollo_inclusion_crear');
		$pag2=$obj_fun->encrypt('desarrollo_inclusion_papelera');

		$cp="";
		$texto="";
		if($cat=="maestros"){
			$texto="<div id='superior_lista'>";
			$texto.="</div>";
		}
		$texto.="
				<div id='menu_buscar'>
				<ul>
					<li>";
			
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
			$texto.="<div id='encabezado_lista'><h2>Estudiantes en Inclusión ELIMINADOS $ano</h2></div>";
		}
		else
		{
			$texto.="<div id='encabezado_lista'><h2>Estudiantes en Inclusión ELIMINADOS - Filtro por $letra $ano</h2></div>";
		}
		$dep="";
		//quiero mirar quien ingresa si es profesional o es maestro
		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd2 = new data();
		if($cat=="maestros"){
			//desarrollo humano
			switch($sec){
				case 0:
					$li="-4";$ls="5";
					break;
				case 1:
					$li="6";$ls="11";
					break;
				case 2:
					$li="-4";$ls="11";
					break;
			}
			$sql="SELECT v54t_eli.id, m10t.gru, v54t_eli.cod_est, m10t.ape_est, m10t.nom_est, v54t_eli.tip FROM ((v54t_eli INNER JOIN m10t ON v54t_eli.cod_est=m10t.cod_est) INNER JOIN m03t ON m10t.gru=m03t.gru) where ((m03t.niv>='".$li."') and (m03t.niv<='".$ls."')) AND (m10t.ape_est like '".$letra."%') order by m10t.gru, m10t.ape_est, m10t.nom_est";
			$obj_bd->bd_consultar($sql);
		
			$texto.="<div id='listado'>
						<ul>";
			if ($obj_bd->numregistros > 0)
			{
				$texto.="<li>
							 <div id='col1' style='width:5%'><h4>Grupo</h4></div>
							 <div id='col2' style='width:10%'><h4>Codigo</h4></div>
							 <div id='col3' style='width:27%'><h4>Apellidos</h4></div>
							 <div id='col4' style='width:27%'><h4>Nombres</h4></div>
							 <div id='col5' style='width:20%'><h4>Tipo</h4></div>
							 <div id='col6' style='width:3%'><img src='img/refresh.png' width='20' height='20' title='Señale un registro para Restaurar'></div>
						</li>";
				
				$pag=$obj_fun->encrypt('desarrollo_inclusion_papelera_restaurar');
				$men='CANCELAR';
				$mensaje='Restaurar';
				
				$i=0;
				$fondo=false;
				$fila=0;
		        $tot_ti=3;
				while ($i<$obj_bd->numregistros)
				{
					$registro=$obj_bd->bd_extraer();						
						  
					$id=$registro[0];
					$idenc=$obj_fun->encrypt($id);
					$gru=$registro[1];
					$cod_est=$registro[2];
					$ape_est=$registro[3];
					$nom_est=$registro[4];
					$tipo=$registro[5];
					$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
								<div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.="";$texto.=">								
									<div id='col1' style='width:5%'>$gru</div>
									<div id='col2' style='width:10%'>$cod_est</div>
									<div id='col3' style='width:27%; text-align:left'>$ape_est</div>
									<div id='col4' style='width:27%; text-align:left'>$nom_est</div>
									<div id='col5' style='width:20%'>$tipo</div>
									<div id='col6' style='width:3%'><a href=# onclick='accion_registro(&quot;$pag&quot;,&quot;$idenc&quot;,&quot;$mensaje&quot;,&quot;$cp&quot;)'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/refresh.png' width='20' height='20' title='Restaurar'></a></div>
								</div>
							 </li>";
					$i+=1;
					$fila++;
					$fondo=!$fondo;
				}
			}
			$texto.="</ul>
					</div>";
			
		}
		
		return $texto;	
	}

	function desarrollo_inclusion_papelera_restaurar()
	{	
		@session_start();
		$ced 	 = $_SESSION['ced_pro'];
		$ape_pro = $_SESSION['ape_pro'];
		$nom_pro = $_SESSION['nom_pro'];
		$tip	 = $_SESSION['tip'];

		$obj_fun= new functions();
		$idenc=$_REQUEST['id'];
		$id=$obj_fun->decrypt($idenc);

		$per=$this->buscar_periodo();

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_bd = new data ();
			
		$obj_bd->bd_consultar("INSERT INTO v54t select * from v54t_eli where (id='$id')");
		
		$condicion="id='$id'";
		$obj_bd->bd_eliminar_cond("v54t_eli",$condicion);

		$texto='RESTAURADO!. \\n \\n El ingreso se ha RESTAURADO con éxito.';

		print "<script>alert('".$texto."')</script>";
		$pag='desarrollo_inclusion_papelera';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	

		return $texto;
	}

/********************************************************* EMPLEADOS *******************************************************************/
	function desarrollo_remisiones_empleados()
	{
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
		$pag=$obj_fun->encrypt('desarrollo_remisiones_empleados');
		$pag1=$obj_fun->encrypt('desarrollo_remisiones_empleados_crear');

		$cp="";

		$texto="<div id='superior_lista'>";
		$texto.="<div id='superior_lista_boton1'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag1&quot;)'><i class='fa fa-plus fa-fw'></i> Crear</button></div>";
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
			$texto.="<div id='encabezado_lista'><h2>Empleados Atendidos $ano</h2></div>";
		}
		else
		{
			$texto.="<div id='encabezado_lista'><h2>Empleados Atendidos Filtrados por $letra $ano</h2></div>";
		}
		if($per_act=="1"){
			$fec_ini=date("Y-m-d",strtotime($ano."-01-01"));
		}else{
			$fec_ini=date("Y-m-d",strtotime($_SESSION["fin_".($per_act-1)]));		
		}
		$fec_fin=date("Y-m-d",strtotime($_SESSION["fin_".$per_act]));
		$dep="";
		//quiero mirar quien ingresa si es profesional o es maestro
		if($cat=="maestros"){
			if($tip=="2"){  //desarrollo humano o maestro de pastoral
				$obj_bd = new data ();
				$obj_bd->bd_consultar("Select * from m20t where (ced_pro='$ced_pro')");
				if ($obj_bd->numregistros>0)
				{
					$registro=$obj_bd->bd_extraer();
					if(strpos(trim($registro['car']), "Psicólo")===false){
						if(strpos(trim($registro['car']), "Psicolo")===false){
							if(strpos(trim($registro['car']), "Fonoaud")===false){
								if(strpos(trim($registro['car']), "Psicope")===false){
									$dep="";
								}else{
									$dep="S";
								}
							}else{
								$dep="F";
							}
						}else{
							$dep="P";
						}
					}else{
						$dep="P";
					}
					
				}
			}else{
				if($tip=="3"){
					$dep="E";  //maestro de pastoral
					$sec=2;
				}
			}
			
		}else{
			if($cat=="empleados"){
				if($tip=="5"){  //enfermería
					$dep="R";
				}
			}
		}
		$sql="SELECT id, fec_ate, ced_emp, nom_emp FROM v59t where (dep='$dep') and (nom_emp like '".$letra."%') order by fec_ate, ced_emp, nom_emp";
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd->bd_consultar($sql);		
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:15%'><h4>Fecha</h4></div>
						 <div id='col3' style='width:27%'><h4>Dependencia</h4></div>
						 <div id='col4' style='width:45%'><h4>Empleado</h4></div>";
			if(($tip=="2")||($tip=="3")||($tip=="5")){			 
				$texto.="<div id='col5' style='width:3%'><img src='img/vista.png' width='20' height='20' title='Señale un registro para Consultar'></div>";
			}
			$texto.="</li>";
			
			$pag=$obj_fun->encrypt('desarrollo_remisiones_empleados_editar');
			$pag1=$obj_fun->encrypt('desarrollo_remisiones_empleados_editar_formulario');
			$pag2=$obj_fun->encrypt('desarrollo_remisiones_empleados_eliminar');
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
				$fec_ate=$registro["fec_ate"];
				$nom_emp=$registro["nom_emp"];
				switch ($dep){
					case "P":
						$dependencia="Psicología";
						break;
					case "F":
						$dependencia="Fonoaudiología";
						break;
					case "E":
						$dependencia="Pastoral";
						break;
					case "R":
						$dependencia="Enfermería";
						break;
					case "S":
						$dependencia="Psicopedagogía";
						break;					
				}
				
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							<div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.="";$texto.=">								
								<div id='col1' style='width:15%'>$fec_ate</div>
								<div id='col3' style='width:27%'>$dependencia</div>
								<div id='col4' style='width:45%; text-align:left'>$nom_emp</div>";
				if(($tip=="2")||($tip=="3")||($tip=="5")){
					$texto.="	<div id='col5' style='width:3%'><a href='page.php?p=$pag1&c=$idenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/vista.png' width='20' height='20' title='Consultar'></a></div>";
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

	function desarrollo_remisiones_empleados_crear()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$cedula=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];
		$cat=$_SESSION['categoria'];

		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());
		$per_act=$this->buscar_periodo();
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('desarrollo_remisiones_empleados_crear_formulario');

		$texto="
		<div id='encabezado'><h2>Registro de atenciones $ano</h2></div>
		<form name='frmgru_asi' action='page.php?p=".$pag."' method='post' enctype='multipart/form-data'>
			<div id='formulario'>
				<ul>";
			$texto.="
					<li>
						<label for='cbotipo'>Tipo:</label>
						<select name='cbotipo' id='cbotipo' onChange='cargarEmpleadosTipo(this.id)'>
							<option value='pedagogico' selected>Pedagógico</option>
							<option value='administrativo'>Administrativo</option>
						</select>
					</li>
					<li>
						<label for='txtced_pro'>Empleado:</label>
						<select name='txtced_pro' id='txtced_pro' required>
							<option value='' selected>Seleccione un empleado</option>";
			$obj_bd = new data();
			$obj_bd->bd_consultar("select ced_pro, ape_pro, nom_pro  from m02t order by nom_pro, ape_pro");
			if($obj_bd->numregistros>0){
				$i=0;
				while ($i<$obj_bd->numregistros){
					$registro = $obj_bd->bd_extraer();
					$ced_pro=$registro['ced_pro'];
					$ape_pro=$registro['ape_pro'];
					$nom_pro=$registro['nom_pro'];
					$texto.="<option value='$ced_pro'>$nom_pro $ape_pro</option>";
					$i++;
				}
			}
			$texto.="	</select>
					</li>
					<li>
						<label for='cboasignaturas'>Atiende:</label>
						<select disabled='disabled' name='cboasignaturas' id='cboasignaturas'>";
						if($coo=="1"){
							$texto.="<option value='102'>Coordinación Académica</option>";
						}else{
							switch ($tip) {
								case '1':
									$texto.="<option value='100'>Coordinación de Sección</option>";
									break;
								case '2':
									$texto.="<option value='101'>Desarrollo Humano</option>";
									break;
								case '3':
									$texto.="<option value='103'>Pastoral</option>";
									break;
								case '5':
									$texto.="<option value='105'>Enfermer&iacute;a</option>";
									break;
								default:
									$texto.="<option value='0'>Seleccione una asignatura...</option>";
									break;
							}
						}
				$texto.="</select>
					</li>					
					<li><br></li>
					<li style='text-align: center;'>
						<button type='submit' class='bot_for' id='citar'><i class='fas fa-address-book'></i> Atención</button>
					</li>";
		$texto.="</ul>
			</div>			
		    			
		</form>";		
		return $texto;			   
	}

	function desarrollo_remisiones_empleados_crear_formulario()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$coo=$_SESSION['coo'];
		$cat=$_SESSION['categoria'];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$tip_emp = $_POST['cbotipo'];
		$ced_emp = $_POST['txtced_pro'];
		
		$obj_bd = new data ();
		if($coo=="1"){
			$nom_asi="Coordinación Académica";
		}else{
			switch ($tip) {
				case '1':
					$nom_asi="Coordinación de Sección";
					break;
				case '2':
					$nom_asi="Desarrollo Humano";
					break;
				case '3':
					$nom_asi="Pastoral";
					break;
				case '5':
					$nom_asi="Enfermería";
					break;
				default:
					
					$obj_bd->bd_consultar("SELECT * from m05t where (cod='{$var_cp[2]}')");
					if ($obj_bd->numregistros>0)
					{
						$registro = $obj_bd->bd_extraer();
						$nom_asi = $registro['des'];
					}
					break;
			}
		}
		if($tip_emp=='pedagogico'){
			$tabla = "m02t";
		}else{
			$tabla = "m09t";
		}
		$obj_bd->bd_consultar("Select ced_pro, ape_pro, nom_pro from ".$tabla." where (ced_pro='$ced_emp')");
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
			$ape_pro=$registro['ape_pro'];
			$nom_pro=$registro['nom_pro'];
		}
		$dep="";
		$acompanante=0;
		if($tip=="2"){
			$acompanante=1;
			$obj_bd->bd_consultar("Select * from m20t where (ced_pro='$ced')");
			if ($obj_bd->numregistros>0)
			{
				$registro=$obj_bd->bd_extraer();
				if(strpos(trim($registro['car']), "Psicólo")===false){
					if(strpos(trim($registro['car']), "Psicolo")===false){
						if(strpos(trim($registro['car']), "Fonoaud")===false){
							if(strpos(trim($registro['car']), "Psicope")===false){
								$dep="";
							}else{
								$dep="S";
							}
						}else{
							$dep="F";
						}
					}else{
						$dep="P";
					}
				}else{
					$dep="P";
				}
			}
		}else{
			if($tip=='3'){
				$acompanante=1;
				$dep="E";
				$dependencia="Pastoral";
			}else{
				if($tip=='5'){
					$acompanante=1;
					$dep="R";
					$dependencia="Enfermería";
				}
			}
		}
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("desarrollo_remisiones_empleados_editar_guardar");
		$texto="
			<form action='page.php?p=$pag' method='post'  name='frm_formulario' id='frm_formulario'>
				<input type='hidden' id='txtdep' name='txtdep' value='$dep'>
				<input type='hidden' id='txtedi' name='txtedi' value='0'>";
		if($acompanante==0){		
			$texto.="<div id='encabezado'><h2>Remisi&oacute;n a ".strtoupper($this->nom_aco_int)." EMPLEADOS $ano</h2></div>";
		}else{
			$texto.="<div id='encabezado'><h2>Registro de Atenci&oacute;n a EMPLEADOS $ano</h2></div>";
		}
		$texto.="<div id='formulario' style='width: 75%; display:inline-block;'>
					<ul>
						<li>
							<label for='txtced_emp'>Cédula:</label>
							<input type='text' id='txtced_emp' name='txtced_emp' placeholder='00' title='Ej: 01' maxlength='2' pattern='[0-9]{2}' value='{$ced_emp}' readonly/>
						</li>
						<li>
							<label for='txtnom_emp'>Nombre:</label>
							<input type='text' id='txtnom_emp' name='txtnom_emp' title='Nombre del Estudiante' maxlength='255' value='".$ape_pro." ".$nom_pro."' readonly/>
						</li>";
						$texto.="
						<li>
							<label for='txtasi'>Atiende:</label>
							<input type='text' id='txtasi' name='txtasi' title='Quien Remite' maxlength='255' value='".$var_cp[2]." ".$nom_asi."' readonly/>
						</li>
						<li>
							<label for='txtfec'>Fecha:</label>
							<input type='date' id='txtfec' name='txtfec' title='Fecha de la atención' maxlength='255' value='{$fec}' required ";if($tip<2){$texto.="readonly";}$texto.="/>
						</li>
						<li>
							<label for='txthor_ini'>Hora Inicio Atención:</label>
							<input type='time' id='txthor_ini' name='txthor_ini' title='Fecha de atención' maxlength='255' value='{$hor}' required/>
						</li>
						<li>
							<label for='txthor_fin'>Hora Fin Atención:</label>
							<input type='time' id='txthor_fin' name='txthor_fin' title='Fecha de atención' maxlength='255' value='{$hor}' required/>
						</li>
						<li>
							<label for='txtsol'>Solicitado por:</label>
							<select id='txtsol' name='txtsol' title='Solicitado por'>
								<option value='1' Selected/>Profesional Tratante</option>
								<option value='2' />Coordinador de Área</option>
								<option value='3' />Coordinador de Sección</option>
								<option value='4' />Jefe Inmediato</option>
								<option value='5' />Compañero(a) / Amigo(a)</option>
							</select>
						</li>
						<li>
							<label for='txtmot' style='vertical-align:top;'>Motivo:</label>
							<textarea id='txtmot' name='txtmot' Title='Motivo de Consulta' placeholder='Motivo de Consulta' required></textarea>
						</li>						
						<li><br></li>
					</ul>
				</div>
				<div id='foto_formulario'>
					<div id='foto' style='position:relative'>
						<img src='img/fotos_".$_SESSION['ie']."/".$ced_emp.".JPG' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
					</div>";
		if(($_SESSION['cargo']=="Enfermería")||($_SESSION['cargo']=="Desarrollo Humano")){
			$texto.="<br>
					<button type='button' class='bot_for' id='btncontactos_empleados' onclick='mostrar_contactos_estudiante(&quot;$ced_emp&quot;,&quot;".$ape_pro." ".$nom_pro."&quot;,&quot;1&quot;)' style='visibility : visible;' title='Mostrar Contacto de Emergencia'><i class='fas fa-user-md'></i> Datos Contacto</button>
					<br>";
		}
		$texto.="</div>";
		if($acompanante==0){
			$texto.="
				<div id='formulario_atencion' style='display: none;'>";	
		}else{
			$texto.="
				<div id='formulario_atencion' style='display: block;'>";
		}
		$texto.="	
				<div id='encabezado'><h2>Registro de Atención</h2></div>
				<div id='formulario'>
					<ul>
						<li>
							<label for='chkper_con'>Confidencial:</label>
							<input type='checkbox' id='chkper_con' name='chkper_con' title='Permitir que jefes consulten la observación.' value='1' checked/><label for='chkper_con' id='lblchkper_con' title='Permitir que jefes consulten la observación.'><span></span></label>
						</li>
						<li>
							<label for='chkcor_jef'>Enviar Correo a Jefe Inmediato:</label>
							<input type='checkbox' id='chkcor_jef' name='chkcor_jef' title='Notificar que fue atendido' value='1'/><label for='chkcor_jef' id='lblchkcor_jef' title='Notificar que fue atendido'><span></span></label>
						</li>
						<li>
							<ul id='impresion' style='border: 2px solid;'>
								<li>
									<label for='txtcla0'>Situaci&oacute;n Acompa&ntilde;ada 1:</label>
									<select id='txtcla0' name='txtcla0' onChange='Agregar_opcion_select(this.id)' required>
										  <option value=''>Seleccione una opción</option>
										  <option value='-'>Agregar ...</option>";
								$obj_bd3 = new data ();
								$obj_bd3->bd_consultar("SELECT cla FROM v60t where (dep='$dep') group by cla order by cla");				
								if ($obj_bd3->numregistros > 0){
									$mat_imp="";	
									$j=0;
									while ($j<$obj_bd3->numregistros){
										$registro3 = $obj_bd3->bd_extraer();		  
										$cla=trim($registro3["cla"]);
										$mat_imp.=$cla.";";
										$texto.="<option value='$cla'>$cla</option>";
										$j++;
									}
								}
								$texto.="
									</select>
									<input type='hidden' id='chk0' name='chk0' value='1'>
								</li>
							</ul>
							<button type='button' class='bot_for' name = 'agregar' onclick='impresion_crear(&quot;$mat_imp&quot;)'><i class='fa fa-plus fa-fw'></i> Agregar</button>
							<input id='txtcon' name='txtcon' type='hidden' value='1'/>
						</li>
						<li>
							<label for='txtobs' style='vertical-align:top;'>Observaciones/Seguimiento:</label>
							<textarea id='txtobs' name='txtobs' Title='Observación del profesional' placeholder='Observación del profesional' required></textarea>
						</li>
						<li>
							<label for='chktie_com'>Queda un compromiso:</label>
							<input type='checkbox' id='chktie_com' name='chktie_com' title='Active si queda un compromiso' value='1' onChange='mostrar_ocultar_compromiso()'/><label for='chktie_com' id='lblchktie_com' title='Active si queda un compromiso'><span></span></label>
						</li>
						<div id='compromiso' style='display: none;'>
						<li>
							<label for='txtcom' style='vertical-align:top;'>Compromisos:</label>
							<textarea id='txtcom' name='txtcom' Title='Compromisos Adquiridos' placeholder='Compromisos Adquiridos'></textarea>
						</li>
						<li>
							<label for='txtfec_cum_com'>Vencimiento del Compromiso:</label>
							<input type='date' id='txtfec_cum_com' name='txtfec_cum_com' title='Fecha de cumplimiento del compromiso' maxlength='255' value='{$fec}'/>
						</li>
						</div>
						<li><br></li>
					</ul>
				</div>
				</div>
				<div id='formulario'>
					<ul>
						<li>
							<button type='submit' class='bot_for' name='btnenviar' id='btnenviar'><i class='fas fa-save'></i>  Enviar / Guardar</button>
						</li>
						<li><br></li>
					</ul>
				</div>";
		if($acompanante==0){
			$texto.="
				<div id='formulario_atencion2' style='display: none;'";	
		}else{
			$texto.="
				<div id='formulario_atencion2' style='display: block;'";
		}
		$texto.="	
				<div id='formulario'>
					<ul>
						<li>
							<button type='button' class='bot_for' id='btnmostrar' onclick='mostrar_display(&quot;historia&quot;)' style='visibility : visible;' title='Mostrar Historia'><i class='fas fa-eye'></i> Historial de Atención</button>
							<button type='button' class='bot_for' id='btnocultar' onclick='ocultar_display(&quot;historia&quot;)' style='visibility : hidden;' title='Ocultar Historia'><i class='fas fa-eye-slash'></i> Historial de Atención</button>
						</li>
					</ul>
				</div>
				<div id='historia' style='display : none;'>
					<div id='encabezado'><h2>Histórico de Atención</h2></div>
					<div id='listado' style='width:95%;'>
						<ul>
							<li>
								<div id='col0' style='width:13%'><h4>Fecha</h4></div>
								<div id='col1' style='width:10%'><h4>Dependencia</h4></div>
								<div id='col2' style='width:42%'><h4>Observaciones</h4></div>
								<div id='col3' style='width:30%'><h4>Compromisos</h4></div>
							</li>
						</ul>
					</div>
				
					<div id='formulario' style='width:95%;'>
						<ul id='detalle1'>";
						$continuar=true;
						$ano1=$ano;
						while($continuar==true){
							$obj_bd3 = new data ();
							$obj_bd3->bd_base($obj_bd3->bdatos_pacad.$ano1);
							$obj_bd1 = new data ();
							$obj_bd1->bd_base($obj_bd1->bdatos_pacad.$ano1);

							$obj_bd3->bd_consultar("SELECT * FROM v59t where (ced_emp='$ced_emp') and (est='1') order by fec_ate DESC","1");
							if($obj_bd3->conectado){
								if ($obj_bd3->numregistros > 0){	
									$j=0;
									while ($j<$obj_bd3->numregistros){
										$registro3 = $obj_bd3->bd_extraer();
										$fec_ate=date("Y-m-d",strtotime($registro3["fec_ate"]));
										$id_rem=$registro3['id'];		  
										$dep2=$registro3['dep'];
										$obs=$registro3['obs'];
										$com=$registro3['com'];
										$fec_cum_com=$registro3['fec_cum_com'];
										switch ($dep2) {
											case 'P':
												$dependencia='Psicología';
												break;
											case 'F':
												$dependencia='Fonoaudiología';
												break;
											case 'E':
												$dependencia='Pastoral';
												break;
											case 'R':
												$dependencia='Enfermería';
												break;
											case 'S':
												$dependencia='Psicopedagogía';
												break;
										}
										$sit_aco="";
										$sql="Select * from v60t where (id_rem='$id_rem')";
										$obj_bd1->bd_consultar($sql);
										if ($obj_bd1->numregistros>0)
										{
											$k=1;
											while ($k<=($obj_bd1->numregistros))
											{
												$registro1 = $obj_bd1->bd_extraer();
												$cla = ($registro1['cla']);
												
												$sit_aco.=$cla.". ";
												$k++;
											}
										}												
										$texto.="
										
										<li style='border-style: solid; border-width: 2px;'>
										<div>
											<input style='width: 13%;vertical-align:top;' type='date' id='txtfec_rem_".$j."' name='txtfec_rem_".$i."' value='{$fec_ate}' readonly/>
											<input style='width: 10%;vertical-align:top;' type='text' id='txtdep_".$j."' name='txtdep_".$i."' value='{$dependencia}' readonly/>
											<textarea style='width: 42%;' id='txtobs_' name='txtobs_".$j."' Title='Observación del profesional' readonly>$obs</textarea>
											<textarea style='width: 30%;' id='txtcom_' name='txtcom_".$j."' Title='Compromiso' readonly>";if($com!=""){$texto.=$fec_cum_com.". ".$com;}$texto.="</textarea>
										</div>
										<div style='padding: 5px;'>
											<input style='width: 100%;vertical-align:top;' type='text' id='txtsit_aco_".$j."' name='txtsit_aco_".$i."' value='{$sit_aco}' readonly/>
										</div>
										</li><br><br>";
										$j++;
									}
								}
								
								$ano1--;
							}else{
								$continuar=false;
							}
						}
						$_SESSION['ano_lec']=$ano;
			$texto.="	</ul>
					</div>
					<div id='encabezado'><h2></h2></div>
				</div>
				</div>";
		
		$texto.="
			</form>";

		return $texto;	
	}

	function desarrollo_remisiones_empleados_editar_guardar()
	{	
		@session_start();
		$ced_pro 	 = $_SESSION['ced_pro'];
		$ape_pro = $_SESSION['ape_pro'];
		$nom_pro = $_SESSION['nom_pro'];
		$tip	 = $_SESSION['tip'];

		$obj_fun= new functions();

		date_default_timezone_set("America/Bogota");
		$hor_cre=date('H:i', time());
		$fec_cre=date('Y-m-d', time());
		$dep=trim($_POST['txtdep']);
		$ced_emp=trim($_POST['txtced_emp']);
		$nom_emp=trim($_POST['txtnom_emp']);
		$cod_asi=trim($_POST['txtasi']);
		$fec_ate=trim($_POST['txtfec']);
		$hor_ini=trim($_POST['txthor_ini']);
		$hor_fin=trim($_POST['txthor_fin']);
		$sol=trim($_POST['txtsol']);
		$mot=trim($_POST['txtmot']);
		$per_con=($_POST['chkper_con']);
		$cor_jef=($_POST['chkcor_jef']);
		$obs=trim($_POST['txtobs']);
		$tie_com=trim($_POST['chktie_com']);
		$com=trim($_POST['txtcom']);
		$fec_cum_com=trim($_POST['txtfec_cum_com']);

		switch ($dep) {
			case 'P':
				$dependencia = "Psicología";
				break;
			case 'F':
				$dependencia = "Fonoaudiología";
				break;
			case 'E':
				$dependencia = "Pastoral";
				break;
			case 'R':
				$dependencia = "Enfermería";
				break;
			case 'S':
				$dependencia = "Psicopedagogía";
				break;
		}
		
		$obj_bd1 = new data ();
		$obj_bd2 = new data ();

		$obj_bd1->bd_consultar("Select * from v59t where (ced_emp='$ced_emp') and (ced_pro='$ced_pro') and (dep='$dep') and (fec_ate='$fec_ate') and (est='0')");
		if ($obj_bd1->numregistros>0)
		{
			$registro1 = $obj_bd1->bd_extraer();
			$id=$registro1['id'];

			$obj_bd = new data ();
			$condicion="id='$id'";
			$valores="fec_rem = '$fec_rem', dep = '$dep', mot = '$mot', con_obs = '$con_obs', est_uti = '$est_uti', sol='$sol', est = '$est'";
			if($acompanante==1){
				$valores.=", asi = '$asi', per_con = '$per_con', obs = '$obs', tie_com = '$tie_com', com = '$com', fec_cum_com = '$fec_cum_com', fec_ate = '$fec_ate', ced_pro = '$ced_pro'";
			}
			$obj_bd->bd_modificar_cond("v59t",$valores,$condicion);
			$texto='MODIFICADO!. \\n \\n Se ha encontrado una remisión para este estudiante hacia la misma dependencia y se ha modificado con éxito.';

		}else{
			$obj_bd = new data ();
			$campos="ced_pro, cod_asi, ced_emp, nom_emp, dep, fec_ate, hor_ini, hor_fin, sol, mot, per_con, cor_jef, obs, tie_com, com, fec_cum_com, est, fec_cre, hor_cre";
			$valores="'$ced_pro', '$cod_asi', '$ced_emp', '$nom_emp', '$dep', '$fec_ate', '$hor_ini', '$hor_fin', '$sol', '$mot', '$per_con', '$cor_jef', '$obs', '$tie_com', '$com', '$fec_cum_com', '1', '$fec_cre', '$hor_cre'";
			$obj_bd->bd_insertar("v59t",$campos,$valores);
			$texto='GUARDADO!. \\n \\n La atención se ha registrado con éxito.';
			print "<script>alert('".$texto."')</script>";
			if($cor_jef=="1"){
				$mensaje = "<img class='fade' alt='{$this->title}' src='".$this->web_pag."/img/identidad.png' /><br><br>";
				$mensaje .= "Cordial saludo,<br><br>";
				$mensaje .= "<b>".$nom_emp."</b> fue atendido(a) el día ".$fec_ate." por la dependencia de ".$dependencia." desde las ".$hor_ini.", hasta las ".$hor_fin.".<br><br>";
				$mensaje .= "Atentamente, <br><br>";
				$mensaje .= $this->confidencial;

				$asunto = 'Empleado Atendido';

				$cor_rec ="";
				$cor_jef = "";
				$cor_coo_sec = "";
				$tip_emp="";
				$sec_emp="";

				$obj_bd2->bd_consultar("Select tip, sec from m02t where (ced_pro='$ced_emp')","no");
				if ($obj_bd2->numregistros>0)
				{
					$registro2 = $obj_bd2->bd_extraer();
					$tip_emp = $registro2['tip'];
					$sec_emp = $registro2['sec'];

					$cor_rec ="";
					$cor_jef = "";
					$cor_coo_sec = "";

					$obj_bd2->bd_consultar("Select cor_pro from m02t where (rec='1')","no");
					if ($obj_bd2->numregistros>0)
					{
						$registro2 = $obj_bd2->bd_extraer();
						$cor_rec = $registro2['cor_pro'];
						if($cor_rec!=""){
							$enviado=$obj_fun->enviar_email($cor_rec,$asunto,$mensaje);
							if ($enviado){
								$texto='Correo Enviado!. \\n \\nSe ha enviado la notificación a Rectoría';
								print "<script>alert('".$texto."')</script>";
							}
						}
					}
					if($tip_emp!='1'){
						$obj_bd2->bd_consultar("Select cor_pro from m02t where (sec='$sec_emp') and (tip='1')","no");
						if ($obj_bd2->numregistros>0)
						{
							$i_c=0;
							$texto="";
							while ($i_c<$obj_bd2->numregistros){
								$registro2 = $obj_bd2->bd_extraer();
								$cor_coo_sec = $registro2['cor_pro'];
								if($cor_coo_sec!=""){
									$enviado=$obj_fun->enviar_email($cor_coo_sec,$asunto,$mensaje);
									if ($enviado){
										$texto='Correo Enviado!. \\n \\nSe ha enviado la notificación a la Coordinación de Sección';
									}
								}
								$i_c++;
							}
							if($texto!=''){
								print "<script>alert('".$texto."')</script>";
							}
						}
					}
				}else{
					$obj_bd2->bd_consultar("Select tip from m09t where (ced_pro='$ced_emp')");
					if ($obj_bd2->numregistros>0)
					{
						$registro2 = $obj_bd2->bd_extraer();
						$tip_emp = $registro2['tip'];

						$obj_bd2->bd_consultar("Select cor_pro from m09t where (tip='9')","no");
						if ($obj_bd2->numregistros>0)
						{
							$registro2 = $obj_bd2->bd_extraer();
							$cor_adm = $registro2['cor_pro'];
							if($cor_adm!=""){
								$enviado=$obj_fun->enviar_email($cor_adm,$asunto,$mensaje);
								if ($enviado){
									$texto='Correo Enviado!. \\n \\nSe ha enviado la notificación al Administrador(a) o Director(a) Administrativo(a)';
									print "<script>alert('".$texto."')</script>";
								}
							}
						}

						switch ($tip_emp) {
							case '14':
								$obj_bd2->bd_consultar("Select cor_pro from m09t where (jef_tra='1')","no");
								if ($obj_bd2->numregistros>0)
								{
									$registro2 = $obj_bd2->bd_extraer();
									$cor_rec = $registro2['cor_pro'];
									if($cor_rec!=""){
										$enviado=$obj_fun->enviar_email($cor_rec,$asunto,$mensaje);
										if ($enviado){
											$texto='Correo Enviado!. \\n \\nSe ha enviado la notificación al Jefe de Transporte';
											print "<script>alert('".$texto."')</script>";
										}
									}
								}
								break;
							case '7':
								$obj_bd2->bd_consultar("Select cor_pro from m09t where (jef_ser='1')","no");
								if ($obj_bd2->numregistros>0)
								{
									$registro2 = $obj_bd2->bd_extraer();
									$cor_rec = $registro2['cor_pro'];
									if($cor_rec!=""){
										$enviado=$obj_fun->enviar_email($cor_rec,$asunto,$mensaje);
										if ($enviado){
											$texto='Correo Enviado!. \\n \\nSe ha enviado la notificación al Jefe de Servicios Generales';
											print "<script>alert('".$texto."')</script>";
										}
									}
								}
								break;							
							default:
								$obj_bd2->bd_consultar("Select cor_pro from m02t where (rec='1')","no");
								if ($obj_bd2->numregistros>0)
								{
									$registro2 = $obj_bd2->bd_extraer();
									$cor_rec = $registro2['cor_pro'];
									if($cor_rec!=""){
										$enviado=$obj_fun->enviar_email($cor_rec,$asunto,$mensaje);
										if ($enviado){
											$texto='Correo Enviado!. \\n \\nSe ha enviado la notificación a Rectoría';
											print "<script>alert('".$texto."')</script>";
										}
									}
								}
								break;
						}
					}
				}
			}
			
			$obj_bd2 = new data ();
			$obj_bd2->bd_consultar("Select * from v59t where (ced_pro='$ced_pro') and (est='1') order by id DESC");
			if ($obj_bd2->numregistros>0)
			{
				$registro2 = $obj_bd2->bd_extraer();
				$id=$registro2['id'];
				
				$can=$_POST["txtcon"];
				for($i=0;$i<$can;$i++){
					$cla=trim($_POST['txtcla'.$i]);
					if($_POST['chk'.$i]=='1'){
						if($cla!=""){
							$obj_bd2 = new data ();
							$campos="id_rem, cla, dep";
							$valores="'$id', '$cla', '{$dep}'";
							$obj_bd2->bd_insertar('v60t',$campos,$valores);
						}
					}
				}
			}
			
		}
		
		$pag='desarrollo_remisiones_empleados';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	
		
		
		return $texto;
	}

	function desarrollo_remisiones_empleados_editar_formulario()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced =$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$coo=$_SESSION['coo'];
		$cat=$_SESSION['categoria'];

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$idenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$id=$obj_fun->decrypt($idenc);

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from v59t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$fec_ate=date("Y-m-d",strtotime($r["fec_ate"]));
			$ced_emp=$r['ced_emp'];
		}

		$obj_bd = new data ();
		if($coo=="1"){
			$nom_asi="Coordinación Académica";
		}else{
			switch ($tip) {
				case '1':
					$nom_asi="Coordinación de Sección";
					break;
				case '2':
					$nom_asi="Desarrollo Humano";
					break;
				case '3':
					$nom_asi="Pastoral";
					break;
				case '5':
					$nom_asi="Enfermería";
					break;
				default:
					
					$obj_bd->bd_consultar("SELECT * from m05t where (cod='{$var_cp[2]}')");
					if ($obj_bd->numregistros>0)
					{
						$registro = $obj_bd->bd_extraer();
						$nom_asi = $registro['des'];
					}
					break;
			}
		}
		$obj_bd->bd_consultar("Select ced_pro, ape_pro, nom_pro from m02t where (ced_pro='$ced_emp')");
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
			$ape_pro=$registro['ape_pro'];
			$nom_pro=$registro['nom_pro'];
		}else{
			$obj_bd->bd_consultar("Select ced_pro, ape_pro, nom_pro from m09t where (ced_pro='$ced_emp')");
			if ($obj_bd->numregistros>0)
			{
				$registro = $obj_bd->bd_extraer();
				$ape_pro=$registro['ape_pro'];
				$nom_pro=$registro['nom_pro'];
			}
		}
		$dep="";
		if($tip=="2"){
			$acompanante=1;
			$obj_bd->bd_consultar("Select * from m20t where (ced_pro='$ced')");
			if ($obj_bd->numregistros>0)
			{
				$registro=$obj_bd->bd_extraer();
				if(strpos(trim($registro['car']), "Psicólo")===false){
					if(strpos(trim($registro['car']), "Psicolo")===false){
						if(strpos(trim($registro['car']), "Fonoaud")===false){
							if(strpos(trim($registro['car']), "Psicope")===false){
								$dep="";
							}else{
								$dep="S";
								$dependencia="Psicopedagogía";
							}
						}else{
							$dep="F";
							$dependencia="Fonoaudiología";
						}
					}else{
						$dep="P";
						$dependencia="Psicología";
					}
				}else{
					$dep="P";
					$dependencia="Psicología";
				}
			}
		}else{
			if($tip=='3'){
				$acompanante=1;
				$dep="E";
				$dependencia="Pastoral";
			}else{
				if($tip=='5'){
					$acompanante=1;
					$dep="R";
					$dependencia="Enfermería";
				}
			}
		}
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("desarrollo_remisiones_empleados");
		$texto="
		<form action='page.php?p=$pag' method='post'  name='frm_formulario' id='frm_formulario'>
			<input type='hidden' id='txtdep' name='txtdep' value='$dep'>
			<input type='hidden' id='txtedi' name='txtedi' value='0'>";
		$texto.="
			<div id='encabezado'><h2>Consulta de Atenci&oacute;n a EMPLEADOS $ano</h2></div>";
		
		$texto.="
			<div id='formulario' style='width: 75%; display:inline-block;'>
				<ul>
					<li>
						<label for='txtced_emp'>Cédula:</label>
						<input type='text' id='txtced_emp' name='txtced_emp' placeholder='00' title='Ej: 01' maxlength='2' pattern='[0-9]{2}' value='{$ced_emp}' readonly/>
					</li>
					<li>
						<label for='txtnom_emp'>Nombre:</label>
						<input type='text' id='txtnom_emp' name='txtnom_emp' title='Nombre del Estudiante' maxlength='255' value='".$ape_pro." ".$nom_pro."' readonly/>
					</li>";
					$texto.="
					<li>
						<label for='txtasi'>Atiende:</label>
						<input type='text' id='txtasi' name='txtasi' title='Quien Remite' maxlength='255' value='".$var_cp[2]." ".$nom_asi."' readonly/>
					</li>
					<li>
						<label for='txtfec'>Fecha:</label>
						<input type='date' id='txtfec' name='txtfec' title='Fecha de la atención' maxlength='255' value='{$fec_ate}' readonly ";if($tip<2){$texto.="readonly";}$texto.="/>
					</li>
					<li>
						<label for='txthor_ini'>Hora Inicio Atención:</label>
						<input type='time' id='txthor_ini' name='txthor_ini' title='Fecha de atención' maxlength='255' value='{$r['hor_ini']}' readonly/>
					</li>
					<li>
						<label for='txthor_fin'>Hora Fin Atención:</label>
						<input type='time' id='txthor_fin' name='txthor_fin' title='Fecha de atención' maxlength='255' value='{$r['hor_fin']}' readonly/>
					</li>
					<li>
						<label for='txtsol'>Solicitado por:</label>
						<select id='txtsol' name='txtsol' title='Solicitado por'>";
						switch ($r['sol']){
							case '1':
								$texto.="<option value='1' Selected/>Profesional Tratante</option>";
								break;
							case '2':
								$texto.="<option value='2' />Coordinador de Área</option>";
								break;
							case '3':
								$texto.="<option value='3' />Coordinador de Sección</option>";
								break;
							case '4':
								$texto.="<option value='4' />Jefe Inmediato</option>";
								break;
							case '5':
								$texto.="<option value='5' />Compañero(a) / Amigo(a)</option>";
								break;
						}
					$texto.="
						</select>
					</li>
					<li>
						<label for='txtmot' style='vertical-align:top;'>Motivo:</label>
						<textarea id='txtmot' name='txtmot' Title='Motivo de Consulta' placeholder='Motivo de Consulta' readonly>".$r['mot']."</textarea>
					</li>						
					<li><br></li>
				</ul>
			</div>
			<div id='foto_formulario'>
				<div id='foto' style='position:relative'>
					<img src='img/fotos_".$_SESSION['ie']."/".$ced_emp.".JPG' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />
				</div>
				<br>
				<button type='button' class='bot_for' id='btncontactos_empleados' onclick='mostrar_contactos_estudiante(&quot;$ced_emp&quot;,&quot;".$ape_pro." ".$nom_pro."&quot;,&quot;1&quot;)' style='visibility : visible;' title='Mostrar Contacto de Emergencia'><i class='fas fa-user-md'></i> Datos Contacto</button>
				<br>
			</div>";
		if($acompanante==0){
			$texto.="
			<div id='formulario_atencion' style='display: none;'>";	
		}else{
			$texto.="
			<div id='formulario_atencion' style='display: block;'>";
		}
		$texto.="	
				<div id='encabezado'><h2>Registro de Atención</h2></div>
				<div id='formulario'>
					<ul>
						<li>
							<label for='chkper_con'>Confidencial:</label>
							<input type='checkbox' id='chkper_con' name='chkper_con' title='Permitir que jefes consulten la observación.' value='1' disabled ";if($r['per_con']=='1'){$texto.=" checked";}$texto.="/><label for='chkper_con' id='lblchkper_con' title='Permitir que jefes consulten la observación.'><span></span></label>
						</li>
						<li>
							<label for='chkenv_cor'>Enviar Correo a Jefe Inmediato:</label>
							<input type='checkbox' id='chkenv_cor' name='chkenv_cor' title='Notificar que fue atendido' value='1' disabled ";if($r['cor_jef']=='1'){$texto.=" checked";}$texto.="/><label for='chkenv_cor' id='lblchkenv_cor' title='Notificar que fue atendido'><span></span></label>
						</li>
						<li>
							<ul id='impresion' style='border: 2px solid;'>";
		$obj_bd3 = new data ();
		$obj_bd3->bd_consultar("SELECT cla FROM v60t where (id_rem='{$r['id']}') order by cla");				
		if ($obj_bd3->numregistros > 0){
			$mat_imp="";	
			$j=1;
			while ($j<=$obj_bd3->numregistros){
				$registro3 = $obj_bd3->bd_extraer();		  
				$cla=trim($registro3["cla"]);

				$texto.="		<li>
									<label for='txtcla0'>Situaci&oacute;n Acompa&ntilde;ada $j:</label>
									<select id='txtcla0' name='txtcla0' readonly>";
				$texto.="				<option value='$cla'>$cla</option>";
				$texto.="			</select>
								</li>";
				$j++;
			}
		}
		$texto.="			</ul>
							<input id='txtcon' name='txtcon' type='hidden' value='$j'/>
						</li>
						<li>
							<label for='txtobs' style='vertical-align:top;'>Observaciones/Seguimiento:</label>
							<textarea id='txtobs' name='txtobs' Title='Observación del profesional' placeholder='Observación del profesional' readonly>".$r['obs']."</textarea>
						</li>
						<li>
							<label for='chktie_com'>Queda un compromiso:</label>
							<input type='checkbox' id='chktie_com' name='chktie_com' title='Active si queda un compromiso' value='1' disabled ";if($r['tie_com']=='1'){$texto.=" checked";}$texto.="/><label for='chktie_com' id='lblchktie_com' title='Active si queda un compromiso'><span></span></label>
						</li>";
		if($r['tie_com']=='1'){
			$texto.=" 	<div id='compromiso' style='display: block;'>";
		}else{
			$texto.=" 	<div id='compromiso' style='display: none;'>";
		}		
		$texto.="		<li>
							<label for='txtcom' style='vertical-align:top;'>Compromisos:</label>
							<textarea id='txtcom' name='txtcom' Title='Compromisos Adquiridos' placeholder='Compromisos Adquiridos' readonly>".$r['com']."</textarea>
						</li>
						<li>
							<label for='txtfec_cum_com'>Vencimiento del Compromiso:</label>
							<input type='date' id='txtfec_cum_com' name='txtfec_cum_com' title='Fecha de cumplimiento del compromiso' maxlength='255' value='{$r['fec_cum_com']}' readonly/>
						</li>
						</div>
						<li><br></li>
					</ul>
				</div>
			</div>
			<div id='formulario'>
				<ul>
					<li>
						<button type='submit' class='bot_for' name='btnenviar' id='btnenviar'><i class='fas fa-save'></i>  Regresar</button>
					</li>
					<li><br></li>
				</ul>
			</div>";
		$texto.="
		</form>";

		return $texto;	
	}

	function desarrollo_remisiones_empleados_eliminar()
	{	
		@session_start();
		$ced 	 = $_SESSION['ced_pro'];
		$ape_pro = $_SESSION['ape_pro'];
		$nom_pro = $_SESSION['nom_pro'];
		$tip	 = $_SESSION['tip'];

		$obj_fun= new functions();
		$idenc=$_REQUEST['id'];
		$id=$obj_fun->decrypt($idenc);

		$per=$this->buscar_periodo();

		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());

		$obj_bd = new data ();
		$condicion="id='$id'";
		$obj_bd->bd_eliminar_cond("v25t",$condicion);

		$texto='REMISIÓN!. \\n \\n La remisión se ha ELIMINADO con éxito.';

		print "<script>alert('".$texto."')</script>";
		$pag='desarrollo_remisiones_empleados';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";	

		return $texto;
	}

	function desarrollo_informes_empleados(){
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$cedula=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		

		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$ano=date('Y', time());
		$mes=date('m', time());

		$fec1=date('Y-m-d', strtotime($ano."-".$mes."-01"));
		$fec=date('Y-m-d', time());
		$per_act=$this->buscar_periodo();
		
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('desarrollo_informes_empleados');
		$pag2="pdf/inf_des_ate_fec_emp.php";
		$pag3="pdf/inf_des_ate_emp.php";
		$pag6="pdf/inf_des_com_emp.php";
		$pag4="pdf/inf_des_est_sol_emp.php";
		$pag5="pdf/inf_des_est_cla_emp.php";
		$texto="
		<div id='encabezado'><h2>Informes de ".$this->nom_aco_int." Empleados $ano</h2></div>
		<form name='frmgru_asi' action='' method='post' enctype='multipart/form-data'>
			<div id='formulario'>
			  <ul>
				<li>
					<label for='txtdes'>Desde:</label>
					<input type='date' id='txtdes' name='txtdes' title='Fecha Desde' value='$fec1' required/>
				</li>
				<li>
					<label for='txthas'>Hasta:</label>
					<input type='date' id='txthas' name='txthas' title='Fecha Hasta' value='$fec' required/>
				</li>
				<li><br><br></li>							
				
				</ul>
			</div>
			<div id='formulario' style='text-align:left;'>
				<button type='button' id='btnenviar' class='bot_for' onclick='validar_fechas(&quot;$pag2&quot;,&quot;1&quot;)'>Resumen Atenciones</button>
				<button type='button' id='btnenviar' class='bot_for' onclick='validar_fechas(&quot;$pag3&quot;,&quot;1&quot;)'>Ficha Individual</button>
				<button type='button' class='bot_for' id='descargar' onclick='validar_fechas(&quot;$pag6&quot;,&quot;1&quot;)'><i class='fa fa-print fa-fw'></i>Compromisos</button>	
			</div>
			<div id='encabezado'><h2>Estadísticos</h2></div>
			<div id='formulario' style='text-align:left;'>
				<button type='button' class='bot_for' id='protocolo' onclick='validar_fechas(&quot;$pag4&quot;,&quot;1&quot;)'><i class='fa fa-print fa-fw'></i>x Solicitante</button>
				<button type='button' class='bot_for' id='protocolo' onclick='validar_fechas(&quot;$pag5&quot;,&quot;1&quot;)'><i class='fa fa-print fa-fw'></i>x Situaci&oacute;n</button>
			</div>
		</form>";		
		return $texto;
	}
}
?>