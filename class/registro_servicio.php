<?php

/**
 * 
 */
class registro_servicio extends sources
{
	
	function __construct()
	{
		// code...
	}

	function servicio_categorias()
	{
		@session_start();
		$tip=$_SESSION['tip'];
		$ano=$_SESSION['ano_lec'];

		if(isset($_REQUEST['l'])){$letra=$_REQUEST['l'];}
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('servicio_categorias');
		$pag1=$obj_fun->encrypt('servicio_categorias_formulario');
		$texto="<div id='superior_lista'>";
		$texto.="<div id='superior_lista_boton1'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag1&quot;)'><i class='fa fa-plus fa-fw'></i> Crear</button></div>";
		
		$texto.="</div>
				 <div id='encabezado_lista'><h2>Categorías Creadas $ano</h2></div>";
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select cod, des from m62t where cod_ins='{$_SESSION['ie']}' order by des");
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:30%'><h4>Código</h4></div>
						 <div id='col2' style='width:60%'><h4>Descripción</h4></div>";
			$texto.="	 <div id='col3' style='width:3%'><img src='img/modificar.png' width='20' height='20' title='Señale un registro para modificar'></div>
						 <div id='col4' style='width:3%'><img src='img/eliminar.png' width='20' height='20' title='Señale un registro para Eliminar'></div>";			
			$texto.="</li>";
			
			$pag=$obj_fun->encrypt('servicio_categorias_formulario');
			$pag1=$obj_fun->encrypt('servicio_categorias_eliminar');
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
				
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:30%'>$cod</div>
							 <div id='col2' style='width:60%; text-align:left'>$des</div>";
				$texto.="    <div id='col3' style='width:3%'><a href='page.php?p=$pag&c=$codenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/modificar.png' width='20' height='20' title='Modificar registro'></a></div>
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

	function servicio_categorias_formulario(){
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("servicio_categorias_formulario_guardar");

		$texto="
			<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>";
		
		$obj_bd = new data();
		$obj_bd->bd_base_gen();

		$codigo=0;
		$cod="";
		if(isset($_REQUEST['c'])){
			$codenc=$_REQUEST['c'];
			$cod=$obj_fun->decrypt($codenc);
			
			$obj_bd->bd_consultar("Select * from m62t where (cod='$cod') and (cod_ins='{$_SESSION['ie']}')");
			if ($obj_bd->numregistros > 0){
				$r = $obj_bd->bd_extraer();
				
				$codigo=($r['cod']);

				$texto.="
				<div id='encabezado'><h2>Modificar Categoría $ano</h2></div>
				<input type='hidden' id='txtnue' name='txtnue' value='0'>";
			}
		}else{
			$texto.="
				<div id='encabezado'><h2>Crear Categoría $ano</h2></div>
				<input type='hidden' id='txtnue' name='txtnue' value='1'>";

			$obj_bd->bd_consultar("Select * from m62t where (cod_ins='{$_SESSION['ie']}') ORDER BY cod DESC LIMIT 1");
			if ($obj_bd->numregistros > 0){
				$r = $obj_bd->bd_extraer();

				$codigo = intval($r['cod']);
			}
			$codigo++;
			if($codigo<10){
				$codigo="0".strval($codigo);
			}
		}

		
		$texto.="
				<div id='formulario'>
					<ul>
						<li>
							<label for='txtcod'>Código:</label>
							<input type='text' id='txtcod' name='txtcod' placeholder='00' maxlength='2' pattern='[0-9]{1,2}' value='".$codigo."' readonly required/>
						</li>
						<li>
							<label for='txtdes'>Descripción:</label>
							<input type='text' id='txtdes' name='txtdes' ";if(isset($_REQUEST['c'])){$texto.="value='".$r['des']."'";}$texto.=" required/>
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

	function servicio_categorias_formulario_guardar()
	{	
		@session_start();
		$usu=$_SESSION['ced_pro'];

		date_default_timezone_set("America/Bogota");
			
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());
		$fec_hor=date('Y-m-d H:i:s', time());


		$obj_fun= new functions();

		$nue 		=trim($_POST['txtnue']);
		$cod 		=trim($_POST['txtcod']);
		$des 		=trim($_POST['txtdes']);

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		if($nue=="1"){
			$campos 	= "cod, des, usu, fec_cre, hor_cre, cod_ins"; 
			$valores	= "'$cod', '$des', '$usu', '$fec', '$hor', '{$_SESSION['ie']}'"; 
			$obj_bd->bd_insertar("m62t",$campos,$valores);
			$texto='CREACIÓN DE CATEGORÍA. \\n \\n la categoría se ha creado de forma satisfactoria';
		}else{
			$condicion 	= "cod='$cod' and cod_ins='{$_SESSION['ie']}'";
			$valores	= "des='$des', usu='$usu', fec_cre='$fec', hor_cre='$hor'";
			$obj_bd->bd_modificar_cond("m62t",$valores,$condicion);

			$texto='MODIFICACIÓN DE CATEGORÍA. \\n \\n la categoría se ha modificado de forma satisfactoria';
		}
		
		print "<script>alert('".$texto."')</script>";
		$pag='servicio_categorias';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
	}

	function servicio_categorias_eliminar()
	{	
		@session_start();
		$usu=$_SESSION['ced_pro'];

		$obj_fun= new functions();

		date_default_timezone_set("America/Bogota");
			
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());
		$fec_hor=date('Y-m-d H:i:s', time());

		if(isset($_REQUEST['c'])){
			$codenc=$_REQUEST['c'];
			$cod=$obj_fun->decrypt($codenc);

			$obj_bd = new data();
			$obj_bd->bd_base_gen();
			$obj_bd->bd_consultar("Select * from m63t where (cat='$cod') and (cod_ins='{$_SESSION['ie']}')");
			if ($obj_bd->numregistros == 0){
				$obj_bd->bd_consultar("Select * from m62t where (cod='$cod') and (cod_ins='{$_SESSION['ie']}')");
				if ($obj_bd->numregistros > 0){
					$r = $obj_bd->bd_extraer();
					$cod =trim($r['cod']);
					$des =trim($r['des']);

					$campos 	= "cod, des, usu, fec_cre, hor_cre, cod_ins"; 
					$valores	= "'$cod', '$des', '$usu', '$fec', '$hor', '{$_SESSION['ie']}'"; 
					$obj_bd->bd_insertar("m62t_eli",$campos,$valores);

					$condicion 	= "cod='$cod' and cod_ins='{$_SESSION['ie']}'";
					$obj_bd->bd_eliminar_cond("m62t",$condicion);

					$texto='ELIMINAR CATEGORÍA. \\n \\n la categoría se ha eliminado de forma satisfactoria';
				}
			}else{
				$texto='ADVERTENCIA !!!. \\n \\n No se puede eliminar, hay actividades que pertenecen a esta categoría.';
			}
		}
		
		print "<script>alert('".$texto."')</script>";
		$pag='servicio_categorias';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
	}

