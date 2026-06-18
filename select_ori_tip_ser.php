<?php
require ("class/class.php");
@session_start();

$selectDestino=$_GET["select"]; 
$opcionSeleccionada=$_GET["opcion"];
$num=$_GET["num"];

print "<label for='cboori_".$num."' style = 'width:30%; text-align:right;'>Nombre:</label>";

if($opcionSeleccionada==''){
	print "<select name='".$selectDestino."' id='".$selectDestino."'  title='".$selectDestino."' style = 'width:65%;'>";
	print "<option value=''>...</option>";
}else{
	if($opcionSeleccionada=='Administrativo'){
		$tabla = "m09t";
	}else{
		$tabla = "m02t";
	}

	$sql="SELECT ced_pro, nom_pro, ape_pro from $tabla ORDER BY nom_pro, ape_pro";

	$obj_bd = new data();
	$obj_bd->bd_consultar($sql);
	
	if ($obj_bd->numregistros > 0){
		print "<select name='".$selectDestino."' id='".$selectDestino."'  title='".$selectDestino."' style = 'width:65%;'>";
		print "		<option value=''>Seleccione un orientador...</option>";
		
		$i=1;
		while ($i<=$obj_bd->numregistros)
		{
			$registro = $obj_bd->bd_extraer();
			$ced = $registro[0];
			$nom = ($registro[1]).' '.($registro[2]);

			print "<option value='$ced'>$nom</option>";
			$i=$i+1;
		}
	}
	else
	{
		print "<select disabled='disabled' name='".$selectDestino."' id='".$selectDestino."'  title='".$selectDestino."'>";
		print "<option value=''>...</option>";
	}
}
print "</select>";

?>