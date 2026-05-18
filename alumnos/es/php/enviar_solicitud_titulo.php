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
include("wscontrolestadodocumento.php");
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
	if($operacion=="enviar_solicitudes")
	{
	$idlistado_ofertas_academica_fk=$_POST['idlistado_ofertas_academica_fk'];
    $idlistado_ofertas_academica_fk = utf8_decode($idlistado_ofertas_academica_fk);
	preparar_variables($idlistado_ofertas_academica_fk);
	enviar_solicitudes($user,$idlistado_ofertas_academica_fk);
	}
	if($operacion=="obtener_control_criterios_solicitud_titulo")
	{
	$carreras_cod=$_POST['carreras_cod'];
    $carreras_cod = utf8_decode($carreras_cod);
	obtener_control_criterios_solicitud_titulo($user,$carreras_cod);
	}
	if($operacion=="obtener_datos_log_solicitud_titulo")
	{
	$carreras_cod=$_POST['carreras_cod'];
    $carreras_cod = utf8_decode($carreras_cod);
	$tipo_log=$_POST['tipo_log'];
    $tipo_log = utf8_decode($tipo_log);
	obtener_datos_log_solicitud_titulo($user,$carreras_cod,$tipo_log);
	}		
}
function obtener_datos_log_solicitud_titulo($iddatos_alumnos_fk,$idlistado_ofertas_academica,$tipo_log){
	$pagina="";
	if($tipo_log=="deudaactual"){
	$pagina=obtener_datos_log_administrativo($iddatos_alumnos_fk,$idlistado_ofertas_academica);
	}
	if($tipo_log=="datospersonales"){
	$pagina=obtener_datos_log_documentos_personales($iddatos_alumnos_fk,$idlistado_ofertas_academica);
	}
	if($tipo_log=="defensatesis"){
	$pagina=obtener_datos_log_defensa_tesis($iddatos_alumnos_fk,$idlistado_ofertas_academica);
	}
	if($tipo_log=="calificacionespendientes"){
	$pagina=obtener_datos_log_calificaciones($iddatos_alumnos_fk,$idlistado_ofertas_academica);
	}
	$message =array("1" => "exito", "2" => $pagina, "3" => $tipo_log);
	exit_($message);
}
function obtener_datos_log_administrativo($iddatos_alumnos_fk,$idlistado_ofertas_academica){
	$pagina="";
	$sql_="delete from temp_estado_cuenta_plataforma where iddatos_alumnos_fk='".$iddatos_alumnos_fk."' and idlistado_ofertas_academica_fk='".$idlistado_ofertas_academica."' and consultado_desde='Escritorio' ";
	query_insert_update_delete("",$sql_,"Null");
	control_administrativo_solicitud_titulo($iddatos_alumnos_fk,$idlistado_ofertas_academica);
	$sql_select= "Select la.descripcion, sum(tp.saldo) as saldo
	 from temp_estado_cuenta_plataforma tp inner join listado_aranceles la on la.idlistado_aranceles=tp.idlistado_aranceles_fk
	 where iddatos_alumnos_fk='".$iddatos_alumnos_fk."' and idlistado_ofertas_academica_fk='".$idlistado_ofertas_academica."' and consultado_desde='Escritorio' 
	 group by tp.idlistado_aranceles_fk ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
  	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$descripcion=utf8_encode($valor['descripcion']);
	$saldo=utf8_encode($valor['saldo']);
	$pagina.="<div class='divobslogitem6'>
	<table class='tableitemlog1'>
	<tr>
	<td style='width: 80%;'><p class='ptitulologitem4'>".$descripcion.":</p></td>
	<td style='width: 20%;'><p  class='ptitulologitem5'>".number_format($saldo,'0',',','.')." Gs.</p></td>
	</tr>
	</table>
	</div>";
	}
	}
	return $pagina;
}
function obtener_datos_log_documentos_personales($iddatos_alumnos_fk,$idlistado_ofertas_academica){
	$pagina="";
	$query_= "Select tipo from listado_ofertas_academica where idlistado_ofertas_academica='$idlistado_ofertas_academica' limit 1 ";	
	$tipocarrera=query_select_atributo_return_($query_,"tipo");
	if($tipocarrera=="Grado"){
	$sql_select= "Select  dp.iddocumentos_alumno_grado, dp.copia_ci_autenticado, dp.certif_estudio_bachiller, dp.fecha_culminacion_bachiller, dp.nombre_colegio, dp.certif_estudio_grado_preg_1, dp.nombre_ies_1, dp.denominacion_carrera_1, dp.certif_estudio_grado_preg_2, dp.nombre_ies_2, dp.denominacion_carrera_2, dp.contrato_matriculacion, dp.contrato_matriculacion_condicional, dp.solicitud_preincripcion, dp.solicitud_inscripcion, dp.estado_documento, dp.insertadopor, dp.fechainsert, dp.editadopor, dp.fechaedit, dp.iddatos_alumnos_fk, dp.ultima_actualizacion, dta.tipodedocumentoentrega
	from documentos_alumno_grado dp inner join datos_alumnos dta on dta.iddatos_alumnos=dp.iddatos_alumnos_fk
	where dp.iddatos_alumnos_fk='$iddatos_alumnos_fk' limit 1 ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$copia_ci_autenticado=utf8_encode($valor['copia_ci_autenticado']);
	$certif_estudio_bachiller=utf8_encode($valor['certif_estudio_bachiller']);
	$fecha_culminacion_bachiller=utf8_encode($valor['fecha_culminacion_bachiller']);
	$contrato_matriculacion=utf8_encode($valor['contrato_matriculacion']);
	$contrato_matriculacion_condicional=utf8_encode($valor['contrato_matriculacion_condicional']);
	$solicitud_preincripcion=utf8_encode($valor['solicitud_preincripcion']);
	$solicitud_inscripcion=utf8_encode($valor['solicitud_inscripcion']);
	$tipodedocumentoentrega=utf8_encode($valor['tipodedocumentoentrega']);
	$certif_estudio_grado_preg_1=utf8_encode($valor['certif_estudio_grado_preg_1']);
		
	if($copia_ci_autenticado!="Si"){
	$pagina.="<div class='divobslogitem6'>
	<table class='tableitemlog1'>
	<tr>
	<td style='width: 80%;'><p class='ptitulologitem4'>Fotocopia de cedula</p></td>
	<td style='width: 20%;'><p  class='ptitulologitem5'>Incompleto</p></td>
	</tr>
	</table>
	</div>";
	}
	if($certif_estudio_bachiller!="Si-Legalizado" && $certif_estudio_bachiller!="Si-Copia Autenticada" && $certif_estudio_bachiller!="Si-Original" ){
	$pagina.="<div class='divobslogitem6'>
	<table class='tableitemlog1'>
	<tr>
	<td style='width: 80%;'><p class='ptitulologitem4'>Certificado de Estudio</p></td>
	<td style='width: 20%;'><p  class='ptitulologitem5'>Incompleto</p></td>
	</tr>
	</table>
	</div>";
	}


	if($tipodedocumentoentrega=="Convalidado"){
	if($certif_estudio_grado_preg_1!="No es necesario" &&  $certif_estudio_grado_preg_1!="Si-Legalizado" && $certif_estudio_grado_preg_1!="Si-Copia Autenticada" && $certif_estudio_grado_preg_1!="Si-Original" ){
	$pagina.="<div class='divobslogitem6'>
	<table class='tableitemlog1'>
	<tr>
	<td style='width: 80%;'><p class='ptitulologitem4'>Certificado de Estudio</p></td>
	<td style='width: 20%;'><p  class='ptitulologitem5'>Incompleto</p></td>
	</tr>
	</table>
	</div>";	
	}	
	if($contrato_matriculacion_condicional!="Si" && $contrato_matriculacion_condicional!="No es necesario"){
	$pagina.="<div class='divobslogitem6'>
	<table class='tableitemlog1'>
	<tr>
	<td style='width: 80%;'><p class='ptitulologitem4'>Contrato de Matriculacion Condicional</p></td>
	<td style='width: 20%;'><p  class='ptitulologitem5'>Incompleto</p></td>
	</tr>
	</table>
	</div>";
	}
	}
	
	if($contrato_matriculacion!="Si"){
	$pagina.="<div class='divobslogitem6'>
	<table class='tableitemlog1'>
	<tr>
	<td style='width: 80%;'><p class='ptitulologitem4'>Contrato de Matriculacion</p></td>
	<td style='width: 20%;'><p  class='ptitulologitem5'>Incompleto</p></td>
	</tr>
	</table>
	</div>";
	}

	if($solicitud_inscripcion!="Si"){
	$pagina.="<div class='divobslogitem6'>
	<table class='tableitemlog1'>
	<tr>
	<td style='width: 80%;'><p class='ptitulologitem4'>Solicitud de Inscripcion</p></td>
	<td style='width: 20%;'><p  class='ptitulologitem5'>Incompleto</p></td>
	</tr>
	</table>
	</div>";
	}
	
	

	}
	}
	}
	if($tipocarrera=="Posgrado"){
	$sql_select= "Select  iddocumentos_alumno_posgrado,  copia_ci_autenticado, certif_estudio_grado_preg_1, nombre_ies_1, denominacion_carrera_1, contrato_matriculacion, contrato_matriculacion_condicional, solicitud_preincripcion, solicitud_inscripcion, estado_documento, ultima_actualizacion, copia_titulo_grado
	from documentos_alumno_posgrado
	where iddatos_alumnos_fk='$iddatos_alumnos_fk' limit 1 ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
		
	$iddocumentos_alumno_posgrado=$valor['iddocumentos_alumno_posgrado'];
	$copia_ci_autenticado=utf8_encode($valor['copia_ci_autenticado']);
	$certif_estudio_grado_preg_1=utf8_encode($valor['certif_estudio_grado_preg_1']);
	$contrato_matriculacion=utf8_encode($valor['contrato_matriculacion']);
	$contrato_matriculacion_condicional=utf8_encode($valor['contrato_matriculacion_condicional']);
	$solicitud_preincripcion=utf8_encode($valor['solicitud_preincripcion']);
	$solicitud_inscripcion=utf8_encode($valor['solicitud_inscripcion']);
	$estado_documento=utf8_encode($valor['estado_documento']);
	$copia_titulo_grado=utf8_encode($valor['copia_titulo_grado']);
		
	if($copia_ci_autenticado!="Si"){
	$pagina.="<div class='divobslogitem6'>
	<table class='tableitemlog1'>
	<tr>
	<td style='width: 80%;'><p class='ptitulologitem4'>Fotocopia de C.I. Autenticado</p></td>
	<td style='width: 20%;'><p  class='ptitulologitem5'>Incompleto</p></td>
	</tr>
	</table>
	</div>";
	}
		
	if($copia_titulo_grado!="Si" && $copia_titulo_grado!="Si-Original" && $copia_titulo_grado!="Si-Legalizado" && $copia_titulo_grado!="Si-Copia Autenticada"){
	$pagina.="<div class='divobslogitem6'>
	<table class='tableitemlog1'>
	<tr>
	<td style='width: 80%;'><p class='ptitulologitem4'>Copia del Título de Grado</p></td>
	<td style='width: 20%;'><p  class='ptitulologitem5'>Incompleto</p></td>
	</tr>
	</table>
	</div>";
	}
		
	if($certif_estudio_grado_preg_1!="No es necesario" &&  $certif_estudio_grado_preg_1!="Si" && $certif_estudio_grado_preg_1!="Si-Legalizado" && $certif_estudio_grado_preg_1!="Si-Copia Autenticada" && $certif_estudio_grado_preg_1!="Si-Original"){
	$pagina.="<div class='divobslogitem6'>
	<table class='tableitemlog1'>
	<tr>
	<td style='width: 80%;'><p class='ptitulologitem4'>Certificado de Estudio</p></td>
	<td style='width: 20%;'><p  class='ptitulologitem5'>Incompleto</p></td>
	</tr>
	</table>
	</div>";
	}
	
	if($contrato_matriculacion!="Si"){
	$pagina.="<div class='divobslogitem6'>
	<table class='tableitemlog1'>
	<tr>
	<td style='width: 80%;'><p class='ptitulologitem4'>Contrato de Matriculacicion</p></td>
	<td style='width: 20%;'><p  class='ptitulologitem5'>Incompleto</p></td>
	</tr>
	</table>
	</div>";
	}

	if($solicitud_inscripcion!="Si"){
	$pagina.="<div class='divobslogitem6'>
	<table class='tableitemlog1'>
	<tr>
	<td style='width: 80%;'><p class='ptitulologitem4'>Solicitud inscripcion</p></td>
	<td style='width: 20%;'><p  class='ptitulologitem5'>Incompleto</p></td>
	</tr>
	</table>
	</div>";
	}
	


	}
	}
	}
	return $pagina;
}
function obtener_datos_log_defensa_tesis($iddatos_alumnos_fk,$idlistado_ofertas_academica){
	$pagina="";	
	$sql_select= "Select   pr.estado_inscripcion_tutorial,  pr.solicitud_inscripcion_tutorial, pr.estado_tema_titulo,  pr.solicitud_tema_titulo, pr.estado_ante_proyecto,  pr.solicitud_ante_proyecto, pr.estado_borrador,  pr.solicitud_borrador, pr.estado_defensa_trabajo_final, pr.solicitud_defensa_trabajo_final, pr.iddatos_alumnos_fk
	from proceso_trabajo_final pr where pr.iddatos_alumnos_fk='".$iddatos_alumnos_fk."' and pr.ofertas_academica_fk='".$idlistado_ofertas_academica."' limit 1 ";	
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$estado_inscripcion_tutorial=utf8_encode($valor['estado_inscripcion_tutorial']);
	$solicitud_inscripcion_tutorial=utf8_encode($valor['solicitud_inscripcion_tutorial']);
	$estado_tema_titulo=utf8_encode($valor['estado_tema_titulo']);
	$solicitud_tema_titulo=utf8_encode($valor['solicitud_tema_titulo']);
	$estado_ante_proyecto=utf8_encode($valor['estado_ante_proyecto']);
	$solicitud_ante_proyecto=utf8_encode($valor['solicitud_ante_proyecto']);
	$estado_borrador=utf8_encode($valor['estado_borrador']);
	$solicitud_borrador=utf8_encode($valor['solicitud_borrador']);
	$estado_defensa_trabajo_final=utf8_encode($valor['estado_defensa_trabajo_final']);
	$solicitud_defensa_trabajo_final=utf8_encode($valor['solicitud_defensa_trabajo_final']);
	
	if($solicitud_inscripcion_tutorial=="Rechazado"){
	$pagina.="<div class='divobslogitem6'>
	<table class='tableitemlog1'>
	<tr>
	<td style='width: 80%;'><p class='ptitulologitem4'>Solicitud de inscripción tutorial</p></td>
	<td style='width: 20%;'><p  class='ptitulologitem5'>Rechazado</p></td>
	</tr>
	</table>
	</div>";
	}
	if($solicitud_inscripcion_tutorial=="Pendiente"){
	$pagina.="<div class='divobslogitem6'>
	<table class='tableitemlog1'>
	<tr>
	<td style='width: 80%;'><p class='ptitulologitem4'>Solicitud de inscripción tutorial</p></td>
	<td style='width: 20%;'><p  class='ptitulologitem5'>Pendiente</p></td>
	</tr>
	</table>
	</div>";	
	}
		
	if($solicitud_tema_titulo=="Rechazado"){
	$pagina.="<div class='divobslogitem6'>
	<table class='tableitemlog1'>
	<tr>
	<td style='width: 80%;'><p class='ptitulologitem4'>Solicitud de tema y titulo</p></td>
	<td style='width: 20%;'><p  class='ptitulologitem5'>Pendiente</p></td>
	</tr>
	</table>
	</div>";		
	}
	if($solicitud_tema_titulo=="Pendiente"){
	$pagina.="<div class='divobslogitem6'>
	<table class='tableitemlog1'>
	<tr>
	<td style='width: 80%;'><p class='ptitulologitem4'>Solicitud de tema y titulo</p></td>
	<td style='width: 20%;'><p  class='ptitulologitem5'>Rechazado</p></td>
	</tr>
	</table>
	</div>";
	}
	
	if($solicitud_ante_proyecto=="Rechazado"){
	$pagina.="<div class='divobslogitem6'>
	<table class='tableitemlog1'>
	<tr>
	<td style='width: 80%;'><p class='ptitulologitem4'>Solicitud de Ante-Proyecto</p></td>
	<td style='width: 20%;'><p  class='ptitulologitem5'>Rechazado</p></td>
	</tr>
	</table>
	</div>";
	}
	if($solicitud_ante_proyecto=="Pendiente"){
	$pagina.="<div class='divobslogitem6'>
	<table class='tableitemlog1'>
	<tr>
	<td style='width: 80%;'><p class='ptitulologitem4'>Solicitud de Ante-Proyecto</p></td>
	<td style='width: 20%;'><p  class='ptitulologitem5'>Pendiente</p></td>
	</tr>
	</table>
	</div>";	
	}
		
	if($solicitud_borrador=="Rechazado"){
	$pagina.="<div class='divobslogitem6'>
	<table class='tableitemlog1'>
	<tr>
	<td style='width: 80%;'><p class='ptitulologitem4'>Borrador</p></td>
	<td style='width: 20%;'><p  class='ptitulologitem5'>Rechazado</p></td>
	</tr>
	</table>
	</div>";
	}
	if($solicitud_borrador=="Pendiente"){
	$pagina.="<div class='divobslogitem6'>
	<table class='tableitemlog1'>
	<tr>
	<td style='width: 80%;'><p class='ptitulologitem4'>Borrador</p></td>
	<td style='width: 20%;'><p  class='ptitulologitem5'>Pendiente</p></td>
	</tr>
	</table>
	</div>";
	}
	
	
	if($solicitud_defensa_trabajo_final=="Rechazado"){
	$pagina.="<div class='divobslogitem6'>
	<table class='tableitemlog1'>
	<tr>
	<td style='width: 80%;'><p class='ptitulologitem4'>Trabajo Final</p></td>
	<td style='width: 20%;'><p  class='ptitulologitem5'>Rechazado</p></td>
	</tr>
	</table>
	</div>";
	}
	if($solicitud_defensa_trabajo_final=="Pendiente"){
	$pagina.="<div class='divobslogitem6'>
	<table class='tableitemlog1'>
	<tr>
	<td style='width: 80%;'><p class='ptitulologitem4'>Trabajo Final</p></td>
	<td style='width: 20%;'><p  class='ptitulologitem5'>Pendiente</p></td>
	</tr>
	</table>
	</div>";
	}
	}
	}
	if($pagina==""){
	$pagina.="<div class='divobslogitem6'>
	<table class='tableitemlog1'>
	<tr>
	<td style='width: 100%;'><p class='ptitulologitem4'>Falta iniciar el proceso de defensa de tesis</p></td>
	</tr>
	</table>
	</div>";	
	}

	return $pagina;
}
function obtener_datos_log_calificaciones($iddatos_alumnos_fk,$idlistado_ofertas_academica){
	$pagina="";	
	$sql_="delete from temp_calificaciones_plataforma where iddatos_alumnos_fk='".$iddatos_alumnos_fk."' and idlistado_ofertas_academica_fk='".$idlistado_ofertas_academica."' and cargado_desde='Escritorio' ";
	query_insert_update_delete("",$sql_,"Null");
	control_calificaciones_($iddatos_alumnos_fk,$idlistado_ofertas_academica);
	$sql_select= "Select lc.descripcion, c.calificacion
	 from temp_calificaciones_plataforma c inner join listado_catedras lc on lc.idlistado_catedras=c.idlistado_catedras_fk
	 where c.iddatos_alumnos_fk='".$iddatos_alumnos_fk."' and c.idlistado_ofertas_academica_fk='".$idlistado_ofertas_academica."' and c.cargado_desde='Escritorio'  ";
	
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
  	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$descripcion=utf8_encode($valor['descripcion']);
	$calificacion=utf8_encode($valor['calificacion']);
	$pagina.="<div class='divobslogitem6'>
	<table class='tableitemlog1'>
	<tr>
	<td style='width: 80%;'><p class='ptitulologitem4'>".$descripcion.":</p></td>
	<td style='width: 20%;'><p  class='ptitulologitem5'>".$calificacion." </p></td>
	</tr>
	</table>
	</div>";
	}
	}
	return $pagina;
	
}
function obtener_control_criterios_solicitud_titulo($iddatos_alumnos_fk,$idlistado_ofertas_academica){
	$totalsaldo=control_administrativo_solicitud_titulo($iddatos_alumnos_fk,$idlistado_ofertas_academica);
	$data=control_calificaciones_($iddatos_alumnos_fk,$idlistado_ofertas_academica);
	$estadocatedras=$data["estadocatedras"];
	$estadotesis=$data["estadotesis"];
	$error="ok";
	if($totalsaldo>0){
	$paginasaldo='<div class="divobslogitem1">
	<div class="divobslogitem2">
	<img src="../es/src/img/error.png" class="imglogitem1" />	
	</div>
	<div class="divobslogitem3">
	<p class="ptitulologitem">Deuda Actual: '.number_format($totalsaldo, 0, ',', '.').' Gs. </p>	
	</div>
	<div class="divobslogitem4">
	<input type="button" class="btnverlogitem1" value="Ver" onclick="ver_ventana_log_item_solicitud_titulo(1)" />
	</div>
	</div>';	
	$error="off";
	}else{
	$paginasaldo='<div class="divobslogitem1">
	<div class="divobslogitem2">
	<img src="../es/src/img/correcto.png" class="imglogitem1" />	
	</div>
	<div class="divobslogitem3">
	<p class="ptitulologitem">Deuda Actual: 0 Gs. </p>	
	</div>
	</div>';		
	}
	if($estadocatedras=="Pendiente"){
	$paginacatedras='<div class="divobslogitem1">
	<div class="divobslogitem2">
	<img src="../es/src/img/error.png" class="imglogitem1" />	
	</div>
	<div class="divobslogitem3">
	<p class="ptitulologitem">Catedras con calificaciones pendiente</p>	
	</div>
	<div class="divobslogitem4">
	<input type="button" class="btnverlogitem1" value="Ver" onclick="ver_ventana_log_item_solicitud_titulo(2)" />
	</div>
	</div>';	
	$error="off";
	}else{
	$paginacatedras='<div class="divobslogitem1">
	<div class="divobslogitem2">
	<img src="../es/src/img/correcto.png" class="imglogitem1" />	
	</div>
	<div class="divobslogitem3">
	<p class="ptitulologitem">Catedras aprobados</p>	
	</div>
	</div>';		
	}
	if($estadotesis=="Pendiente"){
	$pagindocumento='<div class="divobslogitem1">
	<div class="divobslogitem2">
	<img src="../es/src/img/error.png" class="imglogitem1" />	
	</div>
	<div class="divobslogitem3">
	<p class="ptitulologitem">Defensa de tesis pendiente</p>	
	</div>
	<div class="divobslogitem4">
	<input type="button" class="btnverlogitem1" value="Ver" onclick="ver_ventana_log_item_solicitud_titulo(3)" />
	</div>
	</div>';	
	$error="off";
	}else{
	$pagindocumento='<div class="divobslogitem1">
	<div class="divobslogitem2">
	<img src="../es/src/img/correcto.png" class="imglogitem1" />	
	</div>
	<div class="divobslogitem3">
	<p class="ptitulologitem">Defensa de tesis aprobado</p>	
	</div>
	</div>';		
	}
	$query_= "Select tipo from listado_ofertas_academica where idlistado_ofertas_academica='$idlistado_ofertas_academica' limit 1 ";	
	$tipocarrera=query_select_atributo_return_($query_,"tipo");
	if($tipocarrera=="Posgrado"){
	$controldocumentos=control_documento_posgrado($iddatos_alumnos_fk);	
	}else{
	$controldocumentos=control_documento_grado($iddatos_alumnos_fk);
	}
	if($controldocumentos=="Incompleto"){
	$pagintesis='<div class="divobslogitem1">
	<div class="divobslogitem2">
	<img src="../es/src/img/error.png" class="imglogitem1" />	
	</div>
	<div class="divobslogitem3">
	<p class="ptitulologitem">Falta presentar algunos documentos personales</p>	
	</div>
	<div class="divobslogitem4">
	<input type="button" class="btnverlogitem1" value="Ver" onclick="ver_ventana_log_item_solicitud_titulo(4)" />
	</div>
	</div>';	
	$error="off";
	}else{
	$pagintesis='<div class="divobslogitem1">
	<div class="divobslogitem2">
	<img src="../es/src/img/correcto.png" class="imglogitem1" />	
	</div>
	<div class="divobslogitem3">
	<p class="ptitulologitem">Documentos personales presentados y aprobados</p>	
	</div>
	</div>';		
	}
	
	$paginasolicitud='';
	$sql_select= "Select  idsolicitud_titulo from  solicitud_titulo where iddatos_alumnos_fk='$iddatos_alumnos_fk' and idlistado_ofertas_academica_fk='$idlistado_ofertas_academica' and estado_proceso='Pendiente' and estado='Activo' limit 1 ";
	$controlsolicitud=obtener_ultima_id($sql_select,"idsolicitud_titulo");	
	if($controlsolicitud!=""){
	$error="solicitudenviada";
	$paginasolicitud='<div class="divobslogitem1">
	<div class="divobslogitem2">
	<img src="../es/src/img/informativo.png" class="imglogitem1" />	
	</div>
	<div class="divobslogitem3">
	<p class="ptitulologitem">Usted ya ha enviado una solicitud, por favor aguarde la confirmación.</p>	
	</div>
	</div>';
	$paginasaldo="";
	$paginacatedras="";
	$pagintesis="";
	$pagindocumento="";
	}
	$paginaconvalidacion1="";
	$paginaconvalidacion2="";
	$paginasaldoconvalidacion="";
	$query_ = "SELECT dta.iddatos_alumnos
	FROM matriculacion mtr INNER JOIN datos_alumnos dta ON dta.iddatos_alumnos = mtr.iddatos_alumnos_fk
	INNER JOIN ofertas_academicas_disponibles oftr ON oftr.idofertas_disponibles = mtr.idofertas_disponibles_fk
	WHERE mtr.estado = 'Activo'  and mtr.origenmatriculacion='Convalidado'  and mtr.estadoacademico in ('Confirmado','Matriculado')  and oftr.ofertas_academica_fk='".$idlistado_ofertas_academica."' and mtr.iddatos_alumnos_fk='".$iddatos_alumnos_fk."' ";
	$controlconvalidacion=query_select_atributo_return_($query_,"iddatos_alumnos");
	if($controlconvalidacion!=""){
	$query_= "Select d.iddatosextraconvalidacion, d.dictamente, d.carreraorigen, d.universidadorigen, d.nroresolucion, d.fecharesolucion, d.observacion, d.cohorte
	from datos_extra_convalidacion d where d.iddatos_alumnos_fk='$iddatos_alumnos_fk' and d.listado_oferta_academic_fk='$idlistado_ofertas_academica' ";
	$result=query_select_($query_);
	$data_= mysqli_fetch_assoc($result);
	$dictamente = utf8_encode($data_['dictamente']);
	$nroresolucion = utf8_encode($data_['nroresolucion']);
	if($dictamente==""){
	$paginaconvalidacion1='<div class="divobslogitem1">
	<div class="divobslogitem2">
	<img src="../es/src/img/error.png" class="imglogitem1" />	
	</div>
	<div class="divobslogitem3">
	<p class="ptitulologitem">Falta el Nro de Dictamen de la Convalidacion</p>	
	</div>
	</div>';
	$error="off";
	}
	if($nroresolucion==""){
	/*$paginaconvalidacion2='<div class="divobslogitem1">
	<div class="divobslogitem2">
	<img src="../es/src/img/error.png" class="imglogitem1" />	
	</div>
	<div class="divobslogitem3">
	<p class="ptitulologitem">Falta el Nro de Resolucion de la Convalidacion</p>	
	</div>
	</div>';	
	$error="off";*/
	}
	$saldoconvalidado=control_deuda_convalidacion($iddatos_alumnos_fk,$idlistado_ofertas_academica);
	if($saldoconvalidado>0){
	$paginasaldoconvalidacion='<div class="divobslogitem1">
	<div class="divobslogitem2">
	<img src="../es/src/img/error.png" class="imglogitem1" />	
	</div>
	<div class="divobslogitem3">
	<p class="ptitulologitem">Saldo en Convalidación: '.number_format($saldoconvalidado, 0, ',', '.').' Gs. </p>	
	</div>
	</div>';
	$error="off";
	}
	}

	$paginadeudaanterior="";
	$saldodeudaanterior=obtener_datos_arancel_deuda_anterior($iddatos_alumnos_fk,$idlistado_ofertas_academica);
	if($saldodeudaanterior>0){
	$paginadeudaanterior='<div class="divobslogitem1">
	<div class="divobslogitem2">
	<img src="../es/src/img/error.png" class="imglogitem1" />	
	</div>
	<div class="divobslogitem3">
	<p class="ptitulologitem">Saldo en Deuda Anterior: '.number_format($saldodeudaanterior, 0, ',', '.').' Gs. </p>	
	</div>
	</div>';
	$error="off";
	}
	

	$pagina=$paginasaldo.$paginacatedras.$pagintesis.$paginasolicitud.$pagindocumento.$paginaconvalidacion1.$paginaconvalidacion2.$paginasaldoconvalidacion.$paginadeudaanterior;
	$message =array("1" => "exito", "2" => $pagina, "3" => $error);
	exit_($message);
	
}

