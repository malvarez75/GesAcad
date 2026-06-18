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
		$ano_lec=$_SESSION['ano_lec'];

		$obj_fun= new functions();
		$obj_sou= new sources();
		$per_act=$obj_sou->buscar_periodo();

		$id=$_REQUEST['id'];

		$obj_bd1 = new data();
		$obj_bd1->bd_base_gen();

		$num_con="";
		if($_REQUEST['con']=="1"){
			$obj_bd1->bd_consultar("SELECT * from m30t where (ins='{$_SESSION['ie']}')");
			if ($obj_bd1->numregistros > 0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$pre=$registro1['pre'];
				$num=$registro1['num'];
				$suf=$registro1['suf'];
				$num++;
				$num_con=$pre.$num.$suf;
				$obj_bd1->bd_consultar("UPDATE m30t SET num='$num'");
			}
		}else{
			if($_REQUEST['nc']!=""){
				$num_con=$_REQUEST['nc'];
			}
		}

		$obj_bd = new data ();
		$obj_bd->bd_consultar("SELECT * FROM m10t WHERE (id='$id') and (mat='1')");
		if ($obj_bd->numregistros > 0){
			$registro = $obj_bd->bd_extraer();
			$num_doc=$registro['num_doc'];
			$gru=$registro['gru'];		
			$per=5;
			$g1=explode("-", $gru);
			$niv=$g1[0];
			$can_mat=$registro['can'];
			$fec_can_mat=$registro['fec_can'];

			$obj_bd1->bd_consultar("SELECT * from m27t WHERE (niv='{$g1[0]}')");
			if ($obj_bd1->numregistros > 0)
			{
				$registro1 = $obj_bd1->bd_extraer();
				$nombre_grado=utf8_decode($registro1['des']);
			}

			$cod_est=$registro['cod_est'];
			$ape_est=uc_latin1(utf8_decode($registro['ape_est']));	
			$nom_est=uc_latin1(utf8_decode($registro['nom_est']));
			$gen=$registro['gen'];
			switch ($gen) {
				case 'M':
					$letra="O";
					break;
				case 'F':
					$letra="A";
					break;
			}
			$y=$this->GetY();
			$this->Image('../img/logos_'.$_SESSION['ie'].'/logo_certificado.png',10,10,20);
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
			$this->SetY(50);
			$this->Cell(40,5,$reg_sgc,0,1,'C');
			date_default_timezone_set("America/Bogota");
			$hor=date('h:i', time());
			$fec=date('Y-m-d', time());

		    //Título
		    $this->SetY($y);
		    
		    $this->Cell(50,4,'',0,0,'L');
		    $this->Cell(50,4,'CERTIFICADO No.'.$num_con,0,0,'L');
		    $this->SetFont('helvetica','',10);
		    $this->Cell(0,4,'No. Registro DANE '.$obj_sou->dane.' '.$obj_sou->reg_se,0,1,'R');
		    $this->Ln();
		    $this->Cell(50,4,'',0,0,'L');
		    $texto="Los suscritos Rector(a) y Secretario(a) del ".utf8_decode($obj_sou->nombre_plantel).", aprobado en ".utf8_decode($obj_sou->resolucion).", ".utf8_decode($obj_sou->licencia).".";
		    $this->MultiCell(0,4,$texto,0,'J');
		    $this->Ln(); 
		    $this->SetFont('helvetica','B',10);
		    $this->Cell(0,4,'CERTIFICAN',0,1,'C');
		    $this->SetFont('helvetica','',10);
			$this->Ln();
			$texto="Que ".($nom_est).' '.($ape_est).", identificado(a) con documento número ".$num_doc.", ";
		    //$this->Cell(80,4,mb_strtoupper($nom_est).' '.mb_strtoupper($ape_est),0,0,'L');
		    //$this->Cell(0,4,$cod_est,0,1,'R');
			$pro="";
			$pen="";
			$obj_bd4 = new data ();
			$obj_bd4->bd_consultar("SELECT * FROM v20t WHERE (cod_est='{$cod_est}')");
			if($obj_bd4->numregistros>0){
				$registro4 = $obj_bd4->bd_extraer();
				$pro=$registro4['pro'];
				$pen=$registro4['pen'];
			}else{
				$obj_bd4->bd_consultar("SELECT * FROM v18t WHERE (cod_est='{$cod_est}')");
				if($obj_bd4->numregistros>0){
					$registro4 = $obj_bd4->bd_extraer();
					$pro=$registro4['pro'];
					$pen=$registro4['pen'];
				}else{
					$pro="*";
					$pen='1';
				}
			}
			if($pen=="1"){
				$texto_prom="SIN FINALIZAR";
			}else{
				if($pro=="1"){
					$texto_prom="y APROBÓ";
				}else{
					$texto_prom="y NO APROBÓ";
				}
			}
			$texto.="durante el año ".$ano_lec." cursó ".$texto_prom.", en este plantel educativo, el grado ".$nombre_grado.", obteniendo los resultados que a continuación se señalan.";
	    		$this->MultiCell(0,4,$texto,0,'J');	
			$mat_per=array();
			$obj_bd2 = new data ();
			for($i1=1;$i1<=$per_act;$i1++){
				$obj_bd2->bd_consultar("SELECT cod_est, val_not, por_acu FROM v17t_".$i1." WHERE (cod_est='$cod_est') and (val_not<>'')");
				if ($obj_bd2->numregistros > 0){
					$mat_per[]=$i1;
				}
			}
			$anc_area=120-(count($mat_per)*10);
			if($pro!="*"){
				$texto="I.H.S: Intensidad Horaria Semanal, DEF: Definitiva del año lectivo, REC:Realizó Recuperación";
			}else{
				$texto="I.H.S: Intensidad Horaria Semanal, PRO: Promedio de los períodos cursados";
			}
			$this->Cell(0,6,$texto,'1',1,'L');
			$this->SetFillColor(0,0,0);
			$this->SetTextColor(255,255,255);
			$this->SetDrawColor(255,255,255);
			$this->SetFont('helvetica','B',10);
			$y=$this->GetY();
			$this->Cell($anc_area,8,"ÁREA / Asignatura",'LTBR',0,'C',true);
			$this->Cell(10,8,"I.H.S.",'TRB',0,'C',true);
			$x=$this->GetX();
			if(count($mat_per)!=0){
				$this->Cell(count($mat_per)*10,4,"Período",'TRB',0,'C',true);
			}
			if($pro!="*"){
				$this->Cell(10,8,"DEF",'TRB',0,'C',true);
				$this->Cell(10,8,"REC",'TRB',0,'C',true);
			}else{
				$this->Cell(10,8,"PRO",'TRB',0,'C',true);
			}
			$this->Cell(0,8,"ESCALA NACIONAL",'TRB',1,'C',true);
			$this->SetY($this->GetY()-4);
			$this->SetX($x);
			for($h=0;$h<count($mat_per);$h++){
				$this->Cell(10,4,$mat_per[$h],'TRB',0,'C',true);
			}
			$this->Ln();
			$this->SetFont('helvetica','',10);
			$this->SetDrawColor(0,0,0);
			$this->SetFillColor(172,172,172);
			$this->SetTextColor(0,0,0);
			$sp=0;
			$n_a=0;
			$mat_are_rep=array();
			$obj_bd4 = new data ();
			for($j=0;$j<count($this->mat_are);$j++){
				$cod_are=$this->mat_are[$j];
				$cal_pro=$this->mat_cal_pro_are[$j];
				$des_are=($this->mat_des_are[$j]);
				$def_are=0;
				$acu=0;
				$tot_not=0;
				for($h=0;$h<count($mat_per);$h++){
					$i1=$mat_per[$h];
					$obj_bd2->bd_consultar("SELECT cod_est, val_not, por_acu FROM v17t_".$i1." WHERE (cod_are='$cod_are') and (cod_est='$cod_est') and (val_not<>'')");
					if ($obj_bd2->numregistros > 0){
						$registro2=$obj_bd2->bd_extraer();
						$val_not=$registro2["val_not"];
						if($val_not!=""){
							$acu+=$val_not;
							$tot_not++;
						}
					}
				}
				if($tot_not!=0){
					$this->SetFont('helvetica','BI',10);
					$this->Cell($anc_area,4,$des_are,'LR',0,'L',true);
					$this->Cell(10,4,"",'R',0,'C',true);				
					
					for($h=0;$h<count($mat_per);$h++){
						$i1=$mat_per[$h];
						$obj_bd2->bd_consultar("SELECT cod_est, val_not, por_acu FROM v17t_".$i1." WHERE (cod_are='$cod_are') and (cod_est='$cod_est') and (val_not<>'')");
						if ($obj_bd2->numregistros > 0){
							$registro2=$obj_bd2->bd_extraer();
							$val_not=$registro2["val_not"];
							if($val_not!=""){
								$acu+=$val_not;
								$tot_not++;
								$this->Cell(10,4,$val_not,'R',0,'R',true);
							}else{
								$this->Cell(10,4,"",'R',0,'R',true);
							}
						}else{
							$this->Cell(10,4,"",'R',0,'R',true);
						}
					}
					$def_are=$obj_fun->redondear($acu/$tot_not,1);
					$sp+=$def_are;
					$n_a++;
					
					if($cal_pro=='1'){
						$sp+=$def_are;
						$n_a++;
					}
					$rec=0;
					if($_SESSION['prom_are']!='1'){
						if($def_are==0){
							$this->Cell(10,4,"",'R',0,'R',true);
						}else{
							$this->Cell(10,4,$def_are,'R',0,'R',true);
						}
						$obj_bd4->bd_consultar("SELECT * FROM v19t WHERE (cod_est='$cod_est') and (cod_are='$cod_are') and (val_not<>'')");
						if($obj_bd4->numregistros>0){
							$registro4 = $obj_bd4->bd_extraer();
							$rec=($registro4['val_not']);
							$mat_are_rep[]=$des_are;
						}
						if($pro!="-"){			
							if($rec==0){
								$this->Cell(10,4,"",'R',0,'R',true);
							}else{
								$this->Cell(10,4,$rec,'R',0,'R',true);
								$def_are=$rec;
							}
						}
					}else{
						/* aquí va la recuperación por asignaturas */
						/*miramos si el niño hizo alguna recuperación del área */
						
						$obj_bd4->bd_consultar("SELECT * FROM v19t WHERE (cod_est='$cod_est') and (cod_are='$cod_are') and (val_not<>'')");
						if($obj_bd4->numregistros>0){
							$def_are=count($this->mat_asi[$j]);
							$sum_asi=0;
							$tot_ih=0;
							for($k=0;$k<(count($this->mat_asi[$j]));$k++){
								
								$ih=$this->mat_ih[$j][$k];
								
								
								$obj_bd2->bd_consultar("SELECT * FROM v19t WHERE (cod_est='$cod_est') and (cod_asi='{$this->mat_asi[$j][$k]}') and (val_not<>'')");
								if($obj_bd2->numregistros>0){
									$registro2=$obj_bd2->bd_extraer();
									$val_not=$registro2["val_not"];
									$tot_ih+=$ih;
									$sum_asi+=($val_not*$ih);
								}else{
									$obj_bd2->bd_consultar("SELECT cod_est, val_not, por_acu FROM v16t_5 WHERE (cod_asi='{$this->mat_asi[$j][$k]}') and (cod_est='$cod_est') and (val_not<>'')");
									if ($obj_bd2->numregistros > 0){
										$registro2=$obj_bd2->bd_extraer();
										$val_not=($registro2["val_not"]);
										$tot_ih+=$ih;
										$sum_asi+=($val_not*$ih);
									}
								}
							}
							$def_are=$obj_fun->redondear(($sum_asi/$tot_ih),1);
							if($tot_ih!=0){
								
							}
						}

						if($def_are==0){
							$this->Cell(10,4,"",'R',0,'R',true);
						}else{
							$this->Cell(10,4,$def_are,'R',0,'R',true);
						}
						if($pro!="-"){			
							if($rec==0){
								$this->Cell(10,4,"",'R',0,'R',true);
							}else{
								$this->Cell(10,4,$rec,'R',0,'R',true);
								$def_are=$rec;
							}
						}
					}
					if($_SESSION['prom_are']!='1'){
						if($def_are<=$_SESSION['des_baj']){
							$this->Cell(0,4,"DESEMPEÑO BAJO",'R',1,'L',true);
						}elseif($def_are<=$_SESSION['des_bas']){
							$this->Cell(0,4,"DESEMPEÑO BÁSICO",'R',1,'L',true);
						}elseif($def_are<=$_SESSION['des_alt']){
							$this->Cell(0,4,"DESEMPEÑO ALTO",'R',1,'L',true);
						}else{
							$this->Cell(0,4,"DESEMPEÑO SUPERIOR",'R',1,'L',true);							
						}
					}else{
						$this->Cell(0,4,"",'R',1,'L',true);
					}
					$this->SetFont('helvetica','',10);
					for($k=0;$k<(count($this->mat_asi[$j])-1);$k++){
						$des_asi=$this->mat_des_asi[$j][$k];
						$ih=$this->mat_ih[$j][$k];
						$tot_asi=0;
						for($h=0;$h<count($mat_per);$h++){
							$i1=$mat_per[$h];
							$obj_bd2->bd_consultar("SELECT cod_est, val_not, por_acu FROM v16t_".$i1." WHERE (cod_asi='{$this->mat_asi[$j][$k]}') and (cod_est='$cod_est') and (val_not<>'')");
							if ($obj_bd2->numregistros > 0){
								$registro2=$obj_bd2->bd_extraer();
								$val_not=($registro2["val_not"]);
								if($val_not!=""){
									$tot_asi++;
								}
							}
						}
						if($tot_asi!=0){
							$this->Cell($anc_area,4,$des_asi,'LR',0,'L');
							$this->Cell(10,4,$ih,'R',0,'C');
							$tot_asi=0;
							$n_per=0;
							for($h=0;$h<count($mat_per);$h++){
								$i1=$mat_per[$h];
								$obj_bd2->bd_consultar("SELECT cod_est, val_not, por_acu FROM v16t_".$i1." WHERE (cod_asi='{$this->mat_asi[$j][$k]}') and (cod_est='$cod_est') and (val_not<>'')");
								if ($obj_bd2->numregistros > 0){
									$registro2=$obj_bd2->bd_extraer();
									$val_not=($registro2["val_not"]);
									if($val_not!=""){
										$this->Cell(10,4,$val_not,'R',0,'R');
										$tot_asi+=$val_not;
										$n_per++;
									}else{
										$this->Cell(10,4,"",'R',0,'R');
									}
								}else{
									$this->Cell(10,4,"",'R',0,'R');
								}
							}
							if($tot_asi==0){
								$tot_asi="";
							}else{
								$tot_asi=$obj_fun->redondear($tot_asi/$n_per,1);
							}
							$this->Cell(10,4,$tot_asi,'R',0,'R');
							$rec=0;
							if($_SESSION['prom_are']=='1'){
								$obj_bd4->bd_consultar("SELECT * FROM v19t WHERE (cod_est='$cod_est') and (cod_asi='{$this->mat_asi[$j][$k]}')");
								if($obj_bd4->numregistros>0){
									$registro4 = $obj_bd4->bd_extraer();
									$rec=($registro4['val_not']);
									$mat_are_rep[]=$des_are;
								}
							}
							if($pro!="-"){			
								if($rec==0){
									$this->Cell(10,4,"",'R',0,'R');
								}else{
									$this->Cell(10,4,$rec,'R',0,'R');
								}
							}
							if($_SESSION['prom_are']!='1'){
								$this->Cell(0,4,"",'R',1,'L');
							}else{
								$val_not=$tot_asi;
								if($rec!=0){
									$val_not=$rec;
								}
								if($val_not<=$_SESSION['des_baj']){
									$this->Cell(0,4,"Desempeño bajo",'R',1,'L');
								}elseif($val_not<=$_SESSION['des_bas']){
									$this->Cell(0,4,"Desempeño básico",'R',1,'L');
								}elseif($val_not<=$_SESSION['des_alt']){
									$this->Cell(0,4,"Desempeño alto",'R',1,'L');
								}else{
									$this->Cell(0,4,"Desempeño superior",'R',1,'L');							
								}
							}
						}
					}
					$des_asi=$this->mat_des_asi[$j][$k];
					$ih=$this->mat_ih[$j][$k];
					$tot_asi=0;
					for($h=0;$h<count($mat_per);$h++){
						$i1=$mat_per[$h];
						$obj_bd2->bd_consultar("SELECT cod_est, val_not, por_acu FROM v16t_".$i1." WHERE (cod_asi='{$this->mat_asi[$j][$k]}') and (cod_est='$cod_est') and (val_not<>'')");
						if ($obj_bd2->numregistros > 0){
							$registro2=$obj_bd2->bd_extraer();
							$val_not=($registro2["val_not"]);
							if($val_not!=""){
								$tot_asi++;
							}
						}
					}
					if($tot_asi!=0){
						$this->Cell($anc_area,4,$des_asi,'LR',0,'L');
						$this->Cell(10,4,$ih,'R',0,'C');
						$tot_asi=0;
						$n_per=0;
						for($h=0;$h<count($mat_per);$h++){
							$i1=$mat_per[$h];
							$obj_bd2->bd_consultar("SELECT cod_est, val_not, por_acu FROM v16t_".$i1." WHERE (cod_asi='{$this->mat_asi[$j][$k]}') and (cod_est='$cod_est') and (val_not<>'')");
							if ($obj_bd2->numregistros > 0){
								$registro2=$obj_bd2->bd_extraer();
								$val_not=($registro2["val_not"]);
								if($val_not!=""){
									$this->Cell(10,4,$val_not,'R',0,'R');
									$tot_asi+=$val_not;
									$n_per++;
								}else{
									$this->Cell(10,4,"",'R',0,'R');
								}
							}else{
								$this->Cell(10,4,"",'R',0,'R');
							}
						}
						if($tot_asi==0){
							$tot_asi="";
						}else{
							$tot_asi=$obj_fun->redondear($tot_asi/$n_per,1);
						}
						$this->Cell(10,4,$tot_asi,'R',0,'R');
						$rec=0;
						if($_SESSION['prom_are']=='1'){
							$obj_bd4->bd_consultar("SELECT * FROM v19t WHERE (cod_est='$cod_est') and (cod_asi='{$this->mat_asi[$j][$k]}')");
							if($obj_bd4->numregistros>0){
								$registro4 = $obj_bd4->bd_extraer();
								$rec=($registro4['val_not']);
								$mat_are_rep[]=$des_are;
							}
						}
						if($pro!="-"){			
							if($rec==0){
								$this->Cell(10,4,"",'R',0,'R');
							}else{
								$this->Cell(10,4,$rec,'R',0,'R');
							}
						}
						if($_SESSION['prom_are']!='1'){
							$this->Cell(0,4,"",'R',1,'L');
						}else{
							$val_not=$tot_asi;
							if($rec!=0){
								$val_not=$rec;
							}
							if($val_not<=$_SESSION['des_baj']){
								$this->Cell(0,4,"Desempeño bajo",'R',1,'L');
							}elseif($val_not<=$_SESSION['des_bas']){
								$this->Cell(0,4,"Desempeño básico",'R',1,'L');
							}elseif($val_not<=$_SESSION['des_alt']){
								$this->Cell(0,4,"Desempeño alto",'R',1,'L');
							}else{
								$this->Cell(0,4,"Desempeño superior",'R',1,'L');							
							}
						}
					}
				}
			}
			//$this->Cell(0,4,"",'T',1,'L');
			
			$this->SetFont('helvetica','',8);
			if(file_exists("../texto_cer.txt")){
				$texto = file_get_contents("../texto_cer.txt");
			}
			if($can_mat=="1"){
				$this->Cell(0,4,'Canceló Matrícula el '.date("d",strtotime($fec_can_mat)).' de '.$obj_fun->mes_texto(date("m",strtotime($fec_can_mat))).' de '.date("Y",strtotime($fec_can_mat)),1,1,'L');
			}
			/*$texto=utf8_decode($obj_sou->texto_cer);
		    $texto.="Para la aprobación de un área, se realiza un promedio ponderado entre las asignaturas que la conforman, teniendo en cuenta la intensidad horaria de las mismas.";*/
		    $this->MultiCell(0,4,$texto,'TB','J');
		    $this->SetFont('helvetica','I',10);
		    date_default_timezone_set("America/Bogota");
			$ano=date('Y', time());
			$mes=date('m', time());
			$dia=date('d', time());
		    if($obj_sou->direccion3!=""){
		    	$this->Cell(0,4,utf8_decode($obj_sou->direccion3).', '.$dia.' de '.$obj_fun->mes_texto($mes).' de '.$ano,0,1,'C');
		    }else{
		    	$this->Cell(0,4,utf8_decode($obj_sou->direccion2).', '.$dia.' de '.$obj_fun->mes_texto($mes).' de '.$ano,0,1,'C');		    	
		    }
		    $this->Ln(10);
		    $y=$this->GetY();
		    $filename='../img/logos_'.$_SESSION['ie'].'/firma_rep.png';
		    if(file_exists($filename)){
		    	$this->Image('../img/logos_'.$_SESSION['ie'].'/firma_rep.png',10,$y-13,60,15);
		    }
		    $filename='../img/logos_'.$_SESSION['ie'].'/firma_sec.png';
		    if(file_exists($filename)){
				$this->Image('../img/logos_'.$_SESSION['ie'].'/firma_sec.png',120,$y-17,60,25);
			}
			$car_rec = "Rector(a)";
			if(isset($_SESSION['car_rec'])){
				if($_SESSION['car_rec']!=''){
					$car_rec=$_SESSION['car_rec'];
				}
			}
			$car_sec = "Secretario(a)";
			if(isset($_SESSION['car_sec'])){
				if($_SESSION['car_sec']!=''){
					$car_sec=$_SESSION['car_sec'];
				}
			}
		    $this->SetFont('helvetica','BI',10);
		    $this->Cell(70,4,$_SESSION['nom_rec'],'T',0,'L');
		    $this->Cell(30,4,'',0,0,'L');
		    $this->Cell(70,4,$_SESSION['nom_sec'],'T',0,'L');
		    $this->Cell(0,4,'',0,1,'L');
		    $this->SetFont('helvetica','I',10);
		    $this->Cell(100,4,$_SESSION['doc_rec'],0,0,'L');
		    $this->Cell(0,4,$_SESSION['doc_sec'],0,1,'L');
		    $this->Cell(100,4,$car_rec,0,0,'L');
		    $this->Cell(0,4,$car_sec,0,1,'L');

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
		if($val>=0){
			$niv=$val;
		}else{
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
	$pdf->consulta="SELECT m05t.cod_are, m04t.cod, m04t.des, m05t.cod, m05t.des, m05t.n".$niv.", m04t.cal_pro FROM (m05t INNER JOIN m04t ON m04t.cod=m05t.cod_are) WHERE (m05t.n".$niv."!='0') GROUP BY m05t.cod_are, m04t.cod, m04t.des, m05t.cod, m05t.des, m05t.n".$niv.", m04t.cal_pro ORDER BY m04t.cod, m05t.cod";
	$obj_bd5->bd_consultar("SELECT m05t.cod_are, m04t.cod, m04t.des, m05t.cod, m05t.des, m05t.n".$niv.", m04t.cal_pro FROM (m05t INNER JOIN m04t ON m04t.cod=m05t.cod_are) WHERE (m05t.n".$niv."!='0') GROUP BY m05t.cod_are, m04t.cod, m04t.des, m05t.cod, m05t.des, m05t.n".$niv.", m04t.cal_pro ORDER BY m04t.cod, m05t.cod");
	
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
				$pdf->mat_des_are[$j1]=uc_latin1(utf8_decode($registro5[2]));
				$pdf->mat_por[$j1]=0;
				$pdf->mat_cal_pro_are[$j1]=$registro5[6];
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
	$pdf->SetMargins(10,10,10);
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable($header,$grado);
	$pdf->Output('I','Certificado_Notas_'.$cod_est.'.pdf');
}
?>