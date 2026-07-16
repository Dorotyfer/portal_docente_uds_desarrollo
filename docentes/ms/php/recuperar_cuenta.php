<?php

$operacion = $_POST['funt'];
$operacion = utf8_decode($operacion);

//cargar achivos importantes
require("class.phpmailer.php");
require("class.smtp.php");
require("conexion.php");
include("verificar_navegador.php");
include("insert_update_delete.php");
include("query_select.php");
include("finish.php");
include("control_de_variables.php");
function verificar($operacion)
{
	if($operacion=="consultar_correo"){
	$nrodocumento = $_POST['nrodocumento'];
	$nrodocumento = utf8_decode($nrodocumento);	
	preparar_variables($nrodocumento);
	consultar_correo($nrodocumento);
	}
	
	if($operacion=="recuperar_cuenta"){
	$nrodocumento = $_POST['nrodocumento'];
	$nrodocumento = utf8_decode($nrodocumento);	
	preparar_variables($nrodocumento);
	recuperar_cuenta($nrodocumento);
	}
}


function consultar_correo($nrodocumento)
{
	$sql_select= "Select cr.correo_recuperacion
	from  datos_alumnos dta inner join credenciales_alumnos cr on cr.iddatos_alumnos_fk=dta.iddatos_alumnos
	where dta.estado='Activo' and dta.documento='$nrodocumento' ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result); 
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$correo_recuperacion=utf8_encode($valor['correo_recuperacion']);
	$message =array("1" =>"exito","correo" => $correo_recuperacion);
	exit_($message);
	}
	}else{
	echo "DATOS_NO_ENCONTRADO";
	exit;	      
	}

}

function recuperar_cuenta($nrodocumento)
{
	$sql_select= "Select cr.correo_recuperacion, cr.contrasenha
	from  datos_alumnos dta inner join credenciales_alumnos cr on cr.iddatos_alumnos_fk=dta.iddatos_alumnos
	where dta.estado='Activo' and dta.documento='$nrodocumento' ";
	$result=query_select_($sql_select);
    $valor= mysqli_num_rows($result); 
	if ($valor>0)
	{
	while ($valor= mysqli_fetch_assoc($result))
	{
	$correo=utf8_encode($valor['correo_recuperacion']);
	$pass=utf8_encode($valor['contrasenha']);
	enviar_contrasenha($correo,$pass);
	echo "OK";
	exit;	
	}
	}else{
	echo "DATOS_NO_ENCONTRADO";
	exit;	      
	}
}


function enviar_contrasenha($correo,$pass){
	$mail = new PHPMailer();
	$mail->SMTPOptions = array(
	'ssl' => array(
	'verify_peer' => false,
	'verify_peer_name' => false,
	'allow_self_signed' => true
	));
	$mail->IsSMTP();
	$mail->SMTPAuth = true;
	$mail->SMTPSecure = "ssl";
	$mail->Host = "mail.aed.com.py";
	$mail->Port = 465;
	$mail->CharSet = 'UTF-8';
	$mail->SMTPDebug  = 0;   
	$mail->Username = "soportecuentas@aed.com.py";
	$mail->Password = "soportecuentas.aed.com.py";
	$mail->From = "soportecuentas@aed.com.py";
	$mail->FromName = "AED | SOPORTE soportecuentas@aed.com.py";
	$mail->Subject = "Recuperación de contraseña - AED | SOPORTE ";
	$mail->AltBody = "";
	$mail->MsgHTML("
	<h1>Contraseña: ".$pass."</h1>");
	$mail->AddAddress($correo,"");
	$mail->IsHTML(true);
	if(!$mail->Send()) {
	//echo 'Error al enviar email';
	//echo 'Mailer error: ' . $mail->ErrorInfo;
	} else {
	// echo 'Mail enviado correctamente';
	}
}



verificar($operacion);
?>