<?php
//Verificar usuario blue app
function verificar_navegador($usuario,$navegador,$contra)
{
	$mysqli=conectar_al_servidor();
	$stmt = $mysqli->prepare('SELECT count(*) FROM segurida_alumno WHERE id_usuario=? AND pass=? AND navegador=?');
	$ss='sss';
	$stmt->bind_param($ss, $usuario, $contra, $navegador);
	if ( ! $stmt->execute()) {
		echo "Error";
		exit;
	}
	$result = $stmt->get_result();
	$nro_total = $result->fetch_row();
	$valor = $nro_total[0];
	return ($valor == 1) ? "ok" : "no";
}
?>