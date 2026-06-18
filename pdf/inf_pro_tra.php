<?php
@session_start();
require('../class_'.$_SESSION['ie'].'/sources.php');
require('../class/functions.php');
require('../class/data.php');
$obj_sou= new sources();
define('FPDF_FONTPATH',$obj_sou->font_pad_fpdf);
require('diag.php');

class PDF extends PDF_Diag
{
	var $encabezados;
	var $anc_enc;
	var $des_pro;
	//Cabecera de página
	function Header()
	{
	    //Logo
	    @session_start();
	    $obj_sou= new sources();
	    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',30,15,25);
	    //Arial bold 8
	    $this->SetFont('helvetica','B',14);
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
	    $this->Ln(10);
		$this->SetFont('times','B',12);
		$this->Cell(0,5,'INFORME DE PROYECTOS TRANSVERSALES',0,1,'C');
		$this->Ln(5);
		$this->SetFont('helvetica','B',10);
		
		$var_cp=explode(";",$_REQUEST["cp"]);
		$per=$var_cp[0];

		
		$ano=$_SESSION['ano_lec'];
		
		$this->SetFillColor(215,217,215);
		$this->Cell(30,5,'Año Escolar',1,0,'L',TRUE);
		$this->Cell(20,5,$ano,1,0,'L');
		$this->SetFillColor(215,217,215);
		$this->Cell(20,5,'Período',1,0,'L',TRUE);
		$this->Cell(10,5,$per,1,0,'L');
		$this->Cell(20,5,'Proyecto',1,0,'L',TRUE);
		$this->Cell(0,5,$this->des_pro,1,1,'L');
		$this->Ln(2);
	    //Imprime la Cabecera
	    
	    //Restauración de colores y fuentes
	    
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
	//Tabla coloreada
	function FancyTable()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$obj_fun = new functions();
	    //Colores, ancho de línea y fuente en negrita
		$var_cp=explode(";",$_REQUEST['cp']);

		$per=$var_cp[0];

		$this->SetFillColor(215,217,215);
	    $this->SetTextColor(0);
	    $this->SetFont('');

		$obj_bd = new data();
		$obj_bd2 = new data ();

		$obj_bd->bd_consultar("SELECT cod_pro, m06t.des, cod_asi, m05t.des, fec_act, gru, v05t.des, ind_des FROM ((v05t inner join m06t on v05t.cod_pro=m06t.cod) inner join m05t on v05t.cod_asi=m05t.cod) where (per='$per') and (cod_pro<>'') order by cod_pro, cod_asi, fec_act");
		if ($obj_bd->numregistros>0)
		{
			$i=1;
			$fill=false;
			$this->SetFillColor(219,247,223);
			$aux_pro="";
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();
				$cod_pro=$registro[0];
				$this->des_pro=utf8_decode($registro[1]);
				$cod_asi=$registro[2];
				$des_asi=utf8_decode($registro[3]);
				$fec_act=$registro[4];
				$gru=$registro[5];
				$des_act=utf8_decode($registro[6]);
				$ind_des=$registro[7];

				$des_tem = "";
				$obj_bd2->bd_consultar("SELECT cod, ind_des from v38t where (cod='$ind_des')");
				if ($obj_bd2->numregistros>0)
				{
					$registro1 = $obj_bd2->bd_extraer();
					$des_tem = utf8_decode(trim($registro1['ind_des']));
				}

				if($aux_pro!=$cod_pro){
					$this->AddPage('L','Letter');
					$aux_pro=$cod_pro;
					$aux_asi="";
				}
				if($aux_asi!=$cod_asi){
					$this->SetFillColor(255,255,166);
					$this->Cell(0,5,$des_asi,1,1,'L',true);
					$aux_asi=$cod_asi;
					$this->SetFont('helvetica','B',10);
					$this->SetFillColor(215,217,215);
				    for($j=0;$j<count($this->encabezados);$j++)
				        $this->Cell($this->anc_enc[$j],5,$this->encabezados[$j],1,0,'C',1);
				    $this->Ln();
				    $this->SetFont('helvetica','',10);
				    if($this->Gety()>190)
					{
						$this->AddPage('L','Letter');
					}
				}
				
				$alt1=$this->GetY() + $this->NbLines($this->anc_enc[2],$des_act)*5;
				$alt2=$this->GetY() + $this->NbLines($this->anc_enc[3],$des_tem)*5;
				if(($alt1>190)||($alt2>190)){
					$this->AddPage('L','Letter');
					$y=$this->Gety();
				}

				$x=$this->Getx();
				$this->Cell($this->anc_enc[0],5,$fec_act,'T',0,'L');
				$x0=$this->Getx();
				$this->Cell($this->anc_enc[1],5,$gru,'T',0,'L');
				$y=$this->Gety();	
				$x1=$this->Getx()+$this->anc_enc[2];
				$this->MultiCell($this->anc_enc[2],5,$des_act,'T','J');
				$y1=$this->Gety();
				$this->Sety($y);
				$this->Setx($x1);
				$x2=$this->Getx()+$this->anc_enc[3];
				$this->MultiCell($this->anc_enc[3],5,$des_tem,'T','J');	
				$y2=$this->Gety();
				
				$max_y=max($y1, $y2);
				$this->Rect($x,$y,$this->anc_enc[0],($max_y-$y));
				$this->Rect($x,$y,$this->anc_enc[0]+$this->anc_enc[1],($max_y-$y));
				$this->Rect($x,$y,$this->anc_enc[0]+$this->anc_enc[1]+$this->anc_enc[2],($max_y-$y));
				$this->Rect($x,$y,$this->anc_enc[0]+$this->anc_enc[1]+$this->anc_enc[2]+$this->anc_enc[3],($max_y-$y));;
				
				if($this->Gety()>190)
				{
					$this->AddPage('L','Letter');
				}
				$fill=!$fill;

				$i++;
			}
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
	$pdf->encabezados=array('Fecha','Grupo','Actividad','Indicador');
	$pdf->anc_enc=array(20,15,102,102);
	//Carga de datos
	$pdf->AliasNbPages();
	$pdf->SetMargins(20,20,20);
	
	$pdf->FancyTable();
	$pdf->Output();
}
?>