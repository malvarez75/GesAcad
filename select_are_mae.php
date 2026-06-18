<?php
// Array que vincula los IDs de los selects declarados en el HTML con el nombre de la tabla donde se encuentra su contenido

$listadoSelects=array("cboareas"=>"m04t","cbomaestros"=>"m02t");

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

if(validaSelect($selectDestino) && validaOpcion($opcionSeleccionada))
{
	$tabla=$listadoSelects[$selectDestino];
	require ("class/class.php");
	$obj_bd = new data();	
	$obj_bd->bd_consultar("SELECT m02t.ced_pro, m02t.nom_pro, m02t.ape_pro FROM (v01t INNER JOIN m02t ON v01t.ced_pro=m02t.ced_pro) INNER JOIN m05t ON cod_asi=m05t.cod  WHERE (m05t.cod_are='$opcionSeleccionada') and (est='1') GROUP BY m02t.ced_pro, m02t.nom_pro, m02t.ape_pro");
	print "<label for='".$selectDestino."'>Maestro:</label>";
	if ($obj_bd->numregistros > 0)
	{
		print "<select name='".$selectDestino."' id='".$selectDestino."' onChange='cargaGrupos(this.id,&quot;$opcionSeleccionada&quot;)'>";
		print "<option value='0'>Seleccione un maestro...</option>";
		$i=1;
		while ($i<=$obj_bd->numregistros)
		{
			$registro = $obj_bd->bd_extraer();
			$ced_pro=$registro[0];
			$nom_pro=$registro[1];
			$ape_pro=$registro[2];
			print "<option value='$ced_pro'>$nom_pro $ape_pro</option>";
			$i=$i+1;
		}
		print "</select>";
	}
	else
	{
		print "<select disabled='disabled' name='".$selectDestino."' id='".$selectDestino."'>";
		print "<option value='0'>No hay Maestros en esta Área </option>";
		print "</select>";
	}
	
}
?>