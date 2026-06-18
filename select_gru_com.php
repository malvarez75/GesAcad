<?php
// Array que vincula los IDs de los selects declarados en el HTML con el nombre de la tabla donde se encuentra su contenido

$selectDestino=$_GET["select"]; 
$doc=$_GET["opcion2"];
$tipo=$_GET["tipo"];

require ("class/class.php");
$obj_bd = new data();
if($tipo=="TODOS"){
	$sql="SELECT niv, gru FROM m03t order by niv, gru";
}else{
	$sql="SELECT v01t.gru, m03t.niv FROM v01t INNER JOIN m03t ON v01t.gru=m03t.gru WHERE (v01t.ced_pro='$doc') and (est='1') GROUP BY v01t.gru, m03t.niv order by m03t.niv, v01t.gru";
}
$obj_bd->bd_consultar($sql);
print "<label for='cbogrupos'>Grupo:</label>";
if ($obj_bd->numregistros > 0)
{
	print "<select name='".$selectDestino."' id='".$selectDestino."'  onChange='cargaContenido(this.id,&quot;$doc&quot;)'>";
	print "<option value='0'>Seleccione un grupo...</option>";
	$i=1;
	while ($i<=$obj_bd->numregistros)
	{
		$registro = $obj_bd->bd_extraer();
		$gru=$registro["gru"];
		print "<option value='$gru'>$gru</option>";
		$i=$i+1;
	}
}
else
{
	print "<select disabled='disabled' name='".$selectDestino."' id='".$selectDestino."'>";
	print "<option value='0'>No hay grupos </option>";
}

print "</select>";

?>