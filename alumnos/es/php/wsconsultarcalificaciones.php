<?php
function obtener_calificacion_tesis($idalumno,$idcarrera)
{
	$sql_select= "Select tm.calificacion, tm.fecha_calificacion, tm.tipo_calificacion,  upper(ta.descripcion) as tema, upper(tm.titulo) as titulo, upper(cat.descripcion) as categorianame
	from tema_titulo_investigacion tm inner join matriculacion mtr on mtr.idmatriculacion=tm.idmatriculacion_fk
	inner join categoria_tema_titulo_investigacion cat on cat.idcategoria_tema_titulo_investigacion=tm.categoria_investigacion_fk
	inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=oftr.ofertas_academica_fk
	inner join listado_convocatoria cn on cn.idlistado_convocatoria=oftr.idconvocatoriafk
	inner join tema_investigaion ta on ta.idtema_investigacion=tm.idtema_investigacion_fk
	where tm.estado='Activo' and mtr.iddatos_alumnos_fk='".$idalumno."' and  lto.idlistado_ofertas_academica='".$idcarrera."' Limit 1 ";
	$calificacion="";
	$fecha_calificacion="";
	$tipo_calificacion="";
	$tema="";
	$titulo="";
	$categorianame="";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$calificacion=utf8_encode($valor['calificacion']);
	$fecha_calificacion=utf8_encode($valor['fecha_calificacion']);
	$tipo_calificacion=utf8_encode($valor['tipo_calificacion']);
	$tema=utf8_encode($valor['tema']);
	$titulo=utf8_encode($valor['titulo']);
	$categorianame=utf8_encode($valor['categorianame']);
	}
	}
	$datacalificacion=buscar_calificacion_proceso_tesis_2($idalumno,$idcarrera);
	$totalpromedio=$datacalificacion["totalpromedio"];
	$fecha_examen=$datacalificacion["fecha_examen"];
	$califNum=$datacalificacion["califNum"];
	$califText=$datacalificacion["califText"];
	$puntaje_calificacion="";
	if($califNum>$calificacion){
	$puntaje_calificacion=$totalpromedio;
	$calificacion=$califNum;
	$fecha_calificacion=$fecha_examen;
	$tipo_calificacion=$califText;
	}
	$data["calificacion"]=$calificacion;
	$data["fecha_calificacion"]=$fecha_calificacion;
	$data["tipo_calificacion"]=$tipo_calificacion;
	$data["tema"]=$tema;
	$data["titulo"]=$titulo;
	$data["categorianame"]=$categorianame;
	$data["totalpuntos"]=$puntaje_calificacion;
	return $data;
}
function obtener_datos_cabecera_calificacion($idmalla_fk,$id_oferta_academica_fk){

	$data_["idcabecera_calificaciones"]="";
	$data_["fecha"]="";
	$sql_select= "Select idcabecera_calificaciones,fecha
	from cabecera_calificaciones
	where estado='Activo' and idmalla_fk='$idmalla_fk' and id_oferta_academica_fk='$id_oferta_academica_fk' ";
	$result=query_select_($sql_select);
	$valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$data_["idcabecera_calificaciones"]=utf8_encode($valor['idcabecera_calificaciones']);
	$data_["fecha"]=utf8_encode($valor['fecha']);
	}
	}

	$sql_control= "Select idcabecera_proceso_calificacion
	from cabecera_proceso_calificacion
	where estado='Activo' and idmalla_fk='$idmalla_fk' and id_oferta_academica_fk='$id_oferta_academica_fk' ";
	$idcabecera_proceso_calificacion=query_select_atributo_return_($sql_control,"idcabecera_proceso_calificacion");

	$data_["idcabecera_proceso_calificacion"]=$idcabecera_proceso_calificacion;

	return $data_;
}
function obtener_datos_calificacion_alumnos($idmatriculacion_fk,$idcabecera_calificaciones_fk,$idcabecera_proceso_calificacion){
	$data_["iddetalles_calificaciones"]="";
	$data_["calificaciones"]="";
	$data_["califcacion_recup"]="";
	$data_["idcabecera_calificaciones_fk"]="";
	$sql_select= "Select iddetalles_calificaciones,calificaciones,idcabecera_calificaciones_fk, califcacion_recup
	from detalles_calificaciones
	where estado='Activo' and idmatriculacion_fk='$idmatriculacion_fk' and idcabecera_calificaciones_fk='$idcabecera_calificaciones_fk' ";
	$result=query_select_($sql_select);
	$valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$data_["iddetalles_calificaciones"]=utf8_encode($valor['iddetalles_calificaciones']);
	$data_["calificaciones"]=utf8_encode($valor['calificaciones']);
	$data_["califcacion_recup"]=utf8_encode($valor['califcacion_recup']);
	$data_["idcabecera_calificaciones_fk"]=utf8_encode($valor['idcabecera_calificaciones_fk']);
	}
	}

	if($data_["calificaciones"]=="" && $data_["califcacion_recup"]==""){
		
	$sql_select= "Select calificacion_final
	from detalles_proceso_calificacion
	where estado='Activo' and  idmatriculacion_fk='$idmatriculacion_fk' and idcabecera_proceso_calificacion_fk='$idcabecera_proceso_calificacion' limit 1 ";
	$result=query_select_($sql_select);
	$valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$calificacion_final=utf8_encode($valor['calificacion_final']);
	$data_["calificaciones"]=obtenertitulocalificacion($calificacion_final);
	$data_["califcacion_recup"]="";
	}
	}
	}
	return $data_;
}

