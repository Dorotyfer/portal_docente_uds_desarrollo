<?php

function buscar_datos_aranceles_($sql_arancel_,$anho,$curso,$semestre,$idmatriculacion_fk,$ofertas_academica_fk,$idconvocatoriafk,$iddatos_alumnos_fk,$cod_arancel_fk,$fechacalendario)
{
	$saldo_total=0;
	$data=obtener_id_aranceles($sql_arancel_,$anho,$curso,$semestre,$ofertas_academica_fk,$cod_arancel_fk);
	$idarancelesgenerales=$data["generales"];
	$idarancelesespecifico=$data["especificos"];
	if($idarancelesgenerales!="" || $idarancelesespecifico!="" ){
	$sql_select= "Select ar.idaranceles, ar.curso, ar.semestre, ar.monto, ar.cantidad, ar.tipo, ar.anho, ar.total, ar.estado, ar.idlistado_aranceles_fk, ar.ofertas_academica_fk, lsa.descripcion as ofertaacademica_name,ls.descripcion as arancel_name,
	ls.codigo as codigoarancel
	from aranceles ar inner join listado_aranceles ls on ls.idlistado_aranceles=ar.idlistado_aranceles_fk
	inner join listado_ofertas_academica lsa on lsa.idlistado_ofertas_academica=ar.ofertas_academica_fk
	where ar.estado='Activo' and ar.idaranceles in (".$idarancelesespecifico.$idarancelesgenerales.")  order by  ar.idaranceles asc ";

	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
   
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
    $totalcostocontrol=utf8_encode($valor['total']);
	$estado=utf8_encode($valor['estado']);
	$idlistado_aranceles_fk=utf8_encode($valor['idlistado_aranceles_fk']);
	$ofertas_academica_fk=utf8_encode($valor['ofertas_academica_fk']);
	$ofertaacademica_name=utf8_encode($valor['ofertaacademica_name']);
	$arancel_name=utf8_encode($valor['arancel_name']);
	$codigoarancel=utf8_encode($valor['codigoarancel']);
	$titulodescuento="";
	$saldo=0;
	$sql_select= "Select idexcepcion_arancel
	from excepcion_arancel_matriculados where estado='Activo'  and idmatriculacion_fk='$idmatriculacion_fk'  and idlistado_aranceles_fk='$idlistado_aranceles_fk' limit 1";
	$idexcepcion_arancel=query_select_atributo_return_($sql_select,"idexcepcion_arancel");
	if($idexcepcion_arancel==""){
	$datos_descuento_=buscar_total_pagado_($idmatriculacion_fk,$idaranceles);
	$total_pagado_=$datos_descuento_["Total_Pagado"];
	$pagado=$datos_descuento_["Pagado"];
	$descuento=$datos_descuento_["Descuento"];
	$totalcostocontrol=obtener_filtros_enviados($idlistado_aranceles_fk,$monto,$total,$idmatriculacion_fk,$fechacalendario);
	if($idlistado_aranceles_fk=="2"){
	$costocontrol=obtener_costo_cuota_catedra($idaranceles,$idmatriculacion_fk);
	$total=$costocontrol;
	$totalcostocontrol=$costocontrol;
    $monto=$costocontrol;
	}

	if($codigoarancel=="EPA01"){
	$data=obtener_costo_epa($idmatriculacion_fk,$idaranceles,$monto);
	$costoarancel=$data["total"];
	$totalcostocontrol=$costoarancel;
	}

	if($codigoarancel=="SEM01" || $codigoarancel=="SEM02"){
	if(controlaasignaturaseminariopagos($idmatriculacion_fk)!=""){
	$data=obtener_datos_seminario($idmatriculacion_fk,$idlistado_aranceles_fk);
	$total=$data["costo"];	
	$monto=$data["costo"];	
	$totalcostocontrol=$data["costo"];	
	}else{
	$total=0;		
	$totalcostocontrol=0;		
	$monto=0;		
	}
	}
	
    
	$datadescuento=obtener_datos_arancel_descuento($idmatriculacion_fk,$idaranceles,$total,$monto,"1");
	$iddescuento_asignado=$datadescuento["iddescuento_asignado"];
    if($iddescuento_asignado!=""){
	$total=$datadescuento["totalcondescuento"];
	}else{
	$datadescuento=obtener_datos_descuento_general_arancel($idaranceles,$total,$monto,"1");	
	$iddescuento_asignado=$datadescuento["iddescuento_asignado"];
	if($iddescuento_asignado!=""){
	$total=$datadescuento["totalcondescuento"];
	}else{
	$total=$totalcostocontrol;	
	}
	}
	
	

	if($totalcostocontrol<$total){
	$total=$totalcostocontrol;
	}
	
	$totalpago_=$pagado;
	if($totalpago_>$total){
	$saldo=0;	
	}else{
	$saldo=$total-$totalpago_;	
	}

	if($saldo>0){
	$sql_="Insert into temp_estado_cuenta_plataforma (iddatos_alumnos_fk, idlistado_ofertas_academica_fk, idlistado_aranceles_fk,saldo,consultado_desde) values
	('$iddatos_alumnos_fk','$ofertas_academica_fk','$idlistado_aranceles_fk','$saldo','Escritorio')";
	query_insert_update_delete("",$sql_,"Null");
	}
	$saldo_total=$saldo_total+$saldo;
	
	
	}
	}
	}
	}
  
	return $saldo_total;
}
function obtener_id_aranceles($sql_arancel_,$anho,$curso,$semestre,$ofertas_academica_fk,$cod_arancel_fk){
	$idarancelesespecifico='';
	$condicionarancel=" and ar.idlistado_aranceles_fk in (".$sql_arancel_.")";
	$condicionanho=" and ar.anho='".$anho."' ";
	$condicionsemestre=" and ar.semestre='".$semestre."' ";
	$condicioncurso=" and ar.curso='".$curso."' ";
	$condicionofertaacademica=" and ar.ofertas_academica_fk='".$ofertas_academica_fk."' ";
	$condicionconvocatoria=" and ar.idcodigo_arancel_fk='".$cod_arancel_fk."' ";
	$sql_select= "Select ar.idaranceles, ar.curso, ar.semestre, ar.monto, ar.cantidad, ar.tipo, ar.anho, ar.total, ar.estado, ar.idlistado_aranceles_fk, ar.ofertas_academica_fk, lsa.descripcion as ofertaacademica_name,ls.descripcion as arancel_name
	from aranceles ar inner join listado_aranceles ls on ls.idlistado_aranceles=ar.idlistado_aranceles_fk
	inner join listado_ofertas_academica lsa on lsa.idlistado_ofertas_academica=ar.ofertas_academica_fk
	where ar.estado='Activo' and ar.tipo='Especifico' ".$condicionconvocatoria.$condicionarancel.$condicionanho.$condicioncurso.$condicionsemestre.$condicionofertaacademica." order by  ar.idaranceles asc ";
	
	$result=query_select_($sql_select);
	$sb="";
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idaranceles=$valor['idaranceles'];
	$idarancelesespecifico.=$sb.$idaranceles;
	$sb=",";
	}
	}
	
	$idarancelesgenerales='';
	$condicionarancel=" and ar.idlistado_aranceles_fk in (".$sql_arancel_.")";
	$condicionanho=" and ar.anho='".$anho."' ";
	$condicionofertaacademica=" and ar.ofertas_academica_fk='".$ofertas_academica_fk."' ";
	$condicionconvocatoria=" and ar.idcodigo_arancel_fk='".$cod_arancel_fk."' ";
	$sql_select= "Select ar.idaranceles, ar.curso, ar.semestre, ar.monto, ar.cantidad, ar.tipo, ar.anho, ar.total, ar.estado, ar.idlistado_aranceles_fk, ar.ofertas_academica_fk, lsa.descripcion as ofertaacademica_name,ls.descripcion as arancel_name
	from aranceles ar inner join listado_aranceles ls on ls.idlistado_aranceles=ar.idlistado_aranceles_fk
	inner join listado_ofertas_academica lsa on lsa.idlistado_ofertas_academica=ar.ofertas_academica_fk
	where ar.estado='Activo' and ar.tipo='Generales' ".$condicionconvocatoria.$condicionarancel.$condicionanho.$condicionofertaacademica." order by  ar.idaranceles asc ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idaranceles=$valor['idaranceles'];
	$idarancelesgenerales.=$sb.$idaranceles;
	$sb=",";
	}
	}
	$data["generales"]=$idarancelesgenerales;
	$data["especificos"]=$idarancelesespecifico;
	return $data;
}
function obtener_datos_arancel_descuento($idmatriculacionfk,$idarancel,$totalarancel,$montounitario,$tipocontrol){
	if($tipocontrol=="1"){
	$montoarancel=$totalarancel;
	}
	if($tipocontrol=="2"){
	$montoarancel=$montounitario;
	}
	$sql_select="Select ld.idlistado_descuentos, d.iddescuento_asignado, ld.tipo, ld.descuento, d.iddescuentosfk, d.idaranceles_fk, ld.regla_uds, ld.regla_sucursal, ld.utilizar_regla_sucursal, ld.utilizar_regla_uds, ld.titulo, ld.descripcion
	from descuento_asignado d  inner join listado_descuentos ld on d.idlistado_descuentos_fk=ld.idlistado_descuentos
	inner join descuentos_de_matriculados dm on dm.iddescuentos_de_matriculados=d.iddescuentosfk
	where d.estado='Activo' and dm.idmatriculacionfk='$idmatriculacionfk' and d.idaranceles_fk='$idarancel'  limit 1";
	$data["iddescuento_asignado"]="";
	$data["titulo"]="";
	$data["tituloDesc"]="";
	$data["montoarancel"]="";
	$data["descuentoaplido"]="";
	$data["totalcondescuento"]="";
	$data["descuentoasignado"]="";
	$data["tipo"]="";
	$data["idlistado_descuentos"]="";
	$result=query_select_($sql_select);
	$valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idlistado_descuentos=utf8_encode($valor['idlistado_descuentos']);
	$iddescuento_asignado=utf8_encode($valor['iddescuento_asignado']);
	$tipo=utf8_encode($valor['tipo']);
	$descuento=utf8_encode($valor['descuento']);
	$titulo=utf8_encode($valor['titulo']);
	
	if($tipo=="Porcentaje"){
	if($descuento>0){
	$montodescuento=($montoarancel*$descuento)/100;
	$tituloDesc=number_format($descuento,'2',',','.')." (%) ";
	}else{
	$montodescuento=0;	
	}
	}
	
	if($tipo=="Efectivo"){
	$montodescuento=$descuento;	
	$tituloDesc=number_format($descuento,'2',',','.')." (Gs.) ";
	}
	
	$totalcondescuento=$montoarancel-$montodescuento;
	
	$data["idlistado_descuentos"]=$idlistado_descuentos;
	$data["iddescuento_asignado"]=$iddescuento_asignado;
	$data["titulo"]=$titulo;
	$data["montoarancel"]=$montoarancel;
	$data["descuentoaplido"]=$montodescuento;
	$data["totalcondescuento"]=$totalcondescuento;
	$data["tituloDesc"]=$tituloDesc;
	$data["descuentoasignado"]=$descuento;
	$data["tipo"]=$tipo;

	}
	}else{
	
	$data["idlistado_descuentos"]="";
	$data["iddescuento_asignado"]="";
	$data["titulo"]="";
	$data["montoarancel"]="";
	$data["descuentoaplido"]="";
	$data["totalcondescuento"]="";	
	$data["tituloDesc"]="";	
	$data["descuentoasignado"]="";	
	$data["tipo"]="";	
		
	}
	return $data;
}

