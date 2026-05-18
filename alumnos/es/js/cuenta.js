var paginacargando = "<center><br><br><img src='../es/src/cargando.gif' style='width:30px' /></center>";
var paginaregistronoencontrado = "<table style='width:100%;height:100%'><tr><td><center><p class='pTituloOs_1' >DATOS NO ENCONTRADOS...</p></center></td></tr></table>";
	window.onload=function()
	{
	var result=obtener_tipo_de_navegador_m_e();
	if(result!=false){
	window.location="/alumnos/ms/login.html";}
	else{}

	if (typeof history.pushState === "function") {
	history.pushState("jibberish", null, null);
	window.onpopstate = function () {
	history.pushState('newjibberish', null, null);
	evento_atras();
	//volver_atras_pagina()
	// Handle the back (or forward) buttons here
	// Will NOT handle refresh, use onbeforeunload for this.
	};
    }  else {
	var ignoreHashChange = true;
	window.onhashchange = function () {
	if (!ignoreHashChange) {
	ignoreHashChange = true;
	window.location.hash = Math.random();
	// Detect and redirect change here
	// Works in older FF and IE9
	// * it does mess with your hash symbol (anchor?) pound sign
	// delimiter on the end of the URL
	}else {
	ignoreHashChange = false;   
	}
	};
	}	
	buscar_datos_del_usuario("peticion","")
}
function evento_atras(){
	if(cerrar_ventanas_por_evento("divPagosOnline")==true){return}
	if(cerrar_ventanas_por_evento("divHistorialDePagos")==true){return}
	if(cerrar_ventanas_por_evento("divCredencialesDeAcceso")==true){return}
	if(cerrar_ventanas_por_evento("divHistorialDePagos")==true){return}
	if(cerrar_ventanas_por_evento("divRecuperacionDeCuenta")==true){return}
}
function cerrar_ventanas_por_evento(id_){
	if(document.getElementById(id_).style.display==""){
	display_none_(id_)
	return true
	}else{
	return false
	}
}
function buscar_datos_del_usuario(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	verCerrarEfectoCargando("1")
	obtener_datos_user();
	document.cookie = "user=" + userid + ";max-age=86400;path=/";
	document.cookie = "pass=" + passuser + ";max-age=86400;path=/";
	var datos = {
	"user": userid,
	"pass": passuser,
	"navegador": navegador,
	};
	var url_= "../es/php/buscar_datos_usuario.php";
    ajax_buscar_a(datos,url_,"buscar_datos_del_usuario")
	}
	if(fn=="return"){	
	verCerrarEfectoCargando("2")
	var nombre = datos_return["2"];
	var carreras1 = datos_return["carreras1"];
	var carreras2 = datos_return["carreras2"];
	var carrerasacademico = datos_return["carrerasacademico"];
	//edit_innerhtml_('TdCarrerasSolicitudExamenes', datos_return["inptCarrerasSolicitudesExamenes"])
	//edit_innerhtml_('inptCarrerasSolicitudExamenes', carreras2)
	//edit_innerhtml_('inptCarrerasHistorialPagos', carreras1)
	edit_innerhtml_('DivCarrerasHistorialPagos',  datos_return["inptCarrerasHistorialPagos"])
	//edit_innerhtml_('inptCarrerasBuscarHistorialCalendarioClase', carreras2)
	edit_innerhtml_('tdCarrerasBuscarHistorialCalendarioClase',  datos_return["inptCarrerasCalendario"])
	//edit_innerhtml_('inptCarrerasBuscarHistorialMisCalificaciones', carreras2)
	edit_innerhtml_('tdCarrerasBuscarHistorialMisCalificaciones', datos_return["inptCarrerasCalificaciones"])
	//edit_innerhtml_('inptCarrerasSolicitudesAcademicas', carreras2)
	edit_innerhtml_('TdCarrerasSolicitudesAcademicas', datos_return["inptCarrerasSolicitudesAcademicas"])
	edit_innerhtml_('tdMisCursoMoodleOfertaAcademica', datos_return["inptCursoMoodleOfertaAcademica"])
	//edit_innerhtml_('inptCarrerasPagoOnline', carreras1)
	edit_innerhtml_('DivCarrerasPagoOnline', datos_return["inptCarrerasPagoOnline"])
	edit_value_('inptEditRUC', datos_return["ruc"])
	edit_value_('inptEditRazonSocial', datos_return["razon_social"])
	edit_value_('inptEditDirecion', datos_return["direccion"])
	edit_value_('inptEditCorreo', datos_return["correo_ruc"])
	edit_value_('inptEditTipoContribuyente', datos_return["tipocontribuyente"])
	edit_value_('inptEditCorreoCuenta', datos_return["correo"])
	edit_value_('inptAparienciaFondoUser', datos_return["url_fondo"])
	edit_value_('inptAparienciaTemaUser', datos_return["tema"])
	edit_value_('inptAparienciaVersionUser', datos_return["version"])
	if(datos_return["ventana_bienvenida"]!="1"){
	$("div[id=divbienvenida]").fadeIn(350);
	}
	if(carreras1==""){
	display_none_('divMenuHistorialPagos')
	display_none_('divMenuPagosOnline')
	}
	edit_innerhtml_('PNombreUsuario', nombre)
	cargar_formas_de_pago("peticion","")
	ver_opciones_recordatorio("1")
	cambiar_fondo_apariencia()
	cambiar_tema_apariencia()
	cambiar_version_apariencia()
	}
}
/*
IR AL CANAL DE YOUTUBE
*/
function ir_al_canal_youtube(){
	window.open("https://www.youtube.com/playlist?list=PL4rfco59X_gMREU1lB20CX3YkHEHyDu40")
}

/*
CARGAR FORMAS DE PAGOS
*/
function cargar_formas_de_pago(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	obtener_datos_user();
	var datos = {
	"user": userid,
	"pass": passuser,
	"navegador": navegador,
	"funt": "obtener_formas_de_pago"
	};
	var url_= "../es/php/obtener_formas_de_pago.php";
    ajax_buscar_a(datos,url_,"cargar_formas_de_pago")
	}
	if(fn=="return"){	
	edit_innerhtml_("inptMetodoPago", datos_return["2"])
	}
}
/*
CERRAR SESION 
*/
function cerrarSesion(fn,datos_return) {
	if(fn=="peticion"){	
	verCerrarEfectoCargando("1")
	document.cookie = "user=;max-age=86400;path=/";
	document.cookie = "pass=;max-age=86400;path=/";
	var datos = new FormData();
	obtener_datos_user();
	datos.append("useru", userid)
	datos.append("passu", passuser)
	datos.append("navegador", navegador)
	var url_= "../es/php/cerrarsesion.php";
    ajax_insert_update_delete_(datos,url_,"cerrarSesion")	
	}
	if(fn=="return"){
	ir_a_login()
	}
}
/*
MENU
*/
function ver_cerrar_opciones_menu(d){
	display_none_("divMenuCuenta")
	display_none_("divMenuAdministrativo")
	display_none_("divMenuAcademicos")
	if(d=="1"){
	display_visible_("divMenuCuenta")
	}
	if(d=="2"){	
	display_visible_("divMenuAdministrativo")	
	}
	if(d=="3"){	
	display_visible_("divMenuAcademicos")	
	}
}
/*
HISTORIAL DE CALENDARIO DE CLASE
*/
function seleccionar_ofertas_calendario_academico(inptselect){
	$("input[name=inptCarrerasCalendario]").each(function(i, inpt){
	inpt.className="btncarrerasselect2";
	});
	inptselect.className="btncarrerasselect1";
	if(document.getElementById("btnOpcionesTipoCalendarioClase1").className=="btnPagoOnline4"){
	buscar_mis_calendario_de_clase("peticion","")	
	}
	if(document.getElementById("btnOpcionesTipoCalendarioClase2").className=="btnPagoOnline4"){
	buscar_mis_calendario_de_clase_historico("peticion","")	
	}
}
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
	var codcarrera=""
	$("input[name=inptCarrerasCalendario]").each(function(i, inpt){
	if(inpt.className=="btncarrerasselect1"){
	codcarrera=inpt.id
	}
	});
	if(codcarrera==""){return}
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
	var codcarrera=""
	$("input[name=inptCarrerasCalendario]").each(function(i, inpt){
	if(inpt.className=="btncarrerasselect1"){
	codcarrera=inpt.id
	}
	});
	if(codcarrera==""){return}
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
/*
MIS CALIFICACIONES
*/
function seleccionar_ofertas_calificaciones(inptselect){
	$("input[name=inptCarrerasCalificaciones]").each(function(i, inpt){
	inpt.className="btncarrerasselect2";
	});
	inptselect.className="btncarrerasselect1";
	buscar_listado_catedras_mis_calificaciones("peticion","")
}
function ver_cerrar_historial_de_calificaciones(d){
	if(d=="1"){
	display_visible_("divHistorialMisCalificaciones")
	buscar_listado_catedras_mis_calificaciones("peticion","")
	}
}
function buscar_listado_catedras_mis_calificaciones(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	var codcarrera=""
	$("input[name=inptCarrerasCalificaciones]").each(function(i, inpt){
	if(inpt.className=="btncarrerasselect1"){
	codcarrera=inpt.id
	}
	});
	if(codcarrera==""){return}	
	edit_innerhtml_("divlistadocatedracalificaciones", paginacargando)
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"codcarrera": codcarrera,
	"funt": "buscar_listado_catedra_calificaciones"
	};
	var url_= "../es/php/consultar_mis_calificaciones.php";
    ajax_buscar_a(datos,url_,"buscar_listado_catedras_mis_calificaciones")
	}
	if(fn=="return"){	
		edit_innerhtml_("divlistadocatedracalificaciones", datos_return[2])
	}
}
/*
SOLICITUDES ACADEMICAS
*/
function seleccionar_ofertas_solicitudes_academicas(inptselect){
	$("input[name=inptCarrerasSolicitudesAcademicas]").each(function(i, inpt){
	inpt.className="btncarrerasselect2";
	});
	inptselect.className="btncarrerasselect1";
}
function ver_cerrar_solicitudes_academicas(d){
	if(d=="1"){
	display_visible_("divSolicitudesAcademicas")
	}
}

var tiposolicitudacademica="";