	function servicio_actividades()
	{
		@session_start();
		$tip=$_SESSION['tip'];
		$ano=$_SESSION['ano_lec'];

		if(isset($_REQUEST['l'])){$letra=$_REQUEST['l'];}
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('servicio_actividades');
		$pag1=$obj_fun->encrypt('servicio_actividades_formulario');
		$texto="<div id='superior_lista'>";
		$texto.="<div id='superior_lista_boton1'><button type='button' class='bot_for' onclick='abrir_enlace(&quot;$pag1&quot;)'><i class='fa fa-plus fa-fw'></i> Crear</button></div>";
		
		$texto.="</div>
				 <div id='encabezado_lista'><h2>Actividades de Servicio Social</h2></div>";
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd2 = new data();
		$obj_bd2->bd_base_gen();

		$obj_bd1 = new data();

		$obj_bd->bd_consultar("Select m63t.cod, m63t.des, m62t.des from (m63t INNER JOIN m62t ON m62t.cod=m63t.cat) WHERE (m62t.cod_ins='{$_SESSION['ie']}') order by m63t.des");
		if ($obj_bd->numregistros > 0){
			$texto.="<li>
						 <div id='col1' style='width:10%'><h4>Código</h4></div>
						 <div id='col2' style='width:20%'><h4>Descripción</h4></div>
						 <div id='col3' style='width:20%'><h4>Categoría</h4></div>
						 <div id='col4' style='width:24%'><h4>Orientador</h4></div>
						 <div id='col5' style='width:10%'><h4>Estudiantes</h4></div>";
			$texto.="	 <div id='col6' style='width:3%'><img src='img/modificar.png' width='20' height='20' title='Señale un registro para modificar'></div>
						 <div id='col7' style='width:3%'><img src='img/jefe.png' width='20' height='20' title='Señale un registro para asignar orientadores'></div>
						 <div id='col8' style='width:3%'><img src='img/users.png' width='20' height='20' title='Señale un registro para asignar estudiantes'></div>
						 <div id='col9' style='width:3%'><img src='img/eliminar.png' width='20' height='20' title='Señale un registro para Eliminar'></div>";			
			$texto.="</li>";
			
			$pag=$obj_fun->encrypt('servicio_actividades_formulario');
			$pag1=$obj_fun->encrypt('servicio_actividades_orientadores');
			$pag2=$obj_fun->encrypt('servicio_actividades_estudiantes');
			$pag3=$obj_fun->encrypt('servicio_actividades_eliminar');
			$men='ELIMINAR';
			
			$i=1;
			$fondo=false;
			$fila=0;
	        $tot_ti=4;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$cod=$registro[0];
				$codenc=$obj_fun->encrypt($cod);
				$des=$registro[1];
				$des_cat=$registro[2];

				$nom_pro="Sin asignar";
				
				$obj_bd2->bd_consultar("Select ced_pro from m64t WHERE (cod_act='$cod') and (cod_ins='{$_SESSION['ie']}')");
				if ($obj_bd2->numregistros>0){
					$registro1 = $obj_bd2->bd_extraer();
					$ced_pro = $registro1['ced_pro'];

					$obj_bd1->bd_consultar("Select nom_pro, ape_pro from m02t WHERE ced_pro='$ced_pro'");
					if ($obj_bd1->numregistros == 0){
						$obj_bd1->bd_consultar("Select nom_pro, ape_pro from m02t_eli WHERE ced_pro='$ced_pro'");
						if ($obj_bd1->numregistros == 0){
							$obj_bd1->bd_consultar("Select nom_pro, ape_pro from m09t WHERE ced_pro='$ced_pro'");
							if ($obj_bd1->numregistros == 0){
								$obj_bd1->bd_consultar("Select nom_pro, ape_pro from m09t_eli WHERE ced_pro='$ced_pro'");					
							}	
						}				
					}
					if ($obj_bd1->numregistros > 0){
						$registro1 = $obj_bd1->bd_extraer();
						$nom_pro=$registro1['nom_pro'].' '.$registro1['ape_pro'];
					}
				}
				$can_est=0;
				$obj_bd2->bd_consultar("SELECT COUNT(cod_est) FROM m65t WHERE (cod_act='$cod') and (cod_ins='{$_SESSION['ie']}')");
				if ($obj_bd2->numregistros>0){
					$registro1 = $obj_bd2->bd_extraer();
					$can_est = $registro1[0];
				}
				
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:10%'>$cod</div>
							 <div id='col2' style='width:20%; text-align:left'>$des</div>
							 <div id='col3' style='width:20%; text-align:left'>$des_cat</div>
							 <div id='col4' style='width:24%; text-align:left'>$nom_pro</div>
							 <div id='col5' style='width:10%; text-align:right'>$can_est</div>";
				$texto.="    <div id='col6' style='width:3%'><a href='page.php?p=$pag&c=$codenc'><img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/modificar.png' width='20' height='20' title='Modificar registro'></a></div>
							 <div id='col7' style='width:3%'><a href='page.php?p=$pag1&c=$codenc'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/jefe.png' width='20' height='20' title='Asignar Orientadores'></a></div>
							 <div id='col8' style='width:3%'><a href='page.php?p=$pag2&c=$codenc'><img id='icono_listado".$fila."_2' style='visibility : hidden;' class='ocultar' src='img/users.png' width='20' height='20' title='Asignar Estudiantes'></a></div>
							 <div id='col9' style='width:3%'><a href='#' onclick='javascript:confirmar_accion(&quot;$men&quot;,&quot;$pag3&quot;,&quot;$codenc&quot;)'><img id='icono_listado".$fila."_3' style='visibility : hidden;' class='ocultar' src='img/eliminar.png' width='20' height='20' title='Eliminar registro'></a></div>";
				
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

	function servicio_actividades_formulario(){
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("servicio_actividades_formulario_guardar");

		$texto="
			<form action='page.php?p=$pag' method='post' name='frmregistro_cliente'>";
		
		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$codigo=0;
		$cod="";
		if(isset($_REQUEST['c'])){
			$codenc=$_REQUEST['c'];
			$cod=$obj_fun->decrypt($codenc);

			$obj_bd->bd_consultar("Select * from m63t where (cod='$cod') and (cod_ins='{$_SESSION['ie']}')");
			if ($obj_bd->numregistros > 0){
				$r = $obj_bd->bd_extraer();
				$codigo=($r['cod']);
				$texto.="
				<div id='encabezado'><h2>Modificar Actividad Servicio Social</h2></div>
				<input type='hidden' id='txtnue' name='txtnue' value='0'>";
			}
		}else{
			$texto.="
				<div id='encabezado'><h2>Crear Actividad Servicio Social</h2></div>
				<input type='hidden' id='txtnue' name='txtnue' value='1'>";

			$obj_bd->bd_consultar("SELECT * from m63t WHERE (cod_ins='{$_SESSION['ie']}') ORDER BY cod DESC LIMIT 1");
			if ($obj_bd->numregistros > 0){
				$r = $obj_bd->bd_extraer();

				$codigo = intval($r['cod']);
			}
			$codigo++;
			if($codigo<10){
				$codigo="0".strval($codigo);
			}
		}

		
		$texto.="
				<div id='formulario'>
					<ul>
						<li>
							<label for='txtcod'>Código:</label>
							<input type='text' id='txtcod' name='txtcod' placeholder='00' maxlength='2' pattern='[0-9]{1,2}' value='".$codigo."' readonly required/>
						</li>
						<li>
							<label for='txtdes'>Descripción:</label>
							<input type='text' id='txtdes' name='txtdes' ";if(isset($_REQUEST['c'])){$texto.="value='".$r['des']."'";}$texto.=" required/>
						</li>
						<li>
							<label for='cbocat'>Categoría:</label>";
							$obj_bd->bd_consultar("SELECT cod, des FROM m62t WHERE (cod_ins='{$_SESSION['ie']}')order by des");
							if ($obj_bd->numregistros > 0){
								$texto.="<select name='cbocat' id='cbocat' required/>";
								$texto.="<option value='' selected>Seleccione ...</option>";
								$i=1;
								while ($i<=$obj_bd->numregistros){
									$registro = $obj_bd->bd_extraer();
									$cod=$registro["cod"];		  
									$des=$registro["des"];
									$texto.="<option value='$cod' ";if(isset($_REQUEST['c'])){if($registro['cod']==$r['cat']){$texto.=" selected";}}$texto.=">$des</option>";
									
								    $i++;
								}
							}else{
								$texto.="<select name='cbocat' id='cbocat' disabled/>
											<option value='0' selected>No hay categorías...</option>
								";
							}
				$texto.="	</select>
						</li>
						<li>
							<label for='txttot_hor'>Total horas requeridas:</label>
							<input type='text' id='txttot_hor' name='txttot_hor' title='Número total de horas requeridas para dar certificado' onKeyDown='return solo_digitos(event)' ";if(isset($_REQUEST['c'])){$texto.="value='".$r['tot_hor']."'";}$texto.=" required/>
						</li>
						<li>
							<label for='txtnum_hor_dia'>Número máximo de horas por día:</label>
							<input type='text' id='txtnum_hor_dia' name='txtnum_hor_dia' onKeyDown='return solo_digitos(event)' ";if(isset($_REQUEST['c'])){$texto.="value='".$r['num_hor_dia']."'";}$texto.=" required/>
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

	function servicio_actividades_formulario_guardar()
	{	
		@session_start();
		$usu=$_SESSION['ced_pro'];

		date_default_timezone_set("America/Bogota");
			
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());
		$fec_hor=date('Y-m-d H:i:s', time());


		$obj_fun= new functions();

		$nue 		=trim($_POST['txtnue']);
		$cod 		=trim($_POST['txtcod']);
		$des 		=trim($_POST['txtdes']);
		$cat 		=trim($_POST['cbocat']);
		$num_hor_dia =trim($_POST['txtnum_hor_dia']);
		$tot_hor =trim($_POST['txttot_hor']);

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		if($nue=="1"){			
			$campos 	= "cod, des, cat, tot_hor, num_hor_dia, usu, fec_cre, hor_cre, cod_ins"; 
			$valores	= "'$cod', '$des', '$cat', '$tot_hor', '$num_hor_dia', '$usu', '$fec', '$hor','{$_SESSION['ie']}'"; 
			$obj_bd->bd_insertar("m63t",$campos,$valores);
			$texto='CREACIÓN DE ACTIVIDAD. \\n \\n la actividad se ha creado de forma satisfactoria';
		}else{
			$condicion 	= "cod='$cod'";
			$valores	= "des='$des', cat='$cat', tot_hor='$tot_hor', num_hor_dia='$num_hor_dia', usu='$usu', fec_cre='$fec', hor_cre='$hor', cod_ins='{$_SESSION['ie']}'";
			$obj_bd->bd_modificar_cond("m63t",$valores,$condicion);

			$texto='MODIFICACIÓN DE ACTIVIDAD. \\n \\n la actividad se ha modificado de forma satisfactoria';
		}
		
		print "<script>alert('".$texto."')</script>";
		$pag='servicio_actividades';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
	}

	function servicio_actividades_orientadores(){
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$obj_fun= new functions();
		$pag=$obj_fun->encrypt("servicio_actividades_orientadores_guardar");

		$texto="
			<form action='page.php?p=$pag' method='post' name='frmregistro_orientadores'>";
		
		$obj_bd = new data();
		$obj_bd->bd_base_gen();

		$codigo=0;
		$cod="";
		if(isset($_REQUEST['c'])){
			$codenc=$_REQUEST['c'];
			$cod=$obj_fun->decrypt($codenc);

			$obj_bd->bd_consultar("Select * from m63t where (cod='$cod') and (cod_ins='{$_SESSION['ie']}')");
			if ($obj_bd->numregistros > 0){
				$r = $obj_bd->bd_extraer();
				$codigo=($r['cod']);
				
			}
		}

		$texto.="<div id='encabezado'><h2>Asignar Orientadores de Actividades de Servicio Social</h2></div>
				<div id='formulario'>
					<ul>
						<li>
							<label for='txtcod'>Código:</label>
							<input type='text' id='txtcod' name='txtcod' placeholder='00' maxlength='2' pattern='[0-9]{1,2}' value='".$codigo."' readonly required/>
						</li>
						<li>
							<label for='txtdes'>Descripción:</label>
							<input type='text' id='txtdes' name='txtdes' ";if(isset($_REQUEST['c'])){$texto.="value='".$r['des']."'";}$texto.=" readonly/>
						</li>";
		$mat_tip="Pedagógico;Administrativo";

		$i=0;
		$texto.="		<li>
							<div id='encabezado'><h2>Agregar Orientadores <button type='button' class='bot_for' name = 'agregar' onclick='incluir_orientador_actividad(&quot;$mat_tip&quot;)'><i class='fa fa-plus fa-fw'></i> </button></h2></div>";
		$texto.="			<ul id='uldig_val' style='width:95%;'>";
		
		$obj_bd->bd_consultar("Select * from m64t where (cod_act='$cod') and (cod_ins='{$_SESSION['ie']}')");
		if ($obj_bd->numregistros > 0){
			$obj_bd1 = new data();

			while ($i<$obj_bd->numregistros) {
				$r_v67t = $obj_bd->bd_extraer();

				$texto.="		<li id='li_orientador'>
									<div style = 'width:45%; display:inline-block;'>
										<label style = 'width:30%; text-align:right;'>Tipo:</label>
										<select id='cbotip_".$i."' name='cbotip_".$i."' style = 'width:65%;' onChange='cargaOrientadoresActividad(this.id)'>
											<option value=''>...</option>
											<option value='P'";if($r_v67t['tip']=='P'){$texto.=" selected";}$texto.=">Pedagógico</option>
											<option value='A'";if($r_v67t['tip']=='A'){$texto.=" selected";}$texto.=">Administrativo</option>
										</select>
									</div>
									<div style = 'width:45%; display:inline-block;'>
										<label style = 'width:30%; text-align:right;'>Nombre:</label>
										<select id='cboori_".$i."' name='cboori_".$i."' style = 'width:65%;'>
											<option value=''>...</option>";
				if($r_v67t['tip']=='P'){
					$tabla='m02t';
				}else{
					$tabla='m09t';
				}
				$obj_bd1->bd_consultar("Select ced_pro, nom_pro, ape_pro from $tabla order by nom_pro, ape_pro","no");
				if ($obj_bd1->numregistros > 0){
					$j=0;
					while($j<$obj_bd1->numregistros){
						$r_m02t = $obj_bd1->bd_extraer();
						$texto.="			<option value='".$r_m02t['ced_pro']."'";if($r_m02t['ced_pro']==$r_v67t['ced_pro']){$texto.=" selected";}$texto.=">".$r_m02t['nom_pro']." ".$r_m02t['ape_pro']."</option>";

						$j++;
					}
				}

				$texto.="				</select>
									</div>
								</li>";
				$i++;
			}
		}
		$texto.="		
							</ul>
						</li>
						<input type='hidden' id='txtcon_ori' name='txtcon_ori' value='$i'>	
						<li><br></li>
						<li>
							<button type='button' class='bot_for' onclick='GuardarOrientadoresActividad()' name='btnenviar' id='btnenviar'><i class='fas fa-save'></i> Guardar</button>
						</li>
					</ul>
				</div>";
		
		$texto.="
			</form>";		
		return $texto;	
	}

	function servicio_actividades_orientadores_guardar()
	{	
		@session_start();
		$usu=$_SESSION['ced_pro'];

		date_default_timezone_set("America/Bogota");
			
		$fec=date('Y/m/d', time());
		$hor=date('H:i', time());

		$cod 		=$_POST['txtcod'];
		$des 		=trim($_POST['txtdes']);
		
		$con_ori 	=trim($_POST['txtcon_ori']);

		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		
		$condicion 	= "cod_act='$cod' and (cod_ins='{$_SESSION['ie']}')";
		$obj_bd->bd_eliminar_cond("m64t",$condicion);

		for($i=0;$i<$con_ori;$i++){
			$tip = $_POST['cbotip_'.$i];
			$ced_pro = $_POST['cboori_'.$i];

			if(($tip!="")&&($ced_pro!="")){
				$campos 	= "cod_act, tip, ced_pro, usu, fec_cre, hor_cre, cod_ins"; 
				$valores	= "'$cod', '$tip', '$ced_pro', '$usu', '$fec', '$hor', '{$_SESSION['ie']}'"; 
				$obj_bd->bd_insertar("m64t",$campos,$valores);
			}
		}

		$texto='ORIENTADORES. \\n \\n Se han agregado orientadores a la actividad';					

		$obj_fun= new functions();
		print "<script>alert('".$texto."')</script>";
		$pag='servicio_actividades';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";
	}

	function servicio_actividades_estudiantes()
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

		$codenc=$_REQUEST['c'];
		$obj_fun= new functions();
		$cod=$obj_fun->decrypt($codenc);

		$pag_act=$obj_fun->encrypt("servicio_actividades_estudiantes");
		$pag=$obj_fun->encrypt("servicio_actividades_estudiantes_guardar");
		$pag1="pdf/inf_est_act_ser.php";
		$pag2="exportar_lista_estudiantes_actividad_servicio.php";$pag2_fol="xls/academico/";$pag2_var="txtcod;";$pag2_nom="Actividad";
		$pag3=$obj_fun->encrypt("coordinacion_grupos_focales_estudiantes_trasladar");

		$cp=$codenc.";";
		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("Select * from m63t where (cod='$cod') and (cod_ins='{$_SESSION['ie']}')","no");
		if ($obj_bd->numregistros > 0)
		{
			$r = $obj_bd->bd_extraer();
			$texto="
			<form action='page.php?p=$pag' method='post' name='frmregistro_grupo_focal'>
				<input type='hidden' id='txtnue' name='txtnue' value='0'>
				<div id='encabezado'><h2>Estudiantes en Actividades de Servicio Escolar</h2></div>";
		}
		$texto.="	
				<div id='formulario'>
					
					<input type='hidden' id='txtcod' name='txtcod' value='$cod'>
					<ul>						
						<li style='display: inline-block; width: 80%;'>
							<label for='txtdes' style='width: 15%; display:inline-block;'>Actividad:</label>
							<input type='text'  style='width: 30%; display:inline-block;' id='txtdes' name='txtdes' placeholder='Nombre de la actividad title='Escriba el nombre de la actividad value='{$r['des']}' readonly/>							
						</li>
						<li style='display: inline-block; width: 15%;'>
							<button type='button' class='bot_for' id='imprimir' title='Imprimir' onclick='abrir_ventana(&quot;$pag1&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i></button>
							<button type='button' class='bot_for' id='btndescargar' title='Descargar' onclick='descargar(&quot;$pag2&quot;,&quot;$pag2_fol&quot;,&quot;$pag2_var&quot;,&quot;$pag2_nom&quot;)'><i class='fa fa-download fa-fw'></i></button>";
		$obj_bd1 = new data();
		$obj_bd2 = new data();
		
		$texto.="		</li>";
		$texto.="		<li id='lidig_val' style='display: block;'>";
		
		$i=0;
		$obj_bd1->bd_consultar("Select * from m03t where (niv>=10) ORDER BY CAST(niv AS SIGNED), gru","no");
		if ($obj_bd1->numregistros > 0)
		{
			while ($i<$obj_bd1->numregistros){
				$registro1 = $obj_bd1->bd_extraer();
				$texto.="	<div id='encabezado'><h2>Grupo ".$registro1['gru']."</h2></div>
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
						$obj_bd->bd_consultar("Select cod_est from m65t where (cod_act='".$cod."') and (cod_est='".$registro2['cod_est']."') and (cod_ins='{$_SESSION['ie']}')","no");
						if($obj_bd->numregistros > 0){
							$activo=true;
						}
						$texto.="	<div style='width:20%; display: inline-block;'>
									<input type='checkbox' id='chkest_gru_foc_".$registro2['cod_est']."' name='chkest_gru_foc_".$registro2['cod_est']."' value='1' ";
									if($activo){$texto.=" checked";}
									if($bloqueado){$texto.=" disabled";}
									$texto.=" onChange='grabar_estudiante_actividad_servicio_social(this,&quot;".$registro2['cod_est']."&quot;,&quot;".$registro1['gru']."&quot;,&quot;$cod&quot;)'/><label for='chkest_gru_foc_".$registro2['cod_est']."' id='lblchkest_gru_foc_".$registro2['cod_est']."' title='Se Agregará el estudiante a la actividad'><span></span></label></div>";
						$texto.="</li>";
						$j++;
					}
				}
				$texto.="	</ul><br>";
				$i++;
			}

		}
		$texto.="		</li>";
	
