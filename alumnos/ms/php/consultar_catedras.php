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
include("wsconsultarcalificaciones.php");
include("wsestadocuenta.php");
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
	if($operacion=="buscar_datos_catedra")
	{
	$anho=$_POST['anho'];
    $anho = utf8_decode($anho);
	preparar_variables($anho);
	$curso=$_POST['curso'];
    $curso = utf8_decode($curso);
	preparar_variables($curso);
	$idcarrera=$_POST['idcarrera'];
    $idcarrera = utf8_decode($idcarrera);
	preparar_variables($idcarrera);
	$tiporeclamo=$_POST['tiporeclamo'];
    $tiporeclamo = utf8_decode($tiporeclamo);
	preparar_variables($tiporeclamo);
	$catedra=$_POST['catedra'];
    $catedra = utf8_decode($catedra);
	preparar_variables($catedra);
	buscar_datos_catedra($anho,$curso,$idcarrera,$tiporeclamo,$catedra,$user);
	}
	if($operacion=="buscar_datos_catedras_ampliacion")
	{
	$anho=$_POST['anho'];
    $anho = utf8_decode($anho);
	preparar_variables($anho);
	$curso=$_POST['curso'];
    $curso = utf8_decode($curso);
	preparar_variables($curso);
	$idcarrera=$_POST['idcarrera'];
    $idcarrera = utf8_decode($idcarrera);
	preparar_variables($idcarrera);
	$catedra=$_POST['catedra'];
    $catedra = utf8_decode($catedra);
	preparar_variables($catedra);
	buscar_datos_catedras_ampliacion($anho,$curso,$idcarrera,$catedra,$user);
	}
	if($operacion=="buscar_datos_catedra_solicitud_examen")
	{
	$idcarrera=$_POST['idcarrera'];
    $idcarrera = utf8_decode($idcarrera);
	preparar_variables($idcarrera);
	buscar_datos_catedra_solicitud_examen($idcarrera,$user);
	}
	
	if($operacion=="buscar_datos_catedra_solicitud_examen_enviadas")
	{
	$idcarrera=$_POST['idcarrera'];
    $idcarrera = utf8_decode($idcarrera);
	preparar_variables($idcarrera);
	buscar_datos_catedra_solicitud_examen_enviadas($idcarrera,$user);
	}
	
}
function buscar_datos_catedra_solicitud_examen_enviadas($idcarrera,$user){
	$pagina="";
	$sql_select="Select se.tipo, lc.descripcion as catedraname, se.estado_proceso
	from solicitudes_examen se inner join matriculacion mtr on mtr.idmatriculacion=se.idmatriculacion_fk
	inner join datos_alumnos dta on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oft on oft.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=oft.ofertas_academica_fk
	inner join aranceles ar on ar.idaranceles=se.idaranceles_fk 
	inner join listado_aranceles la on la.idlistado_aranceles=ar.idlistado_aranceles_fk
	inner join listado_catedras lc on lc.idlistado_catedras=se.idlistado_catedras_fk
	inner join listado_convocatoria ltc on ltc.idlistado_convocatoria=oft.idconvocatoriafk
	inner join malla mll on mll.idlistado_catedras_fk=lc.idlistado_catedras and mll.ofertas_academica_fk=lto.idlistado_ofertas_academica and mll.curso=oft.curso and mll.semestre=oft.semestre and  mll.categoria=oft.categoria
	where se.estado='Activo' and dta.iddatos_alumnos='$user' and oft.ofertas_academica_fk='$idcarrera' order by se.idsolicitudes_examen desc ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
 	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{

	$catedraname=utf8_encode($valor['catedraname']);
	$tipo=utf8_encode($valor['tipo']);
	$estado_proceso=utf8_encode($valor['estado_proceso']);
	if($tipo=="suficiencia"){
	$pestadotipo='<p class="PtituloSolicitudesAcademicas5" style="width:  95%;">Suficiencia</p>';	
	}
	if($tipo=="sustitutivo"){
	$pestadotipo='<p class="PtituloSolicitudesAcademicas5" style="width:  95%;">Sustitutivo</p>';	
	}	
	if($tipo=="extraordinario"){
	$pestadotipo='<p class="PtituloSolicitudesAcademicas5" style="width: 95%;">Extraordinario</p>';	
	}	
	$pestadoproceso='<p class="PtituloSolicitudesAcademicas5" style="width:  95%;">--</p>';	
	if($estado_proceso=="Pendiente"){
	$pestadoproceso='<p class="PtituloSolicitudesAcademicas5" style="width: 95%;  background-color: #b7683a7d;color: #e74200;">Pend. de Pago</p>';	
	}	
	if($estado_proceso=="Pagado"){
	$pestadoproceso='<p class="PtituloSolicitudesAcademicas5" style="width:  95%; background-color: #673ab77d;color: #290072;">Solic. Pagada</p>';	
	}	

	$pagina.="<div class='divSolicitudesAcademicas3' style='display: inline-block;width: 100%;' >
	<div style='width:100%'><p class='PtituloSolicitudesAcademicas4'>".$catedraname."</p></div>
	<div style='display: flex;justify-content: center;align-items: center; width: 96%;'><div style='width: 49%;display: flex;justify-content: center;align-items: center;'>".$pestadoproceso."</p></div>
	<div style='width: 49%;display: flex;justify-content: center;align-items: center;'>".$pestadotipo."</p></div></div>
	</div>";

	
	}
	}
 
	$message =array("1" => "exito","2" => $pagina,"3" => 1);
	exit_($message);
}
function buscar_datos_catedra($anho,$curso,$idcarrera,$tiporeclamo,$catedra,$iddatos_alumnos)
{
	$pagina='';	
	$condicioncurso="";
	if($curso!=""){
	$condicioncurso=" and oftr.curso='$curso'";	
	}
	$condicionanho="";
	if($anho!=""){
	$condicionanho=" and oftr.anho='$anho' ";	
	}
	$condicioncatedra="";
	if($catedra!=""){
	$condicioncatedra=" and  lc.descripcion like '%".$catedra."%'  ";	
	}	
	$sql_select= "Select  mtr.idmatriculacion, lc.descripcion as catedra,lc.idlistado_catedras,mll.idmalla, mtr.idofertas_disponibles_fk, oftr.idconvocatoriafk, oftr.curso, oftr.anho
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join detalles_asignatura_matriculacion dtm on dtm.idmatriculacion_fk=mtr.idmatriculacion
	inner join malla mll on mll.idmalla=dtm.idmalla_fk
	inner join listado_catedras lc on lc.idlistado_catedras=mll.idlistado_catedras_fk
	where lc.codigo!='M01' and mtr.estadoacademico in ('Matriculado','Pre-Inscripto') and mtr.origenmatriculacion in ('Recursante','Regular','Convalidado','Homologado') and mtr.estado='Activo' and dtm.estado='Activo' and oftr.ofertas_academica_fk='$idcarrera' and dta.iddatos_alumnos='$iddatos_alumnos' ".$condicioncurso.$condicionanho.$condicioncatedra."  order by  CAST(mll.modulo AS UNSIGNED) ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{

	$catedra=utf8_encode($valor['catedra']);
	$idlistado_catedras=utf8_encode($valor['idlistado_catedras']);
	$idmalla=utf8_encode($valor['idmalla']);
	$idofertas_disponibles_fk=utf8_encode($valor['idofertas_disponibles_fk']);
	$idmatriculacion=utf8_encode($valor['idmatriculacion']);
	$idconvocatoriafk=utf8_encode($valor['idconvocatoriafk']);
	$curso=utf8_encode($valor['curso']);
	$anho=utf8_encode($valor['anho']);
	$titulocalificacion="";
	$data_=obtener_datos_cabecera_calificacion($idmalla,$idofertas_disponibles_fk);
	$idcabecera_calificaciones=$data_["idcabecera_calificaciones"];
	$idcabecera_proceso_calificacion=$data_["idcabecera_proceso_calificacion"];
	$data_=obtener_datos_calificacion_alumnos($idmatriculacion,$idcabecera_calificaciones,$idcabecera_proceso_calificacion);
	$idcalifacion=$data_["iddetalles_calificaciones"];
	$calificacion=$data_["calificaciones"];
	$califcacion_recup=$data_["califcacion_recup"];
	$observacion="--";
	$inptcheck="";
	$style_="display:none";	
	$data=buscar_datos_de_catedras_correcion($idmalla,$idconvocatoriafk,$anho,$idmatriculacion);
	$ctrl_ampliacion=$data["controlfecha"];
		
	if($ctrl_ampliacion=="1"){
	$estadocontrol="";
	$calificacionpend="";
	$datamoodle=obtener_calificaciones_moodle($idmalla,$idmatriculacion,$idofertas_disponibles_fk);
	$calificacionmoodel=$datamoodle["calificacion"];
	$estadoverificacion=$datamoodle["estadoverificacion"];
	$titulocalificacion="Calif.".$calificacionmoodel;
	$controlv="1";
	if($tiporeclamo=="1"){
	if($calificacionmoodel=="2"  || $calificacionmoodel=="3" || $calificacionmoodel=="4" || $calificacionmoodel=="5"){
	$observacion="Esta catedra ya cuenta con una calificaci贸n (".$calificacionmoodel.")";
	$inptcheck="";
	$style_="display:none";	
	}else{
	$inptcheck="<input nickname='$anho' give-name='$curso'  id='$idlistado_catedras' name='check_catedras_solicitud_calificacion'  type='checkbox'  onclick='seleccionar_catedras_solicitudes_academicas()'  />";
	$observacion="";
	$style_="";	
	}
	}
	
	if($tiporeclamo=="2"){
	if($calificacionmoodel==""  || $calificacionmoodel=="1"  || $calificacionmoodel=="Pendiente"){
	$observacion="Aun no tienes una calificaci贸n";			
	$inptcheck="";
	$style_="display:none";		
	}else{
	$inptcheck="<input nickname='$anho' give-name='$curso' id='$idlistado_catedras' name='check_catedras_solicitud_calificacion'  type='checkbox'  onclick='seleccionar_catedras_solicitudes_academicas()'  />";
	$observacion="";
	$style_="";	
	}	
	}
	
	$sql_select="Select idreclamosacademicos from reclamos_academicos_calificaciones where estado_tarea!='Sin-Entrega' and tipo_reclamo='$tiporeclamo' and iddatos_alumnos_fk='$iddatos_alumnos' and idlistado_catedras_fk='$idlistado_catedras' and anho='$anho' and curso='$curso' limit 1";
	$idreclamosacademicos=obtener_ultima_id($sql_select,"idreclamosacademicos");
	if($idreclamosacademicos!=""){
	$observacion="Ya se envio una solicitud de esta catedra";			
	$inptcheck="";	
	$style_="display:none";	
	}
	}else{
	$observacion="El calendario se encuentra cerrado";			
	$inptcheck="";	
	$style_="display:none";		
	}
	
	
	
	if($inptcheck!=""){
	$pagina.="<div class='divSolicitudesAcademicas3' ".$style_." title='$observacion'>
	<div>".$inptcheck."</div>
	<div style='width:100%'><p class='PtituloSolicitudesAcademicas4'>".$catedra."</p></div>
	<div><p class='PtituloSolicitudesAcademicas5'>".$titulocalificacion."</p></div>
	</div>";
	}

	}
	}
 
	$message =array("1" => "exito","2" => $pagina,"3" => 1);
	exit_($message);
}

