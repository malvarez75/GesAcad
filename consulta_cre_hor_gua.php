<?php
@session_start();
require ("class/class.php");
$obj_fun= new functions();

$ced=$_SESSION['ced_pro'];
$coo=$_SESSION['coo'];
$tip=$_SESSION['tip'];
$sec=$_SESSION['sec'];
$rec=$_SESSION['rec'];

date_default_timezone_set("America/Bogota");
$hor_cre=date('h:i', time());
$fec_cre=date('Y-m-d', time());

$var_cp=explode(";",$_POST['cp']);

$gru=$var_cp[0];
$dia=$var_cp[1];
$hora=$var_cp[2];
$cod_asi=$var_cp[3];
$nivel=$var_cp[4];


$cre_act="";
$num_reg="";

if(($gru!="")&&($cod_asi!="")){

	$mat_gru=explode("-",$gru);
	$nivel=$mat_gru[0];
	$val_niv=0;

	$obj_bd = new data();
	$obj_bd1 = new data();
	$obj_bd2 = new data();
	$obj_bd2->bd_base_gen();
	$obj_bd2->bd_consultar("SELECT val from m27t where (niv='$nivel')");
	if ($obj_bd2->numregistros > 0){
		$registro2 = $obj_bd2->bd_extraer();
		$val_niv=$registro2['val'];
		if($val_niv>=0){
			$niv=$val_niv;
		}else{
			$niv="_".abs($val_niv);
		} 
	}



	$obj_bd->bd_consultar("SELECT cod_are, n".$niv.", agr_niv from m05t where (cod='$cod_asi')");
	if ($obj_bd->numregistros > 0){
		$registro = $obj_bd->bd_extraer();
		$agr_niv=$registro['agr_niv'];
		$cod_are_sel=$registro['cod_are'];
		$ih=$registro[1];
	}

	if($coo=='1'){
		$obj_bd->bd_consultar("SELECT ced_pro from v01t where (gru='$gru') and (cod_asi='$cod_asi')");
		if ($obj_bd->numregistros > 0){
			$registro = $obj_bd->bd_extraer();
			$ced=$registro['ced_pro'];
		}
	}

	$obj_bd->bd_consultar("SELECT cod_are, ced_mae from v33t where (gru='$gru') and (dia='$dia') and (hor='$hora') LIMIT 1");
	if ($obj_bd->numregistros > 0){
		$registro = $obj_bd->bd_extraer();
		$ced_mae=$registro['ced_mae'];
		$cod_are_gua=$registro['cod_are'];
		if($ced==$ced_mae){
			$obj_bd1->bd_consultar("SELECT cod_are from v33t where (gru='$gru') and (cod_asi='$cod_asi')");
			if ($obj_bd1->numregistros == 0){
				$condicion="(gru='$gru') and (dia='$dia') and (hor='$hora')";
				$valores="cod_asi = '$cod_asi', cod_are = '$cod_are_sel'";
				$obj_bd->bd_modificar_cond('v33t',$valores,$condicion);
				$cre_act="2";
			}else{
				if(($obj_bd1->numregistros + 1)>$ih){
						$cre_act="1";
				}else{
					$condicion="(gru='$gru') and (dia='$dia') and (hor='$hora')";
					$valores="cod_asi = '$cod_asi', cod_are = '$cod_are_sel'";
					$obj_bd->bd_modificar_cond('v33t',$valores,$condicion);
					$cre_act="2";
				}
			}
		}else{
			if($cod_are_sel==$cod_are_gua){
				$obj_bd1->bd_consultar("SELECT cod_are from v33t where (gru='$gru') and (cod_asi='$cod_asi')");
				if ($obj_bd1->numregistros == 0){
					
					$campos="ced_mae, cod_asi, cod_are, gru, val_niv, dia, hor";
					$valores="'$ced', '$cod_asi', '$cod_are_sel', '$gru', '$val_niv', '$dia', '$hora'";
					$obj_bd->bd_insertar('v33t',$campos,$valores);
					$cre_act="2";
				}else{
					if(($obj_bd1->numregistros + 1)>$ih){
							$cre_act="1";
					}else{
						
						$campos="ced_mae, cod_asi, cod_are, gru, val_niv, dia, hor";
						$valores="'$ced', '$cod_asi', '$cod_are_sel', '$gru', '$val_niv', '$dia', '$hora'";
						$obj_bd->bd_insertar('v33t',$campos,$valores);
						$cre_act="2";
					}
				}
			}else{
				$cre_act="5";
			}
		}
	}else{
		$obj_bd->bd_consultar("SELECT cod_are, val_niv from v33t where (gru='$gru') and (cod_asi='$cod_asi')");
		if ($obj_bd->numregistros == 0){		
			if($val_niv<=5){
				$obj_bd->bd_consultar("SELECT cod_are, ced_mae, val_niv from v33t where (ced_mae='$ced') and (val_niv<='5') and (dia='$dia') and (hor='$hora') LIMIT 1");
			}else{
				$obj_bd->bd_consultar("SELECT cod_are, ced_mae, val_niv from v33t where (ced_mae='$ced') and ((val_niv>'5') and (val_niv<='11')) and (dia='$dia') and (hor='$hora') LIMIT 1");
			}
			if ($obj_bd->numregistros == 0){
				
				$campos="ced_mae, cod_asi, cod_are, gru, val_niv, dia, hor";
				$valores="'$ced', '$cod_asi', '$cod_are_sel', '$gru', '$val_niv', '$dia', '$hora'";
				$obj_bd->bd_insertar('v33t',$campos,$valores);
				$cre_act="2";
			}else{
				$registro = $obj_bd->bd_extraer();
				if($val_niv==$registro['val_niv']){
					$campos="ced_mae, cod_asi, cod_are, gru, val_niv, dia, hor";
					$valores="'$ced', '$cod_asi', '$cod_are_sel', '$gru', '$val_niv', '$dia', '$hora'";
					$obj_bd->bd_insertar('v33t',$campos,$valores);
					$cre_act="2";
				}else{
					$cre_act="3";
				}
			}
		}else{
			if($agr_niv=='1'){
				$registro = $obj_bd->bd_extraer();
				if($val_niv==$registro['val_niv']){
					$campos="ced_mae, cod_asi, cod_are, gru, val_niv, dia, hor";
					$valores="'$ced', '$cod_asi', '$cod_are_sel', '$gru', '$val_niv', '$dia', '$hora'";
					$obj_bd->bd_insertar('v33t',$campos,$valores);
					$cre_act="2";
				}else{
					$cre_act="4";
				}
			}else{
				if($obj_bd->numregistros>=$ih){
					$cre_act="1";
				}else{
					if($val_niv<=5){
						$obj_bd->bd_consultar("SELECT cod_are, ced_mae, val_niv from v33t where (ced_mae='$ced') and (val_niv<='5') and (dia='$dia') and (hor='$hora') LIMIT 1");
					}else{
						$obj_bd->bd_consultar("SELECT cod_are, ced_mae, val_niv from v33t where (ced_mae='$ced') and ((val_niv>'5') and (val_niv<='11')) and (dia='$dia') and (hor='$hora') LIMIT 1");
					}
					if ($obj_bd->numregistros == 0){
									
						$campos="ced_mae, cod_asi, cod_are, gru, val_niv, dia, hor";
						$valores="'$ced', '$cod_asi', '$cod_are_sel', '$gru', '$val_niv', '$dia', '$hora'";
						$obj_bd->bd_insertar('v33t',$campos,$valores);
						$cre_act="2";
					}else{
						$registro = $obj_bd->bd_extraer();
						if($val_niv==$registro['val_niv']){
							$campos="ced_mae, cod_asi, cod_are, gru, val_niv, dia, hor";
							$valores="'$ced', '$cod_asi', '$cod_are_sel', '$gru', '$val_niv', '$dia', '$hora'";
							$obj_bd->bd_insertar('v33t',$campos,$valores);
							$cre_act="2";
						}else{
							$cre_act="3";
						}
					}
				}
			}
		}	
	}

}
$Informacion=array("cre_act"=>$cre_act,"nivel1"=>$val_niv,"nivel2"=>$registro['val_niv']);
echo json_encode($Informacion);
?>