<?php
$operacion = $_POST['funt'];
$operacion = utf8_decode($operacion);


//cargar achivos importantes
require("conexion.php");
include("verificar_navegador.php");
include("insert_update_delete.php");
include("query_select.php");
include("finish.php");
include("wsestadocuenta.php");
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

	if($operacion=="recordatorios_examenes_ordinario")
	{
	recordatorios_examenes_ordinario($user);
	}
	
	if($operacion=="clases_de_hoy")
	{
	clases_de_hoy($user);
	}
	
	if($operacion=="buscar_recordatorios_administrativos")
	{
	buscar_recordatorios_administrativos($user);
	}
	
	if($operacion=="recordatorios_ampliacion_plazo")
	{
	recordatorios_ampliacion_plazo($user);
	}
	
	if($operacion=="recordatorios_solicitud_sustituvo_suficiencia")
	{
	recordatorios_solicitud_sustituvo_suficiencia($user);
	}
}

function calcular_dias($fechavenc){
	date_default_timezone_set('America/Asuncion');  
	$hoy = date('Y-m-d', time()); 
	$fecha1 = strtotime($hoy);
	$fecha2 = strtotime($fechavenc);
	$dias = ($fecha2 - $fecha1) / (60 * 60 * 24);
	$diferencia= round($dias); 
	return $diferencia;
}

function recordatorios_solicitud_sustituvo_suficiencia($iddatos_alumnos){
	
	$pagina="";
	date_default_timezone_set('America/Asuncion');  
	$fechafiltro = date('Y-m-d', time()); 
	
	$pagina=""; 
	$condicionfecha=" and IFNULL((Select cp.idmalla_fk from calendario_solicitudes cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and  cp.idconvocatoriafk=oft.idconvocatoriafk and cp.anho=oft.anho and cp.fecha_inicio<='$fechafiltro' and cp.fecha_fin>='$fechafiltro' and cp.tipo='2'  limit 1 ),'0')!='0' ";
	
	$sql_select= "Select  lc.descripcion as catedra,mll.idmalla, mtr.idofertas_disponibles_fk, dtm.idmatriculacionasignatura, oft.idconvocatoriafk, oft.anho,
	IFNULL((Select cp.fecha_fin from calendario_solicitudes cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and  cp.idconvocatoriafk=oft.idconvocatoriafk and cp.anho=oft.anho and cp.tipo='2' limit 1 ),'--') as fecha_fin
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join detalles_asignatura_matriculacion dtm on dtm.idmatriculacion_fk=mtr.idmatriculacion
	inner join malla mll on mll.idmalla=dtm.idmalla_fk
	inner join listado_catedras lc on lc.idlistado_catedras=mll.idlistado_catedras_fk
	inner join ofertas_academicas_disponibles oft on oft.idofertas_disponibles=mtr.idofertas_disponibles_fk
	where mtr.estadoacademico in ('Matriculado','Pre-Inscripto') and mtr.origenmatriculacion in ('Recursante','Regular','Convalidado') and mtr.estado='Activo' and dtm.estado='Activo' and oft.anho >='2024' and  dta.iddatos_alumnos='$iddatos_alumnos' ".$condicionfecha." order by oft.idofertas_disponibles ";

	$result=query_select_($sql_select);
	$valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$catedra=utf8_encode($valor['catedra']);
	$idmalla=utf8_encode($valor['idmalla']);
	$idofertas_disponibles_fk=strtoupper(utf8_encode($valor['idofertas_disponibles_fk']));
	$fecha_fin=strtoupper(utf8_encode($valor['fecha_fin']));
	if($fecha_fin=="--"){
	$diasfaltante="--";	
	}else{
	$diasfaltante=calcular_dias($fecha_fin);
	}
	
	$titulo="Sobran ".$diasfaltante." días para realizar la solicitud en <b>".$catedra."</b>";	
	$pagina.="<div class='divNotificaciones1'>
	<div><img class='imgrecordatorio1' src='../es/src/img/solicitudesrecordatorio.png' /></div>
	<div  class='divNotificaciones2'>".$titulo."</div>
	<div><img class='imgrecordatorio2' src='../es/src/img/enlace.png' onclick='ver_cerrar_solicitudes_examenes(1)'  /></div>
	</div>";
	}
	}
	
	if($pagina!=""){
	$pagina="<div class='divmenu5'   >".$pagina."
	<p class='PtituloMenu7'>No tener encuenta este recordatorio si ya aprobaste las catedras</p>
	</div>";	
	}else{
	$pagina="<div class='divmenu5'   ><p class='PtituloMenu6'>Sin Recordatorios Recientes</p></div>";		
	}
	
	$message =array("1" => "exito","2" => $pagina,"3" => 1);
	exit_($message);
	
}

