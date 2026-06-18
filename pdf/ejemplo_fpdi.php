<?php
@session_start();
require('../class_'.$_SESSION['ie'].'/sources.php');
require('../class/functions.php');
require('../class/data.php');
$obj_sou= new sources();
define('FPDF_FONTPATH',$obj_sou->font_pad_fpdf);

use setasign\Fpdi\Fpdi;
use setasign\Fpdi\PdfReader;

require_once('fpdf.php');
require_once('fpdi2/src/autoload.php');

$pdf = new Fpdi();

/*$pdf->AddPage('P','Letter');*/

$var_cp=explode(";",$_REQUEST['cp']);
$gru=$var_cp[0];

$obj_bd = new data();
$obj_bd->bd_consultar("SELECT gru, cod_est, ape_est, nom_est, fol_mat, fol_lib_val, fec_can FROM m10t WHERE (mat='1') and (gru='$gru') ORDER BY CAST(niv AS SIGNED), gru, ape_est, nom_est");
if ($obj_bd->numregistros>0)
{
	$i=1;
	$fondo=false;
	while ($i<=5)
	{
		$registro = $obj_bd->bd_extraer();
		$cod_est=$registro[1];
		$nom_vir="hoja_matricula";
		$carpeta = "../uploads/estudiantes/".$cod_est."/matricula/2021/";
        if (file_exists($carpeta)) {
            $ficheros1  = scandir($carpeta);
            foreach ($ficheros1 as $archivo){
                if(!is_dir($archivo)){
                    $path = pathinfo($archivo);
                    if($path['filename']==$nom_vir){
                        //Añadimos un archivo dentro del directorio que hemos creado
                        $pageCount = $pdf->setSourceFile($carpeta.'hoja_matricula.pdf');
						$pageId = $pdf->importPage(1, PdfReader\PageBoundaries::MEDIA_BOX);

						$pdf->addPage();
						$pdf->useImportedPage($pageId, 0, 0, null,null);
                    }
                }
            }
        }
		$i+=1;			
	}
}

/*$carpeta = "../uploads/estudiantes/3216/matricula/2021/";

$pageCount = $pdf->setSourceFile($carpeta.'hoja_matricula.pdf');
$pageId = $pdf->importPage(1, PdfReader\PageBoundaries::MEDIA_BOX);

$pdf->addPage();
$pdf->useImportedPage($pageId, 0, 0, null,null);

$carpeta = "../uploads/estudiantes/3354/matricula/2021/";

$pageCount = $pdf->setSourceFile($carpeta.'hoja_matricula.pdf');
$pageId = $pdf->importPage(1, PdfReader\PageBoundaries::MEDIA_BOX);

$pdf->addPage();
$pdf->useImportedPage($pageId, 0, 0, null,null);*/

$pdf->Output('I', 'generated.pdf');

?>