<?php
$operacion = $_POST['funt'];
$operacion = utf8_decode($operacion);


//cargar achivos importantes
require("conexion.php");
include("verificar_navegador.php");
include("insert_update_delete.php");
include("query_select.php");
include("finish.php");
include("control_de_variables.php");
include("ws-code100.php");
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
	if($operacion=="facturas_confirmadas")
	{
	$codcarrera=$_POST['codcarrera'];
    $codcarrera = utf8_decode($codcarrera);
	preparar_variables($codcarrera);
	facturas_confirmadas($user,$codcarrera);
	}
	if($operacion=="facturas_normalizadas")
	{
	$codcarrera=$_POST['codcarrera'];
    $codcarrera = utf8_decode($codcarrera);
	preparar_variables($codcarrera);
	facturas_normalizadas($user,$codcarrera);
	}
	if($operacion=="pendiente_de_confirmar_factura")
	{
	$codcarrera=$_POST['codcarrera'];
    $codcarrera = utf8_decode($codcarrera);
	preparar_variables($codcarrera);
	pendiente_de_confirmar_factura($user,$codcarrera);
	}
	if($operacion=="pendiente_a_confirmar_pagos")
	{
	$codcarrera=$_POST['codcarrera'];
    $codcarrera = utf8_decode($codcarrera);
	preparar_variables($codcarrera);
	pendiente_a_confirmar_pagos($user,$codcarrera);
	}
	if($operacion=="obtener_factura_pdf")
	{
	$idcobranzas=$_POST['idcobranzas'];
    $idcobranzas = utf8_decode($idcobranzas);
	preparar_variables($idcobranzas);
	obtener_factura_pdf($idcobranzas);
	}
	
}

