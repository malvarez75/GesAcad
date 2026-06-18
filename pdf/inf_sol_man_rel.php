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
    $this->SetFont('helvetica','B',10);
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
	$var_cp=explode(";",$_REQUEST['cp']);	
	$fec_des=$var_cp[0];
	$fec_has=$var_cp[1];
	$dep=$var_cp[2];
	$car=$var_cp[3];
	$tipo=$var_cp[4];
	$rel_res=$var_cp[5];

	$ano=$_SESSION['ano_lec'];
    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion),0,1,'R');
    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion2),0,1,'R');
    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion3),0,1,'R');
    $this->Cell(20,5,$reg_sgc,0,0,'C');
    if($rel_res=='1'){
	    $this->Cell(0,5,'MANTENIMIENTO / REPARACIÓN POR PERSONAL EXTERNO '.$ano,0,1,'R');
	}else{
	    $this->Cell(0,5,'MANTENIMIENTO / REPARACIÓN POR PERSONAL INTERNO '.$ano,0,1,'R');		
	}
    //Salto de línea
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

function encabezado_hoja(){
	$var_cp=explode(";",$_REQUEST['cp']);

	$fec_des=$var_cp[0];
	$fec_has=$var_cp[1];
	$dep=$var_cp[2];
	$car=$var_cp[3];
	$tipo=$var_cp[4];
	$rel_res=$var_cp[5];

	$this->SetFillColor(234,234,234);	
	$this->SetFont('helvetica','B',10);
	$this->Cell(20,5,'DESDE',1,0,'L',true);	
	$this->Cell(20,5,$fec_des,1,0,'L');	
	$this->Cell(20,5,'HASTA',1,0,'L',true);	
	$this->Cell(20,5,$fec_has,1,0,'L');
	if($dep!=""){
		$this->Cell(30,5,'DEPENDENCIA',1,0,'L',true);	
		$this->Cell(45,5,utf8_decode($dep),1,0,'L');
	}
	if($car!=""){
		$this->Cell(20,5,'CARGO',1,0,'L',true);	
		$this->Cell(45,5,$car,1,0,'L');
	}
	if($tipo!=""){
		$this->Cell(20,5,'TIPO',1,0,'L',true);	
		$this->Cell(45,5,$tipo,1,0,'L');
	}
	$this->Ln();
}


