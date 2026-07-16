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
include("format_date_.php");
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
	if($operacion=="calendario_clase")
	{
	$codcarrera=$_POST['codcarrera'];
    $codcarrera = utf8_decode($codcarrera);
	preparar_variables($codcarrera);
	calendario_clase($user,$codcarrera);
	}
	
	if($operacion=="calendario_clase_historico")
	{
	$codcarrera=$_POST['codcarrera'];
    $codcarrera = utf8_decode($codcarrera);
	preparar_variables($codcarrera);
	calendario_clase_historico($user,$codcarrera);
	}
	
	if($operacion=="buscar_horarios_clase")
	{
	$idcatedraasignada=$_POST['idcatedraasignada'];
    $idcatedraasignada = utf8_decode($idcatedraasignada);
	preparar_variables($idcatedraasignada);
	buscar_horarios_clase($idcatedraasignada);
	}
	
	if($operacion=="buscar_calendario_general")
	{
	$idcatedraasignada=$_POST['idcatedraasignada'];
    $idcatedraasignada = utf8_decode($idcatedraasignada);
	preparar_variables($idcatedraasignada);
	buscar_calendario_general($idcatedraasignada);
	}
	
	if($operacion=="buscar_calendario_examenes")
	{
	$idcatedraasignada=$_POST['idcatedraasignada'];
    $idcatedraasignada = utf8_decode($idcatedraasignada);
	preparar_variables($idcatedraasignada);
	buscar_calendario_examenes($idcatedraasignada);
	}
	
	if($operacion=="buscar_calendario_solicitudes")
	{
	$idcatedraasignada=$_POST['idcatedraasignada'];
    $idcatedraasignada = utf8_decode($idcatedraasignada);
	preparar_variables($idcatedraasignada);
	buscar_calendario_solicitudes($idcatedraasignada);
	}
	if($operacion=="obtener_datos_docente_calendario")
	{
	$idcatedraasignada=$_POST['idcatedraasignada'];
    $idcatedraasignada = utf8_decode($idcatedraasignada);
	preparar_variables($idcatedraasignada);
	obtener_datos_docente_calendario($idcatedraasignada);
	}		
}

function obtener_datos_docente_calendario($idcatedraasignada){
	$pagina='<div class="divDetallesCalendario6">
	<div class="divDetallesCalendario7"><p class="pTituloDetalleCalendario3">DOCENTE: -- </p></div>
	<div class="divDetallesCalendario8" ><p class="pTituloDetalleCalendario3">TUTOR: --</p></div>
	<div class="divDetallesCalendario9"><input value="Abrir Moodle" type="button" class="btnDetalleCalendario" ></div>
	</div>';
	
	$query_= "Select dtm.idmalla_fk,mtr.idofertas_disponibles_fk
	from detalles_asignatura_matriculacion dtm inner join matriculacion mtr on mtr.idmatriculacion=dtm.idmatriculacion_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join malla mll on mll.idmalla=dtm.idmalla_fk
	inner join listado_catedras lc on lc.idlistado_catedras=mll.idlistado_catedras_fk
	where dtm.idmatriculacionasignatura='".$idcatedraasignada."'  ";
	$result=query_select_($query_);
	$data_= mysqli_fetch_assoc($result);
	$idmalla_fk=$data_['idmalla_fk'];
	$idofertas_disponibles_fk=$data_['idofertas_disponibles_fk'];
	
	$sql_select= "Select codigocursomoodle from categorias_moodle where idofertas_disponible_fk='$idofertas_disponibles_fk' and idmalla_fk='$idmalla_fk' and estado='Activo' limit 1";
	$codigocursomoodle=query_select_atributo_return_($sql_select,"codigocursomoodle");

	$sql_select= "Select tipomoodle from categorias_moodle where idofertas_disponible_fk='$idofertas_disponibles_fk' and idmalla_fk='$idmalla_fk' and estado='Activo' limit 1";
	$tipomoodle=query_select_atributo_return_($sql_select,"tipomoodle");
	
	$query_= "Select dc.nombre, dc.apellido
	from asignacion_docente ad inner join datos_docentes dc on dc.iddatos_docentes=ad.iddatos_docentes_fk
	where ad.idmalla_fk='".$idmalla_fk."' and ad.oferta_academica_fk='".$idofertas_disponibles_fk."' and ad.estado='Activo' ";
	$result=query_select_($query_);
	$valor= mysqli_num_rows($result);
   	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$nombre=utf8_encode($valor['nombre']);
	$apellido=utf8_encode($valor['apellido']);
	$docente=$nombre." ".$apellido;
	


	if($tipomoodle=="Moodle1"){
	$url_m_="https://udsvirtual.edu.py/course/view.php?id=".$codigocursomoodle;
	}
	if($tipomoodle=="Moodle2"){
	$url_m_="https://campusvirtual.udsvirtual.edu.py/course/view.php?id=".$codigocursomoodle;
	}	
	if($tipomoodle=="Moodle3"){
	$url_m_="https://portal.sanmartindeporres.edu.py/course/view.php?id=".$codigocursomoodle;
	}	
	if($tipomoodle=="Moodle4"){
	$url_m_="https://campus.uds.edu.py/course/view.php?id=".$codigocursomoodle;
	}
	
	
	$pagina='<div class="divDetallesCalendario6">
	<div class="divDetallesCalendario7"><p class="pTituloDetalleCalendario3">DOCENTE: '.$docente.' </p></div>
	<div class="divDetallesCalendario8" ><p class="pTituloDetalleCalendario3">TUTOR: --</p></div>
	<div class="divDetallesCalendario9"><input id="'.$codigocursomoodle.'" value="Abrir Moodle" type="button" class="btnDetalleCalendario" name='.$url_m_.' onclick="ir_al_moodle_name(this)"></div>
	</div>';
	
	}
	}
 
	$message =array("1" => "exito","2" => $pagina,"3" => 1);
	exit_($message);
}

