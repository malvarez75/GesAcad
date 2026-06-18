<?php
@session_start();
require('../class_'.$_SESSION['ie'].'/sources.php');
require('../class/functions.php');
require('../class/data.php');
$obj_sou= new sources();
define('FPDF_FONTPATH',$obj_sou->font_pad_fpdf);
require('diag.php');

class PDF extends PDF_Diag
{
	var $encabezados;
	var $anc_enc;
	var $dependencia;
	var $profesional;
	//Cabecera de página
	function Header()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$obj_sou= new sources();
	    //Logo
	    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',30,15,25);
	    //Arial bold 8
	    $this->SetFont('helvetica','B',14);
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
		$this->Cell(0,5,'ESTADÍSTICO DE ATENCIONES POR REMISIÓN',0,1,'C');
		$this->Ln(5);
		$this->SetFont('helvetica','B',10);
		
		$var_cp=explode(";",$_REQUEST["cp"]);
		$per=$var_cp[0];

		
		$this->SetFillColor(215,217,215);
		$this->SetFont('helvetica','B',10);
		$this->Cell(35,5,$this->dependencia,1,0,'L');
		$this->Cell(30,5,'PROFESIONAL',1,0,'L',TRUE);	
		$this->Cell(80,5,$this->profesional,1,0,'L');
		$this->Cell(20,5,'PERIODO',1,0,'L',TRUE);	
		$this->Cell(0,5,$per."°",1,1,'C');
		$this->Ln(2);
	    //Imprime la Cabecera
	    $this->SetFont('helvetica','B',10);
	    for($i=0;$i<count($this->encabezados);$i++)
	        $this->Cell($this->anc_enc[$i],5,$this->encabezados[$i],1,0,'C',1);
	    $this->Ln();
	    $this->SetFont('helvetica','',10);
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
		@session_start();
		$tip=$_SESSION['tip'];
		$ano=$_SESSION['ano_lec'];
		$ced_pro=$_SESSION['ced_pro'];

		$obj_fun = new functions();
	    //Colores, ancho de línea y fuente en negrita
		$var_cp=explode(";",$_REQUEST['cp']);
		$per=$var_cp[0];

		if($per=="1"){
			$fec_ini=date("Y-m-d",strtotime($ano."-01-01"));
		}else{
			$fec_ini=date("Y-m-d",strtotime($_SESSION["fin_".($per-1)]));		
		}
		$fec_fin=date("Y-m-d",strtotime($_SESSION["fin_".$per]));


		$this->SetFillColor(215,217,215);
	    $this->SetTextColor(0);
	    $this->SetFont('');

		$obj_bd = new data();
		if($tip<2){
			$sql="SELECT cod_asi, count(cod_asi) FROM v25t WHERE (ced_pro='$ced_pro') and (est='1') and (sol='0') and ((fec_rem>'".$fec_ini."') and (fec_rem<='".$fec_fin."')) GROUP BY cod_asi order by cod_asi";
		}else{
			$sql="SELECT cod_asi, count(cod_asi) FROM v25t WHERE (ced_pro='$ced_pro') and (est='1') and (sol='0') and ((fec_ate>'".$fec_ini."') and (fec_ate<='".$fec_fin."')) GROUP BY cod_asi order by cod_asi";

		}
		//$this->MultiCell(0,5,$sql,1,'C');
		$obj_bd->bd_consultar($sql);
		if ($obj_bd->numregistros>0)
		{
			$i=1;
			$fondo=false;
			$tot=0;
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$r0=$registro[0];
				$r1=$registro[1];

				switch($r0){
					case '100':
						$nom_asi='Coordinación';
						break;
					case '101':
						$nom_asi='Profesional Tratante';
					case '102':
						$nom_asi='Coordinación Académica';
						break;
					case '105':
						$nom_asi='Enfermería';
						break;
					default:
						$obj_bd1 = new data();
						$sql="SELECT * FROM m05t WHERE (cod='$r0')";
						$obj_bd1->bd_consultar($sql);
						if ($obj_bd1->numregistros>0)
						{
							$registro1 = $obj_bd1->bd_extraer();
							$nom_asi=utf8_decode($registro1['des']);
						}
						break;
				}
				
				//$this->SetFillColor(255,255,166);
				$this->SetFont('helvetica','B',10);
				$this->Cell($this->anc_enc[0],5,$i,1,0,'C');
				$this->Cell($this->anc_enc[1],5,$nom_asi,1,0,'L');
				$this->Cell($this->anc_enc[2],5,$r1,1,1,'C');
				$tot+=$r1;
				$data[$i]=$r1;
				$i++;
			}
			$this->SetFont('helvetica','B',10);
			$this->SetFillColor(215,217,215);
			$this->Cell($this->anc_enc[0] + $this->anc_enc[1],5,"TOTAL",1,0,'C',TRUE);
			$this->Cell($this->anc_enc[2],5,$tot,1,1,'C',true);
			
			$this->SetXY($this->GetX(), $this->GetY());
			$col1=array(mt_rand(0, 255),mt_rand(0, 255),mt_rand(0, 255));
			$this->BarDiagram($this->GetPageWidth()-40, 100, $data, '%l : %v (%p)', $col1);		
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
	@session_start();
	$ced_pro=$_SESSION['ced_pro'];
	$tip=$_SESSION['tip'];

	$sql="SELECT * from m02t where (ced_pro='$ced_pro')";
	$obj_bd = new data ();
	$obj_bd->bd_consultar($sql);
	if ($obj_bd->numregistros>0)
	{
		$registro = $obj_bd->bd_extraer();
		$pdf->profesional = utf8_decode($registro['nom_pro'])." ".utf8_decode($registro['ape_pro']);
	}
	if($tip=='3'){
		$pdf->dependencia="Pastoral";
	}else{
		$obj_bd = new data ();
		$obj_bd->bd_consultar("Select * from m20t where (ced_pro='$ced_pro')");
		if ($obj_bd->numregistros>0)
		{
			$registro=$obj_bd->bd_extraer();
			$car=substr($registro['car'],0,4);
			switch($car){
				case "Psic":
					$pdf->dependencia="Psicología";
					break;
				case "Fono":
					$pdf->dependencia="Fonoaudiología";
					break;

			}
		}
	}
	//Títulos de las columnas
	$pdf->encabezados=array('N°','Remitió','N° Atenciones');
	$pdf->anc_enc=array(5,145,0);
	//Carga de datos
	$pdf->AliasNbPages();
	$pdf->SetMargins(20,20,20);
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable();
	$pdf->Output();
}
?>