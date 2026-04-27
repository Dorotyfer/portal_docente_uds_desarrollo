
	window.onload=function()
	{
	var result=obtener_tipo_de_navegador_m_e();

	if(result==false){
	window.location="/alumnos/es/login.html"	
	}
	var tema=localStorage.getItem("tema");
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
	//evento_atras();
	//volver_atras_pagina()
	// Detect and redirect change here
	// Works in older FF and IE9
	// * it does mess with your hash symbol (anchor?) pound sign
	// delimiter on the end of the URL
	}else {
	ignoreHashChange = false;   
	}
	};
	}
	var	tema=buscar_este_cookie("tema")
	if(tema=="black"){
	document.getElementById("css_link").href="../ms/css/loginblack.css?x=1537"
	}else{
	document.getElementById("css_link").href="../ms/css/loginwhite.css?x=1537"
	}	
}

 //buscar cookies
	function buscar_este_cookie(name)
	{
	var nameEQ=name+"=";
	var ca= document.cookie.split(";");
	for(var i=0;i<ca.length;i++)
	{
	var c =ca[i];
	while(c.charAt(0)==' ')c=c.substring(1,c.length);
	if(c.indexOf(nameEQ)==0){
	return decodeURIComponent (c.substring(nameEQ.length,c.length));
	}
	}
	return null;
	}


function verificardatos(){
	var user=document.getElementById('inpt_user').value
	var pass=document.getElementById('inpt_pass').value
	if(user==""){
	ver_vetana_informativa("FALTO INGRESAR EL USUARIO","#")
	return false;
	}
	if(pass==""){
	ver_vetana_informativa("FALTO INGRESAR LA CONTRASEÑA","#")
	return false;
	}
	entrar_al_sistema(user,pass);
}
function entrar_al_sistema(datos1,datos2){
	ver_cerrar_ventana_cargando(1);
	var navegador=obtener_navegor_en_uso()
	var datos = new FormData();		
	datos.append("user" , datos1)
	datos.append("pass" , datos2)
	datos.append("navegador" , navegador)
	var OpAjax= $.ajax({
	data: datos,
	url: "../ms/php/login.php",
	type:"post",
	cache:false,
	contentType: false,
	processData: false,
	error: function(jqXHR, textstatus, errorThrowm){
	ver_vetana_informativa("ERROR DE CONECCIÓN","#")
	ver_cerrar_ventana_cargando(2);
	return false;
	},
	success: function(responseText)
	{
	var Respuesta=responseText;	
	var datos = $.parseJSON(Respuesta);
	if (datos["1"]=="UI"){
	ver_cerrar_ventana_cargando(2);
	ver_vetana_informativa("USUARIO O CONTRASEÑA INCORRECTA...","#")
	return false;
	}
	if (datos["1"]=="error"){
	ver_cerrar_ventana_cargando(2);
	ver_vetana_informativa("LO SENTIMOS A OCURRIDO UN ERROR","#")
	return false;
	}
	if (datos["1"]="exito")
	{
	var p=datos["2"];  
	var u=datos["3"]; 
	window.location="cuenta.html?p="+p+"&q="+u;
	document.getElementById('inpt_user').value=""
	document.getElementById('inpt_pass').value=""
	}else{
	ver_vetana_informativa("LO SENTIMOS HA OCURRIDO UN ERROR","#")
	}
	}
	});	
}

/*
RECUPERACION DE CUENTA
*/
function buscar_correo_(){
	var nrodocumento=document.getElementById("inptDocumentoRecuperacionCuenta").value
	if(nrodocumento==""){
	ver_vetana_informativa("FALTO INGRESAR EL NRO DE DOCUMENTO","#")
	return
	}
	ver_cerrar_ventana_cargando(1);
	var navegador=obtener_navegor_en_uso()
	var datos = new FormData();		
	datos.append("nrodocumento" , nrodocumento)
	datos.append("funt" , "consultar_correo")
	var OpAjax= $.ajax({
	data: datos,
	url: "../ms/php/recuperar_cuenta.php",
	type:"post",
	cache:false,
	contentType: false,
	processData: false,
	error: function(jqXHR, textstatus, errorThrowm){
	ver_vetana_informativa("ERROR DE CONECCIÓN","#")
	ver_cerrar_ventana_cargando(2);
	return false;
	},
	success: function(responseText)
	{
	Respuesta=responseText;	
	ver_cerrar_ventana_cargando(2);
	if (Respuesta=="DATOS_NO_ENCONTRADO"){
	ver_vetana_informativa("DATOS NO ENCONTRADO","#")
	ver_opciones_de_ventana_de_recuperacion("1")
	return false;
	}
	if (Respuesta!="ERROR")
	{
	var datos = $.parseJSON(Respuesta); 
	var correo=datos["correo"];  
	document.getElementById('inptCodigoDeVerifacionRecuperacionCuenta').value=correo
	ver_opciones_de_ventana_de_recuperacion("2")
	}else{
	ver_vetana_informativa("LO SENTIMOS HA OCURRIDO UN ERROR","#")
	}
	}
	});	
}

