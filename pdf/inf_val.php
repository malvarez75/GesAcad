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
	var $mat_por_not;
	var $anc_nom;

	function Header()
	{
	    //Logo
	    @session_start();
	    $obj_sou= new sources();
	    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',30,15,25,round($obj_sou->logo_height/$obj_sou->logo_width*25));
	    //Arial bold 8
	   
	    //Movernos a la derecha
		date_default_timezone_set("America/Bogota");
		$hor=date('h:i', time());
		$fec=date('Y-m-d', time());	    

		$var_cp=explode(";",$_REQUEST['cp']);

		$gru=$var_cp[0];
		$per=$var_cp[1];
		$asi=$var_cp[2];		

		
		$ano=$_SESSION['ano_lec'];

	    //Título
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
	    $this->Ln(5);
		$this->Cell(0,5,'INFORME DE VALORACIONES PARCIALES '.$ano,0,1,'C');
		$this->Ln(5);
		$this->SetFont('helvetica','',8);
		$this->Cell(0,4,'Fecha de impresión: '.$fec." hora: ".$hor,0,1,'R');
		$this->Ln(5);
		$this->SetFont('helvetica','B',10);
		$this->SetFillColor(240,240,240);

		$obj_bd1 = new data ();
		$obj_bd1->bd_consultar("SELECT id, por, des, fec_act FROM v05t WHERE (gru='$gru') and (per='$per') and (cod_asi='$asi') order by id");
		if ($obj_bd1->numregistros > 0){
			$j=0;
			$this->Cell(0,4,'NOTAS',1,1,'C',true);
			$this->SetFont('helvetica','',10);
			while ($j<$obj_bd1->numregistros){
				$registro1 = $obj_bd1->bd_extraer();		  
				$id_not=$registro1["id"];
				$por=$registro1["por"];
				$des=utf8_decode($registro1["des"]);
				$fec_act=$registro1["fec_act"];
				
				$this->mat_id_not[$j]=$id_not;
				$this->Cell(10,4,'N'.($j+1),1,0,'C',true);
				if($_SESSION['not_por']==""){
					$this->Cell(10,4,$por."%",1,0,'R',false);
					$this->mat_por_not[$j]=$por;
					$this->Cell(155,4,$des,1,0,'L',false);
				}else{
					$this->Cell(165,4,$des,1,0,'L',false);
				}
				$this->Cell(21,4,$fec_act,1,1,'C',true);
				
				$j++;
			}
			$this->Ln(4);
		}

		$this->anc_nom=(171-($j+1)*7)/2;

		$obj_bd = new data ();
		$obj_bd->bd_consultar("SELECT * from m05t where (cod='$asi')");
		if ($obj_bd->numregistros>0)
		{
			$registro = $obj_bd->bd_extraer();
			$cod_are = $registro['cod_are'];
			$nom_asi = utf8_decode($registro['des']);
		}

		$this->SetFont('helvetica','B',10);
		$this->Cell(30,4,'ASIGNATURA',1,0,'C',true);
		$this->Cell(100,4,$nom_asi,1,0,'C',true);
		$this->Cell(20,4,'GRADO',1,0,'C',true);
		$this->Cell(20,4,$gru,1,0,'C',true);
		$this->Cell(20,4,'Período',1,0,'C',true);
		$this->Cell(0,4,$per,'1',1,'C',true);
		$this->Cell(10,4,'N°',1,0,'C',true);
		$this->Cell(15,4,'CÓD',1,0,'C',true);
		$this->Cell($this->anc_nom,4,'APELLIDOS',1,0,'C',true);
		$this->Cell($this->anc_nom,4,'NOMBRES',1,0,'C',true);
		for($i=1;$i<=count($this->mat_id_not);$i++){
			$this->Cell(7,4,'N'.$i,1,0,'C',true);
		}
		$this->Cell(7,4,'Acu',1,0,'C',true);
		$this->Ln(4);

		$this->SetFont('helvetica','',10);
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
    	$this->Cell(0,10,$obj_sou->dominio,0,0,'C');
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
		$obj_fun= new functions();
		$obj_sou= new sources();

		$var_cp=explode(";",$_REQUEST['cp']);

		$gru=$var_cp[0];
		$per=$var_cp[1];
		$asi=$var_cp[2];

		$per_act=$obj_sou->buscar_periodo();

		$obj_bd = new data();
		$obj_bd1 = new data();
		$obj_bd2 = new data();
		if($per==$per_act){
			$consulta="Select cod_est, ape_est, nom_est from m10t where (gru='$gru') and (can='') and (mat='1') order by ape_est, nom_est";
			$obj_bd->bd_consultar($consulta);
		}else{
			$listado=array();
			$consulta="Select cod_est from v10t_".$per." where (gru='$gru')  group by cod_est";
			$obj_bd->bd_consultar($consulta);
			//$texto="Registros ".$obj_bd->numregistros."<br>";
			if ($obj_bd->numregistros > 0)
			{
				$i=1;
				while ($i<=$obj_bd->numregistros){
					$registro = $obj_bd->bd_extraer();
					$cod_est=($registro['cod_est']);
					//$texto.="Código ".$cod_est."<br>";
					$obj_bd1->bd_consultar("Select cod_est, ape_est, nom_est from m10t where cod_est='$cod_est' LIMIT 1");
					if ($obj_bd1->numregistros > 0)
					{
						$registro1 = $obj_bd1->bd_extraer();
						$listado[]=$registro1;
						//$texto.="Datos ".$registro1[0].", ".$registro1[1].", ".$registro1[2]."<br>";
					}	
					$i++;
				}
				$obj_bd->numregistros=count($listado);
				if(count($listado)>0)
	            {
	               	foreach ($listado as $key => $fila) 
	               	{
	                  $vector1[$key]  = $obj_fun->quitar_tildes($fila[1]); // columna de primera ordenacion
	                  $vector2[$key]  = $obj_fun->quitar_tildes($fila[2]); // columna de segunda ordenación
	               	}
                  	array_multisort($vector1, SORT_ASC,$vector2, SORT_ASC, $listado);
	            }
			}
		}
		if ($obj_bd->numregistros>0)
		{
			$this->SetFillColor(176,238,184);
			$i=1;
			$fondo=false;
			while ($i<=($obj_bd->numregistros))
			{
				if($per==$per_act){
					$registro=$obj_bd->bd_extraer();
				}else{
					$registro=$listado[$i-1];
				}
				$cod_est=$registro['cod_est'];
				$ape_est=utf8_decode($registro['ape_est']);	
				$nom_est=utf8_decode($registro['nom_est']);

				$consulta2="SELECT * FROM v05t WHERE (cod_est='$cod_est') and (cod_asi='$asi') and (per='$per') LIMIT 1";
				$obj_bd2->bd_consultar($consulta2,"false");
				if ($obj_bd2->numregistros == 0){
					$this->Cell(10,4,$i,'LR',0,'C',$fondo);
					$this->Cell(15,4,$cod_est,'LR',0,'C',$fondo);
					$this->Cell($this->anc_nom,4,$ape_est,'LR',0,'L',$fondo);
					$this->Cell($this->anc_nom,4,$nom_est,'LR',0,'L',$fondo);
					$acu=0;
					$can_not=0;
					for($k=0;$k<count($this->mat_id_not);$k++){
						$obj_bd2 = new data ();
						$obj_bd2->bd_consultar("SELECT val_not FROM v10t_".$per." WHERE (id_not='{$this->mat_id_not[$k]}') and (cod_est='$cod_est')");
						if ($obj_bd2->numregistros > 0){
							$registro2=$obj_bd2->bd_extraer();
							$val_not=$registro2["val_not"];
							if($_SESSION['not_por']==""){
								$acu+=($val_not*$this->mat_por_not[$k]/100);
							}else{
								$acu+=$val_not;
								$can_not++;
							}
						}else{
							$val_not="";
						}
						$this->Cell(7,4,$val_not,'LR',0,'R',$fondo);					
					}
					if($_SESSION['not_por']=="1"){
						$prom=(($can_not!=0)? $acu/$can_not : 0);
						$acu=$prom;
					}
					$acu=$obj_fun->redondear($acu,1);
					$this->SetFillColor(240,240,240);
					$this->SetFont('helvetica','B',10);
					$this->Cell(7,4,$acu,'LR',0,'R',true);
					$this->SetFont('helvetica','',10);
					$this->SetFillColor(176,238,184);
					$this->Ln(4);
					$fondo=!$fondo;
				}
				$i+=1;
			}
			$this->Cell(0,4,"  ",'T',1,'R',false);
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
	$pdf->SetMargins(10,20,10);
	$pdf->AddPage('P','Letter');
	$pdf->FancyTable();
	$pdf->Output();
}
?>