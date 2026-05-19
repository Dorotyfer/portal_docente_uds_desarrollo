/*
HISTORIAL DE CALENDARIO DE CLASE
*/
function ver_cerrar_calendario_de_clases(d){
	if(d=="1"){
	display_visible_("divHistorialDeCalendarioClases")
	seleccionar_tipo_calendario_clase("1")
	}else{
	display_none_("divHistorialDeCalendarioClases")
	}
}
function buscar_mis_calendario_(){
	if(document.getElementById("btnOpcionesTipoCalendarioClase1").className=="btnPagoOnline4"){
	buscar_mis_calendario_de_clase("peticion","")	
	}
	if(document.getElementById("btnOpcionesTipoCalendarioClase2").className=="btnPagoOnline4"){
	buscar_mis_calendario_de_clase_historico("peticion","")	
	}
}
function seleccionar_tipo_calendario_clase(d){
	add_classname_("btnOpcionesTipoCalendarioClase1","btnPagoOnline3")
	add_classname_("btnOpcionesTipoCalendarioClase2","btnPagoOnline3")
	display_none_("divhistorialmicalendarioclase")
	display_none_("divhistorialmicalendarioclasehistorico")
	if(d=="1"){
	add_classname_("btnOpcionesTipoCalendarioClase1","btnPagoOnline4")
	display_visible_("divhistorialmicalendarioclase")
	buscar_mis_calendario_de_clase("peticion","")
	}
	if(d=="2"){
	add_classname_("btnOpcionesTipoCalendarioClase2","btnPagoOnline4")
	display_visible_("divhistorialmicalendarioclasehistorico")
	buscar_mis_calendario_de_clase_historico("peticion","")
	}
	
}
function buscar_mis_calendario_de_clase(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	var codcarrera=value_("inptCarrerasBuscarHistorialCalendarioClase")
	edit_innerhtml_("divhistorialmicalendarioclase", paginacargando)
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"codcarrera": codcarrera,
	"funt": "calendario_clase"
	};
	var url_= "../es/php/calendario_clase.php";
    ajax_buscar_a(datos,url_,"buscar_mis_calendario_de_clase")
	}
	if(fn=="return"){	
	edit_innerhtml_("divhistorialmicalendarioclase", datos_return[2])
	}
}
function buscar_mis_calendario_de_clase_historico(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	var codcarrera=value_("inptCarrerasBuscarHistorialCalendarioClase")
	edit_innerhtml_("divhistorialmicalendarioclasehistorico", paginacargando)
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"codcarrera": codcarrera,
	"funt": "calendario_clase_historico"
	};
	var url_= "../es/php/calendario_clase.php";
    ajax_buscar_a(datos,url_,"buscar_mis_calendario_de_clase_historico")
	}
	if(fn=="return"){	
	edit_innerhtml_("divhistorialmicalendarioclasehistorico", datos_return[2])
	}
}
/*
DETALLES DEL CALENDARIO
*/
var idCatedraAsignarCalendario="";
function ver_detalle_calendario(d){
	idCatedraAsignarCalendario=d.id
	edit_innerhtml_("pTituloCatedraCalendarioClase", d.name)
	Ver_Cerrar_Ventana_("divInfoCalendarioClases","1")
	opciones_detalle_calendario_clase(1)
	obtener_datos_docente_calendario("peticion","")
}
function obtener_datos_docente_calendario(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	edit_innerhtml_("divDatosDocenteCalendario", paginacargando)
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"idcatedraasignada": idCatedraAsignarCalendario,
	"funt": "obtener_datos_docente_calendario"
	};
	var url_= "../es/php/calendario_clase.php";
    ajax_buscar_a(datos,url_,"obtener_datos_docente_calendario")
	}
	if(fn=="return"){
	edit_innerhtml_("divDatosDocenteCalendario", datos_return[2])
	}
}
function opciones_detalle_calendario_clase(d){
	add_classname_("btnDetalleCalendario1", "btnCalendario2")
	add_classname_("btnDetalleCalendario2", "btnCalendario2")
	add_classname_("btnDetalleCalendario3", "btnCalendario2")
	display_none_("divinfodelcalendario")
	display_none_("divinfodelcalendarioexamenes")
	display_none_("divinfodelcalendariosolicitudes")
	if(d=="1"){
	display_visible_("divinfodelcalendario")
	add_classname_("btnDetalleCalendario1","btnCalendario3")
	buscar_detalle_calendario_horario_clase("peticion","")	
	buscar_detalle_calendario_general("peticion","")		
	}
	if(d=="2"){
	display_visible_("divinfodelcalendarioexamenes")
	add_classname_("btnDetalleCalendario2","btnCalendario3")
	buscar_detalle_calendario_examenes("peticion","")
	}
	if(d=="3"){
	display_visible_("divinfodelcalendariosolicitudes")
	add_classname_("btnDetalleCalendario3","btnCalendario3")
	buscar_detalle_calendario_solicitudes("peticion","")
	}
}


