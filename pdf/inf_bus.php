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

	function Header()
	{
	    //Logo
	    @session_start();
	    $obj_sou= new sources();
	    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',10,5,0,25);

		$titulo=trim($_REQUEST['t']);

		$var_cp=explode(";",$_REQUEST['cp']);
		$tabla=$var_cp[0];
		$cam_buscar=$var_cp[1];
		$buscar=$var_cp[2];
		$o_c=$var_cp[3];
		$signo=$var_cp[4];
		@session_start();
		$ano=$_SESSION['ano_lec'];


		switch ($cam_buscar) {
			case 'cod_est':
				$tit_bus='CÓDIGO';
				break;
			case 'ape_est':
				$tit_bus='APELLIDOS';
				break;
			case 'nom_est':
				$tit_bus='NOMBRES';
				break;
			case 'gru':
				$tit_bus='GRUPO';
				break;			
		}

	    //Título
	    $this->SetFont('helvetica','B',12);
	    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion),0,1,'R');
	    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion2),0,1,'R');
	    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion3),0,1,'R');
	    //Salto de línea
	     $this->SetFont('helvetica','I',12);
		$this->Cell(0,5,utf8_decode($titulo),0,1,'C');
		$this->Ln(5);
		$this->SetFont('helvetica','B',10);
		$this->SetFillColor(240,240,240);
		$this->Cell(25,5,'AÑO',1,0,'L',true);
		$this->Cell(30,5,$ano,1,0,'L',false);
		$this->Cell(30,5,$tit_bus,1,0,'L',true);
		$this->Cell(0,5,$buscar,1,1,'L',false);
		$this->Cell(10,5,'N°',1,0,'C',true);
		$this->Cell(15,5,'CÓD',1,0,'C',true);
		$this->Cell(60,5,'APELLIDOS',1,0,'C',true);
		$this->Cell(60,5,'NOMBRES',1,0,'C',true);
		$this->Cell(0,5,'GRUPO',1,0,'C',true);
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
	    $this->Cell(0,4,'Fecha de impresión: '.$fec." hora: ".$hor,0,1,'R');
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

		$var_cp=explode(";",$_REQUEST['cp']);
		$tabla=$var_cp[0];
		$cam_buscar=$var_cp[1];
		$buscar=$var_cp[2];
		$o_c=$var_cp[3];
		$signo=$var_cp[4];

		$obj_bd = new data();
		$obj_bd->bd_listado_consulta($tabla,$cam_buscar,$buscar,$o_c,$signo);
		if ($obj_bd->numregistros > 0)
		{
			if(count($obj_bd->listado)>0)
            {
            	$this->SetFillColor(219,247,223);
            	$this->SetFont('helvetica','',10);
				$i=1;
				$fondo=false;
				foreach ($obj_bd->listado as $registro) 
				{		  
					$cod_est=$registro[0];
					$ape_est=utf8_decode($registro[1]);	
					$nom_est=utf8_decode($registro[2]);
					$gru=utf8_decode($registro[3]);		
						
					$this->Cell(10,5,$i,'LBR',0,'C',$fondo);
					$this->Cell(15,5,$cod_est,'LBR',0,'C',$fondo);
					$this->Cell(60,5,$ape_est,'LBR',0,'L',$fondo);
					$this->Cell(60,5,$nom_est,'LBR',0,'L',$fondo);
					$this->Cell(0,5,$gru,'LBR',1,'L',$fondo);
				
					$fondo=!$fondo;
					$i+=1;
				}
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
	$pdf->AliasNbPages();
	$pdf->SetMargins(10,10,10);
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable($header,$grado);
	$pdf->Output();
}
?>