function ver_ventana_catedras_solicitudes_academicas(d,t){
	if(d=="1"){
	
	if(t=="1"){
	tiposolicitudacademica=t
	display_visible_("divListadoCatedrasSolicitudesAcademicas")
	edit_innerhtml_("pTituloSolicitudesAcademicas", "Corrección de Tareas")
	buscar_listado_catedras_solicitudes_academicas("peticion","")
	}

	if(t=="2"){
	tiposolicitudacademica=t
	display_visible_("divListadoCatedrasSolicitudesAcademicas")
	edit_innerhtml_("pTituloSolicitudesAcademicas", "Verificación de Calificación")
	buscar_listado_catedras_solicitudes_academicas("peticion","")
	}

	if(t=="3"){
	tiposolicitudacademica=t
	display_visible_("divListadoCatedrasSolicitudesAcademicas")
	edit_innerhtml_("pTituloSolicitudesAcademicas", "Solicitud de Recuperatorio")
	buscar_catedras_solicitudes_recuperacion("peticion","")
	}
	
	if(t=="4"){
	tiposolicitudacademica=t;
	edit_innerhtml_("pTituloSolicitudestitulo", "Solicitud de Título")
	display_visible_("divSolicitudesTitulos")
	var texto=""
	$("input[name=inptCarrerasSolicitudesAcademicas]").each(function(i, inpt){
	if(inpt.className=="btncarrerasselect1"){
	texto=inpt.value
	}
	});
	edit_value_("inptArancelSolicitudTitulo",texto)
	obtener_control_criterios_solicitud_titulo("peticion","")
	}
	
	if(t=="5"){
	tiposolicitudacademica=t;
	edit_innerhtml_("pTituloSolicitudescertificado", "Solicitud de Certificado de Estudios")
	var texto=""
	$("input[name=inptCarrerasSolicitudesAcademicas]").each(function(i, inpt){
	if(inpt.className=="btncarrerasselect1"){
	texto=inpt.value
	}
	});
	edit_value_("inptArancelSolicitudCertificado",texto)
	obtener_lista_de_certificados_de_estudios("peticion","");
	verCerrarEfectoCargando("1")
	}
	}
	anterior_listado_catedras_solicitudes_academicas()
}

function obtener_precio_de_certificado_de_estudios() {
	var select = document.getElementById("inptTipoCertificadoSolicitudCertificado");
	var optionSeleccionada = select.options[select.selectedIndex];
	var idArancel = $(optionSeleccionada).attr('id');
	var ctr = $(optionSeleccionada).attr('name');
	if(ctr!=""){
	edit_innerhtml_("p_mensaje_informativa_solicitud_certificado","Ya cuenta con un certificado de estudios solicitado y en proceso.")
	display_none_("btn_mensaje_informativa_solicitud_certificado_1")
	display_visible_("btn_mensaje_informativa_solicitud_certificado_2")
	edit_value_("inptCostoArancelSolicitudCertificado", "0")
	}else{
	edit_innerhtml_("p_mensaje_informativa_solicitud_certificado","El proceso de confirmación puede tardar hasta 72hs despues del pago.")	
	display_visible_("btn_mensaje_informativa_solicitud_certificado_1")
	display_none_("btn_mensaje_informativa_solicitud_certificado_2")
	edit_value_("inptCostoArancelSolicitudCertificado", idArancel)
	}
}

function obtener_lista_de_certificados_de_estudios(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	verCerrarEfectoCargando("1")	
	display_none_("p_mensaje_informativa_solicitud_certificado")
	var codcarrera=""
	$("input[name=inptCarrerasSolicitudesAcademicas]").each(function(i, inpt){
	if(inpt.className=="btncarrerasselect1"){
	codcarrera=inpt.id
	}
	});
	if(codcarrera==""){return}	
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"carreras_cod": codcarrera,
	"funt": "obtener_tipo_de_certificado_de_estudio"
	};
	var url_= "../es/php/consultar_aranceles.php";
    ajax_buscar_a(datos,url_,"obtener_lista_de_certificados_de_estudios")
	}
	if(fn=="return"){	
	edit_innerhtml_("inptTipoCertificadoSolicitudCertificado", datos_return[2])
	display_visible_("divSolicitudesCertificadodeEstudio")
	display_visible_("p_mensaje_informativa_solicitud_certificado")
	if(datos_return[2]==""){
	display_none_("btn_mensaje_informativa_solicitud_certificado_1")
	display_visible_("btn_mensaje_informativa_solicitud_certificado_2")
	edit_innerhtml_("p_mensaje_informativa_solicitud_certificado","No existen tipos de certificados disponibles para la carrera seleccionada.")
	}else{
	display_visible_("btn_mensaje_informativa_solicitud_certificado_1")
	display_none_("btn_mensaje_informativa_solicitud_certificado_2")
	edit_innerhtml_("p_mensaje_informativa_solicitud_certificado","El proceso de confirmación puede tardar hasta 72hs.")
	}
	verCerrarEfectoCargando("")
	}
}


function buscar_catedras_solicitudes_recuperacion(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	var codcarrera=""
	$("input[name=inptCarrerasSolicitudesAcademicas]").each(function(i, inpt){
	if(inpt.className=="btncarrerasselect1"){
	codcarrera=inpt.id
	}
	});
	if(codcarrera==""){return}	
	edit_innerhtml_("divRegistroListadoCatedrasSolicitudesAcademicas", paginacargando)
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"anho": "",
	"curso": "",
	"idcarrera": codcarrera,
	"catedra": "",
	"funt": "buscar_datos_catedras_ampliacion"
	};
	var url_= "../es/php/consultar_catedras.php";
    ajax_buscar_a(datos,url_,"buscar_catedras_solicitudes_recuperacion")
	}
	if(fn=="return"){
	edit_innerhtml_("divRegistroListadoCatedrasSolicitudesAcademicas", datos_return["2"])
	seleccionar_catedras_solicitudes_recuperacion()
	}
}
function seleccionar_catedras_solicitudes_recuperacion(){
	var control=0;
	$("input[name=check_catedras_solicitud_ampliacion]").each(function(i, elementohtml){
	if(elementohtml.checked==true){
	control=control+1
	}
	});
	if(control>0){
	add_classname_("btnSiguienteSolicitudAcademica","btnSolicitudesAcademicas4")
	}else{
	add_classname_("btnSiguienteSolicitudAcademica","btnSolicitudesAcademicas2")
	}
}
function buscar_listado_catedras_solicitudes_academicas(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	var codcarrera=""
	$("input[name=inptCarrerasSolicitudesAcademicas]").each(function(i, inpt){
	if(inpt.className=="btncarrerasselect1"){
	codcarrera=inpt.id
	}
	});
	if(codcarrera==""){return}	
	edit_innerhtml_("divRegistroListadoCatedrasSolicitudesAcademicas", paginacargando)
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"anho": "",
	"curso": "",
	"idcarrera": codcarrera,
	"tiporeclamo": tiposolicitudacademica,
	"catedra": "",
	"funt": "buscar_datos_catedra"
	};
	var url_= "../es/php/consultar_catedras.php";
    ajax_buscar_a(datos,url_,"buscar_listado_catedras_solicitudes_academicas")
	}
	if(fn=="return"){
	edit_innerhtml_("divRegistroListadoCatedrasSolicitudesAcademicas", datos_return["2"])
	seleccionar_catedras_solicitudes_academicas()
	}
}
function seleccionar_catedras_solicitudes_academicas(){
	var control=0;
	$("input[name=check_catedras_solicitud_calificacion]").each(function(i, elementohtml){
	if(elementohtml.checked==true){
	control=control+1
	}
	});
	if(control>0){
	add_classname_("btnSiguienteSolicitudAcademica","btnSolicitudesAcademicas4")
	}else{
	add_classname_("btnSiguienteSolicitudAcademica","btnSolicitudesAcademicas2")
	}
}
function siguiente_listado_catedras_solicitudes_academicas(){
	if(document.getElementById("btnSiguienteSolicitudAcademica").className=="btnSolicitudesAcademicas2"){return}
	display_none_("divopcionsolicitudacademica1")
	display_visible_("divopcionsolicitudacademica2")
}
function anterior_listado_catedras_solicitudes_academicas(){
	display_visible_("divopcionsolicitudacademica1")
	display_none_("divopcionsolicitudacademica2")
}
function enviar_solicitudes_academicos_(){
	
	if(tiposolicitudacademica=="1"){
	enviar_solicitudes_academicos("peticion","")
	}
	if(tiposolicitudacademica=="2"){
	enviar_solicitudes_academicos("peticion","")
	}
	if(tiposolicitudacademica=="3"){
	enviar_solicitudes_academicos_recuperatorio("peticion","")
	}
	if(tiposolicitudacademica=="4"){
	enviar_solicitudes_titulo("peticion","")
	}
	if(tiposolicitudacademica=="5"){
	enviar_solicitudes_certificados_de_estudio("peticion","")
	}
}


function enviar_solicitudes_certificados_de_estudio(fn,datos_return) {
	if(fn=="peticion"){	
	if(isNullString_(inptTipoCertificadoSolicitudCertificado,"FALTA SELECCIONAR TIPO CERTIFICADO DE ESTUDIO")==false){return false}
	var idcarrera=""
	$("input[name=inptCarrerasSolicitudesAcademicas]").each(function(i, inpt){
	if(inpt.className=="btncarrerasselect1"){
	idcarrera=inpt.id
	}
	});
	var idarancel_fk_solicitud_certificado=value_("inptTipoCertificadoSolicitudCertificado")
	if(idarancel_fk_solicitud_certificado==""){ver_vetana_informativa("FALTA SELECCIONAR TIPO CERTIFICADO DE ESTUDIO")
	return false;}
	var titulo_certificado = $('#inptTipoCertificadoSolicitudCertificado option:selected').text(); 
	if(idcarrera==""){
	ver_vetana_informativa("FALTO SELECCIONAR LA CARRERA")
	return
	}
	var datos = new FormData();
	obtener_datos_user();
	datos.append("useru", userid)
	datos.append("passu", passuser)
	datos.append("navegador", navegador)
	datos.append("funt", "enviar_centificados_de_estudio")
	datos.append("idlistado_ofertas_academica_fk", idcarrera)
	datos.append("idarancelfk", idarancel_fk_solicitud_certificado)
	datos.append("titulo_solicitud",titulo_certificado)
	var url_= "../es/php/enviar_solicitud_certificado.php";
	ajax_insert_update_delete_(datos,url_,"enviar_solicitudes_certificados_de_estudio")	
	}
	if(fn=="return"){
	if(datos_return==true){
	ver_vetana_informativa("SOLICITUD ENVIADOS CORRECTAMENTE")
	edit_value_("inptTipoCertificadoSolicitudCertificado","")
	display_visible_("divopcionsolicitudacademica1")
	display_none_("divSolicitudesCertificadodeEstudio")
	}
	}
}


function enviar_solicitudes_academicos_recuperatorio(fn,datos_return) {
	if(fn=="peticion"){		
	var idcarrera=""
	$("input[name=inptCarrerasSolicitudesAcademicas]").each(function(i, inpt){
	if(inpt.className=="btncarrerasselect1"){
	idcarrera=inpt.id
	}
	});
	var observacion=value_("inpObservacionSolicitudesAcademicas")
	if(idcarrera==""){
	ver_vetana_informativa("FALTO SELECCIONAR LA CARRERA")
	return
	}
	var datos = new FormData();
	obtener_datos_user();
	var control=0;
	$("input[name=check_catedras_solicitud_ampliacion]").each(function(i, elementohtml){
	if(elementohtml.checked==true){
	var idcatedra = $(elementohtml).attr("id")
	var anho = $(elementohtml).attr("nickname")
	var curso = $(elementohtml).attr("give-name")
	datos.append("idcatedra_"+control, idcatedra)
	datos.append("anho_"+control, anho)
	datos.append("curso_"+control, curso)
	control=control+1
	}
	});
	if(control=="0"){
	ver_vetana_informativa("FALTO SELECCIONAR UNA CATEDRA")
	return false;
	}	
	datos.append("useru", userid)
	datos.append("passu", passuser)
	datos.append("navegador", navegador)
	datos.append("funt", "enviar_reclamos_academicos_ampliacion")
	datos.append("idcarrera", idcarrera)
	datos.append("observacion", observacion)
	datos.append("totalregistro", control)
	var url_= "../es/php/enviar_reclamos.php";
    ajax_insert_update_delete_(datos,url_,"enviar_solicitudes_academicos_recuperatorio")		
	}
	if(fn=="return"){
	if(datos_return==true){
	ver_vetana_informativa("SOLICITUD ENVIADOS CORRECTAMENTE")
	edit_value_("inpObservacionSolicitudesAcademicas","")
	display_visible_("divopcionsolicitudacademica1")
	display_none_("divopcionsolicitudacademica2")
	buscar_catedras_solicitudes_recuperacion("peticion","")
	}
	}
}


