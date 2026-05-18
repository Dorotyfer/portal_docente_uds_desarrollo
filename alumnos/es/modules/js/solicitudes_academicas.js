/*
SOLICITUDES ACADEMICAS
*/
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
	const selectd = document.getElementById("inptCarrerasSolicitudesAcademicas");
    const texto = selectd.options[selectd.selectedIndex].text;
    const resultado = texto;
	edit_value_("inptArancelSolicitudTitulo",resultado)
	obtener_control_criterios_solicitud_titulo("peticion","")
	}
	
	if(t=="5"){
	tiposolicitudacademica=t;
	edit_innerhtml_("pTituloSolicitudescertificado", "Solicitud de Certificado de Estudios")
	const selectd = document.getElementById("inptCarrerasSolicitudesAcademicas");
    const texto = selectd.options[selectd.selectedIndex].text;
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
	var idcarrera=value_("inptCarrerasSolicitudesAcademicas")
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"carreras_cod": idcarrera,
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
	var idcarrera=value_("inptCarrerasSolicitudesAcademicas")
	if(idcarrera==""){return}
	edit_innerhtml_("divRegistroListadoCatedrasSolicitudesAcademicas", paginacargando)
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"anho": "",
	"curso": "",
	"idcarrera": idcarrera,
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
	var idcarrera=value_("inptCarrerasSolicitudesAcademicas")
	if(idcarrera==""){return}
	edit_innerhtml_("divRegistroListadoCatedrasSolicitudesAcademicas", paginacargando)
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"anho": "",
	"curso": "",
	"idcarrera": idcarrera,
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
	var idcarrera=value_("inptCarrerasSolicitudesAcademicas")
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
	var idcarrera=value_("inptCarrerasSolicitudesAcademicas")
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
	var idcarrera=value_("inptCarrerasSolicitudesAcademicas")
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

/* ENVIAR SOLICITUD DE TITULO */
function obtener_control_criterios_solicitud_titulo(fn,datos_return) {
	//fn= funcion a solicitar (peticion,return)
	//datos_return= datos retornados
	if(fn=="peticion"){
	var carreras_cod=value_("inptCarrerasSolicitudesAcademicas")
	edit_innerhtml_("divlogitemsolicitudtitulo", paginacargando)
	display_none_("divbtnenviarsolicitudtitulo1")
	display_none_("p_mensaje_informativa_solicitud_titulo")
	display_none_("divbtnenviarsolicitudtitulo2")
	obtener_datos_user();
	var datos = {
	"useru": userid,
	"passu": passuser,
	"navegador": navegador,
	"carreras_cod": carreras_cod,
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
	var carreras_cod=value_("inptCarrerasSolicitudesAcademicas")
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
  
	var idcarrera=value_("inptCarrerasSolicitudesAcademicas")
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
