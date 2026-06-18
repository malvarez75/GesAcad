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
	var $per;
	var $gra;
	//Cabecera de página
	function Header()
	{
	    //Logo
	    $fec=$_REQUEST["f"];
		$niv= explode("-",$this->gra);

	    @session_start();
	    $obj_sou= new sources();
	    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',10,5,0,25);
	    //Arial bold 8
	    $this->SetFont('helvetica','',12);
	    //Movernos a la derecha
	    //Título
	    $reg_sgc="";
	    $obj_bd = new data ();
	    $obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("SELECT * from m27t where (niv='{$niv[0]}')");
		if($obj_bd->numregistros>0){
			$registro = $obj_bd->bd_extraer();
			$val_niv=$registro['val'];
		}
		$obj_bd->bd_consultar("SELECT * from c03t where (ins='{$_SESSION['ie']}') and (nom_arc='".basename( __FILE__ )."') AND (pla='0')");
		if ($obj_bd->numregistros>0)
		{
			$registro=$obj_bd->bd_extraer();
			$reg_sgc=$registro['reg_sgc'];
		}
		
	    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion),0,1,'R');
	    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion2),0,1,'R');
	    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion3),0,1,'R');
	    $this->Cell(0,5,'COORDINACIÓN ACADÉMICA',0,1,'R');
	    $this->Cell(20,5,$reg_sgc,0,1,'C');
	    //Salto de línea
	    $this->Ln(2);
		$this->SetFont('helvetica','B',10);
		$this->Cell(0,5,'CONTROL DE ASISTENCIA Y ANOTADOR DIARIO DE CLASES',0,1,'C');
		
		$ano=$_SESSION['ano_lec'];
		$this->Ln(5);
		
		$dia=date("w",strtotime($fec));
		switch ($dia) {
			case 1:
				if($val_niv<=0){
					$ult_hor=$_SESSION['num_hor_lun_pre'];
				}else{
					if($val_niv<=5){
						$ult_hor=$_SESSION['num_hor_lun_pri'];
					}else{
						$ult_hor=$_SESSION['num_hor_lun'];
					}	
				}
				break;
			case 2:
				if($val_niv<=0){
					$ult_hor=$_SESSION['num_hor_mar_pre'];
				}else{
					if($val_niv<=5){
						$ult_hor=$_SESSION['num_hor_mar_pri'];
					}else{
						$ult_hor=$_SESSION['num_hor_mar'];
					}	
				}
				
				break;
			case 3:
				if($val_niv<=0){
					$ult_hor=$_SESSION['num_hor_mie_pre'];
				}else{
					if($val_niv<=5){
						$ult_hor=$_SESSION['num_hor_mie_pri'];
					}else{
						$ult_hor=$_SESSION['num_hor_mie'];
					}	
				}
				break;
			case 4:
				if($val_niv<=0){
					$ult_hor=$_SESSION['num_hor_jue_pre'];
				}else{
					if($val_niv<=5){
						$ult_hor=$_SESSION['num_hor_jue_pri'];
					}else{
						$ult_hor=$_SESSION['num_hor_jue'];
					}	
				}
				
				break;
			case 5:
				if($val_niv<=0){
					$ult_hor=$_SESSION['num_hor_vie_pre'];
				}else{
					if($val_niv<=5){
						$ult_hor=$_SESSION['num_hor_vie_pri'];
					}else{
						$ult_hor=$_SESSION['num_hor_vie'];
					}	
				}
				
				break;
		}
		$mar_med=105+($ult_hor*5);
		
		$this->SetFillColor(223,223,223);
		$this->Cell(30,5,'Grupo',1,0,'L',true);
		$this->Cell(30,5,$this->gra,1,0,'L',false);
		$this->Cell(30,5,'Año',1,0,'L',true);
		$this->Cell(50,5,$ano,1,0,'L',false);
		$this->Cell(30,5,'Periodo',1,0,'L',true);
		$this->Cell(30,5,$this->per."°",1,0,'L',false);
		$this->Cell(30,5,'Fecha',1,0,'L',true);
		$this->Cell(0,5,$fec,1,1,'L',false);
		$this->Cell($mar_med,5,'ASISTENCIA',1,0,'C',true);
		$this->Cell(0,5,'ACADÉMICO',1,1,'C',true);
		$this->Cell(20,5,'Código',1,0,'C',true);
		$this->Cell(80,5,'Nombre',1,0,'C',true);
		$this->Cell(5,5,'R',1,0,'C',true);

		for($i=1;$i<=$ult_hor;$i++)
		{
			$this->Cell(5,5,$i.'°',1,0,'C',true);
		}
		$this->Cell(50,5,'Asignatura',1,0,'C',true);
		$this->Cell(50,5,'Indicador de Desempeño',1,0,'C',true);
		$this->Cell(0,5,'Actividad',1,1,'C',true);
	}

	//Pie de página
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
	function NbLines($w,$txt)
	{
	    //Computes the number of lines a MultiCell of width w will take
	    $cw=&$this->CurrentFont['cw'];
	    if($w==0)
	        $w=$this->w-$this->rMargin-$this->x;
	    $wmax=($w-2*$this->cMargin)*1000/$this->FontSize;
	    $s=str_replace("\r",'',$txt);
	    $nb=strlen($s);
	    if($nb>0 and $s[$nb-1]=="\n")
	        $nb--;
	    $sep=-1;
	    $i=0;
	    $j=0;
	    $l=0;
	    $nl=1;
	    while($i<$nb)
	    {
	        $c=$s[$i];
	        if($c=="\n")
	        {
	            $i++;
	            $sep=-1;
	            $j=$i;
	            $l=0;
	            $nl++;
	            continue;
	        }
	        if($c==' ')
	            $sep=$i;
	        $l+=$cw[$c];
	        if($l>$wmax)
	        {
	            if($sep==-1)
	            {
	                if($i==$j)
	                    $i++;
	            }
	            else
	                $i=$sep+1;
	            $sep=-1;
	            $j=$i;
	            $l=0;
	            $nl++;
	        }
	        else
	            $i++;
	    }
	    return $nl;
	}

	//Tabla coloreada
	function FancyTable()
	{
	    //Colores, ancho de línea y fuente en negrita
		
		@session_start();
		$ced_mae=$_SESSION['ced_pro'];
		$g=$_REQUEST["g"];
		$fec=$_REQUEST["f"];
		
		$obj_bd = new data ();
		$obj_bd1 = new data ();
		$obj_bd2 = new data ();
		$obj_bd3 = new data ();
		
		$obj_bd_gen = new data ();
	    $obj_bd_gen->bd_base_gen();

	    $obj_bd1->bd_consultar("SELECT * from m03t where (gru like '$g') order by niv, gru","no");
		if ($obj_bd1->numregistros>0)
		{
			$j_gru=1;
			while ($j_gru<=($obj_bd1->numregistros))
			{
				$r_gru = $obj_bd1->bd_extraer();
				$this->gra=$r_gru['gru'];

				$niv= explode("-",$this->gra);
				$obj_bd_gen->bd_consultar("SELECT * from m27t where (niv='{$niv[0]}')","no");
				if($obj_bd_gen->numregistros>0){
					$registro = $obj_bd_gen->bd_extraer();
					$val_niv=$registro['val'];
				}
				
				$dia=date("w",strtotime($fec));
				switch ($dia) {
					case 1:
						if($val_niv<=0){
							$ult_hor=$_SESSION['num_hor_lun_pre'];
						}else{
							if($val_niv<=5){
								$ult_hor=$_SESSION['num_hor_lun_pri'];
							}else{
								$ult_hor=$_SESSION['num_hor_lun'];
							}	
						}
						break;
					case 2:
						if($val_niv<=0){
							$ult_hor=$_SESSION['num_hor_mar_pre'];
						}else{
							if($val_niv<=5){
								$ult_hor=$_SESSION['num_hor_mar_pri'];
							}else{
								$ult_hor=$_SESSION['num_hor_mar'];
							}	
						}
						
						break;
					case 3:
						if($val_niv<=0){
							$ult_hor=$_SESSION['num_hor_mie_pre'];
						}else{
							if($val_niv<=5){
								$ult_hor=$_SESSION['num_hor_mie_pri'];
							}else{
								$ult_hor=$_SESSION['num_hor_mie'];
							}	
						}
						break;
					case 4:
						if($val_niv<=0){
							$ult_hor=$_SESSION['num_hor_jue_pre'];
						}else{
							if($val_niv<=5){
								$ult_hor=$_SESSION['num_hor_jue_pri'];
							}else{
								$ult_hor=$_SESSION['num_hor_jue'];
							}	
						}
						
						break;
					case 5:
						if($val_niv<=0){
							$ult_hor=$_SESSION['num_hor_vie_pre'];
						}else{
							if($val_niv<=5){
								$ult_hor=$_SESSION['num_hor_vie_pri'];
							}else{
								$ult_hor=$_SESSION['num_hor_vie'];
							}	
						}
						
						break;
				}
				$this->AddPage('L','Legal');
				$mar_med=105+($ult_hor*5);
				
				$this->SetFont('helvetica','',10);
				
				$y=$this->Gety();
				$x=$this->Getx();
				
				$obj_bd->bd_consultar("SELECT * from m10t where (gru='$this->gra') order by ape_est","no");
				if ($obj_bd->numregistros>0)
				{
					$j=1;
					$com=0;
					while ($j<=($obj_bd->numregistros))
					{
						
						$registro = $obj_bd->bd_extraer();
						$cod_est=$registro['cod_est'];	
						$ape_est=utf8_decode($registro['ape_est']);
						$nom_est=utf8_decode($registro['nom_est']);
						$obj_bd2->bd_consultar("SELECT * from v07t_".$this->per." where (cod_est='$cod_est') and (fec='$fec') order by hor","no");
						if ($obj_bd2->numregistros>0)
						{			
							
							$this->Cell(20,4,$cod_est,1,0,'L');
							$this->Cell(80,4,$ape_est." ".$nom_est,1,0,'L');
							
							for($i=0;$i<=$ult_hor;$i++)
							{
								$obj_bd3->bd_consultar("SELECT * from v07t_".$this->per." where (cod_est='$cod_est') and (fec='$fec') and (hor='$i') order by hor","no");
								if ($obj_bd3->numregistros>0)
								{
									$this->Cell(5,4,'X',1,0,'C');
									$com=1;
								}
								else
								{
									$this->Cell(5,4,' ',1,0,'C');
								}
							}
							$this->Ln();
						}
						$j+=1;
					}
					if($com==0)
					{
						$this->Cell($mar_med,5,'COMPLETOS',1,0,'C');
					}
					
				}
				$this->Sety($y);
				$ult_asi="";
				for($i=1;$i<=$ult_hor;$i++)
				{
					$hora=$i.'° - ';
					$nom_asi='';
					$tem='Sin Registrar';
					$act='Sin Registrar';

					$obj_bd2->bd_consultar("SELECT * from v06t_".$this->per." where (gru='$this->gra') and (fec='$fec') and (hor='$i')","no");
					if ($obj_bd2->numregistros>0)
					{
						$k=1;
						$tem="";
						$act="";
						$ult_tem="";
						$ult_act="";
						while ($k<=$obj_bd2->numregistros)
						{
							$registro2 = $obj_bd2->bd_extraer();
							$cod_asi=$registro2['cod_asi'];	
							$ind_des=$registro2['tem'];
							$obj_bd3->bd_consultar("SELECT * from v38t where (cod='$ind_des')","no");
							if ($obj_bd3->numregistros>0){
								$registro3 = $obj_bd3->bd_extraer();
								if(utf8_decode($registro3['ind_des'])!=$ult_tem){
									$tem.=utf8_decode($registro3['ind_des'])."\n";
									$ult_tem=utf8_decode($registro3['ind_des']);
								}
							}else{
								if(utf8_decode($registro2['tem'])!=$ult_tem){
									$tem.=utf8_decode($registro2['tem'])."\n";					
									$ult_tem=utf8_decode($registro2['tem']);
								}
							}
							
							if(utf8_decode($registro2['act'])!=$ult_act){
								$act.=utf8_decode($registro2['act'])."\n";
								$ult_act=utf8_decode($registro2['act']);
							}
							
							$obj_bd3->bd_consultar("SELECT * from m05t where (cod='$cod_asi')","no");
							if ($obj_bd3->numregistros>0)
							{
								$registro3 = $obj_bd3->bd_extraer();
								$nom_asi.=utf8_decode($registro3['des'])."-";
							}
							
							$k+=1;
						}
					}
					
					$continua=1;
					$obj_bd2 = new data ();
					while ($continua==1){
						$i++;
						
						$obj_bd2->bd_consultar("SELECT * from v06t_".$this->per." where (gru='$this->gra') and (fec='$fec') and (hor='$i')","no");
						if ($obj_bd2->numregistros>0)
						{
							$k=1;
							$nom_asi2='';
							while ($k<=$obj_bd2->numregistros)
							{
								$registro2 = $obj_bd2->bd_extraer();
								$cod_asi2=$registro2['cod_asi'];	
								
								$obj_bd3->bd_consultar("SELECT * from m05t where (cod='$cod_asi2')");
								if ($obj_bd3->numregistros>0)
								{
									$registro3 = $obj_bd3->bd_extraer();
									$nom_asi2.=utf8_decode($registro3['des'])."-";
								}
								$k+=1;
							}
							if($nom_asi==$nom_asi2){
								$hora.=$i."° - ";
							}else{
								$i--;
								$continua=0;
							}
						}else{
							$i--;
							$continua=0;
						}
					}		
					if($nom_asi!=$ult_asi){
						$alt1=$this->GetY() + $this->NbLines(50,$tem)*4;
						$alt2=$this->GetY() + $this->NbLines($this->GetPageWidth()-$x-20-100,$act)*4;

						if(($alt1>194)||($alt2>194)){
							$this->AddPage('L','Legal');
							$y=$this->Gety();
						}
						$x=20+$mar_med;
						$this->Setx($x);
						$this->MultiCell(50,4,$hora.$nom_asi,0,'J');
						$y1=$this->Gety();
						$x1=$x+50;
						$this->Sety($y);
						$this->Setx($x1);
						$this->MultiCell(50,4,$tem,0,'J');
						$y2=$this->Gety();
						$x2=$x1+50;
						$this->Sety($y);
						$this->Setx($x2);
						$this->MultiCell($this->GetPageWidth()-$x-20-100,4,$act,0,'J');	
						$y3=$this->Gety();
						
						if($y1>$y2)
						{
							if($y1>$y3)
							{
								$this->Sety($y1);	
								$this->Rect($x,$y,50,($y1-$y));
								$this->Rect($x,$y,100,($y1-$y));
								$this->Rect($x,$y,$this->GetPageWidth()-$x-20,($y1-$y));
							}
							else
							{
								$this->Sety($y3);	
								$this->Rect($x,$y,50,($y3-$y));
								$this->Rect($x,$y,100,($y3-$y));
								$this->Rect($x,$y,$this->GetPageWidth()-$x-20,($y3-$y));
							}
						}
						else
						{
							if($y2>$y3)
							{
								$this->Sety($y2);
								$this->Rect($x,$y,50,($y2-$y));
								$this->Rect($x,$y,100,($y2-$y));
								$this->Rect($x,$y,$this->GetPageWidth()-$x-20,($y2-$y));
							}
							else
							{
								$this->Sety($y3);	
								$this->Rect($x,$y,50,($y3-$y));
								$this->Rect($x,$y,100,($y3-$y));
								$this->Rect($x,$y,$this->GetPageWidth()-$x-20,($y3-$y));
							}
						}
						$y=$this->Gety();
						if($y>230)
						{
							$this->AddPage('L','Legal');
						}
						$ult_asi=$nom_asi;
					}
				}
				
				$j_gru++;
			}
		}
		$obj_bd->bd_desconectar();
		$obj_bd1->bd_desconectar();
		$obj_bd2->bd_desconectar();
		$obj_bd3->bd_desconectar();
		$obj_bd_gen->bd_desconectar();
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
	$obj_fun = new functions ();
	$fec=$_REQUEST["f"];
	$obj_bd = new data ();
	$obj_bd->bd_consultar("Select * from m01t");
	if($obj_bd->numregistros!=0)
	{
		$registro = $obj_bd->bd_extraer();
		$fin_1=date("Y-m-d",strtotime($obj_fun->decrypt($registro["fin_1"])));
		$fin_2=date("Y-m-d",strtotime($obj_fun->decrypt($registro["fin_2"])));
		$fin_3=date("Y-m-d",strtotime($obj_fun->decrypt($registro["fin_3"])));
		$fin_4=date("Y-m-d",strtotime($obj_fun->decrypt($registro["fin_4"])));
		
		if($fec<=$fin_1){
			$pdf->per=1;
		}else{
			if($fec<=$fin_2){
				$pdf->per=2;
			}else{
				if($fec<=$fin_3){
					$pdf->per=3;
				}else{
					$pdf->per=4;
				}
			}
		}
	}
	//Títulos de las columnas
	//Carga de datos
	$pdf->AliasNbPages();
	$pdf->SetMargins(20,10,20);
	$pdf->FancyTable();
	$pdf->Output();
}
?>