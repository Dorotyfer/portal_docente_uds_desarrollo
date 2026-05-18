/*
AJAX BUSCAR
*/
function ajax_buscar_a(datos,url_,peticion) {
	
	$.ajax({
	data: datos,
	url: url_,
	type: "post",
	xhr: function () {
	var xhr = new window.XMLHttpRequest();
	//Uload progress
	xhr.upload.addEventListener("progress" ,function (evt) {
	var kb=((evt.loaded*1)/1000).toFixed(1)
	if(kb=="0.0"){
	kb=0.1;
	}            
	}, false);
	//Download progress
	xhr.addEventListener("progress", function (evt) {
	var kb=((evt.loaded*1)/1000).toFixed(1)
	if(kb=="0.0"){
	kb=0.1;
	}
	}, false);
	return xhr;
    },	
	beforeSend: function () {
	},
	error: function (jqXHR, textstatus, errorThrowm) {
	manejadordeerroresjquery(jqXHR.status,textstatus,"abmventana")
   
   	var datos=["","","","",""];	
	window[peticion]("return",datos);
   
	},
	success: function (responseText) {
	var Respuesta = responseText;
	try {
	verCerrarEfectoCargando("2")
	var datos = $.parseJSON(Respuesta);
	Respuesta = datos["1"];
	Respuesta=respuestaJqueryAjax(Respuesta)
	if (Respuesta == true) {
	var datos_buscados = datos[2];		
	if(datos[3]=="0"){			
	ver_vetana_informativa("DATOS NO ENCONTRADOS")
	datos[2]=paginaregistronoencontrado;
	}	
   
   window[peticion]("return",datos);
   
	}
	
	} catch (error) {
	console.log(error)
	ver_vetana_informativa("LO SENTIMOS HA OCURRIDO UN ERROR ")
	}
	}
	});
}
function ajax_buscar_b(datos,url_,peticion) {
	
	var OpAjax = $.ajax({
	data: datos,
	url: url_,
	type: "post",
	cache: false,
	contentType: false,
	processData: false,
	xhr: function () {
	var xhr = new window.XMLHttpRequest();
	//Uload progress
	xhr.upload.addEventListener("progress" ,function (evt) {
	var kb=((evt.loaded*1)/1000).toFixed(1)
	if(kb=="0.0"){
	kb=0.1;
	}            
	}, false);
	//Download progress
	xhr.addEventListener("progress", function (evt) {
	var kb=((evt.loaded*1)/1000).toFixed(1)
	if(kb=="0.0"){
	kb=0.1;
	}
	}, false);
	return xhr;
    },	
	beforeSend: function () {
	},
	error: function (jqXHR, textstatus, errorThrowm) {
	manejadordeerroresjquery(jqXHR.status,textstatus,"abmventana")
	
	},
	success: function (responseText) {
	var Respuesta = responseText;
	try {
	verCerrarEfectoCargando("2")
	var datos = $.parseJSON(Respuesta);
	Respuesta = datos["1"];
	Respuesta=respuestaJqueryAjax(Respuesta)
	if (Respuesta == true) {
	var datos_buscados = datos[2];		
	if(datos[3]=="0"){			
	ver_vetana_informativa("DATOS NO ENCONTRADOS")
	datos[2]=paginaregistronoencontrado;
	}

	
	}
	
	} catch (error) {
	console.log(error)
	ver_vetana_informativa("LO SENTIMOS HA OCURRIDO UN ERROR ")
	}
	}
	});
}

/*
AJAX INSERT, UPDATE, DELETE
*/
function ajax_insert_update_delete_(datos,url_,peticion) {
	verCerrarEfectoCargando("1")
	var OpAjax = $.ajax({
	data: datos,
	url: url_,
	type: "post",
	cache: false,
	contentType: false,
	processData: false,
	xhr: function () {
	var xhr = new window.XMLHttpRequest();
	//Uload progress
	xhr.upload.addEventListener("progress" ,function (evt) {
	var porce= ~~((evt.loaded / evt.total) * 100); 
	if(porce>90){
	porce=Number(porce)-7				
	}
	document.getElementById("lbltitulomensaje_b").innerHTML="Cargando<br>("+porce+"%)";
	var kb=((evt.loaded*1)/1000).toFixed(1)
	if(kb=="0.0"){
	kb=0.1;
	}              
	}, false);
	//Download progress
	xhr.addEventListener("progress", function (evt) {
	var kb=((evt.loaded*1)/1000).toFixed(1)
	if(kb=="0.0"){
	kb=0.1;
	}
    }, false);
	return xhr;
    },
	error: function (jqXHR, textstatus, errorThrowm) {
	verCerrarEfectoCargando("")
	manejadordeerroresjquery(jqXHR.status,textstatus,"abmventana")
	
	window[peticion]("return",false,"");
	
	return false;
	},
	success: function (responseText) {
	verCerrarEfectoCargando("")
	Respuesta = responseText;
	
	try {
	
	verCerrarEfectoCargando("2")	
		
	var datos = $.parseJSON(Respuesta);
	Respuesta = datos["1"];
	Respuesta=respuestaJqueryAjax(Respuesta)
	
	
	window[peticion]("return",Respuesta,datos);

	
	}catch (error) {
	console.log(error)
	ver_vetana_informativa("LO SENTIMOS HA OCURRIDO UN ERROR ")
	}
	}
	});
}



