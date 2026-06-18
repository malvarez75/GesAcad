<?php

class listados
{	
	function busqueda($pag_act,$enc_cat,$enc_tit,$cam_enc,$o_c,$signo,$cp="",$array_buscar="")
	{
		@session_start();
		$obj_fun= new functions();
		$pag_eli=$obj_fun->encrypt('secretaria_estudiantes_papelera');
		$texto="<div id='menu_buscar'>
					<ul>";
		if(((($_SESSION['categoria']=="maestros") and ($_SESSION['tip']=='0')) and ($_SESSION['acc_dat_est']==''))&&($_SESSION['coo']=='0')){

		}else{
			$texto.="	<li style='width:25%;'>
							<select style='width:100%;' id='cbocat_bus' name='cbocat_bus' onChange='cargaTitulos(this.id)'>";
						for($i=0;$i<count($enc_cat);$i++)
						{
							$texto.="<option value='".$i."'>".$enc_cat[$i]."</option>";
						}
			$texto.="		</select>
						</li>
						<li style='width:25%;'>
							<select style='width:100%;' id='cbobus' name='cbobus'>";
						for($i=0;$i<count($enc_tit[0]);$i++)
						{
							$texto.="<option value='".$cam_enc[0][$i]."'>".$enc_tit[0][$i]."</option>";
						}

			$texto.="		</select>
						</li>
						<li style='width:5%;'>
							<label style='width:100%; font-size:1.3em;'>Buscar</label>
						</li>
						<li style='width:15%;'>
							<input style='width:100%;' type='text' name='txtbus' id='txtbus'>
						</li>
						<li style='width:45px;'>
							<a href='#' onclick='buscar_listado(&quot;$pag_act&quot;,&quot;$o_c&quot;,&quot;$signo&quot;)'><img src='img/vista.png' width='100%' title='Buscar'></a>
						</li>";
			if($array_buscar!=""){
						$texto.="
						<li style='width:45px;'>
							<a href='#' onclick='imprimir_busqueda(&quot;$array_buscar&quot;)'><img src='img/print.png' width='100%' title='Imprimir Búsqueda'></a>
						</li>";
					}
		}
		$obj_bd = new data ();
		$obj_bd->bd_consultar("Select gru from m03t where ced_pro='".$_SESSION['ced_pro']."'");
		if ($obj_bd->numregistros > 0){
			$r=$obj_bd->bd_extraer();
			$pag="pdf/inf_dir_est.php";
			$cp=$r['gru'].";";
			$texto.="
				<li style='width:45px;'>
					<a href='#' onclick='abrir_ventana(&quot;$pag&quot;,&quot;$cp&quot;)'><img src='img/prog.png' width='100%' title='Directorio de Grupo'></a>
				</li>";
		}
		$texto.="
				<li style='width:45px;'>
					<a href='#' onclick='javascript:mostrar_opciones_listados()'><img src='img/listados.png' width='100%' title='Imprimir Listados'></a>
				</li>
				<li style='width:45px;'>
					<a href='#' onclick='javascript:imprimir_requerimientos()'><img src='img/requerimientos.png' width='100%' title='Imprimir Requerimientos'></a>
				</li>";
		if((($_SESSION['categoria']=="empleados") and ($_SESSION['tip']=='0')) OR ($_SESSION['cargo']=="Coordinación de Admisiones")){
			$texto.="
				<li style='width:45px;'>
					<a href='#' onclick='javascript:sincronizar_estudiantes(&quot;".$_SESSION['ano_lec']."&quot;)'><img src='img/sincronizar.png' width='100%' title='Sincronizar con Cartera'></a>
				</li>
				<li style='width:45px;'>
					<a href='#' onclick='abrir_enlace(&quot;$pag_eli&quot;)'><img src='img/papelera.png' width='100%' title='Papelera de Reciclaje'></a>
				</li>";
		}
		$texto.="
			</ul>
		</div>";
		return $texto;		
		
	}
	function encabezado($pag_act,$tl,$ti,$an,$bot,$co,$o_c,$signo,$nue_signo,$cam_buscar,$buscar,$cp="")
	{
		@session_start();
		$var_cp=explode(';',$cp);
		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
		if($var_cp[0]){
			$ano=$var_cp[0];
		}else{
			$ano=date('Y', time());
		}
		$texto.="<li>";
			for($i=0;$i<count($ti);$i++)
			{
				$texto.="<div id='col".$i."' style='padding: 1px;width:".$an[$i]."%'>";
				if($bot[$i]=="")
				{
					if($co[$i]!="")
					{			 
						$texto.="<a href ='page.php?p=$pag_act&b=$buscar&cb=$cam_buscar&co=".$co[$i]."&s=$nue_signo&cp=$cp'>";
					}
					$texto.="	<h4>";
								if($o_c==$co[$i])
								{
									if($signo==1)
									{
										$texto.="<img src='img/flecha_arriba.png' width='10' height='10' title='Ordenar Por'>";
									}
									else
									{
										$texto.="<img src='img/flecha_abajo.png' width='10' height='10' title='Ordenar Por'>";
									}
								}
						 		$texto.=" ".$ti[$i]."
								</h4>";
					if($co[$i]!="")
					{
						$texto.="</a>";
					}
				}
				else
				{
					$texto.="<img src='img/".$bot[$i]."' width='20' height='20' title='Señale un registro para ".$ti[$i]."'>";
				}
				$texto.="	</div>";
			}

		$texto.="</li>";
		return $texto;
	}

