<?php
@session_start();
$ced_mae=$_SESSION['ced_pro'];

$id_res=$_POST['id'];
$raz=$_POST['raz'];

require ("class/class.php");
$obj_fun= new functions();
$obj_sou= new sources();

$eli_act="";

$obj_bd = new data ();
$obj_bd1 = new data ();
$obj_bd2 = new data ();
$obj_bd2->bd_base_gen();

$obj_bd->bd_consultar("SELECT * FROM v43t where id='$id_res'","no");				
if ($obj_bd->numregistros > 0){
	$registro = $obj_bd->bd_extraer();
	$fec_res = $registro["fec_res"];
	$ced_sol = $registro["ced_sol"];
	$id_item = $registro["id_item"];
	$hor_ini_res = date("h:i a",strtotime($registro["hor_ini_res"]));
	$hor_fin_res = date("h:i a",strtotime($registro["hor_fin_res"]));

	$des="";
	$obj_bd2->bd_consultar("SELECT * FROM m43t WHERE (id='$id_item')","no");
	if($obj_bd2->numregistros>0){
		$registro2 = $obj_bd2->bd_extraer();
		$des=utf8_decode($registro2['des']);
	}

	$cor_pro="";
	$obj_bd1->bd_consultar("SELECT * FROM m02t WHERE (ced_pro='$ced_sol')","no");
	if($obj_bd1->numregistros>0){
		$registro1 = $obj_bd1->bd_extraer();
		$ape_pro=utf8_decode($registro1['ape_pro']);
		$nom_pro=utf8_decode($registro1['nom_pro']);
		$nom_sol = $nom_pro." ".$ape_pro;
		$cor_pro=$registro1['cor_pro'];	
	}else{
		$obj_bd1->bd_consultar("SELECT * FROM m09t WHERE (ced_pro='$ced_sol')","no");
		if($obj_bd1->numregistros>0){
			$registro1 = $obj_bd1->bd_extraer();
			$ape_pro=utf8_decode($registro1['ape_pro']);
			$nom_pro=utf8_decode($registro1['nom_pro']);
			$nom_sol = $nom_pro." ".$ape_pro;
			$cor_pro=$registro1['cor_pro'];
		}
	}

	$tabla_mensaje = "<table border='1'>";
	$col_tr="#ffbfbf";
	$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
	$tabla_mensaje .= "		<td colspan='4'>";
	$tabla_mensaje .= "<font size='+2' color='#9d0000'>CANCELACIÓN DE RESERVA</font>";
	$tabla_mensaje .= "		</td>";
	$tabla_mensaje .= "</tr>";
	$tabla_mensaje .= "<tr>";
	$tabla_mensaje .= "		<td>";
	$tabla_mensaje .= "FECHA:";
	$tabla_mensaje .= "		</td>";
	$tabla_mensaje .= "		<td>";
	$tabla_mensaje .= $fec_res;
	$tabla_mensaje .= "		</td>";
	$tabla_mensaje .= "		<td>";
	$tabla_mensaje .= "ITEM RESERVADO:";
	$tabla_mensaje .= "		</td>";
	$tabla_mensaje .= "		<td>";
	$tabla_mensaje .= $des;
	$tabla_mensaje .= "		</td>";
	$tabla_mensaje .= "</tr>";
	$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
	$tabla_mensaje .= "		<td>";
	$tabla_mensaje .= "MOTIVO DE CANCELACIÓN:";
	$tabla_mensaje .= "		</td>";
	$tabla_mensaje .= "		<td colspan='3'>";
	$tabla_mensaje .= $raz;
	$tabla_mensaje .= "		</td>";	
	$tabla_mensaje .= "</tr>";
	$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
	$tabla_mensaje .= "		<td colspan='4'>";
	$tabla_mensaje .= "RESERVA CANCELADA";
	$tabla_mensaje .= "		</td>";
	$tabla_mensaje .= "</tr>";
	$tabla_mensaje .= "<tr bgcolor='$col_tr'>";
	$tabla_mensaje .= "		<td colspan='2'>";
	$tabla_mensaje .= "DESDE";
	$tabla_mensaje .= "		</td>";
	$tabla_mensaje .= "		<td colspan='2'>";
	$tabla_mensaje .= "HASTA";
	$tabla_mensaje .= "		</td>";
	$tabla_mensaje .= "</tr>";
	$tabla_mensaje .= "<tr>";
	$tabla_mensaje .= "		<td colspan='2'>";
	$tabla_mensaje .= $hor_ini_res;
	$tabla_mensaje .= "		</td>";
	$tabla_mensaje .= "		<td colspan='2'>";
	$tabla_mensaje .= $hor_fin_res;
	$tabla_mensaje .= "		</td>";
	$tabla_mensaje .= "</tr>";
	$tabla_mensaje .= "</table>";

	if($cor_pro!=""){
		$mensaje = "<img alt='{$obj_sou->title}' src='".$obj_sou->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$obj_sou->logo_width}' height='{$obj_sou->logo_height}' /><br><br>";
		
		$mensaje .= $tabla_mensaje;
		$mensaje .= $obj_sou->confidencial;
		$asunto = 'Cancelación de Reserva';

		$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje);				
	}
	$eli_act="1";
}

date_default_timezone_set("America/Bogota");
$hor=date('H:i', time());
$fec=date('Y-m-d', time());

$sql = "INSERT INTO v43t_eli SELECT * FROM v43t WHERE id='$id_res'";
$obj_bd->bd_consultar($sql,"no");

$condicion = "id='$id_res'";
$valores = "usu_eli='".$_SESSION['ced_pro']."', fec_eli='".$fec."', hor_eli='".$hor."'";
$obj_bd->bd_modificar_cond('v43t_eli',$valores,$condicion,"no");

$condicion="(id='$id_res')";
$obj_bd->bd_eliminar_cond('v43t',$condicion,"no");
$eli_act=$id_cal;		

$Informacion=array("eli_act"=>$eli_act);
echo json_encode($Informacion);
?>