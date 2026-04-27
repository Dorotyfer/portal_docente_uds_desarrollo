<?php
//cargar achivos importantes
require("conexion.php");
include("insert_update_delete.php");
include("query_select.php");
include("finish.php");
function onload_()
{
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $datos_json = file_get_contents("php://input");
    $datos = json_decode($datos_json, true);
    if ($datos !== null) {
    $resultado = $datos["resultado"][0];
    $pagado = $resultado["pagado"];
    $numero_comprobante_interno = $resultado["numero_comprobante_interno"];
    $ultimo_mensaje_error = $resultado["ultimo_mensaje_error"];
    $forma_pago = $resultado["forma_pago"];
    $fecha_pago = $resultado["fecha_pago"];
    $monto = $resultado["monto"];
    $fecha_maxima_pago = $resultado["fecha_maxima_pago"];
    $hash_pedido = $resultado["hash_pedido"];
    $numero_pedido = $resultado["numero_pedido"];
    $cancelado = $resultado["cancelado"];
    $forma_pago_identificador = $resultado["forma_pago_identificador"];
    $token = $resultado["token"];
    $documento = $resultado["documento"];
    $entorno = $resultado["entorno"];
	//$private_key = 'e6090c92486ae15bf612ae69bdd3ee92';
	$private_key = '16d4a17329d0780b04fb154c228ad3f7';
    if (sha1($private_key . $hash_pedido) === $token) { 
    $datos = [[
    "pagado" =>  $resultado["pagado"],
    "numero_comprobante_interno" => $resultado["numero_comprobante_interno"],
    "ultimo_mensaje_error" => $resultado["ultimo_mensaje_error"],
    "forma_pago" => $resultado["forma_pago"],
    "fecha_pago" => $resultado["fecha_pago"],
    "monto" => $resultado["monto"],
    "fecha_maxima_pago" => $resultado["fecha_maxima_pago"],
    "hash_pedido" => $resultado["hash_pedido"],
    "numero_pedido" => $resultado["numero_pedido"],
    "cancelado" => $resultado["cancelado"],
    "forma_pago_identificador" => $resultado["forma_pago_identificador"],
    "token" =>  $resultado["token"],
    "documento" => $resultado["documento"],
    "entorno" => $resultado["entorno"]
    ]];
	
	/*CONFIMAR PAGO EN EL SISTMA*/
	if($pagado==true){
	$sql_insert_update="Update orden_pedido_pago_par set estado_registro='Activo', estado_pedido='Pendiente', estado_pago='Pagado' where  hash_='$hash_pedido' and estado_pago='Pendiente' ";
	query_insert_update_delete("",$sql_insert_update,"Null");
	}
	
    $json = json_encode($datos);
    header('Content-Type: application/json');
    echo $json;
    }else{
    echo "Token incorrecto";   
    }
    }else {
    echo "Error al decodificar el JSON.";
    }
    
    } else {
    echo "Error de la solicitud POST.";
    }
    exit;
}

onload_();
?>