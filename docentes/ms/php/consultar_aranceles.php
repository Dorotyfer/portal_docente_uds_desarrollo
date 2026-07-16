<?php
$operacion = $_POST['funt'];
$operacion = utf8_decode($operacion);


//cargar achivos importantes
require("conexion.php");
include("verificar_navegador.php");
include("insert_update_delete.php");
include("query_select.php");
include("finish.php");
include("wsdescuentosasignados.php");
include("control_de_variables.php");
function verificar($operacion){
	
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

	if($operacion=="buscar_aranceles_disponibles")
	{
	$tipo_arancel=$_POST['tipo_arancel'];
	$tipo_arancel = utf8_decode($tipo_arancel);
	preparar_variables($tipo_arancel);
	$codcarrera=$_POST['codcarrera'];
	$codcarrera = utf8_decode($codcarrera);
	preparar_variables($codcarrera);
	buscar_aranceles_disponibles($tipo_arancel,$codcarrera,$user);
	}


	if($operacion=="obtener_arancel_de_solicitud_titulo")
	{
	$carreras_cod=$_POST['carreras_cod'];
	$carreras_cod = utf8_decode($carreras_cod);
	preparar_variables($carreras_cod);
	obtener_arancel_de_solicitud_titulo($user,$carreras_cod);
	}



	if($operacion=="obtener_tipo_de_certificado_de_estudio")
	{
	$carreras_cod=$_POST['carreras_cod'];
	$carreras_cod = utf8_decode($carreras_cod);
	preparar_variables($carreras_cod);
	obtener_tipo_de_certificado_de_estudio($carreras_cod,$user);
	}

}


function obtener_tipo_de_certificado_de_estudio($carreras_cod,$alumnos_cod){
	$lits="<option id='' name='' value=''>Seleccionar</option>";
	$sql_select1="";
	$sql_select= "Select lto.descripcion as ofertaacademicaname,oftr.ultimoanhocarrera,oftr.curso,oftr.semestre,oftr.anho,lto.idlistado_ofertas_academica,lto.categoria
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=oftr.ofertas_academica_fk
	where mtr.estado='Activo' 
    and mtr.estadoacademico in ('Matriculado','Pre-Inscripto') 
    and mtr.origenmatriculacion in ('Recursante','Regular','Convalidado') 
    and lto.idlistado_ofertas_academica='$carreras_cod' 
    and lto.tipo!='ifd' 
    and  dta.iddatos_alumnos='$alumnos_cod' 
    group by oftr.ofertas_academica_fk limit 1 ";
	$result=query_select_($sql_select);
	$datos_= mysqli_fetch_assoc($result);
	$anho=utf8_encode($datos_['anho']);
	$idlistado_ofertas_academica=utf8_encode($datos_['idlistado_ofertas_academica']);
 
	
	$sql_select1= "Select ar.idaranceles,ar.monto, ls.descripcion as arancel_name
	from aranceles ar inner join listado_aranceles ls on ls.idlistado_aranceles=ar.idlistado_aranceles_fk
	inner join listado_ofertas_academica lsa on lsa.idlistado_ofertas_academica=ar.ofertas_academica_fk
	inner join listado_codigo_arancel lc on lc.idcodigo_arancel=ar.idcodigo_arancel_fk
	where ar.estado='Activo' and  ar.ofertas_academica_fk='$idlistado_ofertas_academica'  and ar.anho='$anho' AND ls.codigo IN ('CEP1','CEP2','CEP3','CEP4','CEP5')";
	$result1=query_select_($sql_select1);
    $valor= mysqli_num_rows($result1);
  	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result1))
	{
	$idaranceles=$valor['idaranceles'];
	$arancel_name=utf8_encode($valor['arancel_name']);
	$monto=utf8_encode($valor['monto']);
	$monto_total=number_format($monto,'0',',','.');
	$sql_select= "Select  idsolicitud_titulo from  solicitud_academicas where iddatos_alumnos_fk='$alumnos_cod' and idlistado_ofertas_academica_fk='$idlistado_ofertas_academica' and idarancelfk='$idaranceles' and tipo_solicitud='Certificado de Estudio' and estado_proceso='Pendiente' limit 1 ";
	$ctrl=obtener_ultima_id($sql_select,"idsolicitud_titulo");	
	
	$lits.="<option id='$monto_total' name='$ctrl' value='$idaranceles' >$arancel_name</option>";
	}
	}
 
	$message =array("1" => "exito","2" => $lits);
	exit_($message);
}


function obtener_arancel_de_solicitud_titulo($alumnos_cod,$carreras_cod){
	$sql_select= "Select lto.descripcion as ofertaacademicaname,oftr.ultimoanhocarrera,oftr.curso,oftr.semestre,oftr.anho,lto.idlistado_ofertas_academica,lto.categoria
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=oftr.ofertas_academica_fk
	where mtr.estado='Activo' 
    and mtr.estadoacademico in ('Matriculado','Pre-Inscripto') 
    and mtr.origenmatriculacion in ('Recursante','Regular','Convalidado') 
    and lto.idlistado_ofertas_academica='$carreras_cod' 
    and lto.tipo!='ifd' 
    and  dta.iddatos_alumnos='$alumnos_cod'
    and oftr.ultimoanhocarrera='Si' 
    group by oftr.ofertas_academica_fk limit 1 ";
	$result=query_select_($sql_select);
	$datos_= mysqli_fetch_assoc($result);
	$ultimoanhocarrera=utf8_encode($datos_['ultimoanhocarrera']);
	$curso=utf8_encode($datos_['curso']);
	$semestre=utf8_encode($datos_['semestre']);
	$anho=utf8_encode($datos_['anho']);
	$idlistado_ofertas_academica=utf8_encode($datos_['idlistado_ofertas_academica']);
	$categoria=utf8_encode($datos_['categoria']);
	$codigoarancel="";
	if($categoria=="LICENCIATURA" ){
	$codigoarancel="TGL";	
	}
	if($categoria=="INGENIERIA"){
	$codigoarancel="TGL";	
	}
	if($categoria=="ESPECIALIZACION" ){
	$codigoarancel="TGE";	
	}
	if($categoria=="MAESTRIA" ){
	$codigoarancel="TGM";	
	}
	if($categoria=="DOCTORADO" ){
	$codigoarancel="TGD";	
	}
	$sql_select= "Select ar.idaranceles, ar.total,   ls.codigo as codigoarancel
	from aranceles ar inner join listado_aranceles ls on ls.idlistado_aranceles=ar.idlistado_aranceles_fk
	inner join listado_ofertas_academica lsa on lsa.idlistado_ofertas_academica=ar.ofertas_academica_fk
	inner join listado_codigo_arancel lc on lc.idcodigo_arancel=ar.idcodigo_arancel_fk
	where ar.estado='Activo'  and ar.ofertas_academica_fk='$idlistado_ofertas_academica' and ar.curso='$curso' and ar.semestre='$semestre' and ar.anho='$anho' and ls.codigo='$codigoarancel' limit 1 ";
	$result=query_select_($sql_select);
	$datos_= mysqli_fetch_assoc($result);
	$idaranceles=utf8_encode($datos_['idaranceles']);
	$codigoarancel=utf8_encode($datos_['codigoarancel']);
	$total=utf8_encode($datos_['total']);
	if($idaranceles==""){
		 $message =array("1" => "arancel_inexistente");
		 exit_($message);
	}else{$message =array("1" => "exito","2" => $idaranceles,"3" =>  number_format($total,'0',',','.'));
	exit_($message);
   }
    
}

