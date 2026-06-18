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
		switch ($this->tip) {
			case '0':
				$this->Cell(0,5,'REGISTRO DE ATENCIÓN A FAMILIAS '.$ano,0,1,'C');
				break;
			case '1':
				$this->Cell(0,5,'REGISTRO DE ATENCIÓN A ESTUDIANTES '.$ano,0,1,'C');
				break;
		}
		
		$this->Ln(5);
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
		
		$per=$_REQUEST['cp'];

		if($per=="1"){
			$fec_ini=date("Y-m-d",strtotime($ano."-01-01"));
		}else{
			$fec_ini=date("Y-m-d",strtotime($_SESSION["fin_".($per-1)]));		
		}
		$fec_fin=date("Y-m-d",strtotime($_SESSION["fin_".$per]));

		switch($sec){
			case 0:
				if($ano<2018){
					$seccion="Infantil (J-2°)";
				}else{
					$seccion="PREESCOLAR Y PRIMARIA";
				}
				break;
			case 1:
				if($ano<2018){
					$seccion="3° - 5°";
				}else{
					$seccion="6° - 11°";
				}
				break;
			case 2:
				if($ano<2018){
					$seccion="6° - 8°";
				}else{
					$seccion="TODOS";
				}
				break;
			case 3:
				$seccion="9° - 11°";
				break;
		}
		$obj_bd1 = new data ();
		
		if($tip=="1"){
			switch($sec){
				case 0:
					if($ano<2018){
						$li="-4";$ls="2";
					}else{
						$li="-4";$ls="5";
					}
					break;
				case 1:
					if($ano<2018){
						$li="3";$ls="5";
					}else{
						$li="6";$ls="11";
					}
					break;
				case 2:
					if($ano<2018){
						$li="6";$ls="8";
					}else{
						$li="-4";$ls="11";
					}
					break;
				case 3:
					$li="9";$ls="11";
					break;
			}
			$sql="SELECT m02t.ced_pro, ape_pro, nom_pro FROM ((v11t INNER JOIN m03t ON v11t.gru=m03t.gru) INNER JOIN m02t ON v11t.ced_mae=m02t.ced_pro) where (niv>='".$li."') and (niv<='".$ls."') and (fec_cit between ('".$fec_ini."') and ('".$fec_fin."')) GROUP BY m02t.ced_pro, ape_pro, nom_pro ORDER BY ape_pro";
			$obj_bd1->bd_consultar($sql);
		}else{
			$sql="SELECT * from m02t where (ced_pro='$ced_pro')";
			$obj_bd1->bd_consultar($sql);
			if ($obj_bd1->numregistros==0){
				$sql="SELECT * from m09t where (ced_pro='$ced_pro')";
				$obj_bd1->bd_consultar($sql);
			}
		}
		if ($obj_bd1->numregistros>0){
			$j=0;
			$nom_mae=array();
			$tot_cit_gen=array();
			$tot_ate_gen=array();
			$tot_sin_reg_gen=array();
			$nom_mae_est=array();
			$tot_cit_gen_est=array();
			$tot_ate_gen_est=array();
			$tot_sin_reg_gen_est=array();

			while ($j<($obj_bd1->numregistros))
			{
				$registro1 = $obj_bd1->bd_extraer();
				$ced = $registro1['ced_pro'];
				$nom_pro = utf8_decode($registro1['nom_pro']);
				$ape_pro = utf8_decode($registro1['ape_pro']);

				$obj_bd = new data ();
				$this->tip="0";
				if($tip=="1"){
					if($ced!=$ced_pro){
						$obj_bd->bd_consultar("SELECT niv, m03t.gru, fec_cit, est, nom_est, nom_pad, obs, asi from (v11t INNER JOIN m03t ON v11t.gru=m03t.gru) where ((niv>='".$li."') and (niv<='".$ls."')) and (ced_mae='$ced') and (fec_cit between ('".$fec_ini."') and ('".$fec_fin."')) and (tip!='1') order by fec_cit, hor_cit");
					}else{
						$sql="SELECT * from v11t where (ced_mae='$ced') and (fec_cit between ('".$fec_ini."') and ('".$fec_fin."')) and (tip!='1') order by fec_cit, hor_cit";
						$obj_bd->bd_consultar($sql);				
					}
				}else{
					$obj_bd->bd_consultar("SELECT * from v11t where (ced_mae='$ced') and (fec_cit between ('".$fec_ini."') and ('".$fec_fin."')) and (tip!='1') order by fec_cit, hor_cit");				
				}
				if ($obj_bd->numregistros>0)
				{
					$nom_mae[]=$ape_pro." ".$nom_pro;
					$this->AddPage('L','Letter');

					$this->SetFillColor(234,234,234);	
					$this->SetFont('helvetica','B',10);
					$this->Cell(25,5,'CITÓ',1,0,'L',TRUE);	
					$this->Cell(94,5,$nom_pro." ".$ape_pro,1,0,'L');
					$this->Cell(50,5,'PERIODO ACADÉMICO',1,0,'L',TRUE);	
					$this->Cell(10,5,$per."°",1,0,'L');
					$this->Cell(10,5,'AÑO',1,0,'L',TRUE);	
					if($tip=="1"){
						$this->Cell(10,5,$ano,1,0,'L');	
						$this->Cell(20,5,'SECCIÓN',1,0,'L',TRUE);	
						$this->Cell(20,5,$seccion,1,0,'L');	
					}else{
						$this->Cell(50,5,$ano,1,0,'L');
					}
					$this->Ln();				
					$this->Cell(10,5,'N°',1,0,'C',true);	
					$this->Cell(20,5,'FECHA',1,0,'C',true);	
					$this->Cell(60,5,'ESTUDIANTE',1,0,'L',true);	
					$this->Cell(60,5,'ENTREVISTADO',1,0,'L',true);	
					$this->Cell(15,5,'GRADO',1,0,'L',true);	
					$this->Cell(74,5,'MOTIVO',1,1,'L',true);	
					
					$this->SetFont('helvetica','',10);
					$i=1;
					$tot_ate=0;
					$tot_sin_reg=0;
					while ($i<=($obj_bd->numregistros))
					{
						$registro = $obj_bd->bd_extraer();
						$fec_cit=$registro['fec_cit'];
						$gru=$registro['gru'];
						$est=$registro['est'];
						$asi=$registro['asi'];
						$nom_est=utf8_decode($registro['nom_est']);
						if($asi=="1"){
							$tot_ate++;
							$this->SetFillColor(255,255,255);
						}else{
							$this->SetFillColor(255,145,145);
						}
						if($est=="1"){
							$nom_pad=utf8_decode($registro['nom_pad']);
							$obs=utf8_decode($registro['obs']);
						}else{
							$nom_pad="SIN ATENDER O REGISTRAR";
							$obs="SIN ATENDER O REGISTRAR";
							$tot_sin_reg++;
						}
						
						$alt1=$this->GetY() + $this->NbLines(74,$obs)*5;
						if($alt1>178){
							$this->AddPage('L','Letter');
							$y=$this->Gety();
						}

						$x=$this->Getx();
						$this->Cell(10,5,$i,'T',0,'C',TRUE);
						$this->Cell(20,5,$fec_cit,'T',0,'C',TRUE);
						$y=$this->Gety();	
						$x1=$this->Getx()+60;
						$this->MultiCell(60,5,$nom_est,'T','J',TRUE);
						$y1=$this->Gety();

						$this->Sety($y);
						$this->Setx($x1);
						$x2=$this->Getx()+60;
						$this->MultiCell(60,5,$nom_pad,'T','J',TRUE);	
						$y2=$this->Gety();

						$this->Sety($y);
						$this->Setx($x2);
						$this->Cell(15,5,$gru,'T',0,'C',TRUE);
						$this->MultiCell(74,5,$obs,'T','J',TRUE);
						$y3=$this->Gety();


						/*$obj_bd2 = new data ();
						$obj_bd2->bd_consultar("SELECT * from v04t_".$per." where (gru='$gru') and (per='$per') and (cod_asi='$asi') and (tem='$tem_bas') order by fec, hor");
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
								$this->Rect($x,$y,90,($y1-$y));
								$this->Rect($x,$y,150,($y1-$y));
								$this->Rect($x,$y,165,($y1-$y));
								$this->Rect($x,$y,239,($y1-$y));
							}
							else
							{
								$this->Sety($y3);	
								$this->Rect($x,$y,10,($y3-$y));
								$this->Rect($x,$y,30,($y3-$y));	
								$this->Rect($x,$y,90,($y3-$y));
								$this->Rect($x,$y,150,($y3-$y));
								$this->Rect($x,$y,165,($y3-$y));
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
								$this->Rect($x,$y,90,($y2-$y));
								$this->Rect($x,$y,150,($y2-$y));
								$this->Rect($x,$y,165,($y2-$y));
								$this->Rect($x,$y,239,($y2-$y));
							}
							else
							{
								$this->Sety($y3);	
								$this->Rect($x,$y,10,($y3-$y));
								$this->Rect($x,$y,30,($y3-$y));	
								$this->Rect($x,$y,90,($y3-$y));
								$this->Rect($x,$y,150,($y3-$y));
								$this->Rect($x,$y,165,($y3-$y));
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
					$this->SetFont('helvetica','B',10);
					$this->Cell(35,5,'TOTAL CITACIONES',1,0,'L',TRUE);	
					$this->Cell(15,5,$i,1,0,'L');
					$this->Cell(40,5,'CITAS ATENDIDAS',1,0,'L',TRUE);	
					$this->Cell(15,5,$tot_ate,1,0,'L');
					$this->Cell(45,5,'CITAS SIN REGISTRAR',1,0,'L',TRUE);	
					$this->Cell(0,5,$tot_sin_reg,1,1,'L');
					$tot_cit_gen[]=$i;
					$tot_ate_gen[]=$tot_ate;
					$tot_sin_reg_gen[]=$tot_sin_reg;
				}
				$this->tip="1";
				if($tip=="1"){
					if($ced!=$ced_pro){
						$obj_bd->bd_consultar("SELECT niv, m03t.gru, fec_cit, est, nom_est, nom_pad, obs, asi from (v11t INNER JOIN m03t ON v11t.gru=m03t.gru) where ((niv>='".$li."') and (niv<='".$ls."')) and (ced_mae='$ced') and (fec_cit between ('".$fec_ini."') and ('".$fec_fin."')) and ((tip='1')||(asi_est='1')) order by fec_cit, hor_cit");
					}else{
						$obj_bd->bd_consultar("SELECT * from v11t where (ced_mae='$ced') and (fec_cit between ('".$fec_ini."') and ('".$fec_fin."')) and ((tip='1')||(asi_est='1')) order by fec_cit, hor_cit");				
					}
				}else{
					$obj_bd->bd_consultar("SELECT * from v11t where (ced_mae='$ced') and (fec_cit between ('".$fec_ini."') and ('".$fec_fin."')) and ((tip='1')||(asi_est='1')) order by fec_cit, hor_cit");				
				}
				if ($obj_bd->numregistros>0)
				{
					$nom_mae_est[]=$ape_pro." ".$nom_pro;
					$this->AddPage('L','Letter');

					$this->SetFillColor(234,234,234);	
					$this->SetFont('helvetica','B',10);
					$this->Cell(25,5,'CITÓ',1,0,'L',TRUE);	
					$this->Cell(94,5,$nom_pro." ".$ape_pro,1,0,'L');
					$this->Cell(50,5,'PERIODO ACADÉMICO',1,0,'L',TRUE);	
					$this->Cell(10,5,$per."°",1,0,'L');
					$this->Cell(10,5,'AÑO',1,0,'L',TRUE);	
					if($tip=="1"){
						$this->Cell(10,5,$ano,1,0,'L');	
						$this->Cell(20,5,'SECCIÓN',1,0,'L',TRUE);	
						$this->Cell(20,5,$seccion,1,0,'L');	
					}else{
						$this->Cell(50,5,$ano,1,0,'L');
					}
					$this->Ln();				
					$this->Cell(10,5,'N°',1,0,'C',true);	
					$this->Cell(20,5,'FECHA',1,0,'C',true);	
					$this->Cell(120,5,'ESTUDIANTE',1,0,'L',true);	
					$this->Cell(15,5,'GRADO',1,0,'L',true);	
					$this->Cell(74,5,'MOTIVO',1,1,'L',true);	
					
					$this->SetFont('helvetica','',10);
					$i=1;
					$tot_ate=0;
					$tot_sin_reg=0;
					while ($i<=($obj_bd->numregistros))
					{
						$registro = $obj_bd->bd_extraer();
						$fec_cit=$registro['fec_cit'];
						$gru=$registro['gru'];
						$est=$registro['est'];
						$asi=$registro['asi'];
						$nom_est=utf8_decode($registro['nom_est']);
						if($asi=="1"){
							$tot_ate++;
							$this->SetFillColor(255,255,255);
						}else{
							$this->SetFillColor(255,145,145);
						}
						if($est=="1"){
							$nom_pad=utf8_decode($registro['nom_pad']);
							$obs=utf8_decode($registro['obs']);
						}else{
							$nom_pad="SIN ATENDER O REGISTRAR";
							$obs="SIN ATENDER O REGISTRAR";
							$tot_sin_reg++;
						}
						
						$alt1=$this->GetY() + $this->NbLines(74,$obs)*5;
						if($alt1>178){
							$this->AddPage('L','Letter');
							$y=$this->Gety();
						}

						$x=$this->Getx();
						$this->Cell(10,5,$i,'T',0,'C',TRUE);
						$this->Cell(20,5,$fec_cit,'T',0,'C',TRUE);
						$y=$this->Gety();	
						$x1=$this->Getx()+120;
						$this->MultiCell(120,5,$nom_est,'T','J',TRUE);
						$y1=$this->Gety();

						$this->Sety($y);
						$this->Setx($x1);
						$this->Cell(15,5,$gru,'T',0,'C',TRUE);
						$this->MultiCell(74,5,$obs,'T','J',TRUE);
						$y2=$this->Gety();


						/*$obj_bd2 = new data ();
						$obj_bd2->bd_consultar("SELECT * from v04t_".$per." where (gru='$gru') and (per='$per') and (cod_asi='$asi') and (tem='$tem_bas') order by fec, hor");
						if ($obj_bd2->numregistros>0)
						{
							$this->Image('../img/chulito2.png',$x1-5,$y,5,5);
						}*/
						if($y1>$y2)
						{
							$this->Sety($y1);
							$this->Rect($x,$y,10,($y1-$y));
							$this->Rect($x,$y,30,($y1-$y));	
							$this->Rect($x,$y,150,($y1-$y));
							$this->Rect($x,$y,165,($y1-$y));
							$this->Rect($x,$y,239,($y1-$y));
						}
						else
						{
							$this->Sety($y2);
							$this->Rect($x,$y,10,($y2-$y));
							$this->Rect($x,$y,30,($y2-$y));	
							$this->Rect($x,$y,150,($y2-$y));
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
					$i-=1;
					$this->SetFillColor(234,234,234);	
					$this->SetFont('helvetica','B',10);
					$this->Cell(35,5,'TOTAL CITACIONES',1,0,'L',TRUE);	
					$this->Cell(15,5,$i,1,0,'L');
					$this->Cell(40,5,'CITAS ATENDIDAS',1,0,'L',TRUE);	
					$this->Cell(15,5,$tot_ate,1,0,'L');
					$this->Cell(45,5,'CITAS SIN REGISTRAR',1,0,'L',TRUE);	
					$this->Cell(0,5,$tot_sin_reg,1,1,'L');
					$tot_cit_gen_est[]=$i;
					$tot_ate_gen_est[]=$tot_ate;
					$tot_sin_reg_gen_est[]=$tot_sin_reg;
				}
				$j++;
			}
			if($tip=="1"){
				$this->tip="0";
				$this->AddPage('L','Letter');
				$this->SetFillColor(234,234,234);	
				$this->SetFont('helvetica','B',10);
				$this->Cell(20,5,'SECCIÓN',1,0,'L',TRUE);	
				$this->Cell(20,5,$seccion,1,0,'L');	
				$this->Cell(50,5,'PERIODO ACADÉMICO',1,0,'L',TRUE);	
				$this->Cell(10,5,$per."°",1,0,'L');
				$this->Cell(10,5,'AÑO',1,0,'L',TRUE);	
				$this->Cell(0,5,$ano,1,1,'L');	
				$this->Cell(119,5,'MAESTRO',"LTR",0,'C',TRUE);
				$this->Cell(120,5,'CITACIONES',1,1,'C',TRUE);
				$this->Cell(119,5,'',"LBR",0,'L',TRUE);	
				$this->Cell(40,5,'ENVIADAS',1,0,'C',TRUE);
				$this->Cell(40,5,'ATENDIDAS',1,0,'C',TRUE);
				$this->Cell(40,5,'SIN REGISTRAR',1,1,'C',TRUE);
				for($k=0;$k<count($nom_mae);$k++){
					$this->Cell(119,5,$nom_mae[$k],"LBR",0,'L');	
					$this->Cell(40,5,$tot_cit_gen[$k],1,0,'R');
					$this->Cell(40,5,$tot_ate_gen[$k],1,0,'R');
					$this->Cell(40,5,$tot_sin_reg_gen[$k],1,1,'R');
				}
				$this->tip="1";
				$this->AddPage('L','Letter');
				$this->SetFillColor(234,234,234);	
				$this->SetFont('helvetica','B',10);
				$this->Cell(20,5,'SECCIÓN',1,0,'L',TRUE);	
				$this->Cell(20,5,$seccion,1,0,'L');	
				$this->Cell(50,5,'PERIODO ACADÉMICO',1,0,'L',TRUE);	
				$this->Cell(10,5,$per."°",1,0,'L');
				$this->Cell(10,5,'AÑO',1,0,'L',TRUE);	
				$this->Cell(0,5,$ano,1,1,'L');	
				$this->Cell(119,5,'MAESTRO',"LTR",0,'C',TRUE);
				$this->Cell(120,5,'CITACIONES',1,1,'C',TRUE);
				$this->Cell(119,5,'',"LBR",0,'L',TRUE);	
				$this->Cell(40,5,'ENVIADAS',1,0,'C',TRUE);
				$this->Cell(40,5,'ATENDIDAS',1,0,'C',TRUE);
				$this->Cell(40,5,'SIN REGISTRAR',1,1,'C',TRUE);
				for($k=0;$k<count($nom_mae);$k++){
					$this->Cell(119,5,$nom_mae[$k],"LBR",0,'L');	
					$this->Cell(40,5,$tot_cit_gen_est[$k],1,0,'R');
					$this->Cell(40,5,$tot_ate_gen_est[$k],1,0,'R');
					$this->Cell(40,5,$tot_sin_reg_gen_est[$k],1,1,'R');
				}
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
	$pdf->AliasNbPages();
	$pdf->SetMargins(20,20,20);
	$pdf->FancyTable();
	$pdf->Output();
}
?>