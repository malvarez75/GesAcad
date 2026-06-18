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
	var $mat_val_des;
	var $mat_ih;
	var $rea_cie_are;
	var $rea_cie_asi;
	var $consulta;
	var $est;
	var $num_est;

	function Header()
	{
	    //Logo
	    @session_start();
	    $obj_sou= new sources();
	    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',30,10,25);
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
		$ano=$_SESSION['ano_lec'];
		$this->Cell(0,5,'REPORTE DE DESEMPEÑOS',0,1,'C');
		$this->SetFont('helvetica','',8);
		$this->Ln(5);
		$this->Cell(0,4,'Fecha de impresión: '.$fec." hora: ".$hor,0,1,'R');
		$this->Ln(5);
		if($this->est<=$this->num_est){
			$this->SetFillColor(240,240,240);
			$this->SetFont('helvetica','B',10);
			$this->Cell(20,6,'Período',1,0,'C',true);
			if($per==5){
				$this->Cell(110,6,"Final del Año",'1',0,'L');
			}else{
				$this->Cell(110,6,$per,'1',0,'L');
			}
			$mar_izq=$this->Getx();
			$this->Ln();
			$this->SetFont('helvetica','B',8);

			$this->anc_nom=(($mar_izq-7-10-10-(count($this->mat_are)+1)*7));
			$this->Cell(20,12,'N°',1,0,'C',true);
			$this->Cell(30,12,'GRADO',1,0,'C',true);
			$x=$this->Getx();
			$this->Cell(80,6,'NÚMERO DE ESTUDIANTES POR DESEMPEÑO',1,1,'C',true);
			$this->SetX($x);
			$this->Cell(20,6,'BAJO',1,0,'C',true);
			$this->Cell(20,6,'BÁSICO',1,0,'C',true);
			$this->Cell(20,6,'ALTO',1,0,'C',true);
			$this->Cell(20,6,'SUPERIOR',1,0,'C',true);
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

		$coo=$_SESSION['coo'];
	    $tip=$_SESSION['tip'];
	    $sec=$_SESSION['sec'];

		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());

		$obj_fun= new functions();
		$var_cp=explode(";",$_REQUEST['cp']);

		$per=$var_cp[0];

		if($coo=="1"){
			$li="-4";$ls="11";
		}else{
			if($tip=="1"){
				switch($sec){
					case 0:
						$li="-4";$ls="5";
						break;
					case 1:
						$li="6";$ls="11";
						break;
					case 2:
						$li="-4";$ls="11";
						break;
				}
			}
		}

		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd->bd_consultar("Select * from m03t where ((niv>='$li') and (niv<='$ls')) order by CAST(niv AS SIGNED), gru");
		if ($obj_bd->numregistros>0)
		{
			
			$i=1; //recorre todos los GRUPOS
			$fondo=false;
			$tot_des=array(0,0,0,0);
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$gru=$registro['gru'];
				$niv=$registro['niv'];
				$cp=$per.";".$gru.";";
				$enl_mat='inf_gen_val_bim_are.php?cp='.$cp;
				$this->SetFillColor(176,238,184);
				$obj_bd1->bd_consultar("Select * from v29t_".$per." WHERE gru='".$gru."' order by pro");
				if ($obj_bd1->numregistros>0)
				{
					$mat_des=array(0,0,0,0);
					$j=1; //recorre todos los estudiantes
					while ($j<=($obj_bd1->numregistros))
					{
						$registro1 = $obj_bd1->bd_extraer();
						$pro=$registro1['pro'];

						if($pro<=$_SESSION['des_baj']){
							$mat_des[0]++;

						}else{
							if($pro<=$_SESSION['des_bas']){
								$mat_des[1]++;
							}else{
								if($pro<=$_SESSION['des_alt']){
									$mat_des[2]++;
								}else{
									if($pro<=$_SESSION['des_sup']){
										$mat_des[3]++;
									}
								}
							}
						}
						$j++;
					}
					
					$this->Cell(20,6,$i,1,0,'C',$fondo);
					$this->Cell(30,6,$gru,1,0,'C',$fondo,$enl_mat);
					for($j=0;$j<=3;$j++){
						$this->Cell(20,6,$mat_des[$j],1,0,'C',$fondo);
						$tot_des[$j]+=$mat_des[$j];
					}
					$this->Ln();
				}else{
					
						$this->Cell(20,6,$i,1,0,'C',$fondo);
						$this->Cell(30,6,$gru,1,0,'C',$fondo,$enl_mat);
						$this->Cell(80,6,'SIN CONDENSADO DE ÁREAS',1,1,'C',$fondo);
					
				}
				$fondo=!$fondo;
				$i++;
			}
			$this->SetFillColor(240,240,240);
			$this->SetFont('helvetica','B',10);
			$this->Cell(20,6,"",1,0,'C',TRUE);
			$this->Cell(30,6,"TOTAL",1,0,'C',TRUE);
			for($j=0;$j<=3;$j++){
				$this->Cell(20,6,$tot_des[$j],1,0,'C',TRUE);
			}
			$this->Ln();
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
	$header=array('','');
	$pdf->AliasNbPages();
	$pdf->SetMargins(30,10,30);
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable($header,$grado);
	$pdf->Output();
}
?>