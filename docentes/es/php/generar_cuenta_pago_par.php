<?php
$operacion = $_POST['funt'];
$operacion = utf8_decode($operacion);


//cargar achivos importantes
require("conexion.php");
include("verificar_navegador.php");
include("insert_update_delete.php");
include("query_select.php");
include("finish.php");
include("quitarseparadormiles.php");
include("wsdescuentosasignados.php");
include("control_de_variables.php");
function verificar($operacion)
{
	
	$user=$_POST['useru'];
    $user = utf8_decode($user);
	preparar_variables($user);
	$pass=$_POST['passu'];	
	$pass = str_replace("=","+",$pass);
	preparar_variables($pass);
	$navegador=$_POST['navegador'];
	$navegador = utf8_decode($navegador);
	preparar_variables($navegador);
	$resp=verificar_navegador($user,$navegador,$pass);
	if($resp!="ok"){
	$informacion =array("1" => "UI");
	echo json_encode($informacion);	
	exit;
	}
	if($operacion=="generar_cuenta_pago_par")
	{
	$monto=$_POST['monto'];
	preparar_variables($monto);
	$descuento=$_POST['descuento'];
	$descuento=quitarseparadormiles($descuento);
	preparar_variables($descuento);
	$total=$_POST['total'];
	preparar_variables($total);
	$porcentaje=$_POST['porcentaje'];
	preparar_variables($porcentaje);
	$idmatricula=$_POST['idmatricula'];
	$idmatricula = utf8_decode($idmatricula);
	preparar_variables($idmatricula);
	$idarancel=$_POST['idarancel'];
	$idarancel = utf8_decode($idarancel);
	preparar_variables($idarancel);
	$descripcion=$_POST['descripcion'];
	//$descripcion = utf8_decode($descripcion);
	preparar_variables($descripcion);
	$metodopago=$_POST['metodopago'];
	$metodopago = utf8_decode($metodopago);
	preparar_variables($metodopago);
	$idFormaPago=$_POST['idFormaPago'];
	$idFormaPago = utf8_decode($idFormaPago);
	preparar_variables($idFormaPago);
	$idsolicitudevaluacion=$_POST['idsolicitudevaluacion'];
	$idsolicitudevaluacion = utf8_decode($idsolicitudevaluacion);
	preparar_variables($idsolicitudevaluacion);
	$tipodescuentoalumno=$_POST['tipodescuentoalumno'];
	$tipodescuentoalumno = utf8_decode($tipodescuentoalumno);
	preparar_variables($tipodescuentoalumno);
	$idlistadocatedra=$_POST['idlistadocatedra'];
	$idlistadocatedra = utf8_decode($idlistadocatedra);
	preparar_variables($idlistadocatedra);
	generar_cuenta_pago_par($monto,$descuento,$total,$porcentaje,$idmatricula,$idarancel,$descripcion,$metodopago,$idFormaPago,$idsolicitudevaluacion,$tipodescuentoalumno,$idlistadocatedra);
	}
	
}