function recordatorios_ampliacion_plazo($iddatos_alumnos){
	
	$pagina="";
	date_default_timezone_set('America/Asuncion');  
	$fechafiltro = date('Y-m-d', time()); 
	
	$condicionfecha=" and IFNULL((Select cp.idmalla_fk from calendario_actividades cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and  cp.idlistado_convocatoria_fk=oft.idconvocatoriafk and cp.anho=oft.anho and cp.fecha_inicio_f2<='$fechafiltro' and cp.fecha_fin_f2>='$fechafiltro' limit 1 ),'0')!='0' ";
	
	$sql_select= "Select  lc.descripcion as catedra,mll.idmalla, mtr.idofertas_disponibles_fk, dtm.idmatriculacionasignatura, oft.idconvocatoriafk, oft.anho,
	IFNULL((Select cp.tipo from calendario_actividades cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and  cp.idlistado_convocatoria_fk=oft.idconvocatoriafk and cp.anho=oft.anho  limit 1 ),'0') as tipoactividad,
	IFNULL((Select cp.fecha_fin_f2 from calendario_actividades cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and  cp.idlistado_convocatoria_fk=oft.idconvocatoriafk and cp.anho=oft.anho and cp.fecha_inicio_f2<='$fechafiltro' and cp.fecha_fin_f2>='$fechafiltro' limit 1 ),'0') as fecha_fin
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join detalles_asignatura_matriculacion dtm on dtm.idmatriculacion_fk=mtr.idmatriculacion
	inner join malla mll on mll.idmalla=dtm.idmalla_fk
	inner join listado_catedras lc on lc.idlistado_catedras=mll.idlistado_catedras_fk
	inner join ofertas_academicas_disponibles oft on oft.idofertas_disponibles=mtr.idofertas_disponibles_fk
	where mtr.estadoacademico in ('Matriculado','Pre-Inscripto') and mtr.origenmatriculacion in ('Recursante','Regular','Convalidado') and  mtr.estado='Activo' and dtm.estado='Activo' and oft.anho >='2024' and  dta.iddatos_alumnos='$iddatos_alumnos' ".$condicionfecha." order by oft.idofertas_disponibles ";

	$result=query_select_($sql_select);
	$valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$catedra=utf8_encode($valor['catedra']);
	$idmalla=utf8_encode($valor['idmalla']);
	$tipoactividad=strtoupper(utf8_encode($valor['tipoactividad']));
	$idofertas_disponibles_fk=strtoupper(utf8_encode($valor['idofertas_disponibles_fk']));
	$fecha_fin=strtoupper(utf8_encode($valor['fecha_fin']));
	
	$sql_select= "Select codigocursomoodle from categorias_moodle where idofertas_disponible_fk='$idofertas_disponibles_fk' and idmalla_fk='$idmalla' and estado='Activo' limit 1";
	$codigocursomoodle=query_select_atributo_return_($sql_select,"codigocursomoodle");
	
	$sql_select= "Select tipomoodle from categorias_moodle where idofertas_disponible_fk='$idofertas_disponibles_fk' and idmalla_fk='$idmalla' and estado='Activo' limit 1";
	$tipo_moodle=query_select_atributo_return_($sql_select,"tipomoodle");
	$url_m_="";

	if($codigocursomoodle!=""){
	if($tipo_moodle=="Moodle1"){
	$url_m_="https://udsvirtual.edu.py/course/view.php?id=".$codigocursomoodle;
	}
	if($tipo_moodle=="Moodle2"){
	$url_m_="https://campusvirtual.udsvirtual.edu.py/course/view.php?id=".$codigocursomoodle;
	}	
	if($tipo_moodle=="Moodle3"){
	$url_m_="https://portal.sanmartindeporres.edu.py/course/view.php?id=".$codigocursomoodle;
	}	
	if($tipo_moodle=="Moodle4"){
	$url_m_="https://campus.uds.edu.py/course/view.php?id=".$codigocursomoodle;
	}
	}
	
	if($fecha_fin=="--"){
	$diasfaltante="--";	
	}else{
	$diasfaltante=calcular_dias($fecha_fin);
	}
	
	$titulo="Sobran ".$diasfaltante." días para el examen en <b>".$catedra." </b> ";	
	$pagina.="<div class='divNotificaciones1'>
	<div><img class='imgrecordatorio1' src='../es/src/img/solicitudesrecordatorio.png' /></div>
	<div  class='divNotificaciones2'>".$titulo."</div>
	<div style='display:none'><img class='imgrecordatorio2' src='../es/src/img/enlace.png' onclick='ver_cerrar_solicitudes_academicas(1)'  /></div>
	<div><img id='".$url_m_."' class='imgrecordatorio2' src='../ms/src/enlace.png' onclick='ir_al_moodle(this)'  /></div>
	</div>";
	}
	}
	
	if($pagina!=""){
	$pagina="<div class='divmenu5'   >".$pagina."
	<p class='PtituloMenu7'>No tener encuenta este recordatorio si ya aprobaste las catedras</p>
	</div>";	
	}else{
	$pagina="<div class='divmenu5'   ><p class='PtituloMenu6'>Sin Recordatorios Recientes</p></div>";		
	}
	
	$message =array("1" => "exito","2" => $pagina,"3" => 1);
	exit_($message);
	
}

