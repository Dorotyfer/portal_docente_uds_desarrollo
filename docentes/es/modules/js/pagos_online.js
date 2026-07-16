/*
PAGO ONLINE
*/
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
	var codcarrera= value_("inptCarrerasPagoOnline")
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
