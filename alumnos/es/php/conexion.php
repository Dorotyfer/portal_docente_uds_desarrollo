<?php

function conectar_al_servidor(){

/*SERVIDOR,NOMBRE USUARIO,CONTRASEÑA USUARIO,NOMBRE DE LA BASE DE DATOS*/	
$mysqli = new mysqli('localhost','root','','peyhnbwj_instituto_aed_uds');
return  $mysqli;

}



?>