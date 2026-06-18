<?php
@session_start();
require('../class_'.$_SESSION['ie'].'/sources.php');
require('../class/functions.php');
require('../class/data.php');
$obj_sou= new sources();
define('FPDF_FONTPATH',$obj_sou->font_pad_fpdf);
require('fpdf.php');

class PDF extends FPDF
{
//Cabecera de página
	var $mat_id_not;
	var $anc_nom;
	var $mat_asi;
	var $mat_des_asi;
	var $mat_por;
	var $mat_are;
	var $mat_des_are;
	var $mat_are_cal_pro;
	var $mat_val_des;
	var $mat_ih;
	var $rea_cie_are;
	var $rea_cie_asi;
	var $consulta;
	var $est;
	var $num_est;
	var $niv;


	function Header()
	{
	    //Logo
	    @session_start();
	    $obj_sou= new sources();
	    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',10,10,25);
	    //Arial bold 8
	   
	    //Movernos a la derecha
		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());

		$var_cp=explode(";",$_REQUEST['cp']);

		$per=$var_cp[0];
		$gru=$var_cp[1];

	    //Título
	    $this->SetFont('helvetica','B',12);
	    $reg_sgc="";
	    $obj_bd = new data ();
	    $obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("SELECT * from c03t where (ins='{$_SESSION['ie']}') and (nom_arc='".basename( __FILE__ )."') AND (pla='0')");
		if ($obj_bd->numregistros>0)
		{
			$registro=$obj_bd->bd_extraer();
			$reg_sgc=$registro['reg_sgc'];
		}
	    
	    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion),0,1,'R');
	    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion2),0,1,'R');
	    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion3),0,1,'R');
	    $this->Cell(20,5,$reg_sgc,0,1,'C');
	    //Salto de línea
	    $this->Ln(5);
	    
		$ano=$_SESSION['ano_lec'];
		$this->Cell(0,5,'CONDENSADO DE VALORACIONES',0,1,'C');
		$this->Cell(0,5,'POR ÁREAS '.$ano,0,1,'C');
		$this->SetFont('helvetica','',8);
		$this->Cell(0,4,'Fecha de impresión: '.$fec." hora: ".$hor,0,1,'R');
		$this->Ln(5);
		if($this->est<=$this->num_est){
			$this->SetFillColor(240,240,240);
			$this->SetFont('helvetica','B',10);
			$this->Cell(17,6,'GRADO',1,0,'C',true);
			$this->Cell(20,6,$gru,1,0,'C');
			$this->Cell(20,6,'Período',1,0,'C',true);
			if($per==5){
				$this->Cell(0,6,"Final del Año",'1',0,'L');
			}else{
				$this->Cell(0,6,$per,'1',0,'L');
			}
			$mar_izq=$this->Getx();
			$this->Ln();
			$this->SetFont('helvetica','B',8);

			$this->anc_nom=(($mar_izq-7-10-10-(count($this->mat_are)+2)*7));
			$this->Cell(7,6,'N°',1,0,'C',true);
			$this->Cell(10,6,'CÓD',1,0,'C',true);
			$this->Cell($this->anc_nom,6,'NOMBRE',1,0,'C',true);
			$x=$this->Getx();
			$this->SetY($this->Gety()+6);
			$this->SetX($x);
			for($i2=0;$i2<count($this->mat_are);$i2++){	
				$var_mat=explode(" ",$this->mat_des_are[$i2]);
				$des_mat="";
				$n_des=0;
				$i_des=0;
				while($i_des<count($var_mat)){
					if($n_des<2){
						if(strlen($var_mat[$i_des])>2){
							$des_mat.=substr($var_mat[$i_des],0,3)."_";
							$n_des++;
						}
					}
					$i_des++;
				}
				if(strlen($des_mat)>0){
					$des_mat=substr($des_mat,0,strlen($des_mat)-1);
				}

				$this->Rotate(90);
				$this->Cell(12,7,$des_mat,1,0,'C',true);
				$x=$this->Getx();
				$this->Rotate(0);
				$this->SetX($x-5);
			}
			$this->Rotate(90);
			$this->Cell(12,7,"Prom",1,0,'C',true);
			$x=$this->Getx();
			$this->Rotate(0);
			$this->SetX($x-5);
			$this->Rotate(90);
			$this->Cell(12,7,"Puesto",1,0,'C',true);
			$x=$this->Getx();
			$this->Rotate(0);
			$this->SetX($x-5);
			$this->SetY($this->Gety()-7);
			$this->Ln();
			$this->SetFont('helvetica','',8);
		}
	}

	//Pie de página
	function Footer()
	{
	    //Posición: a 1,5 cm del final
	    $this->SetY(-15);
	    //Arial italic 8
	    $this->SetFont('Arial','I',8);
	    //Número de página
	    $this->SetTextColor(0);
	    $obj_sou= new sources();
    	$this->Cell(0,10,$obj_sou->dominio,0,0,'C');
	    //Número de páginaS
	    $this->Cell(0,3,'Página '.$this->PageNo().'/{nb}',0,1,'C');
	}

	function Rotate($angle,$x=-1,$y=-1)
	{ 
	    if($x==-1){$x=$this->x; }
	    if($y==-1){$y=$this->y; }
	    if($this->angle!=0){$this->_out('Q'); }
	    $this->angle=$angle;
	    if($angle!=0){
	        $angle*=M_PI/180; 
	        $c=cos($angle); 
	        $s=sin($angle); 
	        $cx=$x*$this->k; 
	        $cy=($this->h-$y)*$this->k; 

	        $this->_out(sprintf('q %.5f %.5f %.5f %.5f %.2f %.2f cm 1 0 0 1 %.2f %.2f cm',$c,$s,-$s,$c,$cx,$cy,-$cx,-$cy));
	    } 
	} 

	function Justify($text, $w, $h)
	{
		$tab_paragraphe = explode("\n", $text);
		$nb_paragraphe = count($tab_paragraphe);
		$j = 0;

		while ($j<$nb_paragraphe) {

		$paragraphe = $tab_paragraphe[$j];
		$tab_mot = explode(' ', $paragraphe);
		$nb_mot = count($tab_mot);

		// Handle strings longer than paragraph width
		$k=0;
		$l=0;
		while ($k<$nb_mot) {

		$len_mot = strlen ($tab_mot[$k]);
		if ($len_mot<($w-5) )
		{
		$tab_mot2[$l] = $tab_mot[$k];
		$l++; 
		} else {
		$m=0;
		$chaine_lettre='';
		while ($m<$len_mot) {

		$lettre = substr($tab_mot[$k], $m, 1);
		$len_chaine_lettre = $this->GetStringWidth($chaine_lettre.$lettre);

		if ($len_chaine_lettre>($w-7)) {
		$tab_mot2[$l] = $chaine_lettre . '-';
		$chaine_lettre = $lettre;
		$l++;
		} else {
		$chaine_lettre .= $lettre;
		}
		$m++;
		}
		if ($chaine_lettre) {
		$tab_mot2[$l] = $chaine_lettre;
		$l++;
		}

		}
		$k++;
		}

		// Justified lines
		$nb_mot = count($tab_mot2);
		$i=0;
		$ligne = '';
		while ($i<$nb_mot) {

		$mot = $tab_mot2[$i];
		$len_ligne = $this->GetStringWidth($ligne . ' ' . $mot);

		if ($len_ligne>($w-5)) {

		$len_ligne = $this->GetStringWidth($ligne);
		$nb_carac = strlen ($ligne);
		$ecart = (($w-2) - $len_ligne) / $nb_carac;
		$this->_out(sprintf('BT %.3F Tc ET',$ecart*$this->k));
		$this->MultiCell($w,$h,$ligne);
		$ligne = $mot;

		} else {

		if ($ligne)
		{
		$ligne .= ' ' . $mot;
		} else {
		$ligne = $mot;
		}

		}
		$i++;
		}

		// Last line
		$this->_out('BT 0 Tc ET');
		$this->MultiCell($w,$h,$ligne);
		$tab_mot = '';
		$tab_mot2 = '';
		$j++;
		}
	}
	//Finaliza Función para justificar párrafos
	//Tabla coloreada
	function FancyTable($header,$gr)
	{
		@session_start();
		$ced_mae = $_SESSION['ced_pro'];
		$obj_sou= new sources();
		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();
		$var_cp=explode(";",$_REQUEST['cp']);

		$per=$var_cp[0];
		$gru=$var_cp[1];
		$per_act=$obj_sou->buscar_periodo();

		if($this->rea_cie_are!="NO"){
			if($this->rea_cie_asi=="1"){
				if($per==5){
					$abierto=false;
					$nper=1;
					while(($abierto==false) and $nper<=4){
						$obj_bd3 = new data ();
						$obj_bd3->bd_consultar("SELECT * FROM m08t WHERE (per='$nper') and (gru='$gru')");
						if ($obj_bd3->numregistros > 0){
							$registro3 = $obj_bd3->bd_extraer();
							if($registro3['rea_cie_are']==""){
								$abierto=true;
							}else{
								$nper++;
							}
						}
					}
					if(($abierto==true)and($nper<=4)){
						$this->Ln(20);
						$this->SetFont('helvetica','B',14);
						$this->Cell(0,15,"Por favor, solicite primero el condensado de áreas de este grupo para el período ".$nper."°",0,0,'C');
						return;
					}
				}
				if($this->rea_cie_are!="1"){
					$obj_bd = new data();  //estudiantes
					$obj_bd1 = new data();
					$obj_bd2 = new data ();
					$obj_bd3 = new data ();
					if(($per==$per_act)||($per==5)){
						$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est, per_pro_ant from m10t where (gru='$gru') and (mat='1') and (can='') order by ape_est, nom_est");
					}else{
						if($this->rea_cie_asi=="1"){
							$consulta="Select cod_est from v16t_".$per." where (gru='$gru') group by cod_est";
						}else{
							$consulta="Select cod_est from v10t_".$per." where (gru='$gru') group by cod_est";
						}
						$obj_bd->bd_consultar($consulta);
						if ($obj_bd->numregistros > 0)
						{
							$i=1;
							$listado=array();
							while ($i<=$obj_bd->numregistros){
								$registro = $obj_bd->bd_extraer();
								$cod_est=($registro['cod_est']);
								$obj_bd1->bd_consultar("Select cod_est, ape_est, nom_est, per_pro_ant from m10t where cod_est='$cod_est' LIMIT 1");
								if ($obj_bd1->numregistros > 0)
								{
									$registro1 = $obj_bd1->bd_extraer();
									$listado[]=$registro1;
								}
								$i++;
							}
							/*SE DEBE BUSCAR SI HAY NOTAS EN v30t para agregar la nota de los estudiantes faltantes*/
							$consulta="Select cod_est from v30t_".$per." where (gru='$gru') and (val_not!='') group by cod_est";
							$obj_bd->bd_consultar($consulta);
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
										$obj_bd1->bd_consultar("Select cod_est, ape_est, nom_est, per_pro_ant from m10t where cod_est='$cod_est' LIMIT 1");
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
						
						$i=0; //recorre todos los estudiantes
						$fondo=false;
						$this->est=1;
						$this->num_est=$obj_bd->numregistros;
						while ($i<($obj_bd->numregistros))
						{
							if(($per==$per_act)||($per==5)){
								$registro=$obj_bd->bd_extraer();
							}else{
								$registro=$listado[$i];
							}
							$cod_est=$registro[0];
							$ape_est=utf8_decode($registro[1]);	
							$nom_est=utf8_decode($registro[2]);
							$per_pro_ant=$registro[3];
							$per_ini = $per_pro_ant + 1;	

							$cp=array();

							$cp[]=$gru;
							$cp[]=$cod_est;
							$cp[]=$registro[1].' '.$registro[2];
							
							$sp=0;
							$sp_pue=0;
							$n_a=0;
							$can_asi_des_baj=0;
							$cal_req=0;			
							for($j=0;$j<count($this->mat_are);$j++){
								$cod_are=$this->mat_are[$j];

								if(($cod_est=='10862')&&($cod_are=='03')){
									$log = "[$fec , $hor] cod_est : ".$cod_est.", cod_are : ".$cod_are."\n\n";
									file_put_contents('log_inf_gen_val_bim_are.log', $log, FILE_APPEND);
								}
								
								$pro_pon=0;
								$pro_pon_pue=0;
								$tot_hor=0;
								$def_are=0;
								$def_are_pue=0;
								
								if($per==5){
									$acu=0;
									$tot_not=0;
									for($i1=$per_ini;$i1<=4;$i1++){
										$obj_bd2->bd_consultar("SELECT cod_est, val_not, por_acu FROM v17t_".$i1." WHERE (cod_are='$cod_are') and (cod_est='{$cod_est}') and (val_not<>'')");
										if ($obj_bd2->numregistros > 0){
											$registro2=$obj_bd2->bd_extraer();
											$val_not=($registro2["val_not"]);
											$acu+=$val_not;
											$tot_not++;
										}
									}
									if($tot_not!=0){
										$def_are=$obj_fun->redondear($acu/$tot_not,1);
										$def_are_pue=$obj_fun->redondear($acu/$tot_not,5);
										if($def_are<=$_SESSION['des_baj']){
											$this->mat_val_des[$j][0]++;
										}else{
											if($def_are<=$_SESSION['des_bas']){
												$this->mat_val_des[$j][1]++;
											}else{
												if($def_are<=$_SESSION['des_alt']){
													$this->mat_val_des[$j][2]++;
												}else{
													if($def_are<=$_SESSION['des_sup']){
														$this->mat_val_des[$j][3]++;
													}
												}
											}
										}
										
										$obj_bd3->bd_consultar("SELECT * FROM v17t_5 WHERE (cod_are='{$this->mat_are[$j]}') and (cod_est='{$cod_est}')");
										if ($obj_bd3->numregistros == 0){
											
											$campos = "ced_mae, cod_are, gru, cod_est, val_not, por_acu, fec_cre, hor_cre, pro_pue";
											$valores = "'$ced_mae','{$this->mat_are[$j]}','$gru','{$cod_est}','{$def_are}','{$this->mat_por[$j]}','$fec','$hor','$def_are_pue'";
											$obj_bd1->bd_insertar('v17t_5',$campos,$valores);
										}else{
											
											$condicion = "(cod_are='{$this->mat_are[$j]}') and (cod_est='{$cod_est}')";
											$valores = "val_not='{$def_are}', por_acu='{$this->mat_por[$j]}', pro_pue='$def_are_pue'";
											$obj_bd1->bd_modificar_cond('v17t_5',$valores,$condicion);
										}
									}else{
										$def_are=0;
										$def_are_pue=0;
									}
								}else{
									for($k=0;$k<count($this->mat_asi[$j]);$k++){
										$cod_asi=$this->mat_asi[$j][$k];
										$ih=$this->mat_ih[$j][$k];

										if(($cod_est=='10862')&&($cod_are=='03')){
											$log = "[$fec , $hor] cod_asi : ".$cod_asi.", ih : ".$ih.", tot_hor : ".$tot_hor."\n\n";
											file_put_contents('log_inf_gen_val_bim_are.log', $log, FILE_APPEND);
										}

										$tpor=0;
										$obj_bd2->bd_consultar("SELECT cod_est, val_not, por_acu FROM (v30t_".$per.") WHERE (cod_asi='{$cod_asi}') and (cod_est='{$cod_est}') and (val_not<>'')","false");
										if ($obj_bd2->numregistros > 0){
											$registro2=$obj_bd2->bd_extraer();
											$val_not=($registro2["val_not"]);
											$por=$registro2["por_acu"];
											$tpor+=$por;
											if($tpor>$this->mat_por[$j]){
												$this->mat_por[$j]=$tpor;
											}
											$p=$val_not;
											$pro_pon += ($p * $ih);
											$pro_pon_pue += ($p * $ih);
											$tot_hor+=$this->mat_ih[$j][$k];
										}else{
											$obj_bd2->bd_consultar("SELECT cod_est, val_not, por_acu FROM v16t_".$per." WHERE (cod_asi='{$cod_asi}') and (cod_est='{$cod_est}') and (val_not<>'')");
											if ($obj_bd2->numregistros > 0){
												$registro2=$obj_bd2->bd_extraer();
												$val_not=($registro2["val_not"]);
												if(($cod_est=='10862')&&($cod_are=='03')){
													$log = "[$fec , $hor] val_not : ".$val_not."\n\n";
													file_put_contents('log_inf_gen_val_bim_are.log', $log, FILE_APPEND);
												}

												if($val_not!=""){
													$tpor=($registro2["por_acu"]);
													if($tpor>$this->mat_por[$j]){
														$this->mat_por[$j]=$tpor;
													}
													$p=$val_not;
													$pro_pon += ($p * $ih);
													$pro_pon_pue += ($p * $ih);
													$tot_hor+=$this->mat_ih[$j][$k];

													if(($cod_est=='10862')&&($cod_are=='03')){
														$log = "[$fec , $hor] pro_pon : ".$pro_pon.", tot_hor : ".$tot_hor."\n\n";
														file_put_contents('log_inf_gen_val_bim_are.log', $log, FILE_APPEND);
													}
												}
											}else{
												$p=0;
											}
										}
									}
									if($tot_hor>0){
										/*if(($cod_est=='10862')&&($cod_are=='03')){
											$numero=$pro_pon/$tot_hor;
											$decimales = 1;

											$factor = bcpow('10', (string)$decimales, 0);
    
										    // Multiplica con precisión
										    $tmp = bcmul((string)$numero, $factor, $decimales + 2);

										    // Truncar (sin redondear)
										    if (bccomp($tmp, '0', $decimales + 2) >= 0) {
										        $tmp = bcdiv($tmp, '1', 0); // floor positivo
										    } else {
										        $tmp = bcadd($tmp, '0', 0); // ceil negativo
										    }

										    // Volver a dividir
										    $f2 = bcdiv($tmp, $factor, $decimales);

											//$factor = pow(10, 1);
											$log = "[$fec , $hor] factor : ".$factor."\n\n";
											file_put_contents('log_inf_gen_val_bim_are.log', $log, FILE_APPEND);											

											//$f = intval($numero * $factor);
											//$f2 = $f / $factor;

											$log = "[$fec , $hor] numero : ".$numero.", tmp : ".$tmp.", f2 : ".$f2."\n\n";
											file_put_contents('log_inf_gen_val_bim_are.log', $log, FILE_APPEND);
										}*/
										$def_are=$obj_fun->redondear($pro_pon/$tot_hor,1);
										if($def_are<=$_SESSION['des_baj']){
											$can_asi_des_baj++;
										}
										$cal_req=1;
										$def_are_pue=$obj_fun->redondear($pro_pon_pue/$tot_hor,5);
										$obj_bd3->bd_consultar("SELECT * FROM v17t_".$per." WHERE (cod_are='{$this->mat_are[$j]}') and (cod_est='{$cod_est}')");
										if ($obj_bd3->numregistros == 0){
											$campos = "ced_mae, cod_are, gru, cod_est, val_not, por_acu, fec_cre, hor_cre, pro_pue";
											$valores = "'$ced_mae','{$this->mat_are[$j]}','$gru','{$cod_est}','{$def_are}','{$this->mat_por[$j]}','$fec','$hor','$def_are_pue'";
											$obj_bd1->bd_insertar('v17t_'.$per,$campos,$valores);
										}else{
											$condicion = "(cod_are='{$this->mat_are[$j]}') and (cod_est='{$cod_est}')";
											$valores = "val_not='{$def_are}', por_acu='{$this->mat_por[$j]}', pro_pue='$def_are_pue'";
											$obj_bd1->bd_modificar_cond('v17t_'.$per,$valores,$condicion);
										}
									}else{
										$def_are=0;
										$def_are_pue=0;
									}
								}
								if($this->mat_are_cal_pro[$j]=='1'){
									$sp+=$def_are;
									$sp_pue+=$def_are_pue;
									$n_a++;
								}
							}
							$pro=0;
							$pro_pue=0;
							if($n_a>0){
								$pro=$obj_fun->redondear($sp/$n_a,1);
								$pro_pue=$obj_fun->redondear($sp_pue/$n_a,5);
							}
							$cp[]=$pro;
							$cp[]=$pro_pue;
							$i+=1;
							$this->est++;

							if($this->rea_cie_are!="1"){
								$campos = "gru, cod_est, nom_est, pro, pro_pue";
								$valores = "'{$cp[0]}','{$cp[1]}','{$cp[2]}','{$cp[3]}','{$cp[4]}'";
								$obj_bd1->bd_insertar('v29t_'.$per,$campos,$valores);
							}

							if($cal_req==1){
								if($_SESSION['asi_req_aca']=='1'){
									if($can_asi_des_baj>=$_SESSION['can_rep_req_aca']){
										if($_SESSION['prom_are']!='1'){
											$obj_bd1->bd_consultar("SELECT * FROM m22t WHERE (cod_est='$cod_est')","false");
											if ($obj_bd1->numregistros > 0){
												$condicion = "(cod_est='$cod_est')";
												$valores = "ra='1', fec_asi='$fec'";
												$obj_bd1->bd_modificar_cond('m22t',$valores,$condicion,"false");
											}else{
												$campos = "cod_est, ra, fec_asi";
												$valores = "'$cod_est','1','$fec'";
												$obj_bd1->bd_insertar('m22t',$campos,$valores,"false");
											}
										}
									}
								}
							}
						}
					}
					$this->est++;
					if($this->rea_cie_are!="1"){
						$obj_bd3->bd_consultar("SELECT * FROM m08t WHERE (per='$per') and (gru='$gru')");
						if ($obj_bd3->numregistros > 0){
							$condicion="(per='$per') and (gru='$gru')";
							$valores="fec_cie='$fec', hor_cie='$hor', rea_cie_are='1'";
							$obj_bd1->bd_modificar_cond('m08t',$valores,$condicion);
							$this->rea_cie_are="1";
						}
						
						$obj_bd3->bd_consultar("SELECT * FROM v29t_".$per." WHERE (gru='$gru') ORDER BY pro_pue DESC");
						if ($obj_bd3->numregistros > 0){
							$i=1;
							$ult_pro=0;
							$num=0;
							while($i<=$obj_bd3->numregistros){
								$registro3=$obj_bd3->bd_extraer();
								$pro_pue=$registro3['pro_pue'];
								$cod_est=$registro3['cod_est'];

								if($pro_pue!=$ult_pro){
									$ult_pro=$pro_pue;
									$num++;
								}

								$condicion="(cod_est='$cod_est') and (gru='$gru')";
								$valores="num='$num'";
								$obj_bd1->bd_modificar_cond("v29t_".$per,$valores,$condicion);

								
								$i++;
							}
						}
					}
				}
				if($this->rea_cie_are=="1"){
					$obj_bd = new data();  //estudiantes
					$obj_bd1 = new data();
					$obj_bd2 = new data ();
					$obj_bd3 = new data ();
					if(($per==$per_act)||($per==5)){
						$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est, per_pro_ant from m10t where (gru='$gru') and (mat='1') and (can='') order by ape_est, nom_est");
					}else{
						if($this->rea_cie_asi=="1"){
							$consulta="Select cod_est from v16t_".$per." where (gru='$gru')  group by cod_est";
						}else{
							$consulta="Select cod_est from v10t_".$per." where (gru='$gru')  group by cod_est";
						}
						$obj_bd->bd_consultar($consulta);
						if ($obj_bd->numregistros > 0)
						{
							$i=1;
							$listado=array();
							while ($i<=$obj_bd->numregistros){
								$registro = $obj_bd->bd_extraer();
								$cod_est=($registro['cod_est']);
								$obj_bd1->bd_consultar("Select cod_est, ape_est, nom_est, per_pro_ant from m10t where cod_est='$cod_est' LIMIT 1");
								if ($obj_bd1->numregistros > 0)
								{
									$registro1 = $obj_bd1->bd_extraer();
									$listado[]=$registro1;
								}
								$i++;
							}
							/*SE DEBE BUSCAR SI HAY NOTAS EN v30t para agregar la nota de los estudiantes faltantes*/
							$consulta="Select cod_est from v30t_".$per." where (gru='$gru') and (val_not!='') group by cod_est";
							$obj_bd->bd_consultar($consulta);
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
										$obj_bd1->bd_consultar("Select cod_est, ape_est, nom_est, per_pro_ant from m10t where cod_est='$cod_est' LIMIT 1");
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
						
						$i=0; //recorre todos los estudiantes
						$fondo=false;
						$this->est=1;
						$this->num_est=$obj_bd->numregistros;
						while ($i<($obj_bd->numregistros))
						{
							if(($per==$per_act)||($per==5)){
								$registro=$obj_bd->bd_extraer();
							}else{
								$registro=$listado[$i];
							}
							$cod_est=$registro[0];
							$ape_est=utf8_decode($registro[1]);	
							$nom_est=utf8_decode($registro[2]);
							$per_pro_ant=$registro[3];
							$per_ini = $per_pro_ant + 1;

							$this->SetFillColor(176,238,184);
							$this->Cell(7,4,($i+1),'LR',0,'C',$fondo);
							$this->Cell(10,4,$cod_est,'LR',0,'C',$fondo);
							$this->Cell($this->anc_nom,4,$ape_est.' '.$nom_est,'LR',0,'L',$fondo);

							$cp=array();

							$cp[]=$gru;
							$cp[]=$cod_est;
							$cp[]=$registro[1].' '.$registro[2];
							
							$sp=0;
							$n_a=0;			
							for($j=0;$j<count($this->mat_are);$j++){
								$cod_are=$this->mat_are[$j];
								$this->SetFillColor(176,238,184);
								$pro_pon=0;
								$tot_hor=0;
								$def_are=0;
								if($this->rea_cie_are=="1"){
									$obj_bd2->bd_consultar("SELECT cod_est, val_not, por_acu FROM v19t WHERE (cod_are='$cod_are') and (cod_est='{$cod_est}') and (val_not<>'0')");
									if(($obj_bd2->numregistros > 0)&&($per==5)){
										if($_SESSION['rec_asi']=='1'){

											$ss1=0;
											$nh=0;
											$obj_bd3->bd_consultar("SELECT cod, m05t.n".$this->niv." FROM m05t WHERE (cod_are='$cod_are') and (m05t.n".$this->niv."!='0')");
											if ($obj_bd3->numregistros > 0){
												$k=0;
												while ($k<($obj_bd3->numregistros)){
													$registro3=$obj_bd3->bd_extraer();
													$cod_asi = $registro3[cod];
													$nh+=$registro3[1];
													$obj_bd2->bd_consultar("SELECT cod_est, val_not, por_acu FROM v19t WHERE (cod_asi='$cod_asi') and (cod_est='{$cod_est}') and (val_not<>'0')");
													if ($obj_bd2->numregistros > 0){
														$registro2=$obj_bd2->bd_extraer();
														$val_not=($registro2["val_not"]);
													}else{
														$obj_bd2->bd_consultar("SELECT cod_est, val_not, por_acu FROM v16t_".$per." WHERE (cod_asi='$cod_asi') and (cod_est='{$cod_est}') and (val_not<>'0')");
														if ($obj_bd2->numregistros > 0){
															$registro2=$obj_bd2->bd_extraer();
															$val_not=($registro2["val_not"]);
														}
													}
													$ss1+=($val_not*$registro3[1]);
													$k++;
												}
											}
											if($nh!=0){
												$val_not=$obj_fun->redondear($ss1/$nh,1);
												$def_are=$val_not;
												if($def_are<=$_SESSION['des_baj']){
													$this->mat_val_des[$j][0]++;
												}else{
													if($def_are<=$_SESSION['des_bas']){
														$this->mat_val_des[$j][1]++;
													}else{
														if($def_are<=$_SESSION['des_alt']){
															$this->mat_val_des[$j][2]++;
														}else{
															if($def_are<=$_SESSION['des_sup']){
																$this->mat_val_des[$j][3]++;
															}
														}
													}
												}
											}
										}else{
											$registro2=$obj_bd2->bd_extraer();
											$val_not=($registro2["val_not"]);
											$tpor=($registro2["por_acu"]);
											if($tpor>$this->mat_por[$j]){
												$this->mat_por[$j]=$tpor;
											}
											$def_are=$val_not;
											if($def_are<=$_SESSION['des_baj']){
												$this->mat_val_des[$j][0]++;
											}else{
												if($def_are<=$_SESSION['des_bas']){
													$this->mat_val_des[$j][1]++;
												}else{
													if($def_are<=$_SESSION['des_alt']){
														$this->mat_val_des[$j][2]++;
													}else{
														if($def_are<=$_SESSION['des_sup']){
															$this->mat_val_des[$j][3]++;
														}
													}
												}
											}
										}
									}else{
										$obj_bd2->bd_consultar("SELECT cod_est, val_not, por_acu FROM v17t_".$per." WHERE (cod_are='$cod_are') and (cod_est='{$cod_est}') and (val_not<>'0')");
										if ($obj_bd2->numregistros > 0){
											$registro2=$obj_bd2->bd_extraer();
											$val_not=($registro2["val_not"]);
											$tpor=($registro2["por_acu"]);
											if($tpor>$this->mat_por[$j]){
												$this->mat_por[$j]=$tpor;
											}
											$def_are=$val_not;
											if($def_are<=$_SESSION['des_baj']){
												$this->mat_val_des[$j][0]++;
											}else{
												if($def_are<=$_SESSION['des_bas']){
													$this->mat_val_des[$j][1]++;
												}else{
													if($def_are<=$_SESSION['des_alt']){
														$this->mat_val_des[$j][2]++;
													}else{
														if($def_are<=$_SESSION['des_sup']){
															$this->mat_val_des[$j][3]++;
														}
													}
												}
											}
											
										}else{
											$def_are=0;
										}
									}
								}
								if($this->mat_are_cal_pro[$j]=='1'){
									$sp+=$def_are;
									$n_a++;
								}
								if($def_are<=$_SESSION['des_baj']){
									if($def_are==0){
										if($fondo){
											$this->SetFillColor(128,128,128);
										}else{
											$this->SetFillColor(210,210,210);
										}
										$this->Cell(7,4,"",'LR',0,'R',true);
									}else{
										if($fondo){
											$this->SetFillColor(254,155,127);
										}else{
											$this->SetFillColor(255,209,196);
										}
										$this->Cell(7,4,$def_are,'LR',0,'R',true);
									}				
									$this->SetFillColor(176,238,184);
								}else{
									$this->Cell(7,4,$def_are,'LR',0,'R',$fondo);
								}						
							}
							$pro=0;
							$pue=0;
							$obj_bd3->bd_consultar("SELECT * FROM v29t_".$per." WHERE (cod_est='$cod_est')");
							if ($obj_bd3->numregistros > 0){
								$registro3=$obj_bd3->bd_extraer();
								$pro=$registro3['pro'];
								$pue=$registro3['num'];
							}
							if($pro<=$_SESSION['des_baj']){
								$this->mat_val_des[$j][0]++;
							}else{
								if($pro<=$_SESSION['des_bas']){
									$this->mat_val_des[$j][1]++;
								}else{
									if($pro<=$_SESSION['des_alt']){
										$this->mat_val_des[$j][2]++;
									}else{
										if($pro<=$_SESSION['des_sup']){
											$this->mat_val_des[$j][3]++;
										}
									}
								}
							}
							$cp[]=$pro;
							$this->SetFont('helvetica','B',8);
							$this->Cell(7,4,$pro,'LR',0,'R',$fondo);
							$this->Cell(7,4,$pue,'LR',1,'R',$fondo);
							$this->SetFont('helvetica','',8);
							$fondo=!$fondo;
							$i+=1;
							$this->est++;
						}
						$this->Cell(0,4,"  ",'T',1,'R',false);
					}
					$this->est++;
					$this->Ln();
					if($this->Gety()>=238){$this->AddPage('P','Letter');}
					$mar_izq=$this->GetPageWidth();
					$this->anc_nom=(($mar_izq-20-(count($this->mat_are)+2)*7));
					$this->SetFillColor(240,240,240);
					$this->SetFont('helvetica','B',10);
					$this->Cell($this->anc_nom,6,'NÚMERO DE ESTUDIANTES',1,1,'C',true);
					$this->SetFont('helvetica','B',8);
					$this->Cell($this->anc_nom,6,'POR DESEMPEÑO',1,0,'C',true);
					$x=$this->Getx();
					$this->SetY($this->Gety()+6);
					$this->SetX($x);
					for($i2=0;$i2<count($this->mat_are);$i2++){	
						$var_mat=explode(" ",$this->mat_des_are[$i2]);
						$des_mat="";
						$n_des=0;
						$i_des=0;
						while($i_des<count($var_mat)){
							if($n_des<2){
								if(strlen($var_mat[$i_des])>2){
									$des_mat.=substr($var_mat[$i_des],0,3)."_";
									$n_des++;
								}
							}
							$i_des++;
						}
						if(strlen($des_mat)>0){
							$des_mat=substr($des_mat,0,strlen($des_mat)-1);
						}

						$this->Rotate(90);
						$this->Cell(12,7,$des_mat,1,0,'C',true);
						$x=$this->Getx();
						$this->Rotate(0);
						$this->SetX($x-5);
					}
					$this->Rotate(90);
					$this->Cell(12,7,"Prom",1,0,'C',true);
					$x=$this->Getx();
					$this->Rotate(0);
					$this->SetX($x-5);
					$this->SetY($this->Gety()-7);
					$this->Ln();
					$this->SetFont('helvetica','',8);
					$this->Cell($this->anc_nom,4,"DESEMPEÑO BAJO",'LR',0,'L');
					for($k=0;$k<count($this->mat_are);$k++){
						$this->Cell(7,4,$this->mat_val_des[$k][0],'LR',0,'R');
					}
					$this->Cell(7,4,$this->mat_val_des[$k][0],'LR',1,'R');
					$this->Cell($this->anc_nom,4,"DESEMPEÑO BÁSICO",'LR',0,'L',true);
					for($k=0;$k<count($this->mat_are);$k++){
						$this->Cell(7,4,$this->mat_val_des[$k][1],'LR',0,'R',true);
					}
					$this->Cell(7,4,$this->mat_val_des[$k][1],'LR',1,'R',true);
					$this->Cell($this->anc_nom,4,"DESEMPEÑO ALTO",'LR',0,'L');
					for($k=0;$k<count($this->mat_are);$k++){
						$this->Cell(7,4,$this->mat_val_des[$k][2],'LR',0,'R');
					}
					$this->Cell(7,4,$this->mat_val_des[$k][2],'LR',1,'R');
					$this->Cell($this->anc_nom,4,"DESEMPEÑO SUPERIOR",'LBR',0,'L',true);
					for($k=0;$k<count($this->mat_are);$k++){
						$this->Cell(7,4,$this->mat_val_des[$k][3],'LBR',0,'R',true);
					}
					$this->Cell(7,4,$this->mat_val_des[$k][3],'LBR',1,'R',true);
					$this->Ln();
					$this->Ln();
					if($per!="5"){
						$col=0;
						for($k=0;$k<count($this->mat_are);$k++){
							$this->Cell(7,4,$this->mat_are[$k],1,0,'C');
							$this->Cell(33,4,$this->mat_des_are[$k],1,0,'C');
							$this->Cell(10,4,$this->mat_por[$k]."%",1,0,'C');
							$col++;
							if($col==4){
								$col=0;
								$this->Ln();
							}
						}
					}
/*********************************************************************************************************************************************/
				}
			}else{
				$this->Ln(20);
				$this->SetFont('helvetica','B',14);
				$this->Cell(0,15,"Por favor, solicite primero el condensado de asignaturas de este grupo.",0,0,'C');
			}
		}else{
			$this->Ln(20);
			$this->SetFont('helvetica','B',14);
			$this->Cell(0,15,"Aún no se ha activado el cierre del período desde la Coordinación Académica",0,0,'C');
		}
	}
}
//Creación del objeto de la clase heredada
@session_start();
$t=$_SESSION['ced_pro'];
$coo=$_SESSION['coo'];
if($t=="")
{
	session_unset();
	echo "<script>window.location='index.php'</script>";
}
else
{
	set_time_limit(0);
	
	$pdf=new PDF();
	$pdf->est=0;
	$pdf->num_est=0;

	$var_cp=explode(";",$_REQUEST['cp']);

	$per=$var_cp[0];
	$gru=$var_cp[1];
	$g1=explode("-", $gru);
	$pdf->niv=$g1[0];
	$obj_bd1 = new data();
	$obj_bd1->bd_base_gen();
	$obj_bd1->bd_consultar("SELECT * from m27t WHERE (niv='{$g1[0]}')");
	if ($obj_bd1->numregistros > 0)
	{
		$registro1 = $obj_bd1->bd_extraer();
		$val=$registro1['val'];
		if($val<0){
			$pdf->niv="_".abs($val);
		}else{
			if($val==0){
				$pdf->niv=$val;
			}
		}
	}
	$pdf->rea_cie_are="";
	$pdf->rea_cie_asi="";
	$obj_bd3 = new data ();
	$obj_bd3->bd_consultar("SELECT * FROM m08t WHERE (per='$per') and (gru='$gru')");
	if ($obj_bd3->numregistros > 0){
		$registro3 = $obj_bd3->bd_extraer();
		$pdf->rea_cie_are=$registro3['rea_cie_are'];
		$pdf->rea_cie_asi=$registro3['rea_cie_asi'];
	}else{
		if($coo!="1"){
			$pdf->rea_cie_are="NO";
			$pdf->rea_cie_asi="NO";
		}
	}
	$obj_bd5 = new data ();
	if($pdf->rea_cie_are=="1"){
		$pdf->consulta="SELECT gru, m04t.cod, m04t.des, m04t.cal_pro FROM (v17t_".$per." INNER JOIN m04t ON v17t_".$per.".cod_are=m04t.cod) WHERE (gru='$gru') GROUP BY gru, m04t.cod, m04t.des, m04t.cal_pro ORDER BY m04t.cod";
		$obj_bd5->bd_consultar("SELECT gru, m04t.cod, m04t.des, m04t.cal_pro FROM (v17t_".$per." INNER JOIN m04t ON v17t_".$per.".cod_are=m04t.cod) WHERE (gru='$gru') GROUP BY gru, m04t.cod, m04t.des, m04t.cal_pro ORDER BY m04t.cod");
	}else{
		$condicion = "gru='$gru'";
		$obj_bd5->bd_eliminar_cond('v29t_'.$per,$condicion);

		if($pdf->rea_cie_asi=="1"){
			$pdf->consulta="SELECT gru, m04t.cod, m04t.des, m04t.cal_pro, cod_asi, m05t.des, m05t.n".$pdf->niv."  FROM ((v16t_".$per." INNER JOIN m05t ON v16t_".$per.".cod_asi=m05t.cod) INNER JOIN m04t ON m04t.cod=m05t.cod_are) WHERE (gru='$gru') GROUP BY gru, m04t.cod, m04t.des, cod_asi, m05t.des, m05t.n".$pdf->niv." ORDER BY m04t.cod, m05t.cod";
			$obj_bd5->bd_consultar("SELECT gru, m04t.cod, m04t.des, m04t.cal_pro, cod_asi, m05t.des, m05t.n".$pdf->niv."  FROM ((v16t_".$per." INNER JOIN m05t ON v16t_".$per.".cod_asi=m05t.cod) INNER JOIN m04t ON m04t.cod=m05t.cod_are) WHERE (gru='$gru') GROUP BY gru, m04t.cod, m04t.des, m04t.cal_pro, cod_asi, m05t.des, m05t.n".$pdf->niv." ORDER BY m04t.cod, m05t.cod");
		}else{
			$pdf->consulta="SELECT gru, m04t.cod, m04t.des, m04t.cal_pro, cod_asi, m05t.des, m05t.n".$pdf->niv." FROM ((v10t_".$per." INNER JOIN m05t ON v10t_".$per.".cod_asi=m05t.cod) INNER JOIN m04t ON m04t.cod=m05t.cod_are) WHERE (gru='$gru') GROUP BY gru, m04t.cod, m04t.des, m04t.cal_pro, cod_asi, m05t.des, m05t.n".$pdf->niv." ORDER BY m04t.cod, m05t.cod";
			$obj_bd5->bd_consultar("SELECT gru, m04t.cod, m04t.des, m04t.cal_pro, cod_asi, m05t.des, m05t.n".$pdf->niv." FROM ((v10t_".$per." INNER JOIN m05t ON v10t_".$per.".cod_asi=m05t.cod) INNER JOIN m04t ON m04t.cod=m05t.cod_are) WHERE (gru='$gru') GROUP BY gru, m04t.cod, m04t.des, m04t.cal_pro, cod_asi, m05t.des, m05t.n".$pdf->niv." ORDER BY m04t.cod, m05t.cod");
		}		
	}
	if ($obj_bd5->numregistros>0)
	{			
		$i1=0;  //indice de los registros
		$j1=-1;  //indice del área
		$k1=0;  //indice de la asignatura
		$aux_are="";
		while($i1<$obj_bd5->numregistros){
			$registro5 = $obj_bd5->bd_extraer();
			if($aux_are!=$registro5[1]){
				$aux_are=$registro5[1];
				$j1++;
				$pdf->mat_are[$j1]=$registro5[1];
				$pdf->mat_des_are[$j1]=substr(utf8_decode($registro5[2]),0,22);
				$pdf->mat_val_des[$j1]=array(0,0,0,0);
				$pdf->mat_por[$j1]=0;
				$pdf->mat_are_cal_pro[$j1]=$registro5[3];
				$k1=0;
			}
			if(($pdf->rea_cie_are!="1") and ($per!="5")){
				$pdf->mat_asi[$j1][$k1]=$registro5[4];
				$pdf->mat_des_asi[$j1][$k1]=substr(utf8_decode($registro5[5]),0,22);
				$pdf->mat_ih[$j1][$k1]=$registro5[6];
				$k1++;
			}
			$i1++;
		}
		$j1++;
		$pdf->mat_val_des[$j1]=array(0,0,0,0);
	}
	
	$header=array('','');
	$pdf->AliasNbPages();
	$pdf->SetMargins(10,10,10);
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable($header,$grado);
	date_default_timezone_set("America/Bogota");
	$ano=date('Y', time());
	$pdf->Output("I","Condensado_Areas_".$gru."_".$per."_".$ano.".pdf");
}
?>