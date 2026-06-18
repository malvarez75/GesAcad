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
	    
		$ano=$_SESSION['ano_lec'];
		$this->SetFont('times','B',12);
		$this->Cell(0,5,'INFORME DE FALTAS DE CONVIVENCIA',0,1,'C');
		$this->Ln(5);
		$this->SetFont('times','B',10);
		
		$gra=$_REQUEST["g"];
		$per=$_REQUEST["p"];
		
		$this->SetFillColor(215,217,215);
		$this->Cell(15,5,'Grupo',1,0,'L',TRUE);
		$this->Cell(35,5,$gra,1,0,'L');
		$this->Cell(30,5,'Año Escolar',1,0,'L',TRUE);
		$this->Cell(0,5,$ano,1,1,'L');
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
		$gra=$_REQUEST["g"];
		$per=$_REQUEST["p"];
		$ano=date('Y', time());
		$obj_bd = new data ();
		$obj_bd->bd_consultar("SELECT * from m10t where (gru='$gra') order by ape_est, nom_est");
		if ($obj_bd->numregistros>0)
		{
			for($i=1;$i<=3;$i++)
			{
				$tot[$i]=0;
			}
			$i=1;
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$cod_est=$registro['cod_est'];	
				$nom_est=utf8_decode($registro['nom_est']);
				$ape_est=utf8_decode($registro['ape_est']);
				
				$obj_bd3 = new data ();
				$obj_bd3->bd_consultar("Select * from v08t where (cod_est='$cod_est') and (cla='1') order by per, fec, orden");
				if ($obj_bd3->numregistros>0)
				{
					$this->SetFillColor(250,182,131);
					$valY = $this->GetY();
					if($valY>=230){
						$this->AddPage('P','Letter');
						$alt_fot=0;
					}
					$this->SetFont('times','B',10);
					$this->Cell(25,5,$cod_est,1,0,'L',TRUE);
					$this->Cell(0,5,$ape_est." ".$nom_est,1,1,'L',TRUE);
					$this->SetFillColor(217,217,215);
					
					$this->Rect($this->Getx(),$this->Gety(),25,30);
					$alt_fot=$this->Gety()+30;
					if(file_exists('../img/fotos_'.$_SESSION['ie'].'/'.$cod_est.'.JPG')){
						$this->Image('../img/fotos_'.$_SESSION['ie'].'/'.$cod_est.'.JPG',$this->Getx(),$this->Gety(),25,30);
					}else{
						$this->Image('../img/sin_foto.jpg',$this->Getx(),$this->Gety(),25,30);
					}

					$aux_per="";
					$j=1;
					while ($j<=($obj_bd3->numregistros))
					{
						$registro3 = $obj_bd3->bd_extraer();
						$fec=$registro3['fec'];
						$per=$registro3['per'];
						$fec_cre=$registro3['fec_cre'];
						$hor_cre=$registro3['hor_cre'];
						/*$tip=$registro3['cla'];*/
						$tot[$tip]+=1;
						
						if($per!=$aux_per){
							$this->SetFillColor(255,255,166);
							$this->Cell(25,5,'',0,0,'L',FALSE);
							$this->SetFont('times','B',10);
							$this->Cell(0,5,"PERÍODO ".$per,1,1,'C',TRUE);
							$this->SetFont('times','',10);
							$this->SetFillColor(217,217,215);
							$aux_per=$per;
						}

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
						$this->SetFont('times','B',10);
						$this->Cell(25,5,'',0,0,'L',FALSE);
						$this->Cell(25,5,$fec,1,0,'L',TRUE);					
						$this->Cell(0,5,"MAESTRO:".$nom_pro." ".$ape_pro,1,1,'L',TRUE);
						$this->SetFont('times','',10);
						$this->Cell(25,5,'',0,0,'L',FALSE);
						$this->MultiCell(0,5,$det,1,'J',FALSE);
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
			$total=0;
			for($i=1;$i<=3;$i++)
			{
				$total=$total+$tot[$i];
			}
			if ($total>0)
			{
				$valX = $this->GetX();
				$valY = $this->GetY();
				if($valY>178)
				{
					$this->AddPage('P','Letter');
				}
				unset($data);
				for($m=0;$m<=2;$m++)
				{
					$n=$m+1;
					$data['Tipo '.$n]=$tot[$n];
				}
				//$data = array('Tipo 1' => $tot[1], 'Tipo 2' => $tot[2], 'Tipo 3' => $tot[3]);
				
			/*  $this->SetFont('Arial', 'BIU', 12);
				$this->Ln(8);
				$this->Cell(0, 5, 'ANÁLISIS SEGÚN EL TIPO DE FALTA', 0, 1);
				$this->Ln(8);
				$this->BarDiagram(190, 70, $data, '%l : %v (%p)', array(255,175,100));
				$this->SetXY($valX, $valY + 80);
				*/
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