function enviar_solicitudes($iddatos_alumnos_fk,$idlistado_ofertas_academica_fk)
{
	if($idlistado_ofertas_academica_fk==""){
	$message =array("1" => "camposvacio");
	exit_($message);
	}
	date_default_timezone_set('America/Asuncion');  
	$fecha_inser_edit = date('Y-m-d H:i:sa', time()); 
	$fecha_solicitud = date('Y-m-d', time()); 
	
	$sql_select= "Select  idsolicitud_titulo from  solicitud_titulo where iddatos_alumnos_fk='$iddatos_alumnos_fk' and idlistado_ofertas_academica_fk='$idlistado_ofertas_academica_fk' and estado='Activo' limit 1 ";
	$ctrl=obtener_ultima_id($sql_select,"idsolicitud_titulo");	
	
	if($ctrl==""){
	$sql_insert_update="Insert into solicitud_titulo (fecha_solicitud, estado_proceso, estado, iddatos_alumnos_fk , idlistado_ofertas_academica_fk, fechainsert, cargadodesde, estadocomunicacion) values 
	('$fecha_solicitud','Pendiente','Activo','$iddatos_alumnos_fk','$idlistado_ofertas_academica_fk','$fecha_inser_edit','Portal', 'Pendiente')";
	query_insert_update_delete("",$sql_insert_update,"Null");
	}
		
	$message =array("1" => "exito");
	exit_($message);
	
}

