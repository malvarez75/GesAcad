<?php
@session_start();
$ced_mae=$_SESSION['ced_pro'];
$coo=$_SESSION['coo'];
$tip=$_SESSION['tip'];
$sec=$_SESSION['sec'];
$rec=$_SESSION['rec'];

date_default_timezone_set("America/Bogota");
$hor_cre=date('h:i', time());
$fec_cre=date('Y-m-d', time());

/*$var_cp=explode(";",$_POST['cp']);

$gru=$var_cp[0];
$fec=date("Y-m-d",strtotime($var_cp[1]));
$cod_asi=$var_cp[2];
$des_act=$var_cp[3];
$des_avi=$var_cp[4];
$act_gen=$var_cp[5];*/

$gru     = isset($_POST['gru']) ? $_POST['gru'] : '';
$fec     = isset($_POST['fec']) ? $_POST['fec'] : '';
$cod_asi = isset($_POST['asi']) ? $_POST['asi'] : '';
$des_act = isset($_POST['des_act']) ? $_POST['des_act'] : '';
$des_avi = isset($_POST['des_avi']) ? $_POST['des_avi'] : '';
$act_gen = isset($_POST['act_gen']) ? $_POST['act_gen'] : '';

$nombreLimpio = "";
$nombreLimpio2 = "";

$cre_act = "0";
$error = "";
if(isset($_FILES['archivo_act']) && $_FILES['archivo_act']['error'] === 0){
    if (
    isset($_FILES['archivo_act']) &&
    is_uploaded_file($_FILES['archivo_act']['tmp_name']) &&
    $_FILES['archivo_act']['error'] === UPLOAD_ERR_OK
	) 
	{

	    // 🔹 Tamaño máximo: 5 MB
	    $maxSize = 5 * 1024 * 1024;

	    if ($_FILES['archivo_act']['size'] > $maxSize) {
	        echo json_encode([
	            'cre_act' => '3',
	            'error'   => 'El archivo de la tarea supera el tamaño máximo permitido (5 MB)'
	        ]);
	        exit;
	    }

	    // 🔹 Extensiones permitidas
	    $extensionesPermitidas = [
	        'pdf',
	        'jpg','jpeg','png',
	        'doc','docx',
	        'xls','xlsx',
	        'ppt','pptx'
	    ];

	    $nombreOriginal = $_FILES['archivo_act']['name'];
	    $ext = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));

	    if (!in_array($ext, $extensionesPermitidas)) {
	        echo json_encode([
	            'cre_act' => '4',
	            'error'   => 'Tipo de archivo no permitido'
	        ]);
	        exit;
	    }

	    // 🔹 Validación MIME real
	    $mimePermitidos = [
	        'application/pdf',
	        'image/jpeg',
	        'image/png',
	        'application/msword',
	        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
	        'application/vnd.ms-excel',
	        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
	        'application/vnd.ms-powerpoint',
	        'application/vnd.openxmlformats-officedocument.presentationml.presentation'
	    ];

	    $finfo = finfo_open(FILEINFO_MIME_TYPE);
	    $mimeReal = finfo_file($finfo, $_FILES['archivo_act']['tmp_name']);
	    finfo_close($finfo);

	    if (!in_array($mimeReal, $mimePermitidos)) {
	        echo json_encode([
	            'cre_act' => '5',
	            'error'   => 'El contenido del archivo no es válido'
	        ]);
	        exit;
	    }

	    // 🔹 Limpieza del nombre (CRÍTICO)
	    $nombreLimpio = preg_replace('/[^A-Za-z0-9._-]/', '_', $nombreOriginal);
	    $nombreLimpio = trim($nombreLimpio);

	    // 🔹 Carpeta destino
	    $ruta = __DIR__ . '/uploads/'.$_SESSION['ie'].'/calendario/'.$gru.'/'.$fec.'/'.$cod_asi.'/';
	    if (!is_dir($ruta)) {
	        mkdir($ruta, 0755, true);
	    }

	    $destino = $ruta . $nombreLimpio;

	    // 🔹 Evitar sobrescritura
	    if (file_exists($destino)) {
	        $base = pathinfo($nombreLimpio, PATHINFO_FILENAME);
	        $contador = 1;
	        do {
	            $nombreFinal = $base . '_' . $contador . '.' . $ext;
	            $destino = $ruta . $nombreFinal;
	            $contador++;
	        } while (file_exists($destino));
	    }

	    if (!move_uploaded_file($_FILES['archivo_act']['tmp_name'], $destino)) {
	        echo json_encode([
	            'cre_act' => '6',
	            'error'   => 'No fue posible guardar el archivo de la tarea'
	        ]);
	        exit;
	    }
	}
}