function buscar_aranceles_disponibles($tipo_arancel,$codcarrera,$idalumnos)
{
	$pagina='';
	
	$sql_select= "Select  mtr.idmatriculacion,oftr.semestre_anho, mtr.iddatos_alumnos_fk, mtr.idofertas_disponibles_fk,lto.descripcion as ofertaacademicaname, dta.telef, dta.whatsapp, dta.correo, dta.direccion, dta.ciudad, dta.documento, concat(dta.nombre,' ',dta.apellido) as nombreapellido, oftr.curso, oftr.semestre, oftr.turno, oftr.seccion, oftr.anho, mtr.estado,mtr.anhomalla, ltc.nombre as convocatoria, sc.nombre as sucursal, lcp.nombre as captadorname, mtr.estadoacademico, oftr.idconvocatoriafk, oftr.categoria, oftr.ofertas_academica_fk, oftr.cod_arancel_fk
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=oftr.ofertas_academica_fk
	inner join listado_convocatoria ltc on ltc.idlistado_convocatoria=oftr.idconvocatoriafk
	inner join listado_de_sucursales sc on sc.idlistado_de_sucursales=mtr.idsucursalesfk
	inner join listado_captador lcp on lcp.idlistado_captador=mtr.idcaptadorfk
	where mtr.estadoacademico in ('Matriculado','Pre-Inscripto') and mtr.origenmatriculacion in ('Recursante','Regular','Convalidado') and  mtr.estado='Activo' and mtr.iddatos_alumnos_fk='".$idalumnos."' and lto.idlistado_ofertas_academica='".$codcarrera."' and oftr.anho>=2024  order by oftr.anho desc  ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $totalresultado= $valor;
	$controlanho="";
	$controldeudaanterior="0";
	$controldeconvalidacion="0";
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idmatriculacion=$valor['idmatriculacion'];
	$iddatos_alumnos_fk=$valor['iddatos_alumnos_fk'];
	$idofertas_disponibles_fk=$valor['idofertas_disponibles_fk'];
	$ofertaacademicaname=utf8_encode($valor['ofertaacademicaname']);
	$documento=utf8_encode($valor['documento']);
	$nombreapellido=utf8_encode($valor['nombreapellido']);
	$curso=utf8_encode($valor['curso']);
	$semestre=utf8_encode($valor['semestre']);
	$turno=utf8_encode($valor['turno']);
	$seccion=utf8_encode($valor['seccion']);
	$anho=utf8_encode($valor['anho']);
	$estado=utf8_encode($valor['estado']);
	$semestredelanho=utf8_encode($valor['semestre_anho']);
	$anhomalla=utf8_encode($valor['anhomalla']);
	$convocatoria=utf8_encode($valor['convocatoria']);
	$sucursal=utf8_encode($valor['sucursal']);
	$captadorname=utf8_encode($valor['captadorname']);
	$estadoacademico=utf8_encode($valor['estadoacademico']);
	$idconvocatoriafk=utf8_encode($valor['idconvocatoriafk']);
	$categoria=utf8_encode($valor['categoria']);
	$telef=utf8_encode($valor['telef']);
	$whatsapp=utf8_encode($valor['whatsapp']);
	$correo=utf8_encode($valor['correo']);
	$direccion=utf8_encode($valor['direccion']);
	$ciudad=utf8_encode($valor['ciudad']);	
	$ofertas_academica_fk=utf8_encode($valor['ofertas_academica_fk']);	
	$cod_arancel_fk=utf8_encode($valor['cod_arancel_fk']);	
	$ptituloanho="";
	$p_="";
	if($controlanho!=$anho){
	$ptituloanho="<p class='ptitulopagoonline8'>Año: ".$anho."</p>";
	$controlanho=$anho;
	}
	if($tipo_arancel=="Matricula"){
	$p_=obtener_datos_del_arancel("1","Especifico",$ofertas_academica_fk,$anho,$anhomalla,$curso,$semestre,$idmatriculacion,$idconvocatoriafk,$categoria,$cod_arancel_fk);	
	}
	
	if($tipo_arancel=="Cuota"){
	$p_=obtener_datos_del_arancel("2","Especifico",$ofertas_academica_fk,$anho,$anhomalla,$curso,$semestre,$idmatriculacion,$idconvocatoriafk,$categoria,$cod_arancel_fk);
	}

	if($tipo_arancel=="Epa"){
	$p_=obtener_datos_del_arancel("62","Especifico",$ofertas_academica_fk,$anho,$anhomalla,$curso,$semestre,$idmatriculacion,$idconvocatoriafk,$categoria,$cod_arancel_fk);
	}
	
	if($tipo_arancel=="Otros"){
		
	$p_.=obtener_datos_del_arancel("33,51,50,39,46,45,44,40,17,38,36,41,35,16,6,53,56,66,74,75,76,77,78,79,80,81,82,83,84,85,86,87,88,89,90,91,92,73,96","Especifico",$ofertas_academica_fk,$anho,$anhomalla,$curso,$semestre,$idmatriculacion,$idconvocatoriafk,$categoria,$cod_arancel_fk);
	
	$p_.=obtener_datos_del_arancel("42,43,20,23","Generales",$ofertas_academica_fk,$anho,"",$curso,"",$idmatriculacion,$idconvocatoriafk,$categoria,$cod_arancel_fk);
	
	$p_.=obtener_datos_arancel_evaluacion("31,32,101",$idmatriculacion,$anho,$curso);
		
	//$p_.=obtener_datos_arancel_solicitudes_certifiado("21,22,48,57,58",$iddatos_alumnos_fk,$ofertas_academica_fk,$idmatriculacion,$curso);
		

	if($controldeudaanterior=="0"){
	$p_.=obtener_datos_deuda_anterior($ofertas_academica_fk,$idmatriculacion);
	$controldeudaanterior="1";
	}	
	
	if($controldeconvalidacion=="0"){
	$p_.=obtener_datos_convalidacion($ofertas_academica_fk,$idmatriculacion);
	$controldeconvalidacion="1";
	}	
		
	}
	
	if($p_!=""){
	$pagina.=$ptituloanho.$p_;	
	}
	
	}
	}
	$message =array("1" => "exito","2" => $pagina,"3" => 1);
	exit_($message);
}
function obtener_datos_arancel_evaluacion($idlistadoarancel,$idmatriculacion,$anho,$curso){
	$pagina="";
	$sql_select= "Select se.idsolicitudes_examen, upper(se.tipo) as tipo, se.costo, se.idlistado_catedras_fk, se.idmatriculacion_fk, se.idaranceles_fk, lc.descripcion as catedraname, la.descripcion as arancelname,
	IFNULL((Select sum(monto) from pagos_examenes pg where pg.idsolicitudes_examen_fk=se.idsolicitudes_examen and pg.estado='Activo'),0) as pago
	from solicitudes_examen se inner join listado_catedras lc on lc.idlistado_catedras=se.idlistado_catedras_fk
	inner join aranceles ar on ar.idaranceles=se.idaranceles_fk
	inner join listado_aranceles la on la.idlistado_aranceles=ar.idlistado_aranceles_fk
	where se.estado='Activo' and se.estado_proceso='Pendiente'  and se.idmatriculacion_fk='$idmatriculacion' and ar.idlistado_aranceles_fk in (".$idlistadoarancel.") ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idsolicitudes_examen=utf8_encode($valor['idsolicitudes_examen']);
	$tipo=utf8_encode($valor['tipo']);
	$saldo=utf8_encode($valor['costo']);
	$idlistado_catedras_fk=utf8_encode($valor['idlistado_catedras_fk']);
	$idmatriculacion_fk=utf8_encode($valor['idmatriculacion_fk']);
	$idaranceles=utf8_encode($valor['idaranceles_fk']);
	$catedraname=utf8_encode($valor['catedraname']);	
	$arancel_name=utf8_encode($valor['arancelname']);	
	$pago=utf8_encode($valor['pago']);
	$arancel_name.= " - ".$catedraname;
	$totalarancel=$saldo;
	$saldo=$saldo-$pago;
	$total_pagado_=$pago;
	$total=$totalarancel;
	$descuentoaplido=0;
	$descuentoaplidoarancel=0;
	$controldescuento="";
	$descuentoasignado="";
	$tipodescuentoasignado="";
	$tipodescuentoalumno="";
	if($saldo>0){
	$inptcheck="<input  id='inpt_check_selecc_arancel_".$idsolicitudes_examen."' name='checkseleccionararancel' type='checkbox'  />";
	$pagina.="<div class='divpagoonline3'><table  style='width:100%' >
	<tr onclick='control_check_seleccionar_arancel(this)'>
	<td style='width:5%'><center>".$inptcheck."</center></td>
	<td style='width:95%'>
	<table style='width:100%'>
	<tr>
	<td style='width:90%'><p class='ptitulopagoonline7'>".$arancel_name."</p></td>
	<td style='width:10%'><p class='ptitulopagoonline5'>Curso: ".$curso."</p></td>
	</tr>	
	<tr>
	<td style='width:100%'><p class='ptitulopagoonline6'>Saldo: ".number_format($saldo,'0',',','.')." Gs.</p></td>
	</tr>
	</table>
	</td>
	<td style='display:none'><p class='ptitulopagoonline6'>".number_format($totalarancel,'0',',','.')."</p></td>
	<td style='display:none'><p class='ptitulopagoonline6'>".number_format($descuentoaplido,'0',',','.')."</p></td>
	<td style='display:none'><p class='ptitulopagoonline6'>".number_format($total,'0',',','.')."</p></td>
	<td style='display:none'><p class='ptitulopagoonline6'>".number_format($total_pagado_,'0',',','.')."</p></td>
	<td id='td_id_input' style='display:none'>".$idsolicitudes_examen."</td>
	<td id='td_id' style='display:none'>".$idaranceles."</td>
	<td id='td_arancel' style='display:none'>".$arancel_name."</td>
	<td id='td_saldo' style='display:none'>".number_format($saldo,'0',',','.')."</td>
	<td id='td_monto_arancel' style='display:none'>".number_format($saldo,'0',',','.')."</td>
	<td id='td_descuento_aplicado' style='display:none'>".number_format($descuentoaplidoarancel,'0',',','.')."</td>
	<td id='td_control_descuento' style='display:none'>".$controldescuento."</td>
	<td id='td_descuento_asignado' style='display:none'>".$descuentoasignado."</td>
	<td id='td_tipo_descuento' style='display:none'>".$tipodescuentoasignado."</td>
	<td id='td_id_solicitud' style='display:none'>".$idsolicitudes_examen."</td>
	<td id='td_tipo_descuento_alumno' style='display:none'>".$tipodescuentoalumno."</td>
	<td id='td_id_listado_catedra' style='display:none'></td>
	<td id='td_id_matriculacion' style='display:none'>".$idmatriculacion."</td>
	</tr>
	</table></div>";
	}

	}
	}
	
	return $pagina;

}
function obtener_datos_arancel_solicitudes_certifiado($listadoarancel,$iddatos_alumnos_fk,$ofertas_academica_fk,$idmatriculacion,$curso){
	$pagina="";

	$sql_select= "Select sa.idsolicitud_titulo, upper(sa.tipo_solicitud) as tipo, ar.total, ar.idlistado_aranceles_fk, la.descripcion as arancelname, sa.fecha as fechasolicitud,sa.idarancelfk
	from solicitud_academicas sa inner join aranceles ar on ar.idaranceles=sa.idarancelfk
	inner join listado_aranceles la on la.idlistado_aranceles=ar.idlistado_aranceles_fk
	where sa.estado='Activo' and sa.estado_proceso='Pendiente'  and sa.iddatos_alumnos_fk='$iddatos_alumnos_fk' and ar.ofertas_academica_fk='$ofertas_academica_fk' and ar.idlistado_aranceles_fk  in (".$listadoarancel.") ";

	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idsolicitud_titulo=utf8_encode($valor['idsolicitud_titulo']);
	$tipo=utf8_encode($valor['tipo']);
	$saldo=utf8_encode($valor['total']);
	$idlistado_aranceles_fk=utf8_encode($valor['idlistado_aranceles_fk']);
	$arancel_name=utf8_encode($valor['arancelname']);
	$fechasolicitud=utf8_encode($valor['fechasolicitud']);
	$idaranceles=utf8_encode($valor['idarancelfk']);	
	$pago=0;
	$totalarancel=$saldo;
	$saldo=$saldo-$pago;
	$total_pagado_=$pago;
	$total=$totalarancel;
	$descuentoaplido=0;
	$descuentoaplidoarancel=0;
	$controldescuento="";
	$descuentoasignado="";
	$tipodescuentoasignado="";
	$tipodescuentoalumno="";
	if($saldo>0){
	$inptcheck="<input  id='inpt_check_selecc_arancel_".$idsolicitud_titulo."' name='checkseleccionararancel' type='checkbox'  />";
	$pagina.="<div class='divpagoonline3'><table  style='width:100%' >
	<tr onclick='control_check_seleccionar_arancel(this)'>
	<td style='width:100%'>
	<div class='divArancel1' style='width:100%'>
	<div class='divArancel2' style='width:10%'> ".$inptcheck." </div>
	<div class='divArancel2' style='width:70%'> <p class='ptitulopagoonline7' style='width:100%'>".$arancel_name."</p> </div>
	<div class='divArancel2' style='width:20%'><p class='ptitulopagoonline5' style='width:100%'>Curso: ".$curso."</p></div>
	</div>
	<div class='divArancel1' style='width:100%'>
	<div class='divArancel2' style='width:20%'><p class='ptitulopagoonline11' style='width:100%'>Saldo:</p></div>
	<div class='divArancel2' style='width:80%'><p class='ptitulopagoonline6' style='width:100%'>".number_format($saldo,'0',',','.')." Gs.</p></div>
	</div>
	</td>
	<td style='display:none'><p class='ptitulopagoonline6'>".number_format($totalarancel,'0',',','.')."</p></td>
	<td style='display:none'><p class='ptitulopagoonline6'>".number_format($descuentoaplido,'0',',','.')."</p></td>
	<td style='display:none'><p class='ptitulopagoonline6'>".number_format($total,'0',',','.')."</p></td>
	<td style='display:none'><p class='ptitulopagoonline6'>".number_format($total_pagado_,'0',',','.')."</p></td>
	<td id='td_id_input' style='display:none'>".$idsolicitud_titulo."</td>
	<td id='td_id' style='display:none'>".$idaranceles."</td>
	<td id='td_arancel' style='display:none'>".$arancel_name."</td>
	<td id='td_saldo' style='display:none'>".number_format($saldo,'0',',','.')."</td>
	<td id='td_monto_arancel' style='display:none'>".number_format($saldo,'0',',','.')."</td>
	<td id='td_descuento_aplicado' style='display:none'>".number_format($descuentoaplidoarancel,'0',',','.')."</td>
	<td id='td_control_descuento' style='display:none'>".$controldescuento."</td>
	<td id='td_descuento_asignado' style='display:none'>".$descuentoasignado."</td>
	<td id='td_tipo_descuento' style='display:none'>".$tipodescuentoasignado."</td>
	<td id='td_id_solicitud' style='display:none'>".$idsolicitud_titulo."</td>
	<td id='td_tipo_descuento_alumno' style='display:none'>".$tipodescuentoalumno."</td>
	<td id='td_id_listado_catedra' style='display:none'></td>
	<td id='td_id_matriculacion' style='display:none'>".$idmatriculacion."</td>
	</tr>
	</table></div>";
	}

	}
	}
	
	return $pagina;

}
function obtener_datos_del_arancel($idarancel,$tipo,$ofertas_academica_fk,$anho,$anhomalla,$cursofiltro,$semestre,$idmatriculacion_fk,$idConvocatoria,$categoria,$cod_arancel_fk){

	$pagina='';
	$condiciontipo="";
	if($tipo!=""){
	$condiciontipo=" and ar.tipo = '".$tipo."' ";
	}
	$condicionofertaacademica="";
	if($ofertas_academica_fk!=""){
	$condicionofertaacademica=" and ar.ofertas_academica_fk = '".$ofertas_academica_fk."' ";
	}
	$condicionanho="";
	if($anho!=""){
	$condicionanho=" and ar.anho = '".$anho."' ";
	}
	
	$condicioncodarancel="";
	if($cod_arancel_fk!=""){
	$condicioncodarancel=" and ar.idcodigo_arancel_fk = '".$cod_arancel_fk."' ";
	}
	
	$condicioncurso="";
	if($cursofiltro!=""){
	$condicioncurso=" and ar.curso = '".$cursofiltro."' ";
	}
	$condicionsemestre="";
	if($semestre!=""){
	$condicionsemestre=" and ar.semestre = '".$semestre."' ";
	}
	$condicioncategoria="";
	if($categoria!=""){
	$condicioncategoria=" and ar.categoria = '".$categoria."' ";
	}
	$condicionidarancel="";
	if($idarancel!=""){
	$condicionidarancel=" and ar.idlistado_aranceles_fk in (".$idarancel.") ";
	}
	
	if($tipo=="Generales"){
	$condicioncurso="";
	$condicionsemestre="";
	}
		
	$sql_select= "Select ar.idaranceles, ar.curso, ar.semestre, ar.monto, ar.cantidad, ar.tipo, ar.anho, ar.total, ar.estado, ar.categoria, ar.idlistado_aranceles_fk, ar.ofertas_academica_fk, lsa.descripcion as ofertaacademica_name,ls.descripcion as arancel_name,lsa.tipo as tipocarrera,  ls.codigo as codigoarancel
	from aranceles ar inner join listado_aranceles ls on ls.idlistado_aranceles=ar.idlistado_aranceles_fk
	inner join listado_ofertas_academica lsa on lsa.idlistado_ofertas_academica=ar.ofertas_academica_fk
	inner join listado_codigo_arancel lc on lc.idcodigo_arancel=ar.idcodigo_arancel_fk
	where ar.estado='Activo' and ar.arancelvisible='si' ".$condicioncodarancel.$condiciontipo.$condicionofertaacademica.$condicionanho.$condicioncurso.$condicionsemestre.$condicioncategoria.$condicionidarancel." order by  ar.idaranceles asc ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;	
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idaranceles=$valor['idaranceles'];
	$curso=utf8_encode($valor['curso']);
	$semestre=utf8_encode($valor['semestre']);
	$monto=utf8_encode($valor['monto']);
	$cantidad=utf8_encode($valor['cantidad']);
	$tipo=utf8_encode($valor['tipo']);
	$anho=utf8_encode($valor['anho']);
	$total=utf8_encode($valor['total']);
	$totalarancel=$total;
	$estado=utf8_encode($valor['estado']);
	$idlistado_aranceles_fk=utf8_encode($valor['idlistado_aranceles_fk']);
	$ofertas_academica_fk=utf8_encode($valor['ofertas_academica_fk']);
	$ofertaacademica_name=utf8_encode($valor['ofertaacademica_name']);
	$arancel_name=utf8_encode($valor['arancel_name']);
	$categoria=utf8_encode($valor['categoria']);
	$tipocarrera=utf8_encode($valor['tipocarrera']);
	$codigoarancel=utf8_encode($valor['codigoarancel']);
	
	if($tipo=="Generales"){
	$curso=$cursofiltro;
	}
	
	
	$sql_select= "Select idexcepcion_arancel
	from excepcion_arancel_matriculados where estado='Activo'  and idmatriculacion_fk='$idmatriculacion_fk'  and idlistado_aranceles_fk='$idlistado_aranceles_fk' limit 1";
	$idexcepcion_arancel=query_select_atributo_return_($sql_select,"idexcepcion_arancel");
	
	if($idexcepcion_arancel==""){
	
	/*
	SEMINARIO
	*/	
	$controlarancelseminario="1";
	if($codigoarancel=="SEM01"){
	$data=obtener_datos_seminario($idmatriculacion_fk,$idlistado_aranceles_fk);
	$arancel_name=$data["nombre"];
	$total=$data["costo"];	
	$controlarancelseminario=$data["control_alumno"];
	}	
	
	if($idlistado_aranceles_fk=="2"){
	$totalarancel=obtener_costo_cuota_catedra($idaranceles,$idmatriculacion_fk);
	$total=$totalarancel;
	}else{
	$totalarancel=$total;
	}
	
	/*CONTROL DE DESCUENTOS*/
	$datadescuento=obtener_datos_arancel_descuento($idmatriculacion_fk,$idaranceles,$total,$monto,"1");
	if($datadescuento["iddescuento_asignado"]!=""){
	$total=$datadescuento["totalcondescuento"];
	$tituloDesc=$datadescuento["tituloDesc"];
	$descuentoasignado=$datadescuento["descuentoasignado"];
	$tipodescuentoasignado=$datadescuento["tipo"];
	$descuentoaplido=$datadescuento["descuentoaplido"];
	$descuentoaplidoarancel=$datadescuento["descuentoaplido"];
	$idlistado_descuentos=$datadescuento["idlistado_descuentos"];
	$tipodescuentoalumno="personal";	
	$controldescuento="ok";
	}else{
	$datadescuento=obtener_datos_descuento_general_arancel($idaranceles,$total,$monto,"1");	
	if($datadescuento["iddescuento_asignado"]!=""){
	$total=$datadescuento["totalcondescuento"];
	$tituloDesc=$datadescuento["tituloDesc"];
	$descuentoasignado=$datadescuento["descuentoasignado"];
	$tipodescuentoasignado=$datadescuento["tipo"];
	$descuentoaplido=$datadescuento["descuentoaplido"];
	$idlistado_descuentos=$datadescuento["idlistado_descuentos"];
	$tipodescuentoalumno="general";	
	$controldescuento="ok";
	}else{
	$tituloDesc="--";
	$descuentoasignado="";
	$tipodescuentoasignado="";
	$descuentoaplido="0";
	$descuentoaplidoarancel="0";
	$controldescuento="";
	$tipodescuentoalumno="";
	}	
	}
	$total_pagado_=buscar_total_pagado_($idmatriculacion_fk,$idaranceles);
	$saldo=$total-$total_pagado_;
	if($saldo>0){
	$inptcheck="<input  id='inpt_check_selecc_arancel_".$idaranceles."' name='checkseleccionararancel' type='checkbox'  />";	
	}else{
	$inptcheck="<input  type='checkbox' disabled checked />";
	}
	
	/*FUNCION UTILIZADA EN CASO DE QUE EL ARANCEL SEA CUOTA*/
	if($idlistado_aranceles_fk=="2"){
	$datacuota=control_de_cuota_catedra($idaranceles,$idmatriculacion_fk,$tipodescuentoasignado,$descuentoasignado);
		$monto=$datacuota["saldo"];
	$saldo=$datacuota["saldo"];
	$descuentoaplidoarancel=$datacuota["totaldescuento"];
	}
	
	if($tipocarrera=="Grado" && $tipo=="Generales"){
	$ctrl=control_vista_otros_aranceles($idlistado_aranceles_fk,$cursofiltro);
	}else{
	$ctrl="ok";	
	}
	
	/*
	EPA
	*/
	if($codigoarancel=="EPA01"){
	$pagina.=consultar_catedras_epa($idmatriculacion_fk,$idaranceles,$arancel_name,$totalarancel,$anho);	
	$ctrl="off";	
	}

	
	
	if($ctrl=="ok"){
	if($saldo>0){
	$pagina.="<div class='divpagoonline3'><table style='width:100%' >
	<tr onclick='control_check_seleccionar_arancel(this)'>
	<td style='width:5%'>
	<center>".$inptcheck." </center>
	</td>
	<td style='width:95%'>
	<div class='divArancel1' style='width:100%'>
	<div class='divArancel2' style='width:70%'> <p class='ptitulopagoonline7' style='width:100%'>".$arancel_name."</p> </div>
	<div class='divArancel2' style='width:30%'><p class='ptitulopagoonline5' style='width:100%'>Curso: ".$curso."</p></div>
	</div>
	<div class='divArancel1' style='width:100%'>
	<div class='divArancel2' style='width:70%'><p class='ptitulopagoonline11' style='width:100%'>Saldo:</p></div>
	<div class='divArancel2' style='width:30%'><p class='ptitulopagoonline6' style='width:100%'>".number_format($saldo,'0',',','.')." Gs.</p></div>
	</div>
	</td>
	<td style='display:none'><p class='ptitulopagoonline6'>".number_format($totalarancel,'0',',','.')."</p></td>
	<td style='display:none'><p class='ptitulopagoonline6'>".number_format($descuentoaplido,'0',',','.')."</p></td>
	<td style='display:none'><p class='ptitulopagoonline6'>".number_format($total,'0',',','.')."</p></td>
	<td style='display:none'><p class='ptitulopagoonline6'>".number_format($total_pagado_,'0',',','.')."</p></td>
	<td id='td_id_input' style='display:none'>".$idaranceles."</td>
	<td id='td_id' style='display:none'>".$idaranceles."</td>
	<td id='td_arancel' style='display:none'>".$arancel_name."</td>
	<td id='td_saldo' style='display:none'>".number_format($saldo,'0',',','.')."</td>
	<td id='td_monto_arancel' style='display:none'>".number_format($monto,'0',',','.')."</td>
	<td id='td_descuento_aplicado' style='display:none'>".number_format($descuentoaplidoarancel,'0',',','.')."</td>
	<td id='td_control_descuento' style='display:none'>".$controldescuento."</td>
	<td id='td_descuento_asignado' style='display:none'>".$descuentoasignado."</td>
	<td id='td_tipo_descuento' style='display:none'>".$tipodescuentoasignado."</td>
	<td id='td_tipo_descuento_alumno' style='display:none'>".$tipodescuentoalumno."</td>
	<td id='td_id_matriculacion' style='display:none'>".$idmatriculacion_fk."</td>
	<td id='td_id_solicitud' style='display:none'></td>
	<td id='td_id_listado_catedra' style='display:none'></td>
	</tr>
	</table></div>";
	}
	}
	
	}
	}
	}
	return $pagina;
}
function consultar_catedras_epa($idmatricula,$idaranceles,$arancel_name,$totalarancel,$anho){
	
	$pagina="";
	$data=obtener_datos_del_alumno($idmatricula);
	$curso=$data["curso"];
	$semestre=$data["semestre"];	
	$anho=$data["anho"];	
	$oferta_academica=$data["ofertas_academica_fk"];		
	$categoria=$data["categoria"];	
	$idconvocatoriafk=$data["idconvocatoriafk"];	
	$codmalla=$data["cod_malla"];	

	$totalconfig=0;
	$data_=obtener_tipo_config_convalidacion($idmatricula,$idaranceles);
	$tipo_configuracion=utf8_encode($data_['tipo_configuracion']);
	$contrlconfig="off";
	if($tipo_configuracion=="CONFIG. ARANCEL"){
	$nrocatedras=buscar_nro_catedras_config_epa($curso,$semestre,$oferta_academica);	
	$sql_select= "Select total from aranceles where idaranceles='$idaranceles' and estado='Activo' limit 1 ";
	$costo=query_select_atributo_return_($sql_select,"total");	
	$totalconfig=$costo*$nrocatedras;
	}


	$fecha_actual = date("Y-m-d");
	/*$query_= "Select  cp.fecha_inicio_administrativo
	from calendario_modulos cp inner join malla mll on mll.idmalla=cp.idmalla_fk
	inner join listado_catedras lc on mll.idlistado_catedras_fk=lc.idlistado_catedras 
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=mll.ofertas_academica_fk
	inner join listado_codigo_malla ltc on ltc.idlistado_codigo_malla=mll.id_codigo_malla_fk
	inner join listado_convocatoria cn on cn.idlistado_convocatoria=cp.idconvocatoriafk
	where  CAST(cp.fecha_inicio_administrativo AS DATE) IS NOT NULL and cp.estado = 'Activo'  and cn.idlistado_convocatoria = '".$idconvocatoriafk."' and cp.anho = '".$anho."' and  mll.semestre = '".$semestre."' and mll.curso = '".$curso."' and mll.ofertas_academica_fk = '".$oferta_academica."' and ltc.idlistado_codigo_malla = '".$codmalla."' and mll.categoria = '".$categoria."'  group by mll.modulo limit 1";
	$control_fecha=query_select_atributo_return_($query_,"fecha_inicio_administrativo");
    if($control_fecha!="" && $control_fecha!="Null"  && $control_fecha!="0000-00-00"){	
	$sql_select= "Select  mll.modulo, lc.codigo, lc.descripcion, lto.descripcion as carrera_name, mll.idmalla, mll.idlistado_catedras_fk, mll.curso, mll.semestre, mll.estado,mll.ofertas_academica_fk,mll.titulo, mll.horatotal,mll.categoria,dma.idmatriculacionasignatura
	from calendario_modulos cp inner join malla mll on mll.idmalla=cp.idmalla_fk
	inner join listado_catedras lc on mll.idlistado_catedras_fk=lc.idlistado_catedras 
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=mll.ofertas_academica_fk
	inner join listado_codigo_malla ltc on ltc.idlistado_codigo_malla=mll.id_codigo_malla_fk
	inner join listado_convocatoria cn on cn.idlistado_convocatoria=cp.idconvocatoriafk
	inner join detalles_asignatura_matriculacion dma on dma.idmalla_fk=mll.idmalla
	where lc.codigo!='M01' and lc.codigo!='SEM01' and dma.estado='Activo' and mll.estado='Activo' and dma.idmatriculacion_fk='$idmatricula' and cp.estado = 'Activo'  and cn.idlistado_convocatoria = '".$idconvocatoriafk."' and cp.anho = '".$anho."' and  mll.semestre = '".$semestre."' and mll.curso = '".$curso."' and mll.ofertas_academica_fk = '".$oferta_academica."' and ltc.idlistado_codigo_malla = '".$codmalla."' and mll.categoria = '".$categoria."' and cp.fecha_inicio_administrativo<='".$fecha_actual."'    order by mll.modulo";
	 $controlmodulo="off";
	}else{
	$sql_select= "Select mll.modulo, lc.codigo, lc.descripcion, lto.descripcion as carrera_name, mll.idmalla, mll.idlistado_catedras_fk, mll.curso, mll.semestre, mll.estado,mll.ofertas_academica_fk,mll.titulo, mll.horatotal,mll.categoria,dma.idmatriculacionasignatura
	from calendario_modulos cp inner join malla mll on mll.idmalla=cp.idmalla_fk
	inner join listado_catedras lc on mll.idlistado_catedras_fk=lc.idlistado_catedras 
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=mll.ofertas_academica_fk
	inner join listado_codigo_malla ltc on ltc.idlistado_codigo_malla=mll.id_codigo_malla_fk
	inner join listado_convocatoria cn on cn.idlistado_convocatoria=cp.idconvocatoriafk
	inner join detalles_asignatura_matriculacion dma on dma.idmalla_fk=mll.idmalla
	where lc.codigo!='M01' and lc.codigo!='SEM01' and dma.estado='Activo' and mll.estado='Activo' and dma.idmatriculacion_fk='$idmatricula' and cp.estado = 'Activo'  and cn.idlistado_convocatoria = '".$idconvocatoriafk."' and cp.anho = '".$anho."' and  mll.semestre = '".$semestre."' and mll.curso = '".$curso."' and mll.ofertas_academica_fk = '".$oferta_academica."' and ltc.idlistado_codigo_malla = '".$codmalla."' and mll.categoria = '".$categoria."'  order by cp.fecha_inicio_administrativo";
	$controlmodulo="";
	}*/
	$sql_select= "Select mll.modulo, lc.codigo, lc.descripcion, lto.descripcion as carrera_name, mll.idmalla, mll.idlistado_catedras_fk, mll.curso, mll.semestre, mll.estado,mll.ofertas_academica_fk,mll.titulo, mll.horatotal,mll.categoria,dma.idmatriculacionasignatura
	from calendario_modulos cp inner join malla mll on mll.idmalla=cp.idmalla_fk
	inner join listado_catedras lc on mll.idlistado_catedras_fk=lc.idlistado_catedras 
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=mll.ofertas_academica_fk
	inner join listado_codigo_malla ltc on ltc.idlistado_codigo_malla=mll.id_codigo_malla_fk
	inner join listado_convocatoria cn on cn.idlistado_convocatoria=cp.idconvocatoriafk
	inner join detalles_asignatura_matriculacion dma on dma.idmalla_fk=mll.idmalla
	where lc.codigo!='M01' and lc.codigo!='SEM01' and dma.estado='Activo' and mll.estado='Activo' and dma.idmatriculacion_fk='$idmatricula' and cp.estado = 'Activo'  and cn.idlistado_convocatoria = '".$idconvocatoriafk."' and cp.anho = '".$anho."' and  mll.semestre = '".$semestre."' and mll.curso = '".$curso."' and mll.ofertas_academica_fk = '".$oferta_academica."' and ltc.idlistado_codigo_malla = '".$codmalla."' and mll.categoria = '".$categoria."'  order by cp.fecha_inicio_administrativo";
	$controlmodulo="";
	$totalregistro="0";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro=$valor;
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
		
	$idmalla=$valor['idmalla'];
	$idlistado_catedras_fk=$valor['idlistado_catedras_fk'];
	$codigo=utf8_encode($valor['codigo']);
	$descripcion=utf8_encode($valor['descripcion']);
	$curso=utf8_encode($valor['curso']);
	$semestre=utf8_encode($valor['semestre']);
	$estado=utf8_encode($valor['estado']);
	$carrera_name=utf8_encode($valor['carrera_name']);
	$ofertas_academica_fk=utf8_encode($valor['ofertas_academica_fk']);
	$titulo=utf8_encode($valor['titulo']);
	$horatotal=utf8_encode($valor['horatotal']);
	$categoria=utf8_encode($valor['categoria']);
	$idmatriculacionasignatura=utf8_encode($valor['idmatriculacionasignatura']);
	$modulo=utf8_encode($valor['modulo']);
	
	$sql_select= "Select sb.idsub_detalle_cobranza
	from cobranzas c inner join detalle_cobranza dc on dc.idcobranzas_fk=c.idcobranzas
	inner join 	sub_detalle_cobranza sb on sb.iddetalle_cobranza_fk=dc.iddetalle_cobranza
	where c.estado='Activo' and c.idmatriculacion_fk='$idmatricula' and dc.idaranceles_fk='$idaranceles' and sb.cod_ext='$idlistado_catedras_fk' and sb.tipo='EPA' ";	
	$idsub_detalle_cobranza=query_select_atributo_return_($sql_select,"idsub_detalle_cobranza");

	$query_="Select sum(dn.monto) as totalapagado
	from normalizacionpagos np inner join detalle_cobranza dc on dc.iddetalle_cobranza=np.iddetalle_cobranza_fk
	inner join detalles_normalizacion_catedras dn on dn.idnormalizacionpagosfk=np.idnormalizacionpagos
	where np.estado='Activo' and dn.tipo = 'EPA' and np.idmatriculacion_fk='$idmatricula' and np.idaranceles_fk='$idaranceles' and dn.cod_fk='$idlistado_catedras_fk' limit 1 "; 	
	$controlepanormalizacion=query_select_atributo_return_($query_,"totalapagado");

	if($idsub_detalle_cobranza=="" && $controlepanormalizacion==""){
		
	if($controlmodulo==""){
	$controlmodulo=$modulo;	
	}
	
	if($tipo_configuracion=="CONFIG. ARANCEL"){
	$totalarancel=$totalconfig/$nroRegistro;
	}
	

		
	$inptcheck="<input  id='inpt_check_selecc_arancel_".$idaranceles."' name='checkseleccionararancel' type='checkbox'  />";
	$arancel=$arancel_name." - ".$descripcion;
	$saldo=$totalarancel;
	$total_pagado_=0;
	$total=$totalarancel;
	$descuentoaplido=0;
	$descuentoaplidoarancel=0;
	$controldescuento="";
	$descuentoasignado="";
	$tipodescuentoasignado="";
	$tipodescuentoalumno="";
	$inptcheck="<input  id='inpt_check_selecc_arancel_epa_".$idlistado_catedras_fk."' name='checkseleccionararancel' type='checkbox'  />";
	if($saldo>0){
	
	$sql_select= "Select iddetalles_expciones_malla from detalles_expciones_malla where id_excepciones_mallas_fk='4' and idmalla_fk='$idmalla' limit 1";
	$iddetalles_expciones_malla=query_select_atributo_return_($sql_select,"iddetalles_expciones_malla");
	if($iddetalles_expciones_malla==""){	
		
	$pagina.="<div class='divpagoonline3'><table style='width:100%' >
	<tr onclick='control_check_seleccionar_arancel_epa(this)'>
	<td style='width:5%'>
	<center>".$inptcheck." </center>
	</td>
	<td style='width:95%'>
	<div class='divArancel1' style='width:100%'>
	<div class='divArancel2' style='width:70%'> <p class='ptitulopagoonline7' style='width:100%'>".$arancel."</p> </div>
	<div class='divArancel2' style='width:30%'><p class='ptitulopagoonline5' style='width:100%'>Curso: ".$curso."</p></div>
	</div>
	<div class='divArancel1' style='width:100%'>
	<div class='divArancel2' style='width:70%'><p class='ptitulopagoonline11' style='width:100%'>Saldo:</p></div>
	<div class='divArancel2' style='width:30%'><p class='ptitulopagoonline6' style='width:100%'>".number_format($saldo,'0',',','.')." Gs.</p></div>
	</div>
	</td>
	<td style='display:none'><p class='ptitulopagoonline6'>".number_format($totalarancel,'0',',','.')."</p></td>
	<td style='display:none'><p class='ptitulopagoonline6'>".number_format($descuentoaplido,'0',',','.')."</p></td>
	<td style='display:none'><p class='ptitulopagoonline6'>".number_format($total,'0',',','.')."</p></td>
	<td style='display:none'><p class='ptitulopagoonline6'>".number_format($total_pagado_,'0',',','.')."</p></td>
	<td id='td_id_input' style='display:none'>".$idlistado_catedras_fk."</td>
	<td id='td_id' style='display:none'>".$idaranceles."</td>
	<td id='td_arancel' style='display:none'>".$arancel."</td>
	<td id='td_saldo' style='display:none'>".number_format($saldo,'0',',','.')."</td>
	<td id='td_monto_arancel' style='display:none'>".number_format($saldo,'0',',','.')."</td>
	<td id='td_descuento_aplicado' style='display:none'>".number_format($descuentoaplidoarancel,'0',',','.')."</td>
	<td id='td_control_descuento' style='display:none'>".$controldescuento."</td>
	<td id='td_descuento_asignado' style='display:none'>".$descuentoasignado."</td>
	<td id='td_tipo_descuento' style='display:none'>".$tipodescuentoasignado."</td>
	<td id='td_id_solicitud' style='display:none'></td>
	<td id='td_tipo_descuento_alumno' style='display:none'>".$tipodescuentoalumno."</td>
	<td id='td_id_listado_catedra' style='display:none'>".$idlistado_catedras_fk."</td>
	<td id='td_id_matriculacion' style='display:none'>".$idmatricula."</td>
	</tr>
	</table></div>";
	}
	}	
	}
	}
	}
 
	return $pagina;
}

