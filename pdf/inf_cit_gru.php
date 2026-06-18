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
	var $tip;
	var $reg_sgc;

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
	    
	    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion),0,1,'R');
	    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion2),0,1,'R');
	    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion3),0,1,'R');
	    $this->Cell(20,5,$this->reg_sgc,0,1,'C');
	    //Salto de línea
	    $this->Ln(5);
	    
		$ano=$_SESSION['ano_lec'];
		$var_cp=explode(";",$_REQUEST['cp']);
		$per=$var_cp[0];
		$gru=$var_cp[1];

		$this->SetFont('helvetica','B',10);
		$this->Cell(0,5,'REGISTRO DE ATENCIÓN POR GRUPO '.$ano,0,1,'C');		
		$this->Ln(5);
		$this->SetFillColor(234,234,234);	
		$this->SetFont('helvetica','B',10);
		$this->Cell(25,5,'GRUPO',1,0,'L',TRUE);	
		$this->Cell(94,5,$gru,1,0,'L');
		$this->Cell(50,5,'PERIODO ACADÉMICO',1,0,'L',TRUE);	
		$this->Cell(10,5,$per."°",1,0,'L');
		$this->Cell(10,5,'AÑO',1,0,'L',TRUE);	
		$this->Cell(50,5,$ano,1,0,'L');
		$this->Ln();				
		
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

	function NbLines($w,$txt)
	{
	    //Computes the number of lines a MultiCell of width w will take
	    $cw=&$this->CurrentFont['cw'];
	    if($w==0)
	        $w=$this->w-$this->rMargin-$this->x;
	    $wmax=($w-2*$this->cMargin)*1000/$this->FontSize;
	    $s=str_replace("\r",'',$txt);
	    $nb=strlen($s);
	    if($nb>0 and $s[$nb-1]=="\n")
	        $nb--;
	    $sep=-1;
	    $i=0;
	    $j=0;
	    $l=0;
	    $nl=1;
	    while($i<$nb)
	    {
	        $c=$s[$i];
	        if($c=="\n")
	        {
	            $i++;
	            $sep=-1;
	            $j=$i;
	            $l=0;
	            $nl++;
	            continue;
	        }
	        if($c==' ')
	            $sep=$i;
	        $l+=$cw[$c];
	        if($l>$wmax)
	        {
	            if($sep==-1)
	            {
	                if($i==$j)
	                    $i++;
	            }
	            else
	                $i=$sep+1;
	            $sep=-1;
	            $j=$i;
	            $l=0;
	            $nl++;
	        }
	        else
	            $i++;
	    }
	    return $nl;
	}
	//Finaliza Función para justificar párrafos
	//Tabla coloreada
	function FancyTable()
	{
	    //Colores, ancho de línea y fuente en negrita
		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$ced_pro=$_SESSION['ced_pro'];
		$tip=$_SESSION['tip'];
		$sec=$_SESSION['sec'];
		
		$var_cp=explode(";",$_REQUEST['cp']);
		$per=$var_cp[0];
		$gru=$var_cp[1];

		if($per=="1"){
			$fec_ini=date("Y-m-d",strtotime($ano."-01-01"));
		}else{
			$fec_ini=date("Y-m-d",strtotime($_SESSION["fin_".($per-1)]));		
		}
		$fec_fin=date("Y-m-d",strtotime($_SESSION["fin_".$per]));
		$sql="SELECT * from m10t where (gru='$gru') order by ape_est, nom_est";
		
		$obj_bd = new data ();
		$obj_bd1 = new data ();
		$obj_bd2 = new data ();

		$obj_bd1->bd_consultar($sql,"No");
		if ($obj_bd1->numregistros>0)
		{
			$j=0;
			$nom_mae=array();
			$tot_cit_gen=array();
			$tot_ate_gen=array();
			$tot_sin_reg_gen=array();
			$nom_mae_est=array();
			$tot_cit_gen_est=array();
			$tot_ate_gen_est=array();
			$tot_sin_reg_gen_est=array();

			while ($j<=($obj_bd1->numregistros))
			{
				$registro1 = $obj_bd1->bd_extraer();
				$cod_est = $registro1['cod_est'];
				$nom_est = utf8_decode($registro1['nom_est']);
				$ape_est = utf8_decode($registro1['ape_est']);

				

				$obj_bd->bd_consultar("SELECT * from v11t where (cod_est='$cod_est') and (est='1') and (fec_cit between ('".$fec_ini."') and ('".$fec_fin."')) order by fec_cit, hor_cit","No");				
				if ($obj_bd->numregistros>0){
					$this->SetFont('helvetica','B',10);				
					$this->SetFillColor(234,234,234);
					$this->Cell(20,5,'CÓDIGO',1,0,'C',true);
					$this->SetFillColor(225,248,202);	
					$this->Cell(20,5,$cod_est,1,0,'C',true);
					$this->SetFillColor(234,234,234);	
					$this->Cell(30,5,'ESTUDIANTE',1,0,'L',true);
					$this->SetFillColor(225,248,202);	
					$this->Cell(0,5,$ape_est." ".$nom_est,1,1,'L',true);
					$this->SetFillColor(234,234,234);
					$this->Cell(20,5,'FECHA',1,0,'C',true);	
					$this->Cell(60,5,'ASIGNATURA',1,0,'L',true);	
					$this->Cell(60,5,'MAESTRO',1,0,'L',true);	
					$this->Cell(25,5,'TIPO',1,0,'L',true);	
					$this->Cell(74,5,'MOTIVO',1,1,'L',true);	
					$this->SetFont('helvetica','',10);
					$i=1;
					$tot_ate=0;
					$tot_sin_reg=0;
					while ($i<=($obj_bd->numregistros))
					{
						$registro = $obj_bd->bd_extraer();
						$fec_cit=$registro['fec_cit'];
						$cod_asi=$registro['cod_asi'];
						$ced_mae=$registro['ced_mae'];
						$tip=$registro['tip'];
						if($tip=="1"){
							$tip="Estudiante";
						}else{
							$tip="Familiar";
						}
						
						if($cod_asi=="100"){
							$nom_asi="Coordinación de Convivencia";
						}else{
							if($cod_asi=="102"){
						 		$nom_asi="Coordinación Académica";
						 	}else{
						 		if($cod_asi=="103"){
							 		$nom_asi="Rectoría";
							 	}else{
							 		if($cod_asi=="104"){
								 		$nom_asi="Admisiones";
								 	}else{
								 		if($cod_asi=="105"){
									 		$nom_asi="Coordinación Pastoral y Desarrollo Humano";
									 	}else{
											$obj_bd2->bd_consultar("Select * from m05t where (cod='$cod_asi')");
											if ($obj_bd2->numregistros > 0)
											{		
												$registro2 = $obj_bd2->bd_extraer();
												$nom_asi=utf8_decode($registro2['des']);
											}
										}
									}
								}
							}
						}

						$nom_pro="";
						$obj_bd2->bd_consultar("SELECT ape_pro, nom_pro from m02t where (ced_pro='$ced_mae')","No");				
						if ($obj_bd2->numregistros>0){
							$registro2 = $obj_bd2->bd_extraer();
							$nom_pro=utf8_decode($registro2['ape_pro'])." ".utf8_decode($registro2['nom_pro']);
						}else{
							$obj_bd2->bd_consultar("SELECT ape_pro, nom_pro from m02t_eli where (ced_pro='$ced_mae')","No");				
							if ($obj_bd2->numregistros>0){
								$registro2 = $obj_bd2->bd_extraer();
								$nom_pro=utf8_decode($registro2['ape_pro'])." ".utf8_decode($registro2['nom_pro']);
							}
						}
						$obs=utf8_decode($registro['obs']);
						
						$alt1=$this->GetY() + $this->NbLines(74,$obs)*5;
						if($alt1>178){
							$this->AddPage('L','Letter');
							$y=$this->Gety();
						}

						$x=$this->Getx();
						$this->Cell(20,5,$fec_cit,'T',0,'C');
						$this->Cell(60,5,$nom_asi,'T',0,'C');
						$y=$this->Gety();	
						$x1=$this->Getx()+60;
						$this->MultiCell(60,5,$nom_pro,'T','J');
						$y1=$this->Gety();

						$this->Sety($y);
						$this->Setx($x1);
						$this->Cell(25,5,$tip,'T',0,'C');
						$this->MultiCell(74,5,$obs,'T','J');
						$y2=$this->Gety();

						if($y1>$y2)
						{
							$this->Sety($y1);
							$this->Rect($x,$y,20,($y1-$y));
							$this->Rect($x,$y,80,($y1-$y));
							$this->Rect($x,$y,140,($y1-$y));
							$this->Rect($x,$y,165,($y1-$y));
							$this->Rect($x,$y,239,($y1-$y));
						}
						else
						{
							$this->Sety($y2);
							$this->Rect($x,$y,20,($y2-$y));	
							$this->Rect($x,$y,80,($y2-$y));
							$this->Rect($x,$y,140,($y2-$y));
							$this->Rect($x,$y,165,($y2-$y));
							$this->Rect($x,$y,239,($y2-$y));
							
						}
						$y=$this->Gety();
						if($y>160)
						{
							$this->AddPage('L','Letter');
						}
						$i+=1;
					}
					$this->Ln();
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
	$obj_bd = new data ();
    $obj_bd->bd_base_gen();
	$obj_bd->bd_consultar("SELECT * from c03t where (ins='{$_SESSION['ie']}') and (nom_arc='".basename( __FILE__ )."') AND (pla='0')");
	if ($obj_bd->numregistros>0)
	{
		$registro=$obj_bd->bd_extraer();
		$pdf->reg_sgc=$registro['reg_sgc'];
	}

	//Títulos de las columnas
	$header=array('','');
	//Carga de datos
	$pdf->AliasNbPages();
	$pdf->SetMargins(20,20,20);
	$pdf->AddPage('L','Letter');
	$pdf->FancyTable();
	$pdf->Output();
}
?>