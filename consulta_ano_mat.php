<?php
$ano_mat = "";
$val_pen = 0;
$mes_ant = "";
$dia_lim = "";
$cre_cue = "";
$cue_cob = "";
$val_otr = 0;
$mat_otr = "";
$cod_est = $_GET['cod_est'];
$ult_mes_pen=$_GET['um'];
$tip=$_GET['tip'];
$mensaje = "";
$mat_det = "";
$cod_otr= "";

date_default_timezone_set("America/Bogota");
$hor=date('H:i', time());
$fec=date('Y-m-d', time());
$ano_act=date('Y', time());
$mes_act=date('m', time());

require ("class/class.php");

$obj_fun= new functions();

function generar_cartera_estudiante($ano_ant, $mes_ant, $cod_est, $crear_cuenta){
	@session_start();
	$nom=$_SESSION['nom_usu'];
    date_default_timezone_set("America/Bogota");

    $hor=date('H:i', time());
    $fec=date('Y-m-d', time());
    $ano=date('Y', time());
    $mes=date('m', time());      //****
	$mes_anterior = $mes - 1;

    if(isset($_SERVER["HTTP_X_FORWARDED_FOR"])){ 
        $ip1=$_SERVER['REMOTE_ADDR']; 
        $ip2=$_SERVER['HTTP_X_FORWARDED_FOR']; 
    }else{ 
        $ip1=$_SERVER['REMOTE_ADDR'];
        $ip2="";
    }

    $obj_fun= new functions();

    $obj_bd = new data ();
    $obj_bd->bd_base($obj_bd->bdatos_car);
    $obj_bd1 = new data ();
    $obj_bd1->bd_base($obj_bd1->bdatos_car);
    $obj_bd2 = new data ();
    $obj_bd2->bd_base($obj_bd2->bdatos_car);
    $obj_bd3 = new data ();
    $obj_bd3->bd_base($obj_bd3->bdatos_car);
    $obj_bd4 = new data ();
    $obj_bd4->bd_base($obj_bd4->bdatos_car);
    $obj_bd5 = new data();
    $obj_bd5->bd_base($obj_bd5->bdatos_car);
    $obj_bd6 = new data();
    $obj_bd6->bd_base($obj_bd6->bdatos_car);

    $apl_may_des='';

    $obj_bd->bd_consultar("select * from m10t");
    if ($obj_bd->numregistros > 0){
        $r = $obj_bd->bd_extraer();
        $dia_lim=($r['cp0']);
        $apl_may_des=$r['cp1'];
    }
    if (strpos(@ini_get('disable_functions'), 'set_time_limit') === false) {
        @set_time_limit(3600);
    }
    $p_m=$mes_ant;
    $u_m=$mes_ant;

    $id_cue="";
    $informacion="";

    $obj_bd->bd_consultar("Select * from m02t where (cp0=".$cod_est.") order by id DESC");
    if ($obj_bd->numregistros!=0){
        $r = $obj_bd->bd_extraer();

        $g = ($r['cp5']);
        $g1=explode("-", $g);
        
	    $nivel=($g1[0]);
	    $valor=0;

	    $sql = "select gru, niv from m03t where (gru='".$g."') order by niv, gru";
	    $obj_bd_acad = new data ();
		$obj_bd_acad->bd_base($obj_bd_acad->bdatos_pacad.$ano_ant);
		$obj_bd_acad->bd_consultar($sql,"No");

		if ($obj_bd_acad->numregistros > 0){
			$r8 = $obj_bd_acad->bd_extraer();
			$val_niv=($r8['niv']);

		    $obj_bd2->bd_consultar("select * from m11t where cp0='$nivel'");
		    if ($obj_bd2->numregistros > 0){
		        $r2 = $obj_bd2->bd_extraer();

		        $mat_cod_otr=array();
		        $mat_des_otr=array();
		        $mat_val_otr=array();
		        $mat_puc_otr_db=array();
		        $mat_puc_otr_cc1=array();
		        $mat_puc_otr_cc2=array();
		        $mat_puc_otr_cr=array();
		        $mat_puc_otr_db_ant=array();

		        $val_otr=0;
		        $mat_otr="";
		        $obj_bd3->bd_consultar("select * from m20t");
		        if ($obj_bd3->numregistros > 0){
		            $iotr=0;
		            while($iotr<$obj_bd3->numregistros){
		                $r_otr = $obj_bd3->bd_extraer();

		                $obj_bd4->bd_consultar("select * from m25t where cp0='{$r_otr['cp0']}' and cp1='$nivel'");
		                if ($obj_bd4->numregistros > 0){
		                    $r_otr4 = $obj_bd4->bd_extraer();

		                    $obj_bd2->bd_consultar("select * from m21t where cp0='$nivel' and cp1='{$r_otr['cp0']}'");
		                    if ($obj_bd2->numregistros > 0){
		                        $r_otr1 = $obj_bd2->bd_extraer();

		                        $obj_bd2->bd_consultar("select * from m22t where cp1='{$r_otr1['cp1']}' and cp2='{$r['cp0']}'");
		                        if ($obj_bd2->numregistros > 0){
		                            $r_otr2 = $obj_bd2->bd_extraer();
		                            $val_otr+=($r_otr2['cp3']);
		                            $mat_cod_otr[]=$r_otr2['cp1'];
		                            $mat_des_otr[]=$r_otr['cp1'];
		                            $mat_val_otr[]=$r_otr2['cp3'];
		                            $mat_puc_otr_db[]=$r_otr4['cp2'];
		                            $mat_puc_otr_cc1[]=$r_otr4['cp3'];
		                            $mat_puc_otr_cc2[]=$r_otr4['cp4'];
		                            $mat_puc_otr_cr[]=$r_otr4['cp5'];
		                            $mat_puc_otr_db_ant[]=$r_otr4['cp6'];

		                            $reg_otr=$r_otr2['cp1']."-".$r_otr['cp1']."-".$r_otr2['cp3']."-".$r_otr2['cp3'];
									$mat_otr.=$reg_otr."~";

		                        }else{
		                            $val_otr+=($r_otr1['cp2']);
		                            $mat_cod_otr[]=$r_otr1['cp1'];
		                            $mat_des_otr[]=$r_otr['cp1'];
		                            $mat_val_otr[]=$r_otr1['cp2'];
		                            $mat_puc_otr_db[]=$r_otr4['cp2'];
		                            $mat_puc_otr_cc1[]=$r_otr4['cp3'];
		                            $mat_puc_otr_cc2[]=$r_otr4['cp4'];
		                            $mat_puc_otr_cr[]=$r_otr4['cp5'];
		                            $mat_puc_otr_db_ant[]=$r_otr4['cp6'];

		                            $reg_otr=$r_otr1['cp1']."-".$r_otr['cp1']."-".$r_otr1['cp2']."-".$r_otr1['cp2'];
									$mat_otr.=$reg_otr."~";
		                        }
		                    }else{
		                        $obj_bd2->bd_consultar("select * from m22t where cp1='{$r_otr['cp0']}' and cp2='{$r['cp0']}'");
		                        if ($obj_bd2->numregistros > 0){
		                            $r_otr2 = $obj_bd2->bd_extraer();
		                            $val_otr+=($r_otr2['cp3']);
		                            $mat_cod_otr[]=$r_otr2['cp1'];
		                            $mat_des_otr[]=$r_otr['cp1'];
		                            $mat_val_otr[]=$r_otr2['cp3'];
		                            $mat_puc_otr_db[]=$r_otr4['cp2'];
		                            $mat_puc_otr_cc1[]=$r_otr4['cp3'];
		                            $mat_puc_otr_cc2[]=$r_otr4['cp4'];
		                            $mat_puc_otr_cr[]=$r_otr4['cp5'];
		                            $mat_puc_otr_db_ant[]=$r_otr4['cp6'];

		                            $reg_otr=$r_otr2['cp1']."-".$r_otr['cp1']."-".$r_otr2['cp3']."-".$r_otr2['cp3'];
									$mat_otr.=$reg_otr."~";
		                        }
		                    }

		                }
		                $iotr++;
		            }
		        }
		        
		        $tot_nov_s_r=0;
		        $tot_nov_c_r=0;

		        $mat_cod_nov=array();
		        $mat_des_nov=array();
		        $mat_val_nov=array();
		        $mat_aut_nov=array();
		        $mat_con_nov=array();
				$mat_val_nov_cr=array();
				$mat_cue_nov=array();

				$cue_nov = "";

		        $obj_bd3->bd_consultar("select * from m12t where (cp3='1') and (cp6<='".$val_niv."') and (cp7>='".$val_niv."') order by cp0");
		        if($obj_bd3->numregistros > 0){
		            $inov=0;
		            while($inov<$obj_bd3->numregistros){
		                $r3 = $obj_bd3->bd_extraer();

		                $obj_bd4->bd_consultar("select * from m33t where cp1='{$r3['cp0']}' and cp0='{$r['cp0']}'","No");   //*
						if ($obj_bd4->numregistros == 0){
							if($r3['cp8']=="1"){
								//si depende de estar a paz y salvo
								if($mes_anterior>=2){
									$sql = "select id, cp38 from v01t where (cp0='P') and (cp1='{$r['cp0']}') and (cp4='".$ano_ant."') and (cp5='$mes_anterior')";
							   		$obj_bd4->bd_consultar($sql,"No");   //*
									if ($obj_bd4->numregistros > 0){
										$r_v01t = $obj_bd4->bd_extraer();

										$fec_pag = $r_v01t['cp38'];
										if($fec_pag=='0000-00-00'){
											goto no_descontar;
										}else{
											$ult_dia_mes = date('Y-m-d',strtotime($ano_ant.'-'.$mes_anterior.'-'.$obj_fun->ultimo_dia($mes_anterior,$ano_ant)));
											if($fec_pag>$ult_dia_mes){
												goto no_descontar;
											}
										}
									}
								}
							}

			                $mat_cod_nov[]=$r3['cp0'];
			                $mat_des_nov[]=$r3['cp1'];
			                $mat_tip_nov[]=$r3['cp4'];
							$mat_cue_nov[]=$r3['cp5'];    //***
							$cue_nov=$r3['cp5'];
							$mat_con_nov[]=$r3['cp8'];
			                if(($r3['cp2'])<=1){
			                    $v=(($r2['cp1'])*($r3['cp2']));
			                    $tot_nov_s_r+=$obj_fun->redondear($v,0);
			                    $mat_val_nov[]=($obj_fun->redondear($v,0));
			                    $v=(($r2['cp2'])*($r3['cp2']));
								$tot_nov_c_r=$obj_fun->redondear($v,0);
			                }else{
			                    $tot_nov_s_r+=($r3['cp2']);
			                    $mat_val_nov[]=$r3['cp2'];
			                    $tot_nov_c_r+=($r3['cp2']);
								$v=($r3['cp2']);
			                }
			                $mat_val_nov_cr[]=($obj_fun->redondear($v,0));
			                $mat_aut_nov[]=("1");
no_descontar:												
						}
		                $inov++;
		            }
		        }
		        $obj_bd3->bd_consultar("select * from v04t where (cp0='{$r['cp0']}')");
		        if($obj_bd3->numregistros > 0){
		            $r3 = $obj_bd3->bd_extraer();
		            $mat_cod_nov[]=$r3['cp1'];
		            $obj_bd4->bd_consultar("select * from m12t where (cp0='{$r3['cp1']}')");
		            if($obj_bd4->numregistros > 0){
		                $r4 = $obj_bd4->bd_extraer();
		                $mat_des_nov[]=$r4['cp1'];
		                $mat_cue_nov[]=$r4['cp5'];
		                $cue_nov=$r4['cp5'];
		            }else{
		                $mat_des_nov[]="Descuento";
		                $mat_cue_nov[]="";
		            }
		            if(($r3['cp2'])<=1){
		                $v=(($r2['cp1'])*($r3['cp2']));
		                $tot_nov_s_r+=$obj_fun->redondear($v,0);
		                $mat_val_nov[]=($obj_fun->redondear($v,0));

		                $v=(($r2['cp2'])*($r3['cp2']));
		                $tot_nov_c_r+=$obj_fun->redondear($v,0);
		                $mat_val_nov_cr[]=($obj_fun->redondear($v,0));
		            }else{
		                $tot_nov_s_r+=($r3['cp2']);
		                $mat_val_nov[]=$r3['cp2'];
		                $tot_nov_c_r+=($r3['cp2']);
		                $mat_val_nov_cr[]=$r3['cp2'];
		            }
		            $mat_aut_nov[]="";
		            $mat_con_nov[]="";
		        }

		        if(!empty($mat_cod_nov)){
		        	if(count($mat_cod_nov)>1){
						if($apl_may_des=='1'){
							$may_des=0;
							$pos_may_des=0;
							foreach ($mat_val_nov as $key => $descuento) {
								if($descuento>$may_des){
									$pos_may_des = $key;
								}
							}
							$cod_des = $mat_cod_nov[$pos_may_des];
							$des_nov = $mat_des_nov[$pos_may_des];
							$val_nov = $mat_val_nov[$pos_may_des];
							$aut_nov = $mat_aut_nov[$pos_may_des];
							$con_nov = $mat_con_nov[$pos_may_des];
							$val_nov_cr = $mat_val_nov_cr[$pos_may_des];
							$cue_nov = $mat_cue_nov[$pos_may_des];

							$mat_cod_nov=array();
							$mat_des_nov=array();
							$mat_val_nov=array();
							$mat_aut_nov=array();
							$mat_con_nov=array();
							$mat_val_nov_cr=array();
							$mat_cue_nov=array();

							$mat_cod_nov[] = $cod_des;
							$mat_des_nov[] = $des_nov;
							$mat_val_nov[] = $val_nov;
							$mat_aut_nov[] = $aut_nov;
							$mat_con_nov[] = $con_nov;
							$mat_val_nov_cr[] = $val_nov_cr;
							$mat_cue_nov[] = $cue_nov;

							$tot_nov_s_r=$val_nov;
							$tot_nov_c_r=$val_nov_cr;
						}
					}
				}

		        $n_s_r=($tot_nov_s_r);
		        $n_c_r=($tot_nov_c_r);

		        $sal_ant=0; 
		        for($i=$p_m;$i<=$u_m;$i++){
		            $crear=1;
		                    
		            $obj_bd4->bd_consultar("select * from v01t where (cp0='P') and (cp1='".$r['cp0']."') and (cp4='".($ano_ant)."') and (cp5='".($i)."') and (cp32='0')");
		            if ($obj_bd4->numregistros > 0){
		                $r4 = $obj_bd4->bd_extraer();
		                $cp9=(($r2['cp1'])+$val_otr-($n_s_r));                          
		                $cp12=(($r2['cp2'])+$val_otr);
		                if($r4['cp27']!="0"){
		                    $crear=0;
		                }else{                          
		                    if($r4['cp23']=="0"){
		                        if(($r4['cp9']==$cp9)&&($r4['cp12']==$cp12)){
		                            $crear=0;
		                        }else{
		                            $crear=2;
		                        }
		                    }else{
		                        $crear=0;
		                        //aquí iría el caso de que tenga solamente un abono !!
		                        if(($r4['cp23'])>=($r4['cp9'])){
		                            $crear=0;
		                        }else{
		                            //aquí iría el caso de que tenga solamente un abono !!
		                            if(($r4['cp9']==$cp9)&&($r4['cp12']==$cp12)){
		                                $crear=0;
		                            }else{
		                                $crear=2;
		                            }
		                        }
		                    }
		                }
		            }
		            $log = "[".$fec.", ".$hor."] --> crear:".$crear."\n";
					file_put_contents('log_con_ano_mat.log', $log, FILE_APPEND);  
		            if($crear==1){
		                $fec_lim=date('Y-m-d', strtotime($ano_ant."-".$i."-".$dia_lim));
		                for($m=0;$m<=23;$m++){
		                    $cp[$m]="";
		                }
		                $cp[0]=("P");
		                $cp[1]=$r['cp0'];
		                $cp[2]=($r['cp5']);
		                $cp[3]=($nivel);
		                $cp[4]=($ano_ant);
		                $cp[5]=($i);
		                if($r['cp26']==''){
		                    $cp[6]=$r2['cp1'];
		                    $cp[7]=($val_otr);
		                    $cp[8]=$n_s_r;
		                }else{
		                    $cp[6]=(($r2['cp1'])-($n_s_r));
		                    $cp[7]=($val_otr);
		                    $cp[8]="";
		                }
		                $cp[9]=(($cp[6])+($cp[7])-($cp[8]));
		                $cp[10]=(($cp[9]));
		                $cp[11]=($fec_lim);
		                if($r['cp26']==''){
		                    $cp[12]=(($r2['cp2'])+$val_otr);
		                    $cp[13]=($val_otr);
		                    $cp[14]=$n_c_r;
		                }else{
		                    $cp[12]=(($r2['cp2'])+$val_otr-($n_s_r));
		                    $cp[13]=($val_otr);
		                    $cp[14]="";
		                }
		                $cp[15]=(($cp[12])-($cp[14]));
		                $cp[16]=(($cp[15])+$sal_ant);
		                $cp[17]=($fec);
		                $cp[18]=($hor);
		                $cp[19]=($nom);
		                $cp[20]=($ip1);
		                $cp[21]=($ip2);
		                $cp[22]="";
		                $cp[23]="";
		                $cp[24]="0";
	                    $cp[25]="0";
	                    $cp[26]="";
	                    $cp[27]="0";
	                    $cp[28]="0000-00-00";
	                    $cp[29]="00:00";
	                    $cp[30]="";
	                    $cp[31]="";
	                    $cp[32]="0";
	                    $cp[33]="0000-00-00";
	                    $cp[34]="00:00";
	                    $cp[35]="";
	                    $cp[36]="";
	                    $cp[37]=$cue_nov;
	                    $cp[38]="0000-00-00";
	                    $cp[39]="";
	                    $cp[40]="1";

		                if($crear_cuenta==""){
		                	$obj_bd4->bd_guardar("v01t",$cp);
		                
			                $obj_bd5->bd_consultar("select * from v01t where (cp19='{$nom}') order by id DESC");
			                if($obj_bd5->numregistros > 0){
			                    $r5 = $obj_bd5->bd_extraer();
			                    $id_cue = $r5['id'];
			                
			                    $cp1[0]=$r['cp0'];
			                    $cp1[1]=(trim(($r["cp1"])." ".($r["cp2"])." ".($r["cp3"])." ".($r["cp4"])));
			                    $cp1[2]=($fec);
			                    $cp1[3]=("+");
			                    $cp1[4]=($r5['id']);
			                    $cp1[5]=$cp[0];
			                    $cp1[6]=("");
			                    $cp1[7]=("Pensión mes de ".$obj_fun->mes_texto($i)." de ".$ano_ant);
			                    $cp1[8]=$cp[9];
			                    $cp1[9]=$cp[9];
			                    $cp1[10]=$cp[11];
			                    $cp1[11]=($ano_ant);

			                    $obj_bd4->bd_guardar("v09t",$cp1);

			                    for($inov=0;$inov<count($mat_cod_nov);$inov++){
			                        if($mat_val_nov[$inov]!=""){
			                            $cp2[0]=($r5['id']);
			                            $cp2[1]=$mat_cod_nov[$inov];
			                            $cp2[2]=$mat_des_nov[$inov];
			                            $cp2[3]=$mat_val_nov[$inov];
			                            $cp2[4]=$mat_aut_nov[$inov];
			                            $cp2[5]=$mat_con_nov[$inov];
										$cp2[6]=$mat_val_nov_cr[$inov];
										$cp2[7]=$mat_cue_nov[$inov];
			                            $obj_bd4->bd_guardar("v26t",$cp2);
			                        }
			                    }

			                    for($iotr=0;$iotr<count($mat_cod_otr);$iotr++){
			                        if($mat_val_otr[$iotr]!="0"){
			                            $cp2[0]=($r5['id']);
			                            $cp2[1]=$mat_cod_otr[$iotr];
			                            $cp2[2]=$mat_des_otr[$iotr];
			                            $cp2[3]=$mat_val_otr[$iotr];
			                            $cp2[4]=$mat_puc_otr_cr[$iotr];
			                            $cp2[5]=$mat_puc_otr_db[$iotr];
			                            $cp2[6]=$mat_puc_otr_cc1[$iotr];
			                            $cp2[7]=$mat_puc_otr_cc2[$iotr];
			                            $cp2[8]=$mat_val_otr[$iotr];
			                            $cp2[9]=$mat_puc_otr_db_ant[$iotr];

			                            $obj_bd4->bd_guardar("v21t",$cp2);
			                        }
			                    }
			                }
			            }
		            }                 
		        }
		    }
		}
    }
    if($fec<=$fec_lim){
	    $informacion=$id_cue.";".$cp[10].";".$cp[7].";".$mat_otr;
	}else{
	    $informacion=$id_cue.";".$cp[16].";".$cp[7].";".$mat_otr;		
	}
    return $informacion;
}


