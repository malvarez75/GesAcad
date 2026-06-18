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
		$this->Cell(0,5,'INFORME CENSAL DANE MAESTROS '.$ano,0,1,'C');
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
		$this->MultiCell(0,5,'Relacione el número total de personas ocupadas en la sede educativa de acuerdo con la actividad principal que realizan (labor donde tiene el mayor número de horas):',1,'L',true);		
		$this->Cell(140,5,'Tipo Personal',1,0,'C',true);
		$this->Cell(20,5,'Hombres',1,0,'C',true);	
		$this->Cell(0,5,'Mujeres',1,1,'C',true);	
		$this->SetFont('helvetica','',10);
		$this->SetFillColor(176,238,184);

		$obj_bd = new data ();
		$obj_bd1 = new data ();
		$obj_bd2 = new data ();
		$obj_bd3 = new data ();
		$obj_bd4 = new data ();

		$mat_tit=array();
		$mat_hom=array();
		$mat_muj=array();

		$obj_bd1->bd_consultar("SELECT tip_per, gen, COUNT(gen) FROM (m20t INNER JOIN m02t ON m20t.ced_pro=m02t.ced_pro) GROUP BY tip_per, gen");
		if ($obj_bd1->numregistros>0)
		{
			$j=1;
			$mat_tit[0]="Docentes de aula";
			$mat_tit[1]="Directivo docente (rector(a) y coordinadores académicos, disciplinarios, etc.)";
			$mat_tit[2]="Personal de apoyo en aula (No docente)";
			$mat_tit[3]="Docentes líderes de apoyo (apoyo para la formación integral de los estudiantes)";
			$mat_tit[4]="Docentes con labores administrativas (Sin asignación o carga académica)";
			
			for($i=0;$i<=4;$i++){
				$mat_hom[$i]=0;
				$mat_muj[$i]=0;
			}
			while ($j<=($obj_bd1->numregistros))
			{
				$registro1 = $obj_bd1->bd_extraer();
				$tip_per=$registro1[0];
				$gen=$registro1[1];
				$num_per=$registro1[2];

				if($gen=='M'){
					$mat_hom[$tip_per]+=$num_per;
				}else{
					$mat_muj[$tip_per]+=$num_per;
				}		
				
				$j++;
			}
			
		}
		
		$obj_bd1->bd_consultar("SELECT gen, COUNT(gen) FROM (m09t) GROUP BY gen");
		if ($obj_bd1->numregistros>0)
		{
			$j=1;
			$mat_tit[5]="Administrativos (vigilantes, personal de aseo, secretarios, contadores, etc)";
			
			$mat_hom[5]=0;
			$mat_muj[5]=0;
			
			while ($j<=($obj_bd1->numregistros))
			{
				$registro1 = $obj_bd1->bd_extraer();
				$gen=$registro1[0];
				$num_per=$registro1[1];

				if($gen=='M'){
					$mat_hom[5]+=$num_per;
				}else{
					$mat_muj[5]+=$num_per;
				}		
				
				$j++;
			}
			
		}
		$fondo=false;
		for($k=0;$k<count($mat_tit);$k++){
			if(($mat_hom[$k]!=0)||($mat_muj[$k]!=0)){
				$this->Cell(140,5,$mat_tit[$k],'LR',0,'L',$fondo);
				$this->Cell(20,5,$mat_hom[$k],'LR',0,'R',$fondo);	
				$this->Cell(0,5,$mat_muj[$k],'LR',1,'R',$fondo);
				$fondo=!$fondo;
			}		
		}
		$this->Cell(0,5,"",'T',1,'R',false);
		$this->Ln(5);

		$this->SetFillColor(234,234,234);
		$this->SetFont('helvetica','B',10);
		$this->MultiCell(0,5,'Relacione la cantidad de docentes que laboran en la sede educativa según el estatuto docente al que pertenecen y el tipo de vinculación laboral:',1,'L',true);		
		$this->Cell(140,5,'Vinculación Docente',1,0,'C',true);
		$this->Cell(20,5,'Hombres',1,0,'C',true);	
		$this->Cell(0,5,'Mujeres',1,1,'C',true);	
		$this->SetFont('helvetica','',10);
		$this->SetFillColor(176,238,184);
		
		$obj_bd1->bd_consultar("SELECT esc, gen, COUNT(gen) FROM (m20t INNER JOIN m02t ON m20t.ced_pro=m02t.ced_pro) GROUP BY esc, gen ORDER BY esc");
		if ($obj_bd1->numregistros>0)
		{
			
			$mat_tit=array();
			$mat_hom=array();
			$mat_muj=array();
			$mat_tit[0]="Docentes por contrato, con grado en el escalafón";
			$mat_tit[1]="Docentes por contrato, sin grado en el escalafón";
			
			for($i=0;$i<=1;$i++){
				$mat_hom[$i]=0;
				$mat_muj[$i]=0;
			}
			$j=1;
			while ($j<=($obj_bd1->numregistros))
			{
				$registro1 = $obj_bd1->bd_extraer();
				$esc=$registro1[0];
				$gen=$registro1[1];
				$num_per=$registro1[2];

				if($esc!=''){
					if($gen=='M'){
						$mat_hom[0]+=$num_per;
					}else{
						$mat_muj[0]+=$num_per;
					}
				}else{
					if($gen=='M'){
						$mat_hom[1]+=$num_per;
					}else{
						$mat_muj[1]+=$num_per;
					}
				}
				$j++;
			}
			
		}
		$fondo=false;
		for($k=0;$k<count($mat_tit);$k++){
			if(($mat_hom[$k]!=0)||($mat_muj[$k]!=0)){
				$this->Cell(140,5,$mat_tit[$k],'LR',0,'L',$fondo);
				$this->Cell(20,5,$mat_hom[$k],'LR',0,'R',$fondo);	
				$this->Cell(0,5,$mat_muj[$k],'LR',1,'R',$fondo);
				$fondo=!$fondo;
			}		
		}
		$this->Cell(0,5,"",'T',1,'R',false);
		$this->Ln(5);
		$this->SetFillColor(234,234,234);
		$this->SetFont('helvetica','B',10);
		$this->MultiCell(0,5,'Registre el grado en el escalafón y estatuto docente según Decreto Ley 2277 de 1979, el Decreto 1278 de 2002 (actualizado en Decreto 316 del 2018) y Decreto 804 de 1995, de las personas ocupadas como directivo docente, docente de aula, docente líder de apoyo y docente con labores administrativas.:',1,'L',true);		
		$this->Cell(70,5,'Decreto',1,0,'C',true);
		$this->Cell(70,5,'Grado Escalafón',1,0,'C',true);
		$this->Cell(20,5,'Hombres',1,0,'C',true);	
		$this->Cell(0,5,'Mujeres',1,1,'C',true);	
		$this->SetFont('helvetica','',10);
		$this->SetFillColor(176,238,184);
		$obj_bd1->bd_consultar("SELECT dec_esc, esc, if(gen='M',COUNT(gen),'0') as can_hom, if(gen='F',COUNT(gen),'0') as can_muj FROM (m20t INNER JOIN m02t ON m20t.ced_pro=m02t.ced_pro) WHERE esc!='' GROUP BY dec_esc, esc, gen ORDER BY dec_esc, CAST(esc AS SIGNED), gen DESC");
		if ($obj_bd1->numregistros>0)
		{
			$mat_tit=array();
			$mat_hom=array();
			$mat_muj=array();

			$mat_tit[0]="No aplica";
			$mat_tit[1]="Decreto Ley 2277 de 1979";
			$mat_tit[2]="Decreto 1278 de 2002";
			$mat_tit[3]="Decreto 804 de 1995";
			
			
			
			$ult_esc=array();
			$fondo=false;
			$tot_hom=0;
			$tot_muj=0;
			$j=0;
			while ($j<($obj_bd1->numregistros))
			{
				$registro1 = $obj_bd1->bd_extraer();
				$dec_esc=$registro1[0];
				$esc=$registro1[1];
				$num_hom=$registro1[2];
				$num_muj=$registro1[3];

				$nue_esc = $dec_esc."-".$esc;

				if($ult_esc!=$nue_esc){
					$ult_esc = $dec_esc."-".$esc;
					if($j!=0){
						$this->Cell(20,5,$tot_hom,'LR',0,'R',$fondo);	
						$this->Cell(0,5,$tot_muj,'LR',1,'R',$fondo);
						$tot_hom=0;
						$tot_muj=0;
						$fondo=!$fondo;
					}
					$this->Cell(70,5,$mat_tit[$dec_esc],'LR',0,'L',$fondo);
					$this->Cell(70,5,$esc,'LR',0,'L',$fondo);
				}
				$tot_hom+=$num_hom;
				$tot_muj+=$num_muj;
				$j++;
			}
			$this->Cell(20,5,$tot_hom,'LR',0,'R',$fondo);	
			$this->Cell(0,5,$tot_muj,'LR',1,'R',$fondo);
		}
		$this->Cell(0,5,"",'T',1,'R',false);
		$this->Ln(5);

		$this->SetFillColor(234,234,234);
		$this->SetFont('helvetica','B',10);
		$this->MultiCell(0,5,'Relacione los docentes según el máximo nivel educativo alcanzado y el nivel de enseñanza en el que tiene la mayor asignación académica:',1,'L',true);		
		$this->Cell(80,5,'Nivel Educativo Docente',1,0,'C',true);
		$this->Cell(30,5,'Nivel de Enseñanza',1,0,'C',true);
		$this->Cell(30,5,'Rango de Edad',1,0,'C',true);
		$this->Cell(20,5,'Hombres',1,0,'C',true);	
		$this->Cell(0,5,'Mujeres',1,1,'C',true);	
		$this->SetFont('helvetica','',10);
		$this->SetFillColor(176,238,184);

		$obj_bd1->bd_consultar("SELECT niv_max_esc FROM m20t WHERE niv_max_esc!='' GROUP BY niv_max_esc ORDER BY niv_max_esc");
		if ($obj_bd1->numregistros>0)
		{
			$mat_niv_ens=array();
			$mat_niv_ens[0]="Preescolar";
			$mat_niv_ens[1]="Básica Primaria";
			$mat_niv_ens[2]="Básica Secundaria";
			$mat_niv_ens[3]="Media";

			$mat_edad=array();
			$mat_edad[0]="Menor a 20 años";
			$mat_edad[1]="Entre 20 y 25 años";
			$mat_edad[2]="Entre 26 y 30 años";
			$mat_edad[3]="Entre 31 y 35 años";
			$mat_edad[4]="Entre 36 y 40 años";
			$mat_edad[5]="Mayor a 40 años";

			$mat_niv=array();
			$mat_ens=array();
			$j=0;
			while ($j<($obj_bd1->numregistros))
			{
				$registro1 = $obj_bd1->bd_extraer();
				$mat_niv[$j]=$registro1[0];
				for($i=0;$i<=3;$i++){  //los 4 niveles de enseñanza
					for($k=0;$k<=5;$k++){  //los 5 rangos de edad
						for($s=0;$s<=1;$s++){  // los dos géneros
							$mat_ens[$j][$i][$k][$s]=0;
						}
					}
				}
				$j++;
			}
		}
		$fec_com=$_SESSION['ano_lec']."-12-31"; //count($mat_niv)

		for($j=0;$j<count($mat_niv);$j++){
			$obj_bd1->bd_consultar("SELECT m02t.ced_pro, gen, ".$_SESSION['ano_lec']."-YEAR(fec_nac) + IF(DATE_FORMAT('".$fec_com."','%m-%d') > DATE_FORMAT(fec_nac,'%m-%d'), 0 , -1 )  AS EDAD_ACTUAL FROM (m02t INNER JOIN m20t ON m02t.ced_pro=m20t.ced_pro) WHERE (niv_max_esc='".$mat_niv[$j]."') ORDER BY m02t.ced_pro, gen desc, EDAD_ACTUAL");
			if ($obj_bd1->numregistros>0)
			{
				$k=0;
				while ($k<($obj_bd1->numregistros))
				{
					$registro1 = $obj_bd1->bd_extraer();
					$ced_pro=$registro1[0];
					$gen=$registro1[1];
					$EDAD_ACTUAL=$registro1[2];

					$obj_bd2->bd_consultar("SELECT v01t.gru, cod_asi, niv FROM (v01t inner join m03t on v01t.gru=m03t.gru) WHERE (v01t.ced_pro='$ced_pro') order by niv");
					if ($obj_bd2->numregistros>0)
					{
						$l=0;
						$hor_niv=array();
						for($i=0;$i<=3;$i++){ 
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
						for($i=1;$i<=3;$i++){
							if($hor_niv[$i]>$NumeroMayor){
								$NumeroMayor=$hor_niv[$i];
								$pos_niv=$i;
							}
						}

						if($EDAD_ACTUAL<20){
							$pos_edad=0;
						}else{
							if($EDAD_ACTUAL<=25){
								$pos_edad=1;
							}else{
								if($EDAD_ACTUAL<=30){
									$pos_edad=2;
								}else{
									if($EDAD_ACTUAL<=35){
										$pos_edad=3;
									}else{
										if($EDAD_ACTUAL<=40){
											$pos_edad=4;
										}else{
											$pos_edad=5;
										}
									}
								}
							}
						}
						if($gen=="M"){
							$pos_gen=0;
						}else{
							$pos_gen=1;
						}
						$mat_ens[$j][$pos_niv][$pos_edad][$pos_gen]++;
					}
					$k++;
				}
			}

		}

		$fondo=false;
		for($j=0;$j<count($mat_niv);$j++){
			for($i=0;$i<=3;$i++){  //los 4 niveles de enseñanza
				for($k=0;$k<=5;$k++){  //los 5 rangos de edad
					if(($mat_ens[$j][$i][$k][0]!=0)||($mat_ens[$j][$i][$k][1]!=0)){
						$this->Cell(80,5,utf8_decode($mat_niv[$j]),'LR',0,'L',$fondo);
						$this->Cell(30,5,$mat_niv_ens[$i],'LR',0,'L',$fondo);
						$this->Cell(30,5,$mat_edad[$k],'LR',0,'L',$fondo);
						$this->Cell(20,5,$mat_ens[$j][$i][$k][0],'LR',0,'R',$fondo);
						$this->Cell(0,5,$mat_ens[$j][$i][$k][1],'LR',1,'R',$fondo);
						$fondo=!$fondo;
					}
				}
			}	
		}
		$this->Cell(0,5,"",'T',1,'R',false);
		$this->Ln(5);
		
		$this->SetFillColor(234,234,234);
		$this->SetFont('helvetica','B',10);
		$this->MultiCell(0,5,'En la siguiente matriz relacione los docentes con asignación o carga académica, según el carácter (académico, técnico o normalista), donde tienen la mayor asignación académica.:',1,'L',true);		
		$this->Cell(30,5,'Caracter',1,0,'C',true);
		$this->Cell(80,5,'Especialidad',1,0,'C',true);
		$this->Cell(30,5,'Nivel de Enseñanza',1,0,'C',true);
		$this->Cell(20,5,'Hombres',1,0,'C',true);	
		$this->Cell(0,5,'Mujeres',1,1,'C',true);	
		$this->SetFont('helvetica','',10);
		$this->SetFillColor(176,238,184);

		$obj_bd1->bd_consultar("SELECT cod, des FROM m04t ORDER BY des");
		if ($obj_bd1->numregistros>0)
		{
			$mat_niv_ens=array();
			$mat_niv_ens[0]="Preescolar";
			$mat_niv_ens[1]="Básica Primaria";
			$mat_niv_ens[2]="Básica Secundaria";
			$mat_niv_ens[3]="Media";

			$mat_cod_are=array();
			$mat_des_are=array();

			$mat_ens=array();
			$j=0;
			while ($j<($obj_bd1->numregistros))
			{
				$registro1 = $obj_bd1->bd_extraer();
				$mat_cod_are[$j]=$registro1[0];
				$mat_des_are[$j]=$registro1[1];
				for($i=0;$i<=3;$i++){  //los 4 niveles de enseñanza
					for($s=0;$s<=1;$s++){  // los dos géneros
						$mat_ens[$j][$i][$s]=0;
					}
				}
				$j++;
			}
		}

		
		$obj_bd1->bd_consultar("SELECT m02t.ced_pro, gen FROM m02t ORDER BY m02t.ced_pro");
		if ($obj_bd1->numregistros>0)
		{
			$k=0;
			while ($k<($obj_bd1->numregistros))
			{
				$registro1 = $obj_bd1->bd_extraer();
				$ced_pro=$registro1[0];
				$gen=$registro1[1];

				for($j=0;$j<count($mat_cod_are);$j++){
					$obj_bd2->bd_consultar("SELECT v01t.gru, cod_asi, cod_are, niv FROM ((v01t INNER JOIN m05t ON v01t.cod_asi=m05t.cod) inner join m03t on v01t.gru=m03t.gru) WHERE (v01t.ced_pro='$ced_pro') and (cod_are='".$mat_cod_are[$j]."') order by niv");
					if ($obj_bd2->numregistros>0)
					{
						$l=0;
						$hor_niv=array();
						for($i=0;$i<=3;$i++){ 
							$hor_niv[$i]=0;
						}
						while ($l<($obj_bd2->numregistros))
						{
							$registro2 = $obj_bd2->bd_extraer();
							$cod_asi=$registro2[1];
							$niv=$registro2[3];
							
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
						for($i=1;$i<=3;$i++){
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
				}
				$k++;
			}
		}
	

		$fondo=false;
		for($j=0;$j<count($mat_cod_are);$j++){
			for($i=0;$i<=3;$i++){  //los 4 niveles de enseñanza
				if(($mat_ens[$j][$i][0]!=0)||($mat_ens[$j][$i][1]!=0)){
					$this->Cell(30,5,"Académico",'LR',0,'L',$fondo);
					$this->Cell(80,5,utf8_decode($mat_des_are[$j]),'LR',0,'L',$fondo);
					$this->Cell(30,5,$mat_niv_ens[$i],'LR',0,'L',$fondo);
					$this->Cell(20,5,$mat_ens[$j][$i][0],'LR',0,'R',$fondo);
					$this->Cell(0,5,$mat_ens[$j][$i][1],'LR',1,'R',$fondo);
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
	if (strpos(@ini_get('disable_functions'), 'set_time_limit') === false) {
		@set_time_limit(3600);
	}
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