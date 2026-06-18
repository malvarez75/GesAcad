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
		$obj_sou= new sources();
		$ano=$_SESSION['ano_lec'];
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
		$this->Cell(0,5,'ESTADÍSTICO DE ATENCIÓN A ESTUDIANTES POR SOLICITANTE',0,1,'C');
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
			$sql="SELECT sol, count(sol) FROM v25t WHERE (ced_pro='$ced_pro') and (est='1') and ((fec_rem>'".$fec_ini."') and (fec_rem<='".$fec_fin."')) GROUP BY sol order by sol";
		}else{
			$sql="SELECT sol, count(sol) FROM v25t WHERE (ced_pro='$ced_pro') and (est='1') and ((fec_ate>'".$fec_ini."') and (fec_ate<='".$fec_fin."')) GROUP BY sol order by sol";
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

				switch ($r0){
					case 0:
						$solicita="Remisión";
						break;
					case 1:
						$solicita="Profesional Tratante";
						break;
					case 2:
						$solicita="Estudiante";
						break;
					case 3:
						$solicita="Padre de Familia / Acudiente";
						break;
					case 4:
						$solicita="Compañero(a) / Amigo (a)";
						break;						
				}

				//$this->SetFillColor(255,255,166);
				$this->SetFont('helvetica','B',10);
				$this->Cell($this->anc_enc[0],5,$solicita,1,0,'C');
				$this->Cell($this->anc_enc[1],5,$r1,1,1,'C');
				$tot+=$r1;
				$data[$solicita]=$r1;
				$col1=array(mt_rand(0, 255),mt_rand(0, 255),mt_rand(0, 255));
				$array_col[]=$col1;
				$i++;
			}
			$this->SetFont('helvetica','B',10);
			$this->SetFillColor(215,217,215);
			$this->Cell($this->anc_enc[0],5,"TOTAL",1,0,'C',TRUE);
			$this->Cell($this->anc_enc[1],5,$tot,1,1,'C',true);
			
			if($this->GetY()+150 > $this->GetPageHeight()){
				$this->AddPage('P','Letter');
			}else{
				$this->SetXY($this->GetX(), $this->GetY());				
			}
			$this->PieChart(170, 150, $data, '%l (%p)',$array_col);			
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
	}else{
		$sql="SELECT * from m09t where (ced_pro='$ced_pro')";
		$obj_bd = new data ();
		$obj_bd->bd_consultar($sql);
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
			$pdf->profesional = utf8_decode($registro['nom_pro'])." ".utf8_decode($registro['ape_pro']);
		}
	}
	if($tip=="2"){
		$obj_bd->bd_consultar("Select * from m20t where (ced_pro='$ced_pro')");
		if ($obj_bd->numregistros>0)
		{
			$registro=$obj_bd->bd_extraer();
			if(strpos(trim($registro['car']), "Psicólo")===false){
				if(strpos(trim($registro['car']), "Psicolo")===false){
					if(strpos(trim($registro['car']), "Fonoaud")===false){
						if(strpos(trim($registro['car']), "Psicope")===false){
							$dep="";
						}else{
							$dep="S";
							$pdf->dependencia="Psicopedagogía";
						}
					}else{
						$dep="F";
						$pdf->dependencia="Fonoaudiología";
					}
				}else{
					$dep="P";
					$pdf->dependencia="Psicología";
				}
			}else{
				$dep="P";
				$pdf->dependencia="Psicología";
			}
		}
	}else{
		if($tip=='3'){
			$acompanante=1;
			$dep="E";
			$pdf->dependencia="Pastoral";
		}else{
			if($tip=='5'){
				$acompanante=1;
				$dep="R";
				$pdf->dependencia="Enfermería";
			}
		}
	}
	//Títulos de las columnas
	$pdf->encabezados=array('Grupo','N° Atenciones');
	$pdf->anc_enc=array(100,0);
	//Carga de datos
	$pdf->AliasNbPages();
	$pdf->SetMargins(20,20,20);
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable();
	$pdf->Output();
}
?>