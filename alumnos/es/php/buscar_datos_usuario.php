<?php



//cargar achivos importantes
require("conexion.php");
include("verificar_navegador.php");
include("insert_update_delete.php");
include("query_select.php");
include("finish.php");
include("control_de_variables.php");
function verificar()
{
	$user=$_POST['user'];
	$user = utf8_decode($user);
	preparar_variables($user);
	$pass=$_POST['pass'];
	$pass = str_replace("=","+",$pass);
	preparar_variables($pass);
	$navegador=$_POST['navegador'];
	$navegador = utf8_decode($navegador);
	preparar_variables($navegador);
	$resp=verificar_navegador($user,$navegador,$pass);
	if($resp=="ok"){
	buscardatos($user);
	}else{
	$message =array("1" =>"UI" );
	exit_($message);
	}
	

}


function buscardatos($user)
{
	$sql_select= "Select iddatos_alumnos, documento, upper(nombre) as nombre, upper(apellido) as apellido, ruc_ext, razo_ext, correoruc, direccionruc, tipocontribuyente
	from  datos_alumnos  where iddatos_alumnos='$user' ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result); 
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$nombre=ucfirst(utf8_encode($valor['nombre']));
	$apellido=utf8_encode($valor['apellido']);
	$documento=utf8_encode($valor['documento']);
	$iddatos_alumnos=utf8_encode($valor['iddatos_alumnos']);
	$ruc_ext=utf8_encode($valor['ruc_ext']);
	$razo_ext=utf8_encode($valor['razo_ext']);
	$correoruc=utf8_encode($valor['correoruc']);
	$direccionruc=utf8_encode($valor['direccionruc']);
	$tipocontribuyente=utf8_encode($valor['tipocontribuyente']);
	$sql_select="Select correo_recuperacion from credenciales_alumnos where iddatos_alumnos_fk='$user' limit 1";
	$correo_recuperacion=utf8_encode(obtener_ultima_id($sql_select,"correo_recuperacion"));
	$sql_select="Select url_fondo from apariencia_plataforma_alumno where iddatos_alumnos_fk='$user' limit 1";
	$url_fondo=obtener_ultima_id($sql_select,"url_fondo");
	$sql_select="Select tema from apariencia_plataforma_alumno where iddatos_alumnos_fk='$user' limit 1";
	$tema=obtener_ultima_id($sql_select,"tema");
	$sql_select="Select version from apariencia_plataforma_alumno where iddatos_alumnos_fk='$user' limit 1";
	$version=obtener_ultima_id($sql_select,"version");
	$sql_select="Select ventana_bienvenida from apariencia_plataforma_alumno where iddatos_alumnos_fk='$user' limit 1";
	$ventana_bienvenida=obtener_ultima_id($sql_select,"ventana_bienvenida");
	$datos=buscar_carrera_inscriptas($iddatos_alumnos);
	$listcarreras1=$datos["pagina1"];
	$listcarreras2=$datos["pagina2"];
	$inptCarrerasSolicitudesExamenes=$datos["inptCarrerasSolicitudesExamenes"];
	$inptCarrerasCalendario=$datos["inptCarrerasCalendario"];
	$inptCarrerasCalificaciones=$datos["inptCarrerasCalificaciones"];
	$inptCarrerasSolicitudesAcademicas=$datos["inptCarrerasSolicitudesAcademicas"];
	$inptCarrerasHistorialPagos=$datos["inptCarrerasHistorialPagos"];
	$inptCarrerasPagoOnline=$datos["inptCarrerasPagoOnline"];
	$inptCursoMoodleOfertaAcademica=$datos["inptCursoMoodleOfertaAcademica"];
	$nombre_persona=$nombre." ".$apellido;
	$message =array("1" =>"exito","2" => $nombre_persona, "documento"=>$documento,"nombre"=>$nombre,"apellido"=>$apellido,"carreras1"=>$listcarreras1,"carreras2"=>$listcarreras2,"inptCarrerasSolicitudesExamenes"=>$inptCarrerasSolicitudesExamenes,'inptCarrerasCalendario'=>$inptCarrerasCalendario,"inptCarrerasCalificaciones" => $inptCarrerasCalificaciones, "inptCarrerasSolicitudesAcademicas" => $inptCarrerasSolicitudesAcademicas, "inptCarrerasHistorialPagos" => $inptCarrerasHistorialPagos, "inptCarrerasPagoOnline" => $inptCarrerasPagoOnline, "inptCursoMoodleOfertaAcademica" => $inptCursoMoodleOfertaAcademica ,"correo"=>$correo_recuperacion, "ruc"=>$ruc_ext, "razon_social"=>$razo_ext, "correo_ruc"=>$correoruc, "direccion"=>$direccionruc, "tipocontribuyente"=>$tipocontribuyente, "url_fondo"=>$url_fondo, "tema"=>$tema, "version"=>$version, "ventana_bienvenida"=>$ventana_bienvenida);
	exit_($message);
	}
	}else{
	$message =array("1" =>"UI" );
	exit_($message);	      
	}

}

