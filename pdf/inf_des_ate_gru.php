<?php
error_reporting(E_ALL); // Error/Exception engine, always use E_ALL
ini_set('ignore_repeated_errors', TRUE); // always use TRUE
ini_set('display_errors', FALSE); // Error/Exception display, use FALSE only in production environment or real server. Use TRUE in development environment
ini_set('log_errors', TRUE); // Error/Exception file logging engine.
date_default_timezone_set("America/Bogota");
ini_set("error_log", "php-error_des_ate.log");
error_log( "Inicio de Aplicación" );


@session_start();
require('../class_'.$_SESSION['ie'].'/sources.php');
require('../class/functions.php');
require('../class/data.php');
$obj_sou= new sources();
define('FPDF_FONTPATH',$obj_sou->font_pad_fpdf);
require('fpdf.php');

class PDF extends FPDF
{
	var $gru;
	//Cabecera de página
	function Header()
	{
		$obj_fun = new functions();

		$var_cp=explode(";",$_REQUEST['cp']);
		$per=$var_cp[0];

	    //Logo
	    @session_start();
	    $obj_sou= new sources();
	    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',20,15,20);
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
	    $this->Cell(20,5,$reg_sgc,'LR',0,'C');
	    //Salto de línea
	    
		$ano=$_SESSION['ano_lec'];
		$this->Cell(0,5,'INFORME DE ATENCIONES X GRUPO '.$ano,'BR',1,'R');
		$this->Ln(5);
		$this->SetFillColor(234,234,234);	
		$this->SetFont('helvetica','B',10);
		$this->Cell(30,5,'GRUPO',1,0,'L',TRUE);	
		$this->Cell(80,5,$this->gru,1,0,'L');
		$this->Cell(20,5,'PERIODO',1,0,'L',TRUE);	
		$this->Cell(0,5,$per."°",1,1,'C');
		$this->Ln();
	}