function buscar_datos_catedras_ampliacion($anho,$curso,$idcarrera,$catedra,$iddatos_alumnos)
{
	$pagina='';	
	$condicioncurso="";
	if($curso!=""){
	$condicioncurso=" and oftr.curso='$curso'";	
	}
	$condicionanho="";
	if($anho!=""){
	$condicionanho=" and oftr.anho='$anho' ";	
	}
	$condicioncatedra="";
	if($catedra!=""){
	$condicioncatedra=" and  lc.descripcion like '%".$catedra."%'  ";	
	}
	$sql_select= "Select  mtr.idmatriculacion, lc.descripcion as catedra,lc.idlistado_catedras,mll.idmalla, mtr.idofertas_disponibles_fk, oftr.idconvocatoriafk,oftr.curso,oftr.anho
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join detalles_asignatura_matriculacion dtm on dtm.idmatriculacion_fk=mtr.idmatriculacion
	inner join malla mll on mll.idmalla=dtm.idmalla_fk
	inner join listado_catedras lc on lc.idlistado_catedras=mll.idlistado_catedras_fk
	where lc.codigo!='M01' and mtr.estadoacademico in ('Matriculado','Pre-Inscripto') and mtr.origenmatriculacion in ('Recursante','Regular','Convalidado','Homologado') and mtr.estado='Activo' and dtm.estado='Activo' and oftr.ofertas_academica_fk='$idcarrera'  and dta.iddatos_alumnos='$iddatos_alumnos' ".$condicioncatedra.$condicioncurso.$condicionanho." order by  CAST(mll.modulo AS UNSIGNED) ";
	
	
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{

	$catedra=utf8_encode($valor['catedra']);
	$idlistado_catedras=utf8_encode($valor['idlistado_catedras']);
	$idmalla=utf8_encode($valor['idmalla']);
	$idofertas_disponibles_fk=utf8_encode($valor['idofertas_disponibles_fk']);
	$idmatriculacion=utf8_encode($valor['idmatriculacion']);
	$idconvocatoriafk=utf8_encode($valor['idconvocatoriafk']);
	$curso=utf8_encode($valor['curso']);
	$anho=utf8_encode($valor['anho']);
	
	$data_=obtener_datos_cabecera_calificacion($idmalla,$idofertas_disponibles_fk);
	$idcabecera_calificaciones=$data_["idcabecera_calificaciones"];
	$idcabecera_proceso_calificacion=$data_["idcabecera_proceso_calificacion"];
	$data_=obtener_datos_calificacion_alumnos($idmatriculacion,$idcabecera_calificaciones,$idcabecera_proceso_calificacion);
	$idcalifacion=$data_["iddetalles_calificaciones"];
	$calificacion=$data_["calificaciones"];
	$califcacion_recup=$data_["califcacion_recup"];
		
	$estadocontrol="";
	$calificacionpend="";
	$datamoodle=obtener_calificaciones_moodle($idmalla,$idmatriculacion,$idofertas_disponibles_fk);
	$calificacionmoodel=$datamoodle["calificacion"];
	$estadoverificacion=$datamoodle["estadoverificacion"];
	$titulocalificacion="Calif. ".$calificacionmoodel;
	$controlfecha=buscar_datos_de_catedras_ampliacion($idmalla,$idconvocatoriafk,$anho,$idmatriculacion);	
	
	if($controlfecha!=""){
		
	if($calificacionmoodel=="5"){
	$observacion="Ya cuentas con una calificacion (".$calificacionmoodel.")";		
	$inptcheck="";	
	$style_="style='display:none'";		
	}else{
	
	date_default_timezone_set('America/Asuncion');  
	$fechaactual = date('Y-m-d', time()); 
	if($controlfecha!=""){
	$inptcheck="<input nickname='$anho' give-name='$curso' id='$idlistado_catedras' name='check_catedras_solicitud_ampliacion'  type='checkbox' onclick='seleccionar_catedras_solicitudes_recuperacion()'  />";
	$observacion="";
	$style_="";		
	}else{
	$observacion="El calendario se encuentra cerrado ";		
	$inptcheck="";	
	$style_="style='display:none'";				
	}
	}
	
	}else{
	$observacion="El calendario se encuentra cerrado ";
	$inptcheck="";	
	$style_="style='display:none'";			
	}
	
	$sql_select="Select idreclamosampliacion from reclamos_academicos_ampliacion where  iddatos_alumnos_fk='$iddatos_alumnos' and idlistado_catedras_fk='$idlistado_catedras' and anho='$anho' and curso='$curso' limit 1";
	$idreclamosampliacion=obtener_ultima_id($sql_select,"idreclamosampliacion");
	if($idreclamosampliacion!=""){
	$observacion="Ya se envio una solicitud de esta catedra";		
	$inptcheck="";	
	$style_="style='display:none'";			
	}
	
			

	if($inptcheck!=""){
	$pagina.="<div class='divSolicitudesAcademicas3' ".$style_." title='$observacion'>
	<div>".$inptcheck."</div>
	<div style='width:100%'><p class='PtituloSolicitudesAcademicas4'>".$catedra."</p></div>
	<div><p class='PtituloSolicitudesAcademicas5'>".$titulocalificacion."</p></div>
	</div>";
	
	}
	

	}
	}
 
	$message =array("1" => "exito","2" => $pagina,"3" => 1);
	exit_($message);
}