function generar_cuenta_pago_par($monto,$descuento,$total,$porcentaje,$idmatricula,$idarancel,$descripcion,$metodopago,$idFormaPago,$idsolicitudevaluacion,$tipodescuento,$idlistadocatedra){
	$iddescuentoasignado="";
		
	$data_=obtener_datos_del_alumno($idmatricula);
		
	if($monto=="" || $total=="" || $porcentaje=="" || $idmatricula=="" || $idarancel=="" || $descripcion=="" ){
	$message =array("1" => "camposvacio");
	exit_($message);
	}
	
	control_estado_pre_inscripto($idmatricula);
	
	$datadescuento=obtener_datos_arancel_descuento($idmatricula,$idarancel,$total,$monto,"2");
	if($datadescuento["idlistado_descuentos"]!=""){
	$iddescuentoasignado=$datadescuento["idlistado_descuentos"];
	$tipodescuento="Personal";
	}else{
	$datadescuento=obtener_datos_descuento_general_arancel($idarancel,$total,$monto,"2");	
	if($datadescuento["iddescuento_asignado"]!=""){
	$iddescuentoasignado=$datadescuento["iddescuento_asignado"];
	$tipodescuento="General";	
	}
	}		
		
	date_default_timezone_set('America/Asuncion');  
	$fecha_inser_edit = date('Y-m-d H:i:sa', time()); 
	$fecha = date('Y-m-d', time()); 
	$fechavencimiento = date('Y-m-d 00:00:00', time()); 
	$comision=$total-$monto;
  
	$sql_insert_update="Insert into orden_pedido_pago_par (fecha, estado_registro, estado_pedido, monto, comisionpor, comision, total, descripcion , idmatriculacionfk, idarancelesfk, fechainser , fechavencimiento, metodopago,estado_pago,iddescuentofk,descuentoaplicado,idsolicitudevaluacion,tipodescuento,idlistadocatedraepa)
	values('$fecha', 'En curso', 'En curso', '$monto', '$porcentaje', '$comision', '$total', '$descripcion', '$idmatricula', '$idarancel', '$fecha_inser_edit' , '$fechavencimiento','$metodopago','Pendiente','$iddescuentoasignado','$descuento','$idsolicitudevaluacion','$tipodescuento','$idlistadocatedra')";
	query_insert_update_delete("",$sql_insert_update,"Null");
	$sql_select="Select idorden_pedido_pago_par from orden_pedido_pago_par order by idorden_pedido_pago_par desc limit 1";
	$idorden_pedido_pago_par=obtener_ultima_id($sql_select,"idorden_pedido_pago_par");
	//$key_privado = 'e6090c92486ae15bf612ae69bdd3ee92';
	$key_privado = '16d4a17329d0780b04fb154c228ad3f7';
	//$key_publico = '8386e15c4eb8b02b54bec0d31fbab48d';
	$key_publico = 'b8fc2c5306e5ce060ff980a1f3ed5355';
	$pedido = $idorden_pedido_pago_par+3;
	$monto = $total;
	$token = sha1($key_privado . $pedido . strval(floatval($monto)));
	// URL de la pasarela de pagos
	$gateway_url = 'https://api.pagopar.com/api/comercios/2.0/iniciar-transaccion';
	// Datos de la transacción en formato JSON
	$json_data = '{"token": "'.$token.'",
	"comprador": {
    "ruc": "'.$data_["documento"].'",
    "email": "'.$data_["correo"].'",
    "ciudad": "'.$data_["ciudad"].'",
    "nombre": "'.$data_["nombre_apellido"].'",
    "telefono": "'.$data_["telef"].'",
    "direccion": "",
    "documento": "'.$data_["documento"].'",
    "coordenadas": "",
    "razon_social": "'.$data_["nombre_apellido"].'",
    "tipo_documento": "CI",
	"direccion_referencia": null
	},
	"public_key": "'.$key_publico.'",
	"monto_total": "'.$monto.'",
	"tipo_pedido": "VENTA-COMERCIO",
	"compras_items": [
	{
	"ciudad": "1",
	"nombre": "'.$descripcion.'",
	"cantidad": 1,
	"categoria": "909",
	"public_key": "'.$key_publico.'",
	"url_imagen": "https://aed.com.py/sistema-uds-virtual/src/logoaed.jpeg",
	"descripcion": "'.$descripcion.'",
	"id_producto": "'.$idarancel.'",
	"precio_total": '.$monto.',
	"vendedor_telefono": "",
	"vendedor_direccion": "",
	"vendedor_direccion_referencia": "",
    "vendedor_direccion_coordenadas": ""
	}
	],
	"fecha_maxima_pago": "'.$fecha.' 16:30:00",
	"id_pedido_comercio": "'.$pedido.'",
	"descripcion_resumen": "",
	"forma_pago": "'.$idFormaPago.'"}';
	
	// Configurar la solicitud cURL
	$ch = curl_init($gateway_url);
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
	curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Solo para pruebas, no recomendado para producción
	$response = curl_exec($ch);
	if (curl_errno($ch)) {
   $error_=curl_error($ch);
   $sql_insert_update="Update orden_pedido_pago_par set estado_registro='Inactivo', response='$error_',estado_pedido='Anulado',estado_pago='Anulado' where  idorden_pedido_pago_par='$idorden_pedido_pago_par'";
	query_insert_update_delete("",$sql_insert_update,"Null");
	$message =array("1" => "ERROR_PAGOPAR","2" =>curl_error($ch));
	exit_($message);
	}
	curl_close($ch);
	$array_data = explode(",", $response);
	$data = $array_data["0"];
	$pedido = $array_data["1"];
	 
	$json_response = $response;
	$response_array = json_decode($json_response, true);
	if ($response_array !== null && isset($response_array['respuesta']) && $response_array['respuesta'] === true) {
    $resultados = $response_array['resultado'];
    foreach ($resultados as $resultado) {
    $data = $resultado['data'];
    $pedido = $resultado['pedido'];
	$sql_insert_update="Update orden_pedido_pago_par set estado_registro='Activo', response='$response', idpedidopagopar='$pedido', hash_='$data',estado_pedido='Pendiente' where  idorden_pedido_pago_par='$idorden_pedido_pago_par'";
	query_insert_update_delete("",$sql_insert_update,"Null");
	$message =array("1" => "exito","2" =>$data);
	exit_($message);
    }
	} else {
     $sql_insert_update="Update orden_pedido_pago_par set estado_registro='Inactivo', response='erro json ',estado_pedido='Anulado',estado_pago='Anulado' where  idorden_pedido_pago_par='$idorden_pedido_pago_par'";
	query_insert_update_delete("",$sql_insert_update,"Null");
	$message =array("1" => "ERROR_PAGOPAR","2" =>$json_response);
	exit_($message);
	}
	
	$message =array("1" => "exito","2" =>$data);
	exit_($message);
}


