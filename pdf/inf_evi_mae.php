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
		$this->Cell(0,5,'INFORME PARA LA EVALUACIÓN INSTITUCIONAL '.$ano,0,1,'C');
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
		$obj_bd = new data ();
		$obj_bd1 = new data ();
		$obj_bd2 = new data ();
		$obj_bd3 = new data ();
		$obj_bd4 = new data ();

		$mat_niv_ens=array();
		$mat_niv_ens[0]="Preescolar";
		$mat_niv_ens[1]="Primaria";
		$mat_niv_ens[2]="Secundaria";
		$mat_niv_ens[3]="Media";
		$mat_niv_ens[4]="Directivos";
		//$mat_niv_ens[5]="Otros";


	    //Colores, ancho de línea y fuente en negrita
		$this->SetFillColor(234,234,234);
		$this->SetFont('helvetica','B',10);
		$this->MultiCell(0,5,'Cantidad de docentes por último título obtenido',1,'L',true);		
		$this->Cell(76,5,'Último título obtenido','LTR',0,'C',true);
		foreach ($mat_niv_ens as $key => $nivelEnseñanza) {
			$this->Cell(20,5,$nivelEnseñanza,1,0,'C',true);
		}
		$this->Ln();
		$this->Cell(76,5,'','LBR',0,'C',true);
		$this->SetFont('helvetica','',8);
		foreach ($mat_niv_ens as $key => $nivelEnseñanza) {
			$this->Cell(10,5,'Hombres',1,0,'C',true);	
			$this->Cell(10,5,'Mujeres',1,0,'C',true);
		}
		$this->Ln();	
		$this->SetFont('helvetica','',10);
		$this->SetFillColor(176,238,184);

		$obj_bd1->bd_consultar("SELECT niv_max_esc FROM m20t GROUP BY niv_max_esc ORDER BY niv_max_esc");
		if ($obj_bd1->numregistros>0)
		{
			

			$mat_niv=array();
			$mat_ens=array();
			$j=0;
			while ($j<($obj_bd1->numregistros))
			{
				$registro1 = $obj_bd1->bd_extraer();
				$mat_niv[$j]=$registro1[0];
				for($i=0;$i<=4;$i++){  //los 4 niveles de enseñanza
					for($s=0;$s<=1;$s++){  // los dos géneros
						$mat_ens[$j][$i][$s]=0;
					}
				}
				$j++;
			}
		}

		for($j=0;$j<count($mat_niv);$j++){
			$obj_bd1->bd_consultar("SELECT m02t.ced_pro, gen, m20t.tip_per FROM (m02t INNER JOIN m20t ON m02t.ced_pro=m20t.ced_pro) WHERE (niv_max_esc='".$mat_niv[$j]."') AND (tip_per != '1' AND tip_per!='4') ORDER BY m02t.ced_pro, gen desc");
			if ($obj_bd1->numregistros>0){
				$k=0;
				while ($k<($obj_bd1->numregistros))
				{
					$registro1 = $obj_bd1->bd_extraer();
					$ced_pro=$registro1[0];
					$gen=$registro1[1];
					

					$obj_bd2->bd_consultar("SELECT v01t.gru, cod_asi, niv FROM (v01t inner join m03t on v01t.gru=m03t.gru) WHERE (v01t.ced_pro='$ced_pro') order by niv");
					if ($obj_bd2->numregistros>0)
					{
						$l=0;
						$hor_niv=array();
						for($i=0;$i<=4;$i++){ 
							$hor_niv[$i]=0;
						}
						while ($l<($obj_bd2->numregistros))
						{
							$registro2 = $obj_bd2->bd_extraer();
							$cod_asi=$registro2[1];
							$niv=$registro2[2];
							
							$cam_niv="n".$niv;
							$cam_niv=str_replace("-", "_", $cam_niv);

							$obj_bd3->bd_consultar("SELECT cod, des, ".$cam_niv." FROM m05t where cod='$cod_asi' LIMIT 1");
							if ($obj_bd3->numregistros>0)
							{
								$registro3 = $obj_bd3->bd_extraer();
								$ih=$registro3[2];

								if($niv<=0){
									$hor_niv[0]+=$ih;
								}else{
									if($niv<=5){
										$hor_niv[1]+=$ih;
									}else{
										if($niv<=9){
											$hor_niv[2]+=$ih;
										}else{
											$hor_niv[3]+=$ih;
										}
									}
								}

							}
							$l++;
						}
						$NumeroMayor = $hor_niv[0];
						$pos_niv = 0;
						for($i=1;$i<=4;$i++){
							if($hor_niv[$i]>$NumeroMayor){
								$NumeroMayor=$hor_niv[$i];
								$pos_niv=$i;
							}
						}

						
						if($gen=="M"){
							$pos_gen=0;
						}else{
							$pos_gen=1;
						}
						$mat_ens[$j][$pos_niv][$pos_gen]++;
					}
					$k++;
				}
			}
			$obj_bd1->bd_consultar("SELECT m02t.ced_pro, gen, m20t.tip_per FROM (m02t INNER JOIN m20t ON m02t.ced_pro=m20t.ced_pro) WHERE (niv_max_esc='".$mat_niv[$j]."') AND (tip_per = '1' OR tip_per='4') ORDER BY m02t.ced_pro, gen desc");
			if ($obj_bd1->numregistros>0)
			{
				$k=0;
				while ($k<($obj_bd1->numregistros))
				{
					$registro1 = $obj_bd1->bd_extraer();
					$ced_pro=$registro1[0];
					$gen=$registro1[1];
					
					if($gen=="M"){
						$pos_gen=0;
					}else{
						$pos_gen=1;
					}
					$mat_ens[$j][4][$pos_gen]++;
					
					$k++;
				}
			}
		}

		$fondo=false;
		for($j=0;$j<count($mat_niv);$j++){
			$this->Cell(76,5,utf8_decode($mat_niv[$j]),'LR',0,'L',$fondo);
			for($i=0;$i<=4;$i++){  //los 4 niveles de enseñanza
				$this->Cell(10,5,$mat_ens[$j][$i][0],'LR',0,'R',$fondo);
				$this->Cell(10,5,$mat_ens[$j][$i][1],'LR',0,'R',$fondo);
			}
			$this->Ln();
			$fondo=!$fondo;				
		}
		$this->Cell(0,5,"",'T',1,'R',false);
		$this->Ln(5);

		$this->SetFillColor(234,234,234);
		$this->SetFont('helvetica','B',10);
		$this->MultiCell(0,5,'Cantidad de docentes por edad',1,'L',true);		
		$this->Cell(76,5,'Rango de Edad','LTR',0,'C',true);
		foreach ($mat_niv_ens as $key => $nivelEnseñanza) {
			$this->Cell(20,5,$nivelEnseñanza,1,0,'C',true);
		}
		$this->Ln();
		$this->Cell(76,5,'','LBR',0,'C',true);
		$this->SetFont('helvetica','',8);
		foreach ($mat_niv_ens as $key => $nivelEnseñanza) {
			$this->Cell(10,5,'Hombres',1,0,'C',true);	
			$this->Cell(10,5,'Mujeres',1,0,'C',true);
		}
		$this->Ln();	
		$this->SetFont('helvetica','',10);
		$this->SetFillColor(176,238,184);

		$mat_niv=array();$mat_eda=array();
		$mat_niv[]='Menos de 25';$mat_eda[]=24;
		$mat_niv[]='De 25 a 29';$mat_eda[]=29;
		$mat_niv[]='De 29 a 34';$mat_eda[]=34;
		$mat_niv[]='De 35 a 39';$mat_eda[]=39;
		$mat_niv[]='De 40 a 44';$mat_eda[]=44;
		$mat_niv[]='De 45 a 49';$mat_eda[]=49;
		$mat_niv[]='De 50 a 54';$mat_eda[]=54;
		$mat_niv[]='De 55 a 59';$mat_eda[]=59;
		$mat_niv[]='De 60 a 64';$mat_eda[]=64;
		$mat_niv[]='65 o más';$mat_eda[]=200;

		
		foreach ($mat_niv as $key => $nivelEdad) {
			for($i=0;$i<=4;$i++){  //los 4 niveles de enseñanza
				for($s=0;$s<=1;$s++){  // los dos géneros
					$mat_ens[$key][$i][$s]=0;
				}
			}
		}

		$fec_com=$_SESSION['ano_lec']."-12-31"; //count($mat_niv)

		for($j=0;$j<count($mat_niv);$j++){
			if($j==0){
				$sql="SELECT * FROM ( SELECT m02t.ced_pro, gen, ".$_SESSION['ano_lec']."-YEAR(fec_nac) + IF(DATE_FORMAT('".$_SESSION['ano_lec']."-12-31','%m-%d') > DATE_FORMAT(fec_nac,'%m-%d'), 0 , -1 ) AS EDAD_ACTUAL, tip_per FROM (m02t INNER JOIN m20t ON m02t.ced_pro=m20t.ced_pro) ) AS sub WHERE (EDAD_ACTUAL<=".$mat_eda[$j].") AND (tip_per != '1' AND tip_per!='4') ORDER BY ced_pro, gen desc, EDAD_ACTUAL;";
			}else{
				$sql="SELECT * FROM ( SELECT m02t.ced_pro, gen, ".$_SESSION['ano_lec']."-YEAR(fec_nac) + IF(DATE_FORMAT('".$_SESSION['ano_lec']."-12-31','%m-%d') > DATE_FORMAT(fec_nac,'%m-%d'), 0 , -1 ) AS EDAD_ACTUAL, tip_per FROM (m02t INNER JOIN m20t ON m02t.ced_pro=m20t.ced_pro) ) AS sub WHERE (EDAD_ACTUAL>".$mat_eda[$j-1]." and EDAD_ACTUAL<=".$mat_eda[$j].") AND (tip_per != '1' AND tip_per!='4') ORDER BY ced_pro, gen desc, EDAD_ACTUAL;";
			}
			$obj_bd1->bd_consultar($sql,"no");
			if ($obj_bd1->numregistros>0)
			{
				$k=0;
				while ($k<($obj_bd1->numregistros))
				{
					$registro1 = $obj_bd1->bd_extraer();
					$ced_pro=$registro1[0];
					$gen=$registro1[1];
					

					$obj_bd2->bd_consultar("SELECT v01t.gru, cod_asi, niv FROM (v01t inner join m03t on v01t.gru=m03t.gru) WHERE (v01t.ced_pro='$ced_pro') order by niv");
					if ($obj_bd2->numregistros>0)
					{
						$l=0;
						$hor_niv=array();
						for($i=0;$i<=4;$i++){ 
							$hor_niv[$i]=0;
						}
						while ($l<($obj_bd2->numregistros))
						{
							$registro2 = $obj_bd2->bd_extraer();
							$cod_asi=$registro2[1];
							$niv=$registro2[2];
							
							$cam_niv="n".$niv;
							$cam_niv=str_replace("-", "_", $cam_niv);

							$obj_bd3->bd_consultar("SELECT cod, des, ".$cam_niv." FROM m05t where cod='$cod_asi' LIMIT 1");
							if ($obj_bd3->numregistros>0)
							{
								$registro3 = $obj_bd3->bd_extraer();
								$ih=$registro3[2];

								if($niv<=0){
									$hor_niv[0]+=$ih;
								}else{
									if($niv<=5){
										$hor_niv[1]+=$ih;
									}else{
										if($niv<=9){
											$hor_niv[2]+=$ih;
										}else{
											$hor_niv[3]+=$ih;
										}
									}
								}

							}
							$l++;
						}
						$NumeroMayor = $hor_niv[0];
						$pos_niv = 0;
						for($i=1;$i<=4;$i++){
							if($hor_niv[$i]>$NumeroMayor){
								$NumeroMayor=$hor_niv[$i];
								$pos_niv=$i;
							}
						}

						
						if($gen=="M"){
							$pos_gen=0;
						}else{
							$pos_gen=1;
						}
						$mat_ens[$j][$pos_niv][$pos_gen]++;
					}
					$k++;
				}
			}

			if($j==0){
				$sql="SELECT * FROM ( SELECT m02t.ced_pro, gen, ".$_SESSION['ano_lec']."-YEAR(fec_nac) + IF(DATE_FORMAT('".$_SESSION['ano_lec']."-12-31','%m-%d') > DATE_FORMAT(fec_nac,'%m-%d'), 0 , -1 ) AS EDAD_ACTUAL, tip_per FROM (m02t INNER JOIN m20t ON m02t.ced_pro=m20t.ced_pro) ) AS sub WHERE (EDAD_ACTUAL<=".$mat_eda[$j].") AND (tip_per = '1' or tip_per='4') ORDER BY ced_pro, gen desc, EDAD_ACTUAL;";
			}else{
				$sql="SELECT * FROM ( SELECT m02t.ced_pro, gen, ".$_SESSION['ano_lec']."-YEAR(fec_nac) + IF(DATE_FORMAT('".$_SESSION['ano_lec']."-12-31','%m-%d') > DATE_FORMAT(fec_nac,'%m-%d'), 0 , -1 ) AS EDAD_ACTUAL, tip_per FROM (m02t INNER JOIN m20t ON m02t.ced_pro=m20t.ced_pro) ) AS sub WHERE (EDAD_ACTUAL>".$mat_eda[$j-1]." and EDAD_ACTUAL<=".$mat_eda[$j].") AND (tip_per = '1' or tip_per='4') ORDER BY ced_pro, gen desc, EDAD_ACTUAL;";
			}
			$obj_bd1->bd_consultar($sql,"no");
			if ($obj_bd1->numregistros>0)
			{
				$k=0;
				while ($k<($obj_bd1->numregistros))
				{
					$registro1 = $obj_bd1->bd_extraer();
					$ced_pro=$registro1[0];
					$gen=$registro1[1];
						
					if($gen=="M"){
						$pos_gen=0;
					}else{
						$pos_gen=1;
					}
					$mat_ens[$j][4][$pos_gen]++;
					
					$k++;
				}
			}
		}

		$fondo=false;
		for($j=0;$j<count($mat_niv);$j++){
			$this->Cell(76,5,($mat_niv[$j]),'LR',0,'L',$fondo);
			for($i=0;$i<=4;$i++){  //los 4 niveles de enseñanza
				$this->Cell(10,5,$mat_ens[$j][$i][0],'LR',0,'R',$fondo);
				$this->Cell(10,5,$mat_ens[$j][$i][1],'LR',0,'R',$fondo);
			}
			$this->Ln();
			$fondo=!$fondo;				
		}
		$this->Cell(0,5,"",'T',1,'R',false);
		$this->Ln(5);
		
		$this->SetFillColor(234,234,234);
		$this->SetFont('helvetica','B',10);
		$this->MultiCell(0,5,'Cantidad de docentes por escalafón',1,'L',true);		
		$this->Cell(66,5,'Escalafón','LTR',0,'C',true);
		foreach ($mat_niv_ens as $key => $nivelEnseñanza) {
			$this->Cell(20,5,$nivelEnseñanza,1,0,'C',true);
		}
		$this->Cell(10,5,'Total','LTR',1,'C',true);
		
		$this->Cell(66,5,'','LBR',0,'C',true);
		$this->SetFont('helvetica','',8);
		foreach ($mat_niv_ens as $key => $nivelEnseñanza) {
			$this->Cell(10,5,'Hombres',1,0,'C',true);	
			$this->Cell(10,5,'Mujeres',1,0,'C',true);
		}
		$this->Cell(10,5,'Total',1,1,'C',true);

		$this->SetFont('helvetica','',10);
		$this->SetFillColor(176,238,184);

		$obj_bd1->bd_consultar("SELECT DISTINCT esc FROM m20t ORDER BY CAST(esc AS SIGNED) ASC");
		if ($obj_bd1->numregistros>0)
		{
			$mat_niv=array();  //Los escalafones
			$mat_ens=array();
			$j=0;
			while ($j<($obj_bd1->numregistros))
			{
				$registro1 = $obj_bd1->bd_extraer();
				$mat_niv[$j]=$registro1[0];
				for($i=0;$i<=4;$i++){  //los 4 niveles de enseñanza
					for($s=0;$s<=1;$s++){  // los dos géneros
						$mat_ens[$j][$i][$s]=0;
					}
				}
				$j++;
			}
		}

		for($j=0;$j<count($mat_niv);$j++){
			$sql="SELECT m02t.ced_pro, gen, m20t.tip_per FROM (m02t INNER JOIN m20t ON m02t.ced_pro=m20t.ced_pro) WHERE (esc='".$mat_niv[$j]."') AND (tip_per != '1' AND tip_per!='4') ORDER BY m02t.ced_pro, gen desc";
			$obj_bd1->bd_consultar($sql,"no");
			if ($obj_bd1->numregistros>0){
				$k=0;
				while ($k<($obj_bd1->numregistros))
				{
					$registro1 = $obj_bd1->bd_extraer();
					$ced_pro=$registro1[0];
					$gen=$registro1[1];
					

					$obj_bd2->bd_consultar("SELECT v01t.gru, cod_asi, niv FROM (v01t inner join m03t on v01t.gru=m03t.gru) WHERE (v01t.ced_pro='$ced_pro') order by niv");
					if ($obj_bd2->numregistros>0)
					{
						$l=0;
						$hor_niv=array();
						for($i=0;$i<=4;$i++){ 
							$hor_niv[$i]=0;
						}
						while ($l<($obj_bd2->numregistros))
						{
							$registro2 = $obj_bd2->bd_extraer();
							$cod_asi=$registro2[1];
							$niv=$registro2[2];
							
							$cam_niv="n".$niv;
							$cam_niv=str_replace("-", "_", $cam_niv);

							$obj_bd3->bd_consultar("SELECT cod, des, ".$cam_niv." FROM m05t where cod='$cod_asi' LIMIT 1");
							if ($obj_bd3->numregistros>0)
							{
								$registro3 = $obj_bd3->bd_extraer();
								$ih=$registro3[2];

								if($niv<=0){
									$hor_niv[0]+=$ih;
								}else{
									if($niv<=5){
										$hor_niv[1]+=$ih;
									}else{
										if($niv<=9){
											$hor_niv[2]+=$ih;
										}else{
											$hor_niv[3]+=$ih;
										}
									}
								}

							}
							$l++;
						}
						$NumeroMayor = $hor_niv[0];
						$pos_niv = 0;
						for($i=1;$i<=4;$i++){
							if($hor_niv[$i]>$NumeroMayor){
								$NumeroMayor=$hor_niv[$i];
								$pos_niv=$i;
							}
						}

						
						if($gen=="M"){
							$pos_gen=0;
						}else{
							$pos_gen=1;
						}
						$mat_ens[$j][$pos_niv][$pos_gen]++;
					}
					$k++;
				}
			}
			$sql="SELECT m02t.ced_pro, gen, m20t.tip_per FROM (m02t INNER JOIN m20t ON m02t.ced_pro=m20t.ced_pro) WHERE (esc='".$mat_niv[$j]."') AND (tip_per = '1' OR tip_per='4') ORDER BY m02t.ced_pro, gen desc";
			$obj_bd1->bd_consultar($sql,"no");
			if ($obj_bd1->numregistros>0)
			{
				$k=0;
				while ($k<($obj_bd1->numregistros))
				{
					$registro1 = $obj_bd1->bd_extraer();
					$ced_pro=$registro1[0];
					$gen=$registro1[1];
					
					if($gen=="M"){
						$pos_gen=0;
					}else{
						$pos_gen=1;
					}
					$mat_ens[$j][4][$pos_gen]++;
					
					$k++;
				}
			}
		}

		$fondo=false;
		for($j=0;$j<count($mat_niv);$j++){
			$this->Cell(66,5,utf8_decode($mat_niv[$j]),'LR',0,'L',$fondo);
			$tot=0;
			for($i=0;$i<=4;$i++){  //los 4 niveles de enseñanza
				$this->Cell(10,5,$mat_ens[$j][$i][0],'LR',0,'R',$fondo);
				$this->Cell(10,5,$mat_ens[$j][$i][1],'LR',0,'R',$fondo);
				$tot+=$mat_ens[$j][$i][0]+$mat_ens[$j][$i][1];
			}
			$this->Cell(10,5,$tot,'LR',1,'R',$fondo);
			$fondo=!$fondo;				
		}
		$this->Cell(0,5,"",'T',1,'R',false);
		$this->Ln(5);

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
	if (strpos(@ini_get('disable_functions'), 'set_time_limit') === false) {
		@set_time_limit(3600);
	}
	$pdf=new PDF();

	
	
	//Carga de datos
	$pdf->AliasNbPages();
	$pdf->SetMargins(20,20,20);
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable();
	date_default_timezone_set("America/Bogota");
	$ano=date('Y', time());
	$pdf->Output("I","Informacion_EVI_".$ano.".pdf");
}
?>