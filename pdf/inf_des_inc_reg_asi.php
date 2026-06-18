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
	var $dependencia;
	var $profesional;
	//Cabecera de página
	function Header()
	{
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
		$this->Cell(0,5,'REGISTRO DE INCLUSIÓN '.$ano,'BR',1,'R');
		$this->Ln(5);
		$this->SetFillColor(234,234,234);	
		$this->SetFont('helvetica','B',10);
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
	    $obj_fun = new functions();

		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());
		@session_start();
		$ano=$_SESSION['ano_lec'];
		$tip=$_SESSION['tip'];
		$ced_pro=$_SESSION['ced_pro'];
		
		$var_cp=explode(";",$_REQUEST['cp']);
		$per=$var_cp[0];

		$obj_bd = new data ();
		$obj_bd1 = new data ();
		$obj_bd2 = new data ();

		$listado=array();
		if($tip==2){
			$sql = "Select gru from m03t ORDER BY niv,gru";
		}else{
			$sql = "Select gru from v01t where ced_pro='$ced_pro' GROUP BY gru ORDER BY gru";
		}
		$obj_bd->bd_consultar($sql);		
		if ($obj_bd->numregistros > 0)
		{
			$i=1;
			while ($i<=$obj_bd->numregistros)
			{
				$registro = $obj_bd->bd_extraer();		  
				$gru=$registro["gru"];
				
				$sql = "Select cod_est, ape_est, nom_est from m10t where gru='$gru' ORDER BY ape_est, cod_est";

				$obj_bd1->bd_consultar($sql);		
				if ($obj_bd1->numregistros > 0)
				{
					$j=1;
					while ($j<=$obj_bd1->numregistros)
					{
						$registro1 = $obj_bd1->bd_extraer();		  
						$cod_est=$registro1["cod_est"];

						$ape_est=$registro1["ape_est"];
						$nom_est=$registro1["nom_est"];

						$sql = "Select id, tip, fec_ing, req from v54t where cod_est='$cod_est' ORDER BY tip";
						$obj_bd2->bd_consultar($sql);		
						if ($obj_bd2->numregistros > 0)
						{
							$registro2 = $obj_bd2->bd_extraer();
							$id=$registro2["id"];
							$tip_piar=$registro2["tip"];
							$fec_ing=$registro2["fec_ing"];
							$req=$registro2["req"];
							$estudiante=array($id,$gru,$cod_est,$ape_est,$nom_est,$tip_piar,$fec_ing,$req);

							array_push($listado,$estudiante);
						}
						$j++;
					}
				}

				$i++;
			}
		}
		$obj_bd->numregistros=count($listado);
		if ($obj_bd->numregistros>0)
		{
			$i=0;
			$tot_ate=0;
			$tot_sin_reg=0;
			while ($i<($obj_bd->numregistros))
			{
				$registro=$listado[$i];
				$gru=$registro[1];
				$cod_est=$registro[2];
				$nom_est=utf8_decode($registro[3])." ".utf8_decode($registro[4]);
				$tip_piar=$registro[5];
				$fec_ing=$registro[6];
				$req=$registro[7];

				$tip_req = ($req=='AM') ? "ADECUACIÓN METODOLÓGICA":"AJUSTE RAZONABLE";

				$this->SetFillColor(158,158,158);
				$this->SetFont('helvetica','B',10);

				$this->Rect($this->Getx()+151,$this->Gety(),25,30);
				if(file_exists('../img/fotos_'.$_SESSION['ie'].'/'.$cod_est.'.JPG')){
					$this->Image('../img/fotos_'.$_SESSION['ie'].'/'.$cod_est.'.JPG',$this->Getx()+151,$this->Gety(),25,30);
				}else{
					$this->Image('../img/sin_foto.jpg',$this->Getx()+151,$this->Gety(),25,30);
				}
				$this->SetFont('helvetica','B',10);				
				$this->Cell(20,10,'GRUPO',1,0,'C',true);	
				$this->Cell(20,10,'CODIGO',1,0,'C',true);
				$this->Cell(111,10,'ESTUDIANTE',1,1,'C',true);
				$this->SetFont('helvetica','',10);
				$x=$this->Getx();	
				
				$this->Setx($x);	

				$this->Cell(20,5,$gru,1,0,'C');	
				$this->Cell(20,5,$cod_est,1,0,'C');
				$this->Cell(111,5,$nom_est,1,1,'L');

				$this->SetFont('helvetica','B',10);
				$this->SetFillColor(234,234,234);
				$this->Cell(106,5,'TIPO','LTR',0,'C',true);
				$this->Cell(45,5,'FECHA INGRESO','LTR',1,'C',true);

				$this->SetFont('helvetica','B',10);
				$this->Cell(106,5,'DE INCLUSIÓN','LBR',0,'C',true);	
				$this->Cell(45,5,'A INCLUSIÓN','LBR',1,'C',true);	
				
				$this->SetFont('helvetica','',10);				
				$this->Cell(106,5,$tip_piar." - ".$tip_req,1,0,'C');
				$this->Cell(45,5,$fec_ing,1,1,'C');	
				$this->SetFont('helvetica','B',10);
				
				$sql = "Select * from v55t where per='$per' and cod_est='$cod_est' ORDER BY cod_asi";

				$obj_bd1->bd_consultar($sql);		
				if ($obj_bd1->numregistros > 0)
				{
					$j=1;
					while ($j<=$obj_bd1->numregistros)
					{
						$registro1 = $obj_bd1->bd_extraer();
						$cod_asi=$registro1['cod_asi'];
						$req_aju=$registro1['req_aju'];
						$nom_arc=$registro1['nom_arc'];

						$sql = "Select des from m05t where cod='$cod_asi'";
						$obj_bd2->bd_consultar($sql);		
						if ($obj_bd2->numregistros > 0)
						{
							$registro2 = $obj_bd2->bd_extraer();
							$des_asi=utf8_decode($registro2['des']);
						}

						$this->Cell(60,5,'Asignatura',1,0,'L',true);
						$this->Cell(116,5,$des_asi,1,1,'C',true);

						if($tip_piar!='PIAR'){
							$this->Cell(60,5,'Estrategia',1,0,'L',false);
							$eva = utf8_decode($registro1['est']);
							
							$alt1=$this->GetY() + $this->NbLines(60,$des_asi)*5;
							$alt2=$this->GetY() + $this->NbLines(116,$eva)*5;

							if(($alt1>($this->GetPageHeight()-20))||($alt2>($this->GetPageHeight()-20))){
								$this->AddPage('P','Letter');
								$y=$this->Gety();
							}

							goto seguir;

						}else{
							if($req_aju==''){
								$eva = utf8_decode($registro1['jus']);	
							}else{
								$eva = utf8_decode($registro1['eva_aju']);
							}
						}
						$alt1=$this->GetY() + $this->NbLines(60,$des_asi)*5;
						$alt2=$this->GetY() + $this->NbLines(116,$eva)*5;

						if(($alt1>($this->GetPageHeight()-20))||($alt2>($this->GetPageHeight()-20))){
							$this->AddPage('P','Letter');
							$y=$this->Gety();
						}

										
						$this->SetFont('helvetica','',10);
						$x=$this->Getx();
						$y=$this->Gety();	
						$x1=$this->Getx()+60;
						$this->MultiCell(60,5,$des_asi,0,'J');
						$y1=$this->Gety();

						$this->Sety($y);
						$this->Setx($x1);
						$x2=$this->Getx()+116;
						$this->MultiCell(116,5,$eva,0,'J');	
						$y2=$this->Gety();						
						
						if($y1>$y2)
						{
							$this->Sety($y1);
							$this->Rect($x,$y,60,($y1-$y));
							$this->Rect($x,$y,176,($y1-$y));							
						}
						else
						{
							$this->Sety($y2);
							$this->Rect($x,$y,60,($y2-$y));
							$this->Rect($x,$y,176,($y2-$y));
						}
						if($nom_arc!=''){
							$carpeta = "../uploads/estudiantes/".$cod_est."/inclusion/".$ano."/".$cod_asi."/";
							$archivo = $nom_arc;
							$enlace=$carpeta.$archivo;
							$this->Cell(20,5,'Evidencia:',1,0,'C',true);	
							$this->Cell(0,5,$nom_arc,1,1,'C',false,$enlace);
						}
						$j++;
					}
				}
				
				$y=$this->Gety();
				$i+=1;
				if($i<($obj_bd->numregistros)){
					$this->AddPage('P','Letter');
				}
			}
		}	
	}
}
//Creación del objeto de la clase heredada
@session_start();
$ced=$_SESSION['ced_pro'];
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
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable();
	$pdf->Output();
}
?>