function control_calificaciones_($iddatos_alumnos,$idlistado_ofertas_academica)
{
	
	$sql_select= "Select  mtr.idmatriculacion,oftr.semestre_anho, mtr.iddatos_alumnos_fk, mtr.idofertas_disponibles_fk,lto.descripcion as ofertaacademicaname,dta.documento, concat(dta.nombre,' ',dta.apellido) as nombreapellido, oftr.curso, oftr.semestre, oftr.turno, oftr.seccion, oftr.anho, mtr.estado,mtr.anhomalla, ltc.nombre as convocatoria, sc.nombre as sucursal, lcp.nombre as captadorname, oftr.ofertas_academica_fk,  lto.idlistado_ofertas_academica, mtr.idsucursalesfk, oftr.idconvocatoriafk,  mtr.estadoacademico, oftr.categoria,oftr.idofertas_disponibles
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=oftr.ofertas_academica_fk
	inner join listado_convocatoria ltc on ltc.idlistado_convocatoria=oftr.idconvocatoriafk
	inner join listado_de_sucursales sc on sc.idlistado_de_sucursales=mtr.idsucursalesfk
	inner join listado_captador lcp on lcp.idlistado_captador=mtr.idcaptadorfk
	where mtr.estado='Activo'  and  lto.idlistado_ofertas_academica='$idlistado_ofertas_academica' and  dta.iddatos_alumnos='$iddatos_alumnos'  order by oftr.anho desc limit 50";
	
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
   
	$totalcatedrasinscriptas=0;
	$totalcatedrasaprobadas=0;
	$controlcalificaciontesis="";
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idmatriculacion=$valor['idmatriculacion'];
	$anho=utf8_encode($valor['anho']);
	$idlistado_ofertas_academica=utf8_encode($valor['idlistado_ofertas_academica']);
	$idofertas_disponibles=utf8_encode($valor['idofertas_disponibles']);
	
	$data=buscar_catedras_con_calificaciones($idmatriculacion);
	$controlcatedras=$data["controlcatedras"];
	$controltesis=$data["controltesis"];
	$totalcatedras=$data["totalcatedras"];
	if($controlcalificaciontesis=="" && $controltesis!=""){
	$controlcalificaciontesis=$controltesis;
	}
	$totalcatedrasinscriptas=$totalcatedrasinscriptas+$totalcatedras;
	$totalcatedrasaprobadas=$totalcatedrasaprobadas+$controlcatedras;
	}
	}

	$estadocatedras="Pendiente";
	if($totalcatedrasinscriptas==$totalcatedrasaprobadas){
	$estadocatedras="Aprobado";
	}else{
	$estadocatedras="Pendiente";
	}
	$estadotesis="Pendiente";
	if($controlcalificaciontesis!=""){
	if($controlcalificaciontesis=="2" || $controlcalificaciontesis=="3" || $controlcalificaciontesis=="4" || $controlcalificaciontesis=="5"){
	$estadotesis="Aprobado";
	}else{
	$estadotesis="Pendiente";	
	}	
	}

	$data["estadocatedras"]=$estadocatedras;
	$data["estadotesis"]=$estadotesis;
	return $data;
	
	
}

