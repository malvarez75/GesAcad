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
	var $mes;
	var $ult_mes;

	function Header()
	{
	    //Logo
	    $obj_sou= new sources();
	    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',10,5,0,25);

	    @session_start();
		$ano=$_SESSION['ano_lec'];
		$titulo="FECHAS DE CUMPLEAÑOS DE MAESTROS ".$ano;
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
	    $this->SetFont('helvetica','I',12);
	    //$this->Ln(5);
    	$this->MultiCell(0,5,$titulo,'T','C');
    	$this->Ln(3);
	}

	function encabezado(){
		$obj_fun= new functions();

		$this->SetFont('helvetica','B',10);
		$this->SetFillColor(240,240,240);
		$this->Cell(25,5,'Mes',1,0,'L',true);
		$this->Cell(0,5,strtoupper($obj_fun->mes_texto($this->mes)),1,1,'L',false);
		$this->Cell(10,5,'N°',1,0,'C',true);
		$this->Cell(20,5,'DÍA',1,0,'C',true);
		$this->Cell(20,5,'CÉDULA',1,0,'L',true);
		$this->Cell(50,5,'APELLIDOS',1,0,'C',true);
		$this->Cell(50,5,'NOMBRES',1,0,'C',true);
		$this->Cell(0,5,'SECCIÓN',1,1,'C',true);
		$this->SetFont('helvetica','',10);
		$this->SetFillColor(219,247,223);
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
	function FancyTable()
	{
		$obj_fun= new functions();

		$anc_col=0;

		$obj_bd = new data();
		$obj_bd->bd_consultar("SELECT ced_pro, fec_nac, ape_pro, nom_pro, sec, day(fec_nac) as dia, month(fec_nac) as mes, year(fec_nac) as ano from m02t order by mes, day(fec_nac), ape_pro, nom_pro");
		if ($obj_bd->numregistros>0){
			
			$this->SetFont('helvetica','',10);
			$i=1;
			$l=1;
			$fondo=false;
			$this->ult_mes="";
			while ($i<=($obj_bd->numregistros)){
				$registro = $obj_bd->bd_extraer();
				$ced_pro=$registro[0];				
				$fec_nac=date("d",strtotime($registro[1]));
				$ape_pro=utf8_decode($registro[2]);	
				$nom_pro=utf8_decode($registro[3]);	
				$sec=$registro[4];
				switch ($sec) {
					case '0':
						$seccion="Preescolar a 5°";
						break;
					case '1':
						$seccion="6° a 11°";
						break;
					case '2':
						$seccion="Preescolar a 11°";
						break;
				}

				$this->mes=date("m",strtotime($registro[1]));
				if($this->mes!=$this->ult_mes){
					$this->Ln();
					$this->encabezado();
					$this->ult_mes=$this->mes;
				}

				$this->Cell(10,5,$l,'LBR',0,'C',$fondo);
				$this->Cell(20,5,$fec_nac,'LBR',0,'C',$fondo);
				$this->Cell(20,5,$ced_pro,'LBR',0,'C',$fondo);
				$this->Cell(50,5,$ape_pro,'LBR',0,'L',$fondo);
				$this->Cell(50,5,$nom_pro,'LBR',0,'L',$fondo);
				$this->Cell(0,5,$seccion,'LBR',0,'L',$fondo);
				$this->Ln(5);
				$fondo=!$fondo;
				$i+=1;
				$l+=1;
			}
			$this->Cell(0,5,"  ",'T',1,'R',false);
		}
	}
}
//Creación del objeto de la clase heredada
@session_start();
$t=$_SESSION['ced_pro'];
if($t==""){
	session_unset();
	echo "<script>window.location='index.php'</script>";
}else{
	$pdf=new PDF();
	//Títulos de las columnas
	$pdf->AliasNbPages();
	$pdf->AddPage('P','Letter');
	$pdf->SetMargins(10,10,10);
	$pdf->FancyTable();
	$pdf->Output();
}
?>