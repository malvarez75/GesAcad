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
	    
	    $var_cp = explode(';', $_REQUEST['cp']);
	    $gru = $var_cp[0];
		$ano_lec=$_SESSION['ano_lec'];
		$this->SetFont('helvetica','B',10);
		$this->Cell(0,5,'ESTUDIANTES INSCRITOS PARA EL AÑO '.$ano_lec,0,1,'C');
		$this->Ln(5);
		$this->SetFillColor(234,234,234);
		$this->SetFont('helvetica','B',10);
		$this->Cell(10,5,'Grupo',1,0,'L',true);
		$this->Cell(249,5,$gru,1,0,'L',false);
		$this->Cell(0,5,'ACOMPAÑAMIENTO',1,1,'C',true);
		$this->Cell(10,5,'N°',1,0,'L',true);	
		$this->Cell(15,5,'Código',1,0,'L',true);	
		$this->Cell(48,5,'Aspirante',1,0,'L',true);
		$this->Cell(53,5,'Concepto Pedagógico',1,0,'L',true);
		$this->Cell(23,5,'Fecha',1,0,'L',true);
		$this->Cell(53,5,'Concepto de Cartera',1,0,'L',true);	
		$this->Cell(23,5,'Fecha',1,0,'L',true);
		$this->Cell(34,5,'Estado',1,0,'L',true);
		$this->Cell(17,5,'Académ.',1,0,'C',true);
		$this->Cell(17,5,'Discip.',1,0,'C',true);
		$this->Cell(0,5,'Psicol.',1,1,'C',true);
		$this->SetFont('helvetica','',10);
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
    	$this->Cell(0,10,$obj_sou->dominio,0,1,'C');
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
		@session_start();
		$ano_lec=$_SESSION['ano_lec'];

		$var_cp = explode(';', $_REQUEST['cp']);
	    $gru = $var_cp[0];
		
		$obj_fun= new functions();
		$this->SetFillColor(176,238,184);
		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();
		
		$obj_bd = new data();
		$obj_bd->bd_consultar("Select * from m10t where (nue='1') and (gru='$gru') and (can='') order by gru, ape_est, nom_est");
		if ($obj_bd->numregistros > 0)
		{
			$i=1;
			$fondo=false;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$cod_est=$registro["cod_est"];
				$adm=$registro["adm"];
				$fec_adm=$registro["fec_adm"];

				$ape_est = utf8_decode($registro['ape_est']);
				$nom_est = utf8_decode($registro['nom_est']);
				$this->Cell(10,5,$i,'LTR',0,'L',$fondo);	
				$this->Cell(15,5,$cod_est,'LTR',0,'L',$fondo);	
				$this->Cell(48,5,$ape_est.' '.$nom_est,'LTR',0,'L',$fondo);	
				switch ($adm) {
					case '0':
						$estado = 'Pendiente';
						break;
					case '1':
						$estado = 'Admitido ('.$fec_adm.')';
						break;
					case '2':
						$estado = 'No Admitido';
						break;
					case '3':
						$estado = 'Canceló';
						break;
				}
				
				$obj_bd1->bd_consultar("Select * from m46t where (cod_est='$cod_est')");
				if ($obj_bd1->numregistros > 0){
					$registro1 = $obj_bd1->bd_extraer();		  
					$cod_est=$registro1["cod_est"];
					$usu_con_des_hum=utf8_decode($registro1["usu_con_des_hum"]);
					$fec_con_des_hum=$registro1["fec_con_des_hum"];
					$usu_con_car=utf8_decode($registro1["usu_con_car"]);
					$fec_con_car=$registro1["fec_con_car"];
					$aco_aca=$registro1["aco_aca"];
					if($aco_aca=='1'){$aco_aca='X';}
					$aco_dis=$registro1["aco_dis"];
					if($aco_dis=='1'){$aco_dis='X';}
					$aco_psi=$registro1["aco_psi"];
					if($aco_psi=='1'){$aco_psi='X';}

					$this->Cell(53,5,$usu_con_des_hum,'LTR',0,'L',$fondo);	
					$this->Cell(23,5,$fec_con_des_hum,'LTR',0,'C',$fondo);
					$this->Cell(53,5,$usu_con_car,'LTR',0,'L',$fondo);	
					$this->Cell(23,5,$fec_con_car,'LTR',0,'C',$fondo);
					$this->Cell(34,5,$estado,'LTR',0,'C',$fondo);
					$this->Cell(17,5,$aco_aca,'LTR',0,'C',$fondo);
					$this->Cell(17,5,$aco_dis,'LTR',0,'C',$fondo);
					$this->Cell(0,5,$aco_psi,'LTR',1,'C',$fondo);
				}else{
					$this->Cell(53,5,'','LTR',0,'L',$fondo);	
					$this->Cell(23,5,'','LTR',0,'C',$fondo);
					$this->Cell(53,5,'','LTR',0,'L',$fondo);	
					$this->Cell(23,5,'','LTR',0,'C',$fondo);
					$this->Cell(34,5,'','LTR',0,'C',$fondo);
					$this->Cell(17,5,'','LTR',0,'C',$fondo);
					$this->Cell(17,5,'','LTR',0,'C',$fondo);
					$this->Cell(0,5,'','LTR',1,'C',$fondo);
				}

				$fondo=!$fondo;
				$i+=1;				
			}
			$this->Cell(0,5,'','T',1,'C');
		}

		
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
	$pdf->AddPage('L','Legal');
	$pdf->FancyTable($header,$grado);
	$pdf->Output();
}
?>