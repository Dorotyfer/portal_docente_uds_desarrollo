<?php
//cargar achivos importantes
require("conexion.php");
require("control_de_variables.php");
include("finish.php");
function verificar()
{
	$user=$_POST['user'];
	$user = utf8_decode($user);
	preparar_variables($user);
	$pass=$_POST['pass'];
	$pass = utf8_decode($pass);
	preparar_variables($pass);
	$navegador=$_POST['navegador'];
	$navegador = utf8_decode($navegador);
	preparar_variables($navegador);
	login($user,$pass,$navegador);
}
function login($user,$pass,$navegador)
{
	$mysqli=conectar_al_servidor();
	$pagina='';
	$sql= "Select cr.iddatos_alumnos_fk from credenciales_alumnos cr inner join datos_alumnos dta on dta.iddatos_alumnos=cr.iddatos_alumnos_fk where  cr.usuario='$user' and cr.contrasenha='$pass' and dta.estado='Activo' ";
	$stmt = $mysqli->prepare($sql);
	if ( ! $stmt->execute()) {
	$message =array("1" => "error");
	exit_($message);
	}
	$result = $stmt->get_result();
	$valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$iduser=$valor['iddatos_alumnos_fk'];
	cargar_datos_de_seguridad($iduser,$navegador);
	}
	}else{
	$message =array("1" => "UI");
	exit_($message);
	}
}

function cargar_datos_de_seguridad($usuario,$nav)
{
	$id_na = rand(100,5000);
	$mysqli=conectar_al_servidor();
	$consulta="DELETE FROM segurida_alumno where id_usuario=?";
	$stmt = $mysqli->prepare($consulta);
	$ss='s';
	$stmt->bind_param($ss,$usuario); 
	if ( ! $stmt->execute()) {
	$message =array("1" => "error");
	exit_($message);
	}
	$id_na=base64_encode($id_na);
	$id_na = str_replace("=","+",$id_na); 	
	$consulta="Insert into segurida_alumno (id_usuario,navegador,pass) values(?,?,?)";
	$stmt = $mysqli->prepare($consulta);
	$ss='sss';
	$stmt->bind_param($ss,$usuario,$nav,$id_na); 
	if ( ! $stmt->execute()) {
	$message =array("1" => "error");
	exit_($message);
	}
	$message =array("1" => "exito", "2" => $id_na, "3" => $usuario);
	exit_($message);
}




verificar();
?>