function buscar_detalle_calendario_general(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	edit_innerhtml_("tbCalendarioGeneral", paginacargando)
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"idcatedraasignada": idCatedraAsignarCalendario,
	"funt": "buscar_calendario_general"
	};
	var url_= "../es/php/calendario_clase.php";
    ajax_buscar_a(datos,url_,"buscar_detalle_calendario_general")
	}
	if(fn=="return"){
	edit_innerhtml_("tbCalendarioGeneral", datos_return[2])
	}
}
function buscar_detalle_calendario_horario_clase(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	edit_innerhtml_("tbCalendarioHorarioClase", paginacargando)
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"idcatedraasignada": idCatedraAsignarCalendario,
	"funt": "buscar_horarios_clase"
	};
	var url_= "../es/php/calendario_clase.php";
    ajax_buscar_a(datos,url_,"buscar_detalle_calendario_horario_clase")
	}
	if(fn=="return"){	
	edit_innerhtml_("tbCalendarioHorarioClase", datos_return[2])
	}
}
function buscar_detalle_calendario_examenes(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	edit_innerhtml_("tbCalendarioExamenEtapa1", paginacargando)
	edit_innerhtml_("tbCalendarioExamenEtapa2", paginacargando)
	edit_innerhtml_("tbCalendarioExamenEtapa3", paginacargando)
	edit_innerhtml_("tbCalendarioExamenEtapa4", paginacargando)
	obtener_datos_user();
		var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"idcatedraasignada": idCatedraAsignarCalendario,
	"funt": "buscar_calendario_examenes"
	};
	var url_= "../es/php/calendario_clase.php";
    ajax_buscar_a(datos,url_,"buscar_detalle_calendario_examenes")
	}
	if(fn=="return"){	
	edit_innerhtml_("tbCalendarioExamenEtapa1", datos_return[4])
	edit_innerhtml_("tbCalendarioExamenEtapa2", datos_return[5])
	edit_innerhtml_("tbCalendarioExamenEtapa3", datos_return[6])
	edit_innerhtml_("tbCalendarioExamenEtapa4", datos_return[7])
	}
}
function buscar_detalle_calendario_solicitudes(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	edit_innerhtml_("tbCalendarioSolicitudRecuperatoria", paginacargando)
	edit_innerhtml_("tbCalendarioSolicitudSustitutivo", paginacargando)
	edit_innerhtml_("tbCalendarioSolicitudSuficiencia", paginacargando)
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"idcatedraasignada": idCatedraAsignarCalendario,
	"funt": "buscar_calendario_solicitudes"
	};
	var url_= "../es/php/calendario_clase.php";
    ajax_buscar_a(datos,url_,"buscar_detalle_calendario_solicitudes")
	}
	if(fn=="return"){	
	edit_innerhtml_("tbCalendarioSolicitudRecuperatoria", datos_return[4])
	edit_innerhtml_("tbCalendarioSolicitudSustitutivo", datos_return[5])
	edit_innerhtml_("tbCalendarioSolicitudSuficiencia", datos_return[6])
	}
}