function facturas_confirmadas($id_alumnos,$idlistado_ofertas_academica)
{
	$pagina="";
	$sql_select= "Select  mtr.idsucursalesfk, cr.idcobranzas, cr.nro_recibo, cr.nrofactura, cr.fecha, cr.tipofacturacion, cr.estado, dta.documento, concat (dta.nombre,' ',dta.apellido) as alumno,lto.descripcion as carrera, oft.curso, oft.semestre, oft.anho ,mtr.idmatriculacion ,lto.idlistado_ofertas_academica , mtr.idofertas_disponibles_fk  ,mtr.iddatos_alumnos_fk, DATE_FORMAT(cr.fecha, '%m')as mesfactura, DATE_FORMAT(cr.fecha, '%Y') as anhofactura, DATE_FORMAT(cr.fecha, '%d') as diafactura, sc.nombre as sucursal, cr.tipopago, cr.total
	from  cobranzas cr inner join matriculacion mtr on mtr.idmatriculacion=cr.idmatriculacion_fk 
	inner join datos_alumnos dta on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk 
	inner join ofertas_academicas_disponibles oft on oft.idofertas_disponibles=mtr.idofertas_disponibles_fk 
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=oft.ofertas_academica_fk 
	inner join listado_de_sucursales sc on sc.idlistado_de_sucursales=mtr.idsucursalesfk
	where cr.estado='Activo' and mtr.estado='Activo' and cr.nrofactura!='' and dta.iddatos_alumnos='$id_alumnos' and  lto.idlistado_ofertas_academica='$idlistado_ofertas_academica'  order by lto.idlistado_ofertas_academica,oft.anho,oft.curso,oft.semestre,cr.fecha desc  ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	$totalpagado=0;
	$controlanho="";
	$styleName="tableRegistroSearch";
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	
	$idcobranzas=$valor['idcobranzas'];
	$nro_recibo=utf8_encode($valor['nro_recibo']);
	$nrofactura=utf8_encode($valor['nrofactura']);
	$fecha=utf8_encode($valor['fecha']);
	$tipofacturacion=utf8_encode($valor['tipofacturacion']);
	$estado=utf8_encode($valor['estado']);
	$documento=utf8_encode($valor['documento']);
	$alumno=utf8_encode($valor['alumno']);
	$carrera=utf8_encode($valor['carrera']);
	$curso=utf8_encode($valor['curso']);
	$semestre=utf8_encode($valor['semestre']);
	$anho=utf8_encode($valor['anho']);
	$idmatriculacion=utf8_encode($valor['idmatriculacion']);
	$idofertas_disponibles_fk=utf8_encode($valor['idofertas_disponibles_fk']);
	$idlistado_ofertas_academica=utf8_encode($valor['idlistado_ofertas_academica']);
	$iddatos_alumnos_fk=utf8_encode($valor['iddatos_alumnos_fk']);
	$mesfactura=utf8_encode($valor['mesfactura']);
	$anhofactura=utf8_encode($valor['anhofactura']);
	$diafactura=utf8_encode($valor['diafactura']);
	$sucursal=utf8_encode($valor['sucursal']);
	$tipopago=utf8_encode($valor['tipopago']);
	$total=utf8_encode($valor['total']);
	$idsucursalesfk=utf8_encode($valor['idsucursalesfk']);
	$sql_select="Select id_sucursales_fk from restrincion_de_sucursales where id_sucursales_fk='$idsucursalesfk' limit 1";
	$ctrlcarreras=obtener_ultima_id($sql_select,"id_sucursales_fk");
	if($ctrlcarreras==""){
	$ptituloanho="";
	if($controlanho!=$anho){
	$ptituloanho="<p class='ptitulohistorialpago6'>Año: ".$anho."</p>";
	$controlanho=$anho;
	}
	$tituloarancel=buscar_detalles_factura($idcobranzas);
	$img_="-";
	if($tipofacturacion=="Factura Electronica"){
	$sql_control= "Select idfacturacion_electronica
	from facturacion_electronica where idcobranzas_fk='$idcobranzas' and estado='Activo' and proceso='Aprobado' order by idfacturacion_electronica desc limit 1";
	$idfacturaelectronica=query_select_atributo_return_($sql_control,"idfacturacion_electronica");	
	if($idfacturaelectronica!=""){
	$img_="<img onclick='generar_pdf_factura(this)' id='$idcobranzas'class='imghistorialpagos2' src='../ms/src/descargar.png' />";
	}else{
	$img_="<img class='imghistorialpagos2' style='background-color: #ccc;' src='../ms/src/descargar.png' />";
	}
	}
	if($tipofacturacion=="Factura Fisica"){
	$img_="-";
	}
	$pagina.=$ptituloanho."<div class='divhistorialpagos3'>
	<div style='width:100%' ><p class='ptitulohistorialpago7'>".$nrofactura."</p></div>
	<div class='divhistorialpagos4'>
	<div style='width:70%'><p class='ptitulohistorialpago4'>".$tituloarancel."</p></div>
	<div style='width:30%'><p class='ptitulohistorialpago5'>".number_format($total,'0',',','.')." Gs.</p></div>
	<div>".$img_."</div>
	</div>
	</div>";
	
	$totalpagado=$totalpagado+$total;
	}
	}
	}
	
	$message =array("1" => "exito","2" => $pagina,"3" => 1,"4" => $nroRegistro,"5" => number_format($totalpagado,'0',',','.'));
	exit_($message);
}

