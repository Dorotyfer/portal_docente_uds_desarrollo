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
	if($operacion=="enviar_solicitudes")
	{
	$observacion=$_POST['observacion'];
    $observacion = utf8_decode($observacion);
	preparar_variables($observacion);
	$totalregistro=$_POST['totalregistro'];
    $totalregistro = utf8_decode($totalregistro);
	preparar_variables($totalregistro);
	enviar_solicitudes($observacion,$totalregistro);
	}
		
}

function enviar_solicitudes($observacion,$totalregistro)
{
	if($totalregistro==""){
	$message =array("1" => "camposvacio");
	exit_($message);
	}
	date_default_timezone_set('America/Asuncion');  
	$fecha_inser_edit = date('Y-m-d H:i:sa', time()); 
	
	
	$control=0;		
	while($control<$totalregistro){
	
	$idmtricula_=$_POST['idmtricula_'.$control];
	$idmtricula_ = utf8_decode($idmtricula_);
	
	$tiposolicitud_=$_POST['tiposolicitud_'.$control];
	$tiposolicitud_ = utf8_decode($tiposolicitud_);
	
	$idarancel_=$_POST['idarancel_'.$control];
	$idarancel_ = utf8_decode($idarancel_);
	
	$idcatedras_=$_POST['idcatedras_'.$control];
	$idcatedras_ = utf8_decode($idcatedras_);
	
	$sql_select="Select idsolicitudes_examen from solicitudes_examen
	where tipo='$tiposolicitud_' and idlistado_catedras_fk='$idcatedras_' and idmatriculacion_fk='$idmtricula_' and idaranceles_fk='$idarancel_' and estado='Activo' and estado_proceso='Pendiente' limit 1";
	$ctrl=obtener_ultima_id($sql_select,"idsolicitudes_examen");	
	
	$sql_select= "Select total from aranceles where idaranceles='$idarancel_' limit 1 ";
	$costoarancel=obtener_ultima_id($sql_select,"total");
	
	if($ctrl==""){
	if($tiposolicitud_=="extraordinario"){
	$estadopagado=controlexcepcionpago($idmtricula_,$idcatedras_);	
	}else{
	$estadopagado="Pendiente";	
	}	
	$sql_insert_update="Insert into solicitudes_examen (tipo, fecha_envio, costo, idlistado_catedras_fk, idmatriculacion_fk, idaranceles_fk, estado_proceso,estado,estado_carga)
	values('$tiposolicitud_', '$fecha_inser_edit', '$costoarancel', '$idcatedras_', '$idmtricula_', '$idarancel_', '$estadopagado', 'Activo','Pendiente')";
	query_insert_update_delete("",$sql_insert_update,"Null");
	}
	
	$control=$control+1;
	
	}
	
	$message =array("1" => "exito");
	exit_($message);
	
}

function controlexcepcionpago($idmatriculacion,$idcatedras_){
	
	$query_ = "Select  oftr.idconvocatoriafk, lto.categoria as categoria, ltc.nombre as convocatoria, oftr.anho, oftr.semestre, oftr.curso, lto.idlistado_ofertas_academica, oftr.categoria as categoriamalla
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=oftr.ofertas_academica_fk
	inner join listado_convocatoria ltc on ltc.idlistado_convocatoria=oftr.idconvocatoriafk
	inner join listado_de_sucursales sc on sc.idlistado_de_sucursales=mtr.idsucursalesfk
	inner join listado_captador lcp on lcp.idlistado_captador=mtr.idcaptadorfk
	where  mtr.idmatriculacion='$idmatriculacion' limit 1 ";

	$result=query_select_($query_);
    $valor= mysqli_num_rows($result);
	$categoria="";
	$convocatoria="";
	$anho="";
	$mesejecucion="";
	$estadopagado="Pendiente";
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$categoria=utf8_encode($valor['categoria']);
	$convocatoria=utf8_encode($valor['convocatoria']);
	$anho=utf8_encode($valor['anho']);
	$semestre=utf8_encode($valor['semestre']);
	$curso=utf8_encode($valor['curso']);
	$idlistado_ofertas_academica=utf8_encode($valor['idlistado_ofertas_academica']);
	$categoriamalla=utf8_encode($valor['categoriamalla']);
	$idconvocatoriafk=utf8_encode($valor['idconvocatoriafk']);

	$query_= "Select mll.idmalla
	from listado_catedras lc inner join malla mll on mll.idlistado_catedras_fk=lc.idlistado_catedras 
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=mll.ofertas_academica_fk
	inner join listado_codigo_malla ltc on ltc.idlistado_codigo_malla=mll.id_codigo_malla_fk
	where mll.estado='Activo' and  mll.curso='$curso' and  mll.semestre='$semestre'   and  lto.idlistado_ofertas_academica='$idlistado_ofertas_academica' and  mll.categoria='$categoriamalla' and lc.idlistado_catedras='$idcatedras_'  limit 1 ";
	$idmalla_=query_select_atributo_return_($query_,"idmalla");	

	$query_= " Select DATE_FORMAT(cm.fecha_inicio, '%m') as mesejecucion From calendario_modulos cm where 
	cm.idmalla_fk='$idmalla_' and cm.idconvocatoriafk='$idconvocatoriafk' and cm.anho='$anho' and cm.estado='Activo' and cm.fecha_inicio IS NOT NULL and cm.fecha_inicio!=''  limit 1 ";
	$mesejecucion=query_select_atributo_return_($query_,"mesejecucion");	


	}
	}


	


	if($categoria=="ESPECIALIZACION" || $categoria=="MAESTRIA" || $categoria=="DOCTORADO"){
	if($convocatoria=="FEBRERO 2026"){
	$estadopagado="Pagado";	
	}	
	}

	if($categoria=="LICENCIATURA" && $mesejecucion=="3" && $anho=="2026" ){
	$estadopagado="Pagado";	
	}
	return $estadopagado;
	
}
verificar($operacion);
?>