function buscar_catedras_con_calificaciones($idmatriculacion)
{
	$sql_select= "Select  mtr.origenmatriculacion,lc.codigo, lc.descripcion as catedra,mll.idmalla, mtr.idofertas_disponibles_fk,mtr.iddatos_alumnos_fk, oftr.ofertas_academica_fk, mll.idlistado_catedras_fk
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join detalles_asignatura_matriculacion dtm on dtm.idmatriculacion_fk=mtr.idmatriculacion
	inner join malla mll on mll.idmalla=dtm.idmalla_fk
	inner join listado_catedras lc on lc.idlistado_catedras=mll.idlistado_catedras_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	where mtr.estado='Activo' and dtm.estado='Activo' and  mtr.idmatriculacion='$idmatriculacion' and  lc.codigo!='M01'  ";
	
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	$controlcatedras="";
	$controltesis="";
	$totalcatedras=0;
  	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$control_seminario=utf8_encode($valor['codigo']);
	$idmalla=utf8_encode($valor['idmalla']);
	$idofertas_disponibles_fk=utf8_encode($valor['idofertas_disponibles_fk']);
	$iddatos_alumnos_fk=utf8_encode($valor['iddatos_alumnos_fk']);
	$ofertas_academica_fk=utf8_encode($valor['ofertas_academica_fk']);
	$idlistado_catedras_fk=utf8_encode($valor['idlistado_catedras_fk']);
	$origenmatriculacion=utf8_encode($valor['origenmatriculacion']);
	$data_=obtener_datos_cabecera_calificacion($idmalla,$idofertas_disponibles_fk);
	$idcabecera_calificaciones=$data_["idcabecera_calificaciones"];
	$idcabecera_proceso_calificacion=$data_["idcabecera_proceso_calificacion"];

	if($control_seminario=="SEM01" || $control_seminario=="SEM02"){
	$estadoseminario=obtener_informacion_seminario_ws($idmatriculacion,$control_seminario);
	$calificacionmoodel="";
	if($estadoseminario=="Aprobado"){
	$calificacion="5";
	}
	}else{
	$control="";
	if($origenmatriculacion=="Convalidado")	{
	$data_=obtener_calificaciones_convalidaciones_ws($idmatriculacion,$idmalla,$iddatos_alumnos_fk,$ofertas_academica_fk,"vista");
	$calificacion=$data_['calificacion'];
	if($calificacion!=""){
	$control="1";
	}
	}	
	if($origenmatriculacion=="Homologado")	{
	$data_=obtener_calificaciones_homolagacion_ws($idmalla,$idmatriculacion,$iddatos_alumnos_fk);
	$calificacion=$data_['calificacion'];
	if($calificacion!=""){
	$control="1";
	}
	}	
	if($control==""){
	$data_=obtener_datos_calificacion_alumnos($idmatriculacion,$idcabecera_calificaciones,$idcabecera_proceso_calificacion);
	$calificacion=$data_["calificaciones"];
	$califcacion_recup=$data_["califcacion_recup"];
	$datamoodle=obtener_calificaciones_moodle($idmalla,$idmatriculacion,$idofertas_disponibles_fk);
	$calificacionmoodel=$datamoodle["calificacion"];
	}
	}

	if($calificacionmoodel!=""){
	if (is_numeric($calificacion)) {
	if($calificacionmoodel>$calificacion){
	$calificacion=$calificacionmoodel;
	}
	}else{    
	$calificacion=$calificacionmoodel;
	}
	}


	
	
	$sql_control= "Select  lc.control_tesis
	from listado_catedras lc inner join malla mll on mll.idlistado_catedras_fk=lc.idlistado_catedras 
	where mll.estado='Activo' and mll.idmalla='$idmalla' limit 1 ";	
	$control_tesis=query_select_atributo_return_($sql_control,"control_tesis");
	if($control_tesis=="Si"){
	$data=obtenerdatosalumnomatriculadocalificacionesws($idmatriculacion);	
	$idalumnofk=$data["iddatos_alumnos_fk"];
	$idlistado_ofertas_academica=$data["idlistado_ofertas_academica"];
	$data=obtener_calificacion_tesis($idalumnofk,$idlistado_ofertas_academica);
	if($data["tema"]!=""){	
	$calificacion=$data["calificacion"];
	}else{
	$calificacion="";
	}
	$controltesis=$calificacion;
	}else{
	 
    if($calificacion=="2" || $calificacion=="3" || $calificacion=="4" || $calificacion=="5"){
	$controlcatedras=$controlcatedras+1;
	}else{
	if($califcacion_recup=="2" || $califcacion_recup=="3" || $califcacion_recup=="4" || $califcacion_recup=="5"){
	$controlcatedras=$controlcatedras+1;
	}	
	}	   
	    
	$totalcatedras=$totalcatedras+1;
	}

	if($calificacion=="2" || $calificacion=="3" || $calificacion=="4" || $calificacion=="5"){
	
	}else{
	if($calificacion==""){
	$calificacion="Sin Calificacion";
	}
	$sql_="Insert into temp_calificaciones_plataforma (iddatos_alumnos_fk, idlistado_catedras_fk, idlistado_ofertas_academica_fk,cargado_desde,calificacion) values
	('$iddatos_alumnos_fk','$idlistado_catedras_fk','$ofertas_academica_fk','Escritorio','$calificacion')";

	query_insert_update_delete("",$sql_,"Null");
	}

	

	}
	}
	$data["controlcatedras"]=$controlcatedras;
	$data["controltesis"]=$controltesis;
	$data["totalcatedras"]=$totalcatedras;
	return $data;

}