function buscar_datos_catedra_solicitud_examen($idcarrera,$iddatos_alumnos){
	$pagina="";
	/*
	FORMATO 1
	*/
	$pagina.=buscar_datos_catedra_solicitud_examen_($idcarrera,1,$iddatos_alumnos);
	$pagina.=buscar_datos_catedra_solicitud_examen_($idcarrera,2,$iddatos_alumnos);
	/*
	FORMATO 2
	*/
	$pagina.=buscar_datos_catedra_solicitud_examen_recuperatorio($idcarrera,3,$iddatos_alumnos);
	$message =array("1" => "exito","2" => $pagina,"3" => 1);
	exit_($message);
	
}

function buscar_datos_catedra_solicitud_examen_($idcarrera,$tiposolicitud,$iddatos_alumnos)
{
	inactivar_solicitudes();	
	$pagina='';	
	$registrocargado='0';	
	$sql_select= "Select  mtr.idmatriculacion, lc.descripcion as catedra,lc.idlistado_catedras,mll.idmalla, mtr.idofertas_disponibles_fk, oftr.idconvocatoriafk,oftr.curso,oftr.anho,oftr.semestre,oftr.ofertas_academica_fk, mtr.iddatos_alumnos_fk, oftr.cod_arancel_fk
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join detalles_asignatura_matriculacion dtm on dtm.idmatriculacion_fk=mtr.idmatriculacion
	inner join malla mll on mll.idmalla=dtm.idmalla_fk
	inner join listado_catedras lc on lc.idlistado_catedras=mll.idlistado_catedras_fk
	where oftr.anho<='2025' and lc.codigo!='M01' and mtr.estadoacademico in ('Matriculado','Pre-Inscripto') and mtr.origenmatriculacion in ('Recursante','Regular','Convalidado','Homologado') and mtr.estado='Activo' and dtm.estado='Activo' and oftr.ofertas_academica_fk='$idcarrera'  and dta.iddatos_alumnos='$iddatos_alumnos'  group by  lc.idlistado_catedras order by oftr.anho, oftr.curso, CAST(mll.modulo AS UNSIGNED)   ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	$controlmatricula="";
	$saldo="0";
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{

	$catedra=utf8_encode($valor['catedra']);
	$idlistado_catedras=utf8_encode($valor['idlistado_catedras']);
	$idmalla=utf8_encode($valor['idmalla']);
	$idofertas_disponibles_fk=utf8_encode($valor['idofertas_disponibles_fk']);
	$idmatriculacion=utf8_encode($valor['idmatriculacion']);
	$idconvocatoriafk=utf8_encode($valor['idconvocatoriafk']);
	$ofertas_academica_fk=utf8_encode($valor['ofertas_academica_fk']);
	$curso=utf8_encode($valor['curso']);
	$anho=utf8_encode($valor['anho']);
	$semestre=utf8_encode($valor['semestre']);
	$iddatos_alumnos_fk=utf8_encode($valor['iddatos_alumnos_fk']);
	$cod_arancel_fk=utf8_encode($valor['cod_arancel_fk']);
	

	$inptcheck="";
	$observacion="";
	$controltipoexamen="";
	$idaranceles="";
	$costoarancel="";
	$observacion="--";
	$data=controlar_fechas_solicitudes($idmalla,$idconvocatoriafk,$anho,$tiposolicitud,$idmatriculacion);
	$controlfecha=$data["controlfecha"];
	$divobservacioncalendario="";
	$saldo=0;
	$casos_="0";
	if($saldo==0){	
	$datamoodle=obtener_calificaciones_moodle($idmalla,$idmatriculacion,$idofertas_disponibles_fk);
	$totalpuntos=$datamoodle["totalpuntos"];
	$calificacionmoodel=$datamoodle["calificacion"];
	$estadoverificacion=$datamoodle["estadoverificacion"];
	$controltipoexamen=$datamoodle["tipoconfigcalif"];
	
	if($tiposolicitud=="1"){	
	$sql_select= "Select iddetalles_expciones_malla from detalles_expciones_malla where id_excepciones_mallas_fk='3' and idmalla_fk='$idmalla' limit 1";
	$ctrlsolicitud=query_select_atributo_return_($sql_select,"iddetalles_expciones_malla");
	if($ctrlsolicitud==""){
	$ctrl=0;		
	if($totalpuntos>0 && $calificacionmoodel<5){
	$ctrl=1;
	$controlcalificacion="1";
	}
	
	if($ctrl==1){
	$data_=obtener_datos_arancel("31",$curso,$semestre,$anho,$ofertas_academica_fk);
	$idaranceles=$data_["idaranceles"];
	$costoarancel=$data_["costoarancel"];
	$tiposolicitud_="sustitutivo";	
	$observacion="Exam. Sustitutivo";
	if($idaranceles!=""){
	$ctrl=obtener_info_solicitud_examen("sustitutivo",$idlistado_catedras,$idmatriculacion,$idaranceles);
	if($ctrl==""){
	$casos_="1";
	}else{
	$casos_="2";	
	}	
	}else{
	$casos_="3";	
	}
	}
	}
	}	
	
	if($tiposolicitud=="2"){	
	$sql_select= "Select iddetalles_expciones_malla from detalles_expciones_malla where id_excepciones_mallas_fk='2' and idmalla_fk='$idmalla' limit 1";	
	$ctrlsolicitud=query_select_atributo_return_($sql_select,"iddetalles_expciones_malla");		
	if($ctrlsolicitud==""){
	$ctrl=0;	
	if($totalpuntos==0){
	$ctrl=1;
	$controlcalificacion="1";
	}		
	if($ctrl==1){
	$data_=obtener_datos_arancel("32",$curso,$semestre,$anho,$ofertas_academica_fk);
	$idaranceles=$data_["idaranceles"];
	$costoarancel=$data_["costoarancel"];	
	$tiposolicitud_="suficiencia";
	$observacion="Exam. Suficiencia";
	if($idaranceles!=""){
	$ctrl=obtener_info_solicitud_examen("suficiencia",$idlistado_catedras,$idmatriculacion,$idaranceles);
	if($ctrl==""){
	$casos_="1";		
	}else{
	$casos_="2";		
	}
	}else{
	$casos_="3";		
	}
	}
	}
	}

	}
	
	
	if($casos_=="1"){
	$inptcheck="<input nickname='$idmatriculacion'  id='$idlistado_catedras' additional-name='$tiposolicitud_'  name='check_catedras_solicitud_examen'  type='checkbox' family-name='$idaranceles'  give-name='$costoarancel' onclick='calcular_total_solicitud_examen()' />";
	}
	if($casos_=="2"){
	$inptcheck="";
	$observacion="Solicitud Enviada.";	
	}
	if($casos_=="3"){
	$divobservacioncalendario="<div><p class='ptitulosolicitudesexamenes6'>Falta asignar el arancel</p></div>";
	$inptcheck="<input  type='checkbox' disabled  />";	
	}

	if($casos_=="1" || $casos_=="3"){
	if($controlfecha=="0"){
	$divobservacioncalendario="<div><p class='ptitulosolicitudesexamenes6'>Sin Calendario</p></div>";
	$inptcheck="<input  type='checkbox' disabled />";
	$inptcheck="";
	}	
	if($controlfecha=="3"){
	$inptcheck="";
	}	
	}
	






    $controltipoexamen="Puntaje Mayor" ;
	if($inptcheck!=""){
	if($controltipoexamen=="Puntaje Mayor" || $controltipoexamen==""){
	$pagina.="<div class='divsoliitudesexamenes5' >
	<div class='divsoliitudesexamenes3' >
	<div>".$inptcheck."</div>
	<div style='width:100%'><p class='ptitulosolicitudesexamenes2'>".$catedra."</p></div>
	<div><p class='ptitulosolicitudesexamenes3'>".$observacion."</p></div>
	</div>
	".$divobservacioncalendario."
	</div>";
	}
	}
	$registrocargado=$registrocargado+1;

	
	}
	}
	
	return $pagina;      
}

