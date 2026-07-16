<?php
header("Access-Control-Allow-Origin: *");

function obtener_token_code100(){
	// Datos de la transacción en formato JSON
	$json_data = '{
	"ruc": "80016956",
    "password": "ABC#80016956"
	}';	
	// URL
	$gateway_url = 'https://dev03.mdware.futura100.com.py/api/autenticate';
	// Configurar la solicitud cURL
	$ch = curl_init($gateway_url);
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
	curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Solo para pruebas, no recomendado para producción
	$response = curl_exec($ch);
	if (curl_errno($ch)) {
	$message =array("1" => "ERROR_CODE_100","2" =>curl_error($ch));
	exit_($message);
	}
	curl_close($ch);
	$data = json_decode($response, true);
	$token = $data['token'];
	return $token;
	
}

function consultar_kude_factura($estab_,$expede_,$nrosecuen_,$token){
	// Datos de la transacción en formato JSON
	$json_data = '{
	"tipOpe":"4",
	"dEst":"'.$estab_.'",
	"dPunExp":"'.$expede_.'",
	"dNumDoc":"'.$nrosecuen_.'",
	"tipoDoc":"FE"
	}';
	// URL
	$gateway_url = 'https://dev03.mdware.futura100.com.py/api/operation/';
	// Configurar la solicitud cURL
	$token = "Bearer " . $token;
	$headers = [
    'Content-Type: application/json',
    'Authorization:'.$token
	];
	$ch = curl_init($gateway_url);
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
	curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Solo para pruebas, no recomendado para producción
	$response = curl_exec($ch);
	if (curl_errno($ch)) {
	$message =array("1" => "ERROR_CODE_100","2" =>curl_error($ch));
	exit_($message);
	}
	curl_close($ch);
	return $response;	
}


?>