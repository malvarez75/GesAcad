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
	var $gru;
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
		$var_cp=explode(";",$_REQUEST['cp']);

		$fec_des=$var_cp[0];
		$fec_has=$var_cp[1];

	    $obj_sou= new sources();
	    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion),0,1,'R');
	    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion2),0,1,'R');
	    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion3),0,1,'R');
	    $this->Cell(20,5,$reg_sgc,0,1,'C');
	    //Salto de línea
	    $this->Ln(5);
		$this->SetFont('times','B',10);
		$this->Cell(0,5,'ESTADÍSTICO DE RESERVAS DE ESPACIOS Y/O UTILITARIOS '.$ano,0,1,'C');
		$this->Cell(0,5,'DESDE '.$fec_des.' HASTA '.$fec_has,0,1,'C');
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

		$fec_des=$var_cp[0];
		$fec_has=$var_cp[1];
		$id_item=$var_cp[2];

		$this->SetFillColor(215,217,215);
	    $this->SetTextColor(0);
	    $this->SetFont('');

		$obj_bd = new data();
		$obj_bd1 = new data();

		$obj_bd2 = new data ();
		$obj_bd2->bd_base_gen();

		if($id_item==""){
			$this->SetFillColor(215,217,215);
			$this->SetFont('helvetica','B',10);
			$x=$this->GetX();
			$this->Cell(120,5,'ITEM RESERVADO',1,0,'L',TRUE);
			$this->Cell(20,5,'CANTIDAD',1,0,'L',TRUE);
			
			$this->Ln();
			
			$sql="SELECT id_item, count(id_item) FROM v43t WHERE (fec_res>='$fec_des') and (fec_res<='$fec_has') GROUP BY id_item ORDER BY id_item";
			
			//$this->MultiCell(0,5,$sql,1,'C');
			$obj_bd->bd_consultar($sql);
			if ($obj_bd->numregistros>0)
			{
				$i=1;
				$fondo=false;
				$tot=0;
				$data=array();
				$this->SetFont('helvetica','',10);
				while ($i<=($obj_bd->numregistros))
				{
					$registro = $obj_bd->bd_extraer();
					$r0=utf8_decode($registro[0]);
					$r1=$registro[1];

					$obj_bd2->bd_consultar("SELECT id, des FROM m43t where id='$r0' order by des");				
					if ($obj_bd2->numregistros > 0){
						$registro2 = $obj_bd2->bd_extraer();
						$r0=utf8_decode($registro2["des"]);
					}

					$this->Cell(120,5,$r0,1,0,'L');
					$this->Cell(20,5,$r1,1,1,'C');
					$tot+=$r1;
					$data[$r0]=$r1;
					$col1=array(mt_rand(0, 255),mt_rand(0, 255),mt_rand(0, 255));
					$array_col[]=$col1;
					$i++;
				}
				$this->SetFont('helvetica','B',10);
				$this->SetFillColor(215,217,215);
				$this->Cell(120,5,"TOTAL",1,0,'C',TRUE);
				$this->Cell(20,5,$tot,1,1,'C',true);
				$this->Ln(5);
				$y=$this->GetY();
				$this->Ln(5);
				$this->Cell(160,5,"RESERVAS REALIZADAS",0,1,'C');
				$this->Ln(5);
				$this->SetX($x+5);
				$this->PieChart(120, 120, $data, '%l (%p)',$array_col);
				$this->Rect($x,$y,170,110);
			}
		}else{	
			$obj_bd2->bd_consultar("SELECT id, des FROM m43t where id='$id_item' order by des");				
			if ($obj_bd2->numregistros > 0){
				$registro2 = $obj_bd2->bd_extraer();
				$des_item=utf8_decode($registro2["des"]);
			}	

			$this->SetFillColor(215,217,215);
			$this->SetFont('helvetica','B',10);
			$x=$this->GetX();
			$this->Cell(120,5,'DÍAS DE RESERVA DE: '.$des_item,1,0,'L',TRUE);
			$this->Cell(20,5,'CANTIDAD',1,0,'L',TRUE);

			$this->Ln();
			
			$sql="SELECT dia, count(dia) FROM v43t WHERE (fec_res>='$fec_des') and (fec_res<='$fec_has') and (id_item='$id_item') GROUP BY dia ORDER BY dia";
			
			//$this->MultiCell(0,5,$sql,1,'C');
			$obj_bd->bd_consultar($sql);
			if ($obj_bd->numregistros>0)
			{
				$i=1;
				$fondo=false;
				$tot=0;
				$data=array();
				$this->SetFont('helvetica','',10);
				while ($i<=($obj_bd->numregistros))
				{
					$registro = $obj_bd->bd_extraer();
					$r0=utf8_decode($registro[0]);
					$r1=$registro[1];

					switch ($r0) {
						case '0':
							$r0= "Domingo";
							break;
						case '1':
							$r0= "Lunes";
							break;
						case '2':
							$r0= "Martes";
							break;
						case '3':
							$r0= "Miércoles";
							break;
						case '4':
							$r0= "Jueves";
							break;
						case '5':
							$r0= "Viernes";
							break;
						case '6':
							$r0= "Sábado";
							break;
					}

					$this->Cell(120,5,$r0,1,0,'L');
					$this->Cell(20,5,$r1,1,1,'C');
					$tot+=$r1;
					$data[$r0]=$r1;
					$col1=array(mt_rand(0, 255),mt_rand(0, 255),mt_rand(0, 255));
					$array_col[]=$col1;
					$i++;
				}
				$this->SetFont('helvetica','B',10);
				$this->SetFillColor(215,217,215);
				$this->Cell(120,5,"TOTAL",1,0,'C',TRUE);
				$this->Cell(20,5,$tot,1,1,'C',true);
				$this->Ln(5);
				$y=$this->GetY();
				$this->Ln(5);
				$this->Cell(160,5,"DÍAS DE RESERVA DE : ".$des_item,0,1,'C');
				$this->Ln(5);
				$this->SetX($x+5);
				$this->PieChart(120, 120, $data, '%l (%p)',$array_col);
				$this->Rect($x,$y,170,110);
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
	$pdf->encabezados=array('N°','Justificación','N° Estudiantes');
	$pdf->anc_enc=array(5,145,0);
	//Carga de datos
	$pdf->AliasNbPages();
	$pdf->SetMargins(20,20,20);
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable();
	$pdf->Output();
}
?>