function buscar_datos_catedra_solicitud_examen_recuperatorio($idcarrera,$tiposolicitud,$iddatos_alumnos)
{
		
	$pagina='';	
	$registrocargado='0';	
	$sql_select= "Select  mtr.idmatriculacion, lc.descripcion as catedra,lc.idlistado_catedras,mll.idmalla, mtr.idofertas_disponibles_fk, oftr.idconvocatoriafk,oftr.curso,oftr.anho,oftr.semestre,oftr.ofertas_academica_fk, mtr.iddatos_alumnos_fk, oftr.cod_arancel_fk,
	IFNULL((Select DATE_FORMAT(cm.fecha_inicio, '%m') From calendario_modulos cm where cm.idmalla_fk=mll.idmalla and cm.idconvocatoriafk=oftr.idconvocatoriafk and cm.anho=oftr.anho and cm.estado='Activo' and cm.fecha_inicio IS NOT NULL and cm.fecha_inicio!=''  limit 1),'--') as mesejecucion
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join detalles_asignatura_matriculacion dtm on dtm.idmatriculacion_fk=mtr.idmatriculacion
	inner join malla mll on mll.idmalla=dtm.idmalla_fk
	inner join listado_catedras lc on lc.idlistado_catedras=mll.idlistado_catedras_fk
	where oftr.anho>='2026' and lc.codigo!='M01' and  mtr.estadoacademico in ('Matriculado','Pre-Inscripto') and mtr.origenmatriculacion in ('Recursante','Regular','Convalidado','Homologado') and  mtr.estado='Activo' and dtm.estado='Activo' and oftr.ofertas_academica_fk='$idcarrera'  and dta.iddatos_alumnos='$iddatos_alumnos'  group by  lc.idlistado_catedras order by oftr.anho, oftr.curso, CAST(mll.modulo AS UNSIGNED)   ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	$controlmatricula="";
	$saldo="0";
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{

	$catedra=utf8_encode($valor['catedra']);
	$idlistado_catedras=utf8_encode($valor['idlistado_catedras']);
	$idmalla=utf8_encode($valor['idmalla']);
	$idofertas_disponibles_fk=utf8_encode($valor['idofertas_disponibles_fk']);
	$idmatriculacion=utf8_encode($valor['idmatriculacion']);
	$idconvocatoriafk=utf8_encode($valor['idconvocatoriafk']);
	$ofertas_academica_fk=utf8_encode($valor['ofertas_academica_fk']);
	$curso=utf8_encode($valor['curso']);
	$anho=utf8_encode($valor['anho']);
	$semestre=utf8_encode($valor['semestre']);
	$iddatos_alumnos_fk=utf8_encode($valor['iddatos_alumnos_fk']);
	$cod_arancel_fk=utf8_encode($valor['cod_arancel_fk']);
	$mesejecucion=utf8_encode($valor['mesejecucion']);
	
	$inptcheck="";
	$casos_="0";
	$saldo=0;
	$data_=obtener_datos_arancel("101",$curso,$semestre,$anho,$ofertas_academica_fk);
	$idaranceles=$data_["idaranceles"];
	$costoarancel=$data_["costoarancel"];	
	$data=controlar_fechas_solicitudes($idmalla,$idconvocatoriafk,$anho,4,$idmatriculacion);
	$controlfecha=$data["controlfecha"];
	$datamoodle=obtener_calificaciones_moodle($idmalla,$idmatriculacion,$idofertas_disponibles_fk);
	$calificacionmoodel=$datamoodle["calificacion"];
	$controltipoexamen=$datamoodle["tipoconfigcalif"];
	$controlsolicitud=obtener_info_solicitud_examen("extraordinario",$idlistado_catedras,$idmatriculacion,$idaranceles);
	if($controlsolicitud==""){
	$estadopagado=controlexcepcionpagoextraodinario($idmatriculacion,$mesejecucion);	
	if($calificacionmoodel=="1"){	
	if($estadopagado=="Pagado"){
	$costoarancel=1;	
	}	
	if($idaranceles!=""){
	$casos_="1";
		
	}else{
	$casos_="3";	
	}
	}
	}else{
	$casos_="2";	
	}

	if($casos_=="1"){
	$inptcheck="<input nickname='$idmatriculacion'  id='$idlistado_catedras' additional-name='extraordinario'  name='check_catedras_solicitud_examen'  type='checkbox' family-name='$idaranceles'  give-name='$costoarancel' onclick='calcular_total_solicitud_examen()' />";
	if($controlfecha=="0"){
	$divobservacioncalendario="<div><p class='ptitulosolicitudesexamenes6'>Sin Calendario</p></div>";
	$inptcheck="<input  type='checkbox' disabled />";
	}	
	if($controlfecha=="3"){
	$inptcheck="";
	}
	}
	if($casos_=="2"){
	$inptcheck="";
	}
	if($casos_=="3"){
	$divobservacioncalendario="<div><p class='ptitulosolicitudesexamenes6'>Falta asignar el arancel</p></div>";
	$inptcheck="<input  type='checkbox' disabled  />";	
	}

	if($casos_=="1" || $casos_=="3"){
	if($controlfecha=="0"){
	$divobservacioncalendario="<div><p class='ptitulosolicitudesexamenes6'>Sin Calendario</p></div>";
	$inptcheck="<input  type='checkbox' disabled />";
	$inptcheck="";
	}	
	if($controlfecha=="3"){
	$inptcheck="";
	}	
	}
	if($casos_=="1" || $casos_=="3"){
	if($controlfecha=="0"){
	$divobservacioncalendario="<div><p class='ptitulosolicitudesexamenes6'>Sin Calendario</p></div>";
	$inptcheck="<input  type='checkbox' disabled />";
	$inptcheck="";
	}	
	if($controlfecha=="3"){
	$inptcheck="";
	}	
	}
	$observacion="Exam. Extraordinario";	

    $controltipoexamen="Sumativo";
	if($controltipoexamen=="Sumativo" && $inptcheck!=""){	
	$pagina.="<div class='divsoliitudesexamenes5' >
	<div class='divsoliitudesexamenes3' >
	<div>".$inptcheck."</div>
	<div style='width:100%'><p class='ptitulosolicitudesexamenes2'>".$catedra."</p></div>
	<div><p class='ptitulosolicitudesexamenes3'>".$observacion."</p></div>
	</div>
	".$divobservacioncalendario."
	</div>";
	}


	$registrocargado=$registrocargado+1;

	
	}
	}
	
	return $pagina;      
}