function obtener_calificaciones_moodle($idmalla,$idmatriculacion_fk,$idofertaacademica){
	
	$sql_select= "select ap.idalumnos_planilla_calificacion, da.documento, da.nombre, da.apellido, ap.idplanilla_calificacion_fk, pl.estadoverificacion,pl.estadoentraga
	from alumnos_planilla_calificacion ap
	inner join matriculacion mt ON mt.idmatriculacion = ap.idmatriculacion_fk
	inner join datos_alumnos da ON da.iddatos_alumnos = mt.iddatos_alumnos_fk
	inner join planilla_calificacion pl ON pl.idplanilla_calificacion = ap.idplanilla_calificacion_fk
	inner join malla mll on mll.idmalla=pl.idmalla_fk
	inner join asignacion_docente ad on mll.idmalla=ad.idmalla_fk
	where ap.estado='Activo' and pl.estado='Activo' and mt.estado='Activo' and ad.estado = 'Activo' and ap.idmatriculacion_fk='$idmatriculacion_fk' and pl.idmalla_fk='$idmalla' and pl.id_oferta_academica_fk='$idofertaacademica' and ap.estado='Activo' group by  ap.idalumnos_planilla_calificacion limit 1 ";
    $totalpuntos="";
    $calificacion="";
    $estadoverificacion="";
    $estadoentraga="";
    $porcentaje1="";
    $tipoconfigcalif="";
	$result=query_select_($sql_select);
	$valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idalumnos_planilla_calificacion=utf8_encode($valor['idalumnos_planilla_calificacion']);
	$idplanilla_calificacion_fk=utf8_encode($valor['idplanilla_calificacion_fk']);
	$estadoverificacion=utf8_encode($valor['estadoverificacion']);
	$estadoentraga=utf8_encode($valor['estadoentraga']);
	$datac=consultar_calificacion_planilla_calificacion($idplanilla_calificacion_fk,$idalumnos_planilla_calificacion);
	$totalpuntos=$datac["totalpuntos"];
	$calificacion=$datac["calificacion"];
	$porcentaje1=$datac["porcentaje1"];
	$tipoconfigcalif=$datac["tipoconfigcalif"];
	}
	}
	$datamoodlerecuperatoria=obtener_calificaciones_moodle_recuperatoria_ws($idmatriculacion_fk,$idmalla,$idofertaacademica);	
	$calificacionmoodlerecuperatorio=$datamoodlerecuperatoria["calificacion"];	
	if($calificacionmoodlerecuperatorio>$calificacion){
	$calificacion=$calificacionmoodlerecuperatorio;
	$totalpuntos=$datamoodlerecuperatoria["totallogrado"];	
	}
	$data["calificacion"]=$calificacion;
	$data["totalpuntos"]=$totalpuntos;
	$data["estadoverificacion"]=$estadoverificacion;
	$data["estadoentraga"]=$estadoentraga;
	$data["porcentaje1"]=$porcentaje1;
	$data["tipoconfigcalif"]=$tipoconfigcalif;
	return $data;
}
function obtener_calificaciones_moodle_recuperatoria_ws($idmatricula,$idmalla,$idofertas_disponibles){
	
	$query_= "Select idplanilla_calificacion_recuperatoria
	from planilla_calificacion_recuperatoria  
	where idmalla_fk='$idmalla' and idofertas_disponibles_fk='$idofertas_disponibles' and tipo_recuperatorio='sustitutivo' limit 1";
	$idplanilla1=query_select_atributo_return_($query_,"idplanilla_calificacion_recuperatoria");
	
	$query_= "Select idplanilla_calificacion_recuperatoria
	from planilla_calificacion_recuperatoria  
	where idmalla_fk='$idmalla' and idofertas_disponibles_fk='$idofertas_disponibles' and tipo_recuperatorio='suficiencia' limit 1";
	$idplanilla2=query_select_atributo_return_($query_,"idplanilla_calificacion_recuperatoria");
	
	$query_= "Select idplanilla_calificacion_recuperatoria
	from planilla_calificacion_recuperatoria  
	where idmalla_fk='$idmalla' and idofertas_disponibles_fk='$idofertas_disponibles' and tipo_recuperatorio='extraordinario' limit 1";
	$idplanilla3=query_select_atributo_return_($query_,"idplanilla_calificacion_recuperatoria");
	
	$sql_select= "Select puntaje_logrado, puntaje_control
	from detalle_planilla_recuperatoria  
	where idmatriculacion_fk='$idmatricula' and idplanilla_calificacion_recuperatoria_fk in ('$idplanilla1','$idplanilla2','$idplanilla3') ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	$totalpuntaje="0";
	$totallogrado="0";
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$puntaje_logrado=utf8_encode($valor['puntaje_logrado']);
	$puntaje_control=utf8_encode($valor['puntaje_control']);
	$totalpuntaje=$totalpuntaje + $puntaje_control;
	$totallogrado=$totallogrado + $puntaje_logrado;
	}
	}
	if($nroRegistro>0){
	if($totalpuntaje>0){
	$porcentaje = calcultarpuntoscalificacion($totallogrado,$totalpuntaje);
	$calificacion=obtenertitulocalificacion($porcentaje);
	$data["totallogrado"]=$totallogrado;
	$data["totalpuntaje"]=$totalpuntaje;
	$data["porcentaje"]=$porcentaje;
	$data["calificacion"]=$calificacion;
	}else{
	$data["totallogrado"]="0";
	$data["totalpuntaje"]="0";
	$data["porcentaje"]="0";	
	$data["calificacion"]="1";	
	}
	}else{
	$data["totallogrado"]="";
	$data["totalpuntaje"]="";
	$data["porcentaje"]="";		
	$data["calificacion"]="";		
	}
	
	return $data;
}

