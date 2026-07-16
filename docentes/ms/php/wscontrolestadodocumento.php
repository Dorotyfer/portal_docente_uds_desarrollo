<?php


function cambiar_estado_documento_grado($idAlumnoFk){
	
	$sql_select= "Select  dp.iddocumentos_alumno_grado, dp.copia_ci_autenticado, dp.certif_estudio_bachiller, dp.fecha_culminacion_bachiller, dp.nombre_colegio, dp.certif_estudio_grado_preg_1, dp.nombre_ies_1, dp.denominacion_carrera_1, dp.certif_estudio_grado_preg_2, dp.nombre_ies_2, dp.denominacion_carrera_2, dp.contrato_matriculacion, dp.contrato_matriculacion_condicional, dp.solicitud_preincripcion, dp.solicitud_inscripcion, dp.estado_documento, dp.insertadopor, dp.fechainsert, dp.editadopor, dp.fechaedit, dp.iddatos_alumnos_fk, dp.ultima_actualizacion, dta.tipodedocumentoentrega
	from documentos_alumno_grado dp inner join datos_alumnos dta on dta.iddatos_alumnos=dp.iddatos_alumnos_fk
	where dp.iddatos_alumnos_fk='$idAlumnoFk' limit 1 ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
		
	$iddocumentos_alumno_grado=$valor['iddocumentos_alumno_grado'];
	$copia_ci_autenticado=utf8_encode($valor['copia_ci_autenticado']);
	$certif_estudio_bachiller=utf8_encode($valor['certif_estudio_bachiller']);
	$fecha_culminacion_bachiller=utf8_encode($valor['fecha_culminacion_bachiller']);
	$nombre_colegio=utf8_encode($valor['nombre_colegio']);
	$certif_estudio_grado_preg_1=utf8_encode($valor['certif_estudio_grado_preg_1']);
	$nombre_ies_1=utf8_encode($valor['nombre_ies_1']);
	$denominacion_carrera_1=utf8_encode($valor['denominacion_carrera_1']);
	$certif_estudio_grado_preg_2=utf8_encode($valor['certif_estudio_grado_preg_2']);
	$nombre_ies_2=utf8_encode($valor['nombre_ies_2']);
	$denominacion_carrera_2=utf8_encode($valor['denominacion_carrera_2']);
	$contrato_matriculacion=utf8_encode($valor['contrato_matriculacion']);
	$contrato_matriculacion_condicional=utf8_encode($valor['contrato_matriculacion_condicional']);
	$solicitud_preincripcion=utf8_encode($valor['solicitud_preincripcion']);
	$solicitud_inscripcion=utf8_encode($valor['solicitud_inscripcion']);
	$estado_documento=utf8_encode($valor['estado_documento']);
	$ultima_actualizacion=utf8_encode($valor['ultima_actualizacion']);
	$tipodedocumentoentrega=utf8_encode($valor['tipodedocumentoentrega']);
	
	$estado_documento="Completo";
	
	if($copia_ci_autenticado!="Si"){
	$estado_documento="Incompleto";	
	}
	if($certif_estudio_bachiller!="Si-Legalizado" && $certif_estudio_bachiller!="Si-Copia Autenticada" && $certif_estudio_bachiller!="Si-Original" ){
	$estado_documento="Incompleto";	
	}
	
	if($tipodedocumentoentrega=="Convalidado"){
	if($certif_estudio_grado_preg_1!="No es necesario" && $certif_estudio_grado_preg_1!="Si-Legalizado" && $certif_estudio_grado_preg_1!="Si-Copia Autenticada" && $certif_estudio_grado_preg_1!="Si-Original" ){
	$estado_documento="Incompleto";	
	}	
	if($contrato_matriculacion_condicional!="Si" && $contrato_matriculacion_condicional!="No es necesario"){
	$estado_documento="Incompleto";	
	}
	}
	if($fecha_culminacion_bachiller==""){
	$estado_documento="Incompleto";	
	}
	if($contrato_matriculacion!="Si"){
	$estado_documento="Incompleto";	
	}
	if($solicitud_preincripcion!="Si"){
	//$estado_documento="Incompleto";	
	}
	if($solicitud_inscripcion!="Si"){
	$estado_documento="Incompleto";	
	}
	
	$sql_insert_update=" update documentos_alumno_grado set estado_documento='$estado_documento'
	where iddocumentos_alumno_grado='$iddocumentos_alumno_grado' 
	";	
	query_insert_update_delete("",$sql_insert_update,"Null"); 

	}
	}
		
}



function cambiar_estado_documento_posgrado($idAlumnoFk){
	

	$sql_select= "Select  iddocumentos_alumno_posgrado,  copia_ci_autenticado, certif_estudio_grado_preg_1, nombre_ies_1, denominacion_carrera_1, contrato_matriculacion, contrato_matriculacion_condicional, solicitud_preincripcion, solicitud_inscripcion, estado_documento, ultima_actualizacion, copia_titulo_grado
	from documentos_alumno_posgrado
	where iddatos_alumnos_fk='$idAlumnoFk' limit 1 ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
		
	$iddocumentos_alumno_posgrado=$valor['iddocumentos_alumno_posgrado'];
	$copia_ci_autenticado=utf8_encode($valor['copia_ci_autenticado']);
	$certif_estudio_grado_preg_1=utf8_encode($valor['certif_estudio_grado_preg_1']);
	$nombre_ies_1=utf8_encode($valor['nombre_ies_1']);
	$denominacion_carrera_1=utf8_encode($valor['denominacion_carrera_1']);
	$contrato_matriculacion=utf8_encode($valor['contrato_matriculacion']);
	$contrato_matriculacion_condicional=utf8_encode($valor['contrato_matriculacion_condicional']);
	$solicitud_preincripcion=utf8_encode($valor['solicitud_preincripcion']);
	$solicitud_inscripcion=utf8_encode($valor['solicitud_inscripcion']);
	$estado_documento=utf8_encode($valor['estado_documento']);
	$ultima_actualizacion=utf8_encode($valor['ultima_actualizacion']);
	$copia_titulo_grado=utf8_encode($valor['copia_titulo_grado']);
	
	$estado_documento="Completo";
	
	if($copia_ci_autenticado!="Si"){
	$estado_documento="Incompleto";	
	}
		
	if($copia_titulo_grado!="Si" && $copia_titulo_grado!="Si-Original" && $copia_titulo_grado!="Si-Legalizado" && $copia_titulo_grado!="Si-Copia Autenticada"){
	$estado_documento="Incompleto";	
	}
		
	if($certif_estudio_grado_preg_1!="No es necesario" && $certif_estudio_grado_preg_1!="Si" && $certif_estudio_grado_preg_1!="Si-Legalizado" && $certif_estudio_grado_preg_1!="Si-Copia Autenticada" && $certif_estudio_grado_preg_1!="Si-Original"){
	//$estado_documento="Incompleto";	
	}
	
	if($contrato_matriculacion!="Si"){
	$estado_documento="Incompleto";	
	}
	
	if($solicitud_preincripcion!="Si"){
	//$estado_documento="Incompleto";	
	}
	
	if($solicitud_inscripcion!="Si"){
	$estado_documento="Incompleto";	
	}
	
	
	
	$sql_insert_update=" update documentos_alumno_posgrado set estado_documento='$estado_documento'
	where iddocumentos_alumno_posgrado='$iddocumentos_alumno_posgrado' 
	";	
	query_insert_update_delete("",$sql_insert_update,"Null"); 

	}
	}
		
}




?>