function enviar_solicitudes_academicos(fn,datos_return) {
	if(fn=="peticion"){	
	var tiporeclamo=tiposolicitudacademica
	var idcarrera=""
	$("input[name=inptCarrerasSolicitudesAcademicas]").each(function(i, inpt){
	if(inpt.className=="btncarrerasselect1"){
	idcarrera=inpt.id
	}
	});
	var observacion=value_("inpObservacionSolicitudesAcademicas")
	if(tiporeclamo==""){
	ver_vetana_informativa("FALTO INGRESAR EL TIPO DE RECLAMO")
	return
	}
	if(idcarrera==""){
	ver_vetana_informativa("FALTO SELECCIONAR LA CARRERA")
	return
	}
	var datos = new FormData();
	obtener_datos_user();
	var control=0;
	$("input[name=check_catedras_solicitud_calificacion]").each(function(i, elementohtml){
	if(elementohtml.checked==true){
	var idcatedra = $(elementohtml).attr("id")
	var anho = $(elementohtml).attr("nickname")
	var curso = $(elementohtml).attr("give-name")
	datos.append("idcatedra_"+control, idcatedra)
	datos.append("anho_"+control, anho)
	datos.append("curso_"+control, curso)
	control=control+1
	}
	});
	if(control=="0"){
	ver_vetana_informativa("FALTO SELECCIONAR UNA CATEDRA")
	return false;
	}	
	datos.append("useru", userid)
	datos.append("passu", passuser)
	datos.append("navegador", navegador)
	datos.append("funt", "enviar_reclamos_academicos")
	datos.append("tiporeclamo", tiporeclamo)
	datos.append("idcarrera", idcarrera)
	datos.append("observacion", observacion)
	datos.append("totalregistro", control)
	var url_= "../es/php/enviar_reclamos.php";
    ajax_insert_update_delete_(datos,url_,"enviar_solicitudes_academicos")	
	
	}
	if(fn=="return"){
	if(datos_return==true){
	ver_vetana_informativa("SOLICITUD ENVIADOS CORRECTAMENTE")
	edit_value_("inpObservacionSolicitudesAcademicas","")
	display_visible_("divopcionsolicitudacademica1")
	display_none_("divopcionsolicitudacademica2")
	buscar_listado_catedras_solicitudes_academicas("peticion","")
	}
	}
}





/*
BUSCAR HISTORIAL DE PAGO
*/
function seleccionar_oferta_academica_historial_pago(inptselect){
	$("input[name=inptCarrerasHistorialPagos]").each(function(i, inpt){
	inpt.className="btncarrerasselect2";
	});
	inptselect.className="btncarrerasselect1";
	buscar_historial_de_pagos("peticion","")
}
function ver_cerrar_historial_de_pagos(d){
	if(d=="1"){
	display_visible_("divHistorialPagos")
	buscar_historial_de_pagos("peticion","")
	}else{
	display_none_("divHistorialPagos")
	}
}
function seleccionar_tipo_historial_pago(d){
	add_classname_("btnOpcionesHistorialArancel1","btnhistorialpago1")
	add_classname_("btnOpcionesHistorialArancel2","btnhistorialpago1")
	add_classname_("btnOpcionesHistorialArancel3","btnhistorialpago1")
	add_classname_("btnOpcionesHistorialArancel4","btnhistorialpago1")
	if(d=="1"){
	add_classname_("btnOpcionesHistorialArancel1","btnhistorialpago2")
	}
	if(d=="2"){
	add_classname_("btnOpcionesHistorialArancel2","btnhistorialpago2")
	}
	if(d=="3"){
	add_classname_("btnOpcionesHistorialArancel3","btnhistorialpago2")
	}
	if(d=="4"){
	add_classname_("btnOpcionesHistorialArancel4","btnhistorialpago2")
	}
	buscar_historial_de_pagos("peticion","")
}
function obtener_tipo_historial_pago(){
	var tipobuscador="";
	if(document.getElementById("btnOpcionesHistorialArancel1").className=="btnhistorialpago2"){
	tipobuscador="facturas_confirmadas";	
	}
	if(document.getElementById("btnOpcionesHistorialArancel2").className=="btnhistorialpago2"){
	tipobuscador="pendiente_de_confirmar_factura";
	}
	if(document.getElementById("btnOpcionesHistorialArancel3").className=="btnhistorialpago2"){
	tipobuscador="facturas_normalizadas";	
	}
	if(document.getElementById("btnOpcionesHistorialArancel4").className=="btnhistorialpago2"){
	tipobuscador="pendiente_a_confirmar_pagos";	
	}
	return tipobuscador;
}
function obtener_titulo_totales_historial_pago(t){
	if(document.getElementById("btnOpcionesHistorialArancel1").className=="btnhistorialpago2"){
	edit_innerhtml_("pMontosHistorialPagos", "Total Pagado: "+t+" Gs."	)
	}
	if(document.getElementById("btnOpcionesHistorialArancel2").className=="btnhistorialpago2"){
	edit_innerhtml_("pMontosHistorialPagos", "Total Pendiente: "+t+" Gs.")
	}
	if(document.getElementById("btnOpcionesHistorialArancel3").className=="btnhistorialpago2"){
	edit_innerhtml_("pMontosHistorialPagos", "Total Normalizado: "+t+" Gs.")
	}
	if(document.getElementById("btnOpcionesHistorialArancel4").className=="btnhistorialpago2"){
	edit_innerhtml_("pMontosHistorialPagos", "Total Pendiente: "+t+" Gs.")
	}
}
function buscar_historial_de_pagos(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	var accion = obtener_tipo_historial_pago();	
	var codcarrera=""
	$("input[name=inptCarrerasHistorialPagos]").each(function(i, inpt){
	if(inpt.className=="btncarrerasselect1"){
	codcarrera=inpt.id
	}
	});
	if(codcarrera==""){return false}
	edit_innerhtml_("divMiHistorialPagos", paginacargando)
	edit_innerhtml_("pRegistroHistorialPagos", "0")
	obtener_titulo_totales_historial_pago(0)
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"codcarrera": codcarrera,
	"funt": accion
	};
	var url_= "../es/php/consultar_aranceles_pagados.php";
    ajax_buscar_a(datos,url_,"buscar_historial_de_pagos")
	}
	if(fn=="return"){	
	edit_innerhtml_("divMiHistorialPagos", datos_return[2])
	edit_innerhtml_("pRegistroHistorialPagos", datos_return[4]) 
	obtener_titulo_totales_historial_pago(datos_return[5])
	}
}
/*
GENERAR PDF
*/
function generar_pdf_factura(d){
	var idcobranza=d.id
	 generar_pdf_factura_("peticion","",idcobranza)
}
function generar_pdf_factura_(fn,datos_return,idcobranza) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	verCerrarEfectoCargando("1")
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"idcobranzas": idcobranza,
	"funt": "obtener_factura_pdf"
	};
	var url_= "../es/php/consultar_aranceles_pagados.php";
    ajax_buscar_a(datos,url_,"generar_pdf_factura_")
	}
	if(fn=="return"){
	verCerrarEfectoCargando("2")
	var kude=datos_return["kude"]
	var nrofactura=datos_return["nrofactura"]
	downloadBase64FileFacturaElectronica("data:application/pdf;base64,"+kude, nrofactura+".pdf")
	}
}
function downloadBase64FileFacturaElectronica(base64Data, fileName) {
  const link = document.createElement('a');
  link.href = base64Data;
  link.download = fileName;
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
}

/*
SOLICITUDES DE EXAMENES
*/

function ver_cerrar_solicitudes_examenes(d){
	if(d=="1"){
	display_visible_("divSolicitudesExamen")
	buscar_catedras_solicitudes_examenes("peticion","")	
	}else{
	display_none_("divSolicitudesExamen")
	}
}
function seleccionar_solicitudes_examenes(d){
	document.getElementById("btnOpcionesSolicitudesExamenes1").className="btnhistorialpago1";
	document.getElementById("btnOpcionesSolicitudesExamenes2").className="btnhistorialpago1";
	document.getElementById("divopcionesolicitudesexamenes1").style.display="none";
	document.getElementById("divopcionesolicitudesexamenes2").style.display="none";
	if(d=="1"){
	document.getElementById("btnOpcionesSolicitudesExamenes1").className="btnhistorialpago2";
	document.getElementById("divopcionesolicitudesexamenes1").style.display="";	
	buscar_catedras_solicitudes_examenes("peticion","")
	}
	if(d=="2"){
	document.getElementById("divopcionesolicitudesexamenes2").style.display="";
	document.getElementById("btnOpcionesSolicitudesExamenes2").className="btnhistorialpago2";
	buscar_catedras_solicitudes_examenes_enviadas("peticion","")
	}
}
function buscar_catedras_solicitud_(){
	if(document.getElementById("btnOpcionesSolicitudesExamenes1").className=="btnhistorialpago2"){
	buscar_catedras_solicitudes_examenes("peticion","")
	}else{
	buscar_catedras_solicitudes_examenes_enviadas("peticion","")	
	}
}

function buscar_catedras_solicitudes_examenes_enviadas(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	var codcarrera=""
	$("input[name=inptCarrerasSolicitudesAcademicas]").each(function(i, inpt){
	if(inpt.className=="btncarrerasselect1"){
	codcarrera=inpt.id
	}
	});
	if(codcarrera==""){return}
	edit_innerhtml_("divCatedrasSolicitudesExamenesEnviadas", paginacargando)
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"idcarrera": codcarrera,
	"funt": "buscar_datos_catedra_solicitud_examen_enviadas"
	};
	var url_= "../es/php/consultar_catedras.php";
    ajax_buscar_a(datos,url_,"buscar_catedras_solicitudes_examenes_enviadas")
	}
	if(fn=="return"){	
	edit_innerhtml_("divCatedrasSolicitudesExamenesEnviadas", datos_return[2])
	}
}

