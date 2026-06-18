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
		$ano=date('Y', time());
		$obj_sou= new sources();
	    //Logo
	    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',30,15,25);
	    //Arial bold 8
	    $this->SetFont('times','B',14);
	    //Movernos a la derecha
	    //Título
	    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion),0,1,'R');
	    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion2),0,1,'R');
	    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion3),0,1,'R');
	    //Salto de línea
	    $this->Ln(10);
		$this->SetFont('times','B',12);
		$this->Cell(0,5,'LISTADO PARA MATRÍCULAS '.($ano+1),0,1,'C');
		$this->Ln(5);
		$this->SetFont('times','B',10);
		
		$var_cp=explode(";",$_REQUEST["cp"]);
		$gru=$var_cp[0];
		

		$alt_cel=4;
		$this->SetFont('Arial','',10);
		$fill=true;
		$this->SetFillColor(255,98,98);
		$this->Cell(55,$alt_cel,"NO FUE PROMOVIDO","",0,'L',$fill);
		$this->SetFillColor(253,128,250);
		$this->Cell(60,$alt_cel,"SIN CUPO","",0,'L',$fill);
		$this->SetFillColor(253,204,151);
		$this->Cell(0,$alt_cel,"TIENE REQUERIMIENTO","",1,'L',$fill);
		$this->SetFillColor(255,255,128);
		$this->Cell(55,$alt_cel,"HACER ENCUESTA","",0,'L',$fill);
		$this->SetFillColor(170,254,114);
		$this->Cell(60,$alt_cel,"TRAER TARJETA DE IDENTIDAD","",1,'L',$fill);
		$this->SetFillColor(255,255,255);
		$this->Ln($alt_cel);
		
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
	    $this->SetFont('Arial','',8);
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
				$tar_ide=$registro["tar_ide"];
		        $enc=$registro["enc"];
				$alt_cel=4;

				$this->SetFillColor(255,255,255);
				if($cup==0)
				{
					$fill=true;
					$this->SetFillColor(253,128,250);
				}
				if($enc==1)
				{
					$fill=true;
					$this->SetFillColor(255,255,128);
				}

				$this->Cell($this->anc_enc[0],$alt_cel,$cod,"B",0,'L',$fill);
		        $this->Cell($this->anc_enc[1],$alt_cel,$ape,"B",0,'L',$fill);
		        $this->Cell($this->anc_enc[2],$alt_cel,$nom,"B",0,'L',$fill);
		        $this->SetFillColor(255,255,255);
		        if($tar_ide==1){
					$fill=true;
					$this->SetFillColor(170,254,114);
				}
			    if ($tar_ide==""){$this->Cell($this->anc_enc[3],$alt_cel,'',"B",0,'L',$fill);}else{$this->Cell($this->anc_enc[3],$alt_cel,'X',"B",0,'L',$fill);}
				$this->SetFillColor(255,255,255);
				if($pro==0)
				{
					$fill=true;
					$this->SetFillColor(255,98,98);
				}
				if ($pro==""){$this->Cell($this->anc_enc[4],$alt_cel,'No',"B",0,'L',$fill);}else{$this->Cell($this->anc_enc[5],$alt_cel,'Sí',"B",0,'L',$fill);}
		        $this->SetFillColor(255,255,255);
		 		if($cup==0){
					$fill=true;
					$this->SetFillColor(253,128,250);
				}
		        if ($cup==""){
					if ($gra==11)
					{
						if ($pro=="")
						{
							$this->Cell($this->anc_enc[5],$alt_cel,'No',"B",0,'L',$fill);
						}
						else
						{
							$this->Cell($this->anc_enc[5],$alt_cel,'',"B",0,'L',$fill);
						}
					}
					else
					{
						$this->Cell($this->anc_enc[5],$alt_cel,'No',"B",0,'L',$fill);
					}
				}else{
					$this->Cell($this->anc_enc[5],$alt_cel,'Sí',"B",0,'L',$fill);
				}
				$fill=true;
				$this->SetFillColor(255,255,255);
				if ($ca=='1'){$cat='A-';$this->SetFillColor(253,204,151);}else{$cat='';}
		        if ($cc=='1'){$cct='C-';$this->SetFillColor(253,204,151);}else{$cct='';}
		        if ($ce=='1'){$cet='E-';$this->SetFillColor(253,204,151);}else{$cet='';}
		        if ($cf=='1'){$cft='F-';$this->SetFillColor(253,204,151);}else{$cft='';}
				$this->Cell($this->anc_enc[6],$alt_cel,$cat.$cct.$cet.$cft,"B",1,'L',$fill);
		       	$this->SetFillColor(255,255,255);
		        $fill=!$fill;
		        $n_fil=$n_fil + 1;
				$i+=1;
			}
			$this->Cell(array_sum($this->anc_enc),"B",'','T');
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
	$pdf->encabezados=array('Cod','Apellidos','Nombres','Tar','Prom','Cup','Requerimientos');
	$pdf->anc_enc=array(15,55,55,10,10,10,0);
	//Carga de datos
	$pdf->AliasNbPages();
	$pdf->SetMargins(15,10,15);
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable();
	$pdf->Output();
}
?>