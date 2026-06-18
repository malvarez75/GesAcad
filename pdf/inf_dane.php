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
	    $reg_sgc=array();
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
		$this->Cell(0,5,'INFORME CENSAL DANE '.$ano,0,1,'C');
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
	function FancyTable($header,$gr)
	{
	    //Colores, ancho de línea y fuente en negrita
		
		$this->SetFillColor(234,234,234);
		$this->SetFont('helvetica','B',10);
		$this->MultiCell(100,5,'Cantidad de alumnos MATRICULADOS en el año lectivo actual',1,'L',true);		
		$this->Cell(50,5,'Nivel de Enseñanza',1,0,'L',true);	
		$this->Cell(50,5,'N° Estudiantes',1,1,'L',true);	
		$this->SetFont('helvetica','',10);
		$this->SetFillColor(176,238,184);
		
		$obj_bd = new data();
		$obj_bd->bd_base_gen();

		$obj_bd1 = new data ();
		$obj_bd1->bd_consultar("SELECT niv, count(cod_est) FROM m10t WHERE ((mat='1') and (can='')) GROUP BY niv order by CAST(niv AS SIGNED)");
		if ($obj_bd1->numregistros>0)
		{
			$j=1;
			$mat_tit[0]="Preescolar";
			$mat_tit[1]="Básica Primaria";
			$mat_tit[2]="Básica Secundaria";
			$mat_tit[3]="Media";
			$mat_niv[0]=0;
			$mat_niv[1]=0;
			$mat_niv[2]=0;
			$mat_niv[3]=0;
			while ($j<=($obj_bd1->numregistros))
			{
				$registro1 = $obj_bd1->bd_extraer();
				$niv=$registro1[0];
				$can=$registro1[1];

				
				$obj_bd->bd_consultar("SELECT * from m27t WHERE (niv='{$niv}')");
				if ($obj_bd->numregistros > 0)
				{
					$registro = $obj_bd->bd_extraer();
					$val=$registro['val'];
					if($val<=0){
						$mat_niv[0]+=$can;
					}else{
						if($val<=5){
							$mat_niv[1]+=$can;
						}else{
							if($val<=9){
								$mat_niv[2]+=$can;
							}else{
								if($val<=11){
									$mat_niv[3]+=$can;
								}
							}
						}
					}
				}			
				
				$j++;
			}
			$fondo=false;
			$tot=0;
			for($k=0;$k<count($mat_niv);$k++){
				$this->Cell(50,5,$mat_tit[$k],'LR',0,'L',$fondo);	
				$this->Cell(50,5,$mat_niv[$k],'LR',1,'R',$fondo);
				$tot+=$mat_niv[$k];
				$fondo=!$fondo;
			}
			$this->SetFillColor(234,234,234);
			$this->SetFont('helvetica','B',10);
			$this->Cell(50,5,'TOTAL',1,0,'L',true);
			$this->Cell(50,5,$tot,1,1,'R',true);	
		}
		$this->Ln(5);

		$this->SetFillColor(234,234,234);
		$this->SetFont('helvetica','B',10);
		$this->MultiCell(100,5,'Cantidad de alumnos CANCELADOS en el año lectivo actual',1,'L',true);		
		$this->Cell(50,5,'Nivel de Enseñanza',1,0,'L',true);	
		$this->Cell(50,5,'N° Estudiantes',1,1,'L',true);	
		$this->SetFont('helvetica','',10);
		$this->SetFillColor(176,238,184);
		
		$obj_bd1 = new data ();
		$obj_bd1->bd_consultar("SELECT niv, count(cod_est) FROM m10t WHERE ((mat='1') and (can='1')) GROUP BY niv order by CAST(niv AS SIGNED)");
		if ($obj_bd1->numregistros>0)
		{
			$j=1;
			$mat_tit[0]="Preescolar";
			$mat_tit[1]="Básica Primaria";
			$mat_tit[2]="Básica Secundaria";
			$mat_tit[3]="Media";
			$mat_niv[0]=0;
			$mat_niv[1]=0;
			$mat_niv[2]=0;
			$mat_niv[3]=0;
			while ($j<=($obj_bd1->numregistros))
			{
				$registro1 = $obj_bd1->bd_extraer();
				$niv=$registro1[0];
				$can=$registro1[1];

				if(!is_numeric($niv)){
					$mat_niv[0]+=$can;
				}else{
					if($niv<=5){
						$mat_niv[1]+=$can;
					}else{
						if($niv<=9){
							$mat_niv[2]+=$can;
						}else{
							if($niv<=11){
								$mat_niv[3]+=$can;
							}
						}
					}
				}
				$j++;
			}
			$fondo=false;
			$tot=0;
			for($k=0;$k<count($mat_niv);$k++){
				$this->Cell(50,5,$mat_tit[$k],'LR',0,'L',$fondo);	
				$this->Cell(50,5,$mat_niv[$k],'LR',1,'R',$fondo);
				$tot+=$mat_niv[$k];
				$fondo=!$fondo;
			}
			$this->SetFillColor(234,234,234);
			$this->SetFont('helvetica','B',10);
			$this->Cell(50,5,'TOTAL',1,0,'L',true);
			$this->Cell(50,5,$tot,1,1,'R',true);	
		}
		$this->Ln(5);

		$this->SetFillColor(234,234,234);
		$this->SetFont('helvetica','B',10);
		$this->MultiCell(0,5,'cantidad de horas impartidas por áreas según nivel de enseñanza',1,'L',true);		
		$this->Cell(80,5,'Área',1,0,'C',true);
		$this->Cell(50,5,'Nivel de Enseñanza',1,0,'C',true);	
		$this->Cell(0,5,'N° Horas',1,1,'C',true);	
		$this->SetFont('helvetica','',10);
		$this->SetFillColor(176,238,184);
		
		$obj_bd1 = new data ();
		$obj_bd1->bd_consultar("SELECT m04t.des, max(n_4), max(n_3), max(n_2), max(n_1), max(n0), max(n1), max(n2), max(n3), max(n4), max(n5), max(n6), max(n7), max(n8), max(n9), max(n10), max(n11) FROM (m05t INNER JOIN m04t ON m05t.cod_are=m04t.cod) GROUP BY m04t.des order by m04t.cod");
		if ($obj_bd1->numregistros>0)
		{
			$fondo=false;
			$j=1;
			while ($j<=($obj_bd1->numregistros))
			{
				$mat_tit[0]="Preescolar";
				$mat_tit[1]="Básica Primaria";
				$mat_tit[2]="Básica Secundaria";
				$mat_tit[3]="Media";
				$mat_niv[0]=0;
				$mat_niv[1]=0;
				$mat_niv[2]=0;
				$mat_niv[3]=0;

				$r = $obj_bd1->bd_extraer();
				$des_are=utf8_decode($r[0]);
				$mat_niv[0]=$r[1]; //n_4
				if($r[2]>$mat_niv[0]){  
					$mat_niv[0]=$r[2]; //n_3
				}
				if($r[3]>$mat_niv[0]){
					$mat_niv[0]=$r[3]; //n_2
				}
				if($r[4]>$mat_niv[0]){
					$mat_niv[0]=$r[4]; //n_1
				}
				if($r[5]>$mat_niv[0]){
					$mat_niv[0]=$r[5]; //n0
				}
				$mat_niv[1]=$r[6];  //n1
				if($r[7]>$mat_niv[1]){
					$mat_niv[1]=$r[7];//n2
				}
				if($r[8]>$mat_niv[1]){
					$mat_niv[1]=$r[8];//n3
				}
				if($r[9]>$mat_niv[1]){
					$mat_niv[1]=$r[9];//n4
				}
				if($r[10]>$mat_niv[1]){
					$mat_niv[1]=$r[10];//n5
				}
				$mat_niv[2]=$r[11]; //n6
				if($r[12]>$mat_niv[2]){
					$mat_niv[2]=$r[12]; //n7
				}
				if($r[13]>$mat_niv[2]){
					$mat_niv[2]=$r[13]; //n8
				}
				if($r[14]>$mat_niv[2]){
					$mat_niv[2]=$r[14]; //n9
				}
				$mat_niv[3]=$r[15]; //n10
				if($r[16]>$mat_niv[3]){
					$mat_niv[3]=$r[16]; //n11
				}
				
				for($k=0;$k<count($mat_niv);$k++){
					if($mat_niv[$k]<>0){
						$this->Cell(80,5,$des_are,'LR',0,'L',$fondo);
						$this->Cell(50,5,$mat_tit[$k],'LR',0,'L',$fondo);	
						$this->Cell(0,5,$mat_niv[$k],'LR',1,'R',$fondo);
						$fondo=!$fondo;
					}
				}
				$j++;
			}
			$this->Cell(80,5,'','T',0,'L');
			$this->Cell(50,5,'','T',0,'L');	
			$this->Cell(0,5,'','T',1,'R');	
		}
		$this->Ln(5);
		$this->SetFillColor(234,234,234);
		$this->SetFont('helvetica','B',10);
		$this->MultiCell(0,5,'Estudiantes matriculados en esta jornada, según el tipo de matrícula (propia y contratada), en los niveles de preescolar, básica primaria, básica secundaria, media',1,'L',true);		
		$this->Cell(20,5,'Rango',1,0,'C',true);
		$this->Cell(50,5,'Nivel de Enseñanza',1,0,'C',true);
		$this->Cell(40,5,'Grado',1,0,'C',true);
		$this->Cell(30,5,'Hombres',1,0,'C',true);	
		$this->Cell(0,5,'Mujeres',1,1,'C',true);	
		$this->SetFont('helvetica','',10);
		$this->SetFillColor(176,238,184);
		
		$mat_tit[0]="3-5";
		$mat_tit[1]="6-8";
		$mat_tit[2]="9-12";
		$mat_tit[3]="13-15";
		$mat_tit[4]="16-19";

		$fondo=false;

		$fec_com=$_SESSION['ano_lec']."-12-31";

		$obj_bd->bd_consultar("SELECT * from m27t order by val");
		if ($obj_bd->numregistros > 0)
		{
			$fondo=false;
			$i=1;
			$obj_bd1 = new data ();
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$val=$registro['val'];
				$grado=utf8_decode($registro['des']);
				$niv=$registro['niv'];
		
				if($val<1){
					$nivel='Preescolar';
				}else{
					if($val<=5){
						$nivel='Básica primaria';
					}else{
						if($val<=9){
							$nivel='Básica secundaria';
						}else{
							$nivel='Media';
						}
					}
				}
				
				$obj_bd1->bd_consultar("SELECT niv, ".$_SESSION['ano_lec']."-YEAR(fec_nac) + IF(DATE_FORMAT('".$fec_com."','%m-%d') > DATE_FORMAT(fec_nac,'%m-%d'), 0 , -1 )  AS EDAD_ACTUAL, gen  FROM m10t WHERE (niv='$niv') AND (mat='1')  and (can='') ORDER BY EDAD_ACTUAL");
				if ($obj_bd1->numregistros>0)
				{
					for($k=0;$k<=4;$k++){
						$mat_hom[$k]=0;
					}
					for($k=0;$k<=4;$k++){
						$mat_muj[$k]=0;
					}
					$tot_hom=0;
					$tot_muj=0;
					$j=1;
					while ($j<=($obj_bd1->numregistros))
					{
						$r = $obj_bd1->bd_extraer();
						$niv=$r[0];
						$edad=$r[1];
						$gen=$r[2];

						if($edad<=5){
							switch ($gen) {
								case 'M':
									$mat_hom[0]++;
									break;
								case 'F':
									$mat_muj[0]++;
									break;
							}
						}else{
							if($edad<=8){
								switch ($gen) {
									case 'M':
										$mat_hom[1]++;
										break;
									case 'F':
										$mat_muj[1]++;
										break;
								}
							}else{
								if($edad<=12){
									switch ($gen) {
										case 'M':
											$mat_hom[2]++;
											break;
										case 'F':
											$mat_muj[2]++;
											break;
									}
								}else{
									if($edad<=15){
										switch ($gen) {
											case 'M':
												$mat_hom[3]++;
												break;
											case 'F':
												$mat_muj[3]++;
												break;
										}
									}else{
										if($edad>15){
											switch ($gen) {
												case 'M':
													$mat_hom[4]++;
													break;
												case 'F':
													$mat_muj[4]++;
													break;
											}
										}
									}
								}
							}
						}
						$j++;
					}
					$fondo=false;					
					for($k=0;$k<count($mat_hom);$k++){
						if(($mat_hom[$k]<>0)||($mat_muj[$k]<>0)){
							$this->Cell(20,5,$mat_tit[$k],'LR',0,'L',$fondo);
							$this->Cell(50,5,$nivel,'LR',0,'L',$fondo);
							$this->Cell(40,5,$grado,'LR',0,'L',$fondo);
							$this->Cell(30,5,$mat_hom[$k],'LR',0,'R',$fondo);	
							$this->Cell(0,5,$mat_muj[$k],'LR',1,'R',$fondo);
							$tot_hom+=$mat_hom[$k];
							$tot_muj+=$mat_muj[$k];
							$fondo=!$fondo;
						}
					}
					$this->SetFillColor(234,234,234);
					$this->SetFont('helvetica','B',10);
					$this->Cell(110,5,'',1,0,'L',true);
					$this->Cell(30,5,$tot_hom,1,0,'R',true);	
					$this->Cell(0,5,$tot_muj,1,1,'R',true);
					$this->SetFillColor(176,238,184);
					$this->SetFont('helvetica','',10);
				}
				$i++;
			}
		}
		
		$this->Cell(0,5,'','T',1,'R');
		$this->Ln(5);
		$this->SetFillColor(234,234,234);
		$this->SetFont('helvetica','B',10);
		$this->MultiCell(150,5,'Reporte de grupos por grados según nivel de enseñanza',1,'L',true);		
		$this->Cell(50,5,'Nivel de Enseñanza',1,0,'L',true);
		$this->Cell(50,5,'Grado',1,0,'L',true);		
		$this->Cell(50,5,'Grupos',1,1,'L',true);	
		$this->SetFont('helvetica','',10);
		$this->SetFillColor(176,238,184);
		
		$obj_bd1 = new data ();
		$obj_bd1->bd_consultar("SELECT niv, count(niv) FROM m03t GROUP BY niv ORDER BY CAST(niv AS SIGNED)");
		if ($obj_bd1->numregistros>0)
		{
			$j=1;
			$fondo=false;
			while ($j<=($obj_bd1->numregistros))
			{
				$registro1 = $obj_bd1->bd_extraer();
				$niv=$registro1[0];
				$can=$registro1[1];

				if($niv<1){
					$nivel='Preescolar';
				}else{
					if($niv<=5){
						$nivel='Básica primaria';
					}else{
						if($niv<=9){
							$nivel='Básica secundaria';
						}else{
							$nivel='Media';
						}
					}
				}
				switch ($niv) {
					case -4:
						$grado='Caminadores';
						
						break;
					case -3:
						$grado='Párvulos';
						
						break;
					case -2:
						$grado='Pre-Jardín';
						
						break;
					case -1:
						$grado='Jardín';
						
						break;
					case 0:
						$grado='Transición';
						
						break;
					default:
						$grado=$niv.'°';
						break;					
				}
				
				$this->Cell(50,5,$nivel,'LR',0,'L',$fondo);
				$this->Cell(50,5,$grado,'LR',0,'L',$fondo);	
				$this->Cell(50,5,$can,'LR',1,'R',$fondo);			
				$fondo=!$fondo;
				$j++;
			}
			$this->Cell(150,5,'','T',1,'R');
				
		}
		$this->Ln(5);
		$this->SetFillColor(234,234,234);
		$this->SetFont('helvetica','B',10);
		$this->MultiCell(0,5,'Situación académica de los estudiantes matriculados al finalizar el año lectivo anterior',1,'L',true);		
		$this->Cell(50,5,'Nivel de Enseñanza',1,0,'C',true);
		$this->Cell(40,5,'Grado',1,0,'C',true);
		$this->Cell(30,5,'Situación',1,0,'C',true);
		$this->Cell(30,5,'Hombres',1,0,'C',true);	
		$this->Cell(0,5,'Mujeres',1,1,'C',true);	
		$this->SetFont('helvetica','',10);
		$this->SetFillColor(176,238,184);

		$obj_bd = new data();
		$ano_ant=($_SESSION['ano_lec']-1);
		$obj_bd->bd_base($obj_bd->bdatos_pacad.$ano_ant);
		$obj_bd->bd_consultar("SELECT niv, count(niv) FROM m03t GROUP BY niv ORDER BY CAST(niv AS SIGNED)");
		if ($obj_bd->numregistros>0)
		{
			$l=1;
			$fondo=false;
			while ($l<=($obj_bd->numregistros))
			{
				$registro1 = $obj_bd->bd_extraer();
				$i=$registro1['niv'];
				$grado=$i.'°';
				$niv=$i;
				if($i<1){
					$nivel='Preescolar';
					switch ($i) {
						case -4:
							$grado='Caminadores';
							$niv='C';
							break;
						case -3:
							$grado='Párvulos';
							$niv='P';
							break;
						case -2:
							$grado='Pre-Jardín';
							$niv='PJ';
							break;
						case -1:
							$grado='Jardín';
							$niv='J';
							break;
						case 0:
							$grado='Transición';
							$niv='T';
							break;					
					}
					
				}else{
					if($i<=5){
						$nivel='Básica primaria';
					}else{
						if($i<=9){
							$nivel='Básica secundaria';
						}else{
							$nivel='Media';
						}
					}
				}		

				$mat_hom=array();
				$mat_muj=array();
				$mat_hom[0]=0;
				$mat_hom[1]=0;
				$mat_hom[2]=0;
				$mat_muj[0]=0;
				$mat_muj[1]=0;
				$mat_muj[2]=0;

				$obj_bd1 = new data ();
				$ano_ant=($_SESSION['ano_lec']-1);
				$obj_bd1->bd_base($obj_bd1->bdatos_pacad.$ano_ant);
				$obj_bd1->bd_consultar("SELECT pro, count(pro), gen FROM (v20t INNER JOIN m10t ON v20t.cod_est=m10t.cod_est) WHERE (m10t.niv='$niv') and (m10t.can='') and (m10t.mat='1') GROUP BY pro, gen ORDER BY pro DESC, gen DESC");
				if ($obj_bd1->numregistros>0)
				{
					$j=1;
					while ($j<=($obj_bd1->numregistros))
					{
						$registro1 = $obj_bd1->bd_extraer();
						$pro=$registro1[0];
						$can=$registro1[1];
						$gen=$registro1[2];
						
						if($pro=="1"){
							if($gen=="M"){
								$mat_hom[0]+=$can;
							}else{
								$mat_muj[0]+=$can;
							}
						}else{
							if($gen=="M"){
								$mat_hom[1]+=$can;
							}else{
								$mat_muj[1]+=$can;
							}
						}
						
						$j++;
					}
				}
				$obj_bd1 = new data ();
				$ano_ant=($_SESSION['ano_lec']-1);
				$obj_bd1->bd_base($obj_bd1->bdatos_pacad.$ano_ant);
				$obj_bd1->bd_consultar("SELECT gen, count(can) FROM m10t WHERE (niv='$niv') and (can='1') GROUP BY gen");
				if ($obj_bd1->numregistros>0)
				{
					$j=1;
					while ($j<=($obj_bd1->numregistros))
					{
						$registro1 = $obj_bd1->bd_extraer();
						$gen=$registro1[0];
						$can=$registro1[1];

						if($gen=="M"){
							$mat_hom[2]+=$can;
						}else{
							$mat_muj[2]+=$can;
						}
						$j++;
					}				
				}
				for($k=0;$k<count($mat_hom);$k++){
					$this->Cell(50,5,$nivel,'LR',0,'L',$fondo);
					$this->Cell(40,5,$grado,'LR',0,'L',$fondo);
					if($k=="0"){
						$this->Cell(30,5,"Aprobados",'LR',0,'L',$fondo);
					}else{
						if($k=="1"){
							$this->Cell(30,5,"Reprobados",'LR',0,'L',$fondo);
						}else{
							$this->Cell(30,5,"Cancelados",'LR',0,'L',$fondo);
						}
					}
					$this->Cell(30,5,$mat_hom[$k],'LR',0,'R',$fondo);
					$this->Cell(0,5,$mat_muj[$k],'LR',1,'R',$fondo);			
					$fondo=!$fondo;
				}

				$l++;
			}
		}
		$this->Cell(0,5,'','T',1,'R');

		$this->SetFillColor(234,234,234);
		$this->SetFont('helvetica','B',10);
		$this->MultiCell(0,5,'¿En esta jornada existen alumnos pertenecientes a grupos étnicos?:',1,'L',true);		
		$this->Cell(80,5,'Grupo Étnico',1,0,'C',true);
		$this->Cell(60,5,'Nivel de Enseñanza',1,0,'C',true);
		$this->Cell(20,5,'Hombres',1,0,'C',true);	
		$this->Cell(0,5,'Mujeres',1,1,'C',true);	
		$this->SetFont('helvetica','',10);
		$this->SetFillColor(176,238,184);

		$obj_bd1 = new data ();
		$obj_bd1->bd_consultar("SELECT gru_etn FROM m10t WHERE ((mat='1') and (can='')) GROUP BY gru_etn order by CAST(gru_etn AS SIGNED)");
		if ($obj_bd1->numregistros>0)
		{
			$mat_niv_ens=array();
			$mat_niv_ens[0]="Preescolar";
			$mat_niv_ens[1]="Básica Primaria";
			$mat_niv_ens[2]="Básica Secundaria";
			$mat_niv_ens[3]="Media";

			$mat_cod_gru=array();
			$mat_des_gru=array();

			$mat_est=array();
			$j=0;
			$n=0;
			
			while ($j<($obj_bd1->numregistros))
			{
				$registro1 = $obj_bd1->bd_extraer();
				if($registro1[0]!=""){
					if($registro1[0]!="0"){
						$mat_cod_gru[$n]=$registro1[0];
						switch ($mat_cod_gru[$n]) {
							case '0':
								$mat_des_gru[$n]='Ninguno';
								break;
							case '1':
								$mat_des_gru[$n]='Indígenas';
								break;
							case '2':
								$mat_des_gru[$n]='Rom (gitano)';
								break;
							case '3':
								$mat_des_gru[$n]='Negro, mulato, afrocolombiano o afrodescendiente';
								break;
							case '4':
								$mat_des_gru[$n]='Raizal del Archipiélago de San Andrés, Providencia y Santa Catalina';
								break;
							case '5':
								$mat_des_gru[$n]='Palenquero de San Basilio';
								break;
						}

						for($i=0;$i<=3;$i++){  //los 4 niveles de enseñanza
							$mat_est[$n][$i][0]=0;
							$mat_est[$n][$i][1]=0;
						}
						$n++;
					}
				}
				$j++;
			}
		}
		$obj_bd1 = new data ();
		for($j=0;$j<count($mat_cod_gru);$j++){
			$obj_bd1->bd_consultar("SELECT gru_etn, niv, gen, count(gru_etn) FROM m10t WHERE ((mat='1') and (can='')) GROUP BY gru_etn, niv, gen HAVING (gru_etn='".$mat_cod_gru[$j]."') order by CAST(gru_etn AS SIGNED), CAST(niv AS SIGNED)");
			if ($obj_bd1->numregistros>0)
			{
				$k=0;
				while ($k<($obj_bd1->numregistros)){
					$registro1 = $obj_bd1->bd_extraer();
					$gru_etn=$registro1[0];
					$niv=$registro1[1];
					$gen=$registro1[2];
					$can=$registro1[3];

					if($gen=="M"){
						$pos_gen=0;
					}else{
						$pos_gen=1;
					}

					if($niv<=0){
						$mat_est[$j][0][$pos_gen]+=$can;
					}else{
						if($niv<=5){
							$mat_est[$j][1][$pos_gen]+=$can;
						}else{
							if($niv<=9){
								$mat_est[$j][2][$pos_gen]+=$can;
							}else{
								$mat_est[$j][3][$pos_gen]+=$can;
							}
						}
					}

					$k++;
				}	
			}
		}

		$fondo=false;
		$tot=0;
		for($j=0;$j<count($mat_cod_gru);$j++){
			for($i=0;$i<=3;$i++){  //los 4 niveles de enseñanza
				if(($mat_est[$j][$i][0]!=0)||($mat_est[$j][$i][1]!=0)){
					$this->Cell(80,5,$mat_des_gru[$j],'LR',0,'L',$fondo);
					$this->Cell(60,5,$mat_niv_ens[$i],'LR',0,'L',$fondo);	
					$this->Cell(20,5,$mat_est[$j][$i][0],'LR',0,'R',$fondo);
					$this->Cell(0,5,$mat_est[$j][$i][1],'LR',1,'R',$fondo);
					$fondo=!$fondo;
				}
			}
		}
		$this->Cell(0,5,"",'T',1,'R',false);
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