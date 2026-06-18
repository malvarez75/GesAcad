<?php
@session_start();
define("LATIN1_UC_CHARS", "ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝ");
define("LATIN1_LC_CHARS", "àáâãäåæçèéêëìíîïðñòóôõöøùúûüý");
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
	var $mat_asi;
	var $mat_des_asi;
	var $mat_por;
	var $mat_are;
	var $mat_des_are;
	var $mat_ih;
	var $rea_cie_are;
	var $rea_cie_asi;
	var $per;
	var $gru;
	var $consulta;

	function Header()
	{
	    //Logo
	    
	    //Salto de línea
	    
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
	    $this->Cell(0,4,utf8_decode($obj_sou->direccion).", ".$obj_sou->direccion2.", email:".$obj_sou->ema_car,'T',1,'C');
	}
	
	function Rotate($angle,$x=-1,$y=-1)
	{ 
	    if($x==-1){$x=$this->x; }
	    if($y==-1){$y=$this->y; }
	    if($this->angle!=0){$this->_out('Q'); }
	    $this->angle=$angle;
	    if($angle!=0){
	        $angle*=M_PI/180; 
	        $c=cos($angle); 
	        $s=sin($angle); 
	        $cx=$x*$this->k; 
	        $cy=($this->h-$y)*$this->k; 

	        $this->_out(sprintf('q %.5f %.5f %.5f %.5f %.2f %.2f cm 1 0 0 1 %.2f %.2f cm',$c,$s,-$s,$c,$cx,$cy,-$cx,-$cy));
	    } 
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
		@session_start();
		$ano=$_SESSION['ano_lec'];
		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());
		$mes=date('m', time());

		$obj_fun= new functions();
		$obj_sou= new sources();
		
		$var_cp=explode(';',$_REQUEST['cp']);
		$cod_est=$var_cp[0];

		$obj_bd = new data ();
		$obj_bd->bd_base($obj_bd->bdatos_car);
		$obj_bd2 = new data ();
		$obj_bd2->bd_base($obj_bd2->bdatos_car);
		$obj_bd_acad = new data ();

		$obj_bd->bd_consultar("SELECT * from v01t where (cp1='{$cod_est}') ORDER BY id DESC");
		if ($obj_bd->numregistros>0){
			$registro=$obj_bd->bd_extraer();
			if($obj_bd->numregistros==1){
				if($registro['cp0']=="M"){
					if($registro['cp23']==0){
						goto no_datos;
					}else{
						if(($registro['cp23']==$registro['cp9']) or ($registro['cp23']==$registro['cp15'])){
							goto paz_salvo;
						}else{
							goto no_paz_salvo;
						}
					}
				}else{
					if(($registro['cp10']=='0') and ($registro['cp16']=='0')){
						goto paz_salvo;
					}else{
						goto no_paz_salvo;
					}
				}
			}
			$obj_bd->bd_consultar("SELECT * from v01t where (cp0!='M') and (cp1='{$cod_est}') and (cp4='$ano') and (cp5<='$mes') and ((cp10!='0') or (cp16!='0'))");
			if ($obj_bd->numregistros==0){
paz_salvo:
				$y=$this->GetY();
				$this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',160,20,25);
				$reg_sgc="";
				$nom_arc=basename( __FILE__ );
				
			    $obj_bd2->bd_base_gen();
				$obj_bd2->bd_consultar("SELECT * from c03t where (ins='{$_SESSION['ie']}') and (nom_arc='".basename( __FILE__ )."') AND (pla='0')");
				if ($obj_bd2->numregistros>0)
				{
					$registro2=$obj_bd2->bd_extraer();
					$reg_sgc=$registro2['reg_sgc'];
				}
				$this->SetFont('helvetica','B',12);
				$this->SetY(42);
				$this->Cell(40,5,$reg_sgc,0,1,'C');
				
				
			    $this->SetY($y);
			    $this->Cell(0,5,utf8_decode($obj_sou->nombre_plantel),0,1,'C');
			    $this->Ln();
			    $this->Cell(0,5,utf8_decode($obj_sou->nit),0,1,'C');
			    $this->Ln(20);
			    $this->Cell(0,5,'PAZ Y SALVO',0,1,'C');
			    $this->Cell(0,5,'AÑO '.$ano,0,1,'C');
			    $this->Ln(20);
			    $this->Cell(0,5,'CERTIFICA QUE:',0,1,'C');
			    $this->Ln(20);
				$this->SetFont('helvetica','',11);
			    
				$obj_bd_acad->bd_consultar("SELECT * FROM m10t WHERE (cod_est='$cod_est')");
				if ($obj_bd_acad->numregistros > 0){
					$registro = $obj_bd_acad->bd_extraer();
					$num_doc_est=$registro['num_doc'];
					$tip_doc_est=$registro['tip_doc'];
					$gru=$registro['gru'];
					$gen=$registro['gen'];
					switch ($gen) {
						case 'M':
							$letra="o";
							break;
						case 'F':
							$letra="a";
							break;
					}

					$nom=utf8_decode(($registro['ape_est']));
					if($registro['nom_est']!=''){$nom.=' '.utf8_decode(($registro['nom_est']));}

					$mat_niv =explode("-",$gru);

					$obj_bd2->bd_consultar("SELECT * from m25t where (cod='$tip_doc_est')");
					if ($obj_bd2->numregistros>0){
						$r2 = $obj_bd2->bd_extraer();
						$tip_doc_est=$r2['des'];
					}

					$obj_bd2->bd_consultar("SELECT * from m27t where (niv='{$mat_niv[0]}')");
					if ($obj_bd2->numregistros>0){
						$r2 = $obj_bd2->bd_extraer();
						$grupo=utf8_decode($r2['des'])."-".$mat_niv[1];
					}
				}
				$obj_bd_acad->bd_consultar("SELECT * FROM m11t WHERE (cod_est='$cod_est')");
				if ($obj_bd_acad->numregistros > 0){
					$registro3 = $obj_bd_acad->bd_extraer();
					$num_doc_res=$registro3['ced'];
					$tip_doc_res=$registro3['tip_doc'];
					switch ($tip_doc_res) {
						case 'CC':
							$tip_doc_res="Cédula de Ciudadanía";
							break;
						case 'CE':
							$tip_doc_res="Cédula de Extranjería";
							break;
						case 'PA':
							$tip_doc_res="Pasaporte";
							break;
						case 'OT':
							$tip_doc_res="Documento";
							break;
					}
					
					$nom_res=utf8_decode(($registro3['nom1']));
					if($registro3['nom2']!=''){$nom_res.=' '.utf8_decode(($registro3['nom2']));}
					$nom_res.=' '.utf8_decode(($registro3['ape1']));
					if($registro3['ape2']!=''){$nom_res.=' '.utf8_decode(($registro3['ape2']));}
				}

				$texto = $nom_res.", identificado(a) con ".$tip_doc_res." número ".$num_doc_res.", hasta la fecha se encuentra a PAZ Y SALVO con las obligaciones financieras adquiridas con la institución, del estudiante ".$nom." con código de estudiante ".$cod_est." del grado ".$grupo." e identificad".$letra." con ".$tip_doc_est." número ".$num_doc_est.".";
				$this->MultiCell(0,5,$texto,0,'J');
				$this->Ln(20);
			    $this->SetFont('helvetica','I',10);
			    date_default_timezone_set("America/Bogota");
				$ano=date('Y', time());
				$mes=date('m', time());
				$dia=date('d', time());
			    $this->Cell(0,4,'Dado en '.utf8_decode($obj_sou->ciudad).', el '.$dia.' de '.$obj_fun->mes_texto($mes).' de '.$ano,0,1,'L');
			    $this->Ln(24);
			    $y=$this->GetY();
			    $filename='../img/logos_'.$_SESSION['ie'].'/firma_aux_car.png';
			    if(file_exists($filename)){
			    	$this->Image('../img/logos_'.$_SESSION['ie'].'/firma_aux_car.png',30,$y-8,30,8);
			    }
			    $this->SetFont('helvetica','I',10);
			    $this->Cell(85,6,'Aux. de Recaudo y Cartera','T',1,'L');
			}else{
no_paz_salvo:				
				$this->SetFont('helvetica','BI',24);
			    $this->Cell(0,6,'NO SE ENCUENTRA A PAZ Y SALVO',0,1,'C');
			}
		}else{
no_datos:
			$this->SetFont('helvetica','BI',24);
			$this->Cell(0,6,'AÚN NO POSEE CUENTAS PARA GENERAR UN PAZ Y SALVO',0,1,'C');
		}
	}
}
//Creación del objeto de la clase heredada
function uc_latin1 ($str) {
    $str = strtoupper(strtr($str, LATIN1_LC_CHARS, LATIN1_UC_CHARS));
    return strtr($str, array("ß" => "SS"));
}
@session_start();
$t=$_SESSION['ced'];
if($t=="")
{
	session_unset();
	echo "<script>window.location='index.php'</script>";
}
else
{
	set_time_limit(0);
	
	$pdf=new PDF();

	$var_cp=explode(";",$_REQUEST['cp']);
	$cod_est=$var_cp[0];
	
	$header=array('','');
	$pdf->AliasNbPages();
	$pdf->SetMargins(30,30,30);
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable();
	$pdf->Output('I','Paz_y_Salvo_'.$cod_est.'.pdf');
}
?>