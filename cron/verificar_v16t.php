<?php

date_default_timezone_set("America/Bogota");
$hor=date('h:i', time());
$fec=date('Y-m-d', time());

$var_cp=explode(";",$_REQUEST['cp']);

$per=$var_cp[0];
$niv_ini=$var_cp[1];
$modificar=$_REQUEST['m'];

if(file_exists("log_verificar_v16t.log")){
    unlink("log_verificar_v16t.log");
}

/*$niv_gru=-4;

if(file_exists("log_id_gru.log")){
	$niv_gru = file_get_contents("log_id_gru.log");
	$log = "[".$fec."][".$hor."] niv:".$niv_gru."\n";
	file_put_contents('log_verificar_v16t.log', $log, FILE_APPEND);
}*/

$niv_max = $niv_ini + 3;

@session_start();
$_SESSION['ie']='sal';
require('../class_'.$_SESSION['ie'].'/sources.php');
require('../class/functions.php');
require('../class/data.php');
$obj_sou= new sources();



$obj_bd = new data();  //estudiantes
$obj_bd1 = new data();
$obj_bd2 = new data ();
$obj_bd3 = new data ();  //cierre de periodo
$obj_bd4 = new data ();
$obj_bd5 = new data ();


$consulta="SELECT gru, niv FROM m03t WHERE (niv>='".$niv_ini."') and (niv<='".$niv_max."') ORDER BY niv, gru";	
$log = "[".$fec."][".$hor."] consulta:".$consulta."\n";
file_put_contents('log_verificar_v16t.log', $log, FILE_APPEND);	