function controlexcepcionpagoextraodinario($idmatriculacion,$mesejecucion){
	
	$query_ = "Select  lto.categoria as categoria, ltc.nombre as convocatoria, oftr.anho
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
	$estadopagado="Pendiente";
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$categoria=utf8_encode($valor['categoria']);
	$convocatoria=utf8_encode($valor['convocatoria']);
	$anho=utf8_encode($valor['anho']);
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




function inactivar_solicitudes()
{
	
	date_default_timezone_set('America/Asuncion');  
	$fecha1 = date('Y-m-d', time());
	$fecha = new DateTime($fecha1);
	$fecha->sub(new DateInterval('P3D'));
	$fecha1 = $fecha->format('Y-m-d');
	$sql_select= "Select  se.idsolicitudes_examen
	from solicitudes_examen se 
	where se.estado='Activo' and se.estado_proceso='Pendiente' and DATE_FORMAT(se.fecha_envio, '%Y-%m-%d')<='$fecha1' ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idsolicitudes_examen=$valor['idsolicitudes_examen'];
	$sql_insert_update="Update solicitudes_examen set estado='Inactivo' where idsolicitudes_examen='$idsolicitudes_examen'";		
	query_insert_update_delete("",$sql_insert_update,"Null");
	}
	}
	
}