function consultar_calificacion_planilla_calificacion($idplanilla_calificacion_fk,$idalumnos_planilla_calificacion_fk){
		
	$sql_select= "Select pr.idproceso_planilla_calificacion,pr.actividad,dc.calificacionnro,dc.puntostarea, dc.porcentaje,pr.tipoconfig
	from proceso_planilla_calificacion pr inner join detalles_planilla_calificacion dc on dc.planilla_calificacion_idproceso_fk=pr.idproceso_planilla_calificacion
	where pr.idplanilla_calificacion_fk='$idplanilla_calificacion_fk' and dc.idalumnos_planilla_calificacion_fk='$idalumnos_planilla_calificacion_fk' and pr.estado='Activo' 
	order by pr.actividad asc ";
	
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	$calificacion1="";
	$calificacion2="";
	$calificacion3="";
	$calificacion4="";
	$califproceso1="";
	$califproceso2="";
	$califproceso3="";
	$califproceso4="";
	// Control de porcentajes
	$calificaciones["unidad1"]="";
	$calificaciones["unidad2"]="";
	$calificaciones["unidad3"]="";
	$calificaciones["unidad4"]="";
	// Control de calificaciones
	$calificaciones["Activida1"]="";
	$calificaciones["Activida2"]="";
	$calificaciones["Activida3"]="";
	$calificaciones["Activida4"]="";
	$porcentaje1="";
	$porcentaje2="";
	$porcentaje3="";
	$porcentaje4="";
	$tipoconfigcalif="";
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{

	$idproceso_planilla_calificacion=utf8_encode($valor['idproceso_planilla_calificacion']);
	$actividad=utf8_encode($valor['actividad']);
	$puntostarea=utf8_encode($valor['puntostarea']);
	$tipoconfig=utf8_encode($valor['tipoconfig']);
	$calificacion=utf8_encode($valor['calificacionnro']);
	$porcentaje=utf8_encode($valor['porcentaje']);
	$data_=obtener_puntajes_logrados($tipoconfig,$actividad,$calificacion,$puntostarea,$calificaciones,$porcentaje);
	if($tipoconfig=="Puntaje Mayor"){
	if($actividad=="Unidad 1" ){
	if($calificacion!=''){
	$calificacion1=$data_["Activida1"];
	$calificaciones["unidad1"]=$data_["unidad1"];
	$calificaciones["Activida1"]=$calificacion1;
	}
	}

	if($actividad=="Unidad 2" ){
	if($calificacion!=''){
	$calificacion2=$data_["Activida2"];
	$calificaciones["unidad2"]=$data_["unidad2"];
	$calificaciones["Activida2"]=$calificacion2;
	}
	}

	if($actividad=="Unidad 3" ){
	if($calificacion!=''){
	$calificacion3=$data_["Activida3"];
	$calificaciones["unidad3"]=$data_["unidad3"];
	$calificaciones["Activida3"]=$calificacion3;
	}
	}

	if($actividad=="Unidad 4" ){
	if($calificacion!=''){
	$calificacion4=$data_["Activida4"];
	$calificaciones["unidad4"]=$data_["unidad4"];
	$calificaciones["Activida4"]=$calificacion4;
	}
	}
	
	
	$porcentaje1=" Pts";
	
	$tipoconfigcalif="Puntaje Mayor";
	}
	if($tipoconfig=="Sumativo"){
	if($actividad=="Unidad 1" ){
	if($calificacion!=''){
	$calificacion1=$calificacion1+$data_["Activida1"];	
	}
	}
	if($actividad=="Unidad 2" ){
	if($calificacion!=''){
	$calificacion2=$calificacion2+$data_["Activida2"];	
	}
	}	
	if($actividad=="Unidad 3"){
	if($calificacion!=''){
	$calificacion3=$calificacion3+$data_["Activida3"];	
	}
	}
	if($actividad=="Unidad 4" ){
	if($calificacion!=''){
	$calificacion4=$calificacion4+$data_["Activida4"];	
	}
	}
 
	$porcentaje1=" %";
	$tipoconfigcalif="Sumativo";	
	}

	}
	}

	if($tipoconfigcalif=="Puntaje Mayor"){
	$totalpuntos=$calificacion1+$calificacion2+$calificacion3+$calificacion4;
	}else{
	$calificacion1=$calificacion1*0.25;
	$calificacion2=$calificacion2*0.25;
	$calificacion3=$calificacion3*0.25;
	$calificacion4=$calificacion4*0.25;	
	$totalpuntos=$calificacion1+$calificacion2+$calificacion3+$calificacion4;
	}

	$estadocalif1="Incompleto";
	if($calificacion1>0){
	$estadocalif1="Completo";
	}
	$estadocalif2="Incompleto";
	if($calificacion2>0){
	$estadocalif2="Completo";
	}
	$estadocalif3="Incompleto";
	if($calificacion3>0){
	$estadocalif3="Completo";
	}
	$estadocalif4="Incompleto";
	if($calificacion4>0){
	$estadocalif4="Completo";
	}
	
	$estado="Completo";
	if($estadocalif1=="Incompleto" || $estadocalif2=="Incompleto" || $estadocalif3=="Incompleto" || $estadocalif4=="Incompleto"){
	$estado="Incompleto";	
	}
	if($estado=="Incompleto"){
	$calificacion=obtenertitulocalificacion($totalpuntos);	
	//if($calificacion==1){
	//$calificacion="Pendiente";	
	//}
	}else{
	$calificacion=obtenertitulocalificacion($totalpuntos);	
	}
	$data["totalpuntos"]=$totalpuntos;
	$data["calificacion"]=$calificacion;
	$data["porcentaje1"]=$porcentaje1;
	$data["tipoconfigcalif"]=$tipoconfigcalif;
	return $data;
}