function buscar_nro_catedras_config_epa($curso,$semestre,$oferta_academica){
	$sql_select= "Select  lc.codigo
	from listado_catedras lc inner join malla mll on mll.idlistado_catedras_fk=lc.idlistado_catedras 
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=mll.ofertas_academica_fk
	inner join listado_codigo_malla ltc on ltc.idlistado_codigo_malla=mll.id_codigo_malla_fk
	where mll.estado='Activo' and  mll.curso='$curso' and  mll.semestre='$semestre'   and  lto.idlistado_ofertas_academica='$oferta_academica' and lc.codigo!='M01' and lc.codigo!='SEM01'   order by  mll.ofertas_academica_fk, mll.curso, mll.semestre, lc.descripcion asc ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	return $valor;
}


function obtener_datos_deuda_anterior($idCarrera,$idmatriculacion){
	
	$data_=obtener_datos_del_matriculado($idmatriculacion);
	$idAlumno=$data_["iddatos_alumnos_fk"];
	$curso=$data_["curso"];
	
	$query_="Select da.monto
	from deudaanterior da where da.estado = 'Activo' and da.idlistado_ofertas_academica_fk='$idCarrera' and da.iddatos_alumnos_fk='$idAlumno' limit 1";
	$totalarancel = query_select_atributo_return_($query_, "monto");
	
	$query_= "Select sum(dt.total) as pagado
	from cobranzas cr inner join detalle_cobranza dt on dt.idcobranzas_fk=cr.idcobranzas
	inner join  matriculacion mt on mt.idmatriculacion=cr.idmatriculacion_fk
	inner join ofertas_academicas_disponibles oft on oft.idofertas_disponibles=mt.idofertas_disponibles_fk
	where cr.estado='Activo' and dt.estado='Activo' and  mt.iddatos_alumnos_fk='$idAlumno' and oft.ofertas_academica_fk='$idCarrera' and dt.idaranceles_fk='-6' ";
	$total_pagado_ = query_select_atributo_return_($query_, "pagado");
	$totalsaldo=$totalarancel-$total_pagado_;
	$descuentoaplido=0;
	$idaranceles="-6";
	$controldescuento="";
	$descuentoasignado="";
	$tipodescuentoasignado="";
	$tipodescuentoalumno="";
	$arancel_name="DEUDA ANTERIOR";
	$pagina="";
	if($totalsaldo>0){
	$inptcheck="<input  id='inpt_check_selecc_arancel_-6' name='checkseleccionararancel' type='checkbox'  />";
	$pagina="<div class='divpagoonline3'><table style='width:100%' >
	<tr onclick='control_check_seleccionar_arancel(this)'>
	<td style='width:5%'>
	<center>".$inptcheck." </center>
	</td>
	<td style='width:95%'>
	<div class='divArancel1' style='width:100%'>
	<div class='divArancel2' style='width:70%'> <p class='ptitulopagoonline7' style='width:100%'>".$arancel_name."</p> </div>
	<div class='divArancel2' style='width:30%'><p class='ptitulopagoonline5' style='width:100%'>Curso: ".$curso."</p></div>
	</div>
	<div class='divArancel1' style='width:100%'>
	<div class='divArancel2' style='width:70%'><p class='ptitulopagoonline11' style='width:100%'>Saldo:</p></div>
	<div class='divArancel2' style='width:30%'><p class='ptitulopagoonline6' style='width:100%'>".number_format($totalsaldo,'0',',','.')." Gs.</p></div>
	</div>
	</td>
	<td style='display:none'><p class='ptitulopagoonline6'>".number_format($totalarancel,'0',',','.')."</p></td>
	<td style='display:none'><p class='ptitulopagoonline6'>".number_format($descuentoaplido,'0',',','.')."</p></td>
	<td style='display:none'><p class='ptitulopagoonline6'>".number_format($totalarancel,'0',',','.')."</p></td>
	<td style='display:none'><p class='ptitulopagoonline6'>".number_format($total_pagado_,'0',',','.')."</p></td>
	<td id='td_id_input' style='display:none'>".$idaranceles."</td>
	<td id='td_id' style='display:none'>".$idaranceles."</td>
	<td id='td_arancel' style='display:none'>".$arancel_name."</td>
	<td id='td_saldo' style='display:none'>".number_format($totalsaldo,'0',',','.')."</td>
	<td id='td_monto_arancel' style='display:none'>".number_format($totalarancel,'0',',','.')."</td>
	<td id='td_descuento_aplicado' style='display:none'>".number_format($descuentoaplido,'0',',','.')."</td>
	<td id='td_control_descuento' style='display:none'>".$controldescuento."</td>
	<td id='td_descuento_asignado' style='display:none'>".$descuentoasignado."</td>
	<td id='td_tipo_descuento' style='display:none'>".$tipodescuentoasignado."</td>
	<td id='td_tipo_descuento_alumno' style='display:none'>".$tipodescuentoalumno."</td>
	<td id='td_id_matriculacion' style='display:none'>".$idmatriculacion."</td>
	<td id='td_id_solicitud' style='display:none'></td>
	<td id='td_id_listado_catedra' style='display:none'></td>
	</tr>
	</table></div>";
	}
	
	return $pagina;
}