function buscar_catedras_solicitudes_examenes(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	var codcarrera=""
	$("input[name=inptCarrerasSolicitudesAcademicas]").each(function(i, inpt){
	if(inpt.className=="btncarrerasselect1"){
	codcarrera=inpt.id
	}
	});
	if(codcarrera==""){return}
	edit_innerhtml_("divCatedrasSolicitudesExamenes", paginacargando)
	edit_innerhtml_("pTotalSolicitudExamen", "A Pagar: 0 Gs.")
	edit_innerhtml_("pRegistroSeleccionadoSolicitudExamen", "0")
	add_classname_("btnenviarsolicitudexamenes", "btnSolicitudExamen1")
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"idcarrera": codcarrera,
	"funt": "buscar_datos_catedra_solicitud_examen"
	};
	var url_= "../es/php/consultar_catedras.php";
    ajax_buscar_a(datos,url_,"buscar_catedras_solicitudes_examenes")
	}
	if(fn=="return"){	
	edit_innerhtml_("divCatedrasSolicitudesExamenes", datos_return[2])
	}
}
function calcular_total_solicitud_examen(){
	var total=0;
	var control=0
	$("input[name=check_catedras_solicitud_examen]").each(function(i, inpt){
	if(inpt.checked==true){
	var m = $(inpt).attr("give-name")
	total=Number(total)	+ Number(m)
	control=control+1	
	}
	});
	document.getElementById("pTotalSolicitudExamen").innerHTML="A Pagar: "+separadordemilesnumero(total)+" Gs."
	edit_innerhtml_("pRegistroSeleccionadoSolicitudExamen", control)
	if(control==0){
	add_classname_("btnenviarsolicitudexamenes","btnSolicitudExamen1")
	}else{
	add_classname_("btnenviarsolicitudexamenes","btnSolicitudExamen2")
	}
}
function enviar_solicitud_de_examen(fn,datos_return,data_) {
	if(fn=="peticion"){	
	if(document.getElementById("btnenviarsolicitudexamenes").className=="btnSolicitudExamen1"){return}
	var datos = new FormData();
	obtener_datos_user();
	var control=0;
	$("input[name=check_catedras_solicitud_examen]").each(function(i, elementohtml){
	if(elementohtml.checked==true){
	var idlistado_catedras = $(elementohtml).attr("id")
	var idMatriculacion = $(elementohtml).attr("nickname")
	var tiposolicitud = $(elementohtml).attr("additional-name")
	var idarancel = $(elementohtml).attr("family-name")
	datos.append("idmtricula_"+control, idMatriculacion)
	datos.append("tiposolicitud_"+control, tiposolicitud)
	datos.append("idarancel_"+control, idarancel)
	datos.append("idcatedras_"+control, idlistado_catedras)
	control=control+1
	}
	});
	if(control=="0"){
	ver_vetana_informativa("FALTO SELECCIONAR UNA CATEDRA")
	return false;
	}	
	datos.append("useru", userid)
	datos.append("passu", passuser)
	datos.append("navegador", navegador)
	datos.append("funt", "enviar_solicitudes")
	datos.append("observacion", "")
	datos.append("totalregistro", control)
	var url_= "../es/php/enviar_solicitud_examen.php";
    ajax_insert_update_delete_(datos,url_,"enviar_solicitud_de_examen")	
	
	}
	if(fn=="return"){
	if(datos_return==true){
	ver_vetana_informativa("SOLICITUD ENVIADO CORRECTAMENTE")
	buscar_catedras_solicitudes_examenes("peticion","")	
	}
	}
}
/*
PAGO ONLINE
*/
function seleccionar_oferta_academica_cargar_pagos(inptselect){
	$("input[name=inptCarrerasPagoOnline]").each(function(i, inpt){
	inpt.className="btncarrerasselect2";
	});
	inptselect.className="btncarrerasselect1";
	buscar_aranceles_para_pagar("peticion","")
}
function ver_cerrar_pago_online(){
	document.getElementById("divPagoOnline").style.display="";
	buscar_aranceles_para_pagar("peticion","")
}
function obtener_tipo_arancel_pago_online(){
	var tipoarancel = ""
	if(document.getElementById("btnOpcionesArancelesPagoOnline1").className=="btnPagoOnline4"){
	tipoarancel = "Matricula"	
	}
	if(document.getElementById("btnOpcionesArancelesPagoOnline2").className=="btnPagoOnline4"){
	tipoarancel = "Cuota"	
	}
	if(document.getElementById("btnOpcionesArancelesPagoOnline3").className=="btnPagoOnline4"){
	tipoarancel = "Epa"	
	}
	if(document.getElementById("btnOpcionesArancelesPagoOnline4").className=="btnPagoOnline4"){
	tipoarancel = "Otros"	
	}
	return tipoarancel;
}

function seleccionar_tipo_arancel_pago_online(d){
	add_classname_("btnOpcionesArancelesPagoOnline1","btnPagoOnline3")
	add_classname_("btnOpcionesArancelesPagoOnline2","btnPagoOnline3")
	add_classname_("btnOpcionesArancelesPagoOnline3","btnPagoOnline3")
	add_classname_("btnOpcionesArancelesPagoOnline4","btnPagoOnline3")
	if(d=="1"){
	add_classname_("btnOpcionesArancelesPagoOnline1","btnPagoOnline4")
	}
	if(d=="2"){
	add_classname_("btnOpcionesArancelesPagoOnline2","btnPagoOnline4")
	}
	if(d=="3"){
	add_classname_("btnOpcionesArancelesPagoOnline3","btnPagoOnline4")
	}
	if(d=="4"){
	add_classname_("btnOpcionesArancelesPagoOnline4","btnPagoOnline4")
	}
	buscar_aranceles_para_pagar("peticion","")
}

function buscar_aranceles_para_pagar(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	var tipo_arancel = obtener_tipo_arancel_pago_online()
	var codcarrera=""
	$("input[name=inptCarrerasPagoOnline]").each(function(i, inpt){
	if(inpt.className=="btncarrerasselect1"){
	codcarrera=inpt.id
	}
	});
	if(codcarrera==""){return}
	edit_innerhtml_("divarancelespagosonline", paginacargando)
	edit_innerhtml_("pTotalSeleccionadoPagoOnline","A Pagar: 0 Gs.")
	edit_innerhtml_("pRegistroSeleccionadoPagoOnline","0")
	add_classname_("btnSiguientePagoOnline1","btnPagoOnline1")
	add_classname_("btnSiguientePagoOnline2","btnPagoOnline1")
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"codcarrera": codcarrera,
	"tipo_arancel": tipo_arancel,
	"funt": "buscar_aranceles_disponibles"
	};
	var url_= "../es/php/consultar_aranceles.php";
    ajax_buscar_a(datos,url_,"buscar_aranceles_para_pagar")
	}
	if(fn=="return"){	
	edit_innerhtml_("divarancelespagosonline", datos_return[2])
	}
}
function ver_ventana_confirmar_pago_online1(){
	if(id_arancel_pago_online==""){return}
	if(document.getElementById("btnSiguientePagoOnline1").className=="btnPagoOnline1"){return}
	display_visible_("divConfirmarPagoOnline") 
}

function ver_ventana_confirmar_pago_online2(){
	if(id_arancel_pago_online==""){return}
	if(document.getElementById("btnSiguientePagoOnline2").className=="btnPagoOnline1"){return}
	display_visible_("divConfirmarPagoOnline2") 
}

var id_arancel_pago_online="";
var id_solicitud_evaluacion="";
var id_listado_catedra_epa="";
var descripcion_pago_online="";
var control_saldo_pago_online="";
var descuento_asignado_pago_online="";
var tipo_descuento_pago_online="";
var control_descuento="";
var tipo_descuento_alumno="";
var idmatriculalistadoarancel="";