function obtener_puntajes_logrados($tipoconfig,$actividad,$calificacion,$puntostarea,$calificaciones,$porcentaje){
	$data["Activida1"]="";
	$data["Activida2"]="";
	$data["Activida3"]="";
	$data["Activida4"]="";
	$calificacion1=$calificaciones["Activida1"];
	$calificacion2=$calificaciones["Activida2"];
	$calificacion3=$calificaciones["Activida3"];
	$calificacion4=$calificaciones["Activida4"];
	if($tipoconfig=="Puntaje Mayor"){

	if($actividad=="Unidad 1" ){
	if($calificacion>=$calificaciones["unidad1"]){	
	$calificaciones["unidad1"]=$calificacion;
	if($calificacion>=0 && $calificacion!="" && $calificacion!="--"){	
	$calificacion=calcultarpuntoscalificacion($calificacion,$puntostarea);
	$calificacion1=$calificacion;
	}
	}		
	}
	if($actividad=="Unidad 2"){
	if($calificacion>=$calificaciones["unidad2"]){		
	$calificaciones["unidad2"]=$calificacion;	
	if($calificacion>=0 && $calificacion!="" && $calificacion!="--"){	
	$calificacion=calcultarpuntoscalificacion($calificacion,$puntostarea);
	$calificacion2=$calificacion;			
	}
	}
	}
	if($actividad=="Unidad 3"){
	if($calificacion>=$calificaciones["unidad3"]){
	$calificaciones["unidad3"]=$calificacion;		
	if($calificacion>=0 && $calificacion!="" && $calificacion!="--"){	
	$calificacion=calcultarpuntoscalificacion($calificacion,$puntostarea);
	$calificacion3=$calificacion;	
	}	
	}
	}
	if($actividad=="Unidad 4"){
	if($calificacion>=$calificaciones["unidad4"]){
	$calificaciones["unidad4"]=$calificacion;		
	if($calificacion>=0 && $calificacion!="" && $calificacion!="--"){	
	$calificacion=calcultarpuntoscalificacion($calificacion,$puntostarea);
	$calificacion4=$calificacion;
	}
	}
	}

	}

	if($tipoconfig=="Sumativo"){
	
	if($actividad=="Unidad 1" ){
	if($calificacion>0 && $calificacion!="" && $calificacion!="--"){
	//$calificacion=calcultarpuntoscalificacion($calificacion,$puntostarea);
	$porcentaje=$porcentaje/100;
	$calificacion=round($calificacion*$porcentaje);
	$calificacion1=$calificacion;
	}
	}

	if($actividad=="Unidad 2" ){
	if($calificacion>=0 && $calificacion!="" && $calificacion!="--"){	
	//$calificacion=calcultarpuntoscalificacion($calificacion,$puntostarea);
	$porcentaje=$porcentaje/100;
	$calificacion=round($calificacion*$porcentaje);
	$calificacion2=$calificacion;
	}
	}

	if($actividad=="Unidad 3" ){
	if($calificacion>=0 && $calificacion!="" && $calificacion!="--"){	
	//$calificacion=calcultarpuntoscalificacion($calificacion,$puntostarea);
	$porcentaje=$porcentaje/100;
	$calificacion=round($calificacion*$porcentaje);
	$calificacion3=$calificacion;
	}
	}

	if($actividad=="Unidad 4" ){
	if($calificacion>=0 && $calificacion!="" && $calificacion!="--"){	
	//$calificacion=calcultarpuntoscalificacion($calificacion,$puntostarea);
	$porcentaje=$porcentaje/100;
	$calificacion=round($calificacion*$porcentaje);
	$calificacion4=$calificacion;
	}
	}
	
	
	}


	$data["Activida1"]=$calificacion1;
	$data["Activida2"]=$calificacion2;
	$data["Activida3"]=$calificacion3;
	$data["Activida4"]=$calificacion4;
	$data["unidad1"]=$calificaciones["unidad1"];
	$data["unidad2"]=$calificaciones["unidad2"];
	$data["unidad3"]=$calificaciones["unidad3"];
	$data["unidad4"]=$calificaciones["unidad4"];

	return $data;

}

