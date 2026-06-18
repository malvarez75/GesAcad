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
		if(isset($_REQUEST['cp'])){
			$var_cp=explode(";",$_REQUEST['cp']);
			$this->Cell(0,5,'ESTADÍSTICA DE CITAS POR CLASIFICACIÓN '.$ano.' PERIODO '.$var_cp[0],0,1,'C');
		}else{
			$this->Cell(0,5,'ESTADÍSTICA DE CITAS POR CLASIFICACIÓN '.$ano,0,1,'C');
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


		$obj_bd1 = new data ();
		if(isset($_REQUEST['cp'])){
			$var_cp=explode(";",$_REQUEST['cp']);
			$per=$var_cp[0];
			if($per==1){
				$fec_ini = date('Y-m-d',strtotime($ano.'-01-01'));
			}else{
				$fec_ini = $_SESSION['fin_'.($per-1)];
			}
			$fec_fin = $_SESSION['fin_'.$per];

			$sql="SELECT cla, SUM(CASE WHEN est = 0 THEN 1 ELSE 0 END) AS no_atendidos, SUM(CASE WHEN est = 1 THEN 1 ELSE 0 END) AS atendidos FROM v11t WHERE ((v11t.fec_cit>'$fec_ini') AND (v11t.fec_cit<='$fec_fin')) GROUP BY cla ORDER BY cla;";

		}else{
			$sql="SELECT cla, SUM(CASE WHEN est = 0 THEN 1 ELSE 0 END) AS no_atendidos, SUM(CASE WHEN est = 1 THEN 1 ELSE 0 END) AS atendidos FROM v11t GROUP BY cla ORDER BY cla;";
		}
		$obj_bd1->bd_consultar($sql);
		if ($obj_bd1->numregistros>0){
			$j=0;
			
			$tot_cit_gen=array();
			$tot_ate_gen=array();
			$tot_sin_reg_gen=array();

			$this->SetFillColor(215,215,215);

			$this->Cell(90,5,'CLASIFICACIÓN',1,0,'C',true);	
			$this->Cell(30,5,'SIN ATENDER',1,0,'C',true);	
			$this->Cell(30,5,'ATENDIDOS',1,0,'L',true);
			$this->Cell(0,5,'TOTAL',1,1,'L',true);


			while ($j<($obj_bd1->numregistros))
			{
				$registro1 = $obj_bd1->bd_extraer();
				$cla = utf8_decode($registro1[0]);
				$no_ate = $registro1[1];
				$ate = $registro1[2];

				if($cla==''){$cla='Sin clasificar';}

				$this->Cell(90,5,$cla,1,0,'L');
				$this->Cell(30,5,$no_ate,1,0,'R');
				$this->Cell(30,5,$ate,1,0,'R');
				$this->Cell(0,5,($no_ate+$ate),1,1,'R');
					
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
	$pdf->AliasNbPages();
	$pdf->SetMargins(20,20,20);
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable();
	$pdf->Output();
}
?>