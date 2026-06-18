<?php

error_reporting(E_ALL); // Error/Exception engine, always use E_ALL
ini_set('ignore_repeated_errors', TRUE); // always use TRUE
ini_set('display_errors', FALSE); // Error/Exception display, use FALSE only in production environment or real server. Use TRUE in development environment
ini_set('log_errors', TRUE); // Error/Exception file logging engine.
date_default_timezone_set("America/Bogota");
ini_set("error_log", "epayco_error.log");
error_log( "Inicio de Aplicación" );

$public_key = "e59d3f609603cb9ebe8a2989a58508d4"; //recomendable almacenar estas llaves en BD y obtenerlas al momento de ejecutar este método de consulta
$private_key = "9bc15d94881c8f95fabe6587f504e7c3";

$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://apify.epayco.co/login',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json',
    'Authorization: Basic '.base64_encode($public_key.":".$private_key)
    ),
));

$data = curl_exec($curl);
$codigoRespuesta = curl_getinfo($curl, CURLINFO_HTTP_CODE);
curl_close($curl);
if($codigoRespuesta === 200){
	$response = json_decode($data);

	$token = $response->token;

	print "<br><br>Token : ".$token."<br><br>";

	$curl = curl_init();
	$authorization = "Authorization: Bearer ".$token;

	curl_setopt_array($curl, array(
	  CURLOPT_URL => 'https://apify.epayco.co/transaction',
	  CURLOPT_RETURNTRANSFER => true,
	  CURLOPT_ENCODING => '',
	  CURLOPT_MAXREDIRS => 10,
	  CURLOPT_TIMEOUT => 0,
	  CURLOPT_FOLLOWLOCATION => true,
	  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	  CURLOPT_CUSTOMREQUEST => 'GET',
	  CURLOPT_POSTFIELDS =>'{
		"filter":{
			"referenceClient":"23060715514520485" 
		}
	}',
	  CURLOPT_HTTPHEADER => array(
	    'Content-Type: application/json',
	    $authorization

	  ),
	));

	$transaction = curl_exec($curl);
	$codigoRespuesta = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);
	if($codigoRespuesta === 200){
	
		$transaction = json_decode($transaction, JSON_OBJECT_AS_ARRAY);

		//var_dump($transaction);

		/*print "<br><br>Success : ".$transaction['success']."<br><br>";

		print "<br><br>totalCount : ".$transaction['data']['pagination']['totalCount']."<br><br>";
		*/

		

		if(empty($transaction['data']['data'][0])){
			print "<br><br>No hay referencia";
			print "<br>status : Iniciada<br><br>";
			$referencePayco = "";
		}else{
			$referencePayco = $transaction['data']['data'][0]['referencePayco'];
			print "<br><br>referencePayco : ".$referencePayco."<br>";
			print "status : ".$transaction['data']['data'][0]['status']."<br><br>";

			if($transaction['data']['data'][0]['status']!='Abandonada'){

				$curl = curl_init();
				$authorization = "Authorization: Bearer ".$response->token;

				curl_setopt_array($curl, array(
				  CURLOPT_URL => 'https://apify.epayco.co/transaction/detail',
				  CURLOPT_RETURNTRANSFER => true,
				  CURLOPT_ENCODING => '',
				  CURLOPT_MAXREDIRS => 10,
				  CURLOPT_TIMEOUT => 0,
				  CURLOPT_FOLLOWLOCATION => true,
				  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				  CURLOPT_CUSTOMREQUEST => 'GET',
				  CURLOPT_POSTFIELDS =>'{
					"filter":{
						"referencePayco":"'.$referencePayco.'" 
					}
				}',
				  CURLOPT_HTTPHEADER => array(
				    'Content-Type: application/json',
				    $authorization

				  ),
				));

				//"23060715574520485"

				$transaction1 = curl_exec($curl);
				$codigoRespuesta = curl_getinfo($curl, CURLINFO_HTTP_CODE);
				curl_close($curl);
				if($codigoRespuesta === 200){

					$transaction1 = json_decode($transaction1, JSON_OBJECT_AS_ARRAY);

					//var_dump($transaction1);

					print "<br><br>x_cod_response : ".$transaction1['data']['allLogs'][0]['x_cod_response']."<br><br>";

					print "<br>str_det : ".json_encode($transaction1['data']['allLogs'][0]);
				}else{
					print "HTTP ERROR ".$codigoRespuesta."<BR>";
				}
			}else{
				print "<br>str_det : <br><br>";
			}
		}
	}else{
		print "HTTP ERROR ".$codigoRespuesta."<BR>";
	}
	print "**************************************************************************************************************************<br>";
	$curl = curl_init();
	$authorization = "Authorization: Bearer ".$token;

	curl_setopt_array($curl, array(
	  CURLOPT_URL => 'https://apify.epayco.co/transaction',
	  CURLOPT_RETURNTRANSFER => true,
	  CURLOPT_ENCODING => '',
	  CURLOPT_MAXREDIRS => 10,
	  CURLOPT_TIMEOUT => 0,
	  CURLOPT_FOLLOWLOCATION => true,
	  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	  CURLOPT_CUSTOMREQUEST => 'GET',
	  CURLOPT_POSTFIELDS =>'{
		"filter":{
			"referenceClient":"23060715444520485" 
		}
	}',
	  CURLOPT_HTTPHEADER => array(
	    'Content-Type: application/json',
	    $authorization

	  ),
	));

	$transaction = curl_exec($curl);
	$codigoRespuesta = curl_getinfo($curl, CURLINFO_HTTP_CODE);
	curl_close($curl);
	if($codigoRespuesta === 200){
	
		$transaction = json_decode($transaction, JSON_OBJECT_AS_ARRAY);

		//var_dump($transaction);

		/*print "<br><br>Success : ".$transaction['success']."<br><br>";

		print "<br><br>totalCount : ".$transaction['data']['pagination']['totalCount']."<br><br>";
		*/

		$referencePayco = $transaction['data']['data'][0]['referencePayco'];

		if(empty($transaction['data']['data'][0])){
			print "<br><br>No hay referencia";
			print "<br>status : Iniciada<br><br>";
		}else{

			print "<br><br>referencePayco : ".$referencePayco."<br>";
			print "status : ".$transaction['data']['data'][0]['status']."<br><br>";

			if($transaction['data']['data'][0]['status']!='Abandonada'){

				$curl = curl_init();
				$authorization = "Authorization: Bearer ".$response->token;

				curl_setopt_array($curl, array(
				  CURLOPT_URL => 'https://apify.epayco.co/transaction/detail',
				  CURLOPT_RETURNTRANSFER => true,
				  CURLOPT_ENCODING => '',
				  CURLOPT_MAXREDIRS => 10,
				  CURLOPT_TIMEOUT => 0,
				  CURLOPT_FOLLOWLOCATION => true,
				  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				  CURLOPT_CUSTOMREQUEST => 'GET',
				  CURLOPT_POSTFIELDS =>'{
					"filter":{
						"referencePayco":"'.$referencePayco.'" 
					}
				}',
				  CURLOPT_HTTPHEADER => array(
				    'Content-Type: application/json',
				    $authorization

				  ),
				));

				//"23060715574520485"

				$transaction1 = curl_exec($curl);
				$codigoRespuesta = curl_getinfo($curl, CURLINFO_HTTP_CODE);
				curl_close($curl);
				if($codigoRespuesta === 200){

					$transaction1 = json_decode($transaction1, JSON_OBJECT_AS_ARRAY);

					//var_dump($transaction1);

					print "<br><br>x_cod_response : ".$transaction1['data']['allLogs'][0]['x_cod_response']."<br><br>";

					print "<br>str_det : ".json_encode($transaction1['data']['allLogs'][0]);
				}else{
					print "HTTP ERROR ".$codigoRespuesta."<BR>";
				}
			}else{
				print "<br>str_det : <br><br>";
			}
		}
	}else{
		print "HTTP ERROR ".$codigoRespuesta."<BR>";
	}

}else{
	print "HTTP ERROR ".$codigoRespuesta."<BR>";
}

?>