	function crear($pag_act,$tl,$tabla,$ti,$an,$td,$bot,$lnk_bot,$co,$o_c,$signo,$nue_signo,$cam_buscar,$buscar,$pag_cre,$busqueda="",$enc_cat,$enc_tit="",$cam_enc="",$cp="",$modal="")
	{
		@session_start();
		$texto="<div id='encabezado_lista'><h2>".$tl."</h2></div>
				 <div id='listado'>
					<ul>";
		if($busqueda!=""){
			$array_buscar=$tabla.";".$cam_buscar.";".$buscar.";".$o_c.";".$signo.";".$cp;
			$texto.=$this->busqueda($pag_act,$enc_cat,$enc_tit,$cam_enc,$o_c,$signo,$cp,$array_buscar);
		}
		if(((($_SESSION['categoria']=="maestros") and ($_SESSION['tip']=='0')) and ($_SESSION['acc_dat_est']==''))&&($_SESSION['coo']=='0')){
			$texto.="</ul>";
		}else{
			$texto.=$this->encabezado($pag_act,$tl,$ti,$an,$bot,$co,$o_c,$signo,$nue_signo,$cam_buscar,$buscar,$cp);

			setlocale(LC_MONETARY, 'en_US');
			if($buscar!="."){
				$obj_bd = new data();
				$obj_bd->bd_listado_consulta($tabla,$cam_buscar,$buscar,$o_c,$signo);
				if ($obj_bd->numregistros > 0)
				{
					if(count($obj_bd->listado)>0)
		            {
		            	$fila=0;
		            	$tot_ti=count($ti);
						foreach ($obj_bd->listado as $registro) 
						{
							$fondo="style='padding: 1px;";
							if($registro[5]!=""){$fondo.="background:#8C8CFF;";}
							if($registro[6]!="1"){$fondo.="background:#FAABCC;";}
							$fondo.="'";
							$texto.="<li>
										 <div id='fila'".$fondo." onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>";
							
							for($i=0;$i<count($ti);$i++)
							{
								$alineacion="";
								if ($td[$i]=="N")
								{
										$alineacion="text-align:right;";
								}
								if ($td[$i]=="T")
								{
										$alineacion="text-align:left;";
								}
								$texto.="<div id='col".$i."' style='width:".$an[$i]."%;".$alineacion."'>";

								if($bot[$i]=='')
								{	
									switch ($td[$i])
									{
										case "T":
											$texto.=$registro[$i];
											break;
										case "N":
											$texto.=money_format('%(#10n', $registro[$i]);
									}							
								}
								else
								{
									if($lnk_bot[$i]!="")
									{
										if($modal==""){
											$texto.="<a href='#' onclick='javascript:accion_registro_listado(&quot;".$lnk_bot[$i]."&quot;,&quot;".$registro['id']."&quot;,&quot;".$ti[$i]."&quot;)'>";
										}else{
											if($modal[$i]==""){
												$texto.="<a href='#' onclick='javascript:accion_registro_listado(&quot;".$lnk_bot[$i]."&quot;,&quot;".$registro['id']."&quot;,&quot;".$ti[$i]."&quot;)'>";
											}else{
												$texto.="<a href='#' onclick='javascript:mostrar_modal_listado(&quot;".$modal[$i]."&quot;,&quot;".$registro['id']."&quot;)'>";
											}
										}
									}
									$texto.="<img id='icono_listado".$fila."_".$i."' class='ocultar' style='visibility : hidden;' src='img/".$bot[$i]."' width='20' height='20' title='".$ti[$i]."'>";
									If ($lnk_bot[$i]!="")
									{
										$texto.="</a>";
									}
								}
								$texto.="</div>";
							}
							$texto.="   </div>
									 </li>";
							$fila++;
						}
					}
				}
			}
			$texto.="</ul>";
			if($pag_cre!=""){
				$texto.="<div id='crear'><button type='button' class='bot_for' onclick='abrir_enlace_listado(&quot;$pag_cre&quot;)'><i class='fa fa-plus fa-fw'></i>Crear</button></div>";
			}
		}
		
		$texto.="</div>";

		return $texto;		
	}

