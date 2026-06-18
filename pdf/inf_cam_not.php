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
	@session_start();
	$obj_sou= new sources();
    //Logo
    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',20,15,25);
    //Arial bold 8
    $this->SetFont('helvetica','',10);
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
    $this->Cell(0,5,'COORDINACIÓN ACADÉMICA',0,1,'R');
    $this->Cell(20,5,$reg_sgc,0,1,'C');
    //Salto de línea
	date_default_timezone_set("America/Bogota");
	$fec=date('Y/m/d', time());
	$hor=date('H:i', time());

	@session_start();
	$ano=$_SESSION['ano_lec'];

	$this->SetFont('times','',9);
	$this->Cell(0,4,'Fecha de impresión: '.$fec." hora: ".$hor,0,1,'R');
    $this->Ln(5);
	$this->SetFont('helvetica','B',10);
	$this->Cell(0,5,'CAMBIOS DE NOTA '.$ano,0,1,'C');
	$ano=date('Y', time());
	$this->Ln(5);	
	$var_cp=explode(";",$_REQUEST["cp"]);
	$per=$var_cp[0];
	$this->SetFillColor(234,234,234);
	$this->SetFont('helvetica','B',10);	
	$this->Cell(25,5,'PERIODO',1,0,'L',true);	
	$this->Cell(20,5,$per."°",1,0,'L');
	$this->Cell(45,5,'AÑO LECTIVO',1,0,'L',true);	
	$this->Cell(0,5,$ano,1,1,'L');
	$this->Cell(15,5,'GRUPO',1,0,'L',true);	
	$this->Cell(60,5,'ASIGNATURA',1,0,'L',true);
	$this->Cell(15,5,'COD.',1,0,'L',true);
	$this->Cell(60,5,'ESTUDIANTE',1,0,'L',true);
	$this->Cell(10,5,'DE',1,0,'L',true);		
	$this->Cell(10,5,'A',1,0,'L',true);		
	$this->Cell(69,5,'JUSTIFICACIÓN',1,1,'L',true);	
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
	$obj_fun= new functions();

	@session_start();
	$ced=$_SESSION['ced_pro'];
	$jef_dep=$_SESSION['jef_dep'];
	$coo=$_SESSION['coo'];

	$var_cp=explode(";",$_REQUEST["cp"]);

	$per=$var_cp[0];
	
	$this->SetFont('helvetica','',10);

	$obj_bd1 = new data ();
	$obj_bd1->bd_consultar("SELECT gru, m05t.des, cod_est, val_ant, val_not, raz_cam FROM (v12t_".$per." INNER JOIN m05t ON v12t_".$per.".cod_asi=m05t.cod) order by gru, m05t.des");
	if ($obj_bd1->numregistros>0)
	{
		$j=1;
		while ($j<=($obj_bd1->numregistros))
		{	
			$registro1 = $obj_bd1->bd_extraer();
			$gru=$registro1[0];
			$des_asi=utf8_decode($registro1[1]);
			$cod_est=($registro1[2]);
			$val_ant=($registro1[3]);
			$val_not=($registro1[4]);
			$raz_cam=utf8_decode($registro1[5]);

			$obj_bd = new data();
			$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (cod_est='$cod_est')");
			if ($obj_bd->numregistros>0)
			{
				$registro = $obj_bd->bd_extraer();
				$ape_est=utf8_decode($registro['ape_est']);	
				$nom_est=utf8_decode($registro['nom_est']);
				
				$x=$this->Getx();			
				$this->Cell(15,5,$gru,'T',0,'R');
				$y=$this->Gety();	
				$x1=$this->Getx()+60;
				$this->MultiCell(60,5,$des_asi,'T','J');
				$y1=$this->Gety();

				$this->Sety($y);
				$this->Setx($x1);
				$this->Cell(15,5,$cod_est,'T',0,'C');
				$x2=$this->Getx()+60;
				$this->MultiCell(60,5,$ape_est." ".$nom_est,'T','J');	
				$y2=$this->Gety();

				$this->Sety($y);
				$this->Setx($x2);
				$this->Cell(10,5,$val_ant,'T',0,'R');
				$this->Cell(10,5,$val_not,'T',0,'R');
				$this->MultiCell(69,5,$raz_cam,'T','J');
				$y3=$this->Gety();

				if($y1>$y2)
				{
					if($y1>$y3)
					{
						$this->Sety($y1);
						$this->Rect($x,$y,15,($y1-$y));
						$this->Rect($x,$y,75,($y1-$y));	
						$this->Rect($x,$y,90,($y1-$y));
						$this->Rect($x,$y,150,($y1-$y));
						$this->Rect($x,$y,160,($y1-$y));
						$this->Rect($x,$y,170,($y1-$y));						
						$this->Rect($x,$y,239,($y1-$y));
					}
					else
					{
						$this->Sety($y3);	
						$this->Rect($x,$y,15,($y3-$y));
						$this->Rect($x,$y,75,($y3-$y));	
						$this->Rect($x,$y,90,($y3-$y));
						$this->Rect($x,$y,150,($y3-$y));
						$this->Rect($x,$y,160,($y3-$y));
						$this->Rect($x,$y,170,($y3-$y));
						$this->Rect($x,$y,239,($y3-$y));
					}
				}
				else
				{
					if($y2>$y3)
					{
						$this->Sety($y2);
						$this->Rect($x,$y,15,($y2-$y));
						$this->Rect($x,$y,75,($y2-$y));	
						$this->Rect($x,$y,90,($y2-$y));
						$this->Rect($x,$y,150,($y2-$y));
						$this->Rect($x,$y,160,($y2-$y));
						$this->Rect($x,$y,170,($y2-$y));
						$this->Rect($x,$y,239,($y2-$y));
					}
					else
					{
						$this->Sety($y3);	
						$this->Rect($x,$y,15,($y3-$y));
						$this->Rect($x,$y,75,($y3-$y));	
						$this->Rect($x,$y,90,($y3-$y));
						$this->Rect($x,$y,150,($y3-$y));
						$this->Rect($x,$y,160,($y3-$y));
						$this->Rect($x,$y,170,($y3-$y));
						$this->Rect($x,$y,239,($y3-$y));
					}
				}
				$y=$this->Gety();
				if($y>160)
				{
					$this->AddPage('L','Letter');
				}
			}
			$j++;
		}
	}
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
	$pdf->AddPage('L','Letter');
	$pdf->FancyTable($header,$grado);
	$pdf->Output();
}
?>