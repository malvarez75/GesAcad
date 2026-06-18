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
	var $niv;
	var $nombre_grado;
	var $aux_gru;
	var $dir_cur;
	var $ult_dir_cur;
	var $imp_head;

	function Header()
	{
		if($this->imp_head==true){
			@session_start();
			$ano=$_SESSION['ano_lec'];
			$obj_sou= new sources();
		    //Logo
		    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',30,5,25);
			$titulo="ESTUDIANTES POR GRADO ".$ano;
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
	    	$this->Ln(3);
			$this->SetFont('helvetica','B',10);
			$this->SetFillColor(240,240,240);
			$this->Cell(25,5,'AÑO',1,0,'L',true);
			$this->Cell(20,5,$ano,1,0,'L',false);
			$this->Cell(30,5,'GRUPO',1,0,'L',true);
			$this->Cell(0,5,$this->gru,1,1,'L',false);
			$this->Cell(10,4,'N°','LTR',0,'C',true);
			$this->Cell(25,4,'CÓD','LTR',0,'C',true);
			$this->Cell(95,4,'NOMBRE','LTR',0,'C',true);
			$this->Cell(25,4,'Folio','LTR',0,'C',true);
			$this->Cell(0,4,'Matrícula','LTR',1,'C',true);
			$this->SetFont('helvetica','',10);
		}
	}

	//Pie de página
	function Footer()
	{
		if($this->imp_head==true){
		    //Número de páginaS
			date_default_timezone_set("America/Bogota");
			$hor=date('H:i', time());
			$fec=date('Y-m-d', time());	
		    //Posición: a 1,5 cm del final
		    $this->SetY(-15);
		    //Arial italic 8
		    $this->SetFont('Arial','I',8);
		    //Número de página
		    $this->SetTextColor(0);
		    if($this->ult_dir_cur==""){
		    	$this->ult_dir_cur=$this->dir_cur;
		    }
		    $this->Cell(80,4,'Director(a) de Curso: '.$this->ult_dir_cur,'T',0,'L');
		    $this->Cell(0,4,'Fecha de impresión: '.$fec." hora: ".$hor,'T',1,'R');
		    if($this->aux_gru!=$this->gru){
	    		$this->ult_dir_cur=$this->dir_cur;
	    	}//Número de páginaS
		    $this->Cell(0,3,'Página '.$this->PageNo().'/{nb}',0,1,'C');
		}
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

		$obj_bd = new data();
		$obj_bd->bd_consultar("SELECT gru, cod_est, ape_est, nom_est, fol_mat, fol_lib_val, fec_can FROM m10t WHERE (mat='1') ORDER BY CAST(niv AS SIGNED), gru, ape_est, nom_est");
		if ($obj_bd->numregistros>0)
		{
			$this->SetFillColor(219,247,223);
			$this->SetFont('helvetica','',10);
			$i=1;
			$fondo=false;
			$this->aux_gru="";
			$this->dir_cur="";
			$this->ult_dir_cur="";
			$l=1;
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$this->gru=$registro[0];
				$cod_est=$registro[1];
				$ape_est=utf8_decode($registro[2]);	
				$nom_est=utf8_decode($registro[3]);
				$fol_mat=$registro[4];
				$fol_lib_val=$registro[5];
				$fec_ret="";
				if($registro[6]!="0000-00-00"){
					$fec_ret=date("d-m-Y",strtotime($registro[6]));
				}

				if($this->aux_gru!=$this->gru){
					if($this->aux_gru!=""){
						$this->Cell(0,5,"  ",'T',1,'R',false);
					}
					$obj_bd1 = new data();
					$obj_bd1->bd_consultar("SELECT gru, nom_pro, ape_pro FROM (m03t INNER JOIN m02t ON m03t.ced_pro=m02t.ced_pro) WHERE gru='{$this->gru}'");
					if ($obj_bd1->numregistros>0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						$ape_pro=utf8_decode($registro1['ape_pro']);	
						$nom_pro=utf8_decode($registro1['nom_pro']);	
						$this->dir_cur=$nom_pro." ".$ape_pro;
					}
					$this->AddPage('P','Letter');
					$this->aux_gru=$this->gru;
					$l=1;
				}
				$enlace = "../uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/matricula/".$ano."/hoja_matricula.pdf";
				if(!file_exists($enlace)){
					$enlace = "../uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/matricula/".$ano."/hoja_matricula.jpg";
					if(!file_exists($enlace)){
						$enlace = "../uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/matricula/".$ano."/hoja_matricula.jpeg";
						if(!file_exists($enlace)){
							$enlace = "../uploads/".$_SESSION['ie']."/estudiantes/".$cod_est."/matricula/".$ano."/hoja_matricula.docx";
						}
					}
				}
				$this->Cell(10,4,$l,'LR',0,'C',$fondo);
				$this->Cell(25,4,$cod_est,'LR',0,'C',$fondo,$enlace);
				$this->Cell(95,4,$ape_est." ".$nom_est,'LR',0,'L',$fondo,$enlace);
				$this->Cell(25,4,$fol_mat,'LR',0,'R',$fondo);
				$this->Cell(0,4,$fol_mat,'LR',1,'R',$fondo);
				$fondo=!$fondo;
				$i+=1;
				$l+=1;				
			}
			$this->Cell(0,5,"  ",'T',1,'R',false);
		}
		
	}
}
//Creación del objeto de la clase heredada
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
	$pdf->gru=$var_cp[0];

	$obj_src = new sources ();
	$pdf->per=4;
	$g1=explode("-", $pdf->gru);


	$pdf->niv=$g1[0];
	$obj_bd1 = new data();
	$obj_bd1->bd_base_gen();
	$obj_bd1->bd_consultar("SELECT * from m27t WHERE (niv='{$pdf->niv}')");
	if ($obj_bd1->numregistros > 0)
	{
		$registro1 = $obj_bd1->bd_extraer();
		$val=$registro1['val'];
		if($val<0){
			$pdf->niv="_".abs($val);
		}
		$pdf->nombre_grado=utf8_decode($registro1['des']);
	}
	$pdf->rea_cie_are="";
	$pdf->rea_cie_asi="";
	$obj_bd3 = new data ();
	$obj_bd3->bd_consultar("SELECT * FROM m08t WHERE (per='$pdf->per') and (gru='$pdf->gru')");
	if ($obj_bd3->numregistros > 0){
		$registro3 = $obj_bd3->bd_extraer();
		$pdf->rea_cie_are=$registro3['rea_cie_are'];
		$pdf->rea_cie_asi=$registro3['rea_cie_asi'];
	}else{
		if($coo!="1"){
			$pdf->rea_cie_are="NO";
			$pdf->rea_cie_asi="NO";
		}
	}
	$obj_bd5 = new data ();
	if($pdf->niv>0){		
		$obj_bd5->bd_consultar("SELECT gru, m04t.cod, m04t.des, cod_asi, m05t.des, m05t.n".$pdf->niv." FROM ((v10t_".$pdf->per." INNER JOIN m05t ON v10t_".$pdf->per.".cod_asi=m05t.cod) INNER JOIN m04t ON m04t.cod=m05t.cod_are) WHERE (gru='$pdf->gru') GROUP BY gru, m04t.cod, m04t.des, cod_asi, m05t.des, m05t.n".$pdf->niv." ORDER BY m04t.cod, m05t.cod");
	}else{
		$obj_bd5->bd_consultar("SELECT m05t.id, m04t.cod, m04t.des, m05t.cod, m05t.des, m05t.n".$pdf->niv." FROM (m05t INNER JOIN m04t ON m04t.cod=m05t.cod_are) WHERE (m05t.n".$pdf->niv."<>'0') GROUP BY m04t.cod, m04t.des, m05t.cod, m05t.des, m05t.n".$pdf->niv." ORDER BY m04t.cod, m05t.cod");
	}
	if ($obj_bd5->numregistros>0)
	{			
		$i1=0;  //indice de los registros
		$j1=-1;  //indice del área
		$k1=0;  //indice de la asignatura
		$aux_are="";
		while($i1<$obj_bd5->numregistros){
			$registro5 = $obj_bd5->bd_extraer();
			if($aux_are!=$registro5[1]){
				$aux_are=$registro5[1];
				$j1++;
				$pdf->mat_are[$j1]=$registro5[1];
				$pdf->mat_des_are[$j1]=utf8_decode($registro5[2]);
				$pdf->mat_por[$j1]=0;
				$k1=0;
			}
			
				$pdf->mat_asi[$j1][$k1]=$registro5[3];
				$pdf->mat_des_asi[$j1][$k1]=utf8_decode($registro5[4]);
				$pdf->mat_ih[$j1][$k1]=$registro5[5];
				$k1++;
			
			$i1++;
		}
	}
	
	$header=array('','');
	$pdf->AliasNbPages();
	$pdf->SetMargins(30,10,10);
	$pdf->imp_head=true;
	$pdf->FancyTable($header,$grado);
	$pdf->Output();
}
?>