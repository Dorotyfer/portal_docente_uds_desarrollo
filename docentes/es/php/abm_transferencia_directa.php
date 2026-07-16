<?php
$operacion = $_POST['funt'];
$operacion = utf8_decode($operacion);


//cargar achivos importantes
require("conexion.php");
include("verificar_navegador.php");
include("insert_update_delete.php");
include("query_select.php");
include("finish.php");
include("quitarseparadormiles.php");
include("wsdescuentosasignados.php");
include("control_de_variables.php");
include("subir_foto_base64.php");
function verificar($operacion)
{
	
	$user=$_POST['useru'];
    $user = utf8_decode($user);
	preparar_variables($user);
	$pass=$_POST['passu'];	
	$pass = str_replace("=","+",$pass);
	preparar_variables($pass);
	$navegador=$_POST['navegador'];
	$navegador = utf8_decode($navegador);
	preparar_variables($navegador);
	$resp=verificar_navegador($user,$navegador,$pass);
	if($resp!="ok"){
	$informacion =array("1" => "UI");
	echo json_encode($informacion);	
	exit;
	}
	if($operacion=="add_transferencia")
	{
	$idarancel=$_POST['idarancel'];
	preparar_variables($idarancel);
	$descripcionpago=$_POST['descripcionpago'];
	preparar_variables($descripcionpago);
	$observacion=$_POST['observacion'];
	preparar_variables($observacion);
	$idsolicitudevaluacion=$_POST['idsolicitudevaluacion'];
	preparar_variables($idsolicitudevaluacion);
	$idlistadocatedra=$_POST['idlistadocatedra'];
	preparar_variables($idlistadocatedra);
	$descripcion=$_POST['descripcion'];
	preparar_variables($descripcion);
	$idmatricula=$_POST['idmatricula'];
	preparar_variables($idmatricula);
	$metodopago=$_POST['metodopago'];
	preparar_variables($metodopago);
	$descuento=$_POST['descuento'];
	$descuento=quitarseparadormiles($descuento);
	preparar_variables($descuento);
	$tipodescuentoalumno=$_POST['tipodescuentoalumno'];
	preparar_variables($tipodescuentoalumno);
	$importe=$_POST['importe'];
	$importe=quitarseparadormiles($importe);
	preparar_variables($importe);
	add_transferencia($idarancel,$idsolicitudevaluacion,$idlistadocatedra,$descripcion,$idmatricula,$metodopago,$descuento,$tipodescuentoalumno,$importe,$observacion,$descripcionpago);
	}
	
}

function add_transferencia($idarancel,$idsolicitudevaluacion,$idlistadocatedra,$descripcion,$idmatricula,$metodopago,$descuento,$tipodescuentoalumno,$importe,$observacion,$descripcionpago){
	
		
	$data_=obtener_datos_del_alumno($idmatricula);
		
	if($idarancel=="" || $descripcion=="" || $idmatricula=="" || $metodopago=="" || $importe=="" || $descripcionpago==""  ){
	$message =array("1" => "camposvacio");
	exit_($message);
	}
	
	control_estado_pre_inscripto($idmatricula);
	
	$datadescuento=obtener_datos_arancel_descuento($idmatricula,$idarancel,$importe,$importe,"2");
	if($datadescuento["iddescuento_asignado"]!=""){
	$iddescuentoasignado=$datadescuento["iddescuento_asignado"];	
	}else{
	$iddescuentoasignado="";	
	}	
		
	date_default_timezone_set('America/Asuncion');  
	$fecha_inser_edit = date('Y-m-d H:i:sa', time()); 
	$fecha = date('Y-m-d', time()); 
	$sql_insert_update="Insert into historial_pago_transferencia_directa (fecha, estado, monto, detalles, cod_fk_1, idmatriculacion_fk, idaranceles_fk,  estado_proceso, idfacturafk , idsolicitudevaluacion , iddescuentofk ,tipodescuento, metodopago,observacion,descripcionpago,descuento,idlistadocatedraepa)
	values('$fecha', 'Activo', '$importe', '$descripcion', '', '$idmatricula', '$idarancel', 'Pendiente', '', '$idsolicitudevaluacion', '$iddescuentoasignado', '$tipodescuentoalumno', '$metodopago','$observacion','$descripcionpago','$descuento','$idlistadocatedra')";
	
	query_insert_update_delete("",$sql_insert_update,"Null");
	
	$sql_select="Select idhistorial_transferencia_directa from historial_pago_transferencia_directa order by idhistorial_transferencia_directa desc limit 1";
	$idhistorial_transferencia_directa=obtener_ultima_id($sql_select,"idhistorial_transferencia_directa");
	
	CargarArchivo($idhistorial_transferencia_directa);
	
	$message =array("1" => "exito");
	exit_($message);
}


