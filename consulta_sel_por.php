<?php
@session_start();
$cat=$_GET["cat"];
$niv=$_GET["niv"];

$texto="";

$_SESSION['men_adm']='1';

$_SESSION['categoria']=$cat;
switch ($cat) {
	case 'Administrador':
		$_SESSION['tip']='0';
		$_SESSION['jef_dep']='0';
		$_SESSION['coo']='0';
		$_SESSION['sec']='2';
		break;
	case 'maestros':
		switch ($niv) {
			case 'ca':
				$_SESSION['tip']='0';
				$_SESSION['jef_dep']='0';
				$_SESSION['coo']='1';
				$_SESSION['sec']='2';
				$_SESSION['cargo']="Coordinador Académico";
				break;
			case 'cc':
				$_SESSION['tip']='1';
				$_SESSION['jef_dep']='0';
				$_SESSION['coo']='0';
				$_SESSION['sec']='2';
				$_SESSION['cargo']="Coordinador de Sección";
				break;
			case 'mc':
				$_SESSION['tip']='0';
				$_SESSION['jef_dep']='0';
				$_SESSION['coo']='0';
				$_SESSION['sec']='2';
				$_SESSION['cargo']="Maestro";
				break;
			case 'dh':
				$_SESSION['tip']='2';
				$_SESSION['jef_dep']='0';
				$_SESSION['coo']='0';
				$_SESSION['sec']='2';
				$_SESSION['cargo']="Desarrollo Humano";
				break;
		}
		break;
	case 'empleados':
		switch ($niv) {
			case 'se':
				$_SESSION['tip']='0';
				$_SESSION['jef_dep']='0';
				$_SESSION['coo']='0';
				$_SESSION['sec']='0';
				$_SESSION['cargo']="Secretaría Académica";
				break;
			case 're':
				$_SESSION['tip']='1';
				$_SESSION['jef_dep']='0';
				$_SESSION['coo']='0';
				$_SESSION['sec']='0';
				$_SESSION['cargo']="Recepción";
				break;
			case 'po':
				$_SESSION['tip']='2';
				$_SESSION['jef_dep']='0';
				$_SESSION['coo']='0';
				$_SESSION['sec']='0';
				$_SESSION['cargo']="Portería";
				break;
			case 'en':
				$_SESSION['tip']='5';
				$_SESSION['jef_dep']='0';
				$_SESSION['coo']='0';
				$_SESSION['sec']='0';
				$_SESSION['cargo']="Enfermería";
				break;
			case 'ad':
				$_SESSION['tip']='6';
				$_SESSION['jef_dep']='0';
				$_SESSION['coo']='0';
				$_SESSION['sec']='0';
				$_SESSION['cargo']="Personal Administrativo";
				break;
		}
		break;
	case 'familia':
		$_SESSION['tip']='3';
		$_SESSION['jef_dep']='0';
		$_SESSION['coo']='0';
		$_SESSION['sec']='0';
		break;
}
$texto=$_SESSION['categoria'].";".$_SESSION['tip'].";".$_SESSION['jef_dep'].";".$_SESSION['coo'].";".$_SESSION['sec'].";";
print $texto;
?>