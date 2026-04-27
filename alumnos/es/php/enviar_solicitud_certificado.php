<?php
$operacion = $_POST['funt'];
$operacion = utf8_decode($operacion);


//cargar achivos importantes
require("conexion.php");
include("verificar_navegador.php");
include("insert_update_delete.php");
include("query_select.php");
include("finish.php");
include("control_de_variables.php");
include("wsestadocuenta.php");
include("wsconsultarcalificaciones.php");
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
	if($operacion=="enviar_centificados_de_estudio")
	{
	$idlistado_ofertas_academica_fk=$_POST['idlistado_ofertas_academica_fk'];
    $idlistado_ofertas_academica_fk = utf8_decode($idlistado_ofertas_academica_fk);
	preparar_variables($idlistado_ofertas_academica_fk);
    $idarancelfk=$_POST['idarancelfk'];
    $idarancelfk = utf8_decode($idarancelfk);
	preparar_variables($idarancelfk);
    $titulo_solicitud=$_POST['titulo_solicitud'];
    $titulo_solicitud = utf8_decode($titulo_solicitud);
	preparar_variables($titulo_solicitud);
	enviar_centificados_de_estudio($user,$idlistado_ofertas_academica_fk,$idarancelfk,$titulo_solicitud);
	}
		
}

function enviar_centificados_de_estudio($iddatos_alumnos_fk,$idlistado_ofertas_academica_fk,$idarancelfk,$titulo_solicitud)
{
	if($iddatos_alumnos_fk=="" || $idlistado_ofertas_academica_fk=="" || $idarancelfk=="" || $titulo_solicitud==""){
	$message =array("1" => "camposvacio");
	exit_($message);
	}
	date_default_timezone_set('America/Asuncion');  
	$fecha_inser_edit = date('Y-m-d H:i:sa', time()); 
	$fecha = date('Y-m-d', time()); 
	
	$sql_select= "Select  idsolicitud_certificado from  solicitud_certificados_estudio where iddatos_alumnos_fk='$iddatos_alumnos_fk' and idlistado_ofertas_academica_fk='$idlistado_ofertas_academica_fk' and estadopago='Pendiente' and estado='Activo' limit 1 ";
	$ctrl=obtener_ultima_id($sql_select,"idsolicitud_certificado");	
	
	if($ctrl==""){
	$sql_insert_update="Insert into solicitud_certificados_estudio (titulo_solicitud, fecha, estado_proceso, iddatos_alumnos_fk , idlistado_ofertas_academica_fk, estado, idarancelfk, estadopago, idfacturafk) values 
	('$titulo_solicitud', '$fecha', 'Pendiente', '$iddatos_alumnos_fk', '$idlistado_ofertas_academica_fk', 'Activo', '$idarancelfk', 'Pendiente', '0')";
	query_insert_update_delete("",$sql_insert_update,"Null");
	}
		
	$message =array("1" => "exito");
	exit_($message);
	
}



verificar($operacion);
?>