function CargarArchivo($IdRegistro){
	
	$ext=$_POST["ext"];
	$ext = utf8_decode($ext);
	if($ext!=""){
	$archivo=substr($_POST["archivo"], strpos($_POST["archivo"], ",") + 1);		
	$archivo = base64_decode($archivo);	 
	$donde= $_SERVER['DOCUMENT_ROOT'] . "/sistema-uds-virtual/comprobantes_alumnos/";
	$ruta=$donde.$IdRegistro.".".$ext;	
	$fp = fopen($ruta, "wb");
	fwrite($fp, $archivo);
	fclose($fp);
	$ruta="/sistema-uds-virtual/comprobantes_alumnos/".$IdRegistro.".".$ext;
	$sql_insert_update="Update historial_pago_transferencia_directa set url_comprobante_1='$ruta' where idhistorial_transferencia_directa='$IdRegistro'";
	query_insert_update_delete("",$sql_insert_update,"Null");	
	}
}


function control_estado_pre_inscripto($idmatriculacion){
	date_default_timezone_set('America/Asuncion');  
	$fecha_inser_edit = date('Y-m-d H:i:sa', time()); 
	$query_= "Select  mtr.idmatriculacion
	from matriculacion mtr 
	where mtr.estado='Activo' and mtr.estadoacademico='Pre-Inscripto'  and  mtr.idmatriculacion='".$idmatriculacion."' ";
	$control=query_select_atributo_return_($query_,"idmatriculacion");
	if($control!=""){
	$sql_insert_update="Update matriculacion set fechainser='".$fecha_inser_edit."' where  idmatriculacion='".$idmatriculacion."'";
	query_insert_update_delete("",$sql_insert_update,"Null");
	}
}


function obtener_datos_del_alumno($idmatriculacion){
	$sql_select="Select dta.iddatos_alumnos, dta.documento, dta.nombre, dta.apellido, dta.telef, dta.correo, dta.direccion, dta.nacionalidad, dta.estado, dta.whatsapp , dta.ciudad ,dta.colegio_procedencia ,dta.genero ,dta.estado_civil ,dta.fecha_nacimiento ,dta.lugar_nacimiento, oftr.codigomoodle
	from matriculacion mtr inner join datos_alumnos dta on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	where mtr.estado='Activo' and mtr.idmatriculacion='$idmatriculacion' limit 1 ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= 1;
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$data_["iddatos_alumnos"]=$valor['iddatos_alumnos'];
	$data_["documento"]=utf8_encode($valor['documento']);
	$data_["nombre"]=utf8_encode($valor['nombre']);
	$data_["apellido"]=utf8_encode($valor['apellido']);
	$data_["nombre_apellido"]=$data_["nombre"]." ".$data_["apellido"];
	$data_["telef"]=utf8_encode($valor['telef']);
	$data_["correo"]=utf8_encode($valor['correo']);
	$data_["direccion"]=utf8_encode($valor['direccion']);
	$data_["nacionalidad"]=utf8_encode($valor['nacionalidad']);
	$data_["estado"]=utf8_encode($valor['estado']);
	$data_["whatsapp"]=utf8_encode($valor['whatsapp']);
	$data_["ciudad"]=utf8_encode($valor['ciudad']);
	$data_["colegio_procedencia"]=utf8_encode($valor['colegio_procedencia']);
	$data_["genero"]=utf8_encode($valor['genero']);
	$data_["estado_civil"]=utf8_encode($valor['estado_civil']);
	$data_["fecha_nacimiento"]=utf8_encode($valor['fecha_nacimiento']);
	$data_["fecha_nacimiento"]=utf8_encode($valor['fecha_nacimiento']);
	$data_["codigomoodle"]=utf8_encode($valor['codigomoodle']);
	}
	}
	return $data_;
}


verificar($operacion);
?>