function obtener_datos_descuento_general_arancel($idarancel,$totalarancel,$montounitario,$tipocontrol)
{
	if($tipocontrol=="1"){
	$montoarancel=$totalarancel;
	}
	if($tipocontrol=="2"){
	$montoarancel=$montounitario;
	}
	$sql_select="Select d.titulo,d.iddescuentoporarancel, d.descuento, ar.idaranceles, ar.curso, ar.semestre, d.tipodescuento as tipo, ar.anho, lsa.descripcion as ofertaacademica_name, ls.descripcion as arancel_name, d.estado
	from aranceles ar inner join listado_aranceles ls on ls.idlistado_aranceles=ar.idlistado_aranceles_fk
	inner join listado_ofertas_academica lsa on lsa.idlistado_ofertas_academica=ar.ofertas_academica_fk
	inner join listado_codigo_arancel lc on lc.idcodigo_arancel=ar.idcodigo_arancel_fk
	inner join descuentoporarancel d on d.idaranceles_fk=ar.idaranceles 
	where d.estado='Activo' and ar.idaranceles='$idarancel' limit 1";
	$data["iddescuento_asignado"]="";
	$data["titulo"]="";
	$data["tituloDesc"]="";
	$data["montoarancel"]="";
	$data["descuentoaplido"]="";
	$data["totalcondescuento"]="";
	$data["descuentoasignado"]="";
	$data["tipo"]="";
	$data["idlistado_descuentos"]="";
	$result=query_select_($sql_select);
	$valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$iddescuentoporarancel=utf8_encode($valor['iddescuentoporarancel']);
	$tipo=utf8_encode($valor['tipo']);
	$descuento=utf8_encode($valor['descuento']);
	$titulo=utf8_encode($valor['titulo']);
	
	if($tipo=="Porcentaje"){
	if($descuento>0){
	$montodescuento=($montoarancel*$descuento)/100;
	$tituloDesc=number_format($descuento,'2',',','.')." (%) ";
	}else{
	$montodescuento=0;	
	}
	}
		
	$totalcondescuento=$montoarancel-$montodescuento;
	
	$data["idlistado_descuentos"]=$iddescuentoporarancel;
	$data["iddescuento_asignado"]=$iddescuentoporarancel;
	$data["titulo"]=$titulo;
	$data["montoarancel"]=$montoarancel;
	$data["descuentoaplido"]=$montodescuento;
	$data["totalcondescuento"]=$totalcondescuento;
	$data["tituloDesc"]=$tituloDesc;
	$data["descuentoasignado"]=$descuento;
	$data["tipo"]=$tipo;

	}
	}else{
	
	$data["idlistado_descuentos"]="";
	$data["iddescuento_asignado"]="";
	$data["titulo"]="";
	$data["montoarancel"]="";
	$data["descuentoaplido"]="";
	$data["totalcondescuento"]="";	
	$data["tituloDesc"]="";	
	$data["descuentoasignado"]="";	
	$data["tipo"]="";	
		
	}
	return $data;
}

