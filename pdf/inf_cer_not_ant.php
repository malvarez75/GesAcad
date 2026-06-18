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

	function Header()
	{
	    //Logo
	    
	    //Salto de línea
	    
	}

	//Pie de página
	function Footer()
	{
	    //Número de páginaS
	    $this->SetY(-15);
	    //Arial italic 8
	    $this->SetFont('Arial','I',8);
	    $this->Cell(0,3,'Página '.$this->PageNo().'/{nb}',0,1,'C');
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
		$obj_bd->bd_consultar("SELECT * FROM m10t WHERE (id='$id')");
		if ($obj_bd->numregistros > 0){
			$registro = $obj_bd->bd_extraer();
			$gru=$registro['gru'];		
			$per=5;
			$g1=explode("-", $gru);
			$niv=$g1[0];

			$obj_bd1 = new data();
			$obj_bd1->bd_base_gen();
			$obj_bd1->bd_consultar("SELECT * from m27t WHERE (niv='{$g1[0]}')");
			if ($obj_bd1->numregistros > 0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$nombre_grado=utf8_decode($registro1['des']);
			}

			$cod_est=$registro['cod_est'];
			$ape_est=utf8_decode($registro['ape_est']);	
			$nom_est=utf8_decode($registro['nom_est']);
			$gen=$registro['gen'];
			switch ($gen) {
				case 'M':
					$letra="O";
					break;
				case 'F':
					$letra="A";
					break;
			}

			$this->Image('../img/logos_'.$_SESSION['ie'].'/logo_certificado.png',5,5,40,($obj_sou->logo_height/$obj_sou->logo_width*40));
			date_default_timezone_set("America/Bogota");
			$hor=date('h:i', time());
			$fec=date('Y-m-d', time());

		    //Título
		    $this->SetFont('helvetica','B',10);
		    $this->Cell(50,4,'',0,0,'L');
		    $this->Cell(50,4,'CERTIFICADO No.',0,0,'L');
		    $this->SetFont('helvetica','',10);
		    $this->Cell(0,4,'Dane 366001000742S:E: 30306',0,1,'R');
		    $this->Ln();
		    $this->Cell(50,4,'',0,0,'L');
		    $texto="El suscrito Rector y Secretaria del ".$obj_bd->title.", aprobado en Básica Primaria por resolución N° 1766 de marzo de 1985 y Básica Secundaria y Educación Media resolución N° 12803 de 9 septiembre de 1988. Resolución Licencia de Funcionamiento N° 2545 del 28 de noviembre de 2002.";
		    $this->MultiCell(0,4,$texto,0,'J');
		    $this->Ln();
		    $this->Cell(50,4,'',0,0,'L');
		    $this->Cell(35,4,'CERTIFICAN QUE ',0,0,'L');
		    $this->SetFont('helvetica','B',10);
		    $this->Cell(80,4,mb_strtoupper($nom_est).' '.mb_strtoupper($ape_est),0,0,'L');
		    $this->Cell(0,4,$cod_est,0,1,'R');
			$this->SetFont('helvetica','',10);
			$this->Ln();

			$pro="";
			$obj_bd4 = new data ();
			$obj_bd4->bd_consultar("SELECT * FROM v20t WHERE (cod_est='{$cod_est}')");
			if($obj_bd4->numregistros>0){
				$registro4 = $obj_bd4->bd_extraer();
				$pro=$registro4['pro'];
			}
			if($pro=="1"){
				$texto_prom="Y según los resultados obtenidos FUE PROMOVID".$letra.".";
			}else{
				$texto_prom="Y según los resultados obtenidos NO FUE PROMOVID".$letra.".";
			}

			$texto="Durante el año ".$ano." cursó en este plantel las asignaturas correspondientes al grado ".$nombre_grado.", con la intensidad horaria y las valoraciones que aquí se anotan. ".$texto_prom;
		    $this->MultiCell(0,4,$texto,0,'J');
			$this->Ln();
			$this->SetFillColor(0,0,0);
			$this->SetTextColor(255,255,255);
			$this->SetFont('helvetica','B',10);
			$this->Cell(120,4,"ÁREA / Asignatura",'LTBR',0,'C',true);
			$this->Cell(10,4,"I.H.S.",'TRB',0,'C',true);
			$this->Cell(10,4,"Nota",'TRB',0,'C',true);
			$this->Cell(0,4,"ESCALA NACIONAL",'TRB',1,'C',true);
			$this->SetFont('helvetica','',10);
			$this->SetFillColor(172,172,172);
			$this->SetTextColor(0,0,0);
			$sp=0;
			$n_a=0;
			$mat_are_rep=array();			
			for($j=0;$j<count($this->mat_are);$j++){
				$cod_are=$this->mat_are[$j];
				$des_are=mb_strtoupper($this->mat_des_are[$j]);
				$def_are=0;
				$acu=0;
				$tot_not=0;				
				
				for($i1=1;$i1<=4;$i1++){
					$obj_bd2 = new data ();
					$obj_bd2->bd_consultar("SELECT cod_est, val_not, por_acu FROM v17t_".$i1." WHERE (cod_are='$cod_are') and (cod_est='{$obj_fun->encrypt($cod_est)}') and (val_not<>'')");
					if ($obj_bd2->numregistros > 0){
						$registro2=$obj_bd2->bd_extraer();
						$val_not=$obj_fun->decrypt($registro2["val_not"]);
						if($val_not!=""){
							$acu+=$val_not;
							$tot_not++;
						}
					}
				}
				if($tot_not!=0){
					$def_are=$obj_fun->redondear($acu/$tot_not,1);
					$sp+=$def_are;
					$n_a++;
				}else{
					$def_are=0;
				}
				if($cod_are!='16'){
					$sp+=$def_are;
					$n_a++;
				}
				$obj_bd4 = new data ();
				$obj_bd4->bd_consultar("SELECT * FROM v19t WHERE (cod_est='{$obj_fun->encrypt($cod_est)}') and (cod_are='$cod_are')");
				if($obj_bd4->numregistros>0){
					$registro4 = $obj_bd4->bd_extraer();
					$def_are=$obj_fun->decrypt($registro4['val_not']);
					$mat_are_rep[]=$des_are;
				}
				$this->SetFont('helvetica','BI',10);
				$this->Cell(120,4,$des_are,'LR',0,'R',true);
				$this->Cell(10,4,"",'R',0,'C',true);
				
				if($def_are<=$_SESSION['des_baj']){
					if($def_are==0){
						$this->Cell(10,4,"",'R',0,'R',true);
					}else{
						$this->Cell(10,4,$def_are,'R',0,'R',true);
					}				
				}else{
					$this->Cell(10,4,$def_are,'R',0,'R',true);
				}
				if($def_are<=$_SESSION['des_baj']){
					$this->Cell(0,4,"DESEMPEÑO BAJO",'R',1,'L',true);
				}elseif($def_are<=$_SESSION['des_bas']){
					$this->Cell(0,4,"DESEMPEÑO BÁSICO",'R',1,'L',true);
				}elseif($def_are<=$_SESSION['des_alt']){
					$this->Cell(0,4,"DESEMPEÑO ALTO",'R',1,'L',true);
				}else{
					$this->Cell(0,4,"DESEMPEÑO SUPERIOR",'R',1,'L',true);							
				}
				$this->SetFont('helvetica','',10);
				for($k=0;$k<(count($this->mat_asi[$j])-1);$k++){
					$des_asi=$this->mat_des_asi[$j][$k];
					$ih=$this->mat_ih[$j][$k];
					$this->Cell(120,4,$des_asi,'LR',0,'R');
					$this->Cell(10,4,$ih,'R',0,'C');
					$this->Cell(10,4,"",'R',0,'R');
					$this->Cell(0,4,"",'R',1,'L');
				}
				$des_asi=$this->mat_des_asi[$j][$k];
				$ih=$this->mat_ih[$j][$k];
				$this->Cell(120,4,$des_asi,'LR',0,'R');
				$this->Cell(10,4,$ih,'R',0,'C');
				$this->Cell(10,4,"",'R',0,'R');
				$this->Cell(0,4,"",'R',1,'L');
			}
			$this->Cell(0,4,"",'T',1,'L');
			if(count($mat_are_rep)>0){
				$fra="";
				for($j=0;$j<(count($mat_are_rep)-1);$j++){
					$fra.=$mat_are_rep[$j].", ";
				}
				if($fra!=""){
					$fra="* Realizó recuperación de ".$fra;
					$fra=substr($fra,0,strlen($fra)-2);
					$pri_let=strtoupper(substr($mat_are_rep[count($mat_are_rep)-1],0,1));
					switch ($pri_let) {
						case 'I':
							$fra.=" e ";
							break;
						default:
							$fra.=" y ";
							break;
					}
				}else{
					$fra="* Realizó recuperación de ";
				}
				$fra.=$mat_are_rep[count($mat_are_rep)-1].".";
				$this->SetFont('helvetica','B',8);
				$this->MultiCell(0,4,$fra,'T','J');
			}
			$this->SetFont('helvetica','',8);
			$texto="Según el Sistema Institucional de Evaluación del Estudiante Calasancio (SIEEC), la promoción al siguiente nivel, depende de la aprobación de la totalidad de las áreas cursadas, éstas a su vez están compuestas por asignaturas.";
		    $this->MultiCell(0,4,$texto,'T','J');
			$texto="Para la aprobación de un área, se realiza un promedio ponderado entre las asignaturas que la conforman, teniendo en cuenta la intensidad horaria de las mismas.";
		    $this->MultiCell(0,4,$texto,'B','J');
		    $this->SetFont('helvetica','I',10);
		    date_default_timezone_set("America/Bogota");
			$ano=date('Y', time());
			$mes=date('m', time());
			$dia=date('d', time());
		    $this->Cell(0,4,'Pereira, '.$dia.' de '.$obj_fun->mes_texto($mes).' de '.$ano,0,1,'C');
		    $this->Ln(12);
		    $this->SetFont('helvetica','BI',10);
		    $this->Cell(70,4,$_SESSION['nom_rec'],'T',0,'L');
		    $this->Cell(30,4,'',0,0,'L');
		    $this->Cell(70,4,$_SESSION['nom_sec'],'T',0,'L');
		    $this->Cell(0,4,'',0,1,'L');
		    $this->SetFont('helvetica','I',10);
		    $this->Cell(100,4,$_SESSION['doc_rec'],0,0,'L');
		    $this->Cell(0,4,$_SESSION['doc_sec'],0,1,'L');
		    $this->Cell(100,4,'Rectora',0,0,'L');
		    $this->Cell(0,4,'Secretaria',0,1,'L');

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
	$id=$_REQUEST['id'];

	$obj_bd3 = new data ();
	$obj_bd3->bd_consultar("SELECT * FROM m10t WHERE (id='$id')");
	if ($obj_bd3->numregistros > 0){
		$registro3 = $obj_bd3->bd_extraer();
		$pdf->gru=$registro3['gru'];
	}
	$obj_src = new sources ();
	$pdf->per=$obj_src->buscar_periodo();
	$g1=explode("-", $pdf->gru);
	$niv=$g1[0];

	$obj_bd1 = new data();
	$obj_bd1->bd_base_gen();
	$obj_bd1->bd_consultar("SELECT * from m27t WHERE (niv='{$g1[0]}')");
	if ($obj_bd1->numregistros > 0)
	{
		$registro1 = $obj_bd1->bd_extraer();
		$val=$registro1['val'];
		if($val<0){
			$niv="_".abs($val);
		}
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
	$obj_bd5->bd_consultar("SELECT gru, m04t.cod, m04t.des, cod_asi, m05t.des, m05t.n".$niv." FROM ((v10t_".$pdf->per." INNER JOIN m05t ON v10t_".$pdf->per.".cod_asi=m05t.cod) INNER JOIN m04t ON m04t.cod=m05t.cod_are) WHERE (gru='$pdf->gru') GROUP BY gru, m04t.cod, m04t.des, cod_asi, m05t.des, m05t.n".$niv." ORDER BY m04t.cod, m05t.cod");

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
			if(($pdf->rea_cie!="1") and ($per!="5")){
				$pdf->mat_asi[$j1][$k1]=$registro5[3];
				$pdf->mat_des_asi[$j1][$k1]=utf8_decode($registro5[4]);
				$pdf->mat_ih[$j1][$k1]=$registro5[5];
				$k1++;
			}
			$i1++;
		}
	}
	
	$header=array('','');
	$pdf->AliasNbPages();
	$pdf->SetMargins(10,10,10);
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable($header,$grado);
	$pdf->Output();
}
?>