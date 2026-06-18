<?php
error_reporting(E_ALL); // Error/Exception engine, always use E_ALL
ini_set('ignore_repeated_errors', TRUE); // always use TRUE
ini_set('display_errors', FALSE); // Error/Exception display, use FALSE only in production environment or real server. Use TRUE in development environment
ini_set('log_errors', TRUE); // Error/Exception file logging engine.
date_default_timezone_set("America/Bogota");
ini_set("error_log", "php-error-sincronizar_estudiantes.log");
error_log( "Inicio de Aplicación" );

@session_start();

require('../../class_'.$_SESSION['ie'].'/sources.php');
require('../../class/functions.php');
require('../../class/data.php');

$obj_sou= new sources();
$obj_fun= new functions();

$msg_error="";


$obj_bd = new data();
$obj_bd1 = new data();

$obj_gen = new data();
$obj_gen->bd_base_gen();

$obj_bd_car = new data();
$obj_bd_car->bd_base($obj_bd_car->bdatos_car);

$mat_tip = array();
$obj_gen->bd_consultar("Select * from m25t order by cod","no");
if ($obj_gen->numregistros > 0){
	$i=0;
	while ($i<$obj_gen->numregistros) {
		$reg_m25t = $obj_gen->bd_extraer();
		$mat_tip[$reg_m25t['cod']]=$reg_m25t['sig'];
		$i++;
	}
}

$mat_cod_pos = array();
$obj_gen->bd_consultar("Select * from m53t order by cod_ciu","no");
if ($obj_gen->numregistros > 0){
	$i=0;
	while ($i<$obj_gen->numregistros) {
		$reg_m53t = $obj_gen->bd_extraer();
		$mat_cod_pos[$reg_m53t['cod_ciu']]=$reg_m53t['cod_pos'];
		$i++;
	}
}