//RESPUESTAS AJAX
function manejadordeerroresjquery(error,textStatus,funcion){
	if (error === 0) {

    ver_vetana_informativa('VERIFIQUE SU CONEXIÓN A INTERNET');

  } else if (error == 404) {

    ver_vetana_informativa('DIRECCIÓN URL INCORRECTO');

  } else if (error == 500) {

   ver_vetana_informativa('ERROR INTERNO DEL PHP');

  } else if (textStatus === 'parsererror') {

    ver_vetana_informativa('Requested JSON parse failed.');

  } else if (textStatus === 'timeout') {

  ver_vetana_informativa('ERROR, TIEMPO AGOTADO');
  
  } else if (textStatus === 'abort') {

    ver_vetana_informativa('ERROR, FUNCIÓN ABORTADO');

  } else {

    alert('Uncaught Error: ' + jqXHR.responseText);

  }
	
}
/*
GUARDAR ARCHIVOS LOG
*/
function GuardarArchivosLog(errorlog)
{
	var f = new Date();
	var dia = f.getDate()
	if (dia < 10) {
		dia = "0" + dia;
	}
	var mes = f.getMonth() + 1
	if (mes < 10) {
		mes = "0" + mes;
	}
	var hora = f.getHours() 
    var minuto = f.getMinutes() 
    var segundo = f.getSeconds() 
	var archivoname = f.getFullYear() + "_" + mes + "_" + dia+"_"+hora+"_"+minuto+"_"+segundo;
	var a = document.createElement("a");
    document.body.appendChild(a);
    a.style = "display: none";
    var blob = new File([errorlog], "log_"+archivoname+".txt");
    url = window.URL.createObjectURL(blob);
    a.href = url;
    a.download = blob.name;
    a.click();
    window.URL.revokeObjectURL(url);
    
}

/*
CONTROL DE RESPUESTAJQUERE
*/

function respuestaJqueryAjax(Respuesta){
	if (Respuesta == "UI") {
    ir_a_login()
	ver_vetana_informativa("USUARIO INCORRECTO VUELVA A INICIAR SESION...")
	return false;
	}
    if (Respuesta == "NI") {
	ver_vetana_informativa("NO TIENES PERMISO PARA CONTINUA")
	return false;
    }
	if (Respuesta == "CI") {
	ver_vetana_informativa("CONTRASEÑA O USUARIO INVÁLIDOS")
	return false;
    }
	if (Respuesta == "camposvacio") {
    ver_vetana_informativa("FALTO INGRESAR ALGUNOS CAMPOS...")
	return false;
    }
	if (Respuesta == "CAMPOSVACIOS") {
    ver_vetana_informativa("FALTO INGRESAR ALGUNOS CAMPOS...")
	return false;
    }
	if (Respuesta == "ERROR_PAGOPAR") {
    ver_vetana_informativa("OCURRIO UN ERROR AL PROCESAR EL PEDIDO")
	return false;
    }
	if (Respuesta == "USER_INCORRETO") {
    ver_vetana_informativa("EL USUARIO INGRESADO ES INCORRECTO")
	return false;
    }
	if (Respuesta == "PASS_INCORRETO") {
    ver_vetana_informativa("LA CONTRASEÑA ANTIGUA ES INCORRECTO")
	return false;
    }
	if (Respuesta == "CODIGO_INCORRETO") {
    ver_vetana_informativa("EL CODIGO DE VERIFICACION ES INCORRECTO")
	return false;
    }
	if (Respuesta == "MONTO_INCORR_") {
    ver_vetana_informativa("EL MONTO ES INCORRECTO, VUELVA A INTENTAR")
	return false;
    }
	if (Respuesta == "error") {
    ver_vetana_informativa("OCURRIO UN ERROR AL PROCESAR EL PEDIDO")
	return false;
    }
	if (Respuesta == "solcitud_enviada") {
    ver_vetana_informativa("YA SE HA ENVIADO UNA SOLICITUD DE VERIFICACION ANTERIORMENTE")
	return false;
    }
	if (Respuesta == "correccion_enviada") {
	ver_vetana_informativa("YA SE HA ENVIADO UNA SOLICITUD DE CORRECCION ANTERIORMENTE")
	return false;
    }
	if (Respuesta == "solicitud_enviada") {
	ver_vetana_informativa("YA SE HA ENVIADO UNA SOLICITUD DE AMPLIACION ANTERIORMENTE")
	return false;
    }
	if (Respuesta == "solicitud_titulo_duplicada") {
	ver_vetana_informativa("YA SE HA ENVIADO UNA SOLICITUD ANTERIORMENTE")
	return false;
    }
	return true;
	
}