function control_administrativo_solicitud_titulo($iddatos_alumnos_fk,$idlistado_ofertas_academica){
		
	$sql_select= "Select  mtr.idmatriculacion,oftr.semestre_anho, mtr.iddatos_alumnos_fk, mtr.idofertas_disponibles_fk,lto.descripcion as ofertaacademicaname, dta.telef, dta.whatsapp, dta.correo, dta.direccion, dta.ciudad, dta.documento, concat(dta.nombre,' ',dta.apellido) as nombreapellido, oftr.curso, oftr.semestre, oftr.turno, oftr.seccion, oftr.anho, mtr.estado, cn.nombre as convocatoria, sc.nombre as sucursal, lcp.nombre as captadorname, mtr.idsucursalesfk, ltc.descripcion as codmalla, mtr.estadoacademico,oftr.idconvocatoriafk,oftr.categoria, mtr.fechainser, mtr.fechaconfrimacionmatricula, dta.nromatricula,lto.idlistado_ofertas_academica, dta.prefijo_telef, dta.prefijo_whapp, lto.tipo,oftr.cod_arancel_fk,lto.categoria as categoriacarrera, oftr.categoria
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=oftr.ofertas_academica_fk
	inner join listado_convocatoria cn on cn.idlistado_convocatoria=oftr.idconvocatoriafk
	inner join listado_de_sucursales sc on sc.idlistado_de_sucursales=mtr.idsucursalesfk
	inner join listado_captador lcp on lcp.idlistado_captador=mtr.idcaptadorfk
	inner join listado_codigo_malla ltc on ltc.idlistado_codigo_malla=oftr.cod_malla_fk
	where mtr.estado='Activo' and mtr.origenmatriculacion!='Homologado' and mtr.estadoacademico in ('Matriculado','Suspendido') and mtr.iddatos_alumnos_fk='".$iddatos_alumnos_fk."' and lto.idlistado_ofertas_academica='".$idlistado_ofertas_academica."' ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	$totalsaldo=0;
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idmatriculacion=$valor['idmatriculacion'];
	$iddatos_alumnos_fk=utf8_encode($valor['iddatos_alumnos_fk']);
	$curso=utf8_encode($valor['curso']);
	$semestre=utf8_encode($valor['semestre']);
	$anho=utf8_encode($valor['anho']);
	$idconvocatoriafk=utf8_encode($valor['idconvocatoriafk']);
	$idlistado_ofertas_academica=utf8_encode($valor['idlistado_ofertas_academica']);
	$cod_arancel_fk=utf8_encode($valor['cod_arancel_fk']);
	$categoria=utf8_encode($valor['categoria']);
	$fechacontrol = date('Y-m-d', time()); 
	$sql_=obtener_aranceles_controlar($idlistado_ofertas_academica,$anho,$curso,$semestre,$categoria);
	if($sql_!=""){
	$saldo=buscar_datos_aranceles_($sql_,$anho,$curso,$semestre,$idmatriculacion,$idlistado_ofertas_academica,$idconvocatoriafk,$iddatos_alumnos_fk,$cod_arancel_fk,$fechacontrol);
	$totalsaldo=$totalsaldo+$saldo;
	}
	}
	}
	if($totalsaldo<=1){
	$totalsaldo=0;	
	}
	return $totalsaldo;	
}