function pendiente_de_confirmar_factura($id_alumnos,$idlistado_ofertas_academica)
{
	$pagina="";
	$sql_select= "Select  mtr.idsucursalesfk,cr.idcobranzas, cr.nro_recibo, cr.nrofactura, cr.fecha, cr.tipofacturacion, cr.estado, dta.documento, concat (dta.nombre,' ',dta.apellido) as alumno,lto.descripcion as carrera, oft.curso, oft.semestre, oft.anho ,mtr.idmatriculacion ,lto.idlistado_ofertas_academica , mtr.idofertas_disponibles_fk  ,mtr.iddatos_alumnos_fk, DATE_FORMAT(cr.fecha, '%m')as mesfactura, DATE_FORMAT(cr.fecha, '%Y') as anhofactura, DATE_FORMAT(cr.fecha, '%d') as diafactura, sc.nombre as sucursal, cr.tipopago, cr.total
	from  cobranzas cr inner join matriculacion mtr on mtr.idmatriculacion=cr.idmatriculacion_fk 
	inner join datos_alumnos dta on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk 
	inner join ofertas_academicas_disponibles oft on oft.idofertas_disponibles=mtr.idofertas_disponibles_fk 
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=oft.ofertas_academica_fk 
	inner join listado_de_sucursales sc on sc.idlistado_de_sucursales=mtr.idsucursalesfk
	where cr.estado='Activo' and mtr.estado='Activo' and cr.nrofactura='' and dta.iddatos_alumnos='$id_alumnos' and  lto.idlistado_ofertas_academica='$idlistado_ofertas_academica'  order by lto.idlistado_ofertas_academica,oft.anho,oft.curso,oft.semestre,cr.fecha desc  ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	$totalpagado=0;
	$controlanho="";
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	
	$idcobranzas=$valor['idcobranzas'];
	$nro_recibo=utf8_encode($valor['nro_recibo']);
	$nrofactura=utf8_encode($valor['nrofactura']);
	$fecha=utf8_encode($valor['fecha']);
	$tipofacturacion=utf8_encode($valor['tipofacturacion']);
	$estado=utf8_encode($valor['estado']);
	$documento=utf8_encode($valor['documento']);
	$alumno=utf8_encode($valor['alumno']);
	$carrera=utf8_encode($valor['carrera']);
	$curso=utf8_encode($valor['curso']);
	$semestre=utf8_encode($valor['semestre']);
	$anho=utf8_encode($valor['anho']);
	$idmatriculacion=utf8_encode($valor['idmatriculacion']);
	$idofertas_disponibles_fk=utf8_encode($valor['idofertas_disponibles_fk']);
	$idlistado_ofertas_academica=utf8_encode($valor['idlistado_ofertas_academica']);
	$iddatos_alumnos_fk=utf8_encode($valor['iddatos_alumnos_fk']);
	$mesfactura=utf8_encode($valor['mesfactura']);
	$anhofactura=utf8_encode($valor['anhofactura']);
	$diafactura=utf8_encode($valor['diafactura']);
	$sucursal=utf8_encode($valor['sucursal']);
	$tipopago=utf8_encode($valor['tipopago']);
	$total=utf8_encode($valor['total']);
	$idsucursalesfk=utf8_encode($valor['idsucursalesfk']);
	$sql_select="Select id_sucursales_fk from restrincion_de_sucursales where id_sucursales_fk='$idsucursalesfk' limit 1";
	$ctrlcarreras=obtener_ultima_id($sql_select,"id_sucursales_fk");
	if($ctrlcarreras==""){
	$ptituloanho="";
	if($controlanho!=$anho){
	$ptituloanho="<p class='ptitulohistorialpago6'>Año: ".$anho."</p>";
	$controlanho=$anho;
	}
	$tituloarancel=buscar_detalles_factura($idcobranzas);

	$img_="-";
	
	$pagina.=$ptituloanho."<div class='divhistorialpagos3'>
	<div style='width:100%' ><p class='ptitulohistorialpago7'>".$nrofactura."</p></div>
	<div class='divhistorialpagos4'>
	<div style='width:70%'><p class='ptitulohistorialpago4'>".$tituloarancel."</p></div>
	<div style='width:30%'><p class='ptitulohistorialpago5'>".number_format($total,'0',',','.')." Gs.</p></div>
	<div>".$img_."</div>
	</div>
	</div>";
	
	$totalpagado=$totalpagado+$total;
	}
	}
	}
	

	
	$message =array("1" => "exito","2" => $pagina,"3" => 1,"4" => $nroRegistro,"5" => number_format($totalpagado,'0',',','.'));
	exit_($message);
}

