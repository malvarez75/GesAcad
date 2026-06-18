<?php
$tip = "";

require ("class/class.php");

$fec_nac = $_POST['fec_nac'];
$gra = $_POST['gra'];
$ape_est = $_POST['ape_est'];
$nom_est = $_POST['nom_est'];


$obj_fun= new functions();
$obj_sou= new sources();

date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());
$ano_act=date('Y', time());
$hor=date('H:i', time());

$fec_ref = date('Y-m-d',strtotime($_SESSION['ano_ins'].'-'.$_SESSION['fec_ref_eda_ins'].'-'.$obj_fun->ultimo_dia($_SESSION['fec_ref_eda_ins'],$_SESSION['ano_ins'])));

$edad = $obj_fun->tiempo_transcurrido($fec_nac,$fec_ref,"NA");

/*$date1 = new DateTime($fec_ref);
$date2 = new DateTime($fec_nac);
$diff = $date1->diff($date2);

$log="[$fec, $hor] fec_ref : $fec_ref, fec_nac : $fec_nac \n\n";
file_put_contents('log_consulta_edad',$log,FILE_APPEND);

$log="[$fec, $hor] edad : ".$edad." \n\n";
file_put_contents('log_consulta_edad',$log,FILE_APPEND);*/

$Informacion="";

$obj_bd = new data();
$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano_act);

$sql="SELECT * from m01t_eda_ins where niv='$gra'";
/*$log="[$fec, $hor] sql : $sql \n\n";
file_put_contents('log_consulta_edad',$log,FILE_APPEND);*/
$obj_bd->bd_consultar($sql,"no");

/*$log =" BD : ".$obj_bd->bdatos.", SQL : ".$obj_bd->sql_consulta."\n\n";
file_put_contents('log_consulta_edad',$log,FILE_APPEND);

$log="[$fec, $hor] numregistros : ".$obj_bd->numregistros." \n\n";
file_put_contents('log_consulta_edad',$log,FILE_APPEND);*/

if ($obj_bd->numregistros > 0)
{
	$registro = $obj_bd->bd_extraer();
	$eda_min=$registro['eda_min'];
	$eda_max=$registro['eda_max'];

	if($eda_min!=0){
		if($edad<$eda_min){
			$Informacion="La edad mínima para aspirar a este grado es de ".$eda_min." años";
		}
	}
	if($eda_max!=0){
		if($edad>$eda_max){
			$Informacion="La edad máxima para aspirar a este grado es de ".$eda_max." años";
		}
	}		
}

if($Informacion!=''){
	if($_SESSION['not_eda_ins']=='1'){
		//enviar correo si está chuleado

		$obj_bd3 = new data ();
		$obj_bd3->bd_base_gen();
		$obj_bd3->bd_consultar("SELECT niv, des, val FROM m27t where val='$gra'");
		if ($obj_bd3->numregistros > 0){
			$registro3 = $obj_bd3->bd_extraer();
			$grado = $registro3['des'];
		}
		$cor_rec='';
		$obj_bd->bd_consultar("SELECT cor_pro FROM m02t where (org_adm='1')","no");
		if ($obj_bd->numregistros > 0){
			$i=0;
			while ($i<$obj_bd->numregistros){
				$registro2 = $obj_bd->bd_extraer();
				if($cor_rec!=''){
					$cor_rec .= ',';	
				}
				$cor_rec .= $registro2['cor_pro'];

				$i++;
			}
		}
		$obj_bd->bd_consultar("SELECT cor_pro FROM m09t where (org_adm='1') or (tip='0')","no");
		if ($obj_bd->numregistros > 0){
			$i=0;
			while ($i<$obj_bd->numregistros){
				$registro2 = $obj_bd->bd_extraer();
				if($cor_rec!=''){
					$cor_rec .= ',';	
				}
				$cor_rec .= $registro2['cor_pro'];

				$i++;
			}
		}

		$mensaje = "<img alt='{$obj_sou->title}' src='".$obj_sou->web_pag."/img/logos_".$_SESSION['ie']."/identidad.png'  width='{$obj_sou->logo_width}' height='{$obj_sou->logo_height}' /><br><br>";
		$mensaje .= "Cordial saludo,<br><br>";
		$mensaje .= "El estudiante <B>$ape_est $nom_est</B> ha recibido un aviso por no cumplir con la edad requerida para realizar la inscripción.<br><br>";
		$mensaje .= "Grado:  <B>$grado</B><br><br>";
		$mensaje .= "Fecha de Nacimiento:  <B>$fec_nac</B><br><br>";
		$mensaje .= "Edad:  <B>$edad</B><br><br>";
		$mensaje .= $obj_sou->confidencial;
		$asunto = 'Aviso de Restriccion de edad en Inscripcion para '.$grado;
		if($cor_rec!=''){
			
			$enviado=$obj_fun->enviar_email($cor_rec,$asunto,$mensaje);
		}

	}
}

echo json_encode($Informacion);
?>