	function guardar_registro_listado($tabla)
	{
		$obj_fun= new functions();

		$max= $_POST["max"];
		for($i=0;$i<=$max;$i++)
		{
			$cp[$i]= $obj_fun->encrypt($_POST["cp".$i]);	
		}

		$id=$_REQUEST['id'];
		/*return "id='".$id."'";*/	
		$obj_bd = new data();
		if($id=="")
		{
			$obj_bd->bd_guardar($tabla,$cp);
		}
		else
		{
			$obj_bd->bd_consultar("Select * from ".$tabla." where id='$id'");	
			if ($obj_bd->numregistros>0)
			{
				$obj_bd->bd_modificar($tabla,$cp,"id='$id'");
			}
			else
			{
				$obj_bd->bd_guardar($tabla,$cp);
			}
		}
	}

	function eliminar_registro_listado($tabla)
	{
		$id=$_REQUEST['id'];

		$obj_bd 	= new data();
		$condicion 	= "id='$id'";
		$res		= $obj_bd->bd_eliminar($tabla,$condicion);
	}

	function busqueda_2($pag_act,$enc,$cam_enc,$o_c,$signo,$cp="")
	{
		$texto="<div id='menu_buscar'>
					<ul>
						<li>Buscar</li>
						<li><input type='text' name='txtbus' id='txtbus'></li>
						<li><select id='cbobus' name='cbobus'>";
						for($i=0;$i<count($enc);$i++)
						{
							$texto.="<option value='".$cam_enc[$i]."'>".$enc[$i]."</option>";
						}

				$texto.="	</select>
						</li>
						<li>
							<a href='#' onclick='buscar_2(&quot;$pag_act&quot;,&quot;$o_c&quot;,&quot;$signo&quot;,&quot;$cp&quot;)'><img src='img/vista.png' width='20' height='20' title='Buscar'></a>
						</li>
					</ul>
				</div>";
		return $texto;		
	}
	function encabezado_2($pag_act,$tl,$ti,$an,$bot,$co,$o_c,$signo,$nue_signo,$cam_buscar,$buscar,$cp="")
	{
		
		$texto="<li>";
			for($i=0;$i<count($ti);$i++)
			{
				$texto.="	<div id='col".$i."' style='width:".$an[$i]."%'>";
				if($bot[$i]=="")
				{
					if($co[$i]!="")
					{			 
						$texto.="<a href ='page.php?p=$pag_act&b=$buscar&cb=$cam_buscar&co=".$co[$i]."&s=$nue_signo&cp=$cp'>";
					}
					$texto.="			<h4>";
										if($o_c==$co[$i])
										{
											if($signo==1)
											{
												$texto.="<img src='img/flecha_arriba.png' width='10' height='10' title='Ordenar Por'>";
											}
											else
											{
												$texto.="<img src='img/flecha_abajo.png' width='10' height='10' title='Ordenar Por'>";
											}
										}
								 		$texto.=" ".$ti[$i]."
										</h4>";
					if($co[$i]!="")
					{
						$texto.="	</a>";
					}
				}
				else
				{
					$texto.="<img src='img/".$bot[$i]."' width='20' height='20' title='Señale un registro para ".$ti[$i]."'>";
				}
				$texto.="	</div>";
			}

		$texto.="</li>";
		return $texto;
	}