function calcultarpuntoscalificacion($c,$t){
	if($c>0){
	$p=($c*$t)/100;
	$c = round($p);
	}else{
	$c=0;	
	}
	return $c;
}
function calcularporcentajecalificacion($c){
	if($c>0){
	$p=($c*100)/25;
	$c = round($p);
	}else{
	$c=0;	
	}
	return $c;
}
function obtenertitulocalificacion($calificacion){
	$califNum="1";
	if($calificacion>=60 && $calificacion<=69.99 ){
	$califNum="2";
	}
	if($calificacion>=70 && $calificacion<=79.99 ){
	$califNum="3";
	}
	if($calificacion>=80 && $calificacion<=90.99 ){
	$califNum="4";
	}
	if($calificacion>90 ){
	$califNum="5";
	}
	return $califNum;
}
function obtenerdatosalumnomatriculadocalificacionesws($idmatriculacion)
{
	$data["idmatriculacion"]='';
	$data["iddatos_alumnos_fk"]='';
	$data["idofertas_disponibles_fk"]='';
	$data["ofertaacademicaname"]='';
	$data["documento"]='';
	$data["nombreapellido"]='';
	$data["curso"]='';
	$data["semestre"]='';
	$data["turno"]='';	
	$data["seccion"]='';	
	$data["anho"]='';	
	$data["estado"]='';	
	$data["anhomalla"]='';	
	$data["idlistado_ofertas_academica"]='';	
	$data["telef"]='';	
	$data["correo"]='';	
	$data["ciudadsucursal"]='';	
	$data["sucursal"]='';	
	$data["tipocarrera"]='';	
	$data["titulocarrera"]='';	
	$data["nacionalidad"]='';	
	$data["idlistado_de_sucursales"]='';	
	$data["categoria"]='';	
	$data["idconvocatoriafk"]='';	
	$data["estadoacademico"]='';	
	$data["idcaptadorfk"]='';	
	$data["puntoexpedicion"]='';	
	$sql_select= "Select  mtr.idmatriculacion,oftr.semestre_anho, mtr.iddatos_alumnos_fk, mtr.idofertas_disponibles_fk,lto.descripcion as ofertaacademicaname,dta.documento, concat(dta.nombre,' ',dta.apellido) as nombreapellido, oftr.curso, oftr.semestre, oftr.turno, oftr.seccion, oftr.anho, mtr.estado,mtr.anhomalla, ltc.nombre as convocatoria, sc.nombre as sucursal, lcp.nombre as captadorname, mtr.estadoacademico, dta.telef, dta.correo, sc.ciudad as ciudadsucursal,oftr.ofertas_academica_fk,lto.tipo as tipocarrera, dta.nacionalidad,sc.idlistado_de_sucursales, oftr.categoria,oftr.idconvocatoriafk, mtr.idcaptadorfk, sc.puntoexpedicion
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=oftr.ofertas_academica_fk
	inner join listado_convocatoria ltc on ltc.idlistado_convocatoria=oftr.idconvocatoriafk
	inner join listado_de_sucursales sc on sc.idlistado_de_sucursales=mtr.idsucursalesfk
	inner join listado_captador lcp on lcp.idlistado_captador=mtr.idcaptadorfk
	where mtr.idmatriculacion='$idmatriculacion' limit 1 ";
	
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$data["idmatriculacion"]=$valor['idmatriculacion'];
	$data["iddatos_alumnos_fk"]=$valor['iddatos_alumnos_fk'];
	$data["idofertas_disponibles_fk"]=$valor['idofertas_disponibles_fk'];
	$data["ofertaacademicaname"]=utf8_encode($valor['ofertaacademicaname']);
	$data["documento"]=utf8_encode($valor['documento']);
	$data["nombreapellido"]=utf8_encode($valor['nombreapellido']);
	$data["curso"]=utf8_encode($valor['curso']);
	$data["semestre"]=utf8_encode($valor['semestre']);
	$data["turno"]=utf8_encode($valor['turno']);
	$data["seccion"]=utf8_encode($valor['seccion']);
	$data["anho"]=utf8_encode($valor['anho']);
	$data["estado"]=utf8_encode($valor['estado']);
	$data["anhomalla"]=utf8_encode($valor['anhomalla']);
	$data["idlistado_ofertas_academica"]=utf8_encode($valor['ofertas_academica_fk']);
	$data["telef"]=utf8_encode($valor['telef']);
	$data["correo"]=utf8_encode($valor['correo']);
	$data["ciudadsucursal"]=utf8_encode($valor['ciudadsucursal']);
	$data["sucursal"]=utf8_encode($valor['sucursal']);
	$data["nacionalidad"]=utf8_encode($valor['nacionalidad']);
	$data["idlistado_de_sucursales"]=utf8_encode($valor['idlistado_de_sucursales']);
	$data["categoria"]=utf8_encode($valor['categoria']);
	$data["idconvocatoriafk"]=utf8_encode($valor['idconvocatoriafk']);
	$data["estadoacademico"]=utf8_encode($valor['estadoacademico']);
	$data["idcaptadorfk"]=utf8_encode($valor['idcaptadorfk']);
	$data["puntoexpedicion"]=utf8_encode($valor['puntoexpedicion']);


	}
	}
	return $data;
}



