<?php
// Array que vincula los IDs de los selects declarados en el HTML con el nombre de la tabla donde se encuentra su contenido
require("class/class.php");
$obj_fun= new functions();

$listadoSelects=array("cbogrupos"=>"tblestudiantes","cboasignaturas"=>"tbljornadas");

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
$perSeleccionado=$obj_fun->encrypt($_GET["periodo"]);
$opcionSeleccionada_enc=$obj_fun->encrypt($_GET["opcion"]);

print "<label for='".$selectDestino."'>Actividad:</label>";

if(validaSelect($selectDestino) && validaOpcion($opcionSeleccionada))
{
	$tabla=$listadoSelects[$selectDestino];
	
	$obj_bd1 = new data();
	$obj_bd1->bd_consultar("SELECT * from tblestudiantes WHERE (cod_est='$opcionSeleccionada')");
	if ($obj_bd1->numregistros > 0)
	{
		$registro1 = $obj_bd1->bd_extraer();
		$niv = $registro1['niv'];

		if($niv<=2){
			$sec=2;
		}
		else
		{
			if($niv<=5){
				$sec=5;
			}
			else
			{
				if($niv<=8){
					$sec=8;
				}
				else
				{
					$sec=11;
				}
			}
		}
		$sec_enc =$obj_fun->encrypt($sec);
		$id_act='0';
		$obj_bd1 = new data();
		$obj_bd1->bd_base ('calasan2_notas_'.$obj_bd1->ano_act);
		$obj_bd1->bd_consultar("SELECT * from xf01md02 WHERE (cp0='$opcionSeleccionada_enc') and (cp5='$perSeleccionado')");
		if ($obj_bd1->numregistros > 0)
		{
			$registro1 = $obj_bd1->bd_extraer();
			$id_act = $registro1['cp4'];
		}			

		$obj_bd = new data();
		$obj_bd->bd_base ('calasan2_notas_'.$obj_bd->ano_act);
		$obj_bd->bd_consultar("SELECT * from xf01md01 WHERE (cp5='$sec_enc') and (cp3='$perSeleccionado')");
		if ($obj_bd->numregistros > 0)
		{
			print "<select name='".$selectDestino."' id='".$selectDestino."'";if($id_act!='0'){print " disabled ";}print ">";
			print "<option value='0'>Selecciona una actividad...</option>";
			$i=1;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();
				$id = $obj_fun->encrypt($registro['id']);
				$nom_act = $obj_fun->decrypt($registro['cp0']);

				/*verifica si en la actividad no hay más de 40 estudiantes registrados*/
				$obj_bd2 = new data();
				$obj_bd2->bd_base ('calasan2_notas_'.$obj_bd2->ano_act);
				$obj_bd2->bd_consultar("SELECT * from xf01md02 WHERE (cp4='$id') and (cp5='$perSeleccionado')");
				if ($obj_bd2->numregistros>0)
				{
					if ($obj_bd2->numregistros < 40)
					{
						print "<option value='$id'";if($id_act==$id){print " selected ";}print ">$nom_act</option>";
					}
				}
				else
				{
					print "<option value='$id'>$nom_act</option>";
				}

				$i=$i+1;
			}
			print "</select>";
			date_default_timezone_set("America/Bogota");
			$fec_act=date('Y-m-d', time());
			$fec_cie_ins_jor_lud=date('Y-m-d', time());

			$obj_bd1 = new data();
			$obj_bd1->bd_consultar("SELECT * from parametros");
			if ($obj_bd1->numregistros > 0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$fec_cie_ins_jor_lud = $registro1['fec_cie_ins_jor_lud'];
			}

			if($fec_cie_ins_jor_lud>=$fec_act){
				if($id_act==0){print "<button type='button' class='bot_for' name = 'guardar' id = 'guardar' onclick='javascript:validar_guardar_actividad()'>Guardar</button>";}
				$obj_fun= new functions();
				$pag2=$obj_fun->encrypt('eliminar_actividad_estudiante');
				if($id_act!=0){print "<button type='button' class='bot_for' name = 'eliminar' id = 'eliminar' onclick='javascript:validar_eliminar_actividad(&quot;$pag2&quot;)'>Eliminar</button>";}
			}


		}
		else
		{
			print "<select disabled='disabled' name='".$selectDestino."' id='".$selectDestino."'>";
			print "<option value='0'>No hay actividades para su sección...</option>";
			print "</select>";
		}
	}
	else
	{
		print "<select disabled='disabled' name='".$selectDestino."' id='".$selectDestino."'>";
		print "<option value='0'>Verifique el Código...</option>";
		print "</select>";
	}
}
?>