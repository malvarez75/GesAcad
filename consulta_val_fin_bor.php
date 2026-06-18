<?php
require ("class/class.php");

@session_start();
$ced_mae =$_SESSION['ced_pro'];
date_default_timezone_set("America/Bogota");
$hor_cre=date('H:i', time());
$fec_cre=date('Y-m-d', time());
$obj_fun= new functions();

$var_cp=explode(";",$_POST['campo']);
$val_ori="";
$obj_bd = new data ();
$obj_bd1 = new data ();

$obj_bd1->bd_consultar("SELECT val_ant, val_not FROM v30t_".$var_cp[1]." WHERE (cod_asi='{$var_cp[2]}') and (cod_est='{$var_cp[3]}')");
if ($obj_bd1->numregistros > 0){
	$registro1=$obj_bd1->bd_extraer();
	$val_ori=($registro1["val_ant"]);

	$obj_bd1->bd_consultar("SELECT id, val_not FROM {$_POST["tabla"]} WHERE (cod_asi='{$var_cp[2]}') and (cod_est='{$var_cp[3]}')");
	if ($obj_bd1->numregistros == 0){
		
		$campos="ced_mae, cod_asi, gru, cod_est, val_not, por_acu, fec_cre, hor_cre";
		$valores="'$ced_mae', '{$var_cp[2]}', '{$var_cp[0]}', '{$var_cp[3]}', '$val_ori', '0', '$fec_cre', '$hor_cre'";
		$obj_bd->bd_insertar($_POST["tabla"],$campos,$valores);

		$condicion="(cod_asi='{$var_cp[2]}') and (cod_est='{$var_cp[3]}')";			
		$obj_bd->bd_eliminar_cond('v30t_'.$var_cp[1],$condicion);
	}else{
		$registro1=$obj_bd1->bd_extraer();
		
		$condicion="id='".$registro1['id']."'";			
		$valores="val_not = '$val_ori'";
		$obj_bd->bd_modificar_cond($_POST["tabla"],$valores,$condicion);

		$condicion="(cod_asi='{$var_cp[2]}') and (cod_est='{$var_cp[3]}')";			
		$obj_bd->bd_eliminar_cond('v30t_'.$var_cp[1],$condicion);
	}
	$rea_cie='NO';
	$rea_cie_are='NO';
	$obj_bd->bd_consultar("SELECT * FROM m08t WHERE (per='{$var_cp[1]}') and (gru='{$var_cp[0]}')");
	if ($obj_bd->numregistros > 0){
		$registro3 = $obj_bd->bd_extraer();
		$rea_cie=$registro3['rea_cie_asi'];
		$rea_cie_are=$registro3['rea_cie_are'];
	}
	$obj_bd->bd_consultar("SELECT * FROM m08t WHERE (per='5') and (gru='{$var_cp[0]}')");
	if ($obj_bd->numregistros > 0){
		$registro3 = $obj_bd->bd_extraer();
		$rea_cie_5=$registro3['rea_cie_asi'];
		$rea_cie_are_5=$registro3['rea_cie_are'];
	}
	/* Se debe verificar si ya se calculó el condensado del área */
	//if($rea_cie_are=='1'){
		//Buscamos el nivel al que pertenece el estudiante
		$obj_bd1->bd_consultar("SELECT ape_est, nom_est, m10t.gru, m03t.niv, per_pro_ant FROM (m10t INNER JOIN m03t ON m10t.gru=m03t.gru) WHERE m10t.cod_est='{$var_cp[3]}' LIMIT 1");
		if ($obj_bd1->numregistros > 0){
			$registro1=$obj_bd1->bd_extraer();
			$per_pro_ant=$registro1[4];
			$per_ini = $per_pro_ant + 1;
			$niv=$registro1[3];
			if($niv<0){
				$niv=abs($niv);
				$niv="_".$niv;
			}
			//Buscamos el area al que pertenece la asignatura
			$obj_bd1->bd_consultar("SELECT cod_are FROM m05t WHERE cod='{$var_cp[2]}' LIMIT 1");
			if ($obj_bd1->numregistros > 0){
				$registro1=$obj_bd1->bd_extraer();
				$cod_are=$registro1[0];
				//Buscamos las definitivas de cada una de las asignaturas con su respectiva intensidad horaria y calculamos la definitiva del área
				$obj_bd1->bd_consultar("SELECT cod, n".$niv." FROM m05t WHERE (cod_are='{$cod_are}') and (n".$niv."!='0')");
				if ($obj_bd1->numregistros > 0){
					$i=0;
					$sum_not=0;
					$sum_not_pue=0;
					$tot_hor=0;
					$por_are=100;
					while($i<$obj_bd1->numregistros){
						$registro1=$obj_bd1->bd_extraer();
						$cod_asi=$registro1[0];
						$ih=$registro1[1];
						$obj_bd->bd_consultar("SELECT val_not, por_acu FROM v16t_".$var_cp[1]." WHERE (cod_est='{$var_cp[3]}') and (cod_asi='{$cod_asi}') and (val_not!='')");
						if ($obj_bd->numregistros > 0){
							$registro=$obj_bd->bd_extraer();
							$val_not=($registro['val_not']);
							$por_acu=($registro['por_acu']);

							if($por_acu<$por_are){
								$por_are=$por_acu;
							}
							$sum_not+=$obj_fun->redondear($val_not * $ih,1);
							$sum_not_pue+=$obj_fun->redondear($val_not * $ih,5);
							$tot_hor+=$ih;
						}
						$i++;
					}
					$def=0;
					$def_pue=0;
					if($sum_not!=0){
						$def=$obj_fun->redondear(($sum_not/$tot_hor),1);
						$def_pue=$obj_fun->redondear(($sum_not_pue/$tot_hor),5);
					}
					
					$obj_bd1->bd_consultar("SELECT id, val_not FROM v17t_".$var_cp[1]." WHERE (cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}')");
					if ($obj_bd1->numregistros > 0){
						$registro1=$obj_bd1->bd_extraer();
						$val_are=($registro1['val_not']);
						
						if($val_are!=$def){
							$condicion="(cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}')";			
							$valores="val_not = '".$def."', por_acu='{$por_are}', pro_pue='$def_pue'";
							$obj_bd->bd_modificar_cond('v17t_'.$var_cp[1],$valores,$condicion);
						}
					}else{
						$campos="ced_mae, cod_are, gru, cod_est, val_not, por_acu, fec_cre, hor_cre, pro_pue";
						$valores="'$ced_mae', '$cod_are', '{$var_cp[0]}', '{$var_cp[3]}', '{$def}', '{$por_are}', '$fec_cre', '$hor_cre', '$def_pue'";
						$obj_bd->bd_insertar('v17t_'.$var_cp[1],$campos,$valores);
					}

					$pro_are=0;
					$pro_are_pue=0;
					//se debe tomar las definitivas del estudiante para calcular el nuevo promedio y los puestos
					$obj_bd1->bd_consultar("SELECT val_not, cal_pro, pro_pue FROM (v17t_".$var_cp[1]." INNER JOIN m04t ON v17t_".$var_cp[1].".cod_are=m04t.cod) WHERE (cod_est='{$var_cp[3]}') and (val_not!='0')");
					if ($obj_bd1->numregistros > 0){
						$i=0;
						$sum_are=0;
						$sum_are_pue=0;
						$tot_are=0;
						while($i<$obj_bd1->numregistros){
							$registro1=$obj_bd1->bd_extraer();
							$cal_pro=$registro1['cal_pro'];
							if($cal_pro=='1'){
								$val_not=($registro1['val_not']);
								$sum_are+=$val_not;
								$sum_are_pue+=($registro1['pro_pue']);
								$tot_are++;
							}
							$i++;
						}
						if($tot_are!=0){
							$pro_are=$obj_fun->redondear($sum_are/$tot_are,1);
							$pro_are_pue=$obj_fun->redondear($sum_are_pue/$tot_are,5);
						}
					}
					$condicion="(cod_est='{$var_cp[3]}')";			
					$valores="pro = '".$pro_are."', pro_pue = '".$pro_are_pue."'";
					$obj_bd->bd_modificar_cond('v29t_'.$var_cp[1],$valores,$condicion);

					$obj_bd1->bd_consultar("SELECT * FROM v29t_".$var_cp[1]." WHERE (gru='{$var_cp[0]}') ORDER BY pro_pue DESC");
					if ($obj_bd1->numregistros > 0){
						$i=1;
						$ult_pro=0;
						$num=0;
						while($i<=$obj_bd1->numregistros){
							$registro3=$obj_bd1->bd_extraer();
							$pro=$registro3['pro_pue'];
							$cod_est=$registro3['cod_est'];

							if($pro!=$ult_pro){
								$ult_pro=$pro;
								$num++;
							}

							$condicion="(cod_est='$cod_est')";
							$valores="num='$num'";
							$obj_bd->bd_modificar_cond("v29t_".$var_cp[1],$valores,$condicion);

							$i++;
						}
					}
				}
			}
			/* verificamos si el período final ya estaba cerrado para hacer el cálculo de los cuatro períodos */
			//if($rea_cie_5=='1'){
				$obj_bd1->bd_consultar("SELECT cod_are FROM m05t WHERE cod='{$var_cp[2]}' LIMIT 1");
				if ($obj_bd1->numregistros > 0){
					$registro1=$obj_bd1->bd_extraer();
					$cod_are=$registro1[0];

					$sum_not=0;
					$tot_not=0;
					for($i=$per_ini;$i<=4;$i++){
						$obj_bd->bd_consultar("SELECT val_not, por_acu FROM v16t_".$i." WHERE (cod_est='{$var_cp[3]}') and (cod_asi='{$var_cp[2]}') and (val_not!='')");
						if ($obj_bd->numregistros > 0){
							$registro=$obj_bd->bd_extraer();
							$val_not=($registro['val_not']);

							$sum_not+=$val_not;
							$tot_not++;
						}
					}
					$def=0;
					if($sum_not!=0){
						$def=$obj_fun->redondear(($sum_not/$tot_not),1);
					}
					$condicion="(cod_est='{$var_cp[3]}') and (cod_asi='{$var_cp[2]}')";			
					$valores="val_not = '".$def."'";
					$obj_bd->bd_modificar_cond('v16t_5',$valores,$condicion);
					
					//if($rea_cie_are_5=='1'){
						$sum_not=0;
						$sum_not_pue=0;
						$tot_not=0;
						for($i=$per_ini;$i<=4;$i++){
							$obj_bd->bd_consultar("SELECT val_not, por_acu, pro_pue FROM v17t_".$i." WHERE (cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}') and (val_not!='')");
							if ($obj_bd->numregistros > 0){
								$registro=$obj_bd->bd_extraer();
								$val_not=($registro['val_not']);
								$sum_not_pue+=($registro['pro_pue']);

								$sum_not+=$val_not;
								$tot_not++;
							}
						}
						$def=0;
						$def_pue=0;		
						if($sum_not!=0){
							$def=$obj_fun->redondear(($sum_not/$tot_not),1);
							$def_pue=$obj_fun->redondear(($sum_not_pue/$tot_not),5);
						}
						$condicion="(cod_est='{$var_cp[3]}') and (cod_are='{$cod_are}')";			
						$valores="val_not = '".$def."', pro_pue='{$def_pue}'";
						$obj_bd->bd_modificar_cond('v17t_5',$valores,$condicion);

						$pro_are=0;
						$pro_are_pue=0;
						//se debe tomar las definitivas del estudiante para calcular el nuevo promedio y los puestos
						$obj_bd1->bd_consultar("SELECT val_not, cal_pro, pro_pue FROM (v17t_5 INNER JOIN m04t ON v17t_5.cod_are=m04t.cod) WHERE (cod_est='{$var_cp[3]}') and (val_not!='0')");
						if ($obj_bd1->numregistros > 0){
							$i=0;
							$sum_are=0;
							$sum_are_pue=0;
							$tot_are=0;
							while($i<$obj_bd1->numregistros){
								$registro1=$obj_bd1->bd_extraer();
								$cal_pro=$registro1['cal_pro'];
								if($cal_pro=='1'){
									$val_not=($registro1['val_not']);
									$sum_are+=$val_not;
									$sum_are_pue+=($registro1['pro_pue']);
									$tot_are++;
								}
								$i++;
							}
							if($tot_are!=0){
								$pro_are=$obj_fun->redondear($sum_are/$tot_are,1);
								$pro_are_pue=$obj_fun->redondear($sum_are_pue/$tot_are,5);
							}
						}
						$condicion="(cod_est='{$var_cp[3]}')";			
						$valores="pro = '".$pro_are."', pro_pue = '".$pro_are_pue."'";
						$obj_bd->bd_modificar_cond('v29t_5',$valores,$condicion);

						$obj_bd1->bd_consultar("SELECT * FROM v29t_5 WHERE (gru='{$var_cp[0]}') ORDER BY pro_pue DESC");
						if ($obj_bd1->numregistros > 0){
							$i=1;
							$ult_pro=0;
							$num=0;
							while($i<=$obj_bd1->numregistros){
								$registro3=$obj_bd1->bd_extraer();
								$pro=$registro3['pro_pue'];
								$cod_est=$registro3['cod_est'];

								if($pro!=$ult_pro){
									$ult_pro=$pro;
									$num++;
								}

								$condicion="(cod_est='$cod_est')";
								$valores="num='$num'";
								$obj_bd->bd_modificar_cond("v29t_5",$valores,$condicion);

								$i++;
							}
						}
						
					//}							
				}
			//}
		}
	//}
	$Informacion=array("nota"=>$val_ori);
}else{
	$Informacion=array("nota"=>$var_cp[4]);
}
echo json_encode($Informacion);
?>