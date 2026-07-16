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
	if($operacion=="enviar_reclamos_academicos")
	{
	$tiporeclamo=$_POST['tiporeclamo'];
    $tiporeclamo = utf8_decode($tiporeclamo);
	preparar_variables($tiporeclamo);
	$idcarrera=$_POST['idcarrera'];
    $idcarrera = utf8_decode($idcarrera);
	preparar_variables($idcarrera);
	$totalregistro=$_POST['totalregistro'];
    $totalregistro = utf8_decode($totalregistro);
	preparar_variables($totalregistro);
	$observacion=$_POST['observacion'];
    $observacion = utf8_decode($observacion);
	preparar_variables($observacion);
	$user=$_POST['useru'];
	enviar_reclamos_academicos($tiporeclamo,$idcarrera,$totalregistro,$observacion,$user);
	}
	
	if($operacion=="enviar_reclamos_academicos_ampliacion")
	{
	$idcarrera=$_POST['idcarrera'];
    $idcarrera = utf8_decode($idcarrera);
	preparar_variables($idcarrera);
	$totalregistro=$_POST['totalregistro'];
    $totalregistro = utf8_decode($totalregistro);
	preparar_variables($totalregistro);
	$observacion=$_POST['observacion'];
    $observacion = utf8_decode($observacion);
	preparar_variables($observacion);
	$user=$_POST['useru'];
	enviar_reclamos_academicos_ampliacion($idcarrera,$totalregistro,$observacion,$user);
	}
	
}

function enviar_reclamos_academicos($tipo_reclamo,$id_ofertas_academica_fk,$totalregistro,$observacion,$iddatos_alumnos_fk)
{
	if($tipo_reclamo=="" || $id_ofertas_academica_fk==""){
	$message =array("1" => "camposvacio");
	exit_($message);
	}
	date_default_timezone_set('America/Asuncion');  
	$fecha = date('Y-m-d', time()); 
	
	
	$control=0;		
	while($control<$totalregistro){
	
	$idlistado_catedras_fk=$_POST['idcatedra_'.$control];
	$idlistado_catedras_fk = utf8_decode($idlistado_catedras_fk);
	
	$anho=$_POST['anho_'.$control];
	$anho = utf8_decode($anho);
	
	$curso=$_POST['curso_'.$control];
	$curso = utf8_decode($curso);
	
	$sql_select="Select idsucursalesfk from matriculacion mt inner join ofertas_academicas_disponibles oft on oft.idofertas_disponibles=mt.idofertas_disponibles_fk
	where oft.ofertas_academica_fk='$id_ofertas_academica_fk' and mt.iddatos_alumnos_fk='$iddatos_alumnos_fk'  and oft.anho='$anho' and oft.curso='$curso' limit 1";
	$id_sucursal_fk=obtener_ultima_id($sql_select,"idsucursalesfk");	
			
	
	$sql_select="Select idreclamosacademicos from reclamos_academicos_calificaciones where  estado_tarea!='Sin-Entrega' and tipo_reclamo='$tipo_reclamo' and iddatos_alumnos_fk='$iddatos_alumnos_fk' and idlistado_catedras_fk='$idlistado_catedras_fk' and anho='$anho' and curso='$curso' limit 1";
	
	$idreclamosacademicos=obtener_ultima_id($sql_select,"idreclamosacademicos");
	if($idreclamosacademicos==""){
	$sql_insert_update="Insert into reclamos_academicos_calificaciones (tipo_reclamo, curso, anho, observacion, id_ofertas_academica_fk, iddatos_alumnos_fk, idlistado_catedras_fk, estado_tarea, estado_comunicacion, estado_sincronizacion, fecha_envio,id_sucursal_fk)
	values('$tipo_reclamo', '$curso', '$anho', '$observacion', '$id_ofertas_academica_fk', '$iddatos_alumnos_fk', '$idlistado_catedras_fk' , 'Pendiente', 'Pendiente', 'Pendiente', '$fecha', '$id_sucursal_fk')";
	query_insert_update_delete("",$sql_insert_update,"Null");
	}
	$control=$control+1;
	}
	
	
	$message =array("1" => "exito");
	exit_($message);
	
	
}

function enviar_reclamos_academicos_ampliacion($id_ofertas_academica_fk,$totalregistro,$observacion,$iddatos_alumnos_fk)
{
	if($id_ofertas_academica_fk==""){
	$message =array("1" => "camposvacio");
	exit_($message);
	}
	date_default_timezone_set('America/Asuncion');  
	$fecha = date('Y-m-d', time()); 
	
	
	
	$control=0;		
	while($control<$totalregistro){
	
	$idlistado_catedras_fk=$_POST['idcatedra_'.$control];
	$idlistado_catedras_fk = utf8_decode($idlistado_catedras_fk);
	
	$anho=$_POST['anho_'.$control];
	$anho = utf8_decode($anho);
	
	$curso=$_POST['curso_'.$control];
	$curso = utf8_decode($curso);
	
	$sql_select="Select idsucursalesfk from matriculacion mt inner join ofertas_academicas_disponibles oft on oft.idofertas_disponibles=mt.idofertas_disponibles_fk
	where oft.ofertas_academica_fk='$id_ofertas_academica_fk' and mt.iddatos_alumnos_fk='$iddatos_alumnos_fk'  and oft.anho='$anho' and oft.curso='$curso' limit 1";
	$id_sucursal_fk=obtener_ultima_id($sql_select,"idsucursalesfk");	
	
	
	$sql_select="Select idreclamosampliacion from reclamos_academicos_ampliacion where  iddatos_alumnos_fk='$iddatos_alumnos_fk' and idlistado_catedras_fk='$idlistado_catedras_fk' and anho='$anho' and curso='$curso' limit 1";
	$idreclamosampliacion=obtener_ultima_id($sql_select,"idreclamosampliacion");
	if($idreclamosampliacion==""){
	$sql_insert_update="Insert into reclamos_academicos_ampliacion (tipo_reclamo, curso, anho, observacion, id_ofertas_academica_fk, iddatos_alumnos_fk, idlistado_catedras_fk, estado_tarea, estado_comunicacion, fecha_envio,id_sucursal_fk)
	values('Solicitud de Ampliacion', '$curso', '$anho', '$observacion', '$id_ofertas_academica_fk', '$iddatos_alumnos_fk', '$idlistado_catedras_fk' , 'Pendiente', 'Pendiente', '$fecha', '$id_sucursal_fk')";
	query_insert_update_delete("",$sql_insert_update,"Null");
	}
	$control=$control+1;
	}
	
	
	$message =array("1" => "exito");
	exit_($message);
}





verificar($operacion);
?>