function recordatorios_examenes_ordinario($iddatos_alumnos){
	
	$pagina="";
	date_default_timezone_set('America/Asuncion');  
	$fechafiltro = date('Y-m-d', time()); 
	
	$condicionfecha=" and IFNULL((Select cp.idmalla_fk from calendario_actividades cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and  cp.idlistado_convocatoria_fk=oft.idconvocatoriafk and cp.anho=oft.anho and cp.fecha_inicio_f1<='$fechafiltro' and cp.fecha_fin_f1>='$fechafiltro' limit 1 ),'0')!='0' ";
	
	$sql_select= "Select  lc.descripcion as catedra,mll.idmalla, mtr.idofertas_disponibles_fk, dtm.idmatriculacionasignatura, oft.idconvocatoriafk, oft.anho,
	IFNULL((Select cp.tipo from calendario_actividades cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and  cp.idlistado_convocatoria_fk=oft.idconvocatoriafk and cp.anho=oft.anho and cp.fecha_inicio_f1<='$fechafiltro' and cp.fecha_fin_f1>='$fechafiltro' limit 1 ),'0') as tipoactividad
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join detalles_asignatura_matriculacion dtm on dtm.idmatriculacion_fk=mtr.idmatriculacion
	inner join malla mll on mll.idmalla=dtm.idmalla_fk
	inner join listado_catedras lc on lc.idlistado_catedras=mll.idlistado_catedras_fk
	inner join ofertas_academicas_disponibles oft on oft.idofertas_disponibles=mtr.idofertas_disponibles_fk
	where mtr.estadoacademico in ('Matriculado','Pre-Inscripto') and mtr.origenmatriculacion in ('Recursante','Regular','Convalidado') and  mtr.estado='Activo' and dtm.estado='Activo' and oft.anho >='2024' and  dta.iddatos_alumnos='$iddatos_alumnos' ".$condicionfecha." order by oft.idofertas_disponibles ";

	$result=query_select_($sql_select);
	$valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$catedra=utf8_encode($valor['catedra']);
	$idmalla=utf8_encode($valor['idmalla']);
	$tipoactividad=strtoupper(utf8_encode($valor['tipoactividad']));
	$idofertas_disponibles_fk=strtoupper(utf8_encode($valor['idofertas_disponibles_fk']));
	
	$sql_select= "Select codigocursomoodle from categorias_moodle where idofertas_disponible_fk='$idofertas_disponibles_fk' and idmalla_fk='$idmalla' and estado='Activo' limit 1";
	$codigocursomoodle=query_select_atributo_return_($sql_select,"codigocursomoodle");
	
	$sql_select= "Select tipomoodle from categorias_moodle where idofertas_disponible_fk='$idofertas_disponibles_fk' and idmalla_fk='$idmalla' and estado='Activo' limit 1";
	$tipo_moodle=query_select_atributo_return_($sql_select,"tipomoodle");
	$url_m_="";
	if($codigocursomoodle!=""){
	if($tipo_moodle=="Moodle1"){
	$url_m_="https://udsvirtual.edu.py/course/view.php?id=".$codigocursomoodle;
	}
	if($tipo_moodle=="Moodle2"){
	$url_m_="https://campusvirtual.udsvirtual.edu.py/course/view.php?id=".$codigocursomoodle;
	}	
	if($tipo_moodle=="Moodle3"){
	$url_m_="https://portal.sanmartindeporres.edu.py/course/view.php?id=".$codigocursomoodle;
	}	
	if($tipo_moodle=="Moodle4"){
	$url_m_="https://campus.uds.edu.py/course/view.php?id=".$codigocursomoodle;
	}
	}
	
	$titulo="<b>".$catedra." </b> (".$tipoactividad.")</b>";	
	$pagina.="<div class='divNotificaciones1'>
	<div><img class='imgrecordatorio1' src='../es/src/img/examenes.png' /></div>
	<div  class='divNotificaciones2'>".$titulo."</div>
	<div><img id='".$url_m_."' class='imgrecordatorio2' src='../es/src/img/enlace.png' onclick='ir_al_moodle(this)'  /></div>
	</div>";
	}
	}
	 
	 
	if($pagina!=""){
	$pagina="<div class='divmenu5'   >".$pagina."</div>";	
	}else{
	$pagina="<div class='divmenu5'   ><p class='PtituloMenu6'>Sin Recordatorios Recientes</p></div>";		
	}
	
	$message =array("1" => "exito","2" => $pagina,"3" => 1);
	exit_($message);
	
}