if(isset($_FILES['archivo_avi']) && $_FILES['archivo_avi']['error'] === 0){
    if (
    isset($_FILES['archivo_avi']) &&
    is_uploaded_file($_FILES['archivo_avi']['tmp_name']) &&
    $_FILES['archivo_avi']['error'] === UPLOAD_ERR_OK
	) 
	{

	    // 🔹 Tamaño máximo: 5 MB
	    $maxSize = 5 * 1024 * 1024;

	    if ($_FILES['archivo_avi']['size'] > $maxSize) {
	        echo json_encode([
	            'cre_act' => '3',
	            'error'   => 'El archivo supera el tamaño máximo permitido (5 MB)'
	        ]);
	        exit;
	    }

	    // 🔹 Extensiones permitidas
	    $extensionesPermitidas = [
	        'pdf',
	        'jpg','jpeg','png',
	        'doc','docx',
	        'xls','xlsx',
	        'ppt','pptx'
	    ];

	    $nombreOriginal = $_FILES['archivo_avi']['name'];
	    $ext = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));

	    if (!in_array($ext, $extensionesPermitidas)) {
	        echo json_encode([
	            'cre_act' => '4',
	            'error'   => 'Tipo de archivo no permitido'
	        ]);
	        exit;
	    }

	    // 🔹 Validación MIME real
	    $mimePermitidos = [
	        'application/pdf',
	        'image/jpeg',
	        'image/png',
	        'application/msword',
	        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
	        'application/vnd.ms-excel',
	        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
	        'application/vnd.ms-powerpoint',
	        'application/vnd.openxmlformats-officedocument.presentationml.presentation'
	    ];

	    $finfo = finfo_open(FILEINFO_MIME_TYPE);
	    $mimeReal = finfo_file($finfo, $_FILES['archivo_avi']['tmp_name']);
	    finfo_close($finfo);

	    if (!in_array($mimeReal, $mimePermitidos)) {
	        echo json_encode([
	            'cre_act' => '5',
	            'error'   => 'El contenido del archivo no es válido'
	        ]);
	        exit;
	    }

	    // 🔹 Limpieza del nombre (CRÍTICO)
	    $nombreLimpio2 = preg_replace('/[^A-Za-z0-9._-]/', '_', $nombreOriginal);
	    $nombreLimpio2 = trim($nombreLimpio2);

	    // 🔹 Carpeta destino
	    $ruta = __DIR__ . '/uploads/'.$_SESSION['ie'].'/calendario/'.$gru.'/'.$fec.'/'.$cod_asi.'/';
	    if (!is_dir($ruta)) {
	        mkdir($ruta, 0755, true);
	    }

	    $destino = $ruta . $nombreLimpio2;

	    // 🔹 Evitar sobrescritura
	    if (file_exists($destino)) {
	        /*$base = pathinfo($nombreLimpio2, PATHINFO_FILENAME);
	        $contador = 1;
	        do {
	            $nombreFinal = $base . '_' . $contador . '.' . $ext;
	            $destino = $ruta . $nombreFinal;
	            $contador++;
	        } while (file_exists($destino));*/
	        unlink($destino);
	    }

	    if (!move_uploaded_file($_FILES['archivo_avi']['tmp_name'], $destino)) {
	        echo json_encode([
	            'cre_act' => '6',
	            'error'   => 'No fue posible guardar el archivo'
	        ]);
	        exit;
	    }
	}
}

require ("class/class.php");
$obj_fun= new functions();

