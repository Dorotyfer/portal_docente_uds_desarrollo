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
	if($operacion=="buscar_listado_catedra_calificaciones")
	{
	$codcarrera=$_POST['codcarrera'];
    $codcarrera = utf8_decode($codcarrera);
	preparar_variables($codcarrera);
	buscar_listado_catedra_calificaciones($user,$codcarrera);
	}
	
}

function buscar_listado_catedra_calificaciones($iddatos_alumnos,$idlistado_ofertas_academica)
{
	$pagina='';
	$sql_select= "Select  mtr.idmatriculacion,oftr.semestre_anho, mtr.iddatos_alumnos_fk, mtr.idofertas_disponibles_fk,lto.descripcion as ofertaacademicaname,dta.documento, concat(dta.nombre,' ',dta.apellido) as nombreapellido, oftr.curso, oftr.semestre, oftr.turno, oftr.seccion, oftr.anho, mtr.estado,mtr.anhomalla, ltc.nombre as convocatoria, sc.nombre as sucursal, lcp.nombre as captadorname, oftr.ofertas_academica_fk,  lto.idlistado_ofertas_academica, mtr.idsucursalesfk, oftr.idconvocatoriafk,  mtr.estadoacademico, oftr.categoria,oftr.idofertas_disponibles
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=oftr.ofertas_academica_fk
	inner join listado_convocatoria ltc on ltc.idlistado_convocatoria=oftr.idconvocatoriafk
	inner join listado_de_sucursales sc on sc.idlistado_de_sucursales=mtr.idsucursalesfk
	inner join listado_captador lcp on lcp.idlistado_captador=mtr.idcaptadorfk
	where mtr.estado='Activo' and oftr.anho >='2023' and mtr.estadoacademico in ('Matriculado','Pre-Inscripto') and  lto.idlistado_ofertas_academica='$idlistado_ofertas_academica' and  dta.iddatos_alumnos='$iddatos_alumnos'  order by oftr.anho desc limit 50";
	
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	$controlanho="";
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
	$ofertas_academica_fk=utf8_encode($valor['ofertas_academica_fk']);
	$anhomalla=utf8_encode($valor['anhomalla']);
	$idlistado_ofertas_academica=utf8_encode($valor['idlistado_ofertas_academica']);
	$sucursal=utf8_encode($valor['sucursal']);
	$idsucursalesfk=utf8_encode($valor['idsucursalesfk']);
	$idconvocatoriafk=utf8_encode($valor['idconvocatoriafk']);
	$convocatoria=utf8_encode($valor['convocatoria']);
	$estadoacademico=utf8_encode($valor['estadoacademico']);
	$categoria=utf8_encode($valor['categoria']);
	$idofertas_disponibles=utf8_encode($valor['idofertas_disponibles']);
	$ptituloanho="";
	if($controlanho!=$anho){
	$ptituloanho="<p class='PtituloCalificaciones5'>Año: ".$anho."</p>";
	$controlanho=$anho;
	}
	$pagina.=$ptituloanho.buscar_catedras_con_calificaciones($idofertas_disponibles,$idmatriculacion);
	$pagina.=buscar_catedras_homolagadas($curso,$semestre,$idlistado_ofertas_academica,$idmatriculacion);;
	//$pagina.=buscar_catedras_convalidaciones($curso,$semestre,$idlistado_ofertas_academica,$idmatriculacion);;
	}
	}
 
	$message =array("1" => "exito","2" => $pagina,"3" => $nroRegistro);
	exit_($message);
}


