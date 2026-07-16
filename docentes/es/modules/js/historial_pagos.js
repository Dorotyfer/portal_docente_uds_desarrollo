/*
BUSCAR HISTORIAL DE PAGO
*/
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
	var codcarrera=value_("inptCarrerasHistorialPagos")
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
