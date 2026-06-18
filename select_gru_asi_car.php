<?php
// Array que vincula los IDs de los selects declarados en el HTML con el nombre de la tabla donde se encuentra su contenido
$listadoSelects=array("cbogrupos"=>"m03t","cboasignaturas"=>"m05t");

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

	$nivel=explode("-",$opcionSeleccionada);

	$obj_bd1 = new data();
	$obj_bd1->bd_base_gen();
	$obj_bd1->bd_consultar("SELECT * from m27t WHERE (niv='{$nivel[0]}')");
	if ($obj_bd1->numregistros > 0)
	{
		$registro1 = $obj_bd1->bd_extraer();
		$val=$registro1['val'];
		if($val>=0){
			$campo="n".$val;
		}else{
			$val=abs($val);
			$campo="n_".$val;
		}
	}

	$obj_bd = new data();
	$obj_bd->bd_consultar("SELECT cod, des, ".$campo." from m05t WHERE (".$campo."<>'0') order by des");
	print "<label for='cboasignaturas'>Asignatura:</label>";
	if ($obj_bd->numregistros > 0)
	{
		print "<select name='".$selectDestino."' id='".$selectDestino."' required>";
		print "<option value=''></option>";
		$i=1;
		while ($i<=$obj_bd->numregistros)
		{
			$registro = $obj_bd->bd_extraer();
			$cod = $registro['cod'];
			$des = $registro['des'];

			print "<option value='$cod'>$des</option>";
			$i=$i+1;
		}
	}
	else
	{
		print "<select disabled='disabled' name='".$selectDestino."' id='".$selectDestino."'>";
		print "<option value='0'>No hay asignaturas</option>";
	}
	print "</select>";
}
?>