function control_check_seleccionar_arancel(datostr){
	$("input[name=checkseleccionararancel]").each(function(i, elementohtml){
	elementohtml.checked=false
	});	
	var id_= $(datostr).children('td[id="td_id_input"]').html()
	id_arancel_pago_online= $(datostr).children('td[id="td_id"]').html()
	var arancel= $(datostr).children('td[id="td_arancel"]').html()
	descripcion_pago_online= $(datostr).children('td[id="td_arancel"]').html()
	var saldo= $(datostr).children('td[id="td_saldo"]').html()
	control_saldo_pago_online= $(datostr).children('td[id="td_saldo"]').html()
	descuento_asignado_pago_online = $(datostr).children('td[id="td_descuento_asignado"]').html()
	tipo_descuento_pago_online = $(datostr).children('td[id="td_tipo_descuento"]').html()
	id_solicitud_evaluacion = $(datostr).children('td[id="td_id_solicitud"]').html()
	tipo_descuento_alumno = $(datostr).children('td[id="td_tipo_descuento_alumno"]').html()
	idmatriculalistadoarancel = $(datostr).children('td[id="td_id_matriculacion"]').html()
	id_listado_catedra_epa = ""
	var inptcheck=document.getElementById("inpt_check_selecc_arancel_"+id_)
	inptcheck.checked=true
	edit_innerhtml_("pRegistroSeleccionadoPagoOnline","1")
	edit_innerhtml_("pTotalSeleccionadoPagoOnline","A Pagar: "+saldo)
	add_classname_("btnSiguientePagoOnline1","btnPagoOnline2")
	//add_classname_("btnSiguientePagoOnline2","btnPagoOnline7")
	edit_value_("inptArancelPagoOnline",arancel)
	edit_value_("inptSaldoPagoOnline",saldo)
	edit_value_("inptArancelTranferenciaDirecta",arancel)
	edit_value_("inptSaldoTransferenciaDirecta",saldo)
	control_descuento= $(datostr).children('td[id="td_control_descuento"]').html()
	edit_value_("inptAPagarPagoOnline","0")
	edit_value_("inptMetodoPago","")

}
function control_check_seleccionar_arancel_epa(datostr){
	$("input[name=checkseleccionararancel]").each(function(i, elementohtml){
	elementohtml.checked=false
	});	
	var id_= $(datostr).children('td[id="td_id_input"]').html()
	id_arancel_pago_online= $(datostr).children('td[id="td_id"]').html()
	var arancel= $(datostr).children('td[id="td_arancel"]').html()
	descripcion_pago_online= $(datostr).children('td[id="td_arancel"]').html()
	var saldo= $(datostr).children('td[id="td_saldo"]').html()
	control_saldo_pago_online= $(datostr).children('td[id="td_saldo"]').html()
	descuento_asignado_pago_online = $(datostr).children('td[id="td_descuento_asignado"]').html()
	tipo_descuento_pago_online = $(datostr).children('td[id="td_tipo_descuento"]').html()
	id_solicitud_evaluacion = $(datostr).children('td[id="td_id_solicitud"]').html()
	tipo_descuento_alumno = $(datostr).children('td[id="td_tipo_descuento_alumno"]').html()
	id_listado_catedra_epa = $(datostr).children('td[id="td_id_listado_catedra"]').html()
	idmatriculalistadoarancel = $(datostr).children('td[id="td_id_matriculacion"]').html()
	var inptcheck=document.getElementById("inpt_check_selecc_arancel_epa_"+id_)
	inptcheck.checked=true
	edit_innerhtml_("pRegistroSeleccionadoPagoOnline","1")
	edit_innerhtml_("pTotalSeleccionadoPagoOnline","A Pagar: "+saldo)
	add_classname_("btnSiguientePagoOnline1","btnPagoOnline2")
	//add_classname_("btnSiguientePagoOnline2","btnPagoOnline7")
	edit_value_("inptArancelPagoOnline",arancel)
	edit_value_("inptSaldoPagoOnline",saldo)
	edit_value_("inptArancelTranferenciaDirecta",arancel)
	edit_value_("inptSaldoTransferenciaDirecta",saldo)
	control_descuento= $(datostr).children('td[id="td_control_descuento"]').html()
	edit_value_("inptAPagarPagoOnline",saldo)
	edit_value_("inptMetodoPago","")
}
function calcular_descuentos_(){
	var costo=value_("inptAPagarPagoOnline")
	var descuentoaplicado=descuento_asignado_pago_online
	var desc=100-Number(descuentoaplicado)
	var totalsindescuento=costo
	var m=QuitarSeparadorMilValor(costo)
	var t=(m*100)/desc
	 descuentoaplicado=Math.round(Number(t)-Number(m))
	return descuentoaplicado
}
function controlar_importe_boton(){
	controlar_importe()
	control_boton_de_pago()
}
function control_boton_de_pago(){
	var idFormaPago=value_("inptMetodoPago")
	var apagar=value_("inptAPagarPagoOnline")
	apagar=QuitarSeparadorMilValor(apagar)
	if(id_arancel_pago_online!="" && idFormaPago!="" && Number(apagar)>0){
	add_classname_("btnGenerarBotonDePago","btnPagoOnline6")
	}else{
	add_classname_("btnGenerarBotonDePago","btnPagoOnline5")	
	}	
}
/*
GENERAR BOTON PAGO PAR
*/
function generarbotonpago_(){
	var importe=value_("inptAPagarPagoOnline")
	if(importe=="0"){
	ver_vetana_informativa("EL MONTO DEBE SER MAYOR A 0")
	return
	}
	if(importe==""){
	ver_vetana_informativa("EL MONTO NO PUEDE QUEDAR VACIO")
	return
	}
	var datacomision=generar_comision()
	var monto=datacomision["monto"];
	var total=datacomision["total"];
	var montocomision=datacomision["montocomision"];
	var porcentaje=datacomision["porcentaje"];
	var opcionSeleccionada=$("select[id=inptMetodoPago]").find('option:selected');
	var porcentajeComision = opcionSeleccionada.attr('id');
    var montoMinimo = opcionSeleccionada.attr('name');
    var titulo = opcionSeleccionada.text();
	var idFormaPago=value_("inptMetodoPago")
	if(idFormaPago==""){
	ver_vetana_informativa("FALTO SELECCIONAR EL METODO DE PAGO")
	return
	}
	if(total==""){
	ver_vetana_informativa("FALTO INGRESAR EL IMPORTE A PAGAR")
	return
	}
	if(total=="0"){
	ver_vetana_informativa("FALTO INGRESAR EL IMPORTE A PAGAR")
	return
	}
	if(controlar_importe()==false){
	return
	}
	if(id_arancel_pago_online==""){
	ver_vetana_informativa("FALTO SELECCIONAR EL ARANCEL")
	return
	}
	if(idmatriculalistadoarancel==""){
	ver_vetana_informativa("FALTO SELECCIONAR LA MATRICULACION")
	return
	}
	if(controlar_pago_minimo()==false){
	return false
	}
	edit_innerhtml_("bTipoPago",titulo);
	edit_innerhtml_("bRecargo",separadordemilesnumero(montocomision)+" Gs.");
	ver_cerrar_ventana_informativa_tipo_pago("1")
}

function generar_comision(){
	var monto=value_("inptAPagarPagoOnline")
	var metodopago=value_("inptMetodoPago")
	var opcionSeleccionada= $("select[id=inptMetodoPago]").find('option:selected');
	var porcentajecomision = opcionSeleccionada.attr('id');
    var montoMinimo = opcionSeleccionada.attr('name');
	var comisiongenerado=0;
	if(monto=="0"){
	return	
	}
	monto=QuitarSeparadorMilValor(monto)
	var total=monto
	if(total==""){
	return
	}
	comisiongenerado=(Number(total)*100) / (100-Number(porcentajecomision))
	comisiongenerado=Math.round(comisiongenerado)
	var montocomision=Number(comisiongenerado)-Number(total)
	var montocomision=Math.round(montocomision)
	var datos=new Array(); 
	datos["porcentaje"]=porcentajecomision
	datos["monto"]=monto
	datos["total"]=comisiongenerado
	datos["montocomision"]=montocomision
	return datos;
}
function controlar_importe(){
	var totalapagar=control_saldo_pago_online
	var importe=value_("inptAPagarPagoOnline")
	totalapagar=QuitarSeparadorMilValor(totalapagar)
	importe=QuitarSeparadorMilValor(importe)
	if(Number(importe)>Number(totalapagar)){
	ver_vetana_informativa("EL MONTO INGRESADO SUPERA EL TOTAL A PAGAR")
	edit_value_("inptAPagarPagoOnline",control_saldo_pago_online)
	return false
	}else{
	edit_value_("inptAPagarPagoOnline",separadordemilesnumero(importe))
	return true
	}
}
function controlar_pago_minimo(){
	var opcionSeleccionada=$("select[id=inptMetodoPago]").find('option:selected');
    var montoMinimo = opcionSeleccionada.attr('name');
	var impote=value_("inptAPagarPagoOnline")
	impote=QuitarSeparadorMilValor(impote)
	if(Number(impote)<Number(montoMinimo)){
	ver_vetana_informativa("EL PAGO MINIMO ES DE "+separadordemilesnumero(montoMinimo)+" Gs.")
	return false;
	}	
	return true
}
function GenerarBotonPagoPar(fn,datos_return,data_) {
	if(fn=="peticion"){	
	var importe=value_("inptAPagarPagoOnline")
	if(importe=="0"){
	ver_vetana_informativa("EL MONTO DEBE SER MAYOR A 0")
	return
	}
	if(importe==""){
	ver_vetana_informativa("EL MONTO NO PUEDE QUEDAR VACIO")
	return
	}
	var datacomision=generar_comision()
	var monto=datacomision["monto"];
	var total=datacomision["total"];
	var porcentaje=datacomision["porcentaje"];
	var opcionSeleccionada= $("select[id=inptMetodoPago]").find('option:selected');
    var metodopago = opcionSeleccionada.text();
	var idFormaPago=value_("inptMetodoPago");
	if(control_descuento=="ok"){
	var descuento_aplicado_pago_online=calcular_descuentos_();
	}else{
	var descuento_aplicado_pago_online="";	
	}
	if(idFormaPago==""){
	ver_vetana_informativa("FALTO SELECCIONAR EL METODO DE PAGO")
	return
	}
	if(total==""){
	ver_vetana_informativa("FALTO INGRESAR EL IMPORTE A PAGAR")
	return
	}
	if(total=="0"){
	ver_vetana_informativa("FALTO INGRESAR EL IMPORTE A PAGAR")
	return
	}
	if(controlar_importe()==false){
	return
	}
	if(id_arancel_pago_online==""){
	ver_vetana_informativa("FALTO SELECCIONAR EL ARANCEL")
	return
	}
	if(idmatriculalistadoarancel==""){
	ver_vetana_informativa("FALTO SELECCIONAR LA MATRICULACION")
	return
	}
	if(controlar_pago_minimo()==false){
	return false
	}
	ver_cerrar_ventana_informativa_tipo_pago("2")
	var datos = new FormData();
	obtener_datos_user();
	datos.append("useru", userid)
	datos.append("passu", passuser)
	datos.append("navegador", navegador)
	datos.append("idarancel", id_arancel_pago_online)
	datos.append("idsolicitudevaluacion", id_solicitud_evaluacion)
	datos.append("idlistadocatedra", id_listado_catedra_epa)
	datos.append("funt", "generar_cuenta_pago_par")
	datos.append("importe", importe)
	datos.append("descripcion", descripcion_pago_online)
	datos.append("idmatricula", idmatriculalistadoarancel)
	datos.append("metodopago", metodopago)
	datos.append("idFormaPago", idFormaPago)
	datos.append("descuento", descuento_aplicado_pago_online)
	datos.append("monto", monto)
	datos.append("total", total)
	datos.append("porcentaje", porcentaje)
	datos.append("tipodescuentoalumno", tipo_descuento_alumno)
	var url_= "../es/php/generar_cuenta_pago_par.php";
    ajax_insert_update_delete_(datos,url_,"GenerarBotonPagoPar")	
	}
	if(fn=="return"){
	if(datos_return==true){
	var idFormaPago=value_("inptMetodoPago");
	window.open("https://www.pagopar.com/pagos/"+data_["2"]+"?forma_pago=" + idFormaPago)
	buscar_aranceles_para_pagar("peticion","")
	}
	}
}