function obtener_datos_convalidacion($idCarrera,$idmatriculacion){
	
	$data_=obtener_datos_del_matriculado($idmatriculacion);
	$idAlumno=$data_["iddatos_alumnos_fk"];	
	$curso=$data_["curso"];	
	
	$query_ = "SELECT IFNULL(monto,0) as monto FROM deuda_convalidacion
	WHERE iddatos_alumnos_fk = '$idAlumno' and listado_oferta_academic_fk = '$idCarrera' LIMIT 1";
	$totalarancel = query_select_atributo_return_($query_, "monto");
  
	$query_= "Select sum(dt.total) as pagado
	from cobranzas cr inner join detalle_cobranza dt on dt.idcobranzas_fk=cr.idcobranzas
	inner join  matriculacion mt on mt.idmatriculacion=cr.idmatriculacion_fk
	inner join ofertas_academicas_disponibles oft on oft.idofertas_disponibles=mt.idofertas_disponibles_fk
	where cr.estado='Activo' and dt.estado='Activo' and  mt.iddatos_alumnos_fk='$idAlumno' and oft.ofertas_academica_fk='$idCarrera' and dt.idaranceles_fk='-5' ";
	$total_pagado_ = query_select_atributo_return_($query_, "pagado");
	$totalsaldo=$totalarancel-$total_pagado_;	
	
	$descuentoaplido=0;
	$idaranceles="-5";
	$controldescuento="";
	$descuentoasignado="";
	$tipodescuentoasignado="";
	$tipodescuentoalumno="";
	$arancel_name="CONVALIDACION";
	$pagina="";
	if($totalsaldo>0){
	$inptcheck="<input  id='inpt_check_selecc_arancel_-5' name='checkseleccionararancel' type='checkbox'  />";
	$pagina="<div class='divpagoonline3'><table style='width:100%' >
	<tr onclick='control_check_seleccionar_arancel(this)'>
	<td style='width:5%'>
	<center>".$inptcheck." </center>
	</td>
	<td style='width:95%'>
	<div class='divArancel1' style='width:100%'>
	<div class='divArancel2' style='width:70%'> <p class='ptitulopagoonline7' style='width:100%'>".$arancel_name."</p> </div>
	<div class='divArancel2' style='width:30%'><p class='ptitulopagoonline5' style='width:100%'>Curso: ".$curso."</p></div>
	</div>
	<div class='divArancel1' style='width:100%'>
	<div class='divArancel2' style='width:70%'><p class='ptitulopagoonline11' style='width:100%'>Saldo:</p></div>
	<div class='divArancel2' style='width:30%'><p class='ptitulopagoonline6' style='width:100%'>".number_format($totalsaldo,'0',',','.')." Gs.</p></div>
	</div>
	</td>
	<td style='display:none'><p class='ptitulopagoonline6'>".number_format($totalarancel,'0',',','.')."</p></td>
	<td style='display:none'><p class='ptitulopagoonline6'>".number_format($descuentoaplido,'0',',','.')."</p></td>
	<td style='display:none'><p class='ptitulopagoonline6'>".number_format($totalarancel,'0',',','.')."</p></td>
	<td style='display:none'><p class='ptitulopagoonline6'>".number_format($total_pagado_,'0',',','.')."</p></td>
	<td id='td_id_input' style='display:none'>".$idaranceles."</td>
	<td id='td_id' style='display:none'>".$idaranceles."</td>
	<td id='td_arancel' style='display:none'>".$arancel_name."</td>
	<td id='td_saldo' style='display:none'>".number_format($totalsaldo,'0',',','.')."</td>
	<td id='td_monto_arancel' style='display:none'>".number_format($totalarancel,'0',',','.')."</td>
	<td id='td_descuento_aplicado' style='display:none'>".number_format($descuentoaplido,'0',',','.')."</td>
	<td id='td_control_descuento' style='display:none'>".$controldescuento."</td>
	<td id='td_descuento_asignado' style='display:none'>".$descuentoasignado."</td>
	<td id='td_tipo_descuento' style='display:none'>".$tipodescuentoasignado."</td>
	<td id='td_tipo_descuento_alumno' style='display:none'>".$tipodescuentoalumno."</td>
	<td id='td_id_matriculacion' style='display:none'>".$idmatriculacion."</td>
	<td id='td_id_solicitud' style='display:none'></td>
	<td id='td_id_listado_catedra' style='display:none'></td>
	</tr>
	</table></div>";
	}
	
	return $pagina;
}


