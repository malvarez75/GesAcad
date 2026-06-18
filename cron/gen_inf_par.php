<?php
@session_start();
$_SESSION['ie']='sal';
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
	var $mat_ih;
	var $rea_cie_are;
	var $rea_cie_asi;
	var $cod_est;
	var $per;
	var $gru;
	var $consulta;

	function Header()
	{
	    //Logo
	    
	    //Salto de línea
	    
	}

	//Pie de página
	function Footer()
	{
	    //Número de páginaS
	    $this->SetY(-15);
	    //Arial italic 8
	    $this->SetFont('Arial','I',8);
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
	function FancyTable()
	{
		@session_start();
		date_default_timezone_set("America/Bogota");
		$ano=date('Y', time());
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();
		$obj_sou= new sources();

		$obj_bd = new data ();

		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();

		$obj_bd2 = new data();
		$obj_bd4 = new data ();

		$obj_bd->bd_consultar("SELECT * FROM m10t WHERE (cod_est='{$this->cod_est}')","No");
		if ($obj_bd->numregistros > 0){
			$registro = $obj_bd->bd_extraer();
			$num_doc=$registro['num_doc'];
			$gru=$registro['gru'];		
			$g1=explode("-", $gru);
			$niv=$g1[0];

			$obj_bd1->bd_consultar("SELECT * from m27t WHERE (niv='{$g1[0]}')","No");
			if ($obj_bd1->numregistros > 0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$nombre_grado=utf8_decode($registro1['des']);
			}

			$cod_est=$registro['cod_est'];
			$ape_est=utf8_decode($registro['ape_est']);	
			$nom_est=utf8_decode($registro['nom_est']);
			$gen=$registro['gen'];
			switch ($gen) {
				case 'M':
					$letra="O";
					break;
				case 'F':
					$letra="A";
					break;
			}
			$y=$this->GetY();
			$this->Image('../img/logos_'.$_SESSION['ie'].'/logo_certificado.png',10,10,35,($obj_sou->logo_height/$obj_sou->logo_width*35));
			$reg_sgc="";
			$nom_arc=basename( __FILE__ );
			
			$obj_bd1->bd_consultar("SELECT * from c03t where (ins='{$_SESSION['ie']}') and (nom_arc='".basename( __FILE__ )."') AND (pla='0')");
			if ($obj_bd1->numregistros>0)
			{
				$registro2=$obj_bd1->bd_extraer();
				$reg_sgc=$registro2['reg_sgc'];
			}

			$this->SetFont('helvetica','B',10);
			$this->SetY(42);
			$this->Cell(40,5,$reg_sgc,0,1,'C');
		    //Título
		    $this->SetY($y);
		    
		    $this->Cell(50,4,'',0,0,'L');
		    $this->Cell(50,4,'CERTIFICADO PARCIAL DE NOTAS',0,0,'L');
		    $this->SetFont('helvetica','',10);
		    $this->Cell(0,4,'No. Registro DANE '.$obj_sou->dane.' '.$obj_sou->reg_se,0,1,'R');
		    $this->Ln();
		    $this->Cell(50,4,'',0,0,'L');
		    $texto="Los suscritos Rector(a) y Secretario(a) del ".utf8_decode($obj_sou->nombre_plantel).", aprobado en ".utf8_decode($obj_sou->resolucion).", ".utf8_decode($obj_sou->licencia).".";
		    $this->MultiCell(0,4,$texto,0,'J');
		    $this->Ln(); 
		    $this->SetFont('helvetica','B',10);
		    $this->Cell(0,4,'CERTIFICAN',0,1,'C');
		    $this->SetFont('helvetica','',10);
			$this->Ln();
			$texto="Que ".($nom_est).' '.($ape_est).", identificado(a) con documento número ".$num_doc.", hasta la fecha ha obtenido las siguientes valoraciones en el ".$this->per."° período académico del año lectivo ".$ano;
		    //$this->Cell(80,4,mb_strtoupper($nom_est).' '.mb_strtoupper($ape_est),0,0,'L');
		    //$this->Cell(0,4,$cod_est,0,1,'R');
			$this->MultiCell(0,4,$texto,0,'J');		
			
			$anc_area=80;
			$this->Ln();
			if($_SESSION['not_por']==""){
				$texto="I.H.S: Intensidad Horaria Semanal, % Acu: Porcentaje acumulado hasta el momento, Equiv: Valoración equivalente";
			}else{
				$texto="I.H.S: Intensidad Horaria Semanal, Prom: Promedio Parcial";
			}
			$this->Cell(0,6,$texto,'1',1,'L');
			$this->SetFillColor(0,0,0);
			$this->SetTextColor(255,255,255);
			$this->SetDrawColor(255,255,255);
			$this->SetFont('helvetica','B',10);
			$y=$this->GetY();
			$this->Cell($anc_area,4,"ÁREA / Asignatura",'LTBR',0,'C',true);
			$this->Cell(10,4,"I.H.S.",'TRB',0,'C',true);
			$x=$this->GetX();
			if($_SESSION['not_por']==""){
				$this->Cell(86,4,"Valoraciones ".$this->per."° Período",'TRB',0,'C',true);
				$this->Cell(10,4,"% Acu",'TRB',0,'C',true);
				$this->Cell(10,4,"Equiv",'TRB',1,'C',true);
			}else{
				$this->Cell(96,4,"Valoraciones ".$this->per."° Período",'TRB',0,'C',true);
				$this->Cell(10,4,"Prom",'TRB',1,'C',true);				
			}
			$this->SetFont('helvetica','',8);
			$this->SetDrawColor(0,0,0);
			$this->SetFillColor(172,172,172);
			$this->SetTextColor(0,0,0);
			$sp=0;
			$n_a=0;
			$mat_are_rep=array();
			
			for($j=0;$j<count($this->mat_are);$j++){
				$cod_are=$this->mat_are[$j];
				$cal_pro=$this->mat_cal_pro_are[$j];
				$des_are=utf8_decode($this->mat_des_are[$j]);
				$def_are=0;
				$tot_not=0;
				
				$this->SetFont('helvetica','BI',8);
				$this->Cell($anc_area,4,$des_are,'LR',0,'L',true);
				$this->Cell(0,4,"",'R',1,'C',true);				
				$this->SetFont('helvetica','',8);

				
				for($k=0;$k<(count($this->mat_asi[$j])-1);$k++){
					$des_asi=$this->mat_des_asi[$j][$k];
					$ih=$this->mat_ih[$j][$k];
					
					$tot_asi=0;
					$i1=$this->per;
					$sql="SELECT cod_est, val_not, id_not FROM v10t_".$i1." WHERE (cod_asi='{$this->mat_asi[$j][$k]}') and (cod_est='$cod_est') and (val_not<>'')";
					$obj_bd2->bd_consultar($sql,"No");
					if ($obj_bd2->numregistros > 0){
						$registro2=$obj_bd2->bd_extraer();
						$val_not=($registro2["val_not"]);
						if($val_not!=""){
							$tot_asi++;
						}
					}
					
					if($tot_asi!=0){
						$this->Cell($anc_area,4,$des_asi,'LR',0,'L');
						$this->Cell(10,4,$ih,'R',0,'C');
						$text_not='';
						$acu=0;
						$tot_por=0;
						$i1=$this->per;
						$sql="SELECT v10t_".$i1.".cod_est, v10t_".$i1.".val_not, v10t_".$i1.".id_not, v05t.por FROM (v10t_".$i1." INNER JOIN v05t ON v10t_".$i1.".id_not=v05t.id) WHERE (v10t_".$i1.".cod_asi='{$this->mat_asi[$j][$k]}') and (v10t_".$i1.".cod_est='$cod_est') and (v10t_".$i1.".val_not<>'')";
						$obj_bd2->bd_consultar($sql,"No");
						if ($obj_bd2->numregistros > 0){
							$m=0;
							while($m<$obj_bd2->numregistros){
								$registro2=$obj_bd2->bd_extraer();
								$val_not=($registro2["val_not"]);
								$por_not=$registro2["por"];
								
								if($val_not!=""){
									if($_SESSION['not_por']==""){
										$text_not.=$val_not."(".$por_not."%), ";
										$acu+=($val_not*$por_not/100);
										$tot_por+=$por_not;
									}else{
										$text_not.=$val_not.", ";
										$acu+=$val_not;
										$tot_por++;										
									}
								}
								$m++;
							}
							if($_SESSION['not_por']==""){
								$this->Cell(86,4,$text_not,'LR',0,'L');
								$this->Cell(10,4,$tot_por."%",'LR',0,'R');
								$equ = $obj_fun->redondear($acu*100/$tot_por,1);
								$this->Cell(10,4,$equ,'LR',1,'R');
							}else{
								$this->Cell(96,4,$text_not,'LR',0,'L');
								$equ = $obj_fun->redondear($acu/$tot_por,1);
								$this->Cell(10,4,$equ,'LR',1,'R');								
							}
						}else{
							$this->Cell(0,4,"",'T',1,'L');
						}
					}
				}
				$des_asi=$this->mat_des_asi[$j][$k];
				$ih=$this->mat_ih[$j][$k];
				$tot_asi=0;
				$i1=$this->per;
				$sql="SELECT cod_est, val_not, id_not FROM v10t_".$i1." WHERE (cod_asi='{$this->mat_asi[$j][$k]}') and (cod_est='$cod_est') and (val_not<>'')";
				$obj_bd2->bd_consultar($sql,"No");
				if ($obj_bd2->numregistros > 0){
					$registro2=$obj_bd2->bd_extraer();
					$val_not=($registro2["val_not"]);
					if($val_not!=""){
						$tot_asi++;
					}
				}
				
				if($tot_asi!=0){
					$this->Cell($anc_area,4,$des_asi,'LR',0,'L');
					$this->Cell(10,4,$ih,'R',0,'C');
					$text_not='';
					$acu=0;
					$tot_por=0;
					$i1=$this->per;
					$sql="SELECT v10t_".$i1.".cod_est, v10t_".$i1.".val_not, v10t_".$i1.".id_not, v05t.por FROM (v10t_".$i1." INNER JOIN v05t ON v10t_".$i1.".id_not=v05t.id) WHERE (v10t_".$i1.".cod_asi='{$this->mat_asi[$j][$k]}') and (v10t_".$i1.".cod_est='$cod_est') and (v10t_".$i1.".val_not<>'')";
					$obj_bd2->bd_consultar($sql,"No");
					if ($obj_bd2->numregistros > 0){
						$m=0;
						while($m<$obj_bd2->numregistros){
							$registro2=$obj_bd2->bd_extraer();
							$val_not=($registro2["val_not"]);
							$por_not=$registro2["por"];
							
							if($val_not!=""){
								if($_SESSION['not_por']==""){
									$text_not.=$val_not."(".$por_not."%), ";
									$acu+=($val_not*$por_not/100);
									$tot_por+=$por_not;
								}else{
									$text_not.=$val_not.", ";
									$acu+=$val_not;
									$tot_por++;										
								}
							}
							$m++;
						}
						if($_SESSION['not_por']==""){
							$this->Cell(86,4,$text_not,'LR',0,'L');
							$this->Cell(10,4,$tot_por."%",'LR',0,'R');
							$equ = $obj_fun->redondear($acu*100/$tot_por,1);
							$this->Cell(10,4,$equ,'LR',1,'R');
						}else{
							$this->Cell(96,4,$text_not,'LR',0,'L');
							$equ = $obj_fun->redondear($acu/$tot_por,1);
							$this->Cell(10,4,$equ,'LR',1,'R');								
						}
					}else{
						$this->Cell(0,4,"",'T',1,'L');
					}
					
				}else{
					$this->Cell(0,4,"",'T',1,'L');		
				}		
			}
			
			
			$this->SetFont('helvetica','',8);
			$texto=utf8_decode($obj_sou->texto_cer);
		    //$texto.="Para la aprobación de un área, se realiza un promedio ponderado entre las asignaturas que la conforman, teniendo en cuenta la intensidad horaria de las mismas.";
		    $this->MultiCell(0,4,$texto,'TB','J');
		    $this->SetFont('helvetica','I',10);
		    date_default_timezone_set("America/Bogota");
			$ano=date('Y', time());
			$mes=date('m', time());
			$dia=date('d', time());
			if($obj_sou->direccion3!=""){
		    	$this->Cell(0,4,utf8_decode($obj_sou->direccion3).', '.$dia.' de '.$obj_fun->mes_texto($mes).' de '.$ano,0,1,'C');
		    }else{
		    	$this->Cell(0,4,utf8_decode($obj_sou->direccion2).', '.$dia.' de '.$obj_fun->mes_texto($mes).' de '.$ano,0,1,'C');		    	
		    }
		    $this->Ln(10);
		    $this->SetFont('helvetica','BI',10);
		    $this->Cell(70,4,$_SESSION['nom_rec'],'T',0,'L');
		    $this->Cell(30,4,'',0,0,'L');
		    $this->Cell(70,4,$_SESSION['nom_sec'],'T',0,'L');
		    $this->Cell(0,4,'',0,1,'L');
		    $this->SetFont('helvetica','I',10);
		    $this->Cell(100,4,$_SESSION['doc_rec'],0,0,'L');
		    $this->Cell(0,4,$_SESSION['doc_sec'],0,1,'L');
		    $this->Cell(100,4,'Rector(a)',0,0,'L');
		    $this->Cell(0,4,'Secretario(a)',0,1,'L');

		}else{
			$this->SetFont('helvetica','B',10);
			$this->Cell(0,4,'EL ESTUDIANTE NO SE ENCUENTRÓ MATRICULADO PARA EL AÑO LECTIVO '.$ano,0,1,'C');
		}
		$obj_bd->bd_desconectar();
		$obj_bd1->bd_desconectar();
		$obj_bd4->bd_desconectar();
	}
}