$obj_bd->bd_consultar("Select * from m10t order by CAST(niv AS SIGNED), gru, cod_est","no");
if ($obj_bd->numregistros > 0){
	$aut_token = $obj_fun->GetauthToken();
	$i=0;
	while ($i<$obj_bd->numregistros) {
		$reg_m10t = $obj_bd->bd_extraer();

		$documento = array();

		$mat_ape = explode(" ", $reg_m10t['ape_est']);
		$ape = array("","");
		$n_ape=0;
		foreach ($mat_ape as $key => $parte_apellido) {
			if(strlen($parte_apellido)>3){
				$ape[$n_ape].=$parte_apellido." ";
				$n_ape=1;
			}else{
				switch (strtoupper($parte_apellido)) {
					case 'DE':
					case 'DEL':
					case 'EL':
					case 'LA':
					case 'LOS':
					case 'LAS':
						$ape[$n_ape].=$parte_apellido." ";
						break;
					default:
						$ape[$n_ape].=$parte_apellido." ";
						$n_ape=1;
				}
			}
		}
		$mat_nom = explode(" ", $reg_m10t['nom_est']);
		$nom = array("","");
		$n_nom=0;
		foreach ($mat_nom as $key => $parte_nombre) {
			if(strlen($parte_nombre)>3){
				$nom[$n_nom].=$parte_nombre." ";
				$n_nom=1;
			}else{
				switch (strtoupper($parte_nombre)) {
					case 'DE':
					case 'DEL':
					case 'EL':
					case 'LA':
					case 'LOS':
					case 'LAS':
						$nom[$n_nom].=$parte_nombre." ";
						break;
					default:
						$nom[$n_nom]=$parte_nombre." ";
						$n_nom=1;
				}
			}
		}

		$documento['estudiante'] = [
        	"codigo" => $reg_m10t['cod_est'],
        	"primerApellido" => $ape[0],
		    "segundoApellido" => $ape[1],
		    "primerNombre" => $nom[0],
		    "segundoNombre" => $nom[1],
		    "grado" => $reg_m10t['gru'],
		    "anoLectivo" => $_SESSION['ano_lec'],
		    "tipoDocumento" => $reg_m10t['tip_doc']!="" ? $mat_tip[$reg_m10t['tip_doc']] : "RC",
		    "numeroDocumento" => $reg_m10t['num_doc'],
		    "nuevo" => $reg_m10t['nue'],
		    "matriculado" => $reg_m10t['mat']
        ];

        $obj_bd1->bd_consultar("Select * from m12t where (cod_est='".$reg_m10t['cod_est']."') and (ced!='')","no");
		if ($obj_bd1->numregistros > 0){
			$reg_m12t = $obj_bd1->bd_extraer();


			$documento['padre'] = [
				"tipoDocumento" => $reg_m12t['tip_doc'],
			    "numeroDocumento" => $reg_m12t['ced'],
			    "nombre" => $reg_m12t['nom'].($reg_m12t['nom2']!='' ? ' '.$reg_m12t['nom2']:'').($reg_m12t['ape1']!='' ? ' '.$reg_m12t['ape1']:'').($reg_m12t['ape2']!='' ? ' '.$reg_m12t['ape2']:''),
			    "telefono" => $reg_m12t['cel'],
			    "direccion" => $reg_m12t['dir'],
			    "email" => $reg_m12t['cor']
			  ];
		}

		$obj_bd1->bd_consultar("Select * from m13t where (cod_est='".$reg_m10t['cod_est']."') and (ced!='')","no");
		if ($obj_bd1->numregistros > 0){
			$reg_m12t = $obj_bd1->bd_extraer();


			$documento['madre'] = [
				"tipoDocumento" => $reg_m12t['tip_doc'],
			    "numeroDocumento" => $reg_m12t['ced'],
			    "nombre" => $reg_m12t['nom'].($reg_m12t['nom2']!='' ? ' '.$reg_m12t['nom2']:'').($reg_m12t['ape1']!='' ? ' '.$reg_m12t['ape1']:'').($reg_m12t['ape2']!='' ? ' '.$reg_m12t['ape2']:''),
			    "telefono" => $reg_m12t['cel'],
			    "direccion" => $reg_m12t['dir'],
			    "email" => $reg_m12t['cor']
			  ];
		}
		$obj_bd1->bd_consultar("Select * from m11t where (cod_est='".$reg_m10t['cod_est']."') and (ced!='')","no");
		if ($obj_bd1->numregistros > 0){
			$reg_m12t = $obj_bd1->bd_extraer();


			$documento['responsableEconomico'] = [
				"tipoDocumento" => $reg_m12t['tip_doc'],
			    "numeroDocumento" => $reg_m12t['ced'],
			    "primerApellido" => $reg_m12t['ape1'],
				"segundoApellido" => $reg_m12t['ape2'],
				"primerNombre" => $reg_m12t['nom1'],
				"segundoNombre" => $reg_m12t['nom2'],
				"direccion" => $reg_m12t['dir'],
				"pais" => $reg_m12t['pai_dir'],
				"departamento" => $reg_m12t['dep_dir'],
				"ciudad" => $reg_m12t['ciu_dir'],
				"telefono" => $reg_m12t['tel'],                 
				"celular" => $reg_m12t['cel'],
				"email" => $reg_m12t['cor'],
				"codigoPostal" => $reg_m12t['ciu_dir']!="" ? (isset($mat_cod_pos[$reg_m12t['ciu_dir']]) ? $mat_cod_pos[$reg_m12t['ciu_dir']] : "0") : "0",
				"responsabilidadFiscal" => "R-99-PN",
				"tributos" => "ZZ"
			];
		}

		$documento['usuario'] = $_SESSION['ced_pro']; 

		$metodo = 'POST';
		$obj_bd_car->bd_consultar("select cp0 from m02t where (cp0='".$reg_m10t['cod_est']."') and (cp6='".$_SESSION['ano_lec']."')","no");
		if ($obj_bd_car->numregistros > 0){
			$metodo = 'PUT';
		}

		
		if($aut_token!=''){
			
            $documentoCodificado = json_encode($documento);

            $log = "documento: ".$documentoCodificado."\n";
            file_put_contents('log_sincronizar_estudiantes.log',$log,FILE_APPEND);

			$url = $obj_sou->web_pag_apicar."/estudiantes";

            $ch = curl_init($url);
            curl_setopt_array($ch, array(
                CURLOPT_CUSTOMREQUEST => $metodo,
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'authToken: '.$aut_token, 
                ),
                # indicar que regrese los datos, no que los imprima directamente
                CURLOPT_POSTFIELDS => $documentoCodificado,
                CURLOPT_RETURNTRANSFER => true,
            ));
            $resultado = curl_exec($ch);
            $codigoRespuesta = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            if($codigoRespuesta!=200){
            	$log = "Error: ".$resultado."\n\n";
            	file_put_contents('log_sincronizar_estudiantes.log',$log,FILE_APPEND);
            }
        }

		$i++;
	}
}

$Informacion=array("msg_error"=>$msg_error);
echo json_encode($Informacion);
?>