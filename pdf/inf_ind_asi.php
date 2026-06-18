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
	//Cabecera de página
	function Header()
	{
		
	    //Logo
	    $obj_sou= new sources();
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
		$this->Cell(0,5,'RESUMEN DE INDICADORES POR GRUPO',0,1,'C');
		$this->Cell(0,5,'Y ASIGNATURA',0,1,'C');
		$this->Ln(5);
		$this->SetFont('helvetica','B',10);
		
		$var_cp=explode(";",$_REQUEST["cp"]);
		$per=$var_cp[0];
		$gru=$var_cp[1];
		$cod_asi=$var_cp[2];

		$obj_bd1 = new data();
		$obj_bd1->bd_consultar("Select * from m05t where (cod='{$cod_asi}')");
		if ($obj_bd1->numregistros > 0)
		{
			$r = $obj_bd1->bd_extraer();
			$des_asi=utf8_decode($r['des']);
		}else{
			$des_asi="No se encontró";
		}
		$ano=date('Y', time());
		
		$this->SetFillColor(215,217,215);
		$this->Cell(30,5,'Año Escolar',1,0,'L',TRUE);
		$this->Cell(20,5,$ano,1,0,'L');
		$this->SetFillColor(215,217,215);
		$this->Cell(30,5,'Período',1,0,'L',TRUE);
		$this->Cell(20,5,$per,1,0,'L');
		$this->Cell(20,5,'Grupo',1,0,'L',TRUE);
		$this->Cell(0,5,$gru,1,1,'L');
		$this->Cell(30,5,'Asignatura',1,0,'L',TRUE);
		$this->Cell(0,5,$des_asi,1,1,'L');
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
		$obj_fun = new functions();
	    //Colores, ancho de línea y fuente en negrita
		$var_cp=explode(";",$_REQUEST['cp']);

		$per=$var_cp[0];
		$gru=$var_cp[1];
		$cod_asi=$var_cp[2];

		$this->SetFillColor(215,217,215);
	    $this->SetTextColor(0);
	    $this->SetFont('');

		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from v24t_".$per." where (gru='$gru') and (cod_asi='$cod_asi')");
		if ($obj_bd->numregistros>0)
		{
			$i=1;
			$fondo=false;
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$r0=$registro['r0'];
				$r1=$registro['r1'];
				$r2=$registro['r2'];
				$r3=$registro['r3'];
				$r4=$registro['r4'];

				$this->SetFillColor(255,255,166);
				$this->SetFont('helvetica','B',10);
				$this->Cell($this->anc_enc[0],5,'DEBILIDADES',1,0,'C',true);
				$this->Cell($this->anc_enc[1],5,($r0+$r1),1,1,'C',true);

				$data['>= 1 y <=2.9']=$r1;
				$col1=array(mt_rand(0, 255),mt_rand(0, 255),mt_rand(0, 255));
				$array_col[]=$col1;
				$fill=!$fill;

				$this->SetFillColor(215,217,215);
				$this->SetFont('helvetica','',10);
				$this->Cell($this->anc_enc[0],5,'>= 3 y <=3.9',1,0,'C',$fill);
				$this->Cell($this->anc_enc[1],5,$r2,1,1,'C',$fill);

				$data['>= 3 y <=3.9']=$r2;
				$col1=array(mt_rand(0, 255),mt_rand(0, 255),mt_rand(0, 255));
				$array_col[]=$col1;
				$fill=!$fill;

				$this->Cell($this->anc_enc[0],5,'>= 4 y <=4.5',1,0,'C',$fill);
				$this->Cell($this->anc_enc[1],5,$r3,1,1,'C',$fill);

				$data['>= 4 y <=4.5']=$r3;
				$col1=array(mt_rand(0, 255),mt_rand(0, 255),mt_rand(0, 255));
				$array_col[]=$col1;
				$fill=!$fill;

				$this->Cell($this->anc_enc[0],5,'>= 4.6',1,0,'C',$fill);
				$this->Cell($this->anc_enc[1],5,$r4,1,1,'C',$fill);

				$data['>= 4.6']=$r4;
				$col1=array(mt_rand(0, 255),mt_rand(0, 255),mt_rand(0, 255));
				$array_col[]=$col1;
				$fill=!$fill;

				$this->SetFillColor(255,255,166);
				$this->SetFont('helvetica','B',10);
				$this->Cell($this->anc_enc[0],5,'FORTALEZAS',1,0,'C',true);
				$this->Cell($this->anc_enc[1],5,($r2+$r3+$r4),1,1,'C',true);

				$i++;
			}
			//$data = array('Men' => 1510, 'Women' => 1610, 'Children' => 1400);
			$this->SetXY($this->GetX(), $this->GetY());
			/*$col1=array(100,100,255);
			$col2=array(255,100,100);
			$col3=array(255,255,100);
			$array_col=array($col1,$col2,$col3);*/
			$this->PieChart(170, 170, $data, '%l (%p)',$array_col);			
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
	$pdf->encabezados=array('Rango','N° Estudiantes');
	$pdf->anc_enc=array(100,0);
	//Carga de datos
	$pdf->AliasNbPages();
	$pdf->SetMargins(20,20,20);
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable();
	$pdf->Output();
}
?>