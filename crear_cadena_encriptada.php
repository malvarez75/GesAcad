<?php
@session_start();
/**/

require("class/class.php");
$obj_fun = new functions();

@session_start();
if(isset($_REQUEST['c'])){
	$cadena=$obj_fun->encrypt($_REQUEST['c']);
}
print $cadena;
@session_unset();
@session_destroy();
?>