function enviar_correo(){
	var nrodocumento=document.getElementById("inptDocumentoRecuperacionCuenta").value
	if(nrodocumento==""){
	ver_vetana_informativa("FALTO INGRESAR EL NRO DE DOCUMENTO","#")
	return
	}
	var correo=document.getElementById("inptCodigoDeVerifacionRecuperacionCuenta").value
	if(correo==""){
	ver_vetana_informativa("FALTO EL CORREO DE RECUPERACION","#")
	return
	}
	ver_cerrar_ventana_cargando(1);
	var navegador=obtener_navegor_en_uso()
	var datos = new FormData();		
	datos.append("nrodocumento" , nrodocumento)
	datos.append("correo" , correo)
	datos.append("funt" , "recuperar_cuenta")
	var OpAjax= $.ajax({
	data: datos,
	url: "../ms/php/recuperar_cuenta.php",
	type:"post",
	cache:false,
	contentType: false,
	processData: false,
	error: function(jqXHR, textstatus, errorThrowm){
	ver_vetana_informativa("ERROR DE CONECCIÓN","#")
	ver_cerrar_ventana_cargando(2);
	return false;
	},
	success: function(responseText)
	{
	Respuesta=responseText;	
	ver_cerrar_ventana_cargando(2);
	if (Respuesta=="DATOS_NO_ENCONTRADO"){
	ver_vetana_informativa("DATOS NO ENCONTRADO","#")
	ver_opciones_de_ventana_de_recuperacion("1")
	return false;
	}
	if (Respuesta=="OK")
	{
	ver_vetana_informativa("SE HA ENVIADO LAS CREDENCIALES DE ACCESO AL CORREO ELECTRONICO","#")
	ver_cerrar_recuperar_cuenta("2")
	}else{
	ver_vetana_informativa("LO SENTIMOS HA OCURRIDO UN ERROR","#")
	}
	}
	});	
}
function ver_cerrar_recuperar_cuenta(d){
	if(d=="1"){
	document.getElementById("divRecuperacionDeCuenta").style.display=""	
	document.getElementById("inptDocumentoRecuperacionCuenta").value=""
	document.getElementById("inptCodigoDeVerifacionRecuperacionCuenta").value=""
	}else{
	document.getElementById("divRecuperacionDeCuenta").style.display="none"
	}
}
function ver_opciones_de_ventana_de_recuperacion(d){
	if(d=="1"){
	document.getElementById("divPaso1RecuperacionCuenta").style.display=""
	document.getElementById("divPaso2RecuperacionCuenta").style.display="none"
	}
	if(d=="2"){
	document.getElementById("divPaso1RecuperacionCuenta").style.display="none"
	document.getElementById("divPaso2RecuperacionCuenta").style.display=""	
	}
}

	/*Obtener navegador en uso*/
	function obtener_navegor_en_uso()
	{
	var navegador =navigator.userAgent;
	var na ;
	if((na=navegador.indexOf('MSIE'))!==-1)
	{
	navegador = "explorer";
	}else{
	if((na=navegador.indexOf('OPERA'))!==-1)
	{
	navegador = "opera";
	}else{
	if((na=navegador.indexOf('Chrome'))!==-1)
	{
	navegador = "chrome";
	}else{
	if((na=navegador.indexOf('Firefox'))!==-1)
	{
	navegador = "Firefox";
	}else{
	navegador ="otros";
	}
	}
	}
	}
	return navegador ;   
	}
	function ver_cerrar_ventana_cargando(d){
	if(d=="1"){
	document.getElementById('div_principal_info_carga').style.display=''
	}else{
	document.getElementById('div_principal_info_carga').style.display='none'
	}
}
	
function ver_vetana_informativa(titulo,id_c){
	document.getElementById('ptituloinformativo').innerHTML=titulo
	document.getElementById('capa_informativa').style.display=""   
	$("div[id=capa_informativa]").fadeIn(100);
}

function ocultarmensaje(){
	$("div[id=capa_informativa]").fadeOut(100);	
}
	 
function mostrarocultarcontrasenha(d){
	if(d.value=="Mostrar"){
	document.getElementById("inpt_pass").type='text'
	d.value="Ocultar"
	}else{
	d.value="Mostrar"
	document.getElementById("inpt_pass").type='Password'	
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
	