function obtener_datos_del_alumno($idmatriculacion){
	$data["idmatriculacion"]='';
	$data["iddatos_alumnos_fk"]='';
	$data["idofertas_disponibles_fk"]='';
	$data["ofertaacademicaname"]='';
	$data["documento"]='';
	$data["nombreapellido"]='';
	$data["curso"]='';
	$data["semestre"]='';
	$data["turno"]='';	
	$data["seccion"]='';	
	$data["anho"]='';	
	$data["estado"]='';	
	$data["anhomalla"]='';	
	$data["ofertas_academica_fk"]='';	
	$data["telef"]='';	
	$data["correo"]='';	
	$data["ciudadsucursal"]='';	
	$data["sucursal"]='';	
	$data["tipocarrera"]='';	
	$data["titulocarrera"]='';	
	$data["nacionalidad"]='';	
	$data["idlistado_de_sucursales"]='';	
	$data["categoria"]='';	
	$data["idconvocatoriafk"]='';	
	$data["estadoacademico"]='';	
	$data["idcaptadorfk"]='';	
	$data["cod_malla"]='';	
	$sql_select= "Select  mtr.idmatriculacion,oftr.semestre_anho, mtr.iddatos_alumnos_fk, mtr.idofertas_disponibles_fk,lto.descripcion as ofertaacademicaname,dta.documento, concat(dta.nombre,' ',dta.apellido) as nombreapellido, oftr.curso, oftr.semestre, oftr.turno, oftr.seccion, oftr.anho, mtr.estado,mtr.anhomalla, ltc.nombre as convocatoria, sc.nombre as sucursal, lcp.nombre as captadorname, mtr.estadoacademico, dta.telef, dta.correo, sc.ciudad as ciudadsucursal,oftr.ofertas_academica_fk,lto.tipo as tipocarrera, dta.nacionalidad,sc.idlistado_de_sucursales, oftr.categoria,oftr.idconvocatoriafk, mtr.idcaptadorfk, oftr.cod_malla_fk
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=oftr.ofertas_academica_fk
	inner join listado_convocatoria ltc on ltc.idlistado_convocatoria=oftr.idconvocatoriafk
	inner join listado_de_sucursales sc on sc.idlistado_de_sucursales=mtr.idsucursalesfk
	inner join listado_captador lcp on lcp.idlistado_captador=mtr.idcaptadorfk
	where mtr.idmatriculacion='$idmatriculacion' limit 1 ";
	
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	
	$data["idmatriculacion"]=$valor['idmatriculacion'];
	$data["iddatos_alumnos_fk"]=$valor['iddatos_alumnos_fk'];
	$data["idofertas_disponibles_fk"]=$valor['idofertas_disponibles_fk'];
	$data["ofertaacademicaname"]=utf8_encode($valor['ofertaacademicaname']);
	$data["documento"]=utf8_encode($valor['documento']);
	$data["nombreapellido"]=utf8_encode($valor['nombreapellido']);
	$data["curso"]=utf8_encode($valor['curso']);
	$data["semestre"]=utf8_encode($valor['semestre']);
	$data["turno"]=utf8_encode($valor['turno']);
	$data["seccion"]=utf8_encode($valor['seccion']);
	$data["anho"]=utf8_encode($valor['anho']);
	$data["estado"]=utf8_encode($valor['estado']);
	$data["anhomalla"]=utf8_encode($valor['anhomalla']);
	$data["ofertas_academica_fk"]=utf8_encode($valor['ofertas_academica_fk']);
	$data["telef"]=utf8_encode($valor['telef']);
	$data["correo"]=utf8_encode($valor['correo']);
	$data["ciudadsucursal"]=utf8_encode($valor['ciudadsucursal']);
	$data["sucursal"]=utf8_encode($valor['sucursal']);
	$data["nacionalidad"]=utf8_encode($valor['nacionalidad']);
	$data["idlistado_de_sucursales"]=utf8_encode($valor['idlistado_de_sucursales']);
	$data["categoria"]=utf8_encode($valor['categoria']);
	$data["idconvocatoriafk"]=utf8_encode($valor['idconvocatoriafk']);
	$data["estadoacademico"]=utf8_encode($valor['estadoacademico']);
	$data["idcaptadorfk"]=utf8_encode($valor['idcaptadorfk']);
	$data["cod_malla"]=utf8_encode($valor['cod_malla_fk']);
	
	
	}
	}
	
	return $data;
}


