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
	var $encabezados;
	var $anc_enc;
	//Cabecera de página
	function Header()
	{
		@session_start();
		$obj_sou= new sources();
	    //Logo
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
		$this->Cell(0,5,'RESULTADOS COMISIÓN DE EVALUACIÓN Y PROMOCIÓN',0,1,'C');
		$this->Cell(0,5,'DESPUÉS DE RECUPERACIONES',0,1,'C');
		$this->Ln(5);
		$this->SetFont('times','B',10);
		
		$var_cp=explode(";",$_REQUEST["cp"]);
		$gru=$var_cp[0];
		$ano=$_SESSION['ano_lec'];
		
		$this->SetFillColor(215,217,215);
		$this->Cell(30,5,'Año Escolar',1,0,'L',TRUE);
		$this->Cell(20,5,$ano,1,0,'L');
		$this->SetFillColor(215,217,215);
		$this->Cell(20,5,'Grupo',1,0,'L',TRUE);
		$this->Cell(0,5,$gru,1,1,'L');
		$this->Ln(2);
	    //Imprime la Cabecera
	    $this->SetFillColor(255,0,0);
	    $this->SetTextColor(255);
	    $this->SetDrawColor(128,0,0);
	    $this->SetLineWidth(.3);
	    $this->SetFont('','B');
	    $this->SetFont('Arial','',6);
	    for($i=0;$i<count($this->encabezados);$i++)
	        $this->Cell($this->anc_enc[$i],3,$this->encabezados[$i],1,0,'C',1);
	    $this->Ln();
	    //Restauración de colores y fuentes
	    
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
	function FancyTable()
	{
		$obj_fun = new functions();
	    //Colores, ancho de línea y fuente en negrita
		$var_cp=explode(";",$_REQUEST["cp"]);
		$gru=$var_cp[0];
		$nivel=explode("-",$gru);
		$gra=$nivel[0];

		$this->SetFillColor(224,235,255);
	    $this->SetTextColor(0);
	    $this->SetFont('');
		$obj_bd = new data ();
		$obj_bd->bd_consultar("Select * from v20t where (gru='$gru') order by ape_est, nom_est");
		if ($obj_bd->numregistros>0)
		{
			
			$i=1;
			$fill=false;
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$cod=$registro["cod_est"];
				$ape=utf8_decode($registro["ape_est"]);
				$nom=utf8_decode($registro["nom_est"]);
				$fra=utf8_decode($registro["fra"]);
				$pro=$registro["pro"];
				$rec=$registro["rec"];
				$cup=$registro["cup"];
				$ca=$registro["ra"];
				$cc=$registro["rc"];
				$cf=$registro["rf"];
				$ce=$registro["re"];
				$alt_cel=4;

				$this->Cell($this->anc_enc[0],$alt_cel,$cod,0,0,'L',$fill);
		        $this->Cell($this->anc_enc[1],$alt_cel,$ape,0,0,'L',$fill);
		        $this->Cell($this->anc_enc[2],$alt_cel,$nom,0,0,'L',$fill);
		        if ($pro=='1'){$this->Cell($this->anc_enc[3],$alt_cel,'Sí',0,0,'L',$fill);}else{$this->Cell($this->anc_enc[3],$alt_cel,'No',0,0,'L',$fill);}
		        if ($rec=='1'){$this->Cell($this->anc_enc[4],$alt_cel,'Sí',0,0,'L',$fill);}else{$this->Cell($this->anc_enc[4],$alt_cel,'No',0,0,'L',$fill);}
		        if ($cup=='1')
				{
					$this->Cell($this->anc_enc[5],$alt_cel,'Sí',0,0,'L',$fill);
				}
				else
				{
					if ($gra==11)
					{
						if ($pro=='1')
						{
							$this->Cell($this->anc_enc[5],$alt_cel,'',0,0,'L',$fill);
						}
						else
						{
							$this->Cell($this->anc_enc[5],$alt_cel,'No',0,0,'L',$fill);
						}
					}
					else
					{
						$this->Cell($this->anc_enc[5],$alt_cel,'No',0,0,'L',$fill);
					}
				}
				if ($ca=='1'){$cat='A-';}else{$cat='';}
		        if ($cc=='1'){$cct='C-';}else{$cct='';}
		        if ($ci=='1'){$cit='P-';}else{$cit='';}
		        if ($cf=='1'){$cft='F-';}else{$cft='';}
		       	if ($ce=='1'){$cet='E-';}else{$cet='';}
				$this->Cell($this->anc_enc[6],$alt_cel,$cat.$cct.$cit.$cet.$cft,0,0,'L',$fill);
		        if ($fra!='')
				{
					if (strlen($fra)<=58)
					{
						$this->Cell($this->anc_enc[7],$alt_cel,$fra,0,0,'L',$fill);
					}
					else
					{
						//$this->Cell($this->anc_enc[3],$alt_cel,$fra,'LR',0,'L',$fill);
						$this->MultiCell($this->anc_enc[7],$alt_cel,$fra,0,'J',$fill);
					}
				}
				else
				{
					$this->Cell($this->anc_enc[7],$alt_cel,'',0,0,'L',$fill);
				}        
				$this->Ln();
				$fill=!$fill;
				$i+=1;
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
	$pdf->encabezados=array('Cod','Apellidos','Nombres','Prom','Rec','Cup','Requerim.','Resultados');
	$pdf->anc_enc=array(6,30,20,6,7,5,15,0);
	//Carga de datos
	$pdf->AliasNbPages();
	$pdf->SetMargins(20,20,20);
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable();
	$pdf->Output();
}
?>