/*
EDITAR MIS DATOS
*/
function ver_ventana_editar_mis_datos(){
	display_visible_("divEditarMisDatos")
}
function opciones_ventana_mis_datos(d){
	add_classname_("btnOpcionesMisDatos1","btnMisDatos1")
	add_classname_("btnOpcionesMisDatos2","btnMisDatos1")
	add_classname_("btnOpcionesMisDatos3","btnMisDatos1")
	add_classname_("btnOpcionesMisDatos4","btnMisDatos1")
	display_none_("divOpcionesMisDatos1")
	display_none_("divOpcionesMisDatos2")
	display_none_("divOpcionesMisDatos3")
	display_none_("divOpcionesMisDatos4")
	edit_innerhtml_("PtituloEditarMisDatos","...")
	if(d=="1"){
	add_classname_("btnOpcionesMisDatos1","btnMisDatos2")	
	display_visible_("divOpcionesMisDatos1")
	edit_innerhtml_("PtituloEditarMisDatos","EDITAR USUARIO DE ACCESO")
	}
	if(d=="2"){
	add_classname_("btnOpcionesMisDatos2","btnMisDatos2")
	display_visible_("divOpcionesMisDatos2")	
	edit_innerhtml_("PtituloEditarMisDatos","EDITAR CONTRASEÑA DE ACCESO")
	}
	if(d=="3"){
	add_classname_("btnOpcionesMisDatos3","btnMisDatos2")
	display_visible_("divOpcionesMisDatos3")
	edit_innerhtml_("PtituloEditarMisDatos","EDITAR DATOS RUC / RAZON SOCIAL")
	}
	if(d=="4"){
	add_classname_("btnOpcionesMisDatos4","btnMisDatos2")
	display_visible_("divOpcionesMisDatos4")
	edit_innerhtml_("PtituloEditarMisDatos","EDITAR CORREO DE RECUPERACION")
	}
}
function editar_datos_de_accesos(fn,datos_return,data_) {
	if(fn=="peticion"){	
	var accesoedit=value_("inptEditAccesoUser")
	if(accesoedit==""){
	ver_vetana_informativa("FALTO INGRESAR EL USUARIO DE ACCESO")
	return
	}
	var datos = new FormData();
	obtener_datos_user();
	datos.append("useru", userid)
	datos.append("passu", passuser)
	datos.append("navegador", navegador)
	datos.append("funt", "modificar_acceso_user")
	datos.append("accesoedit", accesoedit)
	var url_= "../es/php/modificar_mis_datos.php";
    ajax_insert_update_delete_(datos,url_,"editar_datos_de_accesos")	
	
	}
	if(fn=="return"){
	if(datos_return==true){
	ver_vetana_informativa("DATOS MODIFICADOS CORRECTAMENTE")
	edit_value_("inptEditAccesoUser","")
	}
	}
}
function editar_pass_de_accesos(fn,datos_return,data_) {
	if(fn=="peticion"){	
	var passedit=value_("inptEditAccesoPass")
	if(passedit==""){
	ver_vetana_informativa("FALTO INGRESAR LA CONTRASEÑA ACCESO")
	return
	}
	var datos = new FormData();
	obtener_datos_user();
	datos.append("useru", userid)
	datos.append("passu", passuser)
	datos.append("navegador", navegador)
	datos.append("funt", "modificar_contrasenha")
	datos.append("passedit", passedit)
	var url_= "../es/php/modificar_mis_datos.php";
    ajax_insert_update_delete_(datos,url_,"editar_pass_de_accesos")	
	
	}
	if(fn=="return"){
	if(datos_return==true){
	ver_vetana_informativa("DATOS MODIFICADOS CORRECTAMENTE")
	edit_value_("inptEditAccesoPass","")
	}
	}
}
function editar_datos_para_factura(fn,datos_return,data_) {
	if(fn=="peticion"){	
	var tipocontribuyente=value_("inptEditTipoContribuyente")
	var ruc=value_("inptEditRUC")
	var razon_social=value_("inptEditRazonSocial")
	var direccion=value_("inptEditDirecion")
	var correo=value_("inptEditCorreo")
	if(tipocontribuyente==""){
	ver_vetana_informativa("FALTO SELECCIONAR EL TIPO CONTRIBUYENTE")
	return
	}
	if(ruc==""){
	ver_vetana_informativa("FALTO INGRESAR EL RUC")
	return
	}
	if(razon_social==""){
	ver_vetana_informativa("FALTO INGRESAR LA RAZON SOCIAL")
	return
	}
	if(direccion==""){
	ver_vetana_informativa("FALTO INGRESAR LA DIRECCION")
	return
	}
	if(correo==""){
	ver_vetana_informativa("FALTO INGRESAR EL CORREO")
	return
	}
	var datos = new FormData();
	obtener_datos_user();
	datos.append("useru", userid)
	datos.append("passu", passuser)
	datos.append("navegador", navegador)
	datos.append("funt", "modificar_datos_para_factura")
	datos.append("tipocontribuyente", tipocontribuyente)
	datos.append("ruc", ruc)
	datos.append("razon_social", razon_social)
	datos.append("direccion", direccion)
	datos.append("correo", correo)
	var url_= "../es/php/modificar_mis_datos.php";
    ajax_insert_update_delete_(datos,url_,"editar_datos_para_factura")	
	
	}
	if(fn=="return"){
	if(datos_return==true){
	ver_vetana_informativa("DATOS MODIFICADOS CORRECTAMENTE")
	}
	}
}
function editar_datos_para_recuperar_cuenta(fn,datos_return,data_) {
	if(fn=="peticion"){	
	var correo=value_("inptEditCorreoCuenta")
	if(correo==""){
	ver_vetana_informativa("FALTO INGRESAR EL CORREO")
	return
	}
	var datos = new FormData();
	obtener_datos_user();
	datos.append("useru", userid)
	datos.append("passu", passuser)
	datos.append("navegador", navegador)
	datos.append("funt", "modificar_correo_de_recuperacion")
	datos.append("correo", correo)
	var url_= "../es/php/modificar_mis_datos.php";
    ajax_insert_update_delete_(datos,url_,"editar_datos_para_recuperar_cuenta")	
	
	}
	if(fn=="return"){
	if(datos_return==true){
	ver_vetana_informativa("DATOS MODIFICADOS CORRECTAMENTE")
	}
	}
}
/*
MODIFICAR CREDENCIALES DE ACCESO
*/
function ver_cerrar_credenciales_acceso(d){
	if(d=="1"){
	display_visible_("divCredencialesDeAcceso")
	}else{
	display_none_("divCredencialesDeAcceso")
	}
}
function mostrarocultarcontrasenhaantigua(d){
	if(d.value=="Mostrar"){
	document.getElementById("inptPassAntiguo").type='text'
	d.value="Ocultar"
	}else{
	d.value="Mostrar"
	document.getElementById("inptPassAntiguo").type='Password'	
	}
}
function mostrarocultarcontrasenhanuevo(d){
	if(d.value=="Mostrar"){
	document.getElementById("inptPassNuevo").type='text'
	d.value="Ocultar"
	}else{
	d.value="Mostrar"
	document.getElementById("inptPassNuevo").type='Password'	
	}
}
function modificar_credenciales_de_acceso(fn,datos_return,data_) {
	if(fn=="peticion"){	
	var passviejo=value_("inptPassAntiguo")
	var passnuevo=value_("inptPassNuevo")
	if(passviejo==""){
	ver_vetana_informativa("FALTO INGRESAR LA CONTRASEÑA ANTIGUA")
	return
	}
	if(passnuevo==""){
	ver_vetana_informativa("FALTO INGRESAR LA NUEVA CONTRASEÑA")
	return
	}

	var datos = new FormData();
	obtener_datos_user();
	datos.append("useru", userid)
	datos.append("passu", passuser)
	datos.append("navegador", navegador)
	datos.append("funt", "modificar_contrasenha")
	datos.append("passviejo", passviejo)
	datos.append("passnuevo", passnuevo)
	var url_= "modificar_mis_datos.php";
    ajax_insert_update_delete_(datos,url_,"modificar_credenciales_de_acceso")	
	
	}
	if(fn=="return"){
	if(datos_return==true){
	ver_vetana_informativa("DATOS MODIFICADOS CORRECTAMENTE")
	edit_value_("inptPassAntiguo","")
	edit_value_("inptPassNuevo","")
	}
	}
}

/*
RECUPERACION DE CUENTA
*/
function ver_cerrar_recuperacon_de_cuenta(d){
	if(d=="1"){
		display_visible_("divRecuperacionDeCuenta")
	}else{
		display_none_("divRecuperacionDeCuenta")
	}
}
function siguiente_anterior_recuperacion(d){
	if(d=="1"){
	if(document.getElementById("inptCorreoRecuperacionCuenta").value==""){
	ver_vetana_informativa("FALTO INGRESAR EL CORREO DE VERIFICACION")
	return
	}
	display_visible_("divPaso1RecuperacionCuenta")
	display_none_("divPaso2RecuperacionCuenta")
	}
	if(d=="2"){
	verificar_correo("peticion","")
	}
}
function verificar_correo(fn,datos_return) {
	if(fn=="peticion"){	
	var correo=value_("inptCorreoRecuperacionCuenta")
	var datos = new FormData();
	obtener_datos_user();
	datos.append("useru", userid)
	datos.append("passu", passuser)
	datos.append("navegador", navegador)
	datos.append("funt", "enviar_correo")
	datos.append("correo", correo)
	var url_= "../es/php/verificar_correo.php";
    ajax_insert_update_delete_(datos,url_,"verificar_correo")	
	
	}
	if(fn=="return"){
	if(datos_return==true){
	display_none_("divPaso1RecuperacionCuenta")
	display_visible_("divPaso2RecuperacionCuenta")
	ver_vetana_informativa("SE HA ENVIADO UN CORREO DE VERIFICACION")
	}
	}
}
function modificar_correo_de_recuperacion(fn,datos_return,data_) {
	if(fn=="peticion"){	
	var correo=value_("inptCorreoRecuperacionCuenta")
	var codigo=value_("inptCodigoDeVerifacionRecuperacionCuenta")
	if(correo==""){
	ver_vetana_informativa("FALTO INGRESAR EL CORREO DE RECUPERACION")
	return
	}
	if(codigo==""){
	ver_vetana_informativa("FALTO INGRESAR EL CODIGO DE VERIFICACION")
	return
	}

	var datos = new FormData();
	obtener_datos_user();
	datos.append("useru", userid)
	datos.append("passu", passuser)
	datos.append("navegador", navegador)
	datos.append("funt", "modificar_correo")
	datos.append("correo", correo)
	datos.append("codigo", codigo)
	var url_= "../es/php/modificar_mis_datos.php";
    ajax_insert_update_delete_(datos,url_,"modificar_correo_de_recuperacion")	
	
	}
	if(fn=="return"){
	if(datos_return==true){
	ver_vetana_informativa("DATOS MODIFICADOS CORRECTAMENTE")
	edit_value_("inptCodigoDeVerifacionRecuperacionCuenta","")
	siguiente_anterior_recuperacion("1")
	}
	}
}

/*
BUSCAR RECORDAORIO
*/

function ver_opciones_recordatorio(d){
	
	add_classname_("btnRecordatorio1","btnRecordatorio1")
	add_classname_("btnRecordatorio2","btnRecordatorio1")
	add_classname_("btnRecordatorio3","btnRecordatorio1")
	add_classname_("btnRecordatorio4","btnRecordatorio1")
	add_classname_("btnRecordatorio5","btnRecordatorio1")
	display_none_("divRecordatorios1")
	display_none_("divRecordatorios2")
	display_none_("divRecordatorios3")
	display_none_("divRecordatorios4")
	display_none_("divRecordatorios5")
	if(d=="1"){
	add_classname_("btnRecordatorio1","btnRecordatorio2")
	display_visible_("divRecordatorios1")
	buscar_recordatorios_clases_hoy("peticion","")
	}
	if(d=="2"){
	add_classname_("btnRecordatorio2","btnRecordatorio2")
	display_visible_("divRecordatorios2")
	buscar_recordatorios_administrativos("peticion","")
	}
	if(d=="3"){
	add_classname_("btnRecordatorio3","btnRecordatorio2")
	display_visible_("divRecordatorios3")
	buscar_recordatorios_examenes_ordinarios("peticion","")
	}
	if(d=="4"){
	add_classname_("btnRecordatorio4","btnRecordatorio2")
	display_visible_("divRecordatorios4")
	buscar_recordatorios_ampliacion_plazo("peticion","")
	}
	if(d=="5"){
	add_classname_("btnRecordatorio5","btnRecordatorio2")
	display_visible_("divRecordatorios5")
	buscar_recordatorios_solicitud_sustitutivo_suficiencia("peticion","")
	}
	
}

function buscar_recordatorios_clases_hoy(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	edit_innerhtml_("divRecordatorios1", paginacargando)
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"funt": "clases_de_hoy"
	};
	var url_= "../es/php/buscar_recordatorios.php";
    ajax_buscar_a(datos,url_,"buscar_recordatorios_clases_hoy")
	}
	if(fn=="return"){	
	edit_innerhtml_("divRecordatorios1", datos_return[2])
	}
}
function buscar_recordatorios_administrativos(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	edit_innerhtml_("divRecordatorios2", paginacargando)
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"funt": "buscar_recordatorios_administrativos"
	};
	var url_= "../es/php/buscar_recordatorios.php";
    ajax_buscar_a(datos,url_,"buscar_recordatorios_administrativos")
	}
	if(fn=="return"){	
	edit_innerhtml_("divRecordatorios2", datos_return[2])
	}
}