function obtener_datos_arancel_descuento_cuota($idmatriculacionfk,$idarancel)
{
	$sql_select="Select ld.idlistado_descuentos, d.iddescuento_asignado, ld.tipo, ld.descuento, d.iddescuentosfk, d.idaranceles_fk, ld.regla_uds, ld.regla_sucursal, ld.utilizar_regla_sucursal, ld.utilizar_regla_uds, ld.titulo, ld.descripcion
	from descuento_asignado d  inner join listado_descuentos ld on d.idlistado_descuentos_fk=ld.idlistado_descuentos
	inner join descuentos_de_matriculados dm on dm.iddescuentos_de_matriculados=d.iddescuentosfk
	where d.estado='Activo' and  dm.estado='Activo' and dm.idmatriculacionfk='$idmatriculacionfk' and d.idaranceles_fk='$idarancel'  limit 1";
	$data["iddescuento_asignado"]="";
	$data["titulo"]="";
	$data["tituloDesc"]="";
	$data["montoarancel"]="";
	$data["descuentoaplido"]="";
	$data["totalcondescuento"]="";
	$data["descuentoasignado"]="";
	$data["tipo"]="";
	$data["idlistado_descuentos"]="";
	$result=query_select_($sql_select);
	$valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$idlistado_descuentos=utf8_encode($valor['idlistado_descuentos']);
	$iddescuento_asignado=utf8_encode($valor['iddescuento_asignado']);
	$tipo=utf8_encode($valor['tipo']);
	$descuento=utf8_encode($valor['descuento']);
	$titulo=utf8_encode($valor['titulo']);
	
	if($tipo=="Porcentaje"){
	if($descuento>0){
	$tituloDesc=number_format($descuento,'2',',','.')." (%) ";
	}
	}
	
	if($tipo=="Efectivo"){
	$tituloDesc=number_format($descuento,'2',',','.')." (Gs.) ";
	}
	
	
	
	$data["idlistado_descuentos"]=$idlistado_descuentos;
	$data["iddescuento_asignado"]=$iddescuento_asignado;
	$data["titulo"]=$titulo;
	$data["tituloDesc"]=$tituloDesc;
	$data["descuentoasignado"]=$descuento;
	$data["tipo"]=$tipo;

	}
	}else{
	
	$data["idlistado_descuentos"]="";
	$data["iddescuento_asignado"]="";
	$data["titulo"]="";
	$data["tituloDesc"]="";	
	$data["descuentoasignado"]="";	
	$data["tipo"]="";	
		
	}
	return $data;
}

