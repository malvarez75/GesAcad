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
	var $can_mat_asi;
	var $mat_des_asi;
	var $mat_por;
	var $rea_cie;
	var $mat_agr_con;
	var $mat_are;
	var $mat_des_are;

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
		$this->Cell(0,5,'VALORACIONES ACUMULADAS CON INFORME PARCIAL DEL '.$per.'º PERÍODO',0,1,'C');
		$this->Cell(0,5,'POR ASIGNATURAS '.$ano,0,1,'C');
		$this->SetFont('helvetica','',8);
		$this->Cell(0,4,'Fecha de impresión: '.$fec." hora: ".$hor,0,1,'R');
		$this->SetFillColor(240,240,240);
		$this->SetFont('helvetica','B',10);
		$this->Cell(17,6,'GRADO',1,0,'C',true);
		$this->Cell(20,6,$gru,1,0,'C');
		$this->Cell(20,6,'Período',1,0,'C',true);
		$this->Cell(0,6,$per,'1',0,'L');
		$mar_izq=$this->Getx();
		$this->Ln();
		$this->SetFont('helvetica','B',8);
		$this->anc_nom=(($mar_izq-7-10-10-5-($this->can_mat_asi)*7));
		$this->Cell(7,6,'N°',1,0,'C',true);
		$this->Cell(10,6,'CÓD',1,0,'C',true);
		$this->Cell($this->anc_nom,6,'NOMBRE',1,0,'C',true);
		$this->Cell(5,6,'P',1,0,'C',true);
		$x=$this->Getx();
		$this->SetY($this->Gety()+6);
		$this->SetX($x);
		$ult_are = "";
		for($i2=0;$i2<count($this->mat_asi);$i2++){	
			if($this->mat_agr_con[$i2]=="1"){
				if($ult_are!=$this->mat_are[$i2]){
					$var_mat=explode(" ",$this->mat_des_are[$i2]);
				}else{
					$var_mat="";
				}
			}else{
				$var_mat=explode(" ",$this->mat_des_asi[$i2]);
			}
			if($var_mat!=""){
				$var_mat=explode(" ",$this->mat_des_asi[$i2]);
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
			$ult_are = $this->mat_are[$i2];
		}
		$this->SetY($this->Gety()-7);
		$this->Ln();
		$this->SetFont('helvetica','',8);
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
		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();
		$var_cp=explode(";",$_REQUEST['cp']);

		$per=$var_cp[0];
		$gru=$var_cp[1];

		$obj_bd = new data();
		$obj_bd2 = new data ();

		$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (gru='$gru') and (can='') and (mat='1') order by ape_est, nom_est","No");
		if ($obj_bd->numregistros>0)
		{
			$i=1;
			$fondo=false;
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$cod_est=$registro['cod_est'];
				$ape_est=utf8_decode($registro['ape_est']);	
				$nom_est=utf8_decode($registro['nom_est']);	
				$this->SetFillColor(211,245,216);	
				
				$this->Cell(7,4,"",'LR',0,'C',$fondo);
				$this->Cell(10,4,"",'LR',0,'C',$fondo);
				$this->Cell($this->anc_nom,4,"",'LR',0,'L',$fondo);
				$this->Cell(5,4,'1','LR',0,'C',$fondo);
				$mat_tot_asi=array();
				for($j=1;$j<=($per-1);$j++){
					$sp=0;
					$n_a=0;
					$ult_are1 = "";
					$ult_val_agr_con=0;
					$ult_k = 0;
					for($k=0;$k<count($this->mat_asi);$k++){
						$tpor=0;
						$obj_bd2->bd_consultar("SELECT cod_est, val_not, por_acu FROM v16t_".$j." WHERE (cod_asi='{$this->mat_asi[$k]}') and (cod_est='$cod_est')","No");
						if ($obj_bd2->numregistros > 0){
							$registro2=$obj_bd2->bd_extraer();
							$val_not=($registro2["val_not"]);
							$tpor=($registro2["por_acu"]);
							$this->mat_por[$k]=$tpor;
							$p=$val_not;
							$sp+=$p;
							$n_a++;
						}else{
							$p=0;
						}
						if($this->mat_agr_con[$k]!="1"){
							$ult_k = $k;
							$mat_tot_asi[$j][$k]=$p;
							if($p<=$_SESSION['des_baj']){
								if($p==0){
									if($fondo){
										$this->SetFillColor(128,128,128);
									}else{
										$this->SetFillColor(210,210,210);
									}
									$this->Cell(7,4,"",'LR',0,'R',true);
								}else{
									/*if($fondo){
										$this->SetFillColor(254,155,127);
									}else{*/
										$this->SetFillColor(255,209,196);
									/*}*/
									if($tpor>100){
										$this->Cell(7,4,"*".$p."*",'LR',0,'R',true);
									}else{
										$this->Cell(7,4,$p,'LR',0,'R',true);
									}
								}						
								$this->SetFillColor(211,245,216);
							}else{
								if($tpor>100){
									$this->Cell(7,4,"*".$p."*",'LR',0,'R',$fondo);
								}else{
									$this->Cell(7,4,$p,'LR',0,'R',$fondo);
								}
							}
						}else{
							if($p!=0){
								$ult_val_agr_con = $p;
							}
							if(!isset($this->mat_agr_con[$k+1])){
								if($ult_val_agr_con>0){
									$n_k = ($ult_k+1);
									$mat_tot_asi[$j][$n_k]=$ult_val_agr_con;
								}
								if($ult_val_agr_con<=$_SESSION['des_baj']){
									if($ult_val_agr_con==0){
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
										$this->Cell(7,4,$ult_val_agr_con,'LR',0,'R',true);
										
									}						
									$this->SetFillColor(176,238,184);
								}else{
									$this->Cell(7,4,$ult_val_agr_con,'LR',0,'R',$fondo);
								}
							}else{
								if($this->mat_agr_con[$k+1]!="1"){
									if($ult_val_agr_con>0){
										$n_k = ($ult_k+1);
										$mat_tot_asi[$j][$n_k]=$ult_val_agr_con;
									}
									if($ult_val_agr_con<=$_SESSION['des_baj']){
										if($ult_val_agr_con==0){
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
											$this->Cell(7,4,$ult_val_agr_con,'LR',0,'R',true);
											
										}						
										$this->SetFillColor(176,238,184);
									}else{
										$this->Cell(7,4,$ult_val_agr_con,'LR',0,'R',$fondo);
									}
								}
							}
						}
						$ult_are1 = $this->mat_are[$k];
					}
					$this->Ln();
					$fondo=!$fondo;
					
					$this->Cell(7,4,"",'LR',0,'C',$fondo);
					$this->Cell(10,4,"",'LR',0,'C',$fondo);
					$this->Cell($this->anc_nom,4,"",'LR',0,'L',$fondo);
					$this->Cell(5,4,$j+1,'LR',0,'C',$fondo);
				}
				$j=$per;
				$sp=0;
				$n_a=0;
				$ult_are1 = "";
				$ult_val_agr_con=0;
				$ult_k = 0;
				for($k=0;$k<count($this->mat_asi);$k++){
					$tpor=0;
					$obj_bd2->bd_consultar("SELECT cod_est, val_not, por_acu FROM (v30t_".$per.") WHERE (cod_asi='{$this->mat_asi[$k]}') and (cod_est='$cod_est')","false");
					if ($obj_bd2->numregistros > 0){
						$registro2=$obj_bd2->bd_extraer();
						$p=($registro2["val_not"]);
						$por=$registro2["por_acu"];
						$tpor+=$por;
						if($tpor>$this->mat_por[$k]){
							$this->mat_por[$k]=$tpor;
						}
						$sp+=$p;
						$n_a++;
					}else{
						$obj_bd2->bd_consultar("SELECT v05t.ced_mae, v10t_".$per.".cod_est, id_not, val_not, v05t.por FROM (v10t_".$per." INNER JOIN v05t ON v10t_".$per.".id_not=v05t.id) WHERE (v10t_".$per.".cod_asi='{$this->mat_asi[$k]}') and (v10t_".$per.".cod_est='$cod_est')","false");
						if ($obj_bd2->numregistros > 0){
							$s=0;
							$h=1;
							while ($h<=$obj_bd2->numregistros)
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
								$h++;
							}
							if($_SESSION['not_por']==""){
								if($tpor>$this->mat_por[$k]){
									$this->mat_por[$k]=$tpor;
								}
								if($tpor!=0){$p=$obj_fun->redondear($s/($tpor/100),1);}else{$p=0;}
							}else{
								if($tpor!=0){$p=$obj_fun->redondear($s/($tpor),1);}else{$p=0;}
							}
							
							$sp+=$p;
							$n_a++;
						}else{
							$p=0;
						}
					}
					if($this->mat_agr_con[$k]!="1"){
						$ult_k = $k;
						$mat_tot_asi[$j][$k]=$p;
						if($p<=$_SESSION['des_baj']){
							if($p==0){
								if($fondo){
									$this->SetFillColor(128,128,128);
								}else{
									$this->SetFillColor(210,210,210);
								}
								$this->Cell(7,4,"",'LR',0,'R',true);
							}else{
								/*if($fondo){
									$this->SetFillColor(254,155,127);
								}else{*/
									$this->SetFillColor(255,209,196);
								/*}*/
								if($tpor>100){
									$this->Cell(7,4,"*".$p."*",'LR',0,'R',true);
								}else{
									$this->Cell(7,4,$p,'LR',0,'R',true);
								}
							}						
							$this->SetFillColor(211,245,216);
						}else{
							if($tpor>100){
								$this->Cell(7,4,"*".$p."*",'LR',0,'R',$fondo);
							}else{
								$this->Cell(7,4,$p,'LR',0,'R',$fondo);
							}
						}
					}else{
						if($p!=0){
							$ult_val_agr_con = $p;
						}
						if(!isset($this->mat_agr_con[$k+1])){
							if($ult_val_agr_con>0){
								$n_k = ($ult_k+1);
								$mat_tot_asi[$j][$n_k]=$ult_val_agr_con;
							}
							if($ult_val_agr_con<=$_SESSION['des_baj']){
								if($ult_val_agr_con==0){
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
									$this->Cell(7,4,$ult_val_agr_con,'LR',0,'R',true);
									
								}						
								$this->SetFillColor(176,238,184);
							}else{
								$this->Cell(7,4,$ult_val_agr_con,'LR',0,'R',$fondo);
							}
						}else{
							if($this->mat_agr_con[$k+1]!="1"){
								if($ult_val_agr_con>0){
									$n_k = ($ult_k+1);
									$mat_tot_asi[$j][$n_k]=$ult_val_agr_con;
								}
								if($ult_val_agr_con<=$_SESSION['des_baj']){
									if($ult_val_agr_con==0){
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
										$this->Cell(7,4,$ult_val_agr_con,'LR',0,'R',true);
										
									}						
									$this->SetFillColor(176,238,184);
								}else{
									$this->Cell(7,4,$ult_val_agr_con,'LR',0,'R',$fondo);
								}
							}
						}
					}
					$ult_are1 = $this->mat_are[$k];
				}
				$this->Ln();
				$fondo=!$fondo;
				
				$this->SetFillColor(164,209,255);
				$this->Cell(7,4,$i,'LRB',0,'C',true);
				$this->Cell(10,4,$cod_est,'LRB',0,'C',true);
				$this->Cell($this->anc_nom,4,$ape_est.' '.$nom_est,'LRB',0,'L',true);
				$this->Cell(5,4,'D','LRB',0,'C',true);
				
				for($k=0;$k<$this->can_mat_asi;$k++){
					$tot_asi=0;
					for($j=1;$j<=$per;$j++){
						$tot_asi+=$mat_tot_asi[$j][$k];
					}
					$not_fal=$obj_fun->redondear($tot_asi/$per,1);
					if($not_fal<=$_SESSION['des_baj']){
						if($not_fal==0){
							if($fondo){
								$this->SetFillColor(164,209,255);
							}else{
								$this->SetFillColor(203,243,208);
							}
							$this->Cell(7,4,"",'LRB',0,'R',true);
						}else{
							if($fondo){
								$this->SetFillColor(254,155,127);
							}else{
								$this->SetFillColor(255,209,196);
							}
							$this->Cell(7,4,$not_fal,'LRB',0,'R',true);
						}						
						$this->SetFillColor(164,209,255);
					}else{
						$this->Cell(7,4,$not_fal,'LRB',0,'R',true);
					}
				}
				$this->Ln();
				$fondo=!$fondo;
				$i+=1;
			}
			$this->Cell(0,4,"  ",'T',1,'R',false);
		}
		$obj_bd->bd_desconectar();
		$obj_bd2->bd_desconectar();
	}
}
//Creación del objeto de la clase heredada
@session_start();
$t=$_SESSION['ced_pro'];
if($t=="")
{
	session_unset();
	echo "<script>window.location='index.php'</script>";
}
else
{
	set_time_limit(0);
	$pdf=new PDF();

	$var_cp=explode(";",$_REQUEST['cp']);

	$per=$var_cp[0];
	$gru=$var_cp[1];

	$g1=explode("-", $gru);
	$niv=$g1[0];

	$obj_bd1 = new data();
	$obj_bd1->bd_base_gen();
	$obj_bd1->bd_consultar("SELECT * from m27t WHERE (niv='{$g1[0]}')");
	if ($obj_bd1->numregistros > 0)
	{
		$registro1 = $obj_bd1->bd_extraer();
		$val=$registro1['val'];
		if($val>=0){
			$niv=$val;
		}else{
			$niv="_".abs($val);
		}
	}

	$obj_bd5 = new data ();
	//$obj_bd5->bd_consultar("SELECT gru, m04t.cod, m04t.des, cod_asi, m05t.des, m05t.agr_con FROM ((v10t_".$per." INNER JOIN m05t ON v10t_".$per.".cod_asi=m05t.cod) INNER JOIN m04t ON m04t.cod=m05t.cod_are) WHERE (gru='$gru') GROUP BY gru, m04t.cod, m04t.des, cod_asi, m05t.des, m05t.agr_con ORDER BY m04t.cod, m05t.cod");
	$obj_bd5->bd_consultar("SELECT m05t.cod_are, m04t.cod, m04t.des, m05t.cod, m05t.des, m05t.n".$niv.", m04t.cal_pro, m05t.agr_con FROM (m05t INNER JOIN m04t ON m04t.cod=m05t.cod_are) WHERE (m05t.n".$niv."!='0') and (dig_val='1') GROUP BY m05t.cod_are, m04t.cod, m04t.des, m05t.cod, m05t.des, m05t.n".$niv.", m04t.cal_pro ORDER BY m04t.cod, m05t.cod");
	if ($obj_bd5->numregistros>0)
	{			
		$i1=0;
		$ult_are="";
		while($i1<$obj_bd5->numregistros){
			$registro5 = $obj_bd5->bd_extraer();
			$pdf->mat_are[]=$registro5[1];
			$pdf->mat_des_are[]=substr(utf8_decode($registro5[2]),0,22);
			$pdf->mat_asi[]=$registro5[3];
			$pdf->mat_des_asi[]=substr(utf8_decode($registro5[4]),0,22);
			$pdf->mat_por[]=0;
			$pdf->mat_agr_con[]=$registro5[7];
			if($registro5[7]=='1'){
				if($ult_are!=$registro5[1]){
					$pdf->can_mat_asi++;
				}
			}else{
				$pdf->can_mat_asi++;				
			}
			$ult_are=$registro5[1];		
			$i1++;
		}
	}
	$header=array('','');
	$pdf->AliasNbPages();
	$pdf->SetMargins(10,10,10);
	$pdf->AddPage('L','Letter');
	$pdf->FancyTable($header,$grado);
	date_default_timezone_set("America/Bogota");
	$ano=date('Y', time());
	$pdf->Output("I","Acumulado_Parcial_Asignaturas_".$gru."_".$per."_".$ano.".pdf");
}
?>