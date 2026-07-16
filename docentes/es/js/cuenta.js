var paginacargando = "<center><br><br><img src='../es/src/img/cargando.gif' style='width:30px' /></center>";
var paginaregistronoencontrado = "<table style='width:100%;height:100%'><tr><td><center><p class='pTituloOs_1' >DATOS NO ENCONTRADOS...</p></center></td></tr></table>";
window.onload=function()
{
	var result=obtener_tipo_de_navegador_m_e();
	if(result!=false){
		window.location="login.html";
	}
	else{}

	if (typeof history.pushState === "function") {
		history.pushState("jibberish", null, null);
		window.onpopstate = function () {
			history.pushState('newjibberish', null, null);
			evento_atras();
		};
	}  else {
		var ignoreHashChange = true;
		window.onhashchange = function () {
			if (!ignoreHashChange) {
				ignoreHashChange = true;
				window.location.hash = Math.random();
			}else {
				ignoreHashChange = false;   
			}
		};
	}	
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
		edit_innerhtml_('inptCarrerasSolicitudExamenes', carreras2)
		edit_innerhtml_('inptCarrerasHistorialPagos', carreras1)
		edit_innerhtml_('inptCarrerasBuscarHistorialCalendarioClase', carreras2)
		edit_innerhtml_('inptCarrerasBuscarHistorialMisCalificaciones', carreras2)
		edit_innerhtml_('inptCarrerasSolicitudesAcademicas', carreras2)
		edit_innerhtml_('inptCarrerasPagoOnline', carreras1)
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
		edit_innerhtml_('pNombreAlumno', nombre)
		if(datos_return["documento"]){
			edit_innerhtml_('pCedulaAlumno', "C.I. Nro: " + datos_return["documento"])
		}
		var carreraText = "";
		try {
			carreraText = $(carreras1).first().text();
		} catch(e) {}
		if(!carreraText){
			try {
				carreraText = $(carreras2).first().text();
			} catch(e) {}
		}
		if(carreraText){
			edit_innerhtml_('pCarreraAlumno', carreraText)
		}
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
EDITAR MIS DATOS
*/
function ver_ventana_editar_mis_datos(){
	display_visible_("divEditarMisDatos")
}
function opciones_ventana_mis_datos(d){
	add_classname_("btnOpcionesMisDatos1","btnMisDatos1")
	add_classname_("btnOpcionesMisDatos2","btnMisDatos1")
	// add_classname_("btnOpcionesMisDatos3","btnMisDatos1")
	add_classname_("btnOpcionesMisDatos4","btnMisDatos1")
	display_none_("divOpcionesMisDatos1")
	display_none_("divOpcionesMisDatos2")
	// display_none_("divOpcionesMisDatos3")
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
		// add_classname_("btnOpcionesMisDatos3","btnMisDatos2")
		// display_visible_("divOpcionesMisDatos3")
		// edit_innerhtml_("PtituloEditarMisDatos","EDITAR DATOS RUC / RAZON SOCIAL")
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
		datos.append("funt", "modificar_user")
		datos.append("user", accesoedit)
		var url_= "../es/php/modificar_mis_datos.php";
		ajax_insert_update_delete_(datos,url_,"editar_datos_de_accesos")	
	}
	if(fn=="return"){
		if(datos_return==true){
			passuser = data_["2"];
			userid = data_["3"];
			document.cookie = "user=" + userid + ";max-age=86400;path=/";
			document.cookie = "pass=" + passuser + ";max-age=86400;path=/";
			ver_vetana_informativa("DATOS MODIFICADOS CORRECTAMENTE")
		}
	}
}
function editar_pass_de_accesos(fn,datos_return,data_) {
	if(fn=="peticion"){	
		var pass=value_("inptEditAccesoPass")
		if(pass==""){
			ver_vetana_informativa("FALTO INGRESAR LA CONTRASEÑA DE ACCESO")
			return
		}
		var datos = new FormData();
		obtener_datos_user();
		datos.append("useru", userid)
		datos.append("passu", passuser)
		datos.append("navegador", navegador)
		datos.append("funt", "modificar_pass")
		datos.append("pass", pass)
		var url_= "../es/php/modificar_mis_datos.php";
		ajax_insert_update_delete_(datos,url_,"editar_pass_de_accesos")	
	}
	if(fn=="return"){
		if(datos_return==true){
			passuser = data_["2"];
			document.cookie = "user=" + userid + ";max-age=86400;path=/";
			document.cookie = "pass=" + passuser + ";max-age=86400;path=/";
			ver_vetana_informativa("DATOS MODIFICADOS CORRECTAMENTE")
		}
	}
}
function editar_datos_para_factura(fn,datos_return,data_) {
	if(fn=="peticion"){	
		var ruc=value_("inptEditRUC")
		var razonsocial=value_("inptEditRazonSocial")
		var direccion=value_("inptEditDirecion")
		var correo=value_("inptEditCorreo")
		var tipocontribuyente=value_("inptEditTipoContribuyente")
		if(tipocontribuyente!="0"){
			if(ruc==""){
				ver_vetana_informativa("FALTO INGRESAR EL R.U.C")
				return
			}
			if(razonsocial==""){
				ver_vetana_informativa("FALTO INGRESAR LA RAZON SOCIAL")
				return
			}
			if(direccion==""){
				ver_vetana_informativa("FALTO INGRESAR LA DIRECCIÓN")
				return
			}
			if(correo==""){
				ver_vetana_informativa("FALTO INGRESAR EL CORREO")
				return
			}
		}
		var datos = new FormData();
		obtener_datos_user();
		datos.append("useru", userid)
		datos.append("passu", passuser)
		datos.append("navegador", navegador)
		datos.append("funt", "modificar_datos_para_factura")
		datos.append("tipocontribuyente", tipocontribuyente)
		datos.append("ruc", ruc)
		datos.append("razonsocial", razonsocial)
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
			ver_vetana_informativa("FALTO INGRESAR EL CORREO ELECTRONICO")
			return
		}
		var datos = new FormData();
		obtener_datos_user();
		datos.append("useru", userid)
		datos.append("passu", passuser)
		datos.append("navegador", navegador)
		datos.append("funt", "modificar_datos_recuperacion")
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
	var isCopia = window.location.pathname.indexOf("cuentacopia.html") !== -1;
	if(v=="1" && !isCopia){
		window.location="cuentacopia.html?p="+passuser+"&q="+userid;
	} else if(v=="2" && isCopia){
		window.location="cuenta.html?p="+passuser+"&q="+userid;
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
		if(datos_return==true){}
	}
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
RECORDATORIOS Y NOTIFICACIONES
*/
function ver_opciones_recordatorio(d){
	add_classname_("btnRecordatorio1","btnRecordatorio1")
	add_classname_("btnRecordatorio2","btnRecordatorio1")
	add_classname_("btnRecordatorio3","btnRecordatorio1")
	add_classname_("btnRecordatorio4","btnRecordatorio1")
	add_classname_("btnRecordatorio5","btnRecordatorio1")
	display_none_("divRecordatorios1","none")
	display_none_("divRecordatorios2","none")
	display_none_("divRecordatorios3","none")
	display_none_("divRecordatorios4","none")
	display_none_("divRecordatorios5","none")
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