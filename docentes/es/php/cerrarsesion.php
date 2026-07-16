<?php


//cargar achivos importantes
require("conexion.php");
include("insert_update_delete.php");
include("finish.php");
include("control_de_variables.php");
function cerrar_sesion()
{
	$user=$_POST['useru'];
	$user = utf8_decode($user);
	preparar_variables($user);
	$sql_insert_update="DELETE FROM segurida_alumno where id_usuario='$user'";
	query_insert_update_delete("",$sql_insert_update,"exito");
}

cerrar_sesion();
?>