function obtener_costo_deuda_anterior($idlistado_ofertas_academica_fk,$idmatriculacion_fk){
	$sql_select= "Select iddatos_alumnos_fk
	from matriculacion where estado='Activo' and idmatriculacion='$idmatriculacion_fk'  limit 1";
	$iddatos_alumnos_fk=query_select_atributo_return_($sql_select,"iddatos_alumnos_fk");
	
	$montodeudaanterior=0;
	$totalpagado=0;
	$totaldeuda=0;
	$totalsaldo=0;
	$sql_select="Select da.monto,
	IFNULL((Select sum(monto) from pagosdeudanterior where iddeudaanterior_fk=da.iddeudaanterior),0) as pagado
	from deudaanterior da inner join datos_alumnos dta  on dta.iddatos_alumnos=da.iddatos_alumnos_fk
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=da.idlistado_ofertas_academica_fk
	where da.estado = 'Activo' and da.idlistado_ofertas_academica_fk='$idlistado_ofertas_academica_fk' and da.iddatos_alumnos_fk='$iddatos_alumnos_fk'  limit 1";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$pagado=utf8_encode($valor['pagado']);
	$monto=utf8_encode($valor['monto']);
	$totalpagado=$pagado;
	$totaldeuda=$monto;
	$totalsaldo=$monto-$pagado;
	}
	}
	$datos["totalpagado"]=$totalpagado;
	$datos["totaldeuda"]=$totaldeuda;
	$datos["totalsaldo"]=$totalsaldo;
	return $datos;
}
function controlar_pagos_cuotas($idlistado_aranceles,$id_arancel,$idmatriculacionfk){
	if (isset($_POST['filtro_tex_'.$idlistado_aranceles])) {
	$filtro_tex=$_POST['filtro_tex_'.$idlistado_aranceles];
	$tipo_filtro=$_POST['filtro_tipo_'.$idlistado_aranceles];
	}else{
	if($idlistado_aranceles=="2"){
	$tipo_filtro="4";	
	}else{
	$tipo_filtro="";	
	}
	$filtro_tex="";	
	}
	$totalfacturacion=0;
	$totalpagado=0;
	$totalpendiente=0;
	$totaldescuento=0;
	if($tipo_filtro=="1"){
	$n=1;	
	$t=$filtro_tex;
	$tipodescuento="";
	$descuentoasignado="";
	$datadescuento=obtener_datos_arancel_descuento_cuota($idmatriculacionfk,$id_arancel);
	if($datadescuento["iddescuento_asignado"]!=""){
	$tipodescuento=$datadescuento["tipo"];
	$descuentoasignado=$datadescuento["descuentoasignado"];
	} 
	
	while($n<=$t){
		
	$sql_select= "Select mll.horatotal as horaasignada,ca.idcuotas_asignada_malla, ca.idmalla_fk, ca.idaranceles_fk, ca.nro_cuota, ar.monto, lc.descripcion as catedra,ca.costo
	from cuotas_asignada_malla ca inner join aranceles ar on ar.idaranceles=ca.idaranceles_fk
	inner join malla mll on mll.idmalla=ca.idmalla_fk
	inner join listado_catedras lc on mll.idlistado_catedras_fk=lc.idlistado_catedras 	
	where ca.estado='Activo' and ca.idaranceles_fk='$id_arancel' and  nro_cuota='$n' ";
	
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
		
	$idcuotas_asignada_malla=utf8_encode($valor['idcuotas_asignada_malla']);
	$idmalla_fk=utf8_encode($valor['idmalla_fk']);
	$idaranceles_fk=utf8_encode($valor['idaranceles_fk']);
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
	
	$query_="Select mll.horatotal as horatotalasignada
	from detalles_asignatura_matriculacion dm inner join malla mll on mll.idmalla=dm.idmalla_fk
	where dm.estado='Activo' and dm.idmatriculacion_fk='$idmatriculacionfk' and dm.idmalla_fk='$idmalla_fk' "; 
	$controlasignacion=query_select_atributo_return_($query_,"horatotalasignada");
	if($controlasignacion!=""){
	
	$query_="Select sum(sb.monto) as totalapagado
	from detalles_normalizacion_catedra_cuota sb inner join normalizacionpagos nm on nm.idnormalizacionpagos=sb.idnormalizacionpagosfk 
	where nm.estado='Activo' and nm.idmatriculacion_fk='$idmatriculacionfk' and sb.idcuotas_asignada_malla_fk='$idcuotas_asignada_malla'  "; 	
	$totalapagadonormalizacion=query_select_atributo_return_($query_,"totalapagado");
	$query_="Select sum(sb.monto) as totalapagado
	from sub_detalla_cuota_cobranza sb inner join detalle_cobranza dt on dt.iddetalle_cobranza=sb.iddetalle_cobranza_fk 
	inner join cobranzas cr on cr.idcobranzas=dt.idcobranzas_fk
	where idcuotas_asignada_malla_fk='$idcuotas_asignada_malla' and dt.estado='Activo' and cr.estado='Activo' and cr.idmatriculacion_fk='$idmatriculacionfk' "; 
	$totalapagadofacturacion=query_select_atributo_return_($query_,"totalapagado");
	$totalapagado=$totalapagadonormalizacion+$totalapagadofacturacion;
	$totaldescuento=$totaldescuento+$montodescuento;	
	$totalfacturacion=$totalfacturacion+$costo_arancel;
	$totalpagado=$totalpagado+$totalapagado;
	
	$p=$costo_arancel-$totalapagado;
	if($p>0){
	$totalpendiente=$totalpendiente+$p;
	}
	}
	
	}
	}
	$n=$n+1;
	}
	}
	
	$data["totalfacturacion"]=$totalfacturacion;
	$data["totalpagado"]=$totalpagado;
	$data["totalpendiente"]=$totalpendiente;
	$data["totaldescuento"]=$totaldescuento;
	return $data;
}
function obtener_filtros_enviados($id_arancel,$monto,$total,$idmatriculacion_fk,$fechacalendario){
	if (isset($_POST['filtro_tex_'.$id_arancel])) {
	$filtro_tex=$_POST['filtro_tex_'.$id_arancel];
	$tipo_filtro=$_POST['filtro_tipo_'.$id_arancel];
	}else{
	if($id_arancel=="2"){
	$tipo_filtro="4";	
	}else{
	$tipo_filtro="";	
	}
	$filtro_tex="";	
	}
	if($filtro_tex!=""){
	if($tipo_filtro=="1"){
	$total=$monto*$filtro_tex;
	}
	if($tipo_filtro=="2"){
	$total=$filtro_tex;	
	}
	if($tipo_filtro=="3"){
	$c=($total*$filtro_tex)/100;
	$total=$c;
	}
	}
	if($tipo_filtro=="4"){
	$filtro_tex=obtener_cantidad_modulos_cerrados($idmatriculacion_fk,$fechacalendario);
	$total=$monto*$filtro_tex;
	}
	return $total;
}
function obtener_cantidad_modulos_cerrados($idmatriculacion_fk,$fechacalendario){
	
	$data=obtener_datos_del_alumno($idmatriculacion_fk);
	$curso=$data["curso"];
	$semestre=$data["semestre"];	
	$anho=$data["anho"];	
	$oferta_academica=$data["ofertas_academica_fk"];		
	$categoria=$data["categoria"];	
	$idconvocatoriafk=$data["idconvocatoriafk"];	
	$codmalla=$data["cod_malla"];	
	
	if($fechacalendario==""){
	$fecha_actual = date("Y-m-d");
	}else{
	$fecha_actual=$fechacalendario;	
	}
		
	$sql_select= "Select  cp.idmalla_fk
	from calendario_modulos cp inner join malla mll on mll.idmalla=cp.idmalla_fk
	inner join listado_catedras lc on mll.idlistado_catedras_fk=lc.idlistado_catedras 
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=mll.ofertas_academica_fk
	inner join listado_codigo_malla ltc on ltc.idlistado_codigo_malla=mll.id_codigo_malla_fk
	inner join listado_convocatoria cn on cn.idlistado_convocatoria=cp.idconvocatoriafk
	where cp.estado = 'Activo'  and cn.idlistado_convocatoria = '".$idconvocatoriafk."' and cp.anho = '".$anho."' and  mll.semestre = '".$semestre."' and mll.curso = '".$curso."' and mll.ofertas_academica_fk = '".$oferta_academica."' and ltc.idlistado_codigo_malla = '".$codmalla."' and mll.categoria = '".$categoria."' and cp.fecha_inicio<='".$fecha_actual."' group by mll.modulo";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	return $valor;
 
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
function buscar_total_pagado_($idmatriculacion_fk,$idaranceles_fk){
	$pagado='0';
	$descuento='0';
	$sql_select= "Select sum(dt.total) as pagado, sum(dt.descuento) as descuento
	from cobranzas cr inner join detalle_cobranza dt on dt.idcobranzas_fk=cr.idcobranzas
	where cr.estado='Activo' and dt.estado='Activo' and  cr.idmatriculacion_fk='$idmatriculacion_fk' and dt.idaranceles_fk='$idaranceles_fk' ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
    $nroRegistro= $valor;
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$pagado=$valor['pagado'];
	$descuento=$valor['descuento'];
	}
	}
	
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
	$pagado=$pagado-$totalnormalizacion;
	$pagonormalizacion=obtener_normalizacion_pagos($idmatriculacion_fk, $idaranceles_fk);
	$pagado=$pagado+$pagonormalizacion;
	$total_pagado=$pagado+$pagonormalizacion+$descuento;
	$datos["Pagado"]=$pagado;
	$datos["Descuento"]=$descuento;
	$datos["Total_Pagado"]=$total_pagado;
	return $datos;
}
function obtener_datos_seminario($idmatriculacion,$idarancel){
	
	$data_=obtener_datos_del_alumno($idmatriculacion);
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

function controlaasignaturaseminariopagos($idmatriculacion){
	$sql_select= "Select mll.idlistado_catedras_fk
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join detalles_asignatura_matriculacion dtm on dtm.idmatriculacion_fk=mtr.idmatriculacion
	inner join malla mll on mll.idmalla=dtm.idmalla_fk
	inner join listado_catedras lc on lc.idlistado_catedras=mll.idlistado_catedras_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	where mtr.estado='Activo' and dtm.estado='Activo' and  mtr.idmatriculacion='$idmatriculacion' and  lc.codigo in ('SEM01','SEM02')  ";
	$idcatedras=query_select_atributo_return_($sql_select,"idlistado_catedras_fk");
	return $idcatedras;
}

function obtener_normalizacion_pagos($idmatricula, $idarancel)
{
	$total_='0';
	$sql_select="Select sum(np.monto) as normalizacion, dc.descuento
	from normalizacionpagos np inner join detalle_cobranza dc on dc.iddetalle_cobranza=np.iddetalle_cobranza_fk
	where np.estado='Activo' and np.idmatriculacion_fk='$idmatricula' and np.idaranceles_fk='$idarancel' limit 1 ";
	$result=query_select_($sql_select);
	$valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$totalnormalizacion=utf8_encode($valor['normalizacion']);
	$descuento=utf8_encode($valor['descuento']);
	$total_=$totalnormalizacion;
	}
	}
	return $total_;
}
function obtener_costo_epa($idmatriculacion_fk,$idaranceles,$monto){
	
	$data=obtener_datos_del_alumno($idmatriculacion_fk);
	$curso=$data["curso"];
	$semestre=$data["semestre"];	
	$anho=$data["anho"];	
	$oferta_academica=$data["ofertas_academica_fk"];		
	$categoria=$data["categoria"];	
	$idconvocatoriafk=$data["idconvocatoriafk"];	
	$codmalla=$data["cod_malla"];	
	
	$fecha_actual = date("Y-m-d");
	
	$sql_select= "Select  cp.idmalla_fk
	from calendario_modulos cp inner join malla mll on mll.idmalla=cp.idmalla_fk
	inner join listado_catedras lc on mll.idlistado_catedras_fk=lc.idlistado_catedras 
	inner join listado_ofertas_academica lto on lto.idlistado_ofertas_academica=mll.ofertas_academica_fk
	inner join listado_codigo_malla ltc on ltc.idlistado_codigo_malla=mll.id_codigo_malla_fk
	inner join listado_convocatoria cn on cn.idlistado_convocatoria=cp.idconvocatoriafk
	where lc.codigo!='M01' and lc.codigo!='SEM01' and cp.estado = 'Activo'  and cn.idlistado_convocatoria = '".$idconvocatoriafk."' and cp.anho = '".$anho."' and  mll.semestre = '".$semestre."' and mll.curso = '".$curso."' and mll.ofertas_academica_fk = '".$oferta_academica."' and ltc.idlistado_codigo_malla = '".$codmalla."' and mll.categoria = '".$categoria."' and cp.fecha_inicio<='".$fecha_actual."' 
	and IFNULL((Select d.iddetalles_expciones_malla from detalles_expciones_malla d where d.id_excepciones_mallas_fk='4' and d.idmalla_fk=mll.idmalla limit 1),'0')='0'
	group by mll.idmalla";
	$totalregistro="0";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);	    
	$catedras_inscriptas=buscar_cantidad_catedras_inscriptas($idmatriculacion_fk);
	if($valor>$catedras_inscriptas){
	$cantidad=$catedras_inscriptas;
	}else{
	$cantidad=$valor;	
	}
	$total=($monto*$cantidad);
	$data["total"]=$total;
	return $data;
}
function buscar_cantidad_catedras_inscriptas($idmatriculacion){
	$query_= "Select  mtr.idmatriculacion, lc.descripcion as catedra,lc.idlistado_catedras,mll.idmalla, mtr.idofertas_disponibles_fk, oftr.idconvocatoriafk, oftr.curso, oftr.semestre, oftr.anho, oftr.ofertas_academica_fk
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join ofertas_academicas_disponibles oftr on oftr.idofertas_disponibles=mtr.idofertas_disponibles_fk
	inner join detalles_asignatura_matriculacion dtm on dtm.idmatriculacion_fk=mtr.idmatriculacion
	inner join malla mll on mll.idmalla=dtm.idmalla_fk
	inner join listado_catedras lc on lc.idlistado_catedras=mll.idlistado_catedras_fk
	where mtr.estado='Activo' and dtm.estado='Activo' and lc.codigo!='M01' and lc.codigo!='SEM01' and mtr.idmatriculacion='$idmatriculacion'
	and IFNULL((Select d.iddetalles_expciones_malla from detalles_expciones_malla d where d.id_excepciones_mallas_fk='4' and d.idmalla_fk=mll.idmalla limit 1),'0')='0'
	group by  lc.idlistado_catedras ";
	$result=query_select_($query_);
	$catedras_inscriptas= mysqli_num_rows($result);
	return $catedras_inscriptas;
}
?>