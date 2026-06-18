<?php
@session_start();
require('../class_'.$_SESSION['ie'].'/sources.php');
require('../class/functions.php');
require('../class/data.php');
$obj_sou= new sources();
define('FPDF_FONTPATH',$obj_sou->font_pad_fpdf);
require('fpdf.php');

class PDF extends PDF_diag
{
//Cabecera de página
function Header()
{
    //Logo
	$sec=$_REQUEST["s"];
	$per=$_REQUEST["p"];
	$ano=date('Y', time());
	switch ($sec)
	{
		case "1":
			$seccion="INFANTIL";
			break;
		case "2":
			$seccion="3° a 5°";
			break;
		case "3":
			$seccion="6° a 8°";
			break;
		case "4":
			$seccion="9° a 11°";
			break;
				
	}
	@session_start();
	$obj_sou= new sources();
    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',30,15,25);
    //Arial bold 8
    $this->SetFont('times','B',14);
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
    //Salto de línea
    $this->Ln(10);
	$this->SetFont('times','B',12);
	$this->Cell(0,5,'INFORME DE OBSERVACIONES SECCIÓN '.$seccion,0,1,'C');
	$this->Ln(5);
	$this->Cell(0,5,'COMPARATIVO ENTRE GRADOS SEGÚN EL TIPO DE FALTA. AÑO '.$ano.' BIMESTRE '.$per,0,1,'L');
	$this->Ln(5);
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
    //Colores, ancho de línea y fuente en negrita
	$sec=$_REQUEST["s"];
	
	switch ($sec)
	{
		case "1":
			$pri_gra=0;
			$ult_gra=2;
			break;
		case "2":
			$pri_gra=3;
			$ult_gra=5;
			break;
		case "3":
			$pri_gra=6;
			$ult_gra=8;
			break;
		case "4":
			$pri_gra=9;
			$ult_gra=11;
			break;
	}
	

	for($i=1;$i<=3;$i++)	
	{
		unset($data);

		$obj_bd4 = new data();
		$obj_bd4->bd_base ('calasan2_notas_'.$obj_bd4->ano_act);
		$obj_bd4->bd_consultar("SELECT gru, count(niv) as can FROM tblconvivencia WHERE (cla='$i') and (niv>=$pri_gra) and (niv<=$ult_gra) group by gru order by niv, gru");
		if ($obj_bd4->numregistros>0)
		{
			$k=1;
			while ($k<=($obj_bd4->numregistros))
			{
				$registro4 = $obj_bd4->bd_extraer();
				$gru=$registro4['gru'];	
				$can=$registro4['can'];
				$data[$gru]=$can;
				$k+=1;
			}
			$valX = $this->GetX();
			$valY = $this->GetY();
			if($valY>178)
			{
				$this->AddPage('P','Letter');
			}
			$this->SetFont('Arial', 'BIU', 10);
			$this->Ln(8);
			$this->Cell(0, 5, 'FALTAS DE TIPO '.$i, 0, 1);
			$this->Ln(8);
			$this->BarDiagram(190, 70, $data, '%l : %v (%p)', array(122,222,185));
			$this->SetXY($valX, $valY + 90);
			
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
	$pdf->SetMargins(20,20,20);
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable($header,$grado);
	$pdf->Output();
}
?>