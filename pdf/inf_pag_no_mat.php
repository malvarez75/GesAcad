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
	var $gru;
	var $aux_gru;
	var $dir_cur;
	var $ult_dir_cur;
	var $encabezado=0;
	var $titulo="";

	function Header()
	{
	    //Logo
	    @session_start();
	    $obj_sou= new sources();
	    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',10,5,0,25);
	    $ano=$_SESSION['ano_lec'];
		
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
	    $this->Cell(0,5,"PAGOS SIN MATRÍCULAR",0,1,'R');
	    $this->Cell(20,5,$reg_sgc,0,1,'C');
	    //Salto de línea
	    $this->SetFont('helvetica','I',12);
	    //$this->Ln(5);
	    	
    	$this->MultiCell(0,5,$this->titulo,'T','C');
    	$this->Ln(3);
		
		$this->SetFont('helvetica','B',10);
		$this->SetFillColor(240,240,240);
		$this->Cell(35,5,'MATRÍCULAS PARA EL AÑO',1,0,'L',true);
		$this->Cell(0,5,$ano,1,1,'L',false);
		$this->Cell(10,5,'N°',1,0,'C',true);
		$this->Cell(15,5,'GRUPO',1,0,'L',true);
		$this->Cell(22,5,'CÓD',1,0,'C',true);
		$this->Cell(45,5,'APELLIDOS',1,0,'C',true);
		$this->Cell(45,5,'NOMBRES',1,0,'C',true);
		$this->Cell(30,5,'CEL PAPÁ',1,0,'C',true);
		$this->Cell(30,5,'CEL MAMÁ',1,0,'C',true);
		$this->Cell(20,5,'PAGADO',1,0,'C',true);
		$this->Cell(0,5,'AVANCE MATRICULA',1,1,'C',true);
		$this->SetFont('helvetica','',10);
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

		$anc_col=0;

		$obj_bd = new data();
		$obj_bd1 = new data();

		$obj_bd_car = new data();
		$obj_bd_car->bd_base($obj_bd_car->bdatos_car);
			

		$obj_bd->bd_consultar("SELECT m10t.gru, cod_est, ape_est, nom_est, fec_mat, nue FROM (m10t INNER JOIN m03t ON m10t.gru=m03t.gru) WHERE (mat='') and (can='') and (m10t.nue='1') ORDER BY CAST(m03t.niv AS SIGNED), m10t.gru, ape_est, nom_est","NO");
		if ($obj_bd->numregistros>0)
		{
			$this->titulo="ESTUDIANTES NUEVOS QUE PAGARON Y NO HAN MATRICULADO";
			$this->AddPage('L','Letter');
			$this->SetFillColor(219,247,223);
			$this->SetFont('helvetica','',10);
			$i=1;
			$l=1;
			$fondo=false;
			$this->aux_gru="";
			$this->dir_cur="";
			$this->ult_dir_cur="";
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$this->gru=$registro[0];
				$cod_est=$registro[1];
				$cod_enc=$obj_fun->encrypt($registro[1]);
				$ape_est=utf8_decode($registro[2]);	
				$nom_est=utf8_decode($registro[3]);	
				
				$obj_bd_car->bd_consultar("SELECT id, cp0, cp9, cp10 FROM v01t WHERE (cp0='M') and (cp1='$cod_est') and (cp4='$ano') and (cp10='') and (cp23!='0') and (cp38!='0000-00-00') LIMIT 1","NO");
				if ($obj_bd_car->numregistros>0){
					$reg_car = $obj_bd_car->bd_extraer();
					$val_pag = $reg_car['cp9'];

					$cel_papa='';
					$obj_bd1->bd_consultar("SELECT cel FROM m12t WHERE (cod_est='$cod_est')","NO");
					if ($obj_bd1->numregistros>0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						$cel_papa = $registro1['cel'];
					}
					$cel_mama='';
					$obj_bd1->bd_consultar("SELECT cel FROM m13t WHERE (cod_est='$cod_est')","NO");
					if ($obj_bd1->numregistros>0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						$cel_mama = $registro1['cel'];
					}

					$estado_plataforma = "Sin iniciar";

					$obj_bd1->bd_consultar("Select * from m59t where (cod_est='$cod_est')");
					if ($obj_bd1->numregistros > 0){
						$registro2 = $obj_bd1->bd_extraer();
						if($registro2['fir_con']=='1'){
							$estado_plataforma = "Firmó documentos";
						}else{
							if($registro2['tom_fot']=='1'){
								$estado_plataforma = "Se tomó la foto";
							}else{
								if($registro2['ver_cod']=='1'){
									$estado_plataforma = "Verificó el código";
								}else{
									if($registro2['pas_rea']=='3'){
										$estado_plataforma = "Subió Documentos";
									}else{
										if($registro2['pas_rea']=='2'){
											$estado_plataforma = "Realizó Autorizaciones";
										}else{
											if($registro2['pas_rea']=='1'){
												$estado_plataforma = "Actualizó Datos";
											}else{
												$estado_plataforma = "Sin iniciar";
											}
										}
									}
								}
							}
						}
					}
					$this->Cell(10,5,$l,'LBR',0,'C',$fondo);
					$this->Cell(15,5,$this->gru,'LBR',0,'C',$fondo);
					$this->Cell(22,5,$cod_est,'LBR',0,'C',$fondo);
					$this->Cell(45,5,$ape_est,'LBR',0,'L',$fondo);
					$this->Cell(45,5,$nom_est,'LBR',0,'L',$fondo);
					$this->Cell(30,5,$cel_papa,'LBR',0,'L',$fondo);
					$this->Cell(30,5,$cel_mama,'LBR',0,'L',$fondo);
					$this->Cell(20,5,(number_format($val_pag, 0, '.', ',')),'LBR',0,'R',$fondo);
					$this->Cell(0,5,$estado_plataforma,'LBR',0,'L',$fondo);					
					$this->Ln(5);
					$fondo=!$fondo;
					$l+=1;
				}
				$i+=1;
			}
			$this->Cell(0,5,"  ",'T',1,'R',false);
		}

		$obj_bd->bd_consultar("SELECT m10t.gru, cod_est, ape_est, nom_est, fec_mat, nue FROM (m10t INNER JOIN m03t ON m10t.gru=m03t.gru) WHERE (mat='') and (can='') and (m10t.nue='') ORDER BY CAST(m03t.niv AS SIGNED), m10t.gru, ape_est, nom_est","NO");
		if ($obj_bd->numregistros>0)
		{
			$this->titulo="ESTUDIANTES ANTIGUOS QUE PAGARON Y NO HAN MATRICULADO";

			$this->AddPage('L','Letter');
			$this->SetFillColor(219,247,223);
			$this->SetFont('helvetica','',10);
			$i=1;
			$l=1;
			$fondo=false;
			$this->aux_gru="";
			$this->dir_cur="";
			$this->ult_dir_cur="";
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$this->gru=$registro[0];
				$cod_est=$registro[1];
				$cod_enc=$obj_fun->encrypt($registro[1]);
				$ape_est=utf8_decode($registro[2]);	
				$nom_est=utf8_decode($registro[3]);
				
				$obj_bd_car->bd_consultar("SELECT id, cp0, cp9, cp10 FROM v01t WHERE (cp0='M') and (cp1='$cod_est') and (cp4='$ano') and (cp10='') and (cp23!='0') and (cp38!='0000-00-00') LIMIT 1","NO");
				if ($obj_bd_car->numregistros>0){
					$reg_car = $obj_bd_car->bd_extraer();
					$val_pag = $reg_car['cp9'];
					
					$cel_papa='';
					$obj_bd1->bd_consultar("SELECT cel FROM m12t WHERE (cod_est='$cod_est')","NO");
					if ($obj_bd1->numregistros>0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						$cel_papa = $registro1['cel'];
					}
					$cel_mama='';
					$obj_bd1->bd_consultar("SELECT cel FROM m13t WHERE (cod_est='$cod_est')","NO");
					if ($obj_bd1->numregistros>0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						$cel_mama = $registro1['cel'];
					}

					$estado_plataforma = "Sin iniciar";

					$obj_bd1->bd_consultar("Select * from m59t where (cod_est='$cod_est')");
					if ($obj_bd1->numregistros > 0){
						$registro2 = $obj_bd1->bd_extraer();
						if($registro2['fir_con']=='1'){
							$estado_plataforma = "Firmó documentos";
						}else{
							if($registro2['tom_fot']=='1'){
								$estado_plataforma = "Se tomó la foto";
							}else{
								if($registro2['ver_cod']=='1'){
									$estado_plataforma = "Verificó el código";
								}else{
									if($registro2['pas_rea']=='3'){
										$estado_plataforma = "Subió Documentos";
									}else{
										if($registro2['pas_rea']=='2'){
											$estado_plataforma = "Realizó Autorizaciones";
										}else{
											if($registro2['pas_rea']=='1'){
												$estado_plataforma = "Actualizó Datos";
											}else{
												$estado_plataforma = "Sin iniciar";
											}
										}
									}
								}
							}
						}
					}

					$this->Cell(10,5,$l,'LBR',0,'C',$fondo);
					$this->Cell(15,5,$this->gru,'LBR',0,'C',$fondo);
					$this->Cell(22,5,$cod_est,'LBR',0,'C',$fondo);
					$this->Cell(45,5,$ape_est,'LBR',0,'L',$fondo);
					$this->Cell(45,5,$nom_est,'LBR',0,'L',$fondo);
					$this->Cell(30,5,$cel_papa,'LBR',0,'L',$fondo);
					$this->Cell(30,5,$cel_mama,'LBR',0,'L',$fondo);
					$this->Cell(20,5,(number_format($val_pag, 0, '.', ',')),'LBR',0,'R',$fondo);
					$this->Cell(0,5,$estado_plataforma,'LBR',0,'L',$fondo);	
					$this->Ln(5);
					$fondo=!$fondo;
					$l+=1;
				}
				$i+=1;
			}
			$this->Cell(0,5,"  ",'T',1,'R',false);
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
	$pdf->SetMargins(10,10,10);
	$pdf->FancyTable($header,$grado);
	$pdf->Output('I',"Pagos_sin_matricular".$ano.".pdf");
}
?>