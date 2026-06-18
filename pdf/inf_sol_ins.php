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
	$ano=$_SESSION['ano_lec'];
    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion),0,1,'R');
    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion2),0,1,'R');
    $this->Cell(0,5,utf8_decode($obj_sou->nombre_organizacion3),0,1,'R');
    $this->Cell(20,5,$reg_sgc,0,0,'C');
    $this->Cell(0,5,'SOLICITUDES DE INSUMOS / SUMINISTROS '.$ano,0,1,'R');
    //Salto de línea
    $this->Ln(5);

    $var_cp=explode(";",$_REQUEST['cp']);

	$fec_des=$var_cp[0];
	$fec_has=$var_cp[1];
	$dep=utf8_decode($var_cp[2]);
	$car=utf8_decode($var_cp[3]);
	$art=utf8_decode($var_cp[4]);
	$tipo=$var_cp[5];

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
	if($art!=""){
		$this->Cell(20,5,'ARTÍCULO',1,0,'L',true);	
		$this->Cell(45,5,$art,1,0,'L');
	}
	$this->Ln();
	$this->Cell(20,5,'FECHA',1,0,'L',true);	
	$this->Cell(55,5,'SOLICITANTE',1,0,'L',true);	
	$this->Cell(30,5,'CARGO',1,0,'L',true);
	$this->Cell(40,5,'DEPENDENCIA',1,0,'L',true);
	if($tipo=="0"){
		$this->Cell(80,5,'ARTÍCULO',1,0,'L',true);
		$this->Cell(20,5,'SOLICITADO',1,0,'R',true);	
		$this->Cell(20,5,'APROBADO',1,0,'R',true);	
		$this->Cell(20,5,'ENTREGADO',1,1,'R',true);	
	}else{
		$this->Cell(70,5,'ARTÍCULO',1,0,'L',true);
		$this->Cell(20,5,'CANTIDAD',1,0,'R',true);	
		$this->Cell(25,5,'VALOR',1,0,'R',true);	
		$this->Cell(25,5,'SUBTOTAL',1,1,'R',true);	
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
	$tip=$_SESSION['tip'];

	$var_cp=explode(";",$_REQUEST['cp']);

	$fec_des=$var_cp[0];
	$fec_has=$var_cp[1];
	$dep=$var_cp[2];
	$car=$var_cp[3];
	$art=$var_cp[4];
	$tipo=$var_cp[5];

	$dep="%".$dep."%";
	$car="%".$car."%";
	$art="%".$art."%";

	$this->SetFont('helvetica','',10);

	$obj_bd = new data ();
	$obj_bd2 = new data ();
	
	if(($tip=='9')||($_SESSION['alm']==$_SESSION['ced_pro'])||($_SESSION['jef_com']==$_SESSION['ced_pro'])){

		$sql="SELECT * from v41t where (fec_sol>='$fec_des') and (fec_sol<='$fec_has') and (dep like '$dep')  and (car like '$car') order by fec_sol, id";
	}else{
		$sql="SELECT * from v41t where (ced_sol='$ced') and (fec_sol>='$fec_des') and (fec_sol<='$fec_has') order by fec_sol, id";		
	}
	$obj_bd->bd_consultar($sql);
	//$this->Cell(0,5,$sql,'T',1,'L');
	if ($obj_bd->numregistros>0)
	{
		$i=1;
		$fondo=false;
		$tot_sol=0;
		$tot_gen=0;
		$tot_can_sol=0;
		$tot_can_apr=0;
		$tot_can_ent=0;

		while ($i<=($obj_bd->numregistros))
		{
			$registro = $obj_bd->bd_extraer();
			$fec_sol=date('d-m-Y', strtotime($registro['fec_sol']));
			$id_sol=utf8_decode($registro['id']);	
			$nom_sol=utf8_decode($registro['nom_sol']);	
			$car=utf8_decode($registro['car']);
			$dep=utf8_decode($registro['dep']);

			$this->SetFont('helvetica','',10);
			$this->SetFillColor(197,241,206);
			if($registro['rea']!="1"){
				if($registro['est']=="1"){
					$this->SetFillColor(255,179,179);
					$fondo=true;
				}
			}
			if($tipo=="0"){
				$obj_bd2->bd_consultar("SELECT * from v42t where (id_sol='$id_sol') and (art_sol like '$art') order by id");
			}else{
				$obj_bd2->bd_consultar("SELECT * from v42t where (id_sol='$id_sol') and (art_sol like '$art') and (can_ent!='0') order by id");				
			}
			if ($obj_bd2->numregistros>0)
			{
				$this->Cell(20,5,$fec_sol,'LBR',0,'L',$fondo);
				$this->Cell(55,5,$nom_sol,'LBR',0,'L',$fondo);
				$this->Cell(30,5,$car,'LBR',0,'L',$fondo);
				$this->Cell(40,5,$dep,'LBR',0,'L',$fondo);
				$j=1;
				while ($j<=($obj_bd2->numregistros))
				{
					$registro2 = $obj_bd2->bd_extraer();
					$art_sol=utf8_decode($registro2['art_sol']);
					$can_sol=$registro2['can_sol'];$tot_can_sol+=$registro2['can_sol'];
					$val_uni=$registro2['val_uni'];
					if($registro['apr']!="1"){$can_apr=0;}else{$can_apr=$registro2['can_apr'];$tot_can_apr+=$registro2['can_apr'];}
					if($registro['rea']!="1"){$can_ent=0;}else{$can_ent=$registro2['can_ent'];$tot_can_ent+=$registro2['can_ent'];}
					if($j!="1"){
						$this->Cell(20,5,'','LBR',0,'L',$fondo);
						$this->Cell(55,5,'','LBR',0,'L',$fondo);
						$this->Cell(30,5,'','LBR',0,'L',$fondo);
						$this->Cell(40,5,'','LBR',0,'L',$fondo);
					}
					if($tipo=="0"){
						$this->Cell(80,5,$art_sol,'LBR',0,'L',$fondo);
						$this->Cell(20,5,$can_sol,'LBR',0,'R',$fondo);
						$this->Cell(20,5,$can_apr,'LBR',0,'R',$fondo);
						$this->Cell(20,5,$can_ent,'LBR',1,'R',$fondo);
					}else{
						$this->Cell(70,5,$art_sol,'LBR',0,'L',$fondo);
						$this->Cell(20,5,$can_ent,'LBR',0,'R',$fondo);
						$this->Cell(25,5,(number_format($val_uni, 0, '.', ',')),'LBR',0,'R',$fondo);
						$this->Cell(25,5,(number_format($can_ent*$val_uni, 0, '.', ',')),'LBR',1,'R',$fondo);
						$tot_sol+=$can_ent*$val_uni;
						$tot_gen+=$can_ent*$val_uni;									
					}
					$fondo=!$fondo;
					$j++;
				}
				if(($tipo=="1")&&($var_cp[4]=="")){
					$this->SetFillColor(234,234,234);	
					$this->SetFont('helvetica','B',10);
					$this->Cell(260,5,'SUBTOTAL','LBR',0,'R',true);
					$this->Cell(25,5,(number_format($tot_sol, 0, '.', ',')),'LBR',1,'R',true);
					$tot_sol=0;
				}
			}

			$i+=1;
		}
		if($tipo=="1"){
			$this->SetFillColor(234,234,234);	
			$this->SetFont('helvetica','B',10);
			$this->Cell(260,5,'TOTAL GENERAL','LBR',0,'R',true);
			$this->Cell(25,5,(number_format($tot_gen, 0, '.', ',')),'LBR',1,'R',true);
			$tot_sol=0;
		}else{
			$this->SetFillColor(234,234,234);	
			$this->SetFont('helvetica','B',10);
			$this->Cell(225,5,'TOTAL GENERAL','LBR',0,'R',true);
			$this->Cell(20,5,(number_format($tot_can_sol, 0, '.', ',')),'LBR',0,'R',true);
			$this->Cell(20,5,(number_format($tot_can_apr, 0, '.', ',')),'LBR',0,'R',true);
			$this->Cell(20,5,(number_format($tot_can_ent, 0, '.', ',')),'LBR',1,'R',true);
			$tot_sol=0;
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
	$pdf->Output('I','solicitudes_mantenimiento.pdf');
}
?>