		$texto.="	</ul>
				</div>
			</form>";
		return $texto;	
	}

	function servicio_actividades_eliminar()
	{	
		@session_start();
		$usu=$_SESSION['ced_pro'];

		$obj_fun= new functions();

		date_default_timezone_set("America/Bogota");
			
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());
		$fec_hor=date('Y-m-d H:i:s', time());

		if(isset($_REQUEST['c'])){
			$codenc=$_REQUEST['c'];
			$cod=$obj_fun->decrypt($codenc);

			$obj_bd = new data();
			$obj_bd->bd_base_gen();
			$obj_bd->bd_consultar("Select * from m65t where (cod_act='$cod') and (cod_ins='{$_SESSION['ie']}')");
			if ($obj_bd->numregistros == 0){
				$obj_bd->bd_consultar("Select * from m63t where (cod='$cod') and (cod_ins='{$_SESSION['ie']}')");
				if ($obj_bd->numregistros > 0){
					$r = $obj_bd->bd_extraer();
					$cod =trim($r['cod']);
					$des =trim($r['des']);
					$cat =trim($r['cat']);
					$num_hor_dia =trim($r['num_hor_dia']);

					$campos 	= "cod, des, cat, num_hor_dia, usu, fec_cre, hor_cre, cod_ins"; 
					$valores	= "'$cod', '$des', '$cat', '$num_hor_dia', '$usu', '$fec', '$hor', '{$_SESSION['ie']}'"; 
					$obj_bd->bd_insertar("m63t_eli",$campos,$valores);

					$condicion 	= "cod='$cod' and (cod_ins='{$_SESSION['ie']}')";
					$obj_bd->bd_eliminar_cond("m63t",$condicion);

					$texto='ELIMINAR ACTIVIDAD. \\n \\n la actividad se ha eliminado de forma satisfactoria';
				}
			}else{
				$texto='ADVERTENCIA !!!!. \\n \\n No se puede eliminar la actividad, puesto que posee estudiantes inscritos.';
			}
		}
		
		print "<script>alert('".$texto."')</script>";
		$pag='servicio_actividades';
		print "<script>window.location='page.php?p=".$obj_fun->encrypt($pag)."'</script>";		
	}

	function servicio_registro()
	{
		@session_start();
		$tip=$_SESSION['tip'];
		$ano=$_SESSION['ano_lec'];

		if(isset($_REQUEST['l'])){$letra=$_REQUEST['l'];}
		$obj_fun= new functions();
		$pag=$obj_fun->encrypt('servicio_actividades');
		$pag1=$obj_fun->encrypt('servicio_actividades_formulario');
		
		$texto.="<div id='encabezado_lista'><h2>Registro de Asistencia a Actividades de Servicio Social {$_SESSION['ced_pro']}</h2></div>";
		$texto.="<div id='listado'>
					<ul>";
		$obj_bd = new data();
		$obj_bd->bd_base_gen();

		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();

		$obj_bd2 = new data();


		if(((isset($_SESSION['coo_ser_soc']))&&($_SESSION['coo_ser_soc']=='1'))||($_SESSION['coo']=='1')){
			$obj_bd->bd_consultar("Select m63t.cod, m63t.des, 'X' as ced_pro from m63t order by m63t.des");
		}else{
			$obj_bd->bd_consultar("Select m63t.cod, m63t.des, m64t.ced_pro from (m63t INNER JOIN m64t ON m63t.cod=m64t.cod_act) WHERE m64t.ced_pro='".$_SESSION['ced_pro']."' order by m63t.des");
		}
		if ($obj_bd->numregistros > 0)
		{
			$texto.="<li>
						 <div id='col1' style='width:35%'><h4>Actividad</h4></div>
						 <div id='col2' style='width:35%'><h4>Orientador</h4></div>
						 <div id='col3' style='width:10%'><h4>Estudiantes</h4></div>
						 <div id='col3' style='width:10%'><h4>Registrado</h4></div>
						 <div id='col4' style='width:3%'><img src='img/users.png' width='20' height='20' title='Señale una actividad para registro General'></div>
						 <div id='col4' style='width:3%'><img src='img/autoriza.png' width='20' height='20' title='Señale una actividad para registro Individual'></div>";			
			$texto.="</li>";
			
			$pag=$obj_fun->encrypt('servicio_registro_horas');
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
				$ced_pro=$registro[2];

				if($ced_pro=='X'){
					$obj_bd1->bd_consultar("Select ced_pro from m64t WHERE cod_act='$cod'");
					if ($obj_bd1->numregistros>0){
						$registro1 = $obj_bd1->bd_extraer();
						$ced_pro = $registro1['ced_pro'];
					}
				}

				$obj_bd2->bd_consultar("Select nom_pro, ape_pro from m02t WHERE ced_pro='$ced_pro'");
				if ($obj_bd2->numregistros == 0){
					$obj_bd2->bd_consultar("Select nom_pro, ape_pro from m02t_eli WHERE ced_pro='$ced_pro'");
					if ($obj_bd2->numregistros == 0){
						$obj_bd2->bd_consultar("Select nom_pro, ape_pro from m09t WHERE ced_pro='$ced_pro'");
						if ($obj_bd2->numregistros == 0){
							$obj_bd2->bd_consultar("Select nom_pro, ape_pro from m09t_eli WHERE ced_pro='$ced_pro'");					
						}	
					}				
				}
				$nom_pro="Sin asignar orientadores";
				if ($obj_bd2->numregistros > 0){
					$registro1 = $obj_bd2->bd_extraer();
					$nom_pro=$registro1['nom_pro'].' '.$registro1['ape_pro'];
				}
				$can_est=0;
				$obj_bd1->bd_consultar("SELECT COUNT(cod_est) FROM m65t WHERE cod_act='$cod'");
				if ($obj_bd1->numregistros>0){
					$registro1 = $obj_bd1->bd_extraer();
					$can_est = $registro1[0];
				}

				$pro_reg=0;
				$obj_bd1->bd_consultar("SELECT AVG(m66t.hor_acu/m63t.tot_hor*100) as porcentaje FROM ((m65t INNER JOIN m66t ON m65t.cod_est=m66t.cod_est) INNER JOIN m63t ON m65t.cod_act=m63t.cod) WHERE m65t.cod_act='$cod'");
				if ($obj_bd1->numregistros>0){
					$registro1 = $obj_bd1->bd_extraer();
					$pro_reg = $obj_fun->redondear($registro1[0],0);
				}
				if($pro_reg<=30){
					$clase_not='dat_val_asignatura_des_baj';
				}else{
					if($pro_reg<=80){
						$clase_not='dat_val_asignatura_des_bas';
					}else{
						if($pro_reg<=90){
							$clase_not='dat_val_asignatura_des_alt';
						}else{
							$clase_not='dat_val_asignatura_des_sup';
						}
					}
				}

				$modal = 'contenedor_reg_gen_ser_soc';
				$parametrosModal = $cod.";".$i;
				$texto.="<li onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>
							 <div ";if(!$fondo){$texto.="id='fila'";}else{$texto.="id='fila1'";}$texto.=">
							 <div id='col1' style='width:35%; text-align:left'>$des</div>
							 <div id='col2' style='width:35%; text-align:left";if($ced_pro=='X'){$texto.="; background:#FFAEAE;";}$texto.="'>$nom_pro</div>
							 <div id='col3' style='width:10%; text-align:right'>$can_est</div>
							 <div id='col3' style='width:10%; text-align:center'><div class='$clase_not' style='width: 70%; display: inline-block;' id='divpro_reg_".$i."'>$pro_reg %</div></div>
							 <div id='col4' style='width:3%'>
							 	<a href='#' onclick='javascript:mostrar_modal_listado(&quot;".$modal."&quot;,&quot;".$parametrosModal."&quot;)'>							 	
							 		<img id='icono_listado".$fila."_0' style='visibility : hidden;' class='ocultar' src='img/users.png' width='20' height='20' title='Registro General'>
							 	</a>
							 </div>
							 <div id='col5' style='width:3%'><a href='page.php?p=$pag&c=$codenc'><img id='icono_listado".$fila."_1' style='visibility : hidden;' class='ocultar' src='img/autoriza.png' width='20' height='20' title='Registrar Individual'></a></div>";
				
				$texto.="	</div>
						 </li>";
				$i++;
				$fila++;
				$fondo=!$fondo;
			}

		}
		$texto.="</ul>
			</div>		
		";
		$texto.="
			<div id='contenedor_reg_gen_ser_soc' class='contenedor_modal' style='visibility:hidden;'>
				<div id='reg_gen_ser_soc' class='Modal_50'>
					<div id='encabezado'><h2>REGISTRO GENERAL DE HORAS DE SERVICIO SOCIAL</h2></div>
					<div id='formulario'>
						<form action='' method='post' name='frmreg_ser' enctype='multipart/form-data'>
							<input type='hidden' id='txtid_modal_contenedor_reg_gen_ser_soc' name='txtid_modal_contenedor_reg_gen_ser_soc' value=''>
							<input type='hidden' id='txtparam_modal_contenedor_reg_gen_ser_soc_1' name='txtparam_modal_contenedor_reg_gen_ser_soc_1' value=''/>
							<ul>
								<li>
							        <label for='txtfec_reg'>Fecha:</label>
							        <input type='date' id='txtfec_reg' name='txtfec_reg' value='".date("Y-m-d",time())."'/>
							    </li>
								<li>
							        <label for='txthor_reg'>Horas:</label>
							        <input type='number' id='txthor_reg' name='txthor_reg' value=''/>
							    </li>
							    <li>
							        <label for='txtobs_reg'>Observación:</label>
							        <input type='text' id='txtobs_reg' name='txtobs_reg' value=''/>
							    </li>
								<li><br></li>
								<li>
									<button type='button' class='bot_for' id='anterior' onclick='ocultar_modal(&quot;contenedor_reg_gen_ser_soc&quot;)'><i class='fas fa-times-circle'></i> Cancelar</button>
									<button type='button' class='bot_for' id='generar' onclick='guardarRegistroGeneralServicio()'><i class='fas fa-print'></i> Guardar</button>
								</li>
							</ul>
						</form>
					</div>
				</div>
			</div>";

		return $texto;	
	}

	function servicio_registro_horas(){
		$obj_fun= new functions();

		$codenc=$_REQUEST['c'];
		$cod=$obj_fun->decrypt($codenc);

		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
		$hor=date('H:i', time());
		@session_start();
		
		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();
		$obj_bd2 = new data();

		$obj_bd->bd_consultar("Select cod, des, tot_hor from m63t where (cod='$cod')");
		if ($obj_bd->numregistros>0)
		{
			$r = $obj_bd->bd_extraer();
			$des = $r['des'];
			$tot_hor = $r['tot_hor'];			
		
			$texto="<div id='encabezado' style='padding: 0px;'>
					  <h2 style='display: inline-block; width:80%;'>REGISTRO DE HORAS EN ACTIVIDAD : ".$des."</h2>
					  <h2 style='display: inline-block; width:15%;'>AÑO LECTIVO: ".$_SESSION['ano_lec']."</h2>
					</div>";

			$texto.="<div id='asignaturas_estudiante'>
						<ul>";				
			
			$obj_bd1->bd_consultar("Select cod_est FROM m65t where (cod_act='$cod') and (cod_ins='{$_SESSION['ie']}')");
			if ($obj_bd1->numregistros > 0)
			{
				$i=1;
				while ($i<=$obj_bd1->numregistros){
					$r1 = $obj_bd1->bd_extraer();
					$cod_est=$r1[0];
					$nom_est=""; //$r1['ape_est']." ".$r1['nom_est'];

					$obj_bd2->bd_consultar("Select ape_est, nom_est from m10t where (cod_est='$cod_est')");
					if ($obj_bd2->numregistros>0)
					{
						$r2 = $obj_bd2->bd_extraer();
						$nom_est=($r2['ape_est'])." ".($r2['nom_est']);
					}

					$mat_fec=array();
					$mat_des=array();
					$mat_val=array();
					
					$can_hor = 0;
					$obj_bd->bd_consultar("SELECT fec, obs, num_hor FROM m67t WHERE (cod_est='".$cod_est."') and (cod_act='$cod') and (cod_ins='{$_SESSION['ie']}') ORDER BY fec DESC");
					if ($obj_bd->numregistros > 0){
						$j=1;
					 	while($j<=$obj_bd->numregistros)
						{
							$r=$obj_bd->bd_extraer();
							
							$r2=$obj_bd2->bd_extraer();
							$mat_fec[]=$r[0];
							$mat_des[]=$r[1];
							$mat_val[]=$r[2];
							$can_hor+=$r[2];
							
							$j++;
						}
					}
					$acu =0;
					if($tot_hor!=0){$acu=$can_hor/$tot_hor*100;}
					$texto.="<li>
								<div id='enc_asignatura_".$i."' class='enc_asignatura' onclick='mostrar_ocultar_val_asignatura(&quot;$i&quot;)'>
									<div style='width: 3%; display: inline-block;'><img id='flecha_asignatura_".$i."' src='img/flecha_der.png' width='10' height='10'></div>
									<div style='width: 10%; display: inline-block;'>$cod_est</div>
									<div style='width: 47%; display: inline-block;'>$nom_est</div>";					
					
					if($acu<=30){
						$clase_not='dat_val_asignatura_des_baj';
					}else{
						if($acu<=80){
							$clase_not='dat_val_asignatura_des_bas';
						}else{
							if($acu<=90){
								$clase_not='dat_val_asignatura_des_alt';
							}else{
								$clase_not='dat_val_asignatura_des_sup';
							}
						}
					}
					$modal = 'contenedor_reg_ind_ser_soc';
					$parametrosModal = $cod.";".$cod_est.";".$i.";".$nom_est;
					$texto.="		<div style='width: 20%; text-align: right; display: inline-block;'>Total</div>
									<div class='$clase_not' style='width: 5%; display: inline-block;' id='divcan_hor_".$i."'>$can_hor horas</div>
									<div style='width: 5%; display: inline-block;'>
										<a href='#' onclick='javascript:mostrar_modal_listado(&quot;".$modal."&quot;,&quot;".$parametrosModal."&quot;)'>
											<i class='fa-solid fa-cloud-arrow-up' style='color: #0080FF;'></i>
										</a>
									</div>";
					
					$texto.="	</div>";
					$texto.="	<div id='cont_val_asignatura_".$i."' class='cont_val_asignatura'>
							 		<div id='val_asignatura_".$i."' class='val_asignatura'>							  
										<ul class='enc_val_asignatura'>
											<li style='border: none;'>
												<div class='col_val_asignatura' style='width: 10%;'>Fecha</div>
												<div class='col_val_asignatura' style='width: 70%;'>Observación</div>
												<div class='col_val_asignatura' style='width: 9%; text-align: right;'>Horas</div>
												<div class='col_val_asignatura' style='width: 8%; text-align: right;'></div>
											</li>
										</ul>
							  			<ul class='dat_val_asignatura' id='uldat_val_asignatura_".$i."'>";
					for($k=0;$k<count($mat_fec);$k++){
						$parametrosModal = $cod.";".$cod_est.";".$i.";".$nom_est;				
						$texto.="			<li>
												<div class='col_val_asignatura' style='width: 10%;'>{$mat_fec[$k]}</div>
										  		<div class='col_val_asignatura' style='width: 70%;'>{$mat_des[$k]}</div>
										  		<div class='col_val_asignatura' style='width: 9%; text-align: right;'>{$mat_val[$k]}</div>
										  		<div class='col_val_asignatura' style='width: 4%; text-align: right;'>
										  			<a href='#' onclick='javascript:mostrar_modal_listado(&quot;".$modal."&quot;,&quot;".$parametrosModal."&quot;)'>
														<i class='fa-solid fa-pen-to-square' style='color: #F2F200;'></i>
													</a>
										  		</div>
										  		<div class='col_val_asignatura' style='width: 4%; text-align: right;'><i class='fa-solid fa-trash-can' style='color: #FF0000;'></i></div>
									  		</li>";
					}
					
					$texto.="			</ul>
						  				<ul class='enc_val_asignatura'>
						  					<li style='border: none;'>
						  						<div class='col_val_asignatura' style='width: 80%; text-align: right;'>Total Horas</div>
												<div class='col_val_asignatura' style='width: 9%; text-align: right;'>$can_hor</div>
												<div class='col_val_asignatura' style='width: 8%; text-align: right;'></div>
											</li>
										</ul>
									</div>
								</div>
							";
					
									
					$texto.="	</li>";
					$i++;
				}
			}else{
				$texto.="<li class='enc_val_asignatura' ><br>Aún no se han asignado estudiantes en esta actividad</li>";
			}
			$texto.="	</ul>
					</div>";		
		}
		$texto.="
			<div id='contenedor_reg_ind_ser_soc' class='contenedor_modal' style='visibility:hidden;'>
				<div id='reg_ind_ser_soc' class='Modal_50'>
					<div id='encabezado'><h2>REGISTRO INDIVIDUAL DE HORAS DE SERVICIO SOCIAL</h2></div>
					<div id='formulario'>
						<form action='' method='post' name='frmreg_ser' enctype='multipart/form-data'>
							<input type='hidden' id='txtid_modal_contenedor_reg_ind_ser_soc' name='txtid_modal_contenedor_reg_ind_ser_soc' value=''>
							<input type='hidden' id='txtparam_modal_contenedor_reg_ind_ser_soc_1' name='txtparam_modal_contenedor_reg_ind_ser_soc_1' value=''/>
							<input type='hidden' id='txtparam_modal_contenedor_reg_ind_ser_soc_2' name='txtparam_modal_contenedor_reg_ind_ser_soc_2' value=''/>
							<ul>
								<li>
							        <label for='txtparam_modal_contenedor_reg_ind_ser_soc_3'>Estudiante:</label>
							        <input type='text' id='txtparam_modal_contenedor_reg_ind_ser_soc_3' name='txtparam_modal_contenedor_reg_ind_ser_soc_3' value='' readonly/>
							    </li>
								<li>
							        <label for='txtfec_reg_ind'>Fecha:</label>
							        <input type='date' id='txtfec_reg_ind' name='txtfec_reg_ind' value='".date("Y-m-d",time())."'/>
							    </li>
								<li>
							        <label for='txthor_reg_ind'>Horas:</label>
							        <input type='number' id='txthor_reg_ind' name='txthor_reg_ind' value=''/>
							    </li>
							    <li>
							        <label for='txtobs_reg_ind'>Observación:</label>
							        <input type='text' id='txtobs_reg_ind' name='txtobs_reg_ind' value=''/>
							    </li>
								<li><br></li>
								<li>
									<button type='button' class='bot_for' id='anterior' onclick='ocultar_modal(&quot;contenedor_reg_ind_ser_soc&quot;)'><i class='fas fa-times-circle'></i> Cancelar</button>
									<button type='button' class='bot_for' id='generar' onclick='guardarRegistroIndividualServicio()'><i class='fas fa-print'></i> Guardar</button>
								</li>
							</ul>
						</form>
					</div>
				</div>
			</div>";
		return $texto;
	}
}

?>