function buscar_recordatorios_administrativos($iddatos_alumnos){
	$pagina="";
	$sql_select= "Select  mtr.idmatriculacion,oftr.semestre_anho, mtr.iddatos_alumnos_fk, mtr.idofertas_disponibles_fk,lto.descripcion as ofertaacademicaname, dta.telef, dta.whatsapp, dta.correo, dta.direccion, dta.ciudad, dta.documento, concat(dta.nombre,' ',dta.apellido) as nombreapellido, oftr.curso, oftr.semestre, oftr.turno, oftr.seccion, oftr.anho, mtr.estado, cn.nombre as convocatoria, sc.nombre as sucursal,sc.estado as estadosucursal, lcp.nombre as captadorname, mtr.idsucursalesfk, ltc.descripcion as codmalla, mtr.estadoacademico,oftr.idconvocatoriafk,oftr.categoria, mtr.fechainser, dta.nromatricula,lto.idlistado_ofertas_academica, dta.ruc_ext, dta.razo_ext, dta.tipocontribuyente, mtr.moodleasignado, mtr.origenmatriculacion,lto.tipo,
	IFNULL((Select dp.iddetalle_paquete_rue From detalle_paquete_rue dp inner join  paquete_rue pr on pr.idpaquete_rue=dp.idpaquete_rue_fk where pr.estado='Activo' and dp.idmatriculacion_fk=mtr.idmatriculacion limit 1),'--') as controlrue, mtr.cargado_desde,
	IFNULL((Select upper(nombreapellido) from usuario us where us.cod_usuario=mtr.insertadopor limit 1),'--') as username,
	mtr.estadoculminacion, oftr.ultimoanhocarrera,
	IFNULL((Select imp.idimpresion_titulos from impresion_titulos imp where imp.iddatos_alumnos_fk=dta.iddatos_alumnos and imp.idlistado_ofertas_academica_fk=lto.idlistado_ofertas_academica limit 1),'0') as controlegresado,  oftr.cod_arancel_fk
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=oftr.ofertas_academica_fk
	inner join listado_convocatoria cn on cn.idlistado_convocatoria=oftr.idconvocatoriafk
	inner join listado_de_sucursales sc on sc.idlistado_de_sucursales=mtr.idsucursalesfk
	inner join listado_captador lcp on lcp.idlistado_captador=mtr.idcaptadorfk
	inner join listado_codigo_malla ltc on ltc.idlistado_codigo_malla=oftr.cod_malla_fk
	where mtr.estado='Activo' and mtr.estadoacademico in ('Matriculado','Pre-Inscripto')and mtr.origenmatriculacion in ('Recursante','Regular','Convalidado') and lto.idlistado_ofertas_academica!='118' and dta.iddatos_alumnos='$iddatos_alumnos'  group by oftr.ofertas_academica_fk limit 50";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idmatriculacion=$valor['idmatriculacion'];
	$iddatos_alumnos_fk=$valor['iddatos_alumnos_fk'];
	$idofertas_disponibles_fk=$valor['idofertas_disponibles_fk'];
	$ofertaacademicaname=utf8_encode($valor['ofertaacademicaname']);
	$documento=utf8_encode($valor['documento']);
	$nombreapellido=utf8_encode($valor['nombreapellido']);
	$curso=utf8_encode($valor['curso']);
	$semestre=utf8_encode($valor['semestre']);
	$turno=utf8_encode($valor['turno']);
	$seccion=utf8_encode($valor['seccion']);
	$anho=utf8_encode($valor['anho']);
	$estado=utf8_encode($valor['estado']);
	$semestredelanho=utf8_encode($valor['semestre_anho']);
	$convocatoria=utf8_encode($valor['convocatoria']);
	$sucursal=utf8_encode($valor['sucursal']);
	$captadorname=utf8_encode($valor['captadorname']);
	$estadoacademico=utf8_encode($valor['estadoacademico']);
	$idconvocatoriafk=utf8_encode($valor['idconvocatoriafk']);
	$categoria=utf8_encode($valor['categoria']);
	$telef=utf8_encode($valor['telef']);
	$whatsapp=utf8_encode($valor['whatsapp']);
	$correo=utf8_encode($valor['correo']);
	$direccion=utf8_encode($valor['direccion']);
	$ciudad=utf8_encode($valor['ciudad']);
	$fechainser=utf8_encode($valor['fechainser']);
	$nromatricula=utf8_encode($valor['nromatricula']);
	$idlistado_ofertas_academica=utf8_encode($valor['idlistado_ofertas_academica']);
	$codmalla=utf8_encode($valor['codmalla']);
	$idsucursalesfk=utf8_encode($valor['idsucursalesfk']);
	$ruc_ext=utf8_encode($valor['ruc_ext']);
	$razo_ext=utf8_encode($valor['razo_ext']);
	$tipocontribuyente=utf8_encode($valor['tipocontribuyente']);
	$moodleasignado=utf8_encode($valor['moodleasignado']);
	$origenmatriculacion=utf8_encode($valor['origenmatriculacion']);
	$tipo=utf8_encode($valor['tipo']);
	$controlrue=utf8_encode($valor['controlrue']);
	$cargado_desde=utf8_encode($valor['cargado_desde']);
	$username=utf8_encode($valor['username']);
	$estadoculminacion=utf8_encode($valor['estadoculminacion']);
	$controlegresado=utf8_encode($valor['controlegresado']);
	$ultimoanhocarrera=utf8_encode($valor['ultimoanhocarrera']);
	$estadosucursal=utf8_encode($valor['estadosucursal']);
	$cod_arancel_fk=utf8_encode($valor['cod_arancel_fk']);
	$sql_select="Select id_sucursales_fk from restrincion_de_sucursales where id_sucursales_fk='$idsucursalesfk' limit 1";
	$ctrlcarreras=obtener_ultima_id($sql_select,"id_sucursales_fk");
	if($ctrlcarreras==""){
	$saldomatricula=buscar_datos_aranceles_("1",$anho,$curso,$semestre,$idmatriculacion,$idlistado_ofertas_academica,$idconvocatoriafk,$iddatos_alumnos_fk,$cod_arancel_fk,"");
	if($saldomatricula>0){
	$pagina.="<div  class='divNotificaciones1'><div><img class='imgrecordatorio1' src='../es/src/img/deudarecordatorio.png' /></div><div  class='divNotificaciones2'>Saldo Pendiente en Matricula de <b>".number_format($saldomatricula,'0',',','.')." Gs.</b> - ".$ofertaacademicaname."</div></div>";
	}
	$saldocuota=buscar_datos_aranceles_("2",$anho,$curso,$semestre,$idmatriculacion,$idlistado_ofertas_academica,$idconvocatoriafk,$iddatos_alumnos_fk,$cod_arancel_fk,"");
	if($saldocuota>0){
	$pagina.="<div  class='divNotificaciones1'><div><img class='imgrecordatorio1' src='../es/src/img/deudarecordatorio.png' /></div><div  class='divNotificaciones2'>Saldo Pendiente en Cuota de <b>".number_format($saldocuota,'0',',','.')." Gs.</b> - ".$ofertaacademicaname."</div></div>";
	}
	}
	}
	}
	
	if($pagina!=""){
	$pagina="<div class='divmenu5'   >".$pagina."</div>";	
	}else{
	$pagina="<div class='divmenu5'   ><p class='PtituloMenu6'>Sin Recordatorios Recientes</p></div>";		
	}
	
	$message =array("1" => "exito","2" => $pagina,"3" => 1);
	exit_($message);
}