function obtener_datos_seminario($idmatriculacion,$idarancel){
	
	$data_=obtener_datos_del_matriculado($idmatriculacion);
	$curso=$data_["curso"];	
	$anho=$data_["anho"];	
	$ofertas_academica_fk=$data_["ofertas_academica_fk"];	
	$convocatoria=$data_["idconvocatoriafk"];	
	
	$sql_select= "Select  se.idseminarios, se.nombre, se.costo, se.curso, se.anho, se.idlistado_convocatoria_fk,   se.idlistado_ofertas_academica_fk, se.estado, lo.descripcion as carrera_name,  lc.nombre as convocatoria, se.idlistado_aranceles_fk, la.descripcion as arancelname
	from seminarios se inner join listado_ofertas_academica lo on lo.idlistado_ofertas_academica=se.idlistado_ofertas_academica_fk
	inner join listado_convocatoria lc on lc.idlistado_convocatoria=se.idlistado_convocatoria_fk
	inner join listado_aranceles la on la.idlistado_aranceles=se.idlistado_aranceles_fk
	where se.estado='Activo' and lo.idlistado_ofertas_academica = '".$ofertas_academica_fk."'  and  lc.idlistado_convocatoria = '".$convocatoria."'  and se.anho = '".$anho."' and se.curso = '".$curso."' and se.idlistado_aranceles_fk = '".$idarancel."' limit 1 ";
	$data["nombre"]="--";
	$data["costo"]="0";	
	$data["control_alumno"]="0";	
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idseminarios=utf8_encode($valor['idseminarios']);
	$nombre=utf8_encode($valor['nombre']);
	$costo=utf8_encode($valor['costo']);
	$data["nombre"]=$nombre;	
	$data["costo"]=$costo;	
	$sql_select= "Select iddetalles_seminarios
	from detalles_seminarios where idseminarios_fk='$idseminarios' and dmatriculacion_fk='$idmatriculacion' limit 1";
	$iddetalles_seminarios=query_select_atributo_return_($sql_select,"iddetalles_seminarios");
	if($iddetalles_seminarios==""){
	$data["control_alumno"]="0";	
	}else{
	$data["control_alumno"]="1";		
	}
	}
	}
	
	return $data;
}
function obtener_datos_del_matriculado($idmatriculacion){
	$data["idmatriculacion"]='';
	$data["iddatos_alumnos_fk"]='';
	$data["idofertas_disponibles_fk"]='';
	$data["ofertaacademicaname"]='';
	$data["documento"]='';
	$data["nombreapellido"]='';
	$data["curso"]='';
	$data["semestre"]='';
	$data["turno"]='';	
	$data["seccion"]='';	
	$data["anho"]='';	
	$data["estado"]='';	
	$data["anhomalla"]='';	
	$data["ofertas_academica_fk"]='';	
	$data["telef"]='';	
	$data["correo"]='';	
	$data["ciudadsucursal"]='';	
	$data["sucursal"]='';	
	$data["tipocarrera"]='';	
	$data["titulocarrera"]='';	
	$data["nacionalidad"]='';	
	$data["idlistado_de_sucursales"]='';	
	$data["categoria"]='';	
	$data["idconvocatoriafk"]='';	
	$data["cod_arancel_fk"]='';	
	$sql_select= "Select  mtr.idmatriculacion,oftr.semestre_anho, mtr.iddatos_alumnos_fk, mtr.idofertas_disponibles_fk,lto.descripcion as ofertaacademicaname,dta.documento, concat(dta.nombre,' ',dta.apellido) as nombreapellido, oftr.curso, oftr.semestre, oftr.turno, oftr.seccion, oftr.anho, mtr.estado,mtr.anhomalla, ltc.nombre as convocatoria, sc.nombre as sucursal, lcp.nombre as captadorname, mtr.estadoacademico, dta.telef, dta.correo, sc.ciudad as ciudadsucursal,oftr.ofertas_academica_fk,lto.tipo as tipocarrera, dta.nacionalidad,sc.idlistado_de_sucursales, oftr.categoria,oftr.idconvocatoriafk, oftr.cod_arancel_fk
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=oftr.ofertas_academica_fk
	inner join listado_convocatoria ltc on ltc.idlistado_convocatoria=oftr.idconvocatoriafk
	inner join listado_de_sucursales sc on sc.idlistado_de_sucursales=mtr.idsucursalesfk
	inner join listado_captador lcp on lcp.idlistado_captador=mtr.idcaptadorfk
	where mtr.estado='Activo' and mtr.idmatriculacion='$idmatriculacion' limit 1 ";
	
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$data["idmatriculacion"]=$valor['idmatriculacion'];
	$data["iddatos_alumnos_fk"]=$valor['iddatos_alumnos_fk'];
	$data["idofertas_disponibles_fk"]=$valor['idofertas_disponibles_fk'];
	$data["ofertaacademicaname"]=utf8_encode($valor['ofertaacademicaname']);
	$data["documento"]=utf8_encode($valor['documento']);
	$data["nombreapellido"]=utf8_encode($valor['nombreapellido']);
	$data["curso"]=utf8_encode($valor['curso']);
	$data["semestre"]=utf8_encode($valor['semestre']);
	$data["turno"]=utf8_encode($valor['turno']);
	$data["seccion"]=utf8_encode($valor['seccion']);
	$data["anho"]=utf8_encode($valor['anho']);
	$data["estado"]=utf8_encode($valor['estado']);
	$data["anhomalla"]=utf8_encode($valor['anhomalla']);
	$data["ofertas_academica_fk"]=utf8_encode($valor['ofertas_academica_fk']);
	$data["telef"]=utf8_encode($valor['telef']);
	$data["correo"]=utf8_encode($valor['correo']);
	$data["ciudadsucursal"]=utf8_encode($valor['ciudadsucursal']);
	$data["sucursal"]=utf8_encode($valor['sucursal']);
	$data["nacionalidad"]=utf8_encode($valor['nacionalidad']);
	$data["idlistado_de_sucursales"]=utf8_encode($valor['idlistado_de_sucursales']);
	$data["categoria"]=utf8_encode($valor['categoria']);
	$data["idconvocatoriafk"]=utf8_encode($valor['idconvocatoriafk']);	
	$data["cod_arancel_fk"]=utf8_encode($valor['cod_arancel_fk']);	
	}
	}
	return $data;
}
function control_vista_otros_aranceles($idlistadoarancel,$curso){
	$c="off";
	if($curso<4){
	if($idlistadoarancel=="23" || $idlistadoarancel=="20" || $idlistadoarancel=="22" || $idlistadoarancel=="55"){
	$c="ok";	
	}
	}else{
	$c="ok";
	}
	return $c;
}
function control_de_cuota_catedra($id_arancel,$idmatricula,$tipodescuento,$descuentoasignado){
	
	$totalpendiente=0;
	$totaldescuentoasignado=0;

	$data_=obtener_tipo_config_convalidacion($idmatricula,$id_arancel);
	$tipo_configuracion=utf8_encode($data_['tipo_configuracion']);

	if($tipo_configuracion=="CONFIG. ARANCEL"){
	$sql_select= "Select total from aranceles where idaranceles='$id_arancel' and estado='Activo' limit 1 ";
	$total_arancel=query_select_atributo_return_($sql_select,"total");		
	$total_pagado_=buscar_total_pagado_($idmatricula,$id_arancel);	
	$montodescuento=0;
	if($tipodescuento!=""){
	$tipodescuento=$tipodescuento;
	$descuentoasignado=$descuentoasignado;
	if($tipodescuento=="Porcentaje"){
	if($descuentoasignado>0){
	$montodescuento=($total_arancel*$descuentoasignado)/100;
	$descuentoasignado=$montodescuento;
	$total_arancel=$total_arancel-$montodescuento;
	}
	}	
	if($tipodescuento=="Efectivo"){
	$total_arancel=$total_arancel-$descuentoasignado;
	}	
	}


	$totaldescuentoasignado=$montodescuento;
	$totalpendiente=$total_arancel-$total_pagado_;


	
	}else{


	if($tipodescuento!=""){
	$controldescuento="ok";
	}else{
	$controldescuento="no";	
	}
	$controlcursodescuento="";
	$totaldescuentoasignado="0";

	
	$sql_select= "Select mll.horatotal as horaasignada,ca.idcuotas_asignada_malla, ca.idmalla_fk, ca.idaranceles_fk, ca.nro_cuota, ar.monto, lc.descripcion as catedra, ca.costo
	from cuotas_asignada_malla ca inner join aranceles ar on ar.idaranceles=ca.idaranceles_fk
	inner join malla mll on mll.idmalla=ca.idmalla_fk
	inner join listado_catedras lc on mll.idlistado_catedras_fk=lc.idlistado_catedras 	
	where ca.estado='Activo' and ca.idaranceles_fk='$id_arancel' order by CAST(nro_cuota AS UNSIGNED) asc ";
	
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
		
	$idcuotas_asignada_malla=utf8_encode($valor['idcuotas_asignada_malla']);
	$idmalla_fk=utf8_encode($valor['idmalla_fk']);
	$idaranceles_fk=utf8_encode($valor['idaranceles_fk']);
	$monto=utf8_encode($valor['monto']);
	$nro_cuota=utf8_encode($valor['nro_cuota']);
	$titulomalla=utf8_encode($valor['catedra']);
	$horaasignada=utf8_encode($valor['horaasignada']);
	$costo_arancel=utf8_encode($valor['costo']);
	$montodescuento=0;
	if($tipodescuento=="Porcentaje"){
	if($descuentoasignado>0){
	$montodescuento=($costo_arancel*$descuentoasignado)/100;
	$costo_arancel=$costo_arancel-$montodescuento;
	}
	}
	
	$totaldescuentoasignado=$totaldescuentoasignado+$montodescuento;
	
	$query_="Select mll.horatotal as horatotalasignada
	from detalles_asignatura_matriculacion dm inner join malla mll on mll.idmalla=dm.idmalla_fk
	where dm.estado='Activo' and dm.idmatriculacion_fk='$idmatricula' and dm.idmalla_fk='$idmalla_fk' "; 
	$controlasignacion=query_select_atributo_return_($query_,"horatotalasignada");
	if($controlasignacion!=""){
	
	$query_="Select sum(sb.monto) as totalapagado
	from detalles_normalizacion_catedra_cuota sb inner join normalizacionpagos nm on nm.idnormalizacionpagos=sb.idnormalizacionpagosfk 
	where nm.estado='Activo' and nm.idmatriculacion_fk='$idmatricula' and sb.idcuotas_asignada_malla_fk='$idcuotas_asignada_malla'  "; 	
	$totalapagadonormalizacion=query_select_atributo_return_($query_,"totalapagado");	
		
	$query_="Select sum(sb.monto) as totalapagado
	from sub_detalla_cuota_cobranza sb inner join detalle_cobranza dt on dt.iddetalle_cobranza=sb.iddetalle_cobranza_fk 
	inner join cobranzas cr on cr.idcobranzas=dt.idcobranzas_fk
	where idcuotas_asignada_malla_fk='$idcuotas_asignada_malla' and dt.estado='Activo' and cr.estado='Activo' and cr.idmatriculacion_fk='$idmatricula' "; 
	$totalapagadofacturacion=query_select_atributo_return_($query_,"totalapagado");	
	
	$totalapagado=$totalapagadonormalizacion+$totalapagadofacturacion;
	
	$pendiente=$costo_arancel-$totalapagado;
	if($pendiente>0){
	$totalpendiente=$totalpendiente+$pendiente;		
	}
	}
	
	}
	}

	}
	$datacuota["saldo"]=$totalpendiente;
	$datacuota["totaldescuento"]=$totaldescuentoasignado;
	return $datacuota;	
}