	//Pie de página
	function Footer()
	{
		date_default_timezone_set("America/Bogota");
		$hor=date('H:i', time());
		$fec=date('Y-m-d', time());	
	    //Posición: a 1,5 cm del final
	    $this->SetY(-15);
	    //Arial italic 8
	    $this->SetFont('Arial','I',8);
	    //Número de página
	    $this->SetTextColor(0);
		$this->Cell(0,4,'Fecha de impresión: '.$fec." hora: ".$hor,'T',1,'R');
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
	//Finaliza Función para justificar párrafos
	//Tabla coloreada
	function FancyTable()
	{
	    //Colores, ancho de línea y fuente en negrita
	    $obj_fun = new functions();

		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());
		@session_start();
		$tip=$_SESSION['tip'];
		$ano=$_SESSION['ano_lec'];
		$ced_pro=$_SESSION['ced_pro'];
		
		$var_cp=explode(";",$_REQUEST['cp']);
		$per=$var_cp[0];

		if($per=="1"){
			$fec_ini=date("Y-m-d",strtotime($ano."-01-01"));
		}else{
			$fec_ini=date("Y-m-d",strtotime($_SESSION["fin_".($per-1)]));		
		}
		$fec_fin=date("Y-m-d",strtotime($_SESSION["fin_".$per]));

		$obj_bd = new data ();
		if($_SESSION['cargo']=="Pastoral"){
			if($_SESSION['jef_dep']!="1"){
				$sql="SELECT *, m10t.ape_est, m10t.nom_est as nombre, v25t.obs as observacion from (v25t inner join m10t on v25t.cod_est=m10t.cod_est) where (v25t.gru='".$this->gru."') and (v25t.ced_pro='$ced_pro') and ((fec_ate>'".$fec_ini."') and (fec_ate<='".$fec_fin."')) order by ape_est, m10t.nom_est";
			}else{
				if($tip=="4"){
					$sql="SELECT *, m10t.ape_est, m10t.nom_est as nombre, v25t.obs as observacion from (v25t inner join m10t on v25t.cod_est=m10t.cod_est) where (v25t.dep!='R') and (v25t.gru='".$this->gru."') and ((v25t.ced_pro='$ced_pro') or (per_con='')) and ((fec_ate>'".$fec_ini."') and (fec_ate<='".$fec_fin."')) order by ape_est, m10t.nom_est";
				}else{
					$sql="SELECT *, m10t.ape_est, m10t.nom_est as nombre, v25t.obs as observacion from (v25t inner join m10t on v25t.cod_est=m10t.cod_est) where (v25t.dep='E') and (v25t.gru='".$this->gru."') and ((v25t.ced_pro='$ced_pro') or (per_con='')) and ((fec_ate>'".$fec_ini."') and (fec_ate<='".$fec_fin."')) order by ape_est, m10t.nom_est";

				}
			}
		}else{
			if($_SESSION['cargo']=="Desarrollo Humano"){
				if($_SESSION['jef_dep']!="1"){
					$sql="SELECT *, m10t.ape_est, m10t.nom_est as nombre, v25t.obs as observacion from (v25t inner join m10t on v25t.cod_est=m10t.cod_est) where (v25t.gru='".$this->gru."') and (v25t.ced_pro='$ced_pro') and ((fec_ate>'".$fec_ini."') and (fec_ate<='".$fec_fin."')) order by ape_est, m10t.nom_est";
				}else{
					$sql="SELECT *, m10t.ape_est, m10t.nom_est as nombre, v25t.obs as observacion from (v25t inner join m10t on v25t.cod_est=m10t.cod_est) where ((v25t.dep='F') or (v25t.dep='P') or (v25t.dep='S')) and (v25t.gru='".$this->gru."') and ((fec_ate>'".$fec_ini."') and (fec_ate<='".$fec_fin."')) order by ape_est, m10t.nom_est";
				}
			}else{
				if(strpos($_SESSION['cargo'],"Enfermer")!==false){
					$sql="SELECT *, m10t.ape_est, m10t.nom_est as nombre, v25t.obs as observacion from (v25t inner join m10t on v25t.cod_est=m10t.cod_est) where (v25t.gru='".$this->gru."') and (v25t.ced_pro='$ced_pro') and ((fec_ate>'".$fec_ini."') and (fec_ate<='".$fec_fin."')) order by ape_est, m10t.nom_est";
				}else{
					$sql="SELECT *, m10t.ape_est, m10t.nom_est as nombre, v25t.obs as observacion from (v25t inner join m10t on v25t.cod_est=m10t.cod_est) where (v25t.gru='".$this->gru."') and (per_con='') and ((fec_ate>'".$fec_ini."') and (fec_ate<='".$fec_fin."')) order by ape_est, m10t.nom_est";
				}
			}
		}
		/*$this->AddPage('P','Letter');
		$this->MultiCell(0,5,$sql,1,'C');*/
		
		$obj_bd->bd_consultar($sql);
		if ($obj_bd->numregistros>0)
		{
			$this->AddPage('P','Letter');
			
			$i=1;
			$tot_ate=0;
			$tot_sin_reg=0;
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$fec_rem=$registro['fec_rem'];
				$gru=$registro['gru'];
				$cod_est=$registro['cod_est'];
				$nom_est=utf8_decode($registro['ape_est'])." ".utf8_decode($registro['nombre']);
				$fec_ate=$registro['fec_ate'];
				$hor_ate=$registro['hor_ate'];
				$sol=$registro['sol'];
				$ced_mae=$registro['ced_mae'];
				$ced_pro=$registro['ced_pro'];
				$mot=utf8_decode($registro['mot']);
				$con_obs=utf8_decode($registro['con_obs']);
				$est_uti=utf8_decode($registro['est_uti']);
				$obs=utf8_decode($registro['observacion']);
				$tie_com=$registro['tie_com'];
				$com=utf8_decode($registro['com']);
				$fec_cum_com=$registro['fec_cum_com'];

				$this->SetFillColor(158,158,158);
				$this->SetFont('helvetica','B',10);

				$this->Rect($this->Getx()+146,$this->Gety(),30,35);
				if(file_exists('../img/fotos_'.$_SESSION['ie'].'/'.$cod_est.'.JPG')){
					$this->Image('../img/fotos_'.$_SESSION['ie'].'/'.$cod_est.'.JPG',$this->Getx()+151,$this->Gety(),25,30);
				}else{
					$this->Image('../img/sin_foto.jpg',$this->Getx()+146,$this->Gety(),30,35);
				}
				$this->SetFont('helvetica','B',10);				
				$this->Cell(20,10,'GRUPO',1,0,'C',true);	
				$this->Cell(20,10,'CODIGO',1,0,'C',true);
				$this->Cell(106,10,'ESTUDIANTE',1,1,'C',true);
				$this->SetFont('helvetica','',10);
				$x=$this->Getx();	
				
				$this->Setx($x);	

				$this->Cell(20,5,$gru,1,0,'C');	
				$this->Cell(20,5,$cod_est,1,0,'C');
				$this->Cell(106,5,$nom_est,1,1,'L');

				$this->SetFont('helvetica','B',10);
				$this->SetFillColor(234,234,234);
				$this->Cell(121,5,'SOLICITADO POR',1,0,'C',true);	
				$this->Cell(25,5,'FECHA',1,1,'L',true);
				$this->SetFont('helvetica','',10);

				switch ($sol) {
					case '0':
						$sql="SELECT * from m02t where (ced_pro='$ced_mae')";
						$obj_bd1 = new data ();
						$obj_bd1->bd_consultar($sql);
						if ($obj_bd1->numregistros>0)
						{
							$registro1 = $obj_bd1->bd_extraer();
							$nom_mae = utf8_decode($registro1['nom_pro']);
							$ape_mae = utf8_decode($registro1['ape_pro']);
						}
						$this->Cell(121,5,$nom_mae.' '.$ape_mae,1,0,'L');	
						break;
					case '1':
						$this->Cell(121,5,'Estudiante',1,0,'L');
						break;
					case '2':
						$this->Cell(121,5,'Padre de Familia / Acudiente',1,0,'L');
						break;
				}
				$this->Cell(25,5,$fec_rem,1,1,'L');

				$this->SetFont('helvetica','B',10);
				$this->Cell(101,5,'ATENDIDO POR',1,0,'C',true);	
				$this->Cell(25,5,'FECHA',1,1,'L',true);	
				
				$this->SetFont('helvetica','',10);

				$sql="SELECT * from m02t where (ced_pro='$ced_pro')";
				$obj_bd1 = new data ();
				$obj_bd1->bd_consultar($sql);
				if ($obj_bd1->numregistros>0)
				{
					$registro1 = $obj_bd1->bd_extraer();
					$nom_mae = utf8_decode($registro1['nom_pro']);
					$ape_mae = utf8_decode($registro1['ape_pro']);
				}else{
					$sql="SELECT * from m09t where (ced_pro='$ced_pro')";
					$obj_bd1 = new data ();
					$obj_bd1->bd_consultar($sql);
					if ($obj_bd1->numregistros>0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						$nom_mae = utf8_decode($registro1['nom_pro']);
						$ape_mae = utf8_decode($registro1['ape_pro']);
					}else{
						$nom_mae = "";
						$ape_mae = "";
					}
				}

				$this->Cell(101,5,$nom_mae.' '.$ape_mae,1,0,'L');	
				$this->Cell(25,5,$fec_ate,1,1,'L');	
				


				$this->SetFont('helvetica','B',10);
				$this->Cell(60,5,'Motivo',1,0,'C',true);
				$this->Cell(60,5,'Conductas Observadas',1,0,'C',true);
				$this->Cell(56,5,'Estrategias Utilizadas',1,1,'C',true);				
				$this->SetFont('helvetica','',10);

				$x=$this->Getx();
				$y=$this->Gety();	
				$x1=$this->Getx()+60;
				$this->MultiCell(60,5,$mot,0,'J');
				$y1=$this->Gety();

				$this->Sety($y);
				$this->Setx($x1);
				$x2=$this->Getx()+60;
				$this->MultiCell(60,5,$con_obs,0,'J');	
				$y2=$this->Gety();

				$this->Sety($y);
				$this->Setx($x2);
				
				$this->MultiCell(56,5,$est_uti,0,'J');
				$y3=$this->Gety();
				
				if($y1>$y2)
				{
					if($y1>$y3)
					{
						$this->Sety($y1);
						$this->Rect($x,$y,60,($y1-$y));
						$this->Rect($x,$y,120,($y1-$y));
						$this->Rect($x,$y,176,($y1-$y));
					}
					else
					{
						$this->Sety($y3);	
						$this->Rect($x,$y,60,($y3-$y));
						$this->Rect($x,$y,120,($y3-$y));
						$this->Rect($x,$y,176,($y3-$y));
					}
				}
				else
				{
					if($y2>$y3)
					{
						$this->Sety($y2);
						$this->Rect($x,$y,60,($y2-$y));
						$this->Rect($x,$y,120,($y2-$y));
						$this->Rect($x,$y,176,($y2-$y));
					}
					else
					{
						$this->Sety($y3);	
						$this->Rect($x,$y,60,($y3-$y));
						$this->Rect($x,$y,120,($y3-$y));
						$this->Rect($x,$y,176,($y3-$y));
					}
				}
				$this->SetFont('helvetica','B',10);
				$this->Cell(0,5,'Observaciones/Seguimiento',1,1,'L',true);
				$this->SetFont('helvetica','',10);
				$this->MultiCell(0,5,$obs,1,'J');
				if($tie_com=="1"){
					$dia_com=date("d",strtotime($fec_cum_com));
					$mes_com=$obj_fun->mes_texto(date("m",strtotime($fec_cum_com)));
					$ano_com=date("Y",strtotime($fec_cum_com));

					$this->SetFont('helvetica','B',10);
					$this->Cell(0,5,'Compromiso para el '.$dia_com.' de '.$mes_com.' de '.$ano_com,1,1,'L',true);
					$this->SetFont('helvetica','',10);
					$this->MultiCell(0,5,$com,1,'J');
				}
				$y=$this->Gety();
				$i+=1;
				if($i<=($obj_bd->numregistros)){
					$this->AddPage('P','Letter');
				}
			}
			
		}
				
	}
}
//Creación del objeto de la clase heredada
@session_start();
$ced=$_SESSION['ced_pro'];
$ced_pro=$_SESSION['ced_pro'];
if($ced=="")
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

	$tip=$_SESSION['tip'];

	$obj_bd = new data();

	if($_SESSION['cargo']=="Pastoral"){
		if($_SESSION['jef_dep']!="1"){
			$obj_bd->bd_consultar("Select v25t.gru, m03t.niv from (v25t INNER JOIN m03t ON v25t.gru=m03t.gru) where (v25t.ced_pro='$ced_pro') GROUP BY v25t.gru, m03t.niv ORDER BY CAST(m03t.niv AS SIGNED), v25t.gru");
		}else{
			if($tip=="4"){
				$obj_bd->bd_consultar("Select v25t.gru, m03t.niv from (v25t INNER JOIN m03t ON v25t.gru=m03t.gru) where (v25t.dep!='R') GROUP BY v25t.gru, m03t.niv ORDER BY CAST(m03t.niv AS SIGNED), v25t.gru");
			}else{
				$obj_bd->bd_consultar("Select v25t.gru, m03t.niv from (v25t INNER JOIN m03t ON v25t.gru=m03t.gru) where (v25t.dep='E') GROUP BY v25t.gru, m03t.niv ORDER BY CAST(m03t.niv AS SIGNED), v25t.gru");
			}
		}
	}else{
		if($_SESSION['cargo']=="Desarrollo Humano"){
			if($_SESSION['jef_dep']!="1"){
				$obj_bd->bd_consultar("Select v25t.gru, m03t.niv from (v25t INNER JOIN m03t ON v25t.gru=m03t.gru) where (v25t.ced_pro='$ced_pro') GROUP BY v25t.gru, m03t.niv ORDER BY CAST(m03t.niv AS SIGNED), v25t.gru");
			}else{
				$sql = "Select v25t.gru, m03t.niv from (v25t INNER JOIN m03t ON v25t.gru=m03t.gru) where ((v25t.dep='F') or (v25t.dep='P') or (v25t.dep='S')) GROUP BY v25t.gru, m03t.niv ORDER BY CAST(m03t.niv AS SIGNED), v25t.gru";
				$obj_bd->bd_consultar("Select v25t.gru, m03t.niv from (v25t INNER JOIN m03t ON v25t.gru=m03t.gru) where ((v25t.dep='F') or (v25t.dep='P') or (v25t.dep='S')) GROUP BY v25t.gru, m03t.niv ORDER BY CAST(m03t.niv AS SIGNED), v25t.gru");
			}
		}else{
			if(strpos($_SESSION['cargo'],"Enfermer")!==false){
				$sql="Select v25t.gru, m03t.niv from (v25t INNER JOIN m03t ON v25t.gru=m03t.gru) where (v25t.ced_pro='$ced_pro') GROUP BY v25t.gru, m03t.niv ORDER BY CAST(m03t.niv AS SIGNED), v25t.gru";			
				$obj_bd->bd_consultar("Select v25t.gru, m03t.niv from (v25t INNER JOIN m03t ON v25t.gru=m03t.gru) where (v25t.ced_pro='$ced_pro') GROUP BY v25t.gru, m03t.niv ORDER BY CAST(m03t.niv AS SIGNED), v25t.gru");
			}else{
				$obj_bd->bd_consultar("Select * from m03t where (ced_pro='$ced_pro')");  //director de curso
			}
		}
	}
	$log = "[".$fec_cre.", ".$hor_cre."] cargo : ".$_SESSION['cargo']."\n";
	file_put_contents('log_.log', $log, FILE_APPEND);
	$log = "[".$fec_cre.", ".$hor_cre."] sql : ".$sql."\n";
	file_put_contents('log_.log', $log, FILE_APPEND);

	if ($obj_bd->numregistros > 0)
	{
		$i=0;
		while ($i<$obj_bd->numregistros) {
			$registro=$obj_bd->bd_extraer();
			$pdf->gru=$registro['gru'];
			
			$pdf->FancyTable();
			$i++;
		}
	}else{
		$pdf->AddPage('P','Letter');
		$pdf->Cell(0,10,'USTED NO TIENE ACCESO A ESTE INFORME',1,1,'C');
	}	
	$pdf->Output();
}
?>