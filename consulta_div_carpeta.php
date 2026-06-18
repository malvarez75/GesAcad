<?php

function div_carpeta($carpeta, $usuarios = false){
	@session_start();
	$nom_usu = $_SESSION['nom_usu'];

	date_default_timezone_set("America/Bogota");
	$fec=date('Y-m-d', time());
	$hor=date('H:i', time());

	$urlCarpeta = $_SERVER['DOCUMENT_ROOT']."/".$carpeta;

	$directorios = array();
	$archivos = array();

	$ficheros1  = scandir($urlCarpeta);
	foreach ($ficheros1 as $fichero){
		$path = pathinfo($fichero);
		if(($fichero!='.')&&($fichero!='..')){			
			if(is_dir($urlCarpeta."/".$fichero)){
				$directorios[]=$fichero;
			}else{
				$extension = $path['extension'];
				if($extension!='log'){
					$archivos[]=$fichero;
				}
			}
		}
	}

	$texto_div="
		<ul>";
	foreach ($archivos as $archivo){
		$descargar = "1";
		if(strpos($carpeta, "procesos")!==false){
			if(($_SESSION['cargo']!='Administrador')&&($_SESSION['cargo']!='Coordinador SGC')){
				$obj_bd = new data();
				$obj_bd->bd_consultar("SELECT * from m60t where (ubi='$carpeta') and (nom='$archivo') and (car='".$_SESSION['cargo']."')","no");
				if($obj_bd->numregistros==0){
					goto no_mostrar_archivo;
				}else{
					$reg_arc = $obj_bd->bd_extraer();
					$descargar = $reg_arc['des'];
				}
			}
		}
		$texto_div.="
				<li style='margin-top: 5px;font-size: 12px; padding-left: 15px;' ";
		if(($_SESSION['cargo']=='Administrador')||($_SESSION['cargo']=='Coordinador SGC')||(($_SESSION['cargo']=='Secretaría Académica')&&(strpos($carpeta, "procesos")===false))){
			$texto_div.="
					draggable='true' 
					ondragstart='start_archivo(event)' 
					ondragenter='return enter_archivo(event)' 
					ondragleave='return leave_archivo(event)' 
					ondragend='end_archivo(event)'";
		}
		$texto_div.=">";

		$fmt = filemtime($urlCarpeta."/".$archivo);
		if(@is_array(getimagesize($urlCarpeta."/".$archivo))){
		    $formato="img";
		} else {
			$path = pathinfo($archivo);
			$extension = $path['extension'];
			if($extension=='pdf'){
		    	$formato="pdf";
		    }else{
		    	$formato="doc";
		    }
		}
		if($formato!="doc"){
			$texto_div.="<a href='#' 
							data-carpeta='".$carpeta."' 
							data-archivo='".$archivo."'
							class='linkMostrarArchivo' 
							style='background: none;' 
							data-descargar='".$descargar."'
							data-formato='".$formato."' 
							data-fmt='".$fmt."' 
							>
							<i class='fas fa-sort-amount-up-alt'></i>  <i class='far fa-file'></i>  ".$archivo."
						</a>";
		}else{
			$texto_div.="<a href='descargar.php?carpeta=".$carpeta."&archivo=".$archivo."' 
							style='background: none;'
							data-carpeta='".$carpeta."' 
							data-archivo='".$archivo."' 
							data-descargar='".$descargar."'
							data-formato='".$formato."' 
							data-fmt='".$fmt."' 
							>
							<i class='fas fa-sort-amount-up-alt'></i>  <i class='far fa-file'></i>  ".$archivo."
						</a>";
		}
		if(($_SESSION['cargo']=='Administrador')||($_SESSION['cargo']=='Coordinador SGC')||(($_SESSION['cargo']=='Secretaría Académica')&&(strpos($carpeta, "procesos")===false))){
			$texto_div.="
					<a href='#' class='ArchivoEliminar'
						style='float: right; background: none;'
						data-carpeta='".$carpeta."'
						data-archivo='".$archivo."'
						title='Eliminar Archivo'>
						<i class='fas fa-trash-alt' style='color: #F83034;font-size: 12px;float: right;margin: 0 5px;'></i>
					</a>";
			if($usuarios!=false){
				$mat_carpeta = explode("/",$carpeta);
				$nombre_carpeta = $mat_carpeta[count($mat_carpeta)-1];
				$texto_div.="
					<a href='#' class='ArchivoPermisos'
						style='float: right; background: none;'
						data-nombre_carpeta='".$nombre_carpeta."'
						data-carpeta='".$carpeta."'
						data-archivo='".$archivo."'
						title='Permiso para usuarios'>
						<i class='fa-solid fa-users-gear' style='color: #607D8B;font-size: 12px;float: right;margin: 0 5px;'></i>
					</a>
				</li>";
			}
		}
		no_mostrar_archivo:
	}
	foreach ($directorios as $directorio){
		if(strpos($carpeta, "procesos")!==false){
			if(($_SESSION['cargo']!='Administrador')&&($_SESSION['cargo']!='Coordinador SGC')){
				$obj_bd = new data();
				$obj_bd->bd_consultar("SELECT * from m60t where (ubi='$carpeta') and (nom='$directorio') and (car='".$_SESSION['cargo']."')","no");
				if($obj_bd->numregistros==0){
					goto no_mostrar_carpeta;
				}
			}
		}
		$texto_div.="
			<li style='margin-top: 5px;font-size: 12px; padding-left: 15px;'>";

		$ficheros2=array();
		$ficheros2  = scandir($urlCarpeta."/".$directorio);
		$tot_arc = 0;
		foreach ($ficheros2 as $fichero){
			$path = pathinfo($fichero);
			if(($fichero!='.')&&($fichero!='..')){					
				if(!is_dir($urlCarpeta."/".$directorio."/".$fichero)){

					$extension = $path['extension'];
					if($extension!='log'){
						$tot_arc++;
					}
				}else{
					$tot_arc++;
				}
			}
		}
		

		$texto_div.="<div style='border-bottom: 1px solid;'>
						<a href='#' 
							class='linkCarpeta' 
							style='background: none;' 
							data-carpeta='".$carpeta."' 
							data-directorio='".$directorio."' 
							ondragover='return over_archivo(event)' 
							ondrop='return drop_archivo(event)'>

							<i class='fas fa-folder' style='color: #E6A528;font-size: 15px;'></i>  ".$directorio."
						</a>";
		$permisos_usuario=0;
		if($usuarios){
			$permisos_usuario=1;
		}
		$nombre_carpeta = str_replace("/","_",$carpeta."/".$directorio);
		if(($_SESSION['cargo']=='Administrador')||($_SESSION['cargo']=='Coordinador SGC')||(($_SESSION['cargo']=='Secretaría Académica')&&(strpos($carpeta, "procesos")===false))){
			$texto_div.="<a href='#' 
							class='ArchivoAgregar' 
							style='float: right; background: none;'
							data-permisos_usuario='".$permisos_usuario."' 
							data-carpeta='".$carpeta."' 
							data-directorio='".$directorio."'
							title='Cargar un Archivo'>	

							<i class='fas fa-file-medical' style='color: #34A3FE;font-size: 15px;float: right;margin: 0 5px;'></i>
						</a>
						<a href='#' class='CarpetaAgregar' 
							style='float: right; background: none;' 
							data-permisos_usuario='".$permisos_usuario."'
							data-carpeta='".$carpeta."' 
							data-directorio='".$directorio."'
							title='Agregar una Carpeta'>	

							<i class='fas fa-folder-plus' style='color: #38C918;font-size: 15px;float: right;margin: 0 5px;'></i>
						</a>";
			

			$texto_div.="<a href='#'
							id='".$nombre_carpeta."_eliminar'
							style='float: right; background: none; visibility:";
							
			if($tot_arc==0){$texto_div.="visible;'";}else{$texto_div.="hidden;'";}
			$texto_div.="   class='CarpetaEliminar' 
							data-permisos_usuario='".$permisos_usuario."'
							data-carpeta='".$carpeta."' 
							data-directorio='".$directorio."'
							title='Eliminar esta Carpeta'>

							<i class='fas fa-folder-minus' style='color: #E19494;font-size: 15px;float: right;'></i>
						</a>";
			if($usuarios!=false){
				$texto_div.="
						<a href='#' class='CarpetaPermisos' 
							style='float: right; background: none;' 
							data-carpeta='".$carpeta."' 
							data-directorio='".$directorio."'
							title='Permiso para usuarios'>	

							<i class='fa-solid fa-users-gear' style='color: #607D8B;font-size: 15px;float: right;margin: 0 5px;'></i>
						</a>";
			}
		}
		$texto_div.="</div>
					<div id='".$nombre_carpeta."' 
						class='contenedor_carpetas_carpeta' 
						style='display: none;'>
						";
		$texto_div.=div_carpeta($carpeta."/".$directorio, $usuarios);
		$texto_div.="</div>
			</li>";
		no_mostrar_carpeta:
	}
	$texto_div.="
		</ul>";
	return $texto_div;
}
?>