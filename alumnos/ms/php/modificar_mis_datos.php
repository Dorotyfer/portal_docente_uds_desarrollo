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
	if($operacion=="modificar_acceso_user")
	{
	$accesoedit=$_POST['accesoedit'];
	$accesoedit = utf8_decode($accesoedit);
	preparar_variables($accesoedit);
	modificar_acceso_user($accesoedit,$user);
	}
	if($operacion=="modificar_contrasenha")
	{
	$passedit=$_POST['passedit'];
	$passedit = utf8_decode($passedit);
	preparar_variables($passedit);
	modificar_contrasenha($passedit,$user);
	}
	if($operacion=="modificar_correo_de_recuperacion")
	{
	$correo=$_POST['correo'];
	$correo = utf8_decode($correo);
	preparar_variables($correo);
	modificar_correo_de_recuperacion($correo,$user);
	}
	if($operacion=="modificar_datos_para_factura")
	{
	$tipocontribuyente=$_POST['tipocontribuyente'];
	$tipocontribuyente = utf8_decode($tipocontribuyente);
	preparar_variables($tipocontribuyente);
	$ruc=$_POST['ruc'];
	$ruc = utf8_decode($ruc);
	preparar_variables($ruc);
	$razon_social=$_POST['razon_social'];
	$razon_social = utf8_decode($razon_social);
	preparar_variables($razon_social);
	$direccion=$_POST['direccion'];
	$direccion = utf8_decode($direccion);
	preparar_variables($direccion);
	$correo=$_POST['correo'];
	$correo = utf8_decode($correo);
	preparar_variables($correo);
	modificar_datos_para_factura($tipocontribuyente,$ruc,$razon_social,$direccion,$correo,$user);
	}
	if($operacion=="modificar_imagen_fondo")
	{
	$url_fondo=$_POST['url_fondo'];
	$url_fondo = utf8_decode($url_fondo);
	modificar_imagen_fondo($url_fondo,$user);
	}
	if($operacion=="modificar_tema")
	{
	$tema=$_POST['tema'];
	$tema = utf8_decode($tema);
	modificar_tema($tema,$user);
	}
	if($operacion=="modificar_version")
	{
	$version=$_POST['version'];
	$version = utf8_decode($version);
	modificar_version($version,$user);
	}
	if($operacion=="modificar_ventana")
	{
	modificar_ventana($user);
	}
}

function modificar_acceso_user($accesoedit,$user){


	if($accesoedit=="" || $user==""){
	$message =array("1" => "camposvacio");
	exit_($message);
	}
	$sql_select="Select idcredenciales_alumnos from credenciales_alumnos where iddatos_alumnos_fk!='$user' and usuario='$accesoedit' limit 1";
	$idcredenciales_alumnos=obtener_ultima_id($sql_select,"idcredenciales_alumnos");
	if($idcredenciales_alumnos!=""){
	$message =array("1" => "USER_INCORRETO");
	exit_($message);
	}else{
	$sql_insert_update="Update credenciales_alumnos set usuario='$accesoedit' where  iddatos_alumnos_fk='$user'";
	query_insert_update_delete("",$sql_insert_update,"exito");
	}
}

function modificar_imagen_fondo($url_fondo,$user){
	if($url_fondo=="" || $user==""){
	$message =array("1" => "camposvacio");
	exit_($message);
	}
	$sql_select="Select idapariencia_plataforma_alumno from apariencia_plataforma_alumno where iddatos_alumnos_fk='$user'  limit 1";
	$idapariencia_plataforma_alumno=obtener_ultima_id($sql_select,"idapariencia_plataforma_alumno");
	if($idapariencia_plataforma_alumno==""){
	$sql_insert_update="Insert into apariencia_plataforma_alumno (iddatos_alumnos_fk,url_fondo)
	values('$user','$url_fondo')";
	}else{
	$sql_insert_update="Update apariencia_plataforma_alumno set url_fondo='$url_fondo' where  iddatos_alumnos_fk='$user'";
	}
	query_insert_update_delete("",$sql_insert_update,"exito");
}

