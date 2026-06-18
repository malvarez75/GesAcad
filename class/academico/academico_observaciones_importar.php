<?php
@session_start();
require ('../../class_'.$_SESSION['ie'].'/sources.php');
require ('../functions.php');
require ('../data.php'); 
$count = 0;
$estado = "No se ha podido procesar esta solicitud";

if ($_SERVER['REQUEST_METHOD'] == 'POST' and isset($_FILES['txtarc']))
{
	$obj_fun = new functions();
	$obj_sou = new sources();

	date_default_timezone_set("America/Bogota");
	$fec=date('Y-m-d', time());
	$ano_act=$_SESSION['ano_lec'];
	$hor=date('H:i', time());

	$ced_mae=$_SESSION['ced_pro'];
	$cor_pro =$_SESSION['cor_pro'];
	$ape_pro = $_SESSION['ape_pro'];
	$nom_pro = $_SESSION['nom_pro'];
	$par_not_pad = $_SESSION['not_pad'];

	if(isset($_SERVER["HTTP_X_FORWARDED_FOR"])){ 
		$ip1=$_SERVER['REMOTE_ADDR']; 
		$ip2=$_SERVER['HTTP_X_FORWARDED_FOR']; 
	}else{ 
		$ip1=$_SERVER['REMOTE_ADDR'];
		$ip2="";
	}
	
	//revisar si el profe tiene permiso para editar nota
	$carpeta = '../../uploads/';
	if (!file_exists($carpeta)){
	    mkdir($carpeta);
	}
	$carpeta = '../../uploads/observaciones/';
	if (!file_exists($carpeta)){
	    mkdir($carpeta);
	}
	$carpeta = '../../uploads/observaciones/'.$ced_mae."/";
	if (!file_exists($carpeta)){
	    mkdir($carpeta);
	}

	$nombre_archivo = basename($_FILES['txtarc']['name']); 
	$tipo_archivo = $_FILES['txtarc']['type']; 
	$tamano_archivo = $_FILES['txtarc']['size'];
	$tmp_archivo=$_FILES['txtarc']['tmp_name'];
	$destino=$carpeta.$nombre_archivo;
	if(file_exists($destino)){
		unlink($destino);
	}
	if (!move_uploaded_file($tmp_archivo, $destino))
	{
		$texto = "Ocurrió algún error al subir el archivo. No se pudo subir.";
	}
	else
	{
		if (strpos(@ini_get('disable_functions'), 'set_time_limit') === false) {
			@set_time_limit(3600);
		}
		
		require_once "../../xls/excel/Classes/PHPExcel.php";
		$tmpfname = $destino;
		
		$excelReader = PHPExcel_IOFactory::createReaderForFile($tmpfname);
		$excelObj = $excelReader->load($tmpfname);

		$worksheet = $excelObj->getSheet(0);
		$per = $worksheet->getCell('B3')->getValue();
		
		$serie = $obj_fun->decrypt($worksheet->getCell('A2')->getValue());
		if($serie=="observacion"){
			if($per==$_POST['txtper1']){
				$k=0;
				$num_reg=0;
				$num_reg_int=0;
				$total_worksheets = count($excelObj->getAllSheets());	
				while ($k<$total_worksheets){
					$worksheet = $excelObj->getSheet($k);
					$lastRow = $worksheet->getHighestRow();
					$lastCol = $worksheet->getHighestColumn();
					$per 	 = $worksheet->getCell('B3')->getValue();
					$gru 	 = $worksheet->getCell('B4')->getValue();
					$cod_asi = $worksheet->getCell('C4')->getValue();
					if($cod_asi<=9){
						$cod_asi="0".$cod_asi;
					}

					$obj_bd3 = new data ();
					$obj_bd4 = new data ();
							
					$obj_bd3->bd_consultar("SELECT * from m05t where (cod='$cod_asi')");
					if ($obj_bd3->numregistros>0)
					{
						$registro3 = $obj_bd3->bd_extraer();
						$nom_asi = $registro3['des'];
					}

					$col_fin=69;						
					$row=8;
					while($worksheet->getCell('B'.$row)->getValue()!=""){
						$cod_est=$worksheet->getCell('B'.$row)->getValue();

						$l=69;
						
						$col=chr($l);
						$obs=$worksheet->getCell($col.$row)->getValue();
						if($obs!=""){
							$obs=mberegi_replace("[\n|\r|\n\r|\t|\0|\x0B]", " ",$worksheet->getCell($col.$row)->getValue());
			                $obs = str_replace('"', "'", $obs);
			                $obs = str_replace(';', ",", $obs);
			                $obs=addslashes(trim($obs));
						
							$obj_bd3->bd_consultar("SELECT * from v14t_".$per." where (cod_est='".$obj_fun->encrypt($cod_est)."') and (cod_asi='$cod_asi')");
							if ($obj_bd3->numregistros>0)
							{
								$condicion="cod_est='".$obj_fun->encrypt($cod_est)."' and cod_asi='$cod_asi'";
								$valores="obs = '".$obs."'";
								$obj_bd4->bd_modificar_cond("v14t_".$per,$valores,$condicion);
							}else{
								$campos="cod_est, gru, cod_asi, obs, ced_mae, fec_cre, hor_cre";
								$valores="'{$obj_fun->encrypt($cod_est)}', '$gru', '$cod_asi', '$obs', '$ced_mae', '$fec', '$hor'";
								$obj_bd4->bd_insertar('v14t_'.$per,$campos,$valores);
							}	
						}
						$row++;
					}
					$k++;
				}
				$estado="ARCHIVO IMPORTADO. Por Favor RECARGUE LA PÁGINA y pulse el botón GUARDAR !!!!.";
			}else{

				$estado="ATENCIÓN!!. El archivo No corresponde a este período.";
				unlink($destino);
			}
		}else{

			$estado="ATENCIÓN!!. El archivo No es una Plantilla de Observaciones o no fue Exportada por este programa.";
			unlink($destino);
		}
	}
}
echo json_encode(array('count' => $count,'estado' => $estado));
?>