function clases_de_hoy($iddatos_alumnos){
	date_default_timezone_set('America/Asuncion');  
	$fechacontrol = date('Y-m-d', time()); 
	$paginaestemes="";
	$pagina="";
	
	$condicionfecha=" and IFNULL((Select cp.idcalendario_modulos from calendario_modulos cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and  cp.idconvocatoriafk=oft.idconvocatoriafk and cp.anho=oft.anho and cp.fecha_inicio<='$fechacontrol' and cp.fecha_fin>='$fechacontrol' limit 1 ),'0')!='0' ";
	
	$sql_select= "Select  lc.descripcion as catedra,mll.idmalla, mtr.idofertas_disponibles_fk, dtm.idmatriculacionasignatura, oft.idconvocatoriafk, oft.anho, 
	IFNULL((Select cp.fecha_inicio from calendario_modulos cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and  cp.idconvocatoriafk=oft.idconvocatoriafk and cp.anho=oft.anho limit 1 ),'--') as fecha_inicio,
	IFNULL((Select cp.fecha_fin from calendario_modulos cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and  cp.idconvocatoriafk=oft.idconvocatoriafk and cp.anho=oft.anho limit 1 ),'--') as fecha_fin,
	IFNULL((Select DATE_FORMAT(cp.fecha_inicio, '%m') from calendario_modulos cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and cp.idconvocatoriafk=oft.idconvocatoriafk and cp.anho=oft.anho limit 1 ),'--') as mes
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join detalles_asignatura_matriculacion dtm on dtm.idmatriculacion_fk=mtr.idmatriculacion
	inner join malla mll on mll.idmalla=dtm.idmalla_fk
	inner join listado_catedras lc on lc.idlistado_catedras=mll.idlistado_catedras_fk
	inner join ofertas_academicas_disponibles oft on oft.idofertas_disponibles=mtr.idofertas_disponibles_fk
	where mtr.estadoacademico in ('Matriculado','Pre-Inscripto') and mtr.origenmatriculacion in ('Recursante','Regular','Convalidado') and  mtr.estado='Activo' and dtm.estado='Activo' and oft.anho >='2024' and  dta.iddatos_alumnos='$iddatos_alumnos' ".$condicionfecha." order by oft.idofertas_disponibles, fecha_inicio ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$catedra=utf8_encode($valor['catedra']);
	$idmalla=utf8_encode($valor['idmalla']);
	$idofertas_disponibles_fk=utf8_encode($valor['idofertas_disponibles_fk']);
	$fecha_inicio=utf8_encode($valor['fecha_inicio']);
	$fecha_control_db=utf8_encode($valor['fecha_inicio']);
	$fecha_fin=utf8_encode($valor['fecha_fin']);
	$mes=utf8_encode($valor['mes']);
	$idmatriculacionasignatura=utf8_encode($valor['idmatriculacionasignatura']);
	$data=control_dia_de_clase($idmalla, $idofertas_disponibles_fk);
	$c=$data["controldia"];
	$hora_inicio=$data["hora_inicio"];
	if($c=="1"){
	$sql_select= "Select codigocursomoodle from categorias_moodle where idofertas_disponible_fk='$idofertas_disponibles_fk' and idmalla_fk='$idmalla' and estado='Activo' limit 1";
	$codigocursomoodle=query_select_atributo_return_($sql_select,"codigocursomoodle");
	
	$sql_select= "Select tipomoodle from categorias_moodle where idofertas_disponible_fk='$idofertas_disponibles_fk' and idmalla_fk='$idmalla' and estado='Activo' limit 1";
	$tipo_moodle=query_select_atributo_return_($sql_select,"tipomoodle");
	
	$url_m_="";

	if($codigocursomoodle!=""){
	if($tipo_moodle=="Moodle1"){
	$url_m_="https://udsvirtual.edu.py/course/view.php?id=".$codigocursomoodle;
	}
	if($tipo_moodle=="Moodle2"){
	$url_m_="https://campusvirtual.udsvirtual.edu.py/course/view.php?id=".$codigocursomoodle;
	}	
	if($tipo_moodle=="Moodle3"){
	$url_m_="https://portal.sanmartindeporres.edu.py/course/view.php?id=".$codigocursomoodle;
	}	
	if($tipo_moodle=="Moodle4"){
	$url_m_="https://campus.uds.edu.py/course/view.php?id=".$codigocursomoodle;
	}
	}
	
	$pagina.="<div class='divNotificaciones1'>
	<div><img class='imgrecordatorio1' src='../es/src/img/calendariorecordatorio.png' /></div>
	<div  class='divNotificaciones2'>Hoy a las ".$hora_inicio."hs.  -  <b>".$catedra."</b></div>
	<div><img id='".$url_m_."' class='imgrecordatorio2' src='../es/src/img/enlace.png' onclick='ir_al_moodle(this)'  /></div>
	</div>";
	}
	}
	}
	if($pagina!=""){
	$pagina="<div class='divmenu5'   >".$pagina."</div>";	
	}else{
	$pagina="<div class='divmenu5'   ><p class='PtituloMenu6'>Sin Recordatorios Recientes</p></div>";		
	}
	
	$message =array("1" => "exito","2" => $pagina,"3" => 1);
	exit_($message);
	
}
function obtener_el_dia_actual(){
	date_default_timezone_set('America/Asuncion');  
	$diaIngles = date('l');
	$dias = [
    'Monday'    => 'lunes',
    'Tuesday'   => 'martes',
    'Wednesday' => 'miercoles',
    'Thursday'  => 'jueves',
    'Friday'    => 'viernes',
    'Saturday'  => 'sabado',
    'Sunday'    => 'domingo'
	];
	$diaEspanol = $dias[$diaIngles];
	return $diaEspanol;
}
function control_dia_de_clase($idmalla, $idofertaacademica){
	$controldia="0";
	$hora_inicio="";
	$sql_select= "Select  ad.dia, ad.hora_inicio
	from asignacion_docente ad inner join malla mll on mll.idmalla=ad.idmalla_fk
	where ad.estado = 'Activo' and mll.idmalla='".$idmalla."' and ad.oferta_academica_fk='".$idofertaacademica."' group by ad.idasignacion_docente order by ad.idasignacion_docente   desc ";	
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$hora_inicio=utf8_encode($valor['hora_inicio']);
	$dia=utf8_encode($valor['dia']);
	$dia_control=obtener_el_dia_actual();
	if(strtolower($dia)==$dia_control){
	$controldia="1";	
	}
	
	}
	}
	$data["controldia"]=$controldia;
	$data["hora_inicio"]=$hora_inicio;
	return $data;	
}


verificar($operacion);
?>