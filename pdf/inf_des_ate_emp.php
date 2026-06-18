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
	var $dependencia;
	var $profesional;
	//Cabecera de página
	function Header()
	{

	    //Logo
	    @session_start();
	    $obj_sou= new sources();
	    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',20,15,20);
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
	    $this->Cell(20,5,$reg_sgc,'LR',0,'C');
	    //Salto de línea
	    
		$ano=$_SESSION['ano_lec'];
		$this->Cell(0,5,'INFORME DE ATENCIÓN A EMPLEADOS '.$ano,'BR',1,'R');
		$this->Ln(5);
		$this->SetFillColor(234,234,234);	
		$this->SetFont('helvetica','B',10);
		$this->Cell(35,5,$this->dependencia,1,0,'L');
		$this->Cell(30,5,'PROFESIONAL',1,0,'L',TRUE);	
		$this->Cell(0,5,$this->profesional,1,1,'L');
		$this->Ln();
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
	function FancyTable()
	{
	    //Colores, ancho de línea y fuente en negrita
	    $obj_fun = new functions();

		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$tip=$_SESSION['tip'];
		$ced_pro=$_SESSION['ced_pro'];
		
		$var_cp=explode(";",$_REQUEST['cp']);
		$fec_ini=$var_cp[0];
		$fec_fin=$var_cp[1];

		$obj_bd = new data ();
		$obj_bd1 = new data ();

		$obj_bd->bd_consultar("SELECT * from v59t where (ced_pro='$ced_pro') and ((fec_ate>='".$fec_ini."') and (fec_ate<='".$fec_fin."')) order by fec_ate, nom_emp");				
		if ($obj_bd->numregistros>0)
		{
			$i=1;
			$tot_ate=0;
			$tot_sin_reg=0;
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$id_rem=$registro[0];
				$fec_rem=$registro['fec_ate'];
				$ced_emp=$registro['ced_emp'];
				$nom_emp=utf8_decode($registro['nom_emp']);
				$fec_ate=$registro['fec_ate'];
				$hor_ini=$registro['hor_ini'];
				$hor_fin=$registro['hor_fin'];
				$sol=$registro['sol'];
				$mot=utf8_decode($registro['mot']);
				$obs=utf8_decode($registro['obs']);
				$tie_com=$registro['tie_com'];
				$com=utf8_decode($registro['com']);
				$fec_cum_com=$registro['fec_cum_com'];

				$this->SetFillColor(158,158,158);
				$this->SetFont('helvetica','B',10);

				$this->Rect($this->Getx()+151,$this->Gety(),25,30);
				if(file_exists('../img/fotos_'.$_SESSION['ie'].'/'.$ced_emp.'.JPG')){
					$this->Image('../img/fotos_'.$_SESSION['ie'].'/'.$ced_emp.'.JPG',$this->Getx()+151,$this->Gety(),25,30);
				}else{
					$this->Image('../img/sin_foto.jpg',$this->Getx()+151,$this->Gety(),25,30);
				}
				$this->SetFont('helvetica','B',10);				
				$this->Cell(20,10,'CEDULA',1,0,'C',true);	
				$this->Cell(131,10,'EMPLEADO',1,1,'C',true);
				$this->SetFont('helvetica','',10);
				$x=$this->Getx();	
				
				$this->Setx($x);	

				$this->Cell(20,5,$ced_emp,1,0,'C');	
				$this->Cell(131,5,$nom_emp,1,1,'L');

				$this->SetFont('helvetica','B',10);
				$this->SetFillColor(234,234,234);
				$this->Cell(81,5,'',1,0,'C',true);
				$this->Cell(70,5,'ATENCIÓN',1,1,'C',true);

				$this->SetFont('helvetica','B',10);
				$this->Cell(81,5,'SOLICITADO POR',1,0,'C',true);	
				$this->Cell(25,5,'FECHA',1,0,'L',true);
				$this->Cell(25,5,'INICIO',1,0,'L',true);
				$this->Cell(20,5,'FIN',1,1,'L',true);	
				
				$this->SetFont('helvetica','',10);

				switch ($sol) {
					case '1':
						$this->Cell(81,5,'Profesional Tratante',1,0,'L');
						break;
					case '2':
						$this->Cell(81,5,'Coordinador de Área',1,0,'L');
						break;
					case '3':
						$this->Cell(81,5,'Coordinador de Sección',1,0,'L');
						break;
					case '4':
						$this->Cell(81,5,'Jefe Inmediato',1,0,'L');
						break;
					case '5':
						$this->Cell(81,5,'Compañero(a) / Amigo(a)',1,0,'L');
						break;
				}
				$this->Cell(25,5,$fec_ate,1,0,'L');
				$this->Cell(25,5,$hor_ini,1,0,'L');
				$this->Cell(20,5,$hor_fin,1,1,'L');	
				

				$this->SetFont('helvetica','B',10);
				$this->Cell(0,5,'Motivo',1,1,'C',true);			
				$this->SetFont('helvetica','',10);
				$this->MultiCell(0,5,$mot,1,'J');
				
				$this->SetFont('helvetica','B',10);
				$this->Cell(0,5,'Situación Acompañada',1,1,'L',true);
				$this->SetFont('helvetica','',10);
				$sit_aco="";
				$sql="Select * from v60t where (id_rem='$id_rem')";
				$obj_bd1->bd_consultar($sql);
				if ($obj_bd1->numregistros>0)
				{
					$j=1;
					while ($j<=($obj_bd1->numregistros))
					{
						$registro1 = $obj_bd1->bd_extraer();
						$cla = utf8_decode($registro1['cla']);
						
						$sit_aco.=$cla.". ";
						$j++;
					}
				}
				$this->MultiCell(0,5,$sit_aco,1,'J');
				$this->SetFont('helvetica','B',10);
				$this->Cell(0,5,'Observaciones/Seguimiento',1,1,'L',true);
				$this->SetFont('helvetica','',10);
				$this->MultiCell(0,5,$obs,1,'J');
				if($tie_com=="1"){
					$dia_com=date("d",strtotime($fec_cum_com));
					$mes_com=$obj_fun->mes_texto(date("m",strtotime($fec_cum_com)));
					$ano_com=date("Y",strtotime($fec_cum_com));

					$this->SetFont('helvetica','B',10);
					$this->Cell(0,5,'Compromiso para el '.$dia_com.' de '.$mes_com.' de '.$ano_com,1,1,'L',true);
					$this->SetFont('helvetica','',10);
					$this->MultiCell(0,5,$com,1,'J');
				}
				$y=$this->Gety();
				$i+=1;
				if($i<=($obj_bd->numregistros)){
					$this->AddPage('P','Letter');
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

	@session_start();
	$ced_pro=$_SESSION['ced_pro'];
	$tip=$_SESSION['tip'];
	if($tip!='5'){
		$sql="SELECT * from m02t where (ced_pro='$ced_pro')";
	}else{
		$sql="SELECT * from m09t where (ced_pro='$ced_pro')";
	}
	
	$obj_bd = new data ();
	$obj_bd->bd_consultar($sql);
	if ($obj_bd->numregistros>0)
	{
		$registro = $obj_bd->bd_extraer();
		$pdf->profesional = utf8_decode($registro['nom_pro'])." ".utf8_decode($registro['ape_pro']);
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
	$header=array('','');
	//Carga de datos
	$pdf->AliasNbPages();
	$pdf->SetMargins(20,20,20);
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable();
	$pdf->Output();
}
?>