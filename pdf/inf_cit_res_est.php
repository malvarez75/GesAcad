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
	    
	    $this->SetFillColor(215,215,215);

		$ano=$_SESSION['ano_lec'];
		$var_cp = explode(";",$_REQUEST['cp']);
		$per = $var_cp[0];
		$sec = $var_cp[1];

		$this->SetFont('helvetica','B',10);
		$this->Cell(0,5,'RESUMEN DE CITACIONES POR ESTUDIANTE Y POR ASIGNATURA '.$ano.' PERIODO '.$per,0,1,'C');
		$this->Ln(5);
		$this->Cell(15,5,'GRUPO',1,0,'C',true);	
		$this->Cell(15,5,'CÓDIGO',1,0,'L',true);	
		$this->Cell(75,5,'ESTUDIANTE',1,0,'L',true);	
		$this->Cell(75,5,'ASIGNATURA',1,0,'L',true);
		$this->Cell(20,5,'CITAS CREADAS',1,0,'L',true);
		$this->Cell(20,5,'ATENDIDAS',1,0,'L',true);
		$this->Cell(0,5,'NO ATENDIDAS',1,1,'L',true);
		$this->SetFont('helvetica','',10);
	}

	//Pie de página
	function Footer()
	{
		date_default_timezone_set("America/Bogota");
		$fec=date('Y-m-d', time());
		$hor=date('H:i:s', time());

	    //Posición: a 1,5 cm del final
	    $this->SetY(-10);
	    //Arial italic 8
	    $this->SetFont('Arial','I',8);
	    //Número de página
	    $this->SetTextColor(0);
	    $obj_sou= new sources();
	    $this->Cell(50,3,$obj_sou->dominio,0,0,'L');
	    $this->Cell(50,3,'Página '.$this->PageNo().'/{nb}',0,0,'C');
	    $this->Cell(50,3,"Reporte Generado: ".$fec." , ".$hor,0,1,'R');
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

		$var_cp = explode(";",$_REQUEST['cp']);
		$per = $var_cp[0];
		$sec = $var_cp[1];

		switch ($sec) {
			case '1':
				$gra_inf = -4;
				$gra_max = 2;
				break;
			case '2':
				$gra_inf = 3;
				$gra_max = 5;
				break;
			case '3':
				$gra_inf = 6;
				$gra_max = 8;
				break;
			case '4':
				$gra_inf = 9;
				$gra_max = 11;
				break;
		}

		if($per==1){
			$fec_ini = date('Y-m-d',strtotime($ano.'-01-01'));
		}else{
			$fec_ini = $_SESSION['fin_'.($per-1)];
		}
		$fec_fin = $_SESSION['fin_'.$per];

		$sql = "SELECT m03t.niv AS Nivel, m10t.gru AS Grupo, m10t.cod_est AS 'Código de estudiante', CONCAT(m10t.nom_est, ' ', m10t.ape_est) AS 'Nombre y apellidos', COALESCE((SELECT des FROM m05t WHERE cod = v11t.cod_asi), CASE v11t.cod_asi WHEN 100 THEN 'Coordinacion de Convivencia' WHEN 102 THEN 'Coordinacion Academica' WHEN 103 THEN 'Rectoria' WHEN 104 THEN 'Coordinacion de Admisiones' WHEN 105 THEN 'Coordinacion de Pastoral y Desarrollo Humano' ELSE CONCAT('Asignatura ', v11t.cod_asi) END) AS 'Nombre de Asignatura', COUNT(v11t.cod_est) AS 'Número de veces que realizó cita', SUM(CASE WHEN v11t.est = 1 THEN 1 ELSE 0 END) AS 'Número de citas atendidas', SUM(CASE WHEN v11t.est = 0 THEN 1 ELSE 0 END) AS 'Número de citas no atendidas' FROM v11t INNER JOIN m10t ON v11t.cod_est = m10t.cod_est INNER JOIN m03t ON m10t.gru = m03t.gru WHERE m03t.niv BETWEEN '$gra_inf' AND '$gra_max' AND ((v11t.fec_cit>'$fec_ini') AND (v11t.fec_cit<='$fec_fin')) GROUP BY m03t.niv, m10t.gru, m10t.cod_est, m10t.nom_est, m10t.ape_est, v11t.cod_asi ORDER BY m03t.niv, m10t.gru, m10t.cod_est;";

		$obj_bd1 = new data ();
		$obj_bd1->bd_consultar($sql,"no");
		if ($obj_bd1->numregistros>0){
			$i=1;
			$ult_cod_est="";
			$ult_color="";			
			while ($i<=($obj_bd1->numregistros))
			{
				$registro = $obj_bd1->bd_extraer();				
				
				if($registro[2]!=$ult_cod_est){
					$ult_cod_est=$registro[2];
					if($ult_color==""){
						$this->SetFillColor(255,255,255);
						$ult_color="1";
					}else{
						$ult_color="";
						$this->SetFillColor(204,255,217);
					}
				}								
				
				$this->Cell(15,5,$registro[1],1,0,'L',true);
				$this->Cell(15,5,$registro[2],1,0,'L',true);
				$this->Cell(75,5,utf8_decode($registro[3]),1,0,'L',true);
				$this->Cell(75,5,utf8_decode($registro[4]),1,0,'L',true);
				$this->Cell(20,5,$registro[5],1,0,'R',true);
				$this->Cell(20,5,$registro[6],1,0,'R',true);
				$this->Cell(0,5,$registro[7],1,1,'R',true);
				//$this->Rect($x,$y,239,($y3-$y));

				$i+=1;
			}
		}else{
			$this->Cell(0,5,$obj_bd1->sql_consulta,1,0,'C');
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
	$pdf->AddPage('L','Letter');
	$pdf->FancyTable();
	$pdf->Output();
}
?>