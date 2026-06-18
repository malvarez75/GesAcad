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

require ("class/class.php");
@session_start();
$ano=$_SESSION['ano_lec'];
$cedula=$_SESSION['ced_pro'];
$tip=$_SESSION['tip'];
$sec=$_SESSION['sec'];
$jef_dep=$_SESSION['jef_dep'];
$coo=$_SESSION['coo'];
$rec=$_SESSION['rec'];

$selectDestino=$_GET["select"]; 
$opcionSeleccionada=$_GET["opcion"];
$doc=$_GET["opcion2"];
$tipo=$_GET["tipo"];
if(($tipo=="1")||($coo=='1')||($rec=='1')){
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
}else{
	$sql="SELECT v01t.cod_asi, m05t.des FROM v01t INNER JOIN m05t ON v01t.cod_asi=m05t.cod WHERE (ced_pro='$doc') and (est='1') and (gru='$opcionSeleccionada') order by m05t.des";	
}
if(validaSelect($selectDestino) && validaOpcion($opcionSeleccionada))
{
	$tabla=$listadoSelects[$selectDestino];
	
	$obj_bd = new data();
	$obj_bd->bd_consultar($sql);
	print "<label for='cboasignaturas'>Asignatura:</label>";
	if ($obj_bd->numregistros > 0)
	{
		print "<select name='".$selectDestino."' id='".$selectDestino."'>";
		if($coo=="1"){
	 		print "<option value='0'>Seleccione una asignatura...</option>
	 			   <option value='102'>Coordinación Académica</option>";
	 	}else{
		 	print "<option value='0'>Selecciona una asignatura...</option>";
		}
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
		print "<select disabled='disabled' name='".$selectDestino."' id='".$selectDestino."'>";
		print "<option value='0'>No hay asignaturas </option>";
	}

	print "</select>";
}
?>