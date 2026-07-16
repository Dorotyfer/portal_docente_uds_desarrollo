<?php
//cargar achivos importantes
require("conexion.php");
include("insert_update_delete.php");
include("query_select.php");
include("finish.php");
function onload_()
{
	$hash=$_GET['hash'];
	//$token_privado = 'e6090c92486ae15bf612ae69bdd3ee92';
	$token_privado = '16d4a17329d0780b04fb154c228ad3f7';
	//$token_publico = '8386e15c4eb8b02b54bec0d31fbab48d';
	$token_publico = 'b8fc2c5306e5ce060ff980a1f3ed5355';
	$token = sha1($token_privado."CONSULTA");
	$gateway_url = 'https://api.pagopar.com/api/pedidos/1.1/traer';
	$json_data = '{"hash_pedido": "'.$hash.'",
	"token": "'.$token.'",
	"token_publico": "'.$token_publico.'"
	}';
	$ch = curl_init($gateway_url);
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
	curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	$response = curl_exec($ch);
	if (curl_errno($ch)) {
    $error_=curl_error($ch);
	$message =array("1" => "ERROR","2" =>curl_error($ch));
	exit_($message);
	}
	curl_close($ch);
	$data = json_decode($response, true);
    if ($data !== null) {
    $respuesta = $data['respuesta'];
    $resultado = $data['resultado'];
    foreach ($resultado as $pedido) {
    $pagado = $pedido['pagado'];
    $forma_pago = $pedido['forma_pago'];
    $fecha_pago = $pedido['fecha_pago'];
    $monto = $pedido['monto'];
    $fecha_maxima_pago = $pedido['fecha_maxima_pago'];
    $hash_pedido = $pedido['hash_pedido'];
    $numero_pedido = $pedido['numero_pedido'];
    $cancelado = $pedido['cancelado'];
    $forma_pago_identificador = $pedido['forma_pago_identificador'];
    $token = $pedido['token'];
    $mensaje_resultado_pago = $pedido['mensaje_resultado_pago'];
    $titulo = $mensaje_resultado_pago['titulo'];
	$descripcion = $mensaje_resultado_pago['descripcion'];
	$estadopago=($pagado ? "Pagado" : "Pendiente");
	
	/*CONFIMAR PAGO EN EL SISTMA*/
	if($pagado==true){
	$sql_insert_update="Update orden_pedido_pago_par set estado_registro='Activo', estado_pedido='Pendiente', estado_pago='Pagado' where  hash_='$hash_pedido' and estado_pago='Pendiente' ";
	query_insert_update_delete("",$sql_insert_update,"Null");
	}
    create_pagina_($forma_pago,$numero_pedido,$fecha_maxima_pago,$estadopago,$monto,$descripcion);
    }
    } else {
    $message =array("1" => "ERROR_PAGOPAR","2" =>"");
	exit_($message);
    }
}

function create_pagina_($metodopago,$NroPedido,$FechaVencimiento,$Estado_pago,$monto,$descripcion){
	$pagina="
	<title>AED-UDS</title>
	<meta name='viewport' content='width=device-width,user-scalable=no,initial-scale=1,minimun-scalable=1,maximun-scalable=1' />
	<link rel='shortcut icon' href='logoaed.jpeg' type='image/jpeg'>
	<link rel='stylesheet' href='css_info.css' />
	<div class='divPrincipal' style='background-image:url(fondo_sistema.jpg)'><div class='divCuerpo'><img class='imgcabecera' src='logoaed.jpeg' />
	<p class='Ptitulo1'>Seleccionaste el Metodo de Pago:  <b>".$metodopago."</b></p>
	<p class='Ptitulo1'>N° de Pedido:  <b> ".number_format($NroPedido,'0',',','.')." </b></p>
	<p class='Ptitulo1'>Fecha Límite de Pago:  <b>".$FechaVencimiento."</b></p>
	<p class='Ptitulo1'>Estado de pago :  <b>".$Estado_pago."</b></p>
	<p class='Ptitulo1'>Monto : <b>".number_format($monto,'0',',','.')." Gs.</b></p>
	<p class='Ptitulo1'>Obs. :  ".$descripcion."</p></div>
	</div>";
	echo $pagina;
	exit;
}


onload_();
?>