	function crear_2($pag_act,$tl,$tabla,$ti,$an,$td,$ali,$bot,$lnk_bot,$co,$o_c,$signo,$nue_signo,$cam_buscar,$buscar,$pag_cre,$busqueda="",$enc="",$cam_enc="",$cp="")
	{
		$texto="<div id='encabezado_lista'><h2>".$tl."</h2></div>
				 <div id='listado'>
					<ul>";
		if($busqueda!=""){
			$texto.=$this->busqueda_2($pag_act,$enc,$cam_enc,$o_c,$signo,$cp);
		}
		$texto.=$this->encabezado_2($pag_act,$tl,$ti,$an,$bot,$co,$o_c,$signo,$nue_signo,$cam_buscar,$buscar,$cp);

		setlocale(LC_MONETARY, 'en_US');
		if($buscar!="."){
			$obj_bd = new data();
			$obj_bd->bd_listado_consulta2($tabla,$cam_buscar,$buscar,$o_c,$signo);
			if ($obj_bd->numregistros > 0)
			{
				if(count($obj_bd->listado)>0)
	            {
	            	$fila=0;
	            	$tot_ti=count($ti);
					foreach ($obj_bd->listado as $registro) 
					{		  
						$texto.="<li>
									 <div id='fila' onmouseover='mostrar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)' onmouseout='ocultar_imagenes_listado(&quot;$fila&quot;,&quot;$tot_ti&quot;)'>";
						
						for($i=0;$i<count($ti);$i++)
						{
							switch ($ali[$i]) {
								case 'L':
									$alineacion='left';
									break;								
								case 'C':
									$alineacion='center';
									break;
								case 'R':
									$alineacion='right';
									break;
								default:
									$alineacion='left';
									break;
							}
							$texto.="<div id='col".$i."' style='width:".$an[$i]."%; text-align: ".$alineacion.";'>";
							if($bot[$i]=='')
							{	
								switch ($td[$i])
								{
									case "T":
										$texto.=$registro[$i];
										break;
									case "N":
										$texto.=money_format('%(#10n', $registro[$i]);
										break;
									case "V":
										if(($registro[$i]!="")&&($registro[$i]!="0")){
											$texto.="<img src='img/chulito.png' width='15' height='15' title='".$ti[$i]."'>";
										}else{
											$texto.="<img src='img/mal.png' width='15' height='15' title='".$ti[$i]."'>";
										}
										break;
								}							
							}
							else
							{
								If ($lnk_bot[$i]!="")
								{
									$texto.="<a href='#' onclick='javascript:accion_registro(&quot;".$lnk_bot[$i]."&quot;,&quot;".$registro['id']."&quot;,&quot;".$ti[$i]."&quot;,&quot;".$cp."&quot;)'>";
								}
								$texto.="<img id='icono_listado".$fila."_".$i."' class='ocultar' style='visibility : hidden;' src='img/".$bot[$i]."' width='20' height='20' title='".$ti[$i]."'>";
								If ($lnk_bot[$i]!="")
								{
									$texto.="</a>";
								}
							}
							$texto.="</div>";
						}
						$texto.="   </div>
								 </li>";
						$fila++;
					}
				}
			}
		}
		$texto.="</ul>";
		if($pag_cre!=""){
			$texto.="<div id='crear'><button type='button' class='bot_for' onclick='abrir_ventana(&quot;$pag_cre&quot;,&quot;$cp&quot;)'><i class='fa fa-plus fa-fw'></i>Crear</button></div>";
		}
		$texto.="</div>";

		return $texto;		
	}

}
?>