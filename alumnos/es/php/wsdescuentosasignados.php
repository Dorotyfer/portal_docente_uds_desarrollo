<?php

/*DESCUENTO POR ALUMNO*/

function obtener_datos_arancel_descuento($idmatriculacionfk,$idarancel,$totalarancel,$montounitario,$tipocontrol)
{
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
	$tituloDesc=$descuento." (%) ";
	}else{
	$montodescuento=0;	
	}
	}
	
	if($tipo=="Efectivo"){
	$montodescuento=$descuento;	
	$tituloDesc=$descuento." (Gs.) ";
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

/*DESCUENTO POR ARANCEL*/

function obtener_datos_descuento_general_arancel($idarancel,$totalarancel,$montounitario,$tipocontrol){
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


?>