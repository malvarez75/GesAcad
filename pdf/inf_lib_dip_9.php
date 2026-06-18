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
	var $gru;
	var $aux_gru;

	function Header()
	{
		@session_start();
		$obj_sou= new sources();
		$ano=$_SESSION['ano_lec'];
	    //Logo
	    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',10,5,0,25);

		$titulo="LIBRO PARA CONTROL INTERNO DE CERTIFICADOS DE BÁSICA SECUNDARIA";
		$this->SetFont('helvetica','B',10);
	    $reg_sgc="";
	    $obj_bd = new data ();
	    $obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("SELECT * from c03t where (ins='{$_SESSION['ie']}') and (nom_arc='".basename( __FILE__ )."') AND (pla='0')");
		if ($obj_bd->numregistros>0)
		{
			$registro=$obj_bd->bd_extraer();
			$reg_sgc=$registro['reg_sgc'];
		}
	    $this->Cell(0,5,'Folio N°____',0,1,'R');
	    $this->Cell(0,5,$titulo,0,1,'C');
	    $this->Cell(0,5,"AÑO LECTIVO ".$ano,0,1,'C');
	    $this->Cell(0,5,'GRADO '.$this->gru,0,1,'C');
	   	$this->Cell(25,5,$reg_sgc,0,1,'C');
	     //Salto de línea
	    $this->Ln(5);
		$this->SetFont('helvetica','B',10);
		$this->SetFillColor(240,240,240);
		$this->Cell(10,5,'N°',1,0,'C',true);
		$this->Cell(45,5,'NOMBRES',1,0,'C',true);
		$this->Cell(45,5,'APELLIDOS',1,0,'C',true);
		$this->Cell(30,5,'DOCUMENTO',1,0,'C',true);
		$this->Cell(15,5,'ENTREGA',1,0,'C',true);
		$this->Cell(0,5,'FIRMA ESTUDIANTE',1,0,'C',true);
		$this->Ln(5);
		$this->SetFont('helvetica','',10);
	}

	//Pie de página
	function Footer()
	{
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());	
	    //Posición: a 1,5 cm del final
	    $this->SetY(-15);
	    //Arial italic 8
	    $this->SetFont('Arial','I',8);
	    //Número de página
	    $this->SetTextColor(0);
	    $this->Cell(0,4,'Fecha de impresión: '.$fec." hora: ".$hor,'T',1,'R');
	    //Número de páginaS
	    $this->Cell(0,3,'Página '.$this->PageNo().'/{nb}',0,1,'C');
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
		$obj_fun= new functions();

		$anc_col=0;
		$mat_tip_doc=array();

		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd2 = new data();
		$obj_bd2->bd_base_gen();
		$obj_bd2->bd_consultar("Select * from m25t order by cod");
		if($obj_bd2->numregistros>0){
			$i=0;
			while($i<$obj_bd2->numregistros){
				$registro2=$obj_bd2->bd_extraer();
				$mat_tip_doc[$registro2['cod']]=$registro2['sig'];

				$i++;
			}
		}

		$obj_bd->bd_consultar("SELECT gru, m10t.cod_est, ape_est, nom_est, nue, gru_san, eps, num_doc, tip_doc FROM (m10t INNER JOIN m15t ON m10t.cod_est=m15t.cod_est) WHERE (gru like '9%') and (mat='1') and (can='') ORDER BY CAST(niv AS SIGNED), gru, ape_est, nom_est");
		if ($obj_bd->numregistros>0)
		{
			$this->SetFillColor(219,247,223);
			$this->SetFont('helvetica','',10);
			$i=1;
			$fondo=false;
			$this->aux_gru="";
			$this->dir_cur="";
			$this->ult_dir_cur="";
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$this->gru=$registro[0];
				$cod_est=$registro[1];

				$obj_bd1->bd_consultar("Select pro from v20t where cod_est='$cod_est'");
				if($obj_bd1->numregistros>0){
					$registro1 = $obj_bd1->bd_extraer();
					$pro=$registro1['pro'];
					if($pro=='1'){
						$ape_est=utf8_decode($registro[2]);	
						$nom_est=utf8_decode($registro[3]);	
						$nue=$registro[4];
						$gru_san=$registro[5];
						$eps=utf8_decode($registro[6]);
						$num_doc=$registro[7];
						$tip_doc=$mat_tip_doc[$registro[8]];

						if($this->aux_gru!=$this->gru){
							if($this->aux_gru!=""){
								$this->Cell(0,5,"  ",'T',1,'R',false);
								$this->Ln(16);
							    $this->SetFont('helvetica','BI',10);
							    $this->Cell(70,4,$_SESSION['nom_rec'],'T',0,'L');
							    $this->Cell(15,4,'',0,0,'L');
							    $this->Cell(70,4,$_SESSION['nom_sec'],'T',0,'L');
							    $this->Cell(0,4,'',0,1,'L');
							    $this->SetFont('helvetica','I',10);
							    $this->Cell(85,4,$_SESSION['doc_rec'],0,0,'L');
							    $this->Cell(0,4,$_SESSION['doc_sec'],0,1,'L');
							    $this->Cell(85,4,'Rector(a)',0,0,'L');
							    $this->Cell(0,4,'Secretario(a)',0,1,'L');
							}
							
							$this->AddPage('P','Letter');
							$this->aux_gru=$this->gru;
							$l=1;
						}
						if($nue=="1"){
							$this->SetFont('helvetica','I',10);
						}else{
							$this->SetFont('helvetica','',10);
						}


						$this->Cell(10,5,$l,'LBR',0,'C',$fondo);
						$this->Cell(45,5,$nom_est,'LBR',0,'L',$fondo);
						$this->Cell(45,5,$ape_est,'LBR',0,'L',$fondo);
						$this->Cell(30,5,$tip_doc." ".$num_doc,'LBR',0,'L',$fondo);
						$this->Cell(15,5,date('d-m-Y',strtotime($_SESSION['fin_4'])),'LBR',0,'L',$fondo);
						$this->Cell(0,5,'','LBR',0,'L',$fondo);
						$this->Ln(5);
						$fondo=!$fondo;
						$l+=1;
					}
				}	
				$i+=1;		
			}
			if($this->aux_gru!=""){
				$this->Cell(0,5,"  ",'T',1,'R',false);
				$this->Ln(16);
			    $this->SetFont('helvetica','BI',10);
			    $this->Cell(70,4,$_SESSION['nom_rec'],'T',0,'L');
			    $this->Cell(15,4,'',0,0,'L');
			    $this->Cell(70,4,$_SESSION['nom_sec'],'T',0,'L');
			    $this->Cell(0,4,'',0,1,'L');
			    $this->SetFont('helvetica','I',10);
			    $this->Cell(85,4,$_SESSION['doc_rec'],0,0,'L');
			    $this->Cell(0,4,$_SESSION['doc_sec'],0,1,'L');
			    $this->Cell(85,4,'Rector(a)',0,0,'L');
			    $this->Cell(0,4,'Secretario(a)',0,1,'L');
			}
		}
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
	$pdf=new PDF();
	//Títulos de las columnas
	$header=array('','');
	//Carga de datos
	$pdf->AliasNbPages();
	$pdf->SetMargins(10,10,10);
	$pdf->FancyTable($header,$grado);
	$pdf->Output();
}
?>