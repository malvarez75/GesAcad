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
	    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',20,20,25);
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
	    $this->Cell(0,5,'','LR',1,'R');
	    $this->Cell(20,5,$reg_sgc,0,1,'C');
	    //Salto de línea
		$ano=$_SESSION['ano_lec'];
		$this->Cell(0,5,'ATENCIÓN POR FECHA','BR',1,'R');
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
		$this->Cell(0,4,'Fecha de impresión: '.$fec." hora: ".$hor,'T',1,'R');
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
		if ($len_mot<($w-5) ){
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
		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced_pro=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		
		$var_cp=explode(";",$_REQUEST['cp']);
		$fec_ini=$var_cp[0];
		$fec_fin=$var_cp[1];
		
		$obj_bd = new data ();
		$obj_bd1 = new data ();
		$sql="SELECT * from m02t where (ced_pro='$ced_pro')";
		$obj_bd1->bd_consultar($sql);
		if ($obj_bd1->numregistros==0)
		{
			$sql="SELECT * from m09t where (ced_pro='$ced_pro')";
			$obj_bd1->bd_consultar($sql);
		}
		if ($obj_bd1->numregistros>0)
		{
			$j=1;
			$nom_mae=array();
			$tot_rem_gen=array();
			$tot_ate_gen=array();
			$tot_sin_reg_gen=array();
			while ($j<=($obj_bd1->numregistros))
			{
				$registro1 = $obj_bd1->bd_extraer();
				$ced = $registro1['ced_pro'];
				$nom_pro = utf8_decode($registro1['nom_pro']);
				$ape_pro = utf8_decode($registro1['ape_pro']);
				
				$sql="SELECT * from v25t where (ced_pro='$ced') and ((fec_ate>='".$fec_ini."') and (fec_ate<='".$fec_fin."')) and (est='1') order by fec_ate";
				$obj_bd->bd_consultar($sql);
				if ($obj_bd->numregistros>0)
				{
					$nom_mae[]=$ape_pro." ".$nom_pro;
					$this->AddPage('L','Letter');

					$this->SetFillColor(234,234,234);	
					$this->SetFont('helvetica','B',10);
					$this->Cell(30,5,'PROFESIONAL',1,0,'L',TRUE);
					$this->Cell(89,5,$nom_pro." ".$ape_pro,1,0,'L');
					$this->Cell(30,5,'DESDE',1,0,'L',TRUE);	
					$this->Cell(30,5,$fec_ini,1,0,'L');
					$this->Cell(30,5,'HASTA',1,0,'L',TRUE);	
					$this->Cell(0,5,$fec_fin,1,0,'L');

					$this->Ln();
					$this->Cell(10,5,'N°',1,0,'C',true);	
					$this->Cell(20,5,'FECHA',1,0,'C',true);
					$this->Cell(15,5,'GRADO',1,0,'L',true);		
					$this->Cell(60,5,'ESTUDIANTE',1,0,'L',true);	
					$this->Cell(40,5,'DEPENDENCIA',1,0,'L',true);	
					$this->Cell(94,5,'MOTIVO',1,1,'L',true);	
					$this->SetFont('helvetica','',10);
					$i=1;
					$tot_ate=0;
					$tot_sin_reg=0;
					while ($i<=($obj_bd->numregistros))
					{
						$registro = $obj_bd->bd_extraer();
						$fec_rem=$registro['fec_rem'];
						$gru=$registro['gru'];
						$est=$registro['est'];
						$asi=$registro['asi'];
						$nom_est=utf8_decode($registro['nom_est']);
						$dep=$registro['dep'];
						switch ($dep){
							case "P":
								$dependencia="Psicología";
								break;
							case "F":
								$dependencia="Fonoaudiología";
								break;
							case "E":
								$dependencia="Pastoral";
								break;
							case "R":
								$dependencia="Enfermería";
								break;
							case "S":
								$dependencia="Psicopedagogía";
								break;					
						}

						if($asi=="1"){
							$tot_ate++;
							$this->SetFillColor(255,255,255);
						}else{
							$this->SetFillColor(255,145,145);
						}
						$mot=utf8_decode($registro['mot']);
						if($est!="1"){
							$tot_sin_reg++;
						}


						$x=$this->Getx();
						$this->Cell(10,5,$i,'T',0,'C',TRUE);
						$this->Cell(20,5,$fec_rem,'T',0,'C',TRUE);
						$this->Cell(15,5,$gru,'T',0,'C',TRUE);
						$y=$this->Gety();	
						$x1=$this->Getx()+60;
						$this->MultiCell(60,5,$nom_est,'T','J',TRUE);
						$y1=$this->Gety();

						$this->Sety($y);
						$this->Setx($x1);
						$x2=$this->Getx()+40;
						$this->MultiCell(40,5,$dependencia,'T','J',TRUE);	
						$y2=$this->Gety();

						$this->Sety($y);
						$this->Setx($x2);
						
						$this->MultiCell(94,5,$mot,'T','J',TRUE);
						$y3=$this->Gety();


						/*$obj_bd2 = new data ();
						$obj_bd2->bd_consultar("SELECT * from v04t where (gru='$gru') and (per='$per') and (cod_asi='$asi') and (tem='$tem_bas') order by fec, hor");
						if ($obj_bd2->numregistros>0)
						{
							$this->Image('../img/chulito2.png',$x1-5,$y,5,5);
						}*/
						if($y1>$y2)
						{
							if($y1>$y3)
							{
								$this->Sety($y1);
								$this->Rect($x,$y,10,($y1-$y));
								$this->Rect($x,$y,30,($y1-$y));	
								$this->Rect($x,$y,45,($y1-$y));
								$this->Rect($x,$y,105,($y1-$y));
								$this->Rect($x,$y,145,($y1-$y));
								$this->Rect($x,$y,239,($y1-$y));
							}
							else
							{
								$this->Sety($y3);	
								$this->Rect($x,$y,10,($y3-$y));
								$this->Rect($x,$y,30,($y3-$y));	
								$this->Rect($x,$y,45,($y3-$y));
								$this->Rect($x,$y,105,($y3-$y));
								$this->Rect($x,$y,145,($y3-$y));
								$this->Rect($x,$y,239,($y3-$y));
							}
						}
						else
						{
							if($y2>$y3)
							{
								$this->Sety($y2);
								$this->Rect($x,$y,10,($y2-$y));
								$this->Rect($x,$y,30,($y2-$y));	
								$this->Rect($x,$y,45,($y2-$y));
								$this->Rect($x,$y,105,($y2-$y));
								$this->Rect($x,$y,145,($y2-$y));
								$this->Rect($x,$y,239,($y2-$y));
							}
							else
							{
								$this->Sety($y3);	
								$this->Rect($x,$y,10,($y3-$y));
								$this->Rect($x,$y,30,($y3-$y));	
								$this->Rect($x,$y,45,($y3-$y));
								$this->Rect($x,$y,105,($y3-$y));
								$this->Rect($x,$y,145,($y3-$y));
								$this->Rect($x,$y,239,($y3-$y));
							}
						}
						$y=$this->Gety();
						if($y>160)
						{
							$this->AddPage('L','Letter');
						}
						$i+=1;
					}
					$i-=1;
					$this->SetFillColor(234,234,234);	
					
					$tot_rem_gen[]=$i;
					$tot_ate_gen[]=$tot_ate;
					$tot_sin_reg_gen[]=$tot_sin_reg;
				}
				$j++;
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
	$pdf->SetMargins(20,20,20);
	$pdf->FancyTable($header,$grado);
	$pdf->Output();
}
?>