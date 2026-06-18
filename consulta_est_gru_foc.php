<?php
require ("class/class.php");

$obj_fun= new functions();

@session_start();
$usu =$_SESSION['ced_pro'];

date_default_timezone_set("America/Bogota");
$hor=date('H:i', time());
$fec=date('Y-m-d', time());
$obj_fun= new functions();

$cod_est=$_POST['cod_est'];
$gru=$_POST['gru'];
$cod_gru_foc=$_POST['cod_gru_foc'];
$cod_asi=$_POST['cod_asi'];
$per=$_POST['per'];

$res="";
$agr_niv="";
$cod_are="";

$mat_asi=array();

$obj_bd1 = new data ();
$obj_bd1->bd_consultar("SELECT agr_niv, cod_are FROM m05t WHERE (cod='$cod_asi')","No");
if ($obj_bd1->numregistros > 0){
	$registro2 = $obj_bd1->bd_extraer();
	$agr_niv = $registro2['agr_niv'];
	$cod_are = $registro2['cod_are'];
	if($agr_niv=="1"){
		$obj_bd1->bd_consultar("SELECT cod FROM m05t WHERE (cod_are='$cod_are') and (cod!='$cod_asi')","No");
		if ($obj_bd1->numregistros > 0){
			$j=0;
			while ($j<$obj_bd1->numregistros){
				$registro2 = $obj_bd1->bd_extraer();
				$mat_asi[]=$registro2['cod'];
				$j++;
			}
		}
	}
}

$obj_bd1->bd_consultar("SELECT * FROM m52t_".$per." WHERE (cod_gru_foc='$cod_gru_foc') and (cod_est='$cod_est')","No");
if ($obj_bd1->numregistros > 0){
	$condicion="(cod_gru_foc='$cod_gru_foc') and (cod_est='$cod_est')";
	$obj_bd1->bd_eliminar_cond("m52t_".$per,$condicion,"No");
}else{
	if($cod_asi==""){
		$campos = "cod_gru_foc, gru, cod_est, usu, fec, hor";
		$valores = "'$cod_gru_foc', '$gru', '$cod_est', '$usu', '$fec', '$hor'";
		$obj_bd1->bd_insertar("m52t_".$per,$campos,$valores,"No");
	}else{
		$obj_bd1->bd_consultar("SELECT * FROM m52t_".$per." WHERE (cod_asi='$cod_asi') and (cod_est='$cod_est')","No");
		if ($obj_bd1->numregistros == 0){
			$agregar=true;
			if($agr_niv=="1"){
				for($i=0;$i<count($mat_asi);$i++){
					$obj_bd1->bd_consultar("SELECT * FROM m52t_".$per." WHERE (cod_asi='".$mat_asi[$i]."') and (cod_est='$cod_est')","No");
					if ($obj_bd1->numregistros > 0){
						$registro = $obj_bd1->bd_extraer();
						$cod_gru_foc = $registro['cod_gru_foc'];
						$obj_bd1->bd_consultar("SELECT * FROM m48t WHERE (id='$cod_gru_foc')","No");
						if ($obj_bd1->numregistros > 0){
							$registro1 = $obj_bd1->bd_extraer();
							$res=$registro1['des'];
							
						}
						$agregar=false;
						break;
					}
				}
			}
			if($agregar){			
				$campos = "cod_gru_foc, gru, cod_asi, cod_est, usu, fec, hor";
				$valores = "'$cod_gru_foc', '$gru', '$cod_asi', '$cod_est', '$usu', '$fec', '$hor'";
				$obj_bd1->bd_insertar("m52t_".$per,$campos,$valores,"No");
			}
		}else{
			$registro = $obj_bd1->bd_extraer();
			$cod_gru_foc = $registro['cod_gru_foc'];
			$obj_bd1->bd_consultar("SELECT * FROM m48t WHERE (id='$cod_gru_foc')","No");
			if ($obj_bd1->numregistros > 0){
				$registro1 = $obj_bd1->bd_extraer();
				$res=$registro1['des'];
			}
		}
	}
}
$obj_bd1->bd_desconectar();

$Informacion=array("res"=>$res);
echo json_encode($Informacion);
?>