function obtener_aranceles_controlar($ofertas_academica_fk,$anho,$curso,$semestre,$categoria){


	$sql_select= "Select ar.idlistado_aranceles_fk
	from aranceles ar inner join listado_aranceles ls on ls.idlistado_aranceles=ar.idlistado_aranceles_fk
	inner join listado_ofertas_academica lsa on lsa.idlistado_ofertas_academica=ar.ofertas_academica_fk
	where ar.estado='Activo' and ar.arancelvisible='si' and ar.tipo='Especifico'
	and ar.ofertas_academica_fk = '".$ofertas_academica_fk."'  and ar.anho = '".$anho."'  and ar.curso = '".$curso."' and ar.semestre = '".$semestre."' and ar.categoria = '".$categoria."' and ls.pagoobligatorio='si'
	group by ar.idlistado_aranceles_fk order by  ar.idaranceles asc ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	$sqlaranceles="";
	$br="";
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idlistado_aranceles=$valor['idlistado_aranceles_fk'];
	$sqlaranceles.=$br.$idlistado_aranceles;
	$br=",";
	}
	}

	$sql_select= "Select ar.idlistado_aranceles_fk
	from aranceles ar inner join listado_aranceles ls on ls.idlistado_aranceles=ar.idlistado_aranceles_fk
	inner join listado_ofertas_academica lsa on lsa.idlistado_ofertas_academica=ar.ofertas_academica_fk
	where ar.estado='Activo' and ar.arancelvisible='si' and ar.tipo='Generales'
	and ar.ofertas_academica_fk = '".$ofertas_academica_fk."'  and ar.anho = '".$anho."'  and ar.categoria = '".$categoria."'  and ls.pagoobligatorio='si'
	group by ar.idlistado_aranceles_fk order by  ar.idaranceles asc ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idlistado_aranceles=$valor['idlistado_aranceles_fk'];
	$sqlaranceles.=$br.$idlistado_aranceles;
	$br=",";
	}
	}
	return $sqlaranceles;
}