function buscar_calificacion_proceso_tesis_2($idAlumno,$idCarrera){
	$sql_select= "Select  mst.idmesa_examinadora_tema_titulo
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=oftr.ofertas_academica_fk
	inner join listado_convocatoria cn on cn.idlistado_convocatoria=oftr.idconvocatoriafk
	inner join listado_de_sucursales sc on sc.idlistado_de_sucursales=mtr.idsucursalesfk
	inner join listado_captador lcp on lcp.idlistado_captador=mtr.idcaptadorfk
	inner join listado_codigo_malla ltc on ltc.idlistado_codigo_malla=oftr.cod_malla_fk
	inner join tema_titulo_investigacion tm  on mtr.idmatriculacion=tm.idmatriculacion_fk
	inner join mesa_examinadora_tema_titulo mst on mst.idtema_titulo_investigacion_fk=tm.idtema_titulo_investigacion
	inner join tema_investigaion ta on ta.idtema_investigacion=tm.idtema_investigacion_fk
	inner join categoria_tema_titulo_investigacion cat on cat.idcategoria_tema_titulo_investigacion=tm.categoria_investigacion_fk
	inner join llamado_trabajo_final lm on lm.idllamado_trabajo_final=mst.idllamado_trabajo_final_fk
	where mst.estado_proceso='Aprobado' and dta.iddatos_alumnos='".$idAlumno."' and  lto.idlistado_ofertas_academica='".$idCarrera."'
	group by dta.iddatos_alumnos,lto.idlistado_ofertas_academica order by oftr.curso desc  ";
	
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
   	$totalpromedio=0;
  	$fecha_examen="";
  	$calificacion="";
  	$calificaciontexto="";
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{

	$idmesa_examinadora_tema_titulo=utf8_encode($valor['idmesa_examinadora_tema_titulo']);
	$data=obtener_table_planilla_calificacion_2($idmesa_examinadora_tema_titulo);
	$promedio=$data["promedio"];
	if($promedio>0){
	$totalpuntos=70+$promedio;
	}else{
	$totalpuntos=0;	
	}
	$totalpromedio=$totalpuntos;
	$fecha_examen=$data["fecha_examen"];

	$data=obtener_titulo_calificacion_tesis_2($totalpromedio);
	$calificacion=$data["califNum"];
	$calificaciontexto=$data["califText"];

	}
	}
	
	$data["totalpromedio"]=$totalpromedio;
	$data["fecha_examen"]=$fecha_examen;
	$data["califNum"]=$calificacion;
	$data["califText"]=$calificaciontexto;
	return $data;
}

function obtener_table_planilla_calificacion_2($idmesa_examinadora_tema_titulo_fk){
	$planilladetalle='';
	$sql_select= "Select cf.idcalificaciones_trabajo_final, it.descripcion as item_descripcion, cf.calificacion1, cf.calificacion2, cf.calificacion3,  cf.fecha_examen,  DATE_FORMAT(cf.fecha_examen, '%m') as mes, DATE_FORMAT(cf.fecha_examen, '%d') as dia, DATE_FORMAT(cf.fecha_examen, '%Y') as anho,  DATE_FORMAT(cf.hora_examen, '%H:%i') as hora_examen
	from item_calificacion_trabajo_final it inner join calificaciones_trabajo_final cf on cf.iditem_calificacion_trabajo_final_fk=it.iditem_calificacion_trabajo_final 
	inner join mesa_examinadora_tema_titulo ms on ms.idmesa_examinadora_tema_titulo=cf.idmesa_examinadora_tema_titulo_fk
	where cf.idmesa_examinadora_tema_titulo_fk='".$idmesa_examinadora_tema_titulo_fk."' ";
	
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $i= 1;
	$totalcalif1=0;
	$totalcalif2=0;
	$totalcalif3=0;
	$totalpromedio=0;
	$fecha_examen="";
	$hora_examen="";
	$mes="";
	$dia="";
	$anho="";
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idcalificaciones_trabajo_final=utf8_encode($valor['idcalificaciones_trabajo_final']);
	$item_descripcion=utf8_encode($valor['item_descripcion']);
	$calificacion1=utf8_encode($valor['calificacion1']);
	$calificacion2=utf8_encode($valor['calificacion2']);
	$calificacion3=utf8_encode($valor['calificacion3']);
	$fecha_examen=utf8_encode($valor['fecha_examen']);
	$hora_examen=utf8_encode($valor['hora_examen']);
	$mes=utf8_encode($valor['mes']);
	$dia=utf8_encode($valor['dia']);
	$anho=utf8_encode($valor['anho']);
	
	$totalcalif1=$totalcalif1+$calificacion1;
	$totalcalif2=$totalcalif2+$calificacion2;
	$totalcalif3=$totalcalif3+$calificacion3;
	
	$promedio = $calificacion1 + $calificacion2 + $calificacion3;
	
	$promedio = intval($promedio / 3);
	$totalpromedio=$totalpromedio+$promedio;
	
	}
	}

	
	if($hora_examen!=""){
	$horafinalizacion = date("H:i", strtotime($hora_examen . " +30 minutes"));
	}else{
	$horafinalizacion="";	
	}
	$data["promedio"]=$totalpromedio;
	$data["fecha_examen"]=$fecha_examen;
	$data["hora_examen"]=$hora_examen;
	$data["hora_finalizacion"]=$horafinalizacion;
	$data["mes"]=$mes;
	$data["dia"]=$dia;
	$data["anho"]=$anho;
	return $data;
}
function obtener_titulo_calificacion_tesis_2($puntos){
	$califNum="";
	$califText="";
	if($puntos>=60 && $puntos<=69){
	$califNum="2";
	}
	if($puntos>=70 && $puntos<=79 ){
	$califNum="3";
	}
	if($puntos>=80 && $puntos<=89 ){
	$califNum="4";
	}
	if($puntos>=90 && $puntos<=99 ){
	$califNum="5";
	}
	if($puntos==100 ){
	$califNum="5";
	$califText="Felicitado";	
	}
	$data["califNum"]=$califNum;
	$data["califText"]=$califText;
	return $data;
}