function control_estado_pre_inscripto($idmatriculacion){
	date_default_timezone_set('America/Asuncion');  
	$fecha_inser_edit = date('Y-m-d H:i:sa', time()); 
	$query_= "Select  mtr.idmatriculacion
	from matriculacion mtr 
	where mtr.estado='Activo' and mtr.estadoacademico='Pre-Inscripto'  and  mtr.idmatriculacion='".$idmatriculacion."' ";
	$control=query_select_atributo_return_($query_,"idmatriculacion");
	if($control!=""){
	$sql_insert_update="Update matriculacion set fechainser='".$fecha_inser_edit."' where  idmatriculacion='".$idmatriculacion."'";
	query_insert_update_delete("",$sql_insert_update,"Null");
	}
}


function obtener_datos_del_alumno($idmatriculacion){
	$sql_select="Select dta.iddatos_alumnos, dta.documento, dta.nombre, dta.apellido, dta.telef, dta.correo, dta.direccion, dta.nacionalidad, dta.estado, dta.whatsapp , dta.ciudad ,dta.colegio_procedencia ,dta.genero ,dta.estado_civil ,dta.fecha_nacimiento ,dta.lugar_nacimiento, oftr.codigomoodle
	from matriculacion mtr inner join datos_alumnos dta on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	where mtr.estado='Activo' and mtr.idmatriculacion='$idmatriculacion' limit 1 ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= 1;
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$data_["iddatos_alumnos"]=$valor['iddatos_alumnos'];
	$data_["documento"]=utf8_encode($valor['documento']);
	$data_["nombre"]=utf8_encode($valor['nombre']);
	$data_["apellido"]=utf8_encode($valor['apellido']);
	$data_["nombre_apellido"]=$data_["nombre"]." ".$data_["apellido"];
	$data_["telef"]=utf8_encode($valor['telef']);
	$data_["correo"]=utf8_encode($valor['correo']);
	$data_["direccion"]=utf8_encode($valor['direccion']);
	$data_["nacionalidad"]=utf8_encode($valor['nacionalidad']);
	$data_["estado"]=utf8_encode($valor['estado']);
	$data_["whatsapp"]=utf8_encode($valor['whatsapp']);
	$data_["ciudad"]=utf8_encode($valor['ciudad']);
	$data_["colegio_procedencia"]=utf8_encode($valor['colegio_procedencia']);
	$data_["genero"]=utf8_encode($valor['genero']);
	$data_["estado_civil"]=utf8_encode($valor['estado_civil']);
	$data_["fecha_nacimiento"]=utf8_encode($valor['fecha_nacimiento']);
	$data_["fecha_nacimiento"]=utf8_encode($valor['fecha_nacimiento']);
	$data_["codigomoodle"]=utf8_encode($valor['codigomoodle']);
	}
	}
	return $data_;
}


verificar($operacion);
?>