function control_documento_grado($idAlumnoFk){
	cambiar_estado_documento_grado($idAlumnoFk);
	$sql_select= "Select  dp.estado_documento
	from documentos_alumno_grado dp 
	where dp.iddatos_alumnos_fk='$idAlumnoFk' limit 1 ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$estado_documento=$valor['estado_documento'];
	}
	}
	return $estado_documento;
}

function control_documento_posgrado($idAlumnoFk){
	cambiar_estado_documento_posgrado($idAlumnoFk);
	$sql_select= "Select  dp.estado_documento
	from documentos_alumno_posgrado dp  
	where dp.iddatos_alumnos_fk='$idAlumnoFk' limit 1 ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$estado_documento=$valor['estado_documento'];
	}
	}
	return $estado_documento;
}


function control_deuda_convalidacion($idAlumno,$idCarrera){
	
	$totalsaldo="0";
	
	$query_ = "SELECT iddeuda_convalidacion FROM deuda_convalidacion 
	WHERE iddatos_alumnos_fk = '$idAlumno' and listado_oferta_academic_fk = '$idCarrera' LIMIT 1";
	$iddeuda_convalidacion = query_select_atributo_return_($query_, "iddeuda_convalidacion");	
	
	if($iddeuda_convalidacion!=""){
		
	$query_ = "SELECT IFNULL(monto,0) as monto FROM deuda_convalidacion
	WHERE iddatos_alumnos_fk = '$idAlumno' and listado_oferta_academic_fk = '$idCarrera' LIMIT 1";
	$totalarancel = query_select_atributo_return_($query_, "monto");
	
	$query_= "Select sum(dt.total) as pagado
	from cobranzas cr inner join detalle_cobranza dt on dt.idcobranzas_fk=cr.idcobranzas
	inner join  matriculacion mt on mt.idmatriculacion=cr.idmatriculacion_fk
	inner join ofertas_academicas_disponibles oft on oft.idofertas_disponibles=mt.idofertas_disponibles_fk
	where cr.estado='Activo' and dt.estado='Activo' and  mt.iddatos_alumnos_fk='$idAlumno' and oft.ofertas_academica_fk='$idCarrera' and dt.idaranceles_fk='-5' ";
	$total_pagado_ = query_select_atributo_return_($query_, "pagado");
	
	$query_="Select sum(np.monto) as normalizacion
	from normalizacionpagos np inner join detalle_cobranza dc on dc.iddetalle_cobranza=np.iddetalle_cobranza_fk
	inner join  matriculacion mt on mt.idmatriculacion=np.idmatriculacion_fk
	where np.estado='Activo' and mt.iddatos_alumnos_fk='$idAlumno' and np.idaranceles_fk='-5' limit 1 ";
	$normalizacion = query_select_atributo_return_($query_, "normalizacion");

	$total_pagado_=$total_pagado_+$normalizacion;
	
	$totalsaldo=$totalarancel-$total_pagado_;
	
	
	}
	

	return $totalsaldo;
	
}


