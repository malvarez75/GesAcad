<?php
class registro_porteria extends sources
{
	function porteria_citas(){
		$obj_fun = new functions();
		$pag1=$obj_fun->encrypt('porteria_citas_grupo');
		$pag2=$obj_fun->encrypt('porteria_citas_estudiante');
		$pag3=$obj_fun->encrypt('porteria_citas_listado');
		$texto="<div id='encabezado'><h2>CITACIONES</h2></div>";
		$texto.="<div id='formulario'>
						<ul>
							<li>
								<button type='button' class='bot_for grande' id='btn' onclick='abrir_enlace(&quot;$pag1&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-users fa-fw'></i> Grupo</button>
							</li>
	   						<li><br></li>
	   						<li>
								<button type='button' class='bot_for grande' id='btn' onclick='abrir_enlace(&quot;$pag2&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-user fa-fw'></i>Estudiante</button>
							</li>
							<li><br></li>
							<li>
								<button type='button' class='bot_for grande' id='btn' onclick='abrir_enlace(&quot;$pag3&quot;,&quot;&quot;,&quot;&quot;,&quot;$cp&quot;)'><i class='fa fa-print fa-fw'></i>Listado</button>
							</li>
							<li><br></li>
						</ul>
			    </div>";

		return $texto;
	}

