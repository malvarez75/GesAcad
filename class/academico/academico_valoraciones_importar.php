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
	$par_not_pad = $_SESSION['not_pad'];
	$par_not_mae = $_SESSION['not_aca_mae'];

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
	$carpeta = '../../uploads/valoraciones/';
	if (!file_exists($carpeta)){
	    mkdir($carpeta);
	}
	$carpeta = '../../uploads/valoraciones/'.$ced_mae."/";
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
		$archivo_plano="log_".str_replace(".","",$nombre_archivo)."_".$fec."_".str_replace(":","_",$hor).".txt";
		$archivo=$carpeta.$archivo_plano;
		if (file_exists($archivo)) {
			unlink($archivo);
		}
		$fp=fopen($archivo,"x");

		require_once "../../xls/excel/Classes/PHPExcel.php";
		$tmpfname = $destino;
		$linea="Archivo subido : ".$nombre_archivo;
		fputs($fp,$linea);
		fputs($fp,chr(13).chr(10));
		$excelReader = PHPExcel_IOFactory::createReaderForFile($tmpfname);
		$excelObj = $excelReader->load($tmpfname);

		$worksheet = $excelObj->getSheet(0);
		$per = $worksheet->getCell('B3')->getValue();

		$editar=false;
		$obj_bd = new data ();
		$obj_bd1 = new data ();
		$obj_bd2 = new data ();
		$obj_bd3 = new data ();
		$obj_bd4 = new data ();

		$obj_bd->bd_consultar("SELECT * FROM m08t WHERE (per='$per')","No");
		if ($obj_bd->numregistros > 0){
			$obj_bd3->bd_consultar("SELECT * FROM m02t WHERE (ced_pro='$ced_mae')","No");
			if ($obj_bd3->numregistros > 0){
				$registro3 = $obj_bd3->bd_extraer();
				$per_aut=$obj_fun->decrypt($registro3['per_aut']);
				$fec_mod_not=$obj_fun->decrypt($registro3["fec_mod_not"]);
				$hor_mod_not=$obj_fun->decrypt($registro3["hor_mod_not"]);
				if($per_aut==$per){
					if($fec==$fec_mod_not){
						date_default_timezone_set("America/Bogota");
						$hor1=date('H:i', time());
						if($hor1<=$hor_mod_not){
							$editar=true;
						}
					}
				}
			}
		}else{
			$editar=true;
		}
					
		if($editar==true){
			$serie = $obj_fun->decrypt($worksheet->getCell('A2')->getValue());
			if($serie=="planilla"){
				if($per==$_POST['cboperiodo']){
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

						$obj_bd3->bd_consultar("SELECT * from m05t where (cod='$cod_asi')","No");
						if ($obj_bd3->numregistros>0)
						{
							$registro3 = $obj_bd3->bd_extraer();
							$nom_asi = $registro3['des'];
						}

						$col_fin=69;						
						while($worksheet->getCell(chr($col_fin).'6')->getValue()!=""){
							$fecha_excel=$worksheet->getCell(chr($col_fin).'7')->getValue();
							if($fecha_excel!=""){
								$timestamp = PHPExcel_Shared_Date::ExcelToPHP($fecha_excel);
								$fec_act = gmdate("Y-m-d",$timestamp);
								$ini_ano=date("Y-m-d",strtotime($ano_act."-01-01"));
								if($fec_act>=$ini_ano){
									$ano=date("Y",strtotime($fec_act));
									$mes=date("m",strtotime($fec_act));
									$dia=date("d",strtotime($fec_act));
									if(!checkdate($mes, $dia, $ano)){
		                    			$linea=$worksheet->getTitle()."|Fecha en ".chr($col_fin)."7 | ".$worksheet->getCell(chr($col_fin).'7')->getValue()." No es una fecha coherente";
										fputs($fp,$linea);
										fputs($fp,chr(13).chr(10));										
									}
								}else{
	                    			$linea=$worksheet->getTitle()."|Fecha en ".chr($col_fin)."7 | ".$worksheet->getCell(chr($col_fin).'7')->getValue()." No pertenece al año lectivo seleccionado";
									fputs($fp,$linea);
									fputs($fp,chr(13).chr(10));																			
								}
							}else{
                    			$linea=$worksheet->getTitle()."|Fecha en ".chr($col_fin)."7 | ".$worksheet->getCell(chr($col_fin).'7')->getValue()." La fecha está vacía";
								fputs($fp,$linea);
								fputs($fp,chr(13).chr(10));																		
							}
							$col_fin++;
						}
						$calcular_definitiva=0;
						$row=8;
						while($worksheet->getCell('B'.$row)->getValue()!=""){
							$cod_est=$worksheet->getCell('B'.$row)->getValue();
							$ape_est=$worksheet->getCell('C'.$row)->getValue();
							$nom_est=$worksheet->getCell('D'.$row)->getValue();
							$ema=array();

							$obj_bd1->bd_consultar("Select m12t.cor from m12t where (m12t.cod_est='{$cod_est}') and (reg_pad!='N')","No");
							if ($obj_bd1->numregistros>0)
							{
								$registro1 = $obj_bd1->bd_extraer();
								$ema[] = $registro1[0];
							}else{
								$ema[] ="";
							}
							$obj_bd1->bd_consultar("Select m13t.cor from m13t where (m13t.cod_est='{$cod_est}') and (reg_pad!='N')","No");
							if ($obj_bd1->numregistros>0)
							{
								$registro1 = $obj_bd1->bd_extraer();
								$ema[] = $registro1[0];
							}else{
								$ema[] ="";
							}
							
							$l=69;
							while($l<$col_fin){
								$col=chr($l);
								$fecha_excel=$worksheet->getCell($col.'7')->getValue();
								if($fecha_excel!=""){
									$timestamp = PHPExcel_Shared_Date::ExcelToPHP($fecha_excel);
									$fec_act = gmdate("Y-m-d",$timestamp);
									$ini_ano=date("Y-m-d",strtotime($ano_act."-01-01"));
									if($fec_act>=$ini_ano){
										$ano=date("Y",strtotime($fec_act));
										$mes=date("m",strtotime($fec_act));
										$dia=date("d",strtotime($fec_act));
										if(checkdate($mes, $dia, $ano)){
											$id_not=$worksheet->getCell($col.'6')->getValue();
											
											$condicion="id=".$id_not;
											$valores="fec_act = '".$fec_act."'";
											$obj_bd->bd_modificar_cond('v05t',$valores,$condicion,"No");
											$num_reg_int++;

											
											$val_not=$worksheet->getCell($col.$row)->getValue();
											$val_not=str_replace(",",".",$val_not);
											if($val_not!=""){
												if(is_numeric($val_not)){
													if(($val_not>=1)and($val_not<=5)){
														$obj_bd->bd_consultar("SELECT id, val_not, ced_mae FROM v10t_".$per." WHERE (cod_est='{$cod_est}') and (id_not='{$id_not}')","No");
						                    			if ($obj_bd->numregistros == 0){
						                    				$campos="ced_mae, cod_asi, gru, cod_est, id_not, val_not, fec, fec_cre, hor_cre";
															$valores="'$ced_mae', '$cod_asi', '$gru', '{$cod_est}', '{$id_not}', '{$obj_fun->redondear($val_not,1)}', '{$fec_act}', '$fec', '$hor'";
															$obj_bd1->bd_insertar("v10t_".$per,$campos,$valores,"No");

															$calcular_definitiva = 1;

															if(($par_not_pad=="1")||($par_not_mae=="1")){
																$obj_bd2->bd_consultar("SELECT id, val_not, fec, fec_not_mae FROM v10t_".$per." WHERE (cod_asi='$cod_asi') and (cod_est='{$cod_est}') order by id","No");
																if ($obj_bd2->numregistros > 0){		  
																	$j=1;
																	$n=0;
																	while($j<=$obj_bd2->numregistros){
																		$registro2=$obj_bd2->bd_extraer();
																		$valor=($registro2['val_not']);
																		$fec_not_mae=$registro2['fec_not_mae'];
																		if(($valor>0)&&($valor<=$_SESSION['des_baj'])){
																			if($fec_not_mae=="0000-00-00"){
																				$n++;
																				if($n==2){
																					$condicion="id='".$registro2['id']."'";
																					$valores="fec_not_mae = '".$fec."'";
																					$obj_bd4->bd_modificar_cond("v10t_".$per,$valores,$condicion,"No");

																					$not_pad=false;
																					if($par_not_pad=="1"){																					
																						for($u=0;$u<count($ema);$u++){
																							if($ema[$u]!=""){
																								$pag=$obj_fun->encrypt("index");
																								
																								$mensaje = "<img class='fade' alt='{$obj_sou->title}' src='".$obj_sou->web_pag."/img/identidad.png' /><br><br>";
																								$mensaje .= "Apreciado padre de familia o acudiente,<br><br>";
																								$mensaje .= "El estudiante <b>".$ape_est." ".$nom_est."</b> del grupo ".$gru." ha completado dos notas con desempeño bajo en <b>".$nom_asi."</b>.<br><br>";
																								$mensaje .= "Si desea puede comunicarse con el maestro ".$nom_pro." ".$ape_pro." al correo ".$cor_pro."<br><br>";
																								$mensaje .= "<a href ='".$obj_sou->web_pag."/page.php?p=".$pag."'>Pulse Aqu&iacute; para ingresar a la plataforma académica y consultar las calificaciones.</a><br><br>";
																								$mensaje .= $obj_sou->confidencial;

																								$asunto = 'Importante! Notificación Académica';

																								$enviado=$obj_fun->enviar_email($ema[$u],$asunto,$mensaje);
																								if ($enviado){
																									$not_pad=true;
																								}
																							}
																						}	
																					}
																					if($par_not_mae=="1"){
																						$pag=$obj_fun->encrypt("index");

																						$mensaje = "<img class='fade' alt='{$obj_sou->title}' src='".$obj_sou->web_pag."/img/identidad.png' /><br><br>";
																						$mensaje .= "Apreciado maestro, <br><br>";
																						$mensaje .= "<b>".$ape_est." ".$nom_est."</b> del grupo ".$gru." ha completado dos notas con desempeño bajo en ".$nom_asi.".<br><br>";
																						if($not_pad){
																							$mensaje .= "La notificación ha sido enviada a los padres o acudientes.<br><br>";	
																						}else{
																							$mensaje .= "La notificación no fue enviada a los padres o acudientes, por favor realice la respectiva citación si es del caso.<br><br>";
																						}																				
																						$mensaje .= "<a href ='".$obj_sou->web_pag."/page.php?p=".$pag."'>Si desea pulse Aqu&iacute; para hacer la respectiva citación.</a><br><br>";
																						$mensaje .= $obj_sou->confidencial;

																						$asunto = 'Notificación Plataforma Académica';
																					
																						$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje);
																					}
																				}
																			}else{
																				$n=0;
																			}
																		}
																		$j++;
																	}
																}
															}
														
															$num_reg++;
						                    			}else{
						                    				$registro=$obj_bd->bd_extraer();
						                    				if($obj_fun->redondear($val_not,1)!=$registro['val_not']){
						                    					if($ced_mae==$registro['ced_mae']){
						                    						$linea=$worksheet->getTitle()."|Valor en ".$col.$row." | ".$worksheet->getCell($col.$row)->getValue()." El valor no fue modificado. Para realizar cambios de Nota debe hacerlo directamente en la plataforma.";
																	fputs($fp,$linea);
																	fputs($fp,chr(13).chr(10));
						                    					}else{
																	$linea=$worksheet->getTitle()."|Valor en ".$col.$row." | ".$worksheet->getCell($col.$row)->getValue()." El valor no fue importado porque ya tenía nota de otro maestro";
																	fputs($fp,$linea);
																	fputs($fp,chr(13).chr(10));
																}
															}
						                    			}
						                    		}else{
						                    			$linea=$worksheet->getTitle()."|Valor en ".$col.$row." | ".$worksheet->getCell($col.$row)->getValue()." El valor no está en el rango de 1 a 5";
														fputs($fp,$linea);
														fputs($fp,chr(13).chr(10));
						                    		}
					                    		}else{
					                    			$linea=$worksheet->getTitle()."|Valor en ".$col.$row." | ".$worksheet->getCell($col.$row)->getValue()." No es un valor numérico";
													fputs($fp,$linea);
													fputs($fp,chr(13).chr(10));
					                    		}
					                    	}
						                }
						            }
								}
								$l++;
							}
							$row++;
						}
						$k++;
					
						if($num_reg!=0){
							
							if($calcular_definitiva==1){
								
								if(($per==$per_act)||($per==5)){
									$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est, m03t.niv, per_pro_ant FROM (m10t INNER JOIN m03t ON m10t.gru=m03t.gru) where (m10t.gru='$gru') and (mat='1') and (can='') order by ape_est, nom_est","no");
								}else{
									$consulta="Select cod_est from v10t_".$per." where (gru='$gru')  group by cod_est";
									$obj_bd->bd_consultar($consulta,"no");
									if ($obj_bd->numregistros > 0)
									{
										$i=1;
										while ($i<=$obj_bd->numregistros){
											$registro = $obj_bd->bd_extraer();
											$cod_est=($registro['cod_est']);
											$obj_bd1->bd_consultar("Select cod_est, ape_est, nom_est, m03t.niv, per_pro_ant FROM (m10t INNER JOIN m03t ON m10t.gru=m03t.gru) where cod_est='$cod_est' LIMIT 1","no");
											if ($obj_bd1->numregistros > 0)
											{
												$registro1 = $obj_bd1->bd_extraer();
												$listado[]=$registro1;
											}	
											$i++;
										}
										/*SE DEBE BUSCAR SI HAY NOTAS EN v30t para agregar la nota de los estudiantes faltantes*/
										$consulta="Select cod_est from v30t_".$per." where (gru='$gru') and (val_not!='') group by cod_est";
										$obj_bd->bd_consultar($consulta,"no");
										if ($obj_bd->numregistros > 0)
										{
											$i=1;
											while ($i<=$obj_bd->numregistros){
												$registro = $obj_bd->bd_extraer();
												$cod_est=($registro['cod_est']);

												$encontrado=0;
												$fil=0;
												while(($encontrado==0)&&($fil<count($listado))){
													if($listado[$fil][0]==$cod_est){
														$encontrado=1;
													}
													$fil++;
												}
												if($encontrado==0){
													$obj_bd1->bd_consultar("Select cod_est, ape_est, nom_est, m03t.niv, per_pro_ant FROM (m10t INNER JOIN m03t ON m10t.gru=m03t.gru) where cod_est='$cod_est' LIMIT 1","no");
													if ($obj_bd1->numregistros > 0)
													{
														$registro1 = $obj_bd1->bd_extraer();
														$listado[]=$registro1;
													}	
												}
												$i++;
											}
										}

										$obj_bd->numregistros=count($listado);
										if(count($listado)>0)
							            {
							               	foreach ($listado as $key => $fila) 
							               	{
							                  $vector1[$key]  = $obj_fun->quitar_tildes($fila[1]); // columna de primera ordenacion
							                  $vector2[$key]  = $obj_fun->quitar_tildes($fila[2]); // columna de segunda ordenación
							               	}
						                  	array_multisort($vector1, SORT_ASC,$vector2, SORT_ASC, $listado);
							            }
									}
								}
								if ($obj_bd->numregistros>0)
								{
									$i=0;
									while ($i<$obj_bd->numregistros)
									{
										if(($per==$per_act)||($per==5)){
											$registro=$obj_bd->bd_extraer();
										}else{
											$registro=$listado[$i];
										}
										$cod_est=$registro[0];
										$ape_est=($registro[1]);	
										$nom_est=($registro[2]);
										$per_pro_ant=$registro[4];
										$per_ini = $per_pro_ant + 1;

										$niv=$registro[3];
										if($niv<0){
											$niv=abs($niv);
											$niv="_".$niv;
										}	
											
										$sp=0;
										$n_a=0;
										$can_asi_des_baj=0;
										$cal_req=0;
										
										$tpor=0;
										$obj_bd1->bd_consultar("SELECT cod_est, val_not, por_acu FROM (v30t_".$per.") WHERE (cod_asi='{$cod_asi}') and (cod_est='$cod_est')","false");
										if ($obj_bd1->numregistros > 0){
											$registro2=$obj_bd1->bd_extraer();
											$p=($registro2["val_not"]);
											$por=$registro2["por_acu"];
											$tpor+=$por;
											
											$sp+=$p;
											$n_a++;
										}else{
											$obj_bd1->bd_consultar("SELECT v05t.ced_mae, v10t_".$per.".cod_est, id_not, val_not, v05t.por FROM (v10t_".$per." INNER JOIN v05t ON v10t_".$per.".id_not=v05t.id) WHERE (v10t_".$per.".cod_asi='{$cod_asi}') and (v10t_".$per.".cod_est='$cod_est')","false");
											if ($obj_bd1->numregistros > 0){
												$s=0;
												$j=1;
												while ($j<=$obj_bd1->numregistros)
												{
													$registro2=$obj_bd1->bd_extraer();
													$ced_mae=$registro2["ced_mae"];
													$val_not=($registro2["val_not"]);

													if($_SESSION['not_por']==""){
														$por=$registro2["por"];
														$tpor+=$por;
														if($por!=0){
															$nota=$val_not*$por/100;
															$s+=$nota;
														}
													}else{
														$s+=$val_not;
														$tpor++;
													}
													$j++;
												}
												if($_SESSION['not_por']==""){
													$p=$obj_fun->redondear($s,1);
													$sp+=$p;
												}else{
													$p=$obj_fun->redondear($s/$tpor,1);
													$sp+=$p;
												}
												$n_a++;
											}else{
												$p=0;
											}
										}
										if($p>0){
											$obj_bd1->bd_consultar("SELECT * FROM v16t_".$per." WHERE (cod_asi='{$cod_asi}') and (cod_est='$cod_est')","false");
											if ($obj_bd1->numregistros == 0){
												$campos = "ced_mae, cod_asi, gru, cod_est, val_not, por_acu, fec_cre, hor_cre";
												$valores = "'$ced_mae','{$cod_asi}','$gru','$cod_est','$p','$tpor','$fec','$hor'";
												$obj_bd1->bd_insertar('v16t_'.$per,$campos,$valores,"false");
											}else{
												
												$condicion = "(cod_asi='{$cod_asi}') and (cod_est='$cod_est')";
												$valores = "val_not='$p', por_acu='$tpor'";
												$obj_bd1->bd_modificar_cond('v16t_'.$per,$valores,$condicion,"false");
											}

											//Buscamos el area al que pertenece la asignatura
											$obj_bd1->bd_consultar("SELECT cod_are FROM m05t WHERE cod='$cod_asi' LIMIT 1","false");
											if ($obj_bd1->numregistros > 0){
												$registro1=$obj_bd1->bd_extraer();
												$cod_are=$registro1[0];
												
												//Buscamos las definitivas de cada una de las asignaturas con su respectiva intensidad horaria y calculamos la definitiva del área
												$obj_bd1->bd_consultar("SELECT cod, n".$niv." FROM m05t WHERE (cod_are='{$cod_are}') and (n".$niv."!='0')","false");
												if ($obj_bd1->numregistros > 0){
													$l=0;
													$sum_not=0;
													$sum_not_pue=0;
													$tot_hor=0;
													$por_are=100;
													while($l<$obj_bd1->numregistros){
														$registro1=$obj_bd1->bd_extraer();
														$cod_asi2=$registro1[0];
														$ih=$registro1[1];

														$obj_bd2->bd_consultar("SELECT val_not, por_acu FROM v16t_".$per." WHERE (cod_est='{$cod_est}') and (cod_asi='{$cod_asi2}') and (val_not!='')","false");
														if ($obj_bd2->numregistros > 0){
															$registro=$obj_bd2->bd_extraer();
															$val_not=($registro['val_not']);
															$por_acu=($registro['por_acu']);

															if($por_acu<$por_are){
																$por_are=$por_acu;
															}
															$sum_not+=$obj_fun->redondear($val_not * $ih,1);
															$sum_not_pue+=$obj_fun->redondear($val_not * $ih,5);
															$tot_hor+=$ih;
														}
														$l++;
													}
													if($sum_not!=0){
														$def=$obj_fun->redondear(($sum_not/$tot_hor),1);
														$def_pue=$obj_fun->redondear(($sum_not_pue/$tot_hor),5);

														$obj_bd1->bd_consultar("SELECT id, val_not FROM v17t_".$per." WHERE (cod_est='{$cod_est}') and (cod_are='{$cod_are}')","false");
														if ($obj_bd1->numregistros > 0){
															$registro1=$obj_bd1->bd_extraer();
															$val_are=($registro1['val_not']);

															if($val_are!=$def){
																$condicion="(cod_est='{$cod_est}') and (cod_are='{$cod_are}')";			
																$valores="val_not = '".$def."', por_acu='{$por_are}', pro_pue='$def_pue'";
																$obj_bd2->bd_modificar_cond('v17t_'.$per,$valores,$condicion,"false");
															}
														}else{
															$campos="ced_mae, cod_are, gru, cod_est, val_not, por_acu, fec_cre, hor_cre, pro_pue";
															$valores="'$ced_mae', '$cod_are', '{$gru}', '{$cod_est}', '{$def}', '{$por_are}', '$fec_cre', '$hor_cre', '$def_pue'";
															$obj_bd2->bd_insertar('v17t_'.$per,$campos,$valores,"false");
														}

														$pro_are=0;
														$pro_are_pue=0;
														//se debe tomar las definitivas del estudiante para calcular el nuevo promedio y los puestos
														$obj_bd1->bd_consultar("SELECT val_not, cal_pro, pro_pue FROM (v17t_".$per." INNER JOIN m04t ON v17t_".$per.".cod_are=m04t.cod) WHERE (cod_est='{$cod_est}') and (val_not!='0')","false");
														if ($obj_bd1->numregistros > 0){
															$l=0;
															$sum_are=0;
															$sum_are_pue=0;
															$tot_are=0;
															while($l<$obj_bd1->numregistros){
																$registro1=$obj_bd1->bd_extraer();
																$cal_pro=$registro1['cal_pro'];
																if($cal_pro=='1'){
																	$sum_are+=($registro1['val_not']);
																	$sum_are_pue+=$registro1['pro_pue'];
																	$tot_are++;
																}
																$l++;
															}
															
															if($tot_are!=0){
																$pro_are=$obj_fun->redondear($sum_are/$tot_are,1);
																$pro_are_pue=$obj_fun->redondear($sum_are_pue/$tot_are,5);
															}
														}
														$obj_bd1->bd_consultar("SELECT * FROM v29t_".$per." WHERE (cod_est='{$cod_est}')","false");
														if ($obj_bd1->numregistros > 0){
															$condicion="(cod_est='{$cod_est}')";			
															$valores="pro = '".$pro_are."', pro_pue='".$pro_are_pue."'";
															$obj_bd2->bd_modificar_cond('v29t_'.$per,$valores,$condicion,"false");
														}else{
															$nombre = $ape_est.' '.$nom_est;
															$campos="gru, cod_est, nom_est, pro, num, pro_pue";
															$valores="'{$gru}', '{$cod_est}', '$nombre', '{$pro_are}', '0', '{$pro_are_pue}'";
															$obj_bd2->bd_insertar('v29t_'.$per,$campos,$valores,"false");
														}
														$obj_bd1->bd_consultar("SELECT * FROM v29t_".$per." WHERE (gru='{$gru}') ORDER BY pro_pue DESC","false");
														if ($obj_bd1->numregistros > 0){
															$l=1;
															$ult_pro=0;
															$num=0;
															while($l<=$obj_bd1->numregistros){
																$registro3=$obj_bd1->bd_extraer();
																$pro=$registro3['pro_pue'];
																$cod_est2=$registro3['cod_est'];

																if($pro!=$ult_pro){
																	$ult_pro=$pro;
																	$num++;
																}

																$condicion="(cod_est='$cod_est2')";
																$valores="num='$num'";
																$obj_bd2->bd_modificar_cond("v29t_".$per,$valores,$condicion,"false");

																$l++;
															}
														}								
													}
												}
											}

											//aqui
											/* verificamos si el período final ya estaba cerrado para hacer el cálculo de los cuatro períodos */
											//if($rea_cie_5=='1'){
												$obj_bd1->bd_consultar("SELECT cod_are FROM m05t WHERE cod='{$cod_asi}' LIMIT 1","no");
												if ($obj_bd1->numregistros > 0){
													$registro1=$obj_bd1->bd_extraer();
													$cod_are=$registro1[0];

													$sum_not=0;
													$tot_not=0;
													for($i=$per_ini;$i<=4;$i++){
														$obj_bd2->bd_consultar("SELECT val_not, por_acu FROM v16t_".$i." WHERE (cod_est='{$cod_est}') and (cod_asi='{$cod_asi}') and (val_not!='')","no");
														if ($obj_bd2->numregistros > 0){
															$registro=$obj_bd2->bd_extraer();
															$val_not=($registro['val_not']);

															$sum_not+=$val_not;
															$tot_not++;
															
														}
													}
													if($sum_not!=0){
														$def=$obj_fun->redondear(($sum_not/$tot_not),1);

														$obj_bd2->bd_consultar("SELECT val_not, por_acu FROM v16t_5 WHERE (cod_est='{$cod_est}') and (cod_asi='{$cod_asi}')","no");
														if ($obj_bd2->numregistros > 0){
															$condicion="(cod_est='{$cod_est}') and (cod_asi='{$cod_asi}')";			
															$valores="val_not = '".$def."'";
															$obj_bd2->bd_modificar_cond('v16t_5',$valores,$condicion,"no");
														}else{
															$campos="ced_mae, cod_asi, gru, cod_est, val_not, por_acu, fec_cre, hor_cre";
															$valores="'$ced_mae', '$cod_asi', '{$gru}', '{$cod_est}', '{$def}', '0', '$fec_cre', '$hor_cre'";
															$obj_bd2->bd_insertar('v16t_5',$campos,$valores,"no");
														}
													}
													//if($rea_cie_are_5=='1'){
														$sum_not=0;
														$sum_not_pue=0;
														$tot_not=0;
														for($i=$per_ini;$i<=4;$i++){
															$obj_bd2->bd_consultar("SELECT val_not, por_acu, pro_pue FROM v17t_".$i." WHERE (cod_est='{$cod_est}') and (cod_are='{$cod_are}') and (val_not!='')","no");
															if ($obj_bd2->numregistros > 0){
																$registro=$obj_bd2->bd_extraer();
																$val_not=($registro['val_not']);
																$sum_not_pue+=($registro['pro_pue']);

																$sum_not+=$val_not;
																$tot_not++;
															}
														}
														if($sum_not!=0){
															$def=$obj_fun->redondear(($sum_not/$tot_not),1);
															$def_pue=$obj_fun->redondear(($sum_not_pue/$tot_not),5);

															$obj_bd2->bd_consultar("SELECT val_not, por_acu FROM v17t_5 WHERE (cod_est='{$cod_est}') and (cod_are='{$cod_are}')","no");
															if ($obj_bd2->numregistros > 0){
																$condicion="(cod_est='{$cod_est}') and (cod_are='{$cod_are}')";			
																$valores="val_not = '".$def."', pro_pue='$def_pue'";
																$obj_bd2->bd_modificar_cond('v17t_5',$valores,$condicion,"no");
															}else{
																$campos="ced_mae, cod_are, gru, cod_est, val_not, por_acu, fec_cre, hor_cre, pro_pue";
																$valores="'$ced_mae', '$cod_are', '{$gru}', '{$cod_est}', '{$def}', '0', '$fec_cre', '$hor_cre', '$def_pue'";
																$obj_bd2->bd_insertar('v17t_5',$campos,$valores,"no");
															}
														}
														$pro_are=0;
														$pro_are_pue=0;
														//se debe tomar las definitivas del estudiante para calcular el nuevo promedio y los puestos
														$obj_bd1->bd_consultar("SELECT val_not, cal_pro, pro_pue FROM (v17t_5 INNER JOIN m04t ON v17t_5.cod_are=m04t.cod) WHERE (cod_est='{$cod_est}') and (val_not!='0')","false");
														if ($obj_bd1->numregistros > 0){
															$l=0;
															$sum_are=0;
															$sum_are_pue=0;
															$tot_are=0;
															while($l<$obj_bd1->numregistros){
																$registro1=$obj_bd1->bd_extraer();
																$cal_pro=$registro1['cal_pro'];
																if($cal_pro=='1'){
																	$sum_are+=($registro1['val_not']);
																	$sum_are_pue+=$registro1['pro_pue'];
																	$tot_are++;
																}
																$l++;
															}
															
															if($tot_are!=0){
																$pro_are=$obj_fun->redondear($sum_are/$tot_are,1);
																$pro_are_pue=$obj_fun->redondear($sum_are_pue/$tot_are,5);
															}
														}
														$obj_bd1->bd_consultar("SELECT * FROM v29t_5 WHERE (cod_est='{$cod_est}')","false");
														if ($obj_bd1->numregistros > 0){
															$condicion="(cod_est='{$cod_est}')";			
															$valores="pro = '".$pro_are."', pro_pue='".$pro_are_pue."'";
															$obj_bd2->bd_modificar_cond('v29t_5',$valores,$condicion,"false");
														}else{
															$nombre = $ape_est.' '.$nom_est;
															$campos="gru, cod_est, nom_est, pro, num, pro_pue";
															$valores="'{$gru}', '{$cod_est}', '$nombre', '{$pro_are}', '0', '{$pro_are_pue}'";
															$obj_bd2->bd_insertar('v29t_5',$campos,$valores,"false");
														}
														$obj_bd1->bd_consultar("SELECT * FROM v29t_5 WHERE (gru='{$gru}') ORDER BY pro_pue DESC","false");
														if ($obj_bd1->numregistros > 0){
															$l=1;
															$ult_pro=0;
															$num=0;
															while($l<=$obj_bd1->numregistros){
																$registro3=$obj_bd1->bd_extraer();
																$pro=$registro3['pro_pue'];
																$cod_est2=$registro3['cod_est'];

																if($pro!=$ult_pro){
																	$ult_pro=$pro;
																	$num++;
																}

																$condicion="(cod_est='$cod_est2')";
																$valores="num='$num'";
																$obj_bd2->bd_modificar_cond("v29t_5",$valores,$condicion,"false");

																$l++;
															}
														}
													//}							
												}
											//}
										}
										$i++;
									}
								}
							}
						}
					}
					if($num_reg!=0){
						$cp4[0]=($nombre_archivo);
						$cp4[1]=($num_reg);
						$cp4[2]=($num_reg_int); 
						$cp4[3]=($ced_mae);
						$cp4[4]=($ip1);
						$cp4[5]=($ip2);
						$cp4[6]=($fec);
						$cp4[7]=($hor);

						$campos="nom_arc, num_reg, num_reg_int, ced_pro, ip1, ip2, fec, hor";
						$valores="'{$cp4[0]}', '{$cp4[1]}', '{$cp4[2]}', '{$cp4[3]}', '{$cp4[4]}', '{$cp4[5]}', '{$cp4[6]}', '{$cp4[7]}'";
						$obj_bd->bd_insertar('v04t',$campos,$valores,"No");

						$estado="ARCHIVO IMPORTADO. Archivo subido y procesado con Éxito.";
						
						$linea="Se leyeron ".$num_reg." registros";
						fputs($fp,$linea);
						fputs($fp,chr(13).chr(10));						
					}else{
						$linea="No se procesó ninguna nota de este archivo";
						fputs($fp,$linea);
						fputs($fp,chr(13).chr(10));						
						$estado="ATENCIÓN!!. No se procesó ninguna nota de este archivo.";
						unlink($destino);
						
					}
				}else{
					$linea="El archivo No corresponde a este período.";
					fputs($fp,$linea);
					fputs($fp,chr(13).chr(10));

					$estado="ATENCIÓN!!. El archivo No corresponde a este período.";
					unlink($destino);
					
				}
			}else{
				$linea="El archivo No es una Plantilla de Valoraciones o no fue Exportada por este programa.";
				fputs($fp,$linea);
				fputs($fp,chr(13).chr(10));

				$estado="ATENCIÓN!!. El archivo No es una Plantilla de Valoraciones o no fue Exportada por este programa.";
				unlink($destino);
				
			}
		}else{
			$linea="El Archivo no fue subido, dado que el período ".$per." ya fue cerrado.";
			fputs($fp,$linea);
			fputs($fp,chr(13).chr(10));
			$estado="ATENCIÓN!!. El Archivo no fue subido, dado que el período ".$per." ya fue cerrado.";
			
		}
		fclose($fp);
		if($linea!="Archivo subido : ".$nombre_archivo){
			$mensaje = "<img class='fade' alt='{$obj_sou->title}' src='".$obj_sou->web_pag."/img/identidad.png' /><br><br>";
			$mensaje .= "Apreciado maestro, <br><br>";
			$mensaje .= "Se ha generado un reporte del proceso de importación del archivo ".$nombre_archivo.".<br><br>";
			$mensaje .= "<a href ='".$obj_sou->web_pag."/".$archivo."'>Haga click en este enlace para ver el informe de los resultados.</a><br><br>";
			$mensaje .= $obj_sou->confidencial;

			$asunto = 'Reporte de Importación de Archivo de Valoraciones';
		
			$enviado=$obj_fun->enviar_email($cor_pro,$asunto,$mensaje);
		}
		$obj_bd->bd_desconectar();
		$obj_bd1->bd_desconectar();
		$obj_bd2->bd_desconectar();
		$obj_bd3->bd_desconectar();
		$obj_bd4->bd_desconectar();

		/*print "<script>if(confirm('Desea descargar el informe de la subida del archivo?')){
					  if(navigator.appName.indexOf('Microsoft Internet Explorer') !=-1)
					  {
						  window.location='download.php?c=".$carpeta."&a=".$archivo_plano."';
					  }
					  else
					  {
						  if(!window.open('download.php?c=".$carpeta."&a=".$archivo_plano."','','toolbar=no'))
						  {
						  		alert('Las ventanas emergentes o POPUPS en este navegador están bloqueadas, por favor active las ventanas emergentes y reintente de nuevo.')
						  };
					   }
					}
					</script>";*/
	}
}
echo json_encode(array('count' => $count,'estado' => $estado));
?>