if($des_act!=""){
	$obj_bd = new data();
	$obj_bd->bd_consultar("SELECT cod_are, agr_niv from m05t where (cod='$cod_asi')");
	if ($obj_bd->numregistros > 0){
		$registro = $obj_bd->bd_extraer();
		$cod_are=$registro['cod_are'];
		$agr_niv=$registro['agr_niv'];
	}
	$obj_bd = new data();
	if($agr_niv=='1'){
		$obj_bd->bd_consultar("SELECT cod_are, agr_niv from v27t where (gru='$gru') and (fec='$fec') and (tip='0') and (cod_are!='$cod_are') order by cod_are");
	}else{
		$obj_bd->bd_consultar("SELECT cod_are, agr_niv from v27t where (gru='$gru') and (fec='$fec') and (tip='0') order by cod_are");
	}
	if ($obj_bd->numregistros > 0){
		$i=0;
		$tot_act=0;
		$ult_are="";
		while ($i<$obj_bd->numregistros){
			$registro = $obj_bd->bd_extraer();
			$agr_niv2=$registro['agr_niv'];	
			if($agr_niv2=='1'){
				if($ult_are!=$registro['cod_are']){
					$tot_act++;
					$ult_are=$registro['cod_are'];
				}
			}else{
				$tot_act++;
				$ult_are=$registro['cod_are'];
			}
			$i++;
		}
		if(($_SESSION['max_act_cal']!=0)||($_SESSION['max_act_cal']!='')){
			$max_act_cal = $_SESSION['max_act_cal'];

			$mat_niv=explode("-",$gru);
			$nivel=$mat_niv[0];
			$valor=0;
			$obj_bd2 = new data();
			$obj_bd2->bd_base_gen();
			$obj_bd2->bd_consultar("SELECT * from m27t where (niv='$nivel')");
			if($obj_bd2->numregistros>0){
				$registro2 = $obj_bd2->bd_extraer();
				$valor=$registro2['val'];
			}
			if($valor>=6){
				if(($_SESSION['max_act_cal_bac']!=0)||($_SESSION['max_act_cal_bac']!='')){
					$max_act_cal = $_SESSION['max_act_cal_bac'];
				}
			}

			if($tot_act>=$max_act_cal){
				$cre_act="1";
				$error = "No fue posible guardar la actividad, se supera el límite permitido por día.";
			}else{
				$obj_bd = new data ();
				$campos="ced_mae, cod_asi, gru, fec, des, tip, fec_cre, hor_cre, cod_are, agr_niv, nom_arc";
				$valores="'$ced_mae', '$cod_asi', '$gru', '$fec', '$des_act', '0', '$fec_cre', '$hor_cre', '$cod_are', '$agr_niv', '$nombreLimpio'";
				$obj_bd->bd_insertar('v27t',$campos,$valores);
				$cre_act="2";
			}
		}else{
			$obj_bd = new data ();
			$campos="ced_mae, cod_asi, gru, fec, des, tip, fec_cre, hor_cre, cod_are, agr_niv, nom_arc";
			$valores="'$ced_mae', '$cod_asi', '$gru', '$fec', '$des_act', '0', '$fec_cre', '$hor_cre', '$cod_are', '$agr_niv', '$nombreLimpio'";
			$obj_bd->bd_insertar('v27t',$campos,$valores);
			$cre_act="2";
		}
	}else{
		$obj_bd = new data ();
		$campos="ced_mae, cod_asi, gru, fec, des, tip, fec_cre, hor_cre, cod_are, agr_niv, nom_arc";
		$valores="'$ced_mae', '$cod_asi', '$gru', '$fec', '$des_act', '0', '$fec_cre', '$hor_cre', '$cod_are', '$agr_niv', '$nombreLimpio'";
		$obj_bd->bd_insertar('v27t',$campos,$valores);
		$cre_act="2";
	}
}
if($des_avi!=""){
	if($act_gen!="1"){
		$obj_bd = new data ();
		$campos="ced_mae, cod_asi, gru, fec, des, tip, fec_cre, hor_cre, nom_arc";
		$valores="'$ced_mae', '$cod_asi', '$gru', '$fec', '$des_avi', '1', '$fec_cre', '$hor_cre', '$nombreLimpio2'";
		$obj_bd->bd_insertar('v27t',$campos,$valores);
	}else{
		$obj_bd = new data ();
		if($tip=="1"){
			switch ($sec){
				case 0:
					$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='5') order by niv, gru");
					break;
				case 1:
					$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='6') and (niv<='11') order by niv, gru");
					break;
				case 2:
					$obj_bd->bd_consultar("SELECT niv, gru FROM m03t where (niv>='-4') and (niv<='11') order by niv, gru");
					break;
			}
		}else{
			if(($coo=="1")||($rec=="1")){
				$obj_bd->bd_consultar("SELECT niv, gru FROM m03t order by niv, gru");
			}else{
				$obj_bd->bd_consultar("SELECT v01t.gru, m03t.niv FROM v01t INNER JOIN m03t ON v01t.gru=m03t.gru WHERE (v01t.ced_pro='$ced') and (est='1') GROUP BY v01t.gru, m03t.niv order by m03t.niv, v01t.gru");
			}
		}
		if ($obj_bd->numregistros > 0){		
			$i=1;
			$obj_bd1 = new data ();
			while ($i<=$obj_bd->numregistros){
				$registro = $obj_bd->bd_extraer();		  
				$gru=$registro["gru"];

				$campos="ced_mae, cod_asi, gru, fec, des, tip, fec_cre, hor_cre, gen, rec, nom_arc";
				$valores="'$ced_mae', '$cod_asi', '$gru', '$fec', '$des_avi', '1', '$fec_cre', '$hor_cre', '1', '$rec', '$nombreLimpio2'";
				$obj_bd1->bd_insertar('v27t',$campos,$valores);

				$i=$i+1;
			}
		}
	}
}

$Informacion=array("cre_act"=>$cre_act);
echo json_encode($Informacion);
?>