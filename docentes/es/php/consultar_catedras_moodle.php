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
include("format_date_.php");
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
	if($operacion=="buscar_catedras_curso_moodle")
	{
	$codcarrera=$_POST['codcarrera'];
    $codcarrera = utf8_decode($codcarrera);
	preparar_variables($codcarrera);
	buscar_catedras_curso_moodle($user,$codcarrera);
	}
	
}

function buscar_catedras_curso_moodle($iddatos_alumnos,$idlistado_ofertas_academica){
	
	date_default_timezone_set('America/Asuncion');  
	$fechacontrol = date('Y-m-d', time()); 
	$pagina="";
	
	$condicionfecha=" and IFNULL((Select cp.idcalendario_modulos from calendario_modulos cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and  cp.idconvocatoriafk=oft.idconvocatoriafk and cp.anho=oft.anho and cp.fecha_fin<'$fechacontrol' limit 1 ),'0')!='0' ";
	
	$sql_select= "Select  oft.idofertas_disponibles, lc.descripcion as catedra,mll.idmalla, mtr.idofertas_disponibles_fk, dtm.idmatriculacionasignatura, oft.idconvocatoriafk, oft.anho, 
	IFNULL((Select cp.fecha_inicio from calendario_modulos cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and  cp.idconvocatoriafk=oft.idconvocatoriafk and cp.anho=oft.anho limit 1 ),'--') as fecha_inicio,
	IFNULL((Select cp.fecha_fin from calendario_modulos cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and  cp.idconvocatoriafk=oft.idconvocatoriafk and cp.anho=oft.anho limit 1 ),'--') as fecha_fin,
	IFNULL((Select DATE_FORMAT(cp.fecha_inicio, '%m') from calendario_modulos cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and cp.idconvocatoriafk=oft.idconvocatoriafk and cp.anho=oft.anho limit 1 ),'--') as mes,
	IFNULL((Select DATE_FORMAT(cp.fecha_inicio, '%Y') from calendario_modulos cp  where cp.estado='Activo' and cp.idmalla_fk=mll.idmalla and cp.idconvocatoriafk=oft.idconvocatoriafk and cp.anho=oft.anho limit 1 ),'--') as anhocalendario
	from matriculacion mtr inner join datos_alumnos dta  on dta.iddatos_alumnos=mtr.iddatos_alumnos_fk
	inner join detalles_asignatura_matriculacion dtm on dtm.idmatriculacion_fk=mtr.idmatriculacion
	inner join malla mll on mll.idmalla=dtm.idmalla_fk
	inner join listado_catedras lc on lc.idlistado_catedras=mll.idlistado_catedras_fk
	inner join ofertas_academicas_disponibles oft on oft.idofertas_disponibles=mtr.idofertas_disponibles_fk
	where mtr.estadoacademico in ('Matriculado','Pre-Inscripto') and mtr.origenmatriculacion in ('Recursante','Regular','Convalidado') and  mtr.estado='Activo' and dtm.estado='Activo' and oft.anho >='2024' and oft.ofertas_academica_fk='$idlistado_ofertas_academica' and  dta.iddatos_alumnos='$iddatos_alumnos' ".$condicionfecha." order by fecha_inicio desc ";

	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result);
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$catedra=utf8_encode($valor['catedra']);
	$idmalla=utf8_encode($valor['idmalla']);
	$idofertas_disponibles_fk=utf8_encode($valor['idofertas_disponibles_fk']);
	$idofertas_disponibles=utf8_encode($valor['idofertas_disponibles']);
	$fecha_inicio=utf8_encode($valor['fecha_inicio']);
	$fecha_control_db=utf8_encode($valor['fecha_inicio']);
	$fecha_fin=utf8_encode($valor['fecha_fin']);
	$mes=utf8_encode($valor['mes']);
	$anhocalendario=utf8_encode($valor['anhocalendario']);
	$mes=mes_letra_($mes);
	$idmatriculacionasignatura=utf8_encode($valor['idmatriculacionasignatura']);


	$sql_select= "Select codigocursomoodle from categorias_moodle where idofertas_disponible_fk='$idofertas_disponibles' and idmalla_fk='$idmalla' and estado='Activo' limit 1";
	$codigocursomoodle=query_select_atributo_return_($sql_select,"codigocursomoodle");
	
	$sql_select= "Select tipomoodle from categorias_moodle where idofertas_disponible_fk='$idofertas_disponibles' and idmalla_fk='$idmalla' and estado='Activo' limit 1";
	$tipomoodle=query_select_atributo_return_($sql_select,"tipomoodle");

	$url_m_="";	
	
	if($tipomoodle=="Moodle1"){
	$url_m_="https://udsvirtual.edu.py/course/view.php?id=".$codigocursomoodle;
	}
	if($tipomoodle=="Moodle2"){
	$url_m_="https://portal.uds.edu.py/course/view.php?id=".$codigocursomoodle;
	}
	if($tipomoodle=="Moodle3"){
	$url_m_="https://portal.sanmartindeporres.edu.py/course/view.php?id=".$codigocursomoodle;
	}
	if($tipomoodle=="Moodle4"){
	$url_m_="https://campus.uds.edu.py/course/view.php?id=".$codigocursomoodle;
	}
		
	$idconvocatoriafk=utf8_encode($valor['idconvocatoriafk']);
	$anho=utf8_encode($valor['anho']);
	$pagina.="<div class='divCalendario2'>
	<div><img src='../es/src/flecha.png' class='imgcalendario1' /></div>
	<div style='width:99%'><p class='PtituloCalendario2'>".ucfirst(strtolower($catedra))." - (".$mes." / ".$anhocalendario.") - ".$tipomoodle."</p></div>
	<div><input id='$url_m_' type='button' value='Abri Moodle' class='btnCalendario1' onclick='ir_al_moodle(this)' /></div>
	</div>";
	}
	}
	
	if($pagina==""){
	$pagina="<p class='PtituloCalendario3'>No se encontraron catedras!</p>";
	}
	
	$message =array("1" => "exito","2" => $pagina,"3" => 1);
	exit_($message);
}


verificar($operacion);
?>