function modificar_tema($tema,$user){
	if($tema=="" || $user==""){
	$message =array("1" => "camposvacio");
	exit_($message);
	}
	$sql_select="Select idapariencia_plataforma_alumno from apariencia_plataforma_alumno where iddatos_alumnos_fk='$user'  limit 1";
	$idapariencia_plataforma_alumno=obtener_ultima_id($sql_select,"idapariencia_plataforma_alumno");
	if($idapariencia_plataforma_alumno==""){
	$sql_insert_update="Insert into apariencia_plataforma_alumno (iddatos_alumnos_fk,tema)
	values('$user','$tema')";
	}else{
	$sql_insert_update="Update apariencia_plataforma_alumno set tema='$tema' where  iddatos_alumnos_fk='$user'";
	}
	query_insert_update_delete("",$sql_insert_update,"exito");
}

function modificar_ventana($user){
	if($user==""){
	$message =array("1" => "camposvacio");
	exit_($message);
	}
	$sql_select="Select idapariencia_plataforma_alumno from apariencia_plataforma_alumno where iddatos_alumnos_fk='$user'  limit 1";
	$idapariencia_plataforma_alumno=obtener_ultima_id($sql_select,"idapariencia_plataforma_alumno");
	if($idapariencia_plataforma_alumno==""){
	$sql_insert_update="Insert into apariencia_plataforma_alumno (iddatos_alumnos_fk,ventana_bienvenida)
	values('$user','1')";
	}else{
	$sql_insert_update="Update apariencia_plataforma_alumno set ventana_bienvenida='1' where  iddatos_alumnos_fk='$user'";
	}
	query_insert_update_delete("",$sql_insert_update,"exito");
}

function modificar_version($version,$user){
	if($version=="" || $user==""){
	$message =array("1" => "camposvacio");
	exit_($message);
	}
	$sql_select="Select idapariencia_plataforma_alumno from apariencia_plataforma_alumno where iddatos_alumnos_fk='$user'  limit 1";
	$idapariencia_plataforma_alumno=obtener_ultima_id($sql_select,"idapariencia_plataforma_alumno");
	if($idapariencia_plataforma_alumno==""){
	$sql_insert_update="Insert into apariencia_plataforma_alumno (iddatos_alumnos_fk,version)
	values('$user','$version')";
	}else{
	$sql_insert_update="Update apariencia_plataforma_alumno set version='$version' where  iddatos_alumnos_fk='$user'";
	}
	query_insert_update_delete("",$sql_insert_update,"exito");
}

function modificar_contrasenha($passedit,$user){


	if($passedit=="" || $user==""){
	$message =array("1" => "camposvacio");
	exit_($message);
	}
	$sql_select="Select idcredenciales_alumnos from credenciales_alumnos where iddatos_alumnos_fk!='$user' and contrasenha='$passedit' limit 1";
	$idcredenciales_alumnos=obtener_ultima_id($sql_select,"idcredenciales_alumnos");
	if($idcredenciales_alumnos!=""){
	$message =array("1" => "PASS_INCORRETO");
	exit_($message);
	}else{
	$sql_insert_update="Update credenciales_alumnos set contrasenha='$passedit' where  iddatos_alumnos_fk='$user'";
	query_insert_update_delete("",$sql_insert_update,"exito");
	}
}

function modificar_correo_de_recuperacion($correo,$user){

	if($correo=="" || $user==""){
	$message =array("1" => "camposvacio");
	exit_($message);
	}
	$sql_insert_update="Update credenciales_alumnos set correo_recuperacion='$correo' where  iddatos_alumnos_fk='$user'";
	query_insert_update_delete("",$sql_insert_update,"exito");	
}

function modificar_datos_para_factura($tipocontribuyente,$ruc_ext,$razo_ext,$direccionruc,$correoruc,$user){
	if($tipocontribuyente=="" ||$ruc_ext=="" ||$razo_ext=="" || $direccionruc=="" ||$correoruc=="" || $user==""){
	$message =array("1" => "camposvacio");
	exit_($message);
	}
	$sql_insert_update="Update datos_alumnos set tipocontribuyente='$tipocontribuyente',ruc_ext='$ruc_ext' ,razo_ext='$razo_ext', direccionruc='$direccionruc', correoruc='$correoruc' where iddatos_alumnos='$user'";
	query_insert_update_delete("",$sql_insert_update,"exito");
}


verificar($operacion);
?>