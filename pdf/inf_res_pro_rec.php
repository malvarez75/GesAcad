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
	var $comision;

	function Header()
	{
	    //Logo
	    @session_start();
	    $obj_sou= new sources();
	    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',30,5,25);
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
		if($this->comision=='A'){
			$this->Cell(0,5,'RESULTADOS FINALES ANTES DE RECUPERACIONES '.$_SESSION['ano_lec'],0,1,'C');
			$this->SetFont('helvetica','',8);
			$this->Ln(5);
			$this->Cell(0,4,'Fecha de impresión: '.$fec." hora: ".$hor,0,1,'R');
			$this->Ln(5);
			if($this->est<=$this->num_est){
				$this->SetFillColor(240,240,240);
				$this->SetFont('helvetica','B',10);
				$this->Cell(20,6,'Período',1,0,'C',true);
				if($per==5){
					$this->Cell(120,6,"Final del Año",'1',0,'L');
				}else{
					$this->Cell(120,6,$per,'1',0,'L');
				}
				$mar_izq=$this->Getx();
				$this->Ln();
				$this->SetFont('helvetica','B',8);

				$this->anc_nom=(($mar_izq-7-10-10-(count($this->mat_are)+1)*7));
				$this->Cell(20,12,'N°',1,0,'C',true);
				$this->Cell(30,12,'GRADO',1,0,'C',true);
				$this->Cell(10,12,'TOT',1,0,'C',true);
				$x=$this->Getx();
				$this->Cell(20,6,'PROMOVIDOS',1,0,'C',true);
				$this->Cell(20,6,'RECUPERAN',1,0,'C',true);
				$this->Cell(20,6,'NO PROMOVIDOS',1,0,'C',true);
				$this->Cell(20,6,'NO CUPO',1,1,'C',true);
				$this->SetX($x);
				$this->Cell(10,6,'N°',1,0,'C',true);
				$this->Cell(10,6,'%',1,0,'C',true);
				$this->Cell(10,6,'N°',1,0,'C',true);
				$this->Cell(10,6,'%',1,0,'C',true);
				$this->Cell(10,6,'N°',1,0,'C',true);
				$this->Cell(10,6,'%',1,0,'C',true);
				$this->Cell(10,6,'N°',1,0,'C',true);
				$this->Cell(10,6,'%',1,0,'C',true);
				$this->Ln();
				$this->SetFont('helvetica','',8);
			}
		}else{
			$this->Cell(0,5,'RESULTADOS FINALES DESPUÉS DE RECUPERACIONES '.$_SESSION['ano_lec'],0,1,'C');
			$this->SetFont('helvetica','',8);
			$this->Ln(5);
			$this->Cell(0,4,'Fecha de impresión: '.$fec." hora: ".$hor,0,1,'R');
			$this->Ln(5);
			if($this->est<=$this->num_est){
				$this->SetFillColor(240,240,240);
				$this->SetFont('helvetica','B',10);
				$this->Cell(20,6,'Período',1,0,'C',true);
				if($per==5){
					$this->Cell(120,6,"Final del Año",'1',0,'L');
				}else{
					$this->Cell(120,6,$per,'1',0,'L');
				}
				$mar_izq=$this->Getx();
				$this->Ln();
				$this->SetFont('helvetica','B',8);

				$this->anc_nom=(($mar_izq-7-10-10-(count($this->mat_are)+1)*7));
				$this->Cell(20,12,'N°',1,0,'C',true);
				$this->Cell(30,12,'GRADO',1,0,'C',true);
				$this->Cell(10,12,'TOT',1,0,'C',true);
				$x=$this->Getx();
				$this->Cell(20,6,'PROMOVIDOS',1,0,'C',true);
				$this->Cell(20,6,'RECUPERARON',1,0,'C',true);
				$this->Cell(20,6,'NO PROMOVIDOS',1,0,'C',true);
				$this->Cell(20,6,'NO CUPO',1,1,'C',true);
				$this->SetX($x);
				$this->Cell(10,6,'N°',1,0,'C',true);
				$this->Cell(10,6,'%',1,0,'C',true);
				$this->Cell(10,6,'N°',1,0,'C',true);
				$this->Cell(10,6,'%',1,0,'C',true);
				$this->Cell(10,6,'N°',1,0,'C',true);
				$this->Cell(10,6,'%',1,0,'C',true);
				$this->Cell(10,6,'N°',1,0,'C',true);
				$this->Cell(10,6,'%',1,0,'C',true);
				$this->Ln();
				$this->SetFont('helvetica','',8);
			}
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

		if(($coo=="1")||(($_SESSION['categoria']=='empleados')&&($tip=='0'))){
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
		$obj_bd->bd_consultar("SELECT gru, sum(rec), sum(pro), sum(cup), count(gru), niv FROM `v18t` WHERE (niv>='$li') and (niv<='$ls') GROUP BY gru, niv order by CAST(niv AS SIGNED), gru");
		if ($obj_bd->numregistros>0)
		{
			
			$i=1; //recorre todos los GRUPOS
			$fondo=false;
			$tot_des=array(0,0,0,0,0);
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$gru=$registro['gru'];
				$niv=$registro['niv'];
			
				$cp=$gru.";".$per.";";
				$enl_mat='inf_fra.php?cp='.$cp;

				$rec=$registro[1];
				$pro=$registro[2];
				$cup=$registro[3];
				$tot_est=$registro[4];
				$no_pro=$tot_est-$pro-$rec;
				$no_cup=$tot_est-$cup;
				if($niv=='11'){
					$no_cup=$tot_est-$pro-$cup;
				}
								
				$this->SetFillColor(176,238,184);
									
				$this->Cell(20,6,$i,1,0,'C',$fondo);
				$this->Cell(30,6,$gru,1,0,'C',$fondo,$enl_mat);
				$this->Cell(10,6,$tot_est,1,0,'C',$fondo);$tot_des[0]+=$tot_est;
				$this->Cell(10,6,$pro,1,0,'C',$fondo);$tot_des[1]+=$pro;
				$this->Cell(10,6,$obj_fun->redondear($pro/$tot_est*100,0)."%",1,0,'C',$fondo);
				$this->Cell(10,6,$rec,1,0,'C',$fondo);$tot_des[2]+=$rec;
				$this->Cell(10,6,$obj_fun->redondear($rec/$tot_est*100,0)."%",1,0,'C',$fondo);
				$this->Cell(10,6,$no_pro,1,0,'C',$fondo);$tot_des[3]+=$no_pro;
				$this->Cell(10,6,$obj_fun->redondear(($no_pro)/$tot_est*100,0)."%",1,0,'C',$fondo);
				$this->Cell(10,6,$no_cup,1,0,'C',$fondo);$tot_des[4]+=$no_cup;
				$this->Cell(10,6,$obj_fun->redondear($no_cup/$tot_est*100,0)."%",1,1,'C',$fondo);

				$tot_des[$j]+=$mat_des[$j];
				
				$fondo=!$fondo;
				$i++;
			}
			$this->SetFillColor(240,240,240);
			$this->SetFont('helvetica','B',10);
			$this->Cell(20,6,"",1,0,'C',TRUE);
			$this->Cell(30,6,"TOTAL",1,0,'C',TRUE);
			$this->Cell(10,6,$tot_des[0],1,0,'C',TRUE);
			for($j=1;$j<=4;$j++){
				$this->Cell(10,6,$tot_des[$j],1,0,'C',TRUE);
				$this->Cell(10,6,$obj_fun->redondear(($tot_des[$j])/$tot_des[0]*100,0)."%",1,0,'C',$fondo);
			}
			$this->Ln();
		}else{
			$this->Cell(20,6,$i,1,0,'C',$fondo);
			$this->Cell(30,6,$gru,1,0,'C',$fondo,$enl_mat);
			$this->Cell(80,6,'SIN RESULTADOS DE LA COMISIÓN ANTES DE RECUPERACIONES',1,1,'C',true);
			
		}

		$this->comision='D';
		$this->AddPage('P','Letter');
		$obj_bd->bd_consultar("SELECT gru, sum(rec), sum(pro), sum(cup), count(gru), niv FROM `v20t` WHERE (niv>='$li') and (niv<='$ls') GROUP BY gru, niv order by CAST(niv AS SIGNED), gru");
		if ($obj_bd->numregistros>0)
		{
			
			$i=1; //recorre todos los GRUPOS
			$fondo=false;
			$tot_des=array(0,0,0,0,0);
			$this->SetFont('helvetica','',8);
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$gru=$registro['gru'];
				$niv=$registro['niv'];
			
				$cp=$gru.";".$per.";";
				$enl_mat='inf_fra_des.php?cp='.$cp;

				$rec=$registro[1];
				$pro=$registro[2];
				$cup=$registro[3];
				$tot_est=$registro[4];
				$no_pro=$tot_est-$pro;
				$no_cup=$tot_est-$cup;
				if($niv=='11'){
					$no_cup=$tot_est-$pro-$cup;
				}
								
				$this->SetFillColor(176,238,184);
									
				$this->Cell(20,6,$i,1,0,'C',$fondo);
				$this->Cell(30,6,$gru,1,0,'C',$fondo,$enl_mat);
				$this->Cell(10,6,$tot_est,1,0,'C',$fondo);$tot_des[0]+=$tot_est;
				$this->Cell(10,6,$pro,1,0,'C',$fondo);$tot_des[1]+=$pro;
				$this->Cell(10,6,$obj_fun->redondear($pro/$tot_est*100,0)."%",1,0,'C',$fondo);
				$this->Cell(10,6,$rec,1,0,'C',$fondo);$tot_des[2]+=$rec;
				$this->Cell(10,6,$obj_fun->redondear($rec/$tot_est*100,0)."%",1,0,'C',$fondo);
				$this->Cell(10,6,$no_pro,1,0,'C',$fondo);$tot_des[3]+=$no_pro;
				$this->Cell(10,6,$obj_fun->redondear(($no_pro)/$tot_est*100,0)."%",1,0,'C',$fondo);
				$this->Cell(10,6,$no_cup,1,0,'C',$fondo);$tot_des[4]+=$no_cup;
				$this->Cell(10,6,$obj_fun->redondear($no_cup/$tot_est*100,0)."%",1,1,'C',$fondo);

				$tot_des[$j]+=$mat_des[$j];
				
				$fondo=!$fondo;
				$i++;
			}
			$this->SetFillColor(240,240,240);
			$this->SetFont('helvetica','B',10);
			$this->Cell(20,6,"",1,0,'C',TRUE);
			$this->Cell(30,6,"TOTAL",1,0,'C',TRUE);
			$this->Cell(10,6,$tot_des[0],1,0,'C',TRUE);
			for($j=1;$j<=4;$j++){
				$this->Cell(10,6,$tot_des[$j],1,0,'C',TRUE);
				$this->Cell(10,6,$obj_fun->redondear(($tot_des[$j])/$tot_des[0]*100,0)."%",1,0,'C',true);
			}
			$this->Ln();
		}else{
			$this->Cell(20,6,$i,1,0,'C',$fondo);
			$this->Cell(30,6,$gru,1,0,'C',$fondo,$enl_mat);
			$this->Cell(80,6,'SIN RESULTADOS DE LA COMISIÓN DESPUÉS DE RECUPERACIONES',1,1,'C',$fondo);
			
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
	$pdf->comision='A';
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable($header,$grado);
	$pdf->Output();
}
?>