function buscar_recordatorios_examenes_ordinarios(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
		edit_innerhtml_("divRecordatorios3", paginacargando)
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"funt": "recordatorios_examenes_ordinario"
	};
	var url_= "../es/php/buscar_recordatorios.php";
    ajax_buscar_a(datos,url_,"buscar_recordatorios_examenes_ordinarios")
	}
	if(fn=="return"){	
	edit_innerhtml_("divRecordatorios3", datos_return[2])
	}
}

function buscar_recordatorios_ampliacion_plazo(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	edit_innerhtml_("divRecordatorios4", paginacargando)
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"funt": "recordatorios_ampliacion_plazo"
	};
	var url_= "../es/php/buscar_recordatorios.php";
    ajax_buscar_a(datos,url_,"buscar_recordatorios_ampliacion_plazo")
	}
	if(fn=="return"){	
	edit_innerhtml_("divRecordatorios4", datos_return[2])
	}
}

function buscar_recordatorios_solicitud_sustitutivo_suficiencia(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
		edit_innerhtml_("divRecordatorios5", paginacargando)
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"funt": "recordatorios_solicitud_sustituvo_suficiencia"
	};
	var url_= "../es/php/buscar_recordatorios.php";
    ajax_buscar_a(datos,url_,"buscar_recordatorios_solicitud_sustitutivo_suficiencia")
	}
	if(fn=="return"){	
	edit_innerhtml_("divRecordatorios5", datos_return[2])
	}
}


/*ENVIAR SOLICITUD DE TITULO */

function obtener_control_criterios_solicitud_titulo(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	var codcarrera=""
	$("input[name=inptCarrerasSolicitudesAcademicas]").each(function(i, inpt){
	if(inpt.className=="btncarrerasselect1"){
	codcarrera=inpt.id
	}
	});
	if(codcarrera==""){return}	
	edit_innerhtml_("divlogitemsolicitudtitulo", paginacargando)
	display_none_("divbtnenviarsolicitudtitulo1")
	display_none_("p_mensaje_informativa_solicitud_titulo")
	display_none_("divbtnenviarsolicitudtitulo2")
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"carreras_cod": codcarrera,
	"funt": "obtener_control_criterios_solicitud_titulo"
	};
	var url_= "../es/php/enviar_solicitud_titulo.php";
    ajax_buscar_a(datos,url_,"obtener_control_criterios_solicitud_titulo")
	}
	if(fn=="return"){	
	edit_innerhtml_("divlogitemsolicitudtitulo", datos_return[2])
	display_visible_("p_mensaje_informativa_solicitud_titulo")
	if(datos_return[3]=="ok"){
	edit_innerhtml_("p_mensaje_informativa_solicitud_titulo", "El proceso de confirmación puede tardar hasta 72hs.")	
	display_visible_("divbtnenviarsolicitudtitulo1")
	}
	if(datos_return[3]=="off"){
	edit_innerhtml_("p_mensaje_informativa_solicitud_titulo", "No cumple con los requisitos para solicitar el título.")
	display_visible_("divbtnenviarsolicitudtitulo2")
	}
	if(datos_return[3]=="solicitudenviada"){
	edit_innerhtml_("p_mensaje_informativa_solicitud_titulo", "El proceso de confirmación puede tardar hasta 72hs.")	
	display_visible_("divbtnenviarsolicitudtitulo2")
	}
	}
}
function ver_ventana_log_item_solicitud_titulo(d){
	display_visible_("divConsultarLogSolicituTitulo")
	display_none_("divConsultaInfoLog1")
	display_none_("divConsultaInfoLog2")
	display_none_("divConsultaInfoLog3")
	display_none_("divConsultaInfoLog4")
	if(d=="1"){
	edit_innerhtml_("pTituloConsultarLogTitulos", "Deuda Actual")
	display_visible_("divConsultaInfoLog1")
	obtener_detalles_log_solicitud_titulo("peticion","","deudaactual")
	}
	if(d=="2"){
	edit_innerhtml_("pTituloConsultarLogTitulos", "Calificaciones Pendientes")
	display_visible_("divConsultaInfoLog2")
	obtener_detalles_log_solicitud_titulo("peticion","","calificacionespendientes")
	}
	if(d=="4"){
	edit_innerhtml_("pTituloConsultarLogTitulos", "Documentos Personales")
	display_visible_("divConsultaInfoLog3")
	obtener_detalles_log_solicitud_titulo("peticion","","datospersonales")
	}
	if(d=="3"){
	edit_innerhtml_("pTituloConsultarLogTitulos", "Defensa de Tesis")
	display_visible_("divConsultaInfoLog4")
	obtener_detalles_log_solicitud_titulo("peticion","","defensatesis")
	}
}
function obtener_detalles_log_solicitud_titulo(fn,datos_return,tipolog) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	var carreras_cod=""
	$("input[name=inptCarrerasSolicitudesAcademicas]").each(function(i, inpt){
	if(inpt.className=="btncarrerasselect1"){
	carreras_cod=inpt.id
	}
	});
	if(tipolog=="deudaactual"){
	edit_innerhtml_("divConsultaInfoLog1", paginacargando)
	}
	if(tipolog=="calificacionespendientes"){
	edit_innerhtml_("divConsultaInfoLog2", paginacargando)
	}
	if(tipolog=="datospersonales"){
	edit_innerhtml_("divConsultaInfoLog3", paginacargando)
	}
	if(tipolog=="defensatesis"){
	edit_innerhtml_("divConsultaInfoLog4", paginacargando)
	}
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"carreras_cod": carreras_cod,
	"tipo_log": tipolog,
	"funt": "obtener_datos_log_solicitud_titulo"
	};
	var url_= "../es/php/enviar_solicitud_titulo.php";
    ajax_buscar_a(datos,url_,"obtener_detalles_log_solicitud_titulo")
	}
	if(fn=="return"){	
	if(datos_return[3]=="deudaactual"){
	edit_innerhtml_("divConsultaInfoLog1", datos_return[2])
	}
	if(datos_return[3]=="calificacionespendientes"){
	edit_innerhtml_("divConsultaInfoLog2", datos_return[2])
	}
	if(datos_return[3]=="datospersonales"){
	edit_innerhtml_("divConsultaInfoLog3", datos_return[2])
	}
	if(datos_return[3]=="defensatesis"){
	edit_innerhtml_("divConsultaInfoLog4", datos_return[2])
	}
	}
}

function enviar_solicitudes_titulo(fn,datos_return) {
	if(fn=="peticion"){	
  
	var idcarrera=""
	$("input[name=inptCarrerasSolicitudesAcademicas]").each(function(i, inpt){
	if(inpt.className=="btncarrerasselect1"){
	idcarrera=inpt.id
	}
	});
	if(idcarrera==""){
	ver_vetana_informativa("FALTO SELECCIONAR LA CARRERA")
	return
	}
	var datos = new FormData();
	obtener_datos_user();
	datos.append("useru", userid)
	datos.append("passu", passuser)
	datos.append("navegador", navegador)
	datos.append("funt", "enviar_solicitudes")
	datos.append("idlistado_ofertas_academica_fk", idcarrera)
	var url_= "../es/php/enviar_solicitud_titulo.php";
    ajax_insert_update_delete_(datos,url_,"enviar_solicitudes_titulo")	
	}
	if(fn=="return"){
	if(datos_return==true){
	ver_vetana_informativa("SOLICITUD ENVIADOS CORRECTAMENTE")
	edit_value_("inptArancelSolicitudTitulo","")
	display_visible_("divopcionsolicitudacademica1")
	display_none_("divSolicitudesTitulos")
	}
	}
}


/*
APARIENCA
*/
function ver_ventana_editar_apariencia(d){
	if(d=="1"){
	display_visible_("divApariencia")
	}else{
	display_none_("divApariencia")	
	}
}
function opciones_ventana_apariencia(d){
	add_classname_("btnOpcionesApariencia1","btnMisDatos1")
	add_classname_("btnOpcionesApariencia2","btnMisDatos1")
	add_classname_("btnOpcionesApariencia3","btnMisDatos1")
	display_none_("divOpcionesApariencia1")
	display_none_("divOpcionesApariencia2")
	display_none_("divOpcionesApariencia3")
	edit_innerhtml_("PtituloEditarApariencia","...")
	if(d=="1"){
	add_classname_("btnOpcionesApariencia1","btnMisDatos2")	
	display_visible_("divOpcionesApariencia1")
	edit_innerhtml_("PtituloEditarApariencia","EDITAR IMAGEN DE FONDO")
	}
	if(d=="2"){
	add_classname_("btnOpcionesApariencia2","btnMisDatos2")
	display_visible_("divOpcionesApariencia2")
	edit_innerhtml_("PtituloEditarApariencia","EDITAR TEMA")
	}
	if(d=="3"){
	add_classname_("btnOpcionesApariencia3","btnMisDatos2")	
	display_visible_("divOpcionesApariencia3")
	edit_innerhtml_("PtituloEditarApariencia","CAMBIAR VERSION")
	}
}

function editar_apariencia_fondo(fn,datos_return,data_) {
	if(fn=="peticion"){	
	var url_fondo=value_("inptAparienciaFondoUser")
	if(url_fondo==""){
	ver_vetana_informativa("FALTO INGRESAR LA URL DE LA IMAGEN")
	return
	}
	var datos = new FormData();
	obtener_datos_user();
	datos.append("useru", userid)
	datos.append("passu", passuser)
	datos.append("navegador", navegador)
	datos.append("funt", "modificar_imagen_fondo")
	datos.append("url_fondo", url_fondo)
	var url_= "../es/php/modificar_mis_datos.php";
    ajax_insert_update_delete_(datos,url_,"editar_apariencia_fondo")	
	
	}
	if(fn=="return"){
	if(datos_return==true){
	ver_vetana_informativa("DATOS MODIFICADOS CORRECTAMENTE")
	cambiar_fondo_apariencia()
	}
	}
}

function cambiar_fondo_apariencia(){
	var url_fondo=value_("inptAparienciaFondoUser")
	if(url_fondo!=""){
	document.getElementById("imgFondoPlataforma").style.backgroundImage="url("+url_fondo+")"
	}
}

