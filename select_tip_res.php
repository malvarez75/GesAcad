<?php
// Array que vincula los IDs de los selects declarados en el HTML con el nombre de la tabla donde se encuentra su contenido
$listadoSelects=array("cbotip_res"=>"m03t","cboced_res"=>"m05t");

function validaSelect($selectDestino)
{
	// Se valida que el select enviado via GET exista
	global $listadoSelects;
	if(isset($listadoSelects[$selectDestino])) return true;
	else return false;
}

function validaOpcion($opcionSeleccionada)
{
	// Se valida que la opcion seleccionada por el usuario en el select tenga un valor numerico
	if(is_numeric($opcionSeleccionada)) return true;
	else return true;
}

$selectDestino=$_GET["select"]; $opcionSeleccionada=$_GET["opcion"];

if(validaSelect($selectDestino) && validaOpcion($opcionSeleccionada))
{
	require ("class/class.php");

	$obj_bd = new data();
	if($opcionSeleccionada=="0"){
		$obj_bd->bd_consultar("SELECT ced_pro, ape_pro, nom_pro FROM m09t order by ape_pro, nom_pro");
	}else{
		$obj_bd->bd_consultar("SELECT ced_pro, ape_pro, nom_pro FROM m02t order by ape_pro, nom_pro");
	}
	print "<label for='cboced_res'>Nombre del Responsable:</label>";
	if ($obj_bd->numregistros > 0)
	{
		print "<select name='".$selectDestino."' id='".$selectDestino."' required>";
		print "<option value=''>Seleccione un responsable...</option>";
		$i=1;
		while ($i<=$obj_bd->numregistros)
		{
			$registro = $obj_bd->bd_extraer();
			$ced_pro=$registro["ced_pro"];
			$ape_pro=($registro["ape_pro"]);
			$nom_pro=($registro["nom_pro"]);
			$nom = $ape_pro." ".$nom_pro;
			print "<option value='$ced_pro'>$nom</option>";
			$i=$i+1;
		}
	}
	else
	{
		print "<select disabled='disabled' name='".$selectDestino."' id='".$selectDestino."'>";
		print "<option value=''>...</option>";
	}
	print "</select>";
}
?>