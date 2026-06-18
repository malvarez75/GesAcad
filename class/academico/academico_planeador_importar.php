<?php
@session_start();
require ('../../class_'.$_SESSION['ie'].'/sources.php');
require ('../functions.php');
require ('../data.php'); 
$count = 0;
$estado = "No se ha podido procesar esta solicitud";

if ($_SERVER['REQUEST_METHOD'] == 'POST' and isset($_FILES['txtarc']))
{
  $obj_fun = new functions();

  date_default_timezone_set("America/Bogota");
  $fec=date('Y-m-d', time());
  $ano=date('Y', time());
  $hor=date('H:i', time());

  @session_start();
  $ced_mae=$_SESSION['ced_pro'];
  if(isset($_SERVER["HTTP_X_FORWARDED_FOR"])){ 
    $ip1=$_SERVER['REMOTE_ADDR']; 
    $ip2=$_SERVER['HTTP_X_FORWARDED_FOR']; 
  }else{ 
    $ip1=$_SERVER['REMOTE_ADDR'];
    $ip2="";
  }

  $carpeta = '../../uploads/';
  if (!file_exists($carpeta)) {
      mkdir($carpeta);
  }
  $carpeta = '../../uploads/planeadores/';
  if (!file_exists($carpeta)) {
      mkdir($carpeta);
  }
  $carpeta = '../../uploads/planeadores/'.$ced_mae."/";
  if (!file_exists($carpeta)) {
      mkdir($carpeta);
  }

  $nombre_archivo = basename($_FILES['txtarc']['name']); 
  $tipo_archivo = $_FILES['txtarc']['type']; 
  $tamano_archivo = $_FILES['txtarc']['size'];
  $tmp_archivo=$_FILES['txtarc']['tmp_name'];
  $destino=$carpeta.$nombre_archivo;
  if(file_exists($destino)){
    unlink($destino);
  }
  $estado = "";
  if (!move_uploaded_file($tmp_archivo, $destino))
  {
    $estado = "Ocurrió algún error al subir el archivo. No se pudo subir.";
  }
  else
  {
    $count++;

    $obj_bd = new data ();

    require_once "../../xls/excel/Classes/PHPExcel.php";
    $tmpfname = $destino;
    $excelReader = PHPExcel_IOFactory::createReaderForFile($tmpfname);
    $excelObj = $excelReader->load($tmpfname);
    $worksheet = $excelObj->getSheet(0);
    $per = $worksheet->getCell('B3')->getValue();     
    $serie = $obj_fun->decrypt($worksheet->getCell('A2')->getValue());
    if($serie=="planeador"){
      if($per==$_POST['cboperiodo']){
        $k=0;
        $num_reg=0;
        $total_worksheets = count($excelObj->getAllSheets()); 
        while ($k<$total_worksheets){
          $worksheet = $excelObj->getSheet($k);
          $lastRow = $worksheet->getHighestRow();
          $lastCol = $worksheet->getHighestColumn();
          $per   = $worksheet->getCell('B3')->getValue();
          $gru   = $worksheet->getCell('B4')->getValue();
          $niv = $worksheet->getCell('B2')->getValue();
          $cod_asi = $worksheet->getCell('C2')->getValue();
          if($cod_asi<10){
            $cod_asi = "0".$cod_asi;
          }
          
          for ($row = 8; $row < $lastRow; $row++) {
            $fecha_excel = $worksheet->getCell('A'.$row)->getValue();
            $timestamp = PHPExcel_Shared_Date::ExcelToPHP($fecha_excel);
            $fec_rec = gmdate("Y-m-d",$timestamp);
            $ano_rec = date("Y",strtotime($fec_rec));
            if($ano_rec==$ano){

              $ind_des=$worksheet->getCell('B'.$row)->getValue();
              
              $tem = "";
              $obj_bd->bd_consultar("SELECT cod, ind_des FROM v38t WHERE (cod_asi='$cod_asi') and (niv='$niv') and (ind_des='$ind_des') ORDER BY cod");
              if ($obj_bd->numregistros > 0)
              { 
                $registro = $obj_bd->bd_extraer();
                $tem = $registro['cod'];
              }
              $act= addslashes($worksheet->getCell('C'.$row)->getValue());
              $ada_cur= addslashes($worksheet->getCell('D'.$row)->getValue());
              $rec= addslashes($worksheet->getCell('E'.$row)->getValue());
              $enc_sab= addslashes($worksheet->getCell('F'.$row)->getValue());
              if($tem!=""){
                
                $obj_bd->bd_consultar("SELECT * FROM v02t where (per='$per') and (gru='$gru') and (cod_asi='$cod_asi') and (fec='$fec_rec')");
                if($obj_bd->numregistros==0){
                  $campos="ced_mae, cod_asi, gru, per, fec, tem, act, fec_cre, hor_cre, ada_cur, rec, enc_sab";
                  $valores="'$ced_mae', '$cod_asi', '$gru', '$per', '$fec_rec', '$tem', '$act', '$fec', '$hor', '$ada_cur', '$rec', '$enc_sab'";
                  $obj_bd->bd_insertar('v02t',$campos,$valores);
                }else{
                  $condicion="(per='$per') and (gru='$gru') and (cod_asi='$cod_asi') and (fec='$fec_rec')";
                  $valores="tem='$tem', act='$act', ada_cur='$ada_cur', rec='$rec', enc_sab='$enc_sab'";
                  $obj_bd->bd_modificar_cond('v02t',$valores,$condicion);
                }
                $num_reg++;
              }
            }
          }
          $k++;
        }
        if($num_reg!=0){
          $cp4[0]=($nombre_archivo);
          $cp4[1]=($num_reg);
          $cp4[2]=($num_reg_int); 
          $cp4[3]=($ced_pro);
          $cp4[4]=($ip1);
          $cp4[5]=($ip2);
          $cp4[6]=($fec);
          $cp4[7]=($hor);

          $campos="nom_arc, num_reg, num_reg_int, ced_pro, ip1, ip2, fec, hor";
          $valores="'{$cp4[0]}', '{$cp4[1]}', '{$cp4[2]}', '{$cp4[3]}', '{$cp4[4]}', '{$cp4[5]}', '{$cp4[6]}', '{$cp4[7]}'";
          $obj_bd->bd_insertar('v04t',$campos,$valores);

          $estado="ARCHIVO IMPORTADO. Archivo subido y procesado con Éxito.";
          //print "<script>alert('".$texto."')</script>";                 
        }else{
          $estado="ERROR!!. El archivo está vacío.";
          unlink($destino);
          //print "<script>alert('".$texto."')</script>";
        }
      }else{
        $estado="ERROR!!. El archivo No corresponde a este período.";
        unlink($destino);
        //print "<script>alert('".$texto."')</script>";
      }
    }else{
      $estado="ERROR!!. El archivo No es una Plantilla de Planeadores o no fue Exportada por este programa.";
      unlink($destino);
      //print "<script>alert('".$texto."')</script>";
    }
  }
}
echo json_encode(array('count' => $count,'estado' => $estado));
?>
