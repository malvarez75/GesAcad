<?php

$var_cp=explode(";",$_POST['cp']);

$gru=$var_cp[0];
$dia=$var_cp[1];
$hor=$var_cp[2];

$hor_ant=1;
if($hor>2){
	$hor_ant--;
}
$hor_sig=$hor+1;

require ("class/class.php");

$obj_fun= new functions();

$ced_mae = "";
$sec="%";

$obj_bd1 = new data();
$obj_bd1->bd_consultar("SELECT * FROM v33t where (gru='$gru') and (dia='$dia') and (hor='$hor')");
if ($obj_bd1->numregistros > 0){
	$registro1 = $obj_bd1->bd_extraer();
	$ced_mae = $registro1['ced_mae'];

	$obj_bd1->bd_consultar("SELECT sec FROM m02t where (ced_pro='$ced_mae')");
	if ($obj_bd1->numregistros > 0){
		$registro1 = $obj_bd1->bd_extraer();
		$sec=$registro1['sec'];
	}
}

$mat_act="";
$obj_bd = new data();
$obj_bd->bd_consultar("SELECT ced_pro, nom_pro, ape_pro FROM m02t where (ced_pro!='$ced_mae') and (tip='0') and (coo!='1') and (rec!='1') and (sec like '$sec')");
if ($obj_bd->numregistros > 0){		
	$i=0;
	while ($i<$obj_bd->numregistros){
		$registro = $obj_bd->bd_extraer();
		$ced_pro = $registro['ced_pro'];
		$nom_pro = $registro['nom_pro']." ".$registro['ape_pro'];

		$obj_bd1->bd_consultar("SELECT ced_mae FROM v33t where (ced_mae='$ced_pro') and (dia='$dia') and (hor='$hor')");
		if ($obj_bd1->numregistros == 0){
			$obj_bd1->bd_consultar("SELECT ced_mae FROM v33t where (ced_mae='$ced_pro') and (dia='$dia') and (hor='$hor_ant')");
			if ($obj_bd1->numregistros == 0){
				$obj_bd1->bd_consultar("SELECT ced_mae FROM v33t where (ced_mae='$ced_pro') and (dia='$dia') and (hor='$hor_sig')");
				if ($obj_bd1->numregistros == 0){
					$num_ree=0;
					$obj_bd1->bd_consultar("SELECT ced_pro, count(ree) FROM v06t_1 WHERE (ced_pro='$ced_pro') and (ree='1')");
					if ($obj_bd1->numregistros == 0){
						$registro1 = $obj_bd1->bd_extraer();
						$num_ree = $registro1[1];
					}
					$pos_cit="-";
					$obj_bd1->bd_consultar("SELECT fec_cit, hor_cit FROM v11t WHERE (ced_mae='$ced_pro') and (est='0') order by fec_cit");
					if ($obj_bd1->numregistros > 0){		
						$j=0;
						while ($j<$obj_bd1->numregistros){
							$registro1 = $obj_bd1->bd_extraer();
							$fec_cit = $registro1['fec_cit'];
							$hor_cit = date("H:s",strtotime($registro1['hor_cit']));

							$d_s=date("w",strtotime($fec_cit));
							if($d_s==$dia){
								$pos_cit .= $fec_cit."(".$hor_cit."), ";
							}
							$j++;
						}
					}
					$reg_act=$nom_pro.";".$num_ree.";".$pos_cit.";";
					$mat_act.=$reg_act."~";
				}
			}
		}
		$i++;
	}
}

$obj_bd->bd_consultar("SELECT ced_pro, nom_pro, ape_pro FROM m02t where (ced_pro!='$ced_mae') and (tip='0') and (coo!='1') and (rec!='1') and (sec NOT LIKE '$sec')");
if ($obj_bd->numregistros > 0){		
	$i=0;
	while ($i<$obj_bd->numregistros){
		$registro = $obj_bd->bd_extraer();
		$ced_pro = $registro['ced_pro'];
		$nom_pro = $registro['nom_pro']." ".$registro['ape_pro'];

		$obj_bd1->bd_consultar("SELECT ced_mae FROM v33t where (ced_mae='$ced_pro') and (dia='$dia') and (hor='$hor')");
		if ($obj_bd1->numregistros == 0){
			$obj_bd1->bd_consultar("SELECT ced_mae FROM v33t where (ced_mae='$ced_pro') and (dia='$dia') and (hor='$hor_ant')");
			if ($obj_bd1->numregistros == 0){
				$obj_bd1->bd_consultar("SELECT ced_mae FROM v33t where (ced_mae='$ced_pro') and (dia='$dia') and (hor='$hor_sig')");
				if ($obj_bd1->numregistros == 0){
					$num_ree=0;
					$obj_bd1->bd_consultar("SELECT ced_pro, count(ree) FROM v06t_1 WHERE (ced_pro='$ced_pro') and (ree='1')");
					if ($obj_bd1->numregistros == 0){
						$registro1 = $obj_bd1->bd_extraer();
						$num_ree = $registro1[1];
					}
					$pos_cit="-";
					$obj_bd1->bd_consultar("SELECT fec_cit, hor_cit FROM v11t WHERE (ced_mae='$ced_pro') and (est='0') order by fec_cit");
					if ($obj_bd1->numregistros > 0){		
						$j=0;
						while ($j<$obj_bd1->numregistros){
							$registro1 = $obj_bd1->bd_extraer();
							$fec_cit = $registro1['fec_cit'];
							$hor_cit = date("H:s",strtotime($registro1['hor_cit']));

							$d_s=date("w",strtotime($fec_cit));
							if($d_s==$dia){
								$pos_cit .= $fec_cit."(".$hor_cit."), ";
							}
							$j++;
						}
					}
					$reg_act=$nom_pro.";".$num_ree.";".$pos_cit.";";
					$mat_act.=$reg_act."~";
				}
			}
		}
		$i++;
	}
}

$Informacion=array("mat_act"=>$mat_act);
echo json_encode($Informacion);
?>