function calendario_clase($iddatos_alumnos,$idlistado_ofertas_academica){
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
	where mtr.estadoacademico in ('Matriculado','Pre-Inscripto') and mtr.origenmatriculacion in ('Recursante','Regular','Convalidado') and  mtr.estado='Activo' and dtm.estado='Activo' and oft.anho >='2024' and oft.ofertas_academica_fk='$idlistado_ofertas_academica' and  dta.iddatos_alumnos='$iddatos_alumnos' ".$condicionfecha." order by fecha_inicio ";

	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	$styleName="tableRegistroSearch";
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
	
	$idconvocatoriafk=utf8_encode($valor['idconvocatoriafk']);
	$anho=utf8_encode($valor['anho']);
	$paginaestemes.="<div class='divCalendario2'>
	<div><img src='../es/src/img/flecha.png' class='imgcalendario1' /></div>
	<div style='width:99%'><p class='PtituloCalendario2'>".ucfirst(strtolower($catedra))."</p></div>
	<div><input name='$catedra' id='$idmatriculacionasignatura' type='button' value='Ver Calendario' class='btnCalendario1' onclick='ver_detalle_calendario(this)' /></div>
	</div>";
	}
	}
	if($paginaestemes!=""){
	$pagina.="<div class='divCalendario1' >
	<p class='PtituloCalendario1'>Este Mes</p>
	<div class='divCalendario3' >".$paginaestemes."</div>
	</div>"	;
	}else{
	$pagina.="<div class='divCalendario1' >
	<p class='PtituloCalendario1'>Este Mes</p>
	<p class='PtituloCalendario3'>No se encontraron catedras!</p>
	</div>"	;	
	}
	
	$paginaproximos="";
	
	$condicionfecha=" and IFNULL((Select cp.idcalendario_modulos from calendario_modulos cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and  cp.idconvocatoriafk=oft.idconvocatoriafk and cp.anho=oft.anho and cp.fecha_inicio>='$fechacontrol' limit 1 ),'0')!='0' ";
	
	$sql_select= "Select  lc.descripcion as catedra,mll.idmalla, mtr.idofertas_disponibles_fk, dtm.idmatriculacionasignatura, oft.idconvocatoriafk, oft.anho, 
	IFNULL((Select cp.fecha_inicio from calendario_modulos cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and  cp.idconvocatoriafk=oft.idconvocatoriafk and cp.anho=oft.anho limit 1 ),'--') as fecha_inicio,
	IFNULL((Select cp.fecha_fin from calendario_modulos cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and  cp.idconvocatoriafk=oft.idconvocatoriafk and cp.anho=oft.anho limit 1 ),'--') as fecha_fin,
	IFNULL((Select DATE_FORMAT(cp.fecha_inicio, '%m') from calendario_modulos cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and cp.idconvocatoriafk=oft.idconvocatoriafk and cp.anho=oft.anho limit 1 ),'--') as mes
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join detalles_asignatura_matriculacion dtm on dtm.idmatriculacion_fk=mtr.idmatriculacion
	inner join malla mll on mll.idmalla=dtm.idmalla_fk
	inner join listado_catedras lc on lc.idlistado_catedras=mll.idlistado_catedras_fk
	inner join ofertas_academicas_disponibles oft on oft.idofertas_disponibles=mtr.idofertas_disponibles_fk
	where mtr.estadoacademico in ('Matriculado','Pre-Inscripto') and mtr.origenmatriculacion in ('Recursante','Regular','Convalidado') and  mtr.estado='Activo' and dtm.estado='Activo' and oft.anho >='2024' and oft.ofertas_academica_fk='$idlistado_ofertas_academica' and  dta.iddatos_alumnos='$iddatos_alumnos' ".$condicionfecha." order by fecha_inicio ";

	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	$styleName="tableRegistroSearch";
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
	
	$idconvocatoriafk=utf8_encode($valor['idconvocatoriafk']);
	$anho=utf8_encode($valor['anho']);
	$paginaproximos.="<div class='divCalendario2'>
	<div><img src='../es/src/img/flecha.png' class='imgcalendario1' /></div>
	<div style='width:99%'><p class='PtituloCalendario2'>".ucfirst(strtolower($catedra))."</p></div>
	<div><input name='$catedra' id='$idmatriculacionasignatura' type='button' value='Ver Calendario' class='btnCalendario1'  onclick='ver_detalle_calendario(this)' /></div>
	</div>";
	}
	}
	if($paginaproximos!=""){
	$pagina.="<div class='divCalendario1' >
	<p class='PtituloCalendario1'>Proximos</p>
	<div class='divCalendario3' >".$paginaproximos."</div>
	</div>"	;
	}else{
	$pagina.="<div class='divCalendario1' >
	<p class='PtituloCalendario1'>Proximos</p>
	<p class='PtituloCalendario3'>No se encontraron catedras!</p>
	</div>"	;	
	}
	
	$message =array("1" => "exito","2" => $pagina,"3" => 1);
	exit_($message);
}

