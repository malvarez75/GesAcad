<?php
@session_start();
$nom_usu = $_SESSION['nom_usu'];
$cedula = $_SESSION['ced_pro'];

require('../../class_'.$_SESSION['ie'].'/sources.php');
require('../../class/functions.php');
require('../../class/data.php');

$obj_sou= new sources();
$obj_fun= new functions();



date_default_timezone_set("America/Bogota");
$hor_mov=date('H:i', time());
$fec_mov=date('Y-m-d', time());
$fec_env=date('Y-m-d H:i', time());

$msg_error="";
$fec = $_REQUEST['fec'];
$per_act = $obj_sou->buscar_periodo($fec);

$obj_bd = new data();
$obj_bd->bd_consultar ("SELECT m10t.ape_est, m10t.nom_est, m10t.gru, v07t_".$per_act.".adj FROM (m10t INNER JOIN v07t_".$per_act." ON m10t.cod_est=v07t_".$per_act.".cod_est) where (v07t_".$per_act.".fec='$fec') and (v07t_".$per_act.".hor='0') and (v07t_".$per_act.".tar='1') and (v07t_".$per_act.".env_cor='1') ORDER BY CAST(m10t.niv AS SIGNED), gru, ape_est, nom_est","No");

$texto_html = "";
if ($obj_bd->numregistros>0){
	$i=0;
	$fondo=false;
	while($i<$obj_bd->numregistros){
		$registro1= $obj_bd->bd_extraer();
		$nom_est = $registro1['nom_est'];
		$ape_est = $registro1['ape_est'];
		$gru = $registro1['gru'];
		$adj = $registro1['adj'];

		$texto_html.="
			<li>
				<div ";if(!$fondo){$texto_html.="id='fila'";}else{$texto_html.="id='fila1'";}$texto_html.=">
					<div id='col0' style='width:15%'>$gru</div>
					<div id='col1' style='width:50%'>$ape_est $nom_est</div>
					<div id='col2' style='width:30%'>$adj</div>
				</div>
			</li>";
		$fondo=!$fondo;
		$i++;
	}
}


$Informacion=array("msg_error"=>$msg_error,"html"=>$texto_html);
echo json_encode($Informacion);
?>