function obtener_tipo_config_convalidacion($idmatriculacion_fk,$idaranceles_fk){
	$sql_select= "Select tipo_configuracion
	from configuracion_costo_arancel_convalidado where idmatriculacion_fk='$idmatriculacion_fk' and idaranceles_fk='$idaranceles_fk' ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	$data_["tipo_configuracion"]="";	
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$tipo_configuracion=utf8_encode($valor['tipo_configuracion']);
	$data_["tipo_configuracion"]=$tipo_configuracion;	
	}
	}	
	return $data_;
}

function obtener_costo_cuota_catedra($idarancel,$idmatricula){
	$totalcostosnoasignado=0;
	$sql_select= "Select mll.horatotal as horaasignada,ca.idcuotas_asignada_malla, ca.idmalla_fk, ca.idaranceles_fk, ca.nro_cuota, ar.monto, lc.descripcion as catedra, ca.costo
	from cuotas_asignada_malla ca inner join aranceles ar on ar.idaranceles=ca.idaranceles_fk
	inner join malla mll on mll.idmalla=ca.idmalla_fk
	inner join listado_catedras lc on mll.idlistado_catedras_fk=lc.idlistado_catedras 	
	where ca.estado='Activo' and ca.idaranceles_fk='$idarancel' order by CAST(nro_cuota AS UNSIGNED) asc ";
	
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idcuotas_asignada_malla=utf8_encode($valor['idcuotas_asignada_malla']);
	$idmalla_fk=utf8_encode($valor['idmalla_fk']);
	$idaranceles_fk=utf8_encode($valor['idaranceles_fk']);
	$monto=utf8_encode($valor['monto']);
	$nro_cuota=utf8_encode($valor['nro_cuota']);
	$titulomalla=utf8_encode($valor['catedra']);
	$horaasignada=utf8_encode($valor['horaasignada']);
	$costo_arancel=utf8_encode($valor['costo']);
	
	
	$query_="Select mll.horatotal as horatotalasignada
	from detalles_asignatura_matriculacion dm inner join malla mll on mll.idmalla=dm.idmalla_fk
	where dm.estado='Activo' and dm.idmatriculacion_fk='$idmatricula' and dm.idmalla_fk='$idmalla_fk' "; 
	$controlasignacion=query_select_atributo_return_($query_,"horatotalasignada");
	if($controlasignacion!=""){
	$totalcostosnoasignado=$totalcostosnoasignado+$costo_arancel;
	}	
	}
	}
	
	return $totalcostosnoasignado;
}
function buscar_total_pagado_($idmatriculacion_fk,$idaranceles_fk){
	$pagado_facturacion='0';
	$sql_select= "Select sum(dt.total) as pagado
	from cobranzas cr inner join detalle_cobranza dt on dt.idcobranzas_fk=cr.idcobranzas
	where cr.estado='Activo' and dt.estado='Activo'  and cr.nrofactura!=''  and  cr.idmatriculacion_fk='$idmatriculacion_fk' and dt.idaranceles_fk='$idaranceles_fk' ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$pagado_facturacion=$valor['pagado'];
	}
	}
	date_default_timezone_set('America/Asuncion');  
	$fechavencimiento = date('Y-m-d H:i:sa', time()); 
	$pagado_pagopar='0';
	
	$sql_select= "Select dt.iddetalle_cobranza
	from cobranzas cr inner join detalle_cobranza dt on dt.idcobranzas_fk=cr.idcobranzas
	where cr.estado='Activo' and dt.estado='Activo' and  cr.idmatriculacion_fk='$idmatriculacion_fk' and dt.idaranceles_fk='$idaranceles_fk' ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $totalnormalizacion=0;
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$iddetalle_cobranza=$valor['iddetalle_cobranza'];
	$sql_select= "Select sum(monto) as totalnormalizacion from normalizacionpagos where estado='Activo' and iddetalle_cobranza_fk='$iddetalle_cobranza'  limit 1";
	$n=query_select_atributo_return_($sql_select,"totalnormalizacion");
	$totalnormalizacion=$totalnormalizacion+$n;
	}
	}
	$pagado_facturacion=$pagado_facturacion-$totalnormalizacion;
	
	$normalizacion=obtener_normalizacion_pagos( $idmatriculacion_fk, $idaranceles_fk);
	
	$pagado=$pagado_pagopar+$pagado_facturacion+$normalizacion;
	return $pagado;
}
function buscar_catedras($ofertas_academica_fk,$anho,$curso,$semestre,$idmatriculacion_fk,$idArancelCobranzaFk,$anhomalla,$idConvocatoria){
	
	$pagina="";
	$sql_select= "Select  lc.idlistado_catedras,lc.codigo, lc.descripcion, lto.descripcion as carrera_name, mll.idmalla, mll.idlistado_catedras_fk, mll.anho, mll.curso, mll.semestre, mll.estado, mll.idconvocatoriafk
	from listado_catedras lc inner join malla mll on mll.idlistado_catedras_fk=lc.idlistado_catedras 
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=mll.ofertas_academica_fk
	where mll.estado='Activo' and mll.ofertas_academica_fk='$ofertas_academica_fk' and mll.anho='$anho' and mll.curso='$curso' and  mll.semestre='$semestre' and  mll.anhomalla='$anhomalla' and  mll.idconvocatoriafk='$idConvocatoria' order by  mll.anho, mll.curso, mll.semestre, lc.descripcion asc ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	$pagina= Array();
	$i=0;
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	
	$idlistado_catedras=$valor['idlistado_catedras'];
	$descripcion=utf8_encode($valor['descripcion']);
	$ctrl=buscar_derecho_examen_pagado($idmatriculacion_fk,$idArancelCobranzaFk,$idlistado_catedras);
	$paginacomb="--";
	if($ctrl=="0"){
	$pagina[$i]= ["codigo" =>$idlistado_catedras,"materia" =>$descripcion ];
	$i=$i+1;
	}
	}
	}else{
	$pagina[$i]= ["codigo" =>"","materia" =>"" ];
	$i=0;	
	}
	$pagina[1000]=$i;
	return $pagina;
}
function buscar_derecho_examen_pagado($idmatriculacion_fk,$idaranceles_fk,$cod_ext){
	$pagado='0';
	$sql_select= "Select dt.total
	from cobranzas cr inner join detalle_cobranza dt on dt.idcobranzas_fk=cr.idcobranzas
	inner join sub_detalle_cobranza sb on sb.iddetalle_cobranza_fk=dt.iddetalle_cobranza
	where cr.estado='Activo' and dt.estado='Activo' and  cr.idmatriculacion_fk='$idmatriculacion_fk' and dt.idaranceles_fk='$idaranceles_fk' and sb.cod_ext='$cod_ext' limit 1 ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$pagado=$valor['total'];
	if($pagado>0){
	$pagado="1";
	}else{
	$pagado="0";
	}
	}
	}
	
	return $pagado;
}
function obtener_normalizacion_pagos( $idmatricula, $idarancel){
	$totalnormalizacion='0';
	$sql_select="Select sum(np.monto) as normalizacion
	from normalizacionpagos np 
	 where np.estado='Activo' and np.idmatriculacion_fk='$idmatricula' and np.idaranceles_fk='$idarancel' limit 1 ";
	$result=query_select_($sql_select);
	$valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$totalnormalizacion=utf8_encode($valor['normalizacion']);
	}
	}
	return $totalnormalizacion;
}


verificar($operacion);
?>