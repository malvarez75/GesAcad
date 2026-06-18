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
    $this->SetFont('helvetica','B',10);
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
    $this->Ln(5);
	$this->SetFont('helvetica','B',10);
	$this->Cell(0,5,'INDICADORES DE DESEMPEÑO',0,1,'C');
	
	$ano=$_SESSION['ano_lec'];
	$this->Cell(0,5,$ano,0,1,'C');
	$this->Ln(5);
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
function NbLines($w,$txt)
{
    //Computes the number of lines a MultiCell of width w will take
    $cw=&$this->CurrentFont['cw'];
    if($w==0)
        $w=$this->w-$this->rMargin-$this->x;
    $wmax=($w-2*$this->cMargin)*1000/$this->FontSize;
    $s=str_replace("\r",'',$txt);
    $nb=strlen($s);
    if($nb>0 and $s[$nb-1]=="\n")
        $nb--;
    $sep=-1;
    $i=0;
    $j=0;
    $l=0;
    $nl=1;
    while($i<$nb)
    {
        $c=$s[$i];
        if($c=="\n")
        {
            $i++;
            $sep=-1;
            $j=$i;
            $l=0;
            $nl++;
            continue;
        }
        if($c==' ')
            $sep=$i;
        $l+=$cw[$c];
        if($l>$wmax)
        {
            if($sep==-1)
            {
                if($i==$j)
                    $i++;
            }
            else
                $i=$sep+1;
            $sep=-1;
            $j=$i;
            $l=0;
            $nl++;
        }
        else
            $i++;
    }
    return $nl;
}
//Tabla coloreada
function FancyTable($header,$gr)
{
    //Colores, ancho de línea y fuente en negrita
	@session_start();
	$ced=$_SESSION['ced_pro'];
	$jef_dep=$_SESSION['jef_dep'];
	$coo=$_SESSION['coo'];

	$var_cp=explode(";",$_REQUEST['cp']);

	$niv=$var_cp[0];
	$asi=$var_cp[1];

	$obj_bd = new data ();
	$obj_bd->bd_base_gen();
	$obj_bd->bd_consultar("Select * from m27t where (val='$niv')");
	if ($obj_bd->numregistros > 0)
	{
		$registro = $obj_bd->bd_extraer();
		$nom_niv = utf8_decode($registro['des']);
	}

	$obj_bd = new data ();
	$obj_bd->bd_consultar("SELECT * from m02t where (ced_pro='$ced')");
	if ($obj_bd->numregistros>0)
	{
		$registro = $obj_bd->bd_extraer();
		$nom_pro = utf8_decode($registro['nom_pro']);
		$ape_pro = utf8_decode($registro['ape_pro']);
	}

	$obj_bd->bd_consultar("SELECT * from m05t where (cod='$asi')");
	if ($obj_bd->numregistros>0)
	{
		$registro = $obj_bd->bd_extraer();
		$cod_are = $registro['cod_are'];
		$nom_asi = utf8_decode($registro['des']);
	}
	
	$obj_bd->bd_consultar("SELECT * from m04t where (cod='$cod_are')");
	if ($obj_bd->numregistros>0)
	{
		$registro = $obj_bd->bd_extraer();
		$nom_are = utf8_decode($registro['des']);
	}
	
	$this->SetFont('helvetica','B',10);
	$this->Cell(25,5,'AREA',1,0,'L');	
	$this->Cell(0,5,$nom_are,1,1,'L');	
	$this->Cell(25,5,'ASIGNATURA',1,0,'L');	
	$this->Cell(0,5,$nom_asi,1,1,'L');	
	$this->Cell(25,5,'NIVEL',1,0,'L');	
	$this->Cell(0,5,$nom_niv,1,1,'L');	
	$this->SetFillColor(234,234,234);
	$y=$this->Gety();	
	$this->Cell(25,5,'PERÍODO A APLICAR',1,0,'L',true);
	$x=$this->Getx();
	$this->Ln();	
	$this->Cell(6,5,'P1',1,0,'L',true);
	$this->Cell(6,5,'P2',1,0,'L',true);
	$this->Cell(6,5,'P3',1,0,'L',true);
	$this->Cell(7,5,'P4',1,1,'L',true);
	$this->Sety($y);$this->Setx($x);
	$this->Cell(151,10,'INDICADOR DE DESEMPEÑO',1,1,'C',true);	
	
	$this->SetFont('helvetica','',10);
	
	$obj_bd->bd_consultar("SELECT * from v38t where (niv='$niv') and (cod_asi='$asi') order by cod");
	if ($obj_bd->numregistros>0)
	{
		$i=1;
		while ($i<=($obj_bd->numregistros))
		{
			$registro = $obj_bd->bd_extraer();
			$p1=$registro['p1'];if($p1!=""){$p1="X";}
			$p2=$registro['p2'];if($p2!=""){$p2="X";}
			$p3=$registro['p3'];if($p3!=""){$p3="X";}
			$p4=$registro['p4'];if($p4!=""){$p4="X";}
			
			$des_tem = utf8_decode(trim($registro['ind_des']));	
			
			$alt1=$this->GetY() + $this->NbLines(70,$des_tem)*5;
			if($alt1>260){
				$this->AddPage('P','Letter');
				$y=$this->Gety();
			}
			$x=$this->Getx();
			$this->Cell(6,5,$p1,'T',0,'L');
			$this->Cell(6,5,$p2,'T',0,'L');
			$this->Cell(6,5,$p3,'T',0,'L');
			$this->Cell(7,5,$p4,'T',0,'L');
			$y=$this->Gety();
			$this->MultiCell(151,5,$des_tem,'T','J');
			$y1=$this->Gety();

			$this->Sety($y1);	
			$this->Rect($x,$y,6,($y1-$y));
			$this->Rect($x,$y,12,($y1-$y));
			$this->Rect($x,$y,18,($y1-$y));
			$this->Rect($x,$y,25,($y1-$y));
			$this->Rect($x,$y,176,($y1-$y));
			
			$y=$this->Gety();
			if($y>230)
			{
				$this->AddPage('P','Letter');
			}
			$i+=1;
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
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable($header,$grado);
	$pdf->Output();
}
?>