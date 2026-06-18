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
	var $mat_id_not;
	var $anc_nom;
	var $gru;
	var $aux_gru;
	var $dir_cur;
	var $ult_dir_cur;

	function Header()
	{
		$obj_fun= new functions();

		date_default_timezone_set("America/Bogota");
		$mes=date('m', time());

		@session_start();
		$ano=$_SESSION['ano_lec'];
		$obj_sou= new sources();
	    //Logo
	    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',10,5,0,25);

	    $ult_dia_mes=date("d-m-Y",strtotime($obj_fun->ultimo_dia($mes,$ano)."-".$mes."-".$ano));

		$titulo="ESTUDIANTES QUE HAN CUMPLIDO 7 AÑOS o más HASTA ".$ult_dia_mes." Y NO TIENEN TARJETA DE IDENTIDAD";
        $this->SetFont('helvetica','B',12);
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
	    $this->SetFont('helvetica','I',12);
	    //$this->Ln(5);
    	$this->MultiCell(0,5,$titulo,'T','C');
    	$this->Ln(5);
		$this->SetFont('helvetica','B',10);
		$this->SetFillColor(240,240,240);
		$this->Cell(10,5,'N°',1,0,'C',true);
		$this->Cell(15,5,'GRUPO',1,0,'C',true);
		$this->Cell(15,5,'CÓD',1,0,'C',true);
		$this->Cell(45,5,'APELLIDOS',1,0,'C',true);
		$this->Cell(40,5,'NOMBRES',1,0,'C',true);
		$this->Cell(10,5,'EDAD',1,0,'C',true);
		$this->Cell(15,5,'TIP',1,0,'C',true);
		$this->Cell(25,5,'DOCUMENTO',1,0,'C',true);
		$this->Cell(0,5,'FEC/NAC.',1,1,'C',true);
		$this->SetFont('helvetica','',10);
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
		$obj_fun= new functions();

		$anc_col=0;
		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();


		$obj_bd = new data();
		$obj_bd->bd_consultar("SELECT cod_est, ape_est, nom_est, gru, niv, fec_nac, num_doc, tip_doc, MONTH(fec_nac), MONTH(CURDATE()), YEAR(CURDATE())-YEAR(fec_nac) + IF(DATE_FORMAT(CURDATE(),'%m-%d') > DATE_FORMAT(fec_nac,'%m-%d'), 0 , -1 )  AS EDAD_ACTUAL FROM m10t WHERE (mat='1') and ((YEAR(CURDATE())-YEAR(fec_nac) + IF(DATE_FORMAT(CURDATE(),'%m-%d') > DATE_FORMAT(fec_nac,'%m-%d'), 0 , -1 ))>=7) AND (m10t.tip_doc='01') ORDER BY CAST(niv AS SIGNED), gru, ape_est, nom_est");
		if ($obj_bd->numregistros>0)
		{
			$this->SetFillColor(219,247,223);
			$this->SetFont('helvetica','',10);
			$i=1;
			$fondo=false;
			$this->aux_gru="";
			$l=1;
			$ult_tip_doc="";
			$des_tip_doc="";
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$cod_est=$registro[0];
				$ape_est=utf8_decode($registro[1]);	
				$nom_est=utf8_decode($registro[2]);	
				$this->gru=$registro[3];
				$niv=$registro[4];
				$fec_nac=$registro[5];
				$num_doc=$registro[6];
				$tip_doc=$registro[7];
				$edad=$registro[10];
				if($ult_tip_doc!=$tip_doc){
					$ult_tip_doc=$tip_doc;
					$obj_bd1->bd_consultar("SELECT des from m25t where cod='$tip_doc'");
					if ($obj_bd1->numregistros>0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						$des_tip_doc=substr($registro1[0],0,3);
					}
				}
				if($nue=="1"){
					$this->SetFont('helvetica','I',10);
				}else{
					$this->SetFont('helvetica','',10);
				}
				$this->Cell(10,5,$l,'LBR',0,'C',$fondo);
				$this->Cell(15,5,$this->gru,'LBR',0,'C',$fondo);
				$this->Cell(15,5,$cod_est,'LBR',0,'C',$fondo);
				$this->Cell(45,5,$ape_est,'LBR',0,'L',$fondo);
				$this->Cell(40,5,$nom_est,'LBR',0,'L',$fondo);
				$this->Cell(10,5,$edad,'LBR',0,'C',$fondo);
				$this->Cell(15,5,utf8_decode($des_tip_doc),'LBR',0,'C',$fondo);
				$this->Cell(25,5,$num_doc,'LBR',0,'L',$fondo);
				$this->Cell(0,5,$fec_nac,'LBR',0,'L',$fondo);
				$this->Ln(5);
				$fondo=!$fondo;
				
				$l+=1;
				
				$i+=1;				
			}
			$this->Cell(0,5,"  ",'T',1,'R',false);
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
	$pdf->SetMargins(10,10,10);
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable($header,$grado);
	$pdf->Output();
}
?>