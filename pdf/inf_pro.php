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
	    //Título

		$ano=$_SESSION['ano_lec'];
	    //Salto de línea
	    $this->Ln(15);
	    $this->SetFont('helvetica','BI',12);
    	$this->Cell(0,6,'TIEMPO DE SERVICIO',0,1,'C');
    	$this->Cell(0,6,"MAESTROS ".$ano,0,1,'C');
		$this->Ln(6);
		$this->SetFont('helvetica','',12);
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
	    /*$this->Cell(0,4,'Fecha de impresión: '.$fec." hora: ".$hor,"T",1,'R');
	    Número de páginaS
	    $this->Cell(0,3,'Página '.$this->PageNo().'/{nb}',0,1,'C');*/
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
		$obj_fun= new functions();
		@session_start();
		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd2 = new data();
		$obj_bd3 = new data();

		$obj_bd->bd_consultar("SELECT m02t.ced_pro, lug_exp, nom_pro, ape_pro, niv, ini_con, fin_con, esc, esp, dir, car, for_con, tip FROM (m02t INNER JOIN m20t ON m02t.ced_pro=m20t.ced_pro) where (m02t.pro='1') ORDER BY nom_pro, ape_pro");
		if ($obj_bd->numregistros>0)
		{
			$this->SetFont('helvetica','',10);
			$i=1;
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$ced_pro=$registro[0];
				$tip=$registro[12];

				$lug_exp=utf8_decode($registro[1]);					
				$nom_pro=utf8_decode($registro[2]);	
				$ape_pro=utf8_decode($registro[3]);	
				$niv=utf8_decode($registro[4]);

				$ini_con=$registro[5];
				$fin_con=$registro[6];
				$tie_ser=utf8_decode($obj_fun->tiempo_transcurrido($ini_con,$fin_con));
				if(substr($ini_con,-5)=="01-01"){
					if(substr($fin_con,-5)=="12-31"){
						$tie_ser="12 meses";
					}
				}
				$esc=$registro[7];
				$esp=utf8_decode($registro[8]);
				$dir=utf8_decode($registro[9]);
				$car=utf8_decode($registro[10]);
				$for_con=utf8_decode($registro[11]);

				$gru="";
				$obj_bd1->bd_consultar("SELECT * FROM m03t WHERE ced_pro='$ced_pro'");
				if ($obj_bd1->numregistros>0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$gru=$registro1['gru'];
				}
				if($this->GetY()>=240){
					$this->AddPage('P','Letter');
				}
				$this->SetLineWidth(1);
				$this->Line(0,$this->GetY(),$this->GetPageWidth(),$this->GetY());
				$this->SetLineWidth(0.2);
				$this->Ln(6);
				$this->SetFont('helvetica','B',12);
				$this->Cell(40,6,'Maestro (a):','T',0,'L');
				$this->SetFont('helvetica','BI',12);
				$this->Cell(0,6,$nom_pro." ".$ape_pro,'T',1,'L');
				$this->SetFont('helvetica','B',12);
				$this->Cell(40,6,'Cédula:',0,0,'L');
				$this->SetFont('helvetica','I',12);
				$this->Cell(40,6,$ced_pro,0,0,'L');
				$this->SetFont('helvetica','B',12);
				$this->Cell(30,6,'Expedida en:',0,0,'L');
				$this->SetFont('helvetica','I',12);
				$this->Cell(0,6,$lug_exp,0,1,'L');
				$this->SetFont('helvetica','B',12);
				if($this->GetY()>=248){
					$this->AddPage('P','Letter');
				}
				$this->Cell(0,6,'CONTRATO','TB',1,'C');
				$this->Cell(15,6,'Nivel:',0,0,'L');
				$this->SetFont('helvetica','I',12);
				$this->Cell(65,6,$niv,0,0,'L');
				$this->SetFont('helvetica','B',12);
				$this->Cell(15,6,'Forma:',0,0,'L');
				$this->SetFont('helvetica','I',12);
				$this->Cell(0,6,$for_con,0,1,'L');
				$this->SetFont('helvetica','B',12);
				$this->Cell(15,6,'Inicio:','B',0,'L');
				$this->SetFont('helvetica','I',12);
				$this->Cell(25,6,date('d-m-Y',strtotime($ini_con)),'B',0,'L');
				$this->SetFont('helvetica','B',12);
				$this->Cell(15,6,'Hasta:','B',0,'L');
				$this->SetFont('helvetica','I',12);
				$this->Cell(25,6,date('d-m-Y',strtotime($fin_con)),'B',0,'L');
				$this->SetFont('helvetica','B',12);
				$this->Cell(40,6,'Tiempo de servicio:','B',0,'L');
				$this->SetFont('helvetica','I',12);
				$this->Cell(0,6,$tie_ser,'B',1,'L');
				$this->Ln(5);
				$this->SetFont('helvetica','B',12);
				$this->Cell(30,6,'Escalafón:',0,0,'L');
				$this->SetFont('helvetica','I',12);
				$this->Cell(10,6,$esc,0,0,'L');
				$this->SetFont('helvetica','B',12);
				$this->Cell(30,6,'Especialidad:',0,0,'L');
				$this->SetFont('helvetica','I',12);
				$this->Cell(0,6,$esp,0,1,'L');
				$this->SetFont('helvetica','B',12);
				$this->Cell(30,6,'Dirección:',0,0,'L');
				$this->SetFont('helvetica','I',12);
				$this->Cell(0,6,$dir,0,1,'L');
				$this->SetFont('helvetica','B',12);
				$this->Cell(30,6,'Cargo:',0,0,'L');
				$this->SetFont('helvetica','I',12);
				$this->Cell(90,6,$car,0,0,'L');
				if($gru!=""){
					$this->SetFont('helvetica','B',12);
					$this->Cell(45,6,'Director(a) de Curso:',0,0,'L');
					$this->SetFont('helvetica','I',12);
					$this->Cell(0,6,$gru,0,1,'L');
				}else{
					$this->Ln(6);
				}			

				if($this->GetY()>=253){
					$this->AddPage('P','Letter');
				}
				$obj_bd2->bd_consultar("SELECT cod_asi, gru FROM v01t WHERE (ced_pro='$ced_pro') and (est='1') ORDER BY CAST(cod_asi AS SIGNED), CAST(gru AS SIGNED)");
				if ($obj_bd2->numregistros>0)
			   {	$this->SetFont('helvetica','B',12);
					$this->Cell(10,6,'N°',1,0,'C');
					$this->Cell(20,6,'GRUPO',1,0,'C');
					$this->Cell(120,6,'ASIGNATURA',1,0,'C');
					$this->Cell(0,6,'IH',1,1,'C');
					$this->SetFont('helvetica','',12);
					$j=1;
					$aux_asi="";
					$tot=0;
					$aux_sem="";
					while ($j<=($obj_bd2->numregistros))
					{
						$registro2 = $obj_bd2->bd_extraer();
						$cod_asi=$registro2['cod_asi'];
						$gru=$registro2['gru'];
						$mat_gru=explode("-",$gru);
						$niv=$mat_gru[0];

						if($aux_asi!=$cod_asi){
							$aux_asi=$cod_asi;
							$aux_niv="";
							$obj_bd3->bd_consultar("SELECT cod, des, n_4, n_3, n_2, n_1, n0, n1, n2, n3, n4, n5, n6, n7, n8, n9, n10, n11, agr_niv FROM m05t WHERE (cod='$cod_asi')");
							if ($obj_bd3->numregistros>0)
							{
								$registro3 = $obj_bd3->bd_extraer();
							}
						}
						$des_asi=utf8_decode($registro3['des']);
						switch ($niv){
							case 'C':
								$niv='_4';
								break;
							case 'P':
								$niv='_3';
								break;
							case 'PJ':
								$niv='_2';
								break;
							case 'J':
								$niv='_1';
								break;
							case 'T':
								$niv='0';
								break;
						}
						$ih=$registro3['n'.$niv];
						$agr_niv=$registro3['agr_niv'];
						$this->Cell(10,6,$j,1,0,'R');
						$this->Cell(20,6,$gru,1,0,'C');
						$this->Cell(120,6,$des_asi,1,0,'L');
						$this->Cell(0,6,$ih,1,1,'C');
						if($agr_niv==""){
							$tot+=$ih;
						}else{
							if($aux_niv!=$niv){
								if(substr($des_asi,0,3)!="Sem"){
									$tot+=$ih;
									$aux_niv=$niv;
								}else{
									if($aux_sem==""){
										$tot+=$ih;
										$aux_sem=1;
									}
								}
							}
						}
						$j++;
					}
					$this->SetFont('helvetica','B',12);
					$this->Cell(150,6,'TOTAL',1,0,'C');
					$this->Cell(0,6,$tot." Horas",1,1,'C');
					
				}
				$this->Ln(6);
				$i+=1;
				$l+=1;				
			}
		}
		

		$ano_lec=$_SESSION['ano_lec'];
		$fec_ini = date("Y-m-d",strtotime($ano_lec."-01-01"));
		$fec_fin = date("Y-m-d",strtotime($ano_lec."-12-31"));
		$obj_bd->bd_consultar("SELECT m02t_eli.ced_pro, lug_exp, nom_pro, ape_pro, niv, ini_con, fin_con, esc, esp, dir, car, for_con, tip FROM (m02t_eli INNER JOIN m20t ON m02t_eli.ced_pro=m20t.ced_pro) WHERE (ini_con>='".$fec_ini."') and (fin_con<='".$fec_fin."') and (m02t_eli.pro='1') ORDER BY nom_pro, ape_pro");
		if ($obj_bd->numregistros>0)
		{
			$this->SetFont('helvetica','',10);
			$i=1;
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$ced_pro=$registro[0];
				$tip=$registro[12];

				$lug_exp=utf8_decode($registro[1]);					
				$nom_pro=utf8_decode($registro[2]);	
				$ape_pro=utf8_decode($registro[3]);	
				$niv=utf8_decode($registro[4]);

				$ini_con=$registro[5];
				$fin_con=$registro[6];
				$tie_ser=utf8_decode($obj_fun->tiempo_transcurrido($ini_con,$fin_con));
				if(substr($ini_con,-5)=="01-01"){
					if(substr($fin_con,-5)=="12-31"){
						$tie_ser="12 meses";
					}
				}
				
				$esc=$registro[7];
				$esp=utf8_decode($registro[8]);
				$dir=utf8_decode($registro[9]);
				$car=utf8_decode($registro[10]);
				$for_con=utf8_decode($registro[11]);

				$gru="";
				
				$obj_bd1->bd_consultar("SELECT * FROM m03t WHERE ced_pro='$ced_pro'");
				if ($obj_bd1->numregistros>0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$gru=$registro1['gru'];
				}
				if($this->GetY()>=240){
					$this->AddPage('P','Letter');
				}
				$this->SetLineWidth(1);
				$this->Line(0,$this->GetY(),$this->GetPageWidth(),$this->GetY());
				$this->SetLineWidth(0.2);
				$this->Ln(6);
				$this->SetFont('helvetica','B',12);
				$this->Cell(40,6,'Maestro (a):','T',0,'L');
				$this->SetFont('helvetica','BI',12);
				$this->Cell(0,6,$nom_pro." ".$ape_pro,'T',1,'L');
				$this->SetFont('helvetica','B',12);
				$this->Cell(40,6,'Cédula:',0,0,'L');
				$this->SetFont('helvetica','I',12);
				$this->Cell(40,6,$ced_pro,0,0,'L');
				$this->SetFont('helvetica','B',12);
				$this->Cell(30,6,'Expedida en:',0,0,'L');
				$this->SetFont('helvetica','I',12);
				$this->Cell(0,6,$lug_exp,0,1,'L');
				$this->SetFont('helvetica','B',12);
				if($this->GetY()>=248){
					$this->AddPage('P','Letter');
				}
				$this->Cell(0,6,'CONTRATO','TB',1,'C');
				$this->Cell(15,6,'Nivel:',0,0,'L');
				$this->SetFont('helvetica','I',12);
				$this->Cell(65,6,$niv,0,0,'L');
				$this->SetFont('helvetica','B',12);
				$this->Cell(15,6,'Forma:',0,0,'L');
				$this->SetFont('helvetica','I',12);
				$this->Cell(0,6,$for_con,0,1,'L');
				$this->SetFont('helvetica','B',12);
				$this->Cell(15,6,'Inicio:','B',0,'L');
				$this->SetFont('helvetica','I',12);
				$this->Cell(25,6,date('d-m-Y',strtotime($ini_con)),'B',0,'L');
				$this->SetFont('helvetica','B',12);
				$this->Cell(15,6,'Hasta:','B',0,'L');
				$this->SetFont('helvetica','I',12);
				$this->Cell(25,6,date('d-m-Y',strtotime($fin_con)),'B',0,'L');
				$this->SetFont('helvetica','B',12);
				$this->Cell(40,6,'Tiempo de servicio:','B',0,'L');
				$this->SetFont('helvetica','I',12);
				$this->Cell(0,6,$tie_ser,'B',1,'L');
				$this->Ln(5);
				$this->SetFont('helvetica','B',12);
				$this->Cell(30,6,'Escalafón:',0,0,'L');
				$this->SetFont('helvetica','I',12);
				$this->Cell(10,6,$esc,0,0,'L');
				$this->SetFont('helvetica','B',12);
				$this->Cell(30,6,'Especialidad:',0,0,'L');
				$this->SetFont('helvetica','I',12);
				$this->Cell(0,6,$esp,0,1,'L');
				$this->SetFont('helvetica','B',12);
				$this->Cell(30,6,'Dirección:',0,0,'L');
				$this->SetFont('helvetica','I',12);
				$this->Cell(0,6,$dir,0,1,'L');
				$this->SetFont('helvetica','B',12);
				$this->Cell(30,6,'Cargo:',0,0,'L');
				$this->SetFont('helvetica','I',12);
				$this->Cell(90,6,$car,0,0,'L');
				if($gru!=""){
					$this->SetFont('helvetica','B',12);
					$this->Cell(45,6,'Director(a) de Curso:',0,0,'L');
					$this->SetFont('helvetica','I',12);
					$this->Cell(0,6,$gru,0,1,'L');
				}else{
					$this->Ln(6);
				}			

				if($this->GetY()>=253){
					$this->AddPage('P','Letter');
				}

				$obj_bd2->bd_consultar("SELECT cod_asi, gru, est FROM v01t WHERE (ced_pro='$ced_pro') ORDER BY CAST(cod_asi AS SIGNED), CAST(gru AS SIGNED)");
				if ($obj_bd2->numregistros>0)
			   {	$this->SetFont('helvetica','B',12);
					$this->Cell(10,6,'N°',1,0,'C');
					$this->Cell(20,6,'GRUPO',1,0,'C');
					$this->Cell(120,6,'ASIGNATURA',1,0,'C');
					$this->Cell(0,6,'IH',1,1,'C');
					$this->SetFont('helvetica','',12);
					$j=1;
					$aux_asi="";
					$tot=0;
					$aux_sem="";
					while ($j<=($obj_bd2->numregistros))
					{
						$registro2 = $obj_bd2->bd_extraer();
						$cod_asi=$registro2['cod_asi'];
						$gru=$registro2['gru'];
						$mat_gru=explode("-",$gru);
						$niv=$mat_gru[0];

						$agregar=1;
						if($registro2['est']=='0'){
							$agregar=0;
							$i_per=1;
							while(($i_per<=4)&&($agregar==0)){
								$obj_bd3->bd_consultar("SELECT gru FROM v06t_".$i_per." WHERE (ced_pro='$ced_pro') and (cod_asi='$cod_asi') and (gru='$gru') limit 1");
								if ($obj_bd3->numregistros>0)
								{
									$agregar=1;
								}
								$i_per++;
							}
						}
						if($agregar==1){
							if($aux_asi!=$cod_asi){
								$aux_asi=$cod_asi;
								$aux_niv="";
								
								$obj_bd3->bd_consultar("SELECT cod, des, n_4, n_3, n_2, n_1, n0, n1, n2, n3, n4, n5, n6, n7, n8, n9, n10, n11, agr_niv FROM m05t WHERE (cod='$cod_asi')");
								if ($obj_bd3->numregistros>0)
								{
									$registro3 = $obj_bd3->bd_extraer();
								}
							}
							$des_asi=utf8_decode($registro3['des']);
							switch ($niv){
								case 'C':
									$niv='_4';
									break;
								case 'P':
									$niv='_3';
									break;
								case 'PJ':
									$niv='_2';
									break;
								case 'J':
									$niv='_1';
									break;
								case 'T':
									$niv='0';
									break;
							}
							$ih=$registro3['n'.$niv];
							$agr_niv=$registro3['agr_niv'];
							$this->Cell(10,6,$j,1,0,'R');
							$this->Cell(20,6,$gru,1,0,'C');
							$this->Cell(120,6,$des_asi,1,0,'L');
							$this->Cell(0,6,$ih,1,1,'C');
							if($agr_niv==""){
								$tot+=$ih;
							}else{
								if($aux_niv!=$niv){
									if(substr($des_asi,0,3)!="Sem"){
										$tot+=$ih;
										$aux_niv=$niv;
									}else{
										if($aux_sem==""){
											$tot+=$ih;
											$aux_sem=1;
										}
									}
								}
							}
						}
						$j++;
					}
					$this->SetFont('helvetica','B',12);
					$this->Cell(150,6,'TOTAL',1,0,'C');
					$this->Cell(0,6,$tot." Horas",1,1,'C');
					
				}
				$this->Ln(6);
				$i+=1;
				$l+=1;				
			}	
		}
		$this->Ln(20);
		$this->SetFont('helvetica','B',12);
		$this->Cell(50,6,$_SESSION['nom_rec'],'T',1,'L');
		$this->Cell(0,6,'CC. 42.003.444',0,1,'L');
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
	$pdf->SetMargins(30,20,10);
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable();
	$pdf->Output();
}
?>