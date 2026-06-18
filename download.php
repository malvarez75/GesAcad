<?php
$enlace = $_REQUEST['c'].$_REQUEST['a']; 
header ("Content-Disposition: attachment; filename=".$_REQUEST['a']." "); 
header ("Content-Type: application/octet-stream");
header ("Content-Length: ".filesize($enlace));
readfile($enlace);
?>