function obtener_informacion_seminario_ws($idmatriculacion,$codigocatedra){
	$data=obtenerdatosalumnomatriculadocalificacionesws($idmatriculacion);
	$iddatos_alumnos_fk=$data["iddatos_alumnos_fk"];
	$curso=$data["curso"];
	$semestre=$data["semestre"];
	$anho=$data["anho"];	
	$idlistado_ofertas_academica=$data["idlistado_ofertas_academica"];	
	$idconvocatoriafk=$data["idconvocatoriafk"];	
	$sql_select= "Select  se.idseminarios, se.nombre, se.costo, se.curso, se.anho, se.idlistado_convocatoria_fk,   se.idlistado_ofertas_academica_fk, se.estado, lo.descripcion as carrera_name,  lc.nombre as convocatoria, se.idlistado_aranceles_fk, la.descripcion as arancelname, se.fecha_inicio, se.fecha_fin, DATE_FORMAT(se.fecha_inicio, '%m') as mesejecucion
	from seminarios se inner join listado_ofertas_academica lo on lo.idlistado_ofertas_academica=se.idlistado_ofertas_academica_fk
	inner join listado_convocatoria lc on lc.idlistado_convocatoria=se.idlistado_convocatoria_fk
	inner join listado_aranceles la on la.idlistado_aranceles=se.idlistado_aranceles_fk
	where se.estado='Activo' and la.codigo='".$codigocatedra."' and se.curso='".$curso."' and se.anho='".$anho."' and se.idlistado_convocatoria_fk='".$idconvocatoriafk."' and lo.idlistado_ofertas_academica='".$idlistado_ofertas_academica."' limit 1 ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	$estadoseminario="Pendiente";
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$costo=$valor['costo'];
	$idlistado_aranceles_fk=$valor['idlistado_aranceles_fk'];
	$idArancel=obtener_id_arancele_seminario_ws($idmatriculacion,$idlistado_aranceles_fk);
	$totalpagado=buscar_total_pagado_seminario_ws_($idmatriculacion,$idArancel);
	$saldo=$costo-$totalpagado;
	if($saldo<=0){
	$estadoseminario="Aprobado";
	}else{
	$sql_select= "Select idexcepcion_arancel
	from excepcion_arancel_matriculados where estado='Activo'  and idmatriculacion_fk='$idmatriculacion'  and idlistado_aranceles_fk='$idlistado_aranceles_fk' limit 1";
	$idexcepcion_arancel=query_select_atributo_return_($sql_select,"idexcepcion_arancel");
	if($idexcepcion_arancel!=""){
	$estadoseminario="Aprobado";	
	}		
	}
	}
	}
	return $estadoseminario;
}

function obtener_id_arancele_seminario_ws($idmatriculacion,$idlistadoarancel){
	
	$data=obtenerdatosalumnomatriculadocalificacionesws($idmatriculacion);
	$curso=$data["curso"];
	$semestre=$data["semestre"];	
	$anho=$data["anho"];		
	$ofertas_academica_fk=$data["idlistado_ofertas_academica"];	
	
	$sql_select= "Select ar.idaranceles
	from aranceles ar inner join listado_aranceles ls on ls.idlistado_aranceles=ar.idlistado_aranceles_fk
	inner join listado_ofertas_academica lsa on lsa.idlistado_ofertas_academica=ar.ofertas_academica_fk
	inner join listado_codigo_arancel lc on lc.idcodigo_arancel=ar.idcodigo_arancel_fk
	where ar.estado='Activo' and ls.idlistado_aranceles='$idlistadoarancel' and ar.curso='$curso' and ar.semestre='$semestre' and ar.anho='$anho' and ar.ofertas_academica_fk='$ofertas_academica_fk' limit 1 ";
	$idaranceles=query_select_atributo_return_($sql_select,"idaranceles");
	return $idaranceles;
}