$obj_car = new data();
$obj_car->bd_base($obj_car->bdatos_car);
$obj_car2 = new data();
$obj_car2->bd_base($obj_car->bdatos_car);

$obj_car->bd_consultar("SELECT * from v01t where (cp0='M') and (cp1='{$cod_est}') order by cp4 DESC");
if ($obj_car->numregistros > 0){
	$registro = $obj_car->bd_extraer();
	$ano_mat = $registro['cp4'];
	$gru = $registro['cp2'];
	$mat_niv = explode("-",$gru);
	$nivel = $mat_niv['0'];
	$saldo = $registro['cp10'];
	
	$obj_car->bd_consultar("SELECT * from m10t");
	if ($obj_car->numregistros > 0)
	{
		$registro = $obj_car->bd_extraer();
		$dia_lim = $registro['cp0'];
	}
	$val_pen = 0;
	$val_otr=0;
    
	if($saldo!=0){
		$cre_cue="1";
		if($ult_mes_pen==0){
			//no hay ninguna pension
			if($ano_act<$ano_mat){
				$mes_ant=2;
			}else{
				if($mes_act==1){
					$mes_ant=2;
				}else{
					if($mes_act<=11){
						$mes_ant=intval($mes_act);
					}
				}
			}
		}else{
			$mes_ant=$ult_mes_pen + 1;
		}
	}else{
		if($ult_mes_pen==0){
			//no hay ninguna pension
			if($ano_act<$ano_mat){
				$mes_ant=2;
			}else{
				if($mes_act==1){
					$mes_ant=2;
				}else{
					if($tip=='_pen_'){
						$log = "Aqui";
						file_put_contents("log_ano_mat.log",$log, FILE_APPEND);
						$obj_car->bd_consultar("SELECT * from v01t where (cp0='P') and (cp1='{$cod_est}') and (cp4='$ano_mat') and ((cp10='0') and (cp16='0')) order by cp5 DESC");
						if ($obj_car->numregistros > 0){
							$registro = $obj_car->bd_extraer();
							$ult_mes = $registro['cp5'];
							$mes_ant=$ult_mes + 1;
						}else{
							if($mes_act<=11){
								$mes_ant=intval($mes_act);
							}
						}
					}else{
						$obj_car->bd_consultar("SELECT * from v01t where (cp0='O') and (cp1='{$cod_est}') and (cp4='$ano_mat') and ((cp10!='0') OR (cp16!='0')) order by cp5");
						if ($obj_car->numregistros > 0){
							$registro = $obj_car->bd_extraer();
							$mes_ant = $registro['cp5'];
						}
					}
				}
			}
		}else{
			$mes_ant=$ult_mes_pen + 1;
		}
	}	
	if($mes_ant!=""){
		if($mes_ant<=11){
			if($tip=='_pen_'){
				$obj_car->bd_consultar("SELECT * from v01t where (cp0='P') and (cp1='{$cod_est}') and (cp4='$ano_mat') and (cp5='$mes_ant') order by cp5 DESC");
				if ($obj_car->numregistros > 0)
				{
					$registro = $obj_car->bd_extraer();
					$cue_cob = $registro['id'];
					$val_pen = $registro['cp10'];
					
					$obj_car->bd_consultar("SELECT * from v21t where (cp0='$cue_cob') order by id");
					if ($obj_car->numregistros > 0)
					{
						$iotr=0;
		                while($iotr<$obj_car->numregistros){
		                    $r_otr = $obj_car->bd_extraer();
							$reg_otr =$r_otr['cp1']."-".$r_otr['cp2']."-".$r_otr['cp3']."-".$r_otr['cp8'];
							$mat_otr.=$reg_otr."~";
							$val_otr += $r_otr['cp3'];
							$iotr++;
						}
					}
				}else{
					$log = "[".$fec.", ".$hor."] ano_mat:".$ano_mat.", mes_ant:".$mes_ant.", cod_est:".$cod_est.", cre_cue:".$cre_cue."\n";
					file_put_contents('log_con_ano_mat.log', $log, FILE_APPEND);

					$informe = generar_cartera_estudiante($ano_mat, $mes_ant, $cod_est, $cre_cue);
					$mat_informe = explode(";",$informe);
					$log = "[".$fec.", ".$hor."] informe:".$informe."\n";
					file_put_contents('log_con_ano_mat.log', $log, FILE_APPEND);
					
					$cue_cob =$mat_informe[0];
					$val_pen =$mat_informe[1];
					$val_otr =$mat_informe[2];
					$mat_otr =$mat_informe[3];
				}
			}else{
				$obj_car->bd_consultar("SELECT * from v01t where (cp0='O') and (cp1='{$cod_est}') and (cp4='$ano_mat') and (cp5='$mes_ant') order by cp5, id DESC");
				if ($obj_car->numregistros > 0)
				{
					$io=0;
	                while($io<$obj_car->numregistros){
						$registro = $obj_car->bd_extraer();
						$cue_cob = $registro['id'];
						$val_pen = $registro['cp10'];
						$cod_otr = $registro['cp22'];

						$obj_car2->bd_consultar("SELECT * from m09t where (cp0='{$registro['cp22']}')");
						if ($obj_car2->numregistros > 0)
						{
							$r_otr = $obj_car2->bd_extraer();
							$mat_det.=$r_otr['cp1'];
						}
						
						$io++;
					}
				}else{
					$mes_ant="";
				}
			}
			
		}
	}
}else{
	$mensaje = "Aún no posee matrícula en la Institución";
}

$texto=$ano_mat.";".$val_pen.";".$mes_ant.";".$dia_lim.";".$cre_cue.";".$cue_cob.";".$val_otr.";".$mat_otr.";".$mensaje.";".$mat_det.";".$cod_otr;

print $texto;
?>