/*
VER CERRAR MENU
*/
function ver_cerrar_formularios_(FrmPrincipal,DivEfecto,DivMenuIos){
	if(document.getElementById(FrmPrincipal).style.display==""){
        if(DivEfecto!=""){document.getElementById(DivEfecto).className="magictime spaceOutUp"}
		$("div[id="+FrmPrincipal+"]").fadeOut(500);
		document.getElementById(DivMenuIos).style.display="none"
	}else{		
		document.getElementById(FrmPrincipal).style.display=""
		document.getElementById(DivMenuIos).style.display=""
		if(DivEfecto!=""){document.getElementById(DivEfecto).className="magictime spaceInDown"}
	}
}

/*
CHECK ESTADOS
*/
function Check_estado_buscador_(check,elemento1,elemento2){
	if(check=="1"){
	document.getElementById(elemento1).checked=true
	document.getElementById(elemento2).checked=false	
	}else{
	document.getElementById(elemento1).checked=false
	document.getElementById(elemento2).checked=true
	}
}

/*
VER CERRAR MAS FILTROS
*/
function Ver_mas_filtros_(td1,td2,table,divpie,divFiltros,btnfiltros,tdtitulo){
	if(document.getElementById(td1).style.display=="none"){
	document.getElementById(btnfiltros).innerHTML="Quitar filtros"
	document.getElementById(tdtitulo).style.display=""
	document.getElementById(td2).style.display="none"
	document.getElementById(table).style.display=""	
	$("table[id="+td1+"]").fadeIn(300)
	$("p[id="+divFiltros+"]").fadeIn(300)
	}else{
	document.getElementById(btnfiltros).innerHTML="Más filtros"
	document.getElementById(td1).style.display="none"
	document.getElementById(td2).style.display=""
	document.getElementById(table).style.display="none"
	document.getElementById(tdtitulo).style.display="none"
	if(divpie!=""){document.getElementById(divpie).style.display="none"}
	document.getElementById(divFiltros).style.display="none"
	}
}

/*
VISTAS
*/
function Ver_Cerrar_Ventana_(ventana,fn){
	if(fn=="1"){
	document.getElementById(ventana).style.display=""
	}else{
	document.getElementById(ventana).style.display="none"
	}
	
}
/*
EXPORTAR A EXCEL
*/
var nombre_archivo_excel="";
function exportar_excel_(table,name_archivo_) {
	nombre_archivo_excel=name_archivo_
	$("#"+table).table2excel({
       // exclude CSS class
       exclude: ".noExl",
       name: "Excel Document Name"
       }); 
}
/*
OBTENER ID DE LIST
*/
function obtener_id_list(id_elemento){
	var codigo="";
	$("input[id="+id_elemento+"]").each(function (i, Elemento) {
	var $input = $(this),
	val = $input.val();
	list = $input.attr('list'),
	match = $('#'+list + ' option').filter(function() {
	return ($(this).val() === val);			 
	});
	if(match.length > 0) {
	codigo=$(match).attr("id")
	} else {
	// value is not in list
	}
	});
	return codigo;
}
/*
LIMPIAR CAMPOS
*/
function limpiar_campos_(elemeno_name){
	$("input[name="+elemeno_name+"]").each(function (i, Elemento) {
	Elemento.value=""
	});
}