	function porteria_citas_grupo(){
		$cp='';
		if($_REQUEST['cp']){
			$cp=$_REQUEST['cp'];
		}
		$obj_fun = new functions();
		$pag=$obj_fun->encrypt('porteria_citas_grupo_buscar');
		$texto="<div id='encabezado'><h2>BUSCAR CITA</h2></div>
				<div id='matricula'>
					<form action='page.php?p=$pag' method='post' name='frm'>
						<ul>
							<li>
							    <label for='cbogrupos'>Grupo:</label>";
								$obj_bd = new data ();
								$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");
								if ($obj_bd->numregistros > 0){		
									$texto.="<select name='cbogrupos' id='cbogrupos' required >
											  <option value=''>...</option>";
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
								<button type='submit' id='btnenviar' class='bot_for' title=''>Buscar</button>
							</li>
			    		</ul>
			    	</form>
		    	</div>";
		return $texto;
	}
	
	function porteria_citas_estudiante(){
		$cp='';
		if($_REQUEST['cp']){
			$cp=$_REQUEST['cp'];
		}
		$obj_fun = new functions();
		$pag=$obj_fun->encrypt('porteria_citas_estudiante_buscar');
		$texto="<div id='encabezado'><h2>BUSCAR CITA</h2></div>
				<div id='matricula'>
					<form action='page.php?p=$pag' method='post' name='frm'>
						<ul>
							<li>
								<label for='txtcod'>Código:</label>
							    <input type='text' id='txtcod' name='txtcod' maxlength='5' pattern='[0-9]{4,5}' onKeyDown='return solo_numeros(event)' placeholder='00000' title='Código de 5 números' required autofocus autocomplete='off'/>
							</li>
	   						<li><br></li>
	   						<li>
								<button type='submit' id='btnenviar' class='bot_for' title=''>Buscar</button>
							</li>
			    		</ul>
			    	</form>
		    	</div>";
		return $texto;
	}

	function porteria_citas_grupo_buscar(){
		$obj_fun = new functions();
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$nom=$_SESSION['nom_usu'];
		
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$fec1=date('d-m-Y', time());
		$per_act=$this->buscar_periodo();
		$gru=$_POST['cbogrupos'];

		$pag_mod=$obj_fun->encrypt("porteria_citas_reportar");
		$ti     =array('Hora','Estudiante','Maestro', 'Dependencia');//titulos de columnas
		$an     =array(10,30,30,25); //ancho de columnas
		$td     =array('T','T','T','T'); //tipo de datos
		$tl="Citaciones Grupo ".$gru." (".$fec1.")"; //titulo de la lista

		$texto="<div id='encabezado_lista'><h2>".$tl."</h2></div>
				 <div id='listado'>
					<ul>";
		$texto.="		<li>";			
		for($i=0;$i<count($ti);$i++){
			$texto.="<div id='col".$i."' style='width:".$an[$i]."%'>";
			if($bot[$i]=="")
			{
				$texto.="	<h4>";
					 		$texto.=" ".$ti[$i]."
							</h4>";
			}
			else
			{
				$texto.="<img src='img/".$bot[$i]."' width='20' height='20' title='Señale un registro para ".$ti[$i]."'>";
			}
			$texto.="	</div>";
		}
		$texto.="		</li>";		
		
		$tabla	="SELECT hor_cit, nom_est, CONCAT(nom_pro,' ', ape_pro), v11t.id, v11t.cod_asi FROM (v11t inner join m02t on v11t.ced_mae=m02t.ced_pro) WHERE (v11t.gru='$gru') and (est='0') and (fec_cit='$fec') order by hor_cit";
		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd->bd_consultar($tabla);
		if ($obj_bd->numregistros > 0){
			$j=0;
			while($j<$obj_bd->numregistros){
				$registro=$obj_bd->bd_extraer(); 
				$fondo="";
				$mensaje="Reportar";
				if($j%2==0){$fondo.="";}else{$fondo.=" style='background:#A6FFA6;'";}
				$texto.="<li>
							 <a href='#' onclick='javascript:accion_registro_listado(&quot;".$pag_mod."&quot;,&quot;".$registro['id']."&quot;,&quot;".$mensaje."&quot;)'>
							 	<div id='fila'".$fondo.">";
					
				for($i=0;$i<(count($ti)-1);$i++)
				{
					$alineacion="";
					if ($td[$i]=="N"){
						$alineacion="text-align:right;";
					}
					if ($td[$i]=="T"){
						$alineacion="text-align:left;";
					}
					$texto.="		<div id='col".$i."' style='width:".$an[$i]."%;".$alineacion."'>";
					switch ($td[$i]){
						case "T":
							$texto.=$registro[$i];
							break;
						case "N":
							$texto.=money_format('%(#10n', $registro[$i]);
					}							
					$texto.="		</div>";
				}
				$alineacion="text-align:left;";
				$texto.="			<div id='col".$i."' style='width:".$an[$i]."%;".$alineacion."'>";
				switch ($registro['cod_asi']) {
					case '100':
						$texto.="Coordinación de Convivencia";
						break;
					case '102':
						$texto.="Coordinación Académica";
						break;
					case '103':
						$texto.="Rectoría";
						break;
					case '104':
						$texto.="Coordinación de Admisiones";
						break;
					default:
						$tabla1 = 'Select des from m05t where cod="'.$registro['cod_asi'].'"';
						$obj_bd1->bd_consultar($tabla1);
						if ($obj_bd1->numregistros > 0){
							$registro1=$obj_bd1->bd_extraer();
							$texto.=($registro1['des']);
						}
						break;
				}
				$texto.="			</div>";
				$texto.="   	</div>
							</a>
						 </li>";
				
				$j++;
			}
			
		}
		$texto.="   	</ul>
				 </div>";
		return $texto;
	}

	function porteria_citas_reportar(){
		@session_start();
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$per=$this->buscar_periodo();

		$obj_fun = new functions();
		$id	=$_REQUEST['id'];

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from v11t where (id='$id')");
		if ($obj_bd->numregistros > 0)
		{
			$registro = $obj_bd->bd_extraer();
			$nom_est=$registro['nom_est'];
			$gru=$registro['gru'];
			$fec_cit=$registro['fec_cit'];
			$hor_cit=$registro['hor_cit'];
			$ced_mae=$registro['ced_mae'];
			$adm=$registro['adm'];

			$obj_bd = new data ();
			$condicion="id='".$id."'";
			$valores="rep_por = '1', hor_por='$hor'";
			$obj_bd->bd_modificar_cond("v11t",$valores,$condicion);
			$mensaje = "<img class='fade' alt='{$this->title}' src='".$this->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png' /><br><br>";
			$mensaje .= "Se han reportado en portería o recepción a las ".$hor.", los acudientes de:<br><br>";
			$mensaje .= "Estudiante :<b>".$nom_est."</b><br>";
			$mensaje .= "Grupo      :<b>".$gru."</b><br><br>";
			$mensaje .= "Fecha cita :".$fec_cit.".<br>";
			$mensaje .= "Hora  cita :".$hor_cit.".<br><br>";
			$mensaje .= $this->confidencial;
			$asunto = $gru.' Citación a Padres de Familia o Acudientes';

			$cor_rec='';
			if($adm=='1'){
				$obj_bd->bd_consultar("Select cor_pro from m02t where (ced_pro='$ced_mae') or (org_adm='1')");
			}else{
				$obj_bd->bd_consultar("Select cor_pro from m02t where (ced_pro='$ced_mae')");				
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
			if($adm=='1'){
				$obj_bd->bd_consultar("Select cor_pro from m09t where (ced_pro='$ced_mae') or (org_adm='1')");
			}else{
				$obj_bd->bd_consultar("Select cor_pro from m09t where (ced_pro='$ced_mae')");				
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
		
			$enviado=$obj_fun->enviar_email($cor_rec,$asunto,$mensaje);
			if ($enviado){
				$texto='CITACIÓN!. \\n \\n La cita ha sido reportada.';
				print "<script>alert('".$texto."')</script>";
			}
			
		}
		$pag=$obj_fun->encrypt('porteria_citas');
		print "<script>window.location='page.php?p=$pag'</script>";
		return;		
	}

	function porteria_citas_estudiante_buscar(){
		$obj_fun = new functions();
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$nom=$_SESSION['nom_usu'];
		
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());
		$fec1=date('d-m-Y', time());
		$per_act=$this->buscar_periodo();
		$cod_est=$_POST['txtcod'];

		$pag_mod=$obj_fun->encrypt("porteria_citas_reportar");
		$ti     =array('Hora','Estudiante','Maestro');//titulos de columnas
		$an     =array(15,40,40); //ancho de columnas
		$td     =array('T','T','T'); //tipo de datos
		$tl="Citaciones Grupo ".$gru." (".$fec1.")"; //titulo de la lista

		$texto="<div id='encabezado_lista'><h2>".$tl."</h2></div>
				 <div id='listado'>
					<ul>";
		$texto.="		<li>";			
		for($i=0;$i<count($ti);$i++){
			$texto.="<div id='col".$i."' style='width:".$an[$i]."%'>";
			if($bot[$i]=="")
			{
				$texto.="	<h4>";
					 		$texto.=" ".$ti[$i]."
							</h4>";
			}
			else
			{
				$texto.="<img src='img/".$bot[$i]."' width='20' height='20' title='Señale un registro para ".$ti[$i]."'>";
			}
			$texto.="	</div>";
		}
		$texto.="		</li>";		
		
		$tabla	="SELECT hor_cit, nom_est, CONCAT(nom_pro,' ', ape_pro), v11t.id FROM (v11t inner join m02t on v11t.ced_mae=m02t.ced_pro) WHERE (cod_est='$cod_est') and (est='0') and (fec_cit='$fec') order by hor_cit";
		$obj_bd = new data();
		$obj_bd->bd_consultar($tabla);
		if ($obj_bd->numregistros > 0)
		{
			$j=0;
			while($j<$obj_bd->numregistros){
				$registro=$obj_bd->bd_extraer(); 
				$fondo="";
				$mensaje="Reportar";
				if($j%2==0){$fondo.="";}else{$fondo.=" style='background:#A6FFA6;'";}
				$texto.="<li>
							 <a href='#' onclick='javascript:accion_registro_listado(&quot;".$pag_mod."&quot;,&quot;".$registro['id']."&quot;,&quot;".$mensaje."&quot;)'><div id='fila'".$fondo.">";
					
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
					switch ($td[$i])
					{
						case "T":
							$texto.=$registro[$i];
							break;
						case "N":
							$texto.=money_format('%(#10n', $registro[$i]);
					}							
					$texto.="</div>";
				}
				$texto.="   </div></a>
						 </li>";
				
				$j++;
			}
			
		}
		$texto.="   	</ul>
				 </div>";
		return $texto;
	}

	function porteria_citas_listado(){
		date_default_timezone_set("America/Bogota");
		$var_cp=explode(";",$_REQUEST['cp']);
		$per = $var_cp[0];
		$sec = $var_cp[1];
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();
		$mensaje="";
		$pag="pdf/inf_cit_por.php";
		$texto.="<div id='encabezado'><h2>Listado de Citaciones</h2></div>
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

}
?>