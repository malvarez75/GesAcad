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
	var $dir_cur;
	var $ult_dir_cur;
	var $imp_enc=false;

	function Header()
	{
		if($this->imp_enc){
			@session_start();
			$ano=$_SESSION['ano_lec'];
		    //Logo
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
		    $obj_sou= new sources();
		    $this->Cell(0,5,'Folio N°____',0,1,'R');
		    $this->Cell(0,5,$titulo,0,1,'C');
		    $this->Cell(0,5,"BACHILLERES ".$ano,0,1,'C');
		   	 //Salto de línea
		    $this->Ln(5);
			$this->SetFont('helvetica','B',10);
			$this->SetFillColor(247,241,49);
			$this->Cell(10,5,'N°',1,0,'C',true);
			$this->Cell(45,5,'NOMBRES',1,0,'C',true);
			$this->Cell(45,5,'APELLIDOS',1,0,'C',true);
			$this->Cell(45,5,'DOCUMENTO',1,0,'C',true);
			$this->Cell(20,5,'ENTREGA',1,0,'C',true);
			$this->Cell(0,5,'FIRMA ESTUDIANTE',1,0,'C',true);
			$this->Ln(5);
			$this->SetFont('helvetica','',10);
		}
	}

	//Pie de página
	function Footer()
	{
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
		$obj_sou= new sources();

		$anc_col=0;
		$mat_tip_doc=array();

		$obj_bd = new data();
		$obj_bd->bd_base_gen();

		@session_start();
		$ano=$_SESSION['ano_lec'];
		$reg_sgc="";
	    $obj_bd = new data ();
	    $obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("SELECT * from c03t where (ins='{$_SESSION['ie']}') and (nom_arc='".basename( __FILE__ )."') AND (pla='0')");
		if ($obj_bd->numregistros>0)
		{
			$registro=$obj_bd->bd_extraer();
			$reg_sgc=$registro['reg_sgc'];
		}
	    //Salto de línea

		$obj_bd->bd_consultar("SELECT ape_est, nom_est, tip_doc, num_doc, fec_gra, num_act, pro FROM m31t WHERE (ano='{$_SESSION['ano_lec']}') ORDER BY ape_est, nom_est");
		if ($obj_bd->numregistros>0)
		{
			$this->SetFillColor(255,255,255);
			$this->SetDrawColor(35,135,50);
			$this->SetLineWidth(0.5);
			$this->SetFont('helvetica','',10);
			$i=1;
			$fondo=false;
			$this->aux_gru="";
			$this->dir_cur="";
			$this->ult_dir_cur="";
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();

				if($i==1){
					$dia_fec_gra=date("d",strtotime($registro['fec_gra']));
					$mes_fec_gra=date("m",strtotime($registro['fec_gra']));
					$ano_fec_gra=date("Y",strtotime($registro['fec_gra']));
					$mes_fec_gra=strtoupper($obj_fun->mes_texto($mes_fec_gra));

					$x=$this->GetPageWidth()/2-45/2;
				    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',$x,10,45,($obj_sou->logo_height/$obj_sou->logo_width*45));
				    //Arial bold 8
				     //Movernos a la derecha
				    //Título
				    $this->Ln(45);
					$this->SetFont('helvetica','BI',11);
					$this->Cell(0,5,$reg_sgc,0,1,'C');
					$this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion),0,1,'C');
				    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion3),0,1,'C');
					$this->Ln();	
					$this->Cell(0,5,"BACHILLERES ".$ano,0,1,'C');	
					$this->Ln(5);
					$this->SetDrawColor(35,135,50);
					$this->SetLineWidth(0.5);
					$this->SetFillColor(137,224,150);
					$this->SetFont('helvetica','B',11);
					$this->Cell(0,5,"LIBRO PARA CONTROL",1,1,'C',true);
					$this->Cell(0,5,"ACTA N°".$registro['num_act'],1,1,'C',true);
					$this->Cell(0,5,"",'LR',1,'C');
					$this->Cell(0,5,utf8_decode($obj_sou->decreto),'LR',1,'C');
					$this->SetFont('helvetica','',11);
					$this->Cell(0,5,"",'LR',1,'C');
					$anc_col=$this->GetPageWidth()/2-20;
					$this->Cell($anc_col,5,"INSTITUCIÓN : ".utf8_decode($obj_sou->nombre_organizacion3),'L',0,'L');
					$this->Cell($anc_col,5,"JORNADA : ÚNICA",'R',1,'L');
					$this->Cell(0,5,"",'LR',1,'C');
					$this->Cell(0,5,"DIRECCIÓN : ".utf8_decode($obj_sou->direccion),'LR',1,'L');
					$this->Cell(0,5,"",'LR',1,'C');
					$this->Cell($anc_col,5,"PROMOCIÓN : ".utf8_decode($registro['pro']),'L',0,'L');
					$this->Cell($anc_col,5,"TÍTULO : BACHILLER ACADÉMICO",'R',1,'L');
					$this->Cell(0,5,"",'LR',1,'C');
					$this->Cell($anc_col,5,"INSCRIPCIÓN S.E. : ".$obj_sou->dane,'L',0,'L');
					$this->Cell($anc_col,5,"REGISTRO DANE : ".$obj_sou->reg_se,'R',1,'L');
					$this->Cell(0,5,"",'LR',1,'C');
					$this->Cell($anc_col,5,"RESOLUCIÓN N° ".strtoupper($obj_sou->resolucion_sec),'L',0,'L');
					$this->Cell($anc_col,5,"FECHA DE GRADO : ".$dia_fec_gra." DE ".$mes_fec_gra." DE ".$ano_fec_gra,'R',1,'L');
					$this->Cell(0,5,"",'LR',1,'C');
					$this->Cell(0,5,mb_strtoupper(utf8_decode($obj_sou->licencia)),'LR',1,'L');
					$this->Cell(0,5,"",'LR',1,'C');
					$this->Cell($anc_col,5,"RECTOR(A) FIRMANTE : ".mb_strtoupper($_SESSION['nom_rec']),'L',0,'L');
					$this->Cell($anc_col,5,strtoupper($_SESSION['doc_rec']),'R',1,'L');
					$this->Cell(0,5,"",'LR',1,'C');
					$this->Cell($anc_col,5,"SECRETARIO(A) FIRMANTE : ".mb_strtoupper($_SESSION['nom_sec']),'L',0,'L');
					$this->Cell($anc_col,5,strtoupper($_SESSION['doc_sec']),'R',1,'L');
					$this->Cell(0,5,"",'LR',1,'C');
					$this->Cell(0,5,"",1,1,'C',true);
					$this->imp_enc=true;
					$this->SetMargins(20,10,20);
					$this->AddPage('L','Letter');
					
				}
				$this->gru=$registro[0];
				
				$ape_est=utf8_decode($registro['ape_est']);	
				$nom_est=utf8_decode($registro['nom_est']);	
				$num_doc=$registro['num_doc'];
				$tip_doc=utf8_decode($registro['tip_doc']);
				$fec_gra=$registro['fec_gra'];

				$this->SetFont('helvetica','',10);
				
				$this->Cell(10,5,$i,'LBR',0,'C',$fondo);
				$this->Cell(45,5,$nom_est,'LBR',0,'L',$fondo);
				$this->Cell(45,5,$ape_est,'LBR',0,'L',$fondo);
				$this->Cell(45,5,$tip_doc." ".$num_doc,'LBR',0,'L',$fondo);
				$this->Cell(20,5,date('d-m-Y',strtotime($fec_gra)),'LBR',0,'L',$fondo);
				$this->Cell(0,5,'','LBR',0,'L',$fondo);
				$this->Ln(5);
				$fondo=!$fondo;
					
				
				$i+=1;			
			}
			$this->Cell(0,5,"  ",'T',1,'R',false);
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
	$pdf->AddPage('L','Letter');
	$pdf->AliasNbPages();
	$pdf->SetMargins(20,10,20);
	$pdf->FancyTable($header,$grado);
	$pdf->Output();
}
?>