/*
CARGAR FECHA
*/
function cargar_fecha_to_input_(elemento,type_){
	
	var f = new Date();
	var anho = f.getFullYear()
	var dia = f.getDate()
	if (dia < 10) {
	dia = "0" + dia;
	}
	var mes = f.getMonth() + 1
	if (mes < 10) {
	mes = "0" + mes;
	}
	var hora = f.getHours()
	if (hora < 10) {
	hora = "0" + hora;
	}
    var minuto = f.getMinutes()
	if (minuto < 10) {
	minuto = "0" + minuto;
	}
    var segundo = f.getSeconds()
	if (segundo < 10) {
	segundo = "0" + segundo;
	}
	if(type_=="date"){
	document.getElementById(elemento).value = f.getFullYear() + "-" + mes + "-" + dia;
	}
	
}

/*
CAMBIAR STATUS CHECK
*/
function edit_check_(id_,status_){
	try {
	document.getElementById(id_).checked=status_
	}catch (error) {
	ver_cerrar_log("1","Error en edit_check_("+error+" - '"+id_+"')")
	}
}

/*
CAMBIAR CAMPOS INPUT
*/
function edit_value_(id_,valor){
	try {
	document.getElementById(id_).value=valor
	}catch (error) {
	ver_cerrar_log("1","Error en edit_value_("+error+" - '"+id_+"')")
	}
}
/*
CAMBIAR CAMPOS P, Div, Table, Span
*/
function edit_innerhtml_(id_,valor){
	try {
	document.getElementById(id_).innerHTML=valor
	}catch (error) {
	ver_cerrar_log("1","Error en edit_innerhtml_("+error+" - '"+id_+"')")
	}
	
}
/*
AÑADIR ESTILOS
*/
function add_style_(id_,style_){
	document.getElementById(id_).style=style_
}
/*
CAMBIAR CLASS NAME
*/
function add_classname_(id_,clase){
	document.getElementById(id_).className=clase
}
/*
CAMBIAR CLASS NAME TABLE REGISTROS
*/
function add_classname_table_(table){
	$("tr[id=tbSelecRegistro]").each(function (i, td) {
	td.className = ''
	});
	table.className = 'tableRegistroSelec'
}
/*
OCULTAR ELEMENTO
*/
function display_none_(id_){
	try {
	document.getElementById(id_).style.display = "none"
	}catch (error) {
	ver_cerrar_log("1","Error en display_none_("+error+" - '"+id_+"') ")
	}
}
/*
ELEMENTO VISIBLE
*/
function display_visible_(id_){
	try {
	document.getElementById(id_).style.display = ""
	}catch (error) {
	ver_cerrar_log("1","Error en display_visible_("+error+" - '"+id_+"')")
	}
	
}
/*
CONTROL DE VARIABLES
*/
function isNullString_(valor,mensaje){
	if(valor==""){
	if(mensaje!=""){
	alertOs_(mensaje, "#")
	}
	return false	
	}else{
	return true
	}
}
function isNullStringVariables_(valor1,Valor2,mensaje){
	if(valor1=="" && Valor2==""){
	if(mensaje!=""){
	alertOs_(mensaje, "#")
	}
	return false	
	}else{
	return true
	}
}
/*
OBTENER VALOR INPUT
*/
function value_(id_){
	try {
	var valor = document.getElementById(id_).value
	return valor
	}catch (error) {
	ver_cerrar_log("1","Error en display_none_("+error+" - '"+id_+"') ")
	}
	
}
/*
OBTENER VALOR DIV, P, SPAM
*/
function innerhtml_(id_){
	try {
		var valor = document.getElementById(id_).innerHTML
	return valor
	}catch (error) {
	ver_cerrar_log("1","Error en display_none_("+error+" - '"+id_+"') ")
	}

}
/*
OBTENER VARLO CHECK 
*/
function check_(id_){
	var check=document.getElementById(id_).checked
	return check
}
/*
CONTROL ELEMENTO VISIBLE
*/
function isVisible_(id_){
	if(document.getElementById(id_).style.display==""){
	return true	
	}else{
	return false	
	}
}



/*
FORMAT FACTURA NRO
*/
function zeroFill( number, width ){
  width -= number.toString().length;
 
  
  if ( width > 0 )
  {
    return new Array( width + (/\./.test( number ) ? 2 : 1) ).join( '0' ) + number;
  }
  return number + ""; // siempre devuelve tipo cadena
}

