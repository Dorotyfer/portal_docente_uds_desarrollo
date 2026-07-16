/*
MIS CALIFICACIONES
*/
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
	var codcarrera=value_("inptCarrerasBuscarHistorialMisCalificaciones")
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