$obj_bd4->bd_consultar($consulta,"no");
if ($obj_bd4->numregistros>0)
{			
	$i4=0;
	while($i4<$obj_bd4->numregistros){
		$registro4 = $obj_bd4->bd_extraer();
		$niv = $registro4['niv'];
		$gru=$registro4['gru'];

		$log = "[".$fec."][".$hor."] Gru:".$gru."\n";
		file_put_contents('log_verificar_v16t.log', $log, FILE_APPEND);

		$consulta="";
		$can_mat_asi=0;
		$mat_are = array();
		$mat_des_are = array();
		$mat_asi = array();
		$mat_des_asi = array();
		$mat_por = array();
		$mat_val_des = array();
		$mat_agr_con = array();
		$consulta=("SELECT gru, m04t.cod, m04t.des, cod_asi, m05t.des, m05t.agr_con FROM ((v10t_".$per." INNER JOIN m05t ON v10t_".$per.".cod_asi=m05t.cod) INNER JOIN m04t ON m04t.cod=m05t.cod_are) WHERE (gru='$gru') GROUP BY gru, m04t.cod, m04t.des, cod_asi, m05t.des, m05t.agr_con ORDER BY m04t.cod, m05t.cod");		
			
		$obj_bd5->bd_consultar($consulta,"no");
		if ($obj_bd5->numregistros>0)
		{			
			$i1=0;
			while($i1<$obj_bd5->numregistros){
				$registro5 = $obj_bd5->bd_extraer();
				$mat_are[]=$registro5[1];
				$mat_des_are[]=substr(utf8_decode($registro5[2]),0,22);
				$mat_asi[]=$registro5['cod_asi'];
				$mat_des_asi[]=substr(utf8_decode($registro5[4]),0,22);
				$mat_por[]=0;
				$mat_val_des[]=array(0,0,0,0);
				$mat_agr_con[]=$registro5[5];
				if($registro5[5]=='1'){
					if($ult_are!=$registro5[1]){
						$can_mat_asi++;
					}
				}else{
					$can_mat_asi++;				
				}
				$ult_are=$registro5[1];
				$i1++;
			}
		}

		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();

		$per_act=$obj_sou->buscar_periodo();

		if(($per==$per_act)||($per==5)){
			$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est, m03t.niv, per_pro_ant FROM (m10t INNER JOIN m03t ON m10t.gru=m03t.gru) where (m10t.gru='$gru') and (mat='1') and (can='') order by ape_est, nom_est","no");
		}else{
			$listado=array();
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
			$fondo=false;
			while ($i<$obj_bd->numregistros)
			{
				if(($per==$per_act)||($per==5)){
					$registro=$obj_bd->bd_extraer();
				}else{
					$registro=$listado[$i];
				}
				$cod_est=$registro[0];
				$niv=$registro[3];
				if($niv<0){
					$niv=abs($niv);
					$niv="_".$niv;
				}	
				$per_pro_ant=$registro[4];
				$per_ini = $per_pro_ant + 1;	

				$sp=0;
				$n_a=0;
				$can_asi_des_baj=0;
				$cal_req=0;
				$ult_are1 = "";
				$ult_val_agr_con=0;
				$ult_k = 0;
				for($k=0;$k<count($mat_asi);$k++){
					$tpor=0;
					$cod_asi=$mat_asi[$k];
						
					$obj_bd2->bd_consultar("SELECT cod_est, val_not, por_acu FROM (v30t_".$per.") WHERE (cod_asi='{$mat_asi[$k]}') and (cod_est='$cod_est')","false");
					if ($obj_bd2->numregistros > 0){
						$registro2=$obj_bd2->bd_extraer();
						$p=($registro2["val_not"]);
						$por=$registro2["por_acu"];
						$tpor+=$por;
						if($tpor>$mat_por[$k]){
							$mat_por[$k]=$tpor;
						}
						$sp+=$p;
						$n_a++;
					}else{
						$obj_bd2->bd_consultar("SELECT v05t.ced_mae, cod_est, id_not, val_not, v05t.por FROM (v10t_".$per." INNER JOIN v05t ON v10t_".$per.".id_not=v05t.id) WHERE (v10t_".$per.".cod_asi='{$mat_asi[$k]}') and (v10t_".$per.".cod_est='$cod_est')","false");
						if ($obj_bd2->numregistros > 0){
							$s=0;
							$j=1;
							while ($j<=$obj_bd2->numregistros)
							{
								$registro2=$obj_bd2->bd_extraer();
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
								if($tpor>$mat_por[$k]){
									$mat_por[$k]=$tpor;
								}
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
						$cal_req=1;
						$obj_bd3->bd_consultar("SELECT * FROM v16t_".$per." WHERE (cod_asi='{$mat_asi[$k]}') and (cod_est='$cod_est')","false");
						if ($obj_bd3->numregistros == 0){
							$log = "---> Cod_est : ".$cod_est.", cod_asi: ".$mat_asi[$k].", val_not: ".$p." NO EXISTE\n";
							file_put_contents('log_verificar_v16t.log', $log, FILE_APPEND);
						}else{
							$registro3 = $obj_bd3->bd_extraer();					
							$val_not_ant = $registro3['val_not'];
							if($val_not_ant!=$p){
								$log = "[".$fec."][".$hor."] ---> Cod_est : ".$cod_est.", cod_asi: ".$mat_asi[$k].", des_asi: ".$mat_des_asi[$k].", val_not: ".$p.", val_not_ant : ".$val_not_ant."\n";
								file_put_contents('log_verificar_v16t.log', $log, FILE_APPEND);

								if($modificar=='1'){
									$condicion = "(cod_asi='{$mat_asi[$k]}') and (cod_est='$cod_est')";
									$valores = "val_not='$p'";
									$obj_bd3->bd_modificar_cond('v16t_'.$per,$valores,$condicion,"false");

									//Buscamos el area al que pertenece la asignatura
									$obj_bd1->bd_consultar("SELECT cod_are FROM m05t WHERE cod='$cod_asi' LIMIT 1","false");
									if ($obj_bd1->numregistros > 0){
										$registro1=$obj_bd1->bd_extraer();
										$cod_are=$registro1[0];
										//Buscamos las definitivas de cada una de las asignaturas con su respectiva intensidad horaria y calculamos la definitiva del área
										$obj_bd1->bd_consultar("SELECT cod, n".$niv." FROM m05t WHERE (cod_are='{$cod_are}') and (n".$niv."!='0')","false");
										if ($obj_bd1->numregistros > 0){
											$x=0;
											$sum_not=0;
											$sum_not_pue=0;
											$tot_hor=0;
											$por_are=100;
											while($x<$obj_bd1->numregistros){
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
												$x++;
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
													$x=0;
													$sum_are=0;
													$sum_are_pue=0;
													$tot_are=0;
													while($x<$obj_bd1->numregistros){
														$registro1=$obj_bd1->bd_extraer();
														$cal_pro=$registro1['cal_pro'];
														if($cal_pro=='1'){
															$sum_are+=($registro1['val_not']);
															$sum_are_pue+=$registro1['pro_pue'];
															$tot_are++;
														}
														$x++;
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
											}
										}
									}
								}
							}
						}
					}
					
					$ult_are1 = $mat_are[$k];
				}
				
				$i+=1;
			}
			if($modificar=='1'){
				$obj_bd1->bd_consultar("SELECT * FROM v29t_".$per." WHERE (gru='{$gru}') ORDER BY pro_pue DESC","false");
				if ($obj_bd1->numregistros > 0){
					$k=1;
					$ult_pro=0;
					$num=0;
					while($k<=$obj_bd1->numregistros){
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

						$k++;
					}
				}
			}
		}
		$log = $niv;
		file_put_contents('log_id_gru.log', $log);
		
		$i4++;
	}
}

$obj_bd->bd_desconectar();  //estudiantes
$obj_bd1->bd_desconectar();
$obj_bd2->bd_desconectar();
$obj_bd3->bd_desconectar();  //cierre de periodo
$obj_bd4->bd_desconectar();  //cierre de periodo
$obj_bd5->bd_desconectar();  //cierre de periodo

?>