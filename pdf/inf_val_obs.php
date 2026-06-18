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
function Header()
{
	@session_start();
	$obj_sou= new sources();
    //Logo
    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',30,15,25);
	    //Arial bold 8
    $this->SetFont('times','B',14);
    //Movernos a la derecha
    //Título
	date_default_timezone_set("America/Bogota");
	$ano=date('Y', time());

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
	$this->Cell(0,5,'OBSERVACIONES '.$ano,0,1,'C');
	$this->Ln(5);
	$this->SetFont('times','B',10);
	
	$var_cp=explode(";",$_REQUEST['cp']);
	$gru=$var_cp[0];
	$per=$var_cp[1];
	$asi=$var_cp[2];
	
	$obj_bd = new data ();
	$obj_bd->bd_consultar("SELECT * from m05t where (cod='$asi')");
	if ($obj_bd->numregistros>0)
	{
		$registro = $obj_bd->bd_extraer();
		$des=utf8_decode($registro['des']);	
	}
	$this->SetFillColor(215,217,215);
	$this->Cell(15,5,'Grupo',1,0,'L',TRUE);
	$this->Cell(10,5,$gru,1,0,'L');
	$this->SetFillColor(215,217,215);
	$this->Cell(20,5,'Bimestre',1,0,'L',TRUE);
	$this->Cell(5,5,$per,1,0,'L');
	$this->Cell(20,5,'Asignatura',1,0,'L',TRUE);
	$this->Cell(0,5,$des,1,1,'L');
	$this->SetFillColor(215,217,215);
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
    $obj_fun= new functions();
	$var_cp=explode(";",$_REQUEST['cp']);
	$gru=$var_cp[0];
	$per=$var_cp[1];
	$asi=$var_cp[2];

	$ano=date('Y', time());

	$obj_bd = new data ();
	$obj_bd->bd_consultar("Select cod_est, ape_est, nom_est from m10t where (gru='$gru') and (can='') and (mat='1') order by ape_est, nom_est");
	if ($obj_bd->numregistros>0)
	{
		$i=1;
		while ($i<=($obj_bd->numregistros))
		{
			$registro = $obj_bd->bd_extraer();
			$cod_est=$registro['cod_est'];
			$ape_est=utf8_decode($registro['ape_est']);
			$nom_est=utf8_decode($registro['nom_est']);

			$this->SetFillColor(250,182,131);
			$this->SetFont('times','B',10);
			$this->MultiCell(0,5,$cod_est." - ".$ape_est." ".$nom_est,1,'L',TRUE);
			$this->SetFillColor(255,255,255);
			$this->SetFont('times','',10);

			$anc_obs=96;
			$acu=0;
			$obj_bd3 = new data ();
			$obj_bd3->bd_consultar("SELECT v05t.des, v05t.ind_des, val_not, v05t.por FROM (v10t_".$per." INNER JOIN v05t ON v10t_".$per.".id_not=v05t.id) WHERE (cod_est='$cod_est') and (v10t_".$per.".cod_asi='$asi') order by v05t.ind_des");
			if($obj_bd3->numregistros>0){
				$anc_obs=48;
				$j=0;
				$sum_not=0;
				$acu=0;
				$tot_not=0;						
				$registro3 = $obj_bd3->bd_extraer();
				$ind_des=$registro3['ind_des'];
				$aux_ind=$ind_des;
				$por=$registro3['por'];
				$val_not=($registro3['val_not']);
				if($_SESSION['not_por']==""){ 
					$acu+=($val_not*$por/100);
					$sum_not+=($val_not*$por);
					$num_not+=$por;
				}else{
					$acu+=$val_not;
					$sum_not+=$val_not;
					$num_not++;
					$tot_not++;
				}
				$j++;
				while ($j<$obj_bd3->numregistros){	
					$registro3 = $obj_bd3->bd_extraer();
					$ind_des=$registro3['ind_des'];
					if($aux_ind!=$ind_des){
						$pro_not=$obj_fun->redondear($sum_not/$num_not,1);						
						if($asi!="99"){
							$obj_bd4 = new data ();
							if($pro_not==1){
								$obj_bd4->bd_consultar("SELECT val, fra, v38t.ind_des FROM (v13t INNER JOIN v38t ON v13t.ind_des=v38t.cod) WHERE (v13t.ind_des='$ind_des') and (val='1')");
							}else{
								if($pro_not<=$_SESSION['des_baj']){
									$obj_bd4->bd_consultar("SELECT val, fra, v38t.ind_des FROM (v13t INNER JOIN v38t ON v13t.ind_des=v38t.cod) WHERE (v13t.ind_des='$ind_des') and (val='{$_SESSION['des_baj']}')");
								}else{
									if($pro_not<=$_SESSION['des_bas']){
										$obj_bd4->bd_consultar("SELECT val, fra, v38t.ind_des FROM (v13t INNER JOIN v38t ON v13t.ind_des=v38t.cod) WHERE (v13t.ind_des='$ind_des') and (val='{$_SESSION['des_bas']}')");
									}else{
										if($pro_not<=$_SESSION['des_alt']){
											$obj_bd4->bd_consultar("SELECT val, fra, v38t.ind_des FROM (v13t INNER JOIN v38t ON v13t.ind_des=v38t.cod) WHERE (v13t.ind_des='$ind_des') and (val='{$_SESSION['des_alt']}')");
										}else{
											if($pro_not<=$_SESSION['des_sup']){
												$obj_bd4->bd_consultar("SELECT val, fra, v38t.ind_des FROM (v13t INNER JOIN v38t ON v13t.ind_des=v38t.cod) WHERE (v13t.ind_des='$ind_des') and (val='{$_SESSION['des_sup']}')");
											}													
										}
									}											
								}
							}
							if($obj_bd4->numregistros>0){
								$registro4 = $obj_bd4->bd_extraer();
								$fra=utf8_decode(trim($registro4['fra']));
								$ind_mod=utf8_decode(trim($registro4[2]));
								$p_l_tem=substr($ind_mod, 0,1);
								$p_l_tem=strtolower($p_l_tem);
								$cad_tem=substr($ind_mod, 1);
								$ind_mod =$p_l_tem.$cad_tem;
								$frase=$ind_fas." ".$fra." ".$ind_mod;
								$this->MultiCell(0,5,$frase,1,'J',TRUE);
							}
						}
						$sum_not=0;
						$num_not=0;
						$aux_ind=$ind_des;
					}
					$val_not=($registro3['val_not']);
					$por=$registro3['por'];
					if($_SESSION['not_por']==""){ 
						$acu+=($val_not*$por/100);
						$sum_not+=($val_not*$por);
						$num_not+=$por;
					}else{
						$acu+=$val_not;
						$sum_not+=$val_not;
						$num_not++;
						$tot_not++;
					}
					$j++;
				}
				$pro_not=$obj_fun->redondear($sum_not/$num_not,1);
				if($asi!="99"){
					$obj_bd4 = new data ();
					if($pro_not==1){
						$obj_bd4->bd_consultar("SELECT val, fra, v38t.ind_des FROM (v13t INNER JOIN v38t ON v13t.ind_des=v38t.cod) WHERE (v13t.ind_des='$ind_des') and (val='1')");
					}else{
						if($pro_not<=$_SESSION['des_baj']){
							$obj_bd4->bd_consultar("SELECT val, fra, v38t.ind_des FROM (v13t INNER JOIN v38t ON v13t.ind_des=v38t.cod) WHERE (v13t.ind_des='$ind_des') and (val='{$_SESSION['des_baj']}')");
						}else{
							if($pro_not<=$_SESSION['des_bas']){
								$obj_bd4->bd_consultar("SELECT val, fra, v38t.ind_des FROM (v13t INNER JOIN v38t ON v13t.ind_des=v38t.cod) WHERE (v13t.ind_des='$ind_des') and (val='{$_SESSION['des_bas']}')");
							}else{
								if($pro_not<=$_SESSION['des_alt']){
									$obj_bd4->bd_consultar("SELECT val, fra, v38t.ind_des FROM (v13t INNER JOIN v38t ON v13t.ind_des=v38t.cod) WHERE (v13t.ind_des='$ind_des') and (val='{$_SESSION['des_alt']}')");
								}else{
									if($pro_not<=$_SESSION['des_sup']){
										$obj_bd4->bd_consultar("SELECT val, fra, v38t.ind_des FROM (v13t INNER JOIN v38t ON v13t.ind_des=v38t.cod) WHERE (v13t.ind_des='$ind_des') and (val='{$_SESSION['des_sup']}')");
									}													
								}
							}											
						}
					}
					if($obj_bd4->numregistros>0){
						$registro4 = $obj_bd4->bd_extraer();
						$fra=utf8_decode(trim($registro4['fra']));
						$ind_mod=utf8_decode(trim($registro4[2]));
						$p_l_tem=substr($ind_mod, 0,1);
						$p_l_tem=strtolower($p_l_tem);
						$cad_tem=substr($ind_mod, 1);
						$ind_mod =$p_l_tem.$cad_tem;
						$frase=$ind_fas." ".$fra." ".$ind_mod;
						$this->MultiCell(0,5,$frase,1,'J',TRUE);
					}
				}
				$texto.="
				</ul>";
			}
			$acu=$obj_fun->redondear($acu,1);
			$this->SetFillColor(255,255,255);
			$this->SetFont('times','',10);
			$id="0";
			$obs="";
			$obj_bd4 = new data ();
			$obj_bd4->bd_consultar("Select id, obs from v14t_".$per." where (cod_est='$cod_est') and (cod_asi='$asi')");
			if($obj_bd4->numregistros>0){
				$registro4 = $obj_bd4->bd_extraer();
				$id=$registro4['id'];
				$obs=utf8_decode($registro4['obs']);
				$this->MultiCell(0,5,$obs,1,'J');
			}
			
			$i+=1;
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
	$header=array('','');
	//Carga de datos
	$pdf->AliasNbPages();
	$pdf->SetMargins(20,20,20);
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable($header,$grado);
	$pdf->Output();
}
?>