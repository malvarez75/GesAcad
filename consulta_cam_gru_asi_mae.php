<?php

$seccion=$_POST["seccion"];
$nivel=$_POST["nivel"];


require ("class/class.php");

$obj_bd4 = new data();

$listado_grupos = array();

switch ($nivel) {
	case '-99':
		switch ($seccion) {
			case '0':
				$sql_gru = "Select * from m03t where niv<=0 order by CAST(niv AS SIGNED), gru";
				break;
			case '1':
				$sql_gru = "Select * from m03t where niv<=5 order by CAST(niv AS SIGNED), gru";
				break;
			case '2':
				$sql_gru = "Select * from m03t where (niv>=1) and (niv<=5) order by CAST(niv AS SIGNED), gru";
				break;
			case '3':
				$sql_gru = "Select * from m03t where (niv>=6) and (niv<=11) order by CAST(niv AS SIGNED), gru";
				break;
			case '4':
				$sql_gru = "Select * from m03t where (niv>=1) and (niv<=11) order by CAST(niv AS SIGNED), gru";
				break;
			case '5':
				$sql_gru = "Select * from m03t where niv<=11 order by CAST(niv AS SIGNED), gru";
				break;
			case '6':
				$sql_gru = "Select * from m03t where niv<=2 order by CAST(niv AS SIGNED), gru";
				break;
			case '7':
				$sql_gru = "Select * from m03t where (niv>=3) and (niv<=5) order by CAST(niv AS SIGNED), gru";
				break;
			case '8':
				$sql_gru = "Select * from m03t where (niv>=6) and (niv<=8) order by CAST(niv AS SIGNED), gru";
				break;
			case '9':
				$sql_gru = "Select * from m03t where (niv>=9) and (niv<=11) order by CAST(niv AS SIGNED), gru";
				break;
		}
		break;
	default:
		$sql_gru = "Select * from m03t where niv='".$nivel."' order by CAST(niv AS SIGNED), gru";
		break;
	
}
$obj_bd4->bd_consultar($sql_gru,"no");
if($obj_bd4->numregistros>0){
	$i_gru=0;
	while ($i_gru<$obj_bd4->numregistros) {
		$reg_gru = $obj_bd4->bd_extraer();
		$listado_grupos[$i_gru]['gru']=$reg_gru['gru'];
		$i_gru++;
	}

}

echo json_encode($listado_grupos);
?>