function buscar_catedras_homolagadas($curso,$semestre,$idcarrera,$idmatriculacion)
{
	$pagina="";
	$sql_select= "Select  lto.idlistado_ofertas_academica, lc.codigo, lc.descripcion as catedra, lto.descripcion as carrera_name, mll.idmalla, mll.idlistado_catedras_fk, mll.curso, mll.semestre, mll.estado,mll.ofertas_academica_fk,mll.titulo,ltc.descripcion as codmalla, mll.horatotal,mll.categoria, lc.control_tesis, mll.modulo, mll.orden_modulo, lto.codigo as codigocarrera
	from listado_catedras lc inner join malla mll on mll.idlistado_catedras_fk=lc.idlistado_catedras 
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=mll.ofertas_academica_fk
	inner join listado_codigo_malla ltc on ltc.idlistado_codigo_malla=mll.id_codigo_malla_fk
	where mll.estado='Activo' and  lc.codigo!='M01' and lc.codigo!='SEM01' and lc.codigo!='SEM02'  and  mll.curso='$curso' and  mll.semestre='$semestre'   and  lto.idlistado_ofertas_academica='$idcarrera'  order by CAST(mll.modulo AS UNSIGNED) asc, CAST(mll.orden_modulo AS UNSIGNED) asc, lc.descripcion asc   ";	
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;  
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$catedra=utf8_encode($valor['catedra']);
	$idmalla=utf8_encode($valor['idmalla']);
	$data_=obtener_calificaciones_homolagacion_ws($idmalla,$idmatriculacion,"");
	$calificacion=$data_["calificacion"];
	$fecha_examen=$data_["fecha_examen"];
	if($calificacion=="2" || $calificacion=="3" || $calificacion=="4" || $calificacion=="5"){
	$Pcalificacion="<p class='PtituloCalificaciones4'  style='background-color: #ffc107;'   >Aprobado (".$calificacion.")</p>";
	$pagina.="<div class='divCalificaciones2'>
	<div><img src='../es/src/img/flecha.png' class='imgcalificaciones1' /></div>
	<div style='width:99%'><p class='PtituloCalificaciones2'>".ucfirst(strtolower($catedra))."</p></div>
	<div><p class='PtituloCalificaciones3'   >--</p></div>
	<div>".$Pcalificacion."</div>
	</div>";
	}
	}
	}

	
	
	return $pagina;
}

function buscar_catedras_convalidaciones($curso,$semestre,$idcarrera,$idmatriculacion)
{
	$pagina="";
	$sql_select= "Select  lto.idlistado_ofertas_academica, lc.codigo, lc.descripcion as catedra, lto.descripcion as carrera_name, mll.idmalla, mll.idlistado_catedras_fk, mll.curso, mll.semestre, mll.estado,mll.ofertas_academica_fk,mll.titulo,ltc.descripcion as codmalla, mll.horatotal,mll.categoria, lc.control_tesis, mll.modulo, mll.orden_modulo, lto.codigo as codigocarrera
	from listado_catedras lc inner join malla mll on mll.idlistado_catedras_fk=lc.idlistado_catedras 
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=mll.ofertas_academica_fk
	inner join listado_codigo_malla ltc on ltc.idlistado_codigo_malla=mll.id_codigo_malla_fk
	where mll.estado='Activo' and  lc.codigo!='M01' and lc.codigo!='SEM01' and lc.codigo!='SEM02'  and  mll.curso='$curso' and  mll.semestre='$semestre'   and  lto.idlistado_ofertas_academica='$idcarrera'  order by CAST(mll.modulo AS UNSIGNED) asc, CAST(mll.orden_modulo AS UNSIGNED) asc, lc.descripcion asc   ";	
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;  
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$catedra=utf8_encode($valor['catedra']);
	$idmalla=utf8_encode($valor['idmalla']);
	$data_=obtener_calificaciones_convalidaciones_ws($idmatriculacion,$idmalla,"","","vista");
	$calificacion=$data_["calificacion"];
	$fecha_examen=$data_["fecha_examen"];
	if($calificacion=="2" || $calificacion=="3" || $calificacion=="4" || $calificacion=="5"){
	$Pcalificacion="<p class='PtituloCalificaciones4'  style='background-color: #ffc107;'   >Aprobado (".$calificacion.")</p>";
	$pagina.="<div class='divCalificaciones2'>
	<div><img src='../es/src/img/flecha.png' class='imgcalificaciones1' /></div>
	<div style='width:99%'><p class='PtituloCalificaciones2'>".ucfirst(strtolower($catedra))."</p></div>
	<div><p class='PtituloCalificaciones3'   >--</p></div>
	<div>".$Pcalificacion."</div>
	</div>";
	}
	}
	}
	
	return $pagina;
}


