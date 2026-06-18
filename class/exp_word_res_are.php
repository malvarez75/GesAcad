<?php
@session_start();
require('../class_'.$_SESSION['ie'].'/sources.php');
require('../class/functions.php');
require('../class/data.php');
$ano=$_SESSION['ano_lec'];
$ced =$_SESSION['ced_pro'];
$jef_dep=$_SESSION['jef_dep'];
$coo=$_SESSION['coo'];
$obj_sou= new sources();
$per_act=$obj_sou->buscar_periodo();
if($_REQUEST["cp"]){
	$var_cp=explode(";",$_REQUEST["cp"]);
	$per=$var_cp[0];
	$gru=$var_cp[1];
}
$mat_gru=explode("-",$gru);
$nivel=$mat_gru[0];

$val_niv="";
$obj_bd = new data ();
$obj_bd->bd_base_gen();
$obj_bd->bd_consultar("SELECT * FROM m27t WHERE (niv='$nivel')");
if ($obj_bd->numregistros > 0){
	$registro = $obj_bd->bd_extraer();
	$val_niv=$registro['val'];
}

$cp=$gru.";".$per.";";

$obj_fun= new functions();
$pag2=$obj_fun->encrypt($portal.'_valoraciones');

date_default_timezone_set("America/Bogota");
$hor=date('h:i', time());
$fec=date('Y-m-d', time());

$rea_cie="";
$obj_bd3 = new data ();
$obj_bd3->bd_consultar("SELECT * FROM m08t WHERE (per='$per') and (gru='$gru')");
if ($obj_bd3->numregistros > 0){
	$registro3 = $obj_bd3->bd_extraer();
	$rea_cie=$registro3['rea_cie_are'];
}else{
	$rea_cie="0";
}
if(!is_numeric($nivel)){
	$rea_cie="1";
}
if($rea_cie=="1"){
	if($_SESSION['prom_are']=='0'){
		$tip_rep="Áreas Reprobadas";
	}else{
		$tip_rep="Asignaturas Reprobadas";
	}
	header("Content-type: application/vnd.ms-word");  
	header("Content-Disposition: attachment;Filename=Resumen_reprobado_".$gru."_".$per."_".$ano.".doc");  
	header("Pragma: no-cache");  
	header("Expires: 0");
	$texto="
	
	<div id='encabezado'><h2>Resumen de $tip_rep $per ° período de $ano</h2></div>
	<div id='formulario'>
		<ul>		
			<li>
				<label for='txtgru2'>Grupo</label>
				<input type='text' id='txtgru2' value='$gru' name='txtgru2' required disabled='disabled'/>
			</li>
		</ul>
	
		<div id='tabla'>";
	$obj_fun= new functions();
	
	$obj_bd = new data();
	$obj_bd2 = new data ();

	$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est, gen from m10t where (gru='$gru') and (can='') and (mat='1') order by ape_est, nom_est");
	if ($obj_bd->numregistros > 0)
	{
		$mat_not="";
		$mat_por="";
		$texto.="
		<table border='1'>
		  <thead>
			<tr style='width:95%;'>
			  	<th class='table-header' style='width:5%;'>N°</th>
				<th class='table-header' style='width:10%;'>Código</th>
				<th class='table-header' style='width:20%;'>Nombre</th>";
		$texto.="<th class='table-header' style='width:30%;'>$tip_rep</th>";
		$texto.="<th class='table-header' style='width:15%;'>Situación (convención)</th>";
		$texto.="<th class='table-header' style='width:15%;'>Estrategias</th>";
		$texto.="
			</tr>
		  </thead>
		  <tbody>";
	 	$i=1;
	 	$l=1;
		while($i<=$obj_bd->numregistros)
		{
			$acu=0;
			$cad_not="";
			$cad_por="";
			$cad_id="";
			$registro=$obj_bd->bd_extraer();
			if($registro["gen"]=="M"){
				$letra="o";		  
			}else{
				$letra="a";
			}
			
			$mat_are_rep=array();

			if($_SESSION['prom_are']=='0'){
				$obj_bd2->bd_consultar("SELECT v17t_".$per.".cod_are, val_not, m04t.pro, m04t.fun_pro, m04t.gra_min, m04t.gra_max, m04t.des FROM (v17t_".$per." INNER JOIN m04t ON v17t_".$per.".cod_are=m04t.cod) WHERE (cod_est='$registro[0]') order by m04t.cod");
			}else{
				$obj_bd2->bd_consultar("SELECT v16t_".$per.".cod_asi, val_not, m04t.pro, m04t.fun_pro, m04t.gra_min, m04t.gra_max, m05t.des FROM ((v16t_".$per." INNER JOIN m05t ON v16t_".$per.".cod_asi=m05t.cod) INNER JOIN m04t ON m05t.cod_are=m04t.cod) WHERE (cod_est='$registro[0]') order by m05t.cod");
			}
			if ($obj_bd2->numregistros > 0){
				$j=1;
				$num_are=0;
				$num_are_fun=0;
				$num_are_fun_rep=0;
				while($j<=$obj_bd2->numregistros)
				{
					$registro2=$obj_bd2->bd_extraer();
					$cod_are=$registro2[0];
					$val_not=$registro2[1];
					$prom=$registro2[2];
					$fun_pro=$registro2[3];
					$gra_min=$registro2[4];
					$gra_max=$registro2[5];
					$des=$registro2[6];
					if($fun_pro=="1"){
						$num_are_fun++;
					}
					if($val_not<=$_SESSION['des_baj']){
						$mat_are_rep[]=$des;
					}
					$j++;
				}
				
				$fra="";
				for($j=0;$j<(count($mat_are_rep)-1);$j++){
					$fra.=$mat_are_rep[$j].", ";
				}
				if($fra!=""){
					$rec="1";
					//$fra="Debes recuperar ".$fra;
					$fra=substr($fra,0,strlen($fra)-2);
					$pri_let=strtoupper(substr($mat_are_rep[count($mat_are_rep)-1],0,1));
					switch ($pri_let) {
						case 'I':
							$fra.=" e ";
							break;
						default:
							$fra.=" y ";
							break;
					}

				}else{
					$rec="1";
					//$fra="Debes recuperar ";
				}
				$fra.=$mat_are_rep[count($mat_are_rep)-1].".";
							
			}
			if($mat_are_rep!=""){
				$texto.="
				<tr class='table-row' style='width:95%;'>
					<td style='width:5%;'>{$l}</td>
		  			<td style='width:10%;'>{$registro[0]}</td>
		  			<td style='width:20%;'>{$registro[1]} {$registro[2]}</td>
		  			<td style='width:30%;'>$fra</td>
		  			<td style='width:15%;'></td>
		  			<td style='width:15%;'></td>";
		$texto.="</tr>";
				$l++;
			}
			$i++;	
		}

$texto.="</tbody>
		</table>
		</div>
		";
	}
$texto.="</div>";

}else{
	$texto.="<div id='encabezado'><h2>Debe Solicitar el Condensado de Áreas de este grupo</h2></div>";
}
echo $texto;
?>