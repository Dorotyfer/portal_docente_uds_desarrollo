<?php


function query_insert_update_delete($sql_control,$sql_,$message)
{
//sql_control= Consulta sql de control para registro o edicion de datos, en caso de no hacer el control enviar el valor como vacio
//sql_= Consulta sql para insertar, editar o eliminar registros el valor no debe estar vacio
//message= Mensaje para finalizar el proceso desde esta funcion 
$mysqli=conectar_al_servidor();
if($sql_control!=""){
$datos_control="0";
$stmt = $mysqli->prepare($sql_control);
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
$datos_control=1;
}
}

if($datos_control==1){
$informacion =array("1" => "EX");
echo json_encode($informacion);	
exit;
}
}
$stmt1 = $mysqli->prepare($sql_);
if (!$stmt1->execute()) {
echo trigger_error('The query execution failed; MySQL said ('.$stmt1->errno.') '.$stmt1->error, E_USER_ERROR);
exit;
}
mysqli_close($mysqli);
if($message!="Null"){
$message =array("1" => $message);
exit_($message);
}
	
}

function obtener_ultima_id($query_,$atributo)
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