function editar_apariencia_tema(fn,datos_return,data_) {
	if(fn=="peticion"){	
	var tema=value_("inptAparienciaTemaUser")
	if(tema==""){
	ver_vetana_informativa("FALTO SELECCIONAR EL TEMA")
	return
	}
	var datos = new FormData();
	obtener_datos_user();
	datos.append("useru", userid)
	datos.append("passu", passuser)
	datos.append("navegador", navegador)
	datos.append("funt", "modificar_tema")
	datos.append("tema", tema)
	var url_= "../es/php/modificar_mis_datos.php";
    ajax_insert_update_delete_(datos,url_,"editar_apariencia_tema")	
	
	}
	if(fn=="return"){
	if(datos_return==true){
	ver_vetana_informativa("DATOS MODIFICADOS CORRECTAMENTE")
	cambiar_tema_apariencia()
	}
	}
}
function generarCodigoAlAzar(longitud) {
  const caracteres = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
  let codigo = '';
  for (let i = 0; i < longitud; i++) {
    const indice = Math.floor(Math.random() * caracteres.length);
    codigo += caracteres.charAt(indice);
  }
  return codigo;
}
function cambiar_tema_apariencia(){
	var tema=value_("inptAparienciaTemaUser")
	document.cookie = "tema=" + tema + ";max-age=86400;path=/";
	var c = generarCodigoAlAzar(5)
	if(tema=="black"){
	document.getElementById("css_link").href="../es/css/cuentablack.css?x="+c
	}else{
	document.getElementById("css_link").href="../es/css/cuentawhite.css?x="+c
	}
}

function editar_apariencia_version(fn,datos_return,data_) {
	if(fn=="peticion"){	
	var version=value_("inptAparienciaVersionUser")
	if(version==""){
	ver_vetana_informativa("FALTO SELECCIONAR EL TEMA")
	return
	}
	var datos = new FormData();
	obtener_datos_user();
	datos.append("useru", userid)
	datos.append("passu", passuser)
	datos.append("navegador", navegador)
	datos.append("funt", "modificar_version")
	datos.append("version", version)
	var url_= "../es/php/modificar_mis_datos.php";
    ajax_insert_update_delete_(datos,url_,"editar_apariencia_version")	
	
	}
	if(fn=="return"){
	if(datos_return==true){
	ver_vetana_informativa("DATOS MODIFICADOS CORRECTAMENTE")
	cambiar_version_apariencia()
	}
	}
}
function cambiar_version_apariencia(){
	var v=value_("inptAparienciaVersionUser")
	if(v=="1"){
	window.location="/alumnos/e/cuenta.html?p="+passuser+"&q="+userid;
	}
}


function editar_ventana_bienvenida(fn,datos_return,data_) {
	if(fn=="peticion"){	
	document.getElementById("divbienvenida").style.display="none";
	var datos = new FormData();
	obtener_datos_user();
	datos.append("useru", userid)
	datos.append("passu", passuser)
	datos.append("navegador", navegador)
	datos.append("funt", "modificar_ventana")
	var url_= "../es/php/modificar_mis_datos.php";
    ajax_insert_update_delete_(datos,url_,"editar_ventana_bienvenida")	
	
	}
	if(fn=="return"){
	if(datos_return==true){
	
	}
	}
}
/*
TRANSFERENCIA DIRECTA
*/
var metodopagotransferencia="";

function ver_ventana_transferencia_directa(d){
	return false;
	display_none_("divTransferenciaDirectaUeno")	
	display_none_("divTransferenciaDirectaContinental")
	display_none_("divTransferenciaDirectaItau")	
	if(controlar_importe_transferencias_bancarias()==false){return}	
	if(controlar_importe_transf_bancaria_minimo()==false){return}	
	display_visible_("divTransferenciaDirecta")	
	if(d=="1"){
	display_visible_("divTransferenciaDirectaUeno")	
	var t = value_("inptImporteTransferenciaDirecta")
	edit_innerhtml_("pTotalUeno",t + " Gs.")
	metodopagotransferencia="Ueno Bank"
	}
	if(d=="2"){
	display_visible_("divTransferenciaDirectaContinental")
	var t = value_("inptImporteTransferenciaDirecta")
	edit_innerhtml_("pTotalContinental",t + " Gs.")	
	metodopagotransferencia="Continental"
	}
	if(d=="3"){
	display_visible_("divTransferenciaDirectaItau")	
	var t = value_("inptImporteTransferenciaDirecta")
	edit_innerhtml_("pTotalItau",t + " Gs.")
	metodopagotransferencia="Itau"
	}
}

function controlar_importe_transf_bancaria_minimo(){
	var importe=value_("inptImporteTransferenciaDirecta")
	if(Number(importe)<=0 || importe==""){
	ver_vetana_informativa("EL MONTO INGRESADO DEBE SER MAYOR A 0")	
	return false	
	}
}
function controlar_importe_transferencias_bancarias(){
	var totalapagar=control_saldo_pago_online
	var importe=value_("inptImporteTransferenciaDirecta")
	totalapagar=QuitarSeparadorMilValor(totalapagar)
	importe=QuitarSeparadorMilValor(importe)
	if(Number(importe)>Number(totalapagar)){
	ver_vetana_informativa("EL MONTO INGRESADO SUPERA EL TOTAL A PAGAR")
	edit_value_("inptImporteTransferenciaDirecta",control_saldo_pago_online)
	return false
	}else{
	edit_value_("inptImporteTransferenciaDirecta",separadordemilesnumero(importe))
	return true
	}
}

function ver_subir_comprobante_transferencia_directa(d){
	if(d=="1"){
	display_visible_("divSubirComprobanteTransferenciaDirecta")
	}
}

/*
EXPLORAR ARCHIVOS 
*/
function ExplorarArchivosTransferenciaDirecta(d){	
	$("input[id=FileArchivoComprobante1]").click();
}
var archivocomprobante="";
var extcomprobante="";
function readFileComprobante1(input){
	var file=$("input[id="+input.id+"]")[0].files[0];
	var filename= file.name;
	var tamanho = file.size;
	if (tamanho > 5000000){
	ver_vetana_informativa("EL ARCHIVO NO PUEDE EXCEDER LOS 5Mb")
	return false
	}
	file_extension=filename.substring(filename.lastIndexOf('.')+1).toLowerCase();
	if ((file_extension=="png" || file_extension=="jpg" || file_extension=="jpeg")){
	}else{
	ver_vetana_informativa("EL ARCHIVO DEBE SER UNA IMAGEN")
	return false;
	}
	var reader = new FileReader();
	reader.onload = function(e){
	extcomprobante=file_extension;
	archivocomprobante=e.target.result;	
	add_style_("divArchivoComprobante",'background-image:url("'+archivocomprobante+'")')
	edit_value_("FileArchivoComprobante1","")
	}
	reader.readAsDataURL(input.files[0]);
}

function generar_transferencia_directa(fn,datos_return) {
	if(fn=="peticion"){	
	var descripcionpago=value_("inptArancelTranferenciaDirecta")
	var observacion=value_("inpObservacionSolicitudesAcademicas")
	var importe=value_("inptImporteTransferenciaDirecta")
	var arancel_name=value_("inptArancelTranferenciaDirecta")
	if(importe=="" || Number(importe)<0){
	ver_vetana_informativa("EL IMPORTE INGRESADO ES INCORRECTO")
	return
	}
	if(id_arancel_pago_online==""){
	ver_vetana_informativa("FALTO SELECCIONAR EL ARANCEL")
	return	
	}
	if(archivocomprobante==""){
	ver_vetana_informativa("FALTA SUBIR EL COMPROBANTE")
	return	
	}
	if(control_descuento=="ok"){
	var descuento_aplicado_pago_online=calcular_descuentos_transferencia_directa_();
	}else{
	var descuento_aplicado_pago_online="";	
	}
	var datos = new FormData();
	obtener_datos_user();
	datos.append("useru", userid)
	datos.append("passu", passuser)
	datos.append("navegador", navegador)
	datos.append("funt", "add_transferencia")
	datos.append("idarancel", id_arancel_pago_online)
	datos.append("idsolicitudevaluacion", id_solicitud_evaluacion)
	datos.append("idlistadocatedra", id_listado_catedra_epa)
	datos.append("descripcion", descripcion_pago_online)
	datos.append("idmatricula", idmatriculalistadoarancel)
	datos.append("metodopago", metodopagotransferencia)
	datos.append("descuento", descuento_aplicado_pago_online)
	datos.append("tipodescuentoalumno", tipo_descuento_alumno)	
	datos.append("importe", importe)	
	datos.append("ext", extcomprobante)	
	datos.append("archivo", archivocomprobante)	
	datos.append("observacion", observacion)	
	datos.append("descripcionpago", descripcionpago)	
	var url_= "../es/php/abm_transferencia_directa.php";
    ajax_insert_update_delete_(datos,url_,"generar_transferencia_directa")	
	
	}
	if(fn=="return"){
	if(datos_return==true){
	ver_vetana_informativa("EL PAGO SE CARGO CORRECTAMENTE")
	display_none_("divConfirmarPagoOnline2")
	display_none_("divTransferenciaDirecta")
	display_none_("divSubirComprobanteTransferenciaDirecta")
	limpiar_campos_transferencia_directa("")
	}
	}
}
function calcular_descuentos_transferencia_directa_(){
	var costo=value_("inptImporteTransferenciaDirecta")
	var descuentoaplicado=descuento_asignado_pago_online
	var desc=100-Number(descuentoaplicado)
	var totalsindescuento=costo
	var m=QuitarSeparadorMilValor(costo)
	var t=(m*100)/desc
	 descuentoaplicado=Math.round(Number(t)-Number(m))
	return descuentoaplicado
}
function limpiar_campos_transferencia_directa(){
	edit_value_("inpObservacionSolicitudesAcademicas","")
	add_style_("divArchivoComprobante",'background-image:url()')
	extcomprobante="";
	archivocomprobante="";	
	
}
function contactar_con_asistente(){
	var url="https://wa.me/+595982000020?text=Hola quisiera%20contactar%20con%20un%20asistente%20de%20la%20plataforma%20de%20mi%20cuenta."
	window.open(url)
}

/*
IR AL MOODLE
*/

function ir_al_moodle_name(d){
	var url_=$(d).attr("name")
	window.open(url_)
}


function ir_al_moodle(u){
	var url_ = u.id
	if(url_==""){return}
	window.open(url_)
}

/*
MIS CURSO MOODLE 
*/
function ver_mis_cursos_moodle(){
	display_visible_("divMisCursosMoodle")
	buscar_cursos_moodle("peticion","")
}
function seleccionar_oferta_academica_mis_curso_moodle(inptselect){
	$("input[name=inptCursoMoodleOfertaAcademica]").each(function(i, inpt){
	inpt.className="btncarrerasselect2";
	});
	inptselect.className="btncarrerasselect1";
	buscar_cursos_moodle("peticion","")
}
function buscar_cursos_moodle(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	var codcarrera=""
	$("input[name=inptCursoMoodleOfertaAcademica]").each(function(i, inpt){
	if(inpt.className=="btncarrerasselect1"){
	codcarrera=inpt.id
	}
	});
	if(codcarrera==""){return}
	edit_innerhtml_("divCatedrasCursosMoodle", paginacargando)
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"codcarrera": codcarrera,
	"funt": "buscar_catedras_curso_moodle"
	};
	var url_= "../es/php/consultar_catedras_moodle.php";
    ajax_buscar_a(datos,url_,"buscar_cursos_moodle")
	}
	if(fn=="return"){	
	edit_innerhtml_("divCatedrasCursosMoodle", datos_return[2])
	}
}