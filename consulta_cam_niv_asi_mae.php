<?php

$seccion=$_POST["seccion"];


require ("class/class.php");

$obj_bd4 = new data();
$obj_bd4->bd_base_gen();

$listado_niveles = array();

switch ($seccion) {
	case '0':
		$sql_niv = "Select * from m27t where val<=0 order by val";
		break;
	case '1':
		$sql_niv = "Select * from m27t where val<=5 order by val";
		break;
	case '2':
		$sql_niv = "Select * from m27t where (val>=1) and (val<=5) order by val";
		break;
	case '3':
		$sql_niv = "Select * from m27t where (val>=6) and (val<=11) order by val";
		break;
	case '4':
		$sql_niv = "Select * from m27t where (val>=1) and (val<=11) order by val";
		break;
	case '5':
		$sql_niv = "Select * from m27t where val<=11 order by val";
		break;
	case '6':
		$sql_niv = "Select * from m27t where val<=2 order by val";
		break;
	case '7':
		$sql_niv = "Select * from m27t where (val>=3) and (val<=5) order by val";
		break;
	case '8':
		$sql_niv = "Select * from m27t where (val>=6) and (val<=8) order by val";
		break;
	case '9':
		$sql_niv = "Select * from m27t where (val>=9) and (val<=11) order by val";
		break;
}
$obj_bd4->bd_consultar($sql_niv,"no");
if($obj_bd4->numregistros>0){
	$i_niv=0;
	while ($i_niv<$obj_bd4->numregistros) {
		$reg_niv = $obj_bd4->bd_extraer();
		$listado_niveles[$i_niv]['valor']=$reg_niv['val'];
		$listado_niveles[$i_niv]['descripcion']=$reg_niv['des'];
		$i_niv++;
	}

}

echo json_encode($listado_niveles);
?>