function encabezado_hoja2(){
	$var_cp=explode(";",$_REQUEST['cp']);

	$fec_des=$var_cp[0];
	$fec_has=$var_cp[1];
	$dep=$var_cp[2];
	$car=$var_cp[3];
	$tipo=$var_cp[4];
	$rel_res=$var_cp[5];

	$this->SetFillColor(234,234,234);	
	$this->SetFont('helvetica','B',10);
	$this->Cell(20,5,'FECHA',1,0,'L',true);	
	$this->Cell(30,5,'DEPENDENCIA',1,0,'L',true);
	if($rel_res=="1"){
		$this->Cell(80,5,'SOLICITUD',1,0,'L',true);
	}else{
		$this->Cell(90,5,'SOLICITUD',1,0,'L',true);
	}
	$this->Cell(50,5,'RESPONSABLE',1,0,'L',true);	
	if($rel_res=="1"){
		$this->Cell(80,5,'DESCRIPCIÓN REALIZADA',1,0,'L',true);
		$this->Cell(25,5,'COSTO $',1,1,'L',true);
	}else{
		$this->Cell(95,5,'DESCRIPCIÓN REALIZADA',1,1,'L',true);	
	}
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

	$fec_des=$var_cp[0];
	$fec_has=$var_cp[1];
	$dep=$var_cp[2];
	$car=$var_cp[3];
	$tipo=$var_cp[4];
	$rel_res=$var_cp[5];
	
	$this->encabezado_hoja();
	$this->encabezado_hoja2();
	$this->SetFont('helvetica','',10);

	$obj_bd = new data ();
	$obj_bd2 = new data ();

	$dep="%".$dep."%";
	$car="%".$car."%";
	$tipo="%".$tipo."%";
	$sql="SELECT * from v40t where (fec_rea>='$fec_des') and (fec_rea<='$fec_has') and (est='1') and (rea='1') and (dep like '$dep')  and (car like '$car')  and (pro_sol like '$tipo') and (rel_res='$rel_res') order by nom_res, fec_rea, id";
	
	$obj_bd->bd_consultar($sql);
	
	if ($obj_bd->numregistros>0)
	{
		$i=1;
		$tot_cos=0;
		$tot_cos_gen=0;
		$aux_nom="";
		while ($i<=($obj_bd->numregistros))
		{
			$registro = $obj_bd->bd_extraer();
			$fec_sol=date('d-m-Y', strtotime($registro['fec_rea']));
			$nom_res=utf8_decode($registro['nom_res']);	
			$dep=utf8_decode($registro['dep']);
			$des=utf8_decode($registro['des']);
			$des_rea=utf8_decode($registro['des_rea']);
			$cos=utf8_decode($registro['cos']);
			
			if(($i>1)&&($aux_nom!=$nom_res)){
				if($rel_res=="1"){
					$this->Cell(260,5,"SUBTOTAL",1,0,'C',true);
					$this->Cell(25,5,(number_format($tot_cos, 0, '.', ',')),1,1,'R',true);
					$tot_cos=0;
				}
				$this->Ln();
				$this->encabezado_hoja2();
				$this->SetFont('helvetica','',10);
				$aux_nom=$nom_res;
			}

			if($rel_res=="1"){
				$tot_cos+=$cos;
				$tot_cos_gen+=$cos;
			}
			$alt1=$this->GetY() + $this->NbLines(50,$des)*5;
			$alt2=$this->GetY() + $this->NbLines(50,$des_rea)*5;

			if(($alt1>190)||($alt2>190)){
				$tam_pag=array(325,216);
				$this->AddPage('L',$tam_pag);
				$this->encabezado_hoja();
				$this->encabezado_hoja2();
				$y=$this->Gety();
			}
			$x=$this->Getx();
			$this->Cell(20,5,$fec_sol,'T',0,'L');
			$this->Cell(30,5,$dep,'T',0,'L');
			$y=$this->Gety();
			if($rel_res=="1"){	
				$x1=$this->Getx()+80;
				$this->MultiCell(80,5,$des,'T','J');
			}else{
				$x1=$this->Getx()+90;
				$this->MultiCell(90,5,$des,'T','J');				
			}
			$y1=$this->Gety();
			$this->Sety($y);
			$this->Setx($x1);
			$this->Cell(50,5,$nom_res,'T',0,'L');
			if($rel_res=="1"){
				$x2=$this->Getx()+80;
				$this->MultiCell(80,5,$des_rea,'T','J');	
				$y2=$this->Gety();
				$this->Sety($y);
				$this->Setx($x2);
				$this->Cell(25,5,(number_format($cos, 0, '.', ',')),'T',1,'R');
			}else{				
				$x2=$this->Getx()+95;
				$this->MultiCell(95,5,$des_rea,'T','J');	
				$y2=$this->Gety();
			}

			$max_y=max($y1, $y2);

			$this->Sety($max_y);	
			$this->Rect($x,$y,20,($max_y-$y));
			$this->Rect($x,$y,50,($max_y-$y));
			if($rel_res=="1"){
				$this->Rect($x,$y,130,($max_y-$y));
				$this->Rect($x,$y,180,($max_y-$y));
				$this->Rect($x,$y,260,($max_y-$y));
				$this->Rect($x,$y,285,($max_y-$y));
			}else{
				$this->Rect($x,$y,140,($max_y-$y));
				$this->Rect($x,$y,190,($max_y-$y));				
				$this->Rect($x,$y,285,($max_y-$y));
			}
			$y=$this->Gety();
			if($y>185)
			{
				$tam_pag=array(325,216);
				$this->AddPage('L',$tam_pag);
				$this->encabezado_hoja();
				$this->encabezado_hoja2();
			}
			$i+=1;
		}
		if($rel_res=="1"){
			$this->Cell(260,5,"SUBTOTAL",1,0,'C',true);
			$this->Cell(25,5,(number_format($tot_cos, 0, '.', ',')),1,1,'R',true);
		}

		$this->Ln();
		if($rel_res=="1"){
			$this->SetFont('helvetica','B',10);
			$this->Cell(260,5,"TOTAL GENERAL",1,0,'C',true);
			$this->Cell(25,5,(number_format($tot_cos_gen, 0, '.', ',')),1,1,'R',true);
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
	$tam_pag=array(325,216);
	$pdf->AddPage('L',$tam_pag);
	$pdf->FancyTable($header,$grado);
	$pdf->Output('I','mantenimiento_realizado.pdf');
}
?>