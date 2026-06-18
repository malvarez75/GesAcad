<?php
@session_start(); 
$max_size = 1024*200;
$extensions = array('jpeg', 'jpg', 'png');
$directorio = '../../img/slides_'.$_SESSION['ie'].'/';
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
    $target_path = $directorio.strtolower($name);
    if(file_exists($target_path)){
      unlink($target_path);
    }
    if(move_uploaded_file($_FILES["files"]["tmp_name"][$i], $target_path)){
        $count++;
        $archivo_origen=$target_path;
        $Proporciones_Archivo = getimagesize($archivo_origen);
        $Ancho = $Proporciones_Archivo[0];
        $Alto = $Proporciones_Archivo[1];
        if(strpos($target_path, "fondo")===false){
          $proporcion=$Alto/$Ancho*800;
          if(($Ancho>800)||($Alto>450)){
            $Nueva_Imagen = imagecreatetruecolor(800, 450);
            $Origen = imagecreatefromjpeg($archivo_origen);           
            imagecopyresized($Nueva_Imagen, $Origen, 0, 0, 0, 0, 800, 450, $Ancho, $Alto);      
            imagejpeg($Nueva_Imagen, $archivo_origen, 75);
          }
        }else{
          if($Ancho>1366){
            $proporcion=$Alto/$Ancho*1366;
            $Nueva_Imagen = imagecreatetruecolor(1366, $proporcion);
            $Origen = imagecreatefromjpeg($archivo_origen);           
            imagecopyresized($Nueva_Imagen, $Origen, 0, 0, 0, 0, 1366, $proporcion, $Ancho, $Alto);      
            imagejpeg($Nueva_Imagen, $archivo_origen, 75);
          }
        }        
        sleep(1);
      }
  }

  echo json_encode(array('count' => $count,'estado' => $estado));

}

?>