function pendiente_a_confirmar_pagos($id_alumnos,$idlistado_ofertas_academica)
{
	$pagina="";
	$sql_select="Select mtr.idsucursalesfk, op.metodopago, op.idorden_pedido_pago_par, op.fecha, op.estado_registro, op.estado_pedido, op.total, op.descripcion, op.hash_, op.idmatriculacionfk, op.idarancelesfk, op.idpedidopagopar , oftr.semestre_anho, lto.descripcion as ofertaacademicaname,dta.documento, concat(dta.nombre,' ',dta.apellido) as nombreapellido, oftr.curso, oftr.semestre, oftr.turno, oftr.seccion, oftr.anho, ltc.nombre as convocatoria, sc.nombre as sucursal, lcp.nombre as captadorname, mtr.estadoacademico, dta.telef, dta.correo,oftr.ofertas_academica_fk,lto.tipo as tipocarrera, oftr.categoria, op.estado_pago, op.comision,op.monto, op.descuentoaplicado, dta.ruc_ext, dta.razo_ext , dta.tipocontribuyente, sc.tipo_facturacion
	from orden_pedido_pago_par op inner join matriculacion mtr on mtr.idmatriculacion=op.idmatriculacionfk
	inner join aranceles ar on ar.idaranceles=op.idarancelesfk
	inner join  datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=oftr.ofertas_academica_fk
	inner join listado_convocatoria ltc on ltc.idlistado_convocatoria=oftr.idconvocatoriafk
	inner join listado_de_sucursales sc on sc.idlistado_de_sucursales=mtr.idsucursalesfk
	inner join listado_captador lcp on lcp.idlistado_captador=mtr.idcaptadorfk 
	where op.estado_registro='Activo'  and  dta.iddatos_alumnos='$id_alumnos' and  lto.idlistado_ofertas_academica='$idlistado_ofertas_academica' and op.estado_pago='Pendiente' and op.estado_pedido='Pendiente' order by op.fecha asc ";
	$result=query_select_($sql_select);
	$valor= mysqli_num_rows($result);
	$nroRegistro= $valor;
	$totalpagado=0;
	$ptitulotipo="<p class='ptitulohistorialpago6'>Pagos por PagoPar</p>";
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idorden_pedido_pago_par=utf8_encode($valor['idorden_pedido_pago_par']);
	$fecha=utf8_encode($valor['fecha']);
	$estado_registro=utf8_encode($valor['estado_registro']);
	$estado_pedido=utf8_encode($valor['estado_pedido']);
	$total=utf8_encode($valor['total']);
	$descripcion=utf8_encode($valor['descripcion']);
	$hash_=utf8_encode($valor['hash_']);
	$idmatriculacionfk=utf8_encode($valor['idmatriculacionfk']);
	$idarancelesfk=utf8_encode($valor['idarancelesfk']);
	$semestre_anho=utf8_encode($valor['semestre_anho']);
	$ofertaacademicaname=utf8_encode($valor['ofertaacademicaname']);
	$documento=utf8_encode($valor['documento']);
	$nombreapellido=utf8_encode($valor['nombreapellido']);
	$curso=utf8_encode($valor['curso']);
	$semestre=utf8_encode($valor['semestre']);
	$turno=utf8_encode($valor['turno']);
	$seccion=utf8_encode($valor['seccion']);
	$anho=utf8_encode($valor['anho']);
	$convocatoria=utf8_encode($valor['convocatoria']);
	$sucursal=utf8_encode($valor['sucursal']);
	$captadorname=utf8_encode($valor['captadorname']);
	$estadoacademico=utf8_encode($valor['estadoacademico']);
	$telef=utf8_encode($valor['telef']);
	$correo=utf8_encode($valor['correo']);
	$ofertas_academica_fk=utf8_encode($valor['ofertas_academica_fk']);
	$categoria=utf8_encode($valor['tipocarrera']);
	$tipocarrera=utf8_encode($valor['categoria']);
	$idpedidopagopar=utf8_encode($valor['idpedidopagopar']);
	$estado_pago=utf8_encode($valor['estado_pago']);
	$comision=utf8_encode($valor['comision']);
	$monto=utf8_encode($valor['monto']);
	$descuentoaplicado=utf8_encode($valor['descuentoaplicado']);
	$ruc_ext=utf8_encode($valor['ruc_ext']);
	$razo_ext=utf8_encode($valor['razo_ext']);
	$tipocontribuyente=utf8_encode($valor['tipocontribuyente']);
	$tipo_facturacion=utf8_encode($valor['tipo_facturacion']);
	$metodopago=utf8_encode($valor['metodopago']);
	$idsucursalesfk=utf8_encode($valor['idsucursalesfk']);
	$sql_select="Select id_sucursales_fk from restrincion_de_sucursales where id_sucursales_fk='$idsucursalesfk' limit 1";
	$ctrlcarreras=obtener_ultima_id($sql_select,"id_sucursales_fk");
	if($ctrlcarreras==""){
	$tituloarancel=$descripcion;
	$img_="-";	
	$pagina.=$ptitulotipo."<div class='divhistorialpagos3'>
	<div style='width:100%' ><p class='ptitulohistorialpago7'>".$metodopago."</p></div>
	<div class='divhistorialpagos4'>
	<div style='width:70%'><p class='ptitulohistorialpago4'>".$tituloarancel."</p></div>
	<div style='width:30%'><p class='ptitulohistorialpago5'>".number_format($monto,'0',',','.')." Gs.</p></div>
	<div>".$img_."</div>
	</div>
	</div>";

	$ptitulotipo="";
	$totalpagado=$totalpagado+$monto;
	}
	}
	}
	
	$sql_select="Select  mtr.idsucursalesfk, pr.idaranceles_fk,pr.idhistorial_pago_practipago, mtr.idmatriculacion,oftr.semestre_anho, mtr.iddatos_alumnos_fk, mtr.idofertas_disponibles_fk,lto.descripcion as ofertaacademicaname,  dta.documento, concat(dta.nombre,' ',dta.apellido) as nombreapellido, oftr.curso, oftr.semestre, oftr.turno, oftr.seccion, oftr.anho, ltc.nombre as convocatoria, sc.nombre as sucursal, lcp.nombre as captadorname,  pr.descuento, mtr.estadoacademico ,oftr.idconvocatoriafk,oftr.categoria,oftr.ofertas_academica_fk,
	 pr.trx, pr.fecha, pr.monto, pr.detalles, pr.estado_proceso,pr.estado,
	IFNULL((Select descripcion from listado_catedras where idlistado_catedras=pr.cod_fk_1),'') as catedra, dta.ruc_ext, dta.razo_ext , dta.tipocontribuyente, sc.tipo_facturacion
	from historial_pago_practipago pr inner join matriculacion mtr on mtr.idmatriculacion=pr.idmatriculacion_fk
	inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=oftr.ofertas_academica_fk
	inner join listado_convocatoria ltc on ltc.idlistado_convocatoria=oftr.idconvocatoriafk
	inner join listado_de_sucursales sc on sc.idlistado_de_sucursales=mtr.idsucursalesfk
	inner join listado_captador lcp on lcp.idlistado_captador=mtr.idcaptadorfk
	where pr.estado = 'Activo' and pr.estado_proceso='Pendiente' and dta.iddatos_alumnos='$id_alumnos' and  lto.idlistado_ofertas_academica='$idlistado_ofertas_academica'  order by pr.fecha asc ";
	$result=query_select_($sql_select);
	$valor= mysqli_num_rows($result);
	$nroRegistro= $valor;
	$ptitulotipo="<p class='ptitulohistorialpago6'>Pagos por Practipago</p>";
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idhistorial_pago_practipago=utf8_encode($valor['idhistorial_pago_practipago']);
	$idmatriculacion=utf8_encode($valor['idmatriculacion']);
	$semestre_anho=utf8_encode($valor['semestre_anho']);
	$iddatos_alumnos_fk=utf8_encode($valor['iddatos_alumnos_fk']);
	$idofertas_disponibles_fk=utf8_encode($valor['idofertas_disponibles_fk']);
	$ofertaacademicaname=utf8_encode($valor['ofertaacademicaname']);
	$documento=utf8_encode($valor['documento']);
	$nombreapellido=utf8_encode($valor['nombreapellido']);
	$curso=utf8_encode($valor['curso']);
	$semestre=utf8_encode($valor['semestre']);
	$turno=utf8_encode($valor['turno']);
	$seccion=utf8_encode($valor['seccion']);
	$anho=utf8_encode($valor['anho']);
	$fecha=utf8_encode($valor['fecha']);
	$monto=utf8_encode($valor['monto']);
	$detalles=utf8_encode($valor['detalles']);
	$estado_proceso=utf8_encode($valor['estado_proceso']);
	$trx=utf8_encode($valor['trx']);
	$catedra=utf8_encode($valor['catedra']);
	$estado=utf8_encode($valor['estado']);
	$idaranceles_fk=utf8_encode($valor['idaranceles_fk']);
	$descuento=utf8_encode($valor['descuento']);
	$ruc_ext=utf8_encode($valor['ruc_ext']);
	$razo_ext=utf8_encode($valor['razo_ext']);
	$tipocontribuyente=utf8_encode($valor['tipocontribuyente']);
	$tipo_facturacion=utf8_encode($valor['tipo_facturacion']);
	$idsucursalesfk=utf8_encode($valor['idsucursalesfk']);
	$sql_select="Select id_sucursales_fk from restrincion_de_sucursales where id_sucursales_fk='$idsucursalesfk' limit 1";
	$ctrlcarreras=obtener_ultima_id($sql_select,"id_sucursales_fk");
	if($ctrlcarreras==""){
	if($catedra!=""){
	$detalles.=" - ".$catedra;
	}
	
	if($detalles==""){
	$query_="Select ls.descripcion as arancel_name
	from aranceles ar inner join listado_aranceles ls on ls.idlistado_aranceles=ar.idlistado_aranceles_fk
	where ar.idaranceles='$idaranceles_fk' limit 1";
	$detalles=query_select_atributo_return_($query_,"arancel_name");
	}

	$tituloarancel=$detalles;
	$img_="-";

	$pagina.=$ptitulotipo."<div class='divhistorialpagos3'>
	<div style='width:100%' ><p class='ptitulohistorialpago7'>".$trx."</p></div>
	<div class='divhistorialpagos4'>
	<div style='width:70%'><p class='ptitulohistorialpago4'>".$tituloarancel."</p></div>
	<div style='width:30%'><p class='ptitulohistorialpago5'>".number_format($monto,'0',',','.')." Gs.</p></div>
	<div>".$img_."</div>
	</div>
	</div>";
	$ptitulotipo="";
	$totalpagado=$totalpagado+$monto;
	}
	}
	}
	
	$message =array("1" => "exito","2" => $pagina,"3" => 1,"4" => $nroRegistro,"5" => number_format($totalpagado,'0',',','.'));
	exit_($message);
}

