<?php

$selectDestino=$_GET["select"];
$opcionSeleccionada=$_GET["opcion"];
$requerido=$_GET["requerido"];

require ("class/class.php");
$obj_bd = new data();	
$obj_bd->bd_base_gen();
$obj_bd->bd_consultar("SELECT m24t.cod, m24t.des FROM (m24t INNER JOIN m23t ON m24t.cod_dep=m23t.cod) WHERE (m23t.cod='$opcionSeleccionada') ORDER BY m24t.des");
print "<label for='".$selectDestino."'></label>";
if ($obj_bd->numregistros > 0)
{
	print "<select name='".$selectDestino."' id='".$selectDestino."' ".$requerido.">";
	print "<option value=''>Seleccione una ciudad...</option>";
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
	print "<select disabled='disabled' name='".$selectDestino."' id='".$selectDestino."'>";
	print "<option value=''>No hay ciudades</option>";
	print "</select>";
}

?>