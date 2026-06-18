<?php
define('FPDF_FONTPATH','/home/calasan2/public_html/php/Anotador/pdf/fonts/');
require('diag.php');
require('../class/data.php');
require('../class/functions.php');


class PDF extends PDF_diag
{
//Cabecera de página
function Header()
{
    //Logo
	$sec=$_REQUEST["s"];
	switch ($sec)
	{
		case "1":
			$seccion="INFANTIL";
			break;
		case "2":
			$seccion="3° a 5°";
			break;
		case "3":
			$seccion="6° a 8°";
			break;
		case "4":
			$seccion="9° a 11°";
			break;
				
	}
    $this->Image('../img/escudo.jpg',30,15,20,20);
    //Arial bold 8
    $this->SetFont('times','B',14);
    //Movernos a la derecha
    //Título
    $this->Cell(0,5,'ORDEN RELIGIOSA DE LAS ESCUELAS PÍAS',0,1,'R');
    $this->Cell(0,5,'PADRES ESCOLAPIOS',0,1,'R');
    $this->Cell(0,5,'COLEGIO CALASANZ PEREIRA',0,1,'R');
    //Salto de línea
    $this->Ln(5);
	$this->SetFont('times','B',12);
	$this->Cell(0,5,'INFORME DE AUSENTISMO Y LLEGADAS TARDE DEL BIMESTRE SECCIÓN '.$seccion,0,1,'C');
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
    $this->Cell(0,10,'www.calasanz-pereira.edu.co',0,0,'C');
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
	$sec=$_REQUEST["s"];
	$per=$_REQUEST["p"];
	
	switch ($sec)
	{
		case "1":
			$pri_gra=0;
			$ult_gra=2;
			break;
		case "2":
			$pri_gra=3;
			$ult_gra=5;
			break;
		case "3":
			$pri_gra=6;
			$ult_gra=8;
			break;
		case "4":
			$pri_gra=9;
			$ult_gra=11;
			break;
	}
	
	
	$ano=date('Y', time());
	
	$obj_bd4 = new data ();
	$obj_bd4->bd_consultar("SELECT * from tblparametros where (bim=$per)");
	if ($obj_bd4->numregistros>0)
	{
		$registro4 = $obj_bd4->bd_extraer();
		$fec_ini=$registro4['fec_ini'];	
		$fec_fin=$registro4['fec_fin'];	
	}
	
	$fec_act=$fec_ini;
	$mes_act=date("m", strtotime("$fec_act"));
	$can_dias=2;
	while ($fec_act<=$fec_fin)
	{
		$dia=date("w",strtotime($fec_act));
		if($dia!=0)
		{
			if($dia!=6)
			{
				$can_dias+=1;				
			}
		}
		$fec_act = date("Y-m-d", strtotime("$fec_act +1 days"));
	}
	
	
	$obj_fun= new functions();
	unset($data_r);
	unset($data_f);
	unset($eti_gra);
	
	$obj_bd4 = new data ();
	$obj_bd4->bd_consultar("SELECT * from tblgrados where (niv>=$pri_gra) and (niv<=$ult_gra) order by niv, gra");
	if ($obj_bd4->numregistros>0)
	{
		
		$k=1;
		while ($k<=($obj_bd4->numregistros))
		{
			$registro4 = $obj_bd4->bd_extraer();
			$gra=$registro4['gra'];	
			$niv= explode("-",$gra);
			
			$tot_r_gru=0;
			$tot_f_gru=0;
			
			$aux_gra="";
			$num_pag=0;
			unset($tot);
			for($h=1;$h<=3;$h++)
			{
				$tot[$h]=0;
			}
			//$this->Cell(0,5,$gra,1,1,'L');
			$obj_bd = new data ();
			$obj_bd->bd_consultar("SELECT * from tblestudiantes where (gra='$gra') order by ape_est");
			if ($obj_bd->numregistros>0)
			{
				
				//$this->Cell(0,5,$obj_bd->numregistros,1,1,'L');
				$i=1;
				while ($i<=($obj_bd->numregistros))
				{
					$registro = $obj_bd->bd_extraer();
					$cod_est=$registro['cod_est'];	
					$nom_est=utf8_decode($registro['nom_est']);
					$ape_est=utf8_decode($registro['ape_est']);
					//$this->Cell(0,5,$cod_est,1,1,'L');
					
					//se mira si el estudiante tuvo anotaciones en el período
					$obj_bd3 = new data ();
					$obj_bd3->bd_base ('calasan2_notas_'.$obj_bd3->ano_act);
					$obj_bd3->bd_consultar("Select * from tblasistencia".$per." where (cod_est='$cod_est') and (per='$per') order by fec");
					if ($obj_bd3->numregistros>0)
					{
						//$this->Cell(0,5,$obj_bd3->numregistros,1,1,'L');
						if($aux_gra=="")
						{
							$num_pag=1;
							$this->SetFont('times','B',10);		
							$this->SetFillColor(215,217,215);
							$this->Cell(15,5,'Grupo',1,0,'L',TRUE);
							$this->Cell(35,5,$gra,1,0,'L');
							$this->Cell(30,5,'Año Escolar',1,0,'L',TRUE);
							$this->Cell(20,5,$ano,1,0,'L');
							$this->SetFillColor(215,217,215);
							$this->Cell(20,5,'Bimestre',1,0,'L',TRUE);
							$this->Cell(0,5,$per,1,1,'L');

							
							$esp_nom=335-15-($can_dias*6);
							
							$this->Cell(15+$esp_nom,5,'',1,0,'L',TRUE);
							
							$fec_act=$fec_ini;
							$mes_act=date("m", strtotime("$fec_act"));
							$can=2;
							while ($fec_act<=$fec_fin)
							{
								$dia=date("w",strtotime($fec_act));
								if($dia!=0)
								{
									if($dia!=6)
									{
										$mes = date("m", strtotime("$fec_act"));
										
										if($mes==$mes_act)
										{
											$can+=1;
										}
										else
										{
											$valor_mes=(int)$mes_act;
											$texto_mes=$obj_fun->mes_texto($valor_mes);
											$this->Cell(6*$can,5,$texto_mes,1,0,'C',TRUE);
											$mes_act=$mes;	
											$can=1;										
										}
									}
								}
								$fec_act = date("Y-m-d", strtotime("$fec_act +1 days"));
							}
							$valor_mes=(int)$mes_act;
							$texto_mes=$obj_fun->mes_texto($valor_mes);
							$this->Cell(6*$can,5,$texto_mes,1,0,'C',TRUE);
							$this->Ln();

							$this->Cell(15,5,'Código',1,0,'L',TRUE);
							$this->Cell($esp_nom,5,'Nombre',1,0,'L',TRUE);
							
							$fec_act=$fec_ini;
							while ($fec_act<=$fec_fin)
							{
								$dia=date("w",strtotime($fec_act));
								if($dia!=0)
								{
									if($dia!=6)
									{
										$fec_dia = date("d", strtotime("$fec_act"));
										$this->Cell(6,5,$fec_dia,1,0,'L',TRUE);
									}
								}
								$fec_act = date("Y-m-d", strtotime("$fec_act +1 days"));
							}
							$this->Cell(6,5,'R',1,0,'L',TRUE);
							$this->Cell(6,5,'F',1,0,'L',TRUE);
							$this->Ln();
							$this->SetFillColor(215,217,215);
							$aux_gra=$gra;
						}
						$this->SetFont('times','',10);	
						$this->Cell(15,5,$cod_est,1,0,'L',TRUE);
						$this->Cell($esp_nom,5,$ape_est." ".$nom_est,1,0,'L',TRUE);
						
						$tot_r=0;
						$tot_f=0;
						$fec_act=$fec_ini;
						while ($fec_act<=$fec_fin)
						{
							$dia=date("w",strtotime($fec_act));
							if($dia!=0)
							{
								if($dia!=6)
								{
									$fec_dia = date("d", strtotime("$fec_act"));
									
									$obj_bd5 = new data ();
									$obj_bd5->bd_base ('calasan2_notas_'.$obj_bd5->ano_act);
									$obj_bd5->bd_consultar("Select * from tblasistencia".$per." where (cod_est='$cod_est') and (fec='$fec_act') order by hor desc");
									if ($obj_bd5->numregistros>0)
									{
										$ult_hor=8;					
										if($dia==5)
										{
											$ult_hor=$ult_hor-2;	
										}
										if($niv[0]>=6)
										{
											$ult_hor+=1;	
										}
										if($obj_bd5->numregistros==$ult_hor)
										{
											$tex='F';
											$tot_f+=1;
										}
										else
										{
											$registro5 = $obj_bd5->bd_extraer();
											$hor=$registro5['hor'];
											if($hor==$ult_hor)
											{
												$tex='F';
												$tot_f+=1;
											}
											else
											{
												$tex='R';
												$tot_r+=1;	
											}
										}
									}
									else
									{
										$tex='';	
									}
									
									$this->Cell(6,5,$tex,1,0,'L',false);
								}
							}
							$fec_act = date("Y-m-d", strtotime("$fec_act +1 days"));
						}
						$this->Cell(6,5,$tot_r,1,0,'L',false);
						$this->Cell(6,5,$tot_f,1,0,'L',false);
						$this->Ln();
						$tot_r_gru = $tot_r_gru + $tot_r;
						$tot_f_gru = $tot_f_gru + $tot_f;
					}
					$i+=1;
				}
			}
			$data_r[$gra]=$tot_r_gru;
			$data_f[$gra]=$tot_f_gru;
			$eti_gra[$gra]=$gra;
			if($num_pag!=0)
			{
				$this->AddPage('L','Legal');
			}
			$k+=1;
		}
		
		$this->SetFont('Arial', 'BIU', 12);
		$this->Ln(8);
		$this->Cell(0, 5, 'ANÁLISIS DE RETARDOS POR GRUPO', 0, 1);
		$this->Ln(8);
		$this->BarDiagram(190, 70, $data_r, '%l : %v (%p)', array(255,175,100));
		$this->SetXY($valX, $valY + 80);
		$this->AddPage('L','Legal');
		
		
		
		$this->SetFont('Arial', 'BIU', 12);
		$this->Ln(8);
		$this->Cell(0, 5, 'ANÁLISIS DE FALLAS POR GRUPO', 0, 1);
		$this->Ln(8);
		$this->BarDiagram(190, 70, $data_f, '%l : %v (%p)', array(255,175,100));
		$this->SetXY($valX, $valY + 80);
		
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
	$pdf->SetMargins(10,20,10);
	$pdf->AddPage('L','Legal');
	$pdf->FancyTable($header,$grado);
	$pdf->Output();
}
?>