function buscar_carrera_inscriptas($iddatos_alumnos)
{
	$pagina1='';
	$pagina2='';
	$inptCarrerasHistorialPagos='';
	$inptCarrerasSolicitudesAcademicas='';
	$inptCarrerasSolicitudesExamenes='';
	$inptCursoMoodleOfertaAcademica='';
	$inptCarrerasCalificaciones='';
	$inptCarrerasCalendario='';
	$inptCarrerasPagoOnline='';
	$condicionidalumno="";
	if($iddatos_alumnos!=""){
	$condicionidalumno=" and  dta.iddatos_alumnos = '".$iddatos_alumnos."' ";
	}
	$sql_select= "Select lto.idlistado_ofertas_academica, lto.descripcion as ofertaacademicaname, mtr.idsucursalesfk
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=oftr.ofertas_academica_fk
	where mtr.estado='Activo' and mtr.estadoacademico in ('Matriculado','Pre-Inscripto')and mtr.origenmatriculacion in ('Recursante','Regular','Convalidado','Homologado') and lto.tipo in ('Posgrado','Grado') and lto.idlistado_ofertas_academica!='118' and lto.tipo!='ifd'  and lto.tipo in ('Grado','Posgrado')  ".$condicionidalumno." group by oftr.ofertas_academica_fk limit 50";
	
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	$classbtn="btncarrerasselect1";
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idlistado_ofertas_academica=$valor['idlistado_ofertas_academica'];
	$ofertaacademicaname=utf8_encode($valor['ofertaacademicaname']);
	$idsucursalesfk=utf8_encode($valor['idsucursalesfk']);
	$sql_select="Select id_sucursales_fk from restrincion_de_sucursales where id_sucursales_fk='$idsucursalesfk' limit 1";
	$ctrlcarreras=obtener_ultima_id($sql_select,"id_sucursales_fk");
	if($ctrlcarreras==""){
	$pagina1.="<option value='$idlistado_ofertas_academica'>$ofertaacademicaname</option>";
	$inptCarrerasPagoOnline.="<input name='inptCarrerasPagoOnline' onclick='seleccionar_oferta_academica_cargar_pagos(this)' class='$classbtn' type='button' Value='$ofertaacademicaname' id='$idlistado_ofertas_academica' />";
	}
	$pagina2.="<option value='$idlistado_ofertas_academica'>$ofertaacademicaname</option>";
	$inptCarrerasSolicitudesExamenes.="<input name='inptCarrerasSolicitudesExamenes' onclick='seleccionar_ofertas_academicas_solicitud_examenes(this)' class='$classbtn' type='button' Value='$ofertaacademicaname' id='$idlistado_ofertas_academica' />";
	$inptCarrerasCalendario.="<input name='inptCarrerasCalendario' onclick='seleccionar_ofertas_calendario_academico(this)' class='$classbtn' type='button' Value='$ofertaacademicaname' id='$idlistado_ofertas_academica' />";
	$inptCarrerasCalificaciones.="<input name='inptCarrerasCalificaciones' onclick='seleccionar_ofertas_calificaciones(this)' class='$classbtn' type='button' Value='$ofertaacademicaname' id='$idlistado_ofertas_academica' />";
	$inptCarrerasSolicitudesAcademicas.="<input name='inptCarrerasSolicitudesAcademicas' onclick='seleccionar_ofertas_solicitudes_academicas(this)' class='$classbtn' type='button' Value='$ofertaacademicaname' id='$idlistado_ofertas_academica' />";
	$inptCarrerasHistorialPagos.="<input name='inptCarrerasHistorialPagos' onclick='seleccionar_oferta_academica_historial_pago(this)' class='$classbtn' type='button' Value='$ofertaacademicaname' id='$idlistado_ofertas_academica' />";
	$inptCursoMoodleOfertaAcademica.="<input name='inptCursoMoodleOfertaAcademica' onclick='seleccionar_oferta_academica_mis_curso_moodle(this)' class='$classbtn' type='button' Value='$ofertaacademicaname' id='$idlistado_ofertas_academica' />";
	$classbtn="btncarrerasselect2";
	}
	}
	$datos["pagina1"]=$pagina1;
	$datos["pagina2"]=$pagina2;
	$datos["inptCursoMoodleOfertaAcademica"]=$inptCursoMoodleOfertaAcademica;
	$datos["inptCarrerasSolicitudesExamenes"]=$inptCarrerasSolicitudesExamenes;
	$datos["inptCarrerasCalendario"]=$inptCarrerasCalendario;
	$datos["inptCarrerasCalificaciones"]=$inptCarrerasCalificaciones;
	$datos["inptCarrerasSolicitudesAcademicas"]=$inptCarrerasSolicitudesAcademicas;
	$datos["inptCarrerasHistorialPagos"]=$inptCarrerasHistorialPagos;
	$datos["inptCarrerasPagoOnline"]=$inptCarrerasPagoOnline;
	return $datos;
}



verificar();
?>