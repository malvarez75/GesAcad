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

	function Header()
	{
		@session_start();
		$obj_sou= new sources();
		$ano=$_SESSION['ano_lec'];

		$var_cp=explode(";",$_REQUEST['cp']);
		$per=$var_cp[0];
		$id_act=$var_cp[1];
	
		$obj_bd = new data();
		$obj_bd->bd_consultar("SELECT * from v21t where (id='$id_act')");
		if ($obj_bd->numregistros>0)
		{
				$registro = $obj_bd->bd_extraer();
				$nom_act=utf8_decode($registro['cp0']);
				$des_act=utf8_decode($registro['cp1']);
				$lugar=utf8_decode($registro['cp2']);	
		}
	    //Logo
	    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',10,5,0,25);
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
	    $this->Ln(10);
		$this->SetFont('times','B',12);
		$this->Cell(0,5,'ESTUDIANTES INSCRITOS A '.strtoupper($_SESSION['nom_sem']).' '.$ano,0,1,'C');
		$this->Ln(5);
		$this->SetFont('times','B',10);
		$this->SetFillColor(240,240,240);


		$this->Cell(25,4,'Período',1,0,'C',true);
		$this->Cell(15,4,$per,'1',0,'C',false);
		$this->Cell(20,4,'Seminario',1,0,'C',true);
		$this->Cell(0,4,$nom_act,1,1,'L',false);
		$this->Cell(25,4,'Lugar',1,0,'C',true);
		$this->Cell(0,4,$lugar,1,1,'L',false);
		$this->Cell(10,4,'N°',1,0,'C',true);
		$this->Cell(15,4,'GRADO','1',0,'C',true);
		$this->Cell(15,4,'COD','1',0,'C',true);
		$this->Cell(50,4,'APELLIDOS',1,0,'C',true);
		$this->Cell(50,4,'NOMBRES',1,0,'C',true);		
		for($i=1;$i<=7;$i++){
			$this->Cell(7,4,'C'.$i,'1',0,'C',true);
		}
		$this->Cell(7,4,'C'.$i,'1',1,'C',true);
		$this->SetFont('times','',10);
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
		$var_cp=explode(";",$_REQUEST['cp']);

		$per=$var_cp[0];
		$id_act=$var_cp[1];

		$obj_bd = new data();
		$obj_bd->bd_consultar("SELECT m10t.gru, m10t.cod_est, m10t.ape_est, m10t.nom_est from (v22t inner join m10t on v22t.cp1=m10t.cod_est) where (cp2='$per') and (cp0='$id_act') order by gru, ape_est, nom_est");
		if ($obj_bd->numregistros>0)
		{
			$this->SetFillColor(176,238,184);
			$i=1;
			$fondo=false;
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();

				$cod_est=utf8_decode($registro['cod_est']);	
				$ape_est=utf8_decode($registro['ape_est']);	
				$nom_est=utf8_decode($registro['nom_est']);	
				$gra=$registro['gru'];	
				
				$this->Cell(10,4,$i,'LR',0,'C',$fondo);
				$this->Cell(15,4,$gra,'LR',0,'L',$fondo);
				$this->Cell(15,4,$cod_est,'LR',0,'L',$fondo);
				$this->Cell(50,4,$ape_est,'LR',0,'L',$fondo);
				$this->Cell(50,4,$nom_est,'LR',0,'L',$fondo);
				for($J=1;$J<=7;$J++){
					$this->Cell(7,4,' ','LR',0,'C',$fondo);
				}
				$this->Cell(7,4,' ','LR',1,'C',$fondo);
				$fondo=!$fondo;
				$i++;
			}
			$this->Cell(0,4,' ','T',1,'C');
		}

		$obj_bd = new data();
		$obj_bd->bd_consultar("SELECT ape_pro, nom_pro from (v21t INNER JOIN m02t ON v21t.cp4=m02t.ced_pro) where (v21t.id='$id_act')");
		if ($obj_bd->numregistros>0)
		{
				$registro = $obj_bd->bd_extraer();
				$ape_pro=utf8_decode($registro['ape_pro']);
				$nom_pro=utf8_decode($registro['nom_pro']);
		}
		$this->Ln(15);
		$this->Cell(50,4,$nom_pro.' '.$ape_pro,'T',1,'L');
		$this->Cell(50,4,"Maestro(a)",0,1,'L');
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