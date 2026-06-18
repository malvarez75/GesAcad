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
	var $anc_nom;
	var $tot_anc;
	var $anc_col;
	var $gru;
	var $aux_gru;
	var $dir_cur;
	var $ult_dir_cur;

	var $tab_inc;
	var $inc_cam;
	var $nom_cam;
	var $anc_cam;
	var $ope_cam;
	var $bus_cam;

	function Header()
	{
	    //Logo
	    $obj_sou= new sources();
	    @session_start();
	    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',10,5,0,25);

		$titulo=trim($_REQUEST['t']);
		$_SESSION['consulta_estudiantes']['txttit']=$titulo;
		$ncol=trim($_REQUEST['ncol']);
		$_SESSION['consulta_estudiantes']['txtcol']=$ncol;
		$inc=trim($_REQUEST['inc']);
		$lis_mat=trim($_REQUEST['lm']);
		switch ($lis_mat) {
			case '':
				$lis_mat="LISTADO GENERAL DE ESTUDIANTES";
				break;
			case '1':
				$lis_mat="ESTUDIANTES MATRICULADOS";
				break;
			case '2':
				$lis_mat="ESTUDIANTES SIN MATRICULAR";
		}
		
		$ano=$_SESSION['ano_lec'];

	    //Título
	    $this->SetFont('helvetica','B',11);
	    $obj_bd = new data ();
	    $obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("SELECT * from c03t where (ins='{$_SESSION['ie']}') and (nom_arc='".basename( __FILE__ )."') AND (pla='0')");
		if ($obj_bd->numregistros>0)
		{
			$registro=$obj_bd->bd_extraer();
			$reg_sgc=$registro['reg_sgc'];
		}
	    $this->Cell(0,4,utf8_decode($obj_sou->nombre_organizacion),0,1,'R');
	    $this->Cell(0,4,utf8_decode($obj_sou->nombre_organizacion2),0,1,'R');
	    $this->Cell(0,4,utf8_decode($obj_sou->nombre_organizacion3),0,1,'R');
	    $this->Cell(0,4,utf8_decode($lis_mat),0,1,'R');
	    $this->Cell(20,5,$reg_sgc,0,1,'C');
	    //Salto de línea
	    $this->SetFont('helvetica','I',12);
	    //$this->Ln(5);
	    //$this->Cell(25,5,'',0,0,'L');
	    if(strlen($titulo)>70){
	    	$this->SetFont('helvetica','I',8);
	    	$this->MultiCell(0,4,utf8_decode($titulo),'T','C');
	    }else{
	    	$this->MultiCell(0,5,utf8_decode($titulo),'T','C');
	    	$this->Ln(3);
	    }
		$this->SetFont('helvetica','B',10);
		$this->SetFillColor(240,240,240);
		$this->Cell(25,5,'AÑO',1,0,'L',true);
		if($inc==''){
			$alt_tit=5;
		}else{
			$alt_tit=10;
		}
		if($_REQUEST['sg']=='1'){
			$this->Cell(20,5,$ano,1,0,'L',false);
			$this->Cell(20,5,'GRUPO',1,0,'L',true);
			$this->Cell(0,5,$this->gru,1,1,'L',false);
			$this->Cell(10,$alt_tit,'N°',1,0,'C',true);
		}else{
			$this->Cell(0,5,$ano,1,0,'L',false);
			$this->Ln();
			$this->Cell(10,$alt_tit,'N°',1,0,'C',true);
			$this->Cell(15,$alt_tit,'GRUPO',1,0,'L',true);
		}
		$this->Cell(15,$alt_tit,'CÓD',1,0,'C',true);
		$this->Cell(40,$alt_tit,'APELLIDOS',1,0,'C',true);
		if($inc==''){
			if($ncol!=0){
				if($_REQUEST['sg']=='1'){
					$this->anc_col= 91/$ncol;
				}else{
					$this->anc_col= 76/$ncol;
				}
			}else{
				$this->anc_col=0;
			}
			if($ncol>0){
				$this->Cell(40,5,'NOMBRES',1,0,'C',true);
				for($i=1;$i<=($ncol-1);$i++){
					$this->Cell($this->anc_col,5,'',1,0,'C',true);
				}
				$this->Cell(0,5,'',1,0,'C',true);
			}else{
				$this->Cell(0,5,'NOMBRES',1,0,'C',true);
			}
		}else{
			if($_REQUEST['sg']=='1'){
				if($this->tot_anc<=91){
					$this->anc_nom = 131 - $this->tot_anc;
				}else{
					if($this->tot_anc<=155){
						$this->anc_nom = 195 - $this->tot_anc;
					}else{
						$this->anc_nom = 271 - $this->tot_anc;
					}
				}
			}else{
				if($this->tot_anc<=76){
					$this->anc_nom = 116 - $this->tot_anc;
				}else{
					if($this->tot_anc<=140){
						$this->anc_nom = 180 - $this->tot_anc;
					}else{
						$this->anc_nom = 256 - $this->tot_anc;
					}
				}
			}
			
			$this->Cell($this->anc_nom,10,'NOMBRES',1,0,'C',true);
			$x=$this->GetX();
			$ult_tit=$this->tab_inc[0];
			$anc_agr=$this->anc_cam[0];
			$i=1;
			while($i<count($this->tab_inc)){
				if($this->tab_inc[$i]==$ult_tit){
					$anc_agr+=$this->anc_cam[$i];
				}else{
					switch ($ult_tit) {
						case 'm10t':
							$tit_bus='Estudiante';
							break;
						case 'm11t':
							$tit_bus='Responsable de Pagos';
							break;
						case 'm11t_1':
							$tit_bus='Acudiente';
							break;
						case 'm12t':
							$tit_bus='Padre';
							break;
						case 'm13t':
							$tit_bus='Madre';
							break;
						case 'm15t':
							$tit_bus='His. Clínica';
							break;			
					}
					$this->Cell($anc_agr,5,utf8_decode($tit_bus),1,0,'C',true);
					$ult_tit=$this->tab_inc[$i];
					$anc_agr=$this->anc_cam[$i];
				}
				$i++;
			}
			switch ($ult_tit) {
				case 'm10t':
					$tit_bus='Estudiante';
					break;
				case 'm11t':
					$tit_bus='Responsable de Pagos';
					break;
				case 'm11t_1':
					$tit_bus='Acudiente';
					break;
				case 'm12t':
					$tit_bus='Padre';
					break;
				case 'm13t':
					$tit_bus='Madre';
					break;
				case 'm15t':
					$tit_bus='His. Clínica';
					break;			
			}
			$this->Cell($anc_agr,5,utf8_decode($tit_bus),1,1,'C',true);
			$this->SetX($x);		
			for($i=0;$i<count($this->nom_cam);$i++){
				$this->Cell($this->anc_cam[$i],5,utf8_decode($this->nom_cam[$i]),1,0,'C',true);
			}
			
		}
		$this->Ln(5);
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
	    if($_REQUEST['sg']=='1'){
		    if($this->ult_dir_cur==""){
		    	$this->ult_dir_cur=$this->dir_cur;
		    }
		    $this->Cell(80,4,'Director(a) de Curso: '.$this->ult_dir_cur,'T',0,'L');
		    if($this->aux_gru!=$this->gru){
	    		$this->ult_dir_cur=$this->dir_cur;
	    	}
		}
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
	function FancyTable()
	{
		date_default_timezone_set("America/Bogota");
		$fec_act=date('Y-m-d', time());

		$obj_sou= new sources();
		$obj_fun= new functions();

		$tip_lis=trim($_REQUEST['tl']);
		$gru=trim($_REQUEST['g']);
		$rango=trim($_REQUEST['r']);
		$ncol=trim($_REQUEST['ncol']);
		$inc=trim($_REQUEST['inc']);
		$lis_mat=trim($_REQUEST['lm']);

		$_SESSION['consulta_estudiantes']['opttip_lis']=trim($_REQUEST['tl']);
		$_SESSION['consulta_estudiantes']['txtgru']=trim($_REQUEST['g']);
		$_SESSION['consulta_estudiantes']['txtran']=trim($_REQUEST['r']);
		$_SESSION['consulta_estudiantes']['chksep_gru']=trim($_REQUEST['sg']);
		$_SESSION['consulta_estudiantes']['chkmat']=trim($_REQUEST['lm']);

		if($inc!=""){
		    $tab_inc=explode(";",$_REQUEST['tbinc']);
		    $inc_cam=explode(";",$_REQUEST['inc']);
		    $nom_cam=explode(";",$_REQUEST['nci']);
		    $anc_cam=explode(";",$_REQUEST['aci']);
		    $ope_cam=explode(";",$_REQUEST['oi']);
		    $bus_cam=explode(";",$_REQUEST['ict']);

		    $_SESSION['consulta_estudiantes']['agr_cam']['tab_inc']=array();
		    $_SESSION['consulta_estudiantes']['agr_cam']['inc_cam']=array();
		    $_SESSION['consulta_estudiantes']['agr_cam']['nom_cam']=array();
		    $_SESSION['consulta_estudiantes']['agr_cam']['ope_cam']=array();
		    $_SESSION['consulta_estudiantes']['agr_cam']['bus_cam']=array();
		    $_SESSION['consulta_estudiantes']['agr_cam']['anc_cam']=array();
		    for($j=0;$j<count($nom_cam);$j++){
		        $_SESSION['consulta_estudiantes']['agr_cam']['tab_inc'][]=$tab_inc[$j];
		        $_SESSION['consulta_estudiantes']['agr_cam']['inc_cam'][]=$inc_cam[$j];
		        $_SESSION['consulta_estudiantes']['agr_cam']['nom_cam'][]=$nom_cam[$j];
		        $_SESSION['consulta_estudiantes']['agr_cam']['ope_cam'][]=$ope_cam[$j];
		        $_SESSION['consulta_estudiantes']['agr_cam']['bus_cam'][]=$bus_cam[$j];
		        $_SESSION['consulta_estudiantes']['agr_cam']['anc_cam'][]=$anc_cam[$j];
		    }

		    //array_multisort($tab_inc, $inc_cam, $nom_cam, $anc_cam, $ope_cam, $bus_cam);
		}
		
		$orientacion='P';
		$tamano='Letter';
		if($inc!=""){
			
			$this->tot_anc=0;
			for($i=0;$i<count($this->inc_cam);$i++){
				$this->tot_anc+=$this->anc_cam[$i];
			}
			if($this->tot_anc>91){
				$orientacion='L';
				if($this->tot_anc>155){
					$tamano='Legal';
				}
			}
		}
		
		$ped_ran=true;
		switch ($gru) {
			case '':
				$con_niv='';
				break;
			case 'P':
				$con_niv=" and ((niv='C') or (niv='P') or (niv='PJ') or (niv='J') or (niv='T') or (niv='1') or (niv='2') or (niv='3') or (niv='4') or (niv='5'))";
				break;
			case 'B':
				$con_niv=" and ((niv='6') or (niv='7') or (niv='8') or (niv='9') or (niv='10') or (niv='11'))";
				break;
			default:
				if($tip_lis==0){
					$con_niv=" and (gru='$gru')";
				}else{
					$con_niv=" and (niv='$gru')";
				}
				$ped_ran=false;
				break;
		}
		$con_ran='';
		if($ped_ran){
			switch ($rango) {
				case '':
					$con_ran='';
					break;
				default:
					$con_ran=" and (gru like '%".$rango."')";
					break;
			}
		}
		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd2 = new data();
		//$obj_bd2->bd_base_gen();
		$obj_bd3 = new data();
		$obj_bd3->bd_base_gen();

		switch ($lis_mat) {
			case '':
				$cad_mat="";
				break;
			case '1':
				$cad_mat="and (mat='1')";
				break;
			case '2':
				$cad_mat="and (mat='')";
				break;
		}
		$sql = "Select gru, cod_est, ape_est, nom_est, nue, fec_nac from m10t where (can='') ".$cad_mat." ".$con_niv." ".$con_ran." order by CAST(niv AS SIGNED), gru, ape_est, nom_est";
		$obj_bd->bd_consultar($sql);
		if ($obj_bd->numregistros>0)
		{
			//$this->AddPage($orientacion,$tamano);
			$this->SetFillColor(219,247,223);
			$this->SetFont('helvetica','',10);
			$i=1;
			$fondo=false;
			$this->aux_gru="";
			$this->dir_cur="";
			$this->ult_dir_cur="";
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$this->gru=$registro[0];
				$cod_est=$registro[1];
				$ape_est=utf8_decode($registro[2]);	
				$nom_est=utf8_decode($registro[3]);	
				$nue=$registro[4];

				if($this->aux_gru!=$this->gru){
					if($_REQUEST['sg']=='1'){
						if($this->aux_gru!=""){
							$this->Cell(0,5,"  ",'T',1,'R',false);
						}
					}
					
					$obj_bd1->bd_consultar("SELECT gru, nom_pro, ape_pro FROM (m03t INNER JOIN m02t ON m03t.ced_pro=m02t.ced_pro) WHERE gru='{$this->gru}'");
					if ($obj_bd1->numregistros>0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						$ape_pro=utf8_decode($registro1['ape_pro']);	
						$nom_pro=utf8_decode($registro1['nom_pro']);	
						$this->dir_cur=$nom_pro." ".$ape_pro;
						if($this->aux_gru==""){
					    	$this->ult_dir_cur=$this->dir_cur;
					    }
					}
					if(($_REQUEST['sg']=='1')||($this->aux_gru=="")){
						$this->AddPage($orientacion,$tamano);
						$l=1;
					}/*else{
						$this->AddPage($orientacion,$tamano);
						$this->Cell(0,5,"No saldría por sg=".$_REQUEST['sg'].", aux_gru=".$this->aux_gru,'LBR',1,'C');
					}*/
					$this->aux_gru=$this->gru;
					
				}
				if($nue=="1"){
					$this->SetFont('helvetica','I',10);
				}else{
					$this->SetFont('helvetica','',10);
				}
				if($inc==''){
					$this->Cell(10,5,$l,'LBR',0,'C',$fondo);
					if($_REQUEST['sg']!='1'){
						$this->Cell(15,5,$this->gru,'LBR',0,'L',$fondo);
					}
					$this->Cell(15,5,$cod_est,'LBR',0,'C',$fondo);
					$this->Cell(40,5,$ape_est,'LBR',0,'L',$fondo);
					if($ncol>0){
						$this->Cell(40,5,$nom_est,'LBR',0,'L',$fondo);
						for($j=1;$j<=($ncol-1);$j++){
							$this->Cell($this->anc_col,5,'','LBR',0,'L',$fondo);
						}
						$this->Cell(0,5,'','LBR',0,'L',$fondo);
					}else{
						$this->Cell(0,5,$nom_est,'LBR',0,'L',$fondo);
					}
					$this->Ln(5);
					$fondo=!$fondo;
					$l+=1;
				}else{
					
					$imp_linea=1;
					$mat_col=array();
					for($j=0;$j<count($this->inc_cam);$j++){
						$mat_tabla=explode("-",$this->inc_cam[$j]);

						if($mat_tabla[0]=='@edad'){
							$fec_nac=$registro[5];
							$edad = $obj_fun->tiempo_transcurrido($fec_nac, $fec_act, "AM");
							$mat_col[]=utf8_decode($edad);
						}else{

							$tabla=explode(".",$mat_tabla[0]);
							
							$operador=$this->ope_cam[$j];
							if($operador=="-"){
								$sql="SELECT ".$mat_tabla[0]." FROM ".$tabla[0]." where (cod_est='$cod_est') LIMIT 1";
							}else{
								if($mat_tabla[1]==''){
									$dato_buscar=$this->bus_cam[$j];
									if($operador!="contiene"){
										$sql="SELECT ".$mat_tabla[0]." FROM ".$tabla[0]." where (cod_est='$cod_est') and (".$mat_tabla[0].$operador."'".$dato_buscar."') LIMIT 1";
									}else{
										$sql="SELECT ".$mat_tabla[0]." FROM ".$tabla[0]." where (cod_est='$cod_est') and (".$mat_tabla[0]." like '%".$dato_buscar."%') LIMIT 1";
									}
								}else{
									$sql="SELECT ".$mat_tabla[0]." FROM ".$tabla[0]." where (cod_est='$cod_est') LIMIT 1";
								}
							}
							$obj_bd2->bd_consultar($sql);
							if ($obj_bd2->numregistros==0){
								if($operador!="-"){
			                        $imp_linea=0;
			                    }
								$des_cam="";
							}else{
								$registro2 = $obj_bd2->bd_extraer();
								$des_cam=$mat_tabla[0];
								if($mat_tabla[1]!=''){
									$tabla2=explode(".",$mat_tabla[1]);
									$cam1=$registro2[0];
									if($operador=="-"){
										$sql="SELECT ".$mat_tabla[2]." FROM ".$tabla2[0]." where (".$mat_tabla[1]."='$cam1')";
									}else{
										$dato_buscar=$this->bus_cam[$j];
										if($operador!="contiene"){
											$sql="SELECT ".$mat_tabla[2]." FROM ".$tabla2[0]." where (".$mat_tabla[1]."='$cam1') and (".$mat_tabla[2].$operador."'".$dato_buscar."') LIMIT 1";
										}else{
											$sql="SELECT ".$mat_tabla[2]." FROM ".$tabla2[0]." where (".$mat_tabla[1]."='$cam1') and (".$mat_tabla[2]." like '%".$dato_buscar."%') LIMIT 1";
										}
									}
									/*$des_cam=$sql;*/
									
									$obj_bd3->bd_consultar($sql);
									if ($obj_bd3->numregistros==0){
										if($operador!="-"){
					                        $imp_linea=0;
					                    }
										$des_cam="";
									}else{
										$registro3 = $obj_bd3->bd_extraer();
										$des_cam=utf8_decode($registro3[0]);
									}
								}else{
									$des_cam=utf8_decode($registro2[0]);
								}
							}
							$mat_col[]=$des_cam;
						}
					}
					if($imp_linea==1){
						$this->Cell(10,5,$l,'LBR',0,'C',$fondo);
						if($_REQUEST['sg']!='1'){
							$this->Cell(15,5,$this->gru,'LBR',0,'L',$fondo);
						}
						$this->Cell(15,5,$cod_est,'LBR',0,'C',$fondo);
						$this->Cell(40,5,$ape_est,'LBR',0,'L',$fondo);
						$this->Cell($this->anc_nom,5,$nom_est,'LBR',0,'L',$fondo);

						for($j=0;$j<count($mat_col);$j++){
							$this->Cell($this->anc_cam[$j],5,$mat_col[$j],'LBR',0,'L',$fondo);
						}
						$this->Ln(5);
						$fondo=!$fondo;
						$l+=1;
					}
				}
				$i+=1;			
			}
			$this->Cell(0,5,"  ",'T',1,'R',false);
		}
	}
}
//Creación del objeto de la clase heredada
$t=$_SESSION['ced_pro'];
if($t=="")
{
	session_unset();
	echo "<script>window.location='index.php'</script>";
}
else
{
	$pdf=new PDF();

	$inc=trim($_REQUEST['inc']);
	if($inc!=""){
		$pdf->tab_inc=explode(";",$_REQUEST['tbinc']);
		$pdf->inc_cam=explode(";",$_REQUEST['inc']);
		$pdf->nom_cam=explode(";",$_REQUEST['nci']);
		$pdf->anc_cam=explode(";",$_REQUEST['aci']);
		$pdf->ope_cam=explode(";",$_REQUEST['oi']);
		$pdf->bus_cam=explode(";",$_REQUEST['ict']);

		array_multisort($pdf->tab_inc, $pdf->inc_cam, $pdf->nom_cam, $pdf->anc_cam, $pdf->ope_cam, $pdf->bus_cam);
	}

	//Títulos de las columnas
	$header=array('','');
	//Carga de datos
	$pdf->AliasNbPages();
	$pdf->SetMargins(10,10,10);
	$pdf->FancyTable();
	$pdf->Output();
}
?>