<?php

$selectDestino1=$_GET["select1"];
$selectDestino2=$_GET["select2"];
$opcionSeleccionada=$_GET["opcion"];
$requerido=$_GET["requerido"];

require ("class/class.php");
$obj_bd = new data();	
$obj_bd->bd_base_gen();
$obj_bd->bd_consultar("SELECT cod, des FROM m23t order by des");
print "<label for='".$selectDestino."'></label>";
if ($obj_bd->numregistros > 0)
{
	print "<select name='".$selectDestino1."' id='".$selectDestino1."' onChange='cargaCiudades(&quot;$selectDestino1&quot;,&quot;$selectDestino2&quot;,&quot;$requerido&quot;)' ".$requerido.">";
	print "<option value=''>Seleccione un Departamento...</option>";
	$i=1;
	while ($i<=$obj_bd->numregistros)
	{
		$registro = $obj_bd->bd_extraer();
		$cod = $registro['cod'];
		$des = $registro['des'];

		print "<option value='$cod'>$des</option>";
		$i=$i+1;
	}
	print "</select>";
}
else
{
	print "<select disabled='disabled' name='".$selectDestino1."' id='".$selectDestino1."'>";
	print "<option value=''>No hay Departamentos</option>";
	print "</select>";
}

?>