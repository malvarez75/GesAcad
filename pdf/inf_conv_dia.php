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
	$var_cp=explode(";",$_REQUEST['cp']);

    $fec_des=date("Y-m-d",strtotime($var_cp[0]));
    $fec_has=date("Y-m-d",strtotime($var_cp[1]));
	$sec=$var_cp[2];
	switch ($sec)
	{
		case "1":
			$seccion="PREESCOLAR";
			break;
		case "2":
			$seccion="1° a 5°";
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
    $this->Cell(20,5,$reg_sgc,'LR',0,'C');
    //Salto de línea
    $this->Ln(10);
	$this->SetFont('times','B',12);
	$this->Cell(0,5,'INFORME DE FALTAS SECCIÓN '.$seccion,0,1,'C');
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
   	$obj_sou= new sources();
    $this->Cell(40,4,$obj_sou->dominio,'T',0,'L');
    $this->Cell(0,4,'Fecha de impresión: '.$fec." hora: ".$hor,'T',1,'R');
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
    @session_start();
    $ano=$_SESSION['ano_lec'];

    $var_cp=explode(";",$_REQUEST['cp']);

    $fec_des=date("Y-m-d",strtotime($var_cp[0]));
    $fec_has=date("Y-m-d",strtotime($var_cp[1]));
	$sec=$var_cp[2];
	
	switch ($sec)
	{
		case "1":
			$pri_gra=-4;
			$ult_gra=0;
			break;
		case "2":
			$pri_gra=1;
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
	
	$num_pag=0;
	$obj_bd4 = new data ();
	$obj_bd4->bd_consultar("SELECT gru FROM v08t WHERE (niv>=$pri_gra) and (niv<=$ult_gra) and ((fec>='$fec_des') and (fec<='$fec_has')) GROUP BY gru ORDER BY CAST(niv AS SIGNED), gru");
	if ($obj_bd4->numregistros>0)
	{
		$k=1;
		while ($k<=($obj_bd4->numregistros))
		{
			$registro4 = $obj_bd4->bd_extraer();
			$gra=$registro4['gru'];	
			$aux_gra="";
			unset($tot);
			for($h=1;$h<=3;$h++)
			{
				$tot[$h]=0;
			}
			
			$obj_bd = new data ();
			$obj_bd->bd_consultar("SELECT * from m10t where (gru='$gra') order by ape_est");
			if ($obj_bd->numregistros>0)
			{
				
				$i=1;
				while ($i<=($obj_bd->numregistros))
				{
					$registro = $obj_bd->bd_extraer();
					$cod_est=$registro['cod_est'];	
					$nom_est=utf8_decode($registro['nom_est']);
					$ape_est=utf8_decode($registro['ape_est']);
					
					$obj_bd3 = new data ();
					$obj_bd3->bd_consultar("Select * from v08t where (cod_est='$cod_est') and (cla='1') and ((fec>='$fec_des') and (fec<='$fec_has')) order by fec, orden");
					if ($obj_bd3->numregistros>0)
					{
						if($aux_gra=="")
						{
							if($num_pag!=0)
							{
								$this->AddPage('P','Letter');
							}
							$this->SetFont('times','B',10);		
							$this->SetFillColor(215,217,215);
							$this->Cell(15,5,'Grupo',1,0,'L',TRUE);
							$this->Cell(15,5,$gra,1,0,'L');
							$this->Cell(30,5,'Año Escolar',1,0,'L',TRUE);
							$this->Cell(20,5,$ano,1,0,'L');
							$this->SetFillColor(215,217,215);
							$this->Cell(20,5,'Desde',1,0,'L',TRUE);
							$this->Cell(20,5,$fec_des,1,0,'L');
							$this->Cell(20,5,'Hasta',1,0,'L',TRUE);
							$this->Cell(0,5,$fec_has,1,1,'L');
							$this->SetFillColor(215,217,215);
							$aux_gra=$gra;
						}
						$this->SetFillColor(250,182,131);
						$valY = $this->GetY();
						if($valY>=230){
							$this->AddPage('P','Letter');
							$alt_fot=0;
						}
						$alt_fot=$this->Gety()+30;
						$this->Rect($this->Getx()+151,$this->Gety(),25,30);
						if(file_exists('../img/fotos_'.$_SESSION['ie'].'/'.$cod_est.'.JPG')){
							$this->Image('../img/fotos_'.$_SESSION['ie'].'/'.$cod_est.'.JPG',$this->Getx()+151,$this->Gety(),25,30);
						}else{
							$this->Image('../img/sin_foto.jpg',$this->Getx()+151,$this->Gety(),25,30);
						}
						$this->SetFont('times','B',10);
						$this->Cell(25,5,$cod_est,1,0,'L',TRUE);
						$this->Cell(126,5,$ape_est." ".$nom_est,1,1,'L',TRUE);
						$this->SetFillColor(217,217,215);
						$this->Cell(25,5,"FECHA",1,0,'L',TRUE);
						$this->Cell(101,5,"MAESTRO",1,0,'L',TRUE);
						$this->Cell(25,5,"DIGITADO",1,1,'L',TRUE);
						$this->SetFillColor(255,255,255);
						
						$j=1;
						while ($j<=($obj_bd3->numregistros))
						{
							$registro3 = $obj_bd3->bd_extraer();
							$fec=$registro3['fec'];
							$fec_cre=$registro3['fec_cre'];
							$hor_cre=$registro3['hor_cre'];
							$tot[$tip]+=1;
							
							$ced_mae=$registro3['ced_mae'];
							$det=utf8_decode($registro3['det'])." (Creado ".$fec_cre." a las ".$hor_cre.")";
			
							$obj_bd2 = new data ();
							$obj_bd2->bd_consultar("SELECT * from m02t where (ced_pro='$ced_mae')");
							if ($obj_bd2->numregistros>0)
							{
								$registro2 = $obj_bd2->bd_extraer();
								$nom_pro=utf8_decode($registro2['nom_pro']);
								$ape_pro=utf8_decode($registro2['ape_pro']);
							}
							$this->SetFillColor(217,217,215);
							$this->SetFont('times','B',10);
							$this->Cell(25,5,$fec,1,0,'L',TRUE);					
							$this->Cell(101,5,$nom_pro." ".$ape_pro,1,0,'L',TRUE);
							$this->Cell(25,5,$fec_cre,1,1,'L',TRUE);
							$this->SetFillColor(255,255,255);
			
							$this->SetFillColor(255,255,255);
							$this->SetFont('times','',10);
							$this->MultiCell(151,5,$det,1,1,'J',TRUE);
							$valY = $this->GetY();
							if($valY>235)
							{
								$this->AddPage('P','Letter');
							}
							$j+=1;
						}
						if($alt_fot>$this->Gety()){
							$this->SetY($alt_fot);
							if($valY>235)
							{
								$this->AddPage('P','Letter');
							}
						}
					}
					$i+=1;
					
				}
				if($aux_gra!="")
				{
					$valX = $this->GetX();
					$valY = $this->GetY();
					if($valY>178)
					{
						$this->AddPage('P','Letter');
					}
					unset($data);
					for($m=1;$m<=3;$m++)
					{
						$data['Tipo '.$m]=$tot[$m];
					}
					/*$this->SetFont('Arial', 'BIU', 12);
					$this->Ln(8);
					$this->Cell(0, 5, 'ANÁLISIS SEGÚN EL TIPO DE FALTA GRADO '.$gra, 0, 1);
					$this->Ln(8);
					$this->BarDiagram(190, 70, $data, '%l : %v (%p)', array(255,175,100));
					$this->SetXY($valX, $valY + 80);*/
					$num_pag+=1;
				}
			}
			$k+=1;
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