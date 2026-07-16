<?php
require("class.phpmailer.php");
require("class.smtp.php");
require("conexion.php");
include("verificar_navegador.php");
include("insert_update_delete.php");
include("query_select.php");
include("finish.php");
include("quitarseparadormiles.php");
include("control_de_variables.php");
function onload(){ 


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

	$correo=$_POST['correo'];
	$correo = utf8_decode($correo);
	enviar_correo($correo,$user);

} 

function enviar_correo($correo,$useru){
	$codigo = rand(100,5000);
	
	$sql_insert_update="Update credenciales_alumnos set correo_recuperacion='$correo', codigo_correo='$codigo' where  iddatos_alumnos_fk='$useru'";
	query_insert_update_delete("",$sql_insert_update,"Null");
	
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
	$mail->Subject = "Verificacion de correo - AED | SOPORTE ";
	$mail->AltBody = "";
	$mail->MsgHTML("
	<h1>Codigo: ".$codigo."</h1>");
	$mail->AddAddress($correo,"");
	$mail->IsHTML(true);
	if(!$mail->Send()) {
	//echo 'Error al enviar email';
	//echo 'Mailer error: ' . $mail->ErrorInfo;
	} else {
	// echo 'Mail enviado correctamente';
	}
	$informacion =array("1" => "exito","3"=>1);
	echo json_encode($informacion);	
	exit;
}




onload();
?>