function calendario_clase_historico($iddatos_alumnos,$idlistado_ofertas_academica){
	
	date_default_timezone_set('America/Asuncion');  
	$fechacontrol = date('Y-m-d', time()); 
	$paginahistorico="";
	$pagina="";
	
	$condicionfecha=" and IFNULL((Select cp.idcalendario_modulos from calendario_modulos cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and  cp.idconvocatoriafk=oft.idconvocatoriafk and cp.anho=oft.anho and cp.fecha_fin<'$fechacontrol' limit 1 ),'0')!='0' ";
	
	$sql_select= "Select  lc.descripcion as catedra,mll.idmalla, mtr.idofertas_disponibles_fk, dtm.idmatriculacionasignatura, oft.idconvocatoriafk, oft.anho, 
	IFNULL((Select cp.fecha_inicio from calendario_modulos cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and  cp.idconvocatoriafk=oft.idconvocatoriafk and cp.anho=oft.anho limit 1 ),'--') as fecha_inicio,
	IFNULL((Select cp.fecha_fin from calendario_modulos cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and  cp.idconvocatoriafk=oft.idconvocatoriafk and cp.anho=oft.anho limit 1 ),'--') as fecha_fin,
	IFNULL((Select DATE_FORMAT(cp.fecha_inicio, '%m') from calendario_modulos cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and cp.idconvocatoriafk=oft.idconvocatoriafk and cp.anho=oft.anho limit 1 ),'--') as mes,
	IFNULL((Select DATE_FORMAT(cp.fecha_inicio, '%Y') from calendario_modulos cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and cp.idconvocatoriafk=oft.idconvocatoriafk and cp.anho=oft.anho limit 1 ),'--') as anhocalendario
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join detalles_asignatura_matriculacion dtm on dtm.idmatriculacion_fk=mtr.idmatriculacion
	inner join malla mll on mll.idmalla=dtm.idmalla_fk
	inner join listado_catedras lc on lc.idlistado_catedras=mll.idlistado_catedras_fk
	inner join ofertas_academicas_disponibles oft on oft.idofertas_disponibles=mtr.idofertas_disponibles_fk
	where mtr.estadoacademico in ('Matriculado','Pre-Inscripto') and mtr.origenmatriculacion in ('Recursante','Regular','Convalidado') and  mtr.estado='Activo' and dtm.estado='Activo' and oft.anho >='2024' and oft.ofertas_academica_fk='$idlistado_ofertas_academica' and  dta.iddatos_alumnos='$iddatos_alumnos' ".$condicionfecha." order by fecha_inicio ";

	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	$styleName="tableRegistroSearch";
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
	$anhocalendario=utf8_encode($valor['anhocalendario']);
	$mes=mes_letra_($mes);
	$idmatriculacionasignatura=utf8_encode($valor['idmatriculacionasignatura']);
	
	$idconvocatoriafk=utf8_encode($valor['idconvocatoriafk']);
	$anho=utf8_encode($valor['anho']);
	$paginahistorico.="<div class='divCalendario2'>
	<div><img src='../es/src/img/flecha.png' class='imgcalendario1' /></div>
	<div style='width:99%'><p class='PtituloCalendario2'>".ucfirst(strtolower($catedra))." - (".$mes." / ".$anhocalendario.")</p></div>
	<div><input name='$catedra' id='$idmatriculacionasignatura' type='button' value='Ver Calendario' class='btnCalendario1' onclick='ver_detalle_calendario(this)' /></div>
	</div>";
	}
	}
	
	if($paginahistorico!=""){
	$pagina.="<div class='divCalendario1' >
	<p class='PtituloCalendario1'>Historicos</p>
	<div class='divCalendario3' >".$paginahistorico."</div>
	</div>"	;
	}else{
	$pagina.="<div class='divCalendario1' >
	<p class='PtituloCalendario1'>Historicos</p>
	<p class='PtituloCalendario3'>No se encontraron catedras!</p>
	</div>"	;	
	}
	
	$message =array("1" => "exito","2" => $pagina,"3" => 1);
	exit_($message);
}
function buscar_horarios_clase($idcatedraasignada){
	$pagina="";
	$sql_select= "Select dtm.idmatriculacion_fk,dtm.idmalla_fk,mtr.idofertas_disponibles_fk, lc.descripcion as catedra, oftr.idconvocatoriafk, oftr.anho
	from detalles_asignatura_matriculacion dtm inner join matriculacion mtr on mtr.idmatriculacion=dtm.idmatriculacion_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join malla mll on mll.idmalla=dtm.idmalla_fk
	inner join listado_catedras lc on lc.idlistado_catedras=mll.idlistado_catedras_fk
	where dtm.idmatriculacionasignatura='$idcatedraasignada'  ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;  
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idmatriculacion_fk=utf8_encode($valor['idmatriculacion_fk']);
	$idmalla_fk=utf8_encode($valor['idmalla_fk']);
	$idofertas_disponibles_fk=utf8_encode($valor['idofertas_disponibles_fk']);
	$catedra=utf8_encode($valor['catedra']);
	$idconvocatoriafk=utf8_encode($valor['idconvocatoriafk']);
	$anho=utf8_encode($valor['anho']);
	
	$sql_select= "Select idasignacion_docente 
	from asignacion_docente where idmalla_fk='$idmalla_fk' and oferta_academica_fk='$idofertas_disponibles_fk' and estado='Activo' limit 1";
	$idasignacion_docente=query_select_atributo_return_($sql_select,"idasignacion_docente");
	if($idasignacion_docente!=""){
	$pagina.=obtener_datos_detalles_horario_clase($idmalla_fk,$idofertas_disponibles_fk);	
	}else{
	$pagina.="<table class='tablForm3'>
	<tr>
	<td class='tdForm2' style='width:33%' >--</td>
	<td class='tdForm2' style='width:33%' >--</td>
	<td class='tdForm2' style='width:33%'>--</td>
	</tr>
	</table>
	";
	}
	}
	}
	
	$message =array("1" => "exito","2" => $pagina,"3" => 1);
	exit_($message);
	
}
function obtener_datos_detalles_horario_clase($idmalla_fk,$idofertas_disponibles_fk){
	$pagina="";
	$sql_select= "Select ad.dia, DATE_FORMAT(ad.hora_inicio, '%H:%i') as hora_inicio , DATE_FORMAT(ad.hora_fin, '%H:%i') as hora_fin , dc.nombre, dc.apellido
	from asignacion_docente ad inner join datos_docentes dc on dc.iddatos_docentes=ad.iddatos_docentes_fk
	where ad.idmalla_fk='$idmalla_fk' and ad.oferta_academica_fk='$idofertas_disponibles_fk' and ad.estado='Activo' ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;  
    $docentename="";  
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
		
	$dia=utf8_encode($valor['dia']);
	$dia=ucfirst(strtolower($dia));
	$hora_inicio=utf8_encode($valor['hora_inicio']);
	$hora_fin=utf8_encode($valor['hora_fin']);
	$nombre=utf8_encode($valor['nombre']);
	$apellido=utf8_encode($valor['apellido']);
	$pagina.="<table class='tablForm3'>
	<tr>
	<td class='tdForm2' style='width:33%' >".$dia."</td>
	<td class='tdForm2' style='width:33%' >".$hora_inicio." Hs.</td>
	<td class='tdForm2' style='width:33%'>".$hora_fin." Hs.</td>
	</tr>
	</table>";
	}
	}
	return $pagina;
}
function buscar_calendario_general($idcatedraasignada){
	$pagina="";
	$sql_select= "Select dtm.idmatriculacion_fk,dtm.idmalla_fk,mtr.idofertas_disponibles_fk, lc.descripcion as catedra, oftr.idconvocatoriafk, oftr.anho
	from detalles_asignatura_matriculacion dtm inner join matriculacion mtr on mtr.idmatriculacion=dtm.idmatriculacion_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join malla mll on mll.idmalla=dtm.idmalla_fk
	inner join listado_catedras lc on lc.idlistado_catedras=mll.idlistado_catedras_fk
	where dtm.idmatriculacionasignatura='$idcatedraasignada'  ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;  
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idmatriculacion_fk=utf8_encode($valor['idmatriculacion_fk']);
	$idmalla_fk=utf8_encode($valor['idmalla_fk']);
	$idofertas_disponibles_fk=utf8_encode($valor['idofertas_disponibles_fk']);
	$idconvocatoriafk=utf8_encode($valor['idconvocatoriafk']);
	$catedra=utf8_encode($valor['catedra']);
	$anho=utf8_encode($valor['anho']);
	$pagina.=obtener_datos_calendario_general($idmalla_fk,$idconvocatoriafk,$anho);
	}
	}
	$message =array("1" => "exito","2" => $pagina,"3" => 1);
	exit_($message);
}
function obtener_datos_calendario_general($idmalla_fk,$idconvocatoriafk,$anho){
	$pagina="";
	$sql_select= "Select cm.fecha_inicio, cm.fecha_fin
	From calendario_modulos cm 
	where cm.idmalla_fk='$idmalla_fk' and cm.idconvocatoriafk='$idconvocatoriafk' and cm.anho='$anho' and cm.estado='Activo' and cm.fecha_inicio IS NOT NULL and cm.fecha_inicio!='' ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$fecha_inicio=utf8_encode($valor['fecha_inicio']);
	$fecha_fin=utf8_encode($valor['fecha_fin']);	
	if($fecha_inicio!="--"){
	$fecha_inicio=format_fecha_($fecha_inicio,"-");
	}
	if($fecha_fin!="--"){
	$fecha_fin=format_fecha_($fecha_fin,"-");
	}
	$pagina.="<table class='tablForm3'>
	<tr>
	<td class='tdForm2' style='width:50%' >".$fecha_inicio."</td>
	<td class='tdForm2' style='width:50%'>".$fecha_fin."</td>
	</tr>
	</table>";
	}
	}	
	return $pagina;
}
function buscar_calendario_examenes($idcatedraasignada){	
	$pagina1="";
	$pagina2="";
	$pagina3="";
	$pagina4="";
	$sql_select= "Select dtm.idmatriculacion_fk,dtm.idmalla_fk,mtr.idofertas_disponibles_fk, lc.descripcion as catedra, oftr.idconvocatoriafk, oftr.anho
	from detalles_asignatura_matriculacion dtm inner join matriculacion mtr on mtr.idmatriculacion=dtm.idmatriculacion_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join malla mll on mll.idmalla=dtm.idmalla_fk
	inner join listado_catedras lc on lc.idlistado_catedras=mll.idlistado_catedras_fk
	where dtm.idmatriculacionasignatura='$idcatedraasignada'  ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;  
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idmatriculacion_fk=utf8_encode($valor['idmatriculacion_fk']);
	$idmalla_fk=utf8_encode($valor['idmalla_fk']);
	$idofertas_disponibles_fk=utf8_encode($valor['idofertas_disponibles_fk']);
	$idconvocatoriafk=utf8_encode($valor['idconvocatoriafk']);
	$catedra=utf8_encode($valor['catedra']);
	$anho=utf8_encode($valor['anho']);
	$data=obtener_datos_calendario_examenes($idmalla_fk,$idconvocatoriafk,$anho);
	$pagina1=$data["pagina1"];
	$pagina2=$data["pagina2"];
	$pagina3=$data["pagina3"];
	$pagina4=$data["pagina4"];		
	}
	}
	
	$message =array("1" => "exito","3" => 1, "4" => $pagina1, "5" => $pagina2, "6" => $pagina3, "7" => $pagina4);
	exit_($message);

}
function obtener_datos_calendario_examenes($idmalla_fk,$idconvocatoriafk,$anho){
	$pagina1="";
	$pagina2="";
	$pagina3="";
	$pagina4="";
	$sql_select= "Select  fecha_inicio_f1, fecha_fin_f1, fecha_inicio_f2, fecha_fin_f2, tipo, DATE_FORMAT(fecha_inicio, '%m') as mes 
	from calendario_actividades where anho='$anho' and idmalla_fk='$idmalla_fk' and idlistado_convocatoria_fk='$idconvocatoriafk' and estado='Activo' and tipo = 'Actividad 1' " ;
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
		
	$fecha_inicio_f1=utf8_encode($valor['fecha_inicio_f1']);
	$fecha_fin_f1=utf8_encode($valor['fecha_fin_f1']);
	$fecha_inicio_f2=utf8_encode($valor['fecha_inicio_f2']);
	$fecha_fin_f2=utf8_encode($valor['fecha_fin_f2']);
		
	if($fecha_inicio_f1!="--"){
	$fecha_inicio_f1=format_fecha_($fecha_inicio_f1,"-");
	}
	if($fecha_fin_f1!="--"){
	$fecha_fin_f1=format_fecha_($fecha_fin_f1,"-");
	}
	if($fecha_inicio_f2!="--"){
	$fecha_inicio_f2=format_fecha_($fecha_inicio_f2,"-");
	}
	if($fecha_fin_f2!="--"){
	$fecha_fin_f2=format_fecha_($fecha_fin_f2,"-");
	}

	$pagina1.="<table class='tablForm3'>
	<tr>
	<td class='tdForm2' style='width:33%' >Ordinaria</td>
	<td class='tdForm2' style='width:33%' >".$fecha_inicio_f1."</td>
	<td class='tdForm2' style='width:33%'>".$fecha_fin_f1."</td>
	</tr>
	</table>";
	$pagina1.="<table class='tablForm3'>
	<tr>
	<td class='tdForm2' style='width:33%' >Ampl. de Plazo</td>
	<td class='tdForm2' style='width:33%' >".$fecha_inicio_f2."</td>
	<td class='tdForm2' style='width:33%'>".$fecha_fin_f2."</td>
	</tr>
	</table>";
	
	}
	}
	
	
	$sql_select= "Select fecha_inicio_f1, fecha_fin_f1, fecha_inicio_f2, fecha_fin_f2, tipo, DATE_FORMAT(fecha_inicio, '%m') as mes 
	from calendario_actividades where anho='$anho' and idmalla_fk='$idmalla_fk' and idlistado_convocatoria_fk='$idconvocatoriafk' and estado='Activo'  and tipo = 'Actividad 2' " ;
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
		
	$fecha_inicio_f1=utf8_encode($valor['fecha_inicio_f1']);
	$fecha_fin_f1=utf8_encode($valor['fecha_fin_f1']);
	$fecha_inicio_f2=utf8_encode($valor['fecha_inicio_f2']);
	$fecha_fin_f2=utf8_encode($valor['fecha_fin_f2']);
		
	if($fecha_inicio_f1!="--"){
	$fecha_inicio_f1=format_fecha_($fecha_inicio_f1,"-");
	}
	if($fecha_fin_f1!="--"){
	$fecha_fin_f1=format_fecha_($fecha_fin_f1,"-");
	}
	if($fecha_inicio_f2!="--"){
	$fecha_inicio_f2=format_fecha_($fecha_inicio_f2,"-");
	}
	if($fecha_fin_f2!="--"){
	$fecha_fin_f2=format_fecha_($fecha_fin_f2,"-");
	}
	
	$pagina2.="<table class='tablForm3'>
	<tr>
	<td class='tdForm2' style='width:33%' >Ordinaria</td>
	<td class='tdForm2' style='width:33%' >".$fecha_inicio_f1."</td>
	<td class='tdForm2' style='width:33%'>".$fecha_fin_f1."</td>
	</tr>
	</table>";
	$pagina2.="<table class='tablForm3'>
	<tr>
	<td class='tdForm2' style='width:33%' >Ampl. de Plazo</td>
	<td class='tdForm2' style='width:33%' >".$fecha_inicio_f2."</td>
	<td class='tdForm2' style='width:33%'>".$fecha_fin_f2."</td>
	</tr>
	</table>";
		
	}
	}
	
	$sql_select= "Select  fecha_inicio_f1, fecha_fin_f1, fecha_inicio_f2, fecha_fin_f2, tipo, DATE_FORMAT(fecha_inicio, '%m') as mes 
	from calendario_actividades where anho='$anho' and idmalla_fk='$idmalla_fk' and idlistado_convocatoria_fk='$idconvocatoriafk' and estado='Activo'  and tipo = 'Actividad 3' " ;
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
		
	$fecha_inicio_f1=utf8_encode($valor['fecha_inicio_f1']);
	$fecha_fin_f1=utf8_encode($valor['fecha_fin_f1']);
	$fecha_inicio_f2=utf8_encode($valor['fecha_inicio_f2']);
	$fecha_fin_f2=utf8_encode($valor['fecha_fin_f2']);
		
	if($fecha_inicio_f1!="--"){
	$fecha_inicio_f1=format_fecha_($fecha_inicio_f1,"-");
	}
	if($fecha_fin_f1!="--"){
	$fecha_fin_f1=format_fecha_($fecha_fin_f1,"-");
	}
	if($fecha_inicio_f2!="--"){
	$fecha_inicio_f2=format_fecha_($fecha_inicio_f2,"-");
	}
	if($fecha_fin_f2!="--"){
	$fecha_fin_f2=format_fecha_($fecha_fin_f2,"-");
	}
	
	$pagina3.="<table class='tablForm3'>
	<tr>
	<td class='tdForm2' style='width:33%' >Ordinaria</td>
	<td class='tdForm2' style='width:33%' >".$fecha_inicio_f1."</td>
	<td class='tdForm2' style='width:33%'>".$fecha_fin_f1."</td>
	</tr>
	</table>";
	$pagina3.="<table class='tablForm3'>
	<tr>
	<td class='tdForm2' style='width:33%' >Ampl. de Plazo</td>
	<td class='tdForm2' style='width:33%' >".$fecha_inicio_f2."</td>
	<td class='tdForm2' style='width:33%'>".$fecha_fin_f2."</td>
	</tr>
	</table>";
	
	}
	}
	
	$sql_select= "Select fecha_inicio_f1, fecha_fin_f1, fecha_inicio_f2, fecha_fin_f2, tipo, DATE_FORMAT(fecha_inicio, '%m') as mes 
	from calendario_actividades where anho='$anho' and idmalla_fk='$idmalla_fk' and idlistado_convocatoria_fk='$idconvocatoriafk' and estado='Activo'  and tipo = 'Actividad 4' " ;
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
		
	$fecha_inicio_f1=utf8_encode($valor['fecha_inicio_f1']);
	$fecha_fin_f1=utf8_encode($valor['fecha_fin_f1']);
	$fecha_inicio_f2=utf8_encode($valor['fecha_inicio_f2']);
	$fecha_fin_f2=utf8_encode($valor['fecha_fin_f2']);
		
	if($fecha_inicio_f1!="--"){
	$fecha_inicio_f1=format_fecha_($fecha_inicio_f1,"-");
	}
	if($fecha_fin_f1!="--"){
	$fecha_fin_f1=format_fecha_($fecha_fin_f1,"-");
	}
	if($fecha_inicio_f2!="--"){
	$fecha_inicio_f2=format_fecha_($fecha_inicio_f2,"-");
	}
	if($fecha_fin_f2!="--"){
	$fecha_fin_f2=format_fecha_($fecha_fin_f2,"-");
	}

	$pagina4.="<table class='tablForm3'>
	<tr>
	<td class='tdForm2' style='width:33%' >Ordinaria</td>
	<td class='tdForm2' style='width:33%' >".$fecha_inicio_f1."</td>
	<td class='tdForm2' style='width:33%'>".$fecha_fin_f1."</td>
	</tr>
	</table>";
	$pagina4.="<table class='tablForm3'>
	<tr>
	<td class='tdForm2' style='width:33%' >Ampl. de Plazo</td>
	<td class='tdForm2' style='width:33%' >".$fecha_inicio_f2."</td>
	<td class='tdForm2' style='width:33%'>".$fecha_fin_f2."</td>
	</tr>
	</table>";
	
	}
	}
	
	$data["pagina1"]=$pagina1;
	$data["pagina2"]=$pagina2;
	$data["pagina3"]=$pagina3;
	$data["pagina4"]=$pagina4;
	
	return $data;
}
function buscar_calendario_solicitudes($idcatedraasignada){	
	$pagina1="";
	$pagina2="";
	$pagina3="";
	$sql_select= "Select dtm.idmatriculacion_fk,dtm.idmalla_fk,mtr.idofertas_disponibles_fk, lc.descripcion as catedra, oftr.idconvocatoriafk, oftr.anho
	from detalles_asignatura_matriculacion dtm inner join matriculacion mtr on mtr.idmatriculacion=dtm.idmatriculacion_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join malla mll on mll.idmalla=dtm.idmalla_fk
	inner join listado_catedras lc on lc.idlistado_catedras=mll.idlistado_catedras_fk
	where dtm.idmatriculacionasignatura='$idcatedraasignada'  ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;  
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idmatriculacion_fk=utf8_encode($valor['idmatriculacion_fk']);
	$idmalla_fk=utf8_encode($valor['idmalla_fk']);
	$idofertas_disponibles_fk=utf8_encode($valor['idofertas_disponibles_fk']);
	$idconvocatoriafk=utf8_encode($valor['idconvocatoriafk']);
	$catedra=utf8_encode($valor['catedra']);
	$anho=utf8_encode($valor['anho']);
	$data=obtener_datos_calendario_solicitudes($idmalla_fk,$idconvocatoriafk,$anho);
	$pagina1=$data["pagina1"];
	$pagina2=$data["pagina2"];
	$pagina3=$data["pagina3"];
	}
	}
	
	$message =array("1" => "exito","3" => 1, "4"=> $pagina1, "5"=> $pagina2, "6"=> $pagina3);
	exit_($message);

}
function obtener_datos_calendario_solicitudes($idmalla_fk,$idconvocatoriafk,$anho){
	$pagina1="";
	$pagina2="";
	$pagina3="";
	$sql_select= "Select cs.fecha_inicio, cs.fecha_fin, cs.fecha_inicio_examen, cs.fecha_fin_examen From calendario_solicitudes cs where cs.idmalla_fk='$idmalla_fk' and cs.idconvocatoriafk='$idconvocatoriafk' and cs.anho='$anho' and cs.tipo='1' and cs.estado='Activo' and cs.fecha_inicio IS NOT NULL and cs.fecha_inicio!='' " ;
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
		
	$fecha_inicio=utf8_encode($valor['fecha_inicio']);
	$fecha_fin=utf8_encode($valor['fecha_fin']);
	$fecha_inicio_examen=utf8_encode($valor['fecha_inicio_examen']);
	$fecha_fin_examen=utf8_encode($valor['fecha_fin_examen']);
		
	if($fecha_inicio!="--"){
	$fecha_inicio=format_fecha_($fecha_inicio,"-");
	}
	if($fecha_fin!="--"){
	$fecha_fin=format_fecha_($fecha_fin,"-");
	}	
	if($fecha_inicio_examen!="--"){
	$fecha_inicio_examen=format_fecha_($fecha_inicio_examen,"-");
	}
	if($fecha_fin_examen!="--"){
	$fecha_fin_examen=format_fecha_($fecha_fin_examen,"-");
	}

	$pagina1.="<table class='tablForm3'>
	<tr>
	<td class='tdForm2' style='width:33%' >Solicitud</td>
	<td class='tdForm2' style='width:33%' >".$fecha_inicio."</td>
	<td class='tdForm2' style='width:33%'>".$fecha_fin."</td>
	</tr>
	</table>";
	$pagina1.="<table class='tablForm3'>
	<tr>
	<td class='tdForm2' style='width:33%' >Examen</td>
	<td class='tdForm2' style='width:33%' >".$fecha_inicio_examen."</td>
	<td class='tdForm2' style='width:33%'>".$fecha_fin_examen."</td>
	</tr>
	</table>";
	
	}
	}
	
	$sql_select= "Select cs.fecha_inicio, cs.fecha_fin, cs.fecha_inicio_examen, cs.fecha_fin_examen From calendario_solicitudes cs where cs.idmalla_fk='$idmalla_fk' and cs.idconvocatoriafk='$idconvocatoriafk' and cs.anho='$anho' and cs.tipo='2' and cs.estado='Activo' and cs.fecha_inicio IS NOT NULL and cs.fecha_inicio!='' " ;
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
		
	$fecha_inicio=utf8_encode($valor['fecha_inicio']);
	$fecha_fin=utf8_encode($valor['fecha_fin']);
	$fecha_inicio_examen=utf8_encode($valor['fecha_inicio_examen']);
	$fecha_fin_examen=utf8_encode($valor['fecha_fin_examen']);
		
	if($fecha_inicio!="--"){
	$fecha_inicio=format_fecha_($fecha_inicio,"-");
	}
	if($fecha_fin!="--"){
	$fecha_fin=format_fecha_($fecha_fin,"-");
	}	
	if($fecha_inicio_examen!="--"){
	$fecha_inicio_examen=format_fecha_($fecha_inicio_examen,"-");
	}
	if($fecha_fin_examen!="--"){
	$fecha_fin_examen=format_fecha_($fecha_fin_examen,"-");
	}

	
	$pagina2.="<table class='tablForm3'>
	<tr>
	<td class='tdForm2' style='width:33%' >Solicitud</td>
	<td class='tdForm2' style='width:33%' >".$fecha_inicio."</td>
	<td class='tdForm2' style='width:33%'>".$fecha_fin."</td>
	</tr>
	</table>";
	$pagina2.="<table class='tablForm3'>
	<tr>
	<td class='tdForm2' style='width:33%' >Examen</td>
	<td class='tdForm2' style='width:33%' >".$fecha_inicio_examen."</td>
	<td class='tdForm2' style='width:33%'>".$fecha_fin_examen."</td>
	</tr>
	</table>";
	
	}
	}
	
	$sql_select= "Select cs.fecha_inicio, cs.fecha_fin,  cs.fecha_inicio_examen, cs.fecha_fin_examen From calendario_solicitudes cs where cs.idmalla_fk='$idmalla_fk' and cs.idconvocatoriafk='$idconvocatoriafk' and cs.anho='$anho' and cs.tipo='3' and cs.estado='Activo' and cs.fecha_inicio IS NOT NULL and cs.fecha_inicio!='' " ;
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
		
	$fecha_inicio=utf8_encode($valor['fecha_inicio']);
	$fecha_fin=utf8_encode($valor['fecha_fin']);
	$fecha_inicio_examen=utf8_encode($valor['fecha_inicio_examen']);
	$fecha_fin_examen=utf8_encode($valor['fecha_fin_examen']);
		
	if($fecha_inicio!="--"){
	$fecha_inicio=format_fecha_($fecha_inicio,"-");
	}
	if($fecha_fin!="--"){
	$fecha_fin=format_fecha_($fecha_fin,"-");
	}	
	if($fecha_inicio_examen!="--"){
	$fecha_inicio_examen=format_fecha_($fecha_inicio_examen,"-");
	}
	if($fecha_fin_examen!="--"){
	$fecha_fin_examen=format_fecha_($fecha_fin_examen,"-");
	}

	$pagina3.="<table class='tablForm3'>
	<tr>
	<td class='tdForm2' style='width:33%' >Solicitud</td>
	<td class='tdForm2' style='width:33%' >".$fecha_inicio."</td>
	<td class='tdForm2' style='width:33%'>".$fecha_fin."</td>
	</tr>
	</table>";
	$pagina3.="<table class='tablForm3'>
	<tr>
	<td class='tdForm2' style='width:33%' >Examen</td>
	<td class='tdForm2' style='width:33%' >".$fecha_inicio_examen."</td>
	<td class='tdForm2' style='width:33%'>".$fecha_fin_examen."</td>
	</tr>
	</table>";
	
	
	}
	}
	
	$data["pagina1"]=$pagina1;
	$data["pagina2"]=$pagina2;
	$data["pagina3"]=$pagina3;
	return $data;
}

verificar($operacion);
?>