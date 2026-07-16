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
	
	$user=$_POST['user'];
    $user = utf8_decode($user);
	preparar_variables($user);
	$pass=$_POST['pass'];	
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
	if($operacion=="obtener_formas_de_pago")
	{
	obtener_formas_de_pago();
	}
	
}

function obtener_formas_de_pago(){
	/*<option value=''>::Seleccionar::</option>
	<option value='9'>Bancard - Tarjetas de crédito/débito</option>
	<option value='1'>Procard - Tarjetas de crédito/débito</option>
	<option value='2'>Aqui Pago</option>
	<option value='3'>Pago Express</option>
	<option value='10'>Tigo Money </option>
	<option value='11'>Transferencia Bancaria </option>
	<option value='12'>Billetera Personal</option>
	<option value='18'>Zimple</option>
	<option value='20'>Wally</option>
	<option value='22'>Wepa</option>
	<option value='23'>Giros Claro</option>
	<option value='24'>Pago Qr</option>
	<option value='25'>PIX</option>*/
	$pagina="<option value=''>::Seleccionar::</option>";
	// URL de la pasarela de pagos
	$gateway_url = 'https://api.pagopar.com/api/forma-pago/1.1/traer/';
	//$key_privado = 'e6090c92486ae15bf612ae69bdd3ee92';
	$key_privado = '16d4a17329d0780b04fb154c228ad3f7';
	//$key_publico = '8386e15c4eb8b02b54bec0d31fbab48d';
	$key_publico = 'b8fc2c5306e5ce060ff980a1f3ed5355';
	$token=sha1($key_privado.'FORMA-PAGO');
	// Datos de la transacción en formato JSON
	$json_data = '{
	"token": "'.$token.'",
    "token_publico": "'.$key_publico.'"
	}';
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
	$pagina="";
	}
	curl_close($ch);
	$data = json_decode($response, true);
	if ($data && $data['respuesta']) {
    $resultados = $data['resultado'];
    foreach ($resultados as $resultado) {
	$forma_pago = $resultado['forma_pago'];
	$titulo = $resultado['titulo'];
	$descripcion = $resultado['descripcion'];
	$monto_minimo = $resultado['monto_minimo'];
	$porcentaje_comision = $resultado['porcentaje_comision'];
	if($forma_pago!="11"){
	$pagina.="<option id='$porcentaje_comision' name='$monto_minimo' value='$forma_pago'>".$titulo."</option>";
	}else{
	$user=$_POST['user']; 
	if($user=="5147"){
	$pagina.="<option id='$porcentaje_comision' name='$monto_minimo' value='$forma_pago'>".$titulo."</option>";   
	}
    }
	} 
	} else {
	$pagina="";
	}
	$message =array("1" => "exito","2" =>$pagina,"3"=>1);
	exit_($message);
}

verificar($operacion);
?>