function buscar_datos_de_catedras_ampliacion($idmalla_fk,$idconvocatoriafk,$anho,$idmatricula)
{
	date_default_timezone_set('America/Asuncion');  
	$fechacontrol = date('Y-m-d', time());
	$sql_select= "Select  idcalendario_solicitudes
	from calendario_solicitudes 
	where estado = 'Activo' and tipo='1' and anho='$anho' and idmalla_fk='$idmalla_fk' and fecha_inicio<='$fechacontrol' and fecha_fin>='$fechacontrol' and idconvocatoriafk='$idconvocatoriafk' ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	$idcalendario_solicitudes="";
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idcalendario_solicitudes=utf8_encode($valor['idcalendario_solicitudes']);
	}
	}else{
	
	$sql_select= "Select ec.idexcepcion_calendario_solicitudes
	from excepcion_calendario_solicitudes ec
	where ec.idmatriculacion_fk='$idmatricula' and  ec.idmalla_fk='$idmalla_fk' and  ec.fecha_inicio_solict_recup<='$fechacontrol' and  ec.fecha_fin_solict_recup>='$fechacontrol' ";
	$nroRegistro= $valor;
	$idcalendario_solicitudes="";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idcalendario_solicitudes=utf8_encode($valor['idexcepcion_calendario_solicitudes']);
	}
	}		
	}
	
	$sql_select= "Select ec.idexcepcion_calendario_solicitudes
	from excepcion_calendario_solicitudes ec
	where ec.idmatriculacion_fk='$idmatricula' and  ec.idmalla_fk='$idmalla_fk' and ec.utilizar_solicit_recuperatorio='No-Controlar' ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if($valor>0){
	$idcalendario_solicitudes="1";
	}
	return $idcalendario_solicitudes;
}

