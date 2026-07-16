<?php


function query_select_($sql_select)
{
//sql_select= Consulta sql de tipo select para buscar registro, el valor no puede estar vacio
$mysqli=conectar_al_servidor();
$stmt = $mysqli->prepare($sql_select);
if ( ! $stmt->execute()) {
echo "Error";
exit;
}
$result_query = $stmt->get_result();
mysqli_close($mysqli);
return $result_query;
}

function query_select_count_($sql_select)
{
//sql_select= Consulta sql de tipo select count(*) para contar registros, el valor no puede estar vacio
$mysqli=conectar_al_servidor();
$stmt = $mysqli->prepare($sql_select);
if ( ! $stmt->execute()) {
$informacion =array("1" => "error");
echo json_encode($informacion);	
exit;
}
$valor = 0;
$stmt->bind_result($valor);
while ($stmt->fetch()) { 
$valor =$valor;
}
if($valor>0)
{
$message =array("1" => "CI");
exit_($message);
}   

}

function query_select_count_return_($sql_select)
{
//sql_select= Consulta sql de tipo select count(*) para contar registros, el valor no puede estar vacio
$mysqli=conectar_al_servidor();
$stmt = $mysqli->prepare($sql_select);
if ( ! $stmt->execute()) {
$informacion =array("1" => "error");
echo json_encode($informacion);	
exit;
}
$valor = 0;
$stmt->bind_result($valor);
while ($stmt->fetch()) { 
$valor =$valor;
}
return $valor;
}



function query_select_atributo_return_($query_,$atributo)
{
//query_= consulta sql 
//atributo= atributo de la tabla buscado
$mysqli=conectar_al_servidor();
$id='';
$stmt = $mysqli->prepare($query_);
if ( ! $stmt->execute()) {
echo "Error";
exit;
}
$result = $stmt->get_result();
$valor= mysqli_num_rows($result);
if ($valor>0)
{
while ($valor= mysqli_fetch_assoc($result))
{
$id=$valor[$atributo];
}
}
mysqli_close($mysqli);
return $id;
}



?>