<?php
$listadoSelects=array("cbocat_bus"=>"cbocat_bus","cbobus"=>"cbobus");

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
	require ("class/class.php");
	print "<select style='width:100%;' name='".$selectDestino."' id='".$selectDestino."'>";
	switch ($opcionSeleccionada){
		case 0:
			$enc_tit= array('Código','Apellidos','Nombres','Grupo');
			$cam_enc= array('m10t.cod_est','m10t.ape_est','m10t.nom_est','m10t.gru');
			break;
		case 1:
			$enc_tit= array('Cédula','Primer Nombre','Segundo Nombre','Primer Apellido','Segundo Apellido','Celular','Empresa','Profesión');
			$cam_enc= array('m12t.ced','m12t.nom','m12t.nom2','m12t.ape1','m12t.ape2','m12t.cel','m12t.emp','m12t.pro');
			break;
		case 2:
			
			$enc_tit= array('Cédula','Primer Nombre','Segundo Nombre','Primer Apellido','Segundo Apellido','Celular','Empresa','Profesión');
			$cam_enc= array('m13t.ced','m13t.nom','m13t.nom2','m13t.ape1','m13t.ape2','m13t.cel','m13t.emp','m13t.pro');
			break;
		case 3:
			$enc_tit= array('Cédula','Primer Nombre','Segundo Nombre','Primer Apellido','Segundo Apellido','Celular');
			$cam_enc= array('m11t.ced','m11t.nom1','m11t.nom2','m11t.ape1','m11t.ape2','m11t.cel');
			break;
		case 4:
			$enc_tit= array('EPS','Grupo Sanguíneo');
			$cam_enc= array('m15t.eps','m15t.gru_san');
			break;
	}	
	for($i=0;$i<count($enc_tit);$i++){
		print "<option value='{$cam_enc[$i]}'>{$enc_tit[$i]}</option>";
	}
			
	print "</select>";	
}
?>