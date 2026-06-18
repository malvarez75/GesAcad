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
	//Cabecera de página
	function Header()
	{
		@session_start();
		$obj_sou= new sources();
	    //Logo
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
		$this->Cell(0,5,'NÚMERO DE REPORTES EN DESEMPEÑO BAJO',0,1,'C');
		$this->Cell(0,5,'POR ASIGNATURA',0,1,'C');
		$this->Ln(5);
		$this->SetFont('helvetica','B',10);
		
		$var_cp=explode(";",$_REQUEST["cp"]);
		$per=$var_cp[0];
		$gru=$var_cp[1];
		$ano=date('Y', time());
		
		$this->SetFillColor(215,217,215);
		$this->Cell(30,5,'Año Escolar',1,0,'L',TRUE);
		$this->Cell(20,5,$ano,1,0,'L');
		$this->SetFillColor(215,217,215);
		$this->Cell(30,5,'Período',1,0,'L',TRUE);
		$this->Cell(20,5,$per,1,0,'L');
		$this->Cell(20,5,'Grupo',1,0,'L',TRUE);
		$this->Cell(0,5,$gru,1,1,'L');
		$this->Ln(2);
	    //Imprime la Cabecera
	    $this->SetFont('helvetica','B',10);
	    for($i=0;$i<count($this->encabezados);$i++)
	        $this->Cell($this->anc_enc[$i],5,$this->encabezados[$i],1,0,'C',1);
	    $this->Ln();
	    $this->SetFont('helvetica','',10);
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
	//Tabla coloreada
	function FancyTable()
	{
		$obj_fun = new functions();
	    //Colores, ancho de línea y fuente en negrita
		$var_cp=explode(";",$_REQUEST['cp']);

		$per=$var_cp[0];
		$gru=$var_cp[1];
		$cod_asi=$var_cp[2];

		$this->SetFillColor(215,217,215);
	    $this->SetTextColor(0);
	    $this->SetFont('');

		$tabla="SELECT cod_asi, val_not, count(val_not) FROM v16t_".$per." WHERE gru='$gru' group by cod_asi, val_not having val_not<>''";		
		$fill=false;
		$obj_bd = new data();
		$obj_bd->bd_listado_consulta($tabla,'','','1','1','2','1');
		if ($obj_bd->numregistros > 0)
		{
			if(count($obj_bd->listado)>0)
            {
            	$aux_asi="";
            	$i=0;
				foreach ($obj_bd->listado as $registro) 
				{
					if($i==0){
						$aux_asi=$registro[0];
						$i++;
					}
					if($aux_asi!=$registro[0]){
						if($tot_est!=0){
							$obj_bd1 = new data();
							$obj_bd1->bd_consultar("Select * from m05t where (cod='{$aux_asi}')");
							if ($obj_bd1->numregistros > 0)
							{
								$r = $obj_bd1->bd_extraer();
								$des_asi=utf8_decode($r['des']);
							}else{
								$des_asi="No se encontró";
							}
							$this->Cell($this->anc_enc[0],5,$des_asi,1,0,'L',$fill);
							$this->Cell($this->anc_enc[1],5,$tot_est,1,1,'C',$fill);

							$data[$des_asi]=$tot_est;
							$col1=array(mt_rand(0, 255),mt_rand(0, 255),mt_rand(0, 255));
							$array_col[]=$col1;
							$fill=!$fill;
						}
						$aux_asi=$registro[0];
						$tot_est=0;
					}
					if(($registro[1])<=$_SESSION['des_baj']){
						$tot_est+=$registro[2];
					}
				}

				//$data = array('Men' => 1510, 'Women' => 1610, 'Children' => 1400);
				$this->SetXY($this->GetX(), $this->GetY());
				/*$col1=array(100,100,255);
				$col2=array(255,100,100);
				$col3=array(255,255,100);
				$array_col=array($col1,$col2,$col3);*/
				$this->PieChart(170, 170, $data, '%l (%v)',$array_col);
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
	$pdf->encabezados=array('Asignatura','N° Estudiantes');
	$pdf->anc_enc=array(100,0);
	//Carga de datos
	$pdf->AliasNbPages();
	$pdf->SetMargins(20,20,20);
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable();
	$pdf->Output();
}
?>