function buscar_total_pagado_seminario_ws_($idmatriculacion_fk,$idaranceles_fk)
{
	$pagado='0';
	$sql_select= "Select sum(dt.total) as pagado
	from cobranzas cr inner join detalle_cobranza dt on dt.idcobranzas_fk=cr.idcobranzas
	where cr.estado='Activo' and dt.estado='Activo' and  cr.idmatriculacion_fk='$idmatriculacion_fk' and dt.idaranceles_fk='$idaranceles_fk' ";
	
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$pagado=$valor['pagado'];
	}
	}
	
	$sql_select= "Select dt.iddetalle_cobranza
	from cobranzas cr inner join detalle_cobranza dt on dt.idcobranzas_fk=cr.idcobranzas
	where cr.estado='Activo' and dt.estado='Activo' and  cr.idmatriculacion_fk='$idmatriculacion_fk' and dt.idaranceles_fk='$idaranceles_fk' ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $totalnormalizacion=0;
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$iddetalle_cobranza=$valor['iddetalle_cobranza'];
	$sql_select= "Select sum(monto) as totalnormalizacion from normalizacionpagos where estado='Activo' and iddetalle_cobranza_fk='$iddetalle_cobranza'  limit 1";
	$n=query_select_atributo_return_($sql_select,"totalnormalizacion");
	$totalnormalizacion=$totalnormalizacion+$n;
	}
	}
	
	$pagado=$pagado-$totalnormalizacion;
	return $pagado;
}


function obtener_calificaciones_homolagacion_ws($idmalla,$idmatriculacion,$idalumno){
	$data_["calificacion"]="";
	$data_["fecha_examen"]="";
	$data_["nro_acta"]="";
	$data_["libro_acta"]="";
	if($idmatriculacion!=""){
	$sql_select= "Select idcalificacion_homologaciones,calificacion,fecha_examen,nro_acta,libro_acta
	from calificacion_homologaciones
	where idmatriculacionfk='$idmatriculacion' and idmallafk='$idmalla' and estado='Activo' limit 1 ";
	}
	if($idalumno!=""){
	$sql_select= "Select c.idcalificacion_homologaciones, c.calificacion, c.fecha_examen, c.nro_acta, c.libro_acta
	from calificacion_homologaciones c inner join matriculacion m on m.idmatriculacion=c.idmatriculacionfk
	where m.estado='Activo' and m.iddatos_alumnos_fk='$idalumno' and c.idmallafk='$idmalla' and c.estado='Activo' limit 1 ";	
	}
	$result=query_select_($sql_select);
	$valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$data_["calificacion"]=utf8_encode($valor['calificacion']);
	$data_["fecha_examen"]=utf8_encode($valor['fecha_examen']);
	$data_["nro_acta"]=utf8_encode($valor['nro_acta']);
	$data_["libro_acta"]=utf8_encode($valor['libro_acta']);
	}
	}
	return $data_;
}
function obtener_calificaciones_convalidaciones_ws($idmatriculacion,$idmalla,$iddatos_alumnos_fk,$listado_oferta_academic_fk,$desde){
	$data_["calificacion"]="";
	$data_["fecha_examen"]="";
	$data_["nro_acta"]="CONV.";
	$data_["libro_acta"]="CONV.";
	if($desde=="vista"){
	$sql_select= "Select idcalificacion_convalidados,calificacion, fecha_utilizar, fecha_examen
	from calificacion_convalidados
	where idmatriculacionfk='$idmatriculacion' and idmallafk='$idmalla' and estado='Activo' limit 1";
	}
	if($desde=="certificado"){
	$sql_select= "Select c.idcalificacion_convalidados, c.calificacion, c.fecha_examen, c.fecha_utilizar
	from calificacion_convalidados c inner join matriculacion m on m.idmatriculacion=c.idmatriculacionfk
	where m.estado='Activo' and  m.iddatos_alumnos_fk='$iddatos_alumnos_fk' and c.idmallafk='$idmalla' and c.estado='Activo' limit 1";	
	}
	$result=query_select_($sql_select);
	$valor= mysqli_num_rows($result);
	$fecha_utilizar="";
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$data_["calificacion"]=utf8_encode($valor['calificacion']);
	$data_["fecha_examen"]=utf8_encode($valor['fecha_examen']);
	$fecha_utilizar=utf8_encode($valor['fecha_utilizar']);
	}
	}
	if($fecha_utilizar=="Fecha_Resolucion"){
	$sql_select= "Select iddatosextraconvalidacion, dictamente, carreraorigen, universidadorigen, nroresolucion, fecharesolucion, observacion 
	from datos_extra_convalidacion  where iddatos_alumnos_fk='$iddatos_alumnos_fk' and listado_oferta_academic_fk='$listado_oferta_academic_fk' ";
	
	$result=query_select_($sql_select);
	$valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$data_["fecha_examen"]=utf8_encode($valor['fecharesolucion']);
	}
	}
	}

	return $data_;
}
function obtener_datos_extra_convalidacion_ws($iddatos_alumnos_fk,$listado_oferta_academic_fk){
	$sql_select= "Select iddatosextraconvalidacion, dictamente, carreraorigen, universidadorigen, nroresolucion, fecharesolucion, observacion 
	from datos_extra_convalidacion  where iddatos_alumnos_fk='$iddatos_alumnos_fk' and listado_oferta_academic_fk='$listado_oferta_academic_fk' ";
	$result=query_select_($sql_select);
	$data_= mysqli_fetch_assoc($result);
	return $data_;
}


?>