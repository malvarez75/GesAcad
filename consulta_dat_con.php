<?php
date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());

require ("class/class.php");
@session_start();
$ano=$_SESSION['ano_lec'];


$cod_est=$_GET["cod_est"]; 
$nom_est=$_GET["nom_est"];
$tip=$_GET["tip"]; 

$obj_fun= new functions();
		
$obj_bd = new data();
$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);

$obj_bd1 = new data ();
$obj_bd1->bd_base_gen();

if($tip=='0'){
	print "<div id='encabezado'><h2 style='width: 95%; display:inline-block;'>Contactos de: ".$nom_est." Año Lectivo $ano</h2><div style='width: 5%; display:inline-block;'><a href='#' onclick='ocultar_div(&quot;contenedor_historia_clinica&quot;)'><img src='img/close.png' width='25px'></a></div></div>";
	print "<div id='formulario' style='height:90%; resize: vertical; overflow-y: scroll;'>";
	$obj_bd->bd_consultar("Select * from m10t where (cod_est='".$cod_est."')","no");
	if ($obj_bd->numregistros != 0){
		$registro = $obj_bd->bd_extraer();

		if($registro['reg_pad']!="N"){
			print " <h2>Datos del Estudiante</h2>
					<ul>
						<li>
					        <label for='txttip_doc'>Tipo de Documento:</label>";
			$obj_bd1->bd_consultar("Select * from m25t where (cod='".$registro['tip_doc']."')","no");
			if ($obj_bd1->numregistros != 0){
				$registro1 = $obj_bd1->bd_extraer();		        
				print "		<input type='text' id='txttip_doc' name='txttip_doc' value='{$registro1['des']}' readonly/>";
			}
			print "     </li>
						<li>
					        <label for='txtnum_doc'>Número de Documento:</label>
					        <input type='text' id='txtnum_doc' name='txtnum_doc' value='{$registro['num_doc']}' readonly/>
					    </li>
						<li>
					        <label for='txtedad'>Edad:</label>
					        <input type='text' id='txtedad' name='txtedad' value='{$obj_fun->tiempo_transcurrido($registro['fec_nac'],$fec)}' readonly/>
					    </li>
					</ul>";
		}			
	}
	$obj_bd->bd_consultar("Select * from m13t where (cod_est='".$cod_est."')","no");
	if ($obj_bd->numregistros != 0){
		$registro = $obj_bd->bd_extraer();

		if($registro['reg_pad']!="N"){
			print " <h2>Datos de la Madre</h2>
					<ul>
						<li>
					        <label for='txtced_mad'>Cédula:</label>
					        <input type='text' id='txtced_mad' name='txtced_mad' value='{$registro['ced']}' readonly/>
					    </li>
						<li>
					        <label for='txtnom_mad'>Nombre:</label>
					        <input type='text' id='txtnom_mad' name='txtnom_mad' value='".$registro['nom']." ".$registro['nom2']." ".$registro['ape1']." ".$registro['ape2']." "."' readonly/>
					    </li>
					    <li>
					        <label for='txtcel_mad'>Celular:</label>
					        <input type='text' id='txtcel_mad' name='txtcel_mad' value='".$registro['cel']."' readonly/>
					    </li>
					    <li>
					        <label for='txtcor_mad'>Correo:</label>
					        <input type='text' id='txtcor_mad' name='txtcor_mad' value='".$registro['cor']."' readonly/>
					    </li>
					    <li>
					        <label for='txttel_emp_mad'>Teléfono Empresa:</label>
					        <input type='text' id='txttel_emp_mad' name='txttel_emp_mad' value='".$registro['tel_emp']."' readonly/>
					    </li>
					</ul>";
		}			
	}
	$obj_bd->bd_consultar("Select * from m12t where (cod_est='".$cod_est."')","no");
	if ($obj_bd->numregistros != 0){
		$registro = $obj_bd->bd_extraer();

		if($registro['reg_pad']!="N"){
			print " <h2>Datos del Padre</h2>
					<ul>
						<li>
					        <label for='txtced_pad'>Cédula:</label>
					        <input type='text' id='txtced_pad' name='txtced_pad' value='{$registro['ced']}' readonly/>
					    </li>
						<li>
					        <label for='txtnom_pad'>Nombre:</label>
					        <input type='text' id='txtnom_pad' name='txtnom_pad' value='".$registro['nom']." ".$registro['nom2']." ".$registro['ape1']." ".$registro['ape2']."' readonly/>
					    </li>
					    <li>
					        <label for='txtcel_pad'>Celular:</label>
					        <input type='text' id='txtcel_pad' name='txtcel_pad' value='".$registro['cel']."' readonly/>
					    </li>
					    <li>
					        <label for='txtcor_pad'>Correo:</label>
					        <input type='text' id='txtcor_pad' name='txtcor_pad' value='".$registro['cor']."' readonly/>
					    </li>
					    <li>
					        <label for='txttel_emp_pad'>Teléfono Empresa:</label>
					        <input type='text' id='txttel_emp_pad' name='txttel_emp_pad' value='".$registro['tel_emp']."' readonly/>
					    </li>
					</ul>";
		}			
	}
	$obj_bd->bd_consultar("Select * from m11t where (cod_est='".$cod_est."')","no");
	if ($obj_bd->numregistros != 0){
		$registro = $obj_bd->bd_extraer();

		if($registro['con_adi']!=""){
			print " <h2>Datos del acudiente adicional</h2>
					<ul>
						<li>
					        <label for='txtced_mad'>Cédula:</label>
					        <input type='text' id='txtced_mad' name='txtced_mad' value='{$registro['ced_con_adi']}' readonly/>
					    </li>
						<li>
					        <label for='txtcon_adi'>Nombre:</label>
					        <input type='text' id='txtcon_adi' name='txtcon_adi' value='".$registro['con_adi']."' readonly/>
					    </li>
					    <li>
					        <label for='txtcel_con_adi'>Celular:</label>
					        <input type='text' id='txtcel_con_adi' name='txtcel_con_adi' value='".$registro['tel_con_adi']."' readonly/>
					    </li>
					    <li>
					        <label for='txtcor_con_adi'>Correo:</label>
					        <input type='text' id='txtcor_con_adi' name='txtcor_con_adi' value='".$registro['cor_con_adi']."' readonly/>
					    </li>
					    <li>
					        <label for='txtpar_con_adi_con_adi'>Parentesco:</label>
					        <input type='text' id='txtpar_con_adi_con_adi' name='txtpar_con_adi_con_adi' value='".$registro['par_con_adi']."' readonly/>
					    </li>
					</ul>";
		}			
	}
}else{
	print "<div id='encabezado'><h2 style='width: 95%; display:inline-block;'>Contactos de: ".$nom_est." Año Lectivo $ano</h2><div style='width: 5%; display:inline-block;'><a href='#' onclick='ocultar_div(&quot;contenedor_historia_clinica&quot;)'><img src='img/close.png' width='25px'></a></div></div>";
	print "<div id='formulario' style='height:90%; resize: vertical; overflow-y: scroll;'>";
	$obj_bd->bd_consultar("Select * from m20t where (ced_pro='".$cod_est."')","no");
	if ($obj_bd->numregistros != 0){
		$registro = $obj_bd->bd_extraer();
		if($registro['nom_con_eme']!=''){
			$par_con_eme = $registro['par_con_eme']!='Otro'? $registro['par_con_eme']:$registro['otr_par_con_eme'];
			print " <h2>En caso de emergencia llamar a </h2>
					<ul>
						<li>
					        <label for='txttip_doc'>Nombre:</label>
					        <input type='text' id='txttip_doc' name='txttip_doc' value='{$registro['nom_con_eme']}' readonly/>
					    </li>
						<li>
					        <label for='txtnum_doc'>Teléfono:</label>
					        <input type='text' id='txtnum_doc' name='txtnum_doc' value='{$registro['tel_con_eme']}' readonly/>
					    </li>
						<li>
					        <label for='txtedad'>Parentesco:</label>
					        <input type='text' id='txtedad' name='txtedad' value='$par_con_eme' readonly/>
					    </li>
					</ul>";
		}else{
			print " <br><br><h2>Los datos del contacto de emergencia de este empleado aún no se han ingresado</h2>";
		}
					
	}else{
		$obj_bd->bd_consultar("Select * from m28t where (ced_pro='".$cod_est."')","no");
		if ($obj_bd->numregistros != 0){
			$registro = $obj_bd->bd_extraer();
			if($registro['nom_con_eme']!=''){
				$par_con_eme = $registro['par_con_eme']!='Otro'? $registro['par_con_eme']:$registro['otr_par_con_eme'];
				print " <h2>En caso de emergencia llamar a </h2>
						<ul>
							<li>
						        <label for='txttip_doc'>Nombre:</label>
						        <input type='text' id='txttip_doc' name='txttip_doc' value='{$registro['nom_con_eme']}' readonly/>
						    </li>
							<li>
						        <label for='txtnum_doc'>Teléfono:</label>
						        <input type='text' id='txtnum_doc' name='txtnum_doc' value='{$registro['tel_con_eme']}' readonly/>
						    </li>
							<li>
						        <label for='txtedad'>Parentesco:</label>
						        <input type='text' id='txtedad' name='txtedad' value='$par_con_eme' readonly/>
						    </li>
						</ul>";
			}else{
				print " <br><br><h2>Los datos del contacto de emergencia de este empleado aún no se han ingresado</h2>";
			}
						
		}
	}
}
$obj_bd->bd_desconectar();

print "	</div>";
?>