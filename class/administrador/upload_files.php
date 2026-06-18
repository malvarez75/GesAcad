<?php
@session_start(); 
$max_size = 1024*200;
$extensions = array('jpeg', 'jpg', 'png');
$carpeta = '../../img/fotos_'.$_SESSION['ie'].'/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$carpeta = '../../img/fotos_'.$_SESSION['ie'].'/miniaturas/';
if (!file_exists($carpeta)) {
  mkdir($carpeta);
}
$directorio = '../../img/fotos_'.$_SESSION['ie'].'/';
$directorio_min = '../../img/fotos_'.$_SESSION['ie'].'/miniaturas/';
$count = 0;
$estado = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' and isset($_FILES['files']))
{
  // loop all files
  foreach ( $_FILES['files']['name'] as $i => $name )
  {
    // if file not uploaded then skip it
    /*if ( !is_uploaded_file($_FILES['files']['tmp_name'][$i]) )
      continue;

      // skip large files
    if ( $_FILES['files']['size'][$i] >= $max_size )
      continue;

    // skip unprotected files
    if( !in_array(pathinfo($name, PATHINFO_EXTENSION), $extensions) )
      continue;*/

    // now we can move uploaded files
    $target_path = $directorio.strtoupper($name);
    $destino=$directorio_min.strtoupper($name);
    if(file_exists($target_path)){
      unlink($target_path);
    }
    if(file_exists($destino)){
      unlink($destino);
    }
    if( move_uploaded_file($_FILES["files"]["tmp_name"][$i], $target_path) ){
        $count++;
        $archivo_origen=$target_path;
        $Proporciones_Archivo = getimagesize($archivo_origen);     
        $Ancho = $Proporciones_Archivo[0];                                   
        $Alto = $Proporciones_Archivo[1];
        $proporcion=$Alto/$Ancho*800;
        if($Ancho>800){
          $Nueva_Imagen = imagecreatetruecolor(800, $proporcion);     
          $Origen = imagecreatefromjpeg($archivo_origen);           
          imagecopyresized($Nueva_Imagen, $Origen, 0, 0, 0, 0, 800, $proporcion, $Ancho, $Alto);      
          imagejpeg($Nueva_Imagen, $archivo_origen, 75);
        }
        copy($archivo_origen, $destino);
        if(file_exists($destino)){
          $Proporciones_Archivo = getimagesize($destino);     
          $Ancho = $Proporciones_Archivo[0];                                   
          $Alto = $Proporciones_Archivo[1];
          $proporcion=$Alto/$Ancho*200;
          if($Ancho>200){
            $Nueva_Imagen = imagecreatetruecolor(200, $proporcion);     
            $Origen = imagecreatefromjpeg($destino);           
            imagecopyresized($Nueva_Imagen, $Origen, 0, 0, 0, 0, 200, $proporcion, $Ancho, $Alto);      
            imagejpeg($Nueva_Imagen, $destino, 75);
          }
        }
        sleep(1);
      }
  }

  echo json_encode(array('count' => $count,'estado' => $estado));

}

?>
