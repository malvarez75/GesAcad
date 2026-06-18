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
    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',82,15,45,($obj_sou->logo_height/$obj_sou->logo_width*45));
    //Arial bold 8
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
    //Salto de línea
    $this->Ln(30);
	$this->SetFont('helvetica','BI',14);
	$this->Cell(0,5,'Bachiller '.$obj_sou->nombre_plantel,0,1,'C');	
	$this->Ln(10);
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
	
	$this->SetFont('helvetica','',10);

	$obj_bd = new data ();
	$obj_bd->bd_base_gen();
	$obj_bd->bd_consultar("SELECT pro, cod_est, num_doc, nom_est, ape_est, gra_des, dir, ciu, tel, pos_car from m31t where (ano='{$_SESSION['ano_lec']}') order by ape_est, nom_est");
	if ($obj_bd->numregistros>0)
	{
		$i=1;
		while ($i<=($obj_bd->numregistros))
		{
			$this->AddPage('P','Letter');
			$registro = $obj_bd->bd_extraer();
			
			$this->SetFont('helvetica','BI',11);
			$this->Cell(60,5,'Promoción:',0,0,'L');	
			$this->SetFont('helvetica','I',11);
			$this->Cell(0,5,utf8_decode($registro[0]),0,1,'L');
			$this->Ln(5);
			$this->SetFont('helvetica','BI',11);
			$this->Cell(60,5,'Identificación:',0,0,'L');	
			$this->SetFont('helvetica','I',11);
			$this->Cell(0,5,$registro[2],0,1,'L');
			$this->Ln(5);
			$this->SetFont('helvetica','BI',11);
			$this->Cell(60,5,'Nombre:',0,0,'L');	
			$this->SetFont('helvetica','I',11);
			$this->Cell(0,5,utf8_decode($registro[3]),0,1,'L');
			$this->Ln(5);
			$this->SetFont('helvetica','BI',11);
			$this->Cell(60,5,'Apellidos:',0,0,'L');	
			$this->SetFont('helvetica','I',11);
			$this->Cell(0,5,utf8_decode($registro[4]),0,1,'L');
			$this->Ln(5);
			$this->SetFont('helvetica','BI',11);
			$this->Cell(60,5,'Ingresó al Colegio:',0,0,'L');	
			$this->SetFont('helvetica','I',11);
			$this->Cell(0,5,utf8_decode($registro[5]),0,1,'L');
			$this->Ln(5);
			$this->SetFont('helvetica','BI',11);
			$this->Cell(60,5,'Grados Cursados en el Colegio:',0,0,'L');	
			$this->SetFont('helvetica','I',11);
			$this->Cell(0,5,utf8_decode($registro[5])." - Undécimo",0,1,'L');
			$this->Ln(5);
			$this->SetFont('helvetica','BI',11);
			$this->Cell(60,5,'Dirección:',0,0,'L');	
			$this->SetFont('helvetica','I',11);
			$this->Cell(0,5,utf8_decode($registro[6]),0,1,'L');
			$this->Ln(5);
			$this->SetFont('helvetica','BI',11);
			$this->Cell(60,5,'Ciudad:',0,0,'L');	
			$this->SetFont('helvetica','I',11);
			$this->Cell(0,5,utf8_decode($registro[7]),0,1,'L');
			$this->Ln(5);
			$this->SetFont('helvetica','BI',11);
			$this->Cell(60,5,'Teléfono:',0,0,'L');	
			$this->SetFont('helvetica','I',11);
			$this->Cell(0,5,$registro[8],0,1,'L');
			$this->Ln(5);
			$this->SetFont('helvetica','BI',11);
			$this->Cell(60,5,'Carrera a seguir:',0,0,'L');	
			$this->SetFont('helvetica','I',11);
			$this->Cell(0,5,utf8_decode($registro[9]),0,1,'L');
			$this->Ln(5);
			$this->SetFont('helvetica','BI',11);
			$this->Cell(60,5,'Título:',0,0,'L');	
			$this->SetFont('helvetica','I',11);
			$this->Cell(0,5,"BACHILLER ACADÉMICO",0,1,'L');
			$this->Ln(10);
			if(file_exists('../img/fotos_'.$_SESSION['ie'].'/'.$registro[1].'.JPG')){
				$this->Image('../img/fotos_'.$_SESSION['ie'].'/'.$registro[1].'.JPG',90,$this->Gety(),30,45);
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
	$pdf->SetMargins(30,30,30);
	$pdf->FancyTable($header,$grado);
	$pdf->Output();
}
?>