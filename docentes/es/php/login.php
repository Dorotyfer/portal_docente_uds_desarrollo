<?php
//cargar achivos importantes
require("conexion.php");
require("control_de_variables.php");
include("finish.php");
error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');
function verificar()
{
	$user = isset($_POST['user']) ? $_POST['user'] : '';
	$user = utf8_decode($user);
	$user = preparar_variables($user);
	$pass = isset($_POST['pass']) ? $_POST['pass'] : '';
	$pass = utf8_decode($pass);
	$pass = preparar_variables($pass);
	$navegador = isset($_POST['navegador']) ? $_POST['navegador'] : '';
	$navegador = utf8_decode($navegador);
	$navegador = preparar_variables($navegador);
	login($user,$pass,$navegador);
}
function login($user,$pass,$navegador)
{
	$mysqli=conectar_al_servidor();
	$sql = "SELECT iddatos_docentes FROM datos_docentes WHERE user = ? AND pass = ? AND estado = 'Activo'";
	$stmt = $mysqli->prepare($sql);
	if ( ! $stmt) {
		$message = array("1" => "error");
		exit_($message);
	}
	$stmt->bind_param('ss', $user, $pass);
	if ( ! $stmt->execute()) {
		$message = array("1" => "error");
		exit_($message);
	}
	$stmt->store_result();
	if ($stmt->num_rows > 0) {
		$stmt->bind_result($iduser);
		while ($stmt->fetch()) {
			cargar_datos_de_seguridad($iduser, $navegador);
		}
	} else {
		$message = array("1" => "UI");
		exit_($message);
	}
}

function cargar_datos_de_seguridad($usuario,$nav)
{
	$mysqli=conectar_al_servidor();
	$consulta="DELETE FROM segurida_alumno where id_usuario=?";
	$stmt = $mysqli->prepare($consulta);
	$ss='s';
	$stmt->bind_param($ss,$usuario); 
	if ( ! $stmt->execute()) {
		$message =array("1" => "error");
		exit_($message);
	}
	$id_na = bin2hex(random_bytes(16));
	$consulta="INSERT INTO segurida_alumno (id_usuario,navegador,pass) VALUES(?,?,?)";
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