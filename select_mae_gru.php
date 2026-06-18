<?php
// Array que vincula los IDs de los selects declarados en el HTML con el nombre de la tabla donde se encuentra su contenido

$listadoSelects=array("cbomaestros"=>"m02t","cbogrupos"=>"m03t");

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

$selectDestino=$_GET["select"];
$opcionSeleccionada=$_GET["opcion"];
$opcionSeleccionada2=$_GET["opcion2"];

if(validaSelect($selectDestino) && validaOpcion($opcionSeleccionada))
{
	$tabla=$listadoSelects[$selectDestino];
	require ("class/class.php");
	$obj_bd = new data();	
	$obj_bd->bd_consultar("SELECT v01t.gru FROM (((v01t INNER JOIN m05t ON v01t.cod_asi=m05t.cod) INNER JOIN m04t ON m05t.cod_are=m04t.cod) INNER JOIN m03t ON v01t.gru=m03t.gru) WHERE (v01t.ced_pro='$opcionSeleccionada') and (m04t.cod='$opcionSeleccionada2') and (est=1) ORDER BY m03t.niv, v01t.gru");
	print "<label for='".$selectDestino."'>Grupo:</label>";
	if ($obj_bd->numregistros > 0)
	{
		print "<select name='".$selectDestino."' id='".$selectDestino."' onChange='cargaContenido(this.id,&quot;$opcionSeleccionada&quot;)'>";
		print "<option value='0'>Seleccione un grupo...</option>";
		$i=1;
		while ($i<=$obj_bd->numregistros)
		{
			$registro = $obj_bd->bd_extraer();
			$gru = $registro['gru'];

			print "<option value='$gru'>$gru</option>";
			$i=$i+1;
		}
		print "</select>";
	}
	else
	{
		print "<select disabled='disabled' name='".$selectDestino."' id='".$selectDestino."'>";
		print "<option value='0'>No hay grupos </option>";
		print "</select>";
	}
	
}
?>