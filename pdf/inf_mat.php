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
	var $mat_fam;
	//Cabecera de página
	function Header()
	{
	    //Logo
	    @session_start();
	    $obj_sou= new sources();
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
	    $this->Cell(20,5,$reg_sgc,0,1,'C');
	    //Salto de línea
	    $this->Ln(5);
	    
		$ano=$_SESSION['ano_lec'];
		$this->SetFont('helvetica','B',10);
		$this->Cell(0,5,'ESTUDIANTES MATRICULADOS PARA EL AÑO '.$ano,0,1,'C');
		$this->Ln(5);
		$this->SetFillColor(234,234,234);
		$this->SetFont('helvetica','B',10);
		$this->Cell(10,5,'N°',1,0,'L',true);	
		$this->Cell(30,5,'Grupo',1,0,'L',true);	
		$this->Cell(30,5,'Matriculados',1,0,'L',true);	
		$this->Cell(30,5,'Retirados',1,0,'L',true);	
		$this->Cell(30,5,'Activos',1,0,'L',true);
		$this->Cell(20,5,'Hombres',1,0,'L',true);
		$this->Cell(0,5,'Mujeres',1,1,'L',true);	
		$this->SetFont('helvetica','',10);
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
		@session_start();
		$ano_mat=$_SESSION['ano_lec'];
		$obj_fun= new functions();
		$this->SetFillColor(176,238,184);
		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd->bd_consultar("Select gru, count(cod_est), niv from m10t where (mat='1') group by gru, niv order by CAST(niv AS SIGNED), gru");
		if ($obj_bd->numregistros > 0)
		{
			$i=1;
			$tot=0;
			$tot_hom=0;
			$tot_muj=0;
			$fondo=false;
			$fila=0;
	        $tot_ti=1;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$gru=$registro["gru"];
				$gruenc=$obj_fun->encrypt($gru);
				$can=$registro[1];

				$ret=0;
				$obj_bd1->bd_consultar("Select gru, count(cod_est), niv from m10t where (mat='1') and (can='1') group by gru, niv HAVING (gru='$gru')");
				if ($obj_bd1->numregistros > 0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$ret=$registro1[1];
				}
				$act=$can-$ret;

				$can_hom=0;
				$can_muj=0;
				$obj_bd1->bd_consultar("Select gru, gen, count(gen) from m10t where (mat='1') and (can='') group by gru, gen HAVING (gru='$gru')");
				if ($obj_bd1->numregistros > 0)
				{
					$j=0;
					while ($j<$obj_bd1->numregistros)
					{
						$registro1 = $obj_bd1->bd_extraer();
						if($registro1[1]=="M"){
							$can_hom=$registro1[2];
						}else{
							$can_muj=$registro1[2];
						}
						$j++;
					}
				}
				$act=$can-$ret;

				$this->Cell(10,5,$i,'LTR',0,'L',$fondo);	
				$this->Cell(30,5,$gru,'LTR',0,'L',$fondo);	
				$this->Cell(30,5,$can,'LTR',0,'L',$fondo);	
				$this->Cell(30,5,$ret,'LTR',0,'L',$fondo);	
				$this->Cell(30,5,$act,'LTR',0,'R',$fondo);
				$this->Cell(20,5,$can_hom,'LTR',0,'R',$fondo);
				$this->Cell(0,5,$can_muj,'LTR',1,'R',$fondo);
				$tot+=$can;
				$tot_hom+=$can_hom;
				$tot_muj+=$can_muj;
				$tot_ret+=$ret;
				$tot_act+=$act;
				$i+=1;
				$fila++;
				$fondo=!$fondo;
			}
			$fondo=true;
			$this->SetFillColor(234,234,234);
			$this->SetFont('helvetica','B',10);
			$this->Cell(10,5,$i,1,0,'L',$fondo);	
			$this->Cell(30,5,"TOTAL",1,0,'L',$fondo);	
			$this->Cell(30,5,$tot,1,0,'L',$fondo);	
			$this->Cell(30,5,$tot_ret,1,0,'L',$fondo);	
			$this->Cell(30,5,$tot_act,1,0,'R',$fondo);
			$this->Cell(20,5,$tot_hom,1,0,'R',$fondo);
			$this->Cell(0,5,$tot_muj,1,1,'R',$fondo);
		}

		
	}

	function buscar_matriz($matriz,$elemento){
		$encontrado=false;
		$p=0;
		while(($p<count($matriz)) and ($encontrado==false)){
			if($matriz[$p]==$elemento){
				$encontrado=true;
			}else{
				$p++;
			}
		}
		if($encontrado==false){
			$p=-1;
		}
		return $p;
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