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
function Header()
{
    //Logo
    @session_start();
    $obj_sou= new sources();
    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',20,15,25);
    //Arial bold 8
    $this->SetFont('helvetica','',12);
    //Movernos a la derecha
    //Título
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
    $this->Cell(0,5,'CITACIÓN A PADRES FAMILIAS',0,1,'R');
    //Salto de línea
    $this->Ln(10);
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
	if ($len_mot<($w-5) ){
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
    //Colores, ancho de línea y fuente en negrita
	date_default_timezone_set("America/Bogota");
	@session_start();
	$ano=$_SESSION['ano_lec'];
	$ced_pro=$_SESSION['ced_pro'];
	$tip=$_SESSION['tip'];
	$sec=$_SESSION['sec'];

	$obj_sou= new sources();
	$obj_fun= new functions();

	$per=$obj_sou->buscar_periodo();
	
	$id=$obj_fun->decrypt($_REQUEST['id']);

	$obj_bd = new data();
	$obj_bd->bd_consultar("Select cod_est, cod_asi, gru, fec_cit, hor_cit from v11t where (id='$id')");
	if ($obj_bd->numregistros > 0)
	{
		$r = $obj_bd->bd_extraer();
		$fec=date("Y-m-d",strtotime($r['fec_cit']));
		$dia_cit=date("d",strtotime($r['fec_cit']));
		$mes_cit=date("m",strtotime($r['fec_cit']));
		$ano_cit=date("Y",strtotime($r['fec_cit']));

		$hor=date("H:i",strtotime($r['hor_cit']));
		$gru=$r['gru'];
		$asi=$r['cod_asi'];
		$cod=$r['cod_est'];

		if($tip=="1"){
			$nom_asi = "Coordinación";
		}else{
			$obj_bd1 = new data ();
			$obj_bd1->bd_consultar("SELECT * from m05t where (cod='{$asi}')");
			if ($obj_bd1->numregistros>0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$nom_asi = utf8_decode($registro1['des']);
			}
		}
		$obj_bd1 = new data ();
		$obj_bd1->bd_consultar("Select m10t.cod_est, ape_est, nom_est, m12t.cor, m13t.cor from ((m10t inner join m12t on m10t.cod_est=m12t.cod_est) inner join m13t on m10t.cod_est=m13t.cod_est) where (m10t.cod_est='$cod')");
		if ($obj_bd1->numregistros>0)
		{
			$registro1 = $obj_bd1->bd_extraer();
			$ape_est=utf8_decode($registro1['ape_est']);
			$nom_est=utf8_decode($registro1['nom_est']);
		}
	}

	$sql="SELECT * from m02t where (ced_pro='$ced_pro')";
	$obj_bd1 = new data ();
	$obj_bd1->bd_consultar($sql);
	if ($obj_bd1->numregistros>0)
	{
		$registro1 = $obj_bd1->bd_extraer();
		$ced = $registro1['ced_pro'];
		$nom_pro = utf8_decode($registro1['nom_pro']);
		$ape_pro = utf8_decode($registro1['ape_pro']);
	}

	$this->SetFont('helvetica','B',11);
	$this->Cell(85,5,'Señor(es) Padre(s) de Familia del estudiante: ',0,0,'L');
	$this->SetFont('helvetica','',11);
	$this->Cell(0,5,$nom_est." ".$ape_est,"B",1,'L');	
	$this->SetFont('helvetica','B',11);
	$this->Cell(25,5,'del grado: ',0,0,'L');
	$this->SetFont('helvetica','',11);
	$this->Cell(20,5,$gru,"B",1,'L');
	$this->SetFont('helvetica','B',11);
	$this->Ln();
	$this->Cell(95,5,'Deseamos tener un diálogo con usted(es) el día :',0,0,'L');
	$this->SetFont('helvetica','',11);
	$this->Cell(0,5,$dia_cit.' de '.$obj_fun->mes_texto($mes_cit).' de '.$ano_cit.' a las '.$hor,0,1,'L');
	$this->Ln();
	$this->SetFont('helvetica','B',11);
	if($tip=="1"){
		$this->Cell(0,5,'Deben presentarse ante el Coordinador de Sección.',0,1,'L');	
	}else{
		$this->Cell(0,5,'Deben presentarse con el maestro de '.$nom_asi.'.',0,1,'L');
	}
	$this->Ln(20);				
	$this->SetFont('helvetica','B',11);
	$this->Cell(30,5,'Cordialmente, ',0,0,'L');	
	$this->SetFont('helvetica','',11);
	$this->Cell(0,5,$nom_pro." ".$ape_pro,"B",1,'L');
	
}
}
//Creación del objeto de la clase heredada
@session_start();
$ced=$_SESSION['ced_pro'];
if($ced=="")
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
	$pdf->SetMargins(20,20,20);
	$tamano=array(216,279/2);
	$pdf->AddPage('L',$tamano);
	$pdf->FancyTable($header,$grado);
	$pdf->Output();
}
?>