function facturas_normalizadas($id_alumnos,$idlistado_ofertas_academica)
{
	$pagina='';
	$sql_select="Select mtr.idsucursalesfk,cr.idcobranzas,np.idnormalizacionpagos, np.idaranceles_fk, np.idmatriculacion_fk ,np.iddetalle_cobranza_fk ,dta.documento, concat(dta.nombre,' ',dta.apellido) as nombreapellido, oftr.curso, oftr.semestre, oftr.anho, lto.descripcion as ofertaacademicaname , cr.nrofactura, dc.descripcion as arancel_name, np.monto, dc.descripcion as arancel_cobranza,dc.total,
	DATE_FORMAT(np.fechainser, '%m')as mesnorma,DATE_FORMAT(np.fechainser, '%Y') as anhonorma,DATE_FORMAT(np.fechainser, '%d') as dianorma, cr.fecha, cr.nro_recibo, cr.nrofactura,cr.tipofacturacion
	from normalizacionpagos np inner join detalle_cobranza dc on dc.iddetalle_cobranza=np.iddetalle_cobranza_fk
	inner join cobranzas cr on  dc.idcobranzas_fk=cr.idcobranzas
	inner join aranceles ar on ar.idaranceles=np.idaranceles_fk
	inner join listado_aranceles lt on lt.idlistado_aranceles=ar.idlistado_aranceles_fk
	inner join matriculacion mtr on mtr.idmatriculacion=np.idmatriculacion_fk
	inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=oftr.ofertas_academica_fk
	where np.estado='Activo' and cr.nrofactura!='' and dta.iddatos_alumnos='$id_alumnos' and  lto.idlistado_ofertas_academica='$idlistado_ofertas_academica' order by  np.fechainser desc ";
	$result=query_select_($sql_select);
	$valor= mysqli_num_rows($result);
	$nroRegistro= $valor;
	$totalpagado=0;
	$ptituloanho="";
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idnormalizacionpagos=utf8_encode($valor['idnormalizacionpagos']);
	$idaranceles_fk=utf8_encode($valor['idaranceles_fk']);
	$idmatriculacion_fk=utf8_encode($valor['idmatriculacion_fk']);
	$iddetalle_cobranza_fk=utf8_encode($valor['iddetalle_cobranza_fk']);
	$documento=utf8_encode($valor['documento']);
	$nombreapellido=utf8_encode($valor['nombreapellido']);
	$curso=utf8_encode($valor['curso']);
	$semestre=utf8_encode($valor['semestre']);
	$anho=utf8_encode($valor['anho']);
	$ofertaacademicaname=utf8_encode($valor['ofertaacademicaname']);
	$nrofactura=utf8_encode($valor['nrofactura']);
	$arancel_name=utf8_encode($valor['arancel_name']);
	$monto=utf8_encode($valor['monto']);
	$arancel_cobranza=utf8_encode($valor['arancel_cobranza']);
	$total=utf8_encode($valor['total']);
	$nro_recibo=utf8_encode($valor['nro_recibo']);
	$dianorma=utf8_encode($valor['dianorma']);
	$mesnorma=utf8_encode($valor['mesnorma']);
	$anhonorma=utf8_encode($valor['anhonorma']);
	$idcobranzas=utf8_encode($valor['idcobranzas']);
	$fecha=utf8_encode($valor['fecha']);
	$tipofacturacion=utf8_encode($valor['tipofacturacion']);
	$idsucursalesfk=utf8_encode($valor['idsucursalesfk']);
	$sql_select="Select id_sucursales_fk from restrincion_de_sucursales where id_sucursales_fk='$idsucursalesfk' limit 1";
	$ctrlcarreras=obtener_ultima_id($sql_select,"id_sucursales_fk");
	if($ctrlcarreras==""){
	$ptituloanho="";
	if($controlanho!=$anho){
	$ptituloanho="<p class='ptitulohistorialpago6'>Año: ".$anho."</p>";
	$controlanho=$anho;
	}
	$img_="--";
	$totalpagado=$totalpagado+$total;
	$pagina.=$ptituloanho."<div class='divhistorialpagos3'>
	<div style='width:100%' ><p class='ptitulohistorialpago7'>".$nrofactura."</p></div>
	<div class='divhistorialpagos4'>
	<div style='width:70%'><p class='ptitulohistorialpago4'>".$arancel_name."</p></div>
	<div style='width:30%'><p class='ptitulohistorialpago5'>".number_format($total,'0',',','.')." Gs.</p></div>
	<div>".$img_."</div>
	</div>
	</div>";
	}
	}
	}
	
	$message =array("1" => "exito","2" => $pagina,"3" => 1,"4" => $nroRegistro,"5" => number_format($totalpagado,'0',',','.'));
	exit_($message);
}