function buscar_datos_de_catedras_correcion($idmalla_fk,$idconvocatoriafk,$anho,$idmatricula)
{
	date_default_timezone_set('America/Asuncion');  
	$fechacontrol = date('Y-m-d', time()); 
	$sql_select= "Select  cp.fecha_inicio
	from calendario_modulos cp 
	where cp.estado = 'Activo' and cp.anho='$anho' and cp.idmalla_fk='$idmalla_fk' and cp.fecha_inicio<='$fechacontrol' and cp.idconvocatoriafk='$idconvocatoriafk' ";
	$data["controlfecha"]="0";
	$data["fecha"]="";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$fecha_inicio=utf8_encode($valor['fecha_inicio']);
	$data["controlfecha"]="1";
	$data["fecha"]=$fecha_inicio;	
	}
	}else{
	$sql_select= "Select ec.fecha_inicio
	from excepcion_calendario_general ec
	where ec.idmatriculacion_fk='$idmatricula' and ec.idmalla_fk='$idmalla_fk' and ec.fecha_inicio<='$fechacontrol' and ec.utilizar_calendario_general='Si' ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	$data["controlfecha"]="0";
	$data["fecha"]="";
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$fecha_inicio=utf8_encode($valor['fecha_inicio']);
	$data["controlfecha"]="1";
	$data["fecha"]=$fecha_inicio;	
	}
	}		
	}
	return $data;
}
function controlar_fechas_solicitudes($idmalla,$idconvocatoriafk,$anho,$tiposolicitud,$idmatriculacion){
	$data=obtener_datos_calendario($idmalla,$idconvocatoriafk,$anho,$tiposolicitud,$idmatriculacion);
	$controlcalendarioexistencia=$data["controlcalendarioexistencia"];
	$controlcalendariovigencia=$data["controlcalendariovigencia"];
	$fechacalendario=$data["fechacalendario"];
	$data=obtener_datos_excepcion_calendario_a_controlar($idmalla,$idconvocatoriafk,$anho,$tiposolicitud,$idmatriculacion);
	$controlcalendarioexcepcion=$data["controlcalendarioexistencia"];
	$controlcalendarioexcepcionvigencia=$data["controlcalendariovigencia"];
	$fechacalendarioexcepcion=$data["fechacalendario"];
	$data=obtener_datos_excepcion_calendario_no_controlar($idmalla,$idconvocatoriafk,$anho,$tiposolicitud,$idmatriculacion);
	$controlcalendarioexcepcionnocontrolar=$data["controlcalendarioexistencia"];
	$controlcalendarioexcepcionvigenciacontrolar=$data["controlcalendariovigencia"];
	$fechacalendarioexcepcioncontrolar=$data["fechacalendario"];
	$controlfecha="0";  // No existe calendario
	$fecha="";
	if($controlcalendarioexcepcionnocontrolar=="1"){
	$controlfecha="1"; // vigente
	$fecha="";
	}else{
	if($controlcalendarioexcepcion=="1"){
	if($controlcalendarioexcepcionvigencia=="1"){
	$controlfecha="1"; // vigente
	$fecha="";	
	}else{
	$controlfecha="3";	// No Disponible
	}	
	}else{
	if($controlcalendarioexistencia=="1"){
	if($controlcalendariovigencia=="1"){
	$controlfecha="1"; // vigente
	}else{
	$controlfecha="3"; // No Disponible
	}	
	}
	}
	}
	
	$data["controlfecha"]=$controlfecha;
	$data["fecha"]=$fecha;
	return $data;
}

function obtener_datos_calendario($idmalla_fk,$idconvocatoriafk,$anho,$tiposolicitud,$idmatricula){
	date_default_timezone_set('America/Asuncion');  
	$fechacontrol = date('Y-m-d', time()); 
	$tipo="0";
	if($tiposolicitud=="1"){
	/*SUFICIENCIA*/		
	$tipo="3";
	}
	if($tiposolicitud=="2"){
	/*SUSTITUTIVO*/	
	$tipo="2";
	}
	if($tiposolicitud=="4"){
	/*EXTRAORDINARIO*/	
	$tipo="4";
	}
	$controlcalendarioexistencia="0";
	$controlcalendariovigencia="0";
	$fechacalendario="";

	

	$query_= "Select  cp.fecha_inicio
	from calendario_modulos cp 
	where cp.estado = 'Activo' and cp.anho='$anho' and cp.idmalla_fk='$idmalla_fk' and cp.idconvocatoriafk='$idconvocatoriafk'  limit 1 ";
	$fecha_=query_select_atributo_return_($query_,"fecha_inicio");
	if($fecha_!=""){
	
	$query_= "Select cp.fecha_inicio
	from calendario_modulos cp 
	where cp.estado = 'Activo' and cp.anho='$anho' and cp.idmalla_fk='$idmalla_fk' and cp.idconvocatoriafk='$idconvocatoriafk' and cp.fecha_inicio<='$fechacontrol' limit 1 ";
	$controlfecha=query_select_atributo_return_($query_,"fecha_inicio");
	if($controlfecha!=""){
	$sql_select= "Select  idcalendario_solicitudes
	from calendario_solicitudes 
	where estado = 'Activo' and tipo='$tipo' and anho='$anho' and idmalla_fk='$idmalla_fk'  and idconvocatoriafk='$idconvocatoriafk' limit 1 ";
	$result=query_select_($sql_select);
    $controlfechaexistencia= mysqli_num_rows($result);
	if($controlfechaexistencia!=""){
	$controlcalendarioexistencia="1";
	}else{
	$controlcalendarioexistencia="0";	
	}
	$sql_select= "Select  idcalendario_solicitudes
	from calendario_solicitudes 
	where estado = 'Activo' and tipo='$tipo' and anho='$anho' and idmalla_fk='$idmalla_fk' and fecha_inicio<='$fechacontrol' and fecha_fin>='$fechacontrol' and idconvocatoriafk='$idconvocatoriafk' limit 1";
	$result=query_select_($sql_select);
    $controlcalendariosolicitud= mysqli_num_rows($result);
	if($controlcalendariosolicitud!=""){
	$controlcalendariovigencia="1";
	}
	$sql_select= "Select  idcalendario_solicitudes
	from calendario_solicitudes 
	where estado = 'Activo' and tipo='$tipo' and anho='$anho' and idmalla_fk='$idmalla_fk' and '$fechacontrol'>fecha_fin and idconvocatoriafk='$idconvocatoriafk' limit 1";
	$result=query_select_($sql_select);
    $controlcalendariosolicitud= mysqli_num_rows($result);
	if($controlcalendariosolicitud!=""){
	$controlcalendariovigencia="2";
	}

	
	}
	}

	
	$data["controlcalendarioexistencia"]=$controlcalendarioexistencia;
	$data["controlcalendariovigencia"]=$controlcalendariovigencia;
	$data["fechacalendario"]=$fechacalendario;
	return $data;
}