function obtener_datos_arancel_deuda_anterior($idAlumno,$idCarrera){
	
	$totalsaldo="";
	
	$query_="Select da.iddeudaanterior
	from deudaanterior da where da.estado = 'Activo' and da.idlistado_ofertas_academica_fk='$idCarrera' and da.iddatos_alumnos_fk='$idAlumno' limit 1";
	$iddeudaanterior = query_select_atributo_return_($query_, "iddeudaanterior");	
	
	
	if($iddeudaanterior!=""){
		
	$query_="Select da.monto
	from deudaanterior da where da.estado = 'Activo' and da.idlistado_ofertas_academica_fk='$idCarrera' and da.iddatos_alumnos_fk='$idAlumno' limit 1";
	$totalarancel = query_select_atributo_return_($query_, "monto");
	
	$query_= "Select sum(dt.total) as pagado
	from cobranzas cr inner join detalle_cobranza dt on dt.idcobranzas_fk=cr.idcobranzas
	inner join  matriculacion mt on mt.idmatriculacion=cr.idmatriculacion_fk
	inner join ofertas_academicas_disponibles oft on oft.idofertas_disponibles=mt.idofertas_disponibles_fk
	where cr.estado='Activo' and dt.estado='Activo' and  mt.iddatos_alumnos_fk='$idAlumno' and oft.ofertas_academica_fk='$idCarrera' and dt.idaranceles_fk='-6' ";
	$total_pagado_ = query_select_atributo_return_($query_, "pagado");
	
	$query_="Select sum(np.monto) as normalizacion
	from normalizacionpagos np inner join detalle_cobranza dc on dc.iddetalle_cobranza=np.iddetalle_cobranza_fk
	inner join  matriculacion mt on mt.idmatriculacion=np.idmatriculacion_fk
	where np.estado='Activo' and mt.iddatos_alumnos_fk='$idAlumno' and np.idaranceles_fk='-6' limit 1 ";
	$normalizacion = query_select_atributo_return_($query_, "normalizacion");

	$total_pagado_=$total_pagado_+$normalizacion;
	
	$totalsaldo=$totalarancel-$total_pagado_;
	
	}
	

	return $totalsaldo;
	
}


verificar($operacion);
?>