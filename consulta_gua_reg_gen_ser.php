<?php
require ("class/class.php");

$coo_ser_soc = $_SESSION['coo_ser_soc'];
$usu = $_SESSION['ced_pro'];
$fec_cre = date("Y-m-d",time());				
$hor_cre = date("H:i:s",time());

$cod_act = $_POST["cod"];
$fec = $_POST["fecha"];
$num_hor = $_POST["horas"];
$obs = $_POST["observacion"];

$obj_bd = new data ();
$obj_bd->bd_base_gen();

$obj_bd1 = new data ();
$obj_bd1->bd_base_gen();

$obj_bd2 = new data ();
$obj_bd2->bd_base_gen();

$obj_bd3 = new data ();

$Informacion=array();
$Informacion["error"]="";

$sql="SELECT * FROM m63t where cod='".$cod_act."'";
$obj_bd->bd_consultar($sql,"no");
if ($obj_bd->numregistros >0){
	$Informacion["error"]="";
	$reg_c63t = $obj_bd->bd_extraer();
	$tot_hor = $reg_c63t['tot_hor'];
	$num_hor_dia = $reg_c63t['num_hor_dia'];

	if($coo_ser_soc!='1'){
		if($num_hor>$num_hor_dia){
			$Informacion["error"]="Sólo puede registrar un máximo de ".$num_hor_dia." horas por día";			
			goto salir;
		}
	}
	$sql = "SELECT * FROM m65t WHERE cod_act='$cod_act'";
	$obj_bd->bd_consultar($sql,"no");
	if ($obj_bd->numregistros >0){
		$i=0;
		while ($i<$obj_bd->numregistros) {
			$reg_m65t = $obj_bd->bd_extraer();
			$cod_est = $reg_m65t['cod_est'];

			$hor_acu_est = 0;
			$sql = "SELECT * FROM m66t WHERE (cod_est='$cod_est')";
			$obj_bd1->bd_consultar($sql,"no");
			if ($obj_bd1->numregistros >0){
				$reg_m66t = $obj_bd1->bd_extraer();
				$hor_acu_est = $reg_m66t['hor_acu'];
			}

			if($hor_acu_est<$tot_hor){
				$hor_reg = $num_hor;
				if(($hor_acu_est+$num_hor)>$tot_hor){
					$hor_reg = $num_hor - (($hor_acu_est+$num_hor)-$tot_hor);
				}

				$sql = "SELECT * FROM m67t WHERE cod_act='$cod_act' and cod_est='$cod_est' and fec='$fec' LIMIT 1";
				$obj_bd1->bd_consultar($sql,"no");
				if ($obj_bd1->numregistros == 0){

					$campos = "cod_act, cod_est, fec, num_hor, obs, usu, fec_cre, hor_cre, cod_ins";
					$valores = "'$cod_act', '$cod_est', '$fec', '$hor_reg', '$obs', '$usu', '$fec_cre', '$hor_cre', '{$_SESSION['ie']}'";
					$obj_bd1->bd_insertar('m67t',$campos,$valores,"no");

					$sql = "SELECT * FROM m66t WHERE cod_est='$cod_est' and cod_ins='".$_SESSION['ie']."'";
					$obj_bd2->bd_consultar($sql,"no");
					if ($obj_bd2->numregistros >0){
						$reg_m62t = $obj_bd2->bd_extraer();
						$cod_act = $reg_m62t['cod_act'];
						$hor_acu = $reg_m62t['hor_acu'];

						$hor_acu+=$hor_reg;

						$condicion = "cod_est='$cod_est' and cod_ins='".$_SESSION['ie']."'";
						$valores = "hor_acu='$hor_acu', cod_act='$cod_act', usu='$usu', fec_cre='$fec_cre', hor_cre='$hor_cre'";
						$obj_bd2->bd_modificar_cond('m66t',$valores,$condicion,"no");
					}else{
						$sql = "SELECT ape_est, nom_est FROM m10t WHERE cod_est='$cod_est'";
						$obj_bd3->bd_consultar($sql,"no");
						if ($obj_bd3->numregistros >0){
							$reg_m10t = $obj_bd3->bd_extraer();
							$ape_est = $reg_m10t['ape_est'];
							$nom_est = $reg_m10t['nom_est'];

							$campos = "cod_est, ape_est, nom_est, fec_ini, cod_act, hor_acu, cod_ins, usu, fec_cre, hor_cre";
							$valores = "'$cod_est', '$ape_est', '$nom_est', '$fec', '$cod_act', '$num_hor', '{$_SESSION['ie']}', '$usu', '$fec_cre', '$hor_cre'";
							$obj_bd2->bd_insertar('m66t',$campos,$valores,"no");
						}
					}
				}				
			}

			$i++;
		}
	}
	$pro_reg=0;
	$obj_fun= new functions();

	$obj_bd1->bd_consultar("SELECT AVG(m66t.hor_acu/m63t.tot_hor*100) as porcentaje FROM ((m65t INNER JOIN m66t ON m65t.cod_est=m66t.cod_est) INNER JOIN m63t ON m65t.cod_act=m63t.cod) WHERE m65t.cod_act='$cod_act'");
	if ($obj_bd1->numregistros>0){
		$registro1 = $obj_bd1->bd_extraer();
		$pro_reg = $obj_fun->redondear($registro1[0],0);
	}
	$Informacion["pro_reg"]=$pro_reg;
}else{
	$Informacion["error"]="No se encontró la actividad";
}
salir:
echo json_encode($Informacion);
?>