/* FILTRO DE FECHA */
function seleccionar_rango_fecha_date_(d,elemento1,elemento2,btn){

	var f = new Date();
	var anho = f.getFullYear()
	var dia = f.getDate()
	if (dia < 10) {
	dia = "0" + dia;
	}
	var mes = f.getMonth() + 1
	if (mes < 10) {
	mes = "0" + mes;
	}
	if(d=="1"){
	document.getElementById(elemento1).value =  anho+"-" + mes + "-" +dia;
	document.getElementById(elemento2).value =  anho+"-" + mes + "-" +dia;
	}
	if(d=="2"){
	var dia_s = f.getDate()-7
	var mes_s = f.getMonth() + 1
	if(dia_s<=0){
	dia_s=1
	}
	if (dia_s < 10) {
	dia_s = "0" + dia_s;
	}
	if (mes_s < 10) {
	mes_s = "0" + mes_s;
	}
	document.getElementById(elemento1).value =  anho+"-" + mes_s + "-" +dia_s;
	document.getElementById(elemento2).value =  anho+"-" + mes + "-" +dia;
	}
	if(d=="3"){
	document.getElementById(elemento1).value =  anho+"-" + mes + "-01";
	document.getElementById(elemento2).value =  anho+"-" + mes + "-" +dia;
	}
	document.getElementById(btn).style.backgroundColor="#2196f3"
}
function limpiar_campos_filtro_fecha(elemento1,elemento2,btn){
	document.getElementById(elemento1).value=""
	document.getElementById(elemento2).value=""
	document.getElementById(btn).style.backgroundColor="#ccc"
}
/*
CONTROL DE ACCESO 
*/
function controlacceso(frm,accion){
	if(accesosuser[frm][accion] != "SI"){
	ver_vetana_informativa("NO TIENES PERMISO PARA ACCEDER")
	return false;
	}else{
	return true;
	}
}

/*OTROS*/
function QuitarSeparadorMil(inputs) {
	var i = inputs.value.toString();
	i = i.replace(/\./g, '')
	i = i.replace(',', '.')
	return i;
}
function QuitarSeparadorMilValor(inputs) {
	try {
	var i = inputs.toString();
	i = i.replace(/\./g, '')
	i = i.replace(',', '.')
	return i;
	} catch (error) {
	return "0";
	}
}
function QuitarSeparadorComaValor(inputs) {
	try {
	var i = inputs.toString();
	i = i.replace(',', '.')
	return i;
	} catch (error) {
	return "0";
	}
}
function separadordecomasnumero(inputs) {
	var i = inputs.toString();
	i = i.replace(/\./g, ',')
	return i;
}
function separadordemiles(input) {

	var num = input.value.replace(/\./g, '');
	if (!isNaN(num)) {
	input.value=new Intl.NumberFormat("de-DE").format(num);	
	} else {
	}

}
function separadordemilesnumero(input) {
    input=new Intl.NumberFormat("de-DE").format(input);	
	return input;
}
function dosDecimales(n) {
	let t=n.toString();
	let regex=/(\d*.\d{0,2})/;
	return t.match(regex)[0];
}
function stringGenerador(length) {
   var result           = '';
   var characters       = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
   var charactersLength = characters.length;
   for ( var i = 0; i < length; i++ ) {
      result += characters.charAt(Math.floor(Math.random() * charactersLength));
   }
   return result;
}
/*
INFO
*/
function ver_vetana_informativa(titulo,id_c){
	document.getElementById('ptituloinformativo').innerHTML=titulo
	$("div[id=capa_informativa]").fadeIn(500);	
	ocultarmensajetimer()
}

function ocultarmensaje(){
	$("div[id=capa_informativa]").fadeOut(500);	
}

function ocultarmensajetimer(){
	var x_=0;
	var count = setInterval(timer,1000); 
	function timer(){
	if(x_=="15"){
	if(document.getElementById("capa_informativa").style.display!="none"){
	$("div[id=capa_informativa]").fadeOut(500);	
	}
	clearTimeout(count)
	}
    x_=x_+1
	}
}

function verCerrarEfectoCargando(d) {
	document.getElementById("div_principal_info_carga").style.display = 'none'
	if (d == "1") {
	document.getElementById("div_principal_info_carga").style.display = ''
	}
}


function ver_cerrar_ventana_informativa_tipo_pago(d){
	if(d=="1"){
	document.getElementById("div_info_tipo_pago").style.display = ''	
	}else{
	document.getElementById("div_info_tipo_pago").style.display = 'none'	
	}
}

 function obtener_tipo_de_navegador_m_e(){
		var isMobile = {
mobilecheck : function() {
return (/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino|android|ipad|playbook|silk/i.test(navigator.userAgent||navigator.vendor||window.opera)||/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test((navigator.userAgent||navigator.vendor||window.opera).substr(0,4)))
}
}
return isMobile.mobilecheck();
	}

/*
LOG COMPLEMENTARY HELPER
*/
function ver_cerrar_log(fn, mensaje) {
	console.error("[GS LOG - " + fn + "]: " + mensaje);
}
	
