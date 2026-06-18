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
	var $imp_enc=false;
	var $ape_pro;
	var $nom_pro;
	var $y_asi;

	//Cabecera de página
	function Header()
	{
	    //Logo
	     

	    @session_start();
	    $obj_sou= new sources();
	    $ano=$_SESSION['ano_lec'];
	    $var_cp=explode(";",$_REQUEST['cp']);
		$per=$var_cp[0];

	    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',20,15,25);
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
	    $this->Cell(20,5,$reg_sgc,0,1,'C');
	    //Salto de línea
	    
		$this->SetFont('helvetica','B',10);
		$this->Cell(0,5,'REGISTRO DE VALORACIONES DE INCLUSIÓN POR MAESTRO',0,1,'C');
		$this->Cell(0,5,'PERIODO '.$per.'° DE '.$ano,0,1,'C');	
		$this->Ln();
		if($this->imp_enc==true){
			$this->encabezado();
		}
	}

	function encabezado(){
		if($this->GetY()>=240){
			$this->AddPage('P','Letter');
		}else{
			$this->SetFillColor(215,217,215);
			$this->SetFont('helvetica','B',10);
			$this->Cell(25,5,'MAESTRO',1,0,'L');	
			$this->Cell(80,5,$this->ape_pro." ".$this->nom_pro,1,0,'L');
			$this->Cell(0,5,"P=Total planeado, E=Total Evaluado",1,1,'L');
			$this->Cell(15,5,'GRUPO',1,0,'L',true);	
			$this->Cell(50,5,'ASIGNATURA',1,0,'L',true);
			$this->Cell(0,5,'VALORACIONES',1,1,'C',true);
			$this->y_asi=$this->GetY();
		}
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
	    //Colores, ancho de línea y fuente en negrita
		@session_start();
		$ced=$_SESSION['ced_pro'];
		$jef_dep=$_SESSION['jef_dep'];
		$coo=$_SESSION['coo'];

		$var_cp=explode(";",$_REQUEST['cp']);

		$per=$var_cp[0];
		$gru=$var_cp[1];
		$asi=$var_cp[2];

		$this->SetFont('helvetica','',10);

		$obj_bd = new data ();
		$obj_bd1 = new data ();
		$obj_bd2 = new data ();

		$aux_mae="";

		$obj_bd->bd_consultar("SELECT v01t.ced_pro, m02t.ape_pro, m02t.nom_pro, v01t.gru, cod_asi, m05t.des, m03t.niv FROM (((`v01t` INNER JOIN m02t ON v01t.ced_pro=m02t.ced_pro) INNER JOIN m05t ON v01t.cod_asi=m05t.cod) INNER JOIN m03t ON v01t.gru=m03t.gru) ORDER BY m02t.ape_pro, m02t.nom_pro, CAST(niv AS SIGNED), v01t.gru");
		if ($obj_bd->numregistros>0)
		{
			$i=1;
			while ($i<=($obj_bd->numregistros))
			{
				$registro = $obj_bd->bd_extraer();
				$ced_pro=$registro['ced_pro'];
				$this->ape_pro=utf8_decode($registro['ape_pro']);
				$this->nom_pro=utf8_decode($registro['nom_pro']);
				$gru=$registro['gru'];
				$asi=utf8_decode($registro['cod_asi']);
				$des_asi=utf8_decode($registro['des']);
				$enl_mat='inf_val.php?cp='.$gru.';'.$per.';'.$asi;

				$this->imp_enc=true;
				if($aux_mae!=$ced_pro){
					if($aux_mae!=""){
						$this->Ln(5);
					}
					$this->encabezado();
					$aux_mae=$ced_pro;
				}
					
				$this->SetFont('helvetica','',10);	
				$this->Cell(15,10,$gru,1,0,'L',false,$enl_mat);
				$this->Cell(50,10,$des_asi,1,0,'L',false,$enl_mat);
				$this->y_asi=$this->GetY();
				$x_asi=75;
				
				$can_est=0;
				$obj_bd2->bd_consultar("SELECT count(cod_est) FROM m10t WHERE ((gru='$gru') and (mat='1') and (can=''))");
				if ($obj_bd2->numregistros>0)
				{
					$registro2 = $obj_bd2->bd_extraer();
					$can_est=$registro2[0];
				}
				$tot_por=0;
				$tot_pla=0;
				$this->SetFont('helvetica','',8);
				$obj_bd1->bd_consultar("SELECT id, por from v05t where (gru='$gru') and (per='$per') and (cod_asi='$asi') order by id");
				if ($obj_bd1->numregistros>0)
				{
					$j=1;
					$num_not=0;
					while ($j<=($obj_bd1->numregistros))
					{
						$registro1 = $obj_bd1->bd_extraer();
						$id=$registro1['id'];
						$tot_pla+=$registro1['por'];
						$por=$registro1['por'];

						$can_not=0;
						$obj_bd2->bd_consultar("SELECT count(val_not) FROM v10t_".$per." WHERE ((gru='$gru') and (cod_asi='$asi') and (id_not='$id') and (val_not!='') and (val_not!='0'))");
						if ($obj_bd2->numregistros>0)
						{
							$registro2 = $obj_bd2->bd_extraer();
							$can_not=$registro2[0];
						}
						if($can_not==0){
							$this->SetFillColor(255,170,170);
						}else{
							if($can_est>$can_not){
								$this->SetFillColor(145,200,200);
							}else{
								$this->SetFillColor(255,255,255);
							}
							$tot_por+=$por;
						}
						if($num_not>=13){
							$x_asi=75;
							$this->y_asi+=10;
							if($this->y_asi>245){
								$this->AddPage('P','Letter');
							}
							$num_not=0;
						}
						$this->SetY($this->y_asi);
						$this->SetX($x_asi);					
						$this->Cell(10,5,$por."%",1,1,'C',true);
						$this->SetX($x_asi);
						
						$this->Cell(10,5,$can_not."/".$can_est,1,1,'C',true);
						$x_asi+=10;
						$num_not++;

						$j+=1;
					}
				}else{
					
					$this->SetFillColor(255,170,170);
					
					$this->SetY($this->y_asi);
					$this->SetX($x_asi);
					$this->Cell(10,5,$por."%",1,1,'C',true);
					$this->SetX($x_asi);
					$this->Cell(10,5,"0/".$can_est,1,1,'C',true);
					$x_asi+=15;
				}
				$this->SetFillColor(215,217,215);
				$this->SetFont('helvetica','B',10);
				$this->SetY($this->y_asi);
				$this->SetX($x_asi);					
				$this->Cell(10,5,"P=".$tot_pla."%",1,1,'C',true);
				$this->SetX($x_asi);
				$this->Cell(10,5,"E=".$tot_por."%",1,1,'C',true);
				$x_asi+=10;
				$i+=1;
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
	$pdf->SetMargins(10,20,10);
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable($header,$grado);
	$pdf->Output();
}
?>