<?php

$selectDestino=$_GET["select"];
$opcionSeleccionada=$_GET["opcion"];

require ("class/class.php");

print "<label for='".$selectDestino."'>Nivel:</label>";
print "<select name='".$selectDestino."' id='".$selectDestino."' required>";

switch ($opcionSeleccionada) {
	case 'Administrador':
		print "<option value='Administrador'>Administrador</option>";
		break;
	case 'maestros':
		print "<option value=''>Seleccione un nivel...</option>";
		print "<option value='ca'>Coordinador Academico</option>";
		print "<option value='cc'>Coordinador de Convivencia</option>";
		print "<option value='mc'>Maestro</option>";
		print "<option value='dh'>Desarrollo Humano</option>";
		break;
	case 'empleados':
		print "<option value=''>Seleccione un nivel...</option>";
		print "<option value='se'>Secretar&iacute;a Acad&eacute;mica</option>";
		print "<option value='re'>Recepci&oacute;n</option>";
		print "<option value='po'>Porter&iacute;a</option>";
		print "<option value='en'>Enfermería</option>";
		print "<option value='ad'>Administrativos</option>";
		break;
	case 'familia':
		print "<option value='familia'>Familia</option>";
		break;
}
print "</select>";

?>