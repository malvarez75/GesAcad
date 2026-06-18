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
function Header()
{
    //Logo
    @session_start();
    $obj_sou= new sources();
    $this->Image('../img/logos_'.$_SESSION['ie'].'/escudo.png',20,5,25);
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
	$ano=$_SESSION['ano_lec'];
    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion),0,1,'R');
    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion2),0,1,'R');
    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion3),0,1,'R');
    $this->Cell(0,5,'COORDINACIÓN ACADÉMICA',0,1,'R');
    $this->Cell(20,5,$reg_sgc,0,0,'C');
    $this->Cell(0,5,'PLANEADOR DIARIO DE CLASES '.$ano,0,1,'R');
    $this->Ln(5);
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
function FancyTable($header,$gr)
{
    //Colores, ancho de línea y fuente en negrita
	@session_start();
	$ced=$_SESSION['ced_pro'];
	$jef_dep=$_SESSION['jef_dep'];
	$coo=$_SESSION['coo'];

	$var_cp=explode(";",$_REQUEST['cp']);
	$per=$var_cp[0];
	$cod_are=$var_cp[1];

	$obj_bd1 = new data ();
	$obj_bd1->bd_consultar("SELECT v02t.gru, cod_asi FROM (((v02t INNER JOIN m05t ON v02t.cod_asi=m05t.cod) INNER JOIN m04t ON m05t.cod_are=m04t.cod) INNER JOIN m03t ON v02t.gru=m03t.gru) WHERE (cod_are='$cod_are') GROUP BY v02t.gru, cod_asi ORDER BY CAST(niv AS SIGNED), v02t.gru");
	if ($obj_bd1->numregistros>0)
	{
		$j=1;
		while ($j<=($obj_bd1->numregistros))
		{
			$registro = $obj_bd1->bd_extraer();
			$gru=$registro[0];
			$asi=$registro[1];
			$tam_pag=array(325,216);
			$this->AddPage('L',$tam_pag);

			$obj_bd = new data ();
			$obj_bd->bd_consultar("SELECT * from v01t where (cod_asi='$asi') and (gru='$gru')");
			if ($obj_bd->numregistros>0)
			{
				$registro = $obj_bd->bd_extraer();
				$ced_mae = $registro['ced_pro'];
			}

			$obj_bd = new data ();
			$obj_bd->bd_consultar("SELECT * from m02t where (ced_pro='$ced_mae')");
			if ($obj_bd->numregistros>0)
			{
				$registro = $obj_bd->bd_extraer();
				$nom_pro = utf8_decode($registro['nom_pro']);
				$ape_pro = utf8_decode($registro['ape_pro']);
			}

			$obj_bd = new data ();
			$obj_bd->bd_consultar("SELECT * from m05t where (cod='$asi')");
			if ($obj_bd->numregistros>0)
			{
				$registro = $obj_bd->bd_extraer();
				$cod_are = $registro['cod_are'];
				$nom_asi = utf8_decode($registro['des']);
			}
			
			$obj_bd = new data ();
			$obj_bd->bd_consultar("SELECT * from m04t where (cod='$cod_are')");
			if ($obj_bd->numregistros>0)
			{
				$registro = $obj_bd->bd_extraer();
				$nom_are = utf8_decode($registro['des']);
			}
			
			$this->SetFont('helvetica','B',10);
			$this->Cell(25,5,'AREA',1,0,'L');	
			$this->Cell(115,5,$nom_are,1,0,'L');	
			$this->Cell(25,5,'ASIGNATURA',1,0,'L');	
			$this->Cell(0,5,$nom_asi,1,1,'L');	
			$this->Cell(25,5,'MAESTRO',1,0,'L');	
			$this->Cell(115,5,$nom_pro." ".$ape_pro,1,0,'L');	
			$this->Cell(25,5,'GRUPO',1,0,'L');	
			$this->Cell(70,5,$gru,1,0,'L');	
			$this->Cell(25,5,'PERIODO',1,0,'L');	
			$this->Cell(0,5,$per."°",1,1,'L');
			$this->SetFillColor(234,234,234);	
			$this->Cell(25,5,'FECHA',1,0,'L',true);	
			$this->Cell(55,5,'INDICADOR DE DESEMPEÑO',1,0,'L',true);	
			$this->Cell(60,5,'ACTIVIDAD',1,0,'L',true);
			$this->Cell(60,5,'ADAPTACIONES CURRICULARES',1,0,'L',true);
			$this->Cell(35,5,'RECURSOS',1,0,'L',true);
			$this->Cell(50,5,'ENCUENTRO DE SABERES',1,1,'L',true);
			
			$this->SetFont('helvetica','',10);

			$obj_bd = new data ();
			$obj_bd2 = new data ();
			$obj_bd->bd_consultar("SELECT * from v02t where (gru='$gru') and (per='$per') and (cod_asi='$asi') order by fec");
			if ($obj_bd->numregistros>0)
			{
				$i=1;
				while ($i<=($obj_bd->numregistros))
				{
					$registro = $obj_bd->bd_extraer();
					$fec=$registro['fec'];
					$tem_bas=$registro['tem'];	
					$tem=$registro['tem'];
					$des_tem = "";
					$obj_bd2->bd_consultar("SELECT cod, ind_des from v38t where (cod='$tem')");
					if ($obj_bd2->numregistros>0)
					{
						$registro1 = $obj_bd2->bd_extraer();
						$des_tem = utf8_decode(trim($registro1['ind_des']));
					}

					$act=utf8_decode(trim($registro['act']));
					$ada_cur=utf8_decode(trim($registro['ada_cur']));
					$rec=utf8_decode(trim($registro['rec']));
					$enc_sab=utf8_decode(trim($registro['enc_sab']));
					
					$alt1=$this->GetY() + $this->NbLines(55,$des_tem)*5;
					$alt2=$this->GetY() + $this->NbLines(60,$act)*5;
					$alt3=$this->GetY() + $this->NbLines(60,$ada_cur)*5;
					$alt4=$this->GetY() + $this->NbLines(35,$rec)*5;
					$alt5=$this->GetY() + $this->NbLines(50,$enc_sab)*5;

					if(($alt1>190)||($alt2>190)||($alt3>190)||($alt4>190)||($alt5>190)){
						$tam_pag=array(325,216);
						$this->AddPage('L',$tam_pag);
						$y=$this->Gety();
					}
					$x=$this->Getx();
					$this->Cell(25,5,$fec,'T',0,'L');
					$y=$this->Gety();	
					$x1=$this->Getx()+55;
					$this->MultiCell(55,5,$des_tem,'T','J');
					$y1=$this->Gety();
					$this->Sety($y);
					$this->Setx($x1);
					$x2=$this->Getx()+60;
					$this->MultiCell(60,5,$act,'T','J');	
					$y2=$this->Gety();
					$this->Sety($y);
					$this->Setx($x2);
					$x3=$this->Getx()+60;
					$this->MultiCell(60,5,$ada_cur,'T','J');	
					$y3=$this->Gety();
					$this->Sety($y);
					$this->Setx($x3);
					$x4=$this->Getx()+35;
					$this->MultiCell(35,5,$rec,'T','J');	
					$y4=$this->Gety();
					$this->Sety($y);
					$this->Setx($x4);
					$x5=$this->Getx()+50;
					$this->MultiCell(50,5,$enc_sab,'T','J');	
					$y5=$this->Gety();

					//$mat_y=array($y1, $y2, $y3, $y4, $y5);
					$max_y=max($y1, $y2, $y3, $y4, $y5);

					$obj_bd2->bd_consultar("SELECT * from v06t_".$per." where (gru='$gru') and (cod_asi='$asi') and (tem='$tem_bas')");
					if ($obj_bd2->numregistros>0)
					{
						$this->Image('../img/chulito2.png',$x+20,$y,5,5);
					}
					$this->Sety($max_y);	
					$this->Rect($x,$y,25,($max_y-$y));
					$this->Rect($x,$y,80,($max_y-$y));
					$this->Rect($x,$y,140,($max_y-$y));
					$this->Rect($x,$y,200,($max_y-$y));
					$this->Rect($x,$y,235,($max_y-$y));
					$this->Rect($x,$y,285,($max_y-$y));

					$y=$this->Gety();
					if($y>190)
					{
						$tam_pag=array(325,216);
						$this->AddPage('L',$tam_pag);
					}
					$i+=1;
				}
			}

			if(($jef_dep=="1")||($coo=="1")){
				$obj_bd = new data ();
				$obj_bd->bd_consultar("SELECT * from v03t where (gru='$gru') and (per='$per') and (cod_asi='$asi') order by fec");
				if ($obj_bd->numregistros>0)
				{
					$this->Ln(5);
					$this->SetFont('helvetica','B',10);
					$this->SetFillColor(234,234,234);	
					$this->Cell(25,5,'FECHA',1,0,'L',true);	
					$this->Cell(140,5,'ANOTACIONES DEL COORDINADOR DE ÁREA',1,0,'L',true);	
					$this->Cell(11,5,'VoB',1,1,'L',true);	
					
					$this->SetFont('helvetica','',10);		
					$i=1;
					while ($i<=($obj_bd->numregistros))
					{
						$registro = $obj_bd->bd_extraer();
						$fec=$registro['fec'];
						$ano=utf8_decode($registro['ano']);
						$apo=$registro['apo'];
						
						$x=$this->Getx();
						$this->Cell(25,5,$fec,'T',0,'L');
						$y=$this->Gety();	
						$x1=$this->Getx()+140;
						$this->MultiCell(140,5,$ano,'T','L');
						$y1=$this->Gety();
						$this->Sety($y);
						$this->Setx($x1);
						$x2=$this->Getx()+11;
						if ($apo=="1")
						{
							$this->Image('../img/chulito2.png',$x1,$y,5,5);
						}else{
							$this->Image('../img/mal.png',$x1,$y,5,5);
						}
						$y2=$this->Gety();
						
						if($y1>$y2)
						{
							$this->Sety($y1);	
							$this->Rect($x,$y,25,($y1-$y));
							$this->Rect($x,$y,165,($y1-$y));
							$this->Rect($x,$y,176,($y1-$y));
						}
						else
						{
							$this->Rect($x,$y,25,($y2-$y));
							$this->Rect($x,$y,165,($y2-$y));
							$this->Rect($x,$y,176,($y2-$y));
						}
						$y=$this->Gety();
						if($y>230)
						{
							$this->AddPage('P','Letter');
						}
						$i+=1;
					}
				}

			}

			$j++;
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
	$pdf->SetMargins(20,10,20);
	$pdf->FancyTable($header,$grado);
	$pdf->Output();
}
?>