function buscar_catedras_con_calificaciones($idofertaacademica,$idmatriculacion)
{
	$pagina="";
	$sql_select= "Select  lc.descripcion as catedra,mll.idmalla, mtr.idofertas_disponibles_fk
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join detalles_asignatura_matriculacion dtm on dtm.idmatriculacion_fk=mtr.idmatriculacion
	inner join malla mll on mll.idmalla=dtm.idmalla_fk
	inner join listado_catedras lc on lc.idlistado_catedras=mll.idlistado_catedras_fk
	where mtr.estado='Activo' and dtm.estado='Activo' and  mtr.idmatriculacion='$idmatriculacion'  ";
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
	$data_=obtener_datos_cabecera_calificacion($idmalla,$idofertas_disponibles_fk);
	$idcabecera_calificaciones=$data_["idcabecera_calificaciones"];
	$idcabecera_proceso_calificacion=$data_["idcabecera_proceso_calificacion"];
	$data_=obtener_datos_calificacion_alumnos($idmatriculacion,$idcabecera_calificaciones,$idcabecera_proceso_calificacion);
	$idcalifacion=$data_["iddetalles_calificaciones"];
	$calificacion=$data_["calificaciones"];
	$califcacion_recup=$data_["califcacion_recup"];
		
	$estadocontrol="";
	$calificacionpend="";
	$totalpuntos="--";
	$datamoodle=obtener_calificaciones_moodle($idmalla,$idmatriculacion,$idofertas_disponibles_fk);
	$calificacionmoodel=$datamoodle["calificacion"];
	$estadoverificacion=$datamoodle["estadoverificacion"];
	$estadoentraga=$datamoodle["estadoentraga"];
	$totalpuntos=$datamoodle["totalpuntos"];
	$porcentaje1=$datamoodle["porcentaje1"];
		
	if($calificacionmoodel!=""){
	
	if (is_numeric($calificacion)) {
		
	if($calificacionmoodel>$calificacion){
	$calificacion=$calificacionmoodel;
	if($estadoentraga=="Pendiente"){
	$calificacionpend=$calificacion;	
	$calificacion="PendienteAprobacion";	
	}
	}
	
	} else {
    
	$calificacion=$calificacionmoodel;
	if($estadoentraga=="Pendiente"){
	$calificacionpend=$calificacion;	
	$calificacion="PendienteAprobacion";	
	}
	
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
	$totalpuntos=$data["totalpuntos"];	
	$califcacion_recup="";	
	}else{
	$calificacion="";
	$califcacion_recup="";
	}
	}

	$sql_control= "Select  lc.codigo
	from listado_catedras lc inner join malla mll on mll.idlistado_catedras_fk=lc.idlistado_catedras 
	where mll.estado='Activo' and mll.idmalla='$idmalla' limit 1 ";	
	$control_seminario=query_select_atributo_return_($sql_control,"codigo");
	if($control_seminario=="SEM01" || $control_seminario=="SEM02"){
	$estadoseminario=obtener_informacion_seminario_ws($idmatriculacion,$control_seminario);
	if($estadoseminario=="Aprobado"){
	$calificacion="5";
	}
	}
	
		
	$Pcalificacion="<p class='PtituloCalificaciones4' >--</p>";
	$stylecalif="background-color: #cacaca";
	if($calificacion=="PendienteAprobacion"){
	if($calificacionpend=="" || $calificacionpend=="1"){
	$Pcalificacion="<p class='PtituloCalificaciones4'  >Pendiente</p>";
	$stylecalif="background-color: #cacaca";	
	}
	if($calificacionpend=="2" || $calificacionpend=="3" || $calificacionpend=="4" || $calificacionpend=="5"){
	$Pcalificacion="<p class='PtituloCalificaciones4'   >Pendiente de Verific. (".$calificacionpend.")</p>";
	$stylecalif="background-color: #cacaca";
	}
	}else{
	if($calificacion=="" || $calificacion=="1"){
	$Pcalificacion="<p class='PtituloCalificaciones4'  >No-Aprobado</p>";
	$stylecalif="background-color: #FF5722";	
	}
	if($calificacion=="2" || $calificacion=="3" || $calificacion=="4" || $calificacion=="5"){
	$Pcalificacion="<p class='PtituloCalificaciones4'   >Aprobado (".$calificacion.")</p>";
	$stylecalif="background-color: #4caf50";
	}else{
	if($califcacion_recup=="2" || $califcacion_recup=="3" || $califcacion_recup=="4" || $califcacion_recup=="5"){
	$Pcalificacion="<p class='PtituloCalificaciones4'   >Aprobado (".$califcacion_recup.")</p>";
	$stylecalif="background-color: #4caf50";
	}	
	}
	}
	if($totalpuntos==""){
	$totalpuntos="--";
	}
	
	$PtotalPuntos="<p class='PtituloCalificaciones3'   >".$totalpuntos." ".$porcentaje1."</p>";	
	if($calificacion!=""){
	$pagina.="<div class='divCalificaciones2'>
	<div><img src='../es/src/img/flecha.png' class='imgcalificaciones1' /></div>
	<div style='width:99%'><p class='PtituloCalificaciones2'>".ucfirst(strtolower($catedra))."</p></div>
	<div>".$PtotalPuntos."</div>
	<div>".$Pcalificacion."</div>
	</div>";
	}	

	}
	}
	
	return $pagina;

}


verificar($operacion);
?>