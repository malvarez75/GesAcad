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
	function FancyTable($header,$gr)
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];

		$obj_fun= new functions();
		$obj_sou= new sources();
		
		$id=$_REQUEST['id'];

		$obj_bd = new data ();
		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();


		$mat_cod_est="";
		$mat_cod_est=array();
		$obj_bd->bd_consultar("SELECT * FROM m10t WHERE (id='$id') and (mat='1')");
		if ($obj_bd->numregistros > 0){
			$registro = $obj_bd->bd_extraer();
			$cod_est=$registro['cod_est'];
			$mat_cod_est[]=$registro['cod_est'];

			if($_REQUEST['h']=='1'){
				$obj_bd->bd_consultar("SELECT * FROM m17t WHERE (cod_est='$cod_est')");
				if ($obj_bd->numregistros > 0){
					$i=0;
					while($i<$obj_bd->numregistros){
						$registro = $obj_bd->bd_extraer();
						$cod_her=$registro['cod_her'];
						$mat_cod_est[]=$registro['cod_her'];

						$i++;
					}
				}
			}
		}

		if($mat_cod_est!=""){
			$y=$this->GetY();
			$this->Image('../img/logos_'.$_SESSION['ie'].'/logo_certificado.png',30,30,20);
			$reg_sgc="";
			$nom_arc=basename( __FILE__ );
			$obj_bd2 = new data ();
		    $obj_bd2->bd_base_gen();
			$obj_bd2->bd_consultar("SELECT * from c03t where (ins='{$_SESSION['ie']}') and (nom_arc='".basename( __FILE__ )."') AND (pla='0')");
			if ($obj_bd2->numregistros>0)
			{
				$registro2=$obj_bd2->bd_extraer();
				$reg_sgc=$registro2['reg_sgc'];
			}
			$this->SetFont('helvetica','B',10);
			$this->SetY(42);
			$this->Cell(40,5,$reg_sgc,0,1,'C');
			date_default_timezone_set("America/Bogota");
			$hor=date('h:i', time());
			$fec=date('Y-m-d', time());

		    //Título
		    $this->SetY($y);
		    $this->Cell(50,4,'',0,0,'L');
		    $this->SetFont('helvetica','',10);
		    $this->Cell(0,4,'No. Registro DANE '.$obj_sou->dane.' '.$obj_sou->reg_se,0,1,'R');
		    $this->Ln(8);
		    $this->SetFont('helvetica','B',10);
		    $this->Cell(50,4,'',0,0,'L');
		    $this->Cell(50,4,'',0,0,'L');
		    $this->Ln(32);
		    $this->SetFont('helvetica','',10);
		    $texto="El suscrito Rector(a) del ".utf8_decode($obj_sou->nombre_plantel).", aprobado en ".utf8_decode($obj_sou->resolucion).", ".utf8_decode($obj_sou->licencia).".";
		    $this->MultiCell(0,4,$texto,0,'J');
		    $this->Ln(16); 
		    $this->SetFont('helvetica','B',10);
		    $this->Cell(0,4,'CERTIFICA',0,1,'C');
		    $this->SetFont('helvetica','',10);
			$this->Ln(16);
			$texto="Que ";

			for($i=0;$i<count($mat_cod_est);$i++){
				$obj_bd->bd_consultar("SELECT * FROM m10t WHERE (cod_est='{$mat_cod_est[$i]}') and (mat='1')");
				if ($obj_bd->numregistros > 0){
					$registro = $obj_bd->bd_extraer();
					$cod_est=$registro['cod_est'];
					$num_doc=$registro['num_doc'];
					$gru=$registro['gru'];		
					
					$g1=explode("-", $gru);
					$niv=$g1[0];

					$obj_bd1->bd_consultar("SELECT * from m27t WHERE (niv='{$g1[0]}')");
					if ($obj_bd1->numregistros > 0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						$nombre_grado=utf8_decode($registro1['des']);
						$val_niv=$registro1['val'];
					}
					if($val_niv<=0){
						$nivel='';
					}else{
						if($val_niv<=5){
							$nivel=' de Básica Primaria';
						}else{
							if($val_niv<=9){
								$nivel=' de Básica Secundaria';
							}else{
								$nivel=' de Educación Media';
							}
						}
					}

					$ape_est=uc_latin1(utf8_decode($registro['ape_est']));	
					$nom_est=uc_latin1(utf8_decode($registro['nom_est']));
					$gen=$registro['gen'];
					switch ($gen) {
						case 'M':
							$letra="o";
							break;
						case 'F':
							$letra="a";
							break;
					}
					$texto.=($nom_est).' '.($ape_est).", identificad".$letra." con documento número ".$num_doc.", con código de matrícula ".$cod_est." se encuentra matriculad".$letra." en este plantel educativo cursando el grado ".$nombre_grado.$nivel.", ";
				}
			}

			$texto.="para el año lectivo ".$ano.".";
	    	$this->MultiCell(0,4,$texto,0,'J');

			//$this->Cell(0,4,"",'T',1,'L');
			$this->Ln(20);
		    $this->SetFont('helvetica','I',10);
		    date_default_timezone_set("America/Bogota");
			$ano=date('Y', time());
			$mes=date('m', time());
			$dia=date('d', time());
		    if($obj_sou->direccion3!=""){
		    	$this->Cell(0,4,'Dado en '.utf8_decode($obj_sou->direccion3).', el '.$dia.' de '.$obj_fun->mes_texto($mes).' de '.$ano,0,1,'C');
		    }else{
		    	$this->Cell(0,4,'Dado en '.utf8_decode($obj_sou->direccion2).', el '.$dia.' de '.$obj_fun->mes_texto($mes).' de '.$ano,0,1,'C');		    	
		    }
		    $this->Ln(24);
		    $y=$this->GetY();
		    $filename='../img/logos_'.$_SESSION['ie'].'/firma_rep.png';
		    if(file_exists($filename)){
		    	$this->Image('../img/logos_'.$_SESSION['ie'].'/firma_rep.png',30,$y-13,60,15);
		    }
		    $car_rec = "Rector(a)";
			if(isset($_SESSION['car_rec'])){
				if($_SESSION['car_rec']!=''){
					$car_rec=$_SESSION['car_rec'];
				}
			}
		    $this->SetFont('helvetica','BI',10);
		    $this->Cell(70,4,$_SESSION['nom_rec'],'T',1,'L');
		    $this->SetFont('helvetica','I',10);
		    $this->Cell(85,4,$_SESSION['doc_rec'],0,1,'L');
		    $this->Cell(85,4,$car_rec,0,0,'L');
		    $this->Ln(16);
		    $this->SetFont('helvetica','I',8);
		    $this->Cell(0,4,'Documento válido por 15 días contados a partir de la fecha de expedición.',0,0,'L');

		}else{
			$this->SetFont('helvetica','B',10);
			$this->Cell(0,4,'EL ESTUDIANTE NO SE ENCUENTRA MATRICULADO PARA EL AÑO LECTIVO '.$_SESSION['ano_lec'],0,1,'C');
		}
	}
}
//Creación del objeto de la clase heredada
function uc_latin1 ($str) {
    $str = strtoupper(strtr($str, LATIN1_LC_CHARS, LATIN1_UC_CHARS));
    return strtr($str, array("ß" => "SS"));
}
@session_start();
$t=$_SESSION['ced_pro'];
$coo=$_SESSION['coo'];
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
	$id=$_REQUEST['id'];

	$obj_bd3 = new data ();
	$obj_bd3->bd_consultar("SELECT * FROM m10t WHERE (id='$id')");
	if ($obj_bd3->numregistros > 0){
		$registro3 = $obj_bd3->bd_extraer();
		$pdf->gru=$registro3['gru'];
		$cod_est=$registro3['cod_est'];
	}
	
	$header=array('','');
	$pdf->AliasNbPages();
	$pdf->SetMargins(30,30,30);
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable($header,$grado);
	$pdf->Output('I','Certificado_Matricula_'.$cod_est.'.pdf');
}
?>