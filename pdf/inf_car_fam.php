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
	var $dependencia;
	var $profesional;
	//Cabecera de página
	function Header()
	{
		@session_start();
		$ano=$_SESSION['ano_lec'];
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
		$this->Cell(0,5,'CARACTERIZACIÓN DE LAS FAMILIAS '.$ano,0,1,'C');
		$this->Ln(5);
		$this->SetFont('helvetica','B',10);
	    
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
    	$this->Cell(0,10,$obj_sou->dominio,0,1,'C');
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
		@session_start();
		$tip=$_SESSION['tip'];
		$ano=$_SESSION['ano_lec'];
		$ced_pro=$_SESSION['ced_pro'];

		$obj_fun = new functions();
	    //Colores, ancho de línea y fuente en negrita
		$this->SetFillColor(215,217,215);
	    $this->SetTextColor(0);

	    $this->SetFont('times','B',12);
		$this->Cell(0,5,'1. Número de estudiantes por estrato',0,1,'L');
		$this->Ln(5);
		$this->SetFont('helvetica','B',10);
	    $x=$this->GetX();$y=$this->GetY();
		$encabezados=array('Estrato','N° Estudiantes');
		$anc_enc=array(30,30);
		//Imprime la Cabecera
	    $this->SetFont('helvetica','B',10);
	    for($i=0;$i<count($encabezados);$i++)
	        $this->Cell($anc_enc[$i],5,$encabezados[$i],1,0,'C',1);
	    $this->Ln();
	    $this->SetFont('helvetica','',10);		
	    $this->SetFont('');
		$obj_bd = new data();
		$data=array();
		$sql="SELECT est, count(est) FROM m10t WHERE (mat!='') and (can='') GROUP BY est ORDER BY est";
		$obj_bd->bd_consultar($sql,"no");
		if ($obj_bd->numregistros>0)
		{
			$i=1;
			$fondo=false;
			$tot=0;
			$sum = 0;
			$this->SetFont('helvetica','B',10);
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$r0=$registro[0];
				$r1=$registro[1];

				$this->Cell($anc_enc[0],5,$r0,1,0,'C');
				$this->Cell($anc_enc[1],5,$r1,1,1,'C');
				$tot+=$r1;
				$sum += ($r0 * $r1);
				$data[$r0]=$r1;
				$col1=array(mt_rand(0, 255),mt_rand(0, 255),mt_rand(0, 255));
				$array_col[]=$col1;
				$i++;
			}
			$this->SetFont('helvetica','B',10);
			$this->SetFillColor(215,217,215);
			$this->Cell($anc_enc[0],5,"TOTAL",1,0,'C',TRUE);
			$this->Cell($anc_enc[1],5,$tot,1,1,'C',true);
			if($tot!=0){
				$this->Cell($anc_enc[0],5,"ESTRATO PROMEDIO",1,0,'C',TRUE);
				$this->Cell($anc_enc[1],5,$obj_fun->redondear($sum/$tot,0),1,1,'C',true);
			}

			$y1=$this->GetY();

			$this->SetXY($x+70, $y-5);
			$this->PieChart(80, 80, $data, '%l (%p)',$array_col);
			$this->SetXY($x,$y1);
			$this->Ln();			
		}
		$this->Ln();
		$this->Ln();
		$this->Ln();
		$this->Ln();
		$this->Ln();
		$this->Ln();
		$this->SetFont('times','B',12);
		$this->SetFillColor(215,217,215);
	    $this->SetTextColor(0);
		$this->Cell(0,5,'2. Nivel académico del papá.',0,1,'L');
		$this->Ln(5);
		$this->SetFont('helvetica','B',10);
		$x=$this->GetX();$y=$this->GetY();
		$encabezados=array('Nivel','N° Estudiantes');
		$anc_enc=array(30,30);
		//Imprime la Cabecera
	    $this->SetFont('helvetica','B',10);
	    for($i=0;$i<count($encabezados);$i++)
	        $this->Cell($anc_enc[$i],5,$encabezados[$i],1,0,'C',1);
	    $this->Ln();
	    $this->SetFont('helvetica','',10);		
	    $this->SetFont('');
		$data=array();
		$sql="SELECT niv_acad, count(niv_acad) FROM (m12t INNER JOIN m10t ON m10t.cod_est=m12t.cod_est) WHERE (mat!='') and (can='') GROUP BY niv_acad ORDER BY niv_acad";
		$obj_bd->bd_consultar($sql,"no");
		if ($obj_bd->numregistros>0)
		{
			$i=1;
			$fondo=false;
			$tot=0;
			$this->SetFont('helvetica','B',10);
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$r0=utf8_decode($registro[0]);
				$r1=$registro[1];

				$this->Cell($anc_enc[0],5,$r0,1,0,'C');
				$this->Cell($anc_enc[1],5,$r1,1,1,'C');
				$tot+=$r1;
				$data[$r0]=$r1;
				$col1=array(mt_rand(0, 255),mt_rand(0, 255),mt_rand(0, 255));
				$array_col[]=$col1;
				$i++;
			}
			$this->SetFont('helvetica','B',10);
			$this->SetFillColor(215,217,215);
			$this->Cell($anc_enc[0],5,"TOTAL",1,0,'C',TRUE);
			$this->Cell($anc_enc[1],5,$tot,1,1,'C',true);
			$y1=$this->GetY();

			$this->SetXY($x+70, $y);
			$this->PieChart(100, 100, $data, '%l (%p)',$array_col);
			$this->SetXY($x,$y1);
			$this->Ln();			
		}
		$this->AddPage('P','Letter');
		$this->SetFont('times','B',12);
		$this->SetFillColor(215,217,215);
	    $this->SetTextColor(0);
		$this->Cell(0,5,'3. Nivel académico de la mamá.',0,1,'L');
		$this->Ln(5);
		$this->SetFont('helvetica','B',10);
		$x=$this->GetX();$y=$this->GetY();
		$encabezados=array('Nivel','N° Estudiantes');
		$anc_enc=array(30,30);
		//Imprime la Cabecera
	    $this->SetFont('helvetica','B',10);
	    for($i=0;$i<count($encabezados);$i++)
	        $this->Cell($anc_enc[$i],5,$encabezados[$i],1,0,'C',1);
	    $this->Ln();
	    $this->SetFont('helvetica','',10);		
	    $this->SetFont('');
		$data=array();
		$sql="SELECT niv_acad, count(niv_acad) FROM (m13t INNER JOIN m10t ON m10t.cod_est=m13t.cod_est) WHERE (mat!='') and (can='') GROUP BY niv_acad ORDER BY niv_acad";
		$obj_bd->bd_consultar($sql,"no");
		if ($obj_bd->numregistros>0)
		{
			$i=1;
			$fondo=false;
			$tot=0;
			$this->SetFont('helvetica','B',10);
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$r0=utf8_decode($registro[0]);
				$r1=$registro[1];

				$this->Cell($anc_enc[0],5,$r0,1,0,'C');
				$this->Cell($anc_enc[1],5,$r1,1,1,'C');
				$tot+=$r1;
				$data[$r0]=$r1;
				$col1=array(mt_rand(0, 255),mt_rand(0, 255),mt_rand(0, 255));
				$array_col[]=$col1;
				$i++;
			}
			$this->SetFont('helvetica','B',10);
			$this->SetFillColor(215,217,215);
			$this->Cell($anc_enc[0],5,"TOTAL",1,0,'C',TRUE);
			$this->Cell($anc_enc[1],5,$tot,1,1,'C',true);
			$y1=$this->GetY();

			$this->SetXY($x+70, $y);
			$this->PieChart(100, 100, $data, '%l (%p)',$array_col);
			$this->SetXY($x,$y1);
			$this->Ln();			
		}
		$this->Ln();
		$this->Ln();
		$this->SetFont('times','B',12);
		$this->SetFillColor(215,217,215);
	    $this->SetTextColor(0);
		$this->Cell(0,5,'4. Número de personas que viven con el estudiante.',0,1,'L');
		$this->Ln(5);
		$this->SetFont('helvetica','B',10);
		$x=$this->GetX();$y=$this->GetY();
		$encabezados=array('N° de Personas','N° Estudiantes');
		$anc_enc=array(30,30);
		//Imprime la Cabecera
	    $this->SetFont('helvetica','B',10);
	    for($i=0;$i<count($encabezados);$i++)
	        $this->Cell($anc_enc[$i],5,$encabezados[$i],1,0,'C',1);
	    $this->Ln();
	    $this->SetFont('helvetica','',10);		
	    $this->SetFont('');
		
		$data=array();
		$sql="SELECT per, count(per) FROM (m14t INNER JOIN m10t ON m10t.cod_est=m14t.cod_est) WHERE (mat!='') and (can='') GROUP BY per ORDER BY per";
		$obj_bd->bd_consultar($sql,"no");
		if ($obj_bd->numregistros>0)
		{
			$i=1;
			$fondo=false;
			$tot=0;
			$this->SetFont('helvetica','B',10);
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$r0=utf8_decode($registro[0]);
				$r1=$registro[1];

				$this->Cell($anc_enc[0],5,$r0,1,0,'C');
				$this->Cell($anc_enc[1],5,$r1,1,1,'C');
				$tot+=$r1;
				$data[$r0]=$r1;
				$col1=array(mt_rand(0, 255),mt_rand(0, 255),mt_rand(0, 255));
				$array_col[]=$col1;
				$i++;
			}
			$this->SetFont('helvetica','B',10);
			$this->SetFillColor(215,217,215);
			$this->Cell($anc_enc[0],5,"TOTAL",1,0,'C',TRUE);
			$this->Cell($anc_enc[1],5,$tot,1,1,'C',true);
			$y1=$this->GetY();

			$this->SetXY($x+70, $y);
			$this->PieChart(80, 80, $data, '%l (%p)',$array_col);
			$this->SetXY($x,$y1);
			$this->Ln();			
		}
		$this->AddPage('P','Letter');
		$this->SetFont('times','B',12);
		$this->SetFillColor(215,217,215);
	    $this->SetTextColor(0);
		$this->Cell(0,5,'5. Número de hermanos que viven con el estudiante.',0,1,'L');
		$this->Ln(5);
		$this->SetFont('helvetica','B',10);
		$x=$this->GetX();$y=$this->GetY();
		$encabezados=array('N° de Hermanos','N° Estudiantes');
		$anc_enc=array(30,30);
		//Imprime la Cabecera
	    $this->SetFont('helvetica','B',10);
	    for($i=0;$i<count($encabezados);$i++)
	        $this->Cell($anc_enc[$i],5,$encabezados[$i],1,0,'C',1);
	    $this->Ln();
	    $this->SetFont('helvetica','',10);		
	    $this->SetFont('');
		
		$data=array();
		$sql="SELECT her, count(her) FROM (m14t INNER JOIN m10t ON m10t.cod_est=m14t.cod_est) WHERE (mat!='') and (can='') GROUP BY her ORDER BY her";
		$obj_bd->bd_consultar($sql,"no");
		if ($obj_bd->numregistros>0)
		{
			$i=1;
			$fondo=false;
			$tot=0;
			$this->SetFont('helvetica','B',10);
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$r0=utf8_decode($registro[0]);
				$r1=$registro[1];

				$this->Cell($anc_enc[0],5,$r0,1,0,'C');
				$this->Cell($anc_enc[1],5,$r1,1,1,'C');
				$tot+=$r1;
				$data[$r0]=$r1;
				$col1=array(mt_rand(0, 255),mt_rand(0, 255),mt_rand(0, 255));
				$array_col[]=$col1;
				$i++;
			}
			$this->SetFont('helvetica','B',10);
			$this->SetFillColor(215,217,215);
			$this->Cell($anc_enc[0],5,"TOTAL",1,0,'C',TRUE);
			$this->Cell($anc_enc[1],5,$tot,1,1,'C',true);
			$y1=$this->GetY();

			$this->SetXY($x+70, $y);
			$this->PieChart(80, 80, $data, '%l (%p)',$array_col);
			$this->SetXY($x,$y1);
			$this->Ln();			
		}
		$this->Ln();
		$this->Ln();
		$this->Ln();
		$this->Ln();
		$this->Ln();
		$this->Ln();
		
		$this->SetFont('times','B',12);
		$this->SetFillColor(215,217,215);
	    $this->SetTextColor(0);
		$this->Cell(0,5,'6. Número de Personas de otro parentezco que viven con el estudiante.',0,1,'L');
		$this->Ln(5);
		$this->SetFont('helvetica','B',10);
		$x=$this->GetX();$y=$this->GetY();
		$encabezados=array('N° de Personas','N° Estudiantes');
		$anc_enc=array(30,30);
		//Imprime la Cabecera
	    $this->SetFont('helvetica','B',10);
	    for($i=0;$i<count($encabezados);$i++)
	        $this->Cell($anc_enc[$i],5,$encabezados[$i],1,0,'C',1);
	    $this->Ln();
	    $this->SetFont('helvetica','',10);		
	    $this->SetFont('');
		
		$data=array();
		$sql="SELECT otr, count(otr) FROM (m14t INNER JOIN m10t ON m10t.cod_est=m14t.cod_est) WHERE (mat!='') and (can='') GROUP BY otr ORDER BY otr";
		$obj_bd->bd_consultar($sql,"no");
		if ($obj_bd->numregistros>0)
		{
			$i=1;
			$fondo=false;
			$tot=0;
			$this->SetFont('helvetica','B',10);
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$r0=utf8_decode($registro[0]);
				$r1=$registro[1];

				$this->Cell($anc_enc[0],5,$r0,1,0,'C');
				$this->Cell($anc_enc[1],5,$r1,1,1,'C');
				$tot+=$r1;
				$data[$r0]=$r1;
				$col1=array(mt_rand(0, 255),mt_rand(0, 255),mt_rand(0, 255));
				$array_col[]=$col1;
				$i++;
			}
			$this->SetFont('helvetica','B',10);
			$this->SetFillColor(215,217,215);
			$this->Cell($anc_enc[0],5,"TOTAL",1,0,'C',TRUE);
			$this->Cell($anc_enc[1],5,$tot,1,1,'C',true);
			$y1=$this->GetY();

			$this->SetXY($x+70, $y);
			$this->PieChart(80, 80, $data, '%l (%p)',$array_col);
			$this->SetXY($x,$y1);
			$this->Ln();			
		}
		$this->AddPage('P','Letter');
		$this->SetFont('times','B',12);
		$this->SetFillColor(215,217,215);
	    $this->SetTextColor(0);
		$this->Cell(0,5,'7. Ciudad donde reside el estudiante.',0,1,'L');
		$this->Ln(5);
		$this->SetFont('helvetica','B',10);
		$x=$this->GetX();$y=$this->GetY();
		$encabezados=array('Ciudad','N° Estudiantes');
		$anc_enc=array(30,30);
		//Imprime la Cabecera
	    $this->SetFont('helvetica','B',10);
	    for($i=0;$i<count($encabezados);$i++)
	        $this->Cell($anc_enc[$i],5,$encabezados[$i],1,0,'C',1);
	    $this->Ln();
	    $this->SetFont('helvetica','',10);		
	    $this->SetFont('');
		
		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();

		$data=array();
		$sql="SELECT ciu_dir, count(cod_est) FROM m10t WHERE (mat!='') and (can='') GROUP BY ciu_dir";
		$obj_bd->bd_consultar($sql);
		if ($obj_bd->numregistros>0)
		{
			$mat_ciu=array();
			$mat_n_est=array();
			$i=1;
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				if($registro[0]=='-1'){
					$mat_ciu[]="No Reporta";
					$mat_n_est[]=$registro[1];
				}else{
					if($registro[0]==''){
						$mat_ciu[]="No registra";
						$mat_n_est[]=$registro[1];
					}else{
						$sql1="SELECT des FROM m24t WHERE (cod='".$registro[0]."')";
						$obj_bd1->bd_consultar($sql1);
						if ($obj_bd1->numregistros>0)
						{
							$registro1 = $obj_bd1->bd_extraer();
							$mat_ciu[]=$registro1[0];
							$mat_n_est[]=$registro[1];
						}else{
							$mat_ciu[]=$registro[0];
							$mat_n_est[]=$registro[1];
						}
					}
				}
				
				$i++;
			}

			array_multisort($mat_ciu,$mat_n_est);

			$fondo=false;
			$tot=0;
			$this->SetFont('helvetica','',10);
			for ($i=0; $i <count($mat_ciu) ; $i++) { 
				$r0=($mat_ciu[$i]);
				$r1=$mat_n_est[$i];

				$this->Cell($anc_enc[0],5,$r0,1,0,'C');
				$this->Cell($anc_enc[1],5,$r1,1,1,'C');
				$tot+=$r1;
				$data[$r0]=$r1;
				$col1=array(mt_rand(0, 255),mt_rand(0, 255),mt_rand(0, 255));
				$array_col[]=$col1;
			}
			$this->SetFont('helvetica','B',10);
			$this->SetFillColor(215,217,215);
			$this->Cell($anc_enc[0],5,"TOTAL",1,0,'C',TRUE);
			$this->Cell($anc_enc[1],5,$tot,1,1,'C',true);
			$y1=$this->GetY();
			$x2=$this->GetX();

			$this->SetXY($x2+70, $y1/2 + 20);
			$this->PieChart(80, 80, $data, '%l (%p)',$array_col);
			$this->SetXY($x,$y1);
			$this->Ln();			
		}
		$this->SetFont('times','B',12);
		$this->SetFillColor(215,217,215);
	    $this->SetTextColor(0);
		$this->Cell(0,5,'8. Edad promedio de los padres o acudientes.',0,1,'L');
		$this->Ln(5);
		$this->SetFont('helvetica','B',10);
		$x=$this->GetX();$y=$this->GetY();
		$encabezados=array('Sección','Edad Promedio Padres','Edad Promedio Madres','Edad Promedio General');
		$anc_enc=array(40,40,40,40);
		//Imprime la Cabecera
	    $this->SetFont('helvetica','B',10);
	    for($i=0;$i<count($encabezados);$i++)
	        $this->Cell($anc_enc[$i],5,$encabezados[$i],1,0,'C',1);
	    $this->Ln();
	    $this->SetFont('helvetica','',10);		
	    $this->SetFont('');
		$this->SetFont('helvetica','',10);
		$this->SetFillColor(215,217,215);
		
		$this->Cell($anc_enc[0],5,"Todos",1,0,'C');

		$sql="SELECT ROUND(AVG(TIMESTAMPDIFF(YEAR, t.fec_nac, CURDATE()))) AS edad_promedio FROM (SELECT cod_est, fec_nac FROM m12t) AS t JOIN m10t t1 ON t.cod_est = t1.cod_est WHERE t1.mat = '1'";
		$obj_bd->bd_consultar($sql);
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
			
			$this->Cell($anc_enc[1],5,$registro[0],1,0,'C');
		}
		$sql="SELECT ROUND(AVG(TIMESTAMPDIFF(YEAR, t.fec_nac, CURDATE()))) AS edad_promedio FROM (SELECT cod_est, fec_nac FROM m13t) AS t JOIN m10t t1 ON t.cod_est = t1.cod_est WHERE t1.mat = '1'";
		$obj_bd->bd_consultar($sql);
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
			
			$this->Cell($anc_enc[1],5,$registro[0],1,0,'C');
		}

		$sql="SELECT ROUND(AVG(TIMESTAMPDIFF(YEAR, t.fec_nac, CURDATE()))) AS edad_promedio FROM ( SELECT cod_est, fec_nac FROM m12t UNION ALL SELECT cod_est, fec_nac FROM m13t) AS t JOIN m10t t1 ON t.cod_est = t1.cod_est WHERE t1.mat = '1'";
		$obj_bd->bd_consultar($sql);
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
			
			$this->Cell($anc_enc[1],5,$registro[0],1,1,'C');
		}
		$this->Cell($anc_enc[0],5,"Infantíl",1,0,'C');

		$sql="SELECT ROUND(AVG(TIMESTAMPDIFF(YEAR, t.fec_nac, CURDATE()))) AS edad_promedio FROM (SELECT cod_est, fec_nac FROM m12t) AS t JOIN m10t t1 ON t.cod_est = t1.cod_est WHERE (t1.mat = '1') and ((t1.niv = 'C') or (t1.niv = 'PJ') or (t1.niv = 'J') or (t1.niv = 'T'));";
		$obj_bd->bd_consultar($sql);
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
			
			$this->Cell($anc_enc[1],5,$registro[0],1,0,'C');
		}
		$sql="SELECT ROUND(AVG(TIMESTAMPDIFF(YEAR, t.fec_nac, CURDATE()))) AS edad_promedio FROM (SELECT cod_est, fec_nac FROM m13t) AS t JOIN m10t t1 ON t.cod_est = t1.cod_est WHERE (t1.mat = '1') and ((t1.niv = 'C') or (t1.niv = 'PJ') or (t1.niv = 'J') or (t1.niv = 'T'));";
		$obj_bd->bd_consultar($sql);
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
			
			$this->Cell($anc_enc[1],5,$registro[0],1,0,'C');
		}

		$sql="SELECT ROUND(AVG(TIMESTAMPDIFF(YEAR, t.fec_nac, CURDATE()))) AS edad_promedio FROM ( SELECT cod_est, fec_nac FROM m12t UNION ALL SELECT cod_est, fec_nac FROM m13t) AS t JOIN m10t t1 ON t.cod_est = t1.cod_est WHERE (t1.mat = '1') and ((t1.niv = 'C') or (t1.niv = 'PJ') or (t1.niv = 'J') or (t1.niv = 'T'));";
		$obj_bd->bd_consultar($sql);
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
			
			$this->Cell($anc_enc[1],5,$registro[0],1,1,'C');
		}
		$y1=$this->GetY();

		$this->Cell($anc_enc[0],5,"Primaria (1°-5°)",1,0,'C');

		$sql="SELECT ROUND(AVG(TIMESTAMPDIFF(YEAR, t.fec_nac, CURDATE()))) AS edad_promedio FROM (SELECT cod_est, fec_nac FROM m12t) AS t JOIN m10t t1 ON t.cod_est = t1.cod_est WHERE (t1.mat = '1') and ((t1.niv = '1') or (t1.niv = '2') or (t1.niv = '3') or (t1.niv = '4') or (t1.niv = '5'));";
		$obj_bd->bd_consultar($sql);
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
			
			$this->Cell($anc_enc[1],5,$registro[0],1,0,'C');
		}
		$sql="SELECT ROUND(AVG(TIMESTAMPDIFF(YEAR, t.fec_nac, CURDATE()))) AS edad_promedio FROM (SELECT cod_est, fec_nac FROM m13t) AS t JOIN m10t t1 ON t.cod_est = t1.cod_est WHERE (t1.mat = '1') and ((t1.niv = '1') or (t1.niv = '2') or (t1.niv = '3') or (t1.niv = '4') or (t1.niv = '5'));";
		$obj_bd->bd_consultar($sql);
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
			
			$this->Cell($anc_enc[1],5,$registro[0],1,0,'C');
		}

		$sql="SELECT ROUND(AVG(TIMESTAMPDIFF(YEAR, t.fec_nac, CURDATE()))) AS edad_promedio FROM ( SELECT cod_est, fec_nac FROM m12t UNION ALL SELECT cod_est, fec_nac FROM m13t) AS t JOIN m10t t1 ON t.cod_est = t1.cod_est WHERE (t1.mat = '1') and ((t1.niv = '1') or (t1.niv = '2') or (t1.niv = '3') or (t1.niv = '4') or (t1.niv = '5'));";
		$obj_bd->bd_consultar($sql);
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
			
			$this->Cell($anc_enc[1],5,$registro[0],1,1,'C');
		}
		$y1=$this->GetY();
		$this->Cell($anc_enc[0],5,"Secundaria (6°-11°)",1,0,'C');

		$sql="SELECT ROUND(AVG(TIMESTAMPDIFF(YEAR, t.fec_nac, CURDATE()))) AS edad_promedio FROM (SELECT cod_est, fec_nac FROM m12t) AS t JOIN m10t t1 ON t.cod_est = t1.cod_est WHERE (t1.mat = '1') and ((t1.niv = '6') or (t1.niv = '7') or (t1.niv = '8') or (t1.niv = '9') or (t1.niv = '10') or (t1.niv = '11'));";
		$obj_bd->bd_consultar($sql);
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
			
			$this->Cell($anc_enc[1],5,$registro[0],1,0,'C');
		}
		$sql="SELECT ROUND(AVG(TIMESTAMPDIFF(YEAR, t.fec_nac, CURDATE()))) AS edad_promedio FROM (SELECT cod_est, fec_nac FROM m13t) AS t JOIN m10t t1 ON t.cod_est = t1.cod_est WHERE (t1.mat = '1') and ((t1.niv = '6') or (t1.niv = '7') or (t1.niv = '8') or (t1.niv = '9') or (t1.niv = '10') or (t1.niv = '11'));";
		$obj_bd->bd_consultar($sql);
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
			
			$this->Cell($anc_enc[1],5,$registro[0],1,0,'C');
		}

		$sql="SELECT ROUND(AVG(TIMESTAMPDIFF(YEAR, t.fec_nac, CURDATE()))) AS edad_promedio FROM ( SELECT cod_est, fec_nac FROM m12t UNION ALL SELECT cod_est, fec_nac FROM m13t) AS t JOIN m10t t1 ON t.cod_est = t1.cod_est WHERE (t1.mat = '1') and ((t1.niv = '6') or (t1.niv = '7') or (t1.niv = '8') or (t1.niv = '9') or (t1.niv = '10') or (t1.niv = '11'));";
		$obj_bd->bd_consultar($sql);
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
			
			$this->Cell($anc_enc[1],5,$registro[0],1,1,'C');
		}
		$y1=$this->GetY();
		$this->Ln();			
		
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
	@session_start();
	$ced_pro=$_SESSION['ced_pro'];
	$tip=$_SESSION['tip'];

	$sql="SELECT * from m02t where (ced_pro='$ced_pro')";
	$obj_bd = new data ();
	$obj_bd->bd_consultar($sql);
	if ($obj_bd->numregistros>0)
	{
		$registro = $obj_bd->bd_extraer();
		$pdf->profesional = utf8_decode($registro['nom_pro'])." ".utf8_decode($registro['ape_pro']);
	}
	if($tip=='3'){
		$pdf->dependencia="Pastoral";
	}else{
		$obj_bd = new data ();
		$obj_bd->bd_consultar("Select * from m20t where (ced_pro='$ced_pro')");
		if ($obj_bd->numregistros>0)
		{
			$registro=$obj_bd->bd_extraer();
			$car=substr($registro['car'],0,4);
			switch($car){
				case "Psic":
					$pdf->dependencia="Psicología";
					break;
				case "Fono":
					$pdf->dependencia="Fonoaudiología";
					break;

			}
		}
	}
	//Títulos de las columnas
	//Carga de datos
	$pdf->AliasNbPages();
	$pdf->SetMargins(20,20,20);
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable();
	$pdf->Output();
}
?>