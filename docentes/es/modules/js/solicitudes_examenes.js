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
	var codcarrera=value_("inptCarrerasSolicitudExamenes")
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
	var codcarrera=value_("inptCarrerasSolicitudExamenes")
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