function buscar_detalles_factura($idcobranza)
{
	$titulo="";
	$br="";
	$sql_select= "Select dt.descripcion as arancel_name
	from detalle_cobranza dt inner join aranceles ar on ar.idaranceles=dt.idaranceles_fk
	inner join listado_aranceles lt on lt.idlistado_aranceles=ar.idlistado_aranceles_fk
	where dt.estado='Activo' and dt.idcobranzas_fk='$idcobranza'  ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$arancel_name=utf8_encode($valor['arancel_name']);
	$titulo.=$br.$arancel_name;
	$br=" ,";
	}
	}
	return $titulo;
}


function obtener_factura_pdf($idcobranzas){
	
	$sql_control= "Select idfacturacion_electronica
	from facturacion_electronica where idcobranzas_fk='$idcobranzas' and estado='Activo' order by idfacturacion_electronica desc limit 1";
	$idfacturaelectronica=query_select_atributo_return_($sql_control,"idfacturacion_electronica");
	
	$data=obtener_datos_factura($idfacturaelectronica);
	$idfacturacion_electronica=$data["idfacturacion_electronica"];
	$punto_exp=$data["punto_exp"];
	$establec=$data["establec"];
	$nrofactura=$data["nrofactura"];
	$token=obtener_token_code100();
	$json_=consultar_kude_factura($establec,$punto_exp,$nrofactura,$token);
	$data = json_decode($json_, true);
    $status = $data['status'];
	if($status=="error"){
	$ms = $data['message'];
	$message =array("1" => "error");
	exit_($message);	
	}else{
	$kude = $data['kude'];
	$message =array("1" => "exito","3" => 1, "kude" => $kude, "nrofactura" => $nrofactura);
	exit_($message);	
	}
	//$data = json_decode($json_, true);
}


