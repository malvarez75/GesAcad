<?php
require ("class/class.php");
@session_start();
$ano=$_SESSION['ano_lec'];
$cedula=$_SESSION['ced_pro'];
$tip=$_SESSION['tip'];
$sec=$_SESSION['sec'];
$jef_dep=$_SESSION['jef_dep'];
$coo=$_SESSION['coo'];

$selectDestino=$_GET["select"]; 
$opcionSeleccionada=$_GET["opcion"];
$num=$_GET["num"];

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
$sql="SELECT cod, des, ".$campo." from m05t WHERE (".$campo."<>'0') order by des";

$obj_bd = new data();
$obj_bd->bd_consultar($sql);
print "<label for='cboasi_".$num."' style = 'width:30%; text-align:right;'>Asignatura:</label>";
if ($obj_bd->numregistros > 0)
{
	print "<select name='".$selectDestino."' id='".$selectDestino."'  title='".$selectDestino."' style = 'width:65%;'>";
	print "		<option value='-'>Selecciona una asignatura...</option>";
	
	$i=1;
	while ($i<=$obj_bd->numregistros)
	{
		$registro = $obj_bd->bd_extraer();
		$cod = $registro[0];
		$des = $registro[1];

		print "<option value='$cod'>$des</option>";
		$i=$i+1;
	}
}
else
{
	print "<select disabled='disabled' name='".$selectDestino."' id='".$selectDestino."'  title='".$selectDestino."'>";
	print "<option value='0'>...</option>";
}

print "</select>";

?>