//Creación del objeto de la clase heredada
@session_start();
date_default_timezone_set("America/Bogota");
$fec=date('Y-m-d', time());
$ano=date('Y', time());
$hor=date('H:i', time());
$hora=date('H', time());

$obj_fun= new functions();
$obj_sou= new sources();

$per_act=$obj_sou->buscar_periodo();

$obj_bd = new data ();
$obj_bd1 = new data();
$obj_bd1->bd_base_gen();

$obj_bd5 = new data ();

$obj_bd->bd_consultar ("Select * from m01t","No");
if ($obj_bd->numregistros > 0)
{
	$registro = $obj_bd->bd_extraer();
	$env_inf_par=$obj_fun->decrypt($registro['env_inf_par']);
	$fec_inf=$obj_fun->decrypt($registro['inf_par_'.$per_act]);
	
	$log = "env_inf_par : ".$env_inf_par."\n";
	file_put_contents('log_.log', $log, FILE_APPEND);
	$log = "fec_inf : ".$fec_inf."\n";
	file_put_contents('log_.log', $log, FILE_APPEND);

	if($env_inf_par=='1'){
		if($fec==$fec_inf){
			$carpeta = '../downloads/';
			if (!file_exists($carpeta)) {
			  mkdir($carpeta);
			}
			$carpeta = '../downloads/estudiantes/';
			if (!file_exists($carpeta)) {
			  mkdir($carpeta);
			}

			$log = $fec.", ".$hor."\n";
			file_put_contents('log_.log', $log, FILE_APPEND);

			$obj_bd->bd_consultar("Select * from m01t","no");
			if ($obj_bd->numregistros > 0)
			{   
				$registro1 = $obj_bd->bd_extraer();
				$_SESSION['nom_rec']=utf8_decode($obj_fun->decrypt($registro1['nom_rec']));
				$_SESSION['nom_sec']=utf8_decode($obj_fun->decrypt($registro1['nom_sec']));
				$_SESSION['doc_rec']=$obj_fun->decrypt($registro1['doc_rec']);
				$_SESSION['doc_sec']=$obj_fun->decrypt($registro1['doc_sec']);
				$_SESSION['not_por']=$obj_fun->decrypt($registro1['not_por']);
			}

			$obj_bd->bd_consultar("SELECT m10t.gru, m22t.cod_est, m22t.ra, m22t.fec_asi FROM (m22t INNER JOIN m10t ON m22t.cod_est=m10t.cod_est) WHERE (m22t.ra='1') and (m10t.mat='1') ORDER BY CAST(m10t.niv as SIGNED), m10t.gru","no");
			if ($obj_bd->numregistros > 0){
				$js=0;
				$aux_gru="";
				while($js<$obj_bd->numregistros){
					$registro = $obj_bd->bd_extraer();
					$cod_est=$registro[1];
					$gru=$registro['gru'];

					$log = "cod_est : ".$cod_est."\n";
					file_put_contents('log_.log', $log, FILE_APPEND);

					$gen_inf="";
					$obj_bd5->bd_consultar("SELECT gen_inf FROM v52t_".$per_act." WHERE (cod_est='$cod_est')","false");
					if ($obj_bd5->numregistros > 0){
						$registro5 = $obj_bd5->bd_extraer();
						$gen_inf=$registro5['gen_inf'];
					}
					$log = "gen_inf : ".$gen_inf."\n";
					file_put_contents('log_.log', $log, FILE_APPEND);
					if($gen_inf==""){
						$pdf=new PDF();
						
						$pdf->gru=$gru;
						$pdf->cod_est=$cod_est;
						$pdf->per=$per_act;

						//if($aux_gru!=$pdf->gru){
							$aux_gru=$pdf->gru;

							$g1=explode("-", $pdf->gru);
							$niv=$g1[0];
							
							$obj_bd1->bd_consultar("SELECT val from m27t WHERE (niv='{$g1[0]}')","No");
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
							$pdf->mat_are=array();
							$pdf->mat_des_are=array();
							$pdf->mat_por=array();
							$pdf->mat_cal_pro_are=array();
							$pdf->mat_asi=array();
							$pdf->mat_des_asi=array();
							$pdf->mat_ih=array();

							$pdf->consulta="SELECT m05t.cod_are, m04t.cod, m04t.des, m05t.cod, m05t.des, m05t.n".$niv.", m04t.cal_pro FROM (m05t INNER JOIN m04t ON m04t.cod=m05t.cod_are) WHERE (m05t.n".$niv."!='0') GROUP BY m05t.cod_are, m04t.cod, m04t.des, m05t.cod, m05t.des, m05t.n".$niv.", m04t.cal_pro ORDER BY m04t.cod, m05t.cod";
							$obj_bd5->bd_consultar("SELECT m05t.cod_are, m04t.cod, m04t.des, m05t.cod, m05t.des, m05t.n".$niv.", m04t.cal_pro FROM (m05t INNER JOIN m04t ON m04t.cod=m05t.cod_are) WHERE (m05t.n".$niv."!='0') GROUP BY m05t.cod_are, m04t.cod, m04t.des, m05t.cod, m05t.des, m05t.n".$niv.", m04t.cal_pro ORDER BY m04t.cod, m05t.cod","No");
							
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
										$pdf->mat_des_are[$j1]=mb_strtoupper($registro5[2]);
										$pdf->mat_por[$j1]=0;
										$pdf->mat_cal_pro_are[$j1]=$registro5[6];
										$k1=0;
									}
									$pdf->mat_asi[$j1][$k1]=$registro5[3];
									$pdf->mat_des_asi[$j1][$k1]=utf8_decode($registro5[4]);
									$pdf->mat_ih[$j1][$k1]=$registro5[5];

									$k1++;
									
									$i1++;
								}
							}
						//}

						$log = $pdf->gru.", ".$pdf->cod_est.", ".$pdf->per."\n";
						file_put_contents('log_.log', $log, FILE_APPEND);

						$pdf->AliasNbPages();
						$pdf->SetMargins(10,10,10);
						$pdf->AddPage('P','Letter');
						$pdf->FancyTable();
						
						$carpeta = '../downloads/estudiantes/'.$cod_est.'/';
						if (!file_exists($carpeta)) {
						  mkdir($carpeta);
						}
						
						$nombre_archivo=$carpeta.$cod_est."_Informe_Parcial_".$pdf->per."_periodo_".$ano.".pdf";

						$pdf->Output('F',$nombre_archivo,true);

						$obj_bd5->bd_consultar("SELECT * FROM v52t_".$pdf->per." WHERE (cod_est='$cod_est')","false");
						if ($obj_bd5->numregistros > 0){
							$condicion = "(cod_est='$cod_est')";
							$valores = "gen_inf='1'";
							$obj_bd5->bd_modificar_cond("v52t_".$pdf->per,$valores,$condicion,"false");
						}else{
							$campos = "cod_est, gen_inf";
							$valores = "'$cod_est','1'";
							$obj_bd5->bd_insertar("v52t_".$pdf->per,$campos,$valores,"false");
						}
					}

					$js++;
				}
			}
		}
	}
}
$obj_bd->bd_desconectar();
$obj_bd1->bd_desconectar();
$obj_bd5->bd_desconectar();
?>