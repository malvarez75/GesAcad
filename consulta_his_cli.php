<?php

require ("class/class.php");
@session_start();
$ano=$_SESSION['ano_lec'];


$cod_est=$_GET["cod_est"]; 
$nom_est=$_GET["nom_est"]; 

$obj_fun= new functions();
		
$obj_bd = new data();
$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano);
$obj_bd->bd_consultar("Select * from m15t where (cod_est='".$cod_est."')");
if ($obj_bd->numregistros != 0){
	$registro = $obj_bd->bd_extraer();
}

$obj_bd1 = new data ();
$obj_bd1->bd_base_gen();


print "<div id='encabezado'><h2 style='width: 95%; display:inline-block;'>Historia Clínica de: ".$nom_est." Año Lectivo $ano</h2><div style='width: 5%; display:inline-block;'><a href='#' onclick='ocultar_div(&quot;contenedor_historia_clinica&quot;)'><img src='img/close.png' width='25px'></a></div></div>";
print "<div id='formulario' style='height:90%; resize: vertical; overflow-y: scroll;'>
			<ul>
				<li style='display:inline-block; width: 45%;'>
			        <label for='txtgru_san' style='width:50%;'>Grupo Sanguíneo:</label>
			        <select name='txtgru_san' id='txtgru_san' disabled>
						  <option value='' selected>...</option>";
					
$obj_bd1->bd_consultar("SELECT gru_san FROM m50t order by gru_san");				
if ($obj_bd1->numregistros > 0){		
	$i=1;
	while ($i<=$obj_bd1->numregistros){
		$registro2 = $obj_bd1->bd_extraer();		  
		$gru_san=$registro2["gru_san"];
		print "				<option value='$gru_san'";if($gru_san==$registro['gru_san']){print " selected";}print ">$gru_san</option>";
		$i=$i+1;
	}
}
print "				</select>
				</li>
				<li style='display:inline-block; width: 45%;'>
			        <label for='txteps' style='width:50%;'>EPS:</label>
			        <select name='txteps' id='txteps' onChange='Agregar_opcion_select(this.id,false)' disabled>
						  <option value='' selected>...</option>
						  <option value='-'>Agregar ...</option>";
$obj_bd->bd_consultar("SELECT eps FROM m15t group by eps having eps!='' order by eps");				
if ($obj_bd->numregistros > 0){		
	$i=1;
	while ($i<=$obj_bd->numregistros){
		$registro2 = $obj_bd->bd_extraer();		  
		$eps=$registro2["eps"];
		print "				<option value='$eps'";if($eps==$registro['eps']){print " selected";}print ">$eps</option>";
		$i=$i+1;
	}
}
print "				</select>
  				</li>";

$obj_bd1->bd_consultar("SELECT * FROM m47t order by n");				
if ($obj_bd1->numregistros > 0){		
	$i=1;
	while ($i<=$obj_bd1->numregistros){
		$registro1 = $obj_bd1->bd_extraer();		  
		$n=$registro1["n"];
		$des=$registro1["des"];
		print "	<li style='border:1px solid;' >
    					<label for='txtn".$n."' style='width:50%;'>$des:</label>
    					<textarea  style='width: 45%;' id='txtn".$n."' name='txtn".$n."' readonly>".$registro['n'.$n]."</textarea>
   				</li>";
		$i=$i+1;
	}
}
print "			<li>
			</ul>
			
		</div>";
?>