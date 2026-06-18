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

	function Header()
	{
	    //Logo
	    @session_start();
	    $obj_sou= new sources();
	    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',10,5,0,25);

		$titulo="DIRECTORIO DE ESTUDIANTES";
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
    	
		$ano=$_SESSION['ano_lec'];
		$this->SetFont('helvetica','B',10);
		$this->SetFillColor(240,240,240);
		$this->Cell(25,5,'AÑO',1,0,'L',true);
		$this->Cell(20,5,$ano,1,0,'L',false);
		$this->Cell(30,5,'GRUPO',1,0,'L',true);
		$this->Cell(0,5,$this->gru,1,1,'L',false);
		$this->Cell(10,5,'N°',1,0,'C',true);
		$this->Cell(20,5,'CÓD',1,0,'C',true);
		$this->Cell(60,5,'NOMBRE',1,0,'C',true);
		$this->Cell(45,5,'CORREO ELECTRÓNICO',1,0,'C',true);
		$this->Cell(0,5,'CELULAR',1,0,'C',true);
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
	    if($this->ult_dir_cur==""){
	    	$this->ult_dir_cur=$this->dir_cur;
	    }
	    $this->Cell(80,4,'Director(a) de Curso: '.$this->ult_dir_cur,'T',0,'L');
	    $this->Cell(0,4,'Fecha de impresión: '.$fec." hora: ".$hor,'T',1,'R');
	    if($this->aux_gru!=$this->gru){
    		$this->ult_dir_cur=$this->dir_cur;
    	}//Número de páginaS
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
		$gru=$var_cp[0];
		$anc_col=0;

		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd->bd_consultar("SELECT gru, m10t.cod_est, ape_est, nom_est, cel_est FROM (m10t) WHERE (gru='$gru') and (mat='1') and (can='') ORDER BY CAST(niv AS SIGNED), gru, ape_est, nom_est");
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
				$ape_est=utf8_decode($registro[2]);	
				$nom_est=utf8_decode($registro[3]);
				$cel_est=$registro[4];

				$nom_acu='';
				$cel_acu='';
				$cor_acu='';
				$obj_bd1->bd_consultar("SELECT con_adi, tel_con_adi, cor_con_adi FROM (m11t) WHERE (cod_est='$cod_est')");
				if ($obj_bd1->numregistros>0){
					$registro1 = $obj_bd1->bd_extraer();
					$nom_acu=utf8_decode($registro1['con_adi']);
					$cel_acu=$registro1['tel_con_adi'];
					$cor_acu=$registro1['cor_con_adi'];
				}
				$nom_pad='';
				$cel_pad='';
				$cor_pad='';
				$obj_bd1->bd_consultar("SELECT * FROM (m12t) WHERE (cod_est='$cod_est')");
				if ($obj_bd1->numregistros>0){
					$registro1 = $obj_bd1->bd_extraer();
					$nom_pad=utf8_decode($registro1['nom']);
					if($registro1['nom2']!=""){$nom_pad .= " ".utf8_decode($registro1['nom2']);}	
					if($registro1['ape1']!=""){$nom_pad .= " ".utf8_decode($registro1['ape1']);}	
					if($registro1['ape2']!=""){$nom_pad .= " ".utf8_decode($registro1['ape2']);}
					$cel_pad=$registro1['cel'];
					$cor_pad=$registro1['cor'];
				}
				$nom_mad='';
				$cel_mad='';
				$cor_mad='';
				$obj_bd1->bd_consultar("SELECT * FROM (m13t) WHERE (cod_est='$cod_est')");
				if ($obj_bd1->numregistros>0){
					$registro1 = $obj_bd1->bd_extraer();
					$nom_mad=utf8_decode($registro1['nom']);
					if($registro1['nom2']!=""){$nom_mad .= " ".utf8_decode($registro1['nom2']);}	
					if($registro1['ape1']!=""){$nom_mad .= " ".utf8_decode($registro1['ape1']);}	
					if($registro1['ape2']!=""){$nom_mad .= " ".utf8_decode($registro1['ape2']);}
					$cel_mad=$registro1['cel'];
					$cor_mad=$registro1['cor'];
				}

				if($this->aux_gru!=$this->gru){
					if($this->aux_gru!=""){
						$this->Cell(0,5,"  ",'T',1,'R',false);
					}
					$obj_bd1 = new data();
					$obj_bd1->bd_consultar("SELECT gru, nom_pro, ape_pro FROM (m03t INNER JOIN m02t ON m03t.ced_pro=m02t.ced_pro) WHERE gru='{$this->gru}'");
					if ($obj_bd1->numregistros>0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						$ape_pro=utf8_decode($registro1['ape_pro']);	
						$nom_pro=utf8_decode($registro1['nom_pro']);	
						$this->dir_cur=$nom_pro." ".$ape_pro;
					}
					$this->AddPage('P','Letter');
					$this->aux_gru=$this->gru;
					$l=1;
				}
				if($nue=="1"){
					$this->SetFont('helvetica','BI',10);
				}else{
					$this->SetFont('helvetica','B',10);
				}

				$this->Cell(10,5,$l,'LR',0,'C',$fondo);
				$this->Cell(20,5,$cod_est,'LR',0,'C',$fondo);
				$this->Cell(60,5,$ape_est." ".$nom_est,'LR',0,'L',$fondo);
				$this->Cell(45,5,"",'LR',0,'C',$fondo);
				$this->Cell(0,5,$cel_est,'LR',0,'L',$fondo);
				$this->Ln(5);
				$this->SetFont('helvetica','I',10);
				$this->Cell(10,5,' ','LR',0,'C',$fondo);
				$this->Cell(20,5,'Padre','LR',0,'R',$fondo);
				$this->Cell(60,5,$nom_pad,'LR',0,'R',$fondo);
				$this->Cell(45,5,$cor_pad,'LR',0,'R',$fondo);
				$this->Cell(0,5,$cel_pad,'LR',0,'L',$fondo);
				$this->Ln(5);
				$this->Cell(10,5,' ','LR',0,'C',$fondo);				
				$this->Cell(20,5,'Madre','LR',0,'R',$fondo);
				$this->Cell(60,5,$nom_mad,'LR',0,'R',$fondo);
				$this->Cell(45,5,$cor_mad,'LR',0,'R',$fondo);
				$this->Cell(0,5,$cel_mad,'LR',0,'L',$fondo);
				$this->Ln(5);
				$this->Cell(10,5,' ','LR',0,'C',$fondo);
				$this->Cell(20,5,'Acudiente','LR',0,'R',$fondo);
				$this->Cell(60,5,$nom_acu,'LR',0,'R',$fondo);
				$this->Cell(45,5,$cor_acu,'LR',0,'R',$fondo);
				$this->Cell(0,5,$cel_acu,'LR',0,'L',$fondo);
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