function obtener_datos_excepcion_calendario_a_controlar($idmalla_fk,$idconvocatoriafk,$anho,$tiposolicitud,$idmatricula){
	date_default_timezone_set('America/Asuncion');  
	$fechacontrol = date('Y-m-d', time()); 
	/*SUFICIENCIA*/		
	$controlcalendarioexistencia="0";
	$controlcalendariovigencia="0";
	$fechacalendario="";	
	if($tiposolicitud=="1"){
	$sql_select= "Select ec.idexcepcion_calendario_solicitudes
	from excepcion_calendario_solicitudes ec
	where ec.idmatriculacion_fk='$idmatricula' and  ec.idmalla_fk='$idmalla_fk' and  ec.utilizar_solicit_suficiencia='Si' ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if($valor>0){
	$controlcalendarioexistencia="1";
	}
	$sql_select= "Select ec.idexcepcion_calendario_solicitudes
	from excepcion_calendario_solicitudes ec
	where ec.idmatriculacion_fk='$idmatricula' and  ec.idmalla_fk='$idmalla_fk' and  ec.fecha_inicio_solict_suficiencia<='$fechacontrol' and  ec.fecha_fin_solict_suficiencia>='$fechacontrol' and ec.utilizar_solicit_suficiencia='Si' ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if($valor>0){
	$controlcalendariovigencia="1";
	}
	}
	/*SUSTITUTIVO*/	
	if($tiposolicitud=="2"){
	$sql_select= "Select ec.idexcepcion_calendario_solicitudes
	from excepcion_calendario_solicitudes ec
	where ec.idmatriculacion_fk='$idmatricula' and  ec.idmalla_fk='$idmalla_fk' and ec.utilizar_solicit_sustitutivo='Si' ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if($valor>0){
	$controlcalendarioexistencia="1";
	}	
	$sql_select= "Select ec.idexcepcion_calendario_solicitudes
	from excepcion_calendario_solicitudes ec
	where ec.idmatriculacion_fk='$idmatricula' and  ec.idmalla_fk='$idmalla_fk' and  ec.fecha_inicio_solict_sustitutivo<='$fechacontrol' and  ec.fecha_fin_solict_sustitutivo>='$fechacontrol' and ec.utilizar_solicit_sustitutivo='Si' ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if($valor>0){
	$controlcalendariovigencia="1";
	}
	}
	$data["controlcalendarioexistencia"]=$controlcalendarioexistencia;
	$data["controlcalendariovigencia"]=$controlcalendariovigencia;
	$data["fechacalendario"]=$fechacalendario;
	return $data;
}

function obtener_datos_excepcion_calendario_no_controlar($idmalla_fk,$idconvocatoriafk,$anho,$tiposolicitud,$idmatricula){
	date_default_timezone_set('America/Asuncion');  
	$fechacontrol = date('Y-m-d', time()); 
	/*SUFICIENCIA*/		
	$controlcalendarioexistencia="0";
	$controlcalendariovigencia="0";
	$fechacalendario="";
	if($tiposolicitud=="1"){
	$sql_select= "Select ec.idexcepcion_calendario_solicitudes
	from excepcion_calendario_solicitudes ec
	where ec.idmatriculacion_fk='$idmatricula' and  ec.idmalla_fk='$idmalla_fk' and  ec.utilizar_solicit_suficiencia='No-Controlar' ";
	$result=query_select_($sql_select);
	$valor= mysqli_num_rows($result);
	if($valor>0){
	$controlcalendarioexistencia="1";
	$controlcalendariovigencia="1";
	}
	}
	/*SUSTITUTIVO*/	
	if($tiposolicitud=="2"){
	$sql_select= "Select ec.idexcepcion_calendario_solicitudes
	from excepcion_calendario_solicitudes ec
	where ec.idmatriculacion_fk='$idmatricula' and  ec.idmalla_fk='$idmalla_fk' and  ec.utilizar_solicit_sustitutivo='No-Controlar' ";
	$result=query_select_($sql_select);
	$valor= mysqli_num_rows($result);
	if($valor>0){
	$controlcalendarioexistencia="1";
	$controlcalendariovigencia="1";
	}
	}
	$data["controlcalendarioexistencia"]=$controlcalendarioexistencia;
	$data["controlcalendariovigencia"]=$controlcalendariovigencia;
	$data["fechacalendario"]=$fechacalendario;
	return $data;
}


function obtener_datos_arancel($codarancel,$curso,$semestre,$anho,$idcarrera){
	$sql_select= "Select ar.idaranceles, ar.total
	from aranceles ar inner join listado_aranceles ls on ls.idlistado_aranceles=ar.idlistado_aranceles_fk
	inner join listado_ofertas_academica lsa on lsa.idlistado_ofertas_academica=ar.ofertas_academica_fk
	inner join listado_codigo_arancel lc on lc.idcodigo_arancel=ar.idcodigo_arancel_fk
	where ar.estado='Activo' and ar.idlistado_aranceles_fk='$codarancel'  and ar.curso='$curso' and ar.semestre='$semestre' and ar.anho='$anho' and lsa.idlistado_ofertas_academica='$idcarrera' ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	$idaranceles="";
	$costoarancel=0;
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idaranceles=utf8_encode($valor['idaranceles']);
	$costoarancel=utf8_encode($valor['total']);
	}
	}
	$data["idaranceles"]=$idaranceles;
	$data["costoarancel"]=$costoarancel;
	return $data;
}

function obtener_info_solicitud_examen($tiposolicitud,$idcatedra,$idmatricula,$idarancel){
	$sql_select="Select idsolicitudes_examen from solicitudes_examen
	where estado='Activo' and tipo='$tiposolicitud' and idlistado_catedras_fk='$idcatedra' and idmatriculacion_fk='$idmatricula' and idaranceles_fk='$idarancel'  limit 1";
	$control=query_select_atributo_return_($sql_select,"idsolicitudes_examen");	
	return $control;
}


verificar($operacion);
?>