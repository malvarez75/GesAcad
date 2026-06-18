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

	$per_act=$obj_sou->buscar_periodo();

	date_default_timezone_set("America/Bogota");
	$fec=date('Y-m-d', time());
	$ano_act=$_SESSION['ano_lec'];
	$hor=date('H:i', time());

	$ced_mae=$_SESSION['ced_pro'];
	$cor_pro =$_SESSION['cor_pro'];
	$ape_pro = $_SESSION['ape_pro'];
	$nom_pro = $_SESSION['nom_pro'];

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
	$carpeta = '../../uploads/indicadores/';
	if (!file_exists($carpeta)){
	    mkdir($carpeta);
	}
	$carpeta = '../../uploads/indicadores/'.$ced_mae."/";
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
		$ano = $worksheet->getCell('C2')->getValue();

		$obj_bd3 = new data ();
		$obj_bd4 = new data ();
		
		$serie = $obj_fun->decrypt($worksheet->getCell('A2')->getValue());
		if($serie=="indicadores"){
			if($ano==$ano_act){
				$k=0;
				$num_reg=0;
				$num_reg_int=0;
				$total_worksheets = count($excelObj->getAllSheets());	
				while ($k<$total_worksheets){
					$worksheet = $excelObj->getSheet($k);
					$lastRow = $worksheet->getHighestRow();
					$lastCol = $worksheet->getHighestColumn();
					$niv 	 = $worksheet->getCell('C3')->getValue();
					$cod_asi = $worksheet->getCell('C4')->getValue();
					if($cod_asi<=9){
						$cod_asi="0".$cod_asi;
					}

					$col_fin=69;						
					$row=8;
					while($worksheet->getCell('A'.$row)->getValue()!=""){
						$ind_des=$worksheet->getCell('A'.$row)->getValue();
						if($ind_des!=""){
							$ind_des=mberegi_replace("[\n|\r|\n\r|\t|\0|\x0B]", " ",$ind_des);
				            $ind_des = str_replace('"', "'", $ind_des);
				            $ind_des = str_replace(';', ",", $ind_des);
				            $ind_des=addslashes(trim($ind_des));

				            $p1=$worksheet->getCell('B'.$row)->getValue();if($p1!=''){$p1='1';}
				            $p2=$worksheet->getCell('C'.$row)->getValue();if($p2!=''){$p2='1';}
				            $p3=$worksheet->getCell('D'.$row)->getValue();if($p3!=''){$p3='1';}
				            $p4=$worksheet->getCell('E'.$row)->getValue();if($p4!=''){$p4='1';}
				            $sin_val=$worksheet->getCell('F'.$row)->getValue();if($sin_val!=''){$sin_val='1';}
				            $inc=$worksheet->getCell('G'.$row)->getValue();if($inc!=''){$inc='1';}
				            $cod=$worksheet->getCell('H'.$row)->getValue();

				            if(($p1=='')&&($p2=='')&&($p3=='')&&($p4=='')&&($inc=='')){
				            	switch ($per_act) {
				            		case '1':
				            			$p1='1';
				            			break;
				            		case '2':
				            			$p2='1';
				            			break;
				            		case '3':
				            			$p3='1';
				            			break;
				            		case '4':
				            			$p4='1';
				            			break;
				            	}
				            }
							$obj_bd3->bd_consultar("SELECT id, ind_des from v38t where (ind_des='$ind_des') and (cod_asi='$cod_asi') and (niv='$niv')");
							if ($obj_bd3->numregistros>0)
							{
								$condicion="(ind_des='$ind_des') and (cod_asi='$cod_asi') and (niv='$niv')";
								$valores="ind_des='$ind_des'";
								if($p1=='1'){$valores.=", p1='$p1'";}
								if($p2=='1'){$valores.=", p2='$p2'";}
								if($p3=='1'){$valores.=", p3='$p3'";}
								if($p4=='1'){$valores.=", p4='$p4'";}
								$valores.=", sin_val='$sin_val', inc='$inc'";
								$valores.=", ced_mod='$ced_mae', fec_mod='$fec', hor_mod='$hor'";
								$obj_bd4->bd_modificar_cond("v38t",$valores,$condicion);
							}else{							
								$obj_bd3->bd_consultar("SELECT * from v38t where (cod='$cod')");
								if ($obj_bd3->numregistros>0)
								{
									$condicion="(cod='$cod')";
									$valores="ind_des='$ind_des'";
									if($p1=='1'){$valores.=", p1='$p1'";}
									if($p2=='1'){$valores.=", p2='$p2'";}
									if($p3=='1'){$valores.=", p3='$p3'";}
									if($p4=='1'){$valores.=", p4='$p4'";}
									$valores.=", sin_val='$sin_val', inc='$inc'";
									$valores.=", ced_mod='$ced_mae', fec_mod='$fec', hor_mod='$hor'";
									$obj_bd4->bd_modificar_cond("v38t",$valores,$condicion);
								}else{
									$campos="cod, niv, cod_asi, ind_des, p1, p2, p3, p4, sin_val, inc, ced_cre, fec_cre, hor_cre";
									$valores="'$cod', '$niv', '$cod_asi', '$ind_des', '$p1', '$p2', '$p3', '$p4', '$sin_val', '$inc', '$ced_mae', '$fec', '$hor'";
									$obj_bd4->bd_insertar('v38t',$campos,$valores);
								}
							}	
							
						}
						$row++;
					}
					$k++;
				}
				$estado="ARCHIVO IMPORTADO!!. Por favor descargue nuevamente la plantilla.";
			}else{

				$estado="ATENCIÓN!!. El archivo No corresponde al año lectivo seleccionado.";
				unlink($destino);
			}
		}else{

			$estado="ATENCIÓN!!. El archivo No es una Plantilla de Indicadores o no fue Exportada por este programa.";
			unlink($destino);
		}
	}
}
echo json_encode(array('count' => $count,'estado' => $estado));
?>