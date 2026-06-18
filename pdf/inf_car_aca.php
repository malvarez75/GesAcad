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
	function Header()
	{
	    //Logo
	    $obj_sou= new sources();
	    $this->Image('../img/logos_'.$_SESSION['ie'].'/identidad.png',25,10,0,25);
	    //Título

		@session_start();
		$ano=$_SESSION['ano_lec'];
	    //Salto de línea
	    $this->Ln(15);
	    $this->SetFont('helvetica','BI',12);
    	$this->Cell(0,6,'CARGA ACADÉMICA '.$ano,0,1,'C');
    	$this->Cell(0,6,"MAESTROS ",0,1,'C');
		$this->Ln(6);
		$this->SetFont('helvetica','',12);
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
	    $this->Cell(0,4,'Fecha de impresión: '.$fec." hora: ".$hor,"T",1,'R');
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
		@session_start();
		$obj_bd = new data();
		$obj_bd->bd_consultar("SELECT * FROM m02t ORDER BY nom_pro, ape_pro");
		if ($obj_bd->numregistros>0)
		{
			$this->SetFont('helvetica','',10);
			$i=1;
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$ced_pro=$registro['ced_pro'];
				$nom_pro=utf8_decode($registro['nom_pro']);	
				$ape_pro=utf8_decode($registro['ape_pro']);	

				$obj_bd2 = new data();
				$obj_bd2->bd_consultar("SELECT cod_asi, gru FROM v01t WHERE (ced_pro='$ced_pro') and (est='1') ORDER BY CAST(cod_asi AS SIGNED), CAST(gru AS SIGNED)");
				if ($obj_bd2->numregistros>0)
			    {	
			    	$this->AddPage('P','Letter');
					$this->SetFont('helvetica','B',12);
					$this->Cell(40,6,'Maestro (a):','T',0,'L');
					$this->SetFont('helvetica','BI',12);
					$this->Cell(0,6,$nom_pro." ".$ape_pro,'T',1,'L');
					$this->SetFont('helvetica','B',12);
					$this->Cell(40,6,'Cédula:',0,0,'L');
					$this->SetFont('helvetica','I',12);
					$this->Cell(40,6,$ced_pro,0,1,'L');

			    	$this->SetFont('helvetica','B',12);
					$this->Cell(10,6,'N°',1,0,'C');
					$this->Cell(20,6,'GRUPO',1,0,'C');
					$this->Cell(120,6,'ASIGNATURA',1,0,'C');
					$this->Cell(0,6,'IH',1,1,'C');
					$this->SetFont('helvetica','',12);
					$j=1;
					$aux_asi="";
					$tot=0;
					$aux_sem="";
					while ($j<=($obj_bd2->numregistros))
					{
						$registro2 = $obj_bd2->bd_extraer();
						$cod_asi=$registro2['cod_asi'];
						$gru=$registro2['gru'];
						$mat_gru=explode("-",$gru);
						$niv=$mat_gru[0];

						if($aux_asi!=$cod_asi){
							$aux_asi=$cod_asi;
							$aux_niv="";
							$obj_bd3 = new data();
							$obj_bd3->bd_consultar("SELECT cod, des, n_1, n0, n1, n2, n3, n4, n5, n6, n7, n8, n9, n10, n11, agr_niv FROM m05t WHERE (cod='$cod_asi')");
							if ($obj_bd3->numregistros>0)
							{
								$registro3 = $obj_bd3->bd_extraer();
							}
						}
						$des_asi=utf8_decode($registro3['des']);
						switch ($niv){
							case 'J':
								$niv='_1';
								break;
							case 'T':
								$niv='0';
								break;
						}
						$ih=$registro3['n'.$niv];
						$agr_niv=$registro3['agr_niv'];
						$this->Cell(10,6,$j,1,0,'R');
						$this->Cell(20,6,$gru,1,0,'C');
						$this->Cell(120,6,$des_asi,1,0,'L');
						$this->Cell(0,6,$ih,1,1,'C');
						if($agr_niv==""){
							$tot+=$ih;
						}else{
							if($aux_niv!=$niv){
								if(substr($des_asi,0,3)!="Sem"){
									$tot+=$ih;
									$aux_niv=$niv;
								}else{
									if($aux_sem==""){
										$tot+=$ih;
										$aux_sem=1;
									}
								}
							}
						}
						$j++;
					}
					$this->SetFont('helvetica','B',12);
					$this->Cell(150,6,'TOTAL',1,0,'C');
					$this->Cell(0,6,$tot." Horas",1,1,'C');
					
					$this->Ln(20);
					$y=$this->GetY();
				    $filename='../img/logos_'.$_SESSION['ie'].'/firma_rep.png';
				    if(file_exists($filename)){
				    	$this->Image('../img/logos_'.$_SESSION['ie'].'/firma_rep.png',30,$y-13,60,15);
				    }
					$this->SetFont('helvetica','B',12);
					$this->Cell(70,6,$_SESSION['nom_rec'],'T',1,'L');
					$this->Cell(0,6,$_SESSION['doc_rec'],0,1,'L');
				}
				
				$i+=1;
				$l+=1;				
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
	$pdf->SetMargins(30,20,10);
	
	$pdf->FancyTable();
	$pdf->Output();
}
?>