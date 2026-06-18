<?php
@session_start();

require('../../class_'.$_SESSION['ie'].'/sources.php');
require('../../class/functions.php');
require('../../class/data.php');

date_default_timezone_set("America/Bogota");
$hor_cre=date('H:i', time());
$fec_cre=date('Y-m-d', time());

$obj_fun = new functions ();



require_once "../../xls/excel/Classes/PHPExcel.php";
$carpeta = '../../uploads/'.$_SESSION['ie'].'/bd_estudiantes/';
$nombre_archivo='bd_estudiantes.xlsx';
$destino=$carpeta.$nombre_archivo;
$tmpfname = $destino;
$excelReader = PHPExcel_IOFactory::createReaderForFile($tmpfname);
$excelObj = $excelReader->load($tmpfname);
$worksheet = $excelObj->getSheet(0);

$k=0;

$worksheet = $excelObj->getSheet($k);
$lastRow = $worksheet->getHighestRow();
$lastCol = $worksheet->getHighestColumn();

$obj_bd = new data ();
$obj_bd1 = new data ();
$obj_bd1->bd_base_gen();

for ($row = 8; $row <= $lastRow; $row++) {
	$cod_est = $worksheet->getCell('B'.$row)->getValue();
	if($cod_est!=""){
		$nom1 = $worksheet->getCell('CG'.$row)->getValue();
		$nom2 = $worksheet->getCell('CH'.$row)->getValue();
		$ape1 = $worksheet->getCell('CI'.$row)->getValue();
		$ape2 = $worksheet->getCell('CJ'.$row)->getValue();
		$tip_doc = $worksheet->getCell('CK'.$row)->getValue();
		$ced = $worksheet->getCell('CL'.$row)->getValue();
		$dir = $worksheet->getCell('CM'.$row)->getValue();
		$tel = $worksheet->getCell('CN'.$row)->getValue();
		$cel = $worksheet->getCell('CO'.$row)->getValue();
		$cor = $worksheet->getCell('CP'.$row)->getValue();
		$act_eco_pri = $worksheet->getCell('CQ'.$row)->getValue();

		$obj_bd1->bd_consultar("select * from m25t where des='$tip_doc'","no");
		if($obj_bd1->numregistros>0){
			$reg_m25t = $obj_bd1->bd_extraer();
			$tip_doc = $reg_m25t['sig'];
		}else{
			$tip_doc = "CC";
		}

		switch ($act_eco_pri) {
			case 'Empleado':
				$act_eco_pri=0;
				break;
			case 'Independiente':
				$act_eco_pri=1;
				break;
			case 'Pensionado':
				$act_eco_pri=2;
				break;
			default:
				$act_eco_pri=0;
				break;
		}
		$par='O';
		$pai_dir = "169";
		$dep_dir = "66";
		$ciu_dir = "66170";

		$obj_bd->bd_consultar("select * from m11t where cod_est='$cod_est'","no");
		if($obj_bd->numregistros==0){
			$campos="cod_est, par, nom1, nom2, ape1, ape2, ced, dir, tel, cel, cor, tip_doc, act_eco_pri, pai_dir, dep_dir, ciu_dir";
			$valores="'$cod_est', '$par', '$nom1', '$nom2', '$ape1', '$ape2', '$ced', '$dir', '$tel', '$cel', '$cor', '$tip_doc', '$act_eco_pri', '$pai_dir', '$dep_dir', '$ciu_dir'";
			echo "campos = ".$campos."<br>Valores = ".$valores."<br><br>";
			$obj_bd->bd_insertar('m11t',$campos,$valores,"No");
		}else{
			$condicion = "cod_est='$cod_est'";
			$valores="par='$par', nom1='$nom1', nom2='$nom2', ape1='$ape1', ape2='$ape2', ced='$ced', dir='$dir', tel='$tel', cel='$cel', cor='$cor', tip_doc='$tip_doc', act_eco_pri='$act_eco_pri', pai_dir='$pai_dir', dep_dir='$dep_dir', ciu_dir='$ciu_dir'";

			echo "condicion = ".$condicion."<br>Valores = ".$valores."<br><br>";
			$obj_bd->bd_modificar_cond('m11t',$valores,$condicion,"No");
		}
		
	}
}
$obj_bd->bd_desconectar();
?>