function obtener_datos_factura($idfacturaelectronica)
{
	
	$sql_select= "Select  f.idfacturacion_electronica, f.punto_exp, f.establec, f.nrofactura, f.proceso, f.fecha, f.estado, f.idcobranzas_fk, dta.documento as alumnodoc, concat(dta.nombre,' ',dta.apellido) as alumnoname,  c.nro_recibo, c.fecha as fechaconstancia
	from facturacion_electronica f inner join cobranzas c on c.idcobranzas=f.idcobranzas_fk
	inner join matriculacion m on m.idmatriculacion=c.idmatriculacion_fk
	inner join datos_alumnos dta on dta.iddatos_alumnos=m.iddatos_alumnos_fk
	where f.idfacturacion_electronica='$idfacturaelectronica' limit 1 ";
	
	$data["idfacturacion_electronica"]="";
	$data["punto_exp"]="";
	$data["establec"]="";
	$data["nrofactura"]="";
	$data["idcobranzas_fk"]="";
	
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	
	$data["idfacturacion_electronica"]=$valor['idfacturacion_electronica'];
	$data["punto_exp"]=utf8_encode($valor['punto_exp']);
	$data["establec"]=utf8_encode($valor['establec']);
	$data["nrofactura"]=utf8_encode($valor['nrofactura']);
	$data["idcobranzas_fk"]=utf8_encode($valor['